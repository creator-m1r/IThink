<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaCodeLang.php';

/**
 * Подстановка синтаксиса (Rita/docs/48-COMPETENCES.md, раздел 5): дерево языка сущностей → текст на языке
 * программирования. Ни одного слова целевого языка в этом коде: строки операторов — rc_code_syntax, операции и
 * встроенные функции — rc_code_op, типы — rc_code_type, устройство языка (отступ или скобки, знак переменной,
 * объявление) — rc_code_lang. Новый язык — новые строки в базе.
 *
 * Мышление здесь — о смысле, а не о буквах: типы выводятся (список, таблица, строка, класс), чтобы выбрать операцию
 * (длина списка и длина строки пишутся по-разному); изменяемые параметры находятся разбором тела (в PHP — по ссылке);
 * место объявления переменной — по первому присваиванию (в JavaScript — let).
 */
final class RitaCodeEmit
{
    public readonly array $L;
    private array $syn = [];
    private array $ops = [];
    private array $types = [];
    private array $reserved = [];
    /** Знание программы: классы (поля, методы), функции (параметры, тип), — свои и подключённых модулей. */
    private array $classes = [];
    private array $fns = [];
    private array $imports = [];
    private array $errors = [];
    // Состояние функции.
    private array $env = [];
    private array $declared = [];
    private array $hoist = [];
    private ?string $cls = null;
    private array $refs = [];
    /** Внешние имена библиотек проекта (gl, document, requestAnimationFrame): пишутся как есть, их значения — тип ext. */
    private array $ext = [];
    /** Общие переменные модуля: функции их не объявляют заново. */
    private array $globals = [];
    private array $gtypes = [];
    /** Тип, которого ждёт место выражения (объявление, возврат, аргумент): пустой литерал строгого языка получает его. */
    private ?string $want = null;
    private ?string $fnRet = null;
    /** Модули ES (браузер): конструкции с окончанием _esm, если есть. */
    private bool $esm = false;
    private const MUTATING = ['push', 'set', 'del', 'pop', 'remove', 'insert', 'clear', 'sort', 'reverse', 'shift'];

    public function __construct(RitaMemory $mem, public readonly string $lang)
    {
        $this->L = $mem->row('SELECT * FROM rc_code_lang WHERE id = ?', [$lang]) ?? throw new InvalidArgumentException("Язык {$lang} мне не знаком");
        foreach ($mem->rows('SELECT construct, template FROM rc_code_syntax WHERE lang = ?', [$lang]) as $r) $this->syn[$r['construct']] = $r['template'];
        foreach ($mem->rows('SELECT * FROM rc_code_op WHERE lang = ?', [$lang]) as $r) $this->ops[$r['owner'] . ':' . $r['name']] = $r;
        foreach ($mem->rows('SELECT type, template FROM rc_code_type WHERE lang = ?', [$lang]) as $r) $this->types[$r['type']] = $r['template'];
        foreach ($mem->rows('SELECT word, kind FROM rc_code_reserved WHERE lang = ?', [$lang]) as $r) $this->reserved[$r['word']] = $r['kind'];
    }

    /** Известить о программе, чьи функции и классы видны этому модулю (подключённые модули). */
    public function know(array $prog): void
    {
        foreach ($prog['classes'] as $c) {
            $f = []; $m = [];
            foreach ($c['fields'] as $x) $f[$x['name']] = $x['type'];
            foreach ($c['methods'] as $x) $m[$x['name']] = $x;
            $this->classes[$c['name']] = ['fields' => $f, 'methods' => $m, 'tparams' => $c['tparams'] ?? []];
        }
        foreach ($prog['fns'] as $fn) $this->fns[$fn['name']] = $fn;
        foreach ($prog['fns'] as $fn) $this->refs[$fn['name']] = $this->mutatedParams($fn);
    }

    public function syntax(string $c): string
    {
        if ($this->esm && isset($this->syn["{$c}_esm"])) return $this->syn["{$c}_esm"];
        return $this->syn[$c] ?? throw new RuntimeException("Нет синтаксиса «{$c}» для {$this->lang}");
    }
    public function has(string $c): bool { return isset($this->syn[$c]) || ($this->esm && isset($this->syn["{$c}_esm"])); }

    /** Внешние имена (из API библиотек проекта rc_code_lib_api и объявленные модулем). */
    public function externals(array $names): void { foreach ($names as $n) $this->ext[$n] = true; }
    public function errors(): array { return $this->errors; }
    public function imports(): array { return array_keys($this->imports); }

    // ── имена ─────────────────────────────────────────────────────────────────────────────────────────────

    public function fnName(string $n): string { return $this->safe(self::cased($n, $this->L['case_fn'])); }
    public function varName(string $n): string { return $this->L['var_sigil'] . $this->safe(self::cased($n, $this->L['case_var'])); }
    public function fieldName(string $n): string { return $this->safe(self::cased($n, $this->L['case_var']), true); }
    /** Запретное имя получает «_»; встроенное имя языка (id, list в Python) — только у функции и переменной, полю можно. */
    private function safe(string $n, bool $field = false): string
    {
        $k = $this->reserved[$n] ?? null;
        return $k === null || ($field && $k === 'builtin') ? $n : $n . '_';
    }

    public static function cased(string $n, string $case): string
    {
        if ($case !== 'camel') return $n;
        // Имя с заглавной («M», «L») не сливается со строчным («m», «l»): иначе две переменные — одна (E-225m).
        $c = lcfirst(str_replace(' ', '', ucwords(str_replace('_', ' ', $n))));
        return preg_match('/^[A-Z]/', $n) ? $c . '_' : $c;
    }

    // ── модуль ────────────────────────────────────────────────────────────────────────────────────────────

    /**
     * Модуль: программа → строки текста. $opt: docs (имя → объяснение), uses (подключаемые модули: [module, symbols]),
     * exports (bool), main (вызов main при запуске), test (модуль тестов: uses — из папки src).
     */
    public function module(array $prog, array $opt = []): string
    {
        $this->know($prog);
        $this->imports = [];
        $this->esm = !empty($opt['esm']);
        $this->externals($opt['externals'] ?? []);
        // Общие переменные модуля — имена, которым присваивают на верхнем уровне.
        foreach ($prog['stmts'] as $st) if ($st['k'] === 'assign' && $st['t']['k'] === 'name') {
            $this->globals[$st['t']['v']] = true;
            $this->gtypes[$st['t']['v']] ??= $this->typeOf($st['e']);
        }
        $body = [];
        foreach ($prog['classes'] as $c) { array_push($body, ...$this->klass($c, $opt['docs'] ?? [])); $body[] = [0, '']; }
        if ($this->has('proto') && count($prog['fns']) > 1) {
            // Языки, где функция видна только после объявления (C, C++): объявления всех функций модуля заранее.
            foreach ($prog['fns'] as $fn) {
                $h = $this->fn($fn, 'fn');
                $body[] = [0, strtr($this->syntax('proto'), ['{head}' => rtrim(rtrim($h[0][1]), ' {')])];
            }
            $body[] = [0, ''];
            $this->errors = array_values(array_unique($this->errors));
        }
        foreach ($prog['fns'] as $fn) { array_push($body, ...$this->fn($fn, 'fn', $opt['docs'][$fn['name']] ?? null)); $body[] = [0, '']; }
        $this->errors = array_values(array_unique($this->errors));
        if ($prog['stmts'] !== []) {
            // Верхний уровень модуля: общие переменные и запуск — после функций (функции вызываются позже).
            $this->env = []; $this->declared = []; $this->hoist = [];
            $g = $this->globals; $this->globals = [];
            $top = $this->planDeclarations($prog['stmts'], []);
            $this->globals = $g;
            // Общая переменная, которой присваивают в функциях, — let, а не const.
            $written = [];
            $walk = function (array $stmts) use (&$walk, &$written) {
                foreach ($stmts as $st) {
                    if ($st['k'] === 'assign' && $st['t']['k'] === 'name') $written[$st['t']['v']] = true;
                    foreach (self::children($st) as $b) $walk($b);
                }
            };
            foreach ($prog['fns'] as $f) $walk($f['body']);
            foreach ($top as &$st) if (($st['decl'] ?? '') === 'declare_const' && isset($written[$st['t']['v']])) $st['decl'] = 'declare';
            unset($st);
            array_push($body, ...$this->block($top));
            $body[] = [0, ''];
        }
        $tests = [];
        foreach ($prog['tests'] as $i => $t) {
            $name = 'test_' . ($i + 1);
            $tests[] = ['title' => $t['title'] ?? $t['name'], 'fn' => $name];
            array_push($body, ...$this->testCase($t, $name));
            $body[] = [0, ''];
        }
        $head = [];
        foreach (explode("\n", $this->syntax(!empty($opt['test']) ? 'test_head' : 'file_head')) as $l) $head[] = [0, $l];
        foreach ($this->imports() as $imp) foreach (explode("\n", $imp) as $l) $head[] = [0, $l];
        foreach ($opt['uses'] ?? [] as [$module, $symbols]) {
            $names = array_map(fn($s) => ctype_upper($s[0]) ? $s : $this->fnName($s), $symbols);
            $tpl = $this->syntax(!empty($opt['test']) ? 'use_test' : 'use');
            $head[] = [0, strtr($tpl, ['{module}' => $module, '{names}' => implode(', ', $names)])];
        }
        $lines = $head;
        if ($head !== []) $lines[] = [0, ''];
        array_push($lines, ...$body);
        if (!empty($opt['test']) && $tests !== []) {
            $items = array_map(fn($t) => strtr($this->syntax('test_item'), ['{title}' => $this->strLit($t['title']), '{fn}' => $t['fn']]), $tests);
            foreach (explode("\n", strtr($this->syntax('test_tail'), ['{items}' => implode(', ', $items)])) as $l) $lines[] = [0, $l];
        }
        if (!empty($opt['exports']) && $this->has('exports')) {
            $names = array_merge(array_map(fn($c) => $c['name'], $prog['classes']), array_map(fn($f) => $this->fnName($f['name']), $prog['fns']));
            if ($names !== []) $lines[] = [0, strtr($this->syntax('exports'), ['{names}' => implode(', ', $names)])];
        }
        if (!empty($opt['main'])) {
            foreach (explode("\n", $this->syntax('main_call')) as $l) $lines[] = [0, strtr($l, ['{indent}' => $this->L['indent'], '{main}' => $this->fnName('main')])];
        }
        while ($lines !== [] && end($lines)[1] === '') array_pop($lines);
        // Подключения, которые понадобились в main_call (sys для аргументов), уже в imports — собираем ещё раз.
        $text = implode("\n", array_map(fn($l) => $l[1] === '' ? '' : str_repeat($this->L['indent'], $l[0]) . $l[1], $lines)) . "\n";
        $extra = array_diff($this->imports(), array_map(fn($l) => $l[1], $head));
        if ($extra !== []) {
            $first = strtok($text, "\n");
            $text = (str_starts_with($first, '<?php') || str_starts_with($first, "'use strict'") || str_starts_with($first, 'from __future__'))
                ? substr($text, 0, strlen($first) + 1) . implode("\n", $extra) . "\n" . substr($text, strlen($first) + 1)
                : implode("\n", $extra) . "\n" . $text;
        }
        return $text;
    }

