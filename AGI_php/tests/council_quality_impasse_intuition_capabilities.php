<?php
declare(strict_types=1);

use IThink\AgiPhp\Brain\Brainstem\UnifiedMindRuntime;
use IThink\AgiPhp\Brain\Cerebellum\EvaluationRunComparator;
use IThink\AgiPhp\Brain\FrontalLobe\ImpasseResolutionEngine;
use IThink\AgiPhp\Brain\FrontalLobe\InnerCouncilReviewer;
use IThink\AgiPhp\Brain\FrontalLobe\QuestionHintRanker;
use IThink\AgiPhp\Brain\Thalamus\InternalProcedureCatalog;
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\MemoryRepository;

require_once dirname(__DIR__) . '/src/autoload.php';

function councilCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$reviewer = new InnerCouncilReviewer();
$rules = [
    ['role' => 'inventor', 'feature' => 'functions_open', 'op' => '>', 'value' => 0, 'force' => 'veto', 'fix' => 'close_functions', 'code' => 'INV-OPEN'],
    ['role' => 'inventor', 'feature' => 'stages', 'op' => '>', 'value' => 10, 'force' => 'note', 'fix' => '', 'code' => 'INV-STAGES'],
    ['role' => 'analyst', 'feature' => 'fea_safety', 'op' => '<', 'value' => 1.2, 'force' => 'absolute', 'fix' => 'strengthen', 'code' => 'ANL-FEA'],
    ['role' => 'analyst', 'feature' => 'efficiency', 'op' => '<', 'value' => 0.5, 'force' => 'note', 'fix' => '', 'code' => 'ANL-EFF'],
    ['role' => 'technologist', 'feature' => 'setups', 'op' => '>', 'value' => 5, 'force' => 'veto', 'fix' => 'reduce_setups', 'code' => 'TECH-SETUP'],
    ['role' => 'safety', 'feature' => 'risks_open', 'op' => '>', 'value' => 0, 'force' => 'absolute', 'fix' => 'close_risk', 'code' => 'SAFE-RISK'],
    ['role' => 'safety', 'feature' => 'load_fall', 'op' => '>', 'value' => 0.5, 'force' => 'absolute', 'fix' => 'prevent_fall', 'code' => 'SAFE-FALL'],
];
$goodDossier = [
    'id' => 'cand-good',
    'functions' => ['required' => ['f1', 'f2'], 'closed' => ['f1', 'f2']],
    'checks' => [['ok' => true, 'safety' => 0.9], ['ok' => true, 'safety' => 0.8]],
    'i4' => ['clash' => 0, 'trapped_parts' => [], 'no_access' => []],
    'dfm' => ['unmachinable' => 0, 'setups' => 2, 'nonstandard' => 0],
    'safety' => ['risks' => [], 'load_fall' => false],
    'metrics' => ['stages' => 3, 'efficiency' => 0.8],
    'f2' => ['minSafetyFactor' => 1.5],
];
$features = InnerCouncilReviewer::features($goodDossier);
councilCheck($features['functions_open'] === 0.0 && $features['stages'] === 3.0 && $features['check_failed'] === 0.0 && $features['min_safety'] === 0.8, 'Council features must summarize functions, metrics and checks.');
councilCheck($features['risks_open'] === 0.0 && $features['load_fall'] === 0.0 && $features['fea_safety'] === 1.5 && $features['setups'] === 2.0, 'Council features must summarize risks, safety and dfm.');
$missingFeatures = InnerCouncilReviewer::features(['id' => 'x']);
councilCheck($missingFeatures['functions_open'] === null && $missingFeatures['check_failed'] === null && $missingFeatures['clash'] === null && $missingFeatures['risks_open'] === null, 'Absent sections must yield null features.');

$goodInput = ['dossier' => $goodDossier, 'rules' => $rules];
$beforeGood = $goodInput;
$goodReview = $reviewer->review($goodInput);
councilCheck($goodInput === $beforeGood, 'Council review must not mutate input.');
councilCheck($goodReview['format'] === InnerCouncilReviewer::FORMAT && $goodReview['status'] === 'COUNCIL_REVIEW_CANDIDATE_ONLY', 'Council result must be versioned and candidate-only.');
councilCheck($goodReview['verdict'] === 'accept' && $goodReview['vetoes'] === [] && $goodReview['fixes'] === [], 'Clean dossier must be accepted without vetoes.');
foreach ($goodReview['roles'] as $role => $state) {
    councilCheck($state['vote'] === 'for' && $state['findings'] === [] && $state['missing'] === [], 'Clean role must vote for without missing evidence: ' . $role);
}

