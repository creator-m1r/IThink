/**
 * Рита — автономная работа (D-33, docs/ai-cad/autonomous/16-RITA.md, «Автономная работа»). Человек ставит задачу
 * («спроектируй стол для мастерской 1600×800») и уходит; Рита работает сама — минуты или часы — и всё, что делает,
 * пишет деревом хода в базу. Человек возвращается, смотрит дерево и берёт лучший вариант.
 *
 *   задача ─► понимание (изделие, что названо, что принято) ─► варианты:
 *               «как просили» · «по правилам» (исправления rita_rule_fix) · перебор свободных параметров в пределах
 *               (rita_product_param.min_v … max_v) около лучшего · идеи рассуждающей модели («толщина столешницы 30»)
 *             ─► каждый вариант: схема изделия → команды RCL → операции → ядро B-Rep → замечания правил и оценка
 *                конструкции (устойчивость, детали друг в друге) → счёт ─► лучший ─► итог
 *   незнакомое изделие без модели — вопрос человеку (задача ждёт ответа); с моделью — рассуждение и Рита.
 *
 * Пауза и остановка — статусом задачи в хранилище: исполнитель проверяет его перед каждым вариантом. Состояние
 * (очередь вариантов, лучший, сколько времени ушло) сохраняется после каждого варианта — задача продолжается после
 * перезапуска приложения или исполнителя с того же места.
 *
 * Хранилище — одинаковое по смыслу у приложения (оболочка: SQLite, /__rita/tasks) и сервера (PHP + MySQL,
 * /api/v1/rita/tasks): createHttpTaskStore(base) работает с обоими; createMemoryTaskStore — тесты и запасной путь.
 * Исполнители — страница (приложение, сайт) и Rita/tools/worker.mjs (Node: часами, в том числе задачи с сайта).
 * Без DOM: окружение внедряется.
 */
import { planWithRita } from './rita-pipeline.mjs';
import { assessProductLoad, goalsFromText, objectivesOf, paretoFront } from './rita-engineering.mjs';

export const TASK_STATUSES = Object.freeze(['queued', 'running', 'paused', 'waiting', 'done', 'failed', 'stopped']);
/** Активные статусы: задача ещё идёт (исполнитель её берёт или продолжает). */
export const ACTIVE = new Set(['queued', 'running']);
export const NODE_KINDS = Object.freeze(['intake', 'variant', 'idea', 'question', 'result', 'note']);
export const DEFAULT_LIMITS = Object.freeze({ minutes: 10, variants: 24, patience: 6, ideas: 3 });

const r1 = (x) => Math.round(x * 10) / 10;
const nice = (x) => (Math.abs(x) >= 200 ? Math.round(x / 10) * 10 : Math.abs(x) >= 20 ? Math.round(x) : Math.round(x * 2) / 2);
const keyOf = (spec) => JSON.stringify([Object.entries(spec.over ?? {}).sort(), !!spec.improve, spec.extra ?? '', [...(spec.modules ?? [])].sort()]);
const newId = (prefix = 't') => `${prefix}-${Date.now().toString(36)}-${Math.random().toString(36).slice(2, 8)}`;

/** Пределы задачи: заданное поверх значений по умолчанию, в разумных границах. */
export function limitsOf(x = {}) {
  const n = (v, d, lo, hi) => (Number.isFinite(Number(v)) ? Math.max(lo, Math.min(hi, Number(v))) : d);
  return { minutes: n(x.minutes, DEFAULT_LIMITS.minutes, 0.1, 24 * 60), variants: Math.round(n(x.variants, DEFAULT_LIMITS.variants, 1, 2000)),
    patience: Math.round(n(x.patience, DEFAULT_LIMITS.patience, 1, 500)), ideas: Math.round(n(x.ideas, DEFAULT_LIMITS.ideas, 0, 200)) };
}

/** Новая задача: { id, text, status: queued, limits, at, where, owner }. */
export function newTask(text, { limits = {}, where = 'device', owner = null, project = null } = {}) {
  const t = String(text ?? '').trim();
  if (!t) throw new Error('Пустая задача');
  return { id: newId('task'), text: t.slice(0, 4000), status: 'queued', limits: limitsOf(limits), state: null, best: null, result: null,
    at: new Date().toISOString(), updatedAt: new Date().toISOString(), where, owner, project, executor: null };
}

// ── Хранилища ─────────────────────────────────────────────────────────────────────────────────────────────────