    private function klass(array $c, array $docs): array
    {
        $this->cls = $c['name'];
        $out = [];
        if (isset($docs[$c['name']]) && $this->L['block'] === 'brace') $out = array_merge($out, $this->docLines($docs[$c['name']], 0, true));
        $this->tvars = array_fill_keys($c['tparams'] ?? [], true);
        $ctpl = ($c['tparams'] ?? []) !== [] && $this->has('class_generic') ? 'class_generic' : 'class';
        $tps = implode(', ', array_map(fn($t) => strtr($this->has('tparam') ? $this->syntax('tparam') : '{t}', ['{t}' => $t]), $c['tparams'] ?? []));
        foreach (explode("\n", strtr($this->syntax($ctpl), ['{name}' => $c['name'], '{tparams}' => $tps])) as $l) $out[] = [0, $l];
        if (!empty($docs[$c['name']]) && $this->L['block'] === 'indent') $out = array_merge($out, $this->docLines($docs[$c['name']], 1, false));
        // Поля: постоянное значение — в объявлении (если язык объявляет поля), остальное — в конструкторе.
        $init = [];
        foreach ($c['fields'] as $f) {
            $const = $f['default'] === null || $this->isConst($f['default']);
            $type = $this->typeDecl($f['type'], 'field');
            if ($this->has('field') && $const) {
                $this->want = $f['type'];
                $def = $f['default'] === null ? ($this->nullable($f['type']) ? $this->syntax('nil') : null) : $this->expr($f['default']);
                $this->want = null;
                $tpl = $def === null ? $this->syntax('field_bare') : $this->syntax('field');
                $out[] = [1, strtr($tpl, ['{type}' => $type, '{name}' => $this->fieldName($f['name']), '{expr}' => $def ?? '', '{sigil}' => $this->L['var_sigil']])];
            } else {
                if ($this->has('field_bare')) $out[] = [1, strtr($this->syntax('field_bare'), ['{type}' => $type, '{name}' => $this->fieldName($f['name']), '{sigil}' => $this->L['var_sigil']])];
                $init[] = ['k' => 'assign', 't' => ['k' => 'prop', 'o' => ['k' => 'self'], 'm' => $f['name']], 'op' => '=', 'e' => $f['default'] ?? ['k' => 'nil']];
            }
        }
        $methods = $c['methods'];
        // Поле, которое конструктор и так заполняет на верхнем уровне тела, начальным значением не заполняется.
        foreach ($methods as $m) {
            if ($m['name'] !== 'init') continue;
            $set = [];
            foreach ($m['body'] as $st) if ($st['k'] === 'assign' && $st['op'] === '=' && $st['t']['k'] === 'prop' && $st['t']['o']['k'] === 'self') $set[$st['t']['m']] = true;
            $init = array_values(array_filter($init, fn($x) => !isset($set[$x['t']['m']])));
        }
        $hasInit = false;
        foreach ($methods as &$m) if ($m['name'] === 'init') { $m['body'] = array_merge($init, $m['body']); $hasInit = true; }
        unset($m);
        if (!$hasInit && $init !== []) array_unshift($methods, ['k' => 'fn', 'name' => 'init', 'params' => [], 'ret' => null, 'static' => false, 'body' => $init]);
        if ($methods === [] && $out !== [] && $this->L['block'] === 'indent' && count($c['fields']) === 0) $out[] = [1, $this->syntax('pass')];
        foreach ($methods as $m) {
            if ($out !== [] && end($out)[1] !== '' && !str_ends_with(end($out)[1], '{') && !str_ends_with(end($out)[1], ':')) $out[] = [0, ''];
            $kind = $m['name'] === 'init' ? 'ctor' : ($m['static'] ? 'static' : 'method');
            foreach ($this->fn($m, $kind, $docs[$c['name'] . '.' . $m['name']] ?? null) as [$d, $l]) $out[] = [$d + 1, $l];
        }
        if ($this->has('class_end')) $out[] = [0, $this->syntax('class_end')];
        $this->cls = null;
        $this->tvars = [];
        return $out;
    }

    private function isConst(array $e): bool
    {
        return match ($e['k']) { 'num', 'str', 'bool', 'nil' => true, 'list' => array_reduce($e['items'], fn($ok, $x) => $ok && $this->isConst($x), true),
            'map' => array_reduce($e['pairs'], fn($ok, $p) => $ok && $this->isConst($p[1]), true), default => false };
    }

