// Схема грамматики и смысла: 13 таблиц применяются в SQLite (та же схема, что MySQL). Данные существительных — в
// Rita/kb/04-nouns.sql, прилагательных и причастий — в Rita/kb/05-adjectives.sql, корней — в Rita/kb/11-roots.sql,
// способов словообразования и гнёзд — в Rita/kb/12-wf-models.sql, общий словарь лемм — в Rita/kb/13-lexicon.sql;
// остальные таблицы пока пусты.
import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { DatabaseSync } from 'node:sqlite';
import { loadKb } from '../../Rita/tools/build-kb.mjs';
import { createMorph, normalizeWord } from '../../Rita/js/rita-morph.mjs';

const TABLES = [
  'rita_pos',
  'rita_grammeme',
  'rita_paradigm',
  'rita_ending',
  'rita_lemma',
  'rita_affix',
  'rita_root',
  'rita_wf_model',
  'rita_deriv',
  'rita_role',
  'rita_pattern',
  'rita_frame',
  'rita_role_hint',
];

const schemaText = readFileSync(new URL('../../Rita/kb/03-grammar-schema.sql', import.meta.url), 'utf8');

const FILLED = new Set(['rita_pos', 'rita_grammeme', 'rita_paradigm', 'rita_ending', 'rita_lemma', 'rita_affix', 'rita_root', 'rita_wf_model', 'rita_deriv', 'rita_role', 'rita_pattern', 'rita_frame', 'rita_role_hint']);


/** Склейка основы и окончания с правилом правописания: после г, к, х, ж, ч, ш, щ пишется и, а не ы (rita_spelling). */
const spell = (stem, ending) => `${stem}${/[гкхжчшщ]$/u.test(stem) && ending.startsWith('ы') ? `и${ending.slice(1)}` : ending}`;

test('все 13 таблиц грамматики существуют в SQLite; ненаполненные — пусты', () => {
  const db = loadKb();
  try {
    const names = db.prepare("SELECT name FROM sqlite_master WHERE type = 'table'").all().map((row) => row.name);
    for (const name of TABLES) {
      assert.ok(names.includes(name), `нет таблицы ${name}`);
      if (FILLED.has(name)) continue;
      const n = db.prepare(`SELECT COUNT(*) AS n FROM ${name}`).get().n;
      assert.equal(n, 0, `таблица ${name} должна быть пустой`);
    }
  } finally {
    db.close();
  }
});

test('столбцы таблиц совпадают с описанием схемы', () => {
  const db = new DatabaseSync(':memory:');
  try {
    db.exec(schemaText);
    const columns = (name) => db.prepare(`PRAGMA table_info(${name})`).all().map((row) => row.name);
    assert.deepEqual(columns('rita_pos'), ['code', 'title_ru']);
    assert.deepEqual(columns('rita_grammeme'), ['code', 'title_ru']);
    assert.deepEqual(columns('rita_paradigm'), ['id', 'pos', 'title_ru', 'note_ru']);
    assert.deepEqual(columns('rita_ending'), ['paradigm', 'gram', 'ending']);
    assert.deepEqual(columns('rita_lemma'), ['lemma', 'pos', 'paradigm', 'stem', 'stem_past', 'gender', 'anim', 'aspect', 'trans', 'note_ru']);
    assert.deepEqual(columns('rita_affix'), ['affix', 'kind', 'meaning', 'pos_from', 'pos_to', 'model', 'note_ru']);
    assert.deepEqual(columns('rita_root'), ['root', 'meaning', 'note_ru']);
    assert.deepEqual(columns('rita_wf_model'), ['id', 'title_ru', 'rule_ru']);
    assert.deepEqual(columns('rita_deriv'), ['derived', 'base', 'affix', 'model']);
    assert.deepEqual(columns('rita_role'), ['code', 'title_ru']);
    assert.deepEqual(columns('rita_pattern'), ['id', 'title_ru', 'seq', 'note_ru']);
    assert.deepEqual(columns('rita_frame'), ['command', 'role', 'slot', 'w']);
    assert.deepEqual(columns('rita_role_hint'), ['concept', 'role', 'w']);
  } finally {
    db.close();
  }
});

test('схема — только CREATE TABLE IF NOT EXISTS, без данных', () => {
  const sql = schemaText.split('\n').map((line) => line.replace(/--.*$/, '')).join('\n');
  const statements = sql.split(';').map((s) => s.trim()).filter(Boolean);
  assert.equal(statements.length, TABLES.length, 'по одному CREATE TABLE на таблицу');
  statements.forEach((statement, i) => {
    assert.match(statement, /^CREATE TABLE IF NOT EXISTS rita_/, `лишний оператор: ${statement.slice(0, 60)}`);
    assert.ok(statement.includes(TABLES[i]), `оператор ${i + 1} — не ${TABLES[i]}`);
  });
  assert.doesNotMatch(sql, /\b(INSERT|REPLACE|UPDATE|DELETE)\b/i, 'в схеме не должно быть данных');
});

const NOUN_FORMS = [
  'nom_sg', 'gen_sg', 'dat_sg', 'acc_sg', 'ins_sg', 'prep_sg',
  'nom_pl', 'gen_pl', 'dat_pl', 'acc_pl', 'ins_pl', 'prep_pl',
];

test('части речи и грамматические категории заданы', () => {
  const db = loadKb();
  try {
    assert.equal(db.prepare("SELECT title_ru FROM rita_pos WHERE code = 'NOUN'").get().title_ru, 'имя существительное');
    const cats = db.prepare('SELECT code FROM rita_grammeme ORDER BY code').all().map((row) => row.code);
    for (const code of ['case', 'number', 'gender', 'animacy']) assert.ok(cats.includes(code), `нет категории ${code}`);
  } finally {
    db.close();
  }
});

test('у существительных по 12 форм в каждой парадигме', () => {
  const db = loadKb();
  try {
    const paradigms = ['noun_m', 'noun_m_soft', 'noun_f', 'noun_f_soft', 'noun_n', 'noun_n_mixed', 'indecl', 'plur_tantum'];
    for (const id of paradigms) {
      const rows = db.prepare('SELECT gram, ending FROM rita_ending WHERE paradigm = ?').all(id);
      assert.equal(rows.length, 12, `${id}: должно быть 12 форм`);
      const grams = new Set(rows.map((row) => row.gram));
      for (const gram of NOUN_FORMS) assert.ok(grams.has(gram), `${id}: нет формы ${gram}`);
      assert.ok(db.prepare('SELECT 1 FROM rita_paradigm WHERE id = ?').get(id), `нет парадигмы ${id}`);
    }
  } finally {
    db.close();
  }
});

test('основные окончания совпадают с ручным расчётом', () => {
  const db = loadKb();
  try {
    const ending = (paradigm, gram) => db.prepare('SELECT ending FROM rita_ending WHERE paradigm = ? AND gram = ?').get(paradigm, gram).ending;
    assert.equal(ending('noun_m', 'nom_sg'), '');
    assert.equal(ending('noun_m', 'gen_sg'), 'а');
    assert.equal(ending('noun_m', 'dat_sg'), 'у');
    assert.equal(ending('noun_m', 'ins_sg'), 'ом');
    assert.equal(ending('noun_m', 'prep_sg'), 'е');
    assert.equal(ending('noun_m', 'nom_pl'), 'ы');
    assert.equal(ending('noun_m', 'gen_pl'), 'ов');
    assert.equal(ending('noun_m', 'dat_pl'), 'ам');
    assert.equal(ending('noun_m', 'ins_pl'), 'ами');
    assert.equal(ending('noun_m', 'prep_pl'), 'ах');
    assert.equal(ending('noun_f', 'gen_sg'), 'ы');
    assert.equal(ending('noun_f', 'nom_pl'), 'ы');   // ножки — правилом правописания после к (81-brain-language.sql)
    assert.equal(ending('noun_f', 'acc_sg'), 'у');
    assert.equal(ending('noun_n', 'nom_pl'), 'а');
  } finally {
    db.close();
  }
});

test('indecl не изменяется, plur_tantum — только множественное число', () => {
  const db = loadKb();
  try {
    const indecl = db.prepare("SELECT ending FROM rita_ending WHERE paradigm = 'indecl'").all();
    assert.equal(indecl.length, 12);
    assert.ok(indecl.every((row) => row.ending === ''), 'у несклоняемого все окончания пустые');
    const pt = db.prepare("SELECT gram, ending FROM rita_ending WHERE paradigm = 'plur_tantum'").all();
    assert.equal(pt.length, 12);
    for (const row of pt) {
      if (row.gram.endsWith('_sg')) assert.equal(row.ending, '', `plur_tantum: нет формы ${row.gram}`);
    }
    assert.ok(pt.some((row) => row.gram === 'nom_pl' && row.ending !== ''), 'plur_tantum: есть форма nom_pl');
  } finally {
    db.close();
  }
});

test('леммы-примеры связаны с парадигмами и склоняются по ним', () => {
  const db = loadKb();
  try {
    const lemma = (word) => db.prepare('SELECT * FROM rita_lemma WHERE lemma = ?').get(word);
    const form = (word, gram) => {
      const row = lemma(word);
      const end = db.prepare('SELECT ending FROM rita_ending WHERE paradigm = ? AND gram = ?').get(row.paradigm, gram).ending;
      return spell(row.stem, end);
    };
    assert.deepEqual([lemma('стол').paradigm, lemma('стол').gender, lemma('стол').anim], ['noun_m', 'm', 0]);
    assert.deepEqual([lemma('полка').paradigm, lemma('полка').gender, lemma('полка').anim], ['noun_f', 'f', 0]);
    assert.deepEqual([lemma('окно').paradigm, lemma('окно').gender, lemma('окно').anim], ['noun_n', 'n', 0]);
    assert.equal(form('стол', 'nom_pl'), 'столы');
    assert.equal(form('стол', 'gen_pl'), 'столов');
    assert.equal(form('полка', 'nom_pl'), 'полки');
    assert.equal(form('окно', 'nom_pl'), 'окна');
  } finally {
    db.close();
  }
});

// ── Прилагательные и причастия (05-adjectives.sql) ───────────────────────────────────────────────
const ADJ_FORMS = [
  'nom_sg_m', 'nom_sg_f', 'nom_sg_n', 'gen_sg_m', 'gen_sg_f', 'gen_sg_n',
  'dat_sg_m', 'dat_sg_f', 'dat_sg_n', 'acc_sg_m', 'acc_sg_f', 'acc_sg_n',
  'ins_sg_m', 'ins_sg_f', 'ins_sg_n', 'prep_sg_m', 'prep_sg_f', 'prep_sg_n',
  'nom_pl', 'gen_pl', 'dat_pl', 'acc_pl', 'ins_pl', 'prep_pl',
];

test('прилагательные: парадигмы и по 24 формы с родом в единственном числе', () => {
  const db = loadKb();
  try {
    for (const id of ['adj_full', 'adj_full_soft', 'adj_short', 'adj_mixed', 'adj_possess']) {
      assert.ok(db.prepare("SELECT 1 FROM rita_paradigm WHERE id = ? AND pos = 'ADJ'").get(id), `нет парадигмы ${id}`);
    }
    for (const id of ['adj_full', 'adj_full_soft', 'adj_mixed', 'adj_possess']) {
      const rows = db.prepare('SELECT gram, ending FROM rita_ending WHERE paradigm = ?').all(id);
      assert.equal(rows.length, 24, `${id}: должно быть 24 формы`);
      const grams = new Set(rows.map((row) => row.gram));
      for (const gram of ADJ_FORMS) assert.ok(grams.has(gram), `${id}: нет формы ${gram}`);
    }
  } finally {
    db.close();
  }
});

