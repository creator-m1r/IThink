// Обучение рассказами (Rita/docs/25-READING.md, раздел 9): на каждую тему Алиса пишет рассказ на 200–300 знаков, Рита
// читает его своим разбором и составляет список непонятного, затем устраивает Алисе опрос:
//   — существительные без понятия в картине мира: «Что такое X?» — Алиса учит прямой записью (alice-fill.mjs: область,
//     род, связи, проверка, защита записанного);
//   — незнакомые слова (нет в словаре Риты): Алиса объясняет, объяснение — в fill/new-words.txt для пополнения словаря
//     человеком или руководителем (словарь Алисе закрыт);
//   — непонятые предложения: «Объясни проще» — Рита перечитывает; понятый рассказ о знакомом понятии запоминается при
//     нём (рассказ с меткой alice).
// Затем — следующая тема. Темы — из очереди (--queue), сделанное — fill/stories.jsonl; остановка — файл fill/stop.
//
//   node Rita/tools/alice-story.mjs --queue=Rita/var/lab/fill/queue.txt [--lane=1/2] [--model=alice] [--db=…] [--ask=4]
import { execFileSync, spawnSync } from 'node:child_process';
import { appendFileSync, existsSync, readFileSync, writeFileSync, mkdirSync } from 'node:fs';
import path from 'node:path';
import { fillHelper } from './fill-client.mjs';

const arg = (k, d) => { const a = process.argv.find((x) => x.startsWith(`--${k}=`)); return a ? a.slice(k.length + 3) : d; };
const MODEL = arg('model', 'alice');
const DB = arg('db', 'Rita/var/lab/brain.sqlite');
const QUEUE = arg('queue');
const ASK = Number(arg('ask', 3));
// Вопросов Риты к учителю на рассказ — по самым бедным местам её понимания (D-176).
const QUESTIONS = Number(arg('questions', 2));
// О чём спрашивать: предметные понятия. Отвлечённые слова («восстановление», «совокупность», «производство») и
// числа («сотня») — только если они сами тема: от них картине мира мало пользы, а род у них — «процесс» и «понятие».
const ABSTRACT = /(ние|тие|ость|ство|ация|изм|ота)$/u;
const NUMBERS = new Set(['сотня', 'тысяча', 'десяток', 'миллион', 'миллиард', 'пара', 'половина', 'треть', 'четверть', 'раз', 'число', 'количество', 'часть', 'вид', 'тип', 'способ', 'образ', 'пример', 'случай']);
// Место обучения (--lane=i/n): одна модель учит Риту в нескольких местах сразу; тема достаётся месту по хешу имени —
// места не пересекаются и при росте очереди, состояние у каждого своё (story-<i>.json).
const [LANE, LANES] = arg('lane', '0/1').split('/').map(Number);
const mine = (t) => [...t].reduce((h, c) => (h * 31 + c.codePointAt(0)) >>> 0, 7) % LANES === LANE;
const FILL = path.join(path.dirname(DB), 'fill');
const LIVE = path.join(FILL, 'live.jsonl');
const DONE = path.join(FILL, 'stories.jsonl');
const RUN = `story-${new Date().toISOString().replace(/[:.]/g, '-').slice(0, 19)}-${process.pid}`;
const OLLAMA = process.env.OLLAMA_HOST || 'http://127.0.0.1:11434';
mkdirSync(FILL, { recursive: true });
const env = { ...process.env, RITA_MEMORY_DIR: process.env.RITA_MEMORY_DIR || path.join(path.dirname(DB), 'memory') };
const helper = fillHelper(DB, env);
let NOW = null;
const live = (who, text, kind = 'say') => appendFileSync(LIVE, JSON.stringify({ at: new Date().toISOString(), run: RUN, lane: LANES > 1 ? LANE + 1 : null, concept: NOW, who, kind, text: String(text) }) + '\n');
const stopped = () => existsSync(path.join(FILL, 'stop'));
const state = { run: RUN, mode: 'story', status: 'running', done: 0, asked: 0, taught: 0, words: 0, clarified: 0, current: null };
const save = () => writeFileSync(path.join(FILL, LANES > 1 ? `story-${LANE + 1}.json` : 'story.json'), JSON.stringify({ ...state, updated: new Date().toISOString() }));

/** Запрос к модели с повтором: Ollama перезапускается или занят — ждать и повторять, пока не остановили кнопкой. */
async function chat(body) {
  for (let i = 0; ; i++) {
    try {
      const r = await fetch(`${OLLAMA}/api/chat`, { method: 'POST', body: JSON.stringify(body), signal: AbortSignal.timeout(300000) }).then((x) => x.json());
      if (r.error) throw new Error(r.error);
      return r;
    } catch (e) {
      if (stopped()) throw e;
      if (i % 5 === 0) live('система', `Модель не отвечает (${e.message}) — жду и повторяю`, 'topic');
      await new Promise((ok) => setTimeout(ok, Math.min(60000, 3000 * (i + 1))));
    }
  }
}

