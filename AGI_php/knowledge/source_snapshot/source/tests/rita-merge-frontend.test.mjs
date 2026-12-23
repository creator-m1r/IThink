import test from 'node:test';
import assert from 'node:assert/strict';
import { readFile } from 'node:fs/promises';

const blocked = 'Этапы переноса модулей, снимка и серверных маршрутов не выполнены; согласованный переход ещё не проведён.';

test('фасад Риты загружает снимок с нового API и резервного пути', async () => {
  const { createRita, loadRita, RITA_SNAPSHOT_URLS } = await import('../../Rita/js/rita.mjs');
  assert.deepEqual(RITA_SNAPSHOT_URLS, ['/api/v1/rita/kb', '/Rita/snapshot/kb.json']);
  const snapshot = JSON.parse(await readFile(new URL('../../Rita/snapshot/kb.json', import.meta.url), 'utf8'));
  assert.equal(snapshot.format, 'rita-kb/1');
  assert.equal(typeof createRita(snapshot).understand, 'function');
  const calls = [];
  const rita = await loadRita({ fetchImpl: async (url) => {
    calls.push(url);
    return url === RITA_SNAPSHOT_URLS[0]
      ? { ok: false, status: 503 }
      : { ok: true, json: async () => snapshot };
  } });
  assert.deepEqual(calls, RITA_SNAPSHOT_URLS);
  assert.equal(typeof rita.understand, 'function');
});

test('редактор подключает новый фасад и новые имена MCP', async () => {
  const editor = await readFile(new URL('../../assets/js/mir-ai-cad.mjs', import.meta.url), 'utf8');
  const mcp = await readFile(new URL('../../assets/js/cad/cad-mcp.mjs', import.meta.url), 'utf8');
  assert.ok(/import\s*\{\s*loadRita\s*\}\s*from\s*['"]\.\.\/\.\.\/Rita\/js\/rita\.mjs['"]/.test(editor), 'редактор не импортирует новый фасад');
  assert.ok(/loadRita\s*\(/.test(editor), 'редактор не вызывает новый загрузчик');
  for (const name of ['cad_rita_mode', 'cad_rita_reason', 'cad_rita_teach', 'cad_rita_task']) {
    assert.ok(new RegExp(`name: ['"]${name}['"]`).test(mcp), `не зарегистрирован ${name}`);
    assert.ok(new RegExp(`async ${name}\\(`).test(mcp), `нет обработчика ${name}`);
  }
});
