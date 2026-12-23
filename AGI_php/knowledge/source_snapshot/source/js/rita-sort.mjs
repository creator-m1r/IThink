/**
 * Рита — сортировщик: фраза (рассуждение модели, команда человека или агента, в том числе сокращениями) → команды
 * RCL. Стадии — таблица rita_stage, всё знание — таблицы базы (rita-kb.mjs), настройки — rita_param:
 *
 *   normalize, tokens, values  — rita-text.mjs;
 *   match    — словарь: сочетания (длинные первыми), слова (exact → prefix → stem), стоп-формы; имена тел сцены;
 *   anchors  — опоры команд: слова команд и названия деталей (деталь после предлога — ссылка); близкие — одна опора;
 *   spans    — участок опоры; опора-деталь без чисел и подсказок — ссылка предыдущей команды («по углам основания»);
 *   features — признаки участка; score — линейная модель (веса + выученные поправки), top_k команд;
 *   slots    — значения → параметры: тип, подсказки рядом (сила убывает с расстоянием), составные значения,
 *              количество перед словом команды, числа без подсказки — по порядку; перечисления, ссылки, имя;
 *   choose   — счёт + полнота − недостающее; итоговая раскладка значений — общая для всех опор участка (число может
 *              уйти к соседней команде, если подсказка ведёт туда: «шайба Ø24 с отверстием Ø13, толщина 3»);
 *   output   — команды { cmd, args, score, margin, missing, why }, непонятые слова, неиспользованные числа, ход разбора.
 *
 * sortText(text, kb, { scene, trace }) — scene.bodies [{ id, name }] — тела модели: их имена узнаются в тексте.
 * Без DOM: работает в браузере, приложении, на телефоне и в node (тесты, обучение).
 */
import { splitClauses, tokenize, parseValues, stem } from './rita-text.mjs';
import { parseValue } from './rita-rcl.mjs';

const VALUE_TYPES = new Set(['len', 'int', 'angle', 'vec2', 'vec3', 'pts', 'steps', 'stations', 'thread']);
const SELF_KINDS = new Set(['thread', 'angle', 'pts', 'pts3', 'stations']);
const ADJ_KINDS = new Set(['dir', 'flag', 'shape', 'mat']);
const DIR_SHORT = Object.freeze({ top: 'верх', bottom: 'низ', front: 'перед', back: 'зад', left: 'лев', right: 'прав' });
const r2 = (x) => Math.round(x * 100) / 100;

/** Разбор участка: токены, значения, попадания словаря. */
function analyse(text, kb, scene) {
  const tokens = tokenize(text, kb);
  const values = parseValues(tokens, kb);
  const hits = match(tokens, values, kb, scene);
  return { text, tokens, values, hits };
}

/** match: словарь и имена тел сцены. */
function match(tokens, values, kb, scene) {
  const hits = [];
  const covered = new Set();
  const free = (t) => t && t.kind === 'w' && t.val === undefined;
  const mk = (e, i, j) => ({ t0: i, t1: j, w0: tokens[i].wi, w1: tokens[j].wi, concept: e.concept, kind: e.kind, value: e.value, w: Number(e.w), form: e.form, mode: e.mode });
  for (let i = 0; i < tokens.length; i++) {
    const t = tokens[i];
    if (!free(t) || covered.has(i)) continue;
    let len = 0;
    const found = [];
    for (const p of kb.phrases(t.stem)) {
      if (len && p.words < len) break;
      let ok = true;
      for (let q = 0; q < p.stems.length; q++) {
        const u = tokens[i + q];
        const last = q === p.stems.length - 1;
        if (!free(u) || covered.has(i + q)) { ok = false; break; }
        const same = p.mode === 'exact' ? u.form === p.forms[q] : u.stem === p.stems[q] || u.form === p.stems[q] || (last && p.mode === 'prefix' && u.stem.startsWith(p.stems[q]));
        if (!same) { ok = false; break; }
      }
      if (ok) { len = p.words; found.push(p); }
    }
    if (!found.length) continue;
    for (const p of found) hits.push(mk(p, i, i + len - 1));
    for (let q = i; q < i + len; q++) covered.add(q);
  }
  for (let i = 0; i < tokens.length; i++) {
    const t = tokens[i];
    if (!free(t) || covered.has(i)) continue;
    const ents = kb.lookup(t);
    const stop = ents.some((e) => e.mode === 'exact' && e.kind === 'noise');
    const best = new Map();
    for (const e of stop ? ents.filter((x) => x.kind === 'noise') : ents) if (!best.has(e.concept) || best.get(e.concept).w < e.w) best.set(e.concept, e);
    for (const e of best.values()) hits.push(mk(e, i, i));
    for (const b of scene) {
      if (b.words.includes(t.stem) || t.form === b.key) hits.push({ ...mk({ concept: `body:${b.id}`, kind: 'body', value: b.name, w: 1, form: t.form, mode: 'scene' }, i, i) });
    }
  }
  // Слово — и деталь, и подсказка («стенка 2 мм»): если сразу за ним число, это подсказка.
  const nextIsValue = (h) => { const n = tokens[h.t1 + 1]; return n && n.val !== undefined; };
  return hits.filter((h) => !(h.kind === 'part' && nextIsValue(h) && hits.some((x) => x !== h && x.t0 === h.t0 && x.kind === 'cue')))
    .sort((a, b) => a.t0 - b.t0 || b.w - a.w);
}