/** В памяти: { create, list, get, update, addNodes, claim } — тот же смысл, что у оболочки и сервера. */
export function createMemoryTaskStore() {
  const tasks = new Map(), nodes = new Map();
  const copy = (x) => JSON.parse(JSON.stringify(x));
  return {
    async create(task) { tasks.set(task.id, copy(task)); nodes.set(task.id, []); return copy(task); },
    async list({ status = null, limit = 50 } = {}) { return [...tasks.values()].filter((t) => !status || t.status === status).sort((a, b) => (a.at < b.at ? 1 : -1)).slice(0, limit).map(copy); },
    /** nodes: all — всё дерево, notes — только заметки (исполнителю между вариантами), none — без узлов. */
    async get(id, { nodes: which = 'all' } = {}) {
      const t = tasks.get(id);
      if (!t) return null;
      const list = which === 'none' ? [] : (nodes.get(id) ?? []).filter((n) => which !== 'notes' || n.kind === 'note');
      return { task: copy(t), nodes: copy(list) };
    },
    async update(id, patch) { const t = tasks.get(id); if (!t) return null; Object.assign(t, copy(patch), { updatedAt: new Date().toISOString() }); return copy(t); },
    async addNodes(id, list) { const arr = nodes.get(id); if (!arr) return false; arr.push(...copy(list)); return true; },
    /** Взять задачу на исполнение: своя начатая (после перезапуска) или первая в очереди. */
    async claim(executor) {
      const mine = [...tasks.values()].find((t) => t.status === 'running' && t.executor === executor);
      const t = mine ?? [...tasks.values()].filter((x) => x.status === 'queued').sort((a, b) => (a.at < b.at ? -1 : 1))[0];
      if (!t) return null;
      Object.assign(t, { status: 'running', executor, updatedAt: new Date().toISOString() });
      return copy(t);
    },
  };
}

/**
 * По HTTP: оболочка приложения (base = '/__rita/tasks') или сервер МИР (base = '/api/v1/rita/tasks'; в node — полный
 * адрес и заголовки входа). Ответы — те же объекты, что у хранилища в памяти.
 */
export function createHttpTaskStore({ base = '/__rita/tasks', fetchImpl = globalThis.fetch?.bind(globalThis), headers = {} } = {}) {
  const executorTokens = new Map();
  const call = async (method, path = '', body) => {
    const r = await fetchImpl(base + path, { method, credentials: 'same-origin',
      headers: { Accept: 'application/json', 'X-Requested-With': 'MIRApi', ...(body !== undefined ? { 'Content-Type': 'application/json' } : {}), ...headers },
      body: body !== undefined ? JSON.stringify(body) : undefined });
    if (r.status === 204) return null;
    const data = await r.json().catch(() => null);
    if (!r.ok) { const e = new Error(data?.detail || data?.message || `Хранилище задач ответило ${r.status}`); e.status = r.status; throw e; }
    return data;
  };
  return {
    create: (task) => call('POST', '', task).then((x) => x.task),
    list: ({ status = null, limit = 50 } = {}) => call('GET', `?limit=${limit}${status ? `&status=${encodeURIComponent(status)}` : ''}`).then((x) => x.tasks),
    get: (id, { nodes = 'all' } = {}) => call('GET', `/${encodeURIComponent(id)}${nodes !== 'all' ? `?nodes=${nodes}` : ''}`).catch((e) => { if (e.status === 404) return null; throw e; }),
    update: (id, patch) => call('PATCH', `/${encodeURIComponent(id)}`, executorTokens.has(id) ? { ...patch, executorToken: executorTokens.get(id) } : patch).then((x) => x.task),
    addNodes: (id, list) => call('POST', `/${encodeURIComponent(id)}/nodes`, { nodes: list, ...(executorTokens.has(id) ? { executorToken: executorTokens.get(id) } : {}) }).then(() => true),
    claim: (executor) => call('POST', '/claim', { executor }).then((x) => { if (x?.task?.id && x.executorToken) executorTokens.set(x.task.id, x.executorToken); return x?.task ?? null; }),
  };
}

// ── Оценка варианта ───────────────────────────────────────────────────────────────────────────────────────────

/**
 * Вариант изделия → { ok, error?, product, params, options, rcl, commands, warnings, metrics, score }.
 * env: { rita, prepare(ops) → операции ядра, dryRun(ops) → { ok, model, error }, describe(model) → { bodies, volume,
 * massGrams, size } }. base — первый построенный вариант задачи (масса для сравнения).
 */
