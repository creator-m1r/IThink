<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\AL122LatentCommonCauseCandidateRegistryCompiler;

function al272Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-272 TEST FAIL: ' . $message);
}
function al272Rejects(callable $operation, string $message, string $fragment): void
{
    try { $operation(); }
    catch (Throwable $error) {
        al272Check(str_contains($error->getMessage(), $fragment), $message . ': ' . $error->getMessage());
        return;
    }
    throw new RuntimeException('AL-272 TEST FAIL: ' . $message . ' (no exception)');
}
function al272Canonical(mixed $value): string
{
    $sort = static function (mixed $item) use (&$sort): mixed {
        if (!is_array($item)) return $item;
        if (!array_is_list($item)) ksort($item, SORT_STRING);
        foreach ($item as $key => $child) $item[$key] = $sort($child);
        return $item;
    };
    $json = json_encode($sort($value), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
    if (!is_string($json)) throw new RuntimeException('AL-272 FIXTURE CANONICALIZATION FAILED');
    return $json;
}
function al272Seal(array $value, string $field): array
{
    unset($value[$field]);
    $value[$field] = hash('sha256', al272Canonical($value));
    return $value;
}
function al272Intake(string $status = 'READY_FOR_AL122_REVIEW_ONLY'): array
{
    return al272Seal([
        'format' => 'ithink.al123-latent-factor-research-intake/1',
        'schema_version' => '1.0.0',
        'algorithm_id' => 'AL-AR04-271',
        'intake_cases' => [[
            'intake_case_id' => 'LFC-INTAKE-001',
            'status' => $status,
            'observed_dimensions' => [
                ['variable_id' => 'TEMP', 'outcome_id' => 'OUT-TEMP', 'unit' => 'C'],
                ['variable_id' => 'PRESSURE', 'outcome_id' => 'OUT-PRESSURE', 'unit' => 'kPa'],
            ],
        ]],
    ], 'intake_sha256');
}
function al272Proposal(array $overrides = []): array
{
    return array_replace([
        'proposal_id' => 'PROP-1',
        'intake_case_id' => 'LFC-INTAKE-001',
        'candidate_type' => 'PHYSICAL',
        'mechanism_statement' => 'A shared upstream thermal load may influence both measured dimensions.',
        'origin_kind' => 'DOMAIN_MECHANISM_RECORD',
        'origin_ref' => 'DOMAIN-RECORD-1',
        'target_dimensions' => [
            ['variable_id' => 'TEMP', 'outcome_id' => 'OUT-TEMP', 'unit' => 'C'],
            ['variable_id' => 'PRESSURE', 'outcome_id' => 'OUT-PRESSURE', 'unit' => 'kPa'],
        ],
        'hypothesized_influence_paths' => [
            ['target_variable_id' => 'TEMP', 'path_statement' => 'Thermal load changes temperature.', 'domain_mechanism_ref' => 'EV-1'],
            ['target_variable_id' => 'PRESSURE', 'path_statement' => 'Thermal load changes pressure.', 'domain_mechanism_ref' => 'EV-2'],
        ],
        'temporal_position' => 'BEFORE_ALL_TARGETS',
        'falsifiable_implications' => [[
            'implication_id' => 'F-1',
            'description' => 'Independent thermal load measurement should precede both target changes.',
            'observation_that_would_count_against_candidate' => 'Repeated verified records show the thermal load begins after both target changes.',
        ]],
        'domain_evidence_refs' => ['EV-1', 'EV-2'],
    ], $overrides);
}
$evidence = [
    ['evidence_ref' => 'EV-1', 'source_id' => 'SRC-1', 'independence_group' => 'GROUP-1', 'provenance_status' => 'VERIFIED_PROVENANCE'],
    ['evidence_ref' => 'EV-2', 'source_id' => 'SRC-2', 'independence_group' => 'GROUP-2', 'provenance_status' => 'VERIFIED_PROVENANCE'],
];
$compiler = new AL122LatentCommonCauseCandidateRegistryCompiler();
$intake = al272Intake();
$proposal = al272Proposal();
$result = $compiler->compile($intake, [$proposal], $evidence);

al272Check($result['format'] === 'ithink.al122-latent-common-cause-candidate-registry/1', 'output format');
al272Check($result['algorithm_id'] === 'AL-AR04-272', 'algorithm identity');
al272Check($result['candidate_count'] === 1, 'one candidate compiled');
al272Check(count($result['candidates']) === 1, 'candidate collection size');
$candidate = $result['candidates'][0];
al272Check($candidate['candidate_type'] === 'PHYSICAL', 'candidate type retained');
al272Check($candidate['mechanism_statement'] === $proposal['mechanism_statement'], 'mechanism statement retained');
al272Check($candidate['origin_ref'] === 'DOMAIN-RECORD-1', 'domain origin retained');
al272Check(count($candidate['target_dimensions']) === 2, 'two observed dimensions required and retained');
al272Check(count($candidate['hypothesized_influence_paths']) === 2, 'path for each target retained');
al272Check(count($candidate['falsifiable_implications']) === 1, 'falsifiable implication retained');
al272Check($candidate['temporal_status'] === 'TEMPORALLY_COMPATIBLE_WITH_COMMON_CAUSE_CANDIDATE', 'prior temporal position recorded');
al272Check($candidate['evidence_status'] === 'MULTI_SOURCE_PROVENANCE_VERIFIED', 'independent provenance groups counted');
al272Check($candidate['verified_source_count'] === 2, 'verified source count');
al272Check($candidate['verified_independence_group_count'] === 2, 'verified independence group count');
al272Check($candidate['candidate_status'] === 'PROVENANCE_COMPLETE_CANDIDATE_UNRANKED', 'candidate remains unranked');
al272Check($candidate['ranking'] === 'NOT_PERFORMED', 'ranking not performed');
al272Check($candidate['model_comparison'] === 'NOT_PERFORMED', 'model comparison not performed');
al272Check($candidate['causal_edges_created'] === false, 'no causal edges created');
al272Check($candidate['latent_variable_entity_created'] === false, 'no latent entity created');
al272Check($result['epistemic_boundaries']['latent_factor_exists'] === 'NOT_ESTABLISHED', 'existence not established');
al272Check($result['epistemic_boundaries']['world_model_mutated'] === false, 'world model not mutated');
al272Check($result['epistemic_boundaries']['knowledge_promoted'] === false, 'knowledge not promoted');
al272Check($result['epistemic_boundaries']['experiment_selected_or_authorized'] === false, 'no experiment authorization');
al272Check($result['routing']['candidate_generation_owner'] === 'AL-122-07', 'AL-122-07 routing');
al272Check($result['routing']['candidate_comparison_owner'] === 'AL-122-08_NOT_PERFORMED', 'AL-122-08 deferred');
al272Check(hash_equals($result['registry_sha256'], hash('sha256', al272Canonical(array_diff_key($result, ['registry_sha256' => true])))), 'deterministic output digest');
al272Check($compiler->compile($intake, [$proposal], $evidence)['registry_sha256'] === $result['registry_sha256'], 'identical input replay digest');

$singleSource = $compiler->compile($intake, [$proposal], [$evidence[0]]);
al272Check($singleSource['candidates'][0]['candidate_status'] === 'PROVISIONAL_CANDIDATE_REQUIRES_REVIEW', 'single source remains provisional');
$unknownTime = $compiler->compile($intake, [al272Proposal(['temporal_position' => 'UNKNOWN'])], $evidence);
al272Check($unknownTime['candidates'][0]['temporal_status'] === 'TEMPORAL_ORDER_UNRESOLVED', 'unknown temporal order preserved');
$afterTime = $compiler->compile($intake, [al272Proposal(['temporal_position' => 'AFTER_TARGETS'])], $evidence);
al272Check($afterTime['candidates'][0]['candidate_status'] === 'RETAINED_AS_ALTERNATIVE_NOT_COMMON_CAUSE', 'after-target candidate not treated as common cause');
$empty = $compiler->compile($intake, [], $evidence);
al272Check($empty['candidate_count'] === 0, 'empty proposal set yields empty registry');
$assoc = ['p' => $proposal];
al272Rejects(static fn () => $compiler->compile($intake, $assoc, $evidence), 'associative proposal list rejected', 'AL272_INPUT_COLLECTIONS_MUST_BE_LISTS');
$badIntake = $intake; $badIntake['intake_sha256'] = str_repeat('0', 64);
al272Rejects(static fn () => $compiler->compile($badIntake, [$proposal], $evidence), 'tampered intake digest rejected', 'AL272_PARENT_INTAKE_DIGEST_MISMATCH');
al272Rejects(static fn () => $compiler->compile(al272Intake('BLOCKED_INCOMPLETE_ALTERNATIVE_AUDIT'), [$proposal], $evidence), 'blocked intake rejected', 'AL272_INTAKE_CASE_NOT_READY');
al272Rejects(static fn () => $compiler->compile($intake, [al272Proposal(['intake_case_id' => 'UNKNOWN'])], $evidence), 'unknown case rejected', 'AL272_UNKNOWN_INTAKE_CASE');
al272Rejects(static fn () => $compiler->compile($intake, [al272Proposal(['candidate_type' => 'MAGICAL'])], $evidence), 'unknown candidate type rejected', 'AL272_CANDIDATE_TYPE_INVALID');
al272Rejects(static fn () => $compiler->compile($intake, [al272Proposal(['origin_kind' => 'MODEL_GUESS'])], $evidence), 'unrecognized origin kind rejected', 'AL272_CANDIDATE_ORIGIN_KIND_INVALID');
al272Rejects(static fn () => $compiler->compile($intake, [al272Proposal(['target_dimensions' => [$proposal['target_dimensions'][0]]])], $evidence), 'single target dimension rejected', 'AL272_AT_LEAST_TWO_TARGET_DIMENSIONS_REQUIRED');
al272Rejects(static fn () => $compiler->compile($intake, [al272Proposal(['target_dimensions' => [['variable_id' => 'OTHER', 'outcome_id' => 'OUT-X', 'unit' => 'x'], $proposal['target_dimensions'][1]]])], $evidence), 'target outside intake rejected', 'AL272_TARGET_DIMENSION_NOT_IN_INTAKE_CASE');
al272Rejects(static fn () => $compiler->compile($intake, [al272Proposal(['hypothesized_influence_paths' => [$proposal['hypothesized_influence_paths'][0]]])], $evidence), 'missing influence path rejected', 'AL272_INFLUENCE_PATHS_MUST_COVER_EACH_TARGET');
al272Rejects(static fn () => $compiler->compile($intake, [al272Proposal(['falsifiable_implications' => []])], $evidence), 'missing falsifiable implication rejected', 'AL272_FALSIFIABLE_IMPLICATION_REQUIRED');
al272Rejects(static fn () => $compiler->compile($intake, [al272Proposal(['temporal_position' => 'SOMETIME'])], $evidence), 'invalid temporal position rejected', 'AL272_TEMPORAL_POSITION_INVALID');
al272Rejects(static fn () => $compiler->compile($intake, [al272Proposal(['domain_evidence_refs' => ['MISSING']])], $evidence), 'unresolved evidence ref rejected', 'AL272_DOMAIN_EVIDENCE_REF_UNRESOLVED_OR_DUPLICATE');
al272Rejects(static fn () => $compiler->compile($intake, [al272Proposal(), al272Proposal()], $evidence), 'duplicate proposal ID rejected', 'AL272_DUPLICATE_PROPOSAL_ID');
al272Rejects(static fn () => $compiler->compile($intake, [$proposal], [$evidence[0], $evidence[0]]), 'duplicate evidence ref rejected', 'AL272_DUPLICATE_DOMAIN_EVIDENCE_REF');
al272Rejects(static fn () => $compiler->compile($intake, [$proposal], [['evidence_ref' => 'EV-X']]), 'malformed evidence record rejected', 'AL272_DOMAIN_EVIDENCE_RECORD_INVALID');
al272Rejects(static fn () => $compiler->compile($intake, [al272Proposal(['hypothesized_influence_paths' => [[
    'target_variable_id' => 'UNKNOWN', 'path_statement' => 'x', 'domain_mechanism_ref' => 'x',
], $proposal['hypothesized_influence_paths'][1]]])], $evidence), 'influence path target mismatch rejected', 'AL272_INFLUENCE_PATH_TARGET_MISMATCH');
al272Rejects(static fn () => $compiler->compile($intake, [al272Proposal(['hypothesized_influence_paths' => [
    ['target_variable_id' => 'TEMP', 'path_statement' => 'x', 'domain_mechanism_ref' => 'UNRESOLVED'],
    ['target_variable_id' => 'PRESSURE', 'path_statement' => 'y', 'domain_mechanism_ref' => 'EV-2'],
]])], $evidence), 'influence path evidence must resolve', 'AL272_INFLUENCE_PATH_EVIDENCE_REF_UNRESOLVED');
al272Rejects(static fn () => $compiler->compile($intake, [al272Proposal(['falsifiable_implications' => [[
    'implication_id' => 'F-1', 'description' => 'x', 'observation_that_would_count_against_candidate' => 'y',
], [
    'implication_id' => 'F-1', 'description' => 'x2', 'observation_that_would_count_against_candidate' => 'y2',
]]])], $evidence), 'duplicate implication ID rejected', 'AL272_DUPLICATE_IMPLICATION_ID');

al272Rejects(static fn () => $compiler->compile($intake, [al272Proposal(['mechanism_statement' => ''])], $evidence), 'empty mechanism statement rejected', 'AL272_REQUIRED_PROPOSAL_FIELD_MISSING');
al272Rejects(static fn () => $compiler->compile($intake, [al272Proposal(['hypothesized_influence_paths' => [
    ['target_variable_id' => 'TEMP', 'path_statement' => 'x', 'domain_mechanism_ref' => 'EV-1'],
    ['target_variable_id' => 'TEMP', 'path_statement' => 'y', 'domain_mechanism_ref' => 'EV-2'],
]])], $evidence), 'duplicate target influence path rejected', 'AL272_DUPLICATE_INFLUENCE_PATH');

echo "AL-272 latent common-cause candidate registry harness: 50 assertions authored; NOT RUN.\\n";
