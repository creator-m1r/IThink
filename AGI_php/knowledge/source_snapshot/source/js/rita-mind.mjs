/**
 * Разум Риты — самообучение (D-32, docs/ai-cad/autonomous/16-RITA.md, «Самообучение»): знания, которых нет в базе,
 * Рита получает сама — из удачных построек агентов, моделей и людей, из ответов на свои вопросы и из оценок опыта.
 * Чистые функции; то же правило оценки опыта — на сервере (Rita/brain/learning/RitaMind.php).
 *
 *   generalizeProduct(name, commands, ctx) — постройка → схема изделия от габарита L × W × H: толщины и отступы —
 *                                            числами, места и большие размеры — долями габарита, «у дальнего края» —
 *                                            от края. Проверка: схема по умолчанию повторяет постройку, в 1,5 раза —
 *                                            строится. → { product, kind, fidelity, scaled } или { error }
 *   objectWord(text, kb)                   — какое изделие просит человек («спроектируй пуф 400×400» → «пуф»)
 *   wordForms(word)                        — падежные формы для узнавания изделия (пуф, пуфа, пуфу, пуфом…)
 *   inquire(text, rita)                   — вопросы Риты: что это, на что похоже, какие размеры, что принято само
 *   answerToProduct(question, answer, kb)  — ответ «как табурет, высота 420» → изделие-потомок с параметрами
 *   reflect(records, kb)                   — оценка опыта: что учить (слова, примеры, изделия), что спросить, что
 *                                            доверить всем, что отклонить
 */
import { normalize, tokenize, parseValues, stem } from './rita-text.mjs';
import { expandTemplate } from './rita-engineer.mjs';
import { parseRcl } from './rita-rcl.mjs';

const r3 = (x) => Math.round(x * 1000) / 1000 + 0;
const keyOf = (s) => String(s ?? '').toLowerCase().replace(/ё/g, 'е').replace(/_/g, ' ').trim();
const CREATE = new Set(['box', 'cylinder', 'tube', 'sphere', 'cone', 'shaft', 'loft']);
const DIM = ['L', 'W', 'H'];

/** Число как выражение: доля габарита («0.25*L»), от дальнего края («L-50»), или само число. */
function along(v, T, ax, { size = 0, abs = false } = {}) {
  const D = DIM[ax];
  if (Math.abs(v) < 1e-6) return '0';
  if (abs) return String(r3(v));
  const far = T - (v + size);
  // Деталь у дальнего края: место — от края (ножки у правого края остаются у края при любой длине).
  if (Math.abs(far) <= 1.5) return size ? `{${D}-${sizeExpr(size, T, ax)}}` : `{${D}}`;
  const small = (x) => Math.abs(x) <= Math.max(60, 0.06 * T);
  if (small(v)) return String(r3(v));
  if (small(far) && size) return `{${D}-${r3(far)}-${sizeExpr(size, T, ax)}}`;
  return `{${r3(v / T)}*${D}}`;
}
/** Размер детали: тонкое (толщина, сечение) — числом; большое — долей габарита. */
function sizeExpr(s, T, ax) {
  if (s <= Math.max(60, 0.06 * T) || T <= 0) return String(r3(s));
  if (Math.abs(s - T) <= 1.5) return DIM[ax];
  return `${r3(s / T)}*${DIM[ax]}`;
}
const wrap = (e) => (/^[\d.-]+$/.test(e) || e.startsWith('{') ? e : `{${e}}`);

/**
 * Постройка → схема изделия. commands — команды RCL (как построены), ctx: { kb, compile(commands) → { bodies } }.
 * Тела сдвигаются в начало координат (угол габарита — 0, 0, 0). Не создающие команды (отверстия, скругления, цвет) —
 * как есть: они ссылаются на детали по имени.
 */
