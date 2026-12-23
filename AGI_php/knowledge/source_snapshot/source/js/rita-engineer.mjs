/**
 * Инженерная логика Риты (docs/ai-cad/autonomous/16-RITA.md, «Инженерная логика»): понимать, что строится, и
 * исправлять план, который написала модель. Знания — в базе (Rita/kb/50-engineering.sql): роли деталей и схемы изделий.
 *
 *   productOf(text, kb, { improve, over }) — изделие во фразе человека («стол 1200×800, высота 750») и его параметры → команды по
 *                                схеме из базы: столешница на ножках, царги, полки между боковинами. Без модели.
 *                                Мозг инженера (D-30): род изделия (стул — табурет со спинкой), модули («с ящиком»,
 *                                «на колёсах»), размеры по пропорциям, назначение («где хранить книги» → стеллаж),
 *                                инженерные правила (прогиб полок, место для ног) и пояснение решений (brief).
 *   composeProducts(text, kb)  — несколько изделий в одной фразе («рабочее место: стол, стул и тумба») — каждое по своей
 *                                схеме, рядом в ряд по X с проходом между ними.
 *   photoPhrase(text, sketch)  — изделие по фото: силуэт (rita-photo.mjs) даёт ширину и высоту вида спереди — фраза
 *                                с размерами изделия («стол» + фото → «стол … длина 1400, высота 760»).
 *   assess(commands, ctx)      — оценка любой конструкции: устойчивость (центр тяжести, высокое и узкое), детали,
 *                                входящие друг в друга. Советы, а не правки.
 *   engineer(commands, ctx)    — проверка плана по ролям деталей и исправление:
 *     1. ориентация: столешница и полка лежат (тонкая сторона — по Z), боковина и стенка стоят, ножка — длинной стороной вверх;
 *     2. столешница на ножках, а не на полу; ножки — под столешницей, а не за её краем;
 *     3. ножка не протыкает столешницу — укорачивается до её низа;
 *     4. опора: деталь не висит в воздухе и не уходит под пол — опускается на то, что под ней (или касается соседа сбоку).
 *   → { commands, list: [{ c, from }], notes, changed }. Чистые функции; геометрию считает переданный compile().
 */
import { normalize, tokenize, parseValues, stem } from './rita-text.mjs';
import { parseRcl } from './rita-rcl.mjs';

const TOL = 1.5; // мм: касание, «на полу»
const r3 = (x) => Math.round(x * 1000) / 1000 + 0;

// ── Выражения схем: числа, параметры, + − × ÷, скобки, min max round floor ceil abs. Без eval (CSP страницы). ──
// ifz(a, b) — a, если оно больше нуля, иначе b (параметр не назван — значение по формуле: pcd = ifz(pcd, D*0.72)).
const FN = { min: Math.min, max: Math.max, round: Math.round, floor: Math.floor, ceil: Math.ceil, abs: Math.abs, sqrt: Math.sqrt,
  sin: (deg) => Math.sin((deg * Math.PI) / 180), cos: (deg) => Math.cos((deg * Math.PI) / 180), ifz: (a, b) => (a > 0 ? a : b),
  // step(x) — 1, если x > 0, иначе 0: условия в формулах («полки есть — проверить прогиб»: step(n) * (…)).
  step: (x) => (x > 0 ? 1 : 0),
  // tab(x, x1, y1, x2, y2, …) — таблица с линейной интерполяцией (высота оси подшипникового узла по диаметру вала).
  tab: (x, ...t) => tabulate(x, t) };
function tabulate(x, t) {
  const pts = []; for (let i = 0; i + 1 < t.length; i += 2) pts.push([t[i], t[i + 1]]);
  if (!pts.length) return 0;
  if (x <= pts[0][0]) return pts[0][1];
  for (let i = 1; i < pts.length; i++) if (x <= pts[i][0]) { const [a, fa] = pts[i - 1], [b, fb] = pts[i]; return fa + ((fb - fa) * (x - a)) / (b - a); }
  return pts.at(-1)[1];
}
export function evalExpr(src, vars) {
  const s = String(src); let i = 0;
  const ws = () => { while (s[i] === ' ') i++; };
  const num = () => { ws(); const m = s.slice(i).match(/^\d+(\.\d+)?/); if (m) { i += m[0].length; return Number(m[0]); } return null; };
  function atom() {
    ws();
    if (s[i] === '(') { i++; const v = sum(); ws(); if (s[i++] !== ')') throw new Error(`нет «)» в «${s}»`); return v; }
    if (s[i] === '-') { i++; return -atom(); }
    const n = num(); if (n !== null) return n;
    const m = s.slice(i).match(/^[a-zA-Z_]\w*/);
    if (!m) throw new Error(`не разобрано «${s}»`);
    i += m[0].length; ws();
    if (FN[m[0]] && s[i] === '(') {
      i++; const args = [sum()]; ws();
      while (s[i] === ',') { i++; args.push(sum()); ws(); }
      if (s[i++] !== ')') throw new Error(`нет «)» в «${s}»`);
      return FN[m[0]](...args);
    }
    if (m[0] === 'pi') return Math.PI;
    if (!(m[0] in vars)) throw new Error(`нет параметра «${m[0]}»`);
    return vars[m[0]];
  }
  function prod() { let v = atom(); for (;;) { ws(); const c = s[i]; if (c === '*' || c === '/') { i++; const b = atom(); v = c === '*' ? v * b : v / b; } else return v; } }
  function sum() { let v = prod(); for (;;) { ws(); const c = s[i]; if (c === '+' || c === '-') { i++; const b = prod(); v = c === '+' ? v + b : v - b; } else return v; } }
  const v = sum(); ws();
  if (i < s.length) throw new Error(`лишнее в «${s}»`);
  return v;
}

/**
 * Схема изделия → текст RCL: {выражения} → числа; строка с « @k=a..b» — одинаковые детали в точках (по k); строка
 * «?{условие} команда» — только если условие больше нуля (дверца, подкосы, отверстия — если названы).
 */
export function expandTemplate(template, vars, { deps = null } = {}) {
  const fill = (line, extra = {}) => line.replace(/\{([^}]+)\}/g, (_, e) => String(r3(evalExpr(e, { ...vars, ...extra }))));
  const out = [];
  for (let raw of String(template).split('\n').map((l) => l.trim()).filter(Boolean)) {
    const src = raw;
    const cond = raw.match(/^\?\{([^}]+)\}\s+(.*)$/);
    if (cond) { if (!(evalExpr(cond[1], vars) > 0)) continue; raw = cond[2]; }
    const loop = raw.match(/^(.*?)\s+@k=(.+?)\.\.(.+)$/);
    if (!loop) { out.push(fill(raw)); deps?.push(namesIn(src)); continue; }
    const a = Math.round(evalExpr(loop[2].replace(/[{}]/g, ''), vars)), b = Math.round(evalExpr(loop[3].replace(/[{}]/g, ''), vars));
    if (b < a) continue; // ноль одинаковых деталей — строки нет
    const lines = []; for (let k = a; k <= b; k++) lines.push(fill(loop[1], { k }));
    const ats = lines.map((l) => l.match(/\bat=(\S+)/)?.[1]).filter(Boolean);
    // Без точек at (связи от точки до точки: стойки и раскосы фермы) — каждая своей строкой с номером в имени.
    if (!ats.length) { lines.forEach((l, i) => out.push(l.replace(/\bname=(\S+)/, (_, n) => `name=${n}_${a + i}`))); deps?.push(namesIn(src)); continue; }
    out.push(lines[0].replace(/\bat=\S+/, `at=${ats.join(';')}`) + (ats.length > 1 ? ` count=${ats.length}` : ''));
    deps?.push(namesIn(src));
  }
  return out.join('\n');
}

