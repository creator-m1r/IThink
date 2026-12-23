// Курс математики (Rita/docs/25-READING.md, раздел 12; D-222a): Алиса учит Риту арифметике и задачам с опорой на
// картину мира. Цикл по темам — от сложения до уравнений и задач о частях предметов:
//   1. плотная тренировка: Рита решает варианты видов задач темы (Rita/tools/math-gen.mjs) — числа, имена и предметы
//      каждый раз другие, верный ответ считает генератор;
//   2. задачи Алисы: она придумывает шаблоны своими словами — текст с {переменными}, пределы, формулу и пример; пример
//      сверяется с формулой (несогласованный шаблон отбрасывается), по шаблону — несколько вариантов с другими числами;
//   3. ответ Риты сверяется с формулой: верно; «не поняла» — формулировка в журнал непонятого (math/gaps.jsonl, для
//      доработки мозга); неверное число — в журнал ошибок; не хватает знания картины мира («сколько ног у паука»,
//      «какие из них — фрукты») — Алиса отвечает, Рита запоминает фразой («У паука восемь ног.», «Яблоко — фрукт.»)
//      и решает заново;
//   4. итог темы — доля верного; тема с ошибками повторяется в следующем цикле.
// Ход — в ленте переписки (/alice), состояние — math/state.json; остановка — файл math/stop (кнопка лаборатории).
//
//   node Rita/tools/alice-math.mjs [--model=alice] [--db=Rita/var/lab/brain.sqlite] [--drill=12] [--tasks=4] [--per=3] [--cycles=0]
import { appendFileSync, existsSync, mkdirSync, readFileSync, writeFileSync, rmSync } from 'node:fs';
import path from 'node:path';
import { fillHelper } from './fill-client.mjs';
import { KINDS, variants, answerOf, fill, calc, rng } from './math-gen.mjs';

const arg = (k, d) => { const a = process.argv.find((x) => x.startsWith(`--${k}=`)); return a ? a.slice(k.length + 3) : d; };
const MODEL = arg('model', 'alice');
const DB = arg('db', 'Rita/var/lab/brain.sqlite');
const DRILL = Number(arg('drill', 12));
const TASKS = Number(arg('tasks', 4));
const PER = Number(arg('per', 3));
const CYCLES = Number(arg('cycles', 0));
const OLLAMA = process.env.OLLAMA_HOST || 'http://127.0.0.1:11434';
const LAB = path.dirname(DB);
const DIR = path.join(LAB, 'math');
const LIVE = path.join(LAB, 'fill', 'live.jsonl');
const RUN = `math-${new Date().toISOString().replace(/[:.]/g, '-').slice(0, 19)}`;
mkdirSync(DIR, { recursive: true }); mkdirSync(path.dirname(LIVE), { recursive: true });
const env = { ...process.env, RITA_MEMORY_DIR: process.env.RITA_MEMORY_DIR || path.join(LAB, 'memory') };
const helper = fillHelper(DB, env);

const stopped = () => existsSync(path.join(DIR, 'stop'));
const live = (who, text, kind = 'say', concept = 'математика') => appendFileSync(LIVE, JSON.stringify({ at: new Date().toISOString(), run: RUN, concept, who, kind, text: String(text) }) + '\n');
const log = (file, rec) => appendFileSync(path.join(DIR, file), JSON.stringify({ at: new Date().toISOString(), run: RUN, ...rec }) + '\n');
const prev = (() => { try { return JSON.parse(readFileSync(path.join(DIR, 'state.json'), 'utf8')); } catch { return {}; } })();
const state = { run: RUN, status: 'running', cycle: prev.cycle || 0, topic: null, solved: 0, wrong: 0, unclear: 0, taught: 0, templates: 0, rejected: 0, topics: prev.topics || {}, pid: process.pid };
const save = () => writeFileSync(path.join(DIR, 'state.json'), JSON.stringify({ ...state, updated: new Date().toISOString() }));

