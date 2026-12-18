<?php
declare(strict_types=1);

/**
 * Standalone lexical fixture runner.
 * Run from AGI_php: php tests/identity_lexer.php
 *
 * This test validates lexical extraction only. It does not validate namespace
 * resolution, semantic roles, repository-wide coverage or dependency edges.
 */

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Identity\IdentifierLexer;

$repositoryRoot = dirname(__DIR__, 2);
$fixturePath = $repositoryRoot . '/tools/identity_validation/fixtures/reference_parser_fixtures.v1.json';
if (!is_file($fixturePath)) {
    fwrite(STDERR, "FAIL fixture file not found: {$fixturePath}\n");
    exit(2);
}

$fixtureDocument = json_decode((string) file_get_contents($fixturePath), true, 512, JSON_THROW_ON_ERROR);
$lexer = new IdentifierLexer();
$passed = 0;
$failed = 0;

function verify(string $name, bool $condition, string $detail = ''): void
{
    global $passed, $failed;
    if ($condition) {
        echo "PASS {$name}\n";
        $passed++;
    } else {
        echo "FAIL {$name}" . ($detail !== '' ? " — {$detail}" : '') . "\n";
        $failed++;
    }
}

foreach ($fixtureDocument['fixtures'] as $fixture) {
    $result = $lexer->scan(
        $fixture['source'],
        'fixture/' . $fixture['id'] . '.txt',
        hash('sha256', $fixture['source'])
    );

    $actualTokens = array_map(
        static fn (array $occurrence): string => $occurrence['raw_token'],
        $result['occurrences']
    );
    verify(
        $fixture['id'] . ' token sequence',
        $result['status'] === 'LEXICAL_SCAN_COMPLETE'
            && $actualTokens === $fixture['expected_tokens'],
        json_encode(['status' => $result['status'], 'actual' => $actualTokens, 'expected' => $fixture['expected_tokens']], JSON_UNESCAPED_UNICODE)
    );

    if ($result['status'] !== 'LEXICAL_SCAN_COMPLETE') {
        continue;
    }

    $expectedOccurrences = $fixture['expected_occurrences'];
    verify(
        $fixture['id'] . ' occurrence count',
        count($result['occurrences']) === count($expectedOccurrences),
        'actual=' . count($result['occurrences']) . ', expected=' . count($expectedOccurrences)
    );

    foreach ($expectedOccurrences as $index => $expected) {
        $actual = $result['occurrences'][$index] ?? [];
        foreach (['raw_token', 'byte_offset_start', 'byte_offset_end_exclusive', 'line_start', 'column_start'] as $field) {
            verify(
                $fixture['id'] . ' occurrence ' . $index . ' ' . $field,
                array_key_exists($field, $actual) && $actual[$field] === $expected[$field],
                'actual=' . ($actual[$field] ?? 'MISSING') . ', expected=' . $expected[$field]
            );
        }
        verify(
            $fixture['id'] . ' occurrence ' . $index . ' id stable',
            isset($actual['occurrence_id']) && preg_match('/^[a-f0-9]{64}$/', $actual['occurrence_id']) === 1
        );
    }
}

// Invalid UTF-8 must fail closed rather than returning an empty successful scan.
$invalidUtf8 = $lexer->scan("\xC3\x28", 'fixture/invalid-utf8.txt', hash('sha256', "\xC3\x28"));
verify(
    'invalid UTF-8 fails closed',
    $invalidUtf8['status'] === 'LEXICAL_SCAN_FAILED'
        && ($invalidUtf8['diagnostics'][0]['diagnostic_code'] ?? '') === 'IDV-LEX-001'
);

// Repeated scans over identical inputs must produce identical occurrence records.
$sample = "Причина — AL-AR04-217; результат — AL-AR04-218.\n";
$first = $lexer->scan($sample, 'fixture/determinism.txt', hash('sha256', $sample));
$second = $lexer->scan($sample, 'fixture/determinism.txt', hash('sha256', $sample));
verify('deterministic repeated scan', $first === $second);

echo "\n=== IdentifierLexer: {$passed} passed, {$failed} failed ===\n";
exit($failed === 0 ? 0 : 1);
