// Рита — мозг инженера (D-30, Rita/kb/55-engineer-mind.sql, rita-engineer.mjs): род изделия и наследование,
// модули, пропорции, назначение, инженерные правила, оценка конструкции, пояснение решений и граф вывода.
import test from 'node:test';
import assert from 'node:assert/strict';
import { createRita } from '../../Rita/js/rita.mjs';
import { planWithRita } from '../../Rita/js/rita-pipeline.mjs';
import { resolveProduct, evalExpr, namesIn } from '../../Rita/js/rita-engineer.mjs';
import { loadSnapshot } from '../../Rita/tools/eval.mjs';
import { kernelOperations } from '../../assets/js/cad/cad-doc.mjs';
import { aiDocument } from '../../assets/js/cad/cad-ai-document.mjs';

const r1 = createRita(loadSnapshot());
const prepare = (ops) => { const k = kernelOperations(aiDocument(ops)); if (!k.ok) throw new Error(k.error); return k.resolved; };
const build = (q) => planWithRita(q, null, { rita: r1, prepare, current: { operations: [], bodies: [] } });

test('род изделия: стул — табурет со спинкой, письменный стол — стол; параметры и схема наследуются', () => {
  const chair = resolveProduct('стул', r1.kb);
  assert.deepEqual(chair.chain, ['стул', 'табурет']);
  assert.equal(chair.family, 'legs');
  assert.match(chair.template, /name=сиденье[\s\S]*name=спинка/, 'схема табурета и спинка поверх');
  const p = r1.product('Стул');
  assert.deepEqual(p.commands.map((c) => c.args.name), ['сиденье', 'ножка', 'царга', 'стойка спинки', 'спинка']);
  assert.equal(r1.product('Письменный стол').params.W, 600);
  assert.equal(r1.product('Детский стол').params.H, 580);
});

test('пропорции: не названное считается от названного; функции выражений', () => {
  const long = r1.product('Стол длиной 1600 и высотой 760');
  assert.deepEqual([long.params.L, long.params.W, long.params.H], [1600, 880, 760], 'ширина — от длины');
  assert.equal(r1.product('Стол 1000×600').params.s, 50);
  const t = r1.product('Стол 1600×900');
  assert.equal(t.params.W, 900);
  assert.equal(r1.product('Стол').params.W, 660, 'ширина — 0,55 длины');
  assert.equal(r1.product('Стеллаж 800×300×2100').params.n, 7, 'полки через 350 мм');
  assert.ok(Math.abs(evalExpr('sin(30)', {}) - 0.5) < 1e-9);
  assert.equal(evalExpr('step(n)*(L-2*t)', { n: 0, L: 800, t: 18 }), 0);
  assert.deepEqual(namesIn('box size={L-2*t},{W},4 at={ifz(pcd, D*0.72)}'), ['L', 't', 'W', 'pcd', 'D']);
});

test('назначение: изделие не названо — Рита понимает, что нужно', () => {
  assert.equal(r1.product('Нужно где-то хранить книги, высотой 2000').name, 'стеллаж');
  assert.equal(r1.product('Нужно где-то хранить книги, высотой 2000').params.H, 2000);
  assert.equal(r1.product('Хочу посадить цветы').name, 'кашпо');
  assert.equal(r1.product('Сделай что-нибудь для птиц').name, 'скворечник');
  assert.equal(r1.product('Стол для работы за компьютером').name, 'письменный стол', 'уточнение рода по назначению');
  assert.equal(r1.product('Где спать гостю?').name, 'кровать');
  assert.match(r1.product('Хочу посадить цветы').brief.join(' '), /по назначению/);
});

test('модули: ящик вместо передней царги, два ящика, колёса поднимают корпус, «без» — нет', async () => {
  const one = r1.product('Стол 1200×800 с ящиком');
  assert.deepEqual(one.options, ['ящик']);
  assert.ok(!one.commands.some((c) => c.args.name === 'царга_передняя'), 'передняя царга заменена ящиком');
  const two = r1.product('Письменный стол с двумя ящиками');
  assert.equal(two.commands.find((c) => c.args.name === 'ящик').args.at.length, 2);
  assert.deepEqual(r1.product('Стол без ящика').options, []);
  const r = await build('Стол 1200×800 с ящиком');
  assert.deepEqual(r.rita.engineering, [], 'ящик висит под столешницей — проверка его не двигает');
  assert.deepEqual(r.rita.dropped, []);
  const w = r1.product('Тумба на колёсах');
  assert.equal(w.params.z0, 70);
  assert.equal(w.commands.find((c) => c.args.name === 'дно').args.at[2], 70);
  const rw = await build('Тумба на колёсах');
  assert.deepEqual(rw.rita.dropped, [], '«на колёсах» — не объединение колеса с тумбой');
  assert.equal(rw.model.solids.size, 10);
});

