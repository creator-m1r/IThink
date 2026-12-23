// Виброизоляция (RitaIsolation, rs1-24): собственная частота и коэффициент передачи силы.
// Единицы — кг, Н/мм, Н·с/мм, Гц, об/мин, Н. Запуск: node --test Rita/tests/rita-isolation.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

function solve(input) {
  const code = `
    require 'Rita/brain/competences/engineering/solvers/RitaIsolation.php';
    $input = json_decode(stream_get_contents(STDIN), true);
    echo json_encode((new RitaIsolation())->solve($input), JSON_UNESCAPED_UNICODE);`;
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
  assert.ok(Math.abs(actual - expected) <= 1e-9, `${message}: ${actual}, ждали ${expected}`);
}

const wn = Math.sqrt((200 * 1000) / 100);

test('m=100, k=200, c=0, f=5: собственная частота и передача по формуле', {
  skip: !hasPhp && 'нет php',
}, () => {
  const out = solve({ m: 100, k: 200, c: 0, f: 5, F: 100 });
  assert.equal(out.ok, true, out.error);

  const ratio = (2 * Math.PI * 5) / wn;
  const expectedT = 1 / Math.abs(1 - ratio ** 2);

  close(out.fn, wn / (2 * Math.PI), 'fn');
  close(out.zeta, 0, 'zeta');
  close(out.ratio, ratio, 'ratio');
  close(out.transmissibility, expectedT, 'transmissibility');
  close(out.force, 100 * expectedT, 'force');
});

test('частота из rpm: 300 об/мин дают те же 5 Гц', {
  skip: !hasPhp && 'нет php',
}, () => {
  const fromHz = solve({ m: 100, k: 200, c: 0, f: 5, F: 100 });
  const fromRpm = solve({ m: 100, k: 200, c: 0, rpm: 300, F: 100 });
  assert.equal(fromRpm.ok, true, fromRpm.error);
  close(fromRpm.ratio, fromHz.ratio, 'ratio из rpm');
  close(fromRpm.transmissibility, fromHz.transmissibility, 'T из rpm');
  close(fromRpm.force, fromHz.force, 'force из rpm');
});

test('резонанс без демпфирования — отказ resonance, при c=10 передача конечна', {
  skip: !hasPhp && 'нет php',
}, () => {
  const fn = wn / (2 * Math.PI);

  const undamped = solve({ m: 100, k: 200, c: 0, f: fn, F: 100 });
  assert.equal(undamped.ok, false);
  assert.equal(undamped.error, 'resonance');
  assert.equal(undamped.transmissibility, null);

  const damped = solve({ m: 100, k: 200, c: 10, f: fn, F: 100 });
  assert.equal(damped.ok, true, damped.error);

  const zeta = (10 * 1000) / (2 * Math.sqrt(200 * 1000 * 100));
  const ratio = (2 * Math.PI * fn) / wn;
  const twice = 2 * zeta * ratio;
  const expectedT = Math.sqrt(
    (1 + twice ** 2) / ((1 - ratio ** 2) ** 2 + twice ** 2),
  );

  assert.ok(zeta > 0);
  close(damped.zeta, zeta, 'zeta');
  close(damped.transmissibility, expectedT, 'transmissibility с демпфированием');
  assert.ok(Number.isFinite(damped.force));
});

test('отказы кодом: масса, жёсткость, демпфирование, возбуждение', {
  skip: !hasPhp && 'нет php',
}, () => {
  const base = { m: 100, k: 200, c: 0, f: 5, F: 100 };
  const cases = [
    [{ m: 0 }, 'm'],
    [{ m: -1 }, 'm'],
    [{ k: 0 }, 'k'],
    [{ k: -5 }, 'k'],
    [{ c: -1 }, 'c'],
    [{ f: undefined, rpm: undefined }, 'f'],
    [{ f: 0, rpm: undefined }, 'f'],
    [{ f: undefined, rpm: 0 }, 'rpm'],
    [{ f: undefined, rpm: -60 }, 'rpm'],
  ];
  for (const [patch, code] of cases) {
    const input = { ...base, ...patch };
    for (const key of Object.keys(input)) {
      if (input[key] === undefined) delete input[key];
    }
    const out = solve(input);
    assert.equal(out.ok, false, `${code}: ожидали отказ`);
    assert.equal(out.error, code);
    assert.ok(!/[а-яё]/i.test(out.error), `${code}: причина кодом: ${out.error}`);
  }
});
