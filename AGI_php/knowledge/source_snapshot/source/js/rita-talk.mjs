/**
 * Рита — свободное общение (этап «Свободное общение», docs/ai-cad/autonomous/16-RITA.md).
 *
 * Раньше любая фраза в чате уходила в построение: «Привет» без языковой модели давало ошибку. Этот модуль отделяет
 * разговор от работы: здоровается, отвечает о себе и умениях, о сцене, об изделиях и правилах своей базы знаний, о
 * книгах библиотеки, объясняет последнее решение, а команды и задачи на проектирование отдаёт в построение.
 *
 *   dialogAct(text, kb) → { act, score, topic, isQuestion }
 *     вид реплики по таблице rita_talk_act (регулярное выражение по нормализованному тексту), тема — изделие базы
 *     или слово после «что такое/про»;
 *   routeUtterance(text, { rita, kb }) → 'talk' | 'build'
 *     команды, RCL и задачи на проектирование — 'build'; вопросы, приветствия, благодарности, «почему» — 'talk';
 *     мягкая просьба («а можно сделать стол короче?») остаётся разговором с предложением постройки;
 *   createTalk({ kb, rita = null, seed = 1 }) → talk
 *     talk.reply(text, ctx) → { act, route, reply, facts, actions, needsModel, prompt }
 *     talk.history — последние двадцать реплик ({ who, text, act, topic }).
 *
 * Знания — в SQL (Rita/kb/02-talk-schema.sql, 78-talk.sql): виды реплик, варианты ответов с подстановками и то, что
 * Рита знает о себе. Код только разбирает фразу, выбирает вариант (детерминированно по seed) и подставляет факты.
 * Никаких внешних библиотек, сети, DOM и eval: числа берутся из базы, сцены, книги или последнего решения.
 */
import { resolveProduct, evalExpr } from './rita-engineer.mjs';

const norm = (s) => String(s ?? '').toLowerCase().replace(/ё/g, 'е');
const tablesOf = (kb) => (kb?.tables ?? {});
const num = (v) => Number.isFinite(Number(v)) ? Number(v) : null;
const fmtNum = (v) => {
  const n = Number(v);
  if (!Number.isFinite(n)) return String(v);
  return Number.isInteger(n) ? String(n) : String(Math.round(n * 1000) / 1000).replace('.', ',');
};
const escRe = (s) => String(s).replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
/** Детерминированный выбор варианта: seed, вид и тема — без случайности. */
const hash = (s) => {
  let h = 2166136261;
  for (let i = 0; i < s.length; i++) { h ^= s.charCodeAt(i); h = Math.imul(h, 16777619); }
  return h >>> 0;
};
const cap = (s) => {
  const x = String(s ?? '');
  return x ? x[0].toUpperCase() + x.slice(1) : x;
};

const FAMILY_RU = {
  form: 'корпусное изделие', round: 'круглое изделие', legs: 'мебель на ножках', frame: 'каркасное изделие',
  fastener: 'крепёж', box: 'коробчатое изделие', carcass: 'корпусная мебель', sofa: 'мягкая мебель',
  machine: 'оборудование', bed: 'спальное изделие', bench: 'скамья',
};

const TALK_ACTS = new Set(['greeting', 'farewell', 'thanks', 'praise', 'complaint', 'smalltalk', 'about_self',
  'capabilities', 'question_knowledge', 'question_scene', 'question_book', 'why']);
const DETAIL = /(основани|ножк|столешниц|полк|стойк|плит|брус|рам[аеу]|царг|ящик|дверц|отверст|стенк|сидень|спинк|опор|кронштейн|вал|фланц|труб|уголк|подкос|ребр|косынк)/;
const IMPERATIVE = /(^|[^а-яa-z])(сделай|построй|добавь|покрась|убери|спроектируй|изготовь|создай|измени|исправь)(?![а-яa-z])/;
const SOFT = /(можно|можешь|можно ли|не мог бы|хотел|хотела|давай)/;
const CHANGE = /(короче|длиннее|выше|ниже|шире|уже|больше|меньше|толще|тоньше)/;
const PRONOUN = /(^|[^а-яa-z])(он|она|оно|его|ее|него|нее|этот|эта|это)(?![а-яa-z])/;

