// Уровень 1 и 2 ремонта отказов (RitaDesignRepair, f7-1-1, f7-1-2): совместный конус эластичностей по рядам
// сортамента; смена марки стали/сплава и типа подшипника (с запретом «сталь на сталь от прогиба»).
// Запуск: node --test Rita/tests/rita-design-repair.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { mkdirSync, rmSync } from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { catalogSnapshot, loadKb } from '../tools/build-kb.mjs';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const skip = !hasPhp && 'нет php с pdo_sqlite';

const REPAIR_CODE = `
  require 'Rita/brain/infra/RitaMemory.php';
  require 'Rita/brain/competences/engineering/repair/RitaDesignRepair.php';
  $m = RitaMemory::open(':memory:');
  $m->deploy(null, getenv('RITA_MEMORY_DIR'));
  $job = json_decode(stream_get_contents(STDIN), true);
  $out = (new RitaDesignRepair($m))->repair($job['candidate'] ?? [], $job['violations'] ?? [], $job['history'] ?? []);
  echo json_encode($out, JSON_UNESCAPED_UNICODE);`;

const PORT_CODE = `
  require 'Rita/brain/core/think/RitaThink.php';
  require_once 'Rita/brain/ports/RitaPorts.php';
  $m = RitaMemory::open(':memory:');
  $m->deploy(null, getenv('RITA_MEMORY_DIR'));
  $ctx = new RitaPorts($m);
  $p = $ctx->port('eng.repair');
  echo json_encode(['bad' => $p->selfCheck(), 'sample' => $p->call($p::SAMPLE)], JSON_UNESCAPED_UNICODE);`;

function php(code, job = {}) {
  const memDir = path.join(os.tmpdir(), `rita-repair-${process.pid}-${Date.now()}-${Math.random().toString(36).slice(2)}`);
  mkdirSync(memDir, { recursive: true });
  try {
    const r = spawnSync('php', ['-d', 'memory_limit=1G', '-r', code], {
      cwd: root, input: JSON.stringify(job), encoding: 'utf8', maxBuffer: 1 << 26,
      env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir },
    });
    assert.equal(r.status, 0, r.stderr || r.stdout);
    return JSON.parse(r.stdout);
  } finally {
    rmSync(memDir, { recursive: true, force: true });
  }
}

const tube = (id, A, Iy, Wy, mass, h) => ({ id, A, Iy, Wy, mass, h });
const TUBE60 = tube('prof:30245_60x60x4', 896, 470699, 15690, 7.0336, 60);
const TUBE80 = tube('prof:30245_80x80x4', 1216, 1173850, 29346.1, 9.5456, 80);

function frameScene(profileFree = true) {
  return {
    nodes: [[0, 0], [500, 0], [1000, 0]],
    elements: [
      { i: 0, j: 1, E: 206000, releases: { i: ['rz'] } },
      { i: 1, j: 2, E: 206000, releases: { j: ['rz'] } },
    ],
    supports: [{ node: 0, fix: ['ux', 'uy'] }, { node: 2, fix: ['ux', 'uy'] }],
    loads: [{ node: 1, fy: -20000 }],
    material: { yield: 245 },
    deflection_limit: 2.5,
    ...(profileFree ? { auto_profile: { kind: 'tube_rect' } } : {}),
  };
}

test('знание уровня 1: показатели эластичностей и нормы конуса — данные SQL', () => {
  const db = loadKb();
  const rows = db.prepare('SELECT * FROM rita_repair_elasticity ORDER BY failure_kind, var_role').all();
  assert.ok(rows.length >= 12, `строк эластичностей ${rows.length}`);
  const defl = rows.find((r) => r.failure_kind === 'deflection' && r.var_role === 'Iy');
  assert.equal(defl.exponent, -1);
  assert.match(defl.why_ru, /момент инерции/);
  const torque = rows.find((r) => r.failure_kind === 'torque' && r.var_role === 'd');
  assert.equal(torque.exponent, -3);
  const norm = db.prepare("SELECT dir FROM rita_order WHERE tbl = 'repair.norm' AND key_name = 'cone_margin'").get();
  assert.ok(Number(norm.dir) > 0, 'норма конуса задана');
  const catalog = catalogSnapshot(db, 'repair');
  assert.equal(catalog.catalog, 'repair');
});

