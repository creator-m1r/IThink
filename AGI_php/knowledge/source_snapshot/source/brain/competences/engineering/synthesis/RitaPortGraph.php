<?php
declare(strict_types=1);

/**
 * Граф портов синтеза (Rita/ai-engineer/14 §4, 23 f5-3-1): цепочка носителей функций, выбранных суперпозицией или
 * подбором принципов, соединяется по портам rita_eng_port в расчётную и сборочную топологию.
 *
 * На каждой связи «выход A → вход B»:
 *  - одинаковый вид порта (вращение, жидкость…) — прямая стыковка; для вращения сверяются частоты и моменты:
 *    отношение частот вне допуска → переходник по скорости (редуктор, пара, ремень — правила speed_ratio);
 *    два выступающих вала встык → муфта (shaft_to_shaft); открытая вращающаяся связь → кожух (guard);
 *  - разный вид (вращение → поступательное) — преобразователь движения (motion_change);
 *  - ничего не подходит — честная находка no_port_match, а не выдуманный узел.
 * Альтернативные переходники — «слоты» ансамбля: первый по порядку правил — основной, остальные — ветви вариантов
 * (opts.choice[ключ слота] = номер). Состояние потока (об/мин, Н·м) переносится через переходник с его КПД, в конце
 * сверяется момент на входе рабочего органа.
 *
 * Все правила, интерфейсы, КПД и пояснения — строки SQL (99-eng-portgraph.sql), здесь только порядок рассуждения.
 * Выход — rita-port-graph/1: units, links, mounts, slots, issues, complete.
 */
final class RitaPortGraph
{
    public const SCHEMA = 'rita-port-graph/1';

    /** @var array<string, list<array>> concept → порты */
    private array $ports = [];
    /** @var array<string, list<string>>|null */
    private ?array $iface = null;

    public function __construct(private RitaMemory $mem) {}

