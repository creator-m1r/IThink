#!/usr/bin/env node
/** Независимый контроль понимания Риты и проверки схемы ядром; набор не входит в обучающие примеры. */
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { createRita } from '../../Rita/js/rita.mjs';
import { kernelOperations } from '../../assets/js/cad/cad-doc.mjs';
import { aiDocument } from '../../assets/js/cad/cad-ai-document.mjs';
import { dryRunPlan } from '../../src/brep/ai/llm.js';
import { loadSnapshot } from './eval.mjs';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..', '..');
export const BENCH_FILE = path.join(ROOT, 'Rita', 'bench', 'held-out.json');
const close = (a, b) => Number.isFinite(Number(a)) && Math.abs(Number(a) - Number(b)) <= 1e-6;

export function evaluateCase(rita, item) {
  const failures = [], want = item.expect ?? {};
  if (want.question) {
    const q = rita.ask(item.text).find((x) => x.kind === want.question);
    if (!q) failures.push(`нет вопроса типа ${want.question}`);
    else if (want.subject && q.subject !== want.subject) failures.push(`вопрос о «${q.subject}», ожидалось «${want.subject}»`);
    return { id: item.id, text: item.text, ok: failures.length === 0, failures, product: null };
  }
  const p = rita.product(item.text);
  if (!p) return { id: item.id, text: item.text, ok: false, failures: ['изделие не распознано'], product: null };
  if (p.name !== want.product) failures.push(`изделие «${p.name}», ожидалось «${want.product}»`);
  for (const [key, value] of Object.entries(want.params ?? {})) if (!close(p.params?.[key], value)) failures.push(`${key}=${p.params?.[key] ?? '—'}, ожидалось ${value}`);
  for (const key of want.given ?? []) if (!p.given?.includes(key)) failures.push(`${key} получено не из запроса`);
  for (const option of want.options ?? []) if (!p.options?.includes(option)) failures.push(`не распознан модуль «${option}»`);
  const compiled = rita.compile(p.commands);
  if (compiled.errors?.length) failures.push(`перевод: ${compiled.errors.map((e) => e.message).join('; ')}`);
  else {
    const checked = kernelOperations(aiDocument(compiled.operations));
    if (!checked.ok) failures.push(`ядро: ${checked.error}`);
    else { const built = dryRunPlan(checked.resolved); if (!built.ok) failures.push(`B-Rep: ${built.error}`); }
  }
  return { id: item.id, text: item.text, ok: failures.length === 0, failures, product: p.name, params: p.params, given: p.given, options: p.options };
}

export function evaluateBenchmark({ rita = createRita(loadSnapshot()), cases = JSON.parse(fs.readFileSync(BENCH_FILE, 'utf8')) } = {}) {
  const results = cases.map((item) => evaluateCase(rita, item));
  return { total: results.length, passed: results.filter((x) => x.ok).length, failed: results.filter((x) => !x.ok).length, results };
}

if (process.argv[1] === fileURLToPath(import.meta.url)) {
  const report = evaluateBenchmark();
  if (process.argv.includes('--json')) console.log(JSON.stringify(report, null, 2));
  else { for (const r of report.results) console.log(`${r.ok ? '✓' : '✗'} ${r.id}${r.failures.length ? ` — ${r.failures.join('; ')}` : ''}`); console.log(`Контроль Риты: ${report.passed} из ${report.total}; отдельный набор, не обучающие примеры.`); }
  if (report.failed) process.exitCode = 1;
}