test('все изделия базы строятся ядром без снятых шагов и без правок проверки', async () => {
  for (const p of r1.kb.tables.product) {
    const word = String(p.words).split(',')[0];
    const r = await build(word[0].toUpperCase() + word.slice(1));
    assert.equal(r.rita.product, p.name, word);
    assert.deepEqual(r.rita.dropped, [], `${p.name}: ${JSON.stringify(r.rita.dropped)}`);
    assert.deepEqual(r.rita.engineering, [], `${p.name}: ${r.rita.engineering.join('; ')}`);
    assert.ok(!r.rita.advice.some((a) => a.id === 'overlap'), `${p.name}: детали друг в друге`);
  }
});

test('инженерные правила: прогиб полок, длинная столешница, край фланца, место для ног', () => {
  const ids = (q) => r1.product(q).checks.map((c) => c.id);
  assert.ok(ids('Стеллаж 1000×300×2000').includes('shelf-sag'));
  assert.ok(!ids('Стеллаж 800×300×2000').includes('shelf-sag'));
  assert.ok(ids('Стол 2400×900').includes('top-sag'));
  assert.ok(ids('Фланец Ø100 с 8 отверстиями М12 на окружности 80').includes('flange-edge'));
  assert.ok(ids('Стол 1200×700, высота 650').includes('desk-legroom'));
  assert.deepEqual(ids('Детский стол'), [], 'детскому столу — своя норма места для ног');
  const c = r1.product('Стеллаж 1000×300×2000').checks.find((x) => x.id === 'shelf-sag');
  assert.match(c.msg, /964 мм при толщине 18/);
  assert.match(c.advice, /22 мм/);
});

test('оценка конструкции: высокое и узкое, центр тяжести за опорой, детали друг в друге', () => {
  const a = (rcl) => r1.assess(r1.parse(rcl).commands).map((x) => x.id);
  assert.deepEqual(a('box name=колонна size=100,100,1000'), ['tall']);
  assert.deepEqual(a('box name=стойка size=40,40,600\nbox name=консоль size=600,40,40 at=0,0,600'), ['com']);
  assert.deepEqual(a('box name=плита size=200,200,20\nbox name=брусок size=50,50,50 at=10,10,5'), ['overlap']);
  assert.deepEqual(a('box name=корпус size=200,200,100\nbox name=вырез size=50,50,50 at=10,10,60\nsubtract body=корпус with=вырез'), [], 'вычитание — нарочно');
});

test('пояснение решений и граф вывода: что из запроса, что принято, откуда деталь', () => {
  const p = r1.product('Стол 1400×800 с ящиком');
  assert.match(p.brief.join('\n'), /Из запроса: длина 1400, ширина 800/);
  assert.match(p.brief.join('\n'), /Принято: высота стола 750/);
  assert.match(p.brief.join('\n'), /Модули: ящик/);
  const g = p.graph;
  const has = (from, to, kind) => g.edges.some((e) => e.from === from && e.to === to && e.kind === kind);
  assert.ok(has('text:стол', 'product:стол', 'names'));
  assert.ok(has('option:ящик', 'product:стол', 'adds'));
  assert.ok(has('param:H', 'param:s', 'derives'), 'сечение ножки — от высоты');
  const drawer = g.nodes.find((n) => n.kind === 'part' && /^ящик/.test(n.label));
  assert.ok(has('option:ящик', drawer.id, 'adds'), 'ящик добавлен модулем');
  assert.ok(has('param:L', drawer.id, 'uses'));
  const chair = r1.product('Стул').graph;
  assert.ok(chair.edges.some((e) => e.from === 'product:стул' && e.to === 'product:табурет' && e.kind === 'is_a'));
  for (const e of g.edges) assert.ok(g.nodes.some((n) => n.id === e.from) && g.nodes.some((n) => n.id === e.to), `связь ${e.from} → ${e.to}`);
});

