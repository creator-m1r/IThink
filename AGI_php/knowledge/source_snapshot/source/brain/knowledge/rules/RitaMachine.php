<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaMachineText.php';

/**
 * Минимальная машина Риты (Rita/docs/03-MACHINE.md): исполняет программы-данные из закрытого набора команд —
 * перенос, сложение, вычитание, сравнение с переходом, вызов — и ускоренные команды с эталонами.
 *
 *   new RitaMachine($programs, $memory)          — библиотека разобранных программ (RitaMachineText::parse) и память
 *   run($prog, $input, ['maxSteps', 'trace', 'answers'])
 *        → { format, status: ok | fail | partial | ask, outputs, steps, cells, emitted, error, question, trace? }
 *
 * Свойства: одинаковые программа, вход и память дают одинаковый результат, число шагов и след — так же
 * исполняет проверочный интерпретатор Rita/js/rita-machine.mjs. Целые — в пределах ±(2^53−1), строки — по
 * кодовым точкам Юникода, дробных чисел нет. Бюджеты шагов и ячеек не дают зависнуть: исчерпание — частичный
 * результат с причиной (partial, E_BUDGET). Ошибка вызова ведёт на метку «else» вызывающей программы, код
 * ошибки — в ячейке err. Сети, файлов и кода PHP у машины нет: только память, которую передал хозяин.
 */
final class RitaRef
{
    public function __construct(public readonly string $table, public readonly string $key) {}

    public function text(): string { return $this->table . ':' . $this->key; }
}

/** Память, которую машина видит: строки таблиц по ключу. Значения полей — целые, строки или null. */
interface RitaMachineStore
{
    public function has(string $table, string $key): bool;

    /** @return array<string, int|string|null>|null */
    public function row(string $table, string $key): ?array;

    /** Ключи строк, у которых строковое поле начинается с префикса, по возрастанию ключа (кодовые точки); не больше $limit. */
    public function scan(string $table, string $field, string $prefix, int $limit): array;

    public function store(string $table, string $key, string $field, int|string|null $value): void;
}

/** Память в массиве: проверочные наборы и вычисления без базы. */
class RitaMachineMemory implements RitaMachineStore
{
    /** @var array<string, array<string, array<string, int|string|null>>> */
    private array $tables = [];

    public function __construct(array $tables = [])
    {
        foreach ($tables as $table => $rows) {
            if (!is_string($table) || !preg_match('/^[a-z][a-z0-9_]{0,59}$/', $table) || !is_array($rows)) throw new InvalidArgumentException('память: таблица — имя и строки.');
            $this->tables[$table] = [];
            foreach ($rows as $key => $row) {
                if (!is_array($row)) throw new InvalidArgumentException("память: строка {$table}:{$key} — объект полей.");
                foreach ($row as $f => $v) {
                    if (!is_string($f) || !(is_int($v) || is_string($v) || $v === null)) throw new InvalidArgumentException("память: поле {$table}:{$key}.{$f} — целое, строка или null.");
                }
                $this->tables[$table][(string)$key] = $row;
            }
        }
    }

    public function has(string $table, string $key): bool { return isset($this->tables[$table][$key]); }

    public function row(string $table, string $key): ?array { return $this->tables[$table][$key] ?? null; }

    public function scan(string $table, string $field, string $prefix, int $limit): array
    {
        $keys = [];
        foreach ($this->tables[$table] ?? [] as $key => $row) {
            $v = $row[$field] ?? null;
            if (is_string($v) && str_starts_with($v, $prefix)) $keys[] = (string)$key;
        }
        usort($keys, static fn($a, $b) => strcmp($a, $b));
        return array_slice($keys, 0, $limit);
    }

    public function store(string $table, string $key, string $field, int|string|null $value): void
    {
        $this->tables[$table][$key][$field] = $value;
    }

    public function tables(): array { return $this->tables; }
}

/** Внутренняя остановка исполнения: код ошибки и пояснение. */
final class RitaMachineFault extends RuntimeException
{
    public function __construct(public readonly string $faultCode, string $detail) { parent::__construct($detail); }
}

final class RitaMachine
{
    public const MAX_DEPTH = 64;
    public const MAX_EMIT = 1000;
    public const MAX_SCAN = 1000;
    public const TRACE_MAX = 10000;
    public const REGISTERS = 16;

