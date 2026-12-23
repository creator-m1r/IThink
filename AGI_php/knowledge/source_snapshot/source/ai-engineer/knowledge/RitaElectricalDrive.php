<?php
declare(strict_types=1);

/** Data-driven preliminary selection of an AIR motor circuit. */
final class RitaElectricalDrive
{
    public function __construct(private PDO $db) {}

    /** @return array<string,mixed> */
    public function select(array $input): array
    {
        $load = $this->positive($input, 'required_power_kw');
        $voltage = (float)($input['voltage_v'] ?? $this->rule('voltage'));
        $cosPhi = (float)($input['cos_phi'] ?? $this->rule('cos_phi'));
        $efficiency = (float)($input['efficiency'] ?? $this->rule('efficiency'));
        $rpm = isset($input['rpm']) ? (float)$input['rpm'] : null;
        if ($load === null || $voltage <= 0.0 || $cosPhi <= 0.0 || $cosPhi > 1.0 || $efficiency <= 0.0 || $efficiency > 1.0) {
            return ['ok' => false, 'error' => 'input.invalid'];
        }
        $motorPower = $load;
        $motor = $this->motor($motorPower, $rpm);
        if ($motor === null) return ['ok' => false, 'error' => 'motor.not_found'];
        $dims = json_decode((string)$motor['dims_json'], true);
        if (!is_array($dims)) return ['ok' => false, 'error' => 'motor.data_invalid'];
        $powerKw = (float)$dims['P_kW'];
        $current = $powerKw * 1000.0 / (sqrt(3.0) * $voltage * $cosPhi * $efficiency);
        $vfdMargin = $this->rule('vfd_margin');
        $vfd = $this->rating('vfd_power', $powerKw * $vfdMargin);
        $breakerTarget = $current * $this->rule('breaker_margin');
        $breaker = $this->rating('breaker', $breakerTarget);
        $material = (string)($input['material'] ?? 'Cu');
        $method = (string)($input['install_method'] ?? 'B1');
        $cores = (int)($input['cores'] ?? 3);
        $cableFactor = (float)($input['cable_factor'] ?? 1.0);
        $cable = $this->cable($current * $cableFactor, $material, $method, $cores);
        if ($cable === null) return ['ok' => false, 'error' => 'cable.not_found', 'current_a' => $current];
        return [
            'ok' => true,
            'motor' => ['id' => $motor['id'], 'designation' => $motor['designation'], 'power_kw' => $powerKw, 'rpm' => (float)$dims['rpm']],
            'current_a' => $current,
            'formula' => 'P_W/(sqrt3*U_V*cos_phi*eta)',
            'vfd' => ['power_kw' => (float)$vfd['value'], 'margin' => $vfdMargin],
            'cable' => $cable,
            'breaker' => ['rating_a' => (float)$breaker['value'], 'target_a' => $breakerTarget],
            'assumptions' => ['voltage_v' => $voltage, 'cos_phi' => $cosPhi, 'efficiency' => $efficiency],
        ];
    }

    private function positive(array $input, string $key): ?float
    {
        return isset($input[$key]) && is_numeric($input[$key]) && (float)$input[$key] > 0.0 ? (float)$input[$key] : null;
    }

    private function rule(string $kind): float
    {
        $row = $this->db->prepare('SELECT value FROM rita_eng_drive_rule WHERE kind = ? AND verified = 1 ORDER BY id LIMIT 1');
        $row->execute([$kind]);
        $value = $row->fetchColumn();
        return $value === false ? 0.0 : (float)$value;
    }

    private function motor(float $power, ?float $rpm): ?array
    {
        $sql = 'SELECT id, designation, dims_json FROM rita_eng_std_part WHERE kind = ? AND verified = 1 ORDER BY key_size_mm, mass_kg, id';
        $rows = $this->db->prepare($sql); $rows->execute(['motor']);
        foreach ($rows->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $dims = json_decode((string)$row['dims_json'], true);
            if (!is_array($dims) || (float)($dims['P_kW'] ?? 0.0) + 1e-9 < $power) continue;
            if ($rpm !== null && abs((float)($dims['rpm'] ?? 0.0) - $rpm) > max(30.0, $rpm * 0.08)) continue;
            return $row;
        }
        return null;
    }

    private function rating(string $kind, float $minimum): array
    {
        $row = $this->db->prepare('SELECT value, unit, standard, id FROM rita_eng_drive_rule WHERE kind = ? AND value >= ? AND verified = 1 ORDER BY value, id LIMIT 1');
        $row->execute([$kind, $minimum]);
        $result = $row->fetch(PDO::FETCH_ASSOC);
        return $result ?: ['value' => $minimum, 'unit' => '', 'standard' => '', 'id' => 'unlisted'];
    }

    private function cable(float $minimum, string $material, string $method, int $cores): ?array
    {
        $row = $this->db->prepare('SELECT id, section_mm2, ampacity_a, material, insulation, install_method, standard FROM rita_eng_cable WHERE material = ? AND install_method = ? AND cores = ? AND ampacity_a >= ? AND verified = 1 ORDER BY section_mm2, id LIMIT 1');
        $row->execute([$material, $method, $cores, $minimum]);
        $result = $row->fetch(PDO::FETCH_ASSOC);
        if (!$result) return null;
        $result['required_ampacity_a'] = $minimum;
        $result['section_mm2'] = (float)$result['section_mm2'];
        $result['ampacity_a'] = (float)$result['ampacity_a'];
        return $result;
    }
}
