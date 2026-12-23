// Контракт rita-answer/1 и сборщик богатого ответа из результата мышления (Rita/ai-engineer/36 §4, подорожка Ф9-L4,
// задача f9-4-1). Проверяется настоящий путь: реплика проходит цикл RitaThink::think, а порт answer (RitaAnswer поверх
// RitaAnswerBlocks) собирает документ из блоков. Вид блока, порядок и обязательные поля — данные rita_answer_block,
// слова — словарь lang.answer; проверяются точные виды, порядок и полнота блоков, а также форма по контракту.
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdirSync, symlinkSync, readFileSync } from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { mkdtempSync } from './_tmp.mjs';
import { createDocument, FakeNode } from './fake-admin-dom.mjs';
import {
  renderAnswer, renderBlock, chartGeometry, chartSvg, projectEdges, sceneFromRcl, openInCad,
} from '../js/rita-answer-render.mjs';
import { openRclInEditor, pendingRcl } from '../../assets/js/cad/cad-answer-render.mjs';

const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;
const KINDS = ['text', 'list', 'table', 'chart', 'formula', 'model3d', 'code', 'sources', 'thought'];

// Своя папка kb собирается ссылками на НАСТОЯЩИЕ файлы Rita/kb плюс новый словарь ответа. Так проверка идёт на
// реальной картине мира, но не зависит от чужих рабочих файлов соседних дорожек.
function makeKbDir(base) {
  const dir = path.join(base, 'kb');
  mkdirSync(dir, { recursive: true });
  const tracked = execFileSync('git', ['ls-files', 'Rita/kb'], { encoding: 'utf8' }).split('\n').filter(Boolean);
  const rels = new Set([...tracked.map((f) => f.slice('Rita/kb/'.length)), '99-lang-answer.sql']);
  for (const rel of rels) {
    const dst = path.join(dir, rel);
    mkdirSync(path.dirname(dst), { recursive: true });
    symlinkSync(path.resolve('Rita/kb', rel), dst);
  }
  return dir;
}

