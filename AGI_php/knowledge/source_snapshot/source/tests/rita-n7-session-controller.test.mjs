// N7 (аудит 26/27): один владелец документа, охрана ожидаемой ревизии, общий маршрут входа.
import test from 'node:test';
import assert from 'node:assert/strict';
import { createController, acquire, release, switchMode, setRevision, canApply, apply, routeInput } from '../../Rita/js/rita-session-controller.mjs';

test('N7: один исполнитель владеет документом; чужая передача — после release', () => {
  const c = createController();
  assert.equal(acquire(c, { owner: 'auto', mode: 'auto' }).ok, true);
  assert.equal(acquire(c, { owner: 'freedom' }).ok, false, 'двое не правят один документ');
  assert.equal(release(c, { owner: 'auto' }).ok, true);
  assert.equal(acquire(c, { owner: 'freedom', mode: 'freedom' }).ok, true);
});

test('N7: ожидаемая ревизия документа охраняется; чужая — не применяется', () => {
  const c = createController();
  setRevision(c, 3);
  assert.equal(canApply(c, { owner: 'freedom', expectedDocumentRevision: 2 }).ok, false);
  assert.equal(canApply(c, { owner: 'freedom', expectedDocumentRevision: 3 }).ok, true);
  const bad = apply(c, { owner: 'freedom', expectedDocumentRevision: 2, applyFn: () => ({ ok: true }) });
  assert.equal(bad.applied, false);
  assert.equal(c.documentRevision, 3, 'устаревший результат не меняет документ');
  const good = apply(c, { owner: 'freedom', expectedDocumentRevision: 3, applyFn: () => ({ ok: true }) });
  assert.equal(good.applied, true);
  assert.equal(c.documentRevision, 4);
});

test('N7: ошибка построения не повышает ревизию', () => {
  const c = createController();
  setRevision(c, 1);
  const r = apply(c, { owner: 'w', expectedDocumentRevision: 1, applyFn: () => ({ ok: false, error: 'ядро отказало' }) });
  assert.equal(r.applied, false);
  assert.equal(c.documentRevision, 1);
});

test('N7: передача режима фиксирует checkpoint и освобождает владельца', () => {
  const c = createController();
  acquire(c, { owner: 'auto', mode: 'auto' });
  setRevision(c, 5);
  const sw = switchMode(c, { from: 'auto', to: 'freedom' });
  assert.equal(sw.ok, true);
  assert.equal(sw.checkpoint.documentRevision, 5);
  assert.equal(c.owner, null);
  assert.equal(c.mode, 'freedom');
});

test('N7: вопрос/объяснение не меняют сцену; построение — под охраной', () => {
  const c = createController();
  const calls = { build: 0, answer: 0 };
  const env = { build: () => { calls.build++; return { ok: true }; }, answer: () => { calls.answer++; return 'потому что проходит'; } };
  assert.equal(routeInput(c, 'почему выбрана эта схема?', env).changesScene, false);
  assert.equal(routeInput(c, 'объясни решение', env).changesScene, false);
  assert.equal(routeInput(c, 'сравни два варианта', env).changesScene, false);
  assert.equal(calls.build, 0);
  const built = routeInput(c, 'Спроектируй стол 1200×800', { ...env, owner: 'chat', expectedDocumentRevision: 0 });
  assert.equal(built.kind, 'built');
  assert.equal(built.changesScene, true);
  assert.equal(calls.build, 1);
});

test('N7: вход занят другим исполнителем или устаревшая ревизия — отказ без изменения сцены', () => {
  const c = createController();
  acquire(c, { owner: 'freedom', mode: 'freedom' });
  let built = 0;
  const r = routeInput(c, 'Сделай вторую такую', { owner: 'chat', build: () => { built++; return { ok: true }; } });
  assert.equal(r.kind, 'rejected');
  assert.equal(built, 0);
  const c2 = createController(); setRevision(c2, 2);
  const r2 = routeInput(c2, 'Сделай вторую такую', { owner: 'chat', expectedDocumentRevision: 1, build: () => ({ ok: true }) });
  assert.equal(r2.kind, 'rejected');
  assert.equal(c2.documentRevision, 2);
});
