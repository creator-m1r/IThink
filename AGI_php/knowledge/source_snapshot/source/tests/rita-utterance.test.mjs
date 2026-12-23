// Конструкция любой реплики (RitaUtterance, rita-utterance/1, D-257r): о ком реплика, вид вопроса, предпосылки. Реплики —
// из первого живого разговора владельца с Ритой; рядом — прежние ходы, которые конструкция не должна перехватывать.
// Запуск: node --test Rita/tests/rita-utterance.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

/** Реплики в одном сеансе (или каждая в своём: fresh) → ответы и ходы. */
function talk(lines, { fresh = true } = {}) {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-utterance-'));
  try {
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $r = new RitaThink($m, null); $out = [];
      foreach (json_decode($argv[3], true) as $k => $t) { $x = $r->think($argv[4] === '1' ? 'u' . $k : 'u', $t, ['now' => '12:00']); $out[] = ['reply' => $x['reply'], 'query' => $x['query']]; }
      echo json_encode($out, JSON_UNESCAPED_UNICODE);
    `;
    return JSON.parse(execFileSync('php', ['-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory'), JSON.stringify(lines), fresh ? '1' : '0'], { encoding: 'utf8', maxBuffer: 1 << 24 }));
  } finally { rmSync(dir, { recursive: true, force: true }); }
}

test('о самой Рите: выбор из двух, да-нет, устройство — из модели себя', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const [alt, gender, yesno, structure, likes] = talk(['Ты интеллект или просто база данных ?', 'Ты женщина или мужчина ?', 'Ты женщина?',
    'Объясни мне , как ты вообще внутри устроен .', 'Ты любишь кошек или собак?']);
  assert.equal(alt.query, 'utter_alt');
  assert.match(alt.reply, /^Я — искусственный интеллект/);
  assert.match(alt.reply, /База данных у меня есть — это моя часть/);
  assert.match(gender.reply, /^Я не женщина и не мужчина: я — думающая машина/);
  assert.match(gender.reply, /в женском роде: меня зовут Рита/);
  assert.match(yesno.reply, /^Нет, я не женщина/);
  assert.equal(structure.query, 'utter_structure');
  assert.match(structure.reply, /мышление — алгоритмы на PHP/);
  // Выбор из двух при глаголе — о предпочтении, а не о том, кто она: прежний ход.
  assert.notEqual(likes.query, 'utter_alt');
});

test('вид реплики: вложенный вопрос, просьба к способности, проверка связи, время, ложная предпосылка', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const [know, imagine, mic, noon, conflict, eight, five, meet, cat] = talk(['Ты знаешь , что такое знать ?', 'Запусти воображение .',
    'Раз , раз , раз , проверка связи , о чем я говорю сейчас .', 'Сколько будет времени в 12 часов дня', 'Сколько будет 2 часа дня вечером ?',
    'Почему восьмёрка зелёного цвета ?', 'Какого цвета число пять?', 'Встретимся в 7 часов вечера', 'Представь кота .']);
  assert.match(know.reply, /^Знать — иметь в памяти сведения/);
  assert.equal(imagine.query, 'utter_faculty');
  assert.doesNotMatch(imagine.reply, /Рассказать/);
  assert.match(mic.reply, /^Слышу тебя, связь есть\. Ты говоришь: «Раз, раз, раз, проверка связи»/);
  assert.match(noon.reply, /^12 часов дня — это полдень, 12:00/);
  assert.match(conflict.reply, /^2 часа дня — это 14:00\. Это день — с 12 до 18 часов, а вечер — с 18 до 23 часов/);
  assert.match(eight.reply, /^У восьмёрки нет цвета: восьмёрка — цифра/);
  assert.match(five.reply, /^У числа нет цвета/);
  assert.ok(!meet.query.startsWith('utter_'), 'не вопрос о времени — без ответа «это 19:00»');
  assert.equal(cat.query, 'imagine', 'просьба с предметом — прежний ход воображения');
});

test('обещание рассказать — ответ на приглашение Риты в том же разговоре', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const [why, promise] = talk(['Почему трава зелёная?', 'Если знаю , расскажу .'], { fresh: false });
  assert.match(why.reply, /Если знаешь — расскажи/);
  assert.equal(promise.query, 'utter_promise');
  assert.match(promise.reply, /^Договорились — жду/);
  const [alone] = talk(['Если знаю , расскажу .']);
  assert.notEqual(alone.query, 'utter_promise', 'без приглашения — не обещание');
});
