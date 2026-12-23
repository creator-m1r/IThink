<?php
declare(strict_types=1);

require_once __DIR__ . '/../../infra/RitaMemory.php';

/** Independent S3* checks for a selected engineering candidate. */
final class RitaIndependentAudit
{
    public function __construct(private RitaMemory $mem) {}

    /** @return array{format:string,state:string,passed:?bool,checks:array,summary:array} */
    public function audit(array $input): array
    {
        $data = is_array($input['audit'] ?? null) ? $input['audit'] : $input;
        if (!$this->hasCheckInput($data)) return $this->result('not_requested', null, []);

        $checks = [];
        if ($this->hasAny($data, ['forces', 'reactions', 'moments'])) $checks['equilibrium'] = $this->equilibrium($data);
        if ($this->hasAny($data, ['energy_in', 'energy_out', 'input_energy', 'output_energy'])) $checks['energy'] = $this->energy($data);
        if ($this->hasAny($data, ['bodies', 'mass_kg', 'expected_mass_kg'])) $checks['mass'] = $this->mass($data);
        if ($this->hasAny($data, ['safety_factor', 'capacity_n', 'load_n', 'robust_safety_factor'])) $checks['robustness'] = $this->robustness($data);
        if ($this->hasAny($data, ['clean_clash', 'clean_core'])) $checks['clean_clash'] = $this->cleanClash($data);

        $states = array_column($checks, 'state');
        $passed = $states !== [] && !in_array('insufficient_evidence', $states, true)
            && !in_array('failed', $states, true) && !in_array('not_requested', $states, true);
        $state = $passed ? 'passed' : (in_array('insufficient_evidence', $states, true) ? 'insufficient_evidence' : 'failed');
        return $this->result($state, $passed, $checks);
    }

    private function equilibrium(array $data): array
    {
        $forces = $this->vectors($data['forces'] ?? null);
        $reactions = $this->vectors($data['reactions'] ?? null);
        $moments = $this->vectors($data['moments'] ?? null);
        if ($forces === null || $reactions === null || $moments === null) return $this->missing(['forces', 'reactions', 'moments']);
        $forceResidual = $this->norm($this->sum($forces, $reactions));
        $momentResidual = $this->norm($this->sum($moments));
        $forceTol = $this->normValue('audit.force_tolerance', 1.0e-4);
        $momentTol = $this->normValue('audit.moment_tolerance', 1.0e-4);
        return ['state' => $forceResidual <= $forceTol && $momentResidual <= $momentTol ? 'passed' : 'failed',
            'method' => 'vector_sum', 'force_residual' => $forceResidual, 'moment_residual' => $momentResidual,
            'force_tolerance' => $forceTol, 'moment_tolerance' => $momentTol];
    }

    private function energy(array $data): array
    {
        $in = $this->number($data['energy_in'] ?? $data['input_energy'] ?? null);
        $out = $this->number($data['energy_out'] ?? $data['output_energy'] ?? null);
        if ($in === null || $out === null || $in < 0.0 || $out < 0.0) return $this->missing(['energy_in', 'energy_out']);
        $residual = abs($in - $out);
        $tol = $this->normValue('audit.energy_relative_tolerance', 1.0e-6) * max(1.0, $in, $out);
        return ['state' => $residual <= $tol ? 'passed' : 'failed', 'method' => 'energy_difference',
            'input' => $in, 'output' => $out, 'residual' => $residual, 'tolerance' => $tol];
    }

    private function mass(array $data): array
    {
        $actual = $this->number($data['mass_kg'] ?? null);
        if ($actual === null && is_array($data['bodies'] ?? null)) {
            $actual = 0.0;
            foreach ($data['bodies'] as $body) {
                if (!is_array($body)) return $this->missing(['bodies']);
                $mass = $this->number($body['mass_kg'] ?? null);
                if ($mass === null) {
                    $volume = $this->number($body['volume_mm3'] ?? null);
                    $density = $this->number($body['density_kg_m3'] ?? null);
                    if ($volume === null || $density === null || $volume < 0.0 || $density < 0.0) return $this->missing(['volume_mm3', 'density_kg_m3']);
                    $mass = $volume * $density / 1.0e9;
                }
                $actual += $mass;
            }
        }
        $expected = $this->number($data['expected_mass_kg'] ?? null);
        if ($actual === null || $expected === null || $actual < 0.0 || $expected < 0.0) return $this->missing(['bodies', 'expected_mass_kg']);
        $residual = abs($actual - $expected);
        $tol = $this->normValue('audit.mass_relative_tolerance', 1.0e-6) * max(1.0, $actual, $expected);
        return ['state' => $residual <= $tol ? 'passed' : 'failed', 'method' => 'density_volume_sum',
            'actual_kg' => $actual, 'expected_kg' => $expected, 'residual_kg' => $residual, 'tolerance_kg' => $tol];
    }