    /** @var array<string, array<int, array>> id → версия → программа */
    private array $library = [];
    private RitaMachineStore $memory;

    private int $steps = 0;
    private int $live = 0;
    private int $peak = 0;
    private array $emitted = [];
    private ?array $trace = null;
    private bool $truncated = false;
    private array $answers = [];

    public function __construct(array $programs, ?RitaMachineStore $memory = null)
    {
        foreach ($programs as $p) {
            if (isset($this->library[$p['id']][$p['version']])) throw new InvalidArgumentException("машина: программа {$p['id']}@{$p['version']} дважды.");
            $this->library[$p['id']][$p['version']] = $p;
        }
        $this->memory = $memory ?? new RitaMachineMemory();
    }

    public function memory(): RitaMachineStore { return $this->memory; }

    /** Программы со статусом active из памяти мозга (rita_mprog, rita_mstep, rita_mtest), все версии. */
    public static function programsFrom(RitaMemory $mem): array
    {
        $out = [];
        foreach ($mem->rows("SELECT * FROM rita_mprog WHERE status = 'active' ORDER BY id, version") as $prog) {
            $steps = $mem->rows('SELECT * FROM rita_mstep WHERE prog = ? AND version = ? ORDER BY n', [$prog['id'], (int)$prog['version']]);
            $tests = $mem->rows('SELECT * FROM rita_mtest WHERE prog = ? AND version = ? ORDER BY id', [$prog['id'], (int)$prog['version']]);
            $out[] = RitaMachineText::fromRows($prog, $steps, $tests);
        }
        return $out;
    }

    public function run(string $prog, array $input, array $opts = []): array
    {
        $this->steps = 0; $this->live = 0; $this->peak = 0; $this->emitted = []; $this->truncated = false;
        $this->trace = !empty($opts['trace']) ? [] : null;
        $this->answers = is_array($opts['answers'] ?? null) ? $opts['answers'] : [];
        $root = $this->resolve($prog);
        if ($root === null) return $this->result('fail', null, ['code' => 'E_LINK', 'prog' => $prog, 'n' => 0, 'op' => '', 'detail' => "нет программы «{$prog}»."]);
        $link = $this->link($root);
        if ($link !== null) return $this->result('fail', null, ['code' => 'E_LINK', 'prog' => self::pid($root), 'n' => 0, 'op' => '', 'detail' => $link]);
        try {
            $cells = $this->inputCells($root, $input);
        } catch (RitaMachineFault $f) {
            return $this->result('fail', null, ['code' => $f->faultCode, 'prog' => self::pid($root), 'n' => 0, 'op' => '', 'detail' => $f->getMessage()]);
        }
        $limit = $root['budget']['steps'];
        if (isset($opts['maxSteps']) && is_int($opts['maxSteps']) && $opts['maxSteps'] > 0) $limit = min($limit, $opts['maxSteps']);
        $stack = [$this->frame($root, $cells, $limit, null)];
        try {
            $this->enter($stack[0]);
        } catch (RitaMachineFault $f) {
            return $this->result('partial', $stack[0], ['code' => $f->faultCode, 'prog' => self::pid($root), 'n' => 0, 'op' => '', 'detail' => $f->getMessage()]);
        }
        return $this->loop($stack);
    }

    // ── исполнение ──────────────────────────────────────────────────────────────────────────────────

