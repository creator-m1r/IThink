/** Протокол совместного проектирования Риты и сильной модели. Реализация — этап исполнителя 5. */

import { scoreVariant, chooseVariant, recordDecision } from './rita-decide.mjs';
import { FEA_MATERIALS } from '../../src/fea/materials.js';
import { parseRequirements } from './rita-requirements.mjs';
import { simplySupportedBeam, cantileverBeam, axialMember, boltShear, eulerColumn, minimumBeamThickness, minimumCantileverThickness, minimumRodDiameter, minimumBoltCount, minimumColumnDiameter } from './rita-engineering.mjs';

const id = () => `codesign-${Date.now().toString(36)}-${Math.random().toString(36).slice(2, 7)}`;
const textOf = (x) => typeof x === 'string' ? x : String(x?.text ?? x?.content ?? '');
const number = (x) => Number(String(x ?? '').replace(',', '.'));
const field = (list, name) => (list ?? []).find((x) => x.name === name);
const requirementLoad = (requirements) => {
  const x = (requirements?.loads ?? []).find((v) => ['mass', 'load', 'force'].includes(v.name) || ['kg', 'N'].includes(v.unit));
  if (!x || !Number.isFinite(Number(x.value))) return null;
  return { value: Number(x.value), N: x.unit === 'kg' ? Number(x.value) * 9.80665 : x.unit === 'kN' ? Number(x.value) * 1000 : Number(x.value), text: `${x.value} ${x.unit ?? ''}` };
};
/** Материал по марке, а не «сталь/алюминий»: 09Г2С, АМг6, Д16 и Ст3 — разные свойства (R-04). */
const MATERIAL_CUES = [
  ['steel09g2s', /09г2с/], ['steel40x', /40х|40x/], ['stainless', /нержав|stainless|12х18/],
  ['amg6', /амг6|амг/], ['aluminum', /д16|дуралюм|алюмин|aluminum/], ['al6061', /ад33|6061/],
  ['titanium', /титан|вт6/], ['brass', /латун/], ['bronze', /бронз/], ['castIron', /чугун/],
  ['copper', /медь/], ['peek', /peek/], ['abs', /abs|абс/], ['pa6', /полиамид|па6|капролон/],
  ['steel3', /ст3|сталь|steel|металл/],
];
export const materialOf = (text, requirements) => {
  const named = (requirements?.materials ?? []).map((x) => `${x.name ?? ''} ${x.title ?? ''} ${x.value ?? ''}`).join(' ');
  const s = `${text} ${named}`.toLowerCase();
  for (const [key, re] of MATERIAL_CUES) if (re.test(s)) return FEA_MATERIALS[key];
  return null;
};
const mmAfter = (text, re) => { const m = text.match(re); return m ? number(m[1]) : null; };
const dimensionsOf = (text, requirements) => {
  const d = text.match(/(\d+(?:[.,]\d+)?)\s*[xх×]\s*(\d+(?:[.,]\d+)?)(?:\s*[xх×]\s*(\d+(?:[.,]\d+)?))?/i);
  const geometry = requirements?.geometry ?? [];
  const fromGeometry = (name, index = null) => {
    const item = field(geometry, name) ?? geometry.find((x) => x.kind === 'dimensions' && Array.isArray(x.value) && x.names?.includes(name));
    if (!item) return null;
    if (Array.isArray(item.value)) return number(item.value[item.names?.indexOf(name) ?? index ?? 0]);
    return number(item.value);
  };
  return {
    span: mmAfter(text, /(?:прол[её]т|длин[аы]|длиной)[^\d]{0,20}(\d+(?:[.,]\d+)?)/i) ?? fromGeometry('span', 0) ?? fromGeometry('length', 0) ?? (d ? number(d[1]) : null),
    width: mmAfter(text, /(?:ширин[аы]|шириной)[^\d]{0,20}(\d+(?:[.,]\d+)?)/i) ?? fromGeometry('width', 1) ?? (d ? number(d[2]) : null),
    height: mmAfter(text, /(?:высот[аы]|высотой)[^\d]{0,20}(\d+(?:[.,]\d+)?)/i) ?? fromGeometry('height', 2) ?? (d ? number(d[3] ?? d[2]) : null),
    thickness: mmAfter(text, /(?:толщин[аы]|пластин[ае]|лист[ае])[^\d]{0,20}(\d+(?:[.,]\d+)?)/i) ?? fromGeometry('thickness', 0) ?? null,
  };
};

