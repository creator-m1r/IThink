// Слои динамики (Rita/docs/59-DYNAMICS.md, D-293r): среда исполнения с постоянными и наследованием, процесс с правилами
// величин и условиями перехода, сцена во времени с памятью. Одни и те же сущности: на Земле трос рвётся, на Луне машина
// сдвигается (вес меньше); величины сущности — из картины мира (масса машины); не хватает величины — честно «не хватает».
// Запуск: node --test Rita/tests/rita-dynamics.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('динамическая сцена: среда меняет исход, величины из картины мира, нехватка — названа', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-dynamics-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $d = new RitaDynamics($m, new RitaWorld($m, new RitaTrace()));
      $scene = fn($env, $set) => $d->run(['env' => $env, 'process' => 'proc:towing', 'roles' => ['agent' => 'obj:tow_truck', 'object' => 'obj:car', 'tool' => 'obj:thing'], 'set' => $set, 't_end' => 30, 'dt' => 0.5]);
      $set = ['agent.F_max' => 60000, 'agent.k' => 4000, 'object.mu' => 4, 'tool.F_break' => 50000];
      $earth = $scene('exec:earth_surface', $set); $moon = $scene('exec:moon_surface', $set);
      unset($set['tool.F_break']); $miss = $scene('exec:earth_surface', $set);
      echo json_encode(['env' => $d->envParams('exec:underwater'), 'earth' => $earth, 'moon' => $moon, 'miss' => $miss,
        'mem' => (int)$m->value('SELECT COUNT(*) FROM rita_dyn_event WHERE scene = ?', [$earth['id']]), 'expr' => $d->evaluate('max(2, 3) ^ 2 - -1', fn($x) => null)], JSON_UNESCAPED_UNICODE);`;
    const o = JSON.parse(execFileSync('php', ['-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8', maxBuffer: 1 << 26, env: { ...process.env, RITA_AUTOSYNC: 'off' } }));
    assert.equal(o.env.g, 9.81, 'под водой — g от Земли (наследование среды)');
    assert.equal(o.env.rho, 1000, 'своя плотность среды');
    assert.deepEqual(o.earth.state, { tool: 'разорван' });
    assert.equal(o.earth.values['object.m'], 1500, 'масса машины — из картины мира');
    assert.match(o.earth.events.find((e) => e.kind === 'state').text, /^трос рвётся: натяжение 52000 Н больше разрывной нагрузки 50000 Н/);
    assert.deepEqual(o.moon.state, { object: 'на дороге' }, 'на Луне вес меньше — машина сдвигается раньше разрыва и цепочкой процессов доезжает до дороги');
    assert.ok(o.moon.events.some((e) => /^застрявшая машина сдвинулась/.test(e.text)), 'переход «сдвинулась» — в ходе сцены');
    assert.ok(o.miss.missing.includes('tool.F_break'), 'не хватает разрывной нагрузки — сказано, а не выдумано');
    assert.ok(o.mem >= 3, 'ход сцены записан в память динамики');
    assert.equal(o.expr, 10);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('процесс из слоёв смысла: текст → системы, действие, инструмент, среда из текста, процесс мира и исход', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-pscene-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $ps = new RitaProcessScene($m);
      $set = ['agent.F_max' => 60000, 'agent.k' => 4000, 'object.mu' => 4, 'tool.F_break' => 50000];
      $earth = $ps->build('Машина застряла на обочине. Эвакуатор тянет машину тросом.', null, $set);
      $moon = $ps->build('На Луне эвакуатор тянет машину тросом.', null, $set);
      $fallE = $ps->build('Камень упал с высоты 20 м.'); $tow3 = $ps->build('Машина застряла на обочине. Эвакуатор тянет машину тросом на 3 тонны.'); $fallM = $ps->build('На Луне камень упал с высоты 20 м.');
      $rope = $ps->build('Машина застряла на обочине. Эвакуатор тянет машину тросом на 500 кг.');
      echo json_encode(['spaceFall' => $ps->build('Камень упал с высоты 20 м.')['space'], 'spaceTow' => $tow3['space'], 'fallE' => $fallE['processes'][0], 'fallM' => $fallM['processes'][0], 'rope' => $rope['processes'][0], 'earth' => $earth, 'moon' => $moon, 'parts' => (int)$m->value('SELECT COUNT(*) FROM rita_pscene_part WHERE scene = ?', [$earth['id']])], JSON_UNESCAPED_UNICODE);`;
    const o = JSON.parse(execFileSync('php', ['-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8', maxBuffer: 1 << 26, env: { ...process.env, RITA_AUTOSYNC: 'off' } }));
    const pull = o.earth.events.find((e) => e.action === 'тянуть');
    assert.equal(pull.subj, 'obj:tow_truck');
    assert.equal(pull.tool, 'word:трос', 'чем тянут — творительный без предлога');
    assert.deepEqual(o.earth.processes[0].roles, { agent: 'obj:tow_truck', object: 'obj:car', tool: 'word:трос' }, 'роль процесса выбрала смысл: машина — автомобиль');
    assert.deepEqual(o.earth.processes[0].state, { tool: 'разорван' });
    assert.equal(o.moon.env, 'exec:moon_surface', 'среда — из текста');
    assert.deepEqual(o.moon.processes[0].state, { object: 'на дороге' });
    assert.ok(o.earth.parts.some((p) => p.layer === 'space' && p.data.rel), 'пространство: «на обочине»');
    assert.ok(o.parts >= 6, 'сцена записана фрагментами слоёв');
    const hit = (p) => p.events.find((e) => e.kind === 'state');
    const stone = Object.values(o.spaceFall)[0];
    assert.deepEqual([stone.start[2], stone.end[2]], [20, 0], 'камень: высота 20 → 0 (траектория в пространстве)');
    assert.deepEqual(o.spaceTow['obj:car'].start, [0, 0, 1], 'машина — на обочине (опора отношения места)');
    assert.equal(o.spaceTow['obj:car'].end[0], 5.1, 'вытащена на 5,1 м к тягачу');
    assert.equal(hit(o.fallE).t, 2, 'падение с 20 м на Земле — 2 с (√(2h/g) = 2,02)');
    assert.match(hit(o.fallE).text, /скорость удара 19,62 м\/с/);
    assert.equal(hit(o.fallM).t, 5, 'на Луне — 5 с (4,97)');
    assert.match(hit(o.rope).text, /^трос рвётся/, 'трос «на 500 кг» — нагрузка из текста, состояние «застряла» — из текста');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('память сцены в разговоре: «Что стало с тросом?», «Где машина?» — из фрагментов сцены, без пересчёта', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-pscene-talk-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $t = new RitaThink($m, null);
      $q = fn($x) => $t->think('dyn', $x, ['now' => '12:00'])['reply'];
      echo json_encode([$q('Что будет, если эвакуатор потянет застрявшую машину на обочине тросом на 500 кг?'), $q('Что стало с тросом?'),
        $q('Что будет, если эвакуатор потянет застрявшую машину на обочине тросом на 3 тонны?'), $q('Где машина?')], JSON_UNESCAPED_UNICODE);`;
    const o = JSON.parse(execFileSync('php', ['-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8', maxBuffer: 1 << 26, env: { ...process.env, RITA_AUTOSYNC: 'off' } }));
    assert.match(o[0], /^Через [\d,]+ с трос рвётся/, o[0]);
    assert.match(o[1], /^Через [\d,]+ с трос рвётся/, 'вопрос о тросе — из памяти сцены');
    assert.match(o[2], /машина на дороге/, o[2]);
    assert.match(o[3], /^Машина — в точке \(5,1; 0; 1\) м, начинала в \(0; 0; 1\)/, o[3]);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