test('рядный шаг по профилю: прогиб задаёт следующий номер сортамента', { skip }, () => {
  const out = php(REPAIR_CODE, {
    candidate: { id: 'cand-1', design_vars: [{ name: 'beam', kind: 'profile', series_kind: 'tube_rect', geometry: TUBE60, roles: ['Wy', 'Iy', 'A'] }] },
    violations: [{ id: 'd0', kind: 'deflection', target_ref: 'frame', have: 12.0, limit: 8.0, passed: false, governing_vars: ['delta_max', 'delta_limit'] }],
  });
  assert.equal(out.level, 1, JSON.stringify(out.notes));
  assert.equal(out.moves.length, 1);
  assert.equal(out.moves[0].role, 'Iy');
  assert.equal(out.moves[0].to, 'prof:30245_100x50x4');
  assert.ok(Math.abs(out.moves[0].required_factor - 1.5) <= 1e-6, `r ${out.moves[0].required_factor}`);
  assert.equal(out.patched_candidate.design_vars[0].profile_id, 'prof:30245_100x50x4');
  assert.ok(out.patched_candidate.design_vars[0].geometry.Iy >= 706048, 'момент инерции закрывает прогиб');
});

test('совместный конус: зажатая отстройка от резонанса запрещает слишком большой шаг', { skip }, () => {
  const out = php(REPAIR_CODE, {
    candidate: { id: 'cand-2', design_vars: [{ name: 'beam', kind: 'profile', series_kind: 'tube_rect', geometry: TUBE60, roles: ['Wy', 'Iy', 'A'] }] },
    violations: [
      { id: 'd0', kind: 'deflection', target_ref: 'frame', have: 12.0, limit: 8.0, passed: false },
      { id: 'r0', kind: 'resonance', target_ref: 'frame', have: 0.9, limit: 1.0, passed: true },
    ],
  });
  assert.equal(out.level, 0, JSON.stringify(out));
  assert.ok(out.notes.some((n) => n.includes('cone_conflict')), JSON.stringify(out.notes));
  assert.equal(out.next_level, 2);
});

test('ряд числа: диаметр вала поднимается по кубу напряжения', { skip }, () => {
  const out = php(REPAIR_CODE, {
    candidate: { id: 'cand-3', design_vars: [{ name: 'shaft', kind: 'number', role: 'd', value: 40, series: [30, 35, 40, 45, 50, 55] }] },
    violations: [{ id: 's0', kind: 'stress_mises', target_ref: 'shaft', have: 130.0, limit: 100.0, passed: false }],
  });
  assert.equal(out.level, 1, JSON.stringify(out.notes));
  assert.equal(out.moves[0].role, 'd');
  assert.equal(out.moves[0].to, 45);
  assert.equal(out.patched_candidate.design_vars[0].value, 45);
});

test('повтор хода не делается дважды (history)', { skip }, () => {
  const job = {
    candidate: { id: 'cand-4', design_vars: [{ name: 'beam', kind: 'profile', series_kind: 'tube_rect', geometry: TUBE60, roles: ['Wy', 'Iy', 'A'] }] },
    violations: [{ id: 'd0', kind: 'deflection', have: 12.0, limit: 8.0, passed: false }],
  };
  const first = php(REPAIR_CODE, job);
  assert.equal(first.level, 1);
  const again = php(REPAIR_CODE, { ...job, history: first.moves });
  assert.equal(again.level, 0, JSON.stringify(again.notes));
  assert.ok(again.notes.some((n) => n.includes('repeat')), JSON.stringify(again.notes));
});

