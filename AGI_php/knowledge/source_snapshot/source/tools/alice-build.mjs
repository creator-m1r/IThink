// Алиса строит картину мира Риты напрямую (Rita/docs/25-READING.md, раздел 15; D-231l) — вместо пошаговой записи понятия
// двумя запросами (alice-fast.mjs). За шаг — одна область картины мира: Алиса видит, какие понятия в ней есть, какие роды
// и какие связи (строками «кошка.часть = лапа»), и одним ответом строгим JSON достраивает: до 6 новых понятий (род — из
// понятий Риты) и до 12 новых связей. Записывается сразу защищённой записью (fill-helper write: только новое, только
// существующие роды, верный тип значения связи) со статусом self и источником alice:direct, без меню и переспросов.
// Всё записанное Алисой — её отдельный файл Rita/memory/alice/alice.sql: он разворачивается у всех машин и уходит в
// GitHub вместе с остальным выученным. Ход — лента /alice, итоги — build/state.json; остановка — файл build/stop.
//
//   node Rita/tools/alice-build.mjs [--model=alice] [--db=Rita/var/lab/brain.sqlite] [--steps=0 — без конца] [--file=Rita/memory/alice/alice.sql]
//                                  [--mode=concepts — только понятия: определение и род, без связей; область — по роду]
//                                  [--mode=quality — понятия и связи с проверкой: Алиса предлагает, затем сама же строгим
//                                   «ДА/НЕТ» проверяет каждый род и каждую связь; пишется только прошедшее]
//
// Режим quality (D-482m, замер E-196m на 281 связи с вердиктами Claude): Алиса плохо сочиняет связи (верна половина),
// но строгий вопрос «верно ли утверждение?» отбирает хорошо: род — без ложных (24 из 24), «работает в» — 12 из 13,
// «назначение» — 6 из 8; плохо — «часть» (`входит_в`, 10 из 15) и «свойство» (1 из 3): эти поля ей не даются.
// Ожидаемая точность записанных связей — около 93 % (было 52 %); пропуск верного — цена точности.
//
// Режим concepts (D-481m, разбор E-193m/E-194m): определения и роды у Алисы почти всегда верны, а связи и области —
// наполовину шум. В этом режиме модель просят только о новых понятиях (до 10 за шаг), связей не спрашивают, а область
// берётся только по роду из картины мира: нет области у рода — понятие не пишется (раньше бралась обходимая область,
// и «прокуратура» попадала в астрономию).
import { appendFileSync, existsSync, mkdirSync, readFileSync, writeFileSync, rmSync } from 'node:fs';
import path from 'node:path';
import { fillHelper } from './fill-client.mjs';

const arg = (k, d) => { const a = process.argv.find((x) => x.startsWith(`--${k}=`)); return a ? a.slice(k.length + 3) : d; };
const MODEL = arg('model', 'alice');
const DB = arg('db', 'Rita/var/lab/brain.sqlite');
const STEPS = Number(arg('steps', 0));
const FILE = arg('file', 'Rita/memory/alice/alice.sql');
const MODE = arg('mode', '');
const ONLY_CONCEPTS = MODE === 'concepts';
const QUALITY = MODE === 'quality';
// Поля, которые Алиса проверяет надёжно (E-196m); «входит_в», «свойство», «состав» и непроверенные — не даются.
const QUALITY_FIELDS = ['часть', 'материал', 'назначение', 'место', 'ест', 'работает_в', 'использует', 'измеряется_в'];
// Утверждение связи для проверки — фраза о двух понятиях (лемма в кавычках, без согласования).
const SAY = { is_a: (s, o) => `${s} — это вид понятия «${o}»`, has_part: (s, o) => `у «${s}» есть часть «${o}»`, made_of: (s, o) => `«${s}» делают из материала «${o}»`,
  used_for: (s, o) => `«${s}» нужен(а) для «${o}»`, lives_in: (s, o) => `«${s}» находится (живёт) в «${o}»`, works_in: (s, o) => `«${s}» работает (применяется) в «${o}»`,
  uses_tool: (s, o) => `«${s}» использует «${o}» как орудие`, measured_in: (s, o) => `«${s}» измеряют в единицах «${o}»`, eats: (s, o) => `«${s}» ест «${o}»` };
