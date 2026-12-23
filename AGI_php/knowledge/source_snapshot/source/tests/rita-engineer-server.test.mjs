// Инженерный PHP проверяется независимо: общая SQL-база/JS, аналитический эталон и ошибочные знания.
import test from 'node:test';
import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { createRita } from '../../Rita/js/rita.mjs';
import { resolveProduct, evalExpr } from '../../Rita/js/rita-engineer.mjs';
import { simplySupportedBeam } from '../../Rita/js/rita-engineering.mjs';
import { FEA_MATERIALS } from '../../src/fea/materials.js';
import { loadSnapshot } from '../../Rita/tools/eval.mjs';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
const snapshot = loadSnapshot();
function php(jobs, kb = snapshot) {
  const source = `require 'server/http/problem-details.php'; require 'Rita/brain/competences/engineering/RitaEngineer.php';
    $in=json_decode(stream_get_contents(STDIN),true,512,JSON_THROW_ON_ERROR); $e=new RitaEngineer($in['kb']); $out=[];
    foreach($in['jobs'] as $j) { try { $out[]= ['ok'=>true,'result'=>match($j['kind']??'product') {
      'expr'=>RitaExpression::evaluate($j['src'],$j['vars']??[]), 'beam'=>RitaEngineer::beam($j['in']), default=>$e->assess($j['in'])
    }]; } catch(Throwable $x) { $out[]=['ok'=>false,'error'=>$x->getMessage()]; } }
    print json_encode($out,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);`;
  return JSON.parse(execFileSync('php', ['-r', source], { cwd: root, input: JSON.stringify({ kb, jobs }), maxBuffer: 10 * 1024 * 1024, encoding: 'utf8' }));
}

test('PHP: пропорции всех изделий и наследование совпадают с общим JavaScript', () => {
  const rita = createRita(snapshot);
  const jobs = snapshot.tables.product.map((p) => ({ in: { product: p.name } }));
  const results = php(jobs);
  for (let i = 0; i < jobs.length; i++) {
    const name = jobs[i].in.product, result = results[i];
    assert.equal(result.ok, true, `${name}: ${result.error}`);
    const p = resolveProduct(name, rita.kb), expected = {};
    for (const [k, e] of p.defaults) expected[k] = evalExpr(e, expected);
    assert.deepEqual(result.result.params, expected, name);
    assert.deepEqual(result.result.chain, p.chain, name);
  }
});

test('PHP: исправляет прогиб, объясняет зависимости и оставляет исходный запрос неизменным', () => {
  const input = { product: 'стол', params: { L: 2400, t: 12 } };
  const [before, after, repeat] = php([{ in: input }, { in: { ...input, improve: true } }, { in: input }]).map((x) => x.result);
  assert.ok(before.checks.some((x) => x.id === 'top-sag'));
  assert.equal(before.params.W, 900);
  assert.deepEqual(before.sources.W.dependsOn, ['L']);
  assert.equal(before.sources.t.from, 'запрос');
  assert.ok(after.fixed.some((x) => x.id === 'top-sag' && x.from === 12 && x.to === 37));
  assert.equal(after.sources.t.from, 'правило');
  assert.equal(after.checks.some((x) => x.id === 'top-sag'), false);
  assert.ok(after.graph.edges.some((x) => x.from === 'param:L' && x.to === 'param:W' && x.kind === 'derives'));
  assert.deepEqual(before, repeat);
  assert.equal(after.feasible, null, 'правила не заменяют расчёт всей конструкции');
  const rita = createRita(snapshot);
  const local = rita.product('Стол', { over: input.params, improve: true });
  assert.deepEqual(after.params, local.params);
  assert.deepEqual(after.checks.map((x) => x.id), local.checks.map((x) => x.id));
});

test('PHP: арифметика базы, градусы и таблицы; код и неопределённые результаты отклоняются', () => {
  const expressions = ['-7/2+max(1,2)*3', 'round(-1.5)', 'sin(30)+cos(60)', 'ifz(0,4)+step(-1)', 'tab(15,10,100,20,200)', 'sqrt(9)+pi'];
  const results = php(expressions.map((src) => ({ kind: 'expr', src })));
  results.forEach((r, i) => { assert.equal(r.ok, true); assert.ok(Math.abs(r.result - evalExpr(expressions[i], {})) < 1e-10); });
  const bad = ['1/0', 'sqrt(-1)', 'missing+1', 'system(1)', '1;phpinfo()', 'sin(1,2)', 'tab(1,2,4,2,6)', '('.repeat(70) + '1' + ')'.repeat(70), '1'.repeat(5000)];
  for (const r of php(bad.map((src) => ({ kind: 'expr', src })))) assert.equal(r.ok, false);
});

