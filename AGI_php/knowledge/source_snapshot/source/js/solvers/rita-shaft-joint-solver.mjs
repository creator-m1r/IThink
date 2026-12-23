/**
 * Клиентское зеркало инженерных решателей валов, подшипников и соединений — общий код страницы
 * (сайт, приложение для компьютера, телефон). Один в один повторяет PHP-решатели мозга
 * (Rita/brain/competences/engineering/solvers): вал `RitaShaftSolver`, подшипник `RitaBearing`,
 * шпонка `RitaKeyJoint`, болт `RitaBoltJoint`, угловой шов `RitaWeldJoint`
 * (Rita/docs/84-ENG-SOLVERS.md, ai-engineer/04, 15). Единицы строго мм, Н, МПа (моменты — Н·мм),
 * как у PHP: ответ обязан совпадать до 1e-6 (ai-engineer/12, Эшелон B), поэтому порядок арифметики
 * и ветвлений повторён точно.
 *
 * Вал ступенчатый: изгиб в двух плоскостях, кручение, σэкв по Мизесу; опор нет — консоль, одна —
 * механизм, две — статически определимая балка, три и больше — статически неопределимый многоопорный
 * вал методом перемещений (`solveFrame`). 3D-нагрузки колёс (`wheels`: gear/belt/chain/sprocket)
 * дают окружную `Ft = 2T/dw`, радиальную `Fr = |Ft|·tanα/cosβ` и осевую `Fa = hand·Ft·tanβ` с
 * сосредоточенным моментом `Fa·dw/2`. Упругая линия тем же решателем даёт прогибы под венцами
 * (`deflections`) и углы перекоса в опорах (`misalignment`) с проверками по пределам сцены.
 *
 * Использование:
 *   import { solveShaft, solveBearing, solveKeyJoint, solveBoltJoint, solveWeldJoint,
 *            solveByKind } from './rita-shaft-joint-solver.mjs';
 *   const answer = solveShaft(scene);
 */
import { solveFrame } from './rita-frame-solver.mjs';

const TOL = 1e-6;

/** Значение поля: отсутствие и null — замена по умолчанию (как `?? default` в PHP). */
function field(obj, key, def) {
  if (obj === undefined || obj === null) return def;
  const v = obj[key];
  return v === undefined || v === null ? def : v;
}

/** Число из поля со значением по умолчанию (как `(float)($obj[$key] ?? $def)` в PHP). */
function numField(obj, key, def) {
  return Number(field(obj, key, def));
}

/** Число в стиле PHP `(float)`: мусор и отсутствие — ноль. */
function num(value) {
  const x = Number(value);
  return Number.isFinite(x) ? x : 0;
}

/** Целое из любого значения: дробное усекается, мусор — ноль (как `(int)` в PHP). */
function toInt(value) {
  const x = Number(value);
  return Number.isFinite(x) ? Math.trunc(x) : 0;
}

/** Обнуление численного мусора ниже 1e-12 — как clean() в PHP, ради совпадения ответов. */
function clean(value) {
  return Math.abs(value) < 1e-12 ? 0.0 : value;
}

// ---------------------------------------------------------------------------------------------
// Вал (RitaShaftSolver)
// ---------------------------------------------------------------------------------------------

/** Виды колёс и их угол зацепления по умолчанию (град): зубчатое — 20°, ремень/цепь/звёздочка — 0°. */
const WHEEL_KINDS = { gear: 20.0, belt: 0.0, chain: 0.0, sprocket: 0.0 };

/** Пустой ответ-отказ вала с названной причиной (без выдумок). */
function shaftFail(error) {
  return {
    ok: false,
    reactions: [],
    max_stress: 0.0,
    safety: null,
    critical_section: null,
    diagrams: { stations: [], Mz: [], My: [], T: [] },
    error,
  };
}

/** Ступени вала от левого торца; ошибка — строкой (как PHP segments()). */
function shaftSegments(steps) {
  const list = Array.isArray(steps) ? steps : [];
  if (list.length === 0) return 'steps.none';
  const out = [];
  let x = 0.0;
  for (const step of list) {
    const d = numField(step, 'd', 0.0);
    const L = numField(step, 'L', 0.0);
    if (d <= 0.0) return 'steps.diameter';
    if (L <= 0.0) return 'steps.length';
    out.push({ a: x, b: x + L, d });
    x += L;
  }
  return out;
}