function run() {
  const base = mkdtempSync(path.join(os.tmpdir(), 'rita-answer-'));
  const memDir = path.join(base, 'memory');
  const kbDir = makeKbDir(base);
  const code = `
    putenv('RITA_AUTOSYNC=off'); putenv('RITA_CONTRACTS=');
    require 'Rita/brain/core/think/RitaThink.php';
    require_once 'Rita/brain/ports/RitaPorts.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(getenv('RITA_KB_DIR'), getenv('RITA_MEMORY_DIR'));
    $ctx = new RitaPorts($mem);
    $think = new RitaThink($mem);
    $blocks = new RitaAnswerBlocks($mem);
    $out = [];

    // 1. Реестр видов блока и сборка каждого вида из формы (данные rita_answer_block).
    $out['kinds'] = $blocks->kinds();
    $made = [];
    $made['text'] = $blocks->make('text', ['md' => 'hello']);
    $made['list'] = $blocks->make('list', ['items' => ['a', 'b'], 'ordered' => true]);
    $made['table'] = $blocks->make('table', ['columns' => ['a', 'b'], 'rows' => [['1', '2']]]);
    $made['chart'] = $blocks->make('chart', ['type' => 'line', 'series' => [['name' => 'v', 'points' => [1, 2, 3]]]]);
    $made['formula'] = $blocks->make('formula', ['tex' => 'F = m a']);
    $made['model3d'] = $blocks->make('model3d', ['rcl' => 'box 10 10 10']);
    $made['code'] = $blocks->make('code', ['text' => 'print(1)', 'lang' => 'python']);
    $made['sources'] = $blocks->make('sources', ['items' => [['title' => 'T', 'url' => 'http://x', 'trust' => 0.5]]]);
    $made['thought'] = $blocks->make('thought', ['steps' => ['s1'], 'collapsed' => true]);
    $out['made'] = $made;

    // 2. Полнота блока по реестру и запрет пустого обязательного поля.
    $out['missing_table'] = $blocks->missing(['kind' => 'table', 'columns' => ['a'], 'rows' => []]);
    $out['missing_chart'] = $blocks->missing(['kind' => 'chart', 'type' => 'line']);
    try { $blocks->make('text', []); $out['throw_text'] = false; } catch (Throwable $e) { $out['throw_text'] = true; }
    try { $blocks->make('nope', ['md' => 'x']); $out['throw_kind'] = false; } catch (Throwable $e) { $out['throw_kind'] = true; }

    // 3. Результат мышления, где все виды пришли готовыми полями (путь инженерных решателей Ф5–Ф7).
    $rich = [
      'reply' => 'beam check done', 'query' => 'beam', 'competence' => 'engineering', 'turn' => 3,
      'table' => ['columns' => ['P', 'v'], 'rows' => [['10', '0.1']], 'caption' => 'loads'],
      'chart' => ['type' => 'line', 'series' => [['name' => 'v', 'points' => [0, 1, 2]]]],
      'formula' => ['tex' => '\\\\sigma = M / W', 'explain' => 'stress'],
      'model3d' => ['rcl' => 'beam 200 100 12'],
      'code' => ['text' => 'solve()', 'lang' => 'php'],
      'sources' => [['title' => 'GOST', 'url' => 'https://std/1', 'trust' => 0.9]],
      'plan' => [['text' => 'check stress'], ['text' => 'check deflection']],
      'trace' => [['stage' => 'solve', 'outcome' => 'ok']],
      'claims' => [],
    ];
    $out['rich'] = $ctx->port('answer')->call(['think' => $rich]);
    $out['rich_bad'] = RitaContract::check('rita-answer', $out['rich']);

    // 4. Настоящий путь: вопрос цикла мышления → порт answer собирает документ.
    $r = $think->think('ans1', 'Сколько будет 12 умножить на 7?', ['now' => '12:00']);
    $out['math'] = ['query' => $r['query'], 'answer' => $ctx->port('answer')->call(['think' => $r])];

    // 5. Пробел знания: ответ исследования приходит полем seek, порт берёт его происхождение.
    $r2 = $think->think('ans2', 'Сколько колёс у стула?', ['now' => '12:00']);
    $out['seek'] = ['query' => $r2['query'], 'seek' => $r2['seek'] !== null,
      'answer' => $ctx->port('answer')->call(['think' => $r2])];

    // 6. Выбор видов: только text и formula, порядок — по реестру, не по входу.
    $out['only'] = $ctx->port('answer')->call(['think' => $rich, 'forms' => ['formula', 'text']]);

    // 7. Пример порта проходит форму контракта.
    $out['selfcheck'] = $ctx->port('answer')->selfCheck();

    // 8. Правила выбора формы rita_answer_form_rule (f9-4-2): свод и порог вырожденной выведенной формы.
    $form = new RitaAnswerForm($mem, $blocks);
    $out['rules'] = array_keys($form->rules());
    $out['gate_single'] = $ctx->port('answer')->call(['think' => ['reply' => 'one step', 'plan' => [['text' => 'step']]]]);
    $out['gate_seq'] = $ctx->port('answer')->call(['think' => ['reply' => 'two steps', 'plan' => [['text' => 'step one'], ['text' => 'step two']]]]);

    // 9. Деградация в связный текст для голоса: документ богатого ответа → один текст, все числа сохранены.
    $out['voice'] = $out['rich']['text'];

    // 10. Правило начала: ответ на «да/нет» начинается со слова согласия или отказа.
    $out['yesno'] = $ctx->port('answer')->call(['think' => ['reply' => 'Это верно, да.', 'act' => 'question_yesno']])['text'];

    // 11. Правило начала: числовой ответ начинается числом с единицей.
    $out['number'] = $ctx->port('answer')->call(['think' => ['reply' => 'радиус равен 84 мм',
      'solution' => ['ok' => true, 'answer' => '84 мм']]])['text'];

    // 12. Подсказка отрисовки: сравнение (три объекта по двум свойствам) — таблица; длинный текст — заголовки.
    $ans = new RitaAnswer($mem);
    $cmp = $ctx->port('answer')->call(['think' => ['reply' => 'compare objects', 'table' => ['columns' => ['a', 'b'],
      'rows' => [['1', '2'], ['3', '4'], ['5', '6']]]]]);
    $out['advice_compare'] = $ans->advice(['reply' => 'compare objects'], $cmp);
    $long = $ctx->port('answer')->call(['think' => ['reply' => str_repeat('slovo ', 200)]]);
    $out['advice_long'] = $ans->advice(['reply' => 'slovo'], $long);

    echo json_encode($out, JSON_UNESCAPED_UNICODE);
  `;
  const r = spawnSync('php', ['-d', 'memory_limit=1536M', '-r', code], {
    encoding: 'utf8', timeout: 120000,
    env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir, RITA_KB_DIR: kbDir },
  });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  return JSON.parse(r.stdout);
}

test('rita-answer/1: контракт, реестр видов и сборка каждого блока из формы', { skip: !hasPhp }, () => {
  const out = run();

  // 1. Девять видов блока контракта в порядке реестра (данные rita_answer_block).
  assert.deepEqual(out.kinds, KINDS);

  // 2. Каждый блок собирается и несёт свой вид; заголовки по умолчанию из данных.
  for (const k of KINDS) assert.equal(out.made[k].kind, k);
  assert.equal(out.made.sources.title, 'Источники');
  assert.equal(out.made.thought.title, 'Как я думала');
  assert.equal(out.made.list.title, 'Порядок');
  assert.equal(out.made.table.columns.length, 2);
  assert.equal(out.made.formula.tex, 'F = m a');
  assert.equal(out.made.thought.collapsed, true);

  // 3. Полнота блока: пустое обязательное поле названо; неизвестный вид и дыра — исключение.
  assert.deepEqual(out.missing_table, ['rows']);
  assert.deepEqual(out.missing_chart, ['series']);
  assert.equal(out.throw_text, true);
  assert.equal(out.throw_kind, true);
});

