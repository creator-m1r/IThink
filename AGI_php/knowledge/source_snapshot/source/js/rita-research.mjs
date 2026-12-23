/**
 * Рита ищет знания сама (12-ROADMAP 15.11; docs/ai-cad/autonomous/16-RITA.md, «Рита ищет знания сама»). Незнакомое
 * изделие или слово → источник (Википедия; в приложении страница видна в окне «Рита читает») → чтение статьи →
 * выписка: на что похоже из того, что Рита умеет, размеры, детали → предложение знания с источником и цитатой →
 * человек подтверждает → в базу (rita.answer с source). Без подтверждения ничего не выучено: найденное — только
 * готовый ответ на вопрос «что это».
 *
 *   wikipediaSource({ fetchImpl, lang, headers }) → { name, search(q) → [{ title, url, snippet }], read(hit) → { title, url, text } }
 *   pageSource({ url, title, text }, name) — страница, которую дал агент или человек (Рита только читает её)
 *   extractKnowledge(subject, page, kb) → { like, dims, parts, answer, quote, confidence } | null
 *   research(subject, { kb, sources, onEvent, max }) → { ok: true, subject, proposal, source, read } | { ok: false, subject, read }
 *   cleanSource(source) → { name, title, url, quote, at } | null — источник, пригодный для хранения рядом со знанием
 * Без DOM: сеть — через fetchImpl (браузер, приложение, Node).
 */
import { wordForms } from './rita-mind.mjs';

// Знак ударения статей («Куше́тка») рвёт слово — снимается; «й» и «ё» (свои буквы) не трогаются.
const key = (s) => String(s ?? '').replace(/[\u0300\u0301]/g, '').toLowerCase().replace(/ё/g, 'е');
/** Текст для поиска слов: строчные, «ё» → «е», знаки — пробелами (числа и «×» остаются). */
const plain = (s) => ` ${key(s).replace(/[×✕]/g, 'x').replace(/[^a-zа-я0-9x.,–—-]+/g, ' ').replace(/(?<!\d)[.,]|[.,](?!\d)/g, ' ').replace(/\s+/g, ' ').trim()} `;
const UNIT = { мм: 1, см: 10, дм: 100, м: 1000 };
const DIMS = [['H', /^высот/], ['W', /^(ширин|глубин)/], ['L', /^длин/], ['D', /^диаметр/]];
const GENERAL = new Set(['табурет', 'стол', 'тумба', 'стеллаж', 'коробка', 'корпус', 'рама']);
const nice = (mm) => (mm >= 100 ? Math.round(mm / 5) * 5 : Math.round(mm));

/** Источник, пригодный для хранения рядом со знанием: только http(s), короткие поля. */
export function cleanSource(s) {
  if (!s || typeof s !== 'object' || !/^https?:\/\/\S+$/.test(String(s.url ?? ''))) return null;
  return { name: String(s.name ?? 'источник').slice(0, 80), title: String(s.title ?? '').slice(0, 300), url: String(s.url).slice(0, 1000),
    quote: String(s.quote ?? '').slice(0, 600), at: typeof s.at === 'string' ? s.at.slice(0, 40) : new Date().toISOString() };
}

/**
 * Википедия через её API: поиск статей и текст статьи (без разметки). В браузере — без своих заголовков (иначе
 * предзапрос CORS); в node — headers с User-Agent, как просит Викимедиа.
 */
export function wikipediaSource({ fetchImpl = globalThis.fetch?.bind(globalThis), lang = 'ru', headers = {} } = {}) {
  const host = `https://${lang}.wikipedia.org`;
  const get = async (params) => {
    const u = new URL(`${host}/w/api.php`);
    for (const [k, v] of Object.entries({ format: 'json', origin: '*', ...params })) u.searchParams.set(k, v);
    const once = () => fetchImpl(u.href, Object.keys(headers).length ? { headers } : undefined);
    let r = await once();
    // Просят подождать (429) — один повтор через Retry-After (до 5 с).
    if (r.status === 429) {
      const sec = Math.min(5, Math.max(1, Number(r.headers?.get?.('retry-after')) || 2));
      await new Promise((ok) => setTimeout(ok, sec * 1000));
      r = await once();
    }
    if (!r.ok) throw new Error(r.status === 429 ? 'Википедия просит подождать (много запросов) — попробуйте через минуту' : `Википедия ответила ${r.status}`);
    return r.json();
  };
  const pageUrl = (title) => `${host}/wiki/${encodeURIComponent(String(title).replace(/ /g, '_'))}`;
  return {
    name: 'Википедия',
    /**
     * Два поиска: по названию статьи (intitle: — «Пуф (мебельное изделие)» среди одноимённых) и обычный (слово — в
     * тексте статьи-рода: «козетка» в «Гостиной»); повторы — один раз.
     */
    async search(q) {
      const out = [];
      for (const srsearch of [`intitle:${q}`, q]) {
        const j = await get({ action: 'query', list: 'search', srsearch, srlimit: '5', srprop: 'snippet' });
        for (const h of j.query?.search ?? []) {
          if (!out.some((x) => x.title === h.title)) out.push({ title: h.title, url: pageUrl(h.title), snippet: String(h.snippet ?? '').replace(/<[^>]+>/g, '') });
        }
      }
      return out;
    },
    async read(hit) {
      const j = await get({ action: 'query', prop: 'extracts', explaintext: '1', redirects: '1', titles: hit.title });
      const p = Object.values(j.query?.pages ?? {})[0];
      return { title: p?.title ?? hit.title, url: p?.title ? pageUrl(p.title) : hit.url, text: String(p?.extract ?? '').slice(0, 40000) };
    },
  };
}

