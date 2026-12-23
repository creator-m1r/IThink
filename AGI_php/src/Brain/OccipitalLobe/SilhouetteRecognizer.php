<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\OccipitalLobe;

use InvalidArgumentException;

/**
 * Silhouette recognition by weighted feature distance over explicit templates
 * and observed contours.
 *
 * Object frame features are fractions; template signs use the source scale
 * (fractions multiplied by 100). Recognition returns the nearest template or
 * contour candidate with distance and a score percentage; it never asserts
 * identity beyond a candidate match.
 */
final class SilhouetteRecognizer
{
    public const FORMAT = 'ithink-silhouette-recognition/1';

    private const FEATURES = ['aspect', 'extent', 'circularity', 'convexity', 'elongation', 'symmetry'];
    private const DEFAULT_VIEWS = ['side', 'front'];
    private const ALLOWED_INPUT_KEYS = [
        'operation', 'object', 'concept', 'except', 'templates', 'contours',
        'weights', 'views', 'frames', 'exclude_source', 'like_limit',
    ];

    /** @var array<string,float> */
    private array $weights = [];
    /** @var array<string,string> */
    private array $frames = [];
    private ?string $excludeSource = null;

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function analyze(array $input): array
    {
        foreach (array_keys($input) as $key) {
            if (!in_array($key, self::ALLOWED_INPUT_KEYS, true)) {
                throw new InvalidArgumentException('Unknown silhouette field: ' . $key . '.');
            }
        }
        $operation = $input['operation'] ?? 'match';
        if (!is_string($operation) || !in_array($operation, ['match', 'best', 'view'], true)) {
            throw new InvalidArgumentException('operation must be match, best or view.');
        }
        $object = $this->validateObject($input['object'] ?? null);
        $this->weights = $this->validateWeights($input['weights'] ?? []);
        $this->frames = $this->validateFrames($input['frames'] ?? []);
        $this->excludeSource = $this->validateExcludeSource($input['exclude_source'] ?? null);
        $templates = $this->validateTemplates($input['templates'] ?? []);
        $contours = $this->validateContours($input['contours'] ?? []);
        $views = $this->validateViews($input['views'] ?? self::DEFAULT_VIEWS);
        $likeLimit = $input['like_limit'] ?? 60;
        if (!is_int($likeLimit)) {
            throw new InvalidArgumentException('like_limit must be an integer.');
        }

        $result = [];
        if ($operation === 'view') {
            $concept = $input['concept'] ?? null;
            if (!is_string($concept) || trim($concept) === '') {
                throw new InvalidArgumentException('view requires non-empty concept.');
            }
            $result = ['view' => $this->view($object, $concept, $templates, $views)];
        } else {
            if ($operation === 'match') {
                $concept = $input['concept'] ?? null;
                if (!is_string($concept) || trim($concept) === '') {
                    throw new InvalidArgumentException('match requires non-empty concept.');
                }
                $match = $this->match($object, $concept, $templates, $contours, $likeLimit);
            } else {
                $except = $input['except'] ?? null;
                if ($except !== null && (!is_string($except) || trim($except) === '')) {
                    throw new InvalidArgumentException('except must be a non-empty string or null.');
                }
                $match = $this->best($object, $except, $templates, $contours, $likeLimit);
            }
            $result = ['match' => $match];
        }

        return [
            'format' => self::FORMAT,
            'status' => 'SILHOUETTE_MATCH_CANDIDATE_ONLY',
            'operation' => $operation,
            'object' => $object,
            'result' => $result,
            'truth_verified' => false,
            'identity_claimed' => false,
            'input_mutated' => false,
        ];
    }

    /**
     * @param array<string,float|int> $object
     * @param list<array<string,mixed>> $templates
     * @param list<array<string,mixed>> $contours
     * @return array<string,mixed>|null
     */
    private function match(array $object, string $concept, array $templates, array $contours, int $likeLimit): ?array
    {
        $frame = $this->frameOf($concept);
        $best = null;
        foreach ($templates as $template) {
            if ($template['concept'] !== $frame) {
                continue;
            }
            $distance = $this->distance($object, $template);
            if ($best === null || $distance < $best['distance']) {
                $best = [
                    'concept' => $concept,
                    'from' => $frame,
                    'view' => $template['view'],
                    'distance' => $distance,
                    'address' => 'wireframe:' . $frame . '|' . $template['view'],
                ];
            }
        }
        foreach ($contours as $contour) {
            if ($contour['concept'] !== $concept) {
                continue;
            }
            if ($this->excludeSource !== null && $contour['source'] === $this->excludeSource) {
                continue;
            }
            $distance = $this->distance($object, $contour['sign']);
            if ($best === null || $distance < $best['distance']) {
                $best = [
                    'concept' => $concept,
                    'from' => $frame,
                    'view' => 'seen',
                    'seen' => $contour['n'],
                    'distance' => $distance,
                    'address' => 'contour:' . $concept . '|' . $contour['n'],
                ];
            }
        }
        if ($best === null) {
            return null;
        }
        return $this->withScore($best, $likeLimit);
    }

