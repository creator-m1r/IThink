// Ступенчатый вал (RitaShaftSolver, rs1-5): изгиб в двух плоскостях, кручение, эквивалентное напряжение по
// Мизесу и запас по текучести. Единицы — мм, Н, МПа. Запуск:
// node --test Rita/tests/rita-shaft-solver.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { mkdirSync, rmSync } from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const E = 210000;
const YIELD = 235;

function solve(scene) {
  const memDir = path.join(os.tmpdir(), `rita-shaft-${process.pid}-${Date.now()}-${Math.random().toString(36).slice(2)}`);
  mkdirSync(memDir, { recursive: true });
  try {
    const code = `
      require 'Rita/brain/infra/RitaMemory.php';
      require 'Rita/brain/competences/engineering/solvers/RitaShaftSolver.php';
      $m = RitaMemory::open(':memory:');
      $m->deploy(null, getenv('RITA_MEMORY_DIR'));
      $scene = json_decode(stream_get_contents(STDIN), true);
      echo json_encode((new RitaShaftSolver($m))->solve($scene), JSON_UNESCAPED_UNICODE);`;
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

test('консольный вал: σ = 32·F·L/(π·d³) и запас yield/σ', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const d = 30;
  const L = 200;
  const F = 1000;
  const out = solve({
    steps: [{ d, L }],
    supports: [],
    loads: [{ at: L, Fy: -F }],
    material: { E, yield: YIELD },
  });
  assert.equal(out.ok, true, out.error);
  const expected = (32 * F * L) / (Math.PI * d ** 3);
  assert.ok(Math.abs(out.max_stress - expected) <= expected * 0.01, `σ ${out.max_stress}, ждали ${expected}`);
  const safety = YIELD / expected;
  assert.ok(Math.abs(out.safety - safety) <= safety * 0.01, `запас ${out.safety}, ждали ${safety}`);
  assert.ok(Math.abs(out.critical_section) <= 1e-6, `опасное сечение ${out.critical_section}, ждали 0`);
});

test('чистое кручение: τ = 16T/(πd³), σэкв = sqrt(3)·τ', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const d = 30;
  const L = 200;
  const T = 100000;
  const out = solve({
    steps: [{ d, L }],
    supports: [0, L],
    loads: [{ at: 0, T }, { at: L, T: -T }],
    material: { E, yield: YIELD },
  });
  assert.equal(out.ok, true, out.error);
  const tau = (16 * T) / (Math.PI * d ** 3);
  const expected = Math.sqrt(3) * tau;
  assert.ok(Math.abs(out.max_stress - expected) <= expected * 0.01, `σэкв ${out.max_stress}, ждали ${expected}`);
});

test('ступенчатый вал на двух опорах: сумма реакций равна нагрузке по обеим плоскостям', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const out = solve({
    steps: [{ d: 40, L: 100 }, { d: 30, L: 100 }, { d: 25, L: 100 }],
    supports: [50, 250],
    loads: [{ at: 150, Fy: -2000, Fz: 1000 }],
    material: { E, yield: YIELD },
  });
  assert.equal(out.ok, true, out.error);
  const sumY = out.reactions.reduce((s, r) => s + r.Fy, 0);
  const sumZ = out.reactions.reduce((s, r) => s + r.Fz, 0);
  assert.ok(Math.abs(sumY - 2000) <= 1e-6, `сумма реакций по y ${sumY}`);
  assert.ok(Math.abs(sumZ + 1000) <= 1e-6, `сумма реакций по z ${sumZ}`);
  assert.ok(out.max_stress > 0, `напряжение ${out.max_stress}`);
  assert.ok(out.safety > 0, `запас ${out.safety}`);
  const where = out.critical_section;
  assert.ok(where >= 0 && where <= 300, `опасное сечение ${where}`);
});

test('эпюры: по каждому характерному сечению есть Mz, My и T', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const out = solve({
    steps: [{ d: 40, L: 100 }, { d: 30, L: 100 }],
    supports: [0, 200],
    loads: [{ at: 100, Fy: -1000, Fz: 500, T: 20000 }],
    material: { E, yield: YIELD },
  });
  assert.equal(out.ok, true, out.error);
  const n = out.diagrams.stations.length;
  assert.ok(n >= 3, `сечений ${n}`);
  assert.equal(out.diagrams.Mz.length, n);
  assert.equal(out.diagrams.My.length, n);
  assert.equal(out.diagrams.T.length, n);
});

test('механизм: одна опора — ok=false и названная причина, без падения', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const out = solve({
    steps: [{ d: 30, L: 200 }],
    supports: [0],
    loads: [{ at: 200, Fy: -1000 }],
    material: { E, yield: YIELD },
  });
  assert.equal(out.ok, false);
  assert.equal(typeof out.error, 'string');
  assert.ok(out.error.length > 0 && /^support\./.test(out.error), `причина: ${out.error}`);
});