/** Страница, которую дал агент или человек: Рита только читает её (поиска нет). */
export function pageSource(page, name = 'страница') {
  const p = { title: String(page?.title ?? page?.url ?? 'страница'), url: String(page?.url ?? ''), text: String(page?.text ?? '').slice(0, 40000) };
  return { name, search: async () => [{ title: p.title, url: p.url, snippet: '' }], read: async () => p };
}

/** Поиск по защищённой Библиотеке стандартов МИР: возвращает выдержки и официальные ссылки, но ничего не учит. */
export async function researchStandards(query, { fetchImpl = globalThis.fetch?.bind(globalThis), base = '/api/v1/standards', max = 4 } = {}) {
  const q = String(query ?? '').trim();
  if (!q) return { ok: false, query: q, items: [], error: 'Нужен запрос для поиска стандартов.' };
  const request = async (url) => {
    const r = await fetchImpl(url, { credentials: 'same-origin', headers: { Accept: 'application/json' } });
    if (!r.ok) throw new Error(r.status === 401 ? 'Войдите как исполнитель, чтобы открыть библиотеку стандартов.' : r.status === 403 ? 'Библиотека стандартов доступна исполнителям МИР.' : `Библиотека стандартов ответила ${r.status}`);
    return r.json();
  };
  try {
    const search = await request(`${base}/search?q=${encodeURIComponent(q)}`);
    const hits = (search.items ?? []).slice(0, Math.max(1, Math.min(8, Number(max) || 4))), items = [];
    for (const hit of hits) {
      const detail = await request(`${base}/${encodeURIComponent(hit.id)}`), d = detail.document ?? {};
      items.push({ id: d.id ?? hit.id, designation: d.designation ?? hit.designation, title: d.title ?? hit.title,
        status: d.status ?? hit.status, effective: d.effective ?? hit.effective, replaces: d.replaces ?? hit.replaces,
        scope: String(d.scope ?? hit.scope ?? '').slice(0, 600), keyPoints: (d.keyPoints ?? []).slice(0, 6).map((x) => String(x).slice(0, 300)),
        sourceLinks: (d.sources ?? []).slice(0, 4).map((s) => ({ label: String(s.label ?? '').slice(0, 160), url: /^https?:\/\//.test(String(s.url ?? '')) ? String(s.url).slice(0, 1000) : null })).filter((s) => s.url),
        href: hit.href ?? `standards.html?id=${encodeURIComponent(hit.id)}`, verifiedAt: d.verifiedAt ?? null });
    }
    return { ok: true, query: q, total: search.total ?? items.length, items, learned: false,
      note: 'Справочная выжимка Библиотеки стандартов МИР. Рита ничего не добавила в знания; официальный текст — по ссылкам источников.' };
  } catch (err) { return { ok: false, query: q, items: [], error: String(err?.message ?? err) }; }
}

/**
 * Предложения текста: по концу предложения и строкам; заголовки разделов («== … ==») — отдельно. Сокращения статей
 * («фр.», «нем.», «лат.», «т. е.», «см.») предложение не обрывают.
 */
const ABBR = /(?:^|[\s(])(?:фр|нем|лат|англ|греч|итал|исп|тур|араб|перс|голл|польск|швед|дат|яп|кит|др|пр|ср|т|е|н|в|вв|ок|рис|им|св|ст|букв|устар|разг|напр)\.$/i;
function sentences(text) {
  const out = [];
  // Абзацы — всегда раздельно; внутри абзаца — по концу предложения, сокращение склеивается со следующим куском.
  for (const para of String(text ?? '').replace(/\r/g, '').split(/\n+/)) {
    const list = [];
    for (const p of para.split(/(?<=[.!?])\s+(?=[А-ЯЁA-Z0-9«])/)) { if (list.length && ABBR.test(list.at(-1))) list[list.length - 1] += ` ${p}`; else list.push(p); }
    out.push(...list);
  }
  return out.map((s) => s.trim()).filter((s) => s.length > 2);
}

/** Названия изделий базы и их формы → имя изделия (без самого слова, о котором ищем). */
function productForms(kb, subject) {
  const own = new Set(wordForms(subject).map(key));
  const out = [];
  for (const p of kb?.tables?.product ?? []) {
    for (const f of new Set([p.name, ...String(p.words ?? '').split(',')].map((x) => key(x).trim()).filter((x) => x.length >= 3))) {
      if (!own.has(f) && !own.has(key(p.name))) out.push({ form: f, name: p.name });
    }
  }
  return out.sort((a, b) => b.form.length - a.form.length);
}

/** Размеры в тексте: «высота 40–45 см», «высотой от 35 до 45 см», «40×40×45 см» → мм (диапазон — середина). */
function dimsOf(list) {
  const dims = {}, used = [];
  const num = (s) => Number(String(s).replace(',', '.'));
  for (const s of list) {
    const t = key(s).replace(/[×✕]/g, 'x');
    // Габарит тремя или двумя числами с единицей.
    const box = t.match(/(\d+(?:[.,]\d+)?)\s*[xх*]\s*(\d+(?:[.,]\d+)?)(?:\s*[xх*]\s*(\d+(?:[.,]\d+)?))?\s*(мм|см|дм|м)(?![а-я])/);
    if (box && !('L' in dims)) {
      const k = UNIT[box[4]];
      const v = [box[1], box[2], box[3]].filter(Boolean).map((x) => nice(num(x) * k));
      if (v.every((x) => x >= 5 && x <= 30000)) { [dims.L, dims.W] = v; if (v[2]) dims.H = v[2]; used.push(s); }
    }
    const words = t.split(/\s+/);
    // «Ширина» шкафа или стеллажа рядом с «глубиной» — длина вдоль стены (L), «глубина» — W.
    const deep = /глубин/.test(t) && !/длин/.test(t);
    words.forEach((w, i) => {
      let dim = DIMS.find(([, re]) => re.test(w));
      if (dim && deep && /^ширин/.test(w)) dim = ['L'];
      if (!dim || dim[0] in dims) return;
      const rest = words.slice(i + 1, i + 9).join(' ');
      const m = rest.match(/^(?:[а-я]+\s+){0,3}?(?:от\s+|около\s+|до\s+|примерно\s+|порядка\s+)?(\d+(?:[.,]\d+)?)(?:\s*(?:–|-|—|до)\s*(\d+(?:[.,]\d+)?))?\s*(мм|см|дм|м)(?![а-я])/);
      if (!m) return;
      const k = UNIT[m[3]];
      const v = nice(((num(m[1]) + num(m[2] ?? m[1])) / 2) * k);
      if (v >= 5 && v <= 30000) { dims[dim[0]] = v; if (!used.includes(s)) used.push(s); }
    });
  }
  return { dims, used };
}

/**
 * Выписка из страницы: на что похоже незнакомое (изделие базы — в определении «Пуф — …» сильнее, чем дальше по тексту),
 * размеры, детали (слова деталей словаря), цитата. Ничего похожего — null.
 */
export function extractKnowledge(subject, page, kb) {
  const text = String(page?.text ?? '');
  if (!text.trim()) return null;
  const sub = key(subject).trim();
  const forms = wordForms(sub).map(key);
  const all = sentences(text).filter((s) => !/^=+.*=+$/.test(s));
  const has = (s, f) => plain(s).includes(` ${f} `);
  const mentions = all.filter((s) => forms.some((f) => has(s, f)));
  // Определение: первая фраза статьи (так пишут энциклопедии), если в ней само слово; иначе — первое предложение со
  // словом и «—» / «это» / «называ…». Скобки с происхождением слова («фр. couchette — ложе») не в счёт.
  const def = (mentions[0] === all[0] ? all[0] : mentions.find((s) => /\s[—–-]\s|\sэто\s|называ/.test(` ${key(s)} `))) ?? all[0] ?? '';
  const core = def.replace(/\([^()]*\)/g, ' ');
  // На что похоже: изделие базы, названное в определении (раньше — сильнее), или родовое слово определения («ложе» —
  // кровать, таблица rita_genus); затем изделия по всему тексту.
  const score = new Map(), inDef = new Set();
  const put = (name, s) => { if (s > 0 && name !== sub) score.set(name, Math.max(score.get(name) ?? 0, s)); };
  for (const { form, name } of productForms(kb, sub)) {
    const d = plain(core).indexOf(` ${form} `);
    let s = d >= 0 ? 6 - Math.min(4, d / 40) : 0;
    if (d >= 0) inDef.add(name);
    for (const x of all) if (x !== def && has(x, form)) s += 0.5;
    put(name, s * (GENERAL.has(name) && d < 0 ? 0.5 : 1));
  }
  for (const g of kb?.tables?.genus ?? []) {
    const ds = wordForms(key(g.word)).map((f) => plain(core).indexOf(` ${f} `)).filter((i) => i >= 0);
    if (!ds.length) continue;
    inDef.add(g.product);
    put(g.product, (5 - Math.min(4, Math.min(...ds) / 40)) * Number(g.w ?? 1));
  }
  const ranked = [...score].sort((a, b) => b[1] - a[1]);
  if (!ranked.length) return null;
  const [like, best] = ranked[0];
  // Размеры — сначала там, где говорится о самом изделии, затем во всём тексте.
  let { dims, used } = dimsOf(mentions.length ? mentions : all);
  if (!Object.keys(dims).length) ({ dims, used } = dimsOf(all));
  const P = (kb?.tables?.product ?? []).find((p) => p.name === like);
  const pd = String(P?.dims ?? 'L,W,H').split(',');
  // Детали: слова деталей словаря, что встречаются в тексте.
  const parts = [...new Set((kb?.tables?.lexeme ?? []).filter((l) => String(l.concept).startsWith('part:') && /[а-я]/.test(l.form) && String(l.form).length >= 4)
    .filter((l) => all.some((s) => has(s, key(l.form)))).map((l) => String(l.concept).slice(5)))].filter((p) => p !== like && p !== sub && !(kb?.tables?.product ?? []).some((x) => x.name === p)).slice(0, 8);
  const size = pd.every((k) => k in dims) && pd.length >= 2
    ? pd.map((k) => dims[k]).join('×')
    : [['H', 'высота'], ['W', 'ширина'], ['L', 'длина'], ['D', 'диаметр']].filter(([k]) => k in dims && pd.includes(k)).map(([k, w]) => `${w} ${dims[k]}`).join(', ');
  const answer = `как ${like}${size ? `, ${size}` : ''}`;
  const quote = [...new Set([def, ...used])].filter(Boolean).join(' ').replace(/\s+/g, ' ').slice(0, 300);
  return { like, dims, parts, answer, quote, confidence: inDef.has(like) ? (Object.keys(dims).length || best >= 4 ? 'high' : 'medium') : best >= 1 ? 'medium' : 'low',
    others: ranked.slice(1, 4).map(([n]) => n) };
}

/**
 * Порядок чтения: статья, чьё название — само слово, — первой; то же слово с уточнением про вещь («Пуф (мебельное
 * изделие)») — следом; «(значения)» — последней.
 */
const THING = /мебел|издели|устройств|оборудован|техник|инструмент|конструкц|детал|машин|прибор|сооружен|предмет/;
function rank(hits, subject) {
  const forms = new Set(wordForms(key(subject)).map(key));
  const w = (h) => {
    const title = key(h.title), t = title.replace(/\s*\(.*\)\s*$/, '').trim(), note = title.match(/\(([^)]*)\)\s*$/)?.[1] ?? '';
    if (/значения/.test(note)) return 4;
    if (forms.has(t)) return !note ? 0 : THING.test(note) ? 0.5 : 2;
    return t.startsWith(key(subject)) ? 1 : 3;
  };
  return [...hits].sort((a, b) => w(a) - w(b));
}

/**
 * Поиск знания: источники по очереди → статьи → выписка; первое, где нашлось «на что похоже», — предложение.
 * onEvent: { type: search, source, query, hits } · { type: read, source, title, url } · { type: found, proposal, source }.
 */
export async function research(subject, { kb, sources = [], onEvent = () => {}, max = 3 } = {}) {
  const sub = String(subject ?? '').trim();
  const read = [];
  if (!sub) return { ok: false, subject: sub, read };
  for (const src of sources) {
    let hits;
    try { hits = await src.search(sub); } catch (err) { read.push({ source: src.name, error: String(err?.message ?? err) }); continue; }
    onEvent({ type: 'search', source: src.name, query: sub, hits });
    for (const hit of rank(hits, sub).slice(0, max)) {
      onEvent({ type: 'read', source: src.name, title: hit.title, url: hit.url });
      let page;
      try { page = await src.read(hit); } catch (err) { read.push({ source: src.name, title: hit.title, url: hit.url, error: String(err?.message ?? err) }); continue; }
      const k = extractKnowledge(sub, page, kb);
      read.push({ source: src.name, title: page.title, url: page.url, found: !!k });
      if (!k) continue;
      const source = cleanSource({ name: src.name, title: page.title, url: page.url, quote: k.quote });
      onEvent({ type: 'found', proposal: k, source });
      return { ok: true, subject: sub, proposal: k, source, read };
    }
  }
  return { ok: false, subject: sub, read };
}
