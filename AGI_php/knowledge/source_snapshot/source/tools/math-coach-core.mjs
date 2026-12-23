// Тренер математики — чистая часть (Rita/docs/32-MATH-COACH.md, D-237p): оценка ответа, ящики Лейтнера по видам задач,
// план попыток, отчёт. Без обращений к Рите и к диску: Rita/tools/math-coach.mjs подключает её к мозгу, а тесты
// проверяют отсюда всё, что можно проверить без PHP.
import { answerOf } from './math-gen.mjs';

/** Размер окна последних попыток вида, по которому судим об усвоении. */
export const WINDOW = 20;
/** Сколько попыток нужно, чтобы вид считался измеренным. */
export const MIN_ATTEMPTS = 10;
/** Через сколько циклов проверять вид из ящика 1…4: чем лучше усвоен, тем реже, но не забывается совсем. */
export const BOX_EVERY = [1, 1, 2, 4, 8];
export const MASTERED = 0.95;
export const WEAK = 0.8;

/**
 * Оценка ответа Риты на задачу с известным верным числом.
 * ok — число сошлось; wrong — число другое; unclear — числа нет или «не поняла»; missing — не хватает знания картины мира.
 */
export function judge(reply, expect) {
  const text = String(reply ?? '');
  if (/^Мне не хватает знания: /u.test(text)) return { verdict: 'missing', got: null, missing: text.replace(/^Мне не хватает знания: /u, '').replace(/\.$/u, '') };
  const got = answerOf(text);
  if (got === null || /не поняла|скажи иначе/iu.test(text)) return { verdict: 'unclear', got };
  return { verdict: Math.abs(got - expect) < 1e-9 ? 'ok' : 'wrong', got };
}

/** Новое состояние вида: ящик 1, пустое окно. */
export const freshKind = () => ({ box: 1, window: [], attempts: 0, ok: 0, lastCycle: 0 });

/** Доля верных в окне; null — попыток меньше MIN_ATTEMPTS (вид не измерен). */
export function mastery(k) {
  if (!k || k.window.length < MIN_ATTEMPTS) return null;
  return k.window.reduce((s, x) => s + x, 0) / k.window.length;
}

/** Учесть результаты занятия (массив 0/1) в состоянии вида; ящик меняется только после измерения. */
export function record(k, results, cycle) {
  const next = { ...k, window: [...k.window, ...results].slice(-WINDOW), attempts: k.attempts + results.length, ok: k.ok + results.reduce((s, x) => s + x, 0), lastCycle: cycle };
  const m = mastery(next);
  if (m !== null) next.box = m >= MASTERED ? Math.min(4, next.box + 1) : m < WEAK ? 1 : next.box;
  return next;
}

/** Нужно ли заниматься видом в этом цикле: ящик задаёт частоту; неизмеренный вид — всегда. */
export function due(k, cycle) {
  if (!k || mastery(k) === null) return true;
  return (cycle - k.lastCycle) >= BOX_EVERY[k.box];
}

/**
 * План цикла: сколько попыток на каждый вид из тех, до которых дошла очередь. Бюджет делится по слабости:
 * вес = 1 − усвоение + 0,15 (неизмеренный вид — как совсем слабый); усвоенному достаётся не меньше 2 попыток — следить за забыванием.
 */
export function plan(state, kindIds, budget, cycle) {
  const rows = kindIds.filter((id) => due(state[id], cycle)).map((id) => {
    const m = mastery(state[id]);
    return { id, w: (m === null ? 1 : 1 - m) + 0.15 };
  });
  const total = rows.reduce((s, r) => s + r.w, 0) || 1;
  return rows.map((r) => ({ id: r.id, n: Math.max(2, Math.round((budget * r.w) / total)) }));
}

/** Закончено ли обучение: каждый вид измерен и усвоен. */
export const allMastered = (state, kindIds) => kindIds.every((id) => { const m = mastery(state[id]); return m !== null && m >= MASTERED; });

/** Зерно задачи: тот же вид, цикл и номер — та же задача (повторяемость и повтор неудач). */
export function seedOf(kindId, cycle, i) {
  let h = 2166136261;
  for (const c of `${kindId}|${cycle}|${i}`) h = Math.imul(h ^ c.charCodeAt(0), 16777619) >>> 0;
  return (h % 1000003) + 1;
}

/** Сводка по видам из результатов диагностики: [{id, topic, all, ok, share, wrong, unclear, missing}], слабые — первыми. */
export function summarize(rows, topicOf) {
  const by = new Map();
  for (const r of rows) {
    const s = by.get(r.kind) ?? { id: r.kind, topic: topicOf(r.kind), all: 0, ok: 0, wrong: 0, unclear: 0, missing: 0 };
    s.all++; s[r.verdict]++;
    by.set(r.kind, s);
  }
  return [...by.values()].map((s) => ({ ...s, share: s.all ? s.ok / s.all : 0 })).sort((a, b) => a.share - b.share || a.id.localeCompare(b.id));
}

/** Отчёт текстом для человека и агента: таблица видов, что делать дальше. */
export function reportText(summary, meta = {}) {
  const pct = (x) => `${Math.round(x * 100)}%`;
  const lines = [`# Тренер математики${meta.title ? ` — ${meta.title}` : ''}`, ''];
  const all = summary.reduce((s, x) => s + x.all, 0), ok = summary.reduce((s, x) => s + x.ok, 0);
  lines.push(`Верно ${ok} из ${all} (${all ? pct(ok / all) : '—'}).`, '', '| Вид | Тема | Верно | Неверно | Не поняла | Не хватает знания |', '| --- | --- | --- | --- | --- | --- |');
  for (const s of summary) lines.push(`| ${s.id} | ${s.topic} | ${s.ok}/${s.all} (${pct(s.share)}) | ${s.wrong} | ${s.unclear} | ${s.missing} |`);
  const weak = summary.filter((s) => s.share < MASTERED);
  lines.push('', weak.length ? `Слабые виды (ниже ${pct(MASTERED)}): ${weak.map((s) => s.id).join(', ')}.` : 'Слабых видов нет.');
  if (weak.some((s) => s.unclear)) lines.push('«Не поняла» — Рита не разобрала формулировку: чинится словарём и правилами разбора, не тренировкой.');
  if (weak.some((s) => s.wrong)) lines.push('«Неверно» — Рита поняла, но посчитала не так: ошибка в вычислении или в смысле действия.');
  if (weak.some((s) => s.missing)) lines.push('«Не хватает знания» — нужен учитель: Алиса (`alice-math.mjs`) выучит факты картины мира.');
  return lines.join('\n');
}
