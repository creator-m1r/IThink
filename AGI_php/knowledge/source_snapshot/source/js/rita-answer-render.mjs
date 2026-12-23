/**
 * Отрисовка богатого ответа rita-answer/1 на странице разговора (Rita/ai-engineer/36 §4; подорожка Ф9-L4, задача
 * f9-4-3). Один модуль для страницы `/rita` и для МИР 4D: документ из блоков превращается в узлы страницы —
 * текст, список, таблица, SVG-график, формула, окно 3D-сцены из программы RCL-2, код, источники и свёрнутый ход мысли.
 *
 *   renderAnswer(doc, opts)   — документ rita-answer/1 → узел (div.rita-answer) со всеми блоками;
 *   renderBlock(block, opts)  — один блок → узел;
 *   chartSvg(block, opts)     — блок графика → SVG с осями, сеткой и рядами;
 *   chartGeometry(block, opts)— числа графика (границы, точки, координаты) без DOM — для проверок;
 *   sceneFromRcl(rcl, opts)   — программа RCL-2 → рёбра тела B-Rep (настоящее ядро), для окна сцены;
 *   projectEdges(edges, opts) — рёбра в 3D → плоские линии (аксонометрия) — без DOM, для проверок;
 *   openInCad(rcl, opts)      — «открыть в МИР 4D»: передать программу в редактор;
 *   CSS / mountStyles(doc)    — оформление блоков (необязательно: хосты задают своё).
 *
 * Закон Риты «код — порядок, слова — данные» здесь про смысл ответа: подписи и столбцы приходят из блока (их
 * собрал сервер из словаря lang.answer), а этот модуль задаёт лишь порядок показа. Слова интерфейса отрисовки
 * (кнопка «открыть в МИР 4D», «ход мысли») — настройка показа, а не знание Риты: их можно заменить через opts.words.
 *
 * Модуль не трогает ни память, ни сеть: чистое преобразование документа в узлы страницы. Тяжёлое ядро B-Rep
 * подгружается только для блока 3D-модели и только когда он есть в ответе.
 */

const SVG_NS = 'http://www.w3.org/2000/svg';

/** Слова интерфейса отрисовки (не знание Риты): заменяются через opts.words. */
export const WORDS = Object.freeze({
  open_cad: 'Открыть в МИР 4D',
  scene_title: 'Сцена',
  scene_failed: 'Тело не построено — показываю программу',
  thought_summary: 'Как я думала',
  sources_trust: 'доверие',
  provenance: { verified: 'проверено', derived: 'выведено', found: 'найдено', model_proposal: 'предложение', none: '' },
});

const esc = (s) => String(s ?? '');

/** Есть ли тег среди SVG (для createElementNS). */
const SVG_TAGS = new Set(['svg', 'g', 'line', 'polyline', 'polygon', 'rect', 'circle', 'path', 'text', 'tspan', 'title', 'defs', 'marker']);

/** Узел документа: SVG — в пространстве SVG, остальное — обычный элемент. */
function makeEl(doc, tag) {
  if (SVG_TAGS.has(tag) && typeof doc.createElementNS === 'function') return doc.createElementNS(SVG_NS, tag);
  return doc.createElement(tag);
}

/** Узел с атрибутами и детьми. Дети — узлы или строки (строки становятся текстом). */
function el(doc, tag, attrs = {}, ...children) {
  const node = makeEl(doc, tag);
  for (const [k, v] of Object.entries(attrs)) {
    if (v === null || v === undefined || v === false) continue;
    if (k === 'text') node.textContent = esc(v);
    else if (k === 'class') node.setAttribute('class', esc(v));
    else node.setAttribute(k, v === true ? '' : esc(v));
  }
  for (const c of children) if (c !== null && c !== undefined && c !== false) node.append(c);
  return node;
}

/** Строка или узел — узел как есть, строка текстом. */
function text(doc, value) { return doc.createTextNode(esc(value)); }

/** Текущий документ: opts.document, иначе глобальный. */
function docOf(opts) { return opts.document ?? globalThis.document ?? null; }

/** Слова: opts.words поверх WORDS. */
function wordsOf(opts) {
  const w = opts.words ?? {};
  return { ...WORDS, ...w, provenance: { ...WORDS.provenance, ...(w.provenance ?? {}) } };
}

