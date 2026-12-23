// Политика хранения зеркала Риты: PHP-служба проверяется на настоящих каталогах ревизий.
// Обёртка запускает php -l, функциональный сценарий, CLI (план, ротация, отказ) и
// рабочий процесс с включённым хранением, потому что исполнителю разрешён только php -l.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import { appendFileSync, existsSync, mkdtempSync, readFileSync, rmSync } from 'node:fs';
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
    MIR_RITA_MIRROR_RETAIN: '',
    MIR_RITA_MIRROR_RETAIN_COUNT: '',
    MIR_RITA_MIRROR_RETAIN_DAYS: '',
    MIR_RITA_MIRROR_RETAIN_MIN_GOOD: '',
    ...extra,
  };
}

test('политика хранения: переполнение, ротация по сроку, защита единственной копии', { timeout: 60000 }, () => {
  const phpFiles = [
    'Rita/brain/infra/mirror/RitaMirrorRetention.php',
    'Rita/brain/infra/mirror/RitaMirrorJournal.php',
    'Rita/brain/infra/mirror/RitaMirrorPointRestore.php',
    'Rita/brain/infra/mirror/RitaMirrorSetTarget.php',
    'Rita/brain/infra/mirror/RitaMirrorScheduleTarget.php',
    'Rita/brain/infra/mirror/RitaMirrorSampledVerify.php',
    'scripts/rita-mirror-schedule.php',
    'scripts/worker.php',
    'Rita/tests/rita-mirror-retention.test.php',
  ];
  for (const file of phpFiles) {
    const lint = spawnSync('php', ['-l', path.join(root, file)], { cwd: root, encoding: 'utf8' });
    assert.equal(lint.status, 0, `${file}: ${lint.stdout}${lint.stderr}`);
  }

  const run = spawnSync('php', ['Rita/tests/rita-mirror-retention.test.php'], { cwd: root, encoding: 'utf8' });
  assert.equal(run.status, 0, `php-тест политики хранения:\n${run.stdout}\n${run.stderr}`);
  assert.match(run.stdout, /^PASS: \d+$/m);
});

test('CLI: план ротации, применение и отказ удалить единственную исправную копию', { timeout: 120000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'mir-mirror-retention-cli-'));
  const target = path.join(dir, 'target');
  const only = path.join(dir, 'only');
  const env = cliEnv(dir);
  const spawn = (...args) => spawnSync('php', ['scripts/rita-mirror-schedule.php', ...args], { cwd: root, env, encoding: 'utf8' });
  const cli = (...args) => {
    const result = spawn(...args);
    assert.equal(result.status, 0, `${args.join(' ')}:\n${result.stdout}\n${result.stderr}`);
    return JSON.parse(result.stdout);
  };
  const revisionExists = (base, sequence) => existsSync(path.join(base, 'revisions', 'epoch-a', sequence));
  try {
    const seed = [
      "require_once getenv('MIR_SRC') . '/Rita/brain/infra/mirror/RitaMirrorSetTarget.php';",
      "$t = new RitaMirrorSetTarget(getenv('MIR_TARGET'), 'test-source', 'knowledge', 'epoch-a');",
      "for ($i = 1; $i <= 5; $i++) $t->replicate(['obj-a' => ['n' => $i]], 1700000000 + $i * 100, 'v' . $i);",
      "$o = new RitaMirrorSetTarget(getenv('MIR_ONLY'), 'test-source', 'knowledge', 'epoch-a');",
      "$o->replicate(['obj-a' => ['n' => 1]], 1700200100, 'v1');",
      "$o->replicate(['obj-a' => ['n' => 2]], 1700200200, 'v2');",
      "file_put_contents(getenv('MIR_ONLY') . '/revisions/epoch-a/2/objects/obj-a', 'x', FILE_APPEND);",
    ].join("\n");
    const seeded = spawnSync('php', ['-r', seed], {
      cwd: root,
      env: { ...process.env, MIR_SRC: root, MIR_TARGET: target, MIR_ONLY: only },
      encoding: 'utf8',
    });
    assert.equal(seeded.status, 0, `подготовка цели:\n${seeded.stdout}\n${seeded.stderr}`);

    const plan = cli('retention', `--dir=${target}`, '--max-count=3', '--max-age=0', '--dry-run=1', '--now=1700010000');
    assert.equal(plan.ok, true);
    assert.equal(plan.retention.status, 'planned');
    assert.deepEqual(plan.retention.delete.map((e) => e.sequence).sort(), ['1', '2']);
    assert.deepEqual(plan.retention.deleted, []);
    assert.equal(plan.retention.lastVerified.sequence, '5');
    assert.ok(!JSON.stringify(plan).includes(dir), 'в плане нет абсолютных путей');
    assert.ok(!JSON.stringify(plan).includes('obj-a'), 'в плане нет идентификаторов payload');
    assert.equal(revisionExists(target, '1'), true, 'сухой прогон не удаляет ревизию 1');
    assert.equal(revisionExists(target, '2'), true, 'сухой прогон не удаляет ревизию 2');

    const rotated = cli('retention', `--dir=${target}`, '--max-count=3', '--max-age=0', '--now=1700010000');
    assert.equal(rotated.ok, true);
    assert.equal(rotated.retention.status, 'rotated');
    assert.deepEqual(rotated.retention.deleted.map((e) => e.sequence).sort(), ['1', '2']);
    assert.equal(rotated.retention.counts.deleted, 2);
    assert.equal(revisionExists(target, '1'), false, 'ревизия 1 удалена');
    assert.equal(revisionExists(target, '2'), false, 'ревизия 2 удалена');
    assert.equal(revisionExists(target, '3'), true);
    assert.equal(revisionExists(target, '4'), true);
    assert.equal(revisionExists(target, '5'), true);
    const state = JSON.parse(readFileSync(path.join(target, 'current.json'), 'utf8'));
    assert.equal(state.sequence, '5', 'текущая ревизия не изменилась');
    const verified = cli('verify', `--dir=${target}`, '--mode=full');
    assert.equal(verified.verify.result, 'match');
    assert.equal(verified.verify.sequence, '5');
    const journal = cli('journal', `--dir=${target}`);
    assert.equal(journal.journal.count, 5, 'журнал сохраняет историю удалённых ревизий');
    assert.equal(journal.journal.entries[0].available, false);
    assert.ok(!JSON.stringify(rotated).includes(dir), 'в отчёте ротации нет абсолютных путей');

    const refused = cli('retention', `--dir=${only}`, '--max-count=1', '--max-age=0', '--now=1700210000');
    assert.equal(refused.ok, true);
    assert.equal(refused.retention.status, 'refused');
    assert.deepEqual(refused.retention.deleted, []);
    assert.equal(refused.retention.protected[0].sequence, '1');
    assert.equal(refused.retention.protected[0].reasonCode, 'only-good');
    assert.equal(revisionExists(only, '1'), true, 'единственная исправная копия не удалена');
    assert.equal(revisionExists(only, '2'), true, 'испорченная текущая копия тоже сохранена');
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});

