<?php
declare(strict_types=1);

/**
 * IThink AGI_php — minimal usage example.
 * Run: php examples/demo.php
 */

require_once __DIR__ . '/../src/autoload.php';
require_once __DIR__ . '/../src/Lemma.php';
require_once __DIR__ . '/../src/GoalStack.php';
require_once __DIR__ . '/../src/Workspace.php';
require_once __DIR__ . '/../src/TickCard.php';
require_once __DIR__ . '/../src/PredictiveLoop.php';
require_once __DIR__ . '/../src/Router.php';
require_once __DIR__ . '/../src/ConfidenceAssessor.php';
require_once __DIR__ . '/../src/ConflictAnalyzer.php';
require_once __DIR__ . '/../src/Engine.php';
require_once __DIR__ . '/../src/Memory/EpisodicBuffer.php';
require_once __DIR__ . '/../src/Memory/StructuredStore.php';

use IThink\AgiPhp\Engine;
use IThink\AgiPhp\GoalRecord;

$e = new Engine();
$goal = new GoalRecord(
    question: 'Why is the OpenGL context not created in MirGLView?',
    whyImportant: 'without a context there is no renderer and no viewport',
    successCriterion: 'cause identified and fix proposed',
    hardConstraints: 'do not change CBridge/MirEngine architecture',
    errorCost: 'high',
    reversibility: 'обратимо',
    responsible: 'engineering lead',
    mission: 'MIR 4D engineering platform',
);

$card = $e->runTick([
    'goalRecord' => $goal,
    'lemmas' => [
        ['id' => 'L-1', 'formulation' => 'OpenGL context not created on MirGLView launch', 'type' => 'O'],
        ['id' => 'L-2', 'formulation' => 'CVDisplayLink callback is not on main thread', 'type' => 'F'],
        ['id' => 'L-3', 'formulation' => 'SwiftUI View lifecycle not synced with OpenGL context lifecycle', 'type' => 'C'],
    ],
    'hasModel' => true,
    'checkableDataExists' => true,
    'observation' => 'context created after moving init to applicationDidFinishLaunching',
    'observationSource' => 'rebuild log',
]);

echo "Tick {$card->number()}\n";
echo "Goal: {$card->goal}\n";
echo "Processor: {$card->processor}\n";
echo "Prediction: {$card->predict}\n";
echo "Broadcast active: " . implode(', ', $card->workspaceActive) . "\n";
echo "Error: {$card->error}\n";
echo "Episode: {$card->episodeId}\n";
echo "Learn: {$card->learnNotes}\n";