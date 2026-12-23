/** Рита — детерминированный разбор инженерной задачи для режима «Рассуждение». */
import { normalize, splitClauses, tokenize, parseValues } from './rita-text.mjs';

const LOAD_UNITS = Object.freeze({ кг: ['kg', 1], г: ['kg', 0.001], т: ['kg', 1000], кгс: ['N', 9.80665], n: ['N', 1], кн: ['N', 1000], мн: ['N', 1e6], па: ['Pa', 1], кпа: ['Pa', 1000], мпа: ['Pa', 1e6], бар: ['Pa', 1e5], вт: ['W', 1], квт: ['W', 1000], мвт: ['W', 1e6], 'м/с': ['m/s', 1], 'км/ч': ['m/s', 1000 / 3600], гц: ['Hz', 1], 'об/мин': ['rad/s', 2 * Math.PI / 60], 'н*м': ['N*m', 1], 'нм': ['N*m', 1] });
const DIM_UNITS = Object.freeze({ мм: ['mm', 1], см: ['mm', 10], м: ['mm', 1000], in: ['mm', 25.4, 'in'], дюйм: ['mm', 25.4, 'in'] });
const CRITERIA = [['легч', 'mass', 'min'], ['дешев', 'cost', 'min'], ['жестк', 'stiffness', 'max'], ['жёстк', 'stiffness', 'max'], ['жестч', 'stiffness', 'max'], ['жёстч', 'stiffness', 'max'], ['прочн', 'strength', 'max'], ['надёжн', 'reliability', 'max'], ['надежн', 'reliability', 'max'], ['прост', 'manufacturing', 'min'], ['проще', 'manufacturing', 'min'], ['технологич', 'manufacturing', 'min'], ['точн', 'accuracy', 'max']];
const ENVIRONMENT = [['улиц', 'outdoor'], ['влаг', 'moisture'], ['вод', 'water'], ['пищ', 'food'], ['вибрац', 'vibration'], ['корроз', 'corrosion'], ['пыл', 'dust'], ['мороз', 'low_temperature'], ['температур', 'temperature'], ['цех', 'indoor'], ['помещен', 'indoor'], ['внутр', 'indoor']];

const textOf = (ctx) => ctx.kb?.snapshot ? ctx.kb.snapshot : ctx.kb;
const rows = (ctx, name) => ctx.kb?.tables?.[name] ?? textOf(ctx)?.tables?.[name] ?? [];
const esc = (s) => String(s).replace(/ё/g, 'е').toLowerCase();
const source = (text, start, end, kind = 'text') => ({ kind, position: [start, end], text: text.slice(start, end), confidence: kind === 'text' ? 1 : 0.5 });
const field = (value, unit, text, start, end, extra = {}) => ({ value, ...(unit ? { unit } : {}), source: source(text, start, end), confidence: 1, ...extra });
const defaultField = (value, unit, label) => ({ value, ...(unit ? { unit } : {}), source: { kind: 'default', label: 'предположение', text: label }, confidence: 0.5 });
const num = (s) => Number(String(s).replace(',', '.'));
const unitPattern = Object.keys({ ...LOAD_UNITS, ...DIM_UNITS }).sort((a, b) => b.length - a.length).join('|');
const reQuote = (s) => String(s).replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
const cueIndex = (text, cue) => {
  const c = esc(cue).trim(); if (!c) return -1;
  const whole = ['от', 'до', 'для', 'из', 'на', 'с'].includes(c);
  const re = new RegExp(`(?<![a-zа-я])${reQuote(c)}${whole ? '(?![a-zа-я])' : ''}`, 'iu');
  return re.exec(esc(text))?.index ?? -1;
};

