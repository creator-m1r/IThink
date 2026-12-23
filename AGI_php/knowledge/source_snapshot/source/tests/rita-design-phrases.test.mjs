// Разговор → решатель (П-48, E-63): обычная фраза («50 тонн в час длиной 30 метров») даёт область и величины в единицах
// области. Мерило — node Rita/tools/design-phrases.mjs; порог гипотезы — 80 %.
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync } from 'node:child_process';
import { createDesigner } from '../js/rita-designer.mjs';
import { snapshot, loadKb } from '../tools/build-kb.mjs';

test('фраза → область и величины в единицах области', () => {
  const d = createDesigner(snapshot(loadKb()));
  const u = d.understand('Спроектируй ленточный конвейер на 50 тонн в час длиной 30 метров');
  assert.equal(u.domain, 'belt_conveyor');
  assert.deepEqual(u.given, { capacity: 50000, length: 30000 }, 'тонны в час → кг/ч, метры → мм');
  assert.equal(d.understand('Насос для воды 72 кубометра в час').given.flow, 0.02, 'кубометры в час → м³/с');
  assert.equal(d.understand('Подбери шпонку для вала под момент 120 Н·м').domain, 'joint_key', 'редкое слово сильнее общего «вал»');
  assert.equal(d.understand('Бункер для песка, объем 5 м3, шиберный затвор').given.gate, 'slide', 'пара «слово:вариант» в любом порядке');
  assert.equal(d.understand('Цилиндрический редуктор с 1500 на 50 тонн').given.rpm_out, undefined, 'число с единицей другой размерности — не эта величина');
});

test('набор фраз владельца: не ниже порога 80 %', () => {
  const out = execFileSync('node', ['Rita/tools/design-phrases.mjs'], { encoding: 'utf8', stdio: ['ignore', 'pipe', 'ignore'] });
  const [, , , vars, , full] = out.match(/область (\d+) из \d+ \((\d+) %\), величины (\d+) из \d+ \((\d+) %\), фраза целиком (\d+) из \d+ \((\d+) %\)/).slice(1).map(Number);
  assert.ok(vars >= 80 && full >= 80, out);
});
