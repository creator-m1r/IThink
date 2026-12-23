<?php
declare(strict_types=1);

/**
 * Язык сущностей (Rita/docs/48-COMPETENCES.md, раздел 4): запись алгоритма, не зависящая от языка программирования.
 * Надмножество тела RCX (Rita/kb-code): те же `x = …`, `while c { … }`, `xs.len`, `xs.get(i)`, `m.has(k)`, `nil` —
 * поэтому прежние алгоритмы читаются без переписывания. Добавлено: функции, классы, тесты, литералы списков и таблиц,
 * `for x in xs`, `for i in a..b`, `new T(…)`, типы с `?` (может быть nil), комментарии `#`.
 *
 *   fn binary_search(items: list<int>, target: int) -> int { … }
 *   class Stack { items: list<any> = []  fn push(x: any) { self.items.push(x) } }
 *   test "находит" { assert_eq(binary_search([1, 3, 5], 3), 1) }
 *
 * Разбор → дерево (массивы с ключом k). Ошибка разбора — исключение с номером строки.
 */
final class RitaCodeLang
{
    private const KEYWORDS = ['fn', 'static', 'class', 'test', 'if', 'else', 'while', 'for', 'in', 'return', 'break', 'continue', 'throw', 'new', 'true', 'false', 'nil', 'none', 'self', 'and', 'or', 'not'];
    private const BIN = ['||' => 1, 'or' => 1, '&&' => 2, 'and' => 2, '==' => 3, '!=' => 3, '<' => 3, '<=' => 3, '>' => 3, '>=' => 3,
        '+' => 4, '-' => 4, '<<' => 4, '>>' => 4, '*' => 5, '/' => 5, '//' => 5, '%' => 5];

    private array $t = [];
    private int $p = 0;

    /** Текст → программа { fns, classes, tests, stmts }. */
    public static function parse(string $src): array
    {
        $me = new self();
        $me->t = self::tokens($src);
        return $me->program();
    }

    /** Одно выражение (для мест шаблонов и проверок). */
    public static function expr(string $src): array
    {
        $me = new self();
        $me->t = self::tokens($src);
        return $me->expression();
    }

    // ── лексемы ───────────────────────────────────────────────────────────────────────────────────────────

    public static function tokens(string $s): array
    {
        $out = []; $i = 0; $n = strlen($s); $line = 1; $depth = 0;
        $ops3 = ['...'];
        $ops2 = ['..', '//', '==', '!=', '<=', '>=', '&&', '||', '+=', '-=', '*=', '/=', '->', '>>', '<<'];
        while ($i < $n) {
            $c = $s[$i];
            if ($c === "\n") { if ($depth === 0) $out[] = ['nl', "\n", $line]; $line++; $i++; continue; }
            if ($c === ' ' || $c === "\t" || $c === "\r") { $i++; continue; }
            if ($c === '#') { while ($i < $n && $s[$i] !== "\n") $i++; continue; }
            if (ctype_digit($c)) {
                $j = $i; while ($j < $n && ctype_digit($s[$j])) $j++;
                if ($j + 1 < $n && $s[$j] === '.' && ctype_digit($s[$j + 1])) { $j++; while ($j < $n && ctype_digit($s[$j])) $j++;
                    // Порядок у дробного числа: 1.0e-9, 2.5E6 (E-223m) — запись одинакова во всех языках сборки.
                    if ($j + 1 < $n && ($s[$j] === 'e' || $s[$j] === 'E') && (ctype_digit($s[$j + 1]) || (($s[$j + 1] === '-' || $s[$j + 1] === '+') && $j + 2 < $n && ctype_digit($s[$j + 2])))) {
                        $j += ctype_digit($s[$j + 1]) ? 1 : 2; while ($j < $n && ctype_digit($s[$j])) $j++;
                    }
                }
                $out[] = ['num', substr($s, $i, $j - $i), $line]; $i = $j; continue;
            }
            // Буквы UTF-8 (кириллица в ключах таблиц: {скока: "сколько"}) — тоже буквы имени (D-531m).
            if (ctype_alpha($c) || $c === '_' || $c === '$' || $c === '@' || ord($c) >= 0x80) {
                $j = $i + 1; while ($j < $n && (ctype_alnum($s[$j]) || $s[$j] === '_' || $s[$j] === '@' || ord($s[$j]) >= 0x80)) $j++;
                $w = substr($s, $i, $j - $i);
                $out[] = [in_array($w, self::KEYWORDS, true) ? 'kw' : 'name', $w, $line]; $i = $j; continue;
            }
            if (substr($s, $i, 3) === '"""') {
                // Многострочная строка как есть (текст шейдера): без экранирования, до закрывающих трёх кавычек.
                $j = strpos($s, '"""', $i + 3);
                if ($j === false) throw new RuntimeException("строка {$line}: незакрытая строка \"\"\"");
                $v = substr($s, $i + 3, $j - $i - 3);
                $out[] = ['str', $v, $line];
                $line += substr_count($v, "\n");
                $i = $j + 3;
                continue;
            }
            if ($c === '"' || $c === "'") {
                $j = $i + 1; $v = '';
                while ($j < $n && $s[$j] !== $c) {
                    if ($s[$j] === '\\' && $j + 1 < $n) { $e = $s[$j + 1]; $v .= match ($e) { 'n' => "\n", 't' => "\t", default => $e }; $j += 2; continue; }
                    $v .= $s[$j]; $j++;
                }
                if ($j >= $n) throw new RuntimeException("строка {$line}: незакрытая строка");
                $out[] = ['str', $v, $line]; $i = $j + 1; continue;
            }
            $two = substr($s, $i, 2);
            if (in_array(substr($s, $i, 3), $ops3, true)) { $out[] = ['op', '...', $line]; $i += 3; continue; }
            if (in_array($two, $ops2, true)) { $out[] = ['op', $two, $line]; $i += 2; continue; }
            if (str_contains('()[]', $c)) $depth += ($c === '(' || $c === '[') ? 1 : -1;
            if (str_contains('+-*/%<>=!(){}[],.:;?', $c)) { $out[] = ['op', $c, $line]; $i++; continue; }
            throw new RuntimeException("строка {$line}: непонятный знак «{$c}»");
        }
        $out[] = ['eof', '', $line];
        return $out;
    }

