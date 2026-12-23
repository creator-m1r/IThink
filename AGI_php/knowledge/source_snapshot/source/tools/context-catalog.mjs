/**
 * Рита — каталог физически разных контекстных БД (док 20 §4.2; аудит 26/27, N4 §7.1).
 *
 * catalog.sqlite хранит contextId → путь, версию схемы, ACL и род; каждый контекст — отдельный SQLite-файл
 * contexts/<id>.sqlite. Имена/пути назначает каталог, а не строка от модели. loadAll() даёт объединённый
 * in-memory вид для разрешения перекрёстных ссылок; отдельные БД сохраняются независимо.
 */
import { DatabaseSync } from 'node:sqlite';
import { mkdirSync } from 'node:fs';
import path from 'node:path';
import { createContextCatalog } from '../../Rita/js/rita-context.mjs';
import { createContextStore } from './context-store.mjs';

export function createCatalogStore(dir) {
  mkdirSync(dir, { recursive: true });
  mkdirSync(path.join(dir, 'contexts'), { recursive: true });
  const db = new DatabaseSync(path.join(dir, 'catalog.sqlite'));
  db.exec('CREATE TABLE IF NOT EXISTS contexts (id TEXT PRIMARY KEY, path TEXT NOT NULL, schema_version INTEGER NOT NULL DEFAULT 1, acl_json TEXT, kind TEXT)');
  const upsert = db.prepare('INSERT OR REPLACE INTO contexts (id, path, schema_version, acl_json, kind) VALUES (?, ?, ?, ?, ?)');
  const stores = new Map();
  const catalog = {
    db,
    /** Регистрирует контекст: назначает отдельный файл и хранит ACL/версию. */
    register(contextId, { acl = {}, schemaVersion = 1, kind = 'project' } = {}) {
      const existing = db.prepare('SELECT path FROM contexts WHERE id = ?').get(contextId);
      const encoded = Buffer.from(String(contextId), 'utf8').toString('hex');
      const file = existing?.path ?? path.join(dir, 'contexts', `ctx-${encoded}.sqlite`);
      upsert.run(contextId, file, schemaVersion, JSON.stringify(acl), kind);
      return file;
    },
    list() {
      return db.prepare('SELECT id, path, schema_version, acl_json, kind FROM contexts ORDER BY id').all().map((r) => ({ id: r.id, path: r.path, schemaVersion: r.schema_version, acl: r.acl_json ? JSON.parse(r.acl_json) : {}, kind: r.kind }));
    },
    /** Открывает (или возвращает уже открытое) хранилище одного контекста. */
    open(contextId) {
      if (stores.has(contextId)) return stores.get(contextId);
      const row = db.prepare('SELECT path FROM contexts WHERE id = ?').get(contextId);
      if (!row) return null;
      const store = createContextStore(row.path);
      const metadata = db.prepare('SELECT schema_version, acl_json, kind FROM contexts WHERE id = ?').get(contextId);
      const load = store.load.bind(store);
      store.load = () => {
        const loaded = load();
        const acl = metadata?.acl_json ? JSON.parse(metadata.acl_json) : {};
        for (const ctx of loaded.contexts.values()) {
          ctx.kind = metadata?.kind ?? ctx.kind;
          ctx.schemaVersion = metadata?.schema_version ?? ctx.schemaVersion;
          ctx.acl = { read: [...(acl.read ?? [])], write: [...(acl.write ?? [])], publish: [...(acl.publish ?? [])] };
        }
        return loaded;
      };
      stores.set(contextId, store);
      return store;
    },
    /** Объединённый in-memory каталог всех контекстов — для разрешения перекрёстных ссылок. */
    loadAll() {
      const merged = createContextCatalog();
      for (const row of this.list()) {
        const store = this.open(row.id);
        if (!store) continue;
         const c = store.load();
         const metadata = row.acl ?? {};
         for (const ctx of c.contexts.values()) {
           ctx.kind = row.kind ?? ctx.kind;
           ctx.schemaVersion = row.schemaVersion ?? ctx.schemaVersion;
           ctx.acl = { read: [...(metadata.read ?? [])], write: [...(metadata.write ?? [])], publish: [...(metadata.publish ?? [])] };
         }
        for (const ctx of c.contexts.values()) merged.contexts.set(ctx.id, ctx);
      }
      return merged;
    },
    close() { for (const s of stores.values()) s.close(); stores.clear(); db.close(); },
  };
  return catalog;
}
