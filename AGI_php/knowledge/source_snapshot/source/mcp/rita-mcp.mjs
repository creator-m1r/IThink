#!/usr/bin/env node
/**
 * MCP-сервер «Рита» для OpenCode (и любого MCP-клиента) — транспорт stdio.
 *
 *   агент ⇄ stdio (JSON-RPC, по строке на сообщение) ⇄ php Rita/tools/rita-chat.php --json
 *
 * Мозг и память — Ритины, этот файл только перевозчик: реплику агента отдаёт в настоящий разговор
 * (`--session`, глубина, след) и возвращает ответ компактно, чтобы не тратить токены.
 *
 * Правила процесса: stdout — только протокол, сообщения для человека — в stderr.
 * По умолчанию RITA_AUTOSYNC=off: выученное за разговор остаётся в базе, в Rita/memory его переносит супервизор
 * (правило владельца — временная память, П-246).
 */
import { spawn } from 'node:child_process';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.dirname(path.dirname(path.dirname(fileURLToPath(import.meta.url))));
const CHAT = path.join(root, 'Rita', 'tools', 'rita-chat.php');
const PROTOCOLS = new Set(['2024-11-05', '2025-03-26', '2025-06-18', '2025-11-25']);
const TIMEOUT_MS = Number(process.env.RITA_MCP_TIMEOUT_MS || 120000);
const MAX_TEXT = 4000;

const log = (...a) => console.error('[rita-mcp]', ...a);

const TOOLS = [
  {
    name: 'rita_say',
    description: 'Сказать Рите реплику и получить её ответ (мозг на PHP, память — Rita/var/brain.sqlite). '
      + 'Один session — одна беседа: Рита помнит предыдущие реплики. Понимает вопросы о мире, понятиях, счёт, '
      + 'уравнения, проектирование; не поняла — отвечает, что и как. detail: brief — только реплика (обычный случай), '
      + 'full — с утверждениями, планом и следом мысли (разбор, отладка).',
    inputSchema: {
      type: 'object',
      properties: {
        text: { type: 'string', description: 'Реплика Рите, по-русски, обычной фразой' },
        session: { type: 'string', description: 'Имя беседы (по умолчанию opencode); разные задачи — разные имена' },
        depth: { type: 'string', enum: ['fast', 'normal', 'deep', 'max'], description: 'Глубина размышлений (по умолчанию normal)' },
        detail: { type: 'string', enum: ['brief', 'full'], description: 'brief — реплика и вид хода; full — утверждения, план, след' },
      },
      required: ['text'],
      additionalProperties: false,
    },
  },
];

// ── Разговор с Ритой ─────────────────────────────────────
let chatBusy = Promise.resolve(); // один разговор за раз: база SQLite не любит одновременной записи

function chat(text, opts = {}) {
  const run = () => new Promise((resolve, reject) => {
    const args = [CHAT, '--json', `--session=${opts.session || 'opencode'}`];
    if (opts.depth) args.push(`--depth=${opts.depth}`);
    args.push(String(text).slice(0, MAX_TEXT));
    const child = spawn(process.env.PHP_BIN || 'php', args, {
      cwd: root,
      env: { ...process.env, RITA_AUTOSYNC: process.env.RITA_AUTOSYNC || 'off' },
    });
    let out = '';
    let err = '';
    const timer = setTimeout(() => { child.kill('SIGKILL'); reject(new Error(`Рита не ответила за ${TIMEOUT_MS} мс`)); }, TIMEOUT_MS);
    child.stdout.on('data', (d) => { out += d; });
    child.stderr.on('data', (d) => { err += d; });
    child.on('error', (e) => { clearTimeout(timer); reject(e); });
    child.on('close', (code) => {
      clearTimeout(timer);
      const answer = parseAnswer(out);
      if (answer) return resolve(answer);
      reject(new Error(`Рита не дала ответа (код ${code}): ${(err || out).trim().slice(0, 500)}`));
    });
  });
  const next = chatBusy.then(run, run);
  chatBusy = next.catch(() => {});
  return next;
}

/** Ответ Ритой — JSON в stdout; вокруг него могут быть строки для человека. */
function parseAnswer(out) {
  const text = String(out).trim();
  if (!text) return null;
  const start = text.indexOf('{');
  const end = text.lastIndexOf('}');
  if (start < 0 || end <= start) return null;
  try { return JSON.parse(text.slice(start, end + 1)); } catch { return null; }
}

/** Компактный ответ агенту: обычная реплика Риты, редко — весь разбор. */
function brief(r) {
  const out = { reply: r.reply ?? r.error ?? '' };
  for (const k of ['act', 'competence', 'move', 'query']) if (r[k]) out[k] = r[k];
  if (r.solution != null) out.solution = r.solution;
  return out;
}

