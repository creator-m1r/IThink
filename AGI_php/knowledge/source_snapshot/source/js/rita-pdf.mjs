/**
 * Чтение PDF Ритой (этап «Читатель PDF», docs/engineering/AGENT_CONVEYOR.md): текст с координатами и кеглем,
 * картинки страниц (у скана страница — одна большая картинка). Без pdf.js и других библиотек, без DOM: один и тот же
 * код в браузере, приложении Electron, на телефоне и в node:test. Сжатие внедряется параметром inflate
 * (по умолчанию defaultInflate на DecompressionStream).
 *
 *   readPdf(bytes, { inflate, password = null, maxPages = Infinity, images = true }) → Promise<{
 *     version, pageCount, encrypted,
 *     info: { Title, Author, Subject, Producer, CreationDate },
 *     outline: [{ title, page, level }],
 *     pages: [{
 *       index, width, height, rotate,
 *       items: [{ str, x, y, w, h, size, font, bold, italic }],
 *       images: [{ id, x, y, w, h, pixelWidth, pixelHeight, bpc, colorSpace, filter, bytes, decoded }],
 *       scanned }] }>
 *   openPdf(bytes, { inflate }) → Promise<{ trailer, catalog, getObject(num, gen), pages, version, encrypted,
 *                                               resolve, decodeStream, pageInfos }>
 *   defaultInflate(bytes) → Promise<Uint8Array>
 *
 * Ход: лексер объектов (числа, строки (…)/<…>, имена с #xx, массивы, словари, ссылки, потоки) → таблица ссылок
 * (классический xref, /Prev, поток /Type /XRef, /ObjStm; битый xref — поиск «n g obj» по всему файлу) → фильтры
 * (Flate с предикторами PNG/TIFF, ASCIIHex, ASCII85, LZW, RunLength; DCT/JPX/CCITT/JBIG2 не декодируются) → дерево
 * страниц с наследованием → содержимое (q/Q/cm, текст, Do; формы рекурсивно, BI…EI пропускаются) → текст через
 * матрицу текста × CTM и ширины /Widths, /W → Юникод через ToUnicode, /Encoding, /Differences (afii10017…afii10097,
 * uniXXXX), cp1251-эвристику → картинки (место на странице, байты, RGBA для Flate/без сжатия) → признак скана.
 * Координаты — слева сверху страницы, y вниз, в pt; кегль — с учётом матриц.
 */

const WS = new Uint8Array(256);
for (const c of [0x00, 0x09, 0x0a, 0x0c, 0x0d, 0x20]) WS[c] = 1;
const isWs = (c) => c !== undefined && WS[c] === 1;
const isDigit = (c) => c >= 0x30 && c <= 0x39;
const isLetter = (c) => (c >= 0x41 && c <= 0x5a) || (c >= 0x61 && c <= 0x7a);
const isDelim = (c) => c === 0x28 || c === 0x29 || c === 0x3c || c === 0x3e || c === 0x5b || c === 0x5d
  || c === 0x7b || c === 0x7d || c === 0x2f || c === 0x25;
const isNumStart = (c) => isDigit(c) || c === 0x2b || c === 0x2d || c === 0x2e;
const HEX = '0123456789abcdef';
const hexVal = (c) => (c >= 0x30 && c <= 0x39 ? c - 0x30 : c >= 0x41 && c <= 0x46 ? c - 55
  : c >= 0x61 && c <= 0x66 ? c - 87 : -1);

export class PdfName {
  constructor(name) { this.name = name; }
  toString() { return this.name; }
}
export class PdfRef {
  constructor(num, gen = 0) { this.num = num; this.gen = gen; }
}
export class PdfStr {
  constructor(bytes) { this.bytes = bytes; }
  toString() { return decodePdfText(this.bytes); }
}
export class PdfStream {
  constructor(dict, bytes, start) { this.dict = dict; this.bytes = bytes; this.start = start; }
}
const name = (v) => (v instanceof PdfName ? v.name : typeof v === 'string' ? v : '');

/** Байты из Uint8Array/ArrayBuffer/строки (строка — latin1). */
export function toBytes(input) {
  if (input instanceof Uint8Array) return input;
  if (input instanceof ArrayBuffer) return new Uint8Array(input);
  if (ArrayBuffer.isView(input)) return new Uint8Array(input.buffer, input.byteOffset, input.byteLength);
  if (typeof input === 'string') {
    const out = new Uint8Array(input.length);
    for (let i = 0; i < input.length; i++) out[i] = input.charCodeAt(i) & 255;
    return out;
  }
  return new Uint8Array(0);
}

function latin1(bytes) {
  let s = '';
  const chunk = 8192;
  for (let i = 0; i < bytes.length; i += chunk) {
    s += String.fromCharCode.apply(null, bytes.subarray(i, Math.min(bytes.length, i + chunk)));
  }
  return s;
}

function indexOfBytes(bytes, needle, from = 0) {
  const n = needle.length;
  const first = needle.charCodeAt(0);
  for (let i = from; i <= bytes.length - n; i++) {
    if (bytes[i] !== first) continue;
    let ok = true;
    for (let j = 1; j < n; j++) if (bytes[i + j] !== needle.charCodeAt(j)) { ok = false; break; }
    if (ok) return i;
  }
  return -1;
}

/** Лексер объектов PDF: позиция в байтах, значения — JS (числа, PdfName, PdfStr, PdfRef, массивы, словари). */
class Lexer {
  constructor(bytes, pos = 0) { this.b = bytes; this.pos = pos; }
  skipWs() {
    const b = this.b;
    while (this.pos < b.length) {
      const c = b[this.pos];
      if (isWs(c)) { this.pos++; continue; }
      if (c === 0x25) { while (this.pos < b.length && b[this.pos] !== 0x0a && b[this.pos] !== 0x0d) this.pos++; continue; }
      break;
    }
  }
  readKeyword() {
    const b = this.b;
    const start = this.pos;
    while (this.pos < b.length && !isWs(b[this.pos]) && !isDelim(b[this.pos])) this.pos++;
    return latin1(b.subarray(start, this.pos));
  }
  readNumber() {
    const b = this.b;
    const start = this.pos;
    if (b[this.pos] === 0x2b || b[this.pos] === 0x2d) this.pos++;
    while (this.pos < b.length && (isDigit(b[this.pos]) || b[this.pos] === 0x2e)) this.pos++;
    const s = latin1(b.subarray(start, this.pos));
    const n = Number(s);
    return Number.isFinite(n) ? n : 0;
  }
  readName() {
    const b = this.b;
    this.pos++;
    const out = [];
    while (this.pos < b.length && !isWs(b[this.pos]) && !isDelim(b[this.pos])) {
      let c = b[this.pos++];
      if (c === 0x23 && this.pos + 1 < b.length) {
        const h = hexVal(b[this.pos]), l = hexVal(b[this.pos + 1]);
        if (h >= 0 && l >= 0) { c = h * 16 + l; this.pos += 2; }
      }
      out.push(c);
    }
    return new PdfName(latin1(Uint8Array.from(out)));
  }
  readLiteral() {
    const b = this.b;
    this.pos++;
    const out = [];
    let depth = 1;
    while (this.pos < b.length) {
      let c = b[this.pos++];
      if (c === 0x5c) {
        c = b[this.pos++];
        if (c === 0x6e) out.push(0x0a);
        else if (c === 0x72) out.push(0x0d);
        else if (c === 0x74) out.push(0x09);
        else if (c === 0x62) out.push(0x08);
        else if (c === 0x66) out.push(0x0c);
        else if (c === 0x28 || c === 0x29 || c === 0x5c) out.push(c);
        else if (c === 0x0d) { if (b[this.pos] === 0x0a) this.pos++; }
        else if (c === 0x0a) { /* перенос строки — продолжение */ }
        else if (c >= 0x30 && c <= 0x37) {
          let v = c - 0x30;
          for (let k = 0; k < 2 && b[this.pos] >= 0x30 && b[this.pos] <= 0x37; k++) v = v * 8 + (b[this.pos++] - 0x30);
          out.push(v & 255);
        } else if (c !== undefined) out.push(c);
      } else if (c === 0x28) { depth++; out.push(c); }
      else if (c === 0x29) { if (--depth === 0) break; out.push(c); }
      else if (c === 0x0d) { if (b[this.pos] === 0x0a) this.pos++; out.push(0x0a); }
      else out.push(c);
    }
    return new PdfStr(Uint8Array.from(out));
  }
  readHex() {
    const b = this.b;
    this.pos++;
    const out = [];
    let hi = -1;
    while (this.pos < b.length) {
      const c = b[this.pos++];
      if (c === 0x3e) break;
      if (isWs(c)) continue;
      const v = hexVal(c);
      if (v < 0) continue;
      if (hi < 0) hi = v;
      else { out.push(hi * 16 + v); hi = -1; }
    }
    if (hi >= 0) out.push(hi * 16);
    return new PdfStr(Uint8Array.from(out));
  }
  readValue(depth = 0) {
    if (depth > 40) return null;
    this.skipWs();
    const b = this.b;
    if (this.pos >= b.length) return null;
    const c = b[this.pos];
    if (c === 0x2f) return this.readName();
    if (c === 0x28) return this.readLiteral();
    if (c === 0x3c) {
      if (b[this.pos + 1] === 0x3c) {
        this.pos += 2;
        const dict = {};
        while (this.pos < b.length) {
          this.skipWs();
          if (b[this.pos] === 0x3e && b[this.pos + 1] === 0x3e) { this.pos += 2; break; }
          if (b[this.pos] === 0x3e) { this.pos++; break; }
          const key = this.readValue(depth + 1);
          if (!(key instanceof PdfName)) {
            if (this.pos < b.length && !isWs(b[this.pos])) this.pos++;
            continue;
          }
          const val = this.readValue(depth + 1);
          dict[key.name] = val;
          if (this.pos >= b.length) break;
        }
        return dict;
      }
      return this.readHex();
    }
    if (c === 0x5b) {
      this.pos++;
      const arr = [];
      while (this.pos < b.length) {
        this.skipWs();
        if (b[this.pos] === 0x5d) { this.pos++; break; }
        const v = this.readValue(depth + 1);
        if (v === null && this.pos >= b.length) break;
        arr.push(v);
        if (this.pos >= b.length) break;
      }
      return arr;
    }
    if (isNumStart(c)) {
      const n = this.readNumber();
      if (Number.isInteger(n)) {
        const save = this.pos;
        this.skipWs();
        if (isDigit(b[this.pos])) {
          const g = this.readNumber();
          this.skipWs();
          const nx = b[this.pos];
          if (nx === 0x52 && !isLetter(b[this.pos + 1]) && !isDigit(b[this.pos + 1]) && b[this.pos + 1] !== 0x2e) {
            this.pos++;
            return new PdfRef(n, g);
          }
        }
        this.pos = save;
      }
      return n;
    }
    if (isLetter(c) || c === 0x27 || c === 0x22) {
      if (c === 0x27 || c === 0x22) { this.pos++; return String.fromCharCode(c); }
      const kw = this.readKeyword();
      if (kw === 'true') return true;
      if (kw === 'false') return false;
      if (kw === 'null') return null;
      return kw;
    }
    this.pos++;
    return String.fromCharCode(c);
  }
}

