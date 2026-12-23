// Испытание гипотез вывода связей (RitaPredict, Rita/docs/52-HYPOTHESES.md, D-274r): пять гипотез и сборка на одном
// мериле — отложенных строках; сборка не хуже лучшей гипотезы; правила путей выведены без отложенных строк.
// Запуск: node --test Rita/tests/rita-predict.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('гипотезы: каждая отдельно, сборка не хуже лучшей, правила путей без подсматривания', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 900000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-predict-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $w = new RitaWorld($m, new RitaTrace()); $p = new RitaPredict($m, $w, new RitaVector($m, $w));
      $rels = ['has_part', 'used_for', 'made_of']; $p->load($rels);
      $out = ['single' => [], 'rules' => count($p->rules('used_for'))];
      foreach (RitaPredict::HYPS as $h) $out['single'][$h] = $p->evaluate($rels, [$h], 'sum', 150)['hit3'];
      $out['sum'] = $p->evaluate($rels, RitaPredict::HYPS, 'sum', 150)['hit3'];
      // Отложенная строка не видна правилам и сборке как известная: её значения нет среди связей понятия в загруженном графе.
      $t = null;
      foreach ($m->rows("SELECT subj, rel, obj FROM rita_relation WHERE rel = 'used_for' AND subj LIKE 'obj:%' ORDER BY subj, obj") as $r) if ($p->isHoldout($r)) { $t = $r; break; }
      $out['leak'] = in_array($t['obj'], array_column(array_filter($p->predict($t['subj'], 'used_for', ['rules']), fn($g) => str_contains(implode(' ', $g['why']), 'через ' . $t['subj'])), 'value'), true);
      echo json_encode($out, JSON_UNESCAPED_UNICODE);`;
    const o = JSON.parse(execFileSync('php', ['-d', 'memory_limit=3G', '-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8', maxBuffer: 1 << 26 }));
    assert.ok(o.rules > 0, 'правила путей выведены');
    const best = Math.max(...Object.values(o.single));
    assert.ok(o.sum >= best, `сборка ${o.sum} не хуже лучшей гипотезы ${best}: ` + JSON.stringify(o.single));
    assert.equal(o.leak, false, 'отложенная строка не подсмотрена');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
