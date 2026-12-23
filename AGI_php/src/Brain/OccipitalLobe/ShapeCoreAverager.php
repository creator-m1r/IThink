<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\OccipitalLobe;

use InvalidArgumentException;

/**
 * Pure shape-core learning: clusters observed silhouettes by explicit view and
 * pose, updates circular mean shapes and features by a sliding average, and
 * keeps at most a configured number of poses per side.
 *
 * The caller-held state is explicit; no database is accessed. View selection
 * is supplied explicitly (for example from the silhouette recognizer) so the
 * averager stays independent of wireframe templates.
 */
final class ShapeCoreAverager
{
    public const FORMAT = 'ithink-shape-core/1';

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function analyze(array $input): array
    {
        $operation = $input['operation'] ?? 'learn';
        if (!is_string($operation) || !in_array($operation, ['learn', 'cores', 'distance'], true)) {
            throw new InvalidArgumentException('operation must be learn, cores or distance.');
        }
        $result = match ($operation) {
            'learn' => $this->learnOperation($input),
            'cores' => $this->coresOperation($input),
            'distance' => $this->distanceOperation($input),
        };
        return [
            'format' => self::FORMAT,
            'operation' => $operation,
            'result' => $result,
            'candidate_only' => $operation !== 'distance',
            'input_mutated' => false,
        ];
    }

    /**
     * @param mixed $value
     * @return list<array{0:float,1:float}>|null
     */
    public static function shapeOf(mixed $value): ?array
    {
        if (!is_array($value) || count($value) < 16 || count($value) > 256) {
            return null;
        }
        $out = [];
        foreach ($value as $point) {
            if (!is_array($point) || count($point) !== 2 || !is_numeric($point[0] ?? null) || !is_numeric($point[1] ?? null)) {
                return null;
            }
            $out[] = [max(0.0, min(1.0, (float) $point[0])), max(0.0, min(1.0, (float) $point[1]))];
        }
        return $out;
    }