function readIntAt(bytes, pos) {
  const lex = new Lexer(bytes, pos);
  lex.skipWs();
  const v = lex.readValue();
  return typeof v === 'number' ? v : null;
}

function findStartXref(bytes) {
  const head = Math.max(0, bytes.length - 4096);
  const s = latin1(bytes.subarray(head));
  const k = s.lastIndexOf('startxref');
  if (k < 0) return null;
  return head + k + 'startxref'.length;
}

/** Разбор «n g obj … endobj» по смещению; поток — PdfStream. */
function parseIndirectAt(bytes, offset, doc) {
  const lex = new Lexer(bytes, offset);
  lex.skipWs();
  const num = lex.readValue();
  const gen = lex.readValue();
  lex.skipWs();
  const kw = lex.readKeyword();
  if (typeof num !== 'number' || typeof gen !== 'number' || kw !== 'obj') throw new Error('не объект');
  const value = lex.readValue();
  if (value && !(value instanceof PdfStr) && !Array.isArray(value) && typeof value === 'object'
      && !(value instanceof PdfName) && !(value instanceof PdfRef)) {
    const save = lex.pos;
    lex.skipWs();
    const word = lex.readKeyword();
    if (word === 'stream') {
      let p = lex.pos;
      if (bytes[p] === 0x0d) { p++; if (bytes[p] === 0x0a) p++; }
      else if (bytes[p] === 0x0a) p++;
      const start = p;
      let end = -1;
      let direct = typeof value.Length === 'number' ? value.Length : null;
      if (direct != null && start + direct <= bytes.length) {
        let q = start + direct;
        while (q < bytes.length && isWs(bytes[q])) q++;
        if (bytes[q] === 0x65 && indexOfBytes(bytes, 'endstream', q) === q) end = start + direct;
      }
      if (end < 0) {
        const q = indexOfBytes(bytes, 'endstream', start);
        if (q >= 0) {
          end = q;
          while (end > start && (bytes[end - 1] === 0x0a || bytes[end - 1] === 0x0d)) end--;
          lex.pos = q + 9;
        }
      }
      if (end < 0) end = bytes.length;
      const stream = new PdfStream(value, bytes.subarray(start, end), start);
      if (value.Length instanceof PdfRef) stream.lenRef = value.Length;
      if (doc) doc.streams.push(stream);
      if (lex.pos === save) {
        const q = indexOfBytes(bytes, 'endstream', start);
        lex.pos = q >= 0 ? q + 9 : end;
      }
      return { num, gen, value: stream };
    }
    lex.pos = save;
  }
  return { num, gen, value };
}

function filterCanonical(v) {
  const f = name(v);
  return ({ Fl: 'FlateDecode', AHx: 'ASCIIHexDecode', A85: 'ASCII85Decode', LZW: 'LZWDecode',
    RL: 'RunLengthDecode', DCT: 'DCTDecode', CCF: 'CCITTFaxDecode', JBIG2: 'JBIG2Decode', JPX: 'JPXDecode',
  })[f] || f;
}

const IMAGE_FILTERS = new Set(['DCTDecode', 'JPXDecode', 'CCITTFaxDecode', 'JBIG2Decode']);

/** Декодирование потока фильтрами; image-фильтры (DCT/JPX/CCITT/JBIG2) не трогаем. */
async function decodeStreamFull(doc, stream, inflate) {
  let data = stream.bytes;
  let filters = resolve(doc, stream.dict.Filter);
  if (!Array.isArray(filters)) filters = filters == null ? [] : [filters];
  let parms = resolve(doc, stream.dict.DecodeParms ?? stream.dict.DP);
  if (!Array.isArray(parms)) parms = parms == null ? [] : [parms];
  for (let i = 0; i < filters.length; i++) {
    const f = filterCanonical(filters[i]);
    const p = resolve(doc, parms[i]) || {};
    if (f === 'FlateDecode') data = applyPredictor(await inflate(data), p);
    else if (f === 'ASCIIHexDecode') data = asciiHex(data);
    else if (f === 'ASCII85Decode') data = ascii85(data);
    else if (f === 'LZWDecode') data = lzwDecode(data, p.EarlyChange === 0 ? 0 : 1);
    else if (f === 'RunLengthDecode') data = runLength(data);
    else break;
  }
  return data;
}

function applyPredictor(data, p) {
  const predictor = Number(p?.Predictor) || 1;
  if (predictor <= 1) return data;
  const colors = Number(p?.Colors) || 1;
  const bpc = Number(p?.BitsPerComponent) || 8;
  const columns = Number(p?.Columns) || 1;
  const rowLen = Math.ceil(colors * bpc * columns / 8);
  const bpp = Math.max(1, Math.ceil(colors * bpc / 8));
  if (rowLen <= 0) return data;
  if (predictor === 2) {
    if (bpc !== 8) return data;
    const out = Uint8Array.from(data);
    const rows = Math.ceil(out.length / rowLen);
    for (let r = 0; r < rows; r++) {
      const off = r * rowLen;
      for (let i = colors; i < rowLen && off + i < out.length; i++) {
        out[off + i] = (out[off + i] + out[off + i - colors]) & 255;
      }
    }
    return out;
  }
  const out = [];
  let prev = new Uint8Array(rowLen);
  for (let off = 0; off < data.length; off += rowLen + 1) {
    const type = data[off];
    const row = new Uint8Array(rowLen);
    for (let i = 0; i < rowLen; i++) row[i] = data[off + 1 + i] ?? 0;
    if (type === 1) for (let i = bpp; i < rowLen; i++) row[i] = (row[i] + row[i - bpp]) & 255;
    else if (type === 2) for (let i = 0; i < rowLen; i++) row[i] = (row[i] + prev[i]) & 255;
    else if (type === 3) for (let i = 0; i < rowLen; i++) {
      const left = i >= bpp ? row[i - bpp] : 0;
      row[i] = (row[i] + ((left + prev[i]) >> 1)) & 255;
    } else if (type === 4) for (let i = 0; i < rowLen; i++) {
      const a = i >= bpp ? row[i - bpp] : 0, b = prev[i], c = i >= bpp ? prev[i - bpp] : 0;
      const pa = Math.abs(b - c), pb = Math.abs(a - c), pc = Math.abs(a + b - 2 * c);
      row[i] = (row[i] + (pa <= pb && pa <= pc ? a : pb <= pc ? b : c)) & 255;
    }
    out.push(row);
    prev = row;
  }
  const total = out.reduce((s, r) => s + r.length, 0);
  const res = new Uint8Array(total);
  let o = 0;
  for (const r of out) { res.set(r, o); o += r.length; }
  return res;
}

function asciiHex(data) {
  const out = [];
  let hi = -1;
  for (const c of data) {
    if (c === 0x3e) break;
    if (isWs(c)) continue;
    const v = hexVal(c);
    if (v < 0) continue;
    if (hi < 0) hi = v;
    else { out.push(hi * 16 + v); hi = -1; }
  }
  if (hi >= 0) out.push(hi * 16);
  return Uint8Array.from(out);
}

function ascii85(data) {
  const out = [];
  let i = 0;
  if (data[0] === 0x3c && data[1] === 0x7e) i = 2;
  const tuple = [];
  const flush = (n) => {
    let v = 0;
    for (const t of tuple) v = v * 85 + t;
    const bytes = [(v >>> 24) & 255, (v >>> 16) & 255, (v >>> 8) & 255, v & 255];
    for (let k = 0; k < n; k++) out.push(bytes[k]);
    tuple.length = 0;
  };
  for (; i < data.length; i++) {
    const c = data[i];
    if (isWs(c)) continue;
    if (c === 0x7e) break;
    if (c === 0x7a && tuple.length === 0) { out.push(0, 0, 0, 0); continue; }
    if (c < 0x21 || c > 0x75) continue;
    tuple.push(c - 33);
    if (tuple.length === 5) flush(4);
  }
  if (tuple.length) {
    const n = tuple.length - 1;
    while (tuple.length < 5) tuple.push(84);
    flush(n);
  }
  return Uint8Array.from(out);
}

function lzwDecode(data, early = 1) {
  const out = [];
  let dict = [];
  const reset = () => {
    dict = [];
    for (let i = 0; i < 256; i++) dict[i] = [i];
    dict[256] = null; dict[257] = null;
  };
  reset();
  let codeLen = 9, next = 258, prev = null;
  let bitPos = 0;
  const read = (n) => {
    let v = 0;
    for (let i = 0; i < n; i++) {
      const byte = data[bitPos >> 3];
      if (byte === undefined) return -1;
      v = (v << 1) | ((byte >> (7 - (bitPos & 7))) & 1);
      bitPos++;
    }
    return v;
  };
  while (true) {
    const code = read(codeLen);
    if (code < 0 || code === 257) break;
    if (code === 256) { reset(); codeLen = 9; next = 258; prev = null; continue; }
    let entry;
    if (code < next && dict[code]) entry = dict[code];
    else if (prev) entry = prev.concat(prev[0]);
    else break;
    for (const b of entry) out.push(b);
    if (prev && next < 4096) {
      dict[next++] = prev.concat(entry[0]);
      if (next + early === (1 << codeLen) && codeLen < 12) codeLen++;
    }
    prev = entry;
  }
  return Uint8Array.from(out);
}

