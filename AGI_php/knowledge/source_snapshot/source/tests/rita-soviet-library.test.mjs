import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { mkdir, mkdtemp, readFile, readdir, rename, rm, writeFile, symlink } from 'node:fs/promises';
import { spawn } from 'node:child_process';
import { createHash } from 'node:crypto';
import os from 'node:os';
import path from 'node:path';
import { createSourceBrowser } from '../js/rita-source-browser.mjs';
import { createSovietLibrary, parseBookCard } from '../js/rita-soviet-library.mjs';

const SITE = 'https://sovetskie-uchebniki.ru'; const DISK = 'https://disk.yandex.ru';
test('разбирает Book, год, форматы и опубликованный data-id без выполнения скрипта', () => { const card = parseBookCard('<script>throw Error()</script><script type="application/ld+json">{"@type":"Book","name":"Химия","author":{"name":"Рудзитис"},"datePublished":"1989"}</script><a href="/x.pdf">PDF</a><button class="download-book" data-id="abc-1">скачать</button>', `${SITE}/khimiya`); assert.deepEqual(card, { title: 'Химия', author: 'Рудзитис', year: '1989', formats: ['pdf'], sourceUrl: `${SITE}/khimiya`, dataId: 'abc-1', publicUrl: `${DISK}/d/abc-1` }); });

test('полный локальный каталог, редирект, конфликт имён, обрыв и возобновление', async () => {
  const root = await mkdtemp(path.join(os.tmpdir(), 'rita-books-')); const outside = await mkdtemp(path.join(os.tmpdir(), 'rita-project-')); const calls = []; const bodies = {
    [`${SITE}/sitemap.xml`]: '<urlset><loc>/section-a</loc><loc>/section-b</loc></urlset>', [`${SITE}/section-a`]: '<a href="/one">one</a><a href="/same-a">same</a>', [`${SITE}/section-b`]: '<a href="/two">two</a><a href="/same-b">same</a>',
    [`${SITE}/one`]: '<script type="application/ld+json">{"@type":"Book","name":"Один","author":"А","datePublished":"1980"}</script><button class="download-book" data-id="one">x</button><a href="/one.pdf">PDF</a>', [`${SITE}/two`]: '<script type="application/ld+json">{"@type":"Book","name":"Один","author":"Б","datePublished":"1981"}</script><button class="download-book" data-id="two">x</button><a href="/two.pdf">PDF</a>', [`${SITE}/same-a`]: '<button class="download-book" data-id="same">x</button>', [`${SITE}/same-b`]: '<button class="download-book" data-id="same">x</button>',
  };
  const transport = async (url) => { calls.push(url); if (url === `${DISK}/d/one`) return { status: 302, url, headers: { location: '/file-one' } }; if (url === `${DISK}/file-one`) return { status: 200, url, headers: { 'content-type': 'application/pdf', 'content-length': '8' }, body: (async function* () { yield new TextEncoder().encode('%PDF-one'); })() }; if (url === `${DISK}/d/two`) return { status: 200, url, headers: { 'content-type': 'application/pdf' }, body: new TextEncoder().encode('broken').buffer, arrayBuffer: async () => { throw new Error('обрыв'); } }; if (url === `${DISK}/d/same`) return { status: 302, url, headers: { location: 'https://outside.test/file' } }; return { status: 200, ok: true, url, headers: { 'content-type': 'text/html' }, body: bodies[url] || '', text: async () => bodies[url] || '' }; };
  const browser = createSourceBrowser({ transport, allowedSites: [SITE, DISK] }); const library = createSovietLibrary({ browser, libraryPath: root, projectRoot: outside, freeBytes: () => 1e9 }); const state = await library.discover(); assert.equal(state.progress.found, 3); assert.equal(new Set(state.books.map((b) => b.folder)).size, 3); const paused = await createSovietLibrary({ browser, libraryPath: root, projectRoot: outside, freeBytes: () => 0 }).downloadPending(); assert.equal(paused.progress.downloaded, 0); const result = await library.downloadPending(); assert.equal(result.progress.downloaded, 1); assert.ok(result.books.find((b) => b.dataId === 'two').status !== 'downloaded'); const again = await library.downloadPending(); assert.equal(again.progress.downloaded, 1); assert.ok(calls.filter((url) => url === `${DISK}/d/one`).length >= 1); await rm(root, { recursive: true, force: true }); await rm(outside, { recursive: true, force: true });
});

