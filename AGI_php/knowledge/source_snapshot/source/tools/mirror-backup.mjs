#!/usr/bin/env node
/**
 * Инструмент многоуровневых резервных копий Риты.
 *   tier    --store <каталог> --name <уровень> --independence <same-device|separate-device|unknown>
 *           [--checked-at <UTC>] [--basis <текст>] [--capacity-bytes <n>]
 *   create  --store <каталог> --input <json> [--tier <уровень> ...]
 *   verify  --store <каталог> [--backup <id>] [--tier <уровень>]
 *   list    --store <каталог>
 *   status  --store <каталог>
 *   prune   --store <каталог> [--tier <уровень>] [--keep-recent n] [--keep-daily n] [--keep-weekly n] [--min-verified n]
 *   pin     --store <каталог> --backup <id> [--unpin]
 *   remove  --store <каталог> --backup <id> --actor <id> --reason <текст> --confirm
 *   restore --store <каталог> --target <каталог> [--backup <id>] [--tier <уровень>]
 *           --actor <id> --reason <текст> --confirm [--replace]
 * Вход create: {source:{id,scope,version}, revision:{epoch,sequence}, objects:[{id,file}]}.
 * Коды: 0 — успех, 3 — нет места/нет проверенной копии/защищено, 4 — отказ без явного подтверждения, 2 — ошибка входа.
 */
import fs from 'node:fs';
import path from 'node:path';
import { openStore } from './mirror-backup-store.mjs';
import { describeIndependence } from '../mirror/backup.mjs';

const usage = 'Использование: node Rita/tools/mirror-backup.mjs tier|create|verify|list|status|prune|pin|remove|restore --store <каталог> ...';

function options(argv) {
  const out = { tiers: [] };
  const flags = new Set(['confirm', 'replace', 'unpin']);
  for (let i = 0; i < argv.length; i++) {
    const key = argv[i];
    if (!key.startsWith('--')) throw new Error(`Лишний аргумент: ${key}`);
    const name = key.slice(2);
    if (flags.has(name)) { out[name] = true; continue; }
    const value = argv[i + 1];
    if (value === undefined || value.startsWith('--')) throw new Error(`Нет значения для ${key}`);
    if (name === 'tier') { out.tiers.push(value); out.tier = value; } else out[name] = value;
    i++;
  }
  return out;
}

function readInput(file) {
  const raw = JSON.parse(fs.readFileSync(file, 'utf8'));
  if (!raw || typeof raw !== 'object' || Array.isArray(raw)) throw new Error('Вход должен быть объектом JSON');
  if (!raw.source || !raw.revision || !Array.isArray(raw.objects) || raw.objects.length === 0) {
    throw new Error('Во входе нужны source, revision и непустой objects');
  }
  const base = path.dirname(path.resolve(file));
  const objects = raw.objects.map((item) => {
    if (!item || typeof item.id !== 'string' || typeof item.file !== 'string') throw new Error('Объект: {id, file}');
    const objectPath = path.resolve(base, item.file);
    return { id: item.id, bytes: fs.readFileSync(objectPath) };
  });
  return { source: raw.source, revision: raw.revision, objects, tiers: raw.tiers };
}

function number(value) {
  if (value === undefined) return undefined;
  const parsed = Number(value);
  if (!Number.isFinite(parsed)) throw new Error(`Не число: ${value}`);
  return parsed;
}

function main(argv) {
  const [command, ...rest] = argv;
  if (!command) throw new Error(usage);
  const args = options(rest);
  if (!args.store) throw new Error(usage);
  const store = openStore(args.store);

  if (command === 'tier') {
    if (!args.name) throw new Error(usage);
    const result = store.configureTier(args.name, {
      independence: args.independence ?? 'unknown',
      checkedAt: args['checked-at'] ?? null,
      basis: args.basis ?? null,
      capacityBytes: number(args['capacity-bytes']),
    });
    console.log(JSON.stringify(result, null, 2));
    return result.ok ? 0 : 4;
  }
  if (command === 'create') {
    if (!args.input) throw new Error(usage);
    const input = readInput(args.input);
    const tiers = args.tiers.length ? args.tiers : input.tiers;
    const result = store.create({ ...input, tiers });
    console.log(JSON.stringify(result, null, 2));
    return result.ok ? 0 : 3;
  }
  if (command === 'verify') {
    const result = store.verify({ id: args.backup, tier: args.tier });
    console.log(JSON.stringify(result, null, 2));
    return result.ok ? 0 : 3;
  }
  if (command === 'list') {
    console.log(JSON.stringify({ backups: store.list() }, null, 2));
    return 0;
  }
  if (command === 'status') {
    const status = store.status();
    status.tiers = status.tiers.map((tier) => ({ ...tier, independenceDescription: describeIndependence(tier.independence) }));
    console.log(JSON.stringify(status, null, 2));
    return 0;
  }
  if (command === 'prune') {
    const policy = {};
    if (args['keep-recent'] !== undefined) (policy.levels ??= []).push({ name: 'recent', keep: number(args['keep-recent']) });
    if (args['keep-daily'] !== undefined) (policy.levels ??= []).push({ name: 'daily', keep: number(args['keep-daily']) });
    if (args['keep-weekly'] !== undefined) (policy.levels ??= []).push({ name: 'weekly', keep: number(args['keep-weekly']) });
    if (args['min-verified'] !== undefined) policy.minVerified = number(args['min-verified']);
    const result = store.prune({
      tier: args.tier,
      policy: Object.keys(policy).length ? policy : undefined,
      actorId: args.actor ?? 'cli',
      reason: args.reason ?? 'retention',
    });
    console.log(JSON.stringify(result, null, 2));
    return 0;
  }
  if (command === 'pin') {
    if (!args.backup) throw new Error(usage);
    const result = store.pin({ id: args.backup, pinned: args.unpin === undefined });
    console.log(JSON.stringify(result, null, 2));
    return result.ok ? 0 : 3;
  }
  if (command === 'remove') {
    if (!args.backup) throw new Error(usage);
    const result = store.remove({
      id: args.backup, actorId: args.actor, reason: args.reason, confirm: args.confirm !== undefined,
    });
    console.log(JSON.stringify(result, null, 2));
    return result.ok ? 0 : 4;
  }
  if (command === 'restore') {
    const result = store.restore({
      backupId: args.backup,
      tier: args.tier,
      targetDir: args.target,
      actorId: args.actor,
      reason: args.reason,
      confirm: args.confirm !== undefined,
      replace: args.replace !== undefined,
    });
    console.log(JSON.stringify(result, null, 2));
    if (result.ok) return 0;
    return result.code === 'no-verified-backup' ? 3 : 4;
  }
  throw new Error(usage);
}

try {
  process.exitCode = main(process.argv.slice(2));
} catch (error) {
  console.error(error.message);
  process.exitCode = 2;
}
