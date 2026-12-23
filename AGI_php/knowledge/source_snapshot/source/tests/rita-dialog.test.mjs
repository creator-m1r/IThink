// Диалог Риты: состояние, уточнения, исправления, объяснения и подтверждаемое обучение.
import test from 'node:test';
import assert from 'node:assert/strict';
import { createDialogState, appendMessage, answerQuestion, learnProposal } from '../../Rita/js/rita-dialog.mjs';
import { loadSnapshot } from '../../Rita/tools/eval.mjs';
import { createKb } from '../../Rita/js/rita-kb.mjs';
import { parseRequirements, missingRequirements } from '../../Rita/js/rita-requirements.mjs';

const kb = createKb(loadSnapshot());
const ctx = { kb, parseRequirements, missingRequirements, now: () => '2026-10-26T00:00:00Z' };

test('задача с пробелами получает точные вопросы и заполняется ответами', () => {
  let d = createDialogState({ id: 'one', text: 'Спроектируй кронштейн', ctx });
  assert.equal(d.mode, 'reasoning');
  assert.ok(d.pending.length <= 2);
  for (let i = 0; i < 6 && d.pending.length; i++) {
    const answer = { product: 'кронштейн', dimension: '200x100x8 мм', material: 'сталь', load: '300 кг', span: '100 мм', attachment: 'на стену' }[d.pending[0].requirement] ?? 'сталь';
    d = answerQuestion(d, answer, ctx).state;
  }
  assert.equal(d.pending.length, 0);
  assert.ok(d.requirements.goal);
});

test('реплика классифицируется как ответ на вопрос', () => {
  const d = createDialogState({ text: 'Сделай деталь', ctx });
  const r = appendMessage({ ...d, pending: [{ id: 'q-loads', requirement: 'loads', text: 'Какая нагрузка?' }] }, { type: 'user', text: '300 кг' }, ctx);
  assert.equal(r.message.kind, 'answer');
  assert.equal(r.state.requirements.loads[0].value, 300);
});

test('исправление «не 300, а 400 кг» становится предложением', () => {
  const d = createDialogState({ text: 'Нужна опора', ctx });
  const r = appendMessage(d, { type: 'user', text: 'Не 300, а 400 кг' }, ctx);
  assert.equal(r.message.kind, 'correction');
  assert.equal(r.state.learned[0].status, 'pending');
});

test('вопрос «почему так?» не меняет требования', () => {
  const d = createDialogState({ text: 'Сделай раму', ctx });
  const r = appendMessage(d, { type: 'user', text: 'Почему так?' }, ctx);
  assert.equal(r.message.kind, 'explain');
  assert.equal(r.state.requirements.goal.type, 'рама');
});

test('незнакомое изделие приводит к переспросу, а не к догадке', () => {
  const d = createDialogState({ text: 'Не знаю такого изделия: банкетка', ctx });
  const r = appendMessage(d, { type: 'user', text: 'Что такое банкетка?' }, ctx);
  assert.equal(r.message.kind, 'question');
  assert.match(r.message.text, /банкетка/);
});

test('новое слово без подтверждения не применяется', () => {
  const d = createDialogState({ text: 'Сделай деталь', ctx });
  let applied = false;
  const r = learnProposal(d, { kind: 'word', word: 'банкетка', value: 'скамья' }, { ...ctx, applyLearning: () => { applied = true; } });
  assert.equal(r.proposal.status, 'pending');
  assert.equal(applied, false);
});

test('подтверждённое обучение передаётся существующему слою обучения', () => {
  const d = createDialogState({ text: 'Сделай деталь', ctx });
  let applied = null;
  const r = learnProposal(d, { kind: 'word', word: 'банкетка', value: 'скамья', confirmed: true }, { ...ctx, applyLearning: (x) => { applied = x; } });
  assert.equal(r.applied, true);
  assert.equal(applied.text, 'банкетка');
});

test('история сжимается и сохраняется в сериализуемом состоянии', () => {
  let d = createDialogState({ id: 'history', ctx });
  for (let i = 0; i < 20; i++) d = appendMessage(d, { type: 'user', text: `уточнение ${i}` }, { ...ctx, historyLimit: 5 }).state;
  assert.equal(d.history.length, 5);
  assert.equal(JSON.parse(JSON.stringify(d)).history.length, 5);
});

test('согласие и предложение различаются', () => {
  const d = createDialogState({ text: 'Сделай стол', ctx });
  assert.equal(appendMessage(d, { text: 'Да, верно' }, ctx).message.kind, 'agreement');
  assert.equal(appendMessage(d, { text: 'Предлагаю вариант из стали' }, ctx).message.kind, 'proposal');
});

test('исправление значения заменяет нагрузку и пишет решение человека', () => {
  const requirements = parseRequirements('Кронштейн 200x100x8 мм, нагрузка 300 кг, сталь', { kb });
  const d = createDialogState({ requirements, ctx });
  const r = appendMessage(d, { text: 'Не 300, а 400 кг' }, ctx);
  assert.equal(r.response, 'Исправила нагрузку: 400 кг вместо 300 кг.');
  assert.equal(r.state.requirements.loads[0].value, 400);
  assert.equal(r.state.decisions.at(-1).rationale, 'исправлено человеком');
  assert.equal(r.state.learned.length, 0);
});

test('почему так объясняет последнее решение, а без решения признаёт отсутствие решения', () => {
  const d = createDialogState({ text: 'Кронштейн 200x100x8 мм', ctx });
  const noDecision = appendMessage(d, { text: 'Почему так?' }, ctx);
  assert.match(noDecision.response, /Пока ничего не решала/);
  const decided = { ...d, decisions: [{ selected: 'Б', rationale: 'Выбрала Б: прогиб 0,8 мм при допуске 2,4 мм', assumptions: ['сталь'] }] };
  const explanation = appendMessage(decided, { text: 'Почему так?' }, ctx);
  assert.match(explanation.response, /прогиб 0,8 мм/);
});

test('после длинного диалога старые реплики сворачиваются в сводку', () => {
  let d = createDialogState({ id: 'summary', text: 'Кронштейн 200x100x8 мм, нагрузка 300 кг, сталь', ctx });
  d = answerQuestion({ ...d, pending: [{ id: 'q-load', requirement: 'load', text: 'Нагрузка?' }] }, '300 кг', ctx).state;
  for (let i = 0; i < 30; i++) d = appendMessage(d, { text: `уточнение ${i}` }, { ...ctx, historyLimit: 5 }).state;
  const json = JSON.stringify(d);
  assert.ok(d.messages.length <= 5);
  assert.equal(d.historySummary.answers.some((x) => x.value === 300), true);
  assert.ok(json.length < 12000, 'состояние не растёт линейно вместе с историей');
});

test('незнакомое изделие предлагает исследование и принимает согласие', () => {
  const d = createDialogState({ text: 'Спроектируй неизвестную банкетку', ctx });
  const asked = appendMessage(d, { text: 'Не знаю такого изделия: банкетка' }, ctx);
  assert.equal(asked.state.pending[0].kind, 'research');
  assert.equal(asked.state.pending[0].research.function, 'research');
  const found = answerQuestion(asked.state, 'да', ctx);
  assert.equal(found.response.research.subject, 'банкетка');
});