function runLength(data) {
  const out = [];
  let i = 0;
  while (i < data.length) {
    const n = data[i++];
    if (n === 128) break;
    if (n < 128) { for (let k = 0; k <= n && i < data.length; k++) out.push(data[i++]); }
    else if (i < data.length) { const v = data[i++]; for (let k = 0; k < 257 - n; k++) out.push(v); }
  }
  return Uint8Array.from(out);
}

/** Сжатие по умолчанию: DecompressionStream('deflate') (zlib), затем сырой deflate. */
export async function defaultInflate(bytes) {
  const DS = globalThis.DecompressionStream;
  if (typeof DS !== 'function') throw new Error('нет DecompressionStream — передайте inflate');
  for (const format of ['deflate', 'deflate-raw']) {
    try {
      const stream = new Blob([bytes]).stream().pipeThrough(new DS(format));
      const buf = await new Response(stream).arrayBuffer();
      return new Uint8Array(buf);
    } catch { /* следующий формат */ }
  }
  throw new Error('FlateDecode не распаковался');
}

function resolve(doc, value, depth = 0) {
  let v = value;
  while (v instanceof PdfRef && depth++ < 30) v = doc.objects ? doc.objects.get(v.num) : null;
  return v;
}

function asArray(v) { return Array.isArray(v) ? v : v == null ? [] : [v]; }

/* ───────────────────────── таблица ссылок и объекты ───────────────────────── */

async function readXrefSection(doc, offset, inflate) {
  const bytes = doc.bytes;
  if (offset < 0 || offset >= bytes.length) return null;
  const lex = new Lexer(bytes, offset);
  lex.skipWs();
  const save = lex.pos;
  const kw = lex.readKeyword();
  if (kw === 'xref') {
    const entries = new Map();
    while (true) {
      lex.skipWs();
      if (lex.pos >= bytes.length) return null;
      const save2 = lex.pos;
      const first = lex.readValue();
      if (first === 'trailer') break;
      if (typeof first !== 'number') {
        lex.pos = save2;
        const at = lex.pos;
        lex.readKeyword();
        if (lex.pos === at) lex.pos++;
        continue;
      }
      const count = lex.readValue();
      if (typeof count !== 'number') break;
      for (let i = 0; i < count; i++) {
        const off = lex.readValue();
        const gen = lex.readValue();
        lex.skipWs();
        const kind = lex.readKeyword();
        if (kind === 'n' && typeof off === 'number') entries.set(first + i, { type: 1, offset: off, gen: gen || 0 });
      }
    }
    const trailer = lex.readValue();
    return trailer && typeof trailer === 'object' && !Array.isArray(trailer) ? { entries, trailer } : null;
  }
  lex.pos = save;
  const obj = parseIndirectAt(bytes, offset, doc);
  const st = obj.value;
  if (!(st instanceof PdfStream) || name(st.dict.Type) !== 'XRef') return null;
  const data = await decodeStreamFull(doc, st, inflate);
  const W = asArray(resolve(doc, st.dict.W)).map((x) => Number(x) || 0);
  const Index = asArray(resolve(doc, st.dict.Index)).map((x) => Number(x) || 0);
  const size = Number(resolve(doc, st.dict.Size)) || 0;
  const ranges = Index.length >= 2 ? Index : [0, size];
  const rowLen = W.reduce((s, x) => s + x, 0);
  const entries = new Map();
  let p = 0;
  for (let r = 0; r + 1 < ranges.length; r += 2) {
    const start = ranges[r], count = ranges[r + 1];
    for (let i = 0; i < count; i++) {
      if (p + rowLen > data.length || !rowLen) break;
      let q = p;
      const fields = W.map((w) => {
        let v = 0;
        for (let k = 0; k < w; k++) v = v * 256 + (data[q++] ?? 0);
        return v;
      });
      const type = W[0] === 0 ? 1 : fields[0];
      if (type === 0) {}
      else if (type === 1) entries.set(start + i, { type: 1, offset: fields[1], gen: fields[2] || 0 });
      else if (type === 2) entries.set(start + i, { type: 2, stream: fields[1], index: fields[2] || 0 });
      p += rowLen;
    }
  }
  return { entries, trailer: st.dict };
}

async function readXref(doc, inflate) {
  const sx = findStartXref(doc.bytes);
  if (sx == null) throw new Error('нет startxref');
  let offset = readIntAt(doc.bytes, sx);
  if (offset == null || offset < 0 || offset >= doc.bytes.length) throw new Error('startxref мимо файла');
  const entries = new Map();
  const trailers = [];
  const seen = new Set();
  while (offset != null && !seen.has(offset)) {
    seen.add(offset);
    const sec = await readXrefSection(doc, offset, inflate);
    if (!sec) throw new Error('битая таблица ссылок');
    for (const [n, e] of sec.entries) if (!entries.has(n)) entries.set(n, e);
    trailers.push(sec.trailer || {});
    const hybrid = sec.trailer && sec.trailer.XRefStm;
    if (typeof hybrid === 'number' && !seen.has(hybrid)) {
      seen.add(hybrid);
      try {
        const hs = await readXrefSection(doc, hybrid, inflate);
        if (hs) for (const [n, e] of hs.entries) if (!entries.has(n)) entries.set(n, e);
      } catch { /* гибрид может быть битым */ }
    }
    const prev = sec.trailer && sec.trailer.Prev;
    offset = typeof prev === 'number' ? prev : null;
  }
  if (!entries.size) throw new Error('пустая таблица ссылок');
  const trailer = {};
  for (const t of trailers) for (const k of Object.keys(t)) if (!(k in trailer)) trailer[k] = t[k];
  return { entries, trailer };
}

async function expandObjStm(doc, st, inflate) {
  if (!(st instanceof PdfStream)) return;
  const N = Number(resolve(doc, st.dict.N)) || 0;
  const First = Number(resolve(doc, st.dict.First)) || 0;
  if (!N) return;
  const data = await decodeStreamFull(doc, st, inflate);
  const lex = new Lexer(data, 0);
  const nums = [], offs = [];
  for (let i = 0; i < N; i++) {
    const n = lex.readValue(), o = lex.readValue();
    if (typeof n !== 'number' || typeof o !== 'number') break;
    nums.push(n); offs.push(o);
  }
  for (let i = 0; i < nums.length; i++) {
    if (doc.objects.has(nums[i])) continue;
    try {
      const l2 = new Lexer(data, First + offs[i]);
      const v = l2.readValue();
      doc.objects.set(nums[i], v);
    } catch { /* пропустить битый */ }
  }
}

async function loadObjects(doc, inflate) {
  const pending = [];
  for (const [num, e] of doc.entries) {
    if (e.type === 1) {
      try {
        const obj = parseIndirectAt(doc.bytes, e.offset, doc);
        if (obj.num === num || !doc.objects.has(obj.num)) doc.objects.set(num, obj.value);
        if (obj.num !== num) doc.objects.set(obj.num, obj.value);
      } catch { /* битый объект */ }
    } else if (e.type === 2) pending.push(e);
  }
  for (const e of pending) {
    const st = doc.objects.get(e.stream);
    if (st) {
      try { await expandObjStm(doc, st, inflate); } catch { /* битый ObjStm */ }
    }
  }
}

function scanObjects(doc) {
  const s = latin1(doc.bytes);
  const re = /(\d{1,9})\s+(\d{1,5})\s+obj\b/g;
  let m;
  while ((m = re.exec(s))) {
    const offset = m.index;
    try {
      const obj = parseIndirectAt(doc.bytes, offset, doc);
      doc.objects.set(obj.num, obj.value);
    } catch { /* внутри потока — не объект */ }
  }
  const tre = /trailer\s*<</g;
  let last = null;
  while ((m = tre.exec(s))) {
    const at = m.index + m[0].length - 2;
    try {
      const lex = new Lexer(doc.bytes, at);
      const t = lex.readValue();
      if (t && typeof t === 'object' && !Array.isArray(t)) last = t;
      if (t && t.Root) { last = t; break; }
    } catch { /* пропустить */ }
  }
  if (last) doc.trailer = last;
  if (!doc.trailer || !doc.trailer.Root) {
    for (const [num, v] of doc.objects) {
      const d = v instanceof PdfStream ? v.dict : v;
      if (d && name(d.Type) === 'Catalog') { doc.trailer = { ...(doc.trailer || {}), Root: new PdfRef(num) }; break; }
      if (v instanceof PdfStream && name(v.dict.Type) === 'XRef' && v.dict.Root) {
        doc.trailer = { ...(doc.trailer || {}), ...v.dict };
      }
    }
  }
}

async function expandAllObjStm(doc, inflate) {
  const list = [];
  for (const [, v] of doc.objects) {
    if (v instanceof PdfStream && name(v.dict.Type) === 'ObjStm') list.push(v);
  }
  for (const st of list) {
    try { await expandObjStm(doc, st, inflate); } catch { /* битый */ }
  }
}

function fixStreamLengths(doc) {
  for (const st of doc.streams) {
    const ref = st.lenRef;
    if (!ref) continue;
    const len = doc.resolve ? doc.resolve(ref) : resolve(doc, ref);
    if (typeof len !== 'number' || len < 0 || st.start + len > doc.bytes.length) continue;
    let q = st.start + len;
    while (q < doc.bytes.length && isWs(doc.bytes[q])) q++;
    if (indexOfBytes(doc.bytes, 'endstream', q) === q) st.bytes = doc.bytes.subarray(st.start, st.start + len);
  }
}

/* ───────────────────────── страницы, рамки, координаты ───────────────────────── */

function numList(doc, v) {
  const arr = Array.isArray(v) ? v : [];
  return arr.map((x) => Number(resolve(doc, x)) || 0);
}

function pageBox(doc, info) {
  const crop = numList(doc, resolve(doc, info.attrs.CropBox));
  const media = numList(doc, resolve(doc, info.attrs.MediaBox));
  let b = crop.length === 4 ? crop : media.length === 4 ? media : [0, 0, 612, 792];
  let [x0, y0, x1, y1] = b;
  if (x0 > x1) [x0, x1] = [x1, x0];
  if (y0 > y1) [y0, y1] = [y1, y0];
  if (x1 - x0 <= 0) x1 = x0 + 612;
  if (y1 - y0 <= 0) y1 = y0 + 792;
  return [x0, y0, x1, y1];
}

