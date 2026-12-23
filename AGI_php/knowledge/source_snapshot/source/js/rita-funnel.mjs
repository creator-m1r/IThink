/**
 * Рита — Поток: внешний план приводится к именам RCL и проверяется ядром.
 * Словарь имён хранится в rita_funnel_alias, а не в коде. Неоднозначное имя
 * не угадывается: оно попадает в missing с подсказкой для автора плана.
 */
import { parseRcl, formatCommand } from './rita-rcl.mjs';

const compact = (x) => String(x ?? '').toLowerCase().replace(/ё/g, 'е').replace(/[\s_-]+/g, '');
const key = (x) => String(x ?? '').toLowerCase().replace(/ё/g, 'е').trim();
const translit = (x) => key(x).normalize('NFKD').replace(/[\u0300-\u036f]/g, '');

function distance(a, b) {
  const row = Array.from({ length: b.length + 1 }, (_, i) => i);
  for (let i = 1; i <= a.length; i++) {
    let left = row[0]; row[0] = i;
    for (let j = 1; j <= b.length; j++) {
      const up = row[j]; row[j] = Math.min(row[j] + 1, row[j - 1] + 1, left + (a[i - 1] === b[j - 1] ? 0 : 1)); left = up;
    }
  }
  return row[b.length];
}

function aliases(ctx, kind) {
  const rows = ctx.kb?.tables?.funnel_alias ?? ctx.rita?.kb?.tables?.funnel_alias ?? ctx.snapshot?.tables?.funnel_alias ?? [];
  return rows.filter((r) => r.kind === kind).map((r) => ({ ...r, from: key(r.from_value), to: key(r.to_value), w: Number(r.w ?? 1) }));
}

function resolveName(value, names, ctx, kind) {
  const raw = key(value), wanted = compact(raw);
  if (!raw) return { value: raw, confidence: 0 };
  const exact = names.find((x) => compact(x.to ?? x.name) === wanted || compact(x.from) === wanted);
  if (exact) return { value: exact.to ?? exact.name, confidence: exact.w ?? 1, from: raw };
  const same = names.filter((x) => compact(x.name ?? x.to) === wanted);
  if (same.length === 1) return { value: same[0].name ?? same[0].to, confidence: 1, from: raw };
  const max = Math.max(1, Math.floor(wanted.length / 4));
  const candidates = names.map((x) => ({ x, d: distance(wanted, compact(x.name ?? x.from)) })).sort((a, b) => a.d - b.d);
  if (candidates[0] && candidates[0].d <= max && (!candidates[1] || candidates[1].d > candidates[0].d)) {
    return { value: candidates[0].x.name ?? candidates[0].x.to, confidence: 1 - candidates[0].d / Math.max(wanted.length, 1), from: raw };
  }
  return { value: raw, confidence: 0, kind, ambiguous: candidates.slice(0, 2).map((x) => x.x.name ?? x.x.to) };
}

function actualCommand(name, kb) {
  const raw = key(name), compactRaw = compact(raw);
  const commands = [...(kb?.commands?.values?.() ?? [])];
  const exact = commands.find((c) => key(c.name) === raw || compact(c.name) === compactRaw);
  if (exact) return { value: exact.name, confidence: 1 };
  const candidates = commands.map((c) => ({ c, d: distance(compactRaw, compact(c.name)) })).sort((a, b) => a.d - b.d);
  const limit = Math.max(1, Math.floor(compactRaw.length / 4));
  if (candidates[0] && candidates[0].d <= limit && (!candidates[1] || candidates[1].d > candidates[0].d)) return { value: candidates[0].c.name, confidence: 1 - candidates[0].d / compactRaw.length, from: raw };
  return null;
}

function commandAliases(name, ctx) {
  const rows = aliases(ctx, 'command');
  const found = rows.find((r) => compact(r.from) === compact(name));
  return found ? { value: found.to, confidence: found.w, from: key(name) } : null;
}

