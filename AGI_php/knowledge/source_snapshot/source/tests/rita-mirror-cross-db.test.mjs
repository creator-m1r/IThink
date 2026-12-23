// Кросс-СУБД сверка знаний Риты: значения, NULL против пустой строки, типы, кодировка,
// порядок. Обёртка запускает php -l, функциональный сценарий, CLI и рабочий процесс,
// потому что исполнителю разрешён только php -l, а не произвольный php.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import { mkdtempSync, readFileSync, rmSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);

test('кросс-СУБД сверка: значения, NULL/пусто, типы, кодировка, порядок', { timeout: 120000 }, () => {
  const phpFiles = [
    'Rita/brain/infra/mirror/RitaMirrorCrossDb.php',
    'scripts/rita-mirror-schedule.php',
    'scripts/worker.php',
    'Rita/tests/rita-mirror-cross-db.test.php',
  ];
  for (const file of phpFiles) {
    const lint = spawnSync('php', ['-l', path.join(root, file)], { cwd: root, encoding: 'utf8' });
    assert.equal(lint.status, 0, `${file}: ${lint.stdout}${lint.stderr}`);
  }

  const run = spawnSync('php', ['Rita/tests/rita-mirror-cross-db.test.php'], { cwd: root, encoding: 'utf8', timeout: 110000 });
  assert.equal(run.status, 0, `php-тест кросс-СУБД:\n${run.stdout}\n${run.stderr}`);
  assert.match(run.stdout, /^PASS: \d+$/m);
  assert.match(run.stdout, /^PASS: (\d+)$/m);
  const count = Number(run.stdout.match(/^PASS: (\d+)$/m)[1]);
  assert.ok(count >= 55, `проверок должно быть не меньше 55, было ${count}`);
});

test('CLI cross-db сверяет живую базу со снимком и обнаруживает порчу', { timeout: 120000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'mir-mirror-cross-db-cli-'));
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
  const cliFail = (...args) => {
    const r = spawnSync('php', ['scripts/rita-mirror-schedule.php', ...args], { cwd: root, env, encoding: 'utf8' });
    assert.equal(r.status, 1, `${args.join(' ')} должен вернуть 1:\n${r.stdout}\n${r.stderr}`);
    return JSON.parse(r.stdout);
  };
  try {
    cli('install', '--now=5000');
    const report = cli('cross-db', '--now=5000');
    assert.equal(report.ok, true);
    assert.equal(report.crossDb.schemaVersion, 'rita-mirror-cross-db/1');
    assert.equal(report.crossDb.status, 'match');
    assert.equal(report.crossDb.reasonCode, null);
    assert.equal(report.crossDb.counts.tables, 66);
    assert.equal(report.crossDb.counts.matchedTables, 66);
    assert.equal(report.crossDb.counts.mismatchedTables, 0);
    assert.ok(report.crossDb.counts.cellsCompared >= 2000, 'сверено больше двух тысяч ячеек');
    assert.equal(report.crossDb.counts.rowsPrimary, report.crossDb.counts.rowsRepresentation);
    assert.equal(report.crossDb.counts.typeIncompatible, 0);
    assert.equal(report.crossDb.counts.nullEmpty, 0);
    assert.equal(report.crossDb.counts.encodingInvalid, 0);
    assert.equal(report.crossDb.counts.orderMismatches, 0);
    assert.doesNotMatch(JSON.stringify(report), new RegExp(dir.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')));

    const kb = JSON.parse(readFileSync(path.join(root, 'Rita/snapshot/kb.json'), 'utf8'));
    const brokenFile = path.join(dir, 'kb-broken.json');
    kb.tables.type_fit[0].w = 'много';
    writeFileSync(brokenFile, JSON.stringify(kb));
    const broken = cliFail('cross-db', '--now=5000', `--representation=${brokenFile}`);
    assert.equal(broken.ok, false);
    assert.equal(broken.crossDb.status, 'incompatible');
    assert.equal(broken.crossDb.reasonCode, 'type-incompatible');
    assert.equal(broken.crossDb.counts.typeIncompatible, 1);
    assert.equal(broken.crossDb.findings[0].column, 'w');
    assert.equal(broken.crossDb.findings[0].expectedType, 'number');
    assert.equal(broken.crossDb.findings[0].representationType, 'string');

    const reorderedFile = path.join(dir, 'kb-reordered.json');
    const reordered = JSON.parse(readFileSync(path.join(root, 'Rita/snapshot/kb.json'), 'utf8'));
    reordered.tables.type_fit = reordered.tables.type_fit.reverse();
    writeFileSync(reorderedFile, JSON.stringify(reordered));
    const order = cliFail('cross-db', '--now=5000', `--representation=${reorderedFile}`);
    assert.equal(order.crossDb.status, 'mismatch');
    assert.equal(order.crossDb.reasonCode, 'order-mismatch');
    assert.equal(order.crossDb.counts.orderMismatches, 1);
    assert.equal(order.crossDb.counts.valueMismatches, 0);

    const missing = cliFail('cross-db', '--now=5000', `--representation=${path.join(dir, 'absent.json')}`);
    assert.equal(missing.crossDb.status, 'unavailable');
    assert.equal(missing.crossDb.reasonCode, 'representation-missing');
    assert.equal(missing.crossDb.counts.tables, 0);
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});

test('рабочий процесс запускает кросс-СУБД сверку после проверки', { timeout: 120000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'mir-mirror-cross-db-worker-'));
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
      env: { ...env, MIR_RITA_MIRROR_CROSSDB: '1' },
      encoding: 'utf8',
      timeout: 90000,
    });
    assert.equal(verify.status, 0, `worker --once (verify + cross-db):\n${verify.stdout}\n${verify.stderr}`);
    assert.match(verify.stderr, /"kind":"verify".*"status":"done"/s);
    assert.match(verify.stderr, /"crossDbStatus":"match"/);
    assert.match(verify.stderr, /"crossDbTables":66/);
    assert.match(verify.stderr, /"crossDbTypeIncompatible":0/);
    assert.match(verify.stderr, /"crossDbNullEmpty":0/);
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});
