<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\FrontalLobe;

use IThink\AgiPhp\Brain\Cerebellum\SelfReliabilityCalibrator;
use InvalidArgumentException;

/**
 * Experience-based self-model over explicit calibration counters and skill
 * descriptors. Summarizes strongest and weakest task classes with sufficient
 * evidence, exposes speech codes and substitutions, and resolves a skill only
 * when its port is declared available. No database or code introspection is
 * performed.
 */
final class SelfModelEngine
{
    public const FORMAT = 'ithink-self-model/1';

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function analyze(array $input): array
    {
        $operation = $input['operation'] ?? 'summary';
        if (!is_string($operation) || !in_array($operation, [
            'summary', 'say_code', 'vars', 'skills', 'skill',
        ], true)) {
            throw new InvalidArgumentException('operation must be summary, say_code, vars, skills or skill.');
        }
        $state = $input['calibration_state'] ?? [];
        if (!is_array($state)) {
            throw new InvalidArgumentException('calibration_state must be a map.');
        }
        $weights = $input['weights'] ?? [];
        if (!is_array($weights)) {
            throw new InvalidArgumentException('weights must be a map.');
        }
        $minCases = $input['min_cases'] ?? 1;
        if (!is_int($minCases)) {
            throw new InvalidArgumentException('min_cases must be an integer.');
        }
        $labels = $input['task_labels'] ?? [];
        if (!is_array($labels)) {
            throw new InvalidArgumentException('task_labels must be a map.');
        }
        foreach ($labels as $key => $label) {
            if (!is_string($key) || !is_string($label)) {
                throw new InvalidArgumentException('task_labels must map strings to strings.');
            }
        }
        $calibrator = new SelfReliabilityCalibrator();

        $result = match ($operation) {
            'summary' => $this->summary($calibrator, $state, $weights, $minCases),
            'say_code' => ['code' => $this->summary($calibrator, $state, $weights, $minCases)['strong'] === null ? 'self.weak.none' : 'self.weak'],
            'vars' => $this->vars($calibrator, $state, $weights, $minCases, $labels),
            'skills' => ['skills' => $this->skills($input)],
            'skill' => $this->skill($input, $calibrator, $state, $weights),
        };

        return [
            'format' => self::FORMAT,
            'operation' => $operation,
            'result' => $result,
            'world_mutated' => false,
            'truth_verified' => false,
            'input_mutated' => false,
        ];
    }

    private function summary(SelfReliabilityCalibrator $calibrator, array $state, array $weights, int $minCases): array
    {
        $rows = array_values(array_filter(
            $calibrator->all($state, $weights, 200),
            static fn (array $row): bool => $row['n'] >= max(1, $minCases)
        ));
        if ($rows === []) {
            return ['strong' => null, 'weak' => null, 'keys' => 0, 'cases' => 0, 'reliable' => 0];
        }
        $enough = array_values(array_filter($rows, static fn (array $row): bool => $row['n'] >= 3));
        $pool = $enough !== [] ? $enough : $rows;
        $strong = $pool[0];
        $weak = $pool[count($pool) - 1];
        return [
            'strong' => ['key_name' => $strong['key_name'], 'reliability' => $strong['reliability'], 'n' => $strong['n']],
            'weak' => ['key_name' => $weak['key_name'], 'reliability' => $weak['reliability'], 'n' => $weak['n']],
            'keys' => count($rows),
            'cases' => array_sum(array_column($rows, 'n')),
            'reliable' => count(array_filter($rows, static fn (array $row): bool => $row['reliability'] >= 0.85)),
        ];
    }

    private function vars(SelfReliabilityCalibrator $calibrator, array $state, array $weights, int $minCases, array $labels): array
    {
        $summary = $this->summary($calibrator, $state, $weights, $minCases);
        $label = fn (?array $row): string => $row === null ? '' : $this->label((string) $row['key_name'], $labels);
        $pct = static fn (?array $row): string => $row === null ? '0' : (string) (int) round(100 * (float) $row['reliability']);
        return [
            'strong' => $label($summary['strong']),
            'strong_pct' => $pct($summary['strong']),
            'strong_n' => (string) ($summary['strong']['n'] ?? 0),
            'weak' => $label($summary['weak']),
            'weak_pct' => $pct($summary['weak']),
            'weak_n' => (string) ($summary['weak']['n'] ?? 0),
            'keys' => (string) $summary['keys'],
            'cases' => (string) $summary['cases'],
            'reliable' => (string) $summary['reliable'],
        ];
    }

