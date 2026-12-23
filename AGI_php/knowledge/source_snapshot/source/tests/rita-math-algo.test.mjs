// Математическое мышление через цепочку алгоритмов (Rita/brain/competences/math/RitaMathAlgo.php, Rita/docs/33-MATH-ALGO.md, D-237p):
// распознавание → рамка задачи → алгоритм точными дробями → ход решения словами; «почему» — причина правила и следствие.
// Запуск: node --test Rita/tests/rita-math-algo.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { mkdtempSync, readFileSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import { fillHelper } from '../tools/fill-client.mjs';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const skip = !hasPhp && 'нет php с pdo_sqlite';

function brain() {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-mathalgo-'));
  const env = { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') };
  const h = fillHelper(path.join(dir, 'brain.sqlite'), env);
  let n = 0;
  return { dir, env, say: async (text) => (await h('rita', { text, session: `m${n++}` })).reply, done: () => { h.close(); rmSync(dir, { recursive: true, force: true }); } };
}

test('рамки: ответ верный, у каждого ответа есть ход решения словами', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    const cases = [
      ['Найди площадь прямоугольника со сторонами 20 и 6.', /^Площадь равна 120\. Решение: Это задача на площадь прямоугольника; Правило: площадь прямоугольника равна произведению его сторон; Беру из условия числа 20, 6; 20 · 6 = 120\.$/],
      ['Чему равен периметр прямоугольника со сторонами 30 и 39?', /^Периметр равен 138\. Решение: .*2 · \(30 \+ 39\) = 138\.$/],
      ['Найди среднее арифметическое чисел 7, 12 и 17.', /^Среднее равно 12\. Решение: .*\(7 \+ 12 \+ 17\) \/ 3 = 12\.$/],
      ['Найди 4/5 от 50.', /^Получится 40\. Решение: .*0,8 · 50 = 40\.$/],
      ['Найди наибольший общий делитель чисел 24 и 18.', /^Наибольший общий делитель равен 6\./],
      ['Найди наименьшее общее кратное чисел 4 и 6.', /^Наименьшее общее кратное равно 12\./],
      ['Цена 60 рублей выросла на 10 процентов. Сколько стала стоить?', /^Стало 66\./],
      ['Цена 80 рублей снизилась на 25 процентов. Сколько стала стоить?', /^Стало 60\./],
      ['Цена товара составляла 175 рублей. После снижения на 8% цена стала меньше. Какова новая цена?', /^Стало 161\./],
      ['Цена 100 рублей выросла на 10%. Сколько стала стоить?', /^Стало 110\./],
      ['Конфеты разделили в отношении 5 к 2. Всего 21 конфета. Сколько получила вторая часть?', /^Вторая часть равна 6\./],
      ['Машина едет со скоростью 20 километров в час. Сколько километров она проедет за 2 часа?', /^Путь равен 40 километров\./],
      ['За сколько часов поезд проедет 280 километров, если его скорость 40 километров в час?', /^Времени понадобится 7 часов\./],
      ['Какая скорость, если за 3 часа проехали 150 километров?', /^Скорость равна 50\./],
      ['Сколько сантиметров в 10 метрах?', /^Получится 1000 сантиметров\. Решение: .*1 метр = 100 сантиметров; 10 · 100 = 1000\.$/],
      ['Сколько минут в 6 часах?', /^Получится 360 минут\./],
      ['Сколько граммов в 3 килограммах?', /^Получится 3000 граммов\./],
      ['В магазин привезли 41 ящик, в каждом по 2 яблока. Продали 73 яблока. Сколько яблок осталось?', /^Осталось 9\./],
    ];
    for (const [q, re] of cases) assert.match(await b.say(q), re, q);
  } finally { b.done(); }
});

test('«почему»: после хода решения — причина правила и следствие из него; без просьбы — коротко', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    const why = await b.say('Объясни, почему так: найди площадь прямоугольника со сторонами 20 и 6.');
    assert.match(why, /Почему так: площадь показывает, сколько единичных квадратов/);
    assert.match(why, /Отсюда: если одну сторону увеличить вдвое, площадь тоже вырастет вдвое\.$/);
    assert.ok(!/Почему так/.test(await b.say('Найди площадь прямоугольника со сторонами 20 и 6.')), 'без просьбы причина не навязывается');
  } finally { b.done(); }
});

