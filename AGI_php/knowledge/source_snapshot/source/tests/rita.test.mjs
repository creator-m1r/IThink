// Рита — своя модель МИР 4D (Rita/js/, база знаний Rita/kb/*.sql): разбор текста, все примеры базы,
// образцы команд, перевод в операции и постройка на настоящем ядре, дообучение, отчёт «что не поняла и как научить»,
// работа в паре с рассуждающей моделью (исправление непринятых шагов), снимок базы совпадает с SQL.
import test from 'node:test';
import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { normalize, stem, tokenize, parseValues, splitClauses } from '../../Rita/js/rita-text.mjs';
import { createRita, looksLikeRcl } from '../../Rita/js/rita.mjs';
import { planWithRita, cleanStep } from '../../Rita/js/rita-pipeline.mjs';
import { parseRcl, formatCommands } from '../../Rita/js/rita-rcl.mjs';
import { loadSnapshot, evaluateExamples } from '../../Rita/tools/eval.mjs';
import { dryRunPlan } from '../../src/brep/ai/llm.js';
import { kernelOperations } from '../../assets/js/cad/cad-doc.mjs';
import { aiDocument } from '../../assets/js/cad/cad-ai-document.mjs';
import { useLibrary } from '../../Rita/js/rita-library.mjs';
import * as libCore from '../../assets/js/cad/library/lib-core.mjs';

// Изделия библиотеки (команда part) — как в редакторе: схемы и образцы с ними тоже проверяются.
useLibrary(libCore);

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
const fresh = () => createRita(loadSnapshot());
const prepare = (ops) => { const k = kernelOperations(aiDocument(ops)); if (!k.ok) throw new Error(k.error); return k.resolved; };

test('снимок базы знаний совпадает с Rita/kb/*.sql', () => {
  execFileSync('node', ['Rita/tools/build-kb.mjs', '--check'], { cwd: root, stdio: 'pipe' });
});

test('разбор текста: основы слов, нормализация, числа и размеры', () => {
  assert.deepEqual(['отверстиями', 'окружности', 'координат', 'сверлим', 'поверни', 'holes', 'boxes', 'drilling'].map(stem),
    ['отверст', 'окружност', 'координат', 'сверл', 'поверн', 'hole', 'box', 'drill']);
  assert.equal(normalize('**Шаг 2:** Плита 200×150 х 12, Ø6,6 и ф40').trim(), 'плита 200x150x12, ø6.6 и ø40');
  assert.deepEqual(splitClauses('1. Основание.\n2. Стойка; отверстие').map((c) => c.text), ['основание', 'стойка', 'отверстие']);
  const kb = fresh().kb;
  const vals = (s) => { const t = tokenize(normalize(s), kb); return parseValues(t, kb).map((v) => [v.kind, v.thread ?? v.nums]); };
  assert.deepEqual(vals('200 на 150 на 12 мм'), [['vec3', [200, 150, 12]]]);
  assert.deepEqual(vals('Ø40×120'), [['dlen', [40, 120]]]);
  assert.deepEqual(vals('4x Ø9, M8, 90°, 8 см'), [['count', [4]], ['int', [9]], ['thread', 'M8'], ['angle', [90]], ['num', [80]]]);
  assert.deepEqual(vals('в точках (10, 10), (50, 10)'), [['pts', [[10, 10], [50, 10]]]]);
  assert.deepEqual(vals('в точках (0, 0, 0), (1, 2, 3)'), [['pts3', [[0, 0, 0], [1, 2, 3]]]]);
  assert.deepEqual(vals('size=200,150,12; Ø9, 15'), [['vec3', [200, 150, 12]], ['int', [9]], ['int', [15]]]);
  assert.deepEqual(vals('четырьмя отверстиями'), [['int', [4]]]);
});

