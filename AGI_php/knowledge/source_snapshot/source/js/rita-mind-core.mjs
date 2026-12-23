import { createReason } from './rita-reason.mjs';

export const MIND_FORMATS = Object.freeze({
  reason: 'rita-reason/1',
  explain: 'rita-explain/1',
  analogy: 'rita-analogy/1',
  ambiguous: 'rita-ambiguous/1',
  dialogue: 'rita-dialogue/1',
  create: 'rita-create/1',
  chain: 'rita-chain/1',
});

export const MIND_DEFAULT_LIMITS = Object.freeze({ maxDepth: 32, maxSteps: 200, maxMillis: 2000 });
const LIMIT_MAX = { maxDepth: 64, maxSteps: 1000, maxMillis: 10000 };
const MAX_FACTS = 200, MAX_RULES = 50, MAX_PREMISES = 6;
const MAX_MATCHES = 500000, MAX_MATCH_RESULTS = 10000;
const MAX_ANALOGY_NODES = 100, MAX_TRANSFERS = 20, MAX_ANALOGY_MILLIS = 2000;
const MAX_AMBIGUITY_TEXT = 500;
const MAX_DIALOGUE_TEXT = 2000, MAX_HISTORY = 50, MAX_CONTEXT = 10;
const ACTIONS = new Set(['reason', 'explain', 'analogy', 'ambiguous', 'dialogue', 'create', 'chain']);

export class MindError extends Error {
  constructor(status, code, message) {
    super(message);
    this.name = 'MindError';
    this.status = status;
    this.code = code;
  }
}

const textLen = (value) => Array.from(String(value)).length;
const isObject = (value) => value !== null && typeof value === 'object' && !Array.isArray(value);
const clip = (value, max) => Array.from(String(value ?? '')).slice(0, max).join('');
const arr = (value) => Array.isArray(value) ? value : [];

function fail(status, code, message) {
  throw new MindError(status, code, message);
}

function normalizeLimits(raw) {
  if (raw === null || raw === undefined) return { ...MIND_DEFAULT_LIMITS };
  if (!isObject(raw)) fail(422, 'VALIDATION_ERROR', 'limits должен быть объектом.');
  const out = { ...MIND_DEFAULT_LIMITS };
  for (const [key, max] of Object.entries(LIMIT_MAX)) {
    if (!Object.hasOwn(raw, key)) continue;
    const value = raw[key];
    if (!Number.isInteger(value) || value < 0 || value > max) fail(422, 'VALIDATION_ERROR', `limits.${key}: целое от 0 до ${max}.`);
    out[key] = value;
  }
  for (const key of Object.keys(raw)) if (!Object.hasOwn(LIMIT_MAX, key)) fail(422, 'VALIDATION_ERROR', `limits: неизвестное поле ${key}.`);
  return out;
}

function assertKeys(raw, allowed, prefix) {
  if (!isObject(raw)) fail(422, 'VALIDATION_ERROR', `${prefix} должен быть объектом.`);
  for (const key of Object.keys(raw)) if (!allowed.includes(key)) fail(422, 'VALIDATION_ERROR', `Неизвестное поле ${prefix}: ${key}.`);
}

function term(value, field) {
  if (typeof value !== 'string') fail(422, 'VALIDATION_ERROR', `${field}: строка.`);
  const text = value.trim();
  if (text === '' || textLen(text) > 200) fail(422, 'VALIDATION_ERROR', `${field}: непустая строка до 200 знаков.`);
  return text;
}

function predicate(value, rule = '') {
  if (typeof value !== 'string' || !/^[a-z][a-z0-9_]{0,39}$/.test(value)) {
    fail(422, 'VALIDATION_ERROR', `${rule ? `Правило ${rule}: ` : ''}predicate: строчные латинские буквы, цифры и «_», до 40 знаков.`);
  }
  return value;
}

function variable(value, rule) {
  if (typeof value !== 'string') fail(422, 'VALIDATION_ERROR', `Правило ${rule}: терм — строка.`);
  const text = value.trim();
  if (text === '' || textLen(text) > 200) fail(422, 'VALIDATION_ERROR', `Правило ${rule}: терм — непустая строка до 200 знаков.`);
  if (text !== '_' && text.startsWith('?')) {
    const name = text.slice(1);
    if (!/^[A-Za-z][A-Za-z0-9_]{0,39}$/.test(name)) fail(422, 'VALIDATION_ERROR', `Правило ${rule}: имя переменной после «?».`);
  }
  return text;
}

function pattern(raw, rule, single = false) {
  if (Array.isArray(raw)) {
    if (raw.length !== 3) fail(422, 'VALIDATION_ERROR', `Правило ${rule}: шаблон — ровно три значения.`);
    return [variable(raw[0], rule), predicate(raw[1], rule), variable(raw[2], rule), false];
  }
  if (!isObject(raw)) fail(422, 'VALIDATION_ERROR', `Правило ${rule}: шаблон должен быть объектом или списком из трёх значений.`);
  assertKeys(raw, ['subject', 'predicate', 'object', 'negated'], `Правило ${rule}: шаблон`);
  if (Object.hasOwn(raw, 'negated') && typeof raw.negated !== 'boolean') fail(422, 'VALIDATION_ERROR', `Правило ${rule}: negated — логическое значение.`);
  const result = [variable(raw.subject, rule), predicate(raw.predicate, rule), variable(raw.object, rule), Boolean(raw.negated)];
  if (single) result.negated = Boolean(raw.negated);
  return result;
}

