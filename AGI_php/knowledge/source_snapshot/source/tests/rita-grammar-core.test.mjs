// Морфология Риты в JavaScript (Rita/js/rita-morph.mjs): те же правила, что в PHP-анализаторе
// (Rita/brain/knowledge/lexicon/RitaMorph.php), по таблицам снимка Rita/kb/*.sql → Rita/snapshot/kb.json.
import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { createMorph, heuristicStem } from '../../Rita/js/rita-morph.mjs';
import { createKb } from '../../Rita/js/rita-kb.mjs';
import { tokenize } from '../../Rita/js/rita-text.mjs';

const snapshot = JSON.parse(readFileSync(new URL('../../Rita/snapshot/kb.json', import.meta.url), 'utf8'));
const morph = createMorph(snapshot);

test('лемматизация: «полками» → «полка» с признаками творительного падежа множественного числа', () => {
  const a = morph.lemmatize('полками');
  assert.equal(a.lemma, 'полка');
  assert.equal(a.pos, 'NOUN');
  assert.equal(a.paradigm, 'noun_f');
  assert.equal(a.gram, 'ins_pl');
  assert.deepEqual(a.grammemes, { case: 'ins', number: 'pl' });
  assert.ok(a.alternatives.some((x) => x.lemma === 'полка' && x.gram === 'ins_pl'), 'разбор есть в alternatives');
  assert.equal(morph.analyze('полками').lemma, 'полка', 'analyze — то же обратное направление');
});

test('словоизменение: стол → столы, полка → полками, старый → старая, сверлить → сверлим', () => {
  assert.equal(morph.inflect('стол', 'nom_pl').form, 'столы');
  assert.equal(morph.inflect('полка', 'ins_pl').form, 'полками');
  assert.equal(morph.inflect('старый', 'nom_sg_f').form, 'старая');
  assert.equal(morph.inflect('сверлить', '1p').form, 'сверлим');
  assert.equal(morph.inflect('стол', 'nom_sg').form, 'стол', 'начальная форма — сама лемма');
  assert.equal(morph.inflect('нет-такой-леммы', 'nom_sg'), null);
  assert.equal(morph.inflect('стол', 'нет-такой-граммемы'), null);
});

test('словообразование: сверление ← сверлить (суффиксальный), рассверлить ← сверлить (приставочный)', () => {
  const drill = morph.derive('сверление');
  assert.equal(drill.base, 'сверлить');
  assert.equal(drill.affix, '-ение');
  assert.equal(drill.model, 'suffixal');
  assert.equal(drill.root, 'сверл-');
  const re = morph.derive('рассверлить');
  assert.equal(re.base, 'сверлить');
  assert.equal(re.affix, 'рас-');
  assert.equal(re.model, 'prefixal');
  assert.deepEqual(morph.derive('абракадабра'), { word: 'абракадабра', base: null, affix: null, model: null, derivations: [] });
});

test('основа: по парадигме леммы, незнакомое слово — прежняя эвристическая основа', () => {
  assert.equal(morph.stem('полка'), 'полк');
  assert.equal(morph.stem('полками'), 'полк');
  assert.equal(morph.stem('стол'), 'стол');
  assert.equal(morph.stem('holes'), 'hole');
  assert.equal(morph.stem('опорник'), heuristicStem('опорник'), 'слова нет — запасной путь не изменился');
  assert.equal(morph.stem(''), '');
});

test('незнакомая словоформа и повторный разбор детерминированы', () => {
  const unknown = morph.analyze('абвгд');
  assert.equal(unknown.lemma, null);
  assert.deepEqual(unknown.alternatives, []);
  assert.equal(unknown.stem, '');
  const again = createMorph(snapshot);
  assert.deepEqual(again.lemmatize('полками'), morph.lemmatize('полками'));
  assert.deepEqual(again.derive('сверление'), morph.derive('сверление'));
});

test('в словоформах леммы есть все формы парадигмы, включая «столы»', () => {
  const forms = morph.forms('стол');
  assert.equal(forms.length, snapshot.tables.ending.filter((row) => row.paradigm === 'noun_m').length);
  assert.equal(forms.find((row) => row.gram === 'nom_pl')?.form, 'столы');
  assert.equal(forms.find((row) => row.gram === 'ins_pl')?.form, 'столами');
});

test('разбор текста берёт основу из морфологии, незнакомое слово — из прежней эвристики', () => {
  const kb = createKb(snapshot);
  assert.equal(tokenize('полками', kb)[0].stem, 'полк', 'основа формы «полками» — по лемме «полка»');
  assert.equal(tokenize('детали', kb)[0].stem, morph.stem('детали'), 'то же, что morph.stem');
  assert.equal(tokenize('опорник', kb)[0].stem, heuristicStem('опорник'), 'незнакомое слово — запасной путь');
});
