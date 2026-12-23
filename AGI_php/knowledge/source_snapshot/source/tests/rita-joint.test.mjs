// Стык (RitaJointSolver, f6-1-1): группа болтов в 3D и произвольные контуры сварных швов (ai-engineer/15, §3а).
// Единицы — мм, Н, Н·мм, МПа. Запуск: node --test Rita/tests/rita-joint.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { mkdirSync, rmSync } from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

function solve(scene) {
  const memDir = path.join(os.tmpdir(), `rita-joint-${process.pid}-${Date.now()}-${Math.random().toString(36).slice(2)}`);
  mkdirSync(memDir, { recursive: true });
  try {
    const code = `
      require 'Rita/brain/infra/RitaMemory.php';
      require 'Rita/brain/competences/engineering/solvers/RitaJointSolver.php';
      $m = RitaMemory::open(':memory:');
      $m->deploy(null, getenv('RITA_MEMORY_DIR'));
      $scene = json_decode(stream_get_contents(STDIN), true);
      echo json_encode((new RitaJointSolver($m))->solve($scene), JSON_UNESCAPED_UNICODE);`;
    const r = spawnSync('php', ['-d', 'memory_limit=512M', '-r', code], {
      cwd: root,
      input: JSON.stringify(scene),
      encoding: 'utf8',
      maxBuffer: 1 << 26,
      env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir },
    });
    assert.equal(r.status, 0, r.stderr || r.stdout);
    return JSON.parse(r.stdout);
  } finally {
    rmSync(memDir, { recursive: true, force: true });
  }
}

function close(actual, expected, message, tol = 1e-6) {
  const scale = Math.max(1, Math.abs(expected));
  assert.ok(Math.abs(actual - expected) <= tol * scale, `${message}: получено ${actual}, ждали ${expected}`);
}

const corners = {
  bolt_group: {
    bolts: [[-50, -50], [50, -50], [50, 50], [-50, 50]],
    loads: { Fx: 10000, Qy: 5000, Qz: 3000, Mx: 200000, My: 100000, Mz: 150000 },
    bolt: { class: '8.8', designation: 'M12x1.75' },
    chi: 0.3,
    friction: { joint_kind: 'bolt', surface: 'steel', condition: 'dry' },
    required_safety: 2.0,
  },
};

test('группа болтов: центр, сила и отрыв по болтам, затяжка и напряжение', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const out = solve(corners);
  assert.equal(out.ok, true, out.error);
  const b = out.bolt_group;
  assert.equal(b.ok, true, b.error);
  assert.equal(b.count, 4);
  close(b.centroid[0], 0, 'y-центр');
  close(b.centroid[1], 0, 'z-центр');
  close(b.r2_sum, 20000, 'Σr²');
  close(b.y2_sum, 10000, 'Σ(y−ȳ)²');
  close(b.z2_sum, 10000, 'Σ(z−z̄)²');

  const q = (dy, dz) => Math.hypot(5000 / 4 - 200000 * dz / 20000, 3000 / 4 + 200000 * dy / 20000);
  const n = (dy, dz) => 10000 / 4 + 150000 * dy / 10000 + 100000 * dz / 10000;
  const expect = [[-50, -50], [50, -50], [50, 50], [-50, 50]];
  expect.forEach(([dy, dz], i) => {
    close(b.bolts[i].shear, q(dy, dz), `Q болта ${i}`);
    close(b.bolts[i].tension, n(dy, dz), `N болта ${i}`);
  });

  assert.equal(b.max_shear.index, 1);
  close(b.max_shear.value, Math.hypot(1750, 1250), 'Q_max');
  assert.equal(b.max_tension.index, 2);
  close(b.max_tension.value, 3750, 'N_max');

  close(b.area_s, 84.3, 'A_s по резьбе M12');
  assert.equal(b.bolt_class, '8.8');
  close(b.yield, 640, 'предел текучести 8.8');
  close(b.mu, 0.15, 'коэффициент трения steel/dry');

  const seal = 1.3 * (1 - 0.3) * 3750;
  const friction = 1.3 * b.max_shear.value / (0.15 * 1);
  close(b.preload, Math.max(seal, friction), 'F_зат = max(нераскрытие, несдвиг)');
  const sigma = (1.3 * b.preload + 0.3 * 3750) / 84.3;
  close(b.sigma, sigma, 'σ расчётное');
  close(b.allowable, 320, '[σ] = 640/2');
  close(b.safety, 320 / sigma, 'запас');
  assert.equal(b.checks[0].id, 'bolt_tension');
  assert.equal(b.checks[0].passed, true);
});

