#!/usr/bin/env node
// Рита изучает Википедию в свою отдельную базу знаний (временная память, П-246).
// Статья → чистый текст (API Википедии) → чтение своим мышлением (Rita/tools/read-book.php) → база Rita/var/wiki.
// Понятое пишется самоизученным (статус self, источник self:book:wiki_<статья>:<предложение>); Rita/kb не меняется,
// в постоянную память переносит супервизор (Rita/tools/self-knowledge.php --db=Rita/var/wiki/brain.sqlite).
//
//   node Rita/tools/wiki-study.mjs [--limit=N] [--depth=2] [--links=15] [--lang=ru] [--seeds=файл.txt] [--pause=1500]
//   node Rita/tools/wiki-study.mjs --status        — что прочитано и сколько понято
//   Остановить мягко: touch Rita/var/wiki/STOP (дочитает статью и выйдет). Повторный запуск продолжает очередь.
//
// Обход: от затравочных статей (инженерия и естественные науки) вширь по ссылкам статьи, не глубже --depth;
// не больше --links ссылок со статьи; служебные и списочные страницы пропускаются. Один запрос в 1,5 с.
import { spawnSync } from 'node:child_process';
import { existsSync, mkdirSync, readFileSync, writeFileSync, appendFileSync, rmSync } from 'node:fs';
import path from 'node:path';

const ROOT = new URL('../../', import.meta.url).pathname;
const DIR = path.join(ROOT, 'Rita/var/wiki');
const PAGES = path.join(DIR, 'pages');
const REPORTS = path.join(DIR, 'reports');
const STATE = path.join(DIR, 'state.json');
const LOG = path.join(DIR, 'study.log');
const DB = path.join(DIR, 'brain.sqlite');
const STOP = path.join(DIR, 'STOP');

const opt = Object.fromEntries(process.argv.slice(2).map(a => a.match(/^--([a-z]+)(?:=(.*))?$/)).filter(Boolean).map(m => [m[1], m[2] ?? true]));
const LANG = String(opt.lang || 'ru');
const DEPTH = Number(opt.depth ?? 2);
const LINKS = Number(opt.links ?? 15);
const LIMIT = Number(opt.limit ?? Infinity);
const PAUSE = Number(opt.pause ?? 1500);
const UA = 'RitaWikiStudy/1.0 (research reader; low rate)';

const SEEDS = [
  'Машиностроение', 'Детали машин', 'Сопротивление материалов', 'Теоретическая механика', 'Механизм', 'Машина',
  'Подшипник', 'Подшипник качения', 'Зубчатая передача', 'Редуктор', 'Ремённая передача', 'Цепная передача', 'Вал (техника)',
  'Муфта (техника)', 'Шпоночное соединение', 'Резьбовое соединение', 'Сварка', 'Заклёпочное соединение',
  'Электродвигатель', 'Асинхронный двигатель', 'Насос', 'Компрессор', 'Конвейер', 'Шнековый конвейер', 'Гидропривод',
  'Пневмопривод', 'Двигатель внутреннего сгорания', 'Турбина', 'Теплообменник', 'Сосуд под давлением',
  'Сталь', 'Чугун', 'Алюминий', 'Титан', 'Медь', 'Бронза', 'Полимеры', 'Композиционный материал', 'Термическая обработка',
  'Прочность', 'Твёрдость', 'Модуль Юнга', 'Предел текучести', 'Усталость материалов', 'Коррозия', 'Трение', 'Износ',
  'Механика', 'Кинематика', 'Динамика', 'Статика', 'Термодинамика', 'Теплопередача', 'Гидравлика', 'Гидродинамика',
  'Электричество', 'Электрическая цепь', 'Электромагнетизм', 'Колебания', 'Резонанс',
  'Физика', 'Химия', 'Математика', 'Геометрия', 'Тригонометрия', 'Дифференциальное исчисление', 'Интегральное исчисление',
  'Чертёж', 'Единая система конструкторской документации', 'Допуски и посадки', 'Шероховатость поверхности',
  'Станок', 'Токарный станок', 'Фрезерный станок', 'Литьё', 'Штамповка', 'Аддитивные технологии',
  'Атом', 'Молекула', 'Химический элемент', 'Кристаллическая решётка', 'Энергия', 'Сила', 'Масса', 'Давление', 'Температура',
];

mkdirSync(PAGES, { recursive: true }); mkdirSync(REPORTS, { recursive: true });
const log = (s) => { const line = `[${new Date().toISOString().slice(0, 19)}] ${s}`; console.log(line); appendFileSync(LOG, line + '\n'); };
const load = () => existsSync(STATE) ? JSON.parse(readFileSync(STATE, 'utf8')) : { queue: [], done: {}, failed: {} };
const save = (st) => writeFileSync(STATE, JSON.stringify(st, null, 1));
const sleep = (ms) => new Promise(r => setTimeout(r, ms));
const safe = (t) => t.replace(/[^\p{L}\d_-]+/gu, '_').slice(0, 80);

