// План мысли rita-plan/1 (Rita/ai-engineer/37, раздел 1; задача f10-1-1): контракт, виды шагов rita_plan_step_kind,
// шаблоны rita_plan_template по виду задачи, сборка заготовки из данных и проверка через настоящий вход RitaThink.
// Запуск: node --test Rita/tests/rita-think-plan.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { readFileSync } from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..', '..');
const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

// Один вызов PHP на все случаи: данные берутся из настоящего SQL-файла, план собирается через RitaThink.
function run() {
  const sql = readFileSync(path.join(ROOT, 'Rita/kb/99-think-plan.sql'), 'utf8');
  const code = `require 'Rita/brain/core/think/RitaThink.php';
    $m = RitaMemory::open(':memory:');
    $m->exec('CREATE TABLE rita_order (tbl VARCHAR(80) NOT NULL, version INTEGER NOT NULL, n INTEGER NOT NULL, key_name VARCHAR(40) NOT NULL, dir VARCHAR(80) NOT NULL, note_ru TEXT, PRIMARY KEY(tbl, version, n))');
    foreach (['rita_lemma (lemma TEXT)', 'rita_lemma_cand (lemma TEXT)', 'rita_ending (paradigm TEXT, gram TEXT, ending TEXT)', 'rita_spelling (n INTEGER)', 'rita_wordform_exception (lemma TEXT, gram TEXT, form TEXT)', 'rita_sense (lemma TEXT, n INTEGER)', 'rita_concept (id TEXT)', 'rita_rel_type (id TEXT, ord INTEGER)'] as $ddl) $m->exec('CREATE TABLE ' . $ddl);
    $m->pdo->exec(${JSON.stringify(sql)});
    $cat = new RitaThinkPlanCatalog($m);
    $contract = new RitaThinkPlanContract($cat);
    $think = new RitaThink($m);
    $out = [
      'kinds' => $cat->kinds(), 'tasks' => $cat->taskKinds(),
      'question' => $cat->template('question'), 'engineering' => $cat->template('engineering'),
      'comparison' => $cat->template('comparison'), 'design' => $cat->template('design'),
      'research' => $cat->template('research'), 'validate' => $cat->validate(),
      'replan' => $cat->replanCodes(), 'budget' => $cat->defaultBudget(),
      'plan' => $think->planSkeleton('engineering', 'Рассчитать вал', ['seconds' => 60]),
      'dataCheck' => $think->planDataCheck(),
      'build' => [
        'simple' => $think->planBuild('question', 'Простой вопрос', ['complexity' => 'low', 'error_cost' => 'low']),
        'question' => $think->planBuild('question', 'Что такое вал', ['complexity' => 'medium', 'error_cost' => 'medium']),
        'gapped' => $think->planBuild('question', 'Что такое шнек', ['complexity' => 'medium', 'error_cost' => 'medium', 'gaps' => ['s1.gap']]),
        'engGap' => $think->planBuild('engineering', 'Рассчитать вал', ['complexity' => 'high', 'error_cost' => 'high', 'gaps' => ['s1.gap']]),
        'researchHigh' => $think->planBuild('research', 'Новые мотор-редукторы', ['complexity' => 'high', 'error_cost' => 'high']),
        'researchLow' => $think->planBuild('research', 'Общие сведения', ['complexity' => 'low', 'error_cost' => 'low']),
        'researchGap' => $think->planBuild('research', 'Новое', ['complexity' => 'high', 'error_cost' => 'high', 'gaps' => ['s1.gap']]),
        'depths' => [ (new RitaThinkPlanCatalog($m))->depthFor('low', 'low'), (new RitaThinkPlanCatalog($m))->depthFor('high', 'high'), (new RitaThinkPlanCatalog($m))->optionalMin() ],
      ],
    ];
    $out['check'] = $think->planCheck($out['plan']);
    $out['buildCheck'] = [];
    foreach ($out['build'] as $bk => $bp) if (is_array($bp) && isset($bp['schema'])) $out['buildCheck'][$bk] = $contract->check($bp);
    $bad = function (array $p) use ($contract): array { return $contract->check($p); };
    $out['bad'] = [
      'schema' => $bad(['schema' => 'rita-plan/2', 'goal' => 'x', 'task_kind' => 'question', 'steps' => [['id' => 's1', 'kind' => 'answer']]]),
      'kind' => $bad(['schema' => 'rita-plan/1', 'goal' => 'x', 'task_kind' => 'question', 'steps' => [['id' => 's1', 'kind' => 'fly']]]),
      'duplicate' => $bad(['schema' => 'rita-plan/1', 'goal' => 'x', 'task_kind' => 'question', 'steps' => [['id' => 's1', 'kind' => 'recall'], ['id' => 's1', 'kind' => 'answer']]]),
      'needs' => $bad(['schema' => 'rita-plan/1', 'goal' => 'x', 'task_kind' => 'engineering', 'steps' => [['id' => 's1', 'kind' => 'recall', 'needs' => ['s9']], ['id' => 's2', 'kind' => 'answer']]]),
      'cycle' => $bad(['schema' => 'rita-plan/1', 'goal' => 'x', 'task_kind' => 'engineering', 'steps' => [['id' => 's1', 'kind' => 'recall', 'needs' => ['s2']], ['id' => 's2', 'kind' => 'derive', 'needs' => ['s1']], ['id' => 's3', 'kind' => 'answer']]]),
      'terminal' => $bad(['schema' => 'rita-plan/1', 'goal' => 'x', 'task_kind' => 'question', 'steps' => [['id' => 's1', 'kind' => 'answer'], ['id' => 's2', 'kind' => 'recall']]]),
      'budget' => $bad(['schema' => 'rita-plan/1', 'goal' => 'x', 'task_kind' => 'question', 'budget' => ['seconds' => -1], 'steps' => [['id' => 's1', 'kind' => 'answer']]]),
      'replan' => $bad(['schema' => 'rita-plan/1', 'goal' => 'x', 'task_kind' => 'question', 'replan_on' => ['wait'], 'steps' => [['id' => 's1', 'kind' => 'answer']]]),
      'goal' => $bad(['schema' => 'rita-plan/1', 'goal' => '  ', 'task_kind' => 'question', 'steps' => [['id' => 's1', 'kind' => 'answer']]]),
      'task_kind' => $bad(['schema' => 'rita-plan/1', 'goal' => 'x', 'task_kind' => 'poetry', 'steps' => [['id' => 's1', 'kind' => 'answer']]]),
    ];
    echo json_encode($out, JSON_UNESCAPED_UNICODE);`;
  return JSON.parse(execFileSync('php', ['-r', code], { encoding: 'utf8' }));
}

