<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\TemporalLobe;

use InvalidArgumentException;

/** Passive parser for a narrow UPDATE grammar; never evaluates or applies the operation. */
final class SqlUpdateStatementParser
{
    private array $tokens = [];
    private int $cursor = 0;
    private bool $backslashEscapes = false;

    public function parse(array $statement, bool $backslashEscapes = false): array
    {
        foreach (['ordinal', 'text', 'byte_start', 'byte_end', 'start_line', 'start_column', 'end_line', 'end_column'] as $field) {
            if (!array_key_exists($field, $statement)) {
                throw new InvalidArgumentException('INVALID_STATEMENT_DESCRIPTOR: missing ' . $field);
            }
        }
        $this->backslashEscapes = $backslashEscapes;
        $this->tokens = $this->tokenize((string) $statement['text']);
        $this->cursor = 0;

        $this->expectWord('UPDATE');
        $table = $this->parseQualifiedIdentifier();
        $this->expectWord('SET');

        $assignments = [];
        $seen = [];
        do {
            $column = $this->parseQualifiedIdentifier();
            $key = strtolower($column);
            if (isset($seen[$key])) {
                throw new InvalidArgumentException('DUPLICATE_ASSIGNMENT: ' . $column);
            }
            $seen[$key] = true;
            $this->expectSymbol('=');
            $assignments[] = [
                'assignment_ordinal' => count($assignments) + 1,
                'column' => $column,
                'value' => $this->parseScalar(),
            ];
            if (!$this->acceptSymbol(',')) {
                break;
            }
        } while (true);

        if ($assignments === []) {
            throw new InvalidArgumentException('EMPTY_ASSIGNMENT_LIST.');
        }
        $this->expectWord('WHERE');
        $predicateTerms = [$this->parsePredicateTerm()];
        while ($this->acceptWord('AND')) {
            $predicateTerms[] = $this->parsePredicateTerm();
        }
        $predicate = count($predicateTerms) === 1
            ? $predicateTerms[0]
            : ['node' => 'AND', 'terms' => $predicateTerms];

        $this->acceptSymbol(';');
        if ($this->peek() !== null) {
            throw new InvalidArgumentException('UNSUPPORTED_TRAILING_SYNTAX.');
        }

        return [
            'parse_status' => 'PARSED_OPERATION_CANDIDATE',
            'statement_kind' => 'UPDATE',
            'operation_kind' => 'ROW_UPDATE',
            'source_table' => $table,
            'assignments' => $assignments,
            'predicate' => $predicate,
            'predicate_status' => 'STRUCTURALLY_PARSED_NOT_EVALUATED',
            'pre_update_state' => ['state_status' => 'UNKNOWN_NOT_RECONSTRUCTED', 'rows' => null],
            'post_update_state' => ['state_status' => 'NOT_COMPUTED', 'rows' => null],
            'source_span' => [
                'statement_ordinal' => (int) $statement['ordinal'],
                'byte_start' => (int) $statement['byte_start'],
                'byte_end' => (int) $statement['byte_end'],
                'start_line' => (int) $statement['start_line'],
                'start_column' => (int) $statement['start_column'],
                'end_line' => (int) $statement['end_line'],
                'end_column' => (int) $statement['end_column'],
            ],
            'original_statement_sha256' => hash('sha256', (string) $statement['text']),
            'parser_version' => 'unified-sql-update-parser/1',
            'admission_status' => 'OPERATION_CANDIDATE',
            'execution_status' => 'NOT_EXECUTABLE',
            'review_required' => true,
        ];
    }

    private function parsePredicateTerm(): array
    {
        $column = $this->parseQualifiedIdentifier();
        if ($this->acceptSymbol('=')) {
            return ['node' => 'COMPARISON', 'column' => $column, 'operator' => '=', 'value' => $this->parseScalar()];
        }
        if ($this->acceptWord('IS')) {
            $negated = $this->acceptWord('NOT');
            $this->expectWord('NULL');
            return ['node' => 'NULL_TEST', 'column' => $column, 'operator' => $negated ? 'IS_NOT_NULL' : 'IS_NULL'];
        }
        throw new InvalidArgumentException('UNSUPPORTED_PREDICATE: equality and IS [NOT] NULL joined by AND only.');
    }

    private function parseScalar(): array
    {
        $token = $this->take();
        if ($token === null) {
            throw new InvalidArgumentException('UNEXPECTED_END: expected scalar literal.');
        }
        if ($token['type'] === 'string') {
            return ['type' => 'string', 'value' => $token['value'], 'raw' => $token['raw']];
        }
        if ($token['type'] === 'number') {
            $integer = preg_match('/^[+-]?[0-9]+$/D', $token['value']) === 1;
            return ['type' => $integer ? 'integer' : 'decimal', 'value' => $token['value'], 'raw' => $token['raw']];
        }
        if ($token['type'] === 'word' && strtoupper($token['value']) === 'NULL') {
            return ['type' => 'null', 'value' => null, 'raw' => $token['raw']];
        }
        throw new InvalidArgumentException('UNSUPPORTED_EXPRESSION: only string, numeric and NULL literals are supported.');
    }

    private function parseQualifiedIdentifier(): string
    {
        $parts = [$this->expectIdentifier()];
        while ($this->acceptSymbol('.')) {
            $parts[] = $this->expectIdentifier();
        }
        return implode('.', $parts);
    }