test('не меняет постоянную память и не принимает каталог внутри проекта или без места', async () => { const root = await mkdtemp(path.join(os.tmpdir(), 'rita-project-')); const browser = { read: async () => ({ body: '' }), crawl: async () => ({ pages: [] }), downloadBook: async () => ({}) }; assert.throws(() => createSovietLibrary({ browser, libraryPath: root, projectRoot: root }), /вне корня/); const outside = await mkdtemp(path.join(os.tmpdir(), 'rita-books-')); const library = createSovietLibrary({ browser, libraryPath: outside, projectRoot: root, freeBytes: () => 0 }); await writeFile(path.join(root, 'memory.sqlite'), 'unchanged'); const state = await library.status(); assert.deepEqual(state.books, []); assert.equal(await readFile(path.join(root, 'memory.sqlite'), 'utf8'), 'unchanged'); await rm(root, { recursive: true, force: true }); await rm(outside, { recursive: true, force: true }); });

test('символьная ссылка не позволяет выбрать каталог внутри проекта', async () => {
  const project = await mkdtemp(path.join(os.tmpdir(), 'rita-project-'));
  const outside = await mkdtemp(path.join(os.tmpdir(), 'rita-link-'));
  try {
    await symlink(project, path.join(outside, 'link'));
    assert.throws(() => createSovietLibrary({ browser: { read() {}, downloadBook() {} }, libraryPath: path.join(outside, 'link', 'books'), projectRoot: project }), /вне корня/);
  } finally { await rm(project, { recursive: true, force: true }); await rm(outside, { recursive: true, force: true }); }
});

test('повреждённая очередь не заменяется пустой', async () => {
  const root = await mkdtemp(path.join(os.tmpdir(), 'rita-books-'));
  try {
    await writeFile(path.join(root, 'library.json'), '{broken');
    const library = createSovietLibrary({ browser: { read() {}, downloadBook() {} }, libraryPath: root });
    await assert.rejects(library.status(), SyntaxError);
    assert.equal(await readFile(path.join(root, 'library.json'), 'utf8'), '{broken');
  } finally { await rm(root, { recursive: true, force: true }); }
});

test('вложенная sitemap сохраняет ошибки и не объявляет обход полным', async () => {
  const root = await mkdtemp(path.join(os.tmpdir(), 'rita-books-')); const outside = await mkdtemp(path.join(os.tmpdir(), 'rita-project-'));
  const browser = {
    read: async (url) => url.endsWith('root.xml') ? { body: '<sitemapindex><loc>child.xml</loc><loc>missing.xml</loc></sitemapindex>' } : url.endsWith('child.xml') ? { body: '<urlset><loc>book</loc></urlset>' } : url.endsWith('missing.xml') ? { error: 'нет карты' } : { body: '' },
    crawl: async (url) => url.endsWith('/book') ? { pages: [{ finalUrl: url, body: '<button class="download-book" data-id="b1"></button><a href="/b.pdf">PDF</a>' }], errors: [] } : { pages: [], errors: [] },
    downloadBook: async () => ({}),
  };
  try { const state = await createSovietLibrary({ browser, libraryPath: root, projectRoot: outside, freeBytes: () => 1e9 }).discover('https://s.test/root.xml'); assert.equal(state.books.length, 1); assert.equal(state.progress.complete, false); assert.equal(state.errors.length, 1); } finally { await rm(root, { recursive: true, force: true }); await rm(outside, { recursive: true, force: true }); }
});

