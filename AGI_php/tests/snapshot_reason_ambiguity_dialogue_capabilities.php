<?php
declare(strict_types=1);

use IThink\AgiPhp\Brain\Brainstem\UnifiedMindRuntime;
use IThink\AgiPhp\Brain\TemporalLobe\EntityAmbiguityResolver;
use IThink\AgiPhp\Brain\TemporalLobe\SnapshotKnowledgeReasoner;
use IThink\AgiPhp\Brain\TemporalLobe\SymbolicDialogueEngine;
use IThink\AgiPhp\Brain\Thalamus\InternalProcedureCatalog;
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\MemoryRepository;

require_once dirname(__DIR__) . '/src/autoload.php';

function snapshotCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$snapshot = [
    'tables' => [
        'entity' => [
            ['id' => 'e:sun', 'title_ru' => 'Солнце', 'kind' => 'star', 'gender' => 'n'],
            ['id' => 'e:earth', 'title_ru' => 'Земля', 'kind' => 'planet', 'gender' => 'f'],
            ['id' => 'e:mars', 'title_ru' => 'Марс', 'kind' => 'planet', 'gender' => 'm'],
            ['id' => 'e:water', 'title_ru' => 'Вода', 'kind' => 'substance', 'gender' => 'f'],
            ['id' => 'e:kepler', 'title_ru' => 'Кеплер', 'kind' => 'scientist', 'gender' => 'm'],
            ['id' => 'e:solar', 'title_ru' => 'Солнечная система', 'kind' => 'system'],
            ['id' => 'e:galaxy', 'title_ru' => 'Галактика', 'kind' => 'system'],
            ['id' => 'e:material', 'title_ru' => 'Почва', 'kind' => 'material'],
        ],
        'link' => [
            ['from_id' => 'e:kepler', 'rel' => 'discovered', 'to_id' => 'e:mars'],
            ['from_id' => 'e:earth', 'rel' => 'part_of', 'to_id' => 'e:solar'],
            ['from_id' => 'e:solar', 'rel' => 'part_of', 'to_id' => 'e:galaxy'],
        ],
        'fact' => [
            ['id' => 'f1', 'subject' => 'e:water', 'predicate' => 'definition', 'object' => 'жидкость'],
            ['id' => 'f2', 'subject' => 'e:earth', 'predicate' => 'born', 'object' => '4.5 млрд лет'],
            ['id' => 'f3', 'subject' => 'e:earth', 'predicate' => 'definition', 'object' => 'третья планета'],
        ],
        'reason' => [
            ['kind' => 'transitive', 'rule' => '{"rel":"part_of"}'],
        ],
        'answer_tpl' => [
            ['id' => 'who', 'template' => '{title} — {object}.'],
            ['id' => 'compare', 'template' => 'Общее: {common}. Различия: {different}.'],
        ],
        'lemma' => [
            ['lemma' => 'родиться', 'paradigm' => 'p1', 'stem' => 'роди'],
        ],
        'ending' => [
            ['paradigm' => 'p1', 'gram' => 'inf', 'ending' => 'ться'],
            ['paradigm' => 'p1', 'gram' => 'past_f', 'ending' => 'лась'],
        ],
    ],
];

// ── Snapshot knowledge reasoning ────────────────────────────────────────────
$reasoner = new SnapshotKnowledgeReasoner($snapshot);
$qaWhat = $reasoner->analyze(['operation' => 'qa', 'question' => 'Что такое вода?']);
snapshotCheck($qaWhat['format'] === SnapshotKnowledgeReasoner::FORMAT, 'Snapshot reasoning report must be versioned.');
snapshotCheck($qaWhat['result'] === ['type' => 'what', 'entity' => 'e:water', 'answer' => 'Вода: жидкость.'], 'QA must answer definition question from facts.');

$qaWhen = $reasoner->analyze(['operation' => 'qa', 'question' => 'Когда родилась Земля?']);
snapshotCheck($qaWhen['result']['answer'] === 'Земля родилась: 4.5 млрд лет.', 'QA must inflect born verb by entity gender.');