/** Есть ли во фразе предмет постройки: изделие базы или известная деталь. */
function hasObject(text, T) {
  if (findProduct(text, T)) return true;
  const t = norm(text);
  if (DETAIL.test(t)) return true;
  for (const lx of T.lexeme ?? []) {
    if (!/^(part|detail):/.test(String(lx.concept ?? ''))) continue;
    const f = norm(lx.form);
    if (f.length >= 4 && t.includes(f)) return true;
  }
  return false;
}

/** Изделие базы во фразе: самое длинное из названий и словоформ. */
function findProduct(text, T) {
  const t = norm(text);
  let best = null;
  for (const p of T.product ?? []) {
    const forms = [p.name, ...String(p.words ?? '').split(',')].map(norm).map((x) => x.trim()).filter(Boolean);
    for (const f of forms) {
      const re = new RegExp(`(^|[^а-яa-z0-9])${escRe(f)}($|[^а-яa-z0-9])`);
      if (!re.test(t)) continue;
      if (!best || f.length > best.len) best = { name: p.name, row: p, form: f, len: f.length };
    }
  }
  return best;
}

/** Слово после «что такое», «про» и подобных — тема незнакомого вопроса. */
function topicWord(text) {
  const t = norm(text);
  const strip = (s) => s.trim().replace(/[.,!?;:]+$/, '');
  const a = t.match(/(?:что такое|что значит|что это|расскажи про|расскажи мне про)\s+([а-яa-z0-9-]+(?:\s+[а-яa-z0-9-]+){0,3})/);
  if (a) return strip(a[1]);
  const b = t.match(/(?:^|\s)про\s+([а-яa-z0-9-]+(?:\s+[а-яa-z0-9-]+){0,3})/);
  if (b) return strip(b[1]);
  return null;
}

const isQuestionOf = (t) => /\?\s*$/.test(t)
  || /^(что|кто|какой|какая|какое|какие|сколько|почему|зачем|как|где|когда|куда|отчего|а можно|а какая|а какой|а сколько)(?![а-яa-z])/.test(t)
  || /(^|[^а-яa-z])(ли|можно)(?![а-яa-z])/.test(t) && /\?/.test(t);

/** Вид реплики и тема: таблица rita_talk_act, выбор по весу, затем по длине совпадения. */
export function dialogAct(text, kb) {
  const T = tablesOf(kb);
  const t = norm(text).trim();
  let best = null;
  for (const row of T.talk_act ?? []) {
    let m;
    try { m = new RegExp(String(row.pattern ?? ''), 'i').exec(t); } catch { continue; }
    if (!m) continue;
    const cand = { act: row.act, score: num(row.w) ?? 0, len: m[0].length };
    if (!best || cand.score > best.score || (cand.score === best.score && cand.len > best.len)) best = cand;
  }
  const product = findProduct(text, T);
  return {
    act: best?.act ?? 'unknown',
    score: best?.score ?? 0,
    topic: product ? product.name : topicWord(text),
    isQuestion: isQuestionOf(t),
  };
}

/** Текст — запись RCL? Тогда разбирать как разговор нечего. */
function looksRclText(text, kb, T) {
  const names = kb?.commands instanceof Map ? kb.commands : new Map((T.command ?? []).map((c) => [c.name, c]));
  const lines = String(text ?? '').split(/\n|;\s+/).map((l) => l.trim()).filter(Boolean);
  return lines.length > 0 && lines.every((l) => {
    const [head, ...rest] = l.split(/\s+/);
    return names.has(head) && rest.length > 0 && rest.every((p) => /^[a-z0-9]+(=\S+)?$/.test(p));
  });
}

/** Команда или задача на проектирование — в построение; вопрос и разговор — в ответ. */
export function routeUtterance(text, { rita = null, kb = null } = {}) {
  const K = kb ?? rita?.kb ?? null;
  const T = tablesOf(K);
  const t = norm(text).trim();
  if (looksRclText(text, K, T)) return 'build';
  const d = dialogAct(text, K);
  const soft = SOFT.test(t);
  if (IMPERATIVE.test(t) && hasObject(text, T) && !soft) return 'build';
  if (TALK_ACTS.has(d.act)) return 'talk';
  if (d.isQuestion) return 'talk';
  if (d.act === 'design_task' || d.act === 'command') return 'build';
  try { if (rita?.understand?.(text)?.confident) return 'build'; } catch { /* не уверена — остаётся разговор */ }
  const p = findProduct(text, T);
  if (p && /[0-9]+\s*[x×*]\s*[0-9]+/.test(t)) return 'build';
  if (p && !d.isQuestion) return 'build';
  return 'talk';
}