test('f3-3-2: многоопорный вал (три опоры) решается МКЭ, реакции из равновесия', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const d = 30;
  const L = 100;
  const P = 1000;
  const out = solve({
    steps: [{ d, L: 3 * L }],
    supports: [0, L, 2 * L],
    loads: [{ at: 0.5 * L, Fy: -P }],
    material: { E, yield: YIELD },
  });
  assert.equal(out.ok, true, out.error);
  // Два равных пролёта, сила посередине первого: R_A = 13/32·P, R_B = 11/16·P, R_C = −3/32·P.
  const expected = [13 / 32 * P, 11 / 16 * P, -3 / 32 * P];
  out.reactions.forEach((r, i) => {
    assert.ok(Math.abs(r.Fy - expected[i]) <= Math.abs(expected[i]) * 1e-6, `R${i} = ${r.Fy}, ждали ${expected[i]}`);
  });
  const sum = out.reactions.reduce((s, r) => s + r.Fy, 0);
  assert.ok(Math.abs(sum - P) <= 1e-6, `сумма реакций ${sum}`);
  const mid = out.diagrams.stations.indexOf(L);
  assert.ok(mid >= 0, 'нет сечения в средней опоре');
  assert.ok(Math.abs(out.diagrams.Mz[mid] - (-3 / 32 * P * L)) <= 1e-3, `M в опоре ${out.diagrams.Mz[mid]}`);
  assert.ok(out.max_stress > 0 && out.safety > 0, 'напряжение и запас');
});

// ---------------------------------------------------------------------------------------------
// f3-3-1: 3D-нагрузки зубчатых и ременных колёс, включая момент от осевой силы Fa
// ---------------------------------------------------------------------------------------------

const DEG = Math.PI / 180;

/** Разложение колеса в силы и момент от осевой силы — независимо от PHP (ai-engineer/15, §3). */
function wheelOf({ dw, T, alpha = 20, beta = 0, phi = 0, hand = 1 }) {
  const a = alpha * DEG;
  const b = beta * DEG;
  const r = phi * DEG;
  const ft = (2 * T) / dw;
  const fr = (Math.abs(ft) * Math.tan(a)) / Math.cos(b);
  const fa = hand * ft * Math.tan(b);
  const R = dw / 2;
  return {
    ft,
    fr,
    fa,
    fy: ft * -Math.sin(r) - fr * Math.cos(r),
    fz: ft * Math.cos(r) - fr * Math.sin(r),
    cy: R * Math.sin(r) * fa,
    cz: -R * Math.cos(r) * fa,
  };
}

/** Независимый внутренний момент изгиба (модуль) по участку справа от сечения x. */
function refMoment(items, L, type, x, r1) {
  let extY = 0;
  let extZ = 0;
  for (const it of items) {
    if (it.at > x + 1e-9) {
      extY += -(it.at - x) * it.fz + it.cy;
      extZ += (it.at - x) * it.fy + it.cz;
    }
  }
  if (type === 'simply' && x < L - 1e-9) {
    extY += -(L - x) * r1.z;
    extZ += (L - x) * r1.y;
  }
  return Math.hypot(extY, extZ);
}

/** Реакции балки на двух опорах из физического равновесия — независимо от PHP. */
function refReactions(items, L) {
  let sumFy = 0;
  let sumFz = 0;
  let mY = 0;
  let mZ = 0;
  for (const it of items) {
    sumFy += it.fy;
    sumFz += it.fz;
    mY += -it.at * it.fz + it.cy;
    mZ += it.at * it.fy + it.cz;
  }
  const r1 = { y: -mZ / L, z: mY / L };
  return { y: -sumFy - r1.y, z: -sumFz - r1.z, r1 };
}

test('f3-3-1: зубчатое колесо — Ft, Fr, Fa и момент от осевой силы', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const spec = { at: 150, dw: 100, T: 500000, alpha: 20, beta: 15, phi: 0, hand: 1 };
  const out = solve({
    steps: [{ d: 40, L: 300 }],
    supports: [0, 300],
    wheels: [spec],
    material: { E, yield: YIELD },
  });
  assert.equal(out.ok, true, out.error);
  const ref = wheelOf(spec);
  assert.equal(out.wheels.length, 1);
  const w = out.wheels[0];
  assert.equal(w.at, 150);
  assert.equal(w.kind, 'gear');
  assert.ok(Math.abs(w.Ft - ref.ft) <= Math.abs(ref.ft) * 1e-9, `Ft ${w.Ft}, ждали ${ref.ft}`);
  assert.ok(Math.abs(w.Fr - ref.fr) <= ref.fr * 1e-9, `Fr ${w.Fr}, ждали ${ref.fr}`);
  assert.ok(Math.abs(w.Fa - ref.fa) <= ref.fa * 1e-9, `Fa ${w.Fa}, ждали ${ref.fa}`);
  assert.ok(Math.abs(w.Fy - ref.fy) <= Math.abs(ref.fy) * 1e-9, `Fy ${w.Fy}, ждали ${ref.fy}`);
  assert.ok(Math.abs(w.Fz - ref.fz) <= Math.abs(ref.fz) * 1e-9, `Fz ${w.Fz}, ждали ${ref.fz}`);
  assert.ok(Math.abs(w.axial_moment - ref.fa * (spec.dw / 2)) <= Math.abs(ref.fa) * spec.dw * 1e-9, `M ${w.axial_moment}`);
  assert.ok(Math.abs(w.Mz - ref.cz) <= Math.abs(ref.cz) * 1e-9, `Mz колеса ${w.Mz}`);
  assert.ok(Math.abs(w.My - ref.cy) <= 1e-9, `My колеса ${w.My}`);
});