/** Предлог перед словом (прилагательные, шум и артикли между ними пропускаются) → роль или null. */
function prepOf(h, cl) {
  for (let i = h.t0 - 1; i >= 0; i--) {
    const t = cl.tokens[i];
    // Счётное число между предлогом и деталью («на двух кронштейнах») — пропускаем.
    if (t.val !== undefined && cl.values[t.val]?.kind === 'int' && cl.values[t.val].t0 === i && i === h.t0 - 1) continue;
    if (t.kind !== 'w' || t.val !== undefined) return null;
    const hs = cl.hits.filter((x) => x.t0 <= i && x.t1 >= i);
    const prep = hs.find((x) => x.kind === 'prep');
    if (prep) return prep.value;
    if (hs.length && hs.every((x) => ADJ_KINDS.has(x.kind) || x.kind === 'noise')) continue;
    return null;
  }
  return null;
}

/** Прилагательное-направление прямо перед деталью («левая стойка») — часть имени, а не грань. */
function dirBefore(h, cl) {
  const t = cl.tokens[h.t0 - 1];
  if (!t || t.kind !== 'w') return null;
  return cl.hits.find((x) => x.t1 === h.t0 - 1 && x.kind === 'dir' && DIR_SHORT[x.value]) ?? null;
}
const isAdjOfRef = (h, cl) => !!DIR_SHORT[h.value] && cl.hits.some((x) => x.t0 === h.t1 + 1 && (x.kind === 'part' || x.kind === 'body'));

/** anchors + spans. */
function anchorsOf(cl, kb) {
  const { hits, values, tokens } = cl;
  for (const h of hits) if (h.kind === 'part' || h.kind === 'body' || h.kind === 'cmd') h.prep = prepOf(h, cl);
  // Слово создания после предлога — ссылка на деталь, а не новая деталь: «на передней грани кубика», «поставь на цилиндр».
  for (const h of hits) if (h.kind === 'cmd' && h.prep && kb.commands.get(h.value)?.kind === 'create') Object.assign(h, { kind: 'part', value: h.form, concept: `part:${h.form}` });
  const cands = hits.filter((h) => h.kind === 'cmd' || (h.kind === 'part' && !h.prep));
  // Строка из одного цвета или материала («Металл, матовый», «Красный») — покраска последней детали.
  const mat = !cands.length && kb.commands.has('color') && hits.find((h) => h.kind === 'mat');
  if (mat) cands.push({ ...mat, kind: 'cmd', concept: 'cmd:color', value: 'color', w: 1, form: 'color', inherited: true });
  const groups = [];
  const merge = kb.param('anchor_merge', 3);
  for (const h of cands) {
    const g = groups.at(-1);
    const between = g && values.some((v) => v.t0 > g.t1 && v.t0 < h.t0 && v.kind !== 'int' && v.kind !== 'count');
    // Запятая разделяет команды («покрась основание в серый, ножки — в бежевый»); тире и двоеточие — нет («Стойка — цилиндр»).
    const comma = g && tokens.slice(g.t1 + 1, h.t0).some((t) => t.form === ',' || t.form === ';');
    // Деталь и операция над ней через «с» / «под» — две команды: «фланец под вал 40», «плита с отверстием Ø10».
    const feature = h.kind === 'cmd' && kb.commands.get(h.value)?.kind === 'feature';
    const modifier = g && feature && g.hits.every((x) => x.kind === 'part')
      && (/^(под|with|for)\s/.test(h.form) || hits.some((x) => x.kind === 'prep' && x.value === 'with' && x.t0 > g.t1 && x.t0 < h.t0));
    if (g && (h.t0 <= g.t1 || (h.w0 - g.w1 <= merge && !between && !comma && !modifier))) { g.hits.push(h); g.t1 = Math.max(g.t1, h.t1); g.w1 = Math.max(g.w1, h.w1); }
    else groups.push({ hits: [h], t0: h.t0, t1: h.t1, w0: h.w0, w1: h.w1, refHits: [] });
  }
  // Участки: от опоры до следующей.
  groups.forEach((g, k) => {
    g.a = k ? g.t0 : 0;
    // Число и прилагательные прямо перед словом команды — к ней («4 сквозных отверстия»); у детали — нет.
    if (k > 0 && g.hits.some((h) => h.kind === 'cmd')) {
      let i = g.t0 - 1;
      while (i > groups[k - 1].t1) {
        const t = tokens[i];
        if (t.val !== undefined) { const v = values[t.val]; if (v.kind === 'int' || v.kind === 'count') { g.a = v.t0; i = v.t0 - 1; continue; } break; }
        if (t.kind === 'w') { const hs = hits.filter((x) => x.t0 <= i && x.t1 >= i); if (hs.length && hs.every((x) => ADJ_KINDS.has(x.kind))) { g.a = i; i--; continue; } }
        if (t.kind === 's' && t.form !== ',') { i--; continue; }
        break;
      }
    }
  });
  groups.forEach((g, k) => { g.b = k + 1 < groups.length ? groups[k + 1].a - 1 : tokens.length - 1; });
  for (const g of groups) spanOf(g, cl);
  return groups;
}

