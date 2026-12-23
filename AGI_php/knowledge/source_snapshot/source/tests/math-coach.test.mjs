// Тренер математики и дуэль Алисы с Ритой (Rita/tools/math-coach*.mjs, Rita/docs/32-MATH-COACH.md, D-237p).
// Чистая часть и дуэль проверяются без PHP и модели (заглушки); целиком — диагностика, повтор неудач, тренировка на настоящем мозге.
// Запуск: node --test Rita/tests/math-coach.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { existsSync, mkdtempSync, readFileSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import { MASTERED, allMastered, due, freshKind, judge, mastery, plan, record, reportText, seedOf, summarize } from '../tools/math-coach-core.mjs';
import { duelLine, duelRound } from '../tools/math-coach-duel.mjs';
import { ADVANCED } from '../tools/math-coach-kinds.mjs';
import { KINDS, rng } from '../tools/math-gen.mjs';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const skip = !hasPhp && 'нет php с pdo_sqlite';

test('оценка ответа: верно, неверно, не поняла, не хватает знания', () => {
  assert.equal(judge('Осталось 3 яблока.', 3).verdict, 'ok');
  assert.equal(judge('Осталось 4 яблока.', 3).verdict, 'wrong');
  assert.equal(judge('Я не поняла. Скажи иначе, пожалуйста.', 3).verdict, 'unclear');
  assert.equal(judge('Интересно, не знала!', 3).verdict, 'unclear');
  assert.deepEqual(judge('Мне не хватает знания: сколько лап у курицы.', 3), { verdict: 'missing', got: null, missing: 'сколько лап у курицы' });
  assert.equal(judge('Читаю «килограммов» как «килограммом». Получится 1000 граммов.', 1000).verdict, 'ok');
});

test('ящики Лейтнера: неизмеренное — всегда, усвоенное — реже, провал — снова каждый цикл', () => {
  let k = freshKind();
  assert.equal(mastery(k), null);
  assert.ok(due(k, 1));
  k = record(k, Array(9).fill(1), 1);
  assert.equal(mastery(k), null, 'меньше 10 попыток — не измерено');
  assert.equal(k.box, 1);
  k = record(k, [1, 1, 1], 2);
  assert.equal(mastery(k), 1);
  assert.equal(k.box, 2, 'усвоено — ящик выше');
  assert.ok(!due(k, 2) && due(k, 4), 'ящик 2 — через цикл (прошло 0 циклов — не пора, 2 — пора)');
  k = record(k, Array(12).fill(1), 4);
  assert.equal(k.box, 3);
  k = record(k, Array(20).fill(0), 8);
  assert.equal(k.box, 1, 'провал возвращает в ящик 1');
  assert.ok(mastery(k) < 0.8 && due(k, 9));
  assert.ok(record(freshKind(), Array(40).fill(1), 1).window.length === 20, 'окно — последние 20');
});

test('план: слабым — больше попыток, усвоенным — не меньше двух, неизмеренные включены', () => {
  const st = { a: record(freshKind(), Array(20).fill(1), 1), b: record(freshKind(), Array(20).fill(0), 1), c: freshKind() };
  const p = Object.fromEntries(plan(st, ['a', 'b', 'c'], 60, 3).map((x) => [x.id, x.n]));
  assert.ok(p.b > p.a && p.c > p.a, JSON.stringify(p));
  assert.ok(p.a >= 2, 'усвоенный вид не забывается: минимум две проверки');
  assert.ok(!plan(st, ['a'], 60, 2).some((x) => x.id === 'a'), 'ящик 2 в следующем цикле не нужен');
  assert.ok(allMastered({ a: st.a }, ['a']) && !allMastered(st, ['a', 'b']));
  assert.ok(MASTERED > 0.9);
});

test('зерно задачи: то же — та же задача; другой цикл — другая; виды сложных задач дают верные ответы по формуле', () => {
  assert.equal(seedOf('eq1', 1, 3), seedOf('eq1', 1, 3));
  assert.notEqual(seedOf('eq1', 1, 3), seedOf('eq1', 2, 3));
  for (const k of [...KINDS, ...ADVANCED]) {
    for (let i = 0; i < 25; i++) {
      const t = k.make(rng(seedOf(k.id, 1, i)));
      assert.ok(typeof t.q === 'string' && t.q.length > 5 && Number.isFinite(t.a), `${k.id}: ${JSON.stringify(t)}`);
    }
  }
  // Ручная проверка нескольких сложных видов на фиксированных числах.
  const at = (id, seed) => ADVANCED.find((k) => k.id === id).make(rng(seed));
  const g = at('gcd', 5); const nums = g.q.match(/\d+/g).map(Number);
  const gcd = (a, b) => (b ? gcd(b, a % b) : a);
  assert.equal(g.a, gcd(nums[0], nums[1]));
  const a = at('average', 7); const [x, y, z] = a.q.match(/\d+/g).map(Number);
  assert.equal(a.a, (x + y + z) / 3);
});

test('сводка и отчёт: слабые виды первыми, причина слабости названа', () => {
  const rows = [{ kind: 'a', verdict: 'ok' }, { kind: 'a', verdict: 'ok' }, { kind: 'b', verdict: 'unclear' }, { kind: 'b', verdict: 'wrong' }, { kind: 'b', verdict: 'ok' }];
  const sm = summarize(rows, (id) => `тема-${id}`);
  assert.equal(sm[0].id, 'b');
  assert.deepEqual([sm[0].ok, sm[0].wrong, sm[0].unclear, sm[0].all], [1, 1, 1, 3]);
  const text = reportText(sm, { title: 'проверка' });
  assert.match(text, /Верно 3 из 5 \(60%\)/);
  assert.match(text, /Слабые виды .*: b\./);
  assert.match(text, /«Не поняла»/); assert.match(text, /«Неверно»/);
});

