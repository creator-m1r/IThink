// Нормализация ввода (Ф9-L1, f9-1-3): опечатки по клавиатуре и звучанию, латиница вместо кириллицы, разговорные
// формы и слитно-раздельно по правилам rita_typo_map; каждая правка записана полем fixed_from. Настоящий путь —
// RitaNormalize через морфологический порт morph и разбор намерения RitaComprehend::intent.
// Запуск: node --test Rita/tests/rita-lang-normalize.test.mjs
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import { readFileSync } from 'node:fs';
import { mkdtempSync } from './_tmp.mjs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const exam = JSON.parse(readFileSync(new URL('../../Rita/exam/lang-word.json', import.meta.url), 'utf8'));

const code = `
putenv('RITA_AUTOSYNC=off');
require 'Rita/brain/core/think/RitaThink.php';
$mem = RitaMemory::open(':memory:');
$mem->deploy(null, getenv('RITA_MEMORY_DIR'));
$word = new RitaWord($mem);
$norm = new RitaNormalize($mem, $word);
$ma = new RitaMorphAnalysis($mem, $word);
$exam = json_decode(file_get_contents('Rita/exam/lang-word.json'), true);
$out = ['words' => [], 'phrases' => [], 'morph' => null, 'port' => null, 'intent' => null, 'selfcheck' => null];
foreach ($exam['normalize'] as $it) $out['words'][] = $norm->word($it['word']);
foreach ($exam['phrases'] as $it) $out['phrases'][] = $norm->text($it['text']);
$out['morph'] = $ma->analyze('gjkrf');
$ports = new RitaPorts($mem);
$out['port'] = $ports->port('morph')->call(['word' => 'gjkrf']);
$out['selfcheck'] = $ports->port('morph')->selfCheck();
$out['intent'] = RitaComprehend::make($mem, $word)->intent('на пример gjkrf');
echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
`;

let out;
test('нормализация: опечатки, латиница, разговорные формы, слитно-раздельно и порт морфологии', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 400000 }, () => {
  const dir = mkdtempSync(join(tmpdir(), 'rita-lang-normalize-'));
  const result = spawnSync('php', ['-d', 'memory_limit=1G', '-r', code], {
    encoding: 'utf8', maxBuffer: 1 << 26,
    env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: dir },
  });
  assert.equal(result.status, 0, result.stderr || result.stdout);
  out = JSON.parse(result.stdout);

  // Правка слова: исправленная запись, признак правки и запись fixed_from с видом правила.
  exam.normalize.forEach((it, i) => {
    const r = out.words[i];
    assert.equal(r.schema, 'rita-normalize/1', it.word);
    assert.equal(r.word, it.word);
    assert.equal(r.fixed, it.fixed, `${it.word} → не ${it.fixed}`);
    assert.equal(r.changed, it.kind !== null, `${it.word}: признак правки`);
    if (it.kind === null) {
      assert.deepEqual(r.fixed_from, [], `${it.word}: верное слово не должно иметь правок`);
    } else {
      assert.ok(r.fixed_from.length > 0, `${it.word}: нет записи fixed_from`);
      assert.equal(r.fixed_from[0].kind, it.kind, `${it.word}: вид правки`);
      assert.equal(r.fixed_from[0].from, it.word, `${it.word}: исходная запись`);
      assert.equal(r.fixed_from[0].to, it.fixed, `${it.word}: исправленная запись`);
      assert.ok(r.fixed_from[0].confidence > 0 && r.fixed_from[0].confidence <= 1, `${it.word}: уверенность правки`);
      assert.ok(r.fixed_from[0].rule, `${it.word}: не названо правило`);
    }
  });

  // Правка текста: обороты слитно-раздельно и слова внутри фразы.
  exam.phrases.forEach((it, i) => {
    const r = out.phrases[i];
    assert.equal(r.schema, 'rita-normalize/1', it.text);
    assert.equal(r.text, it.text);
    assert.equal(r.fixed, it.fixed, `${it.text} → не ${it.fixed}`);
    assert.equal(r.changed, it.kind !== null, `${it.text}: признак правки`);
    if (it.kind !== null) {
      assert.ok(r.fixed_from.some((f) => f.kind === it.kind), `${it.text}: нет правки вида ${it.kind}`);
    } else {
      assert.deepEqual(r.fixed_from, [], `${it.text}: верный текст не должен иметь правок`);
    }
  });

  // Настоящий путь слова: морфологический разбор исправляет латиницу и отдаёт разбор верного слова.
  assert.equal(out.morph.word, 'gjkrf', 'исходная запись сохраняется');
  assert.equal(out.morph.normalized, 'полка', 'разбор ведётся по исправленной записи');
  assert.equal(out.morph.found, true);
  assert.equal(out.morph.guess, false, 'исправленное слово известно словарю');
  assert.equal(out.morph.lemma, 'полка');
  assert.equal(out.morph.fixed_from[0].kind, 'latin');

  // Настоящий путь: порт morph отдаёт то же, что и модуль напрямую.
  assert.deepEqual(out.port, out.morph, 'порт morph и прямой разбор разошлись');
  assert.deepEqual(out.selfcheck, [], 'порт morph не держит свой контракт');

  // Настоящий путь текста: разбор намерения нормализует оборот и латиницу, правки — в corrections.
  assert.ok(out.intent.fixed.includes('например'), `намерение не сличило оборот: ${out.intent.fixed}`);
  assert.ok(out.intent.fixed.includes('полка'), `намерение не сличило латиницу: ${out.intent.fixed}`);
  assert.ok(out.intent.corrections.some((c) => c.from === 'на пример' && c.to === 'например'), 'нет правки оборота в corrections');
  assert.ok(out.intent.corrections.some((c) => c.from === 'gjkrf' && c.to === 'полка'), 'нет правки латиницы в corrections');
});
