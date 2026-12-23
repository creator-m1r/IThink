/**
 * Панель разговора и рассуждения Риты: многоходовой диалог поверх символического ядра (rita-mind-core).
 *
 * Панель показывает ответ, тему, уточняющий вопрос с кнопками смыслов, источник ответа (факты/внешняя модель/
 * «не знаю») и объяснение «как думала» — прямой вывод по правилам снимка и основания. Она не выдумывает ответ:
 * при нехватке знаний честно пишет «Не знаю» и просит уточнить, а ответ внешней модели помечает непроверенным.
 * Разметка и доступность: форма с подписанным полем, область ответа role=status, вопрос role=group, ошибка
 * role=alert. Модуль не создаёт сетевых путей: ядро передаётся снаружи (getMind), поэтому его же используют
 * настоящая панель редактора и тест реального ввода.
 */

const SOURCE_LABELS = {
  symbolic: 'Ответ по фактам и связям базы.',
  model: 'Ответ внешней модели — не проверен и не добавлен в факты.',
  unknown: 'Не знаю: символические знания не покрывают вопрос.',
};

const VIA_LABELS = { php: 'сервер', local: 'локальный снимок базы', model: 'внешняя модель' };

export const MAX_TRACE_STEPS = 20;

/** Подготовить данные сознания к отображению, не доверяя форме ответа API. */
export function consciousnessSnapshot(result) {
  const state = result?.conscious2 && typeof result.conscious2 === 'object' ? result.conscious2 : {};
  return {
    decisions: Array.isArray(state.decisions) ? state.decisions : [],
    experiments: Array.isArray(state.experiments) ? state.experiments : [],
    focus: Array.isArray(state.focus) ? state.focus : [],
  };
}

/** Отбор A3, доступных для прозрачного переключения в панели. */
export function switchableDecisions(result) {
  return consciousnessSnapshot(result).decisions.filter((decision) =>
    decision?.level === 'A3' && decision?.superseded_by === 0 && Array.isArray(decision.rejected) && decision.rejected.length > 0,
  );
}

function textOf(value) {
  if (value === null || value === undefined) return '';
  if (typeof value === 'string') return value;
  try { return JSON.stringify(value); } catch { return String(value); }
}

/** Подключить ADR/лабораторный блок к существующему DOM панели. */
export function initConsciousnessPanel(panel, { fetchImpl = globalThis.fetch, session, onRefresh } = {}) {
  if (!panel || typeof panel.querySelector !== 'function' || typeof fetchImpl !== 'function') return null;
  const decisionsBox = panel.querySelector('[data-conscious-decisions]');
  const experimentsBox = panel.querySelector('[data-conscious-experiments]');
  if (!decisionsBox && !experimentsBox) return null;
  let last = null;
  let activeSession = session;
  const api = async (path, body) => {
    const response = await fetchImpl(`/api/v1/rita/consciousness/${path}`, {
      method: 'POST', credentials: 'same-origin', headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
      body: JSON.stringify({ session: activeSession, ...body }),
    });
    const data = await response.json().catch(() => ({}));
    if (!response.ok) throw new Error(data.message || `HTTP ${response.status}`);
    return data;
  };
  const render = (result) => {
    last = result;
    const decisions = switchableDecisions(result);
    if (decisionsBox) {
      decisionsBox.replaceChildren();
      for (const decision of decisions) {
        const item = panel.ownerDocument?.createElement?.('li');
        if (!item) continue;
        item.textContent = `A3 · ${decision.point || ''}: ${textOf(decision.chosen)}`;
        for (const option of decision.rejected) {
          const button = panel.ownerDocument.createElement('button');
          button.type = 'button'; button.textContent = `Выбрать ${textOf(option)}`;
          button.dataset.decisionSeq = String(decision.seq);
          button.addEventListener('click', async () => {
            button.disabled = true;
            try {
              const next = await api('decision', { replace_seq: decision.seq, decision: {
                point: decision.point, project: decision.project, chosen: option, rejected: [decision.chosen],
                grounds: decision.grounds, assumptions: decision.assumptions, invalidation: decision.invalidation,
              } });
              render(next.status || next);
              onRefresh?.(next.status || next);
            } catch (error) { button.title = error.message; button.disabled = false; }
          });
          item.append(' ', button);
        }
        decisionsBox.append(item);
      }
    }
    if (experimentsBox) {
      experimentsBox.replaceChildren();
      for (const experiment of consciousnessSnapshot(result).experiments) {
        const item = panel.ownerDocument?.createElement?.('li');
        if (!item) continue;
        item.textContent = `${experiment.bench || 'lab'} · ${experiment.verdict || 'pending'} · ${experiment.hypothesis || experiment.plan_id}`;
        experimentsBox.append(item);
      }
    }
    return result;
  };
  return {
    render,
    refresh: () => last,
    setSession: (value) => { activeSession = typeof value === 'string' ? value : activeSession; },
    choose: (seq, option) => api('decision', { replace_seq: seq, decision: { chosen: option } }),
  };
}

