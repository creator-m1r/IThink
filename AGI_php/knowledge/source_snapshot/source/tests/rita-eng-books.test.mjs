// Приёмы конструктора из инженерных книг (Rita/ai-engineer/19, f5-4-1): абзац Орлова «Неправильно → Правильно»
// раскладывается в понятие, дефект, приём и причинную цепочку; кандидат живёт с цитатой, закрепляется по числу книг,
// расхождение приёмов — сомнение, приёмка пишет rita_repair_topology и rita_causal.
// f5-4-2: тем же чтением извлекаются кинематические цепочки Артоболевского и эмпирические формулы; размерность формул
// сверяет поданный RitaDimsFull (сошлась — hypothesis, не сошлась — не правило); приёмка пишет rita_eng_principle /
// rita_eng_port и rita_design_calc.
// Запуск: node --test Rita/tests/rita-eng-books.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync } from './_tmp.mjs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const root = path.join(import.meta.dirname, '..', '..');

function runPhp(script, dir) {
  return execFileSync('php', ['-r', script, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], {
    cwd: root, encoding: 'utf8', maxBuffer: 20 * 1024 * 1024, env: { ...process.env, RITA_AUTOSYNC: 'off' },
  });
}

const boot = `require 'Rita/brain/core/think/RitaThink.php'; require_once 'Rita/brain/learning/RitaEngBookReader.php';
  require_once 'Rita/brain/competences/engineering/solvers/RitaDimsFull.php';
  $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
  $dims = RitaDimsFull::fromRows($m->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'dim.unit' AND version = 1"),
    $m->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'dim.const' AND version = 1"));
  $r = new RitaEngBookReader($m, $dims);`;

const flange = 'Не следует опирать фланец всей широкой плоскостью: при затяжке болтов его края отжимаются и стык раскрывается. Правильно делать узкий выступающий обработанный поясок вокруг отверстий.';
const bearing = 'Нельзя опирать подшипник на буртик выше внутреннего кольца: съёмник не захватит кольцо. Правильно выполнять заплечик вала ниже торца внутреннего кольца.';
const wall = 'Не следует усиливать всю стенку корпуса. Целесообразно поставить ребро в месте передачи нагрузки.';

test('абзацы Орлова: понятие, дефект, приём и причина; посторонний текст — не приём', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-eng-books-'));
  const out = runPhp(`${boot}
    $texts = [${JSON.stringify(flange)}, ${JSON.stringify(bearing)}, ${JSON.stringify(wall)}, 'Кошка спит на окне. Погода сегодня хорошая.'];
    foreach ($texts as $i => $t) $r->read('b' . $i, 'Книга ' . $i, [['Глава 1', $t]]);
    echo json_encode(['candidates' => $r->candidates('candidate', 20), 'stats' => $r->stats()], JSON_UNESCAPED_UNICODE);`, dir);
  const { candidates, stats } = JSON.parse(out);
  assert.equal(candidates.length, 3, 'три приёма, текст про кошку — не приём');
  assert.equal(stats.books, 4);
  assert.equal(stats.pairs, 3);

  const bySubject = Object.fromEntries(candidates.map((c) => [c.subject, c]));
  const f = bySubject['obj:flange_joint'];
  assert.ok(f, 'фланец распознан как obj:flange_joint');
  assert.equal(f.defect, 'wide_unrelieved_contact_face');
  assert.equal(f.remedy_op, 'add_raised_sealing_face_or_recess');
  assert.equal(f.failure_kind, 'sealing');
  assert.equal(f.chapter, 'Глава 1');
  assert.match(f.quote, /фланец всей широкой плоскостью/);
  assert.ok(f.cause_chain.some((s) => /отжимаются/.test(s)), 'причина: края отжимаются');
  assert.ok(f.cause_chain.some((s) => /раскрывается/.test(s)), 'причина: стык раскрывается');

  const b = bySubject['obj:bearing_seat'];
  assert.ok(b, 'подшипник распознан как obj:bearing_seat');
  assert.equal(b.defect, 'shoulder_above_inner_ring');
  assert.equal(b.remedy_op, 'lower_shaft_shoulder');
  assert.equal(b.failure_kind, 'assembly');

  const w = bySubject['obj:housing_wall'];
  assert.ok(w, 'стенка корпуса распознана как obj:housing_wall');
  assert.equal(w.defect, 'over_thickened_whole_wall');
  assert.equal(w.remedy_op, 'add_local_rib');
  assert.equal(w.failure_kind, 'stiffness');
});

