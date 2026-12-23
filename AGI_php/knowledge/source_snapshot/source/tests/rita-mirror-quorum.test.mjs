// Кворум зеркала Риты: PHP-служба проверяется на настоящих каталогах и SQLite.
// Обёртка запускает php -l, функциональный сценарий, CLI с двумя-тремя целями и рабочий
// процесс, потому что исполнителю разрешён только php -l, а не произвольный php.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import { existsSync, mkdtempSync, rmSync, unlinkSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);

function cliEnv(dir, extra = {}) {
  return {
    ...process.env,
    MIR_APP_ENV: 'test',
    MIR_ENV_FILE: path.join(dir, 'no-env'),
    MIR_DB_DRIVER: 'sqlite',
    MIR_DB_SQLITE_PATH: path.join(dir, 'mir.sqlite'),
    MIR_AUTO_MIGRATE: '1',
    MIR_RITA_MIRROR_DIR: '',
    MIR_RITA_MIRROR_DIRS: '',
    ...extra,
  };
}

test('кворум: три копии, две из трёх, одна из трёх, конфликт и недоступность', { timeout: 60000 }, () => {
  const phpFiles = [
    'Rita/brain/infra/mirror/RitaMirrorScheduler.php',
    'Rita/brain/infra/mirror/RitaMirrorScheduleTarget.php',
    'Rita/brain/infra/mirror/RitaMirrorSetTarget.php',
    'Rita/brain/infra/mirror/RitaMirrorSampledVerify.php',
    'Rita/brain/infra/mirror/RitaMirrorQuorum.php',
    'Rita/brain/infra/mirror/RitaMirrorMismatchReport.php',
    'Rita/brain/infra/mirror/RitaMirrorMetrics.php',
    'scripts/rita-mirror-schedule.php',
    'scripts/worker.php',
    'Rita/tests/rita-mirror-quorum.test.php',
  ];
  for (const file of phpFiles) {
    const lint = spawnSync('php', ['-l', path.join(root, file)], { cwd: root, encoding: 'utf8' });
    assert.equal(lint.status, 0, `${file}: ${lint.stdout}${lint.stderr}`);
  }

  const run = spawnSync('php', ['Rita/tests/rita-mirror-quorum.test.php'], { cwd: root, encoding: 'utf8' });
  assert.equal(run.status, 0, `php-тест кворума:\n${run.stdout}\n${run.stderr}`);
  assert.match(run.stdout, /^PASS: \d+$/m);
});

