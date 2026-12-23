<?php
declare(strict_types=1);

require_once __DIR__ . '/../../knowledge/rules/RitaDrawRules.php';
require_once __DIR__ . '/../../knowledge/rules/RitaExpression.php';

/**
 * Решатель проектирования (D-327r, docs/product/DESIGN_CONTRACT.md). Рита не изобретает заново: область описана данными, решатель
 * один для узла, машины, техпроцесса и линии. Дано что есть — он идёт вперёд: считает всё, что можно посчитать, спускается в части
 * системы, проверяет ограничения. Не хватает выбора человека — спрашивает; не хватает правила — называет; значений от себя не берёт.
 * Изменился выбор — тот же решатель заново: перестройка получается сама. Каждый шаг помнит закон и источник.
 */
final class RitaDesigner
{
    private const MAX_DEPTH = 6;
    private RitaDrawRules $rules;

    public function __construct(private RitaMemory $mem, string $system = 'ESKD') { $this->rules = new RitaDrawRules($mem, $system); }

    /**
     * → { domain, state: done|ask|blocked|violated, values, ask: [{var,title,unit,options,dflt}], missing: [что не вышло посчитать],
     *     limits: [нарушения], trace: [{var,value,why,source,verified}], assumed: [принятые допущения], rcl: [строки] }.
     */
    public function solve(string $domain, array $given, int $depth = 0): array
    {
        $d = $this->mem->row('SELECT * FROM rita_design_domain WHERE domain = ?', [$domain]);
        if (!$d || $depth > self::MAX_DEPTH) return ['domain' => $domain, 'state' => 'blocked', 'values' => [], 'ask' => [], 'missing' => [$domain], 'limits' => [], 'trace' => [], 'assumed' => [], 'rcl' => [], 'norms' => []];
        $vars = $this->mem->rows('SELECT * FROM rita_design_var WHERE domain = ? ORDER BY rowid', [$domain]);
        $known = $given; $assumed = []; $trace = []; $missing = []; $rcl = []; $ask = []; $limits = [];
        foreach ($vars as $v) if ($v['kind'] !== 'calc' && !array_key_exists($v['var'], $known) && $v['dflt'] !== '') {
            $known[$v['var']] = is_numeric($v['dflt']) ? (float)$v['dflt'] : (string)$v['dflt'];
            $assumed[] = (string)$v['var'];
        }
        $calcs = $this->mem->rows('SELECT * FROM rita_design_calc WHERE domain = ? ORDER BY n, id', [$domain]);
        $children = $this->mem->rows('SELECT * FROM rita_design_child WHERE domain = ? ORDER BY n', [$domain]);
        $done = [];
        do {
            $moved = false;
            foreach ($calcs as $c) {
                if (array_key_exists($c['var'], $known) || !$this->active((string)$c['cond'], $known)) continue;
                $value = $this->value($c, $known, $missing);
                if ($value === null) continue;
                $known[$c['var']] = $value; $moved = true;
                $trace[] = ['var' => $c['var'], 'value' => $value, 'why' => $c['why'], 'source' => $c['source'], 'verified' => (int)$c['verified'] === 1];
            }
            foreach ($children as $k) {
                if (isset($done[$k['n']]) || !$this->active((string)$k['cond'], $known)) continue;
                $in = $this->mapped((string)$k['map'], $known);
                if ($in === null) continue;
                // Заданное «префикс_величина» закрепляет величину дочерней области (П-216: запас закреплённой конструкции).
                $pre = $k['prefix'] . '_';
                foreach ($given as $gk => $gv) if (str_starts_with((string)$gk, $pre)) $in[substr((string)$gk, strlen($pre))] ??= $gv;
                $done[$k['n']] = true; $moved = true;
                $r = $this->solve((string)$k['child'], $in, $depth + 1);
                foreach ($r['values'] as $name => $val) $known[$k['prefix'] . '_' . $name] = $val;
                foreach ($r['trace'] as $t) $trace[] = ['var' => $k['prefix'] . '_' . $t['var']] + $t;
                foreach ($r['ask'] as $a) $ask[] = ['var' => $k['prefix'] . '.' . $a['var']] + $a;
                foreach ($r['missing'] as $m) $missing[] = $k['prefix'] . '.' . $m;
                foreach ($r['limits'] as $l) $limits[] = $l;
                foreach ($r['assumed'] as $a) $assumed[] = $k['prefix'] . '.' . $a;
                array_push($rcl, ...$r['rcl']);
            }
        } while ($moved);

        foreach ($vars as $v) if ($v['kind'] !== 'calc' && !array_key_exists($v['var'], $known))
            $ask[] = ['var' => $v['var'], 'title' => $v['title'], 'unit' => $v['unit'], 'options' => array_values(array_filter(explode('|', (string)$v['options']))), 'dflt' => $v['dflt']];
        foreach ($this->mem->rows('SELECT * FROM rita_design_limit WHERE domain = ? ORDER BY id', [$domain]) as $l) {
            if (!$this->active((string)$l['cond'], $known)) continue;
            $a = $this->number((string)$l['lhs'], $known); $b = $this->number((string)$l['rhs'], $known);
            if ($a === null || $b === null) continue;
            if (!match ($l['op']) { '<=' => $a <= $b, '>=' => $a >= $b, '<' => $a < $b, default => $a > $b })
                $limits[] = ['rule' => $l['id'], 'have' => round($a, 3), 'op' => $l['op'], 'want' => round($b, 3), 'why' => $l['why'], 'source' => $l['source']];
        }
        $goals = array_filter(explode(' ', (string)$d['goals']));
        $open = array_values(array_filter($goals, fn($g) => !array_key_exists($g, $known)));
        if ($open !== [] && $ask === []) array_push($missing, ...$open);
        $state = $ask !== [] && $open !== [] ? 'ask' : ($open !== [] || $missing !== [] ? 'blocked' : ($limits !== [] ? 'violated' : 'done'));
        if ($state === 'done' || $state === 'violated') {
            // Целое решает компоновку (П-142, E-61): одноимённое тело области заменяет тело её дочерней области.
            $own = $this->emit($domain, $known);
            $names = array_flip(array_filter(array_map(fn($l) => self::bodyName($l), $own)));
            $rcl = [...array_filter($rcl, fn($l) => !isset($names[self::bodyName($l)])), ...$own];
        }
        // Одно и то же тело дважды (две строки выпуска разных исполнителей, повтор дочерней области) — одно тело (П-141, E-61).
        $rcl = array_values(array_unique($rcl));
        return ['domain' => $domain, 'state' => $state, 'values' => $known, 'ask' => $ask, 'missing' => array_values(array_unique($missing)), 'limits' => $limits, 'trace' => $trace, 'assumed' => $assumed, 'rcl' => $rcl,
            'norms' => $this->mem->rows('SELECT standard, covers, kind, state, note FROM rita_design_norm WHERE domain = ? ORDER BY n', [$domain])];
    }

