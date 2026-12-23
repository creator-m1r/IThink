// N4 (аудит 26/27): outbox межконтекстных ссылок и каталог физически разных БД.
import test from 'node:test';
import assert from 'node:assert/strict';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import {
  createContextCatalog, createContext, writeEntity, linkEntities,
  canonicalJson, transportDigestAsync, authorize, resolveHistorical, resolveForAcceptance,
  resolveRef,
} from '../../Rita/js/rita-context.mjs';
import { createOutbox, enqueue, deliver, pending, acknowledged } from '../../Rita/js/rita-outbox.mjs';
import { createCatalogStore } from '../../Rita/tools/context-catalog.mjs';

test('N4: канонический JSON и транспортный SHA-256 стабильны', async () => {
  assert.equal(canonicalJson({ b: 1, a: [2, 3] }), canonicalJson({ a: [2, 3], b: 1 }));
  const d1 = await transportDigestAsync({ b: 1, a: 2 });
  const d2 = await transportDigestAsync({ a: 2, b: 1 });
  assert.equal(d1.algorithm, 'sha256');
  assert.equal(d1.value, d2.value);
  assert.equal(d1.value.length, 64, 'sha256 — 64 hex');
});

test('N4: resolveHistorical читает старую ревизию; resolveForAcceptance требует актуальную и входы', () => {
  const c = createContextCatalog();
  createContext(c, { id: 'p' });
  writeEntity(c, 'p', { id: 'x', payload: { inputs: { load: 100 }, v: 1 } });
  writeEntity(c, 'p', { id: 'x', payload: { inputs: { load: 200 }, v: 2 } });
  assert.throws(() => writeEntity(c, 'p', { id: 'x', revision: 1, payload: { v: 'rollback' } }), /монотонно/);
  const hist = resolveHistorical(c, { contextId: 'p', entityId: 'x', revision: 1 });
  assert.equal(hist.status, 'resolved', 'старая ревизия читаема как историческая');
  assert.equal(hist.entity.payload.v, 1);
  assert.equal(resolveForAcceptance(c, { contextId: 'p', entityId: 'x', revision: 1 }).status, 'stale', 'но не для приёмки');
  assert.equal(resolveForAcceptance(c, { contextId: 'p', entityId: 'x', expectedInputs: { load: 200 } }).status, 'resolved');
  assert.equal(resolveForAcceptance(c, { contextId: 'p', entityId: 'x', expectedInputs: { load: 999 } }).status, 'stale');
});

test('N4: digest-несовпадение не возвращает payload; ACL read/write/publish', () => {
  const c = createContextCatalog();
  createContext(c, { id: 'p', owner: 'alice', acl: { write: ['bob'], publish: ['carol'] } });
  const e = writeEntity(c, 'p', { id: 'x', payload: { v: 1 } });
  assert.equal(resolveHistorical(c, { contextId: 'p', entityId: 'x', digest: 'bad' }, { viewer: 'alice' }).status, 'digest-mismatch');
  assert.equal(resolveRef(c, { contextId: 'p', entityId: 'x', digest: 'bad' }, { viewer: 'alice' }).entity, null, 'неверный digest не раскрывает payload');
  assert.equal(resolveHistorical(c, { contextId: 'p', entityId: 'x', digest: e.digest }, { viewer: 'alice' }).status, 'resolved');
  assert.equal(authorize(c.contexts.get('p'), 'read', 'alice'), true);
  assert.equal(authorize(c.contexts.get('p'), 'read', 'bob'), false, 'bob пишет, но не читает по роли read');
  assert.equal(authorize(c.contexts.get('p'), 'write', 'bob'), true);
  assert.equal(authorize(c.contexts.get('p'), 'publish', 'carol'), true);
});

test('N4: ACL проверяется до offline (закрытый контекст не раскрывает наличие)', () => {
  const c = createContextCatalog();
  const ctx = createContext(c, { id: 'p', owner: 'alice' });
  ctx.storage = { ready: false };
  assert.equal(resolveHistorical(c, { contextId: 'p', entityId: 'x' }, { viewer: 'eve' }).status, 'denied');
});

