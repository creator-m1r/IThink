<?php
declare(strict_types=1);

/**
 * Структурная аналогия: сопоставление подграфов снимка и перенос как гипотеза.
 *
 * Обход начинается с пары source → target и идёт по одноимённым связям: соседи сопоставляются в устойчивом
 * порядке, поэтому результат воспроизводим. Совпавшие рёбра — доказательство структуры, а не вывод о мире.
 * Отсутствующее у цели ребро, чей сосед уже сопоставлен, возвращается как hypothesis с основанием; это
 * приглашение к проверке, а не новый факт. При нехватке общих связей задаётся вопрос, а не угадывается ответ.
 */
final class RitaAssociation
{
    public const RUN_FORMAT = 'rita-analogy/1';
    private const MAX_NODES = 100;
    private const MAX_TRANSFERS = 20;
    private const MAX_MILLIS = 2000;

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
        foreach (array_keys($in) as $key) if (!in_array($key, ['source', 'target', 'limit'], true)) throw new InvalidArgumentException('Неизвестное поле analogy: ' . $key . '.');
        $source = $this->id($in['source'] ?? null, 'source');
        $target = $this->id($in['target'] ?? null, 'target');
        if ($source === $target) throw new InvalidArgumentException('source и target должны различаться.');
        $limit = $in['limit'] ?? self::MAX_NODES;
        if (!is_int($limit) || $limit < 1 || $limit > self::MAX_NODES) throw new InvalidArgumentException('limit: целое от 1 до ' . self::MAX_NODES . '.');
        $entities = $this->entities();
        if (!isset($entities[$source]) || !isset($entities[$target])) throw new MirProblem(404, 'NOT_FOUND', 'Сущность не найдена.');
        $edges = $this->edges();
        $start = ($this->clock)();

        $mapping = [[$source, $target]];
        $known = [$source => $target];
        $used = [$target => true];
        $matched = [];
        for ($i = 0; $i < count($mapping); $i++) {
            if (($this->clock)() - $start > self::MAX_MILLIS / 1000) break;
            [$left, $right] = $mapping[$i];
            $leftEdges = $edges[$left] ?? [];
            $rightEdges = $edges[$right] ?? [];
            $relations = array_keys($leftEdges);
            sort($relations, SORT_STRING);
            foreach ($relations as $relation) {
                if (!isset($rightEdges[$relation])) continue;
                $leftNeighbors = $leftEdges[$relation];
                $rightNeighbors = $rightEdges[$relation];
                sort($leftNeighbors, SORT_STRING);
                sort($rightNeighbors, SORT_STRING);
                foreach ($leftNeighbors as $index => $leftNeighbor) {
                    $rightNeighbor = $rightNeighbors[$index] ?? null;
                    if ($rightNeighbor === null) break;
                    $matched[] = ['source_edge' => $this->edgeId($left, $relation, $leftNeighbor), 'target_edge' => $this->edgeId($right, $relation, $rightNeighbor)];
                    if (!isset($known[$leftNeighbor]) && !isset($used[$rightNeighbor]) && count($mapping) < $limit) {
                        $known[$leftNeighbor] = $rightNeighbor;
                        $used[$rightNeighbor] = true;
                        $mapping[] = [$leftNeighbor, $rightNeighbor];
                    }
                }
            }
        }

        $transfers = [];
        foreach ($edges[$source] ?? [] as $relation => $neighbors) {
            if (isset($edges[$target][$relation])) continue;
            foreach ($neighbors as $neighbor) {
                if (!isset($known[$neighbor]) || count($transfers) >= self::MAX_TRANSFERS) continue;
                $transferred = $known[$neighbor];
                $transfers[] = [
                    'id' => 't' . (count($transfers) + 1),
                    'proposition' => ['subject' => $target, 'predicate' => $relation, 'object' => $transferred],
                    'based_on' => [$this->edgeId($source, $relation, $neighbor), 'mapping:' . $source . ':' . $target],
                    'status' => 'hypothesis',
                ];
            }
        }

        $question = null;
        if ($matched === []) $question = 'Общих связей между «' . $this->title($entities, $source) . '» и «' . $this->title($entities, $target) . '» не найдено. Какие признаки считать главными?';
        elseif ($transfers !== []) $question = 'Перенос — только гипотеза. Проверьте: ' . implode('; ', array_map(
            static fn($t) => $t['proposition']['predicate'] . ' → ' . $t['proposition']['object'], $transfers)) . '?';

        return [
            'format' => self::RUN_FORMAT,
            'snapshot' => is_string($this->snapshot['version'] ?? null) ? $this->snapshot['version'] : null,
            'source' => $source,
            'target' => $target,
            'mapping' => array_map(static fn($pair) => ['source' => $pair[0], 'target' => $pair[1]], $mapping),
            'matched' => $matched,
            'transfers' => $transfers,
            'question' => $question,
            'limits' => ['nodes' => $limit, 'transfers' => self::MAX_TRANSFERS],
            'used' => ['nodes' => count($mapping), 'edges' => count($matched), 'elapsedMs' => (int)round((($this->clock)() - $start) * 1000)],
        ];
    }

    private function id(mixed $value, string $field): string
    {
        if (!is_string($value) || trim($value) === '' || mb_strlen(trim($value)) > 60) throw new InvalidArgumentException($field . ': непустой идентификатор до 60 знаков.');
        return trim($value);
    }

    private function entities(): array
    {
        $out = [];
        foreach (is_array($this->snapshot['tables']['entity'] ?? null) ? $this->snapshot['tables']['entity'] : [] as $item) {
            if (is_array($item) && is_string($item['id'] ?? null)) $out[$item['id']] = $item;
        }
        return $out;
    }

    private function edges(): array
    {
        $out = [];
        foreach (is_array($this->snapshot['tables']['link'] ?? null) ? $this->snapshot['tables']['link'] : [] as $link) {
            if (!is_array($link)) continue;
            $from = is_string($link['from_id'] ?? null) ? $link['from_id'] : '';
            $to = is_string($link['to_id'] ?? null) ? $link['to_id'] : '';
            $rel = is_string($link['rel'] ?? null) ? $link['rel'] : '';
            if ($from === '' || $to === '' || $rel === '') continue;
            $out[$from][$rel][] = $to;
        }
        return $out;
    }

    private function edgeId(string $from, string $rel, string $to): string
    {
        return $from . ':' . $rel . ':' . $to;
    }

    private function title(array $entities, string $id): string
    {
        return is_string($entities[$id]['title_ru'] ?? null) ? $entities[$id]['title_ru'] : $id;
    }
}
