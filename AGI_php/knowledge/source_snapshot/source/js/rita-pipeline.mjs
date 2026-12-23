/**
 * Рита в работе: запрос человека → (рассуждающая модель) → Рита → ядро САПР. Любая подключённая модель (Qwen на
 * этом компьютере, ИИ платформы, Claude, ChatGPT) только рассуждает и пишет шаги словами; команды ядра составляет
 * Рита, геометрию считает программа, проверяет ядро. Модели не нужно знать ни имён команд, ни формата плана.
 *
 *   1. Сначала Рита сама: короткая команда («плита 200×150×12 с 4 отверстиями Ø9 по углам», «бр осн 200x150x12»,
 *      запись RCL) понимается без языковой модели — мгновенно и без расхода токенов (understand().confident).
 *   2. Иначе рассуждающая модель пишет шаги построения (reasonerPrompt — подсказка из базы: что умеет Рита).
 *   3. Рита переводит шаги в команды, команды — в операции ядра; ядро проверяет весь план.
 *   4. Команда, которую ядро не приняло, снимается (остальное строится), её строка с ошибкой уходит модели —
 *      переписать только эти шаги (repairs раз).
 *
 * planWithRita(text, ask, { rita, current, prepare, removeOps, onEvent, repairs, direct }) → результат как у
 * planWithAssistant (src/brep/ai/llm.js): { summary, plan, operations (весь документ), ui, model, proposal, attempts,
 * uiOnly?, cleared? } + rita: { mode, steps: [{ line, text, rcl, status, reason, ops }], reasoner: [ответы], rcl }.
 */
import { dryRunPlan } from '../../src/brep/ai/llm.js';
import { gapReport } from './rita.mjs';
import { stem } from './rita-text.mjs';
import { mergeScenes } from '../../assets/js/cad/cad-rita-scene.mjs';
import { funnelPlan } from './rita-funnel.mjs';

/** Подсказка рассуждающей модели — из базы: что умеет Рита, как писать шаги. Короткая (≈ 3 тыс. знаков). */
export function reasonerPrompt(kb) {
  const cmds = [...kb.commands.values()].filter((c) => c.kind !== 'none').sort((a, b) => a.ord - b.ord)
    .map((c) => `- ${c.title_ru}: ${c.help_ru}`).join('\n');
  return `Ты — инженер-конструктор в САПР МИР 4D. Человек описывает, что нужно спроектировать. Ты продумываешь конструкцию и пишешь план построения — по одному шагу в строке. Шаги читает Рита: она переводит их в команды САПР, поэтому пиши просто и точно.

Что можно сделать в шаге:
${cmds}

Как писать шаг:
- Сначала название детали, потом что это и размеры: «Основание — плита 300×200×20», «Стойка — цилиндр Ø40 высотой 120 на основании».
- Размеры — числами в мм: 300×200×20, Ø40, высота 120, глубина 10, R5, стенка 3, M8.
- Размеры бруса — по осям: X (ширина) × Y (глубина) × Z (высота). Вертикальная панель шириной 600, высотой 500 и толщиной 20 — это «600×20×500»; лежащая полка 600 на 200 толщиной 20 — «600×200×20».
- Положение: «в точке (x, y, z)» — угол бруса или центр основания цилиндра; «на <деталь>» — стоит сверху по центру; «на <деталь> в точке (x, y)».
- Отверстия: «4 отверстия Ø9 по углам основания с отступом 15», «6 отверстий M8 на окружности Ø100 на фланце», «Отверстие Ø10 в точке (40, 30) на передней грани корпуса».
- Отверстие — на грани, где оно помещается: крепёжные и под штатив — на верхней грани (сверху насквозь); сбоку — только если диаметр меньше толщины детали.
- Скругления и фаски: «Скругли вертикальные рёбра основания R10», «Фаска 1 на верхних рёбрах крышки».
- Цвет и материал: «Корпус из алюминия», «Покрась стойку в синий».
- Одинаковые детали — одной строкой с точками: «4 ножки — брус 50×50×700 в точках (0, 0, 0), (1150, 0, 0), (0, 550, 0), (1150, 550, 0)».
- Ось Z направлена вверх, X — вправо, Y — от себя. Детали стоят на z = 0, если не сказано иначе.
- Как устроено изделие: столешница и сиденье лежат на ножках или опорах (ножки — от пола до низа столешницы, под её углами с отступом, не за краем); полки лежат между боковинами или на опорах; боковины и стенки стоят; ничего не висит в воздухе и не уходит под пол.
- Детали не входят друг в друга: деталь сверху ставь «на <деталь>» или на высоте её верха («в точке (0, 0, 700)» на ножках высотой 700).
- Порядок: основные детали, затем отверстия и вырезы, затем скругления и фаски, в конце цвета.

Пиши только шаги, без пояснений, кода и таблиц. Если в модели уже есть детали, не повторяй их — пиши только новое и изменения.
${products(kb)}

Пример 1.
Запрос: настольный кронштейн для камеры
Ответ:
Основание — плита 120×80×8
4 отверстия Ø6 по углам основания с отступом 10
Стойка — цилиндр Ø20 высотой 150 на основании
Площадка — брус 60×60×6 в точке (30, 10, 158)
Отверстие под M6 в центре площадки
Скругли вертикальные рёбра основания R5

Пример 2.
Запрос: столик 800 на 500 высотой 450
Ответ:
4 ножки — брус 40×40×425 в точках (0, 0, 0), (760, 0, 0), (0, 460, 0), (760, 460, 0)
Столешница — плита 800×500×25 в точке (0, 0, 425)
Скругли вертикальные рёбра столешницы R10
Ножки из стали, столешница — в бежевый`;
}

