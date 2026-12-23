/**
 * Рита — морфология: словоформа → лемма и признаки, лемма + граммема → словоформа, основа и
 * словообразовательный разбор. Повторяет правила PHP-анализатора (Rita/brain/knowledge/lexicon/RitaMorph.php) по тем же таблицам
 * снимка базы знаний (Rita/snapshot/kb.json): lemma, ending, paradigm, affix, root, deriv.
 *
 *   createMorph(snapshot) → morph
 *     analyze(word)          — { word, lemma, pos, paradigm, gram, grammemes, alternatives, stem } или lemma: null;
 *     lemmatize(word)        — то же, что analyze (явное обратное направление);
 *     stem(word)             — основа по парадигме найденной леммы; слово не из словаря — прежняя эвристическая основа;
 *     inflect(lemma, gram)   — { form, gram } или null (нет леммы или такой граммемы);
 *     forms(lemma)           — все словоформы леммы [{ gram, form }] для словаря;
 *     derive(word)           — { base, affix, model, root?, derivations } по rita_deriv, затем по аффиксам.
 *
 * Без DOM и без сети: снимок передаётся готовым. Обратный индекс «словоформа → разбор» строится один раз на
 * экземпляр при первом обращении. Разбор детерминированный, без статистики и языковой модели. Чередования основ и
 * омонимию таблицы пока не описывают — analyze() возвращает все совпадения в alternatives.
 */

// Окончания для запасного эвристического разбора (тот же список, что был в rita-text.mjs): окончания русского и
// английского языка отрезаются, основа не короче трёх букв.
const RU_ENDINGS = ['иями', 'ями', 'ами', 'иях', 'ией', 'ием', 'ого', 'его', 'ому', 'ему', 'ыми', 'ими', 'ите', 'ить', 'ать', 'ять',
  'еть', 'ться', 'тся', 'ях', 'ах', 'ия', 'ие', 'ий', 'ию', 'ии', 'ый', 'ой', 'ей', 'ая', 'яя', 'ое', 'ее', 'ые', 'ую', 'юю', 'ом',
  'ем', 'ам', 'ям', 'ов', 'ев', 'ью', 'ья', 'ье', 'ьи', 'им', 'ым', 'ся', 'сь', 'а', 'я', 'о', 'е', 'ы', 'и', 'у', 'ю', 'ь', 'й']
  .sort((a, b) => b.length - a.length);
const CYR = /[а-я]/;

/** Общая запись для сравнения: строчные буквы, е и ё не различаются. */
export const normalizeWord = (word) => String(word ?? '').toLowerCase().replace(/ё/g, 'е').trim();

/** Запасная основа, если слова нет в словаре (прежнее поведение rita-text.mjs). */
export function heuristicStem(word) {
  const w = normalizeWord(word);
  if ([...w].length <= 3 || /\d/.test(w)) return w;
  if (!CYR.test(w)) return stemEn(w);
  for (const e of RU_ENDINGS) {
    if (w.endsWith(e) && [...w].length - [...e].length >= 3) return w.slice(0, w.length - e.length);
  }
  return w;
}

/** Английская основа: holes → hole, boxes → box, drilling → drill, centered → center. */
function stemEn(w) {
  if (w.endsWith('ies') && w.length > 4) return w.slice(0, -3) + 'y';
  if (/(s|x|z|ch|sh)es$/.test(w)) return w.slice(0, -2);
  if (w.endsWith('s') && !w.endsWith('ss') && w.length > 3) return w.slice(0, -1);
  if (w.endsWith('ing') && w.length > 5) return w.slice(0, -3);
  if (w.endsWith('ed') && w.length > 4) return w.slice(0, -2);
  return w;
}

const tablesOf = (snapshot) => (snapshot?.tables && typeof snapshot.tables === 'object' ? snapshot.tables : snapshot ?? {});

/** Признаки формы: падеж/число/род/лицо/время/наклонение. */
export function grammemes(gram) {
  const out = {};
  for (const token of String(gram ?? '') === '' ? [] : String(gram).split('_')) {
    const person = /^([123])([sp])$/.exec(token);
    if (person) { out.person = person[1]; out.number = person[2] === 's' ? 'sg' : 'pl'; continue; }
    switch (token) {
      case 'nom': case 'gen': case 'dat': case 'acc': case 'ins': case 'prep': out.case = token; break;
      case 'sg': case 'pl': out.number = token; break;
      case 'm': case 'f': case 'n': out.gender = token; break;
      case '1': case '2': case '3': out.person = token; break;
      case 'past': out.tense = 'past'; break;
      case 'inf': out.form = 'infinitive'; break;
      case 'imper': out.mood = 'imperative'; break;
      default: break;
    }
  }
  return out;
}

