import test from 'node:test';
import assert from 'node:assert/strict';
import { createContextCatalog, createContext, writeEntity, linkEntities } from '../../Rita/js/rita-context.mjs';
import { searchExperience, matchesQuery, checkApplicability } from '../../Rita/js/rita-resolver.mjs';

test('примитивы: доля совпавших слов и применимость (известное / неизвестное / не подходит)', () => {
  assert.equal(matchesQuery({ title: 'рама конвейера', tags: ['сварная'] }, 'рама конвейера'), 1);
  assert.equal(matchesQuery({ title: 'рама конвейера' }, 'рама конвейера сварная нагрузка'), 0.5);
  assert.equal(checkApplicability({ loadN: { min: 0, max: 500 } }, { loadN: { min: 0, max: 1000 } }), true);
  assert.equal(checkApplicability({ loadN: { min: 0, max: 500 } }, { loadN: { min: 600, max: 1000 } }), false);
  assert.equal(checkApplicability({}, { material: 'steel3' }), null, 'нет данных о материале — неизвестно');
});

test('поиск находит применимые карточки в доступных контекстах и уважает ACL', () => {
  const c = createContextCatalog();
  createContext(c, { id: 'public', owner: null });
  createContext(c, { id: 'private', owner: 'alice' });
  writeEntity(c, 'public', { id: 'frame', payload: { title: 'рама конвейера', tags: ['сварная'], applicability: { loadN: { min: 0, max: 500 } } } });
  writeEntity(c, 'private', { id: 'secret', payload: { title: 'рама секретная' } });
  const r = searchExperience(c, { viewer: null, query: 'рама', applicability: { loadN: { min: 100, max: 400 } } });
  assert.ok(r.cards.some((x) => x.entityId === 'frame'));
  assert.ok(!r.cards.some((x) => x.entityId === 'secret'), 'чужая карточка не видна');
});

test('опровергнутые и устаревшие карточки отсеиваются; неприменимые исключаются', () => {
  const c = createContextCatalog();
  createContext(c, { id: 'p' });
  writeEntity(c, 'p', { id: 'good', payload: { title: 'схема балки', applicability: { loadN: { min: 0, max: 1000 } } } });
  writeEntity(c, 'p', { id: 'refuted', payload: { title: 'схема балки', status: 'refuted' } });
  writeEntity(c, 'p', { id: 'oversize', payload: { title: 'схема балки', applicability: { loadN: { min: 5000, max: 9000 } } } });
  const r = searchExperience(c, { query: 'схема балки', applicability: { loadN: { min: 100, max: 1000 } } });
  assert.ok(r.cards.some((x) => x.entityId === 'good'));
  assert.ok(!r.cards.some((x) => x.entityId === 'refuted'));
  assert.ok(!r.cards.some((x) => x.entityId === 'oversize'));
});

test('полезные ссылки проходятся с лимитом глубины; противоречия показываются, а не усредняются', () => {
  const c = createContextCatalog();
  createContext(c, { id: 'p' });
  writeEntity(c, 'p', { id: 'calc', payload: { title: 'расчёт прогиба' } });
  writeEntity(c, 'p', { id: 'method', payload: { title: 'балочная схема' } });
  writeEntity(c, 'p', { id: 'alt', payload: { title: 'альтернативная схема' } });
  linkEntities(c, { sourceRef: { contextId: 'p', entityId: 'calc' }, targetRef: { contextId: 'p', entityId: 'method' }, relation: 'uses_method', status: 'resolved' });
  linkEntities(c, { sourceRef: { contextId: 'p', entityId: 'calc' }, targetRef: { contextId: 'p', entityId: 'alt' }, relation: 'contradicts', status: 'resolved' });
  const r = searchExperience(c, { query: 'расчёт прогиба' });
  assert.ok(r.cards.some((x) => x.entityId === 'method'));
  assert.ok(r.cards.some((x) => x.entityId === 'alt') === false, 'противоречие — не карточка, а отдельный список');
  assert.equal(r.contradictions.length, 1);
  assert.equal(r.contradictions[0].b.entityId, 'alt');
});
