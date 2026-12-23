/**
 * Рита — семантическое понимание инженерного текста и осмысленные ответы (аудит §9).
 *
 * Поверх разбора чисел и единиц (rita-requirements.mjs) восстанавливается инженерный смысл:
 *   — намерение реплики: построить / изменить / рассчитать / сравнить / объяснить / обсудить / вопрос;
 *   — модальность и отрицания: «без», «не менее», «не менять», «только если», «кроме», «вместо»;
 *   — жёсткое ограничение vs предпочтение («не шире 600, но желательно около 500»);
 *   — ссылки на сцену и разговор («этот вал», «как раньше», «второй вариант»);
 *   — область чисел: размер изделия ≠ сечение трубы ≠ толщина стенки; масса ≠ нагрузка; мощность ≠ выход;
 *   — противоречия vs явная поправка vs отдельный контрфакт («а если 600?»);
 *   — цеховые синонимы (станина/рама, косынка/усилитель, подушка/опора…).
 *
 *   understand(text, ctx) → { text, intent, statements, constraints, references, contradictions, brief, questions }
 *   brief(u)              — понимание одной фразой (аудит §9.3);
 *   questionsFor(u)       — только критические вопросы, без повторения известного.
 *
 * Модель может предложить структуру; ссылки, числа, единицы и противоречия проверяет программа.
 */
import { parseRequirements, missingRequirements } from './rita-requirements.mjs';

const esc = (s) => String(s).replace(/ё/g, 'е').toLowerCase();
const has = (text, re) => re.test(esc(text));
// Кириллические границы слова (JS `\b` работает только по ASCII).
const B = '(?<![а-яa-z0-9])';
const E = '(?![а-яa-z0-9])';

/** Цеховые и разговорные синонимы → каноническое понятие (аудит §9.2, п.1). */
export const SYNONYMS = Object.freeze({
  станина: 'рама', стан: 'рама', лапа: 'кронштейн', косынка: 'усилитель', подушка: 'опора', подставка: 'опора', царга: 'перекладина',
});

/** @returns каноническое понятие или исходное слово. */
export function canonical(word) {
  return SYNONYMS[esc(word)] ?? word;
}

const INTENTS = [
  ['calculate', /(рассчита|посчитай|проверь на прочность|выдержи|прогиб|напряжен|момент инерции|подбери сечение)/],
  ['compare', /(сравни|что лучше|какой вариант|какая схема лучше|парето)/],
  ['explain', /(объясни|почему|как устроен|расскажи|откуда взял)/],
  ['discuss', /(обсудим|как думаешь|предложи варианты)/],
  ['edit', /(измени|поменяй|исправь|увеличь|уменьши|короче|длиннее|добавь|убери|вместо|оставь|не меняй|сделай такой же)/],
  ['build', /(спроектируй|сделай|построй|создай|нужен|нужна|нужно|надо|изготовь|разработай|сконструируй)/],
];

/** Намерение реплики (аудит §9.2, п.7): вопрос не должен автоматически менять геометрию. */
export function classifyIntent(text) {
  const t = esc(text);
  const isQuestion = /\?\s*$/.test(t) || new RegExp(`^(какой|какая|какое|какие|сколько|что если|а если|почему|зачем|как)${E}`).test(t) || new RegExp(`^а\\s+если${E}`).test(t);
  const isCounterfactual = /(а|что)\s+если/.test(t) && /(вдвое|тяжел|легче|больше|выше|меньше|друг)/.test(t);
  const isCorrection = /не\s+\S+\s*[,.]?\s*а\s+\S+/.test(t) || /вместо\s+\S+\s*[,.]?\s*\S+/.test(t);
  let intent = 'build';
  for (const [name, re] of INTENTS) if (re.test(t)) { intent = name; break; }
  if (isQuestion && intent === 'build') intent = 'discuss';
  return { intent, isQuestion, isCounterfactual, isCorrection };
}