    // ── разбор ────────────────────────────────────────────────────────────────────────────────────────────

    private function peek(int $k = 0): array { return $this->t[min($this->p + $k, count($this->t) - 1)]; }
    private function is(string $v, int $k = 0): bool { $t = $this->peek($k); return ($t[0] === 'op' || $t[0] === 'kw') && $t[1] === $v; }
    private function next(): array { return $this->t[$this->p++]; }
    private function skipNl(): void { while ($this->peek()[0] === 'nl' || $this->is(';')) $this->p++; }
    private function fail(string $what): never { $t = $this->peek(); throw new RuntimeException("строка {$t[2]}: {$what}, а встретилось «{$t[1]}»"); }

    private function want(string $v): void
    {
        if (!$this->is($v)) $this->fail("ожидалось «{$v}»");
        $this->p++;
    }

    private function name(): string
    {
        $t = $this->peek();
        if ($t[0] !== 'name') $this->fail('ожидалось имя');
        $this->p++;
        return $t[1];
    }

    private function program(): array
    {
        $prog = ['fns' => [], 'classes' => [], 'tests' => [], 'stmts' => []];
        $doc = [];
        while (true) {
            $this->skipNl();
            if ($this->peek()[0] === 'eof') break;
            if ($this->is('fn') || ($this->is('static') && $this->is('fn', 1))) { $prog['fns'][] = $this->fn(); continue; }
            if ($this->is('class')) { $prog['classes'][] = $this->klass(); continue; }
            if ($this->is('test')) {
                $this->p++;
                $t = $this->next();
                if ($t[0] !== 'str') $this->fail('ожидалось название теста в кавычках');
                $prog['tests'][] = ['k' => 'test', 'name' => $t[1], 'body' => $this->block()];
                continue;
            }
            $prog['stmts'][] = $this->statement();
        }
        return $prog;
    }

    private function fn(): array
    {
        $static = false;
        if ($this->is('static')) { $static = true; $this->p++; }
        $this->want('fn');
        $name = $this->name();
        $this->want('(');
        $params = [];
        while (!$this->is(')')) {
            $p = $this->name();
            $type = null;
            if ($this->is(':')) { $this->p++; $type = $this->type(); }
            $params[] = ['name' => $p, 'type' => $type];
            if ($this->is(',')) $this->p++; else break;
        }
        $this->want(')');
        $ret = null;
        if ($this->is('->')) { $this->p++; $ret = $this->type(); }
        return ['k' => 'fn', 'name' => $name, 'params' => $params, 'ret' => $ret, 'static' => $static, 'body' => $this->block()];
    }

    /** Тип: int, str, list<int>, map<str, list<str>>, Stack, Node? */
    private function type(): string
    {
        $t = $this->next();
        if ($t[0] !== 'name' && $t[0] !== 'kw') $this->fail('ожидался тип');
        $s = self::normType($t[1]);
        if ($this->is('<')) {
            $this->p++;
            $args = [$this->type()];
            while ($this->is(',')) { $this->p++; $args[] = $this->type(); }
            if ($this->is('>>')) { $this->t[$this->p] = ['op', '>', $this->peek()[2]]; } else $this->want('>');
            $s .= '<' . implode(',', $args) . '>';
        }
        if ($this->is('?')) { $this->p++; $s .= '?'; }
        return $s;
    }