    /**
     * @param list<array{id?:string, concept:string, out?:array, need?:array}> $units носители по потоку
     * @param array{choice?:array<string,int>, links?:list<array{0:string,1:string}>} $opts
     */
    public function connect(array $units, array $opts = []): array
    {
        $choice = (array)($opts['choice'] ?? []);
        $byId = [];
        $order = [];
        foreach (array_values($units) as $i => $u) {
            $id = (string)($u['id'] ?? ('u' . ($i + 1)));
            $byId[$id] = ['id' => $id, 'concept' => (string)($u['concept'] ?? ''), 'inserted' => false,
                'out' => (array)($u['out'] ?? []), 'need' => (array)($u['need'] ?? []), 'state' => []];
            $order[] = $id;
        }
        $pairs = [];
        if (!empty($opts['links'])) foreach ((array)$opts['links'] as $l) $pairs[] = [(string)$l[0], (string)$l[1]];
        else for ($i = 1; $i < count($order); $i++) $pairs[] = [$order[$i - 1], $order[$i]];

        $outUnits = [];
        $links = [];
        $slots = [];
        $issues = [];
        $seq = 0;
        foreach ($byId as $id => $u) if ($this->portsOf($u['concept']) === []) $issues[] = ['code' => 'no_ports', 'unit' => $id, 'concept' => $u['concept']];

        // Состояние потока на выходе каждого узла: заданное явно (двигатель) или пришедшее по связям.
        $state = [];
        foreach ($byId as $id => $u) $state[$id] = $this->stateOf($u['out']);

        foreach ($pairs as [$aId, $bId]) {
            if (!isset($byId[$aId], $byId[$bId])) { $issues[] = ['code' => 'unknown_unit', 'link' => "$aId>$bId"]; continue; }
            $a = $byId[$aId]; $b = $byId[$bId];
            $outs = $this->portsOf($a['concept'], 'out');
            $ins = $this->portsOf($b['concept'], 'in');
            [$po, $pi] = $this->samePair($outs, $ins);
            $cur = $state[$aId];
            $chain = [];   // вставленные узлы между A и B по порядку

            if ($po !== null) {
                $kind = (string)$po['port_kind'];
                if ($kind === 'mech_rot') {
                    $need = $this->stateOf($b['need']);
                    $ratio = ($cur['rpm'] ?? 0) > 0 && ($need['rpm'] ?? 0) > 0 ? $cur['rpm'] / $need['rpm'] : null;
                    $tol = (float)$this->norm('layout.norm', 'ratio_tol', '1.2');
                    if ($ratio !== null && ($ratio > $tol || $ratio < 1 / $tol)) {
                        $u = $ratio >= 1 ? $ratio : 1 / $ratio;
                        $key = "$aId>$bId:speed";
                        $opts2 = $this->rules('speed_ratio', 'mech_rot', $u);
                        if ($opts2 === []) $issues[] = ['code' => 'ratio_out_of_range', 'link' => "$aId>$bId", 'ratio' => round($u, 3)];
                        else {
                            $pick = $this->pick($opts2, $choice[$key] ?? 0);
                            $standard = $this->standardRatio($u);
                            $slots[] = ['key' => $key, 'test' => 'speed_ratio', 'value' => round($u, 4), 'standard_u' => $standard['u'] ?? null,
                                'standard' => $standard['standard'] ?? null, 'chosen' => (int)($choice[$key] ?? 0),
                                'options' => array_map(static fn(array $r): string => (string)$r['adapter_concept'], $opts2)];
                            $chain[] = ['rule' => $pick, 'u' => $ratio >= 1 ? $u : 1 / $u];
                        }
                    }
                }
            } else {
                // Разный вид движения: преобразователь (вращение → поступательное и т. п.).
                $conv = null; $key = "$aId>$bId:motion";
                foreach ($outs as $o) foreach ($ins as $in) {
                    $r = $this->mem->rows('SELECT * FROM rita_eng_adapter_rule WHERE test = ? AND port_kind = ? AND port_kind_to = ? ORDER BY n',
                        ['motion_change', (string)$o['port_kind'], (string)$in['port_kind']]);
                    if ($r !== [] && $conv === null) { $conv = $r; $po = $o; $pi = $in; }
                }
                if ($conv === null) {
                    $issues[] = ['code' => 'no_port_match', 'link' => "$aId>$bId",
                        'out' => array_values(array_unique(array_column($outs, 'port_kind'))), 'in' => array_values(array_unique(array_column($ins, 'port_kind')))];
                    continue;
                }
                $slots[] = ['key' => $key, 'test' => 'motion_change', 'value' => null, 'chosen' => (int)($choice[$key] ?? 0),
                    'options' => array_map(static fn(array $r): string => (string)$r['adapter_concept'], $conv)];
                $chain[] = ['rule' => $this->pick($conv, $choice[$key] ?? 0), 'u' => 1.0];
            }

            // Собрать последовательность: A → [муфта] → переходник → [муфта] → B; состояние — через каждый узел.
            $prev = ['unit' => $aId, 'concept' => $a['concept'], 'port' => $po];
            foreach ($chain as $step) {
                $rule = $step['rule'];
                $adId = 'x' . (++$seq);
                $adConcept = (string)$rule['adapter_concept'];
                $adIn = $this->firstPort($adConcept, 'in', (string)$prev['port']['port_kind']);
                $adOut = $this->firstPort($adConcept, 'out');
                if ($adIn === null || $adOut === null) { $issues[] = ['code' => 'adapter_without_ports', 'concept' => $adConcept]; continue; }
                $cur = $this->couple($prev, ['unit' => $adId, 'concept' => $adConcept, 'port' => $adIn, 'state' => $cur], $cur, $links, $outUnits, $seq, $choice, $slots);
                $eta = (float)$rule['efficiency'];
                $cur = $this->through($cur, (float)$step['u'], $eta);
                $outUnits[$adId] = ['id' => $adId, 'concept' => $adConcept, 'inserted' => true, 'between' => "$aId>$bId",
                    'rule' => (int)$rule['n'], 'reason' => (string)$rule['note_ru'], 'source' => (string)$rule['source'],
                    'u' => round((float)$step['u'], 4), 'efficiency' => $eta, 'state' => $cur];
                if ($adConcept === 'obj:belt_drive' && isset($cur['P_W'])) {
                    $check = $this->checkTransmission(['kind' => 'belt', 'power_kw' => $cur['P_W'] / 1000.0]);
                    $outUnits[$adId]['transmission'] = $check;
                    if (!$check['ok']) $issues[] = ['code' => $check['code'], 'unit' => $adId];
                }
                $prev = ['unit' => $adId, 'concept' => $adConcept, 'port' => $adOut];
            }
            $cur = $this->couple($prev, ['unit' => $bId, 'concept' => $b['concept'], 'port' => $pi, 'state' => $this->stateOf($b['need'])], $cur, $links, $outUnits, $seq, $choice, $slots);

            // Сверка момента на входе B: хватает ли момента после всех КПД.
            $need = $this->stateOf($b['need']);
            if (isset($need['T_Nm'], $cur['T_Nm']) && $cur['T_Nm'] + 1e-9 < $need['T_Nm']) {
                $issues[] = ['code' => 'torque_short', 'unit' => $bId, 'have_Nm' => round($cur['T_Nm'], 3), 'need_Nm' => $need['T_Nm'],
                    'deficit' => round($need['T_Nm'] / max($cur['T_Nm'], 1e-12), 3)];
            }
            if (isset($need['rpm'], $cur['rpm']) && $need['rpm'] > 0 && abs($cur['rpm'] / $need['rpm'] - 1) > 0.06) {
                $issues[] = ['code' => 'speed_mismatch', 'unit' => $bId, 'have_rpm' => round($cur['rpm'], 3), 'need_rpm' => $need['rpm']];
            }
            if ($state[$bId] === []) $state[$bId] = $cur;
        }

        // Узлы в порядке потока: исходные вперемешку со вставленными (по связям).
        $units = [];
        foreach ($order as $id) {
            $u = $byId[$id];
            $units[$id] = ['id' => $id, 'concept' => $u['concept'], 'inserted' => false, 'state' => $state[$id], 'need' => $u['need']];
        }
        $flow = $this->flowOrder($order, $links, $units + $outUnits);
        $mounts = [];
        foreach ($flow as $u) foreach ($this->portsOf($u['concept'], 'mount') as $m) {
            $mounts[] = ['unit' => $u['id'], 'port' => (string)$m['port_name'], 'interface' => (string)$m['interface'], 'kind' => (string)$m['port_kind']];
        }
        return ['schema' => self::SCHEMA, 'units' => $flow, 'links' => $links, 'mounts' => $mounts, 'slots' => $slots,
             'issues' => $issues, 'complete' => array_filter($issues, static fn(array $i): bool => in_array($i['code'], ['no_port_match', 'no_ports', 'unknown_unit', 'ratio_out_of_range', 'adapter_without_ports', 'coupling_no_match'], true)) === []];
    }

