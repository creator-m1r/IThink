<?php
declare(strict_types=1);

/**
 * Комбинаторное порождение вариантов из известных элементов и явных ограничений.
 *
 * Вариант — набор известных элементов, а не придуманная сущность. Ограничение может пройти, провалиться или
 * остаться неизвестным; неизвестное не считается пройденным, а вариант с провалом помечается rejected.
 * Новизна относительна снимку: доля пар элементов, которых ещё нет в связях и фактах. Это не оценка
 * оригинальности в мире и не доказательство работоспособности.
 */
final class RitaCreation
{
    public const RUN_FORMAT = 'rita-create/1';
    private const MAX_ELEMENTS = 40;
    private const MAX_CONSTRAINTS = 20;
    private const MAX_VARIANTS = 100;
    private const MAX_SET = 8;
    private const MAX_MILLIS = 5000;

    private array $snapshot;
    /** @var callable(): float */
    private $clock;

    public function __construct(array $snapshot = [], ?callable $clock = null)
    {
        $this->snapshot = $snapshot;
        $this->clock = $clock ?? static fn(): float => microtime(true);
    }

    public function run(array $in): array
    {
        foreach (array_keys($in) as $key) if (!in_array($key, ['elements', 'constraints', 'limits'], true)) throw new InvalidArgumentException('Неизвестное поле create: ' . $key . '.');
        $elements = $this->elements($in['elements'] ?? null);
        $constraints = $this->constraints($in['constraints'] ?? []);
        $limits = $this->limits($in['limits'] ?? null, count($elements));
        $pairs = $this->knownPairs($elements);
        $start = ($this->clock)();
        $variants = [];
        $total = $this->countCombinations(count($elements), $limits['maxElements']);
        $stop = 'complete';
        $reason = null;
        $truncated = false;

        for ($size = $limits['maxElements']; $size >= 1 && count($variants) < $limits['maxVariants']; $size--) {
            if ((($this->clock)() - $start) * 1000 >= $limits['maxMillis']) {
                $stop = 'time_limit'; $reason = ['code' => 'time_limit', 'limitMs' => $limits['maxMillis'], 'message' => 'Истекло время порождения вариантов.']; break;
            }
            foreach ($this->combinations($elements, $size) as $combo) {
                if (count($variants) >= $limits['maxVariants']) { $truncated = true; break 2; }
                if ((($this->clock)() - $start) * 1000 >= $limits['maxMillis']) {
                    $stop = 'time_limit'; $reason = ['code' => 'time_limit', 'limitMs' => $limits['maxMillis'], 'message' => 'Истекло время порождения вариантов.']; break 2;
                }
                $statuses = [];
                $rejected = false;
                $unknown = false;
                foreach ($constraints as $constraint) {
                    $result = $this->check($constraint, $combo, $elements);
                    $statuses[] = $result;
                    if ($result['status'] === 'fail') $rejected = true;
                    if ($result['status'] === 'unknown') $unknown = true;
                }
                $variants[] = [
                    'id' => 'v' . (count($variants) + 1),
                    'elements' => $combo,
                    'constraints' => $statuses,
                    'novelty' => $this->novelty($combo, $pairs),
                    'status' => $rejected ? 'rejected' : 'candidate',
                    'unknown' => $unknown,
                ];
            }
        }
        if ($stop === 'complete' && $total > count($variants)) {
            $stop = 'step_limit'; $truncated = true;
            $reason = ['code' => 'step_limit', 'used' => count($variants), 'limit' => $limits['maxVariants'],
                'message' => 'Показано вариантов ' . count($variants) . ' из ' . $total . '; продолжение — больший maxVariants.'];
        }
        return [
            'format' => self::RUN_FORMAT,
            'snapshot' => is_string($this->snapshot['version'] ?? null) ? $this->snapshot['version'] : null,
            'variants' => $variants,
            'partial' => $stop !== 'complete',
            'stop' => $stop,
            'reason' => $reason,
            'limits' => $limits,
            'used' => ['variants' => count($variants), 'combinations' => $total, 'elements' => count($elements),
                'elapsedMs' => (int)round((($this->clock)() - $start) * 1000)],
        ];
    }