    private function loop(array &$stack): array
    {
        while (true) {
            $d = count($stack) - 1;
            $p = $stack[$d]['p'];
            $s = $p['steps'][$stack[$d]['pc']] ?? null;
            try {
                if ($s === null) {                                  // конец программы — возврат без шага
                    if ($d === 0) return $this->result('ok', $stack[0], null);
                    $this->returnFrom($stack);
                    continue;
                }
                if ($this->steps >= $stack[$d]['limit']) throw new RitaMachineFault('E_BUDGET', "исчерпан бюджет шагов ({$stack[$d]['limit']}).");
                $this->steps++;
                if ($this->trace !== null) {
                    if (count($this->trace) < self::TRACE_MAX) $this->trace[] = ['p' => self::pid($p), 'n' => $s['n'], 'op' => $s['op']];
                    else $this->truncated = true;
                }
                $next = $this->exec($stack, $d, $s);
                if ($next === 'halt') return $this->result('ok', $stack[0], null);
                if ($next === 'ret') {
                    if ($d === 0) return $this->result('ok', $stack[0], null);
                    $this->returnFrom($stack);
                }
            } catch (RitaMachineFault $e) {
                $error = ['code' => $e->faultCode, 'prog' => self::pid($p), 'n' => $s['n'] ?? 0, 'op' => $s['op'] ?? '', 'detail' => $e->getMessage()];
                if ($e->faultCode === 'E_ASK') return $this->result('ask', $stack[0], null, json_decode($e->getMessage(), true));
                if (count($stack) === 1 || ($e->faultCode === 'E_BUDGET' && $this->steps >= $stack[0]['limit'])) {
                    return $this->result($e->faultCode === 'E_BUDGET' ? 'partial' : 'fail', $stack[0], $error);
                }
                // Ошибка вызванной программы — на метку else вызывающей, код — в ячейку err. Если вызывающая тоже
                // исчерпала свой бюджет шагов, ошибка поднимается выше как E_BUDGET.
                $code = $e->faultCode;
                $call = $stack[count($stack) - 1]['call'];
                $this->popFrame($stack);
                while (count($stack) > 1 && $this->steps >= $stack[count($stack) - 1]['limit']) {
                    $call = $stack[count($stack) - 1]['call'];
                    $this->popFrame($stack);
                    $code = 'E_BUDGET';
                }
                $c = count($stack) - 1;
                try {
                    $this->write($stack[$c], 'err', $code);
                } catch (RitaMachineFault $b) {
                    return $this->result('partial', $stack[0], ['code' => 'E_BUDGET', 'prog' => self::pid($stack[$c]['p']), 'n' => $call['n'], 'op' => 'call', 'detail' => $b->getMessage()]);
                }
                $stack[$c]['pc'] = $stack[$c]['p']['labels'][$call['else']];
            }
        }
    }

