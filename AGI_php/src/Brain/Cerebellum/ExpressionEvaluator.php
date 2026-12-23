<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

use InvalidArgumentException;

/**
 * Safe arithmetic formula evaluator without eval, PHP function calls or
 * silent NaN/INF. Supports + - * / ^, parentheses, unary minus, variables,
 * pi and an explicit set of bounded functions including table interpolation.
 */
final class ExpressionEvaluator
{
    public const FORMAT = 'ithink-expression-eval/1';
    private const FUNCTIONS = ['min', 'max', 'round', 'floor', 'ceil', 'abs', 'sqrt', 'sin', 'cos', 'ifz', 'step', 'tab'];

    private int $position = 0;
    private int $depth = 0;

    public function __construct(private string $source = '', private array $variables = [], private bool $validateOnly = false)
    {
    }

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function analyze(array $input): array
    {
        $operation = $input['operation'] ?? 'evaluate';
        if (!is_string($operation) || !in_array($operation, ['evaluate', 'names', 'validate'], true)) {
            throw new InvalidArgumentException('operation must be evaluate, names or validate.');
        }
        $source = $input['expr'] ?? $input['source'] ?? null;
        if (!is_string($source)) {
            throw new InvalidArgumentException('expr must be a string.');
        }
        if ($operation === 'names') {
            $result = self::names($source);
        } elseif ($operation === 'validate') {
            $names = $input['names'] ?? null;
            if (!is_array($names) || !array_is_list($names)) {
                throw new InvalidArgumentException('validate requires names list.');
            }
            foreach ($names as $name) {
                if (!is_string($name) || preg_match('/^[A-Za-z_]\w*$/', $name) !== 1) {
                    throw new InvalidArgumentException('names items must be valid identifiers.');
                }
            }
            self::validate($source, $names);
            $result = ['valid' => true, 'names' => array_values($names)];
        } else {
            $variables = $input['vars'] ?? [];
            if (!is_array($variables)) {
                throw new InvalidArgumentException('vars must be a map.');
            }
            foreach ($variables as $key => $value) {
                if (!is_string($key) || (!is_int($value) && !is_float($value))) {
                    throw new InvalidArgumentException('vars must map identifiers to numbers.');
                }
            }
            $result = self::evaluate($source, $variables);
        }
        return [
            'format' => self::FORMAT,
            'operation' => $operation,
            'result' => $result,
            'eval_used' => false,
            'input_mutated' => false,
        ];
    }

    /**
     * @param array<string,mixed> $variables
     */
    public static function evaluate(string $source, array $variables = []): float
    {
        if (strlen($source) > 4096) {
            throw new InvalidArgumentException('Formula is too long.');
        }
        $equals = strpos($source, '=');
        if ($equals !== false) {
            $lhs = trim(substr($source, 0, $equals));
            $rhs = trim(substr($source, $equals + 1));
            if (preg_match('/^[A-Za-z_]\w*$/', $lhs) !== 1) {
                throw new InvalidArgumentException('Left side of = must be a variable.');
            }
            if ($rhs === '' || strpos($rhs, '=') !== false) {
                throw new InvalidArgumentException('Invalid equality: ' . $source);
            }
            return self::evaluate($rhs, $variables);
        }
        $parser = new self($source, $variables);
        $value = $parser->sum();
        $parser->ws();
        if ($parser->position !== strlen($source)) {
            throw new InvalidArgumentException('Trailing formula content: ' . $source);
        }
        return self::finite($value);
    }

    /** @return list<string> */
    public static function names(string $source): array
    {
        preg_match_all('/[a-zA-Z_]\w*/', $source, $matches);
        return array_values(array_unique(array_diff($matches[0], [...self::FUNCTIONS, 'pi'])));
    }

    /** @param list<string> $names */
    public static function validate(string $source, array $names): void
    {
        if (strlen($source) > 4096) {
            throw new InvalidArgumentException('Formula is too long.');
        }
        $parser = new self($source, array_fill_keys($names, 1), true);
        $parser->sum();
        $parser->ws();
        if ($parser->position !== strlen($source)) {
            throw new InvalidArgumentException('Trailing formula content: ' . $source);
        }
    }

    private static function finite(float $value): float
    {
        if (!is_finite($value)) {
            throw new InvalidArgumentException('Formula produced an infinite or undefined value.');
        }
        return $value;
    }

    private function ws(): void
    {
        while (isset($this->source[$this->position]) && ctype_space($this->source[$this->position])) {
            $this->position++;
        }
    }

    private function char(): string
    {
        $this->ws();
        return $this->source[$this->position] ?? '';
    }