// Темы по порядку: от простого к сложному; у каждой — что просить у Алисы.
const TOPICS = [
  { name: 'сложение', ask: 'на сложение двух-трёх чисел, словами и числами' },
  { name: 'вычитание', ask: 'на вычитание: сколько осталось, на сколько меньше' },
  { name: 'умножение', ask: 'на умножение: по несколько в каждой группе' },
  { name: 'деление', ask: 'на деление нацело: поровну между несколькими' },
  { name: 'степень и корень', ask: 'на квадрат числа и квадратный корень из точного квадрата' },
  { name: 'проценты', ask: 'на проценты от числа (десять, двадцать, двадцать пять, пятьдесят процентов)' },
  { name: 'уравнения', ask: 'на уравнение первой степени с неизвестным x и целым ответом, записанное знаками, например «3x + 4 = 19»' },
  { name: 'задачи: убыль', ask: 'о том, как у человека было несколько предметов, а часть он отдал, съел или потерял' },
  { name: 'задачи: прибавление', ask: 'о том, как у человека было несколько предметов, и он купил, нашёл или получил ещё' },
  { name: 'задачи: передача', ask: 'о том, как один человек отдал другому несколько предметов' },
  { name: 'задачи: сравнение', ask: 'на сравнение: у одного на несколько больше или меньше, или в несколько раз больше, чем у другого' },
  { name: 'задачи: всего', ask: 'о том, сколько предметов у двух людей вместе' },
  { name: 'задачи: группы', ask: 'о коробках, корзинах или полках, где в каждой одинаковое число предметов' },
  { name: 'задачи: поровну', ask: 'о том, как предметы разделили поровну между детьми' },
  { name: 'задачи: цена', ask: 'о цене: одна вещь стоит столько-то рублей, сколько стоят несколько таких вещей' },
  { name: 'картина мира: части', ask: 'о частях животных или предметов: сколько ног, лап, колёс или ножек у нескольких одинаковых животных или вещей' },
];

const SYSTEM = `Ты — Алиса, учитель математики Риты. Рита — думающая машина: она решает задачи сама, по смыслу.
Отвечай только JSON по заданной схеме. Пиши по-русски, просто, как в учебнике для начальной школы.`;

async function askJson(prompt, schema, maxTokens = 600) {
  live('Рита', prompt, 'ask');
  for (let i = 0; i < 20 && !stopped(); i++) {
    try {
      const r = await fetch(`${OLLAMA}/api/chat`, { method: 'POST', signal: AbortSignal.timeout(900000), body: JSON.stringify({ model: MODEL, stream: false, format: schema,
        options: { temperature: 0.6, num_ctx: 4096, num_predict: maxTokens }, messages: [{ role: 'system', content: SYSTEM }, { role: 'user', content: prompt }] }) }).then((x) => x.json());
      if (r.error) throw new Error(r.error);
      const text = String(r.message?.content || '').trim();
      live('Алиса', text || '(молчит)');
      try { return JSON.parse(text); } catch { return null; }
    } catch (e) {
      if (i % 5 === 0) live('система', `Модель не отвечает (${String(e.message || e).slice(0, 100)}) — жду и повторяю`, 'topic');
      await new Promise((ok) => setTimeout(ok, Math.min(60000, 3000 * (i + 1))));
    }
  }
  return null;
}

const TEMPLATES = { type: 'object', required: ['tasks'], properties: { tasks: { type: 'array', minItems: 1, maxItems: TASKS, items: { type: 'object', required: ['text', 'vars', 'formula', 'example'],
  properties: { text: { type: 'string' }, vars: { type: 'object', additionalProperties: { type: 'array', minItems: 2, maxItems: 2, items: { type: ['integer', 'string'] } } },
    formula: { type: 'string' }, example: { type: 'object', additionalProperties: { type: 'number' } } } } } } };

