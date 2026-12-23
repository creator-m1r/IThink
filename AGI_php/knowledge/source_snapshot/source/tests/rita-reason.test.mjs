import test from 'node:test';
import assert from 'node:assert/strict';
import { loadKb } from '../../Rita/tools/build-kb.mjs';
import { readFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';

test('схема рассуждений: пять таблиц существуют и пусты', () => {
  const db = loadKb([fileURLToPath(new URL('../../Rita/kb/30-reason-schema.sql', import.meta.url))]);
  try {
    for (const name of ['rita_entity', 'rita_link', 'rita_fact', 'rita_reason', 'rita_answer_tpl']) {
      assert.ok(db.prepare("SELECT name FROM sqlite_master WHERE type = 'table' AND name = ?").get(name), name);
      assert.equal(db.prepare(`SELECT COUNT(*) AS count FROM ${name}`).get().count, 0, name);
    }
  } finally {
    db.close();
  }
});

test('шаблоны ответов: типы и тексты доступны в базе и снимке', () => {
  const db = loadKb();
  try {
    const rows = db.prepare('SELECT * FROM rita_answer_tpl ORDER BY id').all().map(row => ({ ...row }));
    const templates = JSON.parse(readFileSync(new URL('../../Rita/snapshot/kb.json', import.meta.url), 'utf8')).tables.answer_tpl;
    assert.ok(rows.length >= 8);
    assert.deepEqual(templates, rows);
    const expected = {
      who: '{title} — {predicate}: {object}.',
      what: 'Это {title}. {fact_line}',
      when: '{title} относится к {object}.',
      where: '{title} находится: {object}.',
      why: 'Причина: {object}.',
      how: '{object}.',
      definition: '{title} — это {object} ({predicate}).',
      compare: 'Общее: {common}. Различия: {different}.',
    };
    for (const [id, template] of Object.entries(expected)) {
      assert.equal(templates.find(row => row.id === id)?.template, template, id);
    }
  } finally {
    db.close();
  }
});

test('география: факты и связи стран, рек и гор входят в снимок', () => {
  const db = loadKb();
  try {
    const snapshot = JSON.parse(readFileSync(new URL('../../Rita/snapshot/kb.json', import.meta.url), 'utf8'));
    const entities = snapshot.tables.entity;
    const facts = snapshot.tables.fact;
    const links = snapshot.tables.link;
    const fact = (id, predicate) => facts.find(row => row.subject === id && row.predicate === predicate)?.object;
    const located = (id, target) => links.some(row => row.from_id === id && row.to_id === target && row.rel === 'located_in');
    const countries = entities.filter(row => row.kind === 'country' && fact(row.id, 'capital'));
    const rivers = entities.filter(row => row.kind === 'river');
    const mountains = entities.filter(row => row.kind === 'mountain');
    assert.ok(countries.length >= 40);
    assert.ok(rivers.length >= 10);
    assert.ok(mountains.length >= 8);
    assert.equal(entities.filter(row => row.kind === 'continent').length, 6);
    assert.equal(entities.filter(row => row.kind === 'ocean').length, 4);
    for (const country of countries) {
      assert.ok(Number(fact(country.id, 'population')) > 0, country.id);
      assert.ok(Number(fact(country.id, 'area')) > 0, country.id);
      assert.ok(links.some(row => row.from_id === country.id && row.rel === 'located_in' && entities.some(e => e.id === row.to_id && e.kind === 'continent')), country.id);
    }
    for (const river of rivers) {
      assert.ok(Number(fact(river.id, 'length')) > 0, river.id);
      assert.ok(links.some(row => row.from_id === river.id && row.rel === 'located_in'), river.id);
    }
    for (const mountain of mountains) assert.ok(Number(fact(mountain.id, 'height')) > 0, mountain.id);
    assert.equal(fact('russia', 'capital'), 'Москва');
    assert.equal(fact('france', 'capital'), 'Париж');
    assert.equal(fact('nile', 'length'), '6650');
    assert.equal(fact('everest', 'height'), '8848');
    assert.ok(located('russia', 'eurasia'));
    assert.ok(located('nile', 'africa'));
    assert.equal(entities.find(row => row.id === 'africa').title_ru, 'Африка');
    assert.equal(db.prepare("SELECT object FROM rita_fact WHERE subject = 'nile' AND predicate = 'length'").get().object, '6650');
  } finally {
    db.close();
  }
});

test('история: сущности, факты и связи доступны в базе и снимке', () => {
  const db = loadKb();
  try {
    const snapshot = JSON.parse(readFileSync(new URL('../../Rita/snapshot/kb.json', import.meta.url), 'utf8'));
    const entities = db.prepare('SELECT * FROM rita_entity ORDER BY id').all();
    const facts = db.prepare('SELECT * FROM rita_fact ORDER BY id').all();
    const links = db.prepare('SELECT * FROM rita_link ORDER BY from_id, to_id, rel').all();
    assert.ok(entities.length >= 50);
    assert.deepEqual(snapshot.tables.entity, entities.map(row => ({ ...row })));
    assert.deepEqual(snapshot.tables.fact, facts.map(row => ({ ...row })));
    assert.deepEqual(snapshot.tables.link, links.map(row => ({ ...row })));
    const fact = (subject, predicate) => facts.find(row => row.subject === subject && row.predicate === predicate)?.object;
    assert.equal(fact('america_discovery', 'year'), '1492');
    assert.equal(fact('french_revolution', 'year'), '1789');
    assert.equal(fact('gagarin_flight', 'year'), '1961');
    assert.equal(fact('napoleon', 'country'), 'Франция');
    assert.equal(fact('napoleon', 'born'), '1769');
    assert.ok(links.some(row => row.from_id === 'america_discovery' && row.to_id === 'early_modern' && row.rel === 'part_of'));
    const ids = new Set(entities.map(row => row.id));
    for (const row of links) assert.ok(ids.has(row.from_id) && ids.has(row.to_id), `${row.from_id} → ${row.to_id}`);
    for (const entity of entities.filter(row => row.kind === 'event')) {
      assert.ok(fact(entity.id, 'year'), entity.id);
      assert.ok(links.some(row => row.from_id === entity.id && row.rel === 'part_of'), entity.id);
    }
    for (const entity of entities.filter(row => row.kind === 'person')) {
      for (const predicate of ['born', 'died', 'country']) assert.ok(fact(entity.id, predicate), `${entity.id}: ${predicate}`);
      assert.ok(links.some(row => row.from_id === entity.id && row.rel === 'located_in'), entity.id);
    }
    assert.ok(links.some(row => row.from_id === 'world_war_1' && row.to_id === 'world_war_2' && row.rel === 'before'));
    assert.ok(links.some(row => row.from_id === 'world_war_2' && row.to_id === 'world_war_1' && row.rel === 'after'));
  } finally {
    db.close();
  }
});

test('биология: организмы, органы, функции и классификация в базе и снимке', () => {
  const db = loadKb();
  try {
    const tables = JSON.parse(readFileSync(new URL('../../Rita/snapshot/kb.json', import.meta.url), 'utf8')).tables;
    for (const name of ['entity', 'fact', 'link']) {
      const order = name === 'entity' ? 'id' : name === 'fact' ? 'id' : 'from_id, to_id, rel';
      assert.deepEqual(tables[name], db.prepare(`SELECT * FROM rita_${name} ORDER BY ${order}`).all().map(row => ({ ...row })));
    }
    const { entity, fact, link } = tables;
    const value = (id, predicate) => fact.find(row => row.subject === id && row.predicate === predicate)?.object;
    const linked = (from, to, rel) => link.some(row => row.from_id === from && row.to_id === to && row.rel === rel);
    const organisms = entity.filter(row => row.kind === 'organism');
    const organs = entity.filter(row => row.kind === 'organ');
    assert.ok(organisms.length >= 20);
    assert.ok(organs.length >= 12);
    assert.equal(entity.filter(row => row.kind === 'kingdom').length, 4);
    assert.ok(entity.filter(row => row.kind === 'system').length >= 4);
    for (const organism of organisms) {
      assert.ok(value(organism.id, 'class'), organism.id);
      assert.ok(value(organism.id, 'type'), organism.id);
      assert.ok(link.some(row => row.from_id === organism.id && row.rel === 'part_of' && entity.some(target => target.id === row.to_id && target.kind === 'kingdom')), organism.id);
      assert.ok(link.some(row => row.from_id === organism.id && row.rel === 'is_a' && entity.some(target => target.id === row.to_id && target.kind === 'class' && target.title_ru.toLowerCase() === value(organism.id, 'class'))), organism.id);
    }
    for (const organ of organs) {
      assert.ok(value(organ.id, 'function'), organ.id);
      assert.ok(link.some(row => row.from_id === organ.id && row.rel === 'part_of' && entity.some(target => target.id === row.to_id && target.kind === 'system')), organ.id);
    }
    assert.equal(value('heart', 'function'), 'перекачивать кровь');
    assert.equal(value('human', 'class'), 'млекопитающие');
    assert.equal(value('oak', 'type'), 'дуб черешчатый');
    for (const [from, to] of [['heart', 'circulatory'], ['lungs', 'respiratory'], ['human', 'animals'], ['oak', 'plants']]) {
      assert.ok(linked(from, to, 'part_of'), `${from} → ${to}`);
    }
    assert.ok(linked('human', 'mammals', 'is_a'));
  } finally {
    db.close();
  }
});

test('повседневное: профессии, транспорт, еда, дом и инструменты в базе и снимке', () => {
  const db = loadKb();
  try {
    const tables = JSON.parse(readFileSync(new URL('../../Rita/snapshot/kb.json', import.meta.url), 'utf8')).tables;
    for (const [name, order] of [['entity', 'id'], ['fact', 'id'], ['link', 'from_id, to_id, rel']]) {
      assert.deepEqual(tables[name], db.prepare(`SELECT * FROM rita_${name} ORDER BY ${order}`).all().map(row => ({ ...row })));
    }
    const { entity, fact, link } = tables;
    const value = (id, predicate) => fact.find(row => row.subject === id && row.predicate === predicate)?.object;
    const linked = (from, to, rel) => link.some(row => row.from_id === from && row.to_id === to && row.rel === rel);
    for (const [kind, minimum] of [['profession', 20], ['vehicle', 12], ['food', 15], ['house_part', 10], ['tool', 12]]) {
      assert.ok(entity.filter(row => row.kind === kind).length >= minimum, kind);
    }
    for (const [kind, predicate] of [['profession', 'place'], ['vehicle', 'type'], ['food', 'category']]) {
      for (const row of entity.filter(item => item.kind === kind)) assert.ok(value(row.id, predicate), row.id);
    }
    for (const row of entity.filter(item => item.kind === 'vehicle')) {
      const targets = { 'наземный': 'land_transport', 'воздушный': 'air_transport', 'водный': 'water_transport' };
      assert.ok(linked(row.id, targets[value(row.id, 'type')], 'part_of'), row.id);
    }
    for (const row of entity.filter(item => item.kind === 'house_part')) {
      assert.ok(linked(row.id, 'house', 'located_in'), row.id);
      assert.ok(linked(row.id, 'house', 'part_of'), row.id);
    }
    assert.equal(value('doctor', 'place'), 'больница');
    assert.equal(value('car', 'type'), 'наземный');
    assert.equal(value('apple', 'category'), 'фрукты');
    for (const [from, to, rel] of [['doctor', 'stethoscope', 'uses'], ['hammer', 'tools', 'part_of'], ['kitchen', 'house', 'part_of']]) {
      assert.ok(linked(from, to, rel), `${from} → ${to}`);
    }
  } finally {
    db.close();
  }
});

test('учёные: открытия, годы и области науки доступны в базе и снимке', () => {
  const db = loadKb();
  try {
    const tables = JSON.parse(readFileSync(new URL('../../Rita/snapshot/kb.json', import.meta.url), 'utf8')).tables;
    for (const [name, order] of [['entity', 'id'], ['fact', 'id'], ['link', 'from_id, to_id, rel']]) {
      assert.deepEqual(tables[name], db.prepare(`SELECT * FROM rita_${name} ORDER BY ${order}`).all().map(row => ({ ...row })));
    }
    const { entity, fact, link } = tables;
    const value = (id, predicate) => fact.find(row => row.subject === id && row.predicate === predicate)?.object;
    const linked = (from, to, rel) => link.some(row => row.from_id === from && row.to_id === to && row.rel === rel);
    const scientists = entity.filter(row => row.kind === 'scientist');
    const discoveries = entity.filter(row => row.kind === 'discovery');
    assert.ok(scientists.length >= 20);
    assert.ok(discoveries.length >= 15);
    for (const scientist of scientists) {
      for (const predicate of ['born', 'died', 'country', 'field']) assert.ok(value(scientist.id, predicate), `${scientist.id}: ${predicate}`);
      assert.ok(link.some(row => row.from_id === scientist.id && row.rel === 'field' && entity.some(target => target.id === row.to_id && target.kind === 'field' && target.title_ru.toLowerCase() === value(scientist.id, 'field'))), scientist.id);
      assert.ok(link.some(row => row.from_id === scientist.id && row.rel === 'discovered' && discoveries.some(target => target.id === row.to_id)), scientist.id);
    }
    for (const discovery of discoveries) {
      assert.ok(value(discovery.id, 'year'), discovery.id);
      assert.ok(link.some(row => row.from_id === discovery.id && row.rel === 'field' && entity.some(target => target.id === row.to_id && target.kind === 'field')), discovery.id);
    }
    for (const [scientist, discovery, year] of [['newton', 'gravity_law', '1687'], ['mendeleev', 'periodic_law', '1869'], ['einstein', 'relativity', '1905']]) {
      assert.ok(linked(scientist, discovery, 'discovered'));
      assert.equal(value(discovery, 'year'), year);
    }
    assert.ok(linked('newton', 'physics', 'field'));
    assert.equal(entity.find(row => row.id === 'gravity_law').title_ru, 'Закон всемирного тяготения');
  } finally {
    db.close();
  }
});