/** Параметры, от которых зависит строка схемы или выражение (имена в {…} и в самом выражении; без функций и k). */
export function namesIn(src) {
  const s = String(src);
  const exprs = s.includes('{') ? [...s.matchAll(/\{([^}]+)\}/g)].map((m) => m[1]) : [s];
  return [...new Set(exprs.flatMap((e) => e.match(/[a-zA-Z_]\w*/g) ?? []).filter((n) => !(n in FN) && n !== 'k' && n !== 'pi'))];
}

const keyOf = (s) => String(s ?? '').toLowerCase().replace(/ё/g, 'е').replace(/_/g, ' ').trim();
const PREPS = new Set(['на', 'под', 'для', 'у', 'к', 'от', 'из', 'около', 'возле', 'над']);

/** Подсказка параметра — начало слова, его основа или вариант без беглой гласной («полок» → «полк»). */
function startsCue(word, cue) {
  const form = keyOf(word?.form ?? word), forms = [form, word?.stem ?? stem(form)];
  const fleeting = form.match(/^(.{2,}?)([аеиоуыэюя])?[ое]к$/);
  if (fleeting) forms.push(`${fleeting[1]}${fleeting[2] ? `${fleeting[2]}й` : ''}к`);
  return forms.some((x) => x.startsWith(cue));
}

/** Изделие во фразе: самое раннее слово или сочетание из rita_product.words в начале фразы (не после предлога). */
export function findProduct(text, kb) {
  const t = ` ${normalize(text).replace(/[^a-zа-я0-9]+/g, ' ').trim()} `;
  let best = null;
  for (const p of kb.tables?.product ?? []) {
    for (const w of String(p.words).split(',').map((x) => keyOf(x)).filter(Boolean)) {
      // «вал…опор» — слова по порядку с разрывом («вал Ø25 длиной 400 на двух подшипниковых опорах»).
      let at;
      if (w.includes('…')) { const [h, ...rest] = w.split('…'); const m = t.match(new RegExp(` ${h} .{0,80}?${rest.join('.{0,80}?')}`)); at = m ? m.index : -1; }
      else at = t.indexOf(` ${w} `);
      if (at < 0 || at > 40) continue;
      const before = t.slice(0, at).trim().split(' ').at(-1);
      if (PREPS.has(before)) continue;
      if (!best || at < best.at || (at === best.at && w.length > best.word.length)) best = { product: p, at, word: w };
    }
  }
  const words = t.trim().split(' ');
  // Назначение сильнее слова, если слово — его часть: «перемещать коробки между цехами» — конвейер, а не коробка.
  if (best) {
    const wide = purposeHit(words, kb);
    if (wide && wide.len >= 2 && wide.product.name !== best.product.name && wide.words.some((w) => best.word.split(' ').includes(w))) {
      return { product: wide.product, at: wide.at, word: wide.words.join(' '), via: 'purpose', phrase: wide.phrase };
    }
  }
  if (best) {
    // Уточнение по назначению: «стол для работы за компьютером» — письменный стол (потомок стола).
    const child = purposeHit(words, kb, (k) => isDescendant(k.name, best.product.name, kb));
    if (child) return { ...best, product: child.product, refined: child.phrase };
    return best;
  }
  // Изделие не названо — по назначению: «нужно где хранить книги» → стеллаж.
  const hit = purposeHit(words, kb);
  return hit ? { product: hit.product, at: hit.at, word: hit.words.join(' '), via: 'purpose', phrase: hit.phrase } : null;
}

/** Изделие — потомок другого (по rita_product_kind.base). */
function isDescendant(name, parent, kb, depth = 0) {
  if (depth > 8) return false;
  const k = (kb.tables?.product_kind ?? []).find((x) => x.name === name);
  if (!k?.base) return false;
  return k.base === parent || isDescendant(k.base, parent, kb, depth + 1);
}

/** Назначение во фразе: сочетание начал слов подряд (rita_product_kind.purpose). Длинное сочетание — сильнее. */
function purposeHit(words, kb, filter = () => true) {
  let best = null;
  for (const k of (kb.tables?.product_kind ?? []).filter((x) => x.purpose && filter(x))) {
    const product = (kb.tables?.product ?? []).find((p) => p.name === k.name);
    if (!product) continue;
    for (const phrase of String(k.purpose).split(',').map((x) => keyOf(x)).filter(Boolean)) {
      const ps = phrase.split(' ');
      for (let i = 0; i + ps.length <= words.length; i++) {
        if (!ps.every((p, j) => words[i + j].startsWith(p))) continue;
        if (!best || ps.length > best.len || (ps.length === best.len && i < best.at)) best = { product, phrase, at: i, len: ps.length, words: words.slice(i, i + ps.length) };
        break;
      }
    }
  }
  return best;
}

const parseKv = (s) => String(s ?? '').split(';').map((x) => x.trim()).filter(Boolean)
  .map((kv) => { const i = kv.indexOf('='); return i > 0 ? [kv.slice(0, i).trim(), kv.slice(i + 1).trim()] : null; }).filter(Boolean);

/**
 * Изделие с родом (rita_product_kind): параметры, схема, подсказки и модули родителя, свои — поверх. Строка «...» в
 * схеме (или пустая схема) — схема родителя. → { …строка rita_product, defaults: [[k, выражение]], template, params,
 * chain: [имя, родитель, …], family, base, purpose } или null.
 */
export function resolveProduct(name, kb, seen = new Set()) {
  const p = (kb.tables?.product ?? []).find((x) => x.name === name);
  if (!p || seen.has(name)) return null;
  seen.add(name);
  const kind = (kb.tables?.product_kind ?? []).find((x) => x.name === name) ?? {};
  const parent = kind.base ? resolveProduct(kind.base, kb, seen) : null;
  const defaults = parent ? parent.defaults.map((d) => [...d]) : [];
  for (const [k, v] of parseKv(p.defaults)) { const i = defaults.findIndex((d) => d[0] === k); if (i >= 0) defaults[i] = [k, v]; else defaults.push([k, v]); }
  let template = String(p.template ?? '').trim();
  if (parent) template = !template ? parent.template : template.split('\n').map((l) => (l.trim() === '...' ? parent.template : l)).join('\n');
  const params = new Map((parent?.params ?? []).map((q) => [q.param, q]));
  for (const q of (kb.tables?.product_param ?? []).filter((x) => x.product === name)) params.set(q.param, q);
  return { ...p, defaults, template, params: [...params.values()], chain: [name, ...(parent?.chain ?? [])], family: kind.family ?? parent?.family ?? null,
    base: kind.base ?? null, purpose: kind.purpose ?? '' };
}