test('прежняя математика и законы не затронуты: арифметика, уравнение, задача о предметах, давление', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    assert.match(await b.say('Сколько будет семь умножить на восемь?'), /56/);
    assert.match(await b.say('Реши уравнение 3x + 4 = 19'), /5/);
    assert.match(await b.say('У Маши было 5 яблок, она отдала 2. Сколько яблок осталось?'), /^Осталось 3 яблока/);
    assert.match(await b.say('Какое давление, если сила 100 Н, а площадь 2 м²?'), /^Давление — 50 Па\./, 'м² — не «квадрат»: закон физики не перехватывается рамкой площади квадрата');
    assert.ok(!/Решение: Это задача на/.test(await b.say('Найди 20 процентов от 40')), 'процент «от» остаётся прежнему разбору');
    assert.match(await b.say('Найди 20 процентов от 40'), /8/);
  } finally { b.done(); }
});

test('честность: нет нужных чисел или единиц — не выдумывает; ноль в делителе назван; нецелое — НОД не считает', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    for (const q of ['Найди площадь прямоугольника.', 'Сколько метров в 10 метрах?', 'Найди наибольший общий делитель чисел 2,5 и 10.']) {
      const r = await b.say(q);
      assert.ok(!/^Площадь равна|^Получится|^Наибольший общий делитель равен/.test(r), `${q} → ${r}`);
    }
    assert.match(await b.say('Какая скорость, если за 0 часов проехали 150 километров?'), /ноль|делить|Не /i);
  } finally { b.done(); }
});

test('цепочка этапов видна в следе мышления: распознавание, классификация, алгоритм', { skip, timeout: 300000 }, () => {
  const b = brain();
  try {
    const run = spawnSync('php', ['Rita/tools/rita-chat.php', `--db=${path.join(b.dir, 't.sqlite')}`, '--session=t1', '--json', 'Сколько сантиметров в 10 метрах?'], { encoding: 'utf8', env: b.env });
    const r = JSON.parse(run.stdout);
    const algos = (r.trace?.steps ?? r.trace ?? []).map((s) => s.algo ?? '').join(' ');
    for (const stage of ['mathalgo.recognize@1', 'mathalgo.classify@1', 'mathalgo.run@1']) assert.ok(algos.includes(stage), `в следе нет ${stage}: ${algos}`);
    assert.equal(r.claims[0].kind, 'math_result');
    assert.deepEqual(r.defects, []);
  } finally { b.done(); }
});

test('данные: у каждой рамки правило, причина, следствие, пример; пример решается и даёт число; единицы и слова заполнены', { skip, timeout: 300000 }, async () => {
  const sql = readFileSync('Rita/kb/99-brain-mathalgo.sql', 'utf8');
  const Q = "'((?:[^']|'')*)'";
  const frames = [...sql.matchAll(new RegExp(`\\(${Q},\\s*(\\d+),\\s*${Q},\\s*${Q},\\s*(\\d+),\\s*${Q},\\s*${Q},\\s*${Q},\\s*${Q},\\s*${Q},\\s*${Q},\\s*${Q},\\s*${Q}\\)`, 'g'))];
  assert.ok(frames.length >= 17, `рамок: ${frames.length}`);
  const b = brain();
  try {
    for (const f of frames) {
      const [, id, , , , , , , , , rule, cause, effect, example] = f;
      assert.ok(rule.length > 20 && cause.length > 20 && effect.length > 10, `рамка ${id}: правило, причина и следствие должны быть сказаны`);
      const r = await b.say(example.replace(/''/g, "'"));
      assert.match(r, /Решение: Это задача на/, `пример рамки ${id} не распознан: ${r}`);
    }
  } finally { b.done(); }
  const count = (tbl) => [...sql.matchAll(new RegExp(`\\('${tbl.replace('.', '\\.')}', 1,`, 'g'))].length;
  assert.ok(count('mathalgo.unit') >= 20 && count('mathalgo.say') === 3 && count('mathalgo.explain') >= 3);
  assert.ok(sql.includes("'kind = math_why', 'out:math_why'") && /\b8915\b/.test(sql) && 8915 % 10 === 5, 'ветка math_why с цифрой исполнителя 5');
});
