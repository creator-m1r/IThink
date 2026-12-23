// Экзамен записанного Алисой (Rita/docs/26-ALICE-PROPOSALS.md, D-158): выборка непроверенных понятий Алисы —
//   1. Рита отвечает «Что такое X?» своим мышлением — знание работает (не «не знаю», не «не поняла»);
//   2. род — из долговременной памяти;
//   3. Алиса-экзаменатор отдельно, другим вопросом, подтверждает род и каждую связь («верно или неверно»).
// Не прошло — замечание во вкладке «Самоизученное» с причиной (статус «на проверку»); решение — за человеком или
// руководителем. Итог — Rita/var/lab/fill/exam.jsonl (каждое понятие) и exam.json (последний экзамен и ход оценок).
//
//   node Rita/tools/alice-exam.mjs [--n=30] [--model=alice] [--db=Rita/var/lab/brain.sqlite]
import { appendFileSync, existsSync, readFileSync, writeFileSync, mkdirSync } from 'node:fs';
import path from 'node:path';
import { fillHelper } from './fill-client.mjs';

const arg = (k, d) => { const a = process.argv.find((x) => x.startsWith(`--${k}=`)); return a ? a.slice(k.length + 3) : d; };
const MODEL = arg('model', 'alice');
const DB = arg('db', 'Rita/var/lab/brain.sqlite');
const N = Number(arg('n', 30));
const FILL = path.join(path.dirname(DB), 'fill');
const LIVE = path.join(FILL, 'live.jsonl');
const OLLAMA = process.env.OLLAMA_HOST || 'http://127.0.0.1:11434';
mkdirSync(FILL, { recursive: true });
const env = { ...process.env, RITA_MEMORY_DIR: process.env.RITA_MEMORY_DIR || path.join(path.dirname(DB), 'memory') };
const helper = fillHelper(DB, env);
const live = (who, text, kind = 'say', concept = 'экзамен') => appendFileSync(LIVE, JSON.stringify({ at: new Date().toISOString(), run: 'exam', concept, who, kind, text: String(text) }) + '\n');

/** Вопрос модели с повтором (Ollama занят — ждать). */
async function chat(system, user) {
  for (let i = 0; i < 6; i++) {
    try {
      const r = await fetch(`${OLLAMA}/api/chat`, { method: 'POST', signal: AbortSignal.timeout(300000), body: JSON.stringify({ model: MODEL, stream: false, options: { temperature: 0, num_ctx: 4096 },
        messages: [{ role: 'system', content: system }, { role: 'user', content: user }] }) }).then((x) => x.json());
      if (r.message?.content) return String(r.message.content).trim();
    } catch {}
    await new Promise((ok) => setTimeout(ok, 3000 * (i + 1)));
  }
  return '';
}

/**
 * Приговор утверждению с причиной (D-158): код и короткий комментарий.
 *   ВЕРНО — верно; СМЫСЛ — неверно по смыслу (род или связь ложные);
 *   СЛОВО — по смыслу верно, но слово написано или изменено неверно («лёда» вместо «льда»);
 *   ФОРМУЛИРОВКА — по смыслу верно, но оборот построен неверно (падеж, порядок, согласование).
 * СЛОВО и ФОРМУЛИРОВКА — запись остаётся как есть, но идёт на дорассмотрение; ошибка речи — в список правки речи.
 * → { code, comment } или null (ответ неясен)
 */
async function verdict(statement) {
  const a = await chat('Ты — экзаменатор русского языка и знаний. Отвечай строго в формате «КОД: комментарий». Коды: ВЕРНО, СМЫСЛ, СЛОВО, ФОРМУЛИРОВКА.',
    `Утверждение: «${statement}».\nВЕРНО — если по смыслу верно и написано грамотно.\nСМЫСЛ — если неверно по смыслу.\nСЛОВО — если по смыслу верно, но какое-то слово написано или изменено с ошибкой (укажи слово и как правильно).\nФОРМУЛИРОВКА — если по смыслу верно, но оборот построен неграмотно (укажи как правильно).\nОтвет:`);
  // Модель повторяет слово из образца («КОД: СЛОВО — …»): оно пропускается.
  const m = a.replace(/^\s*(код|ответ)\s*:\s*/iu, '').match(/^\s*«?(ВЕРНО|СМЫСЛ|СЛОВО|ФОРМУЛИРОВКА)»?\s*[:.—→-]?\s*(.*)$/isu);
  if (!m) return /^\s*верно/i.test(a) ? { code: 'ВЕРНО', comment: '' } : null;
  return { code: m[1].toUpperCase(), comment: m[2].replace(/\s+/g, ' ').slice(0, 200) };
}

/** Оценка грамотности ответа Риты: ОТЛИЧНО / ХОРОШО / ПЛОХО и ошибка с исправлением. */
async function grammar(text) {
  const a = await chat('Ты — учитель русского языка. Отвечай строго в формате «ОЦЕНКА: ошибка → как правильно».',
    `Оцени грамотность текста (правописание слов, падежи, согласование, построение предложений): «${text}».\nОТЛИЧНО — ошибок нет; ХОРОШО — мелкая шероховатость; ПЛОХО — есть ошибка.\nФормат: ОЦЕНКА: ошибка → как правильно (для ОТЛИЧНО — только слово ОТЛИЧНО).`);
  const m = a.replace(/^\s*оценка\s*:\s*/iu, '').match(/^\s*«?(ОТЛИЧНО|ХОРОШО|ПЛОХО)»?\s*[:.—→-]?\s*(.*)$/isu);
  return m ? { grade: m[1].toUpperCase(), note: m[2].replace(/\s+/g, ' ').slice(0, 240) } : null;
}

