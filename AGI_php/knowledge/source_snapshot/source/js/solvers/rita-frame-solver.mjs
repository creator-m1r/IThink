/**
 * Плоская стержневая рама методом перемещений (МКЭ) — клиентское зеркало PHP-решателя
 * RitaFrameSolver (Rita/docs/84-ENG-SOLVERS.md, ai-engineer/04, 15, 21). Общий код страницы: сайт,
 * приложение для компьютера, телефон. Сцена {nodes, elements, supports, loads, gravity, material,
 * masses, deflection_limit, excitation_frequency} в мм, Н, МПа; степени свободы узла — ux, uy, rz.
 *
 * Балка Тимошенко: задан сдвиг (`G` — МПа, `As` — мм²), жёсткости делятся на (1 + Φ), Φ = 12·E·I/(G·As·L²);
 * сдвига нет — Φ = 0. Собственный вес включается при плотности `rho` (кг/мм³) и векторе гравитации сцены
 * `gravity` (мм/с², число — вниз по −y): ρ·A·g/1000 даёт распределённую нагрузку. Шарнир на конце стержня
 * снимается статической конденсацией до сборки. Глобальная матрица решается своим Холецким; детектор
 * механизма — по норме своей строки (ai-engineer/15, L-236).
 *
 * Проверки предельных состояний (f3-2-3) собираются после решения, если у стержня есть `yield`/`Ry` (МПа) и
 * момент сопротивления `W`/`Wy` (мм³): Мизес, устойчивость сжатого стержня, прогиб, отстройка f₁. Первая
 * частота — обратными итерациями с сокращением Гайяна безмассовых поворотов. Подбор профиля из справочника
 * (`profile`, `design`) остаётся только в PHP — клиенту он не нужен.
 *
 * Ответ обязан совпадать с PHP до 1e-6 (ai-engineer/12, Эшелон B).
 *
 * Использование:
 *   import { solveFrame, RitaFrameSolver } from './rita-frame-solver.mjs';
 *   const answer = solveFrame(scene);
 */

const DOF = Object.freeze(['ux', 'uy', 'rz']);

/** 1 Н = 1000 кг·мм/с²; собственный вес собирается в Н/мм из ρ·A·g, где g в мм/с². */
const GRAVITY = 1000.0;

/** Приведённая длина по закреплению стержня, если явная `mu` не задана. */
const MU = Object.freeze({ pinned: 1.0, 'fixed-free': 2.0, 'fixed-fixed': 0.5, 'fixed-pinned': 0.7 });

/** Число из любого значения: отсутствие и мусор — ноль (как (float) в PHP). */
function num(value) {
  const x = Number(value);
  return Number.isFinite(x) ? x : 0;
}

/** Неотрицательное число входа: мусор и отрицательные значения дают запасное значение (как positive()). */
function positive(value, fallback = 0.0) {
  if (typeof value === 'boolean' || value === null || value === undefined || value === '') return fallback;
  const x = Number(value);
  return Number.isFinite(x) && x > 0.0 ? x : fallback;
}

/** Целый индекс узла: дробное усекается, отсутствие — минус один (как (int) в PHP). */
function toInt(value) {
  if (value === undefined || value === null) return -1;
  const x = Number(value);
  return Number.isFinite(x) ? Math.trunc(x) : -1;
}

/** Пустой ответ-отказ с кодом места (без деления на ноль и без выдумок). */
function fail(error) {
  return {
    ok: false,
    mechanism: null,
    displacements: [],
    reactions: [],
    forces: [],
    max_moment: 0.0,
    max_deflection: 0.0,
    error,
  };
}

/** Вектор гравитации сцены в мм/с²: число — вниз по −y, пара [gx, gy] — как есть; нет — гравитации нет. */
function gravityVector(scene) {
  const g = scene ? scene.gravity : undefined;
  if (g === undefined || g === null) return null;
  if (Array.isArray(g)) return [num(g[0]), num(g[1])];
  return [0.0, -num(g)];
}

