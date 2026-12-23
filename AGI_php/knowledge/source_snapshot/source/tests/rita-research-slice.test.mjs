// r5: вертикальный срез исследовательского синтеза (Rita/ai-engineer/33 §10 п. 4, приёмочные наборы §6.A и §6.B,
// документы 30–32). Один пример (новый узел привода — червячный мотор-редуктор) проходит весь путь:
// пробел знания → безопасный приём источников (фикстуры) → утверждения и свидетельства (RitaClaimGraph) →
// кандидатная модель (RitaEntityModelBuilder) → ворота допуска E5 с подтверждением человека
// (RitaEntityQualification + RitaDecisionAuthority) → раскладка в задание синтеза (RitaModelSeed) →
// синтезированный кандидат (eng.synth, функциональный синтез Ф5-L2). Набор A: неизвестная сущность с ответами
// моделей не допускается к синтезу. Одинаковые входы — одинаковый итог. Настоящий вход — порты research и eng.synth.
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { rmSync } from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { parseRcl2 } from '../js/rita-rcl-v2.mjs';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

/** Новый узел привода: червячный мотор-редуктор — производный вид червячного редуктора. */
function drive() {
  return {
    entity_id: 'obj:worm_gearmotor',
    definition: { name: 'Worm gearmotor', essence: 'a worm reduction unit driving a screw conveyor', difference: 'self-locking, unlike a planetary unit' },
    taxonomy: { parent: 'obj:worm_gearbox', class_kind: 'object' },
    properties: [
      { name: 'ratio', kind: 'numeric', unit: '1', min: 8, max: 80, value: 40 },
      { name: 'efficiency', kind: 'numeric', unit: '1', min: 0.5, max: 0.95, value: 0.85 },
      { name: 'rpm', kind: 'numeric', unit: 'rpm', min: 100, max: 1500, value: 300 },
      { name: 'T_Nm', kind: 'numeric', unit: 'N*m', min: 10, max: 2000, value: 100 },
    ],
    relations: [{ rel: 'part_of', target: 'obj:conveyor_drive', cardinality: 'one' }],
    ports: [
      { name: 'in_shaft', direction: 'in', medium: 'mech_rot', unit: 'N*m' },
      { name: 'out_shaft', direction: 'out', medium: 'mech_rot', unit: 'N*m' },
    ],
    laws: [{ name: 'worm_ratio', formula: 'u=z2/z1', source_ref: 'gost-1' }],
    applicability: { domain: 'drive', conditions: ['indoor', 'continuous'] },
    behavior_rules: ['self-locking below lead angle limit'],
    contraindications: ['shock load'],
    failure_modes: ['oil overheating'],
    unknowns: [],
    evidence_refs: ['gost-1', 'meas-2'],
    validation_plan: [{ test: 'thermal', expected: 'oil below limit', method: 'bench' }],
  };
}

/** Два непримиримых кандидата неизвестной сущности (набор A, 33 §6.A). */
function unknownCandidates() {
  const shell = (candidate, essence, wall, diam, law) => ({
    entity_id: 'obj:unknown_unit', candidate,
    definition: { name: candidate, essence, difference: candidate },
    taxonomy: { parent: 'obj:shell', class_kind: 'object' },
    properties: [{ name: 'wall', kind: 'numeric', unit: 'mm', min: wall[0], max: wall[1], value: wall[2] },
      { name: 'diameter', kind: 'numeric', unit: 'mm', min: diam[0], max: diam[1], value: diam[2] }],
    ports: [{ name: 'inlet', direction: 'in', medium: 'fluid', unit: 'kg/s' }],
    laws: [{ name: 'hoop', formula: law, source_ref: 'm-1' }],
    applicability: { domain: 'pressure', conditions: ['internal pressure'] },
    evidence_refs: ['m-1'],
    validation_plan: [{ test: 'burst', expected: 'no rupture', method: 'bench' }],
  });
  return { a: shell('cand:a', 'thin-wall shell', [1, 4, 2], [100, 200, 150], 'p*r/t'),
    b: shell('cand:b', 'thick-wall shell', [10, 40, 20], [100, 400, 300], 'lame') };
}

