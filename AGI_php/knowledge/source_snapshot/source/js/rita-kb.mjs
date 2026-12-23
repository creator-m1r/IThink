/**
 * Рита — база знаний в памяти: снимок таблиц (Rita/snapshot/kb.json или GET /api/v1/rita/kb) → указатели для
 * быстрого разбора: словарь по формам, основам, началам слов и сочетаниям; веса «признак → цель» с выученными
 * поправками; параметры команд, подсказки, роли ссылок, перечисления.
 *
 *   createKb(snapshot, { learned }) → kb
 *     learned — выученные поправки [{ feature, target, delta }] (сервер — общие, устройство — свои): складываются с
 *     ручными весами; kb.learn(feature, target, delta) — добавить поправку (дообучение), kb.learned() — все поправки.
 *
 * Без DOM: снимок передаётся готовым (страница загружает его fetch, тесты — из файла).
 */
import { stem } from './rita-text.mjs';

const kindOf = (concept) => (concept.includes(':') ? concept.slice(0, concept.indexOf(':')) : concept);
const valueOf = (concept) => (concept.includes(':') ? concept.slice(concept.indexOf(':') + 1) : '');

export function createKb(snapshot, { learned = [], lexemes = [], products = [] } = {}) {
  // Таблицы — копией списков: выученные изделия добавляются в этот экземпляр, снимок не меняется.
  const T = Object.fromEntries(Object.entries(snapshot?.tables ?? {}).map(([k, v]) => [k, Array.isArray(v) ? [...v] : v]));
  const rows = (name) => T[name] ?? [];

  // ── словарь ──
  const exact = new Map(), stems = new Map(), prefixes = [], multi = new Map();
  const added = []; // выученные слова
  const addLexeme = (lx) => {
    const words = String(lx.form).toLowerCase().replace(/ё/g, 'е').trim().split(/\s+/);
    const entry = { ...lx, kind: kindOf(lx.concept), value: valueOf(lx.concept), words: words.length };
    if (words.length > 1) {
      entry.stems = words.map(stem);
      entry.forms = words;
      const head = entry.stems[0];
      if (!multi.has(head)) multi.set(head, []);
      multi.get(head).push(entry);
      multi.get(head).sort((a, b) => b.words - a.words);
      return;
    }
    const form = words[0];
    if (lx.mode === 'exact') { if (!exact.has(form)) exact.set(form, []); exact.get(form).push(entry); return; }
    // Начало слова — как записано: основа от «дерев» — «дер», и под неё попал бы «держатель».
    entry.stem = lx.mode === 'prefix' ? form : stem(form);
    if (lx.mode === 'prefix') { prefixes.push(entry); prefixes.sort((a, b) => b.stem.length - a.stem.length); }
    else { if (!stems.has(entry.stem)) stems.set(entry.stem, []); stems.get(entry.stem).push(entry); }
  };
  for (const lx of rows('lexeme')) addLexeme(lx);
  for (const lx of lexemes) { addLexeme(lx); added.push(lx); }
  for (const list of multi.values()) list.sort((a, b) => b.words - a.words);

  // ── веса ──
  const W = new Map(); // feature → Map(target → w)
  const put = (map, f, t, w) => { if (!map.has(f)) map.set(f, new Map()); const m = map.get(f); m.set(t, (m.get(t) ?? 0) + w); };
  for (const r of rows('weight')) put(W, r.feature, r.target, Number(r.w));
  const L = new Map(); // выученные поправки
  for (const r of learned) put(L, r.feature, r.target, Number(r.delta));

  // ── команды и параметры ──
  const commands = new Map(rows('command').map((c) => [c.name, { ...c, slots: [] }]));
  for (const s of rows('slot')) commands.get(s.command)?.slots.push({ ...s });
  for (const c of commands.values()) {
    c.slots.sort((a, b) => a.ord - b.ord);
    c.slot = new Map(c.slots.map((s) => [s.slot, s]));
    c.needs = [...new Set(c.slots.filter((s) => s.need).map((s) => s.need))];
  }
  const mapOf = (name, key, val) => { const m = new Map(); for (const r of rows(name)) { const k = key(r); if (!m.has(k)) m.set(k, []); m.get(k).push(val(r)); } return m; };
  const cueSlot = mapOf('cue_slot', (r) => r.cue, (r) => ({ command: r.command, slot: r.slot, w: Number(r.w) }));
  const enumMap = mapOf('enum_map', (r) => r.concept, (r) => ({ enum: r.enum, value: r.value }));
  const consts = mapOf('const', (r) => r.concept, (r) => ({ slot: r.slot, value: r.value }));
  const refRole = mapOf('ref_role', (r) => `${r.command}|${r.prep}`, (r) => ({ slot: r.slot, w: Number(r.w) }));
  const combos = new Map(rows('slot_combo').map((r) => [`${r.command}|${r.val_kind}`, { slots: r.slots.split(','), w: Number(r.w) }]));
  const fit = new Map(rows('type_fit').map((r) => [`${r.val_kind}|${r.type}`, Number(r.w)]));
  const params = new Map(rows('param').map((r) => [r.k, Number(r.v)]));

  // ── выученные изделия (rita-mind.mjs): строки rita_product и rita_product_kind поверх базы ──
  const addedProducts = [];
  const addProduct = (x) => {
    if (!x?.product?.name || !x.product.template) return false;
    const put1 = (name, row) => { const list = T[name] ?? (T[name] = []); const i = list.findIndex((r) => r.name === row.name); if (i >= 0) list[i] = row; else list.push(row); };
    put1('product', x.product);
    if (x.kind) put1('product_kind', { name: x.product.name, base: null, family: null, purpose: null, ...x.kind });
    const i = addedProducts.findIndex((p) => p.product.name === x.product.name);
    if (i >= 0) addedProducts[i] = x; else addedProducts.push(x);
    return true;
  };
  for (const x of products) addProduct(x);

  return {
    version: snapshot?.version ?? '',
    snapshot,
    tables: T,
    units: new Map(rows('unit').map((r) => [String(r.form).toLowerCase(), Number(r.factor)])),
    numwords: new Map(rows('numword').map((r) => [String(r.form).toLowerCase().replace(/ё/g, 'е'), Number(r.value)])),
    threads: new Map(rows('thread').map((r) => [r.size, r])),
    materials: new Map(rows('material').map((r) => [r.name, r])),
    stages: rows('stage'),
    commands,
    param: (k, dflt = 0) => params.get(k) ?? dflt,

    /**
     * Все значения слова: exact → основа → начало слова. Беглая гласная родительного падежа множественного числа
     * («полок» → полк-, «ножек» → ножк-, «стоек» → стойк-) — вторая основа, если по первой ничего нет.
     */
    lookup(token) {
      const out = [];
      for (const e of exact.get(token.form) ?? []) out.push(e);
      for (const e of stems.get(token.stem) ?? []) out.push(e);
      for (const e of prefixes) if (token.stem.startsWith(e.stem) || token.form.startsWith(e.stem)) out.push(e);
      if (!out.length) {
        const m = String(token.form).match(/^(.{2,}?)([аеиоуыэюя])?[ое]к$/);
        if (m) for (const e of stems.get(`${m[1]}${m[2] ? `${m[2]}й` : ''}к`) ?? []) out.push(e);
      }
      return out;
    },
    /** Сочетания, начинающиеся с основы слова (длинные первыми). */
    phrases: (headStem) => multi.get(headStem) ?? [],

    /** Вес признака для цели: ручной + выученная поправка. */
    w(feature, target) { return (W.get(feature)?.get(target) ?? 0) + (L.get(feature)?.get(target) ?? 0); },
    /** Все цели признака (для счёта команд): Map(target → вес с поправкой). */
    targets(feature) {
      const out = new Map(W.get(feature) ?? []);
      for (const [t, d] of L.get(feature) ?? []) out.set(t, (out.get(t) ?? 0) + d);
      return out;
    },
    /** Дообучение: поправка к весу. */
    learn(feature, target, delta) { put(L, feature, target, delta); },
    /** Выучить слово: { form, concept, w, mode, lang } (новое название детали из примера или журнала). */
    addLexeme(lx) { addLexeme(lx); added.push(lx); },
    /** Выученные слова. */
    learnedLexemes: () => [...added],
    /** Выучить изделие: { product: строка rita_product, kind?: { base, family, purpose } } (rita-mind.mjs). */
    addProduct,
    /** Выученные изделия этого экземпляра (на устройстве — в выученном, на сервере — rita_product_learn). */
    learnedProducts: () => addedProducts.map((x) => ({ ...x })),
    /** Все выученные поправки: [{ feature, target, delta }]. */
    learned() { const out = []; for (const [f, m] of L) for (const [t, d] of m) if (Math.abs(d) > 1e-9) out.push({ feature: f, target: t, delta: Math.round(d * 1e4) / 1e4 }); return out; },

    cueSlots: (concept) => cueSlot.get(concept) ?? [],
    enumValues: (concept) => enumMap.get(concept) ?? [],
    constsOf: (concept) => consts.get(concept) ?? [],
    refRoles: (command, prep) => [...(refRole.get(`${command}|${prep}`) ?? []), ...(refRole.get(`*|${prep}`) ?? [])],
    combo: (command, kind) => combos.get(`${command}|${kind}`) ?? null,
    fit: (kind, type) => fit.get(`${kind}|${type}`) ?? 0,
  };
}

export { kindOf, valueOf };