const skip = { skip: !hasPhp && 'нет php с pdo_sqlite' };
const data = hasPhp ? run() : null;

test('виды шагов из данных: 11 видов, порядок, параллельность и терминальный ответ', skip, () => {
  const kinds = data.kinds;
  assert.equal(Object.keys(kinds).length, 11);
  assert.deepEqual(Object.keys(kinds), ['recall', 'derive', 'compute', 'search', 'read', 'ask_model', 'verify', 'compare', 'synthesize', 'ask_human', 'answer']);
  assert.equal(kinds.recall.port, 'know');
  assert.equal(kinds.recall.parallel, true);
  assert.equal(kinds.answer.terminal, true);
  assert.equal(kinds.answer.parallel, false);
  assert.equal(kinds.ask_human.parallel, false);
  assert.equal(kinds.compute.cost, 3);
  assert.equal(kinds.search.title, 'Найти');
});

test('шаблоны планов по виду задачи: состав и зависимости шагов', skip, () => {
  assert.deepEqual(data.tasks, ['comparison', 'design', 'engineering', 'question', 'research']);
  assert.deepEqual(data.question.map((s) => s.kind), ['recall', 'answer']);
  assert.deepEqual(data.engineering.map((s) => s.kind), ['recall', 'derive', 'compute', 'verify', 'answer']);
  assert.deepEqual(data.comparison.map((s) => s.kind), ['recall', 'compare', 'verify', 'answer']);
  assert.deepEqual(data.design.map((s) => s.kind), ['recall', 'derive', 'synthesize', 'verify', 'answer']);
  assert.deepEqual(data.research.map((s) => s.kind), ['recall', 'derive', 'search', 'read', 'ask_model', 'verify', 'compare', 'synthesize', 'answer']);
  assert.deepEqual(data.engineering.map((s) => s.needs), [[], ['s1'], ['s2'], ['s3'], ['s4']]);
  assert.deepEqual(data.research[5].needs, ['s2', 's3']);
  assert.equal(data.research[2].if, 's1.gap');
  assert.equal(data.research[4].optional, true);
  assert.equal(data.engineering[1].uses, 'solver.*');
  assert.equal(data.engineering[2].what, 'посчитать величины по схеме');
});

