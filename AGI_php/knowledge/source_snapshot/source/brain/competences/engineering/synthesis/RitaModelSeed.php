<?php
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/infra/RitaMemory.php';

/**
 * Раскладка допущенной модели сущности в задание синтеза (Rita/ai-engineer/33 §10 п. 4, 34 §3; контракт
 * entity-model/1: «допущенная модель раскладывается в готовую структуру отдельным уполномоченным переносом»).
 *
 * Точный контур берёт только проверенные модели (30 §3.2): seed отказывает, если состояние модели ниже
 * E4_VALIDATED. Носителем становится сама сущность, если её порты есть в каталоге rita_eng_port, иначе её
 * таксономический родитель — производный вид подставляется вместо родителя (подстановка, 30 §8.1). Рабочая
 * точка берётся из свойств модели (частота и момент на выходе), нагрузка — из переданной системы. Область
 * применимости (диапазон передаточного числа) проверяется: рабочая точка вне её — честный отказ, а не тихое
 * расширение области (30 §1).
 *
 * Слова, роли свойств и русские подписи находок — строки данных research.seed и research.seed.note; в PHP
 * только порядок раскладки. Готовое задание rita-spec/1 с блоком synth потребляет порт eng.synth.
 */
final class RitaModelSeed
{
    public const SCHEMA = 'rita-model-seed/1';
    /** Состояния модели, при которых синтез разрешён. */
    private const ADMITTED = ['E4_VALIDATED', 'E5_QUALIFIED'];

    public function __construct(private RitaMemory $mem) {}

    /**
     * Разложить модель сущности в задание синтеза. → rita-model-seed/1 {ok, code, carrier, source, units,
     * limits, findings, spec}. Отказы: not-admitted (модель ниже E4), no-catalog-ports (нет портов у носителя
     * и родителя), no-drive (в модели нет выходной частоты или момента), outside-applicability (рабочая точка
     * вне диапазона модели).
     *
     * @param array<string,mixed> $model entity-model/1
     * @param array{load?:array{concept?:string,need?:array},variants?:int} $system
     */
    public function seed(array $model, array $system = []): array
    {
        $entityId = trim((string)($model['entity_id'] ?? ''));
        $status = (string)($model['status'] ?? '');
        $base = ['schema' => self::SCHEMA, 'entity_id' => $entityId, 'revision' => (int)($model['revision'] ?? 0),
            'status' => $status, 'carrier' => '', 'source' => '', 'units' => [], 'limits' => [], 'findings' => [], 'spec' => null];

        if (!in_array($status, self::ADMITTED, true)) return $this->refuse($base, 'not-admitted');
        [$carrier, $source] = $this->carrier($model);
        if ($carrier === '') return $this->refuse($base, 'no-catalog-ports');
        $base['carrier'] = $carrier;
        $base['source'] = $source;

        $rpm = $this->propValue($model, $this->role('drive_rpm'));
        $torque = $this->propValue($model, $this->role('drive_torque'));
        if ($rpm === null || $torque === null) return $this->refuse($base, 'no-drive');

        $load = (array)($system['load'] ?? []);
        $loadConcept = trim((string)($load['concept'] ?? ''));
        $need = (array)($load['need'] ?? []);
        $limits = $this->limits($model);

        $findings = [];
        $mismatch = $this->portMismatch($model, $carrier);
        if ($mismatch !== []) $findings[] = ['code' => 'port-mismatch', 'note' => $this->note('port-mismatch'), 'ports' => $mismatch];

        $required = $this->ratio($rpm, $need);
        if ($required !== null && isset($limits['ratio']['min'], $limits['ratio']['max'])
            && ($required < (float)$limits['ratio']['min'] || $required > (float)$limits['ratio']['max'])) {
            return $this->refuse($base + ['findings' => $findings, 'limits' => $limits], 'outside-applicability',
                ['required_ratio' => round($required, 4), 'allowed' => $limits['ratio']]);
        }

        $units = [['id' => 'drive', 'concept' => $carrier, 'out' => ['rpm' => $rpm, 'T_Nm' => $torque]]];
        if ($loadConcept !== '') $units[] = ['id' => 'load', 'concept' => $loadConcept, 'need' => $need];
        $variants = max(1, (int)($system['variants'] ?? $this->intNorm('variants', 4)));
        $spec = ['schema' => 'rita-spec/1', 'synth' => ['units' => $units, 'variants' => $variants]];

        return $base + ['ok' => true, 'code' => '', 'units' => $units, 'limits' => $limits,
            'findings' => $findings, 'spec' => $spec];
    }

