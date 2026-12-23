/**
 * Рита собирает книгу из строк страниц (их дают читатель PDF и распознавание скана): строки → колонки → абзацы,
 * заголовки, подписи, таблицы, формулы, сноски, рисунки. Затем выписывает знания: требования с переводом в СИ,
 * ссылки на стандарты, термины и таблицы. Один код для браузера, приложения, телефона и node:test; без DOM и сети.
 *
 *   linesFromItems(items, { gapRatio = 0.25 }) → [{ text, box, size, bold, italic, conf }]
 *       — элементы PDF одной базовой линией (|Δy| < 0,4·h), по x; разрыв больше gapRatio·h — пробел.
 *   buildBook(pages, { title, author, year, source }) → book
 *       book = { title, author, year, source, pageCount, blocks, outline, removed, stats }
 *   extractKnowledge(book) → { requirements, standards, terms, tables }
 *   bookToMarkdown(book) → string
 *
 * Ход buildBook: страницы → медианный кегль книги → удаление колонтитулов и номеров у края (повтор на ≥ 3 страницах)
 * → порядок двух колонок (левая раньше правой) → таблицы (подряд строки с ≥ 2 столбцами) и особые строки (сноска,
 * подпись, заголовок, формула) → абзацы по шагу ≤ 1,6·h, красной строке и кеглю → переносы («роли-» + «коопоры»),
 * но не «из-за», «по-моему», «Н-образный», «22646-77» → блоки, оглавление, счётчики.
 *
 * extractKnowledge: текст каждого блока → предложения → число с единицей и отношением («не менее», «не более», «=»)
 * → СИ (кгс → Н, кгс/см² и ат → МПа, т → кг, см и м → мм); обозначения стандартов; термины («X — это …»,
 * «Под X понимается …»); таблицы с заголовком.
 */

const norm = (s) => String(s ?? '').replace(/\u00ad/g, '').replace(/\s+/g, ' ').trim();
const median = (xs) => {
  const a = xs.filter((x) => Number.isFinite(x)).sort((x, y) => x - y);
  if (!a.length) return 0;
  const m = a.length >> 1;
  return a.length % 2 ? a[m] : (a[m - 1] + a[m]) / 2;
};
const round = (x, d = 6) => { const k = 10 ** d; return Math.round((x + Number.EPSILON) * k) / k; };
const keyOf = (s) => norm(s).toLowerCase().replace(/ё/g, 'е').replace(/\d+/g, '#');
const isNumberText = (s) => /^\s*[-–—]?\s*\d{1,4}\s*[.,]?\s*[-–—]?\s*$/.test(String(s ?? ''));

function normalizeLine(line) {
  if (!line || typeof line !== 'object') return null;
  // Пробелы внутри строки не сжимаются: по ним и по табуляции распознаётся таблица.
  const text = String(line.text ?? line.str ?? '').replace(/\u00ad/g, '').replace(/\r/g, '').replace(/\n/g, ' ').trim();
  if (!text) return null;
  const b = line.box ?? {};
  const size = Number(line.size) || Number(b.h) || 10;
  const h = Number(b.h) || size * 1.2;
  const x = Number(b.x) || 0;
  const y = Number(b.y) || 0;
  const w = Number(b.w) || text.length * size * 0.55;
  return { text, box: { x, y, w, h }, size, bold: !!line.bold, italic: !!line.italic,
    conf: Number.isFinite(Number(line.conf)) ? Number(line.conf) : 1 };
}

function normalizePage(page, i) {
  const lines = (Array.isArray(page?.lines) ? page.lines : []).map(normalizeLine).filter(Boolean);
  const figures = (Array.isArray(page?.figures) ? page.figures : []).map((f, k) => ({
    id: String(f?.id ?? `fig${i + 1}_${k + 1}`),
    box: { x: Number(f?.box?.x) || 0, y: Number(f?.box?.y) || 0, w: Number(f?.box?.w) || 0, h: Number(f?.box?.h) || 0 },
    caption: norm(f?.caption ?? ''),
    svg: f?.svg ?? null,
    image: f?.image ?? null,
  }));
  const width = Number(page?.width) || Math.max(1, ...lines.map((l) => l.box.x + l.box.w), ...figures.map((f) => f.box.x + f.box.w));
  const height = Number(page?.height) || Math.max(1, ...lines.map((l) => l.box.y + l.box.h), ...figures.map((f) => f.box.y + f.box.h));
  return { index: Number.isFinite(Number(page?.index)) ? Number(page.index) : i + 1, width, height, lines, figures };
}

