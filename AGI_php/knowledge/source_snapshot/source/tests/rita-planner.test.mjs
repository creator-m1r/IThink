// Планирование сложной задачи (Rita/brain/reasoning/RitaPlanner.php): порядок, цель через двоеточие, условия с
// цепочкой веток и логикой «и/или», циклы, сопоставление шагов с действиями и командами ядра, признак плана.
// Словарь — из данных Rita/kb/99-brain-plan.sql. Запуск: node --test Rita/tests/rita-planner.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { readFileSync } from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..', '..');
const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

// Один вызов PHP на все случаи: словарь из файла данных, JSON на входе и выходе.
function run(tasks, { bind = false } = {}) {
  const sql = readFileSync(path.join(ROOT, 'Rita/kb/99-brain-plan.sql'), 'utf8');
  const code = `require 'Rita/brain/reasoning/RitaPlanner.php';
    $m = RitaMemory::open(':memory:');
    $m->exec('CREATE TABLE rita_order (tbl VARCHAR(80), version INTEGER, n INTEGER, key_name VARCHAR(40), dir VARCHAR(80), note_ru TEXT, PRIMARY KEY(tbl,version,n))');
    $m->pdo->exec(${JSON.stringify(sql)});
    $v = RitaPlanner::vocab($m);
    $in = json_decode(stream_get_contents(STDIN), true);
    $out = [];
    foreach ($in as $t) {
      $p = RitaPlanner::plan($t, $v);
      ${bind ? "$p = RitaPlanner::bind($p, $v, fn($s) => ['act' => str_contains(mb_strtolower($s), 'сверли') ? 'act:drill' : null]);" : ''}
      $out[] = ['p' => $p, 'signalled' => RitaPlanner::signalled($p), 'text' => RitaPlanner::render($p, $v)];
    }
    echo json_encode($out, JSON_UNESCAPED_UNICODE);`;
  return JSON.parse(execFileSync('php', ['-r', code], { input: JSON.stringify(tasks), encoding: 'utf8' }));
}

const skip = { skip: !hasPhp && 'нет php' };

test('линейная задача с целью через двоеточие: цель не предшественник, шаги по цепочке', skip, () => {
  const [{ p, signalled }] = run(['Почини стол: найди сломанную ножку, потом купи клей, наконец собери стол.']);
  assert.equal(signalled, true);
  assert.equal(p.steps[0].kind, 'goal');
  assert.equal(p.steps[0].text, 'Почини стол');
  assert.deepEqual(p.steps.slice(1).map((s) => s.text), ['Найди сломанную ножку', 'Купи клей', 'Собери стол']);
  assert.deepEqual(p.steps.slice(1).map((s) => s.after), [[], [2], [3]]);
  assert.equal(p.shape, 'linear');
});

test('ветвление: условие, ветки после него, порядок после общего шага', skip, () => {
  const [{ p }] = run(['Сначала найди и открой файл, затем проверь ошибки; если ошибок нет, то сохрани файл, иначе исправь их и проверь снова.']);
  assert.equal(p.shape, 'branching');
  assert.deepEqual(p.steps.map((s) => s.text), [
    'Найди и открой файл', 'Проверь ошибки', 'Ошибок нет', 'Сохрани файл', 'Исправь их и проверь снова',
  ]);
  assert.deepEqual(p.steps[0].after, []);
  assert.deepEqual(p.steps[2].after, [2]);
  assert.deepEqual(p.steps[3].branch, { if: 3, on: true });
  assert.deepEqual(p.steps[4].branch, { if: 3, on: false });
  assert.deepEqual(p.questions, []);
});

test('цепочка «иначе если»: второе условие ветвится от «нет» первого, «иначе» — от последнего', skip, () => {
  const [{ p }] = run(['Если А и Б, то делай X; иначе если В, то делай Y; иначе делай Z.']);
  assert.equal(p.steps[0].kind, 'condition');
  assert.equal(p.steps[0].logic, 'and');
  assert.deepEqual(p.steps[0].parts, ['А', 'Б']);
  assert.deepEqual(p.steps[2].branch, { if: 1, on: false });   // «В» — ветка «нет» первого условия
  assert.deepEqual(p.steps[3].branch, { if: 3, on: true });    // «Y» — при «В»
  assert.deepEqual(p.steps[4].branch, { if: 3, on: false });   // «Z» — иначе
  assert.equal(p.questions.length, 0);
});

