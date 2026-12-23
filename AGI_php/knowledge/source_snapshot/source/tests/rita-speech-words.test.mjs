// Слова разговора из лемм по правилам (86-TALK-RULES, раздел 8): корни rita_root + аффиксы rita_affix + окончания
// rita_ending = форма роли rita_speech_form; тема в падеже через RitaWord. Проверка: данные связаны, формы собираются,
// ответы разговора склоняют тему.
// Запуск: node --test Rita/tests/rita-speech-words.test.mjs
import test from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

const code = `
require 'Rita/brain/infra/RitaMemory.php';
require 'Rita/brain/language/speech/RitaSpeechWords.php';
require 'Rita/brain/api/RitaSocial.php';
$m = RitaMemory::open(':memory:');
$m->deploy(null, getenv('RITA_MEMORY_DIR'));
$bad = [];
$forms = [];
foreach ($m->rows('SELECT * FROM rita_speech_form ORDER BY role, n') as $r) {
  $where = $r['role'] . '#' . $r['n'];
  if (($r['prefix'] ?? '') !== '' && $m->value('SELECT kind FROM rita_affix WHERE affix = ?', [$r['prefix']]) !== 'prefix') $bad[] = "$where: нет приставки";
  if (($r['suffix'] ?? '') !== '' && $m->value('SELECT kind FROM rita_affix WHERE affix = ?', [$r['suffix']]) !== 'suffix') $bad[] = "$where: нет суффикса";
  if ($m->value('SELECT root FROM rita_root WHERE root = ?', [$r['root']]) === null) $bad[] = "$where: нет корня";
  if ($m->value('SELECT ending FROM rita_ending WHERE paradigm = ? AND gram = ?', [$r['paradigm'], $r['gram']]) === null) $bad[] = "$where: нет окончания";
}
$speech = new RitaSpeechWords($m);
$roles = array_values(array_unique(array_column($m->rows('SELECT role FROM rita_speech_form'), 'role')));
foreach ($roles as $role) {
  $form = $speech->role((string)$role, 0);
  if ($form === null || !preg_match('/^[а-яё]+$/u', $form)) $bad[] = "роль $role: форма «" . (string)$form . "»";
  $forms[(string)$role] = $form;
}
$parts = $m->rows("SELECT role, word FROM rita_social_part WHERE word LIKE '%{form:%'");
$used = [];
foreach ($parts as $p) {
  if (preg_match_all('/\\{form:([a-z_]+)\\}/', (string)$p['word'], $mm)) foreach ($mm[1] as $ro) $used[$ro] = true;
}
foreach (array_keys($used) as $ro) if (!in_array($ro, $roles, true)) $bad[] = "роль в словах без правила формы: $ro";
$acts = [];
foreach ($m->rows("SELECT DISTINCT dir FROM rita_order WHERE tbl = 'social.act' AND version = 1") as $r) $acts[] = (string)$r['dir'];
$byAct = [];
foreach ($m->rows('SELECT act, shape FROM rita_social_shape') as $r) $byAct[(string)$r['act']][] = (string)$r['shape'];
$newActs = ['topic_value', 'topic_why', 'topic_story', 'topic_more'];
foreach ($newActs as $a) {
  if (!in_array($a, $acts, true)) $bad[] = "нет вида $a";
  if (count($byAct[$a] ?? []) < 3) $bad[] = "у вида $a меньше трёх шифров";
}
$social = new RitaSocial($m, []);
$samples = [
  'Что для тебя значит музыка?' => ['topic_value', 'музыка'],
  'Что тебя в спорте цепляет?' => ['topic_why', 'спорт'],
  'Что привело тебя к музыке?' => ['topic_story', 'музык'],
  'Расскажешь про музыку?' => ['topic_more', 'музыку'],
  'Мне грустно и тяжело' => ['low', 'понимаю'],
  'Обещаю, всё будет хорошо' => ['promise', 'Обещаю'],
];
$got = [];
$chat = 0;
foreach ($samples as $text => $want) {
  $r = $social->draft('t' . $chat++, $text);
  $got[$text] = ['act' => (string)$r['act'], 'draft' => trim((string)$r['draft'])];
  if ($got[$text]['act'] !== $want[0]) $bad[] = "$text: вид " . $got[$text]['act'] . ", ждали {$want[0]}";
  if (!str_contains(mb_strtolower($got[$text]['draft']), mb_strtolower($want[1]))) $bad[] = "$text: в ответе нет «{$want[1]}»: " . $got[$text]['draft'];
  if (str_contains($got[$text]['draft'], '{')) $bad[] = "$text: не раскрыта подстановка: " . $got[$text]['draft'];
  if (preg_match('/[а-яё]-[а-яё]/u', $got[$text]['draft'])) $bad[] = "$text: склейка с дефисом: " . $got[$text]['draft'];
}
echo json_encode(['bad' => $bad, 'forms' => $forms, 'got' => $got], JSON_UNESCAPED_UNICODE);
`;

test('слова из лемм: корни, аффиксы, окончания, темы в падеже', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const r = spawnSync('php', ['-d', 'memory_limit=1G', '-r', code], {
    encoding: 'utf8', cwd: process.cwd(), env: { ...process.env, RITA_AUTOSYNC: 'off' },
  });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  const out = JSON.parse(r.stdout.slice(r.stdout.indexOf('{')));
  assert.deepEqual(out.bad, [], 'нарушения правил словообразования');
  assert.equal(out.forms.understand, 'понимаю');
  assert.equal(out.forms.listen, 'слушаю');
  assert.equal(out.forms.thanks, 'благодарю');
  assert.equal(out.forms.promise, 'обещаю');
  assert.equal(out.forms.soft, 'небольшой');
  assert.match(out.got['Что привело тебя к музыке?'].draft, /музык/, 'тема названа в ответе');
  assert.match(out.got['Что тебя в спорте цепляет?'].draft, /спорт/, 'тема названа');
});
