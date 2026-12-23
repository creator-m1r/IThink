<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

use InvalidArgumentException;

/**
 * Pure experience-based reliability counters for procedural task classes.
 *
 * Counters are supplied explicitly as state; recording returns a new state map
 * without mutating the input or accessing a database. Reliability is a
 * weighted success share with a prior, where blocked and human-fixed outcomes
 * stay in the denominator without earning success.
 */
final class SelfReliabilityCalibrator
{
    public const FORMAT = 'ithink-self-reliability/1';

    public const EVENTS = ['first_pass', 'progress', 'repaired', 'blocked', 'human_fixed', 'lab_confirmed'];

    private const DEFAULT_WEIGHTS = [
        'w_first' => 1.0,
        'w_progress' => 0.35,
        'w_repaired' => 0.8,
        'w_lab' => 1.0,
        'w_human' => 0.2,
        'prior' => 0.75,
        'prior_weight' => 3.0,
    ];

    /**
     * @param array<string,int> $counters
     * @param array<string,float|int> $weights
     */
    public function rate(array $counters, array $weights = []): float
    {
        $w = $this->resolveWeights($weights);
        $c = $this->resolveCounters($counters);
        $good = $w['prior'] * max(0.0, $w['prior_weight'])
            + $w['w_first'] * $c['first_pass']
            + $w['w_progress'] * $c['progress']
            + $w['w_repaired'] * $c['repaired']
            + $w['w_lab'] * $c['lab_confirmed'];
        $bad = $w['w_human'] * $c['human_fixed'];
        $total = max(0.0, $w['prior_weight'])
            + $c['first_pass']
            + $c['progress']
            + $c['repaired']
            + $c['lab_confirmed']
            + $c['blocked']
            + $c['human_fixed'];
        if ($total <= 0.0) {
            return max(0.0, min(1.0, $w['prior']));
        }
        return round(max(0.0, min(1.0, ($good - $bad) / $total)), 4);
    }

    /**
     * @param array<string,mixed> $state key => counters map
     * @return array<string,mixed>
     */
    public function record(array $state, string $key, string $event): array
    {
        $key = mb_substr(trim($key), 0, 60);
        if ($key === '') {
            throw new InvalidArgumentException('unknown calibration event');
        }
        if (!in_array($event, self::EVENTS, true)) {
            throw new InvalidArgumentException('unknown calibration event');
        }
        $next = $this->validateState($state);
        $counters = $next[$key] ?? $this->emptyCounters();
        $counters[$event]++;
        $next[$key] = $counters;
        return $next;
    }

    /**
     * @param array<string,mixed> $state
     * @param array<string,float|int> $weights
     * @return array{key_name:string,reliability:float,n:int,counters:array<string,int>}
     */
    public function stats(string $key, array $state = [], array $weights = []): array
    {
        $validated = $this->validateState($state);
        $counters = $validated[$key] ?? $this->emptyCounters();
        return [
            'key_name' => $key,
            'reliability' => $this->rate($counters, $weights),
            'n' => array_sum($counters),
            'counters' => $counters,
        ];
    }

    /**
     * @param array<string,mixed> $state
     * @param array<string,float|int> $weights
     * @return list<array{key_name:string,reliability:float,n:int,counters:array<string,int>}>
     */
    public function all(array $state, array $weights = [], int $limit = 20): array
    {
        $validated = $this->validateState($state);
        $out = [];
        foreach ($validated as $key => $counters) {
            $out[] = [
                'key_name' => (string) $key,
                'reliability' => $this->rate($counters, $weights),
                'n' => array_sum($counters),
                'counters' => $counters,
            ];
        }
        usort($out, static fn (array $a, array $b): int => $b['reliability'] <=> $a['reliability'] ?: strcmp($a['key_name'], $b['key_name']));
        return array_slice($out, 0, max(1, min(200, $limit)));
    }

    /** @return array<string,int> */
    private function emptyCounters(): array
    {
        $out = [];
        foreach (self::EVENTS as $event) {
            $out[$event] = 0;
        }
        return $out;
    }

    /**
     * @param array<string,int> $counters
     * @return array<string,int>
     */
    private function resolveCounters(array $counters): array
    {
        $out = $this->emptyCounters();
        foreach ($counters as $key => $value) {
            if (!is_string($key) || !in_array($key, self::EVENTS, true)) {
                throw new InvalidArgumentException('Unknown calibration counter: ' . (string) $key);
            }
            if (!is_int($value) || $value < 0) {
                throw new InvalidArgumentException('Calibration counter must be a non-negative integer: ' . $key);
            }
            $out[$key] = $value;
        }
        return $out;
    }

    /**
     * @param array<string,mixed> $state
     * @return array<string,array<string,int>>
     */
    private function validateState(array $state): array
    {
        $out = [];
        foreach ($state as $key => $counters) {
            if (!is_string($key) || $key === '') {
                throw new InvalidArgumentException('Calibration key must be a non-empty string.');
            }
            if (!is_array($counters)) {
                throw new InvalidArgumentException('Calibration counters must be an array for: ' . $key);
            }
            $out[$key] = $this->resolveCounters($counters);
        }
        return $out;
    }

    /**
     * @param array<string,float|int> $overrides
     * @return array<string,float>
     */
    private function resolveWeights(array $overrides): array
    {
        $weights = self::DEFAULT_WEIGHTS;
        foreach ($overrides as $key => $value) {
            if (!is_string($key) || !array_key_exists($key, $weights)) {
                throw new InvalidArgumentException('Unknown calibration weight: ' . (string) $key);
            }
            if (!is_int($value) && !is_float($value)) {
                throw new InvalidArgumentException('Calibration weight must be numeric: ' . $key);
            }
            if ($value < 0) {
                throw new InvalidArgumentException('Calibration weight must be non-negative: ' . $key);
            }
            if ($key === 'prior' && $value > 1) {
                throw new InvalidArgumentException('Calibration prior must be in 0..1.');
            }
            $weights[$key] = (float) $value;
        }
        return $weights;
    }
}
