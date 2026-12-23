// Температурные напряжения стержня (RitaThermal, rs1-23): свободное удлинение и защемление.
// Единицы — мм, Н, МПа. Запуск: node --test Rita/tests/rita-thermal.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

function solve(input) {
  const code = `
    require 'Rita/brain/competences/engineering/solvers/RitaThermal.php';
    $case = json_decode(stream_get_contents(STDIN), true);
    echo json_encode((new RitaThermal())->solve($case), JSON_UNESCAPED_UNICODE);`;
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

const steel = { L: 1000, A: 500, E: 210000, alpha: 1.2e-5, dT: 50 };

test('сталь: нагрев 50 К, свободное удлинение 0,6 мм', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve({ ...steel, fix: 'free' });
  assert.equal(out.ok, true, out.error);
  close(out.elongation, 0.6, 'ΔL');
  close(out.stress, 0, 'σ');
  close(out.force, 0, 'N');
  assert.equal(out.safety, null);
});

test('защемление: σ = −126 МПа, N = −63000 Н, запас 160/126', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve({ ...steel, fix: 'both', limit: 160 });
  assert.equal(out.ok, true, out.error);
  close(out.elongation, 0.6, 'ΔL');
  close(out.stress, -126, 'σ');
  close(out.force, -63000, 'N');
  close(out.safety, 160 / 126, 'n');
});

test('одно закрепление: σ = 0, удлинение свободное', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve({ ...steel, fix: 'one' });
  assert.equal(out.ok, true, out.error);
  close(out.elongation, 0.6, 'ΔL');
  close(out.stress, 0, 'σ');
  close(out.force, 0, 'N');
  assert.equal(out.safety, null);
});

test('dT = 0: всё нулевое, запас null', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve({ ...steel, dT: 0, fix: 'both', limit: 160 });
  assert.equal(out.ok, true, out.error);
  close(out.elongation, 0, 'ΔL');
  close(out.stress, 0, 'σ');
  close(out.force, 0, 'N');
  assert.equal(out.safety, null);
});

test('отказы кодом: размеры, alpha, закрепление и предел', { skip: !hasPhp && 'нет php' }, () => {
  for (const [patch, fix, reason] of [
    [{ L: 0 }, 'free', 'L'],
    [{ L: -1 }, 'free', 'L'],
    [{ A: 0 }, 'free', 'A'],
    [{ E: 0 }, 'free', 'E'],
    [{ alpha: -1e-5 }, 'free', 'alpha'],
    [{}, 'roller', 'fix'],
    [{ limit: 0 }, 'both', 'limit'],
  ]) {
    const out = solve({ ...steel, ...patch, fix });
    assert.equal(out.ok, false, `${reason}: ожидали отказ`);
    assert.equal(typeof out.error, 'string');
    assert.ok(out.error.length > 0 && !/[а-яё]/i.test(out.error), `${reason}: причина кодом: ${out.error}`);
  }
});
