// Экран проверки и подтверждения на настоящем PHP-сервере и SQLite: форма кандидата, примеры,
// диагностика, подготовка, подтверждение, активация, история, конфликт версии и отказ без роли.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawn, execFileSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import net from 'node:net';
import { once } from 'node:events';
import { createDocument, createPanel, waitFor, tick } from './fake-admin-dom.mjs';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
const algorithm = 'rita.expression.evaluate';
const freePort = async () => { const listener = net.createServer(); listener.listen(0, '127.0.0.1'); await once(listener, 'listening'); const port = listener.address().port; await new Promise((resolve) => listener.close(resolve)); return port; };

test('Форма экрана проходит кандидата, примеры, подготовку, подтверждение и активацию на настоящем сервере', { timeout: 180000 }, async () => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-verification-'));
  const env = { ...process.env, MIR_ENV_FILE: path.join(temp, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1', MIR_DB_SQLITE_PATH: path.join(temp, 'mir.sqlite') };
  let server;
  const jar = {};
  const realFetch = globalThis.fetch;
  const previous = { document: globalThis.document, fetch: globalThis.fetch };
  try {
    execFileSync('php', ['scripts/db-migrate.php'], { cwd: root, env, stdio: 'ignore' });
    const stamp = Date.now();
    const adminEmail = `admin-verify-${stamp}@mir.test`, adminPassword = 'Admin-verify-123!';
    const userEmail = `user-verify-${stamp}@mir.test`, userPassword = 'User-verify-123!';
    execFileSync('php', ['scripts/create-admin.php', `--email=${adminEmail}`, '--name=Администратор', '--roles=SUPER_ADMIN', `--password=${adminPassword}`], { cwd: root, env, stdio: 'ignore' });
    execFileSync('php', ['scripts/create-admin.php', `--email=${userEmail}`, '--name=Пользователь', '--roles=CUSTOMER', `--password=${userPassword}`], { cwd: root, env, stdio: 'ignore' });

    const port = await freePort();
    const base = `http://127.0.0.1:${port}`;
    server = spawn('php', ['-d', 'display_errors=0', '-S', `127.0.0.1:${port}`, '-t', '.', 'server/dev-router.php'], { cwd: root, env, stdio: ['ignore', 'ignore', 'pipe'] });
    for (let attempt = 0; attempt < 200; attempt++) {
      if (await fetch(base + '/health').then((response) => response.ok).catch(() => false)) break;
      await new Promise((resolve) => setTimeout(resolve, 50));
    }
    const request = async (method, route, as, body) => {
      const response = await realFetch(base + '/api/v1' + route, {
        method,
        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi', ...(as && jar[as] ? { Cookie: jar[as] } : {}) },
        body: body === undefined ? undefined : JSON.stringify(body),
      });
      const cookie = response.headers.get('set-cookie');
      if (as && cookie && cookie.startsWith('mir_session=')) jar[as] = cookie.split(';')[0];
      return { status: response.status, body: await response.json().catch(() => null) };
    };
    const login = async (as, email, password) => assert.equal((await request('POST', '/auth/login', as, { email, password })).status, 200);

    await login('admin', adminEmail, adminPassword);
    await login('user', userEmail, userPassword);

    assert.equal((await request('GET', '/rita/algorithms')).status, 403, 'гость не читает административный каталог');
    assert.equal((await request('GET', '/rita/algorithms', 'user')).status, 403, 'пользователь без роли не читает каталог');

    const doc = createDocument();
    const { panel, container } = createPanel(doc, { view: 'verification', containerId: 'admAlgorithmVerification' });
    doc.nodes.admAlgorithmVerification = container;
    globalThis.document = doc;
    globalThis.fetch = (url, options = {}) => realFetch(base + url, {
      ...options,
      headers: { ...(options.headers || {}), Cookie: jar.admin },
    });

    await import('../../Rita/js/admin-verification.mjs?http=1');
    await waitFor(() => container.querySelector('[data-role="candidate-form"]') && container.textContent.includes('Версии (0)'), 'форма кандидата на настоящем сервере', { attempts: 2000, delay: 10 });
    assert.equal(panel.hidden, false);
    assert.match(container.textContent, /Права проверяет сервер/);
    assert.equal(container.querySelector('[data-role="algorithm"]').value, algorithm);

    container.querySelector('[data-field="version"]').value = 'candidate-screen-two';
    container.querySelector('[data-field="description"]').value = 'Версия для сквозной проверки формы';
    await container.querySelector('[data-role="candidate-form"]').dispatch('submit');
    await waitFor(() => container.textContent.includes('Проверка схемы: кандидат допустим.'), 'диагностика настоящего кандидата', { attempts: 2000, delay: 10 });
    assert.match(container.textContent, /Кандидат создан: candidate-screen-two/);
    assert.match(container.textContent, /Выходы a, b/);

    container.querySelector('[data-example-input="x"]').value = '3';
    container.querySelector('[data-example-expected="a"]').value = '6';
    container.querySelector('[data-example-expected="b"]').value = '7';
    await container.querySelector('[data-role="examples-form"]').dispatch('submit');
    await waitFor(() => container.textContent.includes('Прогон примеров: пройдено 1 из 1.'), 'настоящий прогон примеров', { attempts: 2000, delay: 10 });
    assert.match(container.textContent, /факт: a=6, b=7/);

    await container.querySelector('[data-role="prepare"]').click();
    await waitFor(() => container.textContent.includes('Версия подготовлена: candidate-screen-two.'), 'подготовка на сервере', { attempts: 2000, delay: 10 });
    assert.match(container.textContent, /Подготовленная версия/);

    await container.querySelector('[data-role="approve"]').click();
    await waitFor(() => container.textContent.includes('Версия подтверждена: candidate-screen-two.'), 'подтверждение на сервере', { attempts: 2000, delay: 10 });
    assert.match(container.textContent, /Подтверждённая версия/);

    await container.querySelector('[data-role="activate"]').click();
    await waitFor(() => container.textContent.includes('Версия активирована: candidate-screen-two, поколение 1.'), 'активация на сервере', { attempts: 2000, delay: 10 });
    assert.match(container.textContent, /Активная версия: candidate-screen-two \(поколение 1, совместима с обработчиком\)/);
    assert.match(container.textContent, /candidate-screen-two · активна/);
    assert.match(container.textContent, /Журнал действий \(3\)/);

    const versions = (await request('GET', `/rita/algorithms/${algorithm}/versions`, 'admin')).body;
    const version = versions.items.find((entry) => entry.version === 'candidate-screen-two');
    assert.ok(version, 'версия сохранена в реестре');
    assert.equal(version.state, 'active');
    assert.match(version.hash, /^[a-f0-9]{64}$/);
    assert.match(version.runId, /^[a-f0-9]{32}$/);
    assert.equal(versions.activeVersion, 'candidate-screen-two');

    const history = (await request('GET', `/rita/algorithms/${algorithm}/history?limit=20`, 'admin')).body;
    assert.deepEqual(history.items.map((event) => event.action), ['activate', 'approve', 'prepare']);

    const executed = await request('POST', `/rita/algorithms/${algorithm}/active/run`, 'admin', { inputs: { x: 3 } });
    assert.equal(executed.status, 200);
    assert.deepEqual(executed.body.values, { a: 6, b: 7 }, 'сервер исполняет именно активированную версию');

    container.querySelector('[data-field="version"]').value = 'candidate-screen-two';
    await container.querySelector('[data-role="candidate-form"]').dispatch('submit');
    await waitFor(() => container.textContent.includes('Конфликт версий: Версия алгоритма уже существует.'), 'конфликт версии из сервера', { attempts: 2000, delay: 10 });
    assert.match(container.querySelector('[data-role="candidate-status"]').textContent, /Конфликт версий/);

    assert.equal((await request('POST', `/rita/algorithms/${algorithm}/variants`, 'user', { type: 'expression', version: 'forbidden', sourceVersion: '1', description: 'Запрещено', inputs: ['x'], config: { expressions: { a: 'x' } }, dependencies: [] })).status, 403, 'пользователь без роли не создаёт кандидата');
    assert.equal((await request('GET', `/rita/algorithms/${algorithm}/versions`, 'user')).status, 403);
    assert.equal((await request('POST', `/rita/algorithms/${algorithm}/variants/candidate-screen-two/approve`, 'user', { hash: version.hash })).status, 403);

    const forbiddenDoc = createDocument();
    const forbidden = createPanel(forbiddenDoc, { view: 'verification', containerId: 'admAlgorithmVerification' });
    forbiddenDoc.nodes.admAlgorithmVerification = forbidden.container;
    globalThis.document = forbiddenDoc;
    globalThis.fetch = (url, options = {}) => realFetch(base + url, {
      ...options,
      headers: { ...(options.headers || {}), Cookie: jar.user },
    });
    await import('../../Rita/js/admin-verification.mjs?http=forbidden');
    await waitFor(() => forbidden.container.textContent === '', 'скрытие раздела без административной роли', { attempts: 2000, delay: 10 });
    await tick();
    assert.equal(forbidden.panel.hidden, true, 'раздел не открывается пользователю без административной роли');
  } finally {
    globalThis.document = previous.document;
    globalThis.fetch = previous.fetch;
    server?.kill();
    rmSync(temp, { recursive: true, force: true });
  }
});
