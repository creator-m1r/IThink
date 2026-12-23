// Курс (D-187m): обучение циклами. В каждом цикле четыре шага:
//   1. начитка — десять лекций Алисы на темы, которых нет в картине мира или которые бедно освещены (course_topics);
//      Рита откладывает лекцию в память (рассказом при понятии) и строит гипотезы — своё чтение и аналогию с видами рода;
//   2. укомплектование — по каждой лекции Алиса пишет псевдокод, Рита сравнивает со своими гипотезами, незнакомое
//      заводит по шифру, третий вариант с ловушками проверяет Алиса (как в alice-parse.mjs);
//   3. ревизия — Алиса смотрит, как тема лежит в памяти целиком: все связи понятия и ловушки; «нет» — замечание,
//      второе «нет» — извлечь; несогласие с базовыми знаниями — только замечание для человека;
//   4. пересказ — Рита пересказывает по памяти, что поняла (фраза на связь), Алиса сверяет со своей лекцией:
//      «нет — почему; верно: …», «пропущено: …»; исправления — на перепроверку. Ошибки пересказа идут в следующий цикл:
//      темы с ошибками получают повторную лекцию, а новые лекции Алиса строит с учётом замеченных слабых мест.
// Между циклами — пакеты проверки отложенного (перепроверка). Останов — файл course/stop (кнопка «Курс»).
//
//   node Rita/tools/alice-course.mjs [--lectures=10] [--cycles=0] [--model=alice] [--db=Rita/var/lab/brain.sqlite]
import { appendFileSync, existsSync, mkdirSync, readFileSync, writeFileSync } from 'node:fs';
import path from 'node:path';
import { fillHelper } from './fill-client.mjs';

const arg = (k, d) => { const a = process.argv.find((x) => x.startsWith(`--${k}=`)); return a ? a.slice(k.length + 3) : d; };
const MODEL = arg('model', 'alice');
const DB = arg('db', 'Rita/var/lab/brain.sqlite');
const LECTURES = Number(arg('lectures', 10));
const CYCLES = Number(arg('cycles', 0));
const LAB = path.dirname(DB);
const FILL = path.join(LAB, 'fill');
const CDIR = path.join(LAB, 'course');
const LIVE = path.join(FILL, 'live.jsonl');
const RUN = `course-${new Date().toISOString().replace(/[:.]/g, '-').slice(0, 19)}`;
const OLLAMA = process.env.OLLAMA_HOST || 'http://127.0.0.1:11434';
mkdirSync(FILL, { recursive: true }); mkdirSync(CDIR, { recursive: true });
const env = { ...process.env, RITA_MEMORY_DIR: process.env.RITA_MEMORY_DIR || path.join(LAB, 'memory') };
const helper = fillHelper(DB, env);
const stopped = () => existsSync(path.join(CDIR, 'stop'));
const live = (concept, who, text, kind = 'say') => appendFileSync(LIVE, JSON.stringify({ at: new Date().toISOString(), run: RUN, concept, who, kind, text: String(text) }) + '\n');
const FIELDS = 'род, часть, материал, состав, назначение, место, умеет, ест, работает_в, использует, входит_в, свойство';
let DOMAINS = 'биология, техника, быт';

async function ask(prompt, temperature = 0.3) {
  for (let i = 0; i < 6 && !stopped(); i++) {
    try {
      const r = await fetch(`${OLLAMA}/api/chat`, { method: 'POST', signal: AbortSignal.timeout(300000), body: JSON.stringify({ model: MODEL, stream: false, options: { temperature, num_ctx: 4096 },
        messages: [{ role: 'system', content: 'Ты — Алиса, учитель Риты. Ты читаешь ей лекции, разбираешь их в строгий псевдокод, проверяешь её память и пересказы. Пиши по-русски, точно и по существу.' }, { role: 'user', content: prompt }] }) }).then((x) => x.json());
      if (r.message?.content) return String(r.message.content).trim();
    } catch {}
    await new Promise((ok) => setTimeout(ok, 3000 * (i + 1)));
  }
  return '';
}

let st = { cycle: 0, lectures: 0, built: 0, written: 0, wrong: 0, revised: 0, rev_flagged: 0, rev_removed: 0, retold: 0, retell_ok: 0, retell_wrong: 0, retell_fixed: 0, retell_missing: 0, distrusted: 0, cycles: [], weak: [] };
try { st = { ...st, ...JSON.parse(readFileSync(path.join(CDIR, 'state.json'), 'utf8')) }; } catch {}
const save = () => writeFileSync(path.join(CDIR, 'state.json'), JSON.stringify({ ...st, run: RUN, updated: new Date().toISOString() }));

