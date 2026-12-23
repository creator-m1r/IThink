// Балка на упругом основании (RitaBeamSolver, rs1-16): МКР EI·y'''' + k·y = q, прогиб и момент по длине.
// Единицы — мм, Н, МПа, Н/мм². Запуск: node --test Rita/tests/rita-beam-solver.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

function solve(scene) {
  const code = `
    require 'Rita/brain/competences/engineering/solvers/RitaBeamSolver.php';
    $scene = json_decode(stream_get_contents(STDIN), true);
    echo json_encode((new RitaBeamSolver())->solve($scene), JSON_UNESCAPED_UNICODE);`;
  const r = spawnSync('php', ['-r', code], {
    cwd: root,
    input: JSON.stringify(scene),
    encoding: 'utf8',
    maxBuffer: 1 << 24,
  });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  return JSON.parse(r.stdout);
}

const E = 210000;

test('бесконечная балка: прогиб P·β/(2k) и момент P/(4β) в центре сходятся с формулой', {
  skip: !hasPhp && 'нет php',
}, () => {
  const I = 1e7;
  const k = 0.01;
  const P = 1000;
  const beta = (k / (4 * E * I)) ** 0.25;
  const L = 100 / beta;
  const steps = 1001;
  const out = solve({ L, E, I, k, steps, end: 'pinned', loads: [{ x: L / 2, P }] });
  assert.equal(out.ok, true, out.error);
  assert.equal(out.y.length, steps);

  const middle = Math.round((steps - 1) / 2);
  const expectedY = (P * beta) / (2 * k);
  const expectedM = P / (4 * beta);
  const y = out.y[middle];
  assert.ok(Math.abs(y - expectedY) <= expectedY * 0.02,
    `прогиб в центре ${y}, ждали ${expectedY}`);
  assert.ok(Math.abs(out.max_moment - expectedM) <= expectedM * 0.02,
    `момент в центре ${out.max_moment}, ждали ${expectedM}`);
  assert.ok(Math.abs(out.max_deflection - expectedY) <= expectedY * 0.02,
    `наибольший прогиб ${out.max_deflection}, ждали ${expectedY}`);
});

test('консоль под концевой силой без основания: прогиб F·L³/(3·E·I)', {
  skip: !hasPhp && 'нет php',
}, () => {
  const I = 1e7;
  const k = 1e-9;
  const L = 1000;
  const P = 1000;
  const steps = 1001;
  const out = solve({ L, E, I, k, steps, end: 'cantilever', loads: [{ x: L, P }] });
  assert.equal(out.ok, true, out.error);

  const expected = (P * L ** 3) / (3 * E * I);
  const tip = out.y[steps - 1];
  assert.ok(Math.abs(tip - expected) <= expected * 0.05,
    `прогиб конца ${tip}, ждали ${expected}`);
  assert.ok(Math.abs(out.max_deflection - expected) <= expected * 0.05,
    `наибольший прогиб ${out.max_deflection}, ждали ${expected}`);
});

test('отказы кодом: размеры, шаг, нагрузка вне балки и закрепление', {
  skip: !hasPhp && 'нет php',
}, () => {
  const base = { L: 1000, E, I: 1e7, k: 0.01, steps: 101, end: 'pinned', loads: [] };
  const cases = [
    ['L', 0],
    ['E', 0],
    ['I', -1],
    ['k', 0],
    ['steps', 4],
    ['end', 'roller'],
  ];
  for (const [field, value] of cases) {
    const out = solve({ ...base, [field]: value });
    assert.equal(out.ok, false, `${field}: ожидали отказ`);
    assert.equal(typeof out.error, 'string');
    assert.ok(out.error.length > 0 && !/[а-яё]/i.test(out.error), `${field}: причина кодом: ${out.error}`);
  }
  const outside = solve({ ...base, loads: [{ x: base.L + 1, P: 100 }] });
  assert.equal(outside.ok, false);
  assert.equal(typeof outside.error, 'string');
  assert.ok(outside.error.length > 0 && !/[а-яё]/i.test(outside.error), `нагрузка вне балки: ${outside.error}`);
});