function inputFacts(raw) {
  if (raw === null || raw === undefined) return [];
  if (!Array.isArray(raw)) fail(422, 'VALIDATION_ERROR', 'facts: список фактов.');
  if (raw.length > MAX_FACTS) fail(422, 'VALIDATION_ERROR', `facts: не больше ${MAX_FACTS} фактов.`);
  return raw.map((fact) => {
    if (!isObject(fact)) fail(422, 'VALIDATION_ERROR', 'Факт должен быть объектом.');
    assertKeys(fact, ['id', 'subject', 'predicate', 'object', 'source', 'confidence', 'negated'], 'Факт');
    let id = null;
    if (Object.hasOwn(fact, 'id')) {
      id = typeof fact.id === 'string' ? fact.id.trim() : '';
      if (!/^[A-Za-z0-9_-]{1,60}$/.test(id)) fail(422, 'VALIDATION_ERROR', 'Факт id: 1–60 латинских букв, цифр, «_» или «-».');
    }
    let source = null;
    if (Object.hasOwn(fact, 'source')) {
      if (fact.source !== null && (typeof fact.source !== 'string' || textLen(fact.source) > 120)) fail(422, 'VALIDATION_ERROR', 'Факт source: строка до 120 знаков или null.');
      source = fact.source;
    }
    let confidence = null;
    if (Object.hasOwn(fact, 'confidence')) {
      if (fact.confidence !== null && (typeof fact.confidence !== 'number' || !Number.isFinite(fact.confidence) || fact.confidence < 0 || fact.confidence > 1)) {
        fail(422, 'VALIDATION_ERROR', 'Факт confidence: число 0–1 или null.');
      }
      confidence = fact.confidence;
    }
    const negated = fact.negated ?? false;
    if (typeof negated !== 'boolean') fail(422, 'VALIDATION_ERROR', 'Факт negated: логическое значение.');
    return { id, subject: term(fact.subject, 'subject'), predicate: predicate(fact.predicate), object: term(fact.object, 'object'), source, confidence, negated, depth: 0 };
  });
}

function inputRules(raw) {
  if (raw === null || raw === undefined) return [];
  if (!Array.isArray(raw)) fail(422, 'VALIDATION_ERROR', 'rules: список правил.');
  if (raw.length > MAX_RULES) fail(422, 'VALIDATION_ERROR', `rules: не больше ${MAX_RULES} правил.`);
  const out = new Map();
  raw.forEach((rule, index) => {
    if (!isObject(rule)) fail(422, 'VALIDATION_ERROR', 'Правило должно быть объектом.');
    assertKeys(rule, ['id', 'if', 'then', 'name'], 'Правило');
    const id = rule.id ?? `r${index + 1}`;
    if (typeof id !== 'string' || !/^[A-Za-z0-9_.-]{1,60}$/.test(id)) fail(422, 'VALIDATION_ERROR', 'Правило id: 1–60 латинских букв, цифр, «_», «.» или «-».');
    if (out.has(id)) fail(422, 'VALIDATION_ERROR', `Повтор правила: ${id}.`);
    const premises = rule.if;
    if (!Array.isArray(premises) || premises.length < 1 || premises.length > MAX_PREMISES) fail(422, 'VALIDATION_ERROR', `Правило ${id}: if — от 1 до ${MAX_PREMISES} посылок.`);
    out.set(id, {
      id,
      name: typeof rule.name === 'string' ? clip(rule.name, 120) : null,
      premises: premises.map((premise) => pattern(premise, id)),
      then: pattern(rule.then, id, true),
    });
  });
  return [...out.values()];
}

function snapshotRules(snapshot) {
  const out = [];
  for (const rule of arr(snapshot?.tables?.reason)) {
    if (!isObject(rule) || rule.kind !== 'transitive') continue;
    let decoded = rule.rule;
    if (typeof decoded === 'string') {
      try { decoded = JSON.parse(decoded); } catch { decoded = decoded; }
    }
    const rel = isObject(decoded) ? decoded.rel : decoded;
    if (typeof rel !== 'string' || !/^[a-z][a-z0-9_]{0,39}$/.test(rel)) continue;
    out.push({ id: `transitive:${rel}`, name: `Транзитивность ${rel}`,
      premises: [['?x', rel, '?y', false], ['?y', rel, '?z', false]], then: ['?x', rel, '?z', false] });
  }
  return out;
}

function factKey(fact) {
  return `${fact.subject}\u0000${fact.predicate}\u0000${fact.object}\u0000${fact.negated ? '1' : '0'}`;
}