export async function evaluateVariant(text, spec, env, base = null) {
  const phrase = [text, spec.extra, ...(spec.modules ?? []).map((m) => `с модулем ${m}`)].filter(Boolean).join('\n');
  const p = env.rita.product(phrase, { improve: !!spec.improve, over: spec.over ?? {} });
  if (!p) return { ok: false, error: 'параметры несовместимы — изделие по схеме не строится', score: 0 };
  const comp = env.rita.compile(p.commands);
  if (comp.errors.length) return { ok: false, error: comp.errors.map((e) => `${e.cmd}: ${e.message}`).join('; '), product: p.name, params: p.params, score: 0 };
  let run;
  try { run = await env.dryRun(env.prepare(comp.operations)); } catch (err) { run = { ok: false, error: err?.message ?? String(err) }; }
  const rcl = env.rita.format(p.commands);
  if (!run.ok) return { ok: false, error: `ядро: ${String(run.error).slice(0, 300)}`, product: p.name, params: p.params, rcl, score: 0 };
  const metrics = env.describe ? env.describe(run.model) : {};
  const rules = p.checks.filter((c) => c.level !== 'info');
  const assessed = env.rita.assess(p.commands);
  const warnings = [...rules.map((c) => ({ id: c.id, msg: c.msg, advice: c.advice })), ...assessed.map((c) => ({ id: c.id, msg: c.msg, advice: c.advice }))];
  const structural = assessProductLoad(phrase, p);
  const goals = goalsFromText(text);
  if (structural?.status === 'fail') warnings.push({ id: 'beam-load', msg: structural.note, advice: `Напряжение ${structural.stressMPa} / ${structural.allowableStressMPa} МПа; прогиб ${structural.deflectionMm} / ${structural.allowableDeflectionMm} мм.` });
  // Счёт: замечания — главное; затем отступ от названных размеров; затем масса (легче — лучше при прочих равных).
  let score = 100 - 12 * warnings.length - 2 * p.checks.filter((c) => c.level === 'info').length;
  if (structural?.status === 'fail') score -= 60;
  const dims = { L: 0, W: 1, H: 2 };
  for (const k of p.given ?? []) {
    if (!(k in dims) || !metrics.size) continue;
    const want = p.params[k], got = metrics.size[dims[k]];
    if (want > 0 && got > 0) score -= Math.min(30, (Math.abs(got - want) / want) * 50);
  }
  if (base?.mass > 0 && metrics.massGrams > 0) score -= Math.max(-4, Math.min(20, (goals.mass ? 16 : 8) * (metrics.massGrams / base.mass - 1)));
  if (structural?.status === 'pass') score -= (structural.stressRatio + structural.deflectionRatio) * (goals.strength ? 18 : 6);
  const metricsOut = { bodies: metrics.bodies ?? null, size: metrics.size?.map(r1) ?? null, massKg: metrics.massGrams ? r1(metrics.massGrams / 1000) : null,
    volumeCm3: metrics.volume ? r1(metrics.volume / 1000) : null, ...(structural ? { structural } : {}) };
  const feasible = structural?.status === 'fail' ? false : structural && structural.status !== 'pass' ? null : true;
  const brief = [...p.brief];
  if (goals.unsupported.length) brief.push(`Цель «дешевле» пока не ранжируется: ${goals.unsupported.join('; ')}.`);
  if (structural?.status === 'needs-material') brief.push(`Расчёт нагрузки ${structural.loadKg} кг отложен: ${structural.note}.`);
  else if (structural?.status === 'pass') brief.push(`Расчёт нагрузки ${structural.loadKg} кг: проходит по предварительной балочной схеме; ${structural.assumptions.join('; ')}.`);
  else if (structural?.status === 'fail') brief.push(`Расчёт нагрузки ${structural.loadKg} кг: ${structural.note}; ${structural.assumptions.join('; ')}.`);
  else if (structural?.status?.startsWith('unsupported')) brief.push(`Нагрузка ${structural.loadKg} кг не проверена: ${structural.note}.`);
  return { ok: true, feasible, product: p.name, title: p.title, params: p.params, given: p.given, options: p.options, rcl, commands: p.commands, warnings,
    brief, metrics: metricsOut, goals, objectives: objectivesOf({ metrics: metricsOut, warnings, feasible }), score: r1(score) };
}

/** Шаги перебора от крупного к мелкому: размер — множители, счётный параметр — штуки. */
const STEPS = [{ k: [0.8, 1.25], n: 1 }, { k: [0.9, 1.1], n: 2 }, { k: [0.95, 1.05], n: 3 }];
export const FINE_LEVELS = STEPS.length;

/**
 * Соседи лучшего варианта: свободные (не названные человеком) параметры изделия на шаг вниз и вверх в своих пределах
 * (rita_product_param.min_v … max_v; без пределов — вдвое). Названное человеком не трогается. fine — мельче шаг
 * (0 — на пятую часть, 1 — на десятую, 2 — на двадцатую; счётные — на 1, 2, 3 штуки).
 */
export function neighbors(best, kb, resolveParams, { fine = 0 } = {}) {
  if (!best?.params) return [];
  const given = new Set(best.given ?? []);
  const out = [];
  for (const q of resolveParams(best.product) ?? []) {
    if (given.has(q.param) || q.pick === 'flag' || q.pick === 'thread' || !(q.param in best.params)) continue;
    const v = best.params[q.param];
    if (!(v > 0)) continue;
    const lo = q.min_v ?? v * 0.5, hi = q.max_v ?? v * 2;
    // Счётный параметр («полок», «ящиков» — подсказка перед числом) — штуками; размер — долей.
    const step = STEPS[Math.max(0, Math.min(STEPS.length - 1, fine))];
    const steps = q.pick === 'before' ? [v - step.n, v + step.n] : [nice(v * step.k[0]), nice(v * step.k[1])];
    for (const raw of steps) {
      const nv = Math.max(lo, Math.min(hi, raw));
      if (Math.abs(nv - v) < 1e-9) continue;
      out.push({ over: { ...(best.spec?.over ?? {}), [q.param]: nv }, improve: !!best.spec?.improve, extra: best.spec?.extra ?? null,
        why: `${q.title_ru ?? q.param}: ${v} → ${nv}`, parent: best.node });
    }
  }
  return out;
}