/** Снять окончание с конца леммы (если оно там действительно есть). */
function stripEnding(lemma, ending) {
  if (!ending) return lemma;
  const w = String(lemma ?? '');
  return w.endsWith(ending) ? w.slice(0, w.length - ending.length) : w;
}

/** Основа + окончание: после г, к, х и шипящих пишется и, а не ы (большой → большие, ножка → ножки). */
function join(stem, ending) {
  let e = String(ending ?? '');
  if (e.startsWith('ы') && /[гкхшжчщ]$/u.test(stem)) e = `и${e.slice(1)}`;
  return `${stem}${e}`;
}

/** Аффикс без дефисов-меток: «рас-» → рас, «-ин-» → ин. */
export function affixSurface(affix) {
  return String(affix ?? '').trim().replace(/^-+|-+$/gu, '');
}

const affixModel = (row, fallback) => {
  const model = String(row?.model ?? '').trim();
  return model !== '' ? model : fallback;
};

/** Порядок разборов: точная лемма, начальная форма, заданная основа, длина основы. */
function compareRank(a, b, form) {
  const citation = (m) => (['nom_sg', 'nom_sg_m', 'inf'].includes(m.gram) ? 1 : 0);
  return (Number(b.lemma === form) - Number(a.lemma === form))
    || (citation(b) - citation(a))
    || (Number(b.explicit) - Number(a.explicit))
    || (b.base - a.base);
}