test('все примеры базы знаний и образцы команд разбираются верно', () => {
  const r1 = fresh();
  const ev = evaluateExamples(r1.kb);
  assert.equal(ev.ok, ev.total, ev.fails.map((f) => `${f.id}: ${f.got} | ${f.diff.join('; ')}`).join('\n'));
  assert.ok(ev.total >= 80);
  for (const c of r1.kb.tables.command.filter((x) => x.example_ru)) {
    // Образец из нескольких команд записан в одну строку через « ; » — как примеры базы (Rita/tools/eval.mjs).
    assert.equal(formatCommands(r1.sort(c.example_ru).commands, r1.kb), c.example_rcl.split(' ; ').join('\n'), `образец ${c.name}`);
    assert.deepEqual(parseRcl(c.example_rcl, r1.kb).errors, [], `RCL образца ${c.name}`);
  }
});

test('короткие команды и RCL — сразу, без языковой модели; строится ядром', () => {
  const r1 = fresh();
  assert.equal(looksLikeRcl('box size=10,10,10\nholes d=3 layout=corners', r1.kb), true);
  for (const text of ['бр осн 300x200x20; цил стойка ø50 h150 на осн; отв 4 ø11 угл 20 осн; ск r10 верт осн',
    'Плита 100×60×8 с четырьмя отверстиями Ø6 по углам, отступ 10',
    'Фланец Ø120 толщиной 15\nШесть отверстий Ø9 на окружности Ø90 на фланце\nОтверстие Ø40 в центре фланца',
    'Ступенчатый вал: Ø40 длиной 50, Ø30 длиной 80, Ø20 длиной 40\nФаска 1 на вале',
    '4 ножки — брус 40×40×425 в точках (0, 0, 0), (760, 0, 0), (0, 460, 0), (760, 460, 0)\nСтолешница — плита 800×500×25 в точке (0, 0, 425)\nСкругли вертикальные рёбра столешницы R10',
    'box name=корпус size=100,80,60\nshell body=корпус wall=2 open=top']) {
    const u = r1.understand(text);
    assert.equal(u.confident, true, `${text}: ${u.reasons.join('; ')}`);
    const run = dryRunPlan(prepare(u.compiled.operations));
    assert.equal(run.ok, true, `${text}: ${run.error}`);
  }
});

test('отчёт «что не поняла»: незнакомое слово, число без места, недостающее — с образцом и шаблоном обучения', () => {
  const r1 = fresh();
  const a = r1.understand('Опорник 40 на 40, высота 100');
  assert.equal(a.confident, false);
  assert.deepEqual(a.gaps.unknown, ['опорник']);
  assert.ok(a.instructions.some((x) => /Незнакомые слова: опорник/.test(x)));
  assert.equal(a.teach.tool, 'cad_rita_teach');
  const b = r1.understand('Цилиндр высотой 30');
  assert.match(b.instructions[0], /не хватает: диаметр или радиус\. Образец: «Стойка — цилиндр Ø40/);
  const c = r1.understand('Кожух 70');
  assert.ok(c.reasons.some((x) => /догадка/.test(x)), 'размер только «по порядку» — не уверенность');
  assert.ok(r1.understand('Спроектируй редуктор').gaps.design);
});

test('дообучение: новые названия деталей и веса; примеры базы не портятся', () => {
  const r1 = fresh();
  const ex = [
    { id: 't1', text: 'Лист 500×300×2', expect: 'box name=лист size=500,300,2' },
    { id: 't2', text: 'Обечайка Ø200 высотой 300', expect: 'tube name=обечайка d=200 h=300' },
    { id: 't3', text: 'Опорник 40×40×100', expect: 'box name=опорник size=40,40,100' },
  ];
  const res = r1.learn(ex);
  assert.equal(res.after.ok, 3);
  assert.ok(res.before.ok < res.after.ok, 'стало лучше');
  assert.deepEqual(res.words.map((w) => w.form).sort(), ['опорник']);
  assert.ok(r1.kb.learned().some((l) => l.feature === 'part:опорник'));
  assert.equal(evaluateExamples(r1.kb).fails.length, 0);
  // Выученное переносится: новая Рита со слоем выученного понимает то же.
  const r2 = createRita(loadSnapshot(), { learned: r1.kb.learned() });
  for (const lx of r1.kb.learnedLexemes()) r2.kb.addLexeme(lx);
  assert.equal(r2.format(r2.sort('Опорник 40×40×100').commands), 'box name=опорник size=40,40,100');
});