$qaWho = $reasoner->analyze(['operation' => 'qa', 'question' => 'Кто открыл Марс?']);
snapshotCheck($qaWho['result']['answer'] === 'Марс — Кеплер.', 'QA must use reverse discovered link and template.');

$qaUnknown = $reasoner->analyze(['operation' => 'qa', 'question' => 'Где находится Атлантида?']);
snapshotCheck($qaUnknown['result']['answer'] === 'Не знаю ответа на этот вопрос.', 'QA must explicitly admit unknown entity.');

$explain = $reasoner->analyze(['operation' => 'explain', 'entity' => 'e:earth'])['result'];
snapshotCheck(str_contains($explain['text'], 'Земля') && str_contains($explain['text'], 'планета'), 'Explain must build definition text from entity kind.');
snapshotCheck($explain['text'] === 'Земля — это понятие (год рождения: 4.5 млрд лет; родилась: 4.5 млрд лет; definition: третья планета; часть: Солнечная система).', 'Explain must contain facts, born form and links in deterministic order.');
snapshotCheck(count($explain['facts']) === 2 && count($explain['links']) === 1, 'Explain must report matched facts and links.');

$compare = $reasoner->analyze(['operation' => 'compare', 'a' => 'e:earth', 'b' => 'e:mars'])['result'];
snapshotCheck($compare['text'] === 'Общее: kind: planet. Различия: part_of: Земля — Солнечная система; Марс — нет данных; born: Земля — 4.5 млрд лет; Марс — нет данных; definition: Земля — третья планета; Марс — нет данных.', 'Compare must separate common and different predicates.');
snapshotCheck($compare['common'][0]['values'] === ['planet'], 'Compare must keep shared kind value.');

$analogy = $reasoner->analyze(['operation' => 'analogy', 'entity' => 'e:earth', 'limit' => 5])['result'];
snapshotCheck(count($analogy) === 2 && $analogy[0]['id'] === 'e:earth' && $analogy[1]['id'] === 'e:mars', 'Analogy must include same-kind entities sorted with self first on tie.');
snapshotCheck($analogy[1]['score'] === 0 && $analogy[1]['common'] === [], 'Analogy must report shared feature counts.');

$deduce = $reasoner->analyze(['operation' => 'deduce', 'entity' => 'e:earth', 'rel' => 'part_of'])['result'];
snapshotCheck($deduce['reachable'] === ['e:solar', 'e:galaxy'], 'Deduce must traverse relation edges deterministically.');

$infer = $reasoner->analyze(['operation' => 'infer', 'entity' => 'e:earth'])['result'];
snapshotCheck($infer['facts'] === [
    ['subject' => 'e:earth', 'predicate' => 'part_of', 'object' => 'e:solar'],
    ['subject' => 'e:earth', 'predicate' => 'part_of', 'object' => 'e:galaxy'],
], 'Infer must add transitive relations from rules and reachability.');

$legacyDialogue = $reasoner->analyze(['operation' => 'dialogue', 'state' => ['context' => 'e:earth'], 'question' => 'Сравни с Марсом'])['result'];
snapshotCheck($legacyDialogue['context'] === 'e:earth' && str_starts_with($legacyDialogue['reply'], 'Общее:'), 'Single-turn reasoner dialogue must compare context entity.');

$unknownOperation = false;
try {
    $reasoner->analyze(['operation' => 'other']);
} catch (InvalidArgumentException) {
    $unknownOperation = true;
}
snapshotCheck($unknownOperation, 'Unknown snapshot operation must be rejected.');

$unknownEntity = false;
try {
    $reasoner->analyze(['operation' => 'explain', 'entity' => 'e:missing']);
} catch (InvalidArgumentException) {
    $unknownEntity = true;
}
snapshotCheck($unknownEntity, 'Unknown entity must be rejected.');