    /** Весь диапазон: каждый вариант выбора решается заново; годные — впереди, у негодных — причина. */
    public function options(string $domain, string $var, array $given): array
    {
        $v = $this->mem->row('SELECT options FROM rita_design_var WHERE domain = ? AND var = ?', [$domain, $var]);
        $out = [];
        foreach (array_filter(explode('|', (string)($v['options'] ?? ''))) as $o) {
            $r = $this->solve($domain, [$var => $o] + $given);
            $out[] = ['option' => $o, 'state' => $r['state'], 'values' => $r['values'], 'limits' => $r['limits'], 'missing' => $r['missing']];
        }
        usort($out, fn($a, $b) => ($a['state'] !== 'done') <=> ($b['state'] !== 'done'));
        return $out;
    }

    private function active(string $cond, array $known): bool
    {
        $c = RitaDrawRules::parse($cond);
        return $c !== null && RitaDrawRules::holds($c, $known);
    }

    /** Значение строки расчёта: из правила или по формуле; ещё нельзя — null; правила нет в базе — в missing. */
    private function value(array $c, array $known, array &$missing): float|string|null
    {
        if ($c['code'] !== '') {
            $r = $this->rules->pick((string)$c['code'], $known);
            if ($r === null) { $missing[] = (string)$c['code']; return null; }
            $raw = (string)$r['value'];
            if (preg_match('/^(-?[\d.]+)\.\.(-?[\d.]+)$/', $raw, $m)) $v = match ($c['part']) { 'min' => (float)$m[1], 'max' => (float)$m[2], default => ((float)$m[1] + (float)$m[2]) / 2 };
            elseif (is_numeric($raw)) $v = (float)$raw;
            else return $raw;
        } else {
            $v = $this->number((string)$c['expr'], $known);
            if ($v === null) return null;
        }
        if ($c['snap'] === '') return $v;
        $series = $this->rules->pick((string)$c['snap'], $known);
        if ($series === null) { $missing[] = (string)$c['snap']; return null; }
        $list = array_map('floatval', explode(';', (string)$series['value']));
        sort($list);
        foreach ($list as $s) if ($s >= $v - 1e-9) return $s;
        // Ряд кончился, а стандарт — ряд предпочтительных чисел (строки series.extendable): продолжение — ряды того же
        // стандарта и единицы (П-146, E-66), как в rita-designer.mjs.
        if ($this->mem->value("SELECT 1 FROM rita_draw_rule WHERE code = 'series.extendable' AND value = ?", [(string)$series['standard']])) {
            $all = [];
            foreach ($this->mem->rows("SELECT value FROM rita_draw_rule WHERE standard = ? AND unit = ? AND code <> 'series.extendable'", [(string)$series['standard'], (string)$series['unit']]) as $r) {
                $p = array_map('trim', explode(';', (string)$r['value']));
                if (count($p) > 1 && count(array_filter($p, 'is_numeric')) === count($p)) foreach ($p as $x) $all[] = (float)$x;
            }
            sort($all);
            foreach ($all as $s) if ($s >= $v - 1e-9) return $s;
        }
        $missing[] = $c['snap'] . ' > ' . round($v, 2);
        return null;
    }