/** Плоские силы и крутящие моменты; ошибка — строкой (как PHP loads()). */
function shaftLoads(loads, total) {
  const fy = [];
  const fz = [];
  const torque = [];
  const list = Array.isArray(loads) ? loads : [];
  for (const load of list) {
    let at = Number(field(load, 'at', NaN));
    if (!Number.isFinite(at)) return 'load.at';
    if (at < -TOL || at > total + TOL) return 'load.position';
    at = Math.max(0.0, Math.min(total, at));
    const y = numField(load, 'Fy', 0.0);
    const z = numField(load, 'Fz', 0.0);
    const t = numField(load, 'T', 0.0);
    if (!Number.isFinite(y) || !Number.isFinite(z) || !Number.isFinite(t)) return 'load.value';
    if (y !== 0.0) fy.push([at, y]);
    if (z !== 0.0) fz.push([at, z]);
    if (t !== 0.0) torque.push([at, t]);
  }
  return [fy, fz, torque];
}

/**
 * Разбор зубчатых и ременных колёс в точечные 3D-нагрузки узла вала (ai-engineer/15, §3).
 * Окружная Ft = 2T/dw (знак T — направление), радиальная Fr = |Ft|·tanα/cosβ (к оси вала), осевая
 * Fa = hand·Ft·tanβ; осевая сила с плечом dw/2 даёт сосредоточенный изгибающий момент на ось вала.
 */
function shaftWheels(wheels, total) {
  const forces = [];
  const torques = [];
  const couples = [];
  const report = [];
  const list = Array.isArray(wheels) ? wheels : [];
  for (const wheel of list) {
    if (wheel === null || typeof wheel !== 'object' || Array.isArray(wheel)) return 'wheel.shape';
    let at = Number(field(wheel, 'at', NaN));
    if (!Number.isFinite(at)) return 'wheel.at';
    if (at < -TOL || at > total + TOL) return 'wheel.position';
    at = Math.max(0.0, Math.min(total, at));

    const dw = numField(wheel, 'dw', 0.0);
    if (!Number.isFinite(dw) || dw <= 0.0) return 'wheel.dw';
    const torque = numField(wheel, 'T', 0.0);
    if (!Number.isFinite(torque)) return 'wheel.torque';

    const kind = String(field(wheel, 'kind', 'gear'));
    if (!Object.prototype.hasOwnProperty.call(WHEEL_KINDS, kind)) return 'wheel.kind';
    const has = (key) => Object.prototype.hasOwnProperty.call(wheel, key) && wheel[key] !== null;
    const alpha = has('alpha') ? num(wheel.alpha) : WHEEL_KINDS[kind];
    const beta = has('beta') ? num(wheel.beta) : 0.0;
    const phi = has('phi') ? num(wheel.phi) : 0.0;
    if (!Number.isFinite(alpha) || !Number.isFinite(beta) || !Number.isFinite(phi)) return 'wheel.angle';
    if (alpha < 0.0 || alpha >= 90.0) return 'wheel.alpha';
    if (Math.abs(beta) >= 90.0) return 'wheel.beta';
    const hand = numField(wheel, 'hand', 1.0);
    if (hand !== 1.0 && hand !== -1.0) return 'wheel.hand';

    const ar = (phi * Math.PI) / 180.0;
    const aa = (alpha * Math.PI) / 180.0;
    const ab = (beta * Math.PI) / 180.0;
    const ft = (2.0 * torque) / dw;
    const fr = (Math.abs(ft) * Math.tan(aa)) / Math.cos(ab);
    const fa = hand * ft * Math.tan(ab);
    const cos = Math.cos(ar);
    const sin = Math.sin(ar);

    const fy = ft * -sin - fr * cos;
    const fz = ft * cos - fr * sin;
    const radius = dw / 2.0;
    const my = radius * sin * fa;
    const mz = -radius * cos * fa;

    if (Math.abs(fy) > TOL || Math.abs(fz) > TOL) forces.push([at, fy, fz]);
    if (Math.abs(torque) > TOL) torques.push([at, torque]);
    if (Math.abs(my) > TOL || Math.abs(mz) > TOL) couples.push([at, my, mz]);

    report.push({
      at: clean(at),
      kind,
      dw: clean(dw),
      T: clean(torque),
      Ft: clean(ft),
      Fr: clean(fr),
      Fa: clean(fa),
      Fy: clean(fy),
      Fz: clean(fz),
      axial_moment: clean(fa * radius),
      Mz: clean(mz),
      My: clean(my),
    });
  }
  return { forces, torques, couples, report };
}

/** Позиции опор по возрастанию; ошибка — строкой (как PHP supports()). */
function shaftSupports(supports, total) {
  const positions = [];
  const list = Array.isArray(supports) ? supports : [];
  for (const pos of list) {
    const at = Number(pos);
    if (!Number.isFinite(at) || at < -TOL || at > total + TOL) return 'support.position';
    positions.push(Math.max(0.0, Math.min(total, at)));
  }
  positions.sort((a, b) => a - b);
  return positions;
}

