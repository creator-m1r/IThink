// Математика Риты (Rita/brain/competences/math/RitaMathMind.php, D-222a): каждый вид задачи — варианты с другими числами,
// именами и предметами (Rita/tools/math-gen.mjs), ответ сверяется с посчитанным генератором; задачи о частях и родах —
// по картине мира, незнание — честно, не числом наугад; курс Алисы (alice-math.mjs) с поддельной моделью.
// Запуск: node --test Rita/tests/rita-math.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawn, spawnSync } from 'node:child_process';
import http from 'node:http';
import { once } from 'node:events';
import { mkdtempSync, readFileSync, rmSync, existsSync, mkdirSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import { KINDS, variants, answerOf, fill, calc, rng, numWords } from '../tools/math-gen.mjs';
import { fillHelper } from '../tools/fill-client.mjs';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const skip = !hasPhp && 'нет php с pdo_sqlite';

function brain() {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-math-'));
  const h = fillHelper(path.join(dir, 'brain.sqlite'), { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') });
  let n = 0;
  return { dir, say: async (text, session) => (await h('rita', { text, session: session ?? `s${n++}` })).reply, done: () => { h.close(); rmSync(dir, { recursive: true, force: true }); } };
}

test('генератор: числа словами, формула без eval, подстановка шаблона', () => {
  assert.equal(numWords(253), 'двести пятьдесят три');
  assert.equal(numWords(2041), 'две тысячи сорок один');
  assert.equal(calc('a - b * (c + 1)', { a: 20, b: 2, c: 3 }), 12);
  assert.equal(calc('a + process.exit()', { a: 1 }), null, 'не код — только числа, переменные и действия');
  const v = fill({ text: 'У Саши {a} марок, он отдал {b}. Сколько осталось?', vars: { a: [5, 30], b: [1, 'a'] }, formula: 'a - b' }, rng(1));
  assert.ok(v && v.a === v.vals.a - v.vals.b && v.q.includes(String(v.vals.a)));
  assert.equal(answerOf('Осталось 3 яблока. Решение: 5 − 2 = 3.'), 3);
  assert.equal(answerOf('7 / 2 = 3,5.'), 3.5);
  assert.equal(answerOf('Ответ: x = -6. Решение: …'), -6);
});

test('математика: все виды задач, по 4 варианта с другими числами — всё верно', { skip, timeout: 900000 }, async () => {
  const b = brain();
  try {
    const bad = [];
    for (const k of KINDS) for (const v of variants(k, 4, 41)) {
      const reply = await b.say(v.q);
      const got = answerOf(reply);
      if (got === null || Math.abs(got - v.a) > 1e-9) bad.push(`${k.id}: ${v.q} → ${reply} (ждали ${v.a})`);
    }
    assert.deepEqual(bad, []);
  } finally { b.done(); }
});

test('математика: картина мира — части по строению, род по знанию; незнание — честно, не числом', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    assert.equal(await b.say('Сколько ног у трёх пауков?'), 'Всего 24 ноги. Решение: у паука 8 ног: 3 · 8 = 24.');
    assert.match(await b.say('Сколько колёс у 4 велосипедов?'), /^Всего 8 колёс\./);
    assert.equal(await b.say('У Маши 3 яблока и 2 огурца. Сколько у неё фруктов?'), 'Мне не хватает знания: какие из них — фрукты: яблоко, огурец.');
    // Понятое не повторяется — из него делается вывод; у фрукта теперь есть околоплодник (Luna, ботаника, раунд 20).
    assert.match(await b.say('Яблоко — это фрукт.'), /^(Запомнила\. Яблоко — фрукт\.|Значит, у яблока есть околоплодник\.)$/);
    assert.equal(await b.say('У Маши 3 яблока и 2 огурца. Сколько у неё фруктов?'), 'Всего 3 фрукта. Решение: огурец — не фрукт.');
    // Прежние пути не тронуты: выражение цифрами и закон с величинами.
    assert.equal(await b.say('Сколько будет 2 + 2 * 3?'), '2 + 2 * 3 = 8.');
    assert.match(await b.say('Какое давление, если сила 100 Н, а площадь 2 м²?'), /^Давление — 50 Па\./);
    assert.equal(await b.say('Сколько будет пять разделить на ноль?'), 'На ноль делить нельзя.');
  } finally { b.done(); }
});

// Формулировки Алисы из первого прогона курса (31.10.2026) — не из генератора: место вместо владельца, «в одном пакете»,
// «в каждом ящике», «у детей», убыль из коробки, проценты словами, квадрат числа; «на сколько меньше стало» — на размер
// изменения (формула Алисы «a − b» здесь была неверной).
const ALICE = [
  ['В магазине было 29 яблок. Продали 20 яблок. На сколько меньше яблок стало в магазине?', 20],
  ['В магазине было 29 яблок. Продали 20 яблок. Сколько яблок осталось в магазине?', 9],
  ['В одном пакете 12 конфет. Сколько конфет в 4 таких пакетах?', 48],
  ['В 27 ящиках лежит 54 детали конструктора. Сколько деталей в каждом ящике, если их распределили поровну?', 2],
  ['У Маши 4 яблока, а у Пети 3 яблока. Сколько всего яблок у детей?', 7],
  ['В магазине было 91 килограмм конфет. Их разложили по 7 пакетам. Сколько килограммов конфет в каждом пакете?', 13],
  ['Найди квадрат числа 12', 144],
  ['Найти число, 12 процентов которого составляют 18', 150],
  ['На сколько процентов 40 больше 16?', 150],
  ['Сколько процентов составляет 30 от 120?', 25],
  ['В коробке было 20 конфет. Петя съел 14 конфет. Сколько конфет осталось в коробке?', 6],
  ['Маша купила 5 груш, а потом съела 2. Сколько груш осталось у Маши?', 3],
];

test('математика: формулировки Алисы — место, вместилища, проценты словами, изменение', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    const bad = [];
    for (const [q, a] of ALICE) { const reply = await b.say(q); if (answerOf(reply) !== a) bad.push(`${q} → ${reply} (ждали ${a})`); }
    assert.deepEqual(bad, []);
  } finally { b.done(); }
});

