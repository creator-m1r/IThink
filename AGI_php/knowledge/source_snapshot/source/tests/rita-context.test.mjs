import test from 'node:test';
import assert from 'node:assert/strict';
import { createContextCatalog, createContext, writeEntity, readEntity, resolveRef, deleteEntity, linkEntities, linksOf, dependencyOrder, digestOf, serializeCatalog, restoreCatalog, RELATIONS } from '../../Rita/js/rita-context.mjs';

test('сущность версионируется, digest меняется при правке содержимого', () => {
  const c = createContextCatalog();
  createContext(c, { id: 'project-a' });
  const v1 = writeEntity(c, 'project-a', { id: 'frame', payload: { load: 100 } });
  const v2 = writeEntity(c, 'project-a', { id: 'frame', payload: { load: 200 } });
  assert.equal(v1.revision, 1);
  assert.equal(v2.revision, 2);
  assert.notEqual(v1.digest, v2.digest);
  assert.equal(digestOf({ load: 100 }), digestOf({ load: 100 }));
  assert.notEqual(digestOf({ load: 100 }), digestOf({ load: 200 }));
});

test('resolver различает resolved, stale, denied, deleted, not-found, offline', () => {
  const c = createContextCatalog();
  createContext(c, { id: 'private', owner: 'alice' });
  writeEntity(c, 'private', { id: 'x', payload: 1 });
  writeEntity(c, 'private', { id: 'x', payload: 2 });
  assert.equal(resolveRef(c, { contextId: 'private', entityId: 'x' }, { viewer: 'alice' }).status, 'resolved');
  assert.equal(resolveRef(c, { contextId: 'private', entityId: 'x', revision: 1 }, { viewer: 'alice' }).status, 'stale');
  assert.equal(resolveRef(c, { contextId: 'private', entityId: 'x' }, { viewer: 'bob' }).status, 'denied');
  assert.equal(resolveRef(c, { contextId: 'missing', entityId: 'x' }).status, 'not-found');
  deleteEntity(c, 'private', 'x');
  assert.equal(resolveRef(c, { contextId: 'private', entityId: 'x' }, { viewer: 'alice' }).status, 'deleted');
  const off = createContext(c, { id: 'offline', owner: null });
  off.storage = { ready: false };
  writeEntity(c, 'offline', { id: 'y', payload: 1 });
  assert.equal(resolveRef(c, { contextId: 'offline', entityId: 'y' }).status, 'offline');
});

test('чтение возвращает сущность только при доступе', () => {
  const c = createContextCatalog();
  createContext(c, { id: 'p', owner: 'alice' });
  writeEntity(c, 'p', { id: 'd', payload: { a: 1 } });
  assert.equal(readEntity(c, { contextId: 'p', entityId: 'd' }, { viewer: 'alice' }).payload.a, 1);
  assert.equal(readEntity(c, { contextId: 'p', entityId: 'd' }, { viewer: 'bob' }), null);
});

test('типизированные связи и отбор по исходящей сущности', () => {
  const c = createContextCatalog();
  createContext(c, { id: 'p' });
  linkEntities(c, { sourceRef: { contextId: 'p', entityId: 'calc' }, targetRef: { contextId: 'p', entityId: 'method' }, relation: 'uses_method' });
  linkEntities(c, { sourceRef: { contextId: 'p', entityId: 'calc' }, targetRef: { contextId: 'p', entityId: 'result' }, relation: 'derived_from' });
  assert.equal(linksOf(c, 'p', 'calc').length, 2);
  assert.throws(() => linkEntities(c, { sourceRef: { contextId: 'p', entityId: 'a' }, relation: 'not_a_relation' }), /Неизвестный тип/);
  assert.ok(RELATIONS.includes('analogy_to'));
});

test('цикл исполняемых зависимостей не является доказательством — порядок null', () => {
  const c = createContextCatalog();
  createContext(c, { id: 'p' });
  linkEntities(c, { sourceRef: { contextId: 'p', entityId: 'a' }, targetRef: { contextId: 'p', entityId: 'b' }, relation: 'part_of' });
  linkEntities(c, { sourceRef: { contextId: 'p', entityId: 'b' }, targetRef: { contextId: 'p', entityId: 'a' }, relation: 'part_of' });
  assert.equal(dependencyOrder(c, 'p'), null);
});

test('каталог переживает сериализацию и восстановление: версии и ссылки сохраняются (R2)', () => {
  const c = createContextCatalog();
  createContext(c, { id: 'p', owner: 'alice', team: ['bob'] });
  writeEntity(c, 'p', { id: 'x', payload: { load: 100 } });
  writeEntity(c, 'p', { id: 'x', payload: { load: 200 } });
  linkEntities(c, { sourceRef: { contextId: 'p', entityId: 'x' }, targetRef: { contextId: 'p', entityId: 'method' }, relation: 'uses_method' });
  const restored = restoreCatalog(serializeCatalog(c));
  assert.equal(resolveRef(restored, { contextId: 'p', entityId: 'x' }, { viewer: 'alice' }).current, 2);
  assert.equal(resolveRef(restored, { contextId: 'p', entityId: 'x' }, { viewer: 'bob' }).status, 'resolved');
  assert.equal(resolveRef(restored, { contextId: 'p', entityId: 'x' }, { viewer: 'eve' }).status, 'denied');
  assert.equal(linksOf(restored, 'p', 'x').length, 1);
});
