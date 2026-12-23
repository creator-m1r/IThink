#!/usr/bin/env node
/**
 * Независимый оракул токенизации Qwen2 — на Node, по одному только tokenizer.json.
 *
 *   node Rita/tools/graph/tokenizer-oracle.mjs --model=~/mir-models/qwen--qwen2.5-0.5b-instruct \
 *       [--db=Rita/var/graph/.../unpacked/model.sqlite] [--fuzz=300] [--check]
 *
 * Без --check: читает JSON-массив строк из stdin (или --file=corpus.json) и печатает
 * JSON-массив номеров на каждую строку.
 *
 * С --check: сам собирает набор текстов (постоянные + случайные), одним запуском
 * спрашивает PHP-слой `tokenize.php --batch` и сравнивает номера. Это проверка
 * не «PHP против PHP», а двух независимых прочтений одного tokenizer.json:
 * здесь — правила HuggingFace tokenizers, там — SQL-дамп и PHP.
 *
 * Оракул повторяет порядок настоящего tokenizer.json:
 *   NFC → добавленные токены целиком → образец границ → байты в знаки → слияния BPE.
 */
import { readFileSync } from 'node:fs';
import { spawnSync } from 'node:child_process';
import { homedir } from 'node:os';
import { resolve } from 'node:path';

function arg(name, fallback = '') {
  const p = `--${name}=`;
  const hit = process.argv.slice(2).find((a) => a.startsWith(p));
  return hit ? hit.slice(p.length) : fallback;
}
const has = (name) => process.argv.slice(2).includes(`--${name}`);
const home = (p) => (p.startsWith('~/') ? resolve(homedir(), p.slice(2)) : p);

const model = home(arg('model'));
if (!model) {
  console.error('нужно --model=<папка модели с raw/tokenizer.json>');
  process.exit(2);
}
const tj = JSON.parse(readFileSync(`${model}/raw/tokenizer.json`, 'utf8'));
const vocab = tj.model.vocab;
const merges = tj.model.merges;
const added = (tj.added_tokens ?? []).map((t) => ({ id: t.id, content: t.content }));
const normalizer = String(tj.normalizer?.type ?? '');
const pattern = String(tj.pre_tokenizer?.pretokenizers?.[0]?.pattern?.Regex ?? '');
if (!pattern) {
  console.error('в tokenizer.json нет pre_tokenizer.Regex');
  process.exit(2);
}

/** Азбука byte-level: каждый байт → видимый знак (те же 256 знаков, что в дампе). */
function bytesToUnicode() {
  const bs = [];
  for (let i = 33; i <= 126; i++) bs.push(i);
  for (let i = 161; i <= 172; i++) bs.push(i);
  for (let i = 174; i <= 255; i++) bs.push(i);
  const cs = [...bs];
  let n = 0;
  for (let b = 0; b < 256; b++) {
    if (!bs.includes(b)) {
      bs.push(b);
      cs.push(256 + n);
      n++;
    }
  }
  const map = new Map();
  for (let i = 0; i < bs.length; i++) map.set(bs[i], String.fromCodePoint(cs[i]));
  return map;
}
const byteChar = bytesToUnicode();
const unChar = new Map([...byteChar].map(([b, c]) => [c, b]));

/** Ранги слияний: "лево право" → номер правила. */
const rank = new Map();
merges.forEach((m, i) => {
  const pair = Array.isArray(m) ? m.join(' ') : m;
  rank.set(pair, i);
});
const idPiece = new Map(Object.entries(vocab).map(([p, id]) => [id, p]));

const escapeRe = (s) => s.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
const specialSorted = [...added].sort((a, b) => b.content.length - a.content.length || (a.content < b.content ? -1 : 1));
const specialRe = new RegExp('(' + specialSorted.map((t) => escapeRe(t.content)).join('|') + ')', 'gu');
const specialId = new Map(added.map((t) => [t.content, t.id]));
const idSpecial = new Map(added.map((t) => [t.id, t.content]));

