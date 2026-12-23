import test from 'node:test';
import assert from 'node:assert/strict';
import { createRita } from '../../Rita/js/rita.mjs';
import { loadSnapshot } from '../../Rita/tools/eval.mjs';
import { kernelOperations } from '../../assets/js/cad/cad-doc.mjs';
import { aiDocument } from '../../assets/js/cad/cad-ai-document.mjs';
import { dryRunPlan } from '../../src/brep/ai/llm.js';

const rita = createRita(loadSnapshot());
const prepare = (ops) => { const k = kernelOperations(aiDocument(ops)); if (!k.ok) throw new Error(k.error); return k.resolved; };

test('RCL group creates a real document assembly component with validated body roots', async () => {
  const text = 'box name=base size=100,80,10 at=0,0,0\ncylinder name=shaft d=20 h=40 at=40,30,10\ngroup name=drive parts=base,shaft';
  const result = await import('../../Rita/js/rita-pipeline.mjs').then(({ planWithRita }) => planWithRita(text, null,
    { rita, prepare, current: { operations: [], bodies: [] }, direct: true }));
  assert.deepEqual(result.rita.dropped, []);
  const scene = result.operations.find((x) => x.operation === 'defineScene')?.parameters;
  assert.equal(scene.components.length, 1);
  assert.equal(scene.components[0].name, 'drive');
  assert.equal(scene.components[0].bodies.length, 2);
  assert.equal(dryRunPlan(prepare(result.operations)).ok, true);
});

test('RCL coaxial mate compiles through the CAD mate solver and preserves live references', () => {
  const parsed = rita.parse('cylinder name=sleeve d=20 h=40 at=0,0,0\ncylinder name=shaft d=10 h=60 at=40,0,0\nmate body=shaft with=sleeve type=coaxial');
  assert.deepEqual(parsed.errors, []);
  const compiled = rita.compile(parsed.commands);
  assert.deepEqual(compiled.errors, []);
  const mate = compiled.operations.find((x) => x.parameters?.mate);
  assert.ok(mate, 'stored parametric mate');
  assert.equal(mate.parameters.mate.type, 'coaxial');
  assert.equal(mate.parameters.mate.live, true);
  assert.deepEqual(mate.parameters.translate.slice(0, 2), [-40, 0]);
  const checked = kernelOperations(aiDocument(compiled.operations));
  assert.equal(checked.ok, true, checked.error);
  assert.equal(dryRunPlan(checked.resolved).ok, true);
});
