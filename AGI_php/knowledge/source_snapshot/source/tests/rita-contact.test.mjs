// Контактные напряжения Герца (RitaContact, rs1-22): площадка, давление, сближение и запас.
// Единицы — мм, Н, МПа. Запуск: node --test Rita/tests/rita-contact.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

function solve(input) {
  const code = `
    require 'Rita/brain/competences/engineering/solvers/RitaContact.php';
    $case = json_decode(stream_get_contents(STDIN), true);
    echo json_encode((new RitaContact())->solve($case), JSON_UNESCAPED_UNICODE);`;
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

const base = { E1: 210000, E2: 210000, nu1: 0.3, nu2: 0.3, limit: 1000 };

test('шар–шар: приведённые величины, площадка, давление и сближение', { skip: !hasPhp && 'нет php' }, () => {
  const input = { ...base, kind: 'sphere-sphere', F: 1000, R1: 10, R2: 10 };
  const out = solve(input);
  assert.equal(out.ok, true, out.error);

  const eStar = 1 / ((1 - input.nu1 ** 2) / input.E1 + (1 - input.nu2 ** 2) / input.E2);
  const radius = 1 / (1 / input.R1 + 1 / input.R2);
  const a = (3 * input.F * radius / (4 * eStar)) ** (1 / 3);
  const p0 = 3 * input.F / (2 * Math.PI * a ** 2);
  const approach = a ** 2 / radius;

  close(eStar, 115384.61538461539, 'E*');
  close(out.a, a, 'a по формуле');
  close(out.p0, p0, 'p0 по формуле');
  close(out.approach, approach, 'δ по формуле');
  close(out.safety, input.limit / p0, 'запас');
  assert.equal(out.b, null);
});

test('шар–плоскость: 1/R = 1/R1, R2 не нужен', { skip: !hasPhp && 'нет php' }, () => {
  const input = { ...base, kind: 'sphere-plane', F: 1000, R1: 10 };
  const out = solve(input);
  assert.equal(out.ok, true, out.error);

  const eStar = 1 / ((1 - input.nu1 ** 2) / input.E1 + (1 - input.nu2 ** 2) / input.E2);
  const a = (3 * input.F * input.R1 / (4 * eStar)) ** (1 / 3);
  const p0 = 3 * input.F / (2 * Math.PI * a ** 2);

  close(out.a, a, 'a по формуле');
  close(out.p0, p0, 'p0 по формуле');
  close(out.approach, a ** 2 / input.R1, 'δ по формуле');
});

test('цилиндр–цилиндр: полуширина и давление, сближение не определено', { skip: !hasPhp && 'нет php' }, () => {
  const input = { ...base, kind: 'cylinder-cylinder', F: 5000, R1: 20, R2: 20, L: 50 };
  const out = solve(input);
  assert.equal(out.ok, true, out.error);

  const eStar = 1 / ((1 - input.nu1 ** 2) / input.E1 + (1 - input.nu2 ** 2) / input.E2);
  const radius = 1 / (1 / input.R1 + 1 / input.R2);
  const b = Math.sqrt(4 * input.F * radius / (Math.PI * input.L * eStar));
  const p0 = 2 * input.F / (Math.PI * b * input.L);

  close(out.b, b, 'b по формуле');
  close(out.p0, p0, 'p0 по формуле');
  close(out.safety, input.limit / p0, 'запас');
  assert.equal(out.a, null);
  assert.equal(out.approach, null);
});

test('отказы кодом: силы, модули, радиусы, ν, вид и предел', { skip: !hasPhp && 'нет php' }, () => {
  const sphere = { ...base, kind: 'sphere-sphere', F: 1000, R1: 10, R2: 10 };
  for (const [field, value] of [
    ['F', 0], ['F', -1000], ['E1', 0], ['E2', -1], ['R1', 0], ['R2', -10],
    ['nu1', 0.5], ['nu1', -1], ['nu2', 0.6], ['nu2', -1.2], ['limit', 0],
  ]) {
    const out = solve({ ...sphere, [field]: value });
    assert.equal(out.ok, false, `${field}: ожидали отказ`);
    assert.equal(typeof out.error, 'string');
    assert.ok(out.error.length > 0 && !/[а-яё]/i.test(out.error), `${field}: причина кодом, а не строкой: ${out.error}`);
  }

  const badKind = solve({ ...sphere, kind: 'cone-cone' });
  assert.equal(badKind.ok, false);
  assert.equal(badKind.error, 'kind');

  const noLength = solve({ ...base, kind: 'cylinder-cylinder', F: 5000, R1: 20, R2: 20 });
  assert.equal(noLength.ok, false);
  assert.equal(noLength.error, 'L');
});