    /**
     * Все варианты ансамбля: декартово произведение альтернатив слотов (не больше $limit), каждый — свой граф.
     * @return list<array> графы rita-port-graph/1 с полем choice
     */
    public function variants(array $units, int $limit = 4, array $opts = []): array
    {
        $base = $this->connect($units, $opts);
        // Последний слот перебирается быстрее всех: принципиальные переходники (скорость, вид движения) ставим в конец,
        // чтобы первые варианты ансамбля различались схемой, а не маркой муфты.
        $slots = $base['slots'];
        usort($slots, static fn(array $a, array $b): int => ($a['test'] === 'shaft_to_shaft' ? 0 : 1) <=> ($b['test'] === 'shaft_to_shaft' ? 0 : 1));
        $combos = [[]];
        foreach ($slots as $s) {
            $next = [];
            foreach ($combos as $c) foreach (array_keys($s['options']) as $k) { $next[] = $c + [$s['key'] => $k]; if (count($next) >= $limit * 4) break 2; }
            $combos = $next;
        }
        $out = [];
        $seen = [];
        foreach ($combos as $c) {
            $g = $this->connect($units, ['choice' => $c] + $opts);
            $sig = implode('|', array_map(static fn(array $u): string => $u['concept'], $g['units']));
            if (isset($seen[$sig])) continue;
            $seen[$sig] = true;
            $out[] = $g + ['choice' => $c];
            if (count($out) >= $limit) break;
        }
        return $out;
    }

