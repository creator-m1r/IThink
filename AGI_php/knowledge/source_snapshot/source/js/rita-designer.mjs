/**
 * Решатель проектирования в общем коде (D-328r, docs/product/DESIGN_CONTRACT.md): сайт, приложение для компьютера и телефон считают одним кодом из снимка
 * базы, без сети. Эталон — RitaDesigner.php: `design-check` сверяет, что оба дают одинаковый ответ.
 *
 *   createDesigner(kb)  → { domains(), vars(domain), understand(text), solve(domain, given), options(domain, var, given) }
 *   kb — снимок ({ tables }) или база Риты.
 */
import { evaluateExpression } from './rita-knowledge.mjs';

const MAX_DEPTH = 6;
const num = (v) => (typeof v === 'number' ? v : (String(v).trim() !== '' && Number.isFinite(Number(v)) ? Number(v) : null));
const ratio = (v) => { const m = /^(\d+(?:\.\d+)?):(\d+(?:\.\d+)?)$/.exec(String(v)); return m && Number(m[2]) > 0 ? Number(m[1]) / Number(m[2]) : num(v); };
const round2 = (v) => Math.round(v * 100) / 100;

/** Условие строки → части; неразборчивое → null. */
export function parseCond(cond) {
  const out = [];
  for (const c of String(cond).split(';').map((s) => s.trim()).filter(Boolean)) {
    const m = /^([a-z_]+)\s*(<=|>=|!=|=|<|>)\s*(\S.*)$/u.exec(c);
    if (!m) return null;
    out.push([m[1], m[2], m[3].trim()]);
  }
  return out;
}

export function holds(clauses, ctx) {
  for (const [key, op, want] of clauses) {
    if (!(key in ctx)) return false;
    const have = String(ctx[key]);
    if (op === '=' || op === '!=') {
      if (want.split('|').map((s) => s.trim()).includes(have) !== (op === '=')) return false;
      continue;
    }
    const a = ratio(have), b = ratio(want);
    if (a === null || b === null) return false;
    if (!({ '<': a < b, '>': a > b, '<=': a <= b, '>=': a >= b })[op]) return false;
  }
  return true;
}

