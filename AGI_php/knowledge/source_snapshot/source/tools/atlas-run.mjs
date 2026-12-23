#!/usr/bin/env node
/**
 * Рита учится по атласу чертежей (D-308r): лист, расшифрованный учителем (Rita/kb/atlas/<альбом>/pNN.json — что
 * видно на листе и признаки детали), Рита переводит своими навыками (Rita/kb/atlas/skills.json: признак → шаг) в шаги,
 * строит на ядре B-Rep, сверяет с ожидаемым (габарит) и пишет опыт: что построено, что нет и почему.
 *
 *   признаки листа ─► навыки ─► шаги RCL ─► Рита (planWithRita, без внешних моделей) ─► ядро ─► сверка ─► опыт
 *
 * Песочница: опыт пишется в свою базу (по умолчанию ~/mir-atlas/experience.sqlite), знания Риты не трогаются; сканы
 * листов лежат там же (~/mir-atlas/<альбом>/pNN.png), в git не попадают. Пробел — признак без навыка, шаг, который
 * Рита не поняла, или шаг, который не приняло ядро: копятся таблицей gaps и разбираются группами.
 *
 *   node Rita/tools/atlas-run.mjs [--album=gas] [--page=12] [--db=~/mir-atlas/experience.sqlite] [--quiet]
 */
import { readFileSync, readdirSync, mkdirSync } from 'node:fs';
import { DatabaseSync } from 'node:sqlite';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { createRita } from '../js/rita.mjs';
import { planWithRita } from '../js/rita-pipeline.mjs';
import { dryRunPlan, describeModel } from '../../src/brep/ai/llm.js';
import { kernelOperations } from '../../assets/js/cad/cad-doc.mjs';
import { aiDocument } from '../../assets/js/cad/cad-ai-document.mjs';
import { loadSnapshot } from './eval.mjs';

const here = path.dirname(fileURLToPath(import.meta.url));
const ATLAS = path.join(here, '..', 'kb', 'atlas');
const prepare = (ops) => { const k = kernelOperations(aiDocument(ops)); if (!k.ok) throw new Error(k.error); return k.resolved; };

/** Шаг навыка: {поле} — из признака, {name} — имя детали. Не хватает поля — null (пробел «нет данных»). */
export function stepOf(skill, feature, name) {
  let missing = null;
  const step = skill.step.replace(/\{(\w+)\}/g, (_, k) => {
    const v = k === 'name' ? name : feature[k];
    if (v === undefined || v === null) missing ??= k;
    return String(v);
  });
  return missing ? { step: null, missing } : { step };
}

/** Габарит сходится, если каждая сторона (по возрастанию) — в пределах 5 %. */
export function sizeMatch(got, want) {
  if (!want?.length || !got?.length) return null;
  const a = [...got].sort((x, y) => x - y), b = [...want].sort((x, y) => x - y);
  return a.every((v, i) => Math.abs(v - b[i]) <= Math.max(1, b[i] * 0.05));
}

/** Одна деталь листа → попытка: { steps: [{feature, step, status, reason}], size, volume, sizeOk, score, gaps }. */
export async function tryDrawing(d, { rita, skills }) {
  const steps = [], gaps = [];
  for (const f of d.features) {
    const s = skills[f.kind];
    if (!s) { steps.push({ feature: f.kind, step: null, status: 'no_skill' }); gaps.push({ kind: 'no_skill', feature: f.kind, reason: 'нет навыка' }); continue; }
    const { step, missing } = stepOf(s, f, d.name);
    if (!step) { steps.push({ feature: f.kind, step: null, status: 'no_data', reason: missing }); gaps.push({ kind: 'no_data', feature: f.kind, reason: `нет поля ${missing}` }); continue; }
    steps.push({ feature: f.kind, step, status: 'planned' });
  }
  // Шаг за шагом, как человек у станка: каждый шаг строится поверх принятых; не вышло — пробел с причиной, шаг
  // снимается, работа идёт дальше.
  const done = [];
  let model = null;
  for (const s of steps.filter((x) => x.step)) {
    try {
      const r = await planWithRita([...done, s.step].join('\n'), null, { rita, prepare });
      const why = (r.rita.steps ?? []).map((x) => x.reason).filter(Boolean).join('; ');
      const run = dryRunPlan(prepare(r.operations));
      if (!run.ok || why) { s.status = 'kernel'; s.reason = why || String(run.error ?? 'ядро не построило'); continue; }
      s.status = 'built'; done.push(s.step); model = describeModel(run.model);
    } catch (e) {
      s.status = e.rita ? 'not_understood' : 'error'; s.reason = String(e.message).split('\n')[0];
    }
  }
  for (const s of steps) if (s.step && s.status !== 'built') gaps.push({ kind: s.status, feature: s.feature, reason: s.reason ?? s.status });
  const built = steps.filter((s) => s.status === 'built').length;
  const sizeOk = model ? sizeMatch(model.size, d.expect?.size) : null;
  const score = Math.round(100 * (built / Math.max(1, steps.length)) * (sizeOk === false ? 0.7 : 1)) / 100;
  return { steps, size: model?.size ?? null, volume: model?.volume ?? null, sizeOk, score, gaps };
}

