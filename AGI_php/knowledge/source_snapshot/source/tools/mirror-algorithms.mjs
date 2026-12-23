#!/usr/bin/env node
/**
 * Инструмент перечня и версий алгоритмов Риты.
 *   inventory --registry <файл> [--root <каталог>] [--json]
 *   publish   --store <каталог> --registry <файл> [--root <каталог>] [--timestamp <UTC>]
 *   verify    --store <каталог> [--root <каталог>] [--timestamp <UTC>]
 *   check     --store <каталог> [--registry <файл>] [--root <каталог>] [--timestamp <UTC>]
 *   status    --store <каталог>
 *   history   --store <каталог>
 *
 * Коды: 0 — успех, 3 — отсутствует файл/изменилась версия или содержимое/нет зависимости,
 * 2 — ошибка входа. Manifest фиксирует версии и хеши, но не доказывает авторство и не заменяет
 * версионированную резервную копию и проверенное восстановление.
 */
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { isTimestamp } from '../mirror/algorithms.mjs';
import { openStore, scanRegistry } from './mirror-algorithms-store.mjs';

const HERE = path.dirname(fileURLToPath(import.meta.url));
const ROOT = path.resolve(HERE, '../..');
const usage = 'Использование: node Rita/tools/mirror-algorithms.mjs inventory|publish|verify|check|status|history ...';

function options(argv) {
  const out = {};
  const flags = new Set(['json']);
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

function readJson(file) {
  const resolved = path.resolve(file);
  let raw;
  try {
    raw = fs.readFileSync(resolved, 'utf8');
  } catch {
    throw new Error(`Файл не найден: ${file}`);
  }
  try {
    return JSON.parse(raw);
  } catch {
    throw new Error(`Файл не является JSON: ${file}`);
  }
}

function stamp(args) {
  if (args.timestamp === undefined) return new Date().toISOString();
  if (!isTimestamp(args.timestamp)) throw new Error('Время должно быть UTC с миллисекундами');
  return args.timestamp;
}

function rootOf(args) {
  return path.resolve(args.root ?? ROOT);
}

function printInventory(manifest, { json }) {
  if (json) {
    console.log(JSON.stringify(manifest, null, 2));
    return;
  }
  const present = manifest.artifacts.filter((item) => item.status === 'present');
  console.log(`Алгоритмы: ${present.length} из ${manifest.artifacts.length}, версия выпуска ${manifest.source.version}, статус ${manifest.status}`);
  for (const artifact of manifest.artifacts) {
    const marker = artifact.status === 'present' ? 'есть' : 'НЕТ';
    console.log(`  ${marker} ${artifact.language.padEnd(4)} ${artifact.path} — ${artifact.version} ${artifact.hash ?? 'без файла'} → ${artifact.dependencies.length} завис.`);
    for (const missing of artifact.missingDependencies) {
      console.log(`       нет зависимости ${missing.specifier} (${missing.path || 'путь неизвестен'})`);
    }
  }
  const byKind = {};
  for (const item of manifest.excluded) byKind[item.kind] = (byKind[item.kind] ?? 0) + 1;
  const parts = Object.entries(byKind).map(([kind, count]) => `${kind}: ${count}`);
  console.log(`Не алгоритмы (${parts.join(', ') || 'нет'}):`);
  for (const item of manifest.excluded) {
    console.log(`  ${item.kind.padEnd(10)} ${item.path} — ${item.reason}`);
  }
  if (manifest.packages.length > 0) console.log(`Внешние модули: ${manifest.packages.join(', ')}`);
}

function main(argv) {
  const [command, ...rest] = argv;
  if (!command) throw new Error(usage);
  const args = options(rest);
  const root = rootOf(args);

  if (command === 'inventory') {
    if (!args.registry) throw new Error(usage);
    const manifest = scanRegistry({ registry: readJson(args.registry), root, timestamp: stamp(args) });
    printInventory(manifest, args);
    return manifest.status === 'complete' ? 0 : 3;
  }

  if (!args.store) throw new Error(usage);
  const store = openStore(args.store, { root });

  if (command === 'publish') {
    if (!args.registry) throw new Error(usage);
    const result = store.publish({ registry: readJson(args.registry), timestamp: stamp(args) });
    console.log(JSON.stringify({
      ok: result.ok, code: result.code, manifestId: result.manifestId,
      artifactCount: result.artifactCount, missing: result.missing, dependencyIssues: result.dependencyIssues,
    }, null, 2));
    return result.ok ? 0 : 3;
  }

  if (command === 'verify') {
    const result = store.verify({ timestamp: stamp(args) });
    console.log(JSON.stringify(result, null, 2));
    return result.ok ? 0 : 3;
  }

  if (command === 'check') {
    const registry = args.registry ? readJson(args.registry) : undefined;
    const result = store.check({ registry, timestamp: stamp(args) });
    console.log(JSON.stringify({
      ok: result.ok, code: result.code, changes: result.changes,
      storedHash: result.storedHash, freshHash: result.freshHash, reason: result.reason,
    }, null, 2));
    return result.ok ? 0 : 3;
  }

  if (command === 'status') {
    console.log(JSON.stringify(store.status(), null, 2));
    return 0;
  }

  if (command === 'history') {
    console.log(JSON.stringify(store.history(), null, 2));
    return 0;
  }

  throw new Error(`Неизвестная команда: ${command}`);
}

try {
  process.exitCode = main(process.argv.slice(2));
} catch (error) {
  console.error(error.message);
  process.exitCode = 2;
}
