// Механизмы ума Ф8-L1 (D-470r): двумерная уверенность (s, c), защита от ложной точности, абдукция по нескольким
// симптомам с штрафом Оккама и проверкой по приросту информации ΔI.
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { rmSync } from 'node:fs';
import os from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

function runPhp(code) {
  const memDir = path.join(os.tmpdir(), `rita-mind-calib-${process.pid}-${Date.now()}`);
  try {
    const r = spawnSync('php', ['-d', 'memory_limit=1536M', '-r', code], {
      encoding: 'utf8',
      env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir },
      timeout: 180000,
    });
    assert.equal(r.status, 0, r.stderr || r.stdout);
    return JSON.parse(r.stdout);
  } finally {
    rmSync(memDir, { recursive: true, force: true });
  }
}

test('уверенность (s, c): пересказы одной ветви — один голос, независимые семейства — больше уверенности', { skip: !hasPhp }, () => {
  const out = runPhp(`
    require 'Rita/brain/core/conscious/RitaEpistemicCalib.php';
    $e = new RitaEpistemicCalib(null, ['k' => 1.0]);
    $ten = array_fill(0, 10, ['family' => 'world', 'sign' => 1]);
    $two = [['family' => 'analytic', 'sign' => 1], ['family' => 'mesh', 'sign' => 1]];
    $mixed = [['family' => 'analytic', 'sign' => 1], ['family' => 'mesh', 'sign' => -1]];
    $a = $e->truth([['family' => 'analytic', 'sign' => 1]]);
    $b = $e->truth([['family' => 'mesh', 'sign' => 1]]);
    $a2 = $e->truth([['family' => 'analytic', 'strength' => 0.9]]);
    $chain = $e->chain([['s' => 0.9, 'c' => 0.8, 'id' => 'x'], ['s' => 0.9, 'c' => 0.5, 'id' => 'y'], ['s' => 0.9, 'c' => 0.8, 'id' => 'z']]);
    echo json_encode(['ten' => $e->truth($ten), 'two' => $e->truth($two), 'mixed' => $e->truth($mixed),
      'rev' => $e->revise($a, $b), 'same' => $e->revise($a, $a2), 'chain' => $chain, 'empty' => $e->truth([]),
      'fam' => [$e->familyOf('world:botany/120'), $e->familyOf('verdict:world:cross/xnat/check'), $e->familyOf('solver:shaft')]]);
  `);
  assert.equal(out.ten.n, 1, 'десять пересказов одной ветви — одно семейство');
  assert.equal(out.ten.c, 0.5);
  assert.equal(out.two.n, 2, 'аналитика и МКЭ — два независимых семейства');
  assert.ok(out.two.c > out.ten.c, 'независимое подтверждение увереннее пересказов');
  assert.equal(out.two.label, 'established');
  assert.equal(out.mixed.s, 0.5, 'спор независимых — сила посередине');
  assert.equal(out.mixed.label, 'contested', 'уверенно известно, что источники спорят');
  assert.equal(out.rev.overlap, false);
  assert.equal(out.rev.n, 2, 'пересмотр независимых складывает свидетельства');
  assert.equal(out.same.overlap, true, 'общее семейство не считается дважды');
  assert.ok(out.same.n <= 1);
  assert.equal(out.chain.length, 3);
  assert.equal(out.chain.weakest, 'y', 'слабое звено названо');
  assert.ok(out.chain.c < 0.5 * 0.8 * 0.8 + 1e-9, 'цепочка теряет уверенность за звенья');
  assert.equal(out.empty.label, 'unknown');
  assert.deepEqual(out.fam, ['world:botany', 'world:cross', 'solver']);
});

