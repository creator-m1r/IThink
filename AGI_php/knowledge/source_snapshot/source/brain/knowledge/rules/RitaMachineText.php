<?php
declare(strict_types=1);

/**
 * Текстовая запись программ минимальной машины Риты (Rita/docs/03-MACHINE.md, раздел 3).
 *
 *   parse($text)      — текст → программа { id, version, kind, title, inputs, outputs, reads, writes, budget, steps, tests };
 *                       ошибка записи — InvalidArgumentException «строка N: …» (программа не принимается целиком)
 *   format($program)  — программа → канонический текст (тот же для PHP и JavaScript, Rita/js/rita-machine.mjs)
 *   rows($program)    — строки таблиц rita_mprog, rita_mstep, rita_mtest (Rita/kb/99-brain-machine.sql); hash —
 *                       sha256 канонического текста; таблицы, которые программа читает и пишет, — mem_reads, mem_writes
 *                       (READS — служебное слово MySQL)
 *   fromRows(...)     — строки таблиц → программа (через канонический текст: путь разбора один)
 *
 * Команды — закрытый набор: у каждой задано, какие операнды она принимает. Неизвестная команда, лишний операнд,
 * литерал на месте приёмника, метка без команды, таблица вне reads, вызов без «else» — программа не загружается.
 * Это и есть «направленность»: у каждого шага определено, куда идти при любом исходе.
 */
final class RitaMachineText
{
    public const FORMAT = 'rita-machine/1';
    public const INT_MAX = 9007199254740991;      // 2^53 − 1: одинаково в PHP, JavaScript и C
    public const MAX_LINES = 10000;
    public const MAX_STEPS = 1000000000;
    public const MAX_CELLS = 10000000;
    public const TYPES = ['int', 'str', 'list', 'ref', 'any'];
    public const KINDS = ['base', 'language', 'world', 'reason', 'solve', 'speak', 'learn', 'skill', 'test'];
    private const RESERVED = ['nil', 'else', 'err'];

    /**
     * Операнды команд: D — приёмник (регистр или ячейка), V — значение, L — метка, T — таблица из reads,
     * N — имя (поле или вид), F — поле записи «ячейка.поле».
     */
    public const OPS = [
        'mov' => 'DV', 'add' => 'DVV', 'sub' => 'DVV', 'cmp' => 'VV',
        'jz' => 'L', 'jnz' => 'L', 'jlt' => 'L', 'jgt' => 'L', 'jmp' => 'L',
        'load' => 'DF', 'store' => 'FV', 'halt' => '', 'ret' => '', 'fail' => 'V', 'call' => '*',
        'mul' => 'DVV', 'div' => 'DVV', 'mod' => 'DVV',
        'find' => 'DTV', 'scan' => 'DTNV', 'len' => 'DV', 'char' => 'DVV', 'slice' => 'DVVV', 'concat' => 'DVV',
        'starts' => 'DVV', 'ends' => 'DVV', 'push' => 'DVV', 'chr' => 'DV', 'tostr' => 'DV',
        'emit' => 'NV', 'ask' => 'DV',
    ];

