#!/usr/bin/env php
<?php
declare(strict_types=1);

/**
 * IThink AGI PHP — CLI entry point.
 *
 * Usage:
 *   php bin/ithink.php tick [--goal "question"] [--lemmas '["id":"L-1","formulation":"..."]']
 *
 * This is an L1 research implementation per IThink recipes:
 *   MVP cycle (00), Unified Tick (15), Predictive Loop (11),
 *   Workspace/Broadcast (12), Router (13), Memory (14), Conflict (103), Confidence (63).
 */

// Autoload: prefer Composer, fallback to project autoloader
$vendorAutoload = __DIR__ . '/../vendor/autoload.php';
$projectAutoload = __DIR__ . '/../src/autoload.php';

if (is_file($vendorAutoload)) {
    require_once $vendorAutoload;
} elseif (is_file($projectAutoload)) {
    require_once $projectAutoload;
} else {
    fwrite(STDERR, "ERROR: No autoloader found. Run 'composer install' in AGI_php/ or ensure src/autoload.php exists.\n");
    exit(1);
}

// Lemma.php defines LemmaType, LemmaLayer and Lemma in one file; class-name autoloading cannot resolve
// IThink\AgiPhp\LemmaType -> LemmaType.php, so require the file explicitly.
require_once __DIR__ . '/../src/Lemma.php';
// Multi-class source files (class name ≠ file name) required explicitly, same pattern as Lemma.php.
foreach (['Contracts', 'Provenance', 'LineageGraph', 'Al030ProvenanceProjection', 'Al030EnvelopeProjectionNormalizer', 'ForecastLedger', 'PredictionErrorDiagnosis', 'TimeAlignment', 'WorldState', 'BudgetAllocator', 'Coordinator', 'Observability', 'CapabilityRegistry', 'TransitionPredictor', 'PredictionErrorLearner', 'VerticalSlice', 'AffordanceModel', 'RelationNetwork', 'ThinkingOperators', 'InductiveRuleDiscovery', 'MetaRuleManager', 'EstimandCompiler', 'SkillLifecycle', 'WorldModelSufficiency', 'SpatiotemporalModel', 'GeneralKnowledge'] as $modFile) {
    require_once __DIR__ . '/../src/' . $modFile . '.php';
}

use IThink\AgiPhp\Engine;
use IThink\AgiPhp\GoalRecord;
use IThink\AgiPhp\GeneralKnowledge;
use IThink\AgiPhp\Lemma;
use IThink\AgiPhp\LemmaType;
use IThink\AgiPhp\LemmaLayer;
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\MemoryRepository;
use IThink\AgiPhp\Memory\MemoryBootstrap;

function printUsage(): void
{
    echo <<<USAGE
IThink AGI PHP — Cognitive Engine CLI (L1 research implementation)

Commands:
  tick     Run a single cognitive tick
  demo     Run a built-in demonstration (MVP steps → tick sequence)
  slice    Run 00BC §6 vertical-slice fixture (AL-74/75/85/86/106/108/109/110/111/112/128/129)
  slice2   Run batch-2 chain (AL-107..127) on one Engine tick
  help     Show this help

Options for 'tick':
  --goal STRING        Question to answer (GoalRecord.question)
  --why STRING         Why the goal is important
  --criterion STRING   Success criterion (GoalRecord.successCriterion)
  --lemmas JSON        Array of lemma objects: [{"id":"L-1","formulation":"...","type":"F","source":"..."}]
  --operations-research JSON  Explicit civilian OR model: transportation, mm1_queue, economic_order_quantity or critical_path
  --model BOOL         Whether a model exists (default: false)
  --verify BOOL        Whether verification exists (default: false)
  --output FORMAT      Output format: json|text (default: json)

Examples:
  php bin/ithink.php tick --goal "Почему не работает рендеринг?" --criterion "найдена причина и предложено исправление" --lemmas '[{"id":"L-1","formulation":"OpenGL контекст не создаётся","type":"O","source":"log.txt"}]'
  php bin/ithink.php tick --goal "Распределить запас между пунктами обслуживания" --operations-research '{"operation":"transportation","supply":{"Plant-A":4},"demand":{"Clinic-X":4},"routes":[{"from":"Plant-A","to":"Clinic-X","unit_cost":3}]}'
  php bin/ithink.php tick --goal "Проверить граф работ" --operations-research '{"operation":"critical_path","tasks":{"A":{"duration":3},"B":{"duration":2,"predecessors":["A"]}}}'
  php bin/ithink.php demo
USAGE;
}