/** Изделия, которые Рита строит сама по схеме: модели достаточно назвать изделие строкой («Стол 1200×800 с ящиком»). */
function products(kb) {
  const names = (kb.tables?.product ?? []).map((p) => p.title_ru.toLowerCase());
  return names.length ? `Рита сама знает устройство изделий: ${names.join(', ')}. Такое изделие можно написать одной строкой с размерами и модулями: «Стол 1200×800 с ящиком», «Тумба 500×400×600 на колёсах».` : '';
}

/** Сцена для модели: тела с габаритом. */
function sceneText(bodies) {
  if (!bodies?.length) return '';
  const r = (x) => Math.round(x * 10) / 10;
  const lines = bodies.slice(0, 40).map((b) => `- ${b.name ?? b.id}: ${b.box ? `${[0, 1, 2].map((k) => r(b.box[1][k] - b.box[0][k])).join('×')} мм, от (${b.box[0].map(r).join(', ')}) до (${b.box[1].map(r).join(', ')})` : ''}`);
  return `Уже есть в модели:\n${lines.join('\n')}${bodies.length > 40 ? `\n- … и ещё ${bodies.length - 40}` : ''}\n\n`;
}

/** Таблица сцены: имена и материалы новых тел — в существующую defineScene или новую (в начало плана). */
function mergeScene(ops, scene) {
  const names = scene?.names ?? {}, appearance = scene?.appearance ?? {};
  const extra = { components: scene?.components ?? [], joints: scene?.joints ?? [], links: scene?.links ?? [] };
  if (!Object.keys(names).length && !Object.keys(appearance).length && !extra.components.length && !extra.joints.length && !extra.links.length) return ops;
  const i = ops.findIndex((o) => o.operation === 'defineScene');
  if (i >= 0) {
    const p = ops[i].parameters ?? {};
    const merged = mergeScenes(p, { ...extra, names, appearance });
    const next = { ...ops[i], parameters: { ...p, ...merged } };
    return ops.map((o, k) => (k === i ? next : o));
  }
  const at = ops.findIndex((o) => o.operation !== 'defineParameters');
  const op = { id: 'scene', operation: 'defineScene', parameters: { names, appearance, ...extra } };
  return at < 0 ? [...ops, op] : [...ops.slice(0, at), op, ...ops.slice(at)];
}

/**
 * Строки рассуждения, в которых есть числа или незнакомые слова, но Рита не составила полной команды, — с отчётом,
 * что не понято и как написать (gapReport). Строки без чисел и без команд (пояснения модели) не трогаются.
 */
export function unclearLines(reply, steps, rita) {
  const out = [];
  stepLines(reply).forEach((text, line) => {
    const u = rita.understand(text);
    if (u.confident) return;
    const has = steps.some((s) => s.line === line && s.commands.length);
    const numbers = /\d/.test(text);
    if (has && !u.unusedValues.length && !u.commands.some((c) => c.missing?.length)) return; // понято, лишь сомнение
    if (!has && !numbers) return; // пояснение без чисел
    const r = gapReport(u, rita.kb);
    out.push({ line, text, instructions: r.instructions.filter((x) => !x.startsWith('Это задача')).slice(0, 3) });
  });
  return out.filter((x) => x.instructions.length);
}

/**
 * Пояснения модели, а не шаги («Обнаружено: …», «Модель соответствует цели», «— Действие … заменяю на …»): в «Авто» слабая
 * модель рассуждает вслух, и такие строки становились мусорными командами (объединить «деталь» со «стулом»).
 */