    /** Функция, метод, конструктор: заголовок, объяснение, тело. */
    public function fn(array $fn, string $kind, ?string $doc = null): array
    {
        $this->env = []; $this->declared = []; $this->hoist = [];
        $this->fnRet = $fn['ret'];
        $refs = $kind === 'fn' ? ($this->refs[$fn['name']] ?? []) : [];
        $params = [];
        foreach ($fn['params'] as $p) {
            $this->env[$p['name']] = $p['type'] ?? 'any';
            $this->declared[$p['name']] = true;
            $this->checkType($p['type'] ?? 'any', "параметр {$p['name']} функции {$fn['name']}");
            $params[] = strtr($this->syntax('param'), ['{type}' => $this->typeDecl($p['type'], 'param'), '{name}' => $this->varName($p['name']), '{ref}' => in_array($p['name'], $refs, true) ? $this->syntax('ref') : '']);
        }
        if ($kind === 'method' || $kind === 'ctor') $this->env['self'] = $this->cls;
        $this->inferLocals($fn['body']);
        $fn['body'] = $this->planDeclarations($fn['body'], array_column($fn['params'], 'name'));
        if ($fn['ret'] !== null) $this->checkType($fn['ret'], "результат функции {$fn['name']}");
        $ret = ($fn['ret'] !== null && $kind !== 'ctor') ? $this->typeDecl($fn['ret'], 'ret') : '';
        if ($ret === '' && $kind !== 'ctor' && $this->has('ret_void')) $ret = $this->syntax('ret_void');
        $joined = implode(', ', $params);
        $head = strtr($this->syntax($kind), ['{name}' => $kind === 'fn' || $kind === 'method' || $kind === 'static' ? $this->fnName($fn['name']) : ($kind === 'ctor' ? (string)$this->cls : $fn['name']),
            '{params}' => $joined, '{params_tail}' => $joined === '' ? '' : ', ' . $joined, '{ret}' => $ret === '' ? '' : strtr($this->syntax('ret'), ['{type}' => $ret])]);
        $out = [];
        if ($doc !== null && $this->L['block'] === 'brace') $out = $this->docLines($doc, 0, true);
        foreach (explode("\n", $head) as $l) $out[] = [0, $l];
        $code = [];
        // Параметр, которому тело присваивает (Swift: параметры постоянны), — своя переменная того же имени.
        if ($this->has('param_rebind')) {
            foreach ($fn['params'] as $p) if (self::assigns($fn['body'], $p['name']) || $this->mutates($fn['body'], $p['name'])) $code[] = [0, strtr($this->syntax('param_rebind'), ['{name}' => $this->varName($p['name'])])];
        }
        array_push($code, ...$this->hoistLines());
        array_push($code, ...$this->block($fn['body']));
        if ($code === []) $code[] = [0, $this->syntax('pass')];
        $body = ($doc !== null && $this->L['block'] === 'indent') ? array_merge($this->docLines($doc, 0, false), $code) : $code;
        foreach ($body as [$d, $l]) $out[] = [$d + 1, $l];
        // Хвост тела функции (C++ над rt::V: значение по умолчанию, если тело кончилось без return).
        if ($kind !== 'ctor' && $this->has('fn_tail')) $out[] = [1, $this->syntax('fn_tail')];
        if ($this->has('end')) $out[] = [0, $this->syntax('end')];
        return $out;
    }

    private function testCase(array $t, string $name): array
    {
        $this->env = []; $this->declared = []; $this->hoist = [];
        $this->fnRet = null;
        $this->inferLocals($t['body']);
        $t['body'] = $this->planDeclarations($t['body'], []);
        $out = [];
        foreach (explode("\n", strtr($this->syntax('test_case'), ['{fn}' => $name, '{title}' => $this->strLit($t['name'])])) as $l) $out[] = [0, $l];
        $body = $this->hoistLines();
        array_push($body, ...$this->block($t['body']));
        if ($body === []) $body[] = [0, $this->syntax('pass')];
        foreach ($body as [$d, $l]) $out[] = [$d + 1, $l];
        if ($this->has('test_end')) $out[] = [0, $this->syntax('test_end')];
        return $out;
    }

    /** Объявления в начале функции: одной строкой (let a, b) или по одной с типом (строгие языки). */
    private function hoistLines(): array
    {
        if ($this->hoist === []) return [];
        if (!$this->has('hoist_typed')) return [[0, strtr($this->syntax('hoist'), ['{names}' => implode(', ', array_map(fn($n) => $this->varName($n), array_keys($this->hoist)))])]];
        $out = [];
        foreach (array_keys($this->hoist) as $n) {
            $t = $this->env[$n] ?? 'any';
            $this->checkType($t, "переменная {$n}");
            $out[] = [0, strtr($this->syntax('hoist_typed'), ['{name}' => $this->varName($n), '{type}' => $this->typeDecl(rtrim($t, '?') . (isset($this->classes[self::base($t)]) && $this->has('hoist_class_suffix') ? '' : ''), 'local') ?: $this->typeDecl($t, 'local'),
                '{zero}' => $this->zero($t)])];
        }
        return $out;
    }

    /** Нулевое значение типа (объявление без значения в строгом языке). */
    private function zero(string $t): string
    {
        $b = self::base($t);
        if (isset($this->classes[$b])) return $this->syntax('nil');
        return match ($b) { 'int' => '0', 'float' => '0.0', 'bool' => $this->syntax('false'), 'str' => $this->strLit(''),
            'list' => $this->literal(['k' => 'list', 'items' => []], $t), 'map' => $this->literal(['k' => 'map', 'pairs' => []], $t), default => $this->syntax('nil') };
    }

    /** Тип, которого язык не умеет (any в C++ и Swift), — ошибка записи: навык знает, что эту сущность здесь не напишет. */
    private function checkType(string $t, string $where): void
    {
        // Язык без обобщений и классов (C): только перечисленные типы, внутри списка — только простые.
        if ($this->has('only_types')) {
            $only = preg_split('/\s+/', $this->syntax('only_types')); $inner = preg_split('/\s+/', $this->has('only_inner') ? $this->syntax('only_inner') : '');
            $b = self::base($t);
            if ($b !== 'any' && !in_array($b, $only, true)) { $this->errors[] = "{$where}: тип «{$t}» в {$this->lang} не записать — в языке нет классов и таблиц"; return; }
            if ($b === 'list' && !in_array(self::base(self::arg($t, 0)), $inner, true)) { $this->errors[] = "{$where}: тип «{$t}» в {$this->lang} не записать — список только из простых значений"; return; }
        }
        if ($this->has('any_unsupported') && preg_match('/\bany\b/', $t) && !preg_match('/\b(' . implode('|', array_merge(['__none__'], array_keys($this->tvars))) . ')\b/', $t)) $this->errors[] = "{$where}: тип «{$t}» в {$this->lang} не записать — нужен определённый тип";
    }

    private array $nilable = [];
    /** Параметры типа текущего обобщённого класса (T). */
    private array $tvars = [];

    /** Тип поля или результата метода обобщённого класса с подстановкой: Stack<int>.pop → T → int. */
    private function subst(string $t, string $owner): string
    {
        $b = self::base($owner);
        $tp = $this->classes[$b]['tparams'] ?? [];
        if ($tp === []) return $t;
        $map = [];
        foreach ($tp as $i => $name) $map[$name] = self::arg($owner, $i);
        return (string)preg_replace_callback('/\b(' . implode('|', array_map('preg_quote', $tp)) . ')\b/', fn($m) => $map[$m[1]], $t);
    }
    private function nilable(string $n): bool { return isset($this->nilable[$n]); }

    private function mutates(array $body, string $name): bool
    {
        foreach ($body as $st) {
            if ($st['k'] === 'expr' && $st['e']['k'] === 'mcall' && in_array($st['e']['m'], self::MUTATING, true) && ($st['e']['o']['k'] ?? '') === 'name' && $st['e']['o']['v'] === $name) return true;
            if ($st['k'] === 'assign' && $st['t']['k'] === 'index' && ($st['t']['o']['k'] ?? '') === 'name' && $st['t']['o']['v'] === $name) return true;
            foreach (self::children($st) as $b) if ($this->mutates($b, $name)) return true;
        }
        return false;
    }

    /**
     * Вывод типов локальных переменных до записи (строгим языкам тип нужен при объявлении): первое присваивание даёт
     * тип; пустой список или таблица уточняются тем, что в них кладут (push, запись по ключу), что из функции
     * возвращают и куда передают. Два прохода — пока уточняется.
     */
    private function inferLocals(array $body): void
    {
        for ($pass = 0; $pass < 3; $pass++) {
            $walk = function (array $stmts) use (&$walk): void {
                foreach ($stmts as $st) {
                    if ($st['k'] === 'assign' && $st['t']['k'] === 'name') {
                        $n = $st['t']['v'];
                        $t = $this->typeOf($st['e']);
                        $cur = $this->env[$n] ?? null;
                        if ($cur === null || $cur === 'void' || ($cur !== $t && str_contains($cur, 'any') && !str_contains($t, 'any'))) $this->env[$n] = $cur === null || $cur === 'void' || $t !== 'any' ? ($t === 'void' && $cur !== null ? $cur : $t) : $cur;
                    }
                    if ($st['k'] === 'assign' && $st['t']['k'] === 'index' && $st['t']['o']['k'] === 'name') $this->refine($st['t']['o']['v'], $this->typeOf($st['t']['i']), $this->typeOf($st['e']));
                    if ($st['k'] === 'expr' && $st['e']['k'] === 'mcall' && $st['e']['o']['k'] === 'name' && in_array($st['e']['m'], ['push', 'insert'], true)) {
                        $this->refine($st['e']['o']['v'], 'int', $this->typeOf(end($st['e']['args'])));
                    }
                    if ($st['k'] === 'return' && $st['e'] !== null && $st['e']['k'] === 'name' && $this->fnRet !== null) $this->refineTo($st['e']['v'], $this->fnRet);
                    if ($st['k'] === 'for') { $it = $this->typeOf($st['iter']); $this->env[$st['var']] = self::base($it) === 'list' ? self::arg($it, 0) : (self::base($it) === 'map' ? self::arg($it, 0) : (self::base($it) === 'str' ? 'str' : 'any')); }
                    if ($st['k'] === 'range') $this->env[$st['var']] = 'int';
                    foreach (self::children($st) as $b) $walk($b);
                }
            };
            $walk($body);
        }
    }