test('f3-3-1: балка с косозубым колесом — реакции и эпюра по независимой статике', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const spec = { at: 150, dw: 100, T: 500000, alpha: 20, beta: 15, phi: 30, hand: 1 };
  const L = 300;
  const out = solve({ steps: [{ d: 40, L }], supports: [0, L], wheels: [spec], material: { E, yield: YIELD } });
  assert.equal(out.ok, true, out.error);
  const ref = wheelOf(spec);
  const items = [{ at: spec.at, ...ref }];
  const reac = refReactions(items, L);
  assert.ok(Math.abs(out.reactions[0].Fy - reac.y) <= 1e-6, `R0y ${out.reactions[0].Fy} vs ${reac.y}`);
  assert.ok(Math.abs(out.reactions[0].Fz - reac.z) <= 1e-6, `R0z ${out.reactions[0].Fz} vs ${reac.z}`);
  assert.ok(Math.abs(out.reactions[1].Fy - reac.r1.y) <= 1e-6, `R1y ${out.reactions[1].Fy} vs ${reac.r1.y}`);
  assert.ok(Math.abs(out.reactions[1].Fz - reac.r1.z) <= 1e-6, `R1z ${out.reactions[1].Fz} vs ${reac.r1.z}`);
  const st = out.diagrams.stations;
  for (let k = 0; k < st.length; k++) {
    const total = Math.hypot(out.diagrams.Mz[k], out.diagrams.My[k]);
    const expect = refMoment(items, L, 'simply', st[k], reac.r1);
    assert.ok(Math.abs(total - expect) <= Math.max(1, expect) * 1e-6, `сечение ${st[k]}: ${total} vs ${expect}`);
  }
});

test('f3-3-1: консоль с косозубым колесом — защемление и эпюра по независимой статике', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const spec = { at: 200, dw: 80, T: 300000, alpha: 20, beta: 20, phi: 60, hand: -1 };
  const L = 250;
  const out = solve({ steps: [{ d: 35, L }], supports: [], wheels: [spec], material: { E, yield: YIELD } });
  assert.equal(out.ok, true, out.error);
  const ref = wheelOf(spec);
  const items = [{ at: spec.at, ...ref }];
  const st = out.diagrams.stations;
  for (let k = 0; k < st.length; k++) {
    const total = Math.hypot(out.diagrams.Mz[k], out.diagrams.My[k]);
    const expect = refMoment(items, L, 'cantilever', st[k], null);
    assert.ok(Math.abs(total - expect) <= Math.max(1, expect) * 1e-6, `сечение ${st[k]}: ${total} vs ${expect}`);
  }
  const cl = out.reactions[0];
  assert.ok(Math.abs(cl.Fy + ref.fy) <= 1e-6, `Fy защемления ${cl.Fy}`);
  assert.ok(Math.abs(cl.Fz + ref.fz) <= 1e-6, `Fz защемления ${cl.Fz}`);
  const mag = Math.hypot(cl.Mz, cl.My);
  const expectMag = Math.hypot(spec.at * ref.fz - ref.cy, -spec.at * ref.fy - ref.cz);
  assert.ok(Math.abs(mag - expectMag) <= expectMag * 1e-9, `момент защемления ${mag} vs ${expectMag}`);
});

test('f3-3-1: прямозубое колесо сводится к эквивалентной точечной нагрузке', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const spec = { at: 150, dw: 100, T: 500000, alpha: 20, beta: 0, phi: 40, hand: 1 };
  const ref = wheelOf(spec);
  const steps = [{ d: 40, L: 300 }];
  const viaWheel = solve({ steps, supports: [0, 300], wheels: [spec], material: { E, yield: YIELD } });
  const viaLoad = solve({ steps, supports: [0, 300], loads: [{ at: 150, Fy: ref.fy, Fz: ref.fz, T: spec.T }], material: { E, yield: YIELD } });
  assert.equal(viaWheel.ok, true, viaWheel.error);
  assert.equal(viaLoad.ok, true, viaLoad.error);
  assert.ok(Math.abs(viaWheel.max_stress - viaLoad.max_stress) <= viaWheel.max_stress * 1e-9, 'напряжение');
  assert.equal(viaWheel.wheels[0].Fa, 0);
  assert.deepEqual(viaWheel.diagrams, viaLoad.diagrams);
});

