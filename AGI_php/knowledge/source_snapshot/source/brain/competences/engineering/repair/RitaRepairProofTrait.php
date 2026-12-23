<?php
declare(strict_types=1);

/**
 * Уровень 4 ремонта — строгое доказательство несовместности ТЗ (RitaDesignRepair, f7-1-4; Rita/ai-engineer/07, §2).
 *
 * Отдельный приём класса: доказательство строится только тогда, когда пространство решений действительно исчерпано —
 * топологический ход был приме́ним и не помог либо для нарушенного вида отказа топологического хода нет вовсе. Для
 * каждого нарушенного предельного состояния берётся наилучший доступный ход (самый большой профиль ряда в габарите,
 * самый большой размер ряда, лучшая марка по оси дефицита, наименьший ключ стандартного крепежа) и показывается, что
 * даже он оставляет условие нарушенным; из этого выводится граница осуществимости — минимальное изменение входного
 * требования, при котором решение появляется. Все числа и правила — данные SQL (`rita_repair_elasticity`,
 * `rita_repair_material`, `rita_repair_topology_move`, `rita_repair_socket_head`, `rita_eng_profile`,
 * `rita_eng_material`), здесь только порядок мышления. Приём живёт трейтом, чтобы класс ремонта не рос выше предела
 * длины файла (Rita/contracts/layers.json). Единицы — мм, Н, МПа.
 */
trait RitaRepairProofTrait
{
    /**
     * Доказательство несовместности ТЗ (уровень 4, f7-1-4). Строится только тогда, когда пространство решений
     * действительно исчерпано: топологический ход был приме́ним и не помог либо для нарушенного вида отказа
     * топологического хода нет вовсе. Для каждого нарушенного условия берётся наилучший доступный ход и
     * показывается, что даже он оставляет условие нарушенным; из этого выводится граница осуществимости.
     * @param array $base ответ уровня 0 с накопленными notes/refused
     * @return array|null ответ уровня 4 с proof_infeasible или null, если строгого доказательства нет
     */
    private function attemptProof(array $candidate, array $violations, array $base, bool $applicable): ?array
    {
        $violated = $this->governingConstraints($candidate, $violations);
        if ($violated === []) return null;

        $this->loadTopologyMoves();
        $hasRule = false;
        foreach ($violated as $c) {
            if ($this->topologyRow((string)$c['kind']) !== null) { $hasRule = true; break; }
        }
        if (!$applicable && $hasRule) return null;

        $this->loadElasticity();
        $this->loadMaterialRules();
        $vars = $this->proofVariables($candidate);
        $entries = [];
        foreach ($violated as $c) {
            $cert = $this->proofCertificate($c, $vars);
            if ($cert !== null) $entries[] = $cert;
        }
        $component = $this->socketCertificate((array)($base['refused'] ?? []));
        if ($entries === [] && $component === null) return null;

        $governing = $entries;
        if ($component !== null) $governing[] = $component;
        $best = $this->strongestCertificate($governing);
        $proof = ['schema' => self::PROOF_SCHEMA, 'verdict' => 'infeasible',
            'code' => (string)($best['code'] ?? 'proof.infeasible'), 'governing' => $governing,
            'bound' => $this->proofBound($best), 'minimal_change' => (array)($best['minimal_change'] ?? []),
            'steps' => ['proof.exhausted', 'proof.bound', 'proof.infeasible']];
        return ['schema' => self::SCHEMA, 'level' => 4, 'patched_candidate' => null, 'proof_infeasible' => $proof,
            'next_level' => null, 'moves' => [], 'cone' => [],
            'notes' => array_values(array_unique(array_merge((array)($base['notes'] ?? []), ['proof.infeasible']))),
            'elasticities' => [], 'refused' => (array)($base['refused'] ?? [])];
    }

    /** @return list<array> переменные, доступные доказательству: сечение/размер, рама и материал */
    private function proofVariables(array $candidate): array
    {
        $vars = $this->normalizeVars($candidate['design_vars'] ?? null);
        if ($vars === []) {
            $frame = $this->frameVariable($candidate);
            if ($frame !== null) $vars[] = $frame['variable'];
        }
        foreach ($this->level2Variables($candidate) as $mv) $vars[] = $mv;
        return $vars;
    }