/** Модули изделия, названные во фразе: «с ящиком», «на колёсах», «с двумя ящиками» (qty); «без ящика» — нет. */
function optionsOf(prod, tokens, values, kb) {
  const scopes = new Set([...prod.chain, prod.family].filter(Boolean));
  const out = [];
  for (const o of (kb.tables?.option ?? []).filter((x) => scopes.has(x.scope))) {
    if (out.some((x) => x.o.name === o.name)) continue; // модуль потомка заменяет модуль рода
    let hit = -1, len = 0;
    for (const w of String(o.words).split(',').map((x) => keyOf(x)).filter(Boolean)) {
      const ps = w.split(' ');
      for (let i = 0; i + ps.length <= tokens.length && hit < 0; i++) {
        if (ps.every((p, j) => tokens[i + j]?.kind === 'w' && startsCue(tokens[i + j], p))) { hit = i; len = ps.length; }
      }
      if (hit >= 0) break;
    }
    if (hit < 0 || tokens.slice(Math.max(0, hit - 2), hit).some((tk) => tk.form === 'без')) continue;
    const nb = o.qty ? values.find((x) => x.t1 < hit && hit - x.t1 <= 2 && (x.kind === 'int' || x.kind === 'count')) : null;
    out.push({ o, at: hit, qty: nb ? nb.nums[0] : null, words: tokens.slice(hit, hit + len).map((tk) => tk.form), value: nb });
  }
  // Модули по порядку записи в базе: схема не зависит от порядка слов во фразе.
  return out;
}

const DIM_TITLE = { L: 'длина', W: 'ширина', H: 'высота', D: 'диаметр', t: 'толщина', T: 'толщина основания' };
const DIM_CUES = { L: 'длин', W: 'ширин,глубин', H: 'высот', D: 'диаметр' };
const fmtNum = (x) => String(Math.abs(x) >= 100 ? Math.round(x) : Math.round(x * 10) / 10).replace('.', ',');

/** Инженерные правила изделия и модулей (rita_rule): условие больше нуля — замечание с советом. */
export function checksOf(prod, options, vars, kb) {
  const scopes = new Set([...prod.chain, prod.family, ...options.map((x) => `opt:${x.o.name}`)].filter(Boolean));
  const fill = (s) => String(s ?? '').replace(/\{([^}]+)\}/g, (_, e) => { try { return fmtNum(evalExpr(e, vars)); } catch { return e; } });
  const out = [];
  for (const r of (kb.tables?.rule ?? []).filter((x) => scopes.has(x.scope))) {
    let v; try { v = evalExpr(r.cond, vars); } catch { continue; }
    if (v > 0) out.push({ id: r.id, level: r.level ?? 'warn', msg: fill(r.msg_ru), advice: r.advice_ru ? fill(r.advice_ru) : null });
  }
  return out;
}

/**
 * Изделие и параметры из фразы → { name, title, params, rcl, commands, options, checks, given, assumed, brief } или null.
 * Размеры «A×B×C» — по dims изделия (L, W, H), «A×B» — L и W; остальное — по словам-подсказкам (rita_product_param).
 * Значения по умолчанию — выражения: не названное считается от названного (ширина стола — от длины, сечение ножки —
 * от высоты). Порядок: названное во фразе → модули → значения по умолчанию изделия.
 */
export function productOf(text, kb, { improve = false, over: base = {} } = {}) {
  // over — значения параметров, заданные снаружи (вариант автономной работы, rita-auto.mjs): сильнее фразы.
  let p = productOnce(text, kb, base);
  if (!improve || !p) return p;
  // Улучшить: сработавшие правила с исправлением (rita_rule_fix) — новые значения параметров, пока замечаний нет.
  const over = { ...base }, fixed = [];
  for (let round = 0; round < 4; round++) {
    let changed = false;
    for (const c of p.checks.filter((x) => x.level !== 'info')) {
      const fx = (kb.tables?.rule_fix ?? []).find((r) => r.id === c.id);
      if (!fx) continue;
      for (const [k, e] of parseKv(fx.sets)) {
        let v; try { v = r3(evalExpr(e, p.params)); } catch { continue; }
        if (!Number.isFinite(v) || Math.abs(v - (p.params[k] ?? NaN)) < 1e-9) continue;
        fixed.push({ id: c.id, k, from: p.params[k], to: v }); over[k] = v; changed = true;
      }
    }
    if (!changed) break;
    const next = productOnce(text, kb, over);
    if (!next) break;
    p = next;
  }
  if (fixed.length) {
    const titleOf = (k) => resolveProduct(p.name, kb)?.params.find((q) => q.param === k)?.title_ru ?? DIM_TITLE[k] ?? k;
    p.fixed = fixed;
    p.brief.push(`Исправлено по правилам: ${fixed.map((f) => `${titleOf(f.k)} ${f.from === undefined ? '' : `${fmtNum(f.from)} → `}${fmtNum(f.to)}`).join('; ')}.`);
  }
  return p;
}