test('рамный кандидат: ремонт поднимает сечение сцены до следующего профиля', { skip }, () => {
  const scene = frameScene();
  const out = php(REPAIR_CODE, {
    candidate: { id: 'cand-r', frame_profile: 'prof:30245_60x60x4', layout: { frame2d: scene },
      checks: [{ port: 'solver.frame', kind: 'frame', scene }] },
    violations: [{ kind: 'solver', port: 'solver.frame', check: '0', failures: 1 }],
  });
  assert.equal(out.level, 1, JSON.stringify(out.notes));
  assert.ok(out.notes.includes('frame_constraints_derived'), JSON.stringify(out.notes));
  assert.equal(out.patched_candidate.frame_profile, 'prof:30245_100x50x4');
  const els = out.patched_candidate.layout.frame2d.elements;
  assert.equal(els[0].A, 1136);
  assert.equal(els[0].I, 1441258.667);
  assert.equal(els[0].W, 28825.173);
  assert.equal('auto_profile' in out.patched_candidate.layout.frame2d, false);
  const chk = out.patched_candidate.checks.find((c) => c.port === 'solver.frame');
  assert.ok(chk && chk.scene.elements[0].I === 1441258.667, 'проверка сцены обновлена');
});

test('порт eng.repair держит контракт и заведён в реестр', { skip }, () => {
  const out = php(PORT_CODE);
  assert.deepEqual(out.bad, [], `selfCheck: ${JSON.stringify(out.bad)}`);
  assert.equal(out.sample.level, 1, JSON.stringify(out.sample.notes));
  assert.equal(out.sample.schema, 'rita-repair/1');
  assert.equal(out.sample.patched_candidate.design_vars[0].profile_id, 'prof:30245_100x50x4');
});

test('ничего чинить, когда отказов нет: честный level 0', { skip }, () => {
  const out = php(REPAIR_CODE, {
    candidate: { id: 'cand-ok', design_vars: [{ name: 'beam', kind: 'profile', series_kind: 'tube_rect', geometry: TUBE60, roles: ['Wy', 'Iy', 'A'] }] },
    violations: [{ id: 'd0', kind: 'deflection', have: 5.0, limit: 8.0, passed: true }],
  });
  assert.equal(out.level, 0);
  assert.ok(out.notes.includes('no_violations'), JSON.stringify(out.notes));
});

// ── Уровень 2: смена марки материала и типа подшипника (f7-1-2) ──────────────────────────────────────────────

test('знание уровня 2: правила смены марки и типа подшипника — данные SQL', () => {
  const db = loadKb();
  const mat = db.prepare("SELECT property, min_gain FROM rita_repair_material WHERE failure_kind = 'deflection'").get();
  assert.equal(mat.property, 'E_pa', 'прогибу отвечает модуль упругости');
  assert.ok(Number(mat.min_gain) > 0, 'нужен выигрыш свойства');
  const stress = db.prepare("SELECT property FROM rita_repair_material WHERE failure_kind = 'stress_mises'").get();
  assert.equal(stress.property, 'sigma_y_pa', 'прочности отвечает предел текучести');
  const bearing = db.prepare("SELECT kind_order FROM rita_repair_bearing WHERE failure_kind = 'bearing'").get();
  assert.match(bearing.kind_order, /bearing_taper/, 'первым идёт конический роликовый');
  const corr = db.prepare('SELECT COUNT(*) AS n FROM rita_repair_corr').get();
  assert.ok(Number(corr.n) >= 4, 'ранги групп стойкости заданы');
});

