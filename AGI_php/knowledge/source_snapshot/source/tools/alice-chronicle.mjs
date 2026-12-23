// Летопись (D-178m): Алиса непрерывным потоком рассказывает большие истории, Рита читает каждую часть.
// Пять потоков (каналы 6–10 лаборатории), у каждого своя лента:
//   universe      — история Вселенной от Большого взрыва до сегодняшнего дня;
//   universe_back — та же история назад: от сегодняшнего дня к Большому взрыву;
//   evolution     — эволюция жизни на Земле от первых молекул до человека и сегодняшних видов;
//   technology    — технологии, наука и медицина от каменных орудий до сегодняшнего дня;
//   math          — математика от счёта на пальцах до современных разделов.
//   world         — один непрерывный рассказ о мире (D-223a): Вселенная, Земля, жизнь, человек, ремёсла и техника.
// Каждая часть — 700–900 знаков (--chars), продолжает предыдущую по времени. Рита (chronicle_read): знакомое сверяет —
// подтверждено или спорно, новое о знакомом записывает уточнением (самоизученное, метка alice:<запуск>-<поток>-p<часть>),
// незнакомое заводит в картину мира ускоренной записью (alice-fast.mjs; --slow — alice-fill.mjs), до --learn понятий на
// часть; остальное — в запас потока.
// С --verify после каждой части Алиса проверяет записанное из неё (fill-helper verify_these, с ловушкой): «да» —
// знание утверждено (auto:alice-verify), «нет» — замечание, второе «нет» — извлечено; ловушку приняла — пакету не
// верим. Дошла история до конца — следующий проход того же потока, подробнее и о другом. Останов — файл chronicle/stop.
//
//   node Rita/tools/alice-chronicle.mjs [--streams=universe,math] [--chars=800] [--learn=3] [--verify] [--model=alice] [--db=…]
import { appendFileSync, existsSync, mkdirSync, readFileSync, writeFileSync } from 'node:fs';
import { spawn } from 'node:child_process';
import path from 'node:path';
import { fillHelper } from './fill-client.mjs';

const arg = (k, d) => { const a = process.argv.find((x) => x.startsWith(`--${k}=`)); return a ? a.slice(k.length + 3) : d; };
const MODEL = arg('model', 'alice');
const DB = arg('db', 'Rita/var/lab/brain.sqlite');
const LAB = path.dirname(DB);
const FILL = path.join(LAB, 'fill');
const CDIR = path.join(LAB, 'chronicle');
const LIVE = path.join(FILL, 'live.jsonl');
const RUN = `chronicle-${new Date().toISOString().replace(/[:.]/g, '-').slice(0, 19)}`;
const OLLAMA = process.env.OLLAMA_HOST || 'http://127.0.0.1:11434';
const LEARN = Number(arg('learn', 3));
const CHARS = Number(arg('chars', 800));
const VERIFY = process.argv.includes('--verify');
// Длина части: ±15 % от заданной с шагом 50 («250–350 знаков» для 300, «700–900» для 800).
const SIZE = `${Math.round(CHARS * 0.85 / 50) * 50}–${Math.round(CHARS * 1.15 / 50) * 50}`;
mkdirSync(FILL, { recursive: true }); mkdirSync(CDIR, { recursive: true });
const env = { ...process.env, RITA_MEMORY_DIR: process.env.RITA_MEMORY_DIR || path.join(LAB, 'memory') };
const helper = fillHelper(DB, env);
const stopped = () => existsSync(path.join(CDIR, 'stop'));

