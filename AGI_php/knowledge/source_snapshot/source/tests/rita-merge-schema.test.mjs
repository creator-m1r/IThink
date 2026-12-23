import test from 'node:test';
import assert from 'node:assert/strict';
import { loadKb, snapshot } from '../../Rita/tools/build-kb.mjs';

test('схема знаний использует новые имена таблиц', () => {
  const db = loadKb();
  try {
    const names = new Set(db.prepare("SELECT name FROM sqlite_master WHERE type = 'table'").all().map((row) => row.name));
    for (const name of ['meta', 'command', 'task', 'fact', 'lemma', 'algorithm']) {
      assert.ok(names.has(`rita_${name}`), `нет таблицы rita_${name}`);
      assert.ok(!names.has(`rita1_${name}`), `осталась таблица rita1_${name}`);
    }
    assert.ok(snapshot(db).tables.command.some((row) => row.name === 'box'));
  } finally {
    db.close();
  }
});
