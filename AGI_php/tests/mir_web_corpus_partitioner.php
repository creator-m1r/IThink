<?php
declare(strict_types=1);

use IThink\AgiPhp\Integration\MirWeb\LearningCorpusPartitioner;

require_once dirname(__DIR__) . '/src/Integration/MirWeb/LearningCorpusPartitioner.php';

function assertPartition(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$partitioner = new LearningCorpusPartitioner();
$sources = [
    ['source_id' => 'book-b', 'chapters' => [
        ['unit_id' => 'b-1', 'text' => 'B chapter one.'],
        ['unit_id' => 'b-2', 'text' => 'B chapter two.'],
        ['unit_id' => 'b-3', 'text' => 'B chapter three.'],
        ['unit_id' => 'b-4', 'text' => 'B chapter four.'],
        ['unit_id' => 'b-5', 'text' => 'B chapter five.'],
    ]],
    ['source_id' => 'book-a', 'chapters' => [
        ['unit_id' => 'a-1', 'text' => 'A chapter one.'],
        ['unit_id' => 'a-2', 'text' => 'A chapter two.'],
        ['unit_id' => 'a-3', 'text' => 'A chapter three.'],
        ['unit_id' => 'a-4', 'text' => 'A chapter four.'],
        ['unit_id' => 'a-5', 'text' => 'A chapter five.'],
    ]],
];

$first = $partitioner->partition($sources, 5);
$second = $partitioner->partition(array_reverse($sources), 5);
assertPartition($first['status'] === 'PARTITIONED', 'Ten units must produce a holdout set.');
assertPartition($first['learn_count'] === 8 && $first['check_count'] === 2, 'Every fifth unit must be held out.');
assertPartition($first['manifest_hash'] === $second['manifest_hash'], 'Partition must be independent of input source order.');

$learnIds = array_column($first['learn'], 'unit_id');
$checkIds = array_column($first['check'], 'unit_id');
assertPartition(array_intersect($learnIds, $checkIds) === [], 'Learn and holdout units must not overlap.');

$short = $partitioner->partition([
    ['source_id' => 'single', 'chapters' => [['unit_id' => 'single-1', 'text' => 'Only one unit.']]],
], 5);
assertPartition($short['status'] === 'NO_HOLDOUT_UNITS', 'No holdout must be explicit.');
assertPartition($short['training_eligible'] === false, 'Training without a holdout must not be eligible for confirmation.');

$longText = implode("\n\n", array_fill(0, 40, str_repeat('paragraph ', 30)));
$chunked = $partitioner->partition([
    ['source_id' => 'long-book', 'chapters' => [['text' => $longText]]],
], 5, 100);
assertPartition($chunked['unit_count'] >= 5, 'Long unchaptered text must be split into multiple chunks.');
assertPartition($chunked['check_count'] > 0, 'Chunked source must reserve holdout units.');

$duplicateRejected = false;
try {
    $partitioner->partition([
        ['source_id' => 'same', 'chapters' => []],
        ['source_id' => 'same', 'chapters' => []],
    ]);
} catch (InvalidArgumentException) {
    $duplicateRejected = true;
}
assertPartition($duplicateRejected, 'Duplicate source identity must be rejected.');

echo "PASS: MIR Web deterministic corpus partitioning.\n";
