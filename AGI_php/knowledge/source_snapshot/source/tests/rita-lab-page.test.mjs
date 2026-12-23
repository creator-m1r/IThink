// Лаборатория Риты (Rita/tools/rita-lab.mjs): страницы — шаблонные строки, и «\n» в них становится переводом строки
// внутри строки скрипта страницы (страница переставала работать целиком); лента /api/alice/live не должна ронять
// сервер (ссылка на необъявленный «exam»). Запуск: node --test Rita/tests/rita-lab-page.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawn } from 'node:child_process';
import net from 'node:net';
import { once } from 'node:events';
import vm from 'node:vm';

const freePort = async () => { const s = net.createServer().listen(0, '127.0.0.1'); await once(s, 'listening'); const p = s.address().port; s.close(); return p; };

test('лаборатория: скрипты страниц компилируются, лента и состояние отвечают', { timeout: 60000 }, async () => {
  const port = await freePort();
  const lab = spawn('node', ['Rita/tools/rita-lab.mjs', `--port=${port}`], { env: { ...process.env, RITA_LAB_SEATS: 'alice/teacher' }, stdio: ['ignore', 'pipe', 'pipe'] });
  let err = ''; lab.stderr.on('data', (c) => { err += c; });
  try {
    await new Promise((ok, no) => { lab.stdout.on('data', (c) => { if (String(c).includes('Лаборатория Риты')) ok(); }); lab.on('exit', () => no(new Error(err))); });
    const get = (p) => fetch(`http://127.0.0.1:${port}${p}`);
    for (const page of ['/', '/alice', '/weak']) {
      const html = await (await get(page)).text();
      const scripts = [...html.matchAll(/<script>([\s\S]*?)<\/script>/g)].map((m) => m[1]);
      assert.ok(scripts.length, `${page}: нет скрипта`);
      for (const s of scripts) assert.doesNotThrow(() => new vm.Script(s), `${page}: скрипт страницы не компилируется`);
    }
    for (const p of ['/api/alice/live', '/api/alice', '/api/modes']) {
      const r = await get(p);
      assert.equal(r.status, 200, `${p}: ${r.status}`);
      await r.json();
    }
    const live = await (await get('/api/alice/live')).json();
    assert.ok('exam' in live && 'teach' in live && 'queue' in live);
    assert.equal(lab.exitCode, null, `лаборатория упала: ${err}`);
  } finally { lab.kill(); }
});
