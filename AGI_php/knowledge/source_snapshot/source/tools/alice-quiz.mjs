// Тест с вариантами ответа (D-177m): Алиса спрашивает Риту о том, чего в её картине мира нет, — Рита рассуждает и
// выбирает вариант, Алиса говорит «верно / неверно» и почему, Рита учитывает: незнакомое заводит прямой записью,
// верный ответ записывает связью (по глаголу вопроса, с проверкой типа) и рассказом, попытку с доводами — в rita_quiz.
// Темы — пробелы Риты: незнакомые слова, понятия без места, пробелы из разговоров и книг.
//
//   node Rita/tools/alice-quiz.mjs [--rounds=0 — без конца] [--model=alice] [--db=Rita/var/lab/brain.sqlite]
import { appendFileSync, existsSync, mkdirSync, writeFileSync } from 'node:fs';
import { spawnSync } from 'node:child_process';
import path from 'node:path';
import { fillHelper } from './fill-client.mjs';

const arg = (k, d) => { const a = process.argv.find((x) => x.startsWith(`--${k}=`)); return a ? a.slice(k.length + 3) : d; };
const MODEL = arg('model', 'alice');
const DB = arg('db', 'Rita/var/lab/brain.sqlite');
const ROUNDS = Number(arg('rounds', 0));
const LAB = path.dirname(DB);
const FILL = path.join(LAB, 'fill');
const QDIR = path.join(LAB, 'quiz');
const LIVE = path.join(FILL, 'live.jsonl');
const RUN = `quiz-${new Date().toISOString().replace(/[:.]/g, '-').slice(0, 19)}`;
const OLLAMA = process.env.OLLAMA_HOST || 'http://127.0.0.1:11434';
mkdirSync(FILL, { recursive: true }); mkdirSync(QDIR, { recursive: true });
const env = { ...process.env, RITA_MEMORY_DIR: process.env.RITA_MEMORY_DIR || path.join(LAB, 'memory') };
const helper = fillHelper(DB, env);
const stopped = () => existsSync(path.join(QDIR, 'stop'));
let NOW = null;
const live = (who, text, kind = 'say') => appendFileSync(LIVE, JSON.stringify({ at: new Date().toISOString(), run: RUN, concept: NOW ? `тест: ${NOW}` : 'тест', who, kind, text: String(text) }) + '\n');

async function ask(prompt, system = 'Ты — Алиса, учитель Риты. Ты составляешь для неё тесты и проверяешь ответы. Пиши по-русски, коротко и точно.') {
  for (let i = 0; i < 6; i++) {
    try {
      const r = await fetch(`${OLLAMA}/api/chat`, { method: 'POST', signal: AbortSignal.timeout(300000), body: JSON.stringify({ model: MODEL, stream: false, options: { temperature: 0.4, num_ctx: 4096 },
        messages: [{ role: 'system', content: system }, { role: 'user', content: prompt }] }) }).then((x) => x.json());
      if (r.message?.content) return String(r.message.content).trim();
    } catch {}
    await new Promise((ok) => setTimeout(ok, 3000 * (i + 1)));
  }
  return '';
}

/** Вопрос Алисы в JSON: {question, options[4], correct 1–4, explain}. */
async function makeQuestion(topic) {
  const a = await ask(`Составь для Риты один вопрос-тест о понятии «${topic}» — Рита его ещё не знает. Вопрос — о свойстве, назначении, месте, пище, составе или роде этого понятия; 4 коротких варианта ответа (одно-два слова), один верный; варианты — реальные понятия.\nОтветь только JSON без пояснений: {"question": "…?", "options": ["…", "…", "…", "…"], "correct": номер верного 1–4, "explain": "одно предложение — почему верно"}`);
  const m = a.match(/\{[\s\S]*\}/);
  if (!m) return null;
  try {
    const q = JSON.parse(m[0]);
    if (!q.question || !Array.isArray(q.options) || q.options.length !== 4 || !(q.correct >= 1 && q.correct <= 4)) return null;
    q.options = q.options.map((o) => String(o).replace(/^[\s\d.)-]+/, '').trim());
    return q;
  } catch { return null; }
}

