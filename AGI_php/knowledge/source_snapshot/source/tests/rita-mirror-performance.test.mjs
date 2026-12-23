// Стоимость зеркала Риты: большой набор, пределы объектов/байтов/времени, отказ снимка
// до записи и измеренная стоимость. Обёртка запускает php -l и функциональный сценарий,
// потому что исполнителю разрешён только php -l, а не произвольный php.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);

test('стоимость зеркала: пределы объектов, байтов, времени и отказ снимка', { timeout: 120000 }, () => {
  const phpFiles = [
    'Rita/brain/infra/mirror/RitaMirrorBudget.php',
    'Rita/brain/infra/mirror/RitaMirrorSampledVerify.php',
    'Rita/brain/infra/mirror/RitaMirrorSetTarget.php',
    'Rita/brain/infra/mirror/RitaMirrorScheduleTarget.php',
    'Rita/tests/rita-mirror-performance.test.php',
  ];
  for (const file of phpFiles) {
    const lint = spawnSync('php', ['-l', path.join(root, file)], { cwd: root, encoding: 'utf8' });
    assert.equal(lint.status, 0, `${file}: ${lint.stdout}${lint.stderr}`);
  }

  const run = spawnSync('php', ['Rita/tests/rita-mirror-performance.test.php'], { cwd: root, encoding: 'utf8', timeout: 110000 });
  assert.equal(run.status, 0, `php-тест стоимости:\n${run.stdout}\n${run.stderr}`);
  assert.match(run.stdout, /^PASS: \d+$/m);
});

test('CLI показывает пределы стоимости и соблюдает их при сверке', { timeout: 120000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'mir-mirror-perf-cli-'));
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
  const target = path.join(dir, 'target');
  try {
    cli('install', '--now=5000');
    const budget = cli('budget', '--max-objects=7', '--max-bytes=123456', '--max-seconds=5');
    assert.equal(budget.budget.verify.maxObjects, 7);
    assert.equal(budget.budget.verify.maxBytes, 123456);
    assert.equal(budget.budget.snapshot.maxObjects, 7);
    assert.equal(budget.budget.snapshot.maxSeconds, 5);

    cli('tick', '--now=5000');
    const replicated = cli('run', `--dir=${target}`, '--now=5000');
    assert.equal(replicated.run.job.kind, 'replicate');
    assert.equal(replicated.run.result.status, 'complete');
    const first = replicated.run.result.targets[0];
    assert.ok(first.cost.used.objects > 10, 'снимок измеряет объекты');
    assert.ok(first.cost.used.bytes > 0, 'снимок измеряет байты');
    assert.equal(first.cost.limited, false);

    const limited = cli('verify', `--dir=${target}`, '--mode=full', '--max-objects=5');
    assert.equal(limited.verify.result, 'match');
    assert.ok(limited.verify.checkedObjects <= 5, 'CLI соблюдает предел объектов');
    assert.equal(limited.verify.limited, true);
    assert.equal(limited.verify.limitReason, 'max-objects');
    assert.equal(limited.verify.partial, true);

    const byBytes = cli('verify', `--dir=${target}`, '--mode=full', '--max-bytes=500');
    assert.ok(byBytes.verify.bytesRead <= 500, 'CLI соблюдает предел байтов');
    assert.equal(byBytes.verify.limited, true);
    assert.equal(byBytes.verify.limitReason, 'max-bytes');
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});

test('рабочий процесс пишет стоимость снимка и сверки в журнал', { timeout: 120000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'mir-mirror-perf-worker-'));
  const env = {
    ...process.env,
    MIR_APP_ENV: 'test',
    MIR_ENV_FILE: path.join(dir, 'no-env'),
    MIR_DB_DRIVER: 'sqlite',
    MIR_DB_SQLITE_PATH: path.join(dir, 'mir.sqlite'),
    MIR_AUTO_MIGRATE: '1',
    MIR_RITA_MIRROR_DIR: path.join(dir, 'target'),
    MIR_RITA_MIRROR_VERIFY_MAX_OBJECTS: '6',
  };
  try {
    const replicate = spawnSync('php', ['scripts/worker.php', '--once'], { cwd: root, env, encoding: 'utf8', timeout: 90000 });
    assert.equal(replicate.status, 0, `worker --once (replicate):\n${replicate.stdout}\n${replicate.stderr}`);
    assert.match(replicate.stderr, /mirror scheduled job.*"kind":"replicate".*"status":"done"/s);
    assert.match(replicate.stderr, /"snapshotBytes":[1-9][0-9]*/);
    assert.match(replicate.stderr, /"snapshotElapsedMs":\d+/);

    const verify = spawnSync('php', ['scripts/worker.php', '--once'], { cwd: root, env, encoding: 'utf8', timeout: 90000 });
    assert.equal(verify.status, 0, `worker --once (verify):\n${verify.stdout}\n${verify.stderr}`);
    assert.match(verify.stderr, /mirror scheduled job.*"kind":"verify".*"status":"done"/s);
    assert.match(verify.stderr, /"verifyElapsedMs":\d+/);
    assert.match(verify.stderr, /"verifyBytesRead":[1-9][0-9]*/);
    assert.match(verify.stderr, /"verifyLimited":true/);
    assert.match(verify.stderr, /"verifyLimitReason":"max-objects"/);
    assert.match(verify.stderr, /"objectsChecked":6/);
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});