function localReason(input, snapshot, now = Date.now) {
  assertKeys(input, ['facts', 'rules', 'entity', 'relation', 'limits'], 'reason');
  const limits = normalizeLimits(input.limits);
  const facts = new Map();
  const byPredicate = new Map();
  const seen = new Set();
  let matchesSeen = 0;

  const nextFactId = () => {
    let n = facts.size + 1;
    while (facts.has(`f${n}`)) n++;
    return `f${n}`;
  };
  const put = (fact) => {
    const key = factKey(fact);
    if (seen.has(key)) return;
    let id = typeof fact.id === 'string' && fact.id !== '' ? fact.id : nextFactId();
    if (facts.has(id)) id = nextFactId();
    const stored = { ...fact, id, depth: 0 };
    facts.set(id, stored);
    seen.add(key);
    const list = byPredicate.get(stored.predicate) ?? [];
    list.push(id);
    byPredicate.set(stored.predicate, list);
  };

  for (const fact of inputFacts(input.facts)) put(fact);

  let entity = null;
  if (Object.hasOwn(input, 'entity')) {
    entity = typeof input.entity === 'string' ? input.entity.trim() : '';
    if (entity === '' || textLen(entity) > 60) fail(422, 'VALIDATION_ERROR', 'entity: непустой идентификатор до 60 знаков.');
    let relation = null;
    if (Object.hasOwn(input, 'relation')) {
      relation = typeof input.relation === 'string' ? input.relation.trim() : '';
      if (!/^[a-z][a-z0-9_]{0,39}$/.test(relation)) fail(422, 'VALIDATION_ERROR', 'relation: имя связи из строчных латинских букв, цифр и «_».');
    }
    const known = arr(snapshot?.tables?.entity).some((item) => isObject(item) && item.id === entity);
    if (!known) fail(404, 'NOT_FOUND', 'Сущность не найдена.');
    for (const link of arr(snapshot?.tables?.link)) {
      if (!isObject(link) || link.from_id !== entity) continue;
      if (relation !== null && link.rel !== relation) continue;
      if (typeof link.rel !== 'string' || link.rel === '' || typeof link.to_id !== 'string' || link.to_id === '') continue;
      put({ id: null, subject: entity, predicate: link.rel, object: link.to_id, source: null, confidence: null, negated: false, depth: 0 });
    }
    for (const fact of arr(snapshot?.tables?.fact)) {
      if (!isObject(fact) || fact.subject !== entity) continue;
      if (typeof fact.predicate !== 'string' || fact.predicate === '' || typeof fact.object !== 'string' || fact.object === '') continue;
      put({ id: null, subject: entity, predicate: fact.predicate, object: fact.object, source: typeof fact.src === 'string' ? fact.src : null, confidence: null, negated: false, depth: 0 });
    }
  }

  const rules = inputRules(input.rules);
  if (entity !== null) {
    const merged = new Map(rules.map((rule) => [rule.id, rule]));
    for (const rule of snapshotRules(snapshot)) merged.set(rule.id, rule);
    rules.length = 0;
    rules.push(...merged.values());
  }
  rules.sort((a, b) => a.id < b.id ? -1 : a.id > b.id ? 1 : 0);

  const unify = (patternTerm, value, binding) => {
    if (patternTerm === '_') return binding;
    if (patternTerm.startsWith('?')) {
      const name = patternTerm.slice(1);
      if (Object.hasOwn(binding, name)) return binding[name] === value ? binding : null;
      return { ...binding, [name]: value };
    }
    return patternTerm === value ? binding : null;
  };
  const matches = (premises, currentFacts, index) => {
    const out = [];
    const walk = (at, binding, ids) => {
      if (++matchesSeen > MAX_MATCHES) fail(422, 'VALIDATION_ERROR', 'Слишком много совпадений правил: сузьте facts/rules или пределы.');
      if (at === premises.length) {
        if (out.length >= MAX_MATCH_RESULTS) fail(422, 'VALIDATION_ERROR', 'Слишком много совпадений правил: сузьте facts/rules или пределы.');
        out.push({ binding, facts: ids });
        return;
      }
      const premise = premises[at];
      for (const factId of byPredicate.get(premise[1]) ?? []) {
        const fact = currentFacts.get(factId);
        if (!fact || fact.negated !== Boolean(premise[3])) continue;
        const one = unify(premise[0], fact.subject, binding);
        if (one === null) continue;
        const two = unify(premise[2], fact.object, one);
        if (two === null) continue;
        walk(at + 1, two, [...ids, factId]);
      }
    };
    walk(0, {}, []);
    return out;
  };
  const conclude = (ruleThen, binding) => {
    const value = (patternTerm) => patternTerm !== '_' && patternTerm.startsWith('?') ? String(binding[patternTerm.slice(1)] ?? '') : patternTerm;
    return { id: null, subject: value(ruleThen[0]), predicate: ruleThen[1], object: value(ruleThen[2]), source: null, confidence: null, negated: Boolean(ruleThen.negated), depth: 0 };
  };
  const hasNew = (rule, currentFacts) => matches(rule.premises, currentFacts, 0).some((match) => !seen.has(factKey(conclude(rule.then, match.binding))));
  const anyNew = (currentFacts) => rules.some((rule) => hasNew(rule, currentFacts));

  const start = now();
  const steps = [];
  const proof = new Map([...facts.keys()].map((id) => [id, null]));
  let stop = 'complete';
  let reason = null;

  for (let round = 1; round <= limits.maxDepth; round++) {
    const before = facts.size;
    let interrupted = false;
    for (const rule of rules) {
      if (now() - start >= limits.maxMillis) {
        if (anyNew(facts)) { stop = 'time_limit'; reason = stopReason('time_limit', limits, null, steps.length); interrupted = true; }
        break;
      }
      if (steps.length >= limits.maxSteps) {
        if (hasNew(rule, facts)) { stop = 'step_limit'; reason = stopReason('step_limit', limits, rule.id, steps.length); interrupted = true; break; }
        continue;
      }
      for (const match of matches(rule.premises, facts, 0)) {
        let depth = 0;
        for (const factId of match.facts) depth = Math.max(depth, facts.get(factId)?.depth ?? 0);
        depth++;
        if (depth > round) continue;
        const conclusion = conclude(rule.then, match.binding);
        if (seen.has(factKey(conclusion))) continue;
        if (steps.length >= limits.maxSteps) { stop = 'step_limit'; reason = stopReason('step_limit', limits, rule.id, steps.length); interrupted = true; break; }
        const id = nextFactId();
        const stored = { ...conclusion, id, depth };
        facts.set(id, stored);
        seen.add(factKey(stored));
        const list = byPredicate.get(stored.predicate) ?? [];
        list.push(id);
        byPredicate.set(stored.predicate, list);
        const stepId = `s${steps.length + 1}`;
        steps.push({ id: stepId, rule: rule.id, premises: match.facts, conclusion: id, depth });
        proof.set(id, stepId);
      }
      if (interrupted) break;
    }
    if (interrupted || facts.size === before) break;
  }

  if (stop === 'complete') {
    for (const rule of rules) {
      const beyond = matches(rule.premises, facts, 0).some((match) => {
        let depth = 1;
        for (const factId of match.facts) depth = Math.max(depth, (facts.get(factId)?.depth ?? 0) + 1);
        return depth > limits.maxDepth && !seen.has(factKey(conclude(rule.then, match.binding)));
      });
      if (beyond) { stop = 'depth_limit'; reason = stopReason('depth_limit', limits, rule.id, steps.length); break; }
    }
  }
  if (stop === 'complete' && now() - start >= limits.maxMillis && anyNew(facts)) {
    stop = 'time_limit';
    reason = stopReason('time_limit', limits, null, steps.length);
  }

  const ordered = [...facts.values()].sort((a, b) => a.depth - b.depth || (a.id < b.id ? -1 : a.id > b.id ? 1 : 0));
  const proofIds = [...proof.keys()].sort((a, b) => a < b ? -1 : a > b ? 1 : 0);
  const maxDepth = ordered.reduce((max, fact) => Math.max(max, fact.depth), 0);
  return {
    format: MIND_FORMATS.reason,
    snapshot: typeof snapshot?.version === 'string' ? snapshot.version : null,
    facts: ordered,
    steps,
    proof: proofIds.map((fact) => ({ fact, step: proof.get(fact) })),
    confidence: null,
    partial: stop !== 'complete',
    stop,
    reason,
    limits,
    used: { steps: steps.length, facts: facts.size, maxDepth, elapsedMs: Math.round(now() - start) },
  };
}

