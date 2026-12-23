#!/usr/bin/env node
// Лаборатория Риты: собеседники на локальных моделях (Ollama) разговаривают с Ритой, оценивают каждый ответ, а Рита
// учится в общении (временная память rita_learn). Страница — две колонки (gpt-oss:20b и qwen2.5:3b): тема, режим,
// число ходов, запуск и остановка, живая лента; журнал всех сессий; очередь обучения.
//   node Rita/tools/rita-lab.mjs [--port=8790]   →   http://127.0.0.1:8790
import http from 'node:http';
import { spawn, spawnSync, execFileSync } from 'node:child_process';
import { readdirSync, readFileSync, writeFileSync, existsSync, mkdirSync, openSync, appendFileSync, rmSync } from 'node:fs';
import path from 'node:path';

const PORT = Number((process.argv.find((a) => a.startsWith('--port=')) || '').slice(7) || 8790);
const LAB = path.join('Rita', 'var', 'lab');
const RUNS = path.join(LAB, 'runs');
mkdirSync(RUNS, { recursive: true });
// Места собеседников: «модель/роль»; по умолчанию — лёгкая модель в двух ролях, чтобы не перегружать ноутбук.
const SEATS = (process.env.RITA_LAB_SEATS || 'qwen2.5:3b/teacher,qwen2.5:3b/tester').split(',').map((x) => { const [model, mode] = x.split('/'); return { model, mode: mode || 'tester' }; });
const MODELS = [...new Set(SEATS.map((x) => x.model))];

const json = (res, code, body) => { res.writeHead(code, { 'Content-Type': 'application/json; charset=utf-8' }); res.end(JSON.stringify(body)); };
const body = (req) => new Promise((ok) => { let s = ''; req.on('data', (c) => { s += c; }); req.on('end', () => { try { ok(JSON.parse(s || '{}')); } catch { ok({}); } }); });
const safeId = (id) => /^[\w.-]{1,80}$/.test(String(id || '')) ? String(id) : null;

function runs() {
  return readdirSync(RUNS).filter((f) => f.endsWith('.json')).map((f) => {
    try { return JSON.parse(readFileSync(path.join(RUNS, f), 'utf8')); } catch { return null; }
  }).filter(Boolean).sort((a, b) => String(b.updated).localeCompare(String(a.updated)));
}

// Пресортировка опыта (Rita/tools/learn-sort.php): не чаще раза в минуту, перед показом очереди обучения.
let sortedAt = 0, shelves = null;
function sortLearn(exportFile) {
  const db = path.join(LAB, 'brain.sqlite');
  if (!existsSync(db) || (!exportFile && Date.now() - sortedAt < 60000)) return shelves;
  try {
    shelves = JSON.parse(execFileSync('php', ['Rita/tools/learn-sort.php', `--db=${db}`, '--json', ...(exportFile ? [`--export=${exportFile}`] : [])],
      { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: path.join(LAB, 'memory') } }));
    sortedAt = Date.now();
  } catch {}
  return shelves;
}

function learn() {
  const db = path.join(LAB, 'brain.sqlite');
  if (!existsSync(db)) return [];
  sortLearn();
  const code = `$p = new PDO('sqlite:' . $argv[1]); try { echo json_encode($p->query("SELECT kind, text, status, seen, suggest, context, last_at FROM rita_learn ORDER BY seen DESC, last_at DESC LIMIT 2000")->fetchAll(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE); } catch (Throwable $e) { echo '[]'; }`;
  try { return JSON.parse(execFileSync('php', ['-r', code, db], { encoding: 'utf8' })); } catch { return []; }
}

const FILL = path.join(LAB, 'fill'); mkdirSync(FILL, { recursive: true });
const QUEUE_FILE = path.join(FILL, 'queue.txt');
let aliceChild = null;
let gamesChild = null;
let quizChild = null;
let chronChild = null;
let parseChild = null;
let courseChild = null;
let mathChild = null;
let teachChild = null;
let buildChild = null;
// Алиса строит картину мира напрямую (alice-build.mjs, D-231l): область за областью, запись сразу, свой файл.
const spawnBuild = () => spawn('node', ['Rita/tools/alice-build.mjs', '--model=alice'], { stdio: ['ignore', openSync(path.join(FILL, 'build.out'), 'a'), openSync(path.join(FILL, 'build.out'), 'a')] });
// Рита учит Алису (rita-teaches.mjs, D-230l): урок, проверка ученицы, оценка преподавания, вопрос ученика.
const spawnTeach = () => spawn('node', ['Rita/tools/rita-teaches.mjs', '--model=alice'], { stdio: ['ignore', openSync(path.join(FILL, 'teach.out'), 'a'), openSync(path.join(FILL, 'teach.out'), 'a')] });
// Курс математики (alice-math.mjs, D-222a): тренировка по видам задач, задачи Алисы, знания картины мира.
const spawnMath = () => spawn('node', ['Rita/tools/alice-math.mjs', '--model=alice'], { stdio: ['ignore', openSync(path.join(FILL, 'math.out'), 'a'), openSync(path.join(FILL, 'math.out'), 'a')] });
// Номер процесса — в файле: перезапущенная лаборатория видит курс, запущенный прежней, и не поднимает второй.
const pidAlive = (f) => { try { const pid = Number(readFileSync(f, 'utf8')); return pid > 0 && process.kill(pid, 0); } catch { return false; } };
const spawnCourse = () => { const c = spawn('node', ['Rita/tools/alice-course.mjs', '--model=alice'], { stdio: ['ignore', openSync(path.join(FILL, 'course.out'), 'a'), openSync(path.join(FILL, 'course.out'), 'a')] }); writeFileSync(path.join(LAB, 'course', 'pid'), String(c.pid)); return c; };
const spawnParse = () => spawn('node', ['Rita/tools/alice-parse.mjs', '--model=alice'], { stdio: ['ignore', openSync(path.join(FILL, 'parse.out'), 'a'), openSync(path.join(FILL, 'parse.out'), 'a')] });
const helperJson = (cmd, data = {}) => { try { return JSON.parse(execFileSync('php', ['Rita/tools/fill-helper.php', cmd, JSON.stringify(data), `--db=${path.join(LAB, 'brain.sqlite')}`], { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: path.join(LAB, 'memory') }, maxBuffer: 1 << 26 })); } catch { return null; } };
const spawnChron = () => spawn('node', ['Rita/tools/alice-chronicle.mjs', '--model=alice'], { stdio: ['ignore', openSync(path.join(FILL, 'chronicle.out'), 'a'), openSync(path.join(FILL, 'chronicle.out'), 'a')] });
const up = (c) => !!c && c.exitCode === null && c.signalCode === null;
// Процесс жив: не завершился и не убит сигналом (у убитого сигналом exitCode остаётся null).
const childAlive = () => !!aliceChild && aliceChild.exitCode === null && aliceChild.signalCode === null;
// Непрерывное обучение: флаг fill/auto.json. Пока он включён и кнопку «Остановить» не нажимали, упавший процесс
// обучения перезапускается, а после перезапуска лаборатории обучение продолжается с места.
const readAuto = () => { try { return JSON.parse(readFileSync(path.join(FILL, 'auto.json'), 'utf8')); } catch { return { on: false }; } };
const saveAuto = (x) => writeFileSync(path.join(FILL, 'auto.json'), JSON.stringify({ ...x, updated: new Date().toISOString() }));
const alive = (pid) => { try { return !!pid && process.kill(pid, 0); } catch { return false; } };
const teachPid = () => { try { return JSON.parse(readFileSync(path.join(FILL, 'teach.json'), 'utf8')).pid; } catch { return null; } };
function startAuto(cfg) {
  if ((childAlive()) || alive(teachPid())) return { running: true };
  try { rmSync(path.join(FILL, 'stop')); } catch {}
  saveAuto({ on: true, ...cfg, restarts: cfg.restarts || 0 });
  // Ускоренный режим (alice-fast.mjs, D-221a): два запроса к модели на понятие, темы — из памяти Риты и рассказов.
  const args = cfg.mode === 'fast' ? ['Rita/tools/alice-fast.mjs', `--layers=${cfg.layers || 0}`, `--lanes=${cfg.lanes || 4}`, '--verify', '--model=alice']
    : ['Rita/tools/alice-teach.mjs', `--layers=${cfg.layers || 0}`, `--mode=${cfg.mode || 'story'}`, `--lanes=${cfg.lanes || 8}`, '--model=alice'];
  aliceChild = spawn('node', args,
    { stdio: ['ignore', openSync(path.join(FILL, 'alice.out'), 'a'), openSync(path.join(FILL, 'alice.out'), 'a')] });
  return { running: true };
}
// Сторож теста: включён кнопкой (quiz/on), не остановлен, а процесса нет — поднять снова.
setInterval(() => {
  const dir = path.join(LAB, 'quiz');
  if (!existsSync(path.join(dir, 'on')) || existsSync(path.join(dir, 'stop')) || (quizChild && quizChild.exitCode === null && quizChild.signalCode === null)) return;
  appendFileSync(path.join(FILL, 'live.jsonl'), JSON.stringify({ at: new Date().toISOString(), who: 'система', kind: 'topic', text: 'Тест прервался — перезапускаю' }) + '\n');
  quizChild = spawn('node', ['Rita/tools/alice-quiz.mjs', '--model=alice'], { stdio: ['ignore', openSync(path.join(FILL, 'quiz.out'), 'a'), openSync(path.join(FILL, 'quiz.out'), 'a')] });
}, 30000);
// Сторож летописи — так же: включена кнопкой (chronicle/on), не остановлена, а процесса нет.
setInterval(() => {
  const dir = path.join(LAB, 'chronicle');
  if (!existsSync(path.join(dir, 'on')) || existsSync(path.join(dir, 'stop')) || up(chronChild)) return;
  appendFileSync(path.join(FILL, 'live.jsonl'), JSON.stringify({ at: new Date().toISOString(), who: 'система', kind: 'topic', text: 'Летопись прервалась — перезапускаю' }) + '\n');
  chronChild = spawnChron();
}, 30000);
// Сторож курса — так же (course/on).
setInterval(() => {
  const dir = path.join(LAB, 'course');
  if (!existsSync(path.join(dir, 'on')) || existsSync(path.join(dir, 'stop')) || up(courseChild) || pidAlive(path.join(dir, 'pid'))) return;
  appendFileSync(path.join(FILL, 'live.jsonl'), JSON.stringify({ at: new Date().toISOString(), who: 'система', kind: 'topic', text: 'Курс прервался — перезапускаю' }) + '\n');
  courseChild = spawnCourse();
}, 30000);
// Сторож стройки Алисы — так же (build/on).
setInterval(() => {
  const dir = path.join(LAB, 'build');
  if (!existsSync(path.join(dir, 'on')) || existsSync(path.join(dir, 'stop')) || up(buildChild)) return;
  appendFileSync(path.join(FILL, 'live.jsonl'), JSON.stringify({ at: new Date().toISOString(), who: 'система', kind: 'topic', text: 'Стройка Алисы прервалась — перезапускаю' }) + '\n');
  buildChild = spawnBuild();
}, 30000);
// Сторож уроков Риты — так же (teach/on).
setInterval(() => {
  const dir = path.join(LAB, 'teach');
  if (!existsSync(path.join(dir, 'on')) || existsSync(path.join(dir, 'stop')) || up(teachChild)) return;
  appendFileSync(path.join(FILL, 'live.jsonl'), JSON.stringify({ at: new Date().toISOString(), who: 'система', kind: 'topic', text: 'Уроки Риты прервались — перезапускаю' }) + '\n');
  teachChild = spawnTeach();
}, 30000);
// Сторож математики — так же (math/on).
setInterval(() => {
  const dir = path.join(LAB, 'math');
  if (!existsSync(path.join(dir, 'on')) || existsSync(path.join(dir, 'stop')) || up(mathChild)) return;
  appendFileSync(path.join(FILL, 'live.jsonl'), JSON.stringify({ at: new Date().toISOString(), who: 'система', kind: 'topic', text: 'Математика прервалась — перезапускаю' }) + '\n');
  mathChild = spawnMath();
}, 30000);
// Сторож разбора — так же (parse/on).
setInterval(() => {
  const dir = path.join(LAB, 'parse');
  if (!existsSync(path.join(dir, 'on')) || existsSync(path.join(dir, 'stop')) || up(parseChild)) return;
  appendFileSync(path.join(FILL, 'live.jsonl'), JSON.stringify({ at: new Date().toISOString(), who: 'система', kind: 'topic', text: 'Разбор прервался — перезапускаю' }) + '\n');
  parseChild = spawnParse();
}, 30000);
// Сторож: обучение включено, кнопку не нажимали, а процесса нет (упал, лаборатория перезапускалась) — запустить снова.
setInterval(() => {
  const a = readAuto();
  if (!a.on || existsSync(path.join(FILL, 'stop')) || (childAlive()) || alive(teachPid())) return;
  appendFileSync(path.join(FILL, 'live.jsonl'), JSON.stringify({ at: new Date().toISOString(), who: 'система', kind: 'topic', text: 'Обучение не идёт, а его не останавливали — перезапускаю' }) + '\n');
  startAuto({ ...a, restarts: (a.restarts || 0) + 1 });
}, 30000);
const readQueue = () => existsSync(QUEUE_FILE) ? readFileSync(QUEUE_FILE, 'utf8').split('\n').map((x) => x.trim()).filter(Boolean) : [];
function aliceState() {
  let state = null; try { state = JSON.parse(readFileSync(path.join(FILL, 'state.json'), 'utf8')); } catch {}
  const running = !!(childAlive()) || alive(teachPid());
  if (state && state.status === 'running' && !running) state.status = 'остановлена';
  const log = readdirSync(FILL).filter((f) => f.endsWith('.jsonl')).sort().flatMap((f) => readFileSync(path.join(FILL, f), 'utf8').split('\n').filter(Boolean).map((l) => { try { return JSON.parse(l); } catch { return null; } }).filter(Boolean));
  const done = new Set(log.map((r) => r.name));
  return { running, state, queue: readQueue().filter((x) => !done.has(x)), log: log.slice(-80).reverse() };
}