function slotOf(command, name, kb) {
  const C = kb?.commands?.get(command);
  if (!C) return null;
  const raw = compact(name);
  const direct = C.slots.find((s) => compact(s.slot) === raw);
  if (direct) return direct;
  const rows = aliases({ ...kb, tables: kb.tables }, 'parameter');
  const a = rows.find((r) => compact(r.from) === raw && compact(r.to) && C.slot.has(r.to));
  return a ? C.slot.get(a.to) : null;
}

function unitValue(value, type) {
  if (typeof value !== 'string' || !['len', 'angle'].includes(type)) return value;
  const m = value.trim().match(/^(-?(?:\d+(?:\.\d+)?|\.\d+))\s*(мм|mm|см|cm|м|m|in|дюйм(?:а|ов)?)?$/i);
  if (!m) return value;
  const factor = { мм: 1, mm: 1, см: 10, cm: 10, м: 1000, m: 1000, in: 25.4, 'дюйма': 25.4, дюймов: 25.4 }[String(m[2] ?? 'mm').toLowerCase()] ?? 1;
  return Number(m[1]) * factor;
}

function convertValue(value, slot) {
  if (!slot) return value;
  if (Array.isArray(value)) return value.map((x) => Array.isArray(x) ? x.map((y) => convertValue(y, { type: 'len' })) : convertValue(x, { type: 'len' }));
  if (slot.type === 'len' || slot.type === 'angle' || slot.type === 'int') {
    const n = unitValue(value, slot.type);
    if (typeof n === 'number' && Number.isFinite(n)) return slot.type === 'int' ? Math.round(n) : n;
  }
  if (typeof value === 'string' && ['vec2', 'vec3'].includes(slot.type)) {
    const values = value.split(',').map((x) => unitValue(x, 'len'));
    if (values.every((x) => typeof x === 'number' && Number.isFinite(x))) return values;
  }
  if (slot.type === 'thread' && /^[mм]/i.test(String(value))) return `M${String(value).slice(1)}`;
  if (slot.type === 'body' || slot.type === 'name') return String(value).replace(/\s+/g, '_');
  return value;
}

/** Привести одну пару параметр=значение к слоту настоящей команды. */
export function canonicalizeParameter(input, ctx = {}) {
  const kb = ctx.kb ?? ctx.rita?.kb;
  const command = key(input.command ?? input.cmd ?? '');
  const rawName = input.name ?? input.key ?? input.slot;
  const slot = slotOf(command, rawName, kb);
  const rows = aliases(ctx, 'parameter');
  const alias = rows.find((r) => compact(r.from) === compact(rawName) && (!r.to || slotOf(command, r.to, kb)));
  const name = slot?.slot ?? alias?.to ?? key(rawName);
  const target = slot ?? slotOf(command, name, kb);
  const value = convertValue(input.value, target);
  const changes = [];
  if (key(rawName) !== key(name)) changes.push({ from: rawName, to: name, why: 'имя параметра из словаря воронки' });
  if (JSON.stringify(value) !== JSON.stringify(input.value)) changes.push({ from: input.value, to: value, why: 'единица или тип параметра' });
  return { name, value, changes, confidence: target ? 1 : 0, missing: target ? [] : [{ what: `параметр «${rawName}»`, how: `для ${command} укажи настоящий слот из RCL` }] };
}