    /**
     * Сертификат несовместности по одному нарушенному условию: перебирает все доступные переменные; если хоть одна
     * может закрыть условие — доказательства нет (null), иначе возвращает ход с наибольшим достижимым запасом.
     * @return array|null
     */
    private function proofCertificate(array $c, array $vars): ?array
    {
        $util = $c['util'];
        $have = $this->num($c['have'] ?? null);
        $limit = $this->num($c['limit'] ?? null);
        if ($util === null || $util <= 1.0 || $have === null || $limit === null) return null;

        $worst = null;
        foreach ($vars as $v) {
            $canClose = false;
            $cert = ($v['kind'] ?? '') === 'material'
                ? $this->materialCertificate($c, $v, $have, $limit, $canClose)
                : $this->sectionCertificate($c, $v, $have, $limit, (float)$util, $canClose);
            if ($canClose) return null;
            if (is_array($cert) && ($worst === null || $cert['achievable_factor'] > $worst['achievable_factor'])) $worst = $cert;
        }
        return $worst;
    }

    /**
     * Сертификат по сечению/размеру: у нарушенного условия с показателем p < 0 нужный рост переменной r = util^(-1/p)
     * сравнивается с достижимым ростом по ряду. canClose — переменная закрывает условие (тогда доказательства нет).
     * @return array|null
     */
    private function sectionCertificate(array $c, array $v, float $have, float $limit, float $util, bool &$canClose): ?array
    {
        $found = null;
        foreach ((array)($v['roles'] ?? []) as $role) {
            $row = $this->expo((string)$c['kind'], (string)$role);
            if ($row === null) continue;
            $p = (float)$row['exponent'];
            if ($p >= 0.0) continue;
            $x0 = $this->num($v['geometry'][$role] ?? ($v['value'] ?? null));
            if ($x0 === null || $x0 <= 0.0) continue;
            $am = $this->achievableMax($v, (string)$role);
            if ($am === null) continue;
            $achFactor = $am['value'] / $x0;
            $bestHave = $have * ($achFactor ** $p);
            if ($bestHave <= $limit + 1e-9) { $canClose = true; return null; }
            $reqFactor = $util ** (-1.0 / $p);
            $cert = ['kind' => 'section', 'failure_kind' => (string)$c['kind'], 'variable' => (string)$v['name'],
                'role' => (string)$role, 'exponent' => $p, 'current' => $x0,
                'required_value' => $x0 * $reqFactor, 'required_factor' => $reqFactor,
                'achievable_max' => $am['value'], 'achievable_factor' => $achFactor,
                'achievable_id' => (string)($am['id'] ?? ''), 'best_have' => $bestHave, 'have' => $have, 'limit' => $limit,
                'code' => !empty($am['capped']) ? 'bound.limit' : 'series.max',
                'minimal_change' => ['field' => $this->limitName($c), 'from' => $limit, 'to' => $bestHave]];
            if ($found === null || $achFactor > $found['achievable_factor']) $found = $cert;
        }
        return $found;
    }

