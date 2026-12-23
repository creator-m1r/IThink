// Учения по восстановлению зеркала Риты: PHP-служба проверяется на настоящих каталогах.
// Обёртка запускает php -l, функциональный сценарий, CLI (успех и испорченный архив) и
// рабочий процесс, потому что исполнителю разрешён только php -l, а не произвольный php.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import { appendFileSync, existsSync, mkdtempSync, readFileSync, readdirSync, rmSync } from 'node:fs';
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
    MIR_RITA_MIRROR_DRILL: '',
    MIR_RITA_MIRROR_DRILL_DIR: path.join(dir, 'drills'),
    ...extra,
  };
}

test('учение по восстановлению: копия, сверка, удаление, испорченный архив', { timeout: 60000 }, () => {
  const phpFiles = [
    'Rita/brain/infra/mirror/RitaMirrorScheduleTarget.php',
    'Rita/brain/infra/mirror/RitaMirrorSetTarget.php',
    'Rita/brain/infra/mirror/RitaMirrorSampledVerify.php',
    'Rita/brain/infra/mirror/RitaMirrorQuorum.php',
    'Rita/brain/infra/mirror/RitaMirrorRestoreDrill.php',
    'scripts/rita-mirror-schedule.php',
    'scripts/worker.php',
    'Rita/tests/rita-mirror-restore-drill.test.php',
  ];
  for (const file of phpFiles) {
    const lint = spawnSync('php', ['-l', path.join(root, file)], { cwd: root, encoding: 'utf8' });
    assert.equal(lint.status, 0, `${file}: ${lint.stdout}${lint.stderr}`);
  }

  const run = spawnSync('php', ['Rita/tests/rita-mirror-restore-drill.test.php'], { cwd: root, encoding: 'utf8' });
  assert.equal(run.status, 0, `php-тест учений:\n${run.stdout}\n${run.stderr}`);
  assert.match(run.stdout, /^PASS: \d+$/m);
});

test('CLI: учение проходит на живой цели и не трогает её', { timeout: 120000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'mir-mirror-drill-cli-'));
  const env = cliEnv(dir);
  const cli = (...args) => {
    const r = spawnSync('php', ['scripts/rita-mirror-schedule.php', ...args], { cwd: root, env, encoding: 'utf8' });
    assert.equal(r.status, 0, `${args.join(' ')}:\n${r.stdout}\n${r.stderr}`);
    return JSON.parse(r.stdout);
  };
  const target = path.join(dir, 'target');
  const base = path.join(dir, 'drills');
  try {
    cli('install', '--now=5000');
    cli('tick', '--now=5000');
    const replicated = cli('run', `--dir=${target}`, '--now=5000');
    assert.equal(replicated.run.job.kind, 'replicate');
    const liveBefore = readFileSync(path.join(target, 'current.json'), 'utf8');

    const drill = cli('drill', `--dir=${target}`, `--base=${base}`, '--now=6000');
    assert.equal(drill.ok, true);
    assert.equal(drill.drill.status, 'ok');
    assert.equal(drill.drill.integrity, true);
    assert.equal(drill.drill.liveUntouched, true);
    assert.equal(drill.drill.cleanup.removed, true);
    assert.equal(drill.drill.stages.verified, true);
    assert.equal(readFileSync(path.join(target, 'current.json'), 'utf8'), liveBefore, 'current.json живой цели не изменился');
    assert.ok(!existsSync(path.join(base, 'rita-mirror-drill-drill')), 'временный каталог удалён');
    assert.deepEqual(readdirSync(base).filter((n) => n.startsWith('rita-mirror-drill-')), [], 'копий не осталось');
    assert.ok(!JSON.stringify(drill).includes(dir), 'в выводе нет абсолютных путей');

    const epochDir = path.join(target, 'revisions', 'epoch-1', '1', 'objects');
    const object = readdirSync(epochDir).sort()[0];
    appendFileSync(path.join(epochDir, object), 'x');
    const corruptBefore = readFileSync(path.join(target, 'current.json'), 'utf8');
    const bad = spawnSync('php', ['scripts/rita-mirror-schedule.php', 'drill', `--dir=${target}`, `--base=${base}`, '--now=7000'], { cwd: root, env, encoding: 'utf8' });
    assert.equal(bad.status, 1, `испорченный архив должен дать ненулевой код:\n${bad.stdout}\n${bad.stderr}`);
    const report = JSON.parse(bad.stdout);
    assert.equal(report.ok, false);
    assert.equal(report.drill.status, 'restore-mismatch');
    assert.equal(report.drill.integrity, false);
    assert.equal(report.drill.restore.result, 'mismatch');
    assert.equal(report.drill.restore.reasonCode, 'payload-hash-mismatch');
    assert.equal(report.drill.cleanup.removed, true);
    assert.equal(report.drill.liveUntouched, true);
    assert.equal(readFileSync(path.join(target, 'current.json'), 'utf8'), corruptBefore, 'испорченный источник не перезаписан');
    assert.deepEqual(readdirSync(base).filter((n) => n.startsWith('rita-mirror-drill-')), [], 'после неудачи копий не осталось');
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});

test('рабочий процесс проводит учение после сверки', { timeout: 180000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'mir-mirror-drill-worker-'));
  const target = path.join(dir, 'target');
  const base = path.join(dir, 'drills');
  const env = cliEnv(dir, {
    MIR_RITA_MIRROR_DIRS: target,
    MIR_RITA_MIRROR_DRILL: '1',
    MIR_RITA_MIRROR_DRILL_DIR: base,
  });
  try {
    const replicate = spawnSync('php', ['scripts/worker.php', '--once'], { cwd: root, env, encoding: 'utf8', timeout: 120000 });
    assert.equal(replicate.status, 0, `worker --once (replicate):\n${replicate.stdout}\n${replicate.stderr}`);
    assert.match(replicate.stderr, /mirror scheduled job.*"kind":"replicate".*"status":"done"/s);

    const verify = spawnSync('php', ['scripts/worker.php', '--once'], { cwd: root, env, encoding: 'utf8', timeout: 120000 });
    assert.equal(verify.status, 0, `worker --once (verify):\n${verify.stdout}\n${verify.stderr}`);
    assert.match(verify.stderr, /mirror scheduled job.*"kind":"verify".*"status":"done"/s);
    assert.match(verify.stderr, /"drillStatus":"ok"/);
    assert.match(verify.stderr, /"drillIntegrity":true/);
    assert.match(verify.stderr, /"drillRemoved":true/);
    assert.deepEqual(readdirSync(base).filter((n) => n.startsWith('rita-mirror-drill-')), [], 'рабочий процесс не оставил копий');
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});
