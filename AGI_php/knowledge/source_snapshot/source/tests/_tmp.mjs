// Временные папки тестов: каждая запоминается и удаляется после файла тестов — даже если тест упал.
// Без этого тесты чтения книг оставляли по 138 МБ за прогон, и 14.11.2026 диск заполнился (17 ГБ, D-466m).
import { after } from 'node:test';
import fs from 'node:fs';
import { mkdtemp as mkdtempAsync } from 'node:fs/promises';

const made = new Set();
after(() => { for (const d of made) fs.rmSync(d, { recursive: true, force: true }); made.clear(); });

/** Как fs.mkdtempSync, но папка удалится после файла тестов. */
export function mkdtempSync(prefix, options) { const d = fs.mkdtempSync(prefix, options); made.add(d); return d; }
/** Как fs/promises.mkdtemp, но папка удалится после файла тестов. */
export async function mkdtemp(prefix, options) { const d = await mkdtempAsync(prefix, options); made.add(d); return d; }
