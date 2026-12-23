/** Проверяемые предварительные инженерные оценки и многокритериальная граница вариантов Риты. */
import { FEA_MATERIALS } from '../../src/fea/materials.js';

const r3 = (x) => Math.round(x * 1000) / 1000;

/** Аналитическая балка на двух опорах с центральной сосредоточенной силой; мм, Н, МПа (Н/мм²). */
export function simplySupportedBeam({ spanMm, widthMm, heightMm, loadN, material = FEA_MATERIALS.steel3, safetyFactor = 2, deflectionRatio = 250 }) {
  const L = Number(spanMm), b = Number(widthMm), h = Number(heightMm), P = Number(loadN), E = Number(material?.E), yieldMPa = Number(material?.yield);
  if (![L, b, h, P, E, yieldMPa, safetyFactor, deflectionRatio].every(Number.isFinite) || !(L > 0 && b > 0 && h > 0 && P >= 0 && E > 0 && yieldMPa > 0 && safetyFactor > 0 && deflectionRatio > 0)) {
    throw new Error('Для расчёта балки нужны положительные пролёт, сечение, свойства материала и коэффициенты.');
  }
  const I = b * h ** 3 / 12;
  const moment = P * L / 4;
  const stress = moment * (h / 2) / I;
  const deflection = P * L ** 3 / (48 * E * I);
  const allowableStress = yieldMPa / safetyFactor;
  const allowableDeflection = L / deflectionRatio;
  const stressRatio = stress / allowableStress, deflectionRatioActual = deflection / allowableDeflection;
  return {
    model: 'simply-supported-centre-point-load', material: material.label ?? 'material',
    spanMm: r3(L), widthMm: r3(b), heightMm: r3(h), loadN: r3(P), secondMomentMm4: r3(I),
    maxMomentNmm: r3(moment), stressMPa: r3(stress), allowableStressMPa: r3(allowableStress), safetyFactorActual: stress > 0 ? r3(yieldMPa / stress) : null,
    deflectionMm: r3(deflection), allowableDeflectionMm: r3(allowableDeflection), stressRatio: r3(stressRatio), deflectionRatio: r3(deflectionRatioActual),
    passesStress: stressRatio <= 1, passesDeflection: deflectionRatioActual <= 1, feasible: stressRatio <= 1 && deflectionRatioActual <= 1,
    assumptions: ['прямоугольное сечение работает по всей ширине', 'шарнирное опирание с двух сторон', 'сила приложена в середине пролёта', `запас текучести ≥ ${safetyFactor}`, `прогиб ≤ L/${deflectionRatio}`],
  };
}

function validate(values, message) {
  if (!values.every((x) => Number.isFinite(Number(x)) && Number(x) > 0)) throw new Error(message);
}

/** Консоль с силой на свободном конце, мм, Н, МПа. Считается упругий малый прогиб. */
export function cantileverBeam({ lengthMm, widthMm, heightMm, loadN, material = FEA_MATERIALS.steel3, safetyFactor = 2, deflectionRatio = 180 }) {
  const L = Number(lengthMm), b = Number(widthMm), h = Number(heightMm), P = Number(loadN), E = Number(material?.E), y = Number(material?.yield);
  validate([L, b, h, P, E, y, safetyFactor, deflectionRatio], 'Для консоли нужны положительные размеры, нагрузка и свойства материала.');
  const I = b * h ** 3 / 12, moment = P * L, stress = moment * h / (2 * I), deflection = P * L ** 3 / (3 * E * I);
  const allowableStress = y / safetyFactor, allowableDeflection = L / deflectionRatio;
  return { model: 'cantilever-end-load', material: material.label ?? 'material', lengthMm: r3(L), widthMm: r3(b), heightMm: r3(h), loadN: r3(P), secondMomentMm4: r3(I), maxMomentNmm: r3(moment), stressMPa: r3(stress), allowableStressMPa: r3(allowableStress), deflectionMm: r3(deflection), allowableDeflectionMm: r3(allowableDeflection), stressRatio: r3(stress / allowableStress), deflectionRatio: r3(deflection / allowableDeflection), passesStress: stress <= allowableStress, passesDeflection: deflection <= allowableDeflection, feasible: stress <= allowableStress && deflection <= allowableDeflection, assumptions: ['заделка идеальна', 'сила приложена на свободном конце', 'сечение постоянно', `запас текучести ≥ ${safetyFactor}`, `прогиб ≤ L/${deflectionRatio}`] };
}