test('закрепление по книгам, сомнение при расхождении и приёмка в rita_repair_topology', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-eng-books-promote-'));
  const out = runPhp(`${boot}
    $r->read('orlov', 'Орлов', [['', ${JSON.stringify(flange)}]]);
    $r->read('dunaev', 'Дунаев', [['', ${JSON.stringify(flange)}]]);
    $stage = $r->candidates('stage', 10);
    $first = null; foreach ($stage as $s) if ($s['book'] === 'orlov') $first = $s;
    $accepted = $r->accept($first['id'], true, true);
    $r->read('other', 'Другая книга', [['', 'Не следует опирать фланец всей широкой плоскостью. Правильно оставлять зазор вокруг отверстий.']]);
    $conflict = $r->candidates('conflict', 10);
    $doubt = $m->rows("SELECT id, kind, subject FROM rita_doubt WHERE found_by = 'f5-4-1'");
    $repair = $m->rows("SELECT id, failure_kind, op_code, source FROM rita_repair_topology WHERE id LIKE 'book:%'");
    $causal = $m->rows("SELECT cause, effect FROM rita_causal WHERE source = 'orlov'");
    $draw = $m->rows("SELECT id, code, verified FROM rita_draw_rule WHERE code = 'eng_book.remedy'");
    echo json_encode(compact('stage', 'conflict', 'doubt', 'accepted', 'repair', 'causal', 'draw'), JSON_UNESCAPED_UNICODE);`, dir);
  const r = JSON.parse(out);
  assert.equal(r.stage.length, 2, 'приём двух книг — обе строки stage');
  assert.ok(r.stage.every((c) => c.subject === 'obj:flange_joint'));
  assert.equal(r.conflict.length, 2, 'другой приём той же темы — conflict');
  assert.equal(r.doubt.length, 1, 'расхождение записано в rita_doubt');
  assert.equal(r.doubt[0].kind, 'contradiction');
  assert.equal(r.accepted.ok, true);
  assert.equal(r.accepted.status, 'accepted');
  assert.equal(r.repair.length, 1, 'приёмка пишет строку rita_repair_topology');
  assert.equal(r.repair[0].failure_kind, 'sealing');
  assert.equal(r.repair[0].op_code, 'add_raised_sealing_face_or_recess');
  assert.equal(r.repair[0].source, 'orlov');
  assert.ok(r.causal.length >= 1, 'причинная цепочка записана в rita_causal');
  assert.equal(r.draw.length, 1, 'asRule пишет правило в rita_draw_rule');
  assert.equal(r.draw[0].verified, 1);
});

const crank = 'Ведущий кривошип вращается непрерывно, ведомый ползун совершает возвратно-поступательное движение с выстоем; вращательная пара и поступательная пара.';
const cam = 'Ведущий кулачок вращается непрерывно, ведомый толкатель совершает возвратно-поступательное движение; кулачковая пара и вращательная пара.';

