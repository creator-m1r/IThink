/**
 * Рита — язык конструктивных элементов RCL-2: разбор, проверка типов, порты граней и разметка `metadata.portTag`.
 *
 * RCL-2 — надстройка над RCL (`rita-rcl.mjs`): одна строка описывает не примитив, а машиностроительную деталь
 * (`stepped_shaft`, `shell_housing`, `gear_wheel`, `pulley`, `flange_joint`, `frame_weldment`, `bent_sheet`),
 * а отдельные строки — базы (`datum`) и сопряжения (`mate`). Разбор не строит геометрию: он даёт типизированное
 * описание, из которого генераторы тел (`assets/js/cad/features/*`) берут параметры, а сборка — именованные порты.
 *
 *   parseRcl2(text)                 — текст → { elements, mates, datums, errors };
 *   parseElement(line)              — одна строка → { element, errors };
 *   formatElement(el)               — описание → строка RCL-2 (обратный разбор);
 *   elementPorts(el)                — именованные порты детали: [{ name, kind, selector }];
 *   shaftProfile(el)                — ступенчатый вал → профиль вращения [[r, z], …] (мм) для createRevolve;
 *   faceGeometry(model, faceId)     — грань B-Rep → { kind, center, normal | axis, radius } в мм;
 *   tagFaces(model, solidId, ports) — разметить грани тела: face.metadata.portTag = имя порта;
 *   tagElementFaces(model, solidId, el) — то же по портам разобранной детали;
 *   findFaceByPort(model, solidId, port) — грань по имени порта или геометрическому селектору;
 *   resolvePortRef(model, bodies, 'деталь.порт') — грань по ссылке сборки.
 *
 * Единицы: параметры RCL-2 — миллиметры и градусы (как в `cad-doc.mjs`); внутри `model` ядра — метры, поэтому
 * `faceGeometry` умножает координаты и радиусы на 1000. Без DOM и без базы данных: чистые функции.
 */
import { fmt } from './rita-text.mjs';
import { newellNormal } from '../../src/brep/geometry/polygon.js';

// ── векторная арифметика (мм) ─────────────────────────────
const AXES = Object.freeze({ x: [1, 0, 0], y: [0, 1, 0], z: [0, 0, 1] });
const add = (a, b) => [a[0] + b[0] + 0, a[1] + b[1] + 0, a[2] + b[2] + 0];
const sub = (a, b) => [a[0] - b[0] + 0, a[1] - b[1] + 0, a[2] - b[2] + 0];
const mul = (a, k) => [a[0] * k + 0, a[1] * k + 0, a[2] * k + 0];
const dot = (a, b) => a[0] * b[0] + a[1] * b[1] + a[2] * b[2];
const len = (a) => Math.hypot(a[0], a[1], a[2]);
const norm = (a) => { const l = len(a) || 1; return [a[0] / l, a[1] / l, a[2] / l]; };
const clone = (v) => (v === null || typeof v !== 'object' ? v : JSON.parse(JSON.stringify(v)));

// ── разбор значений ───────────────────────────────────────
const num = (s) => { const v = Number(String(s).trim()); return Number.isFinite(v) ? v : NaN; };
const vec = (s, n) => {
  const a = String(s).split(',').map(num);
  return a.length === n && a.every(Number.isFinite) ? a : null;
};
const vecList = (s, n) => {
  const a = String(s).split(';').map((p) => p.split(',').map(num));
  return a.length > 0 && a.every((q) => q.length === n && q.every(Number.isFinite)) ? a : null;
};
const pairs = (s) => {
  const a = String(s).split(';').map((p) => p.split(':').map(num));
  return a.length > 0 && a.every((q) => q.length === 2 && q.every(Number.isFinite)) ? a : null;
};
const chamfer = (s) => {
  const m = String(s).trim().match(/^(\d+(?:\.\d+)?)[x×](\d+(?:\.\d+)?)$/);
  return m ? { size: Number(m[1]), angle: Number(m[2]) } : null;
};
const keys = (s) => {
  const out = [];
  for (const part of String(s).split(';')) {
    const m = part.trim().match(/^(\d+):(\d+(?:\.\d+)?)[x×](\d+(?:\.\d+)?)[x×](\d+(?:\.\d+)?)$/);
    if (!m) return null;
    out.push({ step: Number(m[1]), w: Number(m[2]), h: Number(m[3]), l: Number(m[4]) });
  }
  return out.length ? out : null;
};
const threads = (s) => {
  const out = [];
  for (const part of String(s).split(';')) {
    const m = part.trim().match(/^(\d+):([mM]\d+(?:\.\d+)?)$/);
    if (!m) return null;
    out.push({ step: Number(m[1]), thread: `M${m[2].slice(1)}` });
  }
  return out.length ? out : null;
};
const grooves = (s) => {
  const out = [];
  for (const part of String(s).split(';')) {
    const m = part.trim().match(/^(\d+):(\d+(?:\.\d+)?)[x×](\d+(?:\.\d+)?)$/);
    if (!m) return null;
    out.push({ step: Number(m[1]), w: Number(m[2]), d: Number(m[3]) });
  }
  return out.length ? out : null;
};
const bores = (s) => {
  const out = [];
  for (const part of String(s).split(';')) {
    const m = part.trim().match(/^([xyz]):(-?\d+(?:\.\d+)?),(-?\d+(?:\.\d+)?),(-?\d+(?:\.\d+)?):(\d+(?:\.\d+)?)$/);
    if (!m) return null;
    out.push({ axis: m[1], at: [Number(m[2]), Number(m[3]), Number(m[4])], d: Number(m[5]) });
  }
  return out.length ? out : null;
};
const members = (s) => {
  const out = [];
  for (const part of String(s).split(';')) {
    const m = part.trim().match(/^(\d+)-(\d+):([A-Za-z0-9_.-]+)$/);
    if (!m) return null;
    out.push({ a: Number(m[1]), b: Number(m[2]), profile: m[3] });
  }
  return out.length ? out : null;
};
const bends = (s) => {
  const out = [];
  for (const part of String(s).split(';')) {
    const m = part.trim().match(/^(-?\d+(?:\.\d+)?):(\d+(?:\.\d+)?):(\d+(?:\.\d+)?)$/);
    if (!m) return null;
    out.push({ angle: Number(m[1]), radius: Number(m[2]), length: Number(m[3]) });
  }
  return out.length ? out : null;
};

