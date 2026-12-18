<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Identity;

/**
 * Deterministic, read-only lexical scanner for IThink algorithm identifiers.
 *
 * This class extracts source occurrences only. It does not resolve namespaces,
 * decide semantic relationships, or create dependency edges.
 */
final class IdentifierLexer
{
    public const VERSION = '1.0.0';
    public const GRAMMAR_VERSION = '1.0.0';

    /**
     * @return array{status:string, occurrences:array<int,array<string,mixed>>, diagnostics:array<int,array<string,mixed>>}
     */
    public function scan(
        string $source,
        string $sourcePath,
        string $sourceBlobSha,
        string $parserVersion = self::VERSION,
        int $contextLimit = 160
    ): array {
        if ($sourcePath === '' || $sourceBlobSha === '' || $parserVersion === '') {
            return $this->error('IDV-LEX-000', 'Source path, blob SHA and parser version are required.');
        }
        if ($contextLimit < 16) {
            return $this->error('IDV-LEX-005', 'Context limit must be at least 16 bytes.');
        }
        if (preg_match('//u', $source) !== 1) {
            return $this->error('IDV-LEX-001', 'Source is not valid UTF-8.');
        }

        // Most specific form first: subordinate, canonical, then compact.
        $pattern = '/(?<![\\p{L}\\p{N}])(?<sub>AL-AR04-[0-9]{3}-A[0-9]{2})(?![\\p{L}\\p{N}-])'
            . '|(?<![\\p{L}\\p{N}])(?<canonical>AL-AR04-[0-9]{3})(?![\\p{L}\\p{N}-])'
            . '|(?<![\\p{L}\\p{N}])(?<compact>AL-[0-9]{3})(?![\\p{L}\\p{N}-])/u';

        $matchResult = preg_match_all($pattern, $source, $matches, PREG_OFFSET_CAPTURE | PREG_SET_ORDER);
        if ($matchResult === false) {
            return $this->error('IDV-LEX-006', 'PCRE failed while scanning source.');
        }

        $occurrences = [];
        foreach ($matches as $match) {
            $raw = '';
            $byteStart = -1;
            $tokenClass = '';
            $ruleId = '';
            foreach (['sub' => ['SUBORDINATE', 'ID-GRAMMAR-SUB-001'], 'canonical' => ['CANONICAL', 'ID-GRAMMAR-CAN-001'], 'compact' => ['COMPACT', 'ID-GRAMMAR-CMP-001']] as $group => $definition) {
                if (isset($match[$group]) && $match[$group][1] >= 0) {
                    $raw = $match[$group][0];
                    $byteStart = $match[$group][1];
                    $tokenClass = $definition[0];
                    $ruleId = $definition[1];
                    break;
                }
            }
            if ($raw === '' || $byteStart < 0) {
                continue;
            }

            $byteEnd = $byteStart + strlen($raw);
            $prefix = substr($source, 0, $byteStart);
            $line = substr_count($prefix, "\n") + 1;
            $lastNewline = strrpos($prefix, "\n");
            $linePrefix = $lastNewline === false ? $prefix : substr($prefix, $lastNewline + 1);
            $column = $this->unicodeLength($linePrefix) + 1;

            $contextStart = max(0, $byteStart - intdiv($contextLimit, 2));
            $contextLength = min(strlen($source) - $contextStart, $contextLimit);
            $context = substr($source, $contextStart, $contextLength);
            // The source is valid UTF-8, but arbitrary byte slicing can split a
            // multibyte character at either edge. Trim only edge bytes until
            // the excerpt is valid UTF-8; never alter the source occurrence.
            $contextTruncated = false;
            while ($context !== '' && preg_match('//u', $context) !== 1) {
                if ($contextStart < $byteStart) {
                    $context = substr($context, 1);
                    $contextStart++;
                } else {
                    $context = substr($context, 0, -1);
                }
                $contextTruncated = true;
            }
            $contextHash = hash('sha256', $context);

            $identityParts = [
                $sourcePath,
                $sourceBlobSha,
                (string) $byteStart,
                (string) $byteEnd,
                $raw,
                $parserVersion,
                self::GRAMMAR_VERSION,
            ];
            $occurrenceId = hash('sha256', json_encode($identityParts, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));

            $occurrences[] = [
                'occurrence_id' => $occurrenceId,
                'source_path' => $sourcePath,
                'source_blob_sha' => $sourceBlobSha,
                'byte_offset_start' => $byteStart,
                'byte_offset_end_exclusive' => $byteEnd,
                'line_start' => $line,
                'column_start' => $column,
                'line_end' => $line,
                'column_end' => $column + $this->unicodeLength($raw),
                'raw_token' => $raw,
                'token_class' => $tokenClass,
                'grammar_rule_id' => $ruleId,
                'parser_version' => $parserVersion,
                'grammar_version' => self::GRAMMAR_VERSION,
                'context_excerpt' => $context,
                'context_excerpt_sha256' => $contextHash,
                'context_excerpt_truncated' => $contextTruncated,
            ];
        }

        return [
            'status' => 'LEXICAL_SCAN_COMPLETE',
            'occurrences' => $occurrences,
            'diagnostics' => [],
        ];
    }

    /** @return array{status:string, occurrences:array, diagnostics:array} */
    private function error(string $code, string $message): array
    {
        return [
            'status' => 'LEXICAL_SCAN_FAILED',
            'occurrences' => [],
            'diagnostics' => [[
                'diagnostic_code' => $code,
                'severity' => 'ERROR',
                'message' => $message,
            ]],
        ];
    }

    private function unicodeLength(string $value): int
    {
        if ($value === '') {
            return 0;
        }
        $count = preg_match_all('/./us', $value);
        if ($count === false) {
            throw new \RuntimeException('IDV-LEX-007 unable to count Unicode code points.');
        }
        return $count;
    }
}