test('дуэль: обе стороны решают, Алиса проверяет Риту; шаблон с неверной формулой — подозрение на шаблон, а не вина Риты', async () => {
  const kinds = [{ id: 'add' }];
  const makeTask = () => ({ q: 'Сколько будет 2 плюс 3?', a: 5 });
  const rita = async (q, expect) => { const got = /разделила/.test(q) ? 5 : 5; return { reply: `Будет ${got}.`, ...judge(`Будет ${got}.`, expect) }; };
  const alice = {
    solve: async () => 5,
    review: async () => 'ok',
    propose: async () => ({ tasks: [
      { text: 'У Маши {a} яблок, она разделила их на {b} группы. Сколько в каждой?', vars: { a: [10, 20], b: [2, 2] }, formula: 'a * b', example: { a: 10, b: 2, answer: 20 } },
      { text: 'Было {a}, отдали {b}. Сколько осталось?', vars: { a: [10, 20], b: [1, 5] }, formula: 'a - b', example: { a: 10, b: 2, answer: 99 } },
    ] }),
  };
  const stat = await duelRound({ kinds, makeTask, rita, alice, cycle: 1, n: 3, per: 2, topics: ['деление'], seedOf });
  assert.equal(stat.rita.set, 3, 'три задачи Риты; варианты шаблона с расхождением в счёт не идут');
  assert.equal(stat.rita.ok, 3);
  assert.equal(stat.alice.ok, 3);
  assert.equal(stat.agree, 3);
  assert.equal(stat.review.right, 3);
  assert.equal(stat.templates, 1, 'второй шаблон: пример не сходится с формулой — отброшен');
  assert.equal(stat.rejected, 1);
  assert.equal(stat.suspect.length, 2, 'оба варианта: Рита и Алиса сошлись на 5 против формулы a * b');
  assert.deepEqual(stat.fails, []);
  assert.match(duelLine(stat), /Рита 3\/3 \(100%\); Алиса 3\/3 \(100%\)/);
});

test('дуэль: ошибка Риты на задаче Алисы с верной формулой — в неудачи; Алиса-проверяющая ошибается — видно по точности', async () => {
  const stat = await duelRound({
    kinds: [{ id: 'k' }], makeTask: () => ({ q: 'Сколько будет 2 плюс 2?', a: 4 }), cycle: 2, n: 2, per: 2, topics: ['вычитание'], seedOf,
    rita: async (q, expect) => { const reply = 'Я не поняла. Скажи иначе, пожалуйста.'; return { reply, ...judge(reply, expect) }; },
    alice: { solve: async () => 4, review: async () => 'ok', propose: async () => ({ tasks: [{ text: 'Было {a}, отдали {b}. Сколько осталось?', vars: { a: [10, 20], b: [1, 5] }, formula: 'a - b', example: { a: 10, b: 2, answer: 8 } }] }) },
  });
  assert.equal(stat.rita.ok, 0);
  assert.ok(stat.fails.length >= 4 && stat.fails.some((f) => f.by === 'rita-set') && stat.fails.some((f) => f.by === 'alice-set'));
  assert.equal(stat.review.all, 2);
  assert.equal(stat.review.right, 0, 'Алиса одобрила «не поняла» — её проверка неверна, и это видно');
});

function cli(dir, ...args) {
  return spawnSync('node', ['Rita/tools/math-coach.mjs', ...args, `--db=${path.join(dir, 'brain.sqlite')}`], { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') } });
}

test('тренер на настоящем мозге: диагностика, отчёт и файлы, тренировка по ящикам, повтор неудач', { skip, timeout: 600000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'math-coach-'));
  try {
    const d = cli(dir, 'diagnose', '--per=3', '--kinds=add_words,area_rect,eq1');
    assert.equal(d.status, 0, d.stderr);
    assert.match(d.stdout, /Верно 9 из 9 \(100%\)/);
    assert.ok(existsSync(path.join(dir, 'math', 'coach-report.md')) && existsSync(path.join(dir, 'math', 'coach-report.json')));
    // Один вид, где неудача гарантирована (несуществующее знание не подделать — берём вид и портим ответ в файле неудач).
    const t = cli(dir, 'train', '--budget=12', '--cycles=3', '--kinds=add_words,area_rect');
    assert.equal(t.status, 0, t.stderr);
    const state = JSON.parse(readFileSync(path.join(dir, 'math', 'coach-state.json'), 'utf8'));
    assert.ok(state.cycle >= 1 && state.kinds.add_words.attempts >= 10, JSON.stringify(state));
    assert.ok(state.kinds.add_words.box >= 2, 'после десяти верных ответов ящик выше');
    const again = cli(dir, 'train', '--budget=12', '--cycles=3', '--kinds=add_words,area_rect');
    const state2 = JSON.parse(readFileSync(path.join(dir, 'math', 'coach-state.json'), 'utf8'));
    assert.ok(state2.cycle >= state.cycle, 'состояние помнится между запусками');
    assert.equal(again.status, 0, again.stderr);
    const r = cli(dir, 'replay');
    assert.match(r.stdout, /было 0, починено 0, осталось 0/);
    const bad = cli(dir, 'diagnose', '--kinds=нет_такого');
    assert.equal(bad.status, 2);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
