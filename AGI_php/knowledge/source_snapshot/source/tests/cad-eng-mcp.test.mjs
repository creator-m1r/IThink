// f7-3-1 — двухрежимная панель «Спроектировать» (эталон офлайн + синтез главного инженера) и главный инженер JS.
// Проверка: node --test Rita/tests/cad-eng-mcp.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { createDesigner } from '../js/rita-designer.mjs';
import { loadSnapshot } from '../tools/eval.mjs';
import { dryRunPlan } from '../../src/brep/index.js';
import { addPrimitive, bodyChains } from '../../assets/js/cad/cad-doc.mjs';
import { resolveParameters } from '../../assets/js/cad/cad-params.mjs';
import { createMcp, MCP_TOOLS } from '../../assets/js/cad/cad-mcp.mjs';
import { createDrawingController } from '../../assets/js/cad/drawing/drawing-api.mjs';
import { externalizeEngFiles } from '../../ai-cad-desktop/mcp/mir-cad-files.mjs';
import { mkdtempSync } from './_tmp.mjs';
import { classifyDesignIntent, createDesignSolver } from '../../assets/js/cad/cad-design-solver.mjs';
import { createChiefEngineer, cardOf, pickBest, safetyOf } from '../../assets/js/cad/cad-design-solver-synth.mjs';
import { frontOf, nonDominated, compareRows, dimensionsOf, dimensionsText, calcNoteHtml, EXPORT_TARGETS, variantSummary } from '../../assets/js/cad/cad-pareto-panel.mjs';

// ── Лёгкий поддельный DOM: панель проверяется без браузера ────────────────────────────────────────────────
class El {
  constructor(tag, doc) {
    this.tag = tag; this.doc = doc; this.children = []; this.parent = null; this.attrs = {}; this.dataset = {};
    this.listeners = {}; this.style = {}; this._class = ''; this._text = ''; this.hidden = false; this.onclick = null;
  }
  set className(v) { this._class = String(v); } get className() { return this._class; }
  set textContent(v) { this._text = String(v); this.children = []; }
  get textContent() { return this._text + this.children.map((c) => (typeof c === 'string' ? c : c?.textContent ?? '')).join(''); }
  get classList() {
    const self = this;
    return { add: (...c) => { self._class = (self._class + ' ' + c.join(' ')).trim(); },
      remove: (...c) => { for (const x of c) self._class = self._class.split(/\s+/).filter((y) => y !== x).join(' '); },
      contains: (c) => self._class.split(/\s+/).includes(c) };
  }
  append(...k) { for (const x of k) { if (x && typeof x === 'object') x.parent = this; this.children.push(x); } }
  remove() { if (this.parent) this.parent.children = this.parent.children.filter((x) => x !== this); }
  addEventListener(t, fn) { (this.listeners[t] ??= []).push(fn); }
  async click() { if (this.onclick) await this.onclick({ target: this }); for (const fn of [...(this.listeners.click ?? [])]) await fn({ target: this }); }
  querySelectorAll(sel) {
    const out = [];
    const match = (n) => (sel.startsWith('.') ? n._class.split(/\s+/).includes(sel.slice(1)) : sel.startsWith('#') ? n.attrs.id === sel.slice(1) : n.tag === sel);
    const walk = (n) => { for (const c of n.children) if (c && typeof c === 'object') { if (match(c)) out.push(c); walk(c); } };
    walk(this); return out;
  }
  querySelector(sel) { return this.querySelectorAll(sel)[0] ?? null; }
}
const makeDoc = () => { const doc = { createElement: (t) => new El(t, doc) }; doc.head = new El('head', doc); doc.body = new El('body', doc); doc.defaultView = {}; return doc; };
const findButton = (doc, text) => doc.body.querySelectorAll('button').find((b) => b.textContent.includes(text)) ?? null;

const GIVEN = { rpm_in: 1500, rpm_out: 300, power: 5.5 };

// ── 1. Выбор режима ───────────────────────────────────────────────────────────────────────────────────────
test('f7-3-1 режим выбирается до синтеза: эталон, синтез, проверка', () => {
  const d = createDesigner(loadSnapshot());
  const offline = classifyDesignIntent(d, 'редуктор с 1500 на 300, 5,5 кВт');
  assert.equal(offline.mode, 'offline');
  assert.equal(offline.reason, 'reference-match');
  assert.equal(offline.understand.domain, 'gearbox_cyl');

  const asked = classifyDesignIntent(d, 'редуктор с 1500 на 300, 5,5 кВт — сравни варианты');
  assert.equal(asked.mode, 'synthesis');
  assert.equal(asked.reason, 'user-asked');

  const unknown = classifyDesignIntent(d, 'спроектируй неведомый узел');
  assert.equal(unknown.mode, 'synthesis');
  assert.equal(unknown.reason, 'unknown-domain');
  assert.equal(unknown.understand, null);

  const audit = classifyDesignIntent(d, 'проверь узел редуктор 1500');
  assert.equal(audit.mode, 'audit');

  const blocked = { understand: () => ({ domain: 'x', title: 'X', given: {} }), solve: () => ({ state: 'blocked', missing: ['r'], limits: [], rcl: [], trace: [], assumed: [], norms: [] }) };
  assert.equal(classifyDesignIntent(blocked, 'собери как-нибудь').reason, 'repair-needed');
  const violated = { understand: () => ({ domain: 'x', title: 'X', given: {} }), solve: () => ({ state: 'violated', missing: [], limits: [{ why: 'w', have: 1, op: '<=', want: 0 }], rcl: ['x'], trace: [], assumed: [], norms: [] }) };
  assert.equal(classifyDesignIntent(violated, 'собери как-нибудь').mode, 'synthesis');
});

