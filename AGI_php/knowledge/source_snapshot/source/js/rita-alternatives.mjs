/**
 * Рита — генератор исследовательских альтернатив (док 21 §15; аудит 26/27, N5 §8.2).
 *
 * Возвращает ДАННЫЕ, не исполняемый код. Первый набор стратегий конечен и проверяем: сечение, раскос, опора,
 * материал, компоновка. Изделие и ограничения определяют допустимые стратегии; модель/поиск подключаются
 * для новых гипотез с тем же контрактом. Каждая стратегия несёт изменённый ПРИНЦИП (новизна — по принципу,
 * а не по ID/цвету), исполняемый план, затронутые требования и обязательные проверки.
 *
 *   proposeAlternatives({ intent, baseline, priorAttempts, allowedMethods, budget })
 *     → [{ strategyId, label, changedPrinciple, hypothesis, plan, expectedEffect,
 *          affectedRequirements, requiredChecks, estimatedCost }]
 *   proposalToOpportunity(proposal, baseline) — данные → возможность «Свободы» (status проходит политику).
 */
import { fingerprintOf } from './rita-freedom.mjs';

export const STRATEGIES = Object.freeze([
  { id: 'section', label: 'Изменить сечение', principle: 'section', hypothesis: 'увеличение сечения уменьшит прогиб', requiredChecks: ['beam'], cost: 2, plan: () => ({ kind: 'scale-param', param: 't', factor: 1.6 }) },
  { id: 'brace', label: 'Добавить раскос', principle: 'brace', hypothesis: 'раскос уменьшит прогиб без роста габарита', requiredChecks: ['beam', 'clearance'], cost: 3, plan: () => ({ kind: 'add-member', member: 'brace' }) },
  { id: 'support', label: 'Добавить опору', principle: 'support', hypothesis: 'средняя опора уменьшит прогиб', requiredChecks: ['beam', 'clearance'], cost: 3, plan: () => ({ kind: 'add-support', member: 'mid-support' }) },
  { id: 'material', label: 'Заменить материал', principle: 'material', hypothesis: 'более прочный материал выдержит нагрузку', requiredChecks: ['beam'], cost: 1, plan: () => ({ kind: 'set-material', material: 'steel09g2s' }) },
  { id: 'layout', label: 'Изменить компоновку', principle: 'layout', hypothesis: 'другая компоновка жёстче при тех же габаритах', requiredChecks: ['beam', 'clearance'], cost: 4, plan: () => ({ kind: 'relayout', scheme: 'triangular' }) },
]);

/**
 * Возвращает непроверенные стратегии для текущего baseline. Уже испытанные (priorAttempts.strategyId) не повторяются —
 * после провала нужен другой содержательный план. allowedMethods ограничивает допустимые принципы.
 */
export function proposeAlternatives({ intent = null, baseline = null, priorAttempts = [], allowedMethods = null, budget = null } = {}) {
  const tried = new Set((priorAttempts ?? []).map((a) => a.strategyId).filter(Boolean));
  const affected = (intent?.requirements ?? []).filter((r) => r.modality === 'hard').map((r) => r.id);
  const out = [];
  for (const s of STRATEGIES) {
    if (allowedMethods && !allowedMethods.includes(s.id)) continue;
    if (tried.has(s.id)) continue;
    out.push({
      strategyId: s.id, label: s.label, changedPrinciple: s.principle, hypothesis: s.hypothesis,
      plan: s.plan(baseline), expectedEffect: { metric: 'deflectionMm', direction: 'min' },
      affectedRequirements: affected, requiredChecks: s.requiredChecks, estimatedCost: s.cost,
    });
  }
  const max = budget?.maxAlternatives ?? out.length;
  return out.slice(0, Math.max(0, max));
}

/** Данные-предложение → возможность «Свободы». Новизна — по changedPrinciple, не по имени/ID. */
export function proposalToOpportunity(proposal, baseline = null, ctx = {}) {
  const opp = {
    contextId: ctx.contextId ?? null, drive: 'explore', priority: 5,
    targetRef: { entityId: baseline?.variantId ?? baseline?.node ?? 'baseline', revision: baseline?.documentRevision ?? null },
    trigger: 'strategy', observation: proposal.hypothesis, proposedAction: `strategy:${proposal.strategyId}`,
    requirementIds: proposal.affectedRequirements ?? [], checkIds: proposal.requiredChecks ?? [],
    expectedEffect: proposal.expectedEffect ?? null,
    strategyId: proposal.strategyId, changedPrinciple: proposal.changedPrinciple, plan: proposal.plan,
    estimatedCost: proposal.estimatedCost ?? null,
  };
  opp.fingerprint = fingerprintOf(opp);
  return opp;
}
