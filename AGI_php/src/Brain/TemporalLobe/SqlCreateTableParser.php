<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\TemporalLobe;

use InvalidArgumentException;

/**
 * Parses CREATE TABLE into a passive schema reference.
 * No DDL is executed and no target database objects are created.
 */
final class SqlCreateTableParser
{
    private array $tokens = [];
    private int $cursor = 0;
    private string $sql = '';

    /** @return array<string,mixed> */
    public function parse(array $statement): array
    {
        foreach (['ordinal', 'text', 'byte_start', 'byte_end', 'start_line', 'start_column', 'end_line', 'end_column'] as $field) {
            if (!array_key_exists($field, $statement)) {
                throw new InvalidArgumentException('INVALID_STATEMENT_DESCRIPTOR: missing ' . $field);
            }
        }

        $this->sql = (string) $statement['text'];
        $this->tokens = $this->tokenize($this->sql);
        $this->cursor = 0;

        $this->expectWord('CREATE');
        $this->expectWord('TABLE');
        $ifNotExists = false;
        if ($this->acceptWord('IF')) {
            $this->expectWord('NOT');
            $this->expectWord('EXISTS');
            $ifNotExists = true;
        }

        $tableParts = [$this->expectIdentifier()];
        while ($this->acceptSymbol('.')) {
            $tableParts[] = $this->expectIdentifier();
        }
        $table = implode('.', $tableParts);
        $this->expectSymbol('(');

        $definitions = [];
        $depth = 0;
        $closedOuter = false;
        $segmentStart = $this->cursor;
        while (($token = $this->peek()) !== null) {
            if ($token['type'] === 'symbol' && $token['value'] === '(') {
                $depth++;
                $this->cursor++;
                continue;
            }
            if ($token['type'] === 'symbol' && $token['value'] === ')') {
                if ($depth === 0) {
                    $this->appendDefinition($definitions, $segmentStart, $this->cursor);
                    $this->cursor++;
                    $closedOuter = true;
                    break;
                }
                $depth--;
                $this->cursor++;
                continue;
            }
            if ($token['type'] === 'symbol' && $token['value'] === ',' && $depth === 0) {
                $this->appendDefinition($definitions, $segmentStart, $this->cursor);
                $this->cursor++;
                $segmentStart = $this->cursor;
                continue;
            }
            $this->cursor++;
        }

        if (!$closedOuter) {
            throw new InvalidArgumentException('UNTERMINATED_TABLE_DEFINITION: closing parenthesis is missing.');
        }
        $tableOptions = '';
        if ($this->peek() !== null && $this->peek()['value'] !== ';') {
            $remainingTokens = array_slice($this->tokens, $this->cursor);
            $terminatorIndex = null;
            foreach ($remainingTokens as $index => $remainingToken) {
                if ($remainingToken['type'] === 'symbol' && $remainingToken['value'] === ';') {
                    $terminatorIndex = $index;
                    break;
                }
            }
            $optionTokens = $terminatorIndex === null
                ? $remainingTokens
                : array_slice($remainingTokens, 0, $terminatorIndex);
            if ($optionTokens !== []) {
                $tableOptions = $this->tokensToRaw($optionTokens);
                $this->cursor += count($optionTokens);
            }
        }
        $this->acceptSymbol(';');
        if ($this->peek() !== null) {
            throw new InvalidArgumentException('UNSUPPORTED_TRAILING_SYNTAX: tokens remain after CREATE TABLE.');
        }
        if ($definitions === []) {
            throw new InvalidArgumentException('EMPTY_TABLE_DEFINITION.');
        }

        $columns = [];
        $constraints = [];
        $columnNames = [];
        foreach ($definitions as $definition) {
            $first = strtoupper((string) ($definition['tokens'][0]['value'] ?? ''));
            if (in_array($first, ['PRIMARY', 'UNIQUE', 'KEY', 'INDEX', 'FOREIGN', 'CONSTRAINT', 'CHECK', 'FULLTEXT', 'SPATIAL'], true)) {
                $constraints[] = $this->parseConstraint($definition);
                continue;
            }

            $column = $this->parseColumn($definition);
            $column['ordinal'] = count($columns) + 1;
            $normalized = strtolower($column['name']);
            if (isset($columnNames[$normalized])) {
                throw new InvalidArgumentException('DUPLICATE_COLUMN: ' . $column['name']);
            }
            $columnNames[$normalized] = true;
            $columns[] = $column;
        }

        if ($columns === []) {
            throw new InvalidArgumentException('NO_COLUMNS: CREATE TABLE has no parsed columns.');
        }

        $primaryKeys = [];
        $uniqueKeys = [];
        foreach ($constraints as $constraint) {
            if ($constraint['constraint_kind'] === 'PRIMARY_KEY') {
                $primaryKeys[] = $constraint['columns'];
            } elseif ($constraint['constraint_kind'] === 'UNIQUE') {
                $uniqueKeys[] = $constraint['columns'];
            }
        }
        foreach ($columns as $column) {
            if ($column['inline_primary_key']) {
                $primaryKeys[] = [$column['name']];
            } elseif ($column['inline_unique']) {
                $uniqueKeys[] = [$column['name']];
            }
        }

        return [
            'parse_status' => 'PARSED_SCHEMA_REFERENCE',
            'statement_kind' => 'CREATE_TABLE',
            'source_table' => $table,
            'if_not_exists' => $ifNotExists,
            'columns' => $columns,
            'ordered_column_names' => array_column($columns, 'name'),
            'constraints' => $constraints,
            'primary_keys' => $primaryKeys,
            'unique_keys' => $uniqueKeys,
            'table_options_raw' => $tableOptions,
            'table_options_status' => $tableOptions === '' ? 'NONE' : 'OPAQUE_NOT_INTERPRETED',
            'source_span' => [
                'statement_ordinal' => (int) $statement['ordinal'],
                'byte_start' => (int) $statement['byte_start'],
                'byte_end' => (int) $statement['byte_end'],
                'start_line' => (int) $statement['start_line'],
                'start_column' => (int) $statement['start_column'],
                'end_line' => (int) $statement['end_line'],
                'end_column' => (int) $statement['end_column'],
            ],
            'original_statement_sha256' => hash('sha256', $this->sql),
            'parser_version' => 'unified-sql-create-table-parser/1',
            'admission_status' => 'SCHEMA_REFERENCE_ONLY',
            'execution_status' => 'NOT_EXECUTABLE',
            'review_required' => true,
        ];
    }