// ── схема элементов ───────────────────────────────────────
// dflt — значение по умолчанию; required — без него строка не принимается; values — допустимые перечисления.
const ELEMENTS = Object.freeze({
  stepped_shaft: {
    title: 'ступенчатый вал',
    slots: {
      name: { type: 'name', required: true },
      axis: { type: 'enum', values: ['x', 'y', 'z'], dflt: 'x' },
      at: { type: 'vec3', dflt: [0, 0, 0] },
      steps: { type: 'pairs', required: true },
      chamfers: { type: 'chamfer', dflt: { size: 1.6, angle: 45 } },
      fillets: { type: 'number', dflt: 0 },
      keys: { type: 'keys', dflt: [] },
      threads: { type: 'threads', dflt: [] },
      grooves: { type: 'grooves', dflt: [] },
    },
  },
  shell_housing: {
    title: 'полый корпус',
    slots: {
      name: { type: 'name', required: true },
      inner: { type: 'vec3', required: true },
      wall: { type: 'number', required: true },
      flange: { type: 'vec2', dflt: [24, 14] },
      bolt_d: { type: 'number', dflt: 12 },
      bores: { type: 'bores', dflt: [] },
      feet: { type: 'vec2', dflt: [40, 18] },
      ribs: { type: 'int', dflt: 0 },
      drain: { type: 'number', dflt: 0 },
    },
  },
  gear_wheel: {
    title: 'зубчатое колесо',
    slots: {
      name: { type: 'name', required: true },
      module: { type: 'number', required: true },
      teeth: { type: 'int', required: true },
      width: { type: 'number', required: true },
      bore: { type: 'number', required: true },
      hub: { type: 'vec2', dflt: null },
      key: { type: 'vec3', dflt: null },
      web: { type: 'number', dflt: 0 },
      holes: { type: 'vec2', dflt: null },
    },
  },
  pulley: {
    title: 'шкив',
    slots: {
      name: { type: 'name', required: true },
      d: { type: 'number', required: true },
      width: { type: 'number', required: true },
      grooves: { type: 'int', dflt: 1 },
      groove: { type: 'vec2', dflt: [10, 8] },
      bore: { type: 'number', required: true },
      hub: { type: 'vec2', dflt: null },
    },
  },
  flange_joint: {
    title: 'фланцевое соединение',
    slots: {
      name: { type: 'name', required: true },
      dn: { type: 'number', required: true },
      d: { type: 'number', required: true },
      thickness: { type: 'number', required: true },
      bolts: { type: 'int', dflt: 4 },
      bolt_d: { type: 'number', dflt: 12 },
      pcd: { type: 'number', dflt: null },
      spigot: { type: 'vec2', dflt: null },
      gasket: { type: 'number', dflt: 0 },
    },
  },
  frame_weldment: {
    title: 'сварная рама',
    slots: {
      name: { type: 'name', required: true },
      nodes: { type: 'vec3list', required: true },
      members: { type: 'members', required: true },
      section: { type: 'name', dflt: 'tube60x60x4' },
      corner: { type: 'enum', values: ['miter', 'butt'], dflt: 'miter' },
    },
  },
  bent_sheet: {
    title: 'гнутый лист',
    slots: {
      name: { type: 'name', required: true },
      thickness: { type: 'number', required: true },
      width: { type: 'number', required: true },
      bends: { type: 'bends', required: true },
      k: { type: 'number', dflt: 0.44 },
    },
  },
});