test('PHP: неизвестное изделие задаёт вопрос; неверные входы и цикл наследования отклоняются', () => {
  const [unknown, ...bad] = php([
    { in: { product: 'неведомый прибор' } },
    ...[{ product: [] }, { product: 'стол', params: { t: '25' } }, { product: 'стол', params: { L: true } },
      { product: 'стол', params: { arbitrary: 10 } }, { product: 'стол', params: { L: 1e10 } }, { product: 'стол', improve: 'yes' }].map((input) => ({ in: input })),
  ]);
  assert.equal(unknown.result.status, 'unknown-product');
  assert.equal(unknown.result.questions[0].kind, 'unknown_product');
  bad.forEach((r) => assert.equal(r.ok, false));
  const kb = structuredClone(snapshot);
  kb.tables.product_kind.find((x) => x.name === 'стол').base = 'стол';
  assert.equal(php([{ in: { product: 'стол' } }], kb)[0].ok, false);
});

test('PHP: непроверяемое правило не превращается в положительное заключение', () => {
  const kb = structuredClone(snapshot);
  kb.tables.rule.push({ id: 'missing-data', scope: 'стол', cond: 'unknown_load/2', msg_ru: 'нагрузка', level: 'warn' });
  const r = php([{ in: { product: 'стол' } }], kb)[0].result;
  assert.equal(r.status, 'unverified');
  assert.ok(r.unverified.some((x) => x.id === 'missing-data' && /unknown_load/.test(x.reason)));
  assert.equal(r.feasible, null);
});

test('PHP: конфликтующее улучшение ограничено четырьмя проходами, ошибки исправления сохраняются', () => {
  const kb = structuredClone(snapshot);
  kb.tables.rule = [
    { id: 'endless', scope: 'стол', cond: '1', msg_ru: 'нужно выше', level: 'warn' },
    { id: 'bad-fix', scope: 'стол', cond: '1', msg_ru: 'нет данных', level: 'warn' },
  ];
  kb.tables.rule_fix = [{ id: 'endless', sets: 'H=H+1' }, { id: 'bad-fix', sets: 't=1/0' }];
  const r = php([{ in: { product: 'стол', improve: true } }], kb)[0].result;
  assert.equal(r.fixed.length, 4);
  assert.equal(r.params.H, 754);
  assert.equal(r.status, 'unverified');
  assert.ok(r.unverified.some((x) => x.id === 'bad-fix'));
  assert.equal(r.graph.nodes.filter((x) => x.kind === 'fix').length, 4);
});

test('PHP: балка — эталон 37,5 МПа, согласованность с JS, отказ при прогибе, нулевая нагрузка', () => {
  const input = { spanMm: 1000, widthMm: 100, heightMm: 20, loadN: 1000, material: FEA_MATERIALS.steel3 };
  const inputs = [input, { ...input, spanMm: 2400, widthMm: 700, loadN: 9806.65 }, { ...input, loadN: 0 }];
  const results = php(inputs.map((input) => ({ kind: 'beam', in: input })));
  assert.equal(results[0].result.stressMPa, 37.5);
  results.forEach((r, i) => {
    assert.equal(r.ok, true, r.error);
    const { status, ...beam } = r.result;
    assert.deepEqual(beam, simplySupportedBeam(inputs[i]));
    assert.equal(status, beam.feasible ? 'pass' : 'fail');
  });
  assert.equal(results[1].result.status, 'fail');
  assert.equal(results[2].result.safetyFactorActual, null);
  for (const r of php([
    { ...input, spanMm: 0 }, { ...input, heightMm: -1 }, { ...input, loadN: '1000' }, { ...input, material: {} },
    { ...input, heightMm: 1e-200 }, { ...input, safetyFactor: false }, { ...input, loadN: -1 },
  ].map((input) => ({ kind: 'beam', in: input })))) assert.equal(r.ok, false);
});