// JS не понимает (?i:…); снимаем обёртку и включаем i — на \p{L}, \p{N}, \s это не влияет,
// а сокращения ('s, 't, …) как раз должны быть нечувствительны к регистру.
//
// Отдельная тонкость: JS \s считает пробелом U+FEFF, а Rust-регулярка tokenizers (свойство
// White_Space) — нет. Поэтому \s заменяется явным списком пробельных знаков Unicode.
const WS = '\\t\\n\\v\\f\\r \\u0085\\u00A0\\u1680\\u2000-\\u200A\\u2028\\u2029\\u202F\\u205F\\u3000';
const jsPattern = pattern
  .replaceAll('(?i:', '(?:')
  .replaceAll('(?!\\S)', '(?![^' + WS + '])')
  .replaceAll('[^\\s\\p{L}\\p{N}]', '[^' + WS + '\\p{L}\\p{N}]')
  .replaceAll('\\s', '[' + WS + ']');
const splitRe = new RegExp(jsPattern, 'giu');

/** Разбиение с промежутками: совпадения и текст между ними, как preg_split с захватом. */
function splitWithGaps(text, re) {
  const out = [];
  let last = 0;
  for (const m of text.matchAll(re)) {
    if (m.index > last) out.push(text.slice(last, m.index));
    out.push(m[0]);
    last = m.index + m[0].length;
  }
  if (last < text.length) out.push(text.slice(last));
  return out.filter((s) => s.length > 0);
}

function bpe(piece) {
  const symbols = [...piece];
  let syms = symbols;
  while (syms.length > 1) {
    let best = Infinity;
    let key = null;
    for (let i = 0; i + 1 < syms.length; i++) {
      const k = `${syms[i]} ${syms[i + 1]}`;
      const r = rank.get(k);
      if (r !== undefined && r < best) {
        best = r;
        key = k;
      }
    }
    if (key === null) break;
    const out = [];
    for (let i = 0; i < syms.length; ) {
      if (i + 1 < syms.length && `${syms[i]} ${syms[i + 1]}` === key) {
        out.push(syms[i] + syms[i + 1]);
        i += 2;
      } else {
        out.push(syms[i]);
        i += 1;
      }
    }
    syms = out;
  }
  return syms;
}

function encode(text) {
  let s = text;
  if (normalizer === 'NFC') s = s.normalize('NFC');
  else if (normalizer !== '') throw new Error(`нормализация ${normalizer} не поддержана оракулом`);

  const ids = [];
  for (const part of splitWithGaps(s, specialRe)) {
    if (specialId.has(part)) {
      ids.push(specialId.get(part));
      continue;
    }
    for (const piece of splitWithGaps(part, splitRe)) {
      const bytes = Buffer.from(piece, 'utf8');
      const symbols = [...bytes].map((b) => byteChar.get(b)).join('');
      for (const sym of bpe(symbols)) {
        const id = vocab[sym];
        if (id === undefined) throw new Error(`нет номера для куска ${JSON.stringify(sym)}`);
        ids.push(id);
      }
    }
  }
  return ids;
}

function decode(ids) {
  let out = Buffer.alloc(0);
  for (const id of ids) {
    if (idSpecial.has(id)) {
      out = Buffer.concat([out, Buffer.from(idSpecial.get(id), 'utf8')]);
      continue;
    }
    const piece = idPiece.get(id);
    if (piece === undefined) throw new Error(`нет куска для номера ${id}`);
    if (specialId.has(piece)) {
      out = Buffer.concat([out, Buffer.from(piece, 'utf8')]);
      continue;
    }
    const bytes = [...piece].map((c) => unChar.get(c));
    out = Buffer.concat([out, Buffer.from(bytes)]);
  }
  return out.toString('utf8');
}

function mulberry32(a) {
  return function () {
    a |= 0;
    a = (a + 0x6d2b79f5) | 0;
    let t = Math.imul(a ^ (a >>> 15), 1 | a);
    t = (t + Math.imul(t ^ (t >>> 7), 61 | t)) ^ t;
    return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
  };
}

