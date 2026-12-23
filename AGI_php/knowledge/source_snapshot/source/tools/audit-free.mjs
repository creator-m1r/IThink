#!/usr/bin/env node
// Аудит знаний Риты бесплатными моделями из OpenCode (D-678m).
// Внешний аудитор не видит исходный код Риты: модель вызывается через `opencode run` в пустой папке, получает только
// утверждения из базы Риты (определение, род, связи, усвоенные факты) и отвечает по каждому «ДА» или «НЕТ — причина»,
// без рассуждений. Все вердикты пишутся в собственную базу аудитора (~/mir-audit/<аудитор>/audit.sqlite), база Риты
// открывается только на чтение. Работает непрерывно, пока нет файла stop; аудиторов можно запускать параллельно.
//
//   node Rita/tools/audit-free.mjs --auditor=deepseek     # OpenCode Go: opencode/deepseek-v4.1-flash-free
//   node Rita/tools/audit-free.mjs --auditor=router       # OpenRouter: openrouter/openrouter/free (Free Models Router)
//   node Rita/tools/audit-free.mjs --auditor=deepseek --stop      # остановить после текущего шага
//   node Rita/tools/audit-free.mjs --auditor=deepseek --report    # сколько проверено, последние «НЕТ»
// Ключи: --db=<база Риты> (по умолчанию база приложения), --model=<модель OpenCode>, --batch=8, --steps=0 (без конца).
import { DatabaseSync } from 'node:sqlite';
import { spawn } from 'node:child_process';
import { mkdirSync, existsSync, rmSync, writeFileSync, appendFileSync } from 'node:fs';
import { homedir } from 'node:os';
import { join } from 'node:path';

const AUDITORS = {
  deepseek: { model: 'opencode/deepseek-v4.1-flash-free', title: 'DeepSeek Free (OpenCode Go)' },
  router: { model: 'openrouter/openrouter/free', title: 'Free Models Router (OpenRouter)' },
};
const arg = (k, d = '') => { const a = process.argv.find(x => x === `--${k}` || x.startsWith(`--${k}=`)); return a ? (a.includes('=') ? a.slice(a.indexOf('=') + 1) : '1') : d; };
const name = arg('auditor', 'deepseek');
const aud = AUDITORS[name] || { model: arg('model'), title: name };
import { execFileSync } from 'node:child_process';
// DeepSeek через подписку OpenCode Go, если она подключена в OpenCode (провайдер opencode-go), иначе — бесплатная модель OpenCode.
function pickModel() {
  if (arg('model')) return arg('model');
  if (name !== 'deepseek') return aud.model;
  try {
    const list = execFileSync('opencode', ['models'], { encoding: 'utf8', timeout: 60000 }).split('\n');
    const go = list.find(m => /^opencode-go\/.*deepseek/i.test(m.trim()));
    if (go) return go.trim();
  } catch {}
  return aud.model;
}
const model = pickModel();
const home = join(homedir(), 'mir-audit', name);
const empty = join(home, 'sandbox');        // пустая папка: у модели нет доступа к исходникам Риты
mkdirSync(empty, { recursive: true });
// Все инструменты модели запрещены: ни чтения файлов, ни правок, ни оболочки, ни сети (как в слепом экзамене).
const deny = { edit: 'deny', bash: 'deny', webfetch: 'deny', websearch: 'deny', external_directory: 'deny', read: 'deny', glob: 'deny', grep: 'deny', list: 'deny', task: 'deny', todowrite: 'deny', skill: 'deny' };
writeFileSync(join(empty, 'opencode.json'), JSON.stringify({ $schema: 'https://opencode.ai/config.json', permission: deny, mcp: {}, instructions: [] }, null, 2));
const stopFile = join(home, 'stop');
const logFile = join(home, 'audit.log');
const ritaDb = arg('db', join(homedir(), 'Library/Application Support/RitaMI/brain.sqlite'));
const batch = Math.max(1, Number(arg('batch', '8')));
const steps = Number(arg('steps', '0'));

