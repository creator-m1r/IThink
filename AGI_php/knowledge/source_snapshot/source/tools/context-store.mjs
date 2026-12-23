/**
 * Рита — SQLite-хранилище контекстов (R2 физически): node:sqlite, отдельная строка на контекст.
 *
 * Контекст опыта (проект, исследование, предметная область) хранится отдельной строкой и переживает
 * перезапуск; версии сущностей, ссылки, tombstones и права восстанавливаются из той же записи.
 * Это адаптер поверх контракта serializeContext/restoreContext (rita-context.mjs) — браузерная
 * IndexedDB-версия использует тот же контракт.
 */
import { DatabaseSync } from 'node:sqlite';
import { createContextCatalog, serializeContext, restoreContext } from '../../Rita/js/rita-context.mjs';

export function createContextStore(file = ':memory:') {
  const db = new DatabaseSync(file);
  db.exec('CREATE TABLE IF NOT EXISTS contexts (id TEXT PRIMARY KEY, payload TEXT NOT NULL)');
  const upsert = db.prepare('INSERT OR REPLACE INTO contexts (id, payload) VALUES (?, ?)');
  return {
    db,
    /** Восстанавливает каталог из БД. */
    load() {
      const catalog = createContextCatalog();
      for (const row of db.prepare('SELECT payload FROM contexts').all()) restoreContext(row.payload, catalog);
      return catalog;
    },
    /** Сохраняет весь каталог. */
    save(catalog) {
      db.exec('BEGIN');
      try {
        for (const ctx of catalog.contexts.values()) upsert.run(ctx.id, serializeContext(ctx));
        db.exec('COMMIT');
      } catch (err) {
        db.exec('ROLLBACK');
        throw err;
      }
    },
    /** Сохраняет один контекст (частичная запись). */
    saveContext(ctx) {
      upsert.run(ctx.id, serializeContext(ctx));
    },
    /** Удаляет контекст. */
    removeContext(contextId) {
      db.prepare('DELETE FROM contexts WHERE id = ?').run(contextId);
    },
    close() { db.close(); },
  };
}
