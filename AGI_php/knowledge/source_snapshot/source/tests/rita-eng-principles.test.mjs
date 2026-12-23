import test from 'node:test';
import assert from 'node:assert/strict';
import { loadKb } from '../tools/build-kb.mjs';

test('every Koller function has four port-backed carriers', () => {
  const db = loadKb();
  const functions = db.prepare('SELECT id FROM rita_eng_func ORDER BY id').all();
  assert.ok(functions.length >= 30);
  const principles = db.prepare('SELECT * FROM rita_eng_principle ORDER BY func_id, n').all();
  assert.ok(principles.length >= functions.length * 4);

  for (const { id } of functions) {
    const rows = db.prepare('SELECT * FROM rita_eng_principle WHERE func_id = ? ORDER BY n').all(id);
    const carriers = rows.filter((row) => row.source === 'Koller:carrier-principles-k21');
    assert.ok(carriers.length >= 4, `${id} has fewer than four Koller carriers`);
    for (const row of carriers) {
      assert.match(row.applicability, /^speed<=2;force<=50000$/);
      assert.ok(row.efficiency_typ > 0 && row.efficiency_typ <= 1, `${id}/${row.n} efficiency`);
      assert.ok(db.prepare('SELECT 1 FROM rita_eng_port WHERE concept = ? LIMIT 1').get(row.carrier_concept), `${id}/${row.n} has no port: ${row.carrier_concept}`);
    }
  }
  db.close();
});
