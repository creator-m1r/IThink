import test from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('speech plan ranks claims for an engineer and a schoolchild', { skip: !hasPhp && 'no php sqlite', timeout: 300000 }, () => {
  const code = String.raw`
    require 'Rita/brain/infra/RitaMemory.php';
    require 'Rita/brain/language/speech/RitaSpeechPlan.php';
    $m = RitaMemory::open(':memory:');
    $m->deploy(null, getenv('RITA_MEMORY_DIR'));
    $main = [
      ['kind' => 'fact', 'status' => 'known', 'roles' => ['theme' => 'obj:pump'], 'values' => ['text' => 'fact'], 'proof' => ['a']],
      ['kind' => 'measure', 'status' => 'known', 'roles' => ['theme' => 'obj:pump'], 'values' => ['text' => 'measure'], 'proof' => ['a', 'b']],
      ['kind' => 'essence', 'status' => 'hypothesis', 'roles' => ['theme' => 'obj:pump'], 'values' => ['text' => 'hypothesis'], 'proof' => []],
    ];
    $withDescribe = $main;
    $withDescribe[] = ['kind' => 'describe', 'status' => 'known', 'roles' => ['theme' => 'obj:pump'], 'values' => ['text' => 'discard'], 'proof' => []];
    $p = new RitaSpeechPlan($m);
    echo json_encode([
      'e' => $p->plan($main, 'engineer', 'normal'),
      'd' => $p->plan($withDescribe, 'engineer', 'normal', 'describe'),
      's' => $p->plan($main, 'schoolchild', 'two_sentences'),
      'sm' => $p->plan($main, 'schoolchild', 'normal'),
    ], JSON_UNESCAPED_UNICODE);
  `;
  const r = spawnSync('php', ['-d', 'memory_limit=1G', '-r', code], { encoding: 'utf8', cwd: process.cwd(), env: { ...process.env, RITA_AUTOSYNC: 'off' } });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  const out = JSON.parse(r.stdout.slice(r.stdout.indexOf('{')));
  assert.deepEqual(out.e.map((x) => x.kind), ['measure', 'fact', 'essence']);
  assert.equal(out.e[0]._speech_audience, 'engineer');
  assert.equal(out.e.find((x) => x.kind === 'essence')._speech_marker, 'hypothesis');
  assert.deepEqual(out.d.map((x) => x.kind), ['fact', 'measure', 'essence'], 'вопрос «расскажи о X» ведёт факт, затем меру');
  assert.equal(out.d.some((x) => x.kind === 'describe'), false, 'вид describe выключен для адресата');
  assert.deepEqual(out.s.map((x) => x.kind), ['measure', 'fact']);
  assert.deepEqual(out.sm.map((x) => x.kind), ['measure', 'fact', 'essence']);
  assert.equal(out.sm.find((x) => x.kind === 'essence')._speech_marker, 'hypothesis', 'догадка выходит с маркером и для школьника');
});

test('speech plan owns volume limits and removes repeated entity names', { skip: !hasPhp && 'no php sqlite', timeout: 300000 }, () => {
  const code = String.raw`
    require 'Rita/brain/infra/RitaMemory.php';
    require 'Rita/brain/language/speech/RitaSpeechPlan.php';
    $m = RitaMemory::open(':memory:');
    $m->deploy(null, getenv('RITA_MEMORY_DIR'));
    $p = new RitaSpeechPlan($m);
    $claims = [
      ['kind' => 'fact', 'status' => 'known', 'roles' => ['theme' => 'obj:pump'], 'values' => ['text' => 'a']],
      ['kind' => 'measure', 'status' => 'known', 'roles' => ['theme' => 'obj:pump'], 'values' => ['text' => 'b']],
      ['kind' => 'essence', 'status' => 'known', 'roles' => ['theme' => 'obj:pump'], 'values' => ['text' => 'c']],
    ];
    echo json_encode([
      'volume' => $p->volume('two_sentences'),
      'planned' => count($p->plan($claims, 'general', 'two_sentences')),
      'smooth' => $p->smooth('Насос — это машина. Насос — машина, которая подаёт воду.'),
    ], JSON_UNESCAPED_UNICODE);
  `;
  const r = spawnSync('php', ['-d', 'memory_limit=1G', '-r', code], { encoding: 'utf8', cwd: process.cwd(), env: { ...process.env, RITA_AUTOSYNC: 'off' } });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  const out = JSON.parse(r.stdout.slice(r.stdout.indexOf('{')));
  assert.deepEqual(out.volume, { max_claims: 2, max_sentences: 2, max_chars: 240 });
  assert.equal(out.planned, 2);
  assert.equal(out.smooth, 'Насос — это машина, которая подаёт воду.');
});

