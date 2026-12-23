// «Как думала Рита» (assets/js/cad/cad-rita-flow.mjs, flowTree): граф хода работы → дерево для показа. Изделие —
// род, модули, параметры с источником, детали → команды → операции ядра (каждая команда — свои операции, клик
// подсвечивает именно её тело); рассуждение модели — строки → команды, снятое — с причиной; советы и вопросы.
import test from 'node:test';
import assert from 'node:assert/strict';
import { createRita } from '../../Rita/js/rita.mjs';
import { planWithRita, flowGraph } from '../../Rita/js/rita-pipeline.mjs';
import { flowTree } from '../../assets/js/cad/cad-rita-flow.mjs';
import { loadSnapshot } from '../../Rita/tools/eval.mjs';
import { kernelOperations } from '../../assets/js/cad/cad-doc.mjs';
import { aiDocument } from '../../assets/js/cad/cad-ai-document.mjs';

const r1 = createRita(loadSnapshot());
const prepare = (ops) => { const k = kernelOperations(aiDocument(ops)); if (!k.ok) throw new Error(k.error); return k.resolved; };

test('изделие: детали → свои команды → свои операции; параметры — откуда взяты; модули', async () => {
  const r = await planWithRita('Стол 1200×800 с ящиком', null, { rita: r1, prepare, current: { operations: [], bodies: [] } });
  const t = flowTree(r.rita.flow);
  assert.equal(t.request.label, 'Стол 1200×800 с ящиком');
  assert.match(t.product.node.label, /стол/i);
  assert.ok(t.product.options.some((o) => /ящик/.test(o.label)), 'модуль «ящик»');
  const L = t.product.params.find((p) => p.node.param === 'L');
  assert.equal(L.node.value, 1200);
  assert.equal(L.from, 'из запроса');
  assert.ok(t.product.params.some((p) => p.from === 'по умолчанию'));
  const top = t.product.parts.find((p) => /столешниц/.test(p.node.label));
  assert.ok(top, 'деталь «столешница»');
  assert.equal(top.commands.length, 1);
  assert.ok(top.commands[0].ops.length >= 1, 'команда детали → её операции');
  // Операции разных деталей не смешиваются: у каждой команды — свои.
  const all = t.product.parts.flatMap((p) => p.commands.flatMap((c) => c.ops.map((o) => o.op)));
  assert.equal(new Set(all).size, all.length);
  const opIds = new Set(r.operations.map((o) => o.id));
  assert.ok(all.every((id) => opIds.has(id)), 'операции — из построенного документа');
  assert.deepEqual(t.steps, [], 'шаг изделия — в деталях, не среди строк модели');
});

test('рассуждение модели: строки → команды → операции; снятое — с причиной', async () => {
  const m = await planWithRita('x', async () => 'Основание — плита 300×200×20\nОтверстие Ø500 в центре основания', { rita: r1, prepare, current: { operations: [], bodies: [] }, direct: false, repairs: 0 });
  const t = flowTree(m.rita.flow);
  assert.equal(t.product, null);
  assert.equal(t.steps.length, 2);
  const [base, hole] = t.steps;
  assert.equal(base.commands[0].node.kind, 'command');
  assert.ok(base.commands[0].ops.length >= 1);
  assert.equal(hole.commands[0].node.kind, 'dropped');
  assert.ok(hole.node.reason, 'причина снятия');
});

test('вариант задачи (без постройки): граф изделия, советы и вопросы — без операций', () => {
  const p = r1.product('Стеллаж 900×300×1800');
  const flow = flowGraph('Стеллаж 900×300×1800', { graph: p.graph, product: p.name, steps: [], advice: p.checks.map((c) => ({ msg: c.msg, advice: c.advice, level: c.level })), questions: r1.ask('Стеллаж 900×300×1800') }, { operations: [] });
  const t = flowTree(flow);
  assert.ok(t.product.parts.length >= 3);
  assert.ok(t.product.parts.every((x) => x.commands.every((c) => c.ops.length === 0)));
  assert.equal(t.advice.length, p.checks.length);
});