test('работа в паре с рассуждающей моделью: непринятое и непонятое — модели с причиной, остальное строится', async () => {
  const r1 = fresh();
  const asked = [];
  const ask = async ({ system, messages }) => {
    asked.push({ system, messages });
    if (asked.length === 1) return 'Основание — плита 200×100×10\nСтойка — цилиндр высотой 80 на основании\nОпорник 40 на 40, высота 100\n4 отверстия Ø8 по углам основания с отступом 12';
    return 'Стойка — цилиндр Ø30 высотой 80 на основании\nОпора — брус 40×40×100 в точке (0, 0, 10)';
  };
  const events = [];
  const r = await planWithRita('Спроектируй стойку на основании', ask, { rita: r1, prepare, current: { operations: [], bodies: [] }, onEvent: (e) => events.push(e.type) });
  assert.equal(r.rita.mode, 'reasoner');
  assert.equal(asked.length, 2, 'одно исправление');
  assert.match(asked[0].system, /Рита/);
  const repair = asked[1].messages.at(-1).content;
  assert.match(repair, /Эти шаги не построились:[\s\S]*Стойка — цилиндр высотой 80[\s\S]*не хватает|диаметр/);
  assert.match(repair, /Рита не поняла:[\s\S]*Опорник/);
  assert.ok(events.includes('repair'));
  const built = r.rita.steps.filter((x) => x.status === 'built').map((x) => x.rcl.split(' ')[0]);
  assert.deepEqual(built, ['box', 'holes', 'cylinder', 'box']);
  assert.equal(r.model.solids.size, 3);
  // Без модели: короткая команда — сама.
  const own = await planWithRita('Плита 120×80×10 с 4 отверстиями Ø8 по углам', null, { rita: r1, prepare, current: { operations: [], bodies: [] } });
  assert.equal(own.rita.mode, 'rita');
  assert.equal(own.model.solids.size, 1);
});

test('правка готовой модели: ссылки на тела сцены по имени, удаление, размер', () => {
  const r1 = fresh();
  const operations = [{ id: 'plate', operation: 'createBox', parameters: { x0: 0, y0: 0, z0: 0, x1: 100, y1: 60, z1: 8 } }];
  const bodies = [{ id: 'plate', name: 'Плита', last: 'plate', box: [[0, 0, 0], [100, 60, 8]] }];
  const u = r1.understand('Отверстие Ø10 в центре плиты\nСделай плиту толще, 20 мм', { bodies, operations });
  assert.equal(u.confident, true, u.reasons.join('; '));
  assert.deepEqual(u.compiled.edits, [{ id: 'plate', parameters: { x0: 0, y0: 0, z0: 0, x1: 100, y1: 60, z1: 20 } }]);
  assert.equal(u.compiled.operations[0].parameters.solid.$from, 'plate');
  assert.equal(r1.understand('Удали плиту', { bodies, operations }).compiled.remove[0], 'plate');
});