/**
 * Элементы текста PDF ({ str, x, y, w, h, size, font, bold, italic }) → строки. Группа — одна базовая линия
 * (|Δy| < 0,4·h); внутри группы элементы идут по x, при разрыве больше gapRatio·h ставится пробел.
 */
export function linesFromItems(items = [], { gapRatio = 0.25 } = {}) {
  const list = (Array.isArray(items) ? items : [])
    .filter((it) => it && norm(it.str ?? it.text ?? ''))
    .map((it) => ({
      str: String(it.str ?? it.text ?? ''),
      x: Number(it.x) || 0,
      y: Number(it.y) || 0,
      w: Number(it.w) || String(it.str ?? it.text ?? '').length * (Number(it.size) || 10) * 0.55,
      h: Number(it.h) || Number(it.size) || 10,
      size: Number(it.size) || Number(it.h) || 10,
      bold: !!it.bold,
      italic: !!it.italic,
      conf: Number.isFinite(Number(it.conf)) ? Number(it.conf) : 1,
    }));
  if (!list.length) return [];
  list.sort((a, b) => a.y - b.y || a.x - b.x);
  const groups = [];
  for (const it of list) {
    const g = groups.find((x) => Math.abs(it.y - x.base) < 0.4 * Math.max(it.h, x.h));
    if (g) {
      g.items.push(it);
      g.base = median(g.items.map((i) => i.y));
      g.h = median(g.items.map((i) => i.h));
    } else groups.push({ items: [it], base: it.y, h: it.h });
  }
  return groups.map((g) => {
    g.items.sort((a, b) => a.x - b.x);
    const h = median(g.items.map((i) => i.h)) || 10;
    let text = '';
    let right = null;
    for (const it of g.items) {
      if (right !== null && it.x - right > gapRatio * h && !/\s$/.test(text) && !/^\s/.test(it.str)) text += ' ';
      text += it.str;
      right = it.x + it.w;
    }
    const x = Math.min(...g.items.map((i) => i.x));
    const y = Math.min(...g.items.map((i) => i.y));
    const x2 = Math.max(...g.items.map((i) => i.x + i.w));
    const y2 = Math.max(...g.items.map((i) => i.y + i.h));
    return {
      text: norm(text),
      box: { x, y, w: x2 - x, h: y2 - y || h },
      size: median(g.items.map((i) => i.size)) || h,
      bold: g.items.filter((i) => i.bold).length * 2 >= g.items.length,
      italic: g.items.filter((i) => i.italic).length * 2 >= g.items.length,
      conf: Math.min(...g.items.map((i) => i.conf)),
    };
  }).sort((a, b) => a.box.y - b.box.y || a.box.x - b.box.x);
}

/** Убирает колонтитулы (одинаковый текст после замены цифр на # на ≥ 3 страницах) и номера страниц у края. */
function removeRunning(pageList) {
  const top = new Map();
  const bottom = new Map();
  for (const p of pageList) {
    for (const l of p.lines) {
      const cy = l.box.y + l.box.h / 2;
      const at = cy <= p.height * 0.08 ? top : cy >= p.height * 0.92 ? bottom : null;
      if (!at) continue;
      const k = keyOf(l.text);
      if (!at.has(k)) at.set(k, new Set());
      at.get(k).add(p.index);
    }
  }
  const removed = { headers: 0, footers: 0, pageNumbers: 0, hyphens: 0 };
  for (const p of pageList) {
    p.lines = p.lines.filter((l) => {
      const cy = l.box.y + l.box.h / 2;
      const isTop = cy <= p.height * 0.08;
      const isBottom = cy >= p.height * 0.92;
      if (!isTop && !isBottom) return true;
      if (isNumberText(l.text)) { removed.pageNumbers++; return false; }
      const k = keyOf(l.text);
      if (isTop && (top.get(k)?.size ?? 0) >= 3) { removed.headers++; return false; }
      if (isBottom && (bottom.get(k)?.size ?? 0) >= 3) { removed.footers++; return false; }
      return true;
    });
  }
  return removed;
}