    /**
     * @param array<string,float|int> $object
     * @param list<array<string,mixed>> $templates
     * @param list<array<string,mixed>> $contours
     * @return array<string,mixed>|null
     */
    private function best(array $object, ?string $except, array $templates, array $contours, int $likeLimit): ?array
    {
        $skipFrame = $except === null ? null : $this->frameOf($except);
        $best = null;
        foreach ($templates as $template) {
            if ($except !== null && ($template['concept'] === $except || ($skipFrame !== null && $template['concept'] === $skipFrame))) {
                continue;
            }
            $distance = $this->distance($object, $template);
            if ($best === null || $distance < $best['distance']) {
                $best = [
                    'concept' => $template['concept'],
                    'from' => $template['concept'],
                    'view' => $template['view'],
                    'distance' => $distance,
                    'address' => 'wireframe:' . $template['concept'] . '|' . $template['view'],
                ];
            }
        }
        foreach ($contours as $contour) {
            if ($this->excludeSource !== null && $contour['source'] === $this->excludeSource) {
                continue;
            }
            $concept = $contour['concept'];
            if ($except !== null && ($concept === $except || ($skipFrame !== null && $this->frameOf($concept) === $skipFrame))) {
                continue;
            }
            $distance = $this->distance($object, $contour['sign']);
            if ($best === null || $distance < $best['distance']) {
                $best = [
                    'concept' => $concept,
                    'from' => $concept,
                    'view' => 'seen',
                    'seen' => $contour['n'],
                    'distance' => $distance,
                    'address' => 'contour:' . $concept . '|' . $contour['n'],
                ];
            }
        }
        if ($best === null) {
            return null;
        }
        return $this->withScore($best, $likeLimit);
    }

    /**
     * @param array<string,float|int> $object
     * @param list<array<string,mixed>> $templates
     * @param list<string> $views
     */
    private function view(array $object, string $concept, array $templates, array $views): string
    {
        $frame = $this->frameOf($concept);
        $bestView = $views[0];
        $bestDistance = INF;
        foreach ($templates as $template) {
            if ($template['concept'] !== $frame || !in_array($template['view'], $views, true)) {
                continue;
            }
            $distance = $this->distance($object, $template);
            if ($distance < $bestDistance) {
                $bestDistance = $distance;
                $bestView = $template['view'];
            }
        }
        return $bestView;
    }

    /**
     * @param array<string,mixed> $match
     * @return array<string,mixed>
     */
    private function withScore(array $match, int $likeLimit): array
    {
        $match['score'] = (int) round(100 * exp(-$match['distance']));
        $match['within_like_limit'] = $match['score'] >= $likeLimit;
        $match['like_limit'] = $likeLimit;
        return $match;
    }

    private function frameOf(string $concept): string
    {
        return $this->frames[$concept] ?? $concept;
    }

    /**
     * @param array<string,float|int> $object
     * @param array<string,float|int> $sign
     */
    private function distance(array $object, array $sign): float
    {
        $weight = fn (string $key): float => $this->weights[$key] ?? 1.0;
        $logDistance = static fn (float $a, float $b): float => abs(log(max($a, 0.01) / max($b, 0.01)));
        return $weight('aspect') * $logDistance((float) ($object['aspect'] ?? 1.0), $sign['aspect'] / 100)
            + $weight('elongation') * $logDistance((float) ($object['elongation'] ?? 1.0), $sign['elongation'] / 100)
            + $weight('extent') * abs((float) ($object['extent'] ?? 0.0) - $sign['extent'] / 100)
            + $weight('circularity') * abs((float) ($object['circularity'] ?? 0.0) - $sign['circularity'] / 100)
            + $weight('convexity') * abs((float) ($object['convexity'] ?? 0.0) - $sign['convexity'] / 100)
            + $weight('symmetry') * abs((float) ($object['symmetry'] ?? 0.0) - $sign['symmetry'] / 100)
            + $weight('holes') * (((int) ($object['holes'] ?? 0) > 0) !== ((int) $sign['holes'] > 0) ? 1 : 0)
            + $weight('corners') * $logDistance(1 + (float) ($object['corners'] ?? 0), 1 + (float) $sign['corners']);
    }