const VERIFY_SYS = 'Ты — строгий экзаменатор энциклопедических знаний. Утверждение верно, только если оно правильно по смыслу, направление связи не перевёрнуто, и утверждение конкретно и полезно. Перевёрнутое, расплывчатое, бессмысленное или неточное — НЕТ. Отвечай только ДА или НЕТ.';
async function verify(statement) {
  for (let i = 0; i < 5 && !stopped(); i++) {
    try {
      state.calls++;
      const r = await fetch(`${OLLAMA}/api/chat`, { method: 'POST', signal: AbortSignal.timeout(300000), body: JSON.stringify({ model: MODEL, stream: false,
        format: { type: 'object', required: ['answer'], properties: { answer: { type: 'string', enum: ['ДА', 'НЕТ'] } } },
        options: { temperature: 0, num_predict: 30 }, messages: [{ role: 'system', content: VERIFY_SYS }, { role: 'user', content: `Утверждение: ${statement}.\nВерно ли оно?` }] }) }).then((x) => x.json());
      if (r.error) throw new Error(r.error);
      try { return JSON.parse(r.message.content).answer === 'ДА'; } catch { return /ДА/.test(String(r.message?.content || '')); }
    } catch { await new Promise((ok) => setTimeout(ok, 3000 * (i + 1))); }
  }
  return false;
}
const OLLAMA = process.env.OLLAMA_HOST || 'http://127.0.0.1:11434';
const LAB = path.dirname(DB);
const DIR = path.join(LAB, 'build');
const LIVE = path.join(LAB, 'fill', 'live.jsonl');
const RUN = 'direct';   // источник alice:direct — по нему собирается отдельный файл Алисы
mkdirSync(DIR, { recursive: true }); mkdirSync(path.dirname(LIVE), { recursive: true });
const env = { ...process.env, RITA_MEMORY_DIR: process.env.RITA_MEMORY_DIR || path.join(LAB, 'memory') };
const helper = fillHelper(DB, env);
const stopped = () => existsSync(path.join(DIR, 'stop'));
const live = (domain, who, text, kind = 'say') => appendFileSync(LIVE, JSON.stringify({ at: new Date().toISOString(), run: 'build', concept: `строит: ${domain}`, who, kind, text: String(text) }) + '\n');
const prev = (() => { try { return JSON.parse(readFileSync(path.join(DIR, 'state.json'), 'utf8')); } catch { return {}; } })();
const state = { status: 'running', steps: prev.steps || 0, concepts: prev.concepts || 0, links: prev.links || 0, skipped: prev.skipped || 0, calls: prev.calls || 0, domain: null, pid: process.pid, cursor: prev.cursor || 0 };
// Что Алиса уже предлагала в каждой области (режим quality): не повторять предложенное в прошлых кругах.
const SEEN_FILE = path.join(DIR, 'seen.json');
const seen = (() => { try { return JSON.parse(readFileSync(SEEN_FILE, 'utf8')); } catch { return {}; } })();
const save = () => writeFileSync(path.join(DIR, 'state.json'), JSON.stringify({ ...state, updated: new Date().toISOString() }));

// Поля связей на языке псевдокода Риты (RitaParse::FIELDS) — Алиса пишет поле, система переводит в связь.
const FIELDS = { часть: 'has_part', материал: 'made_of', состав: 'made_from', назначение: 'used_for', место: 'lives_in', умеет: 'can', ест: 'eats',
  работает_в: 'works_in', использует: 'uses_tool', входит_в: 'part_of', свойство: 'has_quality', даёт: 'gives', нуждается_в: 'needs', измеряется_в: 'measured_in' };
const FIELD_LIST = QUALITY ? QUALITY_FIELDS : Object.keys(FIELDS);
const SCHEMA = ONLY_CONCEPTS ? { type: 'object', required: ['concepts'], properties: {
  concepts: { type: 'array', maxItems: 10, items: { type: 'object', required: ['name', 'genus', 'text'], properties: { name: { type: 'string' }, genus: { type: 'string' }, text: { type: 'string' } } } } } }
  : { type: 'object', required: ['concepts', 'links'], properties: {
  concepts: { type: 'array', maxItems: 6, items: { type: 'object', required: ['name', 'genus', 'text'], properties: { name: { type: 'string' }, genus: { type: 'string' }, text: { type: 'string' } } } },
  links: { type: 'array', maxItems: 12, items: { type: 'object', required: ['subj', 'field', 'obj'], properties: { subj: { type: 'string' }, field: { type: 'string' }, obj: { type: 'string' } } } } } };