const STREAMS = {
  universe: { title: 'Вселенная', topic: 'история Вселенной от Большого взрыва до сегодняшнего дня: первые частицы и атомы, звёзды и галактики, Солнце и планеты, Земля, Луна, океаны и атмосфера, жизнь, человек, цивилизация', dir: 'вперёд по времени', start: 'Начни с самого начала — с Большого взрыва.', end: 'сегодняшний день' },
  universe_back: { title: 'Вселенная назад', topic: 'история Вселенной в обратном порядке: от сегодняшнего дня назад через историю людей, появление человека, жизнь на Земле, рождение Солнечной системы, звёзды и галактики к Большому взрыву', dir: 'назад по времени — каждая часть о том, что было раньше предыдущей', start: 'Начни с сегодняшнего дня и иди в прошлое.', end: 'Большой взрыв' },
  evolution: { title: 'Эволюция', topic: 'эволюция жизни на Земле: первые молекулы и клетки, бактерии, водоросли, многоклеточные, растения, грибы, беспозвоночные, рыбы, земноводные, пресмыкающиеся, динозавры, птицы, млекопитающие, приматы, человек и нынешние виды', dir: 'вперёд по времени', start: 'Начни с зарождения жизни на молодой Земле.', end: 'сегодняшний день' },
  technology: { title: 'Технологии', topic: 'развитие технологий, науки и медицины: каменные орудия, огонь, земледелие, металлы, колесо, письмо, механизмы, наука древности, книгопечатание, паровая машина, электричество, лекарства и вакцины, двигатели, радио, компьютеры, космос, интернет', dir: 'вперёд по времени', start: 'Начни с первых каменных орудий.', end: 'сегодняшний день' },
  world: { title: 'Мир', topic: 'большая история мира для Риты: Вселенная и звёзды, Земля, вода и воздух, камни и металлы, растения, животные, тело человека, первые люди, огонь, дом, земледелие, ремёсла, города, письмо, наука, машины, электричество, транспорт, связь, сегодняшний мир', dir: 'вперёд по времени, от простого к сложному', start: 'Начни с рождения Вселенной.', end: 'сегодняшний день' },
  math: { title: 'Математика', topic: 'развитие математики: счёт и числа, цифры, арифметика, дроби, геометрия, теоремы и доказательства, ноль, алгебра и уравнения, координаты, функции, производная и интеграл, вероятность, логика, множества, вычисления', dir: 'вперёд по времени', start: 'Начни со счёта на пальцах и первых чисел.', end: 'сегодняшний день' },
};
const ONLY = arg('streams', Object.keys(STREAMS).filter((s) => s !== 'world').join(',')).split(',').filter((s) => STREAMS[s]);

const live = (stream, who, text, kind = 'say') => appendFileSync(LIVE, JSON.stringify({ at: new Date().toISOString(), run: RUN, concept: `летопись: ${STREAMS[stream].title}`, who, kind, text: String(text) }) + '\n');
const loadState = (s) => { let st; try { st = JSON.parse(readFileSync(path.join(CDIR, `${s}.json`), 'utf8')); } catch { st = { part: 0, round: 1, tail: '', epochs: [], pending: [], stats: {} }; }
  st.stats = { known: 0, refined: 0, conflict: 0, new: 0, learned: 0, checked: 0, approved: 0, flagged: 0, removed: 0, distrusted: 0, ...st.stats }; return st; };
const saveState = (s, st) => writeFileSync(path.join(CDIR, `${s}.json`), JSON.stringify(st));

async function ask(prompt) {
  for (let i = 0; i < 6 && !stopped(); i++) {
    try {
      const r = await fetch(`${OLLAMA}/api/chat`, { method: 'POST', signal: AbortSignal.timeout(300000), body: JSON.stringify({ model: MODEL, stream: false, options: { temperature: 0.6, num_ctx: 4096 },
        messages: [{ role: 'system', content: 'Ты — Алиса, учитель Риты. Ты ведёшь непрерывный рассказ-летопись. Пиши по-русски, простыми полными предложениями, точно и по существу.' }, { role: 'user', content: prompt }] }) }).then((x) => x.json());
      if (r.message?.content) return String(r.message.content).trim();
    } catch {}
    await new Promise((ok) => setTimeout(ok, 3000 * (i + 1)));
  }
  return '';
}

/**
 * Незнакомые понятия — в картину мира: ускоренной записью (alice-fast.mjs: род, область, связи — два запроса к модели
 * на понятие) или, с --slow, пошаговой прямой записью (alice-fill.mjs). Метка части — источник записанного.
 */
