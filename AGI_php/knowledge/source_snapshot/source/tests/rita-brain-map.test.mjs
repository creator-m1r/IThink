// Карта мозга Риты (RitaBrainMap, Rita/docs/46-BRAIN-MAP.md): устройство строится из реестра портов, таблиц и цикла —
// новый порт появляется сам; поиск в памяти детерминирован (тот же текст — тот же ответ).
// Запуск: node --test Rita/tests/rita-brain-map.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('карта мозга из реестра портов; поиск в памяти повторяем', { skip: !hasPhp && 'нет php', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-brainmap-'));
  try {
    const php = `
      require 'Rita/brain/core/RitaBrainMap.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $b = new RitaBrainMap($m); $map = $b->map();
      $a = $b->retrieve('Вода состоит из водорода и кислорода.'); $a2 = $b->retrieve('Вода состоит из водорода и кислорода.');
      echo json_encode(['ports' => array_keys($map['ports']), 'registry' => array_keys(RitaPorts::MAP), 'cycle' => count($map['cycle']), 'tables' => count($map['tables']),
        'owned' => count(array_filter($map['tables'], fn($t) => $t['owners'] !== [])), 'stage_tables' => $map['ports']['stage']['tables'] ?? [],
        'same' => $a === $a2, 'found' => array_column($a['found'], 'id')], JSON_UNESCAPED_UNICODE);
    `;
    const o = JSON.parse(execFileSync('php', ['-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8', maxBuffer: 1 << 24 }));
    assert.deepEqual(o.ports, o.registry, 'каждый порт реестра — блок карты');
    assert.ok(o.cycle >= 10);
    assert.ok(o.tables > 100 && o.owned > 10);
    assert.ok(o.stage_tables.includes('rita_stage_concept'), 'таблицы модуля — из его файлов данных');
    assert.ok(o.same, 'поиск детерминирован');
    assert.ok(o.found.includes('obj:water'));
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