test('данные плана целостны: виды известны, зависимости назад, конец — ответ, нормы из rita_order', skip, () => {
  assert.deepEqual(data.validate, { ok: true, errors: [], kinds: 11, templates: 5 });
  assert.deepEqual(data.replan, ['gap', 'conflict', 'fail']);
  assert.deepEqual(data.budget, { seconds: 120, requests: 20, steps: 12 });
});

test('заготовка rita-plan/1 через настоящий вход RitaThink проходит контракт', skip, () => {
  const plan = data.plan;
  assert.equal(plan.schema, 'rita-plan/1');
  assert.equal(plan.task_kind, 'engineering');
  assert.equal(plan.goal, 'Рассчитать вал');
  assert.equal(plan.steps.length, 5);
  assert.deepEqual(plan.steps.map((s) => s.id), ['s1', 's2', 's3', 's4', 's5']);
  assert.equal(plan.steps[0].status, 'pending');
  assert.equal(plan.steps[0].optional, false);
  assert.deepEqual(plan.steps[4].needs, ['s4']);
  assert.deepEqual(plan.budget, { seconds: 60, requests: 20, steps: 12 });
  assert.equal(plan.depth, 5);
  assert.deepEqual(plan.replan_on, ['gap', 'conflict', 'fail']);
  assert.equal(plan.source, 'kb:rita_plan_template');
  assert.deepEqual(data.check, { ok: true, errors: [], steps: 5, depth: 5 });
  assert.deepEqual(data.dataCheck, { ok: true, errors: [], kinds: 11, templates: 5 });
});

test('контракт ловит нарушение формы плана и называет причину кодом', skip, () => {
  const b = data.bad;
  assert.equal(b.schema.ok, false);
  assert.ok(b.schema.errors.includes('schema'));
  assert.ok(b.kind.errors.includes('step.kind:s1'));
  assert.ok(b.duplicate.errors.includes('step.duplicate:s1'));
  assert.ok(b.needs.errors.some((e) => e === 'step.needs:s1:s9'));
  assert.ok(b.cycle.errors.some((e) => e.startsWith('step.cycle:')));
  assert.ok(b.terminal.errors.includes('terminal.last'));
  assert.ok(b.budget.errors.includes('budget:seconds'));
  assert.ok(b.replan.errors.includes('replan:wait'));
  assert.ok(b.goal.errors.includes('goal'));
  assert.ok(b.task_kind.errors.includes('task_kind'));
});

test('глубина плана по сложности и цене ошибки — из данных plan.depth', skip, () => {
  assert.deepEqual(data.build.depths, [1, 5, 4]);
  assert.equal(data.build.simple.depth, 1);
  assert.equal(data.build.question.depth, 2);
  assert.ok(data.build.researchHigh.depth > data.build.researchLow.depth);
  assert.equal(data.build.simple.build.complexity, 'low');
  assert.equal(data.build.engGap.build.error_cost, 'high');
  assert.equal(data.build.engGap.build.depth_target, 5);
});

test('простой вопрос — один шаг, иначе шаблон сохраняется', skip, () => {
  const simple = data.build.simple;
  assert.equal(simple.task_kind, 'question');
  assert.equal(simple.steps.length, 1);
  assert.equal(simple.steps[0].kind, 'answer');
  assert.deepEqual(simple.steps[0].needs, []);
  assert.equal(simple.build.simple, true);
  assert.deepEqual(data.build.question.steps.map((s) => s.kind), ['recall', 'answer']);
  assert.equal(data.build.question.build.simple, false);
});

test('найденный пробел разбора расширяет план шагами из rita_plan_gap и связывает их цепочкой', skip, () => {
  const g = data.build.gapped;
  assert.equal(g.task_kind, 'question');
  assert.deepEqual(g.steps.map((s) => s.kind), ['recall', 'search', 'read', 'verify', 'answer']);
  assert.deepEqual(g.steps[1].needs, ['s1']);
  assert.deepEqual(g.steps[2].needs, ['search']);
  assert.deepEqual(g.steps[4].needs, ['verify']);
  assert.equal(g.steps[1].if, 's1.gap');
  assert.equal(g.build.expanded, 3);
  assert.equal(g.depth, 5);
});

