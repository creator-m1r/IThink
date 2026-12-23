/**
 * Рита — отчёт доказательств: сводит ревизии, проверки, гипотезы, замечания и следующий шаг (док 20 §6.4, аудит §10 п.8).
 *
 * Каждое «достижение» ссылается на проверку; при пустом результате отчёт честно объясняет блокер.
 * Модель может сокращать и пояснять, но не добавлять числа и статусы, которых нет в записях.
 *
 *   evidenceReport({ intent, research, review, freedom, journal }) →
 *     { goal, constraints, outcome, verified, failed, unknown, hypotheses, variants,
 *       blockingFindings, next, events }
 */
import { aggregateChecks } from './rita-project.mjs';
import { researchSummary, nextExperiment } from './rita-experiment.mjs';
import { peekNextOpportunity } from './rita-freedom.mjs';

export function evidenceReport({ intent = null, research = null, review = null, freedom = null, journal = null } = {}) {
  const checks = intent ? aggregateChecks(intent, { variantId: null }) : null;
  const verified = [], failed = [], unknown = [];
  for (const c of checks?.checks ?? []) {
    if (c.result === 'pass') verified.push(c);
    else if (c.result === 'fail') failed.push(c);
    else if (c.result === 'unknown' || c.result === 'stale') unknown.push(c);
  }
  const variants = (intent?.variants ?? []).map((v) => {
    const agg = aggregateChecks(intent, { variantId: v.id });
    return { id: v.id, name: v.name, documentRevision: v.documentRevision ?? null, status: agg.status, mandatory: agg.counts.mandatory, passed: agg.counts.passed, blocking: agg.blocking };
  });
  const report = {
    goal: intent?.text ?? research?.goal ?? '',
    constraints: (intent?.requirements ?? []).filter((r) => r.modality === 'hard').map((r) => ({ name: r.name, value: r.value, unit: r.unit ?? null })),
    outcome: checks?.status ?? (intent ? 'unknown' : 'no-evidence'),
    verified, failed, unknown,
    hypotheses: research ? researchSummary(research) : null,
    variants,
    blockingFindings: (review?.findings ?? []).filter((f) => ['blocking', 'major'].includes(f.severity) && !['resolved', 'dismissed', 'stale', 'duplicate'].includes(f.status)).map((f) => ({ id: f.id, severity: f.severity, claim: f.claim })),
    next: freedom ? peekNextOpportunity(freedom) : research ? nextExperiment(research) : null,
    events: journal?.events?.length ?? 0,
    verifiedCount: verified.length, failedCount: failed.length, unknownCount: unknown.length,
  };
  return report;
}

/** Честный итог одной строкой: пройдено/провалено/неизвестно; без доказательств — не «готово». */
export function reportSummary(report) {
  if (report.outcome === 'no-evidence') return 'Доказательств нет: результат не готов.';
  const parts = [`проверок: ${report.verifiedCount} прошло, ${report.failedCount} не прошло, ${report.unknownCount} неизвестно/устарело`];
  if (report.blockingFindings.length) parts.push(`незакрытых замечаний: ${report.blockingFindings.length}`);
  if (report.next) parts.push(`следующий шаг: ${report.next.text ?? report.next.hypothesisId ?? report.next.id ?? ''}`);
  return parts.join('; ') + '.';
}
