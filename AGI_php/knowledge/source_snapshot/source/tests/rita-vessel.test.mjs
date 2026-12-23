// Сосуд и аппарат (RitaShellVesselSolver, f6-1-2): обечайка, днища, вакуум с кольцами жёсткости и штуцеры
// (ГОСТ 34233.1/2/3, ai-engineer/15, §3б). Единицы — мм, МПа, Н. Запуск: node --test Rita/tests/rita-vessel.test.mjs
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
  const memDir = path.join(os.tmpdir(), `rita-vessel-${process.pid}-${Date.now()}-${Math.random().toString(36).slice(2)}`);
  mkdirSync(memDir, { recursive: true });
  try {
    const code = `
      require 'Rita/brain/infra/RitaMemory.php';
      require 'Rita/brain/competences/engineering/solvers/RitaShellVesselSolver.php';
      $m = RitaMemory::open(':memory:');
      $m->deploy(null, getenv('RITA_MEMORY_DIR'));
      $scene = json_decode(stream_get_contents(STDIN), true);
      echo json_encode((new RitaShellVesselSolver($m))->solve($scene), JSON_UNESCAPED_UNICODE);`;
    const r = spawnSync('php', ['-d', 'memory_limit=512M', '-r', code], {
      cwd: root, input: JSON.stringify(scene), encoding: 'utf8', maxBuffer: 1 << 26,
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

const shellBase = { D: 1000, p: 1.6, sigma: 160, phi: 1, c1: 1, c2: 0, c3: 0, E: 200000 };

test('обечайка под внутренним давлением: расчётная и исполнительная толщина, допускаемое давление', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const out = solve({ shell: shellBase });
  assert.equal(out.ok, true, out.error);
  const sh = out.shell;
  assert.equal(sh.ok, true, sh.error);
  close(sh.s_r, 1.6 * 1000 / (2 * 160 - 1.6), 's_r = pD/(2φσ−p)');
  close(sh.s_r, 5.025125628140704, 's_r = 5,0251');
  close(sh.c, 1, 'прибавка c = c1 + c2 + c3');
  close(sh.s, sh.s_r + 1, 's = s_r + c');
  close(sh.s_eff, sh.s_r, 's_eff = s − c = s_r');
  close(sh.p_allow, 2 * 160 * sh.s_eff / (1000 + sh.s_eff), '[p] = 2φσ(s−c)/(D+(s−c))');
  close(sh.p_allow, 1.6, '[p] возвращает заданное p');
  close(sh.safety, 1, 'запас [p]/p');
  assert.equal(sh.checks[0].id, 'shell_strength');
  assert.equal(sh.checks[0].passed, true);
  assert.equal(sh.standard, 'gost34233.1-2017');
});

test('обечайка по материалу: [σ] = min(σ_в/n_в, σ_т/n_т), коэффициент шва по контролю', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const out = solve({ shell: { D: 1000, p: 1.6, material: 'mat:09g2s', weld_control: 'full', c1: 1 } });
  assert.equal(out.ok, true, out.error);
  const sh = out.shell;
  close(sh.phi, 1.0, 'φ полного контроля из справочника');
  close(sh.sigma, 510 / 2.4, '[σ] = σ_в/n_в = 212,5');
  close(sh.sigma, 212.5, 'σ_в/n_в < σ_т/n_т');
  close(sh.E, 200000, 'E из модуля упругости материала');
  close(sh.s_r, 1.6 * 1000 / (2 * 212.5 - 1.6), 's_r по [σ] материала');

  const sampled = solve({ shell: { D: 1000, p: 1.6, sigma: 160, weld_control: 'sample', c1: 0 } });
  close(sampled.shell.phi, 0.9, 'φ выборочного контроля');
});

test('днище: радиус кривизны по высоте выпуклой части и по справочнику, толщина и запас', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const byHeight = solve({ shell: shellBase, head: { kind: 'elliptic_2_1', height: 250 } });
  assert.equal(byHeight.head.ok, true, byHeight.head.error);
  const h = byHeight.head;
  close(h.R, 1000 * 1000 / (4 * 250), 'R = D²/(4H)');
  close(h.R, 1000, 'R = D при H = D/4');
  close(h.K, 1, 'K = R/D');
  close(h.s_r, 1.6 * 1000 / (2 * 160 - 0.5 * 1.6), 's_r = pR/(2φσ−0,5p)');
  close(h.s_r, 5.012531328320803, 's_r днища = 5,0125');
  close(h.p_allow, 1.6, '[p] днища возвращает p');
  assert.equal(h.standard, 'gost34233.2-2017');

  const byDb = solve({ shell: shellBase, head: { kind: 'elliptic_2_1' } });
  close(byDb.head.R, 900, 'R = 0,9·D из справочника (elliptic_2_1)');
  close(byDb.head.s_r, 1.6 * 900 / (2 * 160 - 0.5 * 1.6), 's_r по справочному радиусу');

  const hemi = solve({ shell: shellBase, head: { kind: 'hemispherical' } });
  close(hemi.head.R, 500, 'полусфера: R = D/2');
  close(hemi.head.s_r, 1.6 * 500 / (2 * 160 - 0.5 * 1.6), 's_r полусферы');
});