    private function refine(string $n, string $key, string $val): void
    {
        $cur = $this->env[$n] ?? null;
        if ($cur === null || $val === 'any' || $val === 'void' || str_contains($val, 'any')) return;
        $b = self::base($cur);
        if ($b === 'list' && str_contains(self::arg($cur, 0), 'any')) $this->env[$n] = "list<{$val}>";
        if ($b === 'map' && str_contains(self::arg($cur, 1), 'any')) $this->env[$n] = 'map<' . ($key === 'any' ? 'str' : $key) . ",{$val}>";
    }

    private function refineTo(string $n, string $t): void
    {
        $cur = $this->env[$n] ?? null;
        if ($cur !== null && str_contains($cur, 'any') && !str_contains($t, 'any')) $this->env[$n] = $t;
    }

    private function docLines(string $doc, int $depth, bool $before): array
    {
        $lines = [];
        foreach (explode("\n", strtr($this->syntax('doc'), ['{text}' => $doc])) as $l) $lines[] = [$depth, $l];
        return $lines;
    }

    // ── объявления и изменяемые параметры ─────────────────────────────────────────────────────────────────

    /**
     * Где объявить переменную (языки с объявлением — let/const). Переменная объявляется в самом глубоком блоке, где
     * встречаются все её упоминания, если первое упоминание — присваивание на верхнем уровне этого блока; иначе — в
     * начале функции (переменная нужна после блока). Присвоена один раз — const. Отмечает присваивания в дереве.
     */
    private function planDeclarations(array $body, array $params): array
    {
        if ($this->L['declare'] === '') return $body;
        $occ = []; $order = 0;
        $exprNames = function (?array $e, array &$acc) use (&$exprNames): void {
            if ($e === null) return;
            if ($e['k'] === 'name') { $acc[] = $e['v']; return; }
            foreach (['a', 'b', 'o', 'i', 'e'] as $k) if (isset($e[$k]) && is_array($e[$k])) $exprNames($e[$k], $acc);
            foreach (['args', 'items'] as $k) foreach ($e[$k] ?? [] as $x) $exprNames($x, $acc);
            foreach ($e['pairs'] ?? [] as $p) { $exprNames($p[0], $acc); $exprNames($p[1], $acc); }
        };
        $walk = function (array $stmts, array $path, array $shadow) use (&$walk, &$occ, &$order, $exprNames, $params): void {
            foreach ($stmts as $k => $s) {
                $names = [];
                $write = null;
                switch ($s['k']) {
                    case 'assign':
                        if ($s['t']['k'] === 'name') $write = $s['t']['v']; else $exprNames($s['t'], $names);
                        if ($s['op'] !== '=' && $write !== null) $names[] = $write;
                        $exprNames($s['e'], $names);
                        break;
                    case 'if': foreach ($s['arms'] as $a) $exprNames($a[0], $names); break;
                    case 'while': $exprNames($s['cond'], $names); break;
                    case 'for': $exprNames($s['iter'], $names); break;
                    case 'range': $exprNames($s['from'], $names); $exprNames($s['to'], $names); break;
                    default: $exprNames($s['e'] ?? null, $names);
                }
                $addr = array_merge($path, [$k]);
                foreach ($names as $n) if (!in_array($n, $params, true) && !isset($shadow[$n]) && !isset($this->globals[$n]) && !isset($this->ext[$n])) $occ[$n][] = ['path' => $path, 'addr' => $addr, 'order' => $order++, 'decl' => false, 'write' => false];
                if ($write !== null && !in_array($write, $params, true) && !isset($shadow[$write]) && !isset($this->globals[$write])) {
                    $occ[$write][] = ['path' => $path, 'addr' => $addr, 'order' => $order++, 'decl' => $s['op'] === '=', 'write' => true];
                }
                if ($s['k'] === 'if') {
                    foreach ($s['arms'] as $ai => $a) $walk($a[1], array_merge($addr, ["a{$ai}"]), $shadow);
                    if ($s['else'] !== null) $walk($s['else'], array_merge($addr, ['e']), $shadow);
                } elseif ($s['k'] === 'while') {
                    $walk($s['body'], array_merge($addr, ['b']), $shadow);
                } elseif ($s['k'] === 'for' || $s['k'] === 'range') {
                    $walk($s['body'], array_merge($addr, ['b']), $shadow + [$s['var'] => true]);
                }
            }
        };
        $walk($body, [], []);
        $marks = [];
        foreach ($occ as $n => $list) {
            usort($list, fn($a, $b) => $a['order'] <=> $b['order']);
            $common = $list[0]['path'];
            foreach ($list as $o) {
                $c = 0;
                while ($c < count($common) && $c < count($o['path']) && $common[$c] === $o['path'][$c]) $c++;
                $common = array_slice($common, 0, $c);
            }
            $first = $list[0];
            if (!$first['write']) continue;   // читается раньше записи — не наше дело (параметр, имя функции)
            if ($first['decl'] && $first['path'] === $common) {
                $writes = count(array_filter($list, fn($o) => $o['write']));
                $marks[implode('/', $first['addr'])] = ($writes === 1 && $this->has('declare_const')) ? 'declare_const' : 'declare';
            } else {
                $this->hoist[$n] = true;
                $this->declared[$n] = true;
            }
        }
        $apply = function (array $stmts, array $path) use (&$apply, $marks): array {
            foreach ($stmts as $k => &$s) {
                $addr = array_merge($path, [$k]);
                if ($s['k'] === 'assign' && isset($marks[implode('/', $addr)])) $s['decl'] = $marks[implode('/', $addr)];
                if ($s['k'] === 'if') {
                    foreach ($s['arms'] as $ai => &$a) $a[1] = $apply($a[1], array_merge($addr, ["a{$ai}"]));
                    unset($a);
                    if ($s['else'] !== null) $s['else'] = $apply($s['else'], array_merge($addr, ['e']));
                } elseif (in_array($s['k'], ['while', 'for', 'range'], true)) {
                    $s['body'] = $apply($s['body'], array_merge($addr, ['b']));
                }
            }
            unset($s);
            return $stmts;
        };
        return $apply($body, []);
    }

    private static function children(array $s): array
    {
        return match ($s['k']) {
            'if' => array_merge(array_map(fn($a) => $a[1], $s['arms']), $s['else'] !== null ? [$s['else']] : []),
            'while', 'for', 'range' => [$s['body']],
            default => [],
        };
    }

    /** Параметры, которые тело меняет (запись в список, таблицу): в языке с передачей по значению — по ссылке. */
    private function mutatedParams(array $fn): array
    {
        if (($this->syn['ref'] ?? '') === '') return [];
        $names = array_column($fn['params'], 'name');
        $hit = [];
        $root = function (array $e) use (&$root): ?string {
            return match ($e['k']) { 'name' => $e['v'], 'index', 'prop' => $root($e['o']), 'mcall' => $e['m'] === 'get' ? $root($e['o']) : null, default => null };
        };
        $walk = function (array $stmts) use (&$walk, &$hit, $root, $names) {
            foreach ($stmts as $s) {
                $e = $s['k'] === 'expr' ? $s['e'] : null;
                if ($e !== null && $e['k'] === 'mcall' && in_array($e['m'], self::MUTATING, true)) { $r = $root($e['o']); if ($r !== null) $hit[$r] = true; }
                if ($s['k'] === 'assign' && $s['t']['k'] !== 'name') { $r = $root($s['t']); if ($r !== null) $hit[$r] = true; }
                if ($s['k'] === 'assign' && $s['e']['k'] === 'mcall' && in_array($s['e']['m'], ['pop', 'remove', 'shift'], true)) { $r = $root($s['e']['o']); if ($r !== null) $hit[$r] = true; }
                foreach (self::children($s) as $b) $walk($b);
            }
        };
        $walk($fn['body']);
        return array_values(array_filter($names, fn($n) => isset($hit[$n]) && $this->isValueType($fn['params'][array_search($n, $names, true)]['type'] ?? 'any')));
    }

    private function isValueType(string $t): bool { $b = self::base($t); return $b === 'list' || $b === 'map' || $b === 'any'; }

    // ── операторы ─────────────────────────────────────────────────────────────────────────────────────────

    private function block(array $stmts): array
    {
        $out = [];
        foreach ($stmts as $s) array_push($out, ...$this->stmt($s));
        return $out;
    }