function clear(node) {
  if (!node) return;
  if (typeof node.replaceChildren === 'function') node.replaceChildren();
  else node.textContent = '';
}

function setAttr(node, name, value) {
  if (node && typeof node.setAttribute === 'function') node.setAttribute(name, value);
}

function fieldValue(form, name) {
  const field = form?.elements?.namedItem?.(name);
  return typeof field?.value === 'string' ? field.value.trim() : '';
}

function openQuestionOf(result) {
  const list = result?.state?.questions ?? result?.questions ?? [];
  return (Array.isArray(list) ? list : []).find((item) => item?.status === 'open') ?? null;
}

function titleOfStep(step) {
  const premises = Array.isArray(step.premises) ? step.premises.join(', ') : '';
  return `${step.rule}: ${premises} → ${step.conclusion} (глубина ${step.depth})`;
}

/** Текст объяснения «как думала» по объяснению ядра и ходу диалога. */
export function traceLines(explained, result) {
  const lines = [];
  const reasoning = explained?.reasoning;
  const steps = Array.isArray(reasoning?.steps) ? reasoning.steps : [];
  if (steps.length) {
    lines.push(`Прямой вывод по правилам базы (шагов ${steps.length}):`);
    for (const step of steps.slice(0, MAX_TRACE_STEPS)) lines.push(titleOfStep(step));
    if (steps.length > MAX_TRACE_STEPS) lines.push(`… ещё ${steps.length - MAX_TRACE_STEPS} шагов`);
    if (reasoning.partial) lines.push(`Вывод неполон: ${reasoning.stop}.`);
  } else if (reasoning) {
    lines.push('Прямых выводов по правилам нет — ответ из фактов и связей.');
  }
  const facts = Array.isArray(explained?.facts) ? explained.facts : [];
  if (facts.length) lines.push(`Факты: ${facts.slice(0, 10).map((fact) => `${fact.predicate} — ${fact.object}`).join('; ')}`);
  const links = Array.isArray(explained?.links) ? explained.links : [];
  if (links.length) lines.push(`Связи: ${links.slice(0, 10).map((link) => `${link.rel} → ${link.to}`).join('; ')}`);
  const evidence = Array.isArray(explained?.evidence) ? explained.evidence : Array.isArray(result?.evidence) ? result.evidence : [];
  if (evidence.length) lines.push(`Основания: ${evidence.slice(0, 20).join(', ')}`);
  return lines;
}

export function sourceText(result) {
  const source = result?.source === 'model' || result?.source === 'unknown' ? result.source : 'symbolic';
  const label = SOURCE_LABELS[source];
  const via = VIA_LABELS[result?.via];
  return via ? `${label} Путь: ${via}.` : label;
}

/**
 * Подключить панель к разметке. `getMind` возвращает ядро (createMindCore) — асинхронно.
 * Возвращает `{ send, reset, state }`; без формы или области ответа возвращает null.
 */