test('инженерная задача с пробелом добавляет недостающие шаги, не дублируя имеющиеся', skip, () => {
  const e = data.build.engGap;
  assert.deepEqual(e.steps.map((s) => s.kind), ['recall', 'derive', 'compute', 'verify', 'search', 'read', 'answer']);
  assert.equal(e.build.expanded, 2);
  assert.deepEqual(e.steps[6].needs, ['read']);
});

test('шаблон с условиями сам разбирает пробелы: условные шаги по if, необязательные — по глубине', skip, () => {
  const high = data.build.researchHigh;
  const low = data.build.researchLow;
  assert.ok(high.steps.some((s) => s.kind === 'ask_model'));
  assert.ok(!low.steps.some((s) => s.kind === 'ask_model'));
  const gap = data.build.researchGap;
  assert.ok(gap.steps.some((s) => s.kind === 'search'));
  assert.ok(!gap.steps.some((s) => s.kind === 'read'));
  assert.ok(gap.steps.some((s) => s.kind === 'ask_model'));
  assert.deepEqual(gap.build.gaps, ['s1.gap']);
  assert.equal(gap.build.expanded, 0);
});

test('каждый построенный план проходит контракт rita-plan/1', skip, () => {
  for (const [k, c] of Object.entries(data.buildCheck)) {
    assert.equal(c.ok, true, `${k}: ${JSON.stringify(c.errors)}`);
    assert.equal(c.errors.length, 0);
  }
  assert.equal(data.build.simple.source, 'plan.build');
});

// Исполнитель плана (f10-1-3): граф зависимостей, волны параллельных шагов, бюджет времени/запросов/шагов,
// перепланирование по gap/conflict/fail, условия if по исходам шагов. Настоящий вход — RitaThink::planRun.
function runRun() {
  const sql = readFileSync(path.join(ROOT, 'Rita/kb/99-think-plan.sql'), 'utf8');
  const code = `require 'Rita/brain/core/think/RitaThink.php';
    $m = RitaMemory::open(':memory:');
    $m->exec('CREATE TABLE rita_order (tbl VARCHAR(80) NOT NULL, version INTEGER NOT NULL, n INTEGER NOT NULL, key_name VARCHAR(40) NOT NULL, dir VARCHAR(80) NOT NULL, note_ru TEXT, PRIMARY KEY(tbl, version, n))');
    foreach (['rita_lemma (lemma TEXT)', 'rita_lemma_cand (lemma TEXT)', 'rita_ending (paradigm TEXT, gram TEXT, ending TEXT)', 'rita_spelling (n INTEGER)', 'rita_wordform_exception (lemma TEXT, gram TEXT, form TEXT)', 'rita_sense (lemma TEXT, n INTEGER)', 'rita_concept (id TEXT)', 'rita_rel_type (id TEXT, ord INTEGER)'] as $ddl) $m->exec('CREATE TABLE ' . $ddl);
    $m->pdo->exec(${JSON.stringify(sql)});
    $think = new RitaThink($m);
    $done = function (array $s): array { return ['state' => 'done', 'requests' => 1, 'seconds' => 1]; };
    $mk = function (callable $by) use ($think): callable { return function (array $s, array $c) use ($by): array { return $by($s); }; };
    $out = [];
    $eng = $think->planBuild('engineering', 'Вал', ['complexity' => 'high', 'error_cost' => 'high']);
    $out['linear'] = $think->planRun($eng, ['runner' => $done]);
    $par = ['schema' => 'rita-plan/1', 'goal' => 'x', 'task_kind' => 'question', 'steps' => [
      ['id' => 'p1', 'kind' => 'recall', 'needs' => [], 'if' => '', 'optional' => false, 'status' => 'pending'],
      ['id' => 'p2', 'kind' => 'recall', 'needs' => [], 'if' => '', 'optional' => false, 'status' => 'pending'],
      ['id' => 'p3', 'kind' => 'compute', 'needs' => [], 'if' => '', 'optional' => false, 'status' => 'pending'],
      ['id' => 'p4', 'kind' => 'answer', 'needs' => ['p1', 'p2', 'p3'], 'if' => '', 'optional' => false, 'status' => 'pending'],
    ], 'budget' => ['seconds' => 120, 'requests' => 20, 'steps' => 12], 'replan_on' => ['gap', 'conflict', 'fail']];
    $out['parallel'] = $think->planRun($par, ['runner' => $done]);
    $q = $think->planBuild('question', 'Что такое шнек', ['complexity' => 'medium', 'error_cost' => 'medium']);
    $out['budget'] = $think->planRun($q, ['runner' => $done, 'steps' => 1]);
    $out['gap'] = $think->planRun($q, ['runner' => $mk(fn(array $s): array => $s['id'] === 's1' ? ['state' => 'done', 'gap' => true] : ['state' => 'done'])]);
    $out['conflict'] = $think->planRun($q, ['runner' => $mk(fn(array $s): array => $s['id'] === 's1' ? ['state' => 'done', 'conflict' => true] : ['state' => 'done'])]);
    $out['fail'] = $think->planRun($q, ['runner' => $mk(fn(array $s): array => $s['id'] === 's1' ? ['state' => 'failed'] : ['state' => 'done'])]);
    $cond = ['schema' => 'rita-plan/1', 'goal' => 'x', 'task_kind' => 'research', 'steps' => [
      ['id' => 'a', 'kind' => 'recall', 'needs' => [], 'if' => '', 'optional' => false, 'status' => 'pending'],
      ['id' => 'b', 'kind' => 'search', 'needs' => ['a'], 'if' => 'a.gap', 'optional' => false, 'status' => 'pending'],
      ['id' => 'c', 'kind' => 'read', 'needs' => ['b'], 'if' => 'b.found', 'optional' => false, 'status' => 'pending'],
      ['id' => 'd', 'kind' => 'answer', 'needs' => ['c', 'a'], 'if' => '', 'optional' => false, 'status' => 'pending'],
    ], 'budget' => ['seconds' => 120, 'requests' => 20, 'steps' => 12], 'replan_on' => ['gap', 'conflict', 'fail']];
    $out['condSkip'] = $think->planRun($cond, ['runner' => $done]);
    $out['condFound'] = $think->planRun($cond, ['runner' => $mk(fn(array $s): array => $s['id'] === 'a' ? ['state' => 'done', 'gap' => true] : ($s['id'] === 'b' ? ['state' => 'done', 'found' => true] : ['state' => 'done']))]);
    $out['err'] = $think->planRun($q, ['runner' => function (array $s, array $c): array { throw new RuntimeException('x'); }]);
    $out['invalid'] = $think->planRun(['schema' => 'rita-plan/2', 'goal' => 'x', 'task_kind' => 'question', 'steps' => [['id' => 's1', 'kind' => 'answer']]], ['runner' => $done]);
    $out['default'] = $think->planRun($q);
    $out['trace'] = $think->planTrace();
    echo json_encode($out, JSON_UNESCAPED_UNICODE);`;
  return JSON.parse(execFileSync('php', ['-r', code], { encoding: 'utf8' }));
}

