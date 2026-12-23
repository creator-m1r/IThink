// Локальные знания по снимку базы, без исполнения выражений как кода.
const functions = new Set(['min', 'max', 'round', 'floor', 'ceil', 'abs', 'sqrt', 'sin', 'cos', 'ifz', 'step', 'tab']);
const finite = (v) => { if (!Number.isFinite(v)) throw new Error('Формула дала бесконечное или неопределённое значение.'); return v; };
export function expressionNames(src) {
  return [...new Set((src.match(/[a-zA-Z_]\w*/g) || []).filter((n) => !functions.has(n) && n !== 'pi'))];
}
export function evaluateExpression(src, vars = {}) {
  if (typeof src !== 'string' || new TextEncoder().encode(src).length > 4096) throw new Error('Слишком длинная формула.');
  let i = 0, depth = 0;
  const char = () => { while (/\s/.test(src[i] || '') && i < src.length) i++; return src[i] || ''; };
  const atom = () => {
    if (++depth > 64) throw new Error('Слишком глубокая формула.');
    try {
      const c = char();
      if (c === '-') { i++; return -power(); }
      if (c === '(') { i++; const v = sum(); if (char() !== ')') throw new Error('Нет закрывающей скобки.'); i++; return v; }
      const num = src.slice(i).match(/^\d+(?:\.\d+)?/);
      if (num) { i += num[0].length; return finite(Number(num[0])); }
      const m = src.slice(i).match(/^[a-zA-Z_]\w*/);
      if (!m) throw new Error('Не разобрана формула.');
      const name = m[0]; i += name.length;
      if (char() === '(') {
        if (!functions.has(name)) throw new Error('Неизвестная функция: ' + name);
        i++; const a = [sum()]; while (char() === ',') { i++; a.push(sum()); }
        if (char() !== ')') throw new Error('Нет закрывающей скобки.'); i++;
        if ((name === 'ifz' && a.length !== 2) || (name === 'tab' && (a.length < 3 || a.length % 2 !== 1)) || (!['min', 'max', 'ifz', 'tab'].includes(name) && a.length !== 1)) throw new Error('Неверное число аргументов: ' + name);
        if (name === 'tab') {
          for (let j = 3; j < a.length; j += 2) if (a[j] <= a[j - 2]) throw new Error('Узлы таблицы должны возрастать.');
          if (a[0] <= a[1]) return a[2];
          for (let j = 3; j < a.length; j += 2) if (a[0] <= a[j]) return finite(a[j - 1] + (a[j + 1] - a[j - 1]) * (a[0] - a[j - 2]) / (a[j] - a[j - 2]));
          return a.at(-1);
        }
        const calls = { min: () => Math.min(...a), max: () => Math.max(...a), round: () => Math.floor(a[0] + 0.5), floor: () => Math.floor(a[0]), ceil: () => Math.ceil(a[0]), abs: () => Math.abs(a[0]), sqrt: () => Math.sqrt(a[0]), sin: () => Math.sin(a[0] * Math.PI / 180), cos: () => Math.cos(a[0] * Math.PI / 180), ifz: () => a[0] > 0 ? a[0] : a[1], step: () => a[0] > 0 ? 1 : 0 };
        return finite(calls[name]());
      }
      if (name === 'pi') return Math.PI;
      if (!Object.hasOwn(vars, name) || (typeof vars[name] !== 'number' && (typeof vars[name] !== 'string' || !vars[name].trim()))) throw new Error('Нет параметра: ' + name);
      return finite(Number(vars[name]));
    } finally { depth--; }
  };
  const power = () => { const a = atom(); if (char() === '^') { i++; return finite(a ** power()); } return a; };
  const product = () => { let v = power(); while (char() === '*' || char() === '/') { const c = src[i++], b = power(); if (c === '/' && b === 0) throw new Error('Деление на ноль в формуле.'); v = finite(c === '*' ? v * b : v / b); } return v; };
  const sum = () => { let v = product(); while (char() === '+' || char() === '-') { const c = src[i++], b = product(); v = finite(c === '+' ? v + b : v - b); } return v; };
  const result = sum(); if (char()) throw new Error('Лишнее в формуле.'); return finite(result);
}