    public static function parse(string $text): array
    {
        if (!mb_check_encoding($text, 'UTF-8')) throw new InvalidArgumentException('программа: текст не в UTF-8.');
        $lines = preg_split('/\r\n|\n|\r/', $text);
        if (count($lines) > self::MAX_LINES) throw new InvalidArgumentException('программа: больше ' . self::MAX_LINES . ' строк.');
        $p = ['id' => null, 'version' => null, 'kind' => 'base', 'title' => null, 'inputs' => null, 'outputs' => null,
            'reads' => null, 'writes' => null, 'budget' => null, 'steps' => [], 'tests' => []];
        $labels = [];
        $tests = [];
        foreach ($lines as $i => $raw) {
            $no = $i + 1;
            $line = rtrim($raw);
            if (trim($line) === '') continue;
            $head = preg_match('/^\s*(\S+)/', $line, $m) ? $m[1] : '';
            if ($head === 'test' || $head === 'expect') {
                if (!preg_match('/^\s*(test|expect)\s+([a-z0-9_]{1,40})\s+(.+)$/', $line, $t)) self::bad($no, 'ожидалось «' . $head . ' <имя> <JSON>».');
                $json = json_decode(trim($t[3]), true);
                if (!is_array($json) || !str_starts_with(trim($t[3]), '{')) self::bad($no, 'после имени — объект JSON.');
                $tests[$t[2]][$t[1]] = trim($t[3]);
                continue;
            }
            [$code, $note] = self::splitComment($line, $no);
            $tokens = self::tokens($code, $no);
            if ($tokens === []) continue;
            $word = $tokens[0];
            if ($p['id'] === null) {
                if ($word !== 'prog') self::bad($no, 'программа начинается строкой «prog <имя> <версия>».');
                if (count($tokens) !== 3 || !self::isProg($tokens[1]) || !preg_match('/^[1-9][0-9]{0,5}$/', $tokens[2])) self::bad($no, '«prog <имя> <версия>», имя — a.b_c, версия — целое от 1.');
                $p['id'] = $tokens[1]; $p['version'] = (int)$tokens[2]; $p['title'] = $note !== '' ? $note : $tokens[1];
                continue;
            }
            if (in_array($word, ['kind', 'in', 'out', 'reads', 'writes', 'budget'], true) && $p['steps'] === []) {
                self::header($p, $word, array_slice($tokens, 1), $no);
                continue;
            }
            $label = '';
            if (preg_match('/^([a-z_][a-z0-9_]*):$/', $word, $lm)) {
                $label = $lm[1];
                if (self::isReg($label) || in_array($label, self::RESERVED, true)) self::bad($no, "метка «{$label}» совпадает с регистром или служебным словом.");
                if (isset($labels[$label])) self::bad($no, "метка «{$label}» уже есть.");
                $labels[$label] = count($p['steps']);
                array_shift($tokens);
                if ($tokens === []) self::bad($no, "метка «{$label}» без команды.");
            }
            foreach (['inputs', 'outputs', 'reads', 'writes', 'budget'] as $need) {
                if ($p[$need] === null) self::bad($no, 'до команд нужен заголовок: in, out, reads, writes, budget.');
            }
            $op = array_shift($tokens);
            if (!isset(self::OPS[$op])) self::bad($no, "неизвестная команда «{$op}».");
            $p['steps'][] = ['n' => count($p['steps']) + 1, 'label' => $label, 'op' => $op, 'args' => self::operands($op, $tokens, $p, $no), 'note' => $note, 'line' => $no];
        }
        if ($p['id'] === null) throw new InvalidArgumentException('программа: пустой текст.');
        foreach (['inputs' => 'in', 'outputs' => 'out', 'reads' => 'reads', 'writes' => 'writes', 'budget' => 'budget'] as $k => $w) {
            if ($p[$k] === null) throw new InvalidArgumentException("программа {$p['id']}: нет строки «{$w}».");
        }
        if ($p['steps'] === []) throw new InvalidArgumentException("программа {$p['id']}: нет команд.");
        foreach ($p['steps'] as $s) {
            foreach ($s['args'] as $a) {
                foreach (self::labelsOf($a) as $l) if (!isset($labels[$l])) self::bad($s['line'], "нет метки «{$l}».");
            }
        }
        foreach ($tests as $id => $pair) {
            if (!isset($pair['test'], $pair['expect'])) throw new InvalidArgumentException("программа {$p['id']}: у примера «{$id}» нужны строки test и expect.");
            $p['tests'][] = ['id' => $id, 'input' => $pair['test'], 'expect' => $pair['expect']];
        }
        usort($p['tests'], static fn($a, $b) => strcmp($a['id'], $b['id']));
        $p['labels'] = $labels;
        foreach ($p['steps'] as &$s) unset($s['line']);
        return $p;
    }

    public static function format(array $p): string
    {
        $decl = static fn(array $list) => $list === [] ? '-' : implode(' ', array_map(static fn($v) => $v['name'] . ':' . $v['type'], $list));
        $names = static fn(array $list) => $list === [] ? '-' : implode(' ', $list);
        $out = [];
        $out[] = "prog {$p['id']} {$p['version']}" . ($p['title'] !== $p['id'] ? ' ; ' . $p['title'] : '');
        $out[] = "kind {$p['kind']}";
        $out[] = 'in ' . $decl($p['inputs']);
        $out[] = 'out ' . $decl($p['outputs']);
        $out[] = 'reads ' . $names($p['reads']);
        $out[] = 'writes ' . $names($p['writes']);
        $out[] = "budget {$p['budget']['steps']} {$p['budget']['cells']}";
        foreach ($p['steps'] as $s) $out[] = self::stepLine($s);
        foreach ($p['tests'] as $t) { $out[] = "test {$t['id']} {$t['input']}"; $out[] = "expect {$t['id']} {$t['expect']}"; }
        return implode("\n", $out) . "\n";
    }

