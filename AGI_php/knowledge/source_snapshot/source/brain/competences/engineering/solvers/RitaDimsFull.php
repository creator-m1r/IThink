<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../knowledge/rules/RitaDims.php';

/**
 * Полный анализатор размерностей СИ (И3, ai-engineer/11 п.36, 04 п.6; D-355r, П-36).
 *
 * Надстройка над RitaDims: тот же разбор выражений (сложение, умножение, степени, функции) для одной формулы, плюс
 * недостающее для сплошного охвата базы:
 *   - все функции ядра выражений (tab, ifz, step, min/max, sqrt/cbrt, exp/ln/log, тригонометрия, atan2, hypot, pow, sign);
 *   - производные и дифференциалы: deriv/d/partial(expr, x) и dd(expr, x, n) — размерность выражения делится на
 *     размерность переменной (в степени n);
 *   - эмпирические коэффициенты: числа-переводы единиц безразмерны и подстраиваются в суммах, а литералы с явной
 *     размерностью берутся из dim.const и таблицы коэффициентов (передаётся строками, как dim.unit);
 *   - обратный вывод внутри формулы: равенство слагаемых, основания степени и аргументов min/max/tab позволяет узнать
 *     размерность ещё не объявленного входа (tube_od - 2*tube_wall ⇒ tube_wall = L), а не только сообщить «неизвестно»;
 *   - сплошной разбор области и всей базы: прямой и обратный вывод до неподвижности, перенос размерностей дочерних
 *     областей через префикс, нормировка свободного масштаба (без опорной размерности) к безразмерному.
 *
 * Закон: код — порядок; единицы, коэффициенты и их размерности — строки данных (rita_order dim.unit/dim.const).
 * Возврат check() совместим с RitaDims::check(): status ok|mismatch|inner|unknown|no_unit, got, want, errors, missing.
 */
final class RitaDimsFull
{
    private const BASE = ['M', 'L', 'T', 'K', 'A'];

    /** Функции, размерность которых определена ниже в callNode(). */
    private const FUNCS = [
        'min', 'max', 'abs', 'sqrt', 'cbrt', 'exp', 'ln', 'log', 'log10',
        'sin', 'cos', 'tan', 'asin', 'acos', 'atan', 'atan2', 'hypot',
        'round', 'floor', 'ceil', 'sign', 'pow', 'tab', 'ifz', 'step',
        'deriv', 'd', 'partial', 'dd',
    ];

    /** @var array<string,array> единица → размерность */
    private array $unit = [];
    /** @var array<string,array> литерал → размерность (скрытые постоянные) */
    private array $const = [];
    /** @var array<string,array> литерал → размерность (эмпирический коэффициент) */
    private array $emp = [];
    /** @var array<string,array> литералы, которым размерность понадобилась при балансе формулы */
    private array $learnedConst = [];
    /** @var array<string,bool> использованные скрытые постоянные */
    private array $empUsed = [];
    /** @var array<string,array> кэш разобранных выражений */
    private array $astCache = [];

    public bool $consts = false;

    /** @param array $unitRows строки dim.unit (key_name, dir); constRows — dim.const; empRows — таблица коэффициентов. */
    public function __construct(array $unitRows, array $constRows = [], array $empRows = [])
    {
        foreach ($unitRows as $r) $this->unit[(string)$r['key_name']] = self::parseDim((string)$r['dir']);
        foreach ($constRows as $r) $this->const[(string)$r['key_name']] = self::parseDim((string)$r['dir']);
        foreach ($empRows as $r) $this->emp[(string)$r['key_name']] = self::parseDim((string)$r['dir']);
    }

    public static function fromRows(array $unitRows, array $constRows = [], array $empRows = []): self
    {
        return new self($unitRows, $constRows, $empRows);
    }

    /** «M1 L-3» → ['M' => 1.0, 'L' => -3.0]; неизвестный значок игнорируется, как в данных. */
    public static function parseDim(string $s): array
    {
        $d = [];
        foreach (preg_split('/\s+/', trim($s)) ?: [] as $p) {
            if (preg_match('/^([A-Z])(-?\d+(?:\.\d+)?)$/', $p, $m) && in_array($m[1], self::BASE, true)) {
                $d[$m[1]] = (float)$m[2];
            }
        }
        return self::norm($d);
    }

    public static function show(?array $d): string
    {
        if ($d === null) return '?';
        if ($d === []) return '1';
        $out = [];
        foreach (self::BASE as $b) if (isset($d[$b])) $out[] = $b . (fmod((float)$d[$b], 1.0) == 0.0 ? (int)$d[$b] : $d[$b]);
        return implode(' ', $out);
    }

    private static function norm(array $d): array
    {
        $o = [];
        foreach (self::BASE as $b) if (isset($d[$b]) && abs((float)$d[$b]) > 1e-9) $o[$b] = round((float)$d[$b], 6);
        return $o;
    }

