/** Диалог Риты: вопросы, ответы, объяснения и подтверждаемое обучение. */
import { parseRequirements, missingRequirements } from './rita-requirements.mjs';

const now = (ctx) => ctx.now ?? new Date().toISOString();
const id = (ctx) => ctx.id ?? `dialog-${Date.now().toString(36)}`;
const textOf = (x) => typeof x === 'string' ? x : String(x?.text ?? x?.content ?? '');
const clean = (x) => textOf(x).trim().replace(/ё/g, 'е');
const numberValues = (text) => [...clean(text).matchAll(/(?:м\s*)?(\d+(?:[.,]\d+)?)\s*(мм|см|м|кг|н|мпа|°|град)?/gi)]
  .map((m) => ({ value: Number(m[1].replace(',', '.')) * (/^см$/i.test(m[2] ?? '') ? 10 : /^м$/i.test(m[2] ?? '') ? 1000 : 1), unit: m[2] ?? null }));
const dimensions = (text) => { const m = clean(text).match(/(\d+(?:[.,]\d+)?\s*(?:мм|см|м)?(?:\s*[xх×]\s*\d+(?:[.,]\d+)?\s*(?:мм|см|м)?){1,2})/i); return m?.[1] ?? null; };

function classify(text, pending = []) {
  const s = clean(text).toLowerCase();
  let kind = 'clarification';
  if (/^\s*(почему|зачем|как так|объясни|объясните|откуда)/.test(s)) kind = 'explain';
  else if (/(не так|ошиб|вместо|не\s+\d|а не)/.test(s) && /\d/.test(s)) kind = 'correction';
  else if (/(^|\s)(да|верно|подтверждаю|согласен|согласна|запомни|запис|принимаю)(?=\s|$|[,!.])/i.test(s)) kind = 'agreement';
  else if (/^\s*(нет|не надо|отказ|не соглас)/.test(s)) kind = 'refusal';
  else if (/(^|\s)(спроектируй|сделай|построй|создай|проектиров)/.test(s)) kind = 'command';
  else if (/(^|\s)(предлагаю|вариант|можно сделать|лучше)(?=\s|$)/.test(s)) kind = 'proposal';
  else if (/\?|не знаю|незнаком|что такое|(^|\s)(какой|какие|что|можно ли|нужно ли)(?=\s|$)/.test(s)) kind = 'question';
  else if (pending.length) kind = 'answer';
  return kind;
}

function values(text) {
  return { numbers: numberValues(text), dimensions: dimensions(text), text: clean(text) };
}

function relation(text) {
  const s = clean(text).toLowerCase();
  if (/вариант|предлагаю|лучше/.test(s)) return 'variant';
  if (/детал|брус|плита|отверст|креп|материал/.test(s)) return 'detail';
  return 'requirement';
}

function rules(ctx) {
  return ctx.kb?.tables?.dialog_rule ?? ctx.dialogRules ?? [];
}

function makeQuestion(requirement, ctx) {
  const missing = typeof requirement === 'object' ? requirement : { name: requirement };
  const name = missing.name;
  const rule = rules(ctx).find((x) => x.kind === 'question' && new RegExp(x.pattern, 'i').test(name));
  return { id: `q-${name}`, kind: 'requirement', requirement: name, text: rule?.response ?? missing.question ?? `Уточните ${name}.`, options: missing.options ?? [], defaultValue: missing.defaultValue ?? null };
}

function requiredMissing(requirements, ctx) {
  return (ctx.missingRequirements ?? missingRequirements)(requirements, ctx) ?? [];
}

function envelope(state, extra = {}) {
  return { state, messages: state.messages, pending: state.pending, learned: state.learned, ...extra };
}

function summary(state) {
  return {
    answers: [...new Map([...(state.historySummary?.answers ?? []), ...(state.acceptedAnswers ?? []).map((x) => ({ question: x.question, value: x.value }))].map((x) => [`${x.question}:${x.value}`, x])).values()].slice(-100),
    decisions: [...new Map([...(state.historySummary?.decisions ?? []), ...(state.decisions ?? [])].map((x, i) => [x.id ?? `${x.kind}:${x.question ?? x.selected ?? i}`, x])).values()].slice(-100),
    openQuestions: (state.pending ?? []).map((x) => ({ id: x.id, requirement: x.requirement, text: x.text }))
  };
}

function compact(next, ctx) {
  const limit = Number(ctx.historyLimit ?? 12);
  if (next.messages.length <= limit) return next;
  const removed = next.messages.slice(0, -limit);
  next.messages = next.messages.slice(-limit);
  const previousCount = Number(next.historySummary?.messageCount ?? 0);
  next.historySummary = summary(next);
  next.historySummary.messageCount = previousCount + removed.length;
  return next;
}

