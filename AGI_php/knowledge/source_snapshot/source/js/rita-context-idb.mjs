/**
 * Рита — IndexedDB-хранилище контекстов (R2, браузерная сборка). Тот же контракт, что у SQLite-версии:
 * serializeContext/restoreContext (rita-context.mjs). Фабрика idb внедряется, чтобы хранилище было
 * проверяемо без браузера; в странице передаётся window.indexedDB.
 */
import { createContextCatalog, serializeContext, restoreContext } from './rita-context.mjs';

export function createIdbContextStore(idb, { dbName = 'rita-contexts', version = 1 } = {}) {
  const open = () => new Promise((resolve, reject) => {
    const req = idb.open(dbName, version);
    req.onupgradeneeded = () => { const db = req.result; if (!db.objectStoreNames.contains('contexts')) db.createObjectStore('contexts', { keyPath: 'id' }); };
    req.onsuccess = () => resolve(req.result);
    req.onerror = () => reject(req.error);
  });
  const store = (db, mode) => db.transaction('contexts', mode).objectStore('contexts');
  const req = (s, op) => new Promise((resolve, reject) => { const r = op(s); r.onsuccess = () => resolve(r.result); r.onerror = () => reject(r.error); });
  return {
    /** Восстанавливает каталог из IndexedDB. */
    async load() {
      const db = await open();
      const rows = await req(store(db, 'readonly'), (s) => s.getAll());
      db.close();
      const catalog = createContextCatalog();
      for (const row of rows ?? []) restoreContext(row.payload, catalog);
      return catalog;
    },
    /** Сохраняет весь каталог. */
    async save(catalog) {
      const db = await open();
      for (const ctx of catalog.contexts.values()) await req(store(db, 'readwrite'), (s) => s.put({ id: ctx.id, payload: serializeContext(ctx) }));
      db.close();
    },
    /** Сохраняет один контекст. */
    async saveContext(ctx) {
      const db = await open();
      await req(store(db, 'readwrite'), (s) => s.put({ id: ctx.id, payload: serializeContext(ctx) }));
      db.close();
    },
    /** Удаляет контекст. */
    async removeContext(contextId) {
      const db = await open();
      await req(store(db, 'readwrite'), (s) => s.delete(contextId));
      db.close();
    },
  };
}