    /**
     * @param mixed $value
     * @return array<string,float|int>
     */
    private function validateObject(mixed $value): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException('object must be an array.');
        }
        $out = [];
        foreach (self::FEATURES as $feature) {
            $raw = $value[$feature] ?? ($feature === 'aspect' || $feature === 'elongation' ? 1.0 : 0.0);
            if (!is_int($raw) && !is_float($raw)) {
                throw new InvalidArgumentException('object.' . $feature . ' must be numeric.');
            }
            $out[$feature] = (float) $raw;
        }
        foreach (['holes', 'corners'] as $feature) {
            $raw = $value[$feature] ?? 0;
            if (!is_int($raw) || $raw < 0) {
                throw new InvalidArgumentException('object.' . $feature . ' must be a non-negative integer.');
            }
            $out[$feature] = $raw;
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return array<string,float>
     */
    private function validateWeights(mixed $value): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException('weights must be a map.');
        }
        $out = [];
        foreach ($value as $key => $weight) {
            if (!is_string($key) || (!is_int($weight) && !is_float($weight))) {
                throw new InvalidArgumentException('weights must map string keys to numbers.');
            }
            $out[$key] = (float) $weight;
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return array<string,string>
     */
    private function validateFrames(mixed $value): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException('frames must be a map.');
        }
        $out = [];
        foreach ($value as $concept => $frame) {
            if (!is_string($concept) || trim($concept) === '' || !is_string($frame) || trim($frame) === '') {
                throw new InvalidArgumentException('frames must map non-empty strings to non-empty strings.');
            }
            $out[$concept] = $frame;
        }
        return $out;
    }

    private function validateExcludeSource(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }
        if (!is_string($value) || trim($value) === '') {
            throw new InvalidArgumentException('exclude_source must be a non-empty string or null.');
        }
        return $value;
    }

    /**
     * @param mixed $value
     * @return list<array<string,mixed>>
     */
    private function validateTemplates(mixed $value): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException('templates must be a list.');
        }
        $out = [];
        foreach ($value as $index => $row) {
            if (!is_array($row)) {
                throw new InvalidArgumentException('Template at index ' . $index . ' must be an array.');
            }
            $concept = $row['concept'] ?? null;
            $view = $row['view'] ?? null;
            if (!is_string($concept) || trim($concept) === '' || !is_string($view) || trim($view) === '') {
                throw new InvalidArgumentException('Template at index ' . $index . ' requires non-empty concept and view.');
            }
            $sign = [];
            foreach (self::FEATURES as $feature) {
                $raw = $row[$feature] ?? 0;
                if (!is_int($raw) && !is_float($raw)) {
                    throw new InvalidArgumentException('Template ' . $feature . ' must be numeric at index ' . $index . '.');
                }
                $sign[$feature] = (float) $raw;
            }
            foreach (['holes', 'corners'] as $feature) {
                $raw = $row[$feature] ?? 0;
                if (!is_int($raw) || $raw < 0) {
                    throw new InvalidArgumentException('Template ' . $feature . ' must be a non-negative integer at index ' . $index . '.');
                }
                $sign[$feature] = $raw;
            }
            $out[] = ['concept' => $concept, 'view' => $view] + $sign;
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return list<array{concept:string,n:int,source:?string,sign:array<string,float|int>}>
     */
    private function validateContours(mixed $value): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException('contours must be a list.');
        }
        $out = [];
        foreach ($value as $index => $row) {
            if (!is_array($row)) {
                throw new InvalidArgumentException('Contour at index ' . $index . ' must be an array.');
            }
            $concept = $row['concept'] ?? null;
            $n = $row['n'] ?? null;
            $features = $row['features'] ?? null;
            if (!is_string($concept) || trim($concept) === '' || !is_int($n)) {
                throw new InvalidArgumentException('Contour at index ' . $index . ' requires non-empty concept and integer n.');
            }
            if (!is_array($features)) {
                throw new InvalidArgumentException('Contour features must be an array at index ' . $index . '.');
            }
            if (count($features) < 8) {
                continue;
            }
            $source = $row['source'] ?? null;
            if ($source !== null && !is_string($source)) {
                throw new InvalidArgumentException('Contour source must be a string or null at index ' . $index . '.');
            }
            $sign = [];
            foreach (self::FEATURES as $feature) {
                $raw = $features[$feature] ?? 0;
                if (!is_int($raw) && !is_float($raw)) {
                    throw new InvalidArgumentException('Contour feature ' . $feature . ' must be numeric at index ' . $index . '.');
                }
                $sign[$feature] = 100 * (float) $raw;
            }
            foreach (['holes', 'corners'] as $feature) {
                $raw = $features[$feature] ?? 0;
                if (!is_int($raw) && !is_float($raw)) {
                    throw new InvalidArgumentException('Contour feature ' . $feature . ' must be numeric at index ' . $index . '.');
                }
                $sign[$feature] = (int) $raw;
            }
            $out[] = ['concept' => $concept, 'n' => $n, 'source' => $source, 'sign' => $sign];
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return list<string>
     */
    private function validateViews(mixed $value): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException('views must be a list of strings.');
        }
        $out = [];
        foreach ($value as $view) {
            if (!is_string($view) || trim($view) === '') {
                throw new InvalidArgumentException('views items must be non-empty strings.');
            }
            $out[] = $view;
        }
        return $out === [] ? self::DEFAULT_VIEWS : $out;
    }
}