    private static function eq(?array $a, ?array $b): bool
    {
        if ($a === null || $b === null) return $a === $b;
        $a = self::norm($a); $b = self::norm($b);
        if (count($a) !== count($b)) return false;
        foreach ($a as $k => $v) if (!isset($b[$k]) || abs($v - $b[$k]) > 1e-6) return false;
        return true;
    }

    /** Единицы данных с этой размерностью (для предложения единицы величине без неё, П-87). */
    public function unitsOf(array $dim): array
    {
        $want = self::norm($dim);
        return array_keys(array_filter($this->unit, static fn($d) => self::eq($d, $want)));
    }

    /** Размерность единицы из данных; нет строки или пусто — null (неизвестно). */
    public function ofUnit(string $u): ?array
    {
        $u = trim($u);
        return $u !== '' && array_key_exists($u, $this->unit) ? $this->unit[$u] : null;
    }

    /** Размерность единицы, если это уже массив (выведенная ранее), иначе по таблице. */
    private function resolve($u): ?array
    {
        if (is_array($u)) return self::norm($u);
        return $this->ofUnit((string)$u);
    }

    // ==========================================================================================
    // Разбор одного выражения (совместимо с RitaDims::check)
    // ==========================================================================================

    /**
     * check(expr, [величина => единица|размерность], единица результата) →
     *   {status, got, want, errors, missing, const, inferred, empirical}
     */
    public function check(string $expr, array $varUnits, string $resultUnit = ''): array
    {
        $vals = [];
        foreach ($varUnits as $n => $u) $vals[(string)$n] = $this->resolve($u);
        $want = $this->resolve($resultUnit);

        $this->learnedConst = [];
        $this->empUsed = [];
        try {
            $root = $this->parse($expr);
        } catch (Throwable $e) {
            return ['status' => 'unknown', 'got' => null, 'want' => $want, 'errors' => ['parse'], 'missing' => [],
                'const' => false, 'coefficient' => null, 'inferred' => [], 'empirical' => []];
        }

        $learn = []; $miss = []; $errors = [];
        for ($try = 0; $try < 6; $try++) {
            $learn = []; $miss = []; $errors = [];
            $v = $this->evalNode($root, $vals, $learn, $miss, $errors);
            if ($learn === []) break;
            foreach ($learn as $n => $d) $vals[$n] = $d;
        }
        if ($want !== null) {
            $learnForced = [];
            $this->forceNode($root, $want, $vals, $learnForced);
            if ($learnForced !== []) {
                foreach ($learnForced as $n => $d) $vals[$n] = $d;
                $miss = []; $errors = [];
                $v = $this->evalNode($root, $vals, $learn, $miss, $errors);
            }
        }

        $got = $v['d'];
        if ($got === 'any') {
            return ['status' => $want === null ? 'no_unit' : 'ok', 'got' => $want, 'want' => $want,
                'errors' => $errors, 'missing' => [], 'const' => true, 'coefficient' => null,
                'inferred' => $learnForced ?? [], 'empirical' => $this->empReport()];
        }
        $status = $errors !== [] ? 'inner'
            : ($got === null ? 'unknown'
                : ($want === null ? 'no_unit' : (self::eq($got, $want) ? 'ok' : 'mismatch')));
        $coef = null;
        if ($status === 'mismatch' && is_array($got) && is_array($want) && isset($root) && $this->hasLiteral($root)) {
            // Эмпирический коэффициент: числовой множитель формулы несёт недостающую размерность (49.5, 9550 и подобные).
            // Это предложение данным, а не тихое прощение: строка остаётся несошедшейся до явной единицы коэффициента.
            $coef = [];
            foreach (self::BASE as $b) {
                $v = ($want[$b] ?? 0.0) - ($got[$b] ?? 0.0);
                if (abs($v) > 1e-9) $coef[$b] = round($v, 6);
            }
        }
        return ['status' => $status, 'got' => $got, 'want' => $want, 'errors' => $errors,
            'missing' => array_keys($miss), 'const' => false, 'coefficient' => $coef,
            'inferred' => $learnForced ?? [], 'empirical' => $this->empReport()];
    }

    private function empReport(): array
    {
        $r = [];
        foreach ($this->empUsed as $lit => $_) $r[$lit] = $this->const[$lit] ?? ($this->emp[$lit] ?? null);
        foreach ($this->learnedConst as $lit => $d) if (!isset($r[$lit])) $r[$lit] = $d;
        return $r;
    }

    // ==========================================================================================
    // Разбор области и сплошной охват базы
    // ==========================================================================================

