<?php
declare(strict_types=1);

require_once __DIR__ . '/../knowledge/registry/RitaAlgorithmCatalog.php';

/**
 * Доверенное исполнение цепочки алгоритмов Риты.
 *
 * Цепочка — данные ограниченного языка: шаги со ссылками на уже выполненные шаги. Имена алгоритмов берутся только
 * из закрытого каталога PHP-обработчиков; пути и произвольный код из запроса не исполняются. Исполнитель проверяет
 * направленный ациклический граф, считает глубину, останавливается по бюджету (глубина, шаги, время) и возвращает
 * частичный результат с причиной. Возобновление — по снимку выполненных шагов и израсходованного бюджета; снимок
 * привязан к хешу определения цепочки, поэтому после правки шагов продолжить старую цепочку нельзя. Снимок не
 * подписан: восстановленные результаты не пересчитываются и не являются доказательством их истинности.
 */
final class RitaChain
{
    public const RUN_FORMAT = 'rita-chain/1';
    public const REGISTRY_FORMAT = 'rita-chain-registry/1';
    public const RESUME_FORMAT = 'rita-chain-resume/1';
    public const SPEC_FORMAT = 'rita-chain-spec/1';
    public const MAX_STEPS = 64;
    public const MAX_DEPTH = 64;
    public const MAX_MILLIS = 60000;
    public const DEFAULT_LIMITS = ['maxDepth' => 32, 'maxSteps' => 32, 'maxMillis' => 5000];
    public const LINK_TYPES = ['calls', 'uses', 'feeds', 'composes'];
    public const STOP_REASONS = ['complete', 'depth_limit', 'step_limit', 'time_limit', 'cancelled'];

    /** @var array<string, array> */
    private array $algorithms;
    /** @var callable(): float секунды с дробной частью */
    private $clock;
    /** @var callable(string, array): mixed */
    private $invoke;

    public function __construct(?array $algorithms = null, ?callable $clock = null, ?callable $invoke = null)
    {
        $entries = $algorithms ?? RitaAlgorithmCatalog::all();
        $this->algorithms = [];
        foreach ($entries as $entry) {
            if (!is_array($entry) || !isset($entry['id'], $entry['version'])) continue;
            if (($entry['environment'] ?? 'php') !== 'php') continue;
            $this->algorithms[(string)$entry['id']] = $entry;
        }
        $this->clock = $clock ?? static fn(): float => microtime(true);
        $this->invoke = $invoke ?? static fn(string $id, array $args): mixed => RitaAlgorithmCatalog::invoke($id, $args);
    }

