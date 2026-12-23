#!/usr/bin/env node
/**
 * Снимок модели Риты без окна приложения: фраза или RCL → ядро B-Rep → сетка тел → картинка PNG (изометрия и
 * виды, свой растеризатор с z-буфером, без браузера). Чтобы агент и человек видели форму, которую спроектировала
 * Рита (кузов, мебель, оборудование), прямо из терминала и в тестах.
 *
 *   node Rita/tools/render.mjs "Стол 1200×800 с ящиком" -o стол.png
 *   node Rita/tools/render.mjs --rcl файл.rcl -o форма.png [--view iso|front|side|top|all] [--size 900]
 */
import fs from 'node:fs';
import zlib from 'node:zlib';
import { createRita } from '../../Rita/js/rita.mjs';
import { planWithRita, buildSteps } from '../../Rita/js/rita-pipeline.mjs';
import { meshSolid } from '../../src/brep/tessellation/exact-mesh.js';
import { kernelOperations } from '../../assets/js/cad/cad-doc.mjs';
import { aiDocument } from '../../assets/js/cad/cad-ai-document.mjs';
import { loadSnapshot } from './eval.mjs';

const prepare = (ops) => { const k = kernelOperations(aiDocument(ops)); if (!k.ok) throw new Error(k.error); return k.resolved; };

/** PNG из RGB-буфера. */
export function encodePng(w, h, rgb) {
  const crcTable = Array.from({ length: 256 }, (_, n) => { let c = n; for (let k = 0; k < 8; k++) c = c & 1 ? 0xedb88320 ^ (c >>> 1) : c >>> 1; return c >>> 0; });
  const crc = (buf) => { let c = 0xffffffff; for (const b of buf) c = crcTable[(c ^ b) & 0xff] ^ (c >>> 8); return (c ^ 0xffffffff) >>> 0; };
  const chunk = (type, data) => { const len = Buffer.alloc(4); len.writeUInt32BE(data.length); const td = Buffer.concat([Buffer.from(type), data]); const c = Buffer.alloc(4); c.writeUInt32BE(crc(td)); return Buffer.concat([len, td, c]); };
  const raw = Buffer.alloc((w * 3 + 1) * h);
  for (let y = 0; y < h; y++) { raw[y * (w * 3 + 1)] = 0; rgb.copy(raw, y * (w * 3 + 1) + 1, y * w * 3, (y + 1) * w * 3); }
  const ihdr = Buffer.alloc(13); ihdr.writeUInt32BE(w, 0); ihdr.writeUInt32BE(h, 4); ihdr[8] = 8; ihdr[9] = 2;
  return Buffer.concat([Buffer.from([137, 80, 78, 71, 13, 10, 26, 10]), chunk('IHDR', ihdr), chunk('IDAT', zlib.deflateSync(raw)), chunk('IEND', Buffer.alloc(0))]);
}

const PALETTE = [[214, 160, 92], [92, 140, 200], [120, 180, 120], [200, 110, 110], [170, 130, 200], [90, 180, 180], [200, 190, 100], [150, 150, 150]];
const VIEWS = { iso: [-35, 30], front: [0, 0], side: [-90, 0], top: [0, 89.9], back: [180, 15] };