test('смена марки по прочности: берётся самая дешёвая сталь с большим пределом', { skip }, () => {
  const out = php(REPAIR_CODE, {
    candidate: { id: 'cand-m', design_vars: [{ name: 'body', kind: 'material', material_id: 'mat:st3sp' }] },
    violations: [{ id: 's0', kind: 'stress_mises', target_ref: 'body', have: 180.0, limit: 150.0, passed: false }],
  });
  assert.equal(out.level, 2, JSON.stringify(out.notes));
  assert.equal(out.moves.length, 1);
  assert.equal(out.moves[0].change, 'material');
  assert.equal(out.moves[0].from, 'mat:st3sp');
  assert.equal(out.moves[0].to, 'mat:25');
  assert.ok(out.moves[0].gain >= 0.1, `выигрыш предела текучести ${out.moves[0].gain}`);
  assert.equal(out.patched_candidate.material_id, 'mat:25');
  assert.equal(out.patched_candidate.design_vars[0].material_id, 'mat:25');
});

test('запрет «сталь на сталь от прогиба»: смена марки отказывается', { skip }, () => {
  const out = php(REPAIR_CODE, {
    candidate: { id: 'cand-law', design_vars: [{ name: 'body', kind: 'material', material_id: 'mat:st3sp' }] },
    violations: [{ id: 'd0', kind: 'deflection', target_ref: 'frame', have: 12.0, limit: 8.0, passed: false }],
  });
  assert.equal(out.level, 0, JSON.stringify(out));
  assert.ok(out.notes.includes('material.same_modulus'), JSON.stringify(out.notes));
  assert.equal(out.refused.length, 1);
  assert.equal(out.refused[0].property, 'E_pa');
  assert.equal(out.refused[0].code, 'material.same_modulus');
  assert.equal(out.next_level, 3);
});

test('смена марки в раме: предел, модуль и плотность сцены обновляются', { skip }, () => {
  const scene = frameScene(false);
  scene.material = { yield: 245 };
  const out = php(REPAIR_CODE, {
    candidate: { id: 'cand-mf', material_id: 'mat:st3sp',
      design_vars: [{ name: 'beam', kind: 'profile', series_kind: 'tube_rect', geometry: TUBE60, roles: ['Wy', 'Iy', 'A'] }],
      layout: { frame2d: scene }, checks: [{ port: 'solver.frame', kind: 'frame', scene }] },
    violations: [{ id: 'c0', kind: 'corrosion', target_ref: 'body', have: 2.0, limit: 1.0, passed: false }],
  });
  assert.equal(out.level, 2, JSON.stringify(out.notes));
  assert.equal(out.patched_candidate.material_id, 'mat:16gs');
  const s = out.patched_candidate.layout.frame2d;
  assert.equal(s.material.yield, 315);
  assert.equal(s.material.E, 200000);
  assert.equal(s.elements[0].E, 200000);
  assert.equal(s.material_id, 'mat:16gs');
  const chk = out.patched_candidate.checks.find((c) => c.port === 'solver.frame');
  assert.ok(chk && chk.scene.material.yield === 315, 'проверка сцены обновлена');
});

test('смена типа подшипника: шариковый → конический роликовый в том же габарите', { skip }, () => {
  const out = php(REPAIR_CODE, {
    candidate: { id: 'cand-b', design_vars: [{ name: 'bearing', kind: 'bearing', bore: 40,
      bearing_kind: 'bearing_ball', loads: { Fr: 5000, Fa: 0, rpm: 1500, hours: 10000 } }] },
    violations: [{ id: 'b0', kind: 'bearing', target_ref: 'support.0', have: 2000.0, limit: 10000.0, passed: false }],
  });
  assert.equal(out.level, 2, JSON.stringify(out.notes));
  assert.equal(out.moves[0].change, 'bearing');
  assert.equal(out.moves[0].from, 'bearing_ball');
  assert.equal(out.moves[0].to, 'bearing_taper');
  assert.equal(out.moves[0].bearing_id, 'std:brg_30208');
  assert.ok(out.moves[0].C >= out.moves[0].required_C, 'грузоподъёмность закрывает ресурс');
  assert.equal(out.patched_candidate.design_vars[0].bearing_kind, 'bearing_taper');
  assert.equal(out.patched_candidate.design_vars[0].bearing_id, 'std:brg_30208');
});