$badDossier = [
    'id' => 'cand-bad',
    'functions' => ['required' => ['f1', 'f2'], 'closed' => []],
    'checks' => [['ok' => false, 'safety' => 0.4]],
    'i4' => ['clash' => 1, 'trapped_parts' => ['p1'], 'no_access' => ['a1']],
    'dfm' => ['unmachinable' => 1, 'setups' => 8, 'nonstandard' => 2],
    'safety' => ['risks' => [['id' => 'r1'], ['id' => 'r2', 'closed' => true]], 'load_fall' => true],
    'metrics' => ['stages' => 12, 'efficiency' => 0.3],
    'f2' => ['minSafetyFactor' => 1.0],
];
$badReview = $reviewer->review(['dossier' => $badDossier, 'rules' => $rules]);
councilCheck($badReview['verdict'] === 'reject', 'Absolute veto must reject dossier.');
councilCheck($badReview['roles']['inventor']['vote'] === 'veto' && $badReview['roles']['analyst']['vote'] === 'absolute_veto' && $badReview['roles']['technologist']['vote'] === 'veto' && $badReview['roles']['safety']['vote'] === 'absolute_veto', 'Role votes must reflect veto severity.');
councilCheck(count($badReview['vetoes']) === 5, 'Every absolute/veto finding must be listed as veto.');
councilCheck($badReview['fixes'] === ['close_functions', 'strengthen', 'reduce_setups', 'close_risk', 'prevent_fall'], 'Fixes must follow rule order and exclude note findings.');
$inventorFindings = array_column($badReview['roles']['inventor']['findings'], 'code');
councilCheck($inventorFindings === ['INV-OPEN', 'INV-STAGES'], 'Role findings must preserve all matched rule codes.');
$noteFinding = $badReview['roles']['inventor']['findings'][1];
councilCheck($noteFinding['force'] === 'note' && $noteFinding['value'] === 12.0 && $noteFinding['limit'] === 10.0, 'Finding must preserve feature value, limit and force.');

$missingReview = $reviewer->review([
    'dossier' => ['id' => 'cand-missing'],
    'rules' => [$rules[0]],
]);
councilCheck($missingReview['verdict'] === 'insufficient' && $missingReview['roles']['inventor']['vote'] === 'no_evidence' && $missingReview['roles']['inventor']['missing'] === ['functions_open'], 'Missing required evidence must yield no_evidence rather than acceptance.');
$noteOnlyReview = $reviewer->review([
    'dossier' => $goodDossier,
    'rules' => [['role' => 'inventor', 'feature' => 'stages', 'op' => '>', 'value' => 2, 'force' => 'note', 'fix' => 'ignored_fix', 'code' => 'NOTE']],
]);
councilCheck($noteOnlyReview['verdict'] === 'accept_notes' && $noteOnlyReview['vetoes'] === [] && $noteOnlyReview['fixes'] === [], 'Note finding must yield accept_notes without fix or veto.');

$secondGood = $goodDossier;
$secondGood['id'] = 'cand-0';
$rankingInput = ['dossiers' => [$badDossier, $goodDossier, $secondGood], 'rules' => $rules];
$beforeRanking = $rankingInput;
$ranking = $reviewer->rank($rankingInput);
councilCheck($rankingInput === $beforeRanking, 'Council ranking must not mutate input.');
councilCheck($ranking['status'] === 'COUNCIL_RANKING_CANDIDATE_ONLY' && array_column($ranking['ranking'], 'candidate') === ['cand-0', 'cand-good', 'cand-bad'], 'Ranking must order by verdict, veto count and candidate id.');
$badCouncilRule = false;
try {
    $reviewer->review(['dossier' => $goodDossier, 'rules' => [['role' => 'unknown', 'feature' => 'stages', 'op' => '>', 'value' => 1, 'force' => 'note']]]);
} catch (InvalidArgumentException) {
    $badCouncilRule = true;
}
councilCheck($badCouncilRule, 'Unknown council role must be rejected.');
$badCouncilFeature = false;
try {
    $reviewer->review(['dossier' => $goodDossier, 'rules' => [['role' => 'inventor', 'feature' => 'nope', 'op' => '>', 'value' => 1, 'force' => 'note']]]);
} catch (InvalidArgumentException) {
    $badCouncilFeature = true;
}
councilCheck($badCouncilFeature, 'Unknown council feature must be rejected.');