    /** Формула по числовым величинам; какой-то ещё нет — null. */
    private function number(string $src, array $known): ?float
    {
        try {
            foreach (RitaExpression::names($src) as $n) if (!isset($known[$n]) || !is_numeric($known[$n])) return null;
            return RitaExpression::evaluate($src, array_filter($known, 'is_numeric'));
        } catch (Throwable) { return null; }
    }

    private function mapped(string $map, array $known): ?array
    {
        $out = [];
        foreach (array_filter(array_map('trim', explode(';', $map))) as $pair) {
            [$name, $src] = array_map('trim', explode('=', $pair, 2));
            if (is_string($known[$src] ?? null)) { $out[$name] = $known[$src]; continue; }
            $v = $this->number($src, $known);
            if ($v === null) return null;
            $out[$name] = $v;
        }
        return $out;
    }

    /** Имя тела строки выпуска RCL (name=…); без имени — пустая строка. */
    private static function bodyName(string $line): string
    {
        return preg_match('/(?:^|\s)name=(\S+)/', $line, $m) ? $m[1] : '';
    }

    private function emit(string $domain, array $known): array
    {
        $out = [];
        foreach ($this->mem->rows('SELECT * FROM rita_design_emit WHERE domain = ? ORDER BY n', [$domain]) as $e) {
            if (!$this->active((string)$e['cond'], $known)) continue;
            [$name, $times] = $e['each'] !== '' ? array_map('trim', explode('=', (string)$e['each'], 2)) : ['', '1'];
            $count = (int)($this->number($times, $known) ?? 0);
            for ($i = 0; $i < $count; $i++) {
                $ctx = $name !== '' ? [$name => $i] + $known : $known;
                $out[] = (string)preg_replace_callback('/\{([^{}]+)\}/', function ($m) use ($ctx) {
                    $v = $this->number($m[1], $ctx);
                    return $v === null ? (string)($ctx[$m[1]] ?? $m[0]) : (string)(floor($v * 100 + 0.5) / 100);
                }, (string)$e['line']);
            }
        }
        return $out;
    }
}
