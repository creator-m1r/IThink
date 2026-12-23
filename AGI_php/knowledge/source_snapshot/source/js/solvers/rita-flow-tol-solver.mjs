/**
 * Клиентское зеркало инженерных решателей потоков/тепла и размерных цепей — общий код страницы
 * (сайт, приложение для компьютера, телефон). Один в один повторяет PHP-решатели мозга
 * (Rita/brain/competences/engineering/solvers): гидравлическая и тепловая сеть `RitaFlowThermalSolver`
 * и размерная цепь `RitaToleranceChain` (Rita/docs/84-ENG-SOLVERS.md, ai-engineer/04, 15). Единицы
 * строго СИ: м, м³/с, Па, К, Вт (размерная цепь — мм), как у PHP: ответ обязан совпадать до 1e-6
 * (ai-engineer/12, Эшелон B), поэтому порядок арифметики, ветвлений и линейной алгебры повторён точно.
 *
 * Гидравлика. Неизвестные — напоры свободных узлов и расходы ветвей; уравнения — неразрывность
 * `ΣQ_вых − ΣQ_вх − отбор = 0` и потеря напора ветви `H_i − H_j + H_насос − R·Q·|Q| = 0`
 * (`H_насос = H_0 − a·Q²`). `R` — Дарси — Вейсбах с местными потерями и шероховатостью из картины
 * мира (явное `R` сцены главнее); система линеаризуется аналитическим Якоби и решается QR по
 * отражениям Хаусхолдера, шаг дробится. Рабочая точка насоса, мощность и кавитационный запас
 * `NPSH_a = H_вс + (p_атм − p_пар)/(ρ·g) + v²/(2·g)`; тепло — противоточная эффективность
 * `ε(NTU, C_min/C_max)` и стенка `G = k·(F + η·F_рёбер)`, установившиеся температуры — решение
 * симметричной системы Холецким.
 *
 * Картина мира. Клиент базу не читает: числа норм (плотность, вязкость, давление пара, теплоёмкость,
 * запас NPSH, атмосфера, тяготение, местные потери, шероховатость) приходят вторым аргументом
 * `data` — тем же по строению, что собирает PHP `data()`; собрать его из снимка базы помогает
 * `buildFlowData(tables)`. Жидкость можно задать и явным блоком в сцене (плотность, вязкость,
 * теплоёмкость, давление пара) — тогда картина мира не нужна.
 *
 * Использование:
 *   import { solveFlow, solveTolerance, solveByKind, buildFlowData,
 *            RitaFlowThermalSolver, RitaToleranceChain } from './rita-flow-tol-solver.mjs';
 *   const answer = solveFlow(scene, buildFlowData(snapshot.tables));
 */

const TOL = 1e-9;
const INF = 1.0e30;
const SCALE = 1000000000;
const EPS = 1e-12;
const MODE_MIN_MAX = 'min_max';
const MODE_PROBABILISTIC = 'probabilistic';
const SCATTER = Object.freeze({ normal: 1.0, gauss: 1.0, uniform: 1.73, equal: 1.73, triangular: 1.22, triangle: 1.22 });
const RISK_DEFAULT = 3.0;
const CHAIN_MATE_KINDS = ['coincident', 'distance', 'offset', 'flush'];

// ---------------------------------------------------------------------------------------------
// Приведение значений как в PHP ((float), (int), (bool), (string), is_numeric, round)
// ---------------------------------------------------------------------------------------------