const examLog = path.join(FILL, 'exam.jsonl');
const examined = new Set(existsSync(examLog) ? readFileSync(examLog, 'utf8').split('\n').filter(Boolean).map((l) => { try { return JSON.parse(l).id; } catch { return null; } }) : []);
const set = await helper('examset', { limit: N, skip: [...examined] });
live('система', `Экзамен: ${set.length} понятий, записанных Алисой`, 'topic');
let pass = 0, items = 0, itemsOk = 0, answered = 0;
const codes = {}, grades = {};
for (const c of set) {
  const issues = [];
  const reply = (await helper('rita', { text: `Что такое ${c.name}?`, session: 'exam' })).reply;
  if (/не знаю|не поняла|Расскажи, что это|пока не знаю, что/i.test(reply)) issues.push(`Рита не отвечает: «${reply.slice(0, 80)}»`); else answered++;
  // Грамотность ответа Риты (без предложения продолжить): ХОРОШО и ПЛОХО — в список правки речи.
  const said = reply.split(/(?<=[.!?])\s+/).filter((x) => !/^Рассказать/.test(x)).join(' ');
  const g = said ? await grammar(said) : null;
  if (g) { grades[g.grade] = (grades[g.grade] || 0) + 1; if (g.grade !== 'ОТЛИЧНО') appendFileSync(path.join(FILL, 'grammar.jsonl'), JSON.stringify({ at: new Date().toISOString(), concept: c.id, text: said, grade: g.grade, note: g.note }) + '\n'); }
  if (!c.genus_kb) issues.push('род не из долговременной памяти');
  const checks = c.genus_name ? [{ item: `rel:${c.id}|is_a|${c.genus}`, text: `${c.name[0].toUpperCase() + c.name.slice(1)} — это ${c.genus_name}`, what: 'род' }] : [];
  for (const l of c.links) checks.push({ item: `rel:${c.id}|${l.rel}|${l.obj}`, text: l.text, what: 'связь' });
  for (const ch of checks) {
    items++;
    const v = await verdict(ch.text);
    codes[v?.code || 'НЕЯСНО'] = (codes[v?.code || 'НЕЯСНО'] || 0) + 1;
    if (v?.code === 'СМЫСЛ') { issues.push(`${ch.what} «${ch.text}» — неверно по смыслу${v.comment ? ': ' + v.comment : ''}`); await helper('flag', { item: ch.item, reason: `экзамен [СМЫСЛ]: «${ch.text}»${v.comment ? ' — ' + v.comment : ''}` }); }
    else if (v?.code === 'СЛОВО' || v?.code === 'ФОРМУЛИРОВКА') {
      // По смыслу верно: запись остаётся как есть, но на дорассмотрение; ошибка речи Риты — в список правки речи.
      itemsOk++;
      await helper('flag', { item: ch.item, reason: `дорассмотреть [${v.code}]: «${ch.text}»${v.comment ? ' — ' + v.comment : ''}` });
      appendFileSync(path.join(FILL, 'grammar.jsonl'), JSON.stringify({ at: new Date().toISOString(), concept: c.id, text: ch.text, grade: v.code, note: v.comment }) + '\n');
    } else itemsOk++;
  }
  if (issues.length && issues.some((x) => !x.startsWith('связь'))) await helper('flag', { item: `concept:${c.id}`, reason: 'экзамен: ' + issues.filter((x) => !x.startsWith('связь')).join('; ') });
  if (!issues.length) pass++;
  appendFileSync(examLog, JSON.stringify({ at: new Date().toISOString(), id: c.id, name: c.name, reply, issues }) + '\n');
  live('Рита', issues.length ? `«${c.name}»: ${issues.join('; ')}` : `«${c.name}»: сдано — ${reply.slice(0, 90)}`, issues.length ? 'check' : 'self', 'экзамен');
}
const pct = (a, b) => (b ? Math.round((100 * a) / b) : null);
let hist = [];
try { hist = JSON.parse(readFileSync(path.join(FILL, 'exam.json'), 'utf8')).history || []; } catch {}
const gTotal = Object.values(grades).reduce((a, b) => a + b, 0);
const res = { at: new Date().toISOString(), concepts: set.length, passed: pct(pass, set.length), rita_answers: pct(answered, set.length), statements_ok: pct(itemsOk, items),
  codes, grammar: grades, grammar_excellent: pct(grades['ОТЛИЧНО'] || 0, gTotal) };
hist.push(res);
writeFileSync(path.join(FILL, 'exam.json'), JSON.stringify({ ...res, history: hist.slice(-100) }));
live('итог', `Экзамен: сдано ${res.passed}% понятий; Рита отвечает о ${res.rita_answers}%; утверждения верны по смыслу на ${res.statements_ok}% (${Object.entries(codes).map(([k, v]) => k.toLowerCase() + ' ' + v).join(', ')}); грамотность Риты — отлично ${res.grammar_excellent}% (${Object.entries(grades).map(([k, v]) => k.toLowerCase() + ' ' + v).join(', ')})`, 'ok', 'экзамен');
helper.close();
console.log(JSON.stringify(res));