function normalizeCommandObject(input, ctx, previous = []) {
  const kb = ctx.kb ?? ctx.rita?.kb;
  const rawName = input.cmd ?? input.operation ?? input.op ?? input.name;
  let resolved = commandAliases(rawName, ctx) ?? actualCommand(rawName, kb);
  const changes = [];
  if (!resolved) {
    const fuzzy = resolveName(rawName, aliases(ctx, 'command').map((r) => ({ ...r, name: r.to })), ctx, 'command');
    resolved = fuzzy.confidence ? fuzzy : null;
  }
  const argsIn = input.args ?? input.arguments ?? input.parameters ?? {};
  const args = {};
  const missing = [];
  if (!resolved) {
    missing.push({ what: `команда «${rawName}»`, how: 'напиши настоящее имя RCL или укажи его синоним однозначно' });
    return { command: { cmd: key(rawName), args: { ...argsIn } }, changes, missing };
  }
  if (key(rawName) !== key(resolved.value)) changes.push({ from: rawName, to: resolved.value, why: 'имя команды из словаря воронки' });
  let command = resolved.value;
  // Combine/Boolean несут операцию в параметре и превращаются в конкретную команду ядра.
  const operation = key(argsIn.operation ?? input.operation);
  if (command === 'union' && ['subtract', 'cut', 'difference'].includes(operation)) command = 'subtract';
  if (command === 'union' && ['intersect', 'intersection'].includes(operation)) command = 'intersect';
  for (const [rawKey, rawValue] of Object.entries(argsIn)) {
    if (rawKey === 'operation' && ['union', 'subtract', 'intersect'].includes(command)) continue;
    const p = canonicalizeParameter({ command, name: rawKey, value: rawValue }, ctx);
    if (p.missing.length) { missing.push(...p.missing); continue; }
    args[p.name] = p.value; changes.push(...p.changes);
  }
  // Ссылки «последнее» и «основание» разрешаются только при единственном
  // возможном теле; иначе Поток честно просит уточнение.
  for (const [name, value] of Object.entries(args)) {
    if (value !== '$last' && value !== '$base') continue;
    const creates = previous.filter((x) => ['box', 'cylinder', 'tube', 'sphere', 'cone', 'shaft', 'loft', 'torus', 'prism', 'part'].includes(x.cmd) && x.args?.name);
    const target = value === '$last' ? creates.at(-1) : creates.find((x) => /основан/i.test(String(x.args.name))) ?? (creates.length === 1 ? creates[0] : null);
    if (!target) { missing.push({ what: `ссылка «${value}»`, how: 'укажи body=имя_тела явно' }); continue; }
    args[name] = target.args.name; changes.push({ from: value, to: target.args.name, why: 'ссылка на тело плана' });
  }
  const C = kb?.commands?.get(command);
  for (const need of C?.needs ?? []) {
    if (!C.slots.some((s) => s.need === need && args[s.slot] !== undefined)) {
      const slots = C.slots.filter((s) => s.need === need).map((s) => s.slot).join(' или ');
      missing.push({ what: `обязательный параметр ${slots}`, how: `добавь ${slots} в запись ${command}` });
    }
  }
  return { command: { cmd: command, args }, changes, missing };
}

/** Привести команду из RCL/JSON/API-инструмента к { cmd, args }. */
export function canonicalizeCommand(input, ctx = {}) {
  return normalizeCommandObject(input, ctx, ctx.previous ?? []);
}

function inputCommands(input, ctx) {
  const rita = ctx.rita;
  if (Array.isArray(input)) return input;
  if (input && typeof input === 'object') return input.commands ?? input.plan ?? [input];
  const text = String(input ?? '').trim();
  if (!text) return [];
  const kb = ctx.kb ?? rita?.kb;
  const first = text.split(/\s|:/, 1)[0];
  const isRcl = !!(actualCommand(first, kb) || commandAliases(first, ctx)) && /[=\n;]/.test(text);
  if (isRcl) {
    const canonicalText = text.split(/\n|;\s+|\s;\s/).map((line) => {
      const [head, ...rest] = line.trim().split(/\s+/); const cmd = commandAliases(head, ctx)?.value ?? actualCommand(head, kb)?.value ?? head;
      const args = rest.map((part) => {
        const i = part.indexOf('='); if (i < 0) return part;
        const p = canonicalizeParameter({ command: cmd, name: part.slice(0, i), value: part.slice(i + 1) }, ctx);
        let value = part.slice(i + 1);
        if (p.name === 'body' && /^(last|последн(?:ее|ий)|base|основани)/i.test(value)) value = /^(base|основани)/i.test(value) ? '$base' : '$last';
        return `${p.name}=${value}`;
      });
      return [cmd, ...args].join(' ');
    }).join('\n');
    return parseRcl(canonicalText, kb).commands;
  }
  if (rita?.sort) return rita.sort(text, { scene: { bodies: ctx.bodies ?? [] } }).commands;
  return [];
}