// ── 2. Режим 1: эталон офлайн, синтез не зовётся ──────────────────────────────────────────────────────────
test('f7-3-1 эталон строится офлайн, главный инженер не вызывается', async () => {
  const doc = makeDoc();
  const built = [];
  let synthCalls = 0;
  const solver = createDesignSolver({ doc, load: async () => loadSnapshot(), build: async (rcl, label) => { built.push({ rcl, label }); return true; },
    toast: () => {}, synthesize: async () => { synthCalls += 1; return { ok: false }; } });
  await solver.open('редуктор с 1500 на 300, 5,5 кВт');
  assert.equal(synthCalls, 0, 'эталон — без главного инженера');
  assert.equal(built.length, 1);
  assert.ok(built[0].rcl.length > 0, 'построен эталонный узел');
  assert.equal(doc.body.querySelector('.cds'), null, 'после постройки панель уходит');
});

// ── 3. Режим 2: нет эталона — синтез со стадиями, Парето и постройкой лучшего ──────────────────────────────
test('f7-3-1 нет эталона — синтез главного инженера строит лучший вариант', async () => {
  const doc = makeDoc();
  const built = [];
  const stages = [];
  const result = {
    ok: true,
    candidates: [
      { id: 'base', title: 'Как просили', why: 'как просили', mass_kg: 60, cost_rel: null, min_safety: 1.5, clash: 0, feasible: true, score: 70, warnings: [], rcl: 'box base' },
      { id: 'light', title: 'Лёгкий', why: 'толщина 5', mass_kg: 38, cost_rel: null, min_safety: 1.2, clash: 0, feasible: true, score: 88, warnings: [], rcl: 'box light' },
    ],
    pareto: ['light'], best: 'light',
  };
  const synthesize = async (text, { onEvent }) => {
    for (const s of [{ id: 'spec', note: 'Как поняла ТЗ' }, { id: 'build', note: 'Варианты построены', count: 2 }, { id: 'pareto', note: 'Фронт Парето', count: 1 }]) { stages.push(s); onEvent({ type: 'stage', stage: s }); }
    return result;
  };
  const solver = createDesignSolver({ doc, load: async () => loadSnapshot(), build: async (rcl, label) => { built.push({ rcl, label }); return true; }, toast: () => {}, synthesize });
  await solver.open('спроектируй неведомый узел');
  assert.equal(stages.length, 3, 'стадии прошли через onEvent');
  assert.deepEqual(built.map((b) => b.rcl), ['box light'], 'построен лучший из фронта');
  const text = doc.body.querySelector('.cds').textContent;
  assert.ok(text.includes('Как поняла ТЗ'), 'стадии показаны');
  assert.ok(text.includes('Лёгкий'), 'карточка Парето показана');
  const cards = doc.body.querySelectorAll('.cds-card');
  assert.equal(cards.length, 1, 'на фронте одна карточка');
  assert.ok(cards[0].textContent.includes('38 кг'), 'масса варианта видна');
});

test('f7-3-1 выбор другой карточки Парето строит её', async () => {
  const doc = makeDoc();
  const built = [];
  const result = { ok: true, best: 'base',
    candidates: [{ id: 'base', title: 'A', mass_kg: 60, feasible: true, score: 70, warnings: [], rcl: 'box a' },
      { id: 'alt', title: 'B', mass_kg: 45, feasible: true, score: 60, warnings: [], rcl: 'box b' }],
    pareto: ['base', 'alt'] };
  const solver = createDesignSolver({ doc, load: async () => loadSnapshot(), build: async (rcl) => { built.push(rcl); return true; }, toast: () => {},
    synthesize: async () => result });
  await solver.open('спроектируй неведомый узел');
  const bCard = doc.body.querySelectorAll('.cds-card').find((c) => c.textContent.includes('B'));
  await bCard.click();
  assert.deepEqual(built, ['box a', 'box b'], 'сначала лучший, затем выбранный человеком');
});