const rdata = hasPhp ? runRun() : null;

test('исполнитель идёт по графу зависимостей и доводит план до ответа', skip, () => {
  const r = rdata.linear;
  assert.equal(r.ok, true);
  assert.equal(r.terminal, 's5');
  assert.equal(r.executed, 5);
  assert.deepEqual(r.steps.map((s) => s.status), ['done', 'done', 'done', 'done', 'done']);
  assert.equal(r.waves.length, 5);
  assert.equal(r.parallel_max, 1);
  assert.deepEqual(r.budget.used, { steps: 5, seconds: 5, requests: 5 });
  assert.deepEqual(r.budget.exhausted, []);
  assert.equal(r.plan_check.ok, true);
});

test('независимые шаги собираются в одну волну (parallel_ok)', skip, () => {
  const r = rdata.parallel;
  assert.equal(r.ok, true);
  assert.equal(r.waves.length, 2);
  assert.deepEqual(r.waves[0], ['p1', 'p2', 'p3']);
  assert.deepEqual(r.waves[1], ['p4']);
  assert.equal(r.parallel_max, 3);
  assert.equal(r.executed, 4);
  assert.equal(r.steps.find((s) => s.id === 'p4').status, 'done');
});

test('бюджет шагов останавливает прогон: остаток — skipped с причиной budget', skip, () => {
  const r = rdata.budget;
  assert.equal(r.budget.limit.steps, 1);
  assert.equal(r.executed, 1);
  assert.deepEqual(r.budget.exhausted, ['steps']);
  assert.equal(r.ok, false);
  assert.equal(r.steps.find((s) => s.id === 's2').status, 'skipped');
  assert.ok(r.log.some((e) => e.id === 's2' && e.note === 'budget'));
});

