// Система времени Риты (RitaTime, RitaEventSystems, Rita/docs/77-TIME.md, D-376r): запись «когда» → промежуток лет
// по формам-данным, порядок двух понятий по датам и по цепочке причин, системы событий через коннекторы (event,
// history, file, cmd) только по потребности и без записи в базу (П-246), нарушение контракта time.events — система
// не подключается, проверка «следствие раньше причины». Понятия и события — свои, на своей SQLite.
// Запуск: node --test Rita/tests/rita-time.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, rmSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('система времени: формы, порядок, коннекторы по потребности, проверка причин', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 600000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-time-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    const good = path.join(dir, 'good.json'); const bad = path.join(dir, 'bad.json');
    writeFileSync(good, JSON.stringify({ events: [
      { id: 't:disc_a', when: '1831', concept: 'obj:t_dynamo', domains: ['dom:tt.phys'], note: 'note a' },
      { id: 't:disc_b', when: 'около 1880 года', concept: 'obj:t_bulb', causes: ['t:disc_a'] },
    ] }));
    writeFileSync(bad, JSON.stringify({ events: [{ id: 't:x' }] }));
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $m->exec('DELETE FROM rita_event_system');
      $sys = fn($id, $n, $conn, $arg, $mode, $need, $on = 1) => $m->exec('INSERT INTO rita_event_system (id, n, title_ru, connector, arg, mode, need, enabled, about_ru) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)', [$id, $n, $id, $conn, $arg, $mode, $need, $on, 'test']);
      $sys('es:t_world', 1, 'event', 'test:%', 'always', '');
      $sys('es:t_hist', 2, 'history', 'dom:tt.%', 'demand', 'origin');
      $sys('es:t_file', 3, 'file', $argv[3], 'demand', 'chronology');
      $sys('es:t_bad', 4, 'file', $argv[4], 'demand', 'chronology');
      $sys('es:t_cmd', 5, 'cmd', 'php Rita/tools/time.php --emit-sample', 'demand', 'chronology', 0);
      $ev = fn($id, $subj) => $m->exec("REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES (?, ?, 'sg', 'появляться', '', 0, NULL, 'test:t')", [$id, $subj]);
      $ev('ev:t_ore', 'obj:t_ore'); $ev('ev:t_metal', 'obj:t_metal'); $ev('ev:t_tool', 'obj:t_tool'); $ev('ev:t_late', 'obj:t_late');
      $m->exec("REPLACE INTO rita_causal (cause, effect, n, source) VALUES ('ev:t_ore', 'ev:t_metal', 1, 'test:t'), ('ev:t_metal', 'ev:t_tool', 2, 'test:t'), ('ev:t_late', 'ev:t_ore', 3, 'test:t')");
      $m->exec("REPLACE INTO rita_time (id, when_ru, from_y, to_y, concept, source) VALUES ('ev:t_ore', 'около XXVI века до н. э.', NULL, NULL, NULL, 'test'), ('ev:t_late', '1950-е годы', NULL, NULL, NULL, 'test')");
      $m->exec("REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES ('dom:tt.phys', 1, NULL, 'V век до н. э.', 'step', NULL, 'test')");
      $t = new RitaTime($m);
      $forms = [];
      foreach (['около XXVI века до н. э.', '1950-е годы', 'около 30 000 лет назад', 'с 2001 года', 'конец XII века', '11 марта 2020 года', 'XI–XII века', '1957–1958', 'древнейшие времена'] as $w) $forms[$w] = $t->parse($w);
      $out = ['forms' => $forms, 'always' => $t->need('none')];
      $out['before_need'] = $t->of('obj:t_dynamo');
      $out['origin'] = $t->need('origin'); $out['chrono'] = $t->need('chronology');
      $out['failed'] = $t->systems()->failed;
      $out['dynamo_bulb'] = $t->compare('obj:t_dynamo', 'obj:t_bulb');
      $out['metal_tool'] = $t->compare('obj:t_metal', 'obj:t_tool');
      $out['tool_metal'] = $t->compare('obj:t_tool', 'obj:t_metal');
      $out['ore_dynamo'] = $t->compare('obj:t_ore', 'obj:t_dynamo');
      $out['nothing'] = $t->compare('obj:t_metal', 'obj:t_bulb');
      $out['check'] = $t->check();
      $out['cmd_off'] = $t->systems()->attached();
      $out['cmd'] = $t->systems()->attach('es:t_cmd') ? $t->systems()->eventsOf('es:t_cmd') : null;
      $out['written'] = (int)$m->value("SELECT COUNT(*) FROM rita_history WHERE source <> 'test' AND domain LIKE 'dom:tt.%'") + (int)$m->value("SELECT COUNT(*) FROM rita_time WHERE id LIKE 't:%'");
      $out['proof'] = [$t->proof($t->of('obj:t_dynamo')), $t->proof($t->of('ev:t_ore'))];
      echo json_encode($out, JSON_UNESCAPED_UNICODE);`;
    const out = JSON.parse(execFileSync('php', ['-d', 'memory_limit=2G', '-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory'), good, bad], { encoding: 'utf8', maxBuffer: 1 << 26, env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_TIME_NOW: '2026' } }));
    const f = out.forms;
    // Формы-данные: век до н. э. с «около» — шире на погрешность; десятилетие; «лет назад» от 1950; «с … года» — до сегодня.
    assert.deepEqual([f['около XXVI века до н. э.'].from, f['около XXVI века до н. э.'].to, f['около XXVI века до н. э.'].about], [-2625, -2476, true]);
    assert.deepEqual([f['1950-е годы'].from, f['1950-е годы'].to], [1950, 1959]);
    assert.deepEqual([f['около 30 000 лет назад'].from, f['около 30 000 лет назад'].to], [-31050, -25050]);
    assert.deepEqual([f['с 2001 года'].from, f['с 2001 года'].to], [2001, 2026]);
    assert.deepEqual([f['конец XII века'].from, f['конец XII века'].to], [1168, 1200]);
    assert.deepEqual([f['11 марта 2020 года'].from, f['XI–XII века'].from, f['XI–XII века'].to, f['1957–1958'].to], [2020, 1001, 1200, 1958]);
    assert.equal(f['древнейшие времена'], null, 'неизвестная форма — не выдумывать год');
    // Системы по потребности: всегда — только always; файл-коннектор до потребности не виден.
    assert.deepEqual(out.always, ['es:t_world']);
    assert.equal(out.before_need, null);
    assert.deepEqual(out.origin, ['es:t_world', 'es:t_hist']);
    assert.deepEqual(out.chrono, ['es:t_world', 'es:t_file']);
    assert.match(out.failed['es:t_bad'], /time\.events/, 'нарушение контракта — система не подключается');
    // Порядок по датам, по цепочке причин в обе стороны; начало области датирует её понятие только без своих событий.
    assert.deepEqual([out.dynamo_bulb.order, out.dynamo_bulb.by], ['before', 'dates']);
    assert.deepEqual([out.metal_tool.order, out.metal_tool.by, out.metal_tool.chain], ['before', 'causal', ['ev:t_metal', 'ev:t_tool']]);
    assert.deepEqual([out.tool_metal.order, out.tool_metal.by], ['after', 'causal']);
    assert.deepEqual([out.ore_dynamo.order, out.ore_dynamo.by], ['before', 'dates']);
    assert.deepEqual([out.nothing.order, out.nothing.by], ['unknown', 'none']);
    // Проверка: «следствие раньше причины» (1950-е → XXVI век до н. э.) найдено; неразобранных записей нет.
    assert.deepEqual(out.check.violations.map((v) => `${v.cause}>${v.effect}`), ['ev:t_late>ev:t_ore']);
    assert.deepEqual(out.check.unparsed, []);
    // Выключенный коннектор-команда не подключается сам; явно — по контракту.
    assert.ok(!out.cmd_off.includes('es:t_cmd'));
    assert.equal(out.cmd[0].id, 'ext:sample_1');
    // В постоянную память ничего не записано (П-246); адреса доказательств — для следа.
    assert.equal(out.written, 0);
    assert.deepEqual(out.proof, ['connector:es:t_file#t:disc_a', 'rita_time:ev:t_ore']);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('поиск события по словам вопроса: все имена, уточнение вида, прямой параметр, одно понятие, коннекторы measure и essence', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 600000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-time-find-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $m->exec('DELETE FROM rita_event_system');
      $sys = fn($id, $n, $conn, $arg) => $m->exec("INSERT INTO rita_event_system (id, n, title_ru, connector, arg, mode, need, enabled, about_ru) VALUES (?, ?, ?, ?, ?, 'always', '', 1, 'test')", [$id, $n, $id, $conn, $arg]);
      $sys('es:t_hist', 1, 'history', 'dom:tt.%');
      $sys('es:t_meas', 2, 'measure', 'unit=год;title=год %');
      $sys('es:t_fact', 3, 'essence', 'kind=fact;when=(?:в|около)\\\\s+((?:около\\\\s+)?\\\\d{1,4}\\\\s+(?:год|года|году)(?:\\\\s+до\\\\s+н\\\\.\\\\s*э\\\\.)?)');
      $h = fn($n, $when, $note, $c = null) => $m->exec("REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES ('dom:tt.x', ?, NULL, ?, ?, ?, 'test')", [$n, $when, $note, $c]);
      $h(1, '1924', 'В 1924 году в Шамони прошли первые зимние Олимпийские игры.');
      $h(2, '1896', 'В 1896 году в Афинах прошли первые Олимпийские игры современности.');
      $h(3, '1856', 'В 1856 году Анри Дарси установил закон фильтрации воды.', 'obj:t_filter');
      $m->exec("REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES ('obj:t_games', 'first_year', 'год первых Олимпийских игр', -776, 1, 'год', 'традиционная дата', 'kb', 'test')");
      $m->exec("REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES ('obj:t_planet', 1, 'fact', 'fact', '', 'Тестовая планета была открыта в 1846 году по расчётам.', 'test')");
      $w = new RitaWord($m);
      $an = fn(string $t) => array_map(fn($a) => ['lemma' => (string)$a['lemma'], 'pos' => (string)$a['pos']], $w->analyze($t));
      $k = fn(string $raw) => ['raw' => $raw, 'lemmas' => array_values(array_unique(array_column($w->analyze($raw), 'lemma')))];
      $t = new RitaTime($m); $t->need('chronology');
      $id = fn($r) => $r === null ? null : $r['event']['id'];
      $out = [
        'games' => $id($t->find([$k('первые'), $k('олимпийские'), $k('игры')], [$k('прошли')], $an)),
        'winter' => $id($t->find([$k('первые'), $k('зимние'), $k('олимпийские'), $k('игры')], [], $an)),
        'water_about' => $id($t->find([$k('вода')], [$k('закипает')], $an, 'obj:t_water')),
        'water_free' => $id($t->find([$k('воды'), $k('фильтрации')], [], $an)),
        'planet' => $id($t->find([$k('планета')], [$k('открыли')], $an, 'obj:t_planet')),
        'none' => $id($t->find([$k('лапша')], [], $an)),
        'say' => [$t->say(1637), $t->say(-776)],
        'proof' => [$t->proof($t->of('meas:obj:t_games#first_year')), $t->proof($t->of('ess:obj:t_planet#1'))],
      ];
      echo json_encode($out, JSON_UNESCAPED_UNICODE);`;
    const out = JSON.parse(execFileSync('php', ['-d', 'memory_limit=2G', '-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8', maxBuffer: 1 << 26, env: { ...process.env, RITA_AUTOSYNC: 'off' } }));
    // Прямой параметр «год первых Олимпийских игр» важнее рассказа; «зимние» в тексте — уточнение вида, а не ответ.
    assert.equal(out.games, 'meas:obj:t_games#first_year');
    assert.equal(out.winter, 'hist:dom:tt.x#1', 'вопрос о зимних играх — шаг о зимних играх');
    // Вопрос об одном понятии: событие о другом понятии (фильтрация) не подходит; без «об одном» — находится.
    assert.equal(out.water_about, null);
    assert.equal(out.water_free, 'hist:dom:tt.x#3');
    // Факт сути с датой — событие (коннектор essence); незнакомое слово — честно ничего.
    assert.equal(out.planet, 'ess:obj:t_planet#1');
    assert.equal(out.none, null);
    assert.deepEqual(out.say, ['1637 год', '776 год до н. э.']);
    assert.deepEqual(out.proof, ['rita_measure:obj:t_games|first_year', 'rita_essence:obj:t_planet#1']);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('параметр по словам вопроса: все имена в названии, у любого понятия; уточнение вида, равные значения', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 600000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-param-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $p = fn($c, $param, $title, $num, $den = 1) => $m->exec("REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES (?, ?, ?, ?, ?, 'шт.', '', 'kb', 'test')", [$c, $param, $title, $num, $den]);
      $p('obj:t_genre', 'sonnet_lines', 'число строк в тестовом сонете', 14);
      $p('obj:t_court', 'len', 'длина тестовой баскетбольной площадки', 28);
      $p('obj:t_court', 'len_mini', 'длина тестовой мини баскетбольной площадки', 15);
      $p('obj:t_a', 'x', 'число тестовых зубцов шестерни', 20);
      $p('obj:t_b', 'x', 'число тестовых зубцов шестерни', 30);
      $w = new RitaWord($m);
      $wm = new RitaWordMatch(fn(string $t) => array_map(fn($a) => ['lemma' => (string)$a['lemma'], 'pos' => (string)$a['pos']], $w->analyze($t)));
      $k = fn(string $raw) => ['raw' => $raw, 'lemmas' => array_values(array_unique(array_column($w->analyze($raw), 'lemma')))];
      $f = new RitaMeasure($m, $w, new RitaTrace());
      $get = fn($r) => $r === null ? null : [$r['row']['concept'] . '|' . $r['row']['param'], $r['tie']];
      echo json_encode([
        'sonnet' => $get($f->byWords([$k('строк'), $k('тестовом'), $k('сонете')], [], $wm)),
        'court' => $get($f->byWords([$k('длина'), $k('тестовой'), $k('баскетбольной'), $k('площадки')], [], $wm)),
        'gear' => $get($f->byWords([$k('тестовых'), $k('зубцов'), $k('шестерни')], [], $wm)),
        'none' => $get($f->byWords([$k('тестовых'), $k('лапша')], [], $wm)),
      ], JSON_UNESCAPED_UNICODE);`;
    const out = JSON.parse(execFileSync('php', ['-d', 'memory_limit=2G', '-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8', maxBuffer: 1 << 26, env: { ...process.env, RITA_AUTOSYNC: 'off' } }));
    // Владелец параметра — другое понятие («жанр»), но название называет всё спрошенное.
    assert.deepEqual(out.sonnet, ['obj:t_genre|sonnet_lines', 0]);
    // «мини» — уточнение вида: ответ — площадка без уточнения.
    assert.deepEqual(out.court, ['obj:t_court|len', 0]);
    // Два одинаково подходящих названия с разными значениями — не ответ (вызывающий отказывается при tie > 0).
    assert.equal(out.gear[1], 1);
    assert.equal(out.none, null);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