const MATES = Object.freeze({
  kind: { type: 'enum', values: ['coaxial', 'coincident', 'parallel', 'perpendicular', 'angle', 'gear_ratio'], required: true },
  a: { type: 'ref', required: true },
  b: { type: 'ref', required: true },
  offset: { type: 'number', dflt: 0 },
  angle: { type: 'number', dflt: 0 },
  ratio: { type: 'number', dflt: 0 },
  center: { type: 'number', dflt: 0 },
});

const DATUMS = Object.freeze({
  name: { type: 'name', required: true },
  kind: { type: 'enum', values: ['plane', 'axis', 'point'], dflt: 'plane' },
  at: { type: 'vec3', dflt: [0, 0, 0] },
  normal: { type: 'vec3', dflt: [0, 0, 1] },
});

function parseSlot(slot, raw) {
  switch (slot.type) {
    case 'name': return raw ? raw : null;
    case 'enum': { const v = String(raw).toLowerCase(); return slot.values.includes(v) ? v : null; }
    case 'number': { const v = num(raw); return Number.isFinite(v) ? v : null; }
    case 'int': { const v = num(raw); return Number.isInteger(v) ? v : null; }
    case 'vec2': return vec(raw, 2);
    case 'vec3': return vec(raw, 3);
    case 'vec3list': return vecList(raw, 3);
    case 'pairs': return pairs(raw);
    case 'chamfer': return chamfer(raw);
    case 'keys': return keys(raw);
    case 'threads': return threads(raw);
    case 'grooves': return grooves(raw);
    case 'bores': return bores(raw);
    case 'members': return members(raw);
    case 'bends': return bends(raw);
    case 'ref': return /^[^.\s]+\.[^.\s]+$/.test(String(raw)) ? String(raw) : null;
    default: return raw;
  }
}

function formatValue(type, v) {
  switch (type) {
    case 'name': return String(v).replace(/\s+/g, '_');
    case 'enum': return String(v);
    case 'number': return fmt(v);
    case 'int': return String(v);
    case 'vec2': case 'vec3': return v.map(fmt).join(',');
    case 'vec3list': return v.map((p) => p.map(fmt).join(',')).join(';');
    case 'pairs': return v.map(([a, b]) => `${fmt(a)}:${fmt(b)}`).join(';');
    case 'chamfer': return `${fmt(v.size)}x${fmt(v.angle)}`;
    case 'keys': return v.map((k) => `${k.step}:${fmt(k.w)}x${fmt(k.h)}x${fmt(k.l)}`).join(';');
    case 'threads': return v.map((t) => `${t.step}:${t.thread}`).join(';');
    case 'grooves': return v.map((g) => `${g.step}:${fmt(g.w)}x${fmt(g.d)}`).join(';');
    case 'bores': return v.map((b) => `${b.axis}:${b.at.map(fmt).join(',')}:${fmt(b.d)}`).join(';');
    case 'members': return v.map((m) => `${m.a}-${m.b}:${m.profile}`).join(';');
    case 'bends': return v.map((b) => `${fmt(b.angle)}:${fmt(b.radius)}:${fmt(b.length)}`).join(';');
    case 'ref': return String(v);
    default: return String(v);
  }
}

/** Строка → части «вид» и «параметр=значение» (пробел внутри значения не рвёт пару). */
function splitLine(line) {
  return String(line ?? '').trim().split(/\s+(?=[A-Za-z_][A-Za-z0-9_]*=)/).filter(Boolean);
}

function parseSlots(tokens, schema, title) {
  const errors = [];
  const params = {};
  for (const [key, slot] of Object.entries(schema)) if (slot.dflt !== undefined) params[key] = clone(slot.dflt);
  for (const tok of tokens) {
    const eq = tok.indexOf('=');
    if (eq < 0) { errors.push({ message: `«${tok}»: нужен вид параметр=значение` }); continue; }
    const key = tok.slice(0, eq), raw = tok.slice(eq + 1);
    const slot = schema[key];
    if (!slot) { errors.push({ message: `у «${title}» нет параметра «${key}»` }); continue; }
    const v = parseSlot(slot, raw);
    if (v === null) { errors.push({ message: `«${key}=${raw}»: значение не подходит (${slot.type})` }); continue; }
    params[key] = v;
  }
  for (const [key, slot] of Object.entries(schema)) {
    if (slot.required && (params[key] === undefined || params[key] === null)) errors.push({ message: `«${title}»: не хватает «${key}»` });
  }
  return { params, errors };
}

