// Шифрование и права доступа к копиям зеркала Риты: PHP-служба проверяется на настоящих
// каталогах, затем CLI (ключ, токен, отказ без прав) и рабочий процесс с ключом.
// Исполнителю разрешён только php -l, поэтому сценарии запускаются через node:test.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import { existsSync, mkdtempSync, readFileSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
const keyBytes = Buffer.alloc(32, 7);
const keyEnv = `base64:${keyBytes.toString('base64')}`;
const token = 'cli-access-token-0123456789';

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
    MIR_RITA_MIRROR_RETAIN: '',
    MIR_RITA_MIRROR_RETAIN_COUNT: '',
    MIR_RITA_MIRROR_RETAIN_DAYS: '',
    MIR_RITA_MIRROR_RETAIN_MIN_GOOD: '',
    ...extra,
  };
}

test('шифрование и доступ: php -l, функциональный сценарий, права и секреты', { timeout: 90000 }, () => {
  const phpFiles = [
    'Rita/brain/infra/mirror/RitaMirrorCipher.php',
    'Rita/brain/infra/mirror/RitaMirrorAccess.php',
    'Rita/brain/infra/mirror/RitaMirrorSetTarget.php',
    'Rita/brain/infra/mirror/RitaMirrorSampledVerify.php',
    'Rita/brain/infra/mirror/RitaMirrorPointRestore.php',
    'Rita/brain/infra/mirror/RitaMirrorRetention.php',
    'scripts/rita-mirror-schedule.php',
    'scripts/worker.php',
    'Rita/tests/rita-mirror-access.test.php',
  ];
  for (const file of phpFiles) {
    const lint = spawnSync('php', ['-l', path.join(root, file)], { cwd: root, encoding: 'utf8' });
    assert.equal(lint.status, 0, `${file}: ${lint.stdout}${lint.stderr}`);
  }
  const run = spawnSync('php', ['Rita/tests/rita-mirror-access.test.php'], { cwd: root, encoding: 'utf8' });
  assert.equal(run.status, 0, `php-тест шифрования и доступа:\n${run.stdout}\n${run.stderr}`);
  assert.match(run.stdout, /^PASS: \d+$/m);
});

