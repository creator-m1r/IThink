<?php
declare(strict_types=1);

/**
 * Прямой вывод по правилам и фактам (forward chaining) для символического разума Риты.
 *
 * Правила — данные ограниченного языка: посылки и заключение из субъекта, предиката и объекта. Переменные
 * начинаются с «?», «_» — любой терм. Предикат — постоянное имя, поэтому произвольные вызовы и исполняемый
 * код из запроса невозможны. Вывод идёт по глубине: факт глубины d выводится только из фактов меньшей глубины,
 * поэтому первое доказательство имеет минимальную глубину. Пределы глубины, шагов и времени не превращают
 * невыведенное в ложное: возвращается частичный результат с причиной остановки и трассой.
 */
final class RitaInference
{
    public const RUN_FORMAT = 'rita-reason/1';
    public const MAX_FACTS = 200;
    public const MAX_RULES = 50;
    public const MAX_PREMISES = 6;
    public const MAX_DEPTH = 64;
    public const MAX_STEPS = 1000;
    public const MAX_MILLIS = 10000;
    public const MAX_MATCHES = 500000;
    public const MAX_MATCH_RESULTS = 10000;
    public const DEFAULT_LIMITS = ['maxDepth' => 32, 'maxSteps' => 200, 'maxMillis' => 2000];

    private array $snapshot;
    private int $matchesSeen = 0;
    /** @var callable(): float */
    private $clock;

    public function __construct(array $snapshot = [], ?callable $clock = null)
    {
        $this->snapshot = $snapshot;
        $this->clock = $clock ?? static fn(): float => microtime(true);
    }