test('тип подшипника не меняется, когда отказ не про подшипник', { skip }, () => {
  const out = php(REPAIR_CODE, {
    candidate: { id: 'cand-bn', design_vars: [{ name: 'bearing', kind: 'bearing', bore: 40,
      bearing_kind: 'bearing_ball', loads: { Fr: 5000, Fa: 0, rpm: 1500, hours: 10000 } }] },
    violations: [{ id: 'd0', kind: 'deflection', target_ref: 'frame', have: 12.0, limit: 8.0, passed: false }],
  });
  assert.equal(out.level, 0, JSON.stringify(out.notes));
  assert.ok(out.notes.includes('bearing.not_governing'), JSON.stringify(out.notes));
  assert.equal(out.next_level, 3);
});

test('уровень 1 побеждает уровень 2: ряд профиля чинит раньше смены марки', { skip }, () => {
  const scene = frameScene(true);
  const out = php(REPAIR_CODE, {
    candidate: { id: 'cand-order', material_id: 'mat:st3sp', frame_profile: 'prof:30245_60x60x4',
      layout: { frame2d: scene }, checks: [{ port: 'solver.frame', kind: 'frame', scene }] },
    violations: [{ kind: 'solver', port: 'solver.frame', check: '0', failures: 1 }],
  });
  assert.equal(out.level, 1, JSON.stringify(out.notes));
  assert.equal(out.moves[0].change, undefined);
  assert.equal(out.patched_candidate.frame_profile, 'prof:30245_100x50x4');
});

// ── Уровень 3: топологические приёмы (f7-1-3) ────────────────────────────────────────────────────────────────

test('знание уровня 3: пять приёмов и размеры ключа винта — данные SQL', () => {
  const db = loadKb();
  const moves = db.prepare('SELECT * FROM rita_repair_topology_move ORDER BY id').all();
  assert.equal(moves.length, 5);
  assert.deepEqual([...moves.map((m) => m.op_code)].sort(),
    ['add_ribs', 'add_strut', 'offset_axis', 'split_stage', 'swap_socket_head']);
  for (const m of moves) {
    assert.notEqual(m.guard_cond, '');
    assert.notEqual(m.why_ru, '');
    assert.ok(JSON.parse(m.params_json).aliases.length >= 1, `синонимы вида отказа ${m.id}`);
  }
  const deflection = moves.find((m) => m.failure_kind === 'deflection');
  assert.equal(deflection.op_code, 'add_strut');
  const sockets = db.prepare('SELECT * FROM rita_repair_socket_head ORDER BY thread_mm').all();
  assert.equal(sockets.length, 6);
  const m12 = sockets.find((s) => s.thread_mm === 12);
  assert.equal(m12.socket_key_mm, 10, 'M12 — ключ 10');
  assert.equal(m12.head_dia_mm, 18);
  assert.ok(sockets.every((s) => s.socket_key_mm < s.thread_mm * 2), 'ключ меньше головки');
});

test('подкос: прогиб рамы закрывается измеренным выигрышем, сцена получает узел', { skip }, () => {
  const scene = frameScene(false);
  const out = php(REPAIR_CODE, {
    candidate: { id: 'cand-t3', design_vars: [{ name: 'beam', kind: 'profile', series_kind: 'tube_rect',
      geometry: TUBE60, roles: ['Wy', 'Iy', 'A'], bounds: { max_h: 5 } }],
      layout: { frame2d: scene }, checks: [{ port: 'solver.frame', kind: 'frame', scene }] },
    violations: [{ id: 'd0', kind: 'deflection', target_ref: 'frame', have: 12.0, limit: 8.0, passed: false }],
  });
  assert.equal(out.level, 3, JSON.stringify(out.notes));
  assert.equal(out.moves[0].op_code, 'add_strut');
  assert.equal(out.moves[0].anchor_node, 1);
  assert.ok(out.moves[0].gain >= 1.5, `выигрыш прогиба ${out.moves[0].gain}`);
  assert.ok(out.moves[0].deflection_after_mm < out.moves[0].deflection_before_mm);
  const s = out.patched_candidate.layout.frame2d;
  assert.equal(s.nodes.length, 4);
  assert.equal(s.elements.length, 3);
  assert.equal(s.supports.length, 3);
  assert.equal(s.elements[2].i, 1);
  assert.ok(s.elements[2].I > 0 && s.elements[2].A > 0, 'подкос имеет сечение');
  const chk = out.patched_candidate.checks.find((c) => c.port === 'solver.frame');
  assert.equal(chk.scene.nodes.length, 4, 'проверка сцены обновлена');
});

