import test from 'node:test';
import assert from 'node:assert/strict';
import { FEA_MATERIALS } from '../../src/fea/materials.js';
import { createRita } from '../../Rita/js/rita.mjs';
import { resolveProduct } from '../../Rita/js/rita-engineer.mjs';
import { loadSnapshot } from '../../Rita/tools/eval.mjs';
import { simplySupportedBeam, assessProductLoad, goalsFromText, paretoFront, prismMass, boltShear, minimumBeamThickness, minimumBoltCount, minimumRodDiameter } from '../../Rita/js/rita-engineering.mjs';
import { evaluateVariant } from '../../Rita/js/rita-auto.mjs';
import { createMemoryTaskStore, newTask, runTask } from '../../Rita/js/rita-auto.mjs';
import { dryRunPlan, describeModel } from '../../src/brep/ai/llm.js';
import { kernelOperations } from '../../assets/js/cad/cad-doc.mjs';
import { aiDocument } from '../../assets/js/cad/cad-ai-document.mjs';

test('расчёт балки проверяет напряжение и прогиб в согласованных единицах', () => {
  const x = simplySupportedBeam({ spanMm: 1000, widthMm: 100, heightMm: 20, loadN: 1000, material: FEA_MATERIALS.steel3 });
  assert.ok(Math.abs(x.secondMomentMm4 - 100 * 20 ** 3 / 12) < 0.001);
  assert.ok(Math.abs(x.maxMomentNmm - 250000) < 0.001);
  assert.ok(Math.abs(x.stressMPa - 37.5) < 0.001);
  assert.ok(Math.abs(x.deflectionMm - (1000 * 1000 ** 3 / (48 * 200000 * (100 * 20 ** 3 / 12)))) < 0.001);
  assert.equal(x.feasible, true);
  assert.throws(() => simplySupportedBeam({ spanMm: 0, widthMm: 10, heightMm: 2, loadN: 1 }), /положительные/);
});

test('из явной нагрузки Рита проверяет стальную столешницу, но просит материал при его отсутствии', () => {
  const rita = createRita(loadSnapshot());
  const product = rita.product('Верстак 2400×700, высота 900, столешница толщиной 20 мм');
  const fail = assessProductLoad('Верстак 2400×700, стальная столешница, выдержит нагрузку 1000 кг', product);
  assert.equal(fail.status, 'fail');
  assert.equal(fail.feasible, false);
  assert.ok(fail.deflectionMm > fail.allowableDeflectionMm);
  assert.equal(assessProductLoad('Верстак 1600×700, выдержит нагрузку 300 кг', product).status, 'needs-material');
});

test('автономный вариант включает расчётную оценку и учитывает нарушение как невыполнимое', async () => {
  const rita = createRita(loadSnapshot());
  const prepare = (ops) => { const k = kernelOperations(aiDocument(ops)); if (!k.ok) throw new Error(k.error); return k.resolved; };
  const v = await evaluateVariant('Верстак 2400×700, высота 900, стальная столешница толщиной 20 мм, выдержит нагрузку 1000 кг', {},
    { rita, prepare, dryRun: dryRunPlan, describe: describeModel });
  assert.equal(v.ok, true);
  assert.equal(v.feasible, false, JSON.stringify(v.metrics.structural));
  assert.equal(v.metrics.structural.status, 'fail');
  assert.ok(v.warnings.some((x) => x.id === 'beam-load'));
  const unknownMaterial = await evaluateVariant('Верстак 1600×700, выдержит нагрузку 300 кг', {},
    { rita, prepare, dryRun: dryRunPlan, describe: describeModel });
  assert.equal(unknownMaterial.feasible, null, 'без материала расчёт не выдаёт положительное заключение');
  assert.ok(unknownMaterial.brief.some((x) => /укажите материал/.test(x)));
});

test('Парето оставляет недоминируемые компромиссы и предпочитает выполнимые', () => {
  const front = paretoFront([
    { node: 'light', feasible: true, objectives: { warnings: 1, massKg: 10, stressRatio: 0.8 } },
    { node: 'strong', feasible: true, objectives: { warnings: 1, massKg: 12, stressRatio: 0.5 } },
    { node: 'worse', feasible: true, objectives: { warnings: 2, massKg: 13, stressRatio: 0.9 } },
    { node: 'invalid', feasible: false, objectives: { warnings: 0, massKg: 1, stressRatio: 0.1 } },
  ]);
  assert.deepEqual(front.map((x) => x.node), ['light', 'strong']);
});

