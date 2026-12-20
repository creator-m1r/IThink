<?php
declare(strict_types=1);

namespace IThink\\AgiPhp\\Integration\\MirWeb;

use InvalidArgumentException;

/**
 * Splits a UTF-8 SQL snapshot into exact statement slices without executing SQL.
 *
 * Offsets and columns are byte-based. End offsets are exclusive. Newline
 * accounting treats LF, CRLF and lone CR as line boundaries.
 */
final class SqlStatementLexer
{
    /**
     * @return list<array{
     *   ordinal:int,
     *   text:string,
     *   byte_start:int,
     *   byte_end:int,
     *   start_line:int,
     *   start_column:int,
     *   end_line:int,
     *   end_column:int,
     *   terminated_by_semicolon:bool
     * }>
     */
    public function split(string $sql, bool $backslashEscapes = false): array
    {
        if (preg_match('//u', $sql) !== 1) {
            throw new InvalidArgumentException('INVALID_UTF8: SQL snapshot must be valid UTF-8.');
        }

        $length = strlen($sql);
        $statements = [];
        $state = 'normal';
        $quote = '';
        $quoteStart = null;
        $blockStart = null;

        $offset = 0;
        $line = 1;
        $column = 1;
        $segmentStart = 0;
        $segmentStartLine = 1;
        $segmentStartColumn = 1;
        $hasSqlToken = false;

        while ($offset < $length) {
            $char = $sql[$offset];
            $next = $offset + 1 < $length ? $sql[$offset + 1] : '';

            if ($state === 'normal') {
                if ($char === '-' && $next === '-') {
                    $state = 'line_comment';
                    self::advancePosition($char, $next, $line, $column);
                    self::advancePosition($next, $sql[$offset + 2] ?? '', $line, $column);
                    $offset += 2;
                    continue;
                }

                if ($char === '#') {
                    $state = 'line_comment';
                    self::advancePosition($char, $next, $line, $column);
                    $offset++;
                    continue;
                }

                if ($char === '/' && $next === '*') {
                    $state = 'block_comment';
                    $blockStart = ['offset' => $offset, 'line' => $line, 'column' => $column];
                    self::advancePosition($char, $next, $line, $column);
                    self::advancePosition($next, $sql[$offset + 2] ?? '', $line, $column);
                    $offset += 2;
                    continue;
                }

                if ($char === "'" || $char === '"' || $char === '`') {
                    $hasSqlToken = true;
                    $state = 'quoted';
                    $quote = $char;
                    $quoteStart = ['offset' => $offset, 'line' => $line, 'column' => $column];
                    self::advancePosition($char, $next, $line, $column);
                    $offset++;
                    continue;
                }

                if ($char === ';') {
                    $endOffset = $offset + 1;
                    self::advancePosition($char, $next, $line, $column);
                    if ($hasSqlToken) {
                        $statements[] = [
                            'ordinal' => count($statements) + 1,
                            'text' => substr($sql, $segmentStart, $endOffset - $segmentStart),
                            'byte_start' => $segmentStart,
                            'byte_end' => $endOffset,
                            'start_line' => $segmentStartLine,
                            'start_column' => $segmentStartColumn,
                            'end_line' => $line,
                            'end_column' => $column,
                            'terminated_by_semicolon' => true,
                        ];
                    }
                    $offset++;
                    $segmentStart = $offset;
                    $segmentStartLine = $line;
                    $segmentStartColumn = $column;
                    $hasSqlToken = false;
                    continue;
                }

                if (!ctype_space($char)) {
                    $hasSqlToken = true;
                }
                self::advancePosition($char, $next, $line, $column);
                $offset++;
                continue;
            }

            if ($state === 'line_comment') {
                self::advancePosition($char, $next, $line, $column);
                $offset++;
                if ($char === "\n" || $char === "\r") {
                    $state = 'normal';
                }
                continue;
            }

            if ($state === 'block_comment') {
                if ($char === '*' && $next === '/') {
                    self::advancePosition($char, $next, $line, $column);
                    self::advancePosition($next, $sql[$offset + 2] ?? '', $line, $column);
                    $offset += 2;
                    $state = 'normal';
                    $blockStart = null;
                    continue;
                }
                self::advancePosition($char, $next, $line, $column);
                $offset++;
                continue;
            }

            // Quoted string or identifier.
            if ($backslashEscapes && $char === '\\' && $next !== '') {
                self::advancePosition($char, $next, $line, $column);
                self::advancePosition($next, $sql[$offset + 2] ?? '', $line, $column);
                $offset += 2;
                continue;
            }

            if ($char === $quote) {
                if ($next === $quote) {
                    self::advancePosition($char, $next, $line, $column);
                    self::advancePosition($next, $sql[$offset + 2] ?? '', $line, $column);
                    $offset += 2;
                    continue;
                }
                self::advancePosition($char, $next, $line, $column);
                $offset++;
                $state = 'normal';
                $quote = '';
                $quoteStart = null;
                continue;
            }

            self::advancePosition($char, $next, $line, $column);
            $offset++;
        }

        if ($state === 'quoted') {
            $where = $quoteStart ?? ['offset' => $length, 'line' => $line, 'column' => $column];
            throw new InvalidArgumentException(sprintf(
                'UNTERMINATED_STRING: quote at byte %d, line %d, column %d.',
                $where['offset'],
                $where['line'],
                $where['column']
            ));
        }

        if ($state === 'block_comment') {
            $where = $blockStart ?? ['offset' => $length, 'line' => $line, 'column' => $column];
            throw new InvalidArgumentException(sprintf(
                'UNTERMINATED_COMMENT: block comment at byte %d, line %d, column %d.',
                $where['offset'],
                $where['line'],
                $where['column']
            ));
        }

        if ($hasSqlToken) {
            $statements[] = [
                'ordinal' => count($statements) + 1,
                'text' => substr($sql, $segmentStart),
                'byte_start' => $segmentStart,
                'byte_end' => $length,
                'start_line' => $segmentStartLine,
                'start_column' => $segmentStartColumn,
                'end_line' => $line,
                'end_column' => $column,
                'terminated_by_semicolon' => false,
            ];
        }

        return $statements;
    }

    private static function advancePosition(string $char, string $next, int &$line, int &$column): void
    {
        if ($char === "\r") {
            if ($next === "\n") {
                $column++;
            } else {
                $line++;
                $column = 1;
            }
            return;
        }

        if ($char === "\n") {
            $line++;
            $column = 1;
            return;
        }

        $column++;
    }
}
