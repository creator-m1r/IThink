<?php
declare(strict_types=1);

use IThink\AgiPhp\Brain\Brainstem\UnifiedMindRuntime;
use IThink\AgiPhp\Brain\FrontalLobe\AbductiveExplanationEngine;
use IThink\AgiPhp\Brain\FrontalLobe\HypothesisLoopEngine;
use IThink\AgiPhp\Brain\FrontalLobe\ReflectionLineEngine;
use IThink\AgiPhp\Brain\Hippocampus\TeacherSelfCheckEngine;
use IThink\AgiPhp\Brain\Thalamus\InternalProcedureCatalog;
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\MemoryRepository;

require_once dirname(__DIR__) . '/src/autoload.php';

function reflectionCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

// ── Abductive explanation ────────────────────────────────────────────────────
$abduction = new AbductiveExplanationEngine();
$abductionGraph = [
    'causal' => [
        ['cause' => 'ev:a', 'effect' => 'ev:b'],
        ['cause' => 'ev:a', 'effect' => 'ev:c'],
        ['cause' => 'ev:b', 'effect' => 'ev:d'],
        ['cause' => 'ev:c', 'effect' => 'ev:d'],
        ['cause' => 'ev:e', 'effect' => 'ev:d'],
        ['cause' => 'ev:a', 'effect' => 'ev:symptom'],
    ],
    'process_triggers' => [
        ['process' => 'proc:p1', 'next' => 'proc:p2'],
        ['process' => 'proc:p3', 'next' => 'proc:p2'],
    ],
    'process_links' => [
        ['process' => 'proc:p2', 'rel' => 'causes', 'target' => 'proc:p3'],
        ['process' => 'proc:watch', 'rel' => 'event', 'target' => 'ev:d'],
    ],
    'events' => [
        ['id' => 'ev:a', 'subj' => 'concept:machine'],
        ['id' => 'ev:b', 'subj' => 'concept:machine'],
        ['id' => 'ev:c', 'subj' => 'concept:machine'],
        ['id' => 'ev:d', 'subj' => 'concept:machine'],
        ['id' => 'ev:e', 'subj' => 'concept:machine'],
        ['id' => 'ev:p1', 'subj' => 'concept:machine'],
        ['id' => 'ev:symptom', 'subj' => 'concept:machine'],
    ],
    'process_names' => ['proc:watch' => 'watch'],
    'isa' => [
        'concept:machine' => ['concept:device'],
        'concept:device' => ['concept:entity'],
        'concept:entity' => ['concept:root'],
    ],
];
$abductionInput = ['operation' => 'causes', 'graph' => $abductionGraph, 'effect' => 'ev:d', 'depth' => 2];
$abductionBefore = $abductionInput;
$causeReport = $abduction->analyze($abductionInput);
reflectionCheck($abductionInput === $abductionBefore, 'Abduction must not mutate input.');
$causes = $causeReport['result'];
$causeByKey = [];
foreach ($causes as $row) {
    $causeByKey[$row['cause']] = $row;
}
reflectionCheck($causeReport['format'] === AbductiveExplanationEngine::FORMAT && $causeReport['graph_read_only'] === true, 'Abduction report must be versioned and read-only.');
reflectionCheck(count($causes) === 5, 'Abduction must return five ancestor causes at depth two.');
reflectionCheck($causeByKey['ev:a'] === ['cause' => 'ev:a', 'name' => 'ev:a', 'depth' => 2, 'paths' => 2, 'score' => 1.0], 'Shared ancestor must accumulate two paths at depth two.');
reflectionCheck($causeByKey['proc:watch']['name'] === 'watch' && $causeByKey['proc:watch']['depth'] === 1, 'Process cause must use explicit display name.');
reflectionCheck(array_column($causes, 'cause') === ['ev:b', 'ev:c', 'ev:e', 'proc:watch', 'ev:a'], 'Causes must sort by score, depth and cause name.');
reflectionCheck($abduction->analyze($abductionInput) === $causeReport, 'Abduction causes must be deterministic.');

$consequences = $abduction->analyze(['operation' => 'consequences', 'graph' => $abductionGraph, 'cause' => 'ev:a', 'depth' => 2])['result'];
reflectionCheck($consequences === ['ev:b' => 1, 'ev:c' => 1, 'ev:symptom' => 1, 'ev:d' => 2], 'Forward consequences must deduplicate shared effects at the earliest depth.');
$processConsequences = $abduction->analyze(['operation' => 'consequences', 'graph' => $abductionGraph, 'cause' => 'proc:p1', 'depth' => 3])['result'];
reflectionCheck($processConsequences === ['proc:p2' => 1, 'proc:p3' => 2], 'Process trigger and causal links must propagate forward.');
reflectionCheck($abduction->analyze(['operation' => 'causes', 'graph' => $abductionGraph, 'effect' => 'ev:unknown'])['result'] === [], 'Unknown effect must yield no causes.');
reflectionCheck($abduction->analyze(['operation' => 'consequences', 'graph' => $abductionGraph, 'cause' => 'ev:unknown'])['result'] === [], 'Unknown cause must yield no consequences.');

$explained = $abduction->analyze(['operation' => 'explain', 'graph' => $abductionGraph, 'observations' => ['ev:d'], 'depth' => 2])['result'];
reflectionCheck($explained['observations'] === ['ev:d'] && count($explained['hypotheses']) >= 5, 'Explain must return competing hypotheses.');
reflectionCheck($explained['best']['causes'] === ['ev:a'] && $explained['best']['composite'] === false && $explained['best']['misses'] === [], 'Best single explanation must cover observation without misses.');
reflectionCheck($explained['sure'] === false && $explained['test'] !== null && $explained['unexplained'] === [], 'Ambiguous explanation must not be sure and must propose a test.');
reflectionCheck($explained['test']['observe'] === 'ev:symptom' && $explained['test']['distinguishes'] === ['ev:a'] && $explained['test']['split'] === [1, 4], 'Explain test must score top hypotheses and observe the unique consequence.');
reflectionCheck(abs($explained['best']['p'] - 0.2084) < 0.001, 'Best posterior probability must follow noisy-OR normalization.');
$sureExplain = $abduction->analyze([
    'operation' => 'explain',
    'graph' => [
        'causal' => [['cause' => 'ev:root', 'effect' => 'ev:leaf']],
        'events' => [['id' => 'ev:root', 'subj' => 'concept:x'], ['id' => 'ev:leaf', 'subj' => 'concept:x']],
    ],
    'observations' => ['ev:leaf'],
    'depth' => 1,
])['result'];
reflectionCheck($sureExplain['best']['causes'] === ['ev:root'] && $sureExplain['sure'] === true && $sureExplain['test'] === null && abs($sureExplain['best']['p'] - 1.0) < 1e-9, 'Single covering explanation must be sure and omit test.');

