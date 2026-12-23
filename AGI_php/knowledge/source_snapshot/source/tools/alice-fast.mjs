// Ускоренное обучение (Rita/docs/25-READING.md, раздел 11, D-221a): то же, что прямая запись (alice-fill.mjs), но два
// запроса к модели на понятие вместо десяти–двадцати. На слабом железе (8B на процессоре) время уходит на чтение
// подсказки моделью, поэтому:
//   1. карточка — один ответ строгим JSON (схема задаётся модели): текст с определением, род словом, английский адрес;
//   2. область Рита выводит сама — по роду (fill-helper domain_of), а не спуском по дереву областей;
//   3. приговор — второй ответ JSON: номер рода из предложенных, номер области, по каждому кандидату связи — номер
//      верного утверждения или 0; каждое число ограничено схемой, переспрашивать не нужно;
//   4. сверка вместо отдельной карточки: род, названный словом в шаге 1, и выбранный в шаге 3 должны быть в одной
//      цепочке родов, иначе — на проверку;
//   5. снежный ком: понятия рассказа, которых Рита не знает, сразу встают в очередь — темы без обзорных запросов;
//      обзор сферы у модели — только когда очередь пуста;
//   6. места — параллельные запросы к одному серверу (--lanes, по числу мест llama-server), общий системный текст —
//      в начале подсказки, чтобы сервер переиспользовал его кэш.
// Защита записи та же (fill-helper write, только новое со своей меткой, D-154); спор определения с картиной мира,
// неизвестный род и сомнение — на проверку, как в alice-fill.mjs.
//
//   node Rita/tools/alice-fast.mjs [--lanes=4] [--layers=0 — без конца] [--verify] [--model=alice] [--db=Rita/var/lab/brain.sqlite] [--names=a,b] [--run=метка]
import { appendFileSync, existsSync, readFileSync, writeFileSync, mkdirSync, readdirSync, rmSync } from 'node:fs';
import path from 'node:path';
import { fillHelper } from './fill-client.mjs';

const arg = (k, d) => { const a = process.argv.find((x) => x.startsWith(`--${k}=`)); return a ? a.slice(k.length + 3) : d; };
const MODEL = arg('model', 'alice');
const DB = arg('db', 'Rita/var/lab/brain.sqlite');
const LANES = Math.max(1, Math.min(8, Number(arg('lanes', 4))));
// Проверка Алисой каждого записанного понятия (D-225a): «да» — утверждено, «нет» — замечание, ловушку приняла — не верим.
const VERIFY = process.argv.includes('--verify');
// Отвлечённое по роду (процесс, свойство, понятие, состояние, действие, деятельность, профессия): связи по меню у них
// натянуты («формирование.часть = магазин», «ткач сделан из человека») — записывается только род.
const ABSTRACT_GENUS = /процесс|свойств|понятие|состояни|действи|деятельност|професси|величин|явлени|чувств|отношени|событи/u;
const abstractWord = (x) => /(ние|тие|ость|ство|ация|изм)$/u.test(x);
const LAYERS = Number(arg('layers', 0));
const NAMES = arg('names', '').split(',').map((x) => x.trim()).filter(Boolean);
// Метка запуска — источник записанного (alice:<метка>); летопись передаёт метку части, чтобы проверить именно её.
const RUN = arg('run', `fast-${new Date().toISOString().replace(/[:.]/g, '-').slice(0, 19)}`).replace(/[^\w-]/g, '');
const OLLAMA = process.env.OLLAMA_HOST || 'http://127.0.0.1:11434';
const FILL = path.join(path.dirname(DB), 'fill');
const QUEUE = path.join(FILL, 'queue.txt');
const LIVE = path.join(FILL, 'live.jsonl');
const LOG = path.join(FILL, `${RUN}.jsonl`);
mkdirSync(FILL, { recursive: true });
const env = { ...process.env, RITA_MEMORY_DIR: process.env.RITA_MEMORY_DIR || path.join(path.dirname(DB), 'memory') };
const helper = fillHelper(DB, env);

