// Модули мышления Риты (Rita/brain): размышление, родословная, разложение до неделимого, параметры,
// трансформ, глубина размышлений. Спецификация — Rita/docs/20-PHP-BRAIN.md, разделы 6.10–6.13;
// запуск: node --test Rita/tests/rita-brain-mind.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-v']).status === 0;
const CHAT = 'Rita/tools/rita-chat.php';

test('запись измерения не округляет длинную дробь и отвергает нулевой знаменатель', { skip: !hasPhp }, () => {
  const code = `require 'Rita/brain/knowledge/world/RitaMeasure.php';
    $bad = false; try { RitaMeasure::text(1,0); } catch (InvalidArgumentException $e) { $bad = true; }
    echo json_encode([RitaMeasure::text(1,3), RitaMeasure::text(1,1152921504606846976), RitaMeasure::text(1,8), $bad]);`;
  assert.deepEqual(JSON.parse(execFileSync('php', ['-r', code], { encoding: 'utf8' })), ['1/3', '1/1152921504606846976', '0,125', true]);
});

test('сравнение дробей точно при переполнении обычного перекрёстного произведения', { skip: !hasPhp }, () => {
  const code = `require 'Rita/brain/knowledge/world/RitaMeasure.php'; $m=PHP_INT_MAX; $small=true;
    for ($a=-5;$a<=5;$a++) for ($c=-5;$c<=5;$c++) for ($b=1;$b<=5;$b++) for ($d=1;$d<=5;$d++)
      if (RitaMeasure::compareFractions($a,$b,$c,$d) !== (($a*$d) <=> ($c*$b))) $small=false;
    echo json_encode([RitaMeasure::compareFractions($m,$m-1,$m-1,$m-2), RitaMeasure::compareFractions(-$m,$m-1,-($m-1),$m-2), RitaMeasure::compareFractions(1,2,2,4), RitaMeasure::compareFractions(PHP_INT_MIN,1,-1,1), RitaMeasure::compareFractions(0,1,1,3), $small]);`;
  assert.deepEqual(JSON.parse(execFileSync('php', ['-r', code], { encoding: 'utf8' })), [-1, 1, 0, -1, -1, true]);
});