test('две ступени: большое передаточное число делится на две', { skip }, () => {
  const out = php(REPAIR_CODE, {
    candidate: { id: 'cand-t3s', design_vars: [{ name: 'drive', kind: 'stage', ratio: 25.0, max_stage_ratio: 6.3, stages: 1 }] },
    violations: [{ id: 't0', kind: 'torque', have: 900.0, limit: 600.0, passed: false }],
  });
  assert.equal(out.level, 3, JSON.stringify(out.notes));
  assert.equal(out.moves[0].op_code, 'split_stage');
  assert.equal(out.moves[0].rule_id, 'repair3:torque:split_stage');
  assert.notEqual(out.moves[0].guard, '');
  assert.equal(out.moves[0].to, 2);
  assert.ok(Math.abs(out.moves[0].per_stage_ratio - 5.0) <= 1e-9, `на ступень ${out.moves[0].per_stage_ratio}`);
  assert.equal(out.patched_candidate.design_vars[0].stages, 2);
  assert.ok(out.patched_candidate.design_vars[0].per_stage_ratio <= 6.3);
});

test('рёбра охлаждения: перегрев корпуса закрывается площадью рёбер', { skip }, () => {
  const out = php(REPAIR_CODE, {
    candidate: { id: 'cand-t3r', design_vars: [{ name: 'housing', kind: 'thermal', heat_w: 500.0, u_w_m2k: 20.0,
      area_m2: 0.5, ambient_k: 293.0, limit_k: 323.0 }] },
    violations: [{ id: 'h0', kind: 'overheat', have: 340.0, limit: 323.0, passed: false }],
  });
  assert.equal(out.level, 3, JSON.stringify(out.notes));
  assert.equal(out.moves[0].op_code, 'add_ribs');
  assert.equal(out.moves[0].ribs_added, 7);
  assert.ok(out.moves[0].temp_after_k <= 323.0, `температура ${out.moves[0].temp_after_k}`);
  assert.ok(out.moves[0].temp_before_k > 323.0);
  assert.equal(out.patched_candidate.design_vars[0].ribs_count, 7);
  assert.ok(Math.abs(out.patched_candidate.design_vars[0].area_m2 - 0.85) <= 1e-9);
});

test('сдвиг от коллизии: узел разносится вдоль оси с пересчётом тяги', { skip }, () => {
  const out = php(REPAIR_CODE, {
    candidate: { id: 'cand-t3o', design_vars: [{ name: 'pulley', kind: 'placement', axis: 'x', pos_mm: 100.0, connect_length_mm: 200.0 }] },
    violations: [{ id: 'c0', kind: 'clash', have: 6.0, limit: 0.0, passed: false }],
  });
  assert.equal(out.level, 3, JSON.stringify(out.notes));
  assert.equal(out.moves[0].op_code, 'offset_axis');
  assert.equal(out.moves[0].shift_mm, 10);
  assert.equal(out.moves[0].axis, 'x');
  assert.equal(out.patched_candidate.design_vars[0].pos_mm, 110);
  assert.equal(out.patched_candidate.design_vars[0].connect_length_mm, 210);
});