/** Тип расчётной схемы; ошибка (механизм) — строкой. Многоопорный вал (3+) решается методом перемещений. */
function shaftType(supports, total) {
  const n = supports.length;
  if (n === 0) return 'cantilever';
  if (n === 1) return 'support.count';
  if (n === 2) {
    const scale = Math.max(1.0, Math.abs(total));
    if (Math.abs(supports[1] - supports[0]) <= TOL * scale) return 'support.same';
    return 'simply';
  }
  return 'multi';
}

/**
 * Реакции статически определимой балки на двух шарнирных опорах: силы и сосредоточенные моменты
 * (от колёс). Равновесие по моменту относительно правой опоры: Σ f·(s1 − at) + Σ m + R0·(s1 − s0) = 0.
 */
function simpleReactions(loads, couples, s0, s1) {
  const den = s1 - s0;
  let sum = 0.0;
  let atRight = 0.0;
  for (const [at, f] of loads) {
    sum += f;
    atRight += f * (s1 - at);
  }
  for (const [, m] of couples) atRight += m;
  const r0 = -atRight / den;
  const r1 = -sum - r0;
  return [[s0, r0], [s1, r1]];
}

/** Вклад сосредоточенных моментов колёс в эпюру: у консоли — справа от сечения, у балки — слева. */
function coupleMoment(couples, type, x) {
  let m = 0.0;
  for (const [at, c] of couples) {
    if (type === 'cantilever') {
      if (at > x + TOL) m += c;
    } else if (at <= x + TOL) {
      m += c;
    }
  }
  return m;
}

/**
 * Изгибающий момент в сечении x одной плоскости. Консоль защемлена слева: момент — от свободной
 * правой части (только нагрузки). Балка на двух опорах: момент — от левой части (нагрузки и реакции).
 */
function planeMoment(loads, reactions, type, x) {
  let m = 0.0;
  if (type === 'cantilever') {
    for (const [at, f] of loads) if (at > x + TOL) m += f * (at - x);
    return m;
  }
  for (const [at, f] of loads) if (at <= x + TOL) m += f * (x - at);
  for (const [at, r] of reactions) if (at <= x + TOL) m += r * (x - at);
  return m;
}

/** σэкв по Мизесу; W — осевой момент сопротивления круглого сечения. */
function equivalentStress(moment, torque, d) {
  const w = (Math.PI * d ** 3) / 32.0;
  if (w <= 0.0) return 0.0;
  return Math.sqrt((moment / w) ** 2 + 3.0 * (torque / (2.0 * w)) ** 2);
}

/** Характерные сечения: торцы, границы ступеней, опоры, точки нагрузок. */
function shaftStations(segments, supports, fy, fz, torque, total) {
  const points = [0.0, total];
  for (const s of segments) {
    points.push(s.a);
    points.push(s.b);
  }
  for (const p of supports) points.push(p);
  for (const [at] of fy) points.push(at);
  for (const [at] of fz) points.push(at);
  for (const [at] of torque) points.push(at);

  points.sort((a, b) => a - b);
  const out = [];
  for (const p of points) {
    const v = Math.max(0.0, Math.min(total, p));
    if (out.length === 0 || Math.abs(v - out[out.length - 1]) > TOL) out.push(v);
  }
  return out;
}

/** Диаметры ступеней, содержащих сечение x (на границе ступеней их два). */
function diametersAt(segments, x) {
  const out = [];
  for (const s of segments) {
    if (x >= s.a - TOL && x <= s.b + TOL) out.push(s.d);
  }
  return out;
}

/** Диаметр ступени, содержащей сечение x (середина стержня всегда внутри одной ступени). */
function diameterContaining(segments, x) {
  for (const s of segments) {
    if (x >= s.a - TOL && x <= s.b + TOL) return s.d;
  }
  return 0.0;
}

/** Индекс характерного сечения, совпадающего с положением x (до допуска); нет — null. */
function stationIndex(stations, x) {
  let best = null;
  let closest = Infinity;
  stations.forEach((v, k) => {
    const d = Math.abs(v - x);
    if (d < closest) {
      closest = d;
      best = k;
    }
  });
  return closest <= TOL * Math.max(1.0, Math.abs(x)) + TOL ? best : null;
}

/** Список реакций по контракту solver.shaft (у консоли добавляются моменты защемления). */
function shaftReactionList(type, ry, rz, clampMz, clampMy) {
  const list = [];
  ry.forEach(([at, r], i) => {
    const entry = { at: clean(at), Fy: clean(r), Fz: clean(rz[i][1]) };
    if (type === 'cantilever') {
      entry.Mz = clean(clampMz);
      entry.My = clean(clampMy);
    }
    list.push(entry);
  });
  return list;
}