    private function elements(mixed $raw): array
    {
        if (!is_array($raw) || !array_is_list($raw) || count($raw) < 1 || count($raw) > self::MAX_ELEMENTS) {
            throw new InvalidArgumentException('elements: от 1 до ' . self::MAX_ELEMENTS . ' известных элементов.');
        }
        $known = [];
        foreach (is_array($this->snapshot['tables']['entity'] ?? null) ? $this->snapshot['tables']['entity'] : [] as $entity) {
            if (is_array($entity) && is_string($entity['id'] ?? null)) $known[$entity['id']] = true;
        }
        foreach (is_array($this->snapshot['tables']['product'] ?? null) ? $this->snapshot['tables']['product'] : [] as $product) {
            if (is_array($product) && is_string($product['name'] ?? null)) $known[$product['name']] = true;
        }
        $out = [];
        foreach ($raw as $element) {
            if (!is_string($element) || trim($element) === '' || mb_strlen(trim($element)) > 60) throw new InvalidArgumentException('Элемент: непустая строка до 60 знаков.');
            $element = trim($element);
            if (!isset($known[$element])) throw new InvalidArgumentException('Неизвестный элемент: ' . $element . '.');
            if (in_array($element, $out, true)) throw new InvalidArgumentException('Повтор элемента: ' . $element . '.');
            $out[] = $element;
        }
        sort($out, SORT_STRING);
        return $out;
    }

    private function constraints(mixed $raw): array
    {
        if (!is_array($raw) || !array_is_list($raw) || count($raw) > self::MAX_CONSTRAINTS) throw new InvalidArgumentException('constraints: список до ' . self::MAX_CONSTRAINTS . ' ограничений.');
        $out = [];
        foreach ($raw as $index => $constraint) {
            if (!is_array($constraint)) throw new InvalidArgumentException('Ограничение должно быть объектом.');
            foreach (array_keys($constraint) as $key) if (!in_array($key, ['id', 'requires', 'forbids', 'minCount', 'maxCount'], true)) throw new InvalidArgumentException('Ограничение: неизвестное поле ' . $key . '.');
            $id = $constraint['id'] ?? 'c' . ($index + 1);
            if (!is_string($id) || !preg_match('/^[A-Za-z0-9_.-]{1,60}$/', $id)) throw new InvalidArgumentException('Ограничение id: 1–60 латинских букв, цифр, «_», «.» или «-».');
            $requires = $this->ids($constraint['requires'] ?? [], 'requires', $id);
            $forbids = $this->ids($constraint['forbids'] ?? [], 'forbids', $id);
            $min = $constraint['minCount'] ?? null;
            $max = $constraint['maxCount'] ?? null;
            foreach (['minCount' => $min, 'maxCount' => $max] as $field => $value) {
                if ($value !== null && (!is_int($value) || $value < 0 || $value > self::MAX_SET)) throw new InvalidArgumentException('Ограничение ' . $id . ': ' . $field . ' — целое от 0 до ' . self::MAX_SET . '.');
            }
            if ($min === null && $max === null && $requires === [] && $forbids === []) throw new InvalidArgumentException('Ограничение ' . $id . ': нужно requires, forbids, minCount или maxCount.');
            if ($min !== null && $max !== null && $min > $max) throw new InvalidArgumentException('Ограничение ' . $id . ': minCount больше maxCount.');
            $out[] = ['id' => $id, 'requires' => $requires, 'forbids' => $forbids, 'minCount' => $min, 'maxCount' => $max];
        }
        return $out;
    }

    private function ids(mixed $raw, string $field, string $constraint): array
    {
        if ($raw === null) return [];
        if (!is_array($raw) || !array_is_list($raw)) throw new InvalidArgumentException('Ограничение ' . $constraint . ': ' . $field . ' — список идентификаторов.');
        $out = [];
        foreach ($raw as $value) {
            if (!is_string($value) || trim($value) === '' || mb_strlen(trim($value)) > 60) throw new InvalidArgumentException('Ограничение ' . $constraint . ': ' . $field . ' — непустые строки до 60 знаков.');
            if (in_array(trim($value), $out, true)) continue;
            $out[] = trim($value);
        }
        return $out;
    }

    private function limits(mixed $raw, int $count): array
    {
        $out = ['maxVariants' => 20, 'maxElements' => min(4, $count), 'maxMillis' => 1000];
        if ($raw === null) return $out;
        if (!is_array($raw)) throw new InvalidArgumentException('limits должен быть объектом.');
        foreach (array_keys($raw) as $key) if (!in_array($key, ['maxVariants', 'maxElements', 'maxMillis'], true)) throw new InvalidArgumentException('limits: неизвестное поле ' . $key . '.');
        if (array_key_exists('maxVariants', $raw)) {
            if (!is_int($raw['maxVariants']) || $raw['maxVariants'] < 1 || $raw['maxVariants'] > self::MAX_VARIANTS) throw new InvalidArgumentException('limits.maxVariants: целое от 1 до ' . self::MAX_VARIANTS . '.');
            $out['maxVariants'] = $raw['maxVariants'];
        }
        if (array_key_exists('maxElements', $raw)) {
            if (!is_int($raw['maxElements']) || $raw['maxElements'] < 1 || $raw['maxElements'] > min(self::MAX_SET, $count)) throw new InvalidArgumentException('limits.maxElements: целое от 1 до ' . min(self::MAX_SET, $count) . '.');
            $out['maxElements'] = $raw['maxElements'];
        }
        if (array_key_exists('maxMillis', $raw)) {
            if (!is_int($raw['maxMillis']) || $raw['maxMillis'] < 0 || $raw['maxMillis'] > self::MAX_MILLIS) throw new InvalidArgumentException('limits.maxMillis: целое от 0 до ' . self::MAX_MILLIS . '.');
            $out['maxMillis'] = $raw['maxMillis'];
        }
        return $out;
    }