test('винт под шестигранник: ключ меньше, подход открывается', { skip }, () => {
  const out = php(REPAIR_CODE, {
    candidate: { id: 'cand-t3w', design_vars: [{ name: 'bolt', kind: 'fastener', thread_mm: 12.0, head: 'hex', required_mm: 18.0 }] },
    violations: [{ id: 'w0', kind: 'wrench', have: 18.0, limit: 14.0, passed: false }],
  });
  assert.equal(out.level, 3, JSON.stringify(out.notes));
  assert.equal(out.moves[0].op_code, 'swap_socket_head');
  assert.equal(out.moves[0].socket_key_mm, 10);
  assert.match(out.moves[0].standard, /11738/);
  assert.equal(out.patched_candidate.design_vars[0].head, 'socket');
  assert.equal(out.patched_candidate.design_vars[0].required_mm, 10);
});

test('винт не помогает, когда зона теснее ключа: доказательство несовместности (уровень 4)', { skip }, () => {
  const out = php(REPAIR_CODE, {
    candidate: { id: 'cand-t3wb', design_vars: [{ name: 'bolt', kind: 'fastener', thread_mm: 12.0, head: 'hex', required_mm: 18.0 }] },
    violations: [{ id: 'w0', kind: 'wrench', have: 18.0, limit: 4.0, passed: false }],
  });
  assert.equal(out.level, 4, JSON.stringify(out));
  assert.equal(out.refused[0].code, 'socket.still_blocked');
  assert.equal(out.next_level, null);
  const p = out.proof_infeasible;
  assert.equal(p.verdict, 'infeasible');
  assert.equal(p.code, 'wrench.no_smaller_key');
  assert.equal(p.governing[0].achievable_max, 5, 'наименьший ключ ГОСТ 11738 — 5 мм');
  assert.equal(p.minimal_change.field, 'access_zone_mm');
  assert.equal(p.minimal_change.from, 4);
  assert.equal(p.minimal_change.to, 5);
  assert.ok(out.notes.includes('proof.infeasible'), JSON.stringify(out.notes));
});

test('повтор топологического хода не делается дважды (history)', { skip }, () => {
  const job = {
    candidate: { id: 'cand-t3h', design_vars: [{ name: 'drive', kind: 'stage', ratio: 25.0, max_stage_ratio: 6.3, stages: 1 }] },
    violations: [{ id: 't0', kind: 'torque', have: 900.0, limit: 600.0, passed: false }],
  };
  const first = php(REPAIR_CODE, job);
  assert.equal(first.level, 3);
  const again = php(REPAIR_CODE, { ...job, history: first.moves });
  assert.equal(again.level, 0, JSON.stringify(again.notes));
  assert.ok(again.notes.includes('topology.repeat'), JSON.stringify(again.notes));
});

// ── Уровень 4: строгое доказательство несовместности ТЗ (f7-1-4) ──────────────────────────────────────────────

const PORT_JOB_CODE = `
  require 'Rita/brain/core/think/RitaThink.php';
  require_once 'Rita/brain/ports/RitaPorts.php';
  $m = RitaMemory::open(':memory:');
  $m->deploy(null, getenv('RITA_MEMORY_DIR'));
  $ctx = new RitaPorts($m);
  $out = $ctx->port('eng.repair')->call(json_decode(stream_get_contents(STDIN), true));
  echo json_encode($out, JSON_UNESCAPED_UNICODE);`;