test('прилагательные: окончания твёрдой и краткой парадигмы против ручного расчёта', () => {
  const db = loadKb();
  try {
    const ending = (paradigm, gram) => db.prepare('SELECT ending FROM rita_ending WHERE paradigm = ? AND gram = ?').get(paradigm, gram).ending;
    assert.equal(ending('adj_full', 'nom_sg_m'), 'ый');
    assert.equal(ending('adj_full', 'nom_sg_f'), 'ая');
    assert.equal(ending('adj_full', 'nom_sg_n'), 'ое');
    assert.equal(ending('adj_full', 'gen_sg_m'), 'ого');
    assert.equal(ending('adj_full', 'gen_sg_n'), 'ого');
    assert.equal(ending('adj_full', 'gen_sg_f'), 'ой');
    assert.equal(ending('adj_full', 'dat_sg_m'), 'ому');
    assert.equal(ending('adj_full', 'dat_sg_f'), 'ой');
    assert.equal(ending('adj_full', 'acc_sg_m'), 'ый');
    assert.equal(ending('adj_full', 'acc_sg_f'), 'ую');
    assert.equal(ending('adj_full', 'acc_sg_n'), 'ое');
    assert.equal(ending('adj_full', 'ins_sg_m'), 'ым');
    assert.equal(ending('adj_full', 'ins_sg_f'), 'ой');
    assert.equal(ending('adj_full', 'prep_sg_m'), 'ом');
    assert.equal(ending('adj_full', 'prep_sg_f'), 'ой');
    assert.equal(ending('adj_full', 'nom_pl'), 'ые');
    assert.equal(ending('adj_full', 'gen_pl'), 'ых');
    assert.equal(ending('adj_full', 'dat_pl'), 'ым');
    assert.equal(ending('adj_full', 'acc_pl'), 'ые');
    assert.equal(ending('adj_full', 'ins_pl'), 'ыми');
    assert.equal(ending('adj_full', 'prep_pl'), 'ых');
    assert.equal(ending('adj_short', 'm'), '');
    assert.equal(ending('adj_short', 'f'), 'а');
    assert.equal(ending('adj_short', 'n'), 'о');
    assert.equal(ending('adj_short', 'pl'), 'ы');
    assert.equal(ending('adj_full_soft', 'nom_sg_m'), 'ий');
    assert.equal(ending('adj_full_soft', 'gen_sg_m'), 'его');
    assert.equal(ending('adj_full_soft', 'dat_sg_f'), 'ей');
    assert.equal(ending('adj_mixed', 'nom_sg_m'), 'ий');
    assert.equal(ending('adj_mixed', 'gen_sg_m'), 'ого');
    assert.equal(ending('adj_possess', 'nom_sg_f'), 'ья');
    assert.equal(ending('adj_possess', 'nom_pl'), 'ьи');
  } finally {
    db.close();
  }
});

test('прилагательные: леммы-примеры дают верные формы', () => {
  const db = loadKb();
  try {
    const form = (word, gram) => {
      const row = db.prepare('SELECT stem, paradigm FROM rita_lemma WHERE lemma = ?').get(word);
      const end = db.prepare('SELECT ending FROM rita_ending WHERE paradigm = ? AND gram = ?').get(row.paradigm, gram).ending;
      return spell(row.stem, end);
    };
    assert.equal(form('новый', 'nom_sg_m'), 'новый');
    assert.equal(form('новый', 'nom_sg_f'), 'новая');
    assert.equal(form('новый', 'gen_sg_m'), 'нового');
    assert.equal(form('новый', 'ins_pl'), 'новыми');
    assert.equal(form('красный', 'nom_pl'), 'красные');
    assert.equal(form('синий', 'nom_sg_f'), 'синяя');
    assert.equal(form('синий', 'gen_sg_m'), 'синего');
    assert.equal(form('русский', 'nom_sg_m'), 'русский');
    assert.equal(form('русский', 'gen_sg_m'), 'русского');
    assert.equal(form('лисий', 'nom_sg_f'), 'лисья');
    assert.equal(form('лисий', 'nom_pl'), 'лисьи');
    assert.equal(form('прочитавший', 'nom_sg_m'), 'прочитавший');
    assert.equal(form('прочитавший', 'gen_sg_f'), 'прочитавшей');
  } finally {
    db.close();
  }
});

test('степени сравнения заданы суффиксами в rita_affix', () => {
  const db = loadKb();
  try {
    const rows = db.prepare("SELECT affix, kind, pos_from, pos_to FROM rita_affix WHERE pos_to = 'ADJ'").all();
    const byAffix = new Map(rows.map((row) => [row.affix, row]));
    for (const affix of ['-ее', '-ей', '-ейш', '-айш']) {
      const row = byAffix.get(affix);
      assert.ok(row, `нет суффикса ${affix}`);
      assert.equal(row.kind, 'suffix', `${affix}: должен быть суффикс`);
      assert.equal(row.pos_from, 'ADJ', `${affix}: образуется от прилагательного`);
    }
  } finally {
    db.close();
  }
});

test('снимок kb.json содержит парадигмы прилагательных (новое подключено к сайту)', () => {
  const snap = JSON.parse(readFileSync(new URL('../../Rita/snapshot/kb.json', import.meta.url), 'utf8'));
  const ids = snap.tables.paradigm.map((row) => row.id);
  for (const id of ['adj_full', 'adj_full_soft', 'adj_short', 'adj_mixed', 'adj_possess']) assert.ok(ids.includes(id), `в снимке нет ${id}`);
  const forms = snap.tables.ending.filter((row) => row.paradigm === 'adj_full');
  assert.equal(forms.length, 24, 'в снимке у adj_full 24 формы');
  assert.equal(forms.find((row) => row.gram === 'nom_sg_m').ending, 'ый');
  assert.ok(snap.tables.affix.some((row) => row.affix === '-ейш'), 'в снимке нет суффикса -ейш');
});

// ── Глаголы (06-verbs.sql) ───────────────────────────────────────────────────────────────────────
const VERB_FORMS = [
  'inf', '1s', '2s', '3s', '1p', '2p', '3p',
  'past_m', 'past_f', 'past_n', 'past_pl', 'imper_sg', 'imper_pl',
];

test('глаголы: парадигмы verb1 и verb2 с тринадцатью формами', () => {
  const db = loadKb();
  try {
    for (const id of ['verb1', 'verb2', 'verb_irr', 'verb_impers']) {
      assert.ok(db.prepare("SELECT 1 FROM rita_paradigm WHERE id = ? AND pos = 'VERB'").get(id), `нет парадигмы ${id}`);
    }
    for (const id of ['verb1', 'verb2']) {
      const rows = db.prepare('SELECT gram, ending FROM rita_ending WHERE paradigm = ?').all(id);
      assert.equal(rows.length, VERB_FORMS.length, `${id}: должно быть ${VERB_FORMS.length} форм`);
      const grams = new Set(rows.map((row) => row.gram));
      for (const gram of VERB_FORMS) assert.ok(grams.has(gram), `${id}: нет формы ${gram}`);
    }
  } finally {
    db.close();
  }
});

test('глаголы: окончания verb1 и verb2 против ручного расчёта', () => {
  const db = loadKb();
  try {
    const ending = (paradigm, gram) => db.prepare('SELECT ending FROM rita_ending WHERE paradigm = ? AND gram = ?').get(paradigm, gram).ending;
    assert.equal(ending('verb1', 'inf'), 'ть');
    assert.equal(ending('verb1', '2s'), 'ешь');
    assert.equal(ending('verb1', '3p'), 'ют');
    assert.equal(ending('verb1', 'past_f'), 'ла');
    assert.equal(ending('verb1', 'imper_sg'), 'й');
    assert.equal(ending('verb1', '1s'), 'ю');
    assert.equal(ending('verb1', '3s'), 'ет');
    assert.equal(ending('verb1', '1p'), 'ем');
    assert.equal(ending('verb1', '2p'), 'ете');
    assert.equal(ending('verb1', 'past_m'), 'л');
    assert.equal(ending('verb1', 'past_n'), 'ло');
    assert.equal(ending('verb1', 'past_pl'), 'ли');
    assert.equal(ending('verb1', 'imper_pl'), 'йте');
    assert.equal(ending('verb2', 'inf'), 'ить');
    assert.equal(ending('verb2', '2s'), 'ишь');
    assert.equal(ending('verb2', '3p'), 'ят');
    assert.equal(ending('verb2', 'imper_sg'), 'и');
    assert.equal(ending('verb2', '1s'), 'ю');
    assert.equal(ending('verb2', '3s'), 'ит');
    assert.equal(ending('verb2', '1p'), 'им');
    assert.equal(ending('verb2', '2p'), 'ите');
    assert.equal(ending('verb2', 'past_f'), 'ла');
    assert.equal(ending('verb2', 'past_n'), 'ло');
    assert.equal(ending('verb2', 'past_pl'), 'ли');
    assert.equal(ending('verb2', 'imper_pl'), 'ите');
  } finally {
    db.close();
  }
});

test('глаголы: леммы-примеры дают верные формы', () => {
  const db = loadKb();
  try {
    const form = (word, gram) => {
      const row = db.prepare('SELECT stem, paradigm FROM rita_lemma WHERE lemma = ?').get(word);
      const end = db.prepare('SELECT ending FROM rita_ending WHERE paradigm = ? AND gram = ?').get(row.paradigm, gram).ending;
      return spell(row.stem, end);
    };
    assert.equal(form('читать', 'inf'), 'читать');
    assert.equal(form('читать', '1s'), 'читаю');
    assert.equal(form('читать', '2s'), 'читаешь');
    assert.equal(form('читать', '3p'), 'читают');
    assert.equal(form('читать', 'past_f'), 'читала');
    assert.equal(form('читать', 'imper_sg'), 'читай');
    assert.equal(form('говорить', '2s'), 'говоришь');
    assert.equal(form('говорить', '3p'), 'говорят');
    assert.equal(form('сверлить', '1s'), 'сверлю');
    assert.equal(form('сверлить', '3p'), 'сверлят');
    assert.equal(form('сделать', '1s'), 'сделаю');
    assert.equal(form('сделать', 'past_m'), 'сделал');
    const lemma = (word) => db.prepare('SELECT pos, paradigm, aspect, trans FROM rita_lemma WHERE lemma = ?').get(word);
    assert.deepEqual([lemma('читать').pos, lemma('читать').paradigm, lemma('читать').aspect, lemma('читать').trans], ['VERB', 'verb1', 'imperf', 1]);
    assert.deepEqual([lemma('говорить').paradigm, lemma('говорить').aspect], ['verb2', 'imperf']);
    assert.deepEqual([lemma('сверлить').paradigm, lemma('сверлить').aspect], ['verb2', 'imperf']);
    assert.deepEqual([lemma('сделать').paradigm, lemma('сделать').aspect], ['verb1', 'perf']);
  } finally {
    db.close();
  }
});

test('глаголы: прошедшее время II спряжения использует вторую основу', () => {
  const db = loadKb();
  try {
    const row = db.prepare("SELECT stem, stem_past, paradigm FROM rita_lemma WHERE lemma = 'говорить'").get();
    const end = db.prepare('SELECT ending FROM rita_ending WHERE paradigm = ? AND gram = ?').get(row.paradigm, 'past_m').ending;
    assert.equal(row.stem_past + end, 'говорил');
  } finally {
    db.close();
  }
});