test('советы инженера — в отчёте конвейера и в итоге', async () => {
  const r = await build('Стеллаж 1000×300×2000');
  assert.ok(r.rita.advice.some((a) => a.id === 'shelf-sag'));
  assert.ok(r.rita.advice.some((a) => a.id === 'tall'));
  assert.match(r.summary, /советы инженера/);
  assert.ok(r.rita.brief.length >= 3);
  assert.ok(r.rita.graph.nodes.length > 5);
});

test('модель называет изделие строкой — Рита строит его по своей схеме; нумерация строк своя', async () => {
  const r = await planWithRita('кабинет', async () => 'Основание — плита 2000×1500×20\nСтол 1200×700 с ящиком\nПокрась основание в серый',
    { rita: r1, prepare, current: { operations: [], bodies: [] }, direct: false });
  assert.deepEqual(r.rita.dropped, []);
  assert.ok(r.rita.rcl.includes('name=ящик'), r.rita.rcl);
  const lines = r.rita.steps.map((s) => s.line);
  assert.deepEqual(lines, [0, 1, 2]);
  assert.match(r.rita.steps[2].rcl, /^color body=основание/);
});

// ── Самообучение (rita-mind.mjs, D-32) ──
import { generalizeProduct, wordForms, lemma, reflect } from '../../Rita/js/rita-mind.mjs';
import { useLibrary } from '../../Rita/js/rita-library.mjs';
import * as libCore from '../../assets/js/cad/library/lib-core.mjs';

// Изделия библиотеки (команда part) — как в редакторе: схемы и образцы с ними тоже проверяются.
useLibrary(libCore);

test('самообучение: постройка → схема изделия от габарита; повторяет постройку, строится под другой размер', async () => {
  const fresh = createRita(loadSnapshot());
  const cmds = fresh.parse('box name=сиденье size=400,400,60 at=0,0,360\nbox name=ножка size=40,40,360 at=20,20,0;340,20,0;20,340,0;340,340,0\nbox name=подушка size=400,400,80 at=0,0,420').commands;
  const g = fresh.learnProduct('пуф', cmds, { text: 'Спроектируй пуф' });
  assert.ok(g.fidelity && g.scaled && g.learned);
  assert.equal(g.product.defaults, 'L=400;W=400;H=500');
  assert.match(g.product.template, /name=ножка size=40,40,\{0\.72\*H\} at=20,20,0;\{L-20-40\},20,0/, 'сечение ножки и отступ — числами, у дальнего края — от края');
  const p = fresh.product('Пуф 800×600×450');
  assert.deepEqual(p.commands.find((c) => c.args.name === 'ножка').args.at, [[20, 20, 0], [740, 20, 0], [20, 540, 0], [740, 540, 0]]);
  const r = await planWithRita('Пуф 800×600×450', null, { rita: fresh, prepare, current: { operations: [], bodies: [] } });
  assert.deepEqual(r.rita.dropped, []);
  assert.equal(r.model.solids.size, 6);
  // Сдвинутая постройка — в начало координат; форма по сечениям — доли габарита.
  const moved = generalizeProduct('обтекатель малый', fresh.parse('loft name=тело stations=100:20:20:50;250:120:120:0;500:20:20:50').commands, { kb: fresh.kb, compile: (c) => fresh.compile(c) });
  assert.ok(moved.fidelity, moved.product.template);
  assert.match(moved.product.template, /stations=0:/);
  assert.deepEqual(generalizeProduct('x', [], { kb: fresh.kb, compile: (c) => fresh.compile(c) }).error ? 1 : 0, 1);
});

test('слова изделия: падежи и начальная форма', () => {
  assert.deepEqual(wordForms('пуф'), ['пуф', 'пуфа', 'пуфу', 'пуфом', 'пуфы', 'пуфе']);
  assert.deepEqual(wordForms('банкетка'), ['банкетка', 'банкетку', 'банкетки', 'банкеткой', 'банкетке']);
  assert.deepEqual(wordForms('тахта'), ['тахта', 'тахту', 'тахты', 'тахтой', 'тахте']);
  assert.equal(lemma('банкетку'), 'банкетка');
  assert.equal(lemma('пуф'), 'пуф');
  assert.equal(r1.objectOf('Спроектируй, пожалуйста, новую банкетку для прихожей').word, 'банкетка');
  assert.equal(r1.objectOf('Сделай стол 1200×800').known, true);
});

