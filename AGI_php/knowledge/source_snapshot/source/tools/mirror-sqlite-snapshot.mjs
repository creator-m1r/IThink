#!/usr/bin/env node
/**
 * Согласованный снимок локальной базы опыта Риты (SQLite/WAL).
 *   create  --db <файл.sqlite> --store <каталог> [--source-id <id>] [--scope desktop-memory] [--actor <id>] [--reason <текст>]
 *   verify  --store <каталог> [--id <snapshotId>]
 *   list    --store <каталог>
 *   status  --store <каталог> [--db <файл.sqlite>]
 *   restore --store <каталог> --id <snapshotId> --target <каталог> --actor <id> --reason <текст> --confirm [--replace]
 *           [--target-name experience.sqlite] [--db <файл.sqlite>]
 *
 * Снимок создаётся `VACUUM INTO` в одной читательской транзакции; живой файл базы не копируется
 * чтением и не изменяется. Коды: 0 — успех, 2 — ошибка входа, 3 — снимок не проверен/повреждён,
 * 4 — нет явного подтверждения или восстановление запрещено.
 */
import { openSnapshotStore, describePlacement } from '../mirror/sqlite-snapshot.mjs';

const usage = 'Использование: node Rita/tools/mirror-sqlite-snapshot.mjs create|verify|list|status|restore --store <каталог> ...';

function options(argv) {
  const out = {};
  const flags = new Set(['confirm', 'replace']);
  for (let i = 0; i < argv.length; i++) {
    const key = argv[i];
    if (!key.startsWith('--')) throw new Error(`Лишний аргумент: ${key}`);
    const name = key.slice(2);
    if (flags.has(name)) { out[name] = true; continue; }
    const value = argv[i + 1];
    if (value === undefined || value.startsWith('--')) throw new Error(`Нет значения для ${key}`);
    out[name] = value;
    i++;
  }
  return out;
}

async function main(argv) {
  const [command, ...rest] = argv;
  if (!command) throw new Error(usage);
  const args = options(rest);
  if (!args.store) throw new Error(usage);
  const sqlite = await import('node:sqlite').catch(() => null);
  if (!sqlite?.DatabaseSync) throw new Error('node:sqlite недоступен');
  const store = openSnapshotStore(args.store, { sqlite });

  if (command === 'create') {
    if (!args.db) throw new Error(usage);
    const result = store.create({
      sourcePath: args.db,
      sourceId: args['source-id'],
      scope: args.scope,
      actorId: args.actor ?? 'cli',
      reason: args.reason ?? 'manual',
    });
    console.log(JSON.stringify(result, null, 2));
    return result.ok ? 0 : result.code === 'duplicate' ? 0 : 3;
  }
  if (command === 'verify') {
    const result = store.verify({ snapshotId: args.id ?? null });
    console.log(JSON.stringify(result, null, 2));
    return result.ok ? 0 : 3;
  }
  if (command === 'list') {
    console.log(JSON.stringify({ snapshots: store.list() }, null, 2));
    return 0;
  }
  if (command === 'status') {
    const status = store.status({ sourcePath: args.db ?? null });
    if (status.latestVerified?.placement) {
      status.latestVerified.placement.description = describePlacement(status.latestVerified.placement.independence);
    }
    console.log(JSON.stringify(status, null, 2));
    return 0;
  }
  if (command === 'restore') {
    if (!args.id || !args.target) throw new Error(usage);
    const result = store.restore({
      snapshotId: args.id,
      targetDir: args.target,
      targetName: args['target-name'] ?? 'experience.sqlite',
      actorId: args.actor,
      reason: args.reason,
      confirm: args.confirm === true,
      replace: args.replace === true,
      sourcePath: args.db ?? null,
    });
    console.log(JSON.stringify(result, null, 2));
    if (result.ok) return 0;
    return ['confirmation-required', 'actor-required', 'reason-required', 'target-not-empty', 'target-is-source', 'target-inside-store', 'target-symlink'].includes(result.code) ? 4 : 3;
  }
  throw new Error(usage);
}

main(process.argv.slice(2)).then((code) => process.exit(code)).catch((error) => {
  console.error(error.message);
  process.exit(2);
});