test('f7-3-1 без главного инженера панель честно говорит, что умеет', async () => {
  const doc = makeDoc();
  const solver = createDesignSolver({ doc, load: async () => loadSnapshot(), build: async () => true, toast: () => {} });
  await solver.open('спроектируй неведомый узел');
  assert.ok(doc.body.querySelector('.cds').textContent.includes('Главный инженер не подключён'));
});

// ── 4. Кнопки главного инженера в панели эталона ──────────────────────────────────────────────────────────
test('f7-3-1 из панели эталона «сравни варианты» уходит в синтез', async () => {
  const doc = makeDoc();
  let synthText = null;
  const solver = createDesignSolver({ doc, load: async () => loadSnapshot(), build: async () => true, toast: () => {},
    synthesize: async (text) => { synthText = text; return { ok: true, best: null, candidates: [], pareto: [] }; } });
  await solver.open('редуктор 1500'); // данных мало — эталон остаётся на экране
  const btn = findButton(doc, 'Варианты (Парето)');
  assert.ok(btn, 'кнопка синтеза есть в панели');
  await btn.click();
  assert.ok(synthText && synthText.includes('редуктор'), 'синтез получил фразу эталона');
});

// ── 5. Главный инженер: синтез на настоящем Переборе (evaluateVariant + neighbors) ────────────────────────
function fakeEnv() {
  return {
    rita: {
      product: (phrase, { over = {} } = {}) => {
        const t = Number(over.t ?? 6);
        return { name: 'workbench', title: 'Верстак', commands: [{ c: 'box', t }], params: { t, L: 1200, W: 600 }, given: ['L', 'W'], brief: [],
          checks: t < 7 ? [{ id: 'deflection', level: 'warn', msg: 'прогиб столешницы', advice: 'толще' }] : [] };
      },
      compile: (cmds) => ({ errors: [], operations: cmds }),
      format: () => 'box',
      assess: () => [],
    },
    prepare: (ops) => ops,
    dryRun: async (ops) => ({ ok: true, model: { t: ops[0].t } }),
    describe: (m) => ({ massGrams: m.t * 1000, size: [1200, 600, m.t], bodies: 1, volume: m.t * 1000 }),
    resolveParams: () => [{ param: 't', title_ru: 'толщина', min_v: 4, max_v: 20, pick: 'size' }],
  };
}

test('f7-3-1 синтез перебирает соседей, строит фронт Парето и выбирает лучший', async () => {
  const seen = [];
  const chief = createChiefEngineer({ getEnv: async () => fakeEnv() });
  const res = await chief.synthesize('верстак 1200 на 600', { onEvent: (e) => seen.push(e.stage.id) });
  assert.equal(res.ok, true);
  assert.deepEqual(seen, ['spec', 'schemes', 'build', 'pareto'], 'стадии идут по порядку');
  assert.equal(res.candidates.length, 3, 'база и два соседа (толщина 5 и 7,5)');
  assert.deepEqual(new Set(res.pareto), new Set(['n1', 'n2']), 'база вытеснена: длинный компромисс масса/замечания');
  assert.equal(res.best, 'n2', 'у n2 нет замечаний — выше счёт');
  const n2 = res.candidates.find((c) => c.id === 'n2');
  assert.equal(n2.mass_kg, 7.5);
  assert.equal(n2.warnings.length, 0);
  assert.equal(cardOf({ id: 'x', metrics: { structural: { safetyFactorActual: 2.5 } } }).min_safety, 2.5);
  assert.equal(safetyOf({ metrics: { structural: { stressRatio: 0.5 } } }), 2);
  assert.equal(pickBest([{ id: 'a', score: 5, metrics: {} }, { id: 'b', score: 9, metrics: {} }]).id, 'b');
});

test('f7-3-1 проверка узла главным инженером называет замечания', async () => {
  const chief = createChiefEngineer({ getEnv: async () => fakeEnv() });
  const res = await chief.audit({ text: 'верстак 1200 на 600' });
  assert.equal(res.ok, true);
  assert.equal(res.passed, true, 'предупреждение не делает узел негодным');
  assert.equal(res.issues.length, 1);
  assert.equal(res.issues[0].code, 'deflection');
  assert.equal(res.issues[0].fix_hint, 'толще');
});

// ── 6. Реальный эталонный снимок: синтез не выдумывает там, где схемы нет ─────────────────────────────────
test('f7-3-1 неизвестное изделие синтез не выдумывает', async () => {
  const env = fakeEnv();
  env.rita.product = () => null;
  const chief = createChiefEngineer({ getEnv: async () => env });
  const res = await chief.synthesize('нечто невиданное');
  assert.equal(res.ok, false);
  assert.ok(res.error);
  assert.deepEqual(res.candidates, []);
});

