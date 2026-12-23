#!/usr/bin/env node
/**
 * Инструмент зеркала доверенных артефактов алгоритмов.
 *   mirror   --algorithms-store <dir> --repository <dir> --destination-root <dir> --mirror <dir>
 *            [--tier algorithms] [--timestamp <UTC>] [--actor <id>] [--reason <текст>]
 *   verify   --algorithms-store <dir> --repository <dir> --destination-root <dir> --mirror <dir>
 *            [--tier algorithms] [--id <копия>]
 *   status   --algorithms-store <dir> --repository <dir> --destination-root <dir> --mirror <dir> [--tier]
 *   history  --algorithms-store <dir> --repository <dir> --destination-root <dir> --mirror <dir>
 *   activate --algorithms-store <dir> --repository <dir> --destination-root <dir> --mirror <dir>
 *            --activation-root <dir> --target <dir> --confirm --actor <id> --reason <текст>
 *            [--id <копия>] [--replace]
 *
 * Коды: 0 — успех, 3 — расхождение/повреждение/отказ, 2 — ошибка входа.
 * Байты берутся только из репозитория и только для артефактов опубликованного manifest;
 * код из базы не исполняется, активация без подтверждения запрещена.
 */
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { openArtifactMirror } from './mirror-artifacts-store.mjs';

const HERE = path.dirname(fileURLToPath(import.meta.url));
const ROOT = path.resolve(HERE, '../..');
const usage = 'Использование: node Rita/tools/mirror-artifacts.mjs mirror|verify|status|history|activate ...';

function options(argv) {
  const out = {};
  const flags = new Set(['json', 'confirm', 'replace']);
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

function open(args) {
  return openArtifactMirror({
    algorithmsStoreDir: need(args, 'algorithms-store'),
    repository: path.resolve(args.repository ?? ROOT),
    destinationRoot: need(args, 'destination-root'),
    mirrorRoot: need(args, 'mirror'),
    activationRoot: args['activation-root'] ? path.resolve(args['activation-root']) : null,
    tier: args.tier ?? 'algorithms',
  });
}

function print(value) {
  console.log(JSON.stringify(value, null, 2));
}

function main(argv) {
  const [command, ...rest] = argv;
  if (!command) throw new Error(usage);
  const args = options(rest);
  const store = open(args);

  if (command === 'mirror') {
    const result = store.mirror({
      actorId: args.actor ?? 'system',
      reason: args.reason ?? 'artifact-mirror',
      timestamp: args.timestamp,
    });
    print(result);
    return result.ok ? 0 : 3;
  }

  if (command === 'verify') {
    const result = store.verify({ backupId: args.id ?? null, tier: args.tier ?? null });
    print(result);
    return result.ok ? 0 : 3;
  }

  if (command === 'status') {
    print(store.status({ tier: args.tier ?? null }));
    return 0;
  }

  if (command === 'history') {
    print(store.history());
    return 0;
  }

  if (command === 'activate') {
    const result = store.activate({
      target: args.target ? path.resolve(args.target) : '',
      confirm: args.confirm === true,
      actorId: args.actor ?? null,
      reason: args.reason ?? null,
      backupId: args.id ?? null,
      tier: args.tier ?? null,
      replace: args.replace === true,
      timestamp: args.timestamp,
    });
    print(result);
    return result.ok ? 0 : 3;
  }

  throw new Error(`Неизвестная команда: ${command}`);
}

try {
  process.exitCode = main(process.argv.slice(2));
} catch (error) {
  console.error(error.message);
  process.exitCode = 2;
}
