import test from 'node:test';
import assert from 'node:assert/strict';
import { FEA_MATERIALS } from '../../src/fea/materials.js';
import { simplySupportedBeam, cantileverBeam, axialMember, boltShear, eulerColumn, prismMass, minimumBeamThickness, minimumRodDiameter, minimumBoltCount } from '../../Rita/js/rita-engineering.mjs';
import { makeVariants, scoreVariant, chooseVariant, recordDecision } from '../../Rita/js/rita-decide.mjs';

test('шесть предварительных схем совпадают с ручными формулами', () => {
  const m = FEA_MATERIALS.steel3;
  assert.equal(simplySupportedBeam({ spanMm: 1000, widthMm: 20, heightMm: 20, loadN: 100, material: m }).maxMomentNmm, 25000);
  assert.equal(cantileverBeam({ lengthMm: 100, widthMm: 10, heightMm: 10, loadN: 100, material: m }).maxMomentNmm, 10000);
  assert.equal(axialMember({ lengthMm: 1000, areaMm2: 100, loadN: 1000, material: m }).stressMPa, 10);
  assert.ok(Math.abs(boltShear({ diameterMm: 10, count: 1, loadN: 1000, material: m }).shearAreaMm2 - 78.54) < 0.01);
  assert.ok(Math.abs(eulerColumn({ lengthMm: 1000, areaMm2: 100, secondMomentMm4: 1000, loadN: 1, material: m }).criticalLoadN - 1973.92) < 0.01);
  assert.equal(prismMass({ lengthMm: 1000, widthMm: 100, heightMm: 10, material: m }).massKg, 7.85);
});

test('выбор проходит жёсткие ограничения и объясняет критерии', () => {
  for (let i = 0; i < 5; i++) {
    const made = makeVariants({ requirements: { constraints: { maxMassKg: 10 } }, variants: [
      { id: 'light', name: 'лёгкий', metrics: { massKg: 5, parts: 4 } },
      { id: 'heavy', name: 'тяжёлый', metrics: { massKg: 20, parts: 3 } },
    ] });
    const scored = made.variants.map((v) => scoreVariant(v, { requirements: made }));
    const chosen = chooseVariant(scored, { criteria: [{ name: 'massKg', weight: 1, direction: 'min' }] });
    assert.equal(chosen.selected.id, 'light');
    assert.match(chosen.rationale, /ограничения|Парето/);
  }
});

test('журнал решения сериализуем и хранит подтверждение', () => {
  const entry = recordDecision({ selected: { id: 'v2' }, rationale: 'проходит расчёт' }, { confirmedBy: 'инженер' });
  assert.equal(entry.confirmedBy, 'инженер');
  assert.doesNotThrow(() => JSON.stringify(entry));
});

test('R-01: неизвестная выполнимость не становится положительной', () => {
  const unknown = scoreVariant({ id: 'v', structural: { status: 'needs-material' } });
  assert.equal(unknown.structuralStatus, 'unknown');
  assert.equal(unknown.feasible, false);
  const fail = scoreVariant({ id: 'v', structural: { status: 'fail', note: 'прогиб' } });
  assert.equal(fail.feasible, false);
  const pass = scoreVariant({ id: 'v', structural: { status: 'pass' } });
  assert.equal(pass.feasible, true);
});

test('R-02: набор одних провалов не выдаёт выбранный вариант', () => {
  const chosen = chooseVariant([{ id: 'bad', feasible: false, objectives: { massKg: 1 } }]);
  assert.equal(chosen.selected, null);
  assert.equal(chosen.bestAttempt.id, 'bad');
  assert.match(chosen.rationale, /Допустимого варианта нет/);
});

test('подбор минимального сечения совпадает с перебором ручной формулы', () => {
  const m = FEA_MATERIALS.steel3;
  const beam = minimumBeamThickness({ spanMm: 1000, widthMm: 100, loadN: 1000, material: m, minMm: 1, maxMm: 50, stepMm: 1 });
  const manual = Array.from({ length: 50 }, (_, i) => i + 1).find((h) => simplySupportedBeam({ spanMm: 1000, widthMm: 100, heightMm: h, loadN: 1000, material: m }).feasible);
  assert.equal(beam.thicknessMm, manual);
  assert.equal(minimumRodDiameter({ loadN: 5000, material: m }).feasible, true);
  assert.equal(minimumBoltCount({ diameterMm: 10, loadN: 12000, material: m, maxCount: 10 }).count, 3);
});

test('пять разных инженерных задач дают отдельные варианты и выбор', () => {
  const tasks = [
    { id: 'table', beam: { spanMm: 1100, widthMm: 300, heightMm: 25, loadN: 300 * 9.80665 } },
    { id: 'shelf', structural: cantileverBeam({ lengthMm: 400, widthMm: 300, heightMm: 18, loadN: 80 * 9.80665 }) },
    { id: 'tie', structural: axialMember({ lengthMm: 800, areaMm2: 400, loadN: 5000 }) },
    { id: 'bolts', structural: boltShear({ diameterMm: 10, count: 4, loadN: 12000 }) },
    { id: 'column', structural: eulerColumn({ lengthMm: 2000, areaMm2: 2500, secondMomentMm4: 520833, loadN: 20000 }) },
  ];
  for (const task of tasks) {
    const made = makeVariants({ variants: [{ id: `${task.id}-a`, ...task, metrics: { massKg: 10, parts: 4 } }, { id: `${task.id}-b`, ...task, metrics: { massKg: 20, parts: 5 } }] });
    const chosen = chooseVariant(made.variants.map((x) => scoreVariant(x)), { criteria: [{ value: 'massKg', weight: 1, direction: 'min' }] });
    assert.ok(chosen.selected && chosen.rationale.includes(chosen.selected.name));
  }
});