    private function tokenize(string $sql): array
    {
        if (preg_match('//u', $sql) !== 1) {
            throw new InvalidArgumentException('INVALID_UTF8.');
        }
        $tokens = [];
        $length = strlen($sql);
        $offset = 0;
        while ($offset < $length) {
            $char = $sql[$offset];
            $next = $sql[$offset + 1] ?? '';
            if (ctype_space($char)) {
                $offset++;
                continue;
            }
            if ($char === '-' && $next === '-') {
                $offset += 2;
                while ($offset < $length && $sql[$offset] !== "\n" && $sql[$offset] !== "\r") {
                    $offset++;
                }
                continue;
            }
            if ($char === '#') {
                while ($offset < $length && $sql[$offset] !== "\n" && $sql[$offset] !== "\r") {
                    $offset++;
                }
                continue;
            }
            if ($char === '/' && $next === '*') {
                $end = strpos($sql, '*/', $offset + 2);
                if ($end === false) {
                    throw new InvalidArgumentException('UNTERMINATED_COMMENT.');
                }
                $offset = $end + 2;
                continue;
            }
            if (str_contains('(),.;=', $char)) {
                $tokens[] = ['type' => 'symbol', 'value' => $char, 'raw' => $char];
                $offset++;
                continue;
            }
            if ($char === "'") {
                $start = $offset++;
                $decoded = '';
                $closed = false;
                while ($offset < $length) {
                    $current = $sql[$offset];
                    $following = $sql[$offset + 1] ?? '';
                    if ($this->backslashEscapes && $current === chr(92) && $following !== '') {
                        $decoded .= $following;
                        $offset += 2;
                        continue;
                    }
                    if ($current === "'") {
                        if ($following === "'") {
                            $decoded .= "'";
                            $offset += 2;
                            continue;
                        }
                        $offset++;
                        $closed = true;
                        break;
                    }
                    $decoded .= $current;
                    $offset++;
                }
                if (!$closed) {
                    throw new InvalidArgumentException('UNTERMINATED_STRING.');
                }
                $tokens[] = ['type' => 'string', 'value' => $decoded, 'raw' => substr($sql, $start, $offset - $start)];
                continue;
            }
            if ($char === chr(96) || $char === '"') {
                $quote = $char;
                $start = $offset++;
                $decoded = '';
                $closed = false;
                while ($offset < $length) {
                    $current = $sql[$offset];
                    $following = $sql[$offset + 1] ?? '';
                    if ($current === $quote) {
                        if ($following === $quote) {
                            $decoded .= $quote;
                            $offset += 2;
                            continue;
                        }
                        $offset++;
                        $closed = true;
                        break;
                    }
                    $decoded .= $current;
                    $offset++;
                }
                if (!$closed) {
                    throw new InvalidArgumentException('UNTERMINATED_IDENTIFIER.');
                }
                $tokens[] = ['type' => 'identifier', 'value' => $decoded, 'raw' => substr($sql, $start, $offset - $start)];
                continue;
            }
            if (preg_match('/\G[+-]?(?:[0-9]+(?:\.[0-9]*)?|\.[0-9]+)(?:[eE][+-]?[0-9]+)?/', $sql, $match, 0, $offset) === 1) {
                $raw = $match[0];
                $tokens[] = ['type' => 'number', 'value' => $raw, 'raw' => $raw];
                $offset += strlen($raw);
                continue;
            }
            if (preg_match('/\G[A-Za-z_][A-Za-z0-9_$]*/', $sql, $match, 0, $offset) === 1) {
                $raw = $match[0];
                $tokens[] = ['type' => 'word', 'value' => $raw, 'raw' => $raw];
                $offset += strlen($raw);
                continue;
            }
            throw new InvalidArgumentException('UNSUPPORTED_TOKEN at byte ' . $offset . '.');
        }
        return $tokens;
    }

    private function expectWord(string $expected): void
    {
        $token = $this->take();
        if ($token === null || $token['type'] !== 'word' || strtoupper($token['value']) !== $expected) {
            throw new InvalidArgumentException('EXPECTED_KEYWORD: ' . $expected);
        }
    }

    private function acceptWord(string $expected): bool
    {
        $token = $this->peek();
        if ($token !== null && $token['type'] === 'word' && strtoupper($token['value']) === $expected) {
            $this->cursor++;
            return true;
        }
        return false;
    }

    private function expectIdentifier(): string
    {
        $token = $this->take();
        if ($token === null || !in_array($token['type'], ['word', 'identifier'], true)) {
            throw new InvalidArgumentException('EXPECTED_IDENTIFIER.');
        }
        return (string) $token['value'];
    }

    private function expectSymbol(string $symbol): void
    {
        if (!$this->acceptSymbol($symbol)) {
            throw new InvalidArgumentException('EXPECTED_SYMBOL: ' . $symbol);
        }
    }

    private function acceptSymbol(string $symbol): bool
    {
        $token = $this->peek();
        if ($token !== null && $token['type'] === 'symbol' && $token['value'] === $symbol) {
            $this->cursor++;
            return true;
        }
        return false;
    }

    private function peek(): ?array
    {
        return $this->tokens[$this->cursor] ?? null;
    }

    private function take(): ?array
    {
        $token = $this->peek();
        if ($token !== null) {
            $this->cursor++;
        }
        return $token;
    }
}
