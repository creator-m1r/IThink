// Комбинаторика, прогрессии, статистика, вероятность (Rita/brain/competences/math/RitaDiscrete.php, D-240l): точные числа,
// сверка перебором (выборки, исходы кубиков и монет, урна) и счётом подряд (прогрессии); в разговоре с ходом решения.
// Запуск: node --test Rita/tests/rita-discrete.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import { fillHelper } from '../tools/fill-client.mjs';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const skip = !hasPhp && 'нет php с pdo_sqlite';

test('дискретная математика в разговоре: факториал, сочетания, прогрессии, статистика, вероятность', { skip, timeout: 600000 }, async () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-disc-'));
  const h = fillHelper(path.join(dir, 'brain.sqlite'), { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') });
  let n = 0;
  const say = async (text) => (await h('rita', { text, session: `d${n++}` })).reply;
  try {
    assert.match(await say('Чему равно 5!'), /^Ответ: 5! = 120\./u);
    assert.match(await say('Найди 25!'), /= 15 511 210 043 330 985 984 000 000\./u, 'большое целое точно');
    assert.match(await say('Сколько сочетаний из 10 по 3?'), /^Ответ: 120\. Решение: сочетания/u);
    assert.match(await say('Сколькими способами можно расставить 5 книг на полке?'), /^Ответ: 120\. Решение: .*сверка перебором/u);
    assert.match(await say('Сколькими способами можно выбрать 3 человека из 8?'), /^Ответ: 56\./u);
    assert.match(await say('Сколькими способами можно выбрать старосту и его заместителя из 25 учеников?'), /^Ответ: 600\. Решение: размещения/u, 'две должности — порядок важен');
    assert.match(await say('Найди сумму первых 10 членов арифметической прогрессии 2, 5, 8'), /^Ответ: S_10 = 155\. Решение: по первым членам: d = 3/u);
    assert.match(await say('Геометрическая прогрессия b1 = 2, q = 3, найди b5'), /^Ответ: b_5 = 162\./u);
    assert.match(await say('Найди медиану чисел 3, 1, 7, 5'), /^Ответ: медиана 4\./u);
    assert.match(await say('Найди моду чисел 2, 3, 3, 5, 7'), /^Ответ: мода 3\./u);
    assert.match(await say('Найди дисперсию чисел 2, 4, 4, 4, 5, 5, 7, 9'), /^Ответ: дисперсия 4\./u);
    assert.match(await say('Найди стандартное отклонение чисел 1, 2, 3, 4'), /^Ответ: стандартное отклонение √5\/2 ≈ 1,118034\./u);
    assert.match(await say('Бросают два игральных кубика. Найди вероятность того, что сумма очков равна 8'), /^Ответ: вероятность 5\/36 ≈ 0,138889\. Решение: .*перебором: 5/u);
    assert.match(await say('Монету бросают 3 раза. Какова вероятность, что орёл выпадет ровно 2 раза?'), /^Ответ: вероятность 3\/8 ≈ 0,375\./u);
    assert.match(await say('В урне 3 белых и 5 чёрных шаров. Наугад вынимают 2 шара. Найди вероятность, что оба белые'), /^Ответ: вероятность 3\/28 ≈ 0,107143\./u, '«оба» — не опечатка');
    assert.match(await say('Из 25 билетов 5 выигрышных. Какова вероятность вытянуть выигрышный билет?'), /^Ответ: вероятность 1\/5 ≈ 0,2\./u);
    assert.match(await say('Найди среднее арифметическое чисел 3, 5, 7, 9'), /^Среднее равно 6/u, 'среднее — прежняя рамка');
  } finally { h.close(); rmSync(dir, { recursive: true, force: true }); }
});
