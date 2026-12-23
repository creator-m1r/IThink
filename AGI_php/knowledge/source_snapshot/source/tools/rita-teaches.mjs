// Рита учит Алису (Rita/docs/25-READING.md, раздел 14; D-230l): Рита учится обучать, Алиса — ученица и оценщица.
// Урок на тему (понятие картины мира, fill-helper teach_topics):
//   1. Рита готовит урок своим мышлением — отвечает себе на вопросы учителя («Что такое X?», «Из чего состоит X?», «Для
//      чего нужен X?», «Где находится X?», «Что умеет X?»); ответы «не знаю» в урок не идут — это пробелы (журнал слабых
//      мест, вид «пропуск»);
//   2. Рита проверяет ученицу: вопрос по уроку с ответом из своей памяти; ответ Алисы сверяется по словам ответа Риты;
//   3. Алиса оценивает преподавание строгим JSON: верность, полнота, ясность (1–5), ошибки урока, упущенное важное, вопрос
//      ученика;
//   4. Рита отвечает на вопрос ученика, Алиса оценивает ответ (1–5);
//   5. Рита учится: ошибки — самоизученное в уроке получает замечание, базовое — в журнал («нелепость»); упущенное —
//      незнакомые понятия в очередь изучения (fill/queue.txt); вопрос без ответа — в журнал («пропуск»). Тема с оценкой
//      ниже 4 возвращается через несколько уроков — видно, научилась ли Рита объяснять её лучше.
// Итоги — teach/state.json (средние оценки, по темам, ход по урокам), лента — /alice. Остановка — файл teach/stop.
//
//   node Rita/tools/rita-teaches.mjs [--model=alice] [--db=Rita/var/lab/brain.sqlite] [--lessons=0 — без конца]
import { appendFileSync, existsSync, mkdirSync, readFileSync, writeFileSync, rmSync } from 'node:fs';
import path from 'node:path';
import { fillHelper } from './fill-client.mjs';

const arg = (k, d) => { const a = process.argv.find((x) => x.startsWith(`--${k}=`)); return a ? a.slice(k.length + 3) : d; };
const MODEL = arg('model', 'alice');
const DB = arg('db', 'Rita/var/lab/brain.sqlite');
const LESSONS = Number(arg('lessons', 0));
const OLLAMA = process.env.OLLAMA_HOST || 'http://127.0.0.1:11434';
const LAB = path.dirname(DB);
const DIR = path.join(LAB, 'teach');
const FILL = path.join(LAB, 'fill');
const LIVE = path.join(FILL, 'live.jsonl');
const QUEUE = path.join(FILL, 'queue.txt');
const RUN = `teach-${new Date().toISOString().replace(/[:.]/g, '-').slice(0, 19)}`;
mkdirSync(DIR, { recursive: true }); mkdirSync(FILL, { recursive: true });
const env = { ...process.env, RITA_MEMORY_DIR: process.env.RITA_MEMORY_DIR || path.join(LAB, 'memory') };
const helper = fillHelper(DB, env);
const stopped = () => existsSync(path.join(DIR, 'stop'));
const live = (concept, who, text, kind = 'say') => appendFileSync(LIVE, JSON.stringify({ at: new Date().toISOString(), run: RUN, concept: `урок: ${concept}`, who, kind, text: String(text) }) + '\n');
const prev = (() => { try { return JSON.parse(readFileSync(path.join(DIR, 'state.json'), 'utf8')); } catch { return {}; } })();
const state = { run: RUN, status: 'running', lessons: prev.lessons || 0, sum: prev.sum || { correct: 0, complete: 0, clear: 0, answer: 0 }, quiz: prev.quiz || { ok: 0, all: 0 },
  topics: prev.topics || {}, retry: prev.retry || [], learned: prev.learned || { queued: 0, flagged: 0, gaps: 0 }, history: prev.history || [], pid: process.pid };