const COMMENT = /^(действие|обнаружено|обнаружена|модель (уже )?(соответствует|готова)|внесено|внесена|итог|вывод|примечание|комментарий|исправлено|проверено|всё в порядке|ошибок нет|готово|замечание|анализ|причина|так как|потому что|деталь называется|цель (проекта )?(достигнута|выполнена))/i;
/** Строка ответа → шаг: команда в кавычках «…» внутри пояснения — она и есть шаг; пояснение без неё — пропуск. */
export function cleanStep(line) {
  const quoted = [...String(line).matchAll(/«([^»]{6,})»/g)].map((m) => m[1]).filter((x) => /\d/.test(x));
  if (quoted.length) return quoted.join('\n');
  return COMMENT.test(String(line).replace(/^[—–-]\s*/, '').trim()) ? '' : line;
}
/** Строки ответа модели — шаги (пустые, служебные и пояснения отброшены). */
const stepLines = (reply) => String(reply ?? '').replace(/```[a-z]*\n?|```/g, '').split('\n').map((l) => cleanStep(l.trim())).flatMap((l) => l.split('\n')).map((l) => l.trim()).filter(Boolean);

/**
 * Изделие из фразы → шаг Риты: команды по схеме и то, что во фразе сверх схемы (цвет — на главную деталь,
 * скругления, отверстия). needsModel — задача на проектирование или непонятные слова: модель допишет недостающее.
 * Слова, которые не повод звать модель: само изделие, прилагательные («обеденный») и детали из схемы и ролей.
 * → { prod, steps: [{ line: -1, text, commands }], needsModel } или null.
 */
/** «Сделай надёжно», «исправь замечания», «по нормам» — Рита сама применяет исправления своих правил (improve). */
export const wantsImprove = (text) => /(улучш|исправ\S* замечан|надёжн|надежн|по норм|без замечаний|по правилам)/i.test(String(text));

export function productSteps(text, rita, { bodies = [], improve = wantsImprove(text), prod = rita.product?.(text, { improve }) } = {}) {
  if (!prod) return null;
  const sorted = rita.sort(text, { scene: { bodies } });
  const main = prod.commands[0]?.args?.name;
  // Добавки поверх схемы — только к деталям схемы: команда на само изделие («отверстия рамы» из «с подкосами в углах»)
  // — разбор слов, которые схема уже поняла; покраска изделия — на главную деталь.
  const self = new Set([prod.name, ...prod.word.split(' ')].map((w) => stem(w)));
  const own = new Set(prod.commands.map((c) => String(c.args?.name ?? '').replace(/_/g, ' ')));
  const extra = sorted.commands.filter((c) => rita.kb.commands.get(c.cmd)?.kind !== 'create' && c.cmd !== 'none')
    .map((c) => {
      const body = c.args?.body ? String(c.args.body).replace(/_/g, ' ') : null;
      const isSelf = !body || self.has(stem(body.split(' ')[0]));
      // «На колёсах» — не «объединить колесо с тумбой»: команда, которая связывает деталь с самим изделием, — разбор слов модуля.
      if ((c.args?.with ?? []).some((w) => self.has(stem(String(w).replace(/_/g, ' ').split(' ')[0])))) return null;
      // «Фланцевое соединение … болтах … гайками» — не «объединить фланец с болтом и гайкой»: как детали схемы стоят
      // вместе, решает схема; булева операция только над её деталями — слово названия, а не добавка.
      const isOwn = (n) => [...own].some((o) => stem(o.split(' ')[0]) === stem(String(n).replace(/_/g, ' ').split(' ')[0]));
      if (['union', 'subtract', 'intersect'].includes(c.cmd) && body && [body, ...(c.args?.with ?? [])].every(isOwn)) return null;
      if (c.cmd === 'color') return isSelf && main ? { ...c, args: { ...c.args, body: main } } : c;
      if (isSelf || (body && ![...own].some((n) => stem(n.split(' ')[0]) === stem(body.split(' ')[0])))) return null;
      return c;
    }).filter(Boolean);
  // Слова, которые схема уже поняла: изделие, назначение, модули («с ящиком», «на колёсах»).
  const words = new Set([...prod.word.split(' '), ...(prod.optionWords ?? [])]);
  const parts = [...prod.commands.map((c) => String(c.args?.name ?? '')), ...(rita.kb.tables?.part_role ?? []).map((r) => r.part)]
    .map((n) => stem(n.split(/[\s_]/)[0].toLowerCase().replace(/ё/g, 'е'))).filter((x) => x.length >= 3);
  const unknown = sorted.unknown.filter((w) => !words.has(w) && ![...words].some((x) => x.length >= 4 && w.startsWith(x.slice(0, 4))) && !/(ый|ий|ой|ая|яя|ое|ее|ые|ие)$/.test(w) && !parts.some((p) => stem(w).startsWith(p) || p.startsWith(stem(w))));
  // Строка −1: нумерация строк ответа модели (0, 1, …) остаётся своей — по ней сверяются непонятые и снятые шаги.
  return { prod, steps: [{ line: -1, text: `${prod.title}: ${prod.help ?? ''}`.trim(), commands: [...prod.commands, ...extra] }], needsModel: !!sorted.intents?.includes('design') || unknown.length > 0 };
}

