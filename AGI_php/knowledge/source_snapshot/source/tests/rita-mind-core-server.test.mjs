// Ядро исполнения решений на настоящем PHP-сервере и SQLite: вход уходит в маршруты разума,
// вывод, объяснение, аналогия и уточнение приходят из PHP, а свободная беглость берётся
// только у внедрённого провайдера после символического «не знаю».
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawn, execFileSync } from 'node:child_process';
import { mkdtempSync, readFileSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import net from 'node:net';
import { once } from 'node:events';
import { createMindCore } from '../../Rita/js/rita-mind-core.mjs';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
const freePort = async () => {
  const listener = net.createServer();
  listener.listen(0, '127.0.0.1');
  await once(listener, 'listening');
  const port = listener.address().port;
  await new Promise((resolve) => listener.close(resolve));
  return port;
};

test('разум через настоящий PHP: вывод, объяснение, аналогия, уточнение и модель', { timeout: 180000 }, async () => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-core-'));
  const env = { ...process.env, MIR_ENV_FILE: path.join(temp, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1', MIR_DB_SQLITE_PATH: path.join(temp, 'mir.sqlite') };
  let server;
  try {
    execFileSync('php', ['scripts/db-migrate.php'], { cwd: root, env, stdio: 'ignore' });
    const port = await freePort();
    const base = `http://127.0.0.1:${port}`;
    server = spawn('php', ['-d', 'display_errors=0', '-S', `127.0.0.1:${port}`, '-t', '.', 'Rita/tests/mind-server.php'], { cwd: root, env, stdio: ['ignore', 'ignore', 'pipe'] });
    for (let n = 0; n < 200; n++) {
      if (await fetch(base + '/health').then((response) => response.ok).catch(() => false)) break;
      await new Promise((resolve) => setTimeout(resolve, 50));
    }

    const snapshot = JSON.parse(readFileSync(path.join(root, 'Rita/snapshot/kb.json'), 'utf8'));
    const mind = createMindCore({ fetchImpl: fetch, baseUrl: base + '/api/v1/rita', snapshot });

    const facts = [
      { id: 'f1', subject: 'a', predicate: 'is_a', object: 'b' },
      { id: 'f2', subject: 'b', predicate: 'is_a', object: 'c' },
      { id: 'f3', subject: 'c', predicate: 'is_a', object: 'd' },
    ];
    const rule = { id: 'r1', if: [{ subject: '?x', predicate: 'is_a', object: '?y' }, { subject: '?y', predicate: 'is_a', object: '?z' }], then: { subject: '?x', predicate: 'is_a', object: '?z' } };
    const reasoned = await mind.reason({ facts, rules: [rule], limits: { maxDepth: 8, maxSteps: 20, maxMillis: 2000 } });
    assert.equal(reasoned.via, 'php');
    assert.equal(reasoned.stop, 'complete');
    assert.deepEqual(reasoned.facts.filter((fact) => fact.depth > 0).map((fact) => [fact.subject, fact.object, fact.depth]), [['a', 'c', 1], ['b', 'd', 1], ['a', 'd', 2]]);
    assert.equal(reasoned.steps.length, 3);

    const limited = await mind.reason({ facts, rules: [rule], limits: { maxDepth: 1, maxSteps: 20, maxMillis: 2000 } });
    assert.equal(limited.stop, 'depth_limit');
    assert.equal(limited.partial, true);

    const explained = await mind.explain({ entity: 'heart' });
    assert.equal(explained.via, 'php');
    assert.equal(explained.title, 'Сердце');
    assert.ok(explained.evidence.includes('heart_function'));
    assert.match(explained.text, /Кровеносная/);

    const analogy = await mind.analogy({ source: 'russia', target: 'france' });
    assert.equal(analogy.via, 'php');
    assert.ok(analogy.mapping.some((pair) => pair.source === 'russia' && pair.target === 'france'));
    assert.ok(analogy.matched.length >= 1);

    const ambiguous = await mind.ambiguous({ text: 'Австралия' });
    assert.equal(ambiguous.via, 'php');
    assert.equal(ambiguous.status, 'ambiguous');
    assert.equal(ambiguous.selected, null);
    assert.deepEqual(ambiguous.meanings.map((meaning) => meaning.entity), ['australia', 'australia_continent']);

    const first = await mind.dialogue({ state: {}, text: 'расскажи про сердце' });
    assert.equal(first.via, 'php');
    assert.equal(first.source, 'symbolic');
    assert.deepEqual(first.state.context, ['heart']);
    assert.match(first.reply, /Сердце/);
    const second = await mind.dialogue({ state: first.state, text: 'а где оно?' });
    assert.match(second.reply, /Кровеносная/);

    await assert.rejects(mind.reason({ facts: [], nope: 1 }), (error) => error.status === 422 && error.code === 'VALIDATION_ERROR');
    await assert.rejects(mind.explain({ entity: '__nope__' }), (error) => error.status === 404 && error.code === 'NOT_FOUND');

    const asked = [];
    const withModel = createMindCore({ fetchImpl: fetch, baseUrl: base + '/api/v1/rita', snapshot, ask: async (question, context) => {
      asked.push({ question, context });
      return { text: 'Модельный ответ', model: 'stub-client/1' };
    } });
    const model = await withModel.dialogue({ state: {}, text: 'что такое квантовая запутанность?' });
    assert.equal(model.via, 'model');
    assert.equal(model.source, 'model');
    assert.equal(model.model, 'stub-client/1');
    assert.equal(model.reply, 'Модельный ответ');
    assert.equal(asked.length, 1);
    assert.equal(asked[0].context.topic, null);
    assert.equal(asked[0].context.goal, 'что такое квантовая запутанность?');
  } finally {
    server?.kill();
    rmSync(temp, { recursive: true, force: true });
  }
});