/** Условие ответа: пусто или список morning/evening/night/known_user/has_scene/empty_scene/has_books/no_books. */
function condList(cond) {
  return String(cond ?? '').split(',').map((x) => norm(x).trim()).filter(Boolean);
}
function condOk(cond, flags) {
  const now = flags.now instanceof Date ? flags.now : new Date(flags.now ?? Date.now());
  const hour = now.getHours();
  for (const c of condList(cond)) {
    if (c === 'morning' && !(hour >= 5 && hour < 12)) return false;
    if (c === 'evening' && !(hour >= 18 && hour < 23)) return false;
    if (c === 'night' && !(hour >= 23 || hour < 5)) return false;
    if (c === 'known_user' && !flags.name) return false;
    if (c === 'has_scene' && !(flags.bodies > 0)) return false;
    if (c === 'empty_scene' && !(flags.bodies === 0)) return false;
    if (c === 'has_books' && !(flags.books > 0)) return false;
    if (c === 'no_books' && !(flags.books === 0)) return false;
  }
  return true;
}

/** Ответ по виду реплики: сначала самые конкретные условия, внутри группы — детерминированно по seed. */
function pickReply(T, act, flags, seed, topic) {
  const rows = (T.talk_reply ?? []).filter((r) => r.act === act && condOk(r.cond, flags));
  if (!rows.length) return null;
  rows.sort((a, b) => (num(a.ord) ?? 0) - (num(b.ord) ?? 0));
  const spec = Math.max(...rows.map((r) => condList(r.cond).length));
  const top = rows.filter((r) => condList(r.cond).length === spec);
  return top[hash(`${seed}|${act}|${topic ?? ''}`) % top.length];
}

/** Подстановки {name}, {products}, {bodies}, {books}, {topic}, {fact}; пустое имя не оставляет запятых. */
function fill(text, subs) {
  let s = String(text ?? '');
  for (const [k, v] of Object.entries(subs ?? {})) s = s.split(`{${k}}`).join(v == null ? '' : String(v));
  return s.replace(/\s{2,}/g, ' ').replace(/\s+([!,.?;:])/g, '$1').replace(/,\s*([!?.;])/g, '$1').trim();
}

/** Значения по умолчанию изделия: формулы по порядку, при ссылке вперёд — повторные проходы. */
function defaultsOf(prod) {
  const vars = {};
  const rows = prod?.defaults ?? [];
  for (let pass = 0; pass < rows.length + 2; pass++) {
    let changed = false;
    for (const [k, expr] of rows) {
      if (vars[k] !== undefined) continue;
      try {
        const v = evalExpr(expr, vars);
        if (Number.isFinite(v)) { vars[k] = v; changed = true; }
      } catch { /* формула ждёт другой параметр — следующий проход */ }
    }
    if (!changed) break;
  }
  return vars;
}

/** Связанное правило базы: сначала то, что упоминает параметр и прогиб. */
function relatedRule(T, prod, param) {
  const scopes = new Set([prod?.name, prod?.family, ...(prod?.chain ?? [])].filter(Boolean));
  const cands = (T.rule ?? []).filter((r) => scopes.has(r.scope));
  if (!cands.length) return null;
  const score = (r) => {
    let s = 0;
    if (param && new RegExp(`(^|[^a-zа-я])${escRe(param)}([^a-zа-я]|$)`).test(String(r.cond ?? ''))) s += 2;
    if (/прогн|прогиб/.test(String(r.msg_ru ?? ''))) s += 1;
    return s;
  };
  return [...cands].sort((a, b) => score(b) - score(a))[0];
}

/** Текст правила с подстановками: формулы считаются по значениям изделия; не вышло — правило не цитируем. */
function fillRule(text, vars) {
  const s = String(text ?? '').trim();
  if (!s) return '';
  let bad = false;
  const out = s.replace(/\{([^{}]*)\}/g, (m, expr) => {
    try {
      const v = evalExpr(expr, vars ?? {});
      if (!Number.isFinite(v)) { bad = true; return m; }
      return fmtNum(v);
    } catch { bad = true; return m; }
  });
  return bad ? '' : out;
}