async function ask(prompt, kind = 'ask') {
  if (!parentAlive()) throw new Error('процесс слоёв остановлен');
  live('Рита', prompt, kind);
  const r = await chat({ model: MODEL, stream: false, options: { temperature: 0.5, num_ctx: 4096 },
    messages: [{ role: 'system', content: 'Ты — Алиса, учитель Риты. Рита — думающая машина, она учится понимать мир. Пиши по-русски, простыми короткими предложениями, как в энциклопедии для школьника; числа — словами, без латиницы.' }, { role: 'user', content: prompt }] });
  const a = String(r.message?.content || '').trim();
  live('Алиса', a || '(молчит)');
  return a;
}
/**
 * Проверка утверждений «X — вид Y», которые Рита записала при чтении (D-238p): учителю задают тот же вопрос дважды, по-разному и с
 * разной температурой; подтверждено только если оба ответа «да». Не подтверждено — отклонено и не попадёт к человеку на утверждение.
 * Так отсекаются случайные «ячмень — овощ»: слабая модель редко ошибается одинаково дважды.
 */
async function yesNo(prompt, temperature) {
  live('Рита', prompt, 'ask');
  const r = await chat({ model: MODEL, stream: false, format: { type: 'object', required: ['answer'], properties: { answer: { type: 'string', enum: ['да', 'нет'] } } },
    options: { temperature, num_ctx: 2048, num_predict: 30 }, messages: [{ role: 'system', content: 'Ты — Алиса, учитель Риты. Отвечай честно и только JSON: {"answer": "да" или "нет"}. Сомневаешься — «нет».' }, { role: 'user', content: prompt }] });
  let a = null; try { a = JSON.parse(String(r.message?.content || '')).answer; } catch {}
  live('Алиса', a || '(молчит)');
  return a === 'да';
}
async function verifyClaims() {
  let ok = 0, bad = 0;
  for (const c of await helper('claims_unverified', { limit: 12 })) {
    if (stopped()) break;
    const first = await yesNo(`Правда ли, что «${c.subject}» — это вид (разновидность) понятия «${c.genus}»? Ответь «да» только если уверена.`, 0.1);
    const second = first && await yesNo(`Всякий ли предмет «${c.subject}» можно назвать «${c.genus}»? Подумай о настоящих примерах.`, 0.7);
    await helper('claim_mark', { text: c.text, ok: first && second, why: first && second ? 'подтверждено двумя независимыми вопросами учителю' : 'учитель не подтвердил вторым вопросом' });
    if (first && second) ok++; else bad++;
  }
  if (ok + bad) live('итог', `Проверка утверждений: подтверждено ${ok}, отклонено ${bad}`, bad ? 'review' : 'ok');
}
const doneTopics = () => new Set(existsSync(DONE) ? readFileSync(DONE, 'utf8').split('\n').filter(Boolean).map((l) => { try { return JSON.parse(l).topic; } catch { return null; } }) : []);