test('коническое днище: толщина по полууглу при вершине, справочный угол и допускаемое давление', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const cos30 = Math.cos(Math.PI / 6);
  const cone = solve({ shell: shellBase, head: { kind: 'conical', alpha: 30 } });
  assert.equal(cone.head.ok, true, cone.head.error);
  const h = cone.head;
  assert.equal(h.conical, true, 'коническое днище распознано');
  close(h.alpha, 30, 'полуугол при вершине из сцены');
  close(h.cos_alpha, cos30, 'cos α');
  close(h.R, 1000 / (2 * cos30), 'приведённый радиус R = D/(2·cos α)');
  close(h.s_r, 1.6 * 1000 / (2 * 160 * cos30 - 1.6), 's_r = pD/(2φσ·cos α − p)');
  close(h.s_r, 5.807029592882687, 's_r конического днища = 5,8070');
  close(h.p_allow, 2 * 160 * cos30 * h.s_eff / (1000 + h.s_eff), '[p] = 2φσ·cos α·(s−c)/(D+(s−c))');
  close(h.p_allow, 1.6, '[p] конического днища возвращает p');
  assert.equal(h.checks[0].passed, true);

  const byKb = solve({ shell: shellBase, head: { kind: 'conical' } });
  close(byKb.head.alpha, 30, 'полуугол по умолчанию из справочника');
  close(byKb.head.s_r, h.s_r, 'тот же результат по справочному углу');

  const steep = solve({ shell: shellBase, head: { kind: 'cone', half_angle: 45 } });
  close(steep.head.alpha, 45, 'синоним half_angle');
  close(steep.head.s_r, 1.6 * 1000 / (2 * 160 * Math.cos(Math.PI / 4) - 1.6), 'крутой конус толще');

  const bad = solve({ shell: shellBase, head: { kind: 'conical', alpha: 90 } });
  assert.equal(bad.head.error, 'head.kind', 'полуугол 90 градусов невозможен');
});