/** Последнее решение: fixed и params в любом из принятых видов. */
function fixedList(last) {
  const out = [];
  const add = (param, value, extra = {}) => {
    if (value == null) return;
    if (typeof value === 'object' && !Array.isArray(value)) {
      out.push({ param, value: value.value ?? value.v ?? null, source: value.source ?? value.rule ?? value.why ?? null, ...extra });
    } else out.push({ param, value, ...extra });
  };
  const fx = last?.fixed;
  const fromText = (s) => {
    const nums = [...String(s).matchAll(/([0-9]+(?:[.,][0-9]+)?)/g)].map((m) => Number(m[1].replace(',', '.')));
    out.push({ param: null, value: nums.length ? nums.at(-1) : null, source: String(s) });
  };
  if (typeof fx === 'string') fromText(fx);
  else if (Array.isArray(fx)) {
    for (const e of fx) {
      if (typeof e === 'string') fromText(e);
      else if (e && typeof e === 'object') add(e.param ?? e.key ?? e.name ?? null, e.value ?? e.v ?? null, { source: e.source ?? e.rule ?? e.why ?? e.note ?? null });
      else add(null, e);
    }
  } else if (fx && typeof fx === 'object') for (const [k, v] of Object.entries(fx)) add(k, v);
  const pr = last?.params;
  if (pr && typeof pr === 'object') {
    if (Array.isArray(pr)) for (const e of pr) { if (e && typeof e === 'object') add(e.param ?? e.key ?? null, e.value ?? e.v ?? null, { source: e.source ?? null }); }
    else for (const [k, v] of Object.entries(pr)) add(k, v);
  }
  return out;
}

function sceneMass(scene) {
  const direct = num(scene?.massKg);
  if (direct != null) return direct;
  let sum = 0, any = false;
  for (const b of scene?.bodies ?? []) { const m = num(b?.massKg); if (m != null) { sum += m; any = true; } }
  return any ? Math.round(sum * 1000) / 1000 : null;
}
function sceneSize(scene) {
  const axes = [0, 1, 2].map(() => null);
  for (const b of scene?.bodies ?? []) {
    const s = b?.size;
    if (!Array.isArray(s)) continue;
    for (let i = 0; i < 3; i++) { const v = num(s[i]); if (v != null && (axes[i] == null || v > axes[i])) axes[i] = v; }
  }
  return axes.every((x) => x != null) ? axes : null;
}

/** Короткая подсказка модели: только факты, без домыслов. */
function modelPrompt(text, facts) {
  const lines = facts.slice(0, 12).map((f) => `- ${f.text}`);
  const p = `Ответь по-русски коротко, на «ты», без выдуманных чисел. Опирайся только на эти факты:\n${lines.join('\n')}`
    + (lines.length ? '' : `\n- В базе нет готового ответа на «${text}». Скажи об этом честно и предложи поискать.`);
  return p.slice(0, 1500);
}

