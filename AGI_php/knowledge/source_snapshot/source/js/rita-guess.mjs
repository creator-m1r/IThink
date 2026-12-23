/**
 * Рита — слой оценки и сортировки входящих данных (мягкое понимание новых слов).
 *
 * Для незнакомого слова возвращает РАСПРЕДЕЛЕНИЕ вероятностей по смыслам (понятиям словаря): насколько слово
 * похоже на известные формы (основа, начало, расстояние правки), поддерживается ли смысл соседними словами
 * (совместная встречаемость в примерах базы) и насколько понятие часто в словаре. Это эвристическая
 * апостериорная оценка (softmax по поддержке), а не калиброванная статистическая вероятность.
 *
 *   meaningDistribution(word, { kb, context, co, top }) → [{ concept, kind, p, lex, ctx, prior }]
 *   guessWord(word, ctx)       — { word, best, guesses } — лучший смысл и распределение;
 *   rankUnknown(words, ctx)    — незнакомые слова, отсортированные по уверенности (что легче понять).
 *   buildCooccurrence(kb)       — индекс «слово → понятия соседей» из примеров (кэшируется по kb.__co).
 *
 * Опора — словарь (rita-kb), основы (rita-text), примеры. Значение слой не подменяет: слово остаётся
 * незнакомым, пока человек/агент не подтвердит; оценка лишь подсказывает и сортирует.
 */
import { stem, tokenize } from './rita-text.mjs';
import { kindOf } from './rita-kb.mjs';

const esc = (s) => String(s ?? '').toLowerCase().replace(/ё/g, 'е').trim();

/** Расстояние Левенштейна (для близких по написанию слов). */
export function levenshtein(a, b) {
  const s = [...a], t = [...b];
  if (!s.length) return t.length;
  if (!t.length) return s.length;
  let prev = Array.from({ length: t.length + 1 }, (_, j) => j);
  for (let i = 1; i <= s.length; i++) {
    const cur = [i];
    for (let j = 1; j <= t.length; j++) cur[j] = Math.min(prev[j] + 1, cur[j - 1] + 1, prev[j - 1] + (s[i - 1] === t[j - 1] ? 0 : 1));
    prev = cur;
  }
  return prev[t.length];
}

/** Похожесть формы слова на известную лексему: точная → основа → начало (≥0.5 перекрытия) → правка. */
export function lexicalSimilarity(form, entryForm) {
  const f = esc(form), e = esc(entryForm);
  if (!f || !e) return 0;
  if (f === e) return 1;
  const sf = stem(f), se = stem(e);
  if (sf === se && [...sf].length >= 3) return 0.85;
  // начало слова — только при заметном перекрытии и не для коротких форм (иначе «подушки» → «под»)
  if (Math.min(f.length, e.length) >= 3) {
    const overlap = Math.min(f.length, e.length) / Math.max(f.length, e.length);
    if ((f.startsWith(e) || e.startsWith(f)) && overlap >= 0.5) return 0.6 * overlap;
  }
  const sim = 1 - levenshtein(f, e) / Math.max(f.length, e.length);
  return sim >= 0.65 ? sim * 0.45 : 0;
}

/** Индекс совместной встречаемости из примеров: основа слова → Map(понятие соседа → число). Кэш на kb. */
export function buildCooccurrence(kb) {
  if (kb && kb.__co) return kb.__co;
  const co = new Map();
  const add = (s, c) => { if (!s || !c) return; if (!co.has(s)) co.set(s, new Map()); co.get(s).set(c, (co.get(s).get(c) ?? 0) + 1); };
  for (const ex of kb?.tables?.example ?? []) {
    const tokens = tokenize(ex.text ?? '', kb).filter((t) => t.kind === 'w');
    const concepts = tokens.map((t) => { const hit = kb.lookup(t); return hit.length ? hit[0].concept : null; });
    for (let i = 0; i < tokens.length; i++) {
      for (let j = 0; j < tokens.length; j++) {
        if (i === j || !concepts[j] || Math.abs(i - j) > 4) continue;
        add(tokens[i].stem, concepts[j]);
      }
    }
  }
  if (kb && typeof kb === 'object') Object.defineProperty(kb, '__co', { value: co, enumerable: false, configurable: true });
  return co;
}

const conceptPrior = (kb) => {
  if (kb && kb.__prior) return kb.__prior;
  const p = new Map();
  for (const e of kb?.tables?.lexeme ?? []) if (e.concept) p.set(e.concept, (p.get(e.concept) ?? 0) + 1);
  const total = [...p.values()].reduce((a, b) => a + b, 0) || 1;
  const norm = new Map([...p].map(([c, n]) => [c, n / total]));
  if (kb && typeof kb === 'object') Object.defineProperty(kb, '__prior', { value: norm, enumerable: false, configurable: true });
  return norm;
};