/** Растяжение или сжатие сплошного стержня. */
export function axialMember({ lengthMm, areaMm2, loadN, material = FEA_MATERIALS.steel3, safetyFactor = 2 }) {
  const L = Number(lengthMm), A = Number(areaMm2), P = Number(loadN), E = Number(material?.E), y = Number(material?.yield);
  validate([L, A, P, E, y, safetyFactor], 'Для стержня нужны положительные длина, площадь, нагрузка и свойства материала.');
  const stress = P / A, strain = stress / E, elongation = strain * L, allowable = y / safetyFactor;
  return { model: 'axial-member', material: material.label ?? 'material', lengthMm: r3(L), areaMm2: r3(A), loadN: r3(P), stressMPa: r3(stress), strain: r3(strain), elongationMm: r3(elongation), allowableStressMPa: r3(allowable), stressRatio: r3(stress / allowable), passesStress: stress <= allowable, feasible: stress <= allowable, assumptions: ['осевая сила распределена по площади', 'нет местной потери устойчивости', `запас текучести ≥ ${safetyFactor}`] };
}

/** Срез одного или нескольких болтов без учёта смятия и резьбовой части. */
export function boltShear({ diameterMm, count = 1, loadN, allowableShearMPa = 0, material = FEA_MATERIALS.steel3, safetyFactor = 2, planes = 1 }) {
  const d = Number(diameterMm), n = Number(count), P = Number(loadN), z = Number(planes), y = Number(material?.yield);
  validate([d, n, P, z, y, safetyFactor], 'Для среза болта нужны диаметр, количество, нагрузка и материал.');
  if (!Number.isInteger(n) || n < 1) throw new Error('Число болтов должно быть целым и положительным.');
  if (!Number.isInteger(z) || z < 1) throw new Error('Число плоскостей среза должно быть целым и положительным.');
  const area = n * z * Math.PI * d ** 2 / 4, limit = Number(allowableShearMPa) > 0 ? Number(allowableShearMPa) : y / (Math.sqrt(3) * safetyFactor), stress = P / area;
  return { model: 'bolt-single-or-double-shear', material: material.label ?? 'material', diameterMm: r3(d), count: n, planes: z, loadN: r3(P), shearAreaMm2: r3(area), shearStressMPa: r3(stress), allowableShearMPa: r3(limit), stressRatio: r3(stress / limit), feasible: stress <= limit, assumptions: ['нагрузка делится поровну между болтами', `${z} плоскость(и) среза`, 'смятие отверстия и растяжение болта не проверяются'] };
}

/** Устойчивость стойки по Эйлеру, критическая сила и запас. */
export function eulerColumn({ lengthMm, areaMm2, secondMomentMm4, loadN, material = FEA_MATERIALS.steel3, endFactor = 1, safetyFactor = 2 }) {
  const L = Number(lengthMm), A = Number(areaMm2), I = Number(secondMomentMm4), P = Number(loadN), E = Number(material?.E);
  validate([L, A, I, P, E, endFactor, safetyFactor], 'Для устойчивости нужны длина, площадь, момент инерции, нагрузка и материал.');
  const critical = Math.PI ** 2 * E * I / (endFactor * L) ** 2, allowable = critical / safetyFactor;
  return { model: 'euler-column', material: material.label ?? 'material', lengthMm: r3(L), areaMm2: r3(A), secondMomentMm4: r3(I), loadN: r3(P), criticalLoadN: r3(critical), allowableLoadN: r3(allowable), loadRatio: r3(P / allowable), feasible: P <= allowable, assumptions: ['упругий прямой стержень', 'потеря устойчивости по слабой оси', `коэффициент длины ${endFactor}`, `запас по критической силе ≥ ${safetyFactor}`, 'местная потеря стенки не проверяется'] };
}