// ── 7. f7-3-2: панель Парето — отбор, сравнение чисел и выпуск ЕСКД ───────────────────────────────────────
const V = {
  a: { id: 'a', title: 'Бюджетный', mass_kg: 60, cost_rel: 1.2, min_safety: 1.5, resource_h: 20000, size: [1200, 600, 10], clash: 0, feasible: true, warnings: [], rcl: 'box a' },
  b: { id: 'b', title: 'Лёгкий', mass_kg: 38, cost_rel: 1.4, min_safety: 1.2, resource_h: 15000, size: [1200, 600, 6], clash: 0, feasible: true, warnings: [], rcl: 'box b' },
  c: { id: 'c', title: 'Тяжёлый', mass_kg: 75, cost_rel: 1.5, min_safety: 1.0, resource_h: 12000, size: [1200, 600, 12], clash: 1, feasible: true, warnings: [], rcl: 'box c' },
};

test('f7-3-2 фронт Парето: недоминируемые по массе, цене, ресурсу и запасу', () => {
  // c хуже a по всем осям (тяжелее, дороже, меньше ресурс и запас) — вне фронта.
  assert.deepEqual(nonDominated([V.a, V.b, V.c]).map((x) => x.id), ['a', 'b']);
  // Явный фронт ответа главного инженера уважается, даже если расчёт дал бы больше точек.
  assert.deepEqual(frontOf({ candidates: [V.a, V.b, V.c], pareto: ['b'] }).map((x) => x.id), ['b']);
  // Ответ без pareto — фронт считается здесь, а не показываются все подряд.
  assert.deepEqual(frontOf({ candidates: [V.a, V.b, V.c] }).map((x) => x.id), ['a', 'b']);
  assert.equal(frontOf({ candidates: [V.c], pareto: ['a'] })[0].id, 'c', 'несуществующий id не прячет единственный вариант');
});

test('f7-3-2 таблица сравнения: масса, цена, ресурс и габарит читаемыми числами', () => {
  const rows = compareRows([V.a, V.b]);
  const row = (k) => rows.find((r) => r.key === k).values;
  assert.deepEqual(row('mass'), ['60', '38']);
  assert.deepEqual(row('cost'), ['1,2', '1,4']);
  assert.deepEqual(row('resource'), ['20000', '15000']);
  assert.deepEqual(row('size'), ['1200 × 600 × 10 мм', '1200 × 600 × 6 мм']);
  assert.deepEqual(dimensionsOf({ metrics: { size: [100, 50, 20] } }), [100, 50, 20]);
  assert.equal(dimensionsOf({ size: [1, 2] }), null);
  assert.equal(dimensionsText({}), '—');
  assert.deepEqual(variantSummary(V.b), { id: 'b', title: 'Лёгкий', why: null, mass_kg: 38, cost_rel: 1.4, resource_h: 15000,
    size_mm: [1200, 600, 6], min_safety: 1.2, clash: 0, feasible: true, warnings: 0 });
});

test('f7-3-2 карточка главного инженера отдаёт габарит и ресурс L10h, а не только массу', () => {
  const c = cardOf({ id: 'x', metrics: { massKg: 12, size: [100, 50, 20], structural: { L10h: 45000, safetyFactorActual: 2.2 } }, warnings: [] });
  assert.deepEqual(c.size, [100, 50, 20]);
  assert.equal(c.resource_h, 45000);
  assert.equal(c.min_safety, 2.2);
});

test('f7-3-2 кнопки выпуска называют форматы ЕСКД', () => {
  assert.deepEqual(EXPORT_TARGETS.map((t) => t.label), ['Чертежи ЕСКД (SVG/DXF)', 'Спецификация', 'Расчётная записка (PDF/DOCX)']);
  assert.deepEqual(EXPORT_TARGETS[0].formats, ['svg', 'dxf']);
  assert.deepEqual(EXPORT_TARGETS[1].formats, ['svg']);
});

test('f7-3-2 панель в панели «Спроектировать»: сравнение, переключение и три выгрузки', async () => {
  const doc = makeDoc();
  const built = [], files = [];
  const result = { ok: true, candidates: [V.a, V.b], pareto: ['a', 'b'], best: 'a', spec: { title: 'Верстак' } };
  const solver = createDesignSolver({ doc, load: async () => loadSnapshot(), build: async (rcl) => { built.push(rcl); return true; }, toast: () => {},
    synthesize: async () => result, exporters: { drawings: async (req) => { files.push(req); return true; }, spec: async (req) => { files.push(req); return true; }, calcNote: async (req) => { files.push(req); return true; } } });
  await solver.open('спроектируй неведомый узел');
  const table = doc.body.querySelector('.cds-compare');
  assert.ok(table, 'таблица сравнения на панели');
  assert.ok(table.textContent.includes('Габарит, мм'), 'столбец габарита');
  assert.ok(table.textContent.includes('1200 × 600 × 6 мм'), 'габарит варианта виден');
  assert.ok(doc.body.textContent.includes('Лучший') || doc.body.textContent.includes('лучший'));
  // Щелчок по строке сравнения переключает 3D-модель.
  const rowB = doc.body.querySelectorAll('.cds-compare-row').find((r) => r.textContent.includes('Лёгкий'));
  await rowB.click();
  assert.deepEqual(built, ['box a', 'box b'], 'лучший построен, затем выбранный человеком');
  // Кнопки выпуска получают выбранный вариант и точные форматы.
  await findButton(doc, 'Чертежи ЕСКД (SVG/DXF)').click();
  await findButton(doc, 'Спецификация').click();
  await findButton(doc, 'Расчётная записка (PDF/DOCX)').click();
  assert.deepEqual(files.map((f) => f.target), ['drawings', 'spec', 'calcNote']);
  assert.deepEqual(files[0].formats, ['svg', 'dxf']);
  assert.equal(files[2].variant.id, 'b', 'выпуск идёт по выбранному варианту');
});

