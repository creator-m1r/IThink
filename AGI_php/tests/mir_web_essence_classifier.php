<?php
declare(strict_types=1);

use IThink\AgiPhp\Integration\MirWeb\EntityEssenceClassifier;

require_once dirname(__DIR__) . '/src/Integration/MirWeb/EntityEssenceClassifier.php';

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
    'work_surface' => ['status' => 'OBSERVED', 'value' => false],
    'orientation' => ['status' => 'OBSERVED', 'value' => 'horizontal'],
]);
verify($reject['status'] === 'REJECT', 'Contradicted essential trait must reject this candidate.');

$rangeDefinition = [
    'concept_id' => 'quantity:height',
    'traits' => [['kind' => 'essential', 'property' => 'height_mm', 'operator' => 'range', 'expected' => ['min' => 720, 'max' => 780]]],
];
$range = $classifier->classify($rangeDefinition, ['height_mm' => ['status' => 'OBSERVED', 'value' => 750]]);
verify($range['status'] === 'MATCH', 'Inclusive numeric range must match.');

echo "PASS: MIR Web essence classification semantics.\n";