test('конкурентный запуск блокирует очередь, а изменённый файл не пропускается', async () => {
  const root = await mkdtemp(path.join(os.tmpdir(), 'rita-books-')); const outside = await mkdtemp(path.join(os.tmpdir(), 'rita-project-')); let calls = 0;
  const browser = { read: async () => ({}), crawl: async () => ({ pages: [] }), downloadBook: async (url, metadata, options) => { calls += 1; await new Promise((resolve) => setTimeout(resolve, 20)); await options.onChunk(new Uint8Array([9, 8, 7])); return { finalUrl: url, bytes: 3, complete: true }; } };
  try {
    const library = createSovietLibrary({ browser, libraryPath: root, projectRoot: outside, freeBytes: () => 1e9 });
    await writeFile(path.join(root, 'library.json'), JSON.stringify({ version: 1, books: [{ key: 'b', dataId: 'b', title: 'B', author: '', formats: ['pdf'], publicUrl: 'https://files.test/book.pdf', folder: 'b', status: 'awaiting' }], progress: {} }));
    const runs = await Promise.allSettled([library.downloadPending(), library.downloadPending()]); assert.equal(runs.filter((run) => run.status === 'fulfilled').length, 1); assert.equal(calls, 1);
    await writeFile(path.join(root, 'b', 'B.pdf'), 'changed'); const again = await library.downloadPending(); assert.equal(again.progress.downloaded, 1); assert.equal(calls, 2);
  } finally { await rm(root, { recursive: true, force: true }); await rm(outside, { recursive: true, force: true }); }
});

test('останавливает запись, если место заканчивается между чанками', async () => {
  const root = await mkdtemp(path.join(os.tmpdir(), 'rita-books-')); const outside = await mkdtemp(path.join(os.tmpdir(), 'rita-project-')); let checks = 0;
  const browser = { read: async () => ({}), crawl: async () => ({ pages: [] }), downloadBook: async (url, metadata, options) => { await options.onChunk(new Uint8Array([1])); await options.onChunk(new Uint8Array([2])); return { finalUrl: url }; } };
  try {
    await writeFile(path.join(root, 'library.json'), JSON.stringify({ version: 1, books: [{ key: 'b', dataId: 'b', title: 'B', formats: ['pdf'], publicUrl: 'https://files.test/book.pdf', folder: 'b', status: 'awaiting' }], progress: {} }));
    const state = await createSovietLibrary({ browser, libraryPath: root, projectRoot: outside, minFreeBytes: 10, freeBytes: () => checks++ === 0 ? 100 : 0 }).downloadPending();
    assert.equal(state.progress.downloaded, 0); assert.match(state.books[0].reason, /места/);
  } finally { await rm(root, { recursive: true, force: true }); await rm(outside, { recursive: true, force: true }); }
});

test('отсутствующий готовый файл загружается повторно, обрыв очищает временный файл', async () => {
  const root = await mkdtemp(path.join(os.tmpdir(), 'rita-books-')); let fail = true;
  const browser = { read() {}, downloadBook: async (url, metadata, { onChunk }) => { await onChunk(new Uint8Array([1, 2])); if (fail) throw new Error('обрыв'); return { finalUrl: url, bytes: 2, complete: true }; } };
  try {
    await writeFile(path.join(root, 'library.json'), JSON.stringify({ books: [{ title: 'B', formats: ['pdf'], folder: 'b', file: 'B.pdf', hash: 'a'.repeat(64), complete: true, status: 'downloaded', publicUrl: 'https://files.test/b' }], progress: {} }));
    const library = createSovietLibrary({ browser, libraryPath: root, freeBytes: () => 1e9 });
    assert.equal((await library.downloadPending()).books[0].status, 'error');
    assert.deepEqual(await readdir(path.join(root, 'b')), []);
    fail = false; const state = await library.downloadPending();
    assert.equal(state.books[0].status, 'downloaded'); assert.deepEqual([...await readFile(path.join(root, 'b', 'B.pdf'))], [1, 2]);
  } finally { await rm(root, { recursive: true, force: true }); }
});

test('очередь не может направить запись или проверку целостности за пределы библиотеки', async () => {
  const root = await mkdtemp(path.join(os.tmpdir(), 'rita-books-')); const outside = await mkdtemp(path.join(os.tmpdir(), 'rita-outside-')); let calls = 0;
  const browser = { read() {}, downloadBook: async () => { calls++; return {}; } };
  try {
    await symlink(outside, path.join(root, 'link'));
    const books = [{ folder: '../escape', status: 'awaiting' }, { folder: 'link', status: 'awaiting' }, { folder: 'valid', file: '../secret', status: 'downloaded' }, { folder: 'valid', formats: ['../../bad'], status: 'awaiting' }].map((book) => ({ title: 'B', formats: ['pdf'], ...book }));
    await writeFile(path.join(root, 'library.json'), JSON.stringify({ books, progress: {} }));
    const state = await createSovietLibrary({ browser, libraryPath: root, freeBytes: () => 1e9 }).downloadPending();
    assert.equal(state.progress.errors, 4); assert.equal(calls, 0); assert.deepEqual(await readdir(outside), []);
  } finally { await rm(root, { recursive: true, force: true }); await rm(outside, { recursive: true, force: true }); }
});