/** Значение поля: отсутствие и null — замена по умолчанию (как `?? default` в PHP). */
function field(obj, key, def) {
  if (obj === undefined || obj === null) return def;
  const v = obj[key];
  return v === undefined || v === null ? def : v;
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

/** Логическое как в PHP `(bool)`: строка «0» и пустая строка — ложь. */
function phpBool(value) {
  if (typeof value === 'boolean') return value;
  if (value === null || value === undefined) return false;
  if (typeof value === 'number') return value !== 0;
  if (typeof value === 'string') return value !== '' && value !== '0';
  return Boolean(value);
}

/** Строка как в PHP `(string)`: булево — «1»/«», null — пустая. */
function phpStr(value) {
  if (value === null || value === undefined) return '';
  if (typeof value === 'boolean') return value ? '1' : '';
  return String(value);
}

/** `is_numeric` в PHP: числа и числовые строки (в том числе «1e3» и пробелы по краям). */
function isNumeric(value) {
  if (typeof value === 'number') return Number.isFinite(value);
  if (typeof value !== 'string') return false;
  const s = value.trim();
  if (s === '') return false;
  return /^[+-]?(\d+\.?\d*|\.\d+)([eE][+-]?\d+)?$/.test(s);
}

/** Округление половины от нуля — как PHP `round()` по умолчанию. */
function roundHalfAway(value) {
  return value >= 0 ? Math.floor(value + 0.5) : Math.ceil(value - 0.5);
}

/** Значение — массив или объект (как PHP `is_array`: и список, и словарь). */
function isArrayLike(value) {
  return Array.isArray(value) || (value !== null && typeof value === 'object');
}

/** `array_values`: список остаётся списком, словарь превращается в список значений. */
function arrayValues(value) {
  if (Array.isArray(value)) return value.slice();
  if (value !== null && typeof value === 'object') return Object.values(value);
  return [];
}

/** Есть ли ключ (как `array_key_exists`, даже если значение null). */
function hasKey(obj, key) {
  return obj !== null && obj !== undefined && Object.prototype.hasOwnProperty.call(obj, key);
}

/** Скаляр как в PHP `is_scalar`: строка, число или булево. */
function isScalar(value) {
  const t = typeof value;
  return t === 'string' || t === 'number' || t === 'boolean';
}

// ---------------------------------------------------------------------------------------------
// Плотная матрица (зеркало RitaDenseMatrix): QR Хаусхолдера и Холецкий симметричной системы
// ---------------------------------------------------------------------------------------------

/** Квадратная матрица в плоском массиве `[i·n + j]` — то же ядро, что PHP RitaDenseMatrix. */
class DenseMatrix {
  constructor(n) {
    this.n = Math.max(0, toInt(n));
    this.data = new Float64Array(this.n * this.n);
  }

  static zeros(n) {
    return new DenseMatrix(n);
  }

  static identity(n) {
    const m = new DenseMatrix(n);
    for (let i = 0; i < m.n; i++) m.data[i * m.n + i] = 1.0;
    return m;
  }

  size() {
    return this.n;
  }

  get(i, j) {
    return this.data[i * this.n + j];
  }

  set(i, j, value) {
    this.data[i * this.n + j] = value;
  }

  add(i, j, value) {
    this.data[i * this.n + j] += value;
  }

  copy() {
    const m = new DenseMatrix(this.n);
    m.data.set(this.data);
    return m;
  }

  /** Наибольший по модулю элемент строки — масштаб жёсткости этой степени свободы. */
  rowNorm(i) {
    let norm = 0.0;
    const base = i * this.n;
    for (let j = 0; j < this.n; j++) {
      const v = Math.abs(this.data[base + j]);
      if (v > norm) norm = v;
    }
    return norm;
  }

  /** Холецкий this = L·Lᵀ; при неподатливой диагонали возвращает индекс негодной степени свободы. */
  cholesky(tol = 1e-12) {
    const n = this.n;
    const rowNorm = [];
    for (let i = 0; i < n; i++) rowNorm[i] = Math.max(1.0, this.rowNorm(i));
    const L = DenseMatrix.zeros(n);
    for (let i = 0; i < n; i++) {
      for (let j = 0; j <= i; j++) {
        let sum = this.get(i, j);
        for (let k = 0; k < j; k++) sum -= L.get(i, k) * L.get(j, k);
        if (i === j) {
          if (sum <= tol * rowNorm[i]) return { ok: false, L: null, bad: i };
          L.set(i, i, Math.sqrt(sum));
        } else {
          const pivot = L.get(j, j);
          if (pivot === 0.0) return { ok: false, L: null, bad: j };
          L.set(i, j, sum / pivot);
        }
      }
    }
    return { ok: true, L, bad: null };
  }

  /** Решение L·Lᵀ·x = b по готовому множителю L (прямой и обратный ход). */
  static choleskySolve(L, b) {
    const n = L.size();
    const y = new Array(n).fill(0.0);
    for (let i = 0; i < n; i++) {
      let sum = num(b[i]);
      for (let k = 0; k < i; k++) sum -= L.get(i, k) * y[k];
      y[i] = sum / L.get(i, i);
    }
    const x = new Array(n).fill(0.0);
    for (let i = n - 1; i >= 0; i--) {
      let sum = y[i];
      for (let k = i + 1; k < n; k++) sum -= L.get(k, i) * x[k];
      x[i] = sum / L.get(i, i);
    }
    return x;
  }

  /** Решение симметричной системы A·x = b с контролем вырожденности. */
  static solveSymmetric(A, b, tol = 1e-12) {
    const fac = A.cholesky(tol);
    if (!fac.ok) return { ok: false, x: [], bad: fac.bad };
    return { ok: true, x: DenseMatrix.choleskySolve(fac.L, b), bad: null };
  }

  /** QR по отражениям Хаусхолдера: this = Q·R. */
  qr() {
    const n = this.n;
    const A = this.copy();
    const Q = DenseMatrix.identity(n);
    for (let k = 0; k < n; k++) {
      const v = new Array(n).fill(0.0);
      let norm2 = 0.0;
      for (let i = k; i < n; i++) {
        v[i] = A.get(i, k);
        norm2 += v[i] * v[i];
      }
      if (norm2 <= 0.0) continue;
      const alpha = v[k] >= 0.0 ? -Math.sqrt(norm2) : Math.sqrt(norm2);
      v[k] -= alpha;
      let vnorm2 = 0.0;
      for (let i = k; i < n; i++) vnorm2 += v[i] * v[i];
      if (vnorm2 <= 1e-300) continue;
      for (let j = k; j < n; j++) {
        let dot = 0.0;
        for (let i = k; i < n; i++) dot += v[i] * A.get(i, j);
        const coef = (2.0 * dot) / vnorm2;
        for (let i = k; i < n; i++) A.add(i, j, -coef * v[i]);
      }
      for (let i = 0; i < n; i++) {
        let dot = 0.0;
        for (let j = k; j < n; j++) dot += Q.get(i, j) * v[j];
        const coef = (2.0 * dot) / vnorm2;
        for (let j = k; j < n; j++) Q.add(i, j, -coef * v[j]);
      }
    }
    for (let i = 0; i < n; i++) for (let j = 0; j < i; j++) A.set(i, j, 0.0);
    return { Q, R: A };
  }

  /** Решение системы A·x = b по QR; null при вырожденной R. */
  static qrSolve(A, b) {
    const n = A.size();
    const qr = A.qr();
    const Q = qr.Q;
    const R = qr.R;
    const qt = [];
    for (let i = 0; i < n; i++) {
      let sum = 0.0;
      for (let k = 0; k < n; k++) sum += Q.get(k, i) * num(b[k]);
      qt[i] = sum;
    }
    const x = new Array(n).fill(0.0);
    for (let i = n - 1; i >= 0; i--) {
      let sum = qt[i];
      for (let k = i + 1; k < n; k++) sum -= R.get(i, k) * x[k];
      const pivot = R.get(i, i);
      if (Math.abs(pivot) < 1e-300) return null;
      x[i] = sum / pivot;
    }
    return x;
  }
}

// ---------------------------------------------------------------------------------------------
// Гидравлическая и тепловая сеть (RitaFlowThermalSolver)
// ---------------------------------------------------------------------------------------------

/** Пустой справочник картины мира: без `data` работает только явная жидкость блока сцены. */
function emptyData() {
  return { factor: {}, fluid: {}, local_loss: {}, roughness: {} };
}

/** Справочники картины мира: уже собранные (`data`) или пустые. */
function normalizeData(data) {
  if (data === null || data === undefined) return emptyData();
  return {
    factor: data.factor && typeof data.factor === 'object' ? data.factor : {},
    fluid: data.fluid && typeof data.fluid === 'object' ? data.fluid : {},
    local_loss: data.local_loss && typeof data.local_loss === 'object' ? data.local_loss : {},
    roughness: data.roughness && typeof data.roughness === 'object' ? data.roughness : {},
  };
}

/** Приведение единицы строки картины мира к СИ (как `convertUnit` в PHP). */
function convertUnit(value, unit) {
  const u = phpStr(unit).toLowerCase().trim();
  switch (u) {
    case 'mpa.s': return value * 1.0e-3;
    case 'pa.s':
    case 'kg/m.s':
    case 'kg/(m.s)': return value;
    case 'kpa': return value * 1.0e3;
    case 'mpa': return value * 1.0e6;
    case 'kj/(kg.k)':
    case 'kj/kgk': return value * 1.0e3;
    default: return value;
  }
}

/**
 * Сборка справочников из снимка базы (как PHP `data()`): таблицы `rita_eng_fluid_property`,
 * `rita_eng_fluid_curve`, `rita_eng_flow_factor`, `rita_eng_local_loss`, `rita_eng_roughness`.
 * @param {Object} tables снимок `{имя: [строки]}` (Rita/tools/build-kb.mjs)
 */
export function buildFlowData(tables) {
  const src = tables && typeof tables === 'object' ? tables : {};
  const rowsOf = (name) => (Array.isArray(src[name]) ? src[name] : []);

  const factor = {};
  for (const r of rowsOf('rita_eng_flow_factor')) {
    if (toInt(r.verified) !== 1) continue;
    factor[phpStr(r.factor_kind)] = num(r.value);
  }

  const fluid = {};
  for (const table of ['rita_eng_fluid_property', 'rita_eng_fluid_curve']) {
    for (const r of rowsOf(table)) {
      if (toInt(r.verified) !== 1) continue;
      const name = phpStr(r.fluid);
      const prop = phpStr(r.property);
      const unit = phpStr(r.unit);
      if (!fluid[name]) fluid[name] = {};
      if (!fluid[name][prop]) fluid[name][prop] = [];
      fluid[name][prop].push({ t: num(r.temperature_c), v: convertUnit(num(r.value), unit), unit });
    }
  }
  for (const name of Object.keys(fluid)) {
    for (const prop of Object.keys(fluid[name])) {
      fluid[name][prop].sort((a, b) => a.t - b.t);
    }
  }

  const localLoss = {};
  for (const r of rowsOf('rita_eng_local_loss')) {
    if (toInt(r.verified) !== 1) continue;
    localLoss[phpStr(r.component) + '/' + phpStr(r.state)] = num(r.zeta);
  }

  const roughness = {};
  for (const r of rowsOf('rita_eng_roughness')) {
    if (toInt(r.verified) !== 1) continue;
    roughness[phpStr(r.material)] = num(r.roughness_mm) / 1000.0;
  }

  return { factor, fluid, local_loss: localLoss, roughness };
}

/** Решатель сети: держит справочники картины мира и решает сцену (зеркало RitaFlowThermalSolver). */
export class RitaFlowThermalSolver {
  constructor(data = null) {
    this.world = normalizeData(data);
  }

  solve(scene) {
    return solveFlow(scene, this.world);
  }

  data() {
    return this.world;
  }

  flowFactor(kind) {
    const v = this.world.factor[kind];
    return v === undefined || v === null ? 0.0 : num(v);
  }

  gravity() {
    const g = this.flowFactor('gravity');
    return g > 0.0 ? g : 9.80665;
  }

  localZeta(component, state) {
    if (component === '') return 0.0;
    if (state === '') {
      for (const key of Object.keys(this.world.local_loss)) {
        const cut = key.indexOf('/');
        if (cut < 0) continue;
        if (key.slice(0, cut) === component) return num(this.world.local_loss[key]);
      }
      return 0.0;
    }
    const z = this.world.local_loss[component + '/' + state];
    return z === undefined || z === null ? 0.0 : num(z);
  }

  roughness(material) {
    const v = this.world.roughness[material];
    return v === undefined || v === null ? -1.0 : num(v);
  }

  /** Значение свойства жидкости в точке T (линейная интерполяция, за краями — крайний узел). */
  fluidValue(fluid, property, tempC) {
    const byProp = this.world.fluid[fluid];
    const pts = byProp ? byProp[property] : null;
    if (!Array.isArray(pts) || pts.length === 0) return null;
    if (pts.length === 1) return num(pts[0].v);
    if (tempC <= pts[0].t) return num(pts[0].v);
    const last = pts.length - 1;
    if (tempC >= pts[last].t) return num(pts[last].v);
    for (let i = 0; i < last; i++) {
      const a = pts[i];
      const b = pts[i + 1];
      if (tempC >= a.t && tempC <= b.t) {
        const span = b.t - a.t;
        if (Math.abs(span) < TOL) return num(a.v);
        const f = (tempC - a.t) / span;
        return num(a.v) + f * (num(b.v) - num(a.v));
      }
    }
    return num(pts[last].v);
  }

  /** Жидкость: явный блок сцены или имя со справочником картины мира. */
  fluid(scene, network) {
    const spec = field(scene, 'fluid', field(network, 'fluid', null));
    if (spec === null) return this.fluidFail('fluid');

    if (isArrayLike(spec) && !Array.isArray(spec)) {
      const tempC = num(field(spec, 'temperature_c', 0.0));
      const density = num(field(spec, 'density', field(spec, 'density_kg_m3', 0.0)));
      const viscosity = num(field(spec, 'viscosity', field(spec, 'viscosity_pa_s', 0.0)));
      let cp = num(field(spec, 'cp', field(spec, 'specific_heat_j_kgk', 0.0)));
      let vapor = num(field(spec, 'vapor_pressure', field(spec, 'vapor_pressure_pa', 0.0)));
      const name = phpStr(field(spec, 'name', 'custom'));
      if (density <= 0.0 || viscosity <= 0.0) return this.fluidFail('fluid');
      if (cp <= 0.0) cp = this.fluidValue(name, 'specific_heat', tempC) ?? 0.0;
      if (vapor <= 0.0) vapor = Math.max(0.0, this.fluidValue(name, 'vapor_pressure', tempC) ?? 0.0);
      return { ok: true, error: null, name, density, viscosity, vapor_pressure: vapor, cp, temperature_c: tempC };
    }

    const name = phpStr(spec);
    if (name === '') return this.fluidFail('fluid');
    const ambient = num(field(scene, 'ambient_K', 0.0));
    const tempC = num(field(scene, 'fluid_temperature_c', ambient > 0.0 ? ambient - 273.15 : 20.0));
    const density = this.fluidValue(name, 'density', tempC);
    const viscosity = this.fluidValue(name, 'dynamic_viscosity', tempC);
    if (density === null || viscosity === null) return this.fluidFail('fluid');
    const cp = this.fluidValue(name, 'specific_heat', tempC) ?? 0.0;
    const vapor = this.fluidValue(name, 'vapor_pressure', tempC) ?? 0.0;
    return { ok: true, error: null, name, density, viscosity, vapor_pressure: vapor, cp, temperature_c: tempC };
  }

  fluidFail(error) {
    return { ok: false, error, name: '', density: 0.0, viscosity: 0.0, vapor_pressure: 0.0, cp: 0.0, temperature_c: 0.0 };
  }

  reynolds(fluid, v, diameter) {
    return (fluid.density * v * diameter) / Math.max(TOL, fluid.viscosity);
  }

  frictionFactor(re, relative) {
    if (re <= 1.0e-9) return 0.0;
    if (re < 2300.0) return 64.0 / re;
    const arg = relative / 3.7 + 5.74 / Math.pow(re, 0.9);
    if (arg <= 0.0) return 0.0;
    const den = Math.log10(arg);
    if (Math.abs(den) < TOL) return 0.0;
    return 0.25 / (den * den);
  }

  branchResistance(b, q, fluid) {
    if (b.R0 > 0.0) return b.R0;
    const v = Math.abs(q) / b.area;
    const re = this.reynolds(fluid, v, b.diameter);
    const lambda = this.frictionFactor(re, b.roughness / b.diameter);
    const g = this.gravity();
    return (lambda * b.length / b.diameter + b.zeta) / (2.0 * g * b.area * b.area);
  }

  /** Расход ветви по перепаду напора: без насоса Q = sign·√(ΔH/R), с насосом — итерация Ньютона. */
  flowFromHead(b, dH, R) {
    if (b.pump === null) {
      if (R <= TOL) return 0.0;
      return (dH >= 0.0 ? 1.0 : -1.0) * Math.sqrt(Math.abs(dH) / R);
    }
    const p = b.pump;
    let q = dH >= 0.0 ? 0.01 : -0.01;
    for (let i = 0; i < 80; i++) {
      const f = p.head0 - p.a * q * q - R * q * Math.abs(q) - dH;
      const df = -2.0 * p.a * q - 2.0 * R * Math.abs(q);
      if (Math.abs(df) < TOL) break;
      const step = f / df;
      q -= step;
      if (Math.abs(step) < 1.0e-12) break;
    }
    return q;
  }

  /** Остаток и матрица Якоби системы «неразрывность свободных узлов + характеристика ветвей». */
  residualAndJacobian(nodes, free, freeIndex, branches, heads, flows, R, withJacobian = true) {
    const nF = free.length;
    const nB = branches.length;
    const F = new Array(nF + nB).fill(0.0);
    const J = withJacobian ? DenseMatrix.zeros(nF + nB) : null;

    for (let i = 0; i < nF; i++) F[i] = nodes.get(free[i]).demand;
    for (let bi = 0; bi < nB; bi++) {
      const b = branches[bi];
      const q = flows.get(b.id);
      if (freeIndex.has(b.from)) {
        const r = freeIndex.get(b.from);
        F[r] += q;
        if (J !== null) J.add(r, nF + bi, 1.0);
      }
      if (freeIndex.has(b.to)) {
        const r = freeIndex.get(b.to);
        F[r] -= q;
        if (J !== null) J.add(r, nF + bi, -1.0);
      }

      const pumpHead = b.pump !== null ? b.pump.head0 - b.pump.a * q * q : 0.0;
      const loss = R.get(b.id) * q * Math.abs(q);
      F[nF + bi] = heads.get(b.from) - heads.get(b.to) + pumpHead - loss;
      if (J !== null) {
        if (freeIndex.has(b.from)) J.add(nF + bi, freeIndex.get(b.from), 1.0);
        if (freeIndex.has(b.to)) J.add(nF + bi, freeIndex.get(b.to), -1.0);
        let dq = -2.0 * R.get(b.id) * Math.abs(q);
        if (b.pump !== null) dq -= 2.0 * b.pump.a * q;
        J.add(nF + bi, nF + bi, dq);
      }
    }
    return [F, J ?? DenseMatrix.zeros(0)];
  }

  residualNorm(f) {
    let s = 0.0;
    for (const v of f) s += v * v;
    return Math.sqrt(s);
  }

  /** Гидравлика: узловой метод Ньютона — Рафсона по свободным напорам и расходам ветвей. */
  hydraulics(network, fluid, atmo) {
    const nodesRaw = network.nodes;
    if (!isArrayLike(nodesRaw) || arrayValues(nodesRaw).length === 0) return this.hydFail('network.nodes');

    const nodes = new Map();
    for (const r of arrayValues(nodesRaw)) {
      if (!isArrayLike(r) || Array.isArray(r)) return this.hydFail('network.nodes');
      const id = phpStr(field(r, 'id', ''));
      if (id === '' || nodes.has(id)) return this.hydFail('network.nodes');
      let fixedTemp = null;
      if (hasKey(r, 'fixed_temp_K') && r.fixed_temp_K !== null) fixedTemp = num(r.fixed_temp_K);
      else if (hasKey(r, 'temperature_K') && r.temperature_K !== null) fixedTemp = num(r.temperature_K);
      nodes.set(id, {
        id,
        head: num(field(r, 'head', 0.0)),
        fixed: phpBool(field(r, 'fixed', false)),
        demand: num(field(r, 'demand', 0.0)),
        power: num(field(r, 'power_w', 0.0)),
        limit: hasKey(r, 'limit_K') ? num(r.limit_K) : null,
        fixed_temp: fixedTemp,
      });
    }

    const branchesRaw = network.branches;
    if (!isArrayLike(branchesRaw) || arrayValues(branchesRaw).length === 0) return this.hydFail('network.branches');

    const branches = [];
    const used = new Set();
    arrayValues(branchesRaw).forEach((r, k) => {
      if (branches.__bad) return;
      if (!isArrayLike(r) || Array.isArray(r)) { branches.__bad = 'network.branches'; return; }
      const from = phpStr(field(r, 'from', ''));
      const to = phpStr(field(r, 'to', ''));
      if (from === '' || to === '' || from === to || !nodes.has(from) || !nodes.has(to)) {
        branches.__bad = 'network.node';
        return;
      }
      let id = phpStr(field(r, 'id', 'b' + k));
      if (used.has(id)) id += '_' + k;
      used.add(id);

      const diameter = num(field(r, 'diameter_m', 0.0));
      if (diameter <= 0.0) { branches.__bad = 'branch.diameter'; return; }
      const length = num(field(r, 'length_m', 0.0));
      if (length < 0.0) { branches.__bad = 'branch.length'; return; }

      let zeta = num(field(r, 'zeta', 0.0));
      if (zeta < 0.0) { branches.__bad = 'branch.zeta'; return; }
      const losses = field(r, 'losses', null);
      if (isArrayLike(losses)) {
        for (const l of arrayValues(losses)) {
          if (!isArrayLike(l) || Array.isArray(l)) continue;
          const z = this.localZeta(phpStr(field(l, 'component', '')), phpStr(field(l, 'state', '')));
          if (z <= 0.0) { branches.__bad = 'branch.zeta'; return; }
          zeta += z * num(field(l, 'count', 1.0));
        }
      } else if (hasKey(r, 'component') && r.component !== null) {
        const z = this.localZeta(phpStr(r.component), phpStr(field(r, 'state', '')));
        if (z <= 0.0) { branches.__bad = 'branch.zeta'; return; }
        zeta += z;
      }

      let roughness = num(field(r, 'roughness_m', -1.0));
      if (roughness < 0.0 && hasKey(r, 'material') && r.material !== null) {
        roughness = this.roughness(phpStr(r.material));
        if (roughness < 0.0) { branches.__bad = 'branch.zeta'; return; }
      }
      if (roughness < 0.0 || roughness > diameter) roughness = 0.0;

      let kind = phpStr(field(r, 'kind', 'pipe'));
      if (kind !== 'pipe' && kind !== 'pump') { branches.__bad = 'network.branch'; return; }
      let pump = null;
      const pumpIn = field(r, 'pump', null);
      if (kind === 'pump' || (isArrayLike(pumpIn) && !Array.isArray(pumpIn))) {
        const p = isArrayLike(pumpIn) && !Array.isArray(pumpIn) ? pumpIn : {};
        const head0 = num(field(p, 'head0_m', 0.0));
        const a = num(field(p, 'a', 0.0));
        if (head0 <= 0.0 || a < 0.0) { branches.__bad = 'branch.pump'; return; }
        pump = {
          head0,
          a,
          efficiency: num(field(p, 'efficiency', 0.0)),
          npsh_r: hasKey(p, 'npsh_r_m') ? num(p.npsh_r_m) : null,
          margin_min: hasKey(p, 'npsh_margin_min_m') ? num(p.npsh_margin_min_m) : null,
          suction_node: phpStr(field(p, 'suction_node', from)),
        };
        kind = 'pump';
      }

      branches.push({
        id, from, to, kind, length, diameter,
        area: (Math.PI * diameter * diameter) / 4.0,
        roughness, zeta,
        R0: Math.max(0.0, num(field(r, 'R', 0.0))),
        pump,
      });
    });
    if (branches.__bad) return this.hydFail(branches.__bad);

    const free = [];
    for (const [id, n] of nodes) if (!n.fixed) free.push(id);
    if (free.length === nodes.size) return this.hydFail('network.reference');

    const g = this.gravity();
    const nF = free.length;
    const nB = branches.length;
    const freeIndex = new Map();
    free.forEach((id, i) => freeIndex.set(id, i));

    let heads = new Map();
    for (const [id, n] of nodes) heads.set(id, n.head);
    let fixedAvg = 0.0;
    let fixedCount = 0;
    for (const n of nodes.values()) if (n.fixed) { fixedAvg += n.head; fixedCount++; }
    if (fixedCount > 0) fixedAvg /= fixedCount;
    for (const id of free) heads.set(id, fixedAvg);

    let flows = new Map();
    for (const b of branches) flows.set(b.id, 1.0e-3);

    let maxIter = toInt(field(network, 'max_iterations', 80));
    if (maxIter < 1) maxIter = 80;

    let iterations = 0;
    let residual = INF;
    let converged = false;

    if (nF === 0) {
      for (const b of branches) {
        const dH = heads.get(b.from) - heads.get(b.to);
        const R = this.branchResistance(b, flows.get(b.id), fluid);
        flows.set(b.id, this.flowFromHead(b, dH, R));
      }
      converged = true;
      iterations = 1;
      residual = 0.0;
    } else {
      for (let iter = 0; iter < maxIter; iter++) {
        const R = new Map();
        for (const b of branches) R.set(b.id, this.branchResistance(b, flows.get(b.id), fluid));

        const [F, J] = this.residualAndJacobian(nodes, free, freeIndex, branches, heads, flows, R);
        let maxHead = 0.0;
        let maxFlow = 0.0;
        for (let i = 0; i < nF; i++) maxFlow = Math.max(maxFlow, Math.abs(F[i]));
        for (let i = 0; i < nB; i++) maxHead = Math.max(maxHead, Math.abs(F[nF + i]));
        residual = Math.max(maxHead, maxFlow);
        if (maxHead < 1.0e-7 && maxFlow < 1.0e-10) { converged = true; iterations = iter + 1; break; }

        const rhs = F.map((v) => -v);
        const dx = DenseMatrix.qrSolve(J, rhs);
        if (dx === null) return this.hydFail('network.convergence');

        let step = 1.0;
        const baseNorm = this.residualNorm(F);
        let newHeads = heads;
        let newFlows = flows;
        for (let ls = 0; ls < 10; ls++) {
          newHeads = new Map(heads);
          newFlows = new Map(flows);
          for (let i = 0; i < nF; i++) newHeads.set(free[i], newHeads.get(free[i]) + step * dx[i]);
          branches.forEach((b, bi) => newFlows.set(b.id, newFlows.get(b.id) + step * dx[nF + bi]));
          const [F2] = this.residualAndJacobian(nodes, free, freeIndex, branches, newHeads, newFlows, R, false);
          if (this.residualNorm(F2) <= baseNorm) break;
          step *= 0.5;
        }
        heads = newHeads;
        flows = newFlows;
        iterations = iter + 1;
      }
    }

    if (!converged) return this.hydFail('network.convergence');

    const pressure = new Map();
    const nodeList = [];
    const nodeFlow = new Map();
    for (const id of nodes.keys()) nodeFlow.set(id, 0.0);
    for (const b of branches) {
      nodeFlow.set(b.from, nodeFlow.get(b.from) + Math.abs(flows.get(b.id)) / 2.0);
      nodeFlow.set(b.to, nodeFlow.get(b.to) + Math.abs(flows.get(b.id)) / 2.0);
    }
    for (const [id, n] of nodes) {
      const p = fluid.density * g * heads.get(id);
      pressure.set(id, p);
      nodeList.push({
        id,
        head_m: heads.get(id),
        pressure_pa: p,
        pressure_abs_pa: p + atmo,
        demand_m3s: n.demand,
        fixed: n.fixed,
      });
    }

    const branchList = [];
    let maxVelocity = 0.0;
    for (const b of branches) {
      const q = flows.get(b.id);
      const v = Math.abs(q) / b.area;
      const re = this.reynolds(fluid, v, b.diameter);
      const lambda = this.frictionFactor(re, b.roughness / b.diameter);
      const R = this.branchResistance(b, q, fluid);
      const loss = R * q * Math.abs(q);
      const pumpHead = b.pump !== null ? Math.max(0.0, b.pump.head0 - b.pump.a * q * q) : null;
      maxVelocity = Math.max(maxVelocity, v);
      branchList.push({
        id: b.id, from: b.from, to: b.to, kind: b.kind,
        flow_m3s: q, velocity_mps: v, reynolds: re, friction_factor: lambda,
        head_loss_m: loss, pressure_drop_pa: loss * fluid.density * g, pump_head_m: pumpHead,
      });
    }

    const pumps = [];
    let npshMargin = null;
    let npshGoverning = null;
    const checks = [];
    const warnings = [];
    for (const b of branches) {
      if (b.pump === null) continue;
      const p = b.pump;
      const q = flows.get(b.id);
      const suction = nodes.has(p.suction_node) ? p.suction_node : b.from;
      const v = Math.abs(q) / b.area;
      const npshA = heads.get(suction)
        + (atmo - fluid.vapor_pressure) / Math.max(TOL, fluid.density * g)
        + (v * v) / (2.0 * g);
      const npshR = p.npsh_r;
      const margin = npshR === null ? null : npshA - npshR;
      let required = p.margin_min ?? this.flowFactor('npsh_margin_min');
      if (required <= 0.0) required = 0.0;
      const passed = margin === null ? null : margin >= required;
      const head = Math.max(0.0, p.head0 - p.a * q * q);
      const hydraulicPower = fluid.density * g * Math.max(0.0, q) * head;
      const shaft = p.efficiency > 0.0 ? hydraulicPower / p.efficiency : null;
      pumps.push({
        id: b.id, flow_m3s: q, head_m: head,
        efficiency: p.efficiency > 0.0 ? p.efficiency : null,
        hydraulic_power_w: hydraulicPower, shaft_power_w: shaft,
        suction_node: suction, npsh_a_m: npshA, npsh_r_m: npshR,
        margin_m: margin, required_margin_m: required, passed,
      });
      if (margin !== null && (npshMargin === null || margin < npshMargin)) {
        npshMargin = margin;
        npshGoverning = b.id;
      }
      if (margin !== null) {
        checks.push(checkItem('npsh_' + b.id, 'npsh', 'pump:' + b.id, margin, required,
          margin > TOL ? margin / required : null, required, margin >= required, 'gost6134-2019',
          'NPSH_a - NPSH_r \\ge [\\Delta NPSH]',
          { governing_vars: ['H_suction', 'v_suction', 'p_vapor', 'NPSH_r'] }));
      } else {
        warnings.push('npsh.required_missing');
      }
    }

    if (hasKey(network, 'velocity_limit_mps') && network.velocity_limit_mps !== null) {
      const limit = num(network.velocity_limit_mps);
      if (limit > 0.0) {
        checks.push(checkItem('velocity_max', 'velocity', 'network', maxVelocity, limit,
          maxVelocity > TOL ? limit / maxVelocity : null, 1.0, maxVelocity <= limit,
          'sp30.13330.2020', 'v_{max} \\le [v]', { governing_vars: ['Q', 'A'] }));
      }
    }

    let npsh = null;
    if (npshMargin !== null) {
      let required = 0.0;
      for (const p of pumps) if (p.id === npshGoverning) required = num(p.required_margin_m);
      npsh = { pump: npshGoverning, margin_m: npshMargin, required_margin_m: required, passed: npshMargin >= required };
    }

    return {
      ok: true,
      error: null,
      nodes_raw: nodes,
      pressure_map: pressure,
      node_flow: nodeFlow,
      pressures_pa: mapToObject(pressure),
      flow_m3s: mapToObject(flows),
      nodes: nodeList,
      branches: branchList,
      pumps,
      npsh,
      npsh_margin_m: npshMargin,
      checks,
      warnings,
      iterations,
      residual,
      max_velocity: maxVelocity,
    };
  }

  hydFail(error) {
    return {
      ok: false, error, pressures_pa: {}, flow_m3s: {}, nodes: [], branches: [], pumps: [],
      npsh: null, npsh_margin_m: null, checks: [], warnings: [], iterations: 0, residual: 0.0,
      max_velocity: 0.0, nodes_raw: new Map(), node_flow: new Map(), pressure_map: new Map(),
    };
  }

  /** Площадь теплопередачи блока: явная проводимость или k·(F + η·F_рёбер). */
  ua(b) {
    const explicit = num(field(b, 'conductance_w_k', 0.0));
    if (explicit > 0.0) return explicit;
    const k = num(field(b, 'k_w_m2k', 0.0));
    const area = num(field(b, 'area_m2', 0.0));
    if (k <= 0.0 || area <= 0.0) return 0.0;
    const finArea = num(field(b, 'fin_area_m2', 0.0));
    let finEff = num(field(b, 'fin_efficiency', 1.0));
    if (finEff < 0.0) finEff = 0.0;
    if (finEff > 1.0) finEff = 1.0;
    return k * (area + finEff * Math.max(0.0, finArea));
  }

  /** Эффективность противоточного теплообменника ε(NTU, C_min/C_max). */
  effectiveness(ua, ch, cc) {
    let cmin = ch;
    let cmax = cc;
    if (cc > 0.0 && cc < ch) { cmin = cc; cmax = ch; }
    if (cmin <= 0.0) return { effectiveness: 0.0, cmin: 0.0, cratio: 0.0, ntu: 0.0 };
    const ntu = ua / cmin;
    if (cc <= 0.0) {
      const eff = 1.0 - Math.exp(-ntu);
      return { effectiveness: Math.max(0.0, Math.min(1.0, eff)), cmin, cratio: 0.0, ntu };
    }
    const cr = Math.min(1.0, cmin / cmax);
    let eff;
    if (cr >= 1.0 - TOL) {
      eff = ntu / (1.0 + ntu);
    } else {
      const e = Math.exp(-ntu * (1.0 - cr));
      const den = 1.0 - cr * e;
      eff = Math.abs(den) < TOL ? 1.0 : (1.0 - e) / den;
    }
    return { effectiveness: Math.max(0.0, Math.min(1.0, eff)), cmin, cratio: cr, ntu };
  }

  /** ΔT_ln по Q, UA и теплоёмкостям сторон. */
  logMeanDelta(q, e, temps) {
    const th = temps[e.hot_node] ?? 0.0;
    const tc = temps[e.cold_node] ?? 0.0;
    const d1 = th - tc;
    const ch = e.hot_capacity_w_k;
    const cc = e.cold_capacity_w_k;
    if (cc !== null && cc > 0.0) {
      const d2 = d1 - q * (1.0 / ch + 1.0 / cc);
      if (Math.abs(d1) > TOL && Math.abs(d2) > TOL) {
        const ratio = d1 / d2;
        if (Math.abs(ratio - 1.0) < 1.0e-6) return (d1 + d2) / 2.0;
        if (ratio > 0.0) return (d1 - d2) / Math.log(ratio);
      }
      return d1;
    }
    if (Math.abs(d1) > TOL) return d1;
    return e.UA_w_k > 0.0 ? q / e.UA_w_k : 0.0;
  }

  /** Тепловой расчёт: источники, теплообменники, стенки, установившиеся температуры. */
  thermal(scene, network, hyd, fluid) {
    const t = field(scene, 'thermal', null);
    if (!isArrayLike(t) || Array.isArray(t)) {
      return { ok: true, error: null, block: null, temps_K: [], checks: [], warnings: [] };
    }

    const ambient = num(field(scene, 'ambient_K', field(t, 'ambient_K', 0.0)));
    if (ambient <= 0.0) return this.thermalFail('thermal.ambient');

    const nodes = hyd.nodes_raw;
    const ambientId = '__ambient__';

    const fixed = {};
    fixed[ambientId] = ambient;
    const power = {};
    const limits = {};
    const active = new Map();
    for (const [id, n] of nodes) {
      if (n.fixed_temp !== null) {
        if (n.fixed_temp <= 0.0) return this.thermalFail('thermal.node');
        fixed[id] = n.fixed_temp;
        active.set(id, true);
      }
      if (Math.abs(n.power) > TOL) {
        power[id] = (power[id] ?? 0.0) + n.power;
        active.set(id, true);
      }
      if (n.limit !== null) limits[id] = n.limit;
    }

    const sources = field(t, 'sources', null);
    if (isArrayLike(sources)) {
      for (const s of arrayValues(sources)) {
        if (!isArrayLike(s) || Array.isArray(s)) continue;
        const id = phpStr(field(s, 'node', ''));
        if (!nodes.has(id)) return this.thermalFail('thermal.node');
        power[id] = (power[id] ?? 0.0) + num(field(s, 'power_w', 0.0));
        active.set(id, true);
      }
    }

    const limitsIn = field(t, 'limits', null);
    if (isArrayLike(limitsIn)) {
      for (const [id, v] of Object.entries(limitsIn)) {
        if (!nodes.has(id)) return this.thermalFail('thermal.node');
        limits[id] = num(v);
      }
    }

    const links = [];
    const exchangers = [];
    const exchangersIn = field(t, 'exchangers', null);
    if (isArrayLike(exchangersIn)) {
      arrayValues(exchangersIn).forEach((e, k) => {
        if (exchangers.__bad) return;
        if (!isArrayLike(e) || Array.isArray(e)) { exchangers.__bad = 'thermal.node'; return; }
        const hot = phpStr(field(e, 'hot_node', ''));
        if (!nodes.has(hot)) { exchangers.__bad = 'thermal.node'; return; }
        let cold = phpStr(field(e, 'cold_node', ''));
        if (cold === '') cold = ambientId;
        if (cold === 'ambient') cold = ambientId;
        if (!nodes.has(cold) && cold !== ambientId) { exchangers.__bad = 'thermal.node'; return; }

        const ua = this.ua(e);
        if (ua <= 0.0) { exchangers.__bad = 'thermal.wall'; return; }

        let ch = num(field(e, 'capacity_hot_w_k', 0.0));
        if (ch <= 0.0) {
          const qh = num(field(e, 'flow_hot_m3s', hyd.node_flow.get(hot) ?? 0.0));
          if (qh <= 0.0) { exchangers.__bad = 'thermal.flow'; return; }
          ch = fluid.density * fluid.cp * qh;
        }
        if (ch <= 0.0) { exchangers.__bad = 'thermal.flow'; return; }

        let cc = num(field(e, 'capacity_cold_w_k', 0.0));
        if (cc <= 0.0 && cold !== ambientId) {
          const qc = num(field(e, 'flow_cold_m3s', hyd.node_flow.get(cold) ?? 0.0));
          if (qc > 0.0) cc = fluid.density * fluid.cp * qc;
        }

        const effect = this.effectiveness(ua, ch, cc);
        const g = effect.effectiveness * effect.cmin;
        if (g <= 0.0) { exchangers.__bad = 'thermal.wall'; return; }

        links.push({ a: hot, b: cold, G: g, kind: 'exchanger' });
        exchangers.push({
          id: phpStr(field(e, 'id', 'hx' + k)), hot_node: hot, cold_node: cold, UA_w_k: ua,
          hot_capacity_w_k: ch, cold_capacity_w_k: cc > 0.0 ? cc : null,
          cmin_w_k: effect.cmin, effectiveness: effect.effectiveness, ntu: effect.ntu, conductance_w_k: g,
        });
        active.set(hot, true);
        if (cold !== ambientId) active.set(cold, true);
      });
    }
    if (exchangers.__bad) return this.thermalFail(exchangers.__bad);

    const walls = [];
    const wallsIn = field(t, 'walls', null);
    if (isArrayLike(wallsIn)) {
      arrayValues(wallsIn).forEach((w, k) => {
        if (walls.__bad) return;
        if (!isArrayLike(w) || Array.isArray(w)) { walls.__bad = 'thermal.node'; return; }
        const node = phpStr(field(w, 'node', ''));
        if (!nodes.has(node)) { walls.__bad = 'thermal.node'; return; }
        let target = phpStr(field(w, 'ambient_node', ''));
        if (target === '') target = ambientId;
        if (target === 'ambient') target = ambientId;
        if (!nodes.has(target) && target !== ambientId) { walls.__bad = 'thermal.node'; return; }
        const ua = this.ua(w);
        if (ua <= 0.0) { walls.__bad = 'thermal.wall'; return; }
        links.push({ a: node, b: target, G: ua, kind: 'wall' });
        walls.push({ id: phpStr(field(w, 'id', 'wall' + k)), node, ambient_node: target, UA_w_k: ua });
        active.set(node, true);
        if (target !== ambientId) active.set(target, true);
      });
    }
    if (walls.__bad) return this.thermalFail(walls.__bad);

    const generic = field(t, 'links', null);
    if (isArrayLike(generic)) {
      for (const l of arrayValues(generic)) {
        if (!isArrayLike(l) || Array.isArray(l)) continue;
        let a = phpStr(field(l, 'a', field(l, 'from', '')));
        let b = phpStr(field(l, 'b', field(l, 'to', '')));
        if (!nodes.has(a)) return this.thermalFail('thermal.node');
        if (b === 'ambient') b = ambientId;
        if (!nodes.has(b) && b !== ambientId) return this.thermalFail('thermal.node');
        const g = num(field(l, 'conductance_w_k', 0.0));
        if (g <= 0.0) return this.thermalFail('thermal.wall');
        links.push({ a, b, G: g, kind: 'link' });
        active.set(a, true);
        if (b !== ambientId) active.set(b, true);
      }
    }

    const free = [];
    for (const id of active.keys()) if (!hasKey(fixed, id)) free.push(id);
    const freeIndex = new Map();
    free.forEach((id, i) => freeIndex.set(id, i));
    const n = free.length;

    if (Object.keys(fixed).length === 0) return this.thermalFail('thermal.reference');

    const temps = {};
    for (const id of Object.keys(fixed)) temps[id] = fixed[id];
    if (n > 0) {
      const A = DenseMatrix.zeros(n);
      const rhs = new Array(n).fill(0.0);
      free.forEach((id, i) => { rhs[i] = power[id] ?? 0.0; });

      for (const l of links) {
        const a = l.a;
        const b = l.b;
        const g = l.G;
        if (freeIndex.has(a)) {
          const ia = freeIndex.get(a);
          A.add(ia, ia, g);
          if (freeIndex.has(b)) A.add(ia, freeIndex.get(b), -g);
          else rhs[ia] += g * num(fixed[b]);
        }
        if (freeIndex.has(b)) {
          const ib = freeIndex.get(b);
          A.add(ib, ib, g);
          if (freeIndex.has(a)) A.add(ib, freeIndex.get(a), -g);
          else rhs[ib] += g * num(fixed[a]);
        }
      }

      const res = DenseMatrix.solveSymmetric(A, rhs);
      if (!res.ok) return this.thermalFail('thermal.singular');
      free.forEach((id, i) => { temps[id] = res.x[i]; });
    }

    const tempMap = {};
    for (const id of nodes.keys()) if (hasKey(temps, id)) tempMap[id] = temps[id];
    if (hasKey(temps, ambientId)) tempMap.ambient = temps[ambientId];

    const exchangerOut = [];
    let removed = 0.0;
    for (const e of exchangers) {
      const th = temps[e.hot_node] ?? null;
      const tc = temps[e.cold_node] ?? null;
      const q = th !== null && tc !== null ? e.conductance_w_k * (th - tc) : null;
      const dtln = q !== null ? this.logMeanDelta(q, e, temps) : null;
      exchangerOut.push({ ...e, heat_w: q, dt_ln_K: dtln });
      if (q !== null) removed += q;
    }

    const wallOut = [];
    for (const w of walls) {
      const tn = temps[w.node] ?? null;
      const ta = temps[w.ambient_node] ?? null;
      const q = tn !== null && ta !== null ? w.UA_w_k * (tn - ta) : null;
      wallOut.push({ ...w, heat_w: q });
      if (q !== null) removed += q;
    }

    let totalSource = 0.0;
    for (const p of Object.values(power)) totalSource += p;

    let balance = 0.0;
    for (const id of free) {
      let net = power[id] ?? 0.0;
      for (const l of links) {
        if (l.a === id) net -= l.G * ((temps[id] ?? 0.0) - (temps[l.b] ?? 0.0));
        if (l.b === id) net -= l.G * ((temps[id] ?? 0.0) - (temps[l.a] ?? 0.0));
      }
      balance += net;
    }

    const checks = [];
    for (const [id, limit] of Object.entries(limits)) {
      if (!hasKey(temps, id) || limit <= 0.0) continue;
      const have = temps[id];
      checks.push(checkItem('temperature_' + id, 'temperature', 'node:' + id, have, limit,
        have > limit + TOL ? null : limit / Math.max(TOL, have), 1.0, have <= limit,
        'gost31801-2012', 'T \\le [T]', { governing_vars: ['P_source', 'k', 'F', 'T_ambient'] }));
    }

    const warnings = [];
    if (totalSource > TOL && Math.abs(balance) > Math.max(1.0, 1.0e-6 * totalSource)) warnings.push('thermal.balance');
    if (exchangers.length > 0 && fluid.cp <= 0.0) warnings.push('fluid.cp_missing');

    return {
      ok: true,
      error: null,
      temps_K: tempMap,
      checks,
      warnings,
      block: {
        ambient_K: ambient,
        nodes: [...active.keys()].map((id) => ({
          id,
          temperature_K: hasKey(temps, id) ? temps[id] : null,
          power_w: power[id] ?? 0.0,
          fixed: hasKey(fixed, id),
        })),
        exchangers: exchangerOut,
        walls: wallOut,
        total_source_w: totalSource,
        total_removed_w: removed,
        balance_error_w: balance,
        link_count: links.length,
      },
    };
  }

  thermalFail(error) {
    return { ok: false, error, block: null, temps_K: {}, checks: [], warnings: [] };
  }
}

/** Запись проверки предельного состояния (как `checkItem` в PHP). */
function checkItem(id, kind, target, have, limit, safety, required, passed, standard, formula, extra = {}) {
  return {
    id, kind, target_ref: target, have, limit,
    safety_factor: safety, required_safety: required, passed,
    governing_vars: [], standard, formula_tex: formula,
    ...extra,
  };
}

/** Пустой ответ при отказе (как `fail` внешнего уровня в PHP). */
function flowFail(error) {
  return {
    ok: false, error, pressures_pa: [], flow_m3s: [], temps_K: [], npsh_margin_m: null,
    iterations: 0, residual: 0.0, atmosphere_pa: 0.0, fluid: '', nodes: [], branches: [],
    pumps: [], npsh: null, thermal: null, checks: [], warnings: [],
  };
}

/** Map с идентификаторами → обычный объект (как JSON ассоциативного массива PHP). */
function mapToObject(map) {
  const out = {};
  for (const [k, v] of map) out[k] = v;
  return out;
}

/** Гидравлическая и тепловая сеть: сцена + справочники картины мира (зеркало RitaFlowThermalSolver::solve). */
export function solveFlow(scene, data = null) {
  const solver = new RitaFlowThermalSolver(data);
  try {
    const sc = isArrayLike(scene) && !Array.isArray(scene) ? scene : null;
    if (sc === null) return flowFail('input');
    const network = sc.network;
    if (!isArrayLike(network) || Array.isArray(network)) return flowFail('input');

    const fluid = solver.fluid(sc, network);
    if (!fluid.ok) return flowFail(fluid.error);

    let atmo = num(field(sc, 'atmosphere_pa', 0.0));
    if (atmo <= 0.0) atmo = solver.flowFactor('atmosphere_pa');
    if (atmo <= 0.0) atmo = 101325.0;

    const hyd = solver.hydraulics(network, fluid, atmo);
    if (!hyd.ok) return flowFail(hyd.error);

    const thermal = solver.thermal(sc, network, hyd, fluid);
    if (!thermal.ok) return flowFail(thermal.error);

    return {
      ok: true,
      error: null,
      pressures_pa: hyd.pressures_pa,
      flow_m3s: hyd.flow_m3s,
      temps_K: thermal.temps_K,
      npsh_margin_m: hyd.npsh_margin_m,
      iterations: hyd.iterations,
      residual: hyd.residual,
      atmosphere_pa: atmo,
      fluid: fluid.name,
      nodes: hyd.nodes,
      branches: hyd.branches,
      pumps: hyd.pumps,
      npsh: hyd.npsh,
      thermal: thermal.block,
      checks: hyd.checks.concat(thermal.checks),
      warnings: hyd.warnings.concat(thermal.warnings),
    };
  } catch (e) {
    return flowFail('calculation');
  }
}

// ---------------------------------------------------------------------------------------------
// Размерная цепь 1D (RitaToleranceChain): метод максимума-минимума в целых долях мм
// ---------------------------------------------------------------------------------------------

/** Решатель размерной цепи: замыкающее звено как алгебраическая сумма составляющих. */
export class RitaToleranceChain {
  /** Целое число долей 1e-9 мм или null, если значение не число (как `units` в PHP). */
  units(value) {
    if (typeof value === 'boolean' || value === null || !isNumeric(value)) return null;
    const number = num(value);
    if (!Number.isFinite(number)) return null;
    return roundHalfAway(number * SCALE);
  }

  fromUnits(value) {
    const number = value / SCALE;
    return Math.abs(number) < EPS ? 0.0 : number;
  }

  links(chain) {
    if (hasKey(chain, 'links') && isArrayLike(chain.links)) return arrayValues(chain.links);
    if (hasKey(chain, 'chain') && isArrayLike(chain.chain)) return arrayValues(chain.chain);
    const links = [];
    const keys = Array.isArray(chain) ? chain.map((_, i) => i) : Object.keys(chain);
    for (const key of keys) {
      const item = chain[key];
      if (/^\d+$/.test(String(key)) && isArrayLike(item)) links.push(item);
    }
    return links;
  }

  bounds(chain, gaps) {
    let source = gaps ?? {};
    if (Object.keys(source).length === 0 && hasKey(chain, 'limits') && isArrayLike(chain.limits)) source = chain.limits;

    const min = field(source, 'gap_min', field(chain, 'gap_min', null));
    const max = field(source, 'gap_max', field(chain, 'gap_max', null));

    const minUnits = min === null ? null : this.units(min);
    const maxUnits = max === null ? null : this.units(max);
    if (min !== null && minUnits === null) return 'gap_min is not a number';
    if (max !== null && maxUnits === null) return 'gap_max is not a number';
    if (minUnits !== null && maxUnits !== null && minUnits > maxUnits) return 'gap_min is greater than gap_max';

    return [minUnits, maxUnits];
  }

  fail(error, nominal = 0, es = 0, ei = 0, gapMin = null, gapMax = null, mode = null) {
    const tolerance = es - ei;
    return {
      ok: false,
      nominal: this.fromUnits(nominal),
      es: this.fromUnits(es),
      ei: this.fromUnits(ei),
      tolerance: tolerance < 0 ? 0.0 : this.fromUnits(tolerance),
      min_abs: this.fromUnits(nominal + ei),
      max_abs: this.fromUnits(nominal + es),
      gap_min: gapMin === null ? null : this.fromUnits(gapMin),
      gap_max: gapMax === null ? null : this.fromUnits(gapMax),
      pass: null,
      mode: mode ?? MODE_MIN_MAX,
      risk: null,
      sigma: null,
      prob_reject: null,
      error,
    };
  }

  /** Название метода расчёта из строки; null — неизвестный (отказ `mode`). */
  mode(value) {
    if (value === null || value === undefined || value === '') return MODE_MIN_MAX;
    switch (String(value).trim().toLowerCase()) {
      case 'min_max': case 'minmax': case 'min-max': case 'max_min': case 'maxmin': case 'worst_case': case 'worst': return MODE_MIN_MAX;
      case 'probabilistic': case 'prob': case 'probabilistic_16320': case 'statistical': case 'g16320': return MODE_PROBABILISTIC;
      default: return null;
    }
  }

  scatterMap(chain) {
    const extra = field(chain, 'scatter', null);
    if (!isArrayLike(extra) || Array.isArray(extra)) return SCATTER;
    const map = { ...SCATTER };
    for (const key of Object.keys(extra)) {
      const value = extra[key];
      if (typeof key === 'string' && isNumeric(value) && num(value) > 0) map[key.toLowerCase()] = num(value);
    }
    return map;
  }

  linkScatter(link, map) {
    const k = field(link, 'k', null);
    if (isNumeric(k) && num(k) > 0) return num(k);
    const dist = field(link, 'distribution', field(link, 'dist', field(link, 'law', 'normal')));
    const key = String(dist).trim().toLowerCase();
    return Object.prototype.hasOwnProperty.call(map, key) ? map[key] : null;
  }

  risk(chain) {
    const t = field(chain, 'risk', null);
    if (isNumeric(t) && num(t) > 0) return num(t);
    return RISK_DEFAULT;
  }

  erf(x) {
    const sign = x < 0 ? -1 : 1;
    x = Math.abs(x);
    const p = 0.3275911;
    const a1 = 0.254829592;
    const a2 = -0.284496736;
    const a3 = 1.421413741;
    const a4 = -1.453152027;
    const a5 = 1.061405429;
    const tt = 1 / (1 + p * x);
    const y = 1 - (((((a5 * tt + a4) * tt) + a3) * tt + a2) * tt + a1) * tt * Math.exp(-x * x);
    return sign * y;
  }

  solve(chain, gaps = null) {
    try {
      return this.run(isArrayLike(chain) ? chain : {}, gaps);
    } catch (e) {
      return this.fail('calculation error: ' + (e && e.message ? e.message : e));
    }
  }

  run(chain, gaps) {
    const links = this.links(chain);
    if (links.length === 0) return this.fail('empty chain');

    const mode = this.mode(field(chain, 'mode', null));
    if (mode === null) return this.fail('mode');

    const bounds = this.bounds(chain, gaps);
    if (typeof bounds === 'string') return this.fail(bounds, 0, 0, 0, null, null, mode);
    const [gapMin, gapMax] = bounds;

    let nominal = 0;
    let mid = 0;
    let tolMax = 0;
    let variance = 0;
    const scatter = this.scatterMap(chain);
    for (let i = 0; i < links.length; i++) {
      const link = links[i];
      if (!isArrayLike(link) || Array.isArray(link)) return this.fail(`link ${i}: not an object`, 0, 0, 0, null, null, mode);

      const nominalUnits = this.units(field(link, 'nominal', null));
      const esUnits = this.units(field(link, 'es', 0));
      const eiUnits = this.units(field(link, 'ei', 0));
      if (nominalUnits === null) return this.fail(`link ${i}: nominal is not a number`, 0, 0, 0, null, null, mode);
      if (esUnits === null || eiUnits === null) return this.fail(`link ${i}: deviation is not a number`, 0, 0, 0, null, null, mode);

      const sign = toInt(field(link, 'sign', 1));
      if (sign !== 1 && sign !== -1) return this.fail(`link ${i}: sign must be +1 or -1`, 0, 0, 0, null, null, mode);

      const tol = esUnits - eiUnits;
      if (tol < 0) return this.fail('negative tolerance', nominal, 0, 0, gapMin, gapMax, mode);

      nominal += sign * nominalUnits;
      mid += sign * (esUnits + eiUnits);
      tolMax += tol;
      if (mode === MODE_PROBABILISTIC) {
        const k = this.linkScatter(link, scatter);
        if (k === null) return this.fail(`link ${i}: distribution`, 0, 0, 0, null, null, mode);
        variance += k * k * tol * tol;
      }
    }

    let tolerance, es, ei, risk = null, sigma = null, probReject = null;
    if (mode === MODE_PROBABILISTIC) {
      risk = this.risk(chain);
      sigma = Math.sqrt(variance) / 3;
      tolerance = Math.round(risk * sigma);
      es = Math.round((mid + tolerance) / 2);
      ei = Math.round((mid - tolerance) / 2);
      probReject = 1 - this.erf(risk / Math.SQRT2);
    } else {
      tolerance = tolMax;
      es = Math.trunc((mid + tolerance) / 2);
      ei = Math.trunc((mid - tolerance) / 2);
    }
    if (es < ei) return this.fail('negative tolerance', nominal, es, ei, gapMin, gapMax, mode);

    const minAbs = nominal + ei;
    const maxAbs = nominal + es;
    let pass = null;
    if (gapMin !== null || gapMax !== null) {
      pass = (gapMin === null || minAbs >= gapMin) && (gapMax === null || maxAbs <= gapMax);
    }

    return {
      ok: true,
      nominal: this.fromUnits(nominal),
      es: this.fromUnits(es),
      ei: this.fromUnits(ei),
      tolerance: this.fromUnits(tolerance),
      min_abs: this.fromUnits(minAbs),
      max_abs: this.fromUnits(maxAbs),
      gap_min: gapMin === null ? null : this.fromUnits(gapMin),
      gap_max: gapMax === null ? null : this.fromUnits(gapMax),
      pass,
      mode,
      risk,
      sigma: sigma === null ? null : sigma / SCALE,
      prob_reject: probReject,
      error: null,
    };
  }

  // -------------------------------------------------------------------------------------------
  // Автоизвлечение 1D-цепей вдоль осей сборки из графа сопряжений (extract/solveAssembly, f6-2-1)
  // и подбор посадок ГОСТ 25346 (selectFits, f6-2-2) — зеркало PHP RitaToleranceChain (f6-2-4).
  // -------------------------------------------------------------------------------------------

  /** Грань детали по имени тела и имени грани; null — нет такой (как `feature()` в PHP). */
  featureOf(parts, body, name) {
    if (typeof body !== 'string' || typeof name !== 'string') return null;
    const p = parts[body];
    if (!isArrayLike(p) || Array.isArray(p)) return null;
    const f = p[name];
    return isArrayLike(f) && !Array.isArray(f) ? f : null;
  }

  extractFail(error) {
    return { ok: false, error, axes: [], chains: [], fits: [], warnings: [] };
  }

  extract(assembly, options = {}) {
    try {
      return this.extractRun(isArrayLike(assembly) ? assembly : {}, isArrayLike(options) ? options : {});
    } catch (e) {
      return this.extractFail('calculation error');
    }
  }

  extractRun(assembly, options) {
    if (!hasKey(assembly, 'parts') || assembly.parts === null || !isArrayLike(assembly.parts) || arrayValues(assembly.parts).length === 0) {
      return this.extractFail('input');
    }

    const parts = {};
    const partList = arrayValues(assembly.parts);
    for (let i = 0; i < partList.length; i++) {
      const part = partList[i];
      if (!isArrayLike(part) || Array.isArray(part)) return this.extractFail('part.' + i);
      const id = hasKey(part, 'id') ? part.id : null;
      if (typeof id !== 'string' || id === '') return this.extractFail('part.' + i + '.id');
      if (hasKey(parts, id)) return this.extractFail('part.' + i + '.duplicate');
      const raw = hasKey(part, 'features') ? part.features : null;
      if (!isArrayLike(raw) || arrayValues(raw).length === 0) return this.extractFail('part.' + id + '.features');

      const features = {};
      const names = Array.isArray(raw) ? raw.map((_, k) => String(k)) : Object.keys(raw);
      for (const name of names) {
        const f = raw[name];
        if (typeof name !== 'string' || name === '') return this.extractFail('part.' + id + '.feature');
        if (!isArrayLike(f) || Array.isArray(f)) return this.extractFail('part.' + id + '.feature.' + name);
        const axis = hasKey(f, 'axis') ? f.axis : null;
        if (typeof axis !== 'string' || axis === '') return this.extractFail('part.' + id + '.feature.' + name + '.axis');
        const at = this.units(hasKey(f, 'at') ? f.at : null);
        const es = this.units(hasKey(f, 'es') ? f.es : 0);
        const ei = this.units(hasKey(f, 'ei') ? f.ei : 0);
        if (at === null) return this.extractFail('part.' + id + '.feature.' + name + '.at');
        if (es === null || ei === null || es < ei) return this.extractFail('part.' + id + '.feature.' + name + '.tolerance');
        features[name] = { part: id, name, axis, at, es, ei };
      }
      parts[id] = features;
    }

    const mates = [];
    const warnings = [];
    const mateList = arrayValues(hasKey(assembly, 'mates') ? assembly.mates : []);
    for (let i = 0; i < mateList.length; i++) {
      const m = mateList[i];
      if (!isArrayLike(m) || Array.isArray(m)) { warnings.push('mate.' + i); continue; }
      const kind = phpStr(field(m, 'kind', 'coincident')).toLowerCase();
      if (!CHAIN_MATE_KINDS.includes(kind)) continue;

      const fa = this.featureOf(parts, hasKey(m, 'bodyA') ? m.bodyA : null, hasKey(m, 'a') ? m.a : null);
      const fb = this.featureOf(parts, hasKey(m, 'bodyB') ? m.bodyB : null, hasKey(m, 'b') ? m.b : null);
      if (fa === null) return this.extractFail('mate.' + i + '.a');
      if (fb === null) return this.extractFail('mate.' + i + '.b');
      if (fa.axis !== fb.axis) continue;

      const offset = this.units(field(m, 'offset', 0));
      const es = this.units(field(m, 'es', 0));
      const ei = this.units(field(m, 'ei', 0));
      if (offset === null || es === null || ei === null || es < ei) { warnings.push('mate.' + i); continue; }

      mates.push({
        id: isScalar(m.id) ? String(m.id) : ('m' + i),
        axis: fa.axis, ua: fa.part + '/' + fa.name, ub: fb.part + '/' + fb.name,
        nominal: offset, es, ei,
      });
    }

    const axisSet = {};
    for (const id of Object.keys(parts)) for (const name of Object.keys(parts[id])) axisSet[parts[id][name].axis] = true;
    let axes = Object.keys(axisSet);
    if (isArrayLike(options.axes)) {
      const want = {};
      for (const a of arrayValues(options.axes)) want[String(a)] = true;
      axes = axes.filter((a) => hasKey(want, a));
    }
    axes.sort();

    const min = this.units(field(options, 'target_gap_min', field(assembly, 'target_gap_min', null)));
    const max = this.units(field(options, 'target_gap_max', field(assembly, 'target_gap_max', null)));

    const chains = [];
    const seen = {};
    for (const axis of axes) {
      const edges = this.edgesForAxis(parts, mates, axis);
      for (const walk of this.findCycles(edges)) {
        const key = walk.map((w) => w[0]);
        key.sort((a, b) => a - b);
        const keyStr = key.join(',');
        if (hasKey(seen, keyStr)) continue;
        const chain = this.chainFromWalk(walk, edges, axis, min, max);
        if (chain === null) continue;
        if (hasKey(chain, 'error')) return this.extractFail(chain.error);
        seen[keyStr] = true;
        chains.push(chain);
      }
    }
    chains.sort((a, b) => {
      if (a.axis !== b.axis) return a.axis < b.axis ? -1 : 1;
      if (a.nominal !== b.nominal) return a.nominal - b.nominal;
      return a.link_count - b.link_count;
    });

    return { ok: true, error: null, axes, chains, fits: this.fitsFor(assembly, options), warnings };
  }

  /** Рёбра оси: размер детали между соседними по `at` гранями + рёбра сопряжений той же оси. */
  edgesForAxis(parts, mates, axis) {
    const edges = [];
    for (const id of Object.keys(parts)) {
      const onAxis = [];
      for (const name of Object.keys(parts[id])) {
        const f = parts[id][name];
        if (f.axis === axis) onAxis.push(f);
      }
      onAxis.sort((a, b) => (a.at !== b.at ? a.at - b.at : (a.name < b.name ? -1 : a.name > b.name ? 1 : 0)));
      for (let k = 0; k + 1 < onAxis.length; k++) {
        const a = onAxis[k];
        const b = onAxis[k + 1];
        edges.push({ kind: 'part', u: a.part + '/' + a.name, v: b.part + '/' + b.name,
          nominal: b.at - a.at, es: b.es - a.ei, ei: b.ei - a.es, part: id });
      }
    }
    for (const m of mates) {
      if (m.axis !== axis) continue;
      edges.push({ kind: 'mate', u: m.ua, v: m.ub, nominal: m.nominal, es: m.es, ei: m.ei, part: '' });
    }
    return edges;
  }

  /** Контуры как обходы `[номер ребра, откуда, куда]` (обход в глубину с меткой при заходе). */
  findCycles(edges) {
    const adj = {};
    for (let i = 0; i < edges.length; i++) {
      const e = edges[i];
      (adj[e.u] = adj[e.u] || []).push(i);
      (adj[e.v] = adj[e.v] || []).push(i);
    }
    const nodes = Object.keys(adj);
    nodes.sort();
    const depth = {};
    const parent = {};
    const cycles = [];
    for (const root of nodes) {
      if (hasKey(depth, root)) continue;
      depth[root] = 0;
      parent[root] = -1;
      this.walkTree(root, adj, edges, depth, parent, cycles);
    }
    return cycles;
  }

  walkTree(node, adj, edges, depth, parent, cycles) {
    const byIndex = adj[node].slice().sort((a, b) => a - b);
    for (const ei of byIndex) {
      if (ei === (hasKey(parent, node) ? parent[node] : -1)) continue;
      const e = edges[ei];
      const other = e.u === node ? e.v : e.u;
      if (!hasKey(depth, other)) {
        depth[other] = depth[node] + 1;
        parent[other] = ei;
        this.walkTree(other, adj, edges, depth, parent, cycles);
      } else if (depth[other] < depth[node]) {
        const walk = this.cycleWalk(node, other, parent, edges, ei);
        if (walk.length > 0) cycles.push(walk);
      }
    }
  }

  cycleWalk(from, to, parent, edges, back) {
    const walk = [];
    let cur = from;
    let guard = 0;
    while (cur !== to) {
      const ei = hasKey(parent, cur) ? parent[cur] : -1;
      if (ei < 0 || ++guard > edges.length + 1) return [];
      const e = edges[ei];
      const next = e.u === cur ? e.v : e.u;
      walk.push([ei, cur, next]);
      cur = next;
    }
    walk.push([back, to, from]);
    return walk;
  }

  /** Замыкающее звено контура; null — контур без размера детали; `{error}` — отрицательный допуск. */
  chainFromWalk(walk, edges, axis, min, max) {
    const items = [];
    let hasPart = false;
    for (const [ei, tail, head] of walk) {
      const e = edges[ei];
      const sign = (tail === e.u && head === e.v) ? 1 : -1;
      if (e.kind === 'part') hasPart = true;
      items.push({ e, sign });
    }
    if (!hasPart) return null;

    let nominal = 0;
    let mid = 0;
    let tol = 0;
    for (const it of items) {
      const e = it.e;
      nominal += it.sign * e.nominal;
      mid += it.sign * (e.es + e.ei);
      tol += e.es - e.ei;
    }
    if (tol < 0) return { error: 'link.tolerance' };
    if (nominal < 0) {
      for (const it of items) it.sign = -it.sign;
      nominal = -nominal;
      mid = -mid;
    }
    const es = Math.trunc((mid + tol) / 2);
    const ei = Math.trunc((mid - tol) / 2);

    const links = [];
    const partsList = [];
    for (const it of items) {
      const e = it.e;
      for (const end of ['u', 'v']) {
        const p = e[end].split('/')[0];
        if (p !== '' && !partsList.includes(p)) partsList.push(p);
      }
      links.push({
        kind: e.kind, part: e.part, from: e.u, to: e.v,
        nominal: this.fromUnits(e.nominal), es: this.fromUnits(e.es), ei: this.fromUnits(e.ei), sign: it.sign,
      });
    }

    const minAbs = nominal + ei;
    const maxAbs = nominal + es;
    let pass = null;
    if (min !== null || max !== null) {
      pass = (min === null || minAbs >= min) && (max === null || maxAbs <= max);
    }

    return {
      axis,
      nominal: this.fromUnits(nominal),
      es: this.fromUnits(es),
      ei: this.fromUnits(ei),
      tolerance: this.fromUnits(tol),
      min_abs: this.fromUnits(minAbs),
      max_abs: this.fromUnits(maxAbs),
      link_count: links.length,
      parts: partsList,
      links,
      target_gap_min: min === null ? null : this.fromUnits(min),
      target_gap_max: max === null ? null : this.fromUnits(max),
      pass,
    };
  }

  /** Сводка по сборочной цепи: извлечение + проверка зазора и вероятностная доля выхода (ГОСТ 16320). */
  solveAssembly(assembly, options = {}) {
    const opt = isArrayLike(options) ? options : {};
    const mode = this.mode(field(opt, 'mode', field(assembly, 'mode', null))) ?? MODE_MIN_MAX;
    const ex = this.extract(assembly, opt);
    const chains = ex.chains;
    let passed = 0;
    let failed = 0;
    let rejectKeep = 1.0;
    for (const c of chains) {
      if (c.pass === true) passed++;
      else if (c.pass === false) failed++;
      if (mode === MODE_PROBABILISTIC) {
        const pr = this.chainProbReject(c, opt);
        c.mode = mode;
        c.prob_reject = pr;
        if (pr !== null) rejectKeep *= (1.0 - pr);
      }
    }
    const min = this.units(field(opt, 'target_gap_min', field(assembly, 'target_gap_min', null)));
    const max = this.units(field(opt, 'target_gap_max', field(assembly, 'target_gap_max', null)));
    return {
      ok: ex.ok,
      error: ex.error,
      mode,
      chain_count: chains.length,
      chains,
      gap_min: min === null ? null : this.fromUnits(min),
      gap_max: max === null ? null : this.fromUnits(max),
      passed,
      failed,
      fits: this.fitsFor(assembly, opt),
      prob_reject: mode === MODE_PROBABILISTIC ? roundHalfAway((1.0 - rejectKeep) * 1e9) / 1e9 : null,
      warnings: ex.warnings,
    };
  }

  /** Вероятностная доля выхода цепи за поле mean ± t·σ; null — цепь без звеньев. */
  chainProbReject(chain, options) {
    const links = hasKey(chain, 'links') ? chain.links : null;
    if (!isArrayLike(links) || arrayValues(links).length === 0) return null;
    const input = { links: arrayValues(links), mode: MODE_PROBABILISTIC };
    for (const key of ['risk', 'scatter']) if (hasKey(options, key)) input[key] = options[key];
    const r = this.solve(input);
    return r.ok ? r.prob_reject : null;
  }

  /** Подбор посадок ГОСТ 25346/25347 из справочника по функции сопряжения; посадки по убыванию соответствия. */
  selectFits(need, catalog = []) {
    try {
      return this.selectFitsRun(isArrayLike(need) ? need : {}, isArrayLike(catalog) ? catalog : []);
    } catch (e) {
      return { ok: false, error: 'calculation error', fits: [], count: 0, warnings: [] };
    }
  }

  selectFitsRun(need, catalog) {
    const application = hasKey(need, 'application') ? phpStr(need.application).trim().toLowerCase() : '';
    const kind = hasKey(need, 'kind') ? phpStr(need.kind).trim().toLowerCase() : '';
    const hole = hasKey(need, 'hole_class') ? phpStr(need.hole_class).trim() : '';
    const shaft = hasKey(need, 'shaft_class') ? phpStr(need.shaft_class).trim() : '';
    let target = this.numOrNull(hasKey(need, 'target_clearance_um') ? need.target_clearance_um : null);
    if (target === null) {
      const targetMm = this.numOrNull(hasKey(need, 'target_clearance') ? need.target_clearance : null);
      if (targetMm !== null) target = targetMm * 1000.0;
    }
    const limit = Math.max(1, toInt(this.numOrNull(hasKey(need, 'limit') ? need.limit : null) ?? 3));

    const warnings = [];
    const candidates = [];
    const rows = arrayValues(catalog);
    for (let i = 0; i < rows.length; i++) {
      const row = rows[i];
      if (!isArrayLike(row) || Array.isArray(row)) { warnings.push('fit.' + i); continue; }
      const des = hasKey(row, 'designation') ? row.designation : null;
      if (typeof des !== 'string' || des === '') { warnings.push('fit.' + i + '.designation'); continue; }
      const min = this.numOrNull(hasKey(row, 'clearance_min_um') ? row.clearance_min_um : null);
      const max = this.numOrNull(hasKey(row, 'clearance_max_um') ? row.clearance_max_um : null);
      if (min === null || max === null || min > max) { warnings.push('fit.' + i + '.clearance'); continue; }
      const app = phpStr(hasKey(row, 'application') ? row.application : '').trim().toLowerCase();
      const h = phpStr(hasKey(row, 'hole_class') ? row.hole_class : '').trim();
      const s = phpStr(hasKey(row, 'shaft_class') ? row.shaft_class : '').trim();
      if (application !== '' && app !== application) continue;
      if (hole !== '' && hole.toLowerCase() !== h.toLowerCase()) continue;
      if (shaft !== '' && shaft.toLowerCase() !== s.toLowerCase()) continue;
      if (kind !== '' && !this.kindMatches(kind, min, max)) continue;

      const mid = (min + max) / 2.0;
      let score = (application !== '' && app === application) ? 1000.0 : 0.0;
      if (target !== null) score -= Math.abs(mid - target);
      candidates.push({
        designation: des, hole_class: h, shaft_class: s, application: app,
        hole: h, shaft: s,
        clearance_min_um: min, clearance_max_um: max, nominal_clearance_um: mid,
        score: roundHalfAway(score * 1e6) / 1e6,
      });
    }
    candidates.sort((a, b) => (b.score !== a.score)
      ? (b.score < a.score ? -1 : 1)
      : (a.designation < b.designation ? -1 : a.designation > b.designation ? 1 : 0));

    return { ok: true, error: null, fits: candidates.slice(0, limit), count: candidates.length, warnings };
  }

  /** Вид сопряжения по знаку предельных зазоров (мкм): зазор, переход, натяг. */
  kindMatches(kind, min, max) {
    switch (kind) {
      case 'clearance': case 'clear': case 'gap': return min >= 0.0;
      case 'transition': case 'trans': return min < 0.0 && max > 0.0;
      case 'interference': case 'press': case 'tight': return max <= 0.0;
      default: return true;
    }
  }

  /** Подбор посадок по запросам сборки: каталог `fits`, запросы `fit_requests` либо сопряжения с `application`. */
  fitsFor(assembly, options) {
    const catalog = hasKey(options, 'fits') ? options.fits : (hasKey(assembly, 'fits') ? assembly.fits : null);
    if (!isArrayLike(catalog) || arrayValues(catalog).length === 0) return [];
    let requests = hasKey(options, 'fit_requests') ? options.fit_requests : (hasKey(assembly, 'fit_requests') ? assembly.fit_requests : null);
    if (!isArrayLike(requests) || arrayValues(requests).length === 0) {
      requests = [];
      for (const m of arrayValues(hasKey(assembly, 'mates') ? assembly.mates : [])) {
        if (isArrayLike(m) && !Array.isArray(m) && hasKey(m, 'application')) requests.push(m);
      }
    }
    if (arrayValues(requests).length === 0) return [];
    const out = [];
    for (const req of arrayValues(requests)) {
      if (!isArrayLike(req) || Array.isArray(req)) continue;
      const sel = this.selectFits(req, arrayValues(catalog));
      if (!sel.ok) continue;
      for (const fit of sel.fits) out.push({ ...fit, requested: phpStr(hasKey(req, 'application') ? req.application : '') });
    }
    return out;
  }

  numOrNull(value) {
    if (typeof value === 'boolean' || value === null || value === undefined || !isNumeric(value)) return null;
    const n = num(value);
    return Number.isFinite(n) ? n : null;
  }
}

/** Размерная цепь: цепь (и необязательные пределы зазора) → замыкающее звено. */
export function solveTolerance(chain, gaps = null) {
  return new RitaToleranceChain().solve(chain, gaps);
}

/** Автоизвлечение 1D-цепей вдоль осей сборки из графа сопряжений (зеркало RitaToleranceChain::extract, f6-2-1). */
export function extractChains(assembly, options = {}) {
  return new RitaToleranceChain().extract(assembly, options);
}

/** Извлечение цепей и проверка замыкающего зазора сборки (зеркало RitaToleranceChain::solveAssembly). */
export function solveAssembly(assembly, options = {}) {
  return new RitaToleranceChain().solveAssembly(assembly, options);
}

/** Подбор посадки ГОСТ 25346/25347 из справочника по функции сопряжения (зеркало ::selectFits, f6-2-2). */
export function selectFits(need, catalog = []) {
  return new RitaToleranceChain().selectFits(need, catalog);
}

// ---------------------------------------------------------------------------------------------
// Маршрутизация по виду и классы-зеркала PHP
// ---------------------------------------------------------------------------------------------

/** Виды решателей зеркала: ключ — имя группы в стенде и PHP-класс. */
export const FLOW_TOL_KINDS = Object.freeze(['flow', 'tol']);

/**
 * Один вход в оба решателя по виду (для стенда сверки и общего клиента).
 * @param {string} kind 'flow' | 'tol'
 * @param {Object} input сцена сети/тепла или размерная цепь (можно `{chain, gaps}`)
 * @param {Object|null} data справочники картины мира для потока
 * @returns {Object|null}
 */
export function solveByKind(kind, input, data = null) {
  switch (kind) {
    case 'flow': return solveFlow(input, data);
    case 'tol':
      if (isArrayLike(input) && !Array.isArray(input) && hasKey(input, 'chain')) return solveTolerance(input.chain, input.gaps ?? null);
      return solveTolerance(input);
    default: return null;
  }
}

export default {
  solveFlow, solveTolerance, solveByKind, buildFlowData,
  extractChains, solveAssembly, selectFits,
  RitaFlowThermalSolver, RitaToleranceChain, DenseMatrix, FLOW_TOL_KINDS,
};