test('speech plan names entities without repeats and fits the volume of the answer form', { skip: !hasPhp && 'no php sqlite', timeout: 300000 }, () => {
  const code = String.raw`
    require 'Rita/brain/infra/RitaMemory.php';
    require 'Rita/brain/language/speech/RitaSpeechPlan.php';
    require 'Rita/brain/language/speech/RitaDiscourse.php';
    $m = RitaMemory::open(':memory:');
    $m->deploy(null, getenv('RITA_MEMORY_DIR'));
    $p = new RitaSpeechPlan($m);
    echo json_encode([
      'pronoun' => $p->smooth('Насос качает воду. Насос шумит.'),
      'changed' => $p->smooth('Насос качает воду. Кран открыт.'),
      'two' => $p->smooth('Первое предложение. Второе предложение. Третье предложение.', 'two_sentences'),
      'one' => $p->fit('Да, это так. Подробнее не скажу.', 'one_word'),
      'normal' => $p->fit('Первое. Второе. Третье.', 'normal'),
      'multi' => $p->fit("Первое.\nВторое.", 'normal'),
      'chars' => $p->fit(str_repeat('слово ', 20), 'one_word'),
      'legacy' => method_exists('RitaDiscourse', 'smooth'),
    ], JSON_UNESCAPED_UNICODE);
  `;
  const r = spawnSync('php', ['-d', 'memory_limit=1G', '-r', code], { encoding: 'utf8', cwd: process.cwd(), env: { ...process.env, RITA_AUTOSYNC: 'off' } });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  const out = JSON.parse(r.stdout.slice(r.stdout.indexOf('{')));
  assert.equal(out.pronoun, 'Насос качает воду. Он шумит.', 'повтор подлежащего — местоимение того же рода');
  assert.equal(out.changed, 'Насос качает воду. Кран открыт.', 'разное подлежащее не заменяется');
  assert.equal(out.two, 'Первое предложение. Второе предложение.', 'форма «в двух предложениях» держит два');
  assert.equal(out.one, 'Да, это так.', 'форма «одним словом» держит одно предложение');
  assert.equal(out.normal, 'Первое. Второе. Третье.', 'обычная форма объём не режет');
  assert.equal(out.multi, 'Первое.\nВторое.', 'обычная форма не трогает многострочный ответ');
  assert.ok(out.chars.length <= 90 && !out.chars.endsWith(' '), 'предел знаков режет по границе слова');
  assert.equal(out.legacy, false, 'RitaDiscourse::smooth убран, сглаживание ведёт план речи');
});

test('speech plan reads the addressee and the answer form from the request', { skip: !hasPhp && 'no php sqlite', timeout: 300000 }, () => {
  const code = String.raw`
    require 'Rita/brain/infra/RitaMemory.php';
    require 'Rita/brain/language/speech/RitaSpeechPlan.php';
    $m = RitaMemory::open(':memory:');
    $m->deploy(null, getenv('RITA_MEMORY_DIR'));
    $p = new RitaSpeechPlan($m);
    echo json_encode([
      'eng' => $p->voice('Объясни с расчётом, как работает насос'),
      'kid' => $p->voice('Объясни просто про насос'),
      'def' => $p->voice('Расскажи про насос'),
      'two' => $p->voice('Скажи про насос в двух предложениях'),
      'one' => $p->voice('Назови это одним словом'),
    ], JSON_UNESCAPED_UNICODE);
  `;
  const r = spawnSync('php', ['-d', 'memory_limit=1G', '-r', code], { encoding: 'utf8', cwd: process.cwd(), env: { ...process.env, RITA_AUTOSYNC: 'off' } });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  const out = JSON.parse(r.stdout.slice(r.stdout.indexOf('{')));
  assert.deepEqual(out.eng, { audience: 'engineer', form: 'normal' });
  assert.deepEqual(out.kid, { audience: 'schoolchild', form: 'normal' });
  assert.deepEqual(out.def, { audience: 'general', form: 'normal' });
  assert.deepEqual(out.two, { audience: 'general', form: 'two_sentences' });
  assert.deepEqual(out.one, { audience: 'general', form: 'one_word' });
});

