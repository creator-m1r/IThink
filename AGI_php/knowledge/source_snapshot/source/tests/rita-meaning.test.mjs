// Смысл прочитанного текста (Rita/brain/language/understanding/RitaMeaning.php): сводка по результатам RitaRead::readSentence —
// тема, факты с номерами предложений, вид смысла по каждому предложению, покрытие. Текст — не символы.
// Запуск: node --test Rita/tests/rita-meaning.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('сводка по тексту из настоящего чтения: тема, факты, виды смысла, покрытие', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-meaning-'));
  try {
    const php = `
      require 'Rita/brain/core/think/RitaThink.php'; require 'Rita/brain/language/understanding/RitaMeaning.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $t = new RitaTrace(); $w = new RitaWorld($m, $t); $word = new RitaWord($m);
      $p = new RitaSentence($word, $m, $t, fn($l) => $word->senses($l) !== [] || $w->findByName($l, []) !== null || $w->hasHead($l));
      $reader = new RitaRead($m, $word, false); $learner = new RitaLearn($m, $w, $word);
      $texts = ['Кошка живёт в доме.', 'Кошка не живёт в лесу.', 'Если кошка живёт в доме, то волк живёт в лесу.', 'Кошка живёт в доме, но волк не живёт в лесу.', 'Кошка живёт в лесу?', 'У кошки четыре лапы.', 'Кошка — это животное.'];
      $res = []; foreach ($texts as $s) $res[] = $reader->readSentence($p, $w, $learner, $s, null, 'book:x');
      echo json_encode(RitaMeaning::digest($res, $texts), JSON_UNESCAPED_UNICODE);`;
    const d = JSON.parse(execFileSync('php', ['-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8' }));
    assert.equal(d.topic, 'obj:cat');
    // Факты — связи, а не слова: «живёт в доме» (предложение 0) и «кошка — животное» (предложение 6).
    assert.deepEqual(d.facts.map((f) => [f.rel, f.subj, f.obj, f.sentence]), [['lives_in', 'obj:cat', 'obj:house', 0], ['is_a', 'obj:cat', 'obj:animal', 6]]);
    const kinds = d.sentences.map((s) => s.kind);
    assert.deepEqual(kinds, ['fact', 'scope', 'scope', 'scope', 'question', 'unclear', 'fact']);
    assert.deepEqual(d.coverage, { understood: 2, total: 7 });
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('чистая сводка: вопрос не даёт факта, слух и чужое подлежащее — не факты, тема — по упоминаниям', { skip: !hasPhp && 'нет php' }, () => {
  const code = `require 'Rita/brain/language/understanding/RitaMeaning.php';
    $res = [
      ['status' => 'told', 'claims' => [['told', 'obj:dog', 'лаять', ''], ['has_part', 'obj:dog', 'obj:tail', '']], 'subject' => 'obj:dog'],
      ['status' => 'told', 'claims' => [['lives_in', 'obj:dog', 'obj:yard', '']], 'subject' => 'obj:dog'],
      ['status' => 'not_understood', 'claims' => [['has_part', 'obj:dog', 'obj:tail', '']], 'subject' => null],   // вопрос: факт не берём
      ['status' => 'hearsay', 'claims' => [], 'subject' => null],
      ['status' => 'unbound', 'claims' => [['told', 'name:olga', '', '']], 'subject' => null],
    ];
    $texts = ['Собака лает и виляет хвостом.', 'Собака живёт во дворе.', 'Собака устала?', 'Рассказывают, что собака умеет считать.', 'Олька пришла.'];
    echo json_encode(RitaMeaning::digest($res, $texts), JSON_UNESCAPED_UNICODE);`;
  const d = JSON.parse(execFileSync('php', ['-r', code], { encoding: 'utf8' }));
  assert.equal(d.topic, 'obj:dog');
  assert.deepEqual(d.facts.map((f) => f.rel), ['has_part', 'lives_in']);      // повтор и вопрос не дают второго has_part
  assert.deepEqual(d.sentences.map((s) => s.kind), ['fact', 'fact', 'question', 'hearsay', 'about_other']);
  assert.equal(d.coverage.understood, 2);
});

test('тема при равенстве — упомянутое раньше; пустой текст — пустая сводка', { skip: !hasPhp && 'нет php' }, () => {
  const code = `require 'Rita/brain/language/understanding/RitaMeaning.php';
    echo json_encode([RitaMeaning::digest([], []), RitaMeaning::digest(
      [['status' => 'part', 'claims' => [['has_part', 'obj:car', 'obj:wheel', ''], ['has_part', 'obj:bike', 'obj:wheel', '']], 'subject' => 'obj:car']],
      ['Машина и велосипед имеют колёса.'])], JSON_UNESCAPED_UNICODE);`;
  const [empty, tie] = JSON.parse(execFileSync('php', ['-r', code], { encoding: 'utf8' }));
  assert.equal(empty.topic, null);
  assert.deepEqual(empty.coverage, { understood: 0, total: 0 });
  assert.equal(tie.topic, 'obj:car');
  assert.equal(tie.coverage.understood, 1);
});