    public function run(array $in): array
    {
        $this->matchesSeen = 0;
        $this->allow($in, ['facts', 'rules', 'entity', 'relation', 'limits'], 'reason');
        $limits = $this->limits($in['limits'] ?? null);
        $facts = [];
        $byPredicate = [];
        foreach ($this->inputFacts($in['facts'] ?? []) as $fact) $this->put($facts, $byPredicate, $fact);

        $entity = null;
        if (array_key_exists('entity', $in)) {
            $entity = is_string($in['entity']) ? trim($in['entity']) : '';
            if ($entity === '' || mb_strlen($entity) > 60) throw new InvalidArgumentException('entity: непустой идентификатор до 60 знаков.');
            $relation = null;
            if (array_key_exists('relation', $in)) {
                $relation = is_string($in['relation']) ? trim($in['relation']) : '';
                if (!preg_match('/^[a-z][a-z0-9_]{0,39}$/', $relation)) throw new InvalidArgumentException('relation: имя связи из строчных латинских букв, цифр и «_».');
            }
            $seeded = $this->seed($entity, $relation);
            if ($seeded['found'] === false) throw new MirProblem(404, 'NOT_FOUND', 'Сущность не найдена.');
            foreach ($seeded['facts'] as $fact) $this->put($facts, $byPredicate, $fact);
        }

        $rules = $this->inputRules($in['rules'] ?? []);
        if ($entity !== null) foreach ($this->snapshotRules() as $rule) $rules[$rule['id']] = $rule;
        $rules = array_values($rules);
        usort($rules, static fn($a, $b) => strcmp($a['id'], $b['id']));

        $start = ($this->clock)();
        $steps = [];
        $proof = [];
        foreach ($facts as $id => $fact) $proof[$id] = null;
        $stop = 'complete';
        $reason = null;
        $stepPending = false;
        $depthPending = false;

        for ($round = 1; $round <= $limits['maxDepth']; $round++) {
            $before = count($facts);
            foreach ($rules as $rule) {
                if ($this->elapsed($start) >= $limits['maxMillis']) {
                    if ($this->anyNew($rules, $facts, $byPredicate)) {
                        $stop = 'time_limit'; $reason = $this->reason('time_limit', $limits, null, count($steps)); break 2;
                    }
                    break 2;
                }
                if (count($steps) >= $limits['maxSteps']) {
                    if ($this->hasNew($rule, $facts, $byPredicate)) { $stepPending = true; $stop = 'step_limit'; $reason = $this->reason('step_limit', $limits, $rule['id'], count($steps)); break 2; }
                    continue;
                }
                foreach ($this->matches($rule['premises'], $facts, $byPredicate) as $match) {
                    $depth = 0;
                    foreach ($match['facts'] as $fid) $depth = max($depth, $facts[$fid]['depth']);
                    $depth++;
                    if ($depth > $round) continue;
                    $conclusion = $this->conclude($rule['then'], $match['binding']);
                    if ($this->exists($facts, $conclusion)) continue;
                    if (count($steps) >= $limits['maxSteps']) {
                        $stepPending = true; $stop = 'step_limit'; $reason = $this->reason('step_limit', $limits, $rule['id'], count($steps)); break 3;
                    }
                    $id = $this->nextFactId($facts);
                    $conclusion['id'] = $id;
                    $conclusion['depth'] = $depth;
                    $facts[$id] = $conclusion;
                    $byPredicate[$conclusion['predicate']][] = $id;
                    $stepId = 's' . (count($steps) + 1);
                    $steps[] = ['id' => $stepId, 'rule' => $rule['id'], 'premises' => $match['facts'], 'conclusion' => $id, 'depth' => $depth];
                    $proof[$id] = $stepId;
                }
            }
            if (count($facts) === $before) break;
        }

        if ($stop === 'complete') {
            foreach ($rules as $rule) {
                if ($this->hasBeyond($rule, $facts, $byPredicate, $limits['maxDepth'])) { $depthPending = true; $stop = 'depth_limit'; $reason = $this->reason('depth_limit', $limits, $rule['id'], count($steps)); break; }
            }
        }
        if ($stop === 'complete' && $this->elapsed($start) >= $limits['maxMillis'] && $this->anyNew($rules, $facts, $byPredicate)) {
            $stop = 'time_limit'; $reason = $this->reason('time_limit', $limits, null, count($steps));
        }
        $partial = $stop !== 'complete';
        $maxDepth = 0;
        foreach ($facts as $fact) $maxDepth = max($maxDepth, $fact['depth']);
        $ordered = [];
        foreach ($facts as $fact) $ordered[] = $fact;
        usort($ordered, static function ($a, $b) {
            return ($a['depth'] <=> $b['depth']) ?: strcmp($a['id'], $b['id']);
        });
        ksort($proof, SORT_STRING);
        return [
            'format' => self::RUN_FORMAT,
            'snapshot' => is_string($this->snapshot['version'] ?? null) ? $this->snapshot['version'] : null,
            'facts' => $ordered,
            'steps' => $steps,
            'proof' => array_map(static fn($fact, $step) => ['fact' => $fact, 'step' => $step], array_keys($proof), array_values($proof)),
            'confidence' => null,
            'partial' => $partial,
            'stop' => $stop,
            'reason' => $reason,
            'limits' => $limits,
            'used' => ['steps' => count($steps), 'facts' => count($facts), 'maxDepth' => $maxDepth, 'elapsedMs' => $this->elapsed($start)],
        ];
    }

    private function allow(array $in, array $allowed, string $route): void
    {
        foreach (array_keys($in) as $key) {
            if (!in_array($key, $allowed, true)) throw new InvalidArgumentException('Неизвестное поле ' . $route . ': ' . $key . '.');
        }
    }