function stopReason(stop, limits, rule, used) {
  if (stop === 'depth_limit') return { code: 'depth_limit', rule, depth: limits.maxDepth + 1, limit: limits.maxDepth, message: `Есть применимое правило глубже предела ${limits.maxDepth}.` };
  if (stop === 'step_limit') return { code: 'step_limit', rule, used, limit: limits.maxSteps, message: `Выведено шагов ${used}, предел ${limits.maxSteps}.` };
  return { code: 'time_limit', rule, limitMs: limits.maxMillis, message: `Истекло время вывода, предел ${limits.maxMillis} мс.` };
}

function findEntity(snapshot, id) {
  return arr(snapshot?.tables?.entity).find((item) => isObject(item) && item.id === id) ?? null;
}

function titleOf(snapshot, id) {
  return findEntity(snapshot, id)?.title_ru ?? id;
}

function localExplain(input, snapshot) {
  assertKeys(input, ['entity'], 'explain');
  const entity = typeof input.entity === 'string' ? input.entity.trim() : '';
  if (entity === '') fail(422, 'VALIDATION_ERROR', 'Укажите сущность.');
  const card = findEntity(snapshot, entity);
  if (card === null) fail(404, 'NOT_FOUND', 'Сущность не найдена.');
  const reason = createReason(snapshot);
  const base = reason.explain(entity);
  const reasoning = localReason({ entity, limits: { maxDepth: 8, maxSteps: 200, maxMillis: 1500 } }, snapshot);
  return {
    format: MIND_FORMATS.explain,
    snapshot: typeof snapshot?.version === 'string' ? snapshot.version : null,
    entity,
    title: card.title_ru ?? entity,
    kind: card.kind ?? null,
    text: base.text,
    facts: base.facts,
    links: base.links,
    evidence: base.facts.map((fact) => String(fact.id ?? '')).filter(Boolean),
    reasoning: {
      steps: reasoning.steps,
      proof: reasoning.proof,
      partial: reasoning.partial,
      stop: reasoning.stop,
      limits: reasoning.limits,
      used: reasoning.used,
    },
  };
}

function localAnalogy(input, snapshot, now = Date.now) {
  assertKeys(input, ['source', 'target', 'limit'], 'analogy');
  const id = (value, field) => {
    if (typeof value !== 'string' || value.trim() === '' || textLen(value.trim()) > 60) fail(422, 'VALIDATION_ERROR', `${field}: непустой идентификатор до 60 знаков.`);
    return value.trim();
  };
  const source = id(input.source, 'source');
  const target = id(input.target, 'target');
  if (source === target) fail(422, 'VALIDATION_ERROR', 'source и target должны различаться.');
  const limit = input.limit ?? MAX_ANALOGY_NODES;
  if (!Number.isInteger(limit) || limit < 1 || limit > MAX_ANALOGY_NODES) fail(422, 'VALIDATION_ERROR', `limit: целое от 1 до ${MAX_ANALOGY_NODES}.`);
  if (findEntity(snapshot, source) === null || findEntity(snapshot, target) === null) fail(404, 'NOT_FOUND', 'Сущность не найдена.');

  const edges = new Map();
  for (const link of arr(snapshot?.tables?.link)) {
    if (!isObject(link)) continue;
    const from = typeof link.from_id === 'string' ? link.from_id : '';
    const to = typeof link.to_id === 'string' ? link.to_id : '';
    const rel = typeof link.rel === 'string' ? link.rel : '';
    if (from === '' || to === '' || rel === '') continue;
    const relations = edges.get(from) ?? new Map();
    const neighbors = relations.get(rel) ?? [];
    neighbors.push(to);
    relations.set(rel, neighbors);
    edges.set(from, relations);
  }
  const start = now();
  const mapping = [[source, target]];
  const known = new Map([[source, target]]);
  const used = new Set([target]);
  const matched = [];
  for (let i = 0; i < mapping.length; i++) {
    if (now() - start > MAX_ANALOGY_MILLIS) break;
    const [left, right] = mapping[i];
    const leftEdges = edges.get(left) ?? new Map();
    const rightEdges = edges.get(right) ?? new Map();
    for (const relation of [...leftEdges.keys()].sort()) {
      if (!rightEdges.has(relation)) continue;
      const leftNeighbors = [...leftEdges.get(relation)].sort();
      const rightNeighbors = [...rightEdges.get(relation)].sort();
      for (let index = 0; index < leftNeighbors.length; index++) {
        const leftNeighbor = leftNeighbors[index];
        const rightNeighbor = rightNeighbors[index] ?? null;
        if (rightNeighbor === null) break;
        matched.push({ source_edge: `${left}:${relation}:${leftNeighbor}`, target_edge: `${right}:${relation}:${rightNeighbor}` });
        if (!known.has(leftNeighbor) && !used.has(rightNeighbor) && mapping.length < limit) {
          known.set(leftNeighbor, rightNeighbor);
          used.add(rightNeighbor);
          mapping.push([leftNeighbor, rightNeighbor]);
        }
      }
    }
  }
  const transfers = [];
  for (const [relation, neighbors] of edges.get(source) ?? new Map()) {
    if ((edges.get(target) ?? new Map()).has(relation)) continue;
    for (const neighbor of neighbors) {
      if (!known.has(neighbor) || transfers.length >= MAX_TRANSFERS) continue;
      transfers.push({
        id: `t${transfers.length + 1}`,
        proposition: { subject: target, predicate: relation, object: known.get(neighbor) },
        based_on: [`${source}:${relation}:${neighbor}`, `mapping:${source}:${target}`],
        status: 'hypothesis',
      });
    }
  }
  let question = null;
  if (matched.length === 0) question = `Общих связей между «${titleOf(snapshot, source)}» и «${titleOf(snapshot, target)}» не найдено. Какие признаки считать главными?`;
  else if (transfers.length) question = `Перенос — только гипотеза. Проверьте: ${transfers.map((item) => `${item.proposition.predicate} → ${item.proposition.object}`).join('; ')}?`;
  return {
    format: MIND_FORMATS.analogy,
    snapshot: typeof snapshot?.version === 'string' ? snapshot.version : null,
    source,
    target,
    mapping: mapping.map(([left, right]) => ({ source: left, target: right })),
    matched,
    transfers,
    question,
    limits: { nodes: limit, transfers: MAX_TRANSFERS },
    used: { nodes: mapping.length, edges: matched.length, elapsedMs: Math.round(now() - start) },
  };
}

