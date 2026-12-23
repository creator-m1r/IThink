import test from 'node:test';
import assert from 'node:assert/strict';
import { catalogSnapshot, loadKb } from '../tools/build-kb.mjs';

const db = loadKb();
const rows = db.prepare('SELECT * FROM rita_repair_topology ORDER BY id').all();

test('repair topology has five guarded engineering moves', () => {
  const ordinary = rows.filter((row) => JSON.parse(row.params_json).group === 'topology');
  assert.equal(ordinary.length, 5);
  assert.deepEqual([...ordinary.map((row) => row.op_code)].sort(), [
    'add_ribs', 'add_strut', 'change_material', 'change_profile', 'split_stage',
  ]);
  for (const row of ordinary) {
    assert.notEqual(row.guard_cond, '');
    assert.notEqual(row.why_ru, '');
    assert.match(row.source, /Орлов/);
  }
});

test('Orlov wrong-to-right moves are a separate group with matching guards', () => {
  const orlov = rows.filter((row) => JSON.parse(row.params_json).group === 'orlov_wrong_to_right');
  assert.equal(orlov.length, 5);
  assert.deepEqual([...orlov.map((row) => JSON.parse(row.params_json).wrong_ru)].sort(), [
    'Менять материал без проверки жёсткости',
    'Поставить более твёрдый материал без проверки пары',
    'Увеличить сечение без проверки опор',
    'Увеличить толщину всей детали',
    'Утолщить всю стенку',
  ]);
  for (const row of orlov) {
    const params = JSON.parse(row.params_json);
    assert.equal(params.group, 'orlov_wrong_to_right');
    assert.notEqual(params.right_ru, '');
    assert.notEqual(row.guard_cond, '');
  }
});

test('repair catalog is available through the real lazy snapshot path', () => {
  const catalog = catalogSnapshot(db, 'repair');
  assert.equal(catalog.catalog, 'repair');
  assert.equal(catalog.tables.repair_topology.length, 10);
  assert.equal(catalog.tables.repair_topology[0].id, 'orlov:buckling:wrong-to-right');
  assert.equal(catalog.tables.repair_topology.at(-1).id, 'repair:wear:change_material');
});
