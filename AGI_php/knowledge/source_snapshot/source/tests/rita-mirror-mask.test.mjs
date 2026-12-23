// Маскирование чувствительных данных в зеркале Риты: PHP-политика, реальная ревизия,
// безопасный экспорт и аудит старой копии. Обёртка запускает php -l, функциональный
// сценарий и CLI на настоящих каталогах, потому что исполнителю разрешён только php -l.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import { mkdtempSync, readFileSync, rmSync } from 'node:fs';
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
    MIR_RITA_MIRROR_KEY: '',
    MIR_RITA_MIRROR_KEY_FILE: '',
    MIR_RITA_MIRROR_TOKEN: '',
    MIR_RITA_MIRROR_TOKEN_FILE: '',
    ...extra,
  };
}

const seedCode = [
  "require_once getenv('MIR_SRC') . '/Rita/brain/infra/mirror/RitaMirrorSetTarget.php';",
  "$snapshot = ['format' => 'rita-kb/1', 'version' => 'v1', 'tables' => [",
  "  'feedback' => [['id' => 'fb-1', 'user_id' => 'user-42', 'email' => 'anna@example.org', 'phone' => '+7 900 111-22-33', 'kind' => 'rating', 'score' => 4, 'status' => 'new', 'request' => 'сделай стол', 'comment' => 'личное мнение', 'image' => 'data:image/png;base64,AAAA']],",
  "  'example' => [['id' => 'ex-1', 'text' => 'бр осн 200x150x12', 'expect' => 'box']],",
  "], 'secrets' => ['api_token' => 'tok-live-abc-123', 'password' => 'hunter2', 'service' => 'ok']];",
  "$mask = getenv('MIR_MASK') !== '0';",
  "if (getenv('MIR_KEY') !== '') putenv('MIR_RITA_MIRROR_KEY=' . getenv('MIR_KEY'));",
  "if (getenv('MIR_TOKEN') !== '') putenv('MIR_RITA_MIRROR_TOKEN=' . getenv('MIR_TOKEN'));",
  "if (getenv('MIR_PROVISION') === '1') RitaMirrorAccess::provision(getenv('MIR_TARGET'), getenv('MIR_TOKEN'));",
  "$t = new RitaMirrorSetTarget(getenv('MIR_TARGET'), 'test-source', 'knowledge', 'epoch-a');",
  "$t->replicate(RitaMirrorSetTarget::fromSnapshot($snapshot, $mask), 1700000100, 'v1');",
].join("\n");

test('маскирование: чувствительное скрыто, служебное видно, manifest/журнал/экспорт без лишнего', { timeout: 90000 }, () => {
  const phpFiles = [
    'Rita/brain/infra/mirror/RitaMirrorMask.php',
    'Rita/brain/infra/mirror/RitaMirrorExport.php',
    'Rita/brain/infra/mirror/RitaMirrorSetTarget.php',
    'scripts/rita-mirror-schedule.php',
    'Rita/tests/rita-mirror-mask.test.php',
  ];
  for (const file of phpFiles) {
    const lint = spawnSync('php', ['-l', path.join(root, file)], { cwd: root, encoding: 'utf8' });
    assert.equal(lint.status, 0, `${file}: ${lint.stdout}${lint.stderr}`);
  }
  const run = spawnSync('php', ['Rita/tests/rita-mirror-mask.test.php'], { cwd: root, encoding: 'utf8' });
  assert.equal(run.status, 0, `php-тест маскирования:\n${run.stdout}\n${run.stderr}`);
  assert.match(run.stdout, /^PASS: \d+$/m);
});

