// Ядро исполнения решений: JS-модуль отправляет вход PHP-разуму, принимает вывод, объяснение,
// аналогию и уточнения, готовит ограниченный контекст для модели. Без сети работает детерминированно
// по снимку базы. Значения проверяются против ручного расчёта, пределы — против PHP-семантики.
import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { createMindCore, prepareModelContext, MindError } from '../../Rita/js/rita-mind-core.mjs';

const kb = () => JSON.parse(readFileSync(new URL('../../Rita/snapshot/kb.json', import.meta.url), 'utf8'));

const chainFacts = [
  { id: 'f1', subject: 'a', predicate: 'is_a', object: 'b' },
  { id: 'f2', subject: 'b', predicate: 'is_a', object: 'c' },
  { id: 'f3', subject: 'c', predicate: 'is_a', object: 'd' },
];
const chainRule = { id: 'r1', if: [{ subject: '?x', predicate: 'is_a', object: '?y' }, { subject: '?y', predicate: 'is_a', object: '?z' }], then: { subject: '?x', predicate: 'is_a', object: '?z' } };

function heartSnapshot() {
  return { version: 't-heart', tables: {
    entity: [
      { id: 'heart', title_ru: 'Сердце', kind: 'organ' },
      { id: 'circulatory', title_ru: 'Кровеносная система', kind: 'system' },
      { id: 'australia', title_ru: 'Австралия', kind: 'country' },
      { id: 'australia_continent', title_ru: 'Австралия', kind: 'continent' },
      { id: 'france', title_ru: 'Франция', kind: 'country' },
    ],
    fact: [{ id: 'heart_function', subject: 'heart', predicate: 'function', object: 'перекачивать кровь', src: 'kb' }],
    link: [{ from_id: 'heart', to_id: 'circulatory', rel: 'part_of', w: 1 }],
  } };
}

test('прямой вывод без сети: значения, трасса, доказательство и пределы', async () => {
  const mind = createMindCore({ fetchImpl: null });
  const result = await mind.reason({ facts: chainFacts, rules: [chainRule], limits: { maxDepth: 8, maxSteps: 20, maxMillis: 2000 } });
  assert.equal(result.format, 'rita-reason/1');
  assert.equal(result.via, 'local');
  assert.equal(result.stop, 'complete');
  assert.equal(result.partial, false);
  assert.deepEqual(result.facts.map((fact) => [fact.subject, fact.object, fact.depth]), [
    ['a', 'b', 0], ['b', 'c', 0], ['c', 'd', 0], ['a', 'c', 1], ['b', 'd', 1], ['a', 'd', 2],
  ]);
  assert.equal(result.steps.length, 3);
  assert.deepEqual(result.steps[0], { id: 's1', rule: 'r1', premises: ['f1', 'f2'], conclusion: 'f4', depth: 1 });
  assert.deepEqual(result.proof.filter((entry) => entry.fact === 'f4'), [{ fact: 'f4', step: 's1' }]);
  assert.equal(result.used.maxDepth, 2);

  const depth = await mind.reason({ facts: chainFacts, rules: [chainRule], limits: { maxDepth: 1, maxSteps: 20, maxMillis: 2000 } });
  assert.equal(depth.stop, 'depth_limit');
  assert.equal(depth.partial, true);
  assert.equal(depth.steps.length, 2);
  assert.equal(depth.facts.length, 5);
  assert.equal(depth.reason.limit, 1);

  const steps = await mind.reason({ facts: chainFacts, rules: [chainRule], limits: { maxDepth: 8, maxSteps: 1, maxMillis: 2000 } });
  assert.equal(steps.stop, 'step_limit');
  assert.equal(steps.partial, true);
  assert.equal(steps.steps.length, 1);
  assert.equal(steps.reason.limit, 1);

  const time = await mind.reason({ facts: chainFacts.slice(0, 2), rules: [chainRule], limits: { maxDepth: 8, maxSteps: 20, maxMillis: 0 } });
  assert.equal(time.stop, 'time_limit');
  assert.equal(time.partial, true);
});