/** Коэффициент сдвига Тимошенко Φ = 12·E·I/(G·As·L²); G и As не заданы — 0 (балка Эйлера — Бернулли). */
function shearFactor(el, E, I, L) {
  const G = num(el.G);
  const As = num(el.As);
  if (G <= 0.0 || As <= 0.0) return 0.0;
  return (12.0 * E * I) / (G * As * L * L);
}

/** Распределённая нагрузка собственного веса в местных осях: [p по x, q по y] в Н/мм, либо null. */
function selfWeight(el, gravity, A, c, s) {
  const rho = num(el.rho);
  if (rho <= 0.0) return [0.0, 0.0];
  if (gravity === null) return null;
  const wx = (rho * A * gravity[0]) / GRAVITY;
  const wy = (rho * A * gravity[1]) / GRAVITY;
  return [wx * c + wy * s, -wx * s + wy * c];
}

/** Локальная матрица жёсткости 6×6 (балка Тимошенко) в плоском Float64Array(36). */
function localStiffness(E, A, I, L, phi) {
  const ea = (E * A) / L;
  const l2 = L * L;
  const l3 = l2 * L;
  const den = 1.0 + phi;
  const a = (12.0 * E * I) / (den * l3);
  const b = (6.0 * E * I) / (den * l2);
  const c = ((4.0 + phi) * E * I) / (den * L);
  const d = ((2.0 - phi) * E * I) / (den * L);
  return Float64Array.from([
    ea, 0.0, 0.0, -ea, 0.0, 0.0,
    0.0, a, b, 0.0, -a, b,
    0.0, b, c, 0.0, -b, d,
    -ea, 0.0, 0.0, ea, 0.0, 0.0,
    0.0, -a, -b, 0.0, a, -b,
    0.0, b, d, 0.0, -b, c,
  ]);
}

/** Эквивалентные узловые силы равномерной нагрузки: осевая p и поперечная q (Н/мм). */
function distributedLoad(p, q, L) {
  const f = new Float64Array(6);
  const px = (p * L) / 2.0;
  const py = (q * L) / 2.0;
  const m = (q * L * L) / 12.0;
  f[0] = px;
  f[1] = py;
  f[2] = m;
  f[3] = px;
  f[4] = py;
  f[5] = -m;
  return f;
}

/** Индексы освобождённых локальных степеней свободы: i → 0..2, j → 3..5, без повторов, по возрастанию. */
function releasedIndices(releases) {
  const out = [];
  const ends = [['i', 0], ['j', 3]];
  for (const [end, base] of ends) {
    const list = releases[end] ?? [];
    for (const dof of list) {
      const k = DOF.indexOf(String(dof));
      if (k >= 0) out.push(base + k);
    }
  }
  const unique = Array.from(new Set(out));
  unique.sort((x, y) => x - y);
  return unique;
}

/**
 * Статическая конденсация освобождённой степени свободы: K_ab − K_ar·K_rb/K_rr, затем её строка и
 * столбец — нули. Симметрия матрицы сохраняется, деления на ноль нет (порог 1e-30, ai-engineer/15).
 */
function condense(k, released, f) {
  for (const r of released) {
    const pivot = k[r * 6 + r];
    if (Math.abs(pivot) < 1e-30) continue;
    if (f !== null) {
      const fr = f[r];
      for (let a = 0; a < 6; a++) if (a !== r) f[a] -= (k[a * 6 + r] * fr) / pivot;
      f[r] = 0.0;
    }
    for (let a = 0; a < 6; a++) {
      if (a === r) continue;
      for (let b = 0; b < 6; b++) {
        if (b === r) continue;
        k[a * 6 + b] -= (k[a * 6 + r] * k[r * 6 + b]) / pivot;
      }
    }
    for (let a = 0; a < 6; a++) {
      k[r * 6 + a] = 0.0;
      k[a * 6 + r] = 0.0;
    }
  }
}