/** Изделие по фразе — один проход (over — значения, заданные исправлением по правилам: сильнее фразы и модулей). */
function productOnce(text, kb, over = {}) {
  const hit = findProduct(text, kb);
  if (!hit) return null;
  const p = resolveProduct(hit.product.name, kb);
  if (!p) return null;
  const tokens = tokenize(normalize(text), kb);
  const values = parseValues(tokens, kb);
  const given = {};
  const used = new Set();
  const dims = String(p.dims).split(',');
  // Сечение профиля («из трубы 40×40×3», «из бруса 60×60») — не габарит изделия.
  const SECTION = /^(труб|профил|уголк|брус|сечени|швеллер|двутавр|квадрат)/;
  const isSection = (v) => tokens.slice(Math.max(0, v.t0 - 3), v.t0).some((t) => t.kind === 'w' && SECTION.test(t.form));
  const size = values.find((v) => v.kind === 'vec3' && !isSection(v)) ?? values.find((v) => v.kind === 'vec2' && !isSection(v)) ?? values.find((v) => v.kind === 'dlen');
  if (size) { size.nums.forEach((n, k) => { if (dims[k]) given[dims[k]] = n; }); used.add(size); }
  const options = optionsOf(p, tokens, values, kb);
  for (const x of options) if (x.value) used.add(x.value);
  // Размеры изделия словами — у любого изделия: «длиной 1600», «глубиной 600», «высотой 750», «диаметром 200».
  const dimParams = dims.filter((k) => DIM_CUES[k] && !p.params.some((q) => q.param === k))
    .map((k) => ({ param: k, cues: DIM_CUES[k], pick: 'after', min_v: 1, max_v: 100000, title_ru: DIM_TITLE[k] }));
  for (const q of [...p.params, ...dimParams]) {
    if (q.param in given) continue;
    const cues = String(q.cues).split(',').map((c) => c.trim()).filter(Boolean);
    for (const [ti, tk] of tokens.entries()) {
      if (tk.kind !== 'w' || !cues.some((c) => startsCue(tk, c))) continue;
      // Признак: слово названо — 1 («с подкосами», «с дверцей»); число перед ним — сколько («с двумя дверцами»).
      if (q.pick === 'flag') { const nb = values.find((x) => x.t1 === ti - 1 && (x.kind === 'int' || x.kind === 'count')); given[q.param] = nb ? nb.nums[0] : 1; break; }
      // afterN — N-е число того же размера («труба 40×40×3»: стенка — третье); значение может быть уже взято первым.
      const nth = /^after(\d)$/.exec(q.pick ?? '')?.[1];
      if (nth) {
        const w = values.find((x) => x.t0 > ti && x.t0 - ti <= 3 && x.nums.length >= Number(nth));
        if (!w) continue;
        const n2 = w.nums[Number(nth) - 1];
        if ((q.min_v != null && n2 < q.min_v) || (q.max_v != null && n2 > q.max_v)) continue;
        given[q.param] = n2;
        break;
      }
      const v = q.pick === 'thread' ? values.find((x) => !used.has(x) && x.kind === 'thread') : q.pick === 'before'
        ? values.find((x) => !used.has(x) && x.t1 < ti && ti - x.t1 <= 2 && (x.kind === 'int' || x.kind === 'num' || x.kind === 'count'))
        : values.find((x) => !used.has(x) && x.t0 > ti && x.t0 - ti <= 3 && x.kind !== 'pts' && x.kind !== 'pts3'
          // «столешницы R30» — радиус, а не толщина.
          && !tokens.slice(ti + 1, x.t0).some((q) => /^(r|радиус\S*)$/.test(q.form)));
      if (!v) continue;
      // Резьба M10 — отверстие под болт (ISO 273, таблица rita_thread); у самого крепежа (pick = thread) — номинал.
      const n = v.kind === 'thread' ? (q.pick === 'thread' ? v.nums[0] : kb.threads?.get(v.thread)?.clearance ?? v.nums[0] * 1.1) : v.nums[0];
      if ((q.min_v != null && n < q.min_v) || (q.max_v != null && n > q.max_v)) continue;
      given[q.param] = n; used.add(v);
      break;
    }
  }
  for (const x of options) if (x.o.qty && x.qty != null && !(x.o.qty in given)) given[x.o.qty] = x.qty;
  const ruled = new Set(Object.keys(over));
  for (const [k, v] of Object.entries(over)) given[k] = v;
  // Значения: названное → модуль → по умолчанию (выражение от уже известных).
  const sets = new Map(options.flatMap((x) => parseKv(x.o.sets)));
  const vars = {}, from = {};
  try {
    for (const [k, e] of p.defaults) {
      if (k in given) { vars[k] = given[k]; from[k] = ruled.has(k) ? 'правило' : 'фраза'; }
      else if (sets.has(k)) { vars[k] = evalExpr(sets.get(k), vars); from[k] = 'модуль'; }
      else { vars[k] = evalExpr(e, vars); from[k] = /^-?\d+(\.\d+)?$/.test(e) ? 'по умолчанию' : 'расчёт'; }
    }
    for (const [k, e] of sets) if (!(k in vars)) { vars[k] = k in given ? given[k] : evalExpr(e, vars); from[k] = k in given ? 'фраза' : 'модуль'; }
    for (const [k, v] of Object.entries(given)) if (!(k in vars)) { vars[k] = v; from[k] = 'фраза'; }
  } catch { return null; }
  // Схема: изделие, затем модули; модуль заменяет детали изделия (drop_parts).
  const drop = new Set(options.flatMap((x) => String(x.o.drop_parts ?? '').split(',').map((d) => d.trim()).filter(Boolean)));
  const keep = (l) => { const m = l.match(/\bname=(\S+)/); return !(m && drop.has(m[1])); };
  // Строки схемы по источникам (изделие, модули) — для графа вывода: какая деталь откуда.
  const blocks = [{ src: `product:${p.name}`, text: p.template }, ...options.map((x) => ({ src: `option:${x.o.name}`, text: x.o.template ?? '' }))];
  const rclLines = [], deps = [], srcOf = [];
  try {
    for (const b of blocks) {
      const d = [];
      const r = expandTemplate(String(b.text).split('\n').filter(keep).join('\n'), vars, { deps: d });
      if (r) rclLines.push(r);
      deps.push(...d); srcOf.push(...d.map(() => b.src));
    }
  } catch { return null; }
  const rcl = rclLines.join('\n');
  const parsed = parseRcl(rcl, kb);
  if (parsed.errors?.length || !parsed.commands.length) return null;
  // Схема дала размеры не больше нуля — параметры несовместимы (ножки толще столешницы): изделие не строим.
  if (parsed.commands.some((c) => (c.args.size ?? []).some((x) => !(x > 0)))) return null;
  const checks = checksOf(p, options, vars, kb);
  const titleOf = (k) => (k === 'L' || k === 'W') ? DIM_TITLE[k] : p.params.find((q) => q.param === k)?.title_ru ?? DIM_TITLE[k] ?? k;
  const shown = [...new Set([...dims, ...p.params.filter((q) => q.pick !== 'flag').map((q) => q.param)])].filter((k) => k in vars);
  const assumed = shown.filter((k) => from[k] !== 'фраза' && from[k] !== 'правило').map((k) => ({ k, v: vars[k], title: titleOf(k), from: from[k] }));
  const brief = [`${p.title_ru}: ${p.help_ru ?? ''}`.trim()];
  if (hit.via === 'purpose') brief.push(`Изделие не названо — по назначению «${hit.phrase}» это ${p.title_ru.toLowerCase()}.`);
  if (hit.refined) brief.push(`По назначению «${hit.refined}» — ${p.title_ru.toLowerCase()}.`);
  const named = shown.filter((k) => from[k] === 'фраза').map((k) => `${titleOf(k)} ${fmtNum(vars[k])}`);
  if (named.length) brief.push(`Из запроса: ${named.join(', ')}.`);
  if (assumed.length) brief.push(`Принято: ${assumed.map((a) => `${a.title} ${fmtNum(a.v)}${a.from === 'расчёт' ? ' (по пропорциям)' : a.from === 'модуль' ? ' (модуль)' : ''}`).join(', ')}.`);
  if (options.length) brief.push(`Модули: ${options.map((x) => x.o.help_ru || x.o.name).join('; ')}.`);
  for (const c of checks) brief.push(`${c.level === 'info' ? 'Пояснение' : 'Внимание'}: ${c.msg}${c.advice ? ` — ${c.advice}` : ''}.`);
  const graph = derivationGraph({ p, hit, options, vars, from, given, deps, srcOf, commands: parsed.commands, checks, kb, titleOf, defaults: new Map(p.defaults), sets });
  return { name: p.name, title: p.title_ru, word: hit.word, params: vars, rcl, commands: parsed.commands, help: p.help_ru, chain: p.chain, family: p.family,
    options: options.map((x) => x.o.name), optionWords: options.flatMap((x) => x.words), checks, given: Object.keys(given), assumed, brief, via: hit.via ?? 'word', graph };
}

/**
 * Граф вывода изделия — что из чего следует (для показа схемы рассуждения; формат — 16-RITA, «Граф вывода»):
 *   узлы { id, kind, label, … }: text (слова фразы), product (изделие и его род), option (модуль), param (параметр:
 *   значение и откуда — фраза, модуль, по умолчанию, расчёт), part (деталь — команда RCL, index — номер команды и шага
 *   перевода), rule (инженерное правило, сработавшее);
 *   связи { from, to, kind }: names (слово назвало), is_a (род), sets (модуль задал), derives (параметр из параметров),
 *   uses (деталь от параметра), adds (модуль добавил деталь), builds (изделие состоит из детали), checks (правило
 *   смотрит параметр).
 */