test('кинематические пары Артоболевского: звенья, движения, пары, функция и закон; приёмка в rita_eng_principle и rita_eng_port', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-eng-kin-'));
  const out = runPhp(`${boot}
    $r->read('art1', 'Артоболевский', [['Глава 1', ${JSON.stringify(crank)}], ['Глава 1', ${JSON.stringify(cam)}], ['Глава 2', 'Кошка спит на окне.']]);
    $kin = $r->kinematics('candidate', 20);
    $stats = $r->stats();
    $first = null; foreach ($kin as $k) if ($k['carrier'] === 'obj:crank_slider') $first = $k;
    $acc = $r->acceptMechanism($first['id']);
    $pr = $m->rows("SELECT func_id, n, law_or_proc, carrier_concept, efficiency_typ, pros_ru, cons_ru, source FROM rita_eng_principle WHERE carrier_concept = 'obj:crank_slider'");
    $ports = $m->rows("SELECT port_name, direction, port_kind, interface, params_csv FROM rita_eng_port WHERE concept = 'obj:crank_slider' ORDER BY port_name");
    echo json_encode(compact('kin', 'stats', 'acc', 'pr', 'ports'), JSON_UNESCAPED_UNICODE);`, dir);
  const R = JSON.parse(out);
  assert.equal(R.stats.kinematics, 2, 'два механизма, текст про кошку — не механизм');
  assert.equal(R.kin.length, 2);

  const byCarrier = Object.fromEntries(R.kin.map((k) => [k.carrier, k]));
  const c = byCarrier['obj:crank_slider'];
  assert.ok(c, 'кривошипно-ползунный механизм распознан');
  assert.equal(c.in_concept, 'obj:crank');
  assert.equal(c.in_motion, 'rot_cont');
  assert.equal(c.out_concept, 'obj:slider');
  assert.equal(c.out_motion, 'lin_recip');
  assert.equal(c.pairs, 'prismatic,revolute');
  assert.equal(c.func_id, 'fn:rot_to_lin');
  assert.equal(c.law_or_proc, 'law:crank_slider_kinematics');
  assert.match(c.quote, /ведомый ползун/);

  const k = byCarrier['obj:cam_mechanism'];
  assert.ok(k, 'кулачковый механизм распознан');
  assert.equal(k.in_concept, 'obj:cam');
  assert.equal(k.out_concept, 'obj:follower');
  assert.equal(k.pairs, 'cam,revolute');
  assert.equal(k.law_or_proc, 'law:cam_kinematics');

  assert.equal(R.acc.ok, true);
  assert.equal(R.acc.ports, 3, 'вход, выход и опора');
  assert.equal(R.pr.length, 1, 'приёмка пишет носитель в rita_eng_principle');
  assert.equal(R.pr[0].func_id, 'fn:rot_to_lin');
  assert.equal(R.pr[0].law_or_proc, 'law:crank_slider_kinematics');
  assert.equal(R.pr[0].source, 'art1');
  assert.match(R.pr[0].pros_ru, /вращения/, 'достоинство механизма словами');
  assert.match(R.pr[0].cons_ru, /ход/);

  assert.equal(R.ports.length, 3, 'порты носителя в rita_eng_port');
  const port = Object.fromEntries(R.ports.map((p) => [p.port_name, p]));
  assert.equal(port['in_shaft'].direction, 'in');
  assert.equal(port['in_shaft'].port_kind, 'mech_rot');
  assert.equal(port['in_shaft'].interface, 'key_shaft');
  assert.equal(port['out_rod'].direction, 'out');
  assert.equal(port['out_rod'].port_kind, 'mech_lin');
  assert.equal(port['mount_base'].direction, 'mount');
  assert.equal(port['mount_base'].port_kind, 'mech_mount');
});

const wallFormula = 'Толщину стенки чугунного литого корпуса редуктора принимают s = (0,025…0,03) aw + 3 мм, но не менее 8 мм';
const badFormula = 'Скорость перемещения v = 3 d + 2, м/с';

