// Просмотр проектируемых смысловых правил: полные, недостающие и конфликтующие признаки.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('проектируемые правила возвращают все совпадения и не домысливают признаки', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(join(tmpdir(), 'rita-rule-preview-'));
  try {
    const code = `
require 'Rita/brain/core/think/RitaThink.php';
require_once 'Rita/brain/language/understanding/RitaDialogueRuleMatcher.php';
$mem = RitaMemory::open(':memory:');
$mem->deploy(null, getenv('RITA_MEMORY_DIR'));
$matcher = new RitaDialogueRuleMatcher($mem);
$out = [];
$out['choice'] = $matcher->preview(['act' => 'question', 'question_kind' => 'alternative', 'option_count' => 2]);
$out['missing'] = $matcher->preview(['act' => 'question', 'question_kind' => 'alternative']);
$out['wrong'] = $matcher->preview(['act' => 'question', 'question_kind' => 'alternative', 'option_count' => 1]);
$out['unknown'] = $matcher->preview(['act' => 'question', 'question_kind' => 'alternative', 'option_count' => 'unknown']);
$out['no'] = $matcher->preview(['act' => 'answer', 'expected_role' => 'yesno', 'answer_value' => 'no']);
$mem->exec('REPLACE INTO rita_dialogue_semantic_rule (id, priority, conditions, result_kind, status, note_ru, example_ru) VALUES (?,?,?,?,?,?,?)', ['test-overlap', 5, '{"act":"question"}', 'other', 'planned', 'test', 'test']);
$mem->exec('REPLACE INTO rita_dialogue_semantic_rule (id, priority, conditions, result_kind, status, note_ru, example_ru) VALUES (?,?,?,?,?,?,?)', ['test-invalid', 1, '{', 'bad', 'planned', 'test', 'test']);
$out['overlap'] = $matcher->preview(['act' => 'question', 'question_kind' => 'alternative', 'option_count' => 2]);
echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
`;
    const r = spawnSync('php', ['-d', 'memory_limit=1G', '-r', code], {
      encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: dir },
    });
    assert.equal(r.status, 0, r.stderr || r.stdout);
    const out = JSON.parse(r.stdout);
    assert.equal(out.choice.mode, 'preview');
    assert.deepEqual(out.choice.matches.map((x) => x.kind), ['choice']);
    assert.ok(out.missing.pending.some((x) => x.kind === 'choice' && x.missing.includes('option_count')));
    assert.ok(!out.wrong.matches.some((x) => x.kind === 'choice'));
    assert.ok(!out.wrong.pending.some((x) => x.kind === 'choice'));
    assert.ok(out.unknown.pending.some((x) => x.kind === 'choice'));
    assert.deepEqual(out.no.matches.map((x) => x.kind), ['answer_no']);
    assert.deepEqual(out.overlap.matches.map((x) => x.kind), ['other', 'choice']);
    assert.deepEqual(out.overlap.errors, [{ rule: 'test-invalid', error: 'invalid_json' }]);
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});
