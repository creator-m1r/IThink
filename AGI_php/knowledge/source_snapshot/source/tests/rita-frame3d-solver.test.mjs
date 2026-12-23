// Пространственная стержневая рама (RitaFrame3DSolver): 12 степеней свободы стержня — растяжение, кручение и
// изгиб в двух плоскостях; направляющие косинусы без вырождения, Холецкий с детектором механизма.
// Единицы — мм, Н, МПа. Запуск: node --test Rita/tests/rita-frame3d-solver.test.mjs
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
const G = 80000;
const A = 2000;
const Iy = 400000;
const Iz = 400000;
const J = 800000;
const L = 1000;
const section = { E, G, A, Iy, Iz, J };

function solve(scene) {
  const memDir = path.join(os.tmpdir(), `rita-frame3d-${process.pid}-${Date.now()}-${Math.random().toString(36).slice(2)}`);
  mkdirSync(memDir, { recursive: true });
  try {
    const code = `
      require 'Rita/brain/infra/RitaMemory.php';
      require 'Rita/brain/competences/engineering/solvers/RitaFrame3DSolver.php';
      $m = RitaMemory::open(':memory:');
      $m->deploy(null, getenv('RITA_MEMORY_DIR'));
      $scene = json_decode(stream_get_contents(STDIN), true);
      echo json_encode((new RitaFrame3DSolver($m))->solve($scene), JSON_UNESCAPED_UNICODE);`;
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

function console3d(direction, load, forceAxis) {
  const nodes = [[0, 0, 0]];
  const end = direction.map((value) => value * L);
  nodes.push(end);
  return {
    nodes,
    elements: [{ i: 0, j: 1, ...section }],
    supports: [{ node: 0, fix: ['ux', 'uy', 'uz', 'rx', 'ry', 'rz'] }],
    loads: [{ node: 1, [forceAxis]: load }],
  };
}

test('консоль вдоль X, сила fy: прогиб F·L³/(3EIz) и усилие N', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const out = solve(console3d([1, 0, 0], -1000, 'fy'));
  assert.equal(out.ok, true, out.error || JSON.stringify(out.mechanism));
  const expected = (1000 * L ** 3) / (3 * E * Iz);
  assert.ok(Math.abs(Math.abs(out.displacements[1][1]) - expected) <= expected * 0.01, `прогиб ${out.displacements[1][1]}, ждали ${expected}`);
  assert.ok(Math.abs(out.reactions[0][1] - 1000) <= 1e-6, `реакция ${out.reactions[0][1]}`);
  assert.ok(Math.abs(out.forces[0].Mz[0]) > 0, 'момент Mz в начале');
});

test('консоль вдоль X, момент mx: угол закручивания T·L/(GJ)', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const out = solve(console3d([1, 0, 0], 1e6, 'mx'));
  assert.equal(out.ok, true, out.error || JSON.stringify(out.mechanism));
  const expected = (1e6 * L) / (G * J);
  assert.ok(Math.abs(Math.abs(out.displacements[1][3]) - expected) <= expected * 0.01, `угол ${out.displacements[1][3]}, ждали ${expected}`);
  assert.ok(Math.abs(out.forces[0].T[0] - 1e6) <= 1e6 * 1e-6, `крутящий момент ${out.forces[0].T[0]}`);
});

test('консоль вдоль X, сила fx: удлинение F·L/(EA)', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const out = solve(console3d([1, 0, 0], 1000, 'fx'));
  assert.equal(out.ok, true, out.error || JSON.stringify(out.mechanism));
  const expected = (1000 * L) / (E * A);
  assert.ok(Math.abs(Math.abs(out.displacements[1][0]) - expected) <= expected * 1e-6, `удлинение ${out.displacements[1][0]}, ждали ${expected}`);
  assert.ok(Math.abs(out.forces[0].N[0] - 1000) <= 1e-6, `осевое усилие ${out.forces[0].N[0]}`);
  assert.ok(Math.abs(out.forces[0].My[1]) <= 1e-9 && Math.abs(out.forces[0].Mz[1]) <= 1e-9, 'изгиба нет');
});

test('вертикальная консоль вдоль Z, сила fx: прогиб F·L³/(3EI) без вырождения осей', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const out = solve(console3d([0, 0, 1], -1000, 'fx'));
  assert.equal(out.ok, true, out.error || JSON.stringify(out.mechanism));
  assert.ok(Number.isFinite(out.displacements[1][0]), `перемещение ${out.displacements[1][0]}`);
  const expected = (1000 * L ** 3) / (3 * E * Iy);
  assert.ok(Math.abs(Math.abs(out.displacements[1][0]) - expected) <= expected * 0.02, `прогиб ${out.displacements[1][0]}, ждали ${expected}`);
});

test('отказы: неизвестная степень свободы, нулевое сечение, нулевая длина', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const base = console3d([1, 0, 0], -1000, 'fy');

  const badDof = structuredClone(base);
  badDof.supports[0].fix.push('q');
  assert.equal(solve(badDof).error, 'support.dof');

  const badSection = structuredClone(base);
  badSection.elements[0].Iy = 0;
  assert.equal(solve(badSection).error, 'element.section');

  const badLength = structuredClone(base);
  badLength.nodes[1] = [0, 0, 0];
  assert.equal(solve(badLength).error, 'element.length');
});