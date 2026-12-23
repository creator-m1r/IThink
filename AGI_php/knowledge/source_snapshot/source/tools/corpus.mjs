/**
 * Рита — сборка качественного корпуса из журналов живого прогона (stress.mjs).
 *
 *   node Rita/tools/corpus.mjs <журнал.jsonl ...> [--out=corpus.json] [--max-dropped=0]
 *
 * Отбирает запросы, которые ядро ПОСТРОИЛО без снятых шагов (дедуп по запросу) → корпус для регрессии/обучения;
 * сводит частые незнакомые слова, причины снятия и предложения обучения (rita-guess). Ничего не пишет в базу
 * знаний: только файл-корпус и сводку — правки словаря/весов проверяет человек.
 */
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { createRita } from '../../Rita/js/rita.mjs';
import { loadSnapshot } from './eval.mjs';
import { proposalsFromUnknown } from '../../Rita/js/rita-guess.mjs';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..', '..');
const norm = (s) => String(s ?? '').toLowerCase().replace(/\s+/g, ' ').trim();
const builtRcl = (rec) => (rec.steps ?? []).filter((s) => s.status === 'built' && s.rcl).map((s) => s.rcl).join('\n');
const count = (arr) => [...arr.reduce((m, k) => m.set(k, (m.get(k) ?? 0) + 1), new Map())].sort((a, b) => b[1] - a[1]);

/** Построенные ядром записи без снятых шагов (дедуп по нормализованному запросу). */
export function selectBuilt(entries, { maxDropped = 0 } = {}) {
  const seen = new Set(); const out = [];
  for (const r of entries ?? []) {
    if (!r?.request || !(r.ok && r.solids > 0)) continue;
    const steps = r.steps ?? [];
    if (steps.filter((s) => s.status === 'dropped').length > maxDropped) continue;
    const rcl = builtRcl(r);
    if (!rcl) continue;
    const key = norm(r.request);
    if (seen.has(key)) continue;
    seen.add(key);
    out.push({ request: r.request, mode: r.mode ?? null, solids: r.solids ?? 0, steps: steps.length, rcl });
  }
  return out;
}

/** Сводка журналов: построено/не удалось, частые незнакомые, причины снятия, предложения обучения, размер корпуса. */
export function summarizeCorpus(entries, { kb = null, maxDropped = 0 } = {}) {
  const recs = entries ?? [];
  const unknown = recs.flatMap((r) => (r.misses ?? []).flatMap((m) => m.unknown ?? []));
  const dropReasons = recs.flatMap((r) => (r.steps ?? []).filter((s) => s.reason).map((s) => String(s.reason).replace(/\d+(\.\d+)?/g, '#')));
  const corpus = selectBuilt(recs, { maxDropped });
  return {
    requests: recs.length,
    built: recs.filter((r) => r.ok && r.solids > 0).length,
    failed: recs.filter((r) => !r.ok).length,
    own: recs.filter((r) => r.mode === 'rita').length,
    dropped: recs.flatMap((r) => r.steps ?? []).filter((s) => s.status === 'dropped').length,
    unknownTop: count(unknown).slice(0, 40),
    dropReasons: count(dropReasons).slice(0, 15),
    proposals: kb ? proposalsFromUnknown(unknown, { kb, minP: 0.4 }) : [],
    corpus: corpus.length,
  };
}

/**
 * Пересобирает RCL записи на настоящем ядре — воспроизводимость корпуса. env: { rita, prepare, dryRun }.
 * Возвращает запись с verified/bodies/error. Только verified-записи считаются качественными (--verify).
 */
export function verifyItem(item, { rita, prepare, dryRun } = {}) {
  if (!item?.rcl) return { ...item, verified: false, error: 'нет RCL' };
  let cmds;
  try { cmds = rita.parse(item.rcl).commands; } catch (err) { return { ...item, verified: false, error: String(err?.message ?? err).slice(0, 200) }; }
  const comp = rita.compile(cmds);
  if (comp.errors?.length) return { ...item, verified: false, error: comp.errors.map((e) => e.message).join('; ').slice(0, 200) };
  try {
    const run = dryRun(prepare(comp.operations));
    return { ...item, verified: !!run.ok, bodies: run.model?.solids?.size ?? null, ...(run.ok ? {} : { error: String(run.error).slice(0, 200) }) };
  } catch (err) { return { ...item, verified: false, error: String(err?.message ?? err).slice(0, 200) }; }
}

/** Читает записи из журналов (пропускает строки сводки). */
export function readJournals(files) {
  const recs = [];
  for (const f of files ?? []) {
    for (const line of fs.readFileSync(f, 'utf8').split('\n')) {
      if (!line.trim()) continue;
      let d; try { d = JSON.parse(line); } catch { continue; }
      if (d?.request) recs.push(d);
    }
  }
  return recs;
}

if (process.argv[1] === fileURLToPath(import.meta.url)) {
  const argv = process.argv.slice(2);
  const files = argv.filter((a) => !a.startsWith('--'));
  const opt = (k, d) => { const a = argv.find((x) => x.startsWith(`--${k}=`)); return a ? a.split('=').slice(1).join('=') : d; };
  if (!files.length) { console.error('Нужны журналы: node Rita/tools/corpus.mjs <журнал.jsonl ...> [--out=corpus.json] [--max-dropped=0]'); process.exit(2); }
  const maxDropped = Number(opt('max-dropped', 0));
  const verify = argv.includes('--verify');
  const recs = readJournals(files);
  const rita = createRita(loadSnapshot());
  const sum = summarizeCorpus(recs, { kb: rita.kb, maxDropped });
  sum.sources = files.length;
  let corpus = selectBuilt(recs, { maxDropped });
  if (verify) {
    const { kernelOperations } = await import('../../assets/js/cad/cad-doc.mjs');
    const { aiDocument } = await import('../../assets/js/cad/cad-ai-document.mjs');
    const { dryRunPlan } = await import('../../src/brep/ai/llm.js');
    const prepare = (ops) => { const k = kernelOperations(aiDocument(ops)); if (!k.ok) throw new Error(k.error); return k.resolved; };
    const checked = corpus.map((it) => verifyItem(it, { rita, prepare, dryRun: dryRunPlan }));
    sum.verified = checked.filter((x) => x.verified).length;
    sum.unverified = checked.filter((x) => !x.verified).map((x) => ({ request: x.request, error: x.error })).slice(0, 10);
    corpus = checked.filter((x) => x.verified).map(({ verified, bodies, error, ...rest }) => rest);
  }
  const out = opt('out', path.join(ROOT, 'storage', 'rita-stress', `corpus-${new Date().toISOString().replace(/[:.]/g, '-')}.json`));
  fs.writeFileSync(out, JSON.stringify({ format: 'rita-corpus/1', at: new Date().toISOString(), count: corpus.length, items: corpus }, null, 1));
  console.error(`корпус: ${corpus.length} качественных запросов${verify ? ` (проверено ядром)` : ''} → ${path.relative(ROOT, out)}`);
  console.log(JSON.stringify(sum, null, 1));
}