/** 1. Лекция: тема, задание с учётом прошлых ошибок, запись в память, гипотезы. */
async function lecture(cycle, i, t) {
  const C = `курс ${cycle}: ${t.topic}`;
  const focus = t.repeat ? `\nВ прошлый раз Рита ошиблась так: ${t.repeat}. Построй лекцию так, чтобы эти ошибки исправить: прямо скажи, как верно.` : '';
  const weak = st.weak.length ? `\nСлабые места Риты, о которых помни: ${st.weak.slice(-4).join('; ')}.` : '';
  const text = (await ask(`Прочитай Рите лекцию о понятии «${t.topic}» — 1200–1500 знаков, сплошным текстом без заголовков и списков.\nСкажи: что это такое (к какому более общему понятию относится), из чего состоит, где встречается или находится, для чего нужно, что умеет или как работает, с чем связано; приведи примеры. Простые полные предложения; определения в виде «X — это Y».${focus}${weak}`, 0.5)).replace(/[#*_`]+/g, '').replace(/\s+/g, ' ').trim();
  if (text.length < 300) return null;
  live(C, 'Алиса', text, 'say');
  let concept = t.concept;
  // Темы нет в картине мира — шифр места самой темы.
  if (!concept) {
    let cipher = await ask(`Рите незнакомо понятие «${t.topic}». Напиши его шифр — куда поместить в картину мира:\nшифр: ${t.topic} | род: ближайшее более общее понятие (не «понятие», «предмет», «объект») | область: ${DOMAINS} | связи: поле = значение; поле = значение\nПоля связей: ${FIELDS}.\n\nЛекция: ${text}`);
    live(C, 'Алиса', cipher || '(нет ответа)', 'say');
    let made = await helper('parse_cipher', { reply: cipher, run: RUN, topic: t.topic });
    // Не понят или род слишком общий — ещё раз, строго по образцу.
    if (!made.made.length && made.failed.every((x) => /не понят|общий|незнаком/.test(x.why || 'не понят'))) {
      cipher = await ask(`Ответь одной строкой строго по образцу, ничего больше.\nОбразец: шифр: кардиология | род: наука | область: медицина | связи: входит_в = медицина; назначение = лечить\nТеперь для «${t.topic}»:`, 0.1);
      live(C, 'Алиса', cipher || '(нет ответа)', 'say');
      made = await helper('parse_cipher', { reply: cipher, run: RUN, topic: t.topic });
    }
    live(C, 'Рита', made.made.length ? `Завела понятие по шифру: ${made.made.map((x) => `${x.name} (род — ${x.genus})`).join(', ')}` : `Не завела понятие: ${made.failed.map((x) => x.why).join('; ') || 'шифр не понят'}`, made.made.length ? 'self' : 'check');
    concept = made.made[0]?.id || null;
    if (!concept) { st.failed = [...new Set([...(st.failed || []), t.topic])].slice(-300); }   // не завелось — в следующие циклы не брать
  }
  const id = `${RUN}|${cycle}|${i}`;
  const stored = await helper('lecture_store', { id, cycle, topic: t.topic, concept, why: t.why, text, run: RUN });
  if (!stored.concept) return null;
  live(C, 'Рита', `Отложила лекцию в память. Мои гипотезы: ${stored.hyp.length ? stored.hyp.join('; ') : 'пока никаких'}`, 'check');
  st.lectures++;
  return { id, topic: t.topic, concept: stored.concept, text, C };
}

/** 2. Укомплектование: псевдокод Алисы, сравнение с гипотезами Риты, шифры, третий вариант, проверка. */
async function build(L) {
  const name = L.topic;
  const code = await ask(`Разбери лекцию о «${name}» в псевдокод — как программист описывает объект.\nКаждая строка: ${name}.поле = значение (или другой предмет из лекции). Поля: ${FIELDS}.\nЗначение — одно-два слова в именительном падеже; назначение и умеет — глагол в неопределённой форме. Несколько значений — через запятую.\nПосле каждой строки — стрелка и слова лекции, из которых она взята: «${name}.часть = лезвие ← нож состоит из лезвия и рукояти». Если в лекции этого прямо нет, а это твой вывод — «← вывод». Без других пояснений.\n\nЛекция: ${L.text}`, 0.2);
  if (!code) return {};
  live(L.C, 'Алиса', code, 'say');
  let cmp = await helper('parse_compare', { concept: L.concept, text: L.text, code, hyp: true });
  const unknown = [...new Set(cmp.unbound.map((u) => u.value).filter(Boolean))].slice(0, 6);
  if (unknown.length) {
    const ciphers = await ask(`Рите незнакомы понятия: ${unknown.join(', ')}. Для каждого напиши шифр:\nшифр: понятие | род: более общее понятие | область: ${DOMAINS} | связи: поле = значение; поле = значение\nПоля связей: ${FIELDS}. Если это признак или действие, а не предмет, — шифр не пиши.\n\nЛекция: ${L.text}`);
    const made = await helper('parse_cipher', { concept: L.concept, reply: ciphers, run: RUN });
    if (made.made.length) { live(L.C, 'Рита', `По шифру завела: ${made.made.map((x) => x.name).join(', ')}`, 'self'); cmp = await helper('parse_compare', { concept: L.concept, text: L.text, code, hyp: true }); }
  }
  live(L.C, 'Рита', `Сверяю с гипотезами: совпало ${cmp.both}, только у Алисы ${cmp.alice_only} (из текста ${cmp.alice_only_text ?? '—'}), только у меня ${cmp.rita_only}; гипотез по аналогии ${cmp.hyp.length}`, 'check');
  if (!cmp.third.length) return {};
  const lines = cmp.third.map((t, i) => `${i + 1}. ${t[3]}`).join('\n');
  const reply = await ask(`Рита укомплектовала тему «${name}» так:\n${lines}\n\nЛекция: ${L.text}\n\nПроверь каждую строку по смыслу. Ответ — по строке на номер: «1: да» или «1: нет — где ошибка и почему; верно: Предмет.поле = значение». Без других слов.`, 0.2);
  const r = await helper('parse_apply', { concept: L.concept, run: RUN, text: L.text, code, rita: cmp.rita, third: cmp.third, reply, both: cmp.both, alice_only: cmp.alice_only, rita_only: cmp.rita_only });
  if (!r.trusted) { st.distrusted++; live(L.C, 'Рита', 'Алиса приняла ловушку — укомплектованию не верю, ничего не записываю', 'check'); }
  st.built++; st.written += r.written + r.confirmed; st.wrong += r.wrong;
  live(L.C, 'Рита', `Укомплектовала: записала ${r.written + r.confirmed} (на перепроверку ${r.recheck || 0}), ошибок ${r.wrong}${r.fixed ? `, исправила по Алисе ${r.fixed}` : ''}`, r.wrong ? 'check' : 'self');
  // Журнал слабых мест (D-183m): пропуски — сами, свои отвергнутые строки и гипотезы — Алиса называет вид и слабое место.
  const weak = [];
  const missText = cmp.alice_only_text ?? cmp.alice_only;   // вывод Алисы — не пропуск (D-189m)
  if (r.trusted && missText > 0) weak.push({ kind: 'пропуск', example: cmp.third.filter((t) => t[4] === 'Алиса' && !t[6]).slice(0, 3).map((t) => `${t[3]}${t[5] ? ` ← ${t[5]}` : ''}`).join('; '), note: `не выделила из лекции ${missText} из ${cmp.both + missText}`, concept: L.concept });
  const mine = r.trusted ? (r.lessons || []).filter((l) => l.from !== 'Алиса') : [];
  if (mine.length) {
    const list = mine.map((l, i) => `${i + 1}. ${l.line} — ${l.why || 'неверно'}`).join('\n');
    const kinds = await ask(`Вот ошибки Риты при укомплектовании темы «${name}»:\n${list}\n\nДля каждой назови вид ошибки из списка: местоимение, значение слова, вид связи, род, лишнее, форма слова, нелепость, гипотеза (неверный перенос с похожего). И одной фразой — какое слабое место мышления Риты за этим стоит. Ответ — по строке: «1: вид — слабое место».`, 0.2);
    for (const l of kinds.split('\n')) { const m = l.match(/^\s*(\d+)\s*[.:)]\s*([^—–-]+?)\s*[—–-]\s*(.+)$/); if (m && mine[+m[1] - 1]) weak.push({ kind: m[2], example: mine[+m[1] - 1].line, note: m[3].trim(), concept: L.concept }); }
  }
  if (weak.length) await helper('weak_save', { items: weak, source: `alice:course:${RUN}` });
  const hypOk = (r.by_origin?.['гипотеза']?.ok || 0), hypNo = (r.by_origin?.['гипотеза']?.no || 0);
  return { written: r.written + r.confirmed, wrong: r.wrong, hypOk, hypNo };
}

/** 3. Ревизия темы в памяти. */
async function revise(L) {
  const b = await helper('revise_pick', { concept: L.concept });
  if (!b.items.length) return {};
  const lines = b.items.map((it, i) => `${i + 1}. ${it.line}`).join('\n');
  const reply = await ask(`Вот как тема «${L.topic}» лежит в памяти Риты. Проверь каждую строку по смыслу (поля: ${FIELDS}).\n${lines}\n\nОтвет — по строке на номер: «1: да» или «1: нет — почему». Без других слов.`, 0.2);
  if (!reply) return {};
  const r = await helper('verify_apply', { items: b.items, reply });
  st.revised++; st.rev_flagged += r.flagged; st.rev_removed += r.removed;
  live(L.C, 'Рита', `Ревизия: в памяти ${b.items.filter((x) => !x.decoy).length} строк; ${r.trusted ? `утверждено ${r.approved}, замечаний ${r.flagged}, извлечено ${r.removed}` : 'Алиса приняла ловушку — ревизии не верю'}`, r.trusted ? 'self' : 'check');
  return r;
}

/** 4. Пересказ по памяти и разбор Алисой. → ошибки для следующего цикла */
async function retell(L) {
  const t = await helper('retell', { concept: L.concept });
  if (!t.sentences.length) { live(L.C, 'Рита', 'Пересказать пока нечего — в памяти о теме ничего не легло', 'check'); return { repeat: 'Рита ничего не запомнила о теме' }; }
  const text = t.sentences.map((x) => `${x.n}. ${x.text}`).join('\n');
  live(L.C, 'Рита', `Пересказываю, что поняла:\n${text}`, 'ask');
  const reply = await ask(`Рита пересказала, что поняла из твоей лекции о «${L.topic}»:\n${text}\n\nТвоя лекция: ${L.text}\n\nПроверь каждую фразу по смыслу: верна ли связь, а не гладкость слов («встречается» или «используется» вместо «находится» — не ошибка). Ответ — по строке на фразу, повторив её: «1. <фраза> — да» или «1. <фраза> — нет — почему; верно: Предмет.поле = значение». Затем строками «пропущено: Предмет.поле = значение» — главное из лекции, чего в пересказе нет (не больше трёх). Поля: ${FIELDS}. Без других слов.`, 0.2);
  live(L.C, 'Алиса', reply || '(нет ответа)', 'say');
  const r = await helper('retell_apply', { concept: L.concept, sentences: t.sentences, reply, run: RUN });
  st.retold++; st.retell_ok += r.ok; st.retell_wrong += r.wrong; st.retell_fixed += r.fixed; st.retell_missing += r.missing;
  live(L.C, 'Рита', `Пересказ: верно ${r.ok}, ошибок ${r.wrong}${r.removed ? ` (извлечено ${r.removed})` : ''}, исправлено ${r.fixed}, добавлено пропущенного ${r.missing}`, r.wrong ? 'check' : 'self');
  return r.wrong ? { repeat: r.notes.slice(0, 3).join('; ') } : {};
}

async function verifyPending(max = 6) {
  for (let i = 0; i < max && !stopped(); i++) {
    const b = await helper('verify_pick', { limit: 20, decoys: 4 });
    if (!b.items.length) return;
    const lines = b.items.map((it, k) => `${k + 1}. ${it.line}`).join('\n');
    const reply = await ask(`Проверь строки о мире. Поля: ${FIELDS}.\n${lines}\n\nОтвет — по строке на номер: «1: да», если верно по смыслу, или «1: нет — почему». Без других слов.`, 0.2);
    if (!reply) return;
    const r = await helper('verify_apply', { items: b.items, reply });
    live('курс: перепроверка', 'Рита', `Перепроверка: утверждено ${r.approved}, замечаний ${r.flagged}, извлечено ${r.removed}${r.trusted ? '' : ' — пакету не верю (ловушка)'}; осталось ${b.left}`, r.trusted ? 'self' : 'check');
  }
}

try { DOMAINS = [...new Set((await helper('domains', {})).map((d) => d.name).filter((x) => x && !x.startsWith('dom:')))].join(', '); } catch {}
let repeats = [];   // темы с ошибками пересказа — повторная лекция в следующем цикле
for (let c = 1; (CYCLES === 0 || c <= CYCLES) && !stopped(); c++) {
  try {
    st.cycle++;
    const cycle = st.cycle;
    const fresh = await helper('course_topics', { n: LECTURES - repeats.length, exclude: [...repeats.map((r) => r.topic), ...(st.failed || [])] });
    const topics = [...repeats.map((r) => ({ topic: r.topic, concept: r.concept, why: 'повтор после пересказа', repeat: r.repeat })), ...fresh].slice(0, LECTURES);
    live('курс', 'система', `Цикл ${cycle}: ${topics.length} лекций — ${topics.map((t) => `${t.topic} (${t.why})`).join(', ')}`, 'topic');
    const lectures = [];
    for (const [i, t] of topics.entries()) { if (stopped()) break; const L = await lecture(cycle, i + 1, t); if (L) lectures.push(L); save(); }
    live('курс', 'система', `Цикл ${cycle}: начитано ${lectures.length} лекций — укомплектование`, 'topic');
    const sum = { cycle, lectures: lectures.length, written: 0, wrong: 0, hypOk: 0, hypNo: 0, retell_ok: st.retell_ok, retell_wrong: st.retell_wrong };
    for (const L of lectures) { if (stopped()) break; const b = await build(L); sum.written += b.written || 0; sum.wrong += b.wrong || 0; sum.hypOk += b.hypOk || 0; sum.hypNo += b.hypNo || 0; L.build = b; save(); }
    live('курс', 'система', `Цикл ${cycle}: ревизия памяти`, 'topic');
    for (const L of lectures) { if (stopped()) break; L.rev = await revise(L); save(); }
    live('курс', 'система', `Цикл ${cycle}: пересказ`, 'topic');
    repeats = [];
    for (const L of lectures) {
      if (stopped()) break;
      const r = await retell(L);
      if (r.repeat) repeats.push({ topic: L.topic, concept: L.concept, repeat: r.repeat });
      await helper('lecture_done', { id: L.id, stats: { build: L.build, revise: L.rev, retell: r } });
      save();
    }
    // Повторов — не больше трети цикла и не больше двух на тему: не выучилось за два повтора — ждёт человека.
    st.repeated = st.repeated || {};
    repeats = repeats.filter((r) => (st.repeated[r.topic] = (st.repeated[r.topic] || 0) + 1) <= 2).slice(0, Math.floor(LECTURES / 3));
    const retold = await helper('weak_stats', {});
    st.weak = retold.slice(0, 4).map((k) => `${k.kind}: ${k.examples[0]?.note || ''}`.slice(0, 160));
    await verifyPending();
    // Экзамен (D-188m): двести постоянных вопросов — мера того, на что Рита отвечает; кривая по циклам.
    try { const ex = await helper('exam', { run: `${RUN}|${cycle}` }); const A = ex.by_set?.A || {}, B = ex.by_set?.B || {};
      sum.exam = { ok: ex.ok, unknown: ex.unknown, wrong: ex.wrong, a: A.ok || 0, b: B.ok || 0 };
      live('курс', 'система', `Экзамен после цикла ${cycle}: верно ${ex.ok} из ${ex.total} (A, перенос: ${A.ok || 0}; B, пройденное: ${B.ok || 0}), «не знаю» ${ex.unknown}, ошибок ${ex.wrong}`, 'topic'); } catch {}
    sum.repeats = repeats.length; sum.retell_ok = st.retell_ok - sum.retell_ok; sum.retell_wrong = st.retell_wrong - sum.retell_wrong;
    st.cycles = [...st.cycles, sum].slice(-50);
    live('курс', 'система', `Цикл ${cycle} закончен: лекций ${sum.lectures}, записано ${sum.written}, ошибок укомплектования ${sum.wrong}, гипотез подтверждено ${sum.hypOk} из ${sum.hypOk + sum.hypNo}, пересказ: верно ${sum.retell_ok}, ошибок ${sum.retell_wrong}; на повтор — ${repeats.length} тем`, 'topic');
    save();
  } catch (e) { live('курс', 'система', `Курс: сбой (${String(e.message || e).slice(0, 150)}) — продолжаю`, 'topic'); await new Promise((r) => setTimeout(r, 15000)); }
}
save();
helper.close();
