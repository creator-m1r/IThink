// Слово (Ф9-L1, f9-1-1): полный морфологический разбор с ударением и граммемами, разбор незнакомого слова по
// морфемам и аналогии парадигмы (guess + уверенность). Настоящий путь — RitaMorphAnalysis/RitaMorphGuess через порт
// morph. Второй случай — отложенное мерило (f9-1-4): 300 словоформ, 100 неизвестных слов, 150 опечаток с порогом 97 %.
// Запуск: node --test Rita/tests/rita-lang-word.test.mjs
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import { readFileSync } from 'node:fs';
import { mkdtempSync } from './_tmp.mjs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const exam = JSON.parse(readFileSync(new URL('../../Rita/exam/lang-word.json', import.meta.url), 'utf8'));
const holdout = JSON.parse(readFileSync(new URL('../../Rita/exam/lang-word-holdout.json', import.meta.url), 'utf8'));

const code = `
putenv('RITA_AUTOSYNC=off');
require 'Rita/brain/core/think/RitaThink.php';
$mem = RitaMemory::open(':memory:');
$mem->deploy(null, getenv('RITA_MEMORY_DIR'));
$word = new RitaWord($mem);
$ma = new RitaMorphAnalysis($mem, $word);
$mg = new RitaMorphGuess($mem, $word);
$mw = new RitaMorphWordForm($mem, $word);
$exam = json_decode(file_get_contents('Rita/exam/lang-word.json'), true);
$out = ['wordforms' => [], 'unknown' => [], 'morphemes' => [], 'stress_rules' => [], 'word_formation' => [], 'port' => null, 'wf_port' => null, 'selfcheck' => null];
foreach ($exam['wordforms'] as $it) $out['wordforms'][] = $ma->analyze($it['word']);
foreach ($exam['unknown'] as $it) $out['unknown'][] = $ma->analyze($it['word']);
foreach ($exam['morphemes'] as $it) $out['morphemes'][] = $mg->morphemes($it['word']);
foreach ($exam['stress_rules'] as $it) { $a = $ma->analyze($it['word']); $out['stress_rules'][] = ($a['readings'][0]['stress'] ?? null); }
foreach ($exam['word_formation'] as $it) $out['word_formation'][] = $mw->derive($it['word']);
$ports = new RitaPorts($mem);
$out['port'] = $ports->port('morph')->call(['word' => 'полками']);
foreach ($exam['word_formation'] as $it) if (empty($it['known'])) { $a = $ports->port('morph')->call(['word' => $it['word']]); $out['wf_port'] = $a['readings'][0]['derivation'] ?? null; break; }
$out['selfcheck'] = $ports->port('morph')->selfCheck();
echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
`;

/** Разбор строки с леммой/частью речи/граммемой, ближайший к ожидаемому. */
const pick = (res, it) => res.readings.find((r) => r.lemma === it.lemma && r.pos === it.pos && r.gram === it.gram)
  ?? res.readings.find((r) => r.lemma === it.lemma && r.pos === it.pos);