    /**
     * Сплошной разбор: $domains = [имя => ['vars'=>[[var,unit]…], 'calcs'=>[[id,var,expr,code]…],
     *   'rules'=>[code=>unit|dim], 'children'=>[[child,prefix,map]…], 'title'=>…]].
     * Возврат: охват, по-областно размерности и покрытие, свободный масштаб и несведённые строки.
     */
    public function auditAll(array $domains): array
    {
        $resolved = []; $declared = [];
        foreach ($domains as $name => $spec) {
            $u = [];
            foreach ($spec['vars'] ?? [] as $v) {
                $var = (string)$v['var'];
                $d = $this->resolve((string)($v['unit'] ?? ''));
                if ($d !== null) $u[$var] = $d;
                $declared[$name][$var] = ($v['unit'] ?? '') !== '';
            }
            foreach ($spec['calcs'] ?? [] as $c) {
                $code = (string)($c['code'] ?? '');
                if ($code !== '' && !isset($u[(string)$c['var']]) && isset(($spec['rules'] ?? [])[$code])) {
                    $d = $this->resolve(($spec['rules'] ?? [])[$code]);
                    if ($d !== null) $u[(string)$c['var']] = $d;
                }
            }
            $resolved[$name] = $u;
        }

        $passes = $this->propagate($domains, $resolved);

        // Свободный масштаб: внешний вход без формулы (связная часть без опорной размерности) определён только с
        // точностью до множителя — нормируем его к безразмерному и дорешаем вычисляемые величины вторым проходом.
        $computed = [];
        foreach ($domains as $name => $spec) foreach ($spec['calcs'] ?? [] as $c) if (trim((string)($c['expr'] ?? '')) !== '') $computed[$name][(string)$c['var']] = true;
        $assumed = [];
        foreach ($domains as $name => $spec) {
            $need = [];
            foreach ($spec['calcs'] ?? [] as $c) {
                if (trim((string)($c['expr'] ?? '')) === '') continue;
                foreach ($this->exprVars((string)$c['expr']) as $n) if (($resolved[$name][$n] ?? null) === null && !isset($computed[$name][$n])) $need[$n] = true;
            }
            foreach (array_keys($need) as $n) {
                $resolved[$name][$n] = [];
                $assumed[] = ['domain' => $name, 'var' => $n];
            }
        }
        $this->propagate($domains, $resolved);

        // Итоговый разбор и покрытие.
        $total = 0; $covered = 0; $checked = 0; $ok = 0;
        $report = []; $errors = []; $uncovered = []; $statuses = ['ok' => 0, 'mismatch' => 0, 'inner' => 0, 'unknown' => 0, 'no_unit' => 0, 'const' => 0];
        foreach ($domains as $name => $spec) {
            $dTotal = 0; $dCovered = 0; $dOk = 0; $dChecked = 0; $dUncov = [];
            foreach ($spec['calcs'] ?? [] as $c) {
                $expr = (string)($c['expr'] ?? '');
                if (trim($expr) === '') continue;
                $dTotal++; $total++;
                $var = (string)$c['var'];
                $want = $resolved[$name][$var] ?? null;
                $learn = []; $miss = []; $errs = [];
                $root = $this->parse($expr);
                $v = $this->evalNode($root, $resolved[$name], $learn, $miss, $errs);
                $got = $v['d'];
                $isCovered = is_array($got) || $got === 'any';
                if ($isCovered) { $covered++; $dCovered++; }
                else {
                    $row = ['domain' => $name, 'id' => $c['id'] ?? '', 'var' => $var, 'expr' => $expr, 'missing' => array_keys($miss)];
                    $dUncov[] = $row; $uncovered[] = $row;
                }
                if ($got === 'any') { $statuses['const']++; $dOk++; $ok++; continue; }
                if ($errs !== []) {
                    $statuses['inner']++;
                    if ($isCovered) { $checked++; $dChecked++; }
                    $errors[] = ['domain' => $name, 'id' => $c['id'] ?? '', 'var' => $var, 'expr' => $expr, 'status' => 'inner', 'errors' => $errs];
                    continue;
                }
                if ($got === null) { $statuses['unknown']++; continue; }
                if ($want === null) { $statuses['no_unit']++; continue; }
                $checked++; $dChecked++;
                if (self::eq($got, $want)) { $statuses['ok']++; $dOk++; $ok++; }
                else {
                    $statuses['mismatch']++;
                    $coef = null;
                    if (is_array($got) && is_array($want) && $this->hasLiteral($root)) {
                        $coef = [];
                        foreach (self::BASE as $b) {
                            $dv = ($want[$b] ?? 0.0) - ($got[$b] ?? 0.0);
                            if (abs($dv) > 1e-9) $coef[$b] = round($dv, 6);
                        }
                    }
                    $errors[] = ['domain' => $name, 'id' => $c['id'] ?? '', 'var' => $var, 'expr' => $expr,
                        'status' => 'mismatch', 'got' => self::show($got), 'want' => self::show($want),
                        'coefficient' => $coef === null ? null : self::show($coef)];
                }
            }
            $report[$name] = [
                'total' => $dTotal, 'covered' => $dCovered, 'checked' => $dChecked, 'ok' => $dOk,
                'coverage' => $dTotal ? $dCovered / $dTotal : 1.0,
                'correct' => $dChecked ? $dOk / $dChecked : 1.0,
                'uncovered' => $dUncov,
                'units' => $resolved[$name],
            ];
        }

        return [
            'domains' => count($domains), 'total' => $total, 'covered' => $covered, 'checked' => $checked, 'ok' => $ok,
            'coverage' => $total ? $covered / $total : 1.0,
            'correct' => $checked ? $ok / $checked : 1.0,
            'statuses' => $statuses, 'report' => $report, 'errors' => $errors,
            'uncovered' => $uncovered, 'assumed' => $assumed, 'passes' => $passes,
        ];
    }

