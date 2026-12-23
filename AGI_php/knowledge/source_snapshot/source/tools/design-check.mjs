#!/usr/bin/env node
// Проверка областей проектирования: node Rita/tools/design-check.mjs <область> … Решатель на PHP, разбор выпуска RCL — настоящим разборщиком.
import { spawnSync } from 'node:child_process';
import { parseRcl } from '../js/rita-rcl.mjs';
import { loadSnapshot } from './eval.mjs';
import { createRita } from '../js/rita.mjs';
import { createDesigner } from '../js/rita-designer.mjs';
import { snapshot, loadKb } from './build-kb.mjs';
import { useLibrary } from '../js/rita-library.mjs';
import * as libCore from '../../assets/js/cad/library/lib-core.mjs';
import { aiDocument } from '../../assets/js/cad/cad-ai-document.mjs';
import { kernelOperations } from '../../assets/js/cad/cad-doc.mjs';
import { dryRunPlan } from '../../src/brep/ai/llm.js';

const r = spawnSync('php', ['-d', 'memory_limit=1G', 'Rita/tools/design-check.php', ...process.argv.slice(2)], { encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off' } });
const line = (r.stdout || '').split('\n').find((l) => l.startsWith('RCL:'));
process.stdout.write((r.stdout || '').split('\n').filter((l) => !l.startsWith('RCL:')).join('\n') + (r.stderr || ''));
if (r.status !== 0 || !line) process.exit(r.status ?? 1);
// Выпуск каждого примера идёт настоящей дорогой редактора: разбор, компиляция, проигрывание ядром.
useLibrary(libCore);
const rita = createRita(loadSnapshot());
const designer = createDesigner(snapshot(loadKb()));
let bad = 0;
for (const { domain, rcl, given, values } of JSON.parse(line.slice(4))) {
  // Общий решатель должен дать то же, что эталон: сайт, компьютер и телефон считают им.
  const js = designer.solve(domain, given);
  const diff = Object.keys(values).find((k) => (typeof values[k] === 'number' ? Math.abs(values[k] - js.values[k]) > 1e-6 * Math.max(1, Math.abs(values[k])) : values[k] !== js.values[k])) ?? (js.rcl.join('\n') !== rcl.join('\n') ? 'rcl' : null);
  if (diff) { console.log(`${domain}: решатели разошлись на ${diff}: ${values[diff]} и ${js.values[diff]}`); bad++; continue; }
  const { commands, errors = [] } = parseRcl(rcl.join('\n'), rita.kb);
  const c = rita.compile(commands);
  const fail = errors.length ? 'разбор: ' + JSON.stringify(errors[0]) : c.errors?.length ? 'компиляция: ' + JSON.stringify(c.errors[0]) : null;
  if (fail) { console.log(`${domain}: ${fail}`); bad++; continue; }
  const k = kernelOperations(aiDocument(c.operations));
  const run = k.ok ? dryRunPlan(k.resolved) : { ok: false, error: k.error };
  if (!run.ok) { console.log(`${domain}: ядро: ${run.error}`); bad++; } else console.log(`${domain}: ядро построило, операций ${c.operations.length}`);
}
// Свойство-инвариант (П-37, E-60): больше нагрузка — не меньше размер; нарушение разбирают по цепочке расчёта.
const inv = spawnSync('php', ['-d', 'memory_limit=1G', 'Rita/tools/invariants.php', '--show', '--domain=' + process.argv.slice(2).join(',')], { encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off' } });
process.stdout.write(inv.stdout || '');
if (inv.status !== 0) bad++;
// Запас закреплённой конструкции по нагрузке (П-216, E-94): сведения, не ошибка — хрупкое решение разбирает человек.
const rob = spawnSync('php', ['-d', 'memory_limit=1G', 'Rita/tools/robust.php', '--show', '--domain=' + process.argv.slice(2).join(',')], { encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off' } });
process.stdout.write((rob.stdout || '').split('\n').map((l) => (l && !l.startsWith('Запас') ? 'предупреждение: хрупкое: ' + l : l)).join('\n'));
process.exit(bad ? 1 : 0);
