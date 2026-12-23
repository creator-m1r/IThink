import test from 'node:test';
import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);

function runPhp() {
  const source = `
    require 'Rita/brain/core/engineer/RitaChiefEngineer.php';
    $m = RitaMemory::open(':memory:'); $m->deploy();
    $task = [
      'spec' => ['schema' => 'rita-spec/1', 'goal' => ['id' => 'lift']],
      'budget' => 10,
      'need' => 1.0,
      'candidates' => [
        ['id' => 'light', 'title' => 'Light', 'metrics' => ['mass_kg' => 10, 'cost_rel' => 1.0], 'checks' => []],
        ['id' => 'failed', 'title' => 'Failed', 'metrics' => ['mass_kg' => 8, 'cost_rel' => 0.8], 'checks' => []]
      ],
      'stage_evidence' => [
        'i4' => ['light' => ['clash' => 0], 'failed' => ['clash' => 2]],
        'f2' => ['light' => ['minSafetyFactor' => 2.0], 'failed' => ['minSafetyFactor' => 0.5]]
      ]
    ];
    echo json_encode((new RitaChiefEngineer($m))->run($task), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
  `;
  return JSON.parse(execFileSync('php', ['-r', source], { cwd: root, encoding: 'utf8' }));
}

test('главный инженер проводит каскады через такты сердца и выбирает годный фронт', () => {
  const result = runPhp();
  assert.equal(result.format, 'rita-chief-cycle/1');
  assert.deepEqual(result.stages.map((stage) => stage.stage), ['i1', 'i2', 'f1', 'i4', 'f2', 'repair', 'pareto', 'i5']);
  assert.equal(result.stages[3].outcome, 'merged');
  assert.equal(result.stages[4].outcome, 'merged');
  assert.equal(result.stages[5].outcome, 'repaired');
  assert.equal(result.state, 'done');
  assert.equal(result.chosen, 'light');
  assert.equal(result.beats, 3);
  assert.deepEqual(result.pareto.map((candidate) => candidate.id), ['light']);
  assert.equal(result.pareto[0].min_safety, 2);
  assert.equal(result.pareto[0].clash, 0);
});

test('ограниченный бюджет оставляет обязательные каскады с явным следом остановки', () => {
  const result = runPhp();
  const stages = result.stages;
  assert.equal(stages.find((stage) => stage.stage === 'i4').beats, 1);
  assert.equal(stages.find((stage) => stage.stage === 'f2').beats, 1);
  assert.ok(stages.every((stage) => Number.isInteger(stage.beats) && stage.beats >= 0));
});

function runAuditPhp(audit) {
  const encoded = JSON.stringify(audit).replaceAll('\\', '\\\\').replaceAll("'", "\\'");
  const source = `
    require 'Rita/brain/core/engineer/RitaIndependentAudit.php';
    $m = RitaMemory::open(':memory:'); $m->deploy();
    $audit = json_decode('${encoded}', true, 512, JSON_THROW_ON_ERROR);
    echo json_encode((new RitaIndependentAudit($m))->audit($audit), JSON_THROW_ON_ERROR);
  `;
  return JSON.parse(execFileSync('php', ['-r', source], { cwd: root, encoding: 'utf8' }));
}

test('S3* independently balances force, energy, mass, robustness and clean geometry', () => {
  const result = runAuditPhp({
    forces: [{ vector: [0, 0, -120] }],
    reactions: [{ vector: [0, 0, 120] }],
    moments: [{ vector: [0, 0, 0] }],
    energy_in: 1000,
    energy_out: 1000,
    bodies: [{ volume_mm3: 2000000, density_kg_m3: 7800 }],
    expected_mass_kg: 15.6,
    safety_factor: 1.44,
    clean_clash: 0
  });
  assert.equal(result.format, 'rita-independent-audit/1');
  assert.equal(result.state, 'passed');
  assert.equal(result.passed, true);
  assert.equal(result.checks.equilibrium.force_residual, 0);
  assert.equal(result.checks.mass.actual_kg, 15.6);
  assert.equal(result.checks.robustness.robust_safety, 1.2);
  assert.equal(result.summary.passed, 5);
});

test('S3* rejects unbalanced load and a safety factor below the +20% requirement', () => {
  const result = runAuditPhp({
    forces: [{ x: 0, y: 0, z: -101 }],
    reactions: [{ x: 0, y: 0, z: 100 }],
    moments: [{ x: 0, y: 0, z: 0 }],
    energy_in: 500,
    energy_out: 500,
    mass_kg: 4,
    expected_mass_kg: 4,
    safety_factor: 1.1,
    clean_clash: 0
  });
  assert.equal(result.state, 'failed');
  assert.equal(result.passed, false);
  assert.equal(result.checks.equilibrium.state, 'failed');
  assert.equal(result.checks.robustness.robust_safety, 1.1 / 1.2);
});

