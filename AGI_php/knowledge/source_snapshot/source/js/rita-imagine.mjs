/**
 * Воображение Риты — руки (Rita/docs/30-IMAGINATION.md, D-230m). Мозг присылает образ rita-imagine/1: каркасы предметов
 * по частям, движения, связи картины мира и такты мысли. Здесь — только КАК: каркасные линии главной страницы
 * (assets/js/line-scene/wire.mjs), суставы, движение, живые связи и проигрывание тактов в темпе человека.
 *
 * Воображение — «эквалайзер» потока мышления: мысль проходит за миллисекунды, воображение показывает её ход так, чтобы
 * человек успел понять, и может отставать. Новые образы встают в очередь; когда очередь растёт, такты идут быстрее.
 * Чистые функции (buildPart, layoutScene, poseAt, schedule) не зависят от WebGL — их проверяет тест
 * Rita/tests/rita-imagine.test.mjs.
 */
import { Wire, createSmoothLines } from '../../assets/js/line-scene/wire.mjs';
import { visualHull, hullSegments } from './rita-imagine-hull.mjs';
import { keyframe, resample } from './rita-shape.mjs';
import { reconstructField, fieldMesh, taubin, blendColors } from './rita-reconstruct.mjs';
import { silhouetteShape } from './rita-imagine-sight.mjs';

const THREE_URL = 'https://cdn.jsdelivr.net/npm/three@0.180.0/build/three.module.js';
const TAU = Math.PI * 2;
// Палитра каркасов — оттенки линии с главной: у каждого образа свой, связи — светлее, пробелы знания — тёплым.
const PALETTE = [0x46d3e8, 0xffc98a, 0x9ceeb0, 0x9a9cff, 0x86a6ff, 0x54e6c4];
const KNOWN = 0xe8f4ff;
const GAP = 0xffb15c;
const LINK = 0x7fb4ff;
// Длительность тактов, мс: столько нужно человеку, чтобы увидеть шаг мысли.
const BEAT_MS = { hear: 1100, think: 800, see: 1000, part: 650, link: 520, move: 700, claim: 1000, say: 1400 };

/* ─────────── Чистые функции ─────────── */

/**
 * Часть каркаса → куски с суставом: { wire, pivot, joint, k }. Координаты части — доли габарита: x — длина (L), y —
 * высота (H, от земли), z — ширина (W); куски строятся относительно своей точки вращения (pivot), чтобы сустав вращал
 * их на месте: лапа — от плеча, крыло — от корня, колесо — вокруг оси.
 */
export function buildPart(part, [L, H, W]) {
  const [cx, cy, cz] = part.c, [sx, sy, sz] = part.s;
  const P = (u, v, w) => [u * L, v * H, w * W];
  const c = P(cx, cy, cz);
  const w = new Wire();
  let pivot = c;
  switch (part.prim) {
    case 'box':
      w.box(c[0], c[1], c[2], sx * L, sy * H, sz * W);
      if (/^(leg|arm)_/.test(part.joint)) pivot = [c[0], c[1] + sy * H / 2, c[2]];
      break;
    case 'ell': w.ellipsoid(c, sx * L / 2, sy * H / 2, sz * W / 2, 18, 1); break;
    case 'cyl': {
      const r = (sx * L + sz * W) / 4;
      w.tube([c[0], c[2]], r, r, c[1] - sy * H / 2, c[1] + sy * H / 2, 12, 3);
      break;
    }
    case 'cylx': {
      const ry = sy * H / 2, rz = sz * W / 2;
      for (const f of [-0.5, -0.25, 0, 0.25, 0.5]) w.ring('x', [c[0] + f * sx * L, c[1], c[2]], rz, 14, ry / (rz || 1));
      for (let i = 0; i < 8; i += 1) { const a = (i / 8) * TAU; w.seg([c[0] - sx * L / 2, c[1] + Math.sin(a) * ry, c[2] + Math.cos(a) * rz], [c[0] + sx * L / 2, c[1] + Math.sin(a) * ry, c[2] + Math.cos(a) * rz]); }
      break;
    }
    case 'cone': {
      const r = (sx * L + sz * W) / 4, apex = [c[0], c[1] + sy * H, c[2]];
      w.ring('y', c, r, 14);
      for (let i = 0; i < 8; i += 1) { const a = (i / 8) * TAU; w.seg([c[0] + Math.cos(a) * r, c[1], c[2] + Math.sin(a) * r], apex); }
      break;
    }
    case 'conex': {
      const r = sy * H / 2, apex = [c[0] + sx * L, c[1], c[2]];
      w.ring('x', c, r, 10);
      for (let i = 0; i < 6; i += 1) { const a = (i / 6) * TAU; w.seg([c[0], c[1] + Math.sin(a) * r, c[2] + Math.cos(a) * r], apex); }
      break;
    }
    case 'disc': {
      const r = sy * H / 2, t = sz * W / 2;
      for (const d of [-t, t]) w.ring('z', [c[0], c[1], c[2] + d], r, 18);
      for (let i = 0; i < 6; i += 1) { const a = (i / 6) * TAU; w.seg([c[0], c[1], c[2]], [c[0] + Math.cos(a) * r, c[1] + Math.sin(a) * r, c[2]]); }
      w.ring('z', c, r * 0.18, 8);
      break;
    }
    case 'seg': w.seg(c, P(cx + sx, cy + sy, cz + sz)); break;
    case 'tri': {
      const a = P(cx + sx / 2, cy, cz), b = P(cx - sx / 2, cy, cz), t = P(cx, cy + sy, cz + sz);
      w.path([a, b, t], true).seg(c, t);
      break;
    }
    case 'fin': {
      const b = P(cx + sx, cy + sy / 2, cz), d = P(cx + sx, cy - sy / 2, cz);
      w.path([c, b, d], true);
      break;
    }
    case 'rays': {
      const r1 = sx * L, r2 = sy * L;
      for (let i = 0; i < 12; i += 1) {
        const a = (i / 12) * TAU;
        w.seg([c[0] + Math.cos(a) * r1, c[1] + Math.sin(a) * r1, c[2]], [c[0] + Math.cos(a) * r2, c[1] + Math.sin(a) * r2, c[2]]);
        w.seg([c[0], c[1] + Math.sin(a) * r1, c[2] + Math.cos(a) * r1], [c[0], c[1] + Math.sin(a) * r2 * 0.85, c[2] + Math.cos(a) * r2 * 0.85]);
      }
      break;
    }
    case 'roof': {
      const x = sx * L / 2, z = sz * W / 2, top = c[1] + sy * H;
      const base = [[c[0] - x, c[1], c[2] - z], [c[0] + x, c[1], c[2] - z], [c[0] + x, c[1], c[2] + z], [c[0] - x, c[1], c[2] + z]];
      const r0 = [c[0] - x, top, c[2]], r1 = [c[0] + x, top, c[2]];
      w.path(base, true).seg(r0, r1).seg(base[0], r0).seg(base[3], r0).seg(base[1], r1).seg(base[2], r1);
      break;
    }
    case 'chain': {
      // Гибкое тело — звенья: каждое — свой кусок, по ним бежит волна.
      const K = 10, out = [];
      for (let k = 0; k < K; k += 1) {
        const x0 = (cx - sx / 2 + (k / K) * sx) * L, x1 = (cx - sx / 2 + ((k + 1) / K) * sx) * L;
        const rad = (i) => (sy * H / 2) * (1 - 0.5 * Math.abs(i / (K - 1) - 0.4));
        // Звено — короткая труба от своего кольца до кольца соседа: звенья смыкаются, силуэт тела цельный.
        const piece = new Wire().ring('x', [0, 0, 0], rad(k), 10).ring('x', [x1 - x0, 0, 0], rad(Math.min(k + 1, K - 1)), 10).seg([0, 0, 0], [x1 - x0, 0, 0]);
        out.push({ wire: piece, pivot: [x0, c[1], c[2]], joint: part.joint, k });
      }
      return out;
    }
    default: w.box(c[0], c[1], c[2], sx * L, sy * H, sz * W);
  }
  // Координаты — относительно точки вращения.
  for (let i = 0; i < w.p.length; i += 3) { w.p[i] -= pivot[0]; w.p[i + 1] -= pivot[1]; w.p[i + 2] -= pivot[2]; }
  return [{ wire: w, pivot, joint: part.joint, k: 0 }];
}

