// Сверка найденного (Rita/ai-engineer/37 §3, 30 §5–7; Ф10-L3, f10-3-1): утверждение исследовательского контура
// проверяется с картиной мира (родовое знание и запись величины), с собственным расчётом Риты, с независимыми
// источниками и с нормами. Конфликт не усредняется: обе версии и причина сохраняются. Путь идёт через порт
// research; данные — строки rita_order и rita_research_norm, в PHP только порядок работы.
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { rmSync } from 'node:fs';
import os from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

function run() {
  const memDir = path.join(os.tmpdir(), `rita-verify-${process.pid}-${Date.now()}-${Math.random().toString(36).slice(2)}`);
  const code = `
    putenv('RITA_AUTOSYNC=off'); putenv('RITA_CONTRACTS=strict');
    require 'Rita/brain/core/think/RitaThink.php';
    require_once 'Rita/brain/ports/RitaPorts.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $ports = new RitaPorts($mem);
    $call = fn(string $a, array $p = []) => $ports->port('research')->call(['action' => $a, 'payload' => $p]);
    $out = [];
    $gap = $call('intake', ['subject' => 'obj:screw_conveyor', 'context' => 'verification']);
    $G = (string)$gap['id'];
    $add = fn(array $c) => $call('claim', ['gap_id' => $G, 'claims' => [$c]])[0];

    // 1. Картина мира: родовое знание. Кит — рыба? Картина мира: кит — млекопитающее, рыба несовместима с млекопитающим.
    $whale = $add(['subject' => 'obj:whale', 'predicate' => 'is_a', 'object' => 'obj:fish', 'kind' => 'taxonomy']);
    $out['whale'] = $call('verify', ['claim_id' => $whale['id']]);

    // 2. Картина мира: числовая запись. Точка кипения воды 100 °C — согласие; 50 °C — конфликт.
    $waterOk = $add(['subject' => 'obj:water', 'predicate' => 'boiling_point', 'value' => '100', 'unit' => '°C', 'kind' => 'measure']);
    $out['water_ok'] = $call('verify', ['claim_id' => $waterOk['id']]);
    $waterBad = $add(['subject' => 'obj:water', 'predicate' => 'boiling_point', 'value' => '50', 'unit' => '°C', 'kind' => 'measure']);
    $out['water_bad'] = $call('verify', ['claim_id' => $waterBad['id']]);

    // 3. Расчёт: находка против собственного вывода Риты — согласие и расхождение.
    $foundOk = $add(['subject' => 'obj:screw_conveyor', 'predicate' => 'drive_power', 'value' => '1500', 'unit' => 'W', 'kind' => 'found']);
    $add(['subject' => 'obj:screw_conveyor', 'predicate' => 'drive_power', 'value' => '1500', 'unit' => 'W', 'kind' => 'derived']);
    $out['calc_ok'] = $call('verify', ['claim_id' => $foundOk['id']]);
    $foundBad = $add(['subject' => 'obj:screw_conveyor', 'predicate' => 'drive_power_two', 'value' => '1500', 'unit' => 'W', 'kind' => 'found']);
    $add(['subject' => 'obj:screw_conveyor', 'predicate' => 'drive_power_two', 'value' => '1000', 'unit' => 'W', 'kind' => 'computed']);
    $out['calc_bad'] = $call('verify', ['claim_id' => $foundBad['id']]);

    // 4. Нормы: допускаемое напряжение стали 45 при изгибе ≤ 203,3 МПа (ГОСТ 25.504-82). 150 — согласие, 250 — нарушение.
    $normOk = $add(['subject' => 'mat:45', 'predicate' => 'allowable_bending_stress', 'value' => '150', 'unit' => 'MPa', 'kind' => 'limit']);
    $out['norm_ok'] = $call('verify', ['claim_id' => $normOk['id']]);
    $normBad = $add(['subject' => 'mat:45', 'predicate' => 'allowable_bending_stress', 'value' => '250', 'unit' => 'MPa', 'kind' => 'limit']);
    $out['norm_bad'] = $call('verify', ['claim_id' => $normBad['id']]);
    // Нижняя граница нормы тоже проверяется (правило дописано данными во время работы).
    $mem->exec("REPLACE INTO rita_research_norm (id, subject_ref, param, min_value, max_value, unit, title_ru, doc_ref, source) VALUES ('norm:test_min', 'obj:test_thing', 'depth', 5, NULL, 'mm', 'проверочная нижняя граница', 'test', 'test')");
    $normMin = $add(['subject' => 'obj:test_thing', 'predicate' => 'depth', 'value' => '3', 'unit' => 'mm', 'kind' => 'limit']);
    $out['norm_min'] = $call('verify', ['claim_id' => $normMin['id']]);

    // 5. Независимые источники: два независимых подтверждения — согласие.
    $src = fn(string $id, string $loc) => ['source_id' => $id, 'locator' => $loc, 'kind' => 'standard', 'title' => $id, 'origin_kind' => 'primary'];
    $corr = $add(['subject' => 'obj:gadget_xyz', 'predicate' => 'pressure_rating', 'value' => '16', 'unit' => 'MPa', 'kind' => 'limit']);
    $call('evidence', ['gap_id' => $G, 'sources' => [$src('s1', 'https://a.example/1'), $src('s2', 'https://b.example/2')], 'claims' => [
      ['claim_id' => $corr['id'], 'source_id' => 's1', 'sign' => 'support', 'quote' => '16'],
      ['claim_id' => $corr['id'], 'source_id' => 's2', 'sign' => 'support', 'quote' => '16']]]);
    $out['sources_ok'] = $call('verify', ['claim_id' => $corr['id']]);

    // 6. Источники расходятся: один подтверждает, другой опровергает — опровержение и сохранённый спор.
    $dis = $add(['subject' => 'obj:gadget_xyz', 'predicate' => 'media_scope', 'value' => 'cold', 'kind' => 'material']);
    $call('evidence', ['gap_id' => $G, 'sources' => [$src('s3', 'https://c.example/3'), $src('s4', 'https://d.example/4')], 'claims' => [
      ['claim_id' => $dis['id'], 'source_id' => 's3', 'sign' => 'support', 'quote' => 'cold'],
      ['claim_id' => $dis['id'], 'source_id' => 's4', 'sign' => 'refute', 'quote' => 'not cold']]]);
    $out['sources_refuted'] = $call('verify', ['claim_id' => $dis['id']]);

    // 7. Сверить не с чем: незнакомая сущность без источников, расчёта и нормы.
    $unk = $add(['subject' => 'obj:mystery_thing', 'predicate' => 'mass', 'value' => '7', 'unit' => 'kg', 'kind' => 'measure']);
    $out['unknown'] = $call('verify', ['claim_id' => $unk['id']]);

    // 8. Прогон без сохранения не пишет конфликтов.
    $before = (int)$mem->value('SELECT COUNT(*) FROM rita_research_conflict');
    $out['nostore'] = $call('verify', ['claim_id' => $waterBad['id'], 'store' => false]);
    $out['after_nostore'] = (int)$mem->value('SELECT COUNT(*) FROM rita_research_conflict');
    $out['before_nostore'] = $before;

    // 9. Проверка всего пробела и список сохранённых конфликтов.
    $out['gap'] = $call('verify', ['gap_id' => $G]);
    $out['conflicts'] = $call('verify.conflicts', ['gap_id' => $G]);
    $out['conflict_rows'] = $mem->rows('SELECT claim_id, kind, value_a, value_b, unit, why_code FROM rita_research_conflict ORDER BY kind, value_a');
    $out['run_rows'] = $mem->rows('SELECT claim_id, verdict, world, calc, sources, norms FROM rita_research_verify_run ORDER BY claim_id');

    // 10. Нормы без единицы развёртывания во времени — таблица прочитана.
    $out['norm_rows'] = $mem->rows("SELECT id, min_value, max_value, doc_ref FROM rita_research_norm ORDER BY id");

    // 11. Неверный вход отклоняется, а не молчит.
    $out['bad'] = false;
    try { $call('verify', []); } catch (\\Throwable $e) { $out['bad'] = ($e instanceof InvalidArgumentException); }
    $out['bad_claim'] = false;
    try { $call('verify', ['claim_id' => 'rclaim-nope']); } catch (\\Throwable $e) { $out['bad_claim'] = ($e instanceof InvalidArgumentException); }
    echo json_encode($out, JSON_UNESCAPED_UNICODE);
  `;
  const r = spawnSync('php', ['-d', 'memory_limit=1536M', '-r', code], {
    encoding: 'utf8', timeout: 240000,
    env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir },
  });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  try { return JSON.parse(r.stdout); } finally { rmSync(memDir, { recursive: true, force: true }); }
}

