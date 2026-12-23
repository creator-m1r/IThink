// r3: конкурирующие кандидатные модели сущностей (Rita/ai-engineer/30 §7–8, 33 §6.A): две непримиримые модели
// одной сущности сохраняются обе, без усреднения; расхождения фиксируются, состояние — E3_HYPOTHESIS; нехватка
// обязательных разделов паспорта открывает исследовательский пробел. Holdout: три сущности из разных областей —
// несущий брус (механика), сосуд под давлением (прочность), незнакомая среда (неизвестное). Настоящий путь — порт research.
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { rmSync } from 'node:fs';
import os from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

function scenario() {
  const shell = (candidate, essence, wall, diam, law) => ({
    entity_id: 'obj:vessel', candidate,
    definition: { name: candidate, essence, difference: candidate },
    taxonomy: { parent: 'obj:shell', class_kind: 'object' },
    properties: [{ name: 'wall_thickness', kind: 'numeric', unit: 'mm', min: wall[0], max: wall[1], value: wall[2] },
      { name: 'diameter', kind: 'numeric', unit: 'mm', min: diam[0], max: diam[1], value: diam[2] }],
    ports: [{ name: 'inlet', direction: 'in', medium: 'fluid', unit: 'kg/s' }],
    laws: [{ name: 'hoop', formula: law, source_ref: 'std-1' }],
    applicability: { domain: 'pressure', conditions: ['internal pressure'] },
    evidence_refs: ['std-1'],
    validation_plan: [{ test: 'burst', expected: 'no rupture', method: 'bench' }],
  });
  return {
    beam: {
      entity_id: 'obj:beam',
      definition: { name: 'Beam', essence: 'long bar carrying transverse load in bending', difference: 'bends, unlike a column' },
      taxonomy: { parent: 'obj:bar', class_kind: 'object' },
      properties: [{ name: 'span', kind: 'numeric', unit: 'mm', min: 100, max: 20000, value: 3000 },
        { name: 'load', kind: 'numeric', unit: 'N', min: 0, max: 1000000, value: 5000 },
        { name: 'grade', kind: 'qualitative', unit: '' }],
      relations: [{ rel: 'part_of', target: 'obj:frame', cardinality: 'many' }],
      ports: [{ name: 'support', direction: 'in', medium: 'load', unit: 'N' },
        { name: 'free_end', direction: 'out', medium: 'deflection', unit: 'mm' }],
      laws: [{ name: 'euler_bernoulli', formula: 'EI*y4=q', source_ref: 'gost-1' }],
      applicability: { domain: 'structural', conditions: ['static', 'small deflection'] },
      behavior_rules: ['elastic range only'],
      contraindications: ['dynamic impact', 'post-buckling'],
      failure_modes: ['yielding'], unknowns: ['support friction'],
      evidence_refs: ['gost-1', 'paper-2'],
      validation_plan: [{ test: 'three_point_bend', expected: 'deflection < L/200', method: 'bench' }],
    },
    thin: shell('cand:thin', 'thin-wall cylindrical shell', [1, 4, 2], [100, 200, 150], 'p*r/t'),
    thick: shell('cand:thick', 'thick-wall cylindrical shell', [10, 40, 20], [100, 400, 300], 'lame'),
    unknown: { entity_id: 'obj:unknownmedium', definition: { name: 'Unknown medium' } },
  };
}

function run() {
  const memDir = path.join(os.tmpdir(), `rita-models-${process.pid}-${Date.now()}-${Math.random().toString(36).slice(2)}`);
  const code = `
    putenv('RITA_AUTOSYNC=off'); putenv('RITA_CONTRACTS=');
    require 'Rita/brain/core/think/RitaThink.php';
    require_once 'Rita/brain/ports/RitaPorts.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $ports = new RitaPorts($mem);
    $S = json_decode((string)getenv('SCENARIO'), true);
    $call = fn(string $a, array $p = []) => $ports->port('research')->call(['action' => $a, 'payload' => $p]);
    $out = [];
    $out['beam'] = $call('model', $S['beam']);
    $out['beam_check'] = RitaContract::check('research-model', $out['beam']);
    $out['beam_qualify'] = $call('qualify', ['entity_id' => 'obj:beam']);
    $out['thin'] = $call('model', $S['thin']);
    $out['thin_check'] = RitaContract::check('research-model', $out['thin']);
    $out['thick'] = $call('model', $S['thick']);
    $out['thick_check'] = RitaContract::check('research-model', $out['thick']);
    $out['candidates'] = $call('model.candidates', ['entity_id' => 'obj:vessel']);
    $out['competing'] = $call('model.competing', ['entity_id' => 'obj:vessel']);
    $out['conflicts'] = $call('model.conflicts', ['entity_id' => 'obj:vessel']);
    $out['reconcile'] = $call('model.reconcile', ['entity_id' => 'obj:vessel', 'candidate_a' => 'cand:thin', 'candidate_b' => 'cand:thick']);
    $out['thin_view'] = $call('model.view', ['entity_id' => 'obj:vessel', 'revision' => (int)$out['thin']['revision']]);
    $out['thick_view'] = $call('model.view', ['entity_id' => 'obj:vessel', 'revision' => (int)$out['thick']['revision']]);
    $out['model_rows'] = (int)$mem->value("SELECT COUNT(*) FROM rita_research_model WHERE entity_id = 'obj:vessel'");
    $out['conflict_rows'] = (int)$mem->value("SELECT COUNT(*) FROM rita_research_model_conflict WHERE entity_id = 'obj:vessel'");
    $out['unknown'] = $call('model', $S['unknown']);
    $out['unknown_check'] = RitaContract::check('research-model', $out['unknown']);
    $out['gap'] = $call('view', ['id' => $out['unknown']['research_gap']]);
    $out['gap_count'] = (int)$mem->value("SELECT COUNT(*) FROM rita_research_gap WHERE subject = 'obj:unknownmedium'");
    $out['unknown2'] = $call('model', $S['unknown']);
    $out['gap_count2'] = (int)$mem->value("SELECT COUNT(*) FROM rita_research_gap WHERE subject = 'obj:unknownmedium'");
    echo json_encode($out, JSON_UNESCAPED_UNICODE);
  `;
  try {
    const r = spawnSync('php', ['-d', 'memory_limit=1536M', '-r', code], {
      encoding: 'utf8', timeout: 120000,
      env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir, SCENARIO: JSON.stringify(scenario()) },
    });
    assert.equal(r.status, 0, r.stderr || r.stdout);
    return JSON.parse(r.stdout);
  } finally {
    rmSync(memDir, { recursive: true, force: true });
  }
}