const SYSTEM = `Ты — Алиса, учитель Риты. Рита — думающая машина: её память — картина мира, где у каждого понятия есть род (что это за вещь), область знания и связи с другими понятиями.
Отвечай только JSON по заданной схеме. Пиши по-русски, просто и точно, как в энциклопедии для школьника; числа — словами, без латиницы в тексте.
Не выдумывай: если ни один вариант не подходит или не уверена — ставь 0.`;

const stopped = () => existsSync(path.join(FILL, 'stop'));
const live = (who, text, kind = 'say', concept = null, lane = null) => appendFileSync(LIVE, JSON.stringify({ at: new Date().toISOString(), run: RUN, lane, concept, who, kind, text: String(text) }) + '\n');
const state = { run: RUN, mode: 'fast', status: 'running', started: new Date().toISOString(), done: 0, written: 0, enriched: 0, review: 0, skipped: 0, snowball: 0, calls: 0, current: null };
const saveState = () => { writeFileSync(path.join(FILL, 'state.json'), JSON.stringify({ ...state, updated: new Date().toISOString() })); writeFileSync(path.join(FILL, 'teach.json'), JSON.stringify({ status: state.status, mode: 'fast', layer: state.layer || 0, pid: process.pid, updated: new Date().toISOString() })); };

/** Запрос к модели с ответом по JSON-схеме (Ollama format). Модель занята или перезапускается — ждать и повторять. */
async function askJson(prompt, schema, { concept, lane, maxTokens = 400 } = {}) {
  live('Рита', prompt, 'ask', concept, lane);
  for (let i = 0; ; i++) {
    try {
      state.calls++;
      const r = await fetch(`${OLLAMA}/api/chat`, { method: 'POST', signal: AbortSignal.timeout(600000), body: JSON.stringify({ model: MODEL, stream: false, format: schema,
        options: { temperature: 0.2, num_ctx: 4096, num_predict: maxTokens }, messages: [{ role: 'system', content: SYSTEM }, { role: 'user', content: prompt }] }) }).then((x) => x.json());
      if (r.error) throw new Error(r.error);
      const text = String(r.message?.content || '').trim();
      live('Алиса', text || '(молчит)', 'say', concept, lane);
      try { return JSON.parse(text.replace(/^```(?:json)?\s*|\s*```$/g, '')); } catch { return null; }
    } catch (e) {
      if (stopped() || i >= 30) return null;
      if (i % 5 === 0) live('система', `Модель не отвечает (${String(e.message || e).slice(0, 100)}) — жду и повторяю`, 'topic', concept, lane);
      await new Promise((ok) => setTimeout(ok, Math.min(60000, 3000 * (i + 1))));
    }
  }
}
const menu = (items) => items.map((x, k) => `${k + 1}. ${x}`).join('\n');
const int = (max) => ({ type: 'integer', minimum: 0, maximum: max });
const CARD = { type: 'object', required: ['text', 'genus', 'en'], properties: {
  text: { type: 'string', description: 'три коротких предложения; первое — определение «X — это …»' },
  genus: { type: 'string', description: 'род одним-двумя словами в именительном падеже' },
  en: { type: 'string', description: 'английское имя в snake_case' } } };

/** Перемешивание утверждений связи — маленькая модель тянется к первым пунктам (как в alice-fill.mjs). */
const shuffle = (name, id, xs) => xs.map((x, k) => [((k + 1) * 2654435761 + name.length * 97 + id.length * 31) % 1000, x]).sort((p, q) => p[0] - q[0]).map((p) => p[1]);
/** Как род b относится к роду a по цепочке родов: 'same', 'wider' (b — род a), 'narrower' (a — род b) или null. */
const chainRel = async (a, b) => {
  if (!a || !b) return null;
  if (a === b) return 'same';
  const A = await helper('name', { id: a }), B = await helper('name', { id: b });
  if (B.name && (A.where || '').split(' ← ').slice(1).includes(B.name)) return 'wider';
  if (A.name && (B.where || '').split(' ← ').slice(1).includes(A.name)) return 'narrower';
  return null;
};