    /**
     * Реестр связей: PHP-алгоритмы, контракты и явные рёбра calls/uses/feeds/composes.
     * Зависимости каталога — uses (потребитель использует зависимость), цепочка — composes.
     */
    public static function registry(?array $algorithms = null): array
    {
        $entries = $algorithms ?? RitaAlgorithmCatalog::all();
        $nodes = []; $edges = []; $missing = []; $entriesPhp = [];
        $chain = [
            'id' => 'rita.chain.run', 'version' => '1', 'environment' => 'php', 'state' => 'registered',
            'purpose' => 'Исполнение доверенной цепочки PHP-алгоритмов с бюджетами и возобновлением.',
            'location' => 'Rita/brain/reasoning/RitaChain.php', 'handler' => 'RitaChain::run',
            'inputs' => 'steps: шаги {id, algorithm, args, dependsOn}; limits: maxDepth, maxSteps, maxMillis; resume: снимок',
            'output' => 'Шаги, результаты, причина остановки, частичный результат и снимок продолжения',
            'limitations' => 'Только зарегистрированные PHP-алгоритмы; время проверяется между шагами, не внутри вызова.',
            'dependencies' => [], 'sourceHash' => hash_file('sha256', __FILE__),
        ];
        foreach ($entries as $entry) {
            if (!is_array($entry) || !isset($entry['id'], $entry['version'])) continue;
            if (($entry['environment'] ?? 'php') !== 'php') continue;
            $entriesPhp[] = $entry;
        }
        foreach (array_merge([$chain], $entriesPhp) as $item) {
            if (!is_array($item) || !isset($item['id'], $item['version'])) continue;
            $key = 'algorithm:' . $item['id'] . '@' . $item['version'];
            if (isset($nodes[$key])) throw new LogicException('Повторная версия алгоритма: ' . $key);
            $nodes[$key] = [
                'key' => $key, 'kind' => 'algorithm', 'id' => $item['id'], 'version' => $item['version'],
                'environment' => $item['environment'] ?? null, 'state' => $item['state'] ?? 'registered',
                'sourceHash' => $item['sourceHash'] ?? null,
                'dependencies' => $item['dependencies'] ?? [],
                'contract' => [
                    'inputs' => $item['inputs'] ?? null, 'output' => $item['output'] ?? null,
                    'limitations' => $item['limitations'] ?? null,
                ],
            ];
        }
        foreach ($entriesPhp as $item) {
            $from = 'algorithm:' . $item['id'] . '@' . $item['version'];
            foreach ($item['dependencies'] ?? [] as $dep) {
                if (!is_array($dep) || !isset($dep['id'], $dep['version'])) continue;
                $to = 'algorithm:' . $dep['id'] . '@' . $dep['version'];
                $edge = ['from' => $from, 'to' => $to, 'type' => 'uses', 'source' => 'trusted-catalog'];
                $edgeKey = $from . "\0" . $to . "\0uses";
                if (isset($nodes[$to])) $edges[$edgeKey] = $edge;
                else $missing[$edgeKey] = $edge;
            }
        }
        $chainKey = 'algorithm:' . $chain['id'] . '@' . $chain['version'];
        foreach ($entriesPhp as $item) {
            $to = 'algorithm:' . $item['id'] . '@' . $item['version'];
            $edgeKey = $chainKey . "\0" . $to . "\0composes";
            $edges[$edgeKey] = ['from' => $chainKey, 'to' => $to, 'type' => 'composes', 'source' => 'trusted-catalog'];
        }
        ksort($nodes, SORT_STRING); ksort($edges, SORT_STRING); ksort($missing, SORT_STRING);
        $cycles = self::cycles($nodes, $edges);
        return ['format' => self::REGISTRY_FORMAT, 'nodes' => array_values($nodes), 'edges' => array_values($edges),
            'cycles' => $cycles, 'missingDependencies' => array_values($missing)];
    }

