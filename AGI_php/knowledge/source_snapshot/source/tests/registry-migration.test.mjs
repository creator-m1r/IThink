import test from 'node:test';
import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';

test('миграция реестра на чистой и существующей SQLite сохраняет историю и выученное', () => {
  const output = execFileSync('php', ['Rita/tests/registry-migration.php'], { encoding: 'utf8' });
  assert.equal(output.trim(), 'OK');
});
