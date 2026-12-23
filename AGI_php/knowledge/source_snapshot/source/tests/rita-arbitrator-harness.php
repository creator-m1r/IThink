<?php
declare(strict_types=1);

/**
 * Стенд арбитра прочтений (f2-1-1): контракт чтения, откат пробы и законы арбитра на подставных кандидатах.
 * Печатает JSON с итогами проверок; утверждает их тест Rita/tests/rita-arbitrator.test.mjs.
 */

// Изоляция проверки: своё выученное и выключенная автовыгрузка (память стенда — временная).
putenv('RITA_AUTOSYNC=off');
putenv('RITA_MEMORY_DIR=' . sys_get_temp_dir() . '/rita-arb-memory-' . getmypid());

require_once dirname(__DIR__) . '/brain/infra/RitaMemory.php';
require_once dirname(__DIR__) . '/brain/language/understanding/RitaBoard.php';
require_once dirname(__DIR__) . '/brain/language/understanding/RitaReadingCandidate.php';
require_once dirname(__DIR__) . '/brain/core/think/mind/RitaArbitrator.php';

/** Подставное чтение: замыканиями задаются фаза пробы и фаза исполнения. */
final class RArbGuest implements RitaReadingCandidate
{
    /** @param \Closure(RitaBoard):(array<string,mixed>|null) $propose @param \Closure(RitaBoard,mixed):array<string,mixed> $execute */
    public function __construct(private \Closure $propose, private \Closure $execute) {}
    public function propose(RitaBoard $b): ?array { $r = ($this->propose)($b); return is_array($r) ? $r : null; }
    public function execute(RitaBoard $b, mixed $p): array { return ($this->execute)($b, $p); }
}

$mem = RitaMemory::open(':memory:');
$mem->deploy();
$board = new RitaBoard($mem, 'arb', 1);
$out = [];
$count = static fn(RitaMemory $m): int => (int)$m->value("SELECT COUNT(*) FROM rita_wm WHERE session = 'arb'");

// 1. Проба откатывается, исполнение победителя пишет по-настоящему.
$writer = new RArbGuest(
    function (RitaBoard $b) use ($mem): array {
        $mem->exec("INSERT INTO rita_wm (session,id,kind,turn,body,ring,expires) VALUES ('arb','probe','turn',1,'x',NULL,'')");
        return ['gate' => 'learn_isa', 'act' => 'tell', 'explained_tokens' => [], 'unexplained_serious' => [],
            'specificity' => 1.0, 'spec' => 'world', 'payload' => ['ok' => true]];
    },
    function (RitaBoard $b, mixed $p) use ($mem): array {
        $mem->exec("INSERT INTO rita_wm (session,id,kind,turn,body,ring,expires) VALUES ('arb','commit','turn',1,'y',NULL,'')");
        return ['reply' => 'wrote'];
    }
);
$arb = new RitaArbitrator($mem);
$arb->add($writer);
$d = $arb->decide($board, [], false);
$out['probe_rollback'] = $d !== null && $count($mem) === 0;
$r = $arb->commit($board, $d);
$out['commit_writes'] = $count($mem) === 1 && ($r['reply'] ?? '') === 'wrote';
$mem->exec("DELETE FROM rita_wm WHERE session = 'arb'");

// 2. Закон 1: шлюз записи на вопросе уступает обычному чтению; на утверждении — побеждает точнее.
$learn = new RArbGuest(
    fn(RitaBoard $b): array => ['gate' => 'learn_isa', 'act' => 'tell', 'explained_tokens' => [], 'unexplained_serious' => [],
        'specificity' => 1.0, 'spec' => 'world', 'payload' => []],
    fn(RitaBoard $b, mixed $p): array => ['reply' => 'learn']
);
$plain = new RArbGuest(
    fn(RitaBoard $b): array => ['gate' => 'text_read', 'act' => 'tell', 'explained_tokens' => [], 'unexplained_serious' => [],
        'specificity' => 0.5, 'spec' => 'world', 'payload' => []],
    fn(RitaBoard $b, mixed $p): array => ['reply' => 'plain']
);
$arb2 = new RitaArbitrator($mem); $arb2->add($learn); $arb2->add($plain);
$out['learn_on_ask'] = ($arb2->commit($board, $arb2->decide($board, [], true))['reply'] ?? '') === 'plain';
$out['learn_on_tell'] = ($arb2->commit($board, $arb2->decide($board, [], false))['reply'] ?? '') === 'learn';