/** Переход глобальные → локальные: u_l = c·ux + s·uy, v_l = −s·ux + c·uy, θ_l = rz (плоский 6×6). */
function transform(c, s) {
  const T = new Float64Array(36);
  T[0] = c; T[1] = s;
  T[6] = -s; T[7] = c;
  T[14] = 1.0;
  T[21] = c; T[22] = s;
  T[27] = -s; T[28] = c;
  T[35] = 1.0;
  return T;
}

/** Транспонирование квадратной плоской матрицы n×n. */
function transpose(m, n) {
  const out = new Float64Array(n * n);
  for (let i = 0; i < n; i++) {
    for (let j = 0; j < n; j++) out[j * n + i] = m[i * n + j];
  }
  return out;
}

/** Умножение квадратных плоских матриц n×n (порядок суммирования — как в PHP, ради сверки). */
function matMul(a, b, n) {
  const out = new Float64Array(n * n);
  for (let i = 0; i < n; i++) {
    for (let j = 0; j < n; j++) {
      let sum = 0.0;
      for (let k = 0; k < n; k++) sum += a[i * n + k] * b[k * n + j];
      out[i * n + j] = sum;
    }
  }
  return out;
}

/** Умножение плоской матрицы n×n на вектор длины n. */
function matVec(m, v, n) {
  const out = new Float64Array(n);
  for (let i = 0; i < n; i++) {
    let sum = 0.0;
    for (let k = 0; k < n; k++) sum += m[i * n + k] * v[k];
    out[i] = sum;
  }
  return out;
}

/** Подматрица по списку индексов (как RitaDenseMatrix::subarray). */
function subarray(K, n, indices) {
  const m = indices.length;
  const out = new Float64Array(m * m);
  for (let a = 0; a < m; a++) {
    for (let b = 0; b < m; b++) out[a * m + b] = K[indices[a] * n + indices[b]];
  }
  return out;
}

/**
 * Холецкий K = L·Lᵀ для плотной плоской матрицы n×n. Диагональ меньше или равна 1e-12 от нормы своей
 * строки до исключения — механизм: возвращается индекс негодной степени свободы, деления на ноль нет
 * (L-236: порог безразмерный, от нормы строки, а не от общего максимума матрицы).
 * @returns {[Float64Array|null, number|null]}
 */
function cholesky(K, n) {
  const rowNorm = new Float64Array(n);
  for (let i = 0; i < n; i++) {
    let norm = 0.0;
    for (let j = 0; j < n; j++) norm = Math.max(norm, Math.abs(K[i * n + j]));
    rowNorm[i] = Math.max(1.0, norm);
  }
  const L = new Float64Array(n * n);
  for (let i = 0; i < n; i++) {
    for (let j = 0; j <= i; j++) {
      let sum = K[i * n + j];
      for (let k = 0; k < j; k++) sum -= L[i * n + k] * L[j * n + k];
      if (i === j) {
        if (sum <= 1e-12 * rowNorm[i]) return [null, i];
        L[i * n + i] = Math.sqrt(sum);
      } else {
        if (L[j * n + j] === 0.0) return [null, j];
        L[i * n + j] = sum / L[j * n + j];
      }
    }
  }
  return [L, null];
}

/** Решение L·Lᵀ·x = b прямым и обратным ходом по готовому множителю L. */
function choleskySolve(L, b, n) {
  const y = new Float64Array(n);
  for (let i = 0; i < n; i++) {
    let sum = b[i];
    for (let k = 0; k < i; k++) sum -= L[i * n + k] * y[k];
    y[i] = sum / L[i * n + i];
  }
  const x = new Float64Array(n);
  for (let i = n - 1; i >= 0; i--) {
    let sum = y[i];
    for (let k = i + 1; k < n; k++) sum -= L[k * n + i] * x[k];
    x[i] = sum / L[i * n + i];
  }
  return x;
}

/** Обнуление численного мусора ниже 1e-12 — как clean() в PHP, ради совпадения ответов. */
function clean(value) {
  return Math.abs(value) < 1e-12 ? 0.0 : value;
}

/**
 * Детерминированный несимметричный начальный вектор обратных итераций (как startVector в PHP):
 * линейный конгруэнтный датчик с постоянным зерном даёт повторяемый старт без источника случайности.
 */
