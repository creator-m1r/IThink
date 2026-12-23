// Игры-испытания мышления Риты (D-174): Алиса составляет — Рита проходит; итог показывает, где мышление слабо.
//   кроссворд — слова из картины мира (связи, род, назначение), определения пишет Алиса по фактам, не называя слова;
//               сетка — по пересечениям; Рита отгадывает с учётом длины и букв на пересечениях, уверенные — первыми;
//   восстановление предложения — из рассказов Алисы (fill/stories.jsonl) прячутся смысловые слова: уровень 1 — одно,
//               2 — два, 3 — три…; Рита знает, сколько в предложении слов, и восстанавливает пропуски по роли (глагол и
//               предлог перед пропуском) и связям; ≥ 70 % верных за раунд — уровень выше, < 30 % — ниже.
// Журнал — Rita/var/lab/games/<время>.json и games.json (уровень, ход оценок); живая лента — fill/live.jsonl.
//
//   node Rita/tools/alice-games.mjs [--rounds=0 — без конца] [--words=8] [--sentences=10] [--model=alice] [--db=…]
import { appendFileSync, existsSync, mkdirSync, readFileSync, writeFileSync } from 'node:fs';
import path from 'node:path';
import { fillHelper } from './fill-client.mjs';

const arg = (k, d) => { const a = process.argv.find((x) => x.startsWith(`--${k}=`)); return a ? a.slice(k.length + 3) : d; };
const MODEL = arg('model', 'alice');
const DB = arg('db', 'Rita/var/lab/brain.sqlite');
const ROUNDS = Number(arg('rounds', 0));
const WORDS = Number(arg('words', 8));
const SENT = Number(arg('sentences', 10));
const LAB = path.dirname(DB);
const GAMES = path.join(LAB, 'games');
const FILL = path.join(LAB, 'fill');
const LIVE = path.join(FILL, 'live.jsonl');
const STATE = path.join(GAMES, 'games.json');
const OLLAMA = process.env.OLLAMA_HOST || 'http://127.0.0.1:11434';
mkdirSync(GAMES, { recursive: true }); mkdirSync(FILL, { recursive: true });
const env = { ...process.env, RITA_MEMORY_DIR: process.env.RITA_MEMORY_DIR || path.join(LAB, 'memory') };
const helper = fillHelper(DB, env);
const stopped = () => existsSync(path.join(GAMES, 'stop'));
const live = (who, text, kind = 'say', concept = 'игры') => appendFileSync(LIVE, JSON.stringify({ at: new Date().toISOString(), run: 'games', concept, who, kind, text: String(text) }) + '\n');
const loadState = () => { try { return JSON.parse(readFileSync(STATE, 'utf8')); } catch { return { level: 1, history: [] }; } };
const saveState = (s) => writeFileSync(STATE, JSON.stringify({ ...s, updated: new Date().toISOString() }));

async function ask(prompt) {
  for (let i = 0; i < 6; i++) {
    try {
      const r = await fetch(`${OLLAMA}/api/chat`, { method: 'POST', signal: AbortSignal.timeout(300000), body: JSON.stringify({ model: MODEL, stream: false, options: { temperature: 0.3, num_ctx: 4096 },
        messages: [{ role: 'system', content: 'Ты — Алиса, составитель кроссвордов для Риты. Пиши по-русски, коротко и точно.' }, { role: 'user', content: prompt }] }) }).then((x) => x.json());
      if (r.message?.content) return String(r.message.content).trim();
    } catch {}
    await new Promise((ok) => setTimeout(ok, 3000 * (i + 1)));
  }
  return '';
}