test('глаголы: неправильные и безличные формы не теряются', () => {
  const db = loadKb();
  try {
    const form = (word, gram) => {
      const row = db.prepare('SELECT stem, paradigm FROM rita_lemma WHERE lemma = ?').get(word);
      const end = db.prepare('SELECT ending FROM rita_ending WHERE paradigm = ? AND gram = ?').get(row.paradigm, gram).ending;
      return spell(row.stem, end);
    };
    assert.equal(form('идти', '3s'), 'идёт');
    assert.equal(form('идти', 'past_m'), 'шёл');
    assert.equal(form('идти', 'imper_pl'), 'идите');
    assert.equal(form('есть', '3p'), 'едят');
    assert.equal(form('быть', 'past_f'), 'была');
    assert.equal(form('светать', '3s'), 'светает');
    assert.equal(form('светать', 'past_n'), 'светало');
    const impers = db.prepare("SELECT gram FROM rita_ending WHERE paradigm = 'verb_impers'").all().map((row) => row.gram);
    assert.deepEqual(impers.sort(), ['3s', 'inf', 'past_n'], 'у безличного только inf, 3s и past_n');
  } finally {
    db.close();
  }
});

test('глаголы: причастия и деепричастия заданы суффиксами', () => {
  const db = loadKb();
  try {
    const rows = db.prepare("SELECT affix, kind, pos_from FROM rita_affix WHERE pos_from = 'VERB'").all();
    const byAffix = new Map(rows.map((row) => [row.affix, row]));
    for (const affix of ['-ущ', '-ющ', '-ащ', '-ящ', '-нн', '-енн', '-т', '-я', '-в']) {
      const row = byAffix.get(affix);
      assert.ok(row, `нет суффикса ${affix}`);
      assert.equal(row.kind, 'suffix', `${affix}: должен быть суффикс`);
    }
  } finally {
    db.close();
  }
});

test('снимок kb.json содержит глаголы (новое подключено к сайту)', () => {
  const snap = JSON.parse(readFileSync(new URL('../../Rita/snapshot/kb.json', import.meta.url), 'utf8'));
  const ids = snap.tables.paradigm.map((row) => row.id);
  for (const id of ['verb1', 'verb2', 'verb_irr', 'verb_impers']) assert.ok(ids.includes(id), `в снимке нет ${id}`);
  const forms = snap.tables.ending.filter((row) => row.paradigm === 'verb1');
  assert.equal(forms.length, 13, 'в снимке у verb1 тринадцать форм');
  assert.equal(forms.find((row) => row.gram === '2s').ending, 'ешь');
  assert.equal(forms.find((row) => row.gram === '3p').ending, 'ют');
  assert.equal(forms.find((row) => row.gram === 'past_f').ending, 'ла');
  assert.ok(snap.tables.lemma.some((row) => row.lemma === 'читать'), 'в снимке нет леммы читать');
  assert.ok(snap.tables.affix.some((row) => row.affix === '-ущ'), 'в снимке нет суффикса -ущ');
});

// ── Закрытые классы слов (07-pronouns-numerals.sql): местоимения, числительные, служебные ────────────
const PRON_CASES = ['nom_sg', 'gen_sg', 'dat_sg', 'acc_sg', 'ins_sg', 'prep_sg'];

test('закрытые классы: личные местоимения склоняются целыми формами', () => {
  const db = loadKb();
  try {
    const endings = (paradigm) => Object.fromEntries(
      db.prepare('SELECT gram, ending FROM rita_ending WHERE paradigm = ?').all(paradigm).map((row) => [row.gram, row.ending]),
    );
    const ya = endings('pron_ya');
    assert.equal(ya.nom_sg, 'я');
    assert.equal(ya.gen_sg, 'меня');
    assert.equal(ya.dat_sg, 'мне');
    assert.equal(ya.acc_sg, 'меня');
    assert.equal(ya.ins_sg, 'мной');
    assert.equal(ya.prep_sg, 'мне');
    assert.equal(endings('pron_on').gen_sg, 'его');
    assert.equal(endings('pron_on').prep_sg, 'нём');
    assert.equal(endings('pron_ona').prep_sg, 'ней');
    assert.equal(endings('pron_my').ins_sg, 'нами');
    assert.equal(endings('pron_oni').gen_sg, 'их');

    const pronouns = ['pron_ya', 'pron_ty', 'pron_on', 'pron_ona', 'pron_ono', 'pron_my', 'pron_vy', 'pron_oni'];
    assert.ok(pronouns.length >= 8, 'нужно не меньше восьми личных парадигм');
    for (const id of pronouns) {
      assert.ok(db.prepare("SELECT 1 FROM rita_paradigm WHERE id = ? AND pos = 'PRON'").get(id), `нет парадигмы ${id}`);
      const grams = new Set(db.prepare('SELECT gram FROM rita_ending WHERE paradigm = ?').all(id).map((row) => row.gram));
      for (const gram of PRON_CASES) assert.ok(grams.has(gram), `${id}: нет формы ${gram}`);
    }
  } finally {
    db.close();
  }
});

test('закрытые классы: леммы местоимений дают верные формы', () => {
  const db = loadKb();
  try {
    const form = (word, gram) => {
      const row = db.prepare('SELECT stem, paradigm FROM rita_lemma WHERE lemma = ?').get(word);
      assert.ok(row, `нет леммы ${word}`);
      const end = db.prepare('SELECT ending FROM rita_ending WHERE paradigm = ? AND gram = ?').get(row.paradigm, gram).ending;
      return spell(row.stem, end);
    };
    assert.equal(form('я', 'gen_sg'), 'меня');
    assert.equal(form('ты', 'ins_sg'), 'тобой');
    assert.equal(form('он', 'dat_sg'), 'ему');
    assert.equal(form('она', 'acc_sg'), 'её');
    assert.equal(form('оно', 'ins_sg'), 'им');
    assert.equal(form('мы', 'gen_sg'), 'нас');
    assert.equal(form('вы', 'prep_sg'), 'вас');
    assert.equal(form('они', 'ins_sg'), 'ими');
    assert.equal(form('этот', 'nom_sg_m'), 'этот');
    assert.equal(form('тот', 'ins_sg_m'), 'тем');
    assert.equal(form('такой', 'nom_sg_f'), 'такая');
    assert.equal(form('весь', 'nom_pl'), 'все');
    assert.equal(form('кто', 'gen_sg'), 'кого');
    assert.equal(form('что', 'ins_sg'), 'чем');
    assert.equal(form('мой', 'gen_sg_m'), 'моего');
    assert.equal(form('наш', 'nom_sg_m'), 'наш');
    const pos = (word) => db.prepare('SELECT pos FROM rita_lemma WHERE lemma = ?').get(word).pos;
    for (const word of ['я', 'ты', 'он', 'она', 'оно', 'мы', 'вы', 'они', 'этот', 'тот', 'такой', 'весь', 'кто', 'что', 'мой', 'твой', 'наш', 'ваш', 'свой']) {
      assert.equal(pos(word), 'PRON', `${word}: должно быть местоимением`);
    }
  } finally {
    db.close();
  }
});

test('закрытые классы: числительные — не меньше двадцати, формы верные', () => {
  const db = loadKb();
  try {
    const nums = db.prepare("SELECT lemma FROM rita_lemma WHERE pos = 'NUM'").all().map((row) => row.lemma);
    assert.ok(nums.length >= 20, `числительных ${nums.length}, нужно ≥ 20`);
    for (const word of ['один', 'два', 'три', 'четыре', 'десять', 'пятнадцать', 'двадцать', 'сорок', 'девяносто', 'сто', 'двести', 'пятьсот', 'тысяча', 'миллион', 'первый', 'третий', 'шестой', 'сотый']) {
      assert.ok(nums.includes(word), `нет числительного ${word}`);
    }
    const form = (word, gram) => {
      const row = db.prepare('SELECT stem, paradigm FROM rita_lemma WHERE lemma = ?').get(word);
      const end = db.prepare('SELECT ending FROM rita_ending WHERE paradigm = ? AND gram = ?').get(row.paradigm, gram).ending;
      return spell(row.stem, end);
    };
    assert.equal(form('два', 'gen_sg'), 'двух');
    assert.equal(form('два', 'nom_sg_f'), 'две');
    assert.equal(form('четыре', 'ins_sg'), 'четырьмя');
    assert.equal(form('пять', 'ins_sg'), 'пятью');
    assert.equal(form('сорок', 'gen_sg'), 'сорока');
    assert.equal(form('двести', 'ins_sg'), 'двумястами');
    assert.equal(form('четыреста', 'ins_sg'), 'четырьмястами');
    assert.equal(form('пятьсот', 'gen_sg'), 'пятисот');
    assert.equal(form('тысяча', 'ins_sg'), 'тысячей');
    assert.equal(form('третий', 'gen_sg_m'), 'третьего');
    assert.equal(form('второй', 'nom_sg_f'), 'вторая');
    assert.equal(form('сотый', 'nom_pl'), 'сотые');
  } finally {
    db.close();
  }
});

test('закрытые классы: числа словами в rita_numword', () => {
  const db = loadKb();
  try {
    const value = (form) => db.prepare('SELECT value FROM rita_numword WHERE form = ?').get(form)?.value;
    assert.equal(value('четыре'), 4);
    assert.equal(value('четырьмя'), 4);
    assert.equal(value('четырёх'), 4);
    assert.equal(value('два'), 2);
    assert.equal(value('двух'), 2);
    assert.equal(value('двумя'), 2);
    assert.equal(value('десять'), 10);
    assert.equal(value('пятнадцать'), 15);
    assert.equal(value('двадцать'), 20);
    assert.equal(value('сто'), 100);
  } finally {
    db.close();
  }
});

test('закрытые классы: наречия, предлоги, союзы, частицы неизменяемы', () => {
  const db = loadKb();
  try {
    const lemma = (word) => db.prepare('SELECT pos, paradigm, stem FROM rita_lemma WHERE lemma = ?').get(word);
    for (const word of ['на', 'с', 'из', 'под', 'над', 'между', 'вокруг', 'вдоль', 'около']) {
      const row = lemma(word);
      assert.ok(row, `нет леммы ${word}`);
      assert.equal(row.pos, 'PREP', `${word}: должен быть предлогом`);
      assert.equal(row.paradigm, 'indecl', `${word}: должен быть неизменяемым`);
    }
    for (const word of ['вверх', 'вниз', 'рядом', 'слева', 'справа', 'насквозь', 'равномерно']) {
      const row = lemma(word);
      assert.ok(row && row.pos === 'ADV' && row.paradigm === 'indecl', `${word}: наречие с paradigm=indecl`);
    }
    for (const word of ['и', 'или', 'плюс', 'а', 'но']) {
      const row = lemma(word);
      assert.ok(row && row.pos === 'CONJ' && row.paradigm === 'indecl', `${word}: союз с paradigm=indecl`);
    }
    for (const word of ['не', 'ни', 'же', 'ли', 'бы']) {
      const row = lemma(word);
      assert.ok(row && row.pos === 'PART' && row.paradigm === 'indecl', `${word}: частица с paradigm=indecl`);
    }
    const counts = Object.fromEntries(
      db.prepare("SELECT pos, COUNT(*) AS n FROM rita_lemma WHERE paradigm = 'indecl' GROUP BY pos").all().map((row) => [row.pos, row.n]),
    );
    for (const pos of ['ADV', 'PREP', 'CONJ', 'PART']) assert.ok(counts[pos] > 0, `нет неизменяемых слов с pos=${pos}`);
    const empty = db.prepare("SELECT ending FROM rita_ending WHERE paradigm = 'indecl'").all();
    assert.equal(empty.length, 12, 'у indecl двенадцать падежных форм');
    assert.ok(empty.every((row) => row.ending === ''), 'у indecl нет окончаний: словоформа равна лемме');
  } finally {
    db.close();
  }
});