// ── Entity ambiguity resolution ─────────────────────────────────────────────
$ambiguousSnapshot = [
    'tables' => [
        'entity' => [
            ['id' => 'e:mars-planet', 'title_ru' => 'Марс', 'kind' => 'city'],
            ['id' => 'e:mars-work', 'title_ru' => 'Марс', 'kind' => 'book'],
            ['id' => 'e:sun', 'title_ru' => 'Солнце', 'kind' => 'star'],
        ],
    ],
];
$ambiguity = new EntityAmbiguityResolver($ambiguousSnapshot);
$ambiguous = $ambiguity->analyze(['text' => 'Марс']);
snapshotCheck($ambiguous['status'] === 'ambiguous' && count($ambiguous['meanings']) === 2 && $ambiguous['selected'] === null, 'Duplicate title mentions must stay ambiguous.');
snapshotCheck(str_contains($ambiguous['question'], 'Марс (город)') && str_contains($ambiguous['question'], 'Марс (книга)'), 'Ambiguity question must list labelled meanings.');
$resolved = $ambiguity->analyze(['text' => 'Солнце']);
snapshotCheck($resolved['status'] === 'resolved' && $resolved['selected'] === 'm1' && $resolved['meanings'][0]['entity'] === 'e:sun', 'Single mention must resolve explicitly.');
$unknownMention = $ambiguity->analyze(['text' => 'кентавр']);
snapshotCheck($unknownMention['status'] === 'unknown' && $unknownMention['meanings'] === [], 'Unknown mention must report unknown status.');
$wordForm = $ambiguity->analyze(['text' => 'Марсе']);
snapshotCheck($wordForm['status'] === 'ambiguous', 'Word-form prefix matching must still detect ambiguity.');
$badAmbiguity = false;
try {
    $ambiguity->analyze(['text' => '']);
} catch (InvalidArgumentException) {
    $badAmbiguity = true;
}
snapshotCheck($badAmbiguity, 'Empty ambiguity text must be rejected.');

// ── Symbolic multi-turn dialogue ────────────────────────────────────────────
$dialogue = new SymbolicDialogueEngine($snapshot);
$dialogueInput = ['state' => [], 'text' => 'Земля', 'use_model' => false];
$dialogueInputBefore = $dialogueInput;
$turn1 = $dialogue->analyze($dialogueInput);
snapshotCheck($dialogueInput === $dialogueInputBefore, 'Dialogue must not mutate input.');
snapshotCheck($turn1['format'] === SymbolicDialogueEngine::FORMAT && $turn1['source'] === 'symbolic', 'Dialogue report must be versioned and symbolic.');
snapshotCheck($turn1['state']['focus'] === 'e:earth' && $turn1['evidence'] === ['f2', 'f3'], 'Dialogue must set focus and cite facts as evidence.');
snapshotCheck(str_contains($turn1['reply'], 'Земля — это понятие'), 'Dialogue must describe mentioned entity.');

$turn2 = $dialogue->analyze(['state' => $turn1['state'], 'text' => 'Что такое Земля?', 'use_model' => false]);
snapshotCheck($turn2['reply'] === 'Земля: третья планета.' && $turn2['source'] === 'symbolic', 'Dialogue must answer question about focused entity.');
snapshotCheck(count($turn2['state']['history']) === 4, 'Dialogue must append both user and assistant turns to history.');

$turn3 = $dialogue->analyze(['state' => $turn2['state'], 'text' => 'Сравни Землю с Марсом', 'use_model' => false]);
snapshotCheck(str_starts_with($turn3['reply'], 'Общее: kind: planet.'), 'Dialogue compare must use current focus and mentioned entity.');
snapshotCheck($turn3['state']['focus'] === 'e:earth' && in_array('e:mars', $turn3['state']['context'], true), 'Dialogue compare must preserve focus and remember both entities.');

$turn4 = $dialogue->analyze(['state' => $turn3['state'], 'text' => 'Кто открыл Марс?', 'use_model' => false]);
snapshotCheck($turn4['reply'] === 'Марс — Кеплер.' && $turn4['state']['focus'] === 'e:mars', 'Dialogue must answer question about newly mentioned entity.');

$unknownNoModel = $dialogue->analyze(['state' => [], 'text' => 'Что такое кентавр?', 'use_model' => false]);
snapshotCheck($unknownNoModel['source'] === 'unknown' && $unknownNoModel['reply'] === 'Не знаю такого понятия. Уточните, о чём идёт речь.', 'Unknown entity without model must stay honest.');
$unknownModel = $dialogue->analyze(['state' => [], 'text' => 'Что такое кентавр?', 'use_model' => true]);
snapshotCheck($unknownModel['source'] === 'unknown' && $unknownModel['reply'] === 'Не знаю ответа на этот вопрос: символические знания его не покрывают.' && !isset($unknownModel['model']), 'Unavailable model provider must not fabricate an answer.');

