// Алиса пишет картину мира Риты напрямую (Rita/docs/25-READING.md, раздел 7): система предлагает — модель выбирает —
// Рита проверяет и записывает самоизученным с меткой alice:<запуск>. Модели всё подаётся маленькими шагами с
// примерами: один вопрос — один ответ (номер или короткая строка).
//
// Новое понятие:
//   1. текст — 3–4 предложения, первое — определение «X — это …»; Рита читает определение: спорит с картиной мира
//      (несовместимые роды) — понятие не пишется, уходит на проверку;
//   2. область — по дереву шаг за шагом, у каждого варианта — примеры понятий, которые в нём уже лежат;
//   3. род — из предложенных системой (с цепочкой родов); «ничего не подходит» — модель называет род словом, и если его
//      нет в картине мира, понятие уходит на проверку, а не пишется наугад;
//   4. адрес — английское имя (не годится — запасной из транслита);
//   5. связи — с понятиями, названными в тексте, по меню;
//   6. карточка — модель сверяет итог по пунктам: неверный род или область — на проверку, неверная связь — убирается;
//   7. запись — Rita/tools/fill-helper.php write под защитой (только вставки со своей меткой, D-154).
// Понятие уже есть — только дополнение: рассказ и новые связи; род, область и записанное не трогаются.
//
//   node Rita/tools/alice-fill.mjs --names="пульсар,квазар" [--file=список.txt] [--model=alice] [--db=…] [--run=id]
//   node Rita/tools/alice-fill.mjs --queue=Rita/var/lab/fill/queue.txt   — очередь: по одному, с продолжением после перезапуска
// Журнал — Rita/var/lab/fill/<run>.jsonl; записанное — во вкладке лаборатории «Самоизученное» (источник «Алиса»).
import { execFileSync } from 'node:child_process';
import { appendFileSync, mkdirSync, readFileSync, writeFileSync, readdirSync, existsSync, rmSync } from 'node:fs';
import path from 'node:path';
import { fillHelper } from './fill-client.mjs';

const arg = (k, d) => { const a = process.argv.find((x) => x.startsWith(`--${k}=`)); return a ? a.slice(k.length + 3) : d; };
const MODEL = arg('model', 'alice');
const DB = arg('db', 'Rita/var/lab/brain.sqlite');
const RUN = arg('run', new Date().toISOString().replace(/[:.]/g, '-').slice(0, 19));
const names = [...arg('names', '').split(','), ...(arg('file') ? readFileSync(arg('file'), 'utf8').split('\n') : [])].map((x) => x.trim()).filter(Boolean);
const OLLAMA = process.env.OLLAMA_HOST || 'http://127.0.0.1:11434';
const LOG = path.join(path.dirname(DB), 'fill', `${RUN}.jsonl`);
mkdirSync(path.dirname(LOG), { recursive: true });

const env = { ...process.env, RITA_MEMORY_DIR: process.env.RITA_MEMORY_DIR || path.join(path.dirname(DB), 'memory') };
const helper = fillHelper(DB, env);

const SYSTEM = `Ты — Алиса, учитель Риты. Рита — думающая машина: её память — картина мира, где у каждого понятия есть род (что это за вещь), область знания и связи с другими понятиями.
Ты помогаешь записывать новые понятия. Система задаёт вопросы по одному и предлагает варианты.
Правила:
— когда просят номер, отвечай только числом, например: 3;
— если ни один вариант не подходит, отвечай: 0;
— пиши по-русски, просто и точно, как в энциклопедии для школьника; числа — словами, без латиницы и скобок;
— не выдумывай: если не уверена, выбирай 0.`;

// Живая лента для страницы переписки (лаборатория, /alice): кто говорит, что, о каком понятии.
const LIVE = path.join(path.dirname(LOG), 'live.jsonl');
let NOW = null;
const live = (who, text, kind = 'say') => appendFileSync(LIVE, JSON.stringify({ at: new Date().toISOString(), run: RUN, concept: NOW, who, kind, text: String(text) }) + '\n');