/** Сумма плоских сил (как PHP sum()). */
function sumLoads(loads) {
  let s = 0.0;
  for (const [, f] of loads) s += f;
  return s;
}

/**
 * Одна плоскость вала: узлы, стержни, закрепления и нагрузки уходят в `solveFrame`; ошибка — строкой.
 */
function solvePlane(nodes, elements, fixes, stations, transverse, couples) {
  const loads = [];
  for (const [at, f] of transverse) {
    const k = stationIndex(stations, at);
    if (k === null) return 'frame.load';
    loads.push({ node: k, fy: f });
  }
  for (const [at, m] of couples) {
    const k = stationIndex(stations, at);
    if (k === null) return 'frame.load';
    loads.push({ node: k, mz: m });
  }
  const answer = solveFrame({ nodes, elements, supports: fixes, loads });
  return answer.ok === true ? answer : 'frame.mechanism';
}

/**
 * Упругая линия вала общим балочным решателем метода перемещений (ai-engineer/15, §3.2): узлы — все
 * характерные сечения `stations`, стержни — между ними с `I = π·d⁴/64` и `A = π·d²/4` своей ступени;
 * опоры шарнирные (ux, uy), консоль защемлена левым торцом (ux, uy, rz). Решаются две плоскости:
 * xy (силы Fy, моменты Mz) и xz (силы Fz, моменты My). Возвращает реакции, моменты в узлах и
 * перемещения/углы; ошибка — строкой.
 */
function frameFlexure(segments, stations, supports, fy, fz, mzCouples, myCouples, type, E) {
  const count = stations.length;
  const nodes = stations.map((x) => [x, 0.0]);

  const elements = [];
  for (let k = 0; k + 1 < count; k++) {
    const d = diameterContaining(segments, 0.5 * (stations[k] + stations[k + 1]));
    if (d <= 0.0) return 'frame.section';
    elements.push({ i: k, j: k + 1, E, A: (Math.PI * d * d) / 4.0, I: (Math.PI * d ** 4) / 64.0 });
  }
  if (elements.length === 0) return 'frame.section';

  const fixes = [];
  if (type === 'cantilever') {
    fixes.push({ node: 0, fix: ['ux', 'uy', 'rz'] });
  } else {
    for (const at of supports) {
      const k = stationIndex(stations, at);
      if (k === null) return 'frame.support';
      fixes.push({ node: k, fix: ['ux', 'uy'] });
    }
  }

  const xy = solvePlane(nodes, elements, fixes, stations, fy, mzCouples);
  if (typeof xy === 'string') return xy;
  const xz = solvePlane(nodes, elements, fixes, stations, fz, myCouples);
  if (typeof xz === 'string') return xz;

  const ry = [];
  const rz = [];
  for (const at of supports) {
    const k = stationIndex(stations, at);
    ry.push([at, xy.reactions[k][1]]);
    rz.push([at, xz.reactions[k][1]]);
  }

  const mz = new Array(count).fill(0.0);
  const my = new Array(count).fill(0.0);
  xy.forces.forEach((force, e) => {
    mz[elements[e].i] = force.M[0];
    mz[elements[e].j] = force.M[2];
  });
  xz.forces.forEach((force, e) => {
    my[elements[e].i] = force.M[0];
    my[elements[e].j] = force.M[2];
  });

  const uy = new Array(count).fill(0.0);
  const uz = new Array(count).fill(0.0);
  const thetaY = new Array(count).fill(0.0);
  const thetaZ = new Array(count).fill(0.0);
  for (let k = 0; k < count; k++) {
    uy[k] = xy.displacements[k][1];
    thetaZ[k] = xy.displacements[k][2];
    uz[k] = xz.displacements[k][1];
    // В плоскости xz положительный прогиб +u_z даёт отрицательный поворот вокруг +y (правый винт).
    thetaY[k] = -xz.displacements[k][2];
  }

  return { ok: true, ry, rz, mz, my, uy, uz, theta_y: thetaY, theta_z: thetaZ };
}

/** Элемент проверки предельного состояния — тот же вид, что и у `RitaFrameSolver`. */
function checkItem(id, kind, target, have, limit, safety, required, passed, standard, formula, extra = {}) {
  return Object.assign({
    id,
    kind,
    target_ref: target,
    have: clean(have),
    limit: clean(limit),
    safety_factor: safety === null ? null : clean(safety),
    required_safety: clean(required),
    passed,
    governing_vars: [],
    standard,
    formula_tex: formula,
  }, extra);
}