    /**
     * Выполнить цепочку. $resume — снимок из предыдущего ответа; $cancel — остановка перед следующим шагом.
     * Ошибка входных данных или алгоритма — InvalidArgumentException; исчерпанный бюджет — не ошибка, а partial.
     */
    public function run(array $spec, ?array $resume = null, bool $cancel = false): array
    {
        $steps = $this->normalize($spec);
        $limits = $this->limits($spec['limits'] ?? null);
        $hash = $this->fingerprint($steps);
        $state = $this->resumeState($resume, $hash, $steps);
        $done = $state['done'];
        $stepsUsed = $state['used']['steps'];
        $priorElapsed = $state['used']['elapsedMs'];

        $start = ($this->clock)();
        $elapsed = $priorElapsed;
        $executed = []; $resumed = []; $stop = 'complete'; $reason = null;
        foreach ($steps as $step) {
            $id = $step['id'];
            if (array_key_exists($id, $done)) { $resumed[$id] = true; continue; }
            $elapsed = $this->elapsedMs($priorElapsed, $start);
            if ($cancel) {
                $stop = 'cancelled';
                $reason = ['code' => 'cancelled', 'step' => $id, 'message' => 'Остановка запрошена до шага ' . $id . '.'];
                break;
            }
            if ($step['depth'] > $limits['maxDepth']) {
                $stop = 'depth_limit';
                $reason = ['code' => 'depth_limit', 'step' => $id, 'depth' => $step['depth'], 'limit' => $limits['maxDepth'],
                    'message' => 'Глубина шага ' . $id . ' (' . $step['depth'] . ') больше предела ' . $limits['maxDepth'] . '.'];
                break;
            }
            if ($stepsUsed >= $limits['maxSteps']) {
                $stop = 'step_limit';
                $reason = ['code' => 'step_limit', 'step' => $id, 'used' => $stepsUsed, 'limit' => $limits['maxSteps'],
                    'message' => 'Выполнено шагов ' . $stepsUsed . ', предел ' . $limits['maxSteps'] . '.'];
                break;
            }
            if ($elapsed >= $limits['maxMillis']) {
                $stop = 'time_limit';
                $reason = ['code' => 'time_limit', 'step' => $id, 'usedMs' => $elapsed, 'limitMs' => $limits['maxMillis'],
                    'message' => 'Истекло ' . $elapsed . ' мс, предел ' . $limits['maxMillis'] . ' мс.'];
                break;
            }
            $args = $this->resolve($step['args'], $done, $id);
            try {
                $done[$id] = ($this->invoke)($step['algorithm'], $args);
            } catch (InvalidArgumentException | TypeError $e) {
                throw new InvalidArgumentException('Шаг ' . $id . ': ' . $e->getMessage(), 0, $e);
            }
            $stepsUsed++;
            $executed[$id] = true;
            $elapsed = $this->elapsedMs($priorElapsed, $start);
            if ($elapsed >= $limits['maxMillis'] && count($done) < count($steps)) {
                $stop = 'time_limit';
                $reason = ['code' => 'time_limit', 'step' => $id, 'usedMs' => $elapsed, 'limitMs' => $limits['maxMillis'],
                    'message' => 'Истекло ' . $elapsed . ' мс после шага ' . $id . ', предел ' . $limits['maxMillis'] . ' мс.'];
                break;
            }
        }
        $next = null;
        foreach ($steps as $step) if (!array_key_exists($step['id'], $done)) { $next = $step['id']; break; }
        $partial = $stop !== 'complete' || $next !== null;
        if ($next === null && $stop !== 'complete') { $stop = 'complete'; $reason = null; $partial = false; }

        $maxDepthUsed = 0;
        $shown = [];
        foreach ($steps as $step) {
            $id = $step['id'];
            $status = isset($executed[$id]) ? 'done' : (isset($resumed[$id]) ? 'resumed' : 'pending');
            if ($status !== 'pending') $maxDepthUsed = max($maxDepthUsed, $step['depth']);
            $item = ['id' => $id, 'algorithm' => $step['algorithm'], 'depth' => $step['depth'], 'status' => $status];
            if ($status !== 'pending') $item['result'] = $done[$id];
            $shown[] = $item;
        }
        return [
            'format' => self::RUN_FORMAT,
            'chain' => $hash,
            'steps' => $shown,
            'results' => self::map($done),
            'partial' => $partial,
            'stop' => $stop,
            'reason' => $reason,
            'next' => $partial ? $next : null,
            'limits' => $limits,
            'used' => ['steps' => $stepsUsed, 'maxDepth' => $maxDepthUsed, 'elapsedMs' => $elapsed],
            'resume' => $partial ? ['format' => self::RESUME_FORMAT, 'chain' => $hash, 'done' => self::map($done),
                'used' => ['steps' => $stepsUsed, 'elapsedMs' => $elapsed]] : null,
        ];
    }

