/**
 * Переносимый обходчик источников Риты. Он только получает HTML и метаданные через
 * внедрённый транспорт: DOM не создаётся, код страницы не выполняется, в память
 * знаний ничего не записывается. Физическое скачивание оставлено оболочке приложения.
 *
 *   createSourceBrowser({ transport, allowedUrls, allowedSites })
 *   browser.crawl(url) → { pages, links, transitions, errors }
 *   browser.downloadBook(url, metadata) → карточка книги
 *   planTopic(topic, pages) → план действий Риты
 */

const BOOK_EXT = /\.(?:pdf|epub|fb2|fb2\.zip|djvu|txt|md)(?:[?#].*)?$/i;
const HTML_TYPES = /^(?:text\/html|application\/xhtml\+xml)(?:;|$)/i;
const DEFAULT_MAX_BYTES = 512 * 1024 * 1024;

function urlOf(value, base) {
  try { return new URL(String(value), base).href; } catch { return null; }
}

function originOf(value) {
  try { return new URL(String(value)).origin; } catch { return null; }
}

function textOf(value) {
  return String(value ?? '').replace(/\s+/g, ' ').trim();
}

function header(response, name) {
  if (typeof response?.headers?.get === 'function') return response.headers.get(name) ?? '';
  const headers = response?.headers ?? {};
  const key = Object.keys(headers).find((key) => key.toLowerCase() === name.toLowerCase());
  return key === undefined ? '' : headers[key];
}

function htmlMetadata(html, url) {
  const meta = {};
  for (const match of String(html).matchAll(/<meta\b[^>]*>/gi)) {
    const tag = match[0];
    const name = /\b(?:name|property)\s*=\s*["']([^"']+)["']/i.exec(tag)?.[1]?.toLowerCase();
    const content = /\bcontent\s*=\s*["']([^"']*)["']/i.exec(tag)?.[1];
    if (name && content) meta[name] = textOf(content);
  }
  const title = /<title\b[^>]*>([\s\S]*?)<\/title>/i.exec(html)?.[1];
  return { title: meta['og:title'] || meta.title || textOf(title) || url, author: meta.author || meta['book:author'] || '' };
}

/** HTML-ссылки извлекаются как атрибуты, не как разметка для исполнения. */
export function discoverLinks(html, baseUrl) {
  const links = [];
  for (const match of String(html ?? '').matchAll(/<a\b([^>]*)>/gi)) {
    const attrs = match[1];
    const raw = /\bhref\s*=\s*["']([^"']+)["']/i.exec(attrs)?.[1];
    const url = raw ? urlOf(raw, baseUrl) : null;
    if (!url || !/^https?:$/i.test(new URL(url).protocol)) continue;
    const label = textOf(/\btitle\s*=\s*["']([^"']*)["']/i.exec(attrs)?.[1] ?? '');
    links.push({ url, label, book: BOOK_EXT.test(url) });
  }
  return [...new Map(links.map((link) => [link.url, link])).values()];
}

function bytesOf(response, body) {
  if (Number.isFinite(Number(response?.bytes))) return Number(response.bytes);
  if (body instanceof ArrayBuffer) return body.byteLength;
  if (ArrayBuffer.isView(body)) return body.byteLength;
  if (typeof body === 'string') return typeof TextEncoder === 'function' ? new TextEncoder().encode(body).byteLength : body.length;
  return null;
}

function chunkBytes(chunk) {
  if (chunk instanceof Uint8Array) return chunk;
  if (chunk instanceof ArrayBuffer) return new Uint8Array(chunk);
  if (ArrayBuffer.isView(chunk)) return new Uint8Array(chunk.buffer, chunk.byteOffset, chunk.byteLength);
  return new TextEncoder().encode(String(chunk ?? ''));
}

function signatureFormat(bytes, expected) {
  const prefix = new TextDecoder().decode(bytes).replace(/^\uFEFF/, '').trimStart();
  if (/^<(?:!doctype\s+html|html|head|body)\b/i.test(prefix)) return null;
  const actual = bytes.length >= 5 && new TextDecoder().decode(bytes.subarray(0, 5)) === '%PDF-' ? 'pdf'
    : bytes.length >= 8 && new TextDecoder().decode(bytes.subarray(0, 8)) === 'AT&TFORM' ? 'djvu'
    : bytes.length >= 4 && bytes[0] === 0x50 && bytes[1] === 0x4b && bytes[2] === 0x03 && bytes[3] === 0x04 ? 'zip'
    : /^<fictionbook\b/i.test(prefix) ? 'fb2' : null;
  if (!actual || (expected === 'epub' ? actual !== 'zip' : expected && actual !== expected)) return null;
  return expected || (actual === 'zip' ? 'epub' : actual);
}

async function consume(response, onChunk, maxBytes = Infinity) {
  let total = 0;
  const accept = async (chunk) => {
    const bytes = chunkBytes(chunk);
    total += bytes.byteLength;
    if (total > maxBytes) throw new Error('Превышен размер файла');
    await onChunk(bytes);
  };
  if (response?.body && typeof response.body[Symbol.asyncIterator] === 'function') {
    for await (const chunk of response.body) await accept(chunk);
  } else if (response?.body?.getReader) {
    const reader = response.body.getReader();
    try { while (true) { const item = await reader.read(); if (item.done) break; await accept(item.value); } }
    catch (error) { try { await reader.cancel(error); } catch {} throw error; }
    finally { reader.releaseLock?.(); }
  } else if (response?.body !== undefined) await accept(response.body);
  return total;
}

export function planTopic(topic, pages = [], { max = 8 } = {}) {
  const words = textOf(topic).toLowerCase().split(/\s+/).filter(Boolean);
  const actions = [];
  for (const page of pages) {
    for (const link of page.links ?? []) {
      const haystack = `${link.label} ${link.url}`.toLowerCase();
      const score = words.filter((word) => haystack.includes(word)).length + (link.book ? 2 : 0);
      if (words.length && score) actions.push({ action: link.book ? 'download' : 'open', url: link.url, score, reason: 'оценка по словам темы и формату' });
    }
  }
  return { topic: textOf(topic), actions: actions.sort((a, b) => b.score - a.score).filter((x, i, all) => all.findIndex((y) => y.url === x.url) === i).slice(0, max) };
}

export function createSourceBrowser({ transport, allowedUrls = [], allowedSites = [], maxPages = 32 } = {}) {
  if (typeof transport !== 'function') throw new Error('Нужен внедрённый транспорт источника');
  const exact = new Set(allowedUrls.map((url) => urlOf(url)).filter(Boolean));
  const sites = new Set(allowedSites.map(originOf).filter(Boolean));
  const allowed = (url) => {
    const origin = originOf(url);
    const parsed = urlOf(url) && new URL(url);
    return !!parsed && /^https?:$/.test(parsed.protocol) && !parsed.username && !parsed.password && !!origin && (sites.has(origin) || exact.has(url));
  };
  const get = async (requestedUrl, { download = false, signal } = {}) => {
    const requested = urlOf(requestedUrl);
    if (!requested || !allowed(requested)) return { requestedUrl: requested, blocked: true, reason: 'URL вне разрешения' };
    try {
      let current = requested;
      const visited = new Set();
      const hops = [];
      while (true) {
        if (visited.has(current) || visited.size >= 10) return { requestedUrl: requested, finalUrl: current, hops, error: 'Цикл или предел перенаправлений' };
        visited.add(current);
        const response = await transport(current, { ...(download ? { download: true } : {}), ...(signal ? { signal } : {}), redirect: 'manual' });
        const actual = urlOf(response?.url || current, current);
        if (actual !== current || response?.redirected || response?.type === 'opaqueredirect') return { requestedUrl: requested, finalUrl: actual, hops, error: 'Транспорт не соблюдает ручной режим перенаправлений' };
        const status = Number(response?.status ?? 200);
        if ([301, 302, 303, 307, 308].includes(status)) {
          const location = header(response, 'location');
          const next = location ? urlOf(location, current) : null;
          hops.push({ requestedUrl: current, finalUrl: next, blocked: !next || !allowed(next) });
          if (!next || !allowed(next)) return { requestedUrl: requested, finalUrl: next, hops, blocked: true, reason: 'Адрес перенаправления вне разрешения или отсутствует' };
          current = next;
          continue;
        }
        if (response?.ok === false || status < 200 || status >= 300) return { requestedUrl: requested, finalUrl: current, hops, status, error: `Ресурс ответил ${status}` };
        return { requestedUrl: requested, finalUrl: current, hops, response };
      }
    } catch (error) {
      return { requestedUrl: requested, error: String(error?.message ?? error) };
    }
  };
  const readBody = async (response) => {
    if (typeof response?.text === 'function') return response.text();
    if (typeof response?.body === 'string') return response.body;
    return '';
  };
  return {
    allowed,
    async crawl(startUrl, { max = maxPages } = {}) {
      const queue = [urlOf(startUrl)];
      const seen = new Set(), pages = [], links = [], transitions = [], errors = [];
      while (queue.length && pages.length < max) {
        const requested = queue.shift();
        if (!requested || seen.has(requested)) continue;
        seen.add(requested);
        const result = await get(requested);
        transitions.push(...(result.hops ?? []), { requestedUrl: requested, finalUrl: result.finalUrl ?? null, blocked: !!result.blocked });
        if (result.blocked || result.error) { errors.push({ url: requested, reason: result.reason ?? result.error }); continue; }
        if (seen.has(result.finalUrl) && result.finalUrl !== requested) continue;
        seen.add(result.finalUrl);
        const type = header(result.response, 'content-type');
        let body;
        try { body = await readBody(result.response); } catch (error) { errors.push({ url: requested, reason: String(error?.message ?? error) }); continue; }
        if (!HTML_TYPES.test(type) && !/<(?:html|a)\b/i.test(body)) continue;
        const found = discoverLinks(body, result.finalUrl);
        const metadata = htmlMetadata(body, result.finalUrl);
        pages.push({ url: requested, finalUrl: result.finalUrl, ...metadata, body, links: found });
        links.push(...found.map((link) => ({ ...link, from: result.finalUrl })));
        for (const link of found) if (allowed(link.url) && !seen.has(link.url)) queue.push(link.url);
      }
      return { pages, links, transitions, errors };
    },
    async downloadBook(requestedUrl, metadata = {}, streamOptions = {}) {
      const result = await get(requestedUrl, { download: true, signal: streamOptions.signal });
      if (result.blocked || result.error) return { url: result.requestedUrl, finalUrl: result.finalUrl ?? null, error: result.reason ?? result.error, provenance: { url: result.requestedUrl, finalUrl: result.finalUrl ?? null, status: 'unavailable' } };
      const response = result.response;
      const contentType = header(response, 'content-type');
      if (HTML_TYPES.test(contentType) || Number(response?.status) === 206) return { url: result.requestedUrl, finalUrl: result.finalUrl, error: 'Получена страница или неполный файл, а не полная книга' };
      const expected = String(metadata.format ?? (BOOK_EXT.exec(result.finalUrl)?.[0]?.split(/[.?]/)[1] ?? '')).toLowerCase().replace('.zip', '');
      const maxBytes = Number(streamOptions.maxBytes ?? DEFAULT_MAX_BYTES);
      if (!(maxBytes >= 0) || !Number.isFinite(maxBytes)) return { url: result.requestedUrl, finalUrl: result.finalUrl, error: 'Некорректный предел размера файла' };
      const declared = header(response, 'content-length');
      if (declared && (!/^\d+$/.test(declared) || Number(declared) > maxBytes)) return { url: result.requestedUrl, finalUrl: result.finalUrl, error: 'Превышен размер файла' };
      let body;
      if (typeof streamOptions.onChunk === 'function') {
        try {
          if (!(response?.body && (typeof response.body[Symbol.asyncIterator] === 'function' || response.body.getReader))) throw new Error('Нужен потоковый транспорт');
          let prefix = new Uint8Array(0), checked = false;
          const flush = async () => {
            if (/^<(?:!doctype\s+html|html|head|body)\b/i.test(new TextDecoder().decode(prefix).replace(/^\uFEFF/, '').trimStart())) throw new Error('Получена HTML-страница вместо книги');
            if (!signatureFormat(prefix, expected)) throw new Error('Неверная сигнатура или формат книги');
            checked = true;
            if (prefix.length) await streamOptions.onChunk(prefix);
            prefix = new Uint8Array(0);
          };
          const bytes = await consume(response, async (chunk) => {
            if (streamOptions.signal?.aborted) throw new Error('Операция отменена');
            if (checked) return streamOptions.onChunk(chunk);
            const count = Math.min(4096 - prefix.length, chunk.length);
            const combined = new Uint8Array(prefix.length + count);
            combined.set(prefix); combined.set(chunk.subarray(0, count), prefix.length); prefix = combined;
            if (prefix.length === 4096) {
              await flush();
              if (count < chunk.length) await streamOptions.onChunk(chunk.subarray(count));
            }
          }, maxBytes);
          if (streamOptions.signal?.aborted) throw new Error('Операция отменена');
          if (!checked) await flush();
          const length = header(response, 'content-length');
          if (length && (!/^\d+$/.test(length) || Number(length) !== bytes)) return { url: result.requestedUrl, finalUrl: result.finalUrl, error: 'Размер файла не соответствует Content-Length' };
          return { url: result.requestedUrl, finalUrl: result.finalUrl, format: String(metadata.format ?? 'unknown').toLowerCase(), bytes, complete: !!length && Number(length) === bytes, provenance: { url: result.requestedUrl, finalUrl: result.finalUrl, status: 'candidate' } };
        } catch (error) { return { url: result.requestedUrl, finalUrl: result.finalUrl, error: String(error?.message ?? error), provenance: { url: result.requestedUrl, finalUrl: result.finalUrl, status: 'unavailable' } }; }
      }
      try {
        if (streamOptions.signal?.aborted) throw new Error('Операция отменена');
        body = response?.body;
        if (!(body instanceof ArrayBuffer || ArrayBuffer.isView(body) || typeof body === 'string')) throw new Error('Непотоковый транспорт: нужно готовое тело');
        if (bytesOf({}, body) > maxBytes) throw new Error('Превышен размер файла');
      }
      catch (error) { return { url: result.requestedUrl, finalUrl: result.finalUrl, error: String(error?.message ?? error), provenance: { url: result.requestedUrl, finalUrl: result.finalUrl, status: 'unavailable' } }; }
      if (!HTML_TYPES.test(contentType) && body !== undefined && !signatureFormat(chunkBytes(body).subarray(0, 4096), expected)) return { url: result.requestedUrl, finalUrl: result.finalUrl, error: 'Неверная сигнатура или формат книги' };
      const length = header(response, 'content-length');
      const actualLength = bytesOf({}, body);
      if (length && (!/^\d+$/.test(length) || actualLength === null || Number(length) !== actualLength)) return { url: result.requestedUrl, finalUrl: result.finalUrl, error: 'Размер файла не соответствует Content-Length' };
      const format = String(metadata.format ?? (BOOK_EXT.exec(result.finalUrl)?.[0]?.split(/[.?]/)[1] ?? contentType.split('/')[1] ?? 'unknown')).toLowerCase();
      const card = { url: result.requestedUrl, finalUrl: result.finalUrl, title: textOf(metadata.title ?? ''), author: textOf(metadata.author ?? ''), format,
        bytes: bytesOf(response, body), provenance: { url: result.requestedUrl, finalUrl: result.finalUrl, title: textOf(metadata.title ?? ''), author: textOf(metadata.author ?? ''), status: 'candidate' } };
      if (body instanceof ArrayBuffer || ArrayBuffer.isView(body) || typeof body === 'string') card.body = body;
      return card;
    },
    async read(url, options) {
      const result = await get(url, { signal: options?.signal });
      if (result.blocked || result.error) return result;
      try {
        return { ...result, body: await readBody(result.response) };
      } catch (error) {
        return { ...result, error: String(error?.message ?? error) };
      }
    },
    planTopic(topic, pages, options) {
      return planTopic(topic, pages.map((page) => ({ ...page, links: (page.links ?? []).filter((link) => allowed(link.url)) })), options);
    },
  };
}
