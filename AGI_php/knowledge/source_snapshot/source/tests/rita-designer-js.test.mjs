// Общий решатель (D-328r): голосовая фраза → область и значения → расчёт и команды; смена выбора перестраивает. Запуск: node --test Rita/tests/rita-designer-js.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { createDesigner } from '../js/rita-designer.mjs';
import { loadSnapshot } from '../tools/eval.mjs';

const d = createDesigner(loadSnapshot());

test('фраза человека: область и сказанные значения', () => {
  const u = d.understand('Спроектируй редуктор с 1500 на 300, 5,5 кВт');
  assert.equal(u.domain, 'gearbox_cyl');
  assert.deepEqual(u.given, { rpm_in: 1500, rpm_out: 300, power: 5.5 });
  assert.equal(d.understand('соединение листов болтами толщина 6').given.joint, 'bolt');
  assert.equal(d.understand('свари мне что-нибудь непонятное'), null, 'незнакомое — не выдумывает');
});

test('считает и перестраивает', () => {
  const g = d.solve('gearbox_cyl', { rpm_in: 1500, rpm_out: 300, power: 5.5 });
  assert.equal(g.state, 'done'); assert.equal(g.values.s1_aw, 140); assert.equal(g.values.stages, 1);
  assert.ok(g.norms.some((n) => n.standard === 'ГОСТ 2185-66' && n.state === 'applied'), 'нормы видны в ответе');
  assert.ok(g.norms.some((n) => n.state === 'open'), 'неприменённые нормы не скрыты');
  assert.equal(d.solve('gearbox_cyl', { rpm_in: 1500 }).state, 'ask');
  const a = { L: 200, W: 120, t: 6 };
  assert.ok(d.solve('joint_lap', { ...a, joint: 'bolt' }).rcl.some((l) => l.startsWith('hole ')));
  assert.ok(!d.solve('joint_lap', { ...a, joint: 'weld' }).rcl.some((l) => l.startsWith('hole ')), 'сварка: отверстий нет');
  assert.equal(d.options('joint_lap', 'joint', { ...a, W: 40 })[0].state, 'done', 'годные варианты впереди');
  assert.deepEqual(d.vars('joint_lap').map((v) => v.var).sort(), ['L', 'W', 'joint', 't']);
});

test('ряд ГОСТ 6636 продолжается за край строки одинаково в JS и PHP (П-146, E-66)', { timeout: 120000 }, async () => {
  const given = { volume: 3, density: 1600, repose_angle: 38, material: 'ore', gate: 'butterfly' };
  const js = d.solve('hopper', given);
  assert.equal(js.state, 'done', 'ось затвора больше 120 мм — решатель не останавливается');
  assert.ok(js.values.gate_shaft > 120);
  const { execFileSync, spawnSync } = await import('node:child_process');
  if (!spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite')) return;
  const args = Object.entries(given).map(([k, v]) => `--${k}=${v}`);
  const php = JSON.parse(execFileSync('php', ['-d', 'memory_limit=1G', 'Rita/tools/design.php', 'solve', 'hopper', ...args], { encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off' } }));
  assert.equal(php.values.gate_shaft, js.values.gate_shaft, 'оба решателя берут одно значение ряда');
});