    /** Проверка и топологический порядок шагов; цикл, повтор, чужой алгоритм и ссылка на себя отклоняются. */
    private function normalize(array $spec): array
    {
        if (!isset($spec['steps']) || !is_array($spec['steps']) || !array_is_list($spec['steps']) || $spec['steps'] === []) {
            throw new InvalidArgumentException('Нужен непустой список шагов steps.');
        }
        if (count($spec['steps']) > self::MAX_STEPS) throw new InvalidArgumentException('Шагов больше предела ' . self::MAX_STEPS . '.');
        $byId = [];
        foreach ($spec['steps'] as $index => $step) {
            if (!is_array($step) || array_is_list($step)) throw new InvalidArgumentException('Шаг ' . ($index + 1) . ' должен быть объектом.');
            foreach (array_keys($step) as $key) {
                if (!in_array($key, ['id', 'algorithm', 'args', 'dependsOn'], true)) {
                    throw new InvalidArgumentException('Неизвестное поле шага: ' . $key . '.');
                }
            }
            $id = $step['id'] ?? null;
            if (!is_string($id) || !preg_match('/^[A-Za-z0-9_-]{1,40}$/', $id)) {
                throw new InvalidArgumentException('Идентификатор шага — 1–40 латинских букв, цифр, _ или -.');
            }
            if (isset($byId[$id])) throw new InvalidArgumentException('Повтор шага: ' . $id . '.');
            $algorithm = $step['algorithm'] ?? null;
            if (!is_string($algorithm) || !isset($this->algorithms[$algorithm])) {
                throw new InvalidArgumentException('Неизвестный PHP-алгоритм: ' . (is_string($algorithm) ? $algorithm : ''));
            }
            $args = $step['args'] ?? [];
            if (!is_array($args)) throw new InvalidArgumentException('args шага ' . $id . ' должен быть объектом.');
            $deps = $step['dependsOn'] ?? [];
            if (!is_array($deps) || !array_is_list($deps)) throw new InvalidArgumentException('dependsOn шага ' . $id . ' должен быть списком.');
            $clean = [];
            foreach ($deps as $dep) {
                if (!is_string($dep) || $dep === '') throw new InvalidArgumentException('Зависимость шага ' . $id . ' должна быть идентификатором.');
                if ($dep === $id) throw new InvalidArgumentException('Шаг ' . $id . ' не может зависеть от себя.');
                $clean[$dep] = true;
            }
            $byId[$id] = ['id' => $id, 'algorithm' => $algorithm, 'args' => $args, 'dependsOn' => array_keys($clean)];
        }
        foreach ($byId as $id => &$step) {
            $refs = [];
            $this->references($step['args'], $refs);
            foreach ($refs as $ref) {
                if (!isset($byId[$ref])) throw new InvalidArgumentException('Нет шага по ссылке: ' . $ref . '.');
                if ($ref === $id) throw new InvalidArgumentException('Шаг ' . $id . ' ссылается на себя.');
                if (!in_array($ref, $step['dependsOn'], true)) $step['dependsOn'][] = $ref;
            }
            sort($step['dependsOn'], SORT_STRING);
            foreach ($step['dependsOn'] as $dep) if (!isset($byId[$dep])) throw new InvalidArgumentException('Неизвестная зависимость ' . $id . ': ' . $dep . '.');
        }
        unset($step);

        $indegree = []; $out = [];
        foreach ($byId as $id => $step) { $indegree[$id] = count($step['dependsOn']); $out[$id] = []; }
        foreach ($byId as $id => $step) foreach ($step['dependsOn'] as $dep) $out[$dep][] = $id;
        $ready = []; foreach ($indegree as $id => $degree) if ($degree === 0) $ready[] = $id;
        sort($ready, SORT_STRING);
        $order = [];
        while ($ready) {
            $id = array_shift($ready);
            $order[] = $id;
            foreach ($out[$id] as $next) {
                if (--$indegree[$next] === 0) { $ready[] = $next; sort($ready, SORT_STRING); }
            }
        }
        if (count($order) !== count($byId)) {
            $left = array_values(array_diff(array_keys($byId), $order));
            sort($left, SORT_STRING);
            throw new InvalidArgumentException('Цикл цепочки: ' . implode(' → ', $left) . '.');
        }
        $depth = [];
        $steps = [];
        foreach ($order as $id) {
            $d = 1;
            foreach ($byId[$id]['dependsOn'] as $dep) $d = max($d, $depth[$dep] + 1);
            if ($d > self::MAX_DEPTH) throw new InvalidArgumentException('Глубина больше предела ' . self::MAX_DEPTH . '.');
            $depth[$id] = $d;
            $steps[] = ['id' => $id, 'algorithm' => $byId[$id]['algorithm'], 'args' => $byId[$id]['args'],
                'dependsOn' => $byId[$id]['dependsOn'], 'depth' => $d];
        }
        return $steps;
    }

