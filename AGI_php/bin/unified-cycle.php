<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\MemoryRepository;
use IThink\AgiPhp\Brain\Brainstem\UnifiedMindRuntime;

$agiRoot = dirname(__DIR__);
$iThinkRoot = dirname($agiRoot);

$options = [];
foreach (array_slice($argv, 1) as $argument) {
    if (str_starts_with($argument, '--')) {
        $parts = explode('=', substr($argument, 2), 2);
        $options[$parts[0]] = $parts[1] ?? true;
    }
}

if (isset($options['help'])) {
    fwrite(STDOUT, <<<TEXT
Usage:
  php AGI_php/bin/unified-cycle.php [--request=FILE.json] [--database=PATH|:memory:]
                                    [--system-id=ID] [--json]

Without --request the command runs a small built-in demonstration cycle in an isolated SQLite database.
No external action, automatic verification or knowledge promotion is performed.
TEXT . PHP_EOL);
    exit(0);
}

function unifiedCycleResolvePath(string $path, string $base): string
{
    if ($path === '' || str_starts_with($path, '/')) {
        return $path;
    }
    return rtrim($base, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $path;
}

try {
    if (isset($options['request']) && is_string($options['request'])) {
        $requestPath = unifiedCycleResolvePath($options['request'], $iThinkRoot);
        if (!is_file($requestPath)) {
            throw new RuntimeException('Request file not found: ' . $requestPath);
        }
        $request = json_decode((string) file_get_contents($requestPath), true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($request)) {
            throw new RuntimeException('Request root must be a JSON object.');
        }
    } else {
        $request = [
            'goal' => [
                'question' => 'Demonstrate one unified cognitive cycle',
                'successCriterion' => 'internal procedures return explicit candidate results',
                'errorCost' => 'низкая',
                'reversibility' => 'обратимо',
                'responsible' => 'cli-demo',
                'mission' => 'Unified cognitive system demonstration',
            ],
            'items' => [
                ['id' => 'demo-item-1', 'kind' => 'lemma', 'summary' => 'first structured input', 'relevance' => 2, 'urgency' => 1, 'ignoreCost' => 1],
                ['id' => 'demo-item-2', 'kind' => 'lemma', 'summary' => 'second structured input', 'relevance' => 1, 'urgency' => 1, 'ignoreCost' => 1],
            ],
            'procedures' => [
                ['procedure_id' => 'knowledge.essence_classify', 'input' => [
                    'definition' => [
                        'concept_id' => 'object:table',
                        'traits' => [
                            ['kind' => 'essential', 'property' => 'work_surface', 'operator' => 'exists', 'expected' => true],
                            ['kind' => 'typical', 'property' => 'leg_count', 'operator' => 'equals', 'expected' => 4],
                        ],
                    ],
                    'observations' => [
                        'work_surface' => ['status' => 'OBSERVED', 'value' => true],
                        'leg_count' => ['status' => 'OBSERVED', 'value' => 3],
                    ],
                ]],
                ['procedure_id' => 'knowledge.graph_rings', 'input' => [
                    'operation' => 'around',
                    'edges' => [
                        ['from' => 'A', 'to' => 'B', 'relation' => 'is_a', 'order' => 1],
                        ['from' => 'B', 'to' => 'C', 'relation' => 'part_of', 'order' => 2],
                    ],
                    'relation_order' => ['is_a' => 1, 'part_of' => 2],
                    'seeds' => ['A'],
                    'max_ring' => 2,
                ]],
                ['procedure_id' => 'learning.corpus_partition', 'input' => [
                    'sources' => [[
                        'source_id' => 'demo-source',
                        'chapters' => [
                            ['title' => 'One', 'text' => 'first chapter'],
                            ['title' => 'Two', 'text' => 'second chapter'],
                        ],
                    ]],
                    'holdout_every' => 2,
                ]],
            ],
        ];
    }

    $databaseOption = isset($options['database']) && is_string($options['database']) ? $options['database'] : ':memory:';
    if ($databaseOption === ':memory:') {
        $pdo = new PDO('sqlite::memory:');
        MemoryDatabase::configure($pdo, 5000);
    } else {
        $databasePath = unifiedCycleResolvePath($databaseOption, $iThinkRoot);
        $directory = dirname($databasePath);
        if (!is_dir($directory) && !mkdir($directory, 0770, true) && !is_dir($directory)) {
            throw new RuntimeException('Cannot create database directory: ' . $directory);
        }
        $pdo = new PDO('sqlite:' . $databasePath);
        MemoryDatabase::configure($pdo, 5000);
    }
    $database = MemoryDatabase::fromPdo($pdo);
    $database->installSchema($iThinkRoot . '/database/schema/001_memory_core.sql');
    $memory = new MemoryRepository($pdo);
    $runtime = new UnifiedMindRuntime([
        'system_id' => isset($options['system-id']) && is_string($options['system-id'])
            ? $options['system-id']
            : 'ithink-unified-mind',
        'memoryRepository' => $memory,
    ]);
    $report = $runtime->runCycle($request);
    if (isset($options['json'])) {
        fwrite(STDOUT, json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL);
    } else {
        $summary = [
            'format' => $report['format'],
            'system_id' => $report['system_id'],
            'cycle' => $report['cycle'],
            'state_sha256' => $report['working_state']['state_sha256'],
            'procedures' => array_map(static fn (array $p): array => [
                'procedure_id' => $p['procedure_id'],
                'status' => $p['status'],
                'verification_status' => $p['verification_status'],
            ], $report['procedures']),
            'memory_commit_totals' => $report['memory_commit_totals'],
            'checkpoint' => $report['checkpoint'],
            'episode' => $report['episode'],
            'decision' => $report['decision'],
            'automatic_fact_promotion' => $report['automatic_fact_promotion'],
            'external_action_authorized' => $report['external_action_authorized'],
        ];
        fwrite(STDOUT, json_encode($summary, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL);
    }
    exit(0);
} catch (Throwable $error) {
    fwrite(STDERR, 'ERROR: ' . $error->getMessage() . PHP_EOL);
    exit(2);
}