    public function standardRatio(float $requested): array
    {
        if ($requested <= 0.0) return ['ok' => false, 'code' => 'ratio.invalid'];
        $row = $this->mem->row('SELECT * FROM rita_eng_ratio_series WHERE verified = 1 ORDER BY ABS(u - ?) ASC, u ASC LIMIT 1', [$requested]);
        return $row === null ? ['ok' => false, 'code' => 'ratio.no_standard', 'requested_u' => $requested]
            : ['ok' => true, 'requested_u' => $requested, 'u' => (float)$row['u'], 'id' => (string)$row['id'], 'standard' => (string)$row['standard'], 'source' => (string)$row['source']];
    }

    public function checkTransmission(array $spec): array
    {
        $kind = strtolower((string)($spec['kind'] ?? ''));
        $power = (float)($spec['power_kw'] ?? 0.0);
        $speed = (float)($spec['speed_m_s'] ?? 0.0);
        if (!in_array($kind, ['belt', 'chain'], true) || $power <= 0.0) return ['ok' => false, 'code' => 'transmission.input'];
        $table = $kind === 'belt' ? 'rita_eng_belt_section' : 'rita_eng_chain';
        $rows = $this->mem->rows("SELECT * FROM $table WHERE verified = 1 AND rated_power_kw >= ? AND max_speed_m_s >= ? ORDER BY rated_power_kw ASC", [$power, $speed]);
        if ($rows === []) return ['ok' => false, 'code' => 'transmission.capacity', 'kind' => $kind, 'power_kw' => $power, 'speed_m_s' => $speed];
        $row = $rows[0];
        return ['ok' => true, 'kind' => $kind, 'power_kw' => $power, 'speed_m_s' => $speed, 'selected' => (string)($row['section'] ?? $row['designation']),
            'rated_power_kw' => (float)$row['rated_power_kw'], 'mass_kg_m' => (float)$row['mass_kg_m'], 'source' => (string)$row['source']];
    }

    /** Соединить два порта, вставив муфту между выступающими валами и кожух на открытую вращающуюся связь. */
    private function couple(array $from, array $to, array $cur, array &$links, array &$outUnits, int &$seq, array $choice, array &$slots): array
    {
        $kind = (string)$from['port']['port_kind'];
        $shaft = $this->iface('shaft');
        $direct = $this->iface('direct_mount');
        $needCoupling = $kind === 'mech_rot'
            && in_array((string)$from['port']['interface'], $shaft, true) && in_array((string)$to['port']['interface'], $shaft, true)
            && !in_array($from['concept'], $direct, true) && !in_array($to['concept'], $direct, true);
        if ($needCoupling) {
            $key = $from['unit'] . '>' . $to['unit'] . ':coupling';
            $rules = $this->mem->rows("SELECT * FROM rita_eng_adapter_rule WHERE test = 'shaft_to_shaft' AND port_kind = 'mech_rot' ORDER BY n");
            if ($rules !== []) {
                $rule = $this->pick($rules, $choice[$key] ?? 0);
                $slots[] = ['key' => $key, 'test' => 'shaft_to_shaft', 'value' => null, 'chosen' => (int)($choice[$key] ?? 0),
                    'options' => array_map(static fn(array $r): string => (string)$r['adapter_concept'], $rules)];
                $cId = 'x' . (++$seq);
                $c = (string)$rule['adapter_concept'];
                $cin = $this->firstPort($c, 'in', 'mech_rot');
                $cout = $this->firstPort($c, 'out', 'mech_rot');
                 if ($cin !== null && $cout !== null) {
                     $catalog = $this->couplingRow($c, $cur, (array)($to['state'] ?? []));
                     if ($catalog === null) {
                         $issues[] = ['code' => 'coupling_no_match', 'concept' => $c, 'torque_Nm' => round((float)($cur['T_Nm'] ?? 0.0), 3),
                             'rpm' => round((float)($cur['rpm'] ?? 0.0), 3), 'shaft_d_mm' => $cur['d_mm'] ?? null];
                     }
                    $links[] = $this->link($from, ['unit' => $cId, 'port' => $cin], $cur);
                    $cur = $this->through($cur, 1.0, (float)$rule['efficiency']);
                     $outUnits[$cId] = ['id' => $cId, 'concept' => $c, 'inserted' => true, 'between' => $from['unit'] . '>' . $to['unit'],
                         'rule' => (int)$rule['n'], 'reason' => (string)$rule['note_ru'], 'source' => (string)$rule['source'],
                         'u' => 1.0, 'efficiency' => (float)$rule['efficiency'], 'state' => $cur, 'catalog' => $catalog];
                    $this->guard($c, $cId, $outUnits, $seq);
                    $from = ['unit' => $cId, 'concept' => $c, 'port' => $cout];
                }
            }
        }
        $links[] = $this->link($from, $to, $cur);
        if ($kind === 'mech_rot') $this->guard((string)$from['concept'], (string)$from['unit'], $outUnits, $seq);
        return $cur;
    }

