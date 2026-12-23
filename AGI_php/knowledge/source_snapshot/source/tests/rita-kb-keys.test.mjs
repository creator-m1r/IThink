// Ключи строк ветвлений в базе знаний (Rita/kb/*.sql): строка rita_branch — (tbl, version, n). Два файла с одним ключом и
// разными условиями молча затирают друг друга при развёртывании (REPLACE): так «Что есть у табурета?» ответило «не поняла»,
// когда scale_facts занял номер has_part_uncertain. Тест ловит такие совпадения без развёртывания базы.
// Запуск: node --test Rita/tests/rita-kb-keys.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { readdirSync, readFileSync } from 'node:fs';
import path from 'node:path';

const KB = 'Rita/kb';

/** Кортежи VALUES (...), (...) одного оператора: поля — строки без кавычек или NULL. */
function tuples(sql) {
  const out = [];
  let cur = null, field = '', inStr = false, depth = 0;
  for (let i = 0; i < sql.length; i++) {
    const ch = sql[i];
    if (inStr) {
      if (ch === "'" && sql[i + 1] === "'") { field += "'"; i++; } else if (ch === "'") inStr = false; else field += ch;
      continue;
    }
    if (ch === '-' && sql[i + 1] === '-') { const e = sql.indexOf('\n', i); i = e < 0 ? sql.length : e; continue; }
    if (ch === "'") { inStr = true; continue; }
    if (ch === '(') { if (depth++ === 0) { cur = []; field = ''; } continue; }
    if (ch === ')') { if (--depth === 0) { cur.push(field.trim()); out.push(cur); cur = null; } continue; }
    if (ch === ',' && depth === 1) { cur.push(field.trim()); field = ''; continue; }
    if (ch === ';' && depth === 0) break;
    if (depth >= 1) field += ch;
  }
  return out;
}

function branchRows() {
  const rows = [];
  for (const f of readdirSync(KB).filter((x) => x.endsWith('.sql')).sort()) {
    const text = readFileSync(path.join(KB, f), 'utf8');
    const re = /INTO rita_branch\s*\(tbl, version, n, cond[^)]*\)\s*VALUES/g;
    let m;
    while ((m = re.exec(text))) {
      for (const t of tuples(text.slice(m.index + m[0].length))) rows.push({ file: f, key: `${t[0]}@${t[1]}#${t[2]}`, cond: t[3] });
    }
  }
  return rows;
}

test('строки ветвлений базы знаний: один ключ — одно условие', () => {
  const rows = branchRows();
  assert.ok(rows.length > 500, `разобрано строк: ${rows.length}`);
  const byKey = new Map();
  for (const r of rows) byKey.set(r.key, [...(byKey.get(r.key) ?? []), r]);
  const clash = [...byKey.entries()]
    .filter(([, rs]) => new Set(rs.map((r) => r.cond)).size > 1)
    .map(([k, rs]) => `${k}: ${rs.map((r) => `${r.file} «${r.cond}»`).join(' / ')}`);
  assert.deepEqual(clash, []);
});
