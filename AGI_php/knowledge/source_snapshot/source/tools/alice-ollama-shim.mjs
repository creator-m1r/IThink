// Прослойка Ollama → llama.cpp для локальной Алисы (D-482m): инструменты Риты говорят по протоколу Ollama (/api/chat,
// /api/generate, /api/tags), а модель YandexGPT-5 Lite 8B работает в llama-server (OpenAI-совместимый /v1/chat/completions).
// Схема JSON (format) передаётся как response_format, у ответов по схеме предел токенов не меньше 2500 (иначе JSON
// обрывается). Порт — ALICE_SHIM_PORT (11435), сервер — ALICE_UPSTREAM (http://127.0.0.1:8081). Запуск — alice-run.sh.
import http from 'node:http';
const UP = process.env.ALICE_UPSTREAM || 'http://127.0.0.1:8081';
http.createServer(async (req, res) => {
  let body = ''; for await (const c of req) body += c;
  try {
    if (req.url === '/api/tags') { res.end(JSON.stringify({ models: [{ name: 'alice' }] })); return; }
    if (req.url !== '/api/chat' && req.url !== '/api/generate') { res.statusCode = 404; res.end('{}'); return; }
    const j = JSON.parse(body || '{}'); const o = j.options || {};
    const messages = j.messages || [{ role: 'user', content: (j.system ? j.system + '\n\n' : '') + (j.prompt || '') }];
    const r = await fetch(`${UP}/v1/chat/completions`, { method: 'POST', headers: { 'content-type': 'application/json' },
      body: JSON.stringify({ model: 'alice', messages, temperature: o.temperature ?? 0.7, max_tokens: j.format && typeof j.format === 'object' ? Math.max(2500, o.num_predict || 0) : (o.num_predict > 0 ? o.num_predict : 1024), stream: false,
        ...(j.format === 'json' ? { response_format: { type: 'json_object' } } : (j.format && typeof j.format === 'object' ? { response_format: { type: 'json_object', schema: j.format } } : {})) }) }).then((x) => x.json());
    const text = r.choices?.[0]?.message?.content ?? '';
    res.setHeader('content-type', 'application/json');
    res.end(JSON.stringify(req.url === '/api/chat' ? { model: j.model, message: { role: 'assistant', content: text }, done: true } : { model: j.model, response: text, done: true }));
  } catch (e) { res.statusCode = 500; res.end(JSON.stringify({ error: String(e) })); }
}).listen(Number(process.env.ALICE_SHIM_PORT || 11435), '127.0.0.1', () => console.log('alice shim on ' + (process.env.ALICE_SHIM_PORT || 11435)));
