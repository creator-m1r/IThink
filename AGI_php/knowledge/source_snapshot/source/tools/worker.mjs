#!/usr/bin/env node
/**
 * Исполнитель задач Риты на Node — автономная работа часами без открытой страницы (D-33; docs/ai-cad/autonomous/
 * 16-RITA.md, «Автономная работа»). Берёт задачи из хранилища (свою начатую — после перезапуска, иначе первую в
 * очереди), перебирает варианты на ядре B-Rep и пишет дерево хода туда же. Человек смотрит дерево, ставит на паузу и
 * забирает лучший вариант в «Задачах Риты» (сайт или приложение) или через MCP cad_rita_task.
 *
 *   node Rita/tools/worker.mjs --server https://mir4d.ru   — задачи аккаунта на сайте; вход — MIR_COOKIE («имя=значение»
 *                                                           сессии) или MIR_EMAIL + MIR_PASSWORD (в окружении, не в строке)
 *   node Rita/tools/worker.mjs --db <файл>                 — задачи этого компьютера: rita-tasks.sqlite в папке данных
 *                                                           приложения (macOS: ~/Library/Application Support/<приложение>/);
 *                                                           приложение может быть закрыто
 *   --executor имя    — имя исполнителя (по умолчанию worker-<компьютер>): после перезапуска он продолжит свою задачу
 *   --interval 10     — секунд между проверками очереди
 *   --once            — одна задача (или ничего) и выход
 *   --task "текст"    — поставить задачу и работать (проверка; вместе с --once — до итога этой задачи)
 *   --model qwen3:4b-instruct --host http://127.0.0.1:11435 — рассуждающая модель Ollama: незнакомые изделия и идеи
 *                       улучшения; --no-model — без модели (о незнакомом Рита спросит человека)
 *   --no-research     — без поиска: иначе о незнакомом Рита ищет сама (Википедия) и спрашивает уже с найденным —
 *                       человеку остаётся подтвердить в «Задачах Риты» (rita-research.mjs, 15.11)
 *
 * Остановить — Ctrl+C: начатая задача остаётся «идёт» за этим исполнителем и продолжится при следующем запуске; из
 * панели её можно поставить на паузу или остановить в любой момент.
 */
import os from 'node:os';
import { fileURLToPath } from 'node:url';
import { createRita } from '../../Rita/js/rita.mjs';
import { createHttpTaskStore, createTaskExecutor, newTask } from '../../Rita/js/rita-auto.mjs';
import { wikipediaSource } from '../../Rita/js/rita-research.mjs';
import { resolveProduct } from '../../Rita/js/rita-engineer.mjs';
import { dryRunPlan, describeModel } from '../../src/brep/ai/llm.js';
import { kernelOperations } from '../../assets/js/cad/cad-doc.mjs';
import { aiDocument } from '../../assets/js/cad/cad-ai-document.mjs';
import { createTaskDb } from '../../ai-cad-desktop/shell/rita-tasks.mjs';
import { loadSnapshot } from './eval.mjs';
import { ollamaAsk } from './stress.mjs';

/** Викимедиа просит у программ свой User-Agent с тем, кто они. */
export const USER_AGENT = 'MIR4D-Rita-worker/1.0 (Rita/tools/worker.mjs)';
const prepare = (ops) => { const k = kernelOperations(aiDocument(ops)); if (!k.ok) throw new Error(k.error); return k.resolved; };

/** База задач приложения (SQLite) → хранилище в смысле rita-auto.mjs. */
export function sqliteTaskStore(db) {
  return {
    create: async (t) => db.create(t),
    list: async (o) => db.list(o),
    get: async (id, { nodes = 'all' } = {}) => db.get(id, nodes),
    update: async (id, patch) => db.update(id, patch),
    addNodes: async (id, list) => { db.addNodes(id, list); return true; },
    claim: async (executor) => db.claim(executor),
  };
}

/** Вход на сайт: готовая сессия (MIR_COOKIE) или почта и пароль из окружения → «имя=значение» cookie. */
export async function signIn(server, { cookie = null, email = null, password = null, fetchImpl = fetch } = {}) {
  if (cookie) return cookie.split(';')[0].trim();
  if (!email || !password) throw new Error('Вход на сервер: задайте MIR_COOKIE или MIR_EMAIL и MIR_PASSWORD в окружении.');
  const r = await fetchImpl(`${server}/api/v1/auth/login`, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi' },
    body: JSON.stringify({ email, password }) });
  if (!r.ok) throw new Error(`Вход не удался: ${r.status}`);
  const set = r.headers.get('set-cookie');
  if (!set) throw new Error('Сервер не выдал сессию (включён второй фактор?) — задайте MIR_COOKIE.');
  return set.split(';')[0];
}

