// Ф5-L3: граф портов с переходниками, раскладка и рама, программа RCL-2 и порт eng.synth (synthesize).
// f5-3-1 RitaPortGraph, f5-3-2 RitaLayoutSeed, f5-3-3 RitaRcl2Emitter, f5-3-4 порт eng.synth → ансамбль rita-arch-cand/1.
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { mkdirSync, rmSync } from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { parseRcl2 } from '../js/rita-rcl-v2.mjs';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const skip = !hasPhp && 'нет php с pdo_sqlite';

const MOTOR = { id: 'motor', concept: 'obj:electric_motor', out: { rpm: 1450, T_Nm: 9.9 } };
const SCREW_SLOW = { id: 'screw', concept: 'obj:screw_conveyor', need: { rpm: 30, T_Nm: 400 } };
const SCREW_FAST = { id: 'screw', concept: 'obj:screw_conveyor', need: { rpm: 480, T_Nm: 28 } };

/** Один запуск PHP на свежей памяти: $m, $graph, $seed, $emit, $synth, $ports доступны телу. */
function php(body, input) {
  const memDir = path.join(os.tmpdir(), `rita-portlayout-${process.pid}-${Date.now()}-${Math.random().toString(36).slice(2)}`);
  mkdirSync(memDir, { recursive: true });
  try {
    const code = `
      $root = getcwd();
      require_once $root . '/Rita/brain/infra/RitaMemory.php';
      require_once $root . '/Rita/brain/competences/engineering/synthesis/RitaArchSynth.php';
      require_once $root . '/Rita/brain/core/think/RitaThink.php';
      require_once $root . '/Rita/brain/ports/RitaPorts.php';
      $m = RitaMemory::open(':memory:');
      $m->deploy(null, getenv('RITA_MEMORY_DIR'));
      $in = json_decode(stream_get_contents(STDIN), true);
      $graph = new RitaPortGraph($m); $seed = new RitaLayoutSeed($m); $emit = new RitaRcl2Emitter($m);
      $synth = new RitaArchSynth($m); $ports = new RitaPorts($m);
      $out = null;
      ${body}
      echo json_encode($out, JSON_UNESCAPED_UNICODE);`;
    const r = spawnSync('php', ['-d', 'memory_limit=768M', '-r', code], {
      cwd: root, input: JSON.stringify(input ?? null), encoding: 'utf8', maxBuffer: 1 << 26,
      env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir },
    });
    assert.equal(r.status, 0, r.stderr || r.stdout);
    return JSON.parse(r.stdout);
  } finally {
    rmSync(memDir, { recursive: true, force: true });
  }
}

const concepts = (g) => g.units.map((u) => u.concept);

test('граф портов: большое передаточное число — редуктор, муфта, кожух; момент сверяется с КПД', { skip, timeout: 300000 }, () => {
  const o = php(`$out = ['one' => $graph->connect($in), 'vars' => $graph->variants($in, 4)];`, [MOTOR, SCREW_SLOW]);
  const g = o.one;
  assert.equal(g.schema, 'rita-port-graph/1');
  assert.equal(g.complete, true, JSON.stringify(g.issues));
  // u = 1450 / 30 ≈ 48,3: одна пара (до 6,3) и ремень (до 4) не годятся, годятся планетарный, червячный и трёхступенчатый.
  const speed = g.slots.find((s) => s.test === 'speed_ratio');
  assert.ok(Math.abs(speed.value - 1450 / 30) < 1e-3, `u = ${speed.value}`);
  assert.deepEqual(speed.options, ['obj:planetary_gearbox', 'obj:worm_gearbox', 'obj:gearbox']);
  const gear = g.units.find((u) => u.concept === 'obj:planetary_gearbox');
  assert.ok(gear && gear.inserted && gear.reason, 'переходник вставлен с причиной из данных');
  // Момент на выходе: 9,9 · 48,33 · 0,95 · 0,99 (муфта) ≈ 450 Н·м ≥ 400 — нехватки нет.
  assert.ok(Math.abs(gear.state.T_Nm - 9.9 * (1450 / 30) * 0.95 * 0.99) < 1e-6, `T = ${gear.state.T_Nm}`);
  assert.ok(Math.abs(gear.state.rpm - 30) < 1e-9);
  assert.ok(concepts(g).includes('obj:flexible_coupling'), 'валы двигателя и редуктора встык — через муфту');
  const guard = g.units.find((u) => u.concept === 'obj:protective_guard');
  assert.ok(guard && guard.covers, 'открытая муфта закрыта кожухом');
  assert.ok(g.mounts.length >= 4, 'опоры всех узлов для рамы');
  // Ансамбль различается схемой, а червячный вариант честно не дотягивает по моменту (КПД 0,75).
  const kinds = o.vars.map((v) => concepts(v).find((c) => /gearbox/.test(c)));
  assert.deepEqual(kinds.slice(0, 3), ['obj:planetary_gearbox', 'obj:worm_gearbox', 'obj:gearbox']);
  const worm = o.vars.find((v) => concepts(v).includes('obj:worm_gearbox'));
  const short = worm.issues.find((i) => i.code === 'torque_short');
  assert.ok(short && short.have_Nm < 400 && short.need_Nm === 400, JSON.stringify(worm.issues));
});

