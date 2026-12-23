// Расписание и backpressure зеркала Риты: проверка PHP-службы на настоящем SQLite и настоящем
// каталоге цели. Сам исполнитель не может запускать php, кроме php -l, поэтому функциональный
// сценарий лежит в Rita/tests/rita-mirror-schedule.test.php и запускается отсюда.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import { existsSync, mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);

test('расписание зеркала: срабатывание, backpressure, ограниченные повторы и сверка', { timeout: 60000 }, () => {
  const phpFiles = [
    'Rita/brain/infra/mirror/RitaMirrorScheduler.php',
    'Rita/brain/infra/mirror/RitaMirrorScheduleTarget.php',
    'scripts/rita-mirror-schedule.php',
    'Rita/tests/rita-mirror-schedule.test.php',
  ];
  for (const file of phpFiles) {
    const lint = spawnSync('php', ['-l', path.join(root, file)], { cwd: root, encoding: 'utf8' });
    assert.equal(lint.status, 0, `${file}: ${lint.stdout}${lint.stderr}`);
  }

  const run = spawnSync('php', ['Rita/tests/rita-mirror-schedule.test.php'], { cwd: root, encoding: 'utf8' });
  assert.equal(run.status, 0, `php-тест расписания:\n${run.stdout}\n${run.stderr}`);
  assert.match(run.stdout, /^PASS: \d+$/m);
});

test('рабочий процесс выполняет задание расписания при MIR_RITA_MIRROR_DIR', { timeout: 120000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'mir-mirror-worker-'));
  try {
    const env = {
      ...process.env,
      MIR_APP_ENV: 'test',
      MIR_ENV_FILE: path.join(dir, 'no-env'),
      MIR_DB_DRIVER: 'sqlite',
      MIR_DB_SQLITE_PATH: path.join(dir, 'mir.sqlite'),
      MIR_AUTO_MIGRATE: '1',
      MIR_RITA_MIRROR_DIR: path.join(dir, 'target'),
    };
    const worker = spawnSync('php', ['scripts/worker.php', '--once'], { cwd: root, env, encoding: 'utf8', timeout: 90000 });
    assert.equal(worker.status, 0, `worker --once:\n${worker.stdout}\n${worker.stderr}`);
    assert.ok(existsSync(path.join(dir, 'target', 'current.json')), 'задание репликации создало текущую ревизию');
    assert.match(worker.stderr, /mirror scheduled job.*"kind":"replicate".*"status":"done"/s);
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});