    /**
     * Прямой и обратный вывод до неподвижности: входы дочерних областей, префиксный перенос результатов детей
     * в родителя, разбор формул с обратной раздачей размерности внутри выражения. Возврат — число проходов.
     */
    private function propagate(array $domains, array &$resolved): int
    {
        $passes = 0;
        for (; $passes < 24; $passes++) {
            $changed = false;
            // 1. Входы дочерней области берут размерности из родительской по карте «дочерняя=родительская».
            foreach ($domains as $p => $spec) {
                foreach ($spec['children'] ?? [] as $ch) {
                    $child = (string)$ch['child'];
                    if (!isset($resolved[$child])) continue;
                    foreach ($this->parseMap((string)($ch['map'] ?? '')) as [$cv, $pv]) {
                        $pd = $resolved[$p][$pv] ?? null;
                        if ($pd !== null && ($resolved[$child][$cv] ?? null) === null) {
                            $resolved[$child][$cv] = $pd; $changed = true;
                        }
                    }
                }
            }
            // 2. Рассчитанные величины дочерней области видны родителю под её префиксом.
            foreach ($domains as $p => $spec) {
                foreach ($spec['children'] ?? [] as $ch) {
                    $child = (string)$ch['child'];
                    if (!isset($resolved[$child])) continue;
                    $pre = (string)($ch['prefix'] ?? '');
                    foreach ($resolved[$child] as $v => $d) {
                        $key = $pre === '' ? (string)$v : $pre . '_' . $v;
                        if (!isset($resolved[$p][$key])) { $resolved[$p][$key] = $d; $changed = true; }
                    }
                }
            }
            // 3. Прямой разбор формул и обратный вывод внутри формулы.
            foreach ($domains as $p => $spec) {
                foreach ($spec['calcs'] ?? [] as $c) {
                    $expr = (string)($c['expr'] ?? '');
                    if (trim($expr) === '') continue;
                    $learn = []; $miss = []; $errors = [];
                    try { $root = $this->parse($expr); }
                    catch (Throwable $e) { continue; }
                    for ($t = 0; $t < 4; $t++) {
                        $learn = []; $miss = []; $errors = [];
                        $v = $this->evalNode($root, $resolved[$p], $learn, $miss, $errors);
                        if ($learn === []) break;
                        foreach ($learn as $n => $d) if (($resolved[$p][$n] ?? null) === null) { $resolved[$p][$n] = $d; $changed = true; }
                    }
                    $var = (string)$c['var'];
                    if (is_array($v['d']) && ($resolved[$p][$var] ?? null) === null) {
                        $resolved[$p][$var] = $v['d']; $changed = true;
                    }
                }
            }
            if (!$changed) break;
        }
        return $passes;
    }

    /** Один домен: удобно для тестов и точечного разбора. */
    public function auditDomain(string $name, array $spec): array
    {
        $r = $this->auditAll([$name => $spec]);
        return $r['report'][$name] + ['coverage' => $r['coverage'], 'errors' => $r['errors'], 'assumed' => $r['assumed']];
    }

    /** «u=us; t2=t1» → [['u','us'], …] */
    private function parseMap(string $map): array
    {
        $out = [];
        foreach (array_filter(array_map('trim', explode(';', $map))) as $pair) {
            if (!str_contains($pair, '=')) continue;
            [$a, $b] = array_map('trim', explode('=', $pair, 2));
            if ($a !== '' && $b !== '') $out[] = [$a, $b];
        }
        return $out;
    }

    /** Имена величин в выражении (без функций и pi). */
    public function exprVars(string $expr): array
    {
        preg_match_all('/[A-Za-z_]\w*/', $expr, $m);
        return array_values(array_unique(array_diff($m[0], [...self::FUNCS, 'pi'])));
    }

    /** В выражении есть число-множитель (эмпирический коэффициент), которому может принадлежать недостающая размерность. */
    private function hasLiteral(array $node): bool
    {
        switch ($node['t']) {
            case 'num': return (string)$node['lit'] !== 'pi';
            case 'neg': return $this->hasLiteral($node['a']);
            case 'bin': return $this->hasLiteral($node['a']) || $this->hasLiteral($node['b']);
            case 'call': foreach ($node['a'] as $a) if ($this->hasLiteral($a)) return true; return false;
        }
        return false;
    }

    // ==========================================================================================
    // Разбор выражения в дерево
    // ==========================================================================================

    private array $toks = [];
    private int $pos = 0;

