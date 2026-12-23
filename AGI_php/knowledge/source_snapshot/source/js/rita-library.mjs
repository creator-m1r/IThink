/**
 * Рита и библиотека изделий МИР 4D (assets/js/cad/library/): подшипники, корпуса подшипников, электродвигатели,
 * редукторы, звёздочки, муфты, профили, рельсы, опоры. Модель пишет «корпус подшипника под 6205» или «двигатель
 * габарит 80» — Рита берёт готовую параметрическую модель из библиотеки, а не рисует её брусками.
 *
 *   libraryMatch(text)       — изделие библиотеки во фразе → { entry, family, sized } или null;
 *   resolveLibrary(item)     — id позиции («ucp:UCP205») или запрос («подшипник 6205») → позиция каталога или null;
 *   withLibrary(sorted, text)— разбор фразы: деталь, названная изделием библиотеки, — команда part item=<id>.
 */
// Библиотека подключается снаружи (useLibrary — редактор, тесты, прогон): ядро Риты грузит и открытая страница
// лаборатории, а библиотека тянет за собой ядро B-Rep — ему место только в защищённом хранилище кода.
let LIB = null, ENTRIES = null;
/** lib — { catalogEntries, searchEntries, buildCatalogItem, insertItem } из assets/js/cad/library/lib-core.mjs. */
export function useLibrary(lib) { LIB = lib ?? null; ENTRIES = null; }
export const libraryApi = () => LIB;
const entries = () => (ENTRIES ??= LIB?.catalogEntries?.() ?? []);
const searchEntries = (list, q) => LIB?.searchEntries?.(list, q) ?? [];
const norm = (s) => String(s ?? '').toLowerCase().replace(/ё/g, 'е');

/** Семейства по словам: от частного к общему («корпус подшипника» раньше «подшипника»). */
const FAMILIES = [
  [/корпус(а|ом)? подшипник|подшипников\S* (узел|узла|опор)|узел подшипник|опор\S* подшипник|ucp\s?2\d\d/, 'ucp'],
  [/опор\S* швп|\bb[kf]\s?\d\d/, 'bkbf'],
  [/подшипник|\b62\d\d\b/, 'bearing6200'],
  [/электродвигател|двигател|\bмотор|\bаир\s?\d/, 'motor'],
  [/редуктор|nmrv/, 'worm'],
  [/звездочк/, 'sprocket'],
  [/виброопор|опор\S* регулируем|регулируем\S* опор/, 'foot'],
  [/алюминиев\S* профил|конструкционн\S* профил|профил\S* (40|80)(40|80)\b/, 'alprofile'],
  [/рельс|линейн\S* направляющ|hgr\s?\d/, 'hgr'],
  [/муфт/, 'coupling'],
  // Крепёж — только если строка с него начинается («4 болта М8 в точках…»): «отверстия под болты М8» — не болт.
  [/^(\d+\s+|два |две |три |четыре |шесть |восемь )?болт/, 'iso4017'], [/^(\d+\s+|две |три |четыре |шесть |восемь )?гайк/, 'iso4032'],
  [/^(\d+\s+|две |три |четыре |шесть |восемь )?шайб/, 'iso7089'], [/^(\d+\s+|два |три |четыре |шесть |восемь )?винт/, 'iso4762'],
];

