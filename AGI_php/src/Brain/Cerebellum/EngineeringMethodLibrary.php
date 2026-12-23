<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

use InvalidArgumentException;
use Throwable;

/**
 * Method library selection and execution over explicit method rows.
 *
 * select(kind, path, text) matches plan kind, branch, goal stems and avoided
 * words, binds text quantities to method inputs by dimension and adjacent
 * hint words, checks preconditions and picks the lowest-cost complete method
 * (or the best partial one with missing inputs). run(choice) evaluates the
 * formula in base units, checks the optional range and converts to display
 * units. Methods, config, units and aliases are explicit data; no database is
 * opened and no knowledge is promoted automatically.
 */
final class EngineeringMethodLibrary
{
    public const FORMAT = 'ithink-method-library/1';

    /** @var list<array<string,mixed>> */
    private array $methodRows;

    /** @var array<string,mixed> */
    private array $config;

    /** @var list<array<string,mixed>> */
    private array $unitRows;

    /** @var list<array<string,mixed>> */
    private array $aliasRows;

    private QuantityExtractor $quantities;

    /** @var list<array<string,mixed>>|null */
    private ?array $methods = null;

    /**
     * @param list<array<string,mixed>> $methods rows of method-shaped data
     * @param array<string,mixed> $config assume_cost, near, digits
     * @param list<array<string,mixed>> $units
     * @param list<array<string,mixed>> $aliases
     */
    public function __construct(
        array $methods = [],
        array $config = [],
        array $units = [],
        array $aliases = [],
        ?QuantityExtractor $quantity = null
    ) {
        $this->methodRows = array_values($methods);
        $this->config = $config;
        $this->unitRows = array_values($units);
        $this->aliasRows = array_values($aliases);
        $this->quantities = $quantity ?? new QuantityExtractor($this->unitRows, $this->aliasRows);
    }

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function analyze(array $input): array
    {
        $allowed = [
            'operation', 'methods', 'config', 'units', 'aliases',
            'kind', 'path', 'text', 'choice', 'value', 'digits',
        ];
        foreach (array_keys($input) as $key) {
            if (!in_array($key, $allowed, true)) {
                throw new InvalidArgumentException('Unknown method library field: ' . $key . '.');
            }
        }
        $library = $this;
        if (array_key_exists('methods', $input)
            || array_key_exists('config', $input)
            || array_key_exists('units', $input)
            || array_key_exists('aliases', $input)
        ) {
            $methods = $input['methods'] ?? $this->methodRows;
            $config = $input['config'] ?? $this->config;
            $units = $input['units'] ?? $this->unitRows;
            $aliases = $input['aliases'] ?? $this->aliasRows;
            if (!is_array($methods) || !is_array($config) || !is_array($units) || !is_array($aliases)) {
                throw new InvalidArgumentException('methods, config, units and aliases must be arrays.');
            }
            $library = new self(array_values($methods), $config, array_values($units), array_values($aliases));
        }
        $operation = $input['operation'] ?? null;
        if (!is_string($operation) || !in_array($operation, ['methods', 'quantities', 'select', 'run', 'round'], true)) {
            throw new InvalidArgumentException('operation must be methods, quantities, select, run or round.');
        }
        $result = match ($operation) {
            'methods' => $library->methods(),
            'quantities' => $library->quantities($this->requireString($input, 'text')),
            'select' => $library->select(
                $this->requireString($input, 'kind'),
                $this->requireString($input, 'path'),
                $this->requireString($input, 'text')
            ),
            'run' => $library->run($this->requireChoice($input)),
            'round' => self::round(
                $this->requireNumber($input, 'value'),
                $this->optionalDigits($input)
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

    /**
     * All non-retired methods ordered by cost, then id.
     *
     * @return list<array<string,mixed>>
     */
    public function methods(): array
    {
        if ($this->methods !== null) {
            return $this->methods;
        }
        $rows = array_values(array_filter(
            $this->methodRows,
            static fn ($method) => is_array($method) && (string) ($method['status'] ?? '') !== 'retired'
        ));
        usort($rows, static function (array $a, array $b): int {
            return ((int) ($a['cost'] ?? 0) <=> (int) ($b['cost'] ?? 0))
                ?: strcmp((string) ($a['id'] ?? ''), (string) ($b['id'] ?? ''));
        });
        $this->methods = $rows;
        return $this->methods;
    }

    /**
     * @return list<array<string,mixed>>
     */
    public function quantities(string $text): array
    {
        return $this->quantities->extract($text);
    }

    /**
     * Select the best complete method or the best partial method.
     *
     * @return array{full: ?array<string,mixed>, partial: ?array<string,mixed>, considered: int}
     */
    public function select(string $kind, string $path, string $text): array
    {
        $low = mb_strtolower($text);
        $quantities = $this->quantities($text);
        $full = null;
        $partial = null;
        $considered = 0;
        foreach ($this->methods() as $method) {
            if (!self::listHas((string) ($method['kinds'] ?? ''), $kind)) {
                continue;
            }
            if (!self::branchOk((string) ($method['branch'] ?? ''), $path)) {
                continue;
            }
            if (!self::goalOk((string) ($method['goal'] ?? ''), $low)
                || self::anyWord((string) ($method['avoid'] ?? ''), $low)
            ) {
                continue;
            }
            $considered++;
            $choice = $this->assign($method, $quantities);
            if ($choice['need'] === [] && $this->condOk((string) ($method['cond'] ?? ''), $choice['vars'])) {
                if ($full === null
                    || $choice['cost'] < $full['cost']
                    || ($choice['cost'] === $full['cost'] && count($choice['inputs']) > count($full['inputs']))
                ) {
                    $full = $choice;
                }
            } elseif ($choice['need'] !== []
                && ($partial === null || count($choice['inputs']) > count($partial['inputs']))
            ) {
                $partial = $choice;
            }
        }
        return [
            'full' => $full,
            'partial' => $full === null ? $partial : null,
            'considered' => $considered,
        ];
    }

    /**
     * Calculate the selected method.
     *
     * @param array<string,mixed> $choice
     * @return array<string,mixed>
     */
    public function run(array $choice): array
    {
        $method = $choice['method'] ?? null;
        $vars = $choice['vars'] ?? null;
        $params = $choice['params'] ?? [];
        if (!is_array($method) || !is_array($vars) || !is_array($params)) {
            throw new InvalidArgumentException('choice requires method map, vars map and params list.');
        }
        if (!is_string($method['formula'] ?? null)) {
            throw new InvalidArgumentException('choice.method requires formula string.');
        }
        foreach ($params as $param) {
            if (!is_array($param) || !is_string($param['sym'] ?? null) || !array_key_exists('value', $param)) {
                throw new InvalidArgumentException('choice.params items require sym and value.');
            }
            $vars[$param['sym']] = $param['value'];
        }
        try {
            $value = ExpressionEvaluator::evaluate($method['formula'], $vars);
        } catch (Throwable $error) {
            return [
                'ok' => false,
                'error' => mb_substr($error->getMessage(), 0, 160),
            ];
        }
        $checkOk = true;
        $check = '';
        $checkRule = (string) ($method['check_rule'] ?? '');
        if (preg_match('/^range=([\d.eE+-]+)\.\.([\d.eE+-]+)$/', $checkRule, $range) === 1) {
            $checkOk = $value >= (float) $range[1] && $value <= (float) $range[2];
            $check = $range[1] . '..' . $range[2];
        }
        $shown = $value * (float) ($method['out_factor'] ?? 1);
        return [
            'ok' => true,
            'value_si' => $value,
            'value' => self::round($shown, (int) ($this->config['digits'] ?? 3)),
            'unit' => (string) ($method['out_unit'] ?? ''),
            'check_ok' => $checkOk,
            'check' => $check,
        ];
    }

    /**
     * Significant-digit rounding for display.
     */
    public static function round(float $value, int $digits = 3): float
    {
        if ($value == 0.0) {
            return 0.0;
        }
        $precision = $digits - (int) floor(log10(abs($value))) - 1;
        return round($value, max(0, $precision));
    }

    /**
     * Bind method inputs to text quantities.
     *
     * @param array<string,mixed> $method
     * @param list<array<string,mixed>> $quantities
     * @return array<string,mixed>
     */
    private function assign(array $method, array $quantities): array
    {
        $used = [];
        $vars = [];
        $inputs = [];
        $need = [];
        $near = (int) ($this->config['near'] ?? 40);
        foreach (self::items((string) ($method['inputs'] ?? '')) as $input) {
            [$sym, $unit, $words] = array_pad($input, 3, '');
            $reference = $unit === '' ? null : $this->quantities->unitOf($unit);
            $candidates = [];
            foreach ($quantities as $index => $quantity) {
                if (isset($used[$index])) {
                    continue;
                }
                if ($reference === null
                    ? $quantity['dim'] !== []
                    : !QuantityExtractor::sameDim($quantity['dim'], $reference['dim'])
                ) {
                    continue;
                }
                $score = 0;
                foreach (array_filter(array_map('trim', explode(',', $words))) as $word) {
                    $tail = mb_substr((string) $quantity['before'], -$near);
                    if ($word !== '' && preg_match('/(?:^|[^\p{L}])' . preg_quote($word, '/') . '/u', $tail) === 1) {
                        $score += 10 + mb_strrpos($tail, $word) / 10;
                    }
                }
                $candidates[] = [$score, -$index, $index];
            }
            if ($candidates === []) {
                $need[] = ['sym' => $sym, 'unit' => $unit, 'words' => $words];
                continue;
            }
            rsort($candidates);
            $chosen = $candidates[0][2];
            $used[$chosen] = true;
            $vars[$sym] = (float) $quantities[$chosen]['si'];
            $inputs[] = [
                'sym' => $sym,
                'value' => $quantities[$chosen]['value'],
                'unit' => $quantities[$chosen]['unit'],
                'si' => $quantities[$chosen]['si'],
            ];
        }
        $params = [];
        foreach (self::items((string) ($method['params'] ?? '')) as $param) {
            [$sym, $value, $unit, $note] = array_pad($param, 4, '');
            $params[] = [
                'sym' => $sym,
                'value' => (float) $value,
                'unit' => $unit,
                'note' => $note,
            ];
        }
        $cost = (int) ($method['cost'] ?? 1) + count($params) * (int) ($this->config['assume_cost'] ?? 2);
        return [
            'method' => $method,
            'vars' => $vars,
            'inputs' => $inputs,
            'params' => $params,
            'cost' => $cost,
            'need' => $need,
        ];
    }

    /**
     * @param array<string,mixed> $vars
     */
    private function condOk(string $condition, array $vars): bool
    {
        $condition = trim($condition);
        if ($condition === '') {
            return true;
        }
        if (preg_match('/^([A-Za-z_]\w*)\s*(>=|<=|>|<)\s*(.+)$/', $condition, $matches) !== 1) {
            return true;
        }
        try {
            $left = ExpressionEvaluator::evaluate($matches[1], $vars);
            $right = ExpressionEvaluator::evaluate($matches[3], $vars);
        } catch (Throwable) {
            return false;
        }
        return match ($matches[2]) {
            '>=' => $left >= $right,
            '<=' => $left <= $right,
            '>' => $left > $right,
            '<' => $left < $right,
        };
    }

    /**
     * "a=b=c|d=e=f" -> [[a,b,c],[d,e,f]].
     *
     * @return list<list<string>>
     */
    private static function items(string $value): array
    {
        $out = [];
        foreach (array_filter(array_map('trim', explode('|', $value))) as $item) {
            $out[] = array_map('trim', explode('=', $item, 4));
        }
        return $out;
    }

    private static function listHas(string $list, string $value): bool
    {
        $items = array_map('trim', explode('|', $list));
        return in_array('*', $items, true) || in_array($value, $items, true);
    }

    private static function branchOk(string $branch, string $path): bool
    {
        $branch = trim($branch);
        return $branch === '' || $branch === '*' || $path === $branch || str_starts_with($path . '/', $branch . '/');
    }

    private static function goalOk(string $goal, string $lowerText): bool
    {
        foreach (array_filter(array_map('trim', explode('|', $goal))) as $group) {
            $ok = true;
            foreach (array_filter(array_map('trim', explode('+', $group))) as $word) {
                if (mb_strpos($lowerText, $word) === false) {
                    $ok = false;
                    break;
                }
            }
            if ($ok) {
                return true;
            }
        }
        return false;
    }

    private static function anyWord(string $list, string $lowerText): bool
    {
        foreach (array_filter(array_map('trim', explode('|', $list))) as $word) {
            if (mb_strpos($lowerText, $word) !== false) {
                return true;
            }
        }
        return false;
    }

    /**
     * @param array<string,mixed> $input
     */
    private function requireString(array $input, string $field): string
    {
        $value = $input[$field] ?? null;
        if (!is_string($value)) {
            throw new InvalidArgumentException($field . ' must be a string.');
        }
        return $value;
    }

    /**
     * @param array<string,mixed> $input
     */
    private function requireNumber(array $input, string $field): float
    {
        $value = $input[$field] ?? null;
        if (!is_int($value) && !is_float($value)) {
            throw new InvalidArgumentException($field . ' must be a number.');
        }
        return (float) $value;
    }

    /**
     * @param array<string,mixed> $input
     */
    private function optionalDigits(array $input): int
    {
        $digits = $input['digits'] ?? 3;
        if (!is_int($digits) || $digits < 0) {
            throw new InvalidArgumentException('digits must be a non-negative integer.');
        }
        return $digits;
    }

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    private function requireChoice(array $input): array
    {
        $choice = $input['choice'] ?? null;
        if (!is_array($choice)) {
            throw new InvalidArgumentException('choice must be an object.');
        }
        return $choice;
    }
}