$comparator = new EvaluationRunComparator();
$suiteHash = str_repeat('a', 64);
$evaluatorHash = str_repeat('b', 64);
$baseArtifact = str_repeat('c', 64);
$candidateArtifact = str_repeat('d', 64);
$environment = ['runtime' => 'php', 'platform' => 'test', 'storage' => 'memory', 'budget' => 100];
$makeRun = static function (array $cases, string $artifact, bool $complete = true, int $total = 3) use ($suiteHash, $evaluatorHash, $environment): array {
    return [
        'format' => EvaluationRunComparator::FORMAT,
        'suite' => ['id' => 'suite-1', 'hash' => $suiteHash, 'evaluator_hash' => $evaluatorHash, 'total' => $total],
        'environment' => $environment,
        'artifact_hash' => $artifact,
        'complete' => $complete,
        'cases' => $cases,
    ];
};
$baseRun = $makeRun([
    ['id' => 'c1', 'status' => 'pass'],
    ['id' => 'c2', 'status' => 'pass'],
    ['id' => 'c3', 'status' => 'fail'],
], $baseArtifact);
$normalized = EvaluationRunComparator::normalize($baseRun);
councilCheck($normalized['format'] === EvaluationRunComparator::FORMAT && $normalized['cases'] === ['c1' => 'pass', 'c2' => 'pass', 'c3' => 'fail'], 'Normalize must sort cases map by id.');
councilCheck($normalized['suite']['total'] === 3 && $normalized['complete'] === true, 'Normalize must retain suite and completeness.');
$improvedRun = $makeRun([
    ['id' => 'c1', 'status' => 'pass'],
    ['id' => 'c2', 'status' => 'pass'],
    ['id' => 'c3', 'status' => 'pass'],
], $candidateArtifact);
$comparisonInput = ['base' => $baseRun, 'candidate' => $improvedRun];
$beforeComparison = $comparisonInput;
$improved = $comparator->compare($comparisonInput);
councilCheck($comparisonInput === $beforeComparison, 'Comparison must not mutate input.');
councilCheck($improved['format'] === EvaluationRunComparator::COMPARISON_FORMAT && $improved['verdict'] === 'improved' && $improved['reason'] === 'no_regressions_on_reported_cases', 'Passing failed case without regressions must improve.');
councilCheck($improved['improved'] === ['c3'] && $improved['regressed'] === [] && $improved['incomplete'] === [], 'Improvement must list exact changed case.');
councilCheck($improved['baseline_passed'] === 2 && $improved['candidate_passed'] === 3 && $improved['total'] === 3, 'Comparison must count passed cases.');
councilCheck($improved['source'] === 'submitted_reports' && $improved['verified'] === false && $improved['activation_allowed'] === false, 'Comparison must never verify or activate.');

$regressedRun = $makeRun([
    ['id' => 'c1', 'status' => 'fail'],
    ['id' => 'c2', 'status' => 'pass'],
    ['id' => 'c3', 'status' => 'pass'],
], $candidateArtifact);
$regressed = $comparator->compare(['base' => $baseRun, 'candidate' => $regressedRun]);
councilCheck($regressed['verdict'] === 'regressed' && $regressed['reason'] === 'case_regression' && $regressed['regressed'] === ['c1'] && $regressed['improved'] === ['c3'], 'Any regression must yield regressed despite improvements.');
$equalRun = $makeRun([
    ['id' => 'c1', 'status' => 'pass'],
    ['id' => 'c2', 'status' => 'pass'],
    ['id' => 'c3', 'status' => 'fail'],
], $candidateArtifact);
$equal = $comparator->compare(['base' => $normalized, 'candidate' => $equalRun]);
councilCheck($equal['verdict'] === 'equal' && $equal['reason'] === 'no_case_improved', 'Unchanged cases with new artifact must be equal.');
$inconsistent = $comparator->compare(['base' => $baseRun, 'candidate' => $makeRun([
    ['id' => 'c1', 'status' => 'pass'],
    ['id' => 'c2', 'status' => 'pass'],
    ['id' => 'c3', 'status' => 'pass'],
], $baseArtifact)]);
councilCheck($inconsistent['verdict'] === 'inconsistent' && $inconsistent['reason'] === 'same_artifact_different_results', 'Same artifact with changed cases must be inconsistent.');
$incompleteRun = $makeRun([
    ['id' => 'c1', 'status' => 'pass'],
    ['id' => 'c2', 'status' => 'skipped'],
    ['id' => 'c3', 'status' => 'pass'],
], $candidateArtifact);
$incomplete = $comparator->compare(['base' => $baseRun, 'candidate' => $incompleteRun]);
councilCheck($incomplete['verdict'] === 'insufficient_evidence' && $incomplete['reason'] === 'incomplete_run' && $incomplete['incomplete'] === ['c2'], 'Skipped case must make comparison insufficient due to incomplete run.');
$incompletePartial = $makeRun([
    ['id' => 'c1', 'status' => 'pass'],
    ['id' => 'c2', 'status' => 'pass'],
    ['id' => 'c3', 'status' => 'pass'],
], $candidateArtifact, false);
$missingCase = $makeRun([
    ['id' => 'c1', 'status' => 'pass'],
    ['id' => 'c2', 'status' => 'pass'],
], $candidateArtifact, false);
$partialComparison = $comparator->compare(['base' => $incompletePartial, 'candidate' => $missingCase]);
councilCheck($partialComparison['verdict'] === 'not_comparable' && $partialComparison['reason'] === 'different_cases', 'Different case ids must be not comparable.');
$differentSuite = $baseRun;
$differentSuite['suite']['hash'] = str_repeat('e', 64);
$notComparable = $comparator->compare(['base' => $baseRun, 'candidate' => $differentSuite]);
councilCheck($notComparable['verdict'] === 'not_comparable' && $notComparable['reason'] === 'different_suite_or_environment', 'Different suite must be not comparable.');
$badRun = false;
try {
    EvaluationRunComparator::normalize(array_merge($baseRun, ['format' => 'wrong']));
} catch (InvalidArgumentException) {
    $badRun = true;
}
councilCheck($badRun, 'Wrong report format must be rejected.');
$badHash = false;
try {
    $badHashRun = $baseRun;
    $badHashRun['suite']['hash'] = 'short';
    EvaluationRunComparator::normalize($badHashRun);
} catch (InvalidArgumentException) {
    $badHash = true;
}
councilCheck($badHash, 'Short suite hash must be rejected.');
$duplicateCase = false;
try {
    EvaluationRunComparator::normalize($makeRun([
        ['id' => 'c1', 'status' => 'pass'],
        ['id' => 'c1', 'status' => 'fail'],
        ['id' => 'c3', 'status' => 'fail'],
    ], $baseArtifact));
} catch (InvalidArgumentException) {
    $duplicateCase = true;
}
councilCheck($duplicateCase, 'Duplicate case id must be rejected.');
$completeMismatch = false;
try {
    EvaluationRunComparator::normalize($makeRun([
        ['id' => 'c1', 'status' => 'pass'],
        ['id' => 'c2', 'status' => 'pass'],
    ], $baseArtifact, true, 3));
} catch (InvalidArgumentException) {
    $completeMismatch = true;
}
councilCheck($completeMismatch, 'Complete run with fewer cases than total must be rejected.');