test('вакуум: прочность и устойчивость, кольца жёсткости уменьшают шаг и поднимают [p]', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const ringed = solve({ shell: shellBase, vacuum: { p: 0.05, length: 2000, rings: { count: 3 } } });
  assert.equal(ringed.vacuum.ok, true, ringed.vacuum.error);
  const v = ringed.vacuum;
  const sEff = v.s_eff;
  close(v.l, 2000 / 4, 'шаг l = L/(кольца+1) = 500');
  close(v.l_eff, 500, 'l_eff = l при l < K_l·D');
  close(v.p_pro, 2 * 160 * sEff / (1000 + sEff), 'p_проч');
  close(v.p_pro, 1.6, 'p_проч = 1,6');
  close(v.p_e, 18 * 200000 * (sEff / 1000) ** 2 * (sEff / 500), 'p_упр = K_у·E·((s−c)/D)²·((s−c)/l)');
  close(v.p_e, 0.9136361334969589, 'p_упр = 0,91364');
  const expectAllow = v.p_pro / Math.sqrt(1 + (v.p_pro / v.p_e) ** 2);
  close(v.p_allow, expectAllow, '[p] = p_проч/√(1+(p_проч/p_упр)²)');
  close(v.p_allow, 0.7933970250743142, '[p] = 0,79340');
  close(v.safety, v.p_allow / 0.05, 'запас по наружному давлению');
  assert.equal(v.checks[0].id, 'shell_external');
  assert.equal(v.checks[0].passed, true);

  const plain = solve({ shell: shellBase, vacuum: { p: 0.05, length: 2000 } });
  close(plain.vacuum.l, 2000, 'без колец шаг равен длине');
  close(plain.vacuum.p_e, 0.22840903337423973, 'p_упр без колец вчетверо меньше');
  assert.ok(plain.vacuum.p_allow < v.p_allow, 'кольца повышают допускаемое давление');

  const hard = solve({ shell: shellBase, vacuum: { p: 0.5, length: 2000 } });
  assert.ok(hard.vacuum.rings_required >= 1, `нужны кольца, получено ${hard.vacuum.rings_required}`);
  assert.equal(hard.vacuum.checks[0].passed, false, 'вакуум 0,5 МПа не проходит без колец');
});

test('штуцер: диаметр без укрепления, площади ослабления, обечайки, штуцера и накладного кольца', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const out = solve({ shell: shellBase, nozzles: [{ tag: 'N1', d: 200, s_nozzle: 10, length: 200, pad: { width: 100, thickness: 6 } }] });
  assert.equal(out.ok, true, out.error);
  const n = out.nozzles[0];
  assert.equal(n.ok, true, n.error);
  close(n.d0, 2 * Math.sqrt(1000 * n.s_r), 'd_0 = K_n·sqrt(D·(s−c)) (s_eff = s_r)');
  assert.equal(n.needs_reinforcement, true, 'd = 200 > d_0 = 141,8');
  close(n.A_req, 200 * n.s_r, 'A_отв = d·s_r');
  close(n.A_req, 1005.0251256281408, 'A_отв = 1005,03');
  close(n.A_shell, 0, 'избытка обечайки нет (s = s_r + c)');
  close(n.A_nozzle, 2 * 200 * (10 - 1.6 * 200 / (2 * 160 - 1.6)), 'A_штуцера');
  close(n.A_pad, 600, 'A_накладного = 100·6');
  close(n.A_have, n.A_shell + n.A_nozzle + n.A_pad, 'A_на = сумма');
  close(n.safety, n.A_have / n.A_req, 'запас A_на/A_отв');
  close(n.safety, 4.177, 'запас 4,177');
  assert.equal(n.passed, true);
  assert.equal(n.standard, 'gost34233.3-2017');

  const small = solve({ shell: shellBase, nozzles: [{ tag: 'N2', d: 40 }] });
  assert.equal(small.nozzles[0].needs_reinforcement, false, 'd = 40 < d_0');
  assert.equal(small.nozzles[0].passed, true, 'малое отверстие укрепления не требует');
  close(small.nozzles[0].A_req, 0, 'A_отв = 0 без ослабления');
});

test('штуцер: усиленная обечайка даёт запас, тонкая — не проходит', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const thick = solve({ shell: { ...shellBase, s: 21 }, nozzles: [{ tag: 'N3', d: 300 }] });
  const n = thick.nozzles[0];
  const sEff = 21 - 1;
  const zone = Math.sqrt(1000 * sEff);
  close(n.A_shell, (sEff - n.s_r) * zone, 'избыток обечайки в зоне b');
  close(n.A_have, n.A_shell, 'только металл обечайки');
  assert.equal(n.passed, true, 'толстая обечайка компенсирует отверстие');
  close(n.safety, n.A_shell / n.A_req, 'запас = A_об/A_отв');

  const thin = solve({ shell: { ...shellBase, s: 6 }, nozzles: [{ tag: 'N4', d: 200 }] });
  assert.equal(thin.nozzles[0].passed, false, 'тонкая обечайка не компенсирует — нужно кольцо или штуцер толще');
  assert.ok(thin.nozzles[0].safety < 1, 'запас меньше единицы');
});