test('снимок kb.json содержит закрытые классы (новое подключено к сайту)', () => {
  const snap = JSON.parse(readFileSync(new URL('../../Rita/snapshot/kb.json', import.meta.url), 'utf8'));
  const paradigms = snap.tables.paradigm.map((row) => row.id);
  for (const id of ['pron_ya', 'pron_on', 'pron_oni', 'num_card', 'num_ord']) assert.ok(paradigms.includes(id), `в снимке нет ${id}`);
  const pron = snap.tables.lemma.filter((row) => row.pos === 'PRON').map((row) => row.lemma);
  assert.ok(pron.includes('я') && pron.includes('они'), 'в снимке нет личных местоимений');
  const nums = snap.tables.lemma.filter((row) => row.pos === 'NUM').map((row) => row.lemma);
  assert.ok(nums.length >= 20, 'в снимке мало числительных');
  assert.ok(snap.tables.lemma.some((row) => row.lemma === 'на' && row.pos === 'PREP'), 'в снимке нет предлога на');
  assert.equal(snap.tables.lemma.find((row) => row.lemma === 'два').pos, 'NUM');
  assert.equal(snap.tables.numword.find((row) => row.form === 'четырьмя').value, 4);
  assert.equal(snap.tables.ending.find((row) => row.paradigm === 'pron_ya' && row.gram === 'gen_sg').ending, 'меня');
});

// ── Приставки (08-prefixes.sql) ──────────────────────────────────────────────────────────────────
const PREFIXES = ['про-', 'от-', 'с-', 'рас-', 'вы-', 'на-', 'за-', 'пере-', 'под-', 'до-', 'при-'];

test('приставки: не меньше 35, у всех значение и модель prefixal', () => {
  const db = loadKb();
  try {
    const rows = db.prepare("SELECT affix, kind, meaning, pos_from, pos_to, model, note_ru FROM rita_affix WHERE kind = 'prefix'").all();
    assert.ok(rows.length >= 35, `приставок ${rows.length}, нужно не меньше 35`);
    const byAffix = new Map(rows.map((row) => [row.affix, row]));
    for (const affix of PREFIXES) {
      const row = byAffix.get(affix);
      assert.ok(row, `нет приставки ${affix}`);
      assert.equal(row.kind, 'prefix', `${affix}: должен быть приставкой`);
      assert.ok(row.meaning && row.meaning.trim(), `${affix}: нет значения`);
      assert.equal(row.model, 'prefixal', `${affix}: модель должна быть prefixal`);
      assert.ok(row.pos_from && row.pos_to, `${affix}: не указаны части речи`);
      assert.ok(row.note_ru && row.note_ru.trim(), `${affix}: нет примера в note_ru`);
    }
    for (const row of rows) {
      assert.ok(row.meaning.trim().length <= 60, `${row.affix}: значение длиннее 60 символов`);
      assert.equal(row.model, 'prefixal', `${row.affix}: модель должна быть prefixal`);
    }
  } finally {
    db.close();
  }
});

test('приставки: контрольные значения (про-, от-, с-, на-, за-, рас-, вы-, пере-, под-)', () => {
  const db = loadKb();
  try {
    const meaning = (affix) => db.prepare("SELECT meaning FROM rita_affix WHERE affix = ? AND kind = 'prefix'").get(affix)?.meaning ?? '';
    assert.match(meaning('про-'), /насквозь|до конца|мимо/, 'про-: насквозь, до конца или мимо');
    assert.match(meaning('от-'), /отделение|удаление/, 'от-: отделение, удаление');
    assert.match(meaning('с-'), /соединение|результат/, 'с-: соединение, доведение до результата');
    assert.match(meaning('на-'), /поверхность|накопление/, 'на-: на поверхность, накопление');
    assert.match(meaning('за-'), /начало|предел|закрепление/, 'за-: начало, за пределы, закрепление');
    assert.match(meaning('рас-'), /разделение|увеличение/, 'рас-: разделение, увеличение');
    assert.match(meaning('вы-'), /наружу|извлечение/, 'вы-: наружу, извлечение');
    assert.match(meaning('пере-'), /повтор|через/, 'пере-: повтор, через');
    assert.match(meaning('под-'), /снизу|приближение/, 'под-: снизу, приближение');
  } finally {
    db.close();
  }
});

test('снимок kb.json содержит приставки (новое подключено к сайту)', () => {
  const snap = JSON.parse(readFileSync(new URL('../../Rita/snapshot/kb.json', import.meta.url), 'utf8'));
  const prefixes = snap.tables.affix.filter((row) => row.kind === 'prefix');
  assert.ok(prefixes.length >= 35, `в снимке ${prefixes.length} приставок`);
  for (const affix of ['про-', 'от-', 'с-', 'рас-', 'вы-']) {
    const row = prefixes.find((item) => item.affix === affix);
    assert.ok(row, `в снимке нет приставки ${affix}`);
    assert.equal(row.model, 'prefixal', `${affix}: модель должна быть prefixal`);
  }
});

// ── Суффиксы (09-suffixes.sql) ───────────────────────────────────────────────────────────────────
const SUFFIXES = ['-тель', '-ние', '-ение', '-ание', '-ка', '-чик', '-щик', '-ость', '-от-', '-ин-', '-н-', '-ов-', '-ев-', '-ск-', '-ова-', '-ирова-', '-ист'];

test('суффиксы: не меньше 40, у всех значение, части речи, модель suffixal и пример', () => {
  const db = loadKb();
  try {
    const rows = db.prepare("SELECT affix, kind, meaning, pos_from, pos_to, model, note_ru FROM rita_affix WHERE kind = 'suffix'").all();
    assert.ok(rows.length >= 40, `суффиксов ${rows.length}, нужно не меньше 40`);
    const byAffix = new Map(rows.map((row) => [row.affix, row]));
    for (const affix of SUFFIXES) {
      const row = byAffix.get(affix);
      assert.ok(row, `нет суффикса ${affix}`);
      assert.equal(row.kind, 'suffix', `${affix}: должен быть суффиксом`);
      assert.equal(row.model, 'suffixal', `${affix}: модель должна быть suffixal`);
      assert.ok(row.meaning && row.meaning.trim(), `${affix}: нет значения`);
      assert.ok(row.pos_from && row.pos_to, `${affix}: не указаны части речи`);
      assert.ok(row.note_ru && row.note_ru.trim(), `${affix}: нет примера в note_ru`);
    }
    const POS = new Set(['NOUN', 'ADJ', 'VERB', 'ADV']);
    for (const row of rows.filter((item) => item.model === 'suffixal')) {
      assert.ok(POS.has(row.pos_from), `${row.affix}: неизвестная часть речи ${row.pos_from}`);
      assert.ok(POS.has(row.pos_to), `${row.affix}: неизвестная часть речи ${row.pos_to}`);
      assert.ok(row.meaning.trim().length <= 60, `${row.affix}: значение длиннее 60 символов`);
      assert.ok(row.note_ru.trim().length > 0, `${row.affix}: пустой пример`);
    }
    assert.ok(rows.filter((row) => row.model === 'suffixal').length >= 40, 'словообразовательных суффиксов меньше 40');
  } finally {
    db.close();
  }
});

test('суффиксы: контрольные значения (ние, ость, н-, ин-, тель, чик/щик, ов-)', () => {
  const db = loadKb();
  try {
    const row = (affix) => db.prepare("SELECT meaning, pos_from, pos_to, model FROM rita_affix WHERE affix = ? AND kind = 'suffix'").get(affix);
    const nine = row('-ние');
    assert.equal(nine.pos_from, 'VERB', '-ние: образуется от глагола');
    assert.equal(nine.pos_to, 'NOUN', '-ние: даёт существительное');
    assert.match(nine.meaning, /процесс|результат/, '-ние: процесс или результат');
    assert.equal(row('-ение').pos_from, 'VERB', '-ение: образуется от глагола');
    assert.equal(row('-ение').pos_to, 'NOUN', '-ение: даёт существительное');
    assert.equal(row('-ание').pos_from, 'VERB', '-ание: образуется от глагола');
    assert.equal(row('-ание').pos_to, 'NOUN', '-ание: даёт существительное');

    const ost = row('-ость');
    assert.equal(ost.pos_from, 'ADJ', '-ость: образуется от прилагательного');
    assert.equal(ost.pos_to, 'NOUN', '-ость: даёт существительное');
    assert.match(ost.meaning, /свойств/, '-ость: свойство');

    const en = row('-н-');
    assert.equal(en.pos_from, 'NOUN', '-н-: образуется от существительного');
    assert.equal(en.pos_to, 'ADJ', '-н-: даёт прилагательное');

    const in_ = row('-ин-');
    assert.equal(in_.pos_from, 'ADJ', '-ин-: образуется от прилагательного');
    assert.equal(in_.pos_to, 'NOUN', '-ин-: даёт существительное');
    assert.match(in_.meaning, /мер/, '-ин-: мера признака');

    const tel = row('-тель');
    assert.equal(tel.pos_from, 'VERB', '-тель: образуется от глагола');
    assert.equal(tel.pos_to, 'NOUN', '-тель: даёт существительное');
    assert.match(tel.meaning, /деятель/, '-тель: деятель');

    for (const affix of ['-чик', '-щик']) {
      assert.equal(row(affix).pos_from, 'VERB', `${affix}: образуется от глагола`);
      assert.equal(row(affix).pos_to, 'NOUN', `${affix}: даёт существительное`);
    }
    for (const affix of ['-ов-', '-ев-', '-ск-']) {
      assert.equal(row(affix).pos_from, 'NOUN', `${affix}: образуется от существительного`);
      assert.equal(row(affix).pos_to, 'ADJ', `${affix}: даёт прилагательное`);
    }
    for (const affix of ['-ова-', '-ева-', '-ирова-']) {
      assert.equal(row(affix).pos_from, 'NOUN', `${affix}: образуется от существительного`);
      assert.equal(row(affix).pos_to, 'VERB', `${affix}: даёт глагол`);
    }
    assert.equal(row('-ка').pos_to, 'NOUN', '-ка: даёт существительное');
  } finally {
    db.close();
  }
});

test('снимок kb.json содержит суффиксы (новое подключено к сайту)', () => {
  const snap = JSON.parse(readFileSync(new URL('../../Rita/snapshot/kb.json', import.meta.url), 'utf8'));
  const suffixes = snap.tables.affix.filter((row) => row.kind === 'suffix');
  assert.ok(suffixes.length >= 40, `в снимке ${suffixes.length} суффиксов`);
  const nine = suffixes.find((row) => row.affix === '-ние');
  assert.ok(nine, 'в снимке нет суффикса -ние');
  assert.equal(nine.pos_from, 'VERB', '-ние в снимке: образуется от глагола');
  assert.equal(nine.pos_to, 'NOUN', '-ние в снимке: даёт существительное');
  assert.equal(nine.model, 'suffixal', '-ние в снимке: модель suffixal');
  for (const affix of ['-тель', '-ость', '-ин-', '-чик', '-щик']) {
    const row = suffixes.find((item) => item.affix === affix);
    assert.ok(row, `в снимке нет суффикса ${affix}`);
    assert.equal(row.model, 'suffixal', `${affix} в снимке: модель suffixal`);
  }
});