/**
 * Настоящий контур (глаз-учитель, D-232m) → отрезки сцены: контур спереди и сзади (толщина — доля ширины), перемычки,
 * штриховка маски — горизонтали внутри контура, как пиксели маски у нейросети, и бегущая строка «взгляда» (scan, 0…1).
 * gait — шаг: нижняя часть силуэта (лапы, ноги) качается, передняя и задняя половины — в противофазе. Точки — доли
 * рамки (u вправо, v вверх). → Float32Array отрезков (по 6 чисел).
 */
export function contourSegments(points, [L, H, W], { gait = 0, scan = null, hatch = 7 } = {}) {
  const legs = 0.38;
  const at = ([u, v]) => {
    const k = v < legs ? (legs - v) / legs : 0;
    const dx = k ? gait * L * 0.22 * k * (u < 0.5 ? 1 : -1) : 0;
    return [(u - 0.5) * L + dx, v * H];
  };
  const pts = points.map(at);
  const out = [];
  const z = W * 0.3;
  const n = pts.length;
  for (let i = 0; i < n; i++) {
    const [x1, y1] = pts[i], [x2, y2] = pts[(i + 1) % n];
    out.push(x1, y1, z, x2, y2, z, x1, y1, -z, x2, y2, -z);
    if (i % 3 === 0) out.push(x1, y1, z, x1, y1, -z);
  }
  // Горизонталь на высоте v: пересечения с контуром попарно — отрезки внутри маски.
  const fill = (v) => {
    const y = v * H, xs = [];
    for (let i = 0; i < n; i++) {
      const [x1, y1] = pts[i], [x2, y2] = pts[(i + 1) % n];
      if ((y1 <= y && y2 > y) || (y2 <= y && y1 > y)) xs.push(x1 + ((y - y1) / (y2 - y1)) * (x2 - x1));
    }
    xs.sort((a, b) => a - b);
    for (let i = 0; i + 1 < xs.length; i += 2) out.push(xs[i], y, 0, xs[i + 1], y, 0);
  };
  for (let k = 1; k <= hatch; k++) fill(k / (hatch + 1));
  if (scan != null) fill(Math.min(0.995, Math.max(0.005, scan)));
  return new Float32Array(out);
}

const dims = (o) => o.size.map((v) => Math.max(0.02, v / 1000));   // мм → м: [L, W, H]

/** Текстура ядра (RGBA base64) → { w, h, px }; цвет точки (u, v) или null вне маски. */
function decodeTexture(t) {
  if (!t?.rgba) return null;
  const bin = typeof atob === 'function' ? atob(t.rgba) : Buffer.from(t.rgba, 'base64').toString('binary');
  const px = new Uint8Array(bin.length);
  for (let i = 0; i < bin.length; i++) px[i] = bin.charCodeAt(i);
  return { w: t.w, h: t.h, px };
}
const sampleTexture = (tex, u, v) => {
  if (!tex) return null;
  const x = Math.min(tex.w - 1, Math.max(0, Math.floor(u * tex.w))), y = Math.min(tex.h - 1, Math.max(0, Math.floor((1 - v) * tex.h))), i = (y * tex.w + x) * 4;
  return tex.px[i + 3] > 0 ? [tex.px[i] / 255, tex.px[i + 1] / 255, tex.px[i + 2] / 255] : null;
};

/**
 * Восстановленная модель (D-234m, поле расстояний — D-235m): увиденные снимки понятия — контуры с текстурами; стороны
 * ядра с известным углом (сбоку — 0°, спереди — 90°) задают начало, углы остальных Рита находит сама; поверхность — по
 * нулю поля расстояний, сглаживание Таубина, цвет — смешение снимков. Облако точек — вершины поверхности.
 * → { mesh, col, points, pcol, yaws, S, used, dropped } или null
 */
export function reconstructModel(o, n = 48) {
  const views = [];
  for (const c of o.core ?? []) if (c.pose && (c.view === 'side' || c.view === 'front') && !views.some((v) => v.known === c.view))
    views.push({ shape: c.shape, aspect: c.aspect, yaw: c.view === 'side' ? 0 : 90, known: c.view, texture: decodeTexture(c.texture) });
  for (const sn of o.seen ?? []) {
    const shape = sn.points?.length >= 3 ? resample(sn.points) : null;
    if (shape) views.push({ shape, aspect: sn.aspect, texture: decodeTexture(sn.texture) });
  }
  if (views.length < 2) return null;
  // Симметрия тела (снимок под θ даёт и под −θ) помогает, когда снимков мало; при многих — удваивает ошибки углов.
  const r = reconstructField(views, { n, symmetric: views.length <= 3 });
  const raw = fieldMesh(r.field, n, r.S);
  if (!raw.tri.length) return null;
  const mesh = taubin(raw, 12);
  const vs = r.used.map((i) => ({ ...views[i], yaw: r.yaws[i], center: r.centers[i] }));
  const col = blendColors(mesh, vs);
  return { mesh, col, points: mesh.pos, pcol: col, yaws: r.used.map((i) => r.yaws[i]), S: r.S, used: r.used, dropped: r.dropped };
}

/**
 * Модель из ядра образов (D-233m): по каждой стороне — ключевые позы (средние формы); главная сторона — та, что видели
 * чаще; стороны, которых не видели, — силуэт каркаса. → { keys: { side, front, top }, main, textures, palette, dims }
 */
