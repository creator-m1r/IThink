<?php
declare(strict_types=1);

/** Граф объявленных зависимостей; направление ребра: потребитель -> зависимость. */
final class RitaDependencyGraph
{
    public static function build(array $algorithms, array $settings, ?string $filter = null): array
    {
        $nodes = []; $edges = []; $missing = [];
        foreach ($algorithms as $item) {
            $key = 'algorithm:' . $item['id'] . '@' . $item['version'];
            if (isset($nodes[$key])) throw new LogicException('Повторная версия алгоритма: ' . $key);
            $nodes[$key] = ['key' => $key, 'kind' => 'algorithm', 'id' => $item['id'], 'version' => $item['version'],
                'source' => 'trusted-catalog', 'state' => $item['state'], 'sourceHash' => $item['sourceHash'],
                'environment' => $item['environment'] ?? null];
        }
        foreach ($settings as $item) {
            $key = 'setting:' . $item['key'];
            if (isset($nodes[$key])) throw new LogicException('Повторная настройка: ' . $key);
            $nodes[$key] = ['key' => $key, 'kind' => 'setting', 'id' => $item['key'],
                'source' => $item['source'], 'revision' => $item['revision']];
        }
        foreach ($algorithms as $item) {
            $from = 'algorithm:' . $item['id'] . '@' . $item['version'];
            foreach ($item['dependencies'] as $dep) {
                $to = 'algorithm:' . $dep['id'] . '@' . $dep['version'];
                $edge = ['from' => $from, 'to' => $to, 'type' => 'depends_on', 'source' => 'trusted-catalog'];
                $edgeKey = $from . "\0" . $to;
                if (isset($nodes[$to])) $edges[$edgeKey] = $edge;
                else $missing[$edgeKey] = $edge;
            }
        }
        ksort($nodes, SORT_STRING); ksort($edges, SORT_STRING); ksort($missing, SORT_STRING);
        if ($filter !== null) {
            $selected = [];
            foreach ($nodes as $key => $node) if ($node['id'] === $filter || $key === $filter) $selected[$key] = true;
            if (!$selected) throw new InvalidArgumentException('Узел не найден: ' . $filter);
            do {
                $count = count($selected);
                foreach ($edges as $edge) if (isset($selected[$edge['from']])) $selected[$edge['to']] = true;
            } while (count($selected) !== $count);
            $nodes = array_intersect_key($nodes, $selected);
            $edges = array_filter($edges, fn($edge) => isset($selected[$edge['from']], $selected[$edge['to']]));
            $missing = array_filter($missing, fn($edge) => isset($selected[$edge['from']]));
        }
        // Компоненты сильной связности: взаимная достижимость, включая петли.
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
        return ['format' => 'rita-dependency-graph/1', 'nodes' => array_values($nodes), 'edges' => array_values($edges),
            'cycles' => $cycles, 'missingDependencies' => array_values($missing)];
    }
}