export function generalizeProduct(name, commands, { kb, compile, text = '', words = null, base = null, purpose = null } = {}) {
  const nm = keyOf(name).replace(/\s+/g, ' ');
  if (!/^[а-яa-z][а-яa-z0-9 -]{1,38}$/.test(nm)) return { error: 'имя изделия — слово или два, до 40 букв' };
  const list = commands.filter((c) => c.cmd !== 'none' && kb.commands.has(c.cmd));
  if (!list.some((c) => CREATE.has(c.cmd))) return { error: 'в постройке нет деталей' };
  const comp = compile(list);
  const boxes = (comp.bodies ?? []).filter((b) => b.isNew && Array.isArray(b.box)).map((b) => b.box);
  if (!boxes.length) return { error: 'детали не построились' };
  const lo = [0, 1, 2].map((k) => Math.min(...boxes.map((b) => b[0][k]))), hi = [0, 1, 2].map((k) => Math.max(...boxes.map((b) => b[1][k])));
  const T = hi.map((x, k) => x - lo[k]);
  const lines = [];
  for (const c of list) {
    const C = kb.commands.get(c.cmd);
    const a = c.args ?? {};
    const parts = [c.cmd];
    const sizeOf = (k) => (Array.isArray(a.size) ? a.size[k] : c.cmd === 'box' ? [a.l, a.w ?? a.l, a.h ?? a.l][k] ?? 0 : 0);
    for (const s of C.slots) {
      const v = a[s.slot];
      if (v === undefined || v === null || v === false) continue;
      if (v === true) { parts.push(s.slot); continue; }
      let txt;
      if (!CREATE.has(c.cmd) || typeof v === 'string' || (Array.isArray(v) && typeof v[0] === 'string')) {
        txt = Array.isArray(v) ? (Array.isArray(v[0]) ? v.map((p) => p.join(s.type === 'steps' || s.type === 'stations' ? ':' : ',')).join(';') : v.join(',')) : String(v);
        txt = txt.replace(/\s+/g, '_');
      } else if (s.slot === 'size' && Array.isArray(v)) {
        txt = v.map((x, k) => wrap(sizeExpr(x, T[k], k))).join(',');
      } else if (['at', 'center', 'from', 'to'].includes(s.slot) && Array.isArray(v)) {
        const pts = Array.isArray(v[0]) ? v : [v];
        const corner = c.cmd === 'box' && s.slot === 'at';
        txt = pts.map((p) => p.map((x, k) => along(x - lo[k], T[k], k, { size: corner ? sizeOf(k) : 0 })).join(',')).join(';');
      } else if (s.slot === 'stations' && Array.isArray(v)) {
        // Станции формы: место — доля длины по оси, ширина и высота — доли габарита, низ — доля высоты.
        // Без at сечения стоят от начала координат: сдвиг в угол габарита — в самих станциях (место, низ, смещение u).
        const ax = { x: 0, y: 1, z: 2 }[a.axis ?? 'x'], wa = ax === 0 ? 1 : 0, ha = ax === 2 ? 1 : 2;
        const off = Array.isArray(a.at) ? [0, 0, 0] : lo;
        txt = v.map(([p, w, h, z, n, u]) => {
          const uu = (u ?? 0) - off[wa];
          return [along(p - off[ax], T[ax], ax), wrap(sizeExpr(w, T[wa], wa)), wrap(sizeExpr(h, T[ha], ha)),
            ax === 2 ? String(r3((z ?? 0) - off[1])) : along((z ?? 0) - off[2], T[2], 2), String(n ?? (a.shape === 'airfoil' ? 0 : 2)), ...(Math.abs(uu) > 1e-6 ? [along(uu, T[wa], wa)] : [])].join(':');
        }).join(';');
      } else if (['d', 'r'].includes(s.slot) && typeof v === 'number') {
        const ref = Math.min(T[0], T[1]);
        txt = v > Math.max(60, 0.3 * ref) ? `{${r3(v / ref)}*min(L,W)}` : String(r3(v));
      } else if (s.slot === 'h' && typeof v === 'number') {
        const ax = { x: 0, y: 1, z: 2 }[a.axis ?? 'z'];
        txt = wrap(sizeExpr(v, T[ax], ax));
      } else if (typeof v === 'number') txt = String(r3(v));
      else if (Array.isArray(v) && Array.isArray(v[0])) txt = v.map((p) => p.map(r3).join(s.type === 'steps' ? ':' : ',')).join(';');
      else if (Array.isArray(v)) txt = v.map(r3).join(',');
      else txt = String(v);
      parts.push(`${s.slot}=${txt}`);
    }
    lines.push(parts.join(' '));
  }
  const template = lines.join('\n');
  const defaults = `L=${r3(T[0])};W=${r3(T[1])};H=${r3(T[2])}`;
  const vars = { L: T[0], W: T[1], H: T[2] };
  // Проверка: по умолчанию — та же постройка; крупнее в 1,5 раза — строится без ошибок.
  let fidelity = false, scaled = false;
  try {
    const again = parseRcl(expandTemplate(template, vars), kb);
    const b2 = compile(again.commands).bodies.filter((b) => b.isNew).map((b) => b.box);
    fidelity = !again.errors.length && b2.length === boxes.length && b2.every((b, i) => [0, 1].every((e) => [0, 1, 2].every((k) => Math.abs(b[e][k] - (boxes[i][e][k] - lo[k])) <= 1.5)));
    const big = parseRcl(expandTemplate(template, { L: T[0] * 1.5, W: T[1] * 1.5, H: T[2] * 1.5 }), kb);
    const c3 = compile(big.commands);
    scaled = !big.errors.length && !(c3.errors ?? []).length;
  } catch { /* схема не разворачивается — fidelity = false */ }
  const roles = new Set(list.filter((c) => CREATE.has(c.cmd)).map((c) => roleName(c.args?.name, kb)).filter(Boolean));
  const family = list.some((c) => c.cmd === 'loft') ? 'form' : roles.has('top') && roles.has('post') ? 'legs' : roles.has('side') && (roles.has('shelf') || roles.has('top')) ? 'carcass' : 'learned';
  const partNames = [...new Set(list.filter((c) => CREATE.has(c.cmd)).map((c) => keyOf(c.args?.name ?? c.cmd)))];
  const title = nm[0].toUpperCase() + nm.slice(1);
  return {
    product: { name: nm, title_ru: title, words: (words ?? wordForms(nm)).join(','), dims: 'L,W,H', defaults, template,
      help_ru: `Выучено${text ? ` из «${String(text).slice(0, 80)}»` : ''}: ${partNames.join(', ')}` },
    kind: { base, family, purpose },
    fidelity, scaled, size: T.map(r3),
  };
}