    private function limits(mixed $raw): array
    {
        if ($raw === null) return self::DEFAULT_LIMITS;
        if (!is_array($raw)) throw new InvalidArgumentException('limits должен быть объектом.');
        $out = self::DEFAULT_LIMITS;
        foreach (['maxDepth' => self::MAX_DEPTH, 'maxSteps' => self::MAX_STEPS, 'maxMillis' => self::MAX_MILLIS] as $key => $max) {
            if (!array_key_exists($key, $raw)) continue;
            if (!is_int($raw[$key]) || $raw[$key] < 0 || $raw[$key] > $max) throw new InvalidArgumentException('limits.' . $key . ': целое от 0 до ' . $max . '.');
            $out[$key] = $raw[$key];
        }
        foreach (array_keys($raw) as $key) if (!in_array($key, ['maxDepth', 'maxSteps', 'maxMillis'], true)) throw new InvalidArgumentException('limits: неизвестное поле ' . $key . '.');
        return $out;
    }

    private function inputFacts(mixed $raw): array
    {
        if ($raw === null) return [];
        if (!is_array($raw) || !array_is_list($raw)) throw new InvalidArgumentException('facts: список фактов.');
        if (count($raw) > self::MAX_FACTS) throw new InvalidArgumentException('facts: не больше ' . self::MAX_FACTS . ' фактов.');
        $out = [];
        foreach ($raw as $fact) {
            if (!is_array($fact)) throw new InvalidArgumentException('Факт должен быть объектом.');
            foreach (array_keys($fact) as $key) if (!in_array($key, ['id', 'subject', 'predicate', 'object', 'source', 'confidence', 'negated'], true)) throw new InvalidArgumentException('Факт: неизвестное поле ' . $key . '.');
            $subject = $this->term($fact['subject'] ?? null, 'subject');
            $predicate = $this->predicate($fact['predicate'] ?? null);
            $object = $this->term($fact['object'] ?? null, 'object');
            $id = null;
            if (array_key_exists('id', $fact)) {
                $id = is_string($fact['id']) ? trim($fact['id']) : '';
                if (!preg_match('/^[A-Za-z0-9_-]{1,60}$/', $id)) throw new InvalidArgumentException('Факт id: 1–60 латинских букв, цифр, «_» или «-».');
            }
            $source = null;
            if (array_key_exists('source', $fact)) {
                if ($fact['source'] !== null && (!is_string($fact['source']) || mb_strlen($fact['source']) > 120)) throw new InvalidArgumentException('Факт source: строка до 120 знаков или null.');
                $source = $fact['source'];
            }
            $confidence = null;
            if (array_key_exists('confidence', $fact)) {
                if ($fact['confidence'] !== null && (!is_int($fact['confidence']) && !is_float($fact['confidence']))) throw new InvalidArgumentException('Факт confidence: число 0–1 или null.');
                if ($fact['confidence'] !== null && ($fact['confidence'] < 0 || $fact['confidence'] > 1)) throw new InvalidArgumentException('Факт confidence: число 0–1 или null.');
                $confidence = $fact['confidence'];
            }
            $negated = $fact['negated'] ?? false;
            if (!is_bool($negated)) throw new InvalidArgumentException('Факт negated: логическое значение.');
            $out[] = ['id' => $id, 'subject' => $subject, 'predicate' => $predicate, 'object' => $object, 'source' => $source,
                'confidence' => $confidence, 'negated' => $negated, 'depth' => 0];
        }
        return $out;
    }

