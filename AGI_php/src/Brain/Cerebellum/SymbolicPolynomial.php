<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

/**
 * Multivariate polynomial over exact GMP rationals.
 *
 * A polynomial is a map from an ordered monomial key to
 * {c: rational, m: [variable => exponent]}. Constants are stored under
 * key "1"; zero polynomial has an empty term map. Arithmetic is exact.
 * Function symbols are represented as atomic variable names such as
 * "sin(x)"; the only reduction rule is sin(u)^2 -> 1 - cos(u)^2.
 */
final class SymbolicPolynomial
{
    /** @var array<string,array{c:array{0:\GMP,1:\GMP},m:array<string,int>}> */
    public array $t = [];

    public static function num(array $q): self
    {
        $p = new self();
        if (!GmpRational::zero($q)) {
            $p->t['1'] = ['c' => $q, 'm' => []];
        }
        return $p;
    }

    public static function atom(string $v): self
    {
        $p = new self();
        $p->t[$v . '^1'] = ['c' => GmpRational::of(1), 'm' => [$v => 1]];
        return $p;
    }

    private static function key(array $m): string
    {
        ksort($m);
        $k = [];
        foreach ($m as $v => $e) {
            $k[] = $v . '^' . $e;
        }
        return $k === [] ? '1' : implode('*', $k);
    }

    private function put(array $c, array $m): void
    {
        $k = self::key($m);
        if (isset($this->t[$k])) {
            $s = GmpRational::add($this->t[$k]['c'], $c);
            if (GmpRational::zero($s)) {
                unset($this->t[$k]);
            } else {
                $this->t[$k]['c'] = $s;
            }
        } elseif (!GmpRational::zero($c)) {
            ksort($m);
            $this->t[$k] = ['c' => $c, 'm' => $m];
        }
    }

    public function add(self $o, int $sign = 1): self
    {
        $r = clone $this;
        foreach ($o->t as $x) {
            $r->put($sign < 0 ? GmpRational::neg($x['c']) : $x['c'], $x['m']);
        }
        return $r;
    }

    public function sub(self $o): self
    {
        return $this->add($o, -1);
    }

    public function mul(self $o): self
    {
        $r = new self();
        foreach ($this->t as $a) {
            foreach ($o->t as $b) {
                $m = $a['m'];
                foreach ($b['m'] as $v => $e) {
                    $m[$v] = ($m[$v] ?? 0) + $e;
                }
                $r->put(GmpRational::mul($a['c'], $b['c']), $m);
            }
        }
        return $r;
    }

    public function pow(int $k): self
    {
        $r = self::num(GmpRational::of(1));
        for ($i = 0; $i < $k; $i++) {
            $r = $r->mul($this);
        }
        return $r;
    }

    public function isZero(): bool
    {
        return $this->t === [];
    }

    /** Value if the polynomial is a number. */
    public function constant(): ?array
    {
        if ($this->t === []) {
            return GmpRational::of(0);
        }
        return count($this->t) === 1 && isset($this->t['1']) ? $this->t['1']['c'] : null;
    }

    /** @return list<string> */
    public function vars(): array
    {
        $v = [];
        foreach ($this->t as $x) {
            foreach ($x['m'] as $n => $_) {
                $v[$n] = true;
            }
        }
        $v = array_keys($v);
        sort($v);
        return $v;
    }

    public function degree(string $v): int
    {
        $d = 0;
        foreach ($this->t as $x) {
            $d = max($d, $x['m'][$v] ?? 0);
        }
        return $d;
    }

    /** Substitution: var -> polynomial. */
    public function subst(string $v, self $by): self
    {
        $r = new self();
        foreach ($this->t as $x) {
            $e = $x['m'][$v] ?? 0;
            $m = $x['m'];
            unset($m[$v]);
            $one = new self();
            $one->put($x['c'], $m);
            $r = $r->add($e === 0 ? $one : $one->mul($by->pow($e)));
        }
        return $r;
    }

    /** Value for exact values of all variables; null if atoms remain. */
    public function at(array $vals): ?array
    {
        $s = GmpRational::of(0);
        foreach ($this->t as $x) {
            $c = $x['c'];
            foreach ($x['m'] as $v => $e) {
                if (!isset($vals[$v])) {
                    return null;
                }
                $c = GmpRational::mul($c, GmpRational::pow($vals[$v], $e));
            }
            $s = GmpRational::add($s, $c);
        }
        return $s;
    }

    /** Reduction rule: sin(u)^2 -> 1 - cos(u)^2 to a fixed point. */
    public function trigReduced(): self
    {
        $p = $this;
        for ($guard = 0; $guard < 64; $guard++) {
            $hit = null;
            foreach ($p->t as $x) {
                foreach ($x['m'] as $v => $e) {
                    if ($e >= 2 && str_starts_with($v, 'sin(')) {
                        $hit = [$x, $v, $e];
                        break 2;
                    }
                }
            }
            if ($hit === null) {
                return $p;
            }
            [$x, $v, $e] = $hit;
            $rest = $x['m'];
            unset($rest[$v]);
            if ($e > 2) {
                $rest[$v] = $e - 2;
            }
            $one = new self();
            $one->put($x['c'], $rest);
            $old = new self();
            $old->put($x['c'], $x['m']);
            $cos = 'cos(' . substr($v, 4);
            $p = $p->sub($old)->add(
                $one->mul(self::num(GmpRational::of(1))->sub(self::atom($cos)->pow(2)))
            );
        }
        return $p;
    }

    /** Text: x^2 + 2x + 1. */
    public function text(): string
    {
        if ($this->t === []) {
            return '0';
        }
        $terms = $this->t;
        uasort(
            $terms,
            static fn($a, $b) => array_sum($b['m']) <=> array_sum($a['m'])
                ?: self::key($a['m']) <=> self::key($b['m'])
        );
        $s = '';
        foreach ($terms as $x) {
            $neg = gmp_sign($x['c'][0]) < 0;
            $c = $neg ? GmpRational::neg($x['c']) : $x['c'];
            $vars = [];
            foreach ($x['m'] as $v => $e) {
                $vars[] = $e === 1 ? $v : $v . '^' . $e;
            }
            $body = implode('·', $vars);
            $one = GmpRational::cmp($c, GmpRational::of(1)) === 0;
            $lit = GmpRational::text($c);
            $mono = $body === '' ? $lit : ($one ? $body : $lit . $body);
            $s .= $s === '' ? ($neg ? '−' : '') . $mono : ($neg ? ' − ' : ' + ') . $mono;
        }
        return $s;
    }
}