test('reverse verify reads the answer back and restores a lost unit or number from the plan', { skip: !hasPhp && 'no php sqlite', timeout: 300000 }, () => {
  const code = String.raw`
    require 'Rita/brain/infra/RitaMemory.php';
    require 'Rita/brain/language/speech/RitaReverseVerify.php';
    $m = RitaMemory::open(':memory:');
    $m->deploy(null, getenv('RITA_MEMORY_DIR'));
    $v = new RitaReverseVerify($m);
    $plan = [
      ['kind' => 'measure', 'status' => 'known', 'roles' => ['theme' => 'obj:water'], 'text' => 'Вода кипит при 100 °C.'],
      ['kind' => 'guess', 'status' => 'hypothesis', 'roles' => ['theme' => 'obj:water'], 'text' => 'Наверное, глубина 3 м.', '_speech_marker' => 'hypothesis'],
    ];
    $clean = $v->verify('Вода кипит при 100 °C. Наверное, глубина 3 м.', $plan);
    $lostUnit = $v->verify('Вода кипит при 100. Глубина 3 м.', $plan);
    $extra = $v->verify('Вода кипит при 100 °C и 40 °C.', $plan);
    echo json_encode([
      'clean_ok' => $clean['ok'], 'clean_reply' => $clean['reply'], 'clean_defects' => array_column($clean['defects'], 'kind'),
      'lost_kinds' => array_column($lostUnit['defects'], 'kind'), 'lost_unit_restored' => str_contains($lostUnit['reply'], '100 °C'),
      'extra_kinds' => array_column($extra['defects'], 'kind'),
      'parse' => $v->parse('Усилие 100 Н при 15 °C.'),
    ], JSON_UNESCAPED_UNICODE);
  `;
  const r = spawnSync('php', ['-d', 'memory_limit=1G', '-r', code], { encoding: 'utf8', cwd: process.cwd(), env: { ...process.env, RITA_AUTOSYNC: 'off' } });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  const out = JSON.parse(r.stdout.slice(r.stdout.indexOf('{')));
  assert.equal(out.clean_ok, true, 'целый ответ проходит без дефектов');
  assert.equal(out.clean_reply, 'Вода кипит при 100 °C. Наверное, глубина 3 м.', 'целый ответ не меняется');
  assert.deepEqual(out.clean_defects, []);
  assert.ok(out.lost_kinds.includes('unit_lost'), 'потерянная единица (°C) — дефект unit_lost');
  assert.ok(out.lost_kinds.includes('marker_lost'), 'снятый маркер догадки — дефект marker_lost');
  assert.equal(out.lost_unit_restored, true, 'испорченный ответ заменён прямым слотом плана с единицей');
  assert.deepEqual(out.extra_kinds, ['number_extra'], 'выдуманное число 40 — дефект number_extra');
  assert.ok(out.parse.numbers.includes('100') && out.parse.numbers.includes('15'), 'разбор читает числа ответа');
  assert.ok(out.parse.units.includes('°c') && out.parse.units.includes('н'), 'разбор читает единицы ответа');
});

test('reverse verify puts the assumption marker back and catches a swapped subject', { skip: !hasPhp && 'no php sqlite', timeout: 300000 }, () => {
  const code = String.raw`
    require 'Rita/brain/infra/RitaMemory.php';
    require 'Rita/brain/language/speech/RitaReverseVerify.php';
    $m = RitaMemory::open(':memory:');
    $m->deploy(null, getenv('RITA_MEMORY_DIR'));
    $v = new RitaReverseVerify($m);
    $plan = [
      ['kind' => 'guess', 'status' => 'hypothesis', 'roles' => ['theme' => 'obj:water'], 'text' => 'Наверное, глубина 3 м.', '_speech_marker' => 'hypothesis'],
      ['kind' => 'measure', 'status' => 'known', 'roles' => ['theme' => 'obj:water'], 'text' => 'Вода кипит при 100 °C.'],
    ];
    $noMarker = $v->verify('Глубина 3 м. Вода кипит при 100 °C.', $plan);
    $swap = $v->verify('Чайник кипит при 100 °C.', [['kind' => 'measure', 'status' => 'known', 'roles' => ['theme' => 'obj:water'], 'text' => 'Вода кипит при 100 °C.']]);
    $kept = $v->verify('Вода кипит при 100 °C.', [['kind' => 'measure', 'status' => 'known', 'roles' => ['theme' => 'obj:water'], 'text' => 'Вода кипит при 100 °C.']]);
    echo json_encode([
      'nomarker_kinds' => array_column($noMarker['defects'], 'kind'),
      'marker_restored' => str_contains($noMarker['reply'], 'Наверное'),
      'swap_kinds' => array_column($swap['defects'], 'kind'),
      'kept_ok' => $kept['ok'],
    ], JSON_UNESCAPED_UNICODE);
  `;
  const r = spawnSync('php', ['-d', 'memory_limit=1G', '-r', code], { encoding: 'utf8', cwd: process.cwd(), env: { ...process.env, RITA_AUTOSYNC: 'off' } });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  const out = JSON.parse(r.stdout.slice(r.stdout.indexOf('{')));
  assert.ok(out.nomarker_kinds.includes('marker_lost'), 'догадка без слова-маркера — дефект marker_lost');
  assert.equal(out.marker_restored, true, 'маркер догадки возвращён прямым слотом плана');
  assert.ok(out.swap_kinds.includes('subject_swap'), 'подмена подлежащего (вода → чайник) — дефект subject_swap');
  assert.equal(out.kept_ok, true, 'верное подлежащее не считается подменой');
});
