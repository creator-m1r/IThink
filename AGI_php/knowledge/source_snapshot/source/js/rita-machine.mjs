/**
 * Минимальная машина Риты — проверочный интерпретатор на JavaScript (Rita/docs/03-MACHINE.md). Эталон —
 * Rita/brain/knowledge/rules/RitaMachine.php: одинаковые программа, вход и память дают одинаковые выходы, число шагов, ячейки и
 * след. Мышление этим модулем не пользуется: он нужен тестам равносильности и лаборатории.
 *
 *   parseProgram(text)            — текст → программа (ошибка записи — Error «строка N: …»)
 *   formatProgram(program)        — канонический текст (тот же, что RitaMachineText::format)
 *   programRows(program, opts)    — строки rita_mprog, rita_mstep, rita_mtest (без hash: его считает сборка)
 *   createMemory(tables)          — память: таблица → ключ → поля
 *   createMachine(programs, memory).run(prog, input, { maxSteps, trace, answers })
 *        → { format, status, outputs, steps, cells, emitted, error, question, trace? }
 *
 * Целые — Number в пределах ±(2^53−1), умножение и деление — через BigInt, строки — по кодовым точкам.
 */

export const MACHINE_FORMAT = 'rita-machine/1';
export const INT_MAX = 9007199254740991;
export const TYPES = Object.freeze(['int', 'str', 'list', 'ref', 'any']);
export const KINDS = Object.freeze(['base', 'language', 'world', 'reason', 'solve', 'speak', 'learn', 'skill', 'test']);
const RESERVED = ['nil', 'else', 'err'];
const MAX_LINES = 10000;
const MAX_STEPS = 1000000000;
const MAX_CELLS = 10000000;
export const MAX_DEPTH = 64;
export const MAX_EMIT = 1000;
export const MAX_SCAN = 1000;
export const TRACE_MAX = 10000;

/** Операнды команд: D — приёмник, V — значение, L — метка, T — таблица из reads, N — имя, F — «ячейка.поле». */
export const OPS = Object.freeze({
  mov: 'DV', add: 'DVV', sub: 'DVV', cmp: 'VV',
  jz: 'L', jnz: 'L', jlt: 'L', jgt: 'L', jmp: 'L',
  load: 'DF', store: 'FV', halt: '', ret: '', fail: 'V', call: '*',
  mul: 'DVV', div: 'DVV', mod: 'DVV',
  find: 'DTV', scan: 'DTNV', len: 'DV', char: 'DVV', slice: 'DVVV', concat: 'DVV',
  starts: 'DVV', ends: 'DVV', push: 'DVV', chr: 'DV', tostr: 'DV',
  emit: 'NV', ask: 'DV',
});

const NAME = /^[a-z_][a-z0-9_]*$/;
const isReg = (t) => /^r(1[0-5]|[0-9])$/.test(t);
const isProg = (t) => t != null && /^[a-z][a-z0-9_]*(\.[a-z0-9_]+)*$/.test(t) && t.length <= 80;
const bad = (no, message) => { throw new Error(`строка ${no}: ${message}`); };
const cps = (s) => [...s];

// ── текст ──────────────────────────────────────────────────────────────────────────────────────────

