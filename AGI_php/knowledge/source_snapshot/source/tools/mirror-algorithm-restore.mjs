#!/usr/bin/env node
/**
 * Инструмент восстановления доверенной версии алгоритма.
 *   plan     --algorithms-store <dir> --repository <dir> --destination-root <dir> --mirror <dir>
 *            --staging-root <dir> --work <dir> --backup <id> --staging <dir>
 *            [--tier algorithms] [--min-version <v>] [--max-version <v>] [--node-major <n>]
 *            [--available-packages a,b] [--expected-manifest-hash <sha256:…>] [--replace]
 *   restore  ... --actor <id> --reason <текст> --confirm [--replace]
 *   activate ... --staging <dir> --actor <id> --reason <текст> --confirm
 *   verify   --staging <dir>
 *   status   ... --work <dir>
 *
 * Коды: 0 — подготовлено/проверено, 3 — отказ проверок, 4 — нет доверенного механизма
 * активации или явного решения, 2 — ошибка входа.
 * Байты пишутся только в подготовительную область; развёртывание не имитируется.
 */
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { openArtifactMirror } from './mirror-artifacts-store.mjs';
import { openAlgorithmRestore, verifyStaging } from './mirror-algorithm-restore-store.mjs';

const HERE = path.dirname(fileURLToPath(import.meta.url));
const ROOT = path.resolve(HERE, '../..');
const usage = 'Использование: node Rita/tools/mirror-algorithm-restore.mjs plan|restore|activate|verify|status ...';

function options(argv) {
  const out = {};
  const flags = new Set(['confirm', 'replace', 'json']);
  for (let index = 0; index < argv.length; index++) {
    const key = argv[index];
    if (!key.startsWith('--')) throw new Error(`Лишний аргумент: ${key}`);
    const name = key.slice(2);
    if (flags.has(name)) { out[name] = true; continue; }
    const value = argv[index + 1];
    if (value === undefined || value.startsWith('--')) throw new Error(`Нет значения для ${key}`);
    out[name] = value;
    index++;
  }
  return out;
}

function need(args, name) {
  if (!args[name]) throw new Error(`Нужен --${name}`);
  return path.resolve(args[name]);
}

function compatibilityOf(args) {
  const out = {};
  if (args['min-version']) out.minVersion = args['min-version'];
  if (args['max-version']) out.maxVersion = args['max-version'];
  if (args['node-major']) out.nodeMajor = Number(args['node-major']);
  if (args['allowed-versions']) out.allowedVersions = args['allowed-versions'].split(',').map((item) => item.trim()).filter(Boolean);
  return out;
}

function context(args) {
  const mirror = openArtifactMirror({
    algorithmsStoreDir: need(args, 'algorithms-store'),
    repository: path.resolve(args.repository ?? ROOT),
    destinationRoot: need(args, 'destination-root'),
    mirrorRoot: need(args, 'mirror'),
    tier: args.tier ?? 'algorithms',
  });
  const restore = openAlgorithmRestore({
    mirror,
    stagingRoot: need(args, 'staging-root'),
    workDir: need(args, 'work'),
    compatibility: compatibilityOf(args),
    environment: { node: process.version },
    availablePackages: args['available-packages']
      ? args['available-packages'].split(',').map((item) => item.trim()).filter(Boolean)
      : [],
    targetHint: args['target-hint'] ?? null,
  });
  return { mirror, restore };
}

function print(value) {
  console.log(JSON.stringify(value, null, 2));
}

function main(argv) {
  const [command, ...rest] = argv;
  if (!command) throw new Error(usage);
  const args = options(rest);

  if (command === 'verify') {
    const result = verifyStaging(need(args, 'staging'));
    print(result);
    return result.ok ? 0 : 3;
  }

  if (command === 'activate') {
    const { restore } = context(args);
    const result = restore.activate({
      stagingDir: path.resolve(args.staging),
      actorId: args.actor ?? null,
      reason: args.reason ?? null,
      confirm: args.confirm === true,
      timestamp: args.timestamp,
    });
    print(result);
    if (result.ok) return 0;
    if (['confirmation-required', 'actor-required', 'reason-required', 'activation-mechanism-missing'].includes(result.code)) return 4;
    return 3;
  }

  if (command === 'status') {
    if (!args.work) throw new Error('Нужен --work');
    const { restore } = context(args);
    print(restore.status());
    return 0;
  }

  const { restore } = context(args);
  const common = {
    backupId: args.backup ?? null,
    tier: args.tier ?? null,
    stagingDir: need(args, 'staging'),
    replace: args.replace === true,
    expectedManifestHash: args['expected-manifest-hash'] ?? null,
    timestamp: args.timestamp,
  };

  if (command === 'plan') {
    const result = restore.plan(common);
    print(result);
    return result.ok ? 0 : 3;
  }

  if (command === 'restore') {
    const result = restore.restore({
      ...common,
      actorId: args.actor ?? null,
      reason: args.reason ?? null,
      confirm: args.confirm === true,
    });
    print(result);
    if (result.ok) return 0;
    if (['confirmation-required', 'actor-required', 'reason-required', 'activation-mechanism-missing'].includes(result.code)) return 4;
    return 3;
  }

  throw new Error(`Неизвестная команда: ${command}`);
}

try {
  process.exitCode = main(process.argv.slice(2));
} catch (error) {
  console.error(error.message);
  process.exitCode = 2;
}