/** Значения, попадания и текст участка опоры; номер в имени («ножка 1:»). */
function spanOf(g, cl) {
  const { hits, values, tokens } = cl;
  {
    g.spanValues = values.filter((v) => v.t0 >= g.a && v.t0 <= g.b);
    g.spanHits = hits.filter((h) => h.t0 >= g.a && h.t0 <= g.b);
    g.text = tokens.slice(g.a, g.b + 1).map((t) => t.form).join(' ');
    // Имя с номером: «ножка 1:», «Косынка 2 3 —», «Труба 5 —» — числа после названия перед «:» / «—» / «)» — часть
    // имени, а не количество и не размер.
    const part = g.hits.filter((h) => h.kind === 'part' || h.kind === 'cmd').sort((a, b) => a.t0 - b.t0)[0];
    if (part) {
      const nums = [];
      let k = part.t1 + 1;
      while (nums.length < 3 && tokens[k]?.val !== undefined && values[tokens[k].val].kind === 'int' && values[tokens[k].val].t0 === k && values[tokens[k].val].t1 === k) { nums.push(values[tokens[k].val]); k++; }
      if (nums.length && [':', '—', ')'].includes(tokens[k]?.form)) {
        for (const v of nums) v.nameIndex = true;
        if (g.hits.some((h) => h.kind === 'part')) g.nameIndex = nums.map((v) => v.nums[0]).join('_');
      }
    }
    // Число прямо перед ссылкой на деталь — сколько их, а не размер: «полка на двух кронштейнах».
    for (const h of g.spanHits) {
      if ((h.kind !== 'part' && h.kind !== 'body') || !h.prep) continue;
      const t = tokens[h.t0 - 1];
      if (t?.val !== undefined && values[t.val].kind === 'int' && values[t.val].t1 === h.t0 - 1) values[t.val].refCount = true;
    }
  }
  return g;
}

/**
 * Опора-деталь без слова команды — новая деталь, только если для неё есть полная команда построения («Основание
 * 300×200×20»). Иначе это ссылка предыдущей команды вместе со своим участком: «отверстия по углам основания с отступом
 * 20» — «основания» и «отступом 20» относятся к отверстиям.
 */
function refineGroups(groups, cl, kb, scene) {
  // «Чашка — керамика», «Корпус из пластика», «Сумка — тёмно-серый»: деталь без размеров и материал — покраска детали.
  for (const g of groups) {
    // Материал — отдельным словом: «держателя» совпадает и с «дерев…», но это то же слово, что деталь.
    const mat = g.spanHits.some((h) => h.kind === 'mat' && !g.hits.some((p) => p.t0 <= h.t0 && p.t1 >= h.t0));
    const isCreate = (h) => h.kind === 'cmd' && kb.commands.get(h.value)?.kind === 'create';
    if (!kb.commands.has('color') || g.hits.some((h) => h.kind !== 'part' && !isCreate(h)) || !mat) continue;
    if (g.spanValues.some((v) => !v.nameIndex && !v.refCount)) continue;
    // «Кубик — красный»: слово создания здесь — ссылка на уже построенную деталь.
    for (const h of g.hits) if (isCreate(h)) Object.assign(h, { kind: 'part', value: h.form, concept: `part:${h.form}` });
    g.refHits.push(...g.hits);
    g.hits = [{ kind: 'cmd', concept: 'cmd:color', value: 'color', w: 1, form: 'color', t0: g.t0, t1: g.t0, w0: g.w0, w1: g.w0, inherited: true }];
  }
  for (let k = 1; k < groups.length; k++) {
    const g = groups[k];
    if (g.hits.some((h) => h.kind !== 'part')) continue;
    const scores = scoreCommands(featuresOf(g, cl, kb), kb).filter((s) => kb.commands.get(s.cmd).kind === 'create').slice(0, kb.param('top_k', 3));
    // Своя деталь — только со своими размерами (по подсказке или знаком ×), а не с числом соседней команды.
    if (scores.some((s) => { const e = evaluate(s, g, cl, kb, scene, { own: true }); return !e.missing.length && e.strong > 0; })) continue;
    const prev = groups[k - 1];
    // Пропущенный глагол: «покрась основание в серый, ножки — в бежевый» — у детали свои значения, а команда — та же,
    // что у предыдущей опоры (глагол, не создание детали).
    let verb = prev.hits.find((h) => h.kind === 'cmd' && kb.commands.get(h.value)?.kind !== 'create');
    if (!verb) {
      // «Ножки — из стали, столешница — в бежевый»: глагола нет, но команда предыдущей опоры — не создание детали.
      const best = scoreCommands(featuresOf(prev, cl, kb), kb).slice(0, kb.param('top_k', 3)).map((x) => evaluate(x, prev, cl, kb, scene)).sort((a, b) => b.total - a.total)[0];
      if (best && kb.commands.get(best.cmd)?.kind !== 'create') verb = { kind: 'cmd', concept: `cmd:${best.cmd}`, value: best.cmd, w: 1, form: best.cmd };
    }
    const own = g.spanValues.length || g.spanHits.some((h) => !g.hits.includes(h) && !['prep', 'noise', 'part', 'body'].includes(h.kind));
    const comma = [',', ';'].includes(cl.tokens[g.t0 - 1]?.form);
    if (verb && own && comma) { g.hits.unshift({ ...verb, t0: g.t0, t1: g.t0, w0: g.w0, w1: g.w0, inherited: true }); continue; }
    prev.refHits.push(...g.hits, ...g.refHits);
    prev.b = g.b;
    spanOf(prev, cl);
    groups.splice(k, 1); k--;
  }
  return groups;
}