/**
 * Модель повторила деталь схемы изделия (своя рама поверх рамы Риты): новые детали, которые почти совпадают по
 * габариту с деталями схемы (пересечение больше половины меньшей), не строятся. → шаги без повторов.
 */
export function dropRepeats(base, steps, rita, ctx = {}) {
  if (!base.length || !steps.length) return steps;
  const vol = (b) => [0, 1, 2].reduce((v, k) => v * Math.max(0, b[1][k] - b[0][k]), 1);
  const inter = (a, b) => [0, 1, 2].reduce((v, k) => v * Math.max(0, Math.min(a[1][k], b[1][k]) - Math.max(a[0][k], b[0][k])), 1);
  const baseCmds = base.flatMap((s) => s.commands);
  const baseBoxes = rita.compile(baseCmds, ctx).bodies.filter((b) => b.isNew).map((b) => b.box);
  return steps.map((s) => ({ ...s, commands: s.commands.filter((c) => {
    if (rita.kb.commands.get(c.cmd)?.kind !== 'create') return true;
    const mine = rita.compile([...baseCmds, c], ctx).bodies.filter((b) => b.isNew).slice(baseBoxes.length).map((b) => b.box);
    if (!mine.length) return true;
    const rep = mine.filter((m) => baseBoxes.some((bb) => inter(m, bb) > 0.5 * Math.min(vol(m), vol(bb))));
    return rep.length * 2 < mine.length; // больше половины деталей команды — повтор схемы
  }) })).filter((s) => s.commands.length);
}