test('граф портов: малое передаточное число — ремень на валу без муфты; вращение → поступательное — ШВП', { skip, timeout: 300000 }, () => {
  const o = php(`$out = [
    $graph->connect($in[0]),
    $graph->connect($in[1]),
    $graph->connect($in[2]),
  ];`, [[MOTOR, SCREW_FAST],
    [{ id: 'servo', concept: 'obj:servo_motor', out: { rpm: 3000, T_Nm: 2.4 } }, { id: 'guide', concept: 'obj:linear_guide', need: { F_N: 2000 } }],
    [MOTOR, { id: 'mix', concept: 'obj:mixing_vessel', need: { rpm: 30, T_Nm: 400 } }]]);
  const [belt, lin, mix] = o;
  assert.deepEqual(concepts(belt), ['obj:electric_motor', 'obj:belt_drive', 'obj:protective_guard', 'obj:screw_conveyor']);
  assert.equal(belt.units.find((u) => u.concept === 'obj:belt_drive').u, 3.0208, 'u = 1450/480');
  assert.ok(!concepts(belt).some((c) => /coupling/.test(c)), 'шкив садится на вал — муфта не нужна');
  assert.ok(concepts(lin).includes('obj:ball_screw'), 'смена вида движения — винтовая передача');
  assert.deepEqual(lin.slots.find((s) => s.test === 'motion_change').options, ['obj:ball_screw', 'obj:lead_screw', 'obj:belt_conveyor']);
  assert.equal(mix.complete, true, JSON.stringify(mix.issues));
  assert.ok(mix.links.some((link) => link.to.unit === 'mix' && link.to.port === 'drive_in'), 'мешалка принимает привод');
});

test('раскладка: соосные валы, узлы не перекрываются, рама проходит решатель с автоподбором профиля', { skip, timeout: 300000 }, () => {
  const o = php(`$g = $graph->connect($in); $l = $seed->place($g);
    $d = (new RitaFrameSolver($m))->design($l['frame2d']);
    $out = ['l' => $l, 'd' => ['ok' => $d['ok'], 'selected' => $d['selected'] ?? false, 'profile' => $d['profile_id'] ?? null, 'defl' => $d['max_deflection'] ?? null]];`, [MOTOR, SCREW_SLOW]);
  const { l, d } = o;
  assert.equal(l.schema, 'rita-layout/1');
  assert.deepEqual(l.issues, []);
  const line = l.boxes.filter((b) => !b.covers && b.axis === '+x');
  for (const b of line) assert.ok(Math.abs(b.at[2] + b.size[2] * b.shaft_h - l.axis_z_mm) < 0.2, `ось ${b.unit}`);
  const sorted = [...line].sort((a, b) => a.at[0] - b.at[0]);
  for (let k = 1; k < sorted.length; k++) assert.ok(sorted[k].at[0] >= sorted[k - 1].at[0] + sorted[k - 1].size[0] - 1e-6, 'габариты не перекрываются');
  // Габарит двигателя по мощности 1503 Вт почти равен опорному (1500 Вт): масштаб ≈ 1.
  const motor = l.boxes.find((b) => b.unit === 'motor');
  assert.ok(Math.abs(motor.scale - (1503.252 / 1500) ** 0.3333) < 1e-3, `масштаб ${motor.scale}`);
  assert.ok(motor.estimate, 'габарит — оценка закона, а не каталог');
  // Рама: два рельса + поперечины; расчётная схема — в мм и Н, вес узлов на поперечинах.
  assert.equal(l.frame3d.members.length, 3 * (l.frame3d.nodes.length / 2) - 2);
  const weight = -l.frame2d.loads.reduce((s, x) => s + x.fy, 0);
  const based = l.boxes.filter((b) => !b.covers && b.mounted);
  assert.ok(Math.abs(weight - based.reduce((s, b) => s + b.mass_kg, 0) * 9.81 / 2) < 0.05, `нагрузка на рельс ${weight}`);
  assert.equal(d.ok, true);
  assert.equal(d.selected, true);
  assert.match(d.profile, /^prof:30245_/);
  assert.ok(d.defl <= l.frame2d.deflection_limit, `прогиб ${d.defl} ≤ ${l.frame2d.deflection_limit}`);
});

test('раскладка — из данных: зазор layout.norm меняет положение узлов', { skip, timeout: 300000 }, () => {
  const o = php(`$a = $seed->place($graph->connect($in));
    $m->exec("UPDATE rita_order SET dir = '200' WHERE tbl = 'layout.norm' AND key_name = 'gap_mm'");
    $b = (new RitaLayoutSeed($m))->place($graph->connect($in));
    $x = fn($l) => array_column(array_filter($l['boxes'], fn($bx) => $bx['unit'] === 'screw'), 'at')[0][0];
    $out = [$x($a), $x($b), count(array_filter($a['boxes'], fn($bx) => !$bx['covers']))];`, [MOTOR, SCREW_SLOW]);
  const [before, after, n] = o;
  assert.ok(Math.abs(after - before - 140 * (n - 1)) < 0.5, `сдвиг ${after - before} при ${n} узлах`);
});