/** Проверки упругой линии по пределам сцены: `misalignment_limit` (рад) и `deflection_limit` (мм). */
function deformationChecks(scene, misalignment, deflections) {
  const checks = [];
  const limitMis = numField(scene, 'misalignment_limit', 0.0);
  if (limitMis > 0.0) {
    misalignment.forEach((m, i) => {
      checks.push(checkItem(`support_${i}_misalignment`, 'misalignment', `support.${i}`,
        m.theta, limitMis, m.theta > 0.0 ? limitMis / m.theta : null, 1.0, m.theta <= limitMis,
        'shaft.misalignment', '\\theta \\le [\\theta]', { at: m.at }));
    });
  }
  const limitDef = numField(scene, 'deflection_limit', 0.0);
  if (limitDef > 0.0) {
    deflections.forEach((d, i) => {
      checks.push(checkItem(`wheel_${i}_deflection`, 'deflection', `wheel.${i}`,
        d.deflection, limitDef, d.deflection > 0.0 ? limitDef / d.deflection : null, 1.0,
        d.deflection <= limitDef, 'shaft.deflection', 'y \\le [y]', { at: d.at }));
    });
  }
  return checks;
}

/**
 * Прогибы под венцами и углы перекоса в опорах из решения метода перемещений; при заданных пределах
 * сцены — проверки. Пусто, если упругого решения нет.
 */
function flexureReport(scene, frame, stations, supports, wheelsReport) {
  if (frame === null) return {};

  const misalignment = [];
  for (const at of supports) {
    const k = stationIndex(stations, at);
    if (k === null) continue;
    const ty = frame.theta_y[k];
    const tz = frame.theta_z[k];
    misalignment.push({
      at: clean(at), theta_y: clean(ty), theta_z: clean(tz), theta: clean(Math.hypot(ty, tz)),
    });
  }

  const deflections = [];
  for (const wheel of wheelsReport) {
    const at = wheel.at;
    const k = stationIndex(stations, at);
    if (k === null) continue;
    const uy = frame.uy[k];
    const uz = frame.uz[k];
    deflections.push({ at: clean(at), uy: clean(uy), uz: clean(uz), deflection: clean(Math.hypot(uy, uz)) });
  }

  const out = {};
  if (misalignment.length > 0) out.misalignment = misalignment;
  if (deflections.length > 0) out.deflections = deflections;
  const checks = deformationChecks(scene, misalignment, deflections);
  if (checks.length > 0) out.checks = checks;
  return out;
}

function runShaft(scene) {
  const segments = shaftSegments(field(scene, 'steps', []));
  if (typeof segments === 'string') return shaftFail(segments);
  const total = segments[segments.length - 1].b;

  const material = field(scene, 'material', {});
  const E = numField(material, 'E', 0.0);
  const yieldStress = numField(material, 'yield', 0.0);
  if (E <= 0.0) return shaftFail('material.E');
  if (yieldStress <= 0.0) return shaftFail('material.yield');

  const loaded = shaftLoads(field(scene, 'loads', []), total);
  if (typeof loaded === 'string') return shaftFail(loaded);
  const [fy, fz, torque] = loaded;

  const wheels = shaftWheels(field(scene, 'wheels', []), total);
  if (typeof wheels === 'string') return shaftFail(wheels);
  for (const [at, wy, wz] of wheels.forces) {
    if (wy !== 0.0) fy.push([at, wy]);
    if (wz !== 0.0) fz.push([at, wz]);
  }
  for (const [at, t] of wheels.torques) torque.push([at, t]);

  const supports = shaftSupports(field(scene, 'supports', []), total);
  if (typeof supports === 'string') return shaftFail(supports);

  const type = shaftType(supports, total);
  if (type !== 'cantilever' && type !== 'simply' && type !== 'multi') return shaftFail(type);

  // Момент от осевой силы входит в эпюру по-разному: у балки на двух опорах он складывается с моментом
  // сил слева, у консоли — справа; плоскость Mz накапливается прямым знаком, плоскость My — обратным.
  const sign = type === 'cantilever' ? -1.0 : 1.0;
  const mzCouples = [];
  const myCouples = [];
  for (const [at, cy, cz] of wheels.couples) {
    mzCouples.push([at, -sign * cz]);
    myCouples.push([at, sign * cy]);
  }

  const stations = shaftStations(segments, supports, fy, fz, torque, total);

  // Упругая линия и, для многоопорного вала, реакции с эпюрами: общий балочный решатель метода
  // перемещений по ступеням (I = π·d⁴/64), две плоскости. Консоль — защемление левого торца.
  let frame = frameFlexure(segments, stations, supports, fy, fz, mzCouples, myCouples, type, E);
  const multi = type === 'multi';
  if (typeof frame === 'string') {
    if (multi) return shaftFail(frame);
    frame = null;
  }

  let ry;
  let rz;
  let clampMz = 0.0;
  let clampMy = 0.0;
  if (multi) {
    ry = frame.ry;
    rz = frame.rz;
  } else if (type === 'cantilever') {
    ry = [[0.0, -sumLoads(fy)]];
    rz = [[0.0, -sumLoads(fz)]];
    for (const [at, f] of fy) clampMz -= f * at;
    for (const [, m] of mzCouples) clampMz -= m;
    for (const [at, f] of fz) clampMy -= f * at;
    for (const [, m] of myCouples) clampMy -= m;
  } else {
    const [s0, s1] = supports;
    ry = simpleReactions(fy, mzCouples, s0, s1);
    rz = simpleReactions(fz, myCouples, s0, s1);
  }

  const torqueAt = (x) => {
    let t = 0.0;
    for (const [at, v] of torque) if (at <= x + TOL) t += v;
    return t;
  };

  let maxStress = 0.0;
  let critical = null;
  const diagrams = { stations, Mz: [], My: [], T: [] };

  for (let k = 0; k < stations.length; k++) {
    const x = stations[k];
    let mz;
    let my;
    if (multi) {
      mz = frame.mz[k];
      my = frame.my[k];
    } else {
      mz = planeMoment(fy, ry, type, x) + coupleMoment(mzCouples, type, x);
      my = planeMoment(fz, rz, type, x) + coupleMoment(myCouples, type, x);
    }
    const t = torqueAt(x);
    diagrams.Mz.push(clean(mz));
    diagrams.My.push(clean(my));
    diagrams.T.push(clean(t));

    for (const d of diametersAt(segments, x)) {
      const sigma = equivalentStress(Math.hypot(mz, my), t, d);
      if (sigma > maxStress + 1e-12) {
        maxStress = sigma;
        critical = x;
      }
    }
  }

  const answer = {
    ok: true,
    reactions: shaftReactionList(type, ry, rz, clampMz, clampMy),
    max_stress: clean(maxStress),
    safety: maxStress > 0.0 ? clean(yieldStress / maxStress) : null,
    critical_section: critical === null ? null : clean(critical),
    diagrams,
    error: null,
  };
  if (wheels.report.length > 0) answer.wheels = wheels.report;
  Object.assign(answer, flexureReport(scene, frame, stations, supports, wheels.report));
  return answer;
}

