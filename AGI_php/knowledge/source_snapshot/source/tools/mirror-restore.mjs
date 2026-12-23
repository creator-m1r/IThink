#!/usr/bin/env node
/**
 * Инструмент восстановления памяти Риты из неделимого архива.
 *   pack    --store <хранилище копий> --backup <id> --schema <json> --out <файл>
 *           [--actor <id>] [--reason <текст>] [--force]
 *   inspect --archive <файл>
 *   plan    --archive <файл> --target <каталог> [--replace]
 *   restore --archive <файл> --target <каталог> --work <каталог>
 *           --actor <id> --reason <текст> --confirm [--replace]
 *   verify  --target <каталог>
 *   status  --work <каталог>
 * Коды: 0 — успех или безопасный повтор, 3 — отказ проверок, 4 — нет явного решения, 2 — ошибка входа.
 */
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { createHash } from 'node:crypto';
import { openStore } from './mirror-backup-store.mjs';
import {
  describeRestorePlan, loadArchive, openRestoreWorkspace, planRestore, verifyTarget,
} from './mirror-restore-store.mjs';
import { decodeArchive, encodeArchive } from '../mirror/restore.mjs';

const usage = 'Использование: node Rita/tools/mirror-restore.mjs pack|inspect|plan|restore|verify|status ...';

function options(argv) {
  const out = {};
  const flags = new Set(['confirm', 'replace', 'force']);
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

function writeArchiveFile(out, bytes, force) {
  const file = path.resolve(out);
  fs.mkdirSync(path.dirname(file), { recursive: true });
  const temp = `${file}.tmp-${process.pid}-${createHash('sha256').update(`${Date.now()}:${Math.random()}`).digest('hex').slice(0, 8)}`;
  const fd = fs.openSync(temp, 'wx');
  try {
    fs.writeFileSync(fd, bytes);
    fs.fsyncSync(fd);
  } finally {
    fs.closeSync(fd);
  }
  try {
    if (fs.existsSync(file) && force !== true) {
      throw Object.assign(new Error('Файл архива уже существует; нужен --force'), { code: 'archive-exists' });
    }
    fs.renameSync(temp, file);
  } catch (error) {
    try { fs.unlinkSync(temp); } catch {}
    throw error;
  }
}

function pack(args) {
  if (!args.store || !args.backup || !args.schema || !args.out) throw new Error(usage);
  const schema = JSON.parse(fs.readFileSync(args.schema, 'utf8'));
  const store = openStore(args.store);
  const temp = fs.mkdtempSync(path.join(os.tmpdir(), 'rita-memory-pack-'));
  const restored = store.restore({
    backupId: args.backup,
    targetDir: path.join(temp, 'restored'),
    actorId: args.actor ?? 'mirror-restore',
    reason: args.reason ?? 'Упаковка архива памяти из проверенной копии',
    confirm: true,
  });
  try {
    if (!restored.ok) {
      console.log(JSON.stringify({ ok: false, code: restored.code, reason: restored.reason ?? null }, null, 2));
      return 3;
    }
    const dir = path.join(temp, 'restored');
    const manifestBytes = fs.readFileSync(path.join(dir, 'manifest.json'));
    const manifest = JSON.parse(manifestBytes.toString('utf8'));
    const payloads = {};
    for (const object of manifest.objects) payloads[object.id] = fs.readFileSync(path.join(dir, 'objects', object.id));
    const bytes = encodeArchive({ manifest, schema, payloads });
    const check = decodeArchive(bytes);
    if (!check.ok) {
      console.log(JSON.stringify({ ok: false, code: check.code, reason: check.reason }, null, 2));
      return 3;
    }
    writeArchiveFile(args.out, bytes, args.force);
    console.log(JSON.stringify({
      ok: true,
      code: 'ok',
      archive: path.resolve(args.out),
      archiveHash: check.archiveHash,
      manifestHash: check.manifestHash,
      source: check.manifest.source,
      revision: check.manifest.revision,
      objects: check.objectCount,
      bytes: bytes.length,
      records: check.records,
      note: 'Архив собран из проверенной копии; хеш не подтверждает достоверность фактов',
    }, null, 2));
    return 0;
  } finally {
    fs.rmSync(temp, { recursive: true, force: true });
  }
}

function main(argv) {
  const [command, ...rest] = argv;
  if (!command) throw new Error(usage);
  const args = options(rest);

  if (command === 'pack') return pack(args);

  if (command === 'inspect') {
    if (!args.archive) throw new Error(usage);
    const archive = loadArchive(args.archive);
    if (!archive.ok) {
      console.log(JSON.stringify({ ok: false, code: archive.code, reason: archive.reason }, null, 2));
      return 3;
    }
    console.log(JSON.stringify({
      ok: true,
      code: 'ok',
      archive: archive.archivePath,
      archiveHash: archive.archiveHash,
      manifestHash: archive.manifestHash,
      source: archive.manifest.source,
      revision: archive.manifest.revision,
      createdAt: archive.manifest.timestamp,
      objects: archive.manifest.objects.map((object) => ({ id: object.id, size: object.size, hash: object.hash })),
      schemaObjects: archive.schema.objects.length,
      records: archive.records,
      bytes: archive.size,
      integrityNote: 'Хеш подтверждает целостность архива, но не достоверность записанных фактов',
    }, null, 2));
    return 0;
  }

  if (command === 'plan') {
    if (!args.archive || !args.target) throw new Error(usage);
    const plan = planRestore({
      archivePath: args.archive,
      targetDir: args.target,
      replace: args.replace !== undefined,
      expectedUid: typeof process.getuid === 'function' ? process.getuid() : null,
    });
    console.log(JSON.stringify(describeRestorePlan(plan), null, 2));
    return plan.ok ? 0 : 3;
  }

  if (command === 'restore') {
    if (!args.archive || !args.target || !args.work) throw new Error(usage);
    const workspace = openRestoreWorkspace(args.work);
    const result = workspace.apply({
      archivePath: args.archive,
      targetDir: args.target,
      actorId: args.actor,
      reason: args.reason,
      confirm: args.confirm !== undefined,
      replace: args.replace !== undefined,
    });
    console.log(JSON.stringify(result, null, 2));
    if (result.ok) return 0;
    if (['confirmation-required', 'actor-required', 'reason-required'].includes(result.code)) return 4;
    return 3;
  }

  if (command === 'verify') {
    if (!args.target) throw new Error(usage);
    const result = verifyTarget(args.target);
    console.log(JSON.stringify(result, null, 2));
    return result.ok ? 0 : 3;
  }

  if (command === 'status') {
    if (!args.work) throw new Error(usage);
    const workspace = openRestoreWorkspace(args.work);
    console.log(JSON.stringify(workspace.status(), null, 2));
    return 0;
  }

  throw new Error(usage);
}

try {
  process.exitCode = main(process.argv.slice(2));
} catch (error) {
  console.error(error.message);
  process.exitCode = 2;
}