    private function limits(mixed $raw): array
    {
        if ($raw === null) return self::DEFAULT_LIMITS;
        if (!is_array($raw) || ($raw !== [] && array_is_list($raw))) throw new InvalidArgumentException('limits должен быть объектом.');
        $limits = self::DEFAULT_LIMITS;
        foreach ($raw as $key => $value) {
            if (!in_array($key, ['maxDepth', 'maxSteps', 'maxMillis'], true)) throw new InvalidArgumentException('Неизвестный предел: ' . $key . '.');
            if (!is_int($value) || $value < 0) throw new InvalidArgumentException('Предел ' . $key . ' — целое неотрицательное число.');
            $limits[$key] = $value;
        }
        if ($limits['maxDepth'] > self::MAX_DEPTH) throw new InvalidArgumentException('maxDepth больше ' . self::MAX_DEPTH . '.');
        if ($limits['maxSteps'] > self::MAX_STEPS) throw new InvalidArgumentException('maxSteps больше ' . self::MAX_STEPS . '.');
        if ($limits['maxMillis'] > self::MAX_MILLIS) throw new InvalidArgumentException('maxMillis больше ' . self::MAX_MILLIS . '.');
        return $limits;
    }

    private function references(mixed $value, array &$refs): void
    {
        if (!is_array($value)) return;
        if (array_key_exists('$step', $value)) {
            foreach (array_keys($value) as $key) if (!in_array($key, ['$step', 'path'], true)) {
                throw new InvalidArgumentException('В ссылке допустимы только $step и path.');
            }
            if (!is_string($value['$step']) || $value['$step'] === '') throw new InvalidArgumentException('Ссылка $step должна быть идентификатором шага.');
            if (array_key_exists('path', $value)) {
                if (!is_array($value['path']) || !array_is_list($value['path'])) throw new InvalidArgumentException('path ссылки должен быть списком.');
                foreach ($value['path'] as $part) if (!is_string($part) && !is_int($part)) throw new InvalidArgumentException('path ссылки — строки или числа.');
            }
            $refs[] = $value['$step'];
            return;
        }
        foreach ($value as $item) $this->references($item, $refs);
    }

    private function resolve(mixed $value, array $done, string $step): mixed
    {
        if (!is_array($value)) return $value;
        if (array_key_exists('$step', $value)) {
            $ref = $value['$step'];
            if (!array_key_exists($ref, $done)) throw new InvalidArgumentException('Шаг ' . $step . ' ссылается на невыполненный шаг ' . $ref . '.');
            $result = $done[$ref];
            foreach ($value['path'] ?? [] as $part) {
                if (!is_array($result) || !array_key_exists($part, $result)) {
                    throw new InvalidArgumentException('Шаг ' . $step . ': в результате ' . $ref . ' нет пути ' . (string)$part . '.');
                }
                $result = $result[$part];
            }
            return $result;
        }
        $out = [];
        foreach ($value as $key => $item) $out[$key] = $this->resolve($item, $done, $step);
        return $out;
    }