/** Две колонки: все строки делятся на левую и правую с промежутком; левая читается раньше. */
function columnsOf(lines, page) {
  if (lines.length < 4) return null;
  const edges = [...new Set(lines.flatMap((l) => [l.box.x, l.box.x + l.box.w]))].sort((a, b) => a - b);
  let best = null;
  for (let i = 1; i < edges.length; i += 1) {
    const cut = (edges[i - 1] + edges[i]) / 2;
    const left = lines.filter((l) => l.box.x + l.box.w <= cut + 1e-6);
    const right = lines.filter((l) => l.box.x >= cut - 1e-6);
    if (left.length < 2 || right.length < 2 || left.length + right.length !== lines.length) continue;
    const gap = Math.min(...right.map((l) => l.box.x)) - Math.max(...left.map((l) => l.box.x + l.box.w));
    if (gap > page.width * 0.04 && (!best || gap > best.gap)) best = { left, right, gap };
  }
  return best;
}

const byYX = (a, b) => a.box.y - b.box.y || a.box.x - b.box.x;
const byXY = (a, b) => a.box.x - b.box.x || a.box.y - b.box.y;

const NUMBER_CELL = /^[-−–—+]?\d+(?:[.,]\d+)?\s*(?:%|мм|см|м|кг|т|шт\.?|об\/мин)?$/i;

/** Строка таблицы → ячейки и x-начала столбцов (приблизительно по доле ширины строки). */
function splitCells(line) {
  const text = String(line.text ?? '').trim();
  if (!text) return null;
  let parts;
  if (/\t/.test(text)) parts = text.split(/\t+/);
  else if (/\s{2,}/.test(text)) parts = text.split(/\s{2,}/);
  else if (/\|/.test(text)) parts = text.split(/\s*\|\s*/);
  else {
    const toks = text.split(/\s+/);
    const numeric = toks.filter((t) => NUMBER_CELL.test(t)).length;
    const title = toks.length <= 8 && toks.every((t) => t.length <= 24 && /^[A-ZА-ЯЁ]/.test(t));
    if (toks.length >= 2 && (numeric >= 2 || title)) parts = toks;
    else return null;
  }
  parts = parts.map((s) => s.trim()).filter(Boolean);
  if (parts.length < 2 || parts.length > 12) return null;
  const starts = [];
  let cursor = 0;
  for (const part of parts) {
    const at = text.indexOf(part, cursor);
    const index = at >= 0 ? at : cursor;
    starts.push(line.box.x + (text.length > 0 ? (index / text.length) * line.box.w : 0));
    cursor = index + part.length;
  }
  return { cells: parts, breaks: starts.slice(1), starts };
}

/** Подряд идущие строки → rows, если у них совпадают столбцы или это одинаковые короткие числовые строки. */
function tableRows(lines) {
  const rows = lines.map(splitCells);
  if (rows.some((r) => !r)) return null;
  const h = median(lines.map((l) => l.box.h)) || 10;
  const tol = 0.5 * h;
  const counts = rows.map((r) => r.cells.length);
  const sameCount = counts.every((n) => n === counts[0]);
  const short = rows.every((r) => r.cells.every((c) => c.length <= 40));
  const numeric = rows.some((r) => r.cells.some((c) => NUMBER_CELL.test(c)));
  const aligned = rows.slice(1).every((r) => r.breaks.filter((b) => rows[0].breaks.some((x) => Math.abs(x - b) <= tol)).length >= 2);
  if (!short) return null;
  if (!(aligned && rows[0].breaks.length >= 2) && !(sameCount && counts[0] >= 2 && numeric)) return null;
  return rows.map((r) => r.cells);
}

const HEADING_PATTERNS = [
  [/^глава(?:\s|$)/i, 1],   // ГЛАВА ПЕРВАЯ, ГЛАВА 3, ГЛАВА IV
  [/^часть(?:\s|$)/i, 1],
  [/^раздел(?:\s|$)/i, 1],
  [/^§\s*\d+/, 2],
  [/^\d+\.\d+\.\d+(?!\d)/, 3],
  [/^\d+\.\d+(?!\d)/, 2],
];

function headingLevel(line, mainSize) {
  const t = line.text;
  if (t.length > 120) return 0;
  for (const [re, level] of HEADING_PATTERNS) if (re.test(t)) return level;
  const big = line.size >= mainSize * 1.15;
  const boldShort = line.bold && t.length < 80 && !/[.!?]$/.test(t);
  if (!big && !boldShort) return 0;
  if (/^[а-яёa-z]/.test(t)) return 0;
  if (line.size >= mainSize * 1.5) return 1;
  return 2;
}