/** Спросить Риту; → {reply, got, verdict: ok|wrong|unclear|missing, missing} */
async function solve(q, expect, sid) {
  const reply = (await helper('rita', { text: q, session: sid })).reply || '';
  const got = answerOf(reply);
  if (/^Мне не хватает знания: /u.test(reply)) return { reply, got, verdict: 'missing', missing: reply.replace(/^Мне не хватает знания: /u, '').replace(/\.$/u, '') };
  if (got === null || /не поняла|скажи иначе/iu.test(reply)) return { reply, got, verdict: 'unclear' };
  return { reply, got, verdict: Math.abs(got - expect) < 1e-9 ? 'ok' : 'wrong' };
}

/** Научить Риту недостающему знанию картины мира у Алисы: «сколько ног у паука», «какие из них — фрукты: яблоко, груша». */
async function teach(missing) {
  let taught = 0;
  for (const m of missing.split('; ')) {
    if (stopped()) break;
    const parts = m.match(/^сколько (\S+) у (.+)$/u);
    if (parts) {
      const a = await askJson(`Рита не знает, ${m}. Скажи одним числом. Ответ: {"count": число}`, { type: 'object', required: ['count'], properties: { count: { type: 'integer', minimum: 0, maximum: 1000 } } }, 30);
      if (!Number.isInteger(a?.count)) continue;
      const phrase = `У ${parts[2]} ${a.count} ${parts[1]}.`;
      const r = (await helper('rita', { text: phrase, session: `${RUN}-teach` })).reply || '';
      live('Рита', `Запоминаю: «${phrase}» → ${r}`, 'check'); log('taught.jsonl', { missing: m, phrase, reply: r }); taught++;
      continue;
    }
    const cat = m.match(/^какие из них — (\S+): (.+)$/u);
    if (cat) {
      const items = cat[2].split(', ');
      const a = await askJson(`Какие из этих понятий — ${cat[1]}: ${items.join(', ')}? Ответ: {"yes": [только те, что относятся], "no": [остальные], "one": "${cat[1]} в единственном числе"}`,
        { type: 'object', required: ['yes', 'no', 'one'], properties: { yes: { type: 'array', items: { type: 'string' } }, no: { type: 'array', items: { type: 'string' } }, one: { type: 'string' } } }, 120);
      const one = String(a?.one || '').trim().toLowerCase();
      if (!/^[а-яё -]{2,40}$/u.test(one)) continue;
      for (const x of (a?.yes || []).filter((y) => items.includes(y))) {
        const phrase = `${x[0].toUpperCase()}${x.slice(1)} — это ${one}.`;
        const r = (await helper('rita', { text: phrase, session: `${RUN}-teach` })).reply || '';
        live('Рита', `Запоминаю: «${phrase}» → ${r}`, 'check'); log('taught.jsonl', { missing: m, phrase, reply: r }); taught++;
      }
    }
  }
  state.taught += taught; save();
  return taught;
}

/** Проверить вариант: решить; не хватает знания — научиться и решить снова. → итог */
async function check(q, expect, src, topic, sid) {
  let s = await solve(q, expect, sid);
  if (s.verdict === 'missing' && (await teach(s.missing))) { const again = await solve(q, expect, `${sid}-2`); again.taughtFirst = true; s = again; }
  if (s.verdict === 'ok') state.solved++;
  else if (s.verdict === 'wrong') { state.wrong++; log('wrong.jsonl', { topic, src, q, expect, reply: s.reply }); }
  else { state.unclear++; log('gaps.jsonl', { topic, src, q, expect, reply: s.reply, verdict: s.verdict }); }
  live('итог', `${s.verdict === 'ok' ? 'верно' : s.verdict === 'wrong' ? `неверно (ждали ${expect})` : s.verdict === 'missing' ? 'не хватает знания' : 'не поняла'}: «${q}» → ${s.reply}`, s.verdict === 'ok' ? 'ok' : 'review', topic);
  save();
  return s.verdict === 'ok';
}

