// Песочница учителя (RitaStage, Rita/docs/45-TEACHER-STAGE.md): Алиса пишет понятия и правила в отдельную область, не
// трогая картину мира; проверка привязывает род к картине мира; перенос — после проверки. Модель здесь подставная (тот же
// формат ответа, что у Алисы через Ollama).
// Запуск: node --test Rita/tests/rita-stage.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawn, spawnSync } from 'node:child_process';
import { createServer } from 'node:http';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('Алиса пишет в песочницу, картина мира не тронута до переноса; перенос — понятия, род, определение, правила', { skip: !hasPhp && 'нет php', timeout: 300000 }, async () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-stage-'));
  const db = path.join(dir, 'brain.sqlite');
  const env = { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') };
  const server = createServer((req, res) => {
    let body = ''; req.on('data', (c) => { body += c; });
    req.on('end', () => {
      const topic = /Тема: «([^»]+)»/.exec(JSON.parse(body).messages[0].content)?.[1] ?? 'тема';
      const content = JSON.stringify({
        concepts: [{ name: topic, genus: 'алгоритм', definition: `${topic[0].toUpperCase()}${topic.slice(1)} — это алгоритм, который решает задачу по шагам.`, relations: [{ rel: 'used_for', obj: 'поиск' }] }],
        rules: [{ kind: 'algorithm', title: `Как работает ${topic}`, body: `Сначала условие проверяется, затем ${topic} повторяет шаг, пока задача не решена.`, example: 'пример шага' }],
      });
      res.setHeader('Content-Type', 'application/json'); res.end(JSON.stringify({ message: { content } }));
    });
  });
  await new Promise((ok) => server.listen(0, '127.0.0.1', ok));
  try {
    const host = `http://127.0.0.1:${server.address().port}`;
    await new Promise((ok, bad) => {
      const p = spawn('node', ['Rita/tools/alice-stage.mjs', '--area=programming.algorithms', '--limit=2', `--db=${db}`], { env: { ...env, OLLAMA_HOST: host }, stdio: 'pipe' });
      let err = ''; p.stderr.on('data', (d) => { err += d; });
      p.on('exit', (code) => (code === 0 ? ok() : bad(new Error(err))));
    });
    const st = (...a) => JSON.parse(execFileSync('php', ['Rita/tools/stage.php', ...a, `--db=${db}`], { encoding: 'utf8', env }).trim().split('\n').pop()).result;
    const sum = st('summary');
    assert.ok((sum.concepts.ok ?? 0) >= 1, JSON.stringify(sum));
    assert.ok((sum.rules.ok ?? 0) >= 1, JSON.stringify(sum));
    const php = (code) => execFileSync('php', ['-r', `$p = new PDO('sqlite:' . $argv[1]); ${code}`, db], { encoding: 'utf8' });
    assert.equal(php(`echo $p->query("SELECT COUNT(*) FROM rita_concept WHERE source LIKE 'teacher:%'")->fetchColumn();`), '0', 'до переноса картина мира не тронута');
    const moved = st('transfer');
    assert.ok(moved.concepts >= 1 && moved.rules >= 1, JSON.stringify(moved));
    assert.ok(Number(php(`echo $p->query("SELECT COUNT(*) FROM rita_relation WHERE rel = 'is_a' AND obj = 'obj:algorithm' AND source LIKE 'teacher:alice:%'")->fetchColumn();`)) >= 1, 'род привязан к картине мира');
    assert.ok(Number(php(`echo $p->query("SELECT COUNT(*) FROM rita_rule_book")->fetchColumn();`)) >= 1);
    const ctx = st('context', 'алгоритм');
    assert.ok(ctx.known.some((k) => k.id === 'obj:algorithm'));
  } finally { server.close(); rmSync(dir, { recursive: true, force: true }); }
});