    private function parse(string $expr): array
    {
        if (isset($this->astCache[$expr])) return $this->astCache[$expr];
        preg_match_all('/\d+(?:\.\d+)?(?:[eE][-+]?\d+)?|[A-Za-z_]\w*|\*\*|[-+*\/^(),]/', $expr, $m);
        $this->toks = $m[0]; $this->pos = 0;
        if ($this->toks === []) throw new RuntimeException('dims.empty');
        $node = $this->pSum();
        if ($this->pos !== count($this->toks)) throw new RuntimeException('dims.tail');
        $this->astCache[$expr] = $node;
        return $node;
    }

    private function peek(): ?string { return $this->toks[$this->pos] ?? null; }
    private function eat(string $t): void { if ($this->peek() !== $t) throw new RuntimeException('dims.expect'); $this->pos++; }

    private function pSum(): array
    {
        $a = $this->pProd();
        while (in_array($this->peek(), ['+', '-'], true)) {
            $op = $this->toks[$this->pos++]; $b = $this->pProd();
            $a = ['t' => 'bin', 'op' => $op, 'a' => $a, 'b' => $b];
        }
        return $a;
    }

    private function pProd(): array
    {
        $a = $this->pPow();
        while (in_array($this->peek(), ['*', '/'], true)) {
            $op = $this->toks[$this->pos++]; $b = $this->pPow();
            $a = ['t' => 'bin', 'op' => $op, 'a' => $a, 'b' => $b];
        }
        return $a;
    }

    private function pPow(): array
    {
        $a = $this->pUnary();
        if (in_array($this->peek(), ['^', '**'], true)) {
            $this->pos++;
            $b = $this->pPow();
            return ['t' => 'bin', 'op' => '^', 'a' => $a, 'b' => $b];
        }
        return $a;
    }

    private function pUnary(): array
    {
        if ($this->peek() === '-') { $this->pos++; return ['t' => 'neg', 'a' => $this->pUnary()]; }
        if ($this->peek() === '+') { $this->pos++; return $this->pUnary(); }
        return $this->pPrimary();
    }

    private function pPrimary(): array
    {
        $t = $this->peek();
        if ($t === null) throw new RuntimeException('dims.end');
        if ($t === '(') {
            $this->pos++; $v = $this->pSum(); $this->eat(')');
            return $v;
        }
        $this->pos++;
        if (is_numeric($t)) return ['t' => 'num', 'v' => (float)$t, 'lit' => $t];
        if (!preg_match('/^[A-Za-z_]\w*$/', $t)) throw new RuntimeException('dims.token');
        if ($this->peek() === '(') {
            $this->pos++; $args = [];
            if ($this->peek() !== ')') {
                $args[] = $this->pSum();
                while ($this->peek() === ',') { $this->pos++; $args[] = $this->pSum(); }
            }
            $this->eat(')');
            return ['t' => 'call', 'f' => strtolower($t), 'a' => $args];
        }
        if ($t === 'pi') return ['t' => 'num', 'v' => M_PI, 'lit' => 'pi'];
        return ['t' => 'var', 'name' => $t];
    }

    // ==========================================================================================
    // Вычисление размерности узла с обратным выводом
    // ==========================================================================================

    /**
     * Возврат ['d' => array|null|'any', 'n' => ?float].
     * $learn — выведенные размерности ещё не объявленных величин; $miss — неразрешённые имена; $errors — нарушения.
     */
    private function evalNode(array $node, array $vals, array &$learn, array &$miss, array &$errors): array
    {
        switch ($node['t']) {
            case 'num':
                $lit = (string)$node['lit'];
                if (isset($this->const[$lit]) && $this->consts) { $this->empUsed[$lit] = true; return ['d' => $this->const[$lit], 'n' => $node['v']]; }
                if (isset($this->emp[$lit])) { $this->empUsed[$lit] = true; return ['d' => $this->emp[$lit], 'n' => $node['v']]; }
                return ['d' => 'any', 'n' => $node['v']];

            case 'var':
                $n = (string)$node['name'];
                if (array_key_exists($n, $vals) && $vals[$n] !== null) return ['d' => self::norm($vals[$n]), 'n' => null];
                if (array_key_exists($n, $learn)) return ['d' => self::norm($learn[$n]), 'n' => null];
                $miss[$n] = true;
                return ['d' => null, 'n' => null];

            case 'neg':
                $v = $this->evalNode($node['a'], $vals, $learn, $miss, $errors);
                return ['d' => $v['d'], 'n' => $v['n'] === null ? null : -$v['n']];

            case 'bin':
                $a = $this->evalNode($node['a'], $vals, $learn, $miss, $errors);
                $b = $this->evalNode($node['b'], $vals, $learn, $miss, $errors);
                return $this->evalBin($node['op'], $a, $b, $node['a'], $node['b'], $vals, $learn, $miss, $errors);

            case 'call':
                return $this->evalCall((string)$node['f'], $node['a'], $vals, $learn, $miss, $errors);
        }
        return ['d' => null, 'n' => null];
    }