test('CLI пишет в три цели и показывает кворум', { timeout: 120000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'mir-mirror-quorum-cli-'));
  const env = cliEnv(dir);
  const cli = (...args) => {
    const r = spawnSync('php', ['scripts/rita-mirror-schedule.php', ...args], { cwd: root, env, encoding: 'utf8' });
    assert.equal(r.status, 0, `${args.join(' ')}:\n${r.stdout}\n${r.stderr}`);
    return JSON.parse(r.stdout);
  };
  const t1 = path.join(dir, 'target-1');
  const t2 = path.join(dir, 'target-2');
  const t3 = path.join(dir, 'target-3');
  const dirs = [`--dir=${t1}`, `--dir2=${t2}`, `--dir3=${t3}`];
  try {
    cli('install', '--now=5000');
    cli('tick', '--now=5000');
    const replicated = cli('run', ...dirs, '--now=5000');
    assert.equal(replicated.run.job.kind, 'replicate');
    assert.equal(replicated.run.job.status, 'done');
    assert.equal(replicated.run.result.status, 'complete');
    assert.equal(replicated.run.result.totalTargets, 3);
    assert.equal(replicated.run.result.replicatedTargets, 3);
    assert.equal(replicated.run.result.targets.length, 3);
    assert.equal(new Set(replicated.run.result.targets.map((t) => t.hash)).size, 1, 'все цели получили один hash');

    const agree = cli('quorum', ...dirs, '--mode=full');
    assert.equal(agree.quorum.result, 'match');
    assert.equal(agree.quorum.quorum, true);
    assert.equal(agree.quorum.availableTargets, 3);
    assert.equal(agree.quorum.healthyTargets, 3);
    assert.equal(agree.quorum.majorityCount, 3);
    assert.equal(agree.quorum.requiredTargets, 2);
    assert.ok(!JSON.stringify(agree).includes(dir), 'в выводе нет абсолютных путей');

    const viaVerify = cli('verify', ...dirs, '--mode=full');
    assert.equal(viaVerify.verify.result, 'match');
    assert.equal(viaVerify.verify.quorum, true);
    assert.equal(viaVerify.verify.totalTargets, 3);

    const status = cli('status', ...dirs, '--now=5000');
    assert.equal(status.quorum.result, 'match');
    assert.equal(status.quorum.quorum, true);

    unlinkSync(path.join(t3, 'current.json'));
    const majority = cli('quorum', ...dirs, '--mode=full');
    assert.equal(majority.quorum.result, 'majority');
    assert.equal(majority.quorum.quorum, true);
    assert.equal(majority.quorum.availableTargets, 2);
    assert.equal(majority.quorum.majorityCount, 2);

    unlinkSync(path.join(t2, 'current.json'));
    const single = cli('quorum', ...dirs, '--mode=full');
    assert.equal(single.quorum.result, 'insufficient');
    assert.equal(single.quorum.quorum, false);
    assert.equal(single.quorum.availableTargets, 1);
    assert.equal(single.quorum.reasonCode, 'not-enough-nodes');

    const gone = cli('quorum', `--dir=${path.join(dir, 'gone-1')}`, `--dir2=${path.join(dir, 'gone-2')}`, `--dir3=${path.join(dir, 'gone-3')}`, '--mode=full');
    assert.equal(gone.quorum.result, 'unavailable');
    assert.equal(gone.quorum.quorum, false);
    assert.equal(gone.quorum.availableTargets, 0);

    const tooFew = spawnSync('php', ['scripts/rita-mirror-schedule.php', 'quorum', `--dir=${t1}`], { cwd: root, env, encoding: 'utf8' });
    assert.equal(tooFew.status, 1);
    assert.match(tooFew.stdout, /TARGETS_REQUIRED/);
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});

test('рабочий процесс пишет в несколько целей и считает кворум', { timeout: 180000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'mir-mirror-quorum-worker-'));
  const targets = ['w-1', 'w-2', 'w-3'].map((name) => path.join(dir, name));
  const env = cliEnv(dir, { MIR_RITA_MIRROR_DIRS: targets.join(',') });
  try {
    const replicate = spawnSync('php', ['scripts/worker.php', '--once'], { cwd: root, env, encoding: 'utf8', timeout: 120000 });
    assert.equal(replicate.status, 0, `worker --once (replicate):\n${replicate.stdout}\n${replicate.stderr}`);
    assert.match(replicate.stderr, /mirror scheduled job.*"kind":"replicate".*"status":"done"/s);
    for (const target of targets) assert.ok(existsSync(path.join(target, 'current.json')), `цель ${path.basename(target)} получила ревизию`);

    const verify = spawnSync('php', ['scripts/worker.php', '--once'], { cwd: root, env, encoding: 'utf8', timeout: 120000 });
    assert.equal(verify.status, 0, `worker --once (verify):\n${verify.stdout}\n${verify.stderr}`);
    assert.match(verify.stderr, /mirror scheduled job.*"kind":"verify".*"status":"done"/s);
    assert.match(verify.stderr, /"targets":3/);
    assert.match(verify.stderr, /"quorum":true/);
    assert.match(verify.stderr, /"quorumReason":"all-targets-agree"/);
    assert.match(verify.stderr, /"verifyMode":"(?:sample|full)"/);
    assert.match(verify.stderr, /"objectsChecked":[1-9][0-9]*/);
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});