test('ошибки слабой модели из прогона: грань отверстия, покраска без размеров, повторы при исправлении', async () => {
  const r1 = fresh();
  // Модель отвечает один раз; на исправление — пусто (всё должно построиться с первого ответа).
  const steps = (text) => { let n = 0; return async () => (n++ ? '' : text); };
  // Отверстие «в центре передней грани» цилиндра — по оси (у цилиндра нет плоской передней грани); точка (12, 12, 0) —
  // на нижней грани кубика, хоть модель и написала «на передней»; «Кубик — красный» — покраска, а не новый брус.
  const a = await planWithRita('Держатель и кубик', steps('Держатель — цилиндр Ø70 высотой 50\nОтверстие Ø8 в центре передней грани держателя насквозь\n'
    + 'Кубик — брус 25×25×25 в точке (100, 0, 0)\nКубик — красный\nОтверстие Ø3 в точке (112, 12, 0) на передней грани кубика'),
  { rita: r1, prepare, current: { operations: [], bodies: [] }, direct: false });
  assert.deepEqual(a.rita.dropped, []);
  assert.equal(a.model.solids.size, 2);
  const holes = a.operations.filter((o) => o.operation === 'createHole');
  assert.deepEqual(holes.map((o) => o.parameters.axis), [[0, 0, 1], [0, 0, -1]]);
  assert.equal(Object.values(a.operations.find((o) => o.operation === 'defineScene')?.parameters?.appearance ?? {}).includes('pla-red') || /pla-red/.test(JSON.stringify(a.operations)), true);
  // Исправление: модель переписывает и уже построенную плиту — второй раз она не строится.
  let n = 0;
  const b = await planWithRita('Деталь на плите', async () => (++n === 1 ? 'Основание — плита 200×100×10\nСтойка — цилиндр высотой 80 на основании'
    : 'Основание — плита 200×100×10\nСтойка — цилиндр Ø30 высотой 80 на основании'), { rita: r1, prepare, current: { operations: [], bodies: [] }, direct: false });
  assert.equal(n, 2);
  assert.equal(b.model.solids.size, 2);
  assert.equal(b.rita.steps.filter((s) => s.status === 'built' && s.rcl.startsWith('box')).length, 1);
});

test('шаг ждёт своё тело: модель исправила основание — отверстия основания строятся; минус тире', async () => {
  const r1 = fresh();
  assert.match(normalize('Опоры в точках (150, 0, 0), (–150, 0, 0)'), /\(-150, 0, 0\)/);
  assert.match(normalize('Плита — 200×100×10'), /плита\s+—\s+200x100x10/);
  // Короткие начала цветов не ловят чужие слова: «сервер» — не серый.
  assert.deepEqual(r1.sort('сделай вал без сервера ИИ').commands, []);
  let n = 0;
  const r = await planWithRita('Плита с отверстиями', async () => (++n === 1 ? 'Основание — плита высотой 20\n4 отверстия Ø5 по углам основания с отступом 10'
    : 'Основание — плита 100×50×20 в точке (0, 0, 0)'), { rita: r1, prepare, current: { operations: [], bodies: [] }, direct: false });
  assert.equal(n, 2);
  assert.deepEqual(r.rita.steps.filter((s) => s.status === 'built').map((s) => s.rcl.split(' ')[0]).sort(), ['box', 'holes']);
  assert.equal(r.operations.filter((o) => o.operation === 'createHolePattern').length, 1);
});

test('изделия: стол, стеллаж, тумба по схеме из базы — размеры из фразы, конструкция правильная, строится без модели', async () => {
  const r1 = fresh();
  const t = r1.product('Стол обеденный 1200 на 800, высота 750');
  assert.equal(t.name, 'стол');
  assert.deepEqual([t.params.L, t.params.W, t.params.H], [1200, 800, 750]);
  const top = t.commands.find((c) => c.args.name === 'столешница'), legs = t.commands.find((c) => c.args.name === 'ножка');
  assert.deepEqual(top.args.at, [0, 0, 725], 'столешница — наверху, на ножках');
  assert.equal(legs.args.size[2], 725, 'ножки — от пола до низа столешницы');
  for (const p of legs.args.at) assert.ok(p[0] >= 0 && p[0] + 50 <= 1200 && p[1] >= 0 && p[1] + 50 <= 800 && p[2] === 0, 'ножки — под столешницей');
  const w = r1.product('Верстак 1500×700, высота 900, столешница 40 мм');
  assert.equal(w.params.t, 40);
  const s = r1.product('Стеллаж 800×300×1800 с четырьмя полками');
  assert.equal(s.params.n, 4);
  assert.equal(s.commands.find((c) => c.args.name === 'полка').args.at.length, 4);
  assert.equal(r1.product('Книжная полка 1000×250×1200 с тремя полками').params.n, 3);
  assert.equal(r1.product('Полка на стол 300×200×10'), null, 'после предлога — не изделие');
  assert.equal(r1.product('Столешница 1200×600×25'), null, 'деталь, а не изделие');
  // Без модели: изделие строится целиком; цвет из фразы — на главную деталь.
  const r = await planWithRita('Стол 1200×800, высота 750, покрась в белый', null, { rita: r1, prepare, current: { operations: [], bodies: [] } });
  assert.equal(r.rita.product, 'стол');
  assert.equal(r.model.solids.size, 9, 'столешница, 4 ножки, 4 царги');
  assert.match(JSON.stringify(r.operations), /abs-white/);
  assert.deepEqual(r.rita.engineering, [], 'схема изделия проходит инженерную проверку без правок');
});