    /** Носитель: сама сущность, если её порты есть в каталоге, иначе таксономический родитель (подстановка). */
    private function carrier(array $model): array
    {
        $entity = trim((string)($model['entity_id'] ?? ''));
        if ($this->hasPorts($entity)) return [$entity, 'entity'];
        $parent = trim((string)($model['taxonomy']['parent'] ?? ''));
        if ($parent !== '' && $this->hasPorts($parent)) return [$parent, 'parent'];
        return ['', ''];
    }

    private function hasPorts(string $concept): bool
    {
        return $concept !== '' && (int)$this->mem->value('SELECT COUNT(*) FROM rita_eng_port WHERE concept = ?', [$concept]) > 0;
    }

    /** Порты модели, которых нет в каталоге у носителя (вид и направление). */
    private function portMismatch(array $model, string $carrier): array
    {
        $catalog = [];
        foreach ($this->mem->rows('SELECT direction, port_kind FROM rita_eng_port WHERE concept = ?', [$carrier]) as $r)
            $catalog[(string)$r['direction'] . ':' . (string)$r['port_kind']] = true;
        $out = [];
        foreach ((array)($model['ports'] ?? []) as $p) {
            if (!is_array($p)) continue;
            $dir = (string)($p['direction'] ?? '');
            $kind = (string)($p['medium'] ?? '');
            if ($dir === '' || $kind === '') continue;
            if (!isset($catalog[$dir . ':' . $kind])) $out[] = ['name' => (string)($p['name'] ?? ''), 'direction' => $dir, 'medium' => $kind];
        }
        return $out;
    }

    /** Пределы модели: диапазон и значение числовых свойств, названных ролями research.seed. */
    private function limits(array $model): array
    {
        $out = [];
        foreach (['ratio', 'efficiency'] as $role) {
            $name = $this->role($role);
            if ($name === '') continue;
            foreach ((array)($model['properties'] ?? []) as $p) {
                if (!is_array($p) || (string)($p['name'] ?? '') !== $name) continue;
                $out[$role] = ['min' => $p['min'] ?? null, 'max' => $p['max'] ?? null, 'value' => $p['value'] ?? null, 'unit' => (string)($p['unit'] ?? '')];
            }
        }
        return $out;
    }

    /** Значение числового свойства модели по имени роли. */
    private function propValue(array $model, string $name): ?float
    {
        if ($name === '') return null;
        foreach ((array)($model['properties'] ?? []) as $p)
            if (is_array($p) && (string)($p['name'] ?? '') === $name && is_numeric($p['value'] ?? null)) return (float)$p['value'];
        return null;
    }

    /** Требуемое передаточное число: частота привода / частота нагрузки. */
    private function ratio(float $rpm, array $need): ?float
    {
        $needRpm = is_numeric($need['rpm'] ?? null) ? (float)$need['rpm'] : 0.0;
        return $needRpm > 0 && $rpm > 0 ? $rpm / $needRpm : null;
    }

    /** Имя свойства модели по роли (данные research.seed). */
    private function role(string $key): string
    {
        return (string)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'research.seed' AND version = 1 AND key_name = ?", [$key]) ?? '');
    }

    /** Русская подпись находки-отказа (данные research.seed.note). */
    private function note(string $code): string
    {
        return (string)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'research.seed.note' AND version = 1 AND key_name = ?", [$code]) ?? '');
    }

    private function intNorm(string $key, int $fallback): int
    {
        $v = $this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'layout.norm' AND version = 1 AND key_name = ?", [$key]);
        return $v === null || $v === false || !is_numeric($v) ? $fallback : (int)$v;
    }

    /** Отказ с именованным кодом и русской подписью из данных. */
    private function refuse(array $base, string $code, array $extra = []): array
    {
        return $base + ['ok' => false, 'code' => $code, 'note' => $this->note($code)] + $extra;
    }
}