async function ask(prompt) {
  for (let i = 0; i < 20 && !stopped(); i++) {
    try {
      state.calls++;
      const r = await fetch(`${OLLAMA}/api/chat`, { method: 'POST', signal: AbortSignal.timeout(900000), body: JSON.stringify({ model: MODEL, stream: false, format: SCHEMA,
        options: { temperature: 0.4, num_ctx: 4096, num_predict: 700 }, messages: [
          { role: 'system', content: 'Ты — Алиса, строитель картины мира Риты. Дописываешь только общеизвестные, проверяемые знания, как в школьной энциклопедии. Отвечай только JSON по схеме, по-русски, понятия — в именительном падеже единственного числа.' },
          { role: 'user', content: prompt }] }) }).then((x) => x.json());
      if (r.error) throw new Error(r.error);
      try { return JSON.parse(String(r.message?.content || '').trim()); } catch { return null; }
    } catch { await new Promise((ok) => setTimeout(ok, Math.min(60000, 3000 * (i + 1)))); }
  }
  return null;
}
const low = (x) => String(x || '').toLowerCase().replace(/[«»".:;!?()]/g, '').trim();

async function step(domain) {
  state.domain = domain.name; save();
  const s0 = await helper('survey', { domain: domain.id, sample: 40 });
  // quality: небольшую область показать целиком, большую — выборкой побольше.
  const s = QUALITY ? await helper('survey', { domain: domain.id, sample: s0.count <= 220 ? Math.max(1, s0.count) : 110 }) : s0;
  const seenHere = QUALITY ? (seen[domain.id] || []) : [];
  const genera = (await helper('genera', { domain: domain.id, hint: '' })).map((g) => g.name);
  // quality: каждый шаг — один род области по очереди («виды приборов в астрономии»): узкий вопрос даёт новые понятия,
  // а не уже известные Рите общие слова.
  const gpool = genera.length ? genera : s.genera;
  const focus = QUALITY && gpool.length ? gpool[(seen['#' + domain.id] = ((seen['#' + domain.id] || 0) + 1)) % gpool.length] : null;
  const lines = await helper('domain_links', { domain: domain.id, limit: 25 });
  live(domain.name, 'система', `Алиса смотрит область «${s.name}»: понятий ${s.count}, связей в выборке ${lines.length}`, 'topic');
  const a = await ask(`Картина мира Риты, область «${s.name}».
Понятия области (выборка): ${s.examples.join(', ')}.${seenHere.length ? `
Ты уже предлагала (не повторяй): ${seenHere.slice(-80).join(', ')}.` : ''}
Роды в этой области: ${genera.join(', ') || s.genera.join(', ')}.
Что Рита уже знает (строки «понятие.поле = значение»):
${lines.join('\n') || '—'}

${ONLY_CONCEPTS ? `Дострой картину мира: concepts — до 10 новых общеизвестных понятий именно этой области, которых нет в списке; name — в именительном падеже единственного числа, полностью (со всеми словами, например «шаблон чертежа»); genus — ближайший род из списка родов или из понятий Риты; text — одно точное предложение «X — это …», как в энциклопедии.`
  : QUALITY ? `Дострой картину мира: concepts — до 6 новых понятий этой области${focus ? ` вида «${focus}» (конкретные разновидности, термины, приборы)` : ''}, которых НЕТ в списке понятий выше (не повторяй список; бери менее очевидные, но общеизвестные термины, виды, приборы, процессы); name — полностью, в именительном падеже единственного числа; genus — ближайший род из списка родов; text — одно точное предложение «X — это …», как в энциклопедии.
links — до 12 новых связей, которых нет в строках выше: subj и obj — только понятия из списка выше или твои новые, каждое одним-двумя словами в именительном падеже единственного числа, без пояснений (не «придание вкуса блюдам», а «вкус»); field — одно из: ${FIELD_LIST.join(', ')}.`
  : `Дострой картину мира: concepts — до 6 новых общеизвестных понятий этой области, которых нет в списке; genus — род из списка родов или из понятий Риты; text — одно предложение «X — это …».
links — до 12 новых связей, которых нет в строках выше: subj и obj — понятия Риты или твои новые; field — одно из: ${FIELD_LIST.join(', ')}.`}`);
  if (!a) return;
  live(domain.name, 'Алиса', `Новых понятий ${a.concepts?.length || 0}, связей ${a.links?.length || 0}`, 'say');
  if (QUALITY) { seen[domain.id] = [...new Set([...(seen[domain.id] || []), ...(a.concepts || []).map((c) => low(c.name)).filter(Boolean)])].slice(-200); writeFileSync(SEEN_FILE, JSON.stringify(seen)); }
  // Понятия: только слово словаря Риты, которого ещё нет; род — понятие Риты; область — по роду или эта.
  const made = {};
  for (const c of a.concepts || []) {
    const name = low(c.name); if (!name) continue;
    const f = await helper('filter', { names: [name] });
    if (!f.new.includes(name)) { state.skipped++; live(domain.name, 'Рита', `«${name}»: ${f.known.length ? 'уже есть в картине мира' : 'слова нет в словаре Риты'} — не пишу`, 'skip'); continue; }
    const g = await helper('lookup', { name: low(c.genus) });
    if (!g.id) { state.skipped++; live(domain.name, 'Рита', `«${name}»: рода «${low(c.genus)}» нет в картине мира — не пишу`, 'skip'); continue; }
    // quality: род проверяется строгим вопросом (ошибки вида «скрипичный ключ — устройство» отсекаются).
    if (QUALITY && !(await verify(SAY.is_a(name, g.name)))) { state.skipped++; live(domain.name, 'Алиса', `«${name}» — «${g.name}»: род не подтверждён — не пишу`, 'skip'); continue; }
    // Область: в режиме concepts — обходимая, если она среди областей рода; иначе единственная область рода; у широкого
    // рода («природное явление», «деятельность») несколько областей — понятие не пишется (E-195m: первая попавшаяся
    // область рода давала «адиабатический процесс» в астрономии).
    const gdoms = (await helper('domain_of', { id: g.id })).map((x) => x.id);
    const dom = !(ONLY_CONCEPTS || QUALITY) ? (gdoms[0] || domain.id)
      : gdoms.some((x) => x === domain.id || domain.id.startsWith(x + '.') || x.startsWith(domain.id + '.')) ? domain.id : (gdoms.length === 1 ? gdoms[0] : null);
    if (!dom) { state.skipped++; live(domain.name, 'Рита', `«${name}»: область по роду «${g.name}» неясна — не пишу`, 'skip'); continue; }
    const id = (await helper('translit', { name })).id;
    const res = await helper('write', { run: RUN, id, name, genus: g.id, domain: dom, text: String(c.text || ''), links: [] });
    if (res.ok) { made[name] = res.id; state.concepts++; live(domain.name, 'Рита', `+ ${name} — вид «${g.name}»`, 'ok'); } else state.skipped++;
  }
  // Связи: обе стороны — понятия Риты (или только что записанные); запись дополнением подлежащего.
  const bySubj = {};
  for (const l of ONLY_CONCEPTS ? [] : a.links || []) {
    const rel = FIELDS[l.field]; if (!rel || (QUALITY && !QUALITY_FIELDS.includes(l.field))) { state.skipped++; continue; }
    const sid = made[low(l.subj)] || (await helper('lookup', { name: low(l.subj) })).id;
    const oid = made[low(l.obj)] || (await helper('lookup', { name: low(l.obj) })).id;
    if (!sid || !oid || sid === oid) { state.skipped++; continue; }
    // quality: каждая связь — строгим «ДА/НЕТ»; перевёрнутое и бессмысленное не пишется.
    if (QUALITY) {
      // Понятие найдено по голове фразы («техника живописи» → «техник»): проверять и писать можно только то понятие,
      // чьё имя совпадает с фразой Алисы; проверяется утверждение о найденных понятиях, а не о её словах.
      const sn = low((await helper('name', { id: sid })).name), on = low((await helper('name', { id: oid })).name);
      const words = (x) => x.split(/\s+/).filter(Boolean).length;
      if (!sn || !on || words(sn) !== words(low(l.subj)) || words(on) !== words(low(l.obj))) { state.skipped++; live(domain.name, 'Рита', `связь «${low(l.subj)}.${l.field} = ${low(l.obj)}»: понятие найдено не по всему имени («${sn}», «${on}») — не пишу`, 'skip'); continue; }
      if (SAY[rel] && !(await verify(SAY[rel](sn, on)))) { state.skipped++; live(domain.name, 'Алиса', `связь «${sn}.${l.field} = ${on}» не подтверждена — не пишу`, 'skip'); continue; }
    }
    (bySubj[sid] ||= []).push([rel, oid]);
  }
  for (const [sid, links] of Object.entries(bySubj)) {
    const res = await helper('write', { run: RUN, enrich: sid, text: '', links });
    const n = res.links?.length || 0; state.links += n; state.skipped += links.length - n;
    if (n) live(domain.name, 'Рита', `+ связей ${n}: ${(await helper('name', { id: sid })).name}`, 'ok');
  }
  // Отдельный файл Алисы — всё записанное ею, заново.
  const ex = await helper('direct_export', { path: FILE });
  state.steps++; save();
  live(domain.name, 'итог', `Записано: понятий ${state.concepts}, связей ${state.links}; в файле Алисы строк ${ex.rows}`, 'topic');
}

try { rmSync(path.join(DIR, 'stop')); } catch {}
live('начало', 'система', `Алиса строит картину мира Риты напрямую: область за областью, запись сразу, свой файл ${FILE}${MODE ? ', режим ' + MODE : ''}`, 'topic');
const domains = (await helper('domains', {})).filter((d) => d.id !== 'dom:world');
for (let n = 0; (STEPS === 0 || n < STEPS) && !stopped() && domains.length; n++) {
  const d = domains[state.cursor % domains.length]; state.cursor++;
  try { await step(d); } catch (e) { live(d.name, 'система', `Сбой шага: ${String(e.message || e).slice(0, 150)}`, 'topic'); await new Promise((ok) => setTimeout(ok, 10000)); }
}
state.status = stopped() ? 'stopped' : 'done'; save();
helper.close();
console.log(`Шагов ${state.steps}: понятий ${state.concepts}, связей ${state.links}, отброшено ${state.skipped}, запросов ${state.calls}`);