function roleName(name, kb) {
  const k = keyOf(name).replace(/\s+\d+$/, '');
  const roles = kb.tables?.part_role ?? [];
  const hit = roles.find((r) => keyOf(r.part) === k) ?? roles.find((r) => stem(keyOf(r.part)) === stem(k.split(' ')[0]));
  return hit?.role ?? null;
}

/** Падежные формы существительного (для узнавания изделия по слову): по окончанию. Сочетание — формы первого слова. */
export function wordForms(word) {
  const w = keyOf(word);
  const [head, ...rest] = w.split(' ');
  const tail = rest.length ? ` ${rest.join(' ')}` : '';
  let forms;
  if (/[аяь]$/.test(head) && !/ья$/.test(head)) {
    const s = head.slice(0, -1);
    forms = head.endsWith('а') ? [head, `${s}у`, `${s}${/[гкхжшчщ]$/.test(s) ? 'и' : 'ы'}`, `${s}ой`, `${s}е`] : head.endsWith('я') ? [head, `${s}ю`, `${s}и`, `${s}ей`, `${s}е`] : [head, `${s}я`, `${s}ю`, `${s}ем`, `${s}и`];
  } else if (/[оеё]$/.test(head)) forms = [head];
  else if (/й$/.test(head)) { const s = head.slice(0, -1); forms = [head, `${s}я`, `${s}ю`, `${s}ем`, `${s}и`]; }
  else forms = [head, `${head}а`, `${head}у`, `${head}ом`, /[гкхжшчщ]$/.test(head) ? `${head}и` : `${head}ы`, `${head}е`];
  return [...new Set(forms.map((f) => f + tail))];
}

const ASK_VERBS = /^(спроектируй|спроектировать|сделай|сделать|построй|построить|нарисуй|смоделируй|создай|создать|нужен|нужна|нужно|нужны|хочу|мне|модель|прошу|давай|сконструируй|придумай|разработай|изготовь|собери|какой|какая|какое|новый|новая|новое|небольшой|небольшая|большой|большая|простой|простая|маленький|маленькая|для|из|с|со|и|в|на|по|размером|размеры|это|что-нибудь|что-то|пожалуйста|рита)$/;
/**
 * Какое изделие просит человек: первое существительное после «спроектируй / сделай / нужен…», не служебное, не число и
 * не подсказка размера. «Спроектируй пуф 400×400×420» → «пуф». → { word, known } или null.
 */
export function objectWord(text, kb) {
  const tokens = tokenize(normalize(text), kb);
  for (const t of tokens) {
    if (t.kind !== 'w') continue;
    const w = t.form;
    if (w.length < 3 || ASK_VERBS.test(w) || /^(длин|ширин|высот|глубин|толщин|диаметр|радиус|отступ|шаг)/.test(w)) continue;
    if (/(ый|ий|ой|ая|яя|ое|ее|ые|ие|ую|юю|ого|его)$/.test(w) && w.length > 4) continue; // прилагательное
    // Знакомо и то, что Рита строит командой или знает как деталь: вал, шестерня, цилиндр, полка — не «что это?».
    const word = (kb.lookup?.(t) ?? []).some((h) => (h.kind === 'cmd' && kb.commands.get(h.value)?.kind === 'create') || h.kind === 'part');
    const known = word || (kb.tables?.product ?? []).some((p) => String(p.words).split(',').map(keyOf).includes(w));
    return { word: lemma(w), form: w, known };
  }
  return null;
}