    /**
     * Сертификат по марке материала: нужное свойство (ось дефицита из rita_repair_material) должно вырасти в util раз;
     * если ни одна проверенная марка не даёт такого свойства — смена марки не поможет. canClose — марка нашлась.
     * @return array|null
     */
    private function materialCertificate(array $c, array $v, float $have, float $limit, bool &$canClose): ?array
    {
        $rule = $this->materialRules[(string)$c['kind']] ?? null;
        if ($rule === null) return null;
        $prop = (string)$rule['property'];
        if ($prop === 'corr_group' || !preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $prop)) return null;
        $cur = $this->materialRow((string)$v['material_id']);
        if ($cur === null) return null;
        $c0 = $this->num($cur[$prop] ?? null);
        if ($c0 === null || $c0 <= 0.0) return null;
        $util = $have / $limit;
        $max = 0.0; $bestId = '';
        foreach ($this->mem->rows('SELECT id, ' . $prop . ' AS v FROM rita_eng_material WHERE verified = 1') as $m) {
            $val = $this->num($m['v'] ?? null);
            if ($val !== null && $val > $max) { $max = $val; $bestId = (string)$m['id']; }
        }
        if ($max <= 0.0) return null;
        $achFactor = $max / $c0;
        $bestHave = $have / $achFactor;
        if ($bestHave <= $limit + 1e-9) { $canClose = true; return null; }
        return ['kind' => 'material', 'failure_kind' => (string)$c['kind'], 'variable' => (string)$v['name'],
            'role' => $prop, 'property' => $prop, 'current' => $c0, 'required_value' => $c0 * $util,
            'required_factor' => $util, 'achievable_max' => $max, 'achievable_factor' => $achFactor,
            'achievable_id' => $bestId, 'best_have' => $bestHave, 'have' => $have, 'limit' => $limit,
            'code' => 'material.max_property',
            'minimal_change' => ['field' => $this->limitName($c), 'from' => $limit, 'to' => $bestHave]];
    }

    /**
     * Наибольшее доступное значение свойства переменной: у профиля — по ряду сортамента (и по габариту bounds),
     * у числа — по ряду. capped — значение упёрлось в габарит ТЗ, а не в конец ряда.
     * @return array{value:float,unbounded:float,capped:bool,id:string}|null
     */
    private function achievableMax(array $v, string $role): ?array
    {
        if (($v['kind'] ?? '') === 'profile') {
            $kind = (string)$v['series_kind'];
            $picker = new RitaProfilePicker($this->mem);
            $all = $picker->series($kind);
            if ($all === []) return null;
            $need = ['kind' => $kind];
            if (isset($v['bounds']['max_h'])) $need['max_h'] = (float)$v['bounds']['max_h'];
            if (isset($v['bounds']['max_mass'])) $need['max_mass'] = (float)$v['bounds']['max_mass'];
            $within = $picker->filter($need);
            if ($within === []) return null;
            $best = null;
            foreach ($within as $p) if ($best === null || (float)$p[$role] > (float)$best[$role]) $best = $p;
            if ($best === null) return null;
            $maxAll = $this->maxMetric($all, $role);
            return ['value' => (float)$best[$role], 'unbounded' => $maxAll,
                'capped' => $maxAll > (float)$best[$role] + 1e-9, 'id' => (string)$best['id']];
        }
        if (($v['kind'] ?? '') === 'number') {
            $series = array_values(array_filter(array_map(fn($x) => $this->num($x), (array)($v['series'] ?? [])), static fn($x): bool => $x !== null));
            if ($series === []) return null;
            $m = (float)max($series);
            return ['value' => $m, 'unbounded' => $m, 'capped' => false, 'id' => ''];
        }
        return null;
    }

    private function maxMetric(array $profiles, string $role): float
    {
        $m = 0.0;
        foreach ($profiles as $p) if (isset($p[$role]) && (float)$p[$role] > $m) $m = (float)$p[$role];
        return $m;
    }

    /**
     * Сертификат несовместности для узла: ход уровня 3 упёрся в наименьший размер ключа стандартного крепежа.
     * @param list<array> $refused отказы уровня 3
     * @return array|null
     */
    private function socketCertificate(array $refused): ?array
    {
        foreach ($refused as $r) {
            if (!is_array($r) || (string)($r['code'] ?? '') !== 'socket.still_blocked') continue;
            $this->loadSocketHeads();
            $minKey = 0.0;
            foreach ($this->socketHeads as $h) {
                $k = (float)($h['socket_key_mm'] ?? 0.0);
                if ($k > 0.0 && ($minKey <= 0.0 || $k < $minKey)) $minKey = $k;
            }
            $available = $this->num($r['available_mm'] ?? null);
            if ($minKey <= 0.0 || $available === null || $minKey <= $available + 1e-9) continue;
            return ['kind' => 'component', 'op_code' => 'swap_socket_head', 'variable' => 'fastener',
                'role' => 'socket_key_mm', 'current' => (float)($r['socket_key_mm'] ?? 0.0),
                'required_value' => $minKey, 'required_factor' => 0.0, 'achievable_max' => $minKey,
                'achievable_factor' => 0.0, 'achievable_id' => '', 'best_have' => $minKey, 'have' => $minKey,
                'limit' => $available, 'code' => 'wrench.no_smaller_key',
                'minimal_change' => ['field' => 'access_zone_mm', 'from' => $available, 'to' => $minKey]];
        }
        return null;
    }

    /** @return array ход с наибольшим достижимым запасом (самая слабая граница) */
    private function strongestCertificate(array $entries): array
    {
        $best = $entries[0] ?? [];
        foreach ($entries as $e) {
            if ((float)($e['achievable_factor'] ?? 0.0) > (float)($best['achievable_factor'] ?? 0.0)) $best = $e;
        }
        return $best;
    }

    /** @return array сводка границы осуществимости для доказательства */
    private function proofBound(array $best): array
    {
        return ['failure_kind' => (string)($best['failure_kind'] ?? ''), 'variable' => (string)($best['variable'] ?? ''),
            'role' => (string)($best['role'] ?? ''), 'required' => (float)($best['required_value'] ?? 0.0),
            'available' => (float)($best['achievable_max'] ?? 0.0), 'limit' => (float)($best['limit'] ?? 0.0),
            'best' => (float)($best['best_have'] ?? 0.0)];
    }

    /** @return string имя входного требования, которое надо ослабить (из governing_vars условия) */
    private function limitName(array $c): string
    {
        foreach (array_reverse((array)($c['governing_vars'] ?? [])) as $v) {
            $s = strtolower((string)$v);
            if ($s !== '' && (str_contains($s, 'limit') || str_contains($s, 'predel'))) return (string)$v;
        }
        return (string)$c['kind'] . '_limit';
    }
}
