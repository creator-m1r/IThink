// Прямозубая передача (RitaGear, rs1-28): размеры, окружная сила, контактное и изгибное напряжение.
// Единицы — мм, Н, Н·мм, МПа. Запуск: node --test Rita/tests/rita-gear.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

function solve(input) {
  const code = `
    require 'Rita/brain/competences/engineering/solvers/RitaGear.php';
    $case = json_decode(stream_get_contents(STDIN), true);
    echo json_encode((new RitaGear())->solve($case), JSON_UNESCAPED_UNICODE);`;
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
  m: 2,
  z1: 20,
  z2: 40,
  b: 20,
  T1: 20000,
  E: 210000,
  nu: 0.3,
  limits: { contact: 600, bending: 300 },
};

function formulas(input) {
  const d1 = input.m * input.z1;
  const d2 = input.m * input.z2;
  const ratio = input.z2 / input.z1;
  const force = (2 * input.T1) / d1;
  const nu = input.nu ?? 0.3;
  const form = input.Y ?? 0.35;
  const zh = Math.sqrt(1 / (2 * Math.PI * (1 - nu ** 2)));
  const contact = zh * Math.sqrt((force * (ratio + 1)) / (input.b * d1 * ratio) * input.E);
  const bending = force / (input.b * input.m * form);
  return { d1, d2, ratio, center: (d1 + d2) / 2, force, contact, bending };
}

test('размеры и окружная сила: d1, d2, a, u, Ft', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve(base);
  assert.equal(out.ok, true, out.error);

  close(out.d1, 40, 'd1');
  close(out.d2, 80, 'd2');
  close(out.center, 60, 'a');
  close(out.ratio, 2, 'u');
  close(out.force, 1000, 'Ft');
});

test('контактное и изгибное напряжение по формулам, запас по меньшему', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve(base);
  assert.equal(out.ok, true, out.error);
  const f = formulas(base);

  close(out.contact_stress, f.contact, 'σH');
  close(out.bending_stress, f.bending, 'σF');
  close(out.contact_stress, 262.4216447000325, 'σH по числам задания');
  close(out.bending_stress, 71.42857142857143, 'σF по числам задания');

  const contactSafety = base.limits.contact / f.contact;
  const bendingSafety = base.limits.bending / f.bending;
  close(out.safety, Math.min(contactSafety, bendingSafety), 'n наименьший');
  assert.equal(out.governing, 'contact');
});

test('предел изгиба 100 делает изгиб определяющим', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve({ ...base, limits: { ...base.limits, bending: 100 } });
  assert.equal(out.ok, true, out.error);
  const f = formulas(base);

  close(out.safety, 100 / f.bending, 'n по изгибу');
  assert.equal(out.governing, 'bending');
});

test('коэффициент формы задаётся сценой, по умолчанию 0,35', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve({ ...base, Y: 0.4 });
  assert.equal(out.ok, true, out.error);
  const f = formulas({ ...base, Y: 0.4 });

  close(out.bending_stress, f.bending, 'σF при Y = 0,4');
  close(out.bending_stress, 1000 / (20 * 2 * 0.4), 'σF по числам задания');
});

test('отказы кодом: размеры, число зубьев, пределы, E, nu и Y', { skip: !hasPhp && 'нет php' }, () => {
  for (const [field, value] of [
    ['m', 0], ['m', -2], ['b', 0], ['b', -20], ['T1', 0], ['T1', -20000],
    ['E', 0], ['nu', 1], ['nu', -1], ['Y', 0],
  ]) {
    const out = solve({ ...base, [field]: value });
    assert.equal(out.ok, false, `${field}: ожидали отказ`);
    assert.equal(typeof out.error, 'string');
    assert.ok(out.error.length > 0 && !/[а-яё]/i.test(out.error), `${field}: причина кодом, а не строкой: ${out.error}`);
  }

  for (const teeth of [
    { z1: 7, z2: 40 }, { z1: 20, z2: 7 }, { z1: 0, z2: 40 }, { z1: 20, z2: 0 },
  ]) {
    const out = solve({ ...base, ...teeth });
    assert.equal(out.ok, false, `${JSON.stringify(teeth)}: ожидали отказ`);
    assert.equal(out.error, 'z');
  }

  const noContact = solve({ ...base, limits: { bending: 300 } });
  assert.equal(noContact.ok, false);
  assert.equal(noContact.error, 'limit');

  const noBending = solve({ ...base, limits: { contact: 600 } });
  assert.equal(noBending.ok, false);
  assert.equal(noBending.error, 'limit');
});