test('GIGO guard: интервал по допущению, консервативная граница, виновник разброса и честные цифры', { skip: !hasPhp }, () => {
  const out = runPhp(`
    require 'Rita/brain/core/conscious/RitaEpistemicCalib.php';
    $e = new RitaEpistemicCalib(null);
    // Мощность конвейера: P = mu * m * g * v / eta; трение — допущение 0,35…0,65, остальное известно.
    $P = fn($x) => $x['mu'] * $x['m'] * 9.81 * $x['v'] / $x['eta'] / 1000;
    $r = $e->propagate($P, ['mu' => ['value' => 0.5, 'min' => 0.35, 'max' => 0.65], 'm' => ['value' => 800, 'status' => 'known'],
      'v' => ['value' => 0.8, 'status' => 'known'], 'eta' => ['value' => 0.75, 'status' => 'derived']]);
    $known = $e->propagate($P, ['mu' => ['value' => 0.5, 'status' => 'known'], 'm' => ['value' => 800, 'status' => 'known'],
      'v' => ['value' => 0.8, 'status' => 'known'], 'eta' => ['value' => 0.75, 'status' => 'known']]);
    // Немонотонная функция: экстремум внутри интервала ловится серединами граней.
    $bump = $e->propagate(fn($x) => 1 - ($x['a'] - 1) ** 2, ['a' => ['value' => 0.5, 'min' => 0, 'max' => 2]]);
    $exact = $e->honest(4.1837, 4.1837, 4.1837);
    $fp = $e->falsePrecision('потребуется 4,1837 кВт, двигатель 5,5 кВт, 5500 Вт', 0.3);
    echo json_encode(['r' => $r, 'known' => $known, 'bump' => $bump, 'exact' => $exact, 'fp' => $fp], JSON_UNESCAPED_UNICODE);
  `);
  assert.ok(out.r.min < out.r.value && out.r.value < out.r.max);
  assert.equal(out.r.conservative, out.r.max, 'мощность берётся по верхней границе');
  assert.equal(out.r.dominant, 'mu', 'главный виновник разброса — допущение трения');
  assert.equal(out.r.exact, false);
  assert.match(out.r.shown, /^\d+,\d–\d+,\d$/, 'интервал, а не ложно-точное число: ' + out.r.shown);
  assert.ok(!out.r.shown.includes('4,18'), 'нет лишних цифр');
  assert.ok(out.known.rel < 0.05);
  assert.doesNotMatch(out.known.shown, /–/, 'при малом разбросе — число');
  assert.ok(out.known.digits >= 2 && out.known.digits <= 3, 'цифр столько, сколько позволяет разброс');
  assert.equal(out.bump.max, 1, 'экстремум внутри интервала найден, хотя заданное значение — не середина');
  assert.equal(out.exact.exact, true);
  assert.deepEqual(out.fp.map((x) => x.number), ['4,1837'], 'ложная точность в тексте найдена, круглые числа не обвиняются');
});

test('абдукция: одна причина обоих симптомов бьёт частные, проверка по ΔI, уже видимое не предлагается', { skip: !hasPhp }, () => {
  const out = runPhp(`
    require 'Rita/brain/core/RitaConsciousness.php';
    require_once 'Rita/brain/core/conscious/RitaAbduction.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $ab = new RitaAbduction($mem);
    $two = $ab->explain(['ev:part_breaks', 'ev:crack_appears']);
    $one = $ab->explain(['ev:part_breaks']);
    $hy = $ab->causes('ev:part_breaks', 2);
    $old = $ab->discriminatingTest($hy);
    $obsSkipped = $two['test'] === null || !in_array($two['test']['observe'], $two['observations'], true);
    $sum = array_sum(array_column($two['hypotheses'], 'p'));
    echo json_encode(['two' => $two, 'one_best' => $one['best'], 'old' => $old, 'skipped' => $obsSkipped, 'sum' => $sum,
      'p' => [$ab->param('step'), $ab->param('prior')]], JSON_UNESCAPED_UNICODE);
  `);
  const best = out.two.best;
  assert.deepEqual(best.misses, [], 'лучшее объяснение покрывает оба симптома');
  assert.equal(best.covers.length, 2);
  assert.equal(best.composite, false, 'одна корневая причина бьёт пару (Оккам)');
  assert.ok(!best.causes.includes('ev:crack_appears'), 'наблюдаемое не объясняет само себя');
  const single = out.two.hypotheses.find((h) => h.covers.length === 1);
  if (single) assert.ok(best.p > single.p, 'объясняющая всё причина вероятнее частной');
  assert.ok(out.sum <= 1 + 1e-6);
  for (let i = 1; i < out.two.hypotheses.length; i++) assert.ok(out.two.hypotheses[i].p <= out.two.hypotheses[i - 1].p, 'порядок по вероятности');
  assert.equal(out.skipped, true, 'проверка не предлагает уже видимое');
  if (out.two.test) assert.ok(out.two.test.gain > 0, 'проверка даёт информацию');
  assert.notEqual(out.old, null, 'прежний вызов по списку причин работает');
  assert.ok(out.old.gain > 0 && out.old.split[1] >= 2);
  assert.ok(out.one_best.causes.length >= 1);
  assert.deepEqual(out.p, [0.7, 0.1], 'параметры — из данных mind.abduction');
});