    private function inputRules(mixed $raw): array
    {
        if ($raw === null) return [];
        if (!is_array($raw) || !array_is_list($raw)) throw new InvalidArgumentException('rules: список правил.');
        if (count($raw) > self::MAX_RULES) throw new InvalidArgumentException('rules: не больше ' . self::MAX_RULES . ' правил.');
        $out = [];
        foreach ($raw as $index => $rule) {
            if (!is_array($rule)) throw new InvalidArgumentException('Правило должно быть объектом.');
            foreach (array_keys($rule) as $key) if (!in_array($key, ['id', 'if', 'then', 'name'], true)) throw new InvalidArgumentException('Правило: неизвестное поле ' . $key . '.');
            $id = $rule['id'] ?? 'r' . ($index + 1);
            if (!is_string($id) || !preg_match('/^[A-Za-z0-9_.-]{1,60}$/', $id)) throw new InvalidArgumentException('Правило id: 1–60 латинских букв, цифр, «_», «.» или «-».');
            if (isset($out[$id])) throw new InvalidArgumentException('Повтор правила: ' . $id . '.');
            $premises = $rule['if'] ?? null;
            if (!is_array($premises) || !array_is_list($premises) || count($premises) < 1 || count($premises) > self::MAX_PREMISES) {
                throw new InvalidArgumentException('Правило ' . $id . ': if — от 1 до ' . self::MAX_PREMISES . ' посылок.');
            }
            $list = [];
            foreach ($premises as $premise) $list[] = $this->pattern($premise, $id);
            $then = $this->pattern($rule['then'] ?? null, $id, true);
            $out[$id] = ['id' => $id, 'name' => is_string($rule['name'] ?? null) ? mb_substr($rule['name'], 0, 120) : null,
                'premises' => $list, 'then' => $then];
        }
        return $out;
    }

    private function pattern(mixed $raw, string $rule, bool $single = false): array
    {
        if (!is_array($raw)) throw new InvalidArgumentException('Правило ' . $rule . ': шаблон должен быть объектом или списком из трёх значений.');
        if (array_is_list($raw)) {
            if (count($raw) !== 3) throw new InvalidArgumentException('Правило ' . $rule . ': шаблон — ровно три значения.');
            [$subject, $predicate, $object] = $raw;
        } else {
            foreach (array_keys($raw) as $key) if (!in_array($key, ['subject', 'predicate', 'object', 'negated'], true)) throw new InvalidArgumentException('Правило ' . $rule . ': неизвестное поле шаблона ' . $key . '.');
            $subject = $raw['subject'] ?? null; $predicate = $raw['predicate'] ?? null; $object = $raw['object'] ?? null;
            if (array_key_exists('negated', $raw) && !is_bool($raw['negated'])) throw new InvalidArgumentException('Правило ' . $rule . ': negated — логическое значение.');
        }
        return [$this->variable($subject, $rule), $this->predicate($predicate, $rule), $this->variable($object, $rule),
            'negated' => (bool)($raw['negated'] ?? false)];
    }

    private function term(mixed $value, string $field): string
    {
        if (!is_string($value)) throw new InvalidArgumentException($field . ': строка.');
        $value = trim($value);
        if ($value === '' || mb_strlen($value) > 200) throw new InvalidArgumentException($field . ': непустая строка до 200 знаков.');
        return $value;
    }

    private function predicate(mixed $value, string $rule = ''): string
    {
        if (!is_string($value) || !preg_match('/^[a-z][a-z0-9_]{0,39}$/', $value)) {
            throw new InvalidArgumentException(($rule !== '' ? 'Правило ' . $rule . ': ' : '') . 'predicate: строчные латинские буквы, цифры и «_», до 40 знаков.');
        }
        return $value;
    }

    private function variable(mixed $value, string $rule): string
    {
        if (!is_string($value)) throw new InvalidArgumentException('Правило ' . $rule . ': терм — строка.');
        $value = trim($value);
        if ($value === '' || mb_strlen($value) > 200) throw new InvalidArgumentException('Правило ' . $rule . ': терм — непустая строка до 200 знаков.');
        if ($value !== '_' && str_starts_with($value, '?')) {
            $name = substr($value, 1);
            if (!preg_match('/^[A-Za-z][A-Za-z0-9_]{0,39}$/', $name)) throw new InvalidArgumentException('Правило ' . $rule . ': имя переменной после «?».');
        }
        return $value;
    }

    private function put(array &$facts, array &$byPredicate, array $fact): void
    {
        $key = $this->key($fact);
        foreach ($facts as $existing) if ($this->key($existing) === $key) return;
        $id = is_string($fact['id'] ?? null) ? $fact['id'] : $this->nextFactId($facts);
        if (isset($facts[$id])) $id = $this->nextFactId($facts);
        $fact['id'] = $id;
        $fact['depth'] = 0;
        $facts[$id] = $fact;
        $byPredicate[$fact['predicate']][] = $id;
    }

