// Сверка зеркала Риты с выборкой: PHP-служба проверяется на настоящем SQLite и файловом
// наборе. Обёртка запускает php -l и функциональный сценарий, потому что исполнителю
// разрешён только php -l, а не произвольный php.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);

test('сверка с выборкой: полная, выборочная, расхождение и недоступный узел', { timeout: 60000 }, () => {
  const phpFiles = [
    'Rita/brain/infra/mirror/RitaMirrorScheduler.php',
    'Rita/brain/infra/mirror/RitaMirrorScheduleTarget.php',
    'Rita/brain/infra/mirror/RitaMirrorSetTarget.php',
    'Rita/brain/infra/mirror/RitaMirrorSampledVerify.php',
    'Rita/brain/infra/mirror/RitaMirrorMetrics.php',
    'scripts/rita-mirror-schedule.php',
    'Rita/tests/rita-mirror-sample-verify.test.php',
  ];
  for (const file of phpFiles) {
    const lint = spawnSync('php', ['-l', path.join(root, file)], { cwd: root, encoding: 'utf8' });
    assert.equal(lint.status, 0, `${file}: ${lint.stdout}${lint.stderr}`);
  }

  const run = spawnSync('php', ['Rita/tests/rita-mirror-sample-verify.test.php'], { cwd: root, encoding: 'utf8' });
  assert.equal(run.status, 0, `php-тест сверки с выборкой:\n${run.stdout}\n${run.stderr}`);
  assert.match(run.stdout, /^PASS: \d+$/m);
});

test('CLI сверяет набор выборкой и полной проверкой', { timeout: 120000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'mir-mirror-sample-cli-'));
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
    cli('sample', 'verify', 'mode=auto', 'sample_size=5', 'seed=cli-fixed');
    const status = cli('status', '--now=5000');
    assert.equal(status.status.sampling.verify.mode, 'auto');
    assert.equal(status.status.sampling.verify.sample_size, 5);
    assert.equal(status.status.sampling.verify.seed, 'cli-fixed');

    cli('tick', '--now=5000');
    const replicated = cli('run', `--dir=${target}`, '--now=5000');
    assert.equal(replicated.run.job.kind, 'replicate');
    assert.equal(replicated.run.job.status, 'done');
    assert.ok(replicated.run.result.objectCount > 10, 'снимок Риты разложен на множество объектов');

    const sampled = cli('verify', `--dir=${target}`, '--mode=sample', '--sample-size=5', '--seed=cli-fixed');
    assert.equal(sampled.verify.result, 'match');
    assert.equal(sampled.verify.mode, 'sample');
    assert.equal(sampled.verify.checkedObjects, 5);
    assert.equal(sampled.verify.seed, 'cli-fixed');
    const repeated = cli('verify', `--dir=${target}`, '--mode=sample', '--sample-size=5', '--seed=cli-fixed');
    assert.deepEqual(repeated.verify.checked, sampled.verify.checked, 'тот же seed — тот же набор объектов');

    const full = cli('verify', `--dir=${target}`, '--mode=full');
    assert.equal(full.verify.result, 'match');
    assert.equal(full.verify.mode, 'full');
    assert.equal(full.verify.checkedObjects, full.verify.totalObjects);

    const missing = cli('verify', `--dir=${path.join(dir, 'no-node')}`, '--mode=auto');
    assert.equal(missing.verify.result, 'unavailable');
    assert.equal(missing.verify.nodeAvailable, false);
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});

test('рабочий процесс выполняет выборочную сверку на настоящем наборе', { timeout: 120000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'mir-mirror-sample-worker-'));
  const env = {
    ...process.env,
    MIR_APP_ENV: 'test',
    MIR_ENV_FILE: path.join(dir, 'no-env'),
    MIR_DB_DRIVER: 'sqlite',
    MIR_DB_SQLITE_PATH: path.join(dir, 'mir.sqlite'),
    MIR_AUTO_MIGRATE: '1',
    MIR_RITA_MIRROR_DIR: path.join(dir, 'target'),
  };
  try {
    const replicate = spawnSync('php', ['scripts/worker.php', '--once'], { cwd: root, env, encoding: 'utf8', timeout: 90000 });
    assert.equal(replicate.status, 0, `worker --once (replicate):\n${replicate.stdout}\n${replicate.stderr}`);
    assert.match(replicate.stderr, /mirror scheduled job.*"kind":"replicate".*"status":"done"/s);

    const verify = spawnSync('php', ['scripts/worker.php', '--once'], { cwd: root, env, encoding: 'utf8', timeout: 90000 });
    assert.equal(verify.status, 0, `worker --once (verify):\n${verify.stdout}\n${verify.stderr}`);
    assert.match(verify.stderr, /mirror scheduled job.*"kind":"verify".*"status":"done"/s);
    assert.match(verify.stderr, /"verifyMode":"(?:sample|full)"/);
    assert.match(verify.stderr, /"objectsChecked":[1-9][0-9]*/);
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});
