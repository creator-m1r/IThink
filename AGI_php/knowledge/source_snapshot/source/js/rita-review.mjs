/**
 * Рита — внутренний проверяющий: взгляд со стороны (док 22).
 *
 * Отдельная роль наблюдает за исполнением, читает исходные требования и снимки, создаёт замечания
 * и советы. Замечание ссылается на ревизию и доказательства; закрыть его можно только повторной
 * проверкой новой ревизии, а не фразой «учёл» или согласием исполнителя. Барьер ревью не даёт
 * принять вариант, пока есть блокирующее незакрытое замечание и проверяющий не обработал последние события.
 *
 *   createReview() / addFinding / addMessage
 *   resolveFinding(review, id, { verdict, verificationRefs, evidenceResolver }) — resolved/dismissed требуют проверки.
 *   markStale / markDuplicate
 *   blockingFindings / createBarrier / barrierPassed
 */
import { isEvidenceResolver } from './rita-project.mjs';

export const SEVERITY = Object.freeze(['blocking', 'major', 'minor', 'question', 'suggestion']);
export const FINDING_STATUS = Object.freeze(['open', 'acknowledged', 'testing', 'resolved', 'dismissed', 'inconclusive', 'stale', 'duplicate']);
export const MESSAGE_TYPES = Object.freeze(['finding', 'question', 'advice', 'response', 'test_request', 'evidence', 'resolution', 'review_summary']);

const copy = (x) => (x == null ? null : JSON.parse(JSON.stringify(x)));
const nowIso = () => new Date().toISOString();
let seq = 0;
const id = (prefix) => `${prefix}-${(seq++).toString(36)}-${Math.random().toString(36).slice(2, 7)}`;

export function createReview() {
  return { findings: [], messages: [], barriers: [] };
}

/** Замечание: тип, серьёзность, привязка к ревизии и требованиям, предлагаемое действие. */
export function addFinding(review, finding) {
  const entry = {
    id: finding.id ?? id('finding'),
    reviewer: finding.reviewer ?? 'review-role',
    type: finding.type ?? 'finding',
    kind: finding.kind ?? null,
    question: finding.question ?? null,
    severity: SEVERITY.includes(finding.severity) ? finding.severity : 'major',
    targetRef: copy(finding.targetRef ?? null),
    requirementsRevision: finding.requirementsRevision ?? null,
    claim: finding.claim ?? '',
    requirementIds: [...(finding.requirementIds ?? [])],
    evidenceRefs: [...(finding.evidenceRefs ?? [])],
    suggestedAction: finding.suggestedAction ?? null,
    status: 'open',
    at: nowIso(),
  };
  review.findings.push(entry);
  return entry;
}

/** Сообщение внутреннего диалога, привязанное к замечанию. */
export function addMessage(review, { findingId = null, type = 'evidence', author = null, text = '', evidenceRefs = [] }) {
  if (!MESSAGE_TYPES.includes(type)) throw new Error(`Неизвестный тип сообщения «${type}».`);
  const message = { id: id('msg'), findingId, type, author, text, evidenceRefs: [...evidenceRefs], at: nowIso() };
  review.messages.push(message);
  return message;
}

/** Отметить замечание устаревшим (объект изменился) или дубликатом. */
export function markFinding(review, findingId, status, reference = null) {
  const f = review.findings.find((x) => x.id === findingId);
  if (!f) throw new Error(`Замечание «${findingId}» не найдено.`);
  if (status !== 'stale' && status !== 'duplicate') throw new Error(`markFinding поддерживает только stale/duplicate, не «${status}».`);
  if (reference == null || reference === '') throw new Error(`Для статуса «${status}» нужно проверяемое основание.`);
  f.status = status;
  if (status === 'duplicate') f.duplicateOf = reference;
  else f.staleReason = typeof reference === 'string' ? reference : reference.reason ?? 'ревизия изменилась';
  return f;
}

