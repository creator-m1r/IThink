// Рита — механика, станки, сварные конструкции (Rita/kb/70-mechanisms.sql, Rita/js/rita-library.mjs,
// gear и полый профиль в rita-compile.mjs): изделия библиотеки, зубчатое колесо, профильная труба, шкив, ферма,
// площадка, кривошипно-шатунный механизм, сварная рама, вал на опорах, фрезерный станок — до ядра.
import test from 'node:test';
import assert from 'node:assert/strict';
import { createRita } from '../../Rita/js/rita.mjs';
import { planWithRita } from '../../Rita/js/rita-pipeline.mjs';
import { libraryMatch, resolveLibrary, useLibrary } from '../../Rita/js/rita-library.mjs';
import * as libCore from '../../assets/js/cad/library/lib-core.mjs';
import { loadSnapshot } from '../../Rita/tools/eval.mjs';
import { dryRunPlan } from '../../src/brep/ai/llm.js';
import { kernelOperations } from '../../assets/js/cad/cad-doc.mjs';
import { aiDocument } from '../../assets/js/cad/cad-ai-document.mjs';

useLibrary(libCore);
const r1 = createRita(loadSnapshot());
const prepare = (ops) => { const k = kernelOperations(aiDocument(ops)); if (!k.ok) throw new Error(k.error); return k.resolved; };
const build = (q) => planWithRita(q, null, { rita: r1, prepare, current: { operations: [], bodies: [] } });
const rcl = (q) => r1.format(r1.sort(q).commands);

test('библиотека: подшипник, корпус подшипника, двигатель, редуктор — по обозначению; строится ядром', async () => {
  assert.equal(libraryMatch('Подшипник 6204').entry.id, 'bearing6200:6204');
  assert.equal(libraryMatch('корпус подшипника под подшипник 6205').entry.id, 'ucp:UCP205');
  assert.equal(libraryMatch('двигатель габарит 80').entry.id, 'motor:Габарит 80 (0,75 кВт)');
  assert.equal(libraryMatch('электродвигатель 1,5 кВт').entry.id, 'motor:Габарит 90 (1,5 кВт)');
  assert.equal(resolveLibrary('редуктор NMRV 050').id, 'worm:NMRV 050');
  assert.equal(libraryMatch('Опора — брус 60×60×450'), null, 'опора-брус — не изделие библиотеки');
  assert.equal(rcl('Корпус подшипника под подшипник 6205 в точке (0, 0, 0)'), 'part item=ucp:UCP205 at=0,0,0', 'типоразмер — не отверстие Ø6205');
  let asked = 0;
  const r = await planWithRita('Корпус подшипника под подшипник 6205', async () => { asked++; return '4 корпуса подшипника в точках (0, 0, 0), (100, 0, 0)'; }, { rita: r1, prepare, current: { operations: [], bodies: [] }, direct: false });
  assert.equal(r.model.solids.size, 2, 'корпус UCP и вставной подшипник');
  assert.equal(asked, 0, 'одно изделие библиотеки с обозначением — без модели, даже без «Рита сама»');
  const m = await planWithRita('x', async () => 'Основание — плита 400×300×20\nДвигатель габарит 80 на основании', { rita: r1, prepare, current: { operations: [], bodies: [] }, direct: false });
  assert.deepEqual(m.rita.dropped, []);
  assert.ok(m.model.solids.size >= 3, 'плита и двигатель из библиотеки (несколько тел)');
});

test('зубчатое колесо и полый профиль: эвольвента m2 z30, труба 40×40×3 по отрезку', () => {
  assert.equal(rcl('Шестерня модуль 2, 30 зубьев, ширина 20'), 'gear name=шестерня m=2 z=30 b=20');
  const g = r1.compile(r1.parse('gear name=колесо m=2 z=30 b=20 d=20').commands, {});
  assert.deepEqual(g.bodies[0].box, [[-32, -32, 0], [32, 32, 20]], 'Ø вершин = m(z + 2) = 64, низ на z = 0');
  assert.equal(dryRunPlan(prepare(g.operations)).ok, true);
  const t = r1.compile(r1.parse('box name=труба l=40 w=40 wall=3 from=0,20,20 to=1000,20,20').commands, {});
  assert.ok(t.operations.some((o) => o.operation === 'createCombine' && o.parameters.operation === 'subtract'), 'полость вычтена');
  assert.equal(dryRunPlan(prepare(t.operations)).ok, true);
  assert.equal(rcl('Корпус для платы 100 на 60 на 30 со стенкой 2 мм'), 'box name=корпус size=100,60,30\nshell body=корпус wall=2', 'стенка детали — по-прежнему оболочка');
});

test('изделия механики и сварки — по фразам из серии в приложении', async () => {
  const cases = [
    ['Шкив Ø120 шириной 30 с отверстием под вал Ø20', 'шкив', 1],
    ['Сварная рама из профильной трубы 40×40×3 размером 1000×600', 'сварная рама', 4],
    ['Ферма из уголка 50×50×5 длиной 3000 высотой 500 с раскосами', 'ферма', 15],
    ['Площадка 1000×1000 на высоте 1500 на четырёх стойках с ограждением высотой 1000', 'площадка', 15],
    ['Кривошипно-шатунный механизм: кривошип длиной 60, шатун 200, поршень Ø50', 'кшм', 6],
    ['Вал Ø25 длиной 400 на двух подшипниковых опорах', 'вал на опорах', 5],
    ['Станина фрезерного станка: основание 800×500×60, колонна 300×300×900 сзади, стол 600×300×40 на основании', 'фрезерный станок', 5],
  ];
  for (const [q, name, n] of cases) {
    const r = await build(q);
    assert.equal(r.rita.product, name, q);
    assert.equal(r.model.solids.size, n, `${q}: тел`);
    assert.deepEqual(r.rita.dropped, [], `${q}: снятые шаги`);
    assert.deepEqual(r.rita.engineering, [], `${q}: правки проверки`);
  }
  const fr = r1.product('Сварная рама из профильной трубы 40×40×3 размером 1000×600');
  assert.deepEqual([fr.params.L, fr.params.W, fr.params.s, fr.params.t], [1000, 600, 40, 3], 'сечение профиля — не габарит рамы');
  const st = r1.product('Станина фрезерного станка: основание 800×500×60, колонна 300×300×900 сзади, стол 600×300×40 на основании');
  assert.deepEqual([st.params.cH, st.params.tL, st.params.tH], [900, 600, 40]);
});