async function lesson(topic, cycle) {
  state.topic = topic.name; save();
  live('система', `Математика, цикл ${cycle}: тема «${topic.name}»`, 'topic', topic.name);
  let ok = 0, all = 0;
  // 1. Плотная тренировка по видам темы.
  for (const k of KINDS.filter((x) => x.topic === topic.name)) {
    for (const [i, v] of variants(k, DRILL, cycle * 101 + i0(k)).entries()) {
      if (stopped()) return null;
      all++; if (await check(v.q, v.a, `вид ${k.id}`, topic.name, `${RUN}-${k.id}-${i}`)) ok++;
    }
  }
  // 2. Задачи Алисы — шаблоны своими словами.
  const t = await askJson(`Придумай ${TASKS} разные задачи ${topic.ask}. Каждая задача — шаблон: в тексте вместо чисел переменные в фигурных скобках, например {a}.
vars — пределы каждой переменной [наименьшее, наибольшее]; предел может быть именем другой переменной, если число не должно её превышать.
formula — как получить ответ из переменных: только переменные, числа, + - * / и скобки.
example — пример: значения переменных и answer — верный ответ для них.
Ответ — целое неотрицательное число. Пример: {"tasks": [{"text": "У Саши было {a} марок. Он подарил другу {b} марки. Сколько марок осталось у Саши?", "vars": {"a": [5, 30], "b": [1, "a"]}, "formula": "a - b", "example": {"a": 10, "b": 4, "answer": 6}}]}`,
  TEMPLATES, 900);
  for (const [n, tpl] of (t?.tasks || []).entries()) {
    if (stopped()) return null;
    // Сверка Алисы с собой: пример по формуле.
    const ex = tpl.example || {};
    const exp = calc(tpl.formula, ex);
    if (exp === null || !Number.isFinite(ex.answer) || Math.abs(exp - ex.answer) > 1e-9) { state.rejected++; log('rejected.jsonl', { topic: topic.name, tpl, why: 'пример не сходится с формулой' }); live('Рита', `Шаблон отброшен: пример не сходится с формулой (${tpl.formula})`, 'skip', topic.name); continue; }
    state.templates++; log('templates.jsonl', { topic: topic.name, tpl }); save();
    const r = rng(cycle * 997 + n * 31 + tpl.text.length);
    let made = 0;
    for (let tries = 0; made < PER && tries < PER * 5; tries++) {
      const v = fill(tpl, r); if (!v) continue;
      made++; all++;
      if (await check(v.q, v.a, `Алиса: ${tpl.formula}`, topic.name, `${RUN}-a${n}-${made}`)) ok++;
    }
    if (!made) { state.rejected++; log('rejected.jsonl', { topic: topic.name, tpl, why: 'вариантов не получилось (пределы или формула)' }); }
  }
  const share = all ? Math.round((100 * ok) / all) : null;
  state.topics[topic.name] = { cycle, ok, all, share, at: new Date().toISOString() }; save();
  live('итог', `Тема «${topic.name}»: верно ${ok} из ${all}${share !== null ? ` (${share}%)` : ''}`, share === 100 ? 'ok' : 'review', topic.name);
  return share;
}
const i0 = (k) => [...k.id].reduce((h, c) => h + c.charCodeAt(0), 0);

try { rmSync(path.join(DIR, 'stop')); } catch {}
live('система', 'Курс математики начат: тренировка по видам задач, задачи Алисы, знания картины мира', 'topic');
for (let n = 0; (CYCLES === 0 || n < CYCLES) && !stopped(); n++) {
  state.cycle++; save();
  // Темы с ошибками прошлого цикла — первыми.
  const order = [...TOPICS].sort((a, b) => (state.topics[a.name]?.share ?? 0) - (state.topics[b.name]?.share ?? 0));
  for (const topic of order) { if (stopped()) break; await lesson(topic, state.cycle); }
}
state.status = stopped() ? 'stopped' : 'done'; state.topic = null; save();
helper.close();
live('система', `Курс математики ${stopped() ? 'остановлен' : 'закончен'}: верно ${state.solved}, неверно ${state.wrong}, не поняла ${state.unclear}, выучено ${state.taught}`, 'topic');
console.log(`Математика: верно ${state.solved}, неверно ${state.wrong}, не поняла ${state.unclear}, выучено ${state.taught}, шаблонов ${state.templates}, отброшено ${state.rejected}`);