function pageRotate(doc, info) {
  const r = Number(resolve(doc, info.attrs.Rotate)) || 0;
  return ((Math.round(r / 90) * 90) % 360 + 360) % 360;
}

function mapPoint(px, py, box, rot) {
  const [x0, y0, x1, y1] = box;
  const w = x1 - x0, h = y1 - y0;
  const ux = px - x0, uy = py - y0;
  if (rot === 90) return { x: uy, y: ux };
  if (rot === 180) return { x: w - ux, y: uy };
  if (rot === 270) return { x: h - uy, y: w - ux };
  return { x: ux, y: h - uy };
}

function collectPages(doc) {
  const out = [];
  const seen = new Set();
  const walk = (ref, inherit) => {
    const node = resolve(doc, ref);
    if (!node || typeof node !== 'object' || Array.isArray(node) || node instanceof PdfName || node instanceof PdfStr) return;
    if (seen.has(node)) return;
    seen.add(node);
    const attrs = { ...inherit };
    for (const key of ['Resources', 'MediaBox', 'CropBox', 'Rotate']) {
      if (node[key] !== undefined) attrs[key] = node[key];
    }
    const kids = resolve(doc, node.Kids);
    if (Array.isArray(kids) && kids.length && name(node.Type) !== 'Page') {
      for (const kid of kids) walk(kid, attrs);
    } else {
      out.push({ dict: node, attrs, num: ref instanceof PdfRef ? ref.num : null });
    }
  };
  const root = doc.catalog && resolve(doc, doc.catalog.Pages);
  if (root) walk(doc.catalog.Pages, {});
  else {
    for (const [num, v] of doc.objects) {
      const d = v instanceof PdfStream ? v.dict : v;
      if (d && name(d.Type) === 'Page') out.push({ dict: d, attrs: d, num });
    }
  }
  return out;
}

/* ───────────────────────── шрифты и Юникод ───────────────────────── */

const AGL = {
  space: ' ', exclam: '!', quotedbl: '"', numbersign: '#', dollar: '$', percent: '%', ampersand: '&',
  quotesingle: "'", parenleft: '(', parenright: ')', asterisk: '*', plus: '+', comma: ',', hyphen: '-',
  period: '.', slash: '/', zero: '0', one: '1', two: '2', three: '3', four: '4', five: '5', six: '6',
  seven: '7', eight: '8', nine: '9', colon: ':', semicolon: ';', less: '<', equal: '=', greater: '>',
  question: '?', at: '@', bracketleft: '[', backslash: '\\', bracketright: ']', asciicircum: '^',
  underscore: '_', grave: '`', braceleft: '{', bar: '|', braceright: '}', asciitilde: '~',
  quoteleft: '\u2018', quoteright: '\u2019', quotedblleft: '\u201c', quotedblright: '\u201d',
  quotesinglbase: '\u201a', quotedblbase: '\u201e', endash: '\u2013', emdash: '\u2014', bullet: '\u2022',
  ellipsis: '\u2026', nbspace: '\u00a0', minus: '\u2212', fi: '\ufb01', fl: '\ufb02', germandbls: '\u00df',
  trademark: '\u2122', copyright: '\u00a9', registered: '\u00ae', degree: '\u00b0', plusminus: '\u00b1',
  multiply: '\u00d7', divide: '\u00f7', section: '\u00a7', paragraph: '\u00b6', dagger: '\u2020',
  daggerdbl: '\u2021', perthousand: '\u2030', guillemotleft: '\u00ab', guillemotright: '\u00bb',
  guilsinglleft: '\u2039', guilsinglright: '\u203a', euro: '\u20ac', apple: '\uf8ff', dotlessi: '\u0131',
};
for (let i = 0; i < 26; i++) {
  AGL[String.fromCharCode(65 + i)] = String.fromCharCode(65 + i);
  AGL[String.fromCharCode(97 + i)] = String.fromCharCode(97 + i);
}

/** Кириллица по именам afii10017…afii10097 (с Ё и ё). */
const AFII = (() => {
  const upper = ['А', 'Б', 'В', 'Г', 'Д', 'Е', 'Ё', 'Ж', 'З', 'И', 'Й', 'К', 'Л', 'М', 'Н', 'О', 'П', 'Р',
    'С', 'Т', 'У', 'Ф', 'Х', 'Ц', 'Ч', 'Ш', 'Щ', 'Ъ', 'Ы', 'Ь', 'Э', 'Ю', 'Я', 'Ґ', 'Ђ', 'Ѓ', 'Є', 'Ѕ',
    'І', 'Ї', 'Ј', 'Љ', 'Њ', 'Ћ', 'Ќ', 'Ў', 'Џ', 'Ѐ'];
  const lower = ['а', 'б', 'в', 'г', 'д', 'е', 'ё', 'ж', 'з', 'и', 'й', 'к', 'л', 'м', 'н', 'о', 'п', 'р',
    'с', 'т', 'у', 'ф', 'х', 'ц', 'ч', 'ш', 'щ', 'ъ', 'ы', 'ь', 'э', 'ю', 'я', 'ґ', 'ђ', 'ѓ', 'є', 'ѕ',
    'і', 'ї', 'ј', 'љ', 'њ', 'ћ', 'ќ', 'ў', 'џ', 'ѐ'];
  const map = {};
  upper.forEach((ch, i) => { map[`afii${10017 + i}`] = ch; });
  lower.forEach((ch, i) => { map[`afii${10065 + i}`] = ch; });
  map.afii10023 = 'Ё';
  map.afii10071 = 'ё';
  return map;
})();

function glyphUnicode(g) {
  if (!g) return '';
  if (AGL[g]) return AGL[g];
  if (AFII[g]) return AFII[g];
  let m = /^uni([0-9A-Fa-f]{4,6})$/.exec(g);
  if (m) {
    const v = parseInt(m[1], 16);
    if (v <= 0x10ffff) return String.fromCodePoint(v);
  }
  m = /^u([0-9A-Fa-f]{4,6})$/.exec(g);
  if (m) {
    const v = parseInt(m[1], 16);
    if (v <= 0x10ffff) return String.fromCodePoint(v);
  }
  if (g.includes('.')) return glyphUnicode(g.slice(0, g.indexOf('.')));
  return '';
}

const WIN_ANSI = (() => {
  const t = new Array(256).fill('');
  for (let c = 32; c < 127; c++) t[c] = String.fromCharCode(c);
  for (let c = 160; c < 256; c++) t[c] = String.fromCharCode(c);
  const hi = { 0x80: '\u20ac', 0x82: '\u201a', 0x83: '\u0192', 0x84: '\u201e', 0x85: '\u2026', 0x86: '\u2020',
    0x87: '\u2021', 0x88: '\u02c6', 0x89: '\u2030', 0x8a: '\u0160', 0x8b: '\u2039', 0x8c: '\u0152',
    0x8e: '\u017d', 0x91: '\u2018', 0x92: '\u2019', 0x93: '\u201c', 0x94: '\u201d', 0x95: '\u2022',
    0x96: '\u2013', 0x97: '\u2014', 0x98: '\u02dc', 0x99: '\u2122', 0x9a: '\u0161', 0x9b: '\u203a',
    0x9c: '\u0153', 0x9e: '\u017e', 0x9f: '\u0178' };
  for (const [k, v] of Object.entries(hi)) t[k] = v;
  return t;
})();

const MAC_ROMAN = (() => {
  const t = new Array(256).fill('');
  for (let c = 32; c < 127; c++) t[c] = String.fromCharCode(c);
  const raw = [
    0x00c4, 0x00c5, 0x00c7, 0x00c9, 0x00d1, 0x00d6, 0x00dc, 0x00e1, 0x00e0, 0x00e2, 0x00e4, 0x00e3,
    0x00e5, 0x00e7, 0x00e9, 0x00e8, 0x00ea, 0x00eb, 0x00ed, 0x00ec, 0x00ee, 0x00ef, 0x00f1, 0x00f3,
    0x00f2, 0x00f4, 0x00f6, 0x00f5, 0x00fa, 0x00f9, 0x00fb, 0x00fc, 0x2020, 0x00b0, 0x00a2, 0x00a3,
    0x00a7, 0x2022, 0x00b6, 0x00df, 0x00ae, 0x00a9, 0x2122, 0x00b4, 0x00a8, 0x2260, 0x00c6, 0x00d8,
    0x221e, 0x00b1, 0x2264, 0x2265, 0x00a5, 0x00b5, 0x2202, 0x2211, 0x220f, 0x03c0, 0x222b, 0x00aa,
    0x00ba, 0x03a9, 0x00e6, 0x00f8, 0x00bf, 0x00a1, 0x00ac, 0x221a, 0x0192, 0x2248, 0x2206, 0x00ab,
    0x00bb, 0x2026, 0x00a0, 0x00c0, 0x00c3, 0x00d5, 0x0152, 0x0153, 0x2013, 0x2014, 0x201c, 0x201d,
    0x2018, 0x2019, 0x00f7, 0x25ca, 0x00ff, 0x0178, 0x2044, 0x20ac, 0x2039, 0x203a, 0xfb01, 0xfb02,
    0x2021, 0x00b7, 0x201a, 0x201e, 0x2030, 0x00c2, 0x00ca, 0x00c1, 0x00cb, 0x00c8, 0x00cd, 0x00ce,
    0x00cf, 0x00cc, 0x00d3, 0x00d4, 0xf8ff, 0x00d2, 0x00da, 0x00db, 0x00d9, 0x0131, 0x02c6, 0x02dc,
    0x00af, 0x02d8, 0x02d9, 0x02da, 0x00b8, 0x02dd, 0x02db, 0x02c7,
  ];
  raw.forEach((v, i) => { t[0x80 + i] = String.fromCharCode(v); });
  return t;
})();

