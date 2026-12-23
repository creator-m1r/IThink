// Интуиция Риты (Rita/brain/reasoning/RitaIntuition.php, Rita/docs/34-INTUITION.md, D-240k; 21-AUTONOMY-LAB, typing):
// по готовой части текста — вероятная тема и вид вопроса, готовый ответ из памяти со своим статусом; догадка всегда
// hypothesis и называется вслух, незнакомое — честное «пока не за что зацепиться». Событие typing идёт настоящим путём
// мышления (RitaThink::think), ответа не даёт и опыт не пишет.
// Запуск: node --test Rita/tests/rita-intuition.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import { fillHelper } from '../tools/fill-client.mjs';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const skip = !hasPhp && 'нет php с pdo_sqlite';
const NONE_HINT = 'Пока не за что зацепиться — скажи больше.';

function brain() {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-intuition-'));
  const env = { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') };
  const h = fillHelper(path.join(dir, 'brain.sqlite'), env);
  let n = 0;
  return {
    dir, env,
    say: async (text, session) => (await h('rita', { text, session: session ?? `s${n++}` })).reply,
    guess: async (text, session = 'typing') => (await h('rita', { text, session, event: 'typing' })).intuition,
    done: () => { h.close(); rmSync(dir, { recursive: true, force: true }); },
  };
}

test('догадка по готовым словам: тема, вероятный вопрос, готовый ответ; всегда hypothesis', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    const g = await b.guess('кошка');
    assert.equal(g.format, 'rita-intuition/1');
    assert.equal(g.status, 'hypothesis');
    assert.equal(g.branch, 'layer:guess', 'решение — строкой таблицы ветвлений');
    assert.deepEqual(g.topics.map((t) => t.id), ['obj:cat']);
    assert.match(g.hint, /^Похоже, спросишь про /, g.hint);
    assert.ok(g.likely.length >= 3, JSON.stringify(g.likely));
    assert.equal(g.likely[0].status, 'hypothesis', 'догадка не выдаётся за знание');
    assert.equal(g.likely[0].basis, 'typical', 'без опыта основание — типичные поля класса');
    // Готовый ответ несёт настоящий статус и адрес записи, а не «догадку».
    assert.ok(g.likely[0].prepared, JSON.stringify(g.likely[0]));
    assert.ok(['known', 'derived', 'hypothesis'].includes(g.likely[0].prepared.status));
    assert.match(g.likely[0].prepared.proof[0], /^rita_(relation|derived|class_slot|concept):/);
    // Отрезанная основа узнаётся («кош»), а «Мурка — кош» — класс при новом подлежащем.
    assert.deepEqual((await b.guess('кош')).topics.map((t) => t.id), ['obj:cat'], 'основа слова');
    const m = await b.guess('Мурка — кош');
    assert.equal(m.subject, 'Мурка');
    assert.match(m.hint, /Мурка/);
    assert.deepEqual(m.topics.map((t) => t.id), ['obj:cat']);
  } finally { b.done(); }
});

test('опыт: чаще спрашивали об умениях — догадка об умениях с точной дробью и адресами', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    await b.say('Умеет ли кошка мурлыкать?', 'exp');
    await b.say('Умеет ли кошка ловить мышей?', 'exp');
    await b.say('Есть ли у кошки хвост?', 'exp');
    const g = await b.guess('кошка', 'exp');
    assert.equal(g.likely[0].kind, 'can');
    assert.equal(g.likely[0].basis, 'experience', 'опыт сильнее типичных полей');
    assert.deepEqual(g.likely[0].score, [2, 3], 'два вопроса об умении из трёх о кошке');
    assert.ok(g.likely[0].evidence.every((a) => a.startsWith('rita_episode:exp|')), g.likely[0].evidence.join(' '));
    assert.ok(g.likely[0].prepared, 'ответ об умении уже есть в памяти');
    // Слова самого вопроса сильнее опыта: «Есть ли у кош…» — про устройство.
    const asked = await b.guess('Есть ли у кош', 'exp');
    assert.equal(asked.likely[0].kind, 'part');
    assert.equal(asked.likely[0].basis, 'asked');
    assert.deepEqual(asked.likely[0].score, [1, 1]);
  } finally { b.done(); }
});

