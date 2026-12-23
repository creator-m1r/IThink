// Представления сущности (RitaRepr, Rita/docs/51-ENTITY-MODEL.md, этапы 22 и 24, D-273r): реестр собирается из таблиц,
// где представления уже есть; сверка строения картины мира с деталями 3D-изделия САПР. На полной памяти Rita/kb.
// Запуск: node --test Rita/tests/rita-repr.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('представления: стол — слово, каркас, размер, 3D; строение сверено с деталями изделия', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 600000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-repr-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $r = new RitaRepr($m, new RitaWorld($m, new RitaTrace()));
      echo json_encode(['of' => $r->of('obj:table'), 'parts' => $r->checkParts('obj:table')], JSON_UNESCAPED_UNICODE);`;
    const o = JSON.parse(execFileSync('php', ['-d', 'memory_limit=2G', '-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8', maxBuffer: 1 << 26 }));
    for (const k of ['word', 'shape3d']) assert.ok(o.of[k], `вид ${k}: ` + JSON.stringify(o.of));
    assert.ok(Object.keys(o.of).length >= 3, JSON.stringify(o.of));
    assert.ok(o.parts.both.includes('obj:leg'), 'ножка — и в 3D, и в строении: ' + JSON.stringify(o.parts));
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