const STANDARD = (() => {
  const t = new Array(256).fill('');
  for (let c = 32; c < 127; c++) t[c] = String.fromCharCode(c);
  t[0xa1] = '¡'; t[0xa2] = '¢'; t[0xa3] = '£'; t[0xa4] = '⁄'; t[0xa5] = '¥'; t[0xa6] = 'ƒ';
  t[0xa7] = '§'; t[0xa8] = '¤'; t[0xa9] = "'"; t[0xaa] = '“'; t[0xab] = '«'; t[0xac] = '‹';
  t[0xad] = '›'; t[0xae] = 'ﬁ'; t[0xaf] = 'ﬂ'; t[0xb1] = '–'; t[0xb2] = '†'; t[0xb3] = '‡';
  t[0xb4] = '·'; t[0xb6] = '¶'; t[0xb7] = '•'; t[0xb8] = '‚'; t[0xb9] = '„'; t[0xba] = '”';
  t[0xbb] = '»'; t[0xbc] = '…'; t[0xbd] = '‰'; t[0xbf] = '¿'; t[0xc1] = '`'; t[0xc2] = '´';
  t[0xc3] = 'ˆ'; t[0xc4] = '˜'; t[0xc5] = '¯'; t[0xc6] = '˘'; t[0xc7] = '˙'; t[0xc8] = '¨';
  t[0xca] = '˚'; t[0xcb] = '¸'; t[0xcd] = '˝'; t[0xce] = '˛'; t[0xcf] = 'ˇ'; t[0xd0] = '—';
  t[0xe1] = 'Æ'; t[0xe3] = 'ª'; t[0xe8] = 'Ł'; t[0xe9] = 'Ø'; t[0xea] = 'Œ'; t[0xeb] = 'º';
  t[0xf1] = 'æ'; t[0xf5] = 'ı'; t[0xf8] = 'ł'; t[0xf9] = 'ø'; t[0xfa] = 'œ'; t[0xfb] = 'ß';
  return t;
})();

const CP1251_HI = (() => {
  const t = new Array(256).fill('');
  for (let c = 0xc0; c <= 0xff; c++) t[c] = String.fromCharCode(0x0410 + (c - 0xc0));
  const hi = { 0x80: 'Ђ', 0x81: 'Ѓ', 0x82: '‚', 0x83: 'ѓ', 0x84: '„', 0x85: '…', 0x86: '†', 0x87: '‡',
    0x88: '€', 0x89: '‰', 0x8a: 'Љ', 0x8b: '‹', 0x8c: 'Њ', 0x8d: 'Ќ', 0x8e: 'Ћ', 0x8f: 'Џ',
    0x90: 'ђ', 0x91: '‘', 0x92: '’', 0x93: '“', 0x94: '”', 0x95: '•', 0x96: '–', 0x97: '—',
    0x98: '™', 0x99: 'љ', 0x9a: '›', 0x9b: 'њ', 0x9c: 'ќ', 0x9d: 'ћ', 0x9e: 'џ', 0x9f: 'Ї',
    0xa0: '\u00a0', 0xa1: 'Ў', 0xa2: 'ў', 0xa3: 'Ј', 0xa4: '¤', 0xa5: 'Ґ', 0xa6: '¦', 0xa7: '§',
    0xa8: 'Ё', 0xa9: '©', 0xaa: 'Є', 0xab: '«', 0xac: '¬', 0xad: '\u00ad', 0xae: '®', 0xaf: 'Ї',
    0xb0: '°', 0xb1: '±', 0xb2: 'І', 0xb3: 'і', 0xb4: 'ґ', 0xb5: 'µ', 0xb6: '¶', 0xb7: '·',
    0xb8: 'ё', 0xb9: '№', 0xba: 'є', 0xbb: '»', 0xbc: 'ј', 0xbd: 'Ѕ', 0xbe: 'ѕ', 0xbf: 'ї' };
  for (const [k, v] of Object.entries(hi)) t[k] = v;
  return t;
})();

function decodePdfText(bytes) {
  if (!bytes || !bytes.length) return '';
  if (bytes[0] === 0xfe && bytes[1] === 0xff) {
    let s = '';
    for (let i = 2; i + 1 < bytes.length; i += 2) s += String.fromCharCode((bytes[i] << 8) | bytes[i + 1]);
    return s;
  }
  if (bytes[0] === 0xff && bytes[1] === 0xfe) {
    let s = '';
    for (let i = 2; i + 1 < bytes.length; i += 2) s += String.fromCharCode(bytes[i] | (bytes[i + 1] << 8));
    return s;
  }
  const special = { 0x18: '˘', 0x19: 'ˇ', 0x1a: 'ˆ', 0x1b: '˙', 0x1c: '˝', 0x1d: '˛', 0x1e: '˚', 0x1f: '˜',
    0x80: '•', 0x81: '†', 0x82: '‡', 0x83: '…', 0x84: '—', 0x85: '–', 0x86: 'ƒ', 0x87: '⁄', 0x88: '‹',
    0x89: '›', 0x8a: '−', 0x8b: '‰', 0x8c: '„', 0x8d: '“', 0x8e: '”', 0x8f: '‘', 0x90: '’', 0x91: '‚',
    0x92: '™', 0x93: 'ﬁ', 0x94: 'ﬂ', 0x95: 'Ł', 0x96: 'Œ', 0x97: 'Š', 0x98: 'Ÿ', 0x99: 'Ž', 0x9a: 'ı',
    0x9b: 'ł', 0x9c: 'œ', 0x9d: 'š', 0x9e: 'ž', 0xa0: '€' };
  let s = '';
  for (const c of bytes) s += special[c] ?? String.fromCharCode(c);
  return s;
}

function utf16FromHex(bytes) {
  let s = '';
  for (let i = 0; i + 1 < bytes.length; i += 2) s += String.fromCharCode((bytes[i] << 8) | bytes[i + 1]);
  return s.length ? s : decodePdfText(bytes);
}

function incUnicode(str, delta) {
  if (!str) return str;
  const codes = [];
  for (let i = 0; i < str.length; i++) codes.push(str.charCodeAt(i));
  let carry = delta;
  for (let i = codes.length - 1; i >= 0 && carry; i--) {
    const v = codes[i] + carry;
    codes[i] = v & 0xffff;
    carry = Math.floor(v / 0x10000);
  }
  return String.fromCharCode(...codes);
}

/** CMap ToUnicode: codespacerange, bfchar, bfrange (в том числе массивы). */
function parseCMap(bytes) {
  const lex = new Lexer(bytes, 0);
  const codespaces = [];
  const chars = new Map();
  const ranges = [];
  let mode = null;
  while (lex.pos < bytes.length) {
    lex.skipWs();
    if (lex.pos >= bytes.length) break;
    const save = lex.pos;
    const v = lex.readValue();
    if (typeof v === 'string') {
      if (v === 'begincodespacerange') mode = 'codespace';
      else if (v === 'endcodespacerange' || v === 'endbfchar' || v === 'endbfrange') mode = null;
      else if (v === 'beginbfchar') mode = 'bfchar';
      else if (v === 'beginbfrange') mode = 'bfrange';
      continue;
    }
    if (!mode) {
      if (lex.pos === save) lex.pos++;
      continue;
    }
    if (mode === 'codespace') {
      const lo = v instanceof PdfStr ? v.bytes : null;
      const hi = lex.readValue();
      const hiB = hi instanceof PdfStr ? hi.bytes : null;
      if (lo && hiB) {
        codespaces.push({ lo: bytesToInt(lo), hi: bytesToInt(hiB), len: Math.max(lo.length, 1) });
      }
    } else if (mode === 'bfchar') {
      const dst = lex.readValue();
      if (v instanceof PdfStr && dst instanceof PdfStr) chars.set(bytesToInt(v.bytes), utf16FromHex(dst.bytes));
      else if (v instanceof PdfStr && dst instanceof PdfName) chars.set(bytesToInt(v.bytes), glyphUnicode(dst.name));
    } else if (mode === 'bfrange') {
      const hi = lex.readValue();
      const dst = lex.readValue();
      if (v instanceof PdfStr && hi instanceof PdfStr) {
        const lo = bytesToInt(v.bytes), h = bytesToInt(hi.bytes);
        if (Array.isArray(dst)) {
          dst.forEach((d, k) => {
            if (d instanceof PdfStr) chars.set(lo + k, utf16FromHex(d.bytes));
          });
        } else if (dst instanceof PdfStr) {
          const start = utf16FromHex(dst.bytes);
          for (let c = lo; c <= h && c - lo < 65536; c++) chars.set(c, incUnicode(start, c - lo));
        }
      }
    }
  }
  return { codespaces, chars, ranges };
}

function bytesToInt(bytes) {
  let v = 0;
  for (const b of bytes) v = v * 256 + b;
  return v;
}

const cp1251char = (code) => CP1251_HI[code] || String.fromCharCode(code);

function encodingTable(doc, enc) {
  const e = resolve(doc, enc);
  if (e instanceof PdfName || typeof e === 'string') {
    const n = name(e);
    if (n === 'WinAnsiEncoding') return { table: WIN_ANSI, known: true };
    if (n === 'MacRomanEncoding') return { table: MAC_ROMAN, known: true };
    if (n === 'StandardEncoding') return { table: STANDARD, known: true };
    return { table: null, known: false };
  }
  if (e && typeof e === 'object' && !Array.isArray(e)) {
    const base = encodingTable(doc, e.BaseEncoding);
    const table = base.table ? base.table.slice() : new Array(256).fill('');
    const known = base.known;
    const diffs = resolve(doc, e.Differences);
    if (Array.isArray(diffs)) {
      let code = 0;
      for (const d of diffs) {
        if (typeof d === 'number') code = d;
        else if (d instanceof PdfName) { if (code >= 0 && code < 256) table[code] = glyphUnicode(d.name); code++; }
      }
      return { table, known: true };
    }
    return { table: base.table, known };
  }
  return { table: null, known: false };
}