    private function evalBin(string $op, array $a, array $b, array $na, array $nb, array $vals, array &$learn, array &$miss, array &$errors): array
    {
        if ($op === '+' || $op === '-') {
            $r = $this->same($a, $b, $op, $na, $nb, $vals, $learn, $miss, $errors);
            if ($a['n'] !== null && $b['n'] !== null) $r['n'] = $op === '+' ? $a['n'] + $b['n'] : $a['n'] - $b['n'];
            return $r;
        }
        $da = $a['d']; $db = $b['d'];
        if ($op === '^') {
            if ($db === null) {
                // База безразмерна — результат безразмерен при любом показателе; иначе значение показателя нужно.
                if ($da === 'any' || $da === []) return ['d' => $da, 'n' => null];
                $miss['^'] = true;
                return ['d' => null, 'n' => null];
            }
            if ($db === 'any' || $db === []) {
                if ($da === 'any' || $da === null) return ['d' => $da, 'n' => null];
                if ($da === []) return ['d' => [], 'n' => null];
                if ($b['n'] === null) { $miss['^'] = true; return ['d' => null, 'n' => null]; }
                return ['d' => self::norm(array_map(static fn($v) => $v * $b['n'], $da)), 'n' => null];
            }
            $errors[] = ['op' => '^', 'left' => self::show(is_array($db) ? $db : null), 'right' => '1'];
            return ['d' => null, 'n' => null];
        }
        // * и /
        if ($da === null || $db === null) return ['d' => null, 'n' => null];
        $n = $a['n'] !== null && $b['n'] !== null && ($op === '*' || abs($b['n']) > 1e-12)
            ? ($op === '*' ? $a['n'] * $b['n'] : $a['n'] / $b['n']) : null;
        if ($da === 'any' && $db === 'any') return ['d' => 'any', 'n' => $n];
        $x = $da === 'any' ? [] : $da;
        $y = $db === 'any' ? [] : $db;
        $d = $x;
        foreach ($y as $k => $v) $d[$k] = ($d[$k] ?? 0) + ($op === '*' ? $v : -$v);
        return ['d' => self::norm($d), 'n' => $n];
    }

    /** Сложение/вычитание: размерности равны; неизвестная сторона получает размерность известной. */
    private function same(array $a, array $b, string $op, array $na, array $nb, array $vals, array &$learn, array &$miss, array &$errors): array
    {
        $da = $a['d']; $db = $b['d'];
        if ($da === 'any' && $db === 'any') return ['d' => 'any', 'n' => null];
        if ($da === 'any') return ['d' => $db, 'n' => null];
        if ($db === 'any') return ['d' => $da, 'n' => null];
        if ($da === null && is_array($db)) { $this->forceNode($na, $db, $vals, $learn); return ['d' => $db, 'n' => null]; }
        if ($db === null && is_array($da)) { $this->forceNode($nb, $da, $vals, $learn); return ['d' => $da, 'n' => null]; }
        if ($da === null || $db === null) return ['d' => null, 'n' => null];
        if (!self::eq($da, $db)) $errors[] = ['op' => $op, 'left' => self::show($da), 'right' => self::show($db)];
        return ['d' => $da, 'n' => null];
    }

