// Сверка утверждений, омонимы, шкалы состояний и межпредложные связи (Ф2-L3).
// f2-3-1: RitaHomonymSense — контрастные клаузы, выбор смысла по локальному окну и развилка уточнения С4-7.
// Запуск: node --test Rita/tests/rita-verify-deduce.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

const CONTRAST = 'Из крана на кухне капает вода, а подъёмный кран поднимает плиту. О каком кране речь?';
const IDENTITY = 'Из крана на кухне капает вода, а подъёмный кран поднимает плиту. Это один и тот же кран?';
const ORDINAL = 'Из крана на кухне капает вода, а подъёмный кран поднимает плиту. Что такое кран во втором случае?';
const FORK = 'Лук лежит на столе, а лук висит на стене. Какой лук имеется в виду?';
const SAME = 'Из крана на кухне течёт вода, а из крана в ванной капает вода. Это разные краны?';
const NONE = 'Кошка спит, а собака лает.';

test('омонимы: контрастные клаузы, ответ о различии и развилка уточнения', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 400000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-verify-deduce-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    const php = `
      putenv('RITA_AUTOSYNC=off');
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open(':memory:'); $m->deploy();
      $w = new RitaWorld($m, new RitaTrace()); $wd = new RitaWord($m);
      $h = new RitaHomonymSense($m, $w, $wd, new RitaTrace());
      $q = fn(string $t) => $h->detect($t);
      $think = new RitaThink($m, null);
      $real = $think->think('homonym-test', $argv[1], ['now' => '12:00']);
      echo json_encode([
        'contrast' => $q($argv[1]),
        'identity' => $q($argv[2]),
        'ordinal' => $q($argv[3]),
        'fork' => $q($argv[4]),
        'same' => $q($argv[5]),
        'none' => $q($argv[6]),
        'real' => ['reply' => $real['reply'] ?? '', 'query' => $real['query'] ?? '', 'claims' => $real['claims'] ?? []],
      ], JSON_UNESCAPED_UNICODE);`;
    const o = JSON.parse(execFileSync('php', ['-r', php, CONTRAST, IDENTITY, ORDINAL, FORK, SAME, NONE], {
      encoding: 'utf8', maxBuffer: 1 << 26,
      env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: path.join(dir, 'memory') },
    }));

    // Контраст: «кран» назван дважды, смыслы разные — по локальному окну клаузы.
    assert.equal(o.contrast.format, 'rita-homonym/1');
    assert.equal(o.contrast.head, 'кран');
    assert.equal(o.contrast.kind, 'diff');
    assert.equal(o.contrast.status, 'known');
    assert.equal(o.contrast.clauses[0].concept, 'obj:water_tap', 'в первой клаузе кран водопроводный: вода и кухня');
    assert.equal(o.contrast.clauses[1].concept, 'obj:crane_lifting', 'во второй клаузе кран подъёмный: уточнение «подъёмный»');
    assert.ok(o.contrast.clauses[0].gap > 0.35, 'смысл первой клаузы выбран с запасом над порогом');
    assert.match(o.contrast.answer, /водопроводн.*подъёмн/u, 'ответ называет оба смысла');

    // Вопрос о тождестве при разных смыслах — статус known и явное «нет».
    assert.equal(o.identity.mode, 'identity');
    assert.equal(o.identity.kind, 'diff');
    assert.match(o.identity.answer, /^Нет, это разные понятия/u);
    assert.deepEqual(o.identity.proof, ['rita_concept:obj:water_tap', 'rita_concept:obj:crane_lifting']);

    // «Во втором случае» — определение выбранного смысла (порядок из данных).
    assert.equal(o.ordinal.mode, 'ordinal');
    assert.equal(o.ordinal.kind, 'pick');
    assert.equal(o.ordinal.ordinal, 1);
    assert.equal(o.ordinal.sense, 'obj:crane_lifting');
    assert.match(o.ordinal.answer, /^Во втором случае подъёмный кран/u);

    // Близкие очки двух смыслов — не угадывать, а назвать оба и спросить.
    assert.equal(o.fork.kind, 'ambiguous');
    assert.equal(o.fork.status, 'asked');
    assert.match(o.fork.question, /лук.*боевой лук/u);
    assert.match(o.fork.answer, /\?$/u);

    // Обе клаузы об одном смысле — это одно понятие, а не омоним.
    assert.equal(o.same.kind, 'same');
    assert.equal(o.same.status, 'known');
    assert.match(o.same.answer, /одно и то же понятие: водопроводный кран/u);

    // Обычная реплика без многозначного слова в двух клаузах — не наше дело.
    assert.equal(o.none, null);

    // Настоящий вход мышления: шлюз омонимов отвечает и объявляет утверждение со статусом known.
    assert.equal(o.real.query, 'homonym');
    assert.match(o.real.reply, /водопроводн.*подъёмн/u);
    assert.equal(o.real.claims[0]?.kind, 'homonym_diff');
    assert.equal(o.real.claims[0]?.status, 'known');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('связи сути: причина, условие и время между предложениями', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 400000 }, () => {
  const php = `
    putenv('RITA_AUTOSYNC=off');
    require 'Rita/brain/core/think/RitaThink.php';
    require_once 'Rita/brain/language/understanding/RitaGistLinks.php';
    $m = RitaMemory::open(':memory:'); $m->deploy(null, 'Rita/kb');
    $l = new RitaGistLinks($m);
    echo json_encode([
      'condition' => $l->run(['facts' => [
        ['n' => 0, 'k' => 0, 'goal_of' => null], ['n' => 1, 'k' => 1, 'goal_of' => null]
      ], 'sentences' => ['Если идёт дождь.', 'Земля становится мокрой.']]),
      'cause' => $l->run(['facts' => [
        ['n' => 0, 'k' => 0, 'goal_of' => null], ['n' => 1, 'k' => 1, 'goal_of' => null]
      ], 'sentences' => ['Земля мокрая.', 'Потому что идёт дождь.']]),
      'time' => $l->run(['facts' => [
        ['n' => 0, 'k' => 0, 'goal_of' => null], ['n' => 1, 'k' => 1, 'goal_of' => null]
      ], 'sentences' => ['Когда солнце встаёт.', 'Птицы начинают петь.']])
    ], JSON_UNESCAPED_UNICODE);`;
  const o = JSON.parse(execFileSync('php', ['-r', php], { encoding: 'utf8', maxBuffer: 1 << 20,
    env: { ...process.env, RITA_AUTOSYNC: 'off' } }));
  assert.equal(o.condition.format, 'rita-gist-links/1');
  assert.deepEqual(o.condition.links[0], { from: 0, to: 1, rel: 'condition', cue: 'if', from_sentence: 0, to_sentence: 1, proof: 'word:if' });
  assert.equal(o.cause.links[0].from, 1);
  assert.equal(o.cause.links[0].to, 0);
  assert.equal(o.cause.links[0].rel, 'cause');
  assert.equal(o.time.links[0].rel, 'time');
});

