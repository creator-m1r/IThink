// Восстановление зеркала Риты на момент времени: PHP-служба проверяется на настоящих
// каталогах и журнале. Обёртка запускает php -l, функциональный сценарий и CLI на
// подготовленной цели с тремя ревизиями, потому что исполнителю разрешён только php -l.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import { appendFileSync, mkdtempSync, readFileSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);

function cliEnv(dir) {
  return {
    ...process.env,
    MIR_APP_ENV: 'test',
    MIR_ENV_FILE: path.join(dir, 'no-env'),
    MIR_DB_DRIVER: 'sqlite',
    MIR_DB_SQLITE_PATH: path.join(dir, 'mir.sqlite'),
    MIR_AUTO_MIGRATE: '1',
    MIR_RITA_MIRROR_DIR: '',
    MIR_RITA_MIRROR_DIRS: '',
  };
}

test('восстановление на момент времени: журнал, точка, отсутствие точки, последняя валидная', { timeout: 60000 }, () => {
  const phpFiles = [
    'Rita/brain/infra/mirror/RitaMirrorJournal.php',
    'Rita/brain/infra/mirror/RitaMirrorPointRestore.php',
    'Rita/brain/infra/mirror/RitaMirrorScheduleTarget.php',
    'Rita/brain/infra/mirror/RitaMirrorSetTarget.php',
    'Rita/brain/infra/mirror/RitaMirrorSampledVerify.php',
    'scripts/rita-mirror-schedule.php',
    'Rita/tests/rita-mirror-point-restore.test.php',
  ];
  for (const file of phpFiles) {
    const lint = spawnSync('php', ['-l', path.join(root, file)], { cwd: root, encoding: 'utf8' });
    assert.equal(lint.status, 0, `${file}: ${lint.stdout}${lint.stderr}`);
  }

  const run = spawnSync('php', ['Rita/tests/rita-mirror-point-restore.test.php'], { cwd: root, encoding: 'utf8' });
  assert.equal(run.status, 0, `php-тест восстановления на момент времени:\n${run.stdout}\n${run.stderr}`);
  assert.match(run.stdout, /^PASS: \d+$/m);
});