$impasse = new ImpasseResolutionEngine();
councilCheck(ImpasseResolutionEngine::fromOutcome('goal_failed') === 'execution_failure', 'Goal failure must map to execution failure.');
councilCheck(ImpasseResolutionEngine::fromOutcome('no_change', ['blocked' => true]) === 'insufficient_evidence', 'Blocked no-change must map to insufficient evidence.');
councilCheck(ImpasseResolutionEngine::fromOutcome('no_change', ['blocked' => false]) === null, 'Unblocked no-change is not an impasse.');
councilCheck(ImpasseResolutionEngine::fromOutcome('other') === null, 'Unknown outcome must not become an impasse.');
$strategyReport = $impasse->perform(['operation' => 'strategy', 'impasse_kind' => 'no_operator']);
councilCheck($strategyReport['result'] === 'analogy_or_seek', 'Default strategy must match impasse kind.');
$overrideStrategy = $impasse->perform(['operation' => 'strategy', 'impasse_kind' => 'no_operator', 'config' => ['strategies' => ['no_operator' => 'custom_strategy']]]);
councilCheck($overrideStrategy['result'] === 'custom_strategy', 'Explicit strategy override must apply.');

$emptyState = ['subgoals' => [], 'recipes' => []];
$raiseInput = [
    'operation' => 'raise',
    'state' => $emptyState,
    'session' => 's1',
    'impasse_kind' => 'no_operator',
    'subject_ref' => '  task:fix  ',
    'evidence' => ['schema' => 'schema:seat', 'blocked' => false],
    'now' => 100,
];
$beforeRaiseInput = $raiseInput;
$raised = $impasse->perform($raiseInput);
councilCheck($raiseInput === $beforeRaiseInput, 'Impasse raise must not mutate input state.');
$raisedResult = $raised['result'];
$expectedSubgoalId = 'sg:' . substr(sha1("s1\0no_operator\0task:fix"), 0, 16);
councilCheck($raisedResult['reused'] === false && $raisedResult['subgoal']['id'] === $expectedSubgoalId, 'Raise must derive deterministic subgoal id.');
councilCheck($raisedResult['subgoal']['state'] === 'open' && $raisedResult['subgoal']['attempts'] === 1 && $raisedResult['subgoal']['strategy'] === 'analogy_or_seek', 'New impasse must create open subgoal with strategy.');
councilCheck($raisedResult['subgoal']['subject_ref'] === 'task:fix' && $raisedResult['subgoal']['outcome'] === ['evidence' => ['schema:seat', '']], 'Raise must trim subject and record evidence.');
councilCheck($raisedResult['state']['subgoals'][$expectedSubgoalId]['created_at'] === 100 && $raisedResult['state']['subgoals'][$expectedSubgoalId]['updated_at'] === 100, 'Raise must keep explicit timestamps.');
$raisedAgain = $impasse->perform(array_merge($raiseInput, ['state' => $raisedResult['state'], 'now' => 110]));
councilCheck($raisedAgain['result']['subgoal']['attempts'] === 2 && count($raisedAgain['result']['state']['subgoals']) === 1, 'Repeated impasse must increment attempts without duplicate subgoal.');
councilCheck($raisedAgain['result']['state']['subgoals'][$expectedSubgoalId]['created_at'] === 100 && $raisedAgain['result']['state']['subgoals'][$expectedSubgoalId]['updated_at'] === 110, 'Repeated raise must preserve created_at and update updated_at.');