test('f3-3-1: ременное колесо — только окружная сила, осевого момента нет', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const spec = { kind: 'belt', at: 100, dw: 200, T: 400000, phi: 0 };
  const out = solve({ steps: [{ d: 40, L: 300 }], supports: [0, 300], wheels: [spec], material: { E, yield: YIELD } });
  assert.equal(out.ok, true, out.error);
  const w = out.wheels[0];
  assert.equal(w.kind, 'belt');
  assert.equal(w.Fa, 0);
  assert.equal(w.axial_moment, 0);
  assert.equal(w.Fy, 0);
  assert.ok(Math.abs(w.Fz - 4000) <= 1e-9, `Fz ${w.Fz}`);
  assert.ok(Math.abs(out.reactions[0].Fz + 800000 / 300) <= 1e-6, `R0z ${out.reactions[0].Fz}`);
  assert.ok(Math.abs(out.reactions[1].Fz + 400000 / 300) <= 1e-6, `R1z ${out.reactions[1].Fz}`);
  const mid = out.diagrams.stations.indexOf(100);
  assert.equal(out.diagrams.Mz[mid], 0);
  assert.ok(Math.abs(out.diagrams.My[mid] + (800000 / 300) * 100) <= 1e-6, `My ${out.diagrams.My[mid]}`);
});

test('f3-3-1: ошибки колёс названы кодом, без падения', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const base = { steps: [{ d: 30, L: 200 }], material: { E, yield: YIELD } };
  assert.equal(solve({ ...base, wheels: [{ at: 10, dw: 0, T: 1000 }] }).error, 'wheel.dw');
  assert.equal(solve({ ...base, wheels: [{ at: 10, dw: 50, T: 1000, kind: 'worm' }] }).error, 'wheel.kind');
  assert.equal(solve({ ...base, wheels: [{ at: 500, dw: 50, T: 1000 }] }).error, 'wheel.position');
  assert.equal(solve({ ...base, wheels: [{ at: 10, dw: 50, T: 1000, alpha: 90 }] }).error, 'wheel.alpha');
  assert.equal(solve({ ...base, wheels: [{ at: 10, dw: 50, T: 1000, beta: 100 }] }).error, 'wheel.beta');
  assert.equal(solve({ ...base, wheels: [{ at: 10, dw: 50, T: 1000, hand: 0 }] }).error, 'wheel.hand');
});

// ---------------------------------------------------------------------------------------------
// f3-3-2: многоопорные эпюры, углы перекоса в опорах и прогибы под венцами (упругая линия)
// ---------------------------------------------------------------------------------------------

const inertia = (d) => (Math.PI * d ** 4) / 64;

test('f3-3-2: балка на двух опорах — прогиб под венцом и угол перекоса по аналитике', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const d = 30;
  const L = 300;
  const dw = 200;
  const T = 400000;
  const F = (2 * T) / dw;
  const out = solve({
    steps: [{ d, L }],
    supports: [0, L],
    wheels: [{ kind: 'belt', at: L / 2, dw, T, phi: 0 }],
    material: { E, yield: YIELD },
  });
  assert.equal(out.ok, true, out.error);
  assert.equal(out.deflections.length, 1);
  const expectedDef = (F * L ** 3) / (48 * E * inertia(d));
  assert.ok(Math.abs(out.deflections[0].deflection - expectedDef) <= expectedDef * 1e-6, `прогиб ${out.deflections[0].deflection}, ждали ${expectedDef}`);
  assert.equal(out.deflections[0].at, L / 2);
  assert.ok(Math.abs(out.misalignment.length) === 2, 'два угла перекоса');
  const expectedAngle = (F * L ** 2) / (16 * E * inertia(d));
  for (const m of out.misalignment) {
    assert.ok(Math.abs(m.theta - expectedAngle) <= expectedAngle * 1e-6, `угол ${m.theta}, ждали ${expectedAngle}`);
  }
});

test('f3-3-2: консольный вал — прогиб свободного торца F·L³/(3·E·I)', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const d = 35;
  const L = 250;
  const dw = 200;
  const T = 100000;
  const F = (2 * T) / dw;
  const out = solve({
    steps: [{ d, L }],
    supports: [],
    wheels: [{ kind: 'belt', at: L, dw, T, phi: 0 }],
    material: { E, yield: YIELD },
  });
  assert.equal(out.ok, true, out.error);
  const expected = (F * L ** 3) / (3 * E * inertia(d));
  assert.ok(Math.abs(out.deflections[0].deflection - expected) <= expected * 1e-6, `прогиб ${out.deflections[0].deflection}, ждали ${expected}`);
  assert.equal(out.misalignment, undefined);
});

test('f3-3-2: многоопорный вал — прогиб, три угла перекоса и проверки по пределам', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const d = 40;
  const L = 300;
  const dw = 200;
  const T = 300000;
  const F = (2 * T) / dw;
  const scene = {
    steps: [{ d, L }],
    supports: [0, L / 2, L],
    wheels: [{ kind: 'belt', at: L / 3, dw, T, phi: 0 }],
    material: { E, yield: YIELD },
    misalignment_limit: 1e-4,
    deflection_limit: 1,
  };
  const out = solve(scene);
  assert.equal(out.ok, true, out.error);
  assert.equal(out.misalignment.length, 3);
  assert.equal(out.deflections.length, 1);
  const sum = out.reactions.reduce((s, r) => s + r.Fz, 0);
  assert.ok(Math.abs(sum + F) <= 1e-6, `сумма реакций ${sum}`);
  assert.equal(out.checks.length, 4);
  assert.ok(out.checks.every((c) => typeof c.passed === 'boolean'), 'у проверки есть исход');
  assert.ok(out.deflections[0].deflection <= 1, `прогиб ${out.deflections[0].deflection}`);
  const strict = solve({ ...scene, misalignment_limit: 1e-9 });
  assert.ok(strict.checks.some((c) => c.kind === 'misalignment' && c.passed === false), 'жёсткий предел не пройден');
});