test('прямой вывод отклоняет пустое правило, неизвестное поле и не маскирует 404', async () => {
  const mind = createMindCore({ fetchImpl: null, snapshot: { tables: { entity: [{ id: 'a' }], link: [], fact: [] } } });
  await assert.rejects(mind.reason({ rules: [{ id: 'r1', if: [], then: ['?x', 'is_a', '?z'] }] }), (error) => error instanceof MindError && error.status === 422 && /посылок/.test(error.message));
  await assert.rejects(mind.reason({ facts: [], nope: 1 }), (error) => error.status === 422 && /Неизвестное поле/.test(error.message));
  await assert.rejects(mind.reason({ entity: '__nope__' }), (error) => error.status === 404 && error.code === 'NOT_FOUND');
});

test('HTTP-путь: отправляет вход в PHP и принимает результат; 422 не подменяется локальным', async () => {
  const calls = [];
  const fetchImpl = async (url, init) => {
    calls.push({ url, init, body: JSON.parse(init.body) });
    return { ok: true, status: 200, json: async () => ({ format: 'rita-reason/1', facts: [], steps: [], proof: [], partial: false, stop: 'complete' }) };
  };
  const mind = createMindCore({ fetchImpl, baseUrl: 'http://mir.test/api/v1/rita/' });
  const result = await mind.reason({ facts: chainFacts, rules: [chainRule] });
  assert.equal(result.via, 'php');
  assert.equal(calls.length, 1);
  assert.equal(calls[0].url, 'http://mir.test/api/v1/rita/reason');
  assert.equal(calls[0].init.method, 'POST');
  assert.equal(calls[0].init.headers['X-Requested-With'], 'MIRApi');
  assert.deepEqual(calls[0].body, { facts: chainFacts, rules: [chainRule] });

  const rejecting = createMindCore({ fetchImpl: async () => ({ ok: false, status: 422, json: async () => ({ code: 'VALIDATION_ERROR', detail: 'Правило пустое.' }) }) });
  await assert.rejects(rejecting.reason({ rules: [] }), (error) => error instanceof MindError && error.status === 422 && error.code === 'VALIDATION_ERROR' && error.message === 'Правило пустое.');
});

test('диалог: в PHP уходит useModel:false, свободную беглость подключает интерфейс', async () => {
  const calls = [];
  const fetchImpl = async (url, init) => {
    calls.push({ url, body: JSON.parse(init.body) });
    return { ok: true, status: 200, json: async () => ({ format: 'rita-dialogue/1', reply: 'Не знаю ответа.', source: 'unknown',
      state: { id: 'dialog-1', topic: null, focus: null, context: [], history: [{ role: 'user', text: 'что это?' }, { role: 'assistant', text: 'Не знаю ответа.' }], pending: [], questions: [] },
      questions: [], evidence: [] }) };
  };
  const snapshot = heartSnapshot();
  const asked = [];
  const mind = createMindCore({ fetchImpl, baseUrl: 'http://mir.test/api/v1/rita', snapshot, ask: async (question, context) => {
    asked.push({ question, context });
    return { text: 'Ответ модели', model: 'stub/1' };
  } });
  const result = await mind.dialogue({ state: {}, text: 'что это?', useModel: true });
  assert.equal(calls.length, 1);
  assert.equal(calls[0].url, 'http://mir.test/api/v1/rita/dialogue');
  assert.equal(calls[0].body.useModel, false);
  assert.equal(result.via, 'model');
  assert.equal(result.source, 'model');
  assert.equal(result.reply, 'Ответ модели');
  assert.equal(result.model, 'stub/1');
  assert.equal(asked.length, 1);
  assert.deepEqual(asked[0].context.history.map((turn) => turn.role), ['user']);

  const symbolic = createMindCore({ fetchImpl, baseUrl: 'http://mir.test/api/v1/rita', snapshot });
  const unknown = await symbolic.dialogue({ state: {}, text: 'что это?', useModel: true });
  assert.equal(unknown.via, 'php');
  assert.equal(unknown.source, 'unknown');
  assert.equal(unknown.reply, 'Не знаю ответа.');
});