/** План подзадач хранится с задачей, а не в памяти языковой модели. */
function designPlan() {
  return [
    { id: 'understand', title: 'Понять изделие, размеры и недостающие данные', check: 'product-and-inputs', status: 'passed' },
    { id: 'build', title: 'Построить вариант и проверить ядром', check: 'brep', status: 'pending' },
    { id: 'verify', title: 'Проверить инженерные правила и заданную нагрузку', check: 'rules-and-load', status: 'pending' },
    { id: 'repair', title: 'Исправить причину замечаний и проверить заново', check: 'rebuild-and-recheck', status: 'pending' },
    { id: 'choose', title: 'Сравнить варианты и объяснить итог', check: 'feasibility-and-pareto', status: 'pending' },
  ];
}

/** Только проверяемые гипотезы: исправление по правилам или толщина из закона масштабирования балки. */
export function diagnoseVariant(v, spec, resolveParams = () => []) {
  if (!v.ok) return [];
  const out = [];
  if (v.warnings.length && !spec.improve) out.push({ ...spec, improve: true, why: 'исправить замечания по инженерным правилам',
    reasoning: { observation: v.warnings.map((x) => x.msg).slice(0, 6).join('; '), hypothesis: 'устранить нарушения правилами базы знаний',
      action: 'пересобрать схему с исправлениями', check: 'повторная сборка ядром и проверка правил' } });
  const b = v.metrics?.structural;
  const q = resolveParams(v.product).find((x) => x.param === 't');
  if (b?.status === 'fail' && q && !(v.given ?? []).includes('t')) {
    // σ ∝ 1/h², δ ∝ 1/h³. Малый запас компенсирует округление отчёта до тысячных;
    // это кандидат, положительное заключение даёт только новый расчёт после B-Rep.
    const need = Math.ceil(b.heightMm * Math.max(Math.sqrt(b.stressRatio), Math.cbrt(b.deflectionRatio)) * 1.001);
    const t = Math.min(q.max_v ?? need, Math.max(q.min_v ?? 0, need));
    if (Number.isFinite(t) && t > v.params.t) out.push({ ...spec, over: { ...(spec.over ?? {}), t }, why: `по расчёту нагрузки: толщина ${v.params.t} → ${t} мм`,
      reasoning: { observation: `нагрузка ${b.loadKg} кг: напряжение ${b.stressMPa}/${b.allowableStressMPa} МПа, прогиб ${b.deflectionMm}/${b.allowableDeflectionMm} мм`,
        hypothesis: 'увеличение толщины уменьшит напряжение квадратично, прогиб — кубически', action: `t=${t}`, check: 'ядро B-Rep, напряжение и прогиб при той же нагрузке' } });
  }
  return out;
}

// ── Исполнение задачи ─────────────────────────────────────────────────────────────────────────────────────────

/**
 * runTask(taskId, env) — выполнить задачу до конца, паузы, остановки или предела. env: { rita, store, prepare, dryRun,
 * describe, resolveParams(productName) → параметры изделия, ask? (рассуждающая модель), research?(subject) — поиск
 * знания о незнакомом (rita.research с источниками), now?, onEvent?, executor? }.
 * onEvent: { type: node, node } · { type: best, node, score } · { type: status, status, task }.
 * → { status, best }. Ошибка исполнителя не теряет сделанное: статус failed с причиной, дерево — в хранилище.
 */
