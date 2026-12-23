import test from 'node:test';
import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { loadSnapshot } from '../../Rita/tools/eval.mjs';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
function run(jobs) {
  const source = `require 'server/http/problem-details.php'; require 'Rita/brain/knowledge/registry/RitaAlgorithmCatalog.php';
    $jobs=json_decode(stream_get_contents(STDIN),true,512,JSON_THROW_ON_ERROR); $out=[];
    foreach ($jobs as $j) { try { $out[]=['ok'=>true,'value'=>match($j['op']) {
      'all'=>RitaAlgorithmCatalog::all(), 'get'=>RitaAlgorithmCatalog::get($j['id']),
      'invoke'=>RitaAlgorithmCatalog::invoke($j['id'],$j['args'])}];
    } catch (Throwable $e) { $out[]=['ok'=>false,'type'=>get_class($e),'error'=>$e->getMessage()]; } }
    print json_encode($out,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);`;
  return JSON.parse(execFileSync('php', ['-r', source], { cwd: root, input: JSON.stringify(jobs), encoding: 'utf8' }));
}

test('Каталог описывает реальные обработчики и зависимости', () => {
  const [result] = run([{ op: 'all' }]);
  assert.equal(result.ok, true);
  assert.deepEqual(result.value.filter(x => x.environment === 'php').map(x => x.id), ['rita.expression.evaluate', 'rita.engineer.assess', 'rita.engineer.beam']);
  for (const entry of result.value) {
    assert.match(entry.sourceHash, /^[a-f0-9]{64}$/);
    for (const key of ['purpose', 'location', 'handler', 'version', 'origin', 'inputs', 'output', 'limitations']) assert.ok(entry[key]);
    assert.equal(entry.state, 'registered');
  }
  assert.deepEqual(result.value[1].dependencies, [{ id: result.value[0].id, version: result.value[0].version }]);
});

test('Вызовы через каталог исполняют настоящие алгоритмы и отклоняют неизвестный id', () => {
  const results = run([
    { op: 'invoke', id: 'rita.expression.evaluate', args: { src: 'x*2+1', vars: { x: 3 } } },
    { op: 'invoke', id: 'rita.engineer.beam', args: { input: { spanMm: 1000, widthMm: 100, heightMm: 20, loadN: 1000, material: { E: 200000, yield: 250 } } } },
    { op: 'invoke', id: 'rita.engineer.assess', args: { snapshot: loadSnapshot(), input: { product: 'стол', params: { L: 2400, t: 12 }, improve: true } } },
    { op: 'invoke', id: 'system', args: {} },
    { op: 'get', id: '../RitaEngineer.php' },
  ]);
  assert.equal(results[0].value, 7);
  assert.equal(results[1].value.stressMPa, 37.5);
  assert.equal(results[1].value.deflectionMm, 1.563);
  assert.equal(results[2].value.params.W, 900);
  assert.ok(results[2].value.fixed.some(x => x.id === 'top-sag' && x.to === 37));
  assert.equal(results[2].value.feasible, null);
  for (const result of results.slice(3)) {
    assert.equal(result.ok, false);
    assert.equal(result.type, 'InvalidArgumentException');
    assert.match(result.error, /Неизвестный идентификатор/);
  }
});
