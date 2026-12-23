<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaMachineDb.php';

/**
 * Таблицы ветвлений вместо весов (03-MACHINE, раздел 4): строки проверяются по порядку n, решает первая выполненная.
 * Последняя строка обязана быть «иначе» (cond = '*') — без неё таблица не загружается, поэтому у любого входа есть
 * определённый исход.
 *
 * Язык условий: поле = значение, поле != значение, поле in (a, b), поле < N, поле >= N, has(поле), поле isa понятие,
 * and, or, not, скобки. Арифметики и вызовов функций нет. Значение-список (несколько понятий) равно значению, если
 * содержит его. isa спрашивает граф мира через переданную функцию.
 */
final class RitaBranch
{
    /** @var array<string, array{version: int, rows: list<array<string, mixed>>}> */
    private array $tables = [];
    /** @var (callable(string, string): bool)|null */
    private $isa = null;

    /** @var array<string, array<mixed>> */
    private array $asts = [];

    public function __construct(private RitaMemory $mem, private ?RitaTrace $trace = null) {}

    public function setIsa(callable $isa): void { $this->isa = $isa; }
    public function setTrace(RitaTrace $trace): void { $this->trace = $trace; }

    /** Загрузить активную версию таблицы и проверить её. */
    public function table(string $tbl): array
    {
        if (isset($this->tables[$tbl])) return $this->tables[$tbl];
        $v = $this->mem->value('SELECT version FROM rita_branch_active WHERE tbl = ?', [$tbl])
            ?? $this->mem->value('SELECT MAX(version) FROM rita_branch WHERE tbl = ?', [$tbl]);
        if ($v === null) throw new RuntimeException("Нет таблицы ветвлений {$tbl}");
        $rows = $this->mem->rows('SELECT * FROM rita_branch WHERE tbl = ? AND version = ? ORDER BY n', [$tbl, (int)$v]);
        if ($rows === [] || trim((string)end($rows)['cond']) !== '*') throw new RuntimeException("Таблица {$tbl}@{$v} без строки «иначе»");
        foreach ($rows as &$r) {
            $r['ast'] = trim((string)$r['cond']) === '*' ? true : (new RitaCond((string)$r['cond']))->parse();
            if (!preg_match('/^(layer|out|ask|fail|machine):(.*)$/', (string)$r['next'])) throw new RuntimeException("{$tbl}@{$v}#{$r['n']}: исход «{$r['next']}» вне списка");
            // Программа машины может не справиться — тогда проверка идёт дальше; поэтому «иначе» программой быть не может.
            if (str_starts_with((string)$r['next'], 'machine:') && $r['ast'] === true) throw new RuntimeException("{$tbl}@{$v}#{$r['n']}: строка «иначе» не может вести на программу машины");
        }
        unset($r);
        return $this->tables[$tbl] = ['version' => (int)$v, 'rows' => $rows];
    }

    /**
     * Решение по таблице. → { kind: layer|out|ask|fail, value, n, address, machine? }
     *
     * Исход machine:<программа> (03-MACHINE, раздел 4): входы программы берутся из признаков по их именам, результат
     * строки — выход программы (единственный или названный в pass), вид — out. Программы нет в памяти, вход не
     * подошёл или программа не смогла — строка не срабатывает, проверка идёт к следующей; «иначе» есть всегда.
     * @param array<string, mixed> $facts
     */
    public function decide(string $tbl, array $facts): array
    {
        $t = $this->table($tbl);
        foreach ($t['rows'] as $r) {
            if ($r['ast'] === true || $this->eval($r['ast'], $facts)) {
                [$kind, $value] = explode(':', (string)$r['next'], 2);
                $address = "rita_branch:{$tbl}@{$t['version']}#{$r['n']}";
                $this->trace?->read($address);
                if ($kind === 'machine') {
                    $out = $this->machine($value, (string)($r['pass'] ?? ''), $facts);
                    if ($out === null) continue;
                    return ['kind' => 'out', 'value' => $out['value'], 'n' => (int)$r['n'], 'address' => $address, 'machine' => $out['prog']];
                }
                return ['kind' => $kind, 'value' => $value, 'n' => (int)$r['n'], 'address' => $address];
            }
        }
        throw new LogicException('недостижимо: строка «иначе» выполняется всегда');
    }

    /**
     * Все подходящие строки таблицы по порядку (сторож покрытия, fable-vsemogushchiy/08-ALGORITHMS.md, А2): как decide,
     * но не останавливается на первой; строка «иначе» входит последней. Программы машины не исполняются.
     * @return list<array{kind: string, value: string, n: int, address: string}>
     */
    public function decideAll(string $tbl, array $facts, int $limit = 5): array
    {
        $t = $this->table($tbl);
        $out = [];
        foreach ($t['rows'] as $r) {
            if (count($out) >= $limit) break;
            if (str_starts_with((string)$r['next'], 'machine:')) continue;
            if ($r['ast'] === true || $this->eval($r['ast'], $facts)) {
                [$kind, $value] = explode(':', (string)$r['next'], 2);
                $out[] = ['kind' => $kind, 'value' => $value, 'n' => (int)$r['n'], 'address' => "rita_branch:{$tbl}@{$t['version']}#{$r['n']}"];
            }
        }
        return $out;
    }