/** Проверяет предложение самой Ритой: схема выбирается по изделию и типу нагрузки. */
export function checkProposalByCalculation(proposal, requirements = {}) {
  const text = textOf(proposal), lower = text.toLowerCase(), material = materialOf(text, requirements), load = requirementLoad(requirements);
  if (!material) return { feasible: null, needs: 'материал', reason: 'Не могу проверить расчётом: не указан материал. Какой материал принять?' };
  if (!load) return { feasible: null, needs: 'нагрузка', reason: 'Не могу проверить расчётом: не указана нагрузка. Какую массу или силу принять?' };
  const g = dimensionsOf(text, requirements), kilograms = load.N / 9.80665;
  let result, minimum, scheme;
  if (/болт|болтами|креплен.*болт|m\s*\d/.test(lower)) {
    const diameter = mmAfter(text, /m\s*(\d+(?:[.,]\d+)?)/i) ?? mmAfter(text, /диаметр[^\d]*(\d+(?:[.,]\d+)?)/i);
    const count = mmAfter(text, /(?:4|числ[оа]|количеств[оа])[^\d]*(\d+)/i) ?? 1;
    if (!diameter) return { feasible: null, needs: 'diameter', reason: 'Не могу проверить срез болтов: не указан диаметр болта.' };
    result = boltShear({ diameterMm: diameter, count, loadN: load.N, material }); minimum = minimumBoltCount({ diameterMm: diameter, loadN: load.N, material }); scheme = 'срез болтов';
  } else if (/тяг|стерж|растяж|сжат/.test(lower)) {
    const diameter = mmAfter(text, /(?:диаметр[а-я]*|ø|⌀)\s*(\d+(?:[.,]\d+)?)/i);
    const area = diameter ? Math.PI * diameter ** 2 / 4 : null;
    if (!area) return { feasible: null, needs: 'diameter', reason: 'Не могу проверить стержень: не указан диаметр или площадь сечения.' };
    result = axialMember({ lengthMm: g.span ?? 1, areaMm2: area, loadN: load.N, material }); minimum = minimumRodDiameter({ loadN: load.N, material }); scheme = 'осевое растяжение/сжатие';
  } else if (/стойк|колонн/.test(lower)) {
    const diameter = mmAfter(text, /(?:диаметр[а-я]*|ø|⌀)\s*(\d+(?:[.,]\d+)?)/i);
    if (!diameter || !g.height && !g.span) return { feasible: null, needs: 'geometry', reason: 'Не могу проверить стойку по Эйлеру: нужны высота и диаметр.' };
    const length = g.height ?? g.span, area = Math.PI * diameter ** 2 / 4;
    result = eulerColumn({ lengthMm: length, areaMm2: area, secondMomentMm4: Math.PI * diameter ** 4 / 64, loadN: load.N, material }); minimum = minimumColumnDiameter({ lengthMm: length, loadN: load.N, material }); scheme = 'устойчивость стойки по Эйлеру';
  } else if (/полк|кронштейн|консол/.test(lower)) {
    if (!(g.span && g.width && g.thickness)) return { feasible: null, needs: 'geometry', reason: 'Не могу проверить консоль: нужны пролёт, ширина и толщина.' };
    result = cantileverBeam({ lengthMm: g.span, widthMm: g.width, heightMm: g.thickness, loadN: load.N, material }); minimum = minimumCantileverThickness({ lengthMm: g.span, widthMm: g.width, loadN: load.N, material }); scheme = 'консоль';
  } else {
    if (!(g.span && g.width && g.thickness)) return { feasible: null, needs: 'geometry', reason: 'Не могу проверить балку: нужны пролёт, ширина и толщина.' };
    result = simplySupportedBeam({ spanMm: g.span, widthMm: g.width, heightMm: g.thickness, loadN: load.N, material }); minimum = minimumBeamThickness({ spanMm: g.span, widthMm: g.width, loadN: load.N, material }); scheme = 'балка на двух опорах';
  }
  const prefix = result.feasible ? 'Проверка проходит' : 'не принимаю';
  const correction = !result.feasible && minimum?.[Object.keys(minimum).find((k) => /thickness|diameter|count/.test(k))] != null ? `; нужно не меньше ${String(minimum.thicknessMm ?? minimum.diameterMm ?? minimum.count).replace('.', ',')}${minimum.count != null ? ' болтов' : ' мм'}` : '';
  const detail = calculationChecks(result);
  return { feasible: result.feasible, scheme, result, minimum, reason: `${prefix}: ${scheme}, нагрузка ${load.N === load.value ? `${ru(load.N, 0)} Н` : `${ru(kilograms)} кг`} — ${detail} (${material.label}, запас 2)${correction}`, summary: `${scheme}: ${result.feasible ? 'проходит' : 'не проходит'}, ${detail}` };
}