/** Сетки тел → кадр. view — [азимут, возвышение] в градусах. → { w, h, rgb } */
export function renderMeshes(meshes, { size = 800, view = VIEWS.iso } = {}) {
  const [az, el] = view.map((d) => (d * Math.PI) / 180);
  // Камера: Z вверх; поворот вокруг Z на азимут, затем наклон.
  const tf = ([x, y, z]) => {
    const x1 = x * Math.cos(az) - y * Math.sin(az), y1 = x * Math.sin(az) + y * Math.cos(az);
    return [x1, z * Math.cos(el) - y1 * Math.sin(el), y1 * Math.cos(el) + z * Math.sin(el)]; // экран x, экран y (вверх), глубина
  };
  const all = meshes.flatMap((m) => { const out = []; for (let i = 0; i < m.positions.length; i += 3) out.push(tf([m.positions[i], m.positions[i + 1], m.positions[i + 2]])); return out; });
  if (!all.length) return { w: size, h: size, rgb: Buffer.alloc(size * size * 3, 255) };
  const lo = [0, 1].map((k) => Math.min(...all.map((p) => p[k]))), hi = [0, 1].map((k) => Math.max(...all.map((p) => p[k])));
  const span = Math.max(hi[0] - lo[0], hi[1] - lo[1]) || 1, s = (size * 0.9) / span;
  const W = size, H = Math.max(200, Math.round((hi[1] - lo[1]) * s + size * 0.1));
  const ox = (W - (hi[0] - lo[0]) * s) / 2, oy = (H - (hi[1] - lo[1]) * s) / 2;
  const rgb = Buffer.alloc(W * H * 3, 246), zb = new Float64Array(W * H).fill(-Infinity);
  const light = (() => { const l = [0.4, -0.5, 0.75]; const n = Math.hypot(...l); return l.map((x) => x / n); })();
  meshes.forEach((m, mi) => {
    const col = m.color ?? PALETTE[mi % PALETTE.length];
    for (let i = 0; i < m.positions.length; i += 9) {
      const P = [0, 1, 2].map((k) => [m.positions[i + 3 * k], m.positions[i + 3 * k + 1], m.positions[i + 3 * k + 2]]);
      const e1 = P[1].map((x, k) => x - P[0][k]), e2 = P[2].map((x, k) => x - P[0][k]);
      let n = [e1[1] * e2[2] - e1[2] * e2[1], e1[2] * e2[0] - e1[0] * e2[2], e1[0] * e2[1] - e1[1] * e2[0]];
      const nl = Math.hypot(...n) || 1; n = n.map((x) => x / nl);
      const shade = 0.35 + 0.65 * Math.abs(n[0] * light[0] + n[1] * light[1] + n[2] * light[2]);
      const S = P.map(tf).map(([x, y, d]) => [ox + (x - lo[0]) * s, H - (oy + (y - lo[1]) * s), d]);
      const x0 = Math.max(0, Math.floor(Math.min(...S.map((p) => p[0])))), x1 = Math.min(W - 1, Math.ceil(Math.max(...S.map((p) => p[0]))));
      const y0 = Math.max(0, Math.floor(Math.min(...S.map((p) => p[1])))), y1 = Math.min(H - 1, Math.ceil(Math.max(...S.map((p) => p[1]))));
      const area = (S[1][0] - S[0][0]) * (S[2][1] - S[0][1]) - (S[2][0] - S[0][0]) * (S[1][1] - S[0][1]);
      if (Math.abs(area) < 1e-9) continue;
      for (let y = y0; y <= y1; y++) {
        for (let x = x0; x <= x1; x++) {
          const px = x + 0.5, py = y + 0.5;
          const w0 = ((S[1][0] - px) * (S[2][1] - py) - (S[2][0] - px) * (S[1][1] - py)) / area;
          const w1 = ((S[2][0] - px) * (S[0][1] - py) - (S[0][0] - px) * (S[2][1] - py)) / area;
          const w2 = 1 - w0 - w1;
          if (w0 < -1e-6 || w1 < -1e-6 || w2 < -1e-6) continue;
          const d = w0 * S[0][2] + w1 * S[1][2] + w2 * S[2][2];
          const k = y * W + x;
          if (d <= zb[k]) continue;
          zb[k] = d;
          rgb[k * 3] = Math.min(255, col[0] * shade); rgb[k * 3 + 1] = Math.min(255, col[1] * shade); rgb[k * 3 + 2] = Math.min(255, col[2] * shade);
        }
      }
    }
  });
  // Контур: граница глубины — тёмная линия (как рёбра в окне САПР).
  const out = Buffer.from(rgb);
  for (let y = 1; y < H - 1; y++) for (let x = 1; x < W - 1; x++) {
    const k = y * W + x, d = zb[k];
    const edge = [k - 1, k + 1, k - W, k + W].some((q) => (zb[q] === -Infinity) !== (d === -Infinity) || (d !== -Infinity && Math.abs(zb[q] - d) > span * 0.02));
    if (edge && d !== -Infinity) { out[k * 3] = out[k * 3 + 1] = out[k * 3 + 2] = 60; }
  }
  return { w: W, h: H, rgb: out };
}

/** Модель ядра → сетки тел. */
export function meshesOf(model) {
  return [...model.solids.keys()].map((id) => { try { return meshSolid(model, id); } catch { return null; } }).filter((m) => m && m.positions.length);
}

/** Несколько кадров в ряд. */
function montage(frames) {
  const H = Math.max(...frames.map((f) => f.h)), W = frames.reduce((a, f) => a + f.w, 0);
  const rgb = Buffer.alloc(W * H * 3, 246);
  let x0 = 0;
  for (const f of frames) { for (let y = 0; y < f.h; y++) f.rgb.copy(rgb, (y * W + x0) * 3, y * f.w * 3, (y + 1) * f.w * 3); x0 += f.w; }
  return { w: W, h: H, rgb };
}

if (process.argv[1] && process.argv[1].endsWith('render.mjs')) {
  const args = process.argv.slice(2);
  const opt = (k, d) => { const i = args.indexOf(k); if (i < 0) return d; const v = args[i + 1]; args.splice(i, 2); return v; };
  const outFile = opt('-o', 'rita-render.png'), rclFile = opt('--rcl', null), view = opt('--view', 'all'), size = Number(opt('--size', 700));
  const r1 = createRita(loadSnapshot());
  let model, info = '';
  if (rclFile) {
    const p = r1.parse(fs.readFileSync(rclFile, 'utf8'));
    if (p.errors.length) { console.error(p.errors); process.exit(1); }
    const b = buildSteps([{ line: 0, text: rclFile, commands: p.commands }], { rita: r1, base0: [], bodies: [], prepare, removeOps: (o) => o });
    if (!b.ok) { console.error(b.error); process.exit(1); }
    model = b.model; info = b.dropped.map((d) => `снято: ${d.rcl} — ${d.reason}`).join('\n');
  } else {
    const r = await planWithRita(args.join(' '), null, { rita: r1, prepare, current: { operations: [], bodies: [] } });
    model = r.model; info = [...(r.rita.brief ?? []), ...r.rita.dropped.map((d) => `снято: ${d.rcl} — ${d.reason}`)].join('\n');
  }
  const meshes = meshesOf(model);
  const frames = view === 'all' ? ['iso', 'front', 'side', 'top'].map((v) => renderMeshes(meshes, { size, view: VIEWS[v] })) : [renderMeshes(meshes, { size, view: VIEWS[view] ?? VIEWS.iso })];
  const f = frames.length > 1 ? montage(frames) : frames[0];
  fs.writeFileSync(outFile, encodePng(f.w, f.h, f.rgb));
  console.log(`${outFile}: ${meshes.length} тел, ${meshes.reduce((a, m) => a + m.positions.length / 9, 0)} треугольников`);
  if (info) console.log(info);
}