test('сеть упала — тот же вход считается локально по снимку', async () => {
  const mind = createMindCore({
    fetchImpl: async () => { throw new TypeError('Failed to fetch'); },
    snapshot: { version: 'seed', tables: {
      entity: [{ id: 'volga', title_ru: 'Волга' }, { id: 'russia', title_ru: 'Россия' }],
      link: [{ from_id: 'volga', to_id: 'russia', rel: 'located_in' }],
      fact: [],
      reason: [],
    } },
  });
  const result = await mind.reason({ entity: 'volga', relation: 'located_in' });
  assert.equal(result.via, 'local');
  assert.equal(result.stop, 'complete');
  assert.ok(result.facts.some((fact) => fact.subject === 'volga' && fact.predicate === 'located_in' && fact.object === 'russia'));
});

test('локальное объяснение, структурная аналогия и неоднозначность', async () => {
  const mind = createMindCore({ fetchImpl: null, snapshot: heartSnapshot() });
  const explained = await mind.explain({ entity: 'heart' });
  assert.equal(explained.format, 'rita-explain/1');
  assert.equal(explained.via, 'local');
  assert.equal(explained.title, 'Сердце');
  assert.ok(explained.evidence.includes('heart_function'));
  assert.match(explained.text, /Кровеносная/);
  assert.equal(explained.reasoning.stop, 'complete');
  await assert.rejects(mind.explain({ entity: '__nope__' }), (error) => error.status === 404);

  const snapshot = { version: 't1', tables: {
    entity: [{ id: 'a' }, { id: 'b' }, { id: 'x' }, { id: 'y' }],
    link: [
      { from_id: 'a', to_id: 'x', rel: 'is_a' },
      { from_id: 'a', to_id: 'x', rel: 'has_part' },
      { from_id: 'b', to_id: 'y', rel: 'is_a' },
    ],
  } };
  const analogy = await createMindCore({ fetchImpl: null, snapshot }).analogy({ source: 'a', target: 'b' });
  assert.equal(analogy.format, 'rita-analogy/1');
  assert.deepEqual(analogy.mapping, [{ source: 'a', target: 'b' }, { source: 'x', target: 'y' }]);
  assert.deepEqual(analogy.matched, [{ source_edge: 'a:is_a:x', target_edge: 'b:is_a:y' }]);
  assert.deepEqual(analogy.transfers, [{ id: 't1',
    proposition: { subject: 'b', predicate: 'has_part', object: 'y' },
    based_on: ['a:has_part:x', 'mapping:a:b'], status: 'hypothesis' }]);
  assert.match(analogy.question, /гипотеза/i);

  const ambiguous = await mind.ambiguous({ text: 'Австралия' });
  assert.equal(ambiguous.status, 'ambiguous');
  assert.equal(ambiguous.selected, null);
  assert.deepEqual(ambiguous.meanings.map((meaning) => meaning.entity), ['australia', 'australia_continent']);
  assert.match(ambiguous.question, /страна.*континент/);
  const resolved = await mind.ambiguous({ text: 'Франция' });
  assert.equal(resolved.status, 'resolved');
  assert.equal(resolved.selected, resolved.meanings[0].id);
  const unknown = await mind.ambiguous({ text: 'Неизвестноград' });
  assert.equal(unknown.status, 'unknown');
  assert.deepEqual(unknown.meanings, []);
  assert.match(unknown.question, /Не знаю/);
});

