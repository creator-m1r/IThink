<?php
declare(strict_types=1);

/**
 * Динамическая сцена (Rita/docs/59-DYNAMICS.md, D-293r): совмещение сущностей картины мира, среды исполнения и процессов —
 * ход во времени с памятью. Слои проходятся последовательно на каждом шаге:
 *   среда (exec:*, постоянные с наследованием) → величины сущностей (rita_measure через rita_param_sym, или заданные в
 *   сцене) → правила процесса (rita_process_rule, по порядку) → условия перехода (rita_process_trigger): состояние
 *   сущности, следующий процесс, конец сцены. Ход записывается в rita_dyn_event (память динамики).
 * Код — только порядок; законы, процессы и среды — данные. Не хватает величины — сцена честно говорит, какой (а не
 * выдумывает число).
 *
 * Сцена: {id?, env, process, roles: {роль: понятие}, set: {«роль.величина»: число}, t_end?, dt?}
 * → {events: [{t, kind, text}], state: {роль: состояние}, values: {величина: число}, missing: [величина]}
 */
final class RitaDynamics
{
    public function __construct(private RitaMemory $mem, private ?RitaWorld $world = null) {}

    /** Постоянные среды с наследованием от родительской: своё перекрывает родительское. */
    public function envParams(string $env): array
    {
        $chain = [];
        for ($e = $env, $i = 0; $e !== '' && $i < 10; $i++) { $chain[] = $e; $e = (string)($this->mem->value('SELECT parent FROM rita_exec_env WHERE id = ?', [$e]) ?? ''); }
        $out = [];
        foreach (array_reverse($chain) as $e) foreach ($this->mem->rows('SELECT sym, num, den FROM rita_exec_param WHERE env = ?', [$e]) as $r) $out[(string)$r['sym']] = (int)$r['num'] / max(1, (int)$r['den']);
        return $out;
    }

    /** Величина сущности по понятию: rita_measure через rita_param_sym, с родами понятия (у вида нет — у рода). */
    public function entityValue(string $concept, string $sym): ?float
    {
        $ids = [$concept];
        if ($this->world !== null) {
            $ids = array_merge($ids, $this->world->genera($concept));
            // Свойство материала — через «из чего сделано»: прочность троса — у стали (система систем: изделие → материал).
            foreach ([$concept, ...$this->world->genera($concept)] as $c) foreach ($this->world->relations($c, 'made_of') as $r) $ids[] = (string)$r['obj'];
        }
        foreach ($ids as $c) foreach ($this->mem->rows('SELECT param, mult FROM rita_param_sym WHERE sym = ?', [$sym]) as $p) {
            $r = $this->mem->row('SELECT num, den FROM rita_measure WHERE concept = ? AND param = ?', [$c, $p['param']]);
            if ($r !== null) return (int)$r['num'] / max(1, (int)$r['den']) * (float)$p['mult'];
        }
        return null;
    }