test('инженерная проверка плана модели: стол вверх ножками, ножки за краем и насквозь, деталь в воздухе, опора на сцену', async () => {
  const r1 = fresh();
  const fix = (rcl, ctx = {}) => r1.engineer(r1.parse(rcl).commands, ctx);
  // Столешница на полу, ножки рядом — столешница поднимается на ножки.
  let e = fix('box name=столешница size=1200,800,25 at=0,0,0\nbox name=ножка size=50,50,725 at=20,20,0;1130,20,0;20,730,0;1130,730,0 count=4');
  assert.ok(e.changed);
  assert.deepEqual(e.commands.find((c) => c.args.name === 'столешница').args.at, [0, 0, 725]);
  // Ножки за краем столешницы — под неё; ножка насквозь — до низа.
  e = fix('box name=столешница size=1500,700,40 at=0,0,900\nbox name=ножка size=60,60,1000 at=0,0,0;1500,0,0;0,700,0;1500,700,0 count=4');
  const legs = e.commands.filter((c) => /^ножка/.test(c.args.name));
  assert.equal(legs.length, 4);
  for (const l of legs) { assert.ok(l.args.at[0] + 60 <= 1500 && l.args.at[1] + 60 <= 700, JSON.stringify(l.args)); assert.equal(l.args.size[2], 900); }
  // Повёрнутые детали: столешница «на ребре», ножка лёжа.
  e = fix('box name=столешница size=1200,25,800 at=0,0,725\nbox name=ножка size=725,50,50 at=0,0,0');
  assert.deepEqual(e.commands[0].args.size, [1200, 800, 25]);
  assert.deepEqual(e.commands[1].args.size, [50, 50, 725]);
  // Косынка в воздухе — на опору; на готовую плиту сцены, а не сквозь неё на пол.
  e = fix('box name=косынка size=40,40,10 at=100,100,300', { bodies: [{ id: 'plate', name: 'плита', box: [[0, 0, 0], [500, 500, 20]] }], operations: [{ id: 'plate', operation: 'createBox', parameters: { x0: 0, y0: 0, z0: 0, x1: 500, y1: 500, z1: 20 } }] });
  assert.deepEqual(e.commands[0].args.at, [100, 100, 20]);
  assert.ok(e.notes.some((n) => /опущена на опору/.test(n)));
  // Через конвейер: исправленный план строится ядром, правки — в отчёте.
  const r = await planWithRita('x', async () => 'Столешница — плита 1200×800×25\n4 ножки — брус 50×50×725 в точках (20, 20, 0), (1130, 20, 0), (20, 730, 0), (1130, 730, 0)',
    { rita: r1, prepare, current: { operations: [], bodies: [] }, direct: false });
  assert.ok(r.rita.engineering.some((n) => /поднята на ножки/.test(n)));
  assert.equal(r.model.solids.size, 5);
});