function startVector(n) {
  const x = new Float64Array(n);
  let seed = 0x2545F491;
  for (let i = 0; i < n; i++) {
    seed = (Math.imul(seed, 1103515245) + 12345) & 0x7fffffff;
    x[i] = 1.0 + (seed % 1000) / 1000.0;
  }
  return x;
}

/** Частное Рэлея λ = (xᵀ·K·x)/(xᵀ·M·x) при диагональной M; null при нулевом знаменателе. */
function rayleighQuotient(K, mass, x, n) {
  const kx = matVec(K, x, n);
  let num = 0.0;
  let den = 0.0;
  for (let i = 0; i < n; i++) {
    num += x[i] * kx[i];
    den += x[i] * mass[i] * x[i];
  }
  if (den === 0.0) return null;
  return num / den;
}

/** Первая собственная частота пары (K, M) методом обратных итераций с частным Рэлея; null — отказ. */
function inverseFirstFrequency(K, mass, n) {
  const [L, bad] = cholesky(K, n);
  if (bad !== null) return null;
  const x = startVector(n);
  let lambda = 0.0;
  for (let it = 1; it <= 200; it++) {
    const mx = new Float64Array(n);
    for (let i = 0; i < n; i++) mx[i] = mass[i] * x[i];
    const z = choleskySolve(L, mx, n);
    let mn = 0.0;
    for (let i = 0; i < n; i++) mn += z[i] * mass[i] * z[i];
    mn = Math.sqrt(Math.max(mn, 0.0));
    if (mn <= 0.0) return null;
    for (let i = 0; i < n; i++) x[i] = z[i] / mn;
    const next = rayleighQuotient(K, mass, x, n);
    if (next === null) return null;
    if (it > 1 && Math.abs(next - lambda) <= 1e-12 * Math.max(1.0, Math.abs(next))) {
      lambda = next;
      break;
    }
    lambda = next;
  }
  return Math.sqrt(Math.max(lambda, 0.0)) / (2.0 * Math.PI);
}

/**
 * Первая собственная частота f₁ (Гц): массы `masses` узлов (кг) и `mass`/`rho` стержней; безмассовые
 * степени свободы поворота конденсируются статически (сокращение Гайяна). Нет масс — null.
 */
function firstFrequency(scene, K, ndof, freeDofs, elements) {
  const mass = new Float64Array(ndof);
  for (const element of elements) {
    const m = element.mass > 0.0 ? element.mass : element.rho * element.A * element.L;
    if (m <= 0.0) continue;
    for (const a of [0, 1]) {
      mass[3 * element.i + a] += m / 2.0;
      mass[3 * element.j + a] += m / 2.0;
    }
  }
  const nodeMass = scene && scene.masses && typeof scene.masses === 'object' ? scene.masses : {};
  for (const [key, value] of Object.entries(nodeMass)) {
    const node = toInt(key);
    const m = positive(value);
    if (node < 0 || 3 * node + 1 >= ndof || m <= 0.0) continue;
    mass[3 * node] += m;
    mass[3 * node + 1] += m;
  }

  const dynamic = [];
  const stat = [];
  for (const d of freeDofs) {
    if (mass[d] > 0.0) dynamic.push(d);
    else stat.push(d);
  }
  if (dynamic.length === 0) return null;

  const m = dynamic.length;
  const Kdd = subarray(K, ndof, dynamic);
  const Mdiag = new Float64Array(m);
  for (let a = 0; a < m; a++) Mdiag[a] = mass[dynamic[a]] / GRAVITY;

  if (stat.length > 0) {
    const Kss = subarray(K, ndof, stat);
    const [L, bad] = cholesky(Kss, stat.length);
    if (bad !== null) return null;
    const columns = [];
    for (let b = 0; b < m; b++) {
      const rhs = new Float64Array(stat.length);
      for (let r = 0; r < stat.length; r++) rhs[r] = K[stat[r] * ndof + dynamic[b]];
      columns.push(choleskySolve(L, rhs, stat.length));
    }
    for (let a = 0; a < m; a++) {
      for (let b = 0; b < m; b++) {
        let sum = 0.0;
        for (let p = 0; p < stat.length; p++) sum += K[dynamic[a] * ndof + stat[p]] * columns[b][p];
        Kdd[a * m + b] -= sum;
      }
    }
  }

  return inverseFirstFrequency(Kdd, Mdiag, m);
}