export async function runTask(taskId, env) {
  const { store, now = () => Date.now(), onEvent = () => {} } = env;
  const got = await store.get(taskId);
  if (!got) throw new Error(`Нет задачи ${taskId}`);
  let task = got.task;
  if (!['queued', 'running'].includes(task.status)) return { status: task.status, best: task.best };
  const lim = limitsOf(task.limits);
  const st = task.state ?? { phase: 'intake', queue: [], seen: [], best: null, base: null, count: 0, noImprove: 0, spentMs: 0, ideas: 0, seq: 0, pareto: [] };
  st.pareto ??= []; st.objectiveCandidates ??= [];
  const requestText = [task.text, ...(st.clarifications ?? [])].join('\n');
  const started = now();
  const spent = () => st.spentMs + (now() - started);
  const nodeId = () => `${task.id}-${++st.seq}`;
  const save = async (patch = {}) => { task = (await store.update(task.id, { state: { ...st, spentMs: spent() }, ...patch })) ?? task; };
  const add = async (n) => { const node = { id: nodeId(), at: new Date().toISOString(), parent: null, status: 'done', ...n }; await store.addNodes(task.id, [node]); onEvent({ type: 'node', node }); return node; };
  // Статус задачи (пауза, стоп) и новые заметки человека — перед каждым вариантом; дерево целиком не читается.
  const control = async () => {
    const x = await store.get(task.id, { nodes: 'notes' });
    st.notes ??= [];
    for (const n of x?.nodes ?? []) {
      if (n.kind !== 'note' || n.data?.answer || !n.data?.text || st.notes.includes(n.id)) continue;
      st.notes.push(n.id);
      // Заметка человека во время поиска («толщина столешницы 30») — вариант от лучшего, вне очереди.
      if (st.phase === 'search') st.queue.unshift({ over: st.best?.spec?.over ?? {}, improve: !!st.best?.spec?.improve, extra: String(n.data.text).slice(0, 300),
        why: `заметка: ${String(n.data.text).slice(0, 80)}`, parent: n.id });
    }
    return x?.task?.status ?? 'stopped';
  };
  if (task.status !== 'running') await save({ status: 'running', executor: env.executor ?? task.executor ?? null });

  try {
    // ── Понимание ── (ответы человека на вопросы дерева — сначала: исполнитель мог их ещё не знать)
    if (st.phase === 'intake') {
      for (const n of got.nodes.filter((x) => x.kind === 'note' && x.data?.answer && x.data?.question && x.data.question.kind !== 'design_input')) env.rita.answer?.(n.data.question, n.data.answer, { source: n.data.source ?? null });
      const p = env.rita.product(requestText);
      if (p) {
        st.plan = designPlan();
        const load = assessProductLoad(requestText, p);
        if (load?.status === 'needs-material') {
          st.plan[0].status = 'blocked';
          const q = { kind: 'design_input', subject: 'material', ask: `Для проверки нагрузки ${load.loadKg} кг нужен материал столешницы. Укажите сталь или алюминий.` };
          await add({ kind: 'question', title: q.ask, status: 'open', data: { questions: [q], plan: st.plan } });
          await save({ status: 'waiting' });
          onEvent({ type: 'status', status: 'waiting', task });
          return { status: 'waiting', best: st.best };
        }
        const node = await add({ kind: 'intake', title: `${p.title}: ${p.given.length ? `названо — ${p.given.join(', ')}` : 'размеры не названы'}`,
          data: { product: p.name, title: p.title, given: p.given, params: p.params, assumed: p.assumed, options: p.options, brief: p.brief, plan: st.plan } });
        st.intake = node.id; st.product = p.name; st.given = p.given;
        st.queue.push({ over: {}, improve: false, why: 'как просили', parent: node.id }, { over: {}, improve: true, why: 'по инженерным правилам', parent: node.id });
        st.phase = 'search';
      } else if (typeof env.ask === 'function') {
        st.phase = 'reasoner';
      } else {
        // Незнакомое изделие и нет модели — спросить человека; задача ждёт ответа. Может искать сама (env.research,
        // rita-research.mjs) — тогда вопрос приходит с найденным: человеку остаётся подтвердить (без этого не учится).
        const qs = env.rita.ask?.(requestText) ?? [];
        const q0 = qs.find((q) => q.kind === 'unknown_product');
        let found = null;
        if (q0 && typeof env.research === 'function') { try { found = await env.research(q0.subject); } catch { found = null; } }
        const title = found?.ok ? `Нашла, что такое «${q0.subject}»: ${found.proposal.answer} (${found.source?.name ?? 'источник'}: «${found.source?.title ?? ''}»). Подтвердить?`
          : qs[0]?.ask ?? 'Что это за изделие и на что оно похоже?';
        await add({ kind: 'question', title, status: 'open', data: { questions: qs, ...(found?.ok ? { proposal: found.proposal, source: found.source } : {}),
          ...(found ? { read: found.read.map((x) => ({ title: x.title ?? null, url: x.url ?? null, found: !!x.found })) } : {}) } });
        await save({ status: 'waiting' });
        onEvent({ type: 'status', status: 'waiting', task });
        return { status: 'waiting', best: null };
      }
      await save();
    }

    // ── Незнакомое изделие: рассуждающая модель и Рита (вариант — её постройка) ──
    if (st.phase === 'reasoner') {
      const r = await planWithRita(requestText, env.ask, { rita: env.rita, prepare: env.prepare, current: { operations: [], bodies: [] }, direct: true });
      const commands = r.rita?.rcl ? env.rita.parse(r.rita.rcl).commands : [];
      const metrics = env.describe && r.model ? env.describe(r.model) : {};
      const warnings = env.rita.assess(commands).map((c) => ({ id: c.id, msg: c.msg, advice: c.advice }));
      const dropped = r.rita?.dropped?.length ?? 0;
      const score = r1(100 - 12 * warnings.length - 8 * dropped);
      // Выполнимость модельного пути считается явно: нет нагрузки — строить достаточно; есть нагрузка, но не удалось
      // проверить — непроверено (null), а не молчаливое «готово» (R-08).
      const structural = assessProductLoad(requestText, { name: 'неизвестное изделие', params: {} });
      const feasible = structural ? (structural.status === 'pass' ? true : structural.status === 'fail' ? false : null) : true;
      const node = await add({ kind: 'variant', title: `рассуждение модели: ${r.summary ?? task.text}`.slice(0, 160), score,
        data: { why: 'рассуждение модели', rcl: r.rita?.rcl ?? '', warnings, dropped, feasible, metrics: { bodies: metrics.bodies ?? null, size: metrics.size?.map(r1) ?? null, massKg: metrics.massGrams ? r1(metrics.massGrams / 1000) : null } } });
      st.best = { node: node.id, score, feasible, rcl: r.rita?.rcl ?? '' };
      st.phase = 'finish';
      await save();
    }

    // ── Поиск: варианты по очереди, соседи лучшего, идеи модели ──
    while (st.phase === 'search') {
      const status = await control();
      if (status === 'paused' || status === 'stopped') {
        await save({ status });
        onEvent({ type: 'status', status, task });
        if (status === 'paused') return { status, best: st.best };
        st.phase = 'finish';
        break;
      }
      if (st.count >= lim.variants || spent() >= lim.minutes * 60_000) { st.phase = 'finish'; break; }
      if (!st.queue.length) {
        // Соседи лучшего; кончились — идея модели; нет и её — поиск завершён.
        // Шаг — от крупного к мелкому: около лучшего всё перебрано — мельче.
        const best = st.best ? { ...st.best } : null;
        const around = () => (best ? neighbors(best, null, env.resolveParams ?? (() => []), { fine: st.fine ?? 0 }).filter((s) => !st.seen.includes(keyOf(s))) : []);
        let next = around();
        while (!next.length && best && (st.fine ?? 0) < FINE_LEVELS - 1) { st.fine = (st.fine ?? 0) + 1; next = around(); }
        if (next.length && st.noImprove < lim.patience) st.queue.push(...next);
        else if (typeof env.ask === 'function' && st.ideas < lim.ideas && best) {
          st.ideas++;
           const idea = await askIdea(env, requestText, best);
          const node = await add({ kind: 'idea', parent: best.node, title: idea ? `идея модели: ${idea}` : 'модель не предложила улучшения', data: { text: idea } });
          if (idea) st.queue.push({ over: best.spec?.over ?? {}, improve: !!best.spec?.improve, extra: idea, why: `идея: ${idea}`, parent: node.id });
          else st.ideas = lim.ideas;
        } else { st.phase = 'finish'; break; }
        if (!st.queue.length) continue;
      }
      const spec = st.queue.shift();
      const key = keyOf(spec);
      if (st.seen.includes(key)) continue;
      st.seen.push(key);
      const v = await evaluateVariant(requestText, spec, env, st.base);
      st.count++;
      if (v.ok && !st.base) st.base = { mass: v.metrics?.massKg ? v.metrics.massKg * 1000 : null };
      const feasible = v.ok ? v.feasible : false;
      const node = await add({ kind: 'variant', parent: spec.parent ?? st.intake ?? null, status: v.ok ? 'done' : 'failed', score: v.score,
        title: `${spec.why}${v.ok ? ` — счёт ${v.score}${v.warnings.length ? `, замечаний ${v.warnings.length}` : ''}` : ` — ${v.error}`}`.slice(0, 200),
       data: { why: spec.why, over: spec.over ?? {}, improve: !!spec.improve, extra: spec.extra ?? null, ok: v.ok, feasible, error: v.error ?? null, params: v.params ?? null,
           rcl: v.rcl ?? null, warnings: v.warnings ?? [], metrics: v.metrics ?? null, objectives: v.objectives ?? null, brief: v.brief ?? null, reasoning: spec.reasoning ?? null } });
      if (st.plan) {
        if (v.ok) st.plan.find((x) => x.id === 'build').status = 'passed';
        st.plan.find((x) => x.id === 'verify').status = feasible === true ? 'passed' : feasible === false ? 'failed' : 'blocked';
        if (spec.reasoning) st.plan.find((x) => x.id === 'repair').status = feasible === true ? 'passed' : 'failed';
      }
      // Диагноз становится отдельным узлом-гипотезой, а затем вариантом с повторной проверкой.
      for (const repair of diagnoseVariant(v, spec, env.resolveParams)) {
        const repairKey = keyOf(repair);
        if (st.seen.includes(repairKey) || st.queue.some((x) => keyOf(x) === repairKey)) continue;
        const idea = await add({ kind: 'idea', parent: node.id, title: repair.why, data: { reasoning: repair.reasoning } });
        st.queue.unshift({ ...repair, parent: idea.id });
      }
        if (v.ok) {
          st.objectiveCandidates.push({ node: node.id, feasible, objectives: v.objectives ?? objectivesOf(v) });
          st.pareto = paretoFront(st.objectiveCandidates).map((x) => x.node);
        }
        const feasibilityRank = (x) => x === true ? 2 : x === false ? 0 : 1;
        const better = !st.best || (feasibilityRank(feasible) !== feasibilityRank(st.best.feasible) ? feasibilityRank(feasible) > feasibilityRank(st.best.feasible) : v.score > st.best.score + 1e-9);
       if (v.ok && better) {
        // Названное — по постановке задачи: параметр, изменённый вариантом, перебирается дальше.
           st.best = { node: node.id, score: v.score, feasible, rcl: v.rcl, params: v.params, given: st.given ?? v.given, product: v.product,
             warnings: v.warnings, structural: v.metrics?.structural ?? null, spec: { over: spec.over ?? {}, improve: !!spec.improve, extra: spec.extra ?? null } };
        st.noImprove = 0; st.fine = 0;
        onEvent({ type: 'best', node, score: v.score });
      } else st.noImprove++;
      await save();
    }

    // ── Итог ──
    if (st.phase === 'finish') {
      const finalStatus = (await control()) === 'stopped' ? 'stopped' : 'done';
      const fin = finish(st, spent(), finalStatus);
      if (fin.node) await add(fin.node);
      await save(fin.patch);
      onEvent({ type: 'status', status: task.status, task });
      return { status: task.status, best: st.best };
    }
    return { status: task.status, best: st.best };
  } catch (err) {
    await save({ status: 'failed', result: { error: String(err?.message ?? err) } }).catch(() => {});
    onEvent({ type: 'status', status: 'failed', error: String(err?.message ?? err), task: { ...task, result: { error: String(err?.message ?? err) } } });
    return { status: 'failed', best: st.best, error: String(err?.message ?? err) };
  }
}