    /** Строка команды в каноническом виде: метка, команда, операнды, примечание. */
    public static function stepLine(array $s): string
    {
        $label = $s['label'] !== '' ? $s['label'] . ':' : '';
        $line = $label . str_repeat(' ', max(1, 8 - mb_strlen($label)));
        $args = self::argsText($s['op'], $s['args']);
        $line .= $s['op'] . ($args !== '' ? str_repeat(' ', max(1, 7 - strlen($s['op']))) . $args : '');
        if ($s['note'] !== '') $line .= '  ; ' . $s['note'];
        return rtrim($line);
    }

    public static function argsText(string $op, array $args): string
    {
        return implode(' ', array_map([self::class, 'operandText'], $args));
    }

    public static function operandText(array $a): string
    {
        return match ($a['k']) {
            'reg' => 'r' . $a['v'],
            'cell', 'label', 'name', 'table' => $a['v'],
            'int' => (string)$a['v'],
            'str' => '"' . strtr($a['v'], ['\\' => '\\\\', '"' => '\\"', "\n" => '\\n', "\t" => '\\t']) . '"',
            'nil' => 'nil',
            'list' => '[]',
            'field' => self::operandText($a['cell']) . '.' . $a['f'],
            'prog' => $a['v'],
            'arrow' => '->',
            'else' => 'else',
        };
    }

    /** Строки таблиц памяти: { prog, steps, tests }. */
    public static function rows(array $p, string $status = 'active', string $origin = 'human', string $source = 'kb', string $rev = 'kb'): array
    {
        $text = self::format($p);
        $decl = static fn(array $list) => implode(' ', array_map(static fn($v) => $v['name'] . ':' . $v['type'], $list));
        return [
            'prog' => ['id' => $p['id'], 'version' => $p['version'], 'kind' => $p['kind'], 'title_ru' => $p['title'],
                'inputs' => $decl($p['inputs']), 'outputs' => $decl($p['outputs']), 'mem_reads' => implode(' ', $p['reads']),
                'mem_writes' => implode(' ', $p['writes']), 'budget_steps' => $p['budget']['steps'], 'budget_cells' => $p['budget']['cells'],
                'status' => $status, 'origin' => $origin, 'source' => $source, 'rev' => $rev, 'hash' => hash('sha256', $text)],
            'steps' => array_map(static fn($s) => ['prog' => $p['id'], 'version' => $p['version'], 'n' => $s['n'], 'label' => $s['label'],
                'op' => $s['op'], 'args' => self::argsText($s['op'], $s['args']), 'note_ru' => $s['note']], $p['steps']),
            'tests' => array_map(static fn($t) => ['prog' => $p['id'], 'version' => $p['version'], 'id' => $t['id'],
                'input' => $t['input'], 'expect' => $t['expect'], 'note_ru' => ''], $p['tests']),
        ];
    }

    public static function fromRows(array $prog, array $steps, array $tests = []): array
    {
        $dash = static fn($v) => trim((string)$v) === '' ? '-' : (string)$v;
        $lines = ["prog {$prog['id']} {$prog['version']}" . (($prog['title_ru'] ?? '') !== '' && $prog['title_ru'] !== $prog['id'] ? ' ; ' . $prog['title_ru'] : ''),
            'kind ' . ($prog['kind'] ?? 'base'), 'in ' . $dash($prog['inputs']), 'out ' . $dash($prog['outputs']),
            'reads ' . $dash($prog['mem_reads']), 'writes ' . $dash($prog['mem_writes']), "budget {$prog['budget_steps']} {$prog['budget_cells']}"];
        usort($steps, static fn($a, $b) => (int)$a['n'] <=> (int)$b['n']);
        foreach ($steps as $s) {
            $label = (string)$s['label'] !== '' ? $s['label'] . ': ' : '';
            $lines[] = $label . $s['op'] . ' ' . $s['args'] . ((string)($s['note_ru'] ?? '') !== '' ? ' ; ' . $s['note_ru'] : '');
        }
        foreach ($tests as $t) { $lines[] = "test {$t['id']} {$t['input']}"; $lines[] = "expect {$t['id']} {$t['expect']}"; }
        return self::parse(implode("\n", $lines) . "\n");
    }

    // ── разбор ──────────────────────────────────────────────────────────────────────────────────────