export function coreModel(o, [L0, H, W0]) {
  const by = {};
  for (const c of o.core ?? []) (by[c.view] ??= []).push(c);
  const seenViews = Object.keys(by);
  const main = seenViews.sort((a, b) => by[b].reduce((s, c) => s + c.n, 0) - by[a].reduce((s, c) => s + c.n, 0))[0];
  // Пропорции — из увиденного: длина по стороне, ширина по виду спереди.
  const L = by.side ? H * by.side[0].aspect : by.top && by.front ? W0 * by.top[0].aspect : L0;
  const W = by.front ? H * by.front[0].aspect : W0;
  const keys = {}, textures = {};
  for (const v of ['side', 'front', 'top']) {
    if (by[v]) { keys[v] = by[v].map((c) => c.shape); textures[v] = decodeTexture(by[v][0].texture); }
    else { const s = silhouetteShape(o.parts, [L * 1000, W * 1000, H * 1000], v); if (s) keys[v] = [s]; }
  }
  return { keys, main, textures, palette: (o.core.find((c) => c.palette?.length)?.palette ?? []), dims: [L, H, W] };
}

/**
 * Отрезки и цвета модели ядра в момент phase (0…1 — по кругу ключевых поз главной стороны): оболочка из форм сторон,
 * цвет точки — из текстуры увиденной стороны, иначе — из палитры. → { pos: Float32Array, col: Float32Array }
 */
export function coreSegments(model, phase = 0, n = 22) {
  const views = {};
  for (const v of Object.keys(model.keys)) views[v] = v === model.main ? keyframe(model.keys[v], phase) : model.keys[v][0];
  const vox = visualHull(views, n);
  const pos = hullSegments(vox, n, model.dims);
  const [L, H, W] = model.dims;
  const pal = model.palette.map((h) => [parseInt(h.slice(1, 3), 16) / 255, parseInt(h.slice(3, 5), 16) / 255, parseInt(h.slice(5, 7), 16) / 255]);
  const col = new Float32Array(pos.length);
  for (let i = 0; i < pos.length; i += 3) {
    const fx = pos[i] / L + 0.5, fy = pos[i + 1] / H, fz = pos[i + 2] / W + 0.5;
    const c = sampleTexture(model.textures.side, fx, fy) ?? sampleTexture(model.textures.front, fz, fy) ?? sampleTexture(model.textures.top, fx, fz) ?? pal[0] ?? [0.7, 0.85, 1];
    col[i] = c[0]; col[i + 1] = c[1]; col[i + 2] = c[2];
  }
  return { pos, col };
}

/**
 * Расстановка образов (метры, Y вверх): на земле — в ряд по X; в небе — высоко и далеко за сценой; «кошка на столе» —
 * сверху стола; погоня — убегающий впереди догоняющего. → Map id → { base, L, H, W, top }
 */
export function layoutScene(scene) {
  const lay = new Map();
  let x = 0, ground = 0;
  for (const o of scene.objects) {
    const [L0, W, H] = dims(o);
    // Увиденный контур задаёт пропорции: высота — обычная для понятия, длина — по рамке контура.
    const L = (o.seen?.length ?? 0) + (o.core?.length ?? 0) >= 2 && o.seen?.length ? H * Math.max(...o.seen.map((x) => x.aspect), ...(o.core ?? []).map((c) => c.aspect)) * 0.9
      : o.core?.length ? coreModel(o, [L0, H, W]).dims[0] : o.contour?.aspect ? H * o.contour.aspect : L0;
    ground = Math.max(ground, L, H);
    if (o.place === 'sky') continue;
    const step = Math.max(L, 0.4);
    lay.set(o.id, { base: [x + step / 2, o.place === 'air' ? H * 2 : 0, 0], L, H, W });
    x += step * 1.8;
  }
  // Ряд — по центру сцены.
  const shift = x > 0 ? -(x - Math.max(...[...lay.values()].map((l) => l.L), 0.4) * 1.8) / 2 - Math.max(...[...lay.values()].map((l) => l.L), 0.4) / 2 : 0;
  for (const l of lay.values()) l.base[0] += shift;
  for (const o of scene.objects) {
    if (o.place !== 'sky') continue;
    const [L, W, H] = dims(o);
    const far = Math.max(ground * 4, 6);
    lay.set(o.id, { base: [0, far * 0.55, -far], L, H, W, sky: true });
  }
  // Место без движения: «на», «под», «над», «в», «у».
  for (const o of scene.objects) {
    if (!o.rel) continue;
    const a = lay.get(o.id), b = lay.get(o.rel.to);
    if (!a || !b) continue;
    const top = b.base[1] + b.H;
    const at = { on: [b.base[0], top, b.base[2]], above: [b.base[0], top + a.H * 1.5, b.base[2]], under: [b.base[0], 0, b.base[2]],
      in: [b.base[0], b.base[1] + b.H * 0.2, b.base[2]], beside: [b.base[0] + (b.L + a.L) * 0.6, 0, b.base[2]],
      behind: [b.base[0], 0, b.base[2] - (b.W + a.W)], front: [b.base[0], 0, b.base[2] + (b.W + a.W)] }[o.rel.how];
    if (at) a.base = at;
  }
  // Место из сцены процесса (плеер воображения, RitaPlayer): координаты в метрах уже посчитаны мозгом.
  for (const o of scene.objects) if (o.at && lay.get(o.id)) lay.get(o.id).base = [...o.at];
  for (const m of scene.motions ?? []) {
    if (m.target == null) continue;
    const a = lay.get(m.obj), b = lay.get(m.target);
    if (!a || !b) continue;
    if (m.motion === 'rest' || m.motion === 'land') a.base = [b.base[0], b.base[1] + b.H, b.base[2]];
    if (m.motion === 'chase') { b.base = [a.base[0] + Math.max(a.L * 4, 1.2), b.base[1], a.base[2]]; }
  }
  for (const l of lay.values()) l.top = l.base[1] + l.H;
  return lay;
}

/** Ход по кругу 0…1 за период p секунд. */
const cyc = (t, p) => ((t % p) + p) % p / p;

/**
 * Поза образа в момент t (секунды от начала его движения; null — движение ещё не началось): положение, поворот,
 * масштаб, углы суставов, «теплота» (закат). Одинаковый вход — одинаковая поза.
 */