    private function check(array $constraint, array $combo, array $universe): array
    {
        $evidence = [];
        $status = 'pass';
        foreach ($constraint['requires'] as $required) {
            if (!in_array($required, $universe, true)) { $status = 'unknown'; $evidence[] = 'unknown-element:' . $required; continue; }
            if (!in_array($required, $combo, true)) { $status = 'fail'; $evidence[] = 'missing:' . $required; }
        }
        foreach ($constraint['forbids'] as $forbidden) {
            if (in_array($forbidden, $combo, true)) { $status = 'fail'; $evidence[] = 'forbidden:' . $forbidden; }
        }
        $count = count($combo);
        if ($constraint['minCount'] !== null && $count < $constraint['minCount']) { $status = 'fail'; $evidence[] = 'minCount:' . $constraint['minCount']; }
        if ($constraint['maxCount'] !== null && $count > $constraint['maxCount']) { $status = 'fail'; $evidence[] = 'maxCount:' . $constraint['maxCount']; }
        if ($status === 'pass' && $evidence !== []) $status = 'unknown';
        return ['id' => $constraint['id'], 'status' => $status, 'evidence' => $evidence];
    }

    private function knownPairs(array $elements): array
    {
        $set = [];
        $mark = static function (string $a, string $b) use (&$set): void {
            if ($a === $b) return;
            $pair = strcmp($a, $b) < 0 ? $a . "\0" . $b : $b . "\0" . $a;
            $set[$pair] = true;
        };
        $universe = array_fill_keys($elements, true);
        foreach (is_array($this->snapshot['tables']['link'] ?? null) ? $this->snapshot['tables']['link'] : [] as $link) {
            if (!is_array($link)) continue;
            $from = is_string($link['from_id'] ?? null) ? $link['from_id'] : '';
            $to = is_string($link['to_id'] ?? null) ? $link['to_id'] : '';
            if (isset($universe[$from], $universe[$to])) $mark($from, $to);
        }
        foreach (is_array($this->snapshot['tables']['fact'] ?? null) ? $this->snapshot['tables']['fact'] : [] as $fact) {
            if (!is_array($fact)) continue;
            $subject = is_string($fact['subject'] ?? null) ? $fact['subject'] : '';
            $object = is_string($fact['object'] ?? null) ? $fact['object'] : '';
            if (isset($universe[$subject], $universe[$object])) $mark($subject, $object);
        }
        return $set;
    }

    private function novelty(array $combo, array $pairs): array
    {
        $total = (int)(count($combo) * (count($combo) - 1) / 2);
        if ($total === 0) return ['score' => 1.0, 'method' => 'link-pair-novelty/1', 'reference' => 'snapshot-links'];
        $known = 0;
        for ($i = 0; $i < count($combo); $i++) for ($j = $i + 1; $j < count($combo); $j++) {
            $a = $combo[$i]; $b = $combo[$j];
            $pair = strcmp($a, $b) < 0 ? $a . "\0" . $b : $b . "\0" . $a;
            if (isset($pairs[$pair])) $known++;
        }
        return ['score' => round(($total - $known) / $total, 4), 'method' => 'link-pair-novelty/1', 'reference' => 'snapshot-links'];
    }

    private function countCombinations(int $n, int $max): int
    {
        $total = 0;
        for ($k = 1; $k <= $max; $k++) {
            $c = 1;
            for ($i = 1; $i <= $k; $i++) $c = intdiv($c * ($n - $i + 1), $i);
            $total += $c;
            if ($total > 1000000) return 1000000;
        }
        return $total;
    }

    /** @return iterable<list<string>> */
    private function combinations(array $items, int $size): iterable
    {
        $n = count($items);
        if ($size < 1 || $size > $n) return;
        $index = range(0, $size - 1);
        while (true) {
            $combo = [];
            foreach ($index as $i) $combo[] = $items[$i];
            yield $combo;
            $i = $size - 1;
            while ($i >= 0 && $index[$i] === $n - $size + $i) $i--;
            if ($i < 0) return;
            $index[$i]++;
            for ($j = $i + 1; $j < $size; $j++) $index[$j] = $index[$j - 1] + 1;
        }
    }
}
