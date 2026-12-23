// Подшипник качения (RitaBearing, rs1-19): номинальная долговечность L10, L10h и скорректированная
// по a1·a23. Единицы — Н, об/мин, млн оборотов, часы. Запуск:
// node --test Rita/tests/rita-bearing.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

function solve(input) {
  const code = `
    require 'Rita/brain/competences/engineering/solvers/RitaBearing.php';
    $case = json_decode(stream_get_contents(STDIN), true);
    echo json_encode((new RitaBearing())->solve($case), JSON_UNESCAPED_UNICODE);`;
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

const base = { C: 30000, P: 5000, n: 1500 };

test('шариковый: p = 3, L10 = 216 млн об, L10h = 2400 ч', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve({ ...base, kind: 'ball' });
  assert.equal(out.ok, true, out.error);
  assert.equal(out.p, 3);
  close(out.l10, (base.C / base.P) ** 3, 'L10');
  close(out.l10, 216, 'L10 по числам задания');
  close(out.l10h, (1e6 * 216) / (60 * base.n), 'L10h');
  close(out.l10h, 2400, 'L10h по числам задания');
});

test('роликовый: p = 10/3, L10 = 6^(10/3)', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve({ ...base, kind: 'roller' });
  assert.equal(out.ok, true, out.error);
  assert.equal(out.p, 10 / 3);
  close(out.l10, 6 ** (10 / 3), 'L10 по формуле');
  close(out.l10h, (1e6 * 6 ** (10 / 3)) / (60 * base.n), 'L10h по формуле');
});

test('скорректированная долговечность: a1 = 0,9 и a23 = 0,8 дают 0,72·L10', { skip: !hasPhp && 'нет php' }, () => {
  const out = solve({ ...base, kind: 'ball', a1: 0.9, a23: 0.8 });
  assert.equal(out.ok, true, out.error);
  close(out.adjusted, 0.9 * 0.8 * out.l10, 'L = a1·a23·L10');
  close(out.adjusted, 0.72 * 216, 'L по числам задания');
  close(out.adjusted / out.l10, 0.72, 'отношение L/L10');
});

test('отказы кодом: C, P, n, kind и коэффициенты', { skip: !hasPhp && 'нет php' }, () => {
  for (const [field, value] of [
    ['C', 0], ['C', -30000], ['P', 0], ['P', -5000], ['n', 0], ['n', -1500],
    ['kind', 'needle'], ['a1', 0], ['a23', -1],
  ]) {
    const out = solve({ ...base, kind: 'ball', [field]: value });
    assert.equal(out.ok, false, `${field}=${value}: ожидали отказ`);
    assert.equal(typeof out.error, 'string');
    assert.ok(out.error.length > 0 && !/[а-яё]/i.test(out.error), `${field}: причина кодом, а не строкой: ${out.error}`);
  }
});
