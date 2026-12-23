<?php
declare(strict_types=1);

use IThink\AgiPhp\Brain\Brainstem\UnifiedMindRuntime;
use IThink\AgiPhp\Brain\FrontalLobe\AdaptiveDepthBudget;
use IThink\AgiPhp\Brain\FrontalLobe\KnowledgeGapQuestionPlanner;
use IThink\AgiPhp\Brain\Hippocampus\MemoryShelfClassifier;
use IThink\AgiPhp\Brain\LimbicSystem\ValueRuleEvaluator;
use IThink\AgiPhp\Brain\Thalamus\InternalProcedureCatalog;
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\MemoryRepository;

require_once dirname(__DIR__) . '/src/autoload.php';

function extendedCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$planner = new KnowledgeGapQuestionPlanner();
$planInput = [
    'concepts' => [
        [
            'concept_id' => 'concept:artifact',
            'label' => 'artifact',
            'slots' => [
                ['slot' => 'material', 'rel' => 'made_of', 'range' => 'material', 'filled' => false],
                ['slot' => 'mass', 'rel' => null, 'filled' => true],
            ],
            'relation_count' => 1,
            'is_artifact' => true,
            'purpose_known' => false,
        ],
        [
            'concept_id' => 'concept:living',
            'label' => 'living',
            'slots_total' => 2,
            'slots_filled' => 2,
            'relation_count' => 6,
            'has_actions' => true,
            'motive_known' => false,
        ],
        [
            'concept_id' => 'concept:complete',
            'label' => 'complete',
            'slots_total' => 2,
            'slots_filled' => 2,
            'relation_count' => 6,
        ],
    ],
    'unclear' => ['an unclear fragment'],
    'limit' => 3,
    'templates' => [
        'field:made_of' => 'What material makes %s?',
        'arch' => 'What parts and links does %s have?',
        'purpose' => 'What is %s for?',
        'motive' => 'Why does %s act?',
        'unclear' => 'What does "{label}" mean?',
    ],
];
$beforePlanInput = $planInput;
$plan = $planner->plan($planInput);
extendedCheck($planInput === $beforePlanInput, 'Gap planner must not mutate its input.');
extendedCheck($plan['format'] === KnowledgeGapQuestionPlanner::FORMAT, 'Gap planner format must be versioned.');
extendedCheck($plan['selected_count'] === 3, 'Gap planner must apply the explicit limit.');
extendedCheck($plan['total_candidate_gaps'] >= 5, 'Gap planner must report all candidate gaps before deduplication and limit.');
extendedCheck($plan['truth_inference_performed'] === false && $plan['external_lookup_performed'] === false, 'Gap planner must not lookup or infer truth.');
$conceptIds = array_column($plan['questions'], 'concept_id');
extendedCheck(count(array_filter($conceptIds, static fn ($id): bool => $id !== null)) === count(array_unique(array_filter($conceptIds, static fn ($id): bool => $id !== null))), 'At most one question per concept must be selected.');
extendedCheck($plan['questions'][0]['question'] !== null, 'Explicit template must render the candidate question.');
$planAgain = $planner->plan($planInput);
extendedCheck($planAgain === $plan, 'Gap planner result must be deterministic.');

$badConfig = false;
try {
    $planner->plan(['concepts' => [], 'config' => ['relation_scale' => 0]]);
} catch (InvalidArgumentException) {
    $badConfig = true;
}
extendedCheck($badConfig, 'Invalid gap planner config must be rejected.');