export async function planWithRita(text, ask, { rita, current = null, prepare = (ops) => ops, removeOps = (ops, ids) => ops.filter((o) => !ids.includes(o.id)),
  onEvent = () => {}, repairs = 1, direct = true, funnelCheck = null } = {}) {
  if (!rita) throw new Error('Рита не загружена');
  const base0 = current?.operations ?? [];
  const bodies = current?.bodies ?? [];
  const reasoner = [];
  let mode = 'rita';
  let attempts = 0;
  /** Шаги: { line, text, commands } — текст строки и её команды. */
  let steps = [];
  const fromText = (t, lineOffset = 0) => {
    const lines = t.split('\n');
    // Строка модели — целое изделие («Стол 1200×800 с ящиком», без «—» и «:» имени детали): по схеме Риты. Строка
    // заменяется пустой, чтобы нумерация строк для разбора осталась своей.
    const whole = new Map();
    if (mode === 'reasoner' && rita.product) lines.forEach((l, i) => { if (!/[—–:]/.test(l)) { const p = rita.product(l); if (p) whole.set(i, p); } });
    const sorted = rita.sort(lines.map((l, i) => (whole.has(i) ? '' : l)).join('\n'), { scene: { bodies } });
    const byLine = new Map();
    for (const [i, p] of whole) byLine.set(i + lineOffset, [...p.commands]);
    for (const c of sorted.commands) { const k = (c.line ?? 0) + lineOffset; if (!byLine.has(k)) byLine.set(k, []); byLine.get(k).push(c); }
    if (typeof funnelCheck === 'function') for (let i = 0; i < lines.length; i++) {
      const line = lines[i].trim();
      if (!/^(?:[A-Za-z][\w.-]*|[А-ЯЁа-яё][^\s:—-]*)\s+/.test(line) || !/[=]/.test(line)) continue;
      const f = funnelPlan(line, { rita, bodies, check: funnelCheck });
      if (f.commands.length && f.complete) byLine.set(i + lineOffset, f.accepted);
    }
    return [...byLine].sort((a, b) => a[0] - b[0]).map(([line, commands]) => ({ line, text: lines[line - lineOffset] ?? t, commands }));
  };
  /**
   * Без повторов: слабая модель в исправлении переписывает и уже построенные шаги, а в ответе — одну деталь дважды.
   * Команда, запись RCL которой уже есть (в построенном или выше в ответе), не строится второй раз. Команды без имени и
   * тела («отверстия по углам» — у последней детали) повторяются по делу — их не трогаем.
   */
  const dedupe = (list, seen = new Set()) => list.map((s) => ({ ...s, commands: s.commands.filter((c) => {
    if (!c.args?.name && !c.args?.body) return true;
    const k = rita.formatOne(c);
    if (seen.has(k)) return false;
    seen.add(k); return true;
  }) })).filter((s) => s.commands.length);

  // 1. Изделие («стол 1200×800, высота 750»): Рита знает его устройство и строит по схеме сама. Остальное во фразе
  //    (цвет, скругления, отверстия) — её же командами поверх. Задача на проектирование («спроектируй стол с ящиком»)
  //    или непонятые слова — модель дописывает недостающее, построенное по схеме она не повторяет.
  // Изделие узнаётся всегда: без «сама» (direct) схема — основа для модели, а не готовый ответ.
  // Несколько изделий в одной фразе («рабочее место: стол, стул и тумба») — каждое по схеме, рядом в ряд.
  const set = rita.compose ? rita.compose(text) : null;
  const improve = wantsImprove(text);
  const prod = set ? null : rita.product ? rita.product(text, { improve }) : null;
  let base = [];
  if (set) {
    base = [{ line: -1, text: set.brief[0], commands: set.commands }];
    onEvent({ type: 'product', product: 'набор', items: set.items.map((i) => i.prod.name) });
    if (direct || typeof ask !== 'function') { steps = base; mode = 'rita'; onEvent({ type: 'rita', mode, rcl: rita.format(set.commands) }); }
  }
  if (prod) {
    const ps = productSteps(text, rita, { bodies, prod });
    base = ps.steps;
    onEvent({ type: 'product', product: prod.name, params: prod.params, rcl: prod.rcl });
    // Схема покрывает весь запрос — модель не нужна даже без «Рита сама»: слабая модель всё равно дописывает мусор
    // («дополнительная расточка», отверстия мимо грани) к готовому корпусу подшипника.
    if (!ps.needsModel) { steps = base; mode = 'rita'; onEvent({ type: 'rita', mode, rcl: rita.format(steps[0].commands) }); }
  }
  // Одно изделие библиотеки с явным типоразмером («корпус подшипника под 6205») — ставится само, без модели: модель
  // дописывала к нему ещё «4 корпуса в точках…».
  if (!steps.length && !prod) {
    const lib = rita.sort(text, { scene: { bodies } });
    if (lib.commands.length === 1 && lib.commands[0].cmd === 'part' && !lib.intents?.includes('design') && /\d/.test(String(lib.commands[0].why?.item ?? '')) && !/не назван/.test(String(lib.commands[0].why?.item ?? ''))) {
      steps = [{ line: -1, text, commands: lib.commands }]; mode = 'rita'; onEvent({ type: 'rita', mode, rcl: rita.format(lib.commands) });
    }
  }
  const own = !steps.length && !prod && direct ? rita.understand(text, { bodies, operations: base0 }) : null;
  // Изделие узнано, а модели нет — строим по схеме (недостающее человек допишет сам).
  if (!steps.length && prod && typeof ask !== 'function') { steps = base; mode = 'rita'; }
  if (steps.length) { /* изделие по схеме */ }
  else if (own?.confident) {
    // Запись RCL уже разобрана understand(): повторный разбор sort() теряет названия команд вроде group/mate.
    steps = own.direct ? [{ line: 0, text, commands: own.commands }] : fromText(text);
    mode = 'rita'; onEvent({ type: 'rita', mode, rcl: own.rcl });
  }
  else {
    if (typeof ask !== 'function') {
      // Модели нет, а вещь незнакома — Рита спрашивает, а не просто сообщает об ошибке.
      const q = rita.ask ? rita.ask(text).find((x) => x.kind === 'unknown_product') : null;
      if (q) throw Object.assign(new Error(q.ask), { rita: { mode: 'rita', questions: rita.ask(text), steps: [], reasoner: [] } });
      throw new Error(own?.reasons?.length ? `Рита не поняла запрос: ${own.reasons.join('; ')}` : 'Нет рассуждающей модели');
    }
    mode = 'reasoner';
    onEvent({ type: 'ask', attempt: 0 });
    const skeleton = prod ? `Рита уже строит «${prod.title}» по своей схеме (${prod.help ?? ''}):\n${prod.rcl}\nНе повторяй эти детали — напиши только то, чего в схеме нет, но просит человек. Если всё есть — ответь «готово».\n` : '';
    const reply = String(await ask({ system: reasonerPrompt(rita.kb), messages: [{ role: 'user', content: `${sceneText(bodies)}${skeleton}Запрос: ${text}` }] }) ?? '');
    attempts++;
    reasoner.push(reply);
    const have = new Set(base.flatMap((s) => s.commands.map((c) => rita.formatOne(c))));
    steps = [...base, ...dropRepeats(base, dedupe(fromText(stepLines(reply).filter((l) => !/^готово\.?$/i.test(l)).join('\n')), have), rita, { bodies, operations: base0 })];
    onEvent({ type: 'rita', mode, rcl: rita.format(steps.flatMap((s) => s.commands)), reply });
  }

  // 2–4. Перевод, проверка ядром, снятие непринятого, исправление моделью.
  let result = null, dropped = [], unclear = [];
  for (let round = 0; ; round++) {
    const built = buildSteps(steps, { rita, base0, bodies, prepare, removeOps });
    result = built; dropped = built.dropped;
    // Строки рассуждения с числами, в которых Рита не нашла команды, — тоже на исправление (с тем, что не понято).
    unclear = mode === 'reasoner' ? unclearLines(reasoner.at(-1), steps, rita) : [];
    onEvent({ type: 'built', attempt: round, dropped: dropped.length, unclear: unclear.length });
    if ((!dropped.length && !unclear.length) || mode !== 'reasoner' || round >= repairs || typeof ask !== 'function') break;
    // Модели — только непринятые и непонятые шаги, с причиной и образцом, как написать.
    onEvent({ type: 'repair', attempt: round + 1, error: [...dropped.map((d) => `${d.text}: ${d.reason}`), ...unclear.map((x) => `${x.text}: ${x.instructions.join(' ')}`)].join('; ') });
    const msg = [dropped.length ? `Эти шаги не построились:\n${dropped.map((d) => `- «${d.text}» — ${d.reason}`).join('\n')}` : '',
      unclear.length ? `Эти шаги Рита не поняла:\n${unclear.map((x) => `- «${x.text}» — ${x.instructions.join(' ')}`).join('\n')}` : '',
      'Перепиши только эти шаги (по одному в строке), исправив причину. Остальные шаги уже построены.'].filter(Boolean).join('\n');
    const reply = String(await ask({ system: reasonerPrompt(rita.kb), messages: [
      { role: 'user', content: `${sceneText(bodies)}Запрос: ${text}` }, { role: 'assistant', content: reasoner.at(-1) }, { role: 'user', content: msg }] }) ?? '');
    attempts++;
    reasoner.push(reply);
    // Шаг, снятый только потому, что его тела ещё нет («отверстия по углам основания», а основание не построилось), —
    // остаётся: модель исправит основание, и шаг построится со второй попытки.
    // Такие шаги идут после исправлений модели — их тело появится там.
    const offs = (s) => dropped.filter((d) => d.line === s.line);
    const waiting = (s) => offs(s).length && offs(s).every((d) => /^нет тела/.test(d.reason ?? ''));
    const fine = (s) => !unclear.some((x) => x.line === s.line);
    const keep = steps.filter((s) => !offs(s).length && fine(s));
    const wait = steps.filter((s) => waiting(s) && fine(s));
    const next = Math.max(0, ...steps.map((s) => s.line)) + 1;
    const have = new Set([...keep, ...wait].flatMap((s) => s.commands.map((c) => rita.formatOne(c))));
    steps = [...keep, ...dedupe(fromText(stepLines(reply).join('\n'), next), have), ...wait];
  }
  if (!result.ok) throw Object.assign(new Error(result.error), { rita: { mode, steps: result.report, reasoner } });
  const summary = mode === 'rita' ? `Рита: ${result.report.filter((s) => s.status === 'built').map((s) => s.note || s.rcl).join('; ')}` : (result.report.find((s) => s.note)?.note ?? text);
  const out = { summary: summary.slice(0, 300), plan: result.report.map((s) => s.text), operations: result.operations, ui: result.ui, model: result.model, proposal: result.proposal,
    attempts: Math.max(1, attempts), rita: { mode, steps: result.report, reasoner, rcl: rita.format(result.commands), dropped, product: prod?.name ?? null, engineering: result.engineering ?? [],
      // Изделие крепится к стене или земле (anch: навесная полка, забор, приставная лестница) — устойчивость не его забота.
      advice: [...(prod?.checks ?? set?.checks ?? []), ...(result.advice ?? []).filter((a) => !(prod?.params?.anch > 0 && (a.id === 'tall' || a.id === 'com')))], brief: prod?.brief ?? set?.brief ?? [], graph: prod?.graph ?? null,
      ...(set ? { set: set.items.map((i) => ({ product: i.prod.name, offset: i.off })) } : {}) } };
  if (result.engineering?.length) out.summary = `${out.summary} · инженерная проверка: ${result.engineering.join('; ')}`.slice(0, 400);
  // Самообучение: изделие незнакомо, а модель его построила — Рита предлагает запомнить, как оно устроено
  // (схема от габарита; в базу — когда человек или агент подтвердит: «Запомнить», cad_rita_learn_product).
  if (!prod && mode === 'reasoner' && rita.learnProduct && rita.objectOf) {
    const obj = rita.objectOf(text);
    if (obj && !obj.known && result.commands.some((c) => rita.kb.commands.get(c.cmd)?.kind === 'create')) {
      const g = rita.learnProduct(obj.word, result.commands, { remember: false, text });
      if (!g.error && g.fidelity) {
        out.rita.learnable = { name: g.product.name, product: g.product, kind: g.kind, scaled: g.scaled };
        out.rita.questions = [{ id: `remember:${g.product.name}`, kind: 'remember', subject: g.product.name,
          ask: `Запомнить, как устроен «${g.product.name}»? В следующий раз построю сама, под любой размер.`, options: ['запомни', 'не надо'] }];
      }
    }
  }
  if (!out.rita.questions && rita.ask) { try { out.rita.questions = rita.ask(text); } catch { out.rita.questions = []; } }
  out.rita.flow = flowGraph(text, out.rita, result);
  const warn = out.rita.advice.filter((a) => a.level !== 'info');
  if (warn.length) out.summary = `${out.summary} · советы инженера: ${warn.map((a) => `${a.msg}${a.advice ? ` (${a.advice})` : ''}`).join('; ')}`.slice(0, 600);
  if (!result.added && !result.remove.length && !result.edits && result.ui.length) out.uiOnly = true;
  if (result.remove.length && !result.operations.some((o) => o.operation !== 'validateModel' && o.operation !== 'defineScene')) out.cleared = true;
  return out;
}

