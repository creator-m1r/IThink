// Внимание по осям, голова зависимости (Rita/docs/51-ENTITY-MODEL.md, этапы 15–16, D-273r): смысл многозначного слова —
// по грамматически зависимому («растяжение мышцы» — травма, «растяжение металла» — деформация); голая реплика и «дуб —
// это дерево?» не меняются (урок D-271r: любое понятие реплики сбивало выбор). Разговор — через RitaThink на полной памяти.
// Запуск: node --test Rita/tests/rita-attend.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('голова зависимости: смысл по зависимому слову, без зависимого — как прежде', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 600000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-attend-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $t = new RitaThink($m, null); $out = [];
      foreach (['Что такое растяжение мышцы?', 'Что такое растяжение металла?', 'Дуб — это дерево?', 'Акула — это рыба?'] as $i => $q) $out[] = $t->think('a' . $i, $q, ['now' => '12:00'])['reply'];
      echo json_encode($out, JSON_UNESCAPED_UNICODE);`;
    const o = JSON.parse(execFileSync('php', ['-d', 'memory_limit=2G', '-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8', maxBuffer: 1 << 26 }));
    assert.match(o[0], /^Растяжение — это травма/, o[0]);
    assert.match(o[1], /^Растяжение — это деформация/, o[1]);
    assert.match(o[2], /^Да, дуб — это дерево/, o[2]);
    assert.match(o[3], /^Да, акула — это рыба/, o[3]);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