/** Переносит координаты из нормализованной строки в исходную. */
function rebaseSources(value, original) {
  const normalized = normalize(original); const lengths = [0];
  for (let i = 1; i <= original.length; i++) lengths[i] = normalize(original.slice(0, i)).length;
  const toOriginal = (offset) => {
    let best = 0; let distance = Infinity;
    for (let i = 0; i < lengths.length; i++) { const d = Math.abs(lengths[i] - offset); if (d < distance) { distance = d; best = i; } }
    return best;
  };
  const visit = (x) => {
    if (!x || typeof x !== 'object') return;
    if (x.source?.kind === 'text' && x.source.position) {
      const [a, b] = x.source.position; const start = toOriginal(a); const end = Math.max(start, toOriginal(b));
      x.source.position = [start, end]; x.source.text = original.slice(start, end);
    }
    for (const child of Object.values(x)) if (child && typeof child === 'object') visit(child);
  };
  visit(value); return value;
}

function findProducts(text, ctx) {
  const out = [];
  for (const p of rows(ctx, 'product')) {
    const words = String(p.words ?? p.name).split(',').map(esc).filter(Boolean);
    for (const word of words) {
      const i = esc(text).indexOf(word);
      if (i >= 0) { out.push({ name: p.name, title: p.title_ru ?? p.name, start: i, end: i + word.length }); break; }
      const token = word.split(/\s+/).find((x) => x.length >= 5 && esc(text).includes(x.slice(0, 5)));
      if (token) { const at = esc(text).indexOf(token.slice(0, 5)); out.push({ name: p.name, title: p.title_ru ?? p.name, start: at, end: at + 5 }); break; }
    }
  }
  return out.sort((a, b) => a.start - b.start || b.end - b.start);
}

function valueWithUnit(match, text, units, start, kind = 'load') {
  const rawUnit = esc(match[2] || '');
  const known = units[rawUnit];
  const entry = Array.isArray(known) ? known : (known ? ['mm', known] : (kind === 'load' ? LOAD_UNITS[rawUnit] : DIM_UNITS[rawUnit]));
  if (!entry) return null;
  const number = num(match[1] ?? String(match[0]).match(/-?\d+(?:[.,]\d+)?/)?.[0]);
  return field(number * entry[1], entry[0], text, start, start + match[0].length, { raw: match[0], originalUnit: rawUnit });
}

function addUnique(list, item) {
  if (!list.some((x) => x.source?.position?.[0] === item.source?.position?.[0] && x.value === item.value && x.unit === item.unit)) list.push(item);
}

function parseGeometry(text, ctx, products) {
  const out = [];
  const units = Object.fromEntries([...(ctx.kb?.units ?? new Map())]);
  const re = /(?:длин[а-я]*|ширин[а-я]*|высот[а-я]*|глубин[а-я]*|толщин[а-я]*|пролет[а-я]*|пролёт[а-я]*|диаметр[а-я]*|радиус[а-я]*|габарит[а-я]*)\s*(?:=|:|около|до|не\s+более)?\s*(-?\d+(?:[.,]\d+)?)\s*(мм|см|м|in|дюйм)?/giu;
  for (const m of text.matchAll(re)) {
    const start = m.index ?? 0; const key = esc(m[0]).match(/^(\S+)/)?.[1] ?? 'dimension';
    const name = /длин/.test(key) ? 'length' : /ширин/.test(key) ? 'width' : /высот/.test(key) ? 'height' : /глубин/.test(key) ? 'depth' : /толщин/.test(key) ? 'thickness' : /пролет/.test(key) ? 'span' : /диаметр/.test(key) ? 'diameter' : /радиус/.test(key) ? 'radius' : 'size';
    const x = valueWithUnit(m, text, units, start + m[0].indexOf(m[1]), 'dimension');
    if (x) { x.name = name; addUnique(out, x); }
  }
  const v = /(?<![\d\w])\d+(?:[.,]\d+)?\s*[xх×]\s*\d+(?:[.,]\d+)?(?:\s*[xх×]\s*\d+(?:[.,]\d+)?)?\s*(мм|см|м)?/giu;
  for (const m of text.matchAll(v)) {
    const start = m.index ?? 0; const nums = m[0].match(/\d+(?:[.,]\d+)?/g).map(num); const u = esc(m[1] || 'мм'); const e = DIM_UNITS[u] ?? (units[u] ? [u, units[u]] : ['mm', 1]);
    const scaled = nums.map((x) => x * e[1]); out.push(field(scaled, e[0], text, start, start + m[0].length, { kind: 'dimensions', names: ['length', 'width', 'height'].slice(0, scaled.length), raw: m[0] }));
  }
  if (!out.length && products.length) {
    const tokens = tokenize(text, ctx.kb ?? {}); const vals = parseValues(tokens, ctx.kb ?? {});
    for (const x of vals.filter((v0) => ['vec2', 'vec3', 'dlen'].includes(v0.kind))) addUnique(out, field(x.nums, 'mm', text, x.t0, x.t1 + 1, { kind: 'dimensions', raw: x.text }));
  }
  return out;
}