function session(name) {
  const dir = mkdtempSync(path.join(tmpdir(), `rita-mind-${name}-`));
  const db = path.join(dir, 'brain.sqlite');
  const run = (text, extra = []) => execFileSync('php', [CHAT, `--db=${db}`, `--session=${name}`, '--time=14:00', ...extra, text],
    { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') } });
  return {
    db,
    reply: (text, extra = []) => run(text, extra).trim().replace(/^Рита: /, ''),
    json: (text, extra = []) => JSON.parse(run(text, ['--json', ...extra])),
    done: () => rmSync(dir, { recursive: true, force: true }),
  };
}

test('размышление: линии мысли, продолжение без повторов, вопрос собеседнику', { skip: !hasPhp }, () => {
  const s = session('reflect');
  try {
    const a = s.json('Что ты думаешь о дружбе?');
    assert.equal(a.query, 'reflect');
    assert.deepEqual(a.defects, [], 'все формы узнаются обратным разбором');
    assert.match(a.reply, /^Если думать о сути, дружба — близкие отношения людей.*Без доверия, уважения и времени дружбы не бывает\..*\?$/);
    const b = s.reply('Что ты думаешь о дружбе?');
    assert.notEqual(b, a.reply, 'повторный вопрос продолжает мысль');
    assert.match(b, /Мне это близко: честность — одна из моих ценностей/, 'ценность Риты найдена кольцами: дружба → доверие → честность');
    assert.doesNotMatch(b, /Если думать о сути/);
  } finally { s.done(); }
});

test('родословная до Большого взрыва; «подробнее» — все звенья', { skip: !hasPhp }, () => {
  const s = session('lineage');
  try {
    const short = s.reply('Откуда взялся молоток?');
    assert.match(short, /^Путь молотка начинается очень давно\. Сначала происходит большой взрыв\./);
    assert.match(short, /И наконец собирают молоток из детали и рукоятки\. Это коротко — могу рассказать по всем шагам\.$/);
    const full = s.reply('Подробнее');
    for (const step of ['образуется земля', 'появляется жизнь', 'люди приручают огонь', 'люди выплавляют бронзу', 'добывают руду', 'точат деталь из заготовки'])
      assert.ok(full.includes(step), `в полной родословной есть «${step}»`);
    assert.match(s.reply('Откуда появился город?'), /^Город появляется, когда земледелие возникает\. А корни у этого гораздо глубже\./);
  } finally { s.done(); }
});

test('разложение до неделимого и «да» — глубже', { skip: !hasPhp }, () => {
  const s = session('decomp');
  try {
    const r = s.reply('Разбери молоток');
    assert.match(r, /^Молоток — из бойка и рукоятки\. Боёк — из стали\. Рукоятка — из дерева\. Сталь — из железа и углерода\./);
    assert.match(r, /Могу разобрать ещё глубже/);
    // После кварков могут идти более крупные части из длинных цепочек (нуклеотид — из ДНК): разложение идёт по глубине
    // дерева частей, а не по масштабу — Rita/docs/LIMITS.md, L-3 (открыто).
    assert.match(s.reply('Да'), /Протон и нейтрон — из кварков\..*Дальше делить нечего: электроны и кварки — элементарные частицы/s);
    assert.match(s.reply('Разложи воду на части'), /^Вода — из молекул\. Молекула — из атомов\./);
  } finally { s.done(); }
});

test('параметры точной дробью и сравнение по параметру', { skip: !hasPhp }, () => {
  const s = session('measure');
  try {
    assert.match(s.reply('Какая температура кипения воды?'), /^Температура кипения воды — 100 градусов Цельсия/);
    assert.match(s.reply('Что прочнее — сталь или алюминий?'), /^Сталь прочнее алюминия: .* у стали — 400 мегапаскалей, у алюминия — 90 мегапаскалей\./);
    assert.match(s.reply('Что легче — алюминий или железо?'), /^Алюминий легче железа: плотность у алюминия — 2700 килограммов на кубический метр, у железа — 7870 килограммов на кубический метр\./);
  } finally { s.done(); }
});

test('трансформ: сущность основы сохраняется, новое — гипотеза в рабочей памяти', { skip: !hasPhp }, () => {
  const s = session('transform');
  try {
    const a = s.json('Придумай стол с полкой');
    assert.equal(a.query, 'transform');
    assert.match(a.reply, /^Получается стол с (мебельной )?полкой\. Это по-прежнему стол: главное в столе — столешница, поднятая на опору\./);
    assert.ok(a.claims.some((c) => c.status === 'hypothesis'), 'новое понятие — гипотеза');
    assert.ok(a.learned.some((x) => x.includes('idea:1')), 'гипотеза записана в рабочую память');
    assert.match(s.reply('Соедини стул и стремянку'), /^Получается стул-стремянка: и стул, и стремянка сразу\..*Новое от стремянки — ступенька\./);
    assert.match(s.reply('Соедини дружбу и вражду'), /^Дружба и вражда — противоположности/);
  } finally { s.done(); }
});

test('глубина размышлений: бюджет меняет длину мысли, max — без ограничения', { skip: !hasPhp }, () => {
  const s = session('depth');
  try {
    const fast = s.json('Откуда взялся молоток?', ['--depth=fast']);
    const max = s.json('Откуда взялся молоток?', ['--depth=max']);
    assert.equal(fast.depth, 'fast');
    assert.equal(max.depth, 'max');
    const steps = (r) => r.claims.filter((c) => c.kind.startsWith('lineage_') && c.values.ev).length;
    assert.ok(steps(fast) <= 4, `быстро — не больше 4 звеньев (${steps(fast)})`);
    assert.ok(steps(max) >= 25, `максимум — вся родословная (${steps(max)})`);
    const lines = (r) => r.claims.filter((c) => c.values?.line).length;
    assert.ok(lines(s.json('Что ты думаешь о свободе?', ['--depth=fast'])) <= 2);
    assert.ok(lines(s.json('Что ты думаешь о творчестве?', ['--depth=deep'])) >= 4);
  } finally { s.done(); }
});

test('многозначность: значение слова выбирает контекст — событие с глаголом реплики', { skip: !hasPhp }, () => {
  const s = session('sense');
  try {
    const a = s.json('Почему восстанавливаются силы?');
    assert.match(a.reply, /^Силы восстанавливаются, когда человек высыпается/);
    assert.ok(a.trace.some((t) => t.algo === 'mind.sense@1' && t.outcome.includes('obj:vigor')), 'в следе — выбор значения и причина');
    assert.match(s.reply('Что такое сила?'), /^Сила — это физическая величина/, 'без контекста — первое значение, как раньше');
  } finally { s.done(); }
});

test('слабые места: отказ, причина, средство, материал сильнее; повтор — без повторения', { skip: !hasPhp }, () => {
  const s = session('weak');
  try {
    const a = s.reply('Где слабое место стола?');
    assert.match(a, /^Слабое место стола — ножки: .* Это бывает, когда нагрузка повторяется\. Чем усилить: соединить ножки царгами/);
    assert.match(a, /Ещё одно слабое место — дерево: дерево гниёт/);
    assert.match(s.reply('Где слабое место стола?'), /^Общее слабое место всех изделий — износ/, 'повтор — ещё не названное');
    assert.match(s.reply('Где слабое место стола?'), /^Я уже говорила: слабые места стола — ножки, дерево и изделие\. Других пока не знаю/);
    assert.match(s.reply('Как укрепить молоток?'), /подойдёт сталь[^:]*: предел прочности при растяжении \d+ МПа против 80 МПа у дерева/);
  } finally { s.done(); }
});

test('трансформ по цели: донор найден кольцами среди того, что служит цели', { skip: !hasPhp }, () => {
  const s = session('goal');
  try {
    const a = s.json('Придумай стол, где хранить вещи');
    assert.equal(a.query, 'transform_goal');
    assert.match(a.reply, /^Хранить( вещи)? помогает (мебельная )?полка: .* Получается стол с (мебельной )?полкой\. .* Ещё можно взять .*ящик/);
    assert.doesNotMatch(s.reply('Придумай стол, чтобы светить'), /электрификац/, 'донор — вещь, а не деятельность');
    assert.doesNotMatch(s.reply('Придумай стол, чтобы летать'), /не поняла/, 'донор находится или честно спрашивается');
  } finally { s.done(); }
});

test('карта покрытия: суть почти у всех понятий, строение и происхождение — не меньше достигнутого', { skip: !hasPhp }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-mind-cov-'));
  try {
    const out = execFileSync('php', ['Rita/tools/mind-coverage.php', `--db=${path.join(dir, 'b.sqlite')}`, '--limit=0'],
      { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'm') } });
    const pct = (label) => Number(out.match(new RegExp(label + '\\s+(\\d+) %'))?.[1] ?? -1);
    assert.ok(pct('суть') >= 95, out);
    assert.ok(pct('строение') >= 45, out);
    assert.ok(pct('происхождение') >= 40, out);
    assert.ok(pct('слабые места') >= 25, out);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('система: что будет без элемента (по сущности) и как работает (цепь передачи действия)', { skip: !hasPhp }, () => {
  const s = session('system');
  try {
    assert.equal(s.reply('Что будет, если у стула убрать спинку?'), 'Тогда это будет уже не стул, а табурет: табурет — сиденье без спинки.');
    assert.match(s.reply('Что будет, если у стола убрать ножки?'), /^Тогда это будет уже не стол: .* Останется только столешница\.$/);
    assert.match(s.reply('Что будет, если у машины снять колёса?'), /^Автомобиль останется автомобилем\. Но без колёс автомобиль не едет: колесо — /,
      '«машина» с колёсами — автомобиль (значение по контексту); колёса — звено механизма');
    assert.match(s.reply('Что будет, если у велосипеда снять цепь?'), /^Велосипед останется велосипедом\. Но без велосипедной цепи велосипед не едет: велосипедная цепь — звенья/,
      'без звена цепь работы обрывается');
    assert.equal(s.reply('Что будет, если у лампы убрать нить накала?'), 'Лампа останется лампой. Но без нити накала не получится светить.');
    assert.match(s.reply('Как работает машина?'), /^Вот как работает автомобиль\. Сначала .* Потом двигатель работает\. Потом колёса крутятся\. И наконец автомобиль едет\.$/);
    assert.match(s.reply('Как работает велосипед?'), /^Вот как работает велосипед\. Сначала человек крутит педали\./);
  } finally { s.done(); }
});

test('без ступора: строение абстрактного, происхождение через род, составные имена', { skip: !hasPhp }, () => {
  const s = session('stupor');
  try {
    assert.equal(s.reply('Из чего состоит дружба?'), 'Дружба держится на доверии, уважении и времени.');
    assert.equal(s.reply('Из чего состоит осень?'), 'Частей, как у предмета, у осени нет: это время года.');
    assert.equal(s.reply('Из чего состоит спинка?'), 'Материал спинки я точно не знаю: его выбирают, когда делают.');
    assert.match(s.reply('Откуда взялась кошка?'), /^Кошка — это животное, а путь животных начинается очень давно\./);
    assert.match(s.reply('Откуда взялся вечер?'), /^Вечер — это время, а путь времени начинается очень давно\./, 'появление рода — не ближайшая причина вида');
    assert.match(s.reply('Что такое небесное тело?'), /^Небесное тело — природное тело в космосе/);
    assert.match(s.reply('Что такое пила?'), /^Пила — это инструмент\./);
    assert.match(s.reply('Что ты думаешь о диком животном?'), /дикое животное — животное, принадлежащее к неодомашненной популяции/);
  } finally { s.done(); }
});

test('сеть величин и время: от чего зависит, как связаны, пример, смена', { skip: !hasPhp }, () => {
  const s = session('laws');
  try {
    assert.equal(s.reply('От чего зависит давление?'), 'Давление зависит от силы и площади: давление равно силе, делённой на площадь, на которую она действует — определение давления.');
    assert.match(s.reply('От чего зависит сила тока?'), /^Сила тока зависит от напряжения и (электрического )?сопротивления: .* закон Ома\.$/, '«сила тока» — своё понятие, не «сила»');
    assert.match(s.reply('Что ты думаешь о плотности?'), /Например, плотность [а-яё]+ — \d+ кг\/м³, а плотность [а-яё]+ — \d+ кг\/м³\./);
    assert.match(s.reply('Что ты думаешь о зиме?'), /За зимой идёт весна, а перед зимой — осень\./);
  } finally { s.done(); }
});

test('вычисление по закону: точные дроби, единицы в СИ, выражение искомого, честно — чего не хватает', { skip: !hasPhp }, () => {
  const s = session('calc');
  try {
    assert.equal(s.reply('Какое давление, если сила 100 Н, а площадь 2 м²?'), 'Давление — 50 Па. Давление равно силе, делённой на площадь, на которую она действует: 100 Н / 2 м² = 50 Па.');
    assert.match(s.reply('Какое сопротивление, если напряжение 12 В, а сила тока 3 А?'), /^(Электрическое )?[Сс]опротивление — 4 Ом\..* 12 В \/ 3 А = 4 Ом\.$/, 'искомое выражено из закона Ома');
    assert.match(s.reply('Какая скорость, если путь 120 км, а время 2 ч?'), /^Скорость — 50\/3 м\/с, около 16,67\./, 'км и часы — в СИ, точная дробь');
    assert.match(s.reply('Какая сила, если масса 3 кг, а ускорение 2?'), /Сила — 6 Н\..*Где единица не названа, счёт — в единицах СИ\.$/);
    assert.match(s.reply('Какое давление, если сила 100 Н?'), /^Чтобы найти давление, нужно знать ещё площадь/);
    assert.match(s.reply('Какое давление, если масса 2 кг, а площадь 0,01 м²?'),
      /^Давление — 1961,33 Па\. Сила тяжести .* = 19,6133 Н\. Давление равно .* = 1961,33 Па\. Ускорение свободного падения у поверхности Земли — 9,80665 м\/с², по справочнику\.$/,
      'два закона подряд: сила тяжести, затем давление; константа из справочника');
    assert.match(s.reply('Какая мощность, если сила 50 Н, путь 10 м, а время 5 с?'), /^Мощность — 100 Вт\. Работа .* = 500 Дж\. Мощность .* = 100 Вт\.$/);
  } finally { s.done(); }
});

test('многошаговый расчёт наследует статус и адрес использованной константы', { skip: !hasPhp, timeout: 300000 }, () => {
  const s = session('calc-constant');
  try {
    s.json('Привет');
    const sql = (status) => execFileSync('php', ['-r', `$p=new PDO('sqlite:'.$argv[1]); $p->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION); $p->exec("UPDATE rita_measure SET status='${status}' WHERE concept='obj:gravity' AND param='standard_acceleration'");`, s.db]);
    const question = 'Какое давление, если масса 2 кг, а площадь 0,01 м²?';
    sql('candidate');
    const hypothesis = s.json(question);
    assert.equal(hypothesis.claims[0].kind, 'calc_result_uncertain');
    assert.equal(hypothesis.claims[0].status, 'hypothesis');
    assert.ok(hypothesis.claims[0].proof.includes('rita_measure:obj:gravity|standard_acceleration'));
    assert.match(hypothesis.reply, /^Возможно, давление — 1961,33 Па\./);
    assert.doesNotMatch(hypothesis.reply, /по справочнику/);
    assert.ok(hypothesis.claims.filter((c) => c.kind === 'calc_how_uncertain').length >= 2);
    const independent = s.json('Какое давление, если сила 100 Н, а площадь 2 м²?');
    assert.equal(independent.claims[0].status, 'computed');
    assert.ok(!independent.claims[0].proof.includes('rita_measure:obj:gravity|standard_acceleration'));
    const assumed = s.json('Какая сила, если масса 3 кг, а ускорение 2?');
    assert.equal(assumed.claims[0].status, 'assumed');
    assert.ok(assumed.claims.some((c) => c.kind === 'calc_assumed'));
    sql('given');
    const given = s.json(question);
    assert.equal(given.claims[0].status, 'given');
    assert.match(given.reply, /^С твоих слов,/);
    assert.doesNotMatch(given.reply, /по справочнику/);
    sql('confirmed');
    const confirmed = s.json(question);
    assert.equal(confirmed.claims[0].status, 'computed');
    assert.match(confirmed.reply, /^Давление — 1961,33 Па\./);
    assert.ok(confirmed.claims[0].proof.includes('rita_measure:obj:gravity|standard_acceleration'));
    const invalid = s.json('Какое давление, если сила 100 Н, а площадь 0 м²?');
    assert.notEqual(invalid.claims[0].status, 'computed');
  } finally { s.done(); }
});

test('единицы с приставками переводятся точной дробью, а записанные формы важнее разбора', { skip: !hasPhp, timeout: 300000 }, () => {
  const s = session('calc-prefixes');
  try {
    const k = s.json('Какое давление, если сила 0,1 кН, а площадь 2 м²?');
    assert.equal(k.claims[0].status, 'computed');
    assert.equal(k.claims[0].values.value, '50');
    const mg = s.json('Какая сила, если масса 2 мг, а ускорение 3 м/с²?');
    assert.equal(mg.claims[0].values.value, '0,000006');
    const mw = s.json('Какая мощность, если работа 10 МДж, а время 5 с?');
    assert.equal(mw.claims[0].values.value, '2000000');
    const minute = s.json('Какая скорость, если путь 1 км, а время 1 мин?');
    assert.equal(minute.claims[0].values.value, '50/3', '«мин» — минута, а не милли + ин');
  } finally { s.done(); }
});

test('внесистемные единицы переводятся в СИ точной дробью', { skip: !hasPhp, timeout: 300000 }, () => {
  const s = session('calc-nonsi');
  try {
    const kgf = s.json('Какое давление, если сила 10 кгс, а площадь 2 м²?');
    assert.equal(kgf.claims[0].status, 'computed');
    assert.equal(kgf.claims[0].values.value, '49,03325');
    const mile = s.json('Какая скорость, если путь 1 миля, а время 1 ч?');
    assert.equal(mile.claims[0].values.value, '0,44704');
    const pound = s.json('Какая сила, если масса 1 фунт, а ускорение 2 м/с²?');
    assert.equal(pound.claims[0].values.value, '0,90718474');
    const noTimeUnit = s.json('Какая скорость, если путь 1 миля, а время 1?');
    assert.equal(noTimeUnit.claims[0].status, 'assumed', 'единица времени не названа — счёт в СИ');
    assert.equal(noTimeUnit.claims[0].values.value, '1609,344');
    const wrongKind = s.json('Какая скорость, если путь 1 узел, а время 1 с?');
    assert.equal(wrongKind.claims[0].kind, 'calc_unit_incompatible', 'узел — скорость, а не длина пути');
    const offset = s.json('Какое давление, если сила 100 °C, а площадь 2 м²?');
    assert.equal(offset.claims[0].kind, 'calc_unit_unknown');
    assert.match(offset.reply, /не знаю единицу °C/i, 'единицы со смещением пока не поддерживаются');
  } finally { s.done(); }
});

test('расчёт сохраняет знак и не подменяет неизвестную единицу единицей СИ', { skip: !hasPhp, timeout: 300000 }, () => {
  const s = session('calc-units');
  try {
    for (const question of [
      'Какое давление, если сила -100 Н, а площадь 2 м²?',
      'Какое давление, если сила −100 Н, а площадь 2 м²?',
      'Какое давление, если сила минус 100 Н, а площадь 2 м²?',
    ]) {
      const r = s.json(question);
      assert.equal(r.claims[0].status, 'computed', question);
      assert.equal(r.claims[0].values.value, '-50', question);
    }
    const fractional = s.json('Какое давление, если сила -0,5 Н, а площадь 2 м²?');
    assert.equal(fractional.claims[0].values.value, '-0,25');
    const unknown = s.json('Какое давление, если сила 100 попугаев, а площадь 2 м²?');
    assert.equal(unknown.claims[0].kind, 'calc_unit_unknown');
    assert.equal(unknown.claims[0].status, 'unknown');
    assert.match(unknown.reply, /не знаю единицу попугаев/i);
    const incompatible = s.json('Какое давление, если сила 100 кг, а площадь 2 м²?');
    assert.equal(incompatible.claims[0].kind, 'calc_unit_incompatible');
    assert.equal(incompatible.claims[0].status, 'unknown');
    assert.match(incompatible.reply, /единица кг не подходит/i);
    const missing = s.json('Какое давление, если сила 100, а площадь 2 м²?');
    assert.equal(missing.claims[0].status, 'assumed');
    assert.ok(missing.claims.some((c) => c.kind === 'calc_assumed'));
  } finally { s.done(); }
});
