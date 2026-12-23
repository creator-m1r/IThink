// Полный свод правил свободного общения (Rita/docs/86-TALK-RULES.md, Rita/kb/99-brain-talk-total.sql):
// полнота данных (каждый вид — не меньше трёх шифров, каждая роль — не меньше трёх слов), распознавание новых видов
// и непустой черновик по ним. Запуск: node --test Rita/tests/rita-talk-rules.test.mjs
import test from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

const code = `
require 'Rita/brain/infra/RitaMemory.php';
require 'Rita/brain/api/RitaSocial.php';
$m = RitaMemory::open(':memory:');
$m->deploy(null, getenv('RITA_MEMORY_DIR'));
$acts = [];
foreach ($m->rows("SELECT DISTINCT dir FROM rita_order WHERE tbl = 'social.act' AND version = 1") as $r) $acts[] = (string)$r['dir'];
$byAct = []; $roles = [];
foreach ($m->rows('SELECT act, shape FROM rita_social_shape') as $r) {
  $byAct[(string)$r['act']][] = (string)$r['shape'];
  foreach (explode(' ', (string)$r['shape']) as $ro) $roles[$ro] = true;
}
$parts = [];
foreach ($m->rows('SELECT role, COUNT(*) AS c FROM rita_social_part GROUP BY role') as $r) $parts[(string)$r['role']] = (int)$r['c'];
$noShapes = []; $fewShapes = [];
foreach ($acts as $a) {
  if (!isset($byAct[$a])) { $noShapes[] = $a; continue; }
  if (count($byAct[$a]) < 3) $fewShapes[$a] = count($byAct[$a]);
}
$noWords = []; $fewWords = [];
foreach (array_keys($roles) as $ro) {
  $n = $parts[$ro] ?? 0;
  if ($n === 0) $noWords[] = $ro;
  elseif ($n < 3 && $ro !== 'owner') $fewWords[$ro] = $n;
}
$samples = [
  'Да, это так.' => 'agreement',
  'Здесь не соглашусь.' => 'disagreement',
  'Отчасти, есть нюанс.' => 'partial_agree',
  'Прости, пожалуйста.' => 'apology',
  'Ничего страшного, бывает.' => 'apology_reply',
  'Не за что.' => 'gratitude_reply',
  'Холодно сегодня, ветер.' => 'weather',
  'Есть ли у тебя хобби?' => 'hobby_ask',
  'Расскажи о семье.' => 'family_ask',
  'Ты меня понимаешь?' => 'meta_talk',
  'Повтори, пожалуйста.' => 'repeat_request',
  'Помедленнее, дай подумать.' => 'slow_down',
  'Чем могу помочь?' => 'offer_help',
  'Обещаю, не подведу.' => 'promise',
  'Разреши спросить.' => 'permission',
  'Может, попробуем иначе?' => 'suggestion',
  'Осторожно, тут опасно.' => 'warning',
  'Поздравляю с победой!' => 'congratulation',
  'Соболезную.' => 'condolence',
  'Привет!' => 'hello',
  'Пока!' => 'leave',
  'Давай встретимся.' => 'meet',
];
$paraphrase = json_decode((string)file_get_contents('Rita/exam/talk-paraphrase.json'), true);
$social = new RitaSocial($m, []);
$act = new ReflectionMethod(RitaSocial::class, 'act');
$act->setAccessible(true);
$got = []; $draft = []; $para = [];
foreach ($samples as $text => $want) {
  $got[$text] = $act->invoke($social, mb_strtolower(trim($text)))[0];
  if (!in_array($want, ['meet', 'money'], true)) {
    $r = $social->draft('t', $text);
    $draft[$text] = ['act' => (string)$r['act'], 'draft' => trim((string)$r['draft']), 'shape' => $r['shape']];
  }
}
foreach ($paraphrase as $p) $para[$p['text']] = $act->invoke($social, mb_strtolower(trim($p['text'])))[0];
echo json_encode([
  'acts' => count($acts), 'shapes' => array_sum(array_map('count', $byAct)), 'roles' => count($roles),
  'parts' => array_sum($parts), 'no_shapes' => $noShapes, 'few_shapes' => $fewShapes,
  'no_words' => $noWords, 'few_words' => $fewWords, 'got' => $got, 'draft' => $draft, 'paraphrase_want' => array_column($paraphrase, 'act', 'text'), 'paraphrase' => $para,
], JSON_UNESCAPED_UNICODE);
`;

test('полный свод: виды, шифры, роли, слова и черновики', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const r = spawnSync('php', ['-d', 'memory_limit=1G', '-r', code], {
    encoding: 'utf8', cwd: process.cwd(), env: { ...process.env, RITA_AUTOSYNC: 'off' },
  });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  const out = JSON.parse(r.stdout.slice(r.stdout.indexOf('{')));

  assert.ok(out.acts >= 95, `видов ${out.acts}`);
  assert.deepEqual([...out.no_shapes].sort(), ['meet', 'money'], 'без шифров только решения владельца');
  assert.equal(Object.keys(out.few_shapes).length, 0, 'у каждого вида не меньше трёх шифров: ' + JSON.stringify(out.few_shapes));
  assert.deepEqual(out.no_words, [], 'у каждой роли есть слова');
  assert.equal(Object.keys(out.few_words).length, 0, 'у каждой роли не меньше трёх слов (кроме owner): ' + JSON.stringify(out.few_words));
  assert.ok(out.shapes >= 300, `шифров ${out.shapes}`);
  assert.ok(out.parts >= 650, `слов ${out.parts}`);

  for (const [text, want] of Object.entries({
    'Да, это так.': 'agreement', 'Здесь не соглашусь.': 'disagreement', 'Отчасти, есть нюанс.': 'partial_agree',
    'Прости, пожалуйста.': 'apology', 'Ничего страшного, бывает.': 'apology_reply', 'Не за что.': 'gratitude_reply',
    'Холодно сегодня, ветер.': 'weather', 'Есть ли у тебя хобби?': 'hobby_ask', 'Расскажи о семье.': 'family_ask',
    'Ты меня понимаешь?': 'meta_talk', 'Повтори, пожалуйста.': 'repeat_request', 'Помедленнее, дай подумать.': 'slow_down',
    'Чем могу помочь?': 'offer_help', 'Обещаю, не подведу.': 'promise', 'Разреши спросить.': 'permission',
    'Может, попробуем иначе?': 'suggestion', 'Осторожно, тут опасно.': 'warning', 'Поздравляю с победой!': 'congratulation',
    'Соболезную.': 'condolence', 'Привет!': 'hello', 'Пока!': 'leave', 'Давай встретимся.': 'meet',
  })) assert.equal(out.got[text], want, `вид реплики «${text}»`);

  for (const [text, got] of Object.entries(out.draft)) {
    assert.equal(got.act, out.got[text], `черновик и вид «${text}»`);
    assert.ok(got.draft.length > 0, `черновик не пуст: «${text}»`);
    assert.ok(got.shape && got.shape.split(' ').length >= 1, `шифр назван: «${text}»`);
  }
  assert.doesNotMatch(out.draft['Ничего страшного, бывает.'].draft, /{topic}|{owner/, 'без подстановок в ответе');

  const missed = Object.entries(out.paraphrase_want).filter(([text, want]) => out.paraphrase[text] !== want);
  assert.deepEqual(missed, [], 'отложенные перефразы: ' + JSON.stringify(missed));
  assert.ok(Object.keys(out.paraphrase_want).length >= 60, 'перефраз не меньше шестидесяти');
});
