<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Al181ExperimentProtocolAuditor;

function al181Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('FAIL: ' . $message);
    }
}

$hypothesis = [
    'hypothesis_id' => 'H-PUMP-01',
    'version' => '1',
    'formalization' => 'Increasing rotational speed within the specified operating envelope increases measured flow rate.',
    'scope' => ['pump_model' => 'P-1', 'fluid' => 'water', 'temperature_range' => '20-25 C'],
    'assumptions' => ['sensor calibration is valid'],
    'predictions' => [['prediction_id' => 'P-1', 'statement' => 'flow rises under speed increase']],
    'falsifiers' => ['flow does not rise under the specified intervention'],
];
$plan = [
    'experiment_id' => 'EXP-PUMP-01',
    'version' => '1',
    'question_id' => 'Q-PUMP-01',
    'hypothesis_set_version' => '1',
    'objective' => 'Test the flow response to rotational speed.',
    'treatment_or_intervention' => 'set rotational speed to preregistered levels',
    'design_variables' => ['rotational_speed'],
    'controls' => ['baseline speed'],
    'independent_variables' => ['rotational_speed'],
    'dependent_variables' => ['flow_rate'],
    'nuisance_variables' => ['fluid_temperature'],
    'sample_instance_selection' => 'same pump, controlled water loop',
    'randomization_or_blocking' => 'randomized order of speed settings',
    'repetitions' => 5,
    'measurement_protocol' => 'calibrated flow meter, fixed sampling interval',
    'expected_outcomes_under_each_hypothesis' => [
        'H-PUMP-01' => 'flow increases beyond predefined tolerance',
        'H-NULL-01' => 'no systematic flow change',
    ],
    'analysis_plan' => 'compare paired flow measurements against the preregistered decision rule',
    'stopping_rules' => ['stop after five valid repetitions or safety threshold'],
    'safety_environmental_constraints' => 'guarded test rig; pressure and temperature limits enforced',
    'authorization_requirements' => 'operator approval before test',
    'resource_estimate' => 'one hour of rig time and operator availability',
    'reproducibility_package' => 'protocol, calibration certificate, raw data schema, code version and seed',
    'rollback_or_abort_conditions' => ['stop on leakage or overpressure'],
];
$contracts = [[
    'test_id' => 'T-1',
    'prediction_id' => 'P-1',
    'observable' => 'flow_rate',
    'measurement_method' => 'calibrated flow meter',
    'decision_rule' => 'paired difference exceeds predefined tolerance',
    'falsifying_outcome' => 'no increase or decrease outside tolerance',
    'scope' => 'specified pump and operating envelope',
    'source_refs' => ['protocol:section-4'],
]];
$registration = [
    'registered_at' => '2026-12-22T10:00:00Z',
    'registered_by' => 'reviewer-1',
    'protocol_version' => '1',
    'deviation_policy' => 'any deviation is timestamped, justified and analyzed separately',
];
$alternatives = [['hypothesis_id' => 'H-NULL-01']];

$auditor = new Al181ExperimentProtocolAuditor();
$before = serialize([$hypothesis, $plan, $contracts, $registration, $alternatives]);
$ready = $auditor->audit($hypothesis, $plan, $contracts, $registration, $alternatives, 'AUDIT-001');

al181Check($ready['status'] === 'READY_FOR_HUMAN_REVIEW', 'complete protocol passes structural audit');
al181Check($ready['execution_authorized'] === false, 'audit never authorizes execution');
al181Check($ready['scientific_validity_established'] === false, 'audit never establishes scientific validity');
al181Check($ready['human_review_required'] === true, 'human review remains required');
al181Check($ready['blocking_issue_count'] === 0, 'complete fixture has no blockers');
al181Check($ready['protocol_snapshot_sha256'] === hash('sha256', $before), 'digest represents the input snapshot');
al181Check($ready['input_unchanged'] === true, 'input remains unchanged');
al181Check(serialize([$hypothesis, $plan, $contracts, $registration, $alternatives]) === $before, 'caller structures are unchanged');

$badRegistration = $registration;
$badRegistration['protocol_version'] = '2';
$blocked = $auditor->audit($hypothesis, $plan, $contracts, $badRegistration, $alternatives, 'AUDIT-002');
al181Check($blocked['status'] === 'BLOCKED', 'version mismatch blocks readiness');
al181Check(in_array('PREREGISTRATION_VERSION_MISMATCH', array_column($blocked['blockers'], 'code'), true), 'version mismatch is explicit');

$badContract = $contracts;
$badContract[0]['decision_rule'] = '';
$badContract[0]['prediction_id'] = 'UNKNOWN-PREDICTION';
$bad = $auditor->audit($hypothesis, $plan, $badContract, $registration, $alternatives, 'AUDIT-003');
$badCodes = array_column($bad['blockers'], 'code');
al181Check(in_array('TEST_WITHOUT_MEASURABLE_OUTCOME', $badCodes, true), 'missing decision rule blocks');
al181Check(in_array('TEST_REFERENCES_UNKNOWN_PREDICTION', $badCodes, true), 'unknown prediction reference blocks');

$sameOutcomePlan = $plan;
$sameOutcomePlan['expected_outcomes_under_each_hypothesis']['H-NULL-01'] = $sameOutcomePlan['expected_outcomes_under_each_hypothesis']['H-PUMP-01'];
$sameOutcome = $auditor->audit($hypothesis, $sameOutcomePlan, $contracts, $registration, $alternatives, 'AUDIT-004A');
al181Check(in_array('NON_DISCRIMINATING_EXPECTATIONS', array_column($sameOutcome['warnings'], 'code'), true), 'identical declared outcomes raise a warning');

$noAlternative = $auditor->audit($hypothesis, $plan, $contracts, $registration, [], 'AUDIT-004');
al181Check($noAlternative['status'] === 'READY_FOR_HUMAN_REVIEW', 'absence of alternative is warning, not automatic blocker');
al181Check(in_array('NO_COMPETING_HYPOTHESIS_DECLARED', array_column($noAlternative['warnings'], 'code'), true), 'absence of alternatives is visible');

$malformedPlan = $plan;
$malformedPlan['expected_outcomes_under_each_hypothesis'] = 'not-an-array';
$malformed = $auditor->audit($hypothesis, $malformedPlan, $contracts, $registration, $alternatives, 'AUDIT-005');
al181Check($malformed['status'] === 'BLOCKED', 'malformed outcome structure is blocked without fatal error');
al181Check(in_array('INVALID_EXPECTED_OUTCOMES_STRUCTURE', array_column($malformed['blockers'], 'code'), true), 'malformed outcome structure is explicit');

$empty = $auditor->audit([], [], [], [], [], 'AUDIT-006');
al181Check($empty['status'] === 'BLOCKED', 'empty protocol is blocked');
al181Check($empty['execution_authorized'] === false, 'blocked protocol cannot execute');

echo "PASS: AL-181 experiment protocol audit checks\n";
