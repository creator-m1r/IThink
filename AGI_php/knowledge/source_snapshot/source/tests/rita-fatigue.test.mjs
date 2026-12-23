// Усталость вала (RitaFatigue, rs1-9): амплитуда и среднее цикла, действующая амплитуда с концентрацией,
// запас по Гудману и Зодербергу. Единицы — МПа. Запуск:
// node --test Rita/tests/rita-fatigue.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

function solve(input) {
  const code = `
    require 'Rita/brain/competences/engineering/solvers/RitaFatigue.php';
    $case = json_decode(stream_get_contents(STDIN), true);
    echo json_encode((new RitaFatigue())->solve($case), JSON_UNESCAPED_UNICODE);`;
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

test('асимметричный цикл: амплитуда, среднее, действующая амплитуда и запасы по формулам', { skip: !hasPhp && 'нет php' }, () => {
  const c = { smax: 200, smin: -100, s_1: 300, s_b: 650, yield: 450, ka: 1.8, kd: 0.85, ku: 0.9 };
  const out = solve(c);
  assert.equal(out.ok, true, out.error);

  const amplitude = (c.smax - c.smin) / 2;
  const mean = (c.smax + c.smin) / 2;
  const effective = (amplitude * c.ka) / (c.kd * c.ku * 1);
  const goodman = 1 / (effective / c.s_1 + mean / c.s_b);
  const soderberg = 1 / (effective / c.s_1 + mean / c.yield);

  close(out.amplitude, amplitude, 'σa');
  close(out.mean, mean, 'σm');
  close(out.effective_amplitude, effective, 'σa_eff');
  close(out.goodman, goodman, 'nG');
  close(out.soderberg, soderberg, 'nS');
});

test('симметричный цикл: σm = 0 и nG = s_1/σa_eff', { skip: !hasPhp && 'нет php' }, () => {
  const c = { smax: 300, smin: -300, s_1: 300, s_b: 650, yield: 450, ka: 1.5, kd: 0.9, ku: 1 };
  const out = solve(c);
  assert.equal(out.ok, true, out.error);
  close(out.mean, 0, 'σm');
  const effective = (300 * c.ka) / (c.kd * c.ku);
  close(out.effective_amplitude, effective, 'σa_eff');
  close(out.goodman, c.s_1 / effective, 'nG');
});

test('отказы кодом: smax < smin, пределы и коэффициенты не положительны', { skip: !hasPhp && 'нет php' }, () => {
  const base = { smax: 200, smin: -100, s_1: 300, s_b: 650, yield: 450 };
  for (const [field, value] of [['smax', -200], ['s_1', 0], ['s_b', 0], ['yield', 0], ['ka', 0], ['kd', -1], ['ku', 0], ['kv', 0]]) {
    const out = solve({ ...base, [field]: value });
    assert.equal(out.ok, false, `${field}: ожидали отказ`);
    assert.equal(typeof out.error, 'string');
    assert.ok(out.error.length > 0 && !/[а-яё]/i.test(out.error), `${field}: причина кодом, а не строкой: ${out.error}`);
  }
});