function parseLoads(text) {
  const out = []; const unit = Object.keys(LOAD_UNITS).sort((a, b) => b.length - a.length).join('|');
  const re = /(-?\d+(?:[.,]\d+)?)\s*(кгс|кг|г|т|мн|кн|н|мпа|кпа|па|бар|квт|мвт|вт|км\/ч|м\/с|об\/мин|гц|н\s*[x*·]\s*м|нм)(?![а-яa-z])/giu;
  for (const m of text.matchAll(re)) {
    const start = m.index ?? 0; const rawUnit = esc(m[2]).replace(/\s+/g, ''); const e = LOAD_UNITS[rawUnit]; if (!e) continue;
    const label = esc(text.slice(Math.max(0, start - 30), start));
    let name = 'load'; if (['кг', 'г', 'т'].includes(rawUnit)) name = 'mass'; else if (['кгс', 'н', 'кн', 'мн'].includes(rawUnit)) name = 'force'; else if (/давлен|мпа|бар|па/.test(label)) name = 'pressure'; else if (/момент|крутящ|нм/.test(label)) name = 'moment'; else if (/мощ|квт|ватт/.test(label)) name = 'power'; else if (/скорост|об\/мин|гц/.test(label)) name = 'speed'; else if (/сил|нагруз/.test(label)) name = 'force';
    out.push({ ...field(num(m[1]) * e[1], e[0], text, start, start + m[0].length, { raw: m[0] }), name });
  }
  return out;
}

function parseItems(text, ctx, kind) {
  const out = []; const terms = rows(ctx, 'requirement').filter((r) => r.type === kind || (kind === 'constraint' && r.type === 'constraint'));
  for (const r of terms) for (const cue of String(r.cues ?? '').split(',')) { const i = cueIndex(text, cue); if (i >= 0) {
    if (r.name === 'technology' && esc(cue) === 'свар' && !/(изготов|сдел|метод|технолог|резк|гибк)/.test(esc(text).slice(Math.max(0, i - 18), i))) continue;
    if (r.name === 'limit' && ['от', 'до'].includes(esc(cue)) && !/^\s*(?:не\s+)?(?:\d+[.,]?\d*|около)/.test(esc(text).slice(i + cue.length))) continue;
    out.push(field(r.name, null, text, i, i + cue.length, { name: r.name, label: r.title_ru, raw: text.slice(i, i + cue.length) })); break;
  } }
  return out;
}