    public static function normType(string $t): string
    {
        return match ($t) { 'i8', 'i16', 'i32', 'i64', 'u8', 'u16', 'u32', 'u64', 'byte' => 'int', 'f32', 'f64' => 'float', 'char' => 'str', 'nil', 'none' => 'void', default => $t };
    }

    private function klass(): array
    {
        $this->want('class');
        $name = $this->name();
        $tparams = [];
        if ($this->is('<')) {   // обобщённый класс: class Stack<T>
            $this->p++;
            while (!$this->is('>')) { $tparams[] = $this->name(); if ($this->is(',')) $this->p++; else break; }
            $this->want('>');
        }
        $this->want('{');
        $fields = []; $methods = [];
        while (true) {
            $this->skipNl();
            if ($this->is('}')) { $this->p++; break; }
            if ($this->is('fn') || $this->is('static')) { $methods[] = $this->fn(); continue; }
            $f = $this->name();
            $this->want(':');
            $type = $this->type();
            $def = null;
            if ($this->is('=')) { $this->p++; $def = $this->expression(); }
            $fields[] = ['name' => $f, 'type' => $type, 'default' => $def];
        }
        return ['k' => 'class', 'name' => $name, 'tparams' => $tparams, 'fields' => $fields, 'methods' => $methods];
    }

    private function block(): array
    {
        $this->skipNlOnly();
        $this->want('{');
        $body = [];
        while (true) {
            $this->skipNl();
            if ($this->is('}')) { $this->p++; break; }
            if ($this->peek()[0] === 'eof') $this->fail('ожидалось «}»');
            $body[] = $this->statement();
        }
        return $body;
    }

    private function skipNlOnly(): void { while ($this->peek()[0] === 'nl') $this->p++; }

    private function statement(): array
    {
        $line = $this->peek()[2];
        if ($this->is('if')) {
            $this->p++;
            $arms = [[$this->expression(), $this->block()]];
            $else = null;
            while (true) {
                $save = $this->p;
                $this->skipNlOnly();
                if (!$this->is('else')) { $this->p = $save; break; }
                $this->p++;
                if ($this->is('if')) { $this->p++; $arms[] = [$this->expression(), $this->block()]; continue; }
                $else = $this->block();
                break;
            }
            return ['k' => 'if', 'arms' => $arms, 'else' => $else, 'line' => $line];
        }
        if ($this->is('while')) { $this->p++; return ['k' => 'while', 'cond' => $this->expression(), 'body' => $this->block(), 'line' => $line]; }
        if ($this->is('for')) {
            $this->p++;
            $var = $this->name();
            $this->want('in');
            $a = $this->expression();
            if ($this->is('..')) { $this->p++; $b = $this->expression(); return ['k' => 'range', 'var' => $var, 'from' => $a, 'to' => $b, 'body' => $this->block(), 'line' => $line]; }
            return ['k' => 'for', 'var' => $var, 'iter' => $a, 'body' => $this->block(), 'line' => $line];
        }
        if ($this->is('return')) {
            $this->p++;
            $e = ($this->peek()[0] === 'nl' || $this->is('}') || $this->is(';') || $this->peek()[0] === 'eof') ? null : $this->expression();
            return ['k' => 'return', 'e' => $e, 'line' => $line];
        }
        if ($this->is('break')) { $this->p++; return ['k' => 'break', 'line' => $line]; }
        if ($this->is('continue')) { $this->p++; return ['k' => 'continue', 'line' => $line]; }
        if ($this->is('throw')) { $this->p++; return ['k' => 'throw', 'e' => $this->expression(), 'line' => $line]; }
        $e = $this->expression();
        foreach (['=', '+=', '-=', '*=', '/='] as $op) {
            if ($this->is($op)) {
                $this->p++;
                if (!in_array($e['k'], ['name', 'prop', 'index'], true)) throw new RuntimeException("строка {$line}: присваивать можно имени, полю или элементу");
                return ['k' => 'assign', 't' => $e, 'op' => $op, 'e' => $this->expression(), 'line' => $line];
            }
        }
        return ['k' => 'expr', 'e' => $e, 'line' => $line];
    }

    // ── выражения: сила связи (Пратт) ──────────────────────────────────────────────────────────────────────