/**
 * Расчёт ступенчатого вала: изгиб в двух плоскостях, кручение, σэкв по Мизесу и запас по текучести;
 * многоопорный вал методом перемещений, упругая линия с прогибами и углами перекоса.
 * @param {{steps:Array,supports?:Array,loads?:Array,wheels?:Array,material:Object,
 *          misalignment_limit?:number,deflection_limit?:number}} scene (мм, Н, МПа)
 * @returns {{ok:boolean,reactions:Array,max_stress:number,safety:(null|number),critical_section:(null|number),
 *           diagrams:Object,wheels?:Array,deflections?:Array,misalignment?:Array,checks?:Array,error:(null|string)}}
 */
export function solveShaft(scene) {
  try {
    return runShaft(scene);
  } catch (e) {
    const message = e && e.message ? e.message : String(e);
    return shaftFail('calculation: ' + message);
  }
}

// ---------------------------------------------------------------------------------------------
// Подшипник качения (RitaBearing)
// ---------------------------------------------------------------------------------------------

const BEARING_KINDS = { ball: 3.0, roller: 10.0 / 3.0 };

function bearingFail(error) {
  return { ok: false, p: null, l10: null, l10h: null, adjusted: null, error };
}

/**
 * Номинальная долговечность подшипника: L10 = (C/P)^p млн оборотов, L10h в часах, поправка a1·a23.
 * @param {{C:number,P:number,n:number,kind?:string,a1?:number,a23?:number}} input C, P в Н, n в об/мин
 */
export function solveBearing(input) {
  try {
    const c = numField(input, 'C', 0.0);
    const p = numField(input, 'P', 0.0);
    const n = numField(input, 'n', 0.0);
    const kind = String(field(input, 'kind', 'ball'));

    if (c <= 0.0) return bearingFail('C');
    if (p <= 0.0) return bearingFail('P');
    if (n <= 0.0) return bearingFail('n');
    if (!Object.prototype.hasOwnProperty.call(BEARING_KINDS, kind)) return bearingFail('kind');

    const a1 = numField(input, 'a1', 1.0);
    const a23 = numField(input, 'a23', 1.0);
    if (a1 <= 0.0) return bearingFail('a1');
    if (a23 <= 0.0) return bearingFail('a23');

    const exponent = BEARING_KINDS[kind];
    const l10 = (c / p) ** exponent;
    const l10h = (1e6 * l10) / (60.0 * n);
    const adjusted = a1 * a23 * l10;

    return { ok: true, p: exponent, l10, l10h, adjusted, error: null };
  } catch (e) {
    return bearingFail('calculation');
  }
}