    private function evalCall(string $f, array $args, array $vals, array &$learn, array &$miss, array &$errors): array
    {
        $ev = function (int $i) use ($args, $vals, &$learn, &$miss, &$errors): array {
            return isset($args[$i]) ? $this->evalNode($args[$i], $vals, $learn, $miss, $errors) : ['d' => null, 'n' => null];
        };
        switch ($f) {
            case 'min':
            case 'max':
                if ($args === []) return ['d' => null, 'n' => null];
                $r = $ev(0);
                for ($i = 1; $i < count($args); $i++) $r = $this->same($r, $ev($i), $f, $args[0], $args[$i], $vals, $learn, $miss, $errors);
                return ['d' => $r['d'], 'n' => null];

            case 'abs':
            case 'round':
            case 'floor':
            case 'ceil':
                return ['d' => $ev(0)['d'], 'n' => null];

            case 'sign':
                return ['d' => [], 'n' => null];

            case 'sqrt':
                $d = $ev(0)['d'];
                return ['d' => ($d === null || $d === 'any') ? $d : self::norm(array_map(static fn($v) => $v / 2, $d)), 'n' => null];

            case 'cbrt':
                $d = $ev(0)['d'];
                return ['d' => ($d === null || $d === 'any') ? $d : self::norm(array_map(static fn($v) => $v / 3, $d)), 'n' => null];

            case 'exp':
            case 'ln':
            case 'log':
            case 'log10':
            case 'sin':
            case 'cos':
            case 'tan':
            case 'asin':
            case 'acos':
            case 'atan':
                $d = $ev(0)['d'];
                if (is_array($d) && $d !== []) $errors[] = ['op' => $f, 'left' => self::show($d), 'right' => '1'];
                return ['d' => [], 'n' => null];

            case 'atan2':
                if (count($args) >= 2) $this->same($ev(0), $ev(1), 'atan2', $args[0], $args[1], $vals, $learn, $miss, $errors);
                return ['d' => [], 'n' => null];

            case 'hypot':
                if ($args === []) return ['d' => null, 'n' => null];
                $r = $ev(0);
                for ($i = 1; $i < count($args); $i++) $r = $this->same($r, $ev($i), 'hypot', $args[0], $args[$i], $vals, $learn, $miss, $errors);
                return ['d' => $r['d'], 'n' => null];

            case 'pow':
                $a = $ev(0); $b = $ev(1);
                if ($b['d'] !== null && $b['d'] !== 'any' && $b['d'] !== []) $errors[] = ['op' => 'pow', 'left' => self::show(is_array($b['d']) ? $b['d'] : null), 'right' => '1'];
                if ($b['n'] !== null && is_array($a['d']) && $a['d'] !== []) return ['d' => self::norm(array_map(static fn($v) => $v * $b['n'], $a['d'])), 'n' => null];
                return ['d' => $a['d'], 'n' => null];

            case 'tab':
                // tab(x, x1, y1, x2, y2, …): узлы x и x1… одной размерности, значения y1… — размерности результата.
                if (count($args) < 3) return ['d' => null, 'n' => null];
                $x = $ev(0);
                for ($i = 1; $i < count($args); $i += 2) if (isset($args[$i])) $this->same($x, $ev($i), 'tab', $args[0], $args[$i], $vals, $learn, $miss, $errors);
                $val = isset($args[2]) ? $ev(2) : ['d' => null, 'n' => null];
                for ($i = 4; $i < count($args); $i += 2) if (isset($args[$i])) $val = $this->same($val, $ev($i), 'tab', $args[2], $args[$i], $vals, $learn, $miss, $errors);
                return ['d' => $val['d'], 'n' => null];

            case 'ifz':
                $a = $ev(0); $b = $ev(1);
                $r = $this->same(['d' => $a['d'], 'n' => null], ['d' => $b['d'], 'n' => null], 'ifz', $args[0] ?? ['t' => 'num', 'v' => 0, 'lit' => '0'], $args[1] ?? ['t' => 'num', 'v' => 0, 'lit' => '0'], $vals, $learn, $miss, $errors);
                return ['d' => $r['d'], 'n' => null];

            case 'step':
                $ev(0);
                return ['d' => [], 'n' => null];

            case 'deriv':
            case 'd':
            case 'partial':
                if (count($args) < 2) return ['d' => null, 'n' => null];
                return $this->derivative($ev(0)['d'], $this->evalNode($args[1], $vals, $learn, $miss, $errors)['d'], 1.0);

            case 'dd':
                if (count($args) < 2) return ['d' => null, 'n' => null];
                $n = isset($args[2]) ? $this->evalNode($args[2], $vals, $learn, $miss, $errors)['n'] : 1.0;
                return $this->derivative($ev(0)['d'], $this->evalNode($args[1], $vals, $learn, $miss, $errors)['d'], $n ?? 1.0);
        }
        $miss[$f] = true;
        return ['d' => null, 'n' => null];
    }

    private function derivative($fd, $xd, float $n): array
    {
        if ($fd === null || $xd === null) return ['d' => null, 'n' => null];
        if ($fd === 'any' || $xd === 'any') return ['d' => 'any', 'n' => null];
        $d = $fd;
        foreach ($xd as $k => $v) $d[$k] = ($d[$k] ?? 0) - $v * $n;
        return ['d' => self::norm($d), 'n' => null];
    }

    // ==========================================================================================
    // Обратный вывод: раздать размерность неизвестной части выражения
    // ==========================================================================================

    private function forceNode(array $node, array $dim, array $vals, array &$learn): void
    {
        $dim = self::norm($dim);
        switch ($node['t']) {
            case 'num':
                if ($dim !== []) $this->learnedConst[(string)$node['lit']] = $dim;
                return;
            case 'var':
                $n = (string)$node['name'];
                if (!array_key_exists($n, $vals) || $vals[$n] === null) $learn[$n] = $dim;
                return;
            case 'neg':
                $this->forceNode($node['a'], $dim, $vals, $learn);
                return;
            case 'bin':
                $this->forceBin($node, $dim, $vals, $learn);
                return;
            case 'call':
                $this->forceCall($node, $dim, $vals, $learn);
                return;
        }
    }