test('rita-answer/1: документ из результата мышления — все виды, порядок и форма контракта', { skip: !hasPhp }, () => {
  const out = run();
  const a = out.rich;

  // 1. Документ и порядок блоков — по реестру: text, list, table, chart, formula, model3d, code, sources, thought.
  assert.equal(a.schema, 'rita-answer/1');
  assert.deepEqual(a.blocks.map((b) => b.kind), KINDS);

  // 2. Явные поля результата взяты как есть (путь инженерных решателей).
  assert.deepEqual(a.blocks.find((b) => b.kind === 'formula').tex, '\\sigma = M / W');
  assert.equal(a.blocks.find((b) => b.kind === 'model3d').rcl, 'beam 200 100 12');
  assert.equal(a.blocks.find((b) => b.kind === 'code').lang, 'php');
  assert.equal(a.blocks.find((b) => b.kind === 'sources').items[0].url, 'https://std/1');
  assert.equal(a.blocks.find((b) => b.kind === 'chart').type, 'line');

  // 3. Список — шаги плана, которых нет в связном тексте (без повторов уже сказанного).
  assert.deepEqual(a.blocks.find((b) => b.kind === 'list').items, ['check stress', 'check deflection']);

  // 4. Происхождение и уверенность: явные источники есть — found; ход мысли — из следа.
  assert.equal(a.provenance, 'found');
  assert.equal(a.confidence, 0);
  assert.deepEqual(a.blocks.find((b) => b.kind === 'thought').steps, ['solve: ok']);

  // 5. Форма выходного документа — по контракту rita-answer/1.
  assert.deepEqual(out.rich_bad, []);
  assert.equal(a.form, KINDS.join(','));
});

test('rita-answer/1: настоящий путь — цикл мышления и порт answer; выбор видов и происхождение', { skip: !hasPhp }, () => {
  const out = run();

  // 1. Задача из цикла мышления: формула выведена из решения, происхождение — derived, уверенность из данных.
  assert.equal(out.math.query, 'math');
  const m = out.math.answer;
  assert.equal(m.schema, 'rita-answer/1');
  assert.equal(m.provenance, 'derived');
  assert.equal(m.confidence, 0.9);
  assert.ok(m.blocks.some((b) => b.kind === 'formula'));
  assert.ok(m.blocks.some((b) => b.kind === 'table'));
  assert.ok(m.blocks.some((b) => b.kind === 'text' && b.md.includes('84')));

  // 2. Пробел знания: ответ исследования пришёл полем seek, порт принял его происхождение и ход мысли.
  assert.equal(out.seek.query, 'seek_plan');
  assert.equal(out.seek.seek, true);
  assert.equal(out.seek.answer.schema, 'rita-answer/1');
  assert.ok(out.seek.answer.blocks.some((b) => b.kind === 'thought'));

  // 3. Выбор видов: остаются только text и formula, порядок — по реестру (text раньше formula).
  assert.deepEqual(out.only.blocks.map((b) => b.kind), ['text', 'formula']);

  // 4. Пример порта проходит форму контракта rita-answer/1.
  assert.deepEqual(out.selfcheck, []);
});

test('rita-answer/1: правила выбора формы rita_answer_form_rule и деградация в связный текст', { skip: !hasPhp }, () => {
  const out = run();

  // 1. Свод правил выбора формы — данные rita_answer_form_rule (каждая цепочка на месте).
  for (const t of ['text', 'yesno', 'number', 'formula', 'table', 'compare', 'numbers', 'series', 'plan', 'rcl', 'code', 'proof', 'trace', 'length'])
    assert.ok(out.rules.includes(t), `нет правила ${t}`);

  // 2. Порог выведенной формы: список выводится только из последовательности (два шага), не из одного.
  assert.ok(!out.gate_single.blocks.some((b) => b.kind === 'list'));
  assert.ok(out.gate_seq.blocks.some((b) => b.kind === 'list'));

  // 3. Деградация в связный текст: один текст, начинается с ответа, все числа блоков сохранены, ход мысли свёрнут.
  const v = out.voice;
  assert.equal(typeof v, 'string');
  assert.ok(v.startsWith('beam check done'));
  for (const n of ['10', '0.1', '200', '100', '12', 'M', 'W']) assert.ok(v.includes(n), `потеряно число ${n}`);
  assert.ok(v.includes('beam 200 100 12'));
  assert.ok(!v.includes('solve: ok'), 'свёрнутый ход мысли не должен читаться в голос');
  assert.ok(v.includes('check stress') && v.includes('check deflection'));

  // 4. Правило начала: ответ на «да/нет» — сначала слово согласия.
  assert.ok(out.yesno.startsWith('Да'), out.yesno);

  // 5. Правило начала: числовой ответ — сначала число с единицей.
  assert.ok(out.number.startsWith('84 мм'), out.number);

  // 6. Подсказка отрисовки: сравнение трёх объектов по двум свойствам — таблица; длинный текст — заголовки.
  assert.equal(out.advice_compare.compare, true);
  assert.equal(out.advice_long.headings, true);
});

