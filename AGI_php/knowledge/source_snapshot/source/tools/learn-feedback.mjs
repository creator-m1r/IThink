#!/usr/bin/env node
/** Кандидаты обучения по явным исправлениям из rita-experience.sqlite, с контролем на отложенном наборе. */
import fs from 'node:fs';
import path from 'node:path';
import { DatabaseSync } from 'node:sqlite';
import { fileURLToPath } from 'node:url';
import { createRita } from '../../Rita/js/rita.mjs';
import { normalize } from '../../Rita/js/rita-text.mjs';
import { loadSnapshot } from './eval.mjs';
import { evaluateBenchmark } from './benchmark.mjs';

function textKey(text) { return normalize(String(text ?? '')).replace(/[^a-zа-я0-9ø]+/g, ' ').replace(/\s+/g, ' ').trim(); }
export function reviewFeedbackRows(rows, rita) {
  const groups = new Map(), rejected = [], duplicates = [];
  for (const [index, row] of (rows ?? []).entries()) {
    if (Number(row.score) >= 0 || !String(row.correction ?? '').trim()) continue;
    const text = String(row.request ?? row.text ?? '').trim(), parsed = rita.parse(String(row.correction ?? row.expect ?? '').trim());
    if (!text) { rejected.push({ row: index, reason: 'пустой запрос' }); continue; }
    if (parsed.errors?.length || !parsed.commands?.length) { rejected.push({ row: index, reason: parsed.errors?.map((x) => x.message).join('; ') || 'пустой RCL' }); continue; }
    const expect = rita.format(parsed.commands), key = textKey(text), fp = expect.replace(/\s+/g, ' ').trim();
    const group = groups.get(key) ?? { text, variants: new Map() }, old = group.variants.get(fp);
    if (old) { old.count++; duplicates.push({ row: index, sameAs: old.first }); }
    else group.variants.set(fp, { first: index, count: 1, expect });
    groups.set(key, group);
  }
  const examples = [], conflicts = [];
  for (const group of groups.values()) {
    if (group.variants.size !== 1) conflicts.push({ text: group.text, variants: [...group.variants.values()].map((x) => x.expect) });
    else examples.push({ id: `feedback-${examples.length + 1}`, text: group.text, expect: group.variants.values().next().value.expect });
  }
  return { examples, rejected, duplicates, conflicts };
}

function withLearned(snapshot, learned) {
  const rita = createRita(snapshot, { learned: learned.learned ?? [], products: learned.products ?? [] });
  for (const x of learned.lexemes ?? []) rita.kb.addLexeme(x);
  return rita;
}

export function trainFeedback({ snapshot = loadSnapshot(), learned = {}, rows = [] } = {}) {
  const base = withLearned(snapshot, learned), candidates = reviewFeedbackRows(rows, base), before = evaluateBenchmark({ rita: base });
  if (!candidates.examples.length) return { ok: true, reason: 'нет пригодных исправлений', candidates, before, after: before, learned: null };
  const trial = withLearned(snapshot, learned), training = trial.learn(candidates.examples), after = evaluateBenchmark({ rita: trial });
  const passing = new Set(before.results.filter((x) => x.ok).map((x) => x.id));
  const regressions = after.results.filter((x) => passing.has(x.id) && !x.ok).map((x) => ({ id: x.id, failures: x.failures }));
  return { ok: regressions.length === 0, reason: regressions.length ? 'контрольный набор ухудшился — изменения не экспортированы' : null,
    candidates, training, before, after, regressions,
    learned: regressions.length ? null : { learned: trial.kb.learned(), lexemes: trial.kb.learnedLexemes(), products: trial.kb.learnedProducts() } };
}

function args(argv) { const o = { db: null, out: null, learned: null }; for (let i = 0; i < argv.length; i++) { if (argv[i] === '--db') o.db = argv[++i]; else if (argv[i] === '--out') o.out = argv[++i]; else if (argv[i] === '--learned') o.learned = argv[++i]; } return o; }
if (process.argv[1] === fileURLToPath(import.meta.url)) {
  const o = args(process.argv.slice(2));
  if (!o.db || !o.out) { console.error('Использование: node Rita/tools/learn-feedback.mjs --db <rita-experience.sqlite> --out <candidate.json> [--learned <current.json>]'); process.exit(2); }
  const db = new DatabaseSync(o.db, { readOnly: true }); let rows;
  try { rows = db.prepare('SELECT request, score, correction FROM ratings WHERE score < 0 AND correction IS NOT NULL ORDER BY id').all(); } finally { db.close(); }
  const learned = o.learned ? JSON.parse(fs.readFileSync(o.learned, 'utf8')) : {}, report = trainFeedback({ learned, rows });
  if (report.ok && report.learned) fs.writeFileSync(o.out, `${JSON.stringify(report.learned, null, 2)}\n`);
  console.log(JSON.stringify({ ok: report.ok, reason: report.reason ?? null, candidates: report.candidates.examples.length, rejected: report.candidates.rejected,
    duplicates: report.candidates.duplicates.length, conflicts: report.candidates.conflicts, before: `${report.before.passed}/${report.before.total}`,
    after: `${report.after.passed}/${report.after.total}`, regressions: report.regressions ?? [], exported: report.ok && report.learned ? o.out : null }, null, 2));
  if (!report.ok) process.exitCode = 1;
}
