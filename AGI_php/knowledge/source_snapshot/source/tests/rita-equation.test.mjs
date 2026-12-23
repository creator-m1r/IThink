// Универсальный решатель уравнений (Rita/brain/competences/math/RitaEquation.php, D-233l): таблица алгоритмов rita_eq_algo
// принимается проверкой Rita/tools/equation-check.php (все тесты строк верны, решение — миллисекунды); посторонние корни
// убирает подстановка в исходное уравнение, даже если строка таблицы ошиблась; Рита отвечает на уравнения в разговоре.
// Запуск: node --test Rita/tests/rita-equation.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync, mkdirSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import { fillHelper } from '../tools/fill-client.mjs';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const skip = !hasPhp && 'нет php с pdo_sqlite';

function check(dir, extra = []) {
  const r = spawnSync('php', ['Rita/tools/equation-check.php', `--db=${path.join(dir, 'brain.sqlite')}`, '--json', ...extra],
    { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') } });
  return { code: r.status, out: JSON.parse(r.stdout.trim().split('\n').pop()) };
}

test('таблица алгоритмов: все тесты строк верны, решение быстрее 50 мс', { skip }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-eq-'));
  try {
    const { code, out } = check(dir);
    assert.equal(code, 0, JSON.stringify(out.report.filter((x) => !x.ok)));
    assert.ok(out.rows >= 8 && out.total >= 19, `строк ${out.rows}, тестов ${out.total}`);
    assert.equal(out.fail, 0);
    assert.ok(out.max_ms < 50, `самое долгое ${out.max_ms} мс`);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('ошибочная строка таблицы: посторонний корень убран проверкой, неверный тест — отказ приёмки', { skip }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-eq-'));
  try {
    // Строка исполнителя раньше эталонной: «корень» 0 у линейного уравнения — неверно, проверка подстановкой его отбросит.
    mkdirSync(path.join(dir, 'memory', 'bad'), { recursive: true });
    writeFileSync(path.join(dir, 'memory', 'bad', 'eq.sql'), `REPLACE INTO rita_eq_algo (id, n, title, recognize, steps, example, tests, status, source) VALUES
  ('bad_linear', 105, 'ошибочный', 'form = poly and deg = 1', 'root 0', '2x = 4', '2x = 4 => 2', 'candidate', 'test'),
  ('lazy_cubic', 305, 'ленивый', 'form = poly and deg = 3', 'none корней нет', 'x^3 = 8', 'x^3 = 8 => 2', 'candidate', 'test');\n`);
    const { code, out } = check(dir, ['--id=bad_linear']);
    assert.equal(code, 1, 'тест строки не сошёлся — строка не принимается');
    const row = out.report.find((x) => x.id === 'bad_linear');
    assert.equal(row.ok, false);
    assert.equal(row.got, '2', 'корень 0 отброшен подстановкой, верный найден сверкой — неверного ответа нет');
    // «Корней нет» у многочлена сверяется с полным поиском корней: ответ верен, а строка всё равно не принимается.
    const lazy = check(dir, ['--id=lazy_cubic']);
    assert.equal(lazy.code, 1);
    const l = lazy.out.report.find((x) => x.id === 'lazy_cubic');
    assert.equal(l.got, '2', 'ответ исправлен сверкой');
    assert.ok(l.warn.some((w) => w.startsWith('неполный ответ')), JSON.stringify(l));
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('Рита решает уравнения в разговоре: квадратное, биквадратное, модуль, корень, дробь, без корней', { skip }, async () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-eq-'));
  const h = fillHelper(path.join(dir, 'brain.sqlite'), { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') });
  let n = 0;
  const say = async (text) => (await h('rita', { text, session: `e${n++}` })).reply;
  try {
    assert.match(await say('Реши уравнение x^2 - 5x + 6 = 0'), /^Ответ: x = 2; x = 3\./u);
    assert.match(await say('Реши x^4 - 5x^2 + 4 = 0'), /^Ответ: x = -2; x = -1; x = 1; x = 2\./u);
    assert.match(await say('Реши |x - 3| = 5'), /^Ответ: x = -2; x = 8\./u);
    assert.match(await say('Реши уравнение √(x + 3) = x − 3'), /^Ответ: x = 6\./u);
    assert.match(await say('Реши 6/x = 2'), /^Ответ: x = 3\./u);
    assert.match(await say('Реши уравнение 2х + 3 = 11'), /^Ответ: x = 4\./u, 'русская «х» — та же переменная');
    assert.match(await say('Реши x^2 + 1 = 0'), /^Действительных корней нет/u);
    assert.match(await say('Реши x^2 = 2'), /^Ответ: x = −√2 ≈ −1,414214; x = √2 ≈ 1,414214\./u, 'иррациональный корень — точно и приближённо');
    assert.match(await say('Реши x^2 - x - 1 = 0'), /^Ответ: x = \(1 − √5\)\/2 ≈ −0,618034; x = \(1 \+ √5\)\/2 ≈ 1,618034\./u);
    assert.match(await say('Реши x^5 - x - 1 = 0'), /^Ответ: x ≈ 1,167304\./u, 'высокая степень — численно');
    assert.doesNotMatch(await say('Реши |x| = x'), /любое/u, 'решение — промежуток x ≥ 0, не «любое число»');
    // Показательные и логарифмические (D-235l): замена t = rˣ, потенцирование; область определения — подстановкой.
    assert.match(await say('Реши уравнение 2^x = 8'), /^Ответ: x = 3\./u, 'не «2 ^ 8 = 256»: буква не выпадает');
    assert.match(await say('Реши уравнение 4^x - 3*2^x + 2 = 0'), /^Ответ: x = 0; x = 1\./u);
    assert.match(await say('Реши уравнение 2^x = 3'), /^Ответ: x = log_2\(3\) ≈ 1,584963\./u);
    assert.match(await say('Реши уравнение log2(x) + log2(x - 2) = 3'), /^Ответ: x = 4\./u, 'x = −2 вне области определения');
    // Чего не умеет — честно и с причиной, без чужого разбора и без падения.
    assert.match(await say('Реши уравнение x^2 + px + 6 = 0'), /^Ответ: при p < −2√6: D > 0 — два корня/u, 'параметр — куски по p (D-237l)');
    assert.match(await say('Реши уравнение x^3 + a*x = 1'), /^Такое уравнение я пока не умею решать: с параметром пока решаю уравнения первой и второй степени/u);
    assert.match(await say('Реши уравнение 2^x = 3^x'), /^Такое уравнение я пока не умею решать: разные основания/u);
    // Неравенства любой степени и системы — ядром сознания с проверкой.
    assert.match(await say('Реши неравенство x^3 - x > 0'), /^Ответ: x ∈ \(−1; 0\) ∪ \(1; \+∞\)/u);
    assert.match(await say('Реши неравенство x^4 - 5x^2 + 4 <= 0'), /^Ответ: x ∈ \[−2; −1\] ∪ \[1; 2\]/u);
    assert.match(await say('Реши систему x + y = 5, x - y = 1'), /^Ответ: x = 3, y = 2/u);
    // Тригонометрические — серии корней (D-236l).
    assert.match(await say('Реши уравнение sin(x) = 1/2'), /^Ответ: x = π\/6 \+ 2πn; x = 5π\/6 \+ 2πn, n ∈ ℤ\./u);
    assert.match(await say('Реши уравнение cos(x) = 1/2'), /^Ответ: x = ±π\/3 \+ 2πn, n ∈ ℤ\./u);
    assert.match(await say('Реши уравнение sin(x) + cos(x) = 1'), /^Ответ: x = 2πn; x = π\/2 \+ 2πn, n ∈ ℤ\./u);
    // С параметром (D-237l): ответ кусками по значениям параметра и промежутками на вопрос «при каких a».
    assert.match(await say('Реши уравнение a·x = 2 относительно x'), /^Ответ: при a ≠ 0: x = 2\/a; при a = 0: 0·x = 2 — корней нет\. Решение: .*нули коэффициента/u);
    assert.match(await say('Реши уравнение (a - 1)x = a^2 - 1'), /^Ответ: при a ≠ 1: x = a \+ 1; при a = 1: 0·x = 0 — x любое число\./u, 'общий множитель сокращён');
    assert.match(await say('При каких a уравнение x^2 + 2x + a = 0 имеет два корня?'), /^Ответ: a ∈ \(−∞; 1\)\. Решение: .*дискриминант D = b² − 4ac = −4a \+ 4/u);
    assert.match(await say('При каких a уравнение a*x^2 + 2x + 1 = 0 имеет один корень?'), /^Ответ: a ∈ \{0\} ∪ \{1\}\./u, 'при a = 0 — линейное');
    assert.match(await say('При каких a уравнение x^2 - a*x + 4 = 0 имеет корни?'), /^Ответ: a ∈ \(−∞; −4\] ∪ \[4; \+∞\)\./u);
    // Неравенства любого вида и нелинейные системы (D-238l).
    assert.match(await say('Реши неравенство (x - 1)/(x + 2) >= 0'), /^Ответ: x ∈ \(−∞; −2\) ∪ \[1; \+∞\)\. Решение: .*границы области определения: x = −2/u);
    assert.match(await say('Реши неравенство |x - 3| < 2'), /^Ответ: x ∈ \(1; 5\)\./u);
    assert.match(await say('Реши неравенство log2(x) < 3'), /^Ответ: x ∈ \(0; 8\)\./u, 'область определения x > 0');
    assert.match(await say('Реши неравенство sqrt(x + 2) > x'), /^Ответ: x ∈ \[−2; 2\)\./u);
    assert.match(await say('Реши неравенство sin(x) > 0'), /^Такое неравенство я пока не умею решать: тригонометрические/u);
    assert.match(await say('Реши систему x + y = 5, xy = 6'), /^Ответ: \(x; y\) = \(2; 3\), \(3; 2\)\./u, '«систему» — не буква y');
    assert.match(await say('Реши систему x^2 + y^2 = 25, x^2 - y^2 = 7'), /^Ответ: \(x; y\) = \(−4; −3\), \(−4; 3\), \(4; −3\), \(4; 3\)\./u);
    assert.match(await say('Реши систему xy = 6, x^2 + y^2 = 13'), /^Ответ: \(x; y\) = \(−3; −2\), \(−2; −3\), \(2; 3\), \(3; 2\)\./u);
  } finally { h.close(); rmSync(dir, { recursive: true, force: true }); }
});