test('разговор: несколько симптомов — одна причина и различающая проверка; частный случай — не причина; родственный глагол', { skip: !hasPhp }, () => {
  const memDir = path.join(os.tmpdir(), `rita-mind-calib-chat-${process.pid}-${Date.now()}`);
  const db = path.join(memDir, 'brain.sqlite');
  try {
    const ask = (q) => {
      const r = spawnSync('php', ['Rita/tools/rita-chat.php', `--db=${db}`, '--json', q], {
        encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir }, timeout: 180000 });
      assert.equal(r.status, 0, r.stderr || r.stdout);
      return JSON.parse(r.stdout);
    };
    const two = ask('почему деталь сломалась и треснула?');
    const kinds = two.claims.map((c) => c.kind);
    assert.ok(kinds.includes('explain'), 'ход «объяснить»: ' + kinds.join(','));
    assert.match(two.reply, /причина одна/);
    assert.match(two.reply, /ломается/);
    assert.match(two.reply, /тре[сщ]/, 'оба симптома названы');
    const check = two.claims.find((c) => c.kind === 'explain_check');
    if (check) assert.ok(!/балк/.test(two.reply), 'проверка — о том же предмете');
    const cool = ask('отчего остывает воздух?');
    assert.match(cool.reply, /охлаждается, когда/, 'родственный глагол находит событие (rita_verb_kin): ' + cool.reply);
    const one = ask('почему ломается деталь?');
    assert.ok(!/вал ломается/.test(one.reply), 'частный случай не назван причиной: ' + one.reply);
    assert.match(one.reply, /Деталь ломается, когда/);
  } finally {
    rmSync(memDir, { recursive: true, force: true });
  }
});

test('отказ узла (f8-1-1): каскад пропаж и оставшееся от других причин; «что будет, если…» в разговоре', { skip: !hasPhp }, () => {
  const out = runPhp(`
    require 'Rita/brain/core/RitaConsciousness.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $cf = new RitaCounterfactual($mem);
    $bee = array_column($mem->rows("SELECT id FROM rita_event WHERE subj IN ('obj:bee', 'word:пчела')"), 'id');
    $rain = array_column($mem->rows("SELECT id FROM rita_event WHERE subj = 'obj:rain'"), 'id');
    echo json_encode(['bee' => $cf->knockout($bee, 2), 'rain' => $cf->knockout($rain, 2), 'ripple' => $cf->ripple(['ev:demand_falls'], 2)], JSON_UNESCAPED_UNICODE);
  `);
  const lostBee = out.bee.lost.map((x) => x.ev);
  assert.ok(lostBee.includes('ev:flower_pollinated'), 'без пчёл цветок не опыляется');
  assert.ok(out.bee.lost.some((x) => x.depth === 2), 'каскад идёт дальше первого звена');
  const puddles = out.rain.weak.find((x) => x.ev === 'ev:puddles_appear');
  if (puddles) assert.ok(puddles.others.length >= 1 && !puddles.others.some((c) => c.includes('rain')), 'лужи остаются от других причин');
  for (const w of out.rain.weak) assert.ok(!out.rain.lost.some((l) => l.ev === w.ev), 'пропавшее не числится оставшимся');
  assert.ok(out.ripple.some((x) => x.ev === 'ev:price_falls' && x.depth === 1), 'спрос падает → цена падает');

  const memDir = path.join(os.tmpdir(), `rita-mind-whatif-${process.pid}-${Date.now()}`);
  const db = path.join(memDir, 'brain.sqlite');
  try {
    const ask = (q) => {
      const r = spawnSync('php', ['Rita/tools/rita-chat.php', `--db=${db}`, `--session=w${Math.random()}`, '--json', q], {
        encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir }, timeout: 180000 });
      assert.equal(r.status, 0, r.stderr || r.stdout);
      return JSON.parse(r.stdout);
    };
    const demand = ask('что будет, если спрос упадёт?');
    assert.equal(demand.query, 'what_if', 'ход «что будет, если»: ' + demand.query);
    assert.match(demand.reply, /цена/, 'последствие названо: ' + demand.reply);
    assert.doesNotMatch(demand.reply, /ударяется о землю/, 'спрос — не падающее тело');
    const bees = ask('что будет, если исчезнут пчёлы?');
    assert.match(bees.reply, /не опыляется/, bees.reply);
    const rain = ask('что будет, если не будет дождя?');
    assert.match(rain.reply, /^Тогда .* не /, rain.reply);
    const stone = ask('что будет, если камень упадёт с крыши?');
    assert.notEqual(stone.query, 'what_if', 'физика без причинной сети — сцена, а не ход «что будет, если»');
  } finally {
    rmSync(memDir, { recursive: true, force: true });
  }
});

