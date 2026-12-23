// Самообучение (RitaSelfLearn, Rita/docs/43-SELF-LEARNING.md, D-258r): Рита сама выводит конструкции предложений из
// текстов незнакомой темы (анатомия растений — этих понятий нет в её картине мира), проверяет их на отложенном тексте,
// разбирает тексты в знания и отвечает выученным. Методика — rita_order learn.*; правила — её.
// Запуск: node --test Rita/tests/rita-self-learn.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, rmSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

// Пять текстов: четыре учебных, пятый (по порядку имён) — проверочный (learn.method holdout = 5).
const TEXTS = {
  '01-stebel': 'Стебель держит листья и цветки. Камбий — тонкий слой живых клеток между корой и древесиной. Каждый год камбий откладывает новый слой древесины. Если камбий повреждён по кругу, дерево засыхает.',
  '02-sosudy': 'По стеблю движутся два потока. Ксилема — ткань, по которой вода поднимается от корней к листьям. Флоэма — ткань, по которой сахара идут от листьев вниз. Если перерезать флоэму, корни голодают.',
  '03-list': 'Лист питает растение. Устьице — щель в кожице листа, через которую растение дышит. Кутикула — восковой слой на поверхности листа. Если устьица закрыты, лист не теряет воду.',
  '04-koren': 'Корень держит растение в почве. Корневой волосок — вырост клетки кожицы корня. Чехлик — колпачок из клеток на кончике корня. Если почва сухая, корневые волоски гибнут.',
  '05-kora': 'Кора защищает ствол. Пробка — мёртвый слой коры из пустых клеток. Лубяное волокно — длинная прочная клетка коры. Если кору снять, дерево болеет.',
};

// Слова, которые определяют тексты («Устьице — …»): тема должна быть незнакомой, а картина мира растёт (Luna, ботаника,
// раунд 20) — в своей временной базе теста эти понятия убираются перед чтением.
const HEADS = [...new Set(Object.values(TEXTS).join(' ').match(/[А-ЯЁа-яё]+(?= — )/g).map((s) => s.toLowerCase()))];

function run(php, dir) {
  return execFileSync('php', ['-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory'), path.join(dir, 'texts'), JSON.stringify(HEADS)], { encoding: 'utf8', maxBuffer: 1 << 24 });
}

