#!/usr/bin/env node
/**
 * Прогон Риты со слабой моделью — база проблем для дообучения. Локальная модель (по умолчанию Qwen3 4B Instruct
 * через Ollama) сама придумывает запросы человека и сама же рассуждает по ним; Рита превращает замысел в точные
 * команды, ядро B-Rep строит. Всё, что Рита не поняла или ядро не приняло, пишется в журнал: это и есть опыт, по
 * которому дописываются словарь, веса, примеры и язык RCL (docs/ai-cad/autonomous/16-RITA.md, «Прогон со слабой моделью»).
 *
 *   node Rita/tools/stress.mjs                       — 20 запросов, модель qwen3:4b-instruct на 127.0.0.1:11435
 *   node Rita/tools/stress.mjs -n 50 --model qwen3:8b --host http://127.0.0.1:11434
 *   node Rita/tools/stress.mjs --requests file.txt   — свои запросы (по одному в строке) вместо придуманных
 *   node Rita/tools/stress.mjs --report storage/rita-stress/<файл>.jsonl — только сводка по готовому журналу
 *
 * Журнал — storage/rita-stress/<время>.jsonl: по строке на запрос (запрос, ответы модели, шаги со статусом и
 * причиной, непонятые строки, время, число тел); в конце — сводка: что чаще всего не понято и почему снято.
 */
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { createRita } from '../../Rita/js/rita.mjs';
import { planWithRita, unclearLines } from '../../Rita/js/rita-pipeline.mjs';
import { kernelOperations } from '../../assets/js/cad/cad-doc.mjs';
import { aiDocument } from '../../assets/js/cad/cad-ai-document.mjs';
import { useLibrary } from '../../Rita/js/rita-library.mjs';
import * as libCore from '../../assets/js/cad/library/lib-core.mjs';
import { loadSnapshot } from './eval.mjs';

useLibrary(libCore); // изделия библиотеки (part) — как в редакторе
const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..', '..');

/** Области техники для придумывания запросов: модель пишет по каждой свои, чтобы запросы не повторялись. */
export const TOPICS = Object.freeze([
  'мебель и стеллажи', 'кронштейны и крепления', 'корпуса приборов и электроники', 'детали станков',
  'фланцы, втулки и валы', 'рамы и опоры оборудования', 'оснастка и приспособления', 'бытовые предметы',
  'кухонное и пищевое оборудование', 'садовые и уличные конструкции', 'детали роботов', 'держатели и подставки',
]);

/** Подсказка модели-«человеку»: короткие разные запросы, как пишут люди, с размерами и без. */
export function requestPrompt(topic, n, avoid = []) {
  return `Ты — пользователь САПР. Придумай ${n} разных коротких запросов к ИИ-конструктору на тему «${topic}». ` +
    'Пиши как обычный человек: иногда с размерами в мм, иногда без, иногда с отверстиями, скруглениями, цветом. ' +
    'Одна строка — один запрос, без нумерации и пояснений.' +
    (avoid.length ? `\nНе повторяй уже придуманные: ${avoid.slice(-25).join('; ')}` : '');
}

const lines = (s) => String(s ?? '').split('\n').map((l) => l.replace(/^\s*(\d+[.)]|[-*•])\s*/, '').trim()).filter((l) => l.length > 6);

/** Чат с моделью Ollama → ask({ system, messages }) для planWithRita. */
export function ollamaAsk({ host, model, fetchImpl = fetch, temperature = 0.4, timeoutMs = 90000, onCall = () => {} }) {
  return async ({ system, messages }) => {
    const t0 = Date.now();
    // Зависший ответ движка не держит весь прогон: запрос отменяется, запись получает ошибку.
    const res = await fetchImpl(`${host}/api/chat`, {
      method: 'POST', headers: { 'content-type': 'application/json' }, signal: AbortSignal.timeout(timeoutMs),
      body: JSON.stringify({ model, stream: false, think: false, options: { temperature, num_ctx: 8192 },
        messages: [...(system ? [{ role: 'system', content: system }] : []), ...messages] }),
    });
    if (!res.ok) throw new Error(`Ollama ${res.status}: ${(await res.text()).slice(0, 200)}`);
    const j = await res.json();
    onCall({ ms: Date.now() - t0, tokens: j.eval_count ?? 0 });
    return j.message?.content ?? '';
  };
}

const prepare = (ops) => { const k = kernelOperations(aiDocument(ops)); if (!k.ok) throw new Error(k.error); return k.resolved; };