$pendingState = [
    'pending' => ['q1'],
    'questions' => [[
        'id' => 'q1',
        'text' => 'Вы имеете в виду «Земля (планета)» или «Почва (материал)»?',
        'status' => 'open',
        'options' => [
            ['id' => 'm1', 'label' => 'Земля (планета)', 'entity' => 'e:earth', 'kind' => 'planet'],
            ['id' => 'm2', 'label' => 'Почва (материал)', 'entity' => 'e:material', 'kind' => 'material'],
        ],
    ]],
];
$answered = $dialogue->analyze(['state' => $pendingState, 'text' => 'планета', 'use_model' => false]);
snapshotCheck($answered['state']['focus'] === 'e:earth' && $answered['questions'][0]['status'] === 'answered', 'Answer to pending question must close the question and set focus.');
snapshotCheck($answered['state']['pending'] === [], 'Answered question must leave pending list.');

$badState = false;
try {
    $dialogue->analyze(['state' => ['unexpected' => true], 'text' => 'Земля', 'use_model' => false]);
} catch (InvalidArgumentException) {
    $badState = true;
}
snapshotCheck($badState, 'Unknown dialogue state field must be rejected.');
$badText = false;
try {
    $dialogue->analyze(['text' => '', 'use_model' => false]);
} catch (InvalidArgumentException) {
    $badText = true;
}
snapshotCheck($badText, 'Empty dialogue text must be rejected.');

// ── Runtime registration and cycle ──────────────────────────────────────────
$registry = InternalProcedureCatalog::createRegistry();
$ids = array_column($registry->descriptors(), 'id');
foreach ([
    'temporal.snapshot_reason',
    'temporal.resolve_ambiguity',
    'temporal.symbolic_dialogue',
] as $procedureId) {
    snapshotCheck(in_array($procedureId, $ids, true), 'New procedure must be registered: ' . $procedureId);
}
$iThinkRoot = dirname(__DIR__, 2);
$pdo = new PDO('sqlite::memory:');
MemoryDatabase::configure($pdo, 5000);
$database = MemoryDatabase::fromPdo($pdo);
$database->installSchema($iThinkRoot . '/database/schema/001_memory_core.sql');
$runtime = new UnifiedMindRuntime([
    'system_id' => 'snapshot-reason-ambiguity-dialogue-system',
    'memoryRepository' => new MemoryRepository($pdo),
]);
$cycle = $runtime->runCycle([
    'goal' => ['question' => 'Run snapshot reasoning, ambiguity and dialogue procedures through one runtime'],
    'procedures' => [
        ['procedure_id' => 'temporal.snapshot_reason', 'input' => ['operation' => 'qa', 'snapshot' => $snapshot, 'question' => 'Что такое вода?']],
        ['procedure_id' => 'temporal.resolve_ambiguity', 'input' => ['snapshot' => $ambiguousSnapshot, 'text' => 'Марс']],
        ['procedure_id' => 'temporal.symbolic_dialogue', 'input' => ['snapshot' => $snapshot, 'state' => [], 'text' => 'Земля', 'use_model' => false]],
    ],
]);
snapshotCheck(count($cycle['procedures']) === 3, 'Runtime cycle must report all three procedures.');
foreach ($cycle['procedures'] as $report) {
    snapshotCheck($report['status'] === 'COMPLETED', 'New procedure must complete: ' . $report['procedure_id']);
}
snapshotCheck($cycle['automatic_fact_promotion'] === false && $cycle['external_action_authorized'] === false, 'Cycle must preserve non-promotion and no external action.');
snapshotCheck($cycle['memory_commit_totals']['proposals_total'] === 0, 'Pure new procedures must not fabricate memory proposals.');

echo "PASS: snapshot knowledge reasoning, ambiguity resolution and symbolic dialogue capability fixtures.\n";