    /** Исполнить программу машины строки: → { value, prog } или null — программа не дала годного выхода. */
    private function machine(string $prog, string $pass, array $facts): ?array
    {
        $r = RitaMachineDb::call($this->mem, $this->trace, $prog, $facts, 100000, true);
        if ($r === null || $r['status'] !== 'ok') return null;
        $outs = $r['outputs'];
        $name = $pass !== '' ? $pass : (count($outs) === 1 ? (string)array_key_first($outs) : null);
        $v = $name !== null ? ($outs[$name] ?? null) : null;
        if (!is_string($v) && !is_int($v)) return null;
        return ['value' => (string)$v, 'prog' => $r['prog']];
    }

    /** Выполнено ли отдельное условие (правила ценностей и другие таблицы, где оцениваются все строки, а не первая). */
    public function holds(string $cond, array $facts): bool
    {
        $this->asts[$cond] ??= trim($cond) === '*' ? [] : (new RitaCond($cond))->parse();
        return $this->asts[$cond] === [] || $this->eval($this->asts[$cond], $facts);
    }

    private function eval(array $node, array $f): bool
    {
        switch ($node[0]) {
            case 'and': return $this->eval($node[1], $f) && $this->eval($node[2], $f);
            case 'or': return $this->eval($node[1], $f) || $this->eval($node[2], $f);
            case 'not': return !$this->eval($node[1], $f);
            case 'has':
                $v = $f[$node[1]] ?? null;
                return !($v === null || $v === '' || $v === [] || $v === 0 || $v === 'no');
            case 'in':
                foreach ($node[2] as $x) if (self::eq($f[$node[1]] ?? null, $x)) return true;
                return false;
            case 'isa':
                $v = $f[$node[1]] ?? null;
                if ($this->isa === null || $v === null || $v === '') return false;
                foreach ((array)$v as $one) if (is_string($one) && ($this->isa)($one, $node[2])) return true;
                return false;
            case 'cmp':
                [, $field, $op, $val] = $node;
                $v = $f[$field] ?? null;
                if ($op === '=') return self::eq($v, $val);
                if ($op === '!=') return !self::eq($v, $val);
                if (!is_numeric($v) || !is_numeric($val)) return false;
                $a = (int)$v; $b = (int)$val;
                return match ($op) { '<' => $a < $b, '<=' => $a <= $b, '>' => $a > $b, '>=' => $a >= $b };
        }
        throw new LogicException('узел условия ' . $node[0]);
    }

    private static function eq(mixed $v, string $x): bool
    {
        if (is_array($v)) { foreach ($v as $one) if ((string)$one === $x) return true; return false; }
        if ($v === null) return $x === 'none';
        return (string)$v === $x;
    }
}

/** Разбор условия ветвления в дерево. Ошибка синтаксиса — исключение при загрузке таблицы. */
final class RitaCond
{
    /** @var list<string> */
    private array $t;
    private int $i = 0;

    public function __construct(private string $src)
    {
        preg_match_all("/\\s*('(?:[^']|'')*'|!=|<=|>=|[=<>(),]|[^\\s=<>(),!']+)/u", $src, $m);
        $this->t = array_values(array_filter(array_map('trim', $m[1]), fn($x) => $x !== ''));
    }

    public function parse(): array
    {
        $n = $this->expr();
        if ($this->i < count($this->t)) throw new RuntimeException("Условие «{$this->src}»: лишнее «{$this->t[$this->i]}»");
        return $n;
    }

    private function peek(): ?string { return $this->t[$this->i] ?? null; }
    private function next(): string
    {
        $x = $this->t[$this->i++] ?? null;
        if ($x === null) throw new RuntimeException("Условие «{$this->src}» оборвано");
        return $x;
    }
    private function expect(string $x): void { if ($this->next() !== $x) throw new RuntimeException("Условие «{$this->src}»: ждали «{$x}»"); }
    private static function val(string $x): string { return str_starts_with($x, "'") ? str_replace("''", "'", substr($x, 1, -1)) : $x; }

    private function expr(): array
    {
        $a = $this->term();
        while ($this->peek() === 'or') { $this->i++; $a = ['or', $a, $this->term()]; }
        return $a;
    }

    private function term(): array
    {
        $a = $this->factor();
        while ($this->peek() === 'and') { $this->i++; $a = ['and', $a, $this->factor()]; }
        return $a;
    }

    private function factor(): array
    {
        $x = $this->next();
        if ($x === 'not') return ['not', $this->factor()];
        if ($x === '(') { $e = $this->expr(); $this->expect(')'); return $e; }
        if ($x === 'has') { $this->expect('('); $f = $this->next(); $this->expect(')'); return ['has', $f]; }
        $op = $this->next();
        if ($op === 'in') {
            $this->expect('(');
            $vals = [self::val($this->next())];
            while ($this->peek() === ',') { $this->i++; $vals[] = self::val($this->next()); }
            $this->expect(')');
            return ['in', $x, $vals];
        }
        if ($op === 'isa') return ['isa', $x, self::val($this->next())];
        if (in_array($op, ['=', '!=', '<', '<=', '>', '>='], true)) return ['cmp', $x, $op, self::val($this->next())];
        throw new RuntimeException("Условие «{$this->src}»: неизвестная операция «{$op}»");
    }
}