/** @returns {{goal: object|null, loads: object[], materials: object[], geometry: object[], constraints: object[], environment: object[], criteria: object[], unknowns: object[], source: string}} */
export function parseRequirements(text, ctx = {}) {
  const original = String(text ?? ''); const normalized = normalize(original); const products = findProducts(normalized, ctx);
  const goal = products[0] ? { type: products[0].name, title: products[0].title, source: source(original, products[0].start, products[0].end), confidence: 1 } : null;
  if (goal) { const purpose = normalized.match(/(?:для|чтобы|назначен[а-я]*|нужен)\s+([^,.;]+)/i); if (purpose) goal.purpose = field(purpose[1].trim(), null, original, purpose.index, purpose.index + purpose[0].length); }
  const loads = parseLoads(normalized); const geometry = parseGeometry(normalized, ctx, products); const materials = [];
  const productRow = products[0] && rows(ctx, 'product').find((p) => p.name === products[0].name);
  if (!geometry.length && productRow?.defaults) {
    for (const item of String(productRow.defaults).split(';')) {
      const m = item.match(/^(L|W|H|t)\s*=\s*(-?\d+(?:[.,]\d+)?)/i);
      if (m) geometry.push({ ...defaultField(num(m[2]), 'mm', `${m[1]} изделия «${productRow.title_ru ?? productRow.name}»`), name: ({ L: 'length', W: 'width', H: 'height', t: 'thickness' }[m[1].toUpperCase()] ?? m[1]) });
    }
  }
  const quantityMatch = normalized.match(/(?:количеств[ао]|штук|шт\.?|экземпляр[а-я]*)\s*(?:=|:)?\s*(\d+)/i);
  const quantityField = quantityMatch ? field(Number(quantityMatch[1]), 'piece', original, quantityMatch.index ?? 0, (quantityMatch.index ?? 0) + quantityMatch[0].length) : null;
  const mats = rows(ctx, 'material'); for (const m of mats) {
    const labels = [m.title_ru, m.name].filter(Boolean).map(esc);
    const exact = labels.find((label) => normalized.includes(label));
    const fuzzy = exact ?? labels.find((label) => label.length >= 4 && normalized.includes(label.slice(0, 4)));
    const i = fuzzy ? normalized.indexOf(fuzzy.slice(0, exact ? fuzzy.length : 4)) : -1;
    if (i >= 0) materials.push(field(m.name, null, original, i, i + (exact ? String(m.title_ru ?? m.name).length : 4), { title: m.title_ru ?? m.name }));
  }
  const constraints = [...parseItems(normalized, ctx, 'constraint')]; const environment = [];
  for (const [cue, name] of [...ENVIRONMENT, ['влаж', 'moisture']]) { const i = cueIndex(normalized, cue); if (i >= 0) environment.push(field(name, null, normalized, i, i + cue.length, { label: cue })); }
  for (const m of normalized.matchAll(/((?:до|от|около|не\s+(?:более|меньше|больше|менее)))\s+(-?\d+(?:[.,]\d+)?)\s*(мм|см|м|кг|квт|мпа|руб|₽|%)/giu)) constraints.push(field(num(m[2]), esc(m[3]), original, m.index ?? 0, (m.index ?? 0) + m[0].length, { relation: esc(m[1]) }));
  const criteria = []; for (const [cue, name, direction] of CRITERIA) { const i = cueIndex(normalized, cue); if (i >= 0 && !criteria.some((x) => x.value === name)) { const context = normalized.slice(Math.max(0, i - 18), i) + normalized.slice(i + cue.length, i + cue.length + 18); const importance = /главн|прежде|в первую очередь|важн/.test(context) ? 1 : /желатель|по возможности/.test(context) ? 0.5 : 0.75; const wordEnd = i + (normalized.slice(i).match(/^[a-zа-я]+/iu)?.[0].length ?? cue.length); criteria.push(field(name, null, normalized, i, wordEnd, { direction, weight: importance, label: cue })); } }
  const state = { goal, loads, materials, geometry, constraints, environment, criteria, unknowns: [], source: original };
  if (quantityField) state.quantity = quantityField;
  state.unknowns = missingRequirements(state, ctx); return rebaseSources(state, original);
}

/** Короткая сводка для человека и рассуждающей модели. */
export function requirementsPrompt(state) {
  const goal = state?.goal?.title ?? state?.goal?.type ?? 'изделие не определено';
  const parts = [`Задача: ${goal}.`];
  for (const [key, title] of [['geometry', 'Размеры'], ['loads', 'Нагрузки'], ['materials', 'Материал'], ['environment', 'Среда'], ['constraints', 'Ограничения'], ['criteria', 'Критерии']]) {
    const list = (state?.[key] ?? []).map((x) => itemText(key, x)).filter(Boolean);
    if (list.length) parts.push(`${title}: ${list.join(', ')}.`);
  }
  if (state?.unknowns?.length) parts.push(`Нужно уточнить: ${state.unknowns.map((x) => x.question.replace(/[?.]\s*$/, '')).join('; ')}?`);
  return parts.join(' ');
}