    public function run(array $scene): array
    {
        $id = (string)($scene['id'] ?? ('scene:' . substr(md5(json_encode($scene)), 0, 10)));
        $env = (string)($scene['env'] ?? 'exec:earth_surface');
        $proc = (string)$scene['process'];
        $roles = (array)($scene['roles'] ?? []);
        $dt = (float)($scene['dt'] ?? 0.5); $tEnd = (float)($scene['t_end'] ?? 60);
        $vals = [];
        foreach ($this->envParams($env) as $k => $v) $vals['exec.' . $k] = $v;
        foreach ((array)($scene['set'] ?? []) as $k => $v) $vals[(string)$k] = (float)$v;
        $state = []; $events = []; $missing = []; $track = [];
        $envName = (string)($this->mem->value('SELECT name_ru FROM rita_exec_env WHERE id = ?', [$env]) ?? $env);
        $procName = (string)($this->mem->value('SELECT name_ru FROM rita_process WHERE id = ?', [$proc]) ?? $proc);
        $events[] = ['t' => 0.0, 'kind' => 'start', 'text' => "{$procName}, среда — {$envName}"];
        $rules = $this->mem->rows('SELECT sym, expr FROM rita_process_rule WHERE process = ? ORDER BY n', [$proc]);
        $trig = $this->mem->rows('SELECT * FROM rita_process_trigger WHERE process = ? ORDER BY n', [$proc]);
        // Величина роли, которой нет в сцене, — из картины мира (понятие роли и его роды).
        $derived = []; $busy = [];
        $resolve = function (string $name) use (&$vals, $roles, &$missing, &$derived, &$busy, $dt, &$resolve): ?float {
            if (array_key_exists($name, $vals)) return $vals[$name];
            if ($name === 't') return $vals['t'] ?? 0.0;
            if ($name === 'dt') return $dt;
            [$role, $sym] = array_pad(explode('.', $name, 2), 2, '');
            if ($sym !== '' && isset($roles[$role]) && ($v = $this->entityValue((string)$roles[$role], $sym)) !== null) return $vals[$name] = $v;
            // Нет в картине мира — вывод законом (rita_param_rule): сила тяги — масса на g на сцепление; правило класса понятия.
            if ($sym !== '' && isset($roles[$role]) && !isset($busy[$name])) {
                $busy[$name] = true; $before = $missing;
                foreach ($this->paramRules((string)$roles[$role], $sym) as $pr) {
                    $v = $this->evaluate(str_replace('self.', $role . '.', (string)$pr['expr']), $resolve);
                    if ($v !== null) { unset($busy[$name]); $derived[$name] = (string)$pr['note_ru']; $missing = $before; return $vals[$name] = $v; }
                }
                $missing = $before;
                unset($busy[$name]);
            }
            $missing[$name] = true;
            return null;
        };
        // Шаг k считает величины на момент k·dt (первый шаг — dt): время события — конец шага.
        for ($t = $dt; $t <= $tEnd + 1e-9; $t += $dt) {
            $vals['t'] = $t;
            foreach ($rules as $r) {
                // Величина состояния («положение = положение + скорость·dt») начинается с нуля.
                if (!array_key_exists((string)$r['sym'], $vals) && str_contains((string)$r['expr'], (string)$r['sym'])) $vals[(string)$r['sym']] = 0.0;
                $v = $this->evaluate((string)$r['expr'], $resolve);
                if ($v === null) break 2;
                $vals[(string)$r['sym']] = $v;
            }
            // Траектория: смещения ролей (роль.x — вдоль движения, роль.h — высота) на каждой секунде и в конце.
            if (abs($t - round($t)) < $dt / 2) foreach ($vals as $k => $v) if (preg_match('/^[a-z]+\.(x|h)$/', (string)$k)) $track[] = ['t' => round($t, 3), 'sym' => $k, 'v' => round($v, 3)];
            foreach ($trig as $tr) {
                if (isset($state[$tr['role']]) && $state[$tr['role']] === $tr['state']) continue;
                if ($this->condition((string)$tr['cond'], $resolve) !== true) continue;
                $state[(string)$tr['role']] = (string)$tr['state'];
                $text = preg_replace_callback('/\{([a-z_]+\.[A-Za-z_]+|t)\}/', fn($m) => isset($vals[$m[1]]) ? self::fmt($vals[$m[1]]) : $m[0], (string)$tr['say_ru']);
                $events[] = ['t' => round($t, 3), 'kind' => 'state', 'text' => $text];
                if ((string)$tr['next'] !== '') $events[] = ['t' => round($t, 3), 'kind' => 'process', 'text' => (string)($this->mem->value('SELECT name_ru || \': \' || note_ru FROM rita_process WHERE id = ?', [$tr['next']]) ?? $tr['next'])];
                if ((int)$tr['stop'] === 1) break 2;
                // Цепочка: следующий процесс продолжает сцену с теми же ролями и величинами.
                if ((string)$tr['next'] !== '' && ($nr = $this->mem->rows('SELECT sym, expr FROM rita_process_rule WHERE process = ? ORDER BY n', [$tr['next']])) !== []) {
                    $proc = (string)$tr['next']; $rules = $nr;
                    $trig = $this->mem->rows('SELECT * FROM rita_process_trigger WHERE process = ? ORDER BY n', [$proc]);
                    continue 2;
                }
            }
        }
        foreach ($derived as $k => $note) $events[] = ['t' => 0.0, 'kind' => 'derived', 'text' => "{$k} = " . self::fmt((float)$vals[$k]) . " — выведено: {$note}"];
        if ($missing !== []) $events[] = ['t' => round($vals['t'] ?? 0, 3), 'kind' => 'missing', 'text' => 'не хватает величин: ' . implode(', ', array_keys($missing))];
        elseif ($state === []) $events[] = ['t' => $tEnd, 'kind' => 'stop', 'text' => 'за время сцены условия перехода не наступили'];
        $this->remember($id, $events, $vals);
        foreach ($vals as $k => $v) if (preg_match('/^[a-z]+\.(x|h)$/', (string)$k)) $track[] = ['t' => round((float)($vals['t'] ?? 0), 3), 'sym' => $k, 'v' => round($v, 3)];
        return ['id' => $id, 'track' => $track, 'events' => $events, 'state' => $state, 'values' => array_map(fn($v) => round($v, 4), array_filter($vals, fn($k) => $k !== 't', ARRAY_FILTER_USE_KEY)), 'missing' => array_keys($missing)];
    }

    /** Правила вывода величины для понятия: правило его класса (вида и родов, ближнее — первым). */
    private function paramRules(string $concept, string $sym): array
    {
        try { $rows = $this->mem->rows('SELECT class, expr, note_ru FROM rita_param_rule WHERE sym = ? ORDER BY n', [$sym]); } catch (Throwable) { return []; }
        $chain = $this->world !== null ? [$concept, ...$this->world->genera($concept)] : [$concept];
        usort($rows, fn($a, $b) => (array_search($a['class'], $chain, true) === false ? 99 : array_search($a['class'], $chain, true)) <=> (array_search($b['class'], $chain, true) === false ? 99 : array_search($b['class'], $chain, true)));
        return array_values(array_filter($rows, fn($r) => in_array($r['class'], $chain, true) || $r['class'] === '*'));
    }