// ---------------------------------------------------------------------------------------------
// Шпоночное соединение (RitaKeyJoint)
// ---------------------------------------------------------------------------------------------

function keyFail(error) {
  return {
    ok: false,
    force: null,
    bearing_stress: null,
    shear_stress: null,
    safety: null,
    governing: null,
    error,
  };
}

/**
 * Призматическая шпонка: F = 2T/d, смятие Aсм = (h/2)·l, срез Aср = b·l, наименьший запас.
 * @param {{d:number,b:number,h:number,l:number,T:number,limits:{bearing:number,shear:number}}} k
 */
export function solveKeyJoint(k) {
  try {
    const diameter = numField(k, 'd', 0.0);
    const width = numField(k, 'b', 0.0);
    const height = numField(k, 'h', 0.0);
    const length = numField(k, 'l', 0.0);
    const torque = numField(k, 'T', 0.0);
    const limits = field(k, 'limits', {});

    if (diameter <= 0.0) return keyFail('d');
    if (width <= 0.0) return keyFail('b');
    if (height <= 0.0) return keyFail('h');
    if (length <= 0.0) return keyFail('l');
    if (torque <= 0.0) return keyFail('T');
    if (height >= diameter) return keyFail('height');

    const bearingLimit = numField(limits, 'bearing', 0.0);
    const shearLimit = numField(limits, 'shear', 0.0);
    if (bearingLimit <= 0.0) return keyFail('limit');
    if (shearLimit <= 0.0) return keyFail('limit');

    const force = (2.0 * torque) / diameter;
    const bearingArea = (height / 2.0) * length;
    const shearArea = width * length;
    if (bearingArea <= 0.0 || shearArea <= 0.0) return keyFail('calculation');

    const bearingStress = force / bearingArea;
    const shearStress = force / shearArea;
    const safety = {
      bearing: bearingLimit / bearingStress,
      shear: shearLimit / shearStress,
    };

    let governing = null;
    let least = null;
    for (const name of ['bearing', 'shear']) {
      if (least === null || safety[name] < least) {
        least = safety[name];
        governing = name;
      }
    }

    return {
      ok: true,
      force,
      bearing_stress: bearingStress,
      shear_stress: shearStress,
      safety: least,
      governing,
      error: null,
    };
  } catch (e) {
    return keyFail('calculation');
  }
}

// ---------------------------------------------------------------------------------------------
// Болтовое соединение (RitaBoltJoint)
// ---------------------------------------------------------------------------------------------

const BOLT_KINDS = ['shear', 'tension'];

function boltFail(error) {
  return {
    ok: false,
    shear_stress: null,
    bearing_stress: null,
    tension_stress: null,
    safety: null,
    governing: null,
    error,
  };
}

/**
 * Болтовое соединение: срез, смятие и растяжение по заданным пределам.
 * @param {{d:number,area:number,planes:(1|2),t:number,F:number,kind:string,limits:Object,count?:number}} j
 */
export function solveBoltJoint(j) {
  try {
    const diameter = numField(j, 'd', 0.0);
    const area = numField(j, 'area', 0.0);
    const planes = toInt(field(j, 'planes', 0));
    const thickness = numField(j, 't', 0.0);
    const force = numField(j, 'F', 0.0);
    const kind = String(field(j, 'kind', ''));
    const count = toInt(field(j, 'count', 1));
    const limits = field(j, 'limits', {});

    if (diameter <= 0.0) return boltFail('d');
    if (area <= 0.0) return boltFail('area');
    if (thickness <= 0.0) return boltFail('t');
    if (count <= 0) return boltFail('count');
    if (planes !== 1 && planes !== 2) return boltFail('planes');
    if (!BOLT_KINDS.includes(kind)) return boltFail('kind');
    if (force <= 0.0) return boltFail('F');

    let shearStress = null;
    let bearingStress = null;
    let tensionStress = null;
    const safety = {};

    if (kind === 'shear') {
      const shearLimit = numField(limits, 'shear', 0.0);
      const bearingLimit = numField(limits, 'bearing', 0.0);
      if (shearLimit <= 0.0) return boltFail('limit');
      if (bearingLimit <= 0.0) return boltFail('limit');

      shearStress = force / (area * planes * count);
      bearingStress = force / (diameter * thickness * count);
      safety.shear = shearLimit / shearStress;
      safety.bearing = bearingLimit / bearingStress;
    } else {
      const tensionLimit = numField(limits, 'tension', 0.0);
      if (tensionLimit <= 0.0) return boltFail('limit');

      tensionStress = force / (area * count);
      safety.tension = tensionLimit / tensionStress;
    }

    let governing = null;
    let least = null;
    for (const name of Object.keys(safety)) {
      if (least === null || safety[name] < least) {
        least = safety[name];
        governing = name;
      }
    }

    return {
      ok: true,
      shear_stress: shearStress,
      bearing_stress: bearingStress,
      tension_stress: tensionStress,
      safety: least,
      governing,
      error: null,
    };
  } catch (e) {
    return boltFail('calculation');
  }
}