// Место, запущенное процессом слоёв (--parent), уходит вместе с ним: после перезапуска не будет двойников.
const PARENT = Number(arg('parent', 0));
const parentAlive = () => { if (!PARENT) return true; try { return process.kill(PARENT, 0); } catch { return false; } };
for (;;) {
  if (stopped()) { state.status = 'stopped'; break; }
  if (!parentAlive()) { state.status = 'orphan'; break; }
  const done = doneTopics();
  const topic = (existsSync(QUEUE) ? readFileSync(QUEUE, 'utf8').split('\n') : []).map((x) => x.trim()).find((x) => x && !done.has(x) && mine(x));
  if (!topic) { state.status = 'done'; break; }
  NOW = topic; state.current = topic; save();
  live('система', `Тема: «${topic}»`, 'topic');
  const rec = { topic, run: RUN };
  try {

  // 1. Рассказ.
  rec.story = await ask(`Напиши короткий рассказ о понятии «${topic}» — 200–300 знаков, 3–4 простых предложения: что это, из чего состоит или как устроено, где встречается, зачем нужно.`);
  // 2. Рита читает и составляет список непонятного.
  const r = (await helper('story', { text: rec.story }));
  rec.read = r;
  await verifyClaims();
  // Тема знакома — Алиса её дополняет; незнакомые понятия рассказа — спросить.
  const known = (await helper('lookup', { name: topic })).id;
  const unknownNouns = r.no_concept.filter((x) => x !== topic && !ABSTRACT.test(x) && !NUMBERS.has(x) && x.length > 3);
  const nouns = [...new Set([...(known ? [] : [topic]), ...unknownNouns])].slice(0, ASK);
  if (known) nouns.unshift(topic);
  const understood = r.sentences.filter((x) => !['not_understood', 'unbound'].includes(x.status)).length;
  live('Рита', `Прочла: понятно ${understood} из ${r.sentences.length} предложений.${known ? ` «${topic}» знаю — дополню.` : ''}${nouns.filter((x) => !(known && x === topic)).length ? ` Не знаю понятий: ${nouns.filter((x) => !(known && x === topic)).join(', ')}.` : ''}${r.unknown_words.length ? ` Незнакомые слова: ${r.unknown_words.join(', ')}.` : ''}${r.unclear.length ? ` Неясно ${r.unclear.length} предл.` : ''}`, 'check');

  // 3. Опрос: понятия — прямой записью (alice-fill), по одному вопросу «Что такое X?».
  if (nouns.length) {
    state.asked += nouns.length; save();
    const f = spawnSync('node', ['Rita/tools/alice-fill.mjs', `--names=${nouns.join(',')}`, `--model=${MODEL}`, `--db=${DB}`, `--run=${RUN}`], { encoding: 'utf8', env });
    rec.taught = (f.stdout || '').split('\n').filter((l) => /: записано|дополнено/.test(l));
    state.taught += rec.taught.length;
  }
  // Незнакомые слова — объяснение в список для словаря.
  for (const w of r.unknown_words.slice(0, 3)) {
    const a = await ask(`Что значит слово «${w}»? Объясни одним предложением и скажи, какая это часть речи.`);
    appendFileSync(path.join(FILL, 'new-words.txt'), `${w}\t${a.replace(/\s+/g, ' ')}\tрассказ «${topic}»\n`);
    state.words++;
  }
  // Непонятые предложения — проще; понятое о знакомом понятии — запомнить при нём.
  for (const s of r.unclear.slice(0, 2)) {
    const a = await ask(`Я не поняла предложение: «${s}». Перескажи его проще — одно-два коротких предложения, где ясно, кто или что действует.`, 'ask');
    const again = (await helper('story', { text: a }));
    const told = again.sentences.filter((x) => x.status === 'told' && x.subject_id);
    for (const t of told) (await helper('write', { run: RUN, enrich: t.subject_id, text: t.text, links: [] }));
    live('Рита', told.length ? `Теперь поняла: ${told.map((t) => `«${t.text}» — про ${t.subject}`).join('; ')}.` : 'Всё ещё не до конца понимаю — оставлю образцом для разбора.', 'check');
    if (told.length) state.clarified++;
  }
  live('итог', `«${topic}»: понятий изучено ${rec.taught?.length ?? 0}, слов в словарь ${Math.min(3, r.unknown_words.length)}`, 'ok');
  } catch (e) {
    // Сбой на теме не роняет место: тема отмечается с ошибкой (не повторяется по кругу), работа идёт дальше.
    if (stopped()) break;
    rec.error = String(e.message || e).slice(0, 300);
    live('итог', `«${topic}»: сбой — ${rec.error}; иду дальше`, 'skip');
    await new Promise((ok) => setTimeout(ok, 5000));
  }
  // Рита расспрашивает (D-176): где её понимание беднее всего — пустые поля, скупое строение, неизвестные назначение
  // и мотив; ответ Алисы разбирается — связи подходящего типа и рассказ записываются (под защитой), незнакомое — в темы.
  try {
    const qs = rec.story ? await helper('curious', { text: rec.story, unclear: rec.read?.unclear ?? [], limit: QUESTIONS }) : [];
    rec.qa = [];
    for (const [qi, q] of qs.entries()) {
      if (stopped()) break;
      const answer = (await ask(`Рита спрашивает: «${q.question}» Ответь ей коротко и точно, одним-двумя простыми предложениями, называя конкретные понятия.`, 'ask')).split('\n').filter(Boolean).slice(0, 3).join(' ');
      let learned = null;
      if (q.concept && answer) learned = await helper('answer_learn', { concept: q.concept, rel: q.rel, range: q.range, answer, run: RUN });
      const linksTxt = learned?.write?.ok ? `связей ${learned.write.links.length}, рассказ ${learned.write.told}` : 'ничего не записано';
      live('Рита', `Из ответа: ${linksTxt}${learned?.unknown?.length ? `; незнакомое: ${learned.unknown.join(', ')}` : ''}.`, 'check');
      await helper('qa_save', { id: `${RUN}|${state.done}|${qi}`, topic, concept: q.concept, gap: q.gap, slot: q.slot, question: q.question, answer,
        learned: learned?.write ?? null, unknown: learned?.unknown ?? [], status: learned?.write?.ok ? 'learned' : 'asked' });
      rec.qa.push({ q: q.question, gap: q.gap, answer, links: learned?.write?.links ?? [], unknown: learned?.unknown ?? [] });
      state.questions = (state.questions || 0) + 1;
    }
  } catch (e) { live('система', `Расспрос: сбой (${String(e.message || e).slice(0, 120)})`, 'topic'); }
  appendFileSync(DONE, JSON.stringify(rec) + '\n');
  state.done++; save();
}
state.current = null; save();
helper.close();
console.log(`Тем ${state.done}, вопросов ${state.asked}, изучено ${state.taught}, слов ${state.words}, пояснений ${state.clarified}`);
