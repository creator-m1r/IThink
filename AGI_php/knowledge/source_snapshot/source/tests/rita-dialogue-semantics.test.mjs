// Адаптер документа 88 на реальном разборе и проверка честного представления неизвестного.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import { mkdtempSync, readFileSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('адаптер сохраняет намерения, интервалы и неизвестные области', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(join(tmpdir(), 'rita-semantics-'));
  try {
    const code = `
require 'Rita/brain/core/think/RitaThink.php';
require 'Rita/brain/language/understanding/RitaDialogueSemantics.php';
$mem = RitaMemory::open(':memory:');
$mem->deploy(null, getenv('RITA_MEMORY_DIR'));
$trace = new RitaTrace();
$word = new RitaWord($mem);
$world = new RitaWorld($mem, $trace);
$sentence = new RitaSentence($word, $mem, $trace, fn(string $l): bool => $word->senses($l) !== [] || $world->findByName($l, []) !== null);
$reader = new RitaReplySense($mem, $sentence);
$adapter = new RitaDialogueSemantics();
$items = json_decode(file_get_contents('Rita/exam/dialogue-semantics-dev.json'), true)['items'];
$out = [];
foreach ($items as $item) {
  $parsed = $reader->read($item['text']);
  $out[] = ['parsed' => $parsed, 'adapted' => $adapter->adapt($item['text'], $parsed)];
}
$out[] = ['adapted' => $adapter->adapt('', ['acts' => [], 'main' => 0])];
$out[] = ['adapted' => $adapter->adapt('Да. Да.', ['main' => 1, 'acts' => [
  ['text' => 'Да.', 'kind' => 'react'], ['text' => 'Да.', 'kind' => 'react']
]])];
$out[] = ['adapted' => $adapter->adapt('Текст', ['main' => 0, 'acts' => [
  ['text' => 'Отсутствует', 'kind' => 'tell', 'neg' => true, 'cond' => true, 'ref' => true, 'open' => ['слово']]
]])];
echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
`;
    const result = spawnSync('php', ['-d', 'memory_limit=1G', '-r', code], {
      encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: dir },
    });
    assert.equal(result.status, 0, result.stderr || result.stdout);
    const actual = JSON.parse(result.stdout);
    const items = JSON.parse(readFileSync('Rita/exam/dialogue-semantics-dev.json', 'utf8')).items;
    for (let i = 0; i < items.length; i++) {
      const { adapted, parsed } = actual[i];
      assert.equal(adapted.format, 'rita-dialogue-semantics/1');
      assert.deepEqual(adapted.utterances.map((u) => u.intent), items[i].intents, items[i].text);
      assert.equal(adapted.primary, items[i].primary, items[i].text);
      adapted.utterances.forEach((u, j) => {
        assert.equal(Array.from(items[i].text).slice(...u.span).join(''), parsed.acts[j].text);
        assert.equal(u.polarity, 'unknown');
        assert.equal(u.scope, null);
        assert.equal(u.condition, null);
        assert.equal(u.confidence, null);
        assert.ok(u.unresolved.includes('polarity_scope'));
      });
      if (items[i].neg_detected) assert.equal(adapted.utterances[0].evidence[0].neg_detected, true);
    }
    assert.deepEqual(actual[items.length].adapted.utterances, []);
    assert.equal(actual[items.length].adapted.primary, null);
    assert.deepEqual(actual[items.length + 1].adapted.utterances.map((u) => u.span), [[0, 3], [4, 7]]);
    const missing = actual[items.length + 2].adapted.utterances[0];
    assert.equal(missing.span, null);
    assert.equal(missing.polarity, 'unknown');
    assert.equal(missing.condition, null);
    assert.ok(missing.unresolved.includes('span'));
    assert.ok(missing.unresolved.includes('condition_scope'));
    assert.ok(missing.unresolved.includes('reference'));
    assert.deepEqual(missing.unresolved.at(-1), { unknown_word: 'слово' });
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});
