/**
 * Рита — контроллер сессии и общий маршрут входа (док 21 §3; аудит 26/27, N7 §10).
 *
 * Один владелец исполнения владеет документом: старый «Авто», новая «Свобода» и worker не применяют
 * изменения к одной ревизии одновременно. Перед применением проверяется ожидаемая ревизия документа;
 * если человек успел изменить проект, вариант сохраняется рядом и пересчитывается, а не затирает правку.
 * Вход (чат/MCP/task) идёт общим маршрутом: намерение → вопрос без изменения сцены ИЛИ построение с
 * проверкой владения и ревизии.
 *
 *   createController({ now }) / acquire / release / switchMode / setRevision
 *   canApply(ctrl, { owner, expectedDocumentRevision }) / apply(ctrl, { owner, expectedDocumentRevision, applyFn })
 *   routeInput(ctrl, input, { classify, build, answer, owner, expectedDocumentRevision })
 */
import { classifyIntent } from './rita-understand.mjs';

export function createController({ now = () => Date.now() } = {}) {
  return { owner: null, mode: null, documentRevision: 0, checkpoint: null, at: now() };
}

/** Захват владения: только один исполнитель; чужой активный владелец — отказ (нужна передача). */
export function acquire(ctrl, { owner, mode = null } = {}) {
  if (!owner) return { ok: false, reason: 'нужен owner' };
  if (ctrl.owner && ctrl.owner !== owner) return { ok: false, reason: `документ занят исполнителем «${ctrl.owner}»` };
  ctrl.owner = owner;
  if (mode) ctrl.mode = mode;
  return { ok: true, owner: ctrl.owner, mode: ctrl.mode };
}

/** Освобождение: checkpoint фиксирует владельца и ревизию; выдачу работ прекращают. */
export function release(ctrl, { owner } = {}) {
  if (ctrl.owner && owner && ctrl.owner !== owner) return { ok: false, reason: 'не владелец' };
  ctrl.checkpoint = { owner: ctrl.owner, mode: ctrl.mode, documentRevision: ctrl.documentRevision, at: ctrl.at };
  ctrl.owner = null; ctrl.mode = null;
  return { ok: true, checkpoint: ctrl.checkpoint };
}

/** Передача режима: checkpoint → прекращение выдачи → передача → продолжение. */
export function switchMode(ctrl, { from = ctrl.mode, to } = {}) {
  const checkpoint = { owner: ctrl.owner, mode: ctrl.mode, documentRevision: ctrl.documentRevision, from, at: ctrl.at };
  ctrl.checkpoint = checkpoint; ctrl.owner = null; ctrl.mode = to ?? null;
  return { ok: true, checkpoint, from, to: ctrl.mode };
}

export function setRevision(ctrl, revision) { ctrl.documentRevision = Number(revision) || 0; return ctrl.documentRevision; }

/** Можно ли применять: владелец совпадает и ревизия документа — ожидаемая. */
export function canApply(ctrl, { owner = null, expectedDocumentRevision = null } = {}) {
  if (ctrl.owner && owner && ctrl.owner !== owner) return { ok: false, reason: `документ занят исполнителем «${ctrl.owner}»` };
  if (expectedDocumentRevision != null && Number(expectedDocumentRevision) !== ctrl.documentRevision) return { ok: false, reason: `ревизия документа ${ctrl.documentRevision} ≠ ожидаемой ${expectedDocumentRevision}` };
  return { ok: true };
}

/** Применение под охраной: чужая ревизия/владелец — отказ; успех повышает ревизию документа. */
export function apply(ctrl, { owner = null, expectedDocumentRevision = null, applyFn = null } = {}) {
  const guard = canApply(ctrl, { owner, expectedDocumentRevision });
  if (!guard.ok) return { ok: false, reason: guard.reason, applied: false };
  let result = null;
  if (typeof applyFn === 'function') { result = applyFn(); if (result && result.ok === false) return { ok: false, error: result.error ?? 'применение отклонено', applied: false }; }
  ctrl.documentRevision += 1;
  return { ok: true, applied: true, result, documentRevision: ctrl.documentRevision };
}

/**
 * Общий вход: текст/MCP/task. Вопрос, объяснение, сравнение и обсуждение НЕ меняют сцену; построение/правка —
 * через владение и ожидаемую ревизию. classify(text) → { intent, isQuestion } (по умолчанию rita-understand).
 */
export function routeInput(ctrl, input, { classify = classifyIntent, build = null, answer = null, owner = null, expectedDocumentRevision = null } = {}) {
  const text = typeof input === 'string' ? input : String(input?.text ?? '');
  const expected = input?.expectedDocumentRevision ?? expectedDocumentRevision;
  const o = owner ?? ctrl.owner ?? 'chat';
  const c = classify(text) ?? {};
  const intent = c.intent ?? 'build';
  const sceneIntents = new Set(['build', 'edit']);
  if (!sceneIntents.has(intent) || c.isQuestion) {
    const a = typeof answer === 'function' ? answer(text, { intent, isQuestion: !!c.isQuestion }) : null;
    return { kind: 'answer', intent, isQuestion: !!c.isQuestion, changesScene: false, answer: a };
  }
  const guard = canApply(ctrl, { owner: o, expectedDocumentRevision: expected });
  if (!guard.ok) return { kind: 'rejected', intent, changesScene: false, reason: guard.reason };
  const built = typeof build === 'function' ? build(text, { intent, expectedDocumentRevision: ctrl.documentRevision }) : null;
  if (built && built.ok === false) return { kind: 'failed', intent, changesScene: false, error: built.error ?? 'построение отклонено' };
  ctrl.documentRevision += 1;
  return { kind: 'built', intent, changesScene: true, built, documentRevision: ctrl.documentRevision };
}