/** Модель Ollama, если отвечает; нет — null (без модели о незнакомом Рита спросит человека). */
async function reasoner({ host, model, fetchImpl = fetch }) {
  try {
    const r = await fetchImpl(`${host}/api/tags`, { signal: AbortSignal.timeout(3000) });
    const names = r.ok ? ((await r.json()).models ?? []).map((m) => m.name) : [];
    if (!names.some((n) => n === model || n.startsWith(`${model}:`) || n.split(':')[0] === model)) return null;
    return ollamaAsk({ host, model });
  } catch { return null; }
}

/**
 * Исполнитель: { store, executor, ask?, sources?, log } → createTaskExecutor (start, stop, tick). sources — где искать
 * знание о незнакомом (по умолчанию Википедия; [] — не искать). log — строка о каждом шаге.
 */
export function createWorker({ store, executor = `worker-${os.hostname().split('.')[0]}`, ask = null, sources = [wikipediaSource({ headers: { 'User-Agent': USER_AGENT } })],
  intervalMs = 10_000, log = () => {} }) {
  const rita = createRita(loadSnapshot());
  const onEvent = (e) => {
    if (e.type === 'node') log(`  ${e.node.kind.padEnd(8)} ${e.node.title}`);
    else if (e.type === 'status') log(`${e.status === 'done' ? '✓' : e.status === 'failed' ? '✗' : '•'} ${e.task?.text?.slice(0, 80) ?? ''} — ${e.status}${e.task?.best ? `, лучший — счёт ${e.task.best.score}` : ''}${e.error ? `: ${e.error}` : ''}`);
    else if (e.type === 'error') log(`! ${e.error}`);
  };
  const research = sources.length ? (subject) => rita.research(subject, { sources, onEvent: (e) => { if (e.type === 'read') log(`  читаю    ${e.title} — ${e.url}`); } }) : null;
  return createTaskExecutor({ rita, store, prepare, dryRun: dryRunPlan, describe: describeModel, resolveParams: (n) => resolveProduct(n, rita.kb)?.params ?? [], ask, research, onEvent },
    { executor, intervalMs });
}

function args(argv) {
  const o = { server: null, db: null, executor: null, interval: 10, once: false, task: null, model: 'qwen3:4b-instruct', host: 'http://127.0.0.1:11435', noModel: false, noResearch: false };
  for (let i = 0; i < argv.length; i++) {
    const a = argv[i];
    if (a === '--server') o.server = argv[++i].replace(/\/+$/, '');
    else if (a === '--db') o.db = argv[++i];
    else if (a === '--executor') o.executor = argv[++i];
    else if (a === '--interval') o.interval = Math.max(1, Number(argv[++i]) || 10);
    else if (a === '--once') o.once = true;
    else if (a === '--task') o.task = argv[++i];
    else if (a === '--model') o.model = argv[++i];
    else if (a === '--host') o.host = argv[++i];
    else if (a === '--no-model') o.noModel = true;
    else if (a === '--no-research') o.noResearch = true;
  }
  return o;
}

if (process.argv[1] === fileURLToPath(import.meta.url)) {
  const o = args(process.argv.slice(2));
  const log = (s) => console.log(s);
  let store;
  if (o.db) {
    const sqlite = await import('node:sqlite');
    store = sqliteTaskStore(createTaskDb({ file: o.db, sqlite }));
  } else if (o.server) {
    const cookie = await signIn(o.server, { cookie: process.env.MIR_COOKIE, email: process.env.MIR_EMAIL, password: process.env.MIR_PASSWORD });
    store = createHttpTaskStore({ base: `${o.server}/api/v1/rita/tasks`, headers: { Cookie: cookie } });
  } else {
    console.error('Где задачи: --server <адрес сайта> или --db <rita-tasks.sqlite>. Подробно — в начале Rita/tools/worker.mjs.');
    process.exit(2);
  }
  const ask = o.noModel ? null : await reasoner({ host: o.host, model: o.model });
  log(`Рита-исполнитель: ${o.db ? `база ${o.db}` : o.server}; модель — ${ask ? o.model : 'нет (о незнакомом спрошу человека)'}`);
  const worker = createWorker({ store, executor: o.executor ?? undefined, ask, intervalMs: o.interval * 1000, log, ...(o.noResearch ? { sources: [] } : {}) });
  if (o.task) { const t = await store.create(newTask(o.task)); log(`поставлена задача ${t.id}: ${t.text}`); }
  if (o.once) {
    const r = await worker.tick();
    if (!r) log('очередь пуста');
    process.exit(r && r.status === 'failed' ? 1 : 0);
  }
  log(`исполнитель ${worker.executor}: жду задачи (раз в ${o.interval} с); Ctrl+C — выход, начатое продолжится при следующем запуске`);
  worker.start();
  process.on('SIGINT', () => { worker.stop(); log('выход'); process.exit(0); });
}