let n = 0, ok = 0, disp = 0;
for (let round = 1; (ROUNDS === 0 || round <= ROUNDS) && !stopped(); round++) {
  try {
    // Темы — пробелы Риты (по одной на вопрос, по кругу из свежего списка).
    const un = await helper('unclear', { save: false });
    const pool = [...(un.concepts || []), ...(un.words || []).filter((w) => /^[а-яё -]{3,30}$/.test(w)), ...(await helper('gaps', { limit: 30 }))];
    if (!pool.length) { live('система', 'Пробелов для теста нет — жду', 'topic'); await new Promise((r) => setTimeout(r, 60000)); continue; }
    const topic = pool[Math.floor(Math.random() * pool.length)];
    NOW = topic;
    const q = await makeQuestion(topic);
    if (!q) { live('система', `Алиса не составила вопрос о «${topic}» в нужном виде — следующий`, 'topic'); continue; }
    const check = await helper('quiz_new', { question: q.question, answer: q.options[q.correct - 1] });
    if (!check.ok) { live('система', `Вопрос «${q.question}» отброшен: ${check.why}`, 'topic'); continue; }
    live('Алиса', `${q.question}\n${q.options.map((o, i) => `${i + 1}. ${o}`).join('\n')}`, 'ask');
    // Рита рассуждает и выбирает.
    const r = await helper('quiz_answer', { question: q.question, options: q.options });
    const mine = r.scores.find((s) => s.n === r.choice);
    live('Рита', `Мой ответ: ${r.choice}. ${mine.option} (${r.confidence})${mine.why.length ? ' — ' + mine.why.slice(0, 3).join('; ') : ''}${r.unknown.length ? `. Незнакомо: ${r.unknown.join(', ')}` : ''}`, 'check');
    // Алиса отвечает «верно / неверно» и почему.
    const right = r.choice === q.correct;
    const verdict = (await ask(`Рита ответила на вопрос «${q.question}» вариантом «${mine.option}». Правильный ответ — «${q.options[q.correct - 1]}». Скажи ей одним-двумя предложениями: верно или неверно, и почему верен правильный ответ.`)).split('\n').filter(Boolean).slice(0, 2).join(' ');
    live('Алиса', verdict || (right ? 'Верно.' : `Неверно: правильно — «${q.options[q.correct - 1]}». ${q.explain || ''}`));
    // Ключ и вердикт Алисы спорят («Верно», а пояснение говорит «не используется…», или наоборот) — вопрос спорный:
    // не засчитывается и связью не пишется, только рассказом (маленькая модель ошибается и в ключах).
    const saysRight = /^\s*верно/i.test(verdict), saysWrong = /^\s*неверно|не\s+верно/i.test(verdict);
    const disputed = (right && saysWrong) || (!right && saysRight) || (saysRight && /\bне\s+(используется|является|означает|относится)/i.test(verdict));
    if (disputed) { disp++; live('система', 'Ключ и пояснение Алисы расходятся — вопрос спорный: не засчитан, связь не пишется', 'topic'); }
    else { n++; if (right) ok++; }
    // Учёт: незнакомое — прямой записью (не больше двух), верный ответ — связью и рассказом.
    const toLearn = [...new Set([...(check.unknown || [])])].slice(0, 2);
    if (toLearn.length) spawnSync('node', ['Rita/tools/alice-fill.mjs', `--names=${toLearn.join(',')}`, `--model=${MODEL}`, `--db=${DB}`, `--run=${RUN}`], { encoding: 'utf8', env });
    const learned = disputed ? { links: [], write: null } : await helper('quiz_learn', { question: q.question, answer: q.options[q.correct - 1], explain: `${q.explain || ''}`.trim() || verdict, run: RUN });
    live('Рита', `${disputed ? 'Спорный вопрос' : right ? 'Угадала' : 'Ошиблась'}. Запомнила: ${learned.links?.length ? learned.links.map((l) => l.join(' ')).join(', ') : 'рассказ'}${toLearn.length ? `; изучила: ${toLearn.join(', ')}` : ''}. Счёт: ${ok} из ${n}.`, right ? 'self' : 'check');
    await helper('quiz_save', { id: `${RUN}|${round}`, question: q.question, options: q.options, correct: q.correct, choice: r.choice, ok: disputed ? null : right ? 1 : 0, confidence: r.confidence,
      reasons: r.scores, verdict, learned: learned.write ?? null, unknown: r.unknown });
    writeFileSync(path.join(QDIR, 'state.json'), JSON.stringify({ run: RUN, n, ok, disputed: disp, rate: Math.round((100 * ok) / Math.max(1, n)), updated: new Date().toISOString() }));
  } catch (e) { live('система', `Тест: сбой (${String(e.message || e).slice(0, 150)}) — продолжаю`, 'topic'); await new Promise((r) => setTimeout(r, 15000)); }
}
helper.close();