test('f7-3-2 без подключённой выгрузки панель честно предупреждает', async () => {
  const doc = makeDoc();
  const solver = createDesignSolver({ doc, load: async () => loadSnapshot(), build: async () => true, toast: () => {},
    synthesize: async () => ({ ok: true, candidates: [V.a], pareto: ['a'], best: 'a' }) });
  await solver.open('спроектируй неведомый узел');
  assert.ok(doc.body.textContent.includes('не подключена'));
  const btn = findButton(doc, 'Чертежи ЕСКД');
  assert.equal(btn.disabled, true);
});

test('f7-3-2 расчётная записка: выбранный вариант, сравнение и замечания с советом', () => {
  const card = { ...V.b, warnings: [{ code: 'deflection', message: 'прогиб < 2 мм', fix_hint: 'толще на 1 мм' }] };
  const html = calcNoteHtml({ variant: card, result: { candidates: [V.a, card], pareto: ['a', 'b'], best: 'b', spec: { title: 'Верстак' } } });
  assert.match(html, /Расчётная записка|Лёгкий/);
  assert.match(html, /38/);
  assert.match(html, /15000/);
  assert.match(html, /1200 × 600 × 6 мм/);
  assert.match(html, /deflection/);
  assert.match(html, /толще на 1 мм/);
  assert.match(html, /Сравнение исполнений/);
  // Вставка из данных варианта экранируется, а не исполняется.
  assert.match(calcNoteHtml({ variant: { id: 'q', title: '<b>Опасно</b>' } }), /&lt;b&gt;Опасно&lt;\/b&gt;/);
});

// ── 8. f7-3-3: четыре компактных инструмента MCP (ТЗ, синтез, экспертиза, выпуск ЕСКД) ────────────────────

/** Редактор в миниатюре для инструментов MCP: документ, сборка ядром, список тел — как в mir-ai-cad.mjs. */
function editor(operations, extra = {}) {
  const state = { busy: false, live: null, versions: [], index: 0 };
  let doc = operations;
  const build = (ops) => { const r = dryRunPlan(resolveParameters(ops).operations); return r.ok ? r : null; };
  state.live = { ...build(doc), ok: true };
  const commit = (ops) => { const r = build(ops); if (!r) return false; doc = ops; state.live = { ...r, ok: true }; return true; };
  const mcp = createMcp({
    state, current: () => ({ operations: doc }), commit,
    listBodies: () => {
      const chains = bodyChains(resolveParameters(doc).operations, state.live.proposal, state.live.model);
      return [...state.live.model.solids.keys()].map((sid) => ({ solid: sid, root: chains.bySolid.get(sid)?.root ?? sid, name: 'Брус' }));
    },
    ...extra,
  });
  return { mcp, state };
}

/** Главный инженер для MCP: настоящий разбор ТЗ (снимок), подставной синтез и проверка — форма ответа. */
function registerChief({ built = [], synthesize } = {}) {
  const doc = makeDoc();
  createDesignSolver({
    doc, load: async () => loadSnapshot(),
    build: async (rcl, label) => { built.push({ rcl, label }); return true; },
    toast: () => {},
    synthesize: synthesize ?? (async () => ({ ok: true, best: 'light', pareto: ['light', 'base'], candidates: [
      { id: 'base', title: 'Как просили', mass_kg: 60, cost_rel: 1.0, min_safety: 1.5, clash: 0, feasible: true, score: 70, warnings: [], rcl: 'box base' },
      { id: 'light', title: 'Лёгкий', mass_kg: 38, cost_rel: 1.2, min_safety: 1.2, clash: 0, feasible: true, score: 88, warnings: [], rcl: 'box light' },
    ] })),
    audit: async () => ({ ok: true, passed: false, issues: [{ severity: 'error', code: 'deflection', message: 'прогиб', fix_hint: 'толще', }] }),
  });
  return { built, doc };
}

test('f7-3-3 четыре инженерных инструмента объявлены и видны агенту', () => {
  const names = MCP_TOOLS.filter((t) => !t.internal).map((t) => t.name);
  for (const n of ['cad_eng_spec', 'cad_eng_synthesize', 'cad_eng_audit', 'cad_eng_eskd']) assert.ok(names.includes(n), n);
});

