// Алиса строит картину мира напрямую (Rita/tools/alice-build.mjs, D-231l): одна область — один ответ, запись сразу под
// защитой (только новое, род — понятие Риты), отдельный файл Алисы разворачивается в чистой памяти как папка машины.
// Модель — поддельная, база — своя SQLite. Запуск: node --test Rita/tests/alice-build.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawn, spawnSync, execFileSync } from 'node:child_process';
import http from 'node:http';
import { once } from 'node:events';
import { mkdtempSync, readFileSync, rmSync, existsSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('Алиса строит: понятие с родом Риты записано, без рода — нет, связь записана, файл Алисы разворачивается', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 600000 }, async () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'alice-build-'));
  const file = path.join(dir, 'mem', 'alice', 'alice.sql');
  const seen = [];
  const srv = http.createServer((req, res) => {
    let s = ''; req.on('data', (c) => { s += c; });
    req.on('end', () => {
      const b = JSON.parse(s); seen.push(b.messages.at(-1).content);
      const out = { concepts: [
        { name: 'квазар', genus: 'галактика', text: 'Квазар — это очень яркое ядро далёкой галактики. Его свет идёт миллиарды лет.' },
        { name: 'секстант', genus: 'навигационный прибор древности', text: 'Секстант — это прибор моряка.' }],
        links: [{ subj: 'квазар', field: 'входит_в', obj: 'вселенная' }, { subj: 'кошка', field: 'ест', obj: 'кошка' }] };
      res.end(JSON.stringify({ message: { content: JSON.stringify(out) }, done: true }));
    });
  });
  srv.listen(0, '127.0.0.1'); await once(srv, 'listening');
  try {
    const p = spawn('node', ['Rita/tools/alice-build.mjs', '--steps=1', `--db=${path.join(dir, 'brain.sqlite')}`, `--file=${file}`],
      { env: { ...process.env, OLLAMA_HOST: `http://127.0.0.1:${srv.address().port}`, RITA_MEMORY_DIR: path.join(dir, 'memory') } });
    let out = ''; p.stdout.on('data', (c) => { out += c; }); p.stderr.on('data', (c) => { out += c; });
    const [code] = await once(p, 'exit');
    assert.equal(code, 0, out);
    const st = JSON.parse(readFileSync(path.join(dir, 'build', 'state.json'), 'utf8'));
    assert.equal(st.steps, 1);
    assert.equal(st.concepts, 1, `понятие с родом Риты — да, с неизвестным родом — нет: ${out}`);
    assert.equal(st.links, 1, `связь квазар → Вселенная; кошка ест кошку — нет: ${out}`);
    assert.match(seen[0], /Картина мира Риты, область/);
    assert.match(seen[0], /Роды в этой области/);
    assert.ok(existsSync(file) && existsSync(path.join(dir, 'mem', 'alice', 'MANIFEST.json')));
    const sql = readFileSync(file, 'utf8');
    assert.match(sql, /REPLACE INTO rita_concept .*obj:kvazar|REPLACE INTO rita_concept .*квазар/s);
    // Файл Алисы разворачивается в чистой памяти как папка машины.
    const code2 = `require 'Rita/brain/core/think/RitaThink.php'; $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]); $w = new RitaWorld($m, new RitaTrace());
      echo json_encode(['id' => $w->findByName('квазар', [])]);`;
    const r = JSON.parse(execFileSync('php', ['-r', code2, path.join(dir, 'fresh.sqlite'), path.join(dir, 'mem')], { encoding: 'utf8' }));
    assert.ok(r.id, 'понятие Алисы есть после развёртывания её файла');
  } finally { srv.close(); rmSync(dir, { recursive: true, force: true }); }
});
