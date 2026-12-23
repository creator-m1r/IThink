// Болтовое соединение (RitaBoltJoint, rs1-13): срез, смятие и растяжение по заданным пределам.
// Единицы — мм, Н, МПа. Запуск: node --test Rita/tests/rita-bolt-joint.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

function solve(input) {
  const code = `
    require 'Rita/brain/competences/engineering/solvers/RitaBoltJoint.php';
    $case = json_decode(stream_get_contents(STDIN), true);
    echo json_encode((new RitaBoltJoint())->solve($case), JSON_UNESCAPED_UNICODE);`;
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
  d: 12,
  area: 84.3,
  planes: 2,
  t: 10,
  F: 50000,
  kind: 'shear',
  limits: { shear: 150, bearing: 360, tension: 160 },
  count: 2,
};

test('срез: τ и σb по формулам, запас по наименьшему — срезу', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve(base);
  assert.equal(out.ok, true, out.error);

  const shear = base.F / (base.area * base.planes * base.count);
  const bearing = base.F / (base.d * base.t * base.count);

  close(out.shear_stress, shear, 'τ');
  close(out.bearing_stress, bearing, 'σb');
  assert.equal(out.tension_stress, null);
  close(out.safety, base.limits.shear / shear, 'n по срезу');
  assert.equal(out.governing, 'shear');

  const limit = base.limits.shear / out.shear_stress;
  assert.ok(Math.abs(out.safety - limit) <= 1e-9);
});

test('смятие: предел смятия 200 делает его определяющим', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve({ ...base, limits: { ...base.limits, bearing: 200 } });
  assert.equal(out.ok, true, out.error);
  assert.equal(out.governing, 'bearing');
  close(out.safety, 200 / out.bearing_stress, 'n по смятию');
});

test('растяжение: σ = F/(area·count) и запас по растяжению', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve({ ...base, kind: 'tension', F: 20000 });
  assert.equal(out.ok, true, out.error);

  const stress = 20000 / (base.area * base.count);
  assert.equal(out.shear_stress, null);
  assert.equal(out.bearing_stress, null);
  close(out.tension_stress, stress, 'σ');
  close(out.safety, base.limits.tension / stress, 'n по растяжению');
  assert.equal(out.governing, 'tension');
});

test('отказы кодом: размеры, плоскости, вид и недостающий предел', { skip: !hasPhp && 'нет php' }, () => {
  for (const [field, value] of [
    ['d', 0], ['area', -1], ['t', 0], ['count', 0], ['planes', 3], ['planes', 0], ['kind', 'bending'],
  ]) {
    const out = solve({ ...base, [field]: value });
    assert.equal(out.ok, false, `${field}: ожидали отказ`);
    assert.equal(typeof out.error, 'string');
    assert.ok(out.error.length > 0 && !/[а-яё]/i.test(out.error), `${field}: причина кодом, а не строкой: ${out.error}`);
  }

  const noShear = solve({ ...base, limits: { bearing: 360 } });
  assert.equal(noShear.ok, false);
  assert.equal(noShear.error, 'limit');

  const noBearing = solve({ ...base, limits: { shear: 150 } });
  assert.equal(noBearing.ok, false);
  assert.equal(noBearing.error, 'limit');

  const noTension = solve({ ...base, kind: 'tension', limits: { shear: 150, bearing: 360 } });
  assert.equal(noTension.ok, false);
  assert.equal(noTension.error, 'limit');
});
