// Понимание как конструкция (RitaComprehend, D-250r): просьбы человека, как он их пишет, — с оболочкой, приветствием,
// опечатками, на другом языке; та же конструкция с другими числами. Эталон — Rita/tests/fixtures/comprehend-bench.json.
// Запуск: node --test Rita/tests/rita-comprehend.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('понимание просьб: весь эталон', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 600000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-comprehend-'));
  try {
    const r = JSON.parse(execFileSync('php', ['Rita/tools/comprehend-eval.php', '--json', `--db=${path.join(dir, 'brain.sqlite')}`],
      { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') }, maxBuffer: 1 << 24 }));
    const bad = r.rows.filter((x) => !x.ok && !x.open).map((x) => `${x.text}\n  → ${x.reply}\n  нет: ${x.miss.join(', ')} лишнее: ${x.bad.join(', ')} намерения: ${JSON.stringify(x.intents)}`);
    assert.deepEqual(bad, []);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('коннекторы, конструкция, самопроверка и память конструкций', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-comprehend-u-'));
  try {
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $c = RitaComprehend::make($m, new RitaWord($m));
      $k = $c->connect();
      $out = ['f' => $k->formula('x в квадрате минус 9 равно нулю'), 'en' => $k->formula('twelve plus 3'), 'glyph' => $k->glyph('x^2 - 9 = 0'),
        'layers' => array_keys($k->layers('op:plus'))];
      $x = $c->construct('Машина ехала 2 часа со скоростью 80 км/ч. Какое расстояние она проехала?');
      $out['coverage'] = $x['coverage']; $out['q'] = $x['quantities'];
      $y = $c->construct('Автобус ехал 4 часа со скоростью 55 км/ч. Какое расстояние он проехал?');
      $out['same'] = $x['signature'] === $y['signature'];
      $s = $c->solve('Машина ехала 2 часа со скоростью 80 км/ч. Какое расстояние она проехала?');
      $out['solver'] = $s['solver']; $out['tried'] = $s['tried'];
      $rita = new RitaThink($m, null);
      $rita->think('u1', 'Машина ехала 2 часа со скоростью 80 км/ч. Какое расстояние она проехала?', ['now' => '12:00']);
      $out['stored'] = (int)$m->value('SELECT COUNT(*) FROM rita_construct WHERE solver IS NOT NULL');
      $out['wrong'] = $rita->think('u1', 'неверно', ['now' => '12:00'])['reply'];
      $out['human'] = (int)$m->value("SELECT COUNT(*) FROM rita_construct_issue WHERE check_name = 'human'");
      $out['right'] = $rita->think('u1', 'верно', ['now' => '12:00'])['reply'];
      echo json_encode($out, JSON_UNESCAPED_UNICODE);
    `;
    const o = JSON.parse(execFileSync('php', ['-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8', maxBuffer: 1 << 24 }));
    assert.equal(o.f.sym, 'x^2 - 9 = 0');
    assert.equal(o.f.glyph, 'x² − 9 = 0');
    assert.equal(o.glyph, 'x² − 9 = 0');
    assert.deepEqual(o.layers.filter((l) => !l.includes('_')).sort(), ['en', 'glyph', 'ru', 'sym']);
    assert.equal(o.coverage.unexplained.length, 0, JSON.stringify(o.coverage));
    assert.deepEqual(o.q.map((q) => q.means), ['obj:time', 'obj:speed']);
    assert.ok(o.same, 'та же конструкция с другими числами и предметами — та же подпись');
    assert.match(o.solver, /^problem:/);
    assert.ok(o.tried.some((t) => t.issues.length > 0), 'неверное решение «2 + 80» отвергнуто самопроверкой');
    assert.equal(o.stored, 1);
    assert.match(o.wrong, /Перепроверила/);
    assert.equal(o.human, 1);
    assert.match(o.right, /запомню/);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('лист разбора, карта человека, слои масштаба контейнера сущности', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-comprehend-s-'));
  try {
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $r = new RitaThink($m, null);
      $o = [];
      foreach (['Привет! Меня зовут Сергей.', 'Машина ехала 2 часа со скоростью 80 км/ч. Какое расстояние она проехала?', 'Что такое стол?'] as $t) $o['board'][] = $r->think('s1', $t, ['now' => '12:00'])['board'] ?? null;
      $o['kinds'] = array_column($m->rows("SELECT DISTINCT kind FROM rita_board WHERE session = 's1' ORDER BY kind"), 'kind');
      $o['turns'] = (int)$m->value("SELECT COUNT(DISTINCT turn) FROM rita_board WHERE session = 's1'");
      $o['idle'] = $r->think('s1', '', ['event' => 'idle', 'now' => '12:05'])['reflection'] ?? null;
      $o['micro'] = $r->think('s1', 'Посмотри под микроскопом', ['now' => '12:06'])['reply'];
      $o['scale'] = $r->scaleOf('s1');
      $S = $r->scale();
      $S->put('obj:water', 'has_part', 'obj:hydrogen', 'atom', '2', 'given', 'test'); $S->put('obj:water', 'has_part', 'obj:oxygen', null, '1', 'given', 'test');
      $o['human'] = $S->view('obj:water', 'human'); $o['atom'] = $S->view('obj:water', 'atom');
      $o['sun'] = $S->of('obj:sun')[0];
      $w = new RitaWord($m); $o['verify'] = $w->verifyIndex();
      echo json_encode($o, JSON_UNESCAPED_UNICODE);
    `;
    const o = JSON.parse(execFileSync('php', ['-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8', maxBuffer: 1 << 24 }));
    assert.ok(o.board.every((b) => b && b.hits > 0), 'модули читают разобранное из листа: ' + JSON.stringify(o.board));
    for (const k of ['block:answer', 'block:intent', 'block:solve', 'sit']) assert.ok(o.kinds.includes(k), `в базе есть ${k}: ${o.kinds}`);
    assert.equal(o.turns, 3, 'все реплики остаются в базе');
    assert.equal(o.idle.map.who.name, 'Сергей');
    assert.ok(Object.values(o.idle.map.needs.tasks).some((n) => n >= 1), JSON.stringify(o.idle.map.needs));
    assert.ok(o.idle.map.expect.some((e) => e.status === 'hypothesis'));
    assert.match(o.micro, /микроскоп/);
    assert.equal(o.scale, 'micro');
    assert.ok(!o.human.here.some((x) => x.obj === 'obj:hydrogen'), 'в мире человека состав воды скрыт');
    assert.ok(o.human.hidden.some((h) => h.scale === 'atom' && h.facts === 2), 'и назван: в слое атомов два факта');
    assert.ok(o.atom.here.some((x) => x.obj === 'obj:hydrogen' && x.qty === '2'));
    assert.equal(o.sun, 'cosmic', 'слой наследуется от рода: Солнце — звезда');
    assert.ok(o.verify.ok, 'копия словаря в PHP сходится с базой: ' + JSON.stringify(o.verify));
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('исследование состава: что содержит водород, где составы метана и этанола расходятся и встречаются', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-compose-'));
  try {
    const run = (a) => JSON.parse(execFileSync('php', ['Rita/tools/compose.php', a, '--json', `--db=${path.join(dir, 'brain.sqlite')}`],
      { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') } }));
    const has = run('--has=водород');
    const all = has.groups.flatMap((g) => g.items.map((i) => i.id));
    assert.ok(all.includes('obj:methane') && all.includes('obj:ethanol'), JSON.stringify(all));
    const cmp = run('--compare=метан,этанол');
    assert.ok(cmp.common.some((x) => x.id === 'obj:carbon') && cmp.common.some((x) => x.id === 'obj:hydrogen'));
    assert.ok(cmp.only_b.some((x) => x.id === 'obj:oxygen'), 'кислород — только у этанола');
    assert.equal(cmp.diverge_depth, 1);
    const sim = run('--similar=сталь');
    assert.ok(sim.every((x) => x.name !== 'сталь'), 'варианты того же понятия — не «похожие»');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('задача того же вида: Рита составляет её по конструкции решённой, согласует слова, проверяет ответ человека', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-quiz-'));
  try {
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $r = new RitaThink($m, null); $o = [];
      $o[] = $r->think('qz', 'Дай ещё задачу', ['now' => '12:00'])['reply'];
      $o[] = $r->think('qz', 'Машина ехала 2 часа со скоростью 80 км/ч. Какое расстояние она проехала?', ['now' => '12:00'])['reply'];
      $o[] = $r->think('qz', 'Дай ещё такую задачу', ['now' => '12:00'])['reply'];
      $e = json_decode((string)$m->value("SELECT body FROM rita_wm WHERE session = 'qz' AND id = 'quiz'"), true);
      $o[] = $r->think('qz', '1', ['now' => '12:00'])['reply'];
      $o[] = $r->think('qz', 'Придумай похожую задачу', ['now' => '12:00'])['reply'];
      $e2 = json_decode((string)$m->value("SELECT body FROM rita_wm WHERE session = 'qz' AND id = 'quiz'"), true);
      $o[] = $r->think('qz', (string)$e2['value'], ['now' => '12:00'])['reply'];
      echo json_encode($o, JSON_UNESCAPED_UNICODE);
    `;
    const o = JSON.parse(execFileSync('php', ['-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8', maxBuffer: 1 << 24 }));
    assert.match(o[0], /^Сначала дай мне задачу/);
    assert.match(o[2], /^Задача того же вида: Машина ехала \d+ час(а|ов)? со скоростью \d+ км\/ч\. Какое расстояние она проехала\? Реши сам/);
    assert.doesNotMatch(o[2], /\b[5-9] часа\b|\b2 часов\b/, 'существительное согласовано с новым числом');
    assert.match(o[3], /^Неверно\. Правильно:/);
    assert.notEqual(o[4], o[2], 'следующая задача — с другими условиями');
    assert.match(o[5], /^Верно!/);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('связность текста: причина, следствие к главной мысли, условие и противопоставление; правила восприятия связывают слова', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-discourse-'));
  try {
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $c = RitaComprehend::make($m, new RitaWord($m));
      $o = [];
      foreach (['Небо голубое, потому что свет рассеивается в воздухе. Поэтому днём оно светлое.', 'Если идёт дождь, то появляются лужи, но летом они быстро высыхают.'] as $t) {
        $d = $c->discourse($t); $o[] = array_map(fn($l) => [$l['rel'], $d['parts'][$l['from']], $d['parts'][$l['to']]], $d['links']);
      }
      $x = $c->construct('Мой кот Барсик любит спать на тёплом подоконнике.');
      $o[] = $x['coverage'];
      echo json_encode($o, JSON_UNESCAPED_UNICODE);
    `;
    const [a, b, cov] = JSON.parse(execFileSync('php', ['-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8', maxBuffer: 1 << 24 }));
    assert.deepEqual(a.map((l) => [l[0], l[2]]), [['cause', 'Небо голубое'], ['effect', 'Небо голубое']]);
    assert.ok(b.some((l) => l[0] === 'condition' && l[1] === 'Если идёт дождь' && l[2] === 'то появляются лужи'));
    assert.ok(b.some((l) => l[0] === 'contrast'));
    assert.equal(cov.loose.length, 0, 'все слова связаны: ' + JSON.stringify(cov));
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('причины из разговора: объяснение человека запоминается, «почему» отвечается его же причиной; листы реплик не затираются', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-cause-'));
  try {
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $r = new RitaThink($m, null); $o = [];
      foreach (['Трава мокрая, потому что ночью шёл дождь.', 'Дорога скользкая, потому что выпал снег. Поэтому машины едут медленно.', 'Почему трава мокрая?', 'Почему машины едут медленно?', 'Почему дорога скользкая?'] as $t) $o[] = $r->think('cz', $t, ['now' => '12:00'])['reply'];
      $o[] = (int)$m->value("SELECT COUNT(DISTINCT turn) FROM rita_board WHERE session = 'cz'");
      echo json_encode($o, JSON_UNESCAPED_UNICODE);
    `;
    const o = JSON.parse(execFileSync('php', ['-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8', maxBuffer: 1 << 24 }));
    assert.equal(o[0], 'Запомнила: трава мокрая, потому что ночью шёл дождь.');
    assert.match(o[2], /^Потому что ночью шёл дождь/);
    assert.match(o[3], /^Потому что дорога скользкая/, 'следствие связано с главной мыслью');
    assert.match(o[4], /^Потому что выпал снег/);
    assert.equal(o[5], 5, 'каждая реплика — свой лист');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('согласие на память: предупреждение и выбор уровня при первом контакте; средний — без текстов; ничего; «забудь всё обо мне»', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-consent-'));
  try {
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $r = new RitaThink($m, null); $o = [];
      $t = fn($s, $x) => $r->think($s, $x, ['now' => '12:00', 'onboard' => true])['reply'];
      $o['first'] = $t('c1', 'Привет! Меня зовут Олег.');
      $o['set'] = $t('c1', '2'); $t('c1', 'Сколько будет 2 плюс 3?'); $o['know'] = $t('c1', 'Что ты обо мне знаешь?');
      $o['c1_texts'] = (int)$m->value("SELECT COUNT(*) FROM rita_board WHERE session = 'c1' AND (text <> '' OR kind = 'sit')");
      $o['quiz_digit'] = $r->think('c4', '1', ['now' => '12:00'])['query'];
      $t('c2', 'Привет'); $o['none'] = $t('c2', 'ничего'); $t('c2', 'Меня зовут Ира.');
      $o['c2_rows'] = (int)$m->value("SELECT COUNT(*) FROM rita_board WHERE session = 'c2'") + (int)$m->value("SELECT COUNT(*) FROM rita_personal WHERE person = 'person:c2'");
      $t('c3', 'Меня зовут Петя'); $t('c3', 'полный'); $t('c3', 'Сколько будет 7 умножить на 8?');
      $o['before'] = (int)$m->value("SELECT COUNT(*) FROM rita_board WHERE session = 'c3'");
      $o['forgot'] = $t('c3', 'забудь всё обо мне');
      $o['c3_rows'] = (int)$m->value("SELECT COUNT(*) FROM rita_board WHERE session = 'c3'") + (int)$m->value("SELECT COUNT(*) FROM rita_personal WHERE person = 'person:c3'");
      echo json_encode($o, JSON_UNESCAPED_UNICODE);
    `;
    const o = JSON.parse(execFileSync('php', ['-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8', maxBuffer: 1 << 24 }));
    assert.match(o.first, /Очень приятно, Олег!\n\nЯ запоминаю наш разговор.*1 — всё.*4 — ничего/s);
    assert.match(o.set, /интересы, цели, задачи/);
    assert.match(o.know, /тебя зовут Олег/);
    assert.equal(o.c1_texts, 0, 'средний уровень — без текстов и разбора слов');
    assert.notEqual(o.quiz_digit, 'memory_set', 'цифра без вопроса о памяти — не выбор уровня');
    assert.match(o.none, /ничего о тебе не запоминаю/);
    assert.equal(o.c2_rows, 0);
    assert.ok(o.before > 0);
    assert.match(o.forgot, /^Стёрла всё/);
    assert.equal(o.c3_rows, 0);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
