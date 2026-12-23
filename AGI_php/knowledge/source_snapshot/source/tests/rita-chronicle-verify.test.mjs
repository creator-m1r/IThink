// Летопись одним потоком с проверкой (Rita/tools/alice-chronicle.mjs --streams=world --chars=300 --verify, D-223a):
// часть рассказа нужной длины, Рита читает и записывает новое с меткой части, Алиса проверяет именно эту часть
// (fill-helper verify_these, с ловушкой) — утверждено или пакету не верим. Модель — поддельная, база — своя SQLite.
// Запуск: node --test Rita/tests/rita-chronicle-verify.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawn, spawnSync } from 'node:child_process';
import http from 'node:http';
import { once } from 'node:events';
import { mkdtempSync, readFileSync, rmSync, writeFileSync, mkdirSync, existsSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('летопись: один поток по 300 знаков, проверка записанного из части', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 600000 }, async () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-chronicle-'));
  const prompts = [];
  const STORY = 'Эпоха: двенадцать тысяч лет назад.\nЛюди научились выращивать пшеницу. Мельница — это машина для помола зерна. Мельница состоит из жерновов. Хлеб пекут из муки. Пекарь работает в пекарне и печёт хлеб каждое утро.';
  const srv = http.createServer((req, res) => {
    let s = ''; req.on('data', (c) => { s += c; });
    req.on('end', () => {
      const b = JSON.parse(s); const p = b.messages.at(-1).content; prompts.push(p);
      // Проверка: «да» на каждую строку (ловушку поддельная модель не отличает — тогда пакету не верят).
      const n = (p.match(/^\d+\. /gm) || []).length;
      // Незнакомые понятия заводятся ускоренной записью: карточка и приговор (первый род и область, связей нет).
      const props = b.format?.properties || {};
      const name = (p.match(/^Понятие «([^»]+)»/) || [])[1];
      const content = props.text ? JSON.stringify({ text: `${name[0].toUpperCase()}${name.slice(1)} — это машина. Она нужна людям.`, genus: 'машина', en: '' })
        : props.genus ? JSON.stringify({ genus: 1, domain: 1, ...(props.links ? { links: Array(props.links.minItems).fill(0) } : {}) })
        : /Проверь каждую по смыслу/.test(p) ? Array.from({ length: n }, (_, i) => `${i + 1}: да`).join('\n') : /Напиши следующую часть/.test(p) ? STORY : '';
      res.end(JSON.stringify({ message: { content }, done: true }));
    });
  });
  srv.listen(0, '127.0.0.1'); await once(srv, 'listening');
  try {
    const p = spawn('node', ['Rita/tools/alice-chronicle.mjs', '--streams=world', '--chars=300', '--learn=2', '--verify', `--db=${path.join(dir, 'brain.sqlite')}`],
      { env: { ...process.env, OLLAMA_HOST: `http://127.0.0.1:${srv.address().port}`, RITA_MEMORY_DIR: path.join(dir, 'memory') } });
    let out = ''; p.stdout.on('data', (c) => { out += c; }); p.stderr.on('data', (c) => { out += c; });
    const cdir = path.join(dir, 'chronicle');
    // Ждём две части, затем останавливаем.
    for (let i = 0; i < 400; i++) {
      await new Promise((ok) => setTimeout(ok, 1000));
      try { if (JSON.parse(readFileSync(path.join(cdir, 'world.json'), 'utf8')).part >= 2) break; } catch {}
      if (p.exitCode !== null) break;
    }
    mkdirSync(cdir, { recursive: true }); writeFileSync(path.join(cdir, 'stop'), '1');
    if (p.exitCode === null) await once(p, 'exit');
    const st = JSON.parse(readFileSync(path.join(cdir, 'world.json'), 'utf8'));
    assert.ok(st.part >= 2, out);
    assert.match(prompts.find((x) => /Напиши следующую часть/.test(x)), /250–350 знаков/);
    assert.ok(st.stats.checked >= 1, `проверено ${st.stats.checked}: ${out}`);
    assert.ok(st.stats.approved >= 1 || st.stats.distrusted >= 1, JSON.stringify(st.stats));
    const live = readFileSync(path.join(dir, 'fill', 'live.jsonl'), 'utf8');
    assert.match(live, /Алиса, проверь, что я записала из этой части/);
    // Проверялось записанное именно из части: новые понятия рассказа, заведённые ускоренной записью.
    const q = prompts.find((x) => /Проверь каждую по смыслу/.test(x));
    const learned = prompts.filter((x) => /^Понятие «[^»]+»\. Заполни карточку/.test(x)).map((x) => x.match(/^Понятие «([^»]+)»/)[1]);
    assert.ok(learned.length >= 1, 'новые понятия заведены');
    assert.ok(learned.some((x) => q.toLowerCase().includes(x.slice(0, 4))), `проверка — о заведённом: ${learned.join(', ')}\n${q}`);
  } finally { srv.close(); rmSync(dir, { recursive: true, force: true }); }
});