    private static function header(array &$p, string $word, array $args, int $no): void
    {
        $key = ['in' => 'inputs', 'out' => 'outputs'][$word] ?? $word;
        if ($key !== 'kind' && $p[$key] !== null) self::bad($no, "строка «{$word}» уже была.");
        if ($word === 'kind') {
            if (count($args) !== 1 || !in_array($args[0], self::KINDS, true)) self::bad($no, 'kind — одно из: ' . implode(', ', self::KINDS) . '.');
            $p['kind'] = $args[0];
            return;
        }
        if ($word === 'budget') {
            if (count($args) !== 2 || !preg_match('/^[1-9][0-9]*$/', $args[0]) || !preg_match('/^[1-9][0-9]*$/', $args[1])
                || (int)$args[0] > self::MAX_STEPS || (int)$args[1] > self::MAX_CELLS) self::bad($no, 'budget <шагов> <ячеек> — целые от 1.');
            $p['budget'] = ['steps' => (int)$args[0], 'cells' => (int)$args[1]];
            return;
        }
        $list = $args === ['-'] ? [] : $args;
        if ($list === [] && $args !== ['-']) self::bad($no, "«{$word}» без значений пишется «{$word} -».");
        if ($word === 'reads' || $word === 'writes') {
            foreach ($list as $t) if (!preg_match('/^[a-z][a-z0-9_]{0,59}$/', $t)) self::bad($no, "«{$t}» — не имя таблицы.");
            if (count(array_unique($list)) !== count($list)) self::bad($no, 'таблица повторяется.');
            $p[$key] = $list;
            return;
        }
        $decl = [];
        $seen = array_map(static fn($v) => $v['name'], $word === 'out' ? ($p['inputs'] ?? []) : ($p['outputs'] ?? []));
        foreach ($list as $d) {
            if (!preg_match('/^([a-z_][a-z0-9_]*):([a-z]+)$/', $d, $m)) self::bad($no, "«{$d}» — ожидалось имя:тип.");
            if (!in_array($m[2], self::TYPES, true)) self::bad($no, "тип «{$m[2]}» — одно из: " . implode(', ', self::TYPES) . '.');
            if (self::isReg($m[1]) || in_array($m[1], self::RESERVED, true)) self::bad($no, "«{$m[1]}» — регистр или служебное слово.");
            if (in_array($m[1], $seen, true)) self::bad($no, "имя «{$m[1]}» повторяется.");
            $seen[] = $m[1];
            $decl[] = ['name' => $m[1], 'type' => $m[2]];
        }
        $p[$key] = $decl;
    }

    private static function operands(string $op, array $tokens, array $p, int $no): array
    {
        if ($op === 'call') return self::callOperands($tokens, $no);
        $shape = self::OPS[$op];
        if (count($tokens) !== strlen($shape)) self::bad($no, "«{$op}» принимает операндов: " . strlen($shape) . '.');
        $out = [];
        foreach (str_split($shape) as $i => $kind) {
            if ($shape === '') break;
            $t = $tokens[$i];
            $out[] = match ($kind) {
                'D' => self::dest($t, $no),
                'V' => self::value($t, $no),
                'L' => self::labelRef($t, $no),
                'T' => self::table($t, $p, $no),
                'N' => self::name($t, $no),
                'F' => self::field($t, $no),
            };
        }
        return $out;
    }

    private static function callOperands(array $t, int $no): array
    {
        $arrow = array_search('->', $t, true);
        $else = array_search('else', $t, true);
        if ($t === [] || !self::isProg(preg_replace('/@[1-9][0-9]*$/', '', $t[0])) || $arrow === false || $else === false || $else < $arrow
            || $else !== count($t) - 2) self::bad($no, '«call <программа> <значения> -> <приёмники> else <метка>»: при ошибке вызова нужно знать, куда идти.');
        $out = [['k' => 'prog', 'v' => $t[0]]];
        for ($i = 1; $i < $arrow; $i++) $out[] = self::value($t[$i], $no);
        $out[] = ['k' => 'arrow'];
        for ($i = $arrow + 1; $i < $else; $i++) $out[] = self::dest($t[$i], $no);
        $out[] = ['k' => 'else'];
        $out[] = self::labelRef($t[$else + 1], $no);
        return $out;
    }

    private static function dest(string $t, int $no): array
    {
        if (self::isReg($t)) return ['k' => 'reg', 'v' => (int)substr($t, 1)];
        if (preg_match('/^[a-z_][a-z0-9_]*$/', $t) && !in_array($t, ['nil', 'else'], true) && !preg_match('/^r[0-9]+$/', $t)) return ['k' => 'cell', 'v' => $t];
        self::bad($no, "«{$t}» не может быть приёмником: нужен регистр r0…r15 или имя ячейки.");
    }