/** Признаки участка. */
function featuresOf(g, cl, kb) {
  const f = new Map();
  const add = (k, v) => f.set(k, r2((f.get(k) ?? 0) + v));
  for (const h of g.spanHits) {
    if (h.kind === 'cmd' || h.kind === 'part') add(g.hits.includes(h) ? h.concept : 'ref:body', g.hits.includes(h) ? h.w : 1);
    else if (h.kind === 'body') add('ref:body', 1);
    else if (h.kind !== 'prep' && h.kind !== 'noise') add(h.concept, h.w);
  }
  if (g.refHits.length) add('ref:body', g.refHits.length);
  for (const v of g.spanValues) if (!v.nameIndex && !v.refCount) f.set(`val:${v.kind}`, 1);
  const wf = kb.param('word_feature', 0.3);
  for (const t of cl.tokens) if (t.kind === 'w' && t.val === undefined && t.i >= g.a && t.i <= g.b) f.set(`w:${t.stem}`, wf);
  return f;
}

/** Линейная модель: команда → счёт. */
function scoreCommands(f, kb) {
  const s = new Map();
  for (const [feat, v] of f) for (const [t, w] of kb.targets(feat)) {
    if (!t.startsWith('cmd:')) continue;
    const c = t.slice(4);
    if (kb.commands.has(c)) s.set(c, (s.get(c) ?? 0) + v * w);
  }
  return [...s].map(([cmd, score]) => ({ cmd, score: r2(score) })).sort((a, b) => b.score - a.score);
}

/** Значение для параметра его типа. */
function valueFor(type, v) {
  if (type === 'thread') return v.thread;
  if (type === 'vec3' && v.kind === 'pts3') return v.nums; // одинаковые детали в нескольких точках
  if (type === 'vec2' || type === 'vec3') return v.nums.slice(0, type === 'vec2' ? 2 : 3);
  if (type === 'pts') return v.kind === 'pts' || v.kind === 'pts3' ? v.nums : [v.nums];
  if (type === 'steps') return v.kind === 'dlen' ? [v.nums] : v.nums;
  if (type === 'stations') return v.nums;
  return v.nums[0];
}

/** Сила подсказки для значения: лучшая из подсказок участка (по расстоянию в словах). */
function cueScore(C, slot, v, cl, kb) {
  const before = [0, kb.param('cue_before_1', 1), kb.param('cue_before_2', 0.6), kb.param('cue_before_3', 0.35), kb.param('cue_before_4', 0.2)];
  const after = [0, kb.param('cue_after_1', 0.5), kb.param('cue_after_2', 0.25)];
  const counter = [0, kb.param('cnt_after_1', 1.2), kb.param('cnt_after_2', 0.5)];
  let best = 0, by = null;
  for (const h of cl.hits) {
    if (h.kind === 'part' || h.kind === 'body' || h.kind === 'noise' || h.kind === 'prep') continue;
    const d = h.w1 < v.w0 ? Math.round(v.w0 - h.w1) : h.w0 > v.w1 ? -Math.round(h.w0 - v.w1) : 0;
    // Счётное слово («3 ряда», «4 штуки») относится к числу перед ним.
    const p = h.kind === 'cnt' ? (d < 0 ? counter[-d] ?? 0 : d > 0 ? kb.param('cnt_before', 0.15) * (d === 1) : 0) : d > 0 ? before[d] ?? 0 : d < 0 ? after[-d] ?? 0 : 0;
    if (!p) continue;
    for (const cs of kb.cueSlots(h.concept)) {
      if (cs.slot !== slot || (cs.command !== C.name && cs.command !== '*')) continue;
      const s = cs.w * h.w * p;
      if (s > best) { best = s; by = h; }
    }
  }
  return { score: best, by };
}