async function loadFont(doc, ref, inflate) {
  const dict = resolve(doc, ref);
  if (!dict || typeof dict !== 'object' || Array.isArray(dict)) return defaultFont();
  let promise = doc.fontCache.get(dict);
  if (promise) return promise;
  promise = (async () => {
    const subtype = name(dict.Subtype);
    const type0 = subtype === 'Type0';
    const baseFont = name(dict.BaseFont) || '';
    let cmap = null;
    if (dict.ToUnicode) {
      try {
        const st = resolve(doc, dict.ToUnicode);
        if (st instanceof PdfStream) cmap = parseCMap(await decodeStreamFull(doc, st, inflate));
      } catch { /* без ToUnicode */ }
    }
    const enc = type0 ? { table: null, known: false } : encodingTable(doc, dict.Encoding);
    const descendant = type0 ? resolve(doc, asArray(resolve(doc, dict.DescendantFonts))[0]) : null;
    const info = descendant && typeof descendant === 'object' ? descendant : dict;
    const descriptor = resolve(doc, info.FontDescriptor) || resolve(doc, dict.FontDescriptor) || {};
    const flags = Number(resolve(doc, descriptor.Flags)) || 0;
    const weight = Number(resolve(doc, descriptor.FontWeight)) || Number(resolve(doc, info.FontWeight)) || 0;
    const sym = /symbol|dingbat|wingding/i.test(baseFont);
    const symbolic = sym || ((flags & 4) && !(flags & 32));
    const twoByte = type0 || (cmap && cmap.codespaces.some((c) => c.len >= 2));
    const widths = new Map();
    let defaultWidth = Number(resolve(doc, info.DW)) || Number(resolve(doc, info.MissingWidth)) || 0;
    if (type0) {
      const W = resolve(doc, info.W);
      if (Array.isArray(W)) {
        for (let i = 0; i < W.length;) {
          const first = Number(resolve(doc, W[i]));
          const next = resolve(doc, W[i + 1]);
          if (Array.isArray(next)) {
            next.forEach((w, k) => widths.set(first + k, Number(resolve(doc, w)) || 0));
            i += 2;
          } else {
            const last = Number(next), w = Number(resolve(doc, W[i + 2])) || 0;
            for (let c = first; c <= last; c++) widths.set(c, w);
            i += 3;
          }
        }
      }
      if (!defaultWidth) defaultWidth = 1000;
    } else {
      const firstChar = Number(resolve(doc, dict.FirstChar)) || 0;
      const arr = resolve(doc, dict.Widths);
      if (Array.isArray(arr)) arr.forEach((w, k) => widths.set(firstChar + k, Number(resolve(doc, w)) || 0));
      if (!defaultWidth) defaultWidth = Number(resolve(doc, descriptor.MissingWidth)) || 0;
      if (!defaultWidth) defaultWidth = 500;
    }
    const bold = /bold|black|heavy|semibold|demibold/i.test(baseFont) || weight >= 600 || (flags & (1 << 18)) !== 0;
    const italic = /italic|oblique/i.test(baseFont) || (flags & (1 << 6)) !== 0;
    const codeLen = (bytes, i) => {
      if (cmap && cmap.codespaces.length) {
        for (const cs of cmap.codespaces) {
          const remain = bytes.length - i;
          if (remain < cs.len) continue;
          let v = 0;
          for (let k = 0; k < cs.len; k++) v = v * 256 + bytes[i + k];
          if (v >= cs.lo && v <= cs.hi) return { code: v, len: cs.len };
        }
        return { code: bytes[i], len: 1 };
      }
      if (twoByte) return { code: (bytes[i] << 8) | (bytes[i + 1] ?? 0), len: 2 };
      return { code: bytes[i], len: 1 };
    };
    const lookup = (code, len, byte) => {
      if (cmap && cmap.chars.has(code)) return cmap.chars.get(code);
      if (enc.table) {
        if (len === 1 && enc.table[byte]) return enc.table[byte];
        const s = enc.table[code & 255];
        if (s) return s;
      }
      if (!symbolic && len === 1 && byte >= 0x80) return cp1251char(byte);
      return String.fromCharCode(code);
    };
    const decode = (bytes) => {
      let s = '';
      for (let i = 0; i < bytes.length;) {
        const { code, len } = codeLen(bytes, i);
        s += lookup(code, len, bytes[i]);
        i += len || 1;
      }
      return s;
    };
    const width = (bytes) => {
      let w = 0;
      for (let i = 0; i < bytes.length;) {
        const { code, len } = codeLen(bytes, i);
        let v = widths.get(code);
        if (v == null) v = defaultWidth;
        if (!type0 && !v) v = 500;
        w += v;
        i += len || 1;
      }
      return w;
    };
    const spaceCodes = new Set([32]);
    return {
      subtype, baseFont, bold, italic, twoByte, decode, width, spaceCodes,
      widthOf: (code) => widths.get(code) ?? defaultWidth,
      isSpace: (bytes) => bytes.length === 1 && bytes[0] === 32,
    };
  })();
  doc.fontCache.set(dict, promise);
  return promise;
}

function defaultFont() {
  return { baseFont: '', bold: false, italic: false, twoByte: false,
    decode: (b) => latin1(b), width: (b) => b.length * 500, widthOf: () => 500,
    isSpace: (b) => b.length === 1 && b[0] === 32 };
}

/* ───────────────────────── содержимое страницы: текст и картинки ───────────────────────── */

function mul(m, n) {
  return [
    m[0] * n[0] + m[1] * n[2], m[0] * n[1] + m[1] * n[3],
    m[2] * n[0] + m[3] * n[2], m[2] * n[1] + m[3] * n[3],
    m[4] * n[0] + m[5] * n[2] + n[4], m[4] * n[1] + m[5] * n[3] + n[5],
  ];
}
const applyM = (m, x, y) => ({ x: m[0] * x + m[2] * y + m[4], y: m[1] * x + m[3] * y + m[5] });

function skipInlineImage(lex) {
  const dict = {};
  while (lex.pos < lex.b.length) {
    lex.skipWs();
    const save = lex.pos;
    const v = lex.readValue();
    if (typeof v === 'string' && v === 'ID') break;
    if (v instanceof PdfName) {
      lex.skipWs();
      dict[v.name] = lex.readValue();
    } else if (lex.pos === save) lex.pos++;
  }
  const b = lex.b;
  if (isWs(b[lex.pos])) lex.pos++;
  const start = lex.pos;
  let len = Number(dict.L ?? dict.Length);
  if (!Number.isFinite(len)) {
    const w = Number(dict.W ?? dict.Width);
    const h = Number(dict.H ?? dict.Height);
    const bpc = Number(dict.BPC ?? dict.BitsPerComponent) || 8;
    const cs = name(dict.CS ?? dict.ColorSpace);
    const comp = /RGB/i.test(cs) ? 3 : /CMYK/i.test(cs) ? 4 : /I/i.test(cs) && /Index/i.test(cs) ? 1 : 1;
    if (w > 0 && h > 0) len = Math.ceil(w * comp * bpc / 8) * h;
  }
  if (Number.isFinite(len) && len >= 0) {
    lex.pos = Math.min(b.length, start + len);
    while (lex.pos < b.length && isWs(b[lex.pos])) lex.pos++;
    if (b[lex.pos] === 0x45 && b[lex.pos + 1] === 0x49) lex.pos += 2;
    return;
  }
  for (let i = start; i < b.length - 1; i++) {
    if (b[i] === 0x45 && b[i + 1] === 0x49 && (i === start || isWs(b[i - 1]))
        && (i + 2 >= b.length || isWs(b[i + 2]) || isDelim(b[i + 2]))) {
      lex.pos = i + 2;
      return;
    }
  }
  lex.pos = b.length;
}

function colorSpaceInfo(doc, cs) {
  const v = resolve(doc, cs);
  if (v instanceof PdfName || typeof v === 'string') {
    const n = name(v);
    if (/Gray/i.test(n)) return { kind: 'gray', comps: 1 };
    if (/RGB/i.test(n)) return { kind: 'rgb', comps: 3 };
    if (/CMYK/i.test(n)) return { kind: 'cmyk', comps: 4 };
    return { kind: 'gray', comps: 1, name: n };
  }
  if (Array.isArray(v)) {
    const base = name(resolve(doc, v[0]));
    if (base === 'Indexed' || base === 'I') return { kind: 'indexed', comps: 1, hival: Number(resolve(doc, v[2])) || 0, lookup: v[3], base: colorSpaceInfo(doc, v[1]) };
    if (base === 'ICCBased') {
      const st = resolve(doc, v[1]);
      const n = Number(resolve(doc, st?.dict?.N)) || 3;
      return n === 1 ? { kind: 'gray', comps: 1 } : n === 4 ? { kind: 'cmyk', comps: 4 } : { kind: 'rgb', comps: 3 };
    }
    return colorSpaceInfo(doc, v[0]);
  }
  return { kind: 'gray', comps: 1 };
}

async function decodePixels(doc, stream, inflate) {
  const data = stream.bytes;
  const width = Number(resolve(doc, stream.dict.Width ?? stream.dict.W)) || 0;
  const height = Number(resolve(doc, stream.dict.Height ?? stream.dict.H)) || 0;
  let bpc = Number(resolve(doc, stream.dict.BitsPerComponent ?? stream.dict.BPC)) || 8;
  if (!width || !height) return null;
  if (bpc !== 1 && bpc !== 2 && bpc !== 4 && bpc !== 8) bpc = 8;
  let cs = colorSpaceInfo(doc, stream.dict.ColorSpace ?? stream.dict.CS);
  let palette = null;
  let indexed = false;
  if (cs.kind === 'indexed') {
    indexed = true;
    let lookup = resolve(doc, cs.lookup);
    if (lookup instanceof PdfStream) {
      try { lookup = await decodeStreamFull(doc, lookup, inflate); } catch { lookup = new Uint8Array(0); }
    }
    if (lookup instanceof PdfStr) lookup = lookup.bytes;
    palette = lookup instanceof Uint8Array ? lookup : new Uint8Array(0);
    cs = cs.base || { kind: 'rgb', comps: 3 };
  }
  const dataComps = indexed ? 1 : cs.kind === 'cmyk' ? 4 : cs.kind === 'rgb' ? 3 : 1;
  const rowBytes = Math.ceil(width * dataComps * bpc / 8);
  const maxVal = (1 << bpc) - 1;
  const out = new Uint8ClampedArray(width * height * 4);
  const sample = (row, x, comp) => {
    const bit = (x * dataComps + comp) * bpc;
    const pos = row * rowBytes + (bit >> 3);
    const shift = 8 - bpc - (bit & 7);
    const byte = data[pos] ?? 0;
    const raw = (byte >> shift) & maxVal;
    return bpc === 8 ? raw : Math.round(raw * 255 / maxVal);
  };
  for (let y = 0; y < height; y++) {
    for (let x = 0; x < width; x++) {
      const o = (y * width + x) * 4;
      let r = 0, g = 0, b = 0;
      if (indexed) {
        const idx = Math.round(sample(y, x, 0) * maxVal / 255);
        if (cs.kind === 'rgb') {
          r = palette[idx * 3] ?? 0; g = palette[idx * 3 + 1] ?? 0; b = palette[idx * 3 + 2] ?? 0;
        } else if (cs.kind === 'cmyk') {
          const c = palette[idx * 4] ?? 0, m = palette[idx * 4 + 1] ?? 0, yy = palette[idx * 4 + 2] ?? 0, k = palette[idx * 4 + 3] ?? 0;
          r = 255 * (1 - c / 255) * (1 - k / 255);
          g = 255 * (1 - m / 255) * (1 - k / 255);
          b = 255 * (1 - yy / 255) * (1 - k / 255);
        } else {
          r = g = b = palette[idx] ?? 0;
        }
      } else if (cs.kind === 'rgb') {
        r = sample(y, x, 0); g = sample(y, x, 1); b = sample(y, x, 2);
      } else if (cs.kind === 'cmyk') {
        const c = sample(y, x, 0), m = sample(y, x, 1), yy = sample(y, x, 2), k = sample(y, x, 3);
        r = 255 * (1 - c / 255) * (1 - k / 255);
        g = 255 * (1 - m / 255) * (1 - k / 255);
        b = 255 * (1 - yy / 255) * (1 - k / 255);
      } else {
        r = g = b = sample(y, x, 0);
      }
      out[o] = r; out[o + 1] = g; out[o + 2] = b; out[o + 3] = 255;
    }
  }
  return { width, height, data: out };
}