    /**
     * @param list<array{0:float,1:float}> $a
     * @param list<array{0:float,1:float}> $b
     * @return array{0:float,1:int}
     */
    public static function distance(array $a, array $b): array
    {
        $n = count($a);
        if ($n === 0 || count($b) !== $n) {
            return [INF, 0];
        }
        $w = max(1, (int) round($n / 8));
        $best = [INF, 0];
        for ($shift = -$w; $shift <= $w; $shift++) {
            $total = 0.0;
            for ($i = 0; $i < $n; $i++) {
                $q = $b[($i + $shift + $n) % $n];
                $total += hypot($a[$i][0] - $q[0], $a[$i][1] - $q[1]);
            }
            if ($total / $n < $best[0]) {
                $best = [$total / $n, $shift];
            }
        }
        return $best;
    }

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    private function learnOperation(array $input): array
    {
        $state = $this->stateOf($input);
        $concept = $input['concept'] ?? null;
        $source = $input['source'] ?? null;
        if (!is_string($concept) || trim($concept) === '') {
            throw new InvalidArgumentException('learn requires non-empty concept.');
        }
        if (!is_string($source)) {
            throw new InvalidArgumentException('learn requires string source.');
        }
        $object = $input['object'] ?? null;
        if (!is_array($object)) {
            throw new InvalidArgumentException('learn requires object array.');
        }
        $shape = self::shapeOf($object['shape'] ?? null);
        if ($shape === null) {
            return ['state' => $state, 'result' => null];
        }
        $features = [];
        $rawFeatures = $object['features'] ?? [];
        if (!is_array($rawFeatures)) {
            throw new InvalidArgumentException('object.features must be an array.');
        }
        foreach ($rawFeatures as $key => $value) {
            if (is_numeric($value)) {
                $features[$key] = (float) $value;
            }
        }
        $view = $input['view'] ?? ($object['view'] ?? 'side');
        if (!is_string($view) || trim($view) === '') {
            throw new InvalidArgumentException('view must be a non-empty string.');
        }
        $config = $this->resolveConfig($input['config'] ?? []);
        $aspect = max(0.05, min(20.0, (float) ($object['aspect'] ?? 1.0)));
        $palette = [];
        foreach ((array) ($object['palette'] ?? []) as $color) {
            if (is_string($color) && preg_match('/^#[0-9a-f]{6}$/', $color) === 1) {
                $palette[] = $color;
            }
        }
        $texture = null;
        if (is_array($object['texture'] ?? null) && strlen((string) ($object['texture']['rgba'] ?? '')) <= 40000) {
            $texture = [
                'w' => (int) ($object['texture']['w'] ?? 0),
                'h' => (int) ($object['texture']['h'] ?? 0),
                'rgba' => (string) ($object['texture']['rgba'] ?? ''),
            ];
        }

        $rows = [];
        foreach ($state['cores'] as $index => $core) {
            if ($core['concept'] === $concept && $core['view'] === $view) {
                $rows[$index] = $core;
            }
        }
        uasort($rows, static fn (array $a, array $b): int => $a['pose'] <=> $b['pose']);

        $best = null;
        foreach ($rows as $index => $core) {
            $mean = self::shapeOf($core['shape']);
            if ($mean === null) {
                continue;
            }
            [$distance, $shift] = self::distance($mean, $shape);
            $distance += $config['aspect'] * abs(log($aspect / max(0.05, $core['aspect'])));
            if ($best === null || $distance < $best['distance']) {
                $best = ['index' => $index, 'row' => $core, 'mean' => $mean, 'distance' => $distance, 'shift' => $shift];
            }
        }
        if ($best === null || ($best['distance'] > $config['split'] && count($rows) < $config['max'])) {
            $pose = 1;
            foreach ($state['cores'] as $core) {
                if ($core['concept'] === $concept && $core['view'] === $view) {
                    $pose = max($pose, $core['pose'] + 1);
                }
            }
            $state['cores'][] = [
                'concept' => $concept,
                'view' => $view,
                'pose' => $pose,
                'n' => 1,
                'shape' => $shape,
                'aspect' => $aspect,
                'features' => $features,
                'palette' => $palette,
                'texture' => $texture,
                'source' => $source,
            ];
            return ['state' => $state, 'result' => ['view' => $view, 'pose' => $pose, 'n' => 1, 'new' => true]];
        }

        $row = $best['row'];
        $n = $row['n'] + 1;
        $count = count($shape);
        $mean = [];
        foreach ($best['mean'] as $i => $point) {
            [$u, $v] = $point;
            [$su, $sv] = $shape[($i + $best['shift'] + $count) % $count];
            $mean[] = [round($u + ($su - $u) / $n, 4), round($v + ($sv - $v) / $n, 4)];
        }
        $oldFeatures = $row['features'];
        foreach ($features as $feature => $value) {
            $old = (float) ($oldFeatures[$feature] ?? $value);
            $oldFeatures[$feature] = round($old + ($value - $old) / $n, 4);
        }
        $updated = $row;
        $updated['n'] = $n;
        $updated['shape'] = $mean;
        $updated['aspect'] = round($row['aspect'] + ($aspect - $row['aspect']) / $n, 4);
        $updated['features'] = $oldFeatures;
        $updated['palette'] = $palette !== [] ? $palette : $row['palette'];
        if ($texture !== null) {
            $updated['texture'] = $texture;
        }
        $updated['source'] = $source;
        $state['cores'][$best['index']] = $updated;
        return ['state' => $state, 'result' => ['view' => $view, 'pose' => $row['pose'], 'n' => $n, 'new' => false]];
    }

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    private function coresOperation(array $input): array
    {
        $state = $this->stateOf($input);
        $concept = $input['concept'] ?? null;
        if (!is_string($concept) || trim($concept) === '') {
            throw new InvalidArgumentException('cores requires non-empty concept.');
        }
        $poses = $input['poses'] ?? 4;
        if (!is_int($poses) || $poses < 0) {
            throw new InvalidArgumentException('poses must be a non-negative integer.');
        }
        $selected = [];
        foreach ($state['cores'] as $core) {
            if ($core['concept'] === $concept) {
                $selected[] = $core;
            }
        }
        usort($selected, static function (array $a, array $b): int {
            return strcmp($a['view'], $b['view'])
                ?: $b['n'] <=> $a['n']
                ?: $a['pose'] <=> $b['pose'];
        });
        $perView = [];
        $out = [];
        foreach ($selected as $core) {
            $perView[$core['view']] = ($perView[$core['view']] ?? 0) + 1;
            if ($perView[$core['view']] > $poses) {
                continue;
            }
            $out[] = [
                'view' => $core['view'],
                'pose' => $core['pose'],
                'n' => $core['n'],
                'shape' => $core['shape'],
                'aspect' => $core['aspect'],
                'palette' => $core['palette'],
                'texture' => $core['texture'],
            ];
        }
        return ['state' => $state, 'cores' => $out];
    }