/**
 * Распределение вероятностей смысла слова. context — массив слов/токенов рядом (учитываются известные понятия).
 * Возвращает записи, отсортированные по p (убывание), не больше top.
 */
export function meaningDistribution(word, { kb, context = [], co = null, top = 5, holdout = null, weights = null, temperature = 0.2 } = {}) {
  const form = esc(word);
  if (!form || !kb) return [];
  const coMap = co ?? buildCooccurrence(kb);
  const prior = conceptPrior(kb);
  const ctxTokens = context.map((t) => (typeof t === 'string' ? { form: esc(t), stem: stem(esc(t)) } : t)).filter((t) => t?.form);
  const ctxConcepts = [];
  for (const t of ctxTokens) for (const e of kb.lookup(t)) ctxConcepts.push(e.concept);
  const ctxStems = ctxTokens.map((t) => t.stem).filter(Boolean);

  const best = new Map(); // concept → { lex, kind }
  const hold = holdout ? esc(holdout) : null;
  for (const e of kb.tables?.lexeme ?? []) {
    if (!e.concept) continue;
    if (hold && esc(e.form) === hold) continue;
    const sim = lexicalSimilarity(form, e.form);
    if (sim <= 0) continue;
    const cur = best.get(e.concept) ?? { lex: 0, kind: kindOf(e.concept) };
    if (sim > cur.lex) cur.lex = sim;
    best.set(e.concept, cur);
  }
  if (!best.size) return [];

  // служебные понятия (предлог, шум, флаг) для НОВОГО слова маловероятны — приглушаем
  const W = { lexical: 0.7, context: 0.25, prior: 0.05, ...(weights ?? {}) };
  const FUNCTIONAL = new Set(['prep', 'noise', 'flag']);
  const scored = [];
  for (const [concept, { lex, kind }] of best) {
    let ctx = 0;
    for (const s of ctxStems) ctx += coMap.get(s)?.get(concept) ?? 0;
    // прямая поддержка: сосед уже имеет тот же смысл
    for (const c of ctxConcepts) if (c === concept) ctx += 2;
    const pr = prior.get(concept) ?? 0;
    const base = W.lexical * lex + W.context * Math.min(1, ctx / 3) + W.prior * (pr / (Math.max(...prior.values()) || 1));
    const score = (FUNCTIONAL.has(kind) ? 0.45 : 1) * base;
    scored.push({ concept, kind, score, lex, ctx, prior: pr });
  }
  // softmax по поддержке, но вероятность ограничена силой лексического совпадения (масса «не знаю»):
  // единственный слабый кандидат не даёт p≈1 — иначе выдавали бы догадку за уверенность.
  const max = Math.max(...scored.map((s) => s.score));
  const maxLex = Math.max(...scored.map((s) => s.lex));
  const support = Math.min(1, maxLex / 0.85);
  const temp = temperature;
  const exps = scored.map((s) => Math.exp((s.score - max) / temp));
  const z = exps.reduce((a, b) => a + b, 0) || 1;
  return scored.map((s, i) => ({ concept: s.concept, kind: s.kind, p: Math.round((exps[i] / z) * support * 1000) / 1000, lex: s.lex, ctx: s.ctx, prior: s.prior }))
    .sort((a, b) => b.p - a.p).slice(0, top);
}

/** Лучший смысл и распределение для одного слова. */
export function guessWord(word, ctx = {}) {
  const guesses = meaningDistribution(word, ctx);
  return { word, best: guesses[0] ?? null, guesses };
}

/** Сортировка незнакомых слов по уверенности: сначала те, чей смысл легче восстановить. */
export function rankUnknown(words, ctx = {}) {
  return (words ?? []).map((w) => guessWord(typeof w === 'string' ? w : w.text ?? w.form ?? '', ctx))
    .sort((a, b) => (b.best?.p ?? 0) - (a.best?.p ?? 0));
}


/**
 * Leave-one-out оценка слоя: по очереди скрывает форму лексемы и восстанавливает её смысл по остальным.
 * Даёт два среза: все однозначные слова и реалистичный случай — у слова есть родственная форма (та же основа).
 * top1/topK — доли верных; это честная проверка качества, не подгонка под ответ.
 */
