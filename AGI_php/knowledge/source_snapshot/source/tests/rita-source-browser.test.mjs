import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { createSourceBrowser, discoverLinks, planTopic } from '../js/rita-source-browser.mjs';

const SITE = 'https://books.test';
const pages = {
  [`${SITE}/start`]: { type: 'text/html', body: '<title>Каталог</title><a href="/book.html">Учебник</a><a href="/go">переход</a><a href="/escape">внешний редирект</a><a href="https://outside.test/book.pdf">внешняя книга</a>' },
  [`${SITE}/book.html`]: { type: 'text/html', body: '<meta name="author" content="Автор Тестов"><title>Учебник</title><a href="/book.pdf">скачать</a><a href="/book.pdf">повтор</a>' },
  [`${SITE}/final`]: { type: 'text/html', body: '<title>Конец</title>' },
  [`${SITE}/book.pdf`]: { type: 'application/pdf', bytes: 12, body: '%PDF-local' },
};

function transport(url) {
  if (url === `${SITE}/go`) return Promise.resolve({ status: 302, url, headers: { location: '/final' } });
  if (url === `${SITE}/escape`) return Promise.resolve({ status: 302, url, headers: { location: 'https://outside.test/final' } });
  if (url === `${SITE}/missing`) return Promise.resolve({ status: 404, ok: false, url, headers: {}, text: async () => '' });
  const page = pages[url];
  if (!page) return Promise.reject(new Error('неожиданный запрос'));
  return Promise.resolve({ status: 200, ok: true, url, headers: { 'content-type': page.type }, bytes: page.bytes, body: page.body, text: async () => page.body, arrayBuffer: async () => new TextEncoder().encode(page.body).buffer });
}

test('обнаруживает относительные ссылки, книгу и не исполняет страницу', () => {
  const links = discoverLinks('<script>throw new Error()</script><a href="../book.pdf" title="PDF">книга</a>', `${SITE}/dir/page`);
  assert.deepEqual(links, [{ url: `${SITE}/book.pdf`, label: 'PDF', book: true }]);
});

test('содержимое обязано соответствовать расширению и лимиту до буферизации', async () => {
  for (const body of ['<html>login</html>', 'обычный текст']) {
    const browser = createSourceBrowser({ allowedSites: [SITE], transport: async (url) => ({ url, status: 200, body: (async function* () { yield body; })() }) });
    assert.match((await browser.downloadBook(`${SITE}/wrong.pdf`, {}, { onChunk() {} })).error, /сигнатур|HTML/);
  }
  let called = false;
  const browser = createSourceBrowser({ allowedSites: [SITE], transport: async (url) => ({ url, headers: { 'content-length': '99' }, arrayBuffer: async () => { called = true; return new Uint8Array([1]).buffer; } }) });
  assert.match((await browser.downloadBook(`${SITE}/large.pdf`, {}, { maxBytes: 10 })).error, /размер/);
  assert.equal(called, false);
});

test('ручные переходы не открывают внешний адрес, цикл ограничен, повторный запуск независим', async () => {
  const calls = [];
  const browser = createSourceBrowser({ allowedSites: [SITE], transport: async (url, options) => {
    calls.push([url, options.redirect]);
    if (url.endsWith('/loop')) return { url, status: 302, headers: { location: '/loop' } };
    return transport(url);
  } });
  const first = await browser.crawl(`${SITE}/start`);
  const second = await browser.crawl(`${SITE}/start`);
  assert.deepEqual(second.pages, first.pages);
  assert.equal(calls.some(([url]) => url.startsWith('https://outside.test')), false);
  assert.equal(calls.every(([, mode]) => mode === 'manual'), true);
  assert.match((await browser.crawl(`${SITE}/loop`)).errors[0].reason, /Цикл/);
});

