// Понимание текста (RitaRead::readSentence, D-224a): эталон и отложенный набор (Rita/tests/fixtures/understand-*.json) —
// связи между понятиями картины мира из энциклопедических предложений: местоимение — о предыдущем подлежащем, придаточное
// «который», два сказуемых, «а»/«но», «является частью», «даёт», «измеряется в», «нуждается в». Ложных связей — ни одной.
// Запуск: node --test Rita/tests/rita-read-text.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

function measure(set) {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-understand-'));
  try {
    return JSON.parse(execFileSync('php', ['Rita/tools/understand-eval.php', `--set=${set}`, '--json', `--db=${path.join(dir, 'brain.sqlite')}`],
      { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') }, maxBuffer: 1 << 24 }));
  } finally { rmSync(dir, { recursive: true, force: true }); }
}
const misses = (r) => r.rows.filter((x) => x.miss.length || x.wrong.length || x.extra.length).map((x) => `${x.text} → нет ${JSON.stringify(x.miss)} лишнее ${JSON.stringify([...x.wrong, ...x.extra])}`).join('\n');

test('понимание: эталон — все связи между понятиями картины мира, ни одной ложной', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const r = measure('eval');
  assert.equal(r.wrong, 0, misses(r));
  assert.equal(r.extra, 0, misses(r));
  assert.equal(r.found, r.total, misses(r));
});

test('понимание: отложенный набор — не меньше 90 % связей, ни одной ложной', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const r = measure('holdout');
  assert.equal(r.wrong, 0, misses(r));
  assert.equal(r.extra, 0, misses(r));
  assert.ok(r.recall >= 90, `найдено ${r.found} из ${r.total}\n${misses(r)}`);
});

test('условия, отрицания и вопросы не становятся фактами при самостоятельном чтении', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-reading-'));
  try {
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $t = new RitaTrace(); $w = new RitaWorld($m, $t); $word = new RitaWord($m);
      $p = new RitaSentence($word, $m, $t, fn($l) => $word->senses($l) !== [] || $w->findByName($l, []) !== null || $w->hasHead($l));
      $reader = new RitaRead($m, $word, true); $learner = new RitaLearn($m, $w, $word);
      $texts = ['Кошка живёт в доме.', 'Кошка не живёт в лесу.', 'Если кошка живёт в доме, то волк живёт в лесу.', 'Кошка живёт в доме, но волк не живёт в лесу.', 'Кошка живёт в лесу?'];
      $results = []; foreach ($texts as $i => $s) $results[] = $reader->readSentence($p, $w, $learner, $s, null, 'book:test:' . ($i + 1));
      $learned = $m->rows("SELECT source FROM rita_relation WHERE source LIKE 'self:book:test:%'");
      $told = $m->rows("SELECT source FROM rita_essence WHERE source LIKE 'self:book:test:%'");
      echo json_encode([$results, $learned, $told], JSON_UNESCAPED_UNICODE);
    `;
    const [results, learned, told] = JSON.parse(execFileSync('php', ['-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8' }));
    assert.ok(results[0].claims.some((c) => c[0] === 'lives_in'));
    for (const r of results.slice(1)) {
      assert.deepEqual(r.claims, []);
      assert.equal(r.subject, null);
    }
    assert.deepEqual(results.slice(1).map((r) => r.status), ['review', 'review', 'review', 'not_understood']);
    assert.ok(told.some((r) => r.source === 'self:book:test:1'));
    assert.ok([...learned, ...told].every((r) => r.source === 'self:book:test:1'));
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