/** Отрицания, условия и модальности → ограничения (аудит §9.2, п.4). */
export function extractConstraints(text) {
  const t = esc(text);
  const out = [];
  const add = (kind, cue, object, value = null, relation = null, hard = true) => out.push({ kind, cue, object, value, relation, hard });
  for (const m of t.matchAll(new RegExp(`${B}без\\s+([а-я]+(?:[а-я ]{0,24}[а-я])?)`, 'g'))) add('forbidden', 'без', m[1].trim());
  for (const m of t.matchAll(/(не\s+(?:более|меньше|менее|больше|выше|ниже|шире|уже|длиннее|короче|тяжелее|легче))\s+(\d+(?:[.,]\d+)?)?\s*(мм|см|м|кг|н|т|%|шт)?/g)) add('bound', m[1], null, m[2] ? Number(m[2].replace(',', '.')) : null, m[1], true);
  for (const m of t.matchAll(/(желательно|по возможности|хорошо бы|около|примерно|приблизительно)\s+(\d+(?:[.,]\d+)?)?/g)) add('preference', m[1], null, m[2] ? Number(m[2].replace(',', '.')) : null, 'около', false);
  if (has(t, /не\s+меняй|оставь|оставь как есть|не трогай|габариты не меняй|размеры не меняй/)) add('fixed', 'не менять', null, null, null, true);
  if (has(t, /только если|лишь при|при условии/)) add('condition', 'только если', null, null, null, true);
  for (const m of t.matchAll(new RegExp(`${B}кроме\\s+([а-я]+(?:[а-я ]{0,24}[а-я])?)`, 'g'))) add('exclusion', 'кроме', m[1].trim());
  for (const m of t.matchAll(/вместо\s+([а-я0-9×x ]{1,30}?)\s+(?:поставь|сделай|возьми|—|–|,)?\s*([а-я0-9×x]{1,20})/g)) add('replacement', 'вместо', m[1].trim(), m[2] ? m[2].trim() : null);
  return out;
}

const SCOPE_CUES = [
  ['wall', /стенк|толщин стенк/],
  ['section', /сечени|профил|труб/],
  ['power', /мощност|квт|ватт/],
  ['speed', /скорост|об\/мин|м\/с/],
  ['pitch', /шаг|межосев/],
  ['mass', /масс|вес|весит|кг(?![а-яa-z])/],
  ['load', /нагрузк|держа|выдерж|несущ|(?<![а-яa-z])н(?![а-яa-z])/],
];

/** Область числа: к чему относится размер/величина (аудит §9.2, п.3). */
export function scopeOfNumber(text, value) {
  const t = esc(text);
  const needle = String(value).replace('.', ',');
  const idx = t.indexOf(needle);
  if (idx < 0) return 'product';
  const window = t.slice(Math.max(0, idx - 30), Math.min(t.length, idx + 30));
  for (const [scope, re] of SCOPE_CUES) if (re.test(window)) return scope;
  return 'product';
}

/** Ссылки на сцену и разговор (аудит §9.2, п.5). */
export function resolveReferences(text, ctx = {}) {
  const t = esc(text);
  const refs = [];
  const bodies = ctx.bodies ?? [];
  const add = (term, kind, target = null, ambiguous = false) => refs.push({ term, kind, target, ambiguous });
  const nounRe = new RegExp(`${B}(этот|эта|это|тот|та)\\s+(вал|узел|деталь|плита|брус|стойка|ножка|рама|кронштейн|отверстие|фланец|опора)${E}`, 'g');
  for (const m of t.matchAll(nounRe)) {
    const noun = m[2];
    const match = bodies.filter((b) => esc(b.name ?? b.label ?? '').includes(noun));
    add(m[0], 'scene', match.length === 1 ? (match[0].name ?? match[0].id) : null, match.length > 1);
  }
  const sideRe = new RegExp(`${B}(левый|правый|верхний|нижний|передний|задний|соседний|средний)\\s+(вал|узел|деталь|плита|стойка|ножка|опора)${E}`, 'g');
  for (const m of t.matchAll(sideRe)) add(m[0], 'scene', null, true);
  if (has(t, /как раньше|как в прошлый раз|как у предыдущего/)) add('как раньше', 'conversation');
  const variant = t.match(/(второй|первый|прошлый) вариант/);
  if (variant) add(variant[0], 'variant');
  if (has(t, /как у соседнего/)) add('как у соседнего', 'scene', null, true);
  return refs;
}