// ── Корни (11-roots.sql) ─────────────────────────────────────────────────────────────────────────
const ENGINEERING_ROOTS = [
  'сверл-', 'креп-', 'реж-', 'рез-', 'верт-', 'вращ-', 'точ-', 'фрез-', 'шлиф-', 'гиб-', 'гну-', 'свар-',
  'лист-', 'труб-', 'стен-', 'болт-', 'винт-', 'гайк-', 'шайб-', 'подшип-', 'вал-', 'зуб-', 'кол-', 'редук-',
  'мотор-', 'двига-', 'отв-', 'отверс-', 'флан-', 'рам-', 'нож-', 'пол-', 'крыш-', 'двер-', 'стол-', 'ящик-',
];
const LANGUAGE_ROOTS = [
  'чит-', 'чт-', 'пис-', 'говор-', 'дел-', 'ход-', 'ходж-', 'вес-', 'мер-', 'длин-', 'выс-', 'толст-',
  'шир-', 'глуб-', 'круг-', 'прям-',
];

test('корни: не меньше 100, у каждого значение и примеры', () => {
  const db = loadKb();
  try {
    const rows = db.prepare('SELECT root, meaning, note_ru FROM rita_root').all();
    assert.ok(rows.length >= 100, `корней ${rows.length}, нужно не меньше 100`);
    const byRoot = new Map(rows.map((row) => [row.root, row]));
    for (const root of [...ENGINEERING_ROOTS, ...LANGUAGE_ROOTS]) {
      assert.ok(byRoot.has(root), `нет корня ${root}`);
    }
    for (const row of rows) {
      assert.match(row.root, /^[а-яё]+-$/u, `${row.root}: корень записан строчными буквами с дефисом`);
      assert.ok(row.meaning && row.meaning.trim(), `${row.root}: не заполнено значение`);
      assert.ok(row.meaning.trim().length <= 60, `${row.root}: значение длиннее 60 символов`);
      assert.ok(row.note_ru && row.note_ru.trim(), `${row.root}: нет примеров слов`);
    }
  } finally {
    db.close();
  }
});

test('корни: значения контрольных гнёзд совпадают с ручным разбором', () => {
  const db = loadKb();
  try {
    const meaning = (root) => db.prepare('SELECT meaning FROM rita_root WHERE root = ?').get(root)?.meaning ?? '';
    const note = (root) => db.prepare('SELECT note_ru FROM rita_root WHERE root = ?').get(root)?.note_ru ?? '';
    assert.match(meaning('сверл-'), /сверл/, 'сверл-: сверление');
    assert.match(note('сверл-'), /сверлить/i, 'сверл-: пример «сверлить»');
    assert.match(meaning('креп-'), /крепл/, 'креп-: крепление');
    assert.match(note('креп-'), /крепление/i, 'креп-: пример «крепление»');
    assert.match(meaning('реж-'), /резан/, 'реж-: резание');
    assert.match(note('реж-'), /резать/i, 'реж-: пример «резать»');
    assert.match(meaning('верт-'), /вращ|вертикал/, 'верт-: вращение или вертикальный');
    assert.match(note('верт-'), /вертеть|вертикальный/i, 'верт-: примеры вертеть или вертикальный');
    assert.match(meaning('чит-'), /чит/, 'чит-: читать');
    assert.match(note('чит-'), /читать/i, 'чит-: пример «читать»');
    assert.match(meaning('дел-'), /дел/, 'дел-: делать, дело');
    assert.match(note('дел-'), /делать/i, 'дел-: пример «делать»');
    assert.match(meaning('длин-'), /длин/, 'длин-: длина');
    assert.match(note('длин-'), /длина/i, 'длин-: пример «длина»');
    assert.match(meaning('толст-'), /толщ/, 'толст-: толщина');
    assert.match(note('толст-'), /толщина/i, 'толст-: пример «толщина»');
  } finally {
    db.close();
  }
});

test('снимок kb.json содержит корни (новое подключено к сайту)', () => {
  const snap = JSON.parse(readFileSync(new URL('../../Rita/snapshot/kb.json', import.meta.url), 'utf8'));
  const roots = snap.tables.root;
  assert.ok(roots.length >= 100, `в снимке ${roots.length} корней`);
  for (const root of ['сверл-', 'креп-', 'реж-', 'верт-', 'чит-', 'дел-', 'длин-', 'толст-']) {
    assert.ok(roots.some((row) => row.root === root), `в снимке нет корня ${root}`);
  }
  assert.match(roots.find((row) => row.root === 'толст-').meaning, /толщ/, 'толст- в снимке: толщина');
});

// ── Способы словообразования и гнёзда (12-wf-models.sql) ─────────────────────────────────────────
const WF_MODELS = ['suffixal', 'prefixal', 'prefixal-suffixal', 'compound', 'fusion', 'substantivation', 'zero', 'abbrev'];

test('словообразование: не меньше семи способов, у каждого правило на русском', () => {
  const db = loadKb();
  try {
    const rows = db.prepare('SELECT id, title_ru, rule_ru FROM rita_wf_model').all();
    assert.ok(rows.length >= 7, `способов ${rows.length}, нужно не меньше 7`);
    const ids = new Set(rows.map((row) => row.id));
    for (const id of WF_MODELS) assert.ok(ids.has(id), `нет способа ${id}`);
    for (const row of rows) {
      assert.ok(row.title_ru && row.title_ru.trim(), `${row.id}: нет названия`);
      assert.ok(row.rule_ru && row.rule_ru.trim(), `${row.id}: нет правила`);
      assert.ok(row.rule_ru.trim().length >= 20, `${row.id}: правило слишком короткое`);
    }
  } finally {
    db.close();
  }
});

test('словообразование: не меньше пятидесяти связей, каждая ссылается на существующую модель', () => {
  const db = loadKb();
  try {
    const rows = db.prepare('SELECT derived, base, affix, model FROM rita_deriv').all();
    assert.ok(rows.length >= 50, `связей ${rows.length}, нужно не меньше 50`);
    const models = new Set(db.prepare('SELECT id FROM rita_wf_model').all().map((row) => row.id));
    for (const row of rows) {
      assert.ok(models.has(row.model), `${row.derived} ← ${row.base}: неизвестная модель ${row.model}`);
      assert.ok(row.derived && row.derived.trim(), 'пустое производное');
      assert.ok(row.base && row.base.trim(), `${row.derived}: пустая производящая основа`);
      if (row.derived !== row.base) continue;
      assert.equal(row.model, 'substantivation', `${row.derived}: совпадение с основой допустимо только при субстантивации`);
    }
  } finally {
    db.close();
  }
});

test('словообразование: контрольные связи и их модели', () => {
  const db = loadKb();
  try {
    const link = (derived, base) => db.prepare('SELECT affix, model FROM rita_deriv WHERE derived = ? AND base = ?').get(derived, base);
    const expected = [
      ['сверлить', 'сверло', 'suffixal'],
      ['сверление', 'сверлить', 'suffixal'],
      ['рассверлить', 'сверлить', 'prefixal'],
      ['высверлить', 'сверлить', 'prefixal'],
      ['отсверлить', 'сверлить', 'prefixal'],
      ['прочитать', 'читать', 'prefixal'],
      ['читатель', 'читать', 'suffixal'],
      ['чтение', 'читать', 'suffixal'],
      ['толщина', 'толстый', 'suffixal'],
      ['высота', 'высокий', 'suffixal'],
      ['ширина', 'широкий', 'suffixal'],
      ['глубина', 'глубокий', 'suffixal'],
      ['железный', 'железо', 'suffixal'],
      ['стальной', 'сталь', 'suffixal'],
      ['согнуть', 'гнуть', 'prefixal'],
      ['гибка', 'гнуть', 'suffixal'],
      ['сварка', 'варить', 'prefixal-suffixal'],
      ['вращение', 'вращать', 'suffixal'],
      ['повернуть', 'вращать', 'prefixal'],
      ['крепление', 'крепить', 'suffixal'],
      ['крепёж', 'крепить', 'suffixal'],
      ['закрепить', 'крепить', 'prefixal'],
      ['крепёжный', 'крепить', 'suffixal'],
      ['сделать', 'делать', 'prefixal'],
      ['переделать', 'делать', 'prefixal'],
      ['переход', 'переходить', 'zero'],
      ['пароход', 'пар', 'compound'],
      ['быстрорастворимый', 'быстро', 'fusion'],
      ['рабочий', 'рабочий', 'substantivation'],
      ['САПР', 'система автоматизированного проектирования', 'abbrev'],
    ];
    for (const [derived, base, model] of expected) {
      const row = link(derived, base);
      assert.ok(row, `нет связи ${derived} ← ${base}`);
      assert.equal(row.model, model, `${derived} ← ${base}: модель должна быть ${model}`);
    }
    assert.equal(link('сверление', 'сверлить').affix, '-ение');
    assert.equal(link('прочитать', 'читать').affix, 'про-');
    assert.equal(link('толщина', 'толстый').affix, '-ин-');
    assert.equal(link('рассверлить', 'сверлить').affix, 'рас-');
  } finally {
    db.close();
  }
});

test('словообразование: аффикс связи соответствует способу и есть в таблице аффиксов', () => {
  const db = loadKb();
  try {
    const affixes = new Set(db.prepare('SELECT affix FROM rita_affix').all().map((row) => row.affix));
    const rows = db.prepare('SELECT derived, base, affix, model FROM rita_deriv').all();
    for (const row of rows) {
      if (row.model === 'suffixal' || row.model === 'prefixal') {
        assert.ok(row.affix && row.affix.trim(), `${row.derived} ← ${row.base}: у способа ${row.model} должен быть аффикс`);
        assert.ok(affixes.has(row.affix), `${row.derived} ← ${row.base}: аффикса ${row.affix} нет в rita_affix`);
        const affixModel = db.prepare('SELECT model FROM rita_affix WHERE affix = ?').get(row.affix)?.model;
        assert.equal(affixModel, row.model, `${row.affix}: модель аффикса не совпадает со связью`);
        continue;
      }
      if (row.model === 'prefixal-suffixal') {
        assert.ok(row.affix.includes('+'), `${row.derived}: у приставочно-суффиксальной связи обе части в affix`);
        continue;
      }
      assert.equal(row.affix, '', `${row.derived}: у способа ${row.model} отдельного аффикса нет`);
    }
  } finally {
    db.close();
  }
});

test('словообразование: гнездо сверления читается по цепочке сверло → сверлить → сверление → рассверлить', () => {
  const db = loadKb();
  try {
    const baseOf = (word) => db.prepare('SELECT base FROM rita_deriv WHERE derived = ? ORDER BY base LIMIT 1').get(word)?.base;
    assert.equal(baseOf('сверлить'), 'сверло');
    assert.equal(baseOf('сверление'), 'сверлить');
    assert.equal(baseOf('рассверлить'), 'сверлить');
    const nest = db.prepare("SELECT derived FROM rita_deriv WHERE base = 'сверлить' ORDER BY derived").all().map((row) => row.derived);
    for (const word of ['сверление', 'рассверлить', 'высверлить', 'отсверлить']) assert.ok(nest.includes(word), `в гнезде сверлить нет ${word}`);
  } finally {
    db.close();
  }
});

test('снимок kb.json содержит словообразование (новое подключено к сайту)', () => {
  const snap = JSON.parse(readFileSync(new URL('../../Rita/snapshot/kb.json', import.meta.url), 'utf8'));
  const models = snap.tables.wf_model;
  assert.ok(Array.isArray(models) && models.length >= 7, `в снимке ${models?.length ?? 0} способов`);
  for (const id of WF_MODELS) assert.ok(models.some((row) => row.id === id), `в снимке нет способа ${id}`);
  const deriv = snap.tables.deriv;
  assert.ok(Array.isArray(deriv) && deriv.length >= 50, `в снимке ${deriv?.length ?? 0} связей`);
  assert.ok(deriv.some((row) => row.derived === 'сверление' && row.base === 'сверлить' && row.model === 'suffixal'), 'в снимке нет связи сверление ← сверлить');
  assert.ok(deriv.some((row) => row.derived === 'прочитать' && row.base === 'читать' && row.model === 'prefixal'), 'в снимке нет связи прочитать ← читать');
});