    private function resumeState(?array $resume, string $hash, array $steps): array
    {
        if ($resume === null) return ['done' => [], 'used' => ['steps' => 0, 'elapsedMs' => 0]];
        if (!is_array($resume) || array_is_list($resume)) throw new InvalidArgumentException('resume должен быть объектом.');
        if (($resume['format'] ?? null) !== self::RESUME_FORMAT) throw new InvalidArgumentException('Неизвестный формат resume.');
        if (($resume['chain'] ?? null) !== $hash) throw new InvalidArgumentException('Снимок относится к другому определению цепочки.');
        $done = $resume['done'] ?? null;
        if (is_object($done)) $done = (array)$done;
        if (!is_array($done) || ($done !== [] && array_is_list($done))) throw new InvalidArgumentException('resume.done должен быть объектом.');
        $used = $resume['used'] ?? null;
        if (!is_array($used) || !isset($used['steps'], $used['elapsedMs']) || !is_int($used['steps']) || !is_int($used['elapsedMs'])
            || $used['steps'] < 0 || $used['elapsedMs'] < 0) {
            throw new InvalidArgumentException('resume.used должен содержать неотрицательные steps и elapsedMs.');
        }
        $known = array_fill_keys(array_column($steps, 'id'), true);
        foreach (array_keys($done) as $id) if (!isset($known[$id])) throw new InvalidArgumentException('В resume неизвестный шаг: ' . $id . '.');
        $prefix = true;
        foreach ($steps as $step) {
            $has = array_key_exists($step['id'], $done);
            if ($has && !$prefix) throw new InvalidArgumentException('resume должен содержать выполненные шаги подряд.');
            if (!$has) $prefix = false;
        }
        if ($used['steps'] !== count($done)) throw new InvalidArgumentException('resume.used.steps не совпадает с числом выполненных шагов.');
        return ['done' => $done, 'used' => ['steps' => $used['steps'], 'elapsedMs' => $used['elapsedMs']]];
    }

    private function elapsedMs(int $prior, float $start): int
    {
        $delta = (int)round(((($this->clock)()) - $start) * 1000);
        return $prior + max(0, $delta);
    }

    private function fingerprint(array $steps): string
    {
        $plain = [];
        foreach ($steps as $step) $plain[] = ['id' => $step['id'], 'algorithm' => $step['algorithm'],
            'args' => $step['args'], 'dependsOn' => $step['dependsOn']];
        $payload = $this->canonical(['format' => self::SPEC_FORMAT, 'steps' => $plain]);
        return hash('sha256', json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
    }

    /** Пустой результат должен остаться JSON-объектом, а не пустым списком PHP. */
    private static function map(array $value): array|object
    {
        return $value === [] ? new stdClass() : $value;
    }

    private function canonical(mixed $value): mixed
    {
        if (!is_array($value)) return $value;
        if (array_is_list($value)) return array_map(fn($item) => $this->canonical($item), $value);
        ksort($value, SORT_STRING);
        foreach ($value as $key => $item) $value[$key] = $this->canonical($item);
        return $value;
    }

    private static function cycles(array $nodes, array $edges): array
    {
        $reach = [];
        foreach ($nodes as $key => $_) {
            $seen = []; $stack = [$key];
            while ($stack) {
                $current = array_pop($stack);
                foreach ($edges as $edge) if ($edge['from'] === $current && !isset($seen[$edge['to']])) {
                    $seen[$edge['to']] = true; $stack[] = $edge['to'];
                }
            }
            $reach[$key] = $seen;
        }
        $cycles = []; $assigned = [];
        foreach ($nodes as $key => $_) {
            if (isset($assigned[$key]) || !isset($reach[$key][$key])) continue;
            $component = [];
            foreach ($nodes as $other => $_node) if (isset($reach[$key][$other], $reach[$other][$key])) {
                $component[] = $other; $assigned[$other] = true;
            }
            $cycles[] = $component;
        }
        return $cycles;
    }
}
