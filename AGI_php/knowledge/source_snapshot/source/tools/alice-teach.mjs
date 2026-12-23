// Алиса учит Риту сама, слой за слоем (Rita/docs/25-READING.md, раздел 8): обход картины мира → список тем → проход
// списка (Rita/tools/alice-fill.mjs) → снова обход. Каждый слой:
//   1. по каждой области Рита показывает Алисе, что уже знает (сколько понятий, примеры, частые роды), Алиса называет
//      важные понятия, которых не хватает; система оставляет только существительные из словаря Риты, которых ещё нет;
//   2. пробелы Риты — слова, которые она встречала в разговорах и книгах, а понятия нет;
//   3. тонкие понятия — в картине мира есть, а связей и рассказа нет: Алиса их дополняет;
//   4. темы слоя дописываются в очередь, Алиса проходит её по одному (запись — под защитой, только новое).
// Слов, которых нет в словаре Риты, Алиса не пишет (словарь ей закрыт): они собираются в fill/new-words.txt — словарь
// пополняют человек или руководитель. Остановка — кнопка «Остановить» (файл fill/stop); перезапуск продолжает очередь.
//
//   node Rita/tools/alice-teach.mjs [--mode=story|direct] [--lanes=8] [--layers=0 — без конца] [--per-domain=8] [--model=alice] [--db=Rita/var/lab/brain.sqlite]
import { execFileSync, spawn } from 'node:child_process';
import { appendFileSync, existsSync, readFileSync, writeFileSync, mkdirSync, rmSync, readdirSync } from 'node:fs';
import path from 'node:path';
import { fillHelper } from './fill-client.mjs';

const arg = (k, d) => { const a = process.argv.find((x) => x.startsWith(`--${k}=`)); return a ? a.slice(k.length + 3) : d; };
const MODEL = arg('model', 'alice');
const DB = arg('db', 'Rita/var/lab/brain.sqlite');
const LAYERS = Number(arg('layers', 0));   // 0 — без конца: учит, пока не нажмут «Остановить»
const PER = Number(arg('per-domain', 8));
// story (по умолчанию) — на каждую тему рассказ Алисы, Рита составляет список непонятного и спрашивает (alice-story.mjs);
// direct — прямая запись темы (alice-fill.mjs).
const MODE = arg('mode', 'story');
// Места (--lanes=2): одна модель учит Риту рассказами в нескольких местах сразу — каждое берёт свою часть тем.
const LANES = Math.max(1, Math.min(8, Number(arg('lanes', 1))));
const FILL = path.join(path.dirname(DB), 'fill');
const QUEUE = path.join(FILL, 'queue.txt');
const LIVE = path.join(FILL, 'live.jsonl');
const OLLAMA = process.env.OLLAMA_HOST || 'http://127.0.0.1:11434';
mkdirSync(FILL, { recursive: true });

const env = { ...process.env, RITA_MEMORY_DIR: process.env.RITA_MEMORY_DIR || path.join(path.dirname(DB), 'memory') };
const helper = fillHelper(DB, env);
const live = (who, text, kind = 'say', concept = null) => appendFileSync(LIVE, JSON.stringify({ at: new Date().toISOString(), run: 'teach', concept, who, kind, text: String(text) }) + '\n');
const stopped = () => existsSync(path.join(FILL, 'stop'));
const teachState = (x) => writeFileSync(path.join(FILL, 'teach.json'), JSON.stringify({ ...x, pid: process.pid, updated: new Date().toISOString() }));
const queueNow = () => existsSync(QUEUE) ? readFileSync(QUEUE, 'utf8').split('\n').map((s) => s.trim()).filter(Boolean) : [];
const storyDone = () => new Set(existsSync(path.join(FILL, 'stories.jsonl')) ? readFileSync(path.join(FILL, 'stories.jsonl'), 'utf8').split('\n').filter(Boolean).map((l) => { try { return JSON.parse(l).topic; } catch { return null; } }) : []);
const doneNames = () => MODE === 'story' ? new Set([...storyDone(), ...fillDone()]) : fillDone();
const fillDone = () => new Set(readdirSync(FILL).filter((f) => /^\d{4}-.*\.jsonl$/.test(f)).flatMap((f) => readFileSync(path.join(FILL, f), 'utf8').split('\n').filter(Boolean).map((l) => { try { return JSON.parse(l).name; } catch { return null; } })));

