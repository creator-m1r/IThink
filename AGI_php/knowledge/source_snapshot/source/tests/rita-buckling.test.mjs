// Устойчивость стержня (RitaBuckling, rs1-10): критическая сила Эйлера, гибкость, σcr и запас.
// Единицы — мм, Н, МПа. Запуск: node --test Rita/tests/rita-buckling.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

function solve(input) {
  const code = `
    require 'Rita/brain/competences/engineering/solvers/RitaBuckling.php';
    $case = json_decode(stream_get_contents(STDIN), true);
    echo json_encode((new RitaBuckling())->solve($case), JSON_UNESCAPED_UNICODE);`;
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

const base = { L: 1000, E: 210000, I: 200000, A: 2000, N: 50000, yield: 400 };

test('шарнир-шарнир: Pcr, гибкость и запас по формулам', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve({ ...base, end: 'pinned' });
  assert.equal(out.ok, true, out.error);
  const pcr = (Math.PI ** 2 * base.E * base.I) / base.L ** 2;
  const slenderness = (1 * base.L) / Math.sqrt(base.I / base.A);
  close(out.mu, 1, 'μ');
  close(out.pcr, pcr, 'Pcr');
  close(out.slenderness, slenderness, 'λ');
  close(out.critical_stress, pcr / base.A, 'σcr');
  close(out.safety, pcr / base.N, 'n');
  assert.equal(out.yield_limited, false);
});

test('консоль: μ = 2 и Pcr в четыре раза меньше шарнирной', { skip: !hasPhp && 'нет php' }, () => {
  const pinned = solve({ ...base, end: 'pinned' });
  const cantilever = solve({ ...base, end: 'fixed-free' });
  assert.equal(cantilever.ok, true, cantilever.error);
  close(cantilever.mu, 2, 'μ');
  close(cantilever.pcr, pinned.pcr / 4, 'Pcr консоли');
  close(cantilever.slenderness, pinned.slenderness * 2, 'λ консоли');
});

test('σcr > yield: предел текучести и запас по yield/N', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve({ ...base, end: 'pinned', yield: 100 });
  assert.equal(out.ok, true, out.error);
  assert.equal(out.yield_limited, true);
  close(out.safety, 100 / base.N, 'n по yield');
});

test('отказы кодом: размеры, закрепление и сила', { skip: !hasPhp && 'нет php' }, () => {
  for (const [field, value] of [
    ['L', 0], ['E', 0], ['I', -1], ['A', 0], ['end', 'roller'], ['N', 0], ['N', -10],
  ]) {
    const out = solve({ ...base, [field]: value });
    assert.equal(out.ok, false, `${field}: ожидали отказ`);
    assert.equal(typeof out.error, 'string');
    assert.ok(out.error.length > 0 && !/[а-яё]/i.test(out.error), `${field}: причина кодом, а не строкой: ${out.error}`);
  }
});
