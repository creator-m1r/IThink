// Геометрия на координатах, векторы, треугольник по сторонам (Rita/brain/competences/math/RitaGeometry.php, D-242l): точные
// числа с корнями, ответ сверен другим путём; условие и повеление в разных предложениях — одна задача.
// Запуск: node --test Rita/tests/rita-geometry.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import { fillHelper } from '../tools/fill-client.mjs';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const skip = !hasPhp && 'нет php с pdo_sqlite';

test('геометрия в разговоре: векторы, точки, треугольник', { skip, timeout: 600000 }, async () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-geo-'));
  const h = fillHelper(path.join(dir, 'brain.sqlite'), { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') });
  let n = 0;
  const say = async (text) => (await h('rita', { text, session: `g${n++}` })).reply;
  try {
    assert.match(await say('Найди длину вектора a(3; 4)'), /^Ответ: \|a\| = 5\./u);
    assert.match(await say('Найди длину вектора a(1; 2)'), /^Ответ: \|a\| = √5 ≈ 2,236068\./u);
    assert.match(await say('Даны векторы a(1; 2) и b(3; -1). Найди 2a - 3b'), /^Ответ: 2a − 3b = \(−7; 7\)\./u);
    assert.match(await say('Даны векторы a(1; 2) и b(3; -1). Найди скалярное произведение'), /^Ответ: a·b = 1\. Решение: .*сверка/u, 'условие и повеление — одна задача');
    assert.match(await say('Найди угол между векторами a(1; 0) и b(1; 1)'), /^Ответ: угол между векторами 45°\./u);
    assert.match(await say('Найди угол между векторами a(1; 2) и b(3; -1)'), /arccos\(√2\/10\) ≈ 81,869898°/u, '√5·√10 = 5√2');
    assert.match(await say('Перпендикулярны ли векторы a(2; 3) и b(3; -2)?'), /^Ответ: векторы a и b перпендикулярны\./u);
    assert.match(await say('Найди векторное произведение векторов a(1; 0; 0) и b(0; 1; 0)'), /^Ответ: a × b = \(0; 0; 1\)\./u);
    assert.match(await say('Найди расстояние между точками A(1; 2) и B(4; 6)'), /^Ответ: AB = 5\./u, 'A(1; 2) — точка, не размещение');
    assert.match(await say('Составь уравнение прямой, проходящей через точки A(1; 2) и B(3; 6)'), /^Ответ: y = 2x\./u);
    assert.match(await say('Найди площадь треугольника с вершинами A(0; 0), B(4; 0), C(0; 3)'), /^Ответ: площадь 6\. Решение: .*Герона/u);
    assert.match(await say('Катеты прямоугольного треугольника 3 и 4. Найди гипотенузу'), /^Ответ: гипотенуза 5\./u);
    assert.match(await say('Гипотенуза равна 13, катет равен 5. Найди другой катет'), /^Ответ: катет 12\./u);
    assert.match(await say('Найди площадь треугольника со сторонами 3, 4 и 5'), /^Ответ: площадь 6\. Решение: формула Герона/u, 'не закон о давлении');
    assert.match(await say('Найди углы треугольника со сторонами 1, 1 и 1'), /60°.*60°.*60°/u);
    assert.match(await say('Найди площадь треугольника со сторонами 1, 2 и 5'), /треугольника с такими сторонами нет/u);
    assert.match(await say('Найди площадь, если сила 10 Н, давление 2 Па'), /5 м²/u, 'физика — по-прежнему законом');
  } finally { h.close(); rmSync(dir, { recursive: true, force: true }); }
});
