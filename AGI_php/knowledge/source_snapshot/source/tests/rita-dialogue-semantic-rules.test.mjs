// Целостность проектируемых правил, а не проверка действующего распознавания RitaSocial.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
test('смысловые правила имеют различимые условия и честный статус', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(join(tmpdir(), 'rita-semantic-rules-'));
  try {
    const code = `
require 'Rita/brain/core/think/RitaThink.php';
$mem = RitaMemory::open(':memory:');
$mem->deploy(null, getenv('RITA_MEMORY_DIR'));
echo json_encode($mem->rows('SELECT * FROM rita_dialogue_semantic_rule ORDER BY priority'), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
`;
    const r = spawnSync('php', ['-d', 'memory_limit=1G', '-r', code], {
      encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: dir },
    });
    assert.equal(r.status, 0, r.stderr || r.stdout);
    const rows = JSON.parse(r.stdout);
    assert.equal(rows.length, 32);
    assert.equal(new Set(rows.map((x) => x.id)).size, rows.length);
    assert.equal(new Set(rows.map((x) => x.priority)).size, rows.length);
    const conditions = rows.map((r) => JSON.parse(r.conditions));
    assert.equal(new Set(conditions.map((c) => JSON.stringify(c))).size, rows.length);
    for (const [i, row] of rows.entries()) {
      assert.ok(['planned', 'verified'].includes(row.status), `${row.id}: ${row.status}`);
      assert.ok(row.note_ru && row.example_ru && row.result_kind, row.id);
      assert.ok(conditions[i].act, row.id);
    }
    // Смысл снятых с planned правил подтверждён отложенными группами перефразировок (f9-2-4).
    const verified = rows.filter((r) => r.status === 'verified').map((r) => r.id).sort();
    assert.deepEqual(verified, ['SR-001', 'SR-002', 'SR-003', 'SR-004', 'SR-005', 'SR-006', 'SR-007', 'SR-008', 'SR-012', 'SR-013', 'SR-014'].sort());
    // Пропуск признака не означает отрицание: условие с отрицанием требует явных значений.
    const matches = (facts) => rows.filter((_, i) => Object.entries(conditions[i]).every(([k, v]) => Object.hasOwn(facts, k) && facts[k] === v)).map((r) => r.result_kind);
    assert.deepEqual(matches({ act: 'statement', relation: 'preference', polarity: 'positive' }), ['like']);
    assert.deepEqual(matches({ act: 'statement', relation: 'preference', polarity: 'negative', scope: 'predicate' }), ['dislike']);
    assert.deepEqual(matches({ act: 'statement', relation: 'preference' }), []);
    assert.deepEqual(matches({ act: 'question', question_kind: 'alternative', option_count: 2 }), ['choice']);
    assert.deepEqual(matches({ act: 'question', question_kind: 'alternative', option_count: 1 }), []);
    assert.deepEqual(matches({ act: 'answer', expected_role: 'yesno', answer_value: 'no' }), ['answer_no']);
    assert.deepEqual(matches({ act: 'answer', answer_value: 'no' }), []);
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});