async function ask(prompt) {
  live('Рита', prompt, 'ask');
  let r = null;
  // Ollama перезапускается или занят — ждать и повторять (до пяти минут), не падать.
  for (let i = 0; i < 10 && !r; i++) {
    try {
      r = await fetch(`${OLLAMA}/api/chat`, { method: 'POST', signal: AbortSignal.timeout(300000), body: JSON.stringify({ model: MODEL, stream: false, options: { temperature: 0.2, num_ctx: 4096 },
        messages: [{ role: 'system', content: SYSTEM }, { role: 'user', content: prompt }] }) }).then((x) => x.json());
      if (r.error) throw new Error(r.error);
    } catch (e) { r = null; await new Promise((ok) => setTimeout(ok, 3000 * (i + 1))); }
  }
  const a = String(r?.message?.content || '').trim();
  live('Алиса', a || '(молчит)');
  return a;
}
const numOf = (text, max) => { const m = String(text).match(/-?\d+/); const k = m ? Number(m[0]) : -1; return k >= 0 && k <= max ? k : -1; };
/** Номер из ответа; не понятно — переспросить один раз короче. */
async function askNum(prompt, max) {
  let a = await ask(prompt), k = numOf(a, max);
  if (k < 0) { a = await ask(`${prompt}\n\nНапиши только одно число от 0 до ${max}.`); k = numOf(a, max); }
  return { answer: a, k };
}
const menu = (items) => items.map((x, k) => `${k + 1}. ${x}`).join('\n');

const DOMAINS = (await helper('domains'));
const kids = (id) => DOMAINS.filter((d) => d.parent === id);
const domName = (id) => DOMAINS.find((d) => d.id === id)?.name || id;
const say = (rec, line) => { appendFileSync(LOG, JSON.stringify(rec) + '\n'); console.log(line); live('итог', line.replace(/^[^:]+: /, ''), rec.result?.ok ? 'ok' : String(rec.result).startsWith('на проверку') ? 'review' : 'skip'); };

