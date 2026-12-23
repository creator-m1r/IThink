// Поток Риты: внешние имена, параметры и план доводятся до канонического RCL.
import test from 'node:test';
import assert from 'node:assert/strict';
import { createRita } from '../../Rita/js/rita.mjs';
import { loadSnapshot } from '../../Rita/tools/eval.mjs';
import { canonicalizeCommand, canonicalizeParameter, funnelPlan } from '../../Rita/js/rita-funnel.mjs';
import { kernelOperations } from '../../assets/js/cad/cad-doc.mjs';
import { aiDocument } from '../../assets/js/cad/cad-ai-document.mjs';

const rita = createRita(loadSnapshot());
const accept = (commands) => ({ accepted: commands, rejected: [] });
const one = (input, extra = {}) => funnelPlan(input, { rita, check: accept, ...extra });
const kernelCheck = (commands) => {
  const compiled = rita.compile(commands);
  if (compiled.errors.length) return { accepted: commands.filter((_, i) => !compiled.errors.some((e) => e.index === i)), rejected: compiled.errors };
  const checked = kernelOperations(aiDocument(compiled.operations));
  return checked.ok ? { accepted: commands, rejected: [] } : { accepted: [], rejected: [{ index: 0, message: checked.error }] };
};

test('канонизирует имена операций из разных САПР и стиль API', () => {
  const names = [
    ['Extrude', 'extrude'], ['Вытянуть', 'extrude'], ['Бобышка', 'extrude'],
    ['Fillet', 'fillet'], ['Скругление', 'fillet'], ['Hole', 'hole'],
    ['Отверстие', 'hole'], ['Pattern', 'array'], ['Массив', 'array'],
    ['Shell', 'shell'], ['Оболочка', 'shell'], ['Combine', 'union'],
    ['Boolean', 'union'], ['makeBox', 'box'], ['make_box', 'box'],
    ['MakeBox', 'box'], ['box3d', 'box'], ['cilindr', 'cylinder'], ['otverstie', 'hole'],
  ];
  for (const [from, to] of names) assert.equal(canonicalizeCommand({ name: from, arguments: { size: [10, 10, 10] } }, { rita }).command.cmd, to, from);
});

test('канонизирует параметры, регистр, единицы и точки', () => {
  assert.deepEqual(canonicalizeParameter({ command: 'box', name: 'position', value: ['8cm', '0.5 in', '12 мм'] }, { rita }).value,
    [80, 12.7, 12]);
  assert.equal(canonicalizeParameter({ command: 'cylinder', name: 'diameter', value: '8cm' }, { rita }).value, 80);
  assert.equal(canonicalizeParameter({ command: 'cylinder', name: 'HEIGHT', value: '12 мм' }, { rita }).value, 12);
  assert.equal(canonicalizeParameter({ command: 'thread', name: 'резьба', value: 'м10' }, { rita }).value, 'M10');
  assert.equal(canonicalizeParameter({ command: 'box', name: 'position', value: [1, 2, 3] }, { rita }).name, 'at');
});

test('принимает JSON-план и вызов инструмента', () => {
  const json = one([{ op: 'MakeBox', parameters: { size: ['2cm', 3, 4], position: [0, 0, 0] } }]);
  assert.equal(json.complete, true);
  assert.deepEqual(json.commands[0], { cmd: 'box', args: { size: [20, 3, 4], at: [0, 0, 0] } });
  const tool = one({ name: 'makeBox', arguments: { size: [10, 20, 30] } });
  assert.equal(tool.commands[0].cmd, 'box');
  assert.equal(tool.percent, 100);
});

test('принимает RCL с неверным именем и приводит ссылку на последнее тело', () => {
  const r = one('make_box name=основание size=100,80,10 ; otverstie solid=last diameter=8');
  assert.equal(r.complete, true);
  assert.deepEqual(r.commands.map((x) => x.cmd), ['box', 'hole']);
  assert.equal(r.commands[1].args.body, 'основание');
  assert.equal(r.commands[1].args.d, 8);
});