const save = () => writeFileSync(path.join(DIR, 'state.json'), JSON.stringify({ ...state, avg: avg(), updated: new Date().toISOString() }));
const avg = () => { const n = state.lessons || 1; const r = (x) => Math.round((10 * x) / n) / 10; return { correct: r(state.sum.correct), complete: r(state.sum.complete), clear: r(state.sum.clear), answer: r(state.sum.answer) }; };

const SYSTEM = 'Ты — Алиса, ученица и строгий оценщик. Рита — думающая машина, она учится преподавать. Оценивай честно по смыслу; отвечай только JSON по заданной схеме, по-русски.';

async function askJson(prompt, schema, maxTokens = 400) {
  for (let i = 0; i < 20 && !stopped(); i++) {
    try {
      const r = await fetch(`${OLLAMA}/api/chat`, { method: 'POST', signal: AbortSignal.timeout(900000), body: JSON.stringify({ model: MODEL, stream: false, format: schema,
        options: { temperature: 0.3, num_ctx: 4096, num_predict: maxTokens }, messages: [{ role: 'system', content: SYSTEM }, { role: 'user', content: prompt }] }) }).then((x) => x.json());
      if (r.error) throw new Error(r.error);
      try { return JSON.parse(String(r.message?.content || '').trim()); } catch { return null; }
    } catch { await new Promise((ok) => setTimeout(ok, Math.min(60000, 3000 * (i + 1)))); }
  }
  return null;
}
const score = { type: 'integer', minimum: 1, maximum: 5 };
const RATE = { type: 'object', required: ['correct', 'complete', 'clear', 'errors', 'missing', 'question'], properties: { correct: score, complete: score, clear: score,
  errors: { type: 'array', maxItems: 4, items: { type: 'string' } }, missing: { type: 'array', maxItems: 4, items: { type: 'string' } }, question: { type: 'string' } } };

/** Вопросы учителя к себе: аспекты урока. Пустой ответ, «не знаю», «не поняла» — пробел. */
const ASPECTS = [['что это', (x) => `Что такое ${x}?`], ['строение', (x) => `Из чего состоит ${x}?`], ['назначение', (x) => `Для чего нужен ${x}?`],
  ['место', (x) => `Где находится ${x}?`], ['умения', (x) => `Что умеет ${x}?`]];
const blank = (r) => !r || /не знаю|не поняла|скажи иначе|пока не знаю|не могу сказать|этого пока не знаю/iu.test(r);
// Хвост-предложение продолжить разговор («Рассказать, из чего он состоит?») в урок не идёт.
const clean = (r) => String(r).replace(/\s*Рассказать[^.?!]*\?$/u, '').replace(/\s*Хочешь[^.?!]*[.?!]$/u, '').trim();

