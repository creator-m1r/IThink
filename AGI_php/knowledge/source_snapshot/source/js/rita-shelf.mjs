/**
 * Рита — библиотека книг (док 24, этап s7): поиск по смыслу с цитатой и страницей, знания из книг и
 * применение к изделию только предложением (человек подтверждает). Опора — rita-book (buildBook/extractKnowledge).
 *
 *   createShelf({ books }) → shelf { add, remove, get, list, search, cite, knowledge, serialize }
 *   restoreShelf(json) → shelf
 *   applyToProduct(shelf, product, { kb, text }) → { product, proposals, conflicts, questions }  // ничего не меняет
 *   proposalPhrase(product, proposals) → фраза для rita.product («Конвейер ширина 500, шаг 1200»)
 *
 * Поиск — BM25 по основам слов (stem) с расширением синонимами (SYNONYMS) и по началу слова
 * («ролики» находит «роликоопор»); заголовки весят вдвое; числа с единицами ищутся как есть («89 мм»).
 */
import { normalize, stem } from './rita-text.mjs';
import { SYNONYMS } from './rita-understand.mjs';
import { extractKnowledge } from './rita-book.mjs';

const copy = (x) => (x == null ? null : JSON.parse(JSON.stringify(x)));
const WORD = /[a-zа-яё0-9]+(?:[.,][0-9]+)?/gi;
const wordsOf = (text) => (normalize(text).match(WORD) || []).map((w) => w.replace(/,/g, '.'));
const stemOf = (word) => stem(word);
const canonical = (word) => SYNONYMS[String(word).toLowerCase().replace(/ё/g, 'е')] ?? null;

/** Основы слов текста с расширением синонимов. */
function tokensOf(text) {
  const out = [];
  for (const w of wordsOf(text)) {
    out.push(stemOf(w));
    const c = canonical(w);
    if (c) out.push(stemOf(c));
  }
  return out;
}

function excerpt(text, stems, limit = 300) {
  const t = String(text ?? '');
  if (t.length <= limit) return t;
  const low = t.toLowerCase();
  const at = stems.map((s) => low.indexOf(String(s).slice(0, Math.min(6, String(s).length)))).filter((i) => i >= 0).sort((a, b) => a - b)[0] ?? 0;
  const start = Math.max(0, Math.min(t.length - limit, at - 60));
  return (start > 0 ? '…' : '') + t.slice(start, start + limit).trim() + (start + limit < t.length ? '…' : '');
}

function pageCountOf(book) { return (book?.blocks ?? []).reduce((n, b) => Math.max(n, (b.page ?? 0) + 1), book?.pageCount ?? 0); }

export function createShelf({ books = [] } = {}) {
  const entries = new Map(); // id → { id, book, reqs, meta }
  const postings = new Map(); // stem → Map(blockKey → tf)
  const docs = new Map(); // blockKey → { bookId, blockId, page, isHeading, headingPath, text, len }
  let sortedStems = [];

  const indexBook = (bookId, book) => {
    const blocks = book?.blocks ?? [];
    const stack = [];
    for (const b of blocks) {
      if (b.kind === 'heading') { while (stack.length && stack[stack.length - 1].level >= b.level) stack.pop(); stack.push({ level: b.level, text: b.text }); }
      const headingPath = stack.map((h) => h.text).join(' › ');
      const text = [b.kind === 'heading' ? b.text : b.text, b.rows ? b.rows.map((r) => r.join(' ')).join(' ') : ''].filter(Boolean).join(' ').trim();
      if (!text) continue;
      const key = `${bookId}:${b.id}`;
      const stems = tokensOf(text);
      docs.set(key, { bookId, blockId: b.id, page: b.page ?? 0, isHeading: b.kind === 'heading', headingPath, text });
      const local = new Map();
      for (const s of stems) local.set(s, (local.get(s) ?? 0) + 1);
      let len = 0;
      for (const [s, tf] of local) { len += tf; if (!postings.has(s)) postings.set(s, new Map()); postings.get(s).set(key, tf); }
      docs.get(key).len = len;
    }
  };

  const rebuild = () => { postings.clear(); docs.clear(); for (const { id, book } of entries.values()) indexBook(id, book); sortedStems = [...postings.keys()].sort(); };

  const shelf = {
    add(book, { id = book?.title ? `book-${entries.size + 1}` : `book-${entries.size + 1}` } = {}) {
      entries.set(id, { id, book, reqs: extractKnowledge(book).requirements ?? [] });
      rebuild();
      return id;
    },
    remove(id) { const ok = entries.delete(id); if (ok) rebuild(); return ok; },
    get(id) { return entries.get(id)?.book ?? null; },
    list() { return [...entries.values()].map(({ id, book }) => ({ id, title: book.title ?? '', author: book.author ?? '', year: book.year ?? '', pages: pageCountOf(book), blocks: (book.blocks ?? []).length })); },

    /** Расширение основы до всех индексированных основ, начинающихся с неё («ролик» → «роликоопор»). */
    search(query, { limit = 5, bookIds = null } = {}) {
      const q = tokensOf(query);
      if (!q.length) return [];
      const N = docs.size || 1;
      const avgdl = [...docs.values()].reduce((a, d) => a + (d.len || 0), 0) / N || 1;
      const scores = new Map();
      const expand = (s) => {
        const out = [];
        if (s.length < 2 && !/^\d/.test(s)) return out; // числа — любой длины («89»), слова — от 2
        // бинарный поиск нижней границы и проход по префиксу
        let lo = 0, hi = sortedStems.length;
        while (lo < hi) { const mid = (lo + hi) >> 1; if (sortedStems[mid] < s) lo = mid + 1; else hi = mid; }
        for (let i = lo; i < sortedStems.length && sortedStems[i].startsWith(s); i += 1) out.push(sortedStems[i]);
        return out;
      };
      for (const qs of new Set(q)) {
        for (const s of expand(qs)) {
          const pl = postings.get(s); if (!pl) continue;
          const idf = Math.log(1 + (N - pl.size + 0.5) / (pl.size + 0.5));
          for (const [key, tf] of pl) {
            const d = docs.get(key); if (!d) continue;
            if (bookIds && !bookIds.includes(d.bookId)) continue;
            const w = d.isHeading ? 2 : 1;
            const score = idf * (tf * 2.5) / (tf + 1.5 * (1 - 0.75 + 0.75 * (d.len || 1) / avgdl)) * w;
            scores.set(key, (scores.get(key) ?? 0) + score);
          }
        }
      }
      const top = [...scores.entries()].sort((a, b) => b[1] - a[1]).slice(0, Math.max(0, limit));
      return top.map(([key, score]) => { const d = docs.get(key); return { bookId: d.bookId, title: entries.get(d.bookId)?.book?.title ?? '', page: d.page, blockId: d.blockId, heading: d.headingPath, text: excerpt(d.text, q), score: Math.round(score * 1000) / 1000 }; });
    },

    /** Источник для цитаты: книга, страница, отрывок ≤ 300 знаков. */
    cite(hit) {
      const e = entries.get(hit?.bookId); const book = e?.book ?? {};
      return { title: book.title ?? '', author: book.author ?? '', year: book.year ?? '', page: hit.page, quote: String(hit.text ?? '').slice(0, 300) };
    },

    /** Требования (в СИ) из книг, отобранные по запросу, с книгой и страницей. */
    knowledge(query = '') {
      const q = new Set(tokensOf(query));
      const out = [];
      for (const { id, book, reqs } of entries.values()) {
        for (const r of reqs) {
          if (q.size) { const rt = tokensOf(`${r.subject ?? ''} ${r.text ?? ''}`); if (!rt.some((s) => [...q].some((qq) => s.startsWith(qq) || qq.startsWith(s)))) continue; }
          out.push({ ...r, bookId: id, title: book.title ?? '' });
        }
      }
      return out;
    },

    serialize() { return { format: 'rita-shelf/1', books: [...entries.values()].map(({ id, book }) => ({ id, book })) }; },
  };
  return shelf;
}