async function callTool(params) {
  const name = String(params?.name ?? '');
  const args = params?.arguments ?? {};
  if (name === 'rita_say') {
    const text = String(args.text ?? '').trim();
    if (!text) return textResult('Пустая реплика: скажите, что спросить у Риты.', true);
    const answer = await chat(text, { session: args.session, depth: args.depth });
    if (answer.error) return textResult({ error: answer.error }, true);
    return textResult(args.detail === 'full' ? answer : brief(answer));
  }
  return textResult(`нет инструмента ${name}`, true);
}

function textResult(value, isError = false) {
  const text = typeof value === 'string' ? value : JSON.stringify(value);
  const out = { content: [{ type: 'text', text }] };
  if (isError) out.isError = true;
  return out;
}

// ── Разбор входящего потока (MCP stdio) ──────────────────
// Поддержаны оба варианта, которые встречаются у клиентов: построчный JSON и кадры Content-Length.
let framing = null; // 'line' | 'lsp'
let buf = Buffer.alloc(0);

function pump() {
  for (;;) {
    if (framing === null) {
      const head = buf.toString('utf8', 0, Math.min(buf.length, 32)).trimStart();
      if (!head) return;
      framing = head.startsWith('Content-Length:') ? 'lsp' : 'line';
    }
    if (framing === 'lsp') {
      const headerEnd = buf.indexOf('\r\n\r\n');
      if (headerEnd < 0) return;
      const header = buf.toString('utf8', 0, headerEnd);
      const len = Number(/content-length:\s*(\d+)/i.exec(header)?.[1] ?? 0);
      const start = headerEnd + 4;
      if (buf.length < start + len) return;
      const body = buf.toString('utf8', start, start + len);
      buf = buf.slice(start + len);
      if (body.trim()) handle(body);
      continue;
    }
    const nl = buf.indexOf(0x0a);
    if (nl < 0) return;
    const line = buf.toString('utf8', 0, nl);
    buf = buf.slice(nl + 1);
    if (line.trim()) handle(line);
  }
}

function send(msg) {
  const text = JSON.stringify(msg);
  process.stdout.write(framing === 'lsp' ? `Content-Length: ${Buffer.byteLength(text)}\r\n\r\n${text}` : `${text}\n`);
}

const reply = (id, result) => send({ jsonrpc: '2.0', id, result });
const replyError = (id, code, message) => send({ jsonrpc: '2.0', id, error: { code, message } });

async function onMessage(raw) {
  let msg;
  try { msg = JSON.parse(raw); } catch { replyError(null, -32700, 'ошибка разбора JSON'); return; }
  const { id, method, params } = msg ?? {};
  const isRequest = id !== undefined && id !== null;

  if (method === 'initialize') {
    if (!isRequest) return;
    const asked = params?.protocolVersion;
    reply(id, {
      protocolVersion: PROTOCOLS.has(asked) ? asked : '2024-11-05',
      capabilities: { tools: { listChanged: false } },
      serverInfo: { name: 'rita', version: '1.0.0' },
      instructions: 'Рита — думающая машина МИР: спрашивайте обычными фразами через rita_say. Один session — одна беседа; '
        + 'новая задача — новый session. Обычно detail: brief; full — когда разбираете, почему она так ответила. '
        + 'Она не всеведуща: не поняла — скажет, чего не хватает; это повод уточнить, а не додумывать за неё.',
    });
    return;
  }
  if (method === 'notifications/initialized' || method === 'notifications/cancelled') return;
  if (method === 'ping') { if (isRequest) reply(id, {}); return; }

  if (method === 'tools/list') {
    if (!isRequest) return;
    reply(id, { tools: TOOLS });
    return;
  }
  if (method === 'tools/call') {
    if (!isRequest) return;
    try { reply(id, await callTool(params)); } catch (err) { reply(id, textResult(String(err?.message || err), true)); }
    return;
  }
  if (isRequest) replyError(id, -32601, `метод не поддерживается: ${method}`);
}

// stdin закрывается, когда клиент дошлёт все запросы сразу — выходим только когда доработали.
let stdinClosed = false;
let inflight = 0;
function finish() { if (stdinClosed && inflight === 0) process.exit(0); }

function handle(raw) {
  inflight += 1;
  onMessage(raw).catch((err) => log('ошибка обработки:', err?.message || err)).finally(() => { inflight -= 1; finish(); });
}

process.stdin.on('data', (chunk) => { buf = Buffer.concat([buf, chunk]); pump(); });
process.stdin.on('end', () => { stdinClosed = true; finish(); });
process.stdin.on('error', () => process.exit(1));
log('готов; разговор —', CHAT);