test('предпочтения задачи усиливают нужные метрики и честно отмечают отсутствие данных о цене', () => {
  assert.deepEqual(goalsFromText('Сделай надёжный лёгкий стол, чтобы выдержал нагрузку 300 кг, подешевле'), {
    mass: true, strength: true, cost: true, unsupported: ['стоимость без выбранных материалов, закупочных цен и технологии'],
  });
});

test('все перебираемые числовые параметры имеют явные пределы и типовые изделия покрыты размерами', () => {
  const rita = createRita(loadSnapshot()), rows = rita.kb.tables.product_param;
  const unbounded = rows.filter((q) => !['flag', 'thread'].includes(q.pick) && (q.min_v == null || q.max_v == null));
  assert.deepEqual(unbounded.map((q) => `${q.product}.${q.param}`), []);
  for (const q of rows.filter((x) => !['flag', 'thread'].includes(x.pick))) assert.ok(q.min_v < q.max_v, `${q.product}.${q.param}`);
  for (const product of ['стол', 'верстак', 'стеллаж', 'тумба', 'конвейер', 'рольганг', 'электрощит']) {
    const params = resolveProduct(product, rita.kb).params;
    assert.ok(params.some((x) => x.param === 'L') && params.some((x) => x.param === 'W'), `${product}: диапазоны длины и ширины`);
  }
});

test('автономный поиск не выбирает прочностно невыполнимый вариант и сохраняет границу Парето', async () => {
  const rita = createRita(loadSnapshot()), store = createMemoryTaskStore();
  const prepare = (ops) => { const k = kernelOperations(aiDocument(ops)); if (!k.ok) throw new Error(k.error); return k.resolved; };
  const task = await store.create(newTask('Верстак 2400×700, высота 900, стальная столешница толщиной 20 мм, выдержит нагрузку 1000 кг', { limits: { variants: 12 } }));
  const env = { rita, store, prepare, dryRun: dryRunPlan, describe: describeModel,
    resolveParams: (name) => resolveProduct(name, rita.kb)?.params ?? [] };
  const result = await runTask(task.id, env);
  assert.equal(result.status, 'done');
  const { task: finished, nodes } = await store.get(task.id);
  const variants = nodes.filter((x) => x.kind === 'variant' && x.data?.ok);
  assert.ok(variants.some((x) => x.data.feasible === false));
  assert.ok(variants.some((x) => x.data.feasible === true));
  assert.equal(finished.result.feasible, true);
  const final = nodes.find((x) => x.kind === 'result');
  assert.ok(final.data.pareto.length > 0);
  assert.ok(final.data.pareto.every((id) => variants.find((v) => v.id === id)?.data.feasible));
});

test('R-06: два отрицательных габарита не дают положительный объём массы', () => {
  assert.throws(() => prismMass({ lengthMm: -100, widthMm: -50, heightMm: 10 }), /положительные/);
  assert.ok(prismMass({ lengthMm: 100, widthMm: 50, heightMm: 10 }).massKg > 0);
});

test('R-06: дробное число болтов и плоскостей среза отвергается до вычисления', () => {
  assert.throws(() => boltShear({ diameterMm: 10, count: 1.5, loadN: 1000 }), /целым/);
  assert.throws(() => boltShear({ diameterMm: 10, count: 2, planes: 1.5, loadN: 1000 }), /целым/);
  assert.equal(boltShear({ diameterMm: 10, count: 2, planes: 2, loadN: 1000 }).planes, 2);
});

test('R-06: нулевой шаг и перевёрнутый диапазон не зацикливают перебор', () => {
  assert.throws(() => minimumBeamThickness({ spanMm: 1000, widthMm: 100, loadN: 1000, stepMm: 0 }), /шаг/i);
  assert.throws(() => minimumBeamThickness({ spanMm: 1000, widthMm: 100, loadN: 1000, minMm: 10, maxMm: 1 }), /не может быть больше/);
  assert.throws(() => minimumRodDiameter({ loadN: 1000, stepMm: -1 }), /шаг/i);
  assert.throws(() => minimumBoltCount({ diameterMm: 10, loadN: 1000, minCount: 1.5 }), /целым/);
  assert.equal(minimumBeamThickness({ spanMm: 1000, widthMm: 100, loadN: 1000, minMm: 1, maxMm: 50, stepMm: 1 }).feasible, true);
});