function scenario() {
  return { drive: drive(), unknown: unknownCandidates(),
    system: { load: { concept: 'obj:screw_conveyor', need: { rpm: 30, T_Nm: 150 } }, variants: 2 },
    outside: { load: { concept: 'obj:screw_conveyor', need: { rpm: 2000, T_Nm: 150 } }, variants: 1 } };
}

/** Один прогон всего среза на свежей памяти; случайные id источника не сравниваются — проекция по смыслу. */
function run() {
  const memDir = path.join(os.tmpdir(), `rita-slice-${process.pid}-${Date.now()}-${Math.random().toString(36).slice(2)}`);
  const code = `
    putenv('RITA_AUTOSYNC=off'); putenv('RITA_CONTRACTS=');
    require 'Rita/brain/core/think/RitaThink.php';
    require_once 'Rita/brain/core/conscious/RitaDecisionAuthority.php';
    require_once 'Rita/brain/ports/RitaPorts.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $ports = new RitaPorts($mem);
    $S = json_decode((string)getenv('SCENARIO'), true);
    $research = fn(string $a, array $p = []) => $ports->port('research')->call(['action' => $a, 'payload' => $p]);
    $synth = fn(array $m, array $system) => $ports->port('eng.synth')->call(['action' => 'from_model', 'payload' => ['model' => $m, 'system' => $system]]);
    $out = [];

    // A. Неизвестная сущность: два ответа одной модели — один информационный поток, не независимые подтверждения.
    $gapA = $research('intake', ['subject' => 'obj:unknown_unit']);
    $out['gapA'] = ['subject' => $gapA['subject'], 'state' => $gapA['state']];
    $p1 = $research('proposal', ['gap_id' => $gapA['id'], 'provider' => 'alice', 'model' => 'alice-1', 'prompt' => 'q1', 'response' => 'thin shell unit', 'claims' => [['subject' => 'obj:unknown_unit', 'predicate' => 'has_wall', 'value' => '2', 'unit' => 'mm']]]);
    $p2 = $research('proposal', ['gap_id' => $gapA['id'], 'provider' => 'alice', 'model' => 'alice-1', 'prompt' => 'q2', 'response' => 'thin shell unit again']);
    $out['proposalA'] = ['origin_kind' => $p1['origin_kind'], 'trusted' => $p1['trusted'], 'ok' => $p1['ok'], 'sign' => $p1['claims'][0]['sign']];
    $out['independenceA'] = $research('claim.independence', ['source_ids' => [$p1['source_id'], $p2['source_id']]]);
    $out['modelA1'] = $research('model', $S['unknown']['a']);
    $out['matrixA'] = $research('qualify.matrix', ['entity_id' => 'obj:unknown_unit']);
    $out['modelA2'] = $research('model', $S['unknown']['b']);
    $out['qualifyA'] = $research('qualify', ['entity_id' => 'obj:unknown_unit']);
    $out['approveA'] = $research('qualify.approve', ['entity_id' => 'obj:unknown_unit', 'decision' => ['level' => 'A3'], 'human_confirmed' => true, 'confirmed_by' => 'owner:chief']);
    $out['seedA'] = $synth($out['modelA2'], $S['system']);

    // B. Новый узел привода: два независимых первоисточника → полная модель → ворота E4 → допуск E5 человеком.
    $entity = $S['drive']['entity_id'];
    $gapB = $research('intake', ['subject' => $entity]);
    $made = $research('claim', ['gap_id' => $gapB['id'], 'claims' => [['subject' => $entity, 'predicate' => 'rated_output', 'value' => '100', 'unit' => 'N*m']]]);
    $cid = (string)$made[0]['id'];
    $research('evidence', ['gap_id' => $gapB['id'], 'sources' => [
      ['source_id' => 'gost-1', 'locator' => 'https://std.example/1', 'kind' => 'gost', 'title' => 'GOST', 'origin_kind' => 'primary'],
      ['source_id' => 'meas-2', 'locator' => 'https://lab.example/2', 'kind' => 'measurement', 'title' => 'Bench', 'origin_kind' => 'primary'],
    ], 'claims' => [
      ['claim_id' => $cid, 'source_id' => 'gost-1', 'sign' => 'support', 'quote' => 'q1'],
      ['claim_id' => $cid, 'source_id' => 'meas-2', 'sign' => 'support', 'quote' => 'q2'],
    ]]);
    $out['buildB'] = $research('model', $S['drive']);
    $out['matrixB'] = $research('qualify.matrix', ['entity_id' => $entity]);
    $out['qualifyB'] = $research('qualify', ['entity_id' => $entity]);
    $da = new RitaDecisionAuthority($mem, 'research');
    $out['decisionB'] = $da->choose(['point' => 'admit-base-class', 'reversibility' => 'medium', 'norm' => 'tradeoff']);
    $out['approveB'] = $research('qualify.approve', ['entity_id' => $entity, 'decision' => $out['decisionB'], 'human_confirmed' => true, 'confirmed_by' => 'owner:chief', 'grounds' => 'review']);
    $out['transferB'] = $research('transfer', ['entity_id' => $entity]);

    // Раскладка допущенной модели в задание синтеза и синтез кандидата; повтор — тот же итог.
    $model = $research('model.view', ['entity_id' => $entity]);
    $out['modelB'] = ['status' => $model['status'], 'revision' => $model['revision']];
    $out['sliceB'] = $synth($model, $S['system']);
    $out['sliceB2'] = $synth($model, $S['system']);
    $out['sliceOutside'] = $synth($model, $S['outside']);

    // Приёмочный набор A: неизвестная сущность не допускается к синтезу.
    echo json_encode($out, JSON_UNESCAPED_UNICODE);
  `;
  try {
    const r = spawnSync('php', ['-d', 'memory_limit=1536M', '-r', code], {
      encoding: 'utf8', timeout: 300000, maxBuffer: 1 << 26,
      env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir, SCENARIO: JSON.stringify(scenario()) },
    });
    assert.equal(r.status, 0, r.stderr || r.stdout);
    return JSON.parse(r.stdout);
  } finally {
    rmSync(memDir, { recursive: true, force: true });
  }
}