export function parseProgram(text) {
  const lines = String(text).split(/\r\n|\n|\r/);
  if (lines.length > MAX_LINES) throw new Error(`программа: больше ${MAX_LINES} строк.`);
  const p = { id: null, version: null, kind: 'base', title: null, inputs: null, outputs: null, reads: null, writes: null, budget: null, steps: [], tests: [] };
  const labels = Object.create(null);
  const tests = new Map();
  const lineOf = [];
  lines.forEach((raw, i) => {
    const no = i + 1;
    const line = raw.replace(/\s+$/, '');
    if (line.trim() === '') return;
    const head = (line.match(/^\s*(\S+)/) || [])[1] ?? '';
    if (head === 'test' || head === 'expect') {
      const t = line.match(/^\s*(test|expect)\s+([a-z0-9_]{1,40})\s+(.+)$/);
      if (!t) bad(no, `ожидалось «${head} <имя> <JSON>».`);
      let json = null;
      try { json = JSON.parse(t[3].trim()); } catch { json = null; }
      if (json === null || typeof json !== 'object' || !t[3].trim().startsWith('{')) bad(no, 'после имени — объект JSON.');
      if (!tests.has(t[2])) tests.set(t[2], {});
      tests.get(t[2])[t[1]] = t[3].trim();
      return;
    }
    const [code, note] = splitComment(line, no);
    const tokens = tokenize(code, no);
    if (tokens.length === 0) return;
    const word = tokens[0];
    if (p.id === null) {
      if (word !== 'prog') bad(no, 'программа начинается строкой «prog <имя> <версия>».');
      if (tokens.length !== 3 || !isProg(tokens[1]) || !/^[1-9][0-9]{0,5}$/.test(tokens[2])) bad(no, '«prog <имя> <версия>», имя — a.b_c, версия — целое от 1.');
      p.id = tokens[1]; p.version = Number(tokens[2]); p.title = note !== '' ? note : tokens[1];
      return;
    }
    if (['kind', 'in', 'out', 'reads', 'writes', 'budget'].includes(word) && p.steps.length === 0) {
      header(p, word, tokens.slice(1), no);
      return;
    }
    let label = '';
    const lm = word.match(/^([a-z_][a-z0-9_]*):$/);
    if (lm) {
      label = lm[1];
      if (isReg(label) || RESERVED.includes(label)) bad(no, `метка «${label}» совпадает с регистром или служебным словом.`);
      if (label in labels) bad(no, `метка «${label}» уже есть.`);
      labels[label] = p.steps.length;
      tokens.shift();
      if (tokens.length === 0) bad(no, `метка «${label}» без команды.`);
    }
    for (const need of ['inputs', 'outputs', 'reads', 'writes', 'budget']) {
      if (p[need] === null) bad(no, 'до команд нужен заголовок: in, out, reads, writes, budget.');
    }
    const op = tokens.shift();
    if (!Object.hasOwn(OPS, op)) bad(no, `неизвестная команда «${op}».`);
    p.steps.push({ n: p.steps.length + 1, label, op, args: operands(op, tokens, p, no), note });
    lineOf.push(no);
  });
  if (p.id === null) throw new Error('программа: пустой текст.');
  for (const [k, w] of [['inputs', 'in'], ['outputs', 'out'], ['reads', 'reads'], ['writes', 'writes'], ['budget', 'budget']]) {
    if (p[k] === null) throw new Error(`программа ${p.id}: нет строки «${w}».`);
  }
  if (p.steps.length === 0) throw new Error(`программа ${p.id}: нет команд.`);
  p.steps.forEach((s, i) => {
    for (const a of s.args) if (a.k === 'label' && !(a.v in labels)) bad(lineOf[i], `нет метки «${a.v}».`);
  });
  for (const [id, pair] of tests) {
    if (!pair.test || !pair.expect) throw new Error(`программа ${p.id}: у примера «${id}» нужны строки test и expect.`);
    p.tests.push({ id, input: pair.test, expect: pair.expect });
  }
  p.tests.sort((a, b) => cmpStr(a.id, b.id));
  p.labels = labels;
  return p;
}

export function formatProgram(p) {
  const decl = (list) => (list.length === 0 ? '-' : list.map((v) => `${v.name}:${v.type}`).join(' '));
  const names = (list) => (list.length === 0 ? '-' : list.join(' '));
  const out = [];
  out.push(`prog ${p.id} ${p.version}` + (p.title !== p.id ? ` ; ${p.title}` : ''));
  out.push(`kind ${p.kind}`);
  out.push(`in ${decl(p.inputs)}`);
  out.push(`out ${decl(p.outputs)}`);
  out.push(`reads ${names(p.reads)}`);
  out.push(`writes ${names(p.writes)}`);
  out.push(`budget ${p.budget.steps} ${p.budget.cells}`);
  for (const s of p.steps) out.push(stepLine(s));
  for (const t of p.tests) { out.push(`test ${t.id} ${t.input}`); out.push(`expect ${t.id} ${t.expect}`); }
  return out.join('\n') + '\n';
}

export function stepLine(s) {
  const label = s.label !== '' ? `${s.label}:` : '';
  let line = label + ' '.repeat(Math.max(1, 8 - cps(label).length));
  const args = argsText(s.args);
  line += s.op + (args !== '' ? ' '.repeat(Math.max(1, 7 - s.op.length)) + args : '');
  if (s.note !== '') line += `  ; ${s.note}`;
  return line.replace(/\s+$/, '');
}

export const argsText = (args) => args.map(operandText).join(' ');