async function fastOne(name, lane) {
  const rec = { name, run: RUN, mode: 'fast' };
  const say = (line, kind) => { appendFileSync(LOG, JSON.stringify(rec) + '\n'); console.log(`${name}: ${line}`); live('итог', line, kind, name, lane); };
  live('система', `Новое задание: «${name}»`, 'topic', name, lane);
  const found = await helper('lookup', { name });
  if (found.rejected) { rec.result = 'извлечено раньше — не пишу снова'; say('извлечено раньше — пропущено', 'skip'); return rec; }
  if (!found.known) { rec.result = 'слова нет в словаре Риты'; say('слова нет в словаре Риты — пропущено', 'skip'); return rec; }
  const title = found.name || name;

  // 1. Карточка одним ответом.
  const card = await askJson(`Понятие «${title}». Заполни карточку:
text — три коротких предложения, первое — определение «${title} — это …»;
genus — род: более общее понятие одним-двумя словами (у кометы — «небесное тело», у молотка — «инструмент»);
en — английское имя в snake_case (чёрная дыра — black_hole).
Пример: {"text": "Комета — это небольшое небесное тело из льда и пыли. Она летает вокруг Солнца. Возле Солнца у кометы появляется хвост.", "genus": "небесное тело", "en": "comet"}`, CARD, { concept: name, lane, maxTokens: 260 });
  if (!card || !card.text) { rec.result = 'на проверку: Алиса не дала карточку'; say('на проверку — нет карточки', 'review'); return rec; }
  rec.text = String(card.text).trim();
  const first = rec.text.split(/(?<=[.!?])\s+/)[0] || '';

  // Снежный ком: понятия рассказа, которых Рита не знает, — в очередь (без запросов к модели).
  try {
    const read = await helper('story', { text: rec.text });
    const f = await helper('filter', { names: read.no_concept.filter((x) => x !== name && x.length > 3) });
    const fresh = f.new.filter((x) => !queued().has(x));
    if (fresh.length) { appendFileSync(QUEUE, fresh.join('\n') + '\n'); state.snowball += fresh.length; live('Рита', `Из рассказа беру в очередь: ${fresh.join(', ')}`, 'plan', name, lane); }
  } catch {}

  // Кандидаты связей и утверждения — системой; модели — только номера.
  const linkPart = async (self, genus) => {
    const cand = (await helper('nouns', { text: rec.text, self })).slice(0, 5);
    if (!cand.length) return [];
    return (await helper('linkopts', { name: title, cands: cand.map((c) => c.id), self, genus: genus || '' }))
      .filter((o) => o.sentences.length).map((o) => ({ ...o, order: shuffle(name, o.id, o.sentences) }));
  };
  const linkMenu = (opts) => opts.map((o, i) => `Связь ${i + 1} — «${o.name}»${o.genus ? ` (это ${o.genus})` : ''}:\n0. ни одно не верно или связь не прямая\n${menu(o.order.map((x) => x[1]))}`).join('\n\n');
  const pickLinks = (opts, picks) => opts.flatMap((o, i) => { const k = Number(picks?.[i]); return k > 0 && k <= o.order.length ? [[o.order[k - 1][0], o.id]] : []; });

  // Понятие уже есть — только дополнить: рассказ и связи, одним приговором.
  if (found.id) {
    rec.mode = 'enrich';
    const opts = await linkPart(found.id, found.genus);
    let links = [];
    if (opts.length) {
      const v = await askJson(`Понятие «${title}»: ${rec.text}\nПо каждой связи выбери номер верного утверждения или 0.\n\n${linkMenu(opts)}\n\nОтвет: {"links": [номер для связи 1, …]} — ровно ${opts.length} чисел.`,
        { type: 'object', required: ['links'], properties: { links: { type: 'array', minItems: opts.length, maxItems: opts.length, items: int(9) } } }, { concept: name, lane, maxTokens: 60 });
      links = pickLinks(opts, v?.links);
    }
    rec.links = links;
    rec.result = await helper('write', { run: RUN, enrich: found.id, text: rec.text, links });
    say(`уже есть (${found.where}) — дополнено: связей ${rec.result.links?.length ?? 0}, рассказ ${rec.result.told ?? 0}`, rec.result.ok ? 'ok' : 'skip');
    return rec;
  }

  // Рита читает определение: спор с картиной мира — на проверку.
  rec.check = await helper('check', { text: first });
  if (rec.check.status === 'conflict') { rec.result = 'на проверку: определение спорит с картиной мира'; say(`на проверку — «${first}» спорит с картиной мира`, 'review'); return rec; }

  // 2. Род словом → понятие картины мира → область по роду.
  rec.genus_word = String(card.genus || '').replace(/[.«»"]/g, '').trim().toLowerCase();
  const gl = rec.genus_word ? await helper('lookup', { name: rec.genus_word }) : {};
  const hint = first.split(/\s[—–-]\s*(?:это\s)?/)[1] || rec.genus_word;
  let domains = gl.id ? await helper('domain_of', { id: gl.id }) : [];
  if (!domains.length) {
    // Род не узнан — область по определению: роды-кандидаты из подсказки и их области.
    const g0 = await helper('genera', { domain: 'dom:world', hint });
    for (const g of g0.slice(0, 3)) for (const d of await helper('domain_of', { id: g.id })) if (!domains.some((x) => x.id === d.id)) domains.push(d);
  }
  if (!domains.length) { rec.result = `на проверку: область не выводится (род «${rec.genus_word}»)`; say(`на проверку — не знаю, к какой области отнести (род «${rec.genus_word}»)`, 'review'); return rec; }
  domains = domains.slice(0, 4);
  const genera = [];
  for (const d of domains) for (const g of await helper('genera', { domain: d.id, hint })) if (!genera.some((x) => x.id === g.id)) genera.push(g);
  // Род, названный словом, — первым: по нему выведена область, а уточнить его модель может выбором ниже по меню.
  if (gl.id) { const k = genera.findIndex((x) => x.id === gl.id); const n = k >= 0 ? genera.splice(k, 1)[0] : { id: gl.id, ...(await helper('name', { id: gl.id })) }; genera.unshift({ id: gl.id, name: n.name, where: n.where || '' }); }
  const gopts = genera.slice(0, 10);
  // Род отвлечённый — без меню связей (только род и область).
  const gWhere = gl.id ? String((await helper('name', { id: gl.id })).where || '') : '';
  const opts = ABSTRACT_GENUS.test(`${rec.genus_word} ${gWhere}`) ? [] : await linkPart('', gl.id || '');

  // 3. Приговор одним ответом.
  const v = await askJson(`Понятие «${title}»: ${rec.text}

Род — какой из вариантов (0 — ничего не подходит):
${menu(gopts.map((x) => x.where.includes('←') ? `${x.name} (${x.where})` : x.name))}

Область знания (0 — ничего не подходит):
${menu(domains.map((d) => d.name))}
${opts.length ? `\nПо каждой связи — номер верного утверждения или 0.\n\n${linkMenu(opts)}\n` : ''}
Ответ: {"genus": номер, "domain": номер${opts.length ? `, "links": [ровно ${opts.length} чисел]` : ''}}`,
  { type: 'object', required: ['genus', 'domain', ...(opts.length ? ['links'] : [])], properties: { genus: int(gopts.length), domain: int(domains.length),
    ...(opts.length ? { links: { type: 'array', minItems: opts.length, maxItems: opts.length, items: int(9) } } : {}) } }, { concept: name, lane, maxTokens: 80 });
  if (!v) { rec.result = 'на проверку: Алиса не дала приговор'; say('на проверку — нет приговора', 'review'); return rec; }
  const gk = Number(v.genus), dk = Number(v.domain);
  if (!(gk > 0 && gk <= gopts.length) || !(dk > 0 && dk <= domains.length)) { rec.result = 'на проверку: род или область не выбраны'; say('на проверку — род или область не выбраны', 'review'); return rec; }
  rec.genus = gopts[gk - 1].id; rec.domain = domains[dk - 1].id;
  // 4. Сверка: род словом и выбранный по меню — в одной цепочке. Выбран более общий — остаётся точный (названный словом),
  // более узкий — уточнение принимается; из другой цепочки — на проверку.
  const rel = gl.id ? await chainRel(gl.id, rec.genus) : 'same';
  if (rel === 'wider') rec.genus = gl.id;
  if (!rel) { rec.result = `на проверку: род словом «${rec.genus_word}» и выбранный «${gopts[gk - 1].name}» расходятся`; say(`на проверку — род «${rec.genus_word}» и «${gopts[gk - 1].name}» расходятся`, 'review'); return rec; }
  rec.links = pickLinks(opts, v.links);

  // Запись под защитой; адрес плохой или занят — запасной из транслита.
  rec.id = String(card.en || '').toLowerCase().replace(/[^a-z_ ]/g, '').trim().replace(/\s+/g, '_').slice(0, 40);
  if (!/^[a-z][a-z0-9_]{2,40}$/.test(rec.id)) rec.id = (await helper('translit', { name })).id;
  let res = await helper('write', { run: RUN, id: rec.id, name, genus: rec.genus, domain: rec.domain, text: rec.text, links: rec.links });
  if (!res.ok && res.errors.some((e) => /адрес занят/.test(e))) { rec.result = `на проверку: адрес занят (возможно, синоним) — ${res.errors.join('; ')}`; say('на проверку — адрес занят, возможно синоним', 'review'); return rec; }
  if (!res.ok && res.errors.some((e) => /адрес/.test(e)) && !res.errors.some((e) => /уже есть/.test(e))) {
    rec.id = `${(await helper('translit', { name })).id}`.slice(0, 40);
    res = await helper('write', { run: RUN, id: rec.id, name, genus: rec.genus, domain: rec.domain, text: rec.text, links: rec.links });
  }
  rec.result = res;
  const gname = gopts.find((x) => x.id === rec.genus)?.name || gopts[gk - 1].name;
  say(res.ok ? `записано ${res.id} — вид «${gname}», область «${domains[dk - 1].name}», связей ${res.links.length}, рассказ ${res.told}` : `не записано: ${res.errors.join('; ')}`, res.ok ? 'ok' : 'skip');
  if (res.ok && VERIFY) await verify(name, lane);
  return rec;
}

/** Алиса проверяет записанное в этом запуске и ещё не решённое (verify_these по метке, с ловушкой). */
async function verify(concept, lane) {
  const b = await helper('verify_these', { source: `alice:${RUN}`, decoys: 1 });
  const real = b.items.filter((x) => !x.decoy);
  if (!real.length) return;
  const lines = b.items.map((it, i) => `${i + 1}. ${it.line}`).join('\n');
  const v0 = await askJson(`Рита записала строки о мире. Проверь каждую по смыслу:\n${lines}\nОтвет: {"verdicts": ["да" или "нет — почему", … по порядку]}`,
    { type: 'object', required: ['verdicts'], properties: { verdicts: { type: 'array', minItems: b.items.length, maxItems: b.items.length, items: { type: 'string' } } } }, { concept, lane, maxTokens: 40 * b.items.length + 40 });
  if (!v0?.verdicts) return;
  const reply = v0.verdicts.map((x, i) => `${i + 1}: ${String(x).trim()}`).join('\n');
  const v = await helper('verify_apply', { items: b.items, reply });
  state.approved = (state.approved || 0) + v.approved; state.flagged = (state.flagged || 0) + v.flagged; state.removed = (state.removed || 0) + v.removed; if (!v.trusted) state.distrusted = (state.distrusted || 0) + 1;
  live('Рита', v.trusted ? `Проверка Алисой: утверждено ${v.approved}, замечаний ${v.flagged}, извлечено ${v.removed}` : `Алиса согласилась с ловушкой — не утверждаю (замечаний ${v.flagged})`, v.trusted ? 'ok' : 'review', concept, lane);
}

// Сделанное — по журналам fill/*.jsonl (общим с alice-fill и рассказами): перезапуск продолжает с места.
const doneNames = () => new Set(readdirSync(FILL).filter((f) => f.endsWith('.jsonl') && f !== 'live.jsonl').flatMap((f) => readFileSync(path.join(FILL, f), 'utf8').split('\n').filter(Boolean).map((l) => { try { const j = JSON.parse(l); return j.name || j.topic; } catch { return null; } })));
const queued = () => new Set(existsSync(QUEUE) ? readFileSync(QUEUE, 'utf8').split('\n').map((x) => x.trim()).filter(Boolean) : []);
const count = (rec) => {
  state.done++;
  if (rec.result?.ok && rec.result.enrich) state.enriched++; else if (rec.result?.ok) state.written++;
  else if (String(rec.result).startsWith('на проверку')) state.review++; else state.skipped++;
};

/** Темы слоя без обзоров у модели: непонятное, пробелы, тонкие, вопросы, непохожие — всё из памяти Риты. */
async function planLocal(layer) {
  const have = new Set([...queued(), ...doneNames()]); const topics = [];
  const add = (xs) => { for (const x of xs) { const t = String(x).toLowerCase().trim(); if (t && !have.has(t)) { have.add(t); topics.push(t); } } };
  try { const un = await helper('unclear', { save: true }); add((await helper('filter', { names: [...un.genus_missing, ...un.concepts].map((x) => String(x).replace(/[«»".:;!()]/g, '').trim().toLowerCase()).filter((x) => x && x.split(' ').length <= 3) })).new); } catch {}
  try { add(await helper('gaps', { limit: 80 })); } catch {}
  try { add((await helper('filter', { names: await helper('qa_topics', { limit: 40 }) })).new); } catch {}
  try { add((await helper('outliers', { limit: 30 })).map((o) => o.name)); } catch {}
  try { add(await helper('thin', { limit: 60 })); } catch {}
  // Каждый слой — конкретные вещи одной сферы у Алисы (D-225a): главный рост словаря — предметы, существа, вещества и места.
  const SPHERES = ['домашние животные', 'дикие звери', 'птицы', 'рыбы и морские животные', 'насекомые', 'деревья', 'цветы и травы', 'овощи и фрукты',
    'еда и блюда', 'напитки', 'посуда', 'мебель', 'одежда и обувь', 'инструменты мастера', 'бытовые приборы', 'части тела', 'органы человека',
    'материалы и вещества', 'металлы и камни', 'транспорт', 'части машины', 'постройки и здания', 'места в городе', 'природные места',
    'небесные тела', 'погодные явления', 'профессии', 'музыкальные инструменты', 'спортивный инвентарь', 'школьные предметы', 'игрушки', 'оружие и доспехи старины'];
  const sphere = SPHERES[(layer - 1) % SPHERES.length];
  const a = await askJson(`Назови пятнадцать разных конкретных вещей из группы «${sphere}» — предметы, существа или вещества, которые можно увидеть или потрогать; существительные в именительном падеже единственного числа, общеизвестные. Ответ: {"names": [ … ]}`,
    { type: 'object', required: ['names'], properties: { names: { type: 'array', maxItems: 15, items: { type: 'string' } } } }, { concept: `сфера: ${sphere}`, maxTokens: 220 });
  const concrete = (await helper('filter', { names: (a?.names || []).map(String) })).new;
  live('Рита', `Из группы «${sphere}» новых: ${concrete.join(', ') || '—'}`, 'plan', `сфера: ${sphere}`);
  // Конкретное — первым, отвлечённое (-ние, -ость…) — в конце слоя.
  const all = [...concrete.filter((x) => !have.has(x)), ...topics];
  const out = [...new Set(all)].sort((x, y) => abstractWord(x) - abstractWord(y));
  live('система', `Слой ${layer}: тем ${out.length} (предметных ${out.filter((x) => !abstractWord(x)).length})`, 'topic', `слой ${layer}`);
  return out;
}

/** Пройти очередь в LANES местах; место берёт следующую свободную тему. */
async function drain(list) {
  const busy = new Set();
  // Из очереди — сначала предметное, отвлечённое (-ние, -ость…) — когда предметного не осталось.
  const next = () => { const done = doneNames(); return (list || [...queued()]).filter((x) => !done.has(x) && !busy.has(x)).sort((x, y) => abstractWord(x) - abstractWord(y))[0]; };
  await Promise.all(Array.from({ length: LANES }, async (_, i) => {
    for (;;) {
      if (stopped()) return;
      const t = next(); if (!t) return;
      busy.add(t); state.current = [...busy].join(', '); saveState();
      try { count(await fastOne(t, LANES > 1 ? i + 1 : null)); }
      catch (e) { appendFileSync(LOG, JSON.stringify({ name: t, run: RUN, mode: 'fast', result: 'ошибка: ' + String(e.message || e).slice(0, 200) }) + '\n'); state.skipped++; state.done++; }
      busy.delete(t); state.current = [...busy].join(', '); saveState();
    }
  }));
}

try { rmSync(path.join(FILL, 'stop')); } catch {}
live('система', `Ускоренное обучение: ${LANES} мест, два запроса на понятие`, 'topic');
saveState();
if (NAMES.length) await drain(NAMES);
else {
  for (let n = 0, layer = 0; (LAYERS === 0 || n < LAYERS) && !stopped(); n++) {
    layer++; state.layer = layer; saveState();
    try {
      await drain();
      if (stopped()) break;
      // Вывод (D-227l): после слоя Рита ищет закономерности в картине мира и пересчитывает следствия.
      try { const inf = await helper('infer_run', { discover: true }); live('система', `Вывод: выведено ${inf.run.derived}, предположений ${inf.run.hypothesis}; закономерностей найдено ${inf.discovered.length}`, 'topic', `слой ${layer}`); } catch {}
      const topics = await planLocal(layer);
      if (topics.length) appendFileSync(QUEUE, topics.join('\n') + '\n');
      else if (!queued().size || ![...queued()].some((x) => !doneNames().has(x))) await new Promise((ok) => setTimeout(ok, 60000));
    } catch (e) {
      live('система', `Слой ${layer}: сбой (${String(e.message || e).slice(0, 200)}) — продолжаю через минуту`, 'topic');
      await new Promise((ok) => setTimeout(ok, 60000));
    }
  }
}
state.status = stopped() ? 'stopped' : 'done'; state.current = null; saveState();
helper.close();
live('система', `Ускоренное обучение ${stopped() ? 'остановлено' : 'закончено'}: понятий ${state.done}, записано ${state.written}, дополнено ${state.enriched}, на проверку ${state.review}, запросов к модели ${state.calls}`, 'topic');
console.log(`Понятий ${state.done}: записано ${state.written}, дополнено ${state.enriched}, на проверку ${state.review}, пропущено ${state.skipped}, в очередь из рассказов ${state.snowball}, запросов к модели ${state.calls}. Журнал: ${LOG}`);