    /** Кожух на открытый вращающийся узел (ремень, цепь, муфта) — один на узел. */
    private function guard(string $concept, string $unit, array &$outUnits, int &$seq): void
    {
        if (!in_array($concept, $this->iface('guarded'), true)) return;
        foreach ($outUnits as $u) if (($u['covers'] ?? null) === $unit) return;
        $rule = $this->mem->row("SELECT * FROM rita_eng_adapter_rule WHERE test = 'guard' AND port_kind = 'mech_rot' ORDER BY n LIMIT 1");
        if ($rule === null) return;
        $gId = 'x' . (++$seq);
        $outUnits[$gId] = ['id' => $gId, 'concept' => (string)$rule['adapter_concept'], 'inserted' => true, 'covers' => $unit,
            'rule' => (int)$rule['n'], 'reason' => (string)$rule['note_ru'], 'source' => (string)$rule['source'], 'u' => 1.0,
            'efficiency' => 1.0, 'state' => []];
    }

    private function link(array $from, array $to, array $cur): array
    {
        return ['from' => ['unit' => $from['unit'], 'port' => (string)$from['port']['port_name']],
            'to' => ['unit' => $to['unit'], 'port' => (string)$to['port']['port_name']],
            'kind' => (string)$from['port']['port_kind'],
            'interface' => [(string)$from['port']['interface'], (string)$to['port']['interface']], 'state' => $cur];
    }

    /** Через переходник с передаточным числом u и КПД η: частота делится на u, момент умножается на u·η. */
    private function through(array $s, float $u, float $eta): array
    {
        if (isset($s['rpm'])) $s['rpm'] = $s['rpm'] / $u;
        if (isset($s['T_Nm'])) $s['T_Nm'] = $s['T_Nm'] * $u * $eta;
        if (isset($s['P_W'])) $s['P_W'] = $s['P_W'] * $eta;
        return $s;
    }

    /** Нормализованное состояние: rpm, T_Nm, P_W (мощность выводится из частоты и момента). */
    private function stateOf(array $v): array
    {
        $s = [];
        foreach (['rpm', 'T_Nm', 'F_N', 'v_m_s', 'P_W', 'd_mm'] as $k) if (isset($v[$k]) && is_numeric($v[$k])) $s[$k] = (float)$v[$k];
        if (!isset($s['P_W']) && isset($s['rpm'], $s['T_Nm'])) $s['P_W'] = $s['T_Nm'] * $s['rpm'] * M_PI / 30;
        return $s;
    }

    /** Первая пара выход/вход одного вида порта; вращение предпочтительнее остальных. */
    private function samePair(array $outs, array $ins): array
    {
        $best = [null, null];
        foreach ($outs as $o) foreach ($ins as $i) {
            if ($o['port_kind'] !== $i['port_kind']) continue;
            if ($best[0] === null || $o['port_kind'] === 'mech_rot') $best = [$o, $i];
        }
        return $best;
    }

    private function rules(string $test, string $kind, float $value): array
    {
        return $this->mem->rows('SELECT * FROM rita_eng_adapter_rule WHERE test = ? AND port_kind = ? AND lo <= ? AND hi >= ? ORDER BY n',
            [$test, $kind, $value, $value]);
    }

    private function pick(array $rules, mixed $k): array
    {
        $k = (int)$k;
        return $rules[$k] ?? $rules[0];
    }

