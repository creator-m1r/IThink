// Сварной угловой шов (RitaWeldJoint, rs1-17): срез и изгиб моментом в плоскости шва.
// Единицы — мм, Н, Н·мм, МПа. Запуск: node --test Rita/tests/rita-weld-joint.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

function solve(input) {
  const code = `
    require 'Rita/brain/competences/engineering/solvers/RitaWeldJoint.php';
    $case = json_decode(stream_get_contents(STDIN), true);
    echo json_encode((new RitaWeldJoint())->solve($case), JSON_UNESCAPED_UNICODE);`;
  const r = spawnSync('php', ['-r', code], {
    cwd: root,
    input: JSON.stringify(input),
    encoding: 'utf8',
    maxBuffer: 1 << 24,
  });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  return JSON.parse(r.stdout);
}

function close(actual, expected, message) {
  assert.ok(Math.abs(actual - expected) <= 1e-9, `${message}: получено ${actual}, ждали ${expected}`);
}

const base = {
  leg: 6,
  length: 100,
  F: 30000,
  M: 0,
  planes: 1,
  limits: { shear: 180 },
  count: 1,
};

test('срез: throat 0,7·leg, A и τ по формулам, запас 2,52', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve(base);
  assert.equal(out.ok, true, out.error);

  const throat = 0.7 * base.leg;
  const area = throat * base.length * base.planes * base.count;
  const stress = base.F / area;

  close(out.throat, 4.2, 'throat');
  close(area, 420, 'A');
  close(out.shear_stress, stress, 'τ');
  close(out.bending_stress, 0, 'τм при M=0');
  close(out.total_stress, stress, 'суммарное τ при M=0');
  close(out.safety, 180 / stress, 'запас');
  close(out.safety, 2.52, 'запас 2,52');
});

test('изгиб: W = throat·length²/6 = 7000, τм = 42,857…, суммарное по формуле', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve({ ...base, M: 300000 });
  assert.equal(out.ok, true, out.error);

  const throat = 0.7 * base.leg;
  const sectionModulus = throat * base.length * base.length * base.planes * base.count / 6;
  const shear = base.F / (throat * base.length * base.planes * base.count);
  const bending = 300000 / sectionModulus;

  close(sectionModulus, 7000, 'W');
  close(out.bending_stress, bending, 'τм');
  close(out.total_stress, Math.sqrt(shear * shear + bending * bending), 'суммарное τ');
  close(out.safety, base.limits.shear / out.total_stress, 'запас');
});

test('только момент: при F=0 запас по моменту', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve({ ...base, F: 0, M: 300000 });
  assert.equal(out.ok, true, out.error);

  const bending = 300000 / 7000;
  close(out.shear_stress, 0, 'τ при F=0');
  close(out.bending_stress, bending, 'τм');
  close(out.total_stress, bending, 'суммарное τ');
  close(out.safety, 180 / bending, 'запас по моменту');
});

test('отказы кодом: размеры, плоскости, нагрузка и недостающий предел', { skip: !hasPhp && 'нет php' }, () => {
  for (const [field, value] of [
    ['leg', 0], ['leg', -1], ['length', 0], ['length', -1], ['count', 0], ['count', -1],
    ['planes', 0], ['planes', 3],
  ]) {
    const out = solve({ ...base, [field]: value });
    assert.equal(out.ok, false, `${field}=${value}: ожидали отказ`);
    assert.equal(typeof out.error, 'string');
    assert.ok(out.error.length > 0 && !/[а-яё]/i.test(out.error), `${field}: причина кодом, а не строкой: ${out.error}`);
  }

  const noLoad = solve({ ...base, F: 0, M: 0 });
  assert.equal(noLoad.ok, false);
  assert.equal(noLoad.error, 'load');

  const noLimit = solve({ ...base, limits: {} });
  assert.equal(noLimit.ok, false);
  assert.equal(noLimit.error, 'limit');
});