/** φ(λ̄) по формуле СП 16.13330 (табличная кривая центрального сжатия). */
function bucklingPhi(lambdaBar, yieldStress, elastic) {
  if (lambdaBar <= 0.4) return 1.0;
  const phi = 1.0 - (0.073 - (5.53 * yieldStress) / elastic * lambdaBar) * lambdaBar * lambdaBar;
  return phi > 0.0 ? phi : 0.0;
}

/** Приведённая длина: явная `mu`, имя закрепления `end` или оценка по шарнирам на концах. */
function muOf(el) {
  const mu = positive(el.mu);
  if (mu > 0.0) return mu;
  const end = String(el.end ?? '');
  if (Object.prototype.hasOwnProperty.call(MU, end)) return MU[end];
  const releases = el.releases ?? {};
  const i = (releases.i ?? []).map(String).includes('rz');
  const j = (releases.j ?? []).map(String).includes('rz');
  if (i && j) return 1.0;
  if (i || j) return 0.7;
  return 1.0;
}

/** Единая запись проверки предельного состояния (ai-engineer/15, раздел 1). */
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

/** Проверка прочности по Мизесу: максимум по трём сечениям стержня (начало, середина, конец). */
function misesCheck(element, force, index) {
  const resistance = element.resistance;
  const yieldStress = element.yield;
  if (resistance <= 0.0 || yieldStress <= 0.0) return null;

  const axial = Math.abs(force.N) / element.A;
  const shearArea = element.shear_area > 0.0 ? element.shear_area : element.A;
  let best = 0.0;
  let station = 0;
  let normal = 0.0;
  let shear = 0.0;
  for (const k of [0, 1, 2]) {
    const sigma = axial + Math.abs(force.M[k]) / resistance;
    const tau = Math.abs(force.Q[k]) / shearArea;
    const equivalent = Math.sqrt(sigma * sigma + 3.0 * tau * tau);
    if (equivalent >= best) {
      best = equivalent;
      station = k;
      normal = sigma;
      shear = tau;
    }
  }

  const limit = (yieldStress * element.gamma_c) / element.required;
  const safety = best > 0.0 ? limit / best : null;
  return checkItem(`elem_${index}_mises`, 'stress_mises', `frame.element_${index}`, best, limit, safety,
    element.required, best <= limit, 'sp16.13330.2017/8.2.1',
    '\\sigma_{eq}=\\sqrt{(N/A+M/W)^2+3(Q/A_s)^2}\\le R_y\\gamma_c',
    {
      governing_vars: ['N', 'M', 'Q', 'A', 'W', 'As'],
      section: ['start', 'mid', 'end'][station],
      normal_stress: clean(normal),
      shear_stress: clean(shear),
      section_modulus: resistance,
      yield: yieldStress,
    });
}

/** Проверка устойчивости сжатого стержня: гибкость, условная гибкость и φ по кривой СП 16.13330. */
function bucklingCheck(element, force, index) {
  const compression = -force.N;
  if (compression < 1.0) return null;
  const yieldStress = element.yield;
  const area = element.A;
  const inertia = element.I;
  const elastic = element.E;
  if (yieldStress <= 0.0 || area <= 0.0 || inertia <= 0.0 || elastic <= 0.0) return null;

  const effective = element.mu * element.L;
  const radius = Math.sqrt(inertia / area);
  const slenderness = effective / radius;
  const lambdaBar = slenderness * Math.sqrt(yieldStress / elastic);
  const phi = bucklingPhi(lambdaBar, yieldStress, elastic);
  const euler = (Math.PI * Math.PI * elastic * inertia) / (effective * effective);
  const capacity = phi * area * yieldStress * element.gamma_c;
  const limit = capacity / element.required;
  const safety = compression > 0.0 ? limit / compression : null;
  return checkItem(`elem_${index}_buckling`, 'buckling', `frame.element_${index}`, compression, limit, safety,
    element.required, compression <= limit, 'sp16.13330.2017/7.1.3',
    '|N|\\le\\varphi(\\bar\\lambda)AR_y\\gamma_c, \\bar\\lambda=\\lambda\\sqrt{R_y/E}',
    {
      governing_vars: ['N', 'L', 'I', 'A', 'Ry', 'mu'],
      slenderness: clean(slenderness),
      lambda_bar: clean(lambdaBar),
      phi: clean(phi),
      pcr_euler: clean(euler),
      capacity: clean(capacity),
      mu: clean(element.mu),
      yield: yieldStress,
    });
}