$discriminating = $abduction->analyze([
    'operation' => 'discriminating_test',
    'graph' => $abductionGraph,
    'hypotheses' => [['cause' => 'ev:a', 'p' => 0.5], ['cause' => 'ev:e', 'p' => 0.5]],
    'skip' => ['ev:d'],
])['result'];
reflectionCheck($discriminating !== null && $discriminating['observe'] === 'ev:b', 'Discriminating test must choose the lexicographically first tied observation.');
reflectionCheck($discriminating['distinguishes'] === ['ev:a'] && $discriminating['split'] === [1, 2], 'Discriminating test must split hypotheses and name distinguished cause.');
reflectionCheck(abs($discriminating['p_yes'] - 0.375) < 1e-9 && $discriminating['gain'] > 0.0, 'Information gain and probability of yes must be computed.');
$aboutGraph = $abduction->analyze([
    'operation' => 'discriminating_test',
    'graph' => [
        'causal' => [['cause' => 'ev:a', 'effect' => 'ev:b'], ['cause' => 'ev:e', 'effect' => 'ev:d']],
        'events' => [
            ['id' => 'ev:a', 'subj' => 'concept:x'],
            ['id' => 'ev:e', 'subj' => 'concept:x'],
            ['id' => 'ev:b', 'subj' => 'concept:x'],
            ['id' => 'ev:d', 'subj' => 'concept:other'],
        ],
        'isa' => ['concept:x' => ['concept:root']],
    ],
    'hypotheses' => [['cause' => 'ev:a'], ['cause' => 'ev:e']],
    'skip' => [],
    'about' => ['concept:x', 'concept:root'],
])['result'];
reflectionCheck($aboutGraph !== null && $aboutGraph['observe'] === 'ev:b', 'About lineage must restrict observable consequences to related concepts.');
reflectionCheck($abduction->analyze(['operation' => 'param', 'graph' => $abductionGraph, 'key' => 'step'])['result'] === 0.7, 'Default abduction step parameter must be 0.7.');
reflectionCheck($abduction->analyze(['operation' => 'param', 'graph' => $abductionGraph, 'key' => 'step', 'params' => ['step' => 0.8]])['result'] === 0.8, 'Explicit abduction parameter must override default.');
$noObservations = false;
try {
    $abduction->analyze(['operation' => 'explain', 'graph' => $abductionGraph, 'observations' => []]);
} catch (InvalidArgumentException) {
    $noObservations = true;
}
reflectionCheck($noObservations, 'Explain without observations must be rejected.');
$badAbductionDepth = false;
try {
    $abduction->analyze(['operation' => 'causes', 'graph' => $abductionGraph, 'effect' => 'ev:d', 'depth' => 'two']);
} catch (InvalidArgumentException) {
    $badAbductionDepth = true;
}
reflectionCheck($badAbductionDepth, 'Non-integer abduction depth must be rejected.');
$badCausalEdge = false;
try {
    $abduction->analyze(['operation' => 'causes', 'graph' => ['causal' => [['cause' => 'ev:a']]], 'effect' => 'ev:a']);
} catch (InvalidArgumentException) {
    $badCausalEdge = true;
}
reflectionCheck($badCausalEdge, 'Incomplete causal edge must be rejected.');
$badAbductionOperation = false;
try {
    $abduction->analyze(['operation' => 'other', 'graph' => $abductionGraph]);
} catch (InvalidArgumentException) {
    $badAbductionOperation = true;
}
reflectionCheck($badAbductionOperation, 'Unknown abduction operation must be rejected.');

// ── Reflection lines ────────────────────────────────────────────────────────
$reflection = new ReflectionLineEngine();
$reflectionInput = [
    'operation' => 'line',
    'topic' => 'c:duck',
    'line' => 'essence',
    'ring' => 3,
    'times' => 0,
    'self_concept' => 'self:agent',
    'concepts' => [
        'c:duck' => ['head' => 'duck', 'mods' => 'water'],
        'c:chick' => ['head' => 'chick', 'mods' => ''],
        'c:water' => ['head' => 'water', 'mods' => ''],
        'c:happy' => ['head' => 'happy', 'mods' => ''],
        'c:rock' => ['head' => 'rock', 'mods' => ''],
        'c:wing' => ['head' => 'wing', 'mods' => ''],
        'c:beak' => ['head' => 'beak', 'mods' => ''],
        'c:density' => ['head' => 'density', 'mods' => ''],
        'c:iron' => ['head' => 'iron', 'mods' => ''],
        'c:spring' => ['head' => 'spring', 'mods' => ''],
        'c:winter' => ['head' => 'winter', 'mods' => ''],
        'c:autumn' => ['head' => 'autumn', 'mods' => ''],
        'c:swan' => ['head' => 'swan', 'mods' => ''],
        'c:value' => ['head' => 'value', 'mods' => ''],
        'c:gravity' => ['head' => 'gravity', 'mods' => ''],
        'g:bird' => ['head' => 'bird', 'mods' => ''],
        'self:agent' => ['head' => 'agent', 'mods' => 'self'],
    ],
    'relations' => [
        ['subj' => 'c:duck', 'rel' => 'is_a', 'obj' => 'g:bird'],
        ['subj' => 'c:chick', 'rel' => 'is_a', 'obj' => 'g:bird'],
        ['subj' => 'c:duck', 'rel' => 'needs', 'obj' => 'c:water'],
        ['subj' => 'c:duck', 'rel' => 'gives', 'obj' => 'c:happy'],
        ['subj' => 'c:duck', 'rel' => 'opposite_of', 'obj' => 'c:rock'],
        ['subj' => 'c:duck', 'rel' => 'has_part', 'obj' => 'c:wing', 'qty' => 2],
        ['subj' => 'c:winter', 'rel' => 'next', 'obj' => 'c:spring', 'n' => 1],
        ['subj' => 'c:autumn', 'rel' => 'next', 'obj' => 'c:winter', 'n' => 2],
        ['subj' => 'c:swan', 'rel' => 'needs', 'obj' => 'c:water', 'n' => 4],
        ['subj' => 'c:swan', 'rel' => 'gives', 'obj' => 'c:happy', 'n' => 5],
        ['subj' => 'self:agent', 'rel' => 'values', 'obj' => 'c:value', 'n' => 6],
        ['subj' => 'c:happy', 'rel' => 'leads_to', 'obj' => 'c:value', 'n' => 7],
    ],
    'essence' => [
        ['concept' => 'c:duck', 'kind' => 'essential', 'note' => 'duck is a water bird', 'n' => 3],
        ['concept' => 'c:duck', 'kind' => 'thought', 'note' => 'first thought', 'n' => 1],
        ['concept' => 'c:duck', 'kind' => 'thought', 'note' => 'second thought', 'n' => 2],
        ['concept' => 'g:bird', 'kind' => 'essential', 'note' => 'bird is an animal', 'n' => 1],
    ],
    'genera' => ['c:chick' => ['g:bird']],
    'events' => [
        ['id' => 'ev:1', 'subj' => 'c:duck'],
        ['id' => 'ev:2', 'subj' => 'c:rock'],
    ],
    'causal' => [
        ['cause' => 'ev:rain', 'effect' => 'ev:1'],
        ['cause' => 'ev:1', 'effect' => 'ev:happy'],
        ['cause' => 'ev:2', 'effect' => 'ev:3'],
    ],
    'decomposition_steps' => [
        ['rel' => 'has_part', 'items' => ['c:wing', 'c:beak'], 'qty' => ['c:wing' => 2, 'c:beak' => 1]],
    ],
    'weaknesses' => [
        ['where' => 'c:wing', 'owner' => 'c:duck', 'genus' => false, 'part' => 'c:wing', 'failure' => 'break', 'note' => 'weak wing', 'addr' => 'weak:1'],
    ],
    'laws' => [
        ['id' => 'law:0', 'name' => 'law zero', 'note' => 'constant rejected', 'terms' => ['c:gravity', 'c:duck']],
        ['id' => 'law:1', 'name' => 'law one', 'note' => 'constant rejected two', 'terms' => ['c:duck', 'c:gravity']],
        ['id' => 'law:2', 'name' => 'law two', 'note' => 'usable buoyancy', 'terms' => ['c:duck', 'c:water']],
    ],
    'constants' => ['c:gravity'],
    'measures' => [
        ['concept' => 'c:water', 'param' => 'density', 'title' => 'density sample', 'num' => 1000, 'den' => 1, 'unit' => 'kg/m3'],
        ['concept' => 'c:iron', 'param' => 'density', 'title' => 'density test', 'num' => 7870, 'den' => 1, 'unit' => 'kg/m3'],
    ],
    'place' => [
        'c:duck' => ['spheres' => ['sphere:water']],
        'c:rock' => ['spheres' => ['obj:world']],
    ],
];
$reflectionBefore = $reflectionInput;
$essenceClaim = $reflection->analyze($reflectionInput)['result']['claim'];
reflectionCheck($reflectionInput === $reflectionBefore, 'Reflection must not mutate input.');
reflectionCheck($essenceClaim['kind'] === 'reflect_essence' && $essenceClaim['roles'] === ['theme' => 'c:duck'], 'Own essential row must win.');
reflectionCheck($essenceClaim['values'] === ['note' => 'duck is a water bird'] && $essenceClaim['status'] === 'known' && $essenceClaim['proof'] === ['source_essence:c:duck#3'], 'Own essence claim must preserve note, status and provenance.');
$genusEssence = $reflection->analyze(['operation' => 'line', 'topic' => 'c:chick', 'line' => 'essence', 'concepts' => $reflectionInput['concepts'], 'relations' => $reflectionInput['relations'], 'essence' => $reflectionInput['essence'], 'genera' => $reflectionInput['genera']])['result']['claim'];
reflectionCheck($genusEssence['kind'] === 'reflect_essence_genus' && $genusEssence['roles'] === ['theme' => 'c:chick', 'genus' => 'g:bird'] && $genusEssence['status'] === 'derived', 'Genus essence must be used when own essence is absent.');
reflectionCheck($genusEssence['proof'] === ['source_relation:c:chick|is_a|g:bird', 'source_essence:g:bird#1'], 'Genus essence must retain relation and essence proof.');