function requirementList(state, name) {
  const groups = { product: 'goal', load: 'loads', mass: 'loads', force: 'loads', moment: 'loads', pressure: 'loads', speed: 'loads', power: 'loads', dimension: 'geometry', span: 'geometry', material: 'materials', environment: 'environment', attachment: 'constraints', technology: 'constraints', standard: 'constraints', criterion: 'criteria' };
  return { key: groups[name] ?? name, list: state.requirements?.[groups[name] ?? name] };
}

function replaceRequirement(state, text) {
  const nums = numberValues(text);
  if (nums.length < 2) return null;
  const oldValue = nums[0].value; const newValue = nums[1].value;
  for (const key of ['loads', 'geometry', 'constraints']) {
    const list = state.requirements?.[key] ?? [];
    const i = list.findIndex((x) => Number(x.value) === oldValue);
    if (i < 0) continue;
    const before = list[i]; const after = { ...before, value: newValue, source: { kind: 'dialog-correction', text }, confidence: 1 };
    const requirements = { ...state.requirements, [key]: list.map((x, j) => j === i ? after : x), unknowns: [] };
    const label = before.name === 'mass' || before.unit === 'kg' ? 'нагрузку' : before.name ?? 'требование';
    const unit = { kg: 'кг', mm: 'мм', N: 'Н', Pa: 'Па', W: 'Вт' }[after.unit] ?? after.unit ?? '';
    return { requirements, before, after, label, response: `Исправила ${label}: ${newValue} ${unit} вместо ${oldValue} ${unit}.`.replace(/\s+/g, ' ').trim() };
  }
  return null;
}

/** @returns {{id: string, mode: string, messages: object[], requirements: object|null, pending: object[], decisions: object[], learned: object[]}} */
export function createDialogState(input = {}) {
  const ctx = input.ctx ?? input;
  const requirements = input.requirements ?? (ctx.parseRequirements ?? parseRequirements)(input.text ?? '', ctx);
  const state = {
    id: input.id ?? id(ctx), mode: input.mode === 'flow' ? 'flow' : 'reasoning', messages: [],
    requirements: requirements ?? { goal: null, unknowns: [] }, pending: [], decisions: [], learned: [],
    topic: input.topic ?? input.text ?? '', task: input.task ?? input.text ?? '', acceptedAnswers: [], proposals: [], history: [], historySummary: { answers: [], decisions: [], openQuestions: [] }
  };
  const missing = requiredMissing(state.requirements, ctx);
  state.pending = missing.slice(0, 2).map((item) => makeQuestion(item, ctx));
  if (input.text) state.messages.push({ type: 'user', text: clean(input.text), at: now(ctx), kind: 'command', relation: 'requirement', values: values(input.text) });
  return state;
}

/** Добавляет короткое сообщение и классификацию, не меняя исходное состояние. */
export function appendMessage(state, message, ctx = {}) {
  const text = clean(message);
  const item = { type: message?.type ?? message?.role ?? 'user', text, at: message?.at ?? now(ctx), kind: classify(text, state.pending), relation: relation(text), values: values(text), ...(message?.step ? { step: message.step } : {}) };
  const next = { ...state, messages: [...(state.messages ?? []), item], history: [...(state.history ?? []), item].slice(-Number(ctx.historyLimit ?? 12)) };
  if (item.kind === 'answer' && next.pending.length) return { ...answerQuestion(next, { text, message: item }, ctx), message: item };
  if (item.kind === 'correction') {
    const correction = replaceRequirement(next, text);
    if (correction) {
      next.requirements = correction.requirements;
      next.decisions = [...next.decisions, { kind: 'correction', label: 'исправлено человеком', rationale: 'исправлено человеком', before: correction.before, after: correction.after }];
      return envelope(compact(next, ctx), { message: item, response: correction.response, corrected: correction });
    }
    next.learned = [...next.learned, { kind: 'correction', text, status: 'pending', proposal: text }];
  }
  if (item.kind === 'explain') {
    const decision = next.decisions.at(-1);
    const response = decision ? (decision.rationale ?? `Принято решение: ${decision.label ?? 'вариант'}. Допущения: ${(decision.assumptions ?? []).join(', ') || 'нет.'}`) : `Пока ничего не решала. Известно о задаче: ${next.requirements?.source ?? next.task ?? 'данных недостаточно'}.`;
    // Ответ — в конверте, как у исправления; в состоянии его не храним.
    return envelope(compact(next, ctx), { message: item, response });
  }
  if (item.kind === 'question' && /не знаю|незнаком|что такое/.test(text.toLowerCase())) {
    const subject = text.replace(/^.*?(?:такого изделия|такое изделие|что такое)\s*/i, '').replace(/[?!.].*$/, '').replace(/^\s*[:,-]\s*/, '').trim() || text;
    next.pending = [{ id: `q-research-${subject}`, kind: 'research', subject, text: `Не знаю «${subject}». Найти самой?`, options: ['да', 'нет'], research: { function: 'research', subject } }, ...next.pending];
  }
  return envelope(compact(next, ctx), { message: item });
}