    private function seed(string $entity, ?string $relation): array
    {
        $entities = [];
        foreach (is_array($this->snapshot['tables']['entity'] ?? null) ? $this->snapshot['tables']['entity'] : [] as $item) {
            if (is_array($item) && is_string($item['id'] ?? null)) $entities[$item['id']] = true;
        }
        if (!isset($entities[$entity])) return ['found' => false, 'facts' => []];
        $facts = [];
        foreach (is_array($this->snapshot['tables']['link'] ?? null) ? $this->snapshot['tables']['link'] : [] as $link) {
            if (!is_array($link) || ($link['from_id'] ?? null) !== $entity) continue;
            if ($relation !== null && ($link['rel'] ?? null) !== $relation) continue;
            $predicate = is_string($link['rel'] ?? null) ? $link['rel'] : '';
            $object = is_string($link['to_id'] ?? null) ? $link['to_id'] : '';
            if ($predicate === '' || $object === '') continue;
            $facts[] = ['subject' => $entity, 'predicate' => $predicate, 'object' => $object, 'source' => null, 'confidence' => null, 'negated' => false, 'depth' => 0];
        }
        foreach (is_array($this->snapshot['tables']['fact'] ?? null) ? $this->snapshot['tables']['fact'] : [] as $fact) {
            if (!is_array($fact) || ($fact['subject'] ?? null) !== $entity) continue;
            $predicate = is_string($fact['predicate'] ?? null) ? $fact['predicate'] : '';
            $object = is_string($fact['object'] ?? null) ? $fact['object'] : '';
            if ($predicate === '' || $object === '') continue;
            $facts[] = ['subject' => $entity, 'predicate' => $predicate, 'object' => $object, 'source' => is_string($fact['src'] ?? null) ? $fact['src'] : null,
                'confidence' => null, 'negated' => false, 'depth' => 0];
        }
        return ['found' => true, 'facts' => $facts];
    }

    private function snapshotRules(): array
    {
        $out = [];
        foreach (is_array($this->snapshot['tables']['reason'] ?? null) ? $this->snapshot['tables']['reason'] : [] as $rule) {
            if (!is_array($rule) || ($rule['kind'] ?? null) !== 'transitive') continue;
            $decoded = is_string($rule['rule'] ?? null) ? json_decode($rule['rule'], true) : ($rule['rule'] ?? null);
            $rel = is_array($decoded) ? ($decoded['rel'] ?? null) : $decoded;
            if (!is_string($rel) || !preg_match('/^[a-z][a-z0-9_]{0,39}$/', $rel)) continue;
            $id = 'transitive:' . $rel;
            $out[$id] = ['id' => $id, 'name' => 'Транзитивность ' . $rel,
                'premises' => [['?x', $rel, '?y', 'negated' => false], ['?y', $rel, '?z', 'negated' => false]],
                'then' => ['?x', $rel, '?z', 'negated' => false]];
        }
        return $out;
    }

    private function matches(array $premises, array $facts, array $byPredicate): array
    {
        $out = [];
        $walk = function (int $index, array $binding, array $ids) use (&$walk, &$out, $premises, $facts, $byPredicate): void {
            if (++$this->matchesSeen > self::MAX_MATCHES) {
                throw new InvalidArgumentException('Слишком много совпадений правил: сузьте facts/rules или пределы.');
            }
            if ($index === count($premises)) {
                if (count($out) >= self::MAX_MATCH_RESULTS) throw new InvalidArgumentException('Слишком много совпадений правил: сузьте facts/rules или пределы.');
                $out[] = ['binding' => $binding, 'facts' => $ids];
                return;
            }
            $pattern = $premises[$index];
            foreach ($byPredicate[$pattern[1]] ?? [] as $fid) {
                $fact = $facts[$fid] ?? null;
                if ($fact === null || $fact['negated'] !== (bool)($pattern['negated'] ?? false)) continue;
                $next = $this->unify($pattern[0], $fact['subject'], $binding);
                if ($next === null) continue;
                $next = $this->unify($pattern[2], $fact['object'], $next);
                if ($next === null) continue;
                $walk($index + 1, $next, array_merge($ids, [$fid]));
            }
        };
        $walk(0, [], []);
        return $out;
    }