test('f7-3-3 cad_eng_spec разбирает ТЗ в СИ и запоминает spec_id', async () => {
  registerChief();
  const { mcp } = editor(addPrimitive([], 'box').operations);
  const r = (await mcp.call('cad_eng_spec', { text: 'редуктор с 1500 на 300, 5,5 кВт' })).result;
  assert.equal(r.ok, true);
  assert.equal(r.spec_id, 'spec1');
  assert.equal(r.domain, 'gearbox_cyl');
  assert.equal(r.summary_si.rpm_in.value, 1500);
  assert.equal(r.summary_si.rpm_out.value, 300);
  assert.equal(r.summary_si.power.value, 5.5);
  // Продолжение тем же id и правка величины: власть человека над понятым.
  const patched = (await mcp.call('cad_eng_spec', { text: 'редуктор с 1500 на 300, 5,5 кВт', session: 'spec1', patch: { power: 7.5 } })).result;
  assert.equal(patched.spec_id, 'spec1');
  assert.equal(patched.summary_si.power.value, 7.5);
  // Неизвестное изделие — честный отказ без выдуманной области.
  const bad = (await mcp.call('cad_eng_spec', { text: 'спроектируй невиданное нечто' })).result;
  assert.equal(bad.ok, false);
  assert.equal(bad.domain, null);
});

test('f7-3-3 cad_eng_synthesize отдаёт фронт Парето и строит лучший по spec_id', async () => {
  const chief = registerChief();
  const { mcp } = editor(addPrimitive([], 'box').operations);
  const spec = (await mcp.call('cad_eng_spec', { text: 'редуктор с 1500 на 300, 5,5 кВт' })).result;
  const r = (await mcp.call('cad_eng_synthesize', { spec_id: spec.spec_id })).result;
  assert.equal(r.ok, true);
  assert.equal(r.mode, 'pareto');
  assert.deepEqual(r.front, ['base', 'light']);
  assert.deepEqual(r.pareto.map((c) => c.id), ['base', 'light']);
  const light = r.pareto.find((c) => c.id === 'light');
  assert.equal(light.mass_kg, 38);
  assert.equal(light.cost_rel, 1.2);
  assert.equal(light.min_safety, 1.2);
  assert.equal(light.clash, 0);
  assert.equal(r.applied_id, 'light', 'лучший построен');
  assert.deepEqual(chief.built.map((b) => b.rcl), ['box light']);
  // mode fast — только лучший; applyBest: false — не строим.
  const fast = (await mcp.call('cad_eng_synthesize', { spec_id: spec.spec_id, mode: 'fast', applyBest: false })).result;
  assert.deepEqual(fast.pareto.map((c) => c.id), ['light']);
  assert.equal(fast.applied_id, null);
  assert.equal(chief.built.length, 1, 'без applyBest модель не трогаем');
});

test('f7-3-3 cad_eng_synthesize без ТЗ — понятная ошибка', async () => {
  registerChief();
  const { mcp } = editor(addPrimitive([], 'box').operations);
  const r = await mcp.call('cad_eng_synthesize', {});
  assert.equal(r.ok, false);
  assert.match(r.error, /ТЗ/);
});

test('f7-3-3 cad_eng_audit ловит столкновение тел и замечания DFM/redline', async () => {
  registerChief();
  // Два бруса внахлёст на 50 мм: общий объём 10 × 40 × 30.
  let ops = addPrimitive([], 'box').operations;
  ops = addPrimitive(ops, 'box', { min: [30, -20, 0], max: [30, 20, 0] }).operations;
  const { mcp } = editor(ops);
  const r = (await mcp.call('cad_eng_audit', {})).result;
  assert.equal(r.ok, true);
  assert.equal(r.passed, false, 'столкновение делает узел негодным');
  const clash = r.issues.find((i) => i.code === 'clash');
  assert.ok(clash, 'замечание столкновения есть');
  assert.equal(clash.severity, 'error');
  assert.deepEqual(clash.bodies, ['Брус', 'Брус']);
  assert.equal(clash.can_autofix, false);
  assert.ok(r.checks.includes('clash') && r.checks.includes('dfm') && r.checks.includes('mates'));
  // Разнесены — столкновений нет.
  let apart = addPrimitive([], 'box').operations;
  apart = addPrimitive(apart, 'box', { min: [70, -20, 0], max: [70, 20, 0] }).operations;
  const clean = (await editor(apart).mcp.call('cad_eng_audit', { checks: ['clash'] })).result;
  assert.equal(clean.issues.some((i) => i.code === 'clash'), false);
  assert.equal(clean.passed, true);
  // fea честно помечается пропущенным, а не выдумывается.
  const fea = (await editor(apart).mcp.call('cad_eng_audit', { checks: ['clash', 'fea'] })).result;
  const skipped = fea.issues.find((i) => i.code === 'fea.not_run');
  assert.ok(skipped && skipped.skipped === true);
});

