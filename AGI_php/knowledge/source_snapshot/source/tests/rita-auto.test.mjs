// Рита — автономная работа (Rita/js/rita-auto.mjs): задача → дерево хода → лучший вариант на настоящем ядре;
// пауза и продолжение без повторов, остановка с лучшим на момент остановки, незнакомое изделие → вопрос → ответ человека,
// рассуждающая модель и её идеи, исполнитель очереди.
import test from 'node:test';
import assert from 'node:assert/strict';
import { createRita } from '../../Rita/js/rita.mjs';
import { createMemoryTaskStore, newTask, runTask, answerTask, createTaskExecutor, limitsOf, neighbors, controlTask, noteTask } from '../../Rita/js/rita-auto.mjs';
import { resolveProduct } from '../../Rita/js/rita-engineer.mjs';
import { loadSnapshot } from '../../Rita/tools/eval.mjs';
import { dryRunPlan, describeModel } from '../../src/brep/ai/llm.js';
import { kernelOperations } from '../../assets/js/cad/cad-doc.mjs';
import { aiDocument } from '../../assets/js/cad/cad-ai-document.mjs';

const prepare = (ops) => { const k = kernelOperations(aiDocument(ops)); if (!k.ok) throw new Error(k.error); return k.resolved; };
const envOf = (extra = {}) => {
  const rita = createRita(loadSnapshot());
  return { rita, store: createMemoryTaskStore(), prepare, dryRun: dryRunPlan, describe: describeModel, resolveParams: (n) => resolveProduct(n, rita.kb)?.params ?? [], ...extra };
};

test('пределы задачи и шаги перебора: счётные параметры — по штуке, размеры — на пятую часть, названное не трогается', () => {
  assert.deepEqual(limitsOf({ minutes: 0, variants: 99999, ideas: -1 }), { minutes: 0.1, variants: 2000, patience: 6, ideas: 0 });
  const env = envOf();
  const best = { product: 'стеллаж', params: { L: 900, W: 300, H: 1800, n: 6, t: 20 }, given: ['L', 'W', 'H'], node: 'x', spec: {} };
  const next = neighbors(best, null, env.resolveParams);
  assert.ok(next.some((s) => s.over.n === 5) && next.some((s) => s.over.n === 7), 'полки — на одну');
  assert.ok(!next.some((s) => 'L' in s.over || 'H' in s.over), 'названные размеры не трогаются');
  const fine = neighbors(best, null, env.resolveParams, { fine: 1 });
  assert.ok(fine.some((s) => s.over.n === 4) && fine.some((s) => s.over.n === 8), 'мельче шаг — на две штуки');
});

test('задача «стол для мастерской»: дерево хода, лучший вариант строится ядром, связи дерева целые', async () => {
  const env = envOf();
  const t = await env.store.create(newTask('Спроектируй стол для мастерской 1600×800, высота 750', { limits: { variants: 20 } }));
  const r = await runTask(t.id, env);
  assert.equal(r.status, 'done');
  const { task, nodes } = await env.store.get(t.id);
  assert.equal(nodes[0].kind, 'intake');
  const variants = nodes.filter((n) => n.kind === 'variant');
  assert.ok(variants.length >= 3, `вариантов ${variants.length}`);
  const ids = new Set(nodes.map((n) => n.id));
  for (const n of nodes) assert.ok(n.parent === null || ids.has(n.parent), `родитель ${n.id}`);
  const result = nodes.find((n) => n.kind === 'result');
  assert.equal(result.parent, task.best.node);
  assert.equal(task.result.score, Math.max(...variants.filter((v) => v.status === 'done').map((v) => v.score)));
  const commands = env.rita.parse(task.result.rcl).commands;
  assert.equal(dryRunPlan(prepare(env.rita.compile(commands).operations)).ok, true, 'итог строится ядром');
  // Названное человеком сохранено во всех вариантах.
  for (const v of variants.filter((x) => x.data.params)) assert.deepEqual([v.data.params.L, v.data.params.W, v.data.params.H], [1600, 800, 750]);
});