if (opt.status) {
  const st = load();
  const done = Object.entries(st.done);
  const sum = done.reduce((a, [, d]) => ({ s: a.s + (d.sentences || 0), u: a.u + (d.understood || 0) }), { s: 0, u: 0 });
  console.log(`Прочитано статей: ${done.length}, в очереди: ${st.queue.length}, не вышло: ${Object.keys(st.failed).length}`);
  console.log(`Предложений: ${sum.s}, понято: ${sum.u} (${sum.s ? (100 * sum.u / sum.s).toFixed(1) : 0} %)`);
  for (const [t, d] of done.slice(-10)) console.log(`  ${t}: ${d.understood}/${d.sentences} понято`);
  process.exit(0);
}

async function api(params) {
  const u = `https://${LANG}.wikipedia.org/w/api.php?` + new URLSearchParams({ format: 'json', formatversion: '2', ...params });
  for (let i = 0; i < 3; i++) {
    try {
      const r = await fetch(u, { headers: { 'User-Agent': UA } });
      if (r.status === 429) { await sleep(10000 * (i + 1)); continue; }
      if (!r.ok) return null;
      return await r.json();
    } catch { await sleep(3000); }
  }
  return null;
}

/** Чистый текст статьи и её ссылки на другие статьи (пространство 0). */
async function article(title) {
  const j = await api({ action: 'query', prop: 'extracts|links', explaintext: '1', exsectionformat: 'plain', redirects: '1',
    titles: title, plnamespace: '0', pllimit: '500' });
  const p = j?.query?.pages?.[0];
  if (!p || p.missing || !p.extract) return null;
  const links = (p.links || []).map(l => l.title);
  return { title: p.title, text: p.extract, links };
}

// Разделы, которые не про суть предмета: списки литературы, ссылки, примечания.
const TAIL = /\n(Литература|Ссылки|Примечания|См\. также|Источники|Библиография)\n[\s\S]*$/u;
const SKIP_LINK = /^(Список|Категория|Шаблон|Википедия|Портал|Файл|Справка)|\(значения\)|^\d{1,4}( год)?$|^\d+ (января|февраля|марта|апреля|мая|июня|июля|августа|сентября|октября|ноября|декабря)$/u;

const st = load();
if (!st.queue.length && !Object.keys(st.done).length) {
  const seeds = opt.seeds ? readFileSync(String(opt.seeds), 'utf8').split('\n').map(s => s.trim()).filter(Boolean) : SEEDS;
  st.queue = seeds.map(t => ({ title: t, depth: 0 }));
  save(st);
}
rmSync(STOP, { force: true });
log(`старт: в очереди ${st.queue.length}, прочитано ${Object.keys(st.done).length}, база ${path.relative(ROOT, DB)}`);

let n = 0;
while (st.queue.length && n < LIMIT) {
  if (existsSync(STOP)) { log('стоп по файлу STOP'); break; }
  const { title, depth } = st.queue.shift();
  if (st.done[title] || st.failed[title]) { save(st); continue; }
  const a = await article(title);
  await sleep(PAUSE);
  if (!a) { st.failed[title] = 'нет статьи'; save(st); log(`✗ ${title}: нет статьи`); continue; }
  if (st.done[a.title]) { st.done[title] = { alias: a.title }; save(st); continue; }
  const body = a.text.replace(TAIL, '').trim();
  if (body.length < 400) { st.failed[a.title] = 'короткая'; save(st); continue; }
  const file = path.join(PAGES, `wiki_${safe(a.title)}.txt`);
  writeFileSync(file, `${a.title}\n\n${body}\n`);
  const t0 = Date.now();
  const r = spawnSync('php', ['-d', 'memory_limit=3072M', 'Rita/tools/read-book.php', file, `--db=${DB}`, '--force',
    `--report=${path.join(REPORTS, `wiki_${safe(a.title)}.md`)}`],
    { cwd: ROOT, encoding: 'utf8', timeout: 30 * 60000, maxBuffer: 64 << 20,
      env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_NET: 'off', RITA_MEMORY_DIR: path.join(DIR, 'memory') } });
  const out = `${r.stdout || ''}`;
  const read = Number(out.match(/Прочитано (\d+) предложений/)?.[1] || 0);
  const pct = Number(out.match(/Понято: ([\d.]+)%/)?.[1] || 0);
  if (r.status !== 0 || !read) {
    st.failed[a.title] = String(r.stderr || out).replace(/\s+/g, ' ').slice(-300);
    save(st); log(`✗ ${a.title}: ${st.failed[a.title].slice(0, 160)}`); continue;
  }
  st.done[a.title] = { depth, sentences: read, understood: Math.round(read * pct / 100), sec: Math.round((Date.now() - t0) / 1000), at: new Date().toISOString() };
  if (depth < DEPTH) {
    const fresh = a.links.filter(l => !SKIP_LINK.test(l) && !st.done[l] && !st.failed[l]).slice(0, LINKS);
    for (const l of fresh) if (!st.queue.some(q => q.title === l)) st.queue.push({ title: l, depth: depth + 1 });
  }
  save(st); n++;
  log(`✓ ${a.title}: ${read} предложений, понято ${pct} %, ${st.done[a.title].sec} с; очередь ${st.queue.length}`);
}
log(`финиш: прочитано за запуск ${n}, всего ${Object.keys(st.done).length}, очередь ${st.queue.length}`);
