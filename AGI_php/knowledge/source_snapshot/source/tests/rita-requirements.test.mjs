// Рита — извлечение требований инженерной задачи без языковой модели.
import test from 'node:test';
import assert from 'node:assert/strict';
import { parseRequirements, requirementsPrompt, missingRequirements } from '../../Rita/js/rita-requirements.mjs';
import { loadSnapshot } from '../../Rita/tools/eval.mjs';
import { createKb } from '../../Rita/js/rita-kb.mjs';

const snapshot = loadSnapshot();
const kb = createKb(snapshot);
const parse = (text) => parseRequirements(text, { kb });

test('сварочный стол: изделие, размеры, масса, материал и назначение', () => {
  const r = parse('Сварочный стол 1600x800x850 мм из стали, нагрузка 300 кг для сварки');
  assert.equal(r.goal.type, 'сварочный стол');
  assert.deepEqual(r.geometry.find((x) => Array.isArray(x.value)).value, [1600, 800, 850]);
  assert.equal(r.loads[0].value, 300); assert.equal(r.loads[0].unit, 'kg');
  assert.ok(r.materials.length); assert.match(requirementsPrompt(r), /Сварочный стол/);
});

test('кронштейн двигателя: мощность и материал', () => { const r = parse('Кронштейн для двигателя 2 кВт, сталь'); assert.equal(r.goal.type, 'кронштейн из листа'); assert.equal(r.loads[0].unit, 'W'); assert.equal(r.loads[0].value, 2000); });
test('полка гаража: назначение и масса', () => { const r = parse('Полка для гаража, ширина 900 мм, глубина 300 мм, держит 80 кг'); assert.equal(r.goal.type, 'навесная полка'); assert.ok(r.geometry.length >= 2); assert.equal(r.loads[0].unit, 'kg'); });
test('рама конвейера: пролёт и скорость', () => { const r = parse('Рама конвейера длиной 6 м, пролёт 2 м, скорость 0,5 м/с'); assert.equal(r.goal.type, 'рама'); assert.equal(r.geometry.find((x) => x.name === 'length').value, 6000); assert.equal(r.loads[0].unit, 'm/s'); });
test('фланец: давление переводится в паскали', () => { const r = parse('Фланец на давление 1,6 МПа, диаметр 120 мм'); assert.equal(r.goal.type, 'фланец'); assert.equal(r.loads[0].unit, 'Pa'); assert.equal(r.loads[0].value, 1600000); });
test('корпус платы: улица и влага', () => { const r = parse('Корпус под плату для улицы, влажность, 120x80x40 мм'); assert.equal(r.goal.type, 'корпус'); assert.ok(r.environment.some((x) => x.value === 'outdoor')); assert.ok(r.environment.some((x) => x.value === 'moisture')); });
test('кронштейн для 3D-печати PETG: материал и технология', () => { const r = parse('Кронштейн для 3D-печати из PETG, размер 80x50x20 мм'); assert.ok(r.materials.some((x) => /petg/i.test(String(x.title ?? x.value)))); assert.ok(r.constraints.some((x) => x.value === 'technology')); });
test('единицы длины: сантиметры и метры в миллиметры', () => { const r = parse('Плита 30 см x 0,4 м x 12 мм'); assert.deepEqual(r.geometry.find((x) => Array.isArray(x.value)).value, [300, 400, 12]); });
test('масса в граммах', () => { const r = parse('Деталь массой 750 г'); assert.equal(r.loads[0].value, 0.75); assert.equal(r.loads[0].unit, 'kg'); });
test('сила в килоньютонах и килограмм-силах', () => { const r = parse('Опора принимает силу 4 кН'); assert.equal(r.loads[0].value, 4000); assert.equal(r.loads[0].unit, 'N'); const kgf = parse('Крепление выдерживает 10 кгс').loads[0]; assert.equal(kgf.name, 'force'); assert.ok(Math.abs(kgf.value - 98.0665) < 1e-6); });
test('момент в ньютон-метрах', () => { const r = parse('Вал с крутящим моментом 120 Нм'); assert.equal(r.loads[0].value, 120); assert.equal(r.loads[0].unit, 'N*m'); });
test('частота вращения в радианах в секунду', () => { const r = parse('Шкив, частота вращения 1500 об/мин'); assert.equal(r.loads[0].unit, 'rad/s'); assert.ok(Math.abs(r.loads[0].value - 157.0796) < 0.01); });
test('критерии получают веса усилителей', () => { const r = parse('Главное сделать легче, желательно дешевле и проще в изготовлении'); assert.equal(r.criteria.length, 3); assert.equal(r.criteria.find((x) => x.value === 'mass').weight, 1); assert.equal(r.criteria.find((x) => x.value === 'cost').weight, 0.5); });
test('ограничение «не больше» сохраняет отношение', () => { const r = parse('Масса не больше 25 кг, бюджет до 10000 руб'); assert.ok(r.constraints.some((x) => x.relation === 'не больше' && x.value === 25)); assert.ok(r.constraints.some((x) => x.value === 10000)); });
test('технология лазерной резки и гибки', () => { const r = parse('Кронштейн изготовить лазерной резкой и гибкой'); assert.ok(r.constraints.some((x) => x.value === 'technology')); });
test('стандарты ГОСТ, DIN и ISO распознаются', () => { const r = parse('Фланец по ГОСТ, DIN 912 и ISO 2768'); assert.ok(r.constraints.some((x) => x.value === 'standard')); });
test('среда с температурой и вибрацией', () => { const r = parse('Корпус работает при температуре -40..80 C, вибрации и пыли'); const names = r.environment.map((x) => x.value); assert.ok(names.includes('temperature')); assert.ok(names.includes('vibration')); assert.ok(names.includes('dust')); });
test('происхождение и уверенность явного размера', () => { const r = parse('Фланец 100x80x10 мм'); const x = r.geometry.find((v) => Array.isArray(v.value)); assert.equal(x.confidence, 1); assert.equal(x.source.kind, 'text'); assert.equal(x.source.position.length, 2); });
test('пробелы включают материал, крепление и нагрузку', () => { const r = parse('Кронштейн 200x100x8 мм'); const names = missingRequirements(r).map((x) => x.name); assert.ok(names.includes('material')); assert.ok(names.includes('load')); assert.ok(names.includes('attachment')); });
test('заполненный материал не становится пробелом', () => { const r = parse('Стальной кронштейн 200x100x8 мм на стену, выдерживает 50 кг'); assert.ok(!missingRequirements(r).some((x) => x.name === 'material')); assert.ok(!missingRequirements(r).some((x) => x.name === 'attachment')); });
test('сводка компактна и содержит вопросы', () => { const r = parse('Рама 1000x500 мм'); const summary = requirementsPrompt(r); assert.match(summary, /Задача/); assert.match(summary, /Нужно уточнить/); assert.ok(summary.length < 1000); });

