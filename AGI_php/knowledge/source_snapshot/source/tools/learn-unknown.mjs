/**
 * Рита — предложения обучения из журнала живого прогона.
 *
 *   node Rita/tools/learn-unknown.mjs <журнал.jsonl> [--min-p=0.4] [--min-count=1] [--apply]
 *
 * Читает незнакомые слова из журнала stress.mjs (строки «Незнакомые слова: …»), оценивает их смысл слоем
 * rita-guess и печатает ранжированные предложения «слово → понятие (вероятность)». Ничего не меняет без --apply;
 * знанием слово становится только после проверки человеком (строки в Rita/kb/20-lexicon.sql или cad_rita_teach).
 */
import fs from 'node:fs';
import { createRita } from '../../Rita/js/rita.mjs';
import { loadSnapshot } from './eval.mjs';
import { proposalsFromUnknown } from '../../Rita/js/rita-guess.mjs';

const arg = (k, d) => { const a = process.argv.slice(2).find((x) => x.startsWith(`--${k}=`)); return a ? a.split('=').slice(1).join('=') : d; };
const file = process.argv.slice(2).find((x) => !x.startsWith('--'));
if (!file || !fs.existsSync(file)) { console.error('Нужен файл журнала: node Rita/tools/learn-unknown.mjs <журнал.jsonl> [--min-p=0.4]'); process.exit(2); }
const minP = Number(arg('min-p', 0.4));
const minCount = Number(arg('min-count', 1));
const kb = createRita(loadSnapshot()).kb;

const words = [];
for (const line of fs.readFileSync(file, 'utf8').split('\n')) {
  if (!line.trim()) continue;
  let d; try { d = JSON.parse(line); } catch { continue; }
  for (const item of d.unclear ?? []) for (const why of item?.why ?? []) {
    const m = String(why).match(/Незнакомые слова:\s*([^.]+)/);
    if (m) for (const w of m[1].split(',')) { const t = w.trim(); if (t) words.push(t); }
  }
}
const props = proposalsFromUnknown(words, { kb, minP, minCount });
console.log(`Незнакомых слов: ${words.length}; предложений: ${props.length} (порог p≥${minP}).`);
for (const p of props) console.log(`${p.count}× ${p.word} → «${p.concept}» (${Math.round(p.p * 100)}%) — ${p.reason}`);
if (props.length && arg('apply', '') !== '') console.log('--apply: проверь вручную и добавь строки в Rita/kb/20-lexicon.sql (не автообучение).');
