/** Переключатель двух режимов: Рассуждение заканчивается передачей команды в Поток. */
import { funnelPlan } from './rita-funnel.mjs';
import { parseRequirements, missingRequirements } from './rita-requirements.mjs';
import { createDialogState, answerQuestion } from './rita-dialog.mjs';
import { createCodesign, addCodesignMessage, commandFromDecision } from './rita-codesign.mjs';
import { understand } from './rita-understand.mjs';

const MODES = new Set(['flow', 'reasoning']);
const valid = (mode) => MODES.has(mode) ? mode : 'flow';
const textOf = (value) => typeof value === 'string' ? value : String(value?.text ?? value?.content ?? '');
const event = (mode, type, payload = {}, status = 'done') => ({ type, mode, id: `rita-${Date.now().toString(36)}`, status, payload });

/** @returns {'flow'|'reasoning'} */
export function getMode(state = {}) {
  return valid(state?.ritaMode ?? state?.mode ?? state?.rita?.ritaMode ?? state?.settings?.ritaMode ?? state?.settings?.rita?.ritaMode);
}

/** Неизвестное значение не должно ломать сохранённые настройки. */
export function setMode(state = {}, mode) {
  const value = valid(mode);
  return { ...state, mode: value, ritaMode: value };
}

function emit(ctx, item) { (ctx.onEvent ?? (() => {}))(item); return item; }

function commandInput(value) {
  if (value?.commands || value?.plan || value?.rcl) return value.commands ?? value.plan ?? value.rcl;
  return value?.command ?? value;
}

async function reasoning(input, ctx, owner) {
  let state = input?.state ?? owner.reasoningState ?? null;
  const source = textOf(input?.text ?? input);
  if (!state) {
    const requirements = input?.requirements ?? parseRequirements(source, ctx);
    emit(ctx, event('reasoning', 'intake', { text: source }, 'received'));
    emit(ctx, event('reasoning', 'requirements', requirements));
    state = createDialogState({ text: source, requirements, ctx });
    state.understanding = understand(source, ctx);
    emit(ctx, event('reasoning', 'brief', { text: state.understanding.brief }, 'received'));
    owner.reasoningState = state;
  }
  const brief = state?.understanding?.brief ?? null;
  const clarify = [
    ...(state?.understanding?.references ?? []).filter((r) => r.ambiguous).map((r) => `Что именно названо как «${r.term}»? Вариантов несколько.`),
    ...(state?.understanding?.contradictions?.conflicts ?? []).map((c) => `Противоречие: ${c.a} ${c.from} и ${c.to}. Какое значение принять?`),
  ];

  if (input?.answer !== undefined) {
    const answered = answerQuestion(state, input.answer, ctx);
    state = answered.state;
    owner.reasoningState = state;
    emit(ctx, event('reasoning', 'dialog', answered));
  }
  if (state.pending?.length && input?.proposal === undefined && input?.decision === undefined) {
    const questions = state.pending.map((q) => ({ id: q.id, name: q.requirement, question: q.text, options: q.options, defaultValue: q.defaultValue }));
    questions.forEach((q) => emit(ctx, event('reasoning', 'question', q, 'waiting')));
    return { mode: 'reasoning', state, requirements: state.requirements, brief, clarify, questions, result: null };
  }

  if (!owner.codesign) {
    owner.codesign = createCodesign({ requirements: state.requirements }, { ...ctx, ask: undefined });
    // createCodesign starts with a generic question; known requirements already answer it.
    owner.codesign.messages = owner.codesign.messages.filter((m) => m.type !== 'question');
  }
  const session = owner.codesign;
  if (input?.proposal === undefined && input?.decision === undefined && typeof ctx.ask === 'function' && !session.messages.some((m) => m.type === 'proposal')) {
    const proposal = await ctx.ask({ requirements: state.requirements, session }, { mode: 'reasoning', session });
    if (proposal) return reasoning({ ...input, proposal }, ctx, owner);
  }
  if (input?.proposal !== undefined) {
    const checked = addCodesignMessage(session, { type: 'proposal', text: textOf(input.proposal), payload: input.proposal?.payload }, ctx);
    const last = session.messages.at(-1);
    emit(ctx, event('reasoning', last?.type === 'critique' ? 'critique' : 'proposal', last ?? checked));
    if (session.state !== 'proposed') return { mode: 'reasoning', state, session, result: null };
  }
  if (input?.decision !== undefined) {
    addCodesignMessage(session, { type: 'decision', text: textOf(input.decision), payload: input.decision?.payload ?? input.decision }, ctx);
  }
  if (session.decision || input?.command !== undefined) {
    const command = input?.command !== undefined ? input.command : commandFromDecision({ type: 'decision', payload: session.decision }, ctx).payload.command;
    if (!command) return { mode: 'reasoning', state, session, result: null, missing: [{ what: 'команда', how: 'укажи команды выбранного варианта' }] };
    emit(ctx, event('reasoning', 'decision', { decision: session.decision, command }));
    const result = await (ctx.flow ?? owner.flow)(command, { ...ctx, mode: 'flow', onEvent: (e) => emit(ctx, { ...e, mode: 'flow' }) });
    emit(ctx, event('reasoning', 'command', { command }));
    return { mode: 'reasoning', state, session, brief, clarify, result, events: result?.events ?? [] };
  }
  return { mode: 'reasoning', state, session, brief, clarify, result: null };
}

/** @returns {{mode: string, flow: Function, reasoning: Function, events: Function, route: Function}} */
export function createRitaModes(options = {}) {
  const owner = { reasoningState: null, codesign: null };
  const flow = options.flow ?? ((input, ctx = {}) => funnelPlan(input, ctx));
  const modes = {
    mode: valid(options.mode ?? options.ritaMode),
    flow,
    reasoning: (input, ctx = {}) => reasoning(input, { ...options, ...ctx }, owner),
    events: options.onEvent ?? (() => {}),
    getMode: () => modes.mode,
    setMode: (mode) => { modes.mode = valid(mode); return modes.mode; },
  };
  modes.route = (input, ctx = {}) => route(input, { ...ctx, modes, owner });
  return modes;
}

/** Маршрутизация с явной точкой ask для сильной модели (живой вызов выполняет оболочка). */
export function route(input, ctx = {}) {
  const modes = ctx.modes ?? ctx;
  const mode = getMode({ ...ctx, ...(input?.settings ?? {}), mode: input?.mode ?? ctx.mode ?? modes.mode });
  const flow = modes.flow ?? ctx.flow ?? ((value, next) => funnelPlan(value, next));
  if (mode === 'flow') {
    const result = flow(commandInput(input), { ...ctx, mode, onEvent: (e) => emit(ctx, { ...e, mode: 'flow' }) });
    return Promise.resolve(result).then((result) => ({ mode, result, events: result?.events ?? [] }));
  }
  const owner = ctx.owner ?? { reasoningState: null, codesign: null };
  return modes.reasoning ? modes.reasoning(input, { ...ctx, owner, flow }) : reasoning(input, { ...ctx, owner, flow }, owner);
}