test('лимит проверяется независимо от браузера и ошибочная загрузка не сохраняется', async () => {
  const root = await mkdtemp(path.join(os.tmpdir(), 'rita-books-'));
  const browser = { read() {}, downloadBook: async (url, metadata, { onChunk }) => { await onChunk(new Uint8Array(3)); return {}; } };
  try {
    await writeFile(path.join(root, 'library.json'), JSON.stringify({ books: [{ title: 'B', folder: 'b', formats: ['pdf'], status: 'awaiting' }], progress: {} }));
    const state = await createSovietLibrary({ browser, libraryPath: root, maxBookBytes: 2, freeBytes: () => 1e9 }).downloadPending();
    assert.match(state.books[0].reason, /размер/); assert.deepEqual(await readdir(path.join(root, 'b')), []);
  } finally { await rm(root, { recursive: true, force: true }); }
});

test('sitemap с пространством имён, перенаправлением и повтором сохраняет ошибки обхода', async () => {
  const root = await mkdtemp(path.join(os.tmpdir(), 'rita-books-')); const calls = [];
  const browser = { read: async () => ({ finalUrl: 'https://s.test/dir/index.xml', body: '<s:sitemapindex><s:loc>child.xml</s:loc><s:loc>child.xml</s:loc></s:sitemapindex>' }), crawl: async () => ({ pages: [] }), downloadBook() {} };
  browser.read = async (url) => { calls.push(url); if (calls.length === 1) return { finalUrl: 'https://s.test/dir/index.xml', body: '<s:sitemapindex><s:loc>child.xml</s:loc><s:loc>child.xml</s:loc></s:sitemapindex>' }; throw new Error('недоступно'); };
  try { const state = await createSovietLibrary({ browser, libraryPath: root }).discover('https://s.test/index.xml'); assert.deepEqual(calls, ['https://s.test/index.xml', 'https://s.test/dir/child.xml']); assert.equal(state.progress.complete, false); assert.match(state.errors[0].reason, /недоступно/); } finally { await rm(root, { recursive: true, force: true }); }
});

test('восстанавливает публикацию, если процесс завершился до журналирования очереди', async () => {
  const root = await mkdtemp(path.join(os.tmpdir(), 'rita-books-')); const outside = await mkdtemp(path.join(os.tmpdir(), 'rita-project-')); let calls = 0;
  try {
    const bytes = Buffer.from('%PDF-recovered'); const hash = createHash('sha256').update(bytes).digest('hex');
    await writeFile(path.join(root, 'library.json'), JSON.stringify({ books: [{ title: 'B', formats: ['pdf'], folder: 'b', status: 'awaiting', publicUrl: 'https://files.test/b' }], progress: {} }));
    await writeFile(path.join(root, 'b', 'B.pdf').replace('/b/B.pdf', '/b/B.pdf'), bytes).catch(async () => { await import('node:fs/promises').then(({ mkdir }) => mkdir(path.join(root, 'b'), { recursive: true })); await writeFile(path.join(root, 'b', 'B.pdf'), bytes); });
    await writeFile(path.join(root, 'b', '.book-commit.json'), JSON.stringify({ file: 'B.pdf', hash, complete: true, finalUrl: 'https://files.test/b', readStatus: 'queued-scan-required' }));
    const state = await createSovietLibrary({ browser: { read() {}, downloadBook: async () => { calls++; return {}; } }, libraryPath: root, projectRoot: outside, freeBytes: () => 1e9 }).downloadPending();
    assert.equal(state.books[0].status, 'downloaded'); assert.equal(calls, 0); assert.equal((await readFile(path.join(root, 'b', 'B.pdf'))).toString(), '%PDF-recovered');
  } finally { await rm(root, { recursive: true, force: true }); await rm(outside, { recursive: true, force: true }); }
});