$argv = $_SERVER['argv'] ?? [];
if (count($argv) < 2) {
    printUsage();
    exit(0);
}

$cmd = $argv[1];

if ($cmd === 'help') {
    printUsage();
    exit(0);
}

// Parse common options
$options = [];
for ($i = 2; $i < count($argv); $i++) {
    $arg = $argv[$i];
    if (str_starts_with($arg, '--')) {
        $key = substr($arg, 2);
        $val = true;
        if ($i + 1 < count($argv) && !str_starts_with($argv[$i + 1], '--')) {
            $val = $argv[++$i];
        }
        $options[$key] = $val;
    }
}

$memoryPdo = MemoryDatabase::connectFromConfig(__DIR__ . '/../config/memory.php');
$memoryDatabase = MemoryDatabase::fromPdo($memoryPdo);
$memoryDatabase->installSchema(dirname(__DIR__, 2) . '/database/schema/001_memory_core.sql');
$memoryRepository = new MemoryRepository($memoryPdo);
if ($memoryRepository->isEmpty()) {
    MemoryBootstrap::importLegacyKnowledgeDirectory($memoryRepository, __DIR__ . '/../knowledge');
}

$engine = new Engine(['memoryRepository' => $memoryRepository]);

if ($cmd === 'tick') {
    $goalRec = new GoalRecord(
        question: $options['goal'] ?? 'вопрос не задан',
        whyImportant: $options['why'] ?? '',
        successCriterion: $options['criterion'] ?? '',
    );

    $lemmas = [];
    if (!empty($options['lemmas'])) {
        $decoded = json_decode($options['lemmas'], true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            fwrite(STDERR, "ERROR: Invalid JSON for --lemmas: " . json_last_error_msg() . "\n");
            exit(1);
        }
        foreach ($decoded as $l) {
            $type = LemmaType::tryFrom($l['type'] ?? 'F') ?? LemmaType::Fact;
            $lemma = new Lemma(
                id: $l['id'] ?? 'L-' . uniqid(),
                formulation: $l['formulation'] ?? '',
                type: $type,
                source: $l['source'] ?? '',
                sourceQuote: $l['sourceQuote'] ?? '',
                context: $l['context'] ?? '',
                authorBasis: $l['authorBasis'] ?? 'не указано',
                confidence: $l['confidence'] ?? 'неизвестно',
                openQuestion: $l['openQuestion'] ?? '',
                layer: LemmaLayer::Source,
            );
            $lemmas[] = $lemma->toArray();
        }
    }

    $operationsResearch = null;
    if (array_key_exists('operations-research', $options)) {
        if (!is_string($options['operations-research'])) {
            fwrite(STDERR, "ERROR: --operations-research requires a JSON object argument.\n");
            exit(1);
        }
        $operationsResearch = json_decode($options['operations-research'], true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($operationsResearch)) {
            fwrite(STDERR, "ERROR: --operations-research must be a valid JSON object: " . json_last_error_msg() . "\n");
            exit(1);
        }
        if (!isset($operationsResearch['operation']) || !is_string($operationsResearch['operation'])) {
            fwrite(STDERR, "ERROR: --operations-research requires a string field 'operation'.\n");
            exit(1);
        }
    }

    $input = [
        'goalRecord' => $goalRec,
        'lemmas' => $lemmas,
        'hasModel' => filter_var($options['model'] ?? false, FILTER_VALIDATE_BOOLEAN),
        'hasVerification' => filter_var($options['verify'] ?? false, FILTER_VALIDATE_BOOLEAN),
    ];
    if ($operationsResearch !== null) {
        $input['operationsResearch'] = $operationsResearch;
    }

    $tickCard = $engine->runTick($input);
    $result = $tickCard->toArray();

    // ── Answer Extraction (General Knowledge) ──
    // If any lemma's formulation matches a known question, use GeneralKnowledge::resolve.
    $answer = null;
    foreach ($input['lemmas'] ?? [] as $lemmaData) {
        $formulation = $lemmaData['formulation'] ?? '';
        if ($formulation !== '') {
            $knownAnswer = GeneralKnowledge::resolve($formulation);
            if ($knownAnswer !== null) {
                $answer = $knownAnswer;
                break;
            }
        }
    }
    if ($answer !== null) {
        $result['answer'] = $answer;
    } elseif (GeneralKnowledge::isKnown($result['goal'] ?? '')) {
        $result['answer'] = GeneralKnowledge::resolve($result['goal'] ?? '');
    }

    if (($options['output'] ?? 'json') === 'json') {
        echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n";
    } else {
        // Text summary
        echo "=== Tick {$result['tick']} ===\n";
        echo "Goal: {$result['goal']}\n";
        echo "Sense: {$result['sense']}\n";
        echo "Workspace active: " . count($result['workspaceActive']) . " items\n";
        echo "Processor: {$result['processor']}\n";
        echo "Predict: {$result['predict']}\n";
        echo "Act: {$result['act']}\n";
        echo "Error: {$result['error']}\n";
        $confLevel = $result['confidence']['level'] ?? 'n/a';
        $confBasis = $result['confidence']['basis'] ?? 'n/a';
        echo "Confidence: {$confLevel} ({$confBasis})\n";
        echo "Stop condition: {$result['stop_condition']}\n";
        echo "Episode: {$result['episodeId']}\n";
        echo "Learn: {$result['learnNotes']}\n";
        if (!empty($result['answer'])) {
            echo "Answer: {$result['answer']}\n";
        }
    }
    exit(0);
}