let out;
test('слово: разбор, догадка, морфемы, ударение и порт морфологии', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 400000 }, () => {
  const dir = mkdtempSync(join(tmpdir(), 'rita-lang-word-'));
  const result = spawnSync('php', ['-d', 'memory_limit=1G', '-r', code], {
    encoding: 'utf8', maxBuffer: 1 << 26,
    env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: dir },
  });
  assert.equal(result.status, 0, result.stderr || result.stdout);
  out = JSON.parse(result.stdout);

  // Словоформы: лемма, часть речи, граммема и её категории; ударение — по словарю.
  exam.wordforms.forEach((it, i) => {
    const res = out.wordforms[i];
    assert.equal(res.schema, 'rita-morph/1', it.word);
    assert.equal(res.word, it.word);
    assert.equal(res.found, true, `${it.word} не разобрано`);
    assert.equal(res.guess, false, `${it.word} — известное слово, не догадка`);
    const r = pick(res, it);
    assert.ok(r, `${it.word}: нет разбора ${it.lemma}/${it.pos}/${it.gram}`);
    assert.equal(r.pos_title && r.pos_title.length > 0, true, `${it.word}: нет русского названия части речи`);
    for (const [cat, val] of Object.entries(it.grammemes)) {
      assert.equal(r.grammemes[cat], val, `${it.word}: граммема ${cat}`);
      assert.ok(r.grammemes_ru[cat], `${it.word}: нет русского названия граммемы ${cat}`);
    }
    if (it.stress_vowel) {
      assert.ok(r.stress, `${it.word}: нет ударения`);
      assert.equal(r.stress.vowel, it.stress_vowel, `${it.word}: номер ударной гласной`);
      assert.equal(r.stress.source, 'dict', `${it.word}: ударение из словаря`);
      assert.ok(r.stress.accented.includes('\u0301'), `${it.word}: знак ударения не поставлен`);
      assert.equal(r.stress.accented.replace(/\u0301/g, ''), it.word, `${it.word}: знак ударения исказил слово`);
    }
  });

  // Незнакомое слово: догадка по аналогии парадигмы с уверенностью.
  exam.unknown.forEach((it, i) => {
    const res = out.unknown[i];
    assert.equal(res.found, true, `${it.word}: догадка не построена`);
    assert.equal(res.guess, true, `${it.word}: должна быть помечена как догадка`);
    assert.equal(res.lemma, it.lemma, `${it.word}: лемма догадки`);
    assert.equal(res.readings[0].pos, it.pos, `${it.word}: часть речи догадки`);
    assert.equal(res.readings[0].status, 'guess');
    assert.ok(res.confidence >= it.min_confidence, `${it.word}: уверенность ${res.confidence} < ${it.min_confidence}`);
    assert.ok(res.confidence < 1, `${it.word}: догадка не может быть уверена полностью`);
    assert.ok(Array.isArray(res.readings[0].signals) && res.readings[0].signals.length > 0, `${it.word}: нет опор догадки`);
  });

  // Морфемный разбор: готовая словообразовательная связь rita_deriv.
  exam.morphemes.forEach((it, i) => {
    const m = out.morphemes[i];
    assert.ok(m, `${it.word}: морфемы не найдены`);
    assert.equal(m.base, it.base, `${it.word}: производящая основа`);
    assert.equal(m.model, it.model, `${it.word}: способ словообразования`);
    if (it.suffix) assert.ok(m.parts.some((p) => p.kind === 'suffix' && p.text === it.suffix), `${it.word}: не найден суффикс ${it.suffix}`);
    if (it.prefix) assert.ok(m.parts.some((p) => p.kind === 'prefix' && p.text === it.prefix), `${it.word}: не найдена приставка ${it.prefix}`);
  });

  // Догадка об ударении незнакомого слова правилом конца.
  exam.stress_rules.forEach((it, i) => {
    const s = out.stress_rules[i];
    assert.ok(s, `${it.word}: ударение не подставлено`);
    assert.equal(s.source, it.source, `${it.word}: источник ударения`);
    assert.equal(s.vowel, it.vowel, `${it.word}: номер ударной гласной`);
    assert.ok(s.confidence > 0 && s.confidence < 1, `${it.word}: уверенность догадки об ударении`);
  });

  // Словообразование правилами rita_wf_rule_value: значение производного из корня и аффиксов.
  exam.word_formation.forEach((it, i) => {
    const d = out.word_formation[i];
    assert.ok(d, `${it.word}: словообразование не выведено`);
    assert.equal(d.schema, 'rita-wordform/1');
    assert.equal(d.word, it.word);
    assert.equal(d.formed, true, `${it.word}: значение не выведено`);
    assert.equal(d.model, it.model, `${it.word}: способ словообразования`);
    assert.ok(d.model_title && d.model_title.length > 0, `${it.word}: нет русского названия способа`);
    assert.equal(d.derived, it.derived === true, `${it.word}: признак готовой связи`);
    if (it.base) assert.equal(d.base, it.base, `${it.word}: производящая основа`);
    if (it.root) {
      assert.ok(d.root, `${it.word}: корень не найден`);
      assert.equal(d.root.surface, it.root, `${it.word}: корень`);
      assert.ok(d.parts.some((p) => p.kind === 'root' && p.text === it.root), `${it.word}: корень не в морфемах`);
    }
    if (it.prefix) assert.ok(d.affixes.some((a) => a.affix === it.prefix + '-') || d.parts.some((p) => p.kind === 'prefix' && p.text === it.prefix), `${it.word}: приставка ${it.prefix} не найдена`);
    if (it.suffix) assert.ok(d.parts.some((p) => p.kind === 'suffix' && p.text === it.suffix), `${it.word}: суффикс ${it.suffix} не найден`);
    assert.ok(typeof d.meaning === 'string' && d.meaning.length > 0, `${it.word}: значение пусто`);
    for (const frag of it.meaning_has) assert.ok(d.meaning.includes(frag), `${it.word}: значение «${d.meaning}» не содержит «${frag}»`);
    assert.ok(d.confidence >= it.min_confidence, `${it.word}: уверенность ${d.confidence} < ${it.min_confidence}`);
    assert.ok(d.confidence < 1, `${it.word}: вывод не может быть уверен полностью`);
  });

  // Настоящий путь: порт morph отдаёт словообразование незнакомого слова из разбора.
  assert.ok(out.wf_port, 'порт morph не отдал словообразование незнакомого слова');
  assert.equal(out.wf_port.formed, true);
  assert.equal(out.wf_port.model, exam.word_formation[0].model);
  assert.ok(out.wf_port.meaning.includes(exam.word_formation[0].meaning_has[0]));

  // Настоящий путь: порт morph возвращает тот же разбор, что и модуль напрямую.
  assert.deepEqual(out.port, out.wordforms[0], 'порт morph и прямой вызов разошлись');
  assert.deepEqual(out.selfcheck, [], 'порт morph не держит свой контракт');
});

