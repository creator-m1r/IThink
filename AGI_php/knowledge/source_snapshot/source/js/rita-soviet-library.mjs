/** Локальная, возобновляемая полка книг с разрешённого sovetskie-uchebniki.ru. */
import { createHash, randomUUID } from 'node:crypto';
import { promises as fs, constants, statfsSync, realpathSync, existsSync, createReadStream } from 'node:fs';
import path from 'node:path';

const SITE = 'https://sovetskie-uchebniki.ru';
const DISK = 'https://disk.yandex.ru';
const REDIRECT = 'awaiting';

const text = (value) => String(value ?? '').replace(/\s+/g, ' ').trim();
const safeName = (value) => text(value).normalize('NFKC').replace(/[^\p{L}\p{N}._-]+/gu, '-').replace(/^-+|-+$/g, '').slice(0, 120) || 'book';
const isInside = (parent, child) => child === parent || child.startsWith(`${parent}${path.sep}`);
const atomic = async (file, value) => { const tmp = `${file}.${randomUUID()}.tmp`; try { await fs.writeFile(tmp, `${JSON.stringify(value, null, 2)}\n`, { flag: 'wx' }); await fs.rename(tmp, file); } finally { await fs.rm(tmp, { force: true }); } };
const component = (value) => typeof value === 'string' && value !== '.' && value !== '..' && value.length > 0 && path.basename(value) === value && !value.includes('\\') && !value.includes('\0');