// ── отрисовка блоков на странице /rita и в МИР 4D (f9-4-3) ────────────────────────────────────────────────────
// Имитация DOM с настоящим содержимым блоков: проверяются узлы (таблица, список, SVG-график, формула, код,
// источники, свёрнутый ход мысли) и числа отрисовки, а не только «что-то построилось».

/** Документ-имитация с SVG-пространством имён и текстовыми узлами (как браузерный document). */
function domDoc() {
  const doc = createDocument();
  doc.createElementNS = (_ns, tag) => doc.createElement(tag);
  doc.createTextNode = (t) => { const n = new FakeNode('#text', doc); n.textContent = String(t); return n; };
  doc.head = new FakeNode('head', doc);
  doc.documentElement = new FakeNode('html', doc);
  return doc;
}

const RICH = {
  schema: 'rita-answer/1', provenance: 'derived', confidence: 0.9,
  blocks: [
    { kind: 'text', md: 'Строка с **жирным**, *курсивом* и `кодом`.' },
    { kind: 'list', items: ['раз', 'два'], ordered: true, caption: 'Порядок' },
    { kind: 'table', columns: ['Профиль', 'Масса'], rows: [['№10', '8,6'], ['№12', '11,5']], caption: 'Сравнение' },
    { kind: 'chart', type: 'line', x: { label: 't' }, series: [{ name: 'v', points: [0, 1, 2] }], caption: 'Ряд' },
    { kind: 'formula', tex: 'F = m a', explain: 'сила' },
    { kind: 'model3d', rcl: 'stepped_shaft name=вал steps=40:50;30:80;20:40', caption: 'Вал' },
    { kind: 'code', text: 'print(1)', lang: 'php' },
    { kind: 'sources', items: [{ title: 'ГОСТ', url: 'https://std/1', trust: 0.5 }] },
    { kind: 'thought', steps: ['шаг 1', 'шаг 2'], collapsed: true, title: 'Как я думала' },
  ],
};

const KINDS_9 = ['text', 'list', 'table', 'chart', 'formula', 'model3d', 'code', 'sources', 'thought'];

