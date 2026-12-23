// Экран каталога алгоритмов на настоящем PHP-сервере: каталог, активная версия, карточка, версии,
// настройки, фильтр среды, клавиатура и сохранение настройки через интерфейс.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawn, execFileSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import net from 'node:net';
import { once } from 'node:events';
import { createDocument, createPanel, waitFor } from './fake-admin-dom.mjs';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
const algorithm = 'rita.expression.evaluate';
const freePort = async () => { const listener = net.createServer(); listener.listen(0, '127.0.0.1'); await once(listener, 'listening'); const port = listener.address().port; await new Promise((resolve) => listener.close(resolve)); return port; };

test('Экран каталога работает на настоящем сервере и сохраняет настройку', { timeout: 120000 }, async () => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-catalog-screen-'));
  const env = { ...process.env, MIR_ENV_FILE: path.join(temp, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1', MIR_DB_SQLITE_PATH: path.join(temp, 'mir.sqlite') };
  let server;
  const jar = {};
  const realFetch = globalThis.fetch;
  const previous = { document: globalThis.document, fetch: globalThis.fetch };
  try {
    execFileSync('php', ['scripts/db-migrate.php'], { cwd: root, env, stdio: 'ignore' });
    const stamp = Date.now();
    const adminEmail = `admin-catalog-${stamp}@mir.test`, adminPassword = 'Admin-catalog-123!';
    const userEmail = `user-catalog-${stamp}@mir.test`, userPassword = 'User-catalog-123!';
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

    const variants = `/rita/algorithms/${algorithm}/variants`;
    const draft = {
      type: 'expression', version: 'candidate-screen', sourceVersion: '1', description: 'Версия для экрана каталога',
      inputs: ['x'], config: { expressions: { a: 'x*2', b: 'a+1' } }, dependencies: [],
    };
    const saved = await request('POST', variants, 'admin', draft);
    assert.equal(saved.status, 201);
    const run = await request('POST', `${variants}/candidate-screen/test`, 'admin', { hash: saved.body.hash, examples: [{ input: { x: 3 }, expected: { a: 6, b: 7 } }] });
    assert.equal(run.status, 200);
    assert.equal(run.body.passed, true);
    const prepared = await request('POST', `${variants}/candidate-screen/prepare`, 'admin', { hash: saved.body.hash, runId: run.body.id });
    assert.equal(prepared.status, 200);
    const approved = await request('POST', `${variants}/candidate-screen/approve`, 'admin', { hash: prepared.body.hash });
    assert.equal(approved.status, 200);
    const activated = await request('POST', `${variants}/candidate-screen/activate`, 'admin', { hash: approved.body.hash });
    assert.equal(activated.status, 200);
    assert.equal(activated.body.generation, 1);

    const catalog = (await request('GET', '/rita/algorithms', 'admin')).body.items;
    const expression = catalog.find((item) => item.id === algorithm);
    const clientCount = catalog.filter((item) => item.environment === 'javascript').length;
    assert.ok(clientCount >= 2);

    const doc = createDocument();
    const { panel, container } = createPanel(doc);
    doc.nodes.admAlgorithms = container;
    globalThis.document = doc;
    globalThis.fetch = (url, options = {}) => realFetch(base + url, {
      ...options,
      headers: { ...(options.headers || {}), Cookie: jar.admin },
    });

    await import('../../Rita/js/admin-algorithms.mjs?http=1');
    await waitFor(() => container.querySelectorAll('.adm-catalog__item').length === catalog.length, 'реальный список алгоритмов', { attempts: 2000, delay: 10 });

    assert.equal(panel.hidden, false);
    assert.match(container.textContent, new RegExp(`Зарегистрировано алгоритмов: ${catalog.length}\\.`));
    assert.match(container.textContent, /активная версия: candidate-screen \(поколение 1, совместима\)/);
    assert.match(container.textContent, /RitaExpression::evaluate/);
    assert.match(container.textContent, /simplySupportedBeam/);

    const environment = container.querySelector('select');
    environment.value = 'javascript';
    await environment.dispatch('change');
    assert.equal(container.querySelectorAll('.adm-catalog__item').length, clientCount);
    environment.value = '';
    await environment.dispatch('change');
    assert.equal(container.querySelectorAll('.adm-catalog__item').length, catalog.length);

    const buttons = container.querySelectorAll('.adm-catalog__item');
    buttons[0].focus();
    await buttons[0].dispatch('keydown', { key: 'ArrowDown' });
    assert.equal(doc.activeElement, buttons[1], 'клавиатура переводит фокус по списку');

    const card = container.querySelector('#admAlgorithmCard');
    const expressionButton = buttons.find((button) => button.dataset.id === algorithm);
    await expressionButton.click();
    assert.match(card.textContent, /Загрузка карточки…/);
    await waitFor(() => card.textContent.includes('candidate-screen · активна'), 'реальная карточка с версией', { attempts: 2000, delay: 10 });
    assert.match(card.textContent, /активная версия: candidate-screen \(поколение 1, совместима\)/);
    assert.match(card.textContent, new RegExp(expression.sourceHash));
    assert.match(card.textContent, /Rita\/brain\/knowledge\/rules\/RitaExpression\.php/);
    assert.match(card.textContent, /прогон: /);
    assert.match(card.textContent, /Версии \(1\)/);
    assert.equal(card.focused, true);

    const settingForm = container.querySelectorAll('form').find((node) => node.dataset.key === 'top_k');
    assert.ok(settingForm, 'настройка top_k пришла с сервера');
    const input = settingForm.querySelector('input');
    assert.equal(input.value, '3');
    input.value = '5';
    await settingForm.dispatch('submit');
    await waitFor(() => settingForm.textContent.includes('Сохранено: top_k = 5 (ревизия 1).'), 'сохранение настройки', { attempts: 1000, delay: 10 });

    const settings = (await request('GET', '/rita/settings', 'admin')).body.items.find((item) => item.key === 'top_k');
    assert.deepEqual([settings.value, settings.revision, settings.source], [5, 1, 'admin']);
    const kb = (await request('GET', '/rita/kb')).body;
    assert.equal(kb.tables.param.find((row) => row.k === 'top_k').v, 5);

    assert.equal((await request('GET', '/rita/algorithms')).status, 403);
    assert.equal((await request('GET', '/rita/algorithms', 'user')).status, 403);
  } finally {
    globalThis.document = previous.document;
    globalThis.fetch = previous.fetch;
    server?.kill();
    rmSync(temp, { recursive: true, force: true });
  }
});
