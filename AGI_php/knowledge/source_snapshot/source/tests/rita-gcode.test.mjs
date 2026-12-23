// G-код → 3D (D-497m): эскиз шифром как на ЧПУ, обратный ход по программе станка — остаточная геометрия.
// Эталоны: Rita/tests/fixtures/gcode (токарный ступенчатый вал, плита с карманом). Запуск: node --test Rita/tests/rita-gcode.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..', '..');
const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;
const php = (code) => JSON.parse(execFileSync('php', ['-r', `require 'Rita/brain/competences/modeling/RitaGcode.php'; ${code}`], { cwd: ROOT, encoding: 'utf8', maxBuffer: 64 << 20 }));

test('токарная программа → профиль детали по огибающей проходов', { skip: !hasPhp }, () => {
  const l = php(`echo json_encode(RitaGcode::lathe(file_get_contents('Rita/tests/fixtures/gcode/shaft-lathe.nc')));`);
  const r = (z) => { const p = l.profile; for (let i = 1; i < p.length; i++) if ((p[i - 1][1] - z) * (p[i][1] - z) <= 0 && p[i][0] > 0 && p[i - 1][0] > 0) { const t = (z - p[i - 1][1]) / ((p[i][1] - p[i - 1][1]) || 1); return p[i - 1][0] + t * (p[i][0] - p[i - 1][0]); } return null; };
  assert.equal(l.stock_r, 20, 'заготовка — по точкам, куда приходят рабочие ходы (Ø40), не по холостому подводу X42/X50');
  assert.ok(Math.abs(r(-80) - 20) < 0.01, 'Ø40'); assert.ok(Math.abs(r(-45) - 17.5) < 0.01, 'Ø35'); assert.ok(Math.abs(r(-15) - 14) < 0.01, 'Ø28');
  assert.ok(Math.abs(r(-61.25) - 17.785) < 0.05, 'скругление R2.5 — короткая дуга наружу, не внутрь');
  assert.ok(l.profile.every(([, z]) => z <= 1e-9), 'подвод перед торцом (Z>0) — не деталь');
});

test('фрезерная программа → остаток заготовки: верх, карман, обход контура', { skip: !hasPhp }, () => {
  const m = php(`$m = RitaGcode::mill(file_get_contents('Rita/tests/fixtures/gcode/pocket-mill.nc')); echo json_encode(['levels' => array_values(array_unique($m['h'])), 'top' => $m['top']]);`);
  assert.equal(m.top, 0, 'Z0 — верх заготовки, Z5 — подвод');
  assert.deepEqual(m.levels.map(Number).sort((a, b) => a - b), [0, 5, 10], 'плита 10 мм с карманом 5 мм; рамка заготовки за обходом — отход (0)');
});

test('эскиз шифром: контуры, дуги, отверстие; G91.1 — не приращения', { skip: !hasPhp }, () => {
  const s = php(`echo json_encode(RitaGcode::sketch("G0 X0 Y0\\nG1 X40 Y0\\nG3 X50 Y10 R10\\nG1 X50 Y30\\nG1 X0 Y30\\nG1 X0 Y0\\nG0 X15 Y15\\nG2 X15 Y15 I5 J0"));`);
  assert.equal(s.length, 2, 'наружный контур и отверстие');
  const ys = s[0].map((p) => p[1]); assert.equal(Math.max(...ys), 30);
  const arc = s[0].find(([x, y]) => x > 47 && y > 2 && y < 8); assert.ok(arc && Math.abs(Math.hypot(arc[0] - 40, arc[1] - 10) - 10) < 0.01, 'дуга R10 вокруг (40,10)');
  const mv = php(`echo json_encode(RitaGcode::moves("G90 G91.1\\nG1 X10 Y0\\nG1 X20")['moves']);`);
  assert.equal(mv[1].to.x, 20, 'G91.1 не переключает на приращения');
});

test('заготовка: из программы, отвод — не пруток, отход за контуром не в модели', { skip: !hasPhp }, () => {
  const s = php(`echo json_encode([RitaGcode::stock("(STOCK BAR D42)\\nG0 X50"), RitaGcode::stock("(STOCK 100X80X20)"), RitaGcode::lathe(file_get_contents('Rita/tests/fixtures/gcode/shaft-lathe.nc'))['stock_r']]);`);
  assert.deepEqual(s[0], { d: 42 }); assert.deepEqual(s[1], { x: 100, y: 80, z: 20 });
  assert.ok(s[2] < 25, 'быстрый отвод X50 не делает пруток Ø50');
});