function jsonLd(html) {
  for (const match of String(html).matchAll(/<script\b[^>]*type=["']application\/ld\+json["'][^>]*>([\s\S]*?)<\/script>/gi)) {
    try { const value = JSON.parse(match[1].trim()); const items = Array.isArray(value) ? value : [value]; const book = items.find((item) => item?.['@type'] === 'Book' || item?.['@type']?.includes?.('Book')); if (book) return book; } catch { /* опубликованный JSON-LD может быть повреждён */ }
  }
  return {};
}

export function parseBookCard(html, url) {
  const book = jsonLd(html);
  const title = text(book.name) || text(/<meta\b[^>]*(?:property|name)=["'](?:og:title|title)["'][^>]*content=["']([^"']+)/i.exec(html)?.[1]) || text(/<title[^>]*>([\s\S]*?)<\/title>/i.exec(html)?.[1]);
  const authorValue = typeof book.author === 'string' ? book.author : book.author?.name;
  const author = text(authorValue) || text(/<meta\b[^>]*(?:name|property)=["']author["'][^>]*content=["']([^"']+)/i.exec(html)?.[1]);
  const year = text(book.datePublished || book.dateCreated || /(?:год|year)[^\d]{0,20}(\d{4})/i.exec(html)?.[1]);
  const formats = [...String(html).matchAll(/(?:href|data-format)=["']([^"']+\.(?:pdf|djvu|epub|fb2|txt)(?:\?[^"']*)?)["']/gi)].map((m) => m[1].toLowerCase().match(/\.(pdf|djvu|epub|fb2|txt)/)?.[1]).filter(Boolean);
  const ids = [...String(html).matchAll(/<[^>]*class=["'][^"']*download-book[^"']*["'][^>]*data-id=["']([^"']+)["'][^>]*>/gi), ...String(html).matchAll(/<[^>]*data-id=["']([^"']+)["'][^>]*>/gi)].map((m) => m[1]).filter((id) => /^[\w-]+$/.test(id));
  const dataId = ids[0] || null;
  return { title: title || url, author, year, formats: [...new Set(formats)], sourceUrl: url, dataId, publicUrl: dataId ? `${DISK}/d/${dataId}` : null };
}

function sitemapLinks(xml, base) {
  return [...String(xml).matchAll(/<(?:[\w.-]+:)?loc\b[^>]*>([\s\S]*?)<\/(?:[\w.-]+:)?loc\s*>/gi)].map((m) => text(m[1]).replace(/&amp;/g, '&')).map((value) => { try { const url = new URL(value, base); return /^https?:$/.test(url.protocol) && !url.username && !url.password ? url.href : null; } catch { return null; } }).filter(Boolean);
}

export function createSovietLibrary({ browser, libraryPath, projectRoot = process.cwd(), minFreeBytes = 64 * 1024 * 1024, maxBookBytes = 512 * 1024 * 1024, maxBytesPerSecond = 0, freeBytes = () => statfsSync(libraryPath).bavail * statfsSync(libraryPath).bsize } = {}) {
  if (!browser?.read || !browser.downloadBook) throw new Error('Нужен браузер источников');
  if (!libraryPath) throw new Error('Нужно явно выбрать путь библиотеки');
  if (![minFreeBytes, maxBookBytes, maxBytesPerSecond].every((n) => Number.isFinite(n) && n >= 0)) throw new Error('Недопустимый предел загрузки');
  const root = path.resolve(libraryPath); const project = realpathSync(projectRoot);
  let ancestor = root;
  while (!existsSync(ancestor)) ancestor = path.dirname(ancestor);
  const resolvedRoot = path.resolve(realpathSync(ancestor), path.relative(ancestor, root));
  if (isInside(project, resolvedRoot)) throw new Error('Библиотека должна находиться вне корня проекта');
  const stateFile = path.join(root, 'library.json');
  const canonicalRoot = path.resolve(resolvedRoot);
  const checkRoot = () => { if (realpathSync(root) !== canonicalRoot) throw new Error('Путь библиотеки изменён или является ссылкой'); };
  const load = async () => { try { checkRoot(); const handle = await fs.open(stateFile, constants.O_RDONLY | constants.O_NOFOLLOW); try { const state = JSON.parse(await handle.readFile('utf8')); if (!Array.isArray(state.books)) throw new Error('Повреждена очередь библиотеки'); return state; } finally { await handle.close(); } } catch (error) { if (error.code !== 'ENOENT') throw error; return { version: 1, books: [], progress: { found: 0, awaiting: 0, downloaded: 0, errors: 0 } }; } };
  const save = async (state) => { state.progress = { found: state.books.length, awaiting: state.books.filter((b) => b.status === 'awaiting').length, downloaded: state.books.filter((b) => b.status === 'downloaded').length, errors: state.books.filter((b) => b.status === 'error').length, complete: state.progress?.complete === true }; await atomic(stateFile, state); return state; };
  const space = () => { const value = Number(freeBytes()); if (!Number.isFinite(value)) throw new Error('Не удалось проверить свободное место'); return value; };
  const withLock = async (work) => {
    await fs.mkdir(root, { recursive: true });
    checkRoot();
    const lock = path.join(root, '.library.lock');
    await fs.mkdir(lock); // mkdir is the atomic cross-process queue lock
    try { return await work(); } finally { await fs.rm(lock, { recursive: true, force: true }); }
  };
  const safeFolder = async (folder) => {
    if (!component(folder)) throw new Error('Недопустимый путь книги');
    const target = path.join(root, folder);
    if (!isInside(root, target)) throw new Error('Недопустимый путь книги');
    try { await fs.mkdir(target); } catch (error) { if (error.code !== 'EEXIST') throw error; }
    if ((await fs.lstat(target)).isSymbolicLink() || realpathSync(target) !== path.join(canonicalRoot, folder)) throw new Error('Путь книги является символьной ссылкой');
    return target;
  };
  const fileHash = async (file) => new Promise((resolve, reject) => { const hash = createHash('sha256'); const stream = createReadStream(file); stream.on('data', (chunk) => hash.update(chunk)); stream.on('error', reject); stream.on('end', () => resolve(hash.digest('hex'))); });
  return {
    async discover(startUrl = `${SITE}/sitemap.xml`) {
      return withLock(async () => {
        const state = await load(); const sitemapQueue = [startUrl]; const seenMaps = new Set(); const seenSeeds = new Set(); const pages = []; const errors = [];
        while (sitemapQueue.length) {
          const mapUrl = sitemapQueue.shift(); if (seenMaps.has(mapUrl)) continue; seenMaps.add(mapUrl);
          let map; try { map = await browser.read(mapUrl); } catch (error) { errors.push({ url: mapUrl, reason: text(error.message || error) }); continue; }
          if (map.error || map.blocked) { errors.push({ url: mapUrl, reason: map.reason || map.error }); continue; }
          const body = String(map.body ?? ''); const seeds = sitemapLinks(body, map.finalUrl || mapUrl);
          if (!seeds.length) { errors.push({ url: mapUrl, reason: 'Карта сайта не содержит адресов' }); continue; }
          if (/<(?:[\w.-]+:)?sitemapindex\b/i.test(body)) { sitemapQueue.push(...seeds); continue; }
          for (const seed of seeds) {
            if (seenSeeds.has(seed)) continue; seenSeeds.add(seed);
            let result; try { result = await browser.crawl(seed, { max: Number.POSITIVE_INFINITY }); } catch (error) { errors.push({ url: seed, reason: text(error.message || error), sitemap: mapUrl }); continue; }
            errors.push(...(result.errors ?? []).map((error) => ({ ...error, sitemap: mapUrl })));
            pages.push(...(result.pages ?? []));
          }
        }
        const books = new Map();
        for (const page of pages) { const card = parseBookCard(page.body || '', page.finalUrl); if (!card.dataId) continue; const key = `${card.sourceUrl}:${card.formats.join(',')}`; books.set(key, card); }
        const old = new Map(state.books.map((book) => [book.key, book]));
        for (const card of books.values()) { const key = `${card.dataId}:${card.formats.join(',')}`; old.set(key, { ...old.get(key), ...card, key, status: old.get(key)?.status || REDIRECT, folder: old.get(key)?.folder || safeName(`${card.title}-${card.year || 'unknown'}-${createHash('sha1').update(key).digest('hex').slice(0, 8)}`) }); }
        state.books = [...old.values()]; state.errors = errors; state.progress = { ...(state.progress || {}), complete: errors.length === 0 && seenMaps.size > 0 }; return save(state);
      });
    },
    async downloadPending({ signal } = {}) {
      return withLock(async () => { const state = await load();
       for (const book of state.books) {
         let published = false;
         try {
           if (signal?.aborted) throw Object.assign(new Error('Операция отменена'), { name: 'AbortError' });
           const recoveryFolder = await safeFolder(book.folder);
           const recoveryFile = path.join(recoveryFolder, '.book-commit.json');
            let commit;
            try { commit = JSON.parse(await fs.readFile(recoveryFile, 'utf8')); } catch (error) { if (error.code !== 'ENOENT') { published = true; throw error; } }
            if (commit) {
              const file = path.join(recoveryFolder, String(commit.file));
              let valid = false;
              if (commit.complete === true && component(commit.file) && /^[a-f0-9]{64}$/.test(commit.hash)) {
                try { valid = (await fs.lstat(file)).isFile() && await fileHash(file) === commit.hash; } catch (error) { if (error.code !== 'ENOENT') { published = true; throw error; } }
              }
              if (valid) {
                published = true;
                Object.assign(book, { status: 'downloaded', reason: null, ...commit });
                await atomic(path.join(recoveryFolder, 'metadata.json'), { ...book });
                await save(state);
              }
              await fs.rm(recoveryFile, { force: true });
              published = false;
            }
          if (book.status === 'downloaded') {
            const folder = await safeFolder(book.folder); if (!component(book.file)) throw new Error('Недопустимый путь файла'); const file = path.join(folder, book.file);
            let valid = false; try { const info = await fs.lstat(file); valid = book.complete === true && info.isFile() && /^[a-f0-9]{64}$/.test(book.hash || '') && (await fileHash(file)) === book.hash; } catch (error) { if (error.code !== 'ENOENT') throw error; }
            if (!valid) { book.status = 'awaiting'; book.reason = 'готовый файл изменён или отсутствует'; } else continue;
          }
          if (space() < minFreeBytes) { book.status = 'awaiting'; book.reason = 'недостаточно свободного места'; await save(state); break; }
          const folder = await safeFolder(book.folder); const ext = book.formats?.[0] || 'bin'; if (!/^(pdf|djvu|epub|fb2|txt|bin)$/.test(ext)) throw new Error('Недопустимый формат книги'); const temp = path.join(folder, `.book-${randomUUID()}.part`); const file = path.join(folder, `${safeName(book.title)}.${ext}`); const handle = await fs.open(temp, 'wx'); const hash = createHash('sha256'); const start = Date.now(); let received = 0;
          try {
             const result = await browser.downloadBook(book.publicUrl, { title: book.title, author: book.author, format: ext }, { maxBytes: maxBookBytes, signal, onChunk: async (chunk) => { if (signal?.aborted) throw Object.assign(new Error('Операция отменена'), { name: 'AbortError' }); if (!(chunk instanceof Uint8Array)) throw new Error('Недопустимый блок данных'); if (received + chunk.byteLength > maxBookBytes) throw new Error('Превышен размер файла'); if (space() - chunk.byteLength < minFreeBytes) throw new Error('недостаточно свободного места во время загрузки'); let offset = 0; while (offset < chunk.byteLength) { const { bytesWritten } = await handle.write(chunk, offset, chunk.byteLength - offset); if (!bytesWritten) throw new Error('Не удалось записать файл'); offset += bytesWritten; } received += chunk.byteLength; hash.update(chunk); if (maxBytesPerSecond > 0) { const delay = received * 1000 / maxBytesPerSecond - (Date.now() - start); if (delay > 0) await new Promise((resolve) => setTimeout(resolve, delay)); } } });
             await handle.close();
              if (result.error || result.blocked) throw new Error(result.error || result.reason || 'Загрузка заблокирована'); if (!received) throw new Error('пустой файл'); if (result.bytes != null && result.bytes !== received) throw new Error('Размер файла не соответствует полученным данным'); if (result.complete !== true) throw new Error('Полнота файла не подтверждена'); if (space() < minFreeBytes) throw new Error('недостаточно свободного места после записи'); const digest = hash.digest('hex'); const commit = { finalUrl: result.finalUrl, hash: digest, file: path.basename(file), complete: true, readStatus: /^(txt|fb2|epub)$/i.test(ext) ? 'queued' : 'queued-scan-required' }; await atomic(path.join(folder, '.book-commit.json'), commit); await fs.rename(temp, file); published = true; await atomic(path.join(folder, 'metadata.json'), { ...book, reason: null, ...commit, status: 'downloaded' }); Object.assign(book, { ...commit, status: 'downloaded', reason: null });
           } finally { await handle.close().catch(() => {}); await fs.rm(temp, { force: true }); }
           } catch (error) { if (published) throw error; book.status = error?.name === 'AbortError' || /места|отменена/i.test(error?.message || '') ? 'awaiting' : 'error'; book.reason = text(error.message || error); }
         await save(state);
         await fs.rm(path.join(root, book.folder, '.book-commit.json'), { force: true });
      }
      return state; });
    },
    status: load,
  };
}