test('пауза и продолжение: сделанное не повторяется, итог тот же; остановка — лучший на момент остановки', async () => {
  const env = envOf();
  const t = await env.store.create(newTask('Стол 1600×800, высота 750', { limits: { variants: 20 } }));
  // Человек жмёт «Пауза» после второго варианта.
  let added = 0;
  const addNodes = env.store.addNodes;
  env.store.addNodes = async (id, list) => { const r = await addNodes(id, list); if (list.some((n) => n.kind === 'variant') && ++added === 2) await env.store.update(id, { status: 'paused' }); return r; };
  assert.equal((await runTask(t.id, env)).status, 'paused');
  const mid = await env.store.get(t.id);
  assert.equal(mid.nodes.filter((n) => n.kind === 'variant').length, 2);
  env.store.addNodes = addNodes;
  await env.store.update(t.id, { status: 'queued' }); // «Продолжить»
  assert.equal((await runTask(t.id, env)).status, 'done');
  const end = await env.store.get(t.id);
  const keys = end.nodes.filter((n) => n.kind === 'variant').map((n) => JSON.stringify([n.data.over, n.data.improve, n.data.extra]));
  assert.equal(new Set(keys).size, keys.length, 'варианты не повторяются');
  assert.equal(new Set(end.nodes.map((n) => n.id)).size, end.nodes.length, 'id узлов не повторяются');
  // Остановка.
  const env2 = envOf();
  const t2 = await env2.store.create(newTask('Стол 1600×800, высота 750', { limits: { variants: 20 } }));
  const add2 = env2.store.addNodes;
  env2.store.addNodes = async (id, list) => { const r = await add2(id, list); if (list.some((n) => n.kind === 'variant')) await env2.store.update(id, { status: 'stopped' }); return r; };
  const r2 = await runTask(t2.id, env2);
  assert.equal(r2.status, 'stopped');
  const g2 = await env2.store.get(t2.id);
  assert.ok(g2.task.result.rcl, 'лучший на момент остановки');
  assert.ok(g2.nodes.some((n) => n.kind === 'result'));
});

test('незнакомое изделие без модели: вопрос человеку, ответ «как табурет» — изделие выучено, задача доделана', async () => {
  const env = envOf();
  const t = await env.store.create(newTask('Пуф 400×400×450'));
  assert.equal((await runTask(t.id, env)).status, 'waiting');
  const q = (await env.store.get(t.id)).nodes.find((n) => n.kind === 'question');
  assert.match(q.title, /пуф/);
  const a = await answerTask(t.id, 'как табурет', env);
  assert.ok(a.product);
  assert.equal((await env.store.get(t.id)).task.status, 'queued');
  // Другой исполнитель (новая Рита, не знающая ответа) берёт задачу: ответ проигрывается из дерева.
  const other = envOf({ store: env.store });
  const r = await runTask(t.id, other);
  assert.equal(r.status, 'done');
  assert.ok((await env.store.get(t.id)).task.result.rcl.includes('box'));
});

test('рассуждающая модель: незнакомое — её шаги через Риту; знакомое — идеи улучшения вариантами', async () => {
  const ask = async ({ messages }) => (/Предложи ОДНО/.test(messages?.[0]?.content ?? '') || /Лучший вариант/.test(messages?.[0]?.content ?? '')
    ? 'толщина столешницы 30'
    : 'Корпус — брус 300×200×150\n4 отверстия Ø6 по углам корпуса с отступом 15');
  const env = envOf({ ask });
  const t = await env.store.create(newTask('Спроектируй гравицапу для пепелаца'));
  const r = await runTask(t.id, env);
  assert.equal(r.status, 'done');
  const g = await env.store.get(t.id);
  assert.match(g.task.result.rcl, /^box name=корпус/);
  // Знакомое изделие, вариантов мало — идея модели становится вариантом.
  const t2 = await env.store.create(newTask('Стол 1600×800, высота 750', { limits: { variants: 30, patience: 1, ideas: 1 } }));
  await runTask(t2.id, env);
  const g2 = await env.store.get(t2.id);
  const idea = g2.nodes.find((n) => n.kind === 'idea');
  assert.ok(idea, 'идея модели в дереве');
  assert.ok(g2.nodes.some((n) => n.kind === 'variant' && n.parent === idea.id && n.data.extra === 'толщина столешницы 30'));
});