test('r3: конкурирующие кандидатные модели, конфликты и область применимости', { skip: !hasPhp }, () => {
  const out = run();

  // 1. Полная модель из механики: 14 разделов, область применимости и противопоказания, ворота пройдены.
  assert.deepEqual(out.beam_check, []);
  assert.equal(out.beam.schema, 'entity-model/1');
  assert.equal(out.beam.candidate, '');
  assert.equal(out.beam.revision, 1);
  assert.equal(out.beam.supersedes, null);
  assert.deepEqual(out.beam.missing, [], 'обязательные разделы на месте');
  assert.equal(out.beam.research_gap, null);
  assert.deepEqual(out.beam.conflicts, []);
  assert.deepEqual(out.beam.contraindications, ['dynamic impact', 'post-buckling']);
  assert.deepEqual(out.beam.behavior_rules, ['elastic range only']);
  assert.equal(out.beam.applicability.domain, 'structural');
  assert.equal(out.beam_qualify.ok, true);
  assert.equal(out.beam_qualify.status, 'E4_VALIDATED');

  // 2. Первый кандидат сосуда — обычная ревизия без расхождений.
  assert.equal(out.thin.candidate, 'cand:thin');
  assert.equal(out.thin.revision, 1);
  assert.equal(out.thin.status, 'E2_CANDIDATE');
  assert.deepEqual(out.thin.conflicts, []);
  assert.deepEqual(out.thin_check, []);

  // 3. Второй, несводимый кандидат: обе модели сохранены, расхождения зафиксированы, состояние E3_HYPOTHESIS.
  assert.deepEqual(out.thick_check, []);
  assert.equal(out.thick.candidate, 'cand:thick');
  assert.equal(out.thick.revision, 2);
  assert.equal(out.thick.status, 'E3_HYPOTHESIS');
  assert.equal(out.thick.conflicts.length, 4, 'определение, диапазон толщины, значение диаметра и закон расходятся');
  const kinds = out.thick.conflicts.map((c) => c.kind).sort();
  assert.deepEqual(kinds, ['law', 'premise', 'range', 'value']);
  const range = out.thick.conflicts.find((c) => c.kind === 'range');
  assert.equal(range.subject, 'wall_thickness');
  assert.deepEqual([range.value_a, range.value_b].sort(), ['1..4', '10..40'], 'непересекающиеся диапазоны сохранены как есть');

  // 4. Обе ветви живы: две строки модели, обе в состоянии гипотезы, обе причины записаны.
  assert.equal(out.model_rows, 2, 'ни одна модель не выброшена');
  assert.equal(out.conflict_rows, 4);
  assert.deepEqual(out.candidates.map((c) => c.candidate), ['cand:thick', 'cand:thin']);
  assert.deepEqual(out.candidates.map((c) => c.status), ['E3_HYPOTHESIS', 'E3_HYPOTHESIS']);
  assert.equal(out.competing.state, 'E3_HYPOTHESIS');
  assert.equal(out.competing.irreconcilable, true);
  assert.equal(out.competing.conflicts.length, 4);

  // 5. Усреднение запрещено: сведение непримиримых отказано, значения обеих моделей не смешаны.
  assert.equal(out.reconcile.ok, false);
  assert.equal(out.reconcile.code, 'irreconcilable');
  assert.equal(out.reconcile.conflicts.length, 4);
  assert.equal(out.thin_view.properties.find((p) => p.name === 'wall_thickness').value, 2);
  assert.equal(out.thick_view.properties.find((p) => p.name === 'wall_thickness').value, 20);

  // 6. Незнакомая среда: нехватка обязательных разделов открывает исследовательский пробел, а не пустой класс.
  assert.deepEqual(out.unknown_check, []);
  assert.ok(out.unknown.missing.length >= 6);
  assert.ok(out.unknown.missing.includes('properties') && out.unknown.missing.includes('evidence'));
  assert.ok(typeof out.unknown.research_gap === 'string' && out.unknown.research_gap.length > 0);
  assert.equal(out.gap.subject, 'obj:unknownmedium');
  assert.deepEqual(out.gap.missing_claims, out.unknown.missing, 'пробел перечисляет недостающее');
  assert.equal(out.gap.state, 'E0_DISCOVERED');

  // 7. Повторный разбор не плодит пробелы: тот же пробел переиспользуется.
  assert.equal(out.unknown2.research_gap, out.unknown.research_gap);
  assert.equal(out.gap_count, 1);
  assert.equal(out.gap_count2, 1);
});
