// Анализ (Rita/brain/competences/math/RitaCalculus.php, D-239l): производная, первообразная и интеграл, предел, исследование
// функции — в разговоре, с ходом решения; каждый ответ проверен независимо (разностное отношение, производная
// первообразной, метод Симпсона, значения рядом), иначе — честный отказ.
// Запуск: node --test Rita/tests/rita-calculus.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import { fillHelper } from '../tools/fill-client.mjs';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const skip = !hasPhp && 'нет php с pdo_sqlite';

test('анализ в разговоре: производная, интеграл, предел, исследование; честный отказ', { skip, timeout: 600000 }, async () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-calc-'));
  const h = fillHelper(path.join(dir, 'brain.sqlite'), { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') });
  let n = 0;
  const say = async (text) => (await h('rita', { text, session: `c${n++}` })).reply;
  try {
    // Производная — правила и сверка с разностным отношением.
    assert.match(await say('Найди производную x^3 - 2x + 5'), /^Ответ: \(x\^3 − 2x \+ 5\)' = 3x\^2 − 2\. Решение: .*сверка с разностным отношением/u);
    assert.match(await say('Найди производную sin(2x)'), /= 2cos\(2x\)\./u, 'сложная функция');
    assert.match(await say('Найди производную sqrt(x^2 + 1)'), /= x\/√\(x\^2 \+ 1\)\./u, 'множитель 2 сокращён');
    assert.match(await say('Найди производную e^(3x)'), /= 3e\^\(3x\)\./u, 'e — число');
    assert.match(await say('Найди производную arcsin(x)'), /= 1\/√\(1 − x\^2\)\./u, 'без цифр в вопросе');
    // Первообразная — проверка производной; определённый — Ньютон — Лейбниц и Симпсон.
    assert.match(await say('Найди интеграл x^2 dx'), /^Ответ: ∫ x\^2 dx = x\^3\/3 \+ C\. Решение: .*производная первообразной/u);
    assert.match(await say('Найди интеграл 1/x dx'), /= ln\|x\| \+ C\./u);
    assert.match(await say('Найди интеграл sin(2x) dx'), /= −cos\(2x\)\/2 \+ C\./u, 'линейная замена');
    assert.match(await say('Вычисли интеграл от 0 до pi sin(x) dx'), /^Ответ: ∫ от 0 до π sin\(x\) dx = 2\. Решение: .*Симпсона/u);
    assert.match(await say('Вычисли интеграл от 1 до 2 1/x dx'), /= ln\(2\) ≈ 0,693147\./u);
    // Предел — подстановка, Лопиталь (0/0, ∞/∞, 0·∞), степени на бесконечности, бесконечный.
    assert.match(await say('Найди предел (x^2 - 1)/(x - 1) при x -> 1'), /= 2\. Решение: .*Лопиталя/u);
    assert.match(await say('Найди предел sin(x)/x при x -> 0'), /= 1\./u);
    assert.match(await say('Найди предел x*ln(x) при x -> 0'), /= 0\./u, '0·∞ — дробью');
    assert.match(await say('Найди предел x^2/e^x при x -> inf'), /= 0\./u);
    assert.match(await say('Найди предел (2x^2 + 1)/(x^2 - 3) при x -> inf'), /= 2\./u);
    assert.match(await say('Найди предел 1/x при x -> 0'), /не существует \(слева −∞, справа \+∞\)/u);
    // Исследование: знак производной, экстремумы; наибольшее и наименьшее на отрезке.
    assert.match(await say('Найди промежутки возрастания и убывания функции x^3 - 3x'),
      /^Ответ: возрастает на \(−∞; −1\), \(1; \+∞\); убывает на \(−1; 1\); максимум в x = −1, f = 2; минимум в x = 1, f = −2\./u);
    assert.match(await say('Найди наибольшее и наименьшее значение функции x^3 - 3x на отрезке [0; 2]'), /^Ответ: наибольшее значение 2 при x = 2; наименьшее −2 при x = 1\./u);
    // Чего не умеет — честно, без чужого разбора.
    assert.match(await say('Найди интеграл e^(x^2) dx'), /^Такую задачу анализа я пока не умею решать: первообразная/u);
    assert.match(await say('Вычисли интеграл от -1 до 1 1/x dx'), /несобственный/u, 'разрыв на отрезке');
  } finally { h.close(); rmSync(dir, { recursive: true, force: true }); }
});