function selfKnowledge(args) {
  const db = path.join(LAB, 'brain.sqlite');
  if (!existsSync(db)) return null;
  try {
    return JSON.parse(spawnSync('php', ['Rita/tools/self-knowledge.php', `--db=${db}`, ...args],
      { encoding: 'utf8', maxBuffer: 64 << 20, env: { ...process.env, RITA_MEMORY_DIR: path.join(LAB, 'memory') } }).stdout || 'null');
  } catch { return null; }
}

http.createServer(async (req, res) => {
  const url = new URL(req.url, 'http://x');
  if (req.method === 'GET' && url.pathname === '/') { res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' }); return res.end(PAGE); }
  if (req.method === 'GET' && url.pathname === '/api/runs') return json(res, 200, { models: MODELS, seats: SEATS, runs: runs() });
  if (req.method === 'GET' && url.pathname === '/api/run') {
    const id = safeId(url.searchParams.get('id'));
    if (!id) return json(res, 400, { error: 'id' });
    const file = path.join(RUNS, `${id}.jsonl`);
    const lines = existsSync(file) ? readFileSync(file, 'utf8').split('\n').filter(Boolean).map((l) => JSON.parse(l)) : [];
    const from = Number(url.searchParams.get('from') || 0);
    let state = null; try { state = JSON.parse(readFileSync(path.join(RUNS, `${id}.json`), 'utf8')); } catch {}
    return json(res, 200, { state, lines: lines.slice(from), total: lines.length });
  }
  if (req.method === 'GET' && url.pathname === '/api/learn') { const rows = learn(); return json(res, 200, { rows, shelves }); }
  // Алиса — учитель прямой записи (Rita/tools/alice-fill.mjs): очередь понятий, пуск, остановка, ход работы.
  if (req.method === 'GET' && url.pathname === '/api/alice') return json(res, 200, aliceState());
  // Переписка Риты и Алисы: живая лента шагов (Rita/var/lab/fill/live.jsonl) и страница /alice.
  if (req.method === 'GET' && url.pathname === '/alice') { res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' }); return res.end(CHAT_PAGE); }
  if (req.method === 'GET' && url.pathname === '/api/alice/live') {
    const file = path.join(FILL, 'live.jsonl');
    const lines = existsSync(file) ? readFileSync(file, 'utf8').split('\n').filter(Boolean) : [];
    const from = Math.max(0, Number(url.searchParams.get('from')) || Math.max(0, lines.length - 300));
    const st = aliceState();
    let teach = null; try { teach = JSON.parse(readFileSync(path.join(FILL, 'teach.json'), 'utf8')); } catch {}
    // Места обучения: сумма по story-<i>.json (или одно story.json).
    const lanes = readdirSync(FILL).filter((f) => /^story(-\d+)?\.json$/.test(f)).map((f) => { try { return JSON.parse(readFileSync(path.join(FILL, f), 'utf8')); } catch { return null; } }).filter((x) => x && x.status === 'running');
    const story = lanes.length ? { done: lanes.reduce((a, x) => a + (x.done || 0), 0), asked: lanes.reduce((a, x) => a + (x.asked || 0), 0), taught: lanes.reduce((a, x) => a + (x.taught || 0), 0), places: lanes.length, current: lanes.map((x) => x.current).filter(Boolean) } : null;
    // Последний экзамен слоя (alice-exam.mjs → fill/exam.json); экзамена ещё не было — null.
    let exam = null; try { const e = JSON.parse(readFileSync(path.join(FILL, 'exam.json'), 'utf8')); exam = { at: e.at, passed: e.passed, statements_ok: e.statements_ok }; } catch {}
    return json(res, 200, { total: lines.length, events: lines.slice(from).map((l) => { try { return JSON.parse(l); } catch { return null; } }).filter(Boolean), running: st.running, state: st.state, queue: st.queue.length, teach, story, exam });
  }
  if (req.method === 'POST' && url.pathname === '/api/alice/queue') {
    const b = await body(req);
    let add = String(b.names || '').split(/[\n,;]+/).map((x) => x.trim().toLowerCase()).filter((x) => /^[а-яё -]{2,60}$/.test(x));
    if (b.gaps) { try { add = add.concat(JSON.parse(execFileSync('php', ['Rita/tools/fill-helper.php', 'gaps', JSON.stringify({ limit: Number(b.limit) || 30 }), `--db=${path.join(LAB, 'brain.sqlite')}`], { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: path.join(LAB, 'memory') } }))); } catch {} }
    const have = new Set(readQueue());
    const fresh = [...new Set(add)].filter((x) => !have.has(x));
    if (fresh.length) appendFileSync(QUEUE_FILE, fresh.join('\n') + '\n');
    return json(res, 200, { added: fresh });
  }
  if (req.method === 'POST' && url.pathname === '/api/alice/start') {
    if (childAlive()) return json(res, 200, { running: true });
    try { rmSync(path.join(FILL, 'stop')); } catch {}
    aliceChild = spawn('node', ['Rita/tools/alice-fill.mjs', `--queue=${QUEUE_FILE}`, '--model=alice'],
      { stdio: ['ignore', openSync(path.join(FILL, 'alice.out'), 'a'), openSync(path.join(FILL, 'alice.out'), 'a')] });
    return json(res, 200, { running: true });
  }
  // Автономное обучение слоями (Rita/tools/alice-teach.mjs): обход картины мира → темы → проход → снова.
  if (req.method === 'POST' && url.pathname === '/api/alice/auto') {
    const b = await body(req);
    return json(res, 200, startAuto({ mode: ['direct', 'fast'].includes(b.mode) ? b.mode : 'story', lanes: Math.max(1, Math.min(8, Number(b.lanes) || (b.mode === 'fast' ? 4 : 8))), layers: Math.max(0, Math.min(1000, Number(b.layers) || 0)) }));
  }
  // Игры-испытания (alice-games.mjs): кроссворд и восстановление предложений — отдельный процесс, своя кнопка.
  if (req.method === 'POST' && url.pathname === '/api/games/start') {
    if (gamesChild && gamesChild.exitCode === null && gamesChild.signalCode === null) return json(res, 200, { running: true });
    try { rmSync(path.join(LAB, 'games', 'stop')); } catch {}
    gamesChild = spawn('node', ['Rita/tools/alice-games.mjs', '--model=alice'], { stdio: ['ignore', openSync(path.join(FILL, 'games.out'), 'a'), openSync(path.join(FILL, 'games.out'), 'a')] });
    return json(res, 200, { running: true });
  }
  if (req.method === 'POST' && url.pathname === '/api/games/stop') { mkdirSync(path.join(LAB, 'games'), { recursive: true }); writeFileSync(path.join(LAB, 'games', 'stop'), '1'); return json(res, 200, { stopping: true }); }
  // Тест (alice-quiz.mjs): Алиса спрашивает о незнакомом с вариантами, Рита выбирает — своя кнопка «Тест».
  if (req.method === 'POST' && url.pathname === '/api/quiz/start') {
    if (quizChild && quizChild.exitCode === null && quizChild.signalCode === null) return json(res, 200, { running: true });
    try { rmSync(path.join(LAB, 'quiz', 'stop')); } catch {}
    writeFileSync(path.join(LAB, 'quiz', 'on'), '1');
    quizChild = spawn('node', ['Rita/tools/alice-quiz.mjs', '--model=alice'], { stdio: ['ignore', openSync(path.join(FILL, 'quiz.out'), 'a'), openSync(path.join(FILL, 'quiz.out'), 'a')] });
    return json(res, 200, { running: true });
  }
  if (req.method === 'POST' && url.pathname === '/api/quiz/stop') { mkdirSync(path.join(LAB, 'quiz'), { recursive: true }); writeFileSync(path.join(LAB, 'quiz', 'stop'), '1'); try { rmSync(path.join(LAB, 'quiz', 'on')); } catch {} return json(res, 200, { stopping: true }); }
  // Летопись (alice-chronicle.mjs): пять непрерывных потоков рассказа Алисы, Рита читает и сверяет — кнопка «Летопись».
  if (req.method === 'POST' && url.pathname === '/api/chronicle/start') {
    mkdirSync(path.join(LAB, 'chronicle'), { recursive: true });
    try { rmSync(path.join(LAB, 'chronicle', 'stop')); } catch {}
    writeFileSync(path.join(LAB, 'chronicle', 'on'), '1');
    if (!up(chronChild)) chronChild = spawnChron();
    return json(res, 200, { running: true });
  }
  if (req.method === 'POST' && url.pathname === '/api/chronicle/stop') { mkdirSync(path.join(LAB, 'chronicle'), { recursive: true }); writeFileSync(path.join(LAB, 'chronicle', 'stop'), '1'); try { rmSync(path.join(LAB, 'chronicle', 'on')); } catch {} return json(res, 200, { stopping: true }); }
  if (req.method === 'GET' && url.pathname === '/api/chronicle') { try { return json(res, 200, JSON.parse(readFileSync(path.join(LAB, 'chronicle', 'state.json'), 'utf8'))); } catch { return json(res, 200, {}); } }
  // Разбор рассказов в три варианта и проверка самоизученного (alice-parse.mjs) — кнопка «Разбор».
  if (req.method === 'POST' && url.pathname === '/api/parse/start') {
    mkdirSync(path.join(LAB, 'parse'), { recursive: true });
    try { rmSync(path.join(LAB, 'parse', 'stop')); } catch {}
    writeFileSync(path.join(LAB, 'parse', 'on'), '1');
    if (!up(parseChild)) parseChild = spawnParse();
    return json(res, 200, { running: true });
  }
  if (req.method === 'POST' && url.pathname === '/api/parse/stop') { mkdirSync(path.join(LAB, 'parse'), { recursive: true }); writeFileSync(path.join(LAB, 'parse', 'stop'), '1'); try { rmSync(path.join(LAB, 'parse', 'on')); } catch {} return json(res, 200, { stopping: true }); }
  // Курс (alice-course.mjs): циклы «десять лекций — укомплектование — ревизия — пересказ» — кнопка «Курс».
  // Курс и разбор оба занимают Алису: включённый курс останавливает разбор.
  if (req.method === 'POST' && url.pathname === '/api/course/start') {
    mkdirSync(path.join(LAB, 'course'), { recursive: true }); mkdirSync(path.join(LAB, 'parse'), { recursive: true });
    try { rmSync(path.join(LAB, 'course', 'stop')); } catch {}
    writeFileSync(path.join(LAB, 'course', 'on'), '1');
    writeFileSync(path.join(LAB, 'parse', 'stop'), '1'); try { rmSync(path.join(LAB, 'parse', 'on')); } catch {}
    if (!up(courseChild) && !pidAlive(path.join(LAB, 'course', 'pid'))) courseChild = spawnCourse();
    return json(res, 200, { running: true });
  }
  if (req.method === 'POST' && url.pathname === '/api/course/stop') { mkdirSync(path.join(LAB, 'course'), { recursive: true }); writeFileSync(path.join(LAB, 'course', 'stop'), '1'); try { rmSync(path.join(LAB, 'course', 'on')); } catch {} return json(res, 200, { stopping: true }); }
  // Алиса строит (alice-build.mjs) — кнопка «Алиса строит»; состояние — build/state.json.
  if (req.method === 'POST' && url.pathname === '/api/build/start') {
    mkdirSync(path.join(LAB, 'build'), { recursive: true });
    try { rmSync(path.join(LAB, 'build', 'stop')); } catch {}
    writeFileSync(path.join(LAB, 'build', 'on'), '1');
    if (!up(buildChild)) buildChild = spawnBuild();
    return json(res, 200, { running: true });
  }
  if (req.method === 'POST' && url.pathname === '/api/build/stop') { mkdirSync(path.join(LAB, 'build'), { recursive: true }); writeFileSync(path.join(LAB, 'build', 'stop'), '1'); try { rmSync(path.join(LAB, 'build', 'on')); } catch {} return json(res, 200, { stopping: true }); }
  if (req.method === 'GET' && url.pathname === '/api/build') { try { return json(res, 200, JSON.parse(readFileSync(path.join(LAB, 'build', 'state.json'), 'utf8'))); } catch { return json(res, 200, {}); } }
  // Рита учит Алису (rita-teaches.mjs) — кнопка «Рита учит»; состояние — teach/state.json.
  if (req.method === 'POST' && url.pathname === '/api/teach/start') {
    mkdirSync(path.join(LAB, 'teach'), { recursive: true });
    try { rmSync(path.join(LAB, 'teach', 'stop')); } catch {}
    writeFileSync(path.join(LAB, 'teach', 'on'), '1');
    if (!up(teachChild)) teachChild = spawnTeach();
    return json(res, 200, { running: true });
  }
  if (req.method === 'POST' && url.pathname === '/api/teach/stop') { mkdirSync(path.join(LAB, 'teach'), { recursive: true }); writeFileSync(path.join(LAB, 'teach', 'stop'), '1'); try { rmSync(path.join(LAB, 'teach', 'on')); } catch {} return json(res, 200, { stopping: true }); }
  if (req.method === 'GET' && url.pathname === '/api/teach') { try { return json(res, 200, JSON.parse(readFileSync(path.join(LAB, 'teach', 'state.json'), 'utf8'))); } catch { return json(res, 200, {}); } }
  // Математика (alice-math.mjs) — кнопка «Математика»; состояние — math/state.json.
  if (req.method === 'POST' && url.pathname === '/api/math/start') {
    mkdirSync(path.join(LAB, 'math'), { recursive: true });
    try { rmSync(path.join(LAB, 'math', 'stop')); } catch {}
    writeFileSync(path.join(LAB, 'math', 'on'), '1');
    if (!up(mathChild)) mathChild = spawnMath();
    return json(res, 200, { running: true });
  }
  if (req.method === 'POST' && url.pathname === '/api/math/stop') { mkdirSync(path.join(LAB, 'math'), { recursive: true }); writeFileSync(path.join(LAB, 'math', 'stop'), '1'); try { rmSync(path.join(LAB, 'math', 'on')); } catch {} return json(res, 200, { stopping: true }); }
  if (req.method === 'GET' && url.pathname === '/api/math') { try { return json(res, 200, JSON.parse(readFileSync(path.join(LAB, 'math', 'state.json'), 'utf8'))); } catch { return json(res, 200, {}); } }
  if (req.method === 'GET' && url.pathname === '/api/course') { try { return json(res, 200, JSON.parse(readFileSync(path.join(LAB, 'course', 'state.json'), 'utf8'))); } catch { return json(res, 200, {}); } }
  // Журнал слабых мест Риты: сводка по видам ошибок и страница /weak.
  if (req.method === 'GET' && url.pathname === '/api/weak') return json(res, 200, { kinds: helperJson('weak_stats') || [], course: (() => { try { return JSON.parse(readFileSync(path.join(LAB, 'course', 'state.json'), 'utf8')); } catch { return null; } })(), parse: (() => { try { return JSON.parse(readFileSync(path.join(LAB, 'parse', 'state.json'), 'utf8')); } catch { return null; } })() });
  // Пересказы курса (D-187m): что Рита поняла по теме, ответ Алисы и итог — из живой ленты, свежие первыми.
  if (req.method === 'GET' && url.pathname === '/api/retell') {
    const out = [];
    try {
      const lines = readFileSync(path.join(FILL, 'live.jsonl'), 'utf8').trim().split('\n').slice(-6000);
      const open = {};
      for (const l of lines) {
        let r; try { r = JSON.parse(l); } catch { continue; }
        if (!String(r.concept || '').startsWith('курс ')) continue;
        const k = `${r.run}|${r.concept}`;
        if (r.who === 'Рита' && String(r.text).startsWith('Пересказываю')) { open[k] = { at: r.at, topic: r.concept.replace(/^курс (\d+): /, ''), cycle: Number((r.concept.match(/^курс (\d+)/) || [])[1]), text: String(r.text).replace(/^Пересказываю, что поняла:\n/, ''), verdict: '', result: '' }; out.push(open[k]); }
        else if (open[k] && r.who === 'Алиса' && !open[k].verdict) open[k].verdict = String(r.text);
        else if (open[k] && r.who === 'Рита' && String(r.text).startsWith('Пересказ:')) { open[k].result = String(r.text); delete open[k]; }
      }
    } catch {}
    return json(res, 200, out.reverse().slice(0, Number(url.searchParams.get('n')) || 40));
  }
  // Экзамен (D-188m): история прогонов и ответы последнего — страница /exam.
  if (req.method === 'GET' && url.pathname === '/api/exam') return json(res, 200, helperJson('exam_history', { last: true }) || {});
  if (req.method === 'GET' && url.pathname === '/exam') { res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' }); return res.end(EXAM_PAGE); }
  if (req.method === 'GET' && url.pathname === '/retell') { res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' }); return res.end(RETELL_PAGE); }
  if (req.method === 'GET' && url.pathname === '/weak') { res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' }); return res.end(WEAK_PAGE); }
  // Что включено сейчас — чтобы кнопки после перезагрузки страницы показывали правду.
  if (req.method === 'GET' && url.pathname === '/api/modes') {
    const st = (d) => { try { return JSON.parse(readFileSync(path.join(LAB, d, 'state.json'), 'utf8')); } catch { return null; } };
    return json(res, 200, { build: up(buildChild) || existsSync(path.join(LAB, 'build', 'on')), teach: up(teachChild) || existsSync(path.join(LAB, 'teach', 'on')), math: up(mathChild) || existsSync(path.join(LAB, 'math', 'on')), quiz: up(quizChild) || existsSync(path.join(LAB, 'quiz', 'on')), games: up(gamesChild), chronicle: up(chronChild) || existsSync(path.join(LAB, 'chronicle', 'on')), parse: up(parseChild) || existsSync(path.join(LAB, 'parse', 'on')), course: up(courseChild) || pidAlive(path.join(LAB, 'course', 'pid')) || existsSync(path.join(LAB, 'course', 'on')), quizState: st('quiz'), chronicleState: st('chronicle') });
  }
  if (req.method === 'POST' && url.pathname === '/api/alice/stop') { writeFileSync(path.join(FILL, 'stop'), '1'); saveAuto({ ...readAuto(), on: false }); return json(res, 200, { stopping: true }); }
  if (req.method === 'GET' && url.pathname === '/api/alice/unclear') { try { return json(res, 200, JSON.parse(readFileSync(path.join(FILL, 'unclear.json'), 'utf8'))); } catch { return json(res, 200, {}); } }
  // Самоизученное (Rita/tools/self-knowledge.php): что Рита записала себе сама — утвердить или извлечь.
  if (req.method === 'GET' && url.pathname === '/api/self') return json(res, 200, { rows: selfKnowledge(['--json']) || [] });
  if (req.method === 'POST' && (url.pathname === '/api/self/approve' || url.pathname === '/api/self/remove')) {
    const ids = [].concat((await body(req)).ids || []).map(String).filter((x) => /^(rel|concept|told):/.test(x)).slice(0, 500);
    if (!ids.length) return json(res, 400, { error: 'ids' });
    return json(res, 200, { done: selfKnowledge([url.pathname.endsWith('approve') ? 'approve' : 'remove', ...ids, '--by=owner', '--json']) });
  }
  if (req.method === 'POST' && url.pathname === '/api/export') {
    const file = path.join(LAB, 'candidates.md');
    sortLearn(file);
    return json(res, 200, { file, shelves, text: existsSync(file) ? readFileSync(file, 'utf8') : '' });
  }
  if (req.method === 'POST' && url.pathname === '/api/start') {
    const b = await body(req);
    const model = MODELS.includes(b.model) ? b.model : MODELS[0];
    const mode = b.mode === 'teacher' ? 'teacher' : 'tester';
    const turns = Math.max(1, Math.min(500, Number(b.turns) || 20));
    const topic = String(b.topic || '').replace(/[\n\r]/g, ' ').slice(0, 300);
    const id = `${new Date().toISOString().replace(/[:.]/g, '-').slice(0, 19)}-${model.replace(/\W+/g, '')}-${mode}`;
    const child = spawn('node', ['Rita/tools/rita-sparring.mjs', `--model=${model}`, `--mode=${mode}`, `--turns=${turns}`, `--run=${id}`, ...(topic ? [`--topic=${topic}`] : [])],
      { detached: true, stdio: ['ignore', openSync(path.join(RUNS, `${id}.out`), 'a'), openSync(path.join(RUNS, `${id}.out`), 'a')] });
    child.unref();
    return json(res, 200, { id });
  }
  if (req.method === 'POST' && url.pathname === '/api/stop') {
    const id = safeId((await body(req)).id);
    if (!id) return json(res, 400, { error: 'id' });
    writeFileSync(path.join(RUNS, `${id}.stop`), '1');
    return json(res, 200, { ok: true });
  }
  json(res, 404, { error: 'нет такого пути' });
}).listen(PORT, '127.0.0.1', () => {
  console.log(`Лаборатория Риты: http://127.0.0.1:${PORT}`);
  // Обучение не останавливали кнопкой — продолжить после перезапуска лаборатории (процессы прежнего запуска — дождаться).
  // (сторож ниже продолжит обучение, если его не останавливали кнопкой)
});

const EXAM_PAGE = `<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Экзамен Риты</title><style>
:root{--bg:#0f1220;--panel:#171b2e;--line:#2a3050;--text:#e8eaf6;--muted:#9aa0c3;--ok:#5fd39a;--unk:#f2c46b;--err:#ff7a7a}
@media (prefers-color-scheme:light){:root{--bg:#f4f5fb;--panel:#fff;--line:#dde0ee;--text:#1b1e2e;--muted:#5d6280;--ok:#16794a;--unk:#a86b00;--err:#b42318}}
*{box-sizing:border-box}body{margin:0;font:15px/1.45 system-ui,-apple-system,"Segoe UI",sans-serif;background:var(--bg);color:var(--text);padding:16px;max-width:1100px;margin:0 auto}
h1{font-size:18px;margin:0 0 4px}h2{font-size:15px;margin:16px 0 6px}.muted{color:var(--muted);font-size:13px}a{color:inherit}
table{border-collapse:collapse;width:100%;font-size:14px}td,th{border-bottom:1px solid var(--line);padding:5px 6px;text-align:left;vertical-align:top}th{color:var(--muted);font-weight:500}
.ok{color:var(--ok)}.unknown{color:var(--unk)}.wrong{color:var(--err)}.num{font-variant-numeric:tabular-nums;text-align:right}.wrap{overflow-x:auto}
</style></head><body><h1>Экзамен Риты</h1><div class="muted">200 постоянных вопросов (восемь видов по 25), эталоны написаны независимо от Алисы. A (104) — отложенные: курс их не учит, мера переноса; B (96) — курс проходит их темы, мера учёбы. Прогон — после каждого цикла курса. <a href="/retell">Пересказы</a> · <a href="/weak">Слабые места</a></div>
<h2>Прогоны</h2><div class="wrap"><table id="h"></table></div><h2>Последний прогон: неверные и «не знаю»</h2><div class="wrap"><table id="l"></table></div>
<script>
const esc=(x)=>String(x??'').replace(/[&<>]/g,(c)=>({'&':'&amp;','<':'&lt;','>':'&gt;'}[c]));
const V={ok:'верно',unknown:'не знаю',wrong:'ошибка'};
async function tick(){try{const d=await fetch('/api/exam').then((r)=>r.json());const h=(d.history||[]).slice().reverse();
const S=(r,k)=>r.by_cat&&r.by_cat._set&&r.by_cat._set[k]?(r.by_cat._set[k].ok||0):'—';
document.getElementById('h').innerHTML='<tr><th>Когда</th><th>Прогон</th><th class="num">Верно</th><th class="num">A — перенос</th><th class="num">B — пройденное</th><th class="num">Не знаю</th><th class="num">Ошибка</th></tr>'+h.map((r)=>\`<tr><td>\${new Date(r.at).toLocaleString('ru')}</td><td class="muted">\${esc(r.id)}</td><td class="num ok">\${r.ok} (\${Math.round(100*r.ok/r.total)}%)</td><td class="num">\${S(r,'A')}</td><td class="num">\${S(r,'B')}</td><td class="num unknown">\${r.unknown}</td><td class="num wrong">\${r.wrong}</td></tr>\`).join('');
document.getElementById('l').innerHTML='<tr><th>Вопрос</th><th>Ответ Риты</th><th>Итог</th></tr>'+(d.last||[]).filter((x)=>x.verdict!=='ok').map((x)=>\`<tr><td>\${esc(x.q)}</td><td>\${esc(x.reply)}</td><td class="\${x.verdict}">\${V[x.verdict]}</td></tr>\`).join('');}catch{}}
tick();setInterval(tick,60000);
</script></body></html>`;
const RETELL_PAGE = `<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Пересказы Риты</title><style>
:root{--bg:#0f1220;--panel:#171b2e;--line:#2a3050;--text:#e8eaf6;--muted:#9aa0c3;--ok:#5fd39a;--err:#ff7a7a}
@media (prefers-color-scheme:light){:root{--bg:#f4f5fb;--panel:#fff;--line:#dde0ee;--text:#1b1e2e;--muted:#5d6280;--ok:#16794a;--err:#b42318}}
*{box-sizing:border-box}body{margin:0;font:15px/1.45 system-ui,-apple-system,"Segoe UI",sans-serif;background:var(--bg);color:var(--text);padding:16px;max-width:1100px;margin:0 auto}
h1{font-size:18px;margin:0 0 4px}.muted{color:var(--muted);font-size:13px}.card{background:var(--panel);border:1px solid var(--line);border-radius:12px;padding:12px;margin-top:12px}
.card h2{margin:0 0 6px;font-size:15px;display:flex;justify-content:space-between;gap:8px;flex-wrap:wrap}.cols{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:12px}
pre{white-space:pre-wrap;margin:0;font:inherit;font-size:14px}.res{margin-top:8px;font-size:13px}.ok{color:var(--ok)}.err{color:var(--err)}a{color:inherit}
</style></head><body><h1>Пересказы Риты</h1><div class="muted">После каждых десяти лекций Рита пересказывает по памяти, что поняла; Алиса сверяет со своей лекцией. Свежие — сверху, обновление раз в 20 секунд. <a href="/weak">Слабые места</a> · <a href="/alice">Живой разговор</a></div>
<div id="list"></div>
<script>
const esc=(x)=>String(x??'').replace(/[&<>]/g,(c)=>({'&':'&amp;','<':'&lt;','>':'&gt;'}[c]));
const mark=(t)=>esc(t).replace(/(— ?да\b|: да\b)/gi,'<span class="ok">$1</span>').replace(/(— ?нет\b|: нет\b)/gi,'<span class="err">$1</span>');
async function tick(){try{const d=await fetch('/api/retell').then((r)=>r.json());
document.getElementById('list').innerHTML=d.map((x)=>\`<div class="card"><h2><span>\${esc(x.topic)}</span><span class="muted">цикл \${x.cycle} · \${new Date(x.at).toLocaleTimeString('ru')}</span></h2>
<div class="cols"><div><div class="muted">Рита пересказывает</div><pre>\${esc(x.text)}</pre></div><div><div class="muted">Алиса проверяет</div><pre>\${mark(x.verdict||'ждёт ответа…')}</pre></div></div>
<div class="res">\${esc(x.result)}</div></div>\`).join('')||'<div class="card muted">Пересказов пока нет</div>';}catch{}}
tick();setInterval(tick,20000);
</script></body></html>`;
const WEAK_PAGE = `<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Слабые места Риты</title><style>
:root{--bg:#0f1220;--panel:#171b2e;--line:#2a3050;--text:#e8eaf6;--muted:#9aa0c3;--accent:#9db4ff;--weak:#f2c46b}
@media (prefers-color-scheme:light){:root{--bg:#f4f5fb;--panel:#fff;--line:#dde0ee;--text:#1b1e2e;--muted:#5d6280;--accent:#4b5fd6;--weak:#a86b00}}
*{box-sizing:border-box}body{margin:0;font:15px/1.45 system-ui,-apple-system,"Segoe UI",sans-serif;background:var(--bg);color:var(--text);padding:16px}
h1{font-size:18px;margin:0 0 4px}.muted{color:var(--muted);font-size:13px}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:12px;margin-top:14px}
.card{background:var(--panel);border:1px solid var(--line);border-radius:12px;padding:12px}.card h2{margin:0;font-size:15px;display:flex;justify-content:space-between;gap:8px}
.n{color:var(--weak);font-variant-numeric:tabular-nums}.ex{border-top:1px solid var(--line);padding:6px 0;font-size:13px}.ex b{font-weight:600}.stats{display:flex;gap:16px;flex-wrap:wrap;margin-top:8px;font-size:14px}
</style></head><body><h1>Слабые места Риты</h1><div class="muted">Ошибки мышления, которые отмечает Алиса при разборе рассказов; повторяющееся — первым. Обновляется раз в 20 секунд.</div>
<div class="stats" id="st"></div><div class="grid" id="g"></div>
<script>
const esc=(x)=>String(x??'').replace(/[&<>]/g,(c)=>({'&':'&amp;','<':'&lt;','>':'&gt;'}[c]));
async function tick(){try{const d=await fetch('/api/weak').then((r)=>r.json());const t=d.parse?.total;
document.getElementById('st').innerHTML=t?\`<span>Разобрано рассказов: <b>\${t.parsed}</b></span><span>Записано и утверждено: <b>\${t.written}</b></span><span>Ошибок в третьем варианте: <b>\${t.wrong}</b></span><span>Проверено старых: <b>\${t.verified}</b>, утверждено <b>\${t.approved}</b>, извлечено <b>\${t.removed + t.ruled}</b></span>\`:'';
const c=d.course;if(c&&c.cycle)document.getElementById('st').innerHTML+=\`<span>Курс: цикл <b>\${c.cycle}</b>, лекций <b>\${c.lectures}</b>, пересказ верно <b>\${c.retell_ok}</b> / ошибок <b>\${c.retell_wrong}</b></span>\`;
document.getElementById('g').innerHTML=(d.kinds||[]).map((k)=>\`<div class="card"><h2><span>\${esc(k.kind)}</span><span class="n">\${k.count} · сутки \${k.day}</span></h2>\${k.examples.map((e)=>\`<div class="ex"><b>\${esc(e.example)}</b><br>\${esc(e.note)}</div>\`).join('')}</div>\`).join('')||'<div class="muted">Пока пусто</div>';}catch{}}
tick();setInterval(tick,20000);
</script></body></html>`;
const PAGE = `<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Лаборатория Риты</title><style>
:root{--bg:#0f1220;--panel:#171b2e;--line:#2a3050;--text:#e8eaf6;--muted:#9aa0c3;--accent:#9db4ff;--ok:#5fd39a;--weak:#f2c46b;--err:#ff7a7a}
@media (prefers-color-scheme:light){:root{--bg:#f4f5fb;--panel:#fff;--line:#dde0ee;--text:#1b1e2e;--muted:#5d6280;--accent:#4b5fd6}}
*{box-sizing:border-box}[hidden]{display:none!important}body{margin:0;font:15px/1.45 system-ui,-apple-system,"Segoe UI",sans-serif;background:var(--bg);color:var(--text)}
header{padding:14px 20px;border-bottom:1px solid var(--line);display:flex;gap:16px;align-items:baseline;flex-wrap:wrap}
h1{font-size:18px;margin:0}nav button{background:none;border:0;color:var(--muted);font:inherit;padding:6px 10px;border-radius:8px;cursor:pointer}
nav button.on{color:var(--text);background:var(--panel)}main{padding:16px 20px}
.cols{display:grid;grid-template-columns:repeat(auto-fit,minmax(380px,1fr));gap:16px}
.col{background:var(--panel);border:1px solid var(--line);border-radius:14px;padding:14px;display:flex;flex-direction:column;min-height:70vh}
.col h2{margin:0 0 10px;font-size:16px}.form{display:grid;grid-template-columns:1fr 90px;gap:8px;margin-bottom:10px}
.form textarea,.form select,.form input{width:100%;background:var(--bg);color:var(--text);border:1px solid var(--line);border-radius:8px;padding:8px;font:inherit}
.form textarea{grid-column:1/3;min-height:54px;resize:vertical}.row{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
.btn{background:var(--accent);color:#0b0e1c;border:0;border-radius:8px;padding:8px 14px;font-weight:600;cursor:pointer}.btn.ghost{background:none;color:var(--text);border:1px solid var(--line)}
.stat{color:var(--muted);font-size:13px}.feed{flex:1;overflow:auto;margin-top:10px;border-top:1px solid var(--line);padding-top:8px}
.msg{padding:8px 0;border-bottom:1px dashed var(--line)}.q{font-weight:600}.a{margin:4px 0}.iss{color:var(--muted);font-size:13px}
.sc{display:inline-block;min-width:22px;text-align:center;border-radius:6px;font-weight:700;font-size:12px;padding:1px 6px;margin-right:6px;color:#0b0e1c}
.sok{background:var(--ok)}.sweak{background:var(--weak)}.serr{background:var(--err)}.slesson{background:var(--accent)}.kind{font-size:12px;color:var(--muted);margin-right:6px}
table{width:100%;border-collapse:collapse;font-size:14px}td,th{border-bottom:1px solid var(--line);padding:6px;text-align:left;vertical-align:top}th{color:var(--muted);font-weight:500}
.tag{font-size:12px;padding:1px 6px;border-radius:6px;border:1px solid var(--line)}.conflict{color:var(--err);border-color:var(--err)}
tr.click{cursor:pointer}tr.click:hover{background:var(--bg)}
</style></head><body>
<header><h1>Лаборатория Риты</h1><nav><button data-v="talk" class="on">Собеседники</button><button data-v="log">Журнал</button><button data-v="learn">Обучение</button><button data-v="alice">Алиса</button><button data-v="self">Самоизученное</button></nav>
<span class="stat">Рита отвечает своим мозгом; модели спрашивают, учат и ставят оценку 1–10; ниже 9 — урок и тот же вопрос снова. Всё пишется в журнал.</span></header>
<main><section id="talk" class="cols"></section><section id="log" hidden></section><section id="learn" hidden></section><section id="alice" hidden></section><section id="self" hidden></section></main>
<script>
const $=(s,e=document)=>e.querySelector(s);const esc=s=>String(s??'').replace(/[&<>"]/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
let SEATS=[];const cur={};const seen={};const key=s=>s.model+'/'+s.mode;
document.querySelectorAll('nav button').forEach(b=>b.onclick=()=>{document.querySelectorAll('nav button').forEach(x=>x.classList.toggle('on',x===b));['talk','log','learn','alice','self'].forEach(v=>$('#'+v).hidden=v!==b.dataset.v);if(b.dataset.v==='alice')renderAlice();if(b.dataset.v==='log')renderLog();if(b.dataset.v==='learn')renderLearn();if(b.dataset.v==='self')renderSelf();});
let aliceTimer=null;
async function renderAlice(){const r=await fetch('/api/alice').then(r=>r.json());const s=r.state||{};const res=x=>x.result&&x.result.ok?(x.result.enrich?'дополнено':'записано '+esc(x.result.id)):esc(typeof x.result==='string'?x.result:(x.result&&x.result.errors||[]).join('; '));
const cls=x=>x.result&&x.result.ok?'sok':(String(x.result).startsWith('на проверку')?'sweak':'serr');
$('#alice').innerHTML='<p class="stat">Алиса (YandexGPT-5 Lite 8B, локально) пишет картину мира Риты напрямую: текст, область, род, связи — из предложенных системой; Рита проверяет. Записанное только добавляется, с меткой «Алиса», — смотреть, утверждать и извлекать во вкладке «Самоизученное». Записанное раньше Алиса изменить и удалить не может.</p>'
+'<div class="row"><b>'+(r.running?'работает':'не работает')+'</b><a class="btn ghost" href="/alice" target="_blank">Переписка Риты и Алисы</a><span class="stat">'+(s.current?'сейчас: '+esc(s.current)+' · ':'')+'сделано '+(s.done||0)+' · записано '+(s.written||0)+' · дополнено '+(s.enriched||0)+' · на проверку '+(s.review||0)+' · пропущено '+(s.skipped||0)+' · в очереди '+r.queue.length+'</span>'
+'<button class="btn" id="aGo">Запустить</button><button class="btn ghost" id="aStop">Остановить</button></div>'
+'<div class="form" style="margin-top:10px"><textarea id="aNames" placeholder="Понятия через запятую или с новой строки: пульсар, квазар…"></textarea><button class="btn" id="aAdd">В очередь</button><button class="btn ghost" id="aGaps">Пробелы Риты</button></div>'
+(r.queue.length?'<p class="stat">Очередь: '+r.queue.slice(0,40).map(esc).join(', ')+(r.queue.length>40?' …':'')+'</p>':'')
+'<table><tr><th>Понятие</th><th>Итог</th><th>Текст Алисы</th><th>Рита после записи</th></tr>'+r.log.map(x=>'<tr><td>'+esc(x.name)+'</td><td><span class="sc '+cls(x)+'">•</span>'+res(x)+(x.domain?'<div class="iss">'+esc(x.domain)+(x.genus?' · '+esc(x.genus):'')+'</div>':'')+'</td><td class="iss">'+esc(x.text||'')+'</td><td class="iss">'+esc(x.rita||'')+'</td></tr>').join('')+'</table>';
$('#aGo').onclick=async()=>{await fetch('/api/alice/start',{method:'POST'});renderAlice();};$('#aStop').onclick=async()=>{await fetch('/api/alice/stop',{method:'POST'});renderAlice();};
$('#aAdd').onclick=async()=>{await fetch('/api/alice/queue',{method:'POST',body:JSON.stringify({names:$('#aNames').value})});renderAlice();};
$('#aGaps').onclick=async()=>{await fetch('/api/alice/queue',{method:'POST',body:JSON.stringify({gaps:true,limit:30})});renderAlice();};
clearTimeout(aliceTimer);aliceTimer=setTimeout(aliceTick,document.hidden?15000:8000);}
function aliceTick(){const t=$('#aNames');if($('#alice').hidden)return;if(t&&(t.value||document.activeElement===t))aliceTimer=setTimeout(aliceTick,5000);else renderAlice();}
let selfOrigin='',selfStatus='self';
async function renderSelf(){const r=await fetch('/api/self').then(r=>r.json());const rows=r.rows.filter(x=>(!selfOrigin||x.origin===selfOrigin)&&(!selfStatus||x.status===selfStatus));const cnt=(k,v)=>r.rows.filter(x=>x[k]===v).length;
$('#self').innerHTML='<p class="stat">Знания, которые Рита записала себе сама: из книг, уроков и разговоров. Она пользуется ими сразу; метка — источник. Утвердить — знание остаётся с отметкой «проверено»; извлечь — убрать из памяти Риты (в журнале остаётся, что было).</p><div class="row">'+[['','все'],['книга','книги'],['Алиса','Алиса'],['урок','уроки'],['разговор','разговоры']].map(([k,t])=>'<button class="btn '+(k===selfOrigin?'':'ghost')+'" data-o="'+k+'">'+t+(k?' · '+cnt('origin',k):'')+'</button>').join('')+' '+[['self','не проверено'],['flagged','замечания экзамена'],['approved','утверждено'],['','всё']].map(([k,t])=>'<button class="btn '+(k===selfStatus?'':'ghost')+'" data-st="'+k+'">'+t+'</button>').join('')+'</div><div class="row" style="margin:10px 0"><button class="btn" id="sAp">Утвердить отмеченное</button><button class="btn ghost" id="sRm">Извлечь отмеченное</button><label class="stat"><input type="checkbox" id="sAll"> отметить все на экране ('+rows.length+')</label></div><table><tr><th></th><th>Вид</th><th>Что</th><th>Где в картине мира</th><th>Откуда</th></tr>'+rows.slice(0,1000).map(x=>'<tr><td><input type="checkbox" data-id="'+esc(x.id)+'"></td><td>'+esc(x.kind)+(x.status==='approved'?' <span class="tag">✓</span>':x.status==='flagged'?' <span class="tag conflict">!</span>':'')+'</td><td>'+esc(x.what)+(x.quote&&x.quote!==x.what?'<div class="iss">«'+esc(x.quote)+'»</div>':'')+(x.flag?'<div class="iss conflict">'+esc(x.flag)+'</div>':'')+'</td><td class="iss">'+esc(x.where)+'</td><td class="iss">'+esc(x.origin)+' · '+esc(x.source)+'</td></tr>').join('')+'</table>';
document.querySelectorAll('#self [data-o]').forEach(b=>b.onclick=()=>{selfOrigin=b.dataset.o;renderSelf();});document.querySelectorAll('#self [data-st]').forEach(b=>b.onclick=()=>{selfStatus=b.dataset.st;renderSelf();});
$('#sAll').onchange=e=>document.querySelectorAll('#self [data-id]').forEach(c=>c.checked=e.target.checked);
const act=async(a)=>{const ids=[...document.querySelectorAll('#self [data-id]:checked')].map(c=>c.dataset.id);if(!ids.length)return;if(a==='remove'&&!confirm('Извлечь из памяти Риты: '+ids.length+'?'))return;await fetch('/api/self/'+a,{method:'POST',body:JSON.stringify({ids})});renderSelf();};
$('#sAp').onclick=()=>act('approve');$('#sRm').onclick=()=>act('remove');}
function col(st){const m=st.model,K=key(st);const d=document.createElement('div');d.className='col';d.innerHTML='<h2>'+(st.mode==='teacher'?'Учитель':'Испытатель')+' · '+esc(m)+'</h2><div class="form"><textarea placeholder="Тема или задание: например, «импрессионизм и Моне», «почему вещи ломаются», «спроси про мебель и слабые места»"></textarea><select><option value="tester">Испытатель</option><option value="teacher">Учитель</option></select><input type="number" min="1" max="500" value="30" title="Сколько вопросов"></div><div class="row"><button class="btn">Запустить</button><button class="btn ghost">Остановить</button><span class="stat"></span></div><div class="feed"></div>';
const [ta,sel,num]=[$('textarea',d),$('select',d),$('input',d)];sel.value=st.mode;const [go,stop]=d.querySelectorAll('button');
go.onclick=async()=>{const r=await fetch('/api/start',{method:'POST',body:JSON.stringify({model:m,mode:sel.value,turns:num.value,topic:ta.value})}).then(r=>r.json());cur[K]=r.id;seen[K]=0;$('.feed',d).innerHTML='';};
stop.onclick=()=>cur[K]&&fetch('/api/stop',{method:'POST',body:JSON.stringify({id:cur[K]})});d.dataset.k=K;return d;}
function msg(l){const cls=l.score==null?'slesson':l.score>=8?'sok':l.score>=5?'sweak':'serr';const badge=l.score==null?'урок':l.score+'/10';const k=(l.kind||'вопрос')+(l.level?' · уровень '+l.level:'')+(l.mastered===true?' · усвоено':l.mastered===false?' · не усвоено':'');return '<div class="msg"><div class="q"><span class="sc '+cls+'">'+badge+'</span><span class="kind">'+esc(k)+'</span>'+esc(l.q)+'</div><div class="a">Рита: '+esc(l.a)+'</div>'+(l.issues&&l.issues.length?'<div class="iss">'+esc(l.issues.join('; '))+'</div>':'')+'</div>';}
async function poll(){for(const st of SEATS){const K=key(st);const id=cur[K];if(!id)continue;const r=await fetch('/api/run?id='+encodeURIComponent(id)+'&from='+(seen[K]||0)).then(r=>r.json());const d=document.querySelector('.col[data-k="'+K+'"]');const f=$('.feed',d);r.lines.forEach(l=>f.insertAdjacentHTML('afterbegin',msg(l)));seen[K]=(seen[K]||0)+r.lines.length;const s=r.state;if(s)$('.stat',d).textContent=(s.status==='running'?'идёт':s.status==='done'?'готово':'остановлено')+' · ответов '+s.done+' · средняя '+(s.avg??'—')+'/10 · уровень '+(s.level??1)+' · усвоено '+(s.mastered??0)+' · не усвоено '+(s.failed??0);}}
async function renderLog(){const r=await fetch('/api/runs').then(r=>r.json());$('#log').innerHTML='<table><tr><th>Сессия</th><th>Модель</th><th>Режим</th><th>Тема</th><th>Ответов</th><th>Средняя /10</th><th>Хорошо / слабо / ошибка</th><th>Усвоено / нет</th><th>Состояние</th></tr>'+r.runs.map(s=>'<tr class="click" data-id="'+esc(s.run)+'"><td>'+esc(s.run.slice(0,19))+'</td><td>'+esc(s.model)+'</td><td>'+(s.mode==='teacher'?'учитель':'испытатель')+'</td><td>'+esc(s.topic||'все области')+'</td><td>'+s.done+'</td><td>'+(s.avg??'—')+'</td><td>'+s.ok+' / '+s.weak+' / '+s.error+'</td><td>'+(s.mastered??0)+' / '+(s.failed??0)+'</td><td>'+esc(s.status)+'</td></tr>').join('')+'</table><div id="logview"></div>';
document.querySelectorAll('#log tr.click').forEach(tr=>tr.onclick=async()=>{const x=await fetch('/api/run?id='+encodeURIComponent(tr.dataset.id)).then(r=>r.json());$('#logview').innerHTML='<h3>'+esc(tr.dataset.id)+'</h3>'+x.lines.map(msg).join('');});}
let shelf='useful';
async function renderLearn(){const r=await fetch('/api/learn').then(r=>r.json());const kinds={word:'слово',concept:'понятие',construction:'оборот',claim:'утверждение',told:'факт со слов'};const names={useful:'Полезное',review:'На проверку',junk:'Мусор',conflict:'Противоречия',new:'Не разобрано'};const sh=r.shelves||{};
const cnt=k=>r.rows.filter(x=>x.status===k).length;
$('#learn').innerHTML='<p class="stat">Пресортировка опыта: полезное можно переносить в долговременную память, «на проверку» — решает человек, мусор и противоречия не переносятся. Сортирует таблица learn.sort (данные), не реже раза в минуту.</p><div class="row">'+Object.keys(names).map(k=>'<button class="btn '+(k===shelf?'':'ghost')+'" data-s="'+k+'">'+names[k]+' · '+cnt(k)+'</button>').join('')+'<button class="btn ghost" id="exp">Выгрузить полезное</button></div><table><tr><th>Вид</th><th>Что</th><th>Сколько раз</th><th>Почему здесь · куда разместить</th><th>Где встретилось</th></tr>'+r.rows.filter(x=>x.status===shelf).map(x=>'<tr><td>'+(kinds[x.kind]||x.kind)+'</td><td>'+esc(x.text)+'</td><td>'+x.seen+'</td><td>'+esc(x.suggest)+'</td><td class="iss">'+esc(x.context)+'</td></tr>').join('')+'</table><pre id="exptext" class="iss"></pre>';
document.querySelectorAll('#learn [data-s]').forEach(b=>b.onclick=()=>{shelf=b.dataset.s;renderLearn();});
$('#exp').onclick=async()=>{const x=await fetch('/api/export',{method:'POST'}).then(r=>r.json());$('#exptext').textContent='Сохранено: '+x.file+String.fromCharCode(10,10)+x.text;};}
(async()=>{const r=await fetch('/api/runs').then(r=>r.json());SEATS=r.seats;SEATS.forEach(st=>$('#talk').appendChild(col(st)));
for(const st of SEATS){const last=r.runs.find(s=>s.model===st.model&&s.mode===st.mode&&s.status==='running');if(last){cur[key(st)]=last.run;seen[key(st)]=0;}}setInterval(()=>{if(!document.hidden)poll();},5000);poll();})();
</script></body></html>`;

const CHAT_PAGE = `<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Рита и Алиса</title><style>
:root{--bg:#f3f4f9;--panel:#fff;--line:#dde0ee;--text:#1b1e2e;--muted:#646a88;--rita:#e9edff;--rita-b:#c9d2ff;--alice:#fff1e6;--alice-b:#ffd3b0;--ok:#1f9d63;--weak:#b7791f;--err:#c53030;--accent:#4b5fd6}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]){--bg:#0f1220;--panel:#171b2e;--line:#2a3050;--text:#e8eaf6;--muted:#9aa0c3;--rita:#1f2752;--rita-b:#34408a;--alice:#3a2617;--alice-b:#6b4220;--ok:#5fd39a;--weak:#f2c46b;--err:#ff7a7a;--accent:#9db4ff}}
*{box-sizing:border-box}body{margin:0;font:15px/1.5 system-ui,-apple-system,"Segoe UI",sans-serif;background:var(--bg);color:var(--text)}
header{position:sticky;top:0;z-index:2;background:var(--panel);border-bottom:1px solid var(--line);padding:10px 16px;display:flex;gap:12px;align-items:center;flex-wrap:wrap}
h1{font-size:17px;margin:0}.stat{color:var(--muted);font-size:13px}.dot{display:inline-block;width:9px;height:9px;border-radius:50%;background:var(--muted);margin-right:6px}.on .dot{background:var(--ok)}
.btn{background:var(--accent);color:#fff;border:0;border-radius:8px;padding:7px 12px;font:inherit;font-weight:600;cursor:pointer}.btn.ghost{background:none;color:var(--text);border:1px solid var(--line)}
.add{display:flex;gap:8px;flex:1;min-width:260px}.add input{flex:1;min-width:0;background:var(--bg);color:var(--text);border:1px solid var(--line);border-radius:8px;padding:7px 10px;font:inherit}
main{max-width:860px;margin:0 auto;padding:16px 16px 80px}
.topic{margin:22px 0 10px;text-align:center}.topic span{background:var(--panel);border:1px solid var(--line);border-radius:999px;padding:4px 14px;font-weight:600}
.m{display:flex;margin:8px 0}.m .b{max-width:78%;border-radius:14px;padding:8px 12px;border:1px solid;white-space:pre-wrap;word-wrap:break-word}
.m .who{font-size:12px;color:var(--muted);margin-bottom:2px}
.r{justify-content:flex-start}.r .b{background:var(--rita);border-color:var(--rita-b);border-bottom-left-radius:4px}
.a{justify-content:flex-end}.a .b{background:var(--alice);border-color:var(--alice-b);border-bottom-right-radius:4px}
.q .more{display:none}.q.open .more{display:inline}.q .tog{color:var(--accent);cursor:pointer;font-size:13px;margin-left:6px}
.res{text-align:center;margin:10px 0}.res span{display:inline-block;border-radius:10px;padding:6px 12px;font-size:14px;border:1px solid var(--line);background:var(--panel)}
.res.ok span{border-color:var(--ok)}.res.review span{border-color:var(--weak)}.res.skip span{border-color:var(--err)}
.res b{margin-right:6px}.ok b{color:var(--ok)}.review b{color:var(--weak)}.skip b{color:var(--err)}
#down{position:fixed;right:16px;bottom:16px;display:none}
@media (max-width:600px){.m .b{max-width:92%}header{padding:8px 12px}}
</style></head><body>
<header><h1>Рита и Алиса</h1><span id="st" class="stat"><span class="dot"></span>…</span>
<button class="btn" id="auto" title="Алиса обходит картину мира и составляет темы; на каждую — рассказ, Рита спрашивает непонятное; слой за слоем">Учить рассказами</button><button class="btn" id="fast" title="Ускоренно: два запроса к Алисе на понятие (карточка и приговор строгим JSON), область — по роду, темы — из памяти Риты и рассказов">Учить ускоренно</button><button class="btn" id="math" title="Математика: тренировка по видам задач с другими числами, задачи Алисы своими словами, знания картины мира (сколько ног у паука)">Математика</button><button class="btn" id="teach" title="Рита учит Алису: урок из своей картины мира, проверка ученицы, оценка преподавания Алисой, вопрос ученика; слабые темы — повторно">Рита учит</button><button class="btn" id="build" title="Алиса строит: видит область картины мира Риты и одним ответом дописывает новые понятия и связи — сразу, в свой файл Rita/memory/alice/alice.sql">Алиса строит</button><button class="btn ghost" id="go">Пройти очередь</button><button class="btn ghost" id="stop">Остановить</button><button class="btn ghost" id="quiz" title="Алиса спрашивает о незнакомом с вариантами ответа, Рита рассуждает и выбирает">Тест</button><button class="btn ghost" id="chron" title="Пять непрерывных потоков: Вселенная вперёд и назад, эволюция, технологии и наука, математика; Рита сверяет знакомое и изучает новое">Летопись</button><button class="btn ghost" id="parse" title="Алиса разбирает свои рассказы в псевдокод, Рита — своим разбором; третий вариант проверяет Алиса; старое самоизученное — пакетами с ловушками">Разбор</button><button class="btn" id="course" title="Циклы: десять лекций Алисы на новые или бедные темы — Рита откладывает и строит гипотезы; укомплектование и проверка; ревизия памяти; пересказ, по ошибкам которого строятся следующие лекции">Курс</button><a class="btn ghost" href="/weak" target="_blank" title="Журнал слабых мест Риты">Слабые места</a><a class="btn ghost" href="/retell" target="_blank" title="Пересказы Риты и проверка Алисы">Пересказы</a><a class="btn ghost" href="/exam" target="_blank" title="Экзамен: 200 постоянных вопросов">Экзамен</a><button class="btn ghost" id="games" title="Кроссворд Алисы и восстановление предложений — испытание мышления Риты">Игры</button>
<div class="add"><input id="names" placeholder="Новые понятия через запятую"><button class="btn ghost" id="add">В очередь</button><button class="btn ghost" id="gaps">Пробелы Риты</button></div>
<a class="stat" href="/">лаборатория</a></header>
<details id="unclear" style="max-width:860px;margin:10px auto 0;padding:0 16px"><summary class="stat" style="cursor:pointer">Что Рите непонятно — списки, с которых Алиса продолжает обучение</summary><div id="ulists" class="stat" style="white-space:pre-wrap;margin-top:6px"></div></details>
<main id="feed"><p class="stat">Здесь видно, как Рита учится у Алисы: Рита спрашивает и предлагает варианты из своей картины мира, Алиса отвечает, Рита проверяет и записывает. Записанное помечено «Алиса» — утвердить или убрать можно во вкладке «Самоизученное» лаборатории.</p></main>
<button class="btn" id="down">↓ к новому</button>
<script>
const $=s=>document.querySelector(s);const esc=s=>String(s??'').replace(/[&<>"]/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
let from=null,follow=true;const feed=$('#feed');
addEventListener('scroll',()=>{follow=innerHeight+scrollY>=document.body.scrollHeight-80;$('#down').style.display=follow?'none':'block';});
$('#down').onclick=()=>{scrollTo(0,document.body.scrollHeight);};
function bubble(e){
  if(e.kind==='topic')return '<div class="topic"><span>'+(e.lane?'место '+e.lane+' · ':'')+esc(e.text.replace('Новое задание: ',''))+'</span></div>';
  if(e.who==='итог'){const t={ok:'✓ записано',review:'на проверку',skip:'пропущено'}[e.kind]||'';return '<div class="res '+e.kind+'"><span><b>'+t+'</b>'+esc(e.text)+'</span></div>';}
  const r=e.who==='Рита';let body=esc(e.text);
  if(e.kind==='ask'){const lines=e.text.split('\\n');const head=esc(lines[0]);const rest=esc(lines.slice(1).join('\\n'));body=rest?'<span>'+head+'</span><span class="tog">варианты</span><span class="more">\\n'+rest+'</span>':head;}
  return '<div class="m '+(r?'r':'a')+(e.kind==='ask'?' q':'')+'"><div class="b"><div class="who">'+(r?'Рита':'Алиса')+(e.lane?' · место '+e.lane:'')+' · '+new Date(e.at).toLocaleTimeString('ru',{hour:'2-digit',minute:'2-digit',second:'2-digit'})+'</div>'+body+'</div></div>';
}
feed.addEventListener('click',e=>{if(e.target.classList.contains('tog')){const q=e.target.closest('.q');q.classList.toggle('open');e.target.textContent=q.classList.contains('open')?'скрыть':'варианты';}});
async function poll(){
  try{if(document.hidden){schedule(15000);return;}const r=await fetch('/api/alice/live'+(from!==null?'?from='+from:'')).then(r=>r.json());
    if(r.events.length){feed.insertAdjacentHTML('beforeend',r.events.map(bubble).join(''));
      // Лента не растёт без конца: держим последние 400 реплик — меньше работы браузеру и отрисовке экрана.
      while(feed.children.length>401)feed.children[1].remove();
      if(follow)scrollTo(0,document.body.scrollHeight);}
    from=r.total;const s=r.state||{};
    $('#st').className='stat'+(r.running?' on':'');$('#st').innerHTML='<span class="dot"></span>'+(r.running?'идёт урок'+(s.current?': «'+esc(s.current)+'»':''):'Алиса отдыхает')+' · записано '+(s.written||0)+' · дополнено '+(s.enriched||0)+' · на проверку '+(s.review||0)+(r.story&&r.running?(r.story.places>1?' · мест '+r.story.places+': '+r.story.current.map(esc).join(', '):'')+' · рассказов '+(r.story.done||0)+' · вопросов '+(r.story.asked||0)+' · изучено '+(r.story.taught||0):'')+(r.exam?' · экзамен: сдано '+r.exam.passed+'%, утверждения верны '+r.exam.statements_ok+'%':'')+' · в очереди '+r.queue+(r.teach&&r.running?' · слой '+(r.teach.layer||'—')+(r.teach.status==='planning'?' — обход: '+esc(r.teach.domain||''):''):'');
  }catch(e){}
  // Окно скрыто или вкладка в фоне — не обновлять (экран не перерисовывается зря); видно — раз в 4 секунды.
  schedule(document.hidden?15000:4000);
}
let pt=null;function schedule(ms){clearTimeout(pt);pt=setTimeout(poll,ms);}
document.addEventListener('visibilitychange',()=>{if(!document.hidden)schedule(0);});
$('#go').onclick=()=>fetch('/api/alice/start',{method:'POST'});$('#quiz').onclick=async()=>{const on=$('#quiz').dataset.on==='1';await fetch(on?'/api/quiz/stop':'/api/quiz/start',{method:'POST'});$('#quiz').dataset.on=on?'0':'1';$('#quiz').textContent=on?'Тест':'Остановить тест';};$('#course').onclick=async()=>{const on=$('#course').dataset.on==='1';await fetch(on?'/api/course/stop':'/api/course/start',{method:'POST'});$('#course').dataset.on=on?'0':'1';$('#course').textContent=on?'Курс':'Остановить курс';};$('#parse').onclick=async()=>{const on=$('#parse').dataset.on==='1';await fetch(on?'/api/parse/stop':'/api/parse/start',{method:'POST'});$('#parse').dataset.on=on?'0':'1';$('#parse').textContent=on?'Разбор':'Остановить разбор';};$('#chron').onclick=async()=>{const on=$('#chron').dataset.on==='1';await fetch(on?'/api/chronicle/stop':'/api/chronicle/start',{method:'POST'});$('#chron').dataset.on=on?'0':'1';$('#chron').textContent=on?'Летопись':'Остановить летопись';};fetch('/api/modes').then(r=>r.json()).then(m=>{for(const[id,on,t] of [['build',m.build,'стройку'],['teach',m.teach,'уроки'],['math',m.math,'математику'],['quiz',m.quiz,'тест'],['games',m.games,'игры'],['chron',m.chronicle,'летопись'],['parse',m.parse,'разбор'],['course',m.course,'курс']])if(on){$('#'+id).dataset.on='1';$('#'+id).textContent='Остановить '+t;}});$('#games').onclick=async()=>{const on=$('#games').dataset.on==='1';await fetch(on?'/api/games/stop':'/api/games/start',{method:'POST'});$('#games').dataset.on=on?'0':'1';$('#games').textContent=on?'Игры':'Остановить игры';};$('#auto').onclick=()=>fetch('/api/alice/auto',{method:'POST',body:JSON.stringify({layers:0,lanes:8})});$('#fast').onclick=()=>fetch('/api/alice/auto',{method:'POST',body:JSON.stringify({mode:'fast',layers:0,lanes:4})});$('#build').onclick=async()=>{const on=$('#build').dataset.on==='1';await fetch(on?'/api/build/stop':'/api/build/start',{method:'POST'});$('#build').dataset.on=on?'0':'1';$('#build').textContent=on?'Алиса строит':'Остановить стройку';};$('#teach').onclick=async()=>{const on=$('#teach').dataset.on==='1';await fetch(on?'/api/teach/stop':'/api/teach/start',{method:'POST'});$('#teach').dataset.on=on?'0':'1';$('#teach').textContent=on?'Рита учит':'Остановить уроки';};$('#math').onclick=async()=>{const on=$('#math').dataset.on==='1';await fetch(on?'/api/math/stop':'/api/math/start',{method:'POST'});$('#math').dataset.on=on?'0':'1';$('#math').textContent=on?'Математика':'Остановить математику';};$('#stop').onclick=()=>fetch('/api/alice/stop',{method:'POST'});
$('#add').onclick=async()=>{await fetch('/api/alice/queue',{method:'POST',body:JSON.stringify({names:$('#names').value})});$('#names').value='';};
$('#gaps').onclick=()=>fetch('/api/alice/queue',{method:'POST',body:JSON.stringify({gaps:true,limit:30})});
async function unclear(){try{const u=await fetch('/api/alice/unclear').then(r=>r.json());const L=(t,a)=>a&&a.length?'<b>'+t+' ('+a.length+'):</b> '+a.slice(0,60).map(esc).join(', ')+(a.length>60?' …':'')+'\\n\\n':'';
$('#ulists').innerHTML=L('Роды, которых нет в картине мира',u.genus_missing)+L('Понятия без места',u.concepts)+L('Незнакомые слова (для словаря)',u.words)+L('Непонятые обороты',u.phrases)+(u.updated?'обновлено '+new Date(u.updated).toLocaleTimeString('ru'):'пока пусто');}catch(e){}setTimeout(unclear,30000);}
poll();unclear();
</script></body></html>`;
