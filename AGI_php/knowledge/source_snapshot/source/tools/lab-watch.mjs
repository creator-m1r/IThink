#!/usr/bin/env node
// Сторож лаборатории: ждёт, пока после уроков наберётся N ответов Риты с оценкой ниже порога (по умолчанию 3 ответа
// ниже 5), печатает их и выходит — так руководитель (Claude) просыпается и чинит логику мышления по свежим случаям.
// Уже показанные случаи помнятся в Rita/var/lab/watch.json.
//   node Rita/tools/lab-watch.mjs [--count=3] [--below=5]
import { readdirSync, readFileSync, writeFileSync, existsSync } from 'node:fs';
import path from 'node:path';

const arg = (k, d) => Number((process.argv.find((a) => a.startsWith(`--${k}=`)) || '').split('=')[1] || d);
const COUNT = arg('count', 3), BELOW = arg('below', 5);
const runs = path.join('Rita', 'var', 'lab', 'runs');
const stateFile = path.join('Rita', 'var', 'lab', 'watch.json');
let seen = {}; try { seen = JSON.parse(readFileSync(stateFile, 'utf8')); } catch {}

function fresh() {
  const out = [];
  for (const f of readdirSync(runs).filter((x) => x.endsWith('.jsonl'))) {
    const lines = readFileSync(path.join(runs, f), 'utf8').split('\n').filter(Boolean);
    const from = seen[f] ?? lines.length;   // при первом запуске — только новые с этого момента
    seen[f] ??= lines.length;
    for (let i = from; i < lines.length; i++) {
      let r; try { r = JSON.parse(lines[i]); } catch { continue; }
      if (r.kind === 'повтор' && typeof r.score === 'number' && r.score < BELOW) {
        let lesson = null; try { const p = JSON.parse(lines[i - 1]); if (p.kind === 'урок') lesson = p; } catch {}
        out.push({ file: f, line: i, q: r.q, a: r.a, score: r.score, lesson: lesson?.q, onLesson: lesson?.a });
      }
    }
  }
  return out;
}

writeFileSync(stateFile, JSON.stringify(seen));
let found = [];
while (found.length < COUNT) {
  await new Promise((r) => setTimeout(r, 30000));
  found = found.concat(fresh().filter((x) => !found.some((y) => y.file === x.file && y.line === x.line)));
}
for (const f of readdirSync(runs).filter((x) => x.endsWith('.jsonl'))) seen[f] = readFileSync(path.join(runs, f), 'utf8').split('\n').filter(Boolean).length;
writeFileSync(stateFile, JSON.stringify(seen));
console.log(`После уроков — ${found.length} ответов ниже ${BELOW}:`);
for (const x of found) console.log(`\nУРОК: ${x.lesson}\n  Рита на урок: ${x.onLesson}\nВОПРОС: ${x.q}\n  Рита: ${x.a} | ${x.score}/10`);