test('пробел шага перепланирует план шагами поиска перед ответом', skip, () => {
  const r = rdata.gap;
  assert.equal(r.ok, true);
  assert.equal(r.replans.length, 1);
  assert.equal(r.replans[0].on, 'gap');
  assert.deepEqual(r.replans[0].kinds, ['search', 'read', 'verify']);
  assert.deepEqual(r.steps.map((s) => s.kind), ['recall', 'search', 'read', 'verify', 'answer']);
  assert.deepEqual(r.steps[4].signals, []);
  assert.deepEqual(r.conditions, ['s1.gap']);
  assert.equal(r.executed, 5);
  assert.equal(r.plan_check.ok, true);
});

test('спор и неудача перепланируют план своими шагами расширения', skip, () => {
  assert.deepEqual(rdata.conflict.replans[0].kinds, ['compare', 'verify']);
  assert.deepEqual(rdata.conflict.conditions, ['s1.conflict']);
  assert.equal(rdata.conflict.ok, true);
  assert.deepEqual(rdata.fail.replans[0].kinds, ['ask_model', 'verify']);
  assert.deepEqual(rdata.fail.conditions, ['s1.fail']);
  assert.equal(rdata.fail.ok, true);
  assert.equal(rdata.fail.steps.find((s) => s.id === 's1').status, 'failed');
});

test('условие if по исходу шага: не выполнено — шаг пропускается, выполнено — идёт', skip, () => {
  const skipRun = rdata.condSkip;
  assert.equal(skipRun.steps.find((s) => s.id === 'b').status, 'skipped');
  assert.equal(skipRun.steps.find((s) => s.id === 'c').status, 'skipped');
  assert.equal(skipRun.steps.find((s) => s.id === 'd').status, 'done');
  assert.deepEqual(skipRun.conditions, []);
  assert.equal(skipRun.executed, 2);
  assert.ok(skipRun.log.some((e) => e.id === 'b' && e.note === 'cond'));

  const found = rdata.condFound;
  assert.equal(found.steps.find((s) => s.id === 'b').status, 'done');
  assert.equal(found.steps.find((s) => s.id === 'c').status, 'done');
  assert.deepEqual(found.conditions, ['a.gap', 'b.found']);
  assert.equal(found.executed, 4);
  assert.equal(found.ok, true);
});

test('ошибка исполнителя шага и плохой план — честный отказ, без падения', skip, () => {
  assert.equal(rdata.err.ok, false);
  assert.ok(rdata.err.log.some((e) => e.note === 'runner.error'));
  assert.equal(rdata.invalid.ok, false);
  assert.equal(rdata.invalid.error, 'plan.contract_invalid');
  assert.ok(rdata.invalid.errors.includes('schema'));
  // Без своего исполнителя шаг идёт в порт из `uses`: регистр портов растёт (answer, research.search — соседние дорожки),
  // поэтому честность проверяем на неизвестном порту `know`: шаг s1 падает кодом no.port, а прогон не роняется.
  assert.ok(Array.isArray(rdata.default.steps));
  assert.equal(rdata.default.steps.find((s) => s.id === 's1').status, 'failed');
  assert.ok(rdata.default.log.some((e) => e.id === 's1' && e.note === 'no.port'));
  assert.equal(typeof rdata.default.ok, 'boolean');
});

test('исполнение плана вызывается из настоящего входа и пишет след plan.run@1', skip, () => {
  assert.ok(Array.isArray(rdata.trace));
  assert.ok(rdata.trace.some((t) => t.algo === 'plan.run@1' && t.stage === 'plan'));
  assert.ok(rdata.trace.some((t) => t.algo === 'plan.run@1' && String(t.outcome).includes('replans=1')));
});