async function imageInfo(doc, resName, stream, ctm, box, rot, inflate) {
  const d = stream.dict;
  const pixelWidth = Number(resolve(doc, d.Width ?? d.W)) || 0;
  const pixelHeight = Number(resolve(doc, d.Height ?? d.H)) || 0;
  const bpc = Number(resolve(doc, d.BitsPerComponent ?? d.BPC)) || 8;
  const csRaw = resolve(doc, d.ColorSpace ?? d.CS);
  const csName = Array.isArray(csRaw) ? name(resolve(doc, csRaw[0])) : name(csRaw);
  let filters = resolve(doc, d.Filter);
  if (!Array.isArray(filters)) filters = filters == null ? [] : [filters];
  const firstFilter = filters.length ? filterCanonical(filters[0]) : null;
  const pts = [[0, 0], [1, 0], [0, 1], [1, 1]].map(([x, y]) => {
    const u = applyM(ctm, x, y);
    return mapPoint(u.x, u.y, box, rot);
  });
  const xs = pts.map((p) => p.x), ys = pts.map((p) => p.y);
  const x = Math.min(...xs), y = Math.min(...ys);
  const w = Math.max(...xs) - x, h = Math.max(...ys) - y;
  const encodedBytes = stream.bytes;
  let bytes = encodedBytes;
  let decodable = true;
  let parms = resolve(doc, d.DecodeParms ?? d.DP);
  if (!Array.isArray(parms)) parms = parms == null ? [] : [parms];
  for (let i = 0; i < filters.length; i++) {
    const f = filterCanonical(filters[i]);
    if (IMAGE_FILTERS.has(f)) { decodable = false; break; }
    const p = resolve(doc, parms[i]) || {};
    if (f === 'FlateDecode') bytes = applyPredictor(await inflate(bytes), p);
    else if (f === 'ASCIIHexDecode') bytes = asciiHex(bytes);
    else if (f === 'ASCII85Decode') bytes = ascii85(bytes);
    else if (f === 'LZWDecode') bytes = lzwDecode(bytes, p.EarlyChange === 0 ? 0 : 1);
    else if (f === 'RunLengthDecode') bytes = runLength(bytes);
    else break;
  }
  let decoded = null;
  if (decodable) {
    const fake = new PdfStream({ ...d, Width: pixelWidth, Height: pixelHeight, BitsPerComponent: bpc, ColorSpace: csRaw },
      bytes, 0);
    try { decoded = await decodePixels(doc, fake, inflate); } catch { decoded = null; }
  }
  return {
    id: resName, x, y, w, h, pixelWidth, pixelHeight, bpc,
    colorSpace: csName || null, filter: firstFilter, bytes: encodedBytes, decoded,
  };
}

function addTextItem(ctx, bytes, font) {
  const str = font.decode(bytes);
  if (str === '' ) return;
  const T = mul([ctx.fontSize * ctx.th, 0, 0, ctx.fontSize, 0, ctx.ts], mul(ctx.tm, ctx.ctm));
  const size = Math.hypot(T[2], T[3]);
  let adv = 0;
  const space = font.isSpace ? font.isSpace(bytes) : bytes.length === 1 && bytes[0] === 32;
  if (font.twoByte) {
    for (let i = 0; i < bytes.length;) {
      const step = 2;
      const code = (bytes[i] << 8) | (bytes[i + 1] ?? 0);
      const w = font.widthOf(code);
      adv += (w / 1000 * ctx.fontSize + ctx.tc + (code === 32 ? ctx.tw : 0)) * ctx.th;
      i += step;
    }
  } else {
    for (const b of bytes) {
      const w = font.widthOf(b);
      adv += (w / 1000 * ctx.fontSize + ctx.tc + (b === 32 ? ctx.tw : 0)) * ctx.th;
    }
  }
  const start = applyM(mul(ctx.tm, ctx.ctm), 0, ctx.ts);
  const endM = mul([1, 0, 0, 1, adv, 0], ctx.tm);
  const end = applyM(endM, 0, ctx.ts);
  const p = mapPoint(start.x, start.y, ctx.box, ctx.rot);
  ctx.items.push({
    str, x: p.x, y: p.y,
    w: Math.hypot(end.x - start.x, end.y - start.y),
    h: size, size,
    font: font.baseFont, bold: !!font.bold, italic: !!font.italic,
  });
  ctx.tm = mul([1, 0, 0, 1, adv, 0], ctx.tm);
}

async function runContent(doc, data, resources, ctx, depth) {
  if (depth > 12) return;
  const lex = new Lexer(data, 0);
  const stack = [];
  let operands = [];
  const b = data;
  while (lex.pos < b.length) {
    lex.skipWs();
    if (lex.pos >= b.length) break;
    const save = lex.pos;
    const tok = lex.readValue();
    if (typeof tok === 'string') {
      if (tok === 'BI') { skipInlineImage(lex); operands = []; continue; }
      if (tok === '') { lex.pos = save + 1; operands = []; continue; }
      switch (tok) {
        case 'q': stack.push({ ...ctx, tm: ctx.tm.slice(), tlm: ctx.tlm.slice(), ctm: ctx.ctm.slice() }); break;
        case 'Q': {
          const s = stack.pop();
          if (s) { ctx.ctm = s.ctm; ctx.tm = s.tm; ctx.tlm = s.tlm; ctx.fontSize = s.fontSize; ctx.font = s.font; ctx.tc = s.tc; ctx.tw = s.tw; ctx.th = s.th; ctx.tl = s.tl; ctx.ts = s.ts; }
          break;
        }
        case 'cm': if (operands.length >= 6) ctx.ctm = mul(operands.slice(-6).map(Number), ctx.ctm); break;
        case 'BT': ctx.tm = [1, 0, 0, 1, 0, 0]; ctx.tlm = [1, 0, 0, 1, 0, 0]; break;
        case 'ET': break;
        case 'Tf': {
          const fname = operands.length >= 2 ? name(operands[operands.length - 2]) : '';
          ctx.fontSize = Number(operands[operands.length - 1]) || 0;
          const fonts = resolve(doc, resources && resources.Font) || {};
          const ref = fonts && fonts[fname];
          ctx.font = ref ? await loadFont(doc, ref, ctx.inflate) : defaultFont();
          break;
        }
        case 'Td': if (operands.length >= 2) { const [tx, ty] = operands.slice(-2).map(Number); ctx.tlm = mul([1, 0, 0, 1, tx, ty], ctx.tlm); ctx.tm = ctx.tlm.slice(); } break;
        case 'TD': if (operands.length >= 2) { const [tx, ty] = operands.slice(-2).map(Number); ctx.tl = -ty; ctx.tlm = mul([1, 0, 0, 1, tx, ty], ctx.tlm); ctx.tm = ctx.tlm.slice(); } break;
        case 'Tm': if (operands.length >= 6) { ctx.tm = operands.slice(-6).map(Number); ctx.tlm = ctx.tm.slice(); } break;
        case 'T*': ctx.tlm = mul([1, 0, 0, 1, 0, -ctx.tl], ctx.tlm); ctx.tm = ctx.tlm.slice(); break;
        case 'TL': ctx.tl = Number(operands[operands.length - 1]) || 0; break;
        case 'Tc': ctx.tc = Number(operands[operands.length - 1]) || 0; break;
        case 'Tw': ctx.tw = Number(operands[operands.length - 1]) || 0; break;
        case 'Tz': ctx.th = (Number(operands[operands.length - 1]) || 0) / 100; break;
        case 'Ts': ctx.ts = Number(operands[operands.length - 1]) || 0; break;
        case 'Tj': {
          const s = operands[operands.length - 1];
          if (s instanceof PdfStr && ctx.font) addTextItem(ctx, s.bytes, ctx.font);
          break;
        }
        case 'TJ': {
          const arr = operands[operands.length - 1];
          if (Array.isArray(arr) && ctx.font) {
            for (const el of arr) {
              if (el instanceof PdfStr) addTextItem(ctx, el.bytes, ctx.font);
              else if (typeof el === 'number') {
                const adv = -el / 1000 * ctx.fontSize * ctx.th;
                ctx.tm = mul([1, 0, 0, 1, adv, 0], ctx.tm);
              }
            }
          }
          break;
        }
        case "'": {
          ctx.tlm = mul([1, 0, 0, 1, 0, -ctx.tl], ctx.tlm); ctx.tm = ctx.tlm.slice();
          const s = operands[operands.length - 1];
          if (s instanceof PdfStr && ctx.font) addTextItem(ctx, s.bytes, ctx.font);
          break;
        }
        case '"': {
          if (operands.length >= 3) {
            ctx.tw = Number(operands[operands.length - 3]) || 0;
            ctx.tc = Number(operands[operands.length - 2]) || 0;
          }
          ctx.tlm = mul([1, 0, 0, 1, 0, -ctx.tl], ctx.tlm); ctx.tm = ctx.tlm.slice();
          const s = operands[operands.length - 1];
          if (s instanceof PdfStr && ctx.font) addTextItem(ctx, s.bytes, ctx.font);
          break;
        }
        case 'Do': {
          const nm = name(operands[operands.length - 1]);
          const xobjs = resolve(doc, resources && resources.XObject) || {};
          const xref = xobjs && xobjs[nm];
          const x = resolve(doc, xref);
          if (x instanceof PdfStream) {
            const subtype = name(x.dict.Subtype);
            if (subtype === 'Image') {
              if (ctx.wantImages) {
                try {
                  const info = await imageInfo(doc, nm, x, ctx.ctm, ctx.box, ctx.rot, ctx.inflate);
                  ctx.images.push(info);
                  ctx.cover = Math.max(ctx.cover, info.w * info.h);
                } catch { /* битая картинка */ }
              } else {
                const pts = [[0, 0], [1, 0], [0, 1], [1, 1]].map(([x2, y2]) => {
                  const u = applyM(ctx.ctm, x2, y2);
                  return mapPoint(u.x, u.y, ctx.box, ctx.rot);
                });
                const xs = pts.map((p) => p.x), ys = pts.map((p) => p.y);
                ctx.cover = Math.max(ctx.cover, (Math.max(...xs) - Math.min(...xs)) * (Math.max(...ys) - Math.min(...ys)));
              }
            } else if (subtype === 'Form') {
              if (!ctx.forms.has(x)) {
                ctx.forms.add(x);
                const formRes = resolve(doc, x.dict.Resources) || resources || {};
                const matrix = resolve(doc, x.dict.Matrix);
                const saved = ctx.ctm;
                if (Array.isArray(matrix) && matrix.length === 6) ctx.ctm = mul(matrix.map(Number), ctx.ctm);
                const fdata = await decodeStreamFull(doc, x, ctx.inflate);
                await runContent(doc, fdata, formRes, ctx, depth + 1);
                ctx.ctm = saved;
                ctx.forms.delete(x);
              }
            }
          }
          break;
        }
        default: break;
      }
      operands = [];
    } else {
      operands.push(tok);
      if (operands.length > 64) operands = operands.slice(-64);
    }
  }
}