/** Противоречие vs поправка: «ширина 500» и «не меньше 600» — конфликт; «не 500, а 600» — поправка. */
export function detectContradictions(text, statements = []) {
  const t = esc(text);
  const conflicts = [];
  const corrections = [];
  for (const m of t.matchAll(/не\s+(\d+(?:[.,]\d+)?)\s*[,.]?\s*а\s+(\d+(?:[.,]\d+)?)/g)) corrections.push({ from: Number(m[1].replace(',', '.')), to: Number(m[2].replace(',', '.')), kind: 'correction' });
  const props = new Map();
  for (const s of statements) {
    const key = s.name ?? s.property;
    if (!key || !Number.isFinite(Number(s.value))) continue;
    const n = Number(s.value);
    if (props.has(key) && props.get(key) !== n) {
      const hard = s.hard !== false && (s.relation == null || /не\s+(меньше|более)|не меньше|не более/.test(s.relation ?? ''));
      conflicts.push({ a: key, b: key, from: props.get(key), to: n, kind: hard ? 'conflict' : 'preference' });
    }
    props.set(key, n);
  }
  return { conflicts, corrections };
}

function fallbackGoal(text) {
  const t = esc(text);
  const m = t.match(new RegExp(`(?:нужен|нужна|нужно|надо|спроектируй|сделай|построй|создай)\\s+([а-я]+(?:[а-я ]{0,20}[а-я])?)`));
  return m ? m[1].trim() : null;
}

/** Понимание одной фразы (аудит §9.3): что понято + критичные вопросы. */
export function brief(u) {
  const goal = u.statements?.goal?.title ?? u.statements?.goal?.type ?? u.goal ?? 'изделие';
  const parts = [`${goal[0].toUpperCase()}${goal.slice(1)}`];
  const geo = (u.statements?.geometry ?? []).map((g) => `${fmt(g.value)}${g.unit ? ` ${UNIT_RU[g.unit] ?? g.unit}` : ''}`).filter(Boolean);
  if (geo.length) parts.push(geo.join(' × '));
  const loads = (u.statements?.loads ?? []).map((l) => `${LOAD_RU[l.name] ?? ''} ${fmt(l.value)}${l.unit ? ` ${UNIT_RU[l.unit] ?? l.unit}` : ''}`.trim()).filter(Boolean);
  if (loads.length) parts.push(`под ${loads.join(', ')}`);
  const bounds = (u.constraints ?? []).filter((c) => c.kind === 'bound' && c.hard).map((c) => `${c.relation} ${c.value}`).filter(Boolean);
  if (bounds.length) parts.push(bounds.join(', '));
  return `${parts.join(', ')}.`;
}

/** Критичные вопросы, без повторения уже известного и с учётом порядка (аудит §9.3). */
export function questionsFor(u, ctx = {}) {
  const questions = [];
  for (const r of (u.references ?? []).filter((x) => x.ambiguous)) questions.push(`Что именно названо как «${r.term}»? Вариантов несколько.`);
  for (const c of u.contradictions?.conflicts ?? []) questions.push(`Противоречие: ${c.a} ${c.from} и ${c.to}. Какое значение принять?`);
  for (const q of missingRequirements(u.statements ?? {}, ctx)) questions.push(q.question);
  const seen = new Set();
  return questions.filter((q) => { if (seen.has(q)) return false; seen.add(q); return true; });
}

/** Сводное понимание: намерение, ограничения, ссылки, противоречия + ответ. */
export function understand(text, ctx = {}) {
  const statements = parseRequirements(text, ctx);
  if (!statements.goal) { const g = fallbackGoal(text); if (g) statements.goal = { type: g, title: g, source: { kind: 'text' }, confidence: 0.5 }; }
  const intent = classifyIntent(text);
  const constraints = extractConstraints(text);
  const references = resolveReferences(text, ctx);
  const contradictions = detectContradictions(text, statements.geometry ?? []);
  const u = { text, intent, statements, constraints, references, contradictions, goal: statements.goal?.title ?? statements.goal?.type ?? null };
  u.brief = brief(u);
  u.questions = questionsFor(u, ctx);
  return u;
}

const fmt = (v) => (Array.isArray(v) ? v.map(fmt).join('×') : typeof v === 'number' ? String(+v.toFixed(3)).replace('.', ',') : String(v));
const UNIT_RU = { kg: 'кг', N: 'Н', Pa: 'Па', W: 'Вт', 'N*m': 'Н·м', mm: 'мм', m: 'м', cm: 'см' };
const LOAD_RU = { mass: 'масса', force: 'сила', moment: 'момент', pressure: 'давление', power: 'мощность', speed: 'скорость', load: 'нагрузка' };