// D-502m: вывод по условиям не должен зависеть от вида глагола — «Все птицы летают. Воробей — птица. Летит ли
// воробей?» сводит посылку и вопрос к одному действию (RitaWorld::verbActionKey, verb.aspect_pair «еть — ать»).
test('вывод по условиям: вид глагола в вопросе не разрывает посылку', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 400000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-aspect-deduce-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    const php = `
      putenv('RITA_AUTOSYNC=off');
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open(':memory:'); $m->deploy();
      $d = new RitaDeduce($m, new RitaWord($m), fn() => new RitaWorld($m, new RitaTrace()));
      $out = [];
      foreach (json_decode($argv[1], true) as $text) {
        $r = $d->solve($text);
        $out[$text] = $r === null ? null : ['kind' => $r['kind'], 'conclusion' => $r['conclusion'] ?? '', 'premises' => $r['premises'] ?? '', 'differs' => $r['differs'] ?? null];
      }
      echo json_encode($out, JSON_UNESCAPED_UNICODE);`;
    const texts = [
      'Все птицы летают. Воробей — птица. Летит ли воробей?',
      'Все птицы летают. Пингвин — птица. Летит ли пингвин?',
      'Все люди смертны. Сократ — человек. Смертен ли Сократ?',
      'Все коты мяукают. Мурка — кот. Мяукает ли Мурка?',
    ];
    const o = JSON.parse(execFileSync('php', ['-r', php, JSON.stringify(texts)], {
      encoding: 'utf8', maxBuffer: 1 << 26,
      env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: path.join(dir, 'memory') },
    }));

    // «летают» в посылке и «летит» в вопросе — одно действие: вывод есть, посылки названы.
    assert.equal(o[texts[0]].kind, 'yes');
    assert.match(o[texts[0]].conclusion, /воробей/u);
    assert.match(o[texts[0]].premises, /все птицы летают/u);

    // Исключение рода не теряется: вывод верен по условиям, но расходится с картиной мира — об этом сказано.
    assert.equal(o[texts[1]].kind, 'yes');
    assert.match(String(o[texts[1]].differs), /пингвин/u);

    // Прежние выводы не сломаны: прилагательное и глагол в одной форме.
    assert.equal(o[texts[2]].kind, 'yes');
    assert.equal(o[texts[3]].kind, 'yes');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