test('курс математики: шаблон Алисы с несходящимся примером отброшен, принятый решается с другими числами', { skip, timeout: 900000 }, async () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-alice-math-'));
  const srv = http.createServer((req, res) => {
    let s = ''; req.on('data', (c) => { s += c; });
    req.on('end', () => {
      const b = JSON.parse(s); const props = b.format?.properties || {};
      let out = {};
      if (props.tasks) out = { tasks: [
        { text: 'У Саши было {a} марок. Он подарил другу {b}. Сколько марок осталось у Саши?', vars: { a: [5, 30], b: [1, 'a'] }, formula: 'a - b', example: { a: 10, b: 4, answer: 6 } },
        { text: 'У Лены {a} груш. Сколько груш у Лены?', vars: { a: [1, 9] }, formula: 'a', example: { a: 3, answer: 4 } }] };
      res.end(JSON.stringify({ message: { content: JSON.stringify(out) }, done: true }));
    });
  });
  srv.listen(0, '127.0.0.1'); await once(srv, 'listening');
  try {
    // Один цикл: тренировка урезана (--drill=1), по шаблону — 3 варианта; останавливаем после первой темы.
    const p = spawn('node', ['Rita/tools/alice-math.mjs', `--db=${path.join(dir, 'brain.sqlite')}`, '--drill=1', '--tasks=2', '--per=3', '--cycles=1'],
      { env: { ...process.env, OLLAMA_HOST: `http://127.0.0.1:${srv.address().port}`, RITA_MEMORY_DIR: path.join(dir, 'memory') } });
    let out = ''; p.stdout.on('data', (c) => { out += c; }); p.stderr.on('data', (c) => { out += c; });
    const math = path.join(dir, 'math');
    // Ждём, пока первая тема пройдена (state.topics), и останавливаем курс.
    for (let i = 0; i < 600; i++) {
      await new Promise((ok) => setTimeout(ok, 1000));
      try { if (Object.keys(JSON.parse(readFileSync(path.join(math, 'state.json'), 'utf8')).topics).length >= 1) break; } catch {}
      if (p.exitCode !== null) break;
    }
    mkdirSync(math, { recursive: true }); writeFileSync(path.join(math, 'stop'), '1');
    if (p.exitCode === null) await once(p, 'exit');
    const st = JSON.parse(readFileSync(path.join(math, 'state.json'), 'utf8'));
    const rejected = readFileSync(path.join(math, 'rejected.jsonl'), 'utf8');
    assert.match(rejected, /пример не сходится с формулой/);
    assert.ok(st.templates >= 1, out);
    assert.ok(st.solved >= 3, `решено ${st.solved}: ${out}`);
    assert.equal(st.wrong, 0, existsSync(path.join(math, 'wrong.jsonl')) ? readFileSync(path.join(math, 'wrong.jsonl'), 'utf8') : out);
  } finally { srv.close(); rmSync(dir, { recursive: true, force: true }); }
});