$attemptState = $raisedAgain['result']['state'];
for ($i = 0; $i < 3; $i++) {
    $attemptReport = $impasse->perform(['operation' => 'attempt', 'state' => $attemptState, 'id' => $expectedSubgoalId, 'now' => 120 + $i]);
    $attemptState = $attemptReport['result']['state'];
}
councilCheck($attemptReport['result']['subgoal']['attempts'] === 5 && $attemptReport['result']['subgoal']['state'] === 'infeasible', 'Fifth attempt must mark open subgoal infeasible.');
$extraAttempt = $impasse->perform(['operation' => 'attempt', 'state' => $attemptState, 'id' => $expectedSubgoalId, 'now' => 130]);
councilCheck($extraAttempt['result']['subgoal']['attempts'] === 5 && $extraAttempt['result']['subgoal']['state'] === 'infeasible', 'Infeasible subgoal must not keep incrementing attempts.');
$attemptMissing = false;
try {
    $impasse->perform(['operation' => 'attempt', 'state' => $emptyState, 'id' => 'sg:missing']);
} catch (InvalidArgumentException) {
    $attemptMissing = true;
}
councilCheck($attemptMissing, 'Attempt on missing subgoal must be rejected.');

$resolveInput = [
    'operation' => 'resolve',
    'state' => $raisedResult['state'],
    'session' => 's1',
    'subject_ref' => 'task:fix',
    'outcome' => ['operator' => 'patch', 'schema' => 'schema:seat'],
    'now' => 200,
];
$resolved = $impasse->perform($resolveInput);
councilCheck($resolved['result']['resolved_count'] === 1, 'Resolve must close one open subgoal for subject.');
$resolvedState = $resolved['result']['state'];
councilCheck($resolvedState['subgoals'][$expectedSubgoalId]['state'] === 'resolved' && $resolvedState['subgoals'][$expectedSubgoalId]['updated_at'] === 200, 'Resolved subgoal must carry outcome and timestamp.');
$recipeSignature = substr(sha1("recipe:no_operator\0schema:seat"), 0, 40);
councilCheck(isset($resolvedState['recipes'][$recipeSignature]), 'Resolve must create learned recipe by kind and schema.');
$recipe = $resolvedState['recipes'][$recipeSignature];
councilCheck($recipe['confirmations'] === 1 && $recipe['state'] === 'candidate' && $recipe['operator'] === 'patch' && $recipe['strategy'] === 'analogy_or_seek', 'First chunk must be candidate with confirmations one.');
councilCheck($recipe['chain']['condition'] === ['impasse_kind' => 'no_operator', 'schema' => 'schema:seat', 'subject' => 'task:fix'] && $recipe['chain']['resolution'] === 'patch', 'Recipe chain must preserve condition and resolution.');
$resolvedAgain = $impasse->perform(array_merge($resolveInput, ['state' => $resolvedState, 'now' => 210]));
councilCheck($resolvedAgain['result']['resolved_count'] === 0 && $resolvedAgain['result']['state'] === $resolvedState, 'Resolving without open subgoals must change nothing.');

$secondCycleState = $impasse->perform(array_merge($raiseInput, ['state' => $resolvedState, 'now' => 220]))['result']['state'];
$secondCycleState = $impasse->perform(array_merge($resolveInput, ['state' => $secondCycleState, 'now' => 230]))['result']['state'];
councilCheck($secondCycleState['recipes'][$recipeSignature]['confirmations'] === 2 && $secondCycleState['recipes'][$recipeSignature]['state'] === 'candidate', 'Second confirmation must remain candidate below threshold.');
$thirdCycleState = $impasse->perform(array_merge($raiseInput, ['state' => $secondCycleState, 'now' => 240]))['result']['state'];
$thirdCycleState = $impasse->perform(array_merge($resolveInput, ['state' => $thirdCycleState, 'now' => 250]))['result']['state'];
councilCheck($thirdCycleState['recipes'][$recipeSignature]['confirmations'] === 3 && $thirdCycleState['recipes'][$recipeSignature]['state'] === 'confirmed', 'Third confirmation must confirm recipe.');
$reuseRaise = $impasse->perform([
    'operation' => 'raise',
    'state' => $thirdCycleState,
    'session' => 's2',
    'impasse_kind' => 'no_operator',
    'subject_ref' => 'task:fix',
    'evidence' => ['schema' => 'schema:seat'],
    'now' => 300,
]);
councilCheck($reuseRaise['result']['reused'] === true && $reuseRaise['result']['subgoal']['state'] === 'resolved' && $reuseRaise['result']['subgoal']['attempts'] === 1, 'Confirmed recipe must resolve new impasse in one step.');
councilCheck($reuseRaise['result']['subgoal']['outcome'] === ['from_recipe' => $recipeSignature, 'strategy' => 'analogy_or_seek', 'operator' => 'patch'], 'Reused subgoal must cite recipe signature and resolution.');
$reuseDisabled = $impasse->perform([
    'operation' => 'raise',
    'state' => $thirdCycleState,
    'session' => 's3',
    'impasse_kind' => 'no_operator',
    'subject_ref' => 'task:fix',
    'evidence' => ['schema' => 'schema:seat'],
    'now' => 301,
    'config' => ['recipe_reuse' => false],
]);
councilCheck($reuseDisabled['result']['reused'] === false && $reuseDisabled['result']['subgoal']['state'] === 'open', 'Recipe reuse must be disableable explicitly.');