// Отложенное мерило слова (Ф9-L1, f9-1-4): замороженный набор из 300 словоформ, 100 неизвестных слов и 150 опечаток
// прогоняется через настоящие модули, верная лемма и граммема каждой группы должны быть не ниже порога 97 %.
const holdoutCode = `
putenv('RITA_AUTOSYNC=off');
require 'Rita/brain/core/think/RitaThink.php';
$mem = RitaMemory::open(':memory:');
$mem->deploy(null, getenv('RITA_MEMORY_DIR'));
$word = new RitaWord($mem);
$ma = new RitaMorphAnalysis($mem, $word);
$norm = new RitaNormalize($mem, $word);
$h = json_decode(file_get_contents('Rita/exam/lang-word-holdout.json'), true);
$out = ['wordforms' => [0, 0], 'unknown' => [0, 0], 'typos' => [0, 0], 'miss' => ['wordforms' => [], 'unknown' => [], 'typos' => []]];
foreach ($h['wordforms'] as $it) {
    $out['wordforms'][1]++;
    $res = $ma->analyze((string)$it['word']);
    $hit = false;
    foreach ($res['readings'] as $r) if (RitaWord::norm((string)$r['lemma']) === RitaWord::norm((string)$it['lemma']) && $r['gram'] === $it['gram']) { $hit = true; break; }
    if ($hit) $out['wordforms'][0]++;
    elseif (count($out['miss']['wordforms']) < 5) $out['miss']['wordforms'][] = $it['word'] . ' -> ' . json_encode(array_map(fn($x) => $x['lemma'] . '/' . $x['gram'], $res['readings']), JSON_UNESCAPED_UNICODE);
}
foreach ($h['unknown'] as $it) {
    $out['unknown'][1]++;
    $res = $ma->analyze((string)$it['word']);
    if ($res['guess'] && $res['lemma'] !== null && RitaWord::norm((string)$res['lemma']) === RitaWord::norm((string)$it['lemma'])) $out['unknown'][0]++;
    else if (count($out['miss']['unknown']) < 5) $out['miss']['unknown'][] = $it['word'] . ' -> ' . json_encode($res['lemma'], JSON_UNESCAPED_UNICODE);
}
foreach ($h['typos'] as $it) {
    $out['typos'][1]++;
    $n = $norm->word((string)$it['word']);
    if ($n['changed'] && RitaWord::norm((string)$n['fixed']) === RitaWord::norm((string)$it['fixed'])) $out['typos'][0]++;
    else if (count($out['miss']['typos']) < 5) $out['miss']['typos'][] = $it['word'] . ' -> ' . $n['fixed'];
}
echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
`;

test('слово: отложенное мерило — 300 словоформ, 100 неизвестных, 150 опечаток (≥ 97 %)', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 400000 }, () => {
  assert.equal(holdout.sizes.wordforms, 300, 'отложенный набор: словоформ не 300');
  assert.equal(holdout.sizes.unknown, 100, 'отложенный набор: неизвестных слов не 100');
  assert.equal(holdout.sizes.typos, 150, 'отложенный набор: опечаток не 150');
  assert.equal(holdout.wordforms.length, 300);
  assert.equal(holdout.unknown.length, 100);
  assert.equal(holdout.typos.length, 150);
  assert.ok(holdout.typos.some((t) => t.kind === 'latin') && holdout.typos.some((t) => t.kind === 'colloquial')
    && holdout.typos.some((t) => t.kind === 'keyboard') && holdout.typos.some((t) => t.kind === 'sound'),
  'в опечатках должны быть все виды: раскладка, разговорная форма, промах клавиши, слух');

  const dir = mkdtempSync(join(tmpdir(), 'rita-lang-holdout-'));
  const result = spawnSync('php', ['-d', 'memory_limit=1G', '-r', holdoutCode], {
    encoding: 'utf8', maxBuffer: 1 << 26,
    env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: dir },
  });
  assert.equal(result.status, 0, result.stderr || result.stdout);
  const res = JSON.parse(result.stdout);

  const rate = ([ok, total]) => total === 0 ? 0 : ok / total;
  for (const [group, label] of [['wordforms', 'словоформы'], ['unknown', 'неизвестные слова'], ['typos', 'опечатки']]) {
    const [ok, total] = res[group];
    assert.equal(total, holdout.sizes[group], `${label}: проверено не ${holdout.sizes[group]} случаев`);
    assert.ok(rate(res[group]) >= holdout.threshold,
      `${label}: ${ok} из ${total} = ${(100 * rate(res[group])).toFixed(1)} % < ${100 * holdout.threshold} %; промахи: ${JSON.stringify(res.miss[group])}`);
  }
});
