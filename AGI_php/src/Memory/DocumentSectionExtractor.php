<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use InvalidArgumentException;

/**
 * Extracts exact Markdown heading sections without interpreting their claims.
 * All offsets are UTF-8 byte offsets into the immutable source snapshot.
 */
final class DocumentSectionExtractor
{
    public const EXTRACTOR_KEY = 'markdown_heading_sections';
    public const VERSION = '1.0.0';

    /** @return list<array<string,mixed>> */
    public function extract(array $document): array
    {
        foreach (['document_id', 'version_no', 'document_type', 'content_text', 'content_sha256'] as $field) {
            if (!array_key_exists($field, $document)) {
                throw new InvalidArgumentException('Missing document field: ' . $field);
            }
        }
        $content = $document['content_text'];
        if (!is_string($content) || !hash_equals(hash('sha256', $content), (string) $document['content_sha256'])) {
            throw new InvalidArgumentException('Document source content hash mismatch');
        }
        if (preg_match('//u', $content) !== 1) {
            throw new InvalidArgumentException('Document source is not valid UTF-8');
        }

        $lines = preg_split('/\n/', $content);
        if (!is_array($lines)) {
            return [];
        }
        $headings = [];
        $byteOffset = 0;
        foreach ($lines as $index => $line) {
            $lineWithoutCr = rtrim($line, "\r");
            if (preg_match('/^ {0,3}(#{1,6})[ \t]+(.+?)[ \t]*#*[ \t]*$/u', $lineWithoutCr, $match) === 1) {
                $headings[] = [
                    'level' => strlen($match[1]),
                    'title' => trim($match[2]),
                    'line' => $index + 1,
                    'byte_start' => $byteOffset,
                ];
            }
            $byteOffset += strlen($line) + ($index < count($lines) - 1 ? 1 : 0);
        }

        $sections = [];
        $stack = [];
        foreach ($headings as $index => $heading) {
            while ($stack !== [] && $stack[count($stack) - 1]['level'] >= $heading['level']) {
                array_pop($stack);
            }
            $stack[] = ['level' => $heading['level'], 'title' => $heading['title']];
            $endByte = strlen($content);
            $endLine = count($lines);
            for ($next = $index + 1; $next < count($headings); $next++) {
                if ($headings[$next]['level'] <= $heading['level']) {
                    $endByte = $headings[$next]['byte_start'];
                    $endLine = $headings[$next]['line'] - 1;
                    break;
                }
            }
            $startByte = $heading['byte_start'];
            $sectionText = substr($content, $startByte, $endByte - $startByte);
            $headingPath = array_column($stack, 'title');
            $extractionKey = hash('sha256', MemoryRepository::encodeCanonical([
                'heading_path' => $headingPath,
                'start_byte' => $startByte,
                'end_byte' => $endByte,
                'source_content_sha256' => $document['content_sha256'],
            ]));
            $kind = match ((string) $document['document_type']) {
                'algorithm_specification', 'human_thought_algorithm' => 'algorithm_section_candidate',
                'skill_specification' => 'skill_section_candidate',
                default => 'document_section_candidate',
            };
            $sections[] = [
                'extraction_id' => 'extract-' . substr(hash('sha256', $document['document_id'] . "\0" . $document['version_no'] . "\0" . self::EXTRACTOR_KEY . "\0" . self::VERSION . "\0" . $extractionKey), 0, 40),
                'document_id' => $document['document_id'],
                'document_version' => (int) $document['version_no'],
                'extraction_key' => $extractionKey,
                'extraction_kind' => $kind,
                'extractor_key' => self::EXTRACTOR_KEY,
                'extractor_version' => self::VERSION,
                'source_content_sha256' => $document['content_sha256'],
                'start_byte' => $startByte,
                'end_byte' => $endByte,
                'start_line' => $heading['line'],
                'end_line' => max($heading['line'], $endLine),
                'heading_path' => $headingPath,
                'extracted_text' => $sectionText,
                'extracted_text_sha256' => hash('sha256', $sectionText),
                'payload' => [
                    'heading' => $heading['title'],
                    'heading_level' => $heading['level'],
                    'heading_path' => $headingPath,
                    'semantic_interpretation' => 'NOT_PERFORMED',
                    'candidate_status' => 'CANDIDATE',
                    'automatic_promotion' => false,
                ],
                'extraction_status' => 'CANDIDATE',
            ];
        }
        return $sections;
    }
}