test('вопросы Риты: незнакомое — что это и размеры; знакомое — что принято само; ответ «как скамья» → изделие', () => {
  const fresh = createRita(loadSnapshot());
  const q = fresh.ask('Сделай банкетку для прихожей');
  assert.deepEqual(q.map((x) => x.kind), ['unknown_product', 'size']);
  assert.ok(q[0].options.length >= 3 && q[0].options.every((o) => o.startsWith('как ')));
  const x = fresh.answer(q[0], 'Это как скамья, только короче: 1000×350, высота 420');
  assert.equal(x.kind.base, 'скамья');
  const p = fresh.product('Банкетку 900×300');
  assert.equal(p.name, 'банкетка');
  assert.deepEqual([p.params.L, p.params.W, p.params.H], [900, 300, 420]);
  assert.ok(p.commands.some((c) => c.args.name === 'опора'), 'устройство скамьи');
  const known = fresh.ask('Стол 1200×800');
  assert.ok(known.some((k) => k.kind === 'assumption' && k.param === 'H'));
});

test('модель построила незнакомое — Рита предлагает запомнить; после «запомни» строит сама', async () => {
  const fresh = createRita(loadSnapshot());
  const reply = 'Каркас — брус 1800×40×40 в точке (0, 0, 0)\nКаркас 2 — брус 1800×40×40 в точке (0, 560, 0)\nСпинка — брус 1800×40×600 в точке (0, 560, 40)\nСиденье — плита 1800×600×120 в точке (0, 0, 40)';
  const r = await planWithRita('Спроектируй тахту', async () => reply, { rita: fresh, prepare, current: { operations: [], bodies: [] }, direct: false });
  assert.equal(r.rita.learnable?.name, 'тахта');
  assert.equal(r.rita.questions[0].kind, 'remember');
  fresh.kb.addProduct({ product: r.rita.learnable.product, kind: r.rita.learnable.kind });
  const again = await planWithRita('Тахта 2000×800×700', null, { rita: fresh, prepare, current: { operations: [], bodies: [] } });
  assert.equal(again.rita.product, 'тахта');
  assert.equal(again.rita.mode, 'rita', 'без модели');
});

test('оценка опыта: что доверить, что отклонить, что спросить, что учить', () => {
  const kb = { tables: { product: [{ name: 'пуф', words: 'пуф,пуфа' }, { name: 'тахта', words: 'тахта,тахту' }] } };
  const out = reflect([
    { request: 'Пуф 600×500', score: 1 }, { request: 'пуф в прихожую', score: 1 }, { request: 'тахта', score: -1 }, { request: 'Тахту 2000', score: -1 },
    { request: 'тахта широкая', score: -1 }, { request: 'кронштейн хитрый', score: -1, unknown: ['хитрый'] }, { request: 'держак', score: -1, unknown: ['держак'] },
    { request: 'держак 2', score: 0, unknown: ['держак'] }, { request: 'плита', score: -1, correction: 'box name=плита size=100,100,10' },
  ], kb);
  assert.equal(out.products['пуф'].verdict, 'trusted');
  assert.equal(out.products['тахта'].verdict, 'rejected');
  assert.deepEqual(out.words[0], { word: 'держак', n: 2 });
  assert.ok(out.questions.some((q) => q.kind === 'unknown_word' && q.subject === 'держак'));
  assert.ok(out.questions.some((q) => q.kind === 'failed' && /кронштейн хитрый/.test(q.subject)));
  assert.deepEqual(out.examples, [{ text: 'плита', expect: 'box name=плита size=100,100,10' }]);
});