    private function line(string $construct, array $vars): array
    {
        $out = [];
        foreach (explode("\n", strtr($this->syntax($construct), $vars)) as $l) $out[] = [0, $l];
        return $out;
    }

    private function nested(array $body): array
    {
        $b = $this->block($body);
        if ($b === []) $b = [[0, $this->syntax('pass')]];
        return array_map(fn($x) => [$x[0] + 1, $x[1]], $b);
    }

    private function stmt(array $s): array
    {
        switch ($s['k']) {
            case 'if':
                $out = [];
                foreach ($s['arms'] as $i => [$c, $b]) {
                    array_push($out, ...$this->line($i === 0 ? 'if' : 'elif', ['{cond}' => $this->cond($c)]));
                    array_push($out, ...$this->nested($b));
                }
                if ($s['else'] !== null) { array_push($out, ...$this->line('else', [])); array_push($out, ...$this->nested($s['else'])); }
                if ($this->has('end')) $out[] = [0, $this->syntax('end')];
                return $out;
            case 'while':
                return array_merge($this->line('while', ['{cond}' => $this->cond($s['cond'])]), $this->nested($s['body']), $this->has('end') ? [[0, $this->syntax('end')]] : []);
            case 'for':
                $it = $s['iter'];
                $t = $this->typeOf($it);
                if (self::base($t) === 'map') { $it = ['k' => 'prop', 'o' => $it, 'm' => 'keys']; $t = 'list<' . self::arg($t, 0) . '>'; }
                elseif (self::base($t) === 'str' && isset($this->ops['str:chars'])) { $it = ['k' => 'prop', 'o' => $it, 'm' => 'chars']; $t = 'list<str>'; }
                $this->env[$s['var']] = self::base($t) === 'list' ? self::arg($t, 0) : 'any';
                $this->declared[$s['var']] = true;
                $loopVar = self::assigns($s['body'], $s['var']) ? 'for_each_mut' : 'for_each';
                if (!$this->has($loopVar)) $loopVar = 'for_each';
                return array_merge($this->line($loopVar, ['{var}' => $this->varName($s['var']), '{iter}' => $this->expr($it), '{indent}' => $this->L['indent'],
                    '{etype}' => $this->typeDecl($this->env[$s['var']] ?? 'any', 'local')]), $this->nested($s['body']), $this->has('end') ? [[0, $this->syntax('end')]] : []);
            case 'range':
                $this->env[$s['var']] = 'int';
                $this->declared[$s['var']] = true;
                return array_merge($this->line('for_range', ['{var}' => $this->varName($s['var']), '{from}' => $this->expr($s['from']), '{to}' => $this->expr($s['to'])]),
                    $this->nested($s['body']), $this->has('end') ? [[0, $this->syntax('end')]] : []);
            case 'return':
                if ($s['e'] === null) return $this->line('return_void', []);
                $this->want = $this->fnRet;
                $r = $this->expr($s['e']);
                $this->want = null;
                return $this->line('return', ['{expr}' => $r]);
            case 'break': return $this->line('break', []);
            case 'continue': return $this->line('continue', []);
            case 'throw': return $this->line('throw', ['{expr}' => $this->expr($s['e'])]);
            case 'assign': return $this->assign($s);
            case 'expr':
                $e = $s['e'];
                if ($e['k'] === 'call' && in_array($e['f'], ['assert_eq', 'assert_true', 'print'], true) || $e['k'] === 'mcall') {
                    $r = $this->callExpr($e, true);
                    return $this->line('expr', ['{expr}' => $r[0]]);
                }
                return $this->line('expr', ['{expr}' => $this->expr($e)]);
        }
        throw new RuntimeException('Неизвестный оператор ' . $s['k']);
    }

    private static function assigns(array $body, string $name): bool
    {
        foreach ($body as $s) {
            if ($s['k'] === 'assign' && $s['t']['k'] === 'name' && $s['t']['v'] === $name) return true;
            foreach (self::children($s) as $b) if (self::assigns($b, $name)) return true;
        }
        return false;
    }

    private function assign(array $s): array
    {
        $t = $s['t'];
        $valueType = $this->typeOf($s['e']);
        if ($t['k'] === 'name') {
            $n = $t['v'];
            if ($s['e']['k'] === 'mcall' && $s['e']['m'] === 'get' && self::base($this->typeOf($s['e']['o'])) === 'map') $this->nilable[$n] = true;
            elseif ($s['op'] === '=') unset($this->nilable[$n]);
            $construct = 'assign';
            if (isset($s['decl'])) { $construct = $s['decl']; $this->declared[$n] = true; }
            elseif ($this->L['declare'] !== '' && !isset($this->declared[$n]) && !isset($this->globals[$n])) { $construct = 'declare'; $this->declared[$n] = true; }
            // Строгий язык: значение «может не быть» (чтение таблицы get) нельзя складывать — сущность здесь не записать.
            if ($s['op'] !== '=' && $this->has('unwrap') && $this->nilable($n)) $this->errors[] = "{$n} может быть nil (чтение таблицы get), а с ним считают — в {$this->lang} нужна проверка";
            $known = $this->env[$n] ?? null;
            if ($known === null || $known === 'any' || $known === 'void') $this->env[$n] = $valueType;
            $op = $s['op'];
            if ($op === '+=' && self::base($this->env[$n]) === 'str' && $this->has('concat_assign')) {
                return $this->line('concat_assign', ['{target}' => $this->varName($n), '{expr}' => $this->expr($s['e'])]);
            }
            $this->want = $this->env[$n] ?? null;
            $rhs = $this->expr($s['e']);
            $this->want = null;
            return $this->line($construct, ['{target}' => $this->varName($n), '{op}' => $op, '{expr}' => $rhs, '{type}' => $this->typeDecl($this->env[$n] ?? 'any', 'local')]);
        }
        if ($t['k'] === 'index') {
            $owner = self::base($this->typeOf($t['o'])) === 'map' ? 'map' : 'list';
            if ($s['op'] === '=' && isset($this->ops["{$owner}:set"])) {
                $this->want = $this->typeOf($t);   // значение — с типом элемента (пустой список в таблицу списков)
                $val = $this->expr($s['e']);
                $this->want = null;
                return $this->line('expr', ['{expr}' => $this->opRow($this->ops["{$owner}:set"], [$this->lvalue($t['o']), $t['i'], $val])[0]]);
            }
            if ($owner === 'map' && $this->has('map_aug')) {
                $ot = $this->typeOf($t['o']);
                return $this->line('expr', ['{expr}' => strtr($this->syntax('map_aug'), ['{0}' => $this->lvalue($t['o']), '{1}' => $this->expr($t['i']),
                    '{zero}' => $this->zero(self::arg($ot, 1)), '{op}' => $s['op'], '{2}' => $this->expr($s['e'])])]);
            }
            return $this->line('assign', ['{target}' => $this->indexLvalue($this->lvalue($t['o']), $this->expr($t['i'])), '{op}' => $s['op'], '{expr}' => $this->expr($s['e'])]);
        }
        // Поле объекта: значение — с типом поля (пустой литерал строгого языка).
        $target = $this->expr($t, true);
        $this->want = $this->typeOf($t);
        $rhs = $this->expr($s['e']);
        $this->want = null;
        if ($s['op'] === '=') return $this->line('assign', ['{target}' => $target, '{op}' => '=', '{expr}' => $rhs]);
        if ($s['op'] === '+=' && self::base($this->typeOf($t)) === 'str' && $this->has('concat_assign')) return $this->line('concat_assign', ['{target}' => $target, '{expr}' => $this->expr($s['e'])]);
        return $this->line('assign', ['{target}' => $target, '{op}' => $s['op'], '{expr}' => $this->expr($s['e'])]);
    }

    /** Условие: для языков, где скобки — часть синтаксиса оператора, лишние внешние скобки не нужны. */
    private function cond(array $e): string { return $this->expr($e); }

    // ── выражения ─────────────────────────────────────────────────────────────────────────────────────────

    public function expr(array $e, bool $lvalue = false): string { return $this->render($e, $lvalue)[0]; }

