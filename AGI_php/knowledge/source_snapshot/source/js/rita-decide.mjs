/** Варианты, инженерные критерии и журнал решений Риты. Реализация — этап исполнителя 5. */

import { simplySupportedBeam, assessProductLoad, objectivesOf, paretoFront } from './rita-engineering.mjs';

const copy = (x) => JSON.parse(JSON.stringify(x ?? null));
const num = (x, d = 0) => Number.isFinite(Number(x)) ? Number(x) : d;
const requirementsOf = (input) => input?.requirements ?? input ?? {};

/** Формирует варианты из готовых схем или из фабрики изделия, не подменяя неизвестные требования. */
export function makeVariants(input, ctx = {}) {
  const req = requirementsOf(input), supplied = input?.variants ?? req.variants ?? ctx.variants;
  let variants = Array.isArray(supplied) ? supplied.map(copy) : [];
  if (!variants.length && typeof ctx.variantFactory === 'function') variants = ctx.variantFactory(req).map(copy);
  if (!variants.length && typeof ctx.productOf === 'function') {
    const base = ctx.productOf(req.source ?? req.text ?? req.goal ?? '', ctx.kb, { improve: false });
    if (base) variants = [{ id: 'v1', name: 'по схеме Риты', commands: base.commands ?? base.rcl, product: base }];
  }
  if (!variants.length) variants = [{ id: 'v1', name: 'исходный вариант', ...copy(req.geometry ?? {}) }];
  const criteria = req.criteria ?? ctx.criteria ?? [{ name: 'structural', direction: 'min', weight: 5 }, { name: 'massKg', direction: 'min', weight: 2 }, { name: 'parts', direction: 'min', weight: 1 }];
  return { variants: variants.map((v, i) => ({ id: v.id ?? `v${i + 1}`, name: v.name ?? `вариант ${i + 1}`, ...v })), criteria, assumptions: [{ text: 'Расчёт предварительный, без замены проверки ядром и полного расчёта прочности.', source: 'rita' }] };
}

/** @returns {{objectives: object, feasible: boolean, structuralStatus: string|null, notes: string[]}} */
export function scoreVariant(variant, ctx = {}) {
  const v = copy(variant), req = requirementsOf(ctx.input ?? ctx.requirements ?? {}), notes = [];
  let structural = v.metrics?.structural ?? v.structural;
  if (!structural && v.beam) structural = simplySupportedBeam(v.beam);
  if (!structural && ctx.text && ctx.product) structural = assessProductLoad(ctx.text, ctx.product);
  const metrics = { ...(v.metrics ?? {}) };
  if (structural) metrics.structural = structural;
  if (!Number.isFinite(Number(metrics.massKg)) && v.mass) metrics.massKg = num(v.mass.massKg);
  const parts = num(metrics.parts, Array.isArray(v.commands) ? v.commands.length : 0);
  metrics.parts = parts;
  // Три состояния прочности: pass / fail / unknown. Без данных — unknown, а не pass (R-01).
  const structuralStatus = structural
    ? (structural.feasible === true || structural.status === 'pass') ? 'pass'
      : (structural.feasible === false || structural.status === 'fail') ? 'fail'
      : 'unknown'
    : null;
  const constraints = req.constraints ?? ctx.constraints ?? {};
  const violations = [];
  if (structural && constraints.maxDeflectionMm != null && structural.deflectionMm > Number(constraints.maxDeflectionMm)) violations.push(`прогиб ${structural.deflectionMm} мм больше ${constraints.maxDeflectionMm} мм`);
  if (metrics.massKg != null && constraints.maxMassKg != null && metrics.massKg > Number(constraints.maxMassKg)) violations.push(`масса ${metrics.massKg} кг больше ${constraints.maxMassKg} кг`);
  if (structuralStatus === 'fail') violations.push(structural?.note ?? 'не проходит расчёт прочности');
  if (violations.length) notes.push(...violations.map((x) => `Ограничение: ${x}`));
  if (structuralStatus === 'unknown') notes.push('прочность не проверена: нет материала, нагрузки или схемы');
  const feasible = !violations.length && structuralStatus !== 'unknown';
  const scored = { ...v, metrics, structural, structuralStatus, warnings: [...(v.warnings ?? []), ...notes], feasible, objectives: objectivesOf({ ...v, metrics, warnings: notes }) };
  return { ...scored, objectives: { ...scored.objectives, parts }, feasible: scored.feasible, notes };
}

/** @returns {{selected: object|null, bestAttempt: object|null, rationale: string, alternatives: object[]}} */
export function chooseVariant(variants, ctx = {}) {
  const list = (variants ?? []).map((v) => v.objectives ? v : scoreVariant(v, ctx));
  const criteria = ctx.criteria ?? [{ name: 'massKg', direction: 'min', weight: 1 }, { name: 'parts', direction: 'min', weight: 0.3 }];
  const value = (v, c) => {
    const name = c.name ?? c.value;
    return name === 'structural' || name === 'strength' ? (v.structural?.stressRatio ?? Infinity) + (v.structural?.deflectionRatio ?? 0) : num(v.metrics?.[name] ?? v.objectives?.[name], Infinity);
  };
  const score = (v) => criteria.reduce((s, c) => s + (c.direction === 'max' ? -1 : 1) * num(c.weight, 1) * value(v, c), 0);
  if (!list.length) return { selected: null, bestAttempt: null, rationale: 'Вариантов для выбора нет.', alternatives: [], evaluations: [], criteria, pareto: [] };
  const feasible = list.filter((v) => v.feasible);
  if (!feasible.length) {
    const bestAttempt = [...list].sort((a, b) => score(a) - score(b))[0];
    const notes = bestAttempt.notes ?? [];
    return { selected: null, bestAttempt, evaluations: list, criteria, pareto: [], alternatives: [], rationale: `Допустимого варианта нет: все требуют доработки. Ближайший — «${bestAttempt.name ?? bestAttempt.id}» (${bestAttempt.structuralStatus ?? 'без данных'}${notes.length ? `: ${notes.join('; ')}` : ''}).` };
  }
  const front = paretoFront(feasible);
  const selected = [...front].sort((a, b) => score(a) - score(b))[0] ?? feasible[0];
  const structural = selected.structural;
  const details = structural && Number.isFinite(Number(structural.deflectionMm)) ? `, прогиб ${structural.deflectionMm} мм${structural.allowableDeflectionMm ? ` при допуске ${structural.allowableDeflectionMm} мм` : ''}` : '';
  const rationale = `${selected.name ?? selected.id} выбрана: проходит жёсткие ограничения${details}; среди границы Парето выбран вариант с лучшим взвешенным сочетанием критериев. Решение изменится при изменении ограничений или весов критериев.`;
  return { selected, bestAttempt: null, evaluations: list, criteria, pareto: front, alternatives: list.filter((x) => x !== selected), rationale };
}

/** @returns {object} */
export function recordDecision(decision, ctx = {}) {
  const entry = { id: decision?.id ?? `decision-${Date.now().toString(36)}`, at: new Date().toISOString(), selected: decision?.selected?.id ?? decision?.selected ?? null, rationale: String(decision?.rationale ?? ''), alternatives: (decision?.alternatives ?? []).map((x) => x.id ?? x.name ?? x), author: ctx.author ?? 'rita', confirmedBy: ctx.confirmedBy ?? null, basis: copy(ctx.basis ?? decision?.criteria ?? {}), changes: copy(ctx.changes ?? []) };
  if (Array.isArray(ctx.log)) ctx.log.push(entry);
  return entry;
}