if (arg('stop')) { writeFileSync(stopFile, ''); console.log(`${aud.title}: остановится после текущего шага`); process.exit(0); }

const own = new DatabaseSync(join(home, 'audit.sqlite'));
own.exec(`CREATE TABLE IF NOT EXISTS audit (id INTEGER PRIMARY KEY, at TEXT, auditor TEXT, model TEXT, concept TEXT, name TEXT,
  kind TEXT, statement TEXT, verdict TEXT, reason TEXT, source TEXT);
  CREATE INDEX IF NOT EXISTS audit_concept ON audit(concept);
  CREATE TABLE IF NOT EXISTS state (k TEXT PRIMARY KEY, v TEXT);`);

if (arg('report')) {
  const t = own.prepare(`SELECT verdict, count(*) n FROM audit GROUP BY verdict`).all();
  console.log(aud.title, JSON.stringify(t));
  for (const r of own.prepare(`SELECT name, statement, reason FROM audit WHERE verdict = 'no' ORDER BY id DESC LIMIT 15`).all())
    console.log(`НЕТ · ${r.name}: ${r.statement}\n      ${r.reason}`);
  process.exit(0);
}

const rita = new DatabaseSync(ritaDb, { readOnly: true });
const log = (s) => { const line = `${new Date().toISOString().slice(0, 19)} ${s}`; console.log(line); appendFileSync(logFile, line + '\n'); };

// Связи: слова для отношений — для человека-читателя модели (аудитор видит текст, а не адреса).
const REL = { is_a: 'является видом', part_of: 'входит в состав', has_part: 'имеет часть', representative: 'представитель',
  has_prop: 'имеет свойство', has_quality: 'обладает качеством', used_for: 'служит для', located_in: 'находится в' };
const nameOf = (id) => {
  const r = rita.prepare(`SELECT trim(mods || ' ' || head) n FROM rita_concept WHERE id = ? OR id = 'obj:' || ? LIMIT 1`).get(id, id);
  return r ? r.n : String(id).replace(/^\w+:/, '').replace(/_/g, ' ');
};

// Следующее понятие: сначала усвоенное самой Ритой и перенесённое из источников (не картина мира), затем остальное;
// уже проверенные этим аудитором пропускаются.
function nextConcept() {
  const seen = new Set(own.prepare(`SELECT DISTINCT concept FROM audit`).all().map(r => r.concept));
  for (const where of [`c.source NOT LIKE 'world:%'`, `1`]) {
    const rows = rita.prepare(`SELECT c.id, trim(c.mods || ' ' || c.head) name, c.source FROM rita_concept c
      WHERE ${where} AND c.class = 'object' AND EXISTS (SELECT 1 FROM rita_essence e WHERE e.concept = c.id AND e.note_ru <> '')
      ORDER BY random() LIMIT 400`).all();
    const r = rows.find(x => !seen.has(x.id));
    if (r) return r;
  }
  return null;
}

function statements(c) {
  const out = [];
  for (const e of rita.prepare(`SELECT kind, rel, obj, note_ru FROM rita_essence WHERE concept = ? AND note_ru <> '' ORDER BY n LIMIT 6`).all(c.id))
    out.push({ kind: e.kind === 'essential' ? 'definition' : 'fact', text: e.note_ru, source: e.kind });
  const bare = c.id.replace(/^\w+:/, '');
  for (const l of rita.prepare(`SELECT from_id, rel, to_id FROM rita_link WHERE from_id IN (?, ?) LIMIT 6`).all(c.id, bare))
    out.push({ kind: 'link', text: `${c.name} — ${REL[l.rel] || l.rel} — ${nameOf(l.to_id)}`, source: 'rita_link' });
  return out.slice(0, batch);
}