function isCaption(line) {
  return /^(?:Рис\.?|Рисунок|Фиг\.?|Таблица|Табл\.?)\s*\d*/i.test(line.text);
}
function isFigureCaption(line) {
  return /^(?:Рис\.?|Рисунок|Фиг\.?)\s*\d*/i.test(line.text);
}
function isFormula(line) {
  const text = line.text;
  if (/[-–—]$/.test(text)) return false;
  const chars = text.replace(/\s+/g, '');
  if (chars.length < 3) return false;
  if (!/[=+−×/^()]/.test(chars)) return false;
  const marks = chars.match(/[=+−×/^()0-9A-Za-z-]/g)?.length ?? 0;
  const words = text.split(/\s+/).filter((w) => /^[А-Яа-яЁёA-Za-z]{2,}$/.test(w)).length;
  return marks / chars.length > 0.4 && words < 3;
}
function isFootnote(line, page, mainSize) {
  if (line.size >= mainSize * 0.85) return false;
  if (line.box.y + line.box.h / 2 < page.height * (2 / 3)) return false;
  return /^[*¹²³⁴⁵⁶⁷⁸⁹]|^\d{1,2}[).]\s*\S/.test(line.text);
}

// Хвосты, которые после дефиса — самостоятельные части слова («из-за», «по-моему», «кто-то», «пол-литра»).
// Всё остальное на конце строки считаем переносом и склеиваем («на-зывают» → «называют»).
const HYPHEN_TAIL = new Set(['за', 'мной', 'моему', 'твоему', 'нему', 'ней', 'ним', 'нами', 'вами', 'своему', 'своей', 'своих', 'своим', 'либо', 'нибудь', 'то', 'таки', 'ка', 'ни', 'когда', 'что', 'кто', 'где', 'чем', 'чему', 'кому', 'как', 'пол', 'полу', 'гора', 'двое', 'трое']);