// ---------------------------------------------------------------------------------------------
// f3-3-3: концентраторы напряжений ГОСТ 25.504 (K_sigma, K_tau, epsilon) и усталостный запас n
// ---------------------------------------------------------------------------------------------

// Узлы кривых картины мира (Rita/kb/99-eng-knowledge-shaft-joint.sql) — для независимого пересчёта.
const CURVES = {
  Ks_shoulder: [[0.02, 2.35], [0.05, 1.85], [0.10, 1.45]],
  Kt_shoulder: [[0.02, 1.85], [0.05, 1.50], [0.10, 1.25]],
  Ks_keyway: [[0.00, 1.60], [0.10, 1.85], [0.20, 2.10]],
  Kt_keyway: [[0.00, 1.35], [0.10, 1.55], [0.20, 1.75]],
  eps_sigma: [[10, 0.92], [30, 0.82], [60, 0.72]],
  eps_tau: [[10, 0.95], [30, 0.87], [60, 0.79]],
  beta: [[0.4, 0.95], [1.6, 0.90], [6.3, 0.80], [12.5, 0.72]],
};

/** Линейная интерполяция внутри узлов; вне узлов — null. */
function lerpCurve(points, x) {
  if (x < points[0][0] - 1e-9 || x > points[points.length - 1][0] + 1e-9) return null;
  for (let i = 1; i < points.length; i++) {
    if (x <= points[i][0] + 1e-9) {
      const [x0, y0] = points[i - 1];
      const [x1, y1] = points[i];
      return y0 + ((x - x0) / (x1 - x0)) * (y1 - y0);
    }
  }
  return points[points.length - 1][1];
}

/** Запас по ГОСТ 25.504 — независимо от PHP. */
function refFatigue({ sigmaA, tauA, tauM, Ks, Kt, es, et, beta, sigma1, tau1, psiS, psiT }) {
  const denS = (Ks / (es * beta)) * sigmaA + psiS * 0;
  const denT = (Kt / (et * beta)) * tauA + psiT * tauM;
  const nS = sigma1 / denS;
  const nT = tau1 / denT;
  return { nS, nT, n: (nS * nT) / Math.sqrt(nS * nS + nT * nT) };
}

function closeTo(actual, expected, rel = 1e-9, label = '') {
  assert.ok(Number.isFinite(actual), `${label} не число: ${actual}`);
  assert.ok(Math.abs(actual - expected) <= Math.max(1e-9, Math.abs(expected) * rel),
    `${label}: ${actual}, ждали ${expected}`);
}

/** Вал со ступенью 30→45, двумя опорами, моментом T и силой F посередине (M = F·L/4). */
function fatigueScene(overrides = {}) {
  const T = 100000;
  return {
    steps: [{ d: 30, L: 100 }, { d: 45, L: 100 }],
    supports: [0, 200],
    loads: [{ at: 0, T }, { at: 100, Fy: -1000 }, { at: 200, T: -T }],
    material: { E, yield: YIELD, id: 'mat:45' },
    fatigue: { roughness_ra: 1.6, torque_cycle: 'reversing', sites: [{ at: 100, kind: 'shoulder', r: 3 }] },
    ...overrides,
  };
}

test('f3-3-3: галтель — K_sigma, K_tau, epsilon из кривых и запас n по ГОСТ 25.504', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const out = solve(fatigueScene());
  assert.equal(out.ok, true, out.error);
  const f = out.fatigue;
  assert.equal(f.ok, true);
  assert.equal(f.material, 'mat:45');
  assert.equal(f.sigma_1, 305);
  assert.equal(f.tau_1, 176);
  closeTo(f.psi_sigma, 0.1, 1e-12, 'psi_sigma');
  closeTo(f.psi_tau, 0.05, 1e-12, 'psi_tau');

  const d = 30;
  const M = (1000 * 200) / 4;
  const W = (Math.PI * d ** 3) / 32;
  const Wp = (Math.PI * d ** 3) / 16;
  const sigmaA = M / W;
  const tauA = 100000 / Wp;
  const ref = refFatigue({
    sigmaA, tauA, tauM: 0,
    Ks: 1.45, Kt: 1.25, es: 0.82, et: 0.87, beta: 0.90,
    sigma1: 305, tau1: 176, psiS: 0.1, psiT: 0.05,
  });

  assert.equal(f.sites.length, 1);
  const site = f.sites[0];
  assert.equal(site.at, 100);
  assert.equal(site.kind, 'shoulder');
  assert.equal(site.d, 30);
  closeTo(site.ratio, 0.1, 1e-12, 'r/d');
  closeTo(site.K_sigma, 1.45, 1e-12, 'K_sigma');
  closeTo(site.K_tau, 1.25, 1e-12, 'K_tau');
  closeTo(site.epsilon_sigma, 0.82, 1e-12, 'epsilon_sigma');
  closeTo(site.epsilon_tau, 0.87, 1e-12, 'epsilon_tau');
  closeTo(site.beta, 0.90, 1e-12, 'beta');
  closeTo(site.sigma_a, sigmaA, 1e-9, 'sigma_a');
  closeTo(site.tau_a, tauA, 1e-9, 'tau_a');
  closeTo(site.n_sigma, ref.nS, 1e-9, 'n_sigma');
  closeTo(site.n_tau, ref.nT, 1e-9, 'n_tau');
  closeTo(site.safety, ref.n, 1e-9, 'safety');

  assert.equal(f.governing, 0);
  closeTo(f.min_safety, ref.n, 1e-9, 'min_safety');
  closeTo(f.required_safety, 1.5, 1e-12, 'required_safety');
  const check = out.checks.find((c) => c.kind === 'fatigue');
  assert.ok(check, 'нет проверки усталости');
  assert.equal(check.standard, 'gost25.504-82');
  assert.equal(check.passed, true);
});