function derivationGraph({ p, hit, options, vars, from, given, deps, srcOf, commands, checks, kb, titleOf, defaults, sets }) {
  const nodes = [], edges = [];
  const node = (n) => { if (!nodes.some((x) => x.id === n.id)) nodes.push(n); return n.id; };
  const edge = (a, b, kind) => { if (a && b && !edges.some((e) => e.from === a && e.to === b)) edges.push({ from: a, to: b, kind }); };
  const prodId = node({ id: `product:${p.name}`, kind: 'product', label: p.title_ru, help: p.help_ru ?? '' });
  if (hit.word) edge(node({ id: `text:${hit.word}`, kind: 'text', label: hit.word, via: hit.via ?? 'word' }), prodId, 'names');
  p.chain.slice(1).forEach((name, i) => {
    const row = (kb.tables?.product ?? []).find((x) => x.name === name);
    edge(i === 0 ? prodId : `product:${p.chain[i]}`, node({ id: `product:${name}`, kind: 'product', label: row?.title_ru ?? name }), 'is_a');
  });
  for (const x of options) {
    const id = node({ id: `option:${x.o.name}`, kind: 'option', label: x.o.help_ru || x.o.name });
    edge(node({ id: `text:${x.words.join(' ')}`, kind: 'text', label: x.words.join(' ') }), id, 'names');
    edge(id, prodId, 'adds');
  }
  for (const [k, v] of Object.entries(vars)) {
    const id = node({ id: `param:${k}`, kind: 'param', label: `${titleOf(k)} = ${fmtNum(v)}`, param: k, value: v, from: from[k] });
    if (from[k] === 'фраза') edge(node({ id: `text:value:${k}`, kind: 'text', label: `${titleOf(k)} из запроса` }), id, 'names');
    const expr = from[k] === 'модуль' ? sets.get(k) : from[k] === 'расчёт' ? defaults.get(k) : null;
    if (from[k] === 'модуль') for (const x of options.filter((o) => parseKv(o.o.sets).some(([kk]) => kk === k))) edge(`option:${x.o.name}`, id, 'sets');
    if (expr) for (const n of namesIn(expr)) if (n in vars && n !== k) edge(`param:${n}`, id, 'derives');
  }
  commands.forEach((c, i) => {
    const id = node({ id: `part:${i}`, kind: 'part', label: `${String(c.args?.name ?? c.cmd).replace(/_/g, ' ')} (${kb.commands.get(c.cmd)?.title_ru ?? c.cmd})`, index: i, cmd: c.cmd });
    edge(srcOf[i] ?? prodId, id, srcOf[i]?.startsWith('option:') ? 'adds' : 'builds');
    for (const n of deps[i] ?? []) if (n in vars) edge(`param:${n}`, id, 'uses');
  });
  for (const c of checks) {
    const r = (kb.tables?.rule ?? []).find((x) => x.id === c.id);
    const id = node({ id: `rule:${c.id}`, kind: 'rule', label: c.msg, advice: c.advice, level: c.level });
    for (const n of namesIn(r?.cond ?? '')) if (n in vars) edge(`param:${n}`, id, 'checks');
  }
  return { nodes, edges };
}

// ── Проверка плана ──
/** Роль детали по имени тела: «ножка 3» → post, «задняя стенка» → back. */
export function roleOf(name, kb) {
  const k = keyOf(name).replace(/\s+\d+$/, '');
  const roles = kb.tables?.part_role ?? [];
  const exact = roles.find((r) => keyOf(r.part) === k);
  if (exact) return exact.role;
  const s = stem(k.split(' ')[0]);
  return roles.find((r) => !keyOf(r.part).includes(' ') && stem(keyOf(r.part)) === s)?.role ?? null;
}

const overlap = (a, b) => Math.max(0, Math.min(a[1][0], b[1][0]) - Math.max(a[0][0], b[0][0])) * Math.max(0, Math.min(a[1][1], b[1][1]) - Math.max(a[0][1], b[0][1]));
const dimsOf = (b) => [0, 1, 2].map((k) => b[1][k] - b[0][k]);

/** Несколько одинаковых брусов в точках — отдельными командами («ножка 1» …): каждую можно поправить отдельно. */
function expand(commands, kb) {
  const list = [];
  commands.forEach((c, from) => {
    const pts = c.cmd === 'box' && Array.isArray(c.args?.at?.[0]) ? c.args.at : null;
    if (!pts) { list.push({ c, from }); return; }
    const name = c.args.name ?? kb?.commands.get('box')?.title_ru.toLowerCase() ?? 'брус';
    pts.forEach((p, k) => { const args = { ...c.args, at: p, name: `${name} ${k + 1}` }; delete args.count; list.push({ c: { ...c, args }, from }); });
  });
  return list;
}

/**
 * Проверка и исправление плана по ролям деталей. ctx: { kb, compile(commands) → { bodies, steps } }.
 * Правятся только брусы и цилиндры, созданные в этом плане: им ставятся точные размер и место.
 */