export function poseAt(scene, lay, id, t, phase = 0) {
  const l = lay.get(id);
  const pose = { pos: [...l.base], yaw: 0, scale: 1, joints: {}, warm: 0 };
  const breathe = Math.sin(TAU * 0.3 * ((t ?? 0) + phase));
  pose.joints.body = breathe * 0.025;
  pose.joints.tail = Math.sin(TAU * 0.5 * ((t ?? 0) + phase)) * 0.2;
  const own = (scene.motions ?? []).find((m) => m.obj === id);
  if (!own || t == null) return pose;
  const gait = (f, a) => {
    const s = Math.sin(TAU * f * (t + phase));
    Object.assign(pose.joints, { leg_a: s * a, leg_b: -s * a, arm_a: -s * a * 0.8, arm_b: s * a * 0.8, head: Math.sin(TAU * 2 * f * (t + phase)) * 0.15, tail: s * 0.4 });
  };
  const flap = (f, a) => { const s = Math.sin(TAU * f * (t + phase)); pose.joints.wing_l = s * a; pose.joints.wing_r = s * a; pose.joints.leg_a = 0.6; pose.joints.leg_b = 0.6; };
  const span = Math.max(l.L * 5, 1.5);
  const u = cyc(t, 6);
  const motion = own.motion === 'flee' ? own.how : own.motion;
  switch (motion) {
    case 'walk': gait(1.4, 0.45); pose.pos[0] += (u - 0.5) * span; break;
    case 'run': gait(2.8, 0.75); pose.pos[0] += (u - 0.5) * span * 1.8; break;
    case 'fly': flap(3, 0.8); pose.pos[0] += (u - 0.5) * span * 1.6; pose.pos[1] += l.H * 2.2 + Math.sin(TAU * 0.5 * t) * l.H * 0.4; break;
    case 'swim': pose.joints.fin = Math.sin(TAU * 1.5 * t) * 0.6; pose.yaw = Math.sin(TAU * 1.5 * t) * 0.12; pose.pos[0] += (u - 0.5) * span; pose.pos[1] += l.H * 0.3; break;
    case 'drive': case 'roll': pose.pos[0] += (u - 0.5) * span * 1.4; pose.joints.wheel = -((u - 0.5) * span * 1.4) / Math.max(l.H * 0.2, 0.05); pose.joints.spin = pose.joints.wheel; break;
    case 'jump': pose.pos[0] += (u - 0.5) * span; pose.pos[1] += Math.abs(Math.sin(Math.PI * u * 4)) * l.H * 1.4; gait(0.5, 0.3); break;
    case 'set': case 'rise': {
      const v = cyc(t, 8), k = motion === 'set' ? v : 1 - v;
      pose.pos[1] = l.base[1] * (1 - k) - l.H * 0.9 * k;
      pose.pos[0] += (k - 0.5) * l.base[1] * 0.6;
      pose.warm = Math.min(1, k * 1.4);
      pose.joints.rays = t * 0.3; pose.joints.raysScale = 1 - 0.4 * k;
      break;
    }
    case 'fall': { const v = cyc(t, 3); pose.pos[1] += Math.max(0, (1 - v * v * 1.3)) * l.H * 3; break; }
    case 'land': { const v = Math.min(1, cyc(t, 7) * 1.6); flap(v < 1 ? 3 : 0.4, v < 1 ? 0.8 : 0.1); pose.pos[0] += (1 - v) * -span; pose.pos[1] += (1 - v) * l.H * 3; break; }
    case 'track': {
      // Траектория процесса (RitaPlayer): точки {t, p} в метрах; между точками — линейно, после конца — пауза и повтор.
      const path = own.path ?? [];
      if (!path.length) break;
      const end = path.at(-1).t, tt = t % (end + 2);
      let k = path.findIndex((q) => q.t >= tt);
      if (k < 0) k = path.length - 1;
      const a = path[Math.max(0, k - 1)], b = path[k];
      const s = b.t > a.t ? Math.min(1, Math.max(0, (tt - a.t) / (b.t - a.t))) : 1;
      pose.pos = a.p.map((v, i) => v + (b.p[i] - v) * s);
      pose.joints.wheel = -pose.pos[0] / Math.max(l.H * 0.2, 0.05); pose.joints.spin = pose.joints.wheel;
      break;
    }
    case 'shine': pose.joints.rays = t * 0.4; pose.joints.raysScale = 1 + Math.sin(TAU * 0.6 * t) * 0.15; break;
    case 'grow': pose.scale = 0.25 + 0.75 * cyc(t, 6); break;
    case 'spin': pose.yaw = t * 1.2; break;
    case 'sway': pose.joints.crown = Math.sin(TAU * 0.4 * t) * 0.12; break;
    case 'sit': case 'lie': case 'stand': case 'rest': pose.joints.head = Math.sin(TAU * 0.2 * t) * 0.1; break;
    case 'chase': case 'approach': case 'eat': {
      const target = own.target != null ? lay.get(own.target) : null;
      if (motion === 'chase') { gait(2.8, 0.75); pose.pos[0] += u * span * 1.8 + (target ? (target.base[0] - l.base[0]) * u * 0.85 : 0); }
      else { gait(1.4, 0.45); const v = Math.min(1, cyc(t, 6) * 1.5); pose.pos[0] = l.base[0] - span * 0.6 * (1 - v) + (target ? (target.base[0] - l.base[0] - (target.L + l.L) * 0.55) * v : 0); if (v >= 1) gait(0.2, 0.05); }
      if (motion === 'eat') pose.joints.head = Math.sin(TAU * 1.2 * t) * 0.35;
      break;
    }
    case 'orbit': {
      const target = own.target != null ? lay.get(own.target) : l;
      const r = Math.max(target.L, target.H) * 1.6 + l.L, a = t * 0.6;
      pose.pos = [target.base[0] + Math.cos(a) * r, target.base[1] + target.H / 2, target.base[2] + Math.sin(a) * r];
      break;
    }
    default: break;
  }
  // Убегающий движется вместе с погоней и уходит вверх, если улетает.
  if (own.motion === 'flee') { pose.pos[0] = l.base[0] + u * span * 1.8; if (own.how === 'fly') pose.pos[1] = l.base[1] + u * l.H * 6; }
  return pose;
}

/**
 * Расписание тактов: каждому — начало и длительность (мс). Отстающее воображение (очередь из backlog образов) идёт
 * быстрее, но не быстрее, чем человек успевает заметить шаг.
 */
export function schedule(beats, backlog = 0) {
  const k = backlog > 0 ? Math.max(0.35, 1 / (1 + backlog * 0.8)) : 1;
  let at = 0;
  return beats.map((b) => { const dur = Math.round((BEAT_MS[b.t] ?? 600) * k); const s = { beat: b, at, dur }; at += dur; return s; });
}

/* ─────────── Сцена ─────────── */

/**
 * Сцена воображения в элементе host. → { show(scene), clear(), destroy(), state() }
 * show() ставит образ в очередь: такты текущего образа доигрываются, потом начинается следующий.
 */
