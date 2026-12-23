import test from 'node:test';
import assert from 'node:assert/strict';
import { createRita } from '../../Rita/js/rita.mjs';
import { loadSnapshot } from '../../Rita/tools/eval.mjs';
import { kernelOperations } from '../../assets/js/cad/cad-doc.mjs';
import { aiDocument } from '../../assets/js/cad/cad-ai-document.mjs';
import { dryRunPlan } from '../../src/brep/ai/llm.js';

test('сетка 7×11 отверстий строится пакетно на ядре и сохраняет расчётный объём', { timeout: 60000 }, () => {
  const rita = createRita(loadSnapshot());
  const parsed = rita.parse('box name=plate size=800,600,12 at=0,0,0\nholes body=plate d=16 layout=grid rows=7 cols=11 step=70');
  assert.deepEqual(parsed.errors, []);
  const compiled = rita.compile(parsed.commands);
  assert.deepEqual(compiled.errors, []);
  const checked = kernelOperations(aiDocument(compiled.operations));
  assert.equal(checked.ok, true, checked.error);
  const started = Date.now(), result = dryRunPlan(checked.resolved), elapsed = Date.now() - started;
  assert.equal(result.ok, true, result.error);
  // Run-all и локальные наборы могут разделять CPU с другими геометрическими тестами; оставляем запас, но
  // по-прежнему отличаем пакетный путь от прежнего одиночного вычитания (~30 с).
  assert.ok(elapsed < 25_000, `пакетная сетка заняла ${elapsed} мс`);
  const holeVolume = Math.PI * 8 ** 2 * 12 * 77;
  const actual = result.model.solidVolume([...result.model.solids.keys()][0]) * 1e9, expected = 800 * 600 * 12 - holeVolume;
  assert.ok(Math.abs(actual - expected) < 500, `объём ${actual}, ожидалось ${expected} для 77 сквозных цилиндрических отверстий`);
  const body = result.model.solids.get([...result.model.solids.keys()][0]);
  const walls = body.shells.flatMap((sid) => result.model.shells.get(sid).faces).map((id) => result.model.faces.get(id)?.surface)
    .filter((s) => s?.kind === 'cylinder' && Math.abs(s.radius - 0.008) < 1e-8);
  assert.equal(walls.length, 154, 'у каждого отверстия обе цилиндрические стороны доступны последующим операциям');
});