    /** Исполнить команду. → null (дальше), 'halt', 'ret', 'call' (кадр уже добавлен) */
    private function exec(array &$stack, int $d, array $s): ?string
    {
        $f = &$stack[$d];
        $a = $s['args'];
        $op = $s['op'];
        $f['pc']++;
        switch ($op) {
            case 'mov': $this->set($f, $a[0], $this->get($f, $a[1])); return null;
            case 'add': case 'sub': case 'mul': case 'div': case 'mod':
                $x = $this->int($this->get($f, $a[1]), $op); $y = $this->int($this->get($f, $a[2]), $op);
                if (($op === 'div' || $op === 'mod') && $y === 0) throw new RitaMachineFault('E_DIV0', 'деление на ноль.');
                $r = match ($op) { 'add' => $x + $y, 'sub' => $x - $y, 'mul' => $x * $y, 'div' => intdiv($x, $y), 'mod' => $x % $y };
                if (!is_int($r) || abs($r) > RitaMachineText::INT_MAX) throw new RitaMachineFault('E_RANGE', "{$op}: результат вне ±(2^53−1).");
                $this->set($f, $a[0], $r); return null;
            case 'cmp': $f['flag'] = self::compare($this->get($f, $a[0]), $this->get($f, $a[1])); return null;
            case 'jz': if ($f['flag'] === 0) $f['pc'] = $f['p']['labels'][$a[0]['v']]; return null;
            case 'jnz': if ($f['flag'] !== 0) $f['pc'] = $f['p']['labels'][$a[0]['v']]; return null;
            case 'jlt': if ($f['flag'] < 0) $f['pc'] = $f['p']['labels'][$a[0]['v']]; return null;
            case 'jgt': if ($f['flag'] > 0) $f['pc'] = $f['p']['labels'][$a[0]['v']]; return null;
            case 'jmp': $f['pc'] = $f['p']['labels'][$a[0]['v']]; return null;
            case 'halt': return 'halt';
            case 'ret': return 'ret';
            case 'fail':
                $code = $this->get($f, $a[0]);
                if (!is_string($code) || !preg_match('/^[a-z_][a-z0-9_.]{0,59}$/', $code)) throw new RitaMachineFault('E_TYPE', 'fail: код — строка из латинских букв, цифр, «_» и «.».');
                throw new RitaMachineFault($code, "программа сообщила «{$code}».");
            case 'call': unset($f); $this->call($stack, $d, $s); return 'call';
            case 'load':
                $ref = $this->ref($this->get($f, $a[1]['cell']), 'load');
                $this->access($f, $ref, false);
                $row = $this->memory->row($ref->table, $ref->key);
                if ($row === null) throw new RitaMachineFault('E_ADDR', "нет строки {$ref->text()}.");
                $this->set($f, $a[0], $row[$a[1]['f']] ?? null); return null;
            case 'store':
                $ref = $this->ref($this->get($f, $a[0]['cell']), 'store');
                $this->access($f, $ref, true);
                $v = $this->get($f, $a[1]);
                if (!(is_int($v) || is_string($v) || $v === null)) throw new RitaMachineFault('E_TYPE', 'store: в память пишутся целое, строка или nil.');
                $this->memory->store($ref->table, $ref->key, $a[0]['f'], $v); return null;
            case 'find':
                $key = $this->get($f, $a[2]);
                if (is_int($key)) $key = (string)$key;
                if (!is_string($key)) throw new RitaMachineFault('E_TYPE', 'find: ключ — строка или целое.');
                $this->set($f, $a[0], $this->memory->has($a[1]['v'], $key) ? new RitaRef($a[1]['v'], $key) : null); return null;
            case 'scan':
                $prefix = $this->get($f, $a[3]);
                if (!is_string($prefix)) throw new RitaMachineFault('E_TYPE', 'scan: префикс — строка.');
                $keys = $this->memory->scan($a[1]['v'], $a[2]['v'], $prefix, self::MAX_SCAN + 1);
                if (count($keys) > self::MAX_SCAN) throw new RitaMachineFault('E_BUDGET', 'scan: больше ' . self::MAX_SCAN . ' строк.');
                $this->set($f, $a[0], array_map(static fn($k) => new RitaRef($a[1]['v'], $k), $keys)); return null;
            case 'len':
                $v = $this->get($f, $a[1]);
                if (is_string($v)) $n = mb_strlen($v, 'UTF-8'); elseif (is_array($v)) $n = count($v); else throw new RitaMachineFault('E_TYPE', 'len: строка или список.');
                $this->set($f, $a[0], $n); return null;
            case 'char':
                $v = $this->get($f, $a[1]); $i = $this->int($this->get($f, $a[2]), 'char');
                if (is_string($v)) {
                    if ($i < 0 || $i >= mb_strlen($v, 'UTF-8')) throw new RitaMachineFault('E_RANGE', 'char: индекс вне строки.');
                    $r = mb_ord(mb_substr($v, $i, 1, 'UTF-8'), 'UTF-8');
                } elseif (is_array($v)) {
                    if ($i < 0 || $i >= count($v)) throw new RitaMachineFault('E_RANGE', 'char: индекс вне списка.');
                    $r = $v[$i];
                } else throw new RitaMachineFault('E_TYPE', 'char: строка или список.');
                $this->set($f, $a[0], $r); return null;
            case 'slice':
                $v = $this->get($f, $a[1]); $i = $this->int($this->get($f, $a[2]), 'slice'); $j = $this->int($this->get($f, $a[3]), 'slice');
                if (is_string($v)) { $n = mb_strlen($v, 'UTF-8'); } elseif (is_array($v)) { $n = count($v); } else throw new RitaMachineFault('E_TYPE', 'slice: строка или список.');
                if ($i < 0 || $i > $j || $j > $n) throw new RitaMachineFault('E_RANGE', 'slice: нужно 0 ≤ i ≤ j ≤ длины.');
                $this->set($f, $a[0], is_string($v) ? mb_substr($v, $i, $j - $i, 'UTF-8') : array_slice($v, $i, $j - $i)); return null;
            case 'concat':
                $x = $this->get($f, $a[1]); $y = $this->get($f, $a[2]);
                if (is_string($x) && is_string($y)) $r = $x . $y;
                elseif (is_array($x) && is_array($y)) $r = array_merge($x, $y);
                else throw new RitaMachineFault('E_TYPE', 'concat: две строки или два списка.');
                $this->set($f, $a[0], $r); return null;
            case 'starts': case 'ends':
                $x = $this->get($f, $a[1]); $y = $this->get($f, $a[2]);
                if (!is_string($x) || !is_string($y)) throw new RitaMachineFault('E_TYPE', "{$op}: две строки.");
                $this->set($f, $a[0], ($op === 'starts' ? str_starts_with($x, $y) : str_ends_with($x, $y)) ? 1 : 0); return null;
            case 'push':
                $l = $this->get($f, $a[1]);
                if (!is_array($l)) throw new RitaMachineFault('E_TYPE', 'push: первый операнд — список.');
                $l[] = $this->get($f, $a[2]);
                $this->set($f, $a[0], $l); return null;
            case 'chr':
                $c = $this->int($this->get($f, $a[1]), 'chr');
                if ($c < 0 || $c > 0x10FFFF || ($c >= 0xD800 && $c <= 0xDFFF)) throw new RitaMachineFault('E_RANGE', 'chr: не кодовая точка Юникода.');
                $this->set($f, $a[0], mb_chr($c, 'UTF-8')); return null;
            case 'tostr': $this->set($f, $a[0], (string)$this->int($this->get($f, $a[1]), 'tostr')); return null;
            case 'emit':
                if (count($this->emitted) >= self::MAX_EMIT) throw new RitaMachineFault('E_BUDGET', 'emit: больше ' . self::MAX_EMIT . ' записей.');
                $this->emitted[] = ['kind' => $a[0]['v'], 'value' => self::toJson($this->get($f, $a[1]))]; return null;
            case 'ask':
                $q = $this->get($f, $a[1]);
                $key = is_string($q) ? $q : json_encode(self::toJson($q), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                if (array_key_exists($key, $this->answers)) { $this->set($f, $a[0], self::fromJson($this->answers[$key])); return null; }
                throw new RitaMachineFault('E_ASK', json_encode(self::toJson($q), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        }
        throw new RitaMachineFault('E_OP', "неизвестная команда «{$op}».");
    }

    private function call(array &$stack, int $d, array $s): void
    {
        $f = &$stack[$d];
        $a = $s['args'];
        $arrow = self::indexOf($a, 'arrow');
        $else = self::indexOf($a, 'else');
        $callee = $this->resolve($a[0]['v']);
        $args = [];
        for ($i = 1; $i < $arrow; $i++) $args[] = $this->get($f, $a[$i]);
        $outs = array_slice($a, $arrow + 1, $else - $arrow - 1);
        $elseLabel = $a[$else + 1]['v'];
        if (count($stack) >= self::MAX_DEPTH) {                // глубина вызовов исчерпана — исход этого вызова: else
            $this->write($f, 'err', 'E_BUDGET');
            $f['pc'] = $f['p']['labels'][$elseLabel];
            return;
        }
        $cells = [];
        foreach ($callee['inputs'] as $i => $decl) {
            if (!self::typeOk($args[$i], $decl['type'])) {
                $this->write($f, 'err', 'E_TYPE');
                $f['pc'] = $f['p']['labels'][$elseLabel];
                return;
            }
            $cells[$decl['name']] = $args[$i];
        }
        $limit = min($f['limit'], $this->steps + $callee['budget']['steps']);
        unset($f);
        $stack[] = $this->frame($callee, $cells, $limit, ['outs' => $outs, 'else' => $elseLabel, 'n' => $s['n']]);
        $this->enter($stack[count($stack) - 1]);
    }

    private function returnFrom(array &$stack): void
    {
        $callee = $stack[count($stack) - 1];
        $this->popFrame($stack);
        $c = count($stack) - 1;
        foreach ($callee['call']['outs'] as $i => $dest) {
            $this->set($stack[$c], $dest, $callee['cells'][$callee['p']['outputs'][$i]['name']] ?? null);
        }
    }

    private function frame(array $p, array $cells, int $limit, ?array $call): array
    {
        $size = 0;
        foreach ($cells as $v) $size += self::size($v);
        return ['p' => $p, 'pc' => 0, 'cells' => $cells, 'flag' => 0, 'size' => $size, 'limit' => $limit, 'call' => $call];
    }

    /** Учесть ячейки нового кадра: живой объём и пик; проверка бюджета ячеек кадра. */
    private function enter(array $f): void
    {
        $this->live += $f['size'];
        if ($this->live > $this->peak) $this->peak = $this->live;
        if ($f['size'] > $f['p']['budget']['cells']) throw new RitaMachineFault('E_BUDGET', 'исчерпан бюджет ячеек (' . $f['p']['budget']['cells'] . ').');
    }

    private function popFrame(array &$stack): void
    {
        $f = array_pop($stack);
        $this->live -= $f['size'];
    }

    private function get(array $f, array $o): mixed
    {
        return match ($o['k']) {
            'reg' => $f['cells']['r' . $o['v']] ?? null,
            'cell' => $f['cells'][$o['v']] ?? null,
            'int', 'str' => $o['v'],
            'nil' => null,
            'list' => [],
        };
    }

    private function set(array &$f, array $o, mixed $v): void
    {
        $this->write($f, $o['k'] === 'reg' ? 'r' . $o['v'] : $o['v'], $v);
    }

    private function write(array &$f, string $name, mixed $v): void
    {
        $old = array_key_exists($name, $f['cells']) ? self::size($f['cells'][$name]) : 0;
        $f['cells'][$name] = $v;
        $delta = self::size($v) - $old;
        $f['size'] += $delta;
        $this->live += $delta;
        if ($this->live > $this->peak) $this->peak = $this->live;
        if ($f['size'] > $f['p']['budget']['cells']) throw new RitaMachineFault('E_BUDGET', 'исчерпан бюджет ячеек (' . $f['p']['budget']['cells'] . ').');
    }

    private function int(mixed $v, string $op): int
    {
        if (!is_int($v)) throw new RitaMachineFault('E_TYPE', "{$op}: нужно целое, а не " . self::typeName($v) . '.');
        return $v;
    }

    private function ref(mixed $v, string $op): RitaRef
    {
        if (!$v instanceof RitaRef) throw new RitaMachineFault('E_TYPE', "{$op}: нужна ссылка на строку памяти, а не " . self::typeName($v) . '.');
        return $v;
    }

    private function access(array $f, RitaRef $ref, bool $write): void
    {
        $allowed = $write ? $f['p']['writes'] : array_merge($f['p']['reads'], $f['p']['writes']);
        if (!in_array($ref->table, $allowed, true)) throw new RitaMachineFault('E_ADDR', "таблицы {$ref->table} нет в " . ($write ? 'writes' : 'reads') . '.');
    }

    // ── библиотека ──────────────────────────────────────────────────────────────────────────────────

    /** «id» — старшая версия, «id@v» — точная. */
    private function resolve(string $name): ?array
    {
        if (preg_match('/^(.+)@([1-9][0-9]*)$/', $name, $m)) return $this->library[$m[1]][(int)$m[2]] ?? null;
        if (!isset($this->library[$name])) return null;
        $versions = $this->library[$name];
        return $versions[max(array_keys($versions))];
    }

    /** Все вызовы, достижимые от программы, есть в библиотеке и совпадают по числу входов и выходов. */
    private function link(array $root): ?string
    {
        $seen = [];
        $queue = [$root];
        while ($queue) {
            $p = array_shift($queue);
            $id = self::pid($p);
            if (isset($seen[$id])) continue;
            $seen[$id] = true;
            foreach ($p['steps'] as $s) {
                if ($s['op'] !== 'call') continue;
                $callee = $this->resolve($s['args'][0]['v']);
                if ($callee === null) return "{$id}, шаг {$s['n']}: нет программы «{$s['args'][0]['v']}».";
                $arrow = self::indexOf($s['args'], 'arrow');
                $else = self::indexOf($s['args'], 'else');
                if ($arrow - 1 !== count($callee['inputs']) || $else - $arrow - 1 !== count($callee['outputs'])) {
                    return "{$id}, шаг {$s['n']}: у «" . self::pid($callee) . '» входов ' . count($callee['inputs']) . ', выходов ' . count($callee['outputs']) . '.';
                }
                $queue[] = $callee;
            }
        }
        return null;
    }

    private function inputCells(array $p, array $input): array
    {
        $cells = [];
        $names = array_map(static fn($d) => $d['name'], $p['inputs']);
        foreach (array_keys($input) as $k) {
            if (!in_array($k, $names, true)) throw new RitaMachineFault('E_INPUT', "лишний вход «{$k}».");
        }
        foreach ($p['inputs'] as $d) {
            if (!array_key_exists($d['name'], $input)) throw new RitaMachineFault('E_INPUT', "нет входа «{$d['name']}».");
            $v = self::fromJson($input[$d['name']]);
            if (!self::typeOk($v, $d['type'])) throw new RitaMachineFault('E_INPUT', "вход «{$d['name']}»: нужен тип {$d['type']}.");
            $cells[$d['name']] = $v;
        }
        return $cells;
    }

    private function result(string $status, ?array $top, ?array $error, mixed $question = null): array
    {
        $outputs = [];
        if ($top !== null) foreach ($top['p']['outputs'] as $d) $outputs[$d['name']] = self::toJson($top['cells'][$d['name']] ?? null);
        $r = ['format' => RitaMachineText::FORMAT, 'status' => $status, 'outputs' => (object)$outputs, 'steps' => $this->steps,
            'cells' => $this->peak, 'emitted' => $this->emitted, 'error' => $error, 'question' => $question];
        if ($this->trace !== null) { $r['trace'] = $this->trace; $r['traceTruncated'] = $this->truncated; }
        return $r;
    }

    // ── значения ────────────────────────────────────────────────────────────────────────────────────

    public static function size(mixed $v): int
    {
        if (is_string($v)) return 1 + mb_strlen($v, 'UTF-8');
        if (is_array($v)) return 1 + count($v);
        return 1;
    }

    /** Сравнение: целые и строки (по кодовым точкам) — знак разности; остальное — 0, если равны, иначе 1. */
    public static function compare(mixed $a, mixed $b): int
    {
        if (is_int($a) && is_int($b)) return $a <=> $b;
        if (is_string($a) && is_string($b)) return strcmp($a, $b) <=> 0;
        return self::equal($a, $b) ? 0 : 1;
    }

    public static function equal(mixed $a, mixed $b): bool
    {
        if ($a === null || $b === null) return $a === $b;
        if (is_int($a) || is_string($a)) return $a === $b;
        if ($a instanceof RitaRef) return $b instanceof RitaRef && $a->table === $b->table && $a->key === $b->key;
        if (is_array($a)) {
            if (!is_array($b) || count($a) !== count($b)) return false;
            foreach ($a as $i => $x) if (!self::equal($x, $b[$i])) return false;
            return true;
        }
        return false;
    }

    public static function typeOk(mixed $v, string $type): bool
    {
        return match ($type) {
            'any' => true,
            'int' => is_int($v),
            'str' => is_string($v),
            'list' => is_array($v),
            'ref' => $v instanceof RitaRef,
            default => false,
        };
    }

    public static function typeName(mixed $v): string
    {
        return match (true) { $v === null => 'nil', is_int($v) => 'int', is_string($v) => 'str', is_array($v) => 'list', $v instanceof RitaRef => 'ref', default => 'неизвестное' };
    }

    public static function toJson(mixed $v): mixed
    {
        if ($v instanceof RitaRef) return ['ref' => $v->text()];
        if (is_array($v)) return array_map([self::class, 'toJson'], $v);
        return $v;
    }

    public static function fromJson(mixed $v): mixed
    {
        if ($v === null) return null;
        if (is_float($v) && is_finite($v) && floor($v) === $v && abs($v) <= RitaMachineText::INT_MAX) $v = (int)$v;  // 5.0 из JSON — целое
        if (is_int($v)) {
            if (abs($v) > RitaMachineText::INT_MAX) throw new RitaMachineFault('E_INPUT', 'целое вне ±(2^53−1).');
            return $v;
        }
        if (is_string($v)) {
            if (!mb_check_encoding($v, 'UTF-8')) throw new RitaMachineFault('E_INPUT', 'строка не в UTF-8.');
            return $v;
        }
        if (is_array($v) && array_is_list($v)) return array_map([self::class, 'fromJson'], $v);
        if (is_array($v) && array_keys($v) === ['ref'] && is_string($v['ref']) && preg_match('/^([a-z][a-z0-9_]{0,59}):(.+)$/s', $v['ref'], $m)) return new RitaRef($m[1], $m[2]);
        throw new RitaMachineFault('E_INPUT', 'значение — целое, строка, список, null или {"ref": "таблица:ключ"}.');
    }

    private static function pid(array $p): string { return $p['id'] . '@' . $p['version']; }

    private static function indexOf(array $args, string $kind): int
    {
        foreach ($args as $i => $a) if ($a['k'] === $kind) return $i;
        return -1;
    }
}