test('сверка найденного: картина мира, расчёт, независимые источники и нормы; конфликт — обе версии', { skip: !hasPhp, timeout: 300000 }, () => {
  const out = run();

  // 1. Родовое знание картины мира: кит не рыба — конфликт, обе версии сохранены.
  assert.equal(out.whale.schema, 'research-verify/1');
  assert.equal(out.whale.verdict, 'conflict');
  const whale = out.whale.claims[0];
  assert.equal(whale.checks.world.verdict, 'conflict');
  assert.equal(whale.checks.world.stated, 'obj:fish', 'найденная версия — рыба');
  assert.equal(whale.checks.world.world, 'obj:mammal', 'картина мира знает род — млекопитающее');
  assert.equal(whale.checks.world.why, 'world.genus');
  assert.ok(whale.checks.world.proof.length >= 1, 'причина с адресами записей картины мира');
  const wc = whale.conflicts.find((c) => c.kind === 'world');
  assert.ok(wc && wc.value_a === 'obj:fish' && wc.value_b === 'obj:mammal', 'обе версии в конфликте');
  assert.ok(wc.why.length > 0, 'причина словами из данных');

  // 2. Числовая запись картины мира: 100 °C — согласие, 50 °C — конфликт.
  assert.equal(out.water_ok.verdict, 'insufficient', 'нет независимых источников — данных мало');
  assert.equal(out.water_ok.claims[0].checks.world.verdict, 'agree');
  assert.equal(out.water_ok.claims[0].checks.world.world, 100);
  assert.equal(out.water_bad.verdict, 'conflict');
  assert.equal(out.water_bad.claims[0].checks.world.verdict, 'conflict');
  assert.equal(out.water_bad.claims[0].checks.world.computed ?? null, null, 'расчёт тут не при чём');
  const wm = out.water_bad.claims[0].conflicts.find((c) => c.kind === 'world');
  assert.equal(wm.value_a, '50');
  assert.equal(wm.value_b, '100');
  assert.equal(wm.unit, '°C');

  // 3. Расчёт: находка против собственного вывода Риты.
  assert.equal(out.calc_ok.verdict, 'insufficient');
  assert.equal(out.calc_ok.claims[0].checks.calc.verdict, 'agree');
  assert.equal(out.calc_ok.claims[0].checks.calc.computed, 1500);
  assert.equal(out.calc_bad.verdict, 'conflict');
  assert.equal(out.calc_bad.claims[0].checks.calc.verdict, 'conflict');
  const cc = out.calc_bad.claims[0].conflicts.find((c) => c.kind === 'calc');
  assert.ok(cc && cc.value_a === '1500' && cc.value_b === '1000', 'найденное и посчитанное рядом');

  // 4. Нормы: 150 МПа укладывается, 250 МПа выходит за допускаемое; нижняя граница тоже ловится.
  assert.equal(out.norm_ok.verdict, 'insufficient');
  assert.equal(out.norm_ok.claims[0].checks.norms.verdict, 'agree');
  assert.equal(out.norm_ok.claims[0].checks.norms.doc_ref, 'ГОСТ 25.504-82');
  assert.equal(out.norm_bad.verdict, 'conflict');
  assert.equal(out.norm_bad.claims[0].checks.norms.verdict, 'violates');
  const nc = out.norm_bad.claims[0].conflicts.find((c) => c.kind === 'norm');
  assert.ok(nc && nc.value_a === '250' && nc.value_b === '203.3');
  assert.ok(nc.proof.some((p) => String(p).startsWith('standard:ГОСТ')), 'причина ссылается на документ нормы');
  assert.equal(out.norm_min.claims[0].checks.norms.verdict, 'violates', 'ниже нижней границы — нарушение');
  assert.equal(out.norm_min.claims[0].checks.norms.min, 5);

  // 5. Независимые источники: два независимых подтверждения дают согласие.
  assert.equal(out.sources_ok.claims[0].checks.sources.verdict, 'corroborated');
  assert.equal(out.sources_ok.claims[0].checks.sources.support, 2);
  assert.equal(out.sources_ok.claims[0].checks.sources.independent, 2);
  assert.equal(out.sources_ok.verdict, 'confirmed');

  // 6. Источники расходятся: опровержение перевешивает, спор сохранён обеими сторонами.
  assert.equal(out.sources_refuted.claims[0].checks.sources.verdict, 'refuted');
  assert.equal(out.sources_refuted.verdict, 'refuted');
  const sc = out.sources_refuted.claims[0].conflicts.find((c) => c.kind === 'source');
  assert.ok(sc && sc.value_a === '1' && sc.value_b === '1' && sc.why_code === 'source.disagree');

  // 7. Сверить не с чем — честное «неизвестно», а не выдумка.
  assert.equal(out.unknown.verdict, 'unknown');
  assert.equal(out.unknown.claims[0].checks.world.verdict, 'unknown');
  assert.equal(out.unknown.claims[0].checks.calc.verdict, 'unknown');
  assert.equal(out.unknown.claims[0].checks.norms.verdict, 'unknown');
  assert.deepEqual(out.unknown.claims[0].conflicts, []);

  // 8. Без сохранения конфликт не пишется.
  assert.equal(out.after_nostore, out.before_nostore, 'store=false ничего не записал');
  assert.equal(out.nostore.conflicts.length, 1, 'конфликт всё равно возвращён');

  // 9. Проверка всего пробела: все утверждения проверены, конфликты сохранены.
  assert.equal(out.gap.checked, 13);
  assert.ok(out.gap.conflicts.length >= 5, `конфликтов ${out.gap.conflicts.length}`);
  assert.ok(out.conflicts.count >= 5);
  assert.ok(out.conflict_rows.some((r) => r.kind === 'world' && r.value_a === 'obj:fish' && r.value_b === 'obj:mammal'));
  assert.ok(out.conflict_rows.some((r) => r.kind === 'norm' && r.value_b === '203.3' && r.why_code === 'norm.bounds'));
  assert.ok(out.conflict_rows.some((r) => r.kind === 'source' && r.why_code === 'source.disagree'));
  assert.ok(out.run_rows.length >= 13, 'журнал сверки append-only');
  assert.ok(out.run_rows.some((r) => r.world === 'conflict' && r.verdict === 'conflict'));
  assert.ok(out.run_rows.every((r) => ['confirmed', 'conflict', 'refuted', 'insufficient', 'unknown'].includes(r.verdict)));

  // 10. Нормы — строки данных: допускаемое напряжение стали 45 при изгибе из ГОСТ 25.504-82.
  const norm = out.norm_rows.find((r) => r.id === 'norm:mat45_bending');
  assert.ok(norm && Number(norm.max_value) === 203.3 && norm.doc_ref === 'ГОСТ 25.504-82');

  // 11. Неверный вход отклоняется.
  assert.equal(out.bad, true);
  assert.equal(out.bad_claim, true);
});