/**
 * Шаги → весь документ, проверенный ядром. Команда, на которой ядро остановилось, снимается (с причиной), план
 * перестраивается без неё. → { ok, operations, model, proposal, ui, remove, report, dropped, commands, added, edits }
 */
export function buildSteps(steps, { rita, base0, bodies, prepare, removeOps }) {
  let active = steps.flatMap((s) => s.commands.map((c) => ({ c, step: s })));
  const dropped = [];
  let engineered = !rita.engineer, engineering = [];
  for (let guard = 0; guard <= active.length + 2; guard++) {
    const commands = active.map((x) => x.c);
    const comp = rita.compile(commands, { bodies, operations: base0 });
    // Команды, которые не перевелись (нет тела, не хватает размеров), — сразу в снятые.
    if (comp.errors.length) {
      const bad = new Set(comp.errors.map((e) => e.index));
      comp.errors.forEach((e) => dropped.push({ line: active[e.index].step.line, text: active[e.index].step.text, rcl: rita.formatOne(active[e.index].c), reason: e.message }));
      active = active.filter((_, i) => !bad.has(i));
      continue;
    }
    // Инженерная проверка — один раз, на переводимом плане: ориентация по роли, столешница на ножках, опора.
    if (!engineered) {
      engineered = true;
      const eng = rita.engineer(commands, { bodies, operations: base0 });
      if (eng.changed) { active = eng.list.map(({ c, from }) => ({ c, step: active[from].step })); engineering = eng.notes; continue; }
    }
    let base = base0;
    if (comp.remove.length) base = removeOps(base, comp.remove);
    if (comp.edits.length) base = base.map((o) => { const e = comp.edits.find((x) => x.id === o.id); return e ? { ...o, parameters: e.parameters } : o; });
    const full = mergeScene([...base.filter((o) => o.operation !== 'validateModel'), ...comp.operations], comp.scene);
    let run;
    try { run = dryRunPlan(prepare(full)); } catch (err) { run = { ok: false, error: err?.message ?? String(err) }; }
    if (run.ok) {
      const report = [];
      for (const s of steps) {
        const mine = active.filter((x) => x.step === s);
        const off = dropped.filter((d) => d.line === s.line);
        if (!mine.length && !off.length) continue;
        const stepOps = comp.steps.filter((st) => mine.some((x, k) => active.indexOf(x) === st.index));
        report.push({ line: s.line, text: s.text, rcl: [...mine.map((x) => rita.formatOne(x.c)), ...off.map((d) => d.rcl)].join('\n'), status: mine.length ? 'built' : 'dropped',
          reason: off.map((d) => d.reason).join('; ') || null, ops: stepOps.flatMap((st) => st.ops), cmdOps: stepOps.map((st) => st.ops), note: stepOps.find((st) => st.note)?.note ?? null });
      }
      // Оценка инженера: устойчивость, детали друг в друге — советы человеку и модели, построенное не меняется.
      let advice = [];
      try { advice = rita.assess ? rita.assess(commands, { bodies, operations: base0 }) : []; } catch { advice = []; }
      const sceneAdded = comp.scene.components.length || comp.scene.joints.length || comp.scene.links.length ? 1 : 0;
      return { ok: true, operations: full, model: run.model, proposal: run.proposal, ui: comp.ui, remove: comp.remove, report, dropped, commands, added: comp.operations.length + sceneAdded, edits: comp.edits.length, engineering, advice };
    }
    // Ядро остановилось: найти команду операции и снять её.
    const failed = run.failedOperation;
    const at = comp.steps.find((st) => st.ops.includes(failed));
    if (!at) return { ok: false, error: `Ядро не построило модель: ${failed ? `операция «${failed}»: ` : ''}${run.error}`, report: [], dropped, commands };
    const x = active[at.index];
    dropped.push({ line: x.step.line, text: x.step.text, rcl: rita.formatOne(x.c), reason: humanKernel(run.error) });
    active = active.filter((_, i) => i !== at.index);
  }
  return { ok: false, error: 'План не сошёлся', report: [], dropped, commands: [] };
}