test('CLI: экспорт метаданных и аудит маскированной и старой копии', { timeout: 120000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'mir-mirror-mask-cli-'));
  const masked = path.join(dir, 'masked');
  const legacy = path.join(dir, 'legacy');
  const env = cliEnv(dir);
  const seed = (target, extra = {}) => {
    const result = spawnSync('php', ['-r', seedCode], {
      cwd: root,
      env: { ...process.env, MIR_SRC: root, MIR_TARGET: target, ...extra },
      encoding: 'utf8',
    });
    assert.equal(result.status, 0, `подготовка цели:\n${result.stdout}\n${result.stderr}`);
  };
  const cli = (...args) => spawnSync('php', ['scripts/rita-mirror-schedule.php', ...args], { cwd: root, env, encoding: 'utf8' });
  try {
    seed(masked, { MIR_MASK: '1' });
    seed(legacy, { MIR_MASK: '0' });

    const exportResult = cli('export', `--dir=${masked}`, '--now=1700000200');
    assert.equal(exportResult.status, 0, `export:\n${exportResult.stdout}\n${exportResult.stderr}`);
    const exported = JSON.parse(exportResult.stdout);
    assert.equal(exported.ok, true);
    assert.equal(exported.export.payloadIncluded, false, 'экспорт не включает payload');
    assert.equal(exported.export.status, 'ok');
    assert.equal(exported.export.masking.policy, 'rita-mirror-mask/1');
    assert.ok(exported.export.masking.sensitiveFields.includes('table.feedback.user_id'));
    assert.ok(exported.export.masking.maskedValues > 0);
    const exportJson = JSON.stringify(exported);
    for (const value of ['user-42', 'anna@example.org', '+7 900 111-22-33', 'личное мнение', 'tok-live-abc-123', 'hunter2', 'data:image/png']) {
      assert.ok(!exportJson.includes(value), `в экспорте нет значения: ${value}`);
    }
    assert.ok(!exportJson.includes('бр осн 200x150x12'), 'в экспорте нет payload знаний');
    assert.ok(!exportJson.includes(dir), 'в экспорте нет абсолютных путей');

    const auditMasked = cli('mask-audit', `--dir=${masked}`);
    assert.equal(auditMasked.status, 0, `mask-audit (masked):\n${auditMasked.stdout}\n${auditMasked.stderr}`);
    const maskedAudit = JSON.parse(auditMasked.stdout);
    assert.equal(maskedAudit.maskAudit.status, 'masked');
    assert.ok(maskedAudit.maskAudit.fields.includes('table.feedback.email'));
    assert.ok(!JSON.stringify(maskedAudit).includes('anna@example.org'), 'аудит не печатает значение');

    const auditLegacy = cli('mask-audit', `--dir=${legacy}`);
    assert.equal(auditLegacy.status, 1, 'старая копия с открытыми данными — код 1');
    const legacyAudit = JSON.parse(auditLegacy.stdout);
    assert.equal(legacyAudit.maskAudit.status, 'leaks');
    assert.equal(legacyAudit.maskAudit.maskedValues, 0);
    assert.ok(legacyAudit.maskAudit.fields.includes('table.feedback.user_id'));
    const legacyJson = JSON.stringify(legacyAudit);
    for (const value of ['user-42', 'anna@example.org', '+7 900 111-22-33', 'tok-live-abc-123']) {
      assert.ok(!legacyJson.includes(value), `в аудите утечки нет значения: ${value}`);
    }
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});