test('регрессия: сварочный стол различает жёсткость, массу и цех', () => {
  const r = parse('Нужен сварочный стол 1200x800 на нагрузку 300 кг, главное — жёсткость, желательно легче, работа в цеху');
  assert.equal(r.loads[0].name, 'mass');
  assert.equal(r.criteria.find((x) => x.value === 'stiffness').weight, 1);
  assert.equal(r.criteria.find((x) => x.value === 'mass').weight, 0.5);
  assert.ok(r.environment.some((x) => x.value === 'indoor'));
  assert.equal(r.criteria.find((x) => x.value === 'mass').source.text, 'легче');
});

test('регрессия: «от» внутри слова и от сети не ограничение', () => { const r = parse('работа от сети 220 В'); assert.equal(r.constraints.filter((x) => x.name === 'limit').length, 0); });
test('регрессия: «для дома» не становится ограничением', () => { const r = parse('корпус для дома'); assert.equal(r.constraints.filter((x) => x.name === 'limit').length, 0); });
test('регрессия: числовое «до» остаётся ограничением', () => { const r = parse('до 50 кг'); assert.ok(r.constraints.some((x) => x.relation === 'до' && x.value === 50)); });
test('регрессия: сварной — технология, сварочный — часть названия', () => { const r = parse('стальной сварной каркас'); assert.ok(r.constraints.some((x) => x.value === 'technology')); const table = parse('сварочный стол'); assert.equal(table.constraints.filter((x) => x.value === 'technology').length, 0); });
test('регрессия: прочность важнее массы', () => { const r = parse('прочность важнее массы'); assert.equal(r.criteria[0].value, 'strength'); assert.equal(r.criteria[0].weight, 1); });

test('пробелы имеют варианты ответа и значения по умолчанию', () => {
  const unknowns = missingRequirements(parse('Кронштейн 200x100x8 мм'));
  const material = unknowns.find((x) => x.name === 'material'); const attachment = unknowns.find((x) => x.name === 'attachment');
  assert.deepEqual(material.options, ['сталь Ст3', 'алюминий', 'нержавейка']); assert.equal(material.defaultValue, 'сталь Ст3');
  assert.deepEqual(attachment.options, ['болты к полу', 'болты к стене', 'свободностоящее']); assert.equal(attachment.defaultValue, 'свободностоящее');
});

test('сводка показывает значения по-русски, а не имена полей', () => {
  const summary = requirementsPrompt(parse('Сварочный стол 1200x800 из стали Ст3 на нагрузку 300 кг, главное — жёсткость, бюджет до 20000 руб, на улице'));
  assert.match(summary, /Размеры: 1200×800 мм\./);
  assert.match(summary, /Нагрузки: масса 300 кг\./);
  assert.match(summary, /Среда: на улице\./);
  assert.match(summary, /Ограничения: до 20000 руб\./);
  assert.match(summary, /Критерии: жёсткость \(главное\)\./);
  assert.doesNotMatch(summary, /mass|kg|outdoor|stiffness|\?\./);
});
