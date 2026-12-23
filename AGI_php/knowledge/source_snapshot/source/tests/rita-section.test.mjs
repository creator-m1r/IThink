// Геометрические характеристики сечений (RitaSection, rs1-11): A, I, W и полярный момент.
// Единицы — мм. Запуск: node --test Rita/tests/rita-section.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

function solve(input) {
  const code = `
    require 'Rita/brain/competences/engineering/solvers/RitaSection.php';
    $section = json_decode(stream_get_contents(STDIN), true);
    echo json_encode((new RitaSection())->of($section), JSON_UNESCAPED_UNICODE);`;
  const r = spawnSync('php', ['-r', code], {
    cwd: root,
    input: JSON.stringify(input),
    encoding: 'utf8',
    maxBuffer: 1 << 24,
  });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  return JSON.parse(r.stdout);
}

function close(actual, expected, tol, message) {
  assert.ok(Math.abs(actual - expected) <= tol, `${message}: получено ${actual}, ждали ${expected}`);
}

test('прямоугольник 100×200: A, Iy и Wy по формулам', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve({ shape: 'rect', b: 100, h: 200 });
  assert.equal(out.ok, true, out.error);
  const tol = 1e-6;
  close(out.area, 20000, tol, 'A');
  close(out.iy, (100 * 200 ** 3) / 12, tol, 'Iy');
  close(out.iz, (200 * 100 ** 3) / 12, tol, 'Iz');
  close(out.wy, (100 * 200 ** 2) / 6, tol, 'Wy');
  close(out.wz, (200 * 100 ** 2) / 6, tol, 'Wz');
  assert.equal(out.iy_torsion, null);
});

test('круг d=30: сверка с π', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve({ shape: 'circle', d: 30 });
  assert.equal(out.ok, true, out.error);
  const tol = 1e-9;
  close(out.area, (Math.PI * 30 ** 2) / 4, tol, 'A');
  close(out.iy, (Math.PI * 30 ** 4) / 64, tol, 'Iy');
  close(out.iz, out.iy, tol, 'Iz');
  close(out.wy, (Math.PI * 30 ** 3) / 32, tol, 'Wy');
  close(out.wz, out.wy, tol, 'Wz');
  close(out.iy_torsion, (Math.PI * 30 ** 4) / 32, tol, 'Ip');
});

test('кольцо 60/40: I по формуле и полярный вдвое больше', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve({ shape: 'ring', d: 60, di: 40 });
  assert.equal(out.ok, true, out.error);
  const tol = 1e-9;
  const inertia = (Math.PI * (60 ** 4 - 40 ** 4)) / 64;
  close(out.iy, inertia, tol, 'Iy');
  close(out.iz, inertia, tol, 'Iz');
  close(out.iy_torsion, 2 * inertia, tol, 'Ip');
});

test('двутавр 200×100×7×11: формулы и площадь', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve({ shape: 'ibeam', h: 200, b: 100, tw: 7, tf: 11 });
  assert.equal(out.ok, true, out.error);
  const tol = 1e-9;
  const area = 2 * 100 * 11 + 178 * 7;
  const iy = (100 * 200 ** 3 - (100 - 7) * (200 - 2 * 11) ** 3) / 12;
  const iz = (2 * 11 * 100 ** 3 + (200 - 2 * 11) * 7 ** 3) / 12;
  close(out.area, area, tol, 'A');
  close(out.area, 3446, tol, 'A числом');
  close(out.iy, iy, tol, 'Iy');
  close(out.iz, iz, tol, 'Iz');
  close(out.wy, (2 * iy) / 200, tol, 'Wy');
  close(out.wz, (2 * iz) / 100, tol, 'Wz');
  assert.equal(out.iy_torsion, null);
});

test('отказы кодом: форма, размеры, кольцо и двутавр', { skip: !hasPhp && 'нет php' }, () => {
  for (const section of [
    { shape: 'triangle' },
    { shape: 'rect', b: 0, h: 200 },
    { shape: 'rect', b: 100, h: -1 },
    { shape: 'circle', d: 0 },
    { shape: 'ring', d: 60, di: 60 },
    { shape: 'ring', d: 60, di: 70 },
    { shape: 'ibeam', h: 200, b: 100, tw: 7, tf: 100 },
    { shape: 'ibeam', h: 200, b: 100, tw: 120, tf: 11 },
  ]) {
    const out = solve(section);
    assert.equal(out.ok, false, `${section.shape}: ожидали отказ`);
    assert.equal(typeof out.error, 'string');
    assert.ok(out.error.length > 0 && !/[а-яё]/i.test(out.error), `${section.shape}: причина кодом, а не строкой: ${out.error}`);
  }
});