    private function unify(string $term, string $value, array $binding): ?array
    {
        if ($term === '_') return $binding;
        if (str_starts_with($term, '?')) {
            $name = substr($term, 1);
            if (array_key_exists($name, $binding)) return $binding[$name] === $value ? $binding : null;
            $binding[$name] = $value;
            return $binding;
        }
        return $term === $value ? $binding : null;
    }

    private function conclude(array $pattern, array $binding): array
    {
        $value = static fn(string $term): string => $term !== '_' && str_starts_with($term, '?') ? (string)($binding[substr($term, 1)] ?? '') : $term;
        return ['subject' => $value($pattern[0]), 'predicate' => $pattern[1], 'object' => $value($pattern[2]),
            'source' => null, 'confidence' => null, 'negated' => (bool)($pattern['negated'] ?? false), 'depth' => 0];
    }

    private function exists(array $facts, array $fact): bool
    {
        $key = $this->key($fact);
        foreach ($facts as $item) if ($this->key($item) === $key) return true;
        return false;
    }

    private function hasNew(array $rule, array $facts, array $byPredicate): bool
    {
        foreach ($this->matches($rule['premises'], $facts, $byPredicate) as $match) {
            if (!$this->exists($facts, $this->conclude($rule['then'], $match['binding']))) return true;
        }
        return false;
    }

    private function anyNew(array $rules, array $facts, array $byPredicate): bool
    {
        foreach ($rules as $rule) if ($this->hasNew($rule, $facts, $byPredicate)) return true;
        return false;
    }

    private function hasBeyond(array $rule, array $facts, array $byPredicate, int $maxDepth): bool
    {
        foreach ($this->matches($rule['premises'], $facts, $byPredicate) as $match) {
            $depth = 1;
            foreach ($match['facts'] as $fid) $depth = max($depth, $facts[$fid]['depth'] + 1);
            if ($depth <= $maxDepth) continue;
            if (!$this->exists($facts, $this->conclude($rule['then'], $match['binding']))) return true;
        }
        return false;
    }

    private function key(array $fact): string
    {
        return $fact['subject'] . "\0" . $fact['predicate'] . "\0" . $fact['object'] . "\0" . (($fact['negated'] ?? false) ? '1' : '0');
    }

    private function nextFactId(array $facts): string
    {
        $n = count($facts) + 1;
        while (isset($facts['f' . $n])) $n++;
        return 'f' . $n;
    }

    private function reason(string $stop, array $limits, ?string $rule, int $used): array
    {
        return match ($stop) {
            'depth_limit' => ['code' => 'depth_limit', 'rule' => $rule, 'depth' => $limits['maxDepth'] + 1, 'limit' => $limits['maxDepth'],
                'message' => 'Есть применимое правило глубже предела ' . $limits['maxDepth'] . '.'],
            'step_limit' => ['code' => 'step_limit', 'rule' => $rule, 'used' => $used, 'limit' => $limits['maxSteps'],
                'message' => 'Выведено шагов ' . $used . ', предел ' . $limits['maxSteps'] . '.'],
            'time_limit' => ['code' => 'time_limit', 'rule' => $rule, 'limitMs' => $limits['maxMillis'],
                'message' => 'Истекло время вывода, предел ' . $limits['maxMillis'] . ' мс.'],
            default => null,
        };
    }

    private function elapsed(float $start): int
    {
        return (int)round(((float)($this->clock)() - $start) * 1000);
    }
}