test('f7-3-3 cad_eng_audit при известном ТЗ добавляет замечания правил изделия', async () => {
  registerChief();
  const { mcp } = editor(addPrimitive([], 'box').operations);
  const spec = (await mcp.call('cad_eng_spec', { text: 'редуктор с 1500 на 300, 5,5 кВт' })).result;
  const r = (await mcp.call('cad_eng_audit', { checks: ['clash'], spec_id: spec.spec_id })).result;
  assert.ok(r.checks.includes('rules'));
  const defl = r.issues.find((i) => i.code === 'deflection');
  assert.ok(defl && defl.fix_hint === 'толще');
});

/** Подставной документ чертежа: страница отдаёт содержимое, мост пишет файлы (f7-3-3). */
function fakeDrawingApi() {
  const state = { spec: false };
  return {
    state,
    setSpecification: (o) => { state.spec = !!o?.enabled; return { ok: true }; },
    specificationRows: () => (state.spec ? [{ pos: 1, name: 'Брус' }] : []),
    build: () => ({ sheets: [{ no: 1, scale: '1:1', designation: 'МР.00.001', format: 'A3' }], specRows: state.spec ? [{ pos: 1 }] : [], errors: [] }),
    export: ({ formats = [], include = false } = {}) => ({
      ok: true, specRows: state.spec ? 1 : 0, errors: [],
      files: formats.map((f) => ({ name: `МР.00.001-sheet1.${f}`, format: f, mime: f === 'svg' ? 'image/svg+xml' : 'application/octet-stream', sheet: 1, kind: 'views', ...(include ? { content: `<${f}>data</${f}>` } : {}) })),
    }),
  };
}

test('f7-3-3 cad_eng_eskd включает спецификацию, отдаёт листы и записку', async () => {
  const api = fakeDrawingApi();
  const mcp = createMcp({ state: { busy: false, live: null }, current: () => ({ operations: [] }), drawingApi: () => api });
  const r = (await mcp.call('cad_eng_eskd', { formats: ['svg', 'dxf', 'calc_note'] })).result;
  assert.equal(r.ok, true);
  assert.equal(api.state.spec, true, 'спецификация включена — сборка проходит контроль листа');
  assert.deepEqual(r.sheets.map((s) => s.format), ['svg', 'dxf']);
  assert.equal(r.sheets[0].code, 'МР.00.001');
  assert.equal(r.sheets[0].scale, '1:1');
  assert.equal(r.sheets[0].overlap, 0);
  assert.equal(r.bom_items_count, 1);
  assert.equal(r.calc_note_path, 'mir-cad-calc-note.html');
  assert.deepEqual(r.files.map((f) => f.format), ['svg', 'dxf', 'calc_note']);
  // Без чертежа — без файлов; записка всё равно собирается.
  const only = (await mcp.call('cad_eng_eskd', { formats: ['calc_note'] })).result;
  assert.deepEqual(only.sheets, []);
  assert.ok(only.files[0].content.includes('Расчётная записка') || only.files[0].content.includes('записка'));
});

test('f7-3-3 мост кладёт листы в outDir, агенту — путь и размер без сырого SVG', () => {
  const dir = mkdtempSync(path.join(os.tmpdir(), 'rita-eng-mcp-'));
  const result = {
    ok: true, bom_items_count: 1, calc_note_path: 'mir-cad-calc-note.html',
    sheets: [{ code: 'МР.00.001', format: 'svg', scale: '1:1', overlap: 0, path: 'МР.00.001-sheet1.svg' }],
    files: [
      { name: 'МР.00.001-sheet1.svg', format: 'svg', mime: 'image/svg+xml', content: '<svg>лист</svg>' },
      { name: 'mir-cad-calc-note.html', format: 'calc_note', mime: 'text/html', content: '<html>записка</html>' },
    ],
  };
  const out = externalizeEngFiles(result, { outDir: dir });
  assert.equal(out.files, undefined, 'сырое содержимое не остаётся в ответе агенту');
  assert.equal(out.files_written.length, 2);
  assert.equal(fs.readFileSync(out.files_written[0].path, 'utf8'), '<svg>лист</svg>');
  assert.equal(out.sheets[0].path.endsWith('.svg'), true);
  assert.equal(out.calc_note_path.endsWith('.html'), true);
  assert.ok(out.files_written[0].bytes > 0);
  // Пустой ответ без файлов не трогаем.
  assert.deepEqual(externalizeEngFiles({ ok: true }, { outDir: dir }), { ok: true });
});