    /** Select one verified coupling row by transmitted torque, speed and both shaft diameters. */
    private function couplingRow(string $concept, array $state, array $target): ?array
    {
        $kind = match ($concept) {
            'obj:flexible_coupling' => 'coupling_muvp',
            'obj:jaw_coupling' => 'coupling_jaw',
            'obj:disc_coupling' => 'coupling_gear',
            'obj:rigid_coupling' => 'coupling_rigid',
            default => null,
        };
        if ($kind === null) return null;
        $torque = abs((float)($state['T_Nm'] ?? 0.0));
        $rpm = abs((float)($state['rpm'] ?? 0.0));
        $d1 = isset($state['d_mm']) ? (float)$state['d_mm'] : null;
        $d2 = isset($target['d_mm']) ? (float)$target['d_mm'] : $d1;
        $rows = $this->mem->rows('SELECT * FROM rita_eng_std_part WHERE kind = ? AND verified = 1 ORDER BY key_size_mm, mass_kg, id', [$kind]);
        $matches = [];
        foreach ($rows as $row) {
            $dims = json_decode((string)$row['dims_json'], true);
            if (!is_array($dims) || (float)($dims['T_nom'] ?? 0.0) + 1e-9 < $torque) continue;
            if ($rpm > 0.0 && $rpm > (float)($dims['n_pred'] ?? 0.0) + 1e-9) continue;
            if ($d1 !== null && ($d1 < (float)($dims['d_min'] ?? 0.0) || $d1 > (float)($dims['d_max'] ?? 0.0))) continue;
            if ($d2 !== null && ($d2 < (float)($dims['d_min'] ?? 0.0) || $d2 > (float)($dims['d_max'] ?? 0.0))) continue;
            $matches[] = ['id' => (string)$row['id'], 'kind' => $kind, 'standard' => (string)$row['standard'],
                'designation' => (string)$row['designation'], 'mass_kg' => (float)$row['mass_kg'], 'dims' => $dims,
                'source' => (string)$row['source'], 'torque_required_Nm' => $torque];
        }
        return $matches[0] ?? null;
    }

    /** @return list<array> */
    private function portsOf(string $concept, ?string $dir = null): array
    {
        $this->ports[$concept] ??= $this->mem->rows('SELECT concept, port_name, direction, port_kind, interface, params_csv FROM rita_eng_port WHERE concept = ? ORDER BY port_name', [$concept]);
        return $dir === null ? $this->ports[$concept] : array_values(array_filter($this->ports[$concept], static fn(array $p): bool => $p['direction'] === $dir));
    }

    private function firstPort(string $concept, string $dir, ?string $kind = null): ?array
    {
        foreach ($this->portsOf($concept, $dir) as $p) if ($kind === null || $p['port_kind'] === $kind) return $p;
        return null;
    }

    /** @return list<string> */
    private function iface(string $key): array
    {
        if ($this->iface === null) {
            $this->iface = [];
            foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'portgraph.iface' AND version = 1") as $r) {
                $this->iface[(string)$r['key_name']] = array_values(array_filter(array_map('trim', explode(',', (string)$r['dir']))));
            }
        }
        return $this->iface[$key] ?? [];
    }

    private function norm(string $tbl, string $key, string $fallback): string
    {
        $v = $this->mem->value('SELECT dir FROM rita_order WHERE tbl = ? AND version = 1 AND key_name = ?', [$tbl, $key]);
        return $v === null || $v === false ? $fallback : (string)$v;
    }

    /** Порядок по потоку: от первого исходного узла по связям; кожухи — сразу за тем, что закрывают. */
    private function flowOrder(array $order, array $links, array $all): array
    {
        $next = [];
        foreach ($links as $l) $next[$l['from']['unit']][] = $l['to']['unit'];
        $seen = [];
        $out = [];
        $walk = function (string $id) use (&$walk, &$seen, &$out, $next, $all): void {
            if (isset($seen[$id]) || !isset($all[$id])) return;
            $seen[$id] = true;
            $out[] = $all[$id];
            foreach ($all as $g) if (($g['covers'] ?? null) === $id && !isset($seen[$g['id']])) { $seen[$g['id']] = true; $out[] = $g; }
            foreach ($next[$id] ?? [] as $n) $walk($n);
        };
        foreach ($order as $id) $walk($id);
        foreach ($all as $id => $u) if (!isset($seen[$id])) $out[] = $u;
        return $out;
    }
}