test('сходство случаев опыта: вопросы о собаке — догадка о кошке того же рода', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    await b.say('Умеет ли собака лаять?', 'sib');
    await b.say('Умеет ли собака охранять дом?', 'sib');
    const g = await b.guess('кошка', 'sib');
    assert.equal(g.likely[0].kind, 'can');
    assert.equal(g.likely[0].basis, 'sibling', 'о кошке не спрашивали, но спрашивали о том же роде');
    assert.ok(g.likely[0].evidence.some((a) => a.startsWith('rita_episode:sib|')), g.likely[0].evidence.join(' '));
    assert.ok(g.likely[0].prepared, 'готовый ответ берётся о самой кошке, а не о собаке');
  } finally { b.done(); }
});

test('без опыта: связи графа и типичные поля класса — основание названо, ответ уже готов', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    const t = await b.guess('стол');
    assert.equal(t.likely[0].basis, 'relation');
    assert.equal(t.likely[0].kind, 'made_of', t.likely[0].kind);
    assert.ok(t.likely[0].prepared);
    assert.equal(t.likely[0].prepared.name, 'дерево');
    assert.deepEqual(t.likely[0].prepared.proof, ['rita_relation:obj:table|made_of|obj:wood']);
    assert.equal(t.likely[0].prepared.status, 'known');
    // Нет своих связей — догадка по строению похожего понятия того же рода.
    const c = await b.guess('кошка');
    assert.ok(c.likely.some((x) => x.basis === 'typical'));
  } finally { b.done(); }
});

test('честность: незнакомое и мусор — «не знаю», без выдумки', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    for (const text of ['ъъъъ', 'чужоеслово', '...']) {
      const g = await b.guess(text);
      assert.equal(g.status, 'unknown', text);
      assert.deepEqual(g.likely, [], text);
      assert.equal(g.hint, NONE_HINT, text);
    }
    assert.equal((await b.guess('')).branch, 'out:none', 'пустой ввод — сразу отказ таблицы ветвлений');
    // Догадка не становится знанием: вероятный вопрос — hypothesis, а готовый ответ — со своим статусом.
    const g = await b.guess('кошка');
    assert.equal(g.likely[0].status, 'hypothesis');
    assert.ok(!['derived', 'computed'].includes(g.likely[0].prepared.status) || g.likely[0].prepared.proof.length > 0);
  } finally { b.done(); }
});

test('событие typing идёт мышлением: ответа нет, опыт не пишется, догадка детерминирована', { skip, timeout: 300000 }, () => {
  const b = brain();
  try {
    const run = () => JSON.parse(spawnSync('php', ['Rita/tools/rita-chat.php', `--db=${path.join(b.dir, 'typing.sqlite')}`, '--session=typing',
      '--json', '--event=typing', 'кошка'], { encoding: 'utf8', env: b.env }).stdout);
    const r1 = run(); const r2 = run();
    assert.equal(r1.input_kind, 'typing');
    assert.equal(r1.reply, '', 'typing — не реплика и не ответ');
    assert.equal(r1.act, 'typing');
    assert.ok(r1.intuition, 'догадка в ответе мышления');
    assert.deepEqual(r1.intuition, r2.intuition, 'тот же вход — та же догадка');
    assert.equal(r1.intuition.status, 'hypothesis');
    const episodes = spawnSync('php', ['Rita/tools/rita-chat.php', `--db=${path.join(b.dir, 'typing.sqlite')}`, '--session=typing',
      '--json', 'Привет'], { encoding: 'utf8', env: b.env });
    assert.equal(JSON.parse(episodes.stdout).turn, 1, 'typing не создал эпизод — счёт хода не сдвинулся');
  } finally { b.done(); }
});

test('мерило: на десяти готовых частях — сколько угадано и сколько честно «не знаю»', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    // Ожидаемый вид вопроса — по правилам слоя (слова вопроса, типичные поля, связи, опыт).
    const cases = [
      ['кош', 'part'], ['кошка', 'part'], ['Мурка — кош', 'part'],
      ['Умеет ли кош', 'can'], ['Есть ли у кош', 'part'], ['стол', 'made_of'],
      ['ъъъъ', null], ['чужоеслово', null], ['....', null], ['', null],
    ];
    let guessed = 0, honest = 0, right = 0;
    for (const [text, want] of cases) {
      const g = await b.guess(text);
      if (want === null) { honest += g.likely.length === 0 && g.status === 'unknown' ? 1 : 0; continue; }
      if (g.likely.length === 0) continue;
      guessed++;
      if (g.likely[0].kind === want) right++;
    }
    assert.equal(guessed, 6, 'угадано шесть из десяти готовых частей');
    assert.equal(honest, 4, 'четыре — честное «не знаю», без выдумки');
    assert.equal(right, 6, 'верхняя догадка совпала с правилом слоя во всех шести');
  } finally { b.done(); }
});