test('отрисовка: документ rita-answer/1 → узлы всех девяти видов блоков', async () => {
  const doc = domDoc();
  const root = renderAnswer(RICH, { document: doc, buildScene: () => ({ ok: true, edges: [[[0, 0, 0], [10, 0, 0], [10, 10, 0]]] }) });
  assert.equal(root.getAttribute('data-rita-answer'), 'rita-answer/1');
  for (const k of KINDS_9) assert.ok(root.querySelector(`.rita-answer__${k === 'model3d' ? 'model' : k}`), `нет блока ${k}`);

  // Текст: абзац и разметка жирного, курсива, кода.
  assert.equal(root.querySelectorAll('.rita-answer__p').length, 1);
  assert.equal(root.querySelectorAll('strong').length, 1);
  assert.equal(root.querySelectorAll('em').length, 1);
  assert.equal(root.querySelectorAll('code').length >= 1, true);

  // Список: два пункта, нумерованный, с подписью.
  const items = root.querySelector('.rita-answer__items');
  assert.equal(items.tag, 'ol');
  assert.equal(items.children.length, 2);
  assert.equal(root.querySelector('.rita-answer__list').textContent.includes('Порядок'), true);

  // Таблица: два заголовка и четыре ячейки с точными значениями.
  assert.deepEqual(root.querySelectorAll('th').map((n) => n.textContent), ['Профиль', 'Масса']);
  assert.deepEqual(root.querySelectorAll('td').map((n) => n.textContent), ['№10', '8,6', '№12', '11,5']);

  // График: SVG с рядом-ломаной из трёх точек.
  const svg = root.querySelector('.rita-chart');
  assert.ok(svg);
  const poly = root.querySelector('.rita-chart__plot').querySelector('polyline');
  assert.equal(poly.getAttribute('points').split(' ').length, 3);

  // Формула и код: зависимость с пояснением и язык блока.
  assert.equal(root.querySelector('.rita-answer__tex').textContent, 'F = m a');
  assert.equal(root.querySelector('.rita-answer__explain').textContent, 'сила');
  assert.equal(root.querySelector('.language-php').textContent, 'print(1)');

  // Источники: ссылка с адресом.
  assert.equal(root.querySelector('.rita-answer__source').querySelector('a').getAttribute('href'), 'https://std/1');

  // Ход мысли свёрнут и несёт шаги.
  const thought = root.querySelector('.rita-answer__thought');
  assert.equal(thought.getAttribute('open'), null);
  assert.equal(root.querySelector('.rita-answer__steps').querySelectorAll('li').length, 2);

  // Знак происхождения — из данных.
  assert.equal(root.querySelector('.rita-answer__provenance').textContent, 'выведено');

  // Окно 3D-сцены: программа RCL-2 показана, кнопка «открыть в МИР 4D» есть, каркас построился.
  const model = root.querySelector('.rita-answer__model');
  assert.equal(model.querySelector('.rita-answer__open-cad').textContent, 'Открыть в МИР 4D');
  assert.equal(model.querySelector('.rita-answer__program').querySelector('code').textContent, 'stepped_shaft name=вал steps=40:50;30:80;20:40');
  const sceneData = await model.ritaSceneReady;
  assert.equal(sceneData.ok, true);
  assert.ok(model.querySelectorAll('polyline').length >= 1, 'каркас сцены не построен');

  // Неизвестный вид блока пропускается, документ без блоков — пустой узел.
  assert.equal(renderBlock({ kind: 'nope' }, { document: doc }), null);
  assert.equal(renderAnswer({ schema: 'rita-answer/1', blocks: [] }, { document: doc }).children.length, 0);
});

test('отрисовка: числа графика — точки рядов, границы и координаты', () => {
  const geo = chartGeometry({ type: 'line', series: [{ name: 'v', points: [10, 20, 30] }] });
  assert.deepEqual(geo.series[0].points, [[0, 10], [1, 20], [2, 30]]);
  assert.equal(geo.minY, 10);
  assert.equal(geo.maxY, 30);
  assert.equal(geo.series[0].screen.length, 3);
  // Экранные точки лежат в поле рисунка; больший y — выше (меньше экранный y).
  const [s0, s1, s2] = geo.series[0].screen;
  assert.ok(s1[1] < s0[1] && s2[1] < s1[1], 'рост значения идёт вверх');
  assert.ok(s0[0] >= geo.inner.x - 1e-6 && s2[0] <= geo.inner.x + geo.inner.w + 1e-6);

  // Пары [x, y] берутся как есть; столбцы дают SVG с прямоугольниками.
  const pairs = chartGeometry({ series: [{ points: [[0, 5], [2, 1]] }] });
  assert.deepEqual(pairs.series[0].points, [[0, 5], [2, 1]]);
  const doc = domDoc();
  const bars = chartSvg({ type: 'bar', series: [{ name: 'b', points: [1, 2, 3] }] }, { document: doc });
  assert.equal(bars.querySelectorAll('rect').length, 3);
});

test('отрисовка: проекция рёбер 3D-сцены — аксонометрия в поле рисунка', () => {
  const cube = [
    [[0, 0, 0], [10, 0, 0]], [[10, 0, 0], [10, 10, 0]], [[10, 10, 0], [0, 10, 0]], [[0, 10, 0], [0, 0, 0]],
    [[0, 0, 0], [0, 0, 10]], [[10, 10, 10], [10, 0, 0]], [[0, 10, 10], [0, 0, 10]], [[10, 0, 10], [10, 10, 10]],
  ];
  const p = projectEdges(cube, { width: 200, height: 200, padding: 10 });
  assert.equal(p.polylines.length, 8);
  assert.ok(p.scale > 0);
  for (const line of p.polylines) for (const [x, y] of line) {
    assert.ok(x >= 10 - 1e-6 && x <= 190 + 1e-6, `x=${x} вне поля`);
    assert.ok(y >= 10 - 1e-6 && y <= 190 + 1e-6, `y=${y} вне поля`);
  }
  assert.deepEqual(projectEdges([], {}).polylines, []);
});

test('отрисовка: окно 3D-сцены из настоящего ядра RCL-2 и отказ на неразобранной программе', async () => {
  const r = await sceneFromRcl('stepped_shaft name=вал axis=z steps=40:50;30:80;20:40');
  assert.equal(r.ok, true, r.error);
  assert.equal(r.kind, 'stepped_shaft');
  assert.equal(r.solids, 1);
  assert.ok(r.edges.length >= 8, `рёбер мало: ${r.edges.length}`);
  assert.ok(r.bounds && Math.abs(r.bounds.max[2] - 170) < 1e-6, `длина вала ${r.bounds?.max?.[2]}`);

  const bad = await sceneFromRcl('worm_gear name=x');
  assert.equal(bad.ok, false);
  assert.match(bad.error, /worm_gear/);
  assert.deepEqual(bad.edges, []);
  assert.equal((await sceneFromRcl('')).ok, false);
});