$line = function (string $line, array $extra = []) use ($reflection, $reflectionInput): ?array {
    $input = $extra + [
        'operation' => 'line', 'topic' => 'c:duck', 'line' => $line,
        'concepts' => $reflectionInput['concepts'], 'relations' => $reflectionInput['relations'],
        'essence' => $reflectionInput['essence'], 'genera' => $reflectionInput['genera'],
        'events' => $reflectionInput['events'], 'causal' => $reflectionInput['causal'],
        'decomposition_steps' => $reflectionInput['decomposition_steps'],
        'weaknesses' => $reflectionInput['weaknesses'], 'laws' => $reflectionInput['laws'],
        'constants' => $reflectionInput['constants'], 'measures' => $reflectionInput['measures'],
        'place' => $reflectionInput['place'], 'self_concept' => 'self:agent',
    ];
    return $reflection->analyze($input)['result']['claim'];
};
reflectionCheck($line('needs')['roles'] === ['theme' => 'c:duck', 'items' => ['c:water']], 'Needs line must return direct relation items.');
reflectionCheck($line('gives')['kind'] === 'reflect_gives' && $line('gives')['roles']['items'] === ['c:happy'], 'Gives line must return direct items.');
reflectionCheck($line('opposite')['roles']['items'] === ['c:rock'] && $line('opposite')['proof'] === ['source_relation:c:duck|opposite_of|c:rock'], 'Opposite line must map opposite_of relation.');
$whence = $line('cause');
reflectionCheck($whence['kind'] === 'whence' && $whence['roles'] === ['theme' => 'c:duck'] && $whence['values']['causes'] === [['ev' => 'ev:rain', 'theme' => null, 'tense' => 'pres']], 'Cause line must prefer incoming causes for subject event.');
reflectionCheck($whence['proof'] === ['source_causal:ev:rain|ev:1'], 'Whence must keep all causal proof addresses.');
$effects = $reflection->analyze(['operation' => 'line', 'topic' => 'c:rock', 'line' => 'cause', 'concepts' => $reflectionInput['concepts'], 'relations' => $reflectionInput['relations'], 'events' => $reflectionInput['events'], 'causal' => $reflectionInput['causal']])['result']['claim'];
reflectionCheck($effects['kind'] === 'effects' && $effects['values']['effects'] === [['ev' => 'ev:3', 'theme' => null, 'tense' => 'pres', 'inv' => true]], 'Effects line must expose outgoing effects when causes are absent.');
$structure = $line('structure');
reflectionCheck($structure['kind'] === 'decomp_step' && $structure['roles']['wholes'] === ['c:duck'] && $structure['values']['qty'] === ['c:wing' => 2, 'c:beak' => 1], 'Structure line must map quantities to items.');
$weak = $line('weak');
reflectionCheck($weak['kind'] === 'weak_main' && $weak['values']['count'] === [2, 1] && $weak['proof'] === ['weak:1'], 'Weak line must double count above one and keep address.');
$law = $line('law');
reflectionCheck($law['kind'] === 'reflect_law' && $law['proof'] === ['source_law:law:2'] && $law['roles']['items'] === ['c:water'], 'Law line must reject constant law and choose usable law.');
$example = $line('example', ['topic' => 'c:density']);
reflectionCheck($example['kind'] === 'reflect_example' && $example['roles'] === ['a' => 'c:iron', 'b' => 'c:water'], 'Example line must compare two distinct owners in concept order.');
reflectionCheck($example['values']['va'] === '7870' && $example['values']['vb'] === '1000' && $example['proof'] === ['source_measure:c:iron|density', 'source_measure:c:water|density'], 'Example line must preserve rational text, unit and proof.');
reflectionCheck(ReflectionLineEngine::measureText(5, 2) === '2,5' && ReflectionLineEngine::measureText(1, 3) === '1/3' && ReflectionLineEngine::measureText(-5, 2) === '−2,5' && ReflectionLineEngine::measureText(4, 1) === '4', 'Rational measure text must match source format.');
$cycle = $reflection->analyze(['operation' => 'line', 'topic' => 'c:winter', 'line' => 'cycle', 'concepts' => $reflectionInput['concepts'], 'relations' => $reflectionInput['relations']])['result']['claim'];
reflectionCheck($cycle['kind'] === 'reflect_cycle' && $cycle['roles'] === ['theme' => 'c:winter', 'next' => 'c:spring', 'prev' => 'c:autumn'], 'Cycle line must expose next and ordered previous.');
$place = $line('place');
reflectionCheck($place['kind'] === 'world_place_pn' && $place['roles'] === ['theme' => 'c:duck', 'sphere' => 'sphere:water', 'root' => 'obj:world'], 'Place line must resolve non-world sphere.');
$worldPlace = $reflection->analyze(['operation' => 'line', 'topic' => 'c:rock', 'line' => 'place', 'concepts' => $reflectionInput['concepts'], 'place' => $reflectionInput['place']])['result']['claim'];
reflectionCheck($worldPlace === null, 'World root sphere must not produce place claim.');
$analogy = $line('analogy', ['ring' => 3]);
reflectionCheck($analogy['kind'] === 'reflect_analogy' && $analogy['roles']['other'] === 'c:swan' && $analogy['roles']['items'] === ['c:water', 'c:happy'], 'Analogy line must find shared needs/gives neighbor.');
reflectionCheck($analogy['status'] === 'derived', 'Analogy claim must remain derived.');
$value = $line('value', ['ring' => 3]);
reflectionCheck($value['kind'] === 'reflect_value' && $value['roles'] === ['theme' => 'c:duck', 'value' => 'c:value'], 'Value line must reach declared self value.');
reflectionCheck($value['values']['path'] === ['c:duck', 'c:happy', 'c:value'] && $value['proof'] === ['rings:c:duck>c:happy>c:value'], 'Value line must preserve ring path provenance.');
$thought0 = $line('thought', ['times' => 0]);
$thought1 = $line('thought', ['times' => 1]);
$thought2 = $line('thought', ['times' => 2]);
reflectionCheck($thought0['values']['note'] === 'first thought' && $thought1['values']['note'] === 'second thought' && $thought2['values']['note'] === 'first thought', 'Thought line must cycle modulo thought count.');
reflectionCheck($reflection->analyze(['operation' => 'line', 'topic' => 'c:missing', 'line' => 'essence', 'concepts' => $reflectionInput['concepts']])['result']['claim'] === null, 'Missing topic must yield no line claim.');