export function openExperience(file) {
  mkdirSync(path.dirname(file), { recursive: true });
  const db = new DatabaseSync(file);
  db.exec(`CREATE TABLE IF NOT EXISTS tries (id INTEGER PRIMARY KEY, at TEXT, album TEXT, page INTEGER, drawing TEXT, title TEXT,
             steps TEXT, size TEXT, volume REAL, size_ok INTEGER, score REAL, skills TEXT);
           CREATE TABLE IF NOT EXISTS gaps (album TEXT, drawing TEXT, kind TEXT, feature TEXT, reason TEXT, seen INTEGER, last TEXT,
             PRIMARY KEY (album, drawing, kind, feature, reason));`);
  return db;
}

async function main() {
  const o = Object.fromEntries(process.argv.slice(2).map((a) => a.replace(/^--/, '').split('=')).map(([k, v]) => [k, v ?? true]));
  const album = o.album ?? 'gas';
  const dbFile = String(o.db ?? path.join(os.homedir(), 'mir-atlas', 'experience.sqlite')).replace(/^~/, os.homedir());
  const skills = JSON.parse(readFileSync(path.join(ATLAS, 'skills.json'), 'utf8')).skills;
  const skillsVer = Object.keys(skills).sort().join(',');
  const pages = readdirSync(path.join(ATLAS, album)).filter((f) => /^p\d+\.json$/.test(f)).filter((f) => !o.page || f === `p${o.page}.json`);
  const rita = createRita(loadSnapshot());
  const db = openExperience(dbFile);
  const at = new Date().toISOString();
  const addTry = db.prepare('INSERT INTO tries (at, album, page, drawing, title, steps, size, volume, size_ok, score, skills) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
  const addGap = db.prepare(`INSERT INTO gaps (album, drawing, kind, feature, reason, seen, last) VALUES (?, ?, ?, ?, ?, 1, ?)
                             ON CONFLICT (album, drawing, kind, feature, reason) DO UPDATE SET seen = seen + 1, last = excluded.last`);
  let n = 0, sum = 0;
  for (const f of pages) {
    const sheet = JSON.parse(readFileSync(path.join(ATLAS, album, f), 'utf8'));
    for (const d of sheet.drawings) {
      const t = await tryDrawing(d, { rita, skills });
      addTry.run(at, album, sheet.page, d.id, d.title, JSON.stringify(t.steps), JSON.stringify(t.size), t.volume, t.sizeOk === null ? null : Number(t.sizeOk), t.score, skillsVer);
      for (const g of t.gaps) addGap.run(album, d.id, g.kind, g.feature, g.reason.slice(0, 300), at);
      n++; sum += t.score;
      if (!o.quiet) {
        console.log(`${t.score >= 1 ? '✓' : t.score > 0 ? '◐' : '✗'} стр. ${sheet.page} ${d.id} ${d.title}: счёт ${t.score}${t.size ? `, габарит ${t.size.map((x) => Math.round(x)).join('×')}${t.sizeOk === false ? ' (не сходится)' : ''}` : ''}`);
        for (const g of t.gaps) console.log(`    пробел ${g.kind} ${g.feature}: ${g.reason.slice(0, 140)}`);
      }
    }
  }
  console.log(`Итог: деталей ${n}, средний счёт ${n ? Math.round(100 * sum / n) / 100 : 0}; опыт — ${dbFile}`);
  const top = db.prepare('SELECT kind, feature, COUNT(*) AS drawings FROM gaps WHERE album = ? AND last = ? GROUP BY kind, feature ORDER BY drawings DESC LIMIT 10').all(album, at);
  if (top.length) console.log('Чего не хватает (по числу деталей): ' + top.map((g) => `${g.feature} (${g.kind}) — ${g.drawings}`).join('; '));
}

if (process.argv[1] === fileURLToPath(import.meta.url)) await main();