/** Одна строка RCL-2 → { element, errors }. */
export function parseElement(line) {
  const tokens = splitLine(line);
  const kind = tokens.shift();
  const def = ELEMENTS[kind];
  if (!def) return { element: null, errors: [{ message: `неизвестный элемент «${kind}»` }] };
  const { params, errors } = parseSlots(tokens, def.slots, kind);
  if (errors.length) return { element: null, errors };
  const element = { kind, name: params.name, params, raw: String(line).trim() };
  element.ports = elementPorts(element);
  return { element, errors: [] };
}

/** Одна строка сопряжения → { mate, errors }. */
export function parseMate(line) {
  const tokens = splitLine(line);
  tokens.shift();
  const { params, errors } = parseSlots(tokens, MATES, 'mate');
  if (errors.length) return { mate: null, errors };
  return { mate: { kind: params.kind, a: params.a, b: params.b, offset: params.offset, angle: params.angle, ratio: params.ratio, center: params.center, raw: String(line).trim() }, errors: [] };
}

/** Одна строка базы → { datum, errors }. */
export function parseDatum(line) {
  const tokens = splitLine(line);
  tokens.shift();
  const { params, errors } = parseSlots(tokens, DATUMS, 'datum');
  if (errors.length) return { datum: null, errors };
  return { datum: { name: params.name, kind: params.kind, at: params.at, normal: params.normal, raw: String(line).trim() }, errors: [] };
}

/** Текст RCL-2 → { elements, mates, datums, errors }. Строки — по одной; «;» внутри значений не разделяет. */
export function parseRcl2(text) {
  const elements = [], mates = [], datums = [], errors = [];
  const lines = String(text ?? '').split(/\n/).map((l) => l.trim()).filter((l) => l && !l.startsWith('#'));
  lines.forEach((line, i) => {
    const head = line.split(/\s+/)[0];
    let r;
    if (head === 'mate') r = parseMate(line);
    else if (head === 'datum') r = parseDatum(line);
    else r = parseElement(line);
    for (const e of r.errors) errors.push({ line: i + 1, message: e.message });
    if (r.element) elements.push(r.element);
    if (r.mate) mates.push(r.mate);
    if (r.datum) datums.push(r.datum);
  });
  return { elements, mates, datums, errors };
}

/** Описание → строка RCL-2 (значения по умолчанию не пишутся). */
export function formatElement(el) {
  const def = ELEMENTS[el?.kind];
  if (!def) return '';
  const parts = [el.kind];
  for (const [key, slot] of Object.entries(def.slots)) {
    const v = el.params?.[key];
    if (v === undefined || v === null) continue;
    if (slot.dflt !== undefined && JSON.stringify(v) === JSON.stringify(slot.dflt)) continue;
    parts.push(`${key}=${formatValue(slot.type, v)}`);
  }
  return parts.join(' ');
}

/** Смысловые проверки детали (типизатор): размеры положительны, ступени и пазы существуют. */
export function validateElement(el) {
  const errors = [], warnings = [];
  const p = el?.params ?? {};
  const positive = (v, name) => { if (!(Number(v) > 0)) errors.push({ message: `«${name}» должно быть больше нуля` }); };
  if (el?.kind === 'stepped_shaft') {
    if (!Array.isArray(p.steps) || !p.steps.length) errors.push({ message: 'у вала нет ступеней' });
    for (const [d, L] of p.steps ?? []) { positive(d, 'диаметр ступени'); positive(L, 'длина ступени'); }
    for (const k of p.keys ?? []) if (!p.steps?.[k.step - 1]) errors.push({ message: `паз на несуществующей ступени ${k.step}` });
    for (const t of p.threads ?? []) if (!p.steps?.[t.step - 1]) errors.push({ message: `резьба на несуществующей ступени ${t.step}` });
    for (const g of p.grooves ?? []) if (!p.steps?.[g.step - 1]) errors.push({ message: `канавка на несуществующей ступени ${g.step}` });
  } else if (el?.kind === 'shell_housing') {
    for (const v of p.inner ?? []) positive(v, 'внутренний размер');
    positive(p.wall, 'толщина стенки');
    for (const b of p.bores ?? []) positive(b.d, 'диаметр расточки');
  } else if (el?.kind === 'gear_wheel') {
    positive(p.module, 'модуль'); positive(p.teeth, 'число зубьев'); positive(p.width, 'ширина'); positive(p.bore, 'отверстие');
    if (p.bore >= p.module * p.teeth) errors.push({ message: 'отверстие не меньше делительной окружности' });
  } else if (el?.kind === 'pulley') {
    positive(p.d, 'диаметр'); positive(p.width, 'ширина'); positive(p.bore, 'отверстие');
    if (p.bore >= p.d) errors.push({ message: 'отверстие не меньше диаметра шкива' });
  } else if (el?.kind === 'flange_joint') {
    positive(p.dn, 'проход'); positive(p.d, 'наружный диаметр'); positive(p.thickness, 'толщина');
    if (p.d <= p.dn) errors.push({ message: 'наружный диаметр должен быть больше прохода' });
  } else if (el?.kind === 'frame_weldment') {
    for (const m of p.members ?? []) {
      if (!p.nodes?.[m.a - 1] || !p.nodes?.[m.b - 1]) errors.push({ message: `стержень ${m.a}-${m.b} ссылается на несуществующий узел` });
      if (m.a === m.b) errors.push({ message: `стержень ${m.a}-${m.b} замкнут сам на себя` });
    }
  } else if (el?.kind === 'bent_sheet') {
    positive(p.thickness, 'толщина'); positive(p.width, 'ширина');
    for (const b of p.bends ?? []) {
      positive(b.radius, 'радиус гиба');
      if (b.radius < p.thickness) warnings.push({ message: `радиус гиба ${b.radius} меньше толщины ${p.thickness}` });
    }
  }
  return { ok: errors.length === 0, errors, warnings };
}

