// Тренер математики — режим обучения без модели-учителя (Rita/docs/32-MATH-COACH.md, D-237p). Алиса (alice-math.mjs)
// придумывает задачи и учит фактам, но нужна модель и нет памяти об усвоении; тренер работает на одном генераторе
// задач (math-gen.mjs) и считает усвоение по видам задач, как карточки с ящиками Лейтнера:
//
//   diagnose  каждый вид — N задач с фиксированными зёрнами: что Рита решает, где считает не так, где не понимает
//             формулировку, где не хватает знания. Результат — таблица, отчёт и набор неудач для повтора;
//   train     циклы занятий: бюджет попыток делится по слабости видов, усвоенные проверяются реже (ящики 1…4, окно
//             из последних 20 попыток, «усвоено» — от 95 %); состояние хранится между запусками; остановка — когда всё
//             усвоено, закончились циклы или лежит файл math/stop;
//   replay    повторить сохранённые неудачи (после правки мозга): сколько починено, сколько осталось;
//   duel      дуэль с Алисой (нужна модель в Ollama): обе стороны задают задачи, решают по очереди и проверяют друг друга;
//             верный ответ считает генератор или формула, не модель (math-coach-duel.mjs).
//
// Рита детерминирована: неудача — не «недоучила», а дефект разбора или вычисления. Поэтому тренер не только считает
// доли, но и пишет неудачи в math/coach-cases.jsonl (вопрос, ожидание, ответ, вид) — готовый список заданий мозгу.
//
//   node Rita/tools/math-coach.mjs diagnose [--per=20] [--level=basic|advanced|all] [--kinds=add_words,eq1] [--db=Rita/var/lab/brain.sqlite]
//   node Rita/tools/math-coach.mjs train    [--budget=60] [--cycles=3] [--kinds=…]   (--cycles=0 — до усвоения или остановки)
//   node Rita/tools/math-coach.mjs replay
//   node Rita/tools/math-coach.mjs duel     [--model=alice] [--rounds=3] [--n=6] [--per=3]
// Файлы — рядом с базой, в math/: coach-state.json, coach-report.json и .md, coach-cases.jsonl. Ход — в ленту лаборатории.
import { appendFileSync, existsSync, mkdirSync, readFileSync, rmSync, writeFileSync } from 'node:fs';
import path from 'node:path';
import { fillHelper } from './fill-client.mjs';
import { KINDS as BASIC, rng } from './math-gen.mjs';
import { ADVANCED } from './math-coach-kinds.mjs';
import { duelLine, duelRound } from './math-coach-duel.mjs';
import { allMastered, freshKind, judge, mastery, plan, record, reportText, seedOf, summarize } from './math-coach-core.mjs';

const arg = (k, d) => { const a = process.argv.find((x) => x.startsWith(`--${k}=`)); return a ? a.slice(k.length + 3) : d; };
const MODE = process.argv[2] && !process.argv[2].startsWith('--') ? process.argv[2] : 'diagnose';
const DB = arg('db', 'Rita/var/lab/brain.sqlite');
const PER = Number(arg('per', 20));
const BUDGET = Number(arg('budget', 60));
const MODEL = arg('model', 'alice');
const OLLAMA = process.env.OLLAMA_HOST || 'http://127.0.0.1:11434';
const ROUNDS = Number(arg('rounds', 3));
const DUEL_N = Number(arg('n', 6));
const CYCLES = Number(arg('cycles', 3));
const WANT = arg('kinds', '').split(',').map((x) => x.trim()).filter(Boolean);
const LAB = path.dirname(DB);
const DIR = path.join(LAB, 'math');
const LIVE = path.join(LAB, 'fill', 'live.jsonl');
const RUN = `coach-${new Date().toISOString().replace(/[:.]/g, '-').slice(0, 19)}`;
mkdirSync(DIR, { recursive: true }); mkdirSync(path.dirname(LIVE), { recursive: true });