/** Итог задачи по состоянию: узел «лучший вариант» (без id) и запись задачи; состояние — в фазу done. */
function finish(st, ms, status) {
  st.phase = 'done';
  if (!st.best) return { node: null, patch: { status: 'failed', best: null, result: { error: 'ни один вариант не построился' } } };
  const minutes = r1(ms / 60_000);
  const unmet = st.best.feasible === false ? 'ни один вариант не выполнил заданные расчётные требования'
    : st.best.feasible == null ? 'расчётные требования остались непроверенными' : null;
  const finalStatus = status === 'stopped' ? status : unmet ? 'failed' : status;
  if (st.plan) {
    st.plan.find((x) => x.id === 'verify').status = unmet ? 'failed' : 'passed';
    const repair = st.plan.find((x) => x.id === 'repair');
    if (repair.status === 'pending') repair.status = 'skipped';
    st.plan.find((x) => x.id === 'choose').status = unmet ? 'failed' : 'passed';
  }
  const conclusion = unmet ?? 'выбран лучший проверенный вариант по выполнимости и счёту';
  return {
      node: { kind: 'result', parent: st.best.node, status: unmet ? 'failed' : 'done', title: `${unmet ?? 'лучший вариант'} — счёт ${st.best.score} (вариантов: ${st.count})`, score: st.best.score,
        data: { node: st.best.node, rcl: st.best.rcl, params: st.best.params ?? null, variants: st.count, minutes, feasible: st.best.feasible ?? null, pareto: st.pareto ?? [], conclusion, plan: st.plan ?? null } },
      patch: { status: finalStatus, best: { node: st.best.node, score: st.best.score, feasible: st.best.feasible ?? null }, result: { rcl: st.best.rcl, node: st.best.node, score: st.best.score, variants: st.count, minutes, feasible: st.best.feasible ?? null, pareto: st.pareto ?? [], conclusion, ...(unmet ? { error: unmet } : {}) } },
  };
}