    private function expression(int $min = 0): array
    {
        $a = $this->unary();
        while (true) {
            $t = $this->peek();
            if (($t[0] !== 'op' && $t[0] !== 'kw') || !isset(self::BIN[$t[1]])) break;
            $prec = self::BIN[$t[1]];
            if ($prec <= $min) break;
            $this->p++;
            $op = match ($t[1]) { 'or' => '||', 'and' => '&&', default => $t[1] };
            $a = ['k' => 'bin', 'op' => $op, 'a' => $a, 'b' => $this->expression($prec)];
        }
        return $a;
    }

    private function unary(): array
    {
        if ($this->is('!') || $this->is('not')) { $this->p++; return ['k' => 'un', 'op' => '!', 'a' => $this->unary()]; }
        if ($this->is('-')) { $this->p++; $a = $this->unary(); return $a['k'] === 'num' ? ['k' => 'num', 'v' => '-' . $a['v']] : ['k' => 'un', 'op' => '-', 'a' => $a]; }
        return $this->postfix($this->primary());
    }

    private function postfix(array $e): array
    {
        while (true) {
            if ($this->is('.')) {
                $this->p++;
                $m = $this->name();
                if ($this->is('(')) $e = ['k' => 'mcall', 'o' => $e, 'm' => $m, 'args' => $this->args()];
                else $e = ['k' => 'prop', 'o' => $e, 'm' => $m];
                continue;
            }
            if ($this->is('[')) { $this->p++; $i = $this->expression(); $this->want(']'); $e = ['k' => 'index', 'o' => $e, 'i' => $i]; continue; }
            return $e;
        }
    }

    private function args(): array
    {
        $this->want('(');
        $args = [];
        while (!$this->is(')')) {
            $args[] = $this->expression();
            if ($this->is(',')) $this->p++; else break;
        }
        $this->want(')');
        return $args;
    }

    private function primary(): array
    {
        $t = $this->next();
        switch ($t[0]) {
            case 'num': return ['k' => 'num', 'v' => $t[1]];
            case 'str': return ['k' => 'str', 'v' => $t[1]];
            case 'kw':
                switch ($t[1]) {
                    case 'true': return ['k' => 'bool', 'v' => true];
                    case 'false': return ['k' => 'bool', 'v' => false];
                    case 'nil': case 'none': return ['k' => 'nil'];
                    case 'self': return ['k' => 'self'];
                    case 'new':
                        $cls = $this->name();
                        while ($this->is('.')) { $this->p++; $cls .= '.' . $this->name(); }   // new THREE.Mesh(…)
                        if ($this->is('<')) {   // new Stack<int>()
                            $this->p++;
                            $ts = [$this->type()];
                            while ($this->is(',')) { $this->p++; $ts[] = $this->type(); }
                            if ($this->is('>>')) { $this->t[$this->p] = ['op', '>', $this->peek()[2]]; } else $this->want('>');
                            $cls .= '<' . implode(',', $ts) . '>';
                        }
                        return ['k' => 'new', 'cls' => $cls, 'args' => $this->args()];
                }
                break;
            case 'name':
                if ($this->is('(')) {
                    $args = $this->args();
                    // Имя с большой буквы и скобки — создание объекта класса, как new.
                    return ctype_upper($t[1][0]) ? ['k' => 'new', 'cls' => $t[1], 'args' => $args] : ['k' => 'call', 'f' => $t[1], 'args' => $args];
                }
                return ['k' => 'name', 'v' => $t[1]];
            case 'op':
                if ($t[1] === '(') { $e = $this->expression(); $this->want(')'); return $e; }
                if ($t[1] === '[') {
                    $items = [];
                    $this->skipNl();
                    while (!$this->is(']')) { $items[] = $this->expression(); $this->skipNl(); if ($this->is(',')) { $this->p++; $this->skipNl(); } else break; }
                    $this->skipNl();
                    $this->want(']');
                    return ['k' => 'list', 'items' => $items];
                }
                if ($t[1] === '{') {
                    $pairs = [];
                    $this->skipNl();
                    while (!$this->is('}')) {
                        $kt = $this->next();
                        $key = match ($kt[0]) { 'str' => ['k' => 'str', 'v' => $kt[1]], 'name' => ['k' => 'str', 'v' => $kt[1]], 'num' => ['k' => 'num', 'v' => $kt[1]], default => $this->fail('ожидался ключ таблицы') };
                        $this->want(':');
                        $pairs[] = [$key, $this->expression()];
                        $this->skipNl();
                        if ($this->is(',')) { $this->p++; $this->skipNl(); } else break;
                    }
                    $this->skipNl();
                    $this->want('}');
                    return ['k' => 'map', 'pairs' => $pairs];
                }
        }
        $this->p--;
        $this->fail('ожидалось значение');
    }
}