test('логика «или» в условии', skip, () => {
  const [{ p }] = run(['Если дождь или снег, то возьми куртку, иначе возьми кепку.']);
  assert.equal(p.steps[0].logic, 'or');
  assert.deepEqual(p.steps[0].parts, ['Дождь', 'снег']);
});

test('цикл: «повтори N раз» и «пока C, повтори X»; условие без «иначе» — вопрос', skip, () => {
  const [a, b, c] = run(['Повтори полировку 3 раза, затем сними фаску.', 'Пока идёт дождь, повтори сверлить отверстия.', 'Если идёт дождь, то возьми зонт, потом выйди.']);
  assert.equal(a.p.shape, 'looping');
  assert.deepEqual(a.p.steps[0].loop, { times: 3 });
  assert.equal(b.p.steps[0].kind, 'loop');
  assert.deepEqual(b.p.steps[0].loop, { while: 'Идёт дождь' });
  assert.equal(b.p.steps[0].text, 'Сверлить отверстия');
  assert.equal(c.p.shape, 'branching');
  assert.ok(c.p.questions.some((q) => /не выполнено/.test(q)));
});

test('признак плана: без порядка, цели или цикла — не план', skip, () => {
  const [ready, narrative, cond, question] = run(['Я пришёл. Я сел.', 'Я пришёл. Я сел. Я устал.', 'Если идёт дождь, то возьми зонт.', 'Сначала найди ключ. Потом открой дверь?']);
  assert.equal(ready.signalled, false);       // два пункта без признака
  assert.equal(narrative.signalled, false);
  assert.equal(cond.signalled, false);        // условие без порядка — у RitaDeduce
  assert.equal(question.signalled, true);     // два шага с порядком — план; вопрос отсекает вызывающий код
  const [single] = run(['Сначала найди ключ.']);
  assert.equal(single.signalled, false);      // один шаг — не план
});

test('сопоставление шагов: действие графа, команда ядра, неизвестное — вопрос', skip, () => {
  const [{ p }] = run(['Сначала сверли отверстие, затем сними фаску, потом найди ножку.'], { bind: true });
  assert.equal(p.steps[0].status, 'act');
  assert.equal(p.steps[0].act, 'act:drill');
  assert.equal(p.steps[1].status, 'kernel');
  assert.equal(p.steps[1].kernel, 'chamfer');
  assert.equal(p.steps[2].status, 'unknown');
  assert.ok(p.questions.some((q) => /Не знаю, как «Найди ножку»/.test(q)));
});

test('пустой ввод и голый маркер — нет шагов, есть вопрос', skip, () => {
  const [empty, marker] = run(['   ', 'Сначала']);
  assert.equal(empty.p.shape, 'empty');
  assert.equal(marker.p.shape, 'empty');
  assert.equal(empty.p.questions.length, 1);
});

test('нумерованный список — каждая строка шаг; задача больше 20 шагов — разбить', skip, () => {
  const [n] = run(['1. Купить доски\n2. Распилить доски\n3. Собрать ящик']);
  assert.deepEqual(n.p.steps.map((s) => s.text), ['Купить доски', 'Распилить доски', 'Собрать ящик']);
  const long = Array.from({ length: 25 }, (_, i) => `шаг номер ${i + 1}`).join('; ');
  const [l] = run([long]);
  assert.equal(l.p.shape, 'too_large');
  assert.equal(l.p.steps.length, 20);
  assert.match(l.p.questions[0], /разбейте/);
});

test('рассказ о способе с «чтобы…» — не план: его запоминает путь обучения', skip, () => {
  const [{ p, signalled }] = run(['Чтобы повесить полку, сначала размечают стену, потом сверлят отверстия, потом вставляют дюбели и наконец вешают полку.']);
  assert.equal(p.shape, 'purpose');
  assert.equal(signalled, false);
});