test('отрисовка: кнопка «открыть в МИР 4D» — обработчик, событие и адрес редактора', () => {
  let captured = null;
  assert.equal(openInCad('stepped_shaft name=в', { onOpenCad: (r) => { captured = r; } }), 'handler');
  assert.equal(captured, 'stepped_shaft name=в');

  const opened = [];
  const events = [];
  const win = {
    localStorage: { setItem() {}, getItem() { return null; }, removeItem() {} },
    open: (url) => { opened.push(url); },
    CustomEvent: class { constructor(type, init) { this.type = type; this.detail = init?.detail; } },
    dispatchEvent: (e) => { events.push(e); },
  };
  assert.equal(openInCad('box 10 10 10', { window: win }), 'window');
  assert.equal(events[0].type, 'mir:open-cad');
  assert.equal(events[0].detail.rcl, 'box 10 10 10');
  assert.match(opened[0], /^\/sapr\?rcl=/);
});

test('МИР 4D: мост открывает RCL-2 в редакторе инструментом cad_apply_plan и читает отложенную программу', async () => {
  const calls = [];
  const MIR4D = { call: (name, args) => { calls.push({ name, args }); return Promise.resolve({ ok: true }); } };
  const storage = { data: {}, setItem(k, v) { this.data[k] = v; }, getItem(k) { return this.data[k] ?? null; }, removeItem(k) { delete this.data[k]; } };
  await openRclInEditor('stepped_shaft name=в steps=40:50', { MIR4D, storage });
  assert.equal(calls.length, 1);
  assert.equal(calls[0].name, 'cad_apply_plan');
  assert.equal(calls[0].args.live, true);
  assert.equal(calls[0].args.operations[0].operation, 'createMachinery');
  assert.equal(calls[0].args.operations[0].parameters.rcl, 'stepped_shaft name=в steps=40:50');
  assert.equal(storage.getItem('mir.rita.open-rcl'), 'stepped_shaft name=в steps=40:50');

  const win = { location: { href: 'https://mir/sapr?rcl=stepped_shaft%20name%3Dv' }, localStorage: { getItem: () => null } };
  assert.equal(pendingRcl({ win }), 'stepped_shaft name=v');
});

// ── слепое сравнение с внешней моделью (f9-4-4) ─────────────────────────────────────────────────────────────────
// Судья оценивает документ ответа, не зная, чей он; подписи «Рита» и «модель» расставляет только подсчёт пар.
// Отложенный набор из ста вопросов и записанные ответы модели — Rita/exam/answer-vs-llm.json. Настоящий путь:
// вопрос идёт через цикл мышления, порт answer собирает документ, судья сравнивает его с ответом модели.

/** Прогон сравнения на всём отложенном наборе: вопросы → цикл мышления → порт answer → слепой судья. */
function runCompare() {
  const base = mkdtempSync(path.join(os.tmpdir(), 'rita-answer-cmp-'));
  const memDir = path.join(base, 'memory');
  const kbDir = makeKbDir(base);
  const examPath = path.resolve('Rita/exam/answer-vs-llm.json');
  const code = `
    putenv('RITA_AUTOSYNC=off'); putenv('RITA_CONTRACTS=');
    require 'Rita/brain/core/think/RitaThink.php';
    require_once 'Rita/brain/ports/RitaPorts.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(getenv('RITA_KB_DIR'), getenv('RITA_MEMORY_DIR'));
    $ctx = new RitaPorts($mem);
    $think = new RitaThink($mem);
    $set = json_decode(file_get_contents(getenv('RITA_EXAM')), true);
    $rita = []; $i = 0;
    foreach ($set['items'] as $item) {
      $r = $think->think('cmp' . $i, (string)$item['q'], ['now' => '12:00']);
      $rita[(string)$item['id']] = $ctx->port('answer')->call(['think' => $r]);
      $i++;
    }
    $ans = new RitaAnswer($mem);
    echo json_encode($ans->compare($set['items'], $rita, [], 1), JSON_UNESCAPED_UNICODE);
  `;
  const r = spawnSync('php', ['-d', 'memory_limit=1536M', '-r', code], {
    encoding: 'utf8', timeout: 300000,
    env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir, RITA_KB_DIR: kbDir, RITA_EXAM: examPath },
  });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  return JSON.parse(r.stdout);
}