/**
 * Проверки предельных состояний по посчитанным усилиям: Мизес и устойчивость по стержню, прогиб рамы,
 * отстройка первой частоты от частоты возбуждения. Нет данных о сечении — проверка не выдумывается.
 */
function limitChecks(scene, elements, forces, maxDeflection, frequency, gammaC, required) {
  const checks = [];
  elements.forEach((element, e) => {
    const force = forces[e] ?? null;
    if (force === null) return;
    const mises = misesCheck(element, force, e);
    if (mises !== null) checks.push(mises);
    const buckling = bucklingCheck(element, force, e);
    if (buckling !== null) checks.push(buckling);
  });

  const deflectionLimit = positive(scene.deflection_limit);
  if (deflectionLimit > 0.0) {
    checks.push(checkItem('frame_deflection', 'deflection', 'frame', maxDeflection, deflectionLimit,
      maxDeflection > 0.0 ? deflectionLimit / maxDeflection : null, 1.0, maxDeflection <= deflectionLimit,
      'sp20.13330.2016', '\\delta_{max} \\le [\\delta]',
      { governing_vars: ['delta_max', 'delta_limit'], deflection_mm: clean(maxDeflection) }));
  }

  const excitation = positive(scene.excitation_frequency);
  if (frequency !== null && excitation > 0.0) {
    const margin = Math.abs(frequency / excitation - 1.0);
    const need = positive(scene.resonance_margin ?? 0.3, 0.3);
    checks.push(checkItem('frame_resonance', 'resonance', 'frame', margin, need,
      need > 0.0 ? margin / need : null, 1.0, margin >= need, 'sp20.13330.2016',
      '\\left|f_1/f_{exc} - 1\\right| \\ge 0.3',
      {
        governing_vars: ['frequency', 'excitation_frequency'],
        frequency_hz: clean(frequency),
        excitation_hz: excitation,
      }));
  }
  return checks;
}

/**
 * Расчёт плоской стержневой рамы методом перемещений.
 * @param {{nodes:Array,elements:Array,supports?:Array,loads?:Array,gravity?:number|Array,
 *          material?:Object,masses?:Object,deflection_limit?:number,excitation_frequency?:number,
 *          resonance_margin?:number,gamma_c?:number,required_safety?:number,checks?:boolean}} scene
 * @returns {{ok:boolean,mechanism:(null|{node:number,dof:string}),displacements:Array,reactions:Array,
 *           forces:Array,max_moment:number,max_deflection:number,frequency?:number,checks?:Array,error:(null|string)}}
 */
