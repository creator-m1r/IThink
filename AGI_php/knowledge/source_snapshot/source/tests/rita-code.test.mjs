// Компетенция «Программирование» (Rita/docs/48-COMPETENCES.md, D-267v): Рита пишет проекты по описанию на Python,
// JavaScript и PHP из одной записи сущностей. Экзамен — вся библиотека алгоритмов и структур на каждом языке; проекты
// по описанию — синтаксис и тесты проходят, программа работает из командной строки; понимание не тянет лишних сущностей;
// непонятное — вопрос, а не выдумка; область навыка в базе — только свои таблицы.
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { mkdtempSync, rmSync, readdirSync, writeFileSync, existsSync, readFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';

const sandbox = mkdtempSync(join(tmpdir(), 'rita-code-'));
const env = { ...process.env, RITA_CODE_SANDBOX: sandbox };
const code = (...args) => execFileSync('php', ['Rita/tools/code.php', ...args, '--db=:memory:'], { encoding: 'utf8', env, maxBuffer: 1 << 24, timeout: 300000 });
const json = (...args) => JSON.parse(code(...args, '--json'));
const LANGS = ['python', 'javascript', 'php'];

test.after(() => rmSync(sandbox, { recursive: true, force: true }));

const has = (bin) => { try { execFileSync('/bin/sh', ['-c', `command -v ${bin}`]); return true; } catch { return false; } };
const STRICT = [['cpp', 'c++'], ['swift', 'swiftc'], ['c', 'cc']].filter(([, bin]) => has(bin)).map(([l]) => l);
const MIN_WRITTEN = { cpp: 60, swift: 60, c: 35 };

test('экзамен: вся библиотека на каждом языке — синтаксис верен, тесты проходят', () => {
  const r = json('exam', `--lang=${LANGS.join(',')}`);
  for (const lang of LANGS) {
    assert.ok(r[lang].syntax_ok, `${lang}: ${JSON.stringify(r[lang].syntax)}`);
    assert.ok(r[lang].tests_ok, `${lang}: упали ${r[lang].failed.join('; ')}\n${r[lang].out}`);
    assert.ok(r[lang].passed >= 58, `${lang}: прошло ${r[lang].passed}`);
    assert.deepEqual(r[lang].errors, []);
  }
});

test('строгие языки (C++, Swift, C): обобщённые структуры, вывод типов, честный пропуск незаписываемого', { skip: STRICT.length === 0 && 'нет компиляторов' }, () => {
  const r = json('exam', `--lang=${STRICT.join(',')}`);
  for (const lang of STRICT) {
    assert.ok(r[lang].syntax_ok, `${lang}: ${JSON.stringify(r[lang].syntax).slice(0, 800)}`);
    assert.ok(r[lang].tests_ok, `${lang}: упали ${r[lang].failed.join('; ')}\n${r[lang].out.slice(0, 1500)}`);
    assert.ok(r[lang].written >= MIN_WRITTEN[lang], `${lang}: записано ${r[lang].written}`);
    assert.ok(r[lang].passed >= 50, `${lang}: прошло ${r[lang].passed}`);
  }
  if (r.swift) assert.ok('hash_table' in r.swift.unsupported, 'Swift: чтение таблицы, которое может быть nil, со счётом — отмечено');
  if (r.c) assert.ok('stack' in r.c.unsupported && 'dijkstra' in r.c.unsupported, 'C: классы и таблицы — «не записать»');
});

for (const lang of LANGS) {
  test(`проект по описанию на ${lang}: четыре слоя, тесты, работа из командной строки`, () => {
    const r = json('make', 'Учёт книг: название, автор, год, прочитана. Поиск, сортировка по году, отметка прочитанных', `--lang=${lang}`);
    assert.equal(r.understood.entity.id, 'book');
    assert.deepEqual(r.understood.fields.map((f) => `${f.name}:${f.type}`), ['title:str', 'author:str', 'year:int', 'read:bool']);
    assert.deepEqual(r.plan.modules.map((m) => m.name), ['book', 'book_repository', 'book_service', 'main']);
    const p = r.projects[0];
    assert.ok(p.check.syntax_ok, JSON.stringify(p.check.syntax));
    assert.ok(p.check.tests_ok, p.check.out);
    assert.ok(p.check.passed >= 12, 'тесты службы и тест SQL на SQLite');
    for (const f of ['sql/schema.mysql.sql', 'sql/schema.sqlite.sql', 'sql/queries.sql', 'tests/test.sql']) assert.ok(existsSync(join(p.dir, f)), f);
    assert.match(readFileSync(join(p.dir, 'sql/queries.sql'), 'utf8'), /`read`/, 'служебное слово MySQL — в обратных кавычках');
    const run = (...a) => execFileSync('/bin/sh', ['-c', `${{ python: 'python3 src/main.py', javascript: 'node src/main.js', php: 'php src/main.php' }[lang]} ${a.map((x) => `'${x}'`).join(' ')}`], { cwd: p.dir, encoding: 'utf8' });
    run('add', 'title=Война и мир', 'author=Толстой', 'year=1869');
    run('add', 'title=Мастер и Маргарита', 'author=Булгаков', 'year=1967', 'read=да');
    assert.match(run('find', 'мастер'), /Мастер и Маргарита/);
    assert.match(run('done', '1'), /отмечено/);
    const sorted = run('sort', 'year').trim().split('\n');
    assert.match(sorted[0], /Война и мир/);
    assert.match(run('list'), /прочитана: да[\s\S]*прочитана: да/);
  });
}

test('алгоритмы по описанию: нужные сущности, без лишних', () => {
  const pick = (ask) => { const u = json('think', ask).understood; return [...u.algos, ...u.structs].sort(); };
  assert.deepEqual(pick('двоичное дерево поиска'), ['bst']);
  assert.deepEqual(pick('двоичный поиск'), ['binary_search']);
  assert.deepEqual(pick('Алгоритм Дейкстры и обход графа в ширину'), ['bfs', 'dijkstra']);
  assert.deepEqual(pick('Посчитать НОД и НОК, проверить простое число'), ['gcd', 'is_prime', 'lcm']);
  // Слова полей и действий над записями — не алгоритмы.
  assert.deepEqual(pick('менеджер задач: название, приоритет, выполнена'), []);
  assert.deepEqual(pick('Список контактов с полями имя, телефон'), []);
  // Вид без названия — выбор по умолчанию с причиной.
  const plan = json('think', 'Отсортируй список чисел').plan;
  assert.deepEqual(plan.algos, ['merge_sort']);
  assert.ok(plan.reasons.some((r) => r.rule === 'sort_default'));
});

test('непонятное — вопрос, а не выдуманный проект', () => {
  const r = json('make', 'Напиши что-нибудь интересное');
  assert.deepEqual(r.projects, []);
  assert.equal(r.plan.modules.length, 0);
  assert.match(r.questions[0], /Не поняла/);
});

test('незнакомое поле — имя по звучанию и вопрос; язык по просьбе', () => {
  const r = json('think', 'учёт стеллажей на javascript: номер, этаж');
  assert.deepEqual(r.understood.langs, ['javascript']);
  assert.equal(r.understood.entity.id, 'stellazh');
  assert.ok(r.plan.questions.some((q) => /по звучанию/.test(q)));
});

test('область навыка: файлы компетенции пишут только в свои таблицы', () => {
  const out = execFileSync('php', ['-r', `
    require 'Rita/brain/core/RitaCompetence.php';
    $bad = [];
    foreach (glob('Rita/brain/competences/code/kb/*.sql') as $f) foreach (RitaCompetence::foreignTables(file_get_contents($f), ['rc_code_']) as $t) $bad[] = basename($f) . ':' . $t;
    echo json_encode(['bad' => $bad, 'probe' => RitaCompetence::foreignTables('REPLACE INTO rita_concept (id) VALUES (1)', ['rc_code_'])]);
  `], { encoding: 'utf8' });
  const r = JSON.parse(out);
  assert.deepEqual(r.bad, []);
  assert.deepEqual(r.probe, ['rita_concept'], 'чужая таблица замечается');
  assert.ok(readdirSync('Rita/brain/competences/code/kb').length >= 10);
});

test('3D в браузере: гонка и просмотрщик модели по параметрам руководителя; отказ вне пределов', () => {
  const spec = join(sandbox, 'spec.json');
  writeFileSync(spec, JSON.stringify({ title: 'Проверка', laps: 2, opponents: 2 }));
  const race = json('game', `--spec=${spec}`);
  assert.deepEqual(race.errors, []);
  assert.ok(race.project.check.syntax_ok && race.project.check.tests_ok, race.project.check.out);
  assert.ok(race.project.files.includes('index.html') && race.project.files.includes('src/render.js'));
  writeFileSync(spec, JSON.stringify({ object: 'rocket', color: [0.9, 0.9, 0.9] }));
  const model = json('game', `--spec=${spec}`, '--arch=model3d');
  assert.ok(model.project.check.tests_ok, model.project.check.out);
  assert.match(readFileSync(join(model.project.dir, 'src/viewer.js'), 'utf8'), /requestAnimationFrame\(frame\)/);
  writeFileSync(spec, JSON.stringify({ laps: 99, wings: 2 }));
  const bad = json('game', `--spec=${spec}`);
  assert.equal(bad.project, null);
  assert.ok(bad.errors.some((e) => /laps/.test(e)) && bad.errors.some((e) => /wings/.test(e)));
});

test('сверка указаний руководителя: цвет словами, дом с деревьями, небо по картине мира', () => {
  const spec = join(sandbox, 'review.json');
  writeFileSync(spec, JSON.stringify({ object: 'house', color: [0.8, 0, 0.2], sky_top: [0.5, 0.9, 1], sky_horizon: [0.3, 0.7, 1] }));
  const notes = json('review', 'Основной цвет — светло-коричневый. Дом с деревьями на поляне.', `--spec=${spec}`).map((n) => n.param);
  assert.ok(notes.includes('color') && notes.includes('object') && notes.includes('sky_top'), notes.join(','));
});

test('картина: контейнер сущности — состав, потоки, параметры, связь с картиной мира', () => {
  const k = json('know', 'телефон');
  assert.ok(k.parts.some((p) => /аккумулятор/.test(p)) && k.parts.some((p) => /процессор/.test(p)));
  assert.ok(k.world.some((w) => w.id === 'obj:smartphone'));
  const g = json('know', 'графический конвейер');
  assert.ok(g.parts.length >= 4 && (g.facts.how || []).length >= 1);
});