export function createKnowledge(snapshot = {}) {
  const tables = snapshot.tables || {};
  const entities = new Map((tables.entity || []).map((e) => [e.id, e]));
  const facts = tables.fact || [], links = tables.link || [];
  const templates = new Map((tables.story_tpl || []).map((t) => [t.id, t.template]));
  const factList = (id) => facts.filter((f) => f.subject === id);
  const entity = (id) => {
    const e = entities.get(id); if (!e) return null;
    const decorate = (l) => ({ ...l, from_title_ru: entities.get(l.from_id)?.title_ru ?? null, to_title_ru: entities.get(l.to_id)?.title_ru ?? null });
    return { ...e, facts: factList(id), outgoing: links.filter((l) => l.from_id === id).map(decorate), incoming: links.filter((l) => l.to_id === id).map(decorate) };
  };
  const neighbors = (id) => {
    if (!entities.has(id)) return [];
    return links.flatMap((l) => { const outgoing = l.from_id === id; if (!outgoing && l.to_id !== id) return []; const other = outgoing ? l.to_id : l.from_id; return entities.has(other) ? [{ entity: entities.get(other), rel: l.rel, direction: outgoing ? 'outgoing' : 'incoming', facts: factList(other) }] : []; });
  };
  const search = (q) => [...entities.values()].filter((e) => e.title_ru.toLowerCase().includes(q.toLowerCase())).slice(0, 50);
  const solve = (expr) => { const value = evaluateExpression(expr); return { value, steps: [`Вычисляем выражение: ${expr}`, `Результат: ${value}`] }; };
  const solveFormula = (id, vars = {}) => {
    const row = (tables.formula || []).find((f) => f.id === id); if (!row) throw new Error('Формула не найдена.');
    const expr = row.expr.includes('=') ? row.expr.slice(row.expr.indexOf('=') + 1) : row.expr;
    const names = expressionNames(expr);
    for (const name of names) if (!Object.hasOwn(vars, name) || !['number', 'string'].includes(typeof vars[name]) || String(vars[name]).trim() === '' || !Number.isFinite(Number(vars[name]))) throw new Error('Нужна числовая переменная: ' + name);
    const result = evaluateExpression(expr, vars);
    return { name_ru: row.name_ru, result, steps: [`Формула: ${row.expr}`, 'Подстановка: ' + names.map((n) => `${n} = ${vars[n]}`).join(', '), `Результат: ${result}`], note: 'Метод подставляет значения в формулы любых наук из базы rita_formula.' };
  };
  const bookSummary = (id) => {
    const book = (tables.book || []).find((b) => b.id === id); if (!book) throw new Error('Книга или журнал не найдены.');
    const v = { title: book.title, author: entities.get(book.author)?.title_ru ?? null, genre: book.genre ?? null, year: book.year ?? null, themes: book.themes ?? null, plot: book.plot ?? null };
    let t = templates.get('book_desc') ?? '«{title}» — {genre} {author} ({year} год). {plot} Темы: {themes}.';
    if (!v.genre) t = t.replace('{genre} ', ''); if (!v.author) t = t.replace(' {author}', ''); if (!v.year) t = t.replace(' ({year} год)', ''); if (!v.plot) t = t.replace(' {plot}', ''); if (!v.themes) t = t.replace(' Темы: {themes}.', ''); if (!v.genre && !v.author) t = t.replace(' —.', '.');
    return { title: v.title, author: v.author, genre: v.genre, year: v.year, themes: v.themes, text: t.replace(/\{(\w+)\}/g, (s, k) => v[k] ?? s) };
  };
  const story = (id) => {
    const e = entity(id); if (!e) throw new Error('Сущность не найдена.');
    const f = new Map(); for (const fact of e.facts) if (!f.has(fact.predicate)) f.set(fact.predicate, fact);
    const v = { name: e.title_ru, title: e.title_ru }; for (const k of ['born', 'died', 'year', 'country', 'period', 'material', 'genre', 'plot', 'themes']) if (f.has(k) && f.get(k).object !== '') v[k] = f.get(k).object;
    const works = [], movements = [], representatives = [];
    for (const l of e.outgoing) { if (l.to_title_ru && l.rel === 'author_of') works.push(l.to_title_ru); if (l.to_title_ru && l.rel === 'representative') movements.push(l.to_title_ru); }
    for (const l of e.incoming) { if (l.from_title_ru && l.rel === 'author_of') v.author = l.from_title_ru; if (l.from_title_ru && l.rel === 'representative') representatives.push(l.from_title_ru); }
    const tpl = { artist: 'bio_artist', writer: 'bio_artist', composer: 'bio_artist', work: 'work_desc', book: 'book_desc', movement: 'movement_desc' }[e.kind];
    let t = templates.get(tpl) || '';
    if (tpl === 'bio_artist') { t = t.replace('художник', { writer: 'писатель', composer: 'композитор' }[e.kind] || 'художник').replace(' в {country}', '').replace(', умер в {died} году', '. Умер в {died} году'); if (v.country) t += ' Страна: {country}.'; if (e.gender === 'f') t = t.replace('Родился', 'Родилась').replace('Умер', 'Умерла'); if (e.gender === 'n') t = t.replace('Родился', 'Родилось').replace('Умер', 'Умерло'); }
    if (tpl === 'work_desc') t = t.replace('произведение {author}, {year} год, {material}', 'произведение. Автор: {author}. Год: {year}. Материал: {material}');
    if (tpl === 'book_desc') t = t.replace('{genre} {author}', '{genre}. Автор: {author}');
    const sentences = [], used = new Map();
    for (const part of t.trim().split(/(?<=[.!?])\s+/u).filter(Boolean)) { const keys = [...part.matchAll(/\{([a-z_]+)\}/g)].map((m) => m[1]); if (keys.some((k) => v[k] == null)) continue; for (const k of keys) if (f.has(k)) used.set(k, f.get(k)); sentences.push(part.replace(/\{([a-z_]+)\}/g, (_, k) => v[k])); }
    if (!sentences.length) sentences.push(e.title_ru + '.');
    if (movements.length) sentences.push('Направление: ' + [...new Set(movements)].join(', ') + '.');
    const list = e.kind === 'movement' ? representatives : works;
    if (list.length) sentences.push((e.kind === 'movement' ? 'Представители: {list}.' : templates.get('works_list') ?? 'Основные работы: {list}.').replace('{list}', [...new Set(list)].join(', ')));
    return { text: sentences.join(' '), sentences, source_facts: [...used.values()] };
  };
  return { entity, neighbors, search, solve, solveFormula, story, bookSummary, journalSummary: bookSummary };
}