/** Кандидаты «значение → параметр» команды C опоры g (значения всего участка; за пределами опоры — только по подсказке). */
function valueCandidates(C, g, cl, kb, { own = false } = {}) {
  const out = [];
  const cross = kb.param('span_cross', 1);
  const word = (i, d) => { for (let k = i + d; k >= 0 && k < cl.tokens.length; k += d) { const t = cl.tokens[k]; if (t.kind === 'w' && t.val === undefined) return t.stem; if (t.kind === 'n') return null; } return null; };
  for (const v of cl.values) {
    if (v.nameIndex || v.refCount) continue;
    const inSpan = v.t0 >= g.a && v.t0 <= g.b;
    if (own && !inSpan) continue;
    const combo = kb.combo(C.name, v.kind);
    if (combo && inSpan && combo.slots.every((s) => C.slot.has(s))) out.push({ g, v, slots: combo.slots, score: r2(combo.w + 1), why: `составное значение ${v.kind}` });
    const prev = word(v.t0, -1), next = word(v.t1, 1);
    for (const s of C.slots) {
      if (!VALUE_TYPES.has(s.type) || s.type === 'steps') continue;
      // Координата относится к числам после слова «координаты», а не к
      // размеру детали, который обычно стоит перед этой подсказкой.
      if (s.slot === 'at' && cl.hits.some((h) => (h.concept === 'cue:at' || h.concept === 'cue:origin') && v.t1 < h.t0)) continue;
      const f = kb.fit(v.kind, s.type);
      if (f <= 0) continue;
      const cue = cueScore(C, s.slot, v, cl, kb);
      let extra = 0;
      if (s.slot === 'count' && ((v.kind === 'int' && g.hits.some((h) => (h.kind === 'cmd' || h.kind === 'part') && h.w0 - v.w1 >= 1 && h.w0 - v.w1 <= 2)) || v.kind === 'count')) extra = kb.param('count_before', 3);
      // Значение, которое само говорит, что оно такое (M8, 90°, несколько точек), — без подсказки.
      else if (SELF_KINDS.has(v.kind) && f >= 1) extra = kb.param('self_kind', 2.5);
      const target = `slot:${C.name}.${s.slot}`;
      const learned = (prev ? kb.w(`prev:${prev}`, target) : 0) + (next ? kb.w(`next:${next}`, target) : 0);
      if (cue.score > 0 || extra > 0) {
        out.push({ g, v, slots: [s.slot], score: r2(f + cue.score + extra + learned - (inSpan ? 0 : cross)),
          why: extra ? (SELF_KINDS.has(v.kind) ? `значение ${v.kind}` : 'количество перед словом команды') : `подсказка «${cue.by.form}»${inSpan ? '' : ' (из соседнего участка)'}`, feats: [prev && `prev:${prev}`, next && `next:${next}`].filter(Boolean) });
      } else if (inSpan) {
        out.push({ g, v, slots: [s.slot], score: r2(kb.param('order_fit', 0.6) * f * (1 - 0.03 * s.ord) + learned), why: 'по порядку параметров', weak: true,
          feats: [prev && `prev:${prev}`, next && `next:${next}`].filter(Boolean) });
      }
    }
  }
  return out;
}

/** Ступени вала: Ø и длина парами по порядку (Ø40 длиной 50, Ø30 длиной 80 или Ø40×50). */
function shaftSteps(C, g, cl, kb) {
  if (!C.slot.has('steps')) return null;
  const steps = [], used = [];
  let d = null;
  for (const v of g.spanValues) {
    if (v.kind === 'dlen') { steps.push(v.nums.slice(0, 2)); used.push(v.id); d = null; continue; }
    if (v.kind !== 'int' && v.kind !== 'num') continue;
    // Диаметр ступени — Ø или «диаметр» перед числом (не дальше слова); Ø следующей ступени после числа не в счёт.
    const isD = cl.hits.some((h) => h.concept === 'cue:diam' && h.w1 < v.w0 && v.w0 - h.w1 <= 2);
    if (isD) { d = v; continue; }
    if (d) { steps.push([d.nums[0], v.nums[0]]); used.push(d.id, v.id); d = null; }
  }
  return steps.length ? { steps, used } : null;
}

/** Раскладка значений по параметрам — общая для опор участка: [{ g, C }] → Map(g → { args, why, used }). */
function assignValues(list, cl, kb, opts = {}) {
  const res = new Map(list.map(({ g }) => [g, { args: {}, why: {}, used: new Set(), strong: 0 }]));
  const taken = new Set();
  const pool = [];
  for (const { g, C } of list) {
    const st = shaftSteps(C, g, cl, kb);
    if (st) { const r = res.get(g); r.args.steps = st.steps; r.why.steps = 'ступени Ø и длина по порядку'; st.used.forEach((id) => { r.used.add(id); taken.add(id); }); }
    pool.push(...valueCandidates(C, g, cl, kb, opts));
  }
  pool.sort((a, b) => b.score - a.score || a.v.t0 - b.v.t0);
  for (const c of pool) {
    const r = res.get(c.g);
    if (taken.has(c.v.id) || c.slots.some((s) => r.args[s] !== undefined)) continue;
    const C = list.find((x) => x.g === c.g).C;
    // Параметры одной группы обязательности взаимоисключающие: Ø, радиус и резьба отверстия — что-то одно.
    const group = (s) => C.slot.get(s)?.need;
    if (c.slots.some((s) => group(s) && group(s) !== 'size' && C.slots.some((x) => x.slot !== s && x.need === group(s) && r.args[x.slot] !== undefined))) continue;
    if (c.slots.length > 1) c.slots.forEach((s, i) => { r.args[s] = c.v.nums[i]; r.why[s] = `${c.why}: ${c.v.text}`; });
    else { r.args[c.slots[0]] = valueFor(C.slot.get(c.slots[0]).type, c.v); r.why[c.slots[0]] = `${c.why}: ${c.v.text}`; }
    if (c.feats?.length) r.feats = [...(r.feats ?? []), ...c.feats.map((f) => [f, `slot:${C.name}.${c.slots[0]}`])];
    r.used.add(c.v.id); taken.add(c.v.id);
    if (!c.weak) r.strong++;
  }
  return res;
}