test('передачи, лист, крепёж: схемы по фразам из серии в приложении — до ядра, без снятых шагов и правок', async () => {
  const cases = [
    ['Ременная передача: шкивы Ø100 и Ø200, межосевое расстояние 400', 'ременная передача'],
    ['Цепная передача: звёздочки z=19 и z=38 под цепь 08B, межосевое расстояние 500', 'цепная передача'],
    ['Зубчатая пара: модуль 2, шестерня 20 зубьев, колесо 40 зубьев, ширина 20', 'зубчатая пара'],
    ['Мотор-редуктор: двигатель габарит 80 и червячный редуктор NMRV 050 на общей плите', 'мотор-редуктор'],
    ['Привод: двигатель габарит 90, муфта и вал Ø25 на двух подшипниковых опорах', 'привод'],
    ['Кронштейн из листа 2 мм: полка 100×50 и гиб 90° высотой 40', 'кронштейн из листа'],
    ['Короб из листа 1,5 мм 300×200×100 без крышки', 'короб из листа'],
    ['Крышка из листа 1 мм 200×150 с отбортовкой 15 по периметру', 'крышка из листа'],
    ['Две плиты 200×100×10 скреплены четырьмя болтами М8 с гайками', 'болтовое соединение'],
    ['Фланцевое соединение: два фланца Ø150 толщиной 15 на шести болтах М10 с гайками', 'фланцевое соединение'],
    ['Уголок 100×80×60 прикручен к плите 300×300×10 двумя болтами М8', 'уголок на плите'],
  ];
  for (const [q, name] of cases) {
    const r = await build(q);
    assert.equal(r.rita.product, name, q);
    assert.deepEqual(r.rita.dropped, [], `${q}: снятые шаги`);
    assert.deepEqual(r.rita.engineering, [], `${q}: правки проверки`);
    // «Соединение» в названии — не булево объединение деталей схемы: каждый болт и гайка — своё тело.
    const line = (l) => l.replace(/_/g, ' ');
    const own = new Set(r1.product(q).rcl.split('\n').map(line));
    const added = r.rita.steps.flatMap((s) => (s.rcl ?? '').split('\n')).map(line).filter((l) => /^(union|subtract|intersect) /.test(l) && !own.has(l));
    assert.deepEqual(added, [], `${q}: булева операция над деталями схемы`);
  }
  assert.equal((await build('Фланцевое соединение: два фланца Ø150 толщиной 15 на шести болтах М10 с гайками')).model.solids.size, 14, 'два фланца, шесть болтов, шесть гаек');
  // Параметры из фразы: межосевое зубчатой пары, шаг цепи, высота подставок привода.
  const gp = r1.product('Зубчатая пара: модуль 2, шестерня 20 зубьев, колесо 40 зубьев, ширина 20');
  assert.equal(gp.params.a, 60, 'a = m(z1 + z2)/2');
  assert.equal(r1.product('Цепная передача: звёздочки z=19 и z=38 под цепь 08B, межосевое расстояние 500').params.p, 12.7);
  const drive = r1.compile(r1.product('Привод: двигатель габарит 90, муфта и вал Ø25 на двух подшипниковых опорах').commands, {});
  const shaft = drive.bodies.find((b) => b.name === 'вал'), sup = drive.bodies.filter((b) => /^подставка/.test(b.name));
  assert.equal((shaft.box[0][2] + shaft.box[1][2]) / 2, 90, 'ось вала — на высоте оси двигателя (габарит 90)');
  assert.equal(sup.length, 2); for (const s of sup) assert.equal(s.box[0][2], 0, 'подставки на полу, под узлами');
  // Лист: createSheetPart с отбортовкой по периметру и замкнутыми углами.
  const box = r1.compile(r1.product('Короб из листа 1,5 мм 300×200×100 без крышки').commands, {});
  const sp = box.operations.find((o) => o.operation === 'createSheetPart');
  assert.equal(sp.parameters.flanges.length, 4); assert.equal(sp.parameters.corners, 'closed'); assert.equal(sp.parameters.thickness, 1.5);
  // Крепёж библиотеки: болт — по резьбе, длина — ближайшая из ряда не короче пакета; «отверстия под болты» — не болт.
  assert.equal(libraryMatch('4 болта М10 в точках').entry.id, 'iso4017:M10');
  assert.equal(libraryMatch('4 отверстия под болты М8 по углам'), null);
  const bolt = r1.compile(r1.parse('part name=болт item=болт_m8 len=27 at=0,0,20').commands, {});
  assert.ok(bolt.bodies[0].box[0][2] <= 20 - 30 + 1e-6, 'длина 30 из ряда (не короче 27), стержень вниз от головки');
});
