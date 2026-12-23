// Сквозной предварительный просмотр: текст → существующий разбор → адаптер → признаки → правила.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
test('реальные вопросы дают предварительных кандидатов без выдуманной полярности', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(join(tmpdir(), 'rita-fact-projector-'));
  try {
    const code = `
require 'Rita/brain/core/think/RitaThink.php';
require 'Rita/brain/language/understanding/RitaDialogueSemantics.php';
require 'Rita/brain/language/understanding/RitaDialogueFactProjector.php';
$mem = RitaMemory::open(':memory:');
$mem->deploy(null, getenv('RITA_MEMORY_DIR'));
$trace = new RitaTrace(); $word = new RitaWord($mem); $world = new RitaWorld($mem, $trace);
$sentence = new RitaSentence($word, $mem, $trace, fn(string $l): bool => $word->senses($l) !== [] || $world->findByName($l, []) !== null);
$reader = new RitaReplySense($mem, $sentence); $adapter = new RitaDialogueSemantics();
$projector = new RitaDialogueFactProjector($mem);
$texts = ['Что такое стол?', 'Почему небо голубое?', 'Сколько планет в Солнечной системе?', 'Страус не летает.', 'Страус не летает. Что он умеет?'];
$out = [];
foreach ($texts as $text) $out[] = $projector->preview($adapter->adapt($text, $reader->read($text)));
$out[] = $projector->preview(['format' => 'other', 'utterances' => []]);
$out[] = $projector->preview(['format' => 'rita-dialogue-semantics/1', 'utterances' => [['intent' => 'question', 'span' => null, 'question' => ['form' => 'def']]]]);
echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
`;
    const r = spawnSync('php', ['-d', 'memory_limit=1G', '-r', code], {
      encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: dir },
    });
    assert.equal(r.status, 0, r.stderr || r.stdout);
    const out = JSON.parse(r.stdout);
    for (const [i, expected] of ['definition', 'why', 'quantity'].entries()) {
      const item = out[i].utterances[0];
      assert.equal(item.provisional, true);
      assert.equal(item.provenance.question_kind, 'RitaReplySense.form');
      assert.ok(item.rules.matches.some((x) => x.kind === expected), expected);
    }
    const negative = out[3].utterances[0];
    assert.equal(negative.facts.act, 'statement');
    assert.ok(!Object.hasOwn(negative.facts, 'polarity'));
    assert.ok(!negative.rules.matches.some((x) => x.kind === 'dislike' || x.kind === 'like'));
    assert.deepEqual(out[4].utterances.map((x) => x.facts.act), ['statement', 'question']);
    assert.deepEqual(out[5].errors, ['invalid_document']);
    assert.deepEqual(out[6].utterances[0].errors, ['unresolved_span']);
    assert.deepEqual(out[6].utterances[0].facts, []);
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});