    private function appendDefinition(array &$definitions, int $start, int $end): void
    {
        if ($end <= $start) {
            return;
        }
        $tokens = array_slice($this->tokens, $start, $end - $start);
        if ($tokens === []) {
            return;
        }
        $rawStart = $tokens[0]['start'];
        $rawEnd = $tokens[count($tokens) - 1]['end'];
        $definitions[] = [
            'tokens' => $tokens,
            'raw' => substr($this->sql, $rawStart, $rawEnd - $rawStart),
        ];
    }

    private function parseColumn(array $definition): array
    {
        $tokens = $definition['tokens'];
        if (count($tokens) < 2) {
            throw new InvalidArgumentException('INVALID_COLUMN_DEFINITION.');
        }
        $nameToken = $tokens[0];
        if (!in_array($nameToken['type'], ['word', 'identifier'], true)) {
            throw new InvalidArgumentException('INVALID_COLUMN_NAME.');
        }
        $typeToken = $tokens[1];
        if (!in_array($typeToken['type'], ['word', 'identifier'], true)) {
            throw new InvalidArgumentException('INVALID_COLUMN_TYPE: ' . $nameToken['value']);
        }

        $typeName = (string) $typeToken['value'];
        $position = 2;
        $typeArguments = null;
        if (($tokens[$position]['value'] ?? null) === '(') {
            $start = $position;
            $depth = 0;
            do {
                $value = $tokens[$position]['value'] ?? null;
                if ($value === '(') {
                    $depth++;
                } elseif ($value === ')') {
                    $depth--;
                }
                $position++;
                if (!isset($tokens[$position - 1])) {
                    throw new InvalidArgumentException('UNTERMINATED_TYPE_ARGUMENTS.');
                }
            } while ($depth > 0);
            $typeSlice = array_slice($tokens, $start, $position - $start);
            $typeArguments = substr(
                $this->sql,
                $typeSlice[0]['start'],
                $typeSlice[count($typeSlice) - 1]['end'] - $typeSlice[0]['start']
            );
        }

        $remaining = array_slice($tokens, $position);
        $remainingWords = array_map(
            static fn(array $token): string => strtoupper((string) $token['value']),
            $remaining
        );
        $notNull = $this->containsSequence($remainingWords, ['NOT', 'NULL']);
        $inlinePrimary = $this->containsSequence($remainingWords, ['PRIMARY', 'KEY']);
        $inlineUnique = in_array('UNIQUE', $remainingWords, true);
        $autoIncrement = in_array('AUTOINCREMENT', $remainingWords, true)
            || in_array('AUTO_INCREMENT', $remainingWords, true);

        return [
            'ordinal' => 0, // Reassigned by array order in the containing descriptor.
            'name' => (string) $nameToken['value'],
            'type_name' => $typeName,
            'type_arguments' => $typeArguments,
            'not_null' => $notNull,
            'inline_primary_key' => $inlinePrimary,
            'inline_unique' => $inlineUnique,
            'auto_increment_declared' => $autoIncrement,
            'remaining_definition' => $this->tokensToRaw($remaining),
            'raw_definition' => $definition['raw'],
            'attributes_status' => 'RAW_PRESERVED',
        ];
    }