/**
 * Управление задачей (кнопки панели, MCP): pause — пауза; resume — продолжить (на паузе — с того же места; законченную —
 * «ещё варианты»: поиск дальше на more вариантов от лучшего); stop — остановить: идущую — исполнитель доделает вариант и
 * запишет лучший; стоящую — итог сразу. → задача.
 */
export async function controlTask(store, id, action, { more = 12 } = {}) {
  const got = await store.get(id, { nodes: 'none' });
  if (!got) throw new Error(`Нет задачи ${id}`);
  const t = got.task, st = t.state;
  if (action === 'pause') return ['queued', 'running'].includes(t.status) ? store.update(id, { status: 'paused' }) : t;
  if (action === 'stop') {
    if (['done', 'failed', 'stopped'].includes(t.status)) return t;
    if (t.status === 'running') return store.update(id, { status: 'stopped' });
    if (!st?.best || st.phase === 'done') return store.update(id, { status: 'stopped' });
    const fin = finish(st, st.spentMs ?? 0, 'stopped');
    await store.addNodes(id, [{ id: `${id}-${++st.seq}`, at: new Date().toISOString(), status: 'done', ...fin.node }]);
    return store.update(id, { ...fin.patch, state: st });
  }
  if (action === 'resume') {
    if (t.status === 'waiting') throw new Error('Задача ждёт ответа на вопрос Риты.');
    if (['queued', 'running'].includes(t.status)) return t;
    if (t.status === 'paused' || !st || st.phase !== 'done') return store.update(id, { status: 'queued' });
    // Законченная — ещё варианты от лучшего (пределы — от сделанного).
    const lim = limitsOf(t.limits);
    const next = { ...st, phase: st.product ? 'search' : 'intake', noImprove: 0, ideas: 0 };
    return store.update(id, { status: 'queued', state: next, limits: { ...t.limits, variants: (st.count ?? 0) + Math.max(1, more), minutes: r1((st.spentMs ?? 0) / 60_000 + lim.minutes) } });
  }
  throw new Error(`Неизвестное действие ${action}: pause, resume, stop.`);
}

/**
 * Заметка к задаче (человек, агент): текст в дерево; во время поиска — ещё и вариант от лучшего («толщина столешницы
 * 30» → вариант с этим). → узел.
 */
