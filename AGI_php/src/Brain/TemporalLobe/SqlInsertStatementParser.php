<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\TemporalLobe;

use InvalidArgumentException;

/**
 * Parses the narrow INSERT/REPLACE ... VALUES grammar.
 * This parser only reads strings and returns data structures. It never executes SQL.
 */
final class SqlInsertStatementParser
{
    private array $tokens = [];
    private int $cursor = 0;
    private bool $backslashEscapes = false;

    /** @return array<string,mixed> */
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

        $verb = strtoupper($this->expectWord());
        if (!in_array($verb, ['INSERT', 'REPLACE'], true)) {
            throw new InvalidArgumentException('UNSUPPORTED_STATEMENT: expected INSERT or REPLACE.');
        }
        $this->expectWordValue('INTO');
        $table = $this->parseQualifiedIdentifier();

        $this->expectSymbol('(');
        $columns = [];
        do {
            $columns[] = $this->expectIdentifier();
            if (!$this->acceptSymbol(',')) {
                break;
            }
        } while (true);
        $this->expectSymbol(')');

        if (count(array_unique(array_map('strtolower', $columns))) !== count($columns)) {
            throw new InvalidArgumentException('DUPLICATE_COLUMN: column names must be unique.');
        }

        $this->expectWordValue('VALUES');
        $rows = [];
        do {
            $this->expectSymbol('(');
            $values = [];
            if (!$this->acceptSymbol(')')) {
                do {
                    $values[] = $this->parseScalar();
                    if ($this->acceptSymbol(')')) {
                        break;
                    }
                    $this->expectSymbol(',');
                } while (true);
            }

            if (count($values) !== count($columns)) {
                throw new InvalidArgumentException(sprintf(
                    'COLUMN_VALUE_COUNT_MISMATCH: expected %d values, got %d in row %d.',
                    count($columns), count($values), count($rows) + 1
                ));
            }

            $rows[] = [
                'row_ordinal' => count($rows) + 1,
                'source_columns' => $columns,
                'source_values' => array_column($values, 'raw'),
                'decoded_values' => $values,
                'canonical_row_hash' => hash('sha256', json_encode(
                    ['columns' => $columns, 'values' => $values],
                    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
                )),
            ];

            if (!$this->acceptSymbol(',')) {
                break;
            }
        } while (true);

        $this->acceptSymbol(';');
        if ($this->peek() !== null) {
            throw new InvalidArgumentException('UNSUPPORTED_TRAILING_SYNTAX: tokens remain after VALUES rows.');
        }
        if ($rows === []) {
            throw new InvalidArgumentException('EMPTY_VALUES: at least one row is required.');
        }

        return [
            'parse_status' => 'PARSED',
            'statement_kind' => $verb,
            'source_table' => $table,
            'source_columns' => $columns,
            'rows' => $rows,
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
            'parser_version' => 'unified-sql-insert-parser/1',
            'admission_status' => 'CANDIDATE',
            'execution_status' => 'NOT_EXECUTABLE',
            'review_required' => true,
        ];
    }

    private function tokenize(string $sql): array
    {
        if (preg_match('//u', $sql) !== 1) {
            throw new InvalidArgumentException('INVALID_UTF8: statement must be valid UTF-8.');
        }

        $tokens = [];
        $length = strlen($sql);
        $offset = 0;
        $backtick = chr(96);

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
                    throw new InvalidArgumentException('UNTERMINATED_COMMENT: block comment in statement.');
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
                    throw new InvalidArgumentException('UNTERMINATED_STRING: SQL string literal.');
                }
                $tokens[] = ['type' => 'string', 'value' => $decoded, 'raw' => substr($sql, $start, $offset - $start)];
                continue;
            }

            if ($char === $backtick || $char === '"') {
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
                    throw new InvalidArgumentException('UNTERMINATED_IDENTIFIER: quoted identifier.');
                }
                $tokens[] = ['type' => 'identifier', 'value' => $decoded, 'raw' => substr($sql, $start, $offset - $start)];
                continue;
            }

            if (preg_match('/\G[+-]?(?:[0-9]+(?:\.[0-9]*)?|\.[0-9]+)(?:[eE][+-]?[0-9]+)?/D', $sql, $match, 0, $offset) === 1) {
                $raw = $match[0];
                $tokens[] = ['type' => 'number', 'value' => $raw, 'raw' => $raw];
                $offset += strlen($raw);
                continue;
            }
            if (preg_match('/\G[A-Za-z_][A-Za-z0-9_$]*/D', $sql, $match, 0, $offset) === 1) {
                $raw = $match[0];
                $tokens[] = ['type' => 'word', 'value' => $raw, 'raw' => $raw];
                $offset += strlen($raw);
                continue;
            }

            throw new InvalidArgumentException(sprintf(
                'UNSUPPORTED_TOKEN: byte %d begins with %s.',
                $offset,
                json_encode($char, JSON_UNESCAPED_UNICODE)
            ));
        }
        return $tokens;
    }

    private function parseScalar(): array
    {
        $token = $this->take();
        if ($token === null) {
            throw new InvalidArgumentException('UNEXPECTED_END: expected scalar value.');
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

    private function expectIdentifier(): string
    {
        $token = $this->take();
        if ($token === null || !in_array($token['type'], ['word', 'identifier'], true)) {
            throw new InvalidArgumentException('EXPECTED_IDENTIFIER: simple identifier required.');
        }
        return (string) $token['value'];
    }

    private function expectWord(): string
    {
        $token = $this->take();
        if ($token === null || $token['type'] !== 'word') {
            throw new InvalidArgumentException('EXPECTED_KEYWORD: SQL statement verb is missing.');
        }
        return (string) $token['value'];
    }

    private function expectWordValue(string $expected): void
    {
        $token = $this->take();
        if ($token === null || $token['type'] !== 'word' || strtoupper($token['value']) !== $expected) {
            throw new InvalidArgumentException('EXPECTED_KEYWORD: expected ' . $expected . '.');
        }
    }

    private function expectSymbol(string $symbol): void
    {
        if (!$this->acceptSymbol($symbol)) {
            throw new InvalidArgumentException('EXPECTED_SYMBOL: expected ' . $symbol . '.');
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