    private static function value(string $t, int $no): array
    {
        if ($t === 'nil') return ['k' => 'nil'];
        if ($t === '[]') return ['k' => 'list'];
        if (preg_match('/^-?(0|[1-9][0-9]{0,15})$/', $t)) {
            $v = (int)$t;
            if (abs($v) > self::INT_MAX) self::bad($no, "число «{$t}» вне ±(2^53−1).");
            return ['k' => 'int', 'v' => $v];
        }
        if ($t !== '' && $t[0] === '"') return ['k' => 'str', 'v' => self::unquote($t, $no)];
        return self::dest($t, $no);
    }

    private static function labelRef(string $t, int $no): array
    {
        if (!preg_match('/^[a-z_][a-z0-9_]*$/', $t)) self::bad($no, "«{$t}» — не имя метки.");
        return ['k' => 'label', 'v' => $t];
    }

    private static function table(string $t, array $p, int $no): array
    {
        if (!in_array($t, $p['reads'], true)) self::bad($no, "таблицы «{$t}» нет в reads.");
        return ['k' => 'table', 'v' => $t];
    }

    private static function name(string $t, int $no): array
    {
        if (!preg_match('/^[a-z_][a-z0-9_]*$/', $t)) self::bad($no, "«{$t}» — не имя.");
        return ['k' => 'name', 'v' => $t];
    }

    private static function field(string $t, int $no): array
    {
        if (!preg_match('/^([a-z_][a-z0-9_]*)\.([a-z_][a-z0-9_]*)$/', $t, $m)) self::bad($no, "«{$t}» — ожидалось «ячейка.поле».");
        return ['k' => 'field', 'cell' => self::dest($m[1], $no), 'f' => $m[2]];
    }

    private static function labelsOf(array $a): array
    {
        return $a['k'] === 'label' ? [$a['v']] : [];
    }

    private static function isReg(string $t): bool
    {
        return (bool)preg_match('/^r(1[0-5]|[0-9])$/', $t);
    }

    private static function isProg(?string $t): bool
    {
        return $t !== null && (bool)preg_match('/^[a-z][a-z0-9_]*(\.[a-z0-9_]+)*$/', $t) && strlen($t) <= 80;
    }

    private static function unquote(string $t, int $no): string
    {
        if (strlen($t) < 2 || substr($t, -1) !== '"') self::bad($no, 'строка без закрывающей кавычки.');
        $body = substr($t, 1, -1);
        $out = '';
        for ($i = 0, $n = strlen($body); $i < $n; $i++) {
            $c = $body[$i];
            if ($c === '"') self::bad($no, 'кавычка внутри строки пишется \\".');
            if ($c !== '\\') { $out .= $c; continue; }
            $e = $body[++$i] ?? '';
            $out .= match ($e) { '\\' => '\\', '"' => '"', 'n' => "\n", 't' => "\t", default => self::bad($no, "неизвестная замена \\{$e}.") };
        }
        return $out;
    }

    /** Строка → [код, примечание]; «;» внутри строки в кавычках — часть строки. */
    private static function splitComment(string $line, int $no): array
    {
        $q = false;
        for ($i = 0, $n = strlen($line); $i < $n; $i++) {
            $c = $line[$i];
            if ($q) { if ($c === '\\') { $i++; continue; } if ($c === '"') $q = false; continue; }
            if ($c === '"') { $q = true; continue; }
            if ($c === ';') return [substr($line, 0, $i), trim(substr($line, $i + 1))];
        }
        if ($q) self::bad($no, 'строка без закрывающей кавычки.');
        return [$line, ''];
    }

    /** Слова строки: пробелы разделяют, строка в кавычках — одно слово; «→» — то же, что «->». */
    private static function tokens(string $code, int $no): array
    {
        $out = [];
        $cur = '';
        $q = false;
        for ($i = 0, $n = strlen($code); $i < $n; $i++) {
            $c = $code[$i];
            if ($q) { $cur .= $c; if ($c === '\\') { $cur .= $code[++$i] ?? ''; continue; } if ($c === '"') $q = false; continue; }
            if ($c === '"') { $q = true; $cur .= $c; continue; }
            if ($c === ' ' || $c === "\t") { if ($cur !== '') { $out[] = $cur; $cur = ''; } continue; }
            $cur .= $c;
        }
        if ($cur !== '') $out[] = $cur;
        return array_map(static fn($t) => $t === '→' ? '->' : $t, $out);
    }

    private static function bad(int $no, string $message): never
    {
        throw new InvalidArgumentException("строка {$no}: {$message}");
    }
}
