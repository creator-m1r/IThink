/**
 * Рита — наблюдатель инициативы (F2, док 21 §5): превращает сигналы проекта в возможности (opportunities).
 *
 * Источники: проваленные обязательные проверки (fail → исправить), устаревшие/неизвестные (stale/unknown →
 * проверить), блокирующие замечания внутреннего проверяющего (repair). Каждая возможность получает отпечаток,
 * приоритет и целевой объект; наблюдатель создаёт возможность, а не правит модель сам.
 *
 *   observeProject(intent, review?) → opportunities[]
 *   feedFreedom(freedom, opportunities) — положить в очередь «Свободы», не дублируя по отпечатку.
 */
import { aggregateChecks } from './rita-project.mjs';
import { blockingFindings } from './rita-review.mjs';
import { addOpportunity, fingerprintOf, evaluateOpportunity } from './rita-freedom.mjs';

/** Сигналы проекта → возможности: проверки и замечания проверяющего. */
export function observeProject(intent, review = null) {
  const opportunities = [];
  for (const variant of intent?.variants ?? []) {
    const agg = aggregateChecks(intent, { variantId: variant.id });
    for (const b of agg.blocking) {
      const failed = b.result === 'fail';
      opportunities.push({
        contextId: intent.id, drive: failed ? 'repair' : 'verify', priority: failed ? 2 : 3,
        targetRef: { entityId: variant.id, revision: variant.documentRevision ?? null },
        trigger: failed ? 'check.failed' : `check.${b.result}`,
        observation: b.reason, requirementIds: b.requirementId ? [b.requirementId] : [],
        proposedAction: `${failed ? 'fix' : 'verify'}-${variant.id}`, checkIds: [b.id],
      });
    }
  }
  const findings = review ? blockingFindings(review) : [];
  for (const f of findings) {
    opportunities.push({
      contextId: intent?.id ?? null, drive: 'repair', priority: 2,
      targetRef: f.targetRef ?? null, trigger: 'review.blocking', observation: f.claim,
      requirementIds: f.requirementIds ?? [], proposedAction: f.suggestedAction ?? 'resolve-finding', checkIds: [],
    });
  }
  return opportunities;
}

/**
 * Кладёт возможности в очередь «Свободы» без дублей по отпечатку. Каждая возможность проходит общий policy
 * evaluator (по умолчанию ресурсы считаются доступными) и получает статус eligible/rejected/blocked/obsolete.
 */
export function feedFreedom(freedom, opportunities, ctx = {}) {
  const policy = { toolsAvailable: true, verifyAvailable: true, budgetAvailable: true, ...ctx };
  const seen = new Set(freedom.opportunities.map((o) => o.fingerprint));
  const added = [];
  for (const opp of opportunities) {
    if (seen.has(fingerprintOf(opp))) continue;
    seen.add(fingerprintOf(opp));
    const entry = addOpportunity(freedom, opp);
    const ev = evaluateOpportunity(entry, policy);
    entry.status = ev.status;
    entry.reasons = ev.reasons;
    added.push(entry);
  }
  return added;
}