test('рабочий процесс ротирует старые ревизии при включённом хранении', { timeout: 180000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'mir-mirror-retention-worker-'));
  const target = path.join(dir, 'target');
  const env = cliEnv(dir, {
    MIR_RITA_MIRROR_DIRS: target,
    MIR_RITA_MIRROR_RETAIN: '1',
    MIR_RITA_MIRROR_RETAIN_COUNT: '2',
    MIR_RITA_MIRROR_RETAIN_DAYS: '0',
  });
  const revisionExists = (sequence) => existsSync(path.join(target, 'revisions', 'epoch-a', sequence));
  try {
    const seed = [
      "require_once getenv('MIR_SRC') . '/Rita/brain/infra/mirror/RitaMirrorSetTarget.php';",
      "$t = new RitaMirrorSetTarget(getenv('MIR_TARGET'), 'test-source', 'knowledge', 'epoch-a');",
      "for ($i = 1; $i <= 4; $i++) $t->replicate(['obj-a' => ['n' => $i]], 1700000000 + $i * 100, 'v' . $i);",
    ].join("\n");
    const seeded = spawnSync('php', ['-r', seed], {
      cwd: root,
      env: { ...process.env, MIR_SRC: root, MIR_TARGET: target },
      encoding: 'utf8',
    });
    assert.equal(seeded.status, 0, `подготовка цели:\n${seeded.stdout}\n${seeded.stderr}`);

    const replicate = spawnSync('php', ['scripts/worker.php', '--once'], { cwd: root, env, encoding: 'utf8', timeout: 120000 });
    assert.equal(replicate.status, 0, `worker --once (replicate):\n${replicate.stdout}\n${replicate.stderr}`);
    assert.match(replicate.stderr, /mirror scheduled job.*"kind":"replicate".*"status":"done"/s);
    assert.match(replicate.stderr, /"retentionStatus":"rotated"/);
    assert.match(replicate.stderr, /"retentionDeleted":3/);
    assert.equal(revisionExists('1'), false, 'рабочий процесс удалил старую ревизию 1');
    assert.equal(revisionExists('2'), false, 'рабочий процесс удалил старую ревизию 2');
    assert.equal(revisionExists('3'), false, 'рабочий процесс удалил старую ревизию 3');
    assert.equal(revisionExists('4'), true, 'ревизия в пределах числа осталась');
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});