    private function robustness(array $data): array
    {
        $loadFactor = $this->normValue('audit.load_factor', 1.2);
        $baseline = $this->number($data['safety_factor'] ?? null);
        $robust = $this->number($data['robust_safety_factor'] ?? null);
        if ($robust === null) {
            $capacity = $this->number($data['capacity_n'] ?? null);
            $load = $this->number($data['load_n'] ?? null);
            if ($capacity !== null && $load !== null && $capacity >= 0.0 && $load > 0.0) $robust = $capacity / ($load * $loadFactor);
            elseif ($baseline !== null && $baseline >= 0.0) $robust = $baseline / $loadFactor;
        }
        $need = $this->number($data['required_safety_factor'] ?? null) ?? 1.0;
        if ($robust === null || $robust < 0.0 || $need < 0.0) return $this->missing(['safety_factor', 'load_n', 'capacity_n']);
        return ['state' => $robust >= $need ? 'passed' : 'failed', 'method' => 'load_scale_1_2',
            'baseline_safety' => $baseline, 'robust_safety' => $robust, 'required_safety' => $need, 'load_factor' => $loadFactor];
    }

    private function cleanClash(array $data): array
    {
        $value = $data['clean_clash'] ?? (is_array($data['clean_core'] ?? null) ? ($data['clean_core']['clash'] ?? null) : null);
        $clash = $this->number($value);
        if ($clash === null || $clash < 0.0) return $this->missing(['clean_clash']);
        return ['state' => $clash == 0.0 ? 'passed' : 'failed', 'method' => 'clean_core_geometry', 'clash' => $clash];
    }

    private function result(string $state, ?bool $passed, array $checks): array
    {
        return ['format' => 'rita-independent-audit/1', 'state' => $state, 'passed' => $passed, 'checks' => $checks,
            'summary' => ['total' => count($checks), 'passed' => count(array_filter($checks, static fn($v) => ($v['state'] ?? '') === 'passed')),
                'failed' => count(array_filter($checks, static fn($v) => ($v['state'] ?? '') === 'failed'))]];
    }

    private function missing(array $fields): array { return ['state' => 'insufficient_evidence', 'missing' => $fields]; }

    private function hasCheckInput(array $data): bool
    {
        return $this->hasAny($data, ['forces', 'reactions', 'moments', 'energy_in', 'energy_out', 'input_energy', 'output_energy',
            'bodies', 'mass_kg', 'expected_mass_kg', 'safety_factor', 'capacity_n', 'load_n', 'robust_safety_factor', 'clean_clash', 'clean_core']);
    }

    private function hasAny(array $data, array $keys): bool { foreach ($keys as $key) if (array_key_exists($key, $data)) return true; return false; }
    private function number(mixed $value): ?float { return is_numeric($value) ? (float)$value : null; }

    private function vectors(mixed $rows): ?array
    {
        if (!is_array($rows)) return null;
        $out = [];
        foreach ($rows as $row) {
            if (!is_array($row)) return null;
            $v = is_array($row['vector'] ?? null) ? $row['vector'] : $row;
            $x = $this->number($v['x'] ?? $v[0] ?? null); $y = $this->number($v['y'] ?? $v[1] ?? null); $z = $this->number($v['z'] ?? $v[2] ?? null);
            if ($x === null || $y === null || $z === null) return null;
            $out[] = [$x, $y, $z];
        }
        return $out;
    }

    private function sum(array ...$groups): array
    {
        $s = [0.0, 0.0, 0.0];
        foreach ($groups as $group) foreach ($group as $v) for ($i = 0; $i < 3; $i++) $s[$i] += $v[$i];
        return $s;
    }

    private function norm(array $v): float { return sqrt($v[0] ** 2 + $v[1] ** 2 + $v[2] ** 2); }

    private function normValue(string $key, float $default): float
    {
        $value = $this->mem->value('SELECT dir FROM rita_order WHERE tbl = ? AND version = 1 AND key_name = ?', ['chief.audit', $key]);
        return $value === null || !is_numeric($value) ? $default : (float)$value;
    }
}
