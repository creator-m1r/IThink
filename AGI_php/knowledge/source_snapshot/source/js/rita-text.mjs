/**
 * Рита — разбор текста: нормализация, участки, слова с основами, числа и размеры.
 *
 *   normalize(text)        — нижний регистр, ё → е, знаки размеров (×, х между числами, *) → x, Ø ⌀ ф → ø, десятичная
 *                            запятая → точка, без разметки (**, `, #) и нумерации шагов («1.», «Шаг 2:», «- »);
 *   splitClauses(text)     — участки: строки, «;», предложения («. » перед словом);
 *   stem(word)             — запасная основа слова, если слова нет в словаре: окончания русского и английского
 *                            языка отрезаются, основа ≥ 3 букв («отверстиями» → «отверст», «holes» → «hole»);
 *                            в tokenize() основа берётся из морфологии (rita-morph.mjs) по парадигме леммы;
 *   tokenize(clause, kb)   — слова (w), числа (n), знаки (s); «h120» → h + 120, «м8» → резьба M8, «четыре» → 4;
 *   parseValues(tokens, kb)— значения: vec2 / vec3 (200×150×12, 200 на 150), dlen (Ø40×120), pt2 / pt3 ((10, 20)),
 *                            pts / pts3 (несколько точек подряд), thread (M8), count («4x Ø9», «4 Ø9»), angle (90°), num / int;
 *                            единицы (мм, см, м, дюйм) переводятся в мм.
 *
 * Без DOM и без базы данных: таблицы единиц и чисел словами приходят из снимка базы (kb.units, kb.numwords).
 */
import { createMorph, heuristicStem } from './rita-morph.mjs';

// Морфология по таблицам снимка (lemma, ending, paradigm) — там, где слово есть в словаре. Нет слова — прежняя
// эвристическая основа (heuristicStem) остаётся запасным путём, поэтому разбор не ухудшается.
const MORPHS = new WeakMap();
const morphOf = (kb) => {
  if (kb?.morph?.stem) return kb.morph;
  const snapshot = kb?.snapshot;
  if (!snapshot || typeof snapshot !== 'object') return null;
  let morph = MORPHS.get(snapshot);
  if (!morph) { morph = createMorph(snapshot); MORPHS.set(snapshot, morph); }
  return morph;
};

/** Запасная основа слова. Слова короче четырёх букв и слова с цифрами не меняются. */
export function stem(word) {
  return heuristicStem(word);
}