// ---------------------------------------------------------------------------------------------
// Сварной угловой шов (RitaWeldJoint)
// ---------------------------------------------------------------------------------------------

const WELD_THROAT_RATIO = 0.7;

function weldFail(error) {
  return {
    ok: false,
    throat: null,
    shear_stress: null,
    bending_stress: null,
    total_stress: null,
    safety: null,
    error,
  };
}

/**
 * Угловой шов: рабочая толщина throat = 0,7·катет, срез силой и изгиб моментом в плоскости шва.
 * @param {{leg:number,length:number,F?:number,M?:number,planes:(1|2),limits:Object,count?:number}} j
 */
export function solveWeldJoint(j) {
  try {
    const leg = numField(j, 'leg', 0.0);
    const length = numField(j, 'length', 0.0);
    const force = numField(j, 'F', 0.0);
    const moment = numField(j, 'M', 0.0);
    const planes = toInt(field(j, 'planes', 0));
    const count = toInt(field(j, 'count', 1));
    const limits = field(j, 'limits', {});

    if (leg <= 0.0) return weldFail('leg');
    if (length <= 0.0) return weldFail('length');
    if (count <= 0) return weldFail('count');
    if (planes !== 1 && planes !== 2) return weldFail('planes');
    if (force < 0.0 || moment < 0.0) return weldFail('load');
    if (force === 0.0 && moment === 0.0) return weldFail('load');

    const shearLimit = numField(limits, 'shear', 0.0);
    if (shearLimit <= 0.0) return weldFail('limit');

    const throat = WELD_THROAT_RATIO * leg;
    const section = throat * length * planes * count;

    const shearStress = force / section;
    let bendingStress = 0.0;
    if (moment > 0.0) {
      const sectionModulus = (throat * length * length * planes * count) / 6.0;
      bendingStress = moment / sectionModulus;
    }

    const totalStress = Math.sqrt(shearStress * shearStress + bendingStress * bendingStress);

    return {
      ok: true,
      throat,
      shear_stress: shearStress,
      bending_stress: bendingStress,
      total_stress: totalStress,
      safety: shearLimit / totalStress,
      error: null,
    };
  } catch (e) {
    return weldFail('calculation');
  }
}

// ---------------------------------------------------------------------------------------------
// Маршрутизация по виду и классы-зеркала PHP
// ---------------------------------------------------------------------------------------------

/** Виды решателей зеркала: ключ — имя группы в стенде и PHP-класс. */
export const SHAFT_JOINT_KINDS = Object.freeze(['shaft', 'bearing', 'key', 'bolt', 'weld']);

/**
 * Один вход в любой из пяти решателей по виду (для стенда сверки и общего клиента).
 * @param {string} kind 'shaft' | 'bearing' | 'key' | 'bolt' | 'weld'
 * @param {Object} input сцена/вход соответствующего решателя
 * @returns {Object|null}
 */
export function solveByKind(kind, input) {
  switch (kind) {
    case 'shaft': return solveShaft(input);
    case 'bearing': return solveBearing(input);
    case 'key': return solveKeyJoint(input);
    case 'bolt': return solveBoltJoint(input);
    case 'weld': return solveWeldJoint(input);
    default: return null;
  }
}

/** Класс-зеркало PHP RitaShaftSolver: та же точка входа solve(scene). */
export class RitaShaftSolver {
  solve(scene) {
    return solveShaft(scene);
  }
}

/** Класс-зеркало PHP RitaBearing. */
export class RitaBearing {
  solve(input) {
    return solveBearing(input);
  }
}

/** Класс-зеркало PHP RitaKeyJoint. */
export class RitaKeyJoint {
  solve(input) {
    return solveKeyJoint(input);
  }
}

/** Класс-зеркало PHP RitaBoltJoint. */
export class RitaBoltJoint {
  solve(input) {
    return solveBoltJoint(input);
  }
}

/** Класс-зеркало PHP RitaWeldJoint. */
export class RitaWeldJoint {
  solve(input) {
    return solveWeldJoint(input);
  }
}

export default { solveShaft, solveBearing, solveKeyJoint, solveBoltJoint, solveWeldJoint, solveByKind };
