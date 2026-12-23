import test from 'node:test';
import assert from 'node:assert/strict';
import { createRita } from '../../Rita/js/rita.mjs';
import { loadSnapshot } from '../../Rita/tools/eval.mjs';
import { TRANSFORMS, createLayers, layerOps, synthesize, synthesizeFromText } from '../../Rita/js/rita-synthesize.mjs';

test('каталог преобразований: зеркало, поворот, сдвиг, масштаб, массив', () => {
  assert.equal(TRANSFORMS.mirror.rcl('плита', {}), 'mirror body=плита plane=yz');
  assert.equal(TRANSFORMS.rotate.rcl('плита', { deg: 90 }), 'move body=плита rotate=90 axis=z copy');
  assert.equal(TRANSFORMS.scale.rcl('плита', { factor: 2 }), 'scale body=плита factor=2');
  assert.equal(TRANSFORMS.array.rcl('плита', { layout: 'circle', count: 4 }), 'array body=плита count=4 layout=circle axis=z');
});

test('слои: создать, назначить, скрыть/показать, список и RCL', () => {
  const layers = createLayers();
  const ops = layerOps(layers);
  ops.assign('вариант', ['плита', 'стойка']);
  ops.hide('вариант');
  assert.equal(ops.visible('вариант'), false);
  ops.show('вариант');
  assert.equal(ops.visible('вариант'), true);
  assert.deepEqual(ops.list().map((l) => l.name), ['вариант']);
  assert.match(ops.toRcl()[0], /layer name=вариант add=плита,стойка/);
});

test('синтез по структурированному запросу и по фразе человека', () => {
  const r = synthesize({ transform: 'mirror', body: 'плита', layer: 'правая половина' });
  assert.equal(r.commands[0], 'mirror body=плита plane=yz');
  assert.match(r.brief, /Зеркало «плита»/);
  const ctx = { bodies: [{ name: 'плита' }] };
  assert.equal(synthesizeFromText('отзеркаль плиту', ctx).commands[0], 'mirror body=плита plane=yz');
  assert.equal(synthesizeFromText('сделай вторую такую', ctx).commands[0], 'move body=плита by=100,0,0 copy');
  assert.equal(synthesizeFromText('сделай 4 штуки по кругу', ctx).commands[0], 'array body=плита count=4 layout=circle axis=z');
  assert.equal(synthesizeFromText('не о преобразовании', { bodies: [] }), null);
});

test('RCL scale и layer строятся ядром: масштаб копией + скрытый слой', () => {
  const rita = createRita(loadSnapshot());
  const rcl = 'box name=плита size=100,100,10\nscale body=плита factor=2 copy\nlayer name=вариант add=плита hide';
  const parsed = rita.parse(rcl);
  assert.deepEqual(parsed.commands.map((c) => c.cmd), ['box', 'scale', 'layer'], parsed.errors?.map((e) => e.message).join('; '));
  const compiled = rita.compile(parsed.commands);
  assert.equal(compiled.errors.length, 0, compiled.errors.map((e) => e.message).join('; '));
  const ops = compiled.operations.map((o) => o.operation);
  assert.ok(ops.includes('createScale'), ops.join(', '));
  const layerComp = compiled.scene.components.find((c) => c.name === 'вариант');
  assert.ok(layerComp, 'слой создаёт компонент сцены');
  assert.equal(layerComp.hidden, true);
});