function runConf() {
  const memDir = path.join(os.tmpdir(), `rita-conf-${process.pid}-${Date.now()}-${Math.random().toString(36).slice(2)}`);
  const code = `
    putenv('RITA_AUTOSYNC=off'); putenv('RITA_CONTRACTS=strict');
    require 'Rita/brain/core/think/RitaThink.php';
    require_once 'Rita/brain/ports/RitaPorts.php';
    require_once 'Rita/brain/core/conscious/RitaEpistemicCalib.php';
    require_once 'Rita/brain/knowledge/research/RitaResearchConfidence.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $ports = new RitaPorts($mem);
    $call = fn(string $a, array $p = []) => $ports->port('research')->call(['action' => $a, 'payload' => $p]);
    $out = [];
    $gap = $call('intake', ['subject' => 'obj:widget_zzz', 'context' => 'confidence']);
    $G = (string)$gap['id'];
    $add = fn(array $c) => $call('claim', ['gap_id' => $G, 'claims' => [$c]])[0];

    // A. Мир согласен (вода кипит при 100 °C) и один независимый источник: два семейства → c = 2/3.
    $water = $add(['subject' => 'obj:water', 'predicate' => 'boiling_point', 'value' => '100', 'unit' => '°C', 'kind' => 'measure']);
    $call('evidence', ['gap_id' => $G, 'sources' => [['source_id' => 'a1', 'locator' => 'https://a.example/1', 'kind' => 'standard', 'title' => 'a1', 'origin_kind' => 'primary']],
      'claims' => [['claim_id' => $water['id'], 'source_id' => 'a1', 'sign' => 'support', 'quote' => '100']]]);
    $out['world_src'] = $call('verify.confidence', ['claim_id' => $water['id']]);

    // B. Девять независимых источников, мир молчит: n = 9 → c = 0,9, score 0,9 → «почти уверена».
    $srcs = []; $links = [];
    for ($i = 1; $i <= 9; $i++) {
      $sid = 'n' . $i;
      $srcs[] = ['source_id' => $sid, 'locator' => 'https://n' . $i . '.example/', 'kind' => 'catalog', 'title' => $sid, 'origin_kind' => 'primary'];
    }
    $nine = $add(['subject' => 'obj:thing_nine', 'predicate' => 'mass', 'value' => '7', 'unit' => 'kg', 'kind' => 'measure']);
    foreach ($srcs as $s) $links[] = ['claim_id' => $nine['id'], 'source_id' => $s['source_id'], 'sign' => 'support', 'quote' => '7'];
    $call('evidence', ['gap_id' => $G, 'sources' => $srcs, 'claims' => $links]);
    $out['nine'] = $call('verify.confidence', ['claim_id' => $nine['id']]);

    // C. Один источник: n = 1 → c = 0,5 → «возможно».
    $one = $add(['subject' => 'obj:thing_one', 'predicate' => 'mass', 'value' => '3', 'unit' => 'kg', 'kind' => 'measure']);
    $call('evidence', ['gap_id' => $G, 'sources' => [['source_id' => 'o1', 'locator' => 'https://o.example/', 'kind' => 'catalog', 'title' => 'o1', 'origin_kind' => 'primary']],
      'claims' => [['claim_id' => $one['id'], 'source_id' => 'o1', 'sign' => 'support', 'quote' => '3']]]);
    $out['one'] = $call('verify.confidence', ['claim_id' => $one['id']]);

    // D. Свидетельств нет: score 0 → «есть версия» (догадка), а не выдумка.
    $none = $add(['subject' => 'obj:thing_none', 'predicate' => 'mass', 'value' => '5', 'unit' => 'kg', 'kind' => 'measure']);
    $out['none'] = $call('verify.confidence', ['claim_id' => $none['id']]);

    // E. Тот же расчёт PLN, что у RitaEpistemicCalib: пары (s, c) и ярлыки совпадают до знака.
    $cal = new RitaEpistemicCalib($mem); $rc = new RitaResearchConfidence($mem);
    $evs = [
      [],
      [['family' => 'a', 'strength' => 1], ['family' => 'a', 'strength' => 0], ['family' => 'b', 'strength' => 1, 'weight' => 0.5]],
      [['source' => 'gost:1', 'strength' => 1], ['source' => 'fea:x', 'sign' => -1]],
      [['family' => 'x', 'strength' => 0.3, 'weight' => 0.7], ['family' => 'y', 'strength' => 0.8, 'weight' => 0.2]],
      [['family' => 's1', 'strength' => 1, 'weight' => 0.9], ['family' => 's2', 'strength' => 0, 'weight' => 0.4], ['family' => 's3', 'strength' => 0.5]],
    ];
    $out['parity'] = [];
    foreach ($evs as $ev) $out['parity'][] = json_encode($cal->truth($ev), JSON_UNESCAPED_UNICODE) === json_encode($rc->truth($ev), JSON_UNESCAPED_UNICODE);

    // F. Срок годности: вид «price» годен 30 суток. Свежее знание — «почти уверена»; старое — устарело.
    $fresh = $add(['subject' => 'obj:thing_price', 'predicate' => 'price', 'value' => '1000', 'unit' => 'RUB', 'kind' => 'price']);
    $freshLinks = array_map(fn(array $s) => ['claim_id' => $fresh['id'], 'source_id' => $s['source_id'], 'sign' => 'support', 'quote' => '1000'], $srcs);
    $call('evidence', ['gap_id' => $G, 'sources' => $srcs, 'claims' => $freshLinks]);
    $out['fresh'] = $call('verify', ['claim_id' => $fresh['id']]);
    $out['fresh_conf'] = $call('verify.confidence', ['claim_id' => $fresh['id']]);
    $out['fresh_shelf'] = $call('verify.shelf', ['claim_id' => $fresh['id']]);

    $stale = $add(['subject' => 'obj:thing_stale', 'predicate' => 'price', 'value' => '2000', 'unit' => 'RUB', 'kind' => 'price']);
    $staleLinks = array_map(fn(array $s) => ['claim_id' => $stale['id'], 'source_id' => $s['source_id'], 'sign' => 'support', 'quote' => '2000'], $srcs);
    $call('evidence', ['gap_id' => $G, 'sources' => $srcs, 'claims' => $staleLinks]);
    $mem->exec('UPDATE rita_research_claim SET at = ? WHERE id = ?', ['2020-01-01T00:00:00Z', $stale['id']]);
    $out['stale'] = $call('verify', ['claim_id' => $stale['id']]);

    // G. Срок и уверенность записаны в журнал сверки (append-only).
    $out['shelf_rows'] = $mem->rows('SELECT claim_id, kind, ttl_days, status FROM rita_research_shelf ORDER BY status, claim_id');
    $out['run_conf'] = $mem->rows('SELECT claim_id, s, c, say, fresh FROM rita_research_verify_run WHERE fresh <> ? ORDER BY fresh, claim_id', ['']);

    echo json_encode($out, JSON_UNESCAPED_UNICODE);
  `;
  const r = spawnSync('php', ['-d', 'memory_limit=1536M', '-r', code], {
    encoding: 'utf8', timeout: 240000,
    env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir },
  });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  try { return JSON.parse(r.stdout); } finally { rmSync(memDir, { recursive: true, force: true }); }
}