function fuzzCases(n) {
  const rnd = mulberry32(0x5157454e);
  const pools = [
    [0x20, 0x7e],
    [0x00, 0x1f],
    [0x300, 0x36f],
    [0x400, 0x4ff],
    [0x4e00, 0x4e80],
    [0x1f300, 0x1f64f],
  ];
  const whitespace = [' ', '\t', '\n', '\r\n', '\u00a0', '\u2003', '\u3000', '\u0085', '\u2028', '\u2029', '\ufeff'];
  const out = [];
  for (let i = 0; i < n; i++) {
    let s = '';
    const len = Math.floor(rnd() * 40);
    for (let j = 0; j < len; j++) {
      if (rnd() < 0.12) {
        s += whitespace[Math.floor(rnd() * whitespace.length)];
        continue;
      }
      const pool = pools[Math.floor(rnd() * pools.length)];
      const cp = pool[0] + Math.floor(rnd() * (pool[1] - pool[0] + 1));
      try {
        s += String.fromCodePoint(cp);
      } catch {
        s += '?';
      }
    }
    out.push(s);
  }
  return out;
}

const fixed = [
  '',
  '2 + 2 = 4',
  'Привет, мир! Как дела?',
  'The quick brown fox jumps over the lazy dog.',
  "I'm sure we'll see it's done, isn't it?",
  '你好，世界！这是一个测试。',
  '🙂🚀🌍👨‍👩‍👧‍👦',
  'a  b\tc\n\nd\r\ne',
  'a\u00a0b\u2003c\u3000d',
  'function f(int $x): int { return $x + 1; }',
  '<|im_start|>user<|im_end|>',
  '<tool_call><|file_sep|>',
  'e\u0301\u0323 n\u0303',
  'Мир 4D: 2+2=4, π≈3.14159, 🚀',
];

if (!has('check')) {
  let list;
  const file = arg('file');
  if (file) list = JSON.parse(readFileSync(home(file), 'utf8'));
  else list = JSON.parse(readFileSync(0, 'utf8'));
  if (!Array.isArray(list)) {
    console.error('ожидался JSON-массив строк');
    process.exit(2);
  }
  console.log(JSON.stringify(list.map(encode)));
  process.exit(0);
}

const db = home(arg('db'));
if (!db) {
  console.error('для --check нужно --db=<model.sqlite распаковки>');
  process.exit(2);
}
const fuzzN = Number(arg('fuzz', '300'));
const cases = [...fixed, ...fuzzCases(fuzzN)];

let oracle;
try {
  oracle = cases.map(encode);
} catch (e) {
  console.error('оракул не смог:', e.message);
  process.exit(1);
}

const input = cases.map((t) => JSON.stringify(t)).join('\n') + '\n';
const php = spawnSync('php', [`${import.meta.dirname}/tokenizer.php`, `--db=${db}`, '--batch'], {
  input,
  encoding: 'utf8',
  maxBuffer: 256 * 1024 * 1024,
});
if (php.status !== 0) {
  console.error('PHP-слой не отработал:', php.stderr);
  process.exit(1);
}
const lines = php.stdout.trimEnd().split('\n');
if (lines.length !== cases.length) {
  console.error(`строк от PHP ${lines.length}, текстов ${cases.length}`);
  process.exit(1);
}

let bad = 0;
for (let i = 0; i < cases.length; i++) {
  let got;
  try {
    got = JSON.parse(lines[i]);
  } catch {
    got = null;
  }
  if (!Array.isArray(got) || got.length !== oracle[i].length || got.some((v, j) => v !== oracle[i][j])) {
    bad++;
    if (bad <= 10) {
      console.log(`РАСХОЖДЕНИЕ ${i}: ${JSON.stringify(cases[i])}`);
      console.log(`  оракул: ${JSON.stringify(oracle[i])}`);
      console.log(`  PHP:    ${lines[i]}`);
    }
  }
  if (bad === 0) {
    try {
      const back = decode(oracle[i]);
      const want = normalizer === 'NFC' ? cases[i].normalize('NFC') : cases[i];
      if (back !== want) {
        bad++;
        if (bad <= 10) console.log(`ОРАКУЛ: обратный проход не совпал на ${i}: ${JSON.stringify(cases[i])}`);
      }
    } catch (e) {
      bad++;
      if (bad <= 10) console.log(`ОРАКУЛ: ${e.message}`);
    }
  }
}

console.log(`текстов: ${cases.length} (постоянных ${fixed.length}, случайных ${fuzzN})`);
console.log(bad === 0 ? 'итог: PHP-слой и независимый оракул совпали' : `итог: расхождений ${bad}`);
process.exit(bad === 0 ? 0 : 1);