// Живой след хода мысли и свёрнутый блок thought (f10-1-4): фразы шагов из данных rita_plan_say и слов plan.trace,
// след плана, блок answer.thought, строка для голоса и живой поток событий. Настоящий вход — RitaThink (шлюз плана).
function runTrace() {
  const sql = readFileSync(path.join(ROOT, 'Rita/kb/99-think-plan.sql'), 'utf8');
  const code = `require 'Rita/brain/core/think/RitaThink.php';
    $m = RitaMemory::open(':memory:');
    $m->exec('CREATE TABLE rita_order (tbl VARCHAR(80) NOT NULL, version INTEGER NOT NULL, n INTEGER NOT NULL, key_name VARCHAR(40) NOT NULL, dir VARCHAR(80) NOT NULL, note_ru TEXT, PRIMARY KEY(tbl, version, n))');
    foreach (['rita_lemma (lemma TEXT)', 'rita_lemma_cand (lemma TEXT)', 'rita_ending (paradigm TEXT, gram TEXT, ending TEXT)', 'rita_spelling (n INTEGER)', 'rita_wordform_exception (lemma TEXT, gram TEXT, form TEXT)', 'rita_sense (lemma TEXT, n INTEGER)', 'rita_concept (id TEXT)', 'rita_rel_type (id TEXT, ord INTEGER)'] as $ddl) $m->exec('CREATE TABLE ' . $ddl);
    $m->pdo->exec(${JSON.stringify(sql)});
    $think = new RitaThink($m);
    $tracer = new RitaThinkPlanTrace($m, new RitaThinkPlanCatalog($m));
    $out = [];
    $out['words'] = $tracer->words();
    $out['events'] = $tracer->events();
    $out['phrases'] = [
      'search' => $tracer->phrase(['kind' => 'search', 'what' => 'свежие каталоги'], 'start', ['goal' => 'подобрать привод']),
      'recallGap' => $tracer->phrase(['kind' => 'recall', 'what' => 'что я знаю'], 'gap'),
      'verifyDone' => $tracer->phrase(['kind' => 'verify', 'what' => 'сверить'], 'done'),
      'answerBudget' => $tracer->phrase(['kind' => 'answer', 'what' => 'собрать ответ'], 'budget'),
      'searchReplan' => $tracer->phrase(['kind' => 'search', 'what' => 'найти по пробелу'], 'replan'),
    ];
    $q = $think->planBuild('question', 'Что такое шнек', ['complexity' => 'medium', 'error_cost' => 'medium', 'gaps' => ['s1.gap']]);
    $out['planKinds'] = array_map(fn(array $s): string => (string)$s['kind'], $q['steps']);
    $out['tracePlan'] = $think->planTraceLive($q);
    $out['thoughtPlan'] = $think->planThought($q);
    $out['textPlan'] = $tracer->text($q);
    $done = function (array $s): array { return ['state' => 'done', 'requests' => 1, 'seconds' => 1]; };
    $mk = function (callable $by): callable { return function (array $s, array $c) use ($by): array { return $by($s); }; };
    $out['stream'] = $think->planStream($q, ['runner' => $done]);
    $out['streamGap'] = $think->planStream($q, ['runner' => $mk(fn(array $s): array => $s['id'] === 's1' ? ['state' => 'done', 'gap' => true] : ['state' => 'done'])]);
    $out['streamFail'] = $think->planStream($q, ['runner' => $mk(fn(array $s): array => $s['id'] === 's1' ? ['state' => 'failed'] : ['state' => 'done'])]);
    $out['streamBudget'] = $think->planStream($q, ['runner' => $done, 'steps' => 1]);
    $sink = [];
    $out['sink'] = $think->planStream($q, ['runner' => $done, 'emit' => function (array $e) use (&$sink): void { $sink[] = $e; }])['events'];
    $out['emitted'] = $sink;
    $out['trace'] = $think->planTrace();
    echo json_encode($out, JSON_UNESCAPED_UNICODE);`;
  return JSON.parse(execFileSync('php', ['-r', code], { encoding: 'utf8' }));
}

const tdata = hasPhp ? runTrace() : null;

test('слова следа и фразы шагов — из данных: вид шага × исход', skip, () => {
  assert.equal(tdata.words.lead, 'думаю по шагам: {goal}');
  assert.equal(tdata.words.sep, ' → ');
  assert.equal(tdata.words.max_show, '9');
  assert.equal(tdata.words.collapsed_title, 'ход мысли');
  assert.deepEqual(tdata.events, { start: 'step.start', done: 'step.done' });
  assert.equal(tdata.phrases.search, 'ищу в источниках: свежие каталоги');
  assert.equal(tdata.phrases.recallGap, 'Вспомнить: нашла пробел — данных нет');
  assert.equal(tdata.phrases.verifyDone, 'Сверить — сделано');
  assert.equal(tdata.phrases.answerBudget, 'Ответить: пропустила — кончился бюджет');
  assert.equal(tdata.phrases.searchReplan, 'нашла новый шаг: найти по пробелу');
});