async function fillOne(name) {
  const rec = { name, run: RUN };
  NOW = name; live('система', `Новое задание: «${name}»`, 'topic');
  const found = (await helper('lookup', { name }));
  if (found.rejected) { rec.result = 'извлечено раньше — не пишу снова'; say(rec, `${name}: извлечено раньше — пропущено`); return rec; }
  if (!found.known) { rec.result = 'слова нет в словаре Риты'; say(rec, `${name}: слова нет в словаре Риты — пропущено`); return rec; }

  // 1. Текст.
  rec.text = await ask(`Напиши 3–4 коротких предложения о понятии «${name}».\nПервое предложение — определение: «${found.name || name} — это …».\nПример для понятия «комета»: «Комета — это небольшое небесное тело из льда и пыли. Она летает вокруг Солнца. Возле Солнца у кометы появляется хвост.»`);
  const first = rec.text.split(/(?<=[.!?])\s+/)[0] || '';

  // Понятие уже есть — только дополнить: рассказ и новые связи.
  if (found.id) {
    rec.mode = 'enrich';
    rec.links = await chooseLinks(name, rec, found.id);
    rec.result = (await helper('write', { run: RUN, enrich: found.id, text: rec.text, links: rec.links }));
    say(rec, `${name}: уже есть (${found.where}) — дополнено: связей ${rec.result.links?.length ?? 0}, рассказ ${rec.result.told ?? 0}`);
    return rec;
  }

  // Рита читает определение: спор с картиной мира — на проверку.
  rec.check = (await helper('check', { text: first }));
  live('Рита', `Читаю определение: «${first}» — ${({ known: 'это я уже знаю', def: 'понятно, род из моей картины мира', review: 'похоже на образ или род мне незнаком', conflict: 'спорит с тем, что я знаю', told: 'поняла как рассказ', unbound: 'такого понятия у меня ещё нет' })[rec.check.status] || 'не до конца поняла'}.`, 'check');
  if (rec.check.status === 'conflict') { rec.result = 'на проверку: определение спорит с картиной мира'; say(rec, `${name}: на проверку — «${first}» спорит с картиной мира`); return rec; }

  // 2. Область — по дереву, с примерами.
  let dom = 'dom:world'; rec.domain_steps = [];
  for (let depth = 0; depth < 4; depth++) {
    const opts = kids(dom); if (!opts.length) break;
    const here = dom !== 'dom:world' ? `\n0. Понятие общее для всех этих ветвей — оставить «${domName(dom)}»` : '';
    const { answer, k } = await askNum(`Понятие «${name}»: ${first}\nК какой области знания оно относится? Выбери самую подходящую ветвь.\n${menu(opts.map((d) => `${d.name}${d.examples.length ? ` (там уже есть: ${d.examples.join(', ')})` : ''}`))}${here}\nОтветь номером.`, opts.length);
    rec.domain_steps.push(answer);
    if (k <= 0) break;
    dom = opts[k - 1].id;
  }
  rec.domain = dom;
  if (dom === 'dom:world') { rec.result = 'на проверку: область не выбрана'; say(rec, `${name}: на проверку — область не выбрана`); return rec; }

  // 3. Род — из предложенных; «ничего не подходит» — назвать словом.
  const hint = first.split(/\s[—–-]\s*(?:это\s)?/)[1] || '';
  const genera = (await helper('genera', { domain: dom, hint }));
  const g = await askNum(`Понятие «${name}»: ${first}\nЧто это за вещь — какой у неё род? Род — более общее понятие: у кометы род «небесное тело», у молотка — «инструмент».\n${menu(genera.map((x) => x.where.includes('←') ? `${x.name} (${x.where})` : x.name))}\n0. Ничего не подходит\nОтветь номером.`, genera.length);
  rec.genus_answer = g.answer;
  if (g.k > 0) rec.genus = genera[g.k - 1].id;
  else {
    const word = (await ask(`Назови род понятия «${name}» одним-двумя словами в именительном падеже, без пояснений. Например, для «кометы» — «небесное тело».`)).replace(/[.«»"]/g, '').trim();
    const l = (await helper('lookup', { name: word }));
    rec.genus_word = word;
    if (!l.id) { rec.result = `на проверку: рода «${word}» нет в картине мира`; say(rec, `${name}: на проверку — рода «${word}» нет в картине мира`); return rec; }
    rec.genus = l.id;
  }

  // 4. Адрес.
  rec.id = (await ask(`Как по-английски называется «${name}»? Напиши в виде snake_case: строчные латинские буквы и подчёркивания, одно-три слова. Пример: «чёрная дыра» — black_hole.`)).toLowerCase().replace(/[^a-z_ ]/g, '').trim().replace(/\s+/g, '_').slice(0, 40);
  if (!/^[a-z][a-z0-9_]{2,40}$/.test(rec.id)) rec.id = (await helper('translit', { name })).id;

  // 5. Связи.
  rec.links = await chooseLinks(name, rec, '');

  // 6. Карточка — сверка итога по пунктам.
  const gname = genera.find((x) => x.id === rec.genus)?.name || (await helper('lookup', { name: rec.genus_word || '' })).name || rec.genus;
  const items = [`«${name}» — это вид: ${gname}`, `область знания: ${domName(dom)}`];
  const card = await ask(`Проверь запись о понятии «${name}» перед сохранением:\n${menu(items)}\nЕсли всё верно, ответь: да.\nЕсли есть ошибки, перечисли номера неверных пунктов через запятую, например: 2, 4.`);
  rec.card = card;
  const wrong = /^\s*да\b/i.test(card) ? [] : [...card.matchAll(/\d+/g)].map((m) => Number(m[0])).filter((k) => k >= 1 && k <= items.length);
  if (wrong.includes(1) || wrong.includes(2)) { rec.result = `на проверку: Алиса сомневается в пунктах ${wrong.join(', ')}`; say(rec, `${name}: на проверку — Алиса сомневается в роде или области`); return rec; }

  // 7. Запись под защитой; адрес занят — запасной.
  let res = (await helper('write', { run: RUN, id: rec.id, name, genus: rec.genus, domain: dom, text: rec.text, links: rec.links }));
  // Адрес занят другим понятием — возможно, это синоним («заболевание» — «болезнь»): не плодить дубликат.
  const taken = !res.ok && res.errors.map((e) => e.match(/адрес занят: (obj:\S+)/)?.[1]).find(Boolean);
  if (taken) {
    const other = (await helper('name', { id: taken }));
    const same = await ask(`«${name}» и «${other.name}» — это одно и то же понятие (синонимы)? Ответь одним словом: да или нет.`);
    rec.synonym = { of: taken, answer: same };
    if (/^\s*да/i.test(same)) { rec.result = `на проверку: синоним понятия «${other.name}» (${taken})`; say(rec, `${name}: на проверку — синоним «${other.name}»`); return rec; }
  }
  if (!res.ok && res.errors.some((e) => /адрес/.test(e)) && !res.errors.some((e) => /уже есть/.test(e))) {
    rec.id = `${(await helper('translit', { name })).id}_${rec.id}`.slice(0, 40);
    res = (await helper('write', { run: RUN, id: rec.id, name, genus: rec.genus, domain: dom, text: rec.text, links: rec.links }));
  }
  rec.result = res;
  // Рита проверяет себя: спросить её о записанном — отвечает ли она новым знанием.
  if (res.ok) { rec.rita = await ritaAsk(`Что такое ${name}?`); live('Рита', `Проверяю себя — «Что такое ${name}?» → ${rec.rita}`, 'self'); }
  say(rec, `${name}: ${res.ok ? `записано ${res.id} — вид «${gname}», область «${domName(dom)}», связей ${res.links.length}, рассказ ${res.told}` : 'не записано: ' + res.errors.join('; ')}${rec.rita ? ` · Рита: ${rec.rita}` : ''}`);
  return rec;
}

// Очередь (--queue=файл): имя на строку; Алиса берёт по одному, пока очередь не кончится или не появится файл stop.
// Сделанное — по журналам Rita/var/lab/fill/*.jsonl: перезапуск продолжает с места. Состояние — state.json.
const QUEUE = arg('queue');
const FILL = path.dirname(LOG);
const state = { run: RUN, model: MODEL, status: 'running', started: new Date().toISOString(), done: 0, written: 0, enriched: 0, review: 0, skipped: 0, current: null };
const saveState = () => writeFileSync(path.join(FILL, 'state.json'), JSON.stringify({ ...state, updated: new Date().toISOString() }));
const doneNames = () => new Set(readdirSync(FILL).filter((f) => f.endsWith('.jsonl')).flatMap((f) => readFileSync(path.join(FILL, f), 'utf8').split('\n').filter(Boolean).map((l) => { try { return JSON.parse(l).name; } catch { return null; } })));
const count = (rec) => {
  state.done++;
  if (rec.result?.ok && rec.result.enrich) state.enriched++; else if (rec.result?.ok) state.written++;
  else if (String(rec.result).startsWith('на проверку')) state.review++; else state.skipped++;
};
if (QUEUE) {
  try { rmSync(path.join(FILL, 'stop')); } catch {}
  for (;;) {
    if (existsSync(path.join(FILL, 'stop'))) { state.status = 'stopped'; break; }
    const done = doneNames();
    const next = (existsSync(QUEUE) ? readFileSync(QUEUE, 'utf8').split('\n') : []).map((x) => x.trim()).find((x) => x && !done.has(x));
    if (!next) { state.status = 'done'; break; }
    state.current = next; saveState();
    try { count(await fillOne(next)); } catch (e) { appendFileSync(LOG, JSON.stringify({ name: next, run: RUN, result: 'ошибка: ' + e.message }) + '\n'); state.skipped++; state.done++; }
  }
  state.current = null; saveState();
} else {
  for (const name of names) count(await fillOne(name));
}
helper.close();
console.log(`Записано ${state.written}, дополнено ${state.enriched}, на проверку ${state.review}, пропущено ${state.skipped}. Журнал: ${LOG}`);

async function ritaAsk(text) {
  try { return (await helper('rita', { text, session: `alice-check-${RUN}` })).reply; } catch { return null; }
}

/** Связи с понятиями, названными в тексте: по каждому кандидату — готовые утверждения в перемешанном порядке (маленькая
 *  модель тянется к первым пунктам), затем каждое выбранное — отдельный вопрос «верно или неверно». → [[rel, id]] */
async function chooseLinks(name, rec, self) {
  rec.cand = (await helper('nouns', { text: rec.text, self })).slice(0, 6);
  if (!rec.cand.length) return [];
  const opts = (await helper('linkopts', { name, cands: rec.cand.map((c) => c.id), self, genus: rec.genus || '' })).filter((o) => o.sentences.length);
  const out = []; rec.links_answer = []; rec.link_text = {};
  for (const o of opts) {
    const order = o.sentences.map((x, k) => [((k + 1) * 2654435761 + name.length * 97 + o.id.length * 31) % 1000, x]).sort((p, q) => p[0] - q[0]).map((p) => p[1]);
    const { answer, k } = await askNum(`Понятие «${name}». В тексте упомянуто «${o.name}»${o.genus ? ` (это ${o.genus})` : ''}.\nКакое утверждение верно?\n0. Ни одно не верно или связь не прямая\n${menu(order.map((x) => x[1]))}\nОтветь номером.`, order.length);
    rec.links_answer.push(`${o.name}: ${answer}`);
    if (k <= 0) continue;
    const [rel, text] = order[k - 1];
    let v = await ask(`Верно ли утверждение: «${text}»?\nОтветь одним словом: верно или неверно.`);
    // Ответ не по делу («4» — номер из прошлого вопроса): переспросить один раз; снова не ясно — не записывать.
    if (!/^\s*(верно|неверно|не верно)/i.test(v)) v = await ask(`Только одно слово — «верно» или «неверно». Утверждение: «${text}».`);
    rec.links_answer.push(`  проверка «${text}»: ${v}`);
    if (/^\s*верно/i.test(v)) { out.push([rel, o.id]); rec.link_text[`${rel} ${o.id}`] = text; }
  }
  return out;
}