export function engineer(commands, { kb, compile }) {
  const notes = [];
  let list = expand(commands, kb);
  const comp = compile(list.map((x) => x.c));
  // Тело → команда, которая его создала.
  const parts = [];
  // Уже построенные тела сцены — опора и препятствие («Авто» правит готовую модель), но их проверка не двигает.
  const fixed = (comp.bodies ?? []).filter((b) => !b.isNew && Array.isArray(b.box)).map((b) => ({ name: b.name, role: roleOf(b.name, kb), box: b.box.map((q) => [...q]), fixed: true }));
  // Объединённые и вычитаемые тела — габарит уже не детали, а результата (корпус подшипника на основании): не правим.
  const joined = new Set(list.map((x) => x.c).filter((c) => ['union', 'subtract', 'intersect'].includes(c.cmd)).flatMap((c) => [c.args?.body, c.args?.with].flat()).filter(Boolean).map(keyOf));
  for (const b of comp.bodies ?? []) {
    if (!b.isNew) continue;
    const st = (comp.steps ?? []).find((s) => s.ops?.includes(b.id));
    if (!st) continue;
    const c = list[st.index]?.c;
    if (!c || !['box', 'cylinder'].includes(c.cmd) || Array.isArray(c.args?.from) || c.args?.rot) continue; // связь по отрезку и наклонная деталь — место задано
    if (joined.has(keyOf(c.args?.name ?? '')) || joined.has(keyOf(b.name))) continue;
    parts.push({ i: st.index, c, id: b.id, name: b.name, role: roleOf(b.name, kb), box: b.box.map((p) => [...p]), moved: false });
  }
  // Новые тела, которые проверка не правит (изделие библиотеки, зубчатое колесо, связь по отрезку), — тоже опора:
  // вал держится в подшипниковых узлах, а не висит.
  const editable = new Set(parts.map((p) => p.id));
  for (const b of comp.bodies ?? []) if (b.isNew && Array.isArray(b.box) && !editable.has(b.id)) fixed.push({ name: b.name, role: roleOf(b.name, kb), box: b.box.map((q) => [...q]), fixed: true });
  if (!parts.length) return { commands, list: commands.map((c, from) => ({ c, from })), notes, changed: false };
  const touch = (p, why) => { p.moved = true; if (!notes.includes(why)) notes.push(why); };
  const place = (p, x0, y0, z0, d = dimsOf(p.box)) => { p.box = [[x0, y0, z0], [x0 + d[0], y0 + d[1], z0 + d[2]]]; };

  // 1. Ориентация по роли (только брусы).
  for (const p of parts.filter((x) => x.c.cmd === 'box')) {
    const d = dimsOf(p.box), lo = p.box[0];
    const minAx = d.indexOf(Math.min(...d)), maxAx = d.indexOf(Math.max(...d));
    let nd = null;
    if ((p.role === 'top' || p.role === 'shelf' || p.role === 'base') && minAx !== 2) { const rest = d.filter((_, k) => k !== minAx); nd = [rest[0], rest[1], d[minAx]]; }
    else if (p.role === 'side' && minAx !== 0) { const rest = d.filter((_, k) => k !== minAx); nd = [d[minAx], Math.min(...rest), Math.max(...rest)]; }
    else if (p.role === 'back' && minAx !== 1) nd = minAx === 0 ? [d[1], d[0], d[2]] : [d[0], d[2], d[1]]; // тонкая — по Y
    // Щит (борт, штакетина) стоит — тонкой стороной по X или по Y, лишь бы не лёжа.
    else if (p.role === 'panel' && minAx === 2) { const rest = [d[0], d[1]]; nd = rest[0] >= rest[1] ? [rest[0], d[2], rest[1]] : [d[2], rest[1], rest[0]]; }
    else if (p.role === 'post' && maxAx !== 2 && d[maxAx] > 1.5 * Math.min(...d)) { const rest = d.filter((_, k) => k !== maxAx); nd = [rest[0], rest[1], d[maxAx]]; }
    if (nd) { place(p, lo[0], lo[1], lo[2], nd); touch(p, `«${p.name}» повёрнута по назначению: ${p.role === 'post' ? 'длинной стороной вверх' : p.role === 'side' || p.role === 'back' ? 'стоит' : 'лежит'}`); }
  }

  const tops = [...parts, ...fixed].filter((p) => p.role === 'top');
  const posts = parts.filter((p) => p.role === 'post');
  // 2. Столешница на полу, а ножки стоят рядом на полу — столешница на ножки.
  for (const t of tops.filter((x) => !x.fixed)) {
    // Ножки на полу в пределах столешницы (с запасом на толщину ножки — они могут выступать за край).
    const under = posts.filter((q) => Math.abs(q.box[0][2]) < TOL && overlap(q.box, [[t.box[0][0] - dimsOf(q.box)[0], t.box[0][1] - dimsOf(q.box)[1]], [t.box[1][0] + dimsOf(q.box)[0], t.box[1][1] + dimsOf(q.box)[1]]]) > 0);
    if (!under.length) continue;
    const legTop = Math.max(...under.map((q) => q.box[1][2]));
    // Только столешница на полу («стол вверх ножками»); стоящая на своей высоте не двигается — длинные ножки укоротит шаг 4.
    if (Math.abs(t.box[0][2]) < TOL && legTop > t.box[1][2] + TOL) { place(t, t.box[0][0], t.box[0][1], legTop); touch(t, `«${t.name}» поднята на ножки (z = ${r3(legTop)})`); }
  }
  // 2а. Верх без ножек, утопленный в другую деталь (крышка внутри корпуса), — садится на неё сверху.
  for (const t of tops.filter((x) => !x.fixed)) {
    if (posts.some((q) => overlap(q.box, t.box) > 0)) continue;
    const host = [...parts, ...fixed].filter((o) => o !== t && o.role !== 'top' && overlap(o.box, t.box) > 0.5 * overlap(t.box, t.box)
      && t.box[0][2] < o.box[1][2] - TOL && t.box[1][2] > o.box[0][2] + TOL).sort((a, b) => b.box[1][2] - a.box[1][2])[0];
    if (host) { place(t, t.box[0][0], t.box[0][1], host.box[1][2]); touch(t, `«${t.name}» — сверху на «${host.name}»`); }
  }
  // 3. Ножки — под столешницей: ножка, наполовину выступающая за край, заводится внутрь.
  for (const t of tops) {
    for (const q of posts) {
      const d = dimsOf(q.box);
      const near = q.box[0][0] < t.box[1][0] + d[0] && q.box[1][0] > t.box[0][0] - d[0] && q.box[0][1] < t.box[1][1] + d[1] && q.box[1][1] > t.box[0][1] - d[1];
      if (!near || q.box[0][2] >= t.box[0][2] - TOL) continue; // ножка начинается ниже столешницы
      const x0 = Math.min(Math.max(q.box[0][0], t.box[0][0]), t.box[1][0] - d[0]), y0 = Math.min(Math.max(q.box[0][1], t.box[0][1]), t.box[1][1] - d[1]);
      if (Math.abs(x0 - q.box[0][0]) > TOL || Math.abs(y0 - q.box[0][1]) > TOL) { place(q, x0, y0, q.box[0][2]); touch(q, 'ножки заведены под столешницу'); }
    }
  }
  // 4. Ножка насквозь через столешницу — до её низа.
  for (const t of tops) {
    for (const q of posts) {
      if (overlap(q.box, t.box) <= 0 || q.box[0][2] >= t.box[0][2] - TOL || q.box[1][2] <= t.box[0][2] + TOL) continue;
      const d = dimsOf(q.box);
      place(q, q.box[0][0], q.box[0][1], q.box[0][2], [d[0], d[1], t.box[0][2] - q.box[0][2]]);
      touch(q, 'ножки укорочены до низа столешницы');
    }
  }
  // 4а. Ящик стола — под столешницей между ножками, передом заподлицо с ножками; высота — не тоньше 80 мм. Ящик в
  //     корпусе (рядом боковины — комод, тумба) и ящик, уже стоящий в просвете, не двигаются.
  for (const dr of parts.filter((p) => p.role === 'drawer' && p.c.cmd === 'box')) {
    const t = tops.find((x) => overlap(x.box, dr.box) > 0 || Math.abs(x.box[0][2] - dr.box[1][2]) < 300);
    if (!t) continue;
    const legs = posts.filter((q) => overlap(q.box, t.box) > 0);
    if (!legs.length) continue;
    const zo = (o) => Math.min(o.box[1][2], dr.box[1][2]) - Math.max(o.box[0][2], dr.box[0][2]) > TOL;
    if ([...parts, ...fixed].some((o) => o.role === 'side' && zo(o))) continue;
    const mid = (t.box[0][0] + t.box[1][0]) / 2;
    const x0 = Math.max(t.box[0][0], ...legs.filter((q) => q.box[1][0] <= mid).map((q) => q.box[1][0]));
    const x1 = Math.min(t.box[1][0], ...legs.filter((q) => q.box[0][0] >= mid).map((q) => q.box[0][0]));
    const front = Math.min(...legs.map((q) => q.box[0][1]));
    const d = dimsOf(dr.box), w = Math.min(d[0], x1 - x0), depth = Math.min(d[1], t.box[1][1] - front - 50), h = Math.max(80, Math.min(d[2], 200));
    const inSpan = dr.box[0][0] >= x0 - TOL && dr.box[1][0] <= x1 + TOL;
    const nx = inSpan ? dr.box[0][0] : x0 + (x1 - x0 - w) / 2, ny = front, nz = t.box[0][2] - h;
    if ([nx - dr.box[0][0], ny - dr.box[0][1], nz - dr.box[0][2], w - d[0], depth - d[1], h - d[2]].some((v) => Math.abs(v) > TOL)) {
      place(dr, nx, ny, nz, [w, depth, h]); touch(dr, `«${dr.name}» — под столешницей между ножками`);
    }
  }
  // 5. Опора: снизу вверх — деталь садится на то, что под ней; под полом — на пол. Касание сбоку (полка между
  //    боковинами) — тоже опора.
  const order = [...parts].sort((a, b) => a.box[0][2] - b.box[0][2]);
  for (const p of order) {
    if (p.box[0][2] < -TOL) { place(p, p.box[0][0], p.box[0][1], 0); touch(p, `«${p.name}» поднята на пол`); continue; }
    if (p.box[0][2] <= TOL) continue;
    const others = [...parts, ...fixed].filter((o) => o !== p);
    const side = others.some((o) => {
      const zOver = Math.min(o.box[1][2], p.box[1][2]) - Math.max(o.box[0][2], p.box[0][2]) > TOL;
      const xTouch = (Math.abs(o.box[1][0] - p.box[0][0]) <= TOL || Math.abs(p.box[1][0] - o.box[0][0]) <= TOL) && Math.min(o.box[1][1], p.box[1][1]) > Math.max(o.box[0][1], p.box[0][1]);
      const yTouch = (Math.abs(o.box[1][1] - p.box[0][1]) <= TOL || Math.abs(p.box[1][1] - o.box[0][1]) <= TOL) && Math.min(o.box[1][0], p.box[1][0]) > Math.max(o.box[0][0], p.box[0][0]);
      return zOver && (xTouch || yTouch);
    });
    const inside = others.some((o) => overlap(o.box, p.box) > 0 && o.box[1][2] > p.box[0][2] + TOL && o.box[0][2] < p.box[1][2] - TOL); // врезана в соседа — держится
    // Подвешенное держится: верх касается низа детали над ней — ящик на направляющих под столешницей, сиденье качелей
    // на подвесах, подвес под перекладиной.
    const hung = others.some((o) => overlap(o.box, p.box) > 0 && Math.abs(o.box[0][2] - p.box[1][2]) <= TOL);
    if (side || inside || hung) continue;
    const below = others.filter((o) => overlap(o.box, p.box) > 0 && o.box[1][2] <= p.box[0][2] + TOL);
    const z = below.length ? Math.max(...below.map((o) => o.box[1][2])) : 0;
    if (p.box[0][2] - z > TOL) { place(p, p.box[0][0], p.box[0][1], z); touch(p, below.length ? `«${p.name}» опущена на опору — висела в воздухе` : `«${p.name}» опущена на пол — висела в воздухе`); }
  }

  const changed = parts.some((p) => p.moved);
  if (!changed) return { commands, list: commands.map((c, from) => ({ c, from })), notes, changed: false };
  // Запись: точное место и размер (брус — угол at и size; цилиндр — центр основания at и высота h).
  for (const p of parts.filter((x) => x.moved)) {
    const a = { ...p.c.args }, d = dimsOf(p.box), lo = p.box[0];
    for (const k of ['on', 'center', 'z', 'pos', 'l', 'w', 'h', 'count']) delete a[k];
    if (p.c.cmd === 'box') { a.size = d.map(r3); a.at = lo.map(r3); }
    else { a.at = [r3(lo[0] + d[0] / 2), r3(lo[1] + d[1] / 2), r3(lo[2])]; a.h = r3(d[2]); }
    list[p.i] = { ...list[p.i], c: { ...p.c, args: a } };
  }
  return { commands: list.map((x) => x.c), list, notes, changed: true };
}