$reflectAll = $reflection->analyze([
    'operation' => 'reflect', 'topic' => 'c:duck',
    'order' => ['essence', 'needs', 'gives', 'opposite', 'structure', 'weak', 'law', 'example', 'cycle', 'place', 'analogy', 'value', 'thought', 'cause'],
    'told' => ['reflect_essence'], 'lines' => 5, 'ring' => 3, 'times' => 0,
    'concepts' => $reflectionInput['concepts'], 'relations' => $reflectionInput['relations'],
    'essence' => $reflectionInput['essence'], 'genera' => $reflectionInput['genera'],
    'events' => $reflectionInput['events'], 'causal' => $reflectionInput['causal'],
    'decomposition_steps' => $reflectionInput['decomposition_steps'],
    'weaknesses' => $reflectionInput['weaknesses'], 'laws' => $reflectionInput['laws'],
    'constants' => $reflectionInput['constants'], 'measures' => $reflectionInput['measures'],
    'place' => $reflectionInput['place'], 'self_concept' => 'self:agent',
]);
$claims = $reflectAll['result']['claims'];
reflectionCheck(count($claims) === 6 && $claims[5]['kind'] === 'reflect_ask', 'Reflect must append ask claim after requested lines.');
reflectionCheck($reflectAll['result']['used_lines'] === ['needs', 'gives', 'opposite', 'structure', 'weak'], 'Reflect must skip told line and stop at requested count.');
reflectionCheck(array_map(static fn (array $c): string => $c['values']['line'] ?? '', array_slice($claims, 0, 5)) === ['reflect_needs', 'reflect_gives', 'reflect_opposite', 'reflect_structure', 'reflect_weak'], 'Reflect must annotate each claim with its line kind.');
$done = $reflection->analyze([
    'operation' => 'reflect', 'topic' => 'c:duck',
    'order' => ['essence', 'needs'], 'told' => ['reflect_essence', 'reflect_needs'], 'lines' => 5,
    'concepts' => $reflectionInput['concepts'], 'relations' => $reflectionInput['relations'], 'essence' => $reflectionInput['essence'],
])['result'];
reflectionCheck($done['claims'] === [['kind' => 'reflect_done', 'roles' => ['theme' => 'c:duck'], 'values' => [], 'status' => 'known', 'proof' => []]], 'Exhausted reflection must emit reflect_done.');
$unknownTopic = $reflection->analyze(['operation' => 'reflect', 'topic' => 'c:missing', 'order' => ['essence'], 'lines' => 3, 'concepts' => $reflectionInput['concepts']])['result'];
reflectionCheck($unknownTopic['claims'] === [] && $unknownTopic['topic_known'] === false, 'Unknown topic must produce no reflection claims.');
reflectionCheck($reflection->analyze(['operation' => 'reflect', 'topic' => 'c:duck', 'order' => ['essence'], 'lines' => 1, 'told' => [], 'concepts' => $reflectionInput['concepts'], 'essence' => $reflectionInput['essence']]) === $reflection->analyze(['operation' => 'reflect', 'topic' => 'c:duck', 'order' => ['essence'], 'lines' => 1, 'told' => [], 'concepts' => $reflectionInput['concepts'], 'essence' => $reflectionInput['essence']]), 'Reflection must be deterministic.');
$badReflectionOrder = false;
try {
    $reflection->analyze(['operation' => 'reflect', 'topic' => 'c:duck', 'order' => 'essence', 'concepts' => $reflectionInput['concepts']]);
} catch (InvalidArgumentException) {
    $badReflectionOrder = true;
}
reflectionCheck($badReflectionOrder, 'Non-list reflection order must be rejected.');
$badMeasureDenominator = false;
try {
    $reflection->analyze(['operation' => 'line', 'topic' => 'c:duck', 'line' => 'essence', 'concepts' => $reflectionInput['concepts'], 'measures' => [['concept' => 'c:water', 'param' => 'x', 'title' => 'x', 'num' => 1, 'den' => 0, 'unit' => 'u']]]);
} catch (InvalidArgumentException) {
    $badMeasureDenominator = true;
}
reflectionCheck($badMeasureDenominator, 'Zero measure denominator must be rejected.');

// ── Teacher self-check ──────────────────────────────────────────────────────
$teacher = new TeacherSelfCheckEngine();
$teacherWorld = [
    'concepts' => [
        'g:animal' => ['head' => 'animal', 'mods' => '', 'status' => 'long_term'],
        'g:tool' => ['head' => 'tool', 'mods' => '', 'status' => 'long_term'],
        'g:singleton' => ['head' => 'singleton', 'mods' => '', 'status' => 'long_term'],
        'g:instrument' => ['head' => 'инструмент', 'mods' => '', 'status' => 'long_term'],
        'c:dog' => ['head' => 'dog', 'mods' => '', 'status' => 'long_term'],
        'c:cat' => ['head' => 'cat', 'mods' => '', 'status' => 'long_term'],
        'c:only' => ['head' => 'only', 'mods' => '', 'status' => 'long_term'],
        'c:handle' => ['head' => 'handle', 'mods' => '', 'status' => 'long_term'],
        'c:puppy' => ['head' => 'puppy', 'mods' => '', 'status' => 'long_term'],
        'c:hammer' => ['head' => 'hammer', 'mods' => 'metal', 'status' => 'long_term'],
        'c:wrench' => ['head' => 'wrench', 'mods' => '', 'status' => 'long_term'],
        'c:drill' => ['head' => 'drill', 'mods' => '', 'status' => 'long_term'],
        'c:computer' => ['head' => 'computer', 'mods' => '', 'status' => 'new:temp'],
        'c:generic' => ['head' => 'понятие', 'mods' => '', 'status' => 'long_term'],
        'c:tree_bio' => ['head' => 'tree', 'mods' => 'bio', 'status' => 'long_term'],
        'c:duck' => ['head' => 'duck', 'mods' => '', 'status' => 'long_term', 'source' => 'teacher:t1:run1'],
        'c:sobaka' => ['head' => 'собака', 'mods' => '', 'status' => 'long_term'],
    ],
    'relations' => [
        ['subj' => 'c:dog', 'rel' => 'is_a', 'obj' => 'g:animal'],
        ['subj' => 'c:cat', 'rel' => 'is_a', 'obj' => 'g:animal'],
        ['subj' => 'c:only', 'rel' => 'is_a', 'obj' => 'g:singleton'],
        ['subj' => 'c:puppy', 'rel' => 'is_a', 'obj' => 'c:dog'],
        ['subj' => 'c:hammer', 'rel' => 'is_a', 'obj' => 'g:tool'],
        ['subj' => 'c:wrench', 'rel' => 'is_a', 'obj' => 'g:tool'],
        ['subj' => 'c:hammer', 'rel' => 'is_a', 'obj' => 'g:instrument'],
        ['subj' => 'c:drill', 'rel' => 'is_a', 'obj' => 'g:instrument'],
        ['subj' => 'c:handle', 'rel' => 'has_part', 'obj' => 'c:hammer'],
    ],
    'domains' => [
        ['concept' => 'g:tool', 'domain' => 'dom:mech'],
        ['concept' => 'g:animal', 'domain' => 'dom:it'],
        ['concept' => 'c:tree_bio', 'domain' => 'dom:bio'],
    ],
    'domain_parent' => [
        'dom:tech' => 'dom:world',
        'dom:mech' => 'dom:tech',
        'dom:it' => 'dom:tech',
        'dom:bio' => 'dom:world',
    ],
    'morphology' => [
        'инструмент' => [['pos' => 'NOUN', 'lemma' => 'инструмент', 'nominative' => true]],
        'ударного' => [['pos' => 'ADJ', 'lemma' => 'ударный', 'nominative' => false]],
        'действия' => [['pos' => 'NOUN', 'lemma' => 'действие', 'nominative' => false]],
        'собака' => [['pos' => 'NOUN', 'lemma' => 'собака', 'nominative' => true]],
        'кошка' => [['pos' => 'NOUN', 'lemma' => 'кошка', 'nominative' => true]],
        'бегает' => [['pos' => 'VERB', 'lemma' => 'бегать', 'nominative' => false]],
        'использует' => [['pos' => 'VERB', 'lemma' => 'использовать', 'nominative' => false]],
    ],
    'known_heads' => ['собака'],
    'stage_decisions' => array_merge(
        array_fill(0, 7, ['teacher' => 't1', 'domain' => 'dom:it', 'status' => 'rejected']),
        array_fill(0, 3, ['teacher' => 't1', 'domain' => 'dom:it', 'status' => 'transferred'])
    ),
];
$teacherInput = [
    'operation' => 'concept', 'row' => ['domain' => 'dom:it', 'definition' => 'собака — это инструмент ударного действия', 'teacher' => 't2'],
    'genus_id' => 'g:animal', 'existing' => null, 'world' => $teacherWorld,
];
$teacherBefore = $teacherInput;
$t3 = $teacher->analyze($teacherInput);
reflectionCheck($teacherInput === $teacherBefore, 'Teacher self-check must not mutate input.');
reflectionCheck($t3['format'] === TeacherSelfCheckEngine::FORMAT && $t3['admission_decided'] === false, 'Teacher self-check must be versioned and advisory.');
reflectionCheck($t3['result']['notes'] === ['T3: в определении род «инструмент», а записан «animal»'], 'Definition head mismatch must yield T3.');