test('группа болтов: чистое растяжение без сдвига — затяжка по нераскрытию', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const out = solve({
    bolt_group: {
      bolts: [[-50, 0], [50, 0]],
      loads: { Fx: 10000 },
      bolt: { class: '8.8', designation: 'M12x1.75' },
      chi: 0.3,
      friction: { joint_kind: 'bolt', surface: 'steel', condition: 'dry' },
    },
  });
  assert.equal(out.ok, true, out.error);
  const b = out.bolt_group;
  close(b.bolts[0].shear, 0, 'Q без сдвига');
  close(b.bolts[0].tension, 5000, 'N = Fx/m');
  close(b.max_tension.value, 5000, 'N_max');
  const preload = 1.3 * 0.7 * 5000;
  close(b.preload, preload, 'F_зат нераскрытия');
  const sigma = (1.3 * preload + 0.3 * 5000) / 84.3;
  close(b.sigma, sigma, 'σ');
  close(b.safety, 640 / sigma, 'запас без заданного [n]');
});

test('группа болтов без зазора: срез стержня и проверка по пределу', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const out = solve({
    bolt_group: {
      bolts: corners.bolt_group.bolts,
      loads: corners.bolt_group.loads,
      bolt: { class: '8.8', designation: 'M12x1.75' },
      chi: 0.3,
      shear_mode: 'bearing',
      limits: { shear: 150 },
    },
  });
  assert.equal(out.ok, true, out.error);
  const b = out.bolt_group;
  close(b.shear_stress, b.max_shear.value / 84.3, 'τ среза стержня');
  const shearCheck = b.checks.find((c) => c.id === 'bolt_shear');
  assert.ok(shearCheck, 'есть проверка среза');
  assert.equal(shearCheck.limit, 150);
  assert.equal(shearCheck.passed, true);
});

test('контур шва: замкнутый квадрат — площадь, моменты инерции и напряжение в вершине', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const out = solve({
    weld: {
      segments: [
        { y1: -50, z1: -50, y2: 50, z2: -50 },
        { y1: 50, z1: -50, y2: 50, z2: 50 },
        { y1: 50, z1: 50, y2: -50, z2: 50 },
        { y1: -50, z1: 50, y2: -50, z2: -50 },
      ],
      leg: 6,
      steel_group: 'group_1',
      thickness: 10,
      process: 'manual_arc',
      loads: { Fx: 10000, Qy: 5000, Qz: 3000, Mx: 200000, My: 100000, Mz: 150000 },
    },
  });
  assert.equal(out.ok, true, out.error);
  const w = out.weld;
  assert.equal(w.ok, true, w.error);
  assert.equal(w.closed, true);
  close(w.crater, 0, 'кратер у замкнутого контура не вычитается');
  close(w.throat, 4.2, 'β_f·k_f = 0.7·6');
  close(w.area, 4.2 * 400, 'A_w');
  close(w.centroid[0], 0, 'y-центр шва');
  close(w.centroid[1], 0, 'z-центр шва');
  const I = 4.2 * (2 * (50 ** 2 * 100) + 2 * (100 ** 3 / 12));
  close(w.I_wy, I, 'I_wy');
  close(w.I_wz, I, 'I_wz');
  close(w.J_w, 2 * I, 'J_w = I_wy + I_wz');

  const t1 = 10000 / w.area + 150000 * 50 / I + 100000 * 50 / I;
  const t2 = 5000 / w.area - 200000 * 50 / (2 * I);
  const t3 = 3000 / w.area + 200000 * 50 / (2 * I);
  const stress = Math.hypot(t1, t2, t3);
  close(w.max_stress, stress, 'τ_Σ в вершине (50, 50)');
  close(w.max_stress, 11.076067896385952, 'τ_Σ = 11,0761');
  close(w.safety, 180 / stress, 'запас R_wf·γ_c / τ_Σ');
  assert.equal(w.checks[0].id, 'weld_shear');
  assert.equal(w.checks[0].passed, true);
});

test('контур шва: незамкнутый отрезок теряет кратер 2·k_f и считает I по эффективной длине', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const out = solve({
    weld: {
      segments: [{ y1: 0, z1: 0, y2: 100, z2: 0 }],
      leg: 6,
      Rwf: 180,
      beta_f: 0.7,
      loads: { Mz: 1000000 },
    },
  });
  assert.equal(out.ok, true, out.error);
  const w = out.weld;
  assert.equal(w.closed, false);
  close(w.crater, 12, 'кратер 2·k_f = 12');
  close(w.length, 76, 'два свободных конца: 100 − 2·12');
  close(w.area, 4.2 * 76, 'A_w');
  close(w.centroid[0], 50, 'центр обрезанного отрезка 12 + 38');
  close(w.I_wz, 4.2 * 76 ** 3 / 12, 'I_wz = t·L³/12');
  close(w.max_stress, 1000000 * 50 / (4.2 * 76 ** 3 / 12), 'τ от Mz в начале отрезка');
  close(w.safety, 180 / w.max_stress, 'запас');
});