test('f10-3-2: уверенность (s, c) и слова rita_confidence_say; срок годности знаний со временем', { skip: !hasPhp, timeout: 300000 }, () => {
  const out = runConf();

  // 1. Мир согласен + один независимый источник — два семейства: s = 1, c = 2/3, «вероятно».
  const a = out.world_src;
  assert.equal(a.schema, 'research-confidence/1');
  assert.equal(a.s, 1);
  assert.equal(a.c, 0.6667);
  assert.equal(a.score, 0.6667);
  assert.equal(a.code, 'probable');
  assert.equal(a.say, 'вероятно');
  assert.equal(a.pct, 67);
  assert.equal(a.stale, false);

  // 2. Девять независимых источников: c = 0,9, score 0,9 → «почти уверена» (порог 0,9 из данных).
  const b = out.nine;
  assert.equal(b.n, 9);
  assert.equal(b.s, 1);
  assert.equal(b.c, 0.9);
  assert.equal(b.score, 0.9);
  assert.equal(b.code, 'almost_sure');
  assert.equal(b.say, 'почти уверена');
  assert.equal(b.pct, 90);
  assert.match(b.phrase, /уверена на 90 %/);

  // 3. Один источник: c = 0,5 → «возможно»; пусто → «есть версия» (score 0).
  assert.equal(out.one.c, 0.5);
  assert.equal(out.one.say, 'возможно');
  assert.equal(out.one.pct, 50);
  assert.equal(out.none.score, 0);
  assert.equal(out.none.c, 0);
  assert.equal(out.none.say, 'есть версия');
  assert.equal(out.none.code, 'guess');

  // 4. Расчёт тот же, что у RitaEpistemicCalib: пары (s, c), ярлыки и семейства совпадают.
  assert.deepEqual(out.parity, [true, true, true, true, true]);

  // 5. Свежее знание: вид «price», срок 30 суток, состояние fresh; свежесть — ещё одно семейство «за».
  const f = out.fresh;
  assert.equal(f.schema, 'research-verify/1');
  assert.equal(f.stale, 0);
  const fc = f.claims[0];
  assert.equal(fc.shelf.applies, true);
  assert.equal(fc.shelf.kind, 'price');
  assert.equal(fc.shelf.ttl_days, 30);
  assert.equal(fc.shelf.status, 'fresh');
  assert.ok(fc.shelf.valid_until.length > 0);
  assert.equal(fc.confidence.n, 10, 'девять источников и свежесть — десять семейств');
  assert.equal(fc.confidence.score, 0.9091);
  assert.equal(fc.confidence.say, 'почти уверена');
  assert.equal(out.fresh_conf.say, 'почти уверена');
  assert.equal(out.fresh_shelf.schema, 'research-shelf/1');
  assert.equal(out.fresh_shelf.status, 'fresh');

  // 6. Устаревшее знание: то же, но дата получения старая — срок истёк, слово падает до «возможно».
  const s = out.stale;
  assert.equal(s.stale, 1, 'прогон отмечает устаревшее знание');
  const sc = s.claims[0];
  assert.equal(sc.shelf.applies, true);
  assert.equal(sc.shelf.status, 'stale');
  assert.equal(sc.confidence.stale, true);
  assert.ok(sc.confidence.raw > 0.59, 'сам расчёт s·c выше порога устаревания');
  assert.equal(sc.confidence.score, 0.59, 'устаревшее знание произносится не увереннее stale_cap');
  assert.equal(sc.confidence.say, 'возможно');

  // 7. Срок годности и уверенность записаны в хранилища временного контура.
  assert.equal(out.shelf_rows.length, 2);
  assert.ok(out.shelf_rows.every((r) => r.kind === 'price' && Number(r.ttl_days) === 30));
  assert.deepEqual(out.shelf_rows.map((r) => r.status), ['fresh', 'stale']);
  assert.equal(out.run_conf.length, 2, 'две строки журнала со сроком годности');
  const freshRun = out.run_conf.find((r) => r.fresh === 'fresh');
  const staleRun = out.run_conf.find((r) => r.fresh === 'stale');
  assert.equal(freshRun.say, 'almost_sure');
  assert.equal(Number(freshRun.c), 0.9091);
  assert.equal(staleRun.say, 'possible');
});