/** Один запрос через Риту → запись журнала. */
export async function runOne(text, { rita, ask }) {
  const t0 = Date.now();
  const rec = { at: new Date().toISOString(), request: text };
  try {
    const r = await planWithRita(text, ask, { rita, prepare, current: { operations: [], bodies: [] }, repairs: 1 });
    Object.assign(rec, {
      ok: true, mode: r.rita.mode, attempts: r.attempts, solids: r.model?.solids?.size ?? 0, reasoner: r.rita.reasoner,
      product: r.rita.product ?? null, engineering: r.rita.engineering ?? [],
      steps: r.rita.steps.map((s) => ({ text: s.text, rcl: s.rcl, status: s.status, reason: s.reason })),
      unclear: r.rita.reasoner.length ? unclearLines(r.rita.reasoner.at(-1), [], rita).map((x) => ({ text: x.text, why: x.instructions })) : [],
    });
  } catch (err) {
    Object.assign(rec, { ok: false, error: err.message, reasoner: err.rita?.reasoner ?? [], steps: err.rita?.steps ?? [] });
  }
  // Что в ответах модели осталось без команды — по каждой строке: незнакомые слова и числа без места.
  rec.misses = [];
  for (const reply of rec.reasoner ?? []) {
    for (const line of lines(reply)) {
      const u = rita.sort(line);
      if (!u.commands.length || u.unknown.length || u.unusedValues.length) rec.misses.push({ line, commands: u.commands.length, unknown: u.unknown, unused: u.unusedValues.map((v) => v.text) });
    }
  }
  rec.ms = Date.now() - t0;
  return rec;
}

/** Сводка журнала: доля построенного, частые непонятые слова, причины снятия, строки без команды. */
export function summarize(records) {
  const count = (arr) => [...arr.reduce((m, k) => m.set(k, (m.get(k) ?? 0) + 1), new Map())].sort((a, b) => b[1] - a[1]);
  const steps = records.flatMap((r) => r.steps ?? []);
  return {
    requests: records.length,
    built: records.filter((r) => r.ok && r.solids > 0).length,
    failed: records.filter((r) => !r.ok).length,
    own: records.filter((r) => r.mode === 'rita').length,
    steps: steps.length,
    dropped: steps.filter((s) => s.status === 'dropped').length,
    avgMs: Math.round(records.reduce((a, r) => a + (r.ms ?? 0), 0) / Math.max(1, records.length)),
    products: records.filter((r) => r.product).length,
    engineered: records.filter((r) => r.engineering?.length).length,
    engineering: count(records.flatMap((r) => r.engineering ?? []).map((n) => n.replace(/«[^»]+»/g, '«…»').replace(/\d+(\.\d+)?/g, '#'))).slice(0, 12),
    unknownWords: count(records.flatMap((r) => (r.misses ?? []).flatMap((m) => m.unknown))).slice(0, 40),
    dropReasons: count(steps.filter((s) => s.reason).map((s) => s.reason.replace(/\d+(\.\d+)?/g, '#'))).slice(0, 20),
    noCommand: records.flatMap((r) => (r.misses ?? []).filter((m) => !m.commands).map((m) => m.line)).slice(0, 40),
    errors: count(records.filter((r) => !r.ok).map((r) => r.error.replace(/\d+(\.\d+)?/g, '#'))).slice(0, 10),
  };
}

function args(argv) {
  const o = { n: 20, model: 'qwen3:4b-instruct', host: 'http://127.0.0.1:11435', requests: null, report: null };
  for (let i = 0; i < argv.length; i++) {
    const a = argv[i];
    if (a === '-n') o.n = Number(argv[++i]);
    else if (a === '--model') o.model = argv[++i];
    else if (a === '--host') o.host = argv[++i];
    else if (a === '--requests') o.requests = argv[++i];
    else if (a === '--report') o.report = argv[++i];
  }
  return o;
}

/** Генерация партии запросов с повтором при таймауте/сбое движка (зависший ответ не валит прогон). */
async function safeGenerate(human, topic, n, avoid) {
  for (let attempt = 1; attempt <= 3; attempt++) {
    try {
      const out = lines(await human({ messages: [{ role: 'user', content: requestPrompt(topic, n, avoid) }] }));
      if (out.length) return out;
    } catch (err) { console.error(`генерация «${topic}» (попытка ${attempt}): ${err?.message ?? err}`); }
    await new Promise((r) => setTimeout(r, 500 * attempt));
  }
  return [];
}

