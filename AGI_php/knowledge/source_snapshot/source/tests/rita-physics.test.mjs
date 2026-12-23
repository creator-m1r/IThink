// Физика школьного курса (Rita/brain/competences/physics/RitaPhysics.php, таблицы Rita/kb/99-brain-physics.sql; D-244l):
// данные с единицами в СИ, искомое из вопроса, цепочка законов, справочные постоянные веществ, проверка подстановкой.
// Запуск: node --test Rita/tests/rita-physics.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import { fillHelper } from '../tools/fill-client.mjs';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const skip = !hasPhp && 'нет php с pdo_sqlite';

test('физика в разговоре: механика, тепло, колебания, электричество; проверка законами', { skip, timeout: 600000 }, async () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-phys-'));
  const h = fillHelper(path.join(dir, 'brain.sqlite'), { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') });
  let n = 0;
  const say = async (text) => (await h('rita', { text, session: `p${n++}` })).reply;
  try {
    assert.match(await say('Найди кинетическую энергию тела массой 2 кг, движущегося со скоростью 3 м/с'), /^Ответ: кинетическая энергия 9 Дж\. Решение: .*проверка/u);
    assert.match(await say('Тело массой 5 кг поднимают на высоту 10 м. Найди потенциальную энергию'), /^Ответ: потенциальная энергия 490 Дж\./u, 'не формула кинетической');
    assert.match(await say('Какое количество теплоты нужно, чтобы нагреть 2 кг воды на 10 °C?'), /^Ответ: количество теплоты 84 000 Дж\. Решение: .*по таблице: удельная теплоёмкость \(вода\) = 4200/u);
    assert.match(await say('Сколько теплоты нужно, чтобы расплавить 3 кг льда?'), /^Ответ: количество теплоты 1 020 000 Дж\./u);
    assert.match(await say('Сколько теплоты выделится при сгорании 2 кг бензина?'), /^Ответ: количество теплоты 92 000 000 Дж\./u);
    assert.match(await say('Найди период колебаний маятника длиной 1 м'), /^Ответ: период ≈ 2,00709 с\./u);
    assert.match(await say('Маятник совершил 20 колебаний за 40 с. Найди период'), /^Ответ: период 2 с\./u);
    assert.match(await say('Тело движется с ускорением 2 м/с² из состояния покоя. Какой путь оно пройдёт за 5 с?'), /^Ответ: путь 25 м\./u, '«из покоя» — v0 = 0');
    assert.match(await say('Автомобиль разгоняется из состояния покоя до скорости 20 м/с за 10 с. Найди ускорение'), /^Ответ: ускорение 2 м\/с²\./u);
    assert.match(await say('Пружину жёсткостью 100 Н/м растянули на 5 см. Найди силу упругости'), /^Ответ: сила упругости 5 Н\./u, 'см — в метры');
    assert.match(await say('Найди силу трения, если масса тела 10 кг, коэффициент трения 0,2'), /^Ответ: сила трения 19,6 Н\./u);
    // Простой закон решает и прежний путь (g = 9,80665 по справочнику) — ответ около 5 кг.
    assert.match(await say('Найди массу тела, если сила тяжести 49 Н'), /^(Ответ: масса 5 кг\.|Масса — .*около 5)/u, 'закон решён относительно другой величины');
    assert.match(await say('Чайник работает при напряжении 220 В и силе тока 5 А. Найди мощность тока'), /^Ответ: мощность тока 1100 Вт\./u);
    assert.match(await say('Найди сопротивление, если сила тока 2 А, напряжение 220 В'), /^(Ответ: сопротивление|Сопротивление —) 110 Ом\./u, 'простой закон — и прежним путём');
    assert.match(await say('Какое давление на глубине 10 м в воде?'), /^Ответ: давление 98 000 Па\./u);
    assert.match(await say('Какова сила тока, если напряжение 12 В, а сопротивление 4 Ом?'), /3 А/u);
    assert.match(await say('Найди площадь, если сила 10 Н, давление 2 Па'), /5 м²/u);
  } finally { h.close(); rmSync(dir, { recursive: true, force: true }); }
});
