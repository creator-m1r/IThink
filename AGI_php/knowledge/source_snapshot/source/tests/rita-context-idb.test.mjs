import test from 'node:test';
import assert from 'node:assert/strict';
import { createContextCatalog, createContext, writeEntity, linkEntities, resolveRef } from '../../Rita/js/rita-context.mjs';
import { createIdbContextStore } from '../../Rita/js/rita-context-idb.mjs';

// Минимальный подставной IndexedDB поверх Map: тот же API open/transaction/objectStore/getAll/put/delete.
function fakeIdb() {
  const data = new Map();
  let upgraded = false;
  const makeReq = (exec) => {
    const req = { onsuccess: null, onerror: null, result: undefined };
    queueMicrotask(() => { try { req.result = exec(); req.onsuccess?.(); } catch (e) { req.onerror?.(e); } });
    return req;
  };
  const objectStore = {
    getAll: () => makeReq(() => [...data.values()]),
    put: (v) => makeReq(() => { data.set(v.id, v); return v.id; }),
    delete: (id) => makeReq(() => { data.delete(id); return id; }),
  };
  const db = { objectStoreNames: { contains: () => upgraded }, transaction: () => ({ objectStore: () => objectStore }), close: () => {} };
  return {
    open: () => {
      const req = { onupgradeneeded: null, onsuccess: null, onerror: null, result: db };
      queueMicrotask(() => { upgraded = true; req.onupgradeneeded?.(); req.onsuccess?.(); });
      return req;
    },
  };
}

test('IndexedDB-хранилище контекстов: сохранить → восстановить, версии и права целы', async () => {
  const idb = fakeIdb();
  const store = createIdbContextStore(idb);
  const catalog = createContextCatalog();
  createContext(catalog, { id: 'project-a', owner: 'alice' });
  writeEntity(catalog, 'project-a', { id: 'frame', payload: { load: 100 } });
  writeEntity(catalog, 'project-a', { id: 'frame', payload: { load: 200 } });
  linkEntities(catalog, { sourceRef: { contextId: 'project-a', entityId: 'frame' }, targetRef: { contextId: 'project-a', entityId: 'method' }, relation: 'uses_method' });
  await store.save(catalog);

  const restored = await store.load();
  assert.equal(resolveRef(restored, { contextId: 'project-a', entityId: 'frame' }, { viewer: 'alice' }).current, 2);
  assert.equal(restored.contexts.get('project-a').links.length, 1);
  assert.equal(resolveRef(restored, { contextId: 'project-a', entityId: 'frame' }, { viewer: 'eve' }).status, 'denied');
});

test('удаление контекста в IndexedDB', async () => {
  const idb = fakeIdb();
  const store = createIdbContextStore(idb);
  const catalog = createContextCatalog();
  createContext(catalog, { id: 'x', owner: null });
  await store.save(catalog);
  await store.removeContext('x');
  const restored = await store.load();
  assert.equal(restored.contexts.has('x'), false);
});
