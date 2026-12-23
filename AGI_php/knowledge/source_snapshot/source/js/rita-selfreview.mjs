/**
 * Рита — внутренний проверяющий как рабочая роль (док 22; аудит 26/27, N6).
 *
 * Наблюдает проект по курсору журнала, выдаёт неизменяемый снимок ревизии и детерминированные замечания:
 * покрытие ТЗ, провалы, устаревание, неизвестность. Проверяющий НЕ правит сцену: он формирует finding с
 * targetRef/requirementIds/severity и проверяемым вопросом; координатор ставит test_request через compute.
 * Закрытие замечания — только по N1 (resolver реальных доказательств). Позднее замечание к старой ревизии
 * помечается stale и не откатывает новую исправленную работу.
 *
 *   snapshotForRevision(intent, { variantId })        — неизменяемый срез требований/обязательств/попыток.
 *   deterministicFindings(intent, { variantId })      — правила → findings.
 *   observeFindings(intent, review, { variantId, journal }) — добавить новые (дедуп по отпечатку), курсор.
 *   testRequestFor(finding)                           — задание compute для проверки спора.
 *   reconcileFinding(review, findingId, currentRevision) — позднее замечание → stale, не откат.
 */
import { aggregateChecks } from './rita-project.mjs';
import { addFinding } from './rita-review.mjs';

const copy = (x) => (x == null ? null : JSON.parse(JSON.stringify(x)));

/** Неизменяемый снимок ревизии для проверки (только чтение). */
export function snapshotForRevision(intent, { variantId = null } = {}) {
  const variant = (intent?.variants ?? []).find((v) => v.id === variantId) ?? null;
  return copy({
    intentId: intent?.id ?? null, text: intent?.text ?? '',
    requirementsRevision: intent?.requirementsRevision ?? 1, documentRevision: variant?.documentRevision ?? null, variantId,
    requirements: (intent?.requirements ?? []).map((r) => ({ id: r.id, name: r.name, modality: r.modality, value: r.value, unit: r.unit })),
    obligations: (intent?.obligations ?? []).filter((o) => variantId == null || o.variantId == null || o.variantId === variantId).map((o) => ({ id: o.id, requirementId: o.requirementId, variantId: o.variantId, mandatory: o.mandatory !== false })),
    attempts: (intent?.checks ?? []).filter((a) => variantId == null || a.variantId == null || a.variantId === variantId).map((a) => ({ id: a.id, obligationId: a.obligationId, requirementId: a.requirementId, variantId: a.variantId, status: a.status, requirementsRevision: a.requirementsRevision, documentRevision: a.documentRevision, method: a.method })),
  });
}

/** Детерминированные замечания: покрытие hard-требований, провалы, stale, неизвестность. Без правок сцены. */
export function deterministicFindings(intent, { variantId = null } = {}) {
  const agg = aggregateChecks(intent, { variantId });
  const out = [];
  for (const b of agg.blocking) {
    const missing = b.missing || /нет плана|нет результата/.test(String(b.reason ?? ''));
    const kind = missing ? 'coverage' : b.result === 'stale' ? 'stale' : b.result === 'fail' ? 'check' : 'unknown';
    const severity = kind === 'check' || kind === 'coverage' ? 'blocking' : 'major';
    out.push({
      kind, severity, type: 'finding',
      targetRef: { entityId: b.id, variantId, revision: variantId ? (intent?.variants ?? []).find((v) => v.id === variantId)?.documentRevision ?? null : null },
      requirementsRevision: intent?.requirementsRevision ?? 1,
      claim: `${missing ? 'Не покрыто требование' : kind === 'stale' ? 'Проверка устарела' : kind === 'unknown' ? 'Проверка не выполнена' : 'Проверка не прошла'}: ${b.reason ?? b.id}`,
      requirementIds: b.requirementId ? [b.requirementId] : [],
      suggestedAction: kind === 'coverage' ? 'plan-and-run-check' : kind === 'stale' ? 'recheck-current-revision' : kind === 'check' ? 'fix-and-recheck' : 'obtain-data',
      question: kind === 'coverage' ? `Чем проверяется требование «${b.requirementId ?? b.id}»?` : kind === 'unknown' ? `Какие данные нужны для проверки «${b.id}»?` : null,
    });
  }
  return out;
}

/** Отпечаток замечания — дедупликация при повторных наблюдениях. */
export function findingFingerprint(f) {
  return [f.kind, f.targetRef?.entityId, f.targetRef?.revision, f.targetRef?.variantId, (f.requirementIds ?? []).join(','), f.claim].join('|');
}

/** Добавляет новые замечания в ревью (дедуп по отпечатку), возвращает добавленные и курсор журнала. */
export function observeFindings(intent, review, { variantId = null, journal = null } = {}) {
  const before = review.findings.length;
  for (const f of deterministicFindings(intent, { variantId })) {
    const fingerprint = findingFingerprint(f);
    if (review.findings.some((x) => x.fingerprint === fingerprint)) continue;
    const entry = addFinding(review, { ...f, targetRef: f.targetRef });
    entry.fingerprint = fingerprint;
    if (f.question) entry.question = f.question;
  }
  return { added: review.findings.slice(before), cursor: journal ? journal.events.length : null, snapshot: snapshotForRevision(intent, { variantId }) };
}

/** Задание на проверку спора: координатор ставит его через compute; проверяющий сцену не меняет. */
export function testRequestFor(finding) {
  return {
    findingId: finding.id, requirementId: finding.requirementIds?.[0] ?? null,
    tool: { id: 'recheck', version: '1' },
    input: { obligationId: finding.targetRef?.entityId ?? null, variantId: finding.targetRef?.variantId ?? null, requirementId: finding.requirementIds?.[0] ?? null },
    question: finding.question ?? finding.claim,
  };
}

/** Позднее замечание к старой ревизии → stale (не откатывает новую); актуальное — как есть. */
export function reconcileFinding(review, findingId, currentRevision) {
  const f = review.findings.find((x) => x.id === findingId);
  if (!f) return null;
  const rev = f.targetRef?.revision;
  if (rev != null && currentRevision != null && rev !== currentRevision) { f.status = 'stale'; f.staleReason = `ревизия ${rev} ≠ текущая ${currentRevision}`; return f; }
  return f;
}
