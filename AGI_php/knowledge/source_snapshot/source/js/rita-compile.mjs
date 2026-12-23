/**
 * Рита — перевод команд RCL в операции ядра B-Rep. Всё вычисление — здесь, у программы; модель только выбирает,
 * что строить: точки на грани — по габариту тела, расстановка отверстий (по углам, по окружности, сеткой, рядом),
 * рёбра для скругления — по габариту, ссылка на тело — на его текущее состояние (после отверстий, объединений…).
 *
 *   compileCommands(commands, { kb, bodies, operations }) →
 *     { operations — новые операции ядра (с подписями note), edits — правки готовых операций ({ id, parameters }),
 *       remove — id операций тел к удалению, ui — команды интерфейса, scene — { names, appearance } для таблицы сцены,
 *       steps — [{ index, cmd, ops: [id], note }] (какая команда — какие операции), errors — [{ index, cmd, message }],
 *       bodies — тела после плана }
 *   bodies — тела модели как в запросе ИИ: [{ id (операция, создавшая тело), name, last (операция текущего состояния),
 *   box: [[x0, y0, z0], [x1, y1, z1]] }]; operations — операции документа (для правки размеров и уникальных id).
 *
 * Ошибка одной команды не роняет остальные: она в errors, команда пропускается. Без DOM — тесты на настоящем ядре.
 */
import { resolveLibrary, libraryApi } from './rita-library.mjs';
import { stem } from './rita-text.mjs';
import { loftSections } from './rita-forms.mjs';
import { coarseThread } from '../../assets/js/cad/cad-thread3d.mjs';
import { mateMove, mateRecord } from '../../assets/js/cad/cad-assemble.mjs';
import { checkMateFrames, solveMateFrames, createMoveFromPose, rodrigues, transformFrame, identityPose, analyzeAssembly, mateGraph, generateAssemblyMoves } from '../../assets/js/cad/assembly/cad-assembly-mates.mjs';
import { auditClashClearance } from '../../assets/js/cad/assembly/cad-clash-clearance.mjs';
import { auditDisassemblyAccess } from '../../assets/js/cad/assembly/cad-disassembly-access.mjs';
import { checkFov } from '../../assets/js/cad/assembly/cad-fov-check.mjs';
import { buildSpatialOverlay } from '../../assets/js/cad/cad-spatial-overlay.mjs';
import { runKinematicsBench } from '../../assets/js/cad/cad-kinematics-sweep.mjs';

/** Проверка готовой сборки ядром: пересечения объёмов, зазоры и проворот звеньев (f4-3-2). */
export function auditAssembly(operations, options = {}) {
  return auditClashClearance(operations, options);
}

/** Кинематический стенд проворота механизмов φ = 0…360° (LabKinematics, f8-4-2). */
export function sweepMechanismKinematics(spec, options = {}) {
  return runKinematicsBench({ ...spec, ...options });
}

const TR = { а: 'a', б: 'b', в: 'v', г: 'g', д: 'd', е: 'e', ё: 'e', ж: 'zh', з: 'z', и: 'i', й: 'y', к: 'k', л: 'l', м: 'm', н: 'n', о: 'o', п: 'p',
  р: 'r', с: 's', т: 't', у: 'u', ф: 'f', х: 'h', ц: 'c', ч: 'ch', ш: 'sh', щ: 'sch', ъ: '', ы: 'y', ь: '', э: 'e', ю: 'yu', я: 'ya' };
const translit = (s) => [...String(s).toLowerCase()].map((c) => TR[c] ?? (/[a-z0-9]/.test(c) ? c : '_')).join('').replace(/_+/g, '_').replace(/^_|_$/g, '') || 'body';
const keyOf = (s) => String(s ?? '').toLowerCase().replace(/ё/g, 'е').replace(/_/g, ' ').trim();
const r3 = (x) => Math.round(x * 1000) / 1000;
const fmt = (x) => String(r3(x));
const ref = (b) => ({ $from: b.op, field: b.field, index: b.index ?? 0 });

/** Грани по направлению: нормаль, ось нормали, сторона габарита, оси (u, v) на грани. */
/**
 * Полоса толщиной t вокруг ломаной (сечение гнутого листа по средней линии): смещения на ±t/2 со стыками «в ус»,
 * обход — туда по одной стороне, обратно по другой.
 */
export function stripOf(line, t) {
  const h = t / 2;
  const side = (s) => line.map((p, i) => {
    const nrm = (a, b) => { const dx = b[0] - a[0], dy = b[1] - a[1], l = Math.hypot(dx, dy) || 1; return [-dy / l, dx / l]; };
    const n1 = i > 0 ? nrm(line[i - 1], p) : null, n2 = i < line.length - 1 ? nrm(p, line[i + 1]) : null;
    let n = n1 && n2 ? [n1[0] + n2[0], n1[1] + n2[1]] : (n1 ?? n2);
    const l = Math.hypot(n[0], n[1]) || 1; n = [n[0] / l, n[1] / l];
    const k = n1 && n2 ? 1 / Math.max(0.2, n[0] * n2[0] + n[1] * n2[1]) : 1; // стык «в ус»: длина смещения 1/cos(φ/2)
    return [p[0] + s * h * k * n[0], p[1] + s * h * k * n[1]];
  });
  return [...side(1), ...side(-1).reverse()];
}

export const FACES = Object.freeze({
  top: { n: [0, 0, 1], ax: 2, side: 1, u: 0, v: 1, title: 'верх' },
  bottom: { n: [0, 0, -1], ax: 2, side: 0, u: 0, v: 1, title: 'низ' },
  front: { n: [0, -1, 0], ax: 1, side: 0, u: 0, v: 2, title: 'перед' },
  back: { n: [0, 1, 0], ax: 1, side: 1, u: 0, v: 2, title: 'зад' },
  left: { n: [-1, 0, 0], ax: 0, side: 0, u: 1, v: 2, title: 'лево' },
  right: { n: [1, 0, 0], ax: 0, side: 1, u: 1, v: 2, title: 'право' },
});
const AXES = { x: [1, 0, 0], y: [0, 1, 0], z: [0, 0, 1] };
const SHELL_OPEN = { top: '+Z', bottom: '-Z', front: '-Y', back: '+Y', left: '-X', right: '+X', none: 'none' };

/** Рамка эскиза ядра для плоскости (как placementFrame в src/brep/features/features.js). */
function frame(n) {
  const ref0 = Math.abs(n[2]) < 0.9 ? [0, 0, 1] : [0, 1, 0];
  const cross = (a, b) => [a[1] * b[2] - a[2] * b[1], a[2] * b[0] - a[0] * b[2], a[0] * b[1] - a[1] * b[0]];
  const norm = (a) => { const l = Math.hypot(...a); return a.map((x) => x / l); };
  const u = norm(cross(ref0, n));
  return { u, v: norm(cross(n, u)) };
}
const dot = (a, b) => a[0] * b[0] + a[1] * b[1] + a[2] * b[2];

/** Габарит после поворота вокруг оси через центр (по восьми углам). */
function rotateBox(box, axis, deg, c) {
  const a = (deg * Math.PI) / 180, cos = Math.cos(a), sin = Math.sin(a);
  const [i, j] = axis === 'x' ? [1, 2] : axis === 'y' ? [2, 0] : [0, 1];
  const pts = [];
  for (const x of [box[0][0], box[1][0]]) for (const y of [box[0][1], box[1][1]]) for (const z of [box[0][2], box[1][2]]) {
    const p = [x, y, z], q = [...p];
    q[i] = c[i] + (p[i] - c[i]) * cos - (p[j] - c[j]) * sin;
    q[j] = c[j] + (p[i] - c[i]) * sin + (p[j] - c[j]) * cos;
    pts.push(q);
  }
  return [[0, 1, 2].map((k) => Math.min(...pts.map((p) => p[k]))), [0, 1, 2].map((k) => Math.max(...pts.map((p) => p[k])))];
}
/** Габарит после положения { t, w } (x' = t + R(w)·x) — по восьми углам бруса. */
function poseBox(box, pose) {
  const R = rodrigues(pose.w);
  const pts = [];
  for (const x of [box[0][0], box[1][0]]) for (const y of [box[0][1], box[1][1]]) for (const z of [box[0][2], box[1][2]]) {
    const p = [x, y, z];
    pts.push([0, 1, 2].map((k) => r3(pose.t[k] + R[k][0] * p[0] + R[k][1] * p[1] + R[k][2] * p[2])));
  }
  return [[0, 1, 2].map((k) => Math.min(...pts.map((p) => p[k]))), [0, 1, 2].map((k) => Math.max(...pts.map((p) => p[k])))];
}
const centerOf = (box) => [0, 1, 2].map((k) => (box[0][k] + box[1][k]) / 2);
const sizeOf = (box) => [0, 1, 2].map((k) => box[1][k] - box[0][k]);
/** Габарит после масштаба относительно начала координат (как createScale без center). */
function scaleBox(box, factors) {
  return [0, 1].map((c) => [0, 1, 2].map((k) => r3(box[c][k] * factors[k])));
}

/**
 * Порядок постройки: скругление и фаска тела — раньше его отверстий и карманов из этого же плана (как строит инженер:
 * иначе радиус упирается в отверстие у ребра). Итоговая геометрия та же. → индексы команд в порядке постройки.
 */
export function finishOrder(commands) {
  const order = commands.map((_, i) => i);
  let last = null;
  const bodyOf = (c) => { const b = c.args?.body ?? (['box', 'cylinder', 'tube', 'sphere', 'cone', 'shaft', 'loft', 'torus', 'prism', 'shell'].includes(c.cmd) ? c.args?.name ?? `#${commands.indexOf(c)}` : null) ?? last; last = b; return b; };
  const target = commands.map((c) => bodyOf(c));
  for (let i = 0; i < commands.length; i++) {
    if (!['fillet', 'chamfer'].includes(commands[i].cmd)) continue;
    const pos = order.indexOf(i);
    const first = order.findIndex((j) => j !== i && ['hole', 'holes', 'pocket'].includes(commands[j].cmd) && target[j] === target[i] && order.indexOf(j) < pos);
    if (first >= 0) { order.splice(pos, 1); order.splice(first, 0, i); }
  }
  return order;
}