test('разрешает основание только если оно однозначно', () => {
  const clear = one([{ name: 'MakeBox', arguments: { name: 'основание', size: [10, 10, 2] } }, { name: 'Hole', arguments: { body: 'основание', diameter: 2 } }]);
  assert.equal(clear.commands[1].args.body, 'основание');
  const ambiguous = one([{ name: 'MakeBox', arguments: { name: 'a', size: [10, 10, 2] } }, { name: 'MakeBox', arguments: { name: 'b', size: [10, 10, 2] } }, { name: 'Hole', arguments: { body: '$base', diameter: 2 } }]);
  assert.equal(ambiguous.complete, false);
  assert.ok(ambiguous.missing.some((x) => /основание|ссылка/.test(x.what)));
});

test('повторяет проверку после снятия ядром и сохраняет причины', () => {
  let calls = 0;
  const result = one({ name: 'Fillet', arguments: { body: 'base', radius: 2 } }, {
    apply(commands) {
      calls++;
      return calls === 1 ? { accepted: [], rejected: [{ index: 0, cmd: 'fillet', message: 'скругление после отверстия' }] } : { accepted: commands, rejected: [] };
    },
    fix(commands) { return { commands, changes: [{ from: 'fillet', to: 'fillet', why: 'повтор после проверки ядром' }] }; },
  });
  assert.equal(calls, 2);
  assert.equal(result.complete, true);
  assert.equal(result.passes, 2);
  assert.ok(result.events.some((x) => x.status === 'normalize'));
});

test('переставляет скругление перед отверстиями, но не придумывает геометрию', () => {
  const result = one([
    { name: 'MakeBox', arguments: { name: 'base', size: [100, 80, 10] } },
    { name: 'Hole', arguments: { body: 'base', diameter: 8 } },
    { name: 'Fillet', arguments: { body: 'base', radius: 2 } },
  ], { apply(commands) { return { accepted: commands, rejected: [] }; } });
  assert.deepEqual(result.commands.map((x) => x.cmd), ['box', 'fillet', 'hole']);
  const noData = one({ name: 'Hole', arguments: { body: 'missing' } });
  assert.equal(noData.complete, false);
  assert.ok(noData.missing.length > 0);
});

test('проценты отражают принятые команды', () => {
  const result = one([
    { name: 'MakeBox', arguments: { size: [10, 10, 10] } },
    { name: 'Hole', arguments: { diameter: 2 } },
  ], { apply(commands) { return { accepted: [commands[0]], rejected: [{ index: 1, cmd: 'hole', message: 'нет тела' }] }; }, maxPasses: 1 });
  assert.equal(result.total, 2);
  assert.equal(result.percent, 50);
  assert.equal(result.complete, false);
  assert.equal(result.rejected.length, 1);
});

test('эталонный набор из двадцати внешних команд доводится до ядра', () => {
  const inputs = [
    ['makeBox', [10, 20, 30]], ['MakeBox', [11, 21, 31]], ['box3d', [12, 22, 32]], ['make_box', [13, 23, 33]],
    ['makeBox', [14, 24, 34]], ['MakeBox', [15, 25, 35]], ['box3d', [16, 26, 36]], ['make_box', [17, 27, 37]],
    ['makeBox', [18, 28, 38]], ['MakeBox', [19, 29, 39]], ['box3d', [20, 30, 40]], ['make_box', [21, 31, 41]],
    ['makeBox', [22, 32, 42]], ['MakeBox', [23, 33, 43]], ['box3d', [24, 34, 44]], ['make_box', [25, 35, 45]],
    ['makeBox', [26, 36, 46]], ['MakeBox', [27, 37, 47]], ['box3d', [28, 38, 48]], ['make_box', [29, 39, 49]],
  ];
  const results = inputs.map(([name, size]) => one({ name, arguments: { size } }));
  const complete = results.filter((x) => x.complete).length;
  assert.ok(complete / results.length >= 0.95, `${complete}/${results.length}`);
});

