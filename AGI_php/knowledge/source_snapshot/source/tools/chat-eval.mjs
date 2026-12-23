#!/usr/bin/env node
// Мерило живого разговора (П-83): верно / честное незнание / не по теме. Решения — по части dev, exam — один раз в конце.
//   node Rita/tools/chat-eval.mjs [--part=dev|exam] [--show]
import { spawnSync } from 'node:child_process';
import { mkdtempSync, readFileSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';

const arg = (k, d) => process.argv.find((x) => x.startsWith(`--${k}=`))?.slice(k.length + 3) ?? d;
const part = arg('part', 'dev'); const show = process.argv.includes('--show');
const honest = /не знаю|не поняла|пока нет|не умею|не могу|своего мнения|нет ответа|не вижу/i;
const metaOk = /прошл|мой ответ|ответила|не так понял|неверно понял|спроси|уточни|ошиб/i;
const canned = /Похоже, ты спрашиваешь|Интересно, не знала|Ты — мой собеседник|Цель:|Как поняла:/;
const dir = mkdtempSync(join(tmpdir(), 'rita-chat-eval-'));
const say = (text, session) => {
  const r = spawnSync('php', ['-d', 'memory_limit=3G', 'Rita/tools/rita-chat.php', '--live', `--db=${join(dir, 'b.sqlite')}`, `--session=${session}`, text],
    { encoding: 'utf8', timeout: 120000, env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: join(dir, 'mem') } });
  return (r.stdout || '').trim().replace(/^Рита:\s*/, '');
};
const items = JSON.parse(readFileSync('Rita/exam/chat-eval.json', 'utf8')).items.filter((i) => i.part === part);
const tally = { верно: 0, честно: 0, 'не по теме': 0 }; let cannedN = 0; const byKind = {};
items.forEach((it, n) => {
  const s = `e${n}`;
  for (const q of it.setup ?? []) say(q, s);
  const a = say(it.q, s);
  const r = it.ok ? (new RegExp(it.ok, 'i').test(a) ? 'верно' : (honest.test(a) && a.length < 160 ? 'честно' : 'не по теме'))
    : it.meta ? (metaOk.test(a) ? 'верно' : honest.test(a) && a.length < 160 ? 'честно' : 'не по теме')
    : (honest.test(a) && a.length < 160 ? 'верно' : 'не по теме');
  tally[r]++; if (canned.test(a)) cannedN++;
  (byKind[it.kind] ??= { верно: 0, всего: 0 }).всего++; if (r === 'верно') byKind[it.kind].верно++;
  if (show && r !== 'верно') console.log(`[${r}] ${it.kind}: ${it.q}\n    → ${a.slice(0, 170).replace(/\n/g, ' ')}`);
});
rmSync(dir, { recursive: true, force: true });
const all = items.length;
console.log(`Разговор (${part}): верно ${tally.верно} из ${all} (${Math.round(tally.верно / all * 100)} %), честно ${tally.честно}, не по теме ${tally['не по теме']}, заготовок ${cannedN}`);
console.log(Object.entries(byKind).map(([k, v]) => `${k} ${v.верно}/${v.всего}`).join(', '));