const SLOW = process.argv.includes('--slow');
const fill = (names, run = RUN) => new Promise((ok) => {
  const c = spawn('node', [SLOW ? 'Rita/tools/alice-fill.mjs' : 'Rita/tools/alice-fast.mjs', `--names=${names.join(',')}`, ...(SLOW ? [] : ['--lanes=1']), `--model=${MODEL}`, `--db=${DB}`, `--run=${run}`], { stdio: 'ignore', env });
  c.on('exit', ok); c.on('error', ok);
});

async function part(stream) {
  const S = STREAMS[stream], st = loadState(stream);
  const first = st.part === 0 || !st.tail;
  const prompt = `Мы с Ритой ведём непрерывный рассказ — ${S.topic}. Направление — ${S.dir}.${st.round > 1 ? ` Это ${st.round}-й проход той же истории: рассказывай подробнее и о том, чего не было в прошлый раз.` : ''}
${first ? S.start : `Пройденные эпохи: ${st.epochs.slice(-6).join('; ') || '—'}.\nКонец предыдущей части: «${st.tail}»\nПродолжи с этого места, не повторяясь.`}
Напиши следующую часть — ${SIZE} знаков. Первая строка — «Эпоха: …» (когда это было, коротко). Дальше — сплошной текст без заголовков, списков и формул; числа — словами («миллиард лет»). Называй понятия и давай им определения в виде «X — это Y»; говори, из чего состоит, где находится, для чего нужно, что из чего произошло. Если история дошла до конца (${S.end}), в конце напиши одно слово: КОНЕЦ.`;
  const raw = await ask(prompt);
  if (!raw) return;
  // Разметку и формулы — прочь («**Эпоха:**», «$10^{-43}$»); эпоха — до первой точки или конца строки.
  const clean = raw.replace(/[#*_`]+/g, '').replace(/\$[^$]*\$/g, '').replace(/[ \t]+/g, ' ');
  const em = clean.match(/Эпоха:\s*([^\n]{1,200}?)(?:\.\s|\n|$)/);
  const epoch = (em?.[1] || '').replace(/[.()\[\]]+$/g, '').trim().slice(0, 150);
  const done = /КОНЕЦ\.?\s*$/.test(clean);
  const text = (em ? clean.replace(em[0], '') : clean).replace(/КОНЕЦ\.?\s*$/, '').replace(/\s+/g, ' ').trim();
  if (text.length < Math.min(100, CHARS / 3)) return;
  st.part++;
  // Метка части — источник всего, что Рита из неё запишет: по ней проверяется именно эта часть.
  const label = `${RUN}-${stream}-p${st.part}`;
  live(stream, 'Алиса', `${epoch ? `[${epoch}] ` : ''}${text}`);
  // Рита читает: сверяет знакомое, уточняет, отмечает спорное, выписывает незнакомое.
  const r = await helper('chronicle_read', { text, run: label, stream, part: st.part, round: st.round, epoch });
  const c = r.count;
  for (const k of ['known', 'refined', 'conflict', 'new']) st.stats[k] += c[k] || 0;
  for (const x of r.conflicts.slice(0, 2)) live(stream, 'Рита', `Спорно с моей картиной мира: «${x}» — на проверку`, 'check');
  // Что изучать (D-224a): служебные и короткие слова («все», «том» из «в том числе») — нет; предметные понятия — первыми,
  // отвлечённые на -ние/-тие/-ость («расширение», «появление») — в конец: связи у них слабые и спорные.
  const STOP = new Set(['все', 'всё', 'том', 'тот', 'это', 'этот', 'свой', 'весь', 'сам', 'себя', 'один', 'другой', 'каждый', 'который', 'такой', 'время', 'раз', 'часть', 'помощь', 'число', 'множество', 'ряд', 'вид', 'образ', 'случай']);
  const abstract = (x) => /(ние|тие|ость|ство|ация)$/u.test(x);
  const fresh = r.new.filter((x) => x.length >= 4 && !STOP.has(x));
  st.pending = [...new Set([...st.pending.filter((x) => !STOP.has(x) && x.length >= 4), ...fresh])].sort((a, b) => abstract(a) - abstract(b)).slice(0, 60);
  const now = st.pending.splice(0, LEARN);
  live(stream, 'Рита', `Знакомо: ${c.concepts} понятий (${r.known.slice(0, 6).join(', ') || '—'}); подтверждено ${c.known}, уточнено ${c.refined}, спорно ${c.conflict}, непонятно ${c.unclear}. Новое: ${r.new.slice(0, 8).join(', ') || 'нет'}${now.length ? `. Изучаю: ${now.join(', ')}` : ''}.`, c.conflict ? 'check' : 'self');
  if (now.length) { await fill(now, label); st.stats.learned += now.length; }
  if (VERIFY && !stopped()) await verify(stream, st, label);
  st.tail = text.slice(-500);
  if (epoch) st.epochs = [...st.epochs, epoch].slice(-20);
  if (done) { live(stream, 'система', `«${S.title}»: история дошла до конца — проход ${st.round + 1}, подробнее`, 'topic'); st.round++; st.tail = ''; st.epochs = []; }
  saveState(stream, st);
  writeFileSync(path.join(CDIR, 'state.json'), JSON.stringify({ run: RUN, updated: new Date().toISOString(), streams: Object.fromEntries(ONLY.map((s) => { const x = s === stream ? st : loadState(s); return [s, { title: STREAMS[s].title, part: x.part, round: x.round, epoch: x.epochs.at(-1) || null, ...x.stats }]; })) }));
}

/** Алиса проверяет записанное из части: «да» — утверждено, «нет» — замечание или извлечение; ловушка — проверка честности. */
async function verify(stream, st, label) {
  const b = await helper('verify_these', { source: `alice:${label}`, decoys: 1 });
  st.stats.removed += b.removed_by_rules;
  const real = b.items.filter((x) => !x.decoy);
  if (!real.length) { if (b.removed_by_rules) live(stream, 'Рита', `По правилам извлечено ${b.removed_by_rules} — проверять нечего`, 'check'); return; }
  const lines = b.items.map((it, i) => `${i + 1}. ${it.line}`).join('\n');
  live(stream, 'Рита', `Алиса, проверь, что я записала из этой части:\n${lines}`, 'ask');
  const reply = await ask(`Рита записала из твоего рассказа строки о мире. Проверь каждую по смыслу:\n${lines}\n\nОтвет — по строке на номер: «1: да», если верно, или «1: нет — почему», если неверно или бессмысленно. Без других слов.`);
  if (!reply) return;
  live(stream, 'Алиса', reply);
  const v = await helper('verify_apply', { items: b.items, reply });
  st.stats.checked += real.length; st.stats.approved += v.approved; st.stats.flagged += v.flagged; st.stats.removed += v.removed; if (!v.trusted) st.stats.distrusted++;
  live(stream, 'Рита', v.trusted ? `Проверено: утверждено ${v.approved}, замечаний ${v.flagged}, извлечено ${v.removed}${b.items.some((x) => x.decoy) ? `; ловушку ${v.decoys_caught ? 'поймала' : 'пропустила'}` : ''}.`
    : `Алиса согласилась с ловушкой — этому пакету не верю: ничего не утверждаю (замечаний ${v.flagged}).`, v.trusted ? 'ok' : 'review');
}

async function loop(stream) {
  while (!stopped()) {
    try { await part(stream); }
    catch (e) { live(stream, 'система', `Летопись: сбой (${String(e.message || e).slice(0, 150)}) — продолжаю`, 'topic'); await new Promise((r) => setTimeout(r, 15000)); }
  }
}

live(ONLY[0], 'система', `Летопись: потоки ${ONLY.map((s) => STREAMS[s].title).join(', ')}`, 'topic');
await Promise.all(ONLY.map(loop));
helper.close();