    /**
     * Литерал списка или таблицы. Строгий язык: тип — от места (want) или свой выведенный; пустой — только от места.
     */
    private function literal(array $e, ?string $want): string
    {
        $own = $this->typeOf($e);
        $t = ($want !== null && self::base($want) === $e['k'] && !str_contains($want, 'any')) ? rtrim($want, '?') : $own;
        $save = $this->want;
        if ($e['k'] === 'list') {
            $this->want = self::arg($t, 0);
            $items = array_map(fn($x) => $this->expr($x), $e['items']);
            $this->want = $save;
            if ($items === [] && $this->has('list_empty_typed')) { $this->checkType($t, 'пустой список'); return strtr($this->syntax('list_empty_typed'), ['{type}' => $this->typeDecl($t, 'local')]); }
            if ($this->has('list_typed')) { $this->checkType($t, 'список'); return strtr($this->syntax('list_typed'), ['{type}' => $this->typeDecl($t, 'local'), '{items}' => implode(', ', $items),
                '{count}' => (string)count($items), '{itemsc}' => implode('', array_map(fn($x) => ", {$x}", $items))]); }
            return strtr($this->syntax('list'), ['{items}' => implode(', ', $items)]);
        }
        $this->want = self::arg($t, 1);
        $pairs = array_map(fn($p) => strtr($this->syntax('pair'), ['{k}' => $this->expr($p[0]), '{v}' => $this->expr($p[1])]), $e['pairs']);
        $this->want = $save;
        if ($pairs === [] && $this->has('map_empty_typed')) { $this->checkType($t, 'пустая таблица'); return strtr($this->syntax('map_empty_typed'), ['{type}' => $this->typeDecl($t, 'local')]); }
        if ($this->has('map_typed')) { $this->checkType($t, 'таблица'); return strtr($this->syntax('map_typed'), ['{type}' => $this->typeDecl($t, 'local'), '{pairs}' => implode(', ', $pairs)]); }
        return $pairs === [] ? $this->syntax('map_empty') : strtr($this->syntax('map'), ['{pairs}' => implode(', ', $pairs)]);
    }

    /** Получатель изменяющей операции: элемент таблицы — запись по ключу, а не чтение с пустым значением. */
    private function lvalue(array $e): string
    {
        if ($e['k'] === 'mcall' && $e['m'] === 'get' && count($e['args']) === 1) {
            return $this->indexLvalue($this->lvalue($e['o']), $this->expr($e['args'][0]));
        }
        return $this->render($e, true)[0];
    }

    /** Ячейка по индексу для записи: x[k]; язык, где индекс — вызов (C++ над rt::V: rt::lidx), задаёт index_lvalue (D-656m). */
    private function indexLvalue(string $recv, string $key): string
    {
        return $this->has('index_lvalue') ? strtr($this->syntax('index_lvalue'), ['{0}' => $recv, '{1}' => $key]) : $recv . '[' . $key . ']';
    }

    /** → [текст, сила связи] */
    private function render(array $e, bool $lvalue = false): array
    {
        switch ($e['k']) {
            case 'num': return [$e['v'], str_starts_with($e['v'], '-') ? 60 : 100];
            case 'str': return [$this->strLit($e['v']), 100];
            case 'bool': return [$this->syntax($e['v'] ? 'true' : 'false'), 100];
            case 'nil': return [$this->syntax('nil'), 100];
            case 'self': return [$this->L['self_name'], 100];
            case 'name':
                if (isset($this->classes[$e['v']])) return [$e['v'], 100];
                if (isset($this->ext[$e['v']]) && !isset($this->env[$e['v']])) return [$e['v'], 100];
                if (!isset($this->env[$e['v']]) && !isset($this->declared[$e['v']]) && isset($this->fns[$e['v']])) return [$this->fnName($e['v']), 100];
                return [$this->varName($e['v']), 100];
            case 'list':
            case 'map':
                return [$this->literal($e, $this->want), 100];
            case 'new':
                $cb = self::base($e['cls']);
                $args = $this->args($e['args'], $this->classes[$cb]['methods']['init']['params'] ?? null);
                $tpl = isset($this->classes[$cb]) && $this->has('new_class') ? 'new_class' : 'new';
                return [strtr($this->syntax($tpl), ['{name}' => $this->className($e['cls']), '{args}' => implode(', ', $args)]), 100];
            case 'un':
                if ($e['op'] === '!' && $e['a']['k'] === 'mcall' && $e['a']['m'] === 'has') {
                    $b = self::base($this->typeOf($e['a']['o']));
                    if (isset($this->ops["{$b}:not_has"])) return $this->opRow($this->ops["{$b}:not_has"], array_merge([$e['a']['o']], $e['a']['args']));
                }
                return $this->opTpl($e['op'] === '!' ? 'not' : 'neg', [$e['a']]);
            case 'bin':
                return $this->binary($e);
            case 'index':
                $t = $this->typeOf($e['o']);
                $owner = match (self::base($t)) { 'map' => 'map', 'str' => 'str', default => 'list' };
                if (!$lvalue && isset($this->ops["{$owner}:at"])) return $this->opRow($this->ops["{$owner}:at"], [$e['o'], $e['i']]);
                // Изменить значение, лежащее в таблице (список в таблице), — в Swift значение таблицы разворачивается.
                if ($lvalue && $owner === 'map' && $this->has('map_lvalue')) return [strtr($this->syntax('map_lvalue'), ['{0}' => $this->recv($e['o'], true), '{1}' => $this->expr($e['i'])]), 100];
                return [$lvalue ? $this->indexLvalue($this->recv($e['o'], true), $this->expr($e['i'])) : $this->recv($e['o'], false) . '[' . $this->expr($e['i']) . ']', 100];
            case 'prop':
                return $this->prop($e, $lvalue);
            case 'call':
            case 'mcall':
                return $this->callExpr($e, false);
        }
        throw new RuntimeException('Неизвестное выражение ' . $e['k']);
    }

    /** Получатель поля или метода объекта: C++ — указатель (->), Swift — необязательное значение разворачивается (!). */
    private function objRecv(array $o, bool $lvalue): string
    {
        $t = $this->typeOf($o);
        $isObj = $o['k'] === 'self' || isset($this->classes[self::base($t)]);
        $r = $this->recv($o, $lvalue);
        if ($isObj && $o['k'] !== 'self' && str_ends_with($t, '?') && $this->has('unwrap')) $r = strtr($this->syntax('unwrap'), ['{x}' => $r]);
        return $r . ($isObj && $this->has('member_obj') ? $this->syntax('member_obj') : $this->L['member']);
    }

    /** Аргументы вызова: каждый — с ожидаемым типом параметра (пустой литерал строгого языка получает тип). */
    private function args(array $args, ?array $params): array
    {
        $out = [];
        foreach ($args as $i => $a) {
            $save = $this->want;
            $this->want = $params[$i]['type'] ?? null;
            $out[] = $this->expr($a);
            $this->want = $save;
        }
        return $out;
    }

    private function recv(array $o, bool $lvalue): string
    {
        [$s, $p] = $this->render($o, $lvalue);
        return $p < 100 ? "({$s})" : $s;
    }

    private function prop(array $e, bool $lvalue): array
    {
        $t = $this->typeOf($e['o']);
        $b = self::base($t);
        if ($b === 'ext') return [$this->recv($e['o'], $lvalue) . $this->L['member'] . $e['m'], 100];   // имя библиотеки — как есть
        if (in_array($b, ['list', 'map', 'str'], true) && isset($this->ops["{$b}:{$e['m']}"])) return $this->opRow($this->ops["{$b}:{$e['m']}"], [$e['o']]);
        // Длина значения неизвестного типа (ключ таблицы «any», E-223m): строка или список — решается при выполнении.
        if ($e['m'] === 'len' && !in_array($b, ['list', 'map', 'str', 'ext'], true) && isset($this->ops['any:len'])) return $this->opRow($this->ops['any:len'], [$e['o']]);
        if ($b === 'any' && in_array($e['m'], ['len', 'keys', 'values', 'empty'], true)) {
            foreach (['list', 'map', 'str'] as $o) if (isset($this->ops["{$o}:{$e['m']}"])) return $this->opRow($this->ops["{$o}:{$e['m']}"], [$e['o']]);
        }
        if ($e['o']['k'] === 'name' && isset($this->classes[$e['o']['v']])) return [$e['o']['v'] . $this->L['static_sep'] . $this->fieldName($e['m']), 100];
        return [$this->objRecv($e['o'], $lvalue) . $this->fieldName($e['m']), 100];
    }