    /** Рассказ сцены по событиям: «t = 4 с: трос рвётся…». */
    public static function narrate(array $res): string
    {
        return implode("\n", array_map(fn($e) => ($e['t'] > 0 ? 't = ' . self::fmt((float)$e['t']) . ' с: ' : '') . $e['text'], $res['events']));
    }

    private function remember(string $scene, array $events, array $vals): void
    {
        try {
            $this->mem->exec('DELETE FROM rita_dyn_event WHERE scene = ?', [$scene]);
            foreach ($events as $n => $e) $this->mem->exec('REPLACE INTO rita_dyn_event (scene, n, t, kind, text_ru, data) VALUES (?,?,?,?,?,?)',
                [$scene, $n + 1, $e['t'], $e['kind'], $e['text'], $n === count($events) - 1 ? json_encode(array_map(fn($v) => round($v, 4), $vals), JSON_UNESCAPED_UNICODE) : null]);
        } catch (Throwable) { /* память динамики — не обязательна для хода сцены */ }
    }

    public static function fmt(float $v): string
    {
        $r = abs($v) >= 100 ? round($v) : round($v, 2);
        return str_replace('.', ',', (string)$r);
    }

    /** Условие: выражение сравнения (> < >= <= ==), связки and / or. */
    private function condition(string $cond, callable $resolve): ?bool
    {
        foreach (preg_split('/\s+or\s+/u', $cond) as $any) {
            $all = true;
            foreach (preg_split('/\s+and\s+/u', $any) as $c) {
                if (!preg_match('/^(.+?)\s*(>=|<=|==|>|<)\s*(.+)$/u', trim($c), $m)) return null;
                $a = $this->evaluate($m[1], $resolve); $b = $this->evaluate($m[3], $resolve);
                if ($a === null || $b === null) return null;
                $ok = match ($m[2]) { '>' => $a > $b, '<' => $a < $b, '>=' => $a >= $b, '<=' => $a <= $b, '==' => abs($a - $b) < 1e-9 };
                if (!$ok) { $all = false; break; }
            }
            if ($all) return true;
        }
        return false;
    }

    /**
     * Безопасный разбор выражения: числа, имена величин (роль.величина, exec.g, t), + − * / ^, скобки, функции min, max,
     * abs, sqrt. Никакого eval. → число | null (величины не хватает)
     */
    public function evaluate(string $expr, callable $resolve): ?float
    {
        preg_match_all('/\s*(\d+(?:[.,]\d+)?|[A-Za-z_][A-Za-z_0-9]*(?:\.[A-Za-z_][A-Za-z_0-9]*)?|[-+*\/^(),])/u', $expr, $m);
        $tok = $m[1]; $i = 0;
        $fail = false;
        $expr0 = null; $term = null; $factor = null; $unary = null; $atom = null;
        $expr0 = function () use (&$tok, &$i, &$term) { $v = $term(); while ($v !== null && isset($tok[$i]) && in_array($tok[$i], ['+', '-'], true)) { $op = $tok[$i++]; $w = $term(); if ($w === null) return null; $v = $op === '+' ? $v + $w : $v - $w; } return $v; };
        $term = function () use (&$tok, &$i, &$factor) { $v = $factor(); while ($v !== null && isset($tok[$i]) && in_array($tok[$i], ['*', '/'], true)) { $op = $tok[$i++]; $w = $factor(); if ($w === null) return null; $v = $op === '*' ? $v * $w : ($w == 0.0 ? INF : $v / $w); } return $v; };
        $factor = function () use (&$tok, &$i, &$unary, &$factor) { $v = $unary(); if ($v !== null && ($tok[$i] ?? '') === '^') { $i++; $w = $factor(); return $w === null ? null : $v ** $w; } return $v; };
        $unary = function () use (&$tok, &$i, &$unary, &$atom) { if (($tok[$i] ?? '') === '-') { $i++; $v = $unary(); return $v === null ? null : -$v; } return $atom(); };
        $atom = function () use (&$tok, &$i, &$expr0, $resolve) {
            $x = $tok[$i++] ?? null;
            if ($x === null) return null;
            if ($x === '(') { $v = $expr0(); if (($tok[$i] ?? '') !== ')') return null; $i++; return $v; }
            if (preg_match('/^\d/', $x)) return (float)str_replace(',', '.', $x);
            if (in_array($x, ['min', 'max', 'abs', 'sqrt'], true) && ($tok[$i] ?? '') === '(') {
                $i++; $args = [];
                while (true) { $v = $expr0(); if ($v === null) return null; $args[] = $v; if (($tok[$i] ?? '') === ',') { $i++; continue; } break; }
                if (($tok[$i] ?? '') !== ')') return null; $i++;
                return match ($x) { 'min' => min($args), 'max' => max($args), 'abs' => abs($args[0]), 'sqrt' => sqrt(max(0.0, $args[0])) };
            }
            return $resolve($x);
        };
        $v = $expr0();
        return $i === count($tok) ? $v : null;
    }
}