const ru = (x, digits = 1) => Number(x).toFixed(digits).replace('.', ',');
/** Проверки расчёта по порядку: сначала то, что не прошло, — чтобы отказ называл настоящую причину. */
function calculationChecks(r) {
  const checks = [];
  const stress = r.stressMPa ?? r.shearStressMPa, allowable = r.allowableStressMPa ?? r.allowableShearMPa;
  if (stress != null) checks.push({ ok: r.passesStress ?? stress <= allowable, text: `${r.shearStressMPa != null ? 'напряжение среза' : 'напряжение'} ${ru(stress)} МПа при допустимых ${ru(allowable)} МПа` });
  if (r.deflectionMm != null) checks.push({ ok: r.passesDeflection, text: `прогиб ${ru(r.deflectionMm)} мм при допустимых ${ru(r.allowableDeflectionMm)} мм` });
  if (r.criticalLoadN != null) checks.push({ ok: r.feasible, text: `сила ${ru(r.loadN, 0)} Н при допустимой ${ru(r.allowableLoadN, 0)} Н (критическая ${ru(r.criticalLoadN, 0)} Н)` });
  checks.sort((a, b) => Number(a.ok) - Number(b.ok));
  return checks.map((c) => `${c.text}${c.ok ? '' : ' — не проходит'}`).join('; ');
}
const promptOf = (input, state) => `Ты — сильный инженер-консультант Риты. Предложи варианты конструкции и критерии выбора. Не выдумывай неизвестные нагрузку, материал, размеры или схему: задай точный вопрос. Рита сама проверит каждый вариант расчётом. Ответь кратко по-русски: вариант с размерами и числами, материал, нагрузка, обоснование, вопрос.\n\nТребования:\n${JSON.stringify(input?.requirements ?? input ?? {}).slice(0, 1800)}\n\nВарианты и ход:\n${state.messages.slice(-4).map((m) => `${m.type}: ${m.text}`).join('\n').slice(0, 900)}`;

/** Создаёт сессию; синхронный ask может сразу добавить ответ, асинхронный отмечается как ожидающий. */
export function createCodesign(input, ctx = {}) {
  const requirements = typeof input === 'string' && ctx.kb ? parseRequirements(input, ctx) : (input?.requirements ?? input ?? {});
  const session = { id: id(), mode: 'reasoning', state: 'question', messages: [], decision: null, command: null, rounds: 0, maxRounds: Math.max(1, Number(ctx.maxRounds ?? 3)), requirements };
  const question = { type: 'question', author: 'rita', text: 'Какие нагрузка, материал и допустимый прогиб обязательны для выбора?', at: new Date().toISOString() };
  session.messages.push(question);
  if (typeof ctx.ask === 'function') {
    const response = ctx.ask(promptOf(input, session), { session, round: 0 });
    if (response && typeof response.then === 'function') session.pending = true;
    else if (response) addCodesignMessage(session, typeof response === 'object' ? response : { type: 'proposal', text: response }, ctx);
  }
  return session;
}