$conceptRow = ['domain' => 'dom:it', 'definition' => 'animal — это animal', 'teacher' => 't2'];
$clean = $teacher->analyze([
    'operation' => 'concept', 'row' => $conceptRow, 'genus_id' => 'g:animal', 'existing' => null,
    'world' => array_merge($teacherWorld, ['morphology' => ['animal' => [['pos' => 'NOUN', 'lemma' => 'animal', 'nominative' => true]]]]),
])['result']['notes'];
reflectionCheck($clean === [], 'Valid concept must have no notes.');
$t1 = $teacher->analyze(['operation' => 'concept', 'row' => $conceptRow, 'genus_id' => 'c:computer', 'existing' => null, 'world' => $teacherWorld])['result']['notes'];
reflectionCheck(in_array('T1: род «computer» — временная заготовка, не понятие картины мира', $t1, true) && !in_array('T2: у рода «computer» в картине мира меньше двух видов', $t1, true), 'New temporary genus must yield T1 without T2.');
$t2 = $teacher->analyze(['operation' => 'concept', 'row' => ['domain' => 'dom:it', 'definition' => '', 'teacher' => 't2'], 'genus_id' => 'g:singleton', 'existing' => null, 'world' => $teacherWorld])['result']['notes'];
reflectionCheck(in_array('T2: у рода «singleton» в картине мира меньше двух видов', $t2, true), 'Genus with one species must yield T2.');
$t4 = $teacher->analyze(['operation' => 'concept', 'row' => ['domain' => 'dom:it', 'definition' => '', 'teacher' => 't2'], 'genus_id' => 'g:tool', 'existing' => null, 'world' => $teacherWorld])['result']['notes'];
reflectionCheck(in_array('T4: род «tool» из другой ветви (dom:mech)', $t4, true), 'Sibling branch genus must yield T4.');
$t5 = $teacher->analyze(['operation' => 'concept', 'row' => ['domain' => 'dom:it', 'definition' => '', 'teacher' => 't2'], 'genus_id' => null, 'existing' => 'c:tree_bio', 'world' => $teacherWorld])['result']['notes'];
reflectionCheck(in_array('T5: «bio tree» уже есть в другой области (dom:bio) — омоним, нужен свой смысл', $t5, true), 'Existing homonym in unrelated domain must yield T5.');
$t10 = $teacher->analyze(['operation' => 'concept', 'row' => ['domain' => 'dom:it', 'definition' => '', 'teacher' => 't2'], 'genus_id' => 'c:generic', 'existing' => null, 'world' => $teacherWorld])['result']['notes'];
reflectionCheck(in_array('T10: род «понятие» слишком общий — нужен ближайший', $t10, true), 'Empty genus must yield T10.');
$t9 = $teacher->analyze(['operation' => 'concept', 'row' => ['domain' => 'dom:it', 'definition' => '', 'teacher' => 't1'], 'genus_id' => 'g:animal', 'existing' => null, 'world' => $teacherWorld])['result']['notes'];
reflectionCheck(in_array('T9: в этой области у учителя отклонено 7 из 10 решений', $t9, true), 'Distrusted teacher must yield T9.');

$relationClean = $teacher->analyze(['operation' => 'relation', 'row' => ['teacher' => 't2', 'run' => 'r2'], 'subj' => 'c:cat', 'rel' => 'has_part', 'obj' => 'c:tail', 'world' => $teacherWorld])['result'];
reflectionCheck($relationClean === ['note' => null], 'Relation without reversal or self-support must have null note.');
$t6HasPart = $teacher->analyze(['operation' => 'relation', 'row' => ['teacher' => 't2', 'run' => 'r2'], 'subj' => 'c:hammer', 'rel' => 'has_part', 'obj' => 'c:handle', 'world' => $teacherWorld])['result']['note'];
reflectionCheck($t6HasPart === 'T6: в картине мира связь обратная — handle has_part metal hammer', 'Reversed has_part relation must yield T6.');
$t6Isa = $teacher->analyze(['operation' => 'relation', 'row' => ['teacher' => 't2', 'run' => 'r2'], 'subj' => 'g:animal', 'rel' => 'is_a', 'obj' => 'c:puppy', 'world' => $teacherWorld])['result']['note'];
reflectionCheck($t6Isa === 'T6: «puppy» уже вид «animal»', 'Transitive is_a reversal must yield T6.');
$t7 = $teacher->analyze(['operation' => 'relation', 'row' => ['teacher' => 't1', 'run' => 'run1'], 'subj' => 'c:cat', 'rel' => 'gives', 'obj' => 'c:duck', 'world' => $teacherWorld])['result']['note'];
reflectionCheck($t7 === 'T7: значение «duck» принёс тот же учитель тем же запуском', 'Same teacher and run source must yield T7.');
$relationNull = $teacher->analyze(['operation' => 'relation', 'row' => ['teacher' => 't2', 'run' => 'r2'], 'subj' => 'c:cat', 'rel' => 'gives', 'obj' => null, 'world' => $teacherWorld])['result'];
reflectionCheck($relationNull === ['note' => null], 'Null relation object must produce no note.');

$ruleLatin = $teacher->analyze(['operation' => 'rule', 'row' => ['body' => 'собака использует has_part', 'teacher' => 't2', 'domain' => 'dom:it'], 'world' => $teacherWorld])['result']['notes'];
reflectionCheck($ruleLatin === ['T8: в тексте правила латиница — код переносится в пример'], 'Latin letters in rule body must yield T8.');
$ruleKnown = $teacher->analyze(['operation' => 'rule', 'row' => ['body' => 'собака бегает быстро', 'teacher' => 't2', 'domain' => 'dom:it'], 'world' => $teacherWorld])['result']['notes'];
reflectionCheck($ruleKnown === [], 'Rule naming a known concept must have no notes.');
$ruleUnknown = $teacher->analyze(['operation' => 'rule', 'row' => ['body' => 'кошка бегает быстро', 'teacher' => 't2', 'domain' => 'dom:it'], 'world' => $teacherWorld])['result']['notes'];
reflectionCheck($ruleUnknown === ['T8: в правиле не названо ни одного понятия картины мира'], 'Rule without known concept must yield T8.');
$ruleDistrust = $teacher->analyze(['operation' => 'rule', 'row' => ['body' => 'собака бегает быстро', 'teacher' => 't1', 'domain' => 'dom:it'], 'world' => $teacherWorld])['result']['notes'];
reflectionCheck($ruleDistrust === ['T9: в этой области у учителя отклонено 7 из 10 решений'], 'Rule from distrusted teacher must yield T9.');
reflectionCheck(count(TeacherSelfCheckEngine::RULES) === 10, 'Teacher self-check must expose all ten rule definitions.');
foreach (['T1', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'T8', 'T9', 'T10'] as $ruleId) {
    reflectionCheck(in_array($ruleId, array_column(TeacherSelfCheckEngine::RULES, 0), true), 'Missing teacher rule definition: ' . $ruleId);
}
$badTeacherOperation = false;
try {
    $teacher->analyze(['operation' => 'other', 'row' => [], 'world' => $teacherWorld]);
} catch (InvalidArgumentException) {
    $badTeacherOperation = true;
}
reflectionCheck($badTeacherOperation, 'Unknown teacher self-check operation must be rejected.');
$badTeacherWorld = false;
try {
    $teacher->analyze(['operation' => 'rule', 'row' => ['body' => 'собака'], 'world' => ['concepts' => [], 'relations' => 'bad']]);
} catch (InvalidArgumentException) {
    $badTeacherWorld = true;
}
reflectionCheck($badTeacherWorld, 'Malformed teacher world must be rejected.');

// ── Hypothesis loop ─────────────────────────────────────────────────────────
$hypothesis = new HypothesisLoopEngine();
$worldGraph = [
    'out' => [
        'concept:car' => [
            'is_a' => ['concept:vehicle'],
            'has_part' => ['concept:wheel', 'concept:engine'],
            'made_of' => ['material:steel'],
            'used_for' => ['concept:transport'],
        ],
        'concept:truck' => ['is_a' => ['concept:vehicle'], 'has_part' => ['concept:wheel']],
        'concept:bike' => ['is_a' => ['concept:vehicle'], 'has_part' => ['concept:wheel']],
        'concept:bus' => ['is_a' => ['concept:vehicle'], 'has_part' => ['concept:wheel']],
        'concept:vehicle' => ['has_part' => ['concept:wheel']],
        'concept:engine' => ['part_of' => ['concept:car']],
        'self:agent' => ['values' => ['concept:value']],
        'concept:value' => ['leads_to' => ['concept:value']],
    ],
    'doubted_edges' => [['concept:car', 'has_part', 'concept:brake']],
];
$layerResult = $hypothesis->analyze(['operation' => 'layer', 'rel' => 'has_part'])['result'];
reflectionCheck($layerResult === ['layer' => 'structure'], 'Relation layer must map has_part to structure.');
reflectionCheck($hypothesis->analyze(['operation' => 'layer', 'rel' => 'used_for'])['result']['layer'] === 'function', 'used_for must map to function layer.');
reflectionCheck($hypothesis->analyze(['operation' => 'layer', 'rel' => 'unknown'])['result']['layer'] === 'other', 'Unknown relation must map to other layer.');