/** Масса призматической детали из габаритов в мм и плотности в кг/м³. */
export function prismMass({ lengthMm, widthMm, heightMm, material = FEA_MATERIALS.steel3 }) {
  const l = Number(lengthMm), w = Number(widthMm), h = Number(heightMm), rho = Number(material?.rho);
  validate([l, w, h, rho], 'Для массы нужны положительные габариты и плотность материала.');
  const v = l * w * h;
  return { volumeMm3: r3(v), massKg: r3(v * rho / 1e9), material: material.label ?? 'material', assumptions: ['сплошной прямоугольный объём', 'плотность постоянна'] };
}

function firstPassing(start, end, step, calculate, field) {
  const s = Number(start), e = Number(end), st = Number(step);
  if (![s, e, st].every(Number.isFinite)) throw new Error('Пределы перебора и шаг должны быть конечными числами.');
  if (!(st > 0)) throw new Error('Шаг перебора должен быть больше нуля.');
  if (s > e) throw new Error('Нижний предел перебора не может быть больше верхнего.');
  const iterations = Math.ceil((e - s) / st) + 1;
  if (!Number.isFinite(iterations) || iterations <= 0 || iterations > 1e6) throw new Error('Перебор слишком мал или слишком велик.');
  for (let i = 0, x = s; i <= iterations; i++, x = s + i * st) {
    const result = calculate(x);
    if (result.feasible) return { [field]: r3(x), ...result };
  }
  return { [field]: null, feasible: false, reason: `в диапазоне ${s}…${e} расчёт не проходит` };
}

/** Минимальная толщина прямоугольной балки на двух опорах перебором с заданным шагом. */
export function minimumBeamThickness({ spanMm, widthMm, loadN, material = FEA_MATERIALS.steel3, safetyFactor = 2, deflectionRatio = 250, minMm = 1, maxMm = 500, stepMm = 1 }) {
  return firstPassing(minMm, maxMm, stepMm, (heightMm) => simplySupportedBeam({ spanMm, widthMm, heightMm, loadN, material, safetyFactor, deflectionRatio }), 'thicknessMm');
}

/** Минимальная высота сечения консоли при заданной ширине. */
export function minimumCantileverThickness({ lengthMm, widthMm, loadN, material = FEA_MATERIALS.steel3, safetyFactor = 2, deflectionRatio = 180, minMm = 1, maxMm = 500, stepMm = 1 }) {
  return firstPassing(minMm, maxMm, stepMm, (heightMm) => cantileverBeam({ lengthMm, widthMm, heightMm, loadN, material, safetyFactor, deflectionRatio }), 'thicknessMm');
}

/** Минимальный диаметр круглого растянутого/сжатого стержня. */
export function minimumRodDiameter({ loadN, material = FEA_MATERIALS.steel3, safetyFactor = 2, minMm = 1, maxMm = 500, stepMm = 0.5 }) {
  return firstPassing(minMm, maxMm, stepMm, (diameterMm) => axialMember({ lengthMm: 1, areaMm2: Math.PI * diameterMm ** 2 / 4, loadN, material, safetyFactor }), 'diameterMm');
}

/** Минимальное число болтов заданного диаметра на срез. */
export function minimumBoltCount({ diameterMm, loadN, material = FEA_MATERIALS.steel3, safetyFactor = 2, planes = 1, minCount = 1, maxCount = 100 }) {
  return firstPassing(minCount, maxCount, 1, (count) => boltShear({ diameterMm, count, loadN, material, safetyFactor, planes }), 'count');
}

/** Минимальный диаметр круглой стойки по Эйлеру, если оба конца заданы коэффициентом endFactor. */
export function minimumColumnDiameter({ lengthMm, loadN, material = FEA_MATERIALS.steel3, endFactor = 1, safetyFactor = 2, minMm = 1, maxMm = 500, stepMm = 0.5 }) {
  return firstPassing(minMm, maxMm, stepMm, (diameterMm) => eulerColumn({ lengthMm, areaMm2: Math.PI * diameterMm ** 2 / 4, secondMomentMm4: Math.PI * diameterMm ** 4 / 64, loadN, material, endFactor, safetyFactor }), 'diameterMm');
}