test('нарушение договора транспортом и отказ чтения не выдают книгу', async () => {
  assert.throws(() => createSourceBrowser({ allowedSites: [SITE] }), /транспорт/);
  const browser = createSourceBrowser({ allowedSites: [SITE], transport: async (url) => url.endsWith('/bad')
    ? { status: 200, url: 'https://outside.test/final', redirected: true }
    : { status: 200, url, arrayBuffer: async () => { throw new Error('обрыв'); } } });
  assert.match((await browser.downloadBook(`${SITE}/bad`)).error, /ручной режим/);
   assert.match((await browser.downloadBook(`${SITE}/book.pdf`)).error, /непотоковый транспорт|обрыв/i);
});

test('план сохраняет лучший балл и фильтрует запрещённое до ограничения числа действий', () => {
  const browser = createSourceBrowser({ transport, allowedSites: [SITE] });
  const links = [{ url: 'https://outside.test/a.pdf', label: 'тема', book: true }, { url: `${SITE}/x`, label: 'тема', book: false }, { url: `${SITE}/x`, label: '', book: false }];
  assert.deepEqual(browser.planTopic('тема', [{ links }], { max: 1 }).actions.map((x) => [x.url, x.score]), [[`${SITE}/x`, 1]]);
  assert.deepEqual(browser.planTopic('', [{ links }]).actions, []);
});

test('обходит разрешённый сайт, редирект, повтор и отказ', async () => {
  const browser = createSourceBrowser({ transport, allowedSites: [SITE] });
  const result = await browser.crawl(`${SITE}/start`, { max: 10 });
  assert.deepEqual(result.pages.map((page) => page.finalUrl), [`${SITE}/start`, `${SITE}/book.html`, `${SITE}/final`]);
  assert.ok(result.transitions.some((x) => x.requestedUrl === `${SITE}/go` && x.finalUrl === `${SITE}/final`));
  assert.ok(result.transitions.some((x) => x.requestedUrl === `${SITE}/escape` && x.blocked));
  assert.ok(!result.transitions.some((x) => x.requestedUrl.startsWith('https://outside.test')));
  assert.equal(result.pages.filter((x) => x.finalUrl === `${SITE}/book.html`).length, 1);
  const denied = await browser.crawl(`${SITE}/missing`);
  assert.equal(denied.errors[0].reason, 'Ресурс ответил 404');
});

test('карточка книги хранит URL, конечный URL, размер и происхождение', async () => {
  const browser = createSourceBrowser({ transport, allowedSites: [SITE] });
  const card = await browser.downloadBook(`${SITE}/book.pdf`, { title: 'Учебник', author: 'Автор Тестов' });
  assert.deepEqual({ url: card.url, finalUrl: card.finalUrl, title: card.title, author: card.author, format: card.format, bytes: card.bytes }, { url: `${SITE}/book.pdf`, finalUrl: `${SITE}/book.pdf`, title: 'Учебник', author: 'Автор Тестов', format: 'pdf', bytes: 12 });
  assert.equal(card.provenance.status, 'candidate');
});

test('план темы выбирает скачивание книги, а браузер отбрасывает внешний URL', () => {
  const rawPlan = planTopic('учебник', [{ links: [{ url: `${SITE}/book.pdf`, label: 'учебник', book: true }, { url: 'https://outside.test/book.pdf', label: 'учебник', book: true }] }]);
  assert.equal(rawPlan.actions.length, 2);
  const plan = createSourceBrowser({ transport, allowedSites: [SITE] }).planTopic('учебник', [{ links: [{ url: `${SITE}/book.pdf`, label: 'учебник', book: true }, { url: 'https://outside.test/book.pdf', label: 'учебник', book: true }] }]);
  assert.equal(plan.actions[0].action, 'download');
  assert.equal(plan.actions[0].url, `${SITE}/book.pdf`);
  assert.equal(plan.actions.some((action) => action.url.startsWith('https://outside.test')), false);
});