// 3. Закон 2: чтение, сославшееся на слова текущей реплики, не выбирается даже при точной рамке.
$self = new RArbGuest(
    fn(RitaBoard $b): array => ['gate' => 'dialog_recall', 'act' => 'tell', 'explained_tokens' => [], 'unexplained_serious' => [],
        'specificity' => 1.0, 'spec' => 'world', 'self_citation' => true, 'payload' => []],
    fn(RitaBoard $b, mixed $p): array => ['reply' => 'self']
);
$good = new RArbGuest(
    fn(RitaBoard $b): array => ['gate' => 'text_read', 'act' => 'tell', 'explained_tokens' => [], 'unexplained_serious' => [],
        'specificity' => 0.1, 'spec' => 'world', 'payload' => []],
    fn(RitaBoard $b, mixed $p): array => ['reply' => 'good']
);
$arb3 = new RitaArbitrator($mem); $arb3->add($self); $arb3->add($good);
$out['self_citation'] = ($arb3->commit($board, $arb3->decide($board, [], false))['reply'] ?? '') === 'good';

// 4. Закон 4: два смысла одного понятия при близком счёте — честная неоднозначность с двумя вариантами.
$a1 = new RArbGuest(
    fn(RitaBoard $b): array => ['gate' => 'sense_a', 'act' => 'tell', 'explained_tokens' => [], 'unexplained_serious' => [],
        'specificity' => 1.0, 'spec' => 'world', 'subject' => 'obj:crane', 'sense' => 'obj:crane', 'payload' => []],
    fn(RitaBoard $b, mixed $p): array => ['reply' => 'crane']
);
$a2 = new RArbGuest(
    fn(RitaBoard $b): array => ['gate' => 'sense_b', 'act' => 'tell', 'explained_tokens' => [], 'unexplained_serious' => [],
        'specificity' => 1.0, 'spec' => 'world', 'subject' => 'obj:crane', 'sense' => 'obj:faucet', 'payload' => []],
    fn(RitaBoard $b, mixed $p): array => ['reply' => 'faucet']
);
$arb4 = new RitaArbitrator($mem); $arb4->add($a1); $arb4->add($a2);
$d4 = $arb4->decide($board, [], false);
$out['ambiguous'] = !empty($d4['ambiguous']) && count($d4['options'] ?? []) === 2;
// Разные понятия при близком счёте — не неоднозначность: побеждает точнее.
$b1 = new RArbGuest(
    fn(RitaBoard $b): array => ['gate' => 'g1', 'act' => 'tell', 'explained_tokens' => [], 'unexplained_serious' => [],
        'specificity' => 1.0, 'spec' => 'world', 'subject' => 'obj:crane', 'sense' => 's1', 'payload' => []],
    fn(RitaBoard $b, mixed $p): array => ['reply' => 'g1']
);
$b2 = new RArbGuest(
    fn(RitaBoard $b): array => ['gate' => 'g2', 'act' => 'tell', 'explained_tokens' => [], 'unexplained_serious' => [],
        'specificity' => 0.2, 'spec' => 'world', 'subject' => 'obj:bridge', 'sense' => 's2', 'payload' => []],
    fn(RitaBoard $b, mixed $p): array => ['reply' => 'g2']
);
$arb5 = new RitaArbitrator($mem); $arb5->add($b1); $arb5->add($b2);
$out['distinct_ok'] = empty($arb5->decide($board, [], false)['ambiguous']);

// 5. Покрытие содержательных слов: доля, список необъяснённых, различаются ли числа и связи.
$content = [
    ['i' => 0, 'lemma' => 'stol', 'serious' => true, 'concept' => 'obj:table'],
    ['i' => 1, 'lemma' => 'krasnyj', 'serious' => false, 'concept' => null],
    ['i' => 2, 'lemma' => '2', 'serious' => true, 'concept' => null],
];
$out['ratio_half'] = abs(RitaReadingCoverage::ratio($content, [0]) - 0.5) < 1e-9;
$out['unexplained'] = RitaReadingCoverage::unexplained($content, [0]) === ['2'];
$out['ratio_all'] = RitaReadingCoverage::ratio($content, [0, 2]) === 1.0;
$out['ratio_none'] = RitaReadingCoverage::ratio([['i' => 0, 'lemma' => 'a', 'serious' => false, 'concept' => null]], []) === 1.0;