/** Позиция семейства по типоразмеру во фразе; не назван — средняя (sized: false). */
function pickSize(family, t) {
  const list = entries().filter((e) => e.family === family);
  if (!list.length) return null;
  const by = (re, f) => { const m = t.match(re); return m ? list.find((e) => f(e, m)) : null; };
  let e = null;
  if (family === 'bearing6200') e = by(/\b(62\d\d)\b/, (x, m) => x.size === m[1]);
  if (family === 'ucp') e = by(/ucp\s?(2\d\d)/, (x, m) => x.size === `UCP${m[1]}`) ?? by(/\b62(\d\d)\b/, (x, m) => x.size === `UCP2${m[1]}`)
    ?? by(/(?:вал\S*|под вал|ø)\s*(\d{2})\b/, (x, m) => x.size === `UCP2${String(Math.round(Number(m[1]) / 5)).padStart(2, '0')}`);
  if (family === 'motor') {
    e = by(/габарит\S*\s*(\d{2,3})/, (x, m) => x.size.startsWith(`Габарит ${m[1]} `)) ?? by(/аир\s?(\d{2,3})/, (x, m) => x.size.startsWith(`Габарит ${m[1]} `));
    const kw = t.match(/(\d+(?:[.,]\d+)?)\s*квт/);
    if (!e && kw) { const p = Number(kw[1].replace(',', '.')); e = [...list].sort((a, b) => Math.abs(parseFloat(a.size.match(/\(([\d,]+)/)[1].replace(',', '.')) - p) - Math.abs(parseFloat(b.size.match(/\(([\d,]+)/)[1].replace(',', '.')) - p))[0]; }
  }
  if (family === 'worm') e = by(/nmrv\s*0?(\d{2,3})/, (x, m) => x.size === `NMRV ${String(m[1]).padStart(3, '0')}`);
  if (family === 'foot') e = by(/(?:^|[^a-zа-я])[mм]\s?(\d{2})(?!\d)/, (x, m) => x.size === `M${m[1]}`);
  if (family === 'alprofile') e = by(/\b(\d{4})\b/, (x, m) => x.size === m[1]);
  if (family === 'hgr') e = by(/hgr\s?(\d{2})|направляющ\S*\s*(\d{2})/, (x, m) => x.size === `HGR${m[1] ?? m[2]}`);
  if (family === 'bkbf') e = by(/\b(b[kf])\s?(\d{2})/, (x, m) => x.size === `${m[1].toUpperCase()}${m[2]}`);
  if (family === 'sprocket') e = by(/\b0?(\d{1,2})\s?b\b/, (x, m) => x.size.toLowerCase().startsWith(`${m[1].padStart(2, '0')}b`));
  if (['iso4017', 'iso4032', 'iso7089', 'iso4762'].includes(family)) e = by(/(?:^|[^a-zа-я])[mм]\s?(\d{1,2})(?!\d)/, (x, m) => x.size === `M${m[1]}`);
  if (family === 'coupling') e = by(/\bd\s?(\d{2})/, (x, m) => x.size.startsWith(`D${m[1]}`));
  // Общий случай: слово фразы с цифрами — в типоразмере позиции.
  if (!e) { const toks = t.match(/[a-zа-я]*\d+[a-zа-я\d]*/g) ?? []; e = list.find((x) => toks.some((k) => norm(x.size).replace(/\s/g, '').includes(k))) ?? null; }
  return e ? { entry: e, sized: true } : { entry: list[Math.floor((list.length - 1) / 2)], sized: false };
}

export function libraryMatch(text) {
  const t = norm(text);
  for (const [re, family] of FAMILIES) {
    if (!re.test(t)) continue;
    const r = pickSize(family, t);
    if (r) return { ...r, family };
  }
  return null;
}

/** id позиции или запрос словами → позиция каталога. */
export function resolveLibrary(item) {
  const s = String(item ?? '').replace(/_/g, ' ').trim();
  if (!s) return null;
  const exact = entries().find((e) => e.id === s || norm(e.id) === norm(s));
  if (exact) return exact;
  const m = libraryMatch(s);
  if (m) return m.entry;
  return searchEntries(entries(), { q: s })[0] ?? null;
}

const LIB_WORD = /подшипник|двигател|мотор|редуктор|звездочк|опор|профил|рельс|направляющ|муфт|корпус|узел/;

/**
 * Разбор фразы с изделиями библиотеки: в строке, где названо изделие («Корпус подшипника UCP205 в точке (0, 0, 0)»),
 * деталь с этим названием (или единственная деталь строки) становится командой part item=<id>; место (at, on, z) и
 * имя остаются. Строка без детали — команда part добавляется. → sorted с заменёнными командами.
 */
export function withLibrary(sorted, text, kb) {
  if (!kb.commands.has('part')) return sorted;
  const lines = String(text ?? '').split('\n');
  const commands = [...sorted.commands];
  lines.forEach((line, L) => {
    const m = libraryMatch(line);
    if (!m) return;
    // Строка описывает изделие: все её команды (и «отверстие Ø6205» из типоразмера) — одна команда part; место и имя
    // берутся у них.
    const here = commands.map((c, i) => [c, i]).filter(([c]) => c && (c.line ?? 0) === L);
    // Сопряжение называет уже построенные тела («посади вал соосно в корпус подшипника») — нового изделия здесь нет.
    if (here.some(([c]) => c.cmd === 'mate')) return;
    const creates = here.filter(([c]) => kb.commands.get(c.cmd)?.kind === 'create');
    const named = creates.find(([c]) => LIB_WORD.test(norm(c.args?.name ?? ''))) ?? creates[0] ?? null;
    const from = (k) => (named?.[0].args?.[k] !== undefined ? named[0].args[k] : here.map(([c]) => c.args?.[k]).find((v) => v !== undefined));
    const args = { item: m.entry.id };
    for (const k of ['name', 'at', 'on', 'z', 'axis', 'count']) { const v = from(k); if (v !== undefined && !(k === 'name' && !LIB_WORD.test(norm(v)) && !named)) args[k] = v; }
    const cmd = { cmd: 'part', args, score: named?.[0].score ?? 5, total: named?.[0].total ?? 5, margin: named?.[0].margin ?? 5, missing: [], why: { item: `библиотека: ${m.entry.designation}${m.sized ? '' : ' (типоразмер не назван — средний)'}` },
      clause: line, line: L, feats: [], slotFeats: [], alt: [] };
    const first = here.length ? here[0][1] : commands.length;
    for (const [, i] of here) commands[i] = null;
    commands[first] = cmd;
  });
  return { ...sorted, commands: commands.filter(Boolean) };
}

/** Изделие по схеме названо тем же, что изделие библиотеки с явным типоразмером, — берём библиотеку. */
export function preferLibrary(text, prod) {
  const m = libraryMatch(text);
  // Только явное обозначение (6205, UCP205, габарит 80, NMRV 050, 1,5 кВт); «для вала 30» — схема изделия.
  if (!m?.sized || !/\b62\d\d\b|ucp\s?2\d\d|габарит\S*\s*\d|аир\s?\d|nmrv|\d\s*квт/.test(norm(text))) return false;
  // Названо несколько изделий библиотеки (двигатель и редуктор, двигатель и муфта) — это сборка: схема изделия.
  const fams = new Set(FAMILIES.filter(([re]) => re.test(norm(text))).map(([, f]) => f));
  if (fams.has('ucp')) fams.delete('bearing6200'); // корпус подшипника включает подшипник
  if (fams.size > 1) return false;
  return /подшипник|двигател|мотор|редуктор|муфт|звездочк/.test(norm(`${prod.name} ${prod.title}`));
}