export function createMorph(snapshot) {
  const T = tablesOf(snapshot);
  const rows = (name) => (Array.isArray(T[name]) ? T[name] : []);
  let endingsCache = null;
  let lemmaCache = null;
  let indexCache = null;
  let lemmaFormsCache = null;

  /** paradigm → [{ gram, ending }] (порядок строк снимка). */
  function endings() {
    if (endingsCache) return endingsCache;
    endingsCache = new Map();
    for (const row of rows('ending')) {
      const paradigm = String(row?.paradigm ?? '');
      const gram = String(row?.gram ?? '');
      if (paradigm === '' || gram === '') continue;
      if (!endingsCache.has(paradigm)) endingsCache.set(paradigm, []);
      endingsCache.get(paradigm).push({ gram, ending: String(row?.ending ?? '') });
    }
    return endingsCache;
  }

  /** лемма (без учёта регистра и ё) → строка rita_lemma; первая строка побеждает, как в PHP. */
  function lemmas() {
    if (lemmaCache) return lemmaCache;
    lemmaCache = new Map();
    for (const row of rows('lemma')) {
      const key = normalizeWord(row?.lemma);
      if (key !== '' && !lemmaCache.has(key)) lemmaCache.set(key, row);
    }
    return lemmaCache;
  }

  /** Граммема начальной формы парадигмы: у глаголов inf, у прилагательных nom_sg_m, у остальных nom_sg. */
  function citationGram(list, pos, paradigm) {
    const prefer = pos === 'VERB' || String(paradigm).startsWith('verb')
      ? ['inf', 'nom_sg']
      : pos === 'ADJ' ? ['nom_sg_m', 'nom_sg', 'inf'] : ['nom_sg', 'nom_sg_m', 'inf'];
    for (const gram of prefer) if (list.some((e) => e.gram === gram)) return gram;
    return null;
  }

  /** Несклоняемая парадигма: все окончания пустые, любая форма совпадает с леммой. */
  const isIndecl = (list) => list.length > 0 && list.every((e) => e.ending === '');

  /** Окончание, которое снимается с леммы при пустой основе (см. citationGram). */
  function anchorEnding(list, pos, paradigm) {
    const gram = citationGram(list, pos, paradigm);
    return gram === null ? null : (list.find((e) => e.gram === gram)?.ending ?? null);
  }

  /**
   * Основа строки леммы: явная rita_lemma.stem; иначе лемма без окончания начальной формы. Если окончание к лемме
   * не подходит (словарь хранит «основание», а парадигма ждёт «о»), берётся запасная основа — так она совпадает с
   * ключами словаря Риты (rita-kb.mjs) и разбор не ухудшается.
   */
  function stemOfRow(row, gram = null) {
    const past = typeof gram === 'string' && gram.startsWith('past_') ? String(row?.stem_past ?? '').trim() : '';
    const explicit = past || String(row?.stem ?? '').trim();
    if (explicit !== '') return explicit;
    const paradigm = String(row?.paradigm ?? '');
    const list = endings().get(paradigm) ?? [];
    const anchor = anchorEnding(list, String(row?.pos ?? ''), paradigm);
    const lemma = String(row?.lemma ?? '');
    if (anchor && lemma.endsWith(anchor)) return stripEnding(lemma, anchor);
    return heuristicStem(lemma);
  }

  /** paradigm + gram → окончание или null. */
  function endingOf(paradigm, gram) {
    const row = (endings().get(String(paradigm ?? '')) ?? []).find((e) => e.gram === gram);
    return row ? row.ending : null;
  }

  /** Обратный индекс: словоформа → все разборы. Строится один раз на экземпляр. */
  function index() {
    if (indexCache) return indexCache;
    indexCache = new Map();
    const E = endings();
    let seq = 0;
    for (const row of rows('lemma')) {
      const lemma = String(row?.lemma ?? '');
      const paradigm = String(row?.paradigm ?? '');
      if (lemma === '' || paradigm === '' || !E.has(paradigm)) continue;
      const explicit = String(row?.stem ?? '').trim() !== '';
      const list = E.get(paradigm);
      const citation = citationGram(list, String(row?.pos ?? ''), paradigm);
      const citationStem = stemOfRow(row, citation);
      const lemmaKey = normalizeWord(lemma);
      let citationFound = false;
      for (const e of list) {
        const stem = stemOfRow(row, e.gram);
        const form = normalizeWord(stem + e.ending);
        if (form === '') continue;
        if (form === lemmaKey && e.gram === citation) citationFound = true;
        if (!indexCache.has(form)) indexCache.set(form, []);
        indexCache.get(form).push({
          lemma, pos: String(row?.pos ?? ''), paradigm, gram: e.gram, ending: e.ending,
          explicit, base: [...stem].length, seq: seq++,
        });
      }
      // Начальная форма — сама лемма, даже если окончание к ней не подошло (основание, сталь).
      if (citation && !citationFound) {
        if (!indexCache.has(lemmaKey)) indexCache.set(lemmaKey, []);
        indexCache.get(lemmaKey).push({
          lemma, pos: String(row?.pos ?? ''), paradigm, gram: citation, ending: '', explicit, base: [...citationStem].length, seq: seq++,
        });
      }
    }
    return indexCache;
  }

  /** Леммы и их основы для догадки по аффиксам. */
  function lemmaForms() {
    if (lemmaFormsCache) return lemmaFormsCache;
    const byKey = new Map();
    const byStem = new Map();
    for (const row of rows('lemma')) {
      const lemma = String(row?.lemma ?? '');
      if (lemma === '') continue;
      const key = normalizeWord(lemma);
      if (!byKey.has(key)) byKey.set(key, lemma);
      const stemKey = normalizeWord(stemOfRow(row));
      if (stemKey !== '' && stemKey !== key && !byStem.has(stemKey)) byStem.set(stemKey, lemma);
    }
    lemmaFormsCache = { byKey, byStem };
    return lemmaFormsCache;
  }

  /** Разбор словоформы: лемма, часть речи, парадигма, граммема и все совпадения. */
  function analyze(word) {
    const original = String(word ?? '').trim();
    const form = normalizeWord(original);
    const empty = { word: original, lemma: null, pos: null, paradigm: null, gram: null, grammemes: {}, alternatives: [], stem: '' };
    if (form === '') return empty;
    const matches = index().get(form) ?? [];
    if (matches.length === 0) return empty;
    const sorted = [...matches].sort((a, b) => compareRank(a, b, form) || a.seq - b.seq);
    const alternatives = sorted.map((m) => ({
      lemma: m.lemma, pos: m.pos, paradigm: m.paradigm, gram: m.gram, grammemes: grammemes(m.gram),
    }));
    const best = alternatives[0];
    return {
      word: original, lemma: best.lemma, pos: best.pos, paradigm: best.paradigm, gram: best.gram,
      grammemes: best.grammemes, alternatives, stem: stemOfRow(lemmas().get(normalizeWord(best.lemma))),
    };
  }

  /**
   * Основа слова по парадигме леммы; незнакомое слово — прежняя эвристическая основа. Если у леммы нет явной основы
   * и начальное окончание к ней не подходит (словарь хранит «основание», а парадигма ждёт «о»), берётся запасная
   * основа: так основа совпадает с ключами словаря Риты (rita-kb.mjs) и разбор не ухудшается.
   */
  function stem(word) {
    if (normalizeWord(word) === '') return '';
    const analyzed = analyze(word);
    const row = analyzed.lemma ? lemmas().get(normalizeWord(analyzed.lemma)) : null;
    return row ? normalizeWord(stemOfRow(row)) : heuristicStem(word);
  }

  /** Словоизменение: лемма + граммема → словоформа. */
  function inflect(lemma, gram) {
    const name = String(lemma ?? '').trim();
    const form = String(gram ?? '').trim();
    if (name === '' || form === '') return null;
    const row = lemmas().get(normalizeWord(name));
    if (!row) return null;
    const list = endings().get(String(row.paradigm ?? '')) ?? [];
    const ending = endingOf(row.paradigm, form);
    if (ending === null) return null;
    // Начальная форма — сама лемма (даже когда окончание к ней не подходит: основание, сталь); у несклоняемых
    // все формы совпадают с леммой.
    if (isIndecl(list) || form === citationGram(list, String(row.pos ?? ''), String(row.paradigm ?? ''))) {
      return { form: String(row.lemma ?? name), gram: form };
    }
    return { form: join(stemOfRow(row, form), ending), gram: form };
  }

  /** Все словоформы леммы в порядке таблицы парадигмы (для панели «Словарь»). */
  function forms(lemma) {
    const name = String(lemma ?? '').trim();
    const row = lemmas().get(normalizeWord(name));
    if (!row) return [];
    const list = endings().get(String(row.paradigm ?? '')) ?? [];
    const citation = citationGram(list, String(row.pos ?? ''), String(row.paradigm ?? ''));
    const indecl = isIndecl(list);
    return list.map((e) => ({
      gram: e.gram,
      form: indecl || e.gram === citation ? String(row.lemma ?? name) : join(stemOfRow(row, e.gram), e.ending),
    }));
  }

  /** Самый длинный корень, которым начинается основа: сверлить → сверл-, толстый → толст-. */
  function rootOf(base) {
    const key = normalizeWord(base);
    if (key === '') return null;
    let best = null;
    let bestLen = 0;
    for (const row of rows('root')) {
      const root = String(row?.root ?? '');
      const bare = normalizeWord(root.replace(/-+$/u, ''));
      if (bare === '' || !key.startsWith(bare)) continue;
      const len = [...bare].length;
      if (len > bestLen) { best = root; bestLen = len; }
    }
    return best;
  }

  /** Догадка по аффиксам: отрезать приставку или суффикс так, чтобы остаток был известной леммой. */
  function parseByAffixes(key) {
    const lemmasForAffix = lemmaForms();
    const prefixes = [];
    const suffixes = [];
    for (const row of rows('affix')) {
      const surface = affixSurface(row?.affix);
      if (surface === '') continue;
      if (String(row?.kind ?? '') === 'prefix') prefixes.push([surface, row]);
      else if (String(row?.kind ?? '') === 'suffix') suffixes.push([surface, row]);
    }
    const longestFirst = (a, b) => [...b[0]].length - [...a[0]].length;
    prefixes.sort(longestFirst);
    suffixes.sort(longestFirst);

    for (const [surface, row] of prefixes) {
      if (!key.startsWith(surface)) continue;
      const base = lemmasForAffix.byKey.get(key.slice(surface.length));
      if (!base) continue;
      return { base, affix: String(row.affix ?? ''), model: affixModel(row, 'prefixal') };
    }
    for (const [surface, row] of suffixes) {
      if (!key.endsWith(surface)) continue;
      const rest = key.slice(0, key.length - surface.length);
      if (rest === '') continue;
      const base = lemmasForAffix.byKey.get(rest) ?? lemmasForAffix.byStem.get(rest) ?? null;
      if (!base) continue;
      return { base, affix: String(row.affix ?? ''), model: affixModel(row, 'suffixal') };
    }
    return null;
  }

  /** Словообразовательный разбор: прямая связь rita_deriv важнее догадки по аффиксам. */
  function derive(word) {
    const original = String(word ?? '').trim();
    const key = normalizeWord(original);
    const empty = { word: original, base: null, affix: null, model: null, derivations: [] };
    if (key === '') return empty;

    const analyzed = analyze(original);
    const lemmaKey = analyzed.lemma ? normalizeWord(analyzed.lemma) : key;
    const direct = rows('deriv').filter((row) => normalizeWord(row?.derived) === lemmaKey);
    if (direct.length > 0) {
      const primary = direct[0];
      const base = String(primary.base ?? '');
      const out = {
        word: original, base, affix: String(primary.affix ?? ''), model: String(primary.model ?? ''),
        derivations: direct.slice(1).map((row) => ({
          base: String(row.base ?? ''), affix: String(row.affix ?? ''), model: String(row.model ?? ''),
        })),
      };
      const root = rootOf(base);
      if (root !== null) out.root = root;
      return out;
    }

    const parsed = parseByAffixes(lemmaKey);
    if (!parsed) return empty;
    const out = { word: original, base: parsed.base, affix: parsed.affix, model: parsed.model, derivations: [] };
    const root = rootOf(parsed.base);
    if (root !== null) out.root = root;
    return out;
  }

  return {
    version: snapshot?.version ?? '',
    analyze,
    lemmatize: analyze,
    stem,
    inflect,
    forms,
    derive,
    grammemes,
    /** Строка словаря по лемме (для панели) или null. */
    lemmaRow: (lemma) => lemmas().get(normalizeWord(lemma)) ?? null,
  };
}