function runMemory() {
  const dir = path.join(os.tmpdir(), `rita-memory-${process.pid}-${Date.now()}-${Math.random().toString(36).slice(2)}`);
  const memDir = path.join(dir, 'mem');
  const candidateDb = path.join(dir, 'candidates.sqlite');
  const code = `
    putenv('RITA_AUTOSYNC=off'); putenv('RITA_CONTRACTS=strict');
    require 'Rita/brain/core/think/RitaThink.php';
    require_once 'Rita/brain/ports/RitaPorts.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $ports = new RitaPorts($mem);
    $call = fn(string $a, array $p = []) => $ports->port('research')->call(['action' => $a, 'payload' => $p]);
    $out = [];
    $S = 'sess-A';
    $frame = ['subject' => 'obj:water', 'predicate' => 'boiling_point', 'terms' => ['вода', 'water'], 'question' => 'При какой температуре кипит вода?'];

    // 1. Промах: в сеансе ещё ничего нет — нужен поиск.
    $out['miss'] = $call('memory.answer', ['session_id' => $S, 'frame' => $frame]);

    // 2. Находка: пробел, утверждение, независимый источник и сверка.
    $gap = $call('intake', ['subject' => 'obj:water', 'context' => 'memory']);
    $G = (string)$gap['id'];
    $claim = $call('claim', ['gap_id' => $G, 'claims' => [['subject' => 'obj:water', 'predicate' => 'boiling_point', 'value' => '100', 'unit' => '°C', 'kind' => 'measure']]])[0];
    $call('evidence', ['gap_id' => $G, 'sources' => [['source_id' => 'w1', 'locator' => 'https://ru.example/water', 'kind' => 'textbook', 'title' => 'Вода', 'origin_kind' => 'primary']], 'claims' => [['claim_id' => $claim['id'], 'source_id' => 'w1', 'sign' => 'support', 'quote' => '100 °C']]]);
    $call('verify', ['claim_id' => $claim['id']]);

    // 3. Запоминание в сеансе и повторный вопрос — из временной базы, без нового поиска.
    $out['remember'] = $call('memory.remember', ['session_id' => $S, 'frame' => $frame, 'gap_id' => $G]);
    $out['answer_store'] = $call('memory.answer', ['session_id' => 'sess-C', 'frame' => $frame, 'gap_id' => $G]);
    $out['recall'] = $call('memory.recall', ['session_id' => $S, 'frame' => $frame]);
    $out['hit'] = $call('memory.answer', ['session_id' => $S, 'frame' => $frame]);
    $out['search_calls'] = (int)$mem->value('SELECT COUNT(*) FROM rita_search_call');

    // 4. Другой вопрос и другой сеанс — промах: база привязана к вопросу и сеансу.
    $out['other'] = $call('memory.recall', ['session_id' => $S, 'frame' => ['subject' => 'obj:oil', 'predicate' => 'viscosity']]);
    $out['other_sess'] = $call('memory.recall', ['session_id' => 'sess-B', 'frame' => $frame]);

    // 5. Записи сеанса и append-only журнал обращений.
    $out['entries'] = $call('memory.entries', ['session_id' => $S]);
    $out['hits'] = $call('memory.hits', ['session_id' => $S]);

    // 6. Пакет на перенос супервизору: собран, но готов ложь; сам перенос честно отклонён и записан в журнал.
    $out['package'] = $call('memory.package', ['session_id' => $S]);
    $out['transfer'] = $call('memory.transfer', ['session_id' => $S, 'actor' => 'owner']);
    $out['transfer_rows'] = $mem->rows('SELECT action, ready, reviewable, actor FROM rita_research_transfer ORDER BY id');

    // 7. Склад кандидатов: сырая цитата ложится туда, её id входит в запись и в пакет.
    $cand = ['source' => ['url' => 'https://ex.example/book', 'finalUrl' => 'https://ex.example/book', 'title' => 'Книга', 'author' => 'Автор', 'format' => 'html', 'extractionVersion' => 'fixture/1'],
      'book' => 'Книга', 'chapterPage' => null, 'quote' => 'Болт — крепёжное изделие', 'position' => ['page' => 4],
      'entities' => ['obj:bolt'], 'relations' => [], 'scope' => 'engineering', 'sortingRule' => 'book.design_cue', 'status' => 'candidate', 'basisRefs' => []];
    $out['cand'] = $call('memory.remember', ['session_id' => $S, 'frame' => ['subject' => 'obj:bolt', 'question' => 'что такое болт'],
      'candidates' => [$cand], 'candidate_db' => getenv('RITA_CANDIDATE_DB')]);
    $out['cand_pkg'] = $call('memory.package', ['session_id' => $S, 'question_key' => $out['cand']['question_key'], 'candidate_db' => getenv('RITA_CANDIDATE_DB')]);

    // 8. Отвергнутая запись не переносима; конец сеанса очищает временный слой.
    $call('memory.remember', ['session_id' => $S, 'frame' => ['subject' => 'obj:rust'], 'answer' => ['main' => ['claim_id' => 'c-x', 'text' => 'x'], 'confidence' => 0.5, 'sources' => []], 'status' => 'rejected']);
    $out['rejected_pkg'] = $call('memory.package', ['session_id' => $S]);
    $out['forget'] = $call('memory.forget', ['session_id' => $S]);
    $out['after_forget'] = $call('memory.entries', ['session_id' => $S]);

    // 9. Неверный вход отклоняется, а не молчит.
    $out['no_session'] = false;
    try { $call('memory.recall', ['frame' => $frame]); } catch (\\Throwable $e) { $out['no_session'] = ($e instanceof InvalidArgumentException); }
    $out['no_frame'] = false;
    try { $call('memory.recall', ['session_id' => $S]); } catch (\\Throwable $e) { $out['no_frame'] = ($e instanceof InvalidArgumentException); }
    $out['bad_cand'] = false;
    try { $call('memory.remember', ['session_id' => $S, 'frame' => ['subject' => 'obj:bolt'], 'candidates' => [$cand]]); } catch (\\Throwable $e) { $out['bad_cand'] = ($e instanceof InvalidArgumentException); }

    echo json_encode($out, JSON_UNESCAPED_UNICODE);
  `;
  const r = spawnSync('php', ['-d', 'memory_limit=1536M', '-r', code], {
    encoding: 'utf8', timeout: 240000,
    env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir, RITA_CANDIDATE_DB: candidateDb },
  });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  try { return JSON.parse(r.stdout); } finally { rmSync(dir, { recursive: true, force: true }); }
}

