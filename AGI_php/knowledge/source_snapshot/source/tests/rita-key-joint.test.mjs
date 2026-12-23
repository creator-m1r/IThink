// Шпоночное соединение (RitaKeyJoint, rs1-29): смятие и срез призматической шпонки по заданным пределам.
// Единицы — мм, Н·мм, Н, МПа. Запуск: node --test Rita/tests/rita-key-joint.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

function solve(input) {
  const code = `
    require 'Rita/brain/competences/engineering/solvers/RitaKeyJoint.php';
    $case = json_decode(stream_get_contents(STDIN), true);
    echo json_encode((new RitaKeyJoint())->solve($case), JSON_UNESCAPED_UNICODE);`;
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

// Предел смятия выше предела среза: запас по срезу 90/τ = 5,4 — наименьший, поэтому governing = shear.
// При меньшем пределе смятия (150) запас 150/σсм = 3 становится наименьшим — проверено ниже.
const base = {
  d: 40,
  b: 12,
  h: 8,
  l: 50,
  T: 200000,
  limits: { bearing: 300, shear: 90 },
};

test('сила, площади и напряжения по формулам', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve(base);
  assert.equal(out.ok, true, out.error);

  const force = (2 * base.T) / base.d;
  const bearingArea = (base.h / 2) * base.l;
  const shearArea = base.b * base.l;

  close(out.force, force, 'F');
  close(out.force, 10000, 'F по числам задания');
  close(bearingArea, 200, 'Aсм');
  close(shearArea, 600, 'Aср');

  close(out.bearing_stress, force / bearingArea, 'σсм');
  close(out.bearing_stress, 50, 'σсм по числам задания');
  close(out.shear_stress, force / shearArea, 'τ');
  close(out.shear_stress, 10000 / 600, 'τ по числам задания');
});

test('запас по срезу 90/τ = 5,4 и governing = shear', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve(base);
  assert.equal(out.ok, true, out.error);

  const shearSafety = base.limits.shear / out.shear_stress;
  const bearingSafety = base.limits.bearing / out.bearing_stress;

  close(shearSafety, 5.4, 'n по срезу');
  close(out.safety, shearSafety, 'n наименьший');
  assert.ok(shearSafety < bearingSafety);
  assert.equal(out.governing, 'shear');
});

test('при пределе среза 300 определяет смятие', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve({ ...base, limits: { bearing: 300, shear: 300 } });
  assert.equal(out.ok, true, out.error);

  const bearingSafety = 300 / out.bearing_stress;
  const shearSafety = 300 / out.shear_stress;
  assert.ok(bearingSafety < shearSafety);
  assert.equal(out.governing, 'bearing');
  close(out.safety, bearingSafety, 'n по смятию');
});

test('малый предел смятия 150 делает смятие определяющим', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve({ ...base, limits: { bearing: 150, shear: 90 } });
  assert.equal(out.ok, true, out.error);

  close(out.safety, 150 / out.bearing_stress, 'n по смятию');
  assert.equal(out.governing, 'bearing');
});

test('отказы кодом: размеры, момент, высота шпонки и пределы', { skip: !hasPhp && 'нет php' }, () => {
  for (const [field, value] of [
    ['d', 0], ['d', -40], ['b', 0], ['b', -12], ['h', 0], ['h', -8],
    ['l', 0], ['l', -50], ['T', 0], ['T', -200000],
  ]) {
    const out = solve({ ...base, [field]: value });
    assert.equal(out.ok, false, `${field}: ожидали отказ`);
    assert.equal(typeof out.error, 'string');
    assert.ok(out.error.length > 0 && !/[а-яё]/i.test(out.error), `${field}: причина кодом, а не строкой: ${out.error}`);
  }

  for (const height of [40, 50]) {
    const out = solve({ ...base, h: height });
    assert.equal(out.ok, false, `h=${height}: шпонка не ниже вала`);
    assert.equal(out.error, 'height');
  }

  const noBearing = solve({ ...base, limits: { shear: 90 } });
  assert.equal(noBearing.ok, false);
  assert.equal(noBearing.error, 'limit');

  const noShear = solve({ ...base, limits: { bearing: 300 } });
  assert.equal(noShear.ok, false);
  assert.equal(noShear.error, 'limit');
});
