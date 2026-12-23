// Стол гипотез (D-494m): Рита читает журнал гипотез, раскладывает по статусам и областям, ставит очередь, проверяет
// мерилом и меняет статус по команде шифра «& H …». Журналы — копии во временной папке.
// Запуск: node --test Rita/tests/rita-hypothesis-desk.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, writeFileSync, readFileSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..', '..');
const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('стол гипотез: счёт, очередь, проверка, статус', { skip: !hasPhp }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-hyp-'));
  try {
    mkdirSync(path.join(dir, 'Rita/docs'), { recursive: true }); mkdirSync(path.join(dir, 'Rita/tests'), { recursive: true });
    writeFileSync(path.join(dir, 'Rita/docs/65-HYPOTHESES-INBOX.md'), '# Гипотезы\n\n| № | Статус | Гипотеза | Откуда | Где результат |\n| --- | --- | --- | --- | --- |\n'
      + '| В-1 | принята | Ответ о величине — в СИ | L-91 | E-1 |\n| В-2 | входящая | Метод расчёта дешёво данными: формула в библиотеке методов, мерило Rita/tests/ok.test.mjs | замер | — |\n'
      + '| В-3 | отложена | Поиск в сети по источникам дорого, ядро переписать | замер | — |\n\nП-m-9 · 2026-11-15 · Гипотеза: смысл реплики по разбору. Статус: новая\n');
    writeFileSync(path.join(dir, 'Rita/docs/EXPERIMENTS.md'), '# Журнал опытов Риты\n\nE-1 · 2026-11-01 · старая запись\n');
    writeFileSync(path.join(dir, 'Rita/tests/ok.test.mjs'), "import { test } from 'node:test'; test('a', () => {}); test('b', () => {});\n");
    const code = `putenv('RITA_AUTOSYNC=off'); require 'Rita/brain/infra/RitaMemory.php'; require 'Rita/brain/core/conscious/RitaHypothesisDesk.php';
      $m = RitaMemory::open($argv[1] . '/b.sqlite'); $m->deploy(null, $argv[1] . '/mem');
      $d = new RitaHypothesisDesk($m, $argv[1]); $o = [];
      foreach (['& H ?', '& H sort 5', '& H test В-2', '& H В-2 = принята ; мерило прошло'] as $c) $o[] = $d->run($c);
      echo json_encode($o, JSON_UNESCAPED_UNICODE);`;
    const [sum, sort, tst, set] = JSON.parse(execFileSync('php', ['-d', 'memory_limit=2048M', '-r', code, dir], { cwd: ROOT, encoding: 'utf8', maxBuffer: 32 << 20 }));
    assert.match(sum, /^гипотез 4: /); assert.match(sum, /входящая 1/); assert.match(sum, /новая 1/);
    assert.match(sort, /^очередь проверки \(3\): В-2 расчёт \+3/, 'дешёвая входящая — первой');
    assert.match(tst, /В-2 расчёт \| свидетельства: нет \| мерило: ok 2\/2 ✓ \| запись E-H-В-2/);
    const exp = readFileSync(path.join(dir, 'Rita/docs/EXPERIMENTS.md'), 'utf8');
    assert.match(exp, /^# Журнал опытов Риты\n\nE-H-В-2 · /, 'новая запись сверху'); assert.match(exp, /E-1 · 2026-11-01 · старая запись/, 'старое не тронуто');
    assert.match(set, /В-2 статус: входящая → принята \(стол гипотез, \d{4}-\d\d-\d\d: мерило прошло\)/);
    assert.match(readFileSync(path.join(dir, 'Rita/docs/65-HYPOTHESES-INBOX.md'), 'utf8'), /\| В-2 \| принята \(стол гипотез/);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