/** @returns {object} */
export function addCodesignMessage(session, message, ctx = {}) {
  if (!session || !message) throw new Error('Нужны сессия и сообщение.');
  const allowed = new Set(['proposal', 'critique', 'question', 'answer', 'decision', 'command']);
  const type = message.type ?? 'answer';
  if (!allowed.has(type)) throw new Error(`Неизвестный тип сообщения «${type}».`);
  const item = { ...message, type, text: textOf(message), at: message.at ?? new Date().toISOString() };
  session.messages = [...(session.messages ?? []), item];
  if (type === 'proposal') {
    session.rounds = (session.rounds ?? 0) + 1;
    const checked = typeof ctx.checkProposal === 'function' ? ctx.checkProposal(item, session.requirements) : checkProposalByCalculation(item, session.requirements);
    const failed = checked && checked.feasible === false;
    if (failed) {
      session.state = 'review';
      session.messages.push({ type: 'critique', author: 'rita', text: `${checked.reason ?? 'предложение не проходит расчёт'}. Нужна поправка с расчётом.`, at: new Date().toISOString(), payload: checked });
    } else if (checked?.feasible === null) {
      session.state = 'question';
      session.messages.push({ type: 'question', author: 'rita', text: checked.reason ?? 'Нужны данные для расчёта.', at: new Date().toISOString(), payload: checked });
    } else if (checked) {
      session.messages.push({ type: 'critique', author: 'rita', text: `Проверка предложения: проходит заданный расчёт (${checked.summary ?? 'ограничения соблюдены'}).`, at: new Date().toISOString(), payload: checked });
      session.state = 'proposed';
    }
  }
  if (type === 'decision') {
    const decision = item.payload ?? item.decision ?? { text: item.text };
    if (!decision.rationale && !decision.calculation && !session.messages.some((m) => m.type === 'critique' && m.payload?.feasible === true)) {
      session.messages.push({ type: 'question', author: 'rita', text: 'Почему этот вариант выбран? Нужен расчётный довод или явное подтверждение требований.', at: new Date().toISOString() });
      session.state = 'review';
      return session;
    }
    session.decision = decision;
    session.state = 'decided';
    session.command = commandFromDecision(item, ctx).payload;
  }
  if (session.rounds >= session.maxRounds && !session.decision) session.state = 'limit';
  return session;
}

/** @returns {{type: string, payload: object}} */
export function commandFromDecision(message, ctx = {}) {
  const decision = message?.payload ?? message?.decision ?? message;
  let command = decision?.command ?? decision?.commands ?? decision?.rcl ?? null;
  if (!command && typeof ctx.makeCommand === 'function') command = ctx.makeCommand(decision);
  const result = { type: 'command', payload: { mode: 'flow', source: 'codesign', decision, command } };
  if (typeof ctx.funnel === 'function' && command) result.payload.funnel = ctx.funnel(command, ctx);
  return result;
}

/** Компактная сессия с выбранным вариантом и сериализуемым журналом; без допустимого варианта — не decided (R-02). */
export function decideCodesign(session, variants, ctx = {}) {
  const scored = (variants ?? []).map((v) => scoreVariant(v, ctx));
  const decision = chooseVariant(scored, ctx);
  session.decision = decision;
  if (decision.selected) {
    session.state = 'decided';
    session.messages.push({ type: 'decision', author: 'rita', text: decision.rationale, payload: decision, at: new Date().toISOString() });
    session.log = recordDecision(decision, { author: 'rita', confirmedBy: ctx.confirmedBy });
    session.command = commandFromDecision({ type: 'decision', payload: decision }, ctx).payload;
  } else {
    session.state = 'review';
    session.messages.push({ type: 'question', author: 'rita', text: decision.rationale, at: new Date().toISOString() });
  }
  return session;
}