/** Настоящий дефис-соединение: «из-за», «по-моему», «Н-образный», «22646-77». Иначе — перенос строки. */
function isTransfer(prev, next) {
  const m = /([A-Za-zА-Яа-яЁё]+)-$/.exec(prev);
  if (!m) return false;
  if (!/^[а-яёa-z]/.test(next)) return false;
  const first = next.split(/[\s,.;:!?()»"'\-]/)[0].toLowerCase();
  if (HYPHEN_TAIL.has(first)) return false;
  const w = m[1];
  if (w.length === 1 && /[A-ZА-ЯЁ]/.test(w)) return false;
  return true;
}

function joinText(text, next) {
  if (isTransfer(text, next)) return { text: text.slice(0, -1) + next, hyphen: true };
  if (/-$/.test(text)) return { text: text + next, hyphen: false };
  if (/[–—]$/.test(text)) return { text: `${text} ${next}`, hyphen: false };
  return { text: `${text} ${next}`, hyphen: false };
}

function boxUnion(lines) {
  const x = Math.min(...lines.map((l) => l.box.x));
  const y = Math.min(...lines.map((l) => l.box.y));
  const x2 = Math.max(...lines.map((l) => l.box.x + l.box.w));
  const y2 = Math.max(...lines.map((l) => l.box.y + l.box.h));
  return { x, y, w: x2 - x, h: y2 - y };
}

function nearestFigure(figures, box) {
  const cx = box.x + box.w / 2;
  const cy = box.y + box.h / 2;
  let best = null;
  let distance = Infinity;
  for (const f of figures) {
    const fx = f.box.x + f.box.w / 2;
    const fy = f.box.y + f.box.h / 2;
    const d = Math.abs(fy - cy) + Math.abs(fx - cx) * 0.25;
    if (d < distance) { distance = d; best = f; }
  }
  return best;
}

/**
 * Таблицы: строки на одной y — ячейки одной строки; подряд ≥3 строки с ≥2 ячейками и совпадающими
 * началами столбцов — таблица. Возвращает { tables, result: Map(line → table) }.
 */
function detectTables(lines, h) {
  const tol = Math.max(2, h * 0.5);
  const groups = [];
  for (let i = 0; i < lines.length;) {
    const y0 = lines[i].box.y; const row = []; let k = i;
    while (k < lines.length && Math.abs(lines[k].box.y - y0) <= tol) { row.push(lines[k]); k += 1; }
    groups.push([...row].sort(byXY));
    i = k;
  }
  // Строка таблицы: несколько линий на одной y ИЛИ одна линия с ячейками через пробелы/табуляции/«|».
  const rowOf = (group) => {
    if (group.length === 1) { const sc = splitCells(group[0]); return sc ? { cells: sc.cells, lines: [group[0]] } : { cells: [norm(group[0].text)], lines: [group[0]] }; }
    return { cells: group.map((l) => norm(l.text)), lines: group };
  };
  const rows = groups.map(rowOf);
  const tables = []; const result = new Map();
  let r = 0;
  while (r < rows.length) {
    const n = rows[r].cells.length;
    if (n < 2) { r += 1; continue; }
    let e = r;
    while (e < rows.length && rows[e].cells.length === n) e += 1;
    if (e - r >= 3) {
      const table = { rows: rows.slice(r, e).map((x) => x.cells), lines: rows.slice(r, e).flatMap((x) => x.lines) };
      tables.push(table);
      for (const l of table.lines) result.set(l, table);
    }
    r = e;
  }
  return { tables, result };
}

export function buildBook(pages = [], { title = '', author = '', year = '', source = '' } = {}) {
  const pageList = (Array.isArray(pages) ? pages : []).map(normalizePage);
  const allLines = pageList.flatMap((p) => p.lines.map((line) => ({ line, page: p.index })));
  const mainSize = median(allLines.map((x) => x.line.size)) || 10;
  const removed = removeRunning(pageList);
  const blocks = [];
  let blockId = 0;
  const low = [];

  for (const x of allLines) if (x.line.conf < 0.6) low.push({ page: x.page, text: x.line.text, conf: x.line.conf });

  const addBlock = (kind, { text = '', level = 0, rows = null, figureId = null, page, box, conf = 1, title: blockTitle }) => {
    const b = { id: `b${++blockId}`, kind, level, text, page, box, rows, figureId, conf: round(Math.max(0, Math.min(1, conf)), 3) };
    if (blockTitle) b.title = blockTitle;
    blocks.push(b);
    return b;
  };

  for (const page of pageList) {
    const col = columnsOf(page.lines, page);
    const ordered = col ? [...col.left.sort(byYX), ...col.right.sort(byYX)] : [...page.lines].sort(byYX);
    const body = ordered.filter((l) => !isFootnote(l, page, mainSize));
    const columnLeft = Math.min(...(body.length ? body : ordered).map((l) => l.box.x));
    const leftByLine = new Map();
    if (col) {
      const leftEdge = Math.min(...col.left.map((l) => l.box.x));
      const rightEdge = Math.min(...col.right.map((l) => l.box.x));
      for (const l of col.left) leftByLine.set(l, leftEdge);
      for (const l of col.right) leftByLine.set(l, rightEdge);
    }
    const columnLeftOf = (line) => leftByLine.get(line) ?? columnLeft;
    const inserted = new Set();

    const addFigure = (f) => {
      if (!f || inserted.has(f.id)) return;
      inserted.add(f.id);
      addBlock('figure', { text: '', page: page.index, box: { ...f.box }, figureId: f.id, conf: 1 });
    };

    const items = ordered.map((line) => {
      if (isFootnote(line, page, mainSize)) return { line, kind: 'footnote' };
      if (isCaption(line)) return { line, kind: 'caption' };
      if (isFormula(line)) return { line, kind: 'formula' };
      const level = headingLevel(line, mainSize);
      if (level) return { line, kind: 'heading', level };
      return { line, kind: null };
    });

    const { result: tableLineMap } = detectTables(body, mainSize);
    const emittedTables = new Set();

    let current = null;
    const flush = () => {
      if (!current) return;
      addBlock('paragraph', { text: current.text, page: page.index, box: boxUnion(current.lines),
        conf: Math.min(...current.lines.map((l) => l.conf)) });
      current = null;
    };

    for (let i = 0; i < items.length;) {
      const it = items[i];
      if (tableLineMap.has(it.line)) {
        const table = tableLineMap.get(it.line);
        if (!emittedTables.has(table)) {
          flush();
          let caption = '';
          for (let j = blocks.length - 1; j >= 0 && j >= blocks.length - 4; j -= 1) {
            const b = blocks[j];
            if (b.kind === 'caption' && /^(?:Таблица|Табл\.?)/i.test(b.text)) { caption = b.text; break; }
            if (b.kind !== 'caption') break;
          }
          addBlock('table', { text: table.rows.map((r) => r.join(' ')).join(' | '), rows: table.rows,
            page: page.index, box: boxUnion(table.lines), conf: Math.min(...table.lines.map((l) => l.conf)), title: caption });
          emittedTables.add(table);
        }
        i += 1;
        continue;
      }

      if (it.kind) {
        flush();
        if (it.kind === 'heading') {
          addBlock('heading', { text: norm(it.line.text), level: it.level, page: page.index, box: { ...it.line.box }, conf: it.line.conf });
        } else if (it.kind === 'caption') {
          if (isFigureCaption(it.line)) {
            const f = nearestFigure(page.figures, it.line.box);
            if (f) {
              addFigure(f);
              addBlock('caption', { text: norm(it.line.text), page: page.index, box: { ...it.line.box }, figureId: f.id, conf: it.line.conf });
            } else addBlock('caption', { text: norm(it.line.text), page: page.index, box: { ...it.line.box }, conf: it.line.conf });
          } else addBlock('caption', { text: norm(it.line.text), page: page.index, box: { ...it.line.box }, conf: it.line.conf });
        } else if (it.kind === 'formula') {
          addBlock('formula', { text: norm(it.line.text), page: page.index, box: { ...it.line.box }, conf: it.line.conf });
        } else {
          addBlock('footnote', { text: norm(it.line.text), page: page.index, box: { ...it.line.box }, conf: it.line.conf });
        }
        i += 1;
        continue;
      }

      if (!current) {
        current = { text: norm(it.line.text), lines: [it.line], last: it.line };
      } else {
        const prev = current.last;
        const h = Math.max(prev.box.h, it.line.box.h);
        const step = it.line.box.y - prev.box.y;
        const sameSize = Math.abs(prev.size - it.line.size) <= Math.max(0.6, 0.06 * Math.max(prev.size, it.line.size));
        const indent = it.line.box.x - columnLeftOf(it.line);
        const continues = sameSize && step >= -0.5 && step <= 1.6 * h && indent <= 1.5 * h;
        if (continues) {
          const joined = joinText(current.text, norm(it.line.text));
          if (joined.hyphen) removed.hyphens += 1;
          current.text = joined.text;
          current.lines.push(it.line);
          current.last = it.line;
        } else {
          flush();
          current = { text: norm(it.line.text), lines: [it.line], last: it.line };
        }
      }
      i += 1;
    }
    flush();
    for (const f of [...page.figures].sort((a, b) => a.box.y - b.box.y)) addFigure(f);
  }

  const outline = blocks.filter((b) => b.kind === 'heading').map((b) => ({ level: b.level, text: b.text, blockId: b.id, page: b.page }));
  return {
    title: String(title ?? ''),
    author: String(author ?? ''),
    year: String(year ?? ''),
    source: String(source ?? ''),
    pageCount: pageList.length,
    blocks,
    outline,
    removed,
    stats: { lines: allLines.length, blocks: blocks.length, lowConfidence: low, lowConfidenceCount: low.length },
  };
}

// ───────────── знания из книги ─────────────
const UNIT_DEFS = [
  ['кгс/см²', 'MPa', 0.0980665], ['кгс/см2', 'MPa', 0.0980665], ['кгс/см^2', 'MPa', 0.0980665],
  ['кгс', 'N', 9.80665],
  ['об/мин', 'об/мин', 1], ['м/с', 'м/с', 1],
  ['МПа', 'MPa', 1], ['кПа', 'MPa', 0.001], ['гПа', 'MPa', 0.0001], ['Па', 'MPa', 1e-6],
  ['кН', 'N', 1000], ['МН', 'N', 1e6], ['Н', 'N', 1],
  ['мг', 'kg', 1e-6], ['кг', 'kg', 1], ['т', 'kg', 1000], ['г', 'kg', 0.001],
  ['дм', 'mm', 100], ['мм', 'mm', 1], ['см', 'mm', 10], ['м', 'mm', 1000],
  ['ат', 'MPa', 0.0980665],
  ['%', '%', 1],
  ['°C', '°C', 1], ['°С', '°С', 1],
];
const UNIT_MAP = new Map(UNIT_DEFS.map(([u, si, f]) => [u.toLowerCase(), { si, f }]));
const UNIT_RE = UNIT_DEFS.map(([u]) => u.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')).sort((a, b) => b.length - a.length).join('|');
const REQ_RE = new RegExp(`(-?\\d+(?:[.,]\\d+)?)\\s*(${UNIT_RE})(?![А-Яа-яЁёA-Za-z0-9²³])`, 'giu');
const PARAM_WORDS = [
  'ширин', 'диаметр', 'длин', 'высот', 'глубин', 'толщин', 'масс', 'вес', 'нагрузк', 'давлен', 'скорост',
  'мощност', 'температур', 'угол', 'радиус', 'зазор', 'прогиб', 'шаг', 'оборот', 'частот', 'производительност',
  'усили', 'момент', 'натяжен', 'плотност', 'объ', 'площад', 'время', 'срок', 'ресурс', 'коэффициент',
];
const STD_RE = /(?<![А-ЯЁA-Za-z])(ГОСТ(?:\s+Р)?|ОСТ|ТУ|СНиП|СП)\s*([0-9A-ZА-ЯЁ]+(?:[.\-–—/][0-9A-ZА-ЯЁ]+)*)/giu;

const sentenceSplit = (text) => String(text ?? '').replace(/\r/g, '')
  .split(/(?<=[.!?])\s+(?=[«"А-ЯЁA-Z0-9])|\n+/)
  .map((s) => s.trim())
  .filter(Boolean);

function relationOf(pre) {
  if (/не\s+(?:менее|меньше)(?:\s+чем)?\s*$/i.test(pre)) return '≥';
  if (/не\s+(?:более|больше)(?:\s+чем)?\s*$/i.test(pre)) return '≤';
  if (/(?:^|[\s(])(?:меньше|менее)(?:\s+чем)?\s*$/i.test(pre)) return '<';
  if (/(?:^|[\s(])(?:больше|более)(?:\s+чем)?\s*$/i.test(pre)) return '>';
  if (/(?:около|примерно|приблизительно)\s*$/i.test(pre)) return '≈';
  return '=';
}

function requirementOf(sentence, m, page, blockId) {
  const value = Number(String(m[1]).replace(',', '.'));
  const rawUnit = String(m[2]);
  const unit = rawUnit.replace(/см2$/i, 'см²').replace(/см\^2$/i, 'см²');
  const def = UNIT_MAP.get(rawUnit.toLowerCase()) ?? UNIT_MAP.get(unit.toLowerCase());
  const preRaw = sentence.slice(0, m.index);
  const pre = preRaw.slice(-60).trimEnd();
  const relation = relationOf(pre);
  let subject = pre
    .replace(/(?:не\s+(?:менее|больше|меньше|более)|(?:меньше|менее|больше|более))(?:\s+чем)?\s*$/i, '')
    .replace(/(?:около|примерно|приблизительно)\s*$/i, '')
    .replace(/[=:]\s*$/, '')
    .replace(/[—–-]\s*$/, '')
    .trim();
  const last = subject.split(/\s+/).pop() ?? '';
  const designation = /^[A-Za-z][A-Za-z0-9]{0,5}$/.test(last) || /^[А-ЯЁ]$/.test(last) || /^[A-ZА-ЯЁ0-9.\-]{2,}$/.test(last);
  let param;
  if (designation) {
    param = last;
    subject = subject.slice(0, Math.max(0, subject.length - last.length)).trim();
  } else {
    const words = subject.toLowerCase().match(/[а-яёa-z0-9-]+/g) ?? [];
    const keyword = words.find((w) => PARAM_WORDS.some((p) => w.startsWith(p)));
    param = keyword ?? last.toLowerCase() ?? 'значение';
  }
  const si = def ? { value: round(value * def.f), unit: def.si } : null;
  return {
    text: sentence,
    page,
    blockId,
    subject,
    param,
    value,
    unit,
    relation,
    si,
  };
}

export function extractKnowledge(book) {
  const requirements = [];
  const standards = [];
  const terms = [];
  const tables = [];
  const blocks = Array.isArray(book?.blocks) ? book.blocks : [];
  const reqSeen = new Set();
  const stdSeen = new Set();
  const termSeen = new Set();

  for (const block of blocks) {
    if (!block || block.kind === 'figure') continue;
    const text = String(block.text ?? '');
    for (const sentence of sentenceSplit(text)) {
      REQ_RE.lastIndex = 0;
      for (const m of sentence.matchAll(REQ_RE)) {
        const req = requirementOf(sentence, m, block.page, block.id);
        const key = `${req.text}|${req.param}|${req.value}|${req.unit}|${req.relation}`;
        if (!reqSeen.has(key)) { reqSeen.add(key); requirements.push(req); }
      }
      const t1 = /^([А-ЯЁA-Z][^—–]{1,80}?)\s+[—–-]\s+это\s+(.+)$/u.exec(sentence);
      if (t1) {
        const term = t1[1].trim();
        const key = `${term}|${block.page}`;
        if (!termSeen.has(key)) { termSeen.add(key); terms.push({ term, definition: t1[2].trim(), page: block.page }); }
      }
      const t2 = /^Под\s+(.+?)\s+понима(?:ется|ются|ют)\s+(.+)$/iu.exec(sentence);
      if (t2) {
        const term = t2[1].trim();
        const key = `${term}|${block.page}`;
        if (!termSeen.has(key)) { termSeen.add(key); terms.push({ term, definition: t2[2].trim(), page: block.page }); }
      }
    }
    for (const m of text.matchAll(STD_RE)) {
      const code = `${m[1]} ${m[2]}`.replace(/\s+/g, ' ').replace(/[–—]/g, '-').trim();
      const key = `${code}|${block.page}`;
      if (!stdSeen.has(key)) { stdSeen.add(key); standards.push({ code, page: block.page }); }
    }
  }

  for (let i = 0; i < blocks.length; i += 1) {
    const b = blocks[i];
    if (b?.kind !== 'table' || !Array.isArray(b.rows)) continue;
    let title = b.title ?? '';
    if (!title) {
      for (let j = i - 1; j >= 0 && j >= i - 4; j -= 1) {
        const p = blocks[j];
        if (p?.kind === 'caption' && /^(?:Таблица|Табл\.?)/i.test(p.text)) { title = p.text; break; }
        if (p?.kind !== 'caption') break;
      }
    }
    tables.push({ title, page: b.page, rows: b.rows.map((r) => [...r]) });
  }

  return { requirements, standards, terms, tables };
}

export function bookToMarkdown(book) {
  const out = [];
  const b = book ?? {};
  if (b.title) out.push(`# ${b.title}`);
  const sub = [b.author, b.year].filter(Boolean).join(', ');
  if (sub) out.push(`*${sub}*`);
  if (b.source) out.push(`Источник: ${b.source}`);
  if (out.length) out.push('');
  const blocks = b.blocks ?? [];
  for (let i = 0; i < blocks.length; i += 1) {
    const block = blocks[i];
    if (!block) continue;
    switch (block.kind) {
      case 'heading':
        out.push(`${'#'.repeat(Math.max(1, Math.min(6, Number(block.level) || 1)))} ${block.text}`);
        break;
      case 'list': {
        const lines = String(block.text ?? '').split(/\n+/).filter(Boolean);
        for (const line of lines) out.push(/^[-*•]\s/.test(line) ? line : `- ${line}`);
        break;
      }
      case 'table': {
        const prev = blocks[i - 1];
        if (block.title && !(prev?.kind === 'caption' && prev.text === block.title)) out.push(`**${block.title}**`);
        const rows = Array.isArray(block.rows) ? block.rows : [];
        if (rows.length) {
          out.push(`| ${rows[0].join(' | ')} |`);
          out.push(`| ${rows[0].map(() => '---').join(' | ')} |`);
          for (const row of rows.slice(1)) out.push(`| ${row.join(' | ')} |`);
        }
        break;
      }
      case 'figure':
        out.push(block.figureId ? `[Рисунок ${block.figureId}]` : '[Рисунок]');
        break;
      case 'caption':
        out.push(`*${block.text}*`);
        break;
      case 'formula':
        out.push('```', String(block.text ?? ''), '```');
        break;
      case 'footnote':
        out.push(`> ${block.text}`);
        break;
      default:
        out.push(String(block.text ?? ''));
    }
    out.push('');
  }
  return `${out.join('\n').replace(/\n{3,}/g, '\n\n').trim()}\n`;
}