/** Именительный падеж из винительного после «сделай, спроектируй»: банкетку → банкетка, тахту → тахта, люстру → люстра. */
export function lemma(w) {
  if (/[^аеиоуыэюя]у$/.test(w) && w.length > 3) return `${w.slice(0, -1)}а`;
  if (/[^аеиоуыэюя]ю$/.test(w) && w.length > 3) return `${w.slice(0, -1)}я`;
  return w;
}

/** Похожие изделия базы: по словам запроса в назначении, описании и деталях; иначе — самые общие роды. */
function similar(text, kb, n = 4) {
  const ws = normalize(text).replace(/[^a-zа-я0-9 ]+/g, ' ').split(/\s+/).filter((w) => w.length >= 4).map(stem);
  const kinds = new Map((kb.tables?.product_kind ?? []).map((k) => [k.name, k]));
  const scored = (kb.tables?.product ?? []).map((p) => {
    const hay = `${p.help_ru ?? ''} ${kinds.get(p.name)?.purpose ?? ''} ${p.template}`.toLowerCase().replace(/ё/g, 'е');
    return { p, score: ws.reduce((a, w) => a + (hay.includes(w) ? 1 : 0), 0) };
  }).filter((x) => x.score > 0).sort((a, b) => b.score - a.score).map((x) => x.p.name);
  const general = ['табурет', 'стол', 'тумба', 'стеллаж', 'коробка', 'корпус', 'рама'];
  return [...new Set([...scored, ...general])].filter((x) => (kb.tables?.product ?? []).some((p) => p.name === x)).slice(0, n);
}

/**
 * Вопросы Риты по запросу: изделие незнакомо — что это и на что похоже, какие размеры, из чего состоит; изделие
 * знакомо — что принято само (размеры по умолчанию) и замечания правил. → [{ id, kind, subject, ask, options?, teach? }]
 */
export function inquire(text, rita) {
  const kb = rita.kb;
  const prod = rita.product?.(text);
  const out = [];
  if (prod) {
    for (const a of prod.assumed.filter((x) => ['L', 'W', 'H', 'D'].includes(x.k))) {
      out.push({ id: `assume:${prod.name}:${a.k}`, kind: 'assumption', subject: prod.name, param: a.k,
        ask: `${a.title[0].toUpperCase()}${a.title.slice(1)} не названа — принято ${a.v} мм. Подходит?`, options: ['да', `другое: ${a.title} …`] });
    }
    for (const c of prod.checks.filter((x) => x.level !== 'info')) out.push({ id: `rule:${c.id}`, kind: 'rule', subject: prod.name, ask: `${c.msg}. Исправить: ${c.advice ?? 'как?'}`, options: ['исправь', 'оставь так'] });
    return out;
  }
  const obj = objectWord(text, kb);
  if (!obj || obj.known) return out;
  const like = similar(text, kb);
  const titles = like.map((n) => kb.tables.product.find((p) => p.name === n)?.title_ru.toLowerCase() ?? n);
  out.push({ id: `what:${obj.word}`, kind: 'unknown_product', subject: obj.word,
    ask: `Не знаю, что такое «${obj.word}». На что это похоже из того, что я умею: ${titles.join(', ')}? Или опиши, из каких деталей оно состоит.`,
    options: like.map((n) => `как ${n}`), teach: { tool: 'cad_rita_answer', example: { id: `what:${obj.word}`, answer: `как ${like[0] ?? 'табурет'}, высота 420` } } });
  const vals = parseValues(tokenize(normalize(text), kb), kb);
  if (!vals.some((v) => v.kind === 'vec3' || v.kind === 'vec2')) out.push({ id: `size:${obj.word}`, kind: 'size', subject: obj.word, ask: `Какие габариты у «${obj.word}»: длина × ширина × высота, мм?` });
  return out;
}

/**
 * Ответ на вопрос «что это» → изделие-потомок: «как табурет», «похоже на стол, высота 600», «это тумба 400×400×450».
 * → { product, kind } (родитель — названное изделие, свои параметры — из ответа) или null.
 */
