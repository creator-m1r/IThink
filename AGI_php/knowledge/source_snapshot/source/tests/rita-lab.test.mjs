import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync, writeFileSync } from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import {
  planAngles, normalizeLinkage, grashof, fourBarPositions, linkEndpoints,
  sweepKinematics, sweepCollisions, sweepMoves, runKinematicsBench, nonAdjacentPairs,
} from '../../assets/js/cad/cad-kinematics-sweep.mjs';
import { compileCommands, sweepMechanismKinematics } from '../js/rita-compile.mjs';

const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;
const hasNode = spawnSync('node', ['-v'], { encoding: 'utf8' }).status === 0;
const repo = process.cwd();

function runPhp(code) {
  const memDir = path.join(os.tmpdir(), `rita-lab-${process.pid}-${Date.now()}`);
  try {
    const r = spawnSync('php', ['-d', 'memory_limit=1536M', '-r', code], {
      encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir }, timeout: 120000,
    });
    assert.equal(r.status, 0, r.stderr || r.stdout);
    return JSON.parse(r.stdout);
  } finally {
    rmSync(memDir, { recursive: true, force: true });
  }
}

test('планировщик опытов: углы и латинский гиперкуб без случайности, отбор по Парето, ошибка имени метрики', { skip: !hasPhp }, () => {
  const out = runPhp(`
    require 'Rita/brain/core/think/RitaThink.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $lab = new RitaLabDirector($mem, null);
    $f = ['shape.size.1' => [6, 16], 'shape.size.2' => [8, 20]];
    $out = [];
    $c = $lab->corners($f);
    $l = $lab->lhs($f, 5);
    $out['plan'] = ['corners' => count($c), 'lhs' => count($l), 'same' => $l === $lab->lhs($f, 5),
      'in_bounds' => array_reduce($l, function ($ok, $p) use ($f) {
        foreach ($f as $n => $b) if ($p['values'][$n] < $b[0] || $p['values'][$n] > $b[1]) return false;
        return $ok;
      }, true),
      'columns_unique' => (function () use ($l, $f) {
        foreach (array_keys($f) as $n) { $vals = array_column(array_column($l, 'values'), $n); if (count(array_unique($vals)) !== count($vals)) return false; }
        return true;
      })()];
    $runs = [
      ['values' => ['w' => 6], 'metrics' => ['safety' => 8.47, 'mass' => 0.0471]],
      ['values' => ['w' => 16], 'metrics' => ['safety' => 23.11, 'mass' => 0.1256]],
      ['values' => ['w' => 12], 'metrics' => ['safety' => 5.0, 'mass' => 0.09]],
    ];
    $ev = $lab->evaluate($runs, ['safety' => 1, 'mass' => -1]);
    $out['pick'] = ['best' => $ev['best']['values']['w'], 'pareto' => count($ev['pareto']),
      'ids' => array_column(array_column($ev['pareto'], 'values'), 'w')];
    try { $lab->evaluate($runs, ['safety' => 1, 'strength' => 1]); $out['strict'] = false; }
    catch (InvalidArgumentException) { $out['strict'] = true; }
    $id = $lab->record('s', 'fea', 'шире — прочнее', $f, $l);
    $out['record'] = ['id' => $id, 'saved' => $lab->plan($id) !== null, 'recent' => count($lab->recent('s'))];
    echo json_encode($out, JSON_UNESCAPED_UNICODE);
  `);

  assert.equal(out.plan.corners, 4, 'два фактора — четыре угла');
  assert.equal(out.plan.lhs, 5);
  assert.equal(out.plan.same, true, 'план воспроизводим');
  assert.equal(out.plan.in_bounds, true, 'точки в пределах факторов');
  assert.equal(out.plan.columns_unique, true, 'в столбце каждая доля ровно раз');
  assert.equal(out.pick.best, 16);
  assert.equal(out.pick.pareto, 2, 'недоминируемые: прочный и лёгкий');
  assert.deepEqual(out.pick.ids, [16, 6]);
  assert.equal(out.strict, true, 'неизвестная метрика — ошибка, а не «все равны»');
  assert.equal(out.record.saved, true);
  assert.ok(out.record.recent >= 1);
});

