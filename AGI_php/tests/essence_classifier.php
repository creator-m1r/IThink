<?php
declare(strict_types=1);

use IThink\AgiPhp\Brain\TemporalLobe\EntityEssenceClassifier;

require_once dirname(__DIR__) . '/src/Brain/TemporalLobe/EntityEssenceClassifier.php';

function verify(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$classifier = new EntityEssenceClassifier();
$definition = [
    'concept_id' => 'object:table',
    'traits' => [
        ['kind' => 'essential', 'property' => 'work_surface', 'operator' => 'exists', 'expected' => true],
        ['kind' => 'essential', 'property' => 'orientation', 'operator' => 'equals', 'expected' => 'horizontal'],
        ['kind' => 'typical', 'property' => 'leg_count', 'operator' => 'equals', 'expected' => 4],
        ['kind' => 'accidental', 'property' => 'material', 'operator' => 'equals', 'expected' => 'wood'],
    ],
];

$match = $classifier->classify($definition, [
    'work_surface' => ['status' => 'OBSERVED', 'value' => true],
    'orientation' => ['status' => 'OBSERVED', 'value' => 'horizontal'],
    'leg_count' => ['status' => 'OBSERVED', 'value' => 3],
    'material' => ['status' => 'OBSERVED', 'value' => 'glass'],
]);
verify($match['status'] === 'MATCH', 'Typical and accidental differences must not veto identity.');
verify($match['typical_mismatch_count'] === 1, 'Typical mismatch must remain visible.');

$unknown = $classifier->classify($definition, [
    'work_surface' => ['status' => 'OBSERVED', 'value' => true],
]);
verify($unknown['status'] === 'INDETERMINATE', 'Missing essential observations must remain unknown.');

$reject = $classifier->classify($definition, [
    'work_surface' => ['status' => 'OBSERVED', 'value' => true],
    'orientation' => ['status' => 'OBSERVED', 'value' => 'vertical'],
]);
verify($reject['status'] === 'REJECT', 'Contradicted essential trait must reject this candidate.');

$rangeDefinition = [
    'concept_id' => 'quantity:height',
    'traits' => [['kind' => 'essential', 'property' => 'height_mm', 'operator' => 'range', 'expected' => ['min' => 720, 'max' => 780]]],
];
$range = $classifier->classify($rangeDefinition, ['height_mm' => ['status' => 'OBSERVED', 'value' => 750]]);
verify($range['status'] === 'MATCH', 'Inclusive numeric range must match.');

$absent = $classifier->classify([
    'concept_id' => 'object:missing_optional_feature',
    'traits' => [['kind' => 'essential', 'property' => 'handle', 'operator' => 'exists', 'expected' => false]],
], ['handle' => ['status' => 'ABSENT']]);
verify($absent['status'] === 'MATCH', 'Explicitly absent feature must satisfy an essential absence constraint.');

$emptyRejected = false;
try {
    $classifier->classify(['concept_id' => 'empty', 'traits' => []], []);
} catch (InvalidArgumentException) {
    $emptyRejected = true;
}
verify($emptyRejected, 'A definition without essential traits must not match everything.');

$invalidRangeRejected = false;
try {
    $classifier->classify([
        'concept_id' => 'invalid-range',
        'traits' => [['kind' => 'essential', 'property' => 'x', 'operator' => 'range', 'expected' => ['min' => 10, 'max' => 1]]],
    ], ['x' => ['status' => 'OBSERVED', 'value' => 5]]);
} catch (InvalidArgumentException) {
    $invalidRangeRejected = true;
}
verify($invalidRangeRejected, 'Invalid numeric range must be rejected as malformed definition.');

echo "PASS: external essence classification semantics.\n";