// ── 9. f7-3-4: сквозной путь человека — фраза в панели → главный инженер → Парето → выпуск ЕСКД через MCP → файлы ──
test('f7-3-4 сквозной UI-тест: от фразы в панели до листов ЕСКД на диске', async () => {
  const outDir = mkdtempSync(path.join(os.tmpdir(), 'rita-eng-e2e-'));
  // Чертёжный документ настоящий: планировщик видов, спецификация и выгрузка — как в редакторе (drawing-api).
  const model = dryRunPlan([{ id: 'part', operation: 'createBox', parameters: { x0: 0, y0: 0, z0: 0, x1: 300, y1: 100, z1: 80 } }]).model;
  const controller = createDrawingController({ getModel: () => model });
  controller.planViews({ metadata: { category: 'housing', size: [300, 100, 80] } });
  // MCP редактора с этим чертежом — тот же путь, что у агента (инструмент cad_eng_eskd, f7-3-3).
  const { mcp } = editor(addPrimitive([], 'box').operations, { drawingApi: () => controller });

  const doc = makeDoc();
  const built = [], exports = [];
  // Выгрузка панели: запрос идёт в настоящий MCP cad_eng_eskd, а листы пишет мост приложения (f7-3-3, f7-3-4).
  const exportTo = (formats) => async (req) => {
    const r = (await mcp.call('cad_eng_eskd', { formats, variant: req.variant ?? null, result: req.result ?? null })).result;
    const ext = externalizeEngFiles(r, { outDir });
    exports.push({ target: req.target, out: ext });
    return ext.files_written.length > 0;
  };
  const chief = createChiefEngineer({ getEnv: async () => fakeEnv() });
  const solver = createDesignSolver({
    doc, load: async () => loadSnapshot(),
    build: async (rcl, label) => { built.push({ rcl, label }); return true; }, toast: () => {},
    synthesize: (text, opts) => chief.synthesize(text, opts),
    exporters: { drawings: exportTo(['svg', 'dxf']), spec: exportTo(['svg', 'csv']), calcNote: exportTo(['calc_note']) },
  });

  // 1. Человек пишет фразу — панель зовёт главного инженера и показывает живое сравнение исполнений.
  await solver.open('верстак 1200 на 600');
  const table = doc.body.querySelector('.cds-compare');
  assert.ok(table, 'таблица сравнения исполнений');
  assert.ok(table.textContent.includes('Габарит'), 'ось габарита в таблице');
  assert.ok(doc.body.textContent.includes('Рекомендую'), 'совет главного инженера на панели');
  const rows = doc.body.querySelectorAll('.cds-compare-row');
  assert.ok(rows.length >= 2, 'на фронте Парето не меньше двух исполнений');
  assert.equal(built.length, 1, 'лучший вариант построен сразу после синтеза');

  // 2. Щелчок по другому исполнению перестраивает 3D-модель (реальная связь сцены и панели).
  await rows[0].click();
  assert.equal(built.length, 2, 'выбранный человеком вариант поставлен в сцену');

  // 3. Выпуск ЕСКД: кнопка → MCP cad_eng_eskd → настоящий чертёж → файлы на диске без сырого кода агенту.
  await findButton(doc, 'Чертежи ЕСКД (SVG/DXF)').click();
  await findButton(doc, 'Спецификация').click();
  await findButton(doc, 'Расчётная записка (PDF/DOCX)').click();
  assert.deepEqual(exports.map((e) => e.target), ['drawings', 'spec', 'calcNote'], 'все три кнопки дошли до выгрузки');
  for (const { out } of exports) {
    assert.equal(out.ok, true);
    assert.equal(out.files, undefined, 'агенту не отдаётся сырой SVG/DXF/записка');
    assert.ok(out.files_written.length >= 1, 'файлы записаны на диск');
    for (const f of out.files_written) {
      assert.ok(f.path.startsWith(outDir), `${f.name}: путь внутри outDir`);
      assert.ok(f.bytes > 100, `${f.name}: непустой файл (${f.bytes} Б)`);
      assert.equal(Buffer.byteLength(fs.readFileSync(f.path, 'utf8')), f.bytes, `${f.name}: размер на диске совпал`);
    }
  }
  const drawings = exports.find((e) => e.target === 'drawings').out;
  const svg = drawings.files_written.find((f) => f.name.endsWith('.svg'));
  const dxf = drawings.files_written.find((f) => f.name.endsWith('.dxf'));
  assert.match(fs.readFileSync(svg.path, 'utf8'), /<svg/, 'настоящий лист SVG на диске');
  assert.match(fs.readFileSync(dxf.path, 'utf8'), /SECTION/, 'настоящий DXF на диске');
  const note = exports.find((e) => e.target === 'calcNote').out;
  assert.ok(note.files_written[0].name.endsWith('.html'), 'расчётная записка — HTML-файл');
  assert.match(fs.readFileSync(note.files_written[0].path, 'utf8'), /Расчётная записка/, 'записка не пустая');
  assert.ok(exports.find((e) => e.target === 'spec').out.files_written.some((f) => f.name.endsWith('.csv')), 'спецификация — CSV');
});