test('эмпирические формулы: размерность сверяет RitaDimsFull (сошлась — hypothesis, не сошлась — не правило); приёмка в rita_design_calc', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-eng-formula-'));
  const out = runPhp(`${boot}
    $r->read('dunaev', 'Дунаев', [['', ${JSON.stringify(wallFormula)}], ['', ${JSON.stringify(badFormula)}]]);
    $forms = $r->formulas('all', 20);
    $stats = $r->stats();
    $acc = null; foreach ($forms as $f) if ($f['var'] === 's') $acc = $r->acceptFormula($f['id']);
    $calc = $m->rows("SELECT id, domain, var, expr, cond, why, source, sure, verified FROM rita_design_calc WHERE var = 's' AND source = 'dunaev'");
    $dvar = $m->rows("SELECT var, kind, unit FROM rita_design_var WHERE domain = 'book_formulas' AND var = 's'");
    $dom = $m->rows("SELECT domain, kind FROM rita_design_domain WHERE domain = 'book_formulas'");
    echo json_encode(compact('forms', 'stats', 'acc', 'calc', 'dvar', 'dom'), JSON_UNESCAPED_UNICODE);`, dir);
  const R = JSON.parse(out);
  assert.equal(R.stats.formulas, 1, 'формула с сошедшейся размерностью — кандидат, формула с расхождением — не правило');
  assert.equal(R.forms.length, 1);

  const f = R.forms[0];
  assert.equal(f.var, 's');
  assert.equal(f.unit, 'мм');
  assert.equal(f.expr, '(((0.025+0.03)/2))*aw + 3');
  assert.equal(f.dims_status, 'ok');
  assert.equal(f.status, 'hypothesis');
  assert.equal(f.limit_op, '>=');
  assert.equal(f.limit_rhs, '8');
  assert.ok(f.dims_got.length > 0 && f.dims_want.length > 0, 'размерности левой и правой части записаны');
  assert.equal(f.dims_got, f.dims_want);

  assert.equal(R.acc.ok, true);
  assert.equal(R.acc.domain, 'book_formulas');
  assert.equal(R.calc.length, 1, 'приёмка пишет строку rita_design_calc');
  assert.equal(R.calc[0].domain, 'book_formulas');
  assert.equal(R.calc[0].var, 's');
  assert.equal(R.calc[0].expr, '(((0.025+0.03)/2))*aw + 3');
  assert.equal(R.dvar[0]?.unit, 'мм', 'единица — у переменной области (rita_design_var), у строки расчёта её нет');
  assert.equal(R.calc[0].cond, '>=8');
  assert.equal(Number(R.calc[0].sure), 0, 'гипотеза без уверенности');
  assert.equal(Number(R.calc[0].verified), 0, 'гипотеза не проверена');
  assert.ok(R.calc[0].why.length > 0);
  assert.equal(R.dom.length, 1, 'область приёмки создана');
  assert.equal(R.dom[0].kind, 'node');
});

// f5-4-3, П-331: десять известных гибридных машин скрываются из базы (status = hidden), движку остаются только
// функции и требуемые процессы; стенд перебирает носители принципов, соединяет их портами и проверяет, что ожидаемая
// структурная схема попала в топ-3. Успех — не меньше порога (7 из 10), а не подгонка под конкретную машину.
test('стенд слепого переоткрытия: 10 скрытых гибридов, ожидаемая схема в топ-3 не менее чем у 7', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-blind-rediscovery-'));
  const cli = path.join(root, 'Rita', 'tools', 'blind-rediscovery.php');
  const out = execFileSync('php', [cli, path.join(dir, 'brain.sqlite'), dir], {
    cwd: root, encoding: 'utf8', maxBuffer: 20 * 1024 * 1024, env: { ...process.env, RITA_AUTOSYNC: 'off' },
  });
  const r = JSON.parse(out);
  assert.equal(r.schema, 'rita-blind-rediscovery/1');
  assert.equal(r.machines, 10, 'десять гибридных машин в стенде');
  assert.equal(r.threshold, 7);
  assert.ok(r.rediscovered >= 7, `переоткрыто ${r.rediscovered} из ${r.machines}`);
  assert.equal(r.passed, true);
  assert.ok(r.results.every((x) => x.hidden === true), 'во время синтеза машина скрыта');
  assert.ok(r.results.every((x) => x.missing.length === 0), 'для каждой машины нашлись носители функций');

  const by = Object.fromEntries(r.results.map((x) => [x.id, x]));
  assert.equal(by['hybrid:motor_reducer'].expected, 'obj:electric_motor>obj:gearbox');
  assert.equal(by['hybrid:motor_reducer'].rank, 1, 'мотор-редуктор — первая схема');
  assert.equal(by['hybrid:hopper_feeder'].expected, 'obj:weigh_hopper>obj:rotary_feeder');
  assert.equal(by['hybrid:hopper_feeder'].rank, 1, 'бункер-питатель — первая схема');
  assert.equal(by['hybrid:filter_press'].top[0].signature, 'obj:filter_press');
  assert.equal(by['hybrid:conveyor_drive'].top[0].signature, 'obj:electric_motor>obj:gearbox>obj:belt_conveyor');
  assert.equal(by['hybrid:screw_table'].top[0].signature, 'obj:electric_motor>obj:lead_screw>obj:linear_guide');

  for (const x of r.results) assert.ok(x.top.some((c) => c.signature === x.expected), `${x.id}: ожидаемая схема в топ-3`);
  for (const x of r.results.filter((x) => x.matched)) {
    const c = x.top[x.rank - 1];
    assert.equal(c.signature, x.expected);
    assert.equal(c.blocking, 0, `${x.id}: схема собрана без блокирующих находок`);
  }
});