$openInput = [
    'operation' => 'open', 'graph' => $worldGraph, 'task' => 'repair vehicle', 'seeds' => ['concept:car'],
    'hide' => [['concept:car', 'has_part', 'concept:wheel']], 'goal' => 'find hidden parts',
];
$openBefore = $openInput;
$opened = $hypothesis->analyze($openInput);
reflectionCheck($openInput === $openBefore, 'Hypothesis open must not mutate input.');
$sessionId = $opened['result']['session_id'];
$state = $opened['state'];
reflectionCheck($sessionId === 1 && $opened['result']['slice']['nodes'] >= 6 && $opened['result']['slice']['edges'] >= 7, 'Open must create a bounded slice session.');
reflectionCheck($state['sessions'][$sessionId]['hide'] === [['concept:car', 'has_part', 'concept:wheel']], 'Session must retain hide specification.');
reflectionCheck($state['sessions'][$sessionId]['trace'][0]['what'] === 'copy', 'Open must record copy trace.');
$slice = $hypothesis->analyze(['operation' => 'slice', 'session_id' => $sessionId, 'state' => $state])['result'];
reflectionCheck($slice === ['nodes' => $opened['result']['slice']['nodes'], 'edges' => $opened['result']['slice']['edges']], 'Slice must report session node and edge count.');

$activation = $hypothesis->analyze(['operation' => 'activate', 'session_id' => $sessionId, 'state' => $state])['result'];
reflectionCheck(!isset($activation['concept:car']), 'Activation must exclude seed itself.');
reflectionCheck(isset($activation['concept:wheel']) && $activation['concept:wheel'] > 0, 'Activation must reach wheel through alternative path.');
$activationSorted = array_values($activation);
$activationCopy = $activationSorted;
usort($activationCopy, static fn (float $a, float $b): int => $b <=> $a);
reflectionCheck($activationSorted === $activationCopy, 'Activation must be sorted descending.');

$rules = $hypothesis->analyze(['operation' => 'mine_rules', 'session_id' => $sessionId, 'rel' => 'has_part', 'state' => $state]);
$state = $rules['state'];
$ruleMap = $rules['result'];
reflectionCheck(isset($ruleMap['is_a/has_part']), 'Path mining must find is_a/has_part rule.');
reflectionCheck($ruleMap['is_a/has_part'][0] === 3 && $ruleMap['is_a/has_part'][1] === 4 && abs($ruleMap['is_a/has_part'][2] - 0.75) < 1e-9, 'Rule must compute support, count and confidence.');
$sessionRules = $hypothesis->analyze(['operation' => 'session_rules', 'session_id' => $sessionId, 'rel' => 'has_part', 'state' => $state])['result'];
reflectionCheck($sessionRules['rules'] === $ruleMap, 'Session rules must expose mined rules.');

$proposed = $hypothesis->analyze(['operation' => 'propose', 'graph' => $worldGraph, 'session_id' => $sessionId, 'subj' => 'concept:car', 'rel' => 'has_part', 'k' => 10, 'state' => $state]);
$state = $proposed['state'];
$proposals = $proposed['result'];
$wheelProposal = null;
foreach ($proposals as $candidate) {
    if ($candidate['value'] === 'concept:wheel') {
        $wheelProposal = $candidate;
        break;
    }
}
reflectionCheck($wheelProposal !== null, 'Proposal must include hidden wheel through path rule.');
reflectionCheck($wheelProposal['state'] === 'INFERRED' && $wheelProposal['category'] === 'accepted' && $wheelProposal['gen'] === 'path_rule' && $wheelProposal['passed'] === true, 'Confident rule with support must yield INFERRED accepted proposal.');
reflectionCheck($wheelProposal['checks']['self'] === true && $wheelProposal['checks']['kind_part'] === true && $wheelProposal['checks']['contradiction'] === true && $wheelProposal['checks']['rejected_before'] === true, 'Hard checks must pass for hidden wheel.');
reflectionCheck(in_array('base', array_merge(...array_map(static fn (array $c): array => $c['evidence'], $proposals))) === false, 'Proposals without base scores must not invent base evidence.');
$chains = $hypothesis->analyze(['operation' => 'chains', 'session_id' => $sessionId, 'start' => 'concept:car', 'body' => 'is_a/has_part', 'target' => 'concept:wheel', 'limit' => 3, 'state' => $state])['result'];
reflectionCheck($chains === [['concept:car', 'is_a', 'concept:vehicle', 'has_part', 'concept:wheel']], 'Chains must return concrete path matching body.');
reflectionCheck($hypothesis->analyze(['operation' => 'slice_fan', 'session_id' => $sessionId, 'node' => 'concept:car', 'state' => $state])['result']['fan'] > 0, 'Slice fan must count session adjacency.');
reflectionCheck($hypothesis->analyze(['operation' => 'global_fan', 'graph' => $worldGraph, 'node' => 'concept:vehicle'])['result']['fan'] > 0, 'Global fan must count graph adjacency.');
$kinds = $hypothesis->analyze(['operation' => 'kinds', 'graph' => $worldGraph, 'node' => 'concept:vehicle'])['result']['kinds'];
sort($kinds, SORT_STRING);
reflectionCheck($kinds === ['concept:bike', 'concept:bus', 'concept:car', 'concept:truck'], 'Kinds must return reverse is_a subjects.');

$partRank = $hypothesis->analyze(['operation' => 'part_rank', 'graph' => $worldGraph, 'session_id' => $sessionId, 'node' => 'concept:car', 'state' => $state])['result'];
reflectionCheck($partRank === ['rank' => -2, 'count' => 2], 'Part rank must count visible whole roles through has_part and part_of.');
$knownCheck = $hypothesis->analyze(['operation' => 'check', 'graph' => $worldGraph, 'session_id' => $sessionId, 'subj' => 'concept:car', 'rel' => 'has_part', 'obj' => 'concept:engine', 'origin' => 'rule', 'conf' => 1.0, 'support' => 3, 'state' => $state])['result'];
reflectionCheck($knownCheck['state'] === 'KNOWN' && $knownCheck['category'] === 'duplicate', 'Known visible edge must be duplicate.');
$selfCheck = $hypothesis->analyze(['operation' => 'check', 'graph' => $worldGraph, 'session_id' => $sessionId, 'subj' => 'concept:car', 'rel' => 'has_part', 'obj' => 'concept:car', 'origin' => 'rule', 'conf' => 1.0, 'state' => $state])['result'];
reflectionCheck($selfCheck['state'] === 'REJECTED' && $selfCheck['category'] === 'rejected-rule' && $selfCheck['checks']['self'] === false, 'Self relation must fail self check.');
$contradiction = $hypothesis->analyze(['operation' => 'check', 'graph' => $worldGraph, 'session_id' => $sessionId, 'subj' => 'concept:engine', 'rel' => 'has_part', 'obj' => 'concept:car', 'origin' => 'rule', 'conf' => 1.0, 'state' => $state])['result'];
reflectionCheck($contradiction['state'] === 'REJECTED' && $contradiction['category'] === 'contradiction' && $contradiction['checks']['contradiction'] === false, 'Reverse has_part must be contradiction.');
$kindPart = $hypothesis->analyze(['operation' => 'check', 'graph' => $worldGraph, 'session_id' => $sessionId, 'subj' => 'concept:car', 'rel' => 'has_part', 'obj' => 'concept:vehicle', 'origin' => 'rule', 'conf' => 1.0, 'state' => $state])['result'];
reflectionCheck($kindPart['state'] === 'REJECTED' && $kindPart['checks']['kind_part'] === false, 'Ancestor as part must fail kind_part.');
$doubted = $hypothesis->analyze(['operation' => 'check', 'graph' => $worldGraph, 'session_id' => $sessionId, 'subj' => 'concept:car', 'rel' => 'has_part', 'obj' => 'concept:brake', 'origin' => 'rule', 'conf' => 1.0, 'state' => $state])['result'];
reflectionCheck($doubted['state'] === 'REJECTED' && $doubted['category'] === 'contradiction', 'Doubted edge must fail contradiction.');
$inferred = $hypothesis->analyze(['operation' => 'check', 'graph' => $worldGraph, 'session_id' => $sessionId, 'subj' => 'concept:car', 'rel' => 'has_part', 'obj' => 'concept:mirror', 'origin' => 'path_rule', 'conf' => 0.8, 'support' => 4, 'state' => $state])['result'];
reflectionCheck($inferred['state'] === 'INFERRED' && $inferred['category'] === 'accepted', 'Rule with sufficient support and confidence must infer.');
$hypothesisState = $hypothesis->analyze(['operation' => 'check', 'graph' => $worldGraph, 'session_id' => $sessionId, 'subj' => 'concept:car', 'rel' => 'has_part', 'obj' => 'concept:mirror', 'origin' => 'path_rule', 'conf' => 0.5, 'support' => 4, 'state' => $state])['result'];
reflectionCheck($hypothesisState['state'] === 'HYPOTHESIS' && $hypothesisState['category'] === 'accepted', 'Low confidence rule must remain hypothesis.');
$genusCfg = ['genus_kinds' => 2];
$genusCheck = $hypothesis->analyze(['operation' => 'check', 'graph' => $worldGraph, 'session_id' => $sessionId, 'subj' => 'concept:newbie', 'rel' => 'is_a', 'obj' => 'concept:vehicle', 'origin' => 'rule', 'conf' => 1.0, 'support' => 0, 'state' => $state, 'config' => $genusCfg])['result'];
reflectionCheck($genusCheck['checks']['genus_kinds'] === true, 'Genus kinds check must pass with three other kinds.');
$genusFail = $hypothesis->analyze(['operation' => 'check', 'graph' => $worldGraph, 'session_id' => $sessionId, 'subj' => 'concept:newbie', 'rel' => 'is_a', 'obj' => 'concept:vehicle', 'origin' => 'rule', 'conf' => 1.0, 'support' => 0, 'state' => $state, 'config' => ['genus_kinds' => 5]])['result'];
reflectionCheck($genusFail['state'] === 'REJECTED' && $genusFail['checks']['genus_kinds'] === false, 'Genus kinds check must fail when threshold is not met.');
$disabledChecks = $hypothesis->analyze(['operation' => 'check', 'graph' => $worldGraph, 'session_id' => $sessionId, 'subj' => 'concept:car', 'rel' => 'has_part', 'obj' => 'concept:car', 'origin' => 'rule', 'conf' => 1.0, 'support' => 0, 'state' => $state, 'config' => ['checks' => 0]])['result'];
reflectionCheck($disabledChecks['state'] === 'HYPOTHESIS' && $disabledChecks['checks']['self'] === true, 'Disabled checks must map all checks to true.');