export function createTalk({ kb, rita = null, seed = 1 } = {}) {
  const K = kb ?? rita?.kb ?? null;
  const T = tablesOf(K);
  let lastProduct = null;
  const history = [];
  const selfRow = (k) => (T.self ?? []).find((x) => x.k === k)?.v ?? null;

  const flagsFor = (ctx) => ({
    name: ctx.name ?? null,
    now: ctx.now instanceof Date ? ctx.now : new Date(ctx.now ?? Date.now()),
    bodies: (ctx.scene?.bodies ?? []).length,
    books: 0,
  });

  function build(text, ctx, d, product, route) {
    const act = d.act === 'command' || d.act === 'design_task' ? d.act : 'design_task';
    const row = pickReply(T, act, flagsFor(ctx), seed, product?.name);
    const reply = fill(row?.text ?? 'Приняла задачу. Строю.', { topic: product?.name ?? 'изделие' });
    return {
      act, route,
      reply,
      facts: [{ kind: 'self', text: `задача на построение: ${product?.name ?? 'по фразе'}`, source: 'self' }],
      actions: [{ kind: 'build', label: 'Построить', args: { text: String(text), product: product?.name ?? null } }],
      needsModel: false,
      prompt: modelPrompt(text, []),
    };
  }

  function proposal(text, ctx, product) {
    const what = product?.name ? `${product.name} по этой фразе` : 'постройку по этой фразе';
    return {
      act: 'command', route: 'talk',
      reply: `Можно: сделаю ${what}. Нажми «Построить», если подходит.`,
      facts: [{ kind: 'self', text: 'мягкая просьба — предлагаю постройку, а не строю сразу', source: 'self' }],
      actions: [{ kind: 'build', label: 'Построить', args: { text: String(text), product: product?.name ?? null } }],
      needsModel: false,
      prompt: modelPrompt(text, []),
    };
  }

  function knowledge(text, ctx, d, product) {
    const t = norm(text);
    if (!product) {
      const topic = d.topic ?? topicWord(text) ?? 'это';
      const row = pickReply(T, 'unknown', flagsFor(ctx), seed, topic);
      const facts = [{ kind: 'self', text: `в базе нет изделия «${topic}»`, source: 'self' }];
      const needsModel = Boolean(ctx.ask);
      return {
        act: 'unknown', route: 'talk',
        reply: fill(row?.text ?? 'Не знаю, что такое «{topic}».', { topic }),
        facts,
        actions: [{ kind: 'research', label: 'Найти самой', args: { subject: topic } }],
        needsModel,
        prompt: needsModel ? modelPrompt(text, facts) : '',
      };
    }
    const prod = resolveProduct(product.name, { tables: T }) ?? product.row;
    const template = pickReply(T, 'question_knowledge', flagsFor(ctx), seed, product.name);
    const buildAction = { kind: 'build', label: `Построить ${product.name}`, args: { product: product.name, text: String(text) } };

    if (/из чего|материал/.test(t)) {
      const mats = (T.material ?? []).slice(0, 6).map((m) => m.title_ru ?? m.name).filter(Boolean);
      const fact = mats.length ? `Материалы из базы: ${mats.join(', ')}.` : 'Материала для этого изделия в базе нет.';
      return {
        act: 'question_knowledge', route: 'talk', reply: fill(template?.text ?? '{fact}', { fact }),
        facts: [{ kind: 'kb', text: fact, source: 'kb' }], actions: [buildAction], needsModel: false,
        prompt: modelPrompt(text, []),
      };
    }

    let cue = null;
    const consider = (q, cueText) => {
      const at = t.indexOf(cueText);
      if (at < 0) return;
      if (!cue || at < cue.at || (at === cue.at && cueText.length > cue.cue.length)) cue = { q, cue: cueText, at };
    };
    for (const q of prod.params ?? []) for (const c of String(q.cues ?? '').split(',')) consider(q, norm(c).trim());
    if (!cue) for (const [param, cues] of Object.entries({ L: ['длин'], W: ['ширин', 'глубин'], H: ['высот'] })) {
      for (const c of cues) consider({ param, title_ru: { L: 'длина', W: 'ширина', H: 'высота' }[param], cues: c }, c);
    }
    if (!cue && /диаметр/.test(t) && (prod.params ?? []).some((q) => q.param === 'dr')) {
      cue = { q: (prod.params ?? []).find((q) => q.param === 'dr'), cue: 'диаметр', at: t.indexOf('диаметр') };
    }

    if (cue) {
      const vars = defaultsOf(prod);
      const value = vars[cue.q.param];
      if (value != null) {
        const title = cue.q.title_ru ?? cue.q.param;
        const rule = relatedRule(T, prod, cue.q.param);
        let fact = `${prod.title_ru ?? product.name}: ${title} — ${fmtNum(value)} мм по умолчанию`;
        const facts = [{ kind: 'kb', text: fact, source: 'kb' }];
        if (rule) {
          const clean = fillRule(rule.msg_ru ?? rule.advice_ru ?? '', vars);
          if (clean) fact += `. Правило ${rule.id}: ${clean}`;
          else fact += `. Правило ${rule.id}`;
          facts.push({ kind: 'kb', text: `правило ${rule.id}: ${clean || 'совет базы'}`, source: 'kb' });
        }
        return {
          act: 'question_knowledge', route: 'talk', reply: fill(template?.text ?? '{fact}', { fact }),
          facts, actions: [buildAction], needsModel: false, prompt: modelPrompt(text, []),
        };
      }
      const needsModel = Boolean(ctx.ask);
      return {
        act: 'question_knowledge', route: 'talk',
        reply: `Значение «${cue.q.title_ru ?? cue.q.param}» для ${product.name} в базе не посчитано.`,
        facts: [{ kind: 'kb', text: `${product.name}: нет значения ${cue.q.param}`, source: 'kb' }],
        actions: [buildAction], needsModel, prompt: needsModel ? modelPrompt(text, []) : '',
      };
    }

    const purpose = prod.purpose || (T.product_kind ?? []).find((x) => x.name === prod.name)?.purpose || '';
    const family = FAMILY_RU[prod.family] ?? 'изделие';
    let fact = `${prod.title_ru ?? product.name} — ${family}.`;
    if (purpose) fact += ` Назначение: ${purpose}.`;
    if (prod.help_ru) fact += ` ${prod.help_ru}`;
    const facts = [];
    if (purpose) facts.push({ kind: 'kb', text: purpose, source: 'kb' });
    if (prod.help_ru) facts.push({ kind: 'kb', text: prod.help_ru, source: 'kb' });
    const row = pickReply(T, 'question_knowledge', flagsFor(ctx), seed, product.name);
    return {
      act: 'question_knowledge', route: 'talk', reply: fill(row?.text ?? '{fact}', { fact }),
      facts, actions: [buildAction], needsModel: false, prompt: modelPrompt(text, []),
    };
  }

  function scene(text, ctx) {
    const t = norm(text);
    const bodies = ctx.scene?.bodies ?? [];
    const flags = flagsFor(ctx);
    const row = pickReply(T, 'question_scene', flags, seed, 'scene');
    if (!bodies.length) {
      return {
        act: 'question_scene', route: 'talk',
        reply: fill(row?.text ?? 'Сцена пуста — тел нет.', {}),
        facts: [{ kind: 'scene', text: 'сцена пуста, тел нет', source: 'scene' }],
        actions: [], needsModel: false, prompt: '',
      };
    }
    let reply = fill(row?.text ?? 'В сцене тел: {bodies}.', { bodies: bodies.length });
    const facts = [{ kind: 'scene', text: `тел в сцене: ${bodies.length}`, source: 'scene' }];
    if (/масс|вес|весит|тяжел/.test(t)) {
      const m = sceneMass(ctx.scene);
      if (m != null) { reply += ` Общая масса — ${fmtNum(m)} кг.`; facts.push({ kind: 'scene', text: `масса: ${fmtNum(m)} кг`, source: 'scene' }); }
      else reply += ' Массы тел не указаны.';
    }
    if (/габарит|размер/.test(t)) {
      const s = sceneSize(ctx.scene);
      if (s) { reply += ` Общий габарит по крайним размерам — ${s.map(fmtNum).join('×')} мм.`; facts.push({ kind: 'scene', text: `габарит: ${s.map(fmtNum).join('×')} мм`, source: 'scene' }); }
      else reply += ' Размеров у тел нет.';
    }
    if (/имен|назван|какие тела|что за тела|перечисли|что в сцене|что на сцене/.test(t)) {
      const names = bodies.map((b) => b?.name).filter(Boolean);
      if (names.length) { reply += ` Тела: ${names.join(', ')}.`; facts.push({ kind: 'scene', text: `тела: ${names.join(', ')}`, source: 'scene' }); }
    }
    return { act: 'question_scene', route: 'talk', reply, facts, actions: [], needsModel: false, prompt: '' };
  }

  function book(text, ctx, d) {
    const t = norm(text);
    const query = (d.topic && !findProduct(text, T) ? d.topic : null) ?? findProduct(text, T)?.name
      ?? topicWord(text)
      ?? t.replace(/(^|[^а-яa-z])(что|в|книге|книгах|найди|поищи|библиотеке|про|об|о|по|мне|пожалуйста)(?![а-яa-z])/g, ' ').trim();
    let hits = [];
    try { const r = ctx.library?.search?.(query); if (Array.isArray(r)) hits = r; } catch { hits = []; }
    hits = hits.slice(0, 3);
    const flags = flagsFor(ctx);
    flags.books = hits.length;
    const row = pickReply(T, 'question_book', flags, seed, query);
    if (hits.length) {
      const books = hits.map((h) => `«${h.title ?? h.name ?? 'без названия'}»${h.page != null ? `, стр. ${h.page}` : ''}`).join('; ');
      const facts = hits.map((h) => ({ kind: 'book', text: `${h.title ?? h.name ?? 'без названия'}${h.page != null ? `, стр. ${h.page}` : ''}: ${String(h.text ?? '').slice(0, 200)}`, source: 'book' }));
      const first = hits[0];
      return {
        act: 'question_book', route: 'talk', reply: fill(row?.text ?? 'Нашла в книгах: {books}', { books, topic: query }),
        facts,
        actions: [{ kind: 'open-book', label: `Открыть «${first.title ?? first.name ?? 'книгу'}»`, args: { title: first.title ?? first.name ?? null, page: first.page ?? null } }],
        needsModel: false, prompt: '',
      };
    }
    return {
      act: 'question_book', route: 'talk', reply: fill(row?.text ?? 'В книгах пока пусто. Добавь книгу в библиотеку — и я смогу искать по страницам.', { topic: query }),
      facts: [{ kind: 'book', text: `по запросу «${query}» ничего не найдено`, source: 'book' }],
      actions: [{ kind: 'open-book', label: 'Открыть библиотеку', args: { query } }],
      needsModel: false, prompt: '',
    };
  }

  function why(text, ctx, product) {
    const t = norm(text);
    const asked = [...t.matchAll(/([0-9]+(?:[.,][0-9]+)?)/g)].map((m) => Number(m[1].replace(',', '.')));
    const list = fixedList(ctx.last);
    let entry = list.find((e) => num(e.value) != null && asked.includes(num(e.value)));
    if (!entry && /толщин/.test(t)) entry = list.find((e) => /^(t|thick|толщин)/i.test(String(e.param ?? '')));
    if (!entry) entry = list.find((e) => num(e.value) != null && /толщин|размер|высот|длин|ширин/.test(t));
    if (!entry) entry = list[0];
    const prodName = product?.name ?? ctx.last?.product ?? null;
    const prod = prodName ? resolveProduct(prodName, { tables: T }) : null;
    let code = entry?.param ?? null;
    let q = code && prod ? (prod.params ?? []).find((x) => x.param === code) ?? null : null;
    if (!code && prod) {
      const hit = /(толщин|высот|длин|ширин|глубин|сечен|диаметр|шаг)/.exec(t);
      if (hit) {
        q = (prod.params ?? []).find((x) => String(x.cues ?? '').includes(hit[1])) ?? null;
        if (q) code = q.param;
      }
    }
    if (code && prod && !q) {
      q = (prod.params ?? []).find((x) => String(x.title_ru ?? '').includes(code)
        || String(x.cues ?? '').split(',').some((c) => { const k = norm(c).trim(); return k && (code.includes(k) || k.includes(code)); })) ?? null;
      if (q) code = q.param;
    }
    const paramTitle = code
      ? q?.title_ru ?? ({ t: 'толщина', L: 'длина', W: 'ширина', H: 'высота', s: 'сечение', dr: 'диаметр' }[code] ?? code)
      : null;
    const parts = [];
    if (entry && num(entry.value) != null) parts.push(`${paramTitle ?? 'значение'} ${fmtNum(entry.value)}`);
    let ruleLabel = typeof entry?.source === 'string' ? entry.source : null;
    if (ruleLabel && /[0-9]/.test(ruleLabel) && !/правил/i.test(ruleLabel)) ruleLabel = null;
    let ruleRow = ruleLabel ? (T.rule ?? []).find((r) => r.id === ruleLabel) ?? null : null;
    if (!ruleRow && !ruleLabel && code) {
      const r = relatedRule(T, prod, code);
      if (r) { ruleLabel = r.id; ruleRow = r; }
    }
    if (ruleLabel) parts.push(`по правилу «${ruleLabel}»`);
    const vars = prod ? defaultsOf(prod) : {};
    for (const e of list) {
      if (!e.param) continue;
      const n = num(e.value);
      if (n != null) { vars[e.param] = n; if (code && (e.param === code || code.includes(e.param))) vars[code] = n; }
    }
    if (code && entry && num(entry.value) != null) vars[code] = num(entry.value);
    const clean = ruleRow ? fillRule(ruleRow.msg_ru ?? ruleRow.advice_ru ?? '', vars) : '';
    let fact = parts.join(' — ');
    if (clean) fact += `: ${clean}`;
    if (!fact && ctx.last?.brief) fact = String(ctx.last.brief);
    if (!fact) fact = 'объяснять пока нечего — я ещё ничего не строила';
    const facts = [{ kind: 'last', text: fact, source: 'last' }];
    if (ctx.last?.brief) facts.push({ kind: 'last', text: String(ctx.last.brief), source: 'last' });
    const row = pickReply(T, 'why', flagsFor(ctx), seed, product?.name ?? null);
    return {
      act: 'why', route: 'talk', reply: fill(row?.text ?? '{fact}', { fact }),
      facts, actions: [{ kind: 'explain-flow', label: 'Показать ход решения', args: { product: prodName } }],
      needsModel: false, prompt: '',
    };
  }

  function reply(text, ctx = {}) {
    const d = dialogAct(text, K);
    const route = routeUtterance(text, { rita, kb: K });
    let product = findProduct(text, T);
    const t = norm(text);
    if (product) lastProduct = product.name;
    else if (lastProduct) {
      const prev = (T.product ?? []).find((p) => p.name === lastProduct);
      const paramQuestion = d.act === 'question_knowledge' && /(высот|ширин|длин|глубин|толщин|масс|вес|габарит|размер|шаг|диаметр)/.test(t);
      if (prev && (PRONOUN.test(t) || (paramQuestion && !d.topic))) product = { name: prev.name, row: prev, form: prev.name, len: prev.name.length };
    }

    let out;
    if (route === 'build') out = build(text, ctx, d, product, route);
    else if (product && (d.act === 'command' || d.act === 'design_task') && (SOFT.test(t) || d.isQuestion)) out = proposal(text, ctx, product);
    else if (product && CHANGE.test(t) && !TALK_ACTS.has(d.act)) out = proposal(text, ctx, product);
    else if (d.act === 'greeting' || d.act === 'farewell' || d.act === 'thanks' || d.act === 'praise' || d.act === 'complaint') {
      const row = pickReply(T, d.act, flagsFor(ctx), seed, null);
      out = { act: d.act, route: 'talk', reply: fill(row?.text ?? 'Хорошо.', { name: ctx.name }), facts: [], actions: [], needsModel: false, prompt: '' };
    } else if (d.act === 'smalltalk' || d.act === 'about_self') {
      // «О себе» — всегда своим голосом (пример D-129), а не случайным шаблоном.
      const row = d.act === 'about_self'
        ? ((T.talk_reply ?? []).find((r) => r.act === 'about_self' && /^Меня зовут Рита/.test(String(r.text ?? ''))) ?? pickReply(T, d.act, flagsFor(ctx), seed, null))
        : pickReply(T, d.act, flagsFor(ctx), seed, null);
      let textOut = fill(row?.text ?? 'Я Рита, модель САПР МИР 4D.', { name: selfRow('name') ?? 'Рита' });
      if (d.act === 'about_self') {
        const extra = [selfRow('who_made'), selfRow('modes')].filter(Boolean);
        if (extra.length) textOut += ` ${extra.join(' ')}`;
      }
      const facts = (T.self ?? []).filter((x) => ['name', 'who_made', 'modes'].includes(x.k)).map((x) => ({ kind: 'self', text: x.v, source: 'self' }));
      out = { act: d.act, route: 'talk', reply: textOut, facts, actions: [{ kind: 'explain-flow', label: 'Как я работаю', args: {} }], needsModel: false, prompt: '' };
    } else if (d.act === 'capabilities') {
      const row = pickReply(T, d.act, flagsFor(ctx), seed, null);
      let textOut = fill(row?.text ?? 'Умею строить изделия по фразе и объяснять решения.', { products: (T.product ?? []).length });
      const about = (T.self ?? []).filter((x) => x.k !== 'name');
      if (about.length) textOut += `\n${about.map((x) => `• ${x.v}`).join('\n')}`;
      const facts = about.map((x) => ({ kind: 'self', text: x.v, source: 'self' }));
      out = { act: d.act, route: 'talk', reply: textOut, facts,
        actions: [{ kind: 'explain-flow', label: 'Как я работаю', args: {} }, { kind: 'teach', label: 'Научить примером', args: {} }], needsModel: false, prompt: '' };
    } else if (d.act === 'question_knowledge') out = knowledge(text, ctx, d, product);
    else if (d.act === 'question_scene') out = scene(text, ctx);
    else if (d.act === 'question_book') out = book(text, ctx, d);
    else if (d.act === 'why') out = why(text, ctx, product);
    else out = knowledge(text, ctx, d, product);

    const topic = d.topic ?? product?.name ?? null;
    const whoText = String(text ?? '');
    history.push({ who: 'user', text: whoText, act: out.act, topic });
    history.push({ who: 'rita', text: out.reply, act: out.act, topic });
    if (history.length > 20) history.splice(0, history.length - 20);
    return out;
  }

  return {
    history,
    reply,
    /** Тема разговора: последнее названное изделие. */
    lastProduct: () => lastProduct,
  };
}