    private function binary(array $e): array
    {
        $op = $e['op'];
        if (($op === '==' || $op === '!=') && $this->has('str_eq') && self::base($this->typeOf($e['a'])) === 'str' && self::base($this->typeOf($e['b'])) === 'str') {
            return $this->opTpl($op === '==' ? 'str_eq' : 'str_ne', [$e['a'], $e['b']]);   // строки C сравниваются по содержимому
        }
        if (($op === '==' || $op === '!=') && ($e['b']['k'] === 'nil' || $e['a']['k'] === 'nil')) {
            $x = $e['b']['k'] === 'nil' ? $e['a'] : $e['b'];
            return $this->opTpl($op === '==' ? 'is_nil' : 'not_nil', [$x]);
        }
        if ($op === '+') {
            $ta = self::base($this->typeOf($e['a'])); $tb = self::base($this->typeOf($e['b']));
            if ($ta === 'str' || $tb === 'str') {
                $wrap = fn($x, $t) => $t === 'str' ? $x : ['k' => 'call', 'f' => 'str', 'args' => [$x]];
                return $this->opTpl('concat', [$wrap($e['a'], $ta), $wrap($e['b'], $tb)]);
            }
            if ($ta === 'list' && isset($this->ops['op:list_concat'])) return $this->opTpl('list_concat', [$e['a'], $e['b']]);
        }
        $name = ['//' => 'idiv', '%' => 'mod'][$op] ?? $op;
        if ($this->has('to_float') && in_array($op, ['+', '-', '*', '/', '<', '<=', '>', '>=', '==', '!='], true)) {
            // Строгий числовой язык (Swift): целое рядом с дробным — приводится; деление «/» — всегда дробное.
            $ta = self::base($this->typeOf($e['a'])); $tb = self::base($this->typeOf($e['b']));
            $f = fn($x, $t) => $t === 'int' && $x['k'] !== 'num' ? ['k' => 'call', 'f' => '__float', 'args' => [$x]] : ($t === 'int' && $x['k'] === 'num' && !str_contains($x['v'], '.') ? ['k' => 'num', 'v' => $x['v'] . '.0'] : $x);
            if ($op === '/' || ($ta === 'float' && $tb === 'int') || ($ta === 'int' && $tb === 'float')) {
                if ($op === '/' || $ta === 'int') $e['a'] = $f($e['a'], $ta);
                if ($op === '/' || $tb === 'int') $e['b'] = $f($e['b'], $tb);
            }
        }
        return $this->opTpl($name, [$e['a'], $e['b']]);
    }

    private function opTpl(string $name, array $args): array
    {
        $row = $this->ops["op:{$name}"] ?? throw new RuntimeException("Нет операции «{$name}» в {$this->lang}");
        // Сравнения не сочетаются цепочкой (PHP — ошибка разбора, Python — цепочка сравнений): левое сравнение тоже в скобках (D-613m).
        return $this->opRow($row, array_merge([null], $args), true, in_array($name, ['==', '!=', '<', '<=', '>', '>='], true));
    }

    /**
     * Шаблон операции с подстановкой: {0} — владелец, {1}… — аргументы. Аргумент в скобках или через запятую — как
     * есть; аргумент рядом со знаком — в скобках, если связан слабее операции (правый — и при равной силе).
     */
    private function opRow(array $row, array $args, bool $skipOwner = false, bool $nonAssoc = false): array
    {
        if (!empty($row['imports'])) $this->imports[$row['imports']] = true;
        $tpl = $row['template'];
        $prec = (int)$row['prec'];
        $out = preg_replace_callback('/\{(\d+)\}/', function ($m) use ($args, $tpl, $prec, $row, $nonAssoc) {
            $i = (int)$m[1];
            $a = $args[$i] ?? null;
            if ($a === null) return $m[0];
            $mutRecv = $i === 0 && (int)$row['stmt'] === 1;
            [$s, $p] = is_array($a) ? ($mutRecv ? [$this->lvalue($a), 100] : $this->render($a)) : [$a, 100];
            $pos = strpos($tpl, $m[0]);
            $before = $pos > 0 ? $tpl[$pos - 1] : '';
            $before2 = $pos > 1 ? substr($tpl, $pos - 2, 2) : '';
            $after = substr($tpl, $pos + strlen($m[0]), 1);
            $open = $before === '(' || $before === '[' || $before2 === ', ';
            $close = $after === ')' || $after === ']' || $after === ',';
            $rhs = $before2 === '= ' && $after === '';
            $need = ($open && $close) || $rhs ? 0 : ($pos === 0 && !$nonAssoc ? $prec : min($prec + 1, 100));
            return $p < $need ? "({$s})" : $s;
        }, $tpl);
        $out = (string)preg_replace('/ - 0(?=[),\]])/', '', $out);
        return [$out, $prec];
    }

    /** Свободная функция, метод класса или операция над списком, таблицей, строкой. */
    private function callExpr(array $e, bool $stmt): array
    {
        if ($e['k'] === 'call') {
            $f = $e['f'];
            if (isset($this->fns[$f])) {
                return [$this->fnName($f) . '(' . implode(', ', $this->args($e['args'], $this->fns[$f]['params'])) . ')', 100];
            }
            if ($f === 'assert_eq' && count($e['args']) === 2 && isset($this->ops['fn:assert_eq'])) {
                // Ожидаемое значение — того же типа, что проверяемое (типизированный литерал в C++, Swift).
                $t0 = $this->typeOf($e['args'][0]);
                $save = $this->want; $this->want = $t0;
                $b = $this->expr($e['args'][1]);
                $this->want = $save;
                return $this->opRow($this->ops['fn:assert_eq'], [null, $e['args'][0], $b]);
            }
            if ($f === '__float') return [strtr($this->syntax('to_float'), ['{x}' => $this->expr($e['args'][0])]), 100];
            $row = $this->ops["fn:{$f}"] ?? null;
            if ($row === null && isset($this->ext[$f])) return [$f . '(' . implode(', ', array_map(fn($x) => $this->expr($x), $e['args'])) . ')', 100];
            if ($row === null) { $this->errors[] = "не знаю функцию {$f}"; return [$f . '(' . implode(', ', array_map(fn($x) => $this->expr($x), $e['args'])) . ')', 100]; }
            return $this->opRow($row, array_merge([null], $e['args']));
        }
        $o = $e['o']; $m = $e['m'];
        if ($o['k'] === 'name' && isset($this->classes[$o['v']])) {
            return [$o['v'] . $this->L['static_sep'] . $this->fnName($m) . '(' . implode(', ', array_map(fn($x) => $this->expr($x), $e['args'])) . ')', 100];
        }
        $t = $this->typeOf($o);
        $b = self::base($t);
        if ($b === 'ext') return [$this->recv($o, false) . $this->L['member'] . $m . '(' . implode(', ', array_map(fn($x) => $this->expr($x), $e['args'])) . ')', 100];
        $owner = null;
        if (isset($this->classes[$b])) $owner = 'class';
        elseif (in_array($b, ['list', 'map', 'str'], true)) $owner = $b;
        else {
            foreach ($this->classes as $c) if (isset($c['methods'][$m])) $owner = 'class';
            // Тип получателя не выведен (значение из словаря словарей): операция «any:…» решает во время работы (D-609m) —
            // иначе .has молча становился поиском в списке и не находил ключ словаря.
            if ($owner === null && isset($this->ops["any:{$m}"])) return $this->opRow($this->ops["any:{$m}"], array_merge([$o], $e['args']));
            if ($owner === null) foreach (['list', 'map', 'str'] as $x) if (isset($this->ops["{$x}:{$m}"])) { $owner = $x; break; }
        }
        if ($owner === 'class' || $owner === null) {
            return [$this->objRecv($o, false) . $this->fnName($m) . '(' . implode(', ', $this->args($e['args'], $this->classes[$b]['methods'][$m]['params'] ?? null)) . ')', 100];
        }
        $row = $this->ops["{$owner}:{$m}"] ?? null;
        if ($row === null) { $this->errors[] = "нет операции {$owner}.{$m} в {$this->lang}"; return [$this->recv($o, false) . '.' . $m . '()', 100]; }
        if ($owner === 'list' && in_array($m, ['push', 'insert', 'has', 'index'], true) && $this->has('list_typed')) {
            $save = $this->want; $this->want = self::arg($t, 0);
            $args = array_map(fn($x) => $this->expr($x), $e['args']);
            $this->want = $save;
            return $this->opRow($row, array_merge([$o], $args));
        }
        return $this->opRow($row, array_merge([$o], $e['args']));
    }

    // ── типы ──────────────────────────────────────────────────────────────────────────────────────────────

    public static function base(?string $t): string
    {
        $t = rtrim((string)$t, '?');
        $p = strpos($t, '<');
        return $p === false ? ($t === '' ? 'any' : $t) : substr($t, 0, $p);
    }

    /** Аргумент типа: list<int> → int; map<str, list<int>> → (1) list<int>. */
    public static function arg(?string $t, int $i): string
    {
        $t = rtrim((string)$t, '?');
        $p = strpos($t, '<');
        if ($p === false) return 'any';
        $inner = substr($t, $p + 1, -1);
        $parts = []; $depth = 0; $cur = '';
        foreach (str_split($inner) as $ch) {
            if ($ch === '<') $depth++;
            if ($ch === '>') $depth--;
            if ($ch === ',' && $depth === 0) { $parts[] = trim($cur); $cur = ''; continue; }
            $cur .= $ch;
        }
        $parts[] = trim($cur);
        return $parts[$i] ?? 'any';
    }