export function operandText(a) {
  switch (a.k) {
    case 'reg': return `r${a.v}`;
    case 'cell': case 'label': case 'name': case 'table': case 'prog': return a.v;
    case 'int': return String(a.v);
    case 'str': return '"' + a.v.replace(/[\\"\n\t]/g, (c) => ({ '\\': '\\\\', '"': '\\"', '\n': '\\n', '\t': '\\t' })[c]) + '"';
    case 'nil': return 'nil';
    case 'list': return '[]';
    case 'field': return `${operandText(a.cell)}.${a.f}`;
    case 'arrow': return '->';
    case 'else': return 'else';
    default: throw new Error(`операнд ${a.k}`);
  }
}

/** Строки таблиц памяти (hash считает сборка: sha256 канонического текста). */
export function programRows(p, { status = 'active', origin = 'human', source = 'kb', rev = 'kb', hash = '' } = {}) {
  const decl = (list) => list.map((v) => `${v.name}:${v.type}`).join(' ');
  return {
    prog: { id: p.id, version: p.version, kind: p.kind, title_ru: p.title, inputs: decl(p.inputs), outputs: decl(p.outputs),
      mem_reads: p.reads.join(' '), mem_writes: p.writes.join(' '), budget_steps: p.budget.steps, budget_cells: p.budget.cells,
      status, origin, source, rev, hash },
    steps: p.steps.map((s) => ({ prog: p.id, version: p.version, n: s.n, label: s.label, op: s.op, args: argsText(s.args), note_ru: s.note })),
    tests: p.tests.map((t) => ({ prog: p.id, version: p.version, id: t.id, input: t.input, expect: t.expect, note_ru: '' })),
  };
}

function header(p, word, args, no) {
  const key = { in: 'inputs', out: 'outputs' }[word] ?? word;
  if (key !== 'kind' && p[key] !== null) bad(no, `строка «${word}» уже была.`);
  if (word === 'kind') {
    if (args.length !== 1 || !KINDS.includes(args[0])) bad(no, `kind — одно из: ${KINDS.join(', ')}.`);
    p.kind = args[0];
    return;
  }
  if (word === 'budget') {
    if (args.length !== 2 || !/^[1-9][0-9]*$/.test(args[0]) || !/^[1-9][0-9]*$/.test(args[1])
      || Number(args[0]) > MAX_STEPS || Number(args[1]) > MAX_CELLS) bad(no, 'budget <шагов> <ячеек> — целые от 1.');
    p.budget = { steps: Number(args[0]), cells: Number(args[1]) };
    return;
  }
  const dash = args.length === 1 && args[0] === '-';
  const list = dash ? [] : args;
  if (list.length === 0 && !dash) bad(no, `«${word}» без значений пишется «${word} -».`);
  if (word === 'reads' || word === 'writes') {
    for (const t of list) if (!/^[a-z][a-z0-9_]{0,59}$/.test(t)) bad(no, `«${t}» — не имя таблицы.`);
    if (new Set(list).size !== list.length) bad(no, 'таблица повторяется.');
    p[key] = list;
    return;
  }
  const seen = (word === 'out' ? (p.inputs ?? []) : (p.outputs ?? [])).map((v) => v.name);
  const decl = [];
  for (const d of list) {
    const m = d.match(/^([a-z_][a-z0-9_]*):([a-z]+)$/);
    if (!m) bad(no, `«${d}» — ожидалось имя:тип.`);
    if (!TYPES.includes(m[2])) bad(no, `тип «${m[2]}» — одно из: ${TYPES.join(', ')}.`);
    if (isReg(m[1]) || RESERVED.includes(m[1])) bad(no, `«${m[1]}» — регистр или служебное слово.`);
    if (seen.includes(m[1])) bad(no, `имя «${m[1]}» повторяется.`);
    seen.push(m[1]);
    decl.push({ name: m[1], type: m[2] });
  }
  p[key] = decl;
}

function operands(op, tokens, p, no) {
  if (op === 'call') return callOperands(tokens, no);
  const shape = OPS[op];
  if (tokens.length !== shape.length) bad(no, `«${op}» принимает операндов: ${shape.length}.`);
  return [...shape].map((kind, i) => {
    const t = tokens[i];
    switch (kind) {
      case 'D': return dest(t, no);
      case 'V': return value(t, no);
      case 'L': return labelRef(t, no);
      case 'T': if (!p.reads.includes(t)) bad(no, `таблицы «${t}» нет в reads.`); return { k: 'table', v: t };
      case 'N': if (!NAME.test(t)) bad(no, `«${t}» — не имя.`); return { k: 'name', v: t };
      case 'F': {
        const m = t.match(/^([a-z_][a-z0-9_]*)\.([a-z_][a-z0-9_]*)$/);
        if (!m) bad(no, `«${t}» — ожидалось «ячейка.поле».`);
        return { k: 'field', cell: dest(m[1], no), f: m[2] };
      }
      default: throw new Error(kind);
    }
  });
}

function callOperands(t, no) {
  const arrow = t.indexOf('->');
  const els = t.indexOf('else');
  if (t.length === 0 || !isProg(t[0].replace(/@[1-9][0-9]*$/, '')) || arrow === -1 || els === -1 || els < arrow || els !== t.length - 2) {
    bad(no, '«call <программа> <значения> -> <приёмники> else <метка>»: при ошибке вызова нужно знать, куда идти.');
  }
  const out = [{ k: 'prog', v: t[0] }];
  for (let i = 1; i < arrow; i++) out.push(value(t[i], no));
  out.push({ k: 'arrow' });
  for (let i = arrow + 1; i < els; i++) out.push(dest(t[i], no));
  out.push({ k: 'else' });
  out.push(labelRef(t[els + 1], no));
  return out;
}

function dest(t, no) {
  if (isReg(t)) return { k: 'reg', v: Number(t.slice(1)) };
  if (NAME.test(t) && t !== 'nil' && t !== 'else' && !/^r[0-9]+$/.test(t)) return { k: 'cell', v: t };
  return bad(no, `«${t}» не может быть приёмником: нужен регистр r0…r15 или имя ячейки.`);
}

function value(t, no) {
  if (t === 'nil') return { k: 'nil' };
  if (t === '[]') return { k: 'list' };
  if (/^-?(0|[1-9][0-9]{0,15})$/.test(t)) {
    const v = Number(t) || 0;
    if (Math.abs(v) > INT_MAX) bad(no, `число «${t}» вне ±(2^53−1).`);
    return { k: 'int', v };
  }
  if (t !== '' && t[0] === '"') return { k: 'str', v: unquote(t, no) };
  return dest(t, no);
}

function labelRef(t, no) {
  if (!NAME.test(t)) bad(no, `«${t}» — не имя метки.`);
  return { k: 'label', v: t };
}

function unquote(t, no) {
  if (t.length < 2 || !t.endsWith('"')) bad(no, 'строка без закрывающей кавычки.');
  const body = t.slice(1, -1);
  let out = '';
  for (let i = 0; i < body.length; i++) {
    const c = body[i];
    if (c === '"') bad(no, 'кавычка внутри строки пишется \\".');
    if (c !== '\\') { out += c; continue; }
    const e = body[++i] ?? '';
    const r = { '\\': '\\', '"': '"', n: '\n', t: '\t' }[e];
    if (r === undefined) bad(no, `неизвестная замена \\${e}.`);
    out += r;
  }
  return out;
}

function splitComment(line, no) {
  let q = false;
  for (let i = 0; i < line.length; i++) {
    const c = line[i];
    if (q) { if (c === '\\') { i++; continue; } if (c === '"') q = false; continue; }
    if (c === '"') { q = true; continue; }
    if (c === ';') return [line.slice(0, i), line.slice(i + 1).trim()];
  }
  if (q) bad(no, 'строка без закрывающей кавычки.');
  return [line, ''];
}

function tokenize(code, no) {
  const out = [];
  let cur = '';
  let q = false;
  for (let i = 0; i < code.length; i++) {
    const c = code[i];
    if (q) { cur += c; if (c === '\\') { cur += code[++i] ?? ''; continue; } if (c === '"') q = false; continue; }
    if (c === '"') { q = true; cur += c; continue; }
    if (c === ' ' || c === '\t') { if (cur !== '') { out.push(cur); cur = ''; } continue; }
    cur += c;
  }
  if (cur !== '') out.push(cur);
  void no;
  return out.map((t) => (t === '→' ? '->' : t));
}

// ── значения ───────────────────────────────────────────────────────────────────────────────────────

export class Ref {
  constructor(table, key) { this.table = table; this.key = key; Object.freeze(this); }
  text() { return `${this.table}:${this.key}`; }
}

class Fault extends Error {
  constructor(code, detail) { super(detail); this.code = code; }
}

/** Сравнение строк по кодовым точкам (как strcmp над UTF-8). */
export function cmpStr(a, b) {
  const A = cps(a); const B = cps(b);
  const n = Math.min(A.length, B.length);
  for (let i = 0; i < n; i++) {
    const x = A[i].codePointAt(0); const y = B[i].codePointAt(0);
    if (x !== y) return x < y ? -1 : 1;
  }
  return A.length === B.length ? 0 : (A.length < B.length ? -1 : 1);
}

const isInt = (v) => typeof v === 'number' && Number.isSafeInteger(v);
const isStr = (v) => typeof v === 'string';

export function size(v) {
  if (isStr(v)) return 1 + cps(v).length;
  if (Array.isArray(v)) return 1 + v.length;
  return 1;
}

export function compare(a, b) {
  if (isInt(a) && isInt(b)) return a === b ? 0 : (a < b ? -1 : 1);
  if (isStr(a) && isStr(b)) return cmpStr(a, b);
  return equal(a, b) ? 0 : 1;
}

export function equal(a, b) {
  if (a === null || b === null) return a === b;
  if (isInt(a) || isStr(a)) return a === b;
  if (a instanceof Ref) return b instanceof Ref && a.table === b.table && a.key === b.key;
  if (Array.isArray(a)) return Array.isArray(b) && a.length === b.length && a.every((x, i) => equal(x, b[i]));
  return false;
}

export function typeOk(v, type) {
  switch (type) {
    case 'any': return true;
    case 'int': return isInt(v);
    case 'str': return isStr(v);
    case 'list': return Array.isArray(v);
    case 'ref': return v instanceof Ref;
    default: return false;
  }
}

const typeName = (v) => (v === null ? 'nil' : isInt(v) ? 'int' : isStr(v) ? 'str' : Array.isArray(v) ? 'list' : v instanceof Ref ? 'ref' : 'неизвестное');

export function toJson(v) {
  if (v instanceof Ref) return { ref: v.text() };
  if (Array.isArray(v)) return v.map(toJson);
  return v;
}

export function fromJson(v) {
  if (v === null) return null;
  if (typeof v === 'number') {
    if (!Number.isInteger(v) || Math.abs(v) > INT_MAX) throw new Fault('E_INPUT', 'целое вне ±(2^53−1).');
    return v === 0 ? 0 : v;
  }
  if (isStr(v)) return v;
  if (Array.isArray(v)) return v.map(fromJson);
  if (typeof v === 'object' && Object.keys(v).length === 1 && typeof v.ref === 'string') {
    const m = v.ref.match(/^([a-z][a-z0-9_]{0,59}):([\s\S]+)$/);
    if (m) return new Ref(m[1], m[2]);
  }
  throw new Fault('E_INPUT', 'значение — целое, строка, список, null или {"ref": "таблица:ключ"}.');
}

const jsonKey = (v) => JSON.stringify(toJson(v));

// ── память ─────────────────────────────────────────────────────────────────────────────────────────

export function createMemory(tables = {}) {
  const data = new Map();
  for (const [table, rows] of Object.entries(tables)) {
    if (!/^[a-z][a-z0-9_]{0,59}$/.test(table) || rows === null || typeof rows !== 'object') throw new Error('память: таблица — имя и строки.');
    const t = new Map();
    for (const [key, row] of Object.entries(rows)) {
      if (row === null || typeof row !== 'object' || Array.isArray(row)) throw new Error(`память: строка ${table}:${key} — объект полей.`);
      for (const [f, v] of Object.entries(row)) {
        if (!(isInt(v) || isStr(v) || v === null)) throw new Error(`память: поле ${table}:${key}.${f} — целое, строка или null.`);
      }
      t.set(key, { ...row });
    }
    data.set(table, t);
  }
  return {
    has: (table, key) => data.get(table)?.has(key) ?? false,
    row: (table, key) => data.get(table)?.get(key) ?? null,
    scan(table, field, prefix, limit) {
      const keys = [];
      for (const [key, row] of data.get(table) ?? []) {
        const v = row[field];
        if (isStr(v) && v.startsWith(prefix)) keys.push(key);
      }
      return keys.sort(cmpStr).slice(0, limit);
    },
    store(table, key, field, v) {
      if (!data.has(table)) data.set(table, new Map());
      const t = data.get(table);
      if (!t.has(key)) t.set(key, {});
      t.get(key)[field] = v;
    },
    tables: () => Object.fromEntries([...data].map(([name, t]) => [name, Object.fromEntries(t)])),
  };
}

// ── машина ─────────────────────────────────────────────────────────────────────────────────────────

const pid = (p) => `${p.id}@${p.version}`;
const indexOf = (args, kind) => args.findIndex((a) => a.k === kind);

export function createMachine(programs, memory = createMemory()) {
  const library = new Map();
  for (const p of programs) {
    if (!library.has(p.id)) library.set(p.id, new Map());
    if (library.get(p.id).has(p.version)) throw new Error(`машина: программа ${pid(p)} дважды.`);
    library.get(p.id).set(p.version, p);
  }

  function resolve(name) {
    const m = name.match(/^(.+)@([1-9][0-9]*)$/);
    if (m) return library.get(m[1])?.get(Number(m[2])) ?? null;
    const versions = library.get(name);
    if (!versions) return null;
    return versions.get(Math.max(...versions.keys()));
  }

  function link(root) {
    const seen = new Set();
    const queue = [root];
    while (queue.length) {
      const p = queue.shift();
      const id = pid(p);
      if (seen.has(id)) continue;
      seen.add(id);
      for (const s of p.steps) {
        if (s.op !== 'call') continue;
        const callee = resolve(s.args[0].v);
        if (!callee) return `${id}, шаг ${s.n}: нет программы «${s.args[0].v}».`;
        const arrow = indexOf(s.args, 'arrow'); const els = indexOf(s.args, 'else');
        if (arrow - 1 !== callee.inputs.length || els - arrow - 1 !== callee.outputs.length) {
          return `${id}, шаг ${s.n}: у «${pid(callee)}» входов ${callee.inputs.length}, выходов ${callee.outputs.length}.`;
        }
        queue.push(callee);
      }
    }
    return null;
  }

  function run(progName, input = {}, opts = {}) {
    const st = { steps: 0, live: 0, peak: 0, emitted: [], trace: opts.trace ? [] : null, truncated: false,
      answers: opts.answers && typeof opts.answers === 'object' ? opts.answers : {} };

    const result = (status, top, error, question = null) => {
      const outputs = {};
      if (top) for (const d of top.p.outputs) outputs[d.name] = toJson(top.cells.has(d.name) ? top.cells.get(d.name) : null);
      const r = { format: MACHINE_FORMAT, status, outputs, steps: st.steps, cells: st.peak, emitted: st.emitted, error, question };
      if (st.trace) { r.trace = st.trace; r.traceTruncated = st.truncated; }
      return r;
    };

    const root = resolve(progName);
    if (!root) return result('fail', null, { code: 'E_LINK', prog: progName, n: 0, op: '', detail: `нет программы «${progName}».` });
    const linked = link(root);
    if (linked) return result('fail', null, { code: 'E_LINK', prog: pid(root), n: 0, op: '', detail: linked });
    let cells;
    try { cells = inputCells(root, input); } catch (e) {
      if (!(e instanceof Fault)) throw e;
      return result('fail', null, { code: e.code, prog: pid(root), n: 0, op: '', detail: e.message });
    }
    let limit = root.budget.steps;
    if (Number.isInteger(opts.maxSteps) && opts.maxSteps > 0) limit = Math.min(limit, opts.maxSteps);

    const frame = (p, cellMap, lim, call) => {
      let sz = 0;
      for (const v of cellMap.values()) sz += size(v);
      return { p, pc: 0, cells: cellMap, flag: 0, size: sz, limit: lim, call };
    };
    const enter = (f) => {
      st.live += f.size;
      if (st.live > st.peak) st.peak = st.live;
      if (f.size > f.p.budget.cells) throw new Fault('E_BUDGET', `исчерпан бюджет ячеек (${f.p.budget.cells}).`);
    };
    const write = (f, name, v) => {
      const old = f.cells.has(name) ? size(f.cells.get(name)) : 0;
      f.cells.set(name, v);
      const delta = size(v) - old;
      f.size += delta;
      st.live += delta;
      if (st.live > st.peak) st.peak = st.live;
      if (f.size > f.p.budget.cells) throw new Fault('E_BUDGET', `исчерпан бюджет ячеек (${f.p.budget.cells}).`);
    };
    const get = (f, o) => {
      switch (o.k) {
        case 'reg': { const n = `r${o.v}`; return f.cells.has(n) ? f.cells.get(n) : null; }
        case 'cell': return f.cells.has(o.v) ? f.cells.get(o.v) : null;
        case 'int': case 'str': return o.v;
        case 'nil': return null;
        case 'list': return [];
        default: throw new Error(o.k);
      }
    };
    const set = (f, o, v) => write(f, o.k === 'reg' ? `r${o.v}` : o.v, v);
    const int = (v, op) => { if (!isInt(v)) throw new Fault('E_TYPE', `${op}: нужно целое, а не ${typeName(v)}.`); return v; };
    const ref = (v, op) => { if (!(v instanceof Ref)) throw new Fault('E_TYPE', `${op}: нужна ссылка на строку памяти, а не ${typeName(v)}.`); return v; };
    const access = (f, r, w) => {
      const allowed = w ? f.p.writes : [...f.p.reads, ...f.p.writes];
      if (!allowed.includes(r.table)) throw new Fault('E_ADDR', `таблицы ${r.table} нет в ${w ? 'writes' : 'reads'}.`);
    };
    const arith = (op, x, y) => {
      if ((op === 'div' || op === 'mod') && y === 0) throw new Fault('E_DIV0', 'деление на ноль.');
      let r;
      if (op === 'add') r = x + y;
      else if (op === 'sub') r = x - y;
      else {
        const X = BigInt(x); const Y = BigInt(y);
        const R = op === 'mul' ? X * Y : op === 'div' ? X / Y : X % Y;
        if (R > BigInt(INT_MAX) || R < -BigInt(INT_MAX)) throw new Fault('E_RANGE', `${op}: результат вне ±(2^53−1).`);
        r = Number(R);
      }
      if (Math.abs(r) > INT_MAX) throw new Fault('E_RANGE', `${op}: результат вне ±(2^53−1).`);
      return r === 0 ? 0 : r;
    };

    const stack = [frame(root, cells, limit, null)];
    const popFrame = () => { const f = stack.pop(); st.live -= f.size; return f; };
    const returnFrom = () => {
      const callee = popFrame();
      const c = stack[stack.length - 1];
      callee.call.outs.forEach((dst, i) => {
        const name = callee.p.outputs[i].name;
        set(c, dst, callee.cells.has(name) ? callee.cells.get(name) : null);
      });
    };

    function call(f, s) {
      const a = s.args;
      const arrow = indexOf(a, 'arrow'); const els = indexOf(a, 'else');
      const callee = resolve(a[0].v);
      const args = [];
      for (let i = 1; i < arrow; i++) args.push(get(f, a[i]));
      const outs = a.slice(arrow + 1, els);
      const elseLabel = a[els + 1].v;
      if (stack.length >= MAX_DEPTH) { write(f, 'err', 'E_BUDGET'); f.pc = f.p.labels[elseLabel]; return; }
      const m = new Map();
      for (let i = 0; i < callee.inputs.length; i++) {
        const decl = callee.inputs[i];
        if (!typeOk(args[i], decl.type)) { write(f, 'err', 'E_TYPE'); f.pc = f.p.labels[elseLabel]; return; }
        m.set(decl.name, args[i]);
      }
      const lim = Math.min(f.limit, st.steps + callee.budget.steps);
      stack.push(frame(callee, m, lim, { outs, else: elseLabel, n: s.n }));
      enter(stack[stack.length - 1]);
    }

    function exec(f, s) {
      const a = s.args;
      const op = s.op;
      f.pc++;
      switch (op) {
        case 'mov': set(f, a[0], get(f, a[1])); return null;
        case 'add': case 'sub': case 'mul': case 'div': case 'mod': {
          const x = int(get(f, a[1]), op); const y = int(get(f, a[2]), op);
          set(f, a[0], arith(op, x, y)); return null;
        }
        case 'cmp': f.flag = compare(get(f, a[0]), get(f, a[1])); return null;
        case 'jz': if (f.flag === 0) f.pc = f.p.labels[a[0].v]; return null;
        case 'jnz': if (f.flag !== 0) f.pc = f.p.labels[a[0].v]; return null;
        case 'jlt': if (f.flag < 0) f.pc = f.p.labels[a[0].v]; return null;
        case 'jgt': if (f.flag > 0) f.pc = f.p.labels[a[0].v]; return null;
        case 'jmp': f.pc = f.p.labels[a[0].v]; return null;
        case 'halt': return 'halt';
        case 'ret': return 'ret';
        case 'fail': {
          const code = get(f, a[0]);
          if (!isStr(code) || !/^[a-z_][a-z0-9_.]{0,59}$/.test(code)) throw new Fault('E_TYPE', 'fail: код — строка из латинских букв, цифр, «_» и «.».');
          throw new Fault(code, `программа сообщила «${code}».`);
        }
        case 'call': call(f, s); return 'call';
        case 'load': {
          const r = ref(get(f, a[1].cell), 'load');
          access(f, r, false);
          const row = memory.row(r.table, r.key);
          if (row === null) throw new Fault('E_ADDR', `нет строки ${r.text()}.`);
          set(f, a[0], Object.hasOwn(row, a[1].f) && row[a[1].f] !== undefined ? row[a[1].f] : null); return null;
        }
        case 'store': {
          const r = ref(get(f, a[0].cell), 'store');
          access(f, r, true);
          const v = get(f, a[1]);
          if (!(isInt(v) || isStr(v) || v === null)) throw new Fault('E_TYPE', 'store: в память пишутся целое, строка или nil.');
          memory.store(r.table, r.key, a[0].f, v); return null;
        }
        case 'find': {
          let key = get(f, a[2]);
          if (isInt(key)) key = String(key);
          if (!isStr(key)) throw new Fault('E_TYPE', 'find: ключ — строка или целое.');
          set(f, a[0], memory.has(a[1].v, key) ? new Ref(a[1].v, key) : null); return null;
        }
        case 'scan': {
          const prefix = get(f, a[3]);
          if (!isStr(prefix)) throw new Fault('E_TYPE', 'scan: префикс — строка.');
          const keys = memory.scan(a[1].v, a[2].v, prefix, MAX_SCAN + 1);
          if (keys.length > MAX_SCAN) throw new Fault('E_BUDGET', `scan: больше ${MAX_SCAN} строк.`);
          set(f, a[0], keys.map((k) => new Ref(a[1].v, k))); return null;
        }
        case 'len': {
          const v = get(f, a[1]);
          let n;
          if (isStr(v)) n = cps(v).length; else if (Array.isArray(v)) n = v.length; else throw new Fault('E_TYPE', 'len: строка или список.');
          set(f, a[0], n); return null;
        }
        case 'char': {
          const v = get(f, a[1]); const i = int(get(f, a[2]), 'char');
          let r;
          if (isStr(v)) {
            const c = cps(v);
            if (i < 0 || i >= c.length) throw new Fault('E_RANGE', 'char: индекс вне строки.');
            r = c[i].codePointAt(0);
          } else if (Array.isArray(v)) {
            if (i < 0 || i >= v.length) throw new Fault('E_RANGE', 'char: индекс вне списка.');
            r = v[i];
          } else throw new Fault('E_TYPE', 'char: строка или список.');
          set(f, a[0], r); return null;
        }
        case 'slice': {
          const v = get(f, a[1]); const i = int(get(f, a[2]), 'slice'); const j = int(get(f, a[3]), 'slice');
          let n;
          if (isStr(v)) n = cps(v).length; else if (Array.isArray(v)) n = v.length; else throw new Fault('E_TYPE', 'slice: строка или список.');
          if (i < 0 || i > j || j > n) throw new Fault('E_RANGE', 'slice: нужно 0 ≤ i ≤ j ≤ длины.');
          set(f, a[0], isStr(v) ? cps(v).slice(i, j).join('') : v.slice(i, j)); return null;
        }
        case 'concat': {
          const x = get(f, a[1]); const y = get(f, a[2]);
          let r;
          if (isStr(x) && isStr(y)) r = x + y;
          else if (Array.isArray(x) && Array.isArray(y)) r = [...x, ...y];
          else throw new Fault('E_TYPE', 'concat: две строки или два списка.');
          set(f, a[0], r); return null;
        }
        case 'starts': case 'ends': {
          const x = get(f, a[1]); const y = get(f, a[2]);
          if (!isStr(x) || !isStr(y)) throw new Fault('E_TYPE', `${op}: две строки.`);
          set(f, a[0], (op === 'starts' ? x.startsWith(y) : x.endsWith(y)) ? 1 : 0); return null;
        }
        case 'push': {
          const l = get(f, a[1]);
          if (!Array.isArray(l)) throw new Fault('E_TYPE', 'push: первый операнд — список.');
          set(f, a[0], [...l, get(f, a[2])]); return null;
        }
        case 'chr': {
          const c = int(get(f, a[1]), 'chr');
          if (c < 0 || c > 0x10FFFF || (c >= 0xD800 && c <= 0xDFFF)) throw new Fault('E_RANGE', 'chr: не кодовая точка Юникода.');
          set(f, a[0], String.fromCodePoint(c)); return null;
        }
        case 'tostr': set(f, a[0], String(int(get(f, a[1]), 'tostr'))); return null;
        case 'emit':
          if (st.emitted.length >= MAX_EMIT) throw new Fault('E_BUDGET', `emit: больше ${MAX_EMIT} записей.`);
          st.emitted.push({ kind: a[0].v, value: toJson(get(f, a[1])) }); return null;
        case 'ask': {
          const q = get(f, a[1]);
          const key = isStr(q) ? q : jsonKey(q);
          if (Object.hasOwn(st.answers, key)) { set(f, a[0], fromJson(st.answers[key])); return null; }
          const e = new Fault('E_ASK', ''); e.question = toJson(q); throw e;
        }
        default: throw new Fault('E_OP', `неизвестная команда «${op}».`);
      }
    }

    try { enter(stack[0]); } catch (e) {
      if (!(e instanceof Fault)) throw e;
      return result('partial', stack[0], { code: e.code, prog: pid(root), n: 0, op: '', detail: e.message });
    }

    for (;;) {
      const d = stack.length - 1;
      const f = stack[d];
      const p = f.p;
      const s = p.steps[f.pc] ?? null;
      try {
        if (s === null) {
          if (d === 0) return result('ok', stack[0], null);
          returnFrom();
          continue;
        }
        if (st.steps >= f.limit) throw new Fault('E_BUDGET', `исчерпан бюджет шагов (${f.limit}).`);
        st.steps++;
        if (st.trace) {
          if (st.trace.length < TRACE_MAX) st.trace.push({ p: pid(p), n: s.n, op: s.op });
          else st.truncated = true;
        }
        const next = exec(f, s);
        if (next === 'halt') return result('ok', stack[0], null);
        if (next === 'ret') {
          if (d === 0) return result('ok', stack[0], null);
          returnFrom();
        }
      } catch (e) {
        if (!(e instanceof Fault)) throw e;
        const error = { code: e.code, prog: pid(p), n: s?.n ?? 0, op: s?.op ?? '', detail: e.message };
        if (e.code === 'E_ASK') return result('ask', stack[0], null, e.question ?? null);
        if (stack.length === 1 || (e.code === 'E_BUDGET' && st.steps >= stack[0].limit)) {
          return result(e.code === 'E_BUDGET' ? 'partial' : 'fail', stack[0], error);
        }
        let code = e.code;
        let callInfo = stack[stack.length - 1].call;
        popFrame();
        while (stack.length > 1 && st.steps >= stack[stack.length - 1].limit) {
          callInfo = stack[stack.length - 1].call;
          popFrame();
          code = 'E_BUDGET';
        }
        const c = stack[stack.length - 1];
        try { write(c, 'err', code); } catch (b) {
          if (!(b instanceof Fault)) throw b;
          return result('partial', stack[0], { code: 'E_BUDGET', prog: pid(c.p), n: callInfo.n, op: 'call', detail: b.message });
        }
        c.pc = c.p.labels[callInfo.else];
      }
    }
  }

  function inputCells(p, input) {
    const m = new Map();
    const names = p.inputs.map((d) => d.name);
    for (const k of Object.keys(input)) if (!names.includes(k)) throw new Fault('E_INPUT', `лишний вход «${k}».`);
    for (const d of p.inputs) {
      if (!Object.hasOwn(input, d.name)) throw new Fault('E_INPUT', `нет входа «${d.name}».`);
      const v = fromJson(input[d.name]);
      if (!typeOk(v, d.type)) throw new Fault('E_INPUT', `вход «${d.name}»: нужен тип ${d.type}.`);
      m.set(d.name, v);
    }
    return m;
  }

  return { run, resolve, memory };
}