/**
 * Оценка конструкции (любой план: схема, модель, человек) — советы инженера, а не правки:
 *   1. центр тяжести за опорой — опрокинется;
 *   2. высокое и узкое (высота больше четырёх наименьших сторон опоры) — закрепить или шире основание;
 *   3. брусы, входящие друг в друга (не объединённые и не вычитаемые нарочно), — проверить размеры и места.
 * ctx: { kb, compile(commands) → { bodies, steps } }. → [{ id, level, msg, advice }]
 */
export function assess(commands, { kb, compile }) {
  const comp = compile(commands);
  const bodies = (comp.bodies ?? []).filter((b) => Array.isArray(b.box));
  if (!bodies.some((b) => b.isNew)) return [];
  const out = [];
  const vol = (b) => dimsOf(b.box).reduce((v, x) => v * Math.max(0, x), 1);
  const floor = bodies.filter((b) => b.box[0][2] <= TOL);
  const H = Math.max(...bodies.map((b) => b.box[1][2]));
  if (floor.length && H > 400) {
    const sx = [Math.min(...floor.map((b) => b.box[0][0])), Math.max(...floor.map((b) => b.box[1][0]))];
    const sy = [Math.min(...floor.map((b) => b.box[0][1])), Math.max(...floor.map((b) => b.box[1][1]))];
    const M = bodies.reduce((m, b) => m + vol(b), 0) || 1;
    const c = [0, 1].map((k) => bodies.reduce((a, b) => a + ((b.box[0][k] + b.box[1][k]) / 2) * vol(b), 0) / M);
    const fw = sx[1] - sx[0], fd = sy[1] - sy[0];
    if (c[0] < sx[0] - TOL || c[0] > sx[1] + TOL || c[1] < sy[0] - TOL || c[1] > sy[1] + TOL) {
      out.push({ id: 'com', level: 'warn', msg: `центр тяжести (x ${fmtNum(c[0])}, y ${fmtNum(c[1])}) за пределами опоры ${fmtNum(fw)}×${fmtNum(fd)} — изделие опрокинется`, advice: 'шире опора, противовес или крепление' });
    } else if (H > 4 * Math.min(fw, fd)) {
      out.push({ id: 'tall', level: 'warn', msg: `высота ${fmtNum(H)} при опоре ${fmtNum(fw)}×${fmtNum(fd)} — высокое и узкое, легко опрокинуть`, advice: 'закрепи к стене или сделай опору шире' });
    }
  }
  // Брусы, входящие друг в друга: только создающие команды без связи по отрезку; объединяемые и вычитаемые — нарочно.
  const joined = new Set(commands.filter((c) => ['union', 'subtract', 'intersect', 'shell'].includes(c.cmd)).flatMap((c) => [c.args?.body, c.args?.with].flat()).filter(Boolean).map(keyOf));
  const boxes = [];
  for (const b of bodies.filter((x) => x.isNew)) {
    const st = (comp.steps ?? []).find((s) => s.ops?.includes(b.id));
    const c = st ? commands[st.index] : null;
    if (!c || c.cmd !== 'box' || Array.isArray(c.args?.from)) continue;
    const base = keyOf(c.args?.name ?? '');
    if (joined.has(base) || joined.has(keyOf(b.name))) continue;
    boxes.push(b);
  }
  const hits = [];
  for (let i = 0; i < boxes.length; i++) {
    for (let j = i + 1; j < boxes.length; j++) {
      const a = boxes[i].box, b = boxes[j].box;
      const d = [0, 1, 2].map((k) => Math.min(a[1][k], b[1][k]) - Math.max(a[0][k], b[0][k]));
      if (d.some((x) => x <= TOL)) continue;
      const v = d[0] * d[1] * d[2];
      if (v < 0.02 * Math.min(vol(boxes[i]), vol(boxes[j]))) continue;
      hits.push(`«${boxes[i].name}» и «${boxes[j].name}» (${d.map(fmtNum).join('×')})`);
    }
  }
  if (hits.length) out.push({ id: 'overlap', level: 'warn', msg: `детали входят друг в друга: ${hits.slice(0, 3).join('; ')}${hits.length > 3 ? ` и ещё ${hits.length - 3}` : ''}`, advice: 'проверь размеры и места или объедини их нарочно' });
  return out;
}

/**
 * Изделие по фото: вид спереди (photoSketch: width × height, мм — если на фото известный размер, иначе пиксели) →
 * фраза с размерами для productOf. Названный во фразе размер задаёт масштаб («стол длиной 1200» — ширина силуэта
 * 1200, высота — по пропорции фото); без масштаба и без размера — длина изделия по умолчанию. Круглый силуэт —
 * диаметр. → { text, L?, H?, D?, scale } или null (во фразе нет изделия).
 */