test('след плана без прогона показывает шаги как задуманы, с фразой начала', skip, () => {
  assert.deepEqual(tdata.planKinds, ['recall', 'search', 'read', 'verify', 'answer']);
  const tr = tdata.tracePlan;
  assert.equal(tr.length, 5);
  assert.deepEqual(tr.map((e) => e.id), ['s1', 'search', 'read', 'verify', 's2']);
  assert.deepEqual(tr.map((e) => e.outcome), ['start', 'start', 'start', 'start', 'start']);
  assert.deepEqual(tr.map((e) => e.status), ['pending', 'pending', 'pending', 'pending', 'pending']);
  assert.deepEqual(tr.map((e) => e.title), ['Вспомнить', 'Найти', 'Прочитать', 'Сверить', 'Ответить']);
  assert.equal(tr[0].phrase, 'проверяю свои знания: что я знаю о вопросе');
  assert.equal(tr[1].phrase, 'ищу в источниках: найти сведения по пробелу разбора');
  assert.deepEqual(tr[3].needs, ['read']);
});

test('свёрнутый блок thought ответа rita-answer/1 собран из фраз следа плана', skip, () => {
  const b = tdata.thoughtPlan;
  assert.equal(b.kind, 'thought');
  assert.equal(b.collapsed, true);
  assert.equal(b.title, 'ход мысли');
  assert.equal(b.steps.length, 5);
  assert.equal(b.steps[0], 'проверяю свои знания: что я знаю о вопросе');
  assert.equal(b.steps[4], 'собираю ответ: ответить из знания');
  assert.equal(b.trace.length, 5);
  assert.deepEqual(b.trace.map((e) => e.outcome), ['start', 'start', 'start', 'start', 'start']);
});

test('строка следа для голоса: вступление с целью и шаги через разделитель', skip, () => {
  const t = tdata.textPlan;
  assert.ok(t.startsWith('думаю по шагам: Что такое шнек'));
  assert.ok(t.includes(' → '));
  assert.ok(t.includes('ищу в источниках'));
  assert.ok(t.trim().endsWith('собираю ответ: ответить из знания'));
});

test('живой поток: на каждый шаг — событие начала и конца с фразой исхода', skip, () => {
  const s = tdata.stream;
  assert.equal(s.run.ok, true);
  assert.equal(s.trace.length, 5);
  assert.equal(s.events.length, s.run.executed * 2);
  assert.deepEqual(s.events[0].type, 'step.start');
  assert.deepEqual(s.events[1].type, 'step.done');
  assert.equal(s.events[0].phrase, 'проверяю свои знания: что я знаю о вопросе');
  assert.equal(s.events[0].status, 'running');
  assert.equal(s.events[1].outcome, 'done');
  assert.equal(s.events[1].phrase, 'Вспомнить — сделано');
  assert.ok(tdata.emitted.length === s.events.length && tdata.emitted[0].type === 'step.start');
});

test('исход шага виден во фразе следа: пробел, неудача, пропуск по бюджету', skip, () => {
  const gap = tdata.streamGap;
  assert.equal(gap.trace.find((e) => e.id === 's1').outcome, 'gap');
  assert.equal(gap.trace.find((e) => e.id === 's1').phrase, 'Вспомнить: нашла пробел — данных нет');
  assert.equal(gap.run.executed, 5);
  const fail = tdata.streamFail;
  assert.equal(fail.trace.find((e) => e.id === 's1').outcome, 'fail');
  assert.equal(fail.trace.find((e) => e.id === 's1').status, 'failed');
  const bud = tdata.streamBudget;
  assert.equal(bud.run.executed, 1);
  assert.equal(bud.trace.find((e) => e.id === 's2').outcome, 'budget');
  assert.ok(bud.thought.steps.some((p) => p.includes('кончился бюджет')));
});

test('живой след и блок thought вызываются из настоящего входа и пишут след plan.stream@1', skip, () => {
  const t = tdata.trace;
  assert.ok(t.some((e) => e.algo === 'plan.stream@1' && e.stage === 'plan'));
  assert.ok(t.some((e) => e.algo === 'plan.thought@1' && e.stage === 'plan'));
  assert.ok(t.some((e) => e.algo === 'plan.trace@1' && String(e.outcome).includes('steps=5')));
});