/** Проверки самого судьи на рукотворных вопросах: точные оценки, оформление, ясность, слепота и подсчёт пар. */
function runJudge() {
  const base = mkdtempSync(path.join(os.tmpdir(), 'rita-answer-judge-'));
  const memDir = path.join(base, 'memory');
  const kbDir = makeKbDir(base);
  const code = `
    putenv('RITA_AUTOSYNC=off'); putenv('RITA_CONTRACTS=');
    require 'Rita/brain/language/speech/RitaAnswer.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(getenv('RITA_KB_DIR'), getenv('RITA_MEMORY_DIR'));
    $cmp = new RitaAnswerVsLlm($mem);
    $item1 = ['id' => 'u1', 'kind' => 'calculation', 'q' => 'x', 'ok' => ['84'], 'bad' => ['74'], 'evidence' => ['text', 'formula']];
    $item2 = ['id' => 'u2', 'kind' => 'definition', 'q' => 'y', 'ok' => [], 'extra' => ['подробно']];
    $good = ['schema' => 'rita-answer/1', 'blocks' => [['kind' => 'text', 'md' => '12 умножить на 7 равно 84.'],
      ['kind' => 'formula', 'tex' => '12 x 7 = 84']], 'text' => '12 умножить на 7 равно 84.'];
    $bad = 'Ответ: 74.';
    $short = 'Коротко.';
    $rich = 'Подробно и ясно.';
    $out = [];
    $out['criteria'] = $cmp->criteria();
    $out['score_good'] = $cmp->score($item1, $good);
    $out['score_bad'] = $cmp->score($item1, $bad);
    $out['format_good'] = $cmp->formatting($item1, $good);
    $out['format_bad'] = $cmp->formatting($item1, $bad);
    $out['empty_ok'] = $cmp->score($item2, $short);
    $out['extra_ok'] = $cmp->score($item2, $rich);
    $out['clarity_rep'] = $cmp->clarity('да да да да да да да да');
    $out['clarity_empty'] = $cmp->clarity('');
    $out['clarity_ok'] = $cmp->clarity('Это ясный и короткий ответ.');
    $out['blind'] = ['xy' => $cmp->blindPair($item1, $good, $bad), 'yx' => $cmp->blindPair($item1, $bad, $good)];
    $out['run1'] = $cmp->run([$item1, $item2], ['u1' => $good, 'u2' => $short], ['u1' => $bad, 'u2' => $rich], 1);
    $out['run2'] = $cmp->run([$item1, $item2], ['u1' => $good, 'u2' => $short], ['u1' => $bad, 'u2' => $rich], 2);
    echo json_encode($out, JSON_UNESCAPED_UNICODE);
  `;
  const r = spawnSync('php', ['-d', 'memory_limit=1536M', '-r', code], {
    encoding: 'utf8', timeout: 120000,
    env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir, RITA_KB_DIR: kbDir },
  });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  return JSON.parse(r.stdout);
}

test('слепое сравнение: отложенный набор — сто вопросов пяти родов, рубрики и цель', () => {
  const set = JSON.parse(readFileSync('Rita/exam/answer-vs-llm.json', 'utf8'));
  assert.equal(set.schema, 'rita-answer-vs-llm/1');
  assert.equal(set.items.length, 100);
  assert.equal(set.judge.blind, true);
  assert.deepEqual(set.judge.criteria, ['correctness', 'completeness', 'clarity', 'formatting']);
  assert.equal(set.target.not_worse_share, 0.8);
  assert.equal(set.target.correctness_advantage, true);
  assert.equal(set.llm.kind, 'plain text');
  assert.equal(new Set(set.items.map((i) => i.id)).size, 100);

  const kinds = {};
  for (const it of set.items) {
    kinds[it.kind] = (kinds[it.kind] || 0) + 1;
    assert.ok(typeof it.id === 'string' && it.id !== '', 'нет id');
    assert.ok(typeof it.q === 'string' && it.q.length > 3, it.id);
    assert.ok(Array.isArray(it.ok) && it.ok.length >= 1, it.id);
    assert.ok(typeof it.llm === 'string' && it.llm !== '', it.id);
  }
  assert.ok(kinds.calculation >= 30, 'мало расчётных');
  assert.ok(kinds.definition >= 15, 'мало объяснений');
  assert.ok(kinds.comparison >= 10, 'мало сравнений');
  assert.ok(kinds.yesno >= 8 && kinds.conversation >= 8 && kinds.measure >= 4);
  assert.ok(set.items.some((i) => i.extra && i.extra.length), 'нет рубрики полноты');
  assert.ok(set.items.some((i) => i.bad && i.bad.length), 'нет запрета ошибочного');
  assert.ok(set.items.some((i) => i.evidence && i.evidence.includes('sources')), 'нет требования источников');
});

