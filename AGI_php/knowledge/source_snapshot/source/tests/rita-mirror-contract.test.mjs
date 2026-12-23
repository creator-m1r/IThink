import { test } from 'node:test';
import assert from 'node:assert/strict';
import { createHash } from 'node:crypto';

const digest = bytes => `sha256:${createHash('sha256').update(bytes).digest('hex')}`;
const token = x => typeof x === 'string' && /^[A-Za-z0-9._-]{1,128}$/.test(x) && x !== '.' && x !== '..';
const decimal = x => typeof x === 'string' && /^(0|[1-9][0-9]{0,19})$/.test(x);
const hash = x => typeof x === 'string' && /^sha256:[0-9a-f]{64}$/.test(x);
const keys = (x, expected) => x && typeof x === 'object' && !Array.isArray(x) &&
  Object.keys(x).sort().join(',') === expected.slice().sort().join(',');

// Эталон только для тестовых примеров договора, не производственный валидатор.
function valid(m, payloads) {
  if (!keys(m, ['schemaVersion', 'source', 'revision', 'timestamp', 'hash', 'objects', 'status']) ||
      m.schemaVersion !== 'rita-mirror/1' || !keys(m.source, ['id', 'scope', 'version']) ||
      !token(m.source.id) || !token(m.source.version) ||
      !['server-memory', 'desktop-memory', 'context-memory', 'knowledge', 'algorithms'].includes(m.source.scope) ||
      !keys(m.revision, ['epoch', 'sequence']) || !token(m.revision.epoch) || !decimal(m.revision.sequence) ||
      typeof m.timestamp !== 'string' || !/^\d{4}-\d\d-\d\dT\d\d:\d\d:\d\d\.\d{3}Z$/.test(m.timestamp) ||
      !Number.isFinite(Date.parse(m.timestamp)) || new Date(m.timestamp).toISOString() !== m.timestamp ||
      !hash(m.hash) || !['complete', 'partial', 'failed'].includes(m.status) ||
      !Array.isArray(m.objects) || !m.objects.length) return false;
  let previous = '';
  for (const o of m.objects) {
    if (!keys(o, ['id', 'size', 'hash']) || !token(o.id) || o.id <= previous || !decimal(o.size) || !hash(o.hash)) return false;
    previous = o.id;
    if (payloads && (!Object.hasOwn(payloads, o.id) || String(payloads[o.id].length) !== o.size || digest(payloads[o.id]) !== o.hash)) return false;
  }
  return digest(m.objects.map(o => `${o.id} ${o.size} ${o.hash}\n`).join('')) === m.hash;
}

const sample = Buffer.from('abc');
const object = { id: 'sample', size: '3', hash: 'sha256:ba7816bf8f01cfea414140de5dae2223b00361a396177a9cb410ff61f20015ad' };
const manifest = {
  schemaVersion: 'rita-mirror/1', source: { id: 'test-source', scope: 'knowledge', version: 'v1' },
  revision: { epoch: 'epoch-1', sequence: '42' }, timestamp: '2026-10-28T12:00:00.000Z',
  hash: 'sha256:83af0bfb0b1524b757b407648ee347a81b62236701446592610e1615195b70b7', objects: [object], status: 'complete'
};

test('пример содержит известный SHA-256 и соответствует договору', () => {
  assert.equal(digest(sample), object.hash);
  assert.equal(valid(manifest, { sample }), true);
  assert.equal(valid({ ...manifest, status: 'partial' }), true);
});

test('повреждение, неоднозначный состав и недопустимые поля отклоняются', () => {
  assert.equal(valid(manifest, { sample: Buffer.from('abd') }), false);
  assert.equal(valid({ ...manifest, hash: object.hash }), false);
  assert.equal(valid({ ...manifest, objects: [object, object] }), false);
  assert.equal(valid({ ...manifest, objects: [] }), false);
  assert.equal(valid({ ...manifest, revision: { epoch: 'epoch-1', sequence: '042' } }), false);
  assert.equal(valid({ ...manifest, timestamp: '2026-02-30T12:00:00.000Z' }), false);
  assert.equal(valid({ ...manifest, source: { ...manifest.source, id: '../secret' } }), false);
  assert.equal(valid({ ...manifest, secret: 'password' }), false);
  assert.equal(valid({ ...manifest, schemaVersion: 'rita-mirror/2' }), false);
});