/** Нормализация текста (см. шапку). */
export function normalize(text) {
  const originalQuotes = [...String(text ?? '').matchAll(/[«"]([^»"]+)[»"]/g)].map((m) => [m[0].toLowerCase(), m[0]]);
  let t = String(text ?? '').toLowerCase().replace(/ё/g, 'е');
  for (const [lower, original] of originalQuotes) t = t.replace(lower, original);
  // Кавычки оставляем до сортировщика: в них часто передают имя компонента
  // или тела. Сами кавычки токенизируются как знаки и не влияют на значения.
  t = t.replace(/\r/g, '').replace(/[“”„`]/g, ' ').replace(/\*\*|__|#+/g, ' ');
  t = t.replace(/[⌀∅]/g, 'ø').replace(/(^|[^a-zа-я0-9])ф(?=\s?\d)/g, '$1ø');
  t = t.replace(/[×✕✖]/g, 'x').replace(/(\d)\s*\*\s*(?=\d)/g, '$1x');
  t = t.replace(/(\d)\s*х\s*(?=[\dø])/g, '$1x'); // кириллическая «х» между числами — знак размера
  t = t.replace(/(\d)\s*x\s*(?=[\dø])/g, '$1x');
  // Минус: знак «−» — всегда; тире перед числом — только после «(», «,» или «=» («(–150, 0, 0)», «x = –20»). Тире после
  // слова — разделитель («Плита — 200×100×10»).
  t = t.replace(/−(?=\s?\d)/g, '-').replace(/([(,=])\s*[–—]\s?(?=\d)/g, '$1-');
  t = t.replace(/[–—]/g, ' — ');
  // Десятичная запятая: «2,5», «6,6», «0,75» — точка; «10,20» без пробела — пара чисел (как в записи команд).
  t = t.replace(/(^|[^\d.,])(\d+),(\d+)(?![\d,])/g, (m, pre, a, b) => (b.length === 1 || (b.length === 2 && a.length === 1) ? `${pre}${a}.${b}` : m));
  // Нумерация и маркеры шагов в начале строки.
  t = t.split('\n').map((line) => line.replace(/^\s*(?:(?:шаг|step|этап)\s*\d+\s*[.:)—-]?|\d+\s*[.)]|[-•*–—]+)\s*/u, '')).join('\n');
  return t;
}

/** Участки: строки, «;», конец предложения («. » перед буквой). → [{ text, line }] */
export function splitClauses(text) {
  const out = [];
  normalize(text).split('\n').forEach((line, li) => {
    for (const part of line.split(/;|\.\s+(?=[a-zа-яø])|\.\s*$/u)) {
      const s = part.trim().replace(/[.:]+$/, '').trim();
      if (s) out.push({ text: s, line: li });
    }
  });
  return out;
}

const isLetter = (c) => /[a-zа-яёø]/i.test(c);
const isDigit = (c) => c >= '0' && c <= '9';

/**
 * Токены участка: { i, kind: 'w' | 'n' | 's', form, stem?, num?, thread?, wi } — wi — номер среди слов и чисел (знаки
 * препинания не считаются: расстояние «подсказка → число» меряется в словах).
 */
export function tokenize(text, kb = {}) {
  const numwords = kb.numwords ?? new Map();
  // Основа по парадигме леммы, если снимок передан; иначе и для незнакомых слов — heuristicStem.
  const morph = morphOf(kb);
  const baseOf = (word) => (morph ? morph.stem(word) : heuristicStem(word));
  const raw = [];
  const s = String(text);
  let k = 0;
  while (k < s.length) {
    const c = s[k];
    if (/\s/.test(c)) { k++; continue; }
    if (isDigit(c) || (c === '-' && isDigit(s[k + 1] ?? '') && !isDigit(s[k - 1] ?? '') && !isLetter(s[k - 1] ?? ''))) {
      let j = k + 1;
      while (j < s.length && (isDigit(s[j]) || (s[j] === '.' && isDigit(s[j + 1] ?? '')))) j++;
      raw.push({ kind: 'n', form: s.slice(k, j), num: Number(s.slice(k, j)), pos: k });
      k = j; continue;
    }
    // Знак размера сразу после числа («4xø9», «200x150»): отдельный токен, а не начало слова.
    if (c === 'x' && isDigit(s[k - 1] ?? '')) { raw.push({ kind: 'w', form: 'x', pos: k }); k++; continue; }
    if (isLetter(c)) {
      let j = k + 1;
      while (j < s.length && (isLetter(s[j]) || (s[j] === '-' && isLetter(s[j + 1] ?? '')) || (s[j] === '.' && isLetter(s[j + 1] ?? '') && /^(ст|т)$/.test(s.slice(k, j))))) j++;
      const word = s.slice(k, j);
      // Буквы и сразу цифры: «h120» → h 120, «m8» / «м8» → резьба M8, «d9» → d 9.
      if (isDigit(s[j] ?? '')) {
        let e = j + 1;
        while (e < s.length && (isDigit(s[e]) || (s[e] === '.' && isDigit(s[e + 1] ?? '')))) e++;
        const n = Number(s.slice(j, e));
        if (/^[mм]$/.test(word) && n >= 1.6 && n <= 64) { raw.push({ kind: 'n', form: `M${s.slice(j, e)}`, num: n, thread: `M${s.slice(j, e)}`, pos: k }); k = e; continue; }
        raw.push({ kind: 'w', form: word, pos: k });
        raw.push({ kind: 'n', form: s.slice(j, e), num: n, pos: j });
        k = e; continue;
      }
      if (numwords.has(word)) raw.push({ kind: 'n', form: word, num: numwords.get(word), word: true, pos: k });
      else raw.push({ kind: 'w', form: word, pos: k });
      k = j; continue;
    }
    raw.push({ kind: 's', form: c, pos: k });
    k++;
  }
  let wi = -1;
  return raw.map((t, i) => {
    if (t.kind !== 's') wi++;
    return { ...t, i, wi: t.kind === 's' ? wi + 0.5 : wi, ...(t.kind === 'w' ? { stem: baseOf(t.form) } : {}) };
  });
}

const isSym = (t, f) => t && t.kind === 's' && (f === undefined || t.form === f);
const isNum = (t) => t && t.kind === 'n' && !t.thread;
const isX = (t) => t && ((t.kind === 'w' && t.form === 'x') || (t.kind === 's' && t.form === 'x'));
const isDiamMark = (t) => t && t.kind === 'w' && /^(ø|d)$/.test(t.form);

/**
 * Значения участка. → [{ id, kind, nums, unit, factor, t0, t1 (индексы токенов), w0, w1 (номера слов), text, used }]
 * Токены, вошедшие в значение (числа, x, единицы, скобки, °), помечаются t.val = id: словарь их не смотрит.
 * Знак Ø перед числом не поглощается — он подсказка параметра (cue:diam); у «Ø40×120» входит в значение (dlen).
 */
export function parseValues(tokens, kb = {}) {
  const units = kb.units ?? new Map();
  const values = [];
  const take = (kind, t0, t1, nums, extra = {}) => {
    const inner = tokens.slice(t0, t1 + 1).filter((t) => t.kind !== 's');
    const v = { id: values.length, kind, nums, t0, t1, w0: inner[0]?.wi ?? tokens[t0].wi, w1: inner.at(-1)?.wi ?? tokens[t1].wi, text: tokens.slice(t0, t1 + 1).map((t) => t.form).join(' '), ...extra };
    for (let q = t0; q <= t1; q++) tokens[q].val = v.id;
    values.push(v);
    return v;
  };
  /** Число с единицей: { num, end, unit, factor } (end — последний токен числа или единицы). */
  const numAt = (k) => {
    const t = tokens[k];
    if (!isNum(t)) return null;
    const u = tokens[k + 1];
    if (u && u.kind === 'w' && units.has(u.form) && !(u.form === 'м' && isNum(tokens[k + 2]))) return { num: t.num, end: k + 1, unit: u.form, factor: units.get(u.form) };
    return { num: t.num, end: k, unit: null, factor: 1 };
  };
  const scaled = (list) => {
    // Единица только у последнего числа — на все («20×15×1.2 см»); у каждого — своя.
    const last = list.at(-1).unit ? list.at(-1).factor : 1;
    return list.map((x) => x.num * (x.unit ? x.factor : last));
  };
  let k = 0;
  while (k < tokens.length) {
    const t = tokens[k];
    // Точка (x, y[, z]) и точки подряд.
    if (isSym(t, '(')) {
      const pts = [];
      let q = k;
      while (isSym(tokens[q], '(')) {
        const nums = [];
        let r = q + 1;
        while (r < tokens.length && !isSym(tokens[r], ')')) {
          const a = numAt(r);
          if (a) { nums.push(a); r = a.end + 1; continue; }
          if (isSym(tokens[r], ',') || isSym(tokens[r], ';') || isX(tokens[r])) { r++; continue; }
          break;
        }
        if (!isSym(tokens[r], ')') || nums.length < 2 || nums.length > 3) break;
        pts.push({ nums: scaled(nums), t0: q, t1: r });
        q = r + 1;
        // «(10, 10), (50, 10) и (30, 40)»
        if ((isSym(tokens[q], ',') || (tokens[q]?.kind === 'w' && /^(и|and)$/.test(tokens[q].form))) && isSym(tokens[q + 1], '(')) q++;
      }
      if (pts.length >= 2 && pts.every((p) => p.nums.length === 2)) { take('pts', pts[0].t0, pts.at(-1).t1, pts.map((p) => p.nums)); k = pts.at(-1).t1 + 1; continue; }
      if (pts.length >= 2 && pts.every((p) => p.nums.length === 3)) { take('pts3', pts[0].t0, pts.at(-1).t1, pts.map((p) => p.nums)); k = pts.at(-1).t1 + 1; continue; }
      if (pts.length >= 1) {
        for (const p of pts) take(p.nums.length === 2 ? 'pt2' : 'pt3', p.t0, p.t1, p.nums);
        k = pts.at(-1).t1 + 1; continue;
      }
    }
    // Сечения формы «p:w:h:z[:n[:u]]» подряд через «;» или «,» (loft, rita-forms.mjs): «0:20:20:0; 150:120:120:0».
    if (isNum(t) && isSym(tokens[k + 1], ':')) {
      const rows = [];
      let q = k;
      for (;;) {
        const row = [], start = q;
        let r = q;
        while (isNum(tokens[r])) { row.push(tokens[r].num); if (isSym(tokens[r + 1], ':') && isNum(tokens[r + 2])) r += 2; else break; }
        if (row.length < 4 || row.length > 6) { q = start; break; }
        rows.push({ row, t0: start, t1: r });
        q = r + 1;
        if ((isSym(tokens[q], ';') || isSym(tokens[q], ',')) && isNum(tokens[q + 1]) && isSym(tokens[q + 2], ':')) { q++; continue; }
        break;
      }
      if (rows.length >= 2) { take('stations', rows[0].t0, rows.at(-1).t1, rows.map((x) => x.row)); k = rows.at(-1).t1 + 1; continue; }
    }
    // Резьба M8.
    if (t.kind === 'n' && t.thread) { take('thread', k, k, [t.num], { thread: t.thread }); k++; continue; }
    if (isNum(t)) {
      const first = numAt(k);
      // Количество: «4x Ø9», «4 Ø9», «4x M8», «4 x Ø9».
      const nx = isX(tokens[first.end + 1]) ? first.end + 2 : first.end + 1;
      const after = tokens[nx];
      if (!first.unit && Number.isInteger(t.num) && t.num > 0 && t.num <= 200 && (isDiamMark(after) || after?.thread)) {
        take('count', k, nx - 1, [t.num]); k = nx; continue;
      }
      // Размеры через x, «на», «,» без пробела.
      const list = [first];
      let end = first.end;
      let sep = null;
      for (;;) {
        const s1 = tokens[end + 1];
        const plain = isSym(s1, ',') && isNum(tokens[end + 2]) && isTight(tokens, end, end + 2);
        const byX = isX(s1) && isNum(tokens[end + 2]);
        const byNa = s1?.kind === 'w' && /^(на|by)$/.test(s1.form) && isNum(tokens[end + 2]) && list.length < 3;
        if (!(byX || byNa || plain) || (sep && sep !== (byX ? 'x' : byNa ? 'na' : ','))) break;
        sep = byX ? 'x' : byNa ? 'na' : ',';
        const nxt = numAt(end + 2);
        list.push(nxt); end = nxt.end;
        if (list.length === 3) break;
      }
      const diam = isDiamMark(tokens[k - 1]) && tokens[k - 1].val === undefined;
      if (list.length === 2 && diam) {
        const v = take('dlen', k - 1, end, scaled(list));
        v.mark = tokens[k - 1].form; k = end + 1; continue;
      }
      if (list.length >= 2) { take(list.length === 2 ? 'vec2' : 'vec3', k, end, scaled(list), { sep }); k = end + 1; continue; }
      // Угол: 90°, 90 град.
      if (isSym(tokens[first.end + 1], '°')) { take('angle', k, first.end + 1, [t.num]); k = first.end + 2; continue; }
      const int = !first.unit && Number.isInteger(t.num);
      take(int ? 'int' : 'num', k, first.end, [t.num * first.factor], first.unit ? { unit: first.unit } : {});
      k = first.end + 1; continue;
    }
    k++;
  }
  return values;
}

/** Числа через запятую вплотную («10,20,0», как в записи команд) — список; «Ø9, 15» с пробелом — два разных числа. */
function isTight(tokens, a, b) {
  return tokens[b].pos - tokens[a].pos === tokens[a].form.length + 1;
}

/** Число для записи RCL: без лишних нулей. */
export const fmt = (x) => (Number.isInteger(x) ? String(x) : String(Math.round(x * 1000) / 1000));