export function photoPhrase(text, sketch, kb) {
  if (!sketch?.ok || !(sketch.width > 0) || !(sketch.height > 0)) return null;
  const hit = findProduct(text, kb);
  if (!hit) return null;
  const p = resolveProduct(hit.product.name, kb);
  const dims = String(p.dims).split(',');
  const tokens = tokenize(normalize(text), kb), values = parseValues(tokens, kb);
  const cueVal = (re) => { const i = tokens.findIndex((t) => t.kind === 'w' && re.test(t.form)); const v = i >= 0 ? values.find((x) => x.t0 > i && x.t0 - i <= 2 && (x.kind === 'int' || x.kind === 'num')) : null; return v?.nums[0] ?? null; };
  const ratio = sketch.height / sketch.width;
  const round = (x) => Math.round(x / 5) * 5;
  const dflt = (k) => { const d = p.defaults.find(([n]) => n === k); try { return d ? evalExpr(d[1], {}) : null; } catch { return null; } };
  if (dims[0] === 'D' || sketch.outline?.kind === 'circle') {
    const D = cueVal(/^диаметр/) ?? (sketch.scaled ? sketch.width : dflt('D') ?? dflt('L'));
    if (!(D > 0)) return null;
    const H = round(D * ratio);
    return { text: `${text}, диаметр ${round(D)}${dims.includes('H') ? `, высота ${H}` : ''}`, D: round(D), H, scale: sketch.scaled ? 'фото' : 'по пропорции' };
  }
  const named = cueVal(/^длин/), namedH = cueVal(/^высот/);
  let L, H;
  if (named) { L = named; H = namedH ?? round(L * ratio); }
  else if (namedH) { H = namedH; L = round(H / ratio); }
  else if (sketch.scaled) { L = round(sketch.width); H = round(sketch.height); }
  else { L = dflt('L') ?? 1000; H = round(L * ratio); }
  const parts = [`длина ${round(L)}`, ...(dims.includes('H') ? [`высота ${H}`] : [])];
  return { text: `${text.replace(/,?\s*(длин\S*|высот\S*)\s+\d+(\.\d+)?/gi, '')}, ${parts.join(', ')}`, L: round(L), H, scale: sketch.scaled || named || namedH ? 'размер' : 'по пропорции' };
}

const FACE_UV = { top: [0, 1], bottom: [0, 1], front: [0, 2], back: [0, 2], left: [1, 2], right: [1, 2] };
/**
 * Сдвиг команд изделия на off [dx, dy, dz]: места деталей (at, center, from, to), места на гранях (pos, points — по осям
 * грани). Деталь без места стоит в начале координат — ей ставится at = off (угол бруса, центр основания остальных).
 */
export function shiftCommands(commands, off, kb) {
  const add = (p) => p.map((x, k) => x + (off[k] ?? 0));
  return commands.map((c) => {
    const a = { ...(c.args ?? {}) };
    const C = kb.commands.get(c.cmd);
    for (const k of ['at', 'center', 'from', 'to']) {
      if (!Array.isArray(a[k]) || C?.slot.get(k)?.type !== 'vec3') continue;
      a[k] = Array.isArray(a[k][0]) ? a[k].map(add) : add(a[k]);
    }
    if (C?.kind === 'create' && !a.at && !a.center && !a.from && !a.on && !['shaft'].includes(c.cmd)) {
      if (c.cmd === 'torus') { /* тор без места лежит на полу — центр поднят на сечение */ a.at = [off[0], off[1], (off[2] ?? 0) + (a.s ?? 0) / 2]; }
      else if (C.slot.has('at')) a.at = [...off];
    }
    if (['hole', 'holes', 'pocket'].includes(c.cmd)) {
      const [u, v] = FACE_UV[a.face ?? 'top'] ?? [0, 1];
      if (Array.isArray(a.pos)) a.pos = [a.pos[0] + off[u], a.pos[1] + off[v]];
      if (Array.isArray(a.points)) a.points = a.points.map((p) => (p.length === 2 ? [p[0] + off[u], p[1] + off[v]] : add(p)));
    }
    return { ...c, args: a };
  });
}

/**
 * Несколько изделий в одной фразе: части «, ; : и плюс а также» — у каждой своё изделие со своими размерами и
 * модулями. Ставятся в ряд по X с проходом (не меньше 300 мм). → { items: [{ prod, off }], commands, brief } или null.
 */
export function composeProducts(text, kb, { compile = null } = {}) {
  const parts = String(text).split(/[,;:\n]|\s+(?:и|плюс|а также|рядом|ещё|еще)\s+/i).map((x) => x.trim()).filter(Boolean);
  if (parts.length < 2) return null;
  const items = [];
  for (const part of parts) {
    const prod = productOf(part, kb);
    if (prod && prod.via !== 'purpose') items.push({ prod, part });
  }
  // Вся фраза — одно изделие, а «стол 600×300×40» в ней — деталь его схемы (стол фрезерного станка), не отдельный стол.
  const main = productOf(text, kb);
  if (main) {
    const partStems = new Set(main.commands.map((c) => stem(keyOf(c.args?.name ?? '').split(' ')[0])).filter(Boolean));
    for (let i = items.length - 1; i >= 0; i--) {
      const w = stem(String(items[i].prod.word ?? items[i].prod.name).split(/[\s…]/)[0]);
      if (items[i].prod.name !== main.name && partStems.has(w)) items.splice(i, 1);
    }
    // Главное изделие названо дважды («Фланцевое соединение: два фланца … на болтах») — одно изделие.
    for (let i = items.length - 1; i > 0; i--) if (items[i].prod.name === main.name && items.findIndex((x) => x.prod.name === main.name) < i) items.splice(i, 1);
  }
  if (items.length < 2) return null;
  let x = 0;
  const commands = [], brief = [`Набор из ${items.length} изделий: ${items.map((i) => i.prod.title.toLowerCase()).join(', ')} — в ряд с проходом.`];
  for (const it of items) {
    const boxes = compile ? compile(it.prod.commands).bodies.filter((b) => b.isNew).map((b) => b.box) : [];
    const lo = boxes.length ? Math.min(...boxes.map((b) => b[0][0])) : 0, hi = boxes.length ? Math.max(...boxes.map((b) => b[1][0])) : it.prod.params.L ?? 1000;
    const loY = boxes.length ? Math.min(...boxes.map((b) => b[0][1])) : 0;
    it.off = [r3(x - lo), r3(-loY), 0];
    commands.push(...shiftCommands(it.prod.commands, it.off, kb));
    x += hi - lo + Math.max(300, 0.15 * (hi - lo));
    brief.push(...it.prod.brief.map((b) => `${it.prod.title}: ${b.replace(/^[^:]+: /, '')}`).slice(0, 3));
  }
  // Связи изделий набора (rita_rule со scope «pair:A+B», параметры — A_<имя> и B_<имя>): стол и стул, кровать и тумба.
  const pairs = [];
  for (let i = 0; i < items.length; i++) for (let j = 0; j < items.length; j++) {
    if (i === j) continue;
    const A = items[i].prod, B = items[j].prod;
    const scopes = new Set(A.chain.flatMap((a) => B.chain.map((b) => `pair:${a}+${b}`)));
    const vars = { ...Object.fromEntries(Object.entries(A.params).map(([k, v]) => [`A_${k}`, v])), ...Object.fromEntries(Object.entries(B.params).map(([k, v]) => [`B_${k}`, v])) };
    const fill = (t) => String(t ?? '').replace(/\{([^}]+)\}/g, (_, e) => { try { return fmtNum(evalExpr(e, vars)); } catch { return e; } });
    for (const r of (kb.tables?.rule ?? []).filter((x) => scopes.has(x.scope))) {
      let v; try { v = evalExpr(r.cond, vars); } catch { continue; }
      if (v > 0) pairs.push({ id: r.id, level: r.level ?? 'warn', msg: `${A.title} и ${B.title.toLowerCase()}: ${fill(r.msg_ru)}`, advice: r.advice_ru ? fill(r.advice_ru) : null });
    }
  }
  for (const c of pairs) brief.push(`Внимание: ${c.msg}${c.advice ? ` — ${c.advice}` : ''}.`);
  return { items, commands, brief, checks: [...items.flatMap((i) => i.prod.checks), ...pairs] };
}