test('f3-3-3: между узлами кривой — линейная интерполяция (r/d = 0,075)', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const out = solve(fatigueScene({ fatigue: { roughness_ra: 1.6, torque_cycle: 'reversing', sites: [{ at: 100, kind: 'shoulder', r: 2.25 }] } }));
  const site = out.fatigue.sites[0];
  closeTo(site.K_sigma, lerpCurve(CURVES.Ks_shoulder, 0.075), 1e-12, 'K_sigma(-)');
  closeTo(site.K_tau, lerpCurve(CURVES.Kt_shoulder, 0.075), 1e-12, 'K_tau(-)');
  closeTo(site.K_sigma, 1.65, 1e-12, 'K_sigma');
  closeTo(site.K_tau, 1.375, 1e-12, 'K_tau');
});

test('f3-3-3: за узлом кривой — явный отказ, без экстраполяции', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const out = solve(fatigueScene({ fatigue: { sites: [{ at: 100, kind: 'shoulder', r: 4.5 }] } }));
  assert.equal(out.ok, true, out.error);
  assert.equal(out.fatigue.ok, true);
  const site = out.fatigue.sites[0];
  closeTo(site.ratio, 0.15, 1e-12, 'r/d');
  assert.equal(site.error, 'fatigue.k_sigma');
  assert.equal(out.fatigue.min_safety, null);
  assert.ok(!(out.checks ?? []).some((c) => c.kind === 'fatigue'), 'проверка не выдумывается без запаса');
});

test('f3-3-3: диаметр вне масштабной кривой — отказ, шпоночный паз — K_sigma и K_tau паза', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const small = solve(fatigueScene({ fatigue: { sites: [{ at: 50, kind: 'none', d: 8 }] } }));
  assert.equal(small.fatigue.sites[0].error, 'fatigue.epsilon_sigma');

  const key = solve(fatigueScene({ fatigue: { beta: 1.0, sites: [{ at: 50, kind: 'keyway', depth: 3 }] } }));
  assert.equal(key.ok, true, key.error);
  const site = key.fatigue.sites[0];
  closeTo(site.K_sigma, lerpCurve(CURVES.Ks_keyway, 0.1), 1e-12, 'K_sigma паза');
  closeTo(site.K_tau, lerpCurve(CURVES.Kt_keyway, 0.1), 1e-12, 'K_tau паза');
  closeTo(site.K_sigma, 1.85, 1e-12, 'K_sigma паза');
  const sigmaA = (500 * 50) / ((Math.PI * 30 ** 3) / 32);
  const tauHalf = 100000 / (2 * ((Math.PI * 30 ** 3) / 16));
  const ref = refFatigue({
    sigmaA, tauA: tauHalf, tauM: tauHalf,
    Ks: 1.85, Kt: 1.55, es: 0.82, et: 0.87, beta: 1.0,
    sigma1: 305, tau1: 176, psiS: 0.1, psiT: 0.05,
  });
  closeTo(site.tau_a, tauHalf, 1e-9, 'tau_a паза');
  closeTo(site.tau_m, tauHalf, 1e-9, 'tau_m паза');
  closeTo(site.safety, ref.n, 1e-9, 'запас паза');
});

test('f3-3-3: отнулевой цикл кручения (pulsating) — psi_tau входит в запас', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const out = solve(fatigueScene({ fatigue: { roughness_ra: 1.6, torque_cycle: 'pulsating', sites: [{ at: 100, kind: 'shoulder', r: 3 }] } }));
  const site = out.fatigue.sites[0];
  const sigmaA = 50000 / ((Math.PI * 30 ** 3) / 32);
  const half = 100000 / (2 * ((Math.PI * 30 ** 3) / 16));
  const ref = refFatigue({
    sigmaA, tauA: half, tauM: half,
    Ks: 1.45, Kt: 1.25, es: 0.82, et: 0.87, beta: 0.90,
    sigma1: 305, tau1: 176, psiS: 0.1, psiT: 0.05,
  });
  closeTo(site.tau_a, half, 1e-9, 'tau_a');
  closeTo(site.tau_m, half, 1e-9, 'tau_m');
  closeTo(site.safety, ref.n, 1e-9, 'запас отнулевого цикла');
  assert.ok(Math.abs(site.safety - out.fatigue.min_safety) <= 1e-12, 'min_safety = запас единственного участка');
});