test('два отдельных процесса не захватывают очередь одновременно', async () => {
  const root = await mkdtemp(path.join(os.tmpdir(), 'rita-books-')); const outside = await mkdtemp(path.join(os.tmpdir(), 'rita-project-'));
  try {
    await writeFile(path.join(root, 'library.json'), JSON.stringify({ books: [{ title: 'B', formats: ['pdf'], folder: 'b', status: 'awaiting', publicUrl: 'https://files.test/b' }], progress: {} }));
    const moduleUrl = new URL('../js/rita-soviet-library.mjs', import.meta.url).href;
    const code = `import { createSovietLibrary } from ${JSON.stringify(moduleUrl)}; const b = { read() {}, downloadBook: async (u,m,o) => { await new Promise(r => setTimeout(r, 80)); await o.onChunk(new Uint8Array([1])); return { finalUrl: u, bytes: 1, complete: true }; } }; await createSovietLibrary({ browser: b, libraryPath: process.env.RITA_ROOT, projectRoot: process.env.RITA_PROJECT, freeBytes: () => 1e9 }).downloadPending();`;
    const run = () => new Promise((resolve) => { const child = spawn(process.execPath, ['--input-type=module', '-e', code], { env: { ...process.env, RITA_ROOT: root, RITA_PROJECT: outside } }); child.on('close', (code) => resolve(code)); });
    const results = await Promise.all([run(), run()]); assert.equal(results.filter((code) => code === 0).length, 1); assert.equal((await createSovietLibrary({ browser: { read() {}, downloadBook() {} }, libraryPath: root, projectRoot: outside }).status()).books[0].status, 'downloaded');
  } finally { await rm(root, { recursive: true, force: true }); await rm(outside, { recursive: true, force: true }); }
});

test('блокировка удерживается отдельным процессом до завершения загрузки', async () => {
  const root = await mkdtemp(path.join(os.tmpdir(), 'rita-books-')); let child;
  try {
    await writeFile(path.join(root, 'library.json'), JSON.stringify({ books: [{ title: 'B', formats: ['pdf'], folder: 'b', status: 'awaiting' }], progress: {} }));
    const moduleUrl = new URL('../js/rita-soviet-library.mjs', import.meta.url).href;
    const code = `import { createSovietLibrary } from ${JSON.stringify(moduleUrl)}; const browser = { read() {}, downloadBook: async (u,m,o) => { process.send('locked'); await new Promise(r => process.once('message', r)); await o.onChunk(new Uint8Array([1])); return { bytes: 1, complete: true }; } }; await createSovietLibrary({ browser, libraryPath: process.env.RITA_ROOT, freeBytes: () => 1e9 }).downloadPending(); process.disconnect();`;
    child = spawn(process.execPath, ['--input-type=module', '-e', code], { env: { ...process.env, RITA_ROOT: root }, stdio: ['ignore', 'ignore', 'pipe', 'ipc'] });
    const exited = new Promise((resolve, reject) => { child.once('error', reject); child.once('close', (code, signal) => resolve({ code, signal })); });
    await Promise.race([new Promise((resolve) => child.once('message', resolve)), exited.then((result) => { throw new Error(`Процесс завершился до блокировки: ${JSON.stringify(result)}`); })]);
    const library = createSovietLibrary({ browser: { read() {}, downloadBook() {} }, libraryPath: root });
    await assert.rejects(library.downloadPending(), { code: 'EEXIST' });
    child.send('continue'); assert.deepEqual(await exited, { code: 0, signal: null });
    assert.equal((await library.status()).books[0].status, 'downloaded');
  } finally { if (child && child.exitCode === null && child.signalCode === null) child.kill(); await rm(root, { recursive: true, force: true }); }
});

test('восстановление сохраняет маркер при ошибке метаданных и повторяет запись без загрузки', async () => {
  const root = await mkdtemp(path.join(os.tmpdir(), 'rita-books-')); let calls = 0;
  try {
    await mkdir(path.join(root, 'b', 'metadata.json'), { recursive: true });
    await writeFile(path.join(root, 'library.json'), JSON.stringify({ books: [{ title: 'B', formats: ['pdf'], folder: 'b', status: 'awaiting' }], progress: {} }));
    const browser = { read() {}, downloadBook: async (url, meta, { onChunk }) => { calls++; await onChunk(Buffer.from('book')); return { bytes: 4, complete: true }; } };
    const library = createSovietLibrary({ browser, libraryPath: root, freeBytes: () => 1e9 });
    await assert.rejects(library.downloadPending());
    assert.equal((await readFile(path.join(root, 'b', 'B.pdf'))).toString(), 'book');
    await assert.rejects(library.downloadPending());
    assert.equal(calls, 1); assert.equal(JSON.parse(await readFile(path.join(root, 'b', '.book-commit.json'), 'utf8')).complete, true);
    await rm(path.join(root, 'b', 'metadata.json'), { recursive: true });
    assert.equal((await library.downloadPending()).books[0].status, 'downloaded');
    assert.equal(calls, 1); await assert.rejects(readFile(path.join(root, 'b', '.book-commit.json')), { code: 'ENOENT' });
  } finally { await rm(root, { recursive: true, force: true }); }
});

