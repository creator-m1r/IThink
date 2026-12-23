#!/usr/bin/env node
/**
 * Инструмент карантина ревизий зеркала.
 *   record  --store <каталог> --event <json>   записать входящую ревизию
 *   inspect --store <каталог>                  показать состояние, причины и копии
 *   resolve --store <каталог> --conflict <id> --choose <revisionId> --actor <id> --reason <текст>
 * Коды: 0 — применено/повтор/разрешено, 3 — карантин или остановка, 4 — отказ разрешения, 2 — ошибка входа.
 */
import fs from 'node:fs';
import { openStore } from './mirror-quarantine-store.mjs';

const BASE64 = /^(?:[A-Za-z0-9+/]{4})*(?:[A-Za-z0-9+/]{2}==|[A-Za-z0-9+/]{3}=)?$/;
const usage = 'Использование: node Rita/tools/mirror-quarantine.mjs record|inspect|resolve --store <каталог> ...';

function options(argv) {
  const out = {};
  for (let i = 0; i < argv.length; i++) {
    const key = argv[i];
    if (!key.startsWith('--')) throw new Error(`Лишний аргумент: ${key}`);
    const value = argv[i + 1];
    if (value === undefined || value.startsWith('--')) throw new Error(`Нет значения для ${key}`);
    out[key.slice(2)] = value;
    i++;
  }
  return out;
}

function readEvent(file) {
  const raw = JSON.parse(fs.readFileSync(file, 'utf8'));
  if (!raw || typeof raw !== 'object' || Array.isArray(raw)) throw new Error('Событие должно быть объектом JSON');
  const { payloadBase64, ...event } = raw;
  if (payloadBase64 === undefined) return { event, payload: null };
  if (typeof payloadBase64 !== 'string' || !BASE64.test(payloadBase64)) throw new Error('payloadBase64 повреждён');
  return { event, payload: Buffer.from(payloadBase64, 'base64') };
}

function main(argv) {
  const [command, ...rest] = argv;
  if (!command) throw new Error(usage);
  const args = options(rest);
  if (!args.store) throw new Error(usage);
  const store = openStore(args.store);
  if (command === 'inspect') {
    console.log(JSON.stringify(store.inspect(), null, 2));
    return 0;
  }
  if (command === 'record') {
    if (!args.event) throw new Error(usage);
    const { event, payload } = readEvent(args.event);
    const result = store.record(event, payload);
    console.log(JSON.stringify(result, null, 2));
    return result.action === 'apply' || result.action === 'duplicate' ? 0 : 3;
  }
  if (command === 'resolve') {
    if (!args.conflict || !args.choose || !args.actor || !args.reason) throw new Error(usage);
    const result = store.resolve({
      conflictId: args.conflict,
      choiceRevisionId: args.choose,
      actorId: args.actor,
      reason: args.reason,
    });
    console.log(JSON.stringify(result, null, 2));
    return result.ok ? 0 : 4;
  }
  throw new Error(usage);
}

try {
  process.exitCode = main(process.argv.slice(2));
} catch (error) {
  console.error(error.message);
  process.exitCode = 2;
}