test('CLI: без ключа и токена нет доступа, с ключом и токеном копия читается', { timeout: 120000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'mir-mirror-access-cli-'));
  const target = path.join(dir, 'target');
  const secret = 'закрытое-значение-Риты-77';
  const seed = [
    "require_once getenv('MIR_SRC') . '/Rita/brain/infra/mirror/RitaMirrorSetTarget.php';",
    "$t = new RitaMirrorSetTarget(getenv('MIR_TARGET'), 'test-source', 'knowledge', 'epoch-a');",
    `$t->replicate(['obj-a' => ['note' => '${secret}']], 1700000100, 'v1');`,
  ].join("\n");
  const spawnCli = (env, ...args) => spawnSync('php', ['scripts/rita-mirror-schedule.php', ...args], { cwd: root, env, encoding: 'utf8' });
  const parse = (result, expectedStatus = 0) => {
    const text = `${result.stdout}\n${result.stderr}`;
    assert.equal(result.status, expectedStatus, text);
    return JSON.parse(result.stdout);
  };
  try {
    const seeded = spawnSync('php', ['-r', seed], {
      cwd: root,
      env: { ...process.env, MIR_SRC: root, MIR_TARGET: target, MIR_RITA_MIRROR_KEY: keyEnv, MIR_RITA_MIRROR_TOKEN: '' },
      encoding: 'utf8',
    });
    assert.equal(seeded.status, 0, `подготовка цели:\n${seeded.stdout}\n${seeded.stderr}`);
    const stored = readFileSync(path.join(target, 'revisions/epoch-a/1/objects/obj-a'));
    assert.equal(stored.subarray(0, 4).toString(), 'RMC1');
    assert.ok(!stored.toString('utf8').includes(secret), 'открытое значение не видно в объекте');
    const manifest = readFileSync(path.join(target, 'revisions/epoch-a/1/manifest.json'), 'utf8');
    assert.ok(manifest.includes('aes-256-gcm'));
    assert.ok(!manifest.includes(keyBytes.toString('base64')), 'в manifest нет ключа');
    assert.ok(!manifest.includes(secret), 'в manifest нет открытого значения');

    const encryptedEnv = cliEnv(dir, { MIR_RITA_MIRROR_KEY: keyEnv });
    const match = parse(spawnCli(encryptedEnv, 'verify', `--dir=${target}`, '--mode=full'));
    assert.equal(match.ok, true);
    assert.equal(match.verify.result, 'match');

    const noKey = spawnCli(cliEnv(dir), 'verify', `--dir=${target}`, '--mode=full');
    const noKeyJson = parse(noKey, 1);
    assert.equal(noKeyJson.ok, false);
    assert.equal(noKeyJson.verify.result, 'unavailable');
    assert.equal(noKeyJson.verify.reasonCode, 'key-required');
    assert.equal(noKeyJson.verify.nodeAvailable, false);
    assert.ok(!JSON.stringify(noKeyJson).includes(keyBytes.toString('base64')), 'в отчёте без ключа нет ключа');

    const provision = parse(spawnCli(cliEnv(dir, { MIR_RITA_MIRROR_KEY: keyEnv, MIR_RITA_MIRROR_TOKEN: token }), 'access', 'provision', `--dir=${target}`));
    assert.equal(provision.ok, true);
    assert.equal(provision.access.protected, true);
    assert.ok(!JSON.stringify(provision).includes(token), 'в отчёте включения защиты нет токена');
    const accessFile = readFileSync(path.join(target, 'access.json'), 'utf8');
    assert.ok(!accessFile.includes(token), 'в файле политики нет токена');
    assert.ok(!manifest.includes(token), 'в manifest нет токена');

    const denied = spawnCli(encryptedEnv, 'verify', `--dir=${target}`, '--mode=full');
    const deniedJson = parse(denied, 1);
    assert.equal(deniedJson.ok, false);
    assert.equal(deniedJson.verify.reasonCode, 'access-denied');
    assert.equal(deniedJson.verify.nodeAvailable, false);

    const authorized = parse(spawnCli(cliEnv(dir, { MIR_RITA_MIRROR_KEY: keyEnv, MIR_RITA_MIRROR_TOKEN: token }), 'verify', `--dir=${target}`, '--mode=full'));
    assert.equal(authorized.ok, true);
    assert.equal(authorized.verify.result, 'match');
    assert.equal(authorized.verify.checkedObjects, 1);

    const statusAnon = parse(spawnCli(encryptedEnv, 'access', 'status', `--dir=${target}`));
    assert.equal(statusAnon.access.protected, true);
    assert.equal(statusAnon.access.authorized, false);
    const statusAuth = parse(spawnCli(cliEnv(dir, { MIR_RITA_MIRROR_KEY: keyEnv, MIR_RITA_MIRROR_TOKEN: token }), 'access', 'status', `--dir=${target}`));
    assert.equal(statusAuth.access.authorized, true);
    assert.ok(!JSON.stringify(statusAuth).includes(token), 'status не раскрывает токен');
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});

test('рабочий процесс пишет зашифрованную ревизию и сверяет её ключом', { timeout: 180000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'mir-mirror-access-worker-'));
  const target = path.join(dir, 'target');
  const env = cliEnv(dir, { MIR_RITA_MIRROR_DIRS: target, MIR_RITA_MIRROR_KEY: keyEnv });
  try {
    const replicate = spawnSync('php', ['scripts/worker.php', '--once'], { cwd: root, env, encoding: 'utf8', timeout: 120000 });
    assert.equal(replicate.status, 0, `worker --once:\n${replicate.stdout}\n${replicate.stderr}`);
    assert.match(replicate.stderr, /mirror scheduled job.*"kind":"replicate".*"status":"done"/s);
    const current = JSON.parse(readFileSync(path.join(target, 'current.json'), 'utf8'));
    const manifestPath = path.join(target, 'revisions', current.epoch, String(current.sequence), 'manifest.json');
    const manifest = JSON.parse(readFileSync(manifestPath, 'utf8'));
    assert.equal(manifest.encryption.algorithm, 'aes-256-gcm');
    assert.ok(manifest.encryption.keyId.startsWith('sha256:'));
    assert.ok(!JSON.stringify(manifest).includes(keyBytes.toString('base64')), 'в manifest рабочего процесса нет ключа');
    const objects = manifest.objects.map((o) => o.id);
    assert.ok(objects.length > 0);
    for (const id of objects) {
      const file = path.join(target, 'revisions', current.epoch, String(current.sequence), 'objects', id);
      assert.equal(readFileSync(file).subarray(0, 4).toString(), 'RMC1', `объект ${id} зашифрован`);
    }
    const verify = spawnSync('php', ['scripts/rita-mirror-schedule.php', 'verify', `--dir=${target}`, '--mode=full'], { cwd: root, env, encoding: 'utf8' });
    assert.equal(verify.status, 0, verify.stdout + verify.stderr);
    assert.equal(JSON.parse(verify.stdout).verify.result, 'match');
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});
