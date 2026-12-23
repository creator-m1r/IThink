import { test, after } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import path from 'node:path';
import os from 'node:os';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const tool = path.join(root, 'Rita/tools/graph/parity-luna.php');
const backend = path.join(root, 'Rita/tools/graph/parity-luna-backend.php');
const fixtureDir = mkdtempSync(path.join(os.tmpdir(), 'graph-review-parity-'));
const fixtureRun = spawnSync('php', [path.join(root, 'Rita/tests/graph-review-fixture.php'), `--out=${fixtureDir}`], {
  cwd: root, encoding: 'utf8',
});
assert.equal(fixtureRun.status, 0, fixtureRun.stderr);
const fixture = JSON.parse(fixtureRun.stdout);
after(() => rmSync(fixtureDir, { recursive: true, force: true }));

test('parity-luna reports local primitive parity without inventing weight parity', () => {
  const result = spawnSync('php', [tool, `--db=${fixture.model}`, '--json'], {
    cwd: root,
    encoding: 'utf8',
    maxBuffer: 1 << 20,
  });
  assert.equal(result.status, 0, result.stderr);
  const report = JSON.parse(result.stdout);
  assert.equal(report.tool, 'parity-luna');
  assert.equal(report.questions.length, 5);
  assert.equal(report.common_primitive.ok, true);
  assert.equal(report.common_primitive.kind, 'SQL tokenizer layer');
  assert.equal(report.independent_oracle.available, false);
  assert.equal(report.status, 'blocked_missing_oracle');
  assert.equal(report.limitations.tokenizer_is_not_weights, true);
  assert.equal(report.limitations.throughput_50000_tokens_per_second_not_measured, true);
  assert.deepEqual(report.generation, []);
  assert.match(report.passport.fingerprint, /^[0-9a-f]{64}$/);
});

test('passport identity changes when a generation parameter changes', () => {
  const a = JSON.parse(spawnSync('php', [tool, `--db=${fixture.model}`, '--json', '--steps=0'], { cwd: root, encoding: 'utf8' }).stdout);
  const b = JSON.parse(spawnSync('php', [tool, `--db=${fixture.model}`, '--json', '--steps=1'], { cwd: root, encoding: 'utf8' }).stdout);
  assert.notEqual(a.passport.fingerprint, b.passport.fingerprint);
  assert.equal(a.passport.generation.steps, 0);
  assert.equal(b.passport.generation.steps, 1);
});

test('recover rejects non-integer and negative IDs', () => {
  const dir = mkdtempSync(path.join(os.tmpdir(), 'graph-review-fixture-'));
  try {
    const built = spawnSync('php', [path.join(root, 'Rita/tests/graph-review-fixture.php'), `--out=${dir}`], {
      cwd: root, encoding: 'utf8',
    });
    assert.equal(built.status, 0, built.stderr);
    const fixture = JSON.parse(built.stdout);
    for (const ids of ['1.5', '-1', 'true', 'null', '[1.5]']) {
      const run = spawnSync('php', [path.join(root, 'Rita/tools/graph/recover.php'), `--db=${fixture.model}`, `--ids=${ids}`, '--json'], {
        cwd: root, encoding: 'utf8',
      });
      assert.notEqual(run.status, 0, ids);
    }
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});

test('library include does not execute parity CLI', () => {
  const dir = mkdtempSync(path.join(os.tmpdir(), 'parity-luna-'));
  try {
    const run = spawnSync('php', ['-r', `require ${JSON.stringify(tool)}; echo "safe";`], { cwd: root, encoding: 'utf8' });
    assert.equal(run.status, 0, run.stderr);
    assert.equal(run.stdout, 'safe');
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});

test('PHP backend is importable and declares a no-Node runtime contract', () => {
  const run = spawnSync('php', ['-r', `require ${JSON.stringify(backend)}; echo json_encode(parityLunaBackendContract());`], {
    cwd: root, encoding: 'utf8',
  });
  assert.equal(run.status, 0, run.stderr);
  const contract = JSON.parse(run.stdout);
  assert.deepEqual(contract.runtime, ['php', 'pdo_sqlite', 'no_python', 'no_node', 'no_cloud']);
  assert.equal(contract.limits.does_not_infer_weights, true);
});