test('публичная HTML-страница и неполный ответ не считаются файлом', async () => {
  for (const response of [
    { status: 200, headers: { 'content-type': 'text/html' }, body: '<html>Войти</html>' },
    { status: 206, headers: { 'content-type': 'application/pdf' }, body: 'partial' },
    { status: 200, headers: { 'content-length': '20' }, body: 'short' },
  ]) {
    const browser = createSourceBrowser({ allowedSites: [SITE], transport: async (url) => ({ ...response, url }) });
    assert.ok((await browser.downloadBook(`${SITE}/public`)).error);
  }
});

test('разрешение точного адреса не разрешает файловый хост до запроса', async () => {
  const calls = [];
  const browser = createSourceBrowser({ allowedUrls: [`${SITE}/public`], transport: async (url) => {
    calls.push(url); return { url, status: 302, headers: { location: 'https://files.test/file.pdf' } };
  } });
  assert.ok((await browser.downloadBook(`${SITE}/public`)).error);
  assert.deepEqual(calls, [`${SITE}/public`]);
});

test('передаёт книгу потоково и останавливает поток при превышении лимита', async () => {
  const browser = createSourceBrowser({ allowedSites: [SITE], transport: async (url) => ({
    url, status: 200, headers: { 'content-type': 'application/pdf' },
     body: (async function* () { yield new Uint8Array([0x25, 0x50]); yield new Uint8Array([0x44, 0x46, 0x2d]); })(),
  }) });
  const chunks = [];
  const result = await browser.downloadBook(`${SITE}/stream.pdf`, {}, { maxBytes: 3, onChunk: async (chunk) => chunks.push([...chunk]) });
  assert.match(result.error, /размер файла/i);
  assert.deepEqual(chunks, []);
   const full = await browser.downloadBook(`${SITE}/stream.pdf`, {}, { onChunk: async (chunk) => chunks.push([...chunk]) });
   assert.equal(full.bytes, 5);
});

test('read не передаёт методу транспорта произвольные параметры запроса', async () => {
  const calls = [];
  const browser = createSourceBrowser({ allowedSites: [SITE], transport: async (url, options) => {
    calls.push(options);
    return { url, status: 200, body: 'ok' };
  } });
  await browser.read(`${SITE}/`, { method: 'POST', headers: { authorization: 'secret' }, redirect: 'follow', download: true });
  assert.deepEqual(calls, [{ redirect: 'manual' }]);
});

test('запрещённый редирект с заголовком в другом регистре не запрашивается', async () => {
  const calls = [];
  const browser = createSourceBrowser({ allowedSites: [SITE], transport: async (url) => {
    calls.push(url);
    return { url, status: 302, headers: { Location: 'https://outside.test/' } };
  } });
  assert.equal((await browser.read(`${SITE}/`)).blocked, true);
  assert.deepEqual(calls, [`${SITE}/`]);
});

test('потоковая проверка распознаёт HTML между чанками до передачи потребителю', async () => {
  const chunks = [];
   const browser = createSourceBrowser({ allowedSites: [SITE], transport: async (url) => ({
     url, status: 200, body: (async function* () { yield '<ht'; yield 'ml>login</html>'; })(),
   }) });
  const result = await browser.downloadBook(`${SITE}/book`, {}, { onChunk: (chunk) => chunks.push(chunk) });
   assert.match(result.error, /HTML/);
  assert.deepEqual(chunks, []);
});

test('ошибка потребителя отменяет Web Stream и некорректный лимит отклоняется', async () => {
  let cancelled = false;
   const browser = createSourceBrowser({ allowedSites: [SITE], transport: async (url) => ({
     url, status: 200, body: new ReadableStream({
       pull(controller) { controller.enqueue(new Uint8Array([0x25, 0x50, 0x44, 0x46, 0x2d])); },
      cancel() { cancelled = true; },
    }),
  }) });
  const result = await browser.downloadBook(`${SITE}/book`, {}, { onChunk() { throw new Error('sink'); } });
  assert.equal(result.error, 'sink');
  assert.equal(cancelled, true);
  assert.match((await browser.downloadBook(`${SITE}/book`, {}, { maxBytes: NaN, onChunk() {} })).error, /предел/);
});