// Сводка — для человека и модели: значения с единицами по-русски, а не внутренние имена полей.
const UNIT_RU = { kg: 'кг', N: 'Н', Pa: 'Па', W: 'Вт', 'N*m': 'Н·м', 'rad/s': 'рад/с', 'm/s': 'м/с', mm: 'мм' };
const LOAD_RU = { mass: 'масса', force: 'сила', moment: 'момент', pressure: 'давление', power: 'мощность', speed: 'скорость' };
const ENV_RU = { outdoor: 'на улице', indoor: 'в помещении', moisture: 'влага', temperature: 'температура', vibration: 'вибрация', dust: 'пыль' };
const CRITERION_RU = { mass: 'масса', cost: 'цена', stiffness: 'жёсткость', strength: 'прочность', reliability: 'надёжность', accuracy: 'точность', simplicity: 'простота изготовления' };
const fmt = (v) => (Array.isArray(v) ? v.map(fmt).join('×') : typeof v === 'number' ? String(+v.toFixed(3)).replace('.', ',') : String(v));
const unitRu = (u) => (u ? ` ${UNIT_RU[u] ?? u}` : '');
function itemText(key, x) {
  if (key === 'geometry') return `${fmt(x.value)}${unitRu(x.unit)}`;
  if (key === 'loads') return `${LOAD_RU[x.name] ?? x.name ?? ''} ${fmt(x.value)}${unitRu(x.unit)}`.trim();
  if (key === 'materials') return x.title ?? x.value;
  if (key === 'environment') return ENV_RU[x.value] ?? x.label ?? x.value;
  if (key === 'criteria') return `${CRITERION_RU[x.value] ?? x.label ?? x.value}${Number(x.weight) >= 1 ? ' (главное)' : ''}`;
  // Ограничение: число с отношением («до 20000 руб»); голый признак «ограничение» без числа не повторяем.
  if (typeof x.value === 'number') return `${x.relation ? `${x.relation} ` : ''}${fmt(x.value)}${unitRu(x.unit)}`;
  return x.value === 'limit' ? null : (x.label ?? x.value);
}

/** Возвращает только пробелы, существенные для первого инженерного варианта. */
export function missingRequirements(state, ctx = {}) {
  const missing = [];
  const add = (name, question, options, defaultValue) => {
    if (!missing.some((x) => x.name === name)) missing.push({ name, question, ...(options ? { options } : {}), ...(defaultValue ? { defaultValue } : {}), source: { kind: 'missing' }, confidence: 0 });
  };
  if (!state?.goal) add('product', 'Что именно проектировать: какое изделие или деталь?');
  if (!(state?.geometry ?? []).length) add('dimension', 'Какие основные габариты, пролёт и допуски нужны?');
  if (!(state?.materials ?? []).length) add('material', 'Какой материал выбрать или какой материал уже задан?', ['сталь Ст3', 'алюминий', 'нержавейка'], 'сталь Ст3');
  if ((state?.loads ?? []).length && !(state?.geometry ?? []).some((x) => x.name === 'span' || (Array.isArray(x.value) && x.value.length))) add('span', 'Каков пролёт или расстояние между опорами при этой нагрузке?');
  if (!(state?.loads ?? []).length && /кронштейн|рам|полк|фланец|конвейер|стол|креп/.test(esc(state?.source ?? ''))) add('load', 'Какую массу, силу, момент или давление должно выдерживать изделие?');
  if (!/(креп|опор|анкеров|болт|стен|основан|плита)/i.test(state?.source ?? '')) add('attachment', 'К чему и каким способом крепится изделие?', ['болты к полу', 'болты к стене', 'свободностоящее'], 'свободностоящее');
  return missing;
}
