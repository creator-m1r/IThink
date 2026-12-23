import test from 'node:test';
import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { readFileSync } from 'node:fs';
import { createHash } from 'node:crypto';
import * as engineering from '../../Rita/js/rita-engineering.mjs';
import { scoreVariant } from '../../Rita/js/rita-decide.mjs';
import { createDocument, createPanel, waitFor } from './fake-admin-dom.mjs';

test('Клиентский каталог соответствует экспортам, исходникам и пути оценки варианта', () => {
  const code = `require 'server/http/problem-details.php'; require 'Rita/brain/knowledge/registry/RitaAlgorithmCatalog.php';
    $entries=RitaAlgorithmCatalog::all(); try { RitaAlgorithmCatalog::invoke('rita.client.engineering.beam', []); $error=false; } catch (InvalidArgumentException $e) { $error=true; }
    print json_encode(['entries'=>$entries,'error'=>$error]);`;
  const result = JSON.parse(execFileSync('php', ['-r', code], { cwd: new URL('../..', import.meta.url), encoding: 'utf8' }));
  const entries = result.entries.filter((e) => e.environment === 'javascript');
  assert.deepEqual(entries.map((e) => [e.id, e.handler]), [
    ['rita.client.engineering.beam', 'simplySupportedBeam'],
    ['rita.client.engineering.product-load', 'assessProductLoad'],
  ]);
  for (const entry of entries) {
    assert.equal(typeof engineering[entry.handler], 'function');
    assert.equal(entry.sourceHash, createHash('sha256').update(readFileSync(new URL(`../../${entry.location}`, import.meta.url))).digest('hex'));
    assert.equal(entry.callSite, 'Rita/js/rita-decide.mjs:scoreVariant');
    assert.equal(entry.state, 'registered');
  }
  assert.deepEqual(entries[1].dependencies, [{ id: entries[0].id, version: '1' }]);
  assert.equal(result.error, true);
  const beam = { spanMm: 1000, widthMm: 100, heightMm: 20, loadN: 1000, material: { E: 200000, yield: 250 } };
  assert.equal(scoreVariant({ beam }).structural.stressMPa, 37.5);
  assert.equal(scoreVariant({ beam }).structural.deflectionMm, 1.563);
  assert.equal(scoreVariant({}, { text: 'сталь нагрузка 100 кг', product: { name: 'стол', params: { L: 1000, W: 100, t: 20 } } }).structural.loadKg, 100);
});

test('Административная страница отображает клиентский алгоритм из ответа сервера', async () => {
  const doc = createDocument();
  const { panel, container } = createPanel(doc);
  doc.nodes.admAlgorithms = container;
  const previousDocument = globalThis.document, previousFetch = globalThis.fetch;
  try {
    globalThis.document = doc;
    globalThis.fetch = async (url) => {
      if (url === '/api/v1/rita/algorithms') {
        return { ok: true, status: 200, json: async () => ({ items: [{ id: 'rita.client.engineering.beam', purpose: 'Расчёт', environment: 'javascript', origin: 'Общий исходный код клиента', version: '1', state: 'registered', location: 'Rita/js/rita-engineering.mjs', handler: 'simplySupportedBeam', callSite: 'Rita/js/rita-decide.mjs:scoreVariant', dependencies: [], sourceHash: 'abc' }] }) };
      }
      if (url === '/api/v1/rita/settings') return { ok: true, status: 200, json: async () => ({ items: [] }) };
      assert.equal(url, '/api/v1/rita/algorithms/rita.client.engineering.beam/active');
      return { ok: true, status: 200, json: async () => ({ algorithmId: 'rita.client.engineering.beam', active: true, compatible: true, version: '2', generation: 3 }) };
    };
    await import('../../Rita/js/admin-algorithms.mjs?client-catalog=1');
    await waitFor(() => container.querySelectorAll('.adm-catalog__item').length === 1, 'список клиентского алгоритма');
    const item = container.querySelectorAll('.adm-catalog__item')[0];
    assert.match(item.textContent, /rita\.client\.engineering\.beam/);
    assert.match(item.textContent, /JavaScript \(клиент\)/);
    assert.match(item.textContent, /simplySupportedBeam/);
    assert.match(item.textContent, /активная версия: 2 \(поколение 3, совместима\)/);
    assert.equal(panel.hidden, false);
    assert.match(readFileSync(new URL('../../web/admin.html', import.meta.url), 'utf8'), /Rita\/js\/admin-algorithms\.mjs/);
  } finally {
    globalThis.document = previousDocument;
    globalThis.fetch = previousFetch;
  }
});
