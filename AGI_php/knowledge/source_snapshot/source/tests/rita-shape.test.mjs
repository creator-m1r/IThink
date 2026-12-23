// Простые 3D-модели Риты (D-489m): сборщик по данным rita_shape_part, мерило RitaShapeCheck, команда rita-model.
// Запуск: node --test Rita/tests/rita-shape.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..', '..');
const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
// Предметы, которые Рита уже умеет: учитель добавляет сюда каждый выученный предмет (счёт мерила должен быть 1).
const KNOWN = ['лестница', 'дерево', 'дом', 'стол', 'стул', 'табурет', 'скамейка', 'забор', 'фонарь', 'ель', 'куст', 'камень', 'автомобиль', 'дорога', 'газон'];

function run() {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-shape-'));
  try {
    const code = `putenv('RITA_AUTOSYNC=off'); putenv('RITA_NET=off');
      require 'Rita/brain/infra/RitaMemory.php';
      require 'Rita/brain/competences/modeling/RitaShapeComposer.php';
      require 'Rita/brain/competences/modeling/RitaShapeCheck.php';
      $m = RitaMemory::open($argv[1] . '/b.sqlite'); $m->deploy(null, $argv[1] . '/mem');
      $C = new RitaShapeComposer($m); $K = new RitaShapeCheck($m); $out = [];
      foreach (json_decode($argv[2], true) as $w) { $id = $C->resolve($w); $md = $id ? $C->compose($id) : null;
        $out[$w] = ['id' => $id, 'parts' => $md ? count($md['parts']) : 0, 'check' => $md ? $K->check($md) : null, 'model' => $md]; }
      $bad = $out['лестница']['model']; $bad['parts'][] = ['part' => 'fly', 'prim' => 'box', 'pos' => [5, 3, 5], 'size' => [1, 1, 1], 'rot' => [0, 0, 0]];
      $out['bad'] = $K->check($bad);
      echo json_encode($out, JSON_UNESCAPED_UNICODE);`;
    return JSON.parse(execFileSync('php', ['-d', 'memory_limit=2048M', '-r', code, dir, JSON.stringify(KNOWN)], { cwd: ROOT, encoding: 'utf8', maxBuffer: 32 << 20 }));
  } finally { rmSync(dir, { recursive: true, force: true }); }
}

test('модели Риты: сборка по данным и мерило', { skip: !hasPhp }, () => {
  const out = run();
  for (const w of KNOWN) {
    assert.ok(out[w].id, `${w}: понятие найдено`);
    assert.ok(out[w].parts > 0, `${w}: есть части`);
    assert.equal(out[w].check.score, 1, `${w}: счёт мерила 1, проблемы: ${out[w].check.problems.join('; ')}`);
  }
  const steps = out['лестница'].model.parts.filter((p) => p.part.startsWith('step'));
  assert.equal(steps.length, 10, 'лестница: 10 ступеней');
  const top = Math.max(...steps.map((p) => p.pos[1] + p.size[1] / 2));
  assert.ok(Math.abs(top - 1.7) < 0.01, `верх лестницы 1,7 м, а не ${top}`);
  assert.equal(out.bad.axes.floating, false, 'висящая в воздухе часть замечена');
  assert.ok(out.bad.problems.some((p) => p.includes('fly')), 'проблема названа по части');
});