test('мост МКЭ без страницы: консольная балка сходится с аналитикой и с ядром src/fea', { skip: !hasNode }, () => {
  const dir = mkdtempSync(path.join(os.tmpdir(), 'rita-fea-'));
  try {
    const spec = (w) => ({ analysis: 'static', shape: { type: 'box', size: [100, 10, w] }, material: 'steel', element_mm: 2.5,
      supports: [{ face: '-x', mode: 'fixed' }], loads: [{ face: '+x', kind: 'force', force: [0, 0, -100] }] });
    const run = (w) => {
      const file = path.join(dir, `s${w}.json`);
      writeFileSync(file, JSON.stringify(spec(w)));
      const r = spawnSync('node', ['Rita/tools/fea-headless.mjs', `--spec=${file}`], { cwd: repo, encoding: 'utf8', timeout: 120000 });
      assert.equal(r.status, 0, r.stderr || r.stdout);
      return JSON.parse(r.stdout);
    };
    const thin = run(10), wide = run(20);
    // Аналитика: δ = F·L³ / (3·E·I), I = b·h³/12 (h — высота 10 мм, b — ширина).
    const I = (w) => w * Math.pow(10, 3) / 12;
    const delta = (w) => 100 * Math.pow(100, 3) / (3 * 210000 * I(w));
    assert.ok(thin.static.converged, 'расчёт сошёлся');
    assert.ok(thin.elements > 100, 'сетка не пустая');
    assert.ok(Math.abs(thin.static.reaction_n[2] - 100) < 0.01, 'реакция равна нагрузке');
    assert.ok(thin.static.safety > 1.5, 'запас есть');
    assert.ok(Math.abs(thin.static.max_disp_mm - delta(10)) / delta(10) < 0.2, 'прогиб сходится с аналитикой (20 %)');
    assert.ok(wide.static.max_disp_mm < thin.static.max_disp_mm, 'шире балка — меньше прогиб');
    assert.ok(wide.static.mass_kg > thin.static.mass_kg, 'шире балка — больше масса');
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});

test('планировщик DoE: Бокс — Бенкен, поверхность отклика, дихотомия и сходимость сетки', { skip: !hasPhp }, () => {
  const out = runPhp(`
    require 'Rita/brain/core/think/RitaThink.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $lab = new RitaLabDirector($mem, null);
    $f2 = ['a' => [6, 16], 'b' => [10, 20]];
    $f3 = ['a' => [6, 16], 'b' => [10, 20], 'c' => [0, 4]];
    $out = [];
    $p2 = $lab->boxBehnken($f2, 3);
    $p3 = $lab->boxBehnken($f3, 3);
    $levels = array_map(fn($p) => $p['values']['a'], $p3);
    sort($levels);
    $out['bb'] = ['two' => count($p2), 'three' => count($p3),
      'center2' => $p2[count($p2) - 1]['values'],
      'edge3' => $p3[0]['values'],
      'levels' => array_values(array_unique($levels)),
      'same' => $p3 === $lab->boxBehnken($f3, 3)];
    // Синтетический отклик y = 2 + 3x − 1,5z + 4xz в кодированных -1..+1: малые квадраты обязаны вернуть эти числа.
    $runs = [];
    foreach ($p3 as $pt) {
      $x = ($pt['values']['a'] - 11) / 5; $z = ($pt['values']['c'] - 2) / 2;
      $runs[] = ['values' => $pt['values'], 'metrics' => ['y' => 2 + 3 * $x - 1.5 * $z + 4 * $x * $z]];
    }
    $m = $lab->fitQuadratic($runs, 'y', $f3);
    $out['fit'] = ['b_a' => round($m['coeff']['b_a'], 9), 'lin_c' => round($m['coeff']['b_c'], 9),
      'inter' => round($m['coeff']['b_a:c'], 9), 'b0' => round($m['coeff']['b0'], 9),
      'predict' => $lab->predictQuadratic($m, ['a' => 16, 'b' => 20, 'c' => 4]),
      'short' => $lab->fitQuadratic(array_slice($runs, 0, 3), 'y', $f3) === null];
    $d = $lab->dichotomy(['w' => [6, 16]], fn($x) => $x >= 7.3, 5);
    $di = $lab->dichotomy(['w' => [6, 16]], fn($x) => false, 5);
    $dl = $lab->dichotomy(['w' => [6, 16]], fn($x) => true, 5);
    $out['dich'] = ['found' => $d['found'], 'probes' => $d['probes'], 'verdict' => $d['verdict'],
      'trace' => array_column(array_column($d['points'], 'values'), 'w'),
      'infeasible' => [$di['found'], $di['verdict'], $di['probes']],
      'low' => [$dl['found'], $dl['probes']]];
    $out['mesh'] = [
      'ok' => $lab->meshConvergence(['metrics' => ['p99' => 100.0]], ['metrics' => ['p99' => 104.0]], 0.08),
      'sens' => $lab->meshConvergence(['metrics' => ['p99' => 100.0]], ['metrics' => ['p99' => 110.0]], 0.08),
      'refined' => $lab->refineMesh(['element_mm' => 5.0], 1.5)['element_mm']];
    foreach ([[['a' => [1, 2]], 3], [$f3 + ['d' => [0, 1]], 3]] as [$fac, $c]) {
      try { $lab->boxBehnken($fac, $c); $out['reject'][] = false; } catch (InvalidArgumentException) { $out['reject'][] = true; }
    }
    echo json_encode($out, JSON_UNESCAPED_UNICODE);
  `);

  assert.equal(out.bb.two, 7, 'два фактора — четыре угла и три центра');
  assert.equal(out.bb.three, 15, 'три фактора — двенадцать рёбер и три центра');
  assert.deepEqual(out.bb.center2, { a: 11, b: 15 }, 'центр — середина каждого фактора');
  assert.deepEqual(out.bb.edge3, { a: 6, b: 10, c: 2 }, 'ребро — два фактора на границах, третий в середине');
  assert.deepEqual(out.bb.levels, [6, 11, 16], 'уровни фактора: низ, середина, верх');
  assert.equal(out.bb.same, true, 'план воспроизводим');
  assert.equal(out.fit.b_a, 3, 'линейный коэффициент по a');
  assert.equal(out.fit.lin_c, -1.5, 'линейный коэффициент по c');
  assert.equal(out.fit.inter, 4, 'коэффициент парного члена a:c');
  assert.equal(out.fit.b0, 2);
  assert.equal(out.fit.predict, 7.5, 'поверхность в углу: 2 + 3 − 1,5 + 4');
  assert.equal(out.fit.short, true, 'короткий план — null, а не выдумка');
  assert.equal(out.dich.found, 8.5, 'дихотомия сходится за 5 проб');
  assert.equal(out.dich.probes, 5);
  assert.equal(out.dich.verdict, 'confirmed');
  assert.deepEqual(out.dich.trace, [16, 6, 11, 8.5, 7.25], 'ход проб: верх, низ, половины остатка');
  assert.deepEqual(out.dich.infeasible, [null, 'infeasible', 1], 'нет решения — одна проба и отказ');
  assert.deepEqual(out.dich.low, [6, 2], 'нижняя граница проходит — две пробы');
  assert.equal(out.mesh.ok.verdict, 'confirmed');
  assert.equal(out.mesh.ok.delta, 0.04);
  assert.equal(out.mesh.sens.verdict, 'mesh_sensitive');
  assert.equal(out.mesh.sens.delta, 0.1);
  assert.equal(out.mesh.sens.conserve, 1.1, 'консервативный множитель к грубой сетке');
  assert.equal(out.mesh.refined, 3.333333, 'сгущение сетки делит element_mm на 1,5');
  assert.deepEqual(out.reject, [true, true], 'Бокс — Бенкен — только 2–3 фактора');
});

test('факторный опыт box-behnken через lab.php: пять точек, центр и контроль сходимости сетки', { skip: !hasPhp || !hasNode }, () => {
  const dir = mkdtempSync(path.join(os.tmpdir(), 'rita-lab-bb-'));
  try {
    const base = { analysis: 'static', shape: { type: 'box', size: [100, 10, 10] }, material: 'steel', element_mm: 5,
      supports: [{ face: '-x', mode: 'fixed' }], loads: [{ face: '+x', kind: 'force', force: [0, 0, -100] }] };
    writeFileSync(path.join(dir, 'base.json'), JSON.stringify(base));
    writeFileSync(path.join(dir, 'factors.json'), JSON.stringify({ 'shape.size.1': [6, 16], 'shape.size.2': [8, 16] }));
    const r = spawnSync('php', ['Rita/tools/lab.php', 'run', `--spec=${path.join(dir, 'base.json')}`,
      `--factors=${path.join(dir, 'factors.json')}`, '--mode=box-behnken', '--centers=1', '--converge', '--session=bbtest',
      `--db=${path.join(dir, 'b.sqlite')}`],
      { cwd: repo, encoding: 'utf8', timeout: 240000, env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: path.join(dir, 'mem') } });
    assert.equal(r.status, 0, r.stderr || r.stdout);
    const out = JSON.parse(r.stdout);
    assert.equal(out.mode, 'box-behnken');
    assert.equal(out.runs.length, 5, 'два фактора: четыре угла и один центр');
    assert.ok(out.runs.every((x) => x.metrics.safety > 0), 'каждая точка посчитана');
    const center = out.runs.find((x) => x.values['shape.size.1'] === 11 && x.values['shape.size.2'] === 12);
    assert.ok(center, 'центральная точка на серединах');
    assert.ok(['confirmed', 'mesh_sensitive'].includes(out.mesh.verdict), 'приговор сходимости сетки');
    assert.ok(out.mesh.coarse > 0 && out.mesh.fine > 0, 'напряжение на обеих сетках');
    assert.match(out.plan, /^lp:/);
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});

test('дихотомия через lab.php: наименьшая проходящая толщина по одному фактору', { skip: !hasPhp || !hasNode }, () => {
  const dir = mkdtempSync(path.join(os.tmpdir(), 'rita-lab-dich-'));
  try {
    const base = { analysis: 'static', shape: { type: 'box', size: [100, 10, 10] }, material: 'steel', element_mm: 5,
      supports: [{ face: '-x', mode: 'fixed' }], loads: [{ face: '+x', kind: 'force', force: [0, 0, -100] }] };
    writeFileSync(path.join(dir, 'base.json'), JSON.stringify(base));
    writeFileSync(path.join(dir, 'factors.json'), JSON.stringify({ 'shape.size.1': [6, 16] }));
    const r = spawnSync('php', ['Rita/tools/lab.php', 'run', `--spec=${path.join(dir, 'base.json')}`,
      `--factors=${path.join(dir, 'factors.json')}`, '--mode=dichotomy', '--probes=4', '--min-safety=1.0', '--session=dichtest',
      `--db=${path.join(dir, 'b.sqlite')}`],
      { cwd: repo, encoding: 'utf8', timeout: 240000, env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: path.join(dir, 'mem') } });
    assert.equal(r.status, 0, r.stderr || r.stdout);
    const out = JSON.parse(r.stdout);
    assert.equal(out.mode, 'dichotomy');
    assert.equal(out.dichotomy.verdict, 'confirmed');
    assert.ok(out.dichotomy.found >= 6 && out.dichotomy.found <= 16, 'найденная ширина в пределах фактора');
    assert.ok(out.runs.length <= 4, 'не больше четырёх проб');
    const hit = out.runs.find((x) => x.values['shape.size.1'] === out.dichotomy.found);
    assert.ok(hit && hit.metrics.safety >= 1.0, 'найденная точка действительно проходит порог');
    assert.match(out.plan, /^lp:/);
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});

test('факторный опыт через инструмент lab.php: ширина балки, фронт Парето и запись плана', { skip: !hasPhp || !hasNode }, () => {
  const dir = mkdtempSync(path.join(os.tmpdir(), 'rita-lab-run-'));
  try {
    const base = { analysis: 'static', shape: { type: 'box', size: [100, 10, 10] }, material: 'steel', element_mm: 5,
      supports: [{ face: '-x', mode: 'fixed' }], loads: [{ face: '+x', kind: 'force', force: [0, 0, -100] }] };
    writeFileSync(path.join(dir, 'base.json'), JSON.stringify(base));
    writeFileSync(path.join(dir, 'factors.json'), JSON.stringify({ 'shape.size.1': [6, 16] }));
    const r = spawnSync('php', ['Rita/tools/lab.php', 'run', `--spec=${path.join(dir, 'base.json')}`,
      `--factors=${path.join(dir, 'factors.json')}`, '--mode=corners', '--session=labtest', `--db=${path.join(dir, 'b.sqlite')}`],
      { cwd: repo, encoding: 'utf8', timeout: 180000, env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: path.join(dir, 'mem') } });
    assert.equal(r.status, 0, r.stderr || r.stdout);
    const out = JSON.parse(r.stdout);
    assert.equal(out.runs.length, 2);
    const [thin, wide] = out.runs.sort((a, b) => a.values['shape.size.1'] - b.values['shape.size.1']);
    assert.ok(wide.metrics.safety > thin.metrics.safety, 'шире — прочнее');
    assert.ok(wide.metrics.disp < thin.metrics.disp, 'шире — жёстче');
    assert.equal(out.best.values['shape.size.1'], 16);
    assert.equal(out.pareto, 2, 'лёгкий и прочный недоминируемы');
    assert.match(out.plan, /^lp:/);
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});

// ── f8-4-2: кинематический стенд проворота механизмов (LabKinematics) ─────────────────────────────────

const GOOD = { ground: 100, links: { crank: 30, coupler: 110, rocker: 80 } };   // кривошип-коромысло по Грасгофу
const JAM = { ground: 100, links: { crank: 140, coupler: 90, rocker: 90 } };     // не по Грасгофу — заклинивание
const POOR = { ground: 60, links: { crank: 40, coupler: 100, rocker: 100 } };    // μ падает до 11,5° — мёртвая точка
const DOUBLE = { ground: 30, links: { crank: 100, coupler: 110, rocker: 100 } }; // двухкривошипный, звенья задевают
const near = (a, b, tol, label) => assert.ok(Math.abs(a - b) <= tol, `${label}: ${a} vs ${b}`);

test('сетка углов проворота φ = 0…360°: 73 точки, замкнутый цикл без повтора', () => {
  const plan = planAngles({});
  assert.equal(plan.count, 73, 'шаг 5° даёт 73 точки с обоими концами');
  assert.equal(plan.angles[0], 0);
  assert.equal(plan.angles.at(-1), 360);
  assert.equal(plan.closed, true);
  assert.equal(planAngles({ inclusive: false }).count, 72, 'замкнутый цикл: 360° не повторяет 0°');
  assert.equal(planAngles({ fromDeg: 0, toDeg: 90, stepDeg: 30 }).count, 4);
  assert.throws(() => planAngles({ stepDeg: 0 }), /положительное/);
  assert.throws(() => planAngles({ fromDeg: 90, toDeg: 0 }), /меньше/);
  assert.throws(() => sweepKinematics(GOOD, { angles: [] }), /непустой/);
});

test('четырёхзвенник: точные положения на 0/90/180° и классификация по Грасгофу', () => {
  const g = grashof(GOOD);
  assert.equal(g.grashof, true);
  assert.equal(g.kind, 'crank-rocker');
  assert.equal(g.shortest, 'crank');
  assert.equal(g.longest, 'coupler');
  assert.equal(g.sum, 140);
  assert.equal(g.other, 180);
  assert.equal(g.crankRotatable, true);
  assert.equal(grashof(JAM).grashof, false);
  assert.equal(grashof(JAM).kind, 'double-rocker');
  assert.equal(grashof(DOUBLE).kind, 'double-crank');

  const p0 = fourBarPositions(GOOD, 0);
  assert.equal(p0.ok, true);
  near(p0.A[0], 30, 1e-9, 'конец кривошипа A на 0°');
  near(p0.A[1], 0, 1e-9, 'A по оси');
  near(p0.B[0], 105.714285714, 1e-6, 'B по шатуну и коромыслу');
  near(p0.B[1], 79.795657393, 1e-6, 'B по высоте');
  near(p0.theta3Deg, 46.503387488, 1e-6, 'угол шатуна');
  near(p0.theta4Deg, 85.903956242, 1e-6, 'угол коромысла');
  near(p0.muDeg, 39.400568754, 1e-6, 'угол передачи');

  const p90 = fourBarPositions(GOOD, 90);
  near(p90.A[0], 0, 1e-9, 'A повёрнут на 90°');
  near(p90.A[1], 30, 1e-9, 'A вверх');
  near(p90.B[0], 97.992442018, 1e-6, 'B на 90°');
  near(p90.B[1], 79.974806727, 1e-6, 'B на 90°');
  near(p90.muDeg, 64.416998022, 1e-6, 'угол передачи на 90°');

  const p180 = fourBarPositions(GOOD, 180);
  near(p180.B[0], 56.923076923, 1e-6, 'B на 180°');
  near(p180.muDeg, 84.784091429, 1e-6, 'угол передачи на 180°');

  // Замыкание контура: длина шатуна A→B и коромысла O4→B сохраняются во всех положениях.
  for (const deg of [0, 90, 180, 270]) {
    const p = fourBarPositions(GOOD, deg);
    near(Math.hypot(p.B[0] - p.A[0], p.B[1] - p.A[1]), 110, 1e-6, `шатун ${deg}`);
    near(Math.hypot(p.B[0] - GOOD.ground, p.B[1]), 80, 1e-6, `коромысло ${deg}`);
  }
  const ends = linkEndpoints(GOOD, p0);
  assert.deepEqual(ends.crank, [[0, 0], [30, 0]]);
  assert.deepEqual(ends.rocker[0], [100, 0]);
});

test('проворот кривошипа-коромысла: полный оборот без мёртвых точек и заклинивания', () => {
  const sw = sweepKinematics(GOOD, {});
  assert.equal(sw.verdict, 'confirmed');
  assert.equal(sw.fullTurn, true);
  assert.equal(sw.counts.angles, 73);
  assert.equal(sw.counts.locked, 0);
  assert.equal(sw.counts.deadPoints, 0);
  near(sw.minMuDeg, 39.400569, 1e-5, 'наименьший угол передачи');
  assert.equal(sw.atMinMuDeg, 0, 'угол передачи минимален в крайнем положении кривошипа');
  assert.deepEqual(sw.locked, []);
});

test('не по Грасгофу: 33 несобираемых угла — приговор «заклинивание»', () => {
  const sw = sweepKinematics(JAM, {});
  assert.equal(sw.verdict, 'jamming');
  assert.equal(sw.fullTurn, false);
  assert.equal(sw.locked.length, 33);
  assert.equal(sw.locked[0].deg, 100, 'первое заклинивание на 100°');
  assert.equal(sw.locked[0].reason, 'out-of-range');
  assert.equal(sw.counts.locked, 33);
  assert.equal(sw.rows.find((r) => r.deg === 100).ok, false);
});

test('мёртвая точка: угол передачи ниже допуска помечает проворот', () => {
  const sw = sweepKinematics(POOR, {});
  assert.equal(sw.verdict, 'confirmed');
  near(sw.minMuDeg, 11.478341, 1e-5);
  assert.equal(sw.atMinMuDeg, 0);
  const flagged = sweepKinematics(POOR, { minTransmissionDeg: 15 });
  assert.equal(flagged.verdict, 'dead_point');
  assert.equal(flagged.deadPoints.length, 8);
  assert.equal(flagged.deadPoints[0].deg, 0);
  near(flagged.deadPoints[0].muDeg, 11.478341, 1e-5);
});

test('коллизии звеньев: двухкривошипный механизм задевает, кривошип-коромысло чист', () => {
  const clear = sweepCollisions(GOOD, sweepKinematics(GOOD, {}), { width: 8, jointRadius: 6, minGap: 3 });
  assert.equal(clear.verdict, 'clear');
  near(clear.minGap, 71.870459, 1e-4, 'наименьший зазор кривошип—коромысло');
  assert.deepEqual(clear.collisions, []);
  assert.deepEqual(nonAdjacentPairs(), [['crank', 'rocker']], 'проверяются только несоседние движущиеся звенья');

  const sd = sweepKinematics(DOUBLE, {});
  assert.equal(sd.verdict, 'confirmed', 'механизм проворачивается полностью');
  assert.equal(sd.grashof.kind, 'double-crank');
  const hit = sweepCollisions(DOUBLE, sd, { width: 8, jointRadius: 6, minGap: 3 });
  assert.equal(hit.verdict, 'collision');
  assert.equal(hit.collisions.length, 23);
  assert.deepEqual(hit.collisions[0].pair, ['crank', 'rocker']);
  near(hit.collisions[0].gap, 1.078775, 1e-4, 'зазор при первом задевании');
  assert.equal(hit.collisions[0].deg, 0);
});

test('ход звеньев — обычные параметры createMove; опыт стенда даёт приговор и плоскую таблицу', () => {
  const mv = sweepMoves(GOOD, 90);
  assert.equal(mv.ok, true);
  const crank = mv.moves.find((m) => m.body === 'crank');
  assert.equal(crank.rotateDeg, 90);
  assert.deepEqual(crank.axis, [0, 0, 1]);
  assert.ok(crank.translate.every((v) => Math.abs(v) < 1e-9), 'поворот вокруг собственного центра O2');
  const coupler = mv.moves.find((m) => m.body === 'coupler');
  near(coupler.rotateDeg, 19.482427068, 1e-6, 'доворот шатуна');
  assert.deepEqual(coupler.center, [0, 30, 0]);
  const rocker = mv.moves.find((m) => m.body === 'rocker');
  near(rocker.rotateDeg, 5.5340022, 1e-6, 'доворот коромысла');
  assert.equal(rocker.center[0], 100);

  const bench = runKinematicsBench({ linkage: GOOD });
  assert.equal(bench.verdict, 'confirmed');
  assert.equal(bench.rows.length, 73);
  assert.equal(bench.rows[0].deg, 0);
  assert.equal(bench.rows[0].locked, false);
  assert.equal(typeof bench.rows[0].muDeg, 'number');
  assert.equal(bench.summary.kind, 'crank-rocker');
  assert.equal(bench.summary.fullTurn, true);
  near(bench.summary.minMuDeg, 39.400569, 1e-5);
  assert.equal(runKinematicsBench({ linkage: JAM }).verdict, 'jamming');
  assert.equal(runKinematicsBench({ linkage: POOR, sweep: { minTransmissionDeg: 15 } }).verdict, 'dead_point');
  assert.equal(runKinematicsBench({ linkage: DOUBLE, collisions: { minGap: 3 } }).verdict, 'collision');
});

test('описание механизма проверяется: длины положительны, привод из трёх звеньев', () => {
  assert.throws(() => normalizeLinkage({ ground: -1, links: { crank: 30, coupler: 110, rocker: 80 } }), /положительное/);
  assert.throws(() => normalizeLinkage({ ground: 100, links: { crank: 0, coupler: 110, rocker: 80 } }), /положительное/);
  assert.throws(() => normalizeLinkage({ ground: 100, links: { crank: 30, coupler: 110, rocker: 80 }, drive: 'x' }), /drive/);
  assert.throws(() => normalizeLinkage({ ...GOOD, minGap: -1 }), /неотрицательное/);
  assert.throws(() => normalizeLinkage({ ...GOOD, jointRadius: -1 }), /неотрицательное/);
  assert.throws(() => sweepCollisions(GOOD, sweepKinematics(GOOD, {}), { links: ['crank', 'unknown'] }), /неизвестное/);
  assert.throws(() => sweepCollisions(GOOD, sweepKinematics(GOOD, {}), { width: -1 }), /положительное/);
  assert.throws(() => sweepCollisions(GOOD, sweepKinematics(GOOD, {}), { pairs: [['crank', 'unknown']] }), /неизвестное/);
});

test('настоящий путь: компилятор rita-compile запускает кинематический стенд', () => {
  const compiled = compileCommands([{ cmd: 'box', args: { size: [20, 20, 20], at: [0, 0, 0], name: 'плита' } }],
    { operations: [], bodies: [], kinematics: { linkage: GOOD } });
  assert.deepEqual(compiled.errors, []);
  assert.equal(compiled.kinematics.verdict, 'confirmed');
  assert.equal(compiled.kinematics.summary.angles, 73);
  assert.equal(compiled.kinematics.rows.length, 73);
  assert.equal(compiled.kinematics.rows[0].deg, 0);

  const direct = sweepMechanismKinematics({ linkage: JAM });
  assert.equal(direct.verdict, 'jamming');

  const plain = compileCommands([{ cmd: 'box', args: { size: [10, 10, 10], at: [0, 0, 0] } }], { operations: [], bodies: [] });
  assert.equal('kinematics' in plain, false, 'без запроса поле не появляется — обратная совместимость');
});

test('Рита: сетка углов и приговор проворота в RitaLabDirector', { skip: !hasPhp }, () => {
  const out = runPhp(`
    require 'Rita/brain/core/think/RitaThink.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $lab = new RitaLabDirector($mem, null);
    $out = [];
    $plan = $lab->kinematicsAngles(0.0, 360.0, 5.0);
    $out['plan'] = ['count' => $plan['count'], 'first' => $plan['angles'][0],
      'last' => $plan['angles'][count($plan['angles']) - 1], 'closed' => $plan['closed']];
    $out['cycle'] = $lab->kinematicsAngles(0.0, 360.0, 5.0, false)['count'];
    $okRows = [['deg' => 0.0, 'ok' => true, 'muDeg' => 39.4, 'gapMm' => 71.87],
      ['deg' => 5.0, 'ok' => true, 'muDeg' => 64.42, 'gapMm' => 80.0]];
    $out['verdicts'] = [
      $lab->kinematicsVerdict($okRows, 5.0, 3.0)['verdict'],
      $lab->kinematicsVerdict([['deg' => 0.0, 'ok' => true, 'muDeg' => 3.0, 'gapMm' => 50.0]], 5.0, 3.0)['verdict'],
      $lab->kinematicsVerdict([['deg' => 0.0, 'ok' => true, 'muDeg' => 39.4, 'gapMm' => 1.5]], 5.0, 3.0)['verdict'],
      $lab->kinematicsVerdict([['deg' => 0.0, 'ok' => false, 'locked' => true],
        ['deg' => 5.0, 'ok' => true, 'muDeg' => 39.4, 'gapMm' => 50.0]], 5.0, 3.0)['verdict'],
    ];
    $v = $lab->kinematicsVerdict($okRows, 5.0, 3.0);
    $out['detail'] = ['minMu' => $v['min_mu_deg'], 'minGap' => $v['min_gap_mm'], 'ok' => $v['counts']['ok'],
      'dead' => $v['counts']['dead_points'], 'collisions' => $v['counts']['collisions']];
    $id = $lab->recordKinematics('s', 'проворот кривошипа', $plan, $okRows, 'confirmed');
    $out['rec'] = ['id' => $id, 'bench' => $lab->plan($id)['bench']];
    try { $lab->kinematicsAngles(0.0, 360.0, 0.0); $out['strict'] = false; }
    catch (InvalidArgumentException) { $out['strict'] = true; }
    echo json_encode($out, JSON_UNESCAPED_UNICODE);
  `);

  assert.equal(out.plan.count, 73);
  assert.equal(out.plan.first, 0);
  assert.equal(out.plan.last, 360);
  assert.equal(out.plan.closed, true);
  assert.equal(out.cycle, 72);
  assert.deepEqual(out.verdicts, ['confirmed', 'dead_point', 'collision', 'jamming']);
  assert.equal(out.detail.minMu, 39.4);
  assert.equal(out.detail.minGap, 71.87);
  assert.equal(out.detail.ok, 2);
  assert.equal(out.detail.dead, 0);
  assert.equal(out.detail.collisions, 0);
  assert.equal(out.rec.bench, 'kinematics');
  assert.match(out.rec.id, /^lp:/);
  assert.equal(out.strict, true, 'шаг сетки углов обязан быть положительным');
});