test('перенос приёма (f8-1-2): свои средства, вредное не средство, аналогия из другой отрасли с пометкой «догадка»', { skip: !hasPhp }, () => {
  const out = runPhp(`
    require 'Rita/brain/core/RitaConsciousness.php';
    require_once 'Rita/brain/core/conscious/RitaAnalogyEngine.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $an = new RitaAnalogyEngine($mem, new RitaWorld($mem, new RitaTrace()));
    echo json_encode(['corr' => $an->remedies('proc:corrosion'), 'wear' => $an->remedies('proc:abrasive_wear'),
      'over' => $an->remedies('proc:engine_overheating', 8), 'flood' => $an->preventers('proc:flood_onset'),
      'rust' => $an->preventers('proc:iron_rusting'), 'p1' => $an->problemOf(['перегрев', 'двигателя']), 'p2' => $an->problemOf(['коррозию'])], JSON_UNESCAPED_UNICODE);
  `);
  assert.ok(out.corr.direct.includes('proc:painting_protection'), 'своё средство от коррозии');
  assert.deepEqual(out.flood, [], 'засуха — не средство от наводнения: вредное средством не бывает');
  assert.ok(out.rust.includes('proc:zinc_coating'), 'средства рода (коррозия) подходят виду (ржавление железа)');
  assert.deepEqual(out.wear.direct, []);
  assert.ok(out.wear.analog.length >= 1, 'нет своего средства — приём из другой отрасли');
  for (const a of [...out.wear.analog, ...out.over.analog]) {
    assert.ok(a.shared.length >= 1, 'аналогия — по общей схеме');
    assert.notEqual(a.remedy, 'proc:overtraining', 'перетренированность не средство');
    assert.notEqual(a.against, 'proc:training_cycle', 'учиться можно только у защиты от вредного');
  }
  assert.equal(out.p1, 'proc:engine_overheating');
  assert.equal(out.p2, 'proc:corrosion');

  const memDir = path.join(os.tmpdir(), `rita-mind-prevent-${process.pid}-${Date.now()}`);
  const db = path.join(memDir, 'brain.sqlite');
  try {
    const ask = (q) => {
      const r = spawnSync('php', ['Rita/tools/rita-chat.php', `--db=${db}`, `--session=p${Math.random()}`, '--json', q], {
        encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir }, timeout: 180000 });
      assert.equal(r.status, 0, r.stderr || r.stdout);
      return JSON.parse(r.stdout);
    };
    const c = ask('как предотвратить коррозию?');
    assert.equal(c.query, 'prevent');
    assert.match(c.reply, /^Против этого помогают .*окраской/, c.reply);
    const f = ask('как не допустить забывания?');
    assert.match(f.reply, /повторение/, 'отрицание «не допустить» понято: ' + f.reply);
    const w = ask('как предотвратить износ станка?');
    assert.match(w.reply, /^Прямого средства я не знаю\. Похожий приём есть в другой области/, w.reply);
    assert.match(w.reply, /догадка по аналогии/, 'аналогия помечена как догадка');
  } finally {
    rmSync(memDir, { recursive: true, force: true });
  }
});