    private function sum(): float
    {
        $value = $this->product();
        while (in_array($char = $this->char(), ['+', '-'], true)) {
            $this->position++;
            $right = $this->product();
            $value = $this->validateOnly ? 1.0 : self::finite($char === '+' ? $value + $right : $value - $right);
        }
        return $value;
    }

    private function product(): float
    {
        $value = $this->power();
        while (in_array($char = $this->char(), ['*', '/'], true)) {
            $this->position++;
            $right = $this->power();
            if (!$this->validateOnly && $char === '/' && $right == 0) {
                throw new InvalidArgumentException('Division by zero in formula.');
            }
            $value = $this->validateOnly ? 1.0 : self::finite($char === '*' ? $value * $right : $value / $right);
        }
        return $value;
    }

    private function power(): float
    {
        $value = $this->atom();
        if ($this->char() === '^') {
            $this->position++;
            $right = $this->power();
            return $this->validateOnly ? 1.0 : self::finite($value ** $right);
        }
        return $value;
    }

    private function atom(): float
    {
        if (++$this->depth > 64) {
            throw new InvalidArgumentException('Formula nesting is too deep.');
        }
        try {
            $char = $this->char();
            if ($char === '-') {
                $this->position++;
                return -$this->atom();
            }
            if ($char === '(') {
                $this->position++;
                $value = $this->sum();
                if ($this->char() !== ')') {
                    throw new InvalidArgumentException('Missing closing parenthesis.');
                }
                $this->position++;
                return $value;
            }
            if (preg_match('/^\d+(?:\.\d+)?/', substr($this->source, $this->position), $match) === 1) {
                $this->position += strlen($match[0]);
                return self::finite((float) $match[0]);
            }
            if (preg_match('/^[a-zA-Z_]\w*/', substr($this->source, $this->position), $match) !== 1) {
                throw new InvalidArgumentException('Cannot parse formula: ' . $this->source);
            }
            $name = $match[0];
            $this->position += strlen($name);
            if ($this->char() === '(') {
                if (!in_array($name, self::FUNCTIONS, true)) {
                    throw new InvalidArgumentException('Unknown function: ' . $name);
                }
                $this->position++;
                $args = [$this->sum()];
                while ($this->char() === ',') {
                    $this->position++;
                    $args[] = $this->sum();
                }
                if ($this->char() !== ')') {
                    throw new InvalidArgumentException('Missing closing parenthesis.');
                }
                $this->position++;
                if ($this->validateOnly) {
                    self::checkArity($name, count($args));
                    return 1.0;
                }
                return self::finite(self::call($name, $args));
            }
            if ($name === 'pi') {
                return M_PI;
            }
            if (!array_key_exists($name, $this->variables)) {
                throw new InvalidArgumentException('Missing parameter: ' . $name);
            }
            return self::finite((float) $this->variables[$name]);
        } finally {
            $this->depth--;
        }
    }

    /** @param list<float> $args */
    private static function call(string $name, array $args): float
    {
        self::checkArity($name, count($args));
        return match ($name) {
            'min' => min($args),
            'max' => max($args),
            'round' => floor($args[0] + 0.5),
            'floor' => floor($args[0]),
            'ceil' => ceil($args[0]),
            'abs' => abs($args[0]),
            'sqrt' => sqrt($args[0]),
            'sin' => sin(deg2rad($args[0])),
            'cos' => cos(deg2rad($args[0])),
            'step' => $args[0] > 0 ? 1.0 : 0.0,
            'ifz' => $args[0] > 0 ? $args[0] : $args[1],
            'tab' => self::tab($args),
            default => throw new InvalidArgumentException('Unknown function: ' . $name),
        };
    }

    private static function checkArity(string $name, int $count): void
    {
        if (($name === 'ifz' && $count !== 2)
            || ($name === 'tab' && ($count < 3 || $count % 2 !== 1))
            || (!in_array($name, ['min', 'max', 'ifz', 'tab'], true) && $count !== 1)
        ) {
            throw new InvalidArgumentException('Invalid argument count: ' . $name);
        }
    }

    /** @param list<float> $args */
    private static function tab(array $args): float
    {
        $count = count($args);
        for ($i = 3; $i < $count; $i += 2) {
            if ($args[$i] <= $args[$i - 2]) {
                throw new InvalidArgumentException('Table nodes must increase.');
            }
        }
        if ($args[0] <= $args[1]) {
            return $args[2];
        }
        for ($i = 3; $i < $count; $i += 2) {
            if ($args[0] <= $args[$i]) {
                return $args[$i - 1] + ($args[$i + 1] - $args[$i - 1]) * ($args[0] - $args[$i - 2]) / ($args[$i] - $args[$i - 2]);
            }
        }
        return $args[$count - 1];
    }
}
