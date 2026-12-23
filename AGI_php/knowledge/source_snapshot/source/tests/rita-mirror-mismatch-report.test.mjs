// Разбор расхождений зеркала Риты: PHP-сценарий на настоящем файловом наборе, CLI diff и
// журнал рабочего процесса. Обёртка запускает php -l и функциональный сценарий, потому что
// исполнителю разрешён только php -l, а не произвольный php.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import { mkdtempSync, readFileSync, readdirSync, appendFileSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);

function objectDir(target) {
  const current = JSON.parse(readFileSync(path.join(target, 'current.json'), 'utf8'));
  return path.join(target, 'revisions', current.epoch, current.sequence, 'objects');
}

test('разбор расхождений: одна запись, несколько, отсутствие данных', { timeout: 60000 }, () => {
  const phpFiles = [
    'Rita/brain/infra/mirror/RitaMirrorScheduler.php',
    'Rita/brain/infra/mirror/RitaMirrorScheduleTarget.php',
    'Rita/brain/infra/mirror/RitaMirrorSetTarget.php',
    'Rita/brain/infra/mirror/RitaMirrorSampledVerify.php',
    'Rita/brain/infra/mirror/RitaMirrorMismatchReport.php',
    'scripts/rita-mirror-schedule.php',
    'scripts/worker.php',
    'Rita/tests/rita-mirror-mismatch-report.test.php',
  ];
  for (const file of phpFiles) {
    const lint = spawnSync('php', ['-l', path.join(root, file)], { cwd: root, encoding: 'utf8' });
    assert.equal(lint.status, 0, `${file}: ${lint.stdout}${lint.stderr}`);
  }

  const run = spawnSync('php', ['Rita/tests/rita-mirror-mismatch-report.test.php'], { cwd: root, encoding: 'utf8' });
  assert.equal(run.status, 0, `php-тест разбора расхождений:\n${run.stdout}\n${run.stderr}`);
  assert.match(run.stdout, /^PASS: \d+$/m);
});

test('CLI diff показывает объект, версии и время изменения без путей', { timeout: 120000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'mir-mirror-diff-cli-'));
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
    cli('tick', '--now=5000');
    const replicated = cli('run', `--dir=${target}`, '--now=5000');
    assert.equal(replicated.run.job.kind, 'replicate');

    const clean = cli('diff', `--dir=${target}`, '--mode=full', '--now=5000');
    assert.equal(clean.diff.result, 'match');
    assert.equal(clean.diff.dataAvailable, true);
    assert.deepEqual(clean.diff.objects, []);
    assert.ok(clean.diff.source.version, 'видна версия источника');
    assert.equal(clean.diff.revision.sequence, '1');

    const objects = objectDir(target);
    const id = readdirSync(objects).sort()[0];
    appendFileSync(path.join(objects, id), 'x');
    const broken = cli('diff', `--dir=${target}`, '--mode=full', '--now=5010');
    assert.equal(broken.verify.result, 'mismatch');
    assert.equal(broken.diff.result, 'mismatch');
    assert.equal(broken.diff.counts.objects, 1);
    assert.equal(broken.diff.counts.changedObjects, 1);
    const object = broken.diff.objects[0];
    assert.equal(object.id, id);
    assert.equal(object.reasonCode, 'payload-hash-mismatch');
    assert.ok(object.expected.hash && object.actual.hash, 'есть ожидаемый и фактический hash');
    assert.notEqual(object.expected.hash, object.actual.hash);
    assert.match(object.actual.modifiedAt, /^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}Z$/);
    assert.equal(object.revision, undefined);
    assert.ok(broken.diff.revision.timestamp, 'время ревизии из manifest');
    const json = JSON.stringify(broken.diff);
    assert.equal(json.includes(target), false, 'абсолютный путь каталога цели не раскрывается');
    assert.equal(json.includes(dir), false, 'временный каталог не раскрывается');

    const absent = cli('diff', `--dir=${path.join(dir, 'no-node')}`, '--mode=full', '--now=5020');
    assert.equal(absent.diff.result, 'unavailable');
    assert.equal(absent.diff.reasonCode, 'root-unavailable');
    assert.equal(absent.diff.dataAvailable, false);
    assert.deepEqual(absent.diff.objects, []);
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});

test('рабочий процесс пишет разбор расхождения в журнал', { timeout: 120000 }, async () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'mir-mirror-diff-worker-'));
  const target = path.join(dir, 'target');
  const env = {
    ...process.env,
    MIR_APP_ENV: 'test',
    MIR_ENV_FILE: path.join(dir, 'no-env'),
    MIR_DB_DRIVER: 'sqlite',
    MIR_DB_SQLITE_PATH: path.join(dir, 'mir.sqlite'),
    MIR_AUTO_MIGRATE: '1',
    MIR_RITA_MIRROR_DIR: target,
  };
  const worker = () => spawnSync('php', ['scripts/worker.php', '--once'], { cwd: root, env, encoding: 'utf8', timeout: 90000 });
  const cli = (...args) => {
    const r = spawnSync('php', ['scripts/rita-mirror-schedule.php', ...args], { cwd: root, env, encoding: 'utf8' });
    assert.equal(r.status, 0, `${args.join(' ')}:\n${r.stdout}\n${r.stderr}`);
    return JSON.parse(r.stdout);
  };
  try {
    const replicated = worker();
    assert.equal(replicated.status, 0, `worker replicate:\n${replicated.stdout}\n${replicated.stderr}`);
    assert.match(replicated.stderr, /"kind":"replicate".*"status":"done"/s);

    const clean = worker();
    assert.equal(clean.status, 0, `worker verify:\n${clean.stdout}\n${clean.stderr}`);
    assert.match(clean.stderr, /"kind":"verify".*"status":"done"/s);
    assert.match(clean.stderr, /"diffObjects":null/);

    const objects = objectDir(target);
    const id = readdirSync(objects).sort()[0];
    appendFileSync(path.join(objects, id), 'x');

    cli('configure', 'replicate', 'enabled=0');
    cli('configure', 'verify', 'interval_seconds=1', 'max_pending=5', 'enabled=1');
    cli('sample', 'verify', 'mode=full');
    await new Promise(resolve => setTimeout(resolve, 1200));

    const broken = worker();
    assert.equal(broken.status, 0, `worker mismatch:\n${broken.stdout}\n${broken.stderr}`);
    assert.match(broken.stderr, /"kind":"verify".*"status":"done"/s);
    assert.match(broken.stderr, /"diffObjects":1/);
    assert.match(broken.stderr, /"diffReason":"payload-hash-mismatch"/);
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});