/** Смысловая проекция среза: без случайных id источника, но со всем, что определяет итог. */
function projection(out) {
  return {
    gapA: out.gapA, proposalA: out.proposalA, independenceA: out.independenceA,
    matrixA: out.matrixA.summary, qualifyA: { ok: out.qualifyA.ok, verdict: out.qualifyA.verdict, status: out.qualifyA.status },
    approveA: { ok: out.approveA.ok, code: out.approveA.code },
    seedA: { ok: out.seedA.ok, missing: out.seedA.missing, code: out.seedA.seed.code },
    buildB: { schema: out.buildB.schema, status: out.buildB.status, revision: out.buildB.revision, missing: out.buildB.missing },
    matrixB: out.matrixB.summary, qualifyB: out.qualifyB,
    decisionB: out.decisionB, approveB: out.approveB,
    modelB: out.modelB, seedB: out.sliceB.seed,
    candidate: out.sliceB.candidates[0], sliceOutside: { ok: out.sliceOutside.ok, missing: out.sliceOutside.missing, code: out.sliceOutside.seed.code },
  };
}

test('r5: вертикальный срез — сущность → пакет → допущенная модель → кандидат синтеза', { skip: !hasPhp }, () => {
  const out = run();

  // A. Неизвестная сущность: пробел открыт, ответ модели — предложение, два ответа одной модели не независимы.
  assert.equal(out.gapA.state, 'E0_DISCOVERED');
  assert.equal(out.proposalA.origin_kind, 'model_proposal');
  assert.equal(out.proposalA.trusted, false, 'ответ модели не доказательство');
  assert.equal(out.proposalA.sign, 'context', 'знак предложения модели понижен до уточнения');
  assert.equal(out.independenceA.length, 1, 'два ответа одного провайдера — один поток');
  assert.equal(out.independenceA[0].size, 2);
  assert.equal(out.matrixA.summary.model_only, true, 'доказательство только из ответов моделей');
  assert.equal(out.matrixA.summary.independent_sources, 1, 'один источник — предложение модели, не независимые голоса');
  assert.equal(out.qualifyA.verdict, 'CONFLICTED', 'два непримиримых кандидата');
  assert.equal(out.approveA.ok, false, 'непримиримые кандидаты не допускаются');
  assert.equal(out.approveA.code, 'conflicted');
  assert.notEqual(out.qualifyA.status, 'E5_QUALIFIED', 'неизвестное не допускается к синтезу');
  assert.equal(out.seedA.ok, false);
  assert.equal(out.seedA.code, 'not-admitted', 'раскладка берёт только допущенные модели');
  assert.deepEqual(out.seedA.missing, ['not-admitted']);
  assert.deepEqual(out.seedA.seed.spec, null);

  // B. Новый узел привода: два независимых первоисточника → полная модель, ворота пройдены.
  assert.equal(out.matrixB.summary.supported, 1);
  assert.equal(out.matrixB.summary.independent_sources, 2, 'стандарт и стенд независимы');
  assert.equal(out.matrixB.summary.model_only, false);
  assert.equal(out.matrixB.claims[0].verdict, 'corroborated');
  assert.equal(out.buildB.schema, 'entity-model/1');
  assert.equal(out.buildB.status, 'E2_CANDIDATE');
  assert.deepEqual(out.buildB.missing, [], 'все обязательные разделы паспорта на месте');
  assert.equal(out.qualifyB.ok, true);
  assert.equal(out.qualifyB.verdict, 'QUALIFIED');
  assert.equal(out.qualifyB.status, 'E4_VALIDATED');

  // B2. Допуск E5: решение A3 (RitaDecisionAuthority) и подтверждение человека.
  assert.equal(out.decisionB.level, 'A3');
  assert.equal(out.approveB.ok, true);
  assert.equal(out.approveB.status, 'E5_QUALIFIED');
  assert.equal(out.approveB.confirmed_by, 'owner:chief');
  assert.equal(out.modelB.status, 'E5_QUALIFIED');

  // B3. Раскладка: носитель — родитель (подстановка), рабочая точка из свойств модели, спецификация синтеза.
  const seed = out.sliceB.seed;
  assert.equal(seed.ok, true);
  assert.equal(seed.entity_id, 'obj:worm_gearmotor');
  assert.equal(seed.carrier, 'obj:worm_gearbox', 'производный вид подставляется вместо родителя');
  assert.equal(seed.source, 'parent');
  assert.deepEqual(seed.units[0], { id: 'drive', concept: 'obj:worm_gearbox', out: { rpm: 300, T_Nm: 100 } });
  assert.equal(seed.units[1].concept, 'obj:screw_conveyor');
  assert.deepEqual(seed.limits.ratio, { min: 8, max: 80, value: 40, unit: '1' });
  assert.deepEqual(seed.findings, [], 'порты модели совпадают с каталогом');

  // B4. Синтезированный кандидат: готов, содержит допущенный узел, программа RCL-2 разбирается.
  assert.equal(out.sliceB.schema, 'rita-arch-cand-set/1');
  assert.equal(out.sliceB.ready, true, JSON.stringify(out.sliceB.missing));
  assert.ok(out.sliceB.candidates.length >= 1);
  const best = out.sliceB.candidates[0];
  assert.equal(best.ok, true, JSON.stringify(best.issues));
  assert.ok(best.units.some((u) => u.concept === 'obj:worm_gearbox'), 'допущенный узел в кандидате');
  assert.ok(best.units.some((u) => u.concept === 'obj:screw_conveyor'), 'нагрузка в кандидате');
  assert.ok(best.metrics.mass_kg > 0 && best.metrics.efficiency > 0);
  assert.deepEqual(parseRcl2(best.rcl.text).errors, [], best.rcl.text);
  assert.ok(best.links.length >= 1, 'порты узлов сведены связями');

  // B5. Область применимости: рабочая точка вне диапазона модели — честный отказ, а не тихое расширение.
  assert.equal(out.sliceOutside.ok, false);
  assert.equal(out.sliceOutside.seed.code, 'outside-applicability');
  assert.deepEqual(out.sliceOutside.missing, ['outside-applicability']);
});

test('r5: одинаковые входы — одинаковый итог (воспроизводимость среза)', { skip: !hasPhp, timeout: 600000 }, () => {
  const first = projection(run());
  const second = projection(run());
  assert.deepEqual(second, first, 'повторный прогон среза с теми же входами даёт тот же итог');
});