test('f10-3-3: временная база сеанса (П-246) и склад кандидатов — повторный вопрос без нового поиска, пакет на перенос', { skip: !hasPhp, timeout: 300000 }, () => {
  const out = runMemory();

  // 1. Первый вопрос: в сеансе пусто — нужен поиск.
  assert.equal(out.miss.schema, 'research-memory-answer/1');
  assert.equal(out.miss.hit, false);
  assert.equal(out.miss.searched, false);
  assert.equal(out.miss.need_search, true);
  assert.ok(out.miss.question_key.startsWith('rq-'), 'отпечаток кадра вопроса');

  // 2. Запоминание находки: главное утверждение, источник, уверенность и слово.
  assert.equal(out.answer_store.schema, 'research-memory-answer/1');
  assert.equal(out.answer_store.hit, false);
  assert.equal(out.answer_store.searched, true, 'находка запомнена в ответе сразу');
  assert.equal(out.answer_store.need_search, false);
  assert.equal(out.answer_store.entry.main_claim_id, out.remember.entry.main_claim_id);
  const rem = out.remember;
  assert.equal(rem.schema, 'research-memory/1');
  assert.equal(rem.stored, true);
  assert.equal(rem.hit, false);
  assert.equal(rem.question_key, out.miss.question_key, 'тот же вопрос — тот же отпечаток');
  const main = rem.entry.answer.main;
  assert.equal(main.subject, 'obj:water');
  assert.equal(main.value, '100');
  assert.equal(main.unit, '°C');
  assert.equal(rem.entry.main_claim_id, main.claim_id);
  assert.equal(rem.entry.confidence, 0.6667, 'мир и один источник — два семейства');
  assert.equal(rem.entry.say, 'вероятно');
  assert.equal(rem.entry.status, 'session');
  assert.equal(rem.entry.sources.length, 1);
  assert.equal(rem.entry.sources[0].source_id, 'w1');
  assert.ok(rem.entry.valid_until.length > 0, 'срок годности записи сеанса');

  // 3. Повторный вопрос — из временной базы, без нового поиска.
  assert.equal(out.recall.hit, true);
  assert.equal(out.recall.entry.main_claim_id, main.claim_id);
  assert.equal(out.recall.entry.hits, 1, 'обращение к базе посчитано');
  assert.equal(out.hit.hit, true);
  assert.equal(out.hit.searched, false);
  assert.equal(out.hit.need_search, false);
  assert.equal(out.search_calls, 0, 'поиск ни разу не вызывался — ответ из сеанса');

  // 4. Вопрос и сеанс — часть ключа: другой вопрос и другой сеанс не находят запись.
  assert.equal(out.other.hit, false);
  assert.notEqual(out.other.question_key, out.miss.question_key);
  assert.equal(out.other_sess.hit, false);

  // 5. Записи сеанса и append-only журнал обращений.
  assert.equal(out.entries.count, 1);
  assert.equal(out.hits.count, 4, 'два промаха и два попадания по ключу сеанса');
  assert.equal(out.hits.rows.filter((r) => Number(r.hit) === 1).length, 2);

  // 6. Пакет на перенос супервизору: собран, но не готов к автоматической записи.
  const pkg = out.package;
  assert.equal(pkg.format, 'rita-research-transfer/1');
  assert.equal(pkg.version, 1);
  assert.equal(pkg.ready, false, 'пакет для проверки, не для записи');
  assert.equal(pkg.reviewable, true);
  assert.equal(pkg.entries.length, 1);
  assert.equal(pkg.entries[0].question_key, out.miss.question_key);
  // Перенос всегда отклоняется до проверяемого контекста полномочий; попытка записана.
  assert.equal(out.transfer.ok, false);
  assert.equal(out.transfer.code, 'trusted-permanent-context-unavailable');
  assert.equal(out.transfer.package.format, 'rita-research-transfer/1');
  assert.deepEqual(out.transfer_rows.map((r) => r.action), ['package', 'transfer_refused']);
  assert.ok(out.transfer_rows.every((r) => Number(r.ready) === 0));
  assert.equal(out.transfer_rows[1].actor, 'owner');

  // 7. Склад кандидатов: сырая цитата сохранена, её id входит в запись и в пакет.
  assert.equal(out.cand.schema, 'research-memory/1');
  assert.equal(out.cand.candidates.length, 1);
  const candId = out.cand.candidates[0];
  assert.ok(candId.startsWith('cand-'));
  assert.deepEqual(out.cand.entry.candidates, [candId]);
  assert.equal(out.cand_pkg.entries.length, 1);
  assert.equal(out.cand_pkg.candidates.length, 1);
  assert.equal(out.cand_pkg.candidates[0].id, candId);
  assert.equal(out.cand_pkg.candidates[0].quote, 'Болт — крепёжное изделие');

  // 8. Отвергнутая запись делает пакет необозримым; конец сеанса очищает временный слой.
  assert.equal(out.rejected_pkg.reviewable, false);
  assert.ok(out.rejected_pkg.candidate_ids.includes(candId), 'ссылка на кандидата сохранена без склада');
  assert.ok(out.forget.forgotten >= 1);
  assert.equal(out.after_forget.count, 0, 'сеансовый слой не постоянный');

  // 9. Неверный вход отклоняется, а не молчит.
  assert.equal(out.no_session, true);
  assert.equal(out.no_frame, true);
  assert.equal(out.bad_cand, true, 'сырые цитаты без склада кандидатов отклоняются');
});

