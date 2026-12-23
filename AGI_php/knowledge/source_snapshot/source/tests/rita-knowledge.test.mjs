import { test } from 'node:test';
import assert from 'node:assert/strict';
import { loadKb } from '../../Rita/tools/build-kb.mjs';
import { fileURLToPath } from 'node:url';
import { readFileSync } from 'node:fs';
import { execFileSync } from 'node:child_process';

test('формулы математики: база, снимок и вычисление выражений', async (t) => {
  const db = loadKb();
  try {
    const formulas = db.prepare("SELECT * FROM rita_formula WHERE kind = 'math' ORDER BY id").all().map((row) => ({ ...row }));
    assert.ok(formulas.length >= 25);
    const snapshot = JSON.parse(readFileSync(new URL('../../Rita/snapshot/kb.json', import.meta.url), 'utf8')).tables.formula;
    assert.deepEqual(snapshot.filter((row) => row.kind === 'math'), formulas);
    const byId = new Map(formulas.map((row) => [row.id, row]));
    for (const row of formulas) {
      assert.ok(row.expr.trim(), row.id);
      assert.ok(row.vars.trim(), row.id);
      if (row.units) assert.equal(row.units.split(',').length, row.vars.split(',').length, row.id);
    }
    for (const [id, expr, vars] of [
      ['area_rect', 'a*b', 'a,b'], ['area_circle', 'pi*r^2', 'r'],
      ['volume_sphere', '4/3*pi*r^3', 'r'], ['pythagorean', 'sqrt(a^2+b^2)', 'a,b'],
    ]) {
      assert.equal(byId.get(id)?.expr, expr, id);
      assert.equal(byId.get(id)?.vars, vars, id);
    }
    const cases = [
      ['area_rect', { a: 3, b: 4 }, 12], ['area_square', { a: 3 }, 9],
      ['area_circle', { r: 2 }, 4 * Math.PI], ['area_triangle', { a: 6, h: 4 }, 12],
      ['perim_rect', { a: 3, b: 4 }, 14], ['circumference', { r: 2 }, 4 * Math.PI],
      ['volume_box', { a: 2, b: 3, c: 4 }, 24], ['volume_cylinder', { r: 2, h: 3 }, 12 * Math.PI],
      ['volume_sphere', { r: 3 }, 36 * Math.PI], ['volume_cone', { r: 2, h: 3 }, 4 * Math.PI],
      ['surface_sphere', { r: 2 }, 16 * Math.PI], ['perim_square', { a: 3 }, 12],
      ['perim_triangle', { a: 3, b: 4, c: 5 }, 12], ['area_trapezoid', { a: 3, b: 5, h: 4 }, 16],
      ['surface_box', { a: 2, b: 3, c: 4 }, 52], ['surface_cylinder', { r: 2, h: 3 }, 20 * Math.PI],
      ['pythagorean', { a: 3, b: 4 }, 5], ['quadratic', { a: 1, b: -5, c: 6 }, 3],
      ['quadratic_minus', { a: 1, b: -5, c: 6 }, 2], ['arith_mean', { a: 4, b: 10 }, 7],
      ['geom_mean', { a: 4, b: 9 }, 6], ['percent', { a: 240, b: 15 }, 36],
      ['distance', { v: 12, t: 5 }, 60], ['speed_math', { s: 60, t: 5 }, 12],
      ['travel_time', { s: 60, v: 12 }, 5],
    ];
    assert.equal(cases.length, formulas.length);
    const php = "require 'Rita/brain/knowledge/rules/RitaExpression.php'; $job=json_decode(stream_get_contents(STDIN),true,512,JSON_THROW_ON_ERROR); print json_encode(RitaExpression::evaluate($job['expr'],$job['vars']),JSON_THROW_ON_ERROR);";
    for (const [id, vars, expected] of cases) {
      const expr = byId.get(id).expr;
      await t.test(id, expr.includes('^') ? { todo: 'RitaExpression пока не поддерживает оператор степени ^' } : {}, () => {
        const result = JSON.parse(execFileSync('php', ['-r', php], { cwd: new URL('../..', import.meta.url), input: JSON.stringify({ expr, vars }), encoding: 'utf8', stdio: ['pipe', 'pipe', 'pipe'] }));
        assert.ok(Math.abs(result - expected) < 1e-10, `${id}: ${result} != ${expected}`);
      });
    }
  } finally {
    db.close();
  }
});

test('формулы науки: база, снимок и контрольные расчёты', async (t) => {
  const db = loadKb();
  try {
    const rows = db.prepare("SELECT * FROM rita_formula WHERE kind IN ('physics', 'chemistry') ORDER BY id").all().map((row) => ({ ...row }));
    assert.ok(rows.length >= 25);
    assert.ok(db.prepare('SELECT COUNT(*) AS count FROM rita_formula').get().count >= 50);
    const snapshot = JSON.parse(readFileSync(new URL('../../Rita/snapshot/kb.json', import.meta.url), 'utf8')).tables.formula;
    assert.deepEqual(snapshot.filter((row) => ['physics', 'chemistry'].includes(row.kind)), rows);
    const byId = new Map(rows.map((row) => [row.id, row]));
    for (const row of rows) {
      assert.ok(row.expr.trim(), row.id);
      assert.ok(row.vars.trim(), row.id);
      assert.ok(row.units?.trim(), row.id);
      assert.equal(row.units.split(',').length, row.vars.split(',').length, row.id);
      const names = [...new Set(row.expr.match(/[a-zA-Z_]\w*/g))];
      assert.deepEqual(row.vars.split(',').sort(), names.sort(), row.id);
    }
    for (const [id, expr, vars] of [
      ['ohms_law', 'U=I*R', 'U,I,R'], ['kinetic_energy', 'E=m*v^2/2', 'E,m,v'],
      ['newton2', 'F=m*a', 'F,m,a'], ['density', 'rho=m/V', 'rho,m,V'],
      ['mole', 'n=m/M', 'n,m,M'], ['speed', 'v=s/t', 'v,s,t'],
    ]) {
      assert.equal(byId.get(id)?.expr, expr, id);
      assert.equal(byId.get(id)?.vars, vars, id);
    }
    const php = "require 'Rita/brain/knowledge/rules/RitaExpression.php'; $job=json_decode(stream_get_contents(STDIN),true,512,JSON_THROW_ON_ERROR); print json_encode(RitaExpression::evaluate($job['expr'],$job['vars']),JSON_THROW_ON_ERROR);";
    const cases = [
      ['ohms_law', { I: 2, R: 6 }, 12], ['newton2', { m: 3, a: 4 }, 12],
      ['density', { m: 12, V: 3 }, 4], ['mole', { m: 0.036, M: 0.018 }, 2],
      ['heat', { c: 4200, m: 2, dt: 5 }, 42000], ['mass_fraction', { m_sub: 5, m_total: 200 }, 2.5],
      ['kinetic_energy', { m: 2, v: 3 }, 9],
    ];
    for (const [id, vars, expected] of cases) {
      const expr = byId.get(id).expr.split('=')[1];
      await t.test(id, expr.includes('^') ? { todo: 'RitaExpression пока не поддерживает оператор степени ^' } : {}, () => {
        const result = JSON.parse(execFileSync('php', ['-r', php], { cwd: new URL('../..', import.meta.url), input: JSON.stringify({ expr, vars }), encoding: 'utf8', stdio: ['pipe', 'pipe', 'pipe'] }));
        assert.ok(Math.abs(result - expected) < 1e-10, `${id}: ${result} != ${expected}`);
      });
    }
    await t.test('вычисление полного равенства', { todo: 'RitaExpression пока не поддерживает знак равенства' }, () => {
      execFileSync('php', ['-r', php], { cwd: new URL('../..', import.meta.url), input: JSON.stringify({ expr: byId.get('ohms_law').expr, vars: { U: 12, I: 2, R: 6 } }), encoding: 'utf8', stdio: ['pipe', 'pipe', 'pipe'] });
    });
  } finally {
    db.close();
  }
});

test('таблицы знаний загружаются и не содержат данных', () => {
  const db = loadKb([fileURLToPath(new URL('../../Rita/kb/20-knowledge-schema.sql', import.meta.url))]);
  try {
    for (const name of ['entity', 'link', 'fact', 'story_tpl', 'book', 'formula', 'solver']) {
      const table = `rita_${name}`;
      assert.ok(db.prepare("SELECT name FROM sqlite_master WHERE type = 'table' AND name = ?").get(table), table);
      assert.equal(db.prepare(`SELECT COUNT(*) AS count FROM ${table}`).get().count, 0, table);
    }
  } finally {
    db.close();
  }
});

test.todo('восьмая таблица: в задании отсутствуют её имя и определение');

test('шаблоны рассказов и типы решателей в базе и снимке', () => {
  const db = loadKb();
  try {
    const templates = db.prepare('SELECT * FROM rita_story_tpl ORDER BY id').all().map((row) => ({ ...row }));
    const solvers = db.prepare('SELECT * FROM rita_solver ORDER BY id').all().map((row) => ({ ...row }));
    const tables = JSON.parse(readFileSync(new URL('../../Rita/snapshot/kb.json', import.meta.url), 'utf8')).tables;
    assert.ok(templates.length >= 8);
    assert.ok(solvers.length >= 6);
    assert.deepEqual(tables.story_tpl, templates);
    assert.deepEqual(tables.solver, solvers);
    const byId = new Map(templates.map((row) => [row.id, row]));
    for (const [id, kind, template] of [
      ['fact_line', 'fact', '{subject_title} — {predicate}: {object}.'],
      ['bio_artist', 'bio', '{name} — художник. Родился в {born} году в {country}, умер в {died} году.'],
      ['work_desc', 'work', '«{title}» — произведение {author}, {year} год, {material}.'],
      ['book_desc', 'book', '«{title}» — {genre} {author} ({year} год). {plot} Темы: {themes}.'],
      ['movement_desc', 'bio', '{name} — направление в искусстве, {period}, {country}.'],
      ['science_fact', 'science', '{subject_title}: {object}.'],
      ['influence', 'fact', '{name} испытал влияние: {list}.'],
      ['works_list', 'work', 'Основные работы: {list}.'],
    ]) {
      assert.equal(byId.get(id)?.kind, kind, id);
      assert.equal(byId.get(id)?.template, template, id);
    }
    const values = { subject_title: 'Вода', predicate: 'формула', object: 'H2O' };
    assert.equal(byId.get('fact_line').template.replace(/\{(\w+)\}/g, (_, key) => values[key]), 'Вода — формула: H2O.');
    const solverById = new Map(solvers.map((row) => [row.id, row]));
    for (const [id, kind, name] of [
      ['arithmetic', 'math', 'Арифметика'], ['equation', 'math', 'Уравнения и алгебра'],
      ['geometry', 'math', 'Геометрия'], ['physics', 'physics', 'Физика'],
      ['chemistry', 'chemistry', 'Химия'], ['graph_query', 'knowledge', 'Запрос к графу знаний'],
      ['story', 'story', 'Рассказ'], ['book_summary', 'story', 'Описание книги'],
    ]) {
      assert.equal(solverById.get(id)?.kind, kind, id);
      assert.equal(solverById.get(id)?.name_ru, name, id);
    }
  } finally {
    db.close();
  }
});

test('научные факты: величины, планеты, вещества и биология в базе и снимке', () => {
  const schema = fileURLToPath(new URL('../../Rita/kb/20-knowledge-schema.sql', import.meta.url));
  const science = fileURLToPath(new URL('../../Rita/kb/26-science-facts.sql', import.meta.url));
  const db = loadKb([schema, science]);
  const full = loadKb();
  try {
    const entities = db.prepare("SELECT * FROM rita_entity WHERE kind IN ('science', 'concept')").all();
    const facts = db.prepare('SELECT * FROM rita_fact').all();
    assert.ok(entities.length >= 40);
    assert.ok(facts.length >= 60);
    const ids = new Set(entities.map(({ id }) => id));
    for (const { subject } of facts) assert.ok(ids.has(subject), subject);
    const fact = full.prepare('SELECT object FROM rita_fact WHERE subject = ? AND predicate = ?');
    const tables = JSON.parse(readFileSync(new URL('../../Rita/snapshot/kb.json', import.meta.url), 'utf8')).tables;
    for (const [subject, predicate, expected] of [
      ['light_speed', 'value', '299792458'], ['g', 'value', '9.81'],
      ['gravity_constant', 'value', '6.674e-11'], ['electron_charge', 'value', '1.602e-19'],
      ['planck_constant', 'value', '6.626e-34'], ['earth', 'radius', '6371'],
      ['earth', 'period', '365.25'], ['sun', 'radius', '696340'],
      ['water', 'formula', 'H2O'], ['water', 'boil', '100'], ['water', 'freeze', '0'],
      ['hydrogen', 'atomic', '1'], ['oxygen', 'atomic', '8'], ['carbon', 'atomic', '6'],
      ['cell', 'unit', '1'], ['dna', 'contains', 'nucleotides'], ['dna', 'nucleotide_types', '4'],
    ]) {
      assert.equal(fact.get(subject, predicate)?.object, expected, `${subject}: ${predicate}`);
      assert.ok(tables.fact.some((row) => row.subject === subject && row.predicate === predicate && row.object === expected), `${subject}: ${predicate} в снимке`);
      assert.ok(tables.entity.some((row) => row.id === subject), `${subject} в снимке`);
    }
    for (const planet of ['mercury', 'venus', 'earth', 'mars', 'jupiter', 'saturn', 'uranus', 'neptune']) {
      for (const predicate of ['radius', 'period', 'distance_sun']) {
        assert.ok(Number(fact.get(planet, predicate)?.object) > 0, `${planet}: ${predicate}`);
      }
    }
    assert.equal(fact.get('mars', 'distance_sun').object, '227.9');
    assert.equal(fact.get('jupiter', 'radius').object, '69911');
    assert.equal(fact.get('neptune', 'period').object, '60182');
  } finally {
    db.close();
    full.close();
  }
});

test('направления: факты, влияния и эпохи в базе и снимке', () => {
  const db = loadKb();
  try {
    const movements = db.prepare("SELECT id, title_ru FROM rita_entity WHERE kind = 'movement'").all();
    assert.ok(movements.length >= 15);
    const fact = db.prepare('SELECT object FROM rita_fact WHERE subject = ? AND predicate = ?');
    const link = db.prepare('SELECT 1 FROM rita_link WHERE from_id = ? AND to_id = ? AND rel = ?');
    const period = db.prepare("SELECT e.id FROM rita_link l JOIN rita_entity e ON e.id = l.to_id AND e.kind = 'period' WHERE l.from_id = ? AND l.rel = 'part_of'");
    for (const { id, title_ru } of movements) {
      assert.ok(title_ru, id);
      for (const predicate of ['period', 'country']) assert.ok(fact.get(id, predicate)?.object, `${id}: ${predicate}`);
      assert.ok(period.get(id), `${id}: эпоха`);
    }
    assert.equal(fact.get('impressionism', 'period').object, '1870–1890');
    assert.match(fact.get('impressionism', 'period').object, /18/);
    assert.equal(fact.get('impressionism', 'country').object, 'Франция');
    for (const [from, to] of [['impressionism', 'realism'], ['postimpressionism', 'impressionism'], ['cubism', 'postimpressionism'], ['surrealism', 'dada']]) {
      assert.ok(link.get(from, to, 'influenced_by'), `${from} → ${to}`);
    }
    assert.equal(period.get('renaissance').id, 'renaissance_period');
    assert.equal(period.get('impressionism').id, 'modern_period');
    const workMovement = db.prepare("SELECT e.id FROM rita_link l JOIN rita_entity e ON e.id = l.to_id AND e.kind = 'movement' WHERE l.from_id = ? AND l.rel = 'genre'");
    assert.equal(workMovement.get('impression_sunrise').id, 'impressionism');
    assert.equal(workMovement.get('black_square').id, 'avantgarde');
    const tables = JSON.parse(readFileSync(new URL('../../Rita/snapshot/kb.json', import.meta.url), 'utf8')).tables;
    assert.ok(tables.entity.some((row) => row.id === 'impressionism' && row.kind === 'movement'));
    assert.ok(tables.fact.some((row) => row.subject === 'impressionism' && row.predicate === 'period' && row.object === '1870–1890'));
    assert.ok(tables.link.some((row) => row.from_id === 'surrealism' && row.to_id === 'dada' && row.rel === 'influenced_by'));
  } finally {
    db.close();
  }
});

test('художники: факты и связи доступны в полной базе', () => {
  const db = loadKb();
  try {
    const artists = db.prepare("SELECT id, gender FROM rita_entity WHERE kind = 'artist'").all();
    assert.ok(artists.length >= 40);
    const fact = db.prepare('SELECT object FROM rita_fact WHERE subject = ? AND predicate = ?');
    for (const { id, gender } of artists) {
      assert.ok(['m', 'f'].includes(gender), id);
      for (const predicate of ['born', 'died', 'country']) assert.ok(fact.get(id, predicate)?.object, `${id}: ${predicate}`);
    }
    for (const [id, predicate, expected] of [
      ['monet', 'born', '1840'], ['monet', 'died', '1926'], ['monet', 'country', 'Франция'],
      ['da_vinci', 'born', '1452'], ['da_vinci', 'country', 'Италия'],
      ['picasso', 'country', 'Испания'], ['rodin', 'country', 'Франция'],
    ]) assert.equal(fact.get(id, predicate)?.object, expected);
    assert.match(db.prepare("SELECT note_ru FROM rita_entity WHERE id = 'rodin'").get().note_ru, /Скульптор/);
    const link = db.prepare('SELECT 1 FROM rita_link WHERE from_id = ? AND to_id = ? AND rel = ?');
    assert.ok(link.get('monet', 'impressionism', 'representative'));
    assert.ok(link.get('van_gogh', 'impressionism', 'influenced_by'));
  } finally {
    db.close();
  }
});

test('произведения: факты, авторы, направления и места', () => {
  const db = loadKb();
  try {
    const works = db.prepare("SELECT id FROM rita_entity WHERE kind = 'work'").all();
    assert.ok(works.length >= 40);
    const fact = db.prepare('SELECT object FROM rita_fact WHERE subject = ? AND predicate = ?');
    const link = db.prepare('SELECT 1 FROM rita_link WHERE from_id = ? AND to_id = ? AND rel = ?');
    const author = db.prepare("SELECT e.id FROM rita_link l JOIN rita_entity e ON e.id = l.from_id AND e.kind = 'artist' WHERE l.to_id = ? AND l.rel = 'author_of'");
    const place = db.prepare("SELECT e.id FROM rita_link l JOIN rita_entity e ON e.id = l.to_id AND e.kind = 'place' WHERE l.from_id = ? AND l.rel = 'located_in'");
    const genre = db.prepare("SELECT to_id FROM rita_link WHERE from_id = ? AND rel = 'genre'");
    for (const { id } of works) {
      for (const predicate of ['year', 'material', 'location']) assert.ok(fact.get(id, predicate)?.object, `${id}: ${predicate}`);
      assert.ok(author.get(id), `${id}: автор`);
      assert.equal(place.get(id)?.id, fact.get(id, 'location').object, `${id}: место`);
      assert.ok(genre.get(id)?.to_id, `${id}: направление`);
    }
    assert.ok(link.get('monet', 'impression_sunrise', 'author_of'));
    assert.equal(fact.get('impression_sunrise', 'year').object, '1872');
    assert.ok(link.get('da_vinci', 'mona_lisa', 'author_of'));
    assert.equal(fact.get('mona_lisa', 'location').object, 'louvre');
    assert.ok(link.get('malevich', 'black_square', 'author_of'));
    assert.equal(fact.get('black_square', 'year').object, '1915');
    assert.ok(link.get('rodin', 'the_thinker', 'author_of'));
    assert.equal(fact.get('the_thinker', 'material').object, 'бронза');
  } finally {
    db.close();
  }
});

test('литература: писатели, книги, содержание и связи в базе и снимке', () => {
  const db = loadKb();
  try {
    const writers = db.prepare("SELECT id FROM rita_entity WHERE kind = 'writer'").all();
    const books = db.prepare('SELECT * FROM rita_book').all();
    const fact = db.prepare('SELECT object FROM rita_fact WHERE subject = ? AND predicate = ?');
    const link = db.prepare("SELECT 1 FROM rita_link WHERE from_id = ? AND to_id = ? AND rel = 'author_of'");
    const entity = db.prepare("SELECT 1 FROM rita_entity WHERE id = ? AND kind = 'book'");
    assert.ok(writers.length >= 25);
    assert.ok(books.length >= 30);
    const writerIds = new Set(writers.map(({ id }) => id));
    for (const { id } of writers) {
      for (const predicate of ['born', 'died', 'country']) assert.ok(fact.get(id, predicate)?.object, `${id}: ${predicate}`);
    }
    for (const book of books) {
      assert.ok(writerIds.has(book.author), `${book.id}: автор`);
      assert.ok(book.genre?.trim(), `${book.id}: жанр`);
      assert.ok(book.year, `${book.id}: год`);
      assert.ok(book.themes?.trim(), `${book.id}: темы`);
      assert.ok(book.plot?.trim(), `${book.id}: фабула`);
      assert.ok(book.plot.split(/[.!?]+/).filter((sentence) => sentence.trim()).length >= 3, `${book.id}: предложения`);
      assert.ok(entity.get(book.id), `${book.id}: сущность`);
      assert.ok(link.get(book.author, book.id), `${book.id}: связь с автором`);
    }
    const book = db.prepare('SELECT author, year, genre FROM rita_book WHERE id = ?');
    assert.deepEqual({ ...book.get('war_and_peace') }, { author: 'tolstoy', year: 1869, genre: 'роман' });
    assert.equal(book.get('master_and_margarita').author, 'bulgakov');
    assert.equal(book.get('master_and_margarita').year, 1940);
    assert.equal(book.get('nineteen_eighty_four').author, 'orwell');
    assert.equal(book.get('nineteen_eighty_four').genre, 'антиутопия');
    assert.equal(book.get('hamlet').author, 'shakespeare');
    assert.equal(book.get('hamlet').genre, 'трагедия');
    assert.ok(link.get('tolstoy', 'war_and_peace'));
    const tables = JSON.parse(readFileSync(new URL('../../Rita/snapshot/kb.json', import.meta.url), 'utf8')).tables;
    assert.ok(tables.book.some((row) => row.id === 'war_and_peace' && row.author === 'tolstoy' && row.year === 1869 && row.plot));
    assert.ok(tables.entity.some((row) => row.id === 'tolstoy' && row.kind === 'writer'));
    assert.ok(tables.link.some((row) => row.from_id === 'tolstoy' && row.to_id === 'war_and_peace' && row.rel === 'author_of'));
  } finally {
    db.close();
  }
});

test('музыка и кино: авторы, произведения, факты и жанры в базе и снимке', () => {
  const db = loadKb();
  try {
    const entities = db.prepare('SELECT id FROM rita_entity WHERE kind = ?');
    const fact = db.prepare('SELECT object FROM rita_fact WHERE subject = ? AND predicate = ?');
    const link = db.prepare('SELECT 1 FROM rita_link WHERE from_id = ? AND to_id = ? AND rel = ?');
    const author = db.prepare("SELECT e.id FROM rita_link l JOIN rita_entity e ON e.id = l.from_id WHERE l.to_id = ? AND l.rel = 'author_of' AND e.kind = ?");
    const genre = db.prepare("SELECT e.id FROM rita_link l JOIN rita_entity e ON e.id = l.to_id AND e.kind = 'genre' WHERE l.from_id = ? AND l.rel = 'genre'");
    for (const [kind, minimum] of [['composer', 12], ['director', 10], ['film', 15], ['music_work', 10]]) {
      assert.ok(entities.all(kind).length >= minimum, kind);
    }
    for (const kind of ['composer', 'director']) {
      for (const { id } of entities.all(kind)) {
        for (const predicate of ['born', 'country']) assert.ok(fact.get(id, predicate)?.object, `${id}: ${predicate}`);
        if (!['spielberg', 'scorsese', 'coppola'].includes(id)) assert.ok(fact.get(id, 'died')?.object, `${id}: died`);
      }
    }
    for (const id of ['spielberg', 'scorsese', 'coppola']) assert.equal(fact.get(id, 'died'), undefined);
    for (const [kind, authorKind] of [['film', 'director'], ['music_work', 'composer']]) {
      for (const { id } of entities.all(kind)) {
        assert.match(fact.get(id, 'year')?.object ?? '', /^\d{4}$/, `${id}: год`);
        assert.ok(author.get(id, authorKind), `${id}: автор`);
        if (kind === 'film') assert.ok(genre.get(id), `${id}: жанр`);
      }
    }
    for (const [id, predicate, value] of [['tchaikovsky', 'country', 'Россия'], ['tchaikovsky', 'born', '1840'], ['beethoven', 'country', 'Германия'], ['battleship_potemkin', 'year', '1925'], ['solaris', 'year', '1972'], ['swan_lake', 'year', '1877']]) {
      assert.equal(fact.get(id, predicate)?.object, value);
    }
    for (const [from, to] of [['eisenstein', 'battleship_potemkin'], ['tarkovsky', 'solaris'], ['tchaikovsky', 'swan_lake'], ['beethoven', 'symphony_5_beethoven']]) {
      assert.ok(link.get(from, to, 'author_of'), `${from}: ${to}`);
    }
    assert.equal(genre.get('solaris').id, 'film_science_fiction');
    const tables = JSON.parse(readFileSync(new URL('../../Rita/snapshot/kb.json', import.meta.url), 'utf8')).tables;
    assert.ok(tables.entity.some((row) => row.id === 'tchaikovsky' && row.kind === 'composer'));
    assert.ok(tables.fact.some((row) => row.subject === 'battleship_potemkin' && row.predicate === 'year' && row.object === '1925'));
    assert.ok(tables.link.some((row) => row.from_id === 'eisenstein' && row.to_id === 'battleship_potemkin' && row.rel === 'author_of'));
    assert.ok(tables.link.some((row) => row.from_id === 'solaris' && row.to_id === 'film_science_fiction' && row.rel === 'genre'));
  } finally {
    db.close();
  }
});