test('слепое сравнение: судья — точные оценки, оформление, ясность, слепота и подсчёт пар', { skip: !hasPhp }, () => {
  const o = runJudge();

  // 1. Мерила — данные реестра, порядок и вес.
  assert.deepEqual(Object.keys(o.criteria), ['correctness', 'completeness', 'clarity', 'formatting']);

  // 2. Правильный документ: значение на месте, нет ошибочного, формула есть — все мерила единица.
  assert.equal(o.score_good.correctness, 1);
  assert.equal(o.score_good.completeness, 1);
  assert.equal(o.score_good.formatting, 1);
  assert.equal(o.score_good.wrong, false);
  assert.equal(o.score_good.total, 1);

  // 3. Ошибочный ответ: правильность и полнота обнулены, нужной формулы нет — оформление вдвое ниже.
  assert.equal(o.score_bad.correctness, 0);
  assert.equal(o.score_bad.completeness, 0);
  assert.equal(o.score_bad.wrong, true);
  assert.equal(o.score_bad.formatting, 0.5);
  assert.equal(o.score_bad.total, 0.375);
  assert.equal(o.format_good, 1);
  assert.equal(o.format_bad, 0.5);

  // 4. Пустая рубрика ok: правильность не наказывается, полнота считается по пояснению.
  assert.equal(o.empty_ok.correctness, 1);
  assert.equal(o.empty_ok.completeness, 0);
  assert.equal(o.extra_ok.completeness, 1);

  // 5. Ясность: повторы слов — ниже, пустой текст — ноль, ровный ответ — единица.
  assert.equal(o.clarity_rep, 0.75);
  assert.equal(o.clarity_empty, 0);
  assert.equal(o.clarity_ok, 1);

  // 6. Слепота: судья не знает подписи — оценка слота зависит только от документа, не от порядка.
  assert.deepEqual(o.blind.xy.x, o.score_good);
  assert.deepEqual(o.blind.xy.y, o.score_bad);
  assert.deepEqual(o.blind.yx.y, o.score_good);
  assert.deepEqual(o.blind.yx.x, o.score_bad);

  // 7. Подсчёт пар не зависит от зерна: средние Риты те же, счёт «не хуже» тот же.
  assert.equal(o.run1.pairs, 2);
  assert.deepEqual(o.run1.rita.by_criterion, o.run2.rita.by_criterion);
  assert.equal(o.run1.not_worse, o.run2.not_worse);
  assert.equal(o.run1.not_worse, 1);
  assert.equal(o.run1.correctness.rita_wins, 1);
  assert.equal(o.run1.correctness.llm_wins, 0);
  assert.equal(o.run1.correctness.ties, 1);
  assert.equal(o.run1.met.not_worse, false);
  assert.equal(o.run1.met.correctness, true);
});

test('слепое сравнение: протокол записан в EXPERIMENTS.md', () => {
  const md = readFileSync('Rita/docs/EXPERIMENTS.md', 'utf8');
  assert.ok(md.includes('answer-vs-llm'), 'в журнале нет протокола сравнения');
  assert.ok(md.includes('rita-answer-vs-llm/1'), 'в журнале нет схемы протокола');
});

test('слепое сравнение: на ста отложенных вопросах Рита не хуже модели и лучше в расчётах', { skip: !hasPhp }, () => {
  const p = runCompare();
  assert.equal(p.schema, 'rita-answer-vs-llm/1');
  assert.equal(p.pairs, 100);
  assert.equal(p.judge, 'rita-answer-vs-llm');
  assert.equal(p.blind, true);
  assert.deepEqual(p.criteria, ['correctness', 'completeness', 'clarity', 'formatting']);

  // Цель фазы: Рита не хуже модели не менее чем в 80 % пар.
  assert.ok(p.not_worse_share >= 0.8, `доля не хуже: ${p.not_worse_share}`);
  assert.equal(p.met.not_worse, true);

  // И лучше в правильности расчётов: победа по правильности только на стороне Риты.
  assert.equal(p.met.correctness, true);
  assert.ok(p.correctness.rita_wins > p.correctness.llm_wins, JSON.stringify(p.correctness));
  assert.ok(p.rita.by_criterion.correctness > p.llm.by_criterion.correctness);
  assert.ok(p.rita.mean > p.llm.mean, `${p.rita.mean} vs ${p.llm.mean}`);

  // Все шесть родов вопросов представлены, провалов мало.
  for (const k of ['calculation', 'definition', 'comparison', 'yesno', 'measure', 'conversation'])
    assert.ok(p.by_kind[k] && p.by_kind[k].pairs >= 1, `нет рода ${k}`);
  assert.ok(p.failures.length <= 5, JSON.stringify(p.failures));
});


