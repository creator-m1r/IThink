<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

use InvalidArgumentException;
use Throwable;

/**
 * Determinization of an external method description into a checkable
 * calculation: formula extraction, symbol meanings, binding to explicit task
 * quantities or constants, numeric dimensional analysis, optional repair and
 * evaluation. All dictionaries (units, aliases, quantity words, symbol hints,
 * constants, base dimensions, config) are explicit data; no database is
 * opened and nothing is promoted automatically.
 */
final class EngineeringMethodDeterminizer
{
    public const FORMAT = 'ithink-method-determinizer/1';

    private const BASES = ['kg', 'm', 's', 'A', 'K'];
    private const FUNCS = ['sqrt', 'cbrt', 'sin', 'cos', 'min', 'max', 'abs', 'pi'];

    private QuantityExtractor $quantities;

    /** @var list<array<string,mixed>> */
    private array $quantityWords;

    /** @var array<string,string> */
    private array $symbolHints;

    /** @var list<array<string,mixed>> */
    private array $constants;

    /** @var array<string,string> */
    private array $unitDims;

    /** @var array<string,mixed> */
    private array $config;

    /** @var list<array<string,mixed>> */
    private array $unitRows;

    /** @var list<array<string,mixed>> */
    private array $aliasRows;

    /**
     * @param list<array<string,mixed>> $quantityWords rows {stem, unit, shown, factor}
     * @param array<string,string>|list<array<string,mixed>> $symbolHints map sym=>unit or rows {sym, unit}
     * @param list<array<string,mixed>> $constants rows {id, syms, words, value, unit, note_ru}
     * @param array<string,string>|list<array<string,mixed>> $unitDims map base=>dims or rows {base, dims}
     * @param array<string,mixed> $config config keys such as greek, where
     * @param list<array<string,mixed>> $units
     * @param list<array<string,mixed>> $aliases
     */
    public function __construct(
        array $quantityWords = [],
        array $symbolHints = [],
        array $constants = [],
        array $unitDims = [],
        array $config = [],
        array $units = [],
        array $aliases = [],
        ?QuantityExtractor $quantity = null
    ) {
        $this->quantityWords = array_values($quantityWords);
        $this->symbolHints = self::normalizeMap($symbolHints, 'sym', 'unit');
        $this->constants = array_values($constants);
        usort($this->constants, static fn ($a, $b) => strcmp((string) ($a['id'] ?? ''), (string) ($b['id'] ?? '')));
        $this->unitDims = self::normalizeMap($unitDims, 'base', 'dims');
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
            'operation', 'model_text', 'task_text', 'text', 'lhs', 'expr', 'value', 'digits',
            'quantity_words', 'symbol_hints', 'constants', 'unit_dims', 'config', 'units', 'aliases',
        ];
        foreach (array_keys($input) as $key) {
            if (!in_array($key, $allowed, true)) {
                throw new InvalidArgumentException('Unknown method determinizer field: ' . $key . '.');
            }
        }
        $determinizer = $this;
        if (array_key_exists('quantity_words', $input)
            || array_key_exists('symbol_hints', $input)
            || array_key_exists('constants', $input)
            || array_key_exists('unit_dims', $input)
            || array_key_exists('config', $input)
            || array_key_exists('units', $input)
            || array_key_exists('aliases', $input)
        ) {
            $quantityWords = $input['quantity_words'] ?? $this->quantityWords;
            $symbolHints = $input['symbol_hints'] ?? $this->symbolHints;
            $constants = $input['constants'] ?? $this->constants;
            $unitDims = $input['unit_dims'] ?? $this->unitDims;
            $config = $input['config'] ?? $this->config;
            $units = $input['units'] ?? $this->unitRows;
            $aliases = $input['aliases'] ?? $this->aliasRows;
            if (!is_array($quantityWords) || !is_array($symbolHints) || !is_array($constants)
                || !is_array($unitDims) || !is_array($config) || !is_array($units) || !is_array($aliases)
            ) {
                throw new InvalidArgumentException('Determinizer data overrides must be arrays.');
            }
            $determinizer = new self(
                array_values($quantityWords),
                $symbolHints,
                array_values($constants),
                $unitDims,
                $config,
                array_values($units),
                array_values($aliases)
            );
        }
        $operation = $input['operation'] ?? null;
        if (!is_string($operation) || !in_array(
            $operation,
            ['run', 'equations', 'normalize', 'meanings', 'pretty', 'round'],
            true
        )) {
            throw new InvalidArgumentException('operation must be run, equations, normalize, meanings, pretty or round.');
        }
        $result = match ($operation) {
            'run' => $determinizer->run(
                $this->requireString($input, 'model_text'),
                $this->requireString($input, 'task_text')
            ),
            'equations' => $determinizer->equations($this->requireString($input, 'text')),
            'normalize' => $determinizer->normalize($this->requireString($input, 'text')),
            'meanings' => $determinizer->meanings($this->requireString($input, 'text')),
            'pretty' => $determinizer->pretty(
                $this->requireString($input, 'lhs'),
                $this->requireString($input, 'expr')
            ),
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
     * Determinize a method from model text for a task.
     *
     * @return array<string,mixed>
     */
    public function run(string $modelText, string $taskText): array
    {
        $equations = $this->equations($modelText);
        if ($equations === []) {
            return ['ok' => false, 'reason' => 'no_formula'];
        }
        $meanings = $this->meanings($modelText);
        $quantities = $this->quantities->extract($taskText);
        $last = ['ok' => false, 'reason' => 'no_binding'];
        $want = $this->expect('', '', $taskText);
        usort($equations, function (array $a, array $b) use ($meanings, $want): int {
            $da = $this->expect($meanings[$a['lhs']] ?? '', $a['lhs'], '');
            $db = $this->expect($meanings[$b['lhs']] ?? '', $b['lhs'], '');
            $ma = $want !== null && $da !== null && $da['dims'] == $want['dims'];
            $mb = $want !== null && $db !== null && $db['dims'] == $want['dims'];
            return (int) $mb <=> (int) $ma;
        });
        $map = [];
        foreach ($equations as $equation) {
            if (!isset($map[$equation['lhs']])) {
                $map[$equation['lhs']] = $equation['rhs'];
            }
        }
        foreach ($equations as $equation) {
            $equation['rhs'] = $this->chain($equation, $map, $meanings, $quantities);
            $result = $this->tryEquation($equation, $meanings, $quantities, $taskText);
            if (!empty($result['ok'])) {
                return $result;
            }
            if (($result['reason'] ?? '') !== 'no_binding' || ($last['reason'] ?? '') === 'no_binding') {
                $last = $result;
            }
        }
        return $last;
    }

    /**
     * Formula chain of an answer: a symbol absent from task quantities and
     * constants but defined by another equation of the same answer is
     * substituted; a cycle is not substituted.
     *
     * @param array<string,string> $meanings
     * @param list<array<string,mixed>> $quantities
     * @param array<string,string> $map
     */
    private function chain(array $equation, array $map, array $meanings, array $quantities): string
    {
        $rhs = $equation['rhs'];
        for ($round = 0; $round < 4; $round++) {
            $changed = false;
            foreach (ExpressionEvaluator::names($rhs) as $sym) {
                if ($sym === $equation['lhs'] || !isset($map[$sym]) || $this->bindable($sym, $meanings, $quantities)) {
                    continue;
                }
                if (in_array($equation['lhs'], ExpressionEvaluator::names($map[$sym]), true)) {
                    continue;
                }
                $rhs = (string) preg_replace(
                    '/(?<![A-Za-z0-9_])' . preg_quote($sym, '/') . '(?![A-Za-z0-9_])/',
                    '(' . $map[$sym] . ')',
                    $rhs
                );
                $changed = true;
            }
            if (!$changed) {
                break;
            }
        }
        return $rhs;
    }

    /**
     * @param array<string,string> $meanings
     * @param list<array<string,mixed>> $quantities
     */
    private function bindable(string $sym, array $meanings, array $quantities): bool
    {
        $want = $this->expect($meanings[$sym] ?? '', $sym, '');
        if ($want !== null) {
            foreach ($quantities as $quantity) {
                $dims = $this->siDims($quantity['dim']);
                if ($dims !== null && $dims == $want['dims']) {
                    return true;
                }
            }
        }
        return $this->constant($sym, $meanings[$sym] ?? '') !== null;
    }

    /** Human-readable formula: middle dot, pi, Greek letters, roots instead of powers. */
    public function pretty(string $lhs, string $expr): string
    {
        $expression = $expr;
        for ($i = 0; $i < 4 && preg_match('/^\((.*)\)$/s', $expression, $match) && self::balanced($match[1]); $i++) {
            $expression = $match[1];
        }
        if (preg_match('/^\((.*)\)\^\(1\/([23])\)$/s', $expression, $match) && self::balanced($match[1])) {
            $inner = $match[1];
            for ($i = 0; $i < 4 && preg_match('/^\((.*)\)$/s', $inner, $innerMatch) && self::balanced($innerMatch[1]); $i++) {
                $inner = $innerMatch[1];
            }
            $expression = ($match[2] === '3' ? '∛' : '√') . '(' . $inner . ')';
        }
        $back = array_flip($this->greek());
        $expression = (string) preg_replace_callback(
            '/(?<![A-Za-z])([A-Za-z]+)(?![A-Za-z])/',
            static fn ($m) => $m[1] === 'pi' ? 'π' : ($back[$m[1]] ?? $m[1]),
            $expression
        );
        $left = $back[$lhs] ?? $lhs;
        return $left . ' = ' . str_replace(['*', '/'], ['·', ' / '], $expression);
    }

    /**
     * Equalities of the text: [{lhs, rhs, src}].
     *
     * @return list<array{lhs: string, rhs: string, src: string}>
     */
    public function equations(string $text): array
    {
        $segments = [];
        if (preg_match_all('/\$\$?(.+?)\$\$?|\\\\\((.+?)\\\\\)|\\\\\[(.+?)\\\\\]/su', $text, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $segments[] = trim((string) ($match[1] ?: ($match[2] ?? '') ?: ($match[3] ?? '')));
            }
        }
        $withoutInline = preg_replace('/\$[^$]*\$/u', ' ', $text);
        foreach (preg_split('/\n+/u', is_string($withoutInline) ? $withoutInline : $text) ?: [] as $line) {
            if (!preg_match_all(
                '/([A-Za-zΑ-Ωα-ω\[\]_{}]{1,8})\s*(=|≥|≤|≈)\s*([^\p{Cyrillic}]+)/u',
                $line,
                $lineMatches,
                PREG_SET_ORDER
            )) {
                continue;
            }
            foreach ($lineMatches as $match) {
                $segments[] = trim($match[1] . ' = ' . rtrim(trim($match[3]), ' ,;.:'));
            }
        }
        $out = [];
        foreach ($segments as $source) {
            $normalized = $this->normalize($source);
            if (!preg_match('/^\s*([A-Za-z]\w*)\s*(?:=|>=|<=)\s*(.+)$/u', $normalized, $match)) {
                continue;
            }
            $rhs = trim((string) preg_replace('/\s*(?:=|>=|<=).*$/u', '', $match[2]));
            $rhs = trim($rhs, " .,;");
            if ($rhs === '' || !preg_match('/[A-Za-z]/', $rhs)) {
                continue;
            }
            try {
                ExpressionEvaluator::validate($rhs, ExpressionEvaluator::names($rhs));
            } catch (Throwable) {
                continue;
            }
            $src = trim((string) preg_replace('/\s+/u', ' ', $source));
            $out[] = ['lhs' => $match[1], 'rhs' => $rhs, 'src' => $src];
        }
        return $out;
    }

    /** Formula notation to evaluator expression: LaTeX and signs, Greek names, implicit multiplication. */
    public function normalize(string $source): string
    {
        $s = str_replace(['\\left', '\\right', '\\,', '\\;', '\\!', '\\displaystyle'], '', $source);
        $s = str_replace(['≥', '≤', '≈'], ['>=', '<=', '='], $s);
        foreach ($this->greek() as $glyph => $name) {
            $s = str_replace([$glyph, '\\' . $name], ' ' . $name . ' ', $s);
        }
        $s = str_replace(['\\pi', 'π'], ' pi ', $s);
        $s = str_replace(['\\cdot', '\\times', '·', '×', '∙', '⋅'], '*', $s);
        for ($i = 0; $i < 12; $i++) {
            $previous = $s;
            $s = (string) preg_replace('/\\\\d?frac\s*\{([^{}]*)\}\s*\{([^{}]*)\}/u', '(($1)/($2))', $s);
            $s = (string) preg_replace('/\\\\sqrt\s*\[\s*(\d+)\s*\]\s*\{([^{}]*)\}/u', '(($2)^(1/$1))', $s);
            $s = (string) preg_replace('/\\\\sqrt\s*\{([^{}]*)\}/u', '(($1)^(1/2))', $s);
            if ($s === $previous) {
                break;
            }
        }
        $s = (string) preg_replace('/∛\s*\(/u', 'cbrt(', $s);
        $s = (string) preg_replace('/√\s*\(/u', 'sqrt(', $s);
        $s = (string) preg_replace('/∛\s*([A-Za-z0-9]+)/u', 'cbrt($1)', $s);
        $s = (string) preg_replace('/√\s*([A-Za-z0-9]+)/u', 'sqrt($1)', $s);
        $s = (string) preg_replace('/_\{[^{}]*\}|_[\p{L}\d]+/u', '', $s);
        $s = str_replace(['[', ']', '{', '}'], ['', '', '(', ')'], $s);
        $s = str_replace(['²', '³', '**', ','], ['^2', '^3', '^', '.'], $s);
        $s = (string) preg_replace('/[\p{Cyrillic}]+/u', ' ', $s);
        $s = (string) preg_replace('/[^A-Za-z0-9.+\-*\/^()=<>\s]/u', ' ', $s);
        return $this->implicit($s);
    }

    /** Tokenization and explicit multiplication between adjacent operands. */
    private function implicit(string $source): string
    {
        $names = array_merge(self::FUNCS, array_values($this->greek()));
        usort($names, static fn ($a, $b) => strlen($b) <=> strlen($a));
        $tokens = [];
        $i = 0;
        $length = strlen($source);
        while ($i < $length) {
            $char = $source[$i];
            if (ctype_space($char)) {
                $i++;
                continue;
            }
            if (ctype_digit($char) || ($char === '.' && $i + 1 < $length && ctype_digit($source[$i + 1]))) {
                preg_match('/\d*\.?\d+(?:[eE][+-]?\d+)?/A', $source, $match, 0, $i);
                $tokens[] = ['num', $match[0]];
                $i += strlen($match[0]);
                continue;
            }
            if (ctype_alpha($char)) {
                $hit = null;
                foreach ($names as $name) {
                    if (substr_compare($source, $name, $i, strlen($name)) === 0) {
                        $hit = $name;
                        break;
                    }
                }
                if ($hit === null) {
                    preg_match('/[A-Za-z]\d*/A', $source, $match, 0, $i);
                    $hit = $match[0];
                }
                $tokens[] = [in_array($hit, self::FUNCS, true) && $hit !== 'pi' ? 'fn' : 'id', $hit];
                $i += strlen($hit);
                continue;
            }
            if (in_array($char, ['>', '<'], true) && ($source[$i + 1] ?? '') === '=') {
                $tokens[] = ['op', $char . '='];
                $i += 2;
                continue;
            }
            $tokens[] = [$char === '(' ? 'lp' : ($char === ')' ? 'rp' : 'op'), $char];
            $i++;
        }
        $out = '';
        $previous = null;
        foreach ($tokens as [$type, $value]) {
            if ($previous !== null
                && in_array($previous, ['num', 'id', 'rp'], true)
                && in_array($type, ['num', 'id', 'lp', 'fn'], true)
            ) {
                $out .= '*';
            }
            $out .= $value;
            $previous = $type;
        }
        while (($position = strpos($out, 'cbrt(')) !== false) {
            $depth = 0;
            $j = $position + 4;
            for (; $j < strlen($out); $j++) {
                if ($out[$j] === '(') {
                    $depth++;
                } elseif ($out[$j] === ')') {
                    $depth--;
                    if ($depth === 0) {
                        break;
                    }
                }
            }
            $inner = substr($out, $position + 5, $j - $position - 5);
            $out = substr($out, 0, $position) . '((' . $inner . ')^(1/3))' . substr($out, $j + 1);
        }
        return $out;
    }

    /**
     * Symbol explanations: "where d — diameter, M — torque".
     *
     * @return array<string,string>
     */
    public function meanings(string $text): array
    {
        $out = [];
        $where = $this->word('where', 'where');
        $position = mb_stripos($text, $where);
        $tail = $position === false ? $text : mb_substr($text, $position + mb_strlen($where));
        foreach (preg_split('/[,;]\s*|\.\s+|\n+/u', $tail) ?: [] as $part) {
            if (!preg_match('/^\s*\$?\s*([^\s—–-][^—–=]{0,14}?)\s*\$?\s*[—–-]\s*(.{3,120})$/u', $part, $match)) {
                continue;
            }
            $sym = trim($this->normalize($match[1]));
            if (!preg_match('/^[A-Za-z]\w*$/', $sym)) {
                continue;
            }
            $out[$sym] = mb_strtolower(trim($match[2]));
        }
        return $out;
    }

    /**
     * @param array<string,string> $meanings
     * @param list<array<string,mixed>> $quantities
     * @return array<string,mixed>
     */
    private function tryEquation(array $equation, array $meanings, array $quantities, string $taskText): array
    {
        $lhs = $equation['lhs'];
        $rhs = $equation['rhs'];
        $target = $this->expect($meanings[$lhs] ?? '', $lhs, $taskText);
        $vars = [];
        $dims = [];
        $inputs = [];
        $params = [];
        $need = [];
        $used = [];
        foreach (ExpressionEvaluator::names($rhs) as $sym) {
            $desc = $meanings[$sym] ?? '';
            $want = $this->expect($desc, $sym, '');
            $hit = null;
            $best = -1;
            foreach ($quantities as $index => $quantity) {
                if (isset($used[$index]) || $want === null) {
                    continue;
                }
                $quantityDims = $this->siDims($quantity['dim']);
                if ($quantityDims === null || $quantityDims != $want['dims']) {
                    continue;
                }
                $score = $want['stem'] !== '' && str_contains((string) $quantity['before'], $want['stem']) ? 10 : 0;
                if ($score > $best) {
                    $best = $score;
                    $hit = $index;
                }
            }
            if ($hit !== null) {
                $used[$hit] = true;
                $vars[$sym] = (float) $quantities[$hit]['si'];
                $dims[$sym] = $want['dims'];
                $inputs[] = [
                    'sym' => $sym,
                    'value' => $quantities[$hit]['value'],
                    'unit' => $quantities[$hit]['unit'],
                    'si' => $quantities[$hit]['si'],
                ];
                continue;
            }
            $constant = $this->constant($sym, $desc);
            if ($constant !== null) {
                $vars[$sym] = (float) $constant['value'];
                $dims[$sym] = $this->unitDims((string) $constant['unit']) ?? [];
                $params[] = [
                    'sym' => $sym,
                    'value' => (float) $constant['value'],
                    'unit' => (string) $constant['unit'],
                    'note' => (string) $constant['note_ru'],
                ];
                continue;
            }
            $need[] = ['sym' => $sym, 'unit' => $want['unit'] ?? '', 'words' => $want['stem'] ?? $desc];
        }
        if ($need !== []) {
            return [
                'ok' => false,
                'reason' => 'no_binding',
                'lhs' => $lhs,
                'need' => $need,
                'formula_src' => $equation['src'],
            ];
        }
        try {
            $value0 = ExpressionEvaluator::evaluate($rhs, $vars);
        } catch (Throwable) {
            return ['ok' => false, 'reason' => 'eval', 'formula_src' => $equation['src']];
        }
        $repaired = false;
        $got = $this->resultDims($rhs, $vars, $dims);
        $ok = $target === null || $got === null || $got == $target['dims'];
        if (!$ok && $target !== null && ($fix = $this->repair($rhs, $vars, $dims, $target['dims'])) !== null) {
            $rhs = $fix;
            $repaired = true;
            $ok = true;
            $value0 = ExpressionEvaluator::evaluate($rhs, $vars);
        }
        if (!$ok) {
            return [
                'ok' => false,
                'reason' => 'dims',
                'lhs' => $lhs,
                'formula_src' => $equation['src'],
                'got' => $got,
                'want' => $target['dims'] ?? null,
            ];
        }
        $shown = $target['shown'] ?? '';
        $factor = (float) ($target['factor'] ?? 1);
        return [
            'ok' => true,
            'lhs' => $lhs,
            'expr' => $rhs,
            'formula_src' => $equation['src'],
            'formula_ru' => $this->pretty($lhs, $rhs),
            'inputs' => $inputs,
            'params' => $params,
            'need' => [],
            'value_si' => $value0,
            'value' => self::round($value0 * $factor),
            'unit' => $shown,
            'dims_ok' => $target !== null && $got !== null,
            'repaired' => $repaired,
        ];
    }

    /**
     * Repair a root degree by dimension: rhs is (X)^(1/k) or X; if
     * dimension(X) = target·n then (X)^(1/n).
     *
     * @param array<string,float|int> $vars
     * @param array<string,array<string,float|int>> $dims
     * @param array<string,float|int> $target
     */
    private function repair(string $rhs, array $vars, array $dims, array $target): ?string
    {
        $inner = $rhs;
        if (preg_match('/^\((.*)\)$/s', $inner, $match) && self::balanced($match[1])) {
            $inner = $match[1];
        }
        if (preg_match('/^\((.*)\)\^\(1\/\d+\)$/s', $inner, $match) && self::balanced($match[1])) {
            $inner = $match[1];
        }
        $innerDims = $this->resultDims($inner, $vars, $dims);
        if ($innerDims === null) {
            return null;
        }
        foreach ([1, 2, 3, 4] as $n) {
            $scaled = [];
            foreach (self::BASES as $base) {
                $scaled[$base] = ($target[$base] ?? 0) * $n;
            }
            if (self::eqDims($scaled, $innerDims)) {
                return $n === 1 ? '(' . $inner . ')' : '((' . $inner . ')^(1/' . $n . '))';
            }
        }
        return null;
    }

    /**
     * Result dimension numerically: scale each base unit by 10 and read the
     * exponent from the result ratio.
     *
     * @param array<string,float|int> $vars
     * @param array<string,array<string,float|int>> $dims
     * @return array<string,float>|null
     */
    private function resultDims(string $expr, array $vars, array $dims): ?array
    {
        try {
            $value0 = ExpressionEvaluator::evaluate($expr, $vars);
        } catch (Throwable) {
            return null;
        }
        if ($value0 == 0.0) {
            return null;
        }
        $out = [];
        foreach (self::BASES as $base) {
            $scaled = $vars;
            foreach ($vars as $key => $value) {
                $scaled[$key] = $value * (10 ** ($dims[$key][$base] ?? 0));
            }
            try {
                $value1 = ExpressionEvaluator::evaluate($expr, $scaled);
            } catch (Throwable) {
                return null;
            }
            if ($value1 == 0.0 || ($value1 > 0) !== ($value0 > 0)) {
                return null;
            }
            $exponent = log10(abs($value1 / $value0));
            $out[$base] = round($exponent * 6) / 6;
        }
        return array_filter($out, static fn ($exponent) => abs($exponent) > 1e-9);
    }

    /**
     * Expected quantity of a symbol: first by description words, then by
     * task words, then by the symbol hint table.
     *
     * @return array{dims: array<string,float>, unit: string, stem: string, shown: string, factor: float}|null
     */
    private function expect(string $desc, string $sym, string $taskText): ?array
    {
        $words = $this->quantityWords;
        foreach ([$desc, mb_strtolower($taskText)] as $text) {
            if ($text === '') {
                continue;
            }
            $bestPosition = PHP_INT_MAX;
            $best = null;
            foreach ($words as $word) {
                $position = mb_strpos($text, (string) $word['stem']);
                if ($position !== false && $position < $bestPosition) {
                    $bestPosition = $position;
                    $best = $word;
                }
            }
            if ($best !== null && ($dims = $this->unitDims((string) $best['unit'])) !== null) {
                return [
                    'dims' => $dims,
                    'unit' => (string) $best['unit'],
                    'stem' => (string) $best['stem'],
                    'shown' => (string) $best['shown'],
                    'factor' => (float) $best['factor'],
                ];
            }
        }
        $hint = $this->symbolHints[$sym] ?? null;
        if ($hint !== null && ($dims = $this->unitDims($hint)) !== null) {
            return ['dims' => $dims, 'unit' => $hint, 'stem' => '', 'shown' => $hint, 'factor' => 1.0];
        }
        return null;
    }

    /**
     * Constant by symbol or by description words.
     *
     * @return array<string,mixed>|null
     */
    private function constant(string $sym, string $desc): ?array
    {
        foreach ($this->constants as $constant) {
            $symbols = array_map('trim', explode('|', (string) ($constant['syms'] ?? '')));
            if (in_array($sym, $symbols, true)) {
                return $constant;
            }
        }
        if ($desc === '') {
            return null;
        }
        foreach ($this->constants as $constant) {
            foreach (array_filter(array_map('trim', explode('|', (string) ($constant['words'] ?? '')))) as $word) {
                $all = true;
                foreach (explode('+', $word) as $part) {
                    if (mb_strpos($desc, trim($part)) === false) {
                        $all = false;
                        break;
                    }
                }
                if ($all) {
                    return $constant;
                }
            }
        }
        return null;
    }

    /**
     * Dimension of a unit record in base SI units.
     *
     * @return array<string,float>|null
     */
    private function unitDims(string $unit): ?array
    {
        if ($unit === '') {
            return [];
        }
        $direct = $this->unitDims[$unit] ?? null;
        if ($direct !== null) {
            return self::parseDims($direct);
        }
        $parsed = $this->quantities->unitOf($unit);
        return $parsed === null ? null : $this->siDims($parsed['dim']);
    }

    /**
     * @param array<string,int|float> $baseDims
     * @return array<string,float>|null
     */
    private function siDims(array $baseDims): ?array
    {
        $out = [];
        foreach ($baseDims as $base => $exponent) {
            $dims = $this->unitDims[(string) $base] ?? null;
            if ($dims === null) {
                return null;
            }
            foreach (self::parseDims($dims) as $baseName => $power) {
                $out[$baseName] = ($out[$baseName] ?? 0) + $power * $exponent;
            }
        }
        return array_filter($out, static fn ($exponent) => abs($exponent) > 1e-9);
    }

    /** @return array<string,float> */
    private static function parseDims(string $dims): array
    {
        $out = [];
        foreach (array_filter(array_map('trim', explode(',', $dims))) as $part) {
            [$base, $exponent] = array_pad(explode('=', $part, 2), 2, '0');
            $out[trim($base)] = (float) $exponent;
        }
        return array_filter($out, static fn ($exponent) => abs($exponent) > 1e-9);
    }

    /**
     * @param array<string,float|int> $a
     * @param array<string,float|int> $b
     */
    private static function eqDims(array $a, array $b): bool
    {
        foreach (self::BASES as $base) {
            if (abs(($a[$base] ?? 0) - ($b[$base] ?? 0)) > 1e-6) {
                return false;
            }
        }
        return true;
    }

    private static function balanced(string $source): bool
    {
        $depth = 0;
        for ($i = 0, $length = strlen($source); $i < $length; $i++) {
            if ($source[$i] === '(') {
                $depth++;
            } elseif ($source[$i] === ')' && --$depth < 0) {
                return false;
            }
        }
        return $depth === 0;
    }

    /** Significant-digit rounding for display. */
    public static function round(float $value, int $digits = 3): float
    {
        if ($value == 0.0) {
            return 0.0;
        }
        return round($value, max(0, $digits - (int) floor(log10(abs($value))) - 1));
    }

    /** @return array<string,string> */
    private function greek(): array
    {
        $out = [];
        foreach (array_filter(array_map('trim', explode('|', $this->word('greek', '')))) as $pair) {
            [$glyph, $name] = array_pad(explode('=', $pair, 2), 2, '');
            if ($glyph !== '' && $name !== '') {
                $out[$glyph] = $name;
            }
        }
        return $out;
    }

    public function word(string $key, string $fallback): string
    {
        $value = $this->config[$key] ?? null;
        return is_string($value) ? $value : $fallback;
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
     * Accept either an associative map or rows with key/value columns.
     *
     * @param array<string,string>|list<array<string,mixed>> $value
     * @return array<string,string>
     */
    private static function normalizeMap(array $value, string $keyField, string $valueField): array
    {
        $out = [];
        foreach ($value as $key => $item) {
            if (is_array($item)) {
                $k = $item[$keyField] ?? null;
                $v = $item[$valueField] ?? null;
                if (!is_string($k) || !is_string($v)) {
                    throw new InvalidArgumentException($keyField . ' and ' . $valueField . ' must be strings.');
                }
                $out[$k] = $v;
            } elseif (is_string($key) && is_string($item)) {
                $out[$key] = $item;
            } else {
                throw new InvalidArgumentException('Map entries must be strings.');
            }
        }
        return $out;
    }
}