$budgetResolver = new AdaptiveDepthBudget();
$budgets = [
    'fast' => ['ring' => 1, 'nodes' => 20, 'chain' => 1],
    'normal' => ['ring' => 2, 'nodes' => 0, 'chain' => 3],
    'deep' => ['ring' => 5, 'nodes' => 500, 'chain' => 10],
    'max' => ['ring' => 0, 'nodes' => 0, 'chain' => 0],
];
$normalBudget = $budgetResolver->resolve('normal', $budgets);
extendedCheck($normalBudget['resolved_level'] === 'normal', 'Known depth level must resolve directly.');
extendedCheck($normalBudget['budgets']['nodes']['unlimited'] === true && $normalBudget['budgets']['nodes']['effective'] === null, 'Zero budget must resolve as unlimited.');
extendedCheck($normalBudget['budgets']['ring']['effective'] === 2, 'Positive budget must resolve to raw integer.');
$fallbackBudget = $budgetResolver->resolve('unknown-level', $budgets);
extendedCheck($fallbackBudget['resolved_level'] === 'normal' && $fallbackBudget['fallback_applied'] === true, 'Unknown level must fall back without guessing budgets.');
$missingBudget = false;
try {
    $budgetResolver->resolve('deep', ['normal' => ['ring' => 1]]);
} catch (InvalidArgumentException) {
    $missingBudget = true;
}
extendedCheck($missingBudget, 'Missing explicit budget for resolved level must be rejected.');
$negativeBudget = false;
try {
    $budgetResolver->resolve('normal', ['normal' => ['ring' => -1]]);
} catch (InvalidArgumentException) {
    $negativeBudget = true;
}
extendedCheck($negativeBudget, 'Negative budget must be rejected.');

$shelfClassifier = new MemoryShelfClassifier();
$records = [
    ['record_id' => 'r-useful-claim', 'text' => 'стол принадлежит мебели', 'kind' => 'claim', 'seen' => 1, 'known_ratio' => 85, 'genus_known' => true, 'subject_noun' => true],
    ['record_id' => 'r-review-personal', 'text' => 'я думаю это стол', 'kind' => 'note', 'seen' => 1, 'known_ratio' => 80],
    ['record_id' => 'r-junk-latin', 'text' => 'foreign latin text', 'kind' => 'note', 'seen' => 3, 'known_ratio' => 100],
    ['record_id' => 'r-junk-garbage', 'text' => 'словооо', 'kind' => 'note', 'seen' => 1, 'known_ratio' => 100],
    ['record_id' => 'r-conflict-claim', 'text' => 'стол неизвестен', 'kind' => 'claim', 'seen' => 2, 'known_ratio' => 90, 'genus_known' => false, 'subject_noun' => true],
    ['record_id' => 'r-review-low-ratio', 'text' => 'непонятный набор слов', 'kind' => 'note', 'seen' => 1, 'known_ratio' => 20],
    ['record_id' => 'r-useful-repeat', 'text' => 'простой повторяемый факт', 'kind' => 'note', 'seen' => 3, 'known_ratio' => 75],
    ['record_id' => 'r-review-unknown', 'text' => 'простая заметка', 'kind' => 'note', 'seen' => 1],
];
$beforeRecords = $records;
$classification = $shelfClassifier->classify($records);
extendedCheck($records === $beforeRecords, 'Memory shelf classifier must not mutate its input.');
extendedCheck($classification['counts']['junk'] === 2, 'Latin-only and garbage records must be shelved as junk.');
extendedCheck($classification['counts']['conflict'] === 1, 'Contradicted claim structure must be shelved as conflict.');
extendedCheck($classification['counts']['useful'] === 2, 'Structured and repeated high-ratio records must be shelved as useful.');
extendedCheck($classification['counts']['review'] === 3, 'Uncertain records must remain on review shelf.');
extendedCheck($classification['promotion_performed'] === false && $classification['input_mutated'] === false, 'Shelf triage must never mutate or promote records.');
$byRecord = [];
foreach ($classification['results'] as $result) {
    $byRecord[$result['record_id']] = $result;
}
extendedCheck($byRecord['r-useful-claim']['shelf'] === 'useful' && $byRecord['r-useful-claim']['status'] === 'SHELF_CANDIDATE_ONLY', 'Shelf result must stay candidate-only.');