export function createImagination(host, { onBeat = () => {} } = {}) {
  const queue = [];
  let THREE = null, ready = null, current = null, destroyed = false;
  const overlay = document.createElement('div');
  overlay.className = 'imagine-labels';
  const ticker = document.createElement('div');
  ticker.className = 'imagine-ticker';
  host.append(overlay, ticker);

  ready = (async () => {
    THREE = await import(THREE_URL);
    const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'low-power' });
    renderer.setClearColor(0x000000, 0);
    renderer.localClippingEnabled = true;
    host.prepend(renderer.domElement);
    const scene = new THREE.Scene();
    scene.fog = new THREE.Fog(0x050914, 30, 160);
    // Свет — для восстановленных моделей (D-235m): освещённая поверхность читается как объём; линии каркасов свет не меняет.
    scene.add(new THREE.HemisphereLight(0xe4edff, 0x3a2c22, 1.25));
    const sun = new THREE.DirectionalLight(0xffffff, 1.7); sun.position.set(2.5, 4, 3); scene.add(sun);
    const camera = new THREE.PerspectiveCamera(34, 1, 0.05, 2000);
    const smooth = createSmoothLines(THREE);
    const view = { yaw: -0.55, yaw0: -0.55, pitch: 0.32, dist: 6, target: new THREE.Vector3(), drag: null, auto: true };
    const resize = () => {
      const w = host.clientWidth || 1, h = host.clientHeight || 1, dpr = Math.min(window.devicePixelRatio || 1, 2);
      renderer.setPixelRatio(dpr); renderer.setSize(w, h, false);
      camera.aspect = w / h; camera.updateProjectionMatrix();
      smooth.setSize(w * dpr, h * dpr, dpr);
    };
    new ResizeObserver(resize).observe(host); resize();
    const el = renderer.domElement;
    el.addEventListener('pointerdown', (e) => { view.drag = [e.clientX, e.clientY, view.yaw, view.pitch]; view.auto = false; el.setPointerCapture(e.pointerId); });
    el.addEventListener('pointermove', (e) => { if (!view.drag) return; view.yaw = view.drag[2] - (e.clientX - view.drag[0]) * 0.008; view.pitch = Math.max(-0.1, Math.min(1.3, view.drag[3] + (e.clientY - view.drag[1]) * 0.006)); });
    el.addEventListener('pointerup', () => { view.drag = null; });
    el.addEventListener('wheel', (e) => { e.preventDefault(); view.dist *= Math.exp(e.deltaY * 0.001); }, { passive: false });
    const loop = (now) => {
      if (destroyed) return;
      if (current) frame(current, now);
      if (view.auto) view.yaw = view.yaw0 + Math.sin(now / 9000) * 0.45;
      const c = view.target;
      camera.position.set(c.x + Math.sin(view.yaw) * Math.cos(view.pitch) * view.dist, c.y + Math.sin(view.pitch) * view.dist, c.z + Math.cos(view.yaw) * Math.cos(view.pitch) * view.dist);
      camera.lookAt(c);
      smooth.sync(scene);
      renderer.render(scene, camera);
      if (current) placeLabels(current, camera);
      requestAnimationFrame(loop);
    };
    requestAnimationFrame(loop);
    return { renderer, scene, camera, view };
  })();

  const mat = (color, opacity) => new THREE.LineBasicMaterial({ color, transparent: true, opacity, fog: true });
  const label = (text, cls) => { const d = document.createElement('div'); d.className = 'imagine-label ' + (cls || ''); d.textContent = text; d.hidden = true; overlay.append(d); return d; };

  /** Построить образ: каркасы (скрыты до своего такта), связи, подписи. */
  function mount(img, ctx) {
    const root = new THREE.Group();
    ctx.scene.add(root);
    const lay = layoutScene(img);
    const objs = new Map();
    img.objects.forEach((o, oi) => {
      const l = lay.get(o.id);
      const color = PALETTE[oi % PALETTE.length];
      const copies = [];
      for (let k = 0; k < (o.count || 1); k += 1) {
        const g = new THREE.Group();
        g.visible = false;
        const pieces = [];
        const rec = o.seen?.length ? reconstructModel(o) : null;
        if (rec) {
          // Восстановленная модель (D-234m) проявляется шагами алгоритма: лучи от снимков → облако точек → поверхность.
          const H = l.H, rg = new THREE.Group(); rg.scale.setScalar(H);
          const R = rec.S * 1.6, rays = [];
          for (const y of rec.yaws) { const t = (y * Math.PI) / 180, dx = -Math.sin(t), dz = Math.cos(t);
            for (const [a, b] of [[-0.35, 0.15], [0.35, 0.15], [-0.35, 0.85], [0.35, 0.85], [0, 0.5]]) rays.push(dx * R + Math.cos(t) * a * rec.S, b, dz * R + Math.sin(t) * a * rec.S, 0, 0.5, 0); }
          const rayGeo = new THREE.BufferGeometry().setAttribute('position', new THREE.Float32BufferAttribute(rays, 3));
          const rayMat = new THREE.LineBasicMaterial({ color: 0x9fc4ff, transparent: true, opacity: 0, fog: true });
          const rl = new THREE.LineSegments(rayGeo, rayMat); rl.userData.raw = true; rg.add(rl);
          const pg = new THREE.BufferGeometry().setAttribute('position', new THREE.Float32BufferAttribute(rec.points, 3)).setAttribute('color', new THREE.Float32BufferAttribute(rec.pcol, 3));
          const pMat = new THREE.PointsMaterial({ size: 2.2, sizeAttenuation: false, vertexColors: true, transparent: true, opacity: 0 });
          rg.add(new THREE.Points(pg, pMat));
          const mg = new THREE.BufferGeometry().setAttribute('position', new THREE.Float32BufferAttribute(rec.mesh.pos, 3))
            .setAttribute('normal', new THREE.Float32BufferAttribute(rec.mesh.nrm, 3)).setAttribute('color', new THREE.Float32BufferAttribute(rec.col, 3));
          mg.setIndex(new THREE.BufferAttribute(rec.mesh.tri, 1));
          const mMat = new THREE.MeshLambertMaterial({ vertexColors: true, transparent: true, opacity: 0, side: THREE.DoubleSide, fog: true });
          rg.add(new THREE.Mesh(mg, mMat));
          // Сетка полигонов видна только пока поверхность натягивается, потом гаснет.
          const wMat = new THREE.LineBasicMaterial({ color: 0xe8f4ff, transparent: true, opacity: 0, fog: true });
          const wl = new THREE.LineSegments(new THREE.WireframeGeometry(mg), wMat); wl.userData.raw = true; rg.add(wl);
          g.add(rg);
          pieces.push({ group: rg, recon: { rayMat, pMat, mMat, wMat }, joint: 'recon', n: 0, mat: wMat, base: 0xffffff, part: { gap: false } });
        } else if (o.core?.length) {
          // Модель из ядра образов: объём из средних форм сторон, цвет — из текстуры увиденного, позы — ключевые кадры.
          const model = coreModel(o, [l.L, l.H, l.W]);
          const first = coreSegments(model, 0);
          const cap = Math.max(first.pos.length * 2, 3000);
          const geo = new THREE.BufferGeometry()
            .setAttribute('position', new THREE.Float32BufferAttribute(new Float32Array(cap), 3))
            .setAttribute('color', new THREE.Float32BufferAttribute(new Float32Array(cap), 3));
          const m = new THREE.LineBasicMaterial({ vertexColors: true, transparent: true, opacity: 0.95, fog: true });
          const ls = new THREE.LineSegments(geo, m);
          ls.userData.raw = true;
          ls.frustumCulled = false;
          g.add(ls);
          pieces.push({ group: ls, core: model, joint: 'core', n: 0, mat: m, base: 0xffffff, part: { gap: false }, at: -1, phase: -1 });
        } else if (o.contour?.points?.length >= 3) {
          // Настоящий контур вместо каркаса: одна линия с меняющейся геометрией (шаг, штриховка, бегущая строка).
          const first = contourSegments(o.contour.points, [l.L, l.H, l.W], { scan: 0.5 });
          const geo = new THREE.BufferGeometry().setAttribute('position', new THREE.Float32BufferAttribute(new Float32Array(first.length + 600), 3));
          const m = mat(color, 0.95);
          const ls = new THREE.LineSegments(geo, m);
          ls.userData.raw = true;
          ls.frustumCulled = false;
          g.add(ls);
          pieces.push({ group: ls, contour: o.contour.points, joint: 'contour', n: 0, mat: m, base: m.color.getHex(), part: { gap: false } });
        } else for (const p of o.parts) for (const piece of buildPart(p, [l.L, l.H, l.W])) {
          const pg = new THREE.Group();
          pg.position.set(...piece.pivot);
          const m = mat(p.gap ? GAP : p.known ? KNOWN : color, p.gap ? 0.55 : p.known ? 0.95 : 0.8);
          // Небесный образ заходит за край земли: ниже горизонта его не видно.
          if (l.sky) m.clippingPlanes = [new THREE.Plane(new THREE.Vector3(0, 1, 0), 0)];
          const ls = new THREE.LineSegments(piece.wire.geometry(THREE), m);
          pg.add(ls);
          g.add(pg);
          pieces.push({ group: pg, pivot: piece.pivot, joint: piece.joint, k: piece.k, n: p.n, mat: m, base: m.color.getHex(), part: p });
        }
        root.add(g);
        copies.push({ group: g, pieces, offset: k === 0 ? [0, 0, 0] : [-(k % 2 ? 1 : 1.6) * l.L * 1.7 * Math.ceil(k / 2), l.H * 0.4 * (k % 2 ? 1 : -1), (k % 2 ? 1 : -1) * l.W * 1.5], phase: k * 0.37 });
      }
      objs.set(o.id, { o, l, copies, color, label: label(o.name, 'obj'), shown: 0, partLabels: new Map() });
    });
    // Связи: узлы вокруг образа (кольцо), линии от части каркаса или от вершины образа; между образами — дуга.
    const links = img.links.map((ln, i) => {
      const from = objs.get(ln.from);
      const line = new THREE.LineSegments(new THREE.BufferGeometry().setAttribute('position', new THREE.Float32BufferAttribute(new Float32Array(ln.to_obj ? 16 * 6 : 6), 3)), mat(LINK, 0.7));
      line.userData.raw = true;
      line.visible = false;
      root.add(line);
      const pulse = new THREE.Points(new THREE.BufferGeometry().setAttribute('position', new THREE.Float32BufferAttribute(new Float32Array(3), 3)),
        new THREE.PointsMaterial({ color: 0xe8f4ff, size: 5, sizeAttenuation: false, transparent: true, opacity: 0.95 }));
      pulse.visible = false;
      root.add(pulse);
      let node = null;
      if (!ln.to_obj) {
        const own = img.links.filter((x) => x.from === ln.from && !x.to_obj);
        const k = own.indexOf(ln), n = own.length;
        const R = Math.max(from.l.L, from.l.H, from.l.W) * 1.25 + 0.35;
        const a = -Math.PI * 0.85 + (n > 1 ? (k / (n - 1)) * Math.PI * 1.7 : 0);
        node = { off: [Math.cos(a) * R, from.l.H * 0.9 + R * 0.35 + (k % 3) * R * 0.12, Math.sin(a) * R * 0.6] };
        const s = Math.max(0.025, R * 0.035);
        const w = new Wire().path([[s, 0, 0], [0, s, 0], [-s, 0, 0], [0, -s, 0]], true).seg([0, s, 0], [0, 0, s]).seg([0, -s, 0], [0, 0, s]).seg([s, 0, 0], [0, 0, s]).seg([-s, 0, 0], [0, 0, s]);
        node.mesh = new THREE.LineSegments(w.geometry(THREE), mat(ln.read === false ? 0x5f88cd : LINK, 0.9));
        node.mesh.visible = false;
        root.add(node.mesh);
      }
      const text = ln.to_obj ? ln.label : ln.label + ' · ' + ln.name;
      return { ln, i, line, pulse, node, label: label(text, ln.to_obj ? 'arc' : 'node'), shown: null, hot: 0 };
    });
    // Камера — на весь образ, с запасом на движение.
    let ext = 0.6;
    for (const l of lay.values()) ext = Math.max(ext, l.sky ? 0 : Math.max(l.L, l.H) * (img.motions?.length ? 3 : 2.4), l.sky ? Math.hypot(l.base[1], l.base[2]) * 0.9 : 0);
    ctx.view.dist = ext * 1.15 + 0.4;
    ctx.view.target.set(0, Math.min(ext * 0.25, 4), 0);
    ctx.view.pitch = 0.32;
    // Образ в небе (солнце, облако): взгляд — между землёй и небом, чуть снизу, чтобы видеть горизонт.
    const sky = [...lay.values()].find((l) => l.sky);
    if (sky) {
      const ground = Math.max(0.6, ...[...lay.values()].filter((l) => !l.sky).map((l) => Math.max(l.L, l.H) * 3));
      ctx.view.target.set(0, sky.base[1] * 0.5, sky.base[2] * 0.5);
      ctx.view.dist = Math.max(ground * 1.2, Math.abs(sky.base[2]) * 1.45);
      ctx.view.pitch = 0.1;
    }
    ctx.view.yaw0 = -0.45;
    ctx.view.auto = true;
    // Земля: сетка как на главной; в небе — горизонт; в воде — волны.
    const g = new Wire(), size = Math.max(ext * 3, 4), step = size / 16;
    for (let i = -8; i <= 8; i += 1) { g.seg([i * step, 0, -size / 2], [i * step, 0, size / 2]); g.seg([-size / 2, 0, i * step], [size / 2, 0, i * step]); }
    if (img.objects.some((o) => o.place === 'sky')) g.seg([-size * 4, 0, -size * 1.5], [size * 4, 0, -size * 1.5]);
    root.add(new THREE.LineSegments(g.geometry(THREE), mat(img.ground === 'water' ? 0x36b6f0 : 0x2f5c95, 0.22)));
    return { img, root, lay, objs, links, start: performance.now(), plan: schedule(img.beats ?? [], queue.length), beat: -1, moveAt: new Map() };
  }

  /** Кадр: такты по расписанию, позы, связи. */
  function frame(cur, now) {
    const t = now - cur.start;
    while (cur.beat + 1 < cur.plan.length && cur.plan[cur.beat + 1].at <= t) { cur.beat += 1; apply(cur, cur.plan[cur.beat].beat, now); }
    const done = cur.beat >= cur.plan.length - 1 && t > (cur.plan.at(-1)?.at ?? 0) + (cur.plan.at(-1)?.dur ?? 0);
    if (done && queue.length) { next(); return; }
    for (const [id, ob] of cur.objs) {
      if (!ob.shown) continue;
      const k = Math.min(1, (now - ob.shown) / 700);
      const mStart = [...cur.moveAt.entries()].find(([i]) => cur.img.motions[i].obj === id)?.[1];
      for (const cp of ob.copies) {
        const pose = poseAt(cur.img, cur.lay, id, mStart == null ? null : (now - mStart) / 1000, cp.phase);
        cp.group.position.set(pose.pos[0] + cp.offset[0], pose.pos[1] + cp.offset[1] * (mStart == null ? 0 : 1), pose.pos[2] + cp.offset[2]);
        cp.group.rotation.y = pose.yaw;
        cp.group.scale.setScalar(pose.scale * (0.6 + 0.4 * k));
        for (const pc of cp.pieces) {
          if (pc.recon) {
            // Шаги реконструкции за ~2,5 с от появления образа: лучи, точки, поверхность; потом лучи гаснут.
            const s = (now - ob.shown) / 1000, ramp = (a, b) => Math.max(0, Math.min(1, (s - a) / (b - a)));
            pc.recon.rayMat.opacity = 0.55 * ramp(0, 0.6) * (1 - ramp(2.2, 3));
            pc.recon.pMat.opacity = 0.95 * ramp(0.6, 1.4) * (1 - ramp(2.4, 3.2));
            pc.recon.mMat.opacity = ramp(1.8, 2.8);
            pc.recon.mMat.transparent = s < 2.8;
            pc.recon.wMat.opacity = 0.22 * ramp(1.4, 2.0) * (1 - ramp(2.6, 3.4));
            continue;
          }
          if (pc.core) {
            // Позы — ключевые кадры: в движении форма перетекает по кругу поз; оболочка пересобирается не чаще 8 раз в секунду.
            const moving = mStart != null;
            const phase = moving ? (((now - mStart) / 1000) * 0.35 + cp.phase) % 1 : 0;
            if (now - pc.at > 125 && Math.abs(phase - pc.phase) > 1e-3) {
              const { pos, col } = coreSegments(pc.core, phase);
              const P = pc.group.geometry.attributes.position, C = pc.group.geometry.attributes.color, len = Math.min(pos.length, P.array.length);
              P.array.set(pos.subarray(0, len)); C.array.set(col.subarray(0, len));
              pc.group.geometry.setDrawRange(0, len / 3);
              P.needsUpdate = true; C.needsUpdate = true;
              pc.at = now; pc.phase = phase;
            }
            pc.mat.opacity = 0.95 * k;
            continue;
          }
          if (pc.contour) {
            const segs = contourSegments(pc.contour, [cur.lay.get(id).L, cur.lay.get(id).H, cur.lay.get(id).W], { gait: pose.joints.leg_a ?? 0, scan: ((now / 1700) + cp.phase) % 1 });
            const attr = pc.group.geometry.attributes.position;
            attr.array.set(segs.subarray(0, Math.min(segs.length, attr.array.length)));
            pc.group.geometry.setDrawRange(0, Math.min(segs.length, attr.array.length) / 3);
            attr.needsUpdate = true;
            pc.mat.opacity = 0.95 * k;
            continue;
          }
          const a = pose.joints[pc.joint] ?? 0, g = pc.group;
          g.rotation.set(0, 0, 0);
          if (/^(leg|arm)_|^head$|^wheel$/.test(pc.joint)) g.rotation.z = pc.joint === 'head' ? a * 0.5 : a;
          else if (pc.joint === 'wing_l') g.rotation.x = -a;
          else if (pc.joint === 'wing_r') g.rotation.x = a;
          else if (pc.joint === 'tail' || pc.joint === 'fin') g.rotation.y = a;
          else if (pc.joint === 'rays') { g.rotation.z = a; g.scale.setScalar(pose.joints.raysScale ?? 1); }
          else if (pc.joint === 'crown') g.rotation.x = a;
          else if (pc.joint === 'spin') g.rotation.y = a;
          else if (pc.joint === 'body') g.scale.setScalar(1 + a);
          else if (pc.joint === 'wave') g.position.z = pc.pivot[2] + Math.sin(now / 250 + pc.k * 0.8) * cur.lay.get(id).L * 0.06;
          const hot = pc.flash && now < pc.flash ? 1 : 0;
          if (pose.warm > 0) pc.mat.color.setHex(pc.base).lerp(new THREE.Color(0xff7a3c), pose.warm);
          else pc.mat.color.setHex(hot ? 0xffffff : pc.base);
          pc.mat.opacity = (pc.part.gap ? 0.55 : 0.9) * k;
        }
      }
      // Камера следит за движущимся образом.
      if (mStart != null && cur.img.subj === id && !cur.lay.get(id).sky) cur.lastFollow = ob.copies[0].group.position;
    }
    if (cur.lastFollow && ctxRef) { const v = cur.lastFollow; ctxRef.view.target.lerp(new THREE.Vector3(v.x, Math.max(v.y, 0.3), v.z), 0.03); }
    for (const lk of cur.links) {
      if (lk.shown == null) continue;
      const grow = Math.min(1, (now - lk.shown) / 500);
      const a = anchor(cur, lk.ln.from, lk.ln.part), arr = lk.line.geometry.attributes.position.array;
      let b;
      if (lk.ln.to_obj) {
        b = anchor(cur, lk.ln.to_obj, null);
        const mid = [(a[0] + b[0]) / 2, Math.max(a[1], b[1]) + a.dist * 0.35 + 0.2, (a[2] + b[2]) / 2];
        const at = (s) => [0, 1, 2].map((j) => (1 - s) * (1 - s) * a[j] + 2 * (1 - s) * s * mid[j] + s * s * b[j]);
        for (let s = 0; s < 16; s += 1) { const p = at((s / 16) * grow), q = at(((s + 1) / 16) * grow); arr.set([...p, ...q], s * 6); }
        lk.mid = at(0.5);
        const pp = at((now / 1400) % 1);
        lk.pulse.geometry.attributes.position.array.set(pp);
      } else {
        const ob = cur.objs.get(lk.ln.from), base = ob.copies[0].group.position;
        b = [base.x + lk.node.off[0], base.y + lk.node.off[1], base.z + lk.node.off[2]];
        const e = [0, 1, 2].map((j) => b[j] + (a[j] - b[j]) * (1 - grow));
        arr.set([...e, ...a]);
        lk.node.mesh.position.set(...e);
        lk.node.mesh.rotation.y = now / 900;
        lk.mid = e;
        const s = ((now - lk.shown) / (lk.hot > now ? 500 : 1400)) % 1;
        lk.pulse.geometry.attributes.position.array.set([0, 1, 2].map((j) => b[j] + (a[j] - b[j]) * s));
      }
      lk.line.geometry.attributes.position.needsUpdate = true;
      lk.pulse.geometry.attributes.position.needsUpdate = true;
      lk.line.material.opacity = (lk.hot > now ? 1 : lk.ln.read === false ? 0.35 : 0.65) * grow;
      lk.line.material.color.setHex(lk.hot > now ? 0xffffff : lk.ln.to_obj ? 0xffc98a : LINK);
      lk.pulse.visible = grow >= 1;
    }
  }

  let ctxRef = null;

  /** Точка, от которой идёт связь: часть каркаса (has_part) или вершина образа. */
  function anchor(cur, id, partN) {
    const ob = cur.objs.get(id);
    const g = ob.copies[0].group;
    const pc = partN != null ? ob.copies[0].pieces.find((p) => p.n === partN) : null;
    const v = new THREE.Vector3();
    if (pc) pc.group.getWorldPosition(v); else { v.copy(g.position); v.y += ob.l.H * g.scale.y; }
    const out = [v.x, v.y, v.z];
    out.dist = Math.max(ob.l.L, ob.l.H);
    return out;
  }

  /** Такт мысли: показать шаг. */
  function apply(cur, b, now) {
    onBeat(b);
    const say = (text, cls) => { ticker.textContent = text; ticker.className = 'imagine-ticker ' + (cls || ''); };
    switch (b.t) {
      case 'hear': say('«' + b.text + '»', 'hear'); break;
      case 'think': say(b.label + ' — ' + b.text, 'think'); break;
      case 'see': { const ob = cur.objs.get(b.obj); if (!ob) break; ob.shown = now; for (const cp of ob.copies) cp.group.visible = true; ob.label.hidden = false; say('представляю: ' + b.text, 'see'); break; }
      case 'part': {
        const ob = cur.objs.get(b.obj); if (!ob) break;
        for (const cp of ob.copies) for (const pc of cp.pieces) if ((b.ns ?? [b.n]).includes(pc.n)) pc.flash = now + 650;
        const lab = label(b.text, b.gap ? 'part gap' : 'part');
        lab.hidden = false;
        ob.partLabels.set(b.text, { el: lab, n: (b.ns ?? [b.n])[0], at: now });
        say((b.gap ? 'нет в картине мира: ' : 'часть: ') + b.text, b.gap ? 'gap' : 'see');
        break;
      }
      case 'link': {
        const lk = cur.links[b.i]; if (!lk) break;
        lk.shown = now; lk.line.visible = true; lk.label.hidden = false;
        if (lk.node) lk.node.mesh.visible = true;
        say((lk.ln.to_obj ? 'связь между образами: ' : 'связь: ') + lk.label.textContent, 'link');
        break;
      }
      case 'move': { cur.moveAt.set(b.i, now); for (const m of cur.img.motions.map((m, i) => [m, i])) if (m[0].motion === 'flee' && m[0].target === cur.img.motions[b.i].obj) cur.moveAt.set(m[1], now); say('движение: ' + b.text, 'move'); break; }
      case 'claim': for (const i of b.links) if (cur.links[i]) cur.links[i].hot = now + 1500; say('утверждаю (' + b.status + ')', 'claim'); break;
      case 'say': say(b.text.length > 140 ? b.text.slice(0, 137) + '…' : b.text, 'say'); break;
      default: break;
    }
  }

  function placeLabels(cur, camera) {
    const w = host.clientWidth, h = host.clientHeight, v = new THREE.Vector3();
    const put = (el, p) => {
      v.set(p[0], p[1], p[2]).project(camera);
      const off = v.z > 1 || Math.abs(v.x) > 1.2 || Math.abs(v.y) > 1.2;
      el.style.display = off || el.hidden ? 'none' : '';
      el.style.transform = `translate(${((v.x + 1) / 2) * w}px, ${((1 - v.y) / 2) * h}px) translate(-50%, -120%)`;
    };
    for (const ob of cur.objs.values()) {
      if (!ob.shown) continue;
      const g = ob.copies[0].group.position;
      put(ob.label, [g.x, g.y + ob.l.H * 1.15, g.z]);
      for (const pl of ob.partLabels.values()) { const a = anchor(cur, ob.o.id, pl.n); put(pl.el, a); }
    }
    // Подпись связи ярка в свой такт и при утверждении, потом приглушается: видно, о чём мысль сейчас.
    const now = performance.now();
    for (const lk of cur.links) if (lk.shown != null && lk.mid) { put(lk.label, lk.mid); lk.label.style.opacity = now - lk.shown < 2200 || lk.hot > now ? '1' : '0.38'; }
    for (const ob of cur.objs.values()) for (const pl of ob.partLabels.values()) pl.el.style.opacity = now - pl.at < 2200 ? '1' : '0.45';
  }

  function unmount(cur) {
    cur.root.traverse((o) => { o.geometry?.dispose?.(); o.material?.dispose?.(); });
    cur.root.removeFromParent();
    overlay.textContent = '';
  }

  async function next() {
    const ctx = await ready;
    ctxRef = ctx;
    const img = queue.shift();
    if (!img) return;
    if (current) unmount(current);
    current = mount(img, ctx);
  }

  return {
    /** Поставить образ в очередь воображения. */
    async show(img) {
      if (!img || img.format !== 'rita-imagine/1' || !img.objects?.length) return;
      queue.push(img);
      await ready;
      if (!current || (current.beat >= current.plan.length - 1)) next();
    },
    clear() { queue.length = 0; if (current) unmount(current); current = null; ticker.textContent = ''; },
    destroy() { destroyed = true; this.clear(); host.textContent = ''; },
    /** Что сейчас в сцене (для проверки и будущей сверки со зрением): камера, цель взгляда, положения образов. */
    inspect() {
      if (!current || !ctxRef) return null;
      const objects = {};
      for (const [id, ob] of current.objs) { const p = ob.copies[0].group.position; objects[id] = { pos: [p.x, p.y, p.z], visible: ob.copies[0].group.visible }; }
      return { camera: ctxRef.camera.position.toArray(), target: ctxRef.view.target.toArray(), objects };
    },
    /** Где сейчас воображение: такт текущего образа и сколько образов ждут — насколько оно отстаёт от мысли. */
    state() { return { beat: current ? current.beat + 1 : 0, beats: current ? current.plan.length : 0, waiting: queue.length }; },
  };
}