async function lesson(topic) {
  const sid = `${RUN}-${topic.name}`;
  live(topic.name, 'система', `Рита ведёт урок: «${topic.name}»`, 'topic');
  // 1. Урок — ответы Риты самой себе.
  const parts = []; const gaps = [];
  for (const [aspect, q] of ASPECTS) {
    if (stopped()) return null;
    const reply = clean((await helper('rita', { text: q(topic.name), session: sid })).reply || '');
    if (blank(reply)) { gaps.push(aspect); continue; }
    if (!parts.includes(reply)) parts.push(reply);
  }
  if (!parts.length) { live(topic.name, 'Рита', 'Мне нечего рассказать об этом — пропускаю тему.', 'skip'); return null; }
  // Повторяющиеся предложения (одно и то же из разных ответов) — один раз.
  const text = [...new Set(parts.join(' ').split(/(?<=[.!?])\s+/u))].join(' ');
  live(topic.name, 'Рита', `Урок: ${text}`, 'say');
  if (gaps.length) {
    await helper('weak_save', { source: 'rita-teaches', items: gaps.map((g) => ({ kind: 'пропуск', example: `${topic.name}: ${g}`, note: 'Рите нечего сказать в уроке', concept: topic.id })) });
    state.learned.gaps += gaps.length;
  }
  // 2. Проверка ученицы: вопрос о строении или назначении — ответ Риты как ключ.
  const keyQ = ASPECTS.find(([a]) => a === 'строение' && !gaps.includes(a)) || ASPECTS.find(([a]) => a === 'назначение' && !gaps.includes(a));
  let quiz = null;
  if (keyQ) {
    const key = clean((await helper('rita', { text: keyQ[1](topic.name), session: `${sid}-key` })).reply || '');
    const a = await askJson(`Ты — ученица. Рита провела урок:\n«${text}»\nОтветь на вопрос по уроку одним коротким предложением: «${keyQ[1](topic.name)}» Ответ: {"answer": "…"}`,
      { type: 'object', required: ['answer'], properties: { answer: { type: 'string' } } }, 80);
    const words = (s) => new Set(String(s).toLowerCase().match(/[а-яё]{4,}/gu) || []);
    // Сравнение по основе (первые четыре буквы): «звонков» и «звонить», «общения» и «общаться» — одно.
    const stem = (w) => w.slice(0, 4);
    const kw = [...new Set([...words(key)].filter((w) => !words(`${topic.name} состоит нужен нужна нужно используют чтобы умеет делают`).has(w)).map(stem))];
    const got = new Set([...words(a?.answer || '')].map(stem));
    const hit = kw.filter((w) => got.has(w)).length;
    quiz = { q: keyQ[1](topic.name), key, answer: a?.answer || '', ok: kw.length ? hit / kw.length >= 0.5 : false };
    state.quiz.all++; if (quiz.ok) state.quiz.ok++;
    live(topic.name, 'Рита', `Проверяю ученицу: «${quiz.q}» — Алиса: «${quiz.answer}» — ${quiz.ok ? 'верно, урок понят' : `не совсем: по уроку — ${key}`}`, quiz.ok ? 'ok' : 'review');
  }
  // 3. Оценка преподавания.
  const r = await askJson(`Рита провела урок на тему «${topic.name}»:\n«${text}»\nОцени урок от 1 до 5: correct — всё ли верно, complete — хватает ли главного о теме, clear — понятно ли изложено.
errors — неверные утверждения из урока (дословно, если есть), missing — важное о теме, чего в уроке нет (по одному понятию или факту), question — твой вопрос ученика к Рите по теме.`, RATE, 400);
  if (!r) return null;
  live(topic.name, 'Алиса', `Оценка: верно ${r.correct}, полно ${r.complete}, ясно ${r.clear}.${r.errors.length ? ` Ошибки: ${r.errors.join('; ')}.` : ''}${r.missing.length ? ` Не хватает: ${r.missing.join('; ')}.` : ''} Вопрос: ${r.question}`, Math.min(r.correct, r.complete, r.clear) >= 4 ? 'ok' : 'review');
  // 4. Ответ на вопрос ученика.
  const ans = clean((await helper('rita', { text: r.question, session: `${sid}-q` })).reply || '');
  const ar = await askJson(`На уроке «${topic.name}» ученица спросила: «${r.question}». Рита ответила: «${ans}». Оцени ответ от 1 до 5 (5 — точно и по делу, 1 — не ответила или неверно). Ответ: {"score": число, "why": "коротко"}`,
    { type: 'object', required: ['score', 'why'], properties: { score, why: { type: 'string' } } }, 100);
  live(topic.name, 'Рита', `Отвечаю ученице: ${ans || '(молчу)'}`, 'say');
  live(topic.name, 'Алиса', `Ответ: ${ar?.score ?? '?'} из 5 — ${ar?.why ?? ''}`, (ar?.score ?? 0) >= 4 ? 'ok' : 'review');
  // 5. Рита учится на оценке.
  if (blank(ans) || (ar?.score ?? 0) <= 2) {
    await helper('weak_save', { source: 'rita-teaches', items: [{ kind: 'пропуск', example: r.question, note: `ученица спросила, Рита не ответила: ${ans}`, concept: topic.id }] });
    state.learned.gaps++;
  }
  // Упущенное — незнакомые понятия в очередь изучения.
  const missNames = r.missing.flatMap((m) => String(m).toLowerCase().split(/[,;]| и /u)).map((x) => x.replace(/[«»".:!?()]/g, '').trim()).filter((x) => x && x.split(' ').length <= 2);   // понятие — одно-два слова, не фраза
  const fresh = missNames.length ? (await helper('filter', { names: missNames })).new : [];
  if (fresh.length) { appendFileSync(QUEUE, fresh.join('\n') + '\n'); state.learned.queued += fresh.length; live(topic.name, 'Рита', `Изучу, чего не хватило в уроке: ${fresh.join(', ')}`, 'plan'); }
  // Ошибки: связь темы с понятием, названным в ошибке, — самоизученная получает замечание (второе — извлечение, как в
  // проверке), базовая — в журнал слабых мест на решение человека.
  for (const e of r.errors) {
    for (const { id: o } of await helper('nouns', { text: e, self: topic.id })) {
      for (const x of await helper('rels_between', { subj: topic.id, obj: o })) {
        if (x.rel === 'is_a' && x.status === 'kb') continue;
        if (['self', 'confirmed'].includes(x.status)) { await helper('flag', { item: `rel:${x.subj}|${x.rel}|${x.obj}`, reason: `Алиса-ученица: неверно в уроке — ${e}`, by: 'auto:alice-student' }); state.learned.flagged++; }
        else await helper('weak_save', { source: 'rita-teaches', items: [{ kind: 'нелепость', example: `${x.subj} ${x.rel} ${x.obj}`, note: `Алиса-ученица: неверно в уроке — ${e}`, concept: topic.id }] });
      }
    }
  }
  const res = { topic: topic.name, at: new Date().toISOString(), correct: r.correct, complete: r.complete, clear: r.clear, answer: ar?.score ?? 0, quiz: quiz?.ok ?? null, gaps: gaps.length };
  state.lessons++; for (const k of ['correct', 'complete', 'clear']) state.sum[k] += r[k]; state.sum.answer += res.answer;
  const before = state.topics[topic.name];
  state.topics[topic.name] = { ...res, tries: (before?.tries || 0) + 1, prev: before ? Math.min(before.correct, before.complete, before.clear) : null };
  if (Math.min(r.correct, r.complete, r.clear) < 4) state.retry.push({ name: topic.name, id: topic.id, after: state.lessons + 5 });
  state.history = [...state.history, res].slice(-200);
  save();
  if (before) live(topic.name, 'итог', `Повторный урок: было ${state.topics[topic.name].prev}, стало ${Math.min(r.correct, r.complete, r.clear)} (наименьшая из оценок)`, 'topic');
  return res;
}

try { rmSync(path.join(DIR, 'stop')); } catch {}
live('начало', 'система', 'Рита учит Алису: урок, проверка ученицы, оценка преподавания, вопрос ученика', 'topic');
for (let n = 0; (LESSONS === 0 || n < LESSONS) && !stopped(); n++) {
  // Слабо оценённая тема — снова, когда пришёл её черёд; иначе — новая.
  const due = state.retry.findIndex((x) => x.after <= state.lessons);
  let topic = due >= 0 ? state.retry.splice(due, 1)[0] : null;
  if (!topic) topic = (await helper('teach_topics', { limit: 1, exclude: Object.keys(state.topics) }))[0];
  if (!topic) { await new Promise((ok) => setTimeout(ok, 60000)); continue; }
  try { await lesson(topic); } catch (e) { live(topic.name, 'система', `Урок сорвался: ${String(e.message || e).slice(0, 150)}`, 'topic'); await new Promise((ok) => setTimeout(ok, 10000)); }
}
state.status = stopped() ? 'stopped' : 'done'; save();
helper.close();
console.log(`Уроков ${state.lessons}; средние: ${JSON.stringify(avg())}; ученица поняла ${state.quiz.ok} из ${state.quiz.all}`);
