// Собственная частота балки (RitaBeamMode, rs1-25): первая частота изгибных колебаний по Рэлею.
// Единицы — мм, МПа, кг/мм³. Запуск: node --test Rita/tests/rita-beam-mode.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

function solve(input) {
  const code = `
    require 'Rita/brain/competences/engineering/solvers/RitaBeamMode.php';
    $case = json_decode(stream_get_contents(STDIN), true);
    echo json_encode((new RitaBeamMode())->solve($case), JSON_UNESCAPED_UNICODE);`;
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

const base = { L: 1000, E: 210000, I: 200000, A: 2000, rho: 7.85e-6 };

function rayleigh(lambda, b) {
  return (lambda ** 2 / (2 * Math.PI * b.L ** 2)) * Math.sqrt((1000 * b.E * b.I) / (b.rho * b.A));
}

test('стальная балка шарнир-шарнир: f1 по Рэлею с λ = π', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve({ ...base, end: 'pinned' });
  assert.equal(out.ok, true, out.error);
  close(out.lambda, Math.PI, 'λ');
  const expected = rayleigh(Math.PI, base);
  close(out.frequency, expected, 'f1');
  close(out.omega, 2 * Math.PI * expected, 'ω');
});

test('консоль: λ = 1,8751', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve({ ...base, end: 'fixed-free' });
  assert.equal(out.ok, true, out.error);
  close(out.lambda, 1.8751, 'λ консоли');
});

test('отношение частот шарнир/консоль = (π/1,8751)²', { skip: !hasPhp && 'нет php' }, () => {
  const pinned = solve({ ...base, end: 'pinned' });
  const cantilever = solve({ ...base, end: 'fixed-free' });
  assert.equal(pinned.ok, true, pinned.error);
  assert.equal(cantilever.ok, true, cantilever.error);
  close(pinned.frequency / cantilever.frequency, (Math.PI / 1.8751) ** 2, 'f(шарнир)/f(консоль)');
});

test('защемлённая-защемлённая: λ = 4,7300 и частота выше шарнирной', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve({ ...base, end: 'fixed-fixed' });
  assert.equal(out.ok, true, out.error);
  close(out.lambda, 4.73, 'λ');
  close(out.frequency, rayleigh(4.73, base), 'f1');
});

test('отказы кодом: размеры, плотность и закрепление', { skip: !hasPhp && 'нет php' }, () => {
  for (const [field, value] of [
    ['L', 0], ['E', -1], ['I', 0], ['A', 0], ['rho', 0], ['end', 'roller'],
  ]) {
    const out = solve({ ...base, [field]: value });
    assert.equal(out.ok, false, `${field}: ожидали отказ`);
    assert.equal(typeof out.error, 'string');
    assert.ok(out.error.length > 0 && !/[а-яё]/i.test(out.error), `${field}: причина кодом, а не строкой: ${out.error}`);
  }
});