const names = (src) => [...new Set(String(src).match(/[a-zA-Z_]\w*\b(?!\s*\()/g) ?? [])].filter((n) => !/^(min|max|round|floor|ceil|abs|sqrt|sin|cos|pi)$/.test(n));

export function createDesigner(kb, { system = 'ESKD' } = {}) {
  const t = kb.tables;
  const rules = t.draw_rule ?? [];
  const active = (cond, known) => { const c = parseCond(cond); return c !== null && holds(c, known); };
  const number = (src, known) => {
    for (const n of names(src)) if (num(known[n] ?? '') === null) return null;
    const vars = Object.fromEntries(Object.entries(known).filter(([, v]) => num(v) !== null).map(([k, v]) => [k, num(v)]));
    try { return evaluateExpression(src, vars); } catch { return null; }
  };
  /** Строка правила: самое частное условие, затем сверенная, уверенная, своя система. */
  const pick = (code, known) => {
    let best = null, top = -1;
    for (const r of t.draw_rule ?? []) {
      if (r.code !== code || (r.system !== system && r.system !== 'BOTH')) continue;
      const c = parseCond(r.cond);
      if (c === null || !holds(c, known)) continue;
      const w = c.length * 100 + r.verified * 10 + r.sure * 5 + (r.system === system ? 1 : 0);
      if (w > top || (w === top && String(r.id) < String(best.id))) { best = r; top = w; }
    }
    return best;
  };
  const value = (c, known, missing) => {
    let v;
    if (c.code !== '') {
      const r = pick(c.code, known);
      if (!r) { missing.push(c.code); return null; }
      const m = /^(-?[\d.]+)\.\.(-?[\d.]+)$/.exec(r.value);
      if (m) v = c.part === 'min' ? Number(m[1]) : c.part === 'max' ? Number(m[2]) : (Number(m[1]) + Number(m[2])) / 2;
      else if (num(r.value) !== null) v = Number(r.value);
      else return r.value;
    } else {
      v = number(c.expr, known);
      if (v === null) return null;
    }
    if (c.snap === '') return v;
    const s = pick(c.snap, known);
    if (!s) { missing.push(c.snap); return null; }
    const up = seriesOf(s, c.snap, known).find((x) => x >= v - 1e-9) ?? beyond(s, v);
    if (up === undefined) { missing.push(`${c.snap} > ${round2(v)}`); return null; }
    return up;
  };
  // Числовой ряд «16;18;20» → [16, 18, 20]; не ряд → null.
  const series = (value) => { const p = String(value).split(';').map((x) => x.trim()); return p.length > 1 && p.every((x) => num(x) !== null) ? p.map(Number) : null; };
  // Ряд лучшей строки, продолженный за края рядами того же стандарта и единицы (П-35, E-59; как RitaDrawRules::pick).
  const seriesOf = (best, code, known) => {
    let list = series(best.value) ?? String(best.value).split(';').map(Number);
    const lo = Math.min(...list), hi = Math.max(...list);
    for (const r of rules) {
      if (r === best || r.code !== code || (r.system !== system && r.system !== 'BOTH') || r.standard !== best.standard || r.unit !== best.unit) continue;
      const c = parseCond(r.cond);
      if (c === null || !holds(c, known)) continue;
      const more = series(r.value);
      if (more) list = [...new Set([...list, ...more.filter((x) => x < lo - 1e-9 || x > hi + 1e-9)])];
    }
    return list.sort((a, b) => a - b);
  };
  // Ряд кончился, а стандарт — ряд предпочтительных чисел (строки series.extendable): продолжение — ряды того же стандарта (П-146, E-66).
  const extendable = new Set(rules.filter((r) => r.code === 'series.extendable').map((r) => String(r.value)));
  const beyond = (best, v) => {
    if (!extendable.has(String(best.standard))) return undefined;
    const all = rules.filter((r) => r.standard === best.standard && r.unit === best.unit && r.code !== 'series.extendable').flatMap((r) => series(r.value) ?? []);
    return [...new Set(all)].sort((a, b) => a - b).find((x) => x >= v - 1e-9);
  };
  const mapped = (map, known) => {
    const out = {};
    for (const pair of String(map).split(';').map((s) => s.trim()).filter(Boolean)) {
      const i = pair.indexOf('='); const name = pair.slice(0, i).trim(), src = pair.slice(i + 1).trim();
      if (typeof known[src] === 'string' && num(known[src]) === null) { out[name] = known[src]; continue; }
      const v = number(src, known);
      if (v === null) return null;
      out[name] = v;
    }
    return out;
  };
  const bodyName = (line) => line.match(/(?:^|\s)name=(\S+)/)?.[1] ?? '';

  const emit = (domain, known) => {
    const out = [];
    for (const e of (t.design_emit ?? []).filter((r) => r.domain === domain)) {
      if (!active(e.cond, known)) continue;
      const [name, times] = e.each ? e.each.split('=').map((s) => s.trim()) : ['', '1'];
      const count = Math.trunc(number(times, known) ?? 0);
      for (let i = 0; i < count; i++) {
        const ctx = name ? { ...known, [name]: i } : known;
        out.push(e.line.replace(/\{([^{}]+)\}/g, (all, src) => { const v = number(src, ctx); return v === null ? String(ctx[src] ?? all) : String(round2(v)); }));
      }
    }
    return out;
  };

  /** Нормы области и что с ними: изделие соответствует только применённым. */
  const norms = (domain) => (t.design_norm ?? []).filter((r) => r.domain === domain).map(({ standard, covers, kind, state, note }) => ({ standard, covers, kind, state, note }));

  function solve(domain, given = {}, depth = 0) {
    const d = (t.design_domain ?? []).find((r) => r.domain === domain);
    if (!d || depth > MAX_DEPTH) return { domain, state: 'blocked', values: {}, ask: [], missing: [domain], limits: [], trace: [], assumed: [], rcl: [], norms: [] };
    const vars = (t.design_var ?? []).filter((r) => r.domain === domain);
    const known = { ...given }; const assumed = [], trace = [], rcl = []; let ask = [], missing = []; const limits = [];
    for (const v of vars) if (v.kind !== 'calc' && !(v.var in known) && v.dflt !== '') { known[v.var] = num(v.dflt) ?? v.dflt; assumed.push(v.var); }
    const calcs = (t.design_calc ?? []).filter((r) => r.domain === domain).sort((a, b) => a.n - b.n || String(a.id).localeCompare(String(b.id)));
    const children = (t.design_child ?? []).filter((r) => r.domain === domain).sort((a, b) => a.n - b.n);
    const done = new Set();
    for (let moved = true; moved;) {
      moved = false;
      for (const c of calcs) {
        if (c.var in known || !active(c.cond, known)) continue;
        const v = value(c, known, missing);
        if (v === null) continue;
        known[c.var] = v; moved = true;
        trace.push({ var: c.var, value: v, why: c.why, source: c.source, verified: c.verified === 1 });
      }
      for (const k of children) {
        if (done.has(k.n) || !active(k.cond, known)) continue;
        const input = mapped(k.map, known);
        if (input === null) continue;
        // Заданное «префикс_величина» закрепляет величину дочерней области (П-216, как RitaDesigner.php).
        const pre = `${k.prefix}_`;
        for (const [gk, gv] of Object.entries(given)) if (gk.startsWith(pre) && !(gk.slice(pre.length) in input)) input[gk.slice(pre.length)] = gv;
        done.add(k.n); moved = true;
        const r = solve(k.child, input, depth + 1);
        for (const [n, v] of Object.entries(r.values)) known[`${k.prefix}_${n}`] = v;
        trace.push(...r.trace.map((x) => ({ ...x, var: `${k.prefix}_${x.var}` })));
        ask.push(...r.ask.map((a) => ({ ...a, var: `${k.prefix}.${a.var}` })));
        missing.push(...r.missing.map((m) => `${k.prefix}.${m}`));
        limits.push(...r.limits); assumed.push(...r.assumed.map((a) => `${k.prefix}.${a}`)); rcl.push(...r.rcl);
      }
    }
    for (const v of vars) if (v.kind !== 'calc' && !(v.var in known)) ask.push({ var: v.var, title: v.title, unit: v.unit, options: v.options.split('|').filter(Boolean), dflt: v.dflt });
    for (const l of (t.design_limit ?? []).filter((r) => r.domain === domain)) {
      if (!active(l.cond, known)) continue;
      const a = number(l.lhs, known), b = number(l.rhs, known);
      if (a === null || b === null) continue;
      if (!({ '<=': a <= b, '>=': a >= b, '<': a < b, '>': a > b })[l.op]) limits.push({ rule: l.id, have: Math.round(a * 1000) / 1000, op: l.op, want: Math.round(b * 1000) / 1000, why: l.why, source: l.source });
    }
    const open = d.goals.split(' ').filter((g) => g && !(g in known));
    if (open.length && !ask.length) missing.push(...open);
    missing = [...new Set(missing)];
    const state = ask.length && open.length ? 'ask' : open.length || missing.length ? 'blocked' : limits.length ? 'violated' : 'done';
    let out = rcl;
    if (state === 'done' || state === 'violated') {
      // Целое решает компоновку (П-142, E-61): одноимённое тело области заменяет тело её дочерней области.
      const own = emit(domain, known);
      const names = new Set(own.map(bodyName).filter(Boolean));
      out = [...rcl.filter((l) => !names.has(bodyName(l))), ...own];
    }
    // Одно и то же тело дважды — одно тело (П-141, E-61), как в RitaDesigner.php.
    return { domain, state, values: known, ask, missing, limits, trace, assumed, rcl: [...new Set(out)], norms: norms(domain) };
  }

  /** Весь диапазон: каждый вариант решается заново, годные впереди. */
  function options(domain, name, given = {}) {
    const v = (t.design_var ?? []).find((r) => r.domain === domain && r.var === name);
    const out = (v?.options ?? '').split('|').filter(Boolean).map((option) => { const r = solve(domain, { ...given, [name]: option }); return { option, state: r.state, values: r.values, limits: r.limits, missing: r.missing }; });
    return out.sort((a, b) => (a.state !== 'done') - (b.state !== 'done'));
  }

  // Единицы (П-48, E-63): запись → { dim: {база: степень}, f: множитель к базе }. Формы — rita_si_unit, записи областей — rita_unit_alias.
  const siForm = new Map((t.si_unit ?? []).map((r) => [String(r.form), { base: String(r.base), f: Number(r.num) / Number(r.den) }]));
  const alias = new Map((t.unit_alias ?? []).map((r) => [String(r.form), String(r.same)]));
  const unitCache = new Map();
  const mul = (a, b, s = 1) => { const dim = { ...a.dim }; for (const [k, v] of Object.entries(b.dim)) { dim[k] = (dim[k] ?? 0) + s * v; if (!dim[k]) delete dim[k]; } return { dim, f: a.f * b.f ** s }; };
  function unitOf(src, base = false, depth = 0) {
    const u = String(src ?? '').trim();
    if (!u || depth > 4) return null;
    const key = `${base}|${u}`;
    if (unitCache.has(key)) return unitCache.get(key);
    let out = null;
    const name = alias.get(u) ?? u;
    const form = siForm.get(name);
    // Известная форма с другой основой: «тонн» → кг × 1000. Своя основа («об/мин», «Н·м») раскладывается на атомы.
    const atoms = base || !!form;
    const parts = name.split(/\s+в\s+|\/(?=[^/]*$)/u);
    if (form && form.base !== name) { const b = unitOf(form.base, true, depth + 1); out = b ? { dim: b.dim, f: b.f * form.f } : null; }
    else if (parts.length === 2 && parts[0] && parts[1]) {
      const a = unitOf(parts[0], atoms, depth + 1), b = unitOf(parts[1], atoms, depth + 1);
      out = a && b ? mul(a, b, -1) : null;
    } else if (/[·*]/u.test(name)) {
      out = name.split(/[·*]/u).reduce((acc, p) => { const x = unitOf(p, atoms, depth + 1); return acc && x ? mul(acc, x) : null; }, { dim: {}, f: 1 });
    } else {
      const pow = /^(.+?)([²³23])$/u.exec(name);
      if (pow && !form) { const b = unitOf(pow[1], base, depth + 1); const n = '²2'.includes(pow[2]) ? 2 : 3; out = b ? { dim: Object.fromEntries(Object.entries(b.dim).map(([k, v]) => [k, v * n])), f: b.f ** n } : null; }
      else if (form || base) out = { dim: { [name]: 1 }, f: form ? form.f : 1 }; // единица-основа или атом записи основы
    }
    unitCache.set(key, out);
    return out;
  }
  const sameDim = (a, b) => { const ka = Object.keys(a.dim), kb = Object.keys(b.dim); return ka.length === kb.length && ka.every((k) => a.dim[k] === b.dim[k]); };
  const siLow = new Map(); for (const [k, v] of siForm) if (!siLow.has(k.toLowerCase())) siLow.set(k.toLowerCase(), k);
  const unitIn = (u) => unitOf(siForm.has(u) || alias.has(u) ? u : (siLow.get(u) ?? u));
  // Единица сразу после числа: «тонн в час», «т/ч», «кВт», «м3», «метров»; длинное — первым.
  const UNIT_AFTER = /^\s*([a-zа-яё]+[²³23]?(?:[/·*][a-zа-яё]+[²³23]?)*(?:\s+в\s+[a-zа-яё]+)?)/iu;
  function unitAfter(text, at) {
    const m = UNIT_AFTER.exec(text.slice(at));
    if (!m) return null;
    const words = m[1];
    for (const cand of [words, words.replace(/\s+в\s+[a-zа-яё]+$/iu, '')]) { const u = unitIn(cand); if (u && Object.keys(u.dim).length) return u; }
    return null;
  }
  /** Число в единице величины: единица названа и совпала по размерности — перевод, иная размерность — null, не названа — как есть. */
  function inUnit(value, said, varUnit) {
    if (!said) return value;
    const want = unitOf(varUnit);
    if (!want) return value;
    return sameDim(said, want) ? value * said.f / want.f : null;
  }
  const norm = (s) => String(s ?? '').toLowerCase().replace(/ё/g, 'е');
  // Основа слова области: конечная гласная длинного слова отбрасывается («нория» → «нори», ловит «норию»).
  const stemWord = (w) => (w.length >= 5 && /[аяоеиуыю]$/u.test(w) ? w.slice(0, -1) : w);
  // Окончание в образце — любые буквы: «давлен[иея]*» не ловил «давлением» (П-48).
  const looseCue = (cue) => norm(cue).replace(/\[[а-я]+\]\*/gu, '[а-я]*');
  const titleStems = (title) => norm(title).split(/[^а-яa-z]+/u).filter((w) => w.length >= 5).map((w) => w.slice(0, Math.max(4, w.length - 2)));

  /** Фраза человека → область и всё, что в ней уже сказано. Слова, образцы и названия величин — данные области (П-48, E-63). */
  function understand(text) {
    const low = norm(text);
    const doms = t.design_domain ?? [];
    // Слова области — её список и слова названия («Бак вертикальный» → «вертикальн»).
    const wordsOf = new Map(doms.map((d) => [d.domain, [...new Set([...String(d.words ?? '').split(',').map((w) => stemWord(norm(w).trim())), ...titleStems(d.title)].filter(Boolean))]]));
    const df = new Map(); for (const ws of wordsOf.values()) for (const w of ws) df.set(w, (df.get(w) ?? 0) + 1);
    // Слово, общее для многих областей («бункер», «вал»), весит меньше редкого («шпонк», «нори»); главное (первое) слово
    // области весит вдвое; при равенстве — область уже (меньше слов): «бункер для зерна» — бункер, а не бункер с питателем.
    // Ещё при равенстве — область, чьё слово во фразе раньше: «нория с цепным органом» — нория (предмет фразы идёт первым).
    let best = null, top = 0, first = Infinity, size = Infinity;
    for (const d of doms) {
      const ws = wordsOf.get(d.domain);
      const hit = ws.filter((w) => low.includes(w));
      const score = hit.reduce((s, w) => s + (w === ws[0] ? 1.5 : 1) / df.get(w), 0);
      const pos = Math.min(Infinity, ...hit.map((w) => low.indexOf(w)));
      const tie = score > 0 && Math.abs(score - top) <= 1e-9;
      if (score > top + 1e-9 || (tie && (pos < first || (pos === first && ws.length < size)))) { best = d; top = score; first = pos; size = ws.length; }
    }
    if (!best) return null;
    const given = {}, used = new Set();
    const NUM = '(\\d+(?:[.,]\\d+)?)';
    const vars = (t.design_var ?? []).filter((r) => r.domain === best.domain && r.kind !== 'calc');
    const hits = [];
    for (const v of vars.filter((r) => r.cue)) {
      const options = String(v.options ?? '').split('|').map((o) => o.trim()).filter(Boolean);
      if (v.kind === 'choice' && !v.cue.includes('{n}')) {
        // Пара «слово:вариант» или «вариант:слово» — вариант та сторона, что есть в списке вариантов.
        for (const pair of v.cue.split('|')) {
          const parts = pair.split(':').map((s) => s.trim()).filter(Boolean);
          const opt = parts.find((p) => options.includes(p));
          const word = parts.find((p) => p !== opt);
          if (!opt || !word) continue;
          try { if (new RegExp(looseCue(word), 'u').test(low)) { given[v.var] ??= opt; } } catch { if (low.includes(norm(word))) given[v.var] ??= opt; }
        }
        continue;
      }
      let re; try { re = new RegExp(looseCue(v.cue).replaceAll('{n}', NUM), 'gud'); } catch { continue; }
      for (const m of low.matchAll(re)) {
        const gi = m.slice(1).findIndex((g) => g !== undefined);
        if (gi >= 0) hits.push({ v, len: m[0].length, raw: m[gi + 1], at: m.indices[gi + 1][1], options });
      }
    }
    // Длинный образец точнее короткого: «пробное давление 2» — пробному давлению, а не давлению.
    hits.sort((a, b) => b.len - a.len);
    for (const h of hits) {
      if (used.has(h.at) || h.v.var in given) continue;
      if (h.v.kind === 'choice') { const o = h.options.find((x) => Number(x) === Number(h.raw.replace(',', '.'))); if (o) { given[h.v.var] = o; used.add(h.at); } continue; }
      const value = inUnit(Number(h.raw.replace(',', '.')), unitAfter(low, h.at), h.v.unit);
      if (value === null) continue;
      given[h.v.var] = value; used.add(h.at);
    }
    // Число без своего образца: величина, чьи слова названия стоят перед числом (больше слов — точнее); с единицей —
    // только той же размерности, и тогда единственная такая величина берётся и без слов (П-48).
    for (const m of low.matchAll(new RegExp(NUM, 'gu'))) {
      const at = m.index + m[0].length;
      if (used.has(at)) continue;
      const said = unitAfter(low, at);
      const free = vars.filter((v) => v.kind !== 'choice' && !(v.var in given) && (!said || (unitOf(v.unit) && sameDim(unitOf(v.unit), said))));
      const before = low.slice(Math.max(0, m.index - 40), m.index).split(/[,;:]/u).pop();
      const scored = free.map((v) => ({ v, s: titleStems(v.title).filter((w) => before.includes(w)).length }));
      const topS = Math.max(0, ...scored.map((x) => x.s));
      const named = scored.filter((x) => x.s === topS && topS > 0);
      const pick = named.length === 1 ? named[0].v : (said && free.length === 1 ? free[0] : null);
      if (pick) { const value = inUnit(Number(m[1].replace(',', '.')), said, pick.unit); if (value !== null) { given[pick.var] = value; used.add(at); } }
    }
    return { domain: best.domain, title: best.title, given };
  }

  /** Что человек может задать в области: для экрана выбора. */
  const vars = (domain) => (t.design_var ?? []).filter((r) => r.domain === domain && r.kind !== 'calc').map((v) => ({ var: v.var, title: v.title, unit: v.unit, options: v.options.split('|').filter(Boolean), dflt: v.dflt }));
  const domains = () => (t.design_domain ?? []).map(({ domain, kind, title }) => ({ domain, kind, title }));
  return { domains, vars, understand, solve, options };
}