const KIND_LABELS = {
  country: 'страна', continent: 'континент', city: 'город', place: 'место', river: 'река', mountain: 'гора', ocean: 'океан',
  scientist: 'учёный', person: 'человек', artist: 'художник', writer: 'писатель', composer: 'композитор', organ: 'орган',
  system: 'система', organism: 'организм', work: 'произведение', book: 'книга', movement: 'направление', discovery: 'открытие',
  animal: 'животное', plant: 'растение',
};

function words(text) {
  return String(text ?? '').toLowerCase().replace(/[^\p{L}\p{N}]+/gu, ' ').trim().split(/\s+/u).filter(Boolean);
}

function wordMatches(input, titleWord) {
  if (input === titleWord) return true;
  const shortest = Math.min(textLen(input), textLen(titleWord));
  if (shortest < 4) return false;
  const left = Array.from(input), right = Array.from(titleWord);
  let common = 0;
  for (let i = 0; i < shortest; i++) {
    if (left[i] !== right[i]) break;
    common++;
  }
  return common >= 4 && common / shortest >= 0.75;
}

function ambiguityMentions(text, snapshot) {
  const inputWords = words(text);
  if (!inputWords.length) return [];
  const out = [];
  for (const entity of arr(snapshot?.tables?.entity)) {
    if (!isObject(entity)) continue;
    const id = typeof entity.id === 'string' ? entity.id : '';
    const title = typeof entity.title_ru === 'string' ? entity.title_ru.trim() : '';
    if (id === '' || title === '') continue;
    const titleWords = words(title);
    if (!titleWords.length) continue;
    let matched = true, score = 0;
    for (const word of titleWords) {
      if (!inputWords.some((input) => wordMatches(input, word))) { matched = false; break; }
      score += textLen(word);
    }
    if (!matched) continue;
    if (String(text).trim().toLowerCase().replace(/\s+/gu, ' ') === title.trim().toLowerCase().replace(/\s+/gu, ' ')) score += 1000;
    out.push({ id, title, kind: typeof entity.kind === 'string' ? entity.kind : '', score, mentions: titleWords.length });
  }
  out.sort((a, b) => b.score - a.score || b.mentions - a.mentions || (a.id < b.id ? -1 : a.id > b.id ? 1 : 0));
  return out.map(({ id, title, kind }) => ({ id, title, kind }));
}

function localAmbiguity(input, snapshot) {
  assertKeys(input, ['text'], 'ambiguous');
  const text = typeof input.text === 'string' ? input.text.trim() : '';
  if (text === '' || textLen(text) > MAX_AMBIGUITY_TEXT) fail(422, 'VALIDATION_ERROR', `text: непустая строка до ${MAX_AMBIGUITY_TEXT} знаков.`);
  const candidates = ambiguityMentions(text, snapshot);
  const meanings = candidates.map((candidate, index) => {
    const label = candidate.title + (candidate.kind !== '' ? ` (${KIND_LABELS[candidate.kind] ?? candidate.kind})` : '');
    return { id: `m${index + 1}`, label, entity: candidate.id, evidence: [`entity:${candidate.id}`] };
  });
  if (!meanings.length) return { format: MIND_FORMATS.ambiguous, text, status: 'unknown', meanings: [], selected: null, question: `Не знаю такого понятия: «${text}». Уточните, что имеется в виду.` };
  if (meanings.length === 1) return { format: MIND_FORMATS.ambiguous, text, status: 'resolved', meanings, selected: meanings[0].id, question: null };
  return { format: MIND_FORMATS.ambiguous, text, status: 'ambiguous', meanings, selected: null,
    question: `Вы имеете в виду ${meanings.map((meaning) => `«${meaning.label}»`).join(' или ')}?` };
}