test('RitaChiefEngineer runs S3* before the release stage when audit evidence is supplied', () => {
  const audit = JSON.stringify({
    forces: [{ vector: [0, 0, -10] }], reactions: [{ vector: [0, 0, 10] }], moments: [{ vector: [0, 0, 0] }],
    energy_in: 2, energy_out: 2, mass_kg: 1, expected_mass_kg: 1, safety_factor: 1.2, clean_clash: 0
  }).replaceAll('\\', '\\\\').replaceAll("'", "\\'");
  const source = `
    require 'Rita/brain/core/engineer/RitaChiefEngineer.php';
    $m = RitaMemory::open(':memory:'); $m->deploy();
    $audit = json_decode('${audit}', true, 512, JSON_THROW_ON_ERROR);
    $task = [
      'spec' => ['schema' => 'rita-spec/1'], 'budget' => 10,
      'candidates' => [['id' => 'audited', 'metrics' => ['mass_kg' => 1, 'cost_rel' => 1], 'checks' => []]],
      'stage_evidence' => ['i4' => ['audited' => ['clash' => 0]], 'f2' => ['audited' => ['minSafetyFactor' => 2]]],
      'audit' => $audit
    ];
    echo json_encode((new RitaChiefEngineer($m))->run($task), JSON_THROW_ON_ERROR);
  `;
  const result = JSON.parse(execFileSync('php', ['-r', source], { cwd: root, encoding: 'utf8' }));
  assert.equal(result.audit.state, 'passed');
  assert.equal(result.audit.summary.passed, 5);
  assert.equal(result.state, 'done');
});

function runChief(task, extra = '') {
  const encoded = JSON.stringify(task).replaceAll('\\', '\\\\').replaceAll("'", "\\'");
  const source = `
    require 'Rita/brain/core/engineer/RitaChiefEngineer.php';
    $m = RitaMemory::open(':memory:'); $m->deploy();
    $task = json_decode('${encoded}', true, 512, JSON_THROW_ON_ERROR);
    $chief = new RitaChiefEngineer($m);
    $out = ['cycle' => $chief->run($task), 'signals' => $chief->signals()];
    ${extra}
    echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
  `;
  return JSON.parse(execFileSync('php', ['-r', source], { cwd: root, encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off' } }));
}

const HEALTHY_TASK = {
  spec: { schema: 'rita-spec/1', goal: { id: 'lift' } },
  budget: 10,
  need: 1.0,
  candidates: [
    { id: 'light', title: 'Light', metrics: { mass_kg: 10, cost_rel: 1.0 }, checks: [] },
    { id: 'failed', title: 'Failed', metrics: { mass_kg: 8, cost_rel: 0.8 }, checks: [] }
  ],
  stage_evidence: {
    i4: { light: { clash: 0 }, failed: { clash: 2 } },
    f2: { light: { minSafetyFactor: 2.0 }, failed: { minSafetyFactor: 0.5 } }
  }
};

test('алгедонический канал: здоровый круг не поднимает сигнал, а мерила и фраза берутся из данных', () => {
  const out = runChief(HEALTHY_TASK, `$out['ok_title'] = $m->value("SELECT title_ru FROM rita_health_rule WHERE code = 'ok'");`);
  const a = out.cycle.algedonic;
  assert.equal(a.format, 'rita-algedonic/1');
  assert.equal(a.severity, 'ok');
  assert.equal(a.raise, false);
  assert.equal(a.signal_id, null);
  assert.equal(a.channel, 'owner');
  assert.equal(a.metrics.candidates, 2);
  assert.equal(a.metrics.viable, 1);
  assert.equal(a.metrics.pareto, 1);
  assert.equal(a.metrics.chosen_safety, 2);
  assert.equal(a.metrics.beats, 3);
  assert.equal(a.reasons.length, 0);
  assert.equal(a.summary, out.ok_title, 'русская фраза — строка rita_health_rule, а не код');
  assert.match(a.summary, /здоров/);
  assert.deepEqual(out.signals, [], 'здоровый круг владельцу не пишет');
});

test('алгедонический канал: ни одной годной схемы — боль владельцу и запись в rita_health_signal', () => {
  const task = {
    spec: { schema: 'rita-spec/1' }, budget: 10, need: 1.0,
    candidates: [
      { id: 'a', metrics: { mass_kg: 5, cost_rel: 1 }, checks: [] },
      { id: 'b', metrics: { mass_kg: 6, cost_rel: 1 }, checks: [] }
    ],
    stage_evidence: { i4: { a: { clash: 3 }, b: { clash: 1 } }, f2: { a: { minSafetyFactor: 2 }, b: { minSafetyFactor: 2 } } }
  };
  const out = runChief(task, `$out['closed'] = $chief->acknowledge((int)$out['signals'][0]['id']);`);
  const a = out.cycle.algedonic;
  assert.equal(a.severity, 'pain');
  assert.equal(a.raise, true);
  assert.ok(Number.isInteger(a.signal_id) && a.signal_id > 0);
  assert.deepEqual(a.reasons.map((r) => r.code), ['no_viable_candidate']);
  assert.equal(a.metrics.viable, 0);
  assert.match(a.summary, /ни одна схема/);
  assert.equal(out.signals.length, 1, 'сигнал копится до прочтения владельцем');
  assert.equal(out.signals[0].severity, 'pain');
  assert.equal(out.signals[0].code, 'no_viable_candidate');
  assert.equal(out.signals[0].metrics.candidates, 2);
  assert.equal(out.closed, 1);
});

test('алгедонический канал: запас выбранного варианта ниже удобного — тихая тревога, а не отказ', () => {
  const task = {
    spec: { schema: 'rita-spec/1' }, budget: 10, need: 1.0,
    candidates: [{ id: 'thin', metrics: { mass_kg: 4, cost_rel: 1 }, checks: [] }],
    stage_evidence: { i4: { thin: { clash: 0 } }, f2: { thin: { minSafetyFactor: 1.0 } } }
  };
  const out = runChief(task);
  const a = out.cycle.algedonic;
  assert.equal(out.cycle.state, 'done');
  assert.equal(a.severity, 'attention');
  assert.equal(a.raise, true);
  assert.deepEqual(a.reasons.map((r) => r.code), ['thin_margin']);
  assert.equal(a.metrics.chosen_safety, 1);
  assert.equal(out.signals[0].code, 'thin_margin');
});
