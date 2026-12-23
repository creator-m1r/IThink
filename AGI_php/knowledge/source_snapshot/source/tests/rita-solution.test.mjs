// Развёрнутое решение (Rita/docs/37-SOLUTION.md) на реальном PHP: вывод формулы словами, все способы решения, ход
// решения и ход мысли, алгоритм словами и блок-схема; решение сразу через сердце и HTTP.
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawn, spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { once } from 'node:events';
import path from 'node:path';
import net from 'node:net';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const skip = !hasPhp && 'нет php с pdo_sqlite';

const php = (body) => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-solution-'));
  try {
    const code = `require 'Rita/brain/core/RitaConsciousness.php';
      $m=RitaMemory::open(':memory:'); $m->deploy(); $h=new RitaHeart($m);
      $solve=function($t) use ($h) { return $h->run($h->core->plan($t)['steps']); };
      ${body}`;
    const r = spawnSync('php', ['-r', code], { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') } });
    assert.equal(r.status, 0, r.stderr);
    return JSON.parse(r.stdout);
  } finally { rmSync(dir, { recursive: true, force: true }); }
};

test('алгебра: неизвестное выражается по шагам словами и вычисляется по выведенной формуле', { skip, timeout: 60000 }, () => {
  const r = php(`$o=[]; foreach ([['v','s/t','t'],['P','2*(a+b)','a'],['S','pi*r^2','r'],['E','m*v^2/2','v']] as [$l,$rr,$x]) { $i=RitaAlgebra::isolate($l,$rr,$x);
      $o[]=['f'=>RitaAlgebra::show($i['formula']),'say'=>array_column($i['steps'],'say'),'v'=>RitaAlgebra::value($i['formula'],['v'=>72,'s'=>180,'P'=>20,'b'=>4,'S'=>314.159265358979,'E'=>25,'m'=>2])]; }
    $o[]=RitaAlgebra::polynomial('x^2 - 5*x + 6','x'); $o[]=RitaAlgebra::polynomial('x^3 - x','x');
    echo json_encode($o, JSON_UNESCAPED_UNICODE);`);
  assert.equal(r[0].f, 's / v');
  assert.deepEqual(r[0].say, ['меняем части равенства местами, чтобы неизвестное было слева', 'делитель равен делимому, делённому на частное']);
  assert.equal(r[0].v, 2.5);
  assert.equal(r[1].f, 'P / 2 − b');
  assert.equal(r[1].v, 6);
  assert.equal(r[2].f, '√(S / π)');
  assert.ok(Math.abs(r[2].v - 10) < 1e-9);
  assert.match(r[3].say.at(-1), /извлекаем квадратный корень/);
  assert.equal(r[3].v, 5);
  assert.deepEqual(r[4], [1, -5, 6]);
  assert.equal(r[5], null, 'кубический — не многочлен второй степени');
});

test('задача о величинах: Дано, Найти, способы с выводом формулы, проверка, алгоритм, блок-схема, ход мысли', { skip, timeout: 120000 }, () => {
  const r = php(`echo json_encode([
    'train' => $solve('Поезд прошёл 120 км за 2 часа, затем увеличил скорость на 20 %. За сколько он пройдёт ещё 180 км?'),
    'two' => $solve('Тело массой 2 кг прошло 10 м за 2 с, его кинетическая энергия 25 Дж. Какова скорость тела?'),
    'units' => $solve('Пешеход прошёл 500 м и ещё 2 км. Какой путь он прошёл всего?'),
  ], JSON_UNESCAPED_UNICODE);`);
  const s = r.train.solution;
  assert.equal(s.format, 'rita-solution/1');
  assert.equal(s.answer, 'Он пройдёт ещё 180 км за 2,5 часа.');
  assert.deepEqual(s.given.map((g) => `${g.symbol} = ${g.value}`), ['s₁ = 120 км', 't₁ = 2 часа', 's₂ = 180 км']);
  assert.equal(s.find.symbol, 't₂');
  const last = s.methods[0].steps.at(-1);
  assert.equal(last.law, 'определение скорости');
  assert.equal(last.general, 'v = s / t');
  assert.deepEqual(last.derive.map((d) => d.eq), ['s / t = v', 't = s / v'], 'вывод формулы по шагам');
  assert.equal(last.formula, 't₂ = s₂ / v₂');
  assert.equal(last.substitution, 't₂ = 180 км / 72 км/ч = 2,5 часа');
  assert.match(s.methods[0].steps[1].how, /изменение на процент — это умножение на 1,2/);
  assert.ok(s.algorithm.some((a) => a.formula === 't₂ = s₂ / v₂' && /неизвестное выражено/.test(a.hint)), 'алгоритм словами: формула в буквах и подсказка');
  assert.ok(s.algorithm.every((a) => typeof a.do === 'string' && a.do !== ''));
  assert.ok(s.trace.some((t) => t.stage === 'Поиск пути' && /Проход 1/.test(t.text)), 'ход мысли: проходы поиска пути');
  assert.ok(s.trace.some((t) => t.stage === 'Искомое' && /оборот вопроса «за сколько»/.test(t.text)));
  assert.equal(s.graph.nodes.find((n) => n.kind === 'target').symbol, 't₂');
  const types = s.flow.blocks.map((b) => b.type);
  assert.deepEqual([types[0], types[1], types.at(-1)], ['start', 'io', 'end']);
  assert.ok(types.includes('decision'));
  assert.ok(s.flow.blocks.some((b) => b.text === 't₂ = s₂ / v₂' && b.detail.some((d) => /с числами: t₂ = 180 км \/ 72 км\/ч/.test(d))), 'блок схемы — формула, подробности — с числами');
  assert.ok(s.flow.edges.some((e) => e.label === 'да') && s.flow.edges.some((e) => e.label === 'нет'));
  assert.equal(r.two.solution.methods.length, 2, 'все способы решения');
  assert.match(r.two.solution.methods[1].title, /^Способ 2: /);
  assert.ok(r.two.solution.checks.some((c) => /Другой способ решения дал то же значение/.test(c)));
  assert.deepEqual(r.units.solution.units, ['2 км = 2000 м'], 'перевод единиц');
});

test('уравнение: все применимые способы, алгоритм и блок-схема с ветвями по дискриминанту', { skip, timeout: 120000 }, () => {
  const r = php(`echo json_encode(['q' => $solve('Реши уравнение x^2 - 5x + 6 = 0'), 'lin' => $solve('реши 2x + 3 = 11'), 'none' => $solve('реши x^2 + 1 = 0 от -10 до 10, затем построй график')], JSON_UNESCAPED_UNICODE);`);
  const s = r.q.solution;
  assert.equal(s.kind, 'equation');
  assert.deepEqual(s.methods.map((m) => m.title.replace(/^Способ \d+: /, '')), ['через дискриминант', 'по теореме Виета', 'разложение на множители', 'выделение полного квадрата', 'численно — смена знака и деление отрезка пополам']);
  assert.ok(s.methods.every((m) => m.result === 'x = 2; x = 3'), 'все способы сверены');
  assert.equal(s.methods[0].steps[1].formula, 'D = (−5)² − 4 · 1 · 6 = 1');
  assert.equal(s.methods[2].steps[0].formula, '(x − 2) · (x − 3) = 0');
  assert.equal(s.answer, 'Корни: x = 2; x = 3.');
  const t = Object.fromEntries(s.flow.blocks.map((b) => [b.id, b.text]));
  const edges = s.flow.edges.map((e) => `${t[e.from]} → ${t[e.to]}${e.label ? ' [' + e.label + ']' : ''}`);
  assert.ok(edges.includes('D < 0? → Вывод: корней нет [да]'));
  assert.ok(edges.includes('Вывод: корней нет → Конец'), 'ветвь «корней нет» завершает алгоритм');
  assert.ok(edges.includes('D = 0? → x₁,₂ = (−b ± √D) / 2a [нет]'));
  assert.equal(r.lin.solution.methods[0].title, 'Способ 1: перенос и деление');
  assert.equal(r.lin.solution.methods[0].steps.at(-1).formula, 'x = −3 / 2 = 4'.replace('−3', '8'));
  assert.equal(r.none.solution.kind, 'steps', 'несколько шагов — ход решения по шагам');
  assert.equal(r.none.solution.inner.kind, 'equation', 'особый вид шага — внутри');
  assert.equal(r.none.solution.flow.blocks.filter((b) => b.type === 'process').length, 2);
});

test('HTTP: POST /rita/solution — развёрнутое решение сразу или вопрос о недостающем; прежний /rita/solve не тронут', { skip, timeout: 300000 }, async () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-solution-http-'));
  const env = { ...process.env, MIR_ENV_FILE: path.join(dir, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1',
    MIR_DB_SQLITE_PATH: path.join(dir, 'mir.sqlite'), MIR_FILE_STORAGE_PATH: path.join(dir, 'files'), MIR_MAIL_TRANSPORT: 'off',
    RITA_DB_DSN: 'sqlite:' + path.join(dir, 'brain.sqlite'), RITA_MEMORY_DIR: path.join(dir, 'memory') };
  const listener = net.createServer(); listener.listen(0, '127.0.0.1'); await once(listener, 'listening');
  const port = listener.address().port; await new Promise((r) => listener.close(r));
  let server;
  try {
    assert.equal(spawnSync('php', ['scripts/db-migrate.php'], { encoding: 'utf8', env }).status, 0);
    server = spawn('php', ['-d', 'display_errors=0', '-S', `127.0.0.1:${port}`, '-t', '.', 'server/dev-router.php'], { env, stdio: 'ignore' });
    for (let i = 0; i < 100 && !(await fetch(`http://127.0.0.1:${port}/health`).then((r) => r.ok).catch(() => false)); i++) await new Promise((r) => setTimeout(r, 100));
    const post = (route, body) => fetch(`http://127.0.0.1:${port}/api/v1/rita${route}`, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi' }, body: JSON.stringify(body) })
      .then(async (r) => ({ status: r.status, body: await r.json() }));
    const ok = await post('/solution', { text: 'Квадрат имеет периметр 20 см. Чему равна площадь квадрата?' });
    assert.equal(ok.status, 200, JSON.stringify(ok.body));
    assert.equal(ok.body.state, 'done');
    assert.equal(ok.body.solution.answer, 'Площадь квадрата — 25 см².');
    assert.ok(ok.body.solution.flow.blocks.length > 4);
    const lacking = await post('/solution', { text: 'Велосипедист проехал 30 км. Сколько времени он был в пути?' });
    assert.match(lacking.body.question, /не хватает: скорость/);
    assert.equal((await post('/solution', { text: '' })).status, 422);
    const task = 'Поезд прошёл 120 км за 2 часа, затем увеличил скорость на 20 %. За сколько он пройдёт ещё 180 км?';
    const step = await post('/solution/check', { text: task, method: 0, step: 0, answer: '240' });
    assert.equal(step.body.verdict, 'wrong');
    assert.match(step.body.note, /умножено вместо деления/);
    const rev = await post('/solution/review', { text: task, work: 'v1 = 60 км/ч\nv2 = 60 + 20 = 80 км/ч' });
    assert.equal(rev.body.first_error, 2);
    assert.equal((await post('/solution/review', { text: task, work: '' })).status, 422);
    const old = await post('/solve', { kind: 'arithmetic', expr: '2+2' });
    assert.equal(old.body.value, 4, 'прежний решатель по виду задачи работает как раньше');
  } finally {
    if (server && server.exitCode === null) { server.kill('SIGTERM'); await once(server, 'exit'); }
    rmSync(dir, { recursive: true, force: true });
  }
});

const review = (body) => php(`require 'Rita/brain/competences/math/RitaReview.php'; $rv=new RitaReview($h->core->problems());
  $ask=function($t) use ($h) { $plan=$h->core->plan($t)['steps']; $run=$h->run($plan); $res=[]; foreach ($run['steps'] as $k=>$s) $res[$k]=$s['result']; return [$plan,$res,$run['solution']]; };
  ${body}`);

test('новые виды: система (три способа), неравенства (знак при делении на отрицательное), проценты (четыре вида)', { skip, timeout: 120000 }, () => {
  const r = php(`$o=[]; foreach (['Реши систему: 2x + 3y = 12; x - y = 1','x + y + z = 6; x - y = 0; 2x + z = 5','Реши неравенство x^2 - 5x + 6 < 0','Реши неравенство -2x + 3 ≥ 7','x^2 + 1 > 0',
    'Найди 15 % от 240','Сколько процентов составляет 30 от 120?','Найди число, 15% которого равны 36','Цену увеличили на 20 % и получили 360 рублей. Найди исходную цену.'] as $t) { $x=$solve($t); $o[]=['kind'=>$x['solution']['kind'],'answer'=>$x['solution']['answer'],
    'methods'=>array_column($x['solution']['methods'],'title'),'steps'=>array_map(fn($m)=>array_column($m['steps'],'title'),$x['solution']['methods']),'flow'=>count($x['solution']['flow']['blocks'])]; } echo json_encode($o, JSON_UNESCAPED_UNICODE);`);
  assert.equal(r[0].kind, 'system');
  assert.equal(r[0].answer, 'Ответ: x = 3, y = 2.');
  assert.deepEqual(r[0].methods.map((m) => m.replace(/^Способ \d+: /, '')), ['сложение — исключение неизвестных (метод Гаусса)', 'подстановка', 'формулы Крамера (определители)']);
  assert.equal(r[1].answer, 'Ответ: решений нет.', 'несовместная система');
  assert.equal(r[2].answer, 'Ответ: x ∈ (2; 3).');
  assert.deepEqual(r[2].methods.map((m) => m.replace(/^Способ \d+: /, '')), ['метод интервалов', 'по графику параболы']);
  assert.equal(r[3].answer, 'Ответ: x ∈ (−∞; −2].');
  assert.match(r[3].steps[0][1], /Делим на отрицательное число −2 — знак неравенства меняется/);
  assert.equal(r[4].answer, 'Ответ: x ∈ (−∞; +∞).');
  assert.deepEqual(r.slice(5).map((x) => x.answer), ['Ответ: 36.', 'Ответ: 25 %.', 'Число равно 240.', 'Исходное значение — 300.']);
  assert.equal(r[5].methods.length, 3);
  assert.ok(r[8].steps[0].some((t) => /Частая ошибка/.test(t)), 'частая ошибка названа прямо в решении');
  assert.ok(r.every((x) => x.flow >= 6), 'у каждого вида — блок-схема');
});

test('формулы этажами (MathML) и уровни объяснения: простое «почему» для школьника, размерность для учёного', { skip, timeout: 60000 }, () => {
  const r = php(`$x=$solve('Поезд прошёл 120 км за 2 часа, затем увеличил скорость на 20 %. За сколько он пройдёт ещё 180 км?'); $st=$x['solution']['methods'][0]['steps'];
    $q=$solve('Реши уравнение x^2 - 5x + 6 = 0'); echo json_encode(['last'=>$st[2], 'change'=>$st[1], 'disc'=>$q['solution']['methods'][0]['steps'][1]['formula_ml'] ?? null], JSON_UNESCAPED_UNICODE);`);
  assert.match(r.last.substitution_ml, /^<math><mrow><msub><mi>t<\/mi><mn>2<\/mn><\/msub><mo>=<\/mo><mfrac><mrow><mn>180<\/mn>/, 'дробь в два этажа, индекс внизу');
  assert.match(r.last.general_ml, /<mfrac><mrow><mi>s<\/mi><\/mrow><mrow><mi>t<\/mi><\/mrow><\/mfrac>/);
  assert.ok(r.last.derive.every((d) => d.eq_ml.startsWith('<math>')), 'вывод формулы — тоже этажами');
  assert.equal(r.last.dims, '[t₂] = м / (м/с) = с — размерность сходится');
  assert.match(r.last.plain, /^Почему так: скорость показывает/);
  assert.equal(r.change.plain, 'Было 100 %, прибавили 20 % — стало 120 %, то есть в 1,2 раза больше.');
  assert.match(r.disc, /<msup><mrow><mo>\(<\/mo>/);
});

test('«реши сам»: Рита проверяет шаг человека и называет его ошибку', { skip, timeout: 120000 }, () => {
  const r = review(`[$plan,$res,$sol]=$ask('Поезд прошёл 120 км за 2 часа, затем увеличил скорость на 20 %. За сколько он пройдёт ещё 180 км?');
    $o=[]; foreach ([[0,'60 км/ч'],[0,'240'],[0,'60000'],[1,'12 км/ч'],[1,'48'],[1,'80'],[2,'12960'],[2,'0,4'],[2,'3'],[2,'150 мин'],[2,'2,5 м']] as [$k,$a]) $o[]=$rv->check($plan,$res,$sol,0,$k,$a);
    foreach (['Реши уравнение x^2 - 5x + 6 = 0'=>['x = 2; x = 3','x = -2; x = -3','x = 4; x = 6','x = 3'],'Реши неравенство -2x + 3 ≥ 7'=>['[−2; +∞)'],'Цену увеличили на 20 % и получили 360 рублей. Найди исходную цену.'=>['288'],'Реши систему: 2x + 3y = 12; x - y = 1'=>['x = 2, y = 3']] as $t=>$as) { [$plan,$res,$sol]=$ask($t); foreach ($as as $a) $o[]=$rv->check($plan,$res,$sol,0,0,$a); }
    echo json_encode(array_map(fn($c)=>[$c['verdict'],$c['note']], $o), JSON_UNESCAPED_UNICODE);`);
  const [v1, mul, km, onlyChange, swapped, pctAsUnits, mulT, flipped, wrongInput, minutes, dims, eqOk, signB, no2a, oneRoot, ineqSign, pctFromResult, sysSwap] = r;
  assert.deepEqual(v1, ['correct', 'Верно: v₁ = 60 км/ч.']);
  assert.match(mul[1], /умножено вместо деления/);
  assert.match(km[1], /в 1000 раз/);
  assert.match(onlyChange[1], /Найдено только изменение/);
  assert.match(swapped[1], /Перепутаны увеличение и уменьшение/);
  assert.match(pctAsUnits[1], /20 % прибавлены как 20 единиц/);
  assert.match(mulT[1], /умножено вместо деления/);
  assert.match(flipped[1], /дробь перевёрнута/);
  assert.match(wrongInput[1], /Взята не та величина: скорость на первом этапе v₁ вместо скорость на втором этапе v₂/);
  assert.equal(minutes[0], 'correct', '150 мин = 2,5 часа');
  assert.match(dims[1], /Единица не та/);
  assert.equal(eqOk[0], 'correct');
  assert.match(signB[1], /знак перед b/);
  assert.match(no2a[1], /забыто 2 в знаменателе/);
  assert.match(oneRoot[1], /только один корень/);
  assert.match(ineqSign[1], /при делении на отрицательное число знак меняется/);
  assert.match(pctFromResult[1], /Проценты посчитаны от полученного значения/);
  assert.match(sysSwap[1], /перепутаны неизвестные/);
});

test('разбор чужого решения: первая ошибка найдена и объяснена, дальнейшие строки — следствие', { skip, timeout: 60000 }, () => {
  const r = review(`[$plan,$res]=$ask('Поезд прошёл 120 км за 2 часа, затем увеличил скорость на 20 %. За сколько он пройдёт ещё 180 км?');
    echo json_encode(['bad'=>$rv->review($plan,$res,"Найдём скорость сначала:\\nv1 = 120 / 2 = 60 км/ч\\nv2 = 60 + 20 = 80 км/ч\\nt2 = 180 / 80 = 2,25 ч"), 'good'=>$rv->review($plan,$res,"v1 = 60 км/ч\\nv2 = 60 · 1,2 = 72 км/ч\\nt2 = 180 / 72 = 2,5 ч")], JSON_UNESCAPED_UNICODE);`);
  assert.deepEqual(r.bad.lines.map((l) => l.verdict), ['note', 'ok', 'error', 'after']);
  assert.equal(r.bad.first_error, 3);
  assert.match(r.bad.lines[2].note, /ожидалось скорость на втором этапе v₂ = 72 км\/ч\. 20 % прибавлены как 20 единиц/);
  assert.equal(r.good.first_error, null);
  assert.equal(r.good.summary, 'Решение верное: все шаги сходятся, ответ правильный.');
});