test('самообучение на незнакомой теме: конструкции выведены, проверены, знания применены в ответе', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-self-learn-'));
  try {
    mkdirSync(path.join(dir, 'texts', 'botany'), { recursive: true });
    for (const [name, text] of Object.entries(TEXTS)) writeFileSync(path.join(dir, 'texts', 'botany', `${name}.txt`), text);
    const out = JSON.parse(run(`
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      foreach (json_decode($argv[4], true) as $h) foreach (array_column($m->rows("SELECT id FROM rita_concept WHERE head = ? AND source LIKE 'world:%'", [$h]), 'id') as $id) {
        foreach (['DELETE FROM rita_concept WHERE id = ?', 'DELETE FROM rita_relation WHERE subj = ? OR obj = ?', 'DELETE FROM rita_essence WHERE concept = ?', 'DELETE FROM rita_sense WHERE concept = ?', 'DELETE FROM rita_domain_member WHERE concept = ?'] as $q) $m->exec($q, array_fill(0, substr_count($q, '?'), $id));
      }
      $w = new RitaWord($m); $W = new RitaWorld($m, new RitaTrace());
      $p = new RitaSentence($w, $m, new RitaTrace(), fn($l) => $w->senses($l) !== [] || $W->findByName($l, []) !== null || $W->hasHead($l));
      $before = (new RitaThink($m, null))->think('b', 'Что такое ксилема?', ['now' => '12:00'])['reply'];
      $r = (new RitaSelfLearn($m, $w, $p))->run(glob($argv[3] . '/*/*.txt'));
      $rules = $m->rows('SELECT id, status, kind, why FROM rita_learn_rule ORDER BY id');
      $know = $m->rows("SELECT subj, term, obj, source FROM rita_learn_knowledge WHERE kind = 'definition' ORDER BY id");
      $rita = new RitaThink($m, null);
      $grown = $m->rows("SELECT subj, rel, obj, status FROM rita_relation WHERE subj LIKE 'new:%' AND source LIKE 'self:lecture:%' ORDER BY subj");
      $after = $rita->think('a', 'Что такое ксилема?', ['now' => '12:00']);
      $check = $rita->think('c', 'Что такое пробка?', ['now' => '12:00']);
      echo json_encode(['before' => $before, 'files' => $r['files'], 'rules' => $rules, 'know' => $know, 'after' => $after['reply'], 'query' => $after['query'],
        'check' => $check['reply'], 'measure' => $r['after'], 'grown' => $grown, 'world' => $r['world']], JSON_UNESCAPED_UNICODE);
    `, dir));
    assert.match(out.before, /пока не знаю/, 'до чтения ксилемы Рита не знает');
    assert.deepEqual(out.files.check, ['botany/05-kora'], 'каждый пятый текст — проверочный');
    const dash = out.rules.find((r) => r.id === 'construct:—');
    assert.ok(dash, 'конструкция «X — Y» выведена из текстов');
    assert.equal(dash.kind, 'definition');
    assert.notEqual(dash.status, 'rejected', dash.why);
    // Правило «если …, то …»: главный глагол следствия обобщён до V (методика verb_slot_with_marker).
    assert.ok(out.rules.some((r) => r.id === 'construct:если|V' && r.kind === 'rule' && r.status !== 'rejected'), 'конструкция правила «если …, V …» выведена');
    const terms = out.know.map((k) => k.term);
    for (const t of ['Камбий', 'Ксилема', 'Флоэма', 'Устьице', 'Кутикула']) assert.ok(terms.includes(t), `определение: ${t}`);
    // Картина мира выросла: ксилема — понятие с родом «ткань», вычитанное самой (статус self — звучит как «возможно»).
    assert.ok(out.grown.some((g) => g.subj === 'new:ксилема' && g.rel === 'is_a' && g.status === 'self'), JSON.stringify(out.grown));
    assert.match(out.after, /ксилема — это ткань\. Ксилема — ткань, по которой вода поднимается от корней к листьям/i);
    // Проверочный текст разобран выведенной конструкцией, хотя при выводе Рита его не учитывала.
    assert.match(out.check, /Пробка — мёртвый слой коры из пустых клеток/);
    // Встраивается только понятие с известным родом, значение рода — по теме всего чтения: ксилема и флоэма — ткань
    // организма, а не ткань-материал. Род, которого в картине мира нет («щель», «колпачок»), — понятие ждёт.
    assert.ok(out.grown.some((g) => g.subj === 'new:ксилема' && g.obj === 'obj:tissue'), 'ткань организма, а не материал');
    assert.ok(!out.grown.some((g) => g.obj === 'obj:fabric'));
    assert.ok(out.world.added >= 3 && out.world.pending > 0, JSON.stringify(out.world));
    assert.ok(out.measure.constructs_check > 0);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('пунктуация, выведенная из текстов, применяется в речи по тем же условиям, при которых выучена', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-self-learn-p-'));
  try {
    const out = JSON.parse(run(`
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]); $w = new RitaWord($m);
      $m->exec("REPLACE INTO rita_learn_rule (id, learner, body, kind, status, support) VALUES ('punct:,>что', 'punct', '{\\"sign\\":\\",\\",\\"before\\":\\"что\\"}', 'comma_before', 'confirmed', 100)");
      $out = [];
      foreach (['Я не знаю что это', 'Это так что ничего', 'Скажи мне что-то', 'Что такое знать?'] as $t) $out[] = RitaSelfLearn::punctuate($m, $w, $t)[0];
      echo json_encode($out, JSON_UNESCAPED_UNICODE);
    `, dir));
    assert.deepEqual(out, ['Я не знаю, что это', 'Это так что ничего', 'Скажи мне что-то', 'Что такое знать?']);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

// Ученик слов (D-268r): частые парадигмы ищутся числом, а не строкой (раньше `HAVING COUNT(*) >= ?` в SQLite сравнивал
// число с текстом, парадигм не находилось и гипотез всегда было 0); догадка без разрешения методики (lex_apply) —
// вопрос учителю, в ядро морфологии не встраивается.
test('ученик слов: семья форм даёт гипотезу леммы, без lex_apply — вопрос, ядро не меняется', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-lexicon-'));
  try {
    const out = JSON.parse(run(`
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $w = new RitaWord($m);
      $l = new RitaSelfLearn($m, $w, new RitaSentence($w, $m, new RitaTrace(), fn($x) => false));
      $f = fn($s) => ['i' => 0, 'word' => $s, 'lemma' => null, 'pos' => 'X', 'head' => null, 'link' => null];
      // Слово, которого нет ни в словаре, ни в правилах разбора («найденный» теперь узнаётся правилом причастий, D-291r).
      $c = ['learn' => [['tree' => ['words' => [$f('пусть'), $f('бурклое'), $f('бурклую'), $f('бурклой')]]]], 'check' => [['tree' => ['words' => [$f('бурклый')]]]]];
      $r = $l->learnLexicon($c, true);
      echo json_encode(['r' => array_diff_key($r, ['rules' => 1]), 'lemmas' => array_column($r['rules'], 'id'), 'core' => $w->lemma('бурклый')], JSON_UNESCAPED_UNICODE);
    `, dir));
    assert.ok(out.lemmas.includes('lexicon:бурклый'), JSON.stringify(out));
    assert.equal(out.r.status.question, out.r.hypotheses, 'без lex_apply все догадки — вопросы учителю');
    assert.equal(out.r.learned, 0);
    assert.equal(out.core, null, 'ядро морфологии не изменилось');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