    private function label(string $key, array $labels): string
    {
        $code = (string) preg_replace('/^(task|goal):/u', '', $key);
        $label = $labels[$code] ?? null;
        return $label === null || $label === '' ? $code : $label;
    }

    /** @return list<array{id:string,port:string,task:string,note:string,cue:string}> */
    private function skills(array $input): array
    {
        $raw = $input['skills'] ?? [];
        if (!is_array($raw) || !array_is_list($raw)) {
            throw new InvalidArgumentException('skills must be a list.');
        }
        $ports = $input['ports'] ?? [];
        if (!is_array($ports)) {
            throw new InvalidArgumentException('ports must be a map.');
        }
        foreach (array_keys($ports) as $port) {
            if (!is_string($port) || trim($port) === '') {
                throw new InvalidArgumentException('ports must use non-empty string names.');
            }
        }
        $normalized = [];
        foreach ($raw as $index => $row) {
            if (!is_array($row)) {
                throw new InvalidArgumentException('skills[' . $index . '] must be an array.');
            }
            foreach (['id', 'port', 'task', 'note', 'cue'] as $field) {
                if (!is_string($row[$field] ?? null)) {
                    throw new InvalidArgumentException('skills[' . $index . '].' . $field . ' must be a string.');
                }
            }
            $n = $row['n'] ?? $index;
            if (!is_int($n)) {
                throw new InvalidArgumentException('skills[' . $index . '].n must be an integer.');
            }
            $normalized[] = [
                'id' => $row['id'], 'port' => $row['port'], 'task' => $row['task'],
                'note' => $row['note'], 'cue' => $row['cue'], 'n' => $n, '_i' => $index,
            ];
        }
        usort($normalized, static fn (array $a, array $b): int => $a['n'] <=> $b['n']
            ?: strcmp($a['id'], $b['id']) ?: $a['_i'] <=> $b['_i']);
        $out = [];
        foreach ($normalized as $row) {
            if (!array_key_exists($row['port'], $ports)) {
                continue;
            }
            unset($row['n'], $row['_i']);
            $out[] = $row;
        }
        return $out;
    }

    /** @return array<string,mixed>|null */
    private function skill(array $input, SelfReliabilityCalibrator $calibrator, array $state, array $weights): ?array
    {
        $lemmas = $input['lemmas'] ?? [];
        if (!is_array($lemmas) || !array_is_list($lemmas)) {
            throw new InvalidArgumentException('lemmas must be a list.');
        }
        $have = [];
        foreach ($lemmas as $index => $lemma) {
            if (!is_string($lemma)) {
                throw new InvalidArgumentException('lemmas[' . $index . '] must be a string.');
            }
            $have[mb_strtolower($lemma)] = true;
        }
        $all = $calibrator->all($state, $weights, 200);
        foreach ($this->skills($input) as $skill) {
            $ok = true;
            foreach (explode(';', $skill['cue']) as $group) {
                $hit = false;
                foreach (explode('|', $group) as $word) {
                    if (isset($have[trim($word)])) {
                        $hit = true;
                        break;
                    }
                }
                if (!$hit) {
                    $ok = false;
                    break;
                }
            }
            if (!$ok) {
                continue;
            }
            $calibration = null;
            foreach ($all as $row) {
                if ($row['key_name'] === 'task:' . $skill['task']) {
                    $calibration = $row;
                    break;
                }
            }
            return $skill + [
                'n' => (int) ($calibration['n'] ?? 0),
                'reliability' => $calibration === null ? null : (float) $calibration['reliability'],
            ];
        }
        return null;
    }
}