/** Принимает ответ только на первый открытый вопрос; неоднозначный ответ оставляет вопрос открытым. */
export function answerQuestion(state, answer, ctx = {}) {
  const question = state.pending?.[0];
  if (!question) return envelope(state, { answer: null, response: 'Открытых вопросов нет.' });
  const text = clean(answer);
  const parsed = typeof ctx.parseAnswer === 'function' ? ctx.parseAnswer(question, text, ctx) : values(text);
  const value = parsed?.value ?? parsed?.numbers?.[0]?.value ?? parsed?.text ?? text;
  const ambiguous = !value || (question.requirement && !parsed?.value && !parsed?.numbers?.length && text.split(/\s+/).length > 2 && !/[а-я]/i.test(text));
  if (ambiguous) return envelope({ ...state, pending: [...state.pending] }, { answer: null, response: `Не уверена, что поняла ответ на вопрос «${question.text}». Уточните одним значением.` });
  // Сохраняем и ответ, и смысл вопроса: «свободностоящее» само по себе не содержит слова «крепится».
  const requirements = { ...(state.requirements ?? {}), source: `${state.requirements?.source ?? ''} ${text} ${question.text}`.trim() };
  if (question.kind === 'research') return envelope({ ...state, pending: state.pending.slice(1) }, { answer: { question: question.id, answer: text }, response: /^(да|найди|ищи)/i.test(text) ? { research: question.research } : 'Хорошо, не ищу.' });
  const target = requirementList(state, question.requirement);
  const entry = { value, unit: parsed?.unit ?? parsed?.numbers?.[0]?.unit ?? null, source: { kind: 'dialog', text }, confidence: 1, name: question.requirement };
  if (target.key === 'goal') requirements.goal = { type: value, title: value, source: entry.source, confidence: 1 };
  else if (Array.isArray(target.list)) {
    const list = target.list.some((x) => x.name === question.requirement) ? target.list.map((x) => x.name === question.requirement ? { ...x, ...entry } : x) : [...target.list, entry];
    requirements[target.key] = list;
  }
  else requirements[question.requirement] = entry;
  const accepted = { question: question.id, answer: text, value, at: now(ctx) };
  const pending = state.pending.slice(1);
  const next = { ...state, requirements, pending, acceptedAnswers: [...(state.acceptedAnswers ?? []), accepted].slice(-20), decisions: [...(state.decisions ?? []), { kind: 'answer', ...accepted }].slice(-20) };
  const missing = requiredMissing(requirements, ctx).filter((x) => !pending.some((q) => q.requirement === (x.name ?? x)));
  next.pending = [...pending, ...missing.slice(0, Math.max(0, 2 - pending.length)).map((item) => makeQuestion(item, ctx))];
  return envelope(compact(next, ctx), { answer: accepted, response: next.pending.length ? next.pending.map((q) => q.text).join(' ') : 'Требования заполнены.', complete: !next.pending.length });
}

/** Создаёт предложение обучения. Без confirm оно никогда не становится постоянным знанием. */
export function learnProposal(state, proposal, ctx = {}) {
  const p = typeof proposal === 'string' ? { text: proposal } : { ...proposal };
  const proposalId = p.id ?? `learn-${state.learned.length + 1}`;
  const item = { id: proposalId, kind: p.kind ?? 'word', text: clean(p.text ?? p.word ?? p.name ?? ''), value: p.value ?? p.expect ?? null, source: p.source ?? 'dialog', status: p.confirmed ? 'confirmed' : 'pending', at: now(ctx) };
  const learned = [...(state.learned ?? []).filter((x) => x.id !== proposalId), item];
  const next = { ...state, learned };
  if (item.status === 'confirmed' && typeof ctx.applyLearning === 'function') ctx.applyLearning(item, ctx);
  return envelope(next, { proposal: item, applied: item.status === 'confirmed' });
}