function runCalibration() {
  const memDir = path.join(os.tmpdir(), `rita-cal-${process.pid}-${Date.now()}-${Math.random().toString(36).slice(2)}`);
  const code = `
    putenv('RITA_AUTOSYNC=off'); putenv('RITA_CONTRACTS=strict');
    require 'Rita/brain/core/think/RitaThink.php';
    require_once 'Rita/brain/ports/RitaPorts.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $ports = new RitaPorts($mem);
    $call = fn(string $a, array $p = []) => $ports->port('research')->call(['action' => $a, 'payload' => $p]);
    $out = [];

    // 1. Настоящий прогон фикстуры калибровки: утверждения с верным значением рядом.
    $out['cal'] = $call('verify.calibration', ['fixture' => 'Rita/exam/fixtures/research/calibration.json']);
    $out['cal_rows'] = $mem->rows('SELECT fixture, total, confident_n, confident_correct, precision, threshold, min_n, passes FROM rita_research_calibration ORDER BY id');

    // 2. Неверный ответ среди уверенных распознан по верному значению, а не по ярлыку.
    $out['k13'] = null;
    foreach ($out['cal']['rows'] as $r) if ($r['id'] === 'k13') $out['k13'] = $r;

    // 3. Набор inline: доля верных полна, но набор короче calibration_min_n — итог не зачтён.
    $srcs = [];
    for ($i = 1; $i <= 9; $i++) $srcs['in:s' . $i] = ['locator' => 'https://in' . $i . '.example/', 'kind' => 'standard', 'title' => 'in' . $i, 'origin_kind' => 'primary'];
    $out['inline'] = $call('verify.calibration', ['id' => 'inline', 'sources' => $srcs, 'items' => [
      ['id' => 'i1', 'subject' => 'obj:x_inline', 'predicate' => 'p_inline', 'value' => '1', 'truth' => '1', 'unit' => '', 'kind' => 'measure', 'support' => array_keys($srcs)]]]);

    // 4. Неверный вход отклоняется, а не молчит: пустой набор и несуществующая фикстура.
    $out['bad_empty'] = false;
    try { $call('verify.calibration', ['items' => [], 'sources' => []]); } catch (\\Throwable $e) { $out['bad_empty'] = ($e instanceof InvalidArgumentException); }
    $out['bad_file'] = false;
    try { $call('verify.calibration', ['fixture' => 'Rita/exam/fixtures/research/no-such-cal.json']); } catch (\\Throwable $e) { $out['bad_file'] = ($e instanceof InvalidArgumentException); }

    echo json_encode($out, JSON_UNESCAPED_UNICODE);
  `;
  const r = spawnSync('php', ['-d', 'memory_limit=1536M', '-r', code], {
    encoding: 'utf8', timeout: 240000,
    env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir },
  });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  try { return JSON.parse(r.stdout); } finally { rmSync(memDir, { recursive: true, force: true }); }
}