function dialogueState(raw) {
  if (raw === null || raw === undefined) raw = {};
  if (!isObject(raw)) fail(422, 'VALIDATION_ERROR', 'state должен быть объектом.');
  assertKeys(raw, ['id', 'topic', 'context', 'history', 'pending', 'questions', 'focus'], 'state');
  const context = [];
  const rawContext = raw.context ?? [];
  for (const id of typeof rawContext === 'string' ? [rawContext] : arr(rawContext)) if (typeof id === 'string' && id.trim() !== '') context.push(id.trim());
  const history = [];
  for (const turn of arr(raw.history)) {
    if (!isObject(turn)) continue;
    const role = turn.role === 'assistant' ? 'assistant' : 'user';
    const text = typeof turn.text === 'string' ? clip(turn.text, MAX_DIALOGUE_TEXT) : '';
    if (text !== '') history.push({ role, text });
  }
  const pending = arr(raw.pending).filter((id) => typeof id === 'string');
  const questions = [];
  for (const question of arr(raw.questions)) {
    if (!isObject(question)) continue;
    const id = typeof question.id === 'string' ? question.id : '';
    const text = typeof question.text === 'string' ? question.text : '';
    if (id === '' || text === '') continue;
    const options = [];
    for (const option of arr(question.options)) {
      if (!isObject(option) || typeof option.entity !== 'string') continue;
      options.push({ id: String(option.id ?? ''), label: clip(option.label ?? '', 200), entity: option.entity, kind: clip(option.kind ?? '', 40) });
    }
    questions.push({ id, text: clip(text, 500), status: question.status === 'answered' ? 'answered' : 'open',
      answer: typeof question.answer === 'string' ? clip(question.answer, MAX_DIALOGUE_TEXT) : null, options });
  }
  return {
    id: typeof raw.id === 'string' && raw.id !== '' ? clip(raw.id, 60) : 'dialog-1',
    topic: typeof raw.topic === 'string' ? clip(raw.topic, 60) : null,
    focus: typeof raw.focus === 'string' ? raw.focus : null,
    context: [...new Set(context)],
    history,
    pending: [...new Set(pending)],
    questions,
  };
}

async function modelAnswer(ask, question, context) {
  if (typeof ask !== 'function') return null;
  let answer;
  try { answer = await ask(question, context); } catch { return null; }
  if (answer === null || answer === undefined) return null;
  if (typeof answer === 'string') answer = { text: answer };
  if (!isObject(answer)) return null;
  const text = String(answer.text ?? '').trim();
  if (text === '') return null;
  const model = String(answer.model ?? 'external').trim();
  return { text: clip(text, 4000), model: model !== '' ? clip(model, 80) : 'external' };
}

export function prepareModelContext({ text = '', state = null, snapshot = null, focus = null } = {}) {
  const subject = focus ?? state?.focus ?? null;
  const topicId = subject ?? state?.topic ?? null;
  const context = { topic: topicId === null ? null : titleOf(snapshot, topicId), goal: clip(text, 600), facts: [], links: [], history: [] };
  if (subject !== null) {
    for (const fact of arr(snapshot?.tables?.fact)) {
      if (!isObject(fact) || fact.subject !== subject) continue;
      context.facts.push({ predicate: clip(fact.predicate ?? '', 40), object: clip(fact.object ?? '', 200) });
      if (context.facts.length >= 20) break;
    }
    for (const link of arr(snapshot?.tables?.link)) {
      if (!isObject(link) || link.from_id !== subject) continue;
      context.links.push({ rel: clip(link.rel ?? '', 40), to: clip(link.to_id ?? '', 60) });
      if (context.links.length >= 20) break;
    }
  }
  for (const turn of arr(state?.history).slice(-6)) {
    if (!isObject(turn)) continue;
    context.history.push({ role: turn.role === 'assistant' ? 'assistant' : 'user', text: clip(turn.text ?? '', 1000) });
  }
  return context;
}

function isQuestionText(text) {
  return /(?:когда|где|кто|что|почему|столиц|сколько|\?)/iu.test(text);
}