/** Ошибка ядра — коротко и по-русски для модели и человека. */
function humanKernel(error) {
  const e = String(error ?? '');
  if (/rim leaves|hole rim|punchHole/i.test(e)) return 'отверстие выходит за грань или задевает другое отверстие — сдвиньте внутрь или уменьшите';
  if (/unresolvable \$from|edges\[\]/i.test(e)) return 'не найдены рёбра для скругления или фаски';
  if (/fillet|chamfer/i.test(e)) return 'скругление или фаска не встали — меньше радиус или другие рёбра';
  if (/two different bodies/i.test(e)) return 'нужны два разных тела';
  if (/self-intersect/i.test(e)) return 'контур пересекает сам себя';
  return e.replace(/^\[[A-Za-z]+\]\s*/, '').slice(0, 200);
}

/**
 * Граф хода работы (для показа схемы построения, 16-RITA, «Граф вывода»): запрос → изделие (его граф вывода) или
 * строки рассуждения модели → команды Риты → операции ядра; снятое — с причиной; правки проверки и советы инженера.
 *   узлы { id, kind: request | product | step | command | op | dropped | fix | advice | question, label, … };
 *   связи { from, to, kind: plans | names | translates | builds | drops | fixes | advises | asks }.
 * Изделие — подграф `graph` его схемы (узлы с префиксом «p:»), деталь изделия связана с командой (builds).
 */
