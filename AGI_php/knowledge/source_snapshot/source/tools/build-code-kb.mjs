#!/usr/bin/env node
/** Детерминированный снимок SQL-базы знаний RCX; --check проверяет актуальность. */
import { DatabaseSync } from 'node:sqlite';
import { createHash } from 'node:crypto';
import { readdirSync, readFileSync, writeFileSync } from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const dir = path.join(root, 'rita/kb-code');
const output = path.join(root, 'Rita/snapshot/code-kb.json');
export const TABLES = Object.freeze({ meta: 'k', kind: 'kind, sub', error: 'code', rel: 'code', mod: 'name', pattern: 'name', word: 'word_ru, words_en', member_map: 'owner_type, name, lang', style: 'profile, scope, vis', example: 'id', card: 'version, lang', target: 'lang', target_feature: 'lang, feature', cpp_profile: 'version', cpp_version: 'version, feature', reserved: 'lang, word', type_map: 'type, lang', builtin_type: 'name', builtin_fn: 'name', builtin_member: 'owner_type, name', runtime: 'lang, name, version, part', arch: 'id', algo: 'id', phrase: 'id', std: 'id', std_rule: 'id', doc_type: 'id', model_rule: 'id' });

export function buildSnapshot() {
  const db = new DatabaseSync(':memory:');
  try {
    for (const file of readdirSync(dir).filter((f) => f.endsWith('.sql')).sort()) {
      try { db.exec(readFileSync(path.join(dir, file), 'utf8')); }
      catch (error) { throw new Error(`${file}: ${error.message}`); }
    }
    const tables = {};
    for (const [name, order] of Object.entries(TABLES)) tables[name] = db.prepare(`SELECT * FROM rcx_${name} ORDER BY ${order}`).all().map((row) => ({ ...row }));
    const version = createHash('sha256').update(JSON.stringify(tables)).digest('hex').slice(0, 12);
    return { format: 'rcx-kb/1', version, tables };
  } finally { db.close(); }
}

if (process.argv[1] === fileURLToPath(import.meta.url)) {
  const text = JSON.stringify(buildSnapshot()) + '\n';
  if (Buffer.byteLength(text) > 300 * 1024) throw new Error('Снимок RCX превышает 300 КБ');
  if (process.argv.includes('--check')) {
    if (readFileSync(output, 'utf8') !== text) throw new Error('Снимок RCX устарел');
    console.log('Снимок RCX совпадает с SQL');
  } else {
    writeFileSync(output, text);
    console.log(`Снимок RCX: ${Buffer.byteLength(text)} байт`);
  }
}