test('f3-3-3: нет материала — отказ блока усталости, расчёт вала цел', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const scene = fatigueScene();
  delete scene.material.id;
  scene.fatigue = { sites: [{ at: 100, kind: 'shoulder', r: 3 }] };
  const out = solve(scene);
  assert.equal(out.ok, true, out.error);
  assert.equal(out.fatigue.ok, false);
  assert.equal(out.fatigue.error, 'fatigue.material');
  assert.ok(out.max_stress > 0, 'упругий расчёт не тронут');

  const absent = solve({ steps: [{ d: 30, L: 200 }], supports: [], loads: [{ at: 200, Fy: -1000 }], material: { E, yield: YIELD } });
  assert.equal(absent.fatigue, undefined, 'без блока fatigue усталость не выдумывается');
});

// ---------------------------------------------------------------------------------------------
// f3-3-4: ресурс подшипников L10h по ГОСТ 18855, автоподбор из справочника и порт solver.shaft
// ---------------------------------------------------------------------------------------------

// Коэффициенты эквивалентной нагрузки из Rita/kb/99-repair-bearing.sql — для независимого пересчёта.
const BEARING_FACTORS = {
  bearing_ball: [
    { fa_c0_max: 0.025, e: 0.22, X: 0.56, Y: 2.0 },
    { fa_c0_max: 0.04, e: 0.24, X: 0.56, Y: 1.8 },
    { fa_c0_max: 0.07, e: 0.27, X: 0.56, Y: 1.6 },
    { fa_c0_max: 0.13, e: 0.31, X: 0.56, Y: 1.4 },
    { fa_c0_max: 0.25, e: 0.37, X: 0.56, Y: 1.2 },
    { fa_c0_max: 0.50, e: 0.44, X: 0.56, Y: 1.0 },
  ],
  bearing_taper: [{ fa_c0_max: 1.0, e: 0.35, X: 0.40, Y: 1.7 }],
  bearing_spherical: [{ fa_c0_max: 1.0, e: 0.30, X: 1.0, Y: 2.5 }],
};

/** Коэффициент по отношению Fa/C0 — первая строка с fa_c0_max ≥ ratio. */
function bearingFactor(kind, ratio) {
  const list = BEARING_FACTORS[kind];
  for (const row of list) if (ratio <= row.fa_c0_max + 1e-12) return row;
  return list[list.length - 1];
}

/** Эквивалентная динамическая нагрузка P = X·Fr + Y·Fa при Fa/Fr > e, иначе P = Fr (чисто осевая — Y·Fa). */
function equivLoad(fr, fa, fac) {
  if (fr <= 1e-6) return fac.Y * fa;
  return fa / fr > fac.e ? fac.X * fr + fac.Y * fa : fr;
}

const bearingBase = () => ({
  steps: [{ d: 30, L: 200 }],
  supports: [0, 200],
  loads: [{ at: 100, Fy: -3000 }],
  material: { E, yield: YIELD },
});

test('f3-3-4: две опоры без осевой силы — L10h шарикоподшипника 6206 по ГОСТ 18855', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const out = solve({ ...bearingBase(), bearings: { rpm: 1500, hours: 10000, kind: 'ball' } });
  assert.equal(out.ok, true, out.error);
  assert.equal(out.bearings.ok, true, out.bearings.error);
  assert.equal(out.bearings.kind, 'ball');
  assert.equal(out.bearings.required_hours, 10000);
  assert.equal(out.bearings.items.length, 2);
  for (const item of out.bearings.items) {
    assert.equal(item.id, 'std:brg_6206');
    assert.equal(item.kind, 'bearing_ball');
    assert.equal(item.standard, 'GOST 8338-75');
    assert.equal(item.C, 19500);
    assert.equal(item.C0, 11200);
    closeTo(item.Fr, 1500, 1e-9, 'Fr');
    assert.equal(item.Fa, 0);
    assert.equal(item.P, 1500);
    assert.equal(item.P0, 1500);
    assert.equal(item.p, 3);
    const L10 = (19500 / 1500) ** 3;
    closeTo(item.L10, L10, 1e-9, 'L10');
    closeTo(item.L10h, (1e6 * L10) / (60 * 1500), 1e-9, 'L10h');
    closeTo(item.static_safety, 11200 / 1500, 1e-9, 'запас по C0');
    assert.equal(item.passed, true);
  }
  const life = out.checks.find((c) => c.kind === 'bearing');
  assert.ok(life, 'нет проверки ресурса');
  assert.equal(life.standard, 'gost18855-2013');
  assert.equal(life.passed, true);
  const stat = out.checks.find((c) => c.kind === 'bearing_static');
  assert.ok(stat, 'нет проверки статической грузоподъёмности');
  assert.equal(stat.passed, true);
});

