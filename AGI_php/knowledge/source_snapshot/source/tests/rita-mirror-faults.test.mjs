// Испытания отказами зеркала Риты: обрыв записи, порча записи и артефакта, недоступный
// узел, повторная доставка. Обёртка запускает php -l, функциональный сценарий, CLI и
// рабочий процесс, потому что исполнителю разрешён только php -l, а не произвольный php.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);

test('испытания отказами: обнаружение и восстановление в изолированной песочнице', { timeout: 120000 }, () => {
  const phpFiles = [
    'Rita/brain/infra/mirror/RitaMirrorFaultDrill.php',
    'scripts/rita-mirror-schedule.php',
    'scripts/worker.php',
    'Rita/tests/rita-mirror-faults.test.php',
  ];
  for (const file of phpFiles) {
    const lint = spawnSync('php', ['-l', path.join(root, file)], { cwd: root, encoding: 'utf8' });
    assert.equal(lint.status, 0, `${file}: ${lint.stdout}${lint.stderr}`);
  }

  const run = spawnSync('php', ['Rita/tests/rita-mirror-faults.test.php'], { cwd: root, encoding: 'utf8', timeout: 110000 });
  assert.equal(run.status, 0, `php-тест отказов:\n${run.stdout}\n${run.stderr}`);
  assert.match(run.stdout, /^PASS: \d+$/m);
  assert.match(run.stdout, /"write-interruption","detected":true,"recovered":true/);
  assert.match(run.stdout, /"corruption-record","detected":true,"recovered":true/);
  assert.match(run.stdout, /"corruption-artifact","detected":true,"recovered":true/);
  assert.match(run.stdout, /"unavailable-node","detected":true,"recovered":true/);
  assert.match(run.stdout, /"repeated-delivery","detected":true,"recovered":true/);
  assert.match(run.stdout, /^SOURCE: sha256:[a-f0-9]{64}$/m);
});

test('CLI faults проводит испытания на настоящей цели и не трогает источник', { timeout: 120000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'mir-mirror-faults-cli-'));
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
  const base = path.join(dir, 'faults');
  try {
    cli('install', '--now=5000');
    cli('tick', '--now=5000');
    const replicated = cli('run', `--dir=${target}`, '--now=5000');
    assert.equal(replicated.run.job.kind, 'replicate');
    const before = cli('verify', `--dir=${target}`, '--mode=full');
    assert.equal(before.verify.result, 'match');
    const beforeHash = before.verify.hash;

    const report = cli('faults', `--dir=${target}`, `--base=${base}`, '--now=5000');
    assert.equal(report.ok, true);
    assert.equal(report.faults.status, 'ok');
    assert.equal(report.faults.scenarioCount, 5);
    assert.deepEqual(report.faults.expectedScenarios, [
      'write-interruption',
      'corruption-record',
      'corruption-artifact',
      'unavailable-node',
      'repeated-delivery',
    ]);
    assert.ok(report.faults.checks >= 45, 'испытания выполнили проверки');
    assert.deepEqual(report.faults.failures, []);
    assert.equal(report.faults.cleanup.removed, true);
    for (const scenario of report.faults.scenarios) {
      assert.equal(scenario.ok, true, scenario.id);
      assert.equal(scenario.detected, true, `${scenario.id}: обнаружение`);
      assert.equal(scenario.recovered, true, `${scenario.id}: восстановление`);
    }

    const after = cli('verify', `--dir=${target}`, '--mode=full');
    assert.equal(after.verify.result, 'match');
    assert.equal(after.verify.hash, beforeHash, 'испытания не изменили живой источник');

    const missing = spawnSync('php', ['scripts/rita-mirror-schedule.php', 'faults', `--dir=${path.join(dir, 'absent')}`, `--base=${base}`], { cwd: root, env, encoding: 'utf8' });
    assert.equal(missing.status, 1);
    const failed = JSON.parse(missing.stdout);
    assert.equal(failed.ok, false);
    assert.equal(failed.faults.status, 'source-unavailable');
    assert.equal(failed.faults.reasonCode, 'root-unavailable');
    assert.equal(failed.faults.scenarioCount, 0);
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});

test('рабочий процесс запускает испытания отказами после сверки', { timeout: 120000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'mir-mirror-faults-worker-'));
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
    assert.match(replicate.stderr, /"kind":"replicate".*"status":"done"/s);

    const verify = spawnSync('php', ['scripts/worker.php', '--once'], {
      cwd: root,
      env: {
        ...env,
        MIR_RITA_MIRROR_FAULTS: '1',
        MIR_RITA_MIRROR_FAULTS_DIR: path.join(dir, 'faults'),
      },
      encoding: 'utf8',
      timeout: 90000,
    });
    assert.equal(verify.status, 0, `worker --once (verify + faults):\n${verify.stdout}\n${verify.stderr}`);
    assert.match(verify.stderr, /"kind":"verify".*"status":"done"/s);
    assert.match(verify.stderr, /"faultStatus":"ok"/);
    assert.match(verify.stderr, /"faultScenarios":5/);
    assert.match(verify.stderr, /"faultChecks":[4-9][0-9]/);
    assert.match(verify.stderr, /"faultRemoved":true/);
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});