export function restoreShelf(json) {
  const data = typeof json === 'string' ? JSON.parse(json) : (json ?? {});
  const shelf = createShelf();
  for (const { id, book } of data.books ?? []) shelf.add(book, { id });
  return shelf;
}

/**
 * Применение знаний книг к изделию — только предложения: params сопоставляются словам-подсказкам
 * rita_product_param (ширина ленты → W, шаг роликоопор → pitch, диаметр ролика → dr). Разные книги дают
 * разное — это конфликт, не среднее. Ничего не применяется само.
 */
export function applyToProduct(shelf, product, { kb, text = '' } = {}) {
  const params = (kb?.tables?.product_param ?? []).filter((p) => p.product === product);
  if (!params.length) return { product, proposals: [], conflicts: [], questions: [] };
  const reqs = shelf.knowledge(text);
  const proposals = [];
  for (const r of reqs) {
    // Сопоставление по роли слова: подсказка должна быть началом слова темы; выигрывает более раннее слово
    // («шаг роликоопор» → шаг/pitch, а не ролик/dr), при равенстве — более длинная подсказка.
    const words = normalize(String(r.subject ?? '')).split(/\s+/).filter(Boolean);
    let best = null, bestPos = Infinity, bestLen = 0;
    for (const p of params) for (const cue of String(p.cues ?? '').split(',')) {
      const c = normalize(cue).trim(); if (!c) continue;
      const pos = words.findIndex((w) => w.startsWith(c));
      if (pos < 0) continue;
      if (pos < bestPos || (pos === bestPos && c.length > bestLen)) { best = p; bestPos = pos; bestLen = c.length; }
    }
    if (!best) continue;
    const value = Number(r.si?.value ?? r.value);
    if (!Number.isFinite(value)) continue;
    proposals.push({ param: best.param, title: best.title_ru, value, unit: r.si?.unit ?? r.unit ?? null, relation: r.relation ?? '=', source: { bookId: r.bookId, title: r.title, page: r.page, quote: String(r.text ?? '').slice(0, 300) }, why: `${r.title ?? 'книга'}, стр. ${(r.page ?? 0) + 1}: «${r.text}»` });
  }
  const byParam = new Map();
  for (const p of proposals) { if (!byParam.has(p.param)) byParam.set(p.param, []); byParam.get(p.param).push(p); }
  const conflicts = [];
  for (const [param, list] of byParam) {
    const values = [...new Set(list.map((p) => p.value))];
    if (values.length > 1) conflicts.push({ param, values: list.map((p) => ({ value: p.value, unit: p.unit, bookId: p.source.bookId, page: p.source.page })) });
  }
  const covered = new Set(proposals.map((p) => p.param));
  const questions = params.filter((p) => !covered.has(p.param)).map((p) => `Книги не дали: ${p.title_ru ?? p.param}. Уточните.`);
  return { product, proposals, conflicts, questions };
}

/** Фраза для Риты из предложений (первое значение каждого параметра; конфликты не мешают). */
export function proposalPhrase(product, proposals) {
  const title = String(product ?? '').charAt(0).toUpperCase() + String(product ?? '').slice(1);
  const seen = new Set(); const parts = [];
  for (const p of proposals ?? []) {
    if (seen.has(p.param)) continue; seen.add(p.param);
    const word = p.title ?? p.param;
    parts.push(`${word} ${Number(p.value)}`);
  }
  return [title, ...parts].join(', ');
}