/**
 * Закрытие замечания. resolved и dismissed требуют РАЗРЕШЁННЫХ доказательств: resolver(ref) → 'pass' | {status:'pass'}
 * для каждой ссылки. Без resolver/подтверждения замечание остаётся testing — согласие ролей не заменяет проверку.
 * inconclusive — данных не хватает, остаётся.
 */
export function resolveFinding(review, findingId, { verdict = 'resolved', verificationRefs = null, evidenceResolver = null, resolve = null, note = null } = {}) {
  const f = review.findings.find((x) => x.id === findingId);
  if (!f) throw new Error(`Замечание «${findingId}» не найдено.`);
  if (f.status === 'stale' || f.status === 'duplicate') return f;
  if (verdict === 'resolved' || verdict === 'dismissed') {
    const refs = verificationRefs ?? [];
    if (!refs.length) { f.status = 'testing'; f.resolutionNote = 'нужно доказательство проверки'; return f; }
    const resolver = evidenceResolver ?? resolve;
    if (!isEvidenceResolver(resolver)) { f.status = 'testing'; f.verificationRefs = [...refs]; f.resolutionNote = 'доказательство не разрешено: нужен resolver реестра проекта'; return f; }
    const expected = { targetRef: f.targetRef, requirementIds: f.requirementIds, requirementsRevision: f.requirementsRevision };
    const resolved = refs.map((r) => resolver(r, expected));
    const requiredRequirements = new Set(f.requirementIds ?? []);
    const coveredRequirements = new Set(resolved.map((result) => result?.attempt?.requirementId).filter(Boolean));
    const ok = refs.length > 0 && resolved.every((result) => result && result.status === 'pass' && result.attempt)
      && [...requiredRequirements].every((requirementId) => coveredRequirements.has(requirementId));
    if (!ok) { f.status = 'testing'; f.verificationRefs = [...refs]; f.resolutionNote = 'доказательство не подтверждено'; return f; }
  }
  if (verdict !== 'resolved' && verdict !== 'dismissed' && verdict !== 'inconclusive') throw new Error(`Неизвестный вердикт «${verdict}».`);
  f.status = verdict;
  f.verificationRefs = [...(verificationRefs ?? [])];
  f.resolutionNote = note ?? null;
  return f;
}

/** Незакрытые блокирующие замечания: замораживают приёмку затронутого результата. */
export function blockingFindings(review) {
  return review.findings.filter((f) => f.severity === 'blocking' && ['open', 'acknowledged', 'testing', 'inconclusive'].includes(f.status));
}

/** Барьер ревью: проверяющий обработал события до eventSeq, обязательные проверки и блокирующие замечания. */
export function createBarrier(review, { targetRef = null, eventSeq = 0, requiredChecks = [] } = {}) {
  const barrier = { id: id('barrier'), targetRef: copy(targetRef), eventSeq, requiredChecks: [...requiredChecks], at: nowIso() };
  review.barriers.push(barrier);
  return barrier;
}

/**
 * Барьер пройден, если проверяющий обработал события, нет незакрытых блокирующих замечаний и ВСЕ requiredChecks
 * разрешены (resolve(id) → pass). Отсутствие подтверждения (нет resolver / не pass) не означает «пройден».
 */
export function barrierPassed(review, barrier, { eventSeq = 0, checksPassed, evidenceResolver = null, resolve = null } = {}) {
  if (eventSeq < barrier.eventSeq) return false;
  if (checksPassed === false) return false;
  const required = barrier.requiredChecks ?? [];
  if (required.length) {
    const resolver = evidenceResolver ?? resolve;
    if (!isEvidenceResolver(resolver)) return false;
    if (!required.every((checkId) => {
      const result = resolver(checkId, { targetRef: barrier.targetRef });
      return result && result.status === 'pass' && result.attempt;
    })) return false;
  }
  return !blockingFindings(review).some((f) => barrier.targetRef == null || f.targetRef?.entityId === barrier.targetRef.entityId);
}