test('R-08: незнакомое изделие с нагрузкой — непроверено, а не молчаливое «готово»', async () => {
  const ask = async () => 'Корпус — брус 300×200×150';
  const env = envOf({ ask });
  const t = await env.store.create(newTask('Спроектируй гравицапу, выдержит нагрузку 200 кг'));
  const r = await runTask(t.id, env);
  assert.equal(r.status, 'failed');
  const { task } = await env.store.get(t.id);
  assert.equal(task.result.feasible, null);
  assert.match(task.result.conclusion, /непроверен/);
});

test('исполнитель: берёт задачи из очереди по одной, пустая очередь — ничего', async () => {
  const env = envOf();
  await env.store.create(newTask('Стол 1200×700, высота 750', { limits: { variants: 4 } }));
  await env.store.create(newTask('Стеллаж 900×300×1800', { limits: { variants: 4 } }));
  const ex = createTaskExecutor(env, { executor: 'test' });
  assert.equal((await ex.tick()).status, 'done');
  assert.equal((await ex.tick()).status, 'done');
  assert.equal(await ex.tick(), null);
  assert.deepEqual((await env.store.list()).map((t) => t.status), ['done', 'done']);
});

test('управление: заметка человека — вариант от лучшего; стоп стоящей — итог сразу; «ещё варианты» законченной', async () => {
  const env = envOf();
  const t = await env.store.create(newTask('Стол 1600×800, высота 750', { limits: { variants: 20 } }));
  const addNodes = env.store.addNodes;
  env.store.addNodes = async (id, list) => { const r = await addNodes(id, list); if (list.some((n) => n.kind === 'variant')) await controlTask(env.store, id, 'pause'); return r; };
  assert.equal((await runTask(t.id, env)).status, 'paused');
  env.store.addNodes = addNodes;
  const note = await noteTask(env.store, t.id, 'толщина столешницы 30');
  assert.equal((await controlTask(env.store, t.id, 'resume')).status, 'queued');
  assert.equal((await runTask(t.id, env)).status, 'done');
  const g = await env.store.get(t.id);
  const fromNote = g.nodes.find((n) => n.kind === 'variant' && n.parent === note.id);
  assert.ok(fromNote, 'заметка стала вариантом');
  assert.equal(fromNote.data.extra, 'толщина столешницы 30');
  assert.deepEqual((await env.store.get(t.id, { nodes: 'notes' })).nodes.map((n) => n.id), [note.id], 'лёгкое чтение — только заметки');

  // «Ещё варианты»: поиск дальше от лучшего, второй итог.
  const count = g.task.state.count;
  const again = await controlTask(env.store, t.id, 'resume', { more: 3 });
  assert.equal(again.status, 'queued');
  assert.equal(again.limits.variants, count + 3);
  assert.equal((await runTask(t.id, env)).status, 'done');
  const g2 = await env.store.get(t.id);
  assert.equal(g2.nodes.filter((n) => n.kind === 'result').length, 2);
  assert.ok(g2.task.state.count > count && g2.task.state.count <= count + 3);
  assert.equal(new Set(g2.nodes.map((n) => n.id)).size, g2.nodes.length);

  // Стоп задачи на паузе: исполнителя нет — итог пишется сразу.
  const t2 = await env.store.create(newTask('Стол 1200×700, высота 750', { limits: { variants: 20 } }));
  env.store.addNodes = async (id, list) => { const r = await addNodes(id, list); if (list.some((n) => n.kind === 'variant')) await controlTask(env.store, id, 'pause'); return r; };
  await runTask(t2.id, env);
  env.store.addNodes = addNodes;
  const stopped = await controlTask(env.store, t2.id, 'stop');
  assert.equal(stopped.status, 'stopped');
  assert.ok(stopped.result.rcl);
  assert.ok((await env.store.get(t2.id)).nodes.some((n) => n.kind === 'result'));
  await assert.rejects(controlTask(env.store, t2.id, 'jump'), /Неизвестное действие/);
  // Стоп задачи, которая ещё не начиналась, — без итога.
  const t3 = await env.store.create(newTask('Стол 1000×600, высота 750'));
  assert.equal((await controlTask(env.store, t3.id, 'stop')).status, 'stopped');
});
