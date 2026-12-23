import test from 'node:test';
import assert from 'node:assert/strict';
import { createRita } from '../../Rita/js/rita.mjs';
import { loadSnapshot } from '../../Rita/tools/eval.mjs';
import { kernelOperations } from '../../assets/js/cad/cad-doc.mjs';
import { aiDocument } from '../../assets/js/cad/cad-ai-document.mjs';
import { dryRunPlan, describeModel } from '../../src/brep/ai/llm.js';

const rita = createRita(loadSnapshot());
function build(rcl) {
  const parsed = rita.parse(rcl);
  assert.deepEqual(parsed.errors, [], JSON.stringify(parsed.errors));
  const compiled = rita.compile(parsed.commands);
  assert.deepEqual(compiled.errors, [], JSON.stringify(compiled.errors));
  const checked = kernelOperations(aiDocument(compiled.operations));
  assert.equal(checked.ok, true, checked.error);
  const result = dryRunPlan(checked.resolved);
  assert.equal(result.ok, true, result.error);
  return { compiled, result, info: describeModel(result.model) };
}

test('RCL sketch rectangle → extrude is a real editable CAD sketch and body', () => {
  const { compiled, info } = build('sketch name=outline shape=rect size=80,40 plane=xy\nextrude name=plate sketch=outline depth=8');
  assert.deepEqual(compiled.operations.map((x) => x.operation), ['createSketch', 'createExtrude']);
  assert.equal(info.bodies, 1);
  assert.ok(Math.abs(info.volume - 80 * 40 * 8) < 1e-5);
  assert.deepEqual(info.size.map(Math.round), [80, 40, 8]);
});

test('RCL circle sketch → through cut uses the editor cut operation', () => {
  const { compiled, info } = build('box name=base size=100,60,10 at=0,0,0\nsketch name=hole shape=circle d=10 plane=xy offset=10 center=50,30\ncut body=base sketch=hole mode=through');
  assert.deepEqual(compiled.operations.map((x) => x.operation), ['createBox', 'createSketch', 'createCut']);
  assert.equal(info.bodies, 1);
  assert.ok(Math.abs(info.volume - (100 * 60 * 10 - Math.PI * 25 * 10)) < 0.05, `volume=${info.volume}`);
});

test('RCL Up-to-Next cuts one wall of a hollow body without cutting the opposite wall', () => {
  const base = 'box name=case size=100,80,60 at=0,0,0\nshell body=case wall=2 open=top';
  const shell = build(base).info;
  const cut = build(`${base}\nsketch name=opening shape=rect size=20,20 plane=xz center=50,30\ncut body=case sketch=opening mode=next`).info;
  assert.ok(Math.abs((shell.volume - cut.volume) - 800) < 0.1, `removed volume ${shell.volume - cut.volume}, expected 20×20×2`);
});

test('RCL pocket mode=next accepts a circular opening in the first wall of a hollow shell', () => {
  const base = 'box name=case size=100,80,60 at=0,0,0\nshell body=case wall=2 open=top';
  const before = build(base).info;
  const after = build(`${base}\npocket body=case d=20 face=front pos=50,30 mode=next`).info;
  assert.ok(Math.abs((before.volume - after.volume) - Math.PI * 10 ** 2 * 2) < 0.1,
    `first wall only: ${before.volume - after.volume}`);
});

test('RCL pocket through mode is canonical and keeps the legacy through flag', () => {
  const base = 'box name=case size=100,80,60 at=0,0,0';
  const old = build(`${base}\npocket body=case size=20,10 through`);
  const mode = build(`${base}\npocket body=case size=20,10 mode=through`);
  const sorted = rita.sort('Сквозной вырез 30×10 в стенке');
  assert.deepEqual(sorted.commands[0].args, { mode: 'through', size: [30, 10], body: 'стенка' });
  assert.equal(old.compiled.operations.at(-1).parameters.mode, 'through');
  assert.equal(mode.compiled.operations.at(-1).parameters.mode, 'through');
  assert.ok(Math.abs(old.info.volume - mode.info.volume) < 1e-9);
});

test('RCL metric thread is stored as a cosmetic document feature, geometry stays unchanged', () => {
  const { compiled, info } = build('cylinder name=shaft d=10 h=40\nthread body=shaft size=M10 length=20 from=top');
  const thread = compiled.operations.find((x) => x.operation === 'createThread');
  assert.deepEqual([thread.parameters.diameter, thread.parameters.pitch, thread.parameters.length, thread.parameters.from], [10, 1.5, 20, 'top']);
  assert.equal(info.bodies, 1);
  assert.ok(Math.abs(info.volume - Math.PI * 25 * 40) < 0.1, `thread feature changed volume: ${info.volume}`);
});

test('RCL modeled thread creates real external geometry only on a standalone shaft', () => {
  const { compiled, info } = build('cylinder name=shaft d=10 h=40\nthread body=shaft size=M10 length=20 mode=modeled');
  const shaft = compiled.operations.find((x) => x.operation === 'createCylinder');
  assert.deepEqual(shaft.parameters.modeledThread, { pitch: 1.5, length: 20, from: 'top', handed: 'right', segments: 36 });
  assert.ok(info.volume < Math.PI * 25 * 40 - 1, `thread must remove material: ${info.volume}`);
  assert.equal(info.bodies, 1);
});