test('HTML после длинного пролога не должен считаться книгой', async () => {
  const browser = createSourceBrowser({ allowedSites: [SITE], transport: async (url) => ({
    url, status: 200, body: (async function* () { yield ' '.repeat(520); yield '<html>login</html>'; })(),
  }) });
  const result = await browser.downloadBook(`${SITE}/book.pdf`, {}, { onChunk() {} });
  assert.ok(result.error, 'HTML не является книгой');
});

test('потоковый режим не должен вызывать буферизацию всего ответа', async () => {
  let buffered = false;
  const browser = createSourceBrowser({ allowedSites: [SITE], transport: async (url) => ({
    url, status: 200, arrayBuffer: async () => { buffered = true; return new Uint8Array([1]).buffer; },
  }) });
  const result = await browser.downloadBook(`${SITE}/book`, {}, { onChunk() {}, maxBytes: 10 });
   assert.match(result.error, /потоковый транспорт/);
  assert.equal(buffered, false);
});

test('ложный малый Content-Length не разрешает arrayBuffer', async () => {
  let called = false;
  const browser = createSourceBrowser({ allowedSites: [SITE], transport: async (url) => ({
    url, headers: { 'content-length': '5' }, arrayBuffer: async () => { called = true; return new Uint8Array(100).buffer; },
  }) });
  assert.ok((await browser.downloadBook(`${SITE}/book.pdf`, {}, { maxBytes: 10 })).error);
  assert.equal(called, false);
});

test('расширение текста не подтверждает HTML после длинного пробельного префикса', async () => {
  const browser = createSourceBrowser({ allowedSites: [SITE], transport: async (url) => ({
    url, body: (async function* () { yield ' '.repeat(5000); yield '<html>login</html>'; })(),
  }) });
  const chunks = [];
  assert.ok((await browser.downloadBook(`${SITE}/book.txt`, {}, { onChunk: (chunk) => chunks.push(chunk) })).error);
  assert.deepEqual(chunks, []);
});

test('отмена после проверки сигнатуры прекращает передачу', async () => {
  const controller = new AbortController();
  const chunks = [];
  const browser = createSourceBrowser({ allowedSites: [SITE], transport: async (url) => ({
    url, body: (async function* () { yield '%PDF-' + 'a'.repeat(4091); controller.abort(); yield 'more'; })(),
  }) });
  const result = await browser.downloadBook(`${SITE}/book.pdf`, {}, { signal: controller.signal, onChunk: (chunk) => chunks.push(chunk) });
  assert.match(result.error, /отмен/);
  assert.equal(chunks.length, 1);
});

test('локальный путь без проверки и готовое тело сверх лимита отклоняются', async () => {
  for (const response of [{ localPath: '/tmp/unverified.pdf' }, { body: '%PDF-' + 'x'.repeat(20) }]) {
    const browser = createSourceBrowser({ allowedSites: [SITE], transport: async (url) => ({ url, ...response }) });
    assert.ok((await browser.downloadBook(`${SITE}/book.pdf`, {}, { maxBytes: 10 })).error);
  }
});

test('полнота потока подтверждается только совпавшей объявленной длиной', async () => {
  for (const [length, complete] of [[undefined, false], ['5', true], ['6', false]]) {
    const browser = createSourceBrowser({ allowedSites: [SITE], transport: async (url) => ({
      url, headers: length ? { 'content-length': length } : {}, body: (async function* () { yield '%PDF-'; })(),
    }) });
    const result = await browser.downloadBook(`${SITE}/book.pdf`, {}, { onChunk() {} });
    if (length === '6') assert.match(result.error, /Content-Length/);
    else assert.equal(result.complete, complete);
  }
});