// Виды: basic — курс Алисы (math-gen.mjs), advanced — задачи, где Рита ещё может ошибаться; по умолчанию все.
const LEVEL = arg('level', 'all');
const KINDS = LEVEL === 'basic' ? BASIC : LEVEL === 'advanced' ? ADVANCED : [...BASIC, ...ADVANCED];
const kinds = WANT.length ? KINDS.filter((k) => WANT.includes(k.id)) : KINDS;
if (!kinds.length) { console.error(`Нет видов задач: ${WANT.join(', ')}. Есть: ${KINDS.map((k) => k.id).join(', ')}`); process.exit(2); }
const topicOf = (id) => KINDS.find((k) => k.id === id)?.topic ?? '';
const file = (n) => path.join(DIR, n);
const stopped = () => existsSync(file('stop'));
const read = (n, d) => { try { return JSON.parse(readFileSync(file(n), 'utf8')); } catch { return d; } };
const live = (who, text, kind = 'say') => appendFileSync(LIVE, JSON.stringify({ at: new Date().toISOString(), run: RUN, concept: 'математика', who, kind, text: String(text) }) + '\n');

const env = { ...process.env, RITA_MEMORY_DIR: process.env.RITA_MEMORY_DIR || path.join(LAB, 'memory') };
const helper = fillHelper(DB, env);

/** Спросить Риту (новый сеанс на каждую задачу — задачи не влияют друг на друга). */
async function ask(q, expect, sid) {
  const reply = (await helper('rita', { text: q, session: sid })).reply || '';
  return { reply, ...judge(reply, expect) };
}

const taskOf = (kind, seed) => kind.make(rng(seed * 7919 + kind.id.length));
const caseKey = (c) => `${c.kind}|${c.q}`;

/** Сохранить неудачи без повторов: список растёт, пока мозг не починит (replay вычёркивает починенное). */
function saveCases(fails) {
  const have = new Map(read('coach-cases.json', []).map((c) => [caseKey(c), c]));
  for (const f of fails) have.set(caseKey(f), f);
  writeFileSync(file('coach-cases.json'), JSON.stringify([...have.values()], null, 1));
}

async function diagnose() {
  const rows = [], fails = [];
  live('система', `Математика, диагностика: ${kinds.length} видов по ${PER} задач`, 'topic');
  for (const k of kinds) {
    for (let i = 0; i < PER && !stopped(); i++) {
      const t = taskOf(k, seedOf(k.id, 0, i));
      const r = await ask(t.q, t.a, `${RUN}-${k.id}-${i}`);
      rows.push({ kind: k.id, verdict: r.verdict });
      if (r.verdict !== 'ok') fails.push({ kind: k.id, q: t.q, expect: t.a, verdict: r.verdict, reply: r.reply, got: r.got, run: RUN });
    }
  }
  const summary = summarize(rows, topicOf);
  const text = reportText(summary, { title: 'диагностика' });
  writeFileSync(file('coach-report.json'), JSON.stringify({ run: RUN, mode: 'diagnose', per: PER, summary, at: new Date().toISOString() }, null, 1));
  writeFileSync(file('coach-report.md'), text + '\n');
  saveCases(fails);
  live('итог', `Диагностика: верно ${rows.filter((r) => r.verdict === 'ok').length} из ${rows.length}, неудач сохранено ${fails.length}`, fails.length ? 'review' : 'ok');
  console.log(text);
  return summary;
}