$valueEvaluator = new ValueRuleEvaluator();
$facts = [
    'request' => ['intent' => 'help', 'risk' => 2],
    'impact' => ['people' => 5],
];
$rules = [
    ['rule_id' => 'v1', 'value' => 'care', 'when' => ['request.intent' => 'help'], 'weight' => 4],
    ['rule_id' => 'v2', 'value' => 'care', 'when' => ['impact.people' => ['op' => 'gte', 'value' => 1]], 'weight' => 3],
    ['rule_id' => 'v3', 'value' => 'safety', 'when' => ['request.risk' => ['op' => 'lt', 'value' => 3]], 'weight' => 2],
    ['rule_id' => 'v4', 'value' => 'harm', 'when' => ['request.intent' => 'attack'], 'weight' => -10],
    ['rule_id' => 'v5', 'value' => 'deception', 'when' => ['request.intent' => ['op' => 'in', 'value' => ['help', 'inform']]], 'weight' => -1],
];
$beforeFacts = $facts;
$beforeRules = $rules;
$evaluation = $valueEvaluator->evaluate($facts, $rules, ['care', 'safety', 'harm', 'deception']);
extendedCheck($facts === $beforeFacts && $rules === $beforeRules, 'Value evaluator must not mutate input.');
extendedCheck($evaluation['serves'] === ['care' => 7, 'safety' => 2], 'Served values must be summed and ordered deterministically.');
extendedCheck($evaluation['against'] === ['deception' => -1], 'Only matched negative rules must appear in against.');
extendedCheck(array_key_exists('deception', $evaluation['against']), 'Matched negative value must be reported.');
extendedCheck($evaluation['top'] === 'care', 'Top served value must be the highest weighted positive value.');
extendedCheck($evaluation['decision_performed'] === false && $evaluation['authority_granted'] === false, 'Value evaluation must not decide or authorize.');
$badOperator = false;
try {
    $valueEvaluator->evaluate(['x' => 1], [['value' => 'v', 'when' => ['x' => ['op' => 'unknown_op', 'value' => 1]], 'weight' => 1]]);
} catch (InvalidArgumentException) {
    $badOperator = true;
}
extendedCheck($badOperator, 'Unsupported value rule operator must be rejected.');

$registry = InternalProcedureCatalog::createRegistry();
$ids = array_column($registry->descriptors(), 'id');
foreach (['planning.knowledge_gap_questions', 'executive.depth_budget', 'memory.shelf_classify', 'values.evaluate_rules'] as $procedureId) {
    extendedCheck(in_array($procedureId, $ids, true), 'Extended procedure must be registered: ' . $procedureId);
}

$iThinkRoot = dirname(__DIR__, 2);
$pdo = new PDO('sqlite::memory:');
MemoryDatabase::configure($pdo, 5000);
$database = MemoryDatabase::fromPdo($pdo);
$database->installSchema($iThinkRoot . '/database/schema/001_memory_core.sql');
$runtime = new UnifiedMindRuntime([
    'system_id' => 'extended-capabilities-system',
    'memoryRepository' => new MemoryRepository($pdo),
]);
$cycle = $runtime->runCycle([
    'goal' => ['question' => 'Run extended internal capabilities through the single runtime'],
    'procedures' => [
        ['procedure_id' => 'planning.knowledge_gap_questions', 'input' => $planInput],
        ['procedure_id' => 'executive.depth_budget', 'input' => ['level' => 'normal', 'budgets' => $budgets]],
        ['procedure_id' => 'memory.shelf_classify', 'input' => ['records' => $records]],
        ['procedure_id' => 'values.evaluate_rules', 'input' => ['facts' => $facts, 'rules' => $rules, 'value_order' => ['care', 'safety', 'harm', 'deception']]],
    ],
]);
extendedCheck(count($cycle['procedures']) === 4, 'Extended runtime cycle must report all four procedures.');
foreach ($cycle['procedures'] as $report) {
    extendedCheck($report['status'] === 'COMPLETED', 'Extended procedure must complete: ' . $report['procedure_id']);
}
extendedCheck($cycle['automatic_fact_promotion'] === false && $cycle['external_action_authorized'] === false, 'Extended runtime must preserve non-promotion and no external action.');
extendedCheck($cycle['memory_commit_totals']['proposals_total'] === 0, 'Pure analytical procedures must not fabricate memory proposals.');

echo "PASS: extended brain capabilities fixtures.\n";