$rejectEntry = $hypothesis->analyze([
    'operation' => 'journal', 'session_id' => $sessionId, 'subj' => 'concept:car', 'rel' => 'has_part',
    'hypothesis' => ['value' => 'concept:wing', 'category' => 'rejected-rule', 'state' => 'REJECTED', 'score' => 0.1, 'gen' => 'rule', 'evidence' => [], 'checks' => ['self' => true]],
    'note' => 'rejected wing', 'at' => '2026-12-20T00:00:00+00:00', 'state' => $state,
]);
$state = $rejectEntry['state'];
reflectionCheck($rejectEntry['result']['id'] === 1 && $rejectEntry['result']['category'] === 'rejected-rule', 'Rejected journal row must append with first id.');
$rejectedBefore = $hypothesis->analyze(['operation' => 'check', 'graph' => $worldGraph, 'session_id' => $sessionId, 'subj' => 'concept:car', 'rel' => 'has_part', 'obj' => 'concept:wing', 'origin' => 'rule', 'conf' => 1.0, 'state' => $state])['result'];
reflectionCheck($rejectedBefore['state'] === 'REJECTED' && $rejectedBefore['category'] === 'duplicate' && $rejectedBefore['checks']['rejected_before'] === false, 'Previously rejected edge must fail rejected_before and become duplicate.');
$firstJournal = $hypothesis->analyze([
    'operation' => 'journal', 'session_id' => $sessionId, 'subj' => 'concept:car', 'rel' => 'has_part',
    'hypothesis' => $wheelProposal, 'note' => 'first', 'at' => '2026-12-20T00:00:01+00:00', 'state' => $state,
]);
$state = $firstJournal['state'];
reflectionCheck($firstJournal['result']['id'] === 2 && $firstJournal['result']['category'] === 'accepted' && $firstJournal['result']['state'] === 'INFERRED', 'Accepted proposal journal entry must keep evidence and confidence.');
$duplicateJournal = $hypothesis->analyze([
    'operation' => 'journal', 'session_id' => $sessionId, 'subj' => 'concept:car', 'rel' => 'has_part',
    'hypothesis' => $wheelProposal, 'note' => 'second', 'at' => '2026-12-20T00:00:02+00:00', 'state' => $state,
]);
$state = $duplicateJournal['state'];
reflectionCheck($duplicateJournal['result']['id'] === 3 && $duplicateJournal['result']['category'] === 'duplicate' && $duplicateJournal['result']['confidence'] === $wheelProposal['score'], 'Duplicate journal entry must be duplicate without raising confidence.');
$summary = $hypothesis->analyze(['operation' => 'journal_summary', 'state' => $state])['result']['summary'];
reflectionCheck($summary === ['accepted' => 1, 'duplicate' => 1, 'rejected-rule' => 1], 'Journal summary must count categories.');

$configurations = $hypothesis->analyze([
    'operation' => 'configurations', 'session_id' => $sessionId, 'class' => 'thermal', 'state' => $state,
    'state_transitions' => [
        ['class' => 'thermal', 'from_state' => 'cold', 'to_state' => 'warm', 'cond' => 'self.temp >= 5 and exec.heat > 0', 'process' => 'p1'],
        ['class' => 'thermal', 'from_state' => 'warm', 'to_state' => 'hot', 'cond' => 'self.temp >= 50 and exec.heat > 0', 'process' => 'p1'],
        ['class' => 'thermal', 'from_state' => 'hot', 'to_state' => 'cold', 'cond' => 'env.pressure < 1', 'process' => 'p1'],
        ['class' => 'other', 'from_state' => 'a', 'to_state' => 'b', 'cond' => 'self.x > 1', 'process' => 'p2'],
    ],
]);
$state = $configurations['state'];
$configResult = $configurations['result'];
reflectionCheck($configResult['states']['cold']['control'] === ['self.temp', 'exec.heat'] && $configResult['states']['hot']['control'] === ['env.pressure'], 'Configurations must derive controlled variables per state.');
reflectionCheck($configResult['with_control'] === 3 && $configResult['configs'] === 2 && $configResult['structure_changes'] === true && $configResult['same_structure'] === false, 'Configurations must detect changing control structure.');
reflectionCheck($configResult['core'] === [] && $configResult['local'] === ['env.pressure'], 'Configurations must classify core and local controls.');
reflectionCheck(count($state['sessions'][$sessionId]['config_edges']) === 5, 'Configuration edges must be recorded on explicit session state.');

$remember = $hypothesis->analyze(['operation' => 'remember', 'subj' => 'concept:car', 'rel' => 'has_part', 'obj' => 'concept:engine', 'confidence' => 0.9, 'origin' => 'loaded', 'at' => '2026-12-20T00:00:03+00:00', 'state' => $state]);
$state = $remember['state'];
reflectionCheck($remember['result'] === ['remembered' => true, 'duplicate' => false] && count($state['own']) === 1, 'Remember must add own-picture edge.');
$rememberDup = $hypothesis->analyze(['operation' => 'remember', 'subj' => 'concept:car', 'rel' => 'has_part', 'obj' => 'concept:engine', 'confidence' => 0.5, 'origin' => 'loaded2', 'state' => $state]);
reflectionCheck($rememberDup['result'] === ['remembered' => false, 'duplicate' => true] && count($rememberDup['state']['own']) === 1, 'Remember must ignore duplicate own edge.');
$ownOpen = $hypothesis->analyze(['operation' => 'open', 'graph' => $worldGraph, 'task' => 'own picture', 'seeds' => ['concept:car'], 'hide' => [['concept:car', 'has_part', 'concept:wheel']], 'state' => $state, 'config' => ['own_picture' => 1, 'own_min' => 0.5]]);
reflectionCheck($ownOpen['result']['slice']['edges'] === $opened['result']['slice']['edges'] + 1, 'Own picture must add qualified own edge into new session.');

$cfg = $hypothesis->analyze(['operation' => 'cfg', 'state' => $state, 'key' => 'hops'])['result'];
reflectionCheck($cfg === ['key' => 'hops', 'value' => 3.0], 'Cfg must expose float configuration value.');
$cfgSet = $hypothesis->analyze(['operation' => 'cfg', 'state' => $state, 'config' => ['w_rule' => 2.0]])['result'];
reflectionCheck($cfgSet['config']['w_rule'] === 2.0, 'Config override must update explicit state config.');

