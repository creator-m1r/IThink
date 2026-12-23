<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

use InvalidArgumentException;

/**
 * Propositional logic: formula -> tree -> complete enumeration of values.
 * Enumerating every row of the truth table is a proof: tautology,
 * contradiction, entailment with a countermodel.
 *
 * Input symbols: ! & | -> <-> ¬ ∧ ∨ → ⇒ ↔ ⇔. Variables are identifiers.
 * At most 12 variables are enumerated.
 */
final class PropositionalLogicSolver
{
    public const FORMAT = 'ithink-propositional-logic/1';
    private const MAX_VARS = 12;

    private array $tk = [];
    private int $i = 0;

    /**
     * Pure operation wrapper used by the internal runtime.
     *
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public static function analyze(array $input): array
    {
        $allowed = ['operation', 'expr', 'formula', 'formulas', 'assignment', 'premises', 'conclusion'];
        foreach (array_keys($input) as $key) {
            if (!in_array($key, $allowed, true)) {
                throw new InvalidArgumentException('Unknown propositional logic field: ' . $key . '.');
            }
        }
        $operation = $input['operation'] ?? 'table';
        if (!is_string($operation) || !in_array($operation, [
            'parse', 'value', 'vars', 'table', 'entails',
        ], true)) {
            throw new InvalidArgumentException('operation must be parse, value, vars, table or entails.');
        }

        $result = match ($operation) {
            'parse' => self::parse(self::requireFormula($input)),
            'value' => self::value(
                self::parse(self::requireFormula($input)),
                self::assignmentInput($input)
            ),
            'vars' => self::vars(...array_map(
                [self::class, 'parse'],
                self::formulasInput($input)
            )),
            'table' => self::table(self::requireFormula($input)),
            'entails' => self::entails(
                self::premisesInput($input),
                self::requireString($input, 'conclusion')
            ),
        };

        return [
            'format' => self::FORMAT,
            'operation' => $operation,
            'result' => $result,
            'sql_used' => false,
            'input_mutated' => false,
        ];
    }

    private static function requireString(array $input, string $key): string
    {
        if (!array_key_exists($key, $input) || !is_string($input[$key])) {
            throw new InvalidArgumentException($key . ' must be a string.');
        }
        return $input[$key];
    }

    private static function requireFormula(array $input): string
    {
        if (array_key_exists('formula', $input)) {
            return self::requireString($input, 'formula');
        }
        return self::requireString($input, 'expr');
    }

    private static function formulasInput(array $input): array
    {
        $formulas = $input['formulas'] ?? null;
        if (!is_array($formulas) || !array_is_list($formulas) || $formulas === []) {
            throw new InvalidArgumentException('formulas must be a non-empty list of strings.');
        }
        foreach ($formulas as $i => $formula) {
            if (!is_string($formula)) {
                throw new InvalidArgumentException('formulas[' . $i . '] must be a string.');
            }
        }
        return $formulas;
    }

    private static function premisesInput(array $input): array
    {
        $premises = $input['premises'] ?? null;
        if (!is_array($premises) || !array_is_list($premises)) {
            throw new InvalidArgumentException('premises must be a list of strings.');
        }
        foreach ($premises as $i => $premise) {
            if (!is_string($premise)) {
                throw new InvalidArgumentException('premises[' . $i . '] must be a string.');
            }
        }
        return $premises;
    }

    private static function assignmentInput(array $input): array
    {
        $assignment = $input['assignment'] ?? [];
        if (!is_array($assignment)) {
            throw new InvalidArgumentException('assignment must be a map of variable to bool.');
        }
        $out = [];
        foreach ($assignment as $name => $value) {
            if (!is_string($name) || $name === '' || !is_bool($value)) {
                throw new InvalidArgumentException('assignment must map variable names to bool.');
            }
            $out[$name] = $value;
        }
        return $out;
    }

    public static function parse(string $s): array
    {
        $s = strtr($s, [
            '¬' => '!', '∧' => '&', '∨' => '|',
            '→' => '->', '⇒' => '->', '↔' => '<->', '⇔' => '<->',
        ]);
        if (!preg_match_all('/<->|->|[!&|()]|[A-Za-z]\w*/u', $s, $m)) {
            throw new InvalidArgumentException('empty');
        }
        if (strlen(preg_replace('/\s+/', '', $s)) !== strlen(implode('', $m[0]))) {
            throw new InvalidArgumentException('alphabet');
        }
        $p = new self();
        $p->tk = $m[0];
        $e = $p->iff();
        if ($p->i < count($p->tk)) {
            throw new InvalidArgumentException('tail');
        }
        return $e;
    }

    private function peek(): ?string
    {
        return $this->tk[$this->i] ?? null;
    }

    private function iff(): array
    {
        $a = $this->imp();
        while ($this->peek() === '<->') {
            $this->i++;
            $a = ['<->', $a, $this->imp()];
        }
        return $a;
    }

    private function imp(): array
    {
        $a = $this->dis();
        if ($this->peek() === '->') {
            $this->i++;
            return ['->', $a, $this->imp()];
        }
        return $a;
    }

    private function dis(): array
    {
        $a = $this->con();
        while ($this->peek() === '|') {
            $this->i++;
            $a = ['|', $a, $this->con()];
        }
        return $a;
    }

    private function con(): array
    {
        $a = $this->neg();
        while ($this->peek() === '&') {
            $this->i++;
            $a = ['&', $a, $this->neg()];
        }
        return $a;
    }

    private function neg(): array
    {
        $t = $this->peek();
        if ($t === null) {
            throw new InvalidArgumentException('end');
        }
        $this->i++;
        if ($t === '!') {
            return ['!', $this->neg()];
        }
        if ($t === '(') {
            $e = $this->iff();
            if ($this->peek() !== ')') {
                throw new InvalidArgumentException('paren');
            }
            $this->i++;
            return $e;
        }
        if (preg_match('/^[A-Za-z]/', $t)) {
            return ['v', $t];
        }
        throw new InvalidArgumentException('token');
    }

    public static function value(array $e, array $v): bool
    {
        return match ($e[0]) {
            'v' => (bool) ($v[$e[1]] ?? false),
            '!' => !self::value($e[1], $v),
            '&' => self::value($e[1], $v) && self::value($e[2], $v),
            '|' => self::value($e[1], $v) || self::value($e[2], $v),
            '->' => !self::value($e[1], $v) || self::value($e[2], $v),
            '<->' => self::value($e[1], $v) === self::value($e[2], $v),
        };
    }

    /** @return list<string> */
    public static function vars(array ...$es): array
    {
        $o = [];
        $walk = function (array $e) use (&$walk, &$o): void {
            if ($e[0] === 'v') {
                $o[$e[1]] = true;
                return;
            }
            foreach (array_slice($e, 1) as $x) {
                $walk($x);
            }
        };
        foreach ($es as $e) {
            $walk($e);
        }
        $o = array_keys($o);
        sort($o);
        return $o;
    }

    /** All value rows. @return iterable<array<string,bool>> */
    private static function rows(array $vars): iterable
    {
        if (count($vars) > self::MAX_VARS) {
            throw new InvalidArgumentException('too_many');
        }
        $n = count($vars);
        for ($m = (1 << $n) - 1; $m >= 0; $m--) {
            $r = [];
            foreach ($vars as $i => $v) {
                $r[$v] = (bool) ($m >> ($n - 1 - $i) & 1);
            }
            yield $r;
        }
    }

    /** @return array{vars:list<string>,rows:list<array>,class:string} */
    public static function table(string $f): array
    {
        $e = self::parse($f);
        $vars = self::vars($e);
        $rows = [];
        $t = 0;
        foreach (self::rows($vars) as $r) {
            $x = self::value($e, $r);
            $t += (int) $x;
            $rows[] = [...array_values($r), $x];
        }
        return [
            'vars' => $vars,
            'rows' => $rows,
            'class' => $t === count($rows)
                ? 'tautology'
                : ($t === 0 ? 'contradiction' : 'satisfiable'),
        ];
    }

    /** Whether the conclusion follows from the premises. */
    public static function entails(array $premises, string $conclusion): array
    {
        $ps = array_map([self::class, 'parse'], $premises);
        $c = self::parse($conclusion);
        $n = 0;
        foreach (self::rows(self::vars(...$ps, ...[$c])) as $r) {
            $n++;
            foreach ($ps as $p) {
                if (!self::value($p, $r)) {
                    continue 2;
                }
            }
            if (!self::value($c, $r)) {
                return ['follows' => false, 'counter' => $r, 'rows' => $n];
            }
        }
        return ['follows' => true, 'counter' => null, 'rows' => $n];
    }
}
