// Размерная цепь 1D методом максимума-минимума (RitaToleranceChain, rs1-6): замыкающее звено, допуск и
// проверка пределов зазора. Единицы — мм. Запуск:
// node --test Rita/tests/rita-tolerance-chain.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

function solve(chain) {
  const code = `
    require 'Rita/brain/competences/engineering/solvers/RitaToleranceChain.php';
    $chain = json_decode(stream_get_contents(STDIN), true);
    echo json_encode((new RitaToleranceChain())->solve($chain), JSON_UNESCAPED_UNICODE);`;
  const r = spawnSync('php', ['-r', code], {
    cwd: root,
    input: JSON.stringify(chain),
    encoding: 'utf8',
    maxBuffer: 1 << 24,
  });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  return JSON.parse(r.stdout);
}

function gcd(a, b) {
  while (b) [a, b] = [b, a % b];
  return a;
}

function ratio(value) {
  const text = String(value);
  const m = /^(-?)(\d+)(?:\.(\d+))?(?:e([+-]?\d+))?$/i.exec(text);
  assert.ok(m, `не десятичное число: ${text}`);
  const sign = m[1] === '-' ? -1n : 1n;
  const digits = m[3] ?? '';
  let numerator = sign * (BigInt(m[2]) * 10n ** BigInt(digits.length) + BigInt(digits || '0'));
  let denominator = 10n ** BigInt(digits.length);
  const exponent = Number(m[4] ?? 0);
  if (exponent > 0) numerator *= 10n ** BigInt(exponent);
  if (exponent < 0) denominator *= 10n ** BigInt(-exponent);
  const divisor = gcd(numerator < 0n ? -numerator : numerator, denominator);
  return [numerator / divisor, denominator / divisor];
}

function assertFraction(actual, expected, message) {
  const [an, ad] = ratio(actual);
  const [en, ed] = ratio(expected);
  assert.ok(an === en && ad === ed, `${message}: получено ${actual}, ждали ${expected}`);
}

const sample = {
  links: [
    { nominal: 50, es: 0.1, ei: 0, sign: 1 },
    { nominal: 20, es: 0, ei: -0.05, sign: -1 },
    { nominal: 20, es: 0, ei: -0.05, sign: -1 },
  ],
  gap_min: 9.9,
  gap_max: 10.2,
};

test('замыкающее звено 50 − 20 − 20: номинал и отклонения точными дробями', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve(sample);
  assert.equal(out.ok, true, out.error);
  assertFraction(out.nominal, 10, 'номинал');
  assertFraction(out.es, 0.2, 'верхнее отклонение');
  assertFraction(out.ei, 0, 'нижнее отклонение');
  assertFraction(out.tolerance, 0.2, 'допуск максимума-минимума = 0,1 + 0,05 + 0,05');
  assertFraction(out.min_abs, 10, 'наименьший зазор');
  assertFraction(out.max_abs, 10.2, 'наибольший зазор');
  assertFraction(out.gap_min, 9.9, 'gap_min');
  assertFraction(out.gap_max, 10.2, 'gap_max');
  assert.equal(out.pass, true);
});

test('зазор вне поля: gap_max меньше верхнего отклонения — pass=false', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve({ ...sample, gap_max: 10.1 });
  assert.equal(out.ok, true, out.error);
  assert.equal(out.pass, false);
});

test('вероятностный метод ГОСТ 16320: T_Δ = t·√(Σ kᵢ²(Tᵢ/3)²)', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve({ ...sample, mode: 'probabilistic' });
  assert.equal(out.ok, true, out.error);
  assert.equal(out.mode, 'probabilistic');
  assert.equal(out.risk, 3);
  assertFraction(out.nominal, 10, 'номинал тот же');
  const sigma = Math.sqrt(0.1 ** 2 / 9 + 0.05 ** 2 / 9 + 0.05 ** 2 / 9);
  const near = (a, e, m, tol = 1e-9) => assert.ok(Math.abs(a - e) <= tol, `${m}: получено ${a}, ждали ${e}`);
  near(out.sigma, sigma, 'σ_Δ');
  near(out.tolerance, 3 * sigma, 'T_Δ = t·σ_Δ');
  near(out.es, 0.1 + 1.5 * sigma, 'es = E_c + T_Δ/2');
  near(out.ei, 0.1 - 1.5 * sigma, 'ei = E_c − T_Δ/2');
  near(out.prob_reject, 0.0027, 'доля за полем при t = 3', 1e-5);
});

test('пределы не заданы — pass равен null', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve({ links: sample.links });
  assert.equal(out.ok, true, out.error);
  assert.equal(out.pass, null);
  assert.equal(out.gap_min, null);
  assert.equal(out.gap_max, null);
});

test('пустая цепь — ok=false и названная причина', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve({ links: [] });
  assert.equal(out.ok, false);
  assert.equal(typeof out.error, 'string');
  assert.ok(out.error.length > 0, 'нет причины отказа');
});

test('отрицательный допуск — ok=false и названная причина', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve({ links: [{ nominal: 10, es: -0.1, ei: 0, sign: 1 }] });
  assert.equal(out.ok, false);
  assert.equal(typeof out.error, 'string');
  assert.ok(out.error.length > 0, 'нет причины отказа');
});

test('пределы можно передать вторым аргументом', { skip: !hasPhp && 'нет php' }, () => {
  const code = `
    require 'Rita/brain/competences/engineering/solvers/RitaToleranceChain.php';
    $input = json_decode(stream_get_contents(STDIN), true);
    echo json_encode((new RitaToleranceChain())->solve($input['chain'], $input['gaps']), JSON_UNESCAPED_UNICODE);`;
  const r = spawnSync('php', ['-r', code], {
    cwd: root,
    input: JSON.stringify({ chain: sample.links, gaps: { gap_min: 9.9, gap_max: 10.2 } }),
    encoding: 'utf8',
  });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  const out = JSON.parse(r.stdout);
  assert.equal(out.ok, true, out.error);
  assert.equal(out.pass, true);
});