$baseGraph = [
    'out' => [
        'concept:x' => ['rel' => ['node:a']],
    ],
];
$baseProposal = $hypothesis->analyze([
    'operation' => 'open', 'graph' => $baseGraph, 'task' => 'base', 'seeds' => ['concept:x'],
]);
$baseState = $baseProposal['state'];
$baseSid = $baseProposal['result']['session_id'];
$baseRun = $hypothesis->analyze([
    'operation' => 'propose', 'graph' => $worldGraph, 'session_id' => $baseSid, 'subj' => 'concept:x', 'rel' => 'rel', 'k' => 5, 'state' => $baseState,
    'base_scores' => ['concept:x|rel' => [['value' => 'node:b', 'score' => 0.8], ['value' => 'node:c', 'score' => 0.4]]],
]);
$baseCandidates = [];
foreach ($baseRun['result'] as $candidate) {
    $baseCandidates[$candidate['value']] = $candidate;
}
reflectionCheck(isset($baseCandidates['node:b'], $baseCandidates['node:c']) && $baseCandidates['node:b']['score'] >= $baseCandidates['node:c']['score'], 'Base predictor scores must be normalized into candidates.');
reflectionCheck(in_array('base', $baseCandidates['node:b']['evidence'], true) && $baseCandidates['node:b']['gen'] === 'base', 'Base evidence and origin must be preserved.');

$quantity = $hypothesis->analyze([
    'operation' => 'quantity_graph', 'domain' => 'shaft',
    'design' => [
        'vars' => ['shaft' => [
            ['var' => 'M', 'unit' => 'N*m', 'title' => 'moment', 'kind' => 'input'],
            ['var' => 'd', 'unit' => 'm', 'title' => 'diameter', 'kind' => 'var'],
            ['var' => 'tau', 'unit' => 'Pa', 'title' => 'stress', 'kind' => 'result'],
        ], 'child1' => [
            ['var' => 'rho', 'unit' => 'kg/m3', 'title' => 'density', 'kind' => 'input'],
            ['var' => 'V', 'unit' => 'm3', 'title' => 'volume', 'kind' => 'input'],
            ['var' => 'm', 'unit' => 'kg', 'title' => 'mass', 'kind' => 'result'],
        ]],
        'calcs' => ['shaft' => [
            ['var' => 'tau', 'expr' => '16 * M / (pi * d^3)', 'cond' => 'material = steel'],
            ['var' => 'd', 'expr' => 'sqrt(4 * A / pi)', 'cond' => ''],
        ], 'child1' => [
            ['var' => 'm', 'expr' => 'rho * V', 'cond' => ''],
        ]],
        'children' => ['shaft' => [
            ['child' => 'child1', 'prefix' => 'fl', 'map' => 'm = rho * V; x = input * 2'],
        ]],
    ],
])['result'];
reflectionCheck(isset($quantity['edges']['d']['tau'], $quantity['edges']['M']['tau'], $quantity['edges']['material']['tau']), 'Quantity graph must add expression and condition dependencies.');
reflectionCheck($quantity['edges']['material']['tau'] === 'cond:material = steel' && $quantity['edges']['A']['d'] === 'sqrt(4 * A / pi)', 'Quantity edges must retain expressions and conditions.');
reflectionCheck($quantity['unit']['fl_rho'] === 'kg/m3' && $quantity['title']['fl_m'] === 'mass' && $quantity['kind']['tau'] === 'result', 'Quantity graph must carry units, titles and kinds through child prefix.');
reflectionCheck($quantity['edges']['input']['fl_x'] === 'map:input * 2', 'Child map must create prefixed target dependency from map expression.');
$chain = $hypothesis->analyze(['operation' => 'quantity_chain', 'quantity_graph' => $quantity, 'from' => 'M', 'to' => 'tau', 'max' => 8])['result'];
reflectionCheck($chain === [['M', null], ['tau', '16 * M / (pi * d^3)']], 'Quantity chain must find shortest path with expression.');
reflectionCheck($hypothesis->analyze(['operation' => 'quantity_chain', 'quantity_graph' => $quantity, 'from' => 'tau', 'to' => 'M'])['result'] === null, 'Quantity chain must return null when no directed path exists.');

$closed = $hypothesis->analyze(['operation' => 'close', 'session_id' => $sessionId, 'state' => $state]);
$state = $closed['state'];
reflectionCheck($closed['result'] === ['closed' => true, 'session_id' => $sessionId] && !isset($state['sessions'][$sessionId]), 'Close must remove session without deleting journal or own rows.');
reflectionCheck(count($state['journal']) === 3 && count($state['own']) === 1, 'Close must keep journal and own picture.');
$closedSlice = false;
try {
    $hypothesis->analyze(['operation' => 'slice', 'session_id' => $sessionId, 'state' => $state]);
} catch (InvalidArgumentException) {
    $closedSlice = true;
}
reflectionCheck($closedSlice, 'Closed session must not resolve.');
$badHypothesisOperation = false;
try {
    $hypothesis->analyze(['operation' => 'other']);
} catch (InvalidArgumentException) {
    $badHypothesisOperation = true;
}
reflectionCheck($badHypothesisOperation, 'Unknown hypothesis loop operation must be rejected.');
$badGraph = false;
try {
    $hypothesis->analyze(['operation' => 'open', 'graph' => ['out' => ['a' => ['rel' => 'bad']]], 'task' => 'x', 'seeds' => ['a']]);
} catch (InvalidArgumentException) {
    $badGraph = true;
}
reflectionCheck($badGraph, 'Malformed hypothesis graph must be rejected.');
$badHide = false;
try {
    $hypothesis->analyze(['operation' => 'open', 'graph' => $worldGraph, 'task' => 'x', 'seeds' => ['concept:car'], 'hide' => [['a']]]);
} catch (InvalidArgumentException) {
    $badHide = true;
}
reflectionCheck($badHide, 'Malformed hide entry must be rejected.');
$missingGraph = false;
try {
    $hypothesis->analyze(['operation' => 'open', 'task' => 'x', 'seeds' => ['concept:car']]);
} catch (InvalidArgumentException) {
    $missingGraph = true;
}
reflectionCheck($missingGraph, 'Open without graph must be rejected.');

// ── Runtime registration and unified cycle ──────────────────────────────────
$registry = InternalProcedureCatalog::createRegistry();
$ids = array_column($registry->descriptors(), 'id');
foreach ([
    'frontal.abduction',
    'frontal.reflect_lines',
    'memory.teacher_self_check',
    'frontal.hypothesis_loop',
] as $procedureId) {
    reflectionCheck(in_array($procedureId, $ids, true), 'New procedure must be registered: ' . $procedureId);
}
$iThinkRoot = dirname(__DIR__, 2);
$pdo = new PDO('sqlite::memory:');
MemoryDatabase::configure($pdo, 5000);
$database = MemoryDatabase::fromPdo($pdo);
$database->installSchema($iThinkRoot . '/database/schema/001_memory_core.sql');
$runtime = new UnifiedMindRuntime([
    'system_id' => 'abduction-reflection-teacher-hypothesis-system',
    'memoryRepository' => new MemoryRepository($pdo),
]);
$cycle = $runtime->runCycle([
    'goal' => ['question' => 'Run abductive, reflective, teacher self-check and hypothesis procedures through one runtime'],
    'procedures' => [
        ['procedure_id' => 'frontal.abduction', 'input' => ['operation' => 'causes', 'graph' => $abductionGraph, 'effect' => 'ev:d', 'depth' => 2]],
        ['procedure_id' => 'frontal.reflect_lines', 'input' => ['operation' => 'reflect', 'topic' => 'c:duck', 'order' => ['essence'], 'lines' => 1, 'concepts' => $reflectionInput['concepts'], 'essence' => $reflectionInput['essence']]],
        ['procedure_id' => 'memory.teacher_self_check', 'input' => $teacherInput],
        ['procedure_id' => 'frontal.hypothesis_loop', 'input' => $openInput],
    ],
]);
reflectionCheck(count($cycle['procedures']) === 4, 'Runtime cycle must report all four procedures.');
foreach ($cycle['procedures'] as $report) {
    reflectionCheck($report['status'] === 'COMPLETED', 'New procedure must complete: ' . $report['procedure_id']);
}
reflectionCheck($cycle['automatic_fact_promotion'] === false && $cycle['external_action_authorized'] === false, 'New cycle must preserve non-promotion and no external action.');
reflectionCheck($cycle['memory_commit_totals']['proposals_total'] === 0, 'Pure new procedures must not fabricate memory proposals.');

echo "PASS: abduction, reflection, teacher self-check and hypothesis loop capability fixtures.\n";