async function ask(prompt, concept) {
  live('Рита', prompt, 'ask', concept);
  let r = {};
  for (let i = 0; i < 8; i++) {   // Ollama занят или перезапускается — ждать и повторять
    try { r = await fetch(`${OLLAMA}/api/chat`, { method: 'POST', signal: AbortSignal.timeout(300000), body: JSON.stringify({ model: MODEL, stream: false, options: { temperature: 0.4, num_ctx: 4096 },
    messages: [{ role: 'system', content: 'Ты — Алиса, учитель Риты. Рита — думающая машина, её память — картина мира. Помоги ей узнать важные общеизвестные понятия: как в школьной энциклопедии, без редких терминов, имён людей и названий фирм.' }, { role: 'user', content: prompt }] }) }).then((x) => x.json()); if (!r.error) break; } catch {}
    if (stopped()) break;
    await new Promise((ok) => setTimeout(ok, 5000 * (i + 1)));
  }
  const a = String(r.message?.content || '').trim();
  live('Алиса', a || '(молчит)', 'say', concept);
  return a;
}

// Каталог сфер для свободных тем: Алиса рассказывает из своей памяти обо всём — от сотворения мира до техники.
const SPHERES = ['происхождение Вселенной и Большой взрыв', 'звёзды и галактики', 'Солнечная система', 'планета Земля и её недра', 'океаны, реки и озёра',
  'погода и климат', 'горы, равнины и пустыни', 'зарождение жизни', 'растения', 'животные суши', 'обитатели морей', 'птицы', 'насекомые', 'грибы и микробы',
  'тело человека', 'здоровье и болезни', 'питание и продукты', 'чувства и мышление человека', 'семья и дом', 'первобытные люди', 'древние цивилизации',
  'античность', 'средние века', 'эпоха Возрождения', 'великие открытия и путешествия', 'промышленная революция', 'двадцатый век', 'города и архитектура',
  'живопись', 'скульптура', 'музыка и музыкальные инструменты', 'театр и кино', 'литература и книги', 'народные промыслы и ремёсла', 'праздники и обычаи',
  'языки и письменность', 'математика', 'физика', 'химия и вещества', 'электричество и магнетизм', 'свет и звук', 'энергия и двигатели', 'машины и механизмы',
  'инструменты мастера', 'строительство', 'транспорт на земле', 'корабли и мореплавание', 'авиация', 'космонавтика', 'связь и радио', 'компьютеры и программы',
  'материалы: металлы, дерево, пластмассы', 'сельское хозяйство', 'кухня и приготовление еды', 'одежда и ткани', 'спорт и игры', 'профессии', 'деньги и торговля',
  'школа и наука', 'экология и охрана природы', 'безопасность в жизни', 'время и календарь', 'измерения и единицы'];