/* ───────────────────────── оглавление, сведения ───────────────────────── */

function pageIndexOf(doc, ref, pageByNum) {
  if (ref instanceof PdfRef) return pageByNum.get(ref.num) ?? null;
  return null;
}

function namedDestination(doc, catalog, key) {
  const dests = resolve(doc, catalog && catalog.Dests);
  if (dests && typeof dests === 'object') {
    const d = resolve(doc, dests[key]);
    if (d) return d;
  }
  const names = resolve(doc, catalog && catalog.Names);
  const tree = resolve(doc, names && names.Dests);
  if (!tree) return null;
  const walk = (node, depth) => {
    if (!node || depth > 8) return null;
    const arr = resolve(doc, node.Names);
    if (Array.isArray(arr)) {
      for (let i = 0; i + 1 < arr.length; i += 2) {
        const nm = arr[i] instanceof PdfStr ? decodePdfText(arr[i].bytes) : name(arr[i]);
        if (nm === key) return resolve(doc, arr[i + 1]);
      }
    }
    for (const kid of asArray(resolve(doc, node.Kids))) {
      const r = walk(resolve(doc, kid), depth + 1);
      if (r) return r;
    }
    return null;
  };
  return walk(tree, 0);
}

function destToPage(doc, dest, catalog, pageByNum) {
  let d = resolve(doc, dest);
  if (d instanceof PdfName || d instanceof PdfStr) d = namedDestination(doc, catalog, d instanceof PdfName ? d.name : decodePdfText(d.bytes));
  d = resolve(doc, d);
  if (Array.isArray(d) && d.length) return pageIndexOf(doc, d[0], pageByNum);
  return null;
}

function readOutline(doc, catalog, pageByNum) {
  const out = [];
  const outlines = resolve(doc, catalog && catalog.Outlines);
  if (!outlines) return out;
  const seen = new Set();
  const walk = (node, level) => {
    let cur = resolve(doc, node);
    let guard = 0;
    while (cur && !seen.has(cur) && guard++ < 2000) {
      seen.add(cur);
      const title = cur.Title instanceof PdfStr ? decodePdfText(cur.Title.bytes) : '';
      let dest = cur.Dest;
      if (!dest) {
        const act = resolve(doc, cur.A);
        if (act && name(act.S) === 'GoTo') dest = act.D;
      }
      const page = dest ? destToPage(doc, dest, catalog, pageByNum) : null;
      out.push({ title, page, level });
      const first = resolve(doc, cur.First);
      if (first) walk(first, level + 1);
      cur = resolve(doc, cur.Next);
    }
  };
  walk(outlines.First, 0);
  return out;
}

function readInfo(doc) {
  const raw = resolve(doc, doc.trailer && doc.trailer.Info);
  const out = { Title: '', Author: '', Subject: '', Producer: '', CreationDate: '' };
  if (raw && typeof raw === 'object') {
    for (const k of Object.keys(out)) {
      const v = resolve(doc, raw[k]);
      if (v instanceof PdfStr) out[k] = decodePdfText(v.bytes);
      else if (typeof v === 'string') out[k] = v;
    }
  }
  return out;
}

/* ───────────────────────── открытие и чтение ───────────────────────── */

/** Низкий уровень: таблица ссылок, объекты, дерево страниц — для отладки. */
export async function openPdf(input, { inflate = defaultInflate } = {}) {
  const bytes = toBytes(input);
  const head = latin1(bytes.subarray(0, Math.min(bytes.length, 32)));
  const vm = /%PDF-(\d+\.\d+)/.exec(head);
  const doc = {
    bytes, version: vm ? vm[1] : null, objects: new Map(), streams: [], fontCache: new Map(),
    trailer: {}, catalog: null, pageInfos: [], encrypted: false,
  };
  let xref = null;
  try { xref = await readXref(doc, inflate); } catch { xref = null; }
  if (xref) {
    doc.entries = xref.entries;
    doc.trailer = xref.trailer;
    try { await loadObjects(doc, inflate); } catch { /* ниже — запасной путь */ }
    const root = doc.trailer && doc.trailer.Root;
    const rootObj = root ? resolve(doc, root) : null;
    if (!rootObj || typeof rootObj !== 'object' || Array.isArray(rootObj)
        || (!rootObj.Pages && name(rootObj.Type) !== 'Catalog')) {
      doc.objects.clear();
      doc.streams = [];
      doc.trailer = doc.trailer || {};
      scanObjects(doc);
      await expandAllObjStm(doc, inflate);
    }
  } else {
    scanObjects(doc);
    await expandAllObjStm(doc, inflate);
  }
  doc.encrypted = !!(doc.trailer && doc.trailer.Encrypt);
  doc.resolve = (v) => resolve(doc, v);
  fixStreamLengths(doc);
  doc.catalog = resolve(doc, doc.trailer && doc.trailer.Root);
  if (!doc.catalog) {
    for (const [, v] of doc.objects) {
      const d = v instanceof PdfStream ? v.dict : v;
      if (d && name(d.Type) === 'Catalog') { doc.catalog = d; break; }
    }
  }
  doc.pageInfos = collectPages(doc);
  const pageByNum = new Map();
  doc.pageInfos.forEach((p, i) => { if (p.num != null) pageByNum.set(p.num, i); });
  doc.pageByNum = pageByNum;

  return {
    version: doc.version,
    trailer: doc.trailer,
    catalog: doc.catalog,
    getObject: (num) => doc.objects.get(num) ?? null,
    pages: doc.pageInfos.map((p) => p.dict),
    pageInfos: doc.pageInfos,
    entries: doc.entries,
    encrypted: doc.encrypted,
    resolve: (v) => resolve(doc, v),
    decodeStream: (st) => decodeStreamFull(doc, st, inflate),
    _doc: doc,
  };
}

/** Рита читает книгу: страницы с текстом, местом картинок и признаком скана. */
export async function readPdf(input, { inflate = defaultInflate, password = null, maxPages = Infinity, images = true } = {}) {
  const opened = await openPdf(input, { inflate });
  const doc = opened._doc;
  const encrypted = !!doc.encrypted;
  const all = doc.pageInfos;
  const limit = Math.max(0, Math.min(all.length, Number.isFinite(maxPages) ? maxPages : all.length));
  const pages = [];
  for (let index = 0; index < limit; index++) {
    const info = all[index];
    const box = pageBox(doc, info);
    const width = box[2] - box[0], height = box[3] - box[1];
    const rotate = pageRotate(doc, info);
    const page = { index, width, height, rotate, items: [], images: [], scanned: false };
    if (!encrypted) {
      try {
        const resources = resolve(doc, info.attrs.Resources) || {};
        const contents = resolve(doc, info.dict.Contents);
        const streams = asArray(contents).map((c) => resolve(doc, c)).filter((s) => s instanceof PdfStream);
        const ctx = {
          ctm: [1, 0, 0, 1, 0, 0], tm: [1, 0, 0, 1, 0, 0], tlm: [1, 0, 0, 1, 0, 0],
          font: null, fontSize: 0, tc: 0, tw: 0, th: 1, tl: 0, ts: 0,
          items: page.items, images: page.images, forms: new Set(), cover: 0,
          box, rot: rotate, inflate, wantImages: images,
        };
        for (const st of streams) {
          try {
            const data = await decodeStreamFull(doc, st, inflate);
            await runContent(doc, data, resources, ctx, 0);
          } catch { /* битый поток страницы */ }
        }
        const chars = page.items.reduce((n, it) => n + String(it.str).replace(/\s+/g, '').length, 0);
        const area = Math.max(1, width * height);
        page.scanned = chars < 20 && ctx.cover / area > 0.6;
      } catch { /* страница без содержимого */ }
    } else {
      // Шифрование не поддерживается: размеры страниц известны, текста нет — файл не роняет чтение.
      page.scanned = false;
    }
    pages.push(page);
  }
  const info = readInfo(doc);
  const outline = encrypted ? [] : readOutline(doc, doc.catalog, doc.pageByNum);
  return {
    version: doc.version,
    pageCount: all.length,
    encrypted,
    info,
    outline,
    pages,
  };
}