/** Нагрузка и материал из явной формулировки; незаданные свойства не подменяются молчаливой догадкой. */
export function assessProductLoad(text, product) {
  const q = String(text ?? '');
  const load = q.match(/(?:нагрузк\w*|груз\w*|держ\w*|выдерж\w*)[^\d]{0,32}(\d+(?:[.,]\d+)?)\s*(?:кг|kg)(?![a-zа-я])/i);
  if (!load) return null;
  const loadKg = Number(load[1].replace(',', '.'));
  if (!(loadKg > 0)) return { status: 'invalid-load', loadKg, note: 'заданная нагрузка должна быть больше нуля' };
  const isBench = ['стол', 'верстак', 'сварочный стол'].includes(product?.name) || product?.chain?.includes('стол');
  if (!isBench) return { status: 'unsupported-product', loadKg, note: 'для этого изделия пока нет подходящей расчётной схемы' };
  const material = /алюмин/i.test(q) ? FEA_MATERIALS.aluminum : /сталь|металл|сварочн/i.test(q) ? FEA_MATERIALS.steel3 : null;
  if (!material) return { status: 'needs-material', loadKg, note: 'укажите материал столешницы, чтобы оценить прочность' };
  const p = product.params ?? {}, span = Number(p.L) - 2 * Number(p.i ?? 0) - 2 * Number(p.s ?? 0);
  if (!(span > 0 && p.W > 0 && p.t > 0)) return { status: 'unsupported-geometry', loadKg, note: 'не удалось определить пролёт и сечение столешницы' };
  const beam = simplySupportedBeam({ spanMm: span, widthMm: p.W, heightMm: p.t, loadN: loadKg * 9.80665, material });
  return { status: beam.feasible ? 'pass' : 'fail', loadKg: r3(loadKg), ...beam,
    note: beam.feasible ? 'предварительная оценка проходит для заданной балочной схемы' : 'предварительная оценка не проходит по прочности или прогибу' };
}

/** Цели, которые можно ранжировать имеющимися метриками; стоимость отмечается как неподдержанная без прайса материала. */
export function goalsFromText(text) {
  const q = String(text ?? '').toLowerCase().replace(/ё/g, 'е');
  const mass = /легк|миним\w* масс|сниз\w* масс|меньш\w* масс/.test(q);
  const strength = /прочн|надеж|надёж|нагрузк|выдерж|запас проч/.test(q);
  const cost = /дешев|стоимост|бюджет|экономич/.test(q);
  return { mass, strength, cost, unsupported: cost ? ['стоимость без выбранных материалов, закупочных цен и технологии'] : [] };
}

/** Вектор целей; все поля минимизируются, feasibility — жёсткое первенство. */
export function objectivesOf(variant) {
  const metrics = variant?.metrics ?? {}, structure = metrics.structural;
  const out = { warnings: Number(variant?.warnings?.length ?? 0) };
  if (Number.isFinite(metrics.massKg)) out.massKg = Number(metrics.massKg);
  if (structure && (Number.isFinite(Number(structure.stressRatio)) || Number.isFinite(Number(structure.deflectionRatio)))) {
    out.stressRatio = Number(structure.stressRatio);
    out.deflectionRatio = Number(structure.deflectionRatio);
  }
  return out;
}

function dominates(a, b) {
  const rank = (x) => x.feasible === true ? 2 : x.feasible === false ? 0 : 1;
  if (rank(a) !== rank(b)) return rank(a) > rank(b);
  const keys = [...new Set([...Object.keys(a.objectives ?? {}), ...Object.keys(b.objectives ?? {})])]
    .filter((k) => Number.isFinite(a.objectives?.[k]) && Number.isFinite(b.objectives?.[k]));
  if (!keys.length) return false;
  let strict = false;
  for (const k of keys) {
    if (a.objectives[k] > b.objectives[k] + 1e-9) return false;
    if (a.objectives[k] < b.objectives[k] - 1e-9) strict = true;
  }
  return strict;
}

/** Недоминируемые варианты: сохраняет компромиссы масса / предупреждения / расчётная нагрузка. */
export function paretoFront(items = []) {
  return items.filter((x, i) => !items.some((y, j) => i !== j && dominates(y, x)));
}