    private function parseConstraint(array $definition): array
    {
        $tokens = $definition['tokens'];
        $words = array_map(static fn(array $token): string => strtoupper((string) $token['value']), $tokens);
        $kind = 'OPAQUE_TABLE_CONSTRAINT';
        if ($this->containsSequence($words, ['PRIMARY', 'KEY'])) {
            $kind = 'PRIMARY_KEY';
        } elseif (in_array('UNIQUE', $words, true)) {
            $kind = 'UNIQUE';
        } elseif (in_array('FOREIGN', $words, true) && in_array('KEY', $words, true)) {
            $kind = 'FOREIGN_KEY';
        } elseif (in_array('CHECK', $words, true)) {
            $kind = 'CHECK';
        }

        $columns = [];
        $keyWordIndex = null;
        foreach (['PRIMARY', 'UNIQUE', 'KEY', 'INDEX'] as $keyword) {
            $index = array_search($keyword, $words, true);
            if ($index !== false) {
                $keyWordIndex = $index;
                if (($words[$index + 1] ?? null) === 'KEY' && $keyword !== 'KEY') {
                    $keyWordIndex = $index + 1;
                }
                break;
            }
        }
        if ($keyWordIndex !== null) {
            for ($i = $keyWordIndex + 1, $count = count($tokens); $i < $count; $i++) {
                if ($tokens[$i]['value'] === '(') {
                    for ($j = $i + 1; $j < $count && $tokens[$j]['value'] !== ')'; $j++) {
                        if (in_array($tokens[$j]['type'], ['word', 'identifier'], true)) {
                            $columns[] = (string) $tokens[$j]['value'];
                        }
                    }
                    break;
                }
            }
        }

        return [
            'constraint_kind' => $kind,
            'columns' => $columns,
            'raw_definition' => $definition['raw'],
            'parse_status' => $kind === 'OPAQUE_TABLE_CONSTRAINT' ? 'PRESERVED_OPAQUE' : 'CLASSIFIED',
        ];
    }

    private function containsSequence(array $values, array $sequence): bool
    {
        $limit = count($values) - count($sequence);
        for ($i = 0; $i <= $limit; $i++) {
            if (array_slice($values, $i, count($sequence)) === $sequence) {
                return true;
            }
        }
        return false;
    }

    private function tokensToRaw(array $tokens): string
    {
        if ($tokens === []) {
            return '';
        }
        return substr(
            $this->sql,
            $tokens[0]['start'],
            $tokens[count($tokens) - 1]['end'] - $tokens[0]['start']
        );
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

            $start = $offset;
            if ($char === "'" || $char === '"' || $char === chr(96)) {
                $quote = $char;
                $offset++;
                $value = '';
                $closed = false;
                while ($offset < $length) {
                    $current = $sql[$offset];
                    $following = $sql[$offset + 1] ?? '';
                    if ($current === $quote) {
                        if ($following === $quote) {
                            $value .= $quote;
                            $offset += 2;
                            continue;
                        }
                        $offset++;
                        $closed = true;
                        break;
                    }
                    $value .= $current;
                    $offset++;
                }
                if (!$closed) {
                    throw new InvalidArgumentException('UNTERMINATED_QUOTED_TOKEN.');
                }
                $type = $quote === "'" ? 'string' : 'identifier';
                $raw = substr($sql, $start, $offset - $start);
                $tokens[] = ['type' => $type, 'value' => $value, 'raw' => $raw, 'start' => $start, 'end' => $offset];
                continue;
            }
            if (str_contains('(),.;=<>!+-*/%|&^~:', $char)) {
                $offset++;
                $tokens[] = ['type' => 'symbol', 'value' => $char, 'raw' => $char, 'start' => $start, 'end' => $offset];
                continue;
            }
            if (preg_match('/\G[+-]?(?:[0-9]+(?:\.[0-9]*)?|\.[0-9]+)(?:[eE][+-]?[0-9]+)?/', $sql, $match, 0, $offset) === 1) {
                $raw = $match[0];
                $offset += strlen($raw);
                $tokens[] = ['type' => 'number', 'value' => $raw, 'raw' => $raw, 'start' => $start, 'end' => $offset];
                continue;
            }
            if (preg_match('/\G[A-Za-z_][A-Za-z0-9_$]*/', $sql, $match, 0, $offset) === 1) {
                $raw = $match[0];
                $offset += strlen($raw);
                $tokens[] = ['type' => 'word', 'value' => $raw, 'raw' => $raw, 'start' => $start, 'end' => $offset];
                continue;
            }
            throw new InvalidArgumentException('UNSUPPORTED_SCHEMA_TOKEN at byte ' . $offset . '.');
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