if ($cmd === 'demo') {
    echo "=== IThink AGI PHP — DEMO ===\n\n";

    // Tick 1: Input + Model (first tick, no model yet)
    echo "--- Tick 1: Input, Sense, Workspace, Route (no model) ---\n";
    $lemmas1 = [
        [
            'id' => 'L-1',
            'formulation' => 'OpenGL контекст не создаётся при запуске MirGLView',
            'type' => 'O',
            'source' => 'diagnostic.log',
            'sourceQuote' => 'MirEngineCreateOpenGLContext returned null',
            'context' => 'macOS, SwiftUI, CVDisplayLink callback',
            'authorBasis' => 'логи запуска',
            'confidence' => 'высокая',
            'openQuestion' => 'почему CVDisplayLink трэд не может создать контекст',
        ],
        [
            'id' => 'L-2',
            'formulation' => 'CVDisplayLink callback выполняется не в главном потоке',
            'type' => 'F',
            'source' => 'Apple docs',
            'sourceQuote' => 'CVDisplayLink callback runs on a high-priority thread',
            'context' => 'SwiftUI lifecycle',
            'authorBasis' => 'документация Apple',
            'confidence' => 'высокая',
            'openQuestion' => '',
        ],
    ];
    $goal1 = new GoalRecord(
        question: 'Почему не создаётся OpenGL контекст в MirGLView?',
        whyImportant: 'без контекста нет рендерера и вьюпорта',
        successCriterion: 'определена причина и предложено исправление',
        hardConstraints: 'не менять архитектуру CBridge/MirEngine',
        errorCost: 'высокая',
        reversibility: 'обратимо',
        responsible: 'engineering lead',
    );

    $result1 = $engine->runTick([
        'goalRecord' => $goal1,
        'lemmas' => $lemmas1,
        'hasModel' => false,
        'hasVerification' => false,
        'checkableDataExists' => true,
    ]);
    echo json_encode($result1, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n\n";

    // Tick 2: Interpret + Model construction
    echo "--- Tick 2: Interpret, Model, Alt (build model) ---\n";
    $lemmas2 = array_merge($lemmas1, [
        [
            'id' => 'L-3',
            'formulation' => 'SwiftUI View lifecycle не синхронизирован с OpenGL context lifecycle',
            'type' => 'C',
            'source' => 'MIR4DApp.swift analysis',
            'sourceQuote' => 'MirGLView created before window is ready',
            'context' => 'Swift 6 concurrency',
            'authorBasis' => 'статический анализ кода',
            'confidence' => 'средняя',
            'openQuestion' => '',
        ],
    ]);
    $result2 = $engine->runTick([
        'goalRecord' => $goal1,
        'lemmas' => $lemmas2,
        'hasModel' => true,
        'hasVerification' => false,
        'checkableDataExists' => true,
    ]);
    echo json_encode($result2, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n\n";

    // Tick 3: Verify + Predict + Act (full loop)
    echo "--- Tick 3: Verify, Predict, Act, Compare, Broadcast, Learn ---\n";
    $result3 = $engine->runTick([
        'goalRecord' => $goal1,
        'lemmas' => $lemmas2,
        'hasModel' => true,
        'hasVerification' => true,
        'hasPrediction' => true,
        'checkableDataExists' => true,
        'variantsReady' => true,
        'stepClosed' => true,
        'observation' => 'OpenGL context created after moving MirEngine init to applicationDidFinishLaunching',
        'observationSource' => 'rebuild log',
        'patchFormulation' => 'init MirEngine in applicationDidFinishLaunching, not in SwiftUI View init',
        'patchBasis' => 'CVDisplayLink requires valid CGL context from main thread',
    ]);
    echo json_encode($result3, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n\n";

    echo "=== DEMO COMPLETE ===\n";
    exit(0);
}

if ($cmd === 'slice') {
    $report = (new IThink\AgiPhp\VerticalSlice())->run();
    if (($options['output'] ?? 'json') === 'text') {
        echo "=== IThink Vertical Slice (00BC §6, synthetic fixture) ===\n";
        echo "Contract: {$report['contract']['status']}\n";
        echo "Audit: {$report['audit']['status']}\n";
        echo "Diagnosis: {$report['diagnosis']['status']}\n";
        echo "Candidate: {$report['learned']['candidate']['modelDelta']}\n";
        echo "Holdout MAE baseline={$report['learned']['holdout']['baselineMAE']} candidate={$report['learned']['holdout']['candidateMAE']}\n";
        echo "Governance: {$report['governance']['pendingDecision']['decision']} (active unchanged without approval: "
            . ($report['governance']['activeUnchangedWithoutApproval'] ? 'yes' : 'no') . ")\n";
        echo "Limits: " . implode('; ', $report['limits']) . "\n";
    } else {
        echo json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n";
    }
    exit(0);
}

if ($cmd === 'slice2') {
    $report = (new IThink\AgiPhp\Batch2Slice())->run();
    if (($options['output'] ?? 'json') === 'text') {
        $auditCount = $report['audit']['events'] ?? 0;
        echo "=== IThink Batch2 Slice (AL-107..127 chain, Engine tick) ===\n";
        echo "Contract: {$report['contract']['status']}\n";
        echo "Audit: {$auditCount} events\n";
        echo "Diagnosis: {$report['diagnosis']['status']}\n";
        echo "Candidate: {$report['learned']['candidateId']}\n";
        echo "Holdout MAE baseline: n/a (synthetic) candidate: {$report['learned']['candidateId']}\n";
        echo "Governance: {$report['governance']['pendingDecision']} (active unchanged without approval: "
            . ($report['governance']['activeUnchangedWithoutApproval'] ? 'yes' : 'no') . ")\n";
        echo "Limits: " . implode('; ', $report['limits']) . "\n";
    } else {
        echo json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n";
    }
    exit(0);
}

fwrite(STDERR, "ERROR: Unknown command '$cmd'. Use 'help' for usage.\n");
exit(1);