// ── порты деталей ─────────────────────────────────────────
const radialOf = (axis) => (Math.abs(axis[2]) < 0.9 ? [0, 0, 1] : [0, 1, 0]);

function shaftPorts(p) {
  const axis = AXES[p.axis] ?? AXES.x;
  const at = p.at ?? [0, 0, 0];
  const ports = [];
  let s = 0;
  (p.steps ?? []).forEach(([d, L], i) => {
    ports.push({ name: `step_${i + 1}_cyl`, kind: 'cylinder', selector: { kind: 'cylinder', axis, radius: d / 2, center: add(at, mul(axis, s + L / 2)) } });
    s += L;
  });
  const total = s;
  s = 0;
  for (let i = 0; i < (p.steps ?? []).length - 1; i += 1) {
    s += p.steps[i][1];
    const d1 = p.steps[i][0], d2 = p.steps[i + 1][0];
    const n = d1 > d2 ? axis : mul(axis, -1);
    ports.push({ name: `shoulder_${i + 1}_${i + 2}`, kind: 'plane', selector: { kind: 'plane', normal: n, center: add(at, mul(axis, s)) } });
  }
  ports.push({ name: 'end_1', kind: 'plane', selector: { kind: 'plane', normal: mul(axis, -1), center: at } });
  ports.push({ name: 'end_2', kind: 'plane', selector: { kind: 'plane', normal: axis, center: add(at, mul(axis, total)) } });
  (p.grooves ?? []).forEach((g, i) => {
    const step = p.steps?.[g.step - 1];
    if (!step) return;
    const gs = (p.grooves ?? []).filter((x) => x.step === g.step);
    const s0 = p.steps.slice(0, g.step - 1).reduce((a, [, L]) => a + L, 0);
    const zc = s0 + (step[1] * (gs.indexOf(g) + 0.5)) / gs.length;
    const r = Math.max(step[0] / 2 - g.d, 0.01);
    ports.push({ name: `groove_${i + 1}`, kind: 'cylinder', selector: { kind: 'cylinder', axis, radius: r, center: add(at, mul(axis, zc)) } });
  });
  for (const k of p.keys ?? []) {
    const step = p.steps?.[k.step - 1];
    if (!step) continue;
    const s0 = p.steps.slice(0, k.step - 1).reduce((a, [, L]) => a + L, 0);
    const c = add(at, mul(axis, s0 + step[1] / 2)); // паз по середине своей ступени (как его режет machinery-solids)
    const radial = radialOf(axis);
    const t1 = k.h * 0.6;
    ports.push({ name: `key_${k.step}`, kind: 'plane', selector: { kind: 'plane', normal: radial, center: add(c, mul(radial, step[0] / 2 - t1)) } });
  }
  return ports;
}

function housingPorts(p) {
  const [ix, iy, iz] = p.inner ?? [0, 0, 0];
  const w = p.wall ?? 0;
  const ports = [
    { name: 'mount_base', kind: 'plane', selector: { kind: 'plane', normal: [0, 0, -1], center: [0, 0, 0] } },
    { name: 'split_face', kind: 'plane', selector: { kind: 'plane', normal: [0, 0, 1], center: [0, 0, iz + w] } },
    { name: 'cavity_bottom', kind: 'plane', selector: { kind: 'plane', normal: [0, 0, 1], center: [0, 0, w] } },
    { name: 'cavity_left', kind: 'plane', selector: { kind: 'plane', normal: [-1, 0, 0], center: [-ix / 2, 0, iz / 2] } },
    { name: 'cavity_right', kind: 'plane', selector: { kind: 'plane', normal: [1, 0, 0], center: [ix / 2, 0, iz / 2] } },
    { name: 'cavity_front', kind: 'plane', selector: { kind: 'plane', normal: [0, -1, 0], center: [0, -iy / 2, iz / 2] } },
    { name: 'cavity_back', kind: 'plane', selector: { kind: 'plane', normal: [0, 1, 0], center: [0, iy / 2, iz / 2] } },
  ];
  (p.bores ?? []).forEach((b, i) => {
    ports.push({ name: `bore_${i + 1}`, kind: 'cylinder', selector: { kind: 'cylinder', axis: AXES[b.axis] ?? AXES.z, radius: b.d / 2, center: b.at } });
  });
  return ports;
}

function gearPorts(p) {
  const pitchD = (p.module ?? 0) * (p.teeth ?? 0);
  const w = p.width ?? 0;
  const ports = [
    { name: 'bore', kind: 'cylinder', selector: { kind: 'cylinder', axis: [0, 0, 1], radius: (p.bore ?? 0) / 2, center: [0, 0, w / 2] } },
    { name: 'pitch_cyl', kind: 'cylinder', selector: { kind: 'cylinder', axis: [0, 0, 1], radius: pitchD / 2, center: [0, 0, w / 2] } },
    { name: 'face_1', kind: 'plane', selector: { kind: 'plane', normal: [0, 0, -1], center: [0, 0, 0] } },
    { name: 'face_2', kind: 'plane', selector: { kind: 'plane', normal: [0, 0, 1], center: [0, 0, w] } },
  ];
  if (p.key) {
    const t2 = p.key[1] * 0.4;
    ports.push({ name: 'keyway', kind: 'plane', selector: { kind: 'plane', normal: [0, 1, 0], center: [0, (p.bore ?? 0) / 2 + t2, w / 2] } });
  }
  return ports;
}

function pulleyPorts(p) {
  const w = p.width ?? 0;
  const ports = [
    { name: 'bore', kind: 'cylinder', selector: { kind: 'cylinder', axis: [0, 0, 1], radius: (p.bore ?? 0) / 2, center: [0, 0, w / 2] } },
    { name: 'rim', kind: 'cylinder', selector: { kind: 'cylinder', axis: [0, 0, 1], radius: (p.d ?? 0) / 2, center: [0, 0, w / 2] } },
    { name: 'face_1', kind: 'plane', selector: { kind: 'plane', normal: [0, 0, -1], center: [0, 0, 0] } },
    { name: 'face_2', kind: 'plane', selector: { kind: 'plane', normal: [0, 0, 1], center: [0, 0, w] } },
  ];
  const n = p.grooves ?? 0;
  for (let i = 0; i < n; i += 1) {
    const z = n === 1 ? w / 2 : (w * (i + 0.5)) / n;
    ports.push({ name: `groove_${i + 1}`, kind: 'cylinder', selector: { kind: 'cylinder', axis: [0, 0, 1], radius: Math.max((p.d ?? 0) / 2 - (p.groove?.[1] ?? 0), 0.01), center: [0, 0, z] } });
  }
  return ports;
}

function flangePorts(p) {
  const t = p.thickness ?? 0;
  const ports = [
    { name: 'seal_face', kind: 'plane', selector: { kind: 'plane', normal: [0, 0, 1], center: [0, 0, t] } },
    { name: 'back_face', kind: 'plane', selector: { kind: 'plane', normal: [0, 0, -1], center: [0, 0, 0] } },
    { name: 'bore', kind: 'cylinder', selector: { kind: 'cylinder', axis: [0, 0, 1], radius: (p.dn ?? 0) / 2, center: [0, 0, t / 2] } },
  ];
  const pcd = p.pcd ?? ((p.d ?? 0) + (p.dn ?? 0)) / 2;
  for (let i = 0; i < (p.bolts ?? 0); i += 1) {
    const a = (2 * Math.PI * i) / p.bolts;
    ports.push({ name: `bolt_hole_${i + 1}`, kind: 'cylinder', selector: { kind: 'cylinder', axis: [0, 0, 1], radius: (p.bolt_d ?? 0) / 2, center: [Math.cos(a) * pcd / 2, Math.sin(a) * pcd / 2, t / 2] } });
  }
  if (p.spigot) ports.push({ name: 'spigot', kind: 'cylinder', selector: { kind: 'cylinder', axis: [0, 0, 1], radius: p.spigot[0] / 2, center: [0, 0, t + p.spigot[1] / 2] } });
  return ports;
}

function framePorts(p) {
  const ports = [];
  (p.nodes ?? []).forEach((n, i) => ports.push({ name: `node_${i + 1}`, kind: 'point', selector: { kind: 'point', center: n } }));
  (p.members ?? []).forEach((m, i) => {
    const a = p.nodes?.[m.a - 1], b = p.nodes?.[m.b - 1];
    if (!a || !b) return;
    ports.push({ name: `member_${i + 1}`, kind: 'axis', selector: { kind: 'axis', center: [(a[0] + b[0]) / 2, (a[1] + b[1]) / 2, (a[2] + b[2]) / 2], axis: norm(sub(b, a)) } });
  });
  return ports;
}

function sheetPorts(p) {
  return (p.bends ?? []).map((b, i) => ({ name: `bend_${i + 1}`, kind: 'cylinder', selector: { kind: 'cylinder', axis: [0, 1, 0], radius: b.radius, center: [0, 0, 0] } }));
}

/** Именованные порты детали: [{ name, kind, selector }]. */
export function elementPorts(el) {
  const p = el?.params ?? {};
  switch (el?.kind) {
    case 'stepped_shaft': return shaftPorts(p);
    case 'shell_housing': return housingPorts(p);
    case 'gear_wheel': return gearPorts(p);
    case 'pulley': return pulleyPorts(p);
    case 'flange_joint': return flangePorts(p);
    case 'frame_weldment': return framePorts(p);
    case 'bent_sheet': return sheetPorts(p);
    default: return [];
  }
}

/** Имена портов детали. */
export const portNames = (el) => elementPorts(el).map((p) => p.name);

/** Ступенчатый вал → профиль вращения [[r, z], …] (мм) и длина. */
export function shaftProfile(el) {
  const steps = el?.params?.steps ?? [];
  const pts = [[0, 0]];
  let z = 0;
  for (const [d, L] of steps) {
    const r = d / 2;
    pts.push([r, z]);
    z += L;
    pts.push([r, z]);
  }
  pts.push([0, z]);
  pts.push([0, 0]);
  return { profile: pts, length: z };
}

// ── грани B-Rep и разметка портов ─────────────────────────
const toMm = (p) => [p.x * 1000, p.y * 1000, p.z * 1000];

/** Грань B-Rep → { kind, center, normal | axis, radius } в мм (метры ядра × 1000). */
export function faceGeometry(model, faceId) {
  const f = model?.faces?.get(faceId);
  const s = f?.surface;
  if (!f || !s) return null;
  let pts;
  try { pts = model.loopPoints(f.outerLoop).map(toMm); } catch { return null; }
  if (pts.length < 3) return null;
  const center = pts.reduce((a, p) => [a[0] + p[0] / pts.length, a[1] + p[1] / pts.length, a[2] + p[2] / pts.length], [0, 0, 0]);
  if (s.kind === 'plane') {
    const n = newellNormal(model.loopPoints(f.outerLoop));
    if (!n || !(n.length() > 1e-12)) return null;
    return { kind: 'plane', center, normal: norm([n.x, n.y, n.z]) };
  }
  if (s.kind === 'cylinder') {
    const o = [s.origin.x * 1000, s.origin.y * 1000, s.origin.z * 1000];
    const a = norm([s.axis.x, s.axis.y, s.axis.z]);
    const t = dot(sub(center, o), a);
    return { kind: 'cylinder', center: add(o, mul(a, t)), axis: a, radius: Number(s.radius) * 1000 };
  }
  return { kind: s.kind, center };
}

const DEFAULT_TOL = Object.freeze({ angle: (2 * Math.PI) / 180, dist: 1.5, radius: 0.75 });

/** Насколько грань подходит под селектор порта: число (меньше — лучше) или Infinity. */
export function matchFace(g, sel, tol = DEFAULT_TOL) {
  if (!g || !sel) return Infinity;
  const cosA = Math.cos(tol.angle);
  if (sel.kind === 'plane') {
    if (g.kind !== 'plane') return Infinity;
    const d = Math.abs(dot(g.normal, sel.normal));
    if (d < cosA) return Infinity;
    const dist = Math.abs(dot(sub(g.center, sel.center), sel.normal));
    return dist <= tol.dist ? dist + (1 - d) * 100 : Infinity;
  }
  if (sel.kind === 'cylinder') {
    if (g.kind !== 'cylinder') return Infinity;
    const d = Math.abs(dot(g.axis, sel.axis));
    if (d < cosA) return Infinity;
    const dr = Math.abs(g.radius - sel.radius);
    if (dr > tol.radius) return Infinity;
    const delta = sub(g.center, sel.center);
    const along = dot(delta, sel.axis);
    const perp = sub(delta, mul(sel.axis, along));
    const dist = len(perp);
    return dist <= tol.dist ? dr + dist + (1 - d) * 100 : Infinity;
  }
  if (sel.kind === 'point') {
    if (g.kind !== 'point') return Infinity;
    const dist = len(sub(g.center, sel.center));
    return dist <= tol.dist ? dist : Infinity;
  }
  if (sel.kind === 'axis') {
    if (g.kind !== 'axis') return Infinity;
    const d = Math.abs(dot(g.axis, sel.axis));
    if (d < cosA) return Infinity;
    const delta = sub(g.center, sel.center);
    const along = dot(delta, sel.axis);
    const perp = sub(delta, mul(sel.axis, along));
    const dist = len(perp);
    return dist <= tol.dist ? dist : Infinity;
  }
  return Infinity;
}