export function flowGraph(text, r, result) {
  const nodes = [], edges = [];
  const node = (n) => { if (!nodes.some((x) => x.id === n.id)) nodes.push(n); return n.id; };
  const edge = (from, to, kind) => { if (from && to) edges.push({ from, to, kind }); };
  const req = node({ id: 'request', kind: 'request', label: String(text).slice(0, 200) });
  if (r.graph) {
    for (const n of r.graph.nodes) node({ ...n, id: `p:${n.id}` });
    for (const e of r.graph.edges) edge(`p:${e.from}`, `p:${e.to}`, e.kind);
    edge(req, `p:product:${r.product}`, 'names');
  }
  let ci = 0;
  const opNode = (op) => node({ id: `op:${op}`, kind: 'op', label: (result.operations ?? []).find((o) => o.id === op)?.operation ?? op, op });
  for (const st of r.steps ?? []) {
    const sid = node({ id: `step:${st.line}`, kind: 'step', label: st.text, line: st.line, status: st.status, ...(st.reason ? { reason: st.reason } : {}) });
    edge(r.graph && st.line < 0 ? `p:product:${r.product}` : req, sid, 'plans');
    // Строка: сначала построенные команды (у каждой — свои операции, cmdOps), за ними снятые.
    const lines = String(st.rcl ?? '').split('\n').filter(Boolean);
    lines.forEach((line, k) => {
      const dropped = st.cmdOps ? k >= st.cmdOps.length : (r.dropped ?? []).some((d) => d.rcl === line && d.line === st.line);
      const cid = node({ id: `cmd:${ci}`, kind: dropped ? 'dropped' : 'command', label: line, index: ci });
      edge(sid, cid, dropped ? 'drops' : 'translates');
      // Деталь изделия → команда: по имени детали (index графа изделия — номер команды схемы).
      if (r.graph && st.line < 0) { const part = r.graph.nodes.find((n) => n.kind === 'part' && n.index === ci); if (part) edge(`p:${part.id}`, cid, 'builds'); }
      // Команда → её операции: клик по детали или команде выделяет именно её тело.
      if (!dropped) for (const op of st.cmdOps?.[k] ?? []) edge(cid, opNode(op), 'builds');
      ci++;
    });
    if (!st.cmdOps) for (const op of st.ops ?? []) edge(sid, opNode(op), 'builds');
  }
  (r.engineering ?? []).forEach((f, i) => edge(req, node({ id: `fix:${i}`, kind: 'fix', label: f }), 'fixes'));
  (r.advice ?? []).forEach((a, i) => edge(req, node({ id: `advice:${i}`, kind: 'advice', label: a.msg, advice: a.advice ?? null, level: a.level }), 'advises'));
  (r.questions ?? []).forEach((q) => edge(req, node({ id: `question:${q.id}`, kind: 'question', label: q.ask, options: q.options ?? [] }), 'asks'));
  return { nodes, edges };
}