test('CLI: журнал, план и восстановление на точку времени', { timeout: 120000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'mir-mirror-point-cli-'));
  const target = path.join(dir, 'target');
  const env = cliEnv(dir);
  const spawn = (...args) => spawnSync('php', ['scripts/rita-mirror-schedule.php', ...args], { cwd: root, env, encoding: 'utf8' });
  const cli = (...args) => {
    const result = spawn(...args);
    assert.equal(result.status, 0, `${args.join(' ')}:\n${result.stdout}\n${result.stderr}`);
    return JSON.parse(result.stdout);
  };
  const state = () => JSON.parse(readFileSync(path.join(target, 'current.json'), 'utf8'));
  try {
    const seed = [
      "require_once getenv('MIR_SRC') . '/Rita/brain/infra/mirror/RitaMirrorSetTarget.php';",
      "$t = new RitaMirrorSetTarget(getenv('MIR_TARGET'), 'test-source', 'knowledge', 'epoch-a');",
      "$t->replicate(['obj-a' => ['n' => 1]], 1700000000, 'v1');",
      "$t->replicate(['obj-a' => ['n' => 2]], 1700000100, 'v2');",
      "$t->replicate(['obj-a' => ['n' => 3]], 1700000200, 'v3');",
    ].join("\n");
    const seeded = spawnSync('php', ['-r', seed], {
      cwd: root,
      env: { ...process.env, MIR_SRC: root, MIR_TARGET: target },
      encoding: 'utf8',
    });
    assert.equal(seeded.status, 0, `подготовка цели:\n${seeded.stdout}\n${seeded.stderr}`);

    const journal = cli('journal', `--dir=${target}`);
    assert.equal(journal.ok, true);
    assert.equal(journal.journal.count, 3);
    assert.equal(journal.journal.present, true);
    assert.deepEqual(journal.journal.entries.map((e) => e.sequence), ['1', '2', '3']);
    assert.deepEqual(journal.journal.entries.map((e) => e.timestamp), [1700000000, 1700000100, 1700000200]);
    assert.ok(!JSON.stringify(journal).includes(dir), 'в журнале нет абсолютных путей');
    assert.ok(!JSON.stringify(journal).includes('obj-a'), 'в журнале нет идентификаторов payload');

    const plan = cli('restore-point', `--dir=${target}`, '--at=1700000050', '--plan=1');
    assert.equal(plan.ok, true);
    assert.equal(plan.plan.reachable, true);
    assert.equal(plan.plan.selected.sequence, '1');
    assert.equal(plan.plan.verified.result, 'match');
    assert.equal(state().sequence, '3', 'план не переключает ревизию');

    const restored = cli('restore-point', `--dir=${target}`, '--at=1700000050');
    assert.equal(restored.ok, true);
    assert.equal(restored.restore.status, 'restored');
    assert.equal(restored.restore.before.sequence, '3');
    assert.equal(restored.restore.after.sequence, '1');
    assert.equal(restored.restore.postVerify.matchesSelected, true);
    assert.equal(state().sequence, '1', 'current.json переключён на ревизию 1');
    const verified = cli('verify', `--dir=${target}`, '--mode=full');
    assert.equal(verified.verify.result, 'match');
    assert.equal(verified.verify.sequence, '1');

    const beforeMissing = readFileSync(path.join(target, 'current.json'), 'utf8');
    const missing = spawn('restore-point', `--dir=${target}`, '--at=1699999999');
    assert.equal(missing.status, 1, `недостижимая точка должна дать код 1:\n${missing.stdout}\n${missing.stderr}`);
    const missingJson = JSON.parse(missing.stdout);
    assert.equal(missingJson.ok, false);
    assert.equal(missingJson.restore.status, 'not-reachable');
    assert.equal(missingJson.restore.reasonCode, 'point-before-first');
    assert.equal(missingJson.restore.switch.performed, false);
    assert.equal(readFileSync(path.join(target, 'current.json'), 'utf8'), beforeMissing, 'недостижимая точка не изменила current.json');

    const missingRevision = spawn('restore-point', `--dir=${target}`, '--epoch=epoch-a', '--sequence=99');
    assert.equal(missingRevision.status, 1, `отсутствующая ревизия должна дать код 1:\n${missingRevision.stdout}\n${missingRevision.stderr}`);
    const revisionJson = JSON.parse(missingRevision.stdout);
    assert.equal(revisionJson.ok, false);
    assert.equal(revisionJson.restore.status, 'not-reachable');
    assert.equal(revisionJson.restore.reasonCode, 'revision-missing');

    const object = path.join(target, 'revisions', 'epoch-a', '3', 'objects', 'obj-a');
    appendFileSync(object, 'x');
    const fallback = cli('restore-point', `--dir=${target}`, '--at=1700000300');
    assert.equal(fallback.ok, true);
    assert.equal(fallback.restore.status, 'restored');
    assert.equal(fallback.restore.selected.sequence, '2');
    assert.equal(fallback.restore.skipped[0].sequence, '3');
    assert.equal(fallback.restore.skipped[0].reasonCode, 'payload-hash-mismatch');
    assert.equal(state().sequence, '2');
    const afterFallback = cli('verify', `--dir=${target}`, '--mode=full');
    assert.equal(afterFallback.verify.result, 'match');
    assert.equal(afterFallback.verify.sequence, '2');

    const afterLast = cli('journal', `--dir=${target}`);
    assert.equal(afterLast.journal.entries.length, 3, 'переключение не дописывает ревизии в журнал');
    assert.ok(!JSON.stringify(fallback).includes(dir), 'в отчёте восстановления нет абсолютных путей');
    assert.ok(!JSON.stringify(fallback).includes('obj-a'), 'в отчёте восстановления нет идентификаторов payload');
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});