async function train() {
  const state = read('coach-state.json', { cycle: 0, kinds: {} });
  const ids = kinds.map((k) => k.id);
  for (const id of ids) state.kinds[id] ??= freshKind();
  const save = () => writeFileSync(file('coach-state.json'), JSON.stringify({ ...state, updated: new Date().toISOString() }, null, 1));
  live('система', `Математика, тренер: ${ids.length} видов, бюджет ${BUDGET} попыток на цикл`, 'topic');
  for (let n = 0; (CYCLES === 0 || n < CYCLES) && !stopped(); n++) {
    if (allMastered(state.kinds, ids)) break;
    state.cycle++;
    const fails = [];
    for (const { id, n: count } of plan(state.kinds, ids, BUDGET, state.cycle)) {
      const k = kinds.find((x) => x.id === id), results = [];
      for (let i = 0; i < count && !stopped(); i++) {
        const t = taskOf(k, seedOf(id, state.cycle, i));
        const r = await ask(t.q, t.a, `${RUN}-${id}-${state.cycle}-${i}`);
        results.push(r.verdict === 'ok' ? 1 : 0);
        if (r.verdict !== 'ok') fails.push({ kind: id, q: t.q, expect: t.a, verdict: r.verdict, reply: r.reply, got: r.got, run: RUN });
      }
      state.kinds[id] = record(state.kinds[id], results, state.cycle);
      const m = mastery(state.kinds[id]);
      live('итог', `Цикл ${state.cycle}, «${id}»: ${results.reduce((s, x) => s + x, 0)} из ${results.length}; усвоение ${m === null ? 'не измерено' : `${Math.round(m * 100)}%`}, ящик ${state.kinds[id].box}`, m !== null && m >= 0.95 ? 'ok' : 'review');
      save();
    }
    saveCases(fails);
  }
  const rows = ids.map((id) => { const k = state.kinds[id], m = mastery(k); return { id, topic: topicOf(id), all: k.window.length, ok: k.window.reduce((s, x) => s + x, 0), share: m ?? 0, box: k.box, wrong: 0, unclear: 0, missing: 0 }; })
    .sort((a, b) => a.share - b.share);
  const done = allMastered(state.kinds, ids);
  writeFileSync(file('coach-report.json'), JSON.stringify({ run: RUN, mode: 'train', cycle: state.cycle, mastered: done, summary: rows, at: new Date().toISOString() }, null, 1));
  const text = reportText(rows, { title: `тренировка, цикл ${state.cycle}${done ? ', всё усвоено' : ''}` });
  writeFileSync(file('coach-report.md'), text + '\n');
  live('система', done ? 'Тренер: все виды усвоены' : stopped() ? 'Тренер остановлен' : `Тренер: циклов сделано ${state.cycle}, не усвоено ${rows.filter((r) => r.share < 0.95).length} видов`, done ? 'ok' : 'review');
  console.log(text);
}

async function replay() {
  const cases = read('coach-cases.json', []);
  const left = []; let fixed = 0;
  for (const [i, c] of cases.entries()) {
    const r = await ask(c.q, c.expect, `${RUN}-r${i}`);
    if (r.verdict === 'ok') fixed++; else left.push({ ...c, verdict: r.verdict, reply: r.reply, got: r.got, run: RUN });
  }
  writeFileSync(file('coach-cases.json'), JSON.stringify(left, null, 1));
  const line = `Повтор неудач: было ${cases.length}, починено ${fixed}, осталось ${left.length}`;
  live('итог', line, left.length ? 'review' : 'ok');
  console.log(line);
  for (const c of left.slice(0, 10)) console.log(`  [${c.kind}] ${c.verdict}: «${c.q}» ждали ${c.expect}, ответ: ${String(c.reply).slice(0, 100)}`);
}


