// Контракты и порты модулей (Rita/docs/40-MODULES.md): каждый порт на своём примере отдаёт выход по своему контракту,
// файлы модулей и контракты на месте, соседи — существующие порты; проверщик ловит нарушение формы.
// Запуск: node --test Rita/tests/rita-contracts.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('каждый порт держит свой контракт', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-ports-'));
  try {
    const r = JSON.parse(execFileSync('php', ['Rita/tools/ports.php', '--check', '--json', `--db=${path.join(dir, 'brain.sqlite')}`],
      { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') } }));
    const bad = Object.entries(r).filter(([, v]) => v.length).map(([k, v]) => `${k}: ${v.join('; ')}`);
    assert.deepEqual(bad, []);
    assert.ok(Object.keys(r).length >= 14);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('проверщик контрактов ловит нарушение формы', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const php = `
    require 'Rita/brain/infra/RitaContract.php';
    $ok = RitaContract::check('solver.result', ['ok' => true, 'kind' => 'expr', 'answer' => '4', 'steps' => ['2 + 2 = 4'], 'missing' => []]);
    $bad = RitaContract::check('solver.result', ['ok' => 'да', 'kind' => 'expr', 'steps' => [1]]);
    echo json_encode([$ok, $bad, RitaContract::all()], JSON_UNESCAPED_UNICODE);
  `;
  const [ok, bad, all] = JSON.parse(execFileSync('php', ['-r', php], { encoding: 'utf8' }));
  assert.deepEqual(ok, []);
  assert.ok(bad.some((x) => x.includes('solver.result.ok')));
  assert.ok(bad.some((x) => x.includes('answer: нет поля')));
  assert.ok(bad.some((x) => x.includes('steps[0]')));
  assert.ok(all.includes('think.reply'));
});

test('карта портов: от порта видно, что загрузить для работы над модулем', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const p = JSON.parse(execFileSync('php', ['Rita/tools/ports.php', '--port=solve', '--json'], { encoding: 'utf8' }));
  assert.equal(p.area, 'понимание');
  assert.ok(p.load['файлы модуля'].includes('Rita/brain/language/understanding/RitaComprehend.php'));
  assert.ok(p.load['кто зовёт этот порт'].includes('think'));
});