test('программа RCL-2: разбирается без ошибок, валы соосны, рама из подобранного профиля', { skip, timeout: 300000 }, () => {
  const o = php(`$g = $graph->connect($in); $l = $seed->place($g);
    $out = $emit->emit(['id' => 'cand-t', 'graph' => $g, 'layout' => $l, 'frame_profile' => 'prof:30245_40x40x3']);`, [MOTOR, SCREW_SLOW]);
  assert.equal(o.schema, 'rita-rcl2-program/1');
  assert.deepEqual(o.issues, []);
  const p = parseRcl2(o.text);
  assert.deepEqual(p.errors, [], o.text);
  const frame = p.elements.find((e) => e.kind === 'frame_weldment');
  assert.ok(frame, 'сварная рама');
  assert.equal(frame.params.section, 'tube40x40x3');
  assert.ok(frame.params.members.every((mm) => mm.a >= 1 && mm.b <= frame.params.nodes.length), 'узлы рамы — с единицы');
  const housings = p.elements.filter((e) => e.kind === 'shell_housing');
  assert.equal(housings.length, o.placements.length - 1, 'каждый узел — оболочка, плюс рама');
  const coax = p.mates.filter((mm) => mm.kind === 'coaxial');
  assert.ok(coax.length >= 2, 'двигатель → муфта → редуктор → шнек — соосные расточки');
  for (const mm of p.mates) {
    const [a, pa] = mm.a.split('.'); const el = p.elements.find((e) => e.name === a);
    assert.ok(el && el.ports.some((pt) => pt.name === pa), `порт ${mm.a} существует`);
  }
  // Расточка редуктора больше расточки двигателя: момент выше в ~46 раз.
  const bore = (name) => housings.find((h) => h.name === name).params.bores[0].d;
  assert.ok(bore('u_screw') > bore('u_motor'), `${bore('u_screw')} > ${bore('u_motor')}`);
});

test('порт eng.synth synthesize: ансамбль кандидатов с рамой и программой, готовые — первыми', { skip, timeout: 400000 }, () => {
  const o = php(`$out = $ports->port('eng.synth')->call(['action' => 'synthesize', 'payload' => ['units' => $in, 'variants' => 4]]);`, [MOTOR, SCREW_SLOW]);
  assert.equal(o.schema, 'rita-arch-cand-set/1');
  assert.equal(o.ready, true, JSON.stringify(o.missing));
  assert.ok(o.candidates.length >= 3, `кандидатов ${o.candidates.length}`);
  const best = o.candidates[0];
  assert.equal(best.ok, true);
  assert.equal(best.frame.ok, true);
  assert.ok(parseRcl2(best.rcl.text).errors.length === 0);
  for (let k = 1; k < o.candidates.length; k++) {
    const a = o.candidates[k - 1], b = o.candidates[k];
    assert.ok(a.ok >= b.ok, 'готовые раньше неготовых');
    if (a.ok === b.ok) assert.ok(a.metrics.mass_kg <= b.metrics.mass_kg + 1e-9, 'среди равных — легче раньше');
  }
  const worm = o.candidates.find((c) => c.units.some((u) => u.concept === 'obj:worm_gearbox'));
  assert.ok(worm && worm.ok === false && worm.issues.some((i) => i.code === 'torque_short'), 'червячный вариант — с честной находкой');
  assert.deepEqual(o.nodes.map((u) => u.id), best.units.map((u) => u.id));
});

test('сквозной круг главного инженера: задание → синтез eng.synth → рама solver.frame → честный фронт Парето', { skip, timeout: 500000 }, () => {
  const o = php(`require_once $root . '/Rita/brain/core/engineer/RitaChiefEngineer.php';
    $r = (new RitaChiefEngineer($m))->run(['spec' => ['schema' => 'rita-spec/1', 'synth' => ['units' => $in]], 'budget' => 24]);
    $out = ['stages' => array_column($r['stages'], 'outcome', 'stage'), 'findings' => array_column($r['stages'], 'findings', 'stage'), 'pareto' => $r['pareto']];`, [MOTOR, SCREW_SLOW]);
  assert.equal(o.stages.i2, 'done', 'синтез через порт eng.synth по контракту {spec, budget}');
  assert.equal(o.stages.f1, 'checked');
  assert.deepEqual(o.findings.f1, [], 'отвергнутые при подборе лёгкие профили — не нарушения выбранной рамы');
  assert.ok(o.pareto.length >= 1, 'фронт не пуст');
  for (const p of o.pareto) {
    assert.ok(p.mass_kg > 0 && p.cost_rel > 0 && p.min_safety >= 1, JSON.stringify(p));
    assert.doesNotMatch(p.title, /worm_gearbox/, 'червячный вариант с нехваткой момента на фронт не попадает');
  }
});
