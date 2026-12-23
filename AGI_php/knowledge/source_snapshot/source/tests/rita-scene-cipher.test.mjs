// Шифр сцены (D-496m): «@ сцена.3d / O1 предмет x= z= / P1 box … / -O2 / ? сцена.3d» → сцена из предметов картины мира,
// проверка предметов мерилом и пересечений между ними, правка и удаление шифром, обратный шифр.
// Запуск: node --test Rita/tests/rita-scene-cipher.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync, readFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..', '..');
const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('шифр сцены: собрать, найти пересечение, поправить, спросить', { skip: !hasPhp }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-scene-'));
  try {
    const code = `putenv('RITA_AUTOSYNC=off'); require 'Rita/brain/infra/RitaMemory.php'; require 'Rita/brain/competences/modeling/RitaSceneCipher.php';
      $m = RitaMemory::open($argv[1] . '/b.sqlite'); $m->deploy(null, $argv[1] . '/mem'); $s = new RitaSceneCipher($m); $o = [];
      foreach (json_decode($argv[2], true) as $x) { $r = $s->run($x, $argv[1] . '/out'); $o[] = ['ok' => $r['ok'], 'brief' => $r['brief']]; }
      echo json_encode($o, JSON_UNESCAPED_UNICODE);`;
    const steps = ['@ сад.3d\nO1 дом\nO2 ель x=2 z=0\nO3 скамейка x=-9 z=5 ry=90\nP1 box 1 1 1 x=9 z=6 ; ящик', '@ сад.3d\nO2 ель x=11 z=-2', '? сад.3d', '@ сад.3d\n-P1\nO4 самолётик'];
    const [mk, fix, ask, bad] = JSON.parse(execFileSync('php', ['-d', 'memory_limit=2048M', '-r', code, dir, JSON.stringify(steps)], { cwd: ROOT, encoding: 'utf8', maxBuffer: 32 << 20 }));
    assert.equal(mk.ok, false); assert.match(mk.brief, /пересечений 1 \(O1×O2\)/, 'ель внутри дома замечена');
    assert.equal(fix.ok, true, fix.brief); assert.match(fix.brief, /объектов 4, пересечений 0 \| ok$/);
    assert.match(ask.brief, /^сад\.3d: O1 дом ✓; O2 ель ✓; O3 скамейка ✓; P1 box ✓/);
    assert.equal(bad.ok, false); assert.doesNotMatch(bad.brief, /P1/, '-P1 убрал тело'); assert.match(bad.brief, /O4 нет понятия самолётик/);
    const scene = JSON.parse(readFileSync(path.join(dir, 'out', 'сад.json'), 'utf8'));
    assert.ok(scene.parts.some((p) => p.part.startsWith('O3.')), 'части предметов в сцене с ключом объекта');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

// Сборка из деталей (D-500m): деталь описана один раз (D: эскизы и операции в её осях), в сборке (A) — экземпляры (I)
// со своим местом и поворотом; ленточный конвейер — 8 деталей, 22 экземпляра, ролики по DIN 15207 (ось с лысками в пазах рамы).
test('конвейер из деталей: экземпляры, сборка без пересечений, отделки по смыслу', { skip: !hasPhp }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-conv-'));
  try {
    const code = `putenv('RITA_AUTOSYNC=off'); require 'Rita/brain/infra/RitaMemory.php'; require 'Rita/brain/competences/modeling/RitaSceneCipher.php';
      $m = RitaMemory::open($argv[1] . '/b.sqlite'); $m->deploy(null, $argv[1] . '/mem'); $c = new RitaSceneCipher($m);
      $r = $c->run(file_get_contents('Rita/tests/fixtures/scenes/conveyor.cipher'), $argv[1] . '/out');
      $q = $c->run('? конвейер.3d', $argv[1] . '/out');
      $s = json_decode(file_get_contents($argv[1] . '/out/конвейер.json'), true);
      $f = []; foreach ($s['parts'] as $p) $f[$p['part']] = $p['finish'] ?? '';
      $rollers = count(array_filter($s['parts'], fn($p) => ($p['detail'] ?? '') === 'D1' && str_ends_with($p['part'], 'V1.revolve')));
      $left = array_values(array_filter($s['parts'], fn($p) => str_starts_with($p['part'], 'I2.')))[0];
      echo json_encode(['ok' => $r['ok'], 'brief' => $r['brief'], 'again' => $q['brief'], 'f' => $f, 'rollers' => $rollers, 'left' => [$left['origin'], $left['rot']]], JSON_UNESCAPED_UNICODE);`;
    const r = JSON.parse(execFileSync('php', ['-d', 'memory_limit=2048M', '-r', code, dir], { cwd: ROOT, encoding: 'utf8', maxBuffer: 64 << 20 }));
    assert.equal(r.ok, true, r.brief); assert.match(r.brief, /объектов 29, пересечений 0 \| ok$/);
    assert.equal(r.again, r.brief, 'исходник сохраняет детали и сборку: «?» даёт ту же сборку');
    assert.equal(r.rollers, 8, 'деталь «ролик» описана один раз — в сборке 8 экземпляров');
    assert.equal(r.f['I13.V2.revolve'], 'steelPolished', 'ось ролика — шлифованная сталь'); assert.equal(r.f['I13.V1.revolve'], 'aluminium', 'труба ролика — алюминий');
    assert.equal(r.f['I9.E1.extrude'], 'castIron', 'корпус подшипника — чугун'); assert.equal(r.f['I1.E1.extrude'], 'graphite', 'боковина — антрацит');
    assert.deepEqual(r.left[0].map((v) => Math.round(v)), [-279, 750, 2000], 'левая боковина — та же деталь, развёрнута на 180°');
    const [a, b, c] = r.left[1].map((d) => Math.round(Math.abs(d)));
    assert.ok((b === 180 && a === 0 && c === 0) || (a === 180 && b === 0 && c === 180), 'разворот на 180° вокруг вертикали (любая запись углов): ' + r.left[1]);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});


// Плоскости, эскиз на плоскости, вырез, массив выреза, булева (D-501m): фланец — одно тело, восемь операций.
test('фланец: плоскости PL, вырезы C, массив M, объединение B', { skip: !hasPhp }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-flange-'));
  try {
    const code = `putenv('RITA_AUTOSYNC=off'); require 'Rita/brain/infra/RitaMemory.php'; require 'Rita/brain/competences/modeling/RitaSceneCipher.php';
      $m = RitaMemory::open($argv[1] . '/b.sqlite'); $m->deploy(null, $argv[1] . '/mem');
      $r = (new RitaSceneCipher($m))->run(file_get_contents('Rita/tests/fixtures/scenes/flange.cipher'), $argv[1] . '/out');
      $s = json_decode(file_get_contents($argv[1] . '/out/фланец.json'), true); $p = $s['parts'][0];
      echo json_encode(['ok' => $r['ok'], 'n' => count($s['parts']), 'ops' => array_column($p['ops'], 'op'), 'rot' => $p['rot'], 'dims' => $s['check']['dims'],
        'hole' => array_slice($p['ops'], 2, 1)[0]['tool']['origin']], JSON_UNESCAPED_UNICODE);`;
    const r = JSON.parse(execFileSync('php', ['-d', 'memory_limit=2048M', '-r', code, dir], { cwd: ROOT, encoding: 'utf8', maxBuffer: 64 << 20 }));
    assert.equal(r.ok, true); assert.equal(r.n, 1, 'одно тело');
    assert.deepEqual(r.ops, ['union', 'subtract', 'subtract', 'subtract', 'subtract', 'subtract', 'subtract', 'subtract'], 'бобышка, центральное, 6 отверстий массивом');
    assert.deepEqual(r.rot.map(Math.round), [-90, 0, 0], 'эскиз на горизонтальной плоскости ZX — нормаль вверх');
    assert.equal(Math.round(r.dims.height), 32, 'высота с бобышкой 12 + 20');
    assert.equal(Math.round(r.hole[1]), 0, 'вырез Z-12 от плоскости на 12 — от верха до низа диска');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

// Переводчик потока батонов (D-504m): прямой поток на круглых ремнях, станция поднимаемых роликов поворачивает годный батон
// на 90° на отвод, брак едет прямо в контейнер; батон — по сечениям (LF), движение — шарниры (J), вырез без плоскости — в осях тела.
test('переводчик батонов: сборка, шарниры J, батон по сечениям LF', { skip: !hasPhp }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-bread-'));
  try {
    const code = `putenv('RITA_AUTOSYNC=off'); require 'Rita/brain/infra/RitaMemory.php'; require 'Rita/brain/competences/modeling/RitaSceneCipher.php';
      $m = RitaMemory::open($argv[1] . '/b.sqlite'); $m->deploy(null, $argv[1] . '/mem'); $c = new RitaSceneCipher($m);
      $r = $c->run(file_get_contents('Rita/tests/fixtures/scenes/bread-diverter.cipher'), $argv[1] . '/out');
      $s = json_decode(file_get_contents($argv[1] . '/out/перевод-батонов.json'), true);
      $loft = array_values(array_filter($s['parts'], fn($p) => $p['prim'] === 'loft'));
      $side = array_values(array_filter($s['parts'], fn($p) => $p['part'] === 'I55.E1.extrude'))[0];
      $belt = array_values(array_filter($s['parts'], fn($p) => $p['part'] === 'I19.E1.extrude'))[0];
      echo json_encode(['brief' => $r['brief'], 'loft' => count($loft), 'secs' => count($loft[0]['sections']), 'cuts' => count($loft[0]['ops'] ?? []), 'size' => $loft[0]['size'],
        'hole' => $side['ops'][0]['tool']['pos'][1], 'belt' => [$belt['finish'], $belt['pos'][1]], 'joints' => array_column($s['joints'], 'type')], JSON_UNESCAPED_UNICODE);`;
    const r = JSON.parse(execFileSync('php', ['-d', 'memory_limit=4096M', '-r', code, dir], { cwd: ROOT, encoding: 'utf8', maxBuffer: 64 << 20 }));
    assert.match(r.brief, /объектов 138, пересечений 0, шарниров 12 \| ok$/, r.brief);
    assert.equal(r.loft, 4, 'батон — одна деталь по сечениям, четыре экземпляра');
    assert.equal(r.secs, 11, 'одиннадцать сечений на смещённых плоскостях');
    assert.deepEqual(r.size.map(Math.round), [300, 70, 120], 'батон 300 × 70 × 120'); assert.equal(r.cuts, 5, 'пять косых надрезов');
    assert.equal(Math.round(r.hole), 866, 'отверстие вала в боковине — на высоте вала, в осях тела, а не на земле');
    assert.deepEqual([r.belt[0], Math.round(r.belt[1])], ['beltBlue', 896], 'верхняя ветвь ремня — синяя, на высоте 896');
    assert.equal(r.joints.filter((t) => t === 'revolute').length, 9, 'девять роликов вращаются'); assert.equal(r.joints.filter((t) => t === 'slider').length, 3);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