export function initMindPanel(panel, { getMind, documentImpl, useModel = false } = {}) {
  if (!panel || typeof panel.querySelector !== 'function' || typeof getMind !== 'function') return null;
  const form = panel.querySelector('[data-reason-mind]');
  const answer = panel.querySelector('[data-reason-mind-answer]');
  if (!form || !answer) return null;
  const doc = documentImpl ?? panel.ownerDocument ?? globalThis.document ?? null;
  const topicOut = panel.querySelector('[data-mind-topic]');
  const sourceOut = panel.querySelector('[data-mind-source]');
  const errorOut = panel.querySelector('[data-mind-error]');
  const questionBox = panel.querySelector('[data-mind-question]');
  const questionText = panel.querySelector('[data-mind-question-text]');
  const optionsBox = panel.querySelector('[data-mind-options]');
  const traceBox = panel.querySelector('[data-mind-trace]');
  const traceText = panel.querySelector('[data-mind-trace-text]');
  const resetButton = panel.querySelector('[data-mind-reset]');

  let state = {};
  let busy = false;

  const showError = (message) => {
    if (errorOut) {
      errorOut.textContent = message;
      errorOut.hidden = false;
    } else {
      answer.textContent = message;
    }
    if (typeof errorOut?.focus === 'function') errorOut.focus();
  };
  const clearError = () => {
    if (errorOut) {
      errorOut.textContent = '';
      errorOut.hidden = true;
    }
  };
  const showTopic = (title) => {
    if (topicOut) topicOut.textContent = title && title !== '' ? title : 'не выбрана';
  };
  const showQuestion = (question) => {
    if (!questionBox) return false;
    const text = typeof question?.text === 'string' && question.text !== '' ? question.text : '';
    questionBox.hidden = text === '';
    if (questionText) questionText.textContent = text;
    clear(optionsBox);
    const options = Array.isArray(question?.options) ? question.options : [];
    let first = null;
    for (const option of options) {
      if (!doc?.createElement || typeof option?.label !== 'string') continue;
      const button = doc.createElement('button');
      button.type = 'button';
      button.className = 'cad-mind__option';
      button.textContent = option.label;
      setAttr(button, 'aria-label', `Выбрать смысл: ${option.label}`);
      button.addEventListener?.('click', () => send(option.label, option.label));
      optionsBox?.append?.(button);
      first ??= button;
    }
    if (first && typeof first.focus === 'function') first.focus();
    return text !== '';
  };
  const showTrace = async (mind, result) => {
    if (!traceBox || !traceText) return;
    const target = state.focus ?? state.topic ?? null;
    let explained = null;
    if (target !== null) {
      try { explained = await mind.explain({ entity: target }); } catch { explained = null; }
      if (explained?.title) showTopic(explained.title);
    }
    const lines = traceLines(explained, result);
    if (!lines.length) {
      traceBox.hidden = true;
      traceText.textContent = '';
      return;
    }
    traceText.textContent = lines.join('\n');
    traceBox.hidden = false;
  };

  const send = async (text, preset) => {
    const value = typeof text === 'string' ? text.trim() : fieldValue(form, 'text');
    if (busy) return null;
    if (!value) {
      answer.textContent = '';
      if (sourceOut) { sourceOut.textContent = ''; delete sourceOut.dataset.source; }
      showError('Введите вопрос или фразу.');
      return null;
    }
    busy = true;
    clearError();
    setAttr(form, 'aria-busy', 'true');
    answer.textContent = 'Думаю…';
    if (sourceOut) sourceOut.textContent = '';
    try {
      const mind = await getMind();
      const result = await mind.dialogue({ state, text: value, useModel: Boolean(useModel) });
      state = result.state ?? state;
      const question = openQuestionOf(result);
      const rendered = question ? showQuestion(question) : false;
      if (!question && questionBox) { questionBox.hidden = true; clear(optionsBox); }
      const lines = [String(result.reply ?? '')];
      if (question && !rendered && question.text !== result.reply) lines.push(`Уточнение: ${question.text}`);
      answer.textContent = lines.filter(Boolean).join('\n');
      if (sourceOut) {
        sourceOut.textContent = sourceText(result);
        sourceOut.dataset.source = result.source === 'model' || result.source === 'unknown' ? result.source : 'symbolic';
      }
      showTopic(state.focus ?? state.topic ?? null);
      await showTrace(mind, result);
      const input = form.elements?.namedItem?.('text');
      if (preset === undefined && input) input.value = '';
      return result;
    } catch (error) {
      const message = error?.message ? String(error.message) : 'ошибка без описания';
      answer.textContent = '';
      showError(`Не удалось получить ответ: ${message}`);
      if (sourceOut) sourceOut.textContent = '';
      return null;
    } finally {
      busy = false;
      setAttr(form, 'aria-busy', 'false');
    }
  };

  const reset = () => {
    state = {};
    clearError();
    answer.textContent = '';
    if (sourceOut) { sourceOut.textContent = ''; delete sourceOut.dataset.source; }
    if (questionBox) { questionBox.hidden = true; clear(optionsBox); }
    if (traceBox) { traceBox.hidden = true; }
    if (traceText) traceText.textContent = '';
    showTopic(null);
  };

  form.addEventListener('submit', (event) => {
    event?.preventDefault?.();
    return send();
  });
  resetButton?.addEventListener?.('click', (event) => { event?.preventDefault?.(); reset(); });

  return { send, reset, state: () => state };
}