async function localDialogue(input, snapshot, ask) {
  assertKeys(input, ['state', 'text', 'useModel'], 'dialogue');
  const text = typeof input.text === 'string' ? input.text.trim() : '';
  if (text === '' || textLen(text) > MAX_DIALOGUE_TEXT) fail(422, 'VALIDATION_ERROR', `text: непустая строка до ${MAX_DIALOGUE_TEXT} знаков.`);
  const useModel = input.useModel ?? true;
  if (typeof useModel !== 'boolean') fail(422, 'VALIDATION_ERROR', 'useModel: логическое значение.');
  const state = dialogueState(input.state);
  if (state.focus !== null && findEntity(snapshot, state.focus) === null) fail(422, 'VALIDATION_ERROR', 'state.focus: неизвестная сущность.');
  state.history.push({ role: 'user', text });
  let questions = state.questions;
  const reason = createReason(snapshot);

  const finish = (reply, source, evidence) => {
    state.questions = questions;
    state.pending = questions.filter((question) => question.status === 'open').map((question) => question.id);
    state.history.push({ role: 'assistant', text: clip(reply, MAX_DIALOGUE_TEXT) });
    state.history = state.history.slice(-MAX_HISTORY);
    state.context = state.context.slice(-MAX_CONTEXT);
    state.topic = state.focus ?? state.topic;
    const publicState = { id: state.id, topic: state.topic, focus: state.focus, context: state.context, history: state.history, pending: state.pending, questions: state.questions };
    return { format: MIND_FORMATS.dialogue, reply, state: publicState,
      questions: questions.map((question) => ({ id: question.id, text: question.text, status: question.status, answer: question.answer })),
      evidence: [...new Set(evidence.filter((id) => typeof id === 'string' && id !== ''))], source };
  };
  const remember = (id) => {
    if (!state.context.includes(id)) state.context.push(id);
    state.context = state.context.slice(-MAX_CONTEXT);
  };
  const evidenceFor = (ids) => arr(snapshot?.tables?.fact)
    .filter((fact) => isObject(fact) && ids.includes(fact.subject) && isObject(fact))
    .slice(0, 10)
    .map((fact) => String(fact.id ?? ''))
    .filter(Boolean);
  const describe = (entity) => {
    const result = reason.explain(entity);
    return [result.text, arr(result.facts).map((fact) => String(fact.id ?? '')).filter(Boolean)];
  };
  const openQuestions = questions.filter((question) => question.status === 'open' && state.pending.includes(question.id));

  if (openQuestions.length) {
    const question = openQuestions[0];
    const inputWords = words(text);
    const scored = [];
    question.options.forEach((option, index) => {
      const haystack = `${option.label} ${option.entity} ${option.kind}`.toLowerCase();
      let score = text.trim().length >= 3 && haystack.includes(text.toLowerCase()) ? 1000 : 0;
      for (const word of inputWords) if (textLen(word) >= 3 && haystack.includes(word)) score += textLen(word);
      if (/^(?:перв|втор|трет|четв|пят)/u.test(text.toLowerCase()) && index === 0) score += 1;
      if (score > 0 && option.entity !== '') scored.push({ option, score });
    });
    const best = scored.reduce((max, item) => Math.max(max, item.score), 0);
    const possible = scored.filter((item) => item.score === best).map((item) => item.option);
    if (possible.length !== 1) return finish(`Уточните, пожалуйста: ${question.text}`, 'symbolic', []);
    for (const item of questions) if (item.id === question.id) { item.status = 'answered'; item.answer = text; }
    state.pending = state.pending.filter((id) => id !== question.id);
    state.focus = possible[0].entity;
    remember(state.focus);
    const [reply, evidence] = describe(state.focus);
    return finish(reply, 'symbolic', evidence);
  }

  const mentions = ambiguityMentions(text, snapshot);
  const ids = [...new Set(mentions.map((mention) => mention.id))];

  if (ids.length >= 2 && /сравн/iu.test(text)) {
    const a = state.focus ?? ids[0];
    const b = ids[0] === a ? ids[1] : ids[0];
    const result = reason.compare(a, b);
    remember(a); remember(b);
    state.focus = a;
    return finish(result.text, 'symbolic', evidenceFor([a, b]));
  }
  if (state.focus !== null && ids.length === 1 && ids[0] !== state.focus && /сравн/iu.test(text)) {
    const result = reason.compare(state.focus, ids[0]);
    remember(ids[0]);
    return finish(result.text, 'symbolic', evidenceFor([state.focus, ids[0]]));
  }
  if (ids.length > 1) {
    const options = mentions.map((mention, index) => ({
      id: `m${index + 1}`,
      label: mention.title + (mention.kind !== '' ? ` (${KIND_LABELS[mention.kind] ?? mention.kind})` : ''),
      entity: mention.id,
      kind: mention.kind,
    }));
    const question = { id: 'q1', text: `Вы имеете в виду ${options.map((option) => `«${option.label}»`).join(' или ')}?`, status: 'open', answer: null, options };
    questions = [...questions, question];
    state.pending = [...new Set([...state.pending, question.id])];
    return finish(question.text, 'symbolic', []);
  }
  if (ids.length === 1) {
    const focus = ids[0];
    state.focus = focus;
    remember(focus);
    if (isQuestionText(text)) {
      const answer = reason.qa(`${text} ${titleOf(snapshot, focus)}`);
      const evidence = evidenceFor([focus]);
      if (!/^Не знаю/iu.test(String(answer?.answer ?? ''))) return finish(answer.answer, 'symbolic', evidence);
      if (useModel) {
        const context = prepareModelContext({ text, state, snapshot, focus });
        const answerModel = await modelAnswer(ask, text, context);
        if (answerModel) {
          const result = finish(answerModel.text, 'model', []);
          result.model = answerModel.model;
          return result;
        }
        return finish('Не знаю ответа на этот вопрос: символические знания его не покрывают.', 'unknown', []);
      }
      return finish(`Не знаю ответа на этот вопрос о «${titleOf(snapshot, focus)}».`, 'unknown', evidence);
    }
    const [reply, evidence] = describe(focus);
    return finish(reply, 'symbolic', evidence);
  }
  if (state.focus !== null) {
    const focus = state.focus;
    if (/(?:похож|ещё|еще)/iu.test(text)) {
      const similar = reason.analogy(focus, 10).filter((item) => item.id !== focus);
      if (similar.length) return finish(`Похожие: ${similar.slice(0, 5).map((item) => item.title).join(', ')}.`, 'symbolic', evidenceFor([focus]));
    }
    if (isQuestionText(text)) {
      const answer = reason.qa(`${text} ${titleOf(snapshot, focus)}`);
      if (!/^Не знаю/iu.test(String(answer?.answer ?? ''))) return finish(answer.answer, 'symbolic', evidenceFor([focus]));
    }
    if (useModel) {
      const context = prepareModelContext({ text, state, snapshot, focus });
      const answerModel = await modelAnswer(ask, text, context);
      if (answerModel) {
        const result = finish(answerModel.text, 'model', []);
        result.model = answerModel.model;
        return result;
      }
    }
    return finish(`Уточните вопрос о выбранной теме «${titleOf(snapshot, focus)}».`, 'unknown', []);
  }
  if (useModel) {
    const context = prepareModelContext({ text, state, snapshot });
    const answerModel = await modelAnswer(ask, text, context);
    if (answerModel) {
      const result = finish(answerModel.text, 'model', []);
      result.model = answerModel.model;
      return result;
    }
    return finish('Не знаю ответа на этот вопрос: символические знания его не покрывают.', 'unknown', []);
  }
  return finish('Не знаю такого понятия. Уточните, о чём идёт речь.', 'unknown', []);
}

async function remoteModelTurn(result, text, snapshot, ask) {
  if (typeof ask !== 'function') return result;
  const state = result.state ?? {};
  const history = arr(state.history).map((turn) => ({ role: turn.role === 'assistant' ? 'assistant' : 'user', text: String(turn.text ?? '') }));
  const last = history[history.length - 1];
  if (last && last.role === 'assistant' && last.text === result.reply) history.pop();
  const context = prepareModelContext({ text, state: { ...state, history }, snapshot });
  const answer = await modelAnswer(ask, text, context);
  if (!answer) return { ...result, modelUnavailable: true };
  history.push({ role: 'assistant', text: answer.text });
  const questions = arr(result.questions);
  return {
    ...result,
    format: MIND_FORMATS.dialogue,
    reply: answer.text,
    state: {
      id: state.id ?? 'dialog-1',
      topic: state.focus ?? state.topic ?? null,
      focus: state.focus ?? null,
      context: arr(state.context).slice(-MAX_CONTEXT),
      history: history.slice(-MAX_HISTORY),
      pending: questions.filter((question) => question.status === 'open').map((question) => question.id),
      questions,
    },
    evidence: [],
    source: 'model',
    model: answer.model,
    via: 'model',
    modelContext: context,
  };
}