test('самомодель навыков (f8-3-4): «умею» — только при порте в коде, опыт — из калибровки', { skip: !hasPhp }, () => {
  const out = runPhp(`
    require 'Rita/brain/core/RitaConsciousness.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $m = new RitaSelfModel($mem);
    $shaft = $m->skill(['ты', 'уметь', 'рассчитывать', 'вал']);
    $none = $m->skill(['ты', 'уметь', 'летать']);
    $mem->exec("REPLACE INTO rita_self_skill (id, n, cue, port, task, note_ru) VALUES ('skill.ghost', 1, 'варить;кофе', 'no.such.port', 'ghost', 'варить кофе')");
    $ghost = $m->skill(['варить', 'кофе']);
    $ports = array_unique(array_column($m->skills(), 'port'));
    echo json_encode(['shaft' => $shaft, 'none' => $none, 'ghost' => $ghost, 'n' => count($m->skills()), 'ports' => array_values($ports)], JSON_UNESCAPED_UNICODE);
  `);
  assert.equal(out.shaft.port, 'solver.shaft');
  assert.equal(out.shaft.n, 0, 'опыта нет — счёт честный');
  assert.equal(out.none, null, 'летать — не навык');
  assert.equal(out.ghost, null, 'навык без порта в коде не называется');
  assert.ok(out.n >= 10);

  const memDir = path.join(os.tmpdir(), `rita-mind-self-${process.pid}-${Date.now()}`);
  const db = path.join(memDir, 'brain.sqlite');
  try {
    const r = spawnSync('php', ['Rita/tools/rita-chat.php', `--db=${db}`, '--json', 'Ты умеешь рассчитывать валы?'], {
      encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir }, timeout: 180000 });
    assert.equal(r.status, 0, r.stderr || r.stdout);
    const j = JSON.parse(r.stdout);
    assert.match(j.reply, /^Да, умею считать ступенчатые валы/, j.reply);
    assert.match(j.reply, /Опыта таких задач у меня пока мало/, 'честно об опыте');
  } finally {
    rmSync(memDir, { recursive: true, force: true });
  }
});

test('пересмотр решений при правке ТЗ (f8-3-3): условие, допущение, каскад; журнал не переписывается', { skip: !hasPhp }, () => {
  const out = runPhp(`
    require 'Rita/brain/core/RitaConsciousness.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $da = new RitaDecisionAuthority($mem, 'tz1', fn() => 1000);
    $ch = ['level' => 'A2', 'action' => 'act', 'risk' => 0.1];
    $s1 = $da->record(['point' => 'двигатель 5,5 кВт', 'chosen' => 'AIR100'], $ch, ['law:power'], ['трение mu не выше 0,65'], [['param' => 'P', 'op' => '>', 'value' => 5.5]], 'p');
    $s2 = $da->record(['point' => 'вал 40 мм', 'chosen' => 40], $ch, ['decision:' . $s1], [], [], 'p');
    $s3 = $da->record(['point' => 'цвет корпуса', 'chosen' => 'серый'], $ch, [], [], [], 'p');
    $s4 = $da->record(['point' => 'шпонка 12×8', 'chosen' => '12x8'], $ch, ['decision:' . $s2], [], [], 'p');
    $before = ['load' => ['P' => 4.8, 'mu' => 0.5], 'env' => 'цех'];
    $none = $da->onSpecPatch($before, $before, 'p');
    $r = $da->onSpecPatch($before, ['load' => ['P' => 6.0, 'mu' => 0.5], 'env' => 'цех'], 'p');
    $r2 = $da->onSpecPatch($before, ['load' => ['P' => 4.8, 'mu' => 0.7], 'env' => 'цех'], 'p');
    $logN = (int)$mem->value('SELECT COUNT(*) FROM rita_decision_log WHERE session_id = ?', ['tz1']);
    $pend = $da->pendingRevisits();
    $da->supersede($s3, $s3);
    echo json_encode(['none' => $none, 'r' => $r, 'r2' => $r2, 'log' => $logN, 'pend' => count($pend), 'flat' => RitaDecisionAuthority::flatten(['load' => ['P' => 1]])], JSON_UNESCAPED_UNICODE);
  `);
  assert.deepEqual(out.none, [], 'без изменений — пересматривать нечего');
  const seqs = out.r.map((x) => x.seq);
  assert.deepEqual(seqs, [1, 2, 4], 'мощность выросла: двигатель, а за ним вал и шпонка — каскадом; цвет не задет');
  assert.ok(out.r[0].reasons.includes('invalidation'));
  assert.equal(out.r[1].reasons[0], 'depends:1');
  assert.equal(out.r[2].reasons[0], 'depends:2');
  assert.ok(out.r2[0].reasons.includes('assumption:load.mu'), 'изменилось трение из допущения');
  assert.equal(out.log, 4, 'решения не удалены и не переписаны');
  assert.ok(out.pend >= 3);
  assert.deepEqual(out.flat, { 'load.P': 1, P: 1 });
});