/** Перечисления, постоянные, ссылки на тела, имя новой детали. */
function finishArgs(C, g, cl, kb, r, scene) {
  const { args, why } = r;
  const create = C.kind === 'create';
  // Три числа после «координаты» — точка, даже если модель не поставила скобки.
  // Убираем их из слабого назначения l/w/h; высота точки уже содержит z.
  if (C.slot.has('at') && args.at === undefined) {
    const cue = g.spanHits.find((h) => h.concept === 'cue:at' || h.concept === 'cue:origin');
    const values = cue ? g.spanValues.filter((v) => v.t0 > cue.t1 && ['int', 'num'].includes(v.kind)).slice(0, 3) : [];
    if (values.length === 3) {
      args.at = values.map((v) => v.nums[0]);
      why.at = 'три числа после «координаты» — точка';
      values.forEach((v) => r.used.add(v.id));
      for (const slot of ['l', 'w', 'h']) delete args[slot];
      delete args.z;
    }
  }
  // перечисления и флаги
  const enumScore = {};
  for (const h of g.spanHits) {
    if (g.hits.includes(h) || h.kind === 'part' || h.kind === 'body') continue;
    // «левая стойка» — часть имени, а не грань; у скругления и фаски направление — всегда рёбра («верх осн»).
    if (h.kind === 'dir' && !C.slot.has('edges') && isAdjOfRef(h, cl)) continue;
    for (const ev of kb.enumValues(h.concept)) {
      const s = ev.enum === 'flag' ? C.slot.get(ev.value) : C.slots.find((x) => x.type === `enum:${ev.enum}`);
      if (!s || (ev.enum === 'flag' && s.type !== 'flag')) continue;
      if (args[s.slot] !== undefined && (enumScore[s.slot] ?? Infinity) >= h.w) continue;
      args[s.slot] = ev.enum === 'flag' ? true : ev.value; enumScore[s.slot] = h.w; why[s.slot] = `слово «${h.form}»`;
    }
    for (const k of kb.constsOf(h.concept)) {
      const s = C.slot.get(k.slot);
      if (s && args[k.slot] === undefined) { args[k.slot] = parseValue(s.type, k.value); why[k.slot] = `слово «${h.form}»`; }
    }
  }
  // У кармана «сквозной» отображается и старым флагом through, и новым enum mode=through.
  // Оставляем один канонический параметр режима; старый флаг по-прежнему принимается в явном RCL.
  if (C.name === 'pocket' && args.mode === 'through' && args.through === true) {
    delete args.through;
    delete why.through;
  }
  // имя новой детали
  if (C.slot.has('name')) {
    const quoted = g.text.match(/[«"]([^»"]+)[»"]/);
    if (quoted) { args.name = quoted[1].trim(); why.name = 'имя в кавычках'; }
  }
  if (create && args.name === undefined) {
    const part = g.hits.find((h) => h.kind === 'part');
    const named = g.spanHits.find((h) => h.kind === 'cue' && h.value === 'name');
    // «Площадка — брус 60×60×6»: незнакомое слово в начале участка перед «—» или «:» — имя новой детали.
    const lead = cl.tokens.find((t) => t.kind === 'w');
    const leadUnknown = lead && lead.i >= g.a && lead.val === undefined && !cl.hits.some((h) => h.t0 <= lead.i && h.t1 >= lead.i) && /^[—:-]$/.test(cl.tokens[lead.i + 1]?.form ?? '');
    if (named) { const t = cl.tokens.slice(named.t1 + 1).find((x) => x.kind === 'w'); if (t) { args.name = t.form; why.name = `«${named.form}»`; } }
    else if (!part && leadUnknown) { args.name = lead.form; why.name = `незнакомое слово «${lead.form}» в начале строки — имя детали`; }
    else if (part) {
      const dir = dirBefore(part, cl);
      args.name = [part.value, dir && DIR_SHORT[dir.value], g.nameIndex].filter((x) => x !== null && x !== undefined && x !== '').join('_');
      why.name = `деталь «${part.form}»`;
    }
  }
  // ссылки на тела
  const firstCmd = g.hits.find((h) => h.kind === 'cmd');
  const refs = [...g.refHits, ...g.spanHits.filter((h) => !g.hits.includes(h) && (h.kind === 'part' || h.kind === 'body'))];
  if (!create) for (const h of g.hits) if (h.kind === 'part' || (h.kind === 'cmd' && h !== firstCmd && kb.commands.get(h.value)?.kind === 'create' && h.value !== C.name)) refs.push(h);
  const byToken = new Map();
  for (const h of refs) { const cur = byToken.get(h.t0); if (!cur || (h.kind === 'body' && cur.kind !== 'body')) byToken.set(h.t0, h); }
  const refCands = [];
  for (const h of byToken.values()) {
    if (create && h === g.hits.find((x) => x.kind === 'part')) continue;
    const dir = C.slot.has('edges') ? null : dirBefore(h, cl);
    let name = h.kind === 'cmd' ? h.form : h.value;
    if (h.kind === 'part' && scene.length) { const b = scene.find((x) => x.words.includes(cl.tokens[h.t0].stem)); if (b) name = b.name; }
    if (dir && h.kind !== 'body') name = `${name}_${DIR_SHORT[dir.value]}`;
    const prep = h.prep ?? prepOf(h, cl) ?? 'none';
    for (const role of kb.refRoles(C.name, prep)) {
      const s = C.slot.get(role.slot);
      if (s && (s.type === 'body' || s.type === 'bodies') && !(C.name === 'group' && s.type === 'bodies')) refCands.push({ h, name, slot: role.slot, type: s.type, w: role.w, prep });
    }
  }
  // Список тел сборки — это перечисление, а не ссылка только на первое тело:
  // «основание и вал», «основание, вал и крышка».
  for (const s of C.name === 'group' ? C.slots.filter((x) => x.type === 'bodies') : []) {
    const quoted = g.text.match(/[«"]([^»"]+)[»"]/);
    const quotedWords = new Set((quoted?.[1] ?? '').split(/\s+/).map((x) => stem(x)));
    const listed = g.spanHits.filter((h) => (h.kind === 'part' || h.kind === 'body') && !quotedWords.has(stem(h.form)));
    for (const h of listed) {
      const name = h.kind === 'body' && scene.length ? (scene.find((b) => b.words.includes(cl.tokens[h.t0].stem))?.name ?? h.value) : h.value;
      if (!args[s.slot]?.includes(name)) { args[s.slot] = [...(args[s.slot] ?? []), name]; why[s.slot] = 'перечисление тел сборки'; }
    }
  }
  refCands.sort((a, b) => b.w - a.w || a.h.t0 - b.h.t0);
  const placed = new Set();
  for (const c of refCands) {
    if (placed.has(c.h)) continue;
    if (c.type === 'bodies') { args[c.slot] = [...(args[c.slot] ?? []), c.name]; }
    else if (args[c.slot] !== undefined) continue;
    else args[c.slot] = c.name;
    why[c.slot] = `ссылка «${c.h.form}»${c.prep !== 'none' ? ` (предлог: ${c.prep})` : ''}`;
    placed.add(c.h);
  }
  return r;
}

function missingOf(C, args) {
  const filled = new Set(Object.keys(args).filter((k) => args[k] !== undefined));
  return C.needs.filter((n) => !C.slots.some((s) => s.need === n && filled.has(s.slot)));
}

/** Оценка команды для опоры (без соседних опор). */
function evaluate(cand, g, cl, kb, scene, opts = {}) {
  const C = kb.commands.get(cand.cmd);
  const r = assignValues([{ g, C }], cl, kb, opts).get(g);
  finishArgs(C, g, cl, kb, r, scene);
  const missing = missingOf(C, r.args);
  const inSpan = g.spanValues.filter((v) => !v.nameIndex && !v.refCount);
  const usedIn = inSpan.filter((v) => r.used.has(v.id)).length;
  // Ступенчатый вал из одной ступени — это цилиндр.
  const single = cand.cmd === 'shaft' && (r.args.steps?.length ?? 0) < 2 ? kb.param('shaft_single_step', 1.5) : 0;
  const total = cand.score + (missing.length ? -kb.param('missing_penalty', 3) * missing.length : kb.param('complete_bonus', 2)) + 0.3 * usedIn - 0.3 * (inSpan.length - usedIn) - single;
  return { cmd: cand.cmd, score: cand.score, total: r2(total), missing, args: r.args, strong: r.strong };
}

/**
 * Стенка без слова «оболочка»: «корпус 100×60×30 со стенкой 2», «ящик 400×300×200 без крышки, стенка 10». Если в
 * участке есть подсказка «стенка» с числом, а ни у одной команды нет параметра стенки, — это оболочка последней
 * детали участка. Число забирается у детали (у бруса стенки нет — туда оно попало «по порядку»).
 * → { command, used } или null.
 */
function implicitShell(cl, decided, made, kb) {
  const C = kb.commands.get('shell');
  // Стенка бруса — только у полого профиля (с from/to); у детали со стенкой — оболочка, как раньше.
  for (const c of made) if (c.cmd === 'box' && c.args.wall !== undefined && !c.args.from) delete c.args.wall;
  if (!C || decided.some(({ C: D }) => D.name !== 'box' && D.slots.some((s) => s.slot === 'wall'))) return null;
  const cue = cl.hits.find((h) => h.kind === 'cue' && h.value === 'wall');
  const v = cue && cl.values.find((x) => (x.kind === 'int' || x.kind === 'num') && x.t0 > cue.t1 && x.t0 - cue.t1 <= 2);
  const part = [...made].reverse().find((c) => kb.commands.get(c.cmd)?.kind === 'create');
  if (!v || !part) return null;
  for (const k of ['l', 'w', 'h']) if (part.args.size && part.args[k] === v.nums[0]) delete part.args[k];
  const open = cl.hits.find((h) => h.kind === 'open' || (h.kind === 'dir' && ['top', 'bottom', 'front', 'back', 'left', 'right'].includes(h.value)));
  const args = { ...(part.args.name ? { body: part.args.name } : {}), wall: v.nums[0], ...(open ? { open: open.value } : {}) };
  return { used: v.id, command: { cmd: 'shell', args, score: part.score, total: part.total, margin: part.margin, missing: [], why: { wall: 'подсказка «стенка»' },
    clause: cl.text, feats: [['cue:wall', 1]], slotFeats: [], alt: [] } };
}

/**
 * Разбор текста → { commands: [{ cmd, args, score, margin, missing, why, clause, feats }], unknown, unusedValues, clauses? }.
 */
export function sortText(text, kb, { scene = null, trace = false } = {}) {
  const bodies = (scene?.bodies ?? []).map((b) => ({ id: b.id, name: String(b.name ?? b.id), key: String(b.id).toLowerCase(),
    words: String(b.name ?? b.id).toLowerCase().replace(/ё/g, 'е').split(/[^a-zа-я0-9]+/).filter((w) => w.length >= 3).map(stem) }));
  // Участки; участок без опор, но с числами — продолжение предыдущего («диаметр 40, высота 120» на следующей строке).
  const clauses = [];
  for (const c of splitClauses(text)) {
    const cl = analyse(c.text, kb, bodies);
    cl.line = c.line;
    const anchored = cl.hits.some((h) => h.kind === 'cmd' || h.kind === 'part');
    const prev = clauses.at(-1);
    if (!anchored && prev && (cl.values.length || cl.hits.some((h) => h.kind === 'cue'))) clauses[clauses.length - 1] = Object.assign(analyse(`${prev.text}, ${c.text}`, kb, bodies), { line: prev.line });
    else clauses.push(cl);
  }
  const commands = [], unknown = [], unusedValues = [], tr = [];
  const topK = kb.param('top_k', 3), minScore = kb.param('min_score', 2);
  for (const cl of clauses) {
    const groups = refineGroups(anchorsOf(cl, kb), cl, kb, bodies);
    const decided = [];
    for (const g of groups) {
      g.features = featuresOf(g, cl, kb);
      g.scores = scoreCommands(g.features, kb);
      g.evals = g.scores.slice(0, topK).filter((s) => s.score > 0).map((s) => evaluate(s, g, cl, kb, bodies)).sort((a, b) => b.total - a.total);
      const best = g.evals[0];
      if (!best || best.total < minScore || best.cmd === 'none') { g.dropped = true; continue; }
      g.best = best; g.margin = r2(best.total - (g.evals[1]?.total ?? 0));
      decided.push({ g, C: kb.commands.get(best.cmd) });
    }
    // Итог: общая раскладка значений по всем опорам участка.
    const res = assignValues(decided, cl, kb);
    const used = new Set();
    for (const { g, C } of decided) {
      const r = finishArgs(C, g, cl, kb, res.get(g), bodies);
      // Признак «с резьбой/с фаской» образует отдельный участок, но объектом
      // feature остаётся последнее созданное тело. Не оставляем ссылку на нём
      // неразрешённой: иначе компилятор не может сохранить тело из первой команды.
      if (C.name === 'thread' && r.args.body === undefined && g.hits.some((h) => h.prep === 'with')) {
        const previous = [...commands].reverse().find((x) => kb.commands.get(x.cmd)?.kind === 'create' && x.args?.name);
        if (previous) {
          r.args.body = previous.args.name;
          r.why.body = `последнее тело «${previous.args.name}» после «с»`;
        }
      }
      r.used.forEach((id) => used.add(id));
      const feats = [...g.features].map(([f, v]) => [f, v]);
      commands.push({ cmd: C.name, args: r.args, score: g.best.score, total: g.best.total, margin: g.margin, missing: missingOf(C, r.args), why: r.why,
        clause: g.text, line: cl.line, feats, slotFeats: r.feats ?? [], alt: g.evals.slice(1).map((e) => ({ cmd: e.cmd, total: e.total })) });
    }
    const shell = implicitShell(cl, decided, commands.slice(commands.length - decided.length), kb);
    if (shell) { commands.push({ ...shell.command, line: cl.line }); used.add(shell.used); }
    for (const v of cl.values) if (!used.has(v.id) && !v.nameIndex && !v.refCount) unusedValues.push({ text: v.text, kind: v.kind, clause: cl.text });
    for (const t of cl.tokens) if (t.kind === 'w' && t.val === undefined && !cl.hits.some((h) => h.t0 <= t.i && h.t1 >= t.i)) unknown.push(t.form);
    if (trace) tr.push({
      text: cl.text,
      tokens: cl.tokens.map((t) => ({ form: t.form, kind: t.kind, stem: t.stem, val: t.val })),
      values: cl.values.map((v) => ({ id: v.id, kind: v.kind, nums: v.nums, text: v.text, thread: v.thread })),
      hits: cl.hits.map((h) => ({ form: h.form, concept: h.concept, w: h.w, t0: h.t0, t1: h.t1, mode: h.mode, prep: h.prep ?? null })),
      groups: groups.map((g) => ({ words: g.hits.map((h) => h.form), text: g.text, dropped: !!g.dropped,
        features: [...g.features].sort((a, b) => b[1] - a[1]).slice(0, 24), scores: g.scores.slice(0, 6), evals: g.evals, chosen: g.best?.cmd ?? null, margin: g.margin ?? null })),
    });
  }
  const intents = [...new Set(clauses.flatMap((cl) => cl.hits.filter((h) => h.kind === 'intent').map((h) => h.value)))];
  return { commands, unknown: [...new Set(unknown)], unusedValues, intents, ...(trace ? { clauses: tr } : {}) };
}