$chunkState = ['subgoals' => [], 'recipes' => []];
$chunkInput = [
    'operation' => 'chunk',
    'state' => $chunkState,
    'session' => 's1',
    'subgoal' => ['impasse_kind' => 'operator_tie', 'subject_ref' => 'task:choose', 'strategy' => 'lab_compare'],
    'proof' => ['operator' => 'compare', 'schema' => 'schema:choice'],
    'now' => 400,
    'config' => ['recipe_confirm' => 2],
];
$firstChunk = $impasse->perform($chunkInput);
councilCheck($firstChunk['result']['recipe']['confirmations'] === 1 && $firstChunk['result']['recipe']['state'] === 'candidate', 'Chunk below threshold must be candidate.');
$secondChunk = $impasse->perform(array_merge($chunkInput, ['state' => $firstChunk['result']['state'], 'now' => 410]));
councilCheck($secondChunk['result']['recipe']['confirmations'] === 2 && $secondChunk['result']['recipe']['state'] === 'confirmed', 'Chunk reaching explicit threshold must confirm recipe.');
$badImpasse = false;
try {
    $impasse->perform(array_merge($raiseInput, ['impasse_kind' => 'unknown']));
} catch (InvalidArgumentException) {
    $badImpasse = true;
}
councilCheck($badImpasse, 'Unknown impasse kind must be rejected.');
$emptySubject = false;
try {
    $impasse->perform(array_merge($raiseInput, ['subject_ref' => '   ']));
} catch (InvalidArgumentException) {
    $emptySubject = true;
}
councilCheck($emptySubject, 'Empty impasse subject must be rejected.');

$trimChunkA = $impasse->perform([
    'operation' => 'chunk',
    'state' => ['subgoals' => [], 'recipes' => []],
    'session' => 's1',
    'subgoal' => ['impasse_kind' => 'no_operator', 'subject_ref' => 'a', 'strategy' => 's'],
    'proof' => ['operator' => 'op'],
    'now' => 10,
    'config' => ['recipe_confirm' => 1, 'recipe_keep' => 1],
]);
$trimChunkB = $impasse->perform([
    'operation' => 'chunk',
    'state' => $trimChunkA['result']['state'],
    'session' => 's1',
    'subgoal' => ['impasse_kind' => 'no_operator', 'subject_ref' => 'b', 'strategy' => 's'],
    'proof' => ['operator' => 'op'],
    'now' => 20,
    'config' => ['recipe_confirm' => 2, 'recipe_keep' => 1],
]);
councilCheck($trimChunkB['result']['recipe']['state'] === 'candidate', 'Second recipe must remain candidate under higher confirmation threshold.');
councilCheck(count($trimChunkB['result']['state']['recipes']) === 1 && isset($trimChunkB['result']['state']['recipes'][$trimChunkA['result']['recipe']['signature']]), 'Recipe trim must keep confirmed recipe and remove weaker candidate.');