test('из журнала «Авто»: связь от точки до точки, пояснения модели, номера в именах, слишком большое скругление', async () => {
  const r1 = fresh();
  const one = (t) => r1.format(r1.sort(t).commands);
  assert.equal(one('Подкос — брус 10×10×30 от (90, 65, 68) до (100, 75, 98)'), 'box name=подкос size=10,10,30 from=90,65,68 to=100,75,98');
  assert.equal(one('Косынка 2 3 — брус 80×80×10 в точке (580, 280, 900)'), 'box name=косынка_2_3 size=80,80,10 at=580,280,900');
  assert.equal(one('Труба 5 — втулка Ø30, внутренний диаметр 20, длина 100'), 'tube name=втулка_5 d=30 id=20 h=100');
  assert.equal(cleanStep('— Действие «отверстия вне граней» заменяю на команду: «Отверстие Ø10 в точке (40, 30) на передней грани корпуса»'), 'Отверстие Ø10 в точке (40, 30) на передней грани корпуса');
  assert.equal(cleanStep('Модель соответствует цели: стол и стул.'), '');
  assert.equal(cleanStep('Обнаружено: ножка 1 2 перекрывается с крышкой'), '');
  assert.equal(cleanStep('Покрась «стойку» в синий'), 'Покрась «стойку» в синий');
  // Через ядро: подкос (сечение по отрезку), распорка-цилиндр и труба между точками; пояснение — не команда;
  // скругление R15 на косынке толщиной 10 — уменьшено, но построено.
  const r = await planWithRita('x', async () => ['Основание — плита 400×300×20', 'Стойка — брус 40×40×400 в точке (180, 130, 20)',
    'Подкос — брус 20×20 от (60, 150, 20) до (180, 150, 300)', 'Распорка — цилиндр Ø16 от (220, 150, 20) до (340, 150, 250)',
    'Усиление — труба Ø30 со стенкой 4 от (20, 20, 20) до (380, 280, 20)', 'Модель соответствует цели: стойка на основании.',
    'Косынка — брус 60×10×60 в точке (120, 145, 20)', 'Скругли вертикальные рёбра косынки R15'].join('\n'),
  { rita: r1, prepare, current: { operations: [], bodies: [] }, direct: false });
  assert.deepEqual(r.rita.dropped, []);
  assert.equal(r.model.solids.size, 6);
  assert.ok(r.operations.some((o) => o.operation === 'createSweep') && r.operations.filter((o) => o.operation === 'createRevolve').length === 2);
  assert.ok(r.operations.some((o) => /уменьшено/.test(o.note ?? '')), 'радиус уменьшен с пометкой');
});

test('изделия из серии в приложении: уголок, фланец, корпус, стойка с косынками, рама с подкосами, шкаф с дверцей', async () => {
  const r1 = fresh();
  const build = (q) => planWithRita(q, null, { rita: r1, prepare, current: { operations: [], bodies: [] } });
  const u = r1.product('Кронштейн уголок 100×80×60 толщиной 6 с двумя отверстиями Ø9 на каждой полке');
  assert.deepEqual([u.name, u.params.t, u.params.n, u.params.d], ['уголок', 6, 2, 9]);
  assert.equal((await build('Кронштейн уголок 100×80×60 толщиной 6 с двумя отверстиями Ø9 на каждой полке')).model.solids.size, 1, 'полки объединены');
  const f = r1.product('Фланец Ø150 толщиной 15 с 6 отверстиями М10 на окружности 110 и центральным отверстием Ø50');
  assert.deepEqual([f.params.D, f.params.t, f.params.n, f.params.hd, f.params.pcd, f.params.d0], [150, 15, 6, 11, 110, 50], 'M10 — отверстие 11 по ISO 273');
  assert.equal(f.commands[0].cmd, 'cylinder');
  const k = await build('Корпус для электроники 200×120×60 со стенкой 3 и крышкой');
  assert.equal(k.model.solids.size, 2); assert.deepEqual(k.rita.dropped, [], 'оболочка одна — без второй из разбора фразы');
  assert.equal((await build('Стойка на основании: плита 300×200×20, труба Ø60 высотой 400 по центру, четыре косынки у основания трубы')).model.solids.size, 6);
  const fr = await build('Рама станка 1200×800 из бруса 60×60 высотой 700 с подкосами в углах');
  assert.equal(fr.model.solids.size, 14); assert.deepEqual(fr.rita.dropped, []);
  assert.ok(fr.operations.filter((o) => o.operation === 'createSweep').length === 4, 'четыре подкоса по отрезкам');
  assert.equal((await build('Шкаф 600×400×1800 с тремя полками и дверцей')).model.solids.size, 9);
  assert.equal(r1.product('Шкаф 600×400×1800 с двумя дверцами').commands.filter((c) => c.args.name === 'дверца').length, 1, 'две дверцы — одной командой в двух точках');
});