test('без подтверждения полноты новая загрузка не публикуется', async () => {
  for (const complete of [undefined, false, 'true']) {
    const root = await mkdtemp(path.join(os.tmpdir(), 'rita-books-'));
    try {
      await writeFile(path.join(root, 'library.json'), JSON.stringify({ books: [{ title: 'B', formats: ['pdf'], folder: 'b', status: 'awaiting' }], progress: {} }));
      const browser = { read() {}, downloadBook: async (url, meta, { onChunk }) => { await onChunk(Buffer.from('partial')); return { bytes: 7, complete }; } };
      const state = await createSovietLibrary({ browser, libraryPath: root, freeBytes: () => 1e9 }).downloadPending();
      assert.equal(state.books[0].status, 'error'); assert.match(state.books[0].reason, /Полнота/);
      assert.equal(state.progress.downloaded, 0); assert.deepEqual(await readdir(path.join(root, 'b')), []);
    } finally { await rm(root, { recursive: true, force: true }); }
  }
});

test('старые downloaded и commit без подтверждения полноты не принимаются по хешу', async () => {
  for (const kind of ['downloaded', 'commit']) {
    const root = await mkdtemp(path.join(os.tmpdir(), 'rita-books-')); let calls = 0;
    try {
      const bytes = Buffer.from('old'); const hash = createHash('sha256').update(bytes).digest('hex');
      await mkdir(path.join(root, 'b')); await writeFile(path.join(root, 'b', 'B.pdf'), bytes);
      const book = { title: 'B', formats: ['pdf'], folder: 'b', status: kind === 'downloaded' ? 'downloaded' : 'awaiting', file: 'B.pdf', hash };
      await writeFile(path.join(root, 'library.json'), JSON.stringify({ books: [book], progress: {} }));
      if (kind === 'commit') await writeFile(path.join(root, 'b', '.book-commit.json'), JSON.stringify({ file: 'B.pdf', hash }));
      const browser = { read() {}, downloadBook: async (url, meta, { onChunk }) => { calls++; await onChunk(Buffer.from('new')); return { bytes: 3 }; } };
      const state = await createSovietLibrary({ browser, libraryPath: root, freeBytes: () => 1e9 }).downloadPending();
      assert.equal(calls, 1); assert.equal(state.books[0].status, 'error'); assert.equal(state.progress.downloaded, 0);
      assert.match(state.books[0].reason, /Полнота/); assert.deepEqual(await readFile(path.join(root, 'b', 'B.pdf')), bytes);
    } finally { await rm(root, { recursive: true, force: true }); }
  }
});

test('ошибка журнала после публикации сохраняет маркер для восстановления', async () => {
  const root = await mkdtemp(path.join(os.tmpdir(), 'rita-books-')); let calls = 0;
  try {
    const journal = path.join(root, 'library.json'); const backup = path.join(root, 'backup.json');
    await writeFile(journal, JSON.stringify({ books: [{ title: 'B', formats: ['pdf'], folder: 'b', status: 'awaiting' }], progress: {} }));
    const browser = { read() {}, downloadBook: async (url, meta, { onChunk }) => { calls++; await onChunk(Buffer.from('book')); await rename(journal, backup); await mkdir(journal); return { bytes: 4, complete: true }; } };
    const library = createSovietLibrary({ browser, libraryPath: root, freeBytes: () => 1e9 });
    await assert.rejects(library.downloadPending());
    assert.ok(await readFile(path.join(root, 'b', '.book-commit.json')));
    await rm(journal, { recursive: true }); await rename(backup, journal);
    assert.equal((await library.downloadPending()).books[0].status, 'downloaded'); assert.equal(calls, 1);
  } finally { await rm(root, { recursive: true, force: true }); }
});