test('уровень 4: ряд не достигает нужного диаметра — доказательство по сечению', { skip }, () => {
  const out = php(REPAIR_CODE, {
    candidate: { id: 'cand-p1', design_vars: [{ name: 'shaft', kind: 'number', role: 'd', value: 40, series: [30, 35, 40, 45, 50, 55] }] },
    violations: [{ id: 's0', kind: 'stress_mises', target_ref: 'shaft', have: 400.0, limit: 100.0, passed: false,
      governing_vars: ['sigma_max', 'sigma_limit'] }],
  });
  assert.equal(out.level, 4, JSON.stringify(out));
  assert.equal(out.patched_candidate, null);
  assert.equal(out.next_level, null);
  const p = out.proof_infeasible;
  assert.equal(p.verdict, 'infeasible');
  assert.equal(p.code, 'series.max');
  const g = p.governing[0];
  assert.equal(g.role, 'd');
  assert.equal(g.exponent, -3);
  assert.equal(g.current, 40);
  assert.equal(g.achievable_max, 55);
  assert.ok(Math.abs(g.required_factor - 4 ** (1 / 3)) <= 1e-9, `r ${g.required_factor}`);
  assert.ok(Math.abs(g.required_value - 40 * 4 ** (1 / 3)) <= 1e-6, `d_req ${g.required_value}`);
  assert.ok(g.best_have > g.limit, 'даже лучший диаметр оставляет нарушение');
  assert.equal(p.minimal_change.field, 'sigma_limit');
  assert.ok(Math.abs(p.minimal_change.from - 100.0) <= 1e-9);
  assert.ok(Math.abs(p.minimal_change.to - 400 * (40 / 55) ** 3) <= 1e-6, `предел ${p.minimal_change.to}`);
  assert.ok(out.notes.includes('proof.infeasible'), JSON.stringify(out.notes));
});

test('уровень 4: сильнейшая сталь не держит напряжение — доказательство по марке', { skip }, () => {
  const out = php(REPAIR_CODE, {
    candidate: { id: 'cand-p2', material_id: 'mat:60s2a', design_vars: [{ name: 'body', kind: 'material', material_id: 'mat:60s2a' }] },
    violations: [{ id: 's0', kind: 'stress_mises', target_ref: 'body', have: 300.0, limit: 150.0, passed: false,
      governing_vars: ['sigma', 'sigma_limit'] }],
  });
  assert.equal(out.level, 4, JSON.stringify(out));
  const p = out.proof_infeasible;
  assert.equal(p.code, 'material.max_property');
  const g = p.governing[0];
  assert.equal(g.property, 'sigma_y_pa');
  assert.equal(g.current, 1.1e9);
  assert.equal(g.achievable_max, 1.1e9);
  assert.ok(Math.abs(g.required_value - 2.2e9) <= 1.0, `нужный предел ${g.required_value}`);
  assert.ok(g.best_have > g.limit);
  assert.ok(Math.abs(p.minimal_change.to - 300.0) <= 1e-6);
});

test('уровень 4 не выдумывает несовместность, пока есть неиспробованный ход', { skip }, () => {
  const out = php(REPAIR_CODE, {
    candidate: { id: 'cand-p3', design_vars: [{ name: 'beam', kind: 'profile', series_kind: 'tube_rect', geometry: TUBE60, roles: ['Wy', 'Iy', 'A'] }] },
    violations: [{ id: 'd0', kind: 'deflection', target_ref: 'frame', have: 12.0, limit: 8.0, passed: false }],
  });
  assert.equal(out.level, 1, JSON.stringify(out.notes));
  assert.equal(out.proof_infeasible, null);
});

test('порт eng.repair отдаёт доказательство несовместности по контракту', { skip }, () => {
  const out = php(PORT_JOB_CODE, {
    candidate: { id: 'cand-port', material_id: 'mat:60s2a', design_vars: [{ name: 'body', kind: 'material', material_id: 'mat:60s2a' }] },
    violations: [{ id: 's0', kind: 'stress_mises', have: 300.0, limit: 150.0, passed: false }],
  });
  assert.equal(out.level, 4, JSON.stringify(out.notes));
  assert.equal(out.schema, 'rita-repair/1');
  assert.equal(out.proof_infeasible.verdict, 'infeasible');
  assert.equal(out.proof_infeasible.code, 'material.max_property');
  assert.equal(out.next_level, null);
});