export async function noteTask(store, id, text, { parent = null, by = 'human' } = {}) {
  const t = String(text ?? '').trim();
  if (!t) throw new Error('Пустая заметка.');
  const node = { id: `${id}-n${Date.now().toString(36)}${Math.random().toString(36).slice(2, 5)}`, at: new Date().toISOString(), kind: 'note', parent, status: 'done',
    title: `${by === 'agent' ? 'заметка агента' : 'заметка'}: ${t}`.slice(0, 200), data: { text: t.slice(0, 2000), by } };
  await store.addNodes(id, [node]);
  return node;
}

/**
 * Ответ человека на вопрос задачи («как табурет, высота 420»): записывается в дерево, Рита учит изделие, задача снова
 * в очереди (понимание — заново, с выученным). source — ответ из найденного Ритой (статья): хранится с изделием и в
 * дереве. → { ok, product? }
 */
export async function answerTask(taskId, answer, env, { source = null } = {}) {
  const got = await env.store.get(taskId);
  if (!got) throw new Error(`Нет задачи ${taskId}`);
  const qn = [...got.nodes].reverse().find((n) => n.kind === 'question' && n.status === 'open');
  const q = qn?.data?.questions?.find((x) => x.kind === 'unknown_product') ?? qn?.data?.questions?.[0] ?? null;
  const clarification = q?.kind === 'design_input';
  const text = String(answer ?? '').trim();
  if (clarification && (text.length > 300 || !text || assessProductLoad(text + '\nнагрузка 1 кг', { name: 'стол', params: { L: 1000, W: 600, t: 25 } })?.status === 'needs-material')) throw new Error('Укажите материал: сталь или алюминий.');
  const learned = q && !clarification ? env.rita.answer?.(q, answer, { source }) ?? null : null;
  const seq = Math.max(0, ...got.nodes.map((n) => Number(String(n.id).split('-').pop()) || 0)) + 1;
  await env.store.addNodes(taskId, [{ id: `${taskId}-${seq}`, at: new Date().toISOString(), kind: 'note', parent: qn?.id ?? null, status: 'done',
    title: `${source ? 'подтверждено найденное' : 'ответ человека'}: ${answer}`.slice(0, 200), data: { answer, question: q, learned: learned?.product?.name ?? null, ...(source ? { source } : {}) } }]);
  await env.store.update(taskId, { status: 'queued', state: { ...(got.task.state ?? {}), phase: 'intake', seq,
    ...(clarification ? { clarifications: [...(got.task.state?.clarifications ?? []), text] } : {}) } });
  return { ok: true, product: learned?.product?.name ?? null };
}

/** Идея улучшения от рассуждающей модели: одна строка с числами («толщина столешницы 30»). */
async function askIdea(env, text, best) {
  const system = 'Ты — инженер-конструктор. Предложи ОДНО улучшение конструкции одной короткой строкой с числами в мм: какой параметр изменить и на какое значение (например «толщина столешницы 30» или «ножки 60×60»). Без пояснений.';
  const params = Object.entries(best.params ?? {}).slice(0, 12).map(([k, v]) => `${k}=${v}`).join(', ');
  const issues = (best.warnings ?? []).map((x) => `${x.msg}${x.advice ? `; совет: ${x.advice}` : ''}`).join('\n').slice(0, 1000);
  const msg = `Задача: ${text}\nЛучший вариант сейчас (счёт ${best.score}): ${params}\nПроверка нагрузки: ${best.structural?.status ?? 'не задана'}\nЧто исправить:\n${issues || 'снизить массу, сохранив заданные размеры'}\nНе меняй названные человеком размеры.\nКоманды:\n${String(best.rcl ?? '').slice(0, 1500)}`;
  try {
    const r = String(await env.ask({ system, messages: [{ role: 'user', content: msg }] }) ?? '').split('\n').map((l) => l.trim()).find(Boolean);
    return r ? r.replace(/^[-*•\d.)\s]+/, '').slice(0, 200) : null;
  } catch { return null; }
}

/**
 * Исполнитель: берёт задачи из хранилища (свою начатую — после перезапуска, иначе первую в очереди) и выполняет одну
 * за другой. → { start(), stop(), running } ; tick() — один заход (для тестов и ручного запуска).
 */
export function createTaskExecutor(env, { executor = newId('exec'), intervalMs = 5000, setTimer = (f, ms) => setTimeout(f, ms), clearTimer = (h) => clearTimeout(h) } = {}) {
  let timer = null, busy = false, on = false;
  const tick = async () => {
    if (busy) return null;
    busy = true;
    try {
      const t = await env.store.claim(executor);
      if (!t) return null;
      return await runTask(t.id, { ...env, executor });
    } finally { busy = false; }
  };
  const loop = async () => { if (!on) return; try { await tick(); } catch (err) { env.onEvent?.({ type: 'error', error: String(err?.message ?? err), status: err?.status ?? null }); } if (on) timer = setTimer(loop, intervalMs); };
  return {
    executor, tick,
    start() { if (on) return; on = true; timer = setTimer(loop, 0); },
    stop() { on = false; if (timer) clearTimer(timer); timer = null; },
    get running() { return on; },
    get busy() { return busy; },
  };
}