test('Поток канонизирует сборку: имя в кавычках и полный список тел', () => {
  const result = one('Сборка «Привод»: основание и вал');
  assert.equal(result.complete, true);
  assert.deepEqual(result.commands[0], { cmd: 'group', args: { name: 'Привод', parts: ['основание', 'вал'] } });
  const three = one('Сборка "Привод": основание, вал и крышка');
  assert.deepEqual(three.commands[0].args.parts, ['основание', 'вал', 'крышка']);
});

test('Поток понимает сопряжение и JSON createComponent', () => {
  const mate = one('Посади вал соосно в корпус');
  assert.deepEqual(mate.commands[0].args, { body: 'вал', with: 'корпус', type: 'coaxial' });
  const component = one({ name: 'createComponent', arguments: { name: 'Привод', bodies: ['основание', 'вал'] } });
  assert.deepEqual(component.commands[0], { cmd: 'group', args: { name: 'Привод', parts: ['основание', 'вал'] } });
});

test('живой план Luna: координаты без скобок и ножки под столешницей проходят ядро', () => {
  const text = 'Столешница — брус 1200×800×12 мм, низ на высоте 850 мм, координаты: 0, 0, 850.\n'
    + 'Четыре ножки — брус 60×60×850 мм, установить по углам под столешницей.\n'
    + 'Вертикальные рёбра столешницы скруглить радиусом R5 мм.';
  const result = one(text, { check: kernelCheck });
  assert.equal(result.complete, true);
  assert.equal(result.percent, 100);
  assert.equal(result.accepted.length, 3);
  assert.deepEqual(result.commands[0].args.at, [0, 0, 850]);
  assert.equal(result.commands[1].args.below, 'столешница');
  const compiled = rita.compile(result.commands);
  const top = compiled.bodies.find((b) => b.name === 'столешница');
  const legs = compiled.bodies.filter((b) => b.name.startsWith('ножка'));
  assert.deepEqual(top.box, [[0, 0, 850], [1200, 800, 862]]);
  assert.equal(legs.length, 4);
  for (const leg of legs) assert.equal(leg.box[1][2], top.box[0][2]);
});

test('координаты и под распознаются в разных формулировках', () => {
  const coordinates = [
    'Основание — брус 100×80×10, координаты 0 0 850',
    'Основание — брус 100×80×10 в координатах x=0 y=0 z=850',
    'Основание — брус 100×80×10, координаты: 0, 0, 850',
  ];
  for (const text of coordinates) assert.deepEqual(one(text).commands[0].args.at, [0, 0, 850], text);
  const under = one('Тумба — брус 100×100×500 под столешницей', { check: kernelCheck });
  assert.equal(under.commands[0].args.below, 'столешница');
  const beam = one('Опора — брус 40×40×300 под балкой по углам', { check: kernelCheck });
  assert.equal(beam.commands[0].args.below, 'балка');
});

test('без проверки ядром Поток не объявляет план принятым', () => {
  const result = funnelPlan({ name: 'MakeBox', arguments: { size: [10, 10, 10] } }, { rita });
  assert.equal(result.complete, false);
  assert.equal(result.percent, 0);
  assert.equal(result.events.at(-1).status, 'unchecked');
  assert.match(result.missing[0].how, /ctx\.check|ctx\.apply/);
});

test('ошибка ядра содержит RCL, причину и образец исправления', () => {
  const result = one({ name: 'MakeBox', arguments: { size: [10, 10, 10] } }, {
    check: (commands) => ({ accepted: [], rejected: [{ index: 0, message: 'самопересечение тела' }] }),
    maxPasses: 1,
  });
  assert.equal(result.complete, false);
  assert.equal(result.missing[0].what, 'box size=10,10,10');
  assert.equal(result.missing[0].how, 'самопересечение тела');
  assert.ok(result.missing[0].rcl);
});