export function compileCommands(commands, { kb, bodies = [], operations = [], spatialAudit = null, kinematics = null } = {}) {
  const out = { operations: [], edits: [], remove: [], ui: [], scene: { names: {}, appearance: {}, components: [], joints: [], links: [] }, steps: [], errors: [], bodies: [] };
  const taken = new Set([...operations.map((o) => o.id), ...bodies.flatMap((b) => [b.id, b.last])].filter(Boolean));
  const newId = (base) => { let id = translit(base).slice(0, 24); if (/^\d/.test(id)) id = `b_${id}`; let k = 2, x = id; while (taken.has(x)) x = `${id}_${k++}`; taken.add(x); return x; };
  const opsById = new Map(operations.map((o) => [o.id, o]));
  const sketches = new Map(); // имя RCL → createSketch из этого плана или документа
  let lastSketch = null;
  const sceneNotes = new Map();
  // Сборка (f4-2-3): мировые рамки всех сопряжений в текущем положении тел — для разбора степеней свободы (DOF)
  // и минимального конфликта переопределения после компиляции. Тела считаются неподвижными, поэтому рамки хранятся
  // в мировых координатах и сдвигаются вместе с телом при его следующем ходе (transformFrame).
  const assemblyMates = [];
  const shiftAssemblyFrames = (bodyId, delta) => {
    for (const rec of assemblyMates) {
      if (rec.bodyA === bodyId) rec.a = transformFrame(rec.a, delta);
      if (rec.bodyB === bodyId) rec.b = transformFrame(rec.b, delta);
    }
  };
  const fieldOf = (opName) => (/^create(Hole|HolePattern|Cut|Combine|Fillet|Chamfer|Shell|Move)$/.test(opName ?? '') ? 'solids' : 'entities');
  // Тела: ключ (имя) → { key, name, id (корень), op, field, index, box, kind, axis, r, isNew }
  const reg = [];
  for (const b of bodies) {
    if (!b?.id || !Array.isArray(b.box)) continue;
    const last = b.last ?? b.id;
    const op = opsById.get(last);
    const root = opsById.get(b.id);
    reg.push({ key: keyOf(b.name ?? b.id), name: b.name ?? b.id, id: b.id, op: last, field: op ? fieldOf(op.operation) : 'entities', index: 0, box: b.box.map((p) => [...p]),
      kind: root?.operation === 'createCylinder' ? 'cyl' : root?.operation === 'createBox' ? 'box' : 'body', axis: 'z', r: root?.parameters?.radius ?? null, isNew: false });
  }
  let last = reg.at(-1) ?? null;
  const KIND_WORDS = { брус: 'box', куб: 'box', кубик: 'box', box: 'box', цилиндр: 'cyl', cylinder: 'cyl', шар: 'sphere', сфера: 'sphere', труба: 'tube', конус: 'cone' };

  /** Тело по имени: точное имя → основа первого слова → имя без уточнения («стойка_лев» → «стойка») → по виду («цилиндр»). */
  function find(name) {
    if (!name) return last;
    const k = keyOf(name);
    const alive = reg.filter((b) => !b.gone);
    let hit = alive.filter((b) => b.key === k || keyOf(b.id) === k);
    // Часть изделия библиотеки: «опора» — «опора корпус ucp», а не «опора 2 …» (второй экземпляр).
    if (!hit.length) hit = alive.filter((b) => b.key.startsWith(`${k} `) && !/^\d/.test(b.key.slice(k.length + 1))).slice(0, 1);
    if (!hit.length) { const s = stem(k.split(' ')[0]); hit = alive.filter((b) => stem(b.key.split(' ')[0]) === s); }
    if (!hit.length && k.includes(' ')) return find(k.split(' ')[0]);
    if (!hit.length && KIND_WORDS[k]) hit = alive.filter((b) => b.kind === KIND_WORDS[k]);
    if (!hit.length) { const alias = reg.find((b) => b.key === k && b.mergedInto); if (alias) return alias.mergedInto; }
    return hit.at(-1) ?? null;
  }
  /**
   * Тело для операции над ним (отверстие, скругление, оболочка, «поставь на»): модель часто называет деталь иначе, чем
   * построила («стеллаж», а тело — «основание»). Если тело в модели одно — речь о нём. Удаление и правка размера так
   * тело не ищут: там ошибка дороже.
   */
  const target = (name) => find(name) ?? (name && reg.filter((b) => !b.gone).length === 1 ? reg.find((b) => !b.gone) : null);
  const add = (op) => { out.operations.push(op); return op; };
  const register = (b) => { const key = keyOf(b.name); let k = key, n = 2; while (reg.some((x) => x.key === k && !x.gone)) k = `${key} ${n++}`; b.key = k; b.name = k; reg.push(b); last = b; out.scene.names[b.id] = k; return b; };

  /** Точка на грани: pos — x,y (абсолютные, если внутри грани, иначе от её угла) или at — x,y,z. */
  function facePoint(b, face, pos, at) {
    const F = FACES[face] ?? FACES.top;
    const p = centerOf(b.box);
    p[F.ax] = b.box[F.side][F.ax];
    const span = (ax) => [b.box[0][ax], b.box[1][ax]];
    if (Array.isArray(at)) { p[F.u] = at[F.u]; p[F.v] = at[F.v]; }
    else if (Array.isArray(pos)) {
      const [u0, u1] = span(F.u), [v0, v1] = span(F.v);
      const inside = (x, a, c) => x >= a - 1e-6 && x <= c + 1e-6;
      const abs = inside(pos[0], u0, u1) && inside(pos[1], v0, v1);
      const rel = inside(u0 + pos[0], u0, u1) && inside(v0 + pos[1], v0, v1);
      p[F.u] = abs || !rel ? pos[0] : u0 + pos[0];
      p[F.v] = abs || !rel ? pos[1] : v0 + pos[1];
    }
    return p.map(r3);
  }
  /**
   * Грань для отверстия и кармана. Точка x,y,z, которая лежит на другой грани габарита (внутри неё, не на ребре), —
   * отверстие на той грани: слабая модель пишет «в точке (12, 12, 0) на передней грани», а точка — на нижней. У тела
   * вращения боковая поверхность не плоская (ядро режет только от плоской грани): отверстие и карман — по оси, с торца.
   */
  function pickFace(b, face = 'top', pts = []) {
    const tol = 1e-3;
    const onFace = (p, G) => Math.abs(p[G.ax] - b.box[G.side][G.ax]) < tol;
    const within = (p, G) => [G.u, G.v].every((k) => p[k] > b.box[0][k] + tol && p[k] < b.box[1][k] - tol);
    for (const p of pts) {
      if (!Array.isArray(p) || p.length !== 3 || onFace(p, FACES[face] ?? FACES.top)) continue;
      const hit = Object.keys(FACES).find((f) => onFace(p, FACES[f]) && within(p, FACES[f]));
      if (hit) { face = hit; break; }
    }
    if (b.kind === 'cyl' || b.kind === 'rev') {
      const ax = { x: 0, y: 1, z: 2 }[b.axis ?? 'z'];
      if ((FACES[face] ?? FACES.top).ax !== ax) face = ['right', 'back', 'top'][ax];
    }
    return face;
  }
  const radiusOf = (a) => (a.thread ? (kb?.threads.get(a.thread)?.clearance ?? Number(a.thread.slice(1)) * 1.1) / 2 : a.r ?? (a.d ? a.d / 2 : null));
  const holeTitle = (a) => (a.thread ? `под ${a.thread}` : `Ø${fmt(radiusOf(a) * 2)}`);

  /** Основание новой детали: at / center / on (+ pos) / z. → [x, y, z] нижней точки центра основания или угла (corner). */
  function placeBase(a, foot, height, { corner = false } = {}) {
    let c;
    // «на основании в точке (50, 40, 0)» — точка x, y на верхней грани того тела (центр основания детали).
    if (a.on && Array.isArray(a.at) && !Array.isArray(a.pos)) a = { ...a, pos: a.at.slice(0, 2), at: undefined };
    if (a.after) {
      // «за двигателем» (after): вплотную по +X за телом (или с зазором gap), по его середине по Y, на полу или на z.
      const prev = target(a.after);
      if (!prev) throw new Error(`нет тела «${a.after}», за которым ставить`);
      c = [prev.box[1][0] + (a.gap ?? 0) + foot[0] / 2, (prev.box[0][1] + prev.box[1][1]) / 2, 0];
    } else if (Array.isArray(a.at)) c = corner ? [a.at[0] + foot[0] / 2, a.at[1] + foot[1] / 2, a.at[2]] : [...a.at];
    else if (Array.isArray(a.center)) c = [a.center[0], a.center[1], a.center[2] - height / 2];
    else if (a.on) {
      const base = target(a.on);
      if (!base) throw new Error(`нет тела «${a.on}», на которое ставить`);
      const top = base.box[1][2];
      const bc = centerOf(base.box);
      if (Array.isArray(a.pos)) {
        const [x0, x1, y0, y1] = [base.box[0][0], base.box[1][0], base.box[0][1], base.box[1][1]];
        const abs = a.pos[0] >= x0 && a.pos[0] <= x1 && a.pos[1] >= y0 && a.pos[1] <= y1;
        c = abs ? [a.pos[0], a.pos[1], top] : [x0 + a.pos[0], y0 + a.pos[1], top];
      } else c = [bc[0], bc[1], top];
    } else c = corner ? [foot[0] / 2, foot[1] / 2, 0] : [0, 0, 0];
    if (a.z !== undefined) c[2] = a.z;
    return c; // центр основания
  }

  /** Тело вращения по профилю [[r, h], …] вдоль оси от начала origin. */
  const revolve = (id, profile, origin, axis, note) => add({ id, operation: 'createRevolve', parameters: { profile, origin: origin.map(r3), axis: Array.isArray(axis) ? axis.map((x) => Math.round(x * 1e6) / 1e6) : AXES[axis] }, note });
  const axisBox = (o, axis, r, h) => {
    const lo = [...o], hi = [...o];
    const ax = { x: 0, y: 1, z: 2 }[axis];
    for (let k = 0; k < 3; k++) { if (k === ax) hi[k] += h; else { lo[k] -= r; hi[k] += r; } }
    return [lo.map(r3), hi.map(r3)];
  };

  /**
   * Рёбра тела для скругления и фаски по габариту: точки у середины каждого прямого ребра и на круглых кромках.
   * Круглая кромка тела вращения в ядре — дуги со швом в плоскости профиля (у оси z — на +X): точку ставим на +Y
   * (у осей x и y — на +Z), иначе находится шов, а не кромка.
   */
  function edgePoints(b, which) {
    const [lo, hi] = b.box, c = centerOf(b.box);
    const pts = [];
    if (b.kind === 'cyl' && b.axis === 'z') {
      const r = b.r ?? (hi[0] - lo[0]) / 2;
      if (which !== 'bottom') pts.push({ p: [c[0], c[1] + r, hi[2]], round: true });
      if (which !== 'top' && which !== 'vertical') pts.push({ p: [c[0], c[1] + r, lo[2]], round: true });
    } else if (b.kind === 'rev') {
      const A = AXES[b.axis ?? 'z'], side = b.axis === 'z' ? [0, 1, 0] : [0, 0, 1];
      const end = (t, r) => ({ p: b.o.map((x, k) => r3(x + A[k] * t + side[k] * r)), round: true });
      if (which !== 'bottom' && b.ends[1] > 0) pts.push(end(b.len, b.ends[1]));
      if (which !== 'top' && which !== 'vertical' && b.ends[0] > 0) pts.push(end(0, b.ends[0]));
    } else {
      const ring = (z) => [[c[0], lo[1], z], [hi[0], c[1], z], [c[0], hi[1], z], [lo[0], c[1], z]];
      if (which === 'top' || which === 'all') pts.push(...ring(hi[2]).map((p) => ({ p })));
      if (which === 'bottom' || which === 'all') pts.push(...ring(lo[2]).map((p) => ({ p })));
      if (which === 'vertical' || which === 'all') pts.push(...[[lo[0], lo[1]], [hi[0], lo[1]], [hi[0], hi[1]], [lo[0], hi[1]]].map(([x, y]) => ({ p: [x, y, c[2]] })));
    }
    return pts.map((x) => ({ ...x, p: x.p.map(r3) }));
  }
  const findEdgeOp = (b, { p, round }) => {
    const fe = add({ id: newId(`${b.id}_edge`), operation: 'findEdge', parameters: { nearPoint: p, straightOnly: !round, nearRadius: 2 } });
    return { $from: fe.id, field: 'edges', index: 0 };
  };

  /** Точки отверстий на грани по расстановке. */
  function holePoints(b, a) {
    const F = FACES[a.face ?? 'top'] ?? FACES.top;
    const [u0, u1] = [b.box[0][F.u], b.box[1][F.u]], [v0, v1] = [b.box[0][F.v], b.box[1][F.v]];
    const du = u1 - u0, dv = v1 - v0;
    const d = radiusOf(a) * 2;
    const center = Array.isArray(a.pos) ? facePoint(b, a.face, a.pos) : facePoint(b, a.face);
    const cu = center[F.u], cv = center[F.v];
    const round = (b.kind === 'cyl' || b.kind === 'rev') && (b.axis ?? 'z') === { top: 'z', bottom: 'z', front: 'y', back: 'y', left: 'x', right: 'x' }[a.face ?? 'top'];
    const layout = a.layout ?? (a.points ? 'points' : a.pcd || a.pcr || round ? 'circle' : a.rows || a.cols ? 'grid' : !a.count || a.count === 4 ? 'corners' : 'row');
    let uv;
    if (layout === 'points') uv = (a.points ?? []).map((p) => { const q = p.length === 3 ? facePoint(b, a.face, null, p) : facePoint(b, a.face, p); return [q[F.u], q[F.v]]; });
    else if (layout === 'corners') {
      const i = a.inset ?? Math.max(1.5 * d, Math.min(du, dv) * 0.12);
      uv = [[u0 + i, v0 + i], [u1 - i, v0 + i], [u1 - i, v1 - i], [u0 + i, v1 - i]];
    } else if (layout === 'circle') {
      const n = a.count ?? 4, R = a.pcr ?? (a.pcd ?? Math.min(du, dv) * 0.7) / 2, s0 = ((a.start ?? 0) * Math.PI) / 180;
      uv = Array.from({ length: n }, (_, k) => [cu + R * Math.cos(s0 + (2 * Math.PI * k) / n), cv + R * Math.sin(s0 + (2 * Math.PI * k) / n)]);
    } else if (layout === 'grid') {
      const rows = a.rows ?? 2, cols = a.cols ?? 2;
      const su = a.step ?? du / (cols + 1), sv = a.step ?? dv / (rows + 1);
      const fu = Array.isArray(a.pos) ? cu : cu - (su * (cols - 1)) / 2, fv = Array.isArray(a.pos) ? cv : cv - (sv * (rows - 1)) / 2;
      uv = [];
      for (let r = 0; r < rows; r++) for (let c = 0; c < cols; c++) uv.push([fu + c * su, fv + r * sv]);
    } else { // row
      const n = a.count ?? 3, s = a.step ?? du / (n + 1);
      const fu = Array.isArray(a.pos) ? cu : cu - (s * (n - 1)) / 2;
      uv = Array.from({ length: n }, (_, k) => [fu + k * s, cv]);
    }
    return { F, layout, points: uv.map(([u, v]) => { const p = facePoint(b, a.face); p[F.u] = r3(u); p[F.v] = r3(v); return p; }) };
  }

  /**
   * Связь между двумя точками (подкос, раскос, усиление, распорка): брус — сечение протянуто по отрезку (createSweep),
   * цилиндр и труба — тело вращения вдоль отрезка. Сечение бруса — section, иначе два меньших размера size, иначе
   * pos или l×w («брус 10×10 от … до …»), одно число — квадрат.
   */
  function member(a, cmd) {
    const A = a.from.map(Number), B = a.to.map(Number), D = B.map((x, k) => x - A[k]), L = Math.hypot(...D);
    if (!(L > 1e-6)) throw new Error('начало и конец связи совпадают');
    const u = D.map((x) => x / L);
    const name = a.name ?? (cmd === 'box' ? 'связь' : cmd === 'tube' ? 'труба' : 'цилиндр');
    const id = newId(name);
    let half, note;
    if (cmd === 'box') {
      const sec = Array.isArray(a.section) ? a.section : Array.isArray(a.size) ? [...a.size].sort((x, y) => x - y).slice(0, 2)
        : Array.isArray(a.pos) ? a.pos : a.w && a.h ? [a.w, a.h] : a.l && a.w ? [a.l, a.w] : a.l ? [a.l, a.l] : null;
      if (!sec || !(sec[0] > 0 && sec[1] > 0)) throw new Error('у связи-бруса нужно сечение: «брус 40×40 от (x, y, z) до (x, y, z)»');
      const [w, h] = sec;
      const rect = (ww, hh) => ({ kind: 'polygon', points: [[-ww / 2, -hh / 2], [ww / 2, -hh / 2], [ww / 2, hh / 2], [-ww / 2, hh / 2]].map((q) => q.map(r3)) });
      const nrm = u.map((x) => Math.round(x * 1e6) / 1e6);
      const t = a.wall > 0 ? a.wall : 0;
      if (t && !(t < Math.min(w, h) / 2)) throw new Error(`стенка профиля ${fmt(t)} больше половины сечения ${fmt(w)}×${fmt(h)}`);
      const label = `${t ? 'Профиль' : 'Связь'} «${keyOf(name)}» ${fmt(w)}×${fmt(h)}${t ? `×${fmt(t)}` : ''}, длина ${fmt(L)}`;
      add({ id: t ? `${id}_outer` : id, operation: 'createSweep', parameters: { profile: rect(w, h), origin: A.map(r3), normal: nrm, path: [A.map(r3), B.map(r3)], solid: true }, note: label });
      if (t) {
        // Полый профиль (труба квадратная, прямоугольная): полость длиннее на 1 мм с каждого конца — сквозная.
        const A1 = A.map((x, k) => x - u[k]), B1 = B.map((x, k) => x + u[k]);
        add({ id: `${id}_inner`, operation: 'createSweep', parameters: { profile: rect(w - 2 * t, h - 2 * t), origin: A1.map(r3), normal: nrm, path: [A1.map(r3), B1.map(r3)], solid: true } });
        add({ id, operation: 'createCombine', parameters: { operation: 'subtract', solid: { $from: `${id}_outer`, field: 'entities', index: 0 }, tool: { $from: `${id}_inner`, field: 'entities', index: 0 } } });
      }
      half = Math.hypot(w, h) / 2;
    } else {
      const r = a.r ?? (a.d ? a.d / 2 : null);
      if (!(r > 0)) throw new Error(cmd === 'tube' ? 'у трубы нужен наружный диаметр' : 'у цилиндра нужен диаметр');
      const inner = cmd === 'tube' ? (a.id ? a.id / 2 : a.wall ? r - a.wall : null) : null;
      if (inner !== null && !(inner > 0 && inner < r)) throw new Error('внутренний диаметр трубы должен быть меньше наружного');
      const prof = inner ? [[inner, 0], [r, 0], [r, L], [inner, L], [inner, 0]] : [[0, 0], [r, 0], [r, L], [0, L], [0, 0]];
      note = `${inner ? 'Труба' : 'Цилиндр'} «${keyOf(name)}» Ø${fmt(2 * r)}${inner ? `/Ø${fmt(2 * inner)}` : ''}, от точки до точки, длина ${fmt(L)}`;
      revolve(id, prof.map((q) => q.map(r3)), A, u, note);
      half = r;
    }
    const box = [[0, 1, 2].map((k) => r3(Math.min(A[k], B[k]) - half)), [0, 1, 2].map((k) => r3(Math.max(A[k], B[k]) + half))];
    register({ name, id, op: id, field: cmd === 'box' && a.wall > 0 ? 'solids' : 'entities', box, kind: 'body', isNew: true, color: a.color });
  }

  /**
   * Изделие из библиотеки: готовая параметрическая модель (buildCatalogItem) вставляется как в редакторе (insertItem):
   * операции с префиксом lib<N>, поворот оси, перенос точки вставки в at. Тела — по корням изделия с его обозначением.
   */
  function part(a) {
    const lib = libraryApi();
    if (!lib) throw new Error('библиотека изделий не подключена');
    const entry = resolveLibrary(a.item);
    if (!entry) throw new Error(`в библиотеке нет «${String(a.item ?? '').replace(/_/g, ' ')}»`);
    // Параметры позиции: число зубьев, длина (ближайшая из ряда, не короче), отверстие.
    const opts = {};
    for (const o of entry.options ?? []) {
      const want = { teeth: a.teeth, length: a.len, bore: a.bore }[o.id];
      if (want === undefined) continue;
      opts[o.id] = o.values ? (o.values.find((v) => v >= want) ?? o.values.at(-1)) : Math.min(o.max ?? Infinity, Math.max(o.min ?? -Infinity, Math.round(want)));
    }
    const item = lib.buildCatalogItem(entry.id, opts);
    const orient = { x: '+x', y: '+y', z: '+z' }[a.axis ?? 'z'] ?? '+z';
    const rot = Number(a.rot) || 0;
    const R1 = { '+z': (p) => p, '+x': (p) => [p[2], p[1], -p[0]], '+y': (p) => [p[0], p[2], -p[1]] }[orient];
    const tr = (rot * Math.PI) / 180, R = (p) => { const q = R1(p); return [q[0] * Math.cos(tr) - q[1] * Math.sin(tr), q[0] * Math.sin(tr) + q[1] * Math.cos(tr), q[2]]; };
    const cornersOf = () => { const out = []; for (const x of [item.bbox.min[0], item.bbox.max[0]]) for (const y of [item.bbox.min[1], item.bbox.max[1]]) for (const z of [item.bbox.min[2], item.bbox.max[2]]) out.push(R([x, y, z])); return out; };
    let at = Array.isArray(a.at) ? [...a.at] : [0, 0, 0];
    if (a.after) {
      // «за двигателем»: габарит изделия после поворота — вплотную по +X за телом (или с зазором gap).
      const prev = target(a.after);
      if (!prev) throw new Error(`нет тела «${a.after}», за которым ставить`);
      at = [prev.box[1][0] + (a.gap ?? 0) - Math.min(...cornersOf().map((q) => q[0])), (prev.box[0][1] + prev.box[1][1]) / 2, a.z ?? 0];
    }
    if (!Array.isArray(a.at) && a.on) { const base = target(a.on); if (!base) throw new Error(`нет тела «${a.on}», на которое ставить`); const c = centerOf(base.box); at = [c[0], c[1], base.box[1][2]]; }
    if (a.z !== undefined) at[2] = a.z;
    const before = [...operations, ...out.operations];
    const ids = new Set(before.map((o) => o.id));
    const res = lib.insertItem(before, null, item, { at, orient, rotateDeg: rot });
    const fresh = res.operations.filter((o) => !ids.has(o.id) && o.operation !== 'validateModel');
    fresh.forEach((o, k) => add(k ? o : { ...o, note: `${item.designation} — из библиотеки${a.name ? ` («${keyOf(a.name)}»)` : ''}` }));
    // Габарит после поворота оси и переноса (точка вставки изделия — 0, 0, 0).
    const corners = cornersOf().map((q) => q.map((v, k) => v + at[k]));
    const box = [[0, 1, 2].map((k) => r3(Math.min(...corners.map((p) => p[k])))), [0, 1, 2].map((k) => r3(Math.max(...corners.map((p) => p[k]))))];
    res.roots.forEach((rt, k) => {
      const fin = fresh.find((o) => o.id === rt.finalOp);
      const name = `${a.name ? keyOf(a.name) : item.designation.toLowerCase()}${res.roots.length > 1 ? ` ${rt.title ?? k + 1}` : ''}`;
      register({ name, id: rt.rootOp, op: rt.finalOp, field: fin ? fieldOf(fin.operation) : 'entities', box: box.map((q) => [...q]), kind: 'body', isNew: true, color: a.color });
    });
  }

  /**
   * Зубчатое колесо: эвольвентный профиль (α = 20°, головка m, ножка 1,25m) — многоугольник в плоскости торца,
   * выдавленный на ширину b; отверстие под вал d — насквозь. Ось — axis, at — центр нижнего торца.
   */
  function gear(a) {
    const m = a.m, z = Math.round(a.z ?? 0);
    if (!(m > 0) || !(z >= 6)) throw new Error('у зубчатого колеса нужны модуль и число зубьев (от 6)');
    const b = a.b ?? 10 * m;
    const al = (20 * Math.PI) / 180, inv = (x) => Math.tan(x) - x;
    const rp = (m * z) / 2, ra = rp + m, rf = Math.max(rp - 1.25 * m, 0.3 * rp), rb = rp * Math.cos(al);
    const psi = Math.PI / (2 * z) + inv(al); // половина толщины зуба на окружности основания (угол)
    const phi = (r) => psi - inv(Math.acos(Math.min(1, rb / r)));
    const r0 = Math.max(rb, rf), N = 6, pts = [];
    const P = (r, t) => [r3(r * Math.cos(t)), r3(r * Math.sin(t))];
    for (let i = 0; i < z; i++) {
      const th = (2 * Math.PI * i) / z + ((Number(a.rot) || 0) * Math.PI) / 180; // rot — поворот венца (зуб против впадины пары)
      if (rf < rb) pts.push(P(rf, th - phi(rb)));
      for (let k = 0; k <= N; k++) { const r = r0 + ((ra - r0) * k) / N; pts.push(P(r, th - phi(r))); }
      pts.push(P(ra, th));
      for (let k = N; k >= 0; k--) { const r = r0 + ((ra - r0) * k) / N; pts.push(P(r, th + phi(r))); }
      if (rf < rb) pts.push(P(rf, th + phi(rb)));
      const next = th + (2 * Math.PI) / z, a0 = th + phi(r0), a1 = next - phi(r0);
      pts.push(P(rf, a0 + (a1 - a0) / 3), P(rf, a0 + (2 * (a1 - a0)) / 3));
    }
    const axis = a.axis ?? 'z', n = AXES[axis];
    let o;
    if (Array.isArray(a.at)) o = [...a.at];
    else if (axis === 'z') o = placeBase({ ...a, z: undefined }, [2 * ra, 2 * ra], b); // z здесь — число зубьев, а не высота установки
    else o = [0, 0, ra];
    const name = a.name ?? 'шестерня';
    const id = newId(name);
    add({ id, operation: 'createExtrude', parameters: { profile: { kind: 'polygon', points: pts }, origin: o.map(r3), normal: n, depth: r3(b) },
      note: `Зубчатое колесо «${keyOf(name)}»: m ${fmt(m)}, z ${z}, ширина ${fmt(b)} (Ø вершин ${fmt(2 * ra)})` });
    let last = { op: id, field: 'entities' };
    if (a.d > 0) {
      const hid = newId(`${name}_bore`);
      add({ id: hid, operation: 'createHole', parameters: { solid: { $from: id, field: 'entities', index: 0 }, origin: o.map((x, k) => r3(x + n[k] * b)), axis: n, radius: r3(a.d / 2) }, note: `Отверстие под вал Ø${fmt(a.d)}` });
      last = { op: hid, field: 'solids' };
    }
    register({ name, id, op: last.op, field: last.field, box: axisBox(o, axis, ra, b), kind: 'body', isNew: true, color: a.color });
  }

  /**
   * Листовая деталь: плита из листа t и отбортовки высотой h на кромках edges (all, front, back, left, right, long, short
   * через запятую) под углом angle, вверх или вниз (dir), радиус гиба r. Эскиз плиты + createSheetPart ядра. Габарит
   * size L×W — наружный: плита меньше на r + t с каждой отогнутой стороны (стенка встаёт снаружи кромки).
   */
  function sheet(a) {
    const [L, W] = a.size ?? [a.l, a.w];
    if (!(L > 0 && W > 0)) throw new Error('у листовой детали нужны размеры: «короб из листа 1,5 мм 300×200×100»');
    const t = a.t ?? 1.5, r = a.r ?? t, H = a.h ?? 0, dir = /^(d|вниз)/.test(String(a.dir ?? 'up')) ? 'down' : 'up';
    const NAMES = { front: 0, right: 1, back: 2, left: 3 };
    const set = new Set();
    for (const e of String(a.edges ?? (H > 0 ? 'all' : '')).split(/[,\s]+/).filter(Boolean)) {
      if (e === 'all') [0, 1, 2, 3].forEach((k) => set.add(k));
      else if (e === 'long') (L >= W ? [0, 2] : [1, 3]).forEach((k) => set.add(k));
      else if (e === 'short') (L >= W ? [1, 3] : [0, 2]).forEach((k) => set.add(k));
      else if (e in NAMES) set.add(NAMES[e]);
    }
    const len = H - r - t;
    if (set.size && !(len > 0)) throw new Error(`высота отбортовки ${fmt(H)} не больше радиуса гиба и толщины (${fmt(r + t)})`);
    const P = Array.isArray(a.at) ? a.at : [0, 0, 0], off = r + t;
    const x0 = P[0] + (set.has(3) ? off : 0), x1 = P[0] + L - (set.has(1) ? off : 0), y0 = P[1] + (set.has(0) ? off : 0), y1 = P[1] + W - (set.has(2) ? off : 0);
    // Вниз (крышка с отбортовкой): плита наверху, стенки опускаются до низа габарита.
    const z = dir === 'down' && set.size ? P[2] + H - t : P[2];
    const name = a.name ?? 'лист';
    const sid = newId(`${name}_sketch`), id = newId(name);
    const L4 = [[x0, y0, x1, y0], [x1, y0, x1, y1], [x1, y1, x0, y1], [x0, y1, x0, y0]].map(([u1, v1, u2, v2]) => ({ kind: 'line', u1: r3(u1), v1: r3(v1), u2: r3(u2), v2: r3(v2) }));
    add({ id: sid, operation: 'createSketch', parameters: { sketchId: sid, plane: 'XY', offset: r3(z), entities: L4 } });
    const flanges = [...set].sort().map((edge) => ({ edge, length: r3(len), angleDeg: a.angle ?? 90, direction: dir }));
    add({ id, operation: 'createSheetPart', parameters: { sketch: sid, profileIndex: 0, thickness: r3(t), bendRadius: r3(r), kFactor: 0.44, side: 'up', flanges, ...(set.size === 4 ? { corners: 'closed' } : {}) },
      note: `Листовая деталь «${keyOf(name)}»: лист ${fmt(t)}, ${fmt(L)}×${fmt(W)}${set.size ? `, отбортовка ${fmt(H)} (${set.size === 4 ? 'по периметру' : `кромок: ${set.size}`}), R${fmt(r)}` : ''}` });
    register({ name, id, op: id, field: 'entities', box: [[P[0], P[1], P[2]].map(r3), [P[0] + L, P[1] + W, P[2] + Math.max(H, t)].map(r3)], kind: 'body', isNew: true, color: a.color });
  }

  /** Эскизный профиль RCL: простые замкнутые контуры, без служебных операций ядра. */
  function sketch(a) {
    const name = a.name ?? 'эскиз', shape = String(a.shape ?? 'rect').toLowerCase(), plane = String(a.plane ?? 'xy').toLowerCase();
    if (!['xy', 'xz', 'yz'].includes(plane)) throw new Error(`неизвестная плоскость «${plane}»`);
    const center = a.center ?? [0, 0];
    let entities = [], points = [];
    const lineLoop = (pts) => pts.map((p, i) => { const q = pts[(i + 1) % pts.length]; return { kind: 'line', u1: r3(p[0]), v1: r3(p[1]), u2: r3(q[0]), v2: r3(q[1]) }; });
    if (shape === 'rect') {
      const [w, h] = a.size ?? [];
      if (!(w > 0 && h > 0)) throw new Error('прямоугольному эскизу нужны size=ширина,высота');
      points = [[center[0] - w / 2, center[1] - h / 2], [center[0] + w / 2, center[1] - h / 2], [center[0] + w / 2, center[1] + h / 2], [center[0] - w / 2, center[1] + h / 2]];
      entities = lineLoop(points);
    } else if (shape === 'circle') {
      const radius = a.d > 0 ? a.d / 2 : a.r;
      if (!(radius > 0)) throw new Error('круглому эскизу нужен диаметр d');
      entities = [{ kind: 'circle', uc: r3(center[0]), vc: r3(center[1]), r: r3(radius) }];
      points = [[center[0] - radius, center[1] - radius], [center[0] + radius, center[1] + radius]];
    } else if (shape === 'polygon') {
      const radius = Number(a.r), sides = Math.round(a.n ?? 6);
      if (!(radius > 0) || sides < 3 || sides > 128) throw new Error('многоугольнику нужны r>0 и n от 3 до 128');
      points = Array.from({ length: sides }, (_, k) => [center[0] + radius * Math.cos(2 * Math.PI * k / sides), center[1] + radius * Math.sin(2 * Math.PI * k / sides)]);
      entities = lineLoop(points);
    } else if (shape === 'contour') {
      // Замкнутый контур по точкам (x, y на плоскости эскиза) — профиль, снятый с чертежа.
      points = (a.points ?? []).map((p) => [Number(p[0]) + center[0], Number(p[1]) + center[1]]);
      if (points.length < 3 || points.some((p) => !p.every(Number.isFinite))) throw new Error('контуру нужны points — не меньше трёх точек x,y;x,y;…');
      entities = lineLoop(points);
    } else if (shape === 'path') {
      // Сечение гнутого листа: линия по середине толщины (points) и толщина t → замкнутая полоса.
      const line = (a.points ?? []).map((p) => [Number(p[0]) + center[0], Number(p[1]) + center[1]]);
      if (line.length < 2 || !(a.t > 0)) throw new Error('сечению листа нужны points (не меньше двух точек) и толщина t');
      points = stripOf(line, a.t);
      entities = lineLoop(points);
    } else if (shape === 'sector') {
      // Кольцевой сектор: наружный радиус r, внутренний r2 (0 — круговой сектор), угол angle от start (градусы).
      const ro = Number(a.r), ri = Number(a.r2 ?? 0), ang = Number(a.angle ?? 180), st = Number(a.start ?? 0);
      if (!(ro > 0) || !(ri >= 0 && ri < ro) || !(ang > 0 && ang < 360)) throw new Error('сектору нужны r > r2 ≥ 0 и angle от 0 до 360');
      const k = Math.max(4, Math.ceil(ang / 3)), rad = (d) => (d * Math.PI) / 180;
      const arc = (r, back) => Array.from({ length: k + 1 }, (_, i) => { const d = rad(st + (ang * (back ? k - i : i)) / k); return [center[0] + r * Math.cos(d), center[1] + r * Math.sin(d)]; });
      points = ri > 0 ? [...arc(ro, false), ...arc(ri, true)] : [...arc(ro, false), [...center]];
      entities = lineLoop(points);
    } else throw new Error(`форма «${shape}» пока не поддержана (rect, circle, polygon, contour, path, sector)`);
    const id = newId(`${name}_sketch`), offset = Number(a.offset ?? 0);
    const origin = plane === 'xy' ? [0, 0, offset] : plane === 'xz' ? [0, -offset, 0] : [offset, 0, 0];
    const normal = plane === 'xy' ? [0, 0, 1] : plane === 'xz' ? [0, -1, 0] : [1, 0, 0];
    const basis = frame(normal);
    const lo = [Math.min(...points.map((p) => p[0])), Math.min(...points.map((p) => p[1]))], hi = [Math.max(...points.map((p) => p[0])), Math.max(...points.map((p) => p[1]))];
    add({ id, operation: 'createSketch', parameters: { plane: plane.toUpperCase(), offset, entities }, note: `Эскиз «${keyOf(name)}»: ${shape} на ${plane.toUpperCase()}` });
    sketches.set(keyOf(name), { id, name, origin, normal, basis, lo, hi });
    lastSketch = keyOf(name);
  }

  function sketchByName(name) {
    const key = keyOf(name ?? lastSketch ?? ''), own = sketches.get(key);
    if (own) return own;
    if (sketches.size === 1) return sketches.values().next().value;
    const op = opsById.get(String(name ?? ''));
    if (op?.operation === 'createSketch') {
      const plane = String(op.parameters?.plane?.name ?? op.parameters?.plane ?? 'XY').toLowerCase();
      const offset = Number(op.parameters?.offset ?? 0), normal = plane === 'xz' ? [0, -1, 0] : plane === 'yz' ? [1, 0, 0] : [0, 0, 1];
      const origin = plane === 'xy' ? [0, 0, offset] : plane === 'xz' ? [0, -offset, 0] : [offset, 0, 0];
      return { id: op.id, name: String(name), origin, normal, basis: frame(normal), lo: [-1, -1], hi: [1, 1] };
    }
    throw new Error(`нет эскиза «${name}»`);
  }

  function extrude(a) {
    const s = sketchByName(a.sketch), depth = Number(a.depth);
    if (!(depth > 0)) throw new Error('глубина выдавливания должна быть больше нуля');
    const name = a.name ?? `${s.name} выдавливание`, id = newId(name);
    add({ id, operation: 'createExtrude', parameters: { sketch: s.id, profileIndex: Math.max(0, Math.round(a.profile ?? 0)), depth: r3(depth) }, note: `Выдавливание «${keyOf(s.name)}» на ${fmt(depth)} мм` });
    const pts = [[s.lo[0], s.lo[1]], [s.hi[0], s.lo[1]], [s.hi[0], s.hi[1]], [s.lo[0], s.hi[1]]].flatMap((p) => [worldPoint(s, p, 0), worldPoint(s, p, depth)]);
    const box = [[0, 1, 2].map((k) => r3(Math.min(...pts.map((p) => p[k])))), [0, 1, 2].map((k) => r3(Math.max(...pts.map((p) => p[k]))) )];
    register({ name, id, op: id, field: 'entities', box, kind: 'body', isNew: true });
  }

  function worldPoint(s, p, t) { return s.origin.map((x, k) => r3(x + s.basis.u[k] * p[0] + s.basis.v[k] * p[1] + s.normal[k] * t)); }

  const LAYOUT_RU = { corners: 'по углам', circle: 'по окружности', grid: 'сеткой', row: 'в ряд', points: 'в точках' };
  const C = {
    sketch(a) { return sketch(a); },
    extrude(a) { return extrude(a); },
    cut(a) {
      const b = target(a.body);
      if (!b) throw new Error(`нет тела «${a.body}»`);
      const s = sketchByName(a.sketch), id = newId(`${b.name}_cut`), requestedMode = a.mode ?? 'through', mode = requestedMode === 'next' ? 'through' : requestedMode;
      if (!['through', 'blind'].includes(mode)) throw new Error(`режим выреза «${requestedMode}» должен быть through, blind или next`);
      if (mode === 'blind' && !(a.depth > 0)) throw new Error('глухому вырезу нужна глубина больше нуля');
      const extent = requestedMode === 'next' ? 'до следующей грани' : mode;
      add({ id, operation: 'createCut', parameters: { solid: ref(b), sketch: s.id, profileIndex: Math.max(0, Math.round(a.profile ?? 0)), mode, ...(mode === 'blind' ? { depth: r3(a.depth) } : {}) }, note: `Вырез по эскизу «${keyOf(s.name)}» из «${b.name}» (${extent})` });
      Object.assign(b, { op: id, field: 'solids', index: 0 }); last = b;
    },
    thread(a, _cmd, index) {
      const b = target(a.body);
      if (!b) throw new Error(`нет тела «${a.body}»`);
      const nominal = /^m(\d+(?:\.\d+)?)$/i.exec(String(a.size ?? ''));
      const d = Number(a.d ?? (nominal ? Number(nominal[1]) : NaN));
      if (!(d > 0)) throw new Error('резьбе нужен номинальный размер M или диаметр d');
      const pitch = Number(a.pitch) > 0 ? Number(a.pitch) : coarseThread(d).pitch;
      const length = Number(a.length);
      if (!(length > 0)) throw new Error('резьбе нужна длина');
      const from = a.from === 'bottom' ? 'bottom' : 'top', handed = a.handed === 'left' ? 'left' : 'right';
      if (a.mode === 'modeled') {
        const root = opsById.get(b.id) ?? out.operations.find((o) => o.id === b.id);
        if (!root || root.operation !== 'createCylinder' || b.op !== b.id) throw new Error('модельная наружная резьба поддержана только на отдельном цилиндрическом валу до вырезов и объединений');
        const later = commands.slice(index + 1).some((c) => ['hole', 'holes', 'pocket', 'fillet', 'chamfer', 'union', 'subtract', 'intersect', 'shell'].includes(c.cmd)
          && [c.args?.body, ...[].concat(c.args?.with ?? [])].some((x) => keyOf(x) === keyOf(b.name)));
        if (later) throw new Error('модельная резьба должна идти после вала и до вырезов, отверстий или булевых операций');
        const params = { ...root.parameters, modeledThread: { pitch: r3(pitch), length: r3(Math.min(length, b.len ?? length)), from, handed, segments: 36 } };
        if (out.operations.includes(root)) root.parameters = params; else out.edits.push({ id: root.id, parameters: params });
        sceneNotes.set(index, `Модельная резьба M${fmt(d)}×${fmt(pitch)} на «${b.name}», длина ${fmt(length)} мм (${handed})`);
        return;
      }
      const id = newId(`${b.name}_thread`);
      add({ id, operation: 'createThread', parameters: { solid: ref(b), diameter: r3(d), pitch: r3(pitch), length: r3(length), from },
        note: `Резьба M${fmt(d)}×${fmt(pitch)} на «${b.name}», длина ${fmt(length)} мм` });
    },
    group(a, _cmd, index) {
      const requested = (Array.isArray(a.parts) ? a.parts : [a.parts]).flatMap((x) => String(x ?? '').split(',')).map((x) => x.trim()).filter(Boolean);
      if (!requested.length) throw new Error('компоненту нужна хотя бы одна деталь: parts=основание,стойка');
      const members = requested.map((name) => find(name));
      const missing = requested.filter((_, i) => !members[i]);
      if (missing.length) throw new Error(`нет тел: ${missing.join(', ')}`);
      const ids = [...new Set(members.map((b) => b.id))];
      if (ids.length !== members.length) throw new Error('одно тело указано в компоненте несколько раз');
      const prior = operations.findLast?.((o) => o.operation === 'defineScene')?.parameters?.components ?? [];
      const next = Math.max(0, ...prior.map((c) => Number(String(c.id).replace(/^comp/, '')) || 0), ...out.scene.components.map((c) => Number(String(c.id).replace(/^comp/, '')) || 0)) + 1;
      const name = String(a.name ?? `Компонент ${next}`).slice(0, 80);
      out.scene.components.push({ id: `comp${next}`, name, bodies: ids });
      sceneNotes.set(index, `Компонент «${name}»: ${members.map((b) => b.name).join(', ')}`);
    },
    mate(a) {
      const moving = find(a.body), fixed = find(a.with);
      if (!moving || !fixed) throw new Error(`для сопряжения нужны тела «${a.body}» и «${a.with}»`);
      if (moving === fixed) throw new Error('нельзя сопрячь тело с самим собой');
      const type = a.type, offset = Number(a.offset) || 0;
      let faceA, faceB;
      if (type === 'coaxial') {
        if (moving.kind !== 'cyl' || fixed.kind !== 'cyl' || !(moving.r > 0) || !(fixed.r > 0)) throw new Error('coaxial требует два цилиндрических тела');
        const axisA = AXES[fixed.axis ?? 'z'], axisB = AXES[moving.axis ?? 'z'];
        faceA = { kind: 'cylinder', center: centerOf(fixed.box).map(r3), axis: axisA, radius: fixed.r };
        faceB = { kind: 'cylinder', center: centerOf(moving.box).map(r3), axis: axisB, radius: moving.r };
      } else if (type === 'coincident') {
        if (![moving, fixed].every((b) => ['box', 'cyl'].includes(b.kind) && !b.rotated)) throw new Error('совпадение RCL-плоскостей пока поддерживает только неповёрнутые брусы и вертикальные цилиндры');
        if ([moving, fixed].some((b, k) => b.kind === 'cyl' && !['top', 'bottom'].includes(k ? a.face ?? 'top' : a.other ?? 'bottom'))) throw new Error('у вертикального цилиндра плоское сопряжение поддерживает только торцы top/bottom');
        const frameOfBox = (b, side) => { const f = FACES[side] ?? FACES.top, center = centerOf(b.box); center[f.ax] = b.box[f.side][f.ax]; return { kind: 'plane', center: center.map(r3), normal: f.n }; };
        faceA = frameOfBox(fixed, a.face ?? 'top'); faceB = frameOfBox(moving, a.other ?? 'bottom');
      } else throw new Error(`неизвестный тип сопряжения «${type}»`);
      const moved = mateMove(faceA, faceB, { type, offset });
      if (moved.error) throw new Error(moved.error);
      // Шаг Левенберга — Марквардта уточняет посадку по мировым рамкам: сдвиг mateMove — начальное приближение,
      // решатель сводит ‖Φ‖∞ к 10⁻⁹ мм и возвращает точное положение тела (t, w) вместе с методом и числом шагов.
      const solved = solveMateFrames(type, faceA, faceB, { offset, initial: { t: moved.translate, w: [0, 0, 0] } });
      if (!solved.converged) throw new Error(`сопряжение «${type}» не сошлось: невязка ${solved.maxAbs.toPrecision(3)} мм (${solved.reason})`);
      const check = checkMateFrames(type, faceA, solved.frameB, { offset });
      if (check.maxAbs > 1e-6) throw new Error(`сопряжение «${type}» не выполнено: невязка ${check.maxAbs.toPrecision(3)} мм`);
      const center = centerOf(moving.box).map(r3);
      const move = createMoveFromPose(solved.pose, center);
      const id = newId(`${moving.name}_mate`);
      add({ id, operation: 'createMove', parameters: { solid: ref(moving), translate: move.translate.map(r3), rotateDeg: r3(move.rotateDeg), axis: move.axis.map(r3), center, copy: false,
        mate: { ...mateRecord(type, fixed.id, faceA, faceB, offset), verify: r3(check.norm), maxAbs: r3(solved.maxAbs), method: 'levenberg-marquardt', iterations: solved.iterations } }, note: `${type === 'coaxial' ? 'Соосная посадка' : 'Совпадение граней'} «${moving.name}» с «${fixed.name}»: ${moved.note}` });
      moving.box = poseBox(moving.box, solved.pose);
      Object.assign(moving, { op: id, field: 'solids', index: 0 }); last = moving;
      // Рамки уже записанных сопряжений этого тела следуют за его ходом; новое сопряжение хранит готовые мировые рамки.
      shiftAssemblyFrames(moving.id, solved.pose);
      assemblyMates.push({ kind: type, bodyA: fixed.id, bodyB: moving.id, a: faceA, b: solved.frameB, offset });
    },
    part(a) { return part(a); },
    sheet(a) { return sheet(a); },
    gear(a) { return gear(a); },
    box(a) {
      if (Array.isArray(a.from) && Array.isArray(a.to)) return member(a, 'box');
      if (a.under) {
        // Плита под телами (under): габарит их опорных пятен с запасом margin, толщина h — под самым низким из них.
        const list = [].concat(a.under).flatMap((n) => String(n).split(',')).map((n) => target(n.trim())).filter(Boolean);
        if (!list.length) throw new Error(`нет тел «${[].concat(a.under).join(', ')}», под которые класть плиту`);
        const m = a.margin ?? 20, h = a.h ?? 10, z0 = Math.min(...list.map((b) => b.box[0][2]));
        const x0 = Math.min(...list.map((b) => b.box[0][0])) - m, y0 = Math.min(...list.map((b) => b.box[0][1])) - m;
        const x1 = Math.max(...list.map((b) => b.box[1][0])) + m, y1 = Math.max(...list.map((b) => b.box[1][1])) + m;
        return C.box({ ...a, under: undefined, margin: undefined, l: undefined, w: undefined, h: undefined, size: [x1 - x0, y1 - y0, h], at: [x0, y0, z0 - h] });
      }
      let s = a.size;
      // «Кубик — красный», «Корпус из алюминия»: деталь и цвет без размеров — покраска уже построенного тела.
      if (!s && a.l === undefined && a.w === undefined && a.h === undefined && a.color && (a.name ? find(a.name) : last)) return C.color({ body: a.name, color: a.color });
      if (!s) {
        if (a.l !== undefined && a.w === undefined && a.h === undefined) s = [a.l, a.l, a.l];
        else if (a.l !== undefined && a.w !== undefined && a.h !== undefined) s = [a.l, a.w, a.h];
        else throw new Error('у бруса не хватает размеров: нужны длина, ширина и высота');
      }
      if (s.some((x) => !(x > 0))) throw new Error('размеры бруса должны быть больше нуля');
      if (a.below) {
        const base = target(a.below);
        if (!base) throw new Error(`нет тела «${a.below}», под которое ставить`);
        const inset = Number(a.inset ?? 0), z = base.box[0][2] - s[2];
        const x0 = base.box[0][0] + inset, x1 = base.box[1][0] - inset - s[0];
        const y0 = base.box[0][1] + inset, y1 = base.box[1][1] - inset - s[1];
        const points = a.layout === 'corners' || a.count === 4
          ? [[x0, y0, z], [x1, y0, z], [x0, y1, z], [x1, y1, z]]
          : [[(base.box[0][0] + base.box[1][0] - s[0]) / 2, (base.box[0][1] + base.box[1][1] - s[1]) / 2, z]];
        if (points.length > 1) {
          points.forEach((p, k) => C.box({ ...a, below: undefined, on: undefined, at: p, count: undefined, layout: undefined, name: `${a.name ?? 'брус'} ${k + 1}` }));
          return;
        }
        return C.box({ ...a, below: undefined, on: undefined, at: points[0], count: undefined, layout: undefined });
      }
      const c = placeBase(a, s, s[2], { corner: true });
      const box = [[c[0] - s[0] / 2, c[1] - s[1] / 2, c[2]], [c[0] + s[0] / 2, c[1] + s[1] / 2, c[2] + s[2]]].map((p) => p.map(r3));
      const name = a.name ?? 'брус';
      const id = newId(name);
      add({ id, operation: 'createBox', parameters: { x0: box[0][0], y0: box[0][1], z0: box[0][2], x1: box[1][0], y1: box[1][1], z1: box[1][2] }, note: `Брус «${keyOf(name)}» ${s.map(fmt).join(' × ')}` });
      register({ name, id, op: id, field: 'entities', box, kind: 'box', axis: 'z', isNew: true, color: a.color });
    },
    cylinder(a, cmd = 'cylinder') {
      if (Array.isArray(a.from) && Array.isArray(a.to)) return member(a, cmd);
      const r = a.r ?? (a.d ? a.d / 2 : null), h = a.h;
      if (!(r > 0) && !(h > 0) && a.color && (a.name ? find(a.name) : last)) return C.color({ body: a.name, color: a.color });
      if (!(r > 0) || !(h > 0)) throw new Error('у цилиндра нужны диаметр и высота');
      const axis = a.axis ?? 'z';
      const name = a.name ?? (cmd === 'tube' ? 'труба' : 'цилиндр');
      const id = newId(name);
      const inner = cmd === 'tube' ? (a.id ? a.id / 2 : a.wall ? r - a.wall : null) : null;
      if (inner !== null && !(inner > 0 && inner < r)) throw new Error('внутренний диаметр трубы должен быть меньше наружного');
      const title = inner ? `Труба «${keyOf(name)}» Ø${fmt(r * 2)}/Ø${fmt(inner * 2)} × ${fmt(h)}` : `Цилиндр «${keyOf(name)}» Ø${fmt(r * 2)} × ${fmt(h)}`;
      let box;
      if (axis === 'z') {
        const c = placeBase(a, [2 * r, 2 * r], h);
        if (inner) add({ id, operation: 'createTube', parameters: { center: c.map(r3), outerRadius: r3(r), innerRadius: r3(inner), height: r3(h) }, note: title });
        else add({ id, operation: 'createCylinder', parameters: { center: c.map(r3), radius: r3(r), height: r3(h) }, note: title });
        box = axisBox(c, 'z', r, h);
      } else {
        // Ось x / y: тело вращения прямоугольника (кольца) вокруг оси от начала at (центр торца).
        const k = { x: 0, y: 1 }[axis];
        let o;
        if (a.after && axis === 'x') { const prev = target(a.after); if (!prev) throw new Error(`нет тела «${a.after}», за которым ставить`); o = [prev.box[1][0] + (a.gap ?? 0), (prev.box[0][1] + prev.box[1][1]) / 2, a.z ?? (prev.box[0][2] + prev.box[1][2]) / 2]; }
        else if (Array.isArray(a.at)) o = [...a.at];
        else if (Array.isArray(a.center)) { o = [...a.center]; o[k] -= h / 2; }
        else { const c = placeBase(a, [axis === 'x' ? h : 2 * r, axis === 'y' ? h : 2 * r], 2 * r); o = [c[0], c[1], c[2] + r]; o[k] -= h / 2; }
        if (inner) {
          const prof = [[inner, 0], [r, 0], [r, h], [inner, h], [inner, 0]];
          revolve(id, prof.map((p) => p.map(r3)), o, axis, title);
        } else add({ id, operation: 'createCylinder', parameters: { center: o.map(r3), radius: r3(r), height: r3(h), axis: AXES[axis] }, note: title });
        box = axisBox(o, axis, r, h);
      }
      const o = axis === 'z' ? [box[0][0] + r, box[0][1] + r, box[0][2]] : box[0].map((x, k) => (k === { x: 0, y: 1 }[axis] ? x : x + r));
      register({ name, id, op: id, field: 'entities', box, kind: !inner ? 'cyl' : 'rev', axis, r, o, len: h, ends: [r, r], isNew: true, color: a.color });
    },
    tube(a) { return C.cylinder(a, 'tube'); },
    /**
     * Призма — правильный многоугольник, выдавленный по оси Z (шестигранник болта и гайки, стойка, грань-звезда): n —
     * сторон, s — размер под ключ (между гранями) или d — по вершинам; at — центр низа. createExtrude ядра.
     */
    prism(a) {
      const n = Math.round(a.n ?? 6), h = a.h;
      if (!(n >= 3 && n <= 64)) throw new Error('у призмы от 3 до 64 сторон');
      const R = a.d ? a.d / 2 : a.s ? a.s / 2 / Math.cos(Math.PI / n) : null;
      if (!(R > 0) || !(h > 0)) throw new Error('у призмы нужны размер под ключ (или по вершинам) и высота');
      const c = Array.isArray(a.at) ? [...a.at] : placeBase(a, [2 * R, 2 * R], h);
      // Грань снизу и сверху по Y (шестигранник «плашмя» к виду спереди): первая вершина — под углом π/n.
      const pts = Array.from({ length: n }, (_, k) => { const t = Math.PI / n + (2 * Math.PI * k) / n - Math.PI / 2; return [r3(R * Math.cos(t)), r3(R * Math.sin(t))]; });
      const name = a.name ?? 'призма';
      const id = newId(name);
      add({ id, operation: 'createExtrude', parameters: { profile: { kind: 'polygon', points: pts }, origin: c.map(r3), normal: [0, 0, 1], depth: r3(h) },
        note: `Призма «${keyOf(name)}»: ${n} граней, ${a.s ? `под ключ ${fmt(a.s)}` : `Ø${fmt(2 * R)} по вершинам`} × ${fmt(h)}` });
      const xs = pts.map((p) => p[0]), ys = pts.map((p) => p[1]);
      register({ name, id, op: id, field: 'entities', box: [[r3(c[0] + Math.min(...xs)), r3(c[1] + Math.min(...ys)), r3(c[2])], [r3(c[0] + Math.max(...xs)), r3(c[1] + Math.max(...ys)), r3(c[2] + h)]], kind: 'body', axis: 'z', isNew: true, color: a.color });
    },
    /** Тор: кольцо круглого сечения (уплотнение, обод, ручка-петля) — createTorus. d — диаметр кольца, s — сечения. */
    torus(a) {
      const R = (a.d ?? 0) / 2, r = (a.s ?? 0) / 2;
      if (!(R > 0) || !(r > 0)) throw new Error('у тора нужны диаметр кольца и диаметр сечения');
      if (r >= R) throw new Error('сечение тора должно быть меньше диаметра кольца');
      const axis = a.axis ?? 'z', k = { x: 0, y: 1, z: 2 }[axis];
      const ext = [0, 1, 2].map((i) => (i === k ? r : R + r));
      let c;
      if (Array.isArray(a.at)) c = [...a.at];
      else { const b = placeBase({ ...a, at: undefined }, [2 * ext[0], 2 * ext[1]], 2 * ext[2]); c = [b[0], b[1], b[2] + ext[2]]; }
      const name = a.name ?? 'тор';
      const id = newId(name);
      add({ id, operation: 'createTorus', parameters: { majorRadius: r3(R), minorRadius: r3(r), center: c.map(r3), axis: AXES[axis] }, note: `Тор «${keyOf(name)}» Ø${fmt(2 * R)} × Ø${fmt(2 * r)}` });
      register({ name, id, op: id, field: 'entities', box: [c.map((x, i) => r3(x - ext[i])), c.map((x, i) => r3(x + ext[i]))], kind: 'body', axis, isNew: true, color: a.color });
    },
    /** Форма по сечениям (кузов, крыло, корпус лодки, ваза): гладкий замкнутый лофт через станции (rita-forms.mjs). */
    loft(a) {
      if (!Array.isArray(a.stations) || a.stations.length < 2) throw new Error('у формы нужны хотя бы два сечения: p:w:h:z');
      const axis = a.axis ?? 'x', shape = a.shape ?? 'round';
      const at = Array.isArray(a.at) ? [...a.at] : [0, 0, 0];
      const { sections, box } = loftSections(a.stations, { axis, shape, at });
      const P = axis === 'x' ? { p: 0, a: 1, b: 2 } : axis === 'y' ? { p: 1, a: 0, b: 2 } : { p: 2, a: 0, b: 1 };
      const ellipses = shape === 'round' && a.stations.every((s) => s[4] === undefined || Math.abs(Number(s[4]) - 2) <= 1e-6);
      const circles = ellipses && a.stations.every((s) => Math.abs(Number(s[1]) - Number(s[2])) <= 1e-6);
      const sorted = a.stations.map(([p, w, h, z = 0, _n, u = 0]) => ({ p: Number(p), w: Number(w), h: Number(h), z: Number(z), u: Number(u) })).sort((x, y) => x.p - y.p);
      const centerOfSection = (s) => axis === 'z' ? [s.u, s.z] : [s.u, s.z + s.h / 2];
      const firstCenter = centerOfSection(sorted[0]);
      const aligned = ellipses && sorted.every((s) => { const c = centerOfSection(s); return Math.abs(c[0] - firstCenter[0]) < 1e-6 && Math.abs(c[1] - firstCenter[1]) < 1e-6; });
      const coaxial = circles && aligned;
      const name = a.name ?? 'форма';
      const id = newId(name);
      if (coaxial) {
        const origin = [...at]; origin[P.p] += sorted[0].p; origin[P.a] += firstCenter[0]; origin[P.b] += firstCenter[1];
        const end = sorted.at(-1).p, profile = [[0, 0], [sorted[0].w / 2, 0], ...sorted.slice(1).map((s) => [s.w / 2, s.p - sorted[0].p]), [0, end - sorted[0].p], [0, 0]].map((p) => p.map(r3));
        add({ id, operation: 'createRevolve', parameters: { profile, origin: origin.map(r3), axis: AXES[axis], units: 'mm', name: keyOf(name) },
          note: `Точная круглая форма «${keyOf(name)}» по ${sections.length} сечениям вращения вдоль ${axis.toUpperCase()}` });
      } else if (aligned) {
        const nurbsSections = sorted.map((s) => {
          const center = [...at]; center[P.p] += s.p; center[P.a] += s.u; center[P.b] += axis === 'z' ? s.z : s.z + s.h / 2;
          return { center: center.map(r3), radiusX: r3(s.w / 2), radiusY: r3(s.h / 2) };
        });
        add({ id, operation: 'createNurbsBody', parameters: { shape: 'loft', sections: nurbsSections, axis: AXES[axis], units: 'mm', name: keyOf(name) },
          note: `Точный NURBS-лофт «${keyOf(name)}» по ${sections.length} эллиптическим сечениям вдоль ${axis.toUpperCase()}` });
      } else if (a.exact) {
        const profileSections = sections.map((s) => {
          const basis = frame(s.normal), o = s.origin;
          return { points: s.points.map(([u, v]) => [0, 1, 2].map((k) => r3(o[k] + basis.u[k] * u + basis.v[k] * v))) };
        });
        add({ id, operation: 'createNurbsBody', parameters: { shape: 'profileLoft', sections: profileSections, units: 'mm', name: keyOf(name) },
          note: `NURBS-лофт «${keyOf(name)}» по ${sections.length} замкнутым профилям` });
      } else add({ id, operation: 'createLoft', parameters: { sections, solid: true, smooth: !a.ruled, name: keyOf(name) },
        note: `Форма «${keyOf(name)}» по ${sections.length} сечениям вдоль ${axis.toUpperCase()}, ${sizeOf(box).map((x) => fmt(Math.round(x))).join(' × ')}` });
      register({ name, id, op: id, field: 'entities', box, kind: 'form', axis, isNew: true, color: a.color });
    },
    sphere(a) {
      const r = a.r ?? (a.d ? a.d / 2 : null);
      if (!(r > 0)) throw new Error('у шара нужен диаметр');
      let c;
      if (Array.isArray(a.at)) c = [...a.at];
      else { const b = placeBase({ ...a, at: undefined }, [2 * r, 2 * r], 2 * r); c = [b[0], b[1], b[2] + r]; }
      const name = a.name ?? 'шар';
      const id = newId(name);
      add({ id, operation: 'createSphere', parameters: { center: c.map(r3), radius: r3(r) }, note: `Шар «${keyOf(name)}» Ø${fmt(2 * r)}` });
      register({ name, id, op: id, field: 'entities', box: [c.map((x) => r3(x - r)), c.map((x) => r3(x + r))], kind: 'sphere', isNew: true, color: a.color });
    },
    cone(a) {
      const r1 = a.d1 / 2, r2 = (a.d2 ?? 0) / 2, h = a.h;
      if (!(r1 > 0) || !(h > 0) || r2 < 0) throw new Error('у конуса нужны диаметр основания и высота');
      const axis = a.axis ?? 'z';
      const c = Array.isArray(a.at) ? [...a.at] : placeBase(a, [2 * r1, 2 * r1], h);
      const name = a.name ?? 'конус';
      const id = newId(name);
      const prof = r2 > 0 ? [[0, 0], [r1, 0], [r2, h], [0, h], [0, 0]] : [[0, 0], [r1, 0], [0, h], [0, 0]];
      revolve(id, prof.map((p) => p.map(r3)), c, axis, `Конус «${keyOf(name)}» Ø${fmt(2 * r1)} → Ø${fmt(2 * r2)} × ${fmt(h)}`);
      register({ name, id, op: id, field: 'entities', box: axisBox(c, axis, Math.max(r1, r2), h), kind: 'rev', axis, o: c, len: h, ends: [r1, r2], isNew: true, color: a.color });
    },
    shaft(a) {
      const steps = (a.steps ?? []).filter((s) => s[0] > 0 && s[1] > 0);
      if (!steps.length) throw new Error('у вала нужны ступени: диаметр и длина');
      const prof = [[0, 0]];
      let z = 0;
      for (const [d, len] of steps) { prof.push([d / 2, z], [d / 2, z + len]); z += len; }
      prof.push([0, z], [0, 0]);
      const clean = prof.filter((p, i) => i === 0 || p[0] !== prof[i - 1][0] || p[1] !== prof[i - 1][1]);
      const axis = a.axis ?? 'z';
      const o = Array.isArray(a.at) ? [...a.at] : [0, 0, 0];
      const name = a.name ?? 'вал';
      const id = newId(name);
      revolve(id, clean.map((p) => p.map(r3)), o, axis, `Вал «${keyOf(name)}»: ${steps.map(([d, l]) => `Ø${fmt(d)}×${fmt(l)}`).join(', ')}`);
      register({ name, id, op: id, field: 'entities', box: axisBox(o, axis, Math.max(...steps.map((s) => s[0] / 2)), z), kind: 'rev', axis, o, len: z, ends: [steps[0][0] / 2, steps.at(-1)[0] / 2], isNew: true, color: a.color });
    },
    hole(a) {
      const b = target(a.body);
      if (!b) throw new Error(a.body ? `нет тела «${a.body}»` : 'нет тела для отверстия');
      const r = radiusOf(a);
      if (!(r > 0)) throw new Error('у отверстия нужен диаметр или резьба');
      const face = pickFace(b, a.face, [a.at]);
      const p = facePoint(b, face, a.pos, a.at);
      const id = newId(`${b.id}_hole`);
      if (b.wall > 0 && !(a.depth > 0)) a = { ...a, depth: b.wall, through: false };
      const blind = a.depth > 0 && !a.through;
      add({ id, operation: 'createHole', parameters: { solid: ref(b), origin: p, axis: FACES[face].n, radius: r3(r), ...(blind ? { depth: r3(a.depth) } : {}) },
        note: `Отверстие ${holeTitle(a)}${blind ? ` глубиной ${fmt(a.depth)}` : ''} — «${b.name}», ${FACES[face].title}` });
      Object.assign(b, { op: id, field: 'solids', index: 0 }); last = b;
    },
    holes(a) {
      const b = target(a.body);
      if (!b) throw new Error(a.body ? `нет тела «${a.body}»` : 'нет тела для отверстий');
      const r = radiusOf(a);
      if (!(r > 0)) throw new Error('у отверстий нужен диаметр или резьба');
      const { F, layout, points } = holePoints(b, { ...a, face: pickFace(b, a.face, a.points ?? []) });
      if (!points.length) throw new Error('не задано, где отверстия');
      if (b.wall > 0 && !(a.depth > 0)) a = { ...a, depth: b.wall, through: false };
      const blind = a.depth > 0 && !a.through;
      const note = `${points.length} ${points.length < 5 ? 'отверстия' : 'отверстий'} ${holeTitle(a)} ${LAYOUT_RU[layout] ?? ''} — «${b.name}»`.replace(/\s+/g, ' ');
      if (!blind) {
        const id = newId(`${b.id}_holes`);
        add({ id, operation: 'createHolePattern', parameters: { solid: ref(b), radius: r3(r), pattern: 'points', points, axis: F.n }, note });
        Object.assign(b, { op: id, field: 'solids', index: 0 });
      } else {
        points.forEach((p, k) => {
          const id = newId(`${b.id}_hole`);
          add({ id, operation: 'createHole', parameters: { solid: ref(b), origin: p, axis: F.n, radius: r3(r), depth: r3(a.depth) }, note: k ? undefined : note });
          Object.assign(b, { op: id, field: 'solids', index: 0 });
        });
      }
      last = b;
    },
    /** Отвод трубы: сечение (кольцо или круг) вращается вокруг оси гиба; половина — сечение только по одну сторону. */
    elbow(a) {
      const ro = (a.d ?? 0) / 2, ri = a.t > 0 ? ro - a.t : 0, R = Number(a.r), ang = Number(a.angle ?? 90);
      if (!(ro > 0) || !(R > ro) || !(ang > 0 && ang <= 360)) throw new Error('отводу нужны диаметр d, радиус гиба r больше радиуса трубы и угол до 360°');
      if (!(ri >= 0)) throw new Error('стенка отвода толще радиуса трубы');
      const c = Array.isArray(a.at) ? [...a.at] : [0, 0, 0];
      const name = a.name ?? 'отвод';
      // Половина сечения (z ≥ 0 или z ≤ 0): кольцо — дугой наружу и обратно внутренней дугой, круг — дугой и диаметром.
      const half = (s) => (ri > 0
        ? { profile: [[R + ro, 0], [R - ro, 0], [R - ri, 0], [R + ri, 0], [R + ro, 0]], arcs: [{ at: 0, mid: [R, s * ro] }, { at: 2, mid: [R, s * ri] }] }
        : { profile: [[R + ro, 0], [R - ro, 0], [R + ro, 0]], arcs: [{ at: 0, mid: [R, s * ro] }] });
      const rev = (id, s) => add({ id, operation: 'createRevolve', parameters: { ...half(s), origin: c.map(r3), axis: [0, 0, 1], angleDeg: ang, units: 'mm', name: keyOf(name) },
        note: `Отвод «${keyOf(name)}» Ø${fmt(2 * ro)}${ri > 0 ? ` × ${fmt(ro - ri)}` : ''}, R${fmt(R)}, ${fmt(ang)}°${a.half ? ', половина' : ''}` });
      const id = newId(name);
      if (a.half) rev(id, 1);
      else {
        const lo = newId(`${name}_низ`);
        rev(lo, -1); rev(`${id}_верх`, 1);
        add({ id, operation: 'createCombine', parameters: { solid: { $from: lo, field: 'entities', index: 0 }, tool: { $from: `${id}_верх`, field: 'entities', index: 0 }, operation: 'union', units: 'mm' }, note: `Отвод «${keyOf(name)}» — целиком` });
      }
      const ext = R + ro;
      register({ name, id, op: id, field: a.half ? 'entities' : 'solids', box: [[c[0] - ext, c[1] - ext, c[2] - (a.half ? 0 : ro)].map(r3), [c[0] + ext, c[1] + ext, c[2] + ro].map(r3)], kind: 'body', isNew: true, color: a.color });
    },
    /** Прорези со скруглёнными концами насквозь сверху: по дуге (длиной к центру) или в ряд. */
    slots(a) {
      const b = target(a.body);
      if (!b) throw new Error(a.body ? `нет тела «${a.body}»` : 'нет тела для прорезей');
      const w = Number(a.w), l = Number(a.l), n = Math.round(a.count ?? 1);
      if (!(w > 0 && l > w) || !(n >= 1 && n <= 200)) throw new Error('прорезям нужны ширина w, длина l больше ширины и число от 1 до 200');
      const c = a.center ?? [0, 0], rad = (d) => (d * Math.PI) / 180, top = b.box[1][2];
      const arc = (a.layout ?? 'arc') === 'arc';
      if (arc && !(a.r > 0)) throw new Error('прорезям по дуге нужен радиус центров r');
      const span = Number(a.angle ?? 360), st = Number(a.start ?? 0);
      const place = (i) => {
        if (arc) { const t = rad(st + (n === 1 ? 0 : (span >= 360 ? span / n : span / (n - 1)) * i)); return { p: [c[0] + a.r * Math.cos(t), c[1] + a.r * Math.sin(t)], d: [Math.cos(t), Math.sin(t)] }; }
        // В ряд: длина прорези — по направлению rot, ряд идёт поперёк с шагом step (по умолчанию — две ширины).
        const t = rad(Number(a.rot ?? 0)), d = [Math.cos(t), Math.sin(t)], s = Number(a.step ?? 2 * w);
        return { p: [c[0] - d[1] * s * i, c[1] + d[0] * s * i], d };
      };
      const n3 = [0, 0, 1], { u, v } = frame(n3), h = w / 2, k = (l - w) / 2;
      for (let i = 0; i < n; i += 1) {
        const { p, d } = place(i), q = [-d[1], d[0]];
        const at = (s, m) => [p[0] + d[0] * s + q[0] * m, p[1] + d[1] * s + q[1] * m];
        const pts = [at(-k, h), at(-k, -h), at(k, -h), at(k, h)];
        const mids = [at(-k - h, 0), at(k + h, 0)];
        const uv = (xy) => [r3(xy[0] * u[0] + xy[1] * u[1]), r3(xy[0] * v[0] + xy[1] * v[1])];
        const id = newId(`${b.id}_slot`);
        add({ id, operation: 'createCut', parameters: { solid: ref(b), profile: { kind: 'polygon', points: pts.map(uv), arcs: [{ at: 0, mid: uv(mids[0]) }, { at: 2, mid: uv(mids[1]) }] }, origin: [0, 0, r3(top)], normal: n3, mode: 'through' },
          note: `Прорезь ${i + 1} из ${n}: ${fmt(w)} × ${fmt(l)} — «${b.name}»` });
        Object.assign(b, { op: id, field: 'solids', index: 0 }); last = b;
      }
    },
    pocket(a) {
      const b = target(a.body);
      if (!b) throw new Error(a.body ? `нет тела «${a.body}»` : 'нет тела для кармана');
      const face = pickFace(b, a.face, [a.at]);
      const F = FACES[face];
      const o = facePoint(b, face, a.pos, a.at);
      const next = a.mode === 'next';
      if (a.mode === 'blind' && !(a.depth > 0)) throw new Error('глухому карману нужна глубина больше нуля');
      if (b.wall > 0 && !(a.depth > 0) && a.d && !a.size) a = { ...a, depth: b.wall, through: false };
      const through = next || a.mode === 'through' || !!a.through || !(a.depth > 0);
      if (a.d && !a.size) {
        const id = newId(`${b.id}_pocket`);
        if (next) add({ id, operation: 'createCut', parameters: { solid: ref(b), profile: { kind: 'circle', center: [0, 0], radius: r3(a.d / 2) }, origin: o, normal: F.n, mode: 'through' },
          note: `Карман Ø${fmt(a.d)} до следующей грани — «${b.name}»` });
        else add({ id, operation: 'createHole', parameters: { solid: ref(b), origin: o, axis: F.n, radius: r3(a.d / 2), ...(through ? {} : { depth: r3(a.depth) }) },
          note: `Карман Ø${fmt(a.d)}${through ? ' насквозь' : ` глубиной ${fmt(a.depth)}`} — «${b.name}»` });
        Object.assign(b, { op: id, field: 'solids', index: 0 }); last = b;
        return;
      }
      const [w, l] = a.size ?? [];
      if (!(w > 0 && l > 0)) throw new Error('у кармана нужны размеры');
      const { u, v } = frame(F.n);
      const corners = [[-w / 2, -l / 2], [w / 2, -l / 2], [w / 2, l / 2], [-w / 2, l / 2]].map(([du, dv]) => {
        const p = [...o]; p[F.u] += du; p[F.v] += dv;
        const d = p.map((x, k) => x - o[k]);
        return [r3(dot(d, u)), r3(dot(d, v))];
      });
      const area = corners.reduce((s, p, k) => { const q = corners[(k + 1) % 4]; return s + p[0] * q[1] - q[0] * p[1]; }, 0);
      if (area < 0) corners.reverse();
      const id = newId(`${b.id}_pocket`);
      add({ id, operation: 'createCut', parameters: { solid: ref(b), profile: { kind: 'polygon', points: corners }, origin: o, normal: F.n, mode: through ? 'through' : 'blind', ...(through ? {} : { depth: r3(a.depth) }) },
        note: `Карман ${fmt(w)} × ${fmt(l)}${next ? ' до следующей грани' : through ? ' насквозь' : ` глубиной ${fmt(a.depth)}`} — «${b.name}»` });
      Object.assign(b, { op: id, field: 'solids', index: 0 }); last = b;
    },
    fillet(a, cmd = 'fillet') {
      const b = target(a.body);
      if (!b) throw new Error(a.body ? `нет тела «${a.body}»` : 'нет тела для скругления');
      let size = cmd === 'fillet' ? a.r : a.c;
      if (!(size > 0)) throw new Error(cmd === 'fillet' ? 'у скругления нужен радиус' : 'у фаски нужен размер');
      // Радиус не больше половины самой тонкой стороны (и радиуса цилиндра): иначе скругление невозможно — уменьшаем.
      const thin = Math.min(...[0, 1, 2].map((k) => b.box[1][k] - b.box[0][k]), ...(b.r ? [2 * b.r] : []));
      let clamp = '';
      if (thin > 0 && size >= 0.5 * thin) { const was = size; size = Math.max(0.5, Math.floor(thin * 4) / 10); clamp = ` (${cmd === 'fillet' ? 'R' : ''}${fmt(was)} больше половины толщины ${fmt(thin)} — уменьшено)`; }
      const which = a.edges ?? 'all';
      const id = newId(`${b.id}_${cmd}`);
      const ru = { all: 'все рёбра', top: 'верхние рёбра', bottom: 'нижние рёбра', vertical: 'вертикальные рёбра' }[which];
      const title = (cmd === 'fillet' ? `Скругление R${fmt(size)} — ${ru} «${b.name}»` : `Фаска ${fmt(size)} — ${ru} «${b.name}»`) + clamp;
      const sizeParam = cmd === 'fillet' ? { radius: r3(size) } : { d1: r3(size) };
      const operation = cmd === 'fillet' ? 'createFillet' : 'createChamfer';
      // «Все рёбра» одной операцией — только у простого бруса (без отверстий и вырезов); иначе — перечнем рёбер.
      if (cmd === 'fillet' && which === 'all' && b.kind === 'box' && b.op === b.id) {
        add({ id, operation, parameters: { solid: ref(b), allEdges: true, ...sizeParam }, note: title });
        Object.assign(b, { op: id, field: 'solids', index: 0 }); last = b;
        return;
      }
      const pts = edgePoints(b, which);
      if (!pts.length) throw new Error(`у «${b.name}» нет рёбер «${ru}»`);
      // Прямые рёбра — одной операцией (углы сходятся точно); круглые кромки — каждая своей.
      const straight = pts.filter((x) => !x.round), round = pts.filter((x) => x.round);
      if (straight.length) {
        const edges = straight.map((x) => findEdgeOp(b, x));
        add({ id, operation, parameters: { solid: ref(b), edges, ...sizeParam }, note: title });
        Object.assign(b, { op: id, field: 'solids', index: 0 });
      }
      round.forEach((x, k) => {
        const edge = findEdgeOp(b, x);
        const rid = straight.length || k ? newId(`${b.id}_${cmd}`) : id;
        add({ id: rid, operation, parameters: { solid: ref(b), edge, ...sizeParam }, note: straight.length || k ? undefined : title });
        Object.assign(b, { op: rid, field: 'solids', index: 0 });
      });
      last = b;
    },
    chamfer(a) { return C.fillet(a, 'chamfer'); },
    shell(a) {
      // «Корпус — оболочка 400×300×200, стенка 2»: брус и сразу оболочка.
      if (Array.isArray(a.size) && !(a.body && find(a.body)?.key === keyOf(a.body))) C.box({ size: a.size, name: a.name ?? a.body ?? 'корпус', at: a.at, on: a.on, color: a.color });
      const b = target(a.body);
      if (!b) throw new Error(a.body ? `нет тела «${a.body}»` : 'нет тела для оболочки');
      if (!(a.wall > 0)) throw new Error('у оболочки нужна толщина стенки');
      const id = newId(`${b.id}_shell`);
      add({ id, operation: 'createShell', parameters: { solid: ref(b), thickness: r3(a.wall), open: SHELL_OPEN[a.open ?? 'top'] }, note: `Оболочка, стенка ${fmt(a.wall)} — «${b.name}»` });
      // Полое тело: «сквозное» отверстие и карман — сквозь одну стенку (леток, лаз, дренаж), а не через всё тело.
      Object.assign(b, { op: id, field: 'solids', index: 0, wall: a.wall }); last = b;
    },
    union(a, kind = 'union') {
      const b = find(a.body);
      const others = (a.with ?? []).map((n) => ({ n, t: find(n) }));
      if (!b) throw new Error(a.body ? `нет тела «${a.body}»` : 'нет тела');
      const ru = { union: 'Объединение', subtract: 'Вычитание', intersect: 'Пересечение' }[kind];
      for (const { n, t } of others) {
        if (!t) throw new Error(`нет тела «${n}»`);
        if (t === b) throw new Error('нужны два разных тела');
        const id = newId(`${b.id}_${kind}`);
        add({ id, operation: 'createCombine', parameters: { solid: ref(b), tool: ref(t), operation: kind }, note: `${ru}: «${b.name}» и «${t.name}»` });
        Object.assign(b, { op: id, field: 'solids', index: 0, box: kind === 'union' ? [[0, 1, 2].map((k) => Math.min(b.box[0][k], t.box[0][k])), [0, 1, 2].map((k) => Math.max(b.box[1][k], t.box[1][k]))] : b.box });
        t.gone = true; t.mergedInto = b;
      }
      last = b;
    },
    subtract(a) { return C.union(a, 'subtract'); },
    intersect(a) { return C.union(a, 'intersect'); },
    move(a) {
      const b = find(a.body);
      if (!b) throw new Error(a.body ? `нет тела «${a.body}»` : 'нет тела');
      const by = Array.isArray(a.by) ? a.by : a.dist !== undefined ? AXES[a.axis ?? 'x'].map((x) => x * a.dist) : [0, 0, 0];
      const rot = a.rotate ?? 0;
      const c = centerOf(b.box).map(r3);
      const id = newId(`${b.id}_move`);
      add({ id, operation: 'createMove', parameters: { solid: ref(b), translate: by.map(r3), ...(rot ? { rotateDeg: rot, axis: AXES[a.axis ?? 'z'], center: c } : {}), ...(a.copy ? { copy: true } : {}) },
        note: `${a.copy ? 'Копия' : 'Перемещение'} «${b.name}»${by.some(Boolean) ? ` на ${by.map(fmt).join(', ')}` : ''}${rot ? `, поворот ${fmt(rot)}°` : ''}` });
      let box = rot ? rotateBox(b.box, a.axis ?? 'z', rot, c) : b.box;
      box = box.map((p) => p.map((x, k) => r3(x + by[k])));
      if (a.copy) register({ name: `${b.name} копия`, id, op: id, field: 'copies', index: 0, box, kind: rot ? 'body' : b.kind, axis: b.axis, r: b.r, isNew: true });
      else { Object.assign(b, { op: id, field: 'solids', index: 0, box }); last = b; }
    },
    mirror(a) {
      const b = find(a.body);
      if (!b) throw new Error(a.body ? `нет тела «${a.body}»` : 'нет тела');
      const plane = (a.plane ?? 'yz').toUpperCase();
      const off = a.at ?? 0;
      const k = { YZ: 0, XZ: 1, XY: 2 }[plane];
      const id = newId(`${b.id}_mirror`);
      add({ id, operation: 'createMirror', parameters: { solid: ref(b), plane, offset: r3(off), keepOriginal: true, ...(a.merge ? { merge: true } : {}) }, note: `Зеркало «${b.name}» — плоскость ${plane}${off ? ` + ${fmt(off)}` : ''}` });
      const box = b.box.map((p) => [...p]);
      const lo = 2 * off - b.box[1][k], hi = 2 * off - b.box[0][k];
      if (a.merge) { box[0][k] = Math.min(b.box[0][k], lo); box[1][k] = Math.max(b.box[1][k], hi); Object.assign(b, { op: id, field: 'entities', index: 0, box }); last = b; }
      else { box[0][k] = r3(lo); box[1][k] = r3(hi); register({ name: `${b.name} зеркало`, id, op: id, field: 'copies', index: 0, box, kind: b.kind, axis: b.axis, r: b.r, isNew: true }); }
    },
    array(a) {
      const b = find(a.body);
      if (!b) throw new Error(a.body ? `нет тела «${a.body}»` : 'нет тела для массива');
      const n = Math.round(a.count ?? 0);
      if (!(n >= 2)) throw new Error('в массиве нужно хотя бы два тела');
      const id = newId(`${b.id}_array`);
      if ((a.layout ?? 'line') === 'circle') {
        const axis = a.axis ?? 'z';
        add({ id, operation: 'createBodyPattern', parameters: { solid: ref(b), count: n, pattern: 'circular', center: [0, 0, 0], axis: AXES[axis], angleDeg: a.angle ?? 360 }, note: `Круговой массив: ${n} × «${b.name}»` });
        for (let i = 1; i < n; i++) register({ name: `${b.name} ${i + 1}`, id: `${id}#${i}`, op: id, field: 'copies', index: i - 1, box: b.box, kind: 'body', isNew: true });
      } else {
        const stepV = Array.isArray(a.by) ? a.by : AXES[a.axis ?? 'x'].map((x) => x * (a.step ?? sizeOf(b.box)[{ x: 0, y: 1, z: 2 }[a.axis ?? 'x']] * 1.5));
        add({ id, operation: 'createBodyPattern', parameters: { solid: ref(b), count: n, pattern: 'linear', step: stepV.map(r3) }, note: `Массив: ${n} × «${b.name}» с шагом ${stepV.map(fmt).join(', ')}` });
        for (let i = 1; i < n; i++) register({ name: `${b.name} ${i + 1}`, id: `${id}#${i}`, op: id, field: 'copies', index: i - 1, box: b.box.map((p) => p.map((x, k) => r3(x + stepV[k] * i))), kind: b.kind, axis: b.axis, r: b.r, isNew: true });
      }
    },
    color(a) {
      // Покраска безвредна: тело под другим именем («Плита — ореховый», а построено «основание») — последняя деталь.
      const b = find(a.body) ?? (a.body ? last : null);
      if (!b) throw new Error(a.body ? `нет тела «${a.body}»` : 'нет тела');
      out.scene.appearance[b.id.split('#')[0]] = a.color;
    },
    scale(a) {
      const b = find(a.body);
      if (!b) throw new Error(a.body ? `нет тела «${a.body}»` : 'нет тела');
      const factors = Array.isArray(a.factors) ? a.factors.map(Number) : null;
      const factor = factors ? null : Number(a.factor);
      if (!(factors ? factors.length === 3 && factors.every((f) => f > 0 && Number.isFinite(f)) : factor > 0 && Number.isFinite(factor))) throw new Error('масштаб: factor > 0 или три положительных числа factors=sx,sy,sz');
      const id = newId(`${b.id}_scale`);
      add({ id, operation: 'createScale', parameters: { solid: ref(b), ...(factors ? { factors } : { factor }), copy: a.copy ? true : false }, note: `Масштаб «${b.name}» ×${(factors ?? [factor, factor, factor]).map(fmt).join(' × ')}` });
      const box = scaleBox(b.box, factors ?? [factor, factor, factor]);
      if (a.copy) register({ name: `${b.name} масштаб`, id, op: id, field: 'entities', index: 0, box, kind: 'body', axis: b.axis, r: b.r && b.r * (factors?.[0] ?? factor), isNew: true });
      else { Object.assign(b, { op: id, field: 'entities', index: 0, box }); last = b; }
    },
    layer(a) {
      // Слой — именованная группа тел с видимостью: компонент сцены со скрытыми/показанными телами.
      const name = String(a.name ?? 'слой').slice(0, 80);
      const list = (Array.isArray(a.add) ? a.add : [a.add]).flatMap((x) => String(x ?? '').split(',')).map((x) => x.trim()).filter(Boolean);
      if (!list.length) throw new Error('слою нужны тела: add=имя1,имя2');
      const members = list.map((n) => find(n)).filter(Boolean);
      const ids = [...new Set(members.map((b) => b.id))];
      const next = Math.max(0, ...out.scene.components.map((c) => Number(String(c.id).replace(/^comp/, '')) || 0)) + 1;
      out.scene.components.push({ id: `comp${next}`, name, bodies: ids, hidden: a.hide ? true : false });
      return members;
    },
    remove(a) {
      const b = find(a.body);
      if (!b) throw new Error(`нет тела «${a.body}»`);
      if (b.isNew) throw new Error(`«${b.name}» строится в этом же плане — просто не стройте его`);
      out.remove.push(b.id); b.gone = true;
    },
    resize(a) {
      const b = find(a.body);
      if (!b) throw new Error(a.body ? `нет тела «${a.body}»` : 'нет тела');
      const op = opsById.get(b.id) ?? out.operations.find((o) => o.id === b.id);
      if (!op) throw new Error(`операция тела «${b.name}» не найдена`);
      const p = { ...op.parameters };
      if (op.operation === 'createBox') {
        const s = a.size ?? [a.l ?? p.x1 - p.x0, a.w ?? p.y1 - p.y0, a.h ?? p.z1 - p.z0];
        Object.assign(p, { x1: r3(p.x0 + s[0]), y1: r3(p.y0 + s[1]), z1: r3(p.z0 + s[2]) });
      } else if (op.operation === 'createCylinder') {
        if (a.d) p.radius = r3(a.d / 2);
        if (a.h) p.height = r3(a.h);
      } else if (op.operation === 'createTube') {
        if (a.d) p.outerRadius = r3(a.d / 2);
        if (a.h) p.height = r3(a.h);
      } else throw new Error(`размер «${b.name}» (${op.operation}) меняется только в параметрах операции`);
      if (out.operations.includes(op)) op.parameters = p; else out.edits.push({ id: op.id, parameters: p });
    },
    view(a) { out.ui.push({ cmd: 'view', view: a.view }); },
    none() {},
  };

  /**
   * Поворот детали при создании (rot, rotaxis): около центра её низа — наклонная спинка, скат крыши. Операция ядра
   * createMove сразу после детали; габарит — по повёрнутым углам.
   */
  function turn(a) {
    const b = last;
    if (!b || !(Math.abs(a.rot) > 0)) return;
    const axis = a.rotaxis ?? 'x';
    const pivot = [(b.box[0][0] + b.box[1][0]) / 2, (b.box[0][1] + b.box[1][1]) / 2, b.box[0][2]].map(r3);
    const id = newId(`${b.id}_rot`);
    add({ id, operation: 'createMove', parameters: { solid: ref(b), translate: [0, 0, 0], rotateDeg: r3(a.rot), axis: AXES[axis], center: pivot }, note: `Наклон «${b.name}» на ${fmt(a.rot)}° вокруг ${axis.toUpperCase()}` });
    Object.assign(b, { op: id, field: 'solids', index: 0, box: rotateBox(b.box, axis, a.rot, pivot).map((p) => p.map(r3)), kind: 'body', rotated: true });
  }
  // У изделия библиотеки rot — поворот вокруг вертикали, у шестерни — поворот венца: это не наклон детали (turn).
  const OWN_ROT = new Set(['part', 'gear']);
  /** Одинаковые детали в нескольких точках (at — список): каждая — своя операция, имена «ножка 1», «ножка 2»… */
  function many(c) {
    const a = c.args ?? {};
    const pts = Array.isArray(a.at?.[0]) ? a.at : null;
    if (!pts) {
      if (a.count > 1 && !a.below) throw new Error(`${a.count} одинаковых деталей — укажите точки: «в точках (x, y, z), (x, y, z)…»`);
      C[c.cmd]({ ...a }, c.cmd);
      if (a.rot && !OWN_ROT.has(c.cmd)) turn(a);
      return;
    }
    if (a.count && a.count !== pts.length) throw new Error(`деталей ${a.count}, а точек ${pts.length}`);
    const name = a.name ?? kb?.commands.get(c.cmd)?.title_ru.toLowerCase() ?? c.cmd;
    pts.forEach((p, k) => { C[c.cmd]({ ...a, at: p, count: undefined, name: `${name} ${k + 1}` }, c.cmd); if (a.rot && !OWN_ROT.has(c.cmd)) turn(a); });
  }
  const CREATES = new Set(['box', 'cylinder', 'tube', 'sphere', 'cone', 'torus', 'prism', 'part', 'gear', 'sheet', 'sketch']);

  finishOrder(commands).forEach((index) => {
    const c = commands[index];
    const before = out.operations.length;
    try {
      if (!C[c.cmd]) throw new Error(`команды «${c.cmd}» нет`);
      if (CREATES.has(c.cmd)) many(c); else { C[c.cmd]({ ...(c.args ?? {}) }, c.cmd, index); if (c.cmd === 'loft' && c.args?.rot) turn(c.args); }
      if (c.args?.color && last?.isNew) out.scene.appearance[last.id] = c.args.color;
      const ops = out.operations.slice(before).map((o) => o.id);
      out.steps.push({ index, cmd: c.cmd, ops, note: out.operations.slice(before).find((o) => o.note)?.note ?? sceneNotes.get(index) ?? null });
    } catch (err) {
      out.operations.length = before;
      out.errors.push({ index, cmd: c.cmd, message: err.message });
      out.steps.push({ index, cmd: c.cmd, ops: [], error: err.message });
    }
  });
  out.steps.sort((a, b) => a.index - b.index);
  // Разбор собранной сборки (f4-2-3) и генерация параметрических createMove (f4-2-4).
  // Опорным (закреплённым) считается тело, которое входит в сопряжения только как неподвижное («with»).
  if (assemblyMates.length) {
    const alive = new Set(reg.filter((b) => !b.gone).map((b) => b.id));
    const mates = assemblyMates.filter((m) => alive.has(m.bodyA) && alive.has(m.bodyB));
    if (mates.length) {
      const asMoving = new Set(mates.map((m) => m.bodyB));
      const ground = mates.map((m) => m.bodyA).find((id) => !asMoving.has(id)) ?? mates[0].bodyA;
      // f4-2-4: замкнутый контур сопряжений. Попарные ходы выше — начальное приближение; совместный решатель
      // сводит Φ всех сопряжений сразу (ai-engineer/16 §3) и порождает стандартные операции createMove для
      // подвижных тел — полная совместимость с cad-doc.mjs и undo/redo. Дерево без контура решается попарно.
      const topology = mateGraph({ mates, fixed: ground });
      out.scene.assemblyTopology = { bodies: topology.bodies, order: topology.order, closedLoop: topology.closedLoop, edges: topology.edges.map((e) => ({ a: e.a, b: e.b, kind: e.kind, closesLoop: e.closesLoop })) };
      if (topology.closedLoop) {
        const bodies = reg.filter((b) => !b.gone).map((b) => ({ id: b.id, center: centerOf(b.box).map(r3) }));
        let gen = null;
        try { gen = generateAssemblyMoves({ mates, fixed: ground, variables: [...alive], bodies, tolerance: 1e-9 }); } catch (err) { out.scene.assemblyError = `замкнутый контур сопряжений: ${err.message}`; }
        if (gen) {
          out.scene.assemblyMoves = gen.moves.map((m) => ({ body: m.bodyId, norm: r3(m.norm), translate: m.translate.map(r3), rotateDeg: r3(m.rotateDeg) }));
          if (!gen.converged) out.scene.assemblyError = `замкнутый контур сопряжений не сошёлся: невязка ${gen.maxAbs.toPrecision(3)} мм (${gen.reason})`;
          else for (const m of gen.moves) {
            const b = reg.find((x) => x.id === m.bodyId && !x.gone);
            if (!b) continue;
            const center = centerOf(b.box).map(r3);
            const move = createMoveFromPose(m.pose, center);
            const id = newId(`${b.name}_assembly`);
            add({ id, operation: 'createMove', parameters: { solid: ref(b), translate: move.translate.map(r3), rotateDeg: r3(move.rotateDeg), axis: move.axis.map(r3), center, copy: false,
              assembly: { method: 'levenberg-marquardt', iterations: gen.iterations, residual: r3(gen.maxAbs) } }, note: `Сборка по замкнутому контуру: «${b.name}» по всем сопряжениям сразу` });
            b.box = poseBox(b.box, m.pose);
            Object.assign(b, { op: id, field: 'solids', index: 0 });
            for (const rec of assemblyMates) {
              if (rec.bodyA === b.id) rec.a = transformFrame(rec.a, m.pose);
              if (rec.bodyB === b.id) rec.b = transformFrame(rec.b, m.pose);
            }
          }
        }
      }
      const poses = {};
      for (const id of alive) poses[id] = identityPose();
      try {
        out.scene.assembly = analyzeAssembly({ poses, mates, fixed: ground });
      } catch (err) {
        out.scene.assembly = { error: err.message };
      }
    }
  }
  out.bodies = reg.filter((b) => !b.gone).map((b) => ({ id: b.id, name: b.name, last: b.op, field: b.field, index: b.index ?? 0, box: b.box, isNew: b.isNew }));
  // Пространственный аудит сборки (f4-3-2) — по готовому документу, один проход ядра. Запускается по запросу:
  // spatialAudit: true | { minVolume, criticalVolume, maxGap, only, ignorePairs, threadedPairs, rotations, clearances,
  // fovs: [{ apex, axis|target, halfAngleDeg, rangeMm, ignore }] (f4-3-4), disassembly: {...}, overlay: true (план подсветки).
  if (spatialAudit) {
    const opts = typeof spatialAudit === 'object' && spatialAudit ? spatialAudit : {};
    const doc = [...operations, ...out.operations];
    try {
      out.spatialAudit = auditClashClearance(doc, opts);
      if (opts.disassembly) {
        out.spatialAudit.disassembly = auditDisassemblyAccess(doc, opts.disassembly);
        out.spatialAudit.ok = !!out.spatialAudit.ok && !!out.spatialAudit.disassembly.ok;
      }
      if (opts.fovs?.length) {
        const fov = checkFov(doc, opts.fovs, opts);
        out.spatialAudit.fov = fov;
        if (out.spatialAudit.summary) out.spatialAudit.summary.fovIssues = fov.rows.filter((r) => !r.pass).length;
        out.spatialAudit.ok = !!out.spatialAudit.ok && !!fov.ok;
      }
      if (opts.overlay) {
        try {
          out.spatialOverlay = buildSpatialOverlay(out.spatialAudit, { ...opts, document: doc });
        } catch (err) {
          out.spatialOverlay = { ok: false, error: err?.message ?? String(err), layers: [] };
        }
      }
    } catch (err) {
      out.spatialAudit = { ok: false, error: err?.message ?? String(err), clashes: [], clearances: [], rotations: [] };
    }
  }
  // Кинематический стенд проворота механизмов (LabKinematics, f8-4-2): проворот кривошипно-коромыслового
  // механизма по φ = 0…360° с проверкой мёртвых точек и динамических коллизий звеньев. Запускается по запросу:
  // kinematics: { linkage: { ground, links: { crank, coupler, rocker } }, sweep: { stepDeg, minTransmissionDeg },
  // collisions: { minGap, width, jointRadius } }.
  if (kinematics) {
    try {
      out.kinematics = runKinematicsBench(typeof kinematics === 'object' ? kinematics : {});
    } catch (err) {
      out.kinematics = { ok: false, error: err?.message ?? String(err), verdict: 'error', rows: [] };
    }
  }
  return out;
}
