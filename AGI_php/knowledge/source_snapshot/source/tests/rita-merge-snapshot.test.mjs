import test from 'node:test';
import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { readFileSync } from 'node:fs';
import { loadRita } from '../../Rita/js/rita.mjs';

const root = new URL('../..', import.meta.url);
const blocked = 'Этапы переноса сборщика, маршрутов и клиентских модулей не завершены';

test('новый снимок собирается из SQL и загружается настоящим входом ядра', async () => {
  execFileSync('node', ['Rita/tools/build-kb.mjs', '--check'], { cwd: root });
  const snapshot = JSON.parse(readFileSync(new URL('../../Rita/snapshot/kb.json', import.meta.url), 'utf8'));
  assert.equal(snapshot.format, 'rita-kb/1');
  const requests = [];
  const rita = await loadRita({ fetchImpl: async (url) => {
    requests.push(url);
    return url === '/Rita/snapshot/kb.json'
      ? { ok: true, json: async () => snapshot }
      : { ok: false, status: 404 };
  } });
  assert.deepEqual(requests, ['/api/v1/rita/kb', '/Rita/snapshot/kb.json']);
  const result = rita.understand('box name=основание size=200,150,12');
  assert.equal(result.confident, true);
  assert.equal(result.commands[0].cmd, 'box');
  assert.deepEqual(result.compiled.errors, []);
});