export function answerToProduct(question, answer, kb) {
  if (question?.kind !== 'unknown_product' || !question.subject) return null;
  const a = keyOf(answer).replace(/[^a-zа-я0-9×x. -]+/g, ' ').replace(/\s+/g, ' ');
  const names = (kb.tables?.product ?? []).map((p) => ({ p, forms: String(p.words).split(',').map(keyOf).filter(Boolean) }));
  let base = null, at = Infinity;
  for (const { p, forms } of names) for (const f of [keyOf(p.name), ...forms]) { const i = ` ${a} `.indexOf(` ${f} `); if (i >= 0 && (i < at || (i === at && f.length > (base?.len ?? 0)))) { base = { p, len: f.length }; at = i; } }
  if (!base) return null;
  const P = base.p;
  const defaults = [];
  const tokens = tokenize(normalize(answer), kb), vals = parseValues(tokens, kb);
  const size = vals.find((v) => v.kind === 'vec3') ?? vals.find((v) => v.kind === 'vec2');
  const dims = String(P.dims).split(',');
  if (size) size.nums.forEach((n, k) => { if (dims[k]) defaults.push(`${dims[k]}=${n}`); });
  const CUES = { L: /^длин/, W: /^(ширин|глубин)/, H: /^высот/, D: /^диаметр/ };
  for (const [k, re] of Object.entries(CUES)) {
    if (defaults.some((d) => d.startsWith(`${k}=`)) || !dims.includes(k)) continue;
    const i = tokens.findIndex((t) => t.kind === 'w' && re.test(t.form));
    const v = i >= 0 ? vals.find((x) => x.t0 > i && x.t0 - i <= 2 && (x.kind === 'int' || x.kind === 'num')) : null;
    if (v) defaults.push(`${k}=${v.nums[0]}`);
  }
  const nm = keyOf(question.subject);
  return {
    product: { name: nm, title_ru: nm[0].toUpperCase() + nm.slice(1), words: wordForms(nm).join(','), dims: P.dims, defaults: defaults.join(';'), template: '...',
      help_ru: `Как ${P.title_ru.toLowerCase()} (выучено из ответа: «${String(answer).slice(0, 80)}»)` },
    kind: { base: P.name, family: (kb.tables?.product_kind ?? []).find((k) => k.name === P.name)?.family ?? null, purpose: null },
  };
}

/**
 * Оценка опыта (то же правило — RitaMind::reflect на сервере). records — [{ request, score (−1…1), correction?, rcl?,
 * product?, unknown?: [слова] }] из журнала приложения или сайта. → { products: { имя: { good, bad, verdict } },
 * words: [{ word, n }], examples: [{ text, expect }], questions: [{ kind, subject, ask, n }] }.
 *   verdict: trusted — 2 и больше «верно» и «верно» вдвое больше, чем «не то»; rejected — 3 и больше «не то» и их больше;
 *   иначе new.
 */
export function reflect(records, kb) {
  const products = {}, words = new Map(), examples = [], failed = new Map();
  const names = (kb?.tables?.product ?? []).map((p) => ({ name: p.name, forms: String(p.words).split(',').map(keyOf).filter(Boolean) }));
  for (const r of records ?? []) {
    const req = ` ${keyOf(normalize(r.request ?? ''))} `;
    const prod = r.product ?? names.find((p) => p.forms.some((f) => req.includes(` ${f} `)))?.name ?? null;
    if (prod) {
      const p = products[prod] ?? (products[prod] = { good: 0, bad: 0 });
      if (r.score > 0) p.good++; else if (r.score < 0) p.bad++;
    }
    for (const w of r.unknown ?? []) words.set(w, (words.get(w) ?? 0) + 1);
    if (r.correction && r.request) examples.push({ text: r.request, expect: r.correction });
    if (r.score < 0 && !r.correction && r.request) { const k = keyOf(r.request).slice(0, 120); failed.set(k, (failed.get(k) ?? 0) + 1); }
  }
  for (const p of Object.values(products)) p.verdict = p.good >= 2 && p.good >= 2 * p.bad ? 'trusted' : p.bad >= 3 && p.bad > p.good ? 'rejected' : 'new';
  const questions = [
    ...[...words].filter(([, n]) => n >= 2).map(([w, n]) => ({ kind: 'unknown_word', subject: w, ask: `Что значит «${w}»? Это деталь, действие или размер?`, n })),
    ...[...failed].map(([t, n]) => ({ kind: 'failed', subject: t, ask: `Запрос «${t}» построен не так. Как правильно — команды или из каких деталей?`, n })),
  ].sort((a, b) => b.n - a.n);
  return { products, words: [...words].map(([word, n]) => ({ word, n })).sort((a, b) => b.n - a.n), examples, questions };
}
