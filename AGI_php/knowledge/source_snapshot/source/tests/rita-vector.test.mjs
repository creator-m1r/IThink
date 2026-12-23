// Вектор сущности и сходство (RitaVector, Rita/docs/51-ENTITY-MODEL.md, этапы 4–5, D-273r): названные оси, значимость
// значений (IDF), объяснение сходства общими значениями по осям. На полной памяти Rita/kb.
// Запуск: node --test Rita/tests/rita-vector.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('вектор сущности: оси с названиями, похожие понятия объяснены общими значениями', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 600000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-vector-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $w = new RitaWorld($m, new RitaTrace()); $v = new RitaVector($m, $w);
      $out = ['vec' => $v->vector('obj:cat'), 'cat' => $v->similar('obj:cat', 3), 'erosion' => $v->similar('obj:erosion', 5)];
      foreach ($out['cat'] as $s) $out['cat_animal'][] = $w->isa($s['concept'], 'obj:animal');
      echo json_encode($out, JSON_UNESCAPED_UNICODE);`;
    const o = JSON.parse(execFileSync('php', ['-d', 'memory_limit=2G', '-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8', maxBuffer: 1 << 26 }));
    assert.ok(o.vec.genus.includes('obj:animal'), 'ось родов');
    assert.ok(o.vec.has_part.length > 0, 'ось строения');
    assert.equal(o.cat.length, 3);
    assert.deepEqual(o.cat_animal, [true, true, true], 'похожие на кошку — животные: ' + o.cat.map((s) => s.concept).join(', '));
    assert.ok(o.cat.every((s) => s.sim > 0 && s.sim <= 1 && Object.keys(s.axes).length > 0), 'сходство объяснено осями');
    assert.ok(o.erosion.some((s) => (s.axes.change || []).includes('chg:remove')), 'эрозия похожа на явления с тем же видом изменения: ' + JSON.stringify(o.erosion));
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