export function solveFrame(scene) {
  if (!scene || typeof scene !== 'object') return fail('no_nodes');
  const nodes = Array.isArray(scene.nodes) ? scene.nodes : [];
  const n = nodes.length;
  if (n === 0) return fail('no_nodes');

  const gravity = gravityVector(scene);
  const material = scene.material && typeof scene.material === 'object' && !Array.isArray(scene.material) ? scene.material : {};
  const gammaC = positive(scene.gamma_c ?? material.gamma_c ?? 1.0, 1.0);
  const required = positive(scene.required_safety ?? material.required_safety ?? 1.0, 1.0);
  const requireChecks = Boolean(scene.checks);

  const ndof = 3 * n;
  const K = new Float64Array(ndof * ndof);
  const F = new Float64Array(ndof);
  const elements = [];

  const sceneElements = Array.isArray(scene.elements) ? scene.elements : [];
  for (const el of sceneElements) {
    const i = toInt(el.i);
    const j = toInt(el.j);
    if (i < 0 || i >= n || j < 0 || j >= n || i === j) return fail('element.nodes');
    const dx = num(nodes[j][0]) - num(nodes[i][0]);
    const dy = num(nodes[j][1]) - num(nodes[i][1]);
    const L = Math.hypot(dx, dy);
    if (L <= 0.0) return fail('element.length');
    const E = num(el.E ?? material.E);
    const A = num(el.A);
    const I = num(el.I);
    if (E <= 0.0 || A <= 0.0 || I <= 0.0) return fail('element.section');

    const yieldStress = positive(el.yield ?? el.Ry ?? el.sigma_y ?? material.yield);
    const resistance = positive(el.W ?? el.Wy ?? material.W ?? material.Wy);
    if (requireChecks && (yieldStress <= 0.0 || resistance <= 0.0)) return fail('check.section');

    const c = dx / L;
    const s = dy / L;
    const phi = shearFactor(el, E, I, L);
    const kl = localStiffness(E, A, I, L, phi);

    const q = num(el.q);
    const weight = selfWeight(el, gravity, A, c, s);
    if (weight === null) return fail('gravity');
    const qTotal = q + weight[1];
    const fl = distributedLoad(weight[0], qTotal, L);

    condense(kl, releasedIndices(el.releases ?? {}), fl);
    const T = transform(c, s);
    const inner = matMul(kl, T, 6);
    const kg = matMul(transpose(T, 6), inner, 6);
    const map = [3 * i, 3 * i + 1, 3 * i + 2, 3 * j, 3 * j + 1, 3 * j + 2];
    for (let a = 0; a < 6; a++) {
      for (let b = 0; b < 6; b++) K[map[a] * ndof + map[b]] += kg[a * 6 + b];
    }
    const fg = matVec(transpose(T, 6), fl, 6);
    for (let a = 0; a < 6; a++) F[map[a]] += fg[a];
    elements.push({
      i, j, L, q: qTotal, T, k: kl, f: fl, map, E, A, I, yield: yieldStress, resistance,
      shear_area: positive(el.As ?? A, A), mu: muOf(el), rho: positive(el.rho ?? material.rho),
      mass: positive(el.mass), gamma_c: positive(el.gamma_c ?? gammaC, gammaC),
      required: positive(el.required_safety ?? required, required),
    });
  }

  const loads = Array.isArray(scene.loads) ? scene.loads : [];
  for (const load of loads) {
    const node = toInt(load.node);
    if (node < 0 || node >= n) return fail('load.node');
    F[3 * node] += num(load.fx);
    F[3 * node + 1] += num(load.fy);
    F[3 * node + 2] += num(load.mz);
  }

  const fixed = new Uint8Array(ndof);
  const supports = Array.isArray(scene.supports) ? scene.supports : [];
  for (const support of supports) {
    const node = toInt(support.node);
    if (node < 0 || node >= n) return fail('support.node');
    for (const dof of support.fix ?? []) {
      const k = DOF.indexOf(String(dof));
      if (k < 0) return fail('support.dof');
      fixed[3 * node + k] = 1;
    }
  }

  const free = [];
  for (let d = 0; d < ndof; d++) if (!fixed[d]) free.push(d);

  const U = new Float64Array(ndof);
  let mechanism = null;

  // Степень свободы без жёсткости и без нагрузки ни на что не влияет (свободный поворот шарнирной
  // опоры): её не решаем. Та же степень с нагрузкой — незакреплённое движение, то есть механизм.
  // Порог — от нормы своей строки, а не от общего максимума: величины строк разной размерности.
  const solve = [];
  for (const d of free) {
    let row = 0.0;
    for (const e of free) row = Math.max(row, Math.abs(K[d * ndof + e]));
    if (row <= 1e-12 * Math.max(1.0, Math.abs(K[d * ndof + d]))) {
      if (Math.abs(F[d]) > 0.0) {
        mechanism = { node: Math.floor(d / 3), dof: DOF[d % 3] };
        break;
      }
      continue;
    }
    solve.push(d);
  }

  if (mechanism === null && solve.length > 0) {
    const m = solve.length;
    const Kff = new Float64Array(m * m);
    const ff = new Float64Array(m);
    for (let a = 0; a < m; a++) {
      ff[a] = F[solve[a]];
      for (let b = 0; b < m; b++) Kff[a * m + b] = K[solve[a] * ndof + solve[b]];
    }
    const [Lmat, bad] = cholesky(Kff, m);
    if (bad !== null) {
      const d = solve[bad];
      mechanism = { node: Math.floor(d / 3), dof: DOF[d % 3] };
    } else {
      const uf = choleskySolve(Lmat, ff, m);
      for (let a = 0; a < m; a++) U[solve[a]] = uf[a];
    }
  }

  const displacements = [];
  for (let node = 0; node < n; node++) {
    displacements.push([clean(U[3 * node]), clean(U[3 * node + 1]), clean(U[3 * node + 2])]);
  }

  if (mechanism !== null) {
    return {
      ok: false,
      mechanism,
      displacements,
      reactions: Array.from({ length: n }, () => [0.0, 0.0, 0.0]),
      forces: [],
      max_moment: 0.0,
      max_deflection: 0.0,
      error: null,
    };
  }

  // Реакция — невязка K·u − F в закреплённых степенях свободы.
  const reactions = Array.from({ length: n }, () => [0.0, 0.0, 0.0]);
  for (let d = 0; d < ndof; d++) {
    if (!fixed[d]) continue;
    let r = 0.0;
    for (let e = 0; e < ndof; e++) r += K[d * ndof + e] * U[e];
    reactions[Math.floor(d / 3)][d % 3] = clean(r - F[d]);
  }

  const forces = [];
  let maxMoment = 0.0;
  for (const element of elements) {
    const d = new Float64Array(6);
    for (let a = 0; a < 6; a++) d[a] = U[element.map[a]];
    const dl = matVec(element.T, d, 6);
    const fl = matVec(element.k, dl, 6);
    for (let a = 0; a < 6; a++) fl[a] -= element.f[a];
    const m0 = -fl[2];
    const m2 = fl[5];
    const q = element.q;
    const L = element.L;
    const m1 = (m0 + m2) / 2.0 - (q * L * L) / 8.0;
    const shear = (m0 - m2) / L;
    const q0 = shear + (q * L) / 2.0;
    const qm = shear;
    const q2 = shear - (q * L) / 2.0;
    forces.push({
      N: clean(fl[3]),
      M: [clean(m0), clean(m1), clean(m2)],
      Q: [clean(q0), clean(qm), clean(q2)],
    });
    for (const moment of [m0, m1, m2]) maxMoment = Math.max(maxMoment, Math.abs(moment));
  }

  let maxDeflection = 0.0;
  for (const u of displacements) maxDeflection = Math.max(maxDeflection, Math.hypot(u[0], u[1]));

  const frequency = firstFrequency(scene, K, ndof, solve, elements);
  const checks = limitChecks(scene, elements, forces, maxDeflection, frequency, gammaC, required);

  const answer = {
    ok: true,
    mechanism: null,
    displacements,
    reactions,
    forces,
    max_moment: clean(maxMoment),
    max_deflection: clean(maxDeflection),
    error: null,
  };
  if (frequency !== null) answer.frequency = clean(frequency);
  if (checks.length > 0) answer.checks = checks;
  return answer;
}

/**
 * Класс-зеркало PHP RitaFrameSolver: та же точка входа solve(scene). Подбор профиля из справочника
 * (`profile`, `design`) остаётся только в PHP; клиенту сечение приходит числами.
 */
export class RitaFrameSolver {
  solve(scene) {
    return solveFrame(scene);
  }
}

export default solveFrame;
