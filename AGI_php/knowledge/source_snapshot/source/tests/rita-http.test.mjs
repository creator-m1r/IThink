// Рита over HTTP with the real Anthropic PHP SDK against a local mock of the Messages API:
// verifies the request the SDK sends (model, fallbacks, cached system prompt, key) and the HTTP boundary.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawn, execFileSync } from 'node:child_process';
import { mkdtempSync, rmSync, existsSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import net from 'node:net';
import http from 'node:http';
import { once } from 'node:events';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
const freePort = async () => { const l = net.createServer(); l.listen(0, '127.0.0.1'); await once(l, 'listening'); const p = l.address().port; await new Promise(r => l.close(r)); return p; };

test('Rita HTTP boundary and Claude request shape', { timeout: 90000, skip: !existsSync(path.join(root, 'vendor/autoload.php')) && 'composer install required' }, async t => {
  const seen = [];
  const mock = http.createServer((req, res) => {
    let body = ''; req.on('data', c => { body += c; }); req.on('end', () => {
      seen.push({ url: req.url, headers: req.headers, body: JSON.parse(body || '{}') });
      res.writeHead(200, { 'content-type': 'application/json' });
      res.end(JSON.stringify({ id: 'msg_test', type: 'message', role: 'assistant', model: 'claude-opus-5-5', content: [{ type: 'text', text: 'Здравствуйте! Я Рита. Начните с Мечты.' }], stop_reason: 'end_turn', stop_sequence: null, usage: { input_tokens: 120, output_tokens: 18 } }));
    });
  });
  const mockPort = await freePort(); mock.listen(mockPort, '127.0.0.1'); await once(mock, 'listening');
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-'));
  const env = { ...process.env, MIR_ENV_FILE: path.join(temp, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1', MIR_DB_SQLITE_PATH: path.join(temp, 'mir.sqlite'), MIR_FILE_STORAGE_PATH: path.join(temp, 'files'), MIR_KEY_PROVIDER: 'local', MIR_STAFF_MFA_REQUIRED: '0', MIR_MAIL_TRANSPORT: 'off',
    MIR_ANTHROPIC_API_KEY: 'sk-test-rita', MIR_RITA_DEFAULT: '1', MIR_ANTHROPIC_BASE_URL: `http://127.0.0.1:${mockPort}`, ANTHROPIC_BASE_URL: 'http://127.0.0.1:9/never-used' };
  let server;
  try {
    execFileSync('php', ['scripts/db-migrate.php'], { cwd: root, env, stdio: 'ignore' });
    const port = await freePort(); const base = `http://127.0.0.1:${port}`;
    server = spawn('php', ['-d', 'display_errors=0', '-S', `127.0.0.1:${port}`, '-t', '.', 'server/dev-router.php'], { cwd: root, env });
    for (let n = 0; n < 100 && !(await fetch(base + '/health').then(r => r.ok).catch(() => false)); n++) await new Promise(r => setTimeout(r, 50));
    const jar = {};
    const request = async (method, route, as, body) => {
      const r = await fetch(base + '/api/v1' + route, { method, headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi', ...(as && jar[as] ? { Cookie: jar[as] } : {}) }, ...(body === undefined ? {} : { body: JSON.stringify(body) }) });
      const cookie = r.headers.get('set-cookie'); if (as && cookie && cookie.startsWith('mir_session=')) jar[as] = cookie.split(';')[0];
      return { status: r.status, body: await r.json().catch(() => null) };
    };
    await request('POST', '/auth/register', 'anna', { name: 'Анна', email: `anna-${Date.now()}@mir.test`, password: 'Rita-test-123!' });
    await request('POST', '/auth/register', 'boris', { name: 'Борис', email: `boris-${Date.now()}@mir.test`, password: 'Rita-test-123!' });
    await request('POST', '/dreams', 'boris', { title: 'Секретная мечта Бориса', description: 'Только моя', visibility: 'private' });
    await request('POST', '/dreams', 'anna', { title: 'Тихий насос', description: 'Хочу бесшумный насос' });

    assert.equal((await request('GET', '/rita/status', null)).body.connected, true);
    assert.equal((await request('POST', '/rita/ask', null, { question: 'Привет' })).status, 401);
    const r = await request('POST', '/rita/ask', 'anna', { question: 'С чего начать?' });
    assert.equal(r.status, 200, JSON.stringify(r.body)); assert.match(r.body.answer, /Я Рита/);
    assert.ok(r.body.sources.some(s => s.type === 'dream'));

    assert.equal(seen.length, 1); const call = seen[0];
    assert.equal(call.url, '/v1/messages?beta=true');
    assert.equal(call.headers['x-api-key'], 'sk-test-rita');
    assert.match(call.headers['anthropic-beta'], /server-side-fallback-2026-07-01/);
    assert.equal(call.body.model, 'claude-opus-5-5');
    assert.equal(call.body.fallbacks, 'default');
    assert.equal(call.body.output_config.effort, 'medium');
    assert.equal(call.body.system[0].cache_control.type, 'ephemeral');
    assert.ok(!('thinking' in call.body) && !('temperature' in call.body), 'no parameters Opus 5.5 rejects');
    const sent = call.body.messages.at(-1).content;
    assert.match(typeof sent === 'string' ? sent : JSON.stringify(sent), /Тихий насос/);
    assert.doesNotMatch(JSON.stringify(call.body), /Секретная мечта Бориса/, 'another user\'s private data never leaves the server');

    const h = await request('GET', '/rita/history', 'anna');
    assert.equal(h.body.items.length, 1);
    assert.equal((await request('GET', '/rita/history', 'boris')).body.items.length, 0);
    assert.equal((await request('POST', '/rita/ask', 'anna', { question: 'x', projectId: 'prj_nope' })).status, 404);
    assert.equal(seen.length, 1, 'a refused project question never reaches the model');
  } finally {
    if (server && server.exitCode === null) { server.kill('SIGTERM'); await once(server, 'exit').catch(() => {}); }
    mock.close(); rmSync(temp, { recursive: true, force: true });
  }
});