test('оборудование: конвейер, тележка, корпус подшипника, бункер — устройство, назначение, правила', async () => {
  const c = r1.product('Конвейер 4000×800');
  const rollers = c.commands.find((x) => x.args.name === 'ролик');
  assert.equal(rollers.args.at.length, c.params.n, 'ролики по всей длине');
  assert.ok(rollers.args.at.every((p) => p[0] >= c.params.dr && p[0] <= 4000 - c.params.dr + 1e-6));
  assert.equal(r1.product('Нужно перемещать коробки между цехами, длина 6000').name, 'конвейер', 'назначение сильнее слова «коробки»');
  assert.equal(r1.product('Нужно перемещать коробки между цехами, длина 6000').params.L, 6000);
  assert.ok(r1.product('Конвейер 6000×800').commands.some((x) => x.args.name === 'ножка средняя'), 'длинный — средние ножки');
  const b = await build('Корпус подшипника под вал Ø50');
  assert.equal(b.model.solids.size, 1, 'основание и корпус — одно тело');
  assert.equal(r1.product('Корпус подшипника под вал Ø50').params.d, 50);
  assert.ok(r1.product('Тележка с колёсами Ø80').checks.some((x) => x.id === 'cart-wheels'));
  assert.ok(r1.product('Конвейер с роликами Ø40 шагом 500').checks.some((x) => x.id === 'conv-pitch'));
  const h = r1.product('Бункер');
  const legs = r1.compile(h.commands).bodies.filter((x) => /^стойка/.test(x.name)), frame = r1.compile(h.commands).bodies.filter((x) => /^рама/.test(x.name));
  assert.ok(legs.every((l) => frame.some((f) => Math.abs(f.box[0][2] - l.box[1][2]) < 1e-6)), 'стойки держат раму');
  const r = await build('Бункер');
  assert.deepEqual(r.rita.engineering, []);
});

test('граф хода работы: запрос → изделие или шаги модели → команды → операции ядра; советы и вопросы', async () => {
  const r = await build('Стол 1200×800 с ящиком');
  const f = r.rita.flow;
  const ids = new Set(f.nodes.map((n) => n.id));
  for (const e of f.edges) assert.ok(ids.has(e.from) && ids.has(e.to), `${e.from} → ${e.to}`);
  assert.ok(f.edges.some((e) => e.from === 'request' && e.to === 'p:product:стол'));
  assert.ok(f.nodes.some((n) => n.kind === 'op' && n.label === 'createBox'));
  assert.ok(f.edges.some((e) => e.kind === 'builds' && e.from.startsWith('p:part:') && e.to.startsWith('cmd:')), 'деталь изделия → её команда');
  const m = await planWithRita('x', async () => 'Основание — плита 300×200×20\nОтверстие Ø500 в центре основания', { rita: r1, prepare, current: { operations: [], bodies: [] }, direct: false, repairs: 0 });
  const g = m.rita.flow;
  assert.ok(g.nodes.some((n) => n.kind === 'step' && n.line === 0) && g.nodes.some((n) => n.kind === 'dropped'), 'снятое — отдельным узлом');
});

test('несколько изделий в одной фразе: каждое по своей схеме, в ряд с проходом; одна вещь с модулями — не набор', async () => {
  const set = r1.compose('Рабочее место: письменный стол, стул и тумба на колёсах');
  assert.deepEqual(set.items.map((i) => i.prod.name), ['письменный стол', 'стул', 'тумба']);
  const bodies = r1.compile(set.commands).bodies;
  const span = (re) => { const bs = bodies.filter((b) => re.test(b.name)).map((b) => b.box); return [Math.min(...bs.map((b) => b[0][0])), Math.max(...bs.map((b) => b[1][0]))]; };
  const desk = span(/^столешница/), chair = span(/^сиденье/);
  assert.ok(chair[0] - desk[1] >= 300 - 1e-6, `проход между столом и стулом: ${chair[0] - desk[1]}`);
  const r = await build('Рабочее место: письменный стол, стул и тумба на колёсах');
  assert.deepEqual(r.rita.dropped, []);
  assert.equal(r.model.solids.size, 29);
  assert.equal(r.rita.set.length, 3);
  assert.equal(r1.compose('Шкаф с двумя дверцами и тремя полками'), null, 'одна вещь с модулями');
  assert.equal(r1.compose('Стол 1200×800, покрась в белый'), null);
  const line = await build('Линия: конвейер 3000×600 и рольганг 2000×600');
  assert.deepEqual(line.rita.dropped, []);
});