// 6. Соревнование без кандидатов ничего не решает.
$out['empty'] = (new RitaArbitrator($mem))->decide($board, [], false) === null;

// 6½. Лист разбора тоже откатывается пробой: вывод блока проигравшего шлюза не остаётся в листе реплики.
$boardBefore = $board->stats()['entries'];
$scribbler = new RArbGuest(
    function (RitaBoard $b): array {
        $b->conclude('probe', ['wrote' => true]);
        return ['gate' => 'text_read', 'act' => 'tell', 'explained_tokens' => [], 'unexplained_serious' => [],
            'specificity' => 1.0, 'spec' => 'world', 'payload' => []];
    },
    fn(RitaBoard $b, mixed $p): array => ['reply' => 'x']
);
$arbB = new RitaArbitrator($mem); $arbB->add($scribbler);
$arbB->decide($board, [], false);
$out['board_rollback'] = $board->stats()['entries'] === $boardBefore && !$board->has('block:probe', '0');

// 6¾. Закон 1 на настоящем шлюзе записи: единственное чтение урока на вопросе не становится ответом (winner = -1),
//    его действие не исполняется, а имя названо в learn_blocked.
$arbT = new RitaArbitrator($mem); $arbT->add($learn);
$dT = $arbT->decide($board, [], true);
$out['learn_gate_alone_blocked'] = (int)($dT['winner'] ?? 0) === -1 && in_array('learn_isa', $dT['learn_blocked'] ?? [], true);
$out['learn_gate_alone_no_commit'] = ($arbT->commit($board, $dT)['blocked'] ?? false) === true && $count($mem) === 0;

// 7. Счёт покрытия токенов решает соревнование: при равной точности рамки побеждает чтение, объяснившее больше
//    содержательных слов; необъяснённое содержание названо, покрытие посчитано.
$two = [
    ['i' => 0, 'lemma' => 'stol', 'serious' => true, 'concept' => 'obj:table'],
    ['i' => 1, 'lemma' => 'derevo', 'serious' => true, 'concept' => 'obj:wood'],
];
$part = new RArbGuest(
    fn(RitaBoard $b): array => ['gate' => 'part', 'act' => 'tell', 'explained_tokens' => [0], 'unexplained_serious' => ['derevo'],
        'specificity' => 0.5, 'spec' => 'world', 'payload' => []],
    fn(RitaBoard $b, mixed $p): array => ['reply' => 'part']
);
$full = new RArbGuest(
    fn(RitaBoard $b): array => ['gate' => 'full', 'act' => 'tell', 'explained_tokens' => [0, 1], 'unexplained_serious' => [],
        'specificity' => 0.5, 'spec' => 'world', 'payload' => []],
    fn(RitaBoard $b, mixed $p): array => ['reply' => 'full']
);
$arb6 = new RitaArbitrator($mem); $arb6->add($part); $arb6->add($full);
$d6 = $arb6->decide($board, $two, false);
$out['coverage_wins'] = ($arb6->commit($board, $d6)['reply'] ?? '') === 'full';
$out['coverage_reported'] = abs((float)($d6['coverage'][1] ?? -1) - 1.0) < 1e-9 && abs((float)($d6['coverage'][0] ?? -1) - 0.5) < 1e-9;
$out['unexplained_reported'] = ($d6['unexplained'][0] ?? null) === ['derevo'];

// 8. Шлюзу можно думать словами, а не номерами разбора: covered_lemmas объясняет все вхождения леммы.
$byLemma = new RArbGuest(
    fn(RitaBoard $b): array => ['gate' => 'by_lemma', 'act' => 'tell', 'explained_tokens' => [], 'covered_lemmas' => ['stol', 'derevo'],
        'unexplained_serious' => [], 'specificity' => 0.5, 'spec' => 'world', 'payload' => []],
    fn(RitaBoard $b, mixed $p): array => ['reply' => 'by_lemma']
);
$arb7 = new RitaArbitrator($mem); $arb7->add($byLemma);
$d7 = $arb7->decide($board, $two, false);
$out['lemma_coverage'] = abs((float)($d7['coverage'][0] ?? -1) - 1.0) < 1e-9;

echo json_encode($out, JSON_UNESCAPED_UNICODE), "\n";