/** Запасной список, если модель недоступна: разнообразные запросы по темам. */
const FALLBACK_REQUESTS = [
  'Плита 200×150×12 с 4 отверстиями Ø9 по углам с отступом 15', 'Кронштейн Г-образный: плита 120×80×8, стойка 80×80×8, 4 отверстия Ø6',
  'Корпус 150×100×60, стенка 3, открытый сверху', 'Фланец Ø120 толщиной 10, 6 отверстий Ø9 по окружности Ø95',
  'Вал ступенчатый Ø30×60, Ø20×80', 'Стойка Ø40 высотой 400 на плите 150×150×10', 'Стеллаж 900×300×1800 с 5 полками',
  'Тумба 400×400×600 с дверцей', 'Рама 800×600 из бруса 40×40 с двумя перекладинами', 'Скамья 1000×350 высотой 450 с ножками 40×40',
  'Подставка для планшета: основание 200×150×8, наклон 60°', 'Шкив Ø120 толщиной 30, ручей, отверстие Ø20',
  'Зубчатое колесо модуль 2, 30 зубьев, ширина 15, отверстие Ø12', 'Кольцо наружным Ø100, внутренним Ø80, высотой 15',
  'Конвейер 2000×500 с роликами шагом 150', 'Электрощит 600×800×250, дверца, монтажная панель', 'Мыльница 120×90×30 с углублением 10',
  'Ключница 200×150×20 с 5 крючками', 'Держатель фильтра: кольцо Ø120/Ø100 на плите 150×150×10, 3 стойки h80',
  'Кашпо Ø160 высотой 180 со стенкой 3', 'Скворечник 200×200×300 с летком Ø50', 'Уголок 100×100×10 длиной 500 с 2 отверстиями Ø10',
  'Труба 40×40×3 длиной 1000 со скруглением рёбeр r3', 'Опора регулируемая: плита 60×60×8, шпилька M10 h100',
];

if (process.argv[1] === fileURLToPath(import.meta.url)) {
  const o = args(process.argv.slice(2));
  if (o.report) {
    const recs = fs.readFileSync(o.report, 'utf8').split('\n').filter(Boolean).map((l) => JSON.parse(l)).filter((r) => r.request);
    console.log(JSON.stringify(summarize(recs), null, 1));
    process.exit(0);
  }
  const rita = createRita(loadSnapshot());
  const calls = [];
  const ask = ollamaAsk({ host: o.host, model: o.model, onCall: (c) => calls.push(c) });
  let requests;
  if (o.requests) requests = lines(fs.readFileSync(o.requests, 'utf8'));
  else {
    // Модель-«человек»: выше температура, мелкими партиями, с повтором при таймауте и антиповтором.
    const human = ollamaAsk({ host: o.host, model: o.model, temperature: 0.95 });
    const BATCH = 15;
    const seen = new Set(); const gen = [];
    const maxCalls = Math.ceil(o.n / BATCH) * 4 + 12; // предохранитель от бесконечного цикла
    const order = [...TOPICS].sort(() => Math.random() - 0.5);
    for (let k = 0; k < maxCalls && gen.length < o.n; k++) {
      const batch = await safeGenerate(human, order[k % order.length], BATCH, gen);
      for (const q of batch) { const key = q.toLowerCase(); if (key.length > 6 && !seen.has(key)) { seen.add(key); gen.push(q); } }
      if (batch.length) console.error(`собрано запросов: ${gen.length}/${o.n}`);
    }
    requests = gen.slice(0, o.n);
    if (!requests.length) { console.error('Модель не дала запросов — беру запасной список.'); requests = FALLBACK_REQUESTS.slice(0, o.n); }
    console.error(`итого запросов: ${requests.length}`);
  }
  const dir = path.join(ROOT, 'storage', 'rita-stress');
  fs.mkdirSync(dir, { recursive: true });
  const file = path.join(dir, `${new Date().toISOString().replace(/[:.]/g, '-')}.jsonl`);
  const recs = [];
  for (const [i, text] of requests.entries()) {
    const rec = await runOne(text, { rita, ask });
    rec.model = o.model;
    recs.push(rec);
    fs.appendFileSync(file, `${JSON.stringify(rec)}\n`);
    const st = rec.steps ?? [];
    console.log(`${i + 1}/${requests.length} ${rec.ok ? '✓' : '✗'} ${rec.mode ?? ''} тел ${rec.solids ?? 0}, снято ${st.filter((s) => s.status === 'dropped').length}/${st.length}, непонято ${rec.misses.length}, ${rec.ms} мс — ${text.slice(0, 80)}`);
  }
  const sum = summarize(recs);
  sum.modelCalls = calls.length;
  sum.modelMs = Math.round(calls.reduce((a, c) => a + c.ms, 0) / Math.max(1, calls.length));
  fs.appendFileSync(file, `${JSON.stringify({ summary: sum })}\n`);
  console.log(JSON.stringify(sum, null, 1));
  console.log(`журнал: ${path.relative(ROOT, file)}`);
}
