// Первичный бутстрап зеркала Риты: снимок и граница журнала без потери записей на стыке,
// повторная идемпотентная загрузка и безопасное продолжение после прерывания. Обёртка
// запускает php -l, функциональный сценарий, CLI и рабочий процесс.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import { existsSync, mkdtempSync, readFileSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);

test('бутстрап: запись на стыке, повтор и прерывание', { timeout: 120000 }, () => {
  const phpFiles = [
    'Rita/brain/infra/mirror/RitaMirrorBootstrap.php',
    'Rita/brain/infra/mirror/RitaMirrorSetTarget.php',
    'scripts/rita-mirror-schedule.php',
    'scripts/worker.php',
    'Rita/tests/rita-mirror-bootstrap.test.php',
  ];
  for (const file of phpFiles) {
    const lint = spawnSync('php', ['-l', path.join(root, file)], { cwd: root, encoding: 'utf8' });
    assert.equal(lint.status, 0, `${file}: ${lint.stdout}${lint.stderr}`);
  }

  const run = spawnSync('php', ['Rita/tests/rita-mirror-bootstrap.test.php'], { cwd: root, encoding: 'utf8', timeout: 110000 });
  assert.equal(run.status, 0, `php-тест бутстрапа:\n${run.stdout}\n${run.stderr}`);
  assert.match(run.stdout, /^PASS: \d+$/m);
  assert.match(run.stdout, /^PASSES: [3-9]\d*$/m);
  assert.match(run.stdout, /^PUBLISHED: [2-9]\d*$/m);
  assert.match(run.stdout, /^REVISIONS: [4-9]\d*$/m);
});

test('CLI bootstrap: настоящий снимок, граница и идемпотентный повтор', { timeout: 120000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'mir-mirror-bootstrap-cli-'));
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
    cli('install', '--now=6000');
    const first = cli('bootstrap', `--dir=${target}`, '--now=6000');
    assert.equal(first.ok, true);
    assert.equal(first.bootstrap.status, 'complete');
    assert.equal(first.bootstrap.markerWritten, true);
    assert.ok(first.bootstrap.published >= 1, 'первая загрузка опубликовала снимок');
    assert.ok(first.bootstrap.passes >= 2, 'граница подтверждена повторным чтением');
    assert.ok(first.bootstrap.target.objectCount > 0, 'в цели есть объекты');
    assert.ok(existsSync(path.join(target, 'bootstrap.json')), 'маркер границы записан');

    const marker = JSON.parse(readFileSync(path.join(target, 'bootstrap.json'), 'utf8'));
    assert.equal(marker.schemaVersion, 'rita-mirror-bootstrap/1');
    assert.equal(marker.status, 'complete');
    assert.equal(marker.boundary.sequence, first.bootstrap.target.sequence);
    assert.equal(marker.boundary.token, first.bootstrap.target.hash);

    const verified = cli('verify', `--dir=${target}`, '--mode=full');
    assert.equal(verified.verify.result, 'match');
    assert.equal(verified.verify.hash, first.bootstrap.target.hash);

    const second = cli('bootstrap', `--dir=${target}`, '--now=6100');
    assert.equal(second.ok, true);
    assert.equal(second.bootstrap.status, 'unchanged');
    assert.equal(second.bootstrap.published, 0);
    assert.equal(second.bootstrap.markerWritten, false);
    assert.equal(second.bootstrap.target.sequence, first.bootstrap.target.sequence);
    assert.doesNotMatch(JSON.stringify(first), new RegExp(target.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')));
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});

test('рабочий процесс сам делает первичный бутстрап пустой цели', { timeout: 120000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'mir-mirror-bootstrap-worker-'));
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
    const worker = spawnSync('php', ['scripts/worker.php', '--once'], { cwd: root, env, encoding: 'utf8', timeout: 90000 });
    assert.equal(worker.status, 0, `worker --once:\n${worker.stdout}\n${worker.stderr}`);
    assert.match(worker.stderr, /mirror bootstrap.*"status":"complete"/s);
    assert.match(worker.stderr, /"published":[1-9]/);
    assert.ok(existsSync(path.join(dir, 'target', 'current.json')), 'бутстрап создал текущую ревизию');
    assert.ok(existsSync(path.join(dir, 'target', 'bootstrap.json')), 'бутстрап записал границу журнала');
    const marker = JSON.parse(readFileSync(path.join(dir, 'target', 'bootstrap.json'), 'utf8'));
    assert.equal(marker.status, 'complete');
    assert.match(marker.boundary.token, /^sha256:[a-f0-9]{64}$/);
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});