test('f10-3-4: калибровка — среди «почти уверена» верных ≥ 90 % на фикстурах; журнал прогона', { skip: !hasPhp, timeout: 300000 }, () => {
  const out = runCalibration();
  const cal = out.cal;

  // 1. Прогон фикстуры: слова уверенности из данных, верным считается совпадение с верным значением.
  assert.equal(cal.schema, 'research-verify-calibration/1');
  assert.equal(cal.fixture, 'calibration');
  assert.equal(cal.total, 21);
  assert.equal(cal.correct, 15);
  assert.equal(cal.buckets.almost_sure.say, 'почти уверена');
  assert.equal(cal.buckets.probable.say, 'вероятно');
  assert.equal(cal.buckets.possible.say, 'возможно');
  assert.equal(cal.buckets.guess.say, 'есть версия');

  // 2. Мерило задачи: среди «почти уверена» верных ≥ 90 %; порог и наименьший набор — из данных.
  assert.equal(cal.confident.code, 'almost_sure');
  assert.equal(cal.confident.n, 13);
  assert.equal(cal.confident.correct, 12);
  assert.equal(cal.confident.precision, 0.9231);
  assert.ok(cal.confident.precision >= 0.9, 'доля верных среди «почти уверена» не ниже 90 %');
  assert.equal(cal.confident.threshold, 0.9);
  assert.equal(cal.confident.min_n, 8);
  assert.equal(cal.confident.passes, true);

  // 3. Чем вернее слово, тем чище ответ: доля верных не растёт вниз по словам.
  assert.ok(cal.buckets.almost_sure.precision >= cal.buckets.probable.precision);
  assert.ok(cal.buckets.probable.precision >= cal.buckets.possible.precision);
  assert.ok(cal.buckets.possible.precision >= cal.buckets.guess.precision);

  // 4. Уверенный, но неверный ответ виден: девять независимых голосов дали «почти уверена» при неверном значении.
  const k01 = cal.rows.find((r) => r.id === 'k01');
  assert.equal(k01.code, 'almost_sure');
  assert.equal(k01.score, 0.9);
  assert.equal(k01.n, 9, 'девять независимых семейств — порог слова');
  assert.equal(k01.correct, true);
  assert.equal(out.k13.code, 'almost_sure');
  assert.equal(out.k13.correct, false, 'верность решена сравнением с верным значением, а не ярлыком');
  assert.equal(out.k13.value, '55');
  assert.equal(out.k13.truth, '25');

  // 5. Итог прогона записан строкой в append-only журнал калибровки.
  assert.equal(out.cal_rows.length, 1);
  assert.equal(out.cal_rows[0].fixture, 'calibration');
  assert.equal(Number(out.cal_rows[0].total), 21);
  assert.equal(Number(out.cal_rows[0].confident_n), 13);
  assert.equal(Number(out.cal_rows[0].confident_correct), 12);
  assert.equal(Number(out.cal_rows[0].threshold), 0.9);
  assert.equal(Number(out.cal_rows[0].min_n), 8);
  assert.equal(Number(out.cal_rows[0].passes), 1);

  // 6. Доля верных полна, но набор короче минимального — итог честно не зачтён.
  assert.equal(out.inline.confident.n, 1);
  assert.equal(out.inline.confident.correct, 1);
  assert.equal(out.inline.confident.precision, 1);
  assert.equal(out.inline.confident.passes, false, 'набор короче calibration_min_n не зачтён');
  assert.ok(String(out.inline.run_id).startsWith('rcal-'));

  // 7. Неверный вход отклоняется.
  assert.equal(out.bad_empty, true);
  assert.equal(out.bad_file, true);
});


