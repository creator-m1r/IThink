#!/usr/bin/env node
// Зрение Риты из командной строки (Rita/docs/26-VISION.md): снимок PNG → сцена rita-vision-scene/1 (JSON).
//   node Rita/tools/rita-see.mjs снимок.png [--ref=300] [--ref-dim=width|height|max] [--mm-per-px=0.5] > сцена.json
// Дальше сцену понимает мышление: php Rita/tools/rita-chat.php --vision=сцена.json "Что на изображении?"
// PNG читается своим декодером на встроенном zlib (8 бит, без чересстрочности; серый, RGB, палитра, с прозрачностью).
import { readFileSync } from 'node:fs';
import { inflateSync } from 'node:zlib';
import { seeScene } from '../js/rita-see.mjs';

/** PNG → { width, height, data } RGBA. */
export function decodePng(buf) {
  if (buf.readUInt32BE(0) !== 0x89504e47) throw new Error('не PNG');
  let pos = 8, width = 0, height = 0, depth = 0, type = 0, interlace = 0, palette = null, trns = null;
  const idat = [];
  while (pos < buf.length) {
    const len = buf.readUInt32BE(pos), name = buf.toString('latin1', pos + 4, pos + 8), body = buf.subarray(pos + 8, pos + 8 + len);
    if (name === 'IHDR') { width = body.readUInt32BE(0); height = body.readUInt32BE(4); depth = body[8]; type = body[9]; interlace = body[12]; }
    else if (name === 'PLTE') palette = body;
    else if (name === 'tRNS') trns = body;
    else if (name === 'IDAT') idat.push(body);
    else if (name === 'IEND') break;
    pos += 12 + len;
  }
  if (depth !== 8 || interlace) throw new Error('поддерживается PNG 8 бит без чересстрочности');
  const ch = { 0: 1, 2: 3, 3: 1, 4: 2, 6: 4 }[type];
  if (!ch) throw new Error('неизвестный тип PNG ' + type);
  const raw = inflateSync(Buffer.concat(idat)), stride = width * ch;
  const px = new Uint8Array(stride * height);
  for (let y = 0; y < height; y++) {
    const f = raw[y * (stride + 1)], src = raw.subarray(y * (stride + 1) + 1, (y + 1) * (stride + 1));
    for (let x = 0; x < stride; x++) {
      const a = x >= ch ? px[y * stride + x - ch] : 0, b = y ? px[(y - 1) * stride + x] : 0, c = x >= ch && y ? px[(y - 1) * stride + x - ch] : 0;
      let v = src[x];
      if (f === 1) v += a; else if (f === 2) v += b; else if (f === 3) v += (a + b) >> 1;
      else if (f === 4) { const p = a + b - c, pa = Math.abs(p - a), pb = Math.abs(p - b), pc = Math.abs(p - c); v += pa <= pb && pa <= pc ? a : pb <= pc ? b : c; }
      px[y * stride + x] = v & 255;
    }
  }
  const data = new Uint8ClampedArray(width * height * 4);
  for (let i = 0; i < width * height; i++) {
    let r, g, b, al = 255;
    if (type === 0) r = g = b = px[i];
    else if (type === 4) { r = g = b = px[i * 2]; al = px[i * 2 + 1]; }
    else if (type === 2) { r = px[i * 3]; g = px[i * 3 + 1]; b = px[i * 3 + 2]; }
    else if (type === 6) { r = px[i * 4]; g = px[i * 4 + 1]; b = px[i * 4 + 2]; al = px[i * 4 + 3]; }
    else { const k = px[i]; r = palette[k * 3]; g = palette[k * 3 + 1]; b = palette[k * 3 + 2]; if (trns && k < trns.length) al = trns[k]; }
    // Прозрачное — на белом фоне, как на странице.
    data[i * 4] = Math.round((r * al + 255 * (255 - al)) / 255); data[i * 4 + 1] = Math.round((g * al + 255 * (255 - al)) / 255);
    data[i * 4 + 2] = Math.round((b * al + 255 * (255 - al)) / 255); data[i * 4 + 3] = 255;
  }
  return { width, height, data };
}

if (import.meta.url === `file://${process.argv[1]}`) {
  const file = process.argv[2];
  if (!file) { console.error('node Rita/tools/rita-see.mjs снимок.png [--ref=мм] [--ref-dim=width|height|max] [--mm-per-px=…]'); process.exit(2); }
  const opt = Object.fromEntries(process.argv.slice(3).map((a) => a.replace(/^--/, '').split('=')));
  const scene = seeScene(decodePng(readFileSync(file)), {
    refSize: opt.ref ? Number(opt.ref) : null, refDimension: opt['ref-dim'] || 'width', mmPerPx: opt['mm-per-px'] ? Number(opt['mm-per-px']) : null,
  });
  process.stdout.write(JSON.stringify(scene, null, 1) + '\n');
}