test('отказы — кодом: вход, размеры, материал, коэффициент шва, вакуум, штуцер', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const noInput = solve({});
  assert.equal(noInput.ok, false);
  assert.equal(noInput.error, 'input');

  const noD = solve({ shell: { p: 1.0 } });
  assert.equal(noD.shell.error, 'shell.D');

  const noP = solve({ shell: { D: 1000 } });
  assert.equal(noP.shell.error, 'shell.p');

  const noSigma = solve({ shell: { D: 1000, p: 1.6 } });
  assert.equal(noSigma.shell.error, 'shell.sigma');

  const badPhi = solve({ shell: { D: 1000, p: 1.6, sigma: 160, phi: 1.5 } });
  assert.equal(badPhi.shell.error, 'shell.phi');

  const badHead = solve({ shell: shellBase, head: { kind: 'banana' } });
  assert.equal(badHead.head.error, 'head.kind');

  const noE = solve({ vacuum: { p: 0.05, length: 2000, D: 1000, sigma: 160, phi: 1, s: 8 } });
  assert.equal(noE.vacuum.error, 'vacuum.E');

  const noVacLen = solve({ shell: shellBase, vacuum: { p: 0.05 } });
  assert.equal(noVacLen.vacuum.error, 'vacuum.length');

  const badNozzle = solve({ shell: shellBase, nozzles: [{ tag: 'X', d: 0 }] });
  assert.equal(badNozzle.ok, false);
  assert.equal(badNozzle.nozzles[0].error, 'nozzle.d');
  assert.equal(badNozzle.error, 'nozzle.d');

  for (const r of [noD, noP, noSigma, badPhi, badHead, noE, noVacLen]) {
    const code = r.shell?.error ?? r.head?.error ?? r.vacuum?.error ?? r.error;
    assert.equal(typeof code, 'string');
    assert.ok(code.length > 0 && !/[а-яё]/i.test(code), `причина кодом: ${code}`);
  }
});

test('реальный вход: порт solver.vessel держит контракт', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const memDir = path.join(os.tmpdir(), `rita-vessel-port-${process.pid}-${Date.now()}`);
  mkdirSync(memDir, { recursive: true });
  try {
    const code = `
      require 'Rita/brain/core/think/RitaThink.php';
      require_once 'Rita/brain/ports/RitaPorts.php';
      $m = RitaMemory::open(':memory:');
      $m->deploy(null, getenv('RITA_MEMORY_DIR'));
      $ctx = new RitaPorts($m);
      $out = $ctx->port('solver.vessel')->call(['scene' => [
        'shell' => ['D' => 1000, 'p' => 1.6, 'sigma' => 160, 'phi' => 1.0, 'c1' => 1.0, 'E' => 200000],
        'vacuum' => ['p' => 0.05, 'length' => 2000, 'rings' => ['count' => 3]],
        'nozzles' => [['tag' => 'N1', 'd' => 200, 's_nozzle' => 10, 'length' => 200, 'pad' => ['width' => 100, 'thickness' => 6]]],
      ]]);
      echo json_encode($out, JSON_UNESCAPED_UNICODE);`;
    const r = spawnSync('php', ['-d', 'memory_limit=512M', '-r', code], {
      cwd: root, encoding: 'utf8', maxBuffer: 1 << 26,
      env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir },
    });
    assert.equal(r.status, 0, r.stderr || r.stdout);
    const out = JSON.parse(r.stdout);
    assert.equal(out.ok, true, out.error);
    close(out.shell.s_r, 5.025125628140704, 's_r через порт');
    close(out.vacuum.p_allow, 0.7933970250743142, '[p]нар через порт');
    close(out.nozzles[0].safety, 4.177, 'запас штуцера через порт');
    assert.equal(out.checks.length, 3, 'три проверки: обечайка, вакуум, штуцер');
  } finally {
    rmSync(memDir, { recursive: true, force: true });
  }
});