test('диалог без сети: контекст, уточнение, честное «не знаю» и подготовленный контекст модели', async () => {
  const mind = createMindCore({ fetchImpl: null, snapshot: heartSnapshot() });
  const first = await mind.dialogue({ state: {}, text: 'расскажи про сердце' });
  assert.equal(first.source, 'symbolic');
  assert.equal(first.via, 'local');
  assert.deepEqual(first.state.context, ['heart']);
  assert.ok(first.evidence.includes('heart_function'));
  assert.match(first.reply, /Сердце/);

  const second = await mind.dialogue({ state: first.state, text: 'а где оно?' });
  assert.match(second.reply, /Кровеносная/);

  const ambiguous = await mind.dialogue({ state: {}, text: 'расскажи про Австралию' });
  assert.equal(ambiguous.state.pending.length, 1);
  assert.equal(ambiguous.questions[0].status, 'open');
  assert.match(ambiguous.reply, /страна.*континент/);
  const answer = await mind.dialogue({ state: ambiguous.state, text: 'континент' });
  assert.equal(answer.state.pending.length, 0);
  assert.equal(answer.questions[0].status, 'answered');
  assert.ok(answer.state.context.includes('australia_continent'));

  const unknown = await mind.dialogue({ state: {}, text: 'что такое квантовая запутанность?', useModel: false });
  assert.equal(unknown.source, 'unknown');
  assert.match(unknown.reply, /Не знаю/);
  await assert.rejects(mind.dialogue({ state: { focus: '__nope__' }, text: 'а где оно?' }), (error) => error.status === 422 && /неизвестная сущность/.test(error.message));

  const asked = [];
  const withModel = createMindCore({ fetchImpl: null, snapshot: heartSnapshot(), ask: async (question, context) => {
    asked.push({ question, context });
    return { text: 'Ответ модели', model: 'stub/1' };
  } });
  const model = await withModel.dialogue({ state: {}, text: 'что такое квантовая запутанность?' });
  assert.equal(model.source, 'model');
  assert.equal(model.via, 'model');
  assert.equal(model.model, 'stub/1');
  assert.equal(model.reply, 'Ответ модели');
  assert.equal(asked.length, 1);
  assert.equal(asked[0].question, 'что такое квантовая запутанность?');
  assert.deepEqual(Object.keys(asked[0].context).sort(), ['facts', 'goal', 'history', 'links', 'topic']);
  assert.equal(asked[0].context.topic, null);
  assert.ok(asked[0].context.history.every((turn) => Object.keys(turn).sort().join(',') === 'role,text'));

  const broken = createMindCore({ fetchImpl: null, snapshot: heartSnapshot(), ask: async () => { throw new Error('провайдер недоступен'); } });
  const failed = await broken.dialogue({ state: {}, text: 'что такое квантовая запутанность?' });
  assert.equal(failed.source, 'unknown');
  assert.match(failed.reply, /Не знаю/);
});

test('контекст для модели ограничен и не выдаёт лишних полей', () => {
  const facts = Array.from({ length: 25 }, (_, index) => ({ id: `f${index}`, subject: 'heart', predicate: `p${index}`, object: `o${index}`, src: 'kb' }));
  const links = Array.from({ length: 25 }, (_, index) => ({ from_id: 'heart', to_id: `e${index}`, rel: `r${index}` }));
  const state = { focus: 'heart', history: Array.from({ length: 8 }, (_, index) => ({ role: index % 2 ? 'assistant' : 'user', text: `ход ${index}` })) };
  const context = prepareModelContext({ text: 'вопрос', state, snapshot: { tables: { entity: [{ id: 'heart', title_ru: 'Сердце' }], fact: facts, link: links } } });
  assert.equal(context.topic, 'Сердце');
  assert.equal(context.goal, 'вопрос');
  assert.equal(context.facts.length, 20);
  assert.equal(context.links.length, 20);
  assert.equal(context.history.length, 6);
  assert.deepEqual(Object.keys(context.facts[0]).sort(), ['object', 'predicate']);
  assert.deepEqual(Object.keys(context.links[0]).sort(), ['rel', 'to']);
  assert.deepEqual(Object.keys(context.history[0]).sort(), ['role', 'text']);
});

test('исполнение решения: одно действие, отказ на неизвестном, tryRun возвращает ошибку', async () => {
  const mind = createMindCore({ fetchImpl: null, snapshot: heartSnapshot() });
  const explained = await mind.run({ action: 'explain', input: { entity: 'heart' } });
  assert.equal(explained.ok, true);
  assert.equal(explained.action, 'explain');
  assert.equal(explained.result.title, 'Сердце');
  const run = await mind.run({ action: 'ambiguous', text: 'Франция' });
  assert.equal(run.result.status, 'resolved');
  const failed = await mind.tryRun({ action: 'unknown' });
  assert.equal(failed.ok, false);
  assert.equal(failed.error.status, 422);
  assert.match(failed.error.message, /Неизвестное действие/);
});

test('снимок настоящей базы: объяснение и разговор дают значения базы', async () => {
  const mind = createMindCore({ fetchImpl: null, snapshot: kb() });
  const explained = await mind.explain({ entity: 'heart' });
  assert.ok(explained.evidence.includes('heart_function'));
  assert.match(explained.text, /Кровеносная/);
  const dialogue = await mind.dialogue({ state: {}, text: 'расскажи про сердце' });
  assert.deepEqual(dialogue.state.context, ['heart']);
  assert.match(dialogue.reply, /Сердце/);
});