// ── разбор строки текста: **жирный**, *курсив*, `код` ─────
/** Разметить одну строку текста: вернуть список узлов (текст и вложенные strong/em/code). */
export function inlineNodes(doc, line) {
  const out = [];
  const re = /\*\*([^*]+)\*\*|\*([^*]+)\*|`([^`]+)`/g;
  let last = 0, m;
  while ((m = re.exec(line))) {
    if (m.index > last) out.push(text(doc, line.slice(last, m.index)));
    const tag = m[1] !== undefined ? 'strong' : m[2] !== undefined ? 'em' : 'code';
    out.push(el(doc, tag, { text: m[1] ?? m[2] ?? m[3] }));
    last = re.lastIndex;
  }
  if (last < line.length) out.push(text(doc, line.slice(last)));
  return out.length ? out : [text(doc, line)];
}

// ── блоки ─────────────────────────────────────────────────
/** Блок «текст»: абзацы по строкам, внутри — жирный, курсив, код. */
function textBlock(doc, block, opts) {
  const wrap = el(doc, 'div', { class: 'rita-answer__text' });
  for (const line of esc(block.md).split('\n')) {
    const p = el(doc, 'p', { class: 'rita-answer__p' });
    p.append(...inlineNodes(doc, line));
    wrap.append(p);
  }
  return wrap;
}

/** Блок «список»: нумерованный или маркированный. */
function listBlock(doc, block) {
  const wrap = el(doc, 'div', { class: 'rita-answer__list' });
  if (block.caption) wrap.append(el(doc, 'p', { class: 'rita-answer__caption', text: esc(block.caption) }));
  const tag = block.ordered ? 'ol' : 'ul';
  const list = el(doc, tag, { class: 'rita-answer__items' });
  for (const item of block.items ?? []) {
    const li = el(doc, 'li');
    li.append(...inlineNodes(doc, esc(item)));
    list.append(li);
  }
  wrap.append(list);
  return wrap;
}

/** Блок «таблица»: заголовок столбцов, строки значений. */
function tableBlock(doc, block) {
  const wrap = el(doc, 'div', { class: 'rita-answer__table-wrap' });
  if (block.caption) wrap.append(el(doc, 'p', { class: 'rita-answer__caption', text: esc(block.caption) }));
  const table = el(doc, 'table', { class: 'rita-answer__table' });
  const cols = block.columns ?? [];
  const head = el(doc, 'thead');
  const hrow = el(doc, 'tr');
  for (const c of cols) hrow.append(el(doc, 'th', { scope: 'col', text: esc(c) }));
  head.append(hrow);
  table.append(head);
  const body = el(doc, 'tbody');
  for (const row of block.rows ?? []) {
    const tr = el(doc, 'tr');
    const cells = Array.isArray(row) ? row : [row];
    for (let i = 0; i < Math.max(cols.length, cells.length); i += 1) tr.append(el(doc, 'td', { text: esc(cells[i] ?? '') }));
    body.append(tr);
  }
  table.append(body);
  wrap.append(table);
  return wrap;
}

/** Точки ряда графика: [[x, y], …] из list<number> или list<[x, y]>. */
export function seriesPoints(points) {
  const out = [];
  (points ?? []).forEach((p, i) => {
    if (Array.isArray(p) && p.length >= 2) out.push([Number(p[0]), Number(p[1])]);
    else if (p !== null && p !== undefined && p !== '') out.push([i, Number(p)]);
  });
  return out.filter(([x, y]) => Number.isFinite(x) && Number.isFinite(y));
}

/** Числа графика без DOM: границы, точки рядов и координаты в поле рисунка. Для проверок и отрисовки. */
export function chartGeometry(block, { width = 360, height = 200, padding = 28 } = {}) {
  const series = (block.series ?? []).map((s, i) => ({ name: esc(s?.name ?? ''), index: i, points: seriesPoints(s?.points) }));
  const all = series.flatMap((s) => s.points);
  if (!all.length) return { series, minX: 0, maxX: 0, minY: 0, maxY: 0, scaleX: 1, scaleY: 1, inner: { x: padding, y: padding, w: width - 2 * padding, h: height - 2 * padding }, width, height };
  const xs = all.map((p) => p[0]), ys = all.map((p) => p[1]);
  let minX = Math.min(...xs), maxX = Math.max(...xs), minY = Math.min(...ys), maxY = Math.max(...ys);
  if (minX === maxX) { minX -= 1; maxX += 1; }
  if (minY === maxY) { minY -= 1; maxY += 1; }
  const inner = { x: padding, y: padding, w: width - 2 * padding, h: height - 2 * padding };
  const scaleX = inner.w / (maxX - minX), scaleY = inner.h / (maxY - minY);
  const map = ([x, y]) => [inner.x + (x - minX) * scaleX, inner.y + inner.h - (y - minY) * scaleY];
  return { series: series.map((s) => ({ ...s, screen: s.points.map(map) })), minX, maxX, minY, maxY, scaleX, scaleY, inner, width, height, map };
}

/** Ось с подписью и засечками. */
function axis(doc, x1, y1, x2, y2, label) {
  const g = el(doc, 'g', { class: 'rita-chart__axis' });
  g.append(el(doc, 'line', { x1, y1, x2, y2 }));
  if (label !== undefined) g.append(el(doc, 'text', { x: x2, y: y2 + 14, 'text-anchor': 'end', text: esc(label) }));
  return g;
}

/** Блок «график»: SVG с осями, сеткой и рядами (линия, столбцы, точки). */
export function chartSvg(block, opts = {}) {
  const doc = docOf(opts);
  if (!doc) return null;
  const width = opts.width ?? 360, height = opts.height ?? 200;
  const geo = chartGeometry(block, { width, height, padding: opts.padding ?? 28 });
  const svg = el(doc, 'svg', { class: 'rita-chart', viewBox: `0 0 ${width} ${height}`, width, height, role: 'img', 'aria-label': block.caption || block.title || 'chart' });
  const { inner } = geo;
  // Сетка из четырёх линий по горизонтали.
  const grid = el(doc, 'g', { class: 'rita-chart__grid' });
  for (let i = 0; i <= 4; i += 1) {
    const y = inner.y + (inner.h * i) / 4;
    grid.append(el(doc, 'line', { x1: inner.x, y1: y, x2: inner.x + inner.w, y2: y }));
  }
  svg.append(grid);
  svg.append(axis(doc, inner.x, inner.y, inner.x, inner.y + inner.h, undefined));
  svg.append(axis(doc, inner.x, inner.y + inner.h, inner.x + inner.w, inner.y + inner.h, block.x?.label));
  const type = esc(block.type || 'line');
  const colors = ['#3d6bff', '#e0574b', '#2f9e6f', '#b06bd8', '#d99a1e'];
  const plot = el(doc, 'g', { class: 'rita-chart__plot' });
  geo.series.forEach((s, i) => {
    const color = colors[i % colors.length];
    if (type === 'bar') {
      const barW = Math.max(2, inner.w / Math.max(1, s.screen.length) * 0.6);
      for (const [x, y] of s.screen) plot.append(el(doc, 'rect', { x: x - barW / 2, y, width: barW, height: inner.y + inner.h - y, fill: color }));
    } else if (type === 'scatter') {
      for (const [x, y] of s.screen) plot.append(el(doc, 'circle', { cx: x, cy: y, r: 2.6, fill: color }));
    } else {
      const points = s.screen.map(([x, y]) => `${x},${y}`).join(' ');
      if (points) plot.append(el(doc, 'polyline', { points, fill: 'none', stroke: color, 'stroke-width': 1.6 }));
      for (const [x, y] of s.screen) plot.append(el(doc, 'circle', { cx: x, cy: y, r: 1.8, fill: color }));
    }
  });
  svg.append(plot);
  const wrap = el(doc, 'div', { class: 'rita-answer__chart' });
  if (block.caption) wrap.append(el(doc, 'p', { class: 'rita-answer__caption', text: esc(block.caption) }));
  wrap.append(svg);
  const legend = el(doc, 'ul', { class: 'rita-chart__legend' });
  geo.series.forEach((s, i) => { if (s.name) legend.append(el(doc, 'li', { text: s.name })); });
  if (geo.series.some((s) => s.name)) wrap.append(legend);
  return wrap;
}

/** Блок «формула»: сама зависимость и пояснение величин. */
function formulaBlock(doc, block) {
  const wrap = el(doc, 'div', { class: 'rita-answer__formula' });
  wrap.append(el(doc, 'code', { class: 'rita-answer__tex', text: esc(block.tex) }));
  if (block.explain) wrap.append(el(doc, 'p', { class: 'rita-answer__explain', text: esc(block.explain) }));
  return wrap;
}

/** Рёбра из сетки треугольника (positions — плоский список) — запасной путь, если грани гладкие. */
function meshEdges(mesh) {
  const p = mesh?.positions ?? [];
  const key = (a, b) => (a < b ? `${a}:${b}` : `${b}:${a}`);
  const seen = new Set(), edges = [];
  const n = p.length / 3;
  for (let t = 0; t + 8 < p.length; t += 9) {
    const tri = [t / 3, t / 3 + 1, t / 3 + 2];
    for (const [a, b] of [[tri[0], tri[1]], [tri[1], tri[2]], [tri[2], tri[0]]]) {
      if (a >= n || b >= n) continue;
      const k = key(a, b);
      if (seen.has(k)) continue;
      seen.add(k);
      edges.push([[p[a * 3], p[a * 3 + 1], p[a * 3 + 2]], [p[b * 3], p[b * 3 + 1], p[b * 3 + 2]]]);
    }
  }
  return edges;
}

/**
 * Программа RCL-2 → рёбра тела настоящего ядра B-Rep. Тяжёлые модули подгружаются здесь и только при вызове.
 * Возвращает { ok, edges, bounds, solids, kind } в миллиметрах; ошибка разбора или построения — { ok:false, error }.
 */
export async function sceneFromRcl(rcl, opts = {}) {
  const program = String(rcl ?? '').trim();
  if (program === '') return { ok: false, error: 'empty', edges: [] };
  try {
    const [{ machineryOpsFromRcl }, { dryRunPlan }, kernel] = await Promise.all([
      import('../../assets/js/cad/features/machinery-solids.mjs'),
      import('../../src/brep/ai/llm.js'),
      import('../../src/brep/tessellation/exact-mesh.js'),
    ]);
    const ops = machineryOpsFromRcl(program, { id: opts.id });
    const run = dryRunPlan(ops.operations);
    if (!run.ok) return { ok: false, error: String(run.error || 'build failed'), edges: [] };
    const edges = [];
    const min = [Infinity, Infinity, Infinity], max = [-Infinity, -Infinity, -Infinity];
    const solids = [...run.model.solids.keys()];
    for (const sid of solids) {
      let lines = kernel.featureEdges(run.model, sid, { step: opts.step });
      if (!lines.length) lines = meshEdges(kernel.meshSolid(run.model, sid, opts));
      for (const line of lines) {
        const mm = line.map((p) => [p.x * 1000, p.y * 1000, p.z * 1000]);
        edges.push(mm);
        for (const q of mm) for (let i = 0; i < 3; i += 1) { if (q[i] < min[i]) min[i] = q[i]; if (q[i] > max[i]) max[i] = q[i]; }
      }
    }
    return { ok: true, edges, bounds: Number.isFinite(min[0]) ? { min, max } : null, solids: solids.length, kind: ops.kind ?? null };
  } catch (err) {
    return { ok: false, error: String(err?.message || err), edges: [] };
  }
}

/**
 * Рёбра в 3D → плоские линии (аксонометрия) в поле рисунка. Без DOM: числа. Точки — [x, y, z].
 * Возвращает { polylines, bounds, scale, width, height }.
 */
export function projectEdges(edges, { width = 320, height = 220, padding = 14, azimuth = -0.6, elevation = 0.5 } = {}) {
  const list = (edges ?? []).filter((line) => Array.isArray(line) && line.length);
  if (!list.length) return { polylines: [], bounds: null, scale: 1, width, height };
  const ca = Math.cos(azimuth), sa = Math.sin(azimuth), ce = Math.cos(elevation), se = Math.sin(elevation);
  const proj = ([x, y, z]) => {
    const x1 = x * ca - y * sa;
    const y1 = x * sa + y * ca;
    return [x1, -(z * ce - y1 * se)];
  };
  let minX = Infinity, minY = Infinity, maxX = -Infinity, maxY = -Infinity;
  const flat = list.map((line) => line.map((p) => {
    const q = proj(p);
    if (q[0] < minX) minX = q[0];
    if (q[0] > maxX) maxX = q[0];
    if (q[1] < minY) minY = q[1];
    if (q[1] > maxY) maxY = q[1];
    return q;
  }));
  const w = maxX - minX || 1, h = maxY - minY || 1;
  const scale = Math.min((width - 2 * padding) / w, (height - 2 * padding) / h);
  const ox = padding + (width - 2 * padding - w * scale) / 2;
  const oy = padding + (height - 2 * padding - h * scale) / 2;
  const map = ([x, y]) => [ox + (x - minX) * scale, oy + (maxY - y) * scale];
  return { polylines: flat.map((line) => line.map(map)), bounds: { minX, maxX, minY, maxY }, scale, width, height };
}

/** Открыть программу RCL-2 в МИР 4D: свой обработчик, иначе событие mir:open-cad, иначе новая вкладка редактора. */
export function openInCad(rcl, opts = {}) {
  const program = String(rcl ?? '');
  if (typeof opts.onOpenCad === 'function') { opts.onOpenCad(program); return 'handler'; }
  const win = opts.window ?? globalThis;
  try { win?.localStorage?.setItem('mir.rita.open-rcl', program); } catch { /* хранилище недоступно — не мешает */ }
  try {
    if (typeof win?.CustomEvent === 'function' && typeof win?.dispatchEvent === 'function') {
      win.dispatchEvent(new win.CustomEvent('mir:open-cad', { detail: { rcl: program } }));
    }
  } catch { /* нет событий — переходим к запасному пути */ }
  if (typeof opts.open === 'function') { opts.open(program); return 'open'; }
  const url = '/sapr?rcl=' + encodeURIComponent(program);
  if (typeof win?.open === 'function') { win.open(url, '_blank'); return 'window'; }
  return 'none';
}

/** Окно 3D-сцены: программа RCL-2 строится ядром и показывается каркасом; кнопка — открыть в МИР 4D. */
function model3dBlock(doc, block, opts) {
  const words = wordsOf(opts);
  const figure = el(doc, 'figure', { class: 'rita-answer__model' });
  if (block.caption) figure.append(el(doc, 'figcaption', { class: 'rita-answer__caption', text: esc(block.caption) }));
  const scene = el(doc, 'div', { class: 'rita-scene', 'data-rita-scene': '' });
  const svg = el(doc, 'svg', { class: 'rita-scene__svg', viewBox: '0 0 320 220', width: 320, height: 220, role: 'img', 'aria-label': block.caption || words.scene_title });
  scene.append(svg);
  figure.append(scene);
  const actions = el(doc, 'div', { class: 'rita-answer__actions' });
  const button = el(doc, 'button', { type: 'button', class: 'rita-answer__open-cad', 'data-rita-open-cad': '', text: words.open_cad });
  button.addEventListener('click', () => openInCad(block.rcl, opts));
  actions.append(button);
  figure.append(actions);
  // Программу показываем сразу — человек видит её, даже если тело строится.
  const code = el(doc, 'details', { class: 'rita-answer__program' });
  code.append(el(doc, 'summary', { text: 'RCL-2' }), el(doc, 'pre', {}, el(doc, 'code', { text: esc(block.rcl) })));
  figure.append(code);

  const build = opts.buildScene ?? sceneFromRcl;
  const promise = Promise.resolve()
    .then(() => build(block.rcl, { ...opts, id: opts.id }))
    .then((sceneData) => {
      if (!sceneData || !sceneData.ok) {
        svg.replaceChildren?.();
        svg.append(el(doc, 'text', { x: 12, y: 24, class: 'rita-scene__error', text: words.scene_failed }));
        return sceneData;
      }
      const projected = projectEdges(sceneData.edges, { width: 320, height: 220, padding: opts.padding ?? 14 });
      const g = el(doc, 'g', { class: 'rita-scene__edges' });
      for (const line of projected.polylines) {
        if (line.length < 2) continue;
        g.append(el(doc, 'polyline', { points: line.map(([x, y]) => `${x.toFixed(2)},${y.toFixed(2)}`).join(' '), fill: 'none' }));
      }
      svg.replaceChildren?.();
      svg.append(g);
      return sceneData;
    })
    .catch((err) => ({ ok: false, error: String(err?.message || err) }));
  figure.ritaSceneReady = promise;
  return figure;
}

/** Блок «код»: программа или запись правил. */
function codeBlock(doc, block) {
  const wrap = el(doc, 'div', { class: 'rita-answer__code' });
  if (block.caption) wrap.append(el(doc, 'p', { class: 'rita-answer__caption', text: esc(block.caption) }));
  wrap.append(el(doc, 'pre', {}, el(doc, 'code', { class: `language-${esc(block.lang || 'text')}`, text: esc(block.text) })));
  return wrap;
}

/** Блок «источники»: заголовок, ссылка и доверие. */
function sourcesBlock(doc, block, opts) {
  const words = wordsOf(opts);
  const wrap = el(doc, 'div', { class: 'rita-answer__sources' });
  if (block.title) wrap.append(el(doc, 'p', { class: 'rita-answer__caption', text: esc(block.title) }));
  const list = el(doc, 'ul', { class: 'rita-answer__source-list' });
  for (const s of block.items ?? []) {
    const li = el(doc, 'li', { class: 'rita-answer__source' });
    const title = esc(s?.title || s?.url || '');
    if (s?.url) li.append(el(doc, 'a', { href: esc(s.url), rel: 'noreferrer noopener', target: '_blank', text: title }));
    else li.append(el(doc, 'span', { text: title }));
    if (s?.trust !== undefined && Number(s.trust) < 1) li.append(el(doc, 'span', { class: 'rita-answer__trust', text: `${words.sources_trust}: ${Number(s.trust)}` }));
    list.append(li);
  }
  wrap.append(list);
  return wrap;
}

/** Блок «свёрнутый ход мысли»: раскрывается по желанию, по умолчанию закрыт. */
function thoughtBlock(doc, block, opts) {
  const words = wordsOf(opts);
  const details = el(doc, 'details', { class: 'rita-answer__thought' });
  if (!block.collapsed) details.setAttribute('open', '');
  details.append(el(doc, 'summary', { text: esc(block.title || words.thought_summary) }));
  const list = el(doc, 'ol', { class: 'rita-answer__steps' });
  for (const s of block.steps ?? []) list.append(el(doc, 'li', { text: esc(s) }));
  details.append(list);
  return details;
}

/** Один блок документа → узел. Неизвестный вид — null (пропускается). */
export function renderBlock(block, opts = {}) {
  const doc = docOf(opts);
  if (!doc || !block || typeof block !== 'object') return null;
  switch (block.kind) {
    case 'text': return textBlock(doc, block, opts);
    case 'list': return listBlock(doc, block);
    case 'table': return tableBlock(doc, block);
    case 'chart': return chartSvg(block, opts);
    case 'formula': return formulaBlock(doc, block);
    case 'model3d': return model3dBlock(doc, block, opts);
    case 'code': return codeBlock(doc, block);
    case 'sources': return sourcesBlock(doc, block, opts);
    case 'thought': return thoughtBlock(doc, block, opts);
    default: return null;
  }
}

/** Все блоки документа → узлы (по порядку документа). */
export function renderBlocks(blocks, opts = {}) {
  const doc = docOf(opts);
  const out = [];
  for (const b of blocks ?? []) { const node = renderBlock(b, opts); if (node) out.push(node); }
  return { doc, nodes: out };
}

/** Документ rita-answer/1 → узел div.rita-answer с блоками и знаком происхождения. */
export function renderAnswer(answer, opts = {}) {
  const doc = docOf(opts);
  if (!doc) return null;
  const words = wordsOf(opts);
  const root = el(doc, 'div', { class: 'rita-answer', 'data-rita-answer': esc(answer?.schema || 'rita-answer/1') });
  const { nodes } = renderBlocks(answer?.blocks ?? [], opts);
  for (const node of nodes) root.append(node);
  const mark = words.provenance[answer?.provenance] ?? '';
  if (mark) root.append(el(doc, 'p', { class: 'rita-answer__provenance', text: mark }));
  return root;
}

/** Оформление блоков: хосты могут подключить CSS, необязательно. */
export const CSS = `
.rita-answer { display: flex; flex-direction: column; gap: 10px; }
.rita-answer__table { border-collapse: collapse; width: 100%; }
.rita-answer__table th, .rita-answer__table td { border: 1px solid currentColor; padding: 4px 8px; text-align: left; }
.rita-answer__caption { margin: 0 0 4px; font-weight: 600; }
.rita-chart { max-width: 100%; }
.rita-chart__grid line { stroke: currentColor; stroke-opacity: .15; }
.rita-chart__axis line { stroke: currentColor; stroke-opacity: .6; }
.rita-answer__tex { display: block; padding: 6px 8px; font-size: 1.05em; }
.rita-scene { background: rgba(0,0,0,.03); border-radius: 8px; }
.rita-scene__edges polyline { stroke: #3d6bff; stroke-width: 1; }
.rita-answer__thought summary { cursor: pointer; }
`;

/** Подключить оформление один раз. */
export function mountStyles(doc = globalThis.document) {
  if (!doc || doc.getElementById?.('rita-answer-style')) return null;
  const style = doc.createElement('style');
  style.id = 'rita-answer-style';
  style.textContent = CSS;
  (doc.head ?? doc.documentElement)?.append(style);
  return style;
}
