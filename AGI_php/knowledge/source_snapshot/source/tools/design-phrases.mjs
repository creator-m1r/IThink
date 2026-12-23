#!/usr/bin/env node
// Разговор → решатель (П-48, E-63): фраза человека → область и величины (createDesigner().understand). Набор фраз —
// Rita/tests/design-phrases/phrases.json (50 фраз, 12 областей, обычная речь: тонны в час, метры, кубометры).
//   node Rita/tools/design-phrases.mjs [--show] [--exam]   (--exam — отложенный набор exam.json: смотреть один раз, правила по нему не править)
import { readFileSync } from 'node:fs';
import { createDesigner } from '../js/rita-designer.mjs';
import { snapshot, loadKb } from './build-kb.mjs';

const show = process.argv.includes('--show');
const phrases = JSON.parse(readFileSync(new URL(`../tests/design-phrases/${process.argv.includes('--exam') ? 'exam' : 'phrases'}.json`, import.meta.url), 'utf8'));
const d = createDesigner(snapshot(loadKb()));
let dom = 0, full = 0, vars = 0, varsOk = 0;
for (const p of phrases) {
  const u = d.understand(p.text);
  const okDom = u?.domain === p.domain;
  const got = okDom ? u.given : {};
  const keys = Object.keys(p.given);
  const bad = keys.filter((k) => !(typeof p.given[k] === 'number' ? Math.abs(Number(got[k]) - p.given[k]) <= 1e-6 * Math.max(1, Math.abs(p.given[k])) : String(got[k]) === p.given[k]));
  dom += okDom; vars += keys.length; varsOk += keys.length - bad.length; full += okDom && !bad.length;
  if (show && (!okDom || bad.length)) console.log(`${okDom ? '  ' : '✗ '}${p.text}\n    область ${u?.domain ?? '—'}${bad.length ? '; не так: ' + bad.map((k) => `${k}=${got[k] ?? '—'} (ждали ${p.given[k]})`).join(', ') : ''}`);
}
const pc = (a, b) => Math.round(100 * a / b);
console.log(`Разговор → решатель: область ${dom} из ${phrases.length} (${pc(dom, phrases.length)} %), величины ${varsOk} из ${vars} (${pc(varsOk, vars)} %), фраза целиком ${full} из ${phrases.length} (${pc(full, phrases.length)} %)`);
