// «Твой X» — вопрос о Рите (П-148, E-79): притяжательное второго лица при имени, о котором есть запись устройства Риты
// («память — база данных…»), — ответ этой записью; записи нет — прежний путь. Запуск: node --test Rita/tests/rita-self-own.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('твой X — часть Риты по записи устройства', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-own-'));
  try {
    const code = String.raw`
require 'Rita/brain/core/think/RitaThink.php';
$m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]); $t = new RitaThink($m); $out = [];
foreach (['Где хранится твоя память?', 'Что умеют твои руки?', 'Какая твоя любимая книга?'] as $i => $q) $out[] = $t->think("own$i", $q)['reply'];
echo json_encode($out, JSON_UNESCAPED_UNICODE);`;
    const out = JSON.parse(execFileSync('php', ['-d', 'memory_limit=2G', '-r', code, path.join(dir, 'b.sqlite'), path.join(dir, 'mem')], { encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off' } }));
    assert.match(out[0], /^У меня память — база данных/, 'память Риты, а не память вообще');
    assert.match(out[1], /^У меня руки — JavaScript/, '«рука» и «руки» — одна основа');
    assert.doesNotMatch(out[2], /^У меня/, 'записи о книге нет — прежний путь');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
