<?php
declare(strict_types=1);

/**
 * Логика высказываний (Rita/docs/73-MATH-FORMAL.md): формула → дерево → полный перебор значений.
 * Перебор всех строк таблицы — доказательство: тавтология, противоречие, следование с контрмоделью.
 * Вход — знаки: ! & | -> <-> ¬ ∧ ∨ → ↔ ⇒ ⇔; слова в знаки переводит RitaFormal по данным.
 */
final class RitaProp
{
    private const MAX_VARS = 12;
    private array $tk = [];
    private int $i = 0;

    public static function parse(string $s): array
    {
        $s = strtr($s, ['¬' => '!', '∧' => '&', '∨' => '|', '→' => '->', '⇒' => '->', '↔' => '<->', '⇔' => '<->']);
        if (!preg_match_all('/<->|->|[!&|()]|[A-Za-z]\w*/u', $s, $m)) throw new InvalidArgumentException('empty');
        if (strlen(preg_replace('/\s+/', '', $s)) !== strlen(implode('', $m[0]))) throw new InvalidArgumentException('alphabet');
        $p = new self(); $p->tk = $m[0];
        $e = $p->iff();
        if ($p->i < count($p->tk)) throw new InvalidArgumentException('tail');
        return $e;
    }
    private function peek(): ?string { return $this->tk[$this->i] ?? null; }
    private function iff(): array { $a = $this->imp(); while ($this->peek() === '<->') { $this->i++; $a = ['<->', $a, $this->imp()]; } return $a; }
    private function imp(): array { $a = $this->dis(); if ($this->peek() === '->') { $this->i++; return ['->', $a, $this->imp()]; } return $a; }
    private function dis(): array { $a = $this->con(); while ($this->peek() === '|') { $this->i++; $a = ['|', $a, $this->con()]; } return $a; }
    private function con(): array { $a = $this->neg(); while ($this->peek() === '&') { $this->i++; $a = ['&', $a, $this->neg()]; } return $a; }
    private function neg(): array
    {
        $t = $this->peek();
        if ($t === null) throw new InvalidArgumentException('end');
        $this->i++;
        if ($t === '!') return ['!', $this->neg()];
        if ($t === '(') { $e = $this->iff(); if ($this->peek() !== ')') throw new InvalidArgumentException('paren'); $this->i++; return $e; }
        if (preg_match('/^[A-Za-z]/', $t)) return ['v', $t];
        throw new InvalidArgumentException('token');
    }
    public static function value(array $e, array $v): bool
    {
        return match ($e[0]) {
            'v' => (bool)($v[$e[1]] ?? false), '!' => !self::value($e[1], $v),
            '&' => self::value($e[1], $v) && self::value($e[2], $v), '|' => self::value($e[1], $v) || self::value($e[2], $v),
            '->' => !self::value($e[1], $v) || self::value($e[2], $v), '<->' => self::value($e[1], $v) === self::value($e[2], $v),
        };
    }
    /** @return list<string> */
    public static function vars(array ...$es): array
    {
        $o = [];
        $walk = function (array $e) use (&$walk, &$o) { if ($e[0] === 'v') { $o[$e[1]] = true; return; } foreach (array_slice($e, 1) as $x) $walk($x); };
        foreach ($es as $e) $walk($e);
        $o = array_keys($o); sort($o);
        return $o;
    }
    /** Все строки значений. @return iterable<array<string,bool>> */
    private static function rows(array $vars): iterable
    {
        if (count($vars) > self::MAX_VARS) throw new InvalidArgumentException('too_many');
        $n = count($vars);
        for ($m = (1 << $n) - 1; $m >= 0; $m--) {
            $r = []; foreach ($vars as $i => $v) $r[$v] = (bool)($m >> ($n - 1 - $i) & 1);
            yield $r;
        }
    }
    /** @return array{vars:list<string>,rows:list<array>,class:string} class: tautology | contradiction | satisfiable */
    public static function table(string $f): array
    {
        $e = self::parse($f); $vars = self::vars($e); $rows = []; $t = 0;
        foreach (self::rows($vars) as $r) { $x = self::value($e, $r); $t += (int)$x; $rows[] = [...array_values($r), $x]; }
        return ['vars' => $vars, 'rows' => $rows, 'class' => $t === count($rows) ? 'tautology' : ($t === 0 ? 'contradiction' : 'satisfiable')];
    }
    /** Следует ли заключение из посылок. @return array{follows:bool,counter:?array,rows:int} */
    public static function entails(array $premises, string $conclusion): array
    {
        $ps = array_map([self::class, 'parse'], $premises); $c = self::parse($conclusion);
        $n = 0;
        foreach (self::rows(self::vars(...$ps, ...[$c])) as $r) {
            $n++;
            foreach ($ps as $p) if (!self::value($p, $r)) continue 2;
            if (!self::value($c, $r)) return ['follows' => false, 'counter' => $r, 'rows' => $n];
        }
        return ['follows' => true, 'counter' => null, 'rows' => $n];
    }
}