test('внутренний совет (f8-3-1): абсолютное вето прочниста и безопасности, вето технолога, «нет свидетельства» — не «за»', { skip: !hasPhp }, () => {
  const out = runPhp(`
    require 'Rita/brain/core/RitaConsciousness.php';
    require_once 'Rita/brain/ports/RitaPorts.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $ok = ['id' => 'good', 'functions' => ['required' => ['lift', 'hold'], 'closed' => ['lift', 'hold']],
      'checks' => ['shaft' => ['ok' => true, 'safety' => 2.2], 'frame' => ['ok' => true, 'safety' => 1.8]],
      'i4' => ['clash' => 0, 'trapped_parts' => [], 'no_access' => []], 'f2' => ['minSafetyFactor' => 1.9],
      'dfm' => ['unmachinable' => 0, 'setups' => 2, 'nonstandard' => 1], 'safety' => ['risks' => [['id' => 'pinch', 'closed' => true]], 'load_fall' => false],
      'metrics' => ['stages' => 2, 'efficiency' => 0.9]];
    $weak = ['id' => 'weak', 'checks' => ['shaft' => ['ok' => true, 'safety' => 1.2]]] + $ok;
    $trap = ['id' => 'trap', 'i4' => ['clash' => 0, 'trapped_parts' => ['bolt-3'], 'no_access' => []]] + $ok;
    $fall = ['id' => 'fall', 'safety' => ['risks' => [], 'load_fall' => true]] + $ok;
    $bare = ['id' => 'bare', 'functions' => ['required' => ['lift'], 'closed' => ['lift']]];
    $heavy = ['id' => 'heavy', 'metrics' => ['stages' => 5, 'efficiency' => 0.9]] + $ok;
    $port = (new RitaPorts($mem))->port('eng.council');
    $c = new RitaInnerCouncil($mem);
    echo json_encode(['ok' => $c->review($ok), 'weak' => $c->review($weak), 'trap' => $c->review($trap), 'fall' => $c->review($fall),
      'bare' => $c->review($bare), 'heavy' => $c->review($heavy), 'rank' => array_column($c->rank([$trap, $weak, $ok]), 'candidate'),
      'port' => $port->call(['dossier' => $ok])['verdict'] ?? null], JSON_UNESCAPED_UNICODE);
  `);
  assert.equal(out.ok.verdict, 'accept');
  assert.equal(out.weak.verdict, 'reject', 'запас 1,2 < 1,5 — абсолютное вето прочниста');
  assert.equal(out.weak.roles.analyst.vote, 'absolute_veto');
  assert.ok(out.weak.fixes.includes('repair_strength'));
  assert.equal(out.trap.verdict, 'repair', 'запертая деталь — вето технолога, ремонт');
  assert.ok(out.trap.fixes.includes('repair_topology'));
  assert.equal(out.fall.verdict, 'reject', 'падение груза при обесточивании — абсолютное вето безопасности');
  assert.ok(out.fall.fixes.includes('add_brake'));
  assert.equal(out.bare.verdict, 'insufficient', 'без расчёта и сборки — не «принято»');
  assert.equal(out.bare.roles.analyst.vote, 'no_evidence');
  assert.equal(out.heavy.verdict, 'accept_notes', 'лишние звенья — замечание изобретателя, не вето');
  assert.deepEqual(out.rank, ['good', 'trap', 'weak']);
  assert.equal(out.port, 'accept', 'порт eng.council');
});
