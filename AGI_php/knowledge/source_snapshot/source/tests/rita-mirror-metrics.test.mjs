// Метрики зеркала Риты: лаг, время последней сверки и RPO через настоящий CLI и SQLite.
// Функциональный сценарий службы лежит в Rita/tests/rita-mirror-metrics.test.php.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);

test('метрики зеркала: лаг, сверка и RPO без ложной синхронности', { timeout: 60000 }, () => {
  const phpFiles = [
    'Rita/brain/infra/mirror/RitaMirrorScheduler.php',
    'Rita/brain/infra/mirror/RitaMirrorScheduleTarget.php',
    'Rita/brain/infra/mirror/RitaMirrorMetrics.php',
    'scripts/rita-mirror-schedule.php',
    'Rita/tests/rita-mirror-metrics.test.php',
  ];
  for (const file of phpFiles) {
    const lint = spawnSync('php', ['-l', path.join(root, file)], { cwd: root, encoding: 'utf8' });
    assert.equal(lint.status, 0, `${file}: ${lint.stdout}${lint.stderr}`);
  }

  const run = spawnSync('php', ['Rita/tests/rita-mirror-metrics.test.php'], { cwd: root, encoding: 'utf8' });
  assert.equal(run.status, 0, `php-тест метрик:\n${run.stdout}\n${run.stderr}`);
  assert.match(run.stdout, /^PASS: \d+$/m);
});

test('CLI показывает лаг, сверку и RPO на настоящей базе и каталоге цели', { timeout: 120000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'mir-mirror-metrics-cli-'));
  const env = {
    ...process.env,
    MIR_APP_ENV: 'test',
    MIR_ENV_FILE: path.join(dir, 'no-env'),
    MIR_DB_DRIVER: 'sqlite',
    MIR_DB_SQLITE_PATH: path.join(dir, 'mir.sqlite'),
    MIR_AUTO_MIGRATE: '1',
  };
  const cli = (...args) => {
    const r = spawnSync('php', ['scripts/rita-mirror-schedule.php', ...args], { cwd: root, env, encoding: 'utf8' });
    assert.equal(r.status, 0, `${args.join(' ')}:\n${r.stdout}\n${r.stderr}`);
    return JSON.parse(r.stdout);
  };
  try {
    cli('install', '--now=1000');

    const unknown = cli('metrics', '--now=1000').metrics;
    assert.equal(unknown.replication.lagSeconds, null);
    assert.equal(unknown.replication.lagKnown, false);
    assert.equal(unknown.rpo.seconds, null);
    assert.equal(unknown.verification.result, 'never');
    assert.equal(unknown.synchronous, false);
    assert.equal(unknown.mode, 'asynchronous');

    cli('lag', '10', '--now=1000');
    assert.equal(cli('metrics', '--now=1000').metrics.rpo.seconds, 10);
    cli('lag', '120', '--now=1001');
    assert.equal(cli('metrics', '--now=1001').metrics.rpo.seconds, 120);
    cli('lag', '5', '--now=1002');
    const lower = cli('metrics', '--now=1002').metrics;
    assert.equal(lower.replication.lagSeconds, 5);
    assert.equal(lower.rpo.seconds, 5);

    const status = cli('status', '--now=1002');
    assert.equal(status.metrics.replication.lagSeconds, 5);
    assert.equal(status.metrics.synchronous, false);

    cli('tick', '--now=2000');
    const target = path.join(dir, 'target');
    const replicated = cli('run', `--dir=${target}`, '--now=2000');
    assert.equal(replicated.run.job.kind, 'replicate');
    assert.equal(replicated.run.job.status, 'done');
    const afterReplicate = cli('metrics', '--now=2000').metrics;
    assert.equal(afterReplicate.replication.lastSuccessAt, 2000);
    assert.equal(afterReplicate.rpo.seconds, 0);
    assert.equal(afterReplicate.verification.result, 'never');
    assert.equal(afterReplicate.rpo.trusted, false);

    const verified = cli('run', `--dir=${target}`, '--now=2000');
    assert.equal(verified.run.job.kind, 'verify');
    assert.equal(verified.run.job.status, 'done');
    const afterVerify = cli('metrics', '--now=2000').metrics;
    assert.equal(afterVerify.verification.result, 'match');
    assert.equal(afterVerify.verification.lastAttemptAt, 2000);
    assert.equal(afterVerify.rpo.seconds, 0);
    assert.equal(afterVerify.rpo.trusted, true);
    assert.equal(afterVerify.synchronous, false);
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});