export function evaluateGuesser(kb, { sample = 160, top = 3, weights = null, temperature = 0.2, kinds = ['part', 'cmd', 'cue', 'lay', 'mat', 'layer', 'shape', 'axis', 'plane', 'dir', 'cnt'] } = {}) {
  const rows = (kb?.tables?.lexeme ?? []).filter((r) => r && r.form && r.concept && !String(r.form).includes(' ') && [...String(r.form)].length >= 4 && kinds.includes(kindOf(r.concept)));
  if (!rows.length) return { total: 0, top1: 0, topK: 0, siblings: { total: 0, top1: 0, topK: 0 } };
  const stemCount = new Map();
  for (const r of rows) { const st = stem(r.form); stemCount.set(st, (stemCount.get(st) ?? 0) + 1); }
  const step = Math.max(1, Math.floor(rows.length / sample));
  const chosen = rows.filter((_, i) => i % step === 0).slice(0, sample);
  let total = 0, hit1 = 0, hitK = 0, sTotal = 0, sHit1 = 0, sHitK = 0;
  const share = (a, b) => (b ? Math.round((a / b) * 1000) / 1000 : 0);
  for (const r of chosen) {
    const dist = meaningDistribution(r.form, { kb, holdout: r.form, top: Math.max(top, 5), weights, temperature });
    if (!dist.length) continue;
    const ok1 = dist[0].concept === r.concept, okK = dist.slice(0, top).some((x) => x.concept === r.concept);
    total++; if (ok1) hit1++; if (okK) hitK++;
    if ((stemCount.get(stem(r.form)) ?? 0) >= 2) { sTotal++; if (ok1) sHit1++; if (okK) sHitK++; }
  }
  return { total, top1: share(hit1, total), topK: share(hitK, total), siblings: { total: sTotal, top1: share(sHit1, sTotal), topK: share(sHitK, sTotal) } };
}

/**
 * Предложение обучения из догадки: для НЕЗНАКОМОГО слова с достаточной уверенностью вернуть готовую лексему
 * для cad_rita_teach / kb.addLexeme. Уже известное слово не предлагается; слабая догадка — тоже (честно).
 */
export function learningProposal(word, { kb, context = [], threshold = 0.4 } = {}) {
  const form = esc(word);
  if (!form || !kb) return null;
  if (kb.lookup({ form, stem: stem(form) }).length) return null; // уже знает — учить нечему
  const g = guessWord(form, { kb, context });
  if (!g.best || g.best.p < threshold) return null;
  return {
    word: form, concept: g.best.concept, p: g.best.p, guesses: g.guesses,
    lexeme: { form, concept: g.best.concept, w: 1, mode: 'stem', lang: /[а-я]/i.test(form) ? 'ru' : 'en' },
    reason: `«${form}» похоже на смысл «${g.best.concept}» (${Math.round(g.best.p * 100)}%)`,
  };
}

/** Применяет подтверждённое предложение: добавляет слово в словарь этого экземпляра базы. */
export function applyLearningProposal(kb, proposal) {
  if (!proposal?.lexeme?.form || !proposal?.lexeme?.concept) return false;
  kb.addLexeme(proposal.lexeme);
  return true;
}

/**
 * Калибровка весов слоя по честной leave-one-out метрике: перебирает сетку (лексика/частотность/температура) и
 * возвращает лучшую точку и текущие дефолты. Служит контролем, что правки весов не ухудшают слой заметно.
 */
export function calibrateGuesser(kb, { sample = 200, grid = null } = {}) {
  const G = grid ?? { lexical: [0.6, 0.7, 0.8], prior: [0, 0.05, 0.1], temperature: [0.1, 0.2] };
  let best = null;
  for (const lexical of G.lexical) for (const prior of G.prior) for (const temperature of G.temperature) {
    const metrics = evaluateGuesser(kb, { sample, weights: { lexical, prior, context: 0.25 }, temperature, top: 3 });
    const score = metrics.siblings.top1 + metrics.siblings.topK + metrics.topK;
    if (!best || score > best.score) best = { weights: { lexical, prior, context: 0.25 }, temperature, score: Math.round(score * 1000) / 1000, metrics };
  }
  const current = evaluateGuesser(kb, { sample, weights: { lexical: 0.7, prior: 0.05, context: 0.25 }, temperature: 0.2, top: 3 });
  return { best, current };
}

/**
 * Ранжированные предложения обучения по списку незнакомых слов (например, из журнала прогона): считает частоту,
 * оценивает смысл, отбрасывает известное и слабое, сортирует по «частота × вероятность». Только предложения —
 * знанием слово становится после подтверждения (applyLearningProposal / cad_rita_teach).
 */
export function proposalsFromUnknown(unknownList, { kb, minCount = 1, minP = 0.4 } = {}) {
  const counts = new Map();
  for (const w of unknownList ?? []) {
    const f = esc(typeof w === 'string' ? w : w?.text ?? w?.word ?? w?.form ?? '');
    if (f) counts.set(f, (counts.get(f) ?? 0) + 1);
  }
  return [...counts.entries()]
    .map(([word, count]) => { const p = learningProposal(word, { kb, threshold: minP }); return p ? { ...p, count, score: Math.round(count * p.p * 1000) / 1000 } : null; })
    .filter((x) => x && x.count >= minCount)
    .sort((a, b) => b.score - a.score);
}