test('f3-3-4: автоподбор — самый лёгкий достаточный; вид taper берёт конический 30208', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const scene = {
    steps: [{ d: 40, L: 300 }],
    supports: [0, 300],
    loads: [{ at: 150, Fy: -2000 }],
    material: { E, yield: YIELD },
  };
  const auto = solve({ ...scene, bearings: { rpm: 1500, hours: 10000, kind: 'auto' } });
  assert.equal(auto.bearings.ok, true, auto.bearings.error);
  assert.equal(auto.bearings.items[0].id, 'std:brg_6208', 'самый лёгкий достаточный — 6208');
  assert.equal(auto.bearings.items[0].kind, 'bearing_ball');

  const taper = solve({ ...scene, bearings: { rpm: 1500, hours: 10000, kind: 'taper' } });
  assert.equal(taper.bearings.ok, true, taper.bearings.error);
  const item = taper.bearings.items[0];
  assert.equal(item.id, 'std:brg_30208');
  assert.equal(item.kind, 'bearing_taper');
  closeTo(item.p, 10 / 3, 1e-12, 'показатель роликового');
  const L10 = (68000 / 1000) ** (10 / 3);
  closeTo(item.L10, L10, 1e-9, 'L10 конического');
  closeTo(item.L10h, (1e6 * L10) / (60 * 1500), 1e-9, 'L10h конического');
});

test('f3-3-4: осевая сила колеса на несущей опоре — P = X·Fr + Y·Fa', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const spec = { at: 100, dw: 100, T: 500000, alpha: 20, beta: 15, phi: 0, hand: 1 };
  const out = solve({
    steps: [{ d: 30, L: 200 }],
    supports: [0, 200],
    wheels: [spec],
    material: { E, yield: YIELD },
    bearings: { rpm: 1500, hours: 10000, kind: 'ball' },
  });
  assert.equal(out.bearings.ok, true, out.bearings.error);
  const fa = Math.abs(out.wheels[0].Fa);
  assert.ok(fa > 0, 'колесо даёт осевую силу');
  assert.equal(out.bearings.items[0].Fa, fa, 'несущая опора держит осевую силу');
  assert.equal(out.bearings.items[1].Fa, 0);
  const fac = bearingFactor('bearing_ball', fa / 11200);
  closeTo(out.bearings.items[0].e, fac.e, 1e-12, 'e');
  closeTo(out.bearings.items[0].Y, fac.Y, 1e-12, 'Y');
  const Fr = Math.hypot(out.reactions[0].Fy, out.reactions[0].Fz);
  const P = equivLoad(Fr, fa, fac);
  closeTo(out.bearings.items[0].P, P, 1e-9, 'P');
  const L10 = (19500 / P) ** 3;
  closeTo(out.bearings.items[0].L10h, (1e6 * L10) / (60 * 1500), 1e-9, 'L10h');
  assert.equal(out.bearings.items[0].passed, false, '6206 не тянет требуемый ресурс');
});

test('f3-3-4: заданная осевая нагрузка по опорам и поправки a1, a23', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const out = solve({
    ...bearingBase(),
    bearings: { rpm: 1500, hours: 5000, kind: 'ball', axial: [0, 4000], a1: 0.9, a23: 0.8 },
  });
  assert.equal(out.bearings.ok, true, out.bearings.error);
  assert.equal(out.bearings.items[0].Fa, 0);
  assert.equal(out.bearings.items[1].Fa, 4000);
  const fac = bearingFactor('bearing_ball', 4000 / 11200);
  assert.equal(fac.Y, 1.0);
  const P = equivLoad(1500, 4000, fac);
  closeTo(out.bearings.items[1].P, P, 1e-9, 'P');
  const L10 = (19500 / P) ** 3;
  closeTo(out.bearings.items[1].L10h, (1e6 * L10) / (60 * 1500) * 0.9 * 0.8, 1e-9, 'L10h с поправкой');
});

test('f3-3-4: ошибки блока названы кодом; без блока ресурс не выдумывается', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const base = bearingBase();
  assert.equal(solve({ ...base, bearings: { hours: 10000 } }).bearings.error, 'bearing.rpm');
  assert.equal(solve({ ...base, bearings: { rpm: 1500 } }).bearings.error, 'bearing.hours');
  assert.equal(solve({ ...base, bearings: { rpm: 1500, hours: 10000, kind: 'worm' } }).bearings.error, 'bearing.kind');
  const noBore = solve({
    steps: [{ d: 13, L: 200 }], supports: [0, 200], loads: [{ at: 100, Fy: -3000 }],
    material: { E, yield: YIELD }, bearings: { rpm: 1500, hours: 10000 },
  });
  assert.equal(noBore.bearings.ok, false);
  assert.equal(noBore.bearings.items[0].error, 'bearing.bore');
  assert.equal(solve(base).bearings, undefined, 'без блока bearings ресурс не считается');
});