    /**
     * @param array<string,mixed> $input
     * @return array{0:float,1:int}
     */
    private function distanceOperation(array $input): array
    {
        $shapeA = self::shapeOf($input['shape_a'] ?? null);
        $shapeB = self::shapeOf($input['shape_b'] ?? null);
        if ($shapeA === null || $shapeB === null) {
            throw new InvalidArgumentException('distance requires two valid shapes (16..256 points in 0..1).');
        }
        return self::distance($shapeA, $shapeB);
    }

    /**
     * @param array<string,mixed> $input
     * @return array{cores:list<array<string,mixed>>}
     */
    private function stateOf(array $input): array
    {
        $state = $input['state'] ?? ['cores' => []];
        if (!is_array($state) || !isset($state['cores']) || !is_array($state['cores']) || !array_is_list($state['cores'])) {
            throw new InvalidArgumentException('state must contain a cores list.');
        }
        foreach ($state['cores'] as $index => $core) {
            if (!is_array($core)) {
                throw new InvalidArgumentException('Core at index ' . $index . ' must be an array.');
            }
            foreach (['concept', 'view', 'source'] as $field) {
                if (!isset($core[$field]) || !is_string($core[$field]) || trim($core[$field]) === '') {
                    throw new InvalidArgumentException('Core at index ' . $index . ' requires non-empty string ' . $field . '.');
                }
            }
            if (!isset($core['pose'], $core['n']) || !is_int($core['pose']) || !is_int($core['n']) || $core['pose'] < 1 || $core['n'] < 1) {
                throw new InvalidArgumentException('Core at index ' . $index . ' requires positive integer pose and n.');
            }
            if (self::shapeOf($core['shape'] ?? null) === null) {
                throw new InvalidArgumentException('Core at index ' . $index . ' requires valid shape.');
            }
            if (!isset($core['aspect']) || (!is_int($core['aspect']) && !is_float($core['aspect']))) {
                throw new InvalidArgumentException('Core aspect must be numeric at index ' . $index . '.');
            }
            if (!isset($core['features']) || !is_array($core['features']) || !isset($core['palette']) || !is_array($core['palette'])) {
                throw new InvalidArgumentException('Core features and palette must be arrays at index ' . $index . '.');
            }
            if (!array_key_exists('texture', $core) || ($core['texture'] !== null && !is_array($core['texture']))) {
                throw new InvalidArgumentException('Core texture must be array or null at index ' . $index . '.');
            }
        }
        return ['cores' => $state['cores']];
    }

    /**
     * @param mixed $value
     * @return array{split:float,max:int,aspect:float}
     */
    private function resolveConfig(mixed $value): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException('config must be an array.');
        }
        $config = ['split' => 0.07, 'max' => 6, 'aspect' => 0.1];
        foreach ($value as $key => $item) {
            if (!is_string($key) || !array_key_exists($key, $config)) {
                throw new InvalidArgumentException('Unknown shape-core config key: ' . (string) $key);
            }
            if ($key === 'max') {
                if (!is_int($item) || $item < 1) {
                    throw new InvalidArgumentException('config.max must be a positive integer.');
                }
                $config[$key] = $item;
            } else {
                if ((!is_int($item) && !is_float($item)) || $item < 0) {
                    throw new InvalidArgumentException('config.' . $key . ' must be a non-negative number.');
                }
                $config[$key] = (float) $item;
            }
        }
        return $config;
    }
}