    private function forceBin(array $node, array $dim, array $vals, array &$learn): void
    {
        $op = $node['op'];
        if ($op === '+' || $op === '-') {
            $this->forceNode($node['a'], $dim, $vals, $learn);
            $this->forceNode($node['b'], $dim, $vals, $learn);
            return;
        }
        if ($op === '^') {
            $k = $this->numValue($node['b'], $vals);
            if ($k === null) {
                if ($dim === []) $this->forceNode($node['a'], [], $vals, $learn);
                return;
            }
            if (abs($k) < 1e-9) return;
            $base = [];
            foreach ($dim as $k2 => $v) $base[$k2] = $v / $k;
            $this->forceNode($node['a'], self::norm($base), $vals, $learn);
            return;
        }
        // Умножение/деление: множитель-число безразмерен, размерность делится с единственной неизвестной величиной.
        $fa = $this->forceable($node['a'], $vals);
        $fb = $this->forceable($node['b'], $vals);
        if ($op === '*') {
            if ($fa && !$fb) { $this->forceNode($node['a'], $dim, $vals, $learn); return; }
            if ($fb && !$fa) { $this->forceNode($node['b'], $dim, $vals, $learn); return; }
            if ($fa && $fb) {
                if ($this->isNumLike($node['a'], $vals)) $this->forceNode($node['b'], $dim, $vals, $learn);
                elseif ($this->isNumLike($node['b'], $vals)) $this->forceNode($node['a'], $dim, $vals, $learn);
            }
            return;
        }
        // деление
        if ($fa && !$fb) { $this->forceNode($node['a'], $dim, $vals, $learn); return; }
        if ($fb && !$fa) {
            $inv = [];
            foreach ($dim as $k => $v) $inv[$k] = -$v;
            $this->forceNode($node['b'], self::norm($inv), $vals, $learn);
            return;
        }
        if ($fa && $fb) {
            if ($this->isNumLike($node['a'], $vals)) {
                $inv = [];
                foreach ($dim as $k => $v) $inv[$k] = -$v;
                $this->forceNode($node['b'], self::norm($inv), $vals, $learn);
            } elseif ($this->isNumLike($node['b'], $vals)) {
                $this->forceNode($node['a'], $dim, $vals, $learn);
            }
        }
    }

    private function forceCall(array $node, array $dim, array $vals, array &$learn): void
    {
        $f = (string)$node['f'];
        $args = $node['a'];
        switch ($f) {
            case 'abs':
            case 'round':
            case 'floor':
            case 'ceil':
                if (isset($args[0])) $this->forceNode($args[0], $dim, $vals, $learn);
                return;
            case 'sqrt':
                $sq = [];
                foreach ($dim as $k => $v) $sq[$k] = $v * 2;
                if (isset($args[0])) $this->forceNode($args[0], self::norm($sq), $vals, $learn);
                return;
            case 'cbrt':
                $cb = [];
                foreach ($dim as $k => $v) $cb[$k] = $v * 3;
                if (isset($args[0])) $this->forceNode($args[0], self::norm($cb), $vals, $learn);
                return;
            case 'min':
            case 'max':
            case 'hypot':
                foreach ($args as $a) $this->forceNode($a, $dim, $vals, $learn);
                return;
            case 'tab':
                if (isset($args[2])) { $this->forceNode($args[2], $dim, $vals, $learn); }
                for ($i = 4; $i < count($args); $i += 2) if (isset($args[$i])) $this->forceNode($args[$i], $dim, $vals, $learn);
                return;
            case 'ifz':
                if (isset($args[0])) $this->forceNode($args[0], $dim, $vals, $learn);
                if (isset($args[1])) $this->forceNode($args[1], $dim, $vals, $learn);
                return;
            case 'pow':
                if (isset($args[0])) $this->forceNode($args[0], $dim, $vals, $learn);
                return;
            case 'deriv':
            case 'd':
            case 'partial':
            case 'dd':
                // Размерность производной уже задана; выразить её через аргумент нельзя без значения.
                return;
        }
    }

    /** Числовое значение узла, если он вычисляется без величин (числа, pi, степени чисел). */
    private function numValue(array $node, array $vals): ?float
    {
        switch ($node['t']) {
            case 'num': return (float)$node['v'];
            case 'neg': $v = $this->numValue($node['a'], $vals); return $v === null ? null : -$v;
            case 'bin':
                $a = $this->numValue($node['a'], $vals); $b = $this->numValue($node['b'], $vals);
                if ($a === null || $b === null) return null;
                return match ($node['op']) {
                    '+' => $a + $b, '-' => $a - $b, '*' => $a * $b,
                    '/' => abs($b) < 1e-12 ? null : $a / $b,
                    '^' => $a ** $b,
                };
        }
        return null;
    }

    /** Узел содержит ровно одну неизвестную величину и допускает однозначную раздачу размерности. */
    private function forceable(array $node, array $vals): bool
    {
        return count($this->freeVars($node, $vals)) === 1;
    }

    private function freeVars(array $node, array $vals): array
    {
        $out = [];
        $walk = function (array $n) use (&$walk, &$out, $vals): void {
            switch ($n['t']) {
                case 'var':
                    $name = (string)$n['name'];
                    if (!array_key_exists($name, $vals) || $vals[$name] === null) $out[$name] = true;
                    return;
                case 'neg':
                    $walk($n['a']); return;
                case 'bin':
                    $walk($n['a']); $walk($n['b']); return;
                case 'call':
                    foreach ($n['a'] as $a) $walk($a);
                    return;
            }
        };
        $walk($node);
        return $out;
    }

    private function isNumLike(array $node, array $vals): bool
    {
        if ($node['t'] === 'num') return true;
        $learn = []; $miss = []; $errors = [];
        $d = $this->evalNode($node, $vals, $learn, $miss, $errors);
        return $d['d'] === 'any' || $d['d'] === [];
    }
}