/**
 * Рита — сессия «Свободы»: автомат состояний инициативной работы (F1, док 21 §3.2).
 *
 * Состояния: off → orienting → observing → selecting → working → verifying, с ответвлениями exploring,
 * diversifying, waiting, paused, stopping, finished. Человек запускает один процесс; пауза/стоп и
 * дедлайн/бюджет — основания остановки. Автомат детерминирован, решения (какую работу взять) —
 * в rita-freedom / rita-review / rita-coordinator; здесь только смена состояний и сигналы.
 *
 *   createSession({ goal, context, budget, deadlineMs })
 *   startSession / pauseSession / resumeSession / finishSession
 *   advanceSession(session, signals)   — один шаг по сигналам среды.
 */
export const SESSION_STATE = Object.freeze(['off', 'orienting', 'observing', 'selecting', 'working', 'verifying', 'exploring', 'diversifying', 'waiting', 'paused', 'stopping', 'finished']);

export function createSession({ goal = null, context = null, budget = null, deadlineMs = null, now = () => Date.now() } = {}) {
  return { state: 'off', goal, context, budget, deadlineMs, now, startedAt: null, finishedAt: null, pausedFrom: null, reason: null, log: [] };
}

function go(session, to, note = null) {
  if (session.state === to) return session;
  session.state = to;
  if (note) session.log.push({ to, note, at: session.now() });
  return session;
}

/** Запуск: off/finished → orienting; повторный запуск не перезаписывает активную сессию. */
export function startSession(session) {
  if (session.state !== 'off' && session.state !== 'finished') return session;
  session.startedAt = session.now();
  session.finishedAt = null;
  session.reason = null;
  return go(session, 'orienting', 'запуск');
}

/** Пауза человека или политики: запоминает, откуда пришли, и останавливает выдачу работ. */
export function pauseSession(session) {
  if (['off', 'finished', 'paused', 'stopping'].includes(session.state)) return session;
  session.pausedFrom = session.state;
  return go(session, 'paused', 'пауза');
}

/** Продолжение: с прежнего состояния. */
export function resumeSession(session) {
  if (session.state !== 'paused') return session;
  const to = session.pausedFrom ?? 'observing';
  session.pausedFrom = null;
  return go(session, to, 'продолжение');
}

/** Команда человека, дедлайн или бюджет: переход в stopping, а после слива работ — finished. */
export function finishSession(session, reason) {
  session.reason = reason;
  session.finishedAt = session.now();
  return go(session, 'finished', `остановка: ${reason}`);
}

/**
 * Один шаг по сигналам. signals:
 *   goal, answer, opportunities, blockingFindings, selected, noEligible, workingDone, verified, retriesLeft,
 *   hypothesis, resume, deadlineReached, budgetExhausted, drained.
 */
export function advanceSession(session, signals = {}) {
  const s = signals;
  switch (session.state) {
    case 'off': break;
    case 'orienting': go(session, (s.goal != null || session.goal != null) ? 'observing' : 'waiting', 'ориентация'); break;
    case 'waiting': if (s.goal != null || s.answer != null || session.goal != null) go(session, 'observing', 'данные получены'); break;
    case 'observing':
      if (s.blockingFindings?.length || s.opportunities?.length) go(session, 'selecting', 'найдена работа');
      else go(session, 'exploring', 'локальные задачи исчерпаны');
      break;
    case 'selecting': go(session, s.selected != null ? 'working' : s.noEligible ? 'exploring' : 'waiting', 'выбор'); break;
    case 'working': if (s.workingDone) go(session, 'verifying', 'шаг выполнен'); break;
    case 'verifying':
      if (s.verified === true) go(session, 'observing', 'улучшение подтверждено');
      else if (s.verified === false) go(session, s.retriesLeft ? 'selecting' : 'exploring', 'неудачный ход');
      break;
    case 'exploring': if (s.opportunities?.length) go(session, 'selecting', 'новая стратегия'); else if (s.hypothesis != null) go(session, 'working', 'новая гипотеза'); break;
    case 'diversifying': go(session, 'working', 'строю альтернативу'); break;
    case 'paused': if (s.resume) resumeSession(session); break;
    case 'stopping': if (s.drained) finishSession(session, session.reason ?? 'выдача работ прекращена'); break;
    case 'finished': break;
  }
  // Глобальные основания остановки (док 21 §9): не обнуляют бюджет, а завершают сессию.
  if (session.state !== 'finished' && (s.deadlineReached || s.budgetExhausted)) go(session, 'stopping', 'дедлайн или бюджет исчерпан');
  return session;
}