function solidFaceIds(model, solidId) {
  const solid = model?.solids?.get(solidId);
  if (!solid) return [];
  const ids = [];
  for (const sh of solid.shells ?? []) for (const fid of model.shells.get(sh)?.faces ?? []) ids.push(fid);
  return ids;
}

/**
 * Разметить грани тела портами: face.metadata.portTag = имя, face.metadata.port = { name, kind };
 * solid.metadata.ports = { имя: faceId }. → { ok, tagged, missed }.
 */
export function tagFaces(model, solidId, ports, { tol = DEFAULT_TOL, overwrite = false } = {}) {
  const solid = model?.solids?.get(solidId);
  if (!solid) return { ok: false, error: 'нет тела', tagged: {}, missed: [] };
  const faceIds = solidFaceIds(model, solidId);
  const geoms = new Map(faceIds.map((fid) => [fid, faceGeometry(model, fid)]));
  const tagged = {}, missed = [];
  for (const port of ports ?? []) {
    if (!port?.selector || !['plane', 'cylinder'].includes(port.selector.kind)) { missed.push(port?.name); continue; }
    const matches = [];
    for (const fid of faceIds) {
      const score = matchFace(geoms.get(fid), port.selector, tol);
      if (score < Infinity) matches.push([fid, score]);
    }
    if (!matches.length) { missed.push(port.name); continue; }
    matches.sort((a, b) => a[1] - b[1]);
    for (const [fid] of matches) {
      const face = model.faces.get(fid);
      if (!face) continue;
      if (overwrite || !face.metadata.portTag) {
        face.metadata.portTag = port.name;
        face.metadata.port = { name: port.name, kind: port.kind };
      }
    }
    tagged[port.name] = matches[0][0];
  }
  solid.metadata = { ...(solid.metadata ?? {}), ports: { ...(solid.metadata?.ports ?? {}), ...tagged } };
  return { ok: true, tagged, missed };
}

/** Разметить грани тела портами разобранной детали. */
export function tagElementFaces(model, solidId, el, opts) {
  return tagFaces(model, solidId, elementPorts(el), opts);
}

/** Грань по имени порта (сначала metadata.ports, затем metadata.portTag) или по геометрическому селектору. */
export function findFaceByPort(model, solidId, portSpec, { tol = DEFAULT_TOL } = {}) {
  const solid = model?.solids?.get(solidId);
  if (!solid) return null;
  if (typeof portSpec === 'string') {
    const byMeta = solid.metadata?.ports?.[portSpec];
    if (byMeta && model.faces.has(byMeta)) return byMeta;
    for (const fid of solidFaceIds(model, solidId)) if (model.faces.get(fid)?.metadata?.portTag === portSpec) return fid;
    return null;
  }
  if (portSpec?.name) return findFaceByPort(model, solidId, portSpec.name, { tol });
  const sel = portSpec?.selector ?? portSpec;
  if (!sel?.kind) return null;
  let best = null, bestScore = Infinity;
  for (const fid of solidFaceIds(model, solidId)) {
    const score = matchFace(faceGeometry(model, fid), sel, tol);
    if (score < bestScore) { bestScore = score; best = fid; }
  }
  return best;
}

const keyOf = (s) => String(s ?? '').toLowerCase().replace(/ё/g, 'е').replace(/_/g, ' ').trim();

/** Ссылка сборки «деталь.порт» → грань тела из списка bodies ([{ name, solid | id }]). */
export function resolvePortRef(model, bodies, ref) {
  const s = String(ref ?? '');
  const dot = s.lastIndexOf('.');
  if (dot < 0) return null;
  const part = s.slice(0, dot), port = s.slice(dot + 1);
  const body = (bodies ?? []).find((b) => keyOf(b.name) === keyOf(part) || keyOf(b.id) === keyOf(part));
  if (!body) return null;
  return findFaceByPort(model, body.solid ?? body.id, port);
}

export { ELEMENTS, MATES, DATUMS, DEFAULT_TOL };