test('CLI run: настоящий снимок Риты маскируется, знания остаются', { timeout: 180000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'mir-mirror-mask-run-'));
  const target = path.join(dir, 'target');
  const env = cliEnv(dir, { MIR_RITA_MIRROR_DIRS: target });
  const cli = (...args) => spawnSync('php', ['scripts/rita-mirror-schedule.php', ...args], { cwd: root, env, encoding: 'utf8' });
  try {
    const install = cli('install');
    assert.equal(install.status, 0, `install:\n${install.stdout}\n${install.stderr}`);
    const tick = cli('tick', '--now=1700000000');
    assert.equal(tick.status, 0, `tick:\n${tick.stdout}\n${tick.stderr}`);
    const run = cli('run', '--now=1700000001');
    assert.equal(run.status, 0, `run:\n${run.stdout}\n${run.stderr}`);
    const ran = JSON.parse(run.stdout);
    assert.equal(ran.run.job.kind, 'replicate', 'первым выполняется задание репликации');
    assert.equal(ran.run.job.status, 'done');

    const verify = cli('verify', `--dir=${target}`, '--mode=full');
    assert.equal(verify.status, 0, `verify:\n${verify.stdout}\n${verify.stderr}`);
    assert.equal(JSON.parse(verify.stdout).verify.result, 'match');

    const example = readFileSync(path.join(target, 'revisions', 'epoch-1', '1', 'objects', 'table.example'), 'utf8');
    assert.ok(example.includes('бр осн 200x150x12'), 'пример знания сохранён без маскирования');
    assert.ok(!example.includes('[скрыто]'), 'служебный текст примеров не скрыт');

    const exported = cli('export', `--dir=${target}`);
    assert.equal(exported.status, 0, `export:\n${exported.stdout}\n${exported.stderr}`);
    const catalogue = JSON.parse(exported.stdout).export;
    assert.equal(catalogue.payloadIncluded, false);
    assert.equal(catalogue.masking.policy, 'rita-mirror-mask/1');
    assert.deepEqual(catalogue.masking.sensitiveFields, [], 'в настоящем снимке нет персональных полей');
    assert.ok(!JSON.stringify(catalogue).includes('бр осн 200x150x12'), 'экспорт не отдаёт знания целиком');
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});

test('CLI: аудит уважает токен доступа и ключ шифрования', { timeout: 120000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'mir-mirror-mask-access-'));
  const protectedTarget = path.join(dir, 'protected');
  const encryptedTarget = path.join(dir, 'encrypted');
  const token = 'token-' + 'a'.repeat(40);
  const key = 'base64:' + Buffer.alloc(32, 7).toString('base64');
  const seed = (target, extra = {}) => {
    const result = spawnSync('php', ['-r', seedCode], {
      cwd: root,
      env: { ...process.env, MIR_SRC: root, MIR_TARGET: target, ...extra },
      encoding: 'utf8',
    });
    assert.equal(result.status, 0, `подготовка цели:\n${result.stdout}\n${result.stderr}`);
  };
  try {
    seed(protectedTarget, { MIR_MASK: '1', MIR_PROVISION: '1', MIR_TOKEN: token });
    seed(encryptedTarget, { MIR_MASK: '1', MIR_KEY: key });
    const env = cliEnv(dir);
    const cli = (...args) => spawnSync('php', ['scripts/rita-mirror-schedule.php', ...args], { cwd: root, env, encoding: 'utf8' });

    const denied = cli('mask-audit', `--dir=${protectedTarget}`);
    assert.equal(denied.status, 1);
    assert.equal(JSON.parse(denied.stdout).maskAudit.reasonCode, 'access-denied');
    assert.ok(!denied.stdout.includes(token), 'аудит не печатает токен');

    const allowed = spawnSync('php', ['scripts/rita-mirror-schedule.php', 'mask-audit', `--dir=${protectedTarget}`], {
      cwd: root,
      env: { ...env, MIR_RITA_MIRROR_TOKEN: token },
      encoding: 'utf8',
    });
    assert.equal(allowed.status, 0, `аудит с токеном:\n${allowed.stdout}\n${allowed.stderr}`);
    assert.equal(JSON.parse(allowed.stdout).maskAudit.status, 'masked');

    const noKey = cli('mask-audit', `--dir=${encryptedTarget}`);
    assert.equal(noKey.status, 1);
    assert.equal(JSON.parse(noKey.stdout).maskAudit.reasonCode, 'key-required');
    assert.ok(!JSON.parse(noKey.stdout).maskAudit.payloadIncluded);

    const withKey = spawnSync('php', ['scripts/rita-mirror-schedule.php', 'mask-audit', `--dir=${encryptedTarget}`], {
      cwd: root,
      env: { ...env, MIR_RITA_MIRROR_KEY: key },
      encoding: 'utf8',
    });
    assert.equal(withKey.status, 0, `аудит с ключом:\n${withKey.stdout}\n${withKey.stderr}`);
    const encryptedAudit = JSON.parse(withKey.stdout);
    assert.equal(encryptedAudit.maskAudit.status, 'masked');
    assert.ok(!JSON.stringify(encryptedAudit).includes(key), 'в аудите нет ключа');
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});
