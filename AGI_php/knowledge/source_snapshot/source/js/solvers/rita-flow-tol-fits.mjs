/**
 * Связка посадок решателя размерных цепей с чертёжными модулями САПР (f6-2-4): числа стандарта ISO 286 берутся из
 * `assets/js/cad/fits.mjs` (отклонения отверстия и вала, предельные зазоры и характер посадки), рамки допусков формы —
 * из `assets/js/cad/cad-gdt.mjs`. Так подобранная `RitaToleranceChain` посадка ГОСТ 25346 (`H7/k6`, `H7/g6`, `H7/p6`)
 * превращается в звенья размерной цепи, в разметку листа ЕСКД (`metadata.fits`) и в рамки допусков.
 *
 * Закон Риты: код — только порядок (стандарт ISO 286 — таблицы в `fits-data.mjs`, функция сопряжения — строка
 * картины мира `rita_eng_fit`); здесь нет ни числа нормы, ни правила «какая посадка при каком сопряжении».
 *
 * Использование:
 *   import { fitChainLinks, fitsToDrawing, gdtFrames, checkFitCatalog } from './rita-flow-tol-fits.mjs';
 *   const c = fitChainLinks(40, 'H7', 'k6');         // звенья цепи и предельный зазор по ISO 286
 *   const { fits } = fitsToDrawing(result.fits, { diameter: 40 });   // → metadata.fits для чертежа
 */
import { deviations, fitPair, fitDevText } from '../../../assets/js/cad/fits.mjs';
import { GDT_GLYPH, gdtValue } from '../../../assets/js/cad/cad-gdt.mjs';
import { solveTolerance } from './rita-flow-tol-solver.mjs';

/** Код посадки: одна сторона (`H7`, `k6`) либо пара `H7/k6`. */
const FIT_RE = /^([A-Za-z]{1,2}\d{1,2})(?:\s*\/\s*([A-Za-z]{1,2}\d{1,2}))?$/;

/** Разбор кода посадки в стороны: заглавная буква — отверстие, строчная — вал. null — не код посадки. */
export function parseFitCode(code) {
  const m = FIT_RE.exec(String(code ?? '').trim());
  if (!m) return null;
  const first = m[1];
  if (m[2]) {
    const hole = /^[A-Z]/.test(first) ? first : m[2];
    const shaft = /^[a-z]/.test(first) ? first : m[2];
    return { hole, shaft };
  }
  return /^[A-Z]/.test(first) ? { hole: first, shaft: null } : { hole: null, shaft: first };
}

/**
 * Стандартная посадка → звенья размерной цепи: отверстие (увеличивающее, sign +1) и вал (уменьшающее, sign −1)
 * с отклонениями ISO 286 из `fits.mjs`. Замыкающее звено такой цепи — предельный зазор посадки.
 * @returns {{ok:boolean,error:?string,links?:Array,hole?:Object,shaft?:Object,clearance?:Object,designation?:string}}
 */
export function fitChainLinks(d, hole, shaft) {
  const dn = Number(d);
  if (!(dn > 0)) return { ok: false, error: 'diameter' };
  if (typeof hole !== 'string' || typeof shaft !== 'string' || hole === '' || shaft === '') {
    return { ok: false, error: 'fit' };
  }
  let h, s, pair;
  try {
    h = deviations(dn, hole);
    s = deviations(dn, shaft);
    pair = fitPair(dn, hole, shaft);
  } catch (e) {
    return { ok: false, error: 'unsupported' };
  }
  const links = [
    { kind: 'part', part: 'hole', nominal: dn, es: h.upper, ei: h.lower, sign: 1 },
    { kind: 'part', part: 'shaft', nominal: dn, es: s.upper, ei: s.lower, sign: -1 },
  ];
  return {
    ok: true, error: null, links, designation: `${hole}/${shaft}`,
    hole: { es: h.upper, ei: h.lower, tolerance: h.upper - h.lower, text: fitDevText(dn, hole) },
    shaft: { es: s.upper, ei: s.lower, tolerance: s.upper - s.lower, text: fitDevText(dn, shaft) },
    clearance: {
      min_um: pair.minClear * 1000, max_um: pair.maxClear * 1000,
      character: pair.character, text: pair.text,
    },
  };
}

/** Посадка → цепь и её решение зеркалом `RitaToleranceChain` (замыкающее звено — зазор посадки). */
export function fitClearanceChain(d, hole, shaft) {
  const c = fitChainLinks(d, hole, shaft);
  if (!c.ok) return c;
  return { ...c, chain: solveTolerance({ links: c.links }) };
}

/**
 * Посадки решателя/справочника → разметка листа (`metadata.fits` чертежа ЕСКД). Номинал берётся из `f.d`/`f.diameter`,
 * карты `diameters[designation]` или общего `diameter`. У сборки пара hole/shaft даёт дробь, у детали — поле допуска.
 * @param {Array} fits строки `rita_eng_fit` / ответа `select_fits` (designation, hole_class/shaft_class или hole/shaft)
 * @param {{diameter?:number,diameters?:Object,assembly?:boolean}} [options]
 * @returns {{fits:Array,warnings:string[]}}
 */