$ranker = new QuestionHintRanker();
$intuitionLabels = [
    'property' => 'Property question',
    'function' => 'Function question',
    'kind' => 'Kind question',
    'parts' => 'Parts question',
    'usage' => 'Usage question',
    'relation' => 'Relation question',
    'analogy' => 'Analogy question',
    'sibling' => 'Sibling question',
    'typical' => 'Typical question',
];
$intuitionBase = [
    'branch' => ['kind' => 'branch', 'value' => 'guess'],
    'text' => 'what about cat',
    'topics' => [
        ['id' => 't1', 'name' => 'Cat'],
        ['id' => 't2', 'name' => 'Desk'],
        ['id' => 't3', 'name' => 'Lamp'],
        ['id' => 't4', 'name' => 'Ignored'],
    ],
    'subject' => null,
    'asked' => ['kind' => 'property', 'address' => 'order:intuition@1#5'],
    'evidence' => [
        't1' => [
            'experience' => ['function' => ['score' => [3, 5], 'evidence' => ['e1', 'e2']]],
            'sibling' => ['sibling' => ['score' => [9, 10], 'evidence' => ['ignored-sibling']]],
            'typical' => ['usage' => ['score' => [1, 2], 'evidence' => ['ty1']]],
            'relation' => ['parts' => ['score' => [2, 4], 'evidence' => ['r1']]],
            'analogy' => ['analogy' => ['score' => [4, 5], 'evidence' => ['ignored-analogy']]],
        ],
        't2' => [
            'sibling' => ['sibling' => ['score' => [2, 3], 'evidence' => ['s1']]],
            'analogy' => ['analogy' => ['score' => [4, 5], 'evidence' => ['a1']]],
        ],
        't3' => [
            'typical' => ['typical' => ['score' => [1, 4], 'evidence' => ['ty3']]],
            'relation' => ['relation' => ['score' => [3, 4], 'evidence' => ['r3']]],
            'analogy' => ['analogy' => ['score' => [4, 5], 'evidence' => ['ignored-analogy-3']]],
        ],
    ],
    'labels' => $intuitionLabels,
    'kind_order' => ['relation' => 1, 'analogy' => 2],
    'hints' => ['guess' => 'Likely {label} about {topic}', 'none' => 'No hint yet.'],
    'prepared' => ['t1|function' => ['rel' => 'used_for', 'value' => 'x', 'status' => 'derived', 'name' => 'X', 'proof' => ['p1']]],
];
$beforeIntuition = $intuitionBase;
$intuition = $ranker->rank($intuitionBase);
councilCheck($intuitionBase === $beforeIntuition, 'Intuition ranking must not mutate input.');
councilCheck($intuition['format'] === QuestionHintRanker::FORMAT && $intuition['status'] === 'hypothesis' && $intuition['branch'] === 'branch:guess', 'Enabled branch must produce hypothesis result.');
councilCheck(count($intuition['topics']) === 3 && $intuition['subject'] === null, 'Topics must be capped to first three and subject preserved.');
councilCheck(count($intuition['likely']) === 5, 'Intuition must keep top five candidates.');
councilCheck(array_column($intuition['likely'], 'kind') === ['property', 'function', 'sibling', 'usage', 'typical'], 'Candidates must sort by basis priority, exact fraction and kind order.');
councilCheck($intuition['likely'][0]['basis'] === 'asked' && $intuition['likely'][0]['score'] === [1, 1] && $intuition['likely'][0]['topic'] === 't1', 'Asked candidate must rank first.');
councilCheck($intuition['likely'][1]['prepared'] === ['rel' => 'used_for', 'value' => 'x', 'status' => 'derived', 'name' => 'X', 'proof' => ['p1']], 'Prepared answer must attach to matching candidate.');
councilCheck($intuition['likely'][0]['prepared'] === null, 'Unmapped candidate must have null prepared answer.');
councilCheck($intuition['hint'] === 'Likely Property question about Cat', 'Hint template must render label and top topic name.');
councilCheck($intuition['likely'][3]['evidence'] === ['ty1'] && $intuition['likely'][4]['evidence'] === ['ty3'], 'Evidence addresses must be preserved per candidate.');
councilCheck($ranker->rank($intuitionBase) === $intuition, 'Intuition ranking must be deterministic.');

$subjectIntuition = $ranker->rank(array_merge($intuitionBase, ['subject' => 'Whiskers', 'asked' => null]));
councilCheck($subjectIntuition['likely'][0]['kind'] === 'function' && $subjectIntuition['hint'] === 'Likely Function question about Whiskers', 'Subject must override display topic in hint.');
$disabledBranch = $ranker->rank(array_merge($intuitionBase, ['branch' => ['kind' => 'out', 'value' => 'guess']]));
councilCheck($disabledBranch['status'] === 'unknown' && $disabledBranch['branch'] === 'out:guess' && $disabledBranch['likely'] === [] && $disabledBranch['hint'] === 'No hint yet.', 'Disabled branch must return unknown before evidence processing.');
$missingBranchInput = $intuitionBase;
unset($missingBranchInput['branch']);
$missingBranch = $ranker->rank($missingBranchInput);
councilCheck($missingBranch['status'] === 'unknown' && $missingBranch['branch'] === null, 'Missing branch decision must return unknown without guessing.');