test('отказы — кодом: вход, данные болта и шва, вырожденный контур', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const noInput = solve({});
  assert.equal(noInput.ok, false);
  assert.equal(noInput.error, 'input');

  const noBolts = solve({ bolt_group: { loads: { Fx: 1 } } });
  assert.equal(noBolts.ok, false);
  assert.equal(noBolts.bolt_group.error, 'bolts');

  const noArea = solve({ bolt_group: { bolts: [[0, 0]], loads: { Fx: 1 } } });
  assert.equal(noArea.bolt_group.error, 'bolt.area');

  const noYield = solve({ bolt_group: { bolts: [[0, 0]], loads: { Fx: 1 }, bolt: { area: 84.3 } } });
  assert.equal(noYield.bolt_group.error, 'bolt.yield');

  const badClass = solve({ bolt_group: { bolts: [[0, 0]], loads: { Fx: 1 }, bolt: { class: '99.9', area: 84.3 } } });
  assert.equal(badClass.bolt_group.error, 'bolt.class');

  const badThread = solve({ bolt_group: { bolts: [[0, 0]], loads: { Fx: 1 }, bolt: { designation: 'M99', yield: 640 } } });
  assert.equal(badThread.bolt_group.error, 'bolt.designation');

  const degener = solve({ bolt_group: { bolts: [[10, 10], [10, 10]], loads: { Mz: 1000 }, bolt: { class: '8.8', designation: 'M12x1.75' } } });
  assert.equal(degener.bolt_group.error, 'bolt.section');

  const noSegments = solve({ weld: { leg: 6 } });
  assert.equal(noSegments.weld.error, 'segments');

  const noGroup = solve({ weld: { segments: [{ y1: 0, z1: 0, y2: 100, z2: 0 }], leg: 6, beta_f: 0.7 } });
  assert.equal(noGroup.weld.error, 'weld.group');

  const noProcess = solve({ weld: { segments: [{ y1: 0, z1: 0, y2: 100, z2: 0 }], leg: 6, Rwf: 180, process: 'magic' } });
  assert.equal(noProcess.weld.error, 'weld.process');

  for (const r of [noBolts, noArea, noYield, badClass, badThread, degener, noSegments, noGroup, noProcess]) {
    assert.equal(typeof r.error, 'string');
    assert.ok(r.error.length > 0 && !/[а-яё]/i.test(r.error), `причина кодом: ${r.error}`);
  }
});

test('реальный вход: порт solver.joint держит контракт', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const memDir = path.join(os.tmpdir(), `rita-joint-port-${process.pid}-${Date.now()}`);
  mkdirSync(memDir, { recursive: true });
  try {
    const code = `
      require 'Rita/brain/core/think/RitaThink.php';
      require_once 'Rita/brain/ports/RitaPorts.php';
      $m = RitaMemory::open(':memory:');
      $m->deploy(null, getenv('RITA_MEMORY_DIR'));
      $ctx = new RitaPorts($m);
      $out = $ctx->port('solver.joint')->call(['scene' => ['bolt_group' => [
        'bolts' => [[-50,-50],[50,-50],[50,50],[-50,50]],
        'loads' => ['Fx' => 10000, 'Qy' => 5000, 'Qz' => 3000, 'Mx' => 200000, 'My' => 100000, 'Mz' => 150000],
        'bolt' => ['class' => '8.8', 'designation' => 'M12x1.75'],
        'chi' => 0.3,
        'friction' => ['joint_kind' => 'bolt', 'surface' => 'steel', 'condition' => 'dry'],
      ]]]);
      echo json_encode($out, JSON_UNESCAPED_UNICODE);`;
    const r = spawnSync('php', ['-d', 'memory_limit=512M', '-r', code], {
      cwd: root, encoding: 'utf8', maxBuffer: 1 << 26,
      env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir },
    });
    assert.equal(r.status, 0, r.stderr || r.stdout);
    const out = JSON.parse(r.stdout);
    assert.equal(out.ok, true);
    close(out.bolt_group.sigma, 300.7696659015824, 'σ через порт', 1e-6);
  } finally {
    rmSync(memDir, { recursive: true, force: true });
  }
});