export function fitsToDrawing(fits, { diameter = null, diameters = {}, assembly = true } = {}) {
  const out = [];
  const warnings = [];
  const list = Array.isArray(fits) ? fits : [];
  for (let i = 0; i < list.length; i++) {
    const f = list[i];
    if (!f || typeof f !== 'object') { warnings.push('fit.' + i); continue; }
    const hole = f.hole ?? f.hole_class ?? null;
    const shaft = f.shaft ?? f.shaft_class ?? null;
    const fromMap = f.designation != null ? diameters[f.designation] : undefined;
    const d = Number(f.d ?? f.diameter ?? fromMap ?? diameter ?? NaN);
    if (!(d > 0)) { warnings.push('fit.' + i + '.diameter'); continue; }

    if (assembly && hole && shaft) {
      const item = { d, kind: 'fit', hole, shaft, code: f.designation ?? null };
      const c = fitChainLinks(d, hole, shaft);
      if (c.ok) {
        item.clearance_um = [c.clearance.min_um, c.clearance.max_um];
        item.character = c.clearance.character;
        item.deviation = c.clearance.text;
      } else {
        warnings.push('fit.' + i + '.unsupported');
      }
      out.push(item);
      continue;
    }
    const code = f.code ?? f.designation ?? hole ?? shaft ?? null;
    if (!code) { warnings.push('fit.' + i + '.code'); continue; }
    const item = { d, kind: 'hole', code };
    try { item.deviation = fitDevText(d, code); } catch (e) { warnings.push('fit.' + i + '.unsupported'); }
    out.push(item);
  }
  return { fits: out, warnings };
}

/**
 * Рамки допусков формы и расположения (ГОСТ 2.308) через `cad-gdt.mjs`: вид `sym` (`position`, `coax`, `runout`,
 * `runout-total`), значение `val` (мм) и базы `datums` (`A`, `AB`, `ABC`). Диаметр `d` — размер элемента.
 * @returns {{gdt:Array,warnings:string[]}}
 */
export function gdtFrames(features) {
  const out = [];
  const warnings = [];
  const list = Array.isArray(features) ? features : [];
  for (let i = 0; i < list.length; i++) {
    const f = list[i] ?? {};
    const sym = String(f.sym ?? '');
    if (!GDT_GLYPH[sym]) { warnings.push('gdt.' + i + '.sym'); continue; }
    const d = Number(f.d ?? f.diameter ?? NaN);
    const val = Number(f.val ?? f.value ?? NaN);
    if (!(d > 0) || !(val > 0)) { warnings.push('gdt.' + i + '.value'); continue; }
    out.push({ d, sym, val, datums: String(f.datums ?? f.dat ?? ''), glyph: GDT_GLYPH[sym], text: gdtValue(sym, val) });
  }
  return { gdt: out, warnings };
}

/**
 * Сверка справочника картины мира с ISO 286: предельные зазоры строки `rita_eng_fit` против рассчитанных `fits.mjs`.
 * Расхождение больше допуска `tol_um` — строка `drift` (не отказ: справочник может быть на другой номинал или квалитет).
 * @returns {{ok:boolean,items:Array,warnings:string[]}}
 */
export function checkFitCatalog(fits, diameter = null, tol_um = 1) {
  const items = [];
  const warnings = [];
  const list = Array.isArray(fits) ? fits : [];
  for (let i = 0; i < list.length; i++) {
    const f = list[i] ?? {};
    const hole = f.hole ?? f.hole_class ?? null;
    const shaft = f.shaft ?? f.shaft_class ?? null;
    const fromMap = f.d != null ? Number(f.d) : Number(diameter ?? NaN);
    const designation = f.designation ?? (hole && shaft ? `${hole}/${shaft}` : null);
    if (!hole || !shaft || !(fromMap > 0)) {
      warnings.push('fit.' + i);
      items.push({ designation, consistent: null });
      continue;
    }
    const c = fitChainLinks(fromMap, hole, shaft);
    if (!c.ok) {
      warnings.push('fit.' + i + '.unsupported');
      items.push({ designation, consistent: null });
      continue;
    }
    const catMin = Number(f.clearance_min_um);
    const catMax = Number(f.clearance_max_um);
    const stdMin = c.clearance.min_um;
    const stdMax = c.clearance.max_um;
    const consistent = Number.isFinite(catMin) && Number.isFinite(catMax)
      ? (Math.abs(catMin - stdMin) <= tol_um && Math.abs(catMax - stdMax) <= tol_um)
      : null;
    if (consistent === false) warnings.push('fit.' + i + '.drift');
    items.push({ designation, consistent, catalog_um: [catMin, catMax], standard_um: [stdMin, stdMax] });
  }
  return { ok: warnings.length === 0, items, warnings };
}

export default { parseFitCode, fitChainLinks, fitClearanceChain, fitsToDrawing, gdtFrames, checkFitCatalog };