/** Алиса: решает, проверяет ход Риты, придумывает шаблоны задач. Модель отвечает JSON по схеме; не ответила — null. */
async function aliceJson(prompt, schema, maxTokens = 400) {
  live('Рита', prompt.slice(0, 400), 'ask');
  try {
    const r = await fetch(`${OLLAMA}/api/chat`, { method: 'POST', signal: AbortSignal.timeout(300000), body: JSON.stringify({ model: MODEL, stream: false, format: schema,
      options: { temperature: 0.3, num_ctx: 4096, num_predict: maxTokens }, messages: [{ role: 'system', content: 'Ты — Алиса, учитель математики Риты. Отвечай только JSON по схеме, по-русски.' }, { role: 'user', content: prompt }] }) }).then((x) => x.json());
    const text = String(r.message?.content || '').trim();
    live('Алиса', text || '(молчит)');
    return JSON.parse(text);
  } catch { return null; }
}
const TOPIC_ASK = ['сложение и вычитание', 'умножение и деление', 'проценты', 'уравнение первой степени', 'задача о предметах: было, отдали, осталось', 'площадь и периметр прямоугольника'];
const alice = {
  solve: async (q) => { const a = await aliceJson(`Реши задачу, ответ — одно число. Задача: ${q}\nОтвет: {"answer": число}`, { type: 'object', required: ['answer'], properties: { answer: { type: 'number' } } }, 60); return Number.isFinite(a?.answer) ? a.answer : null; },
  review: async (q, reply) => { const a = await aliceJson(`Задача: ${q}\nРита ответила: ${reply}\nВерен ли ответ Риты? Ответ: {"verdict": "ok" или "wrong"}`, { type: 'object', required: ['verdict'], properties: { verdict: { type: 'string', enum: ['ok', 'wrong'] } } }, 40); return a?.verdict ?? null; },
  propose: (topic) => aliceJson(`Придумай 2 разные задачи на тему «${topic}». Каждая — шаблон: в тексте вместо чисел переменные в фигурных скобках ({a}, {b}), vars — пределы [наименьшее, наибольшее] для каждой, formula — как получить ответ (только переменные, числа, + - * / и скобки), example — значения переменных и answer. Ответ — целое неотрицательное число.\nПример: {"tasks": [{"text": "У Саши было {a} марок, он подарил {b}. Сколько осталось?", "vars": {"a": [10, 30], "b": [1, 9]}, "formula": "a - b", "example": {"a": 12, "b": 5, "answer": 7}}]}`,
    { type: 'object', required: ['tasks'], properties: { tasks: { type: 'array', minItems: 1, maxItems: 2, items: { type: 'object', required: ['text', 'vars', 'formula', 'example'], properties: { text: { type: 'string' }, vars: { type: 'object', additionalProperties: { type: 'array', minItems: 2, maxItems: 2, items: { type: ['integer', 'string'] } } }, formula: { type: 'string' }, example: { type: 'object', additionalProperties: { type: 'number' } } } } } } }, 700),
};

async function duel() {
  const log = [];
  live('система', `Математика, дуэль Алисы (${MODEL}) и Риты: ${ROUNDS} раунд(ов)`, 'topic');
  for (let c = 1; c <= ROUNDS && !stopped(); c++) {
    const stat = await duelRound({ kinds, makeTask: (id, seed) => taskOf(kinds.find((k) => k.id === id), seed), rita: ask, alice, cycle: c, n: DUEL_N, per: Number(arg('per', 3)), topics: TOPIC_ASK.slice((c - 1) % 3, ((c - 1) % 3) + 2), seedOf });
    saveCases(stat.fails.map((f) => ({ ...f, run: RUN })));
    if (stat.suspect.length) appendFileSync(file('coach-suspect.jsonl'), stat.suspect.map((x) => JSON.stringify({ run: RUN, ...x })).join('\n') + '\n');
    const line = `Раунд ${c}: ${duelLine(stat)}`;
    log.push(line); live('итог', line, stat.fails.length ? 'review' : 'ok'); console.log(line);
  }
  writeFileSync(file('coach-duel.md'), `# Дуэль Алисы и Риты — ${RUN}\n\n${log.map((l) => `- ${l}`).join('\n')}\n`);
}

try { rmSync(file('stop')); } catch {}
try {
  if (MODE === 'diagnose') await diagnose();
  else if (MODE === 'train') await train();
  else if (MODE === 'replay') await replay();
  else if (MODE === 'duel') await duel();
  else { console.error('Режимы: diagnose | train | replay | duel'); process.exitCode = 2; }
} finally { helper.close(); }