// ── Общий словарь лемм (13-lexicon.sql) ─────────────────────────────────────────────────────────
const LEXICON_MIN = { NOUN: 300, VERB: 250, ADJ: 200, ADV: 100 };

function lexiconBase(row) {
  if (row.stem) return row.stem;
  const l = row.lemma;
  const p = row.paradigm;
  if (p === 'noun_m') return l;
  if (p === 'noun_m_soft') return l.replace(/ь$/, '');
  if (p === 'noun_f') return l.replace(/а$/, '');
  if (p === 'noun_f_soft') return l.replace(/[яь]$/, '');
  if (p === 'noun_n') return l.replace(/о$/, '');
  if (p === 'noun_n_mixed') return l.replace(/я$/, '');
  if (p === 'adj_full' || p === 'adj_mixed' || p === 'adj_full_soft' || p === 'adj_possess') return l.replace(/(ый|ий|ой)$/, '');
  if (p === 'verb1') return l.replace(/ся$/, '').replace(/ть$/, '');
  if (p === 'verb2') return l.replace(/ся$/, '').replace(/ить$/, '');
  return '';
}

test('словарь: не меньше 800 лемм, у каждой часть речи и существующая парадигма', () => {
  const db = loadKb();
  try {
    const total = db.prepare('SELECT COUNT(*) AS n FROM rita_lemma').get().n;
    assert.ok(total >= 800, `лемм ${total}, нужно не меньше 800`);
    const counts = Object.fromEntries(
      db.prepare('SELECT pos, COUNT(*) AS n FROM rita_lemma GROUP BY pos').all().map((row) => [row.pos, row.n]),
    );
    for (const [pos, min] of Object.entries(LEXICON_MIN)) {
      assert.ok((counts[pos] ?? 0) >= min, `${pos}: ${counts[pos] ?? 0}, нужно не меньше ${min}`);
    }

    const bad = db.prepare(`SELECT l.lemma, l.pos, l.paradigm FROM rita_lemma l
      LEFT JOIN rita_paradigm p ON p.id = l.paradigm
      WHERE l.pos IS NULL OR l.pos = '' OR l.paradigm IS NULL OR l.paradigm = '' OR p.id IS NULL`).all();
    assert.equal(bad.length, 0, `леммы без части речи или с неизвестной парадигмой: ${bad.map((r) => r.lemma).join(', ')}`);

    const badNoun = db.prepare(`SELECT lemma FROM rita_lemma
      WHERE pos = 'NOUN' AND (gender NOT IN ('m','f','n') OR anim NOT IN (0,1))`).all();
    assert.equal(badNoun.length, 0, `существительные без рода или одушевлённости: ${badNoun.map((r) => r.lemma).join(', ')}`);

    const badVerb = db.prepare(`SELECT lemma FROM rita_lemma
      WHERE pos = 'VERB' AND aspect NOT IN ('perf','imperf')`).all();
    assert.equal(badVerb.length, 0, `глаголы без вида: ${badVerb.map((r) => r.lemma).join(', ')}`);
    const verbsWithTrans = db.prepare("SELECT COUNT(*) AS n FROM rita_lemma WHERE pos = 'VERB' AND trans IN (0,1)").get().n;
    assert.ok(verbsWithTrans >= 250, `глаголов с переходностью ${verbsWithTrans}, нужно не меньше 250`);

    const badAdj = db.prepare("SELECT lemma FROM rita_lemma WHERE pos = 'ADJ' AND paradigm NOT LIKE 'adj_%'").all();
    assert.equal(badAdj.length, 0, `прилагательные не по адъективной парадигме: ${badAdj.map((r) => r.lemma).join(', ')}`);

    const badAdv = db.prepare("SELECT lemma FROM rita_lemma WHERE pos = 'ADV' AND paradigm != 'indecl'").all();
    assert.equal(badAdv.length, 0, `наречия должны быть неизменяемыми: ${badAdv.map((r) => r.lemma).join(', ')}`);
  } finally {
    db.close();
  }
});

test('словарь: контрольные значения словаря', () => {
  const db = loadKb();
  try {
    const row = (word) => db.prepare('SELECT lemma, pos, paradigm, gender, anim, aspect, trans FROM rita_lemma WHERE lemma = ?').get(word);
    const ст = row('стол');
    assert.deepEqual([ст.pos, ст.paradigm, ст.gender, ст.anim], ['NOUN', 'noun_m', 'm', 0]);
    const полка = row('полка');
    assert.deepEqual([полка.pos, полка.paradigm, полка.gender], ['NOUN', 'noun_f', 'f']);
    const читать = row('читать');
    assert.deepEqual([читать.pos, читать.paradigm, читать.aspect, читать.trans], ['VERB', 'verb1', 'imperf', 1]);
    const сделать = row('сделать');
    assert.deepEqual([сделать.pos, сделать.paradigm, сделать.aspect], ['VERB', 'verb1', 'perf']);
    const большой = row('большой');
    assert.deepEqual([большой.pos, большой.paradigm], ['ADJ', 'adj_full']);
    const вверх = row('вверх');
    assert.deepEqual([вверх.pos, вверх.paradigm], ['ADV', 'indecl']);
  } finally {
    db.close();
  }
});

test('словарь: новые слова склоняются и спрягаются по своим парадигмам', () => {
  const db = loadKb();
  try {
    const form = (word, gram) => {
      const row = db.prepare('SELECT * FROM rita_lemma WHERE lemma = ?').get(word);
      assert.ok(row, `нет леммы ${word}`);
      const end = db.prepare('SELECT ending FROM rita_ending WHERE paradigm = ? AND gram = ?').get(row.paradigm, gram).ending;
      return spell(lexiconBase(row), end);
    };
    assert.equal(form('река', 'nom_pl'), 'реки');
    assert.equal(form('река', 'gen_pl'), 'рек');
    assert.equal(form('металл', 'nom_pl'), 'металлы');
    assert.equal(form('металл', 'gen_pl'), 'металлов');
    assert.equal(form('место', 'nom_pl'), 'места');
    assert.equal(form('слово', 'gen_sg'), 'слова');
    assert.equal(form('старый', 'nom_sg_f'), 'старая');
    assert.equal(form('старый', 'gen_sg_m'), 'старого');
    assert.equal(form('длинный', 'ins_pl'), 'длинными');
    assert.equal(form('высокий', 'nom_sg_f'), 'высокая');
    assert.equal(form('высокий', 'gen_sg_m'), 'высокого');
    assert.equal(form('большой', 'gen_sg_m'), 'большого');
    assert.equal(form('делать', 'inf'), 'делать');
    assert.equal(form('делать', '2s'), 'делаешь');
    assert.equal(form('делать', '3p'), 'делают');
    assert.equal(form('делать', 'past_pl'), 'делали');
  } finally {
    db.close();
  }
});

test('снимок kb.json содержит общий словарь (новое подключено к сайту)', () => {
  const snap = JSON.parse(readFileSync(new URL('../../Rita/snapshot/kb.json', import.meta.url), 'utf8'));
  const lemmas = snap.tables.lemma;
  assert.ok(Array.isArray(lemmas) && lemmas.length >= 800, `в снимке ${lemmas?.length ?? 0} лемм`);
  const byLemma = new Map(lemmas.map((row) => [row.lemma, row]));
  for (const word of ['стол', 'полка', 'читать', 'сделать', 'большой', 'вверх', 'делать', 'старый', 'река']) {
    assert.ok(byLemma.has(word), `в снимке нет леммы ${word}`);
  }
  assert.deepEqual([byLemma.get('стол').pos, byLemma.get('стол').paradigm], ['NOUN', 'noun_m']);
  assert.deepEqual([byLemma.get('читать').pos, byLemma.get('читать').paradigm], ['VERB', 'verb1']);
  assert.deepEqual([byLemma.get('большой').pos, byLemma.get('большой').paradigm], ['ADJ', 'adj_full']);
  assert.deepEqual([byLemma.get('вверх').pos, byLemma.get('вверх').paradigm], ['ADV', 'indecl']);
  const pids = new Set(snap.tables.paradigm.map((row) => row.id));
  const missing = lemmas.filter((row) => !pids.has(row.paradigm)).map((row) => row.lemma);
  assert.equal(missing.length, 0, `в снимке леммы с неизвестной парадигмой: ${missing.join(', ')}`);
  assert.ok(lemmas.filter((row) => row.pos === 'NOUN').length >= 300, 'в снимке мало существительных');
  assert.ok(lemmas.filter((row) => row.pos === 'VERB').length >= 250, 'в снимке мало глаголов');
});

// ── Инженерный словарь (14-engineering-lexicon.sql): детали, операции, параметры, материалы, изделия ─
const ENGINEERING_GROUP_MIN = { деталь: 120, операция: 90, параметр: 60, материал: 40, изделие: 40 };

function engineeringGroup(row) {
  return row.note_ru?.match(/^Инженерный словарь: ([а-яё]+)/u)?.[1];
}

test('инженерный словарь: не меньше 350 лемм, все группы и существующие парадигмы', () => {
  const db = loadKb();
  try {
    const rows = db.prepare(
      "SELECT lemma, pos, paradigm, gender, anim, aspect, trans, note_ru FROM rita_lemma WHERE note_ru LIKE 'Инженерный словарь:%'",
    ).all();
    assert.ok(rows.length >= 350, `инженерных лемм ${rows.length}, нужно не меньше 350`);

    const counts = {};
    for (const row of rows) {
      const group = engineeringGroup(row);
      assert.ok(group, `${row.lemma}: не разобрана группа инженерного словаря`);
      counts[group] = (counts[group] ?? 0) + 1;
    }
    for (const [group, min] of Object.entries(ENGINEERING_GROUP_MIN)) {
      assert.ok((counts[group] ?? 0) >= min, `${group}: ${counts[group] ?? 0}, нужно не меньше ${min}`);
    }
    assert.deepEqual(Object.keys(counts).sort(), Object.keys(ENGINEERING_GROUP_MIN).sort(), 'лишние или пропущенные группы словаря');

    const paradigms = new Set(db.prepare('SELECT id FROM rita_paradigm').all().map((row) => row.id));
    for (const row of rows) assert.ok(paradigms.has(row.paradigm), `${row.lemma}: неизвестная парадигма ${row.paradigm}`);

    for (const row of rows.filter((item) => item.pos === 'NOUN')) {
      assert.ok(['m', 'f', 'n'].includes(row.gender), `${row.lemma}: нет рода`);
      assert.ok([0, 1].includes(row.anim), `${row.lemma}: нет одушевлённости`);
    }
    for (const row of rows.filter((item) => item.pos === 'VERB')) {
      assert.ok(['perf', 'imperf'].includes(row.aspect), `${row.lemma}: нет вида`);
      assert.ok([0, 1].includes(row.trans), `${row.lemma}: нет переходности`);
    }
  } finally {
    db.close();
  }
});

test('инженерный словарь: контрольные леммы и формы', () => {
  const db = loadKb();
  try {
    const lemma = (word) => db.prepare('SELECT lemma, pos, paradigm, gender, anim, aspect, trans, stem FROM rita_lemma WHERE lemma = ?').get(word);
    const form = (word, gram) => {
      const row = lemma(word);
      assert.ok(row, `нет леммы ${word}`);
      const end = db.prepare('SELECT ending FROM rita_ending WHERE paradigm = ? AND gram = ?').get(row.paradigm, gram).ending;
      return spell(row.stem, end);
    };

    const сверлить = lemma('сверлить');
    assert.deepEqual([сверлить.pos, сверлить.paradigm, сверлить.aspect, сверлить.trans], ['VERB', 'verb2', 'imperf', 1]);
    assert.equal(form('сверлить', 'inf'), 'сверлить');
    assert.equal(form('сверлить', '1p'), 'сверлим');

    const сверление = lemma('сверление');
    assert.deepEqual([сверление.pos, сверление.paradigm, сверление.gender], ['NOUN', 'noun_n', 'n']);

    const полка = lemma('полка');
    assert.deepEqual([полка.pos, полка.paradigm, полка.gender], ['NOUN', 'noun_f', 'f']);
    assert.equal(form('полка', 'ins_pl'), 'полками');

    const фланец = lemma('фланец');
    assert.deepEqual([фланец.pos, фланец.paradigm, фланец.gender], ['NOUN', 'noun_m_soft', 'm']);

    const сталь = lemma('сталь');   // третье склонение: стали, сталью (81-brain-language.sql)
    assert.deepEqual([сталь.pos, сталь.paradigm, сталь.gender], ['NOUN', 'noun_f3', 'f']);

    const толщина = lemma('толщина');
    assert.deepEqual([толщина.pos, толщина.paradigm, толщина.gender], ['NOUN', 'noun_f', 'f']);
  } finally {
    db.close();
  }
});

test('снимок kb.json содержит инженерный словарь (новое подключено к сайту)', () => {
  const snap = JSON.parse(readFileSync(new URL('../../Rita/snapshot/kb.json', import.meta.url), 'utf8'));
  const lemmas = snap.tables.lemma;
  const engineering = lemmas.filter((row) => typeof row.note_ru === 'string' && row.note_ru.startsWith('Инженерный словарь:'));
  assert.ok(engineering.length >= 350, `в снимке ${engineering.length} инженерных лемм`);
  const pids = new Set(snap.tables.paradigm.map((row) => row.id));
  const missing = engineering.filter((row) => !pids.has(row.paradigm)).map((row) => row.lemma);
  assert.equal(missing.length, 0, `в снимке инженерные леммы с неизвестной парадигмой: ${missing.join(', ')}`);
  const byLemma = new Map(lemmas.map((row) => [row.lemma, row]));
  assert.deepEqual([byLemma.get('сверлить').pos, byLemma.get('сверлить').paradigm], ['VERB', 'verb2']);
  assert.equal(byLemma.get('сверление').paradigm, 'noun_n');
  assert.equal(byLemma.get('фланец').paradigm, 'noun_m_soft');
  assert.equal(byLemma.get('толщина').paradigm, 'noun_f');
  assert.equal(byLemma.get('сталь').paradigm, 'noun_f3');
});

// ── Семантические роли (15-semantic-roles.sql): роли и подсказки понятий ────────────────────────
const ROLES = ['action', 'object', 'param', 'value', 'modifier', 'location', 'direction', 'tool', 'material', 'condition', 'goal'];

/** Роль понятия: точное совпадение сильнее категории-префикса, из категорий берётся самая длинная. */
function roleOf(db, concept) {
  const rows = db.prepare('SELECT concept, role FROM rita_role_hint WHERE ? LIKE concept || \'%\'').all(concept);
  rows.sort((a, b) => b.concept.length - a.concept.length);
  return rows[0]?.role;
}

test('роли: не меньше десяти, у каждой русское название', () => {
  const db = loadKb();
  try {
    const rows = db.prepare('SELECT code, title_ru FROM rita_role').all();
    assert.ok(rows.length >= 10, `ролей ${rows.length}, нужно не меньше 10`);
    const byCode = new Map(rows.map((row) => [row.code, row.title_ru]));
    for (const code of ROLES) {
      assert.ok(byCode.has(code), `нет роли ${code}`);
      assert.ok(byCode.get(code).trim().length > 0, `${code}: пустое название`);
    }
    assert.equal(byCode.get('action'), 'действие');
    assert.equal(byCode.get('object'), 'объект');
    assert.equal(byCode.get('goal'), 'цель');
  } finally {
    db.close();
  }
});

test('подсказки ролей: категории понятий и конкретные примеры ведут к своим ролям', () => {
  const db = loadKb();
  try {
    const hints = db.prepare('SELECT concept, role, w FROM rita_role_hint').all();
    assert.ok(hints.length >= 10, `подсказок ${hints.length}, нужно не меньше 10`);
    const roles = new Set(db.prepare('SELECT code FROM rita_role').all().map((row) => row.code));
    for (const row of hints) {
      assert.ok(roles.has(row.role), `${row.concept}: роль ${row.role} не объявлена`);
      assert.equal(row.w, 1, `${row.concept}: вес по умолчанию 1`);
    }
    const expected = [
      ['cmd:box', 'action'],
      ['cmd:move', 'action'],
      ['part:стол', 'object'],
      ['part:вал', 'object'],
      ['cue:diam', 'param'],
      ['cnt:count', 'value'],
      ['shape:round', 'modifier'],
      ['flag:through', 'modifier'],
      ['dir:top', 'direction'],
      ['lay:row', 'direction'],
      ['plane:xy', 'location'],
      ['prep:on', 'location'],
      ['mat:steel', 'material'],
      ['intent:design', 'goal'],
    ];
    for (const [concept, role] of expected) {
      assert.equal(roleOf(db, concept), role, `${concept}: ожидалась роль ${role}`);
    }
    const required = {
      'cmd:': 'action', 'part:': 'object', 'cue:': 'param', 'dir:': 'direction', 'mat:': 'material', 'prep:': 'location',
    };
    for (const [prefix, role] of Object.entries(required)) {
      assert.equal(roleOf(db, prefix), role, `категория ${prefix}: ожидалась роль ${role}`);
      assert.equal(roleOf(db, `${prefix}незнакомое`), role, `${prefix}: роль по префиксу для нового понятия`);
    }
    assert.equal(roleOf(db, 'noise'), undefined, 'noise роль не получает');
  } finally {
    db.close();
  }
});

test('снимок kb.json содержит роли и подсказки (новое подключено к сайту)', () => {
  const snap = JSON.parse(readFileSync(new URL('../../Rita/snapshot/kb.json', import.meta.url), 'utf8'));
  const codes = snap.tables.role.map((row) => row.code);
  assert.ok(codes.length >= 10, `в снимке ${codes.length} ролей`);
  for (const code of ROLES) assert.ok(codes.includes(code), `в снимке нет роли ${code}`);
  assert.equal(snap.tables.role.find((row) => row.code === 'action').title_ru, 'действие');
  const hint = (concept) => snap.tables.role_hint.find((row) => row.concept === concept)?.role;
  assert.equal(hint('cmd:box'), 'action');
  assert.equal(hint('part:стол'), 'object');
  assert.equal(hint('cue:diam'), 'param');
  assert.equal(hint('dir:top'), 'direction');
  assert.equal(hint('mat:steel'), 'material');
  assert.equal(hint('prep:on'), 'location');
});

// ── Структуры смысла (16-patterns-frames.sql): конструкции предложений и фреймы команд ─────────────
const PATTERNS = ['imper_create', 'imper_modify', 'ellipsis', 'question_spec', 'question_how'];

test('структуры смысла: конструкции предложений задают порядок ролей с примером', () => {
  const db = loadKb();
  try {
    const rows = db.prepare('SELECT id, title_ru, seq, note_ru FROM rita_pattern').all();
    assert.ok(rows.length >= 4, `конструкций ${rows.length}, нужно не меньше 4`);
    const ids = new Set(rows.map((row) => row.id));
    for (const id of PATTERNS) assert.ok(ids.has(id), `нет конструкции ${id}`);

    const roles = new Set(db.prepare('SELECT code FROM rita_role').all().map((row) => row.code));
    for (const row of rows) {
      assert.ok(row.title_ru && row.title_ru.trim(), `${row.id}: нет названия`);
      assert.ok(row.note_ru && row.note_ru.trim(), `${row.id}: нет примера в note_ru`);
      assert.match(row.note_ru, /Пример:/, `${row.id}: в note_ru нужен пример употребления`);
      const seq = row.seq.split(',').map((role) => role.trim()).filter(Boolean);
      assert.ok(seq.length >= 2, `${row.id}: порядок ролей слишком короткий`);
      for (const role of seq) assert.ok(roles.has(role), `${row.id}: роль ${role} не объявлена в rita_role`);
    }

    const seq = (id) => rows.find((row) => row.id === id).seq;
    assert.equal(seq('imper_create'), 'action,object,param,modifier');
    assert.equal(seq('imper_modify'), 'action,object,param');
    assert.equal(seq('ellipsis'), 'object,param');
    assert.equal(seq('question_spec'), 'param,object');
    assert.equal(seq('question_how'), 'action,object');
  } finally {
    db.close();
  }
});

test('структуры смысла: фреймы покрывают не меньше пятнадцати команд, слоты и роли существуют', () => {
  const db = loadKb();
  try {
    const commands = new Set(db.prepare('SELECT name FROM rita_command').all().map((row) => row.name));
    const roles = new Set(db.prepare('SELECT code FROM rita_role').all().map((row) => row.code));
    const slots = new Set(
      db.prepare('SELECT command, slot FROM rita_slot').all().map((row) => `${row.command}\u0000${row.slot}`),
    );
    const rows = db.prepare('SELECT command, role, slot, w FROM rita_frame').all();
    assert.ok(rows.length > 0, 'фреймы пусты');

    const framed = new Set(rows.map((row) => row.command));
    assert.ok(framed.size >= 15, `фреймы покрывают ${framed.size} команд, нужно не меньше 15`);
    for (const command of framed) assert.ok(commands.has(command), `фрейм для неизвестной команды ${command}`);

    for (const row of rows) {
      assert.ok(commands.has(row.command), `${row.command}: команды нет в rita_command`);
      assert.ok(roles.has(row.role), `${row.command}: роль ${row.role} не объявлена в rita_role`);
      assert.ok(
        slots.has(`${row.command}\u0000${row.slot}`),
        `${row.command}: слота ${row.slot} нет в rita_slot`,
      );
      assert.ok(row.w > 0, `${row.command}/${row.role}→${row.slot}: вес должен быть больше нуля`);
    }
  } finally {
    db.close();
  }
});

test('структуры смысла: контрольные соответствия роль → слот', () => {
  const db = loadKb();
  try {
    const frame = (command) => db.prepare('SELECT role, slot FROM rita_frame WHERE command = ?').all(command);
    const has = (command, role, slot) => frame(command).some((row) => row.role === role && row.slot === slot);
    assert.ok(has('box', 'object', 'name'), 'box: object → name');
    assert.ok(has('box', 'param', 'size'), 'box: param → size');
    assert.ok(has('box', 'param', 'at'), 'box: param → at');
    assert.ok(has('cylinder', 'object', 'name'), 'cylinder: object → name');
    assert.ok(has('cylinder', 'param', 'd'), 'cylinder: param → d');
    assert.ok(has('cylinder', 'param', 'h'), 'cylinder: param → h');
    assert.ok(has('cylinder', 'param', 'at'), 'cylinder: param → at');
    assert.ok(has('hole', 'object', 'body'), 'hole: object → body');
    assert.ok(has('hole', 'param', 'd'), 'hole: param → d');
    assert.ok(has('holes', 'object', 'body'), 'holes: object → body');
    assert.ok(has('holes', 'param', 'd'), 'holes: param → d');
    assert.ok(has('holes', 'value', 'count'), 'holes: value → count');
    assert.ok(has('holes', 'direction', 'layout'), 'holes: direction → layout');
    assert.ok(has('fillet', 'object', 'body'), 'fillet: object → body');
    assert.ok(has('fillet', 'param', 'r'), 'fillet: param → r');
    assert.ok(has('fillet', 'modifier', 'edges'), 'fillet: modifier → edges');
    assert.ok(has('thread', 'object', 'body'), 'thread: object → body');
    assert.ok(has('thread', 'param', 'size'), 'thread: param → size');
    assert.ok(has('move', 'object', 'body'), 'move: object → body');
    assert.ok(has('shell', 'param', 'wall'), 'shell: param → wall');
    assert.ok(has('shell', 'modifier', 'open'), 'shell: modifier → open');
    assert.ok(has('scale', 'param', 'factor'), 'scale: param → factor');
    assert.ok(has('color', 'material', 'color'), 'color: material → color');
  } finally {
    db.close();
  }
});

test('снимок kb.json содержит структуры смысла (новое подключено к сайту)', () => {
  const snap = JSON.parse(readFileSync(new URL('../../Rita/snapshot/kb.json', import.meta.url), 'utf8'));
  const pattern = snap.tables.pattern;
  assert.ok(Array.isArray(pattern) && pattern.length >= 4, `в снимке ${pattern?.length ?? 0} конструкций`);
  for (const id of PATTERNS) assert.ok(pattern.some((row) => row.id === id), `в снимке нет конструкции ${id}`);
  assert.equal(pattern.find((row) => row.id === 'imper_create').seq, 'action,object,param,modifier');

  const frame = snap.tables.frame;
  assert.ok(Array.isArray(frame) && frame.length > 0, 'в снимке нет фреймов');
  const framed = new Set(frame.map((row) => row.command));
  assert.ok(framed.size >= 15, `в снимке фреймы покрывают ${framed.size} команд`);
  assert.ok(frame.some((row) => row.command === 'box' && row.role === 'object' && row.slot === 'name'), 'в снимке нет box: object → name');
  assert.ok(frame.some((row) => row.command === 'thread' && row.role === 'param' && row.slot === 'size'), 'в снимке нет thread: param → size');
});

// ── Цикл обучения (этап 20): человек → слово → проверка → память ─────────────────────────────────
// Проверка кандидата повторяет договор POST /rita/word: слово стоит в начальной форме, парадигма существует и той
// же части речи, род и вид согласованы. Здесь проверяются данные, по которым работает сервер, и возврат принятого
// слова в исполняемый словарь JavaScript (Rita/js/rita-morph.mjs).
const snapshotOf = () => JSON.parse(readFileSync(new URL('../../Rita/snapshot/kb.json', import.meta.url), 'utf8'));

const citationGramOf = (pos, paradigm) => (pos === 'VERB' || String(paradigm).startsWith('verb') ? 'inf' : pos === 'ADJ' ? 'nom_sg_m' : 'nom_sg');

function checkCandidate(snapshot, candidate) {
  const T = snapshot.tables;
  const word = normalizeWord(candidate.word);
  const pos = String(candidate.pos ?? '');
  const paradigm = String(candidate.paradigm ?? '');
  if (word === '' || !/^[а-я-]{1,40}$/u.test(word)) return { ok: false, reason: 'слово: русские буквы и дефис, 1–40 знаков' };
  const p = (T.paradigm ?? []).find((row) => row.id === paradigm);
  if (!p) return { ok: false, reason: `парадигма ${paradigm || '(пусто)'} не найдена` };
  if (!(T.pos ?? []).some((row) => row.code === pos)) return { ok: false, reason: `часть речи ${pos || '(пусто)'} не найдена` };
  if (p.pos !== pos) return { ok: false, reason: `парадигма ${paradigm} — ${p.pos}, а слово — ${pos}` };
  const ends = (T.ending ?? []).filter((row) => row.paradigm === paradigm);
  const cit = citationGramOf(pos, paradigm);
  const anchor = ends.find((row) => row.gram === cit);
  if (!anchor) return { ok: false, reason: `у парадигмы ${paradigm} нет начальной формы ${cit}` };
  if (pos === 'NOUN') {
    const implied = paradigm.startsWith('noun_f') ? 'f' : paradigm.startsWith('noun_m') ? 'm' : paradigm.startsWith('noun_n') ? 'n' : null;
    if (candidate.gender != null && !['m', 'f', 'n'].includes(candidate.gender)) return { ok: false, reason: 'род: m | f | n' };
    if (implied && candidate.gender != null && candidate.gender !== implied) return { ok: false, reason: `род ${candidate.gender} не совпадает с парадигмой ${paradigm} (${implied})` };
    if (anchor.ending && !word.endsWith(anchor.ending)) return { ok: false, reason: `начальная форма ${paradigm} оканчивается на «${anchor.ending}»` };
  }
  if (pos === 'ADJ' && !/(ый|ий|ой)$/u.test(word)) return { ok: false, reason: 'начальная форма прилагательного: -ый, -ий или -ой' };
  if (pos === 'VERB') {
    if (!['perf', 'imperf'].includes(candidate.aspect)) return { ok: false, reason: 'у глагола нужен вид: perf | imperf' };
    if ((paradigm === 'verb1' || paradigm === 'verb2') && !/(ть|ться)$/u.test(word)) return { ok: false, reason: 'начальная форма глагола оканчивается на -ть' };
  }
  return { ok: true, word, pos, paradigm, gender: candidate.gender ?? null, aspect: candidate.aspect ?? null };
}

function withAcceptedWord(snapshot, candidate) {
  const row = {
    lemma: normalizeWord(candidate.word), pos: candidate.pos, paradigm: candidate.paradigm, stem: null,
    gender: candidate.gender ?? null, anim: candidate.anim ?? null, aspect: candidate.aspect ?? null,
    trans: candidate.trans ?? null, note_ru: 'принято от человека',
  };
  return { ...snapshot, tables: { ...snapshot.tables, lemma: [...snapshot.tables.lemma, row] } };
}

test('цикл обучения: кандидат слова проверяется по таблицам — форма, часть речи, род и вид', () => {
  const snapshot = snapshotOf();
  const valid = [
    { word: 'шабровка', pos: 'NOUN', paradigm: 'noun_f', gender: 'f', anim: 0 },
    { word: 'развертывать', pos: 'VERB', paradigm: 'verb1', aspect: 'imperf', trans: 1 },
    { word: 'долбежный', pos: 'ADJ', paradigm: 'adj_full', gender: 'm', anim: 0 },
  ];
  for (const candidate of valid) {
    const result = checkCandidate(snapshot, candidate);
    assert.equal(result.ok, true, `${candidate.word}: ${result.reason ?? 'должно приниматься'}`);
    assert.equal(result.word, candidate.word);
    assert.equal(result.pos, candidate.pos);
    assert.equal(result.paradigm, candidate.paradigm);
  }
  const invalid = [
    [{ word: 'развертываю', pos: 'VERB', paradigm: 'verb1', aspect: 'imperf' }, /-ть/],
    [{ word: 'шабровка', pos: 'NOUN', paradigm: 'noun_m', gender: 'f' }, /род/],
    [{ word: 'шабровка', pos: 'NOUN', paradigm: 'verb1', gender: 'f' }, /парадигма/],
    [{ word: 'shabrovka', pos: 'NOUN', paradigm: 'noun_m', gender: 'm' }, /русские/],
    [{ word: 'развертывать', pos: 'VERB', paradigm: 'verb1' }, /вид/],
    [{ word: 'шабровка', pos: 'NOUN', paradigm: 'noun_f', gender: 'm' }, /род/],
    [{ word: 'шабровка', pos: 'NOUN', paradigm: 'noun_unknown', gender: 'f' }, /не найдена/],
  ];
  for (const [candidate, reason] of invalid) {
    const result = checkCandidate(snapshot, candidate);
    assert.equal(result.ok, false, `${candidate.word}/${candidate.paradigm}: должно отклоняться`);
    assert.match(result.reason, reason, `${candidate.word}/${candidate.paradigm}: причина`);
  }
});

test('цикл обучения: принятое слово возвращается в словарь и сразу склоняется в JS', () => {
  const snapshot = snapshotOf();
  const before = createMorph(snapshot);
  assert.equal(before.lemmatize('шабровка').lemma, null, 'до приёма слова в словаре нет');

  const noun = { word: 'шабровка', pos: 'NOUN', paradigm: 'noun_f', gender: 'f', anim: 0 };
  assert.equal(checkCandidate(snapshot, noun).ok, true);
  const withNoun = createMorph(withAcceptedWord(snapshot, noun));
  const card = withNoun.lemmatize('шабровками');
  assert.equal(card.lemma, 'шабровка', 'словоформа ведёт к принятой лемме');
  assert.equal(card.pos, 'NOUN');
  assert.equal(card.gram, 'ins_pl');
  assert.ok(card.alternatives.some((a) => a.lemma === 'шабровка' && a.paradigm === 'noun_f'), 'разбор есть в альтернативах');
  const forms = withNoun.forms('шабровка');
  assert.equal(forms.find((f) => f.gram === 'nom_pl').form, 'шабровки');
  assert.equal(forms.find((f) => f.gram === 'ins_sg').form, 'шабровкой');
  assert.equal(forms.find((f) => f.gram === 'ins_pl').form, 'шабровками');

  const verb = { word: 'развертывать', pos: 'VERB', paradigm: 'verb1', aspect: 'imperf', trans: 1 };
  assert.equal(checkCandidate(snapshot, verb).ok, true);
  const withVerb = createMorph(withAcceptedWord(snapshot, verb));
  assert.equal(withVerb.inflect('развертывать', '2s').form, 'развертываешь');
  assert.equal(withVerb.inflect('развертывать', '3p').form, 'развертывают');
  assert.equal(withVerb.lemmatize('развертывают').lemma, 'развертывать');

  const adj = { word: 'долбежный', pos: 'ADJ', paradigm: 'adj_full', gender: 'm', anim: 0 };
  assert.equal(checkCandidate(snapshot, adj).ok, true);
  const withAdj = createMorph(withAcceptedWord(snapshot, adj));
  assert.equal(withAdj.inflect('долбежный', 'nom_sg_f').form, 'долбежная');
  assert.equal(withAdj.inflect('долбежный', 'ins_pl').form, 'долбежными');
});

test('цикл обучения: принятое слово ложится в опыт (kind=example, status=new) и отмечается разобранным', () => {
  const db = loadKb();
  try {
    const id = 'fb-learning-0001';
    const correction = JSON.stringify({ word: 'шабровка', pos: 'NOUN', paradigm: 'noun_f', gender: 'f', anim: 0 });
    db.prepare('INSERT INTO rita_feedback (id, at, user_id, kind, text, correction, status) VALUES (?, ?, ?, ?, ?, ?, ?)')
      .run(id, '2026-10-28T00:00:00Z', 'u-test', 'example', 'шабровка', correction, 'new');
    const row = db.prepare('SELECT kind, text, correction, status FROM rita_feedback WHERE id = ?').get(id);
    assert.equal(row.kind, 'example');
    assert.equal(row.text, 'шабровка', 'слово человека — в text');
    assert.equal(row.status, 'new', 'новичок ждёт разбора');
    assert.deepEqual(JSON.parse(row.correction), { word: 'шабровка', pos: 'NOUN', paradigm: 'noun_f', gender: 'f', anim: 0 });
    db.prepare("UPDATE rita_feedback SET status = 'used' WHERE id = ?").run(id);
    assert.equal(db.prepare('SELECT status FROM rita_feedback WHERE id = ?').get(id).status, 'used', 'после переноса в базу');
  } finally {
    db.close();
  }
});