// f2-3-3: RitaDeduceFrames — шкалы агрегатных состояний (твёрдое < жидкое < газообразное) и числовые признаки родов.
test('рамки: шкала состояний и числовой признак рода', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 400000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-frames-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    const REAL = 'Вода жидкая. Твёрдая ли вода?';
    const NO = 'Вода жидкая. Твёрдая ли вода?';
    const YES = 'Вода жидкая. Жидкая ли вода?';
    const WHICH = 'Вода жидкая. В каком состоянии вода?';
    const UNKNOWN = 'Твёрдая ли вода?';
    const COUNT = 'У квадрата четыре стороны. У треугольника три стороны. Сколько сторон у квадрата?';
    const WORLD = 'Сколько сторон у треугольника?';
    const MORE = 'У квадрата больше сторон, чем у треугольника?';
    const php = `
      putenv('RITA_AUTOSYNC=off');
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open(':memory:'); $m->deploy();
      $w = new RitaWorld($m, new RitaTrace()); $wd = new RitaWord($m);
      $f = new RitaDeduceFrames($m, $w, $wd, new RitaTrace());
      $q = fn(string $t) => $f->solve($t);
      $think = new RitaThink($m, null);
      $real = $think->think('frames-test', $argv[1], ['now' => '12:00']);
      echo json_encode([
        'no' => $q($argv[2]),
        'yes' => $q($argv[3]),
        'which' => $q($argv[4]),
        'unknown' => $q($argv[5]),
        'count' => $q($argv[6]),
        'world' => $q($argv[7]),
        'more' => $q($argv[8]),
        'real' => ['reply' => $real['reply'] ?? '', 'query' => $real['query'] ?? '', 'claims' => $real['claims'] ?? []],
      ], JSON_UNESCAPED_UNICODE);`;
    const o = JSON.parse(execFileSync('php', ['-r', php, REAL, NO, YES, WHICH, UNKNOWN, COUNT, WORLD, MORE], {
      encoding: 'utf8', maxBuffer: 1 << 26,
      env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: path.join(dir, 'memory') },
    }));

    // Состояние: сказанное «вода жидкая» исключает твёрдое — ответ по месту на шкале.
    assert.equal(o.no.format, 'rita-frames/1');
    assert.equal(o.no.kind, 'state_no');
    assert.equal(o.no.answer, 'Нет, вода жидкая.');
    assert.deepEqual(o.no.proof, ['rita_state:вода']);

    // То же состояние — согласие.
    assert.equal(o.yes.kind, 'state_yes');
    assert.equal(o.yes.answer, 'Да, вода жидкая.');

    // «В каком состоянии вода?» — назвать сказанное состояние.
    assert.equal(o.which.kind, 'state_which');
    assert.equal(o.which.answer, 'Вода жидкая.');

    // Состояние не названо — честное «не следует», а не догадка.
    assert.equal(o.unknown.kind, 'state_unknown');
    assert.equal(o.unknown.answer, 'Из сказанного это не следует.');

    // Число сторон: из посылок реплики (4), а не арифметическим счётом.
    assert.equal(o.count.kind, 'feature_count');
    assert.equal(o.count.values.num, 4);
    assert.equal(o.count.values.subject, 'квадрат');
    assert.equal(o.count.answer, 'Число сторон у квадрата — четыре.');

    // Число сторон рода без посылки — из картины мира (rita_measure:obj:triangle|sides = 3).
    assert.equal(o.world.kind, 'feature_count');
    assert.equal(o.world.values.num, 3);
    assert.deepEqual(o.world.proof, ['rita_measure:obj:triangle|sides']);

    // Сравнение числовых признаков двух родов.
    assert.equal(o.more.kind, 'feature_more');
    assert.equal(o.more.values.va, 4);
    assert.equal(o.more.values.vb, 3);

    // Настоящий вход мышления: шлюз рамок отвечает и объявляет утверждение со статусом known.
    assert.equal(o.real.query, 'frames');
    assert.equal(o.real.reply, 'Нет, вода жидкая.');
    assert.equal(o.real.claims[0]?.kind, 'frames_state_no');
    assert.equal(o.real.claims[0]?.status, 'known');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