export function createMindCore(options = {}) {
  const { fetchImpl, snapshot, ask, baseUrl = '/api/v1/rita', now = Date.now } = options;
  let cachedSnapshot;

  const resolveSnapshot = async () => {
    if (cachedSnapshot !== undefined) return cachedSnapshot;
    let value = snapshot;
    if (typeof value === 'function') value = value();
    value = await value;
    cachedSnapshot = value ?? null;
    return cachedSnapshot;
  };
  const transport = () => fetchImpl === undefined ? globalThis.fetch : fetchImpl;
  const endpoint = (route) => `${String(baseUrl).replace(/\/$/, '')}${route}`;

  const remote = async (route, body) => {
    const call = transport();
    if (typeof call !== 'function') fail(503, 'OFFLINE', 'PHP-разум недоступен: сеть не подключена.');
    let response;
    try {
      response = await call(endpoint(route), {
        method: 'POST',
        credentials: 'same-origin',
        headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi' },
        body: JSON.stringify(body),
      });
    } catch (error) {
      fail(503, 'OFFLINE', `PHP-разум недоступен: ${error?.message ?? 'сеть не отвечает'}.`);
    }
    let data = null;
    try { data = await response.json(); } catch { data = null; }
    if (!response.ok) {
      if ((!data || typeof data.code !== 'string') && (response.status >= 500 || response.status === 404 || response.status === 405)) {
        fail(503, 'OFFLINE', `PHP-разум недоступен (HTTP ${response.status}).`);
      }
      fail(response.status, data?.code ?? 'REMOTE_ERROR', data?.detail ?? data?.message ?? 'PHP-разум вернул ошибку.');
    }
    if (!isObject(data)) fail(502, 'BAD_RESPONSE', 'PHP-разум вернул пустой ответ.');
    return data;
  };

  const isOffline = (error) => error instanceof MindError && error.code === 'OFFLINE';

  const execute = async (route, input, local, requireSnapshot = true) => {
    const call = transport();
    let offline = null;
    if (typeof call === 'function') {
      try {
        const data = await remote(route, input);
        return { ...data, via: 'php' };
      } catch (error) {
        if (!isOffline(error)) throw error;
        offline = error;
      }
    } else {
      offline = new MindError(503, 'OFFLINE', 'PHP-разум недоступен: сеть не подключена.');
    }
    const resolved = await resolveSnapshot();
    if (requireSnapshot && !resolved) fail(503, 'OFFLINE', `PHP-разум недоступен, а снимка базы нет: ${offline.message}`);
    const result = await local(resolved ?? {});
    return { ...result, via: result.source === 'model' ? 'model' : 'local' };
  };

  const core = {
    async reason(input = {}) {
      return execute('/reason', input, (resolved) => localReason(input, resolved, now), Object.hasOwn(input, 'entity'));
    },
    async explain(input = {}) {
      return execute('/explain', input, (resolved) => localExplain(input, resolved));
    },
    async analogy(input = {}) {
      return execute('/analogy', input, (resolved) => localAnalogy(input, resolved, now));
    },
    async ambiguous(input = {}) {
      return execute('/ambiguous', input, (resolved) => localAmbiguity(input, resolved));
    },
    async dialogue(input = {}) {
      const call = transport();
      let result = null;
      let offline = null;
      if (typeof call === 'function') {
        try {
          const data = await remote('/dialogue', { ...input, useModel: false });
          result = { ...data, via: 'php' };
        } catch (error) {
          if (!isOffline(error)) throw error;
          offline = error;
        }
      } else {
        offline = new MindError(503, 'OFFLINE', 'PHP-разум недоступен: сеть не подключена.');
      }
      if (result === null) {
        const resolved = await resolveSnapshot();
        if (!resolved) fail(503, 'OFFLINE', `PHP-разум недоступен, а снимка базы нет: ${offline.message}`);
        result = { ...(await localDialogue(input, resolved, ask)), via: 'local' };
        if (result.source === 'model') result.via = 'model';
      }
      if (result.source === 'unknown' && result.via === 'php' && input.useModel !== false && typeof ask === 'function') {
        const resolved = (await resolveSnapshot()) ?? {};
        return remoteModelTurn(result, input.text ?? '', resolved, ask);
      }
      return result;
    },
    async create(input = {}) {
      return { ...(await remote('/create', input)), via: 'php' };
    },
    async chain(input = {}) {
      return { ...(await remote('/chain', input)), via: 'php' };
    },
    async prepareModelContext(input = {}) {
      const resolved = (await resolveSnapshot()) ?? {};
      return prepareModelContext({ ...input, snapshot: resolved });
    },
    async run(request = {}) {
      const action = String(request?.action ?? '');
      if (!ACTIONS.has(action)) fail(422, 'VALIDATION_ERROR', `Неизвестное действие разума: ${action || 'пусто'}.`);
      const input = isObject(request.input) ? request.input : Object.fromEntries(Object.entries(request).filter(([key]) => key !== 'action'));
      const result = await core[action](input);
      return { ok: true, action, result, via: result.via };
    },
    async tryRun(request = {}) {
      const action = String(request?.action ?? '');
      try {
        return await core.run(request);
      } catch (error) {
        const wrapped = error instanceof MindError ? error : new MindError(500, 'INTERNAL_ERROR', error?.message ?? 'Ошибка разума.');
        return { ok: false, action, error: { status: wrapped.status, code: wrapped.code, message: wrapped.message } };
      }
    },
  };
  return core;
}