    private function nullable(?string $t): bool { return $t !== null && str_ends_with($t, '?'); }

    public function typeOf(array $e): string
    {
        switch ($e['k']) {
            case 'num': return str_contains($e['v'], '.') ? 'float' : 'int';
            case 'str': return 'str';
            case 'bool': return 'bool';
            case 'nil': return 'void';
            case 'self': return $this->cls ?? 'any';
            case 'name': return $this->env[$e['v']] ?? $this->gtypes[$e['v']] ?? (isset($this->classes[$e['v']]) ? $e['v'] : (isset($this->ext[$e['v']]) ? 'ext' : 'any'));
            case 'list': return 'list<' . ($e['items'] !== [] ? $this->typeOf($e['items'][0]) : 'any') . '>';
            case 'map':
                // Значения разных типов ({id: "o1", box: [..]}) — «любое»: тип первого значения превращал список в строку.
                $vt = array_values(array_unique(array_map(fn($p) => $this->typeOf($p[1]), $e['pairs'])));
                return 'map<str,' . (count($vt) === 1 ? $vt[0] : 'any') . '>';
            case 'new': return isset($this->classes[self::base($e['cls'])]) ? $e['cls'] : (isset($this->ext[$e['cls']]) || str_contains($e['cls'], '.') ? 'ext' : $e['cls']);
            case 'un': return $e['op'] === '!' ? 'bool' : $this->typeOf($e['a']);
            case 'bin':
                if (in_array($e['op'], ['==', '!=', '<', '<=', '>', '>=', '&&', '||'], true)) return 'bool';
                $a = self::base($this->typeOf($e['a'])); $b = self::base($this->typeOf($e['b']));
                if ($e['op'] === '+' && ($a === 'str' || $b === 'str')) return 'str';
                if ($e['op'] === '+' && $a === 'list') return $this->typeOf($e['a']);
                if ($e['op'] === '/') return 'float';
                if ($e['op'] === '//') return 'int';
                if ($a === 'float' || $b === 'float') return 'float';
                if ($a === 'int' && $b === 'int') return 'int';
                return $a !== 'any' ? $a : $b;
            case 'index':
                $t = $this->typeOf($e['o']);
                return match (self::base($t)) { 'list' => self::arg($t, 0), 'map' => self::arg($t, 1), 'str' => 'str', default => 'any' };
            case 'prop':
                $t = $this->typeOf($e['o']); $b = self::base($t);
                if ($b === 'ext') return 'ext';
                if (isset($this->classes[$b])) return $this->subst($this->classes[$b]['fields'][$e['m']] ?? 'any', rtrim($t, '?'));
                if (in_array($b, ['list', 'map', 'str', 'any'], true)) {
                    foreach ([$b, 'list', 'map', 'str'] as $o) if (isset($this->ops["{$o}:{$e['m']}"])) return $this->retType($this->ops["{$o}:{$e['m']}"]['ret'], $t);
                }
                return 'any';
            case 'call':
                if ($e['f'] === '__float') return 'float';
                if (isset($this->fns[$e['f']])) return $this->fns[$e['f']]['ret'] ?? 'any';
                if (!isset($this->ops["fn:{$e['f']}"]) && isset($this->ext[$e['f']])) return 'ext';
                $row = $this->ops["fn:{$e['f']}"] ?? null;
                return $row ? $this->retType($row['ret'], $e['args'] !== [] ? $this->typeOf($e['args'][0]) : 'any') : 'any';
            case 'mcall':
                if (self::base($this->typeOf($e['o'])) === 'ext') return 'ext';
                if ($e['o']['k'] === 'name' && isset($this->classes[$e['o']['v']])) return $this->classes[$e['o']['v']]['methods'][$e['m']]['ret'] ?? 'any';
                $t = $this->typeOf($e['o']); $b = self::base($t);
                if (isset($this->classes[$b])) return $this->subst($this->classes[$b]['methods'][$e['m']]['ret'] ?? 'any', rtrim($t, '?'));
                foreach (in_array($b, ['list', 'map', 'str'], true) ? [$b] : ['list', 'map', 'str'] as $o) {
                    if (isset($this->ops["{$o}:{$e['m']}"])) return $this->retType($this->ops["{$o}:{$e['m']}"]['ret'], $t);
                }
                return 'any';
        }
        return 'any';
    }

    private function retType(string $ret, string $owner): string
    {
        return match ($ret) {
            'same' => $owner, 'elem' => self::arg($owner, 0), 'key' => self::arg($owner, 0), 'val' => self::arg($owner, 1),
            'list<key>' => 'list<' . self::arg($owner, 0) . '>', 'list<val>' => 'list<' . self::arg($owner, 1) . '>',
            default => $ret,
        };
    }

    /** Запись типа в объявлении: подсказка Python, тип PHP; неизвестное и «любое» — без типа. */
    /** Имя класса с аргументами типа там, где язык их пишет (Stack<int> → Stack<Int>); иначе — только имя. */
    private function className(string $t): string
    {
        $b = self::base($t);
        if (!str_contains($t, '<') || !$this->has('class_generic')) return $b;
        $args = [];
        for ($i = 0; ($a = self::arg($t, $i)) !== 'any' || $i === 0; $i++) { $args[] = $this->inner($a); if ($i > 4) break; }
        return $b . '<' . implode(', ', $args) . '>';
    }

    public function typeDecl(?string $t, string $where): string
    {
        if ($t === null) return '';
        $nullable = str_ends_with($t, '?');
        $b = self::base($t);
        // Параметр типа обобщённого класса: в языке с обобщениями — своё имя, иначе тип не пишется.
        if (isset($this->tvars[$b])) return $this->has('class_generic') ? strtr($this->types['decl_' . $where] ?? '{t}', ['{t}' => $b . ($nullable && isset($this->types['nullable']) ? '' : '')]) : '';
        if (isset($this->classes[$b]) && str_contains($t, '<')) {
            $s = strtr($this->types['class'] ?? '{name}', ['{name}' => $this->className(rtrim($t, '?'))]);
            if ($s === '') return '';
            if ($nullable && isset($this->types['nullable'])) $s = strtr($this->types['nullable'], ['{t}' => $s]);
            return strtr($this->types['decl_' . $where] ?? '{t}', ['{t}' => $s]);
        }
        $tpl = $this->types[$b] ?? ($this->types['class'] ?? '');
        if ($tpl === '') return '';
        $s = $this->fill($tpl, $b, $t);
        if ($s === '') return '';
        if ($nullable && $b !== 'any') $s = strtr($this->types['nullable'] ?? '{t}', ['{t}' => $s]);
        return strtr($this->types['decl_' . $where] ?? '{t}', ['{t}' => $s]);
    }

    private function inner(string $t): string
    {
        $b = self::base($t);
        if (isset($this->tvars[$b])) return $b;
        if (isset($this->classes[$b]) && str_contains($t, '<')) {
            $s = strtr($this->types['class'] ?? '{name}', ['{name}' => $this->className(rtrim($t, '?'))]);
            return str_ends_with($t, '?') && isset($this->types['nullable']) ? strtr($this->types['nullable'], ['{t}' => $s]) : $s;
        }
        $tpl = $this->types[$b] ?? ($this->types['class'] ?? $b);
        if ($tpl === '') return $this->types['any_inner'] ?? 'object';
        $s = $this->fill($tpl, $b, $t);
        // Элемент «может быть nil» (список узлов дерева) — необязательный и внутри: [TreeNode?].
        return str_ends_with($t, '?') && isset($this->types['nullable']) ? strtr($this->types['nullable'], ['{t}' => $s]) : $s;
    }

    private function fill(string $tpl, string $b, string $t): string
    {
        $map = ['{name}' => $b];
        if (str_contains($tpl, '{0}')) $map['{0}'] = $this->inner(self::arg($t, 0));
        if (str_contains($tpl, '{1}')) $map['{1}'] = $this->inner(self::arg($t, 1));
        return strtr($tpl, $map);
    }

    public function strLit(string $s): string
    {
        if ($this->has('str_single') && !preg_match('/[\n\t]/', $s)) return "'" . strtr($s, ['\\' => '\\\\', "'" => "\\'"]) . "'";
        $j = json_encode($s, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($this->has('str_suffix')) $j .= $this->syntax('str_suffix');
        return $this->L['var_sigil'] === '$' ? str_replace('$', '\\$', $j) : $j;
    }
}
