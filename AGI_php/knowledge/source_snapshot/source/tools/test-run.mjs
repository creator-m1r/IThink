#!/usr/bin/env node
// Прогон тестов Риты с карантином (Rita/docs/DOUBTS.md, раздел «Карантин», D-279r): падение или зависание теста не
// останавливает прогон и работу — тест уходит в карантин (Rita/tests/quarantine.json: имя, файл, причина, дата), следующие
// прогоны его пропускают, а агент разбирает карантин отдельно: исправляет, дописывает правило, возвращает.
//   node Rita/tools/test-run.mjs [файлы…] [--timeout=600000] [--strict]   прогон; новые падения — в карантин
//   node Rita/tools/test-run.mjs --recheck                                 гонять только карантинные; прошедшие — вернуть
//   node Rita/tools/test-run.mjs --list | --groups | --restore="имя теста"   (группы — разбор накопленного одним проходом)
// --strict — код выхода 1, если что-то ушло в карантин (для приёмки); без него — 0, если вне карантина всё прошло.
import { spawnSync } from 'node:child_process';
import { existsSync, readFileSync, writeFileSync, readdirSync } from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const here = path.dirname(fileURLToPath(import.meta.url));
const repo = path.resolve(here, '../..');
const Q = path.join(repo, 'Rita/tests/quarantine.json');
const args = process.argv.slice(2);
const opt = (k) => { const a = args.find((x) => x.startsWith(`--${k}`)); return a === undefined ? undefined : (a.includes('=') ? a.slice(a.indexOf('=') + 1) : true); };
const load = () => (existsSync(Q) ? JSON.parse(readFileSync(Q, 'utf8')) : []);
const save = (q) => writeFileSync(Q, JSON.stringify(q, null, 1) + '\n');
const esc = (s) => s.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
const today = new Date().toISOString().slice(0, 10);
// Группа падения: вид причины без конкретных значений — по группе пишется один набор правил.
const groupOf = (why) => why.replace(/'[^']*'|"[^"]*"|«[^»]*»/g, '…').replace(/\d+(\.\d+)?/g, 'N').slice(0, 100);

let q = load();
if (opt('groups')) { const g = {}; for (const t of q) (g[t.group || groupOf(t.why)] ||= []).push(t.name); for (const [k, v] of Object.entries(g).sort((a, b) => b[1].length - a[1].length)) console.log(`${v.length}  ${k}\n     ${v.slice(0, 6).join('; ')}`); process.exit(0); }
if (opt('list')) { for (const t of q) console.log(`${t.at} ${t.name} [${t.file}] — ${t.why}`); console.log(`в карантине: ${q.length}`); process.exit(0); }
if (opt('restore')) { const n = String(opt('restore')); save(q.filter((t) => t.name !== n)); console.log(`возвращён: ${n}`); process.exit(0); }

const files = args.filter((a) => !a.startsWith('--'));
const all = files.length ? files : readdirSync(path.join(repo, 'Rita/tests')).filter((f) => f.endsWith('.test.mjs')).map((f) => `Rita/tests/${f}`);
const recheck = Boolean(opt('recheck'));
const nodeArgs = ['--test', '--test-concurrency=3', `--test-timeout=${opt('timeout') || 600000}`];
if (recheck) {
  if (!q.length) { console.log('карантин пуст'); process.exit(0); }
  nodeArgs.push(`--test-name-pattern=^(${q.map((t) => esc(t.name)).join('|')})$`);
} else for (const t of q) nodeArgs.push(`--test-skip-pattern=^${esc(t.name)}$`);
const run = spawnSync('node', [...nodeArgs, ...(recheck ? [...new Set(q.map((t) => t.file))] : all)], { cwd: repo, encoding: 'utf8', maxBuffer: 1 << 28 });
const out = (run.stdout || '') + (run.stderr || '');

// Падения: блок «failing tests:» — «✖ имя (мс)» и первая строка причины под ним.
const failed = [];
const tail = out.split('\n✖ failing tests:')[1] || '';
let cur = null, file = '';
for (const line of tail.split('\n')) {
  const at = line.match(/^test at (\S+?):\d+:\d+/); if (at) { file = path.relative(repo, at[1].replace(/^file:\/\//, '')); continue; }
  const m = line.match(/^✖ (.+?) \(\d+(?:\.\d+)?ms\)$/); if (m) { cur = { name: m[1], file, why: '' }; failed.push(cur); continue; }
  if (cur && !cur.why && line.trim() && !/^\s+at /.test(line)) cur.why = line.trim().slice(0, 300);
}
const sum = (k) => Number((out.match(new RegExp(`ℹ ${k} (\\d+)`)) || [])[1] || 0);

if (recheck) {
  const still = new Set(failed.map((f) => f.name));
  const back = q.filter((t) => !still.has(t.name));
  save(q.filter((t) => still.has(t.name)));
  console.log(`проверено карантинных: ${q.length}; вернулись в работу: ${back.length}${back.length ? ' — ' + back.map((t) => t.name).join('; ') : ''}`);
  process.exit(0);
}
const known = new Set(q.map((t) => t.name));
const fresh = failed.filter((f) => !known.has(f.name));
for (const f of fresh) q.push({ name: f.name, file: f.file, why: /timed out|timeout/i.test(f.why) ? `зависание: ${f.why}` : f.why, group: groupOf(/timed out|timeout/i.test(f.why) ? 'зависание' : f.why), at: today, by: String(opt('by') || 'r') });
save(q);
console.log(`тестов ${sum('tests')}: прошло ${sum('pass')}, упало ${sum('fail')}, в карантине не запускались ${q.length - fresh.length}`);
for (const f of fresh) console.log(`  в карантин: ${f.name} [${f.file}] — ${f.why}`);
console.log(`в карантине всего: ${q.length} (node Rita/tools/test-run.mjs --list; разбор — --recheck)`);
process.exit(opt('strict') && fresh.length ? 1 : 0);