// Один вопрос модели. Ответ — события JSON (текстовые части собираются); лимит бесплатной модели не завершает процесс,
// а крутит повторы — ловится в журнале ошибок, процесс снимается.
function ask(prompt) {
  return new Promise((res) => {
    const a = ['run', '--pure', '--print-logs', '--log-level', 'ERROR', '--format', 'json', '--dir', empty, '-m', model, prompt];
    const p = current = spawn('opencode', a, { cwd: empty, env: { ...process.env, OPENCODE_DISABLE_CLAUDE_CODE: '1', OPENCODE_DISABLE_AUTOUPDATE: '1' }, stdio: ['ignore', 'pipe', 'pipe'] });
    let so = '', se = '', quota = false;
    const kill = setTimeout(() => p.kill('SIGKILL'), 240000);
    p.stdout.on('data', d => { so += d; });
    p.stderr.on('data', d => { se += d; if (/usage limit|rate.?limit|429|quota/i.test(se)) { quota = true; p.kill('SIGKILL'); } });
    p.on('close', () => {
      clearTimeout(kill);
      let text = '';
      for (const ln of so.split('\n')) { try { const e = JSON.parse(ln); const t = e?.part?.text ?? (e.type === 'text' ? e.text : ''); if (typeof t === 'string') text += t + '\n'; } catch {} }
      res({ err: quota ? 'лимит модели' : se.trim().split('\n').slice(-1)[0] || '', out: text });
    });
  });
}

const PROMPT = (c, st) => `Ты проверяешь базу знаний. Не рассуждай. По каждому утверждению ответь строго одной строкой:
«N: ДА» — если утверждение верно, или «N: НЕТ — <короткая причина>» — если неверно, неточно или связь не та.
Других строк не пиши.
Понятие: ${c.name}
${st.map((s, i) => `${i + 1}. ${s.text}`).join('\n')}`;

let step = 0, pause = 30, current = null;
// --parent=<pid>: аудитор, запущенный приложением, живёт только пока живо приложение (закрыто, упало — выход и снятие opencode).
const parent = Number(arg('parent', '0'));
if (parent > 0) setInterval(() => {
  try { process.kill(parent, 0); } catch { try { current?.kill('SIGKILL'); } catch {} log('приложение закрыто — аудитор выходит'); process.exit(0); }
}, 3000).unref();
if (existsSync(stopFile)) rmSync(stopFile);
log(`${aud.title} (${model}) — старт; база Риты ${ritaDb}`);
while (!existsSync(stopFile) && (!steps || step < steps)) {
  const c = nextConcept();
  if (!c) { log('все понятия проверены'); break; }
  const st = statements(c);
  if (!st.length) { own.prepare(`INSERT INTO audit (at, auditor, model, concept, name, kind, verdict) VALUES (?,?,?,?,?,?,?)`).run(new Date().toISOString(), name, model, c.id, c.name, 'none', 'skip'); continue; }
  const r = await ask(PROMPT(c, st));
  const lines = r.out.split('\n').map(x => x.replace(/\x1b\[[0-9;]*m/g, '').trim());
  const got = new Map();
  for (const ln of lines) { const m = ln.match(/^\**(\d+)\**\s*[:.)]\s*\**(ДА|НЕТ)\**\s*[—–-]?\s*(.*)$/iu); if (m) got.set(Number(m[1]), [m[2].toUpperCase(), m[3]]); }
  if (!got.size) {
    log(`нет ответа (${c.name}): ${r.err || lines.slice(-2).join(' ')} — пауза ${pause} с`);
    await new Promise(z => setTimeout(z, pause * 1000)); pause = Math.min(1800, pause * 2); continue;
  }
  pause = 30; step++;
  const ins = own.prepare(`INSERT INTO audit (at, auditor, model, concept, name, kind, statement, verdict, reason, source) VALUES (?,?,?,?,?,?,?,?,?,?)`);
  let no = 0;
  st.forEach((s, i) => {
    const v = got.get(i + 1);
    const verdict = !v ? 'unknown' : v[0] === 'ДА' ? 'yes' : 'no';
    if (verdict === 'no') no++;
    ins.run(new Date().toISOString(), name, model, c.id, c.name, s.kind, s.text, verdict, v ? v[1] : '', `${c.source}/${s.source}`);
  });
  log(`${step}. ${c.name}: ${st.length} утв., НЕТ — ${no}`);
}
log(`${aud.title} — остановлен`);
