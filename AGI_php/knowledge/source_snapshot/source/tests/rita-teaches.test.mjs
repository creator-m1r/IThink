// Рита учит Алису (Rita/tools/rita-teaches.mjs, D-230l): урок из ответов Риты, проверка ученицы, оценка преподавания,
// вопрос ученика; упущенное — в очередь изучения, слабая тема — на повтор. Модель — поддельная, база — своя SQLite.
// Запуск: node --test Rita/tests/rita-teaches.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawn, spawnSync } from 'node:child_process';
import http from 'node:http';
import { once } from 'node:events';
import { mkdtempSync, readFileSync, rmSync, existsSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('уроки Риты: урок, проверка ученицы, оценка, вопрос ученика, упущенное — в очередь', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 600000 }, async () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-teach-'));
  const seen = [];
  const srv = http.createServer((req, res) => {
    let s = ''; req.on('data', (c) => { s += c; });
    req.on('end', () => {
      const b = JSON.parse(s); const p = b.messages.at(-1).content; const props = b.format?.properties || {};
      seen.push(p);
      // Оценка: неполно (3) — тема на повтор; упущено «квазар» (нет в картине мира) — в очередь.
      const out = props.answer ? { answer: 'Он состоит из частей.' } : props.correct ? { correct: 5, complete: 3, clear: 4, errors: [], missing: ['квазар'], question: 'Где живёт кошка?' }
        : props.score ? { score: 4, why: 'по делу' } : {};
      res.end(JSON.stringify({ message: { content: JSON.stringify(out) }, done: true }));
    });
  });
  srv.listen(0, '127.0.0.1'); await once(srv, 'listening');
  try {
    const p = spawn('node', ['Rita/tools/rita-teaches.mjs', '--lessons=1', `--db=${path.join(dir, 'brain.sqlite')}`],
      { env: { ...process.env, OLLAMA_HOST: `http://127.0.0.1:${srv.address().port}`, RITA_MEMORY_DIR: path.join(dir, 'memory') } });
    let out = ''; p.stdout.on('data', (c) => { out += c; }); p.stderr.on('data', (c) => { out += c; });
    const [code] = await once(p, 'exit');
    assert.equal(code, 0, out);
    const st = JSON.parse(readFileSync(path.join(dir, 'teach', 'state.json'), 'utf8'));
    assert.equal(st.lessons, 1, out);
    assert.equal(st.avg.complete, 3);
    assert.equal(st.retry.length, 1, 'неполный урок — тема на повтор');
    assert.equal(st.quiz.all, 1, 'ученицу проверили');
    const live = readFileSync(path.join(dir, 'fill', 'live.jsonl'), 'utf8');
    assert.match(live, /Урок: /);
    assert.match(live, /Отвечаю ученице: /);
    assert.ok(seen.some((x) => /Рита провела урок на тему/.test(x)), 'Алиса оценила урок');
    const q = existsSync(path.join(dir, 'fill', 'queue.txt')) ? readFileSync(path.join(dir, 'fill', 'queue.txt'), 'utf8') : '';
    assert.match(q, /квазар/, 'упущенное — в очередь изучения');
  } finally { srv.close(); rmSync(dir, { recursive: true, force: true }); }
});
