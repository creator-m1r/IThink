// Винтовая пружина растяжения-сжатия (RitaSpring, rs1-18): жёсткость, осадка, напряжение Вальа и запас.
// Единицы — мм, Н, МПа. Запуск: node --test Rita/tests/rita-spring.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

function solve(input) {
  const code = `
    require 'Rita/brain/competences/engineering/solvers/RitaSpring.php';
    $case = json_decode(stream_get_contents(STDIN), true);
    echo json_encode((new RitaSpring())->solve($case), JSON_UNESCAPED_UNICODE);`;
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

const base = { d: 2, D: 20, n: 10, G: 80000, F: 100, limits: { shear: 600 } };

test('жёсткость, осадка и индекс по формулам', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve(base);
  assert.equal(out.ok, true, out.error);

  const rate = (base.G * base.d ** 4) / (8 * base.D ** 3 * base.n);
  close(out.rate, 2, 'c');
  close(out.rate, rate, 'c по формуле');
  close(out.deflection, 50, 'f');
  close(out.deflection, base.F / rate, 'f = F/c');
  close(out.index, 10, 'C');
});

test('напряжение с коэффициентом Вальа и запас по пределу', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve(base);
  assert.equal(out.ok, true, out.error);

  const C = base.D / base.d;
  const stress = (8 * base.F * base.D) / (Math.PI * base.d ** 3) * ((4 * C - 1) / (4 * C - 4));

  close(out.stress, stress, 'τ');
  close(out.stress, (8 * 100 * 20) / (Math.PI * 8) * (39 / 36), 'τ по числам задания');
  close(out.safety, 600 / stress, 'n');
});

test('отказы кодом: размеры, витки, индекс и недостающий предел', { skip: !hasPhp && 'нет php' }, () => {
  for (const [field, value] of [
    ['d', 0], ['d', -2], ['D', 0], ['D', -20], ['n', 0], ['G', 0], ['F', 0],
  ]) {
    const out = solve({ ...base, [field]: value });
    assert.equal(out.ok, false, `${field}: ожидали отказ`);
    assert.equal(typeof out.error, 'string');
    assert.ok(out.error.length > 0 && !/[а-яё]/i.test(out.error), `${field}: причина кодом, а не строкой: ${out.error}`);
  }

  const smallIndex = solve({ ...base, d: 6, D: 20 });
  assert.equal(smallIndex.ok, false);
  assert.equal(smallIndex.error, 'index');

  const noLimit = solve({ ...base, limits: {} });
  assert.equal(noLimit.ok, false);
  assert.equal(noLimit.error, 'limit');
});