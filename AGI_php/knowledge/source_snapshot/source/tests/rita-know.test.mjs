// База знаний из прочитанного (D-393p, E-112): декодер RitaKnow раскладывает факты смысла в сущности, свойства, события
// на шкале времени, утверждения, путь к знанию и сортирует по смыслу и предметной области. Мерило — Rita/exam/know-sort.json.
// Запуск: node --test Rita/tests/rita-know.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-v']).status === 0;
const env = { ...process.env, RITA_AUTOSYNC: 'off' };
const php = (args, extra = {}) => execFileSync('php', args, { encoding: 'utf8', env: { ...env, ...extra }, maxBuffer: 32 * 1024 * 1024 });
const evalSet = (set) => { try { return JSON.parse(php(['Rita/tools/know.php', `--eval=${set}`, '--json'])); } catch (e) { return JSON.parse(e.stdout); } };

test('мерило сортировки: рабочий набор — всё верно', { skip: !hasPhp }, () => {
  const r = evalSet('Rita/exam/know-sort.json');
  assert.equal(r['верно'], r['всего'], JSON.stringify(r.rows.filter((x) => !x.pass).map((x) => [x.text, x.what, x.got])));
});

test('мерило сортировки: бывший отложенный набор не хуже первого прогона (16 из 19)', { skip: !hasPhp }, () => {
  const r = evalSet('Rita/exam/know-sort-2.json');
  assert.ok(r['верно'] >= 16, `верно ${r['верно']} из ${r['всего']}`);
});

test('сортировка детерминирована: тот же текст — те же строки базы; у каждой строки знания названо правило', { skip: !hasPhp }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-know-'));
  try {
    const file = path.join(dir, 'a.txt');
    writeFileSync(file, 'Архимед родился в Сиракузах в 287 году до нашей эры. Он погрузился в ванну и увидел, что вода вылилась через край. Он понял, что тело вытесняет воду. Так Архимед открыл закон выталкивающей силы.');
    const run = () => { const o = JSON.parse(php(['Rita/tools/know.php', file, '--json'])); delete o.sources; return o; };
    const a = run(); const b = run();
    assert.deepEqual(a, b);
    for (const t of ['prop', 'event', 'statement', 'link', 'sort']) for (const row of a[t]) assert.ok(row.rule, `${t}: строка без правила ${JSON.stringify(row)}`);
    for (const t of ['entity', 'prop', 'event', 'statement', 'link']) for (const row of a[t]) assert.equal(row.status, 'session', `${t}: знание из чтения — временная память`);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('в разговоре: прочитанный текст попадает в базу знаний, пересказ идёт с поправками декодера; выключатель guard:know', { skip: !hasPhp }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-know-chat-'));
  try {
    const db = path.join(dir, 'brain.sqlite');
    const say = (text) => php(['Rita/tools/rita-chat.php', `--db=${db}`, '--session=know', '--time=12:00', text], { RITA_MEMORY_DIR: path.join(dir, 'memory') }).trim();
    const q = (sql) => php(['Rita/tools/kb.php', 'q', db, sql]).trim();
    const text = 'Архимед родился в Сиракузах в 287 году до нашей эры. Он был греческим учёным. Так Архимед открыл закон выталкивающей силы.';
    const told = say(`Прочитай текст: ${text}`);
    assert.match(told, /в 287 году до нашей эры/);
    assert.doesNotMatch(told, /эру/);
    assert.match(say('Что открыл Архимед?'), /закон выталкивающей силы/);
    assert.match(q("SELECT attr || '=' || value FROM rita_know_prop WHERE entity = 'ke:архимед' ORDER BY attr"), /born=-287/);
    assert.match(q("SELECT domain FROM rita_know_source"), /dom:science\.physics/);
    q("UPDATE rita_order SET dir = 'off' WHERE tbl = 'guard' AND key_name = 'know'");
    say('Прочитай текст: Пифагор жил в Греции. Он доказал теорему.');
    assert.equal(q('SELECT COUNT(*) FROM rita_know_source'), '1');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

const mindEval = (set, extra = []) => JSON.parse(php(['Rita/tools/mind-eval.php', `--set=${set}`, '--json', ...extra]));

test('разговор по базе знаний: рабочий набор — всё верно, без слоя заметно хуже; бывший отложенный не хуже первого прогона', { skip: !hasPhp }, () => {
  const on = mindEval('Rita/exam/know-talk.json');
  assert.equal(on['оценки']['В'], on['всего'], JSON.stringify(on.rows.filter((r) => r.grade !== 'В').map((r) => [r.id, r.reply])));
  const off = mindEval('Rita/exam/know-talk.json', ['--guard=know_talk:off']);
  assert.ok(off['оценки']['В'] <= on['оценки']['В'] - 5, `без слоя ${off['оценки']['В']}`);
  const held = mindEval('Rita/exam/know-talk-2.json');
  assert.equal(held['уверенно_неверно'], 0);
  assert.ok(held['оценки']['В'] >= 10, `верно ${held['оценки']['В']} из ${held['всего']}`);
});

test('разговор по базе знаний: знание из одного разговора отвечает в другом; вопрос о мире слой не берёт', { skip: !hasPhp }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-know-talk-'));
  try {
    const db = path.join(dir, 'brain.sqlite');
    const say = (session, text) => php(['Rita/tools/rita-chat.php', `--db=${db}`, `--session=${session}`, '--time=12:00', text], { RITA_MEMORY_DIR: path.join(dir, 'memory') }).trim();
    say('a', 'Прочитай текст: Архимед родился в Сиракузах в 287 году до нашей эры. Он был греческим учёным. Однажды Архимед погрузился в ванну и увидел, что вода вылилась через край. Он понял, что тело вытесняет воду. Так Архимед открыл закон выталкивающей силы.');
    const card = say('b', 'Что ты знаешь об Архимеде?');
    assert.match(card, /греческий учёный/); assert.match(card, /287 год до н\. э\./); assert.doesNotMatch(card, /\.\./);
    const pathText = say('b', 'Как он пришёл к закону?');
    assert.match(pathText, /увидел: вода вылилась через край/); assert.match(pathText, /понял: тело вытесняет воду/);
    assert.match(say('b', 'Что гласит закон выталкивающей силы?'), /тело вытесняет воду/);
    assert.doesNotMatch(say('b', 'Что такое вода?'), /Архимед/);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('вывод и сверка: бывший отложенный набор не хуже первого прогона (12 из 15), без уверенно неверных', { skip: !hasPhp }, () => {
  const r = mindEval('Rita/exam/know-infer-2.json');
  assert.ok(r['оценки']['В'] >= 12, `верно ${r['оценки']['В']} из ${r['всего']}`);
});

test('вывод и сверка: сколько прожил, противоречие источников останавливает вывод, современники — трёхзначно', { skip: !hasPhp }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-know-infer-'));
  try {
    const db = path.join(dir, 'brain.sqlite');
    const say = (text) => php(['Rita/tools/rita-chat.php', `--db=${db}`, '--session=i', '--time=12:00', text], { RITA_MEMORY_DIR: path.join(dir, 'memory') }).trim();
    const q = (sql) => php(['Rita/tools/kb.php', 'q', db, sql]).trim();
    say('Прочитай текст: Архимед родился в Сиракузах в 287 году до нашей эры. Архимед умер в 212 году до нашей эры.');
    say('Прочитай текст: Исаак Ньютон родился в Англии в 1643 году. Он был английским физиком.');
    assert.match(say('Сколько лет прожил Архимед?'), /75 лет/);
    assert.match(say('Сколько лет прожил Ньютон?'), /не назван год смерти/);
    assert.match(say('Были ли Архимед и Ньютон современниками?'), /не современники/);
    assert.match(q("SELECT rule || ':' || value FROM rita_know_prop WHERE entity = 'ke:архимед' AND attr = 'lived'"), /infer\.lived:75/);
    say('Прочитай текст: Архимед родился в Сиракузах в 280 году до нашей эры.');
    assert.equal(q("SELECT COUNT(*) FROM rita_know_conflict WHERE subject = 'ke:архимед' AND attr = 'born'"), '1');
    assert.equal(q("SELECT COUNT(*) FROM rita_know_prop WHERE entity = 'ke:архимед' AND attr = 'lived'"), '0');
    const born = say('Когда родился Архимед?');
    assert.match(born, /287/); assert.match(born, /280/); assert.match(born, /В другом источнике/);
    assert.match(say('Сколько лет прожил Архимед?'), /источники расходятся/);
    // Смерть Архимеда и рождение Ньютона достаточно известны без спорного года рождения.
    assert.match(say('Были ли Архимед и Ньютон современниками?'), /не современники/);
    say('Прочитай текст: Исаак Ньютон родился в Англии в 200 году до нашей эры.');
    assert.match(say('Были ли Архимед и Ньютон современниками?'), /источники расходятся/);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('сверка с картиной мира: идея узнаётся как известный закон с формулой, незнакомая — честно новая; бывший отложенный набор не хуже первого прогона', { skip: !hasPhp }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-know-world-'));
  try {
    const db = path.join(dir, 'brain.sqlite');
    const say = (text) => php(['Rita/tools/rita-chat.php', `--db=${db}`, '--session=w', '--time=12:00', text], { RITA_MEMORY_DIR: path.join(dir, 'memory') }).trim();
    const q = (sql) => php(['Rita/tools/kb.php', 'q', db, sql]).trim();
    say('Прочитай текст: Архимед погрузился в ванну и увидел, что вода вылилась через край. Он понял, что тело вытесняет воду. Так Архимед открыл закон выталкивающей силы.');
    say('Прочитай текст: Дмитрий Менделеев родился в Тобольске в 1834 году. В 1869 году Менделеев открыл периодический закон.');
    assert.match(q("SELECT b || ' ' || rule FROM rita_know_link WHERE rel = 'same_as'"), /law:archimedes law\.terms/);
    const law = say('Что гласит закон выталкивающей силы?');
    assert.match(law, /тело вытесняет воду/); assert.match(law, /закон Архимеда: F_b = rho\*g\*V/);
    assert.match(say('Какая формула у периодического закона?'), /новое для меня знание/);
  } finally { rmSync(dir, { recursive: true, force: true }); }
  const held = mindEval('Rita/exam/know-world-2.json');
  assert.equal(held['уверенно_неверно'], 0);
  assert.ok(held['оценки']['В'] >= 5, `верно ${held['оценки']['В']} из ${held['всего']}`);
});
