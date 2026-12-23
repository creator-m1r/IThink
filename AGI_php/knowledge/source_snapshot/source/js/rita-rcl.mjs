/**
 * Рита — запись команд RCL: «команда параметр=значение … флаг», команды — по строкам или через «;».
 *
 *   formatCommand({ cmd, args }, kb) — строка RCL (параметры по порядку ord, числа без лишних нулей);
 *   parseRcl(text, kb)               — строки RCL → команды { cmd, args } (значения приводятся к типам параметров);
 *                                       ошибки записи — в errors; так агент и человек пишут команды напрямую;
 *   sameCommands(a, b, kb)           — совпадают ли наборы команд (параметры со значением по умолчанию не различаются).
 */
import { fmt } from './rita-text.mjs';

const num = (s) => {
  const m = String(s).trim().match(/^(-?\d+(?:\.\d+)?)(mm|cm|m|in|мм|см|м)?$/i);
  if (!m) return NaN;
  const k = { mm: 1, мм: 1, cm: 10, см: 10, m: 1000, м: 1000, in: 25.4 }[(m[2] ?? 'mm').toLowerCase()];
  return Number(m[1]) * k;
};

/** Значение параметра → текст RCL. */
export function formatValue(type, v) {
  if (v === true) return null;
  if (type === 'pts' || type === 'steps' || type === 'stations') return v.map((p) => p.map(fmt).join(type === 'pts' ? ',' : ':')).join(';');
  if (Array.isArray(v) && Array.isArray(v[0])) return v.map((p) => p.map(fmt).join(',')).join(';'); // несколько точек
  if (Array.isArray(v)) return v.map((x) => (typeof x === 'number' ? fmt(x) : x)).join(',');
  if (typeof v === 'number') return fmt(v);
  return String(v).replace(/\s+/g, '_');
}

/** Текст RCL → значение по типу параметра (NaN / null — не разобрано). */
export function parseValue(type, s) {
  const t = String(s ?? '').trim();
  if (type === 'flag') return true;
  if (type === 'len' || type === 'angle') return num(t);
  if (type === 'int') { const n = Number(t); return Number.isInteger(n) ? n : NaN; }
  if (type === 'vec3' && t.includes(';')) { const p = t.split(';').map((x) => x.split(',').map(num)); return p.every((q) => q.length === 3 && q.every(Number.isFinite)) ? p : null; }
  if (type === 'vec2' || type === 'vec3') {
    const a = t.split(',').map(num);
    return a.length === (type === 'vec2' ? 2 : 3) && a.every(Number.isFinite) ? a : null;
  }
  // Точки на грани — x,y; точки в пространстве — x,y,z (грань — та, на которой они лежат).
  if (type === 'pts') { const p = t.split(';').map((x) => x.split(',').map(num)); return p.every((q) => (q.length === 2 || q.length === 3) && q.every(Number.isFinite)) ? p : null; }
  if (type === 'steps') { const p = t.split(';').map((x) => x.split(':').map(num)); return p.every((q) => q.length === 2 && q.every(Number.isFinite)) ? p : null; }
  // Сечения формы: p:w:h:z[:n[:u]] через «;» (rita-forms.mjs).
  if (type === 'stations') { const p = t.split(';').map((x) => x.split(':').map(num)); return p.length >= 2 && p.every((q) => q.length >= 4 && q.length <= 6 && q.every(Number.isFinite)) ? p : null; }
  if (type === 'thread') return /^[mм]\d+(\.\d+)?$/i.test(t) ? `M${t.slice(1)}` : null;
  if (type === 'bodies') return t.split(',').map((x) => x.replace(/_/g, ' ').trim()).filter(Boolean);
  if (type === 'body' || type === 'name') return t.replace(/_/g, ' ');
  return t; // перечисления
}

export function formatCommand({ cmd, args = {} }, kb) {
  const c = kb.commands.get(cmd);
  if (!c) return cmd;
  const parts = [cmd];
  for (const s of c.slots) {
    const v = args[s.slot];
    if (v === undefined || v === null || v === false) continue;
    const text = formatValue(s.type, v);
    parts.push(text === null ? s.slot : `${s.slot}=${text}`);
  }
  return parts.join(' ');
}

export const formatCommands = (list, kb) => list.map((c) => formatCommand(c, kb)).join('\n');

/** RCL → { commands: [{ cmd, args }], errors: [{ line, message }] }. */
export function parseRcl(text, kb) {
  const commands = [], errors = [];
  String(text ?? '').split(/\n|;\s+(?=[a-z])|\s;\s/).map((l) => l.trim()).filter(Boolean).forEach((line, n) => {
    const [head, ...rest] = line.split(/\s+/);
    const c = kb.commands.get(head);
    if (!c) { errors.push({ line: n + 1, message: `нет команды «${head}»` }); return; }
    const args = {};
    for (const part of rest) {
      const eq = part.indexOf('=');
      const key = eq < 0 ? part : part.slice(0, eq);
      const s = c.slot.get(key);
      if (!s) { errors.push({ line: n + 1, message: `у «${head}» нет параметра «${key}»` }); continue; }
      const v = eq < 0 ? (s.type === 'flag' ? true : null) : parseValue(s.type, part.slice(eq + 1));
      if (v === null || (typeof v === 'number' && !Number.isFinite(v))) { errors.push({ line: n + 1, message: `«${part}»: значение не подходит (${s.type})` }); continue; }
      args[key] = v;
    }
    commands.push({ cmd: head, args });
  });
  return { commands, errors };
}

/** Команды с параметрами по умолчанию — для сравнения (face=top у отверстия равно его отсутствию). */
function canonical(list, kb) {
  return list.filter((c) => c.cmd !== 'none').map((c) => {
    const cmd = kb.commands.get(c.cmd);
    const args = {};
    for (const [k, v] of Object.entries(c.args ?? {})) {
      const s = cmd?.slot.get(k);
      const text = s ? formatValue(s.type, v) : String(v);
      if (s?.dflt !== null && s?.dflt !== undefined && text === String(s.dflt)) continue;
      args[k] = text;
    }
    return { cmd: c.cmd, args };
  });
}

/** Совпадают ли команды (порядок важен). → { ok, diff: [текст] } */
export function sameCommands(got, want, kb) {
  const a = canonical(got, kb), b = canonical(want, kb);
  const diff = [];
  const n = Math.max(a.length, b.length);
  for (let i = 0; i < n; i++) {
    const x = a[i], y = b[i];
    if (!x || !y) { diff.push(`${i + 1}: ${x ? `лишняя ${x.cmd}` : `нет ${y.cmd}`}`); continue; }
    if (x.cmd !== y.cmd) { diff.push(`${i + 1}: ${x.cmd} вместо ${y.cmd}`); continue; }
    for (const k of new Set([...Object.keys(x.args), ...Object.keys(y.args)])) {
      if (x.args[k] !== y.args[k]) diff.push(`${i + 1} ${x.cmd}.${k}: ${x.args[k] ?? '—'} вместо ${y.args[k] ?? '—'}`);
    }
  }
  return { ok: diff.length === 0, diff };
}