test('N4: outbox идемпотентен; прерванная доставка повторяема; pending — не доказательство', () => {
  const ob = createOutbox();
  enqueue(ob, { idempotencyKey: 'link-1', operation: 'link', payload: { a: 1 } });
  assert.equal(pending(ob).length, 1);
  // прерванная доставка
  assert.equal(deliver(ob, 'link-1', { apply: () => { throw new Error('сеть'); } }).status, 'pending');
  assert.equal(pending(ob).length, 1);
  // успешная доставка
  let applied = 0;
  assert.equal(deliver(ob, 'link-1', { apply: () => { applied++; return { ack: true }; } }).status, 'acknowledged');
  // повтор не создаёт дубликат
  assert.equal(deliver(ob, 'link-1', { apply: () => { applied++; return { ack: true }; } }).status, 'acknowledged');
  assert.equal(applied, 1);
  assert.equal(acknowledged(ob).length, 1);
  // тот же ключ с другим содержимым — конфликт
  assert.throws(() => enqueue(ob, { idempotencyKey: 'link-1', operation: 'link', payload: { a: 2 } }), /конфликт/);
});

test('N4: outbox переживает сериализацию (checkpoint) без потери статуса', async () => {
  const { serializeOutbox, restoreOutbox } = await import('../../Rita/js/rita-outbox.mjs');
  const ob = createOutbox();
  enqueue(ob, { idempotencyKey: 'k', operation: 'link', payload: { a: 1 } });
  deliver(ob, 'k', { apply: () => ({ ack: true }) });
  const restored = restoreOutbox(serializeOutbox(ob));
  assert.equal(acknowledged(restored).length, 1);
});

test('N4: каталог — две физически разные БД + перекрёстная ссылка после перезапуска', () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-catalog-'));
  try {
    const cat = createCatalogStore(dir);
    cat.register('mechanics', { kind: 'domain', acl: { read: ['alice'] } });
    cat.register('project-a', { kind: 'project' });
    const m = cat.open('mechanics');
    const mc = m.load();
    createContext(mc, { id: 'mechanics', kind: 'domain', owner: 'owner' });
    writeEntity(mc, 'mechanics', { id: 'method', payload: { title: 'балочная схема' } });
    m.save(mc);
    const p = cat.open('project-a');
    const pc = p.load();
    createContext(pc, { id: 'project-a' });
    writeEntity(pc, 'project-a', { id: 'calc', payload: { title: 'расчёт прогиба' } });
    linkEntities(pc, { sourceRef: { contextId: 'project-a', entityId: 'calc' }, targetRef: { contextId: 'mechanics', entityId: 'method' }, relation: 'uses_method', status: 'resolved' });
    p.save(pc);
    cat.close();

    // перезапуск: каталог и оба файла читаются, перекрёстная ссылка разрешается
    const cat2 = createCatalogStore(dir);
    assert.equal(cat2.list().length, 2);
    const merged = cat2.loadAll();
    assert.equal(resolveHistorical(merged, { contextId: 'mechanics', entityId: 'method' }, { viewer: 'alice' }).status, 'resolved');
    assert.equal(merged.contexts.get('project-a').links[0].targetRef.contextId, 'mechanics');
    assert.equal(authorize(merged.contexts.get('mechanics'), 'read', 'alice'), true, 'ACL каталога переживает перезапуск');
    assert.equal(authorize(merged.contexts.get('mechanics'), 'read', 'eve'), false);
    cat2.close();
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('N4: разные идентификаторы не сталкиваются в именах физических файлов', () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-catalog-paths-'));
  try {
    const cat = createCatalogStore(dir);
    const first = cat.register('a/b');
    const second = cat.register('a_b');
    assert.notEqual(first, second);
    cat.close();
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