function kernelResult(result, commands) {
  if (!result) return { accepted: commands, rejected: [] };
  const errors = result.rejected ?? result.errors ?? [];
  const rejected = errors;
  const bad = new Set(errors.map((e) => e.index).filter((x) => x !== undefined));
  return { accepted: result.accepted ?? commands.filter((_, i) => !bad.has(i)), rejected, errors };
}

function orderFix(commands) {
  const out = [...commands];
  for (const feature of ['fillet', 'chamfer']) {
    const i = out.findIndex((x) => x.cmd === feature);
    const body = out[i]?.args?.body;
    const hole = out.findIndex((x) => ['hole', 'holes', 'pocket'].includes(x.cmd) && (!body || x.args?.body === body) && out.indexOf(x) < i);
    if (i >= 0 && hole >= 0) { const [x] = out.splice(i, 1); out.splice(hole, 0, x); }
  }
  return out;
}

/** Канонизировать план, проверить ядром и повторить только известные исправления. */
export function funnelPlan(input, ctx = {}) {
  const kb = ctx.kb ?? ctx.rita?.kb;
  const changes = [], missing = [], events = [], commands = [];
  for (const item of inputCommands(input, ctx)) {
    const x = normalizeCommandObject(item, { ...ctx, kb }, commands);
    commands.push(x.command); changes.push(...x.changes); missing.push(...x.missing);
  }
  if (!commands.length && String(input ?? '').trim()) missing.push({ what: 'команда', how: 'пришли RCL, JSON-план или строку шага с настоящей командой' });
  let current = commands;
  let accepted = [], rejected = [], passes = 0, kernel = null, checked = false;
  const maxPasses = Math.max(1, Number(ctx.maxPasses ?? 3));
  for (; passes < maxPasses; passes++) {
    const ordered = orderFix(current);
    if (JSON.stringify(ordered) !== JSON.stringify(current)) {
      changes.push({ from: current, to: ordered, why: 'порядок feature до отверстий' });
      current = ordered;
    }
    events.push({ type: 'funnel', mode: 'flow', status: 'normalize', pass: passes + 1, payload: current });
    const runner = ctx.apply ?? ctx.check;
    if (typeof runner !== 'function') {
      events.push({ type: 'kernel', mode: 'flow', status: 'unchecked', payload: { total: current.length } });
      missing.push({ what: 'проверка ядром', how: 'подключи ctx.check или ctx.apply и повтори план' });
      break;
    }
    checked = true;
    kernel = runner(current, ctx);
    const result = kernelResult(kernel, current); accepted = result.accepted; rejected = result.rejected;
    if (!rejected.length) break;
    if (typeof ctx.fix === 'function') {
      const fixed = ctx.fix(current, kernel, ctx);
      if (fixed?.commands) { current = fixed.commands; changes.push(...(fixed.changes ?? [])); continue; }
    }
    const repairedOrder = orderFix(current);
    if (JSON.stringify(repairedOrder) !== JSON.stringify(current)) { changes.push({ from: current, to: repairedOrder, why: 'порядок feature до отверстий' }); current = repairedOrder; continue; }
    break;
  }
  const allRejected = rejected.length ? rejected : (kernel?.errors ?? []);
  for (const e of allRejected) {
    const command = current[e.index] ?? (typeof e.command === 'object' ? e.command : null);
    const C = command && kb?.commands?.get(command.cmd);
    missing.push({ what: command ? formatCommand(command, kb) : `команда ${e.cmd ?? 'не принята'}`,
      how: e.message ?? e.how ?? 'ядро не приняло команду', rcl: C?.example_rcl ?? null });
  }
  const total = current.length, acceptedCount = accepted.length;
  const complete = checked && total > 0 && acceptedCount === total && missing.length === 0;
  events.push({ type: complete ? 'done' : 'error', mode: 'flow', status: !checked ? 'unchecked' : complete ? 'accepted' : 'missing', payload: { accepted: acceptedCount, total } });
  return { input, commands: current, accepted, rejected, changes, fixes: changes, missing, passes: Math.min(passes + 1, maxPasses), complete,
    total, percent: total ? Math.round((acceptedCount / total) * 100) : 0, events, log: events };
}