test('самооценка опыта на компьютере: журнал приложения (оценки) → reflect с изделиями, выученными здесь', async () => {
  const fs = await import('node:fs'), os = await import('node:os'), path = await import('node:path');
  const sqlite = await import('node:sqlite');
  const { createJournalStore } = await import('../../ai-cad-desktop/shell/rita-journal.mjs');
  const dir = fs.mkdtempSync(path.join(os.tmpdir(), 'rita-journal-'));
  try {
    const j = createJournalStore({ file: path.join(dir, 'rita-experience.jsonl'), dbFile: path.join(dir, 'rita-experience.sqlite'), sqlite });
    j.saveLearned({ learned: [], lexemes: [], products: [{ product: { name: 'пуф', words: 'пуф,пуфа', dims: 'L,W,H', defaults: 'L=400', template: 'box size={L},{L},{L}' }, kind: {} }] });
    for (const [request, score, correction] of [['Пуф 600×500', 1, null], ['пуф для прихожей', 1, null], ['плита', -1, 'box name=плита size=100,100,10'], ['держатель хитрый', -1, null]]) j.rate({ request, score, correction });
    // Тот же расчёт, что ritaReflect в ai-cad-desktop/main.mjs.
    const kb = JSON.parse(fs.readFileSync(new URL('../../Rita/snapshot/kb.json', import.meta.url), 'utf8'));
    const product = [...kb.tables.product, ...j.learned().products.map((p) => p.product)];
    const rows = j.query('SELECT request, score, correction FROM ratings ORDER BY id DESC LIMIT 100', 100).rows;
    const out = reflect(rows, { tables: { product } });
    assert.equal(out.products['пуф'].verdict, 'trusted');
    assert.deepEqual(out.examples, [{ text: 'плита', expect: 'box name=плита size=100,100,10' }]);
    assert.ok(out.questions.some((q) => q.kind === 'failed' && /держатель/.test(q.subject)));
    assert.equal(j.learned().products.length, 1, 'изделия сохраняются в выученном компьютера');
  } finally { fs.rmSync(dir, { recursive: true, force: true }); }
});

test('связи изделий в наборе и вопрос вместо ошибки без модели', async () => {
  const ok = r1.compose('Рабочее место: письменный стол и стул');
  assert.ok(!ok.checks.some((c) => c.id === 'pair-desk-chair'), 'стол 750 и стул 450 — удобно');
  const bad = r1.compose('Рабочее место: письменный стол и барный стул');
  assert.ok(bad.checks.some((c) => c.id === 'pair-desk-chair'), 'барный стул к письменному столу — высоко');
  assert.match(bad.brief.join(' '), /разница высот стола и сиденья/);
  const bed = r1.compose('Спальня: кровать и прикроватная тумба');
  assert.ok(!bed.checks.some((c) => c.id === 'pair-bed-stand'));
  await assert.rejects(() => planWithRita('Сделай банкетку', null, { rita: r1, prepare, current: { operations: [], bodies: [] } }),
    (err) => /Не знаю, что такое «банкетка»/.test(err.message) && err.rita.questions[0].kind === 'unknown_product');
});

test('Рита исправляет свою конструкцию по своим правилам: «надёжно», «по нормам», improve', async () => {
  const t = r1.product('Стол 2400×900', { improve: true });
  assert.deepEqual(t.checks, [], 'замечаний не осталось');
  assert.equal(t.params.t, 37);
  assert.deepEqual(t.fixed.map((f) => [f.id, f.k, f.from, f.to]), [['top-sag', 't', 25, 37]]);
  assert.match(t.brief.join(' '), /Исправлено по правилам: толщина столешницы 25 → 37/);
  assert.ok(r1.product('Стол 2400×900').checks.some((c) => c.id === 'top-sag'), 'без improve — только замечание');
  const conv = r1.product('Конвейер с роликами Ø40 шагом 500', { improve: true });
  assert.equal(conv.params.pitch, 320);
  const f = r1.product('Фланец Ø100 с 12 отверстиями М12', { improve: true });
  assert.deepEqual(f.checks, []);
  const r = await build('Стеллаж 1000×300×2000, сделай надёжно');
  assert.ok(!r.rita.advice.some((a) => a.id === 'shelf-sag'));
  assert.ok(r.rita.brief.some((b) => /Исправлено по правилам/.test(b)));
});