/** Кроссворд: слова → определения Алисы → сетка → Рита отгадывает. */
async function crossword(round) {
  const picked = await helper('cross_pick', { n: WORDS, seed: Date.now() % 100000 });
  const clues = {};
  for (const p of picked) {
    let c = await ask(`Составь определение для кроссворда к слову «${p.word}» (${p.word.length} букв). Само слово и однокоренные не называй. Опирайся на факты: ${p.facts.join('; ')}.\nОтветь одним коротким предложением — только определение.`);
    c = c.split('\n')[0].replace(/^[«"]|[»"]$/g, '').trim();
    // Определение не должно выдавать ответ: однокоренное слово (первые 4 буквы) — переспросить.
    if (c.toLowerCase().includes(p.word.slice(0, 4))) c = (await ask(`В определении нельзя называть слово «${p.word}» и однокоренные. Дай другое короткое определение по фактам: ${p.facts.join('; ')}.`)).split('\n')[0].trim();
    clues[p.word] = c;
  }
  const grid = await helper('cross_layout', { words: Object.keys(clues) });
  const cells = {};   // известные Рите буквы
  const slots = grid.words.map(([w, r, c, d, n]) => ({ answer: w, r, c, d, n, clue: clues[w], guess: null, why: [] }));
  const cellsOf = (s) => [...s.answer].map((_, i) => (s.d === 'h' ? `${s.r},${s.c + i}` : `${s.r + i},${s.c}`));
  live('система', `Кроссворд ${round}: ${slots.length} слов`, 'topic', 'кроссворд');
  // Сначала самые уверенные ответы: буквы на пересечениях помогают следующим.
  let left = [...slots];
  while (left.length) {
    let best = null;
    for (const s of left) {
      const pattern = cellsOf(s).map((k) => cells[k] || '_').join('');
      const r = (await helper('cross_solve', { clue: s.clue, pattern }))[0];
      if (r && (!best || r.score > (best.r?.score ?? -1))) best = { s, r };
      else if (!r && !best) best = { s, r: null };
    }
    if (!best) break;
    const s = best.s;
    if (best.r) { s.guess = best.r.word; s.why = best.r.why; cellsOf(s).forEach((k, i) => { cells[k] = s.guess[i]; }); }
    live('Рита', `${s.n}. «${s.clue}» — ${s.guess ? `«${s.guess}»` : 'не знаю'}${s.guess && s.guess !== s.answer ? ` (ответ: «${s.answer}»)` : ''}`, s.guess === s.answer ? 'self' : 'check', 'кроссворд');
    left = left.filter((x) => x !== s);
  }
  const ok = slots.filter((s) => s.guess === s.answer).length;
  const res = { kind: 'crossword', round, at: new Date().toISOString(), total: slots.length, ok, slots, cells: grid.cells };
  writeFileSync(path.join(GAMES, `${res.at.replace(/[:.]/g, '-')}-cross.json`), JSON.stringify(res));
  live('итог', `Кроссворд ${round}: отгадано ${ok} из ${slots.length}`, ok * 2 >= slots.length ? 'ok' : 'review', 'кроссворд');
  return res;
}

/** Восстановление предложений из рассказов Алисы: уровень — сколько слов спрятано. */
async function cloze(round, state) {
  const k = state.level;
  const src = existsSync(path.join(FILL, 'stories.jsonl')) ? readFileSync(path.join(FILL, 'stories.jsonl'), 'utf8').split('\n').filter(Boolean).flatMap((l) => {
    try { return (JSON.parse(l).story || '').split(/(?<=[.!?])\s+/).filter((x) => x.split(/\s+/).length >= 5 && x.split(/\s+/).length <= 16); } catch { return []; }
  }) : [];
  if (!src.length) return null;
  let ok = 0, total = 0;
  const items = [];
  for (let i = 0; i < SENT && !stopped(); i++) {
    const text = src[Math.floor(Math.random() * src.length)];
    const c = await helper('cloze_make', { text, k, seed: Math.floor(Math.random() * 1e6) });
    if (c.hidden.length < k) continue;
    const r = await helper('cloze_solve', { words: c.words, slots: c.hidden.map((h) => [h[0], 0]) });
    const marks = c.hidden.map((h) => ({ word: h[1], lemma: h[2], id: h[3], guess: r[h[0]]?.word ?? null, gid: r[h[0]]?.id ?? null, why: r[h[0]]?.why ?? [] }));
    const good = marks.filter((x) => x.gid === x.id).length;
    ok += good; total += marks.length;
    items.push({ masked: c.words.map((w) => w ?? '___').join(' '), total_words: c.total, marks });
    live('Рита', `Восстанавливаю: «${c.words.map((w) => w ?? '___').join(' ')}» (${c.total} слов) → ${marks.map((x) => `${x.guess ?? '?'}${x.gid === x.id ? ' ✓' : ` ✗ (${x.lemma})`}`).join(', ')}`, good === marks.length ? 'self' : 'check', `предложения, уровень ${k}`);
  }
  if (!total) return null;
  const rate = ok / total;
  const res = { kind: 'cloze', round, level: k, at: new Date().toISOString(), ok, total, rate: Math.round(rate * 100), items };
  writeFileSync(path.join(GAMES, `${res.at.replace(/[:.]/g, '-')}-cloze.json`), JSON.stringify(res));
  // Хорошо справляется — сложнее (прятать на слово больше), плохо — проще.
  if (rate >= 0.7) state.level = Math.min(6, k + 1); else if (rate < 0.3) state.level = Math.max(1, k - 1);
  live('итог', `Предложения, уровень ${k} (спрятано слов: ${k}): верно ${ok} из ${total} — ${res.rate} %${state.level !== k ? `; дальше уровень ${state.level}` : ''}`, rate >= 0.5 ? 'ok' : 'review', 'предложения');
  return res;
}

const state = loadState();
for (let round = 1; (ROUNDS === 0 || round <= ROUNDS) && !stopped(); round++) {
  try {
    const cw = await crossword(round);
    const cl = await cloze(round, state);
    state.history = [...(state.history || []), { at: new Date().toISOString(), crossword: cw && Math.round((100 * cw.ok) / Math.max(1, cw.total)), cloze: cl?.rate ?? null, level: cl?.level ?? state.level }].slice(-200);
    saveState(state);
  } catch (e) { live('система', `Игры: сбой (${String(e.message || e).slice(0, 160)}) — продолжаю`, 'topic', 'игры'); await new Promise((ok) => setTimeout(ok, 30000)); }
}
helper.close();