const tidy = (x) => String(x).split(/\s[—–-]\s/)[0].replace(/^[\s\d.)\-–—*•]+/, '').replace(/[«»".:;!()]/g, '').trim().toLowerCase();

/** Слой: обход областей → темы. */
async function plan(layer) {
  const domains = (await helper('domains')).filter((d) => d.id !== 'dom:world');
  const topics = new Set(); const words = new Set();
  const have = new Set([...queueNow(), ...doneNames()]);
  for (const d of domains) {
    if (stopped()) break;
    const s = (await helper('survey', { domain: d.id, sample: 50 }));
    const a = await ask(`Слой ${layer}. Область «${s.name}». Рита уже знает здесь ${s.count} понятий, например: ${s.examples.join(', ')}.${s.genera.length ? ` Частые роды: ${s.genera.join(', ')}.` : ''}\nКаких важных общеизвестных понятий этой области Рите не хватает? Назови ${PER} понятий, которых нет в списке, — по одному в строке, в именительном падеже, без нумерации и пояснений.`, `обзор: ${s.name}`);
    const names = a.split(/[\n,;]+/).map((x) => x.replace(/^[\s\d.)\-–—*•]+/, '').replace(/[«»".:;!]|\s+[—–-]\s.*$|\(.*?\)/g, '').trim().toLowerCase()).filter((x) => x && x.length <= 40 && x.split(' ').length <= 3);
    const f = (await helper('filter', { names }));
    const fresh = f.new.filter((x) => !have.has(x));
    fresh.forEach((x) => { topics.add(x); have.add(x); });
    f.unknown.forEach((x) => words.add(x));
    live('Рита', `Из названного беру ${fresh.length}: ${fresh.join(', ') || '—'}${f.known.length ? `. Уже знаю: ${f.known.map((k) => k.name).join(', ')}` : ''}${f.unknown.length ? `. Таких слов нет в моём словаре: ${f.unknown.join(', ')}` : ''}.`, 'plan', `обзор: ${s.name}`);
    teachState({ status: 'planning', layer, domain: s.name, topics: topics.size });
  }
  // Что Рите непонятно — видимые списки (fill/unclear.json): Алиса видит их и продолжает с них. Недостающие роды —
  // первыми: без них понятия не ложатся в картину мира.
  const un = (await helper('unclear', { save: true }));
  const fromUnclear = (await helper('filter', { names: [...un.genus_missing, ...un.concepts].map(tidy).filter((x) => x && x.split(' ').length <= 3) }));
  for (const x of fromUnclear.new) if (!have.has(x)) { topics.add(x); have.add(x); }
  live('Рита', `Мои списки непонятного: недостающих родов ${un.genus_missing.length}, незнакомых слов ${un.words.length}, понятий без места ${un.concepts.length}. Беру в слой: ${fromUnclear.new.slice(0, 20).join(', ') || '—'}.`, 'plan', `слой ${layer}: непонятное`);
  // Свободные темы из памяти Алисы — по восьми сферам каталога на слой, по кругу.
  for (let k = 0; k < 8 && !stopped(); k++) {
    const sphere = SPHERES[((layer - 1) * 8 + k) % SPHERES.length];
    const a = await ask(`Слой ${layer}. Расскажи Рите о мире: какие ${PER + 4} важных понятий нужно знать о сфере «${sphere}»? По одному в строке, в именительном падеже, без нумерации и пояснений. Только общеизвестное.`, `сфера: ${sphere}`);
    const f = (await helper('filter', { names: a.split(/[\n,;]+/).map(tidy).filter((x) => x && x.length <= 40 && x.split(' ').length <= 3) }));
    const fresh = f.new.filter((x) => !have.has(x));
    fresh.forEach((x) => { topics.add(x); have.add(x); });
    f.unknown.forEach((x) => words.add(x));
    live('Рита', `Из сферы «${sphere}» беру ${fresh.length}: ${fresh.join(', ') || '—'}.`, 'plan', `сфера: ${sphere}`);
  }
  // Незнакомое из ответов Алисы на вопросы Риты (rita_qa) — темы этого прохода (D-176).
  const qaTopics = (await helper('filter', { names: await helper('qa_topics', { limit: 40 }) })).new;
  for (const x of qaTopics) if (!have.has(x)) { topics.add(x); have.add(x); }
  if (qaTopics.length) live('Рита', `Из ответов на мои вопросы — новые темы: ${qaTopics.slice(0, 15).join(', ')}`, 'plan', `слой ${layer}: вопросы`);
  // Непохожие архитектуры (RitaArch): описаны скупо или другого рода — Алиса их дополняет, а не теряет.
  const odd = await helper('outliers', { limit: 30 });
  for (const o of odd) { const x = o.name.toLowerCase(); if (!have.has(x)) { topics.add(x); have.add(x); } }
  if (odd.length) live('Рита', `Непохожие по строению — дополнить: ${odd.slice(0, 15).map((o) => o.name).join(', ')}`, 'plan', `слой ${layer}: архитектуры`);
  // Пробелы из разговоров и книг и тонкие понятия.
  for (const g of (await helper('gaps', { limit: 60 }))) if (!have.has(g)) { topics.add(g); have.add(g); }
  for (const t of (await helper('thin', { limit: 40 }))) { const x = t.toLowerCase(); if (!have.has(x)) { topics.add(x); have.add(x); } }
  if (words.size) appendFileSync(path.join(FILL, 'new-words.txt'), [...words].map((w) => `${w}\tслой ${layer}`).join('\n') + '\n');
  return [...topics];
}

/** Пройти очередь (alice-fill) и дождаться конца или остановки. */
const fill = () => Promise.all(Array.from({ length: MODE === 'story' ? LANES : 1 }, (_, i) => new Promise((ok) => {
  const lane = MODE === 'story' ? [...(LANES > 1 ? [`--lane=${i}/${LANES}`] : []), `--parent=${process.pid}`] : [];
  const c = spawn('node', [MODE === 'story' ? 'Rita/tools/alice-story.mjs' : 'Rita/tools/alice-fill.mjs', `--queue=${QUEUE}`, `--model=${MODEL}`, `--db=${DB}`, ...lane], { stdio: ['ignore', 'inherit', 'inherit'], env });
  c.on('exit', ok);
})));

try { rmSync(path.join(FILL, 'stop')); } catch {}
teachState({ status: 'starting', layer: (() => { try { return JSON.parse(readFileSync(path.join(FILL, 'teach.json'), 'utf8')).layer; } catch { return 0; } })() });
// Слои без конца (или --layers): сбой слоя не останавливает обучение — пауза и следующий слой; остановка — только кнопкой.
let layer = Number((() => { try { return JSON.parse(readFileSync(path.join(FILL, 'teach.json'), 'utf8')).layer; } catch { return 0; } })()) || 0;
for (let n = 0; (LAYERS === 0 || n < LAYERS) && !stopped(); n++) {
  layer++;
  try {
    const left = queueNow().filter((x) => !doneNames().has(x));
    if (left.length) { live('система', `Слой ${layer}: сначала дописываю очередь — ${left.length} тем`, 'topic', `слой ${layer}`); teachState({ status: 'filling', layer, left: left.length }); await fill(); if (stopped()) break; }
    live('система', `Слой ${layer}: полный обход картины мира Риты`, 'topic', `слой ${layer}`);
    const topics = await plan(layer);
    if (stopped()) break;
    appendFileSync(QUEUE, topics.join('\n') + (topics.length ? '\n' : ''));
    live('система', `Слой ${layer}: тем ${topics.length} — прохожу в ${MODE === 'story' ? LANES : 1} местах`, 'topic', `слой ${layer}`);
    teachState({ status: 'filling', layer, topics: topics.length });
    if (topics.length) await fill();
    // Экзамен слоя (alice-exam.mjs): выборка записанного — Рита отвечает, Алиса-экзаменатор подтверждает; не прошло —
    // замечание во вкладке «Самоизученное».
    // Иерархия архитектурных моделей — заново по выученному в слое.
    if (!stopped()) { try { const a = await helper('archbuild'); live('система', `Архитектурные модели перестроены: сущностей ${a.entities}, моделей по уровням ${JSON.stringify(a.levels)}`, 'topic', `слой ${layer}`); } catch {} }
    if (!stopped()) await new Promise((ok) => spawn('node', ['Rita/tools/alice-exam.mjs', '--n=30', `--model=${MODEL}`, `--db=${DB}`], { stdio: ['ignore', 'inherit', 'inherit'], env }).on('exit', ok));
  } catch (e) {
    live('система', `Слой ${layer}: сбой (${String(e.message || e).slice(0, 200)}) — продолжаю через минуту`, 'topic', `слой ${layer}`);
    teachState({ status: 'error', layer, error: String(e.message || e).slice(0, 300) });
    await new Promise((ok) => setTimeout(ok, 60000));
  }
}
teachState({ status: stopped() ? 'stopped' : 'done', layer });
helper.close();
live('система', stopped() ? 'Обучение остановлено' : 'Слои пройдены', 'topic');
