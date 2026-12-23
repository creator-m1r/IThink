#!/usr/bin/env node
/**
 * Точность Риты на примерах базы (rita_example): каждая фраза разбирается, команды сравниваются с ожидаемыми.
 *   node Rita/tools/eval.mjs            — сводка и расхождения
 *   node Rita/tools/eval.mjs kb-cyl-03  — один пример с ходом разбора
 */
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { createKb } from '../../Rita/js/rita-kb.mjs';
import { sortText } from '../../Rita/js/rita-sort.mjs';
import { parseRcl, sameCommands, formatCommands } from '../../Rita/js/rita-rcl.mjs';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..', '..');
export function loadSnapshot(file = path.join(ROOT, 'Rita', 'snapshot', 'kb.json')) { return JSON.parse(fs.readFileSync(file, 'utf8')); }

/** Прогон примеров → { total, ok, fails: [{ id, text, got, want, diff }] }. */
export function evaluateExamples(kb, examples = kb.tables.example) {
  const fails = [];
  for (const ex of examples) {
    const got = sortText(ex.text, kb).commands;
    const want = parseRcl(ex.expect.split(' ; ').join('\n'), kb);
    if (want.errors.length) { fails.push({ id: ex.id, text: ex.text, got: formatCommands(got, kb), want: ex.expect, diff: want.errors.map((e) => e.message) }); continue; }
    const cmp = sameCommands(got, want.commands, kb);
    if (!cmp.ok) fails.push({ id: ex.id, text: ex.text, got: formatCommands(got, kb), want: ex.expect, diff: cmp.diff });
  }
  return { total: examples.length, ok: examples.length - fails.length, fails };
}

if (process.argv[1] === fileURLToPath(import.meta.url)) {
  const kb = createKb(loadSnapshot());
  const one = process.argv[2];
  if (one) {
    const ex = kb.tables.example.find((e) => e.id === one) ?? { text: one, expect: '' };
    const r = sortText(ex.text, kb, { trace: true });
    console.log(JSON.stringify(r.clauses, null, 1).slice(0, 12000));
    console.log('—', formatCommands(r.commands, kb), '\nожидалось:', ex.expect, '\nнепонятые:', r.unknown, 'числа:', r.unusedValues);
  } else {
    const r = evaluateExamples(kb);
    for (const f of r.fails) console.log(`✗ ${f.id}: ${f.text.replace(/\n/g, ' / ')}\n    получено: ${f.got.replace(/\n/g, ' ; ') || '—'}\n    ожидалось: ${f.want}\n    ${f.diff.join('; ')}`);
    console.log(`Рита: ${r.ok} из ${r.total} примеров (${Math.round((r.ok / r.total) * 100)} %)`);
  }
}