$tieInput = [
    'branch' => ['kind' => 'branch', 'value' => 'guess'],
    'topics' => [['id' => 'z1', 'name' => 'Z1'], ['id' => 'z2', 'name' => 'Z2']],
    'evidence' => [
        'z1' => ['typical' => ['alpha' => ['score' => [1, 2], 'evidence' => ['e-alpha']]]],
        'z2' => ['typical' => ['beta' => ['score' => [1, 2], 'evidence' => ['e-beta']]]],
    ],
    'labels' => ['alpha' => 'Alpha', 'beta' => 'Beta'],
    'kind_order' => ['beta' => 1, 'alpha' => 2],
    'hints' => ['guess' => '{label} on {topic}'],
];
$tieResult = $ranker->rank($tieInput);
councilCheck(array_column($tieResult['likely'], 'kind') === ['beta', 'alpha'], 'Equal fraction scores must respect explicit kind order.');
$dedupeInput = [
    'branch' => ['kind' => 'branch', 'value' => 'guess'],
    'topics' => [['id' => 'd1', 'name' => 'D1'], ['id' => 'd2', 'name' => 'D2']],
    'evidence' => [
        'd1' => ['typical' => ['parts' => ['score' => [1, 1], 'evidence' => ['typ']]]],
        'd2' => [
            'typical' => ['parts' => ['score' => [1, 3], 'evidence' => ['typ2']]],
            'relation' => ['parts' => ['score' => [1, 2], 'evidence' => ['rel']]],
        ],
    ],
    'labels' => ['parts' => 'Parts'],
];
$dedupeResult = $ranker->rank($dedupeInput);
councilCheck(count($dedupeResult['likely']) === 1 && $dedupeResult['likely'][0]['basis'] === 'typical' && $dedupeResult['likely'][0]['topic'] === 'd1' && $dedupeResult['likely'][0]['evidence'] === ['typ'], 'Better basis must win duplicate kind and equal basis keeps larger fraction.');
$unknownKindInput = [
    'branch' => ['kind' => 'branch', 'value' => 'guess'],
    'topics' => [['id' => 'u1', 'name' => 'U1']],
    'evidence' => ['u1' => ['typical' => ['unknown_kind' => ['score' => [1, 1], 'evidence' => ['x']]]]],
    'labels' => ['other' => 'Other'],
];
$unknownKind = $ranker->rank($unknownKindInput);
councilCheck($unknownKind['status'] === 'unknown' && $unknownKind['likely'] === [], 'Candidate kind without label must be ignored.');
$badIntuition = false;
try {
    $ranker->rank(array_merge($intuitionBase, ['extra' => 1]));
} catch (InvalidArgumentException) {
    $badIntuition = true;
}
councilCheck($badIntuition, 'Unknown intuition field must be rejected.');
$badEvidence = false;
try {
    $ranker->rank(array_merge($intuitionBase, ['evidence' => ['t1' => ['typical' => ['x' => ['score' => [1, 0], 'evidence' => []]]]]]));
} catch (InvalidArgumentException) {
    $badEvidence = true;
}
councilCheck($badEvidence, 'Zero fraction denominator must be rejected.');

$registry = InternalProcedureCatalog::createRegistry();
$ids = array_column($registry->descriptors(), 'id');
foreach ([
    'frontal.inner_council_review',
    'cerebellum.quality_compare',
    'frontal.impasse_resolve',
    'frontal.intuition_rank',
] as $procedureId) {
    councilCheck(in_array($procedureId, $ids, true), 'New procedure must be registered: ' . $procedureId);
}

$iThinkRoot = dirname(__DIR__, 2);
$pdo = new PDO('sqlite::memory:');
MemoryDatabase::configure($pdo, 5000);
$database = MemoryDatabase::fromPdo($pdo);
$database->installSchema($iThinkRoot . '/database/schema/001_memory_core.sql');
$runtime = new UnifiedMindRuntime([
    'system_id' => 'council-quality-impasse-intuition-system',
    'memoryRepository' => new MemoryRepository($pdo),
]);
$cycle = $runtime->runCycle([
    'goal' => ['question' => 'Run council, quality, impasse and intuition procedures through the single runtime'],
    'procedures' => [
        ['procedure_id' => 'frontal.inner_council_review', 'input' => $goodInput],
        ['procedure_id' => 'cerebellum.quality_compare', 'input' => ['operation' => 'compare', 'base' => $baseRun, 'candidate' => $improvedRun]],
        ['procedure_id' => 'frontal.impasse_resolve', 'input' => $raiseInput],
        ['procedure_id' => 'frontal.intuition_rank', 'input' => $intuitionBase],
    ],
]);
councilCheck(count($cycle['procedures']) === 4, 'New runtime cycle must report all four procedures.');
foreach ($cycle['procedures'] as $report) {
    councilCheck($report['status'] === 'COMPLETED', 'New procedure must complete: ' . $report['procedure_id']);
}
councilCheck($cycle['automatic_fact_promotion'] === false && $cycle['external_action_authorized'] === false, 'New cycle must preserve non-promotion and no external action.');
councilCheck($cycle['memory_commit_totals']['proposals_total'] === 0, 'Pure council, quality, impasse and intuition procedures must not fabricate memory proposals.');

echo "PASS: council, quality, impasse and intuition capability fixtures.\n";
