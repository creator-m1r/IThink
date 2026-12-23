// r4: ворота допуска E5 с подтверждением человека (Rita/ai-engineer/30 §8–9, 33 §3.1 и §6.B, 34 §2.4–2.5):
// матрица доказательств, обязательные ворота, итоговые статусы QUALIFIED/PARTIAL/INCONCLUSIVE/CONFLICTED/
// UNSUPPORTED/REJECTED_WITH_EVIDENCE, допуск E5 только через RitaDecisionAuthority (не ниже A3) и подтверждение
// человека, неизменяемость ревизий, supersedes и откат. Негативные случаи — по 33 §7. Настоящий путь — порт research.
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { rmSync } from 'node:fs';
import os from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

function complete(entityId, extra = {}) {
  return {
    entity_id: entityId,
    definition: { name: entityId, essence: 'a body carrying a load', difference: 'unlike a column it bends' },
    taxonomy: { parent: 'obj:bar', class_kind: 'object' },
    properties: [{ name: 'span', kind: 'numeric', unit: 'mm', min: 100, max: 20000, value: 3000 }],
    ports: [{ name: 'support', direction: 'in', medium: 'load', unit: 'N' }],
    laws: [{ name: 'euler_bernoulli', formula: 'EI*y4=q', source_ref: 'gost-1' }],
    applicability: { domain: 'structural', conditions: ['static'] },
    evidence_refs: ['gost-1', 'paper-2'],
    validation_plan: [{ test: 'three_point_bend', expected: 'deflection < L/200', method: 'bench' }],
    ...extra,
  };
}

function scenario() {
  return {
    qualified: complete('obj:qualified'),
    modelonly: complete('obj:modelonly'),
    refuted: complete('obj:refuted'),
    partial: complete('obj:partial', { validation_plan: [] }),
    conflictedA: complete('obj:conflicted', { candidate: 'cand:a', definition: { name: 'A', essence: 'thin wall shell', difference: 'thin' } }),
    conflictedB: complete('obj:conflicted', { candidate: 'cand:b', definition: { name: 'B', essence: 'thick wall shell', difference: 'thick' } }),
    liskov1: complete('obj:liskov', { taxonomy: { parent: 'obj:bar', class_kind: 'object' } }),
    liskov2: complete('obj:liskov', { taxonomy: { parent: 'obj:other', class_kind: 'object' } }),
    badinv: complete('obj:badinv', { properties: [{ name: 'span', kind: 'numeric', unit: 'mm', min: 500, max: 100, value: 300 }] }),
    badunit: complete('obj:badunit', { properties: [{ name: 'span', kind: 'numeric', unit: '', min: 1, max: 2, value: 1 }] }),
    unsupported: complete('obj:unsupported', { evidence_refs: [], unknowns: ['support friction', 'wear rate'] }),
  };
}

function run() {
  const memDir = path.join(os.tmpdir(), `rita-qualify-${process.pid}-${Date.now()}-${Math.random().toString(36).slice(2)}`);
  const code = `
    putenv('RITA_AUTOSYNC=off'); putenv('RITA_CONTRACTS=');
    require 'Rita/brain/core/think/RitaThink.php';
    require_once 'Rita/brain/core/conscious/RitaDecisionAuthority.php';
    require_once 'Rita/brain/ports/RitaPorts.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $ports = new RitaPorts($mem);
    $S = json_decode((string)getenv('SCENARIO'), true);
    $call = fn(string $a, array $p = []) => $ports->port('research')->call(['action' => $a, 'payload' => $p]);
    $out = [];

    // Вспомогательное: пробел, утверждение и свидетельства по сущности.
    $seed = function (string $subject, array $claims, array $sources, string $sign = 'support') use ($call): array {
      $gap = $call('intake', ['subject' => $subject]);
      $made = $call('claim', ['gap_id' => $gap['id'], 'claims' => $claims]);
      $cid = (string)$made[0]['id'];
      $links = [];
      foreach ($sources as $s) $links[] = ['claim_id' => $cid, 'source_id' => $s['source_id'], 'sign' => $sign, 'quote' => 'q'];
      $ev = $call('evidence', ['gap_id' => $gap['id'], 'sources' => $sources, 'claims' => $links]);
      return ['gap' => $gap, 'claim_id' => $cid, 'ev' => $ev];
    };

    // A. Полная модель с независимым подтверждением: QUALIFIED, E4, затем допуск E5 с решением A3 и человеком.
    $seedA = $seed('obj:qualified',
      [['subject' => 'obj:qualified', 'predicate' => 'has_strength', 'value' => '240', 'unit' => 'MPa']],
      [['source_id' => 'p1', 'locator' => 'https://std.example/1', 'kind' => 'standard', 'title' => 'GOST', 'origin_kind' => 'primary'],
       ['source_id' => 'p2', 'locator' => 'https://journal.example/2', 'kind' => 'article', 'title' => 'Paper', 'origin_kind' => 'primary']]);
    $out['buildA'] = $call('model', $S['qualified']);
    $out['matrixA'] = $call('qualify.matrix', ['entity_id' => 'obj:qualified']);
    $out['qualifyA'] = $call('qualify', ['entity_id' => 'obj:qualified']);
    $da = new RitaDecisionAuthority($mem, 'research');
    $out['decisionA'] = $da->choose(['point' => 'admit-base-class', 'reversibility' => 'medium', 'norm' => 'tradeoff']);
    $out['approveA'] = $call('qualify.approve', ['entity_id' => 'obj:qualified', 'decision' => $out['decisionA'],
      'human_confirmed' => true, 'confirmed_by' => 'owner:chief', 'grounds' => 'review']);
    $out['rowA'] = $mem->row('SELECT status, name_ru, supersedes FROM rita_research_model WHERE entity_id = ? AND revision = 1', ['obj:qualified']);

    // Негативные ворота допуска: низкое полномочие, нет подтверждения человека, нет подтвердившего.
    $out['approveLow'] = $call('qualify.approve', ['entity_id' => 'obj:qualified', 'authority' => 'A0', 'human_confirmed' => true, 'confirmed_by' => 'owner']);
    $out['approveNoHuman'] = $call('qualify.approve', ['entity_id' => 'obj:qualified', 'decision' => $out['decisionA'], 'human_confirmed' => false]);
    $out['approveNoBy'] = $call('qualify.approve', ['entity_id' => 'obj:qualified', 'decision' => $out['decisionA'], 'human_confirmed' => true]);

    // Неизменяемость и откат: новая ревизия ссылается на прежнюю, прежняя строка не тронута, откат назад.
    $out['buildA2'] = $call('model', $S['qualified']);
    $out['rowA_after'] = $mem->row('SELECT status, name_ru FROM rita_research_model WHERE entity_id = ? AND revision = 1', ['obj:qualified']);
    $out['activeA'] = $call('model.active', ['entity_id' => 'obj:qualified']);
    $out['rollbackA'] = $call('model.rollback', ['entity_id' => 'obj:qualified', 'revision' => 1, 'grounds' => 'rollback:defect', 'actor' => 'owner']);
    $out['activeA2'] = $call('model.active', ['entity_id' => 'obj:qualified']);
    $out['rollbackNewer'] = $call('model.rollback', ['entity_id' => 'obj:qualified', 'revision' => 2]);
    $out['rev2Exists'] = (int)$mem->value('SELECT COUNT(*) FROM rita_research_model WHERE entity_id = ? AND revision = 2', ['obj:qualified']);
    $out['transA'] = $mem->rows('SELECT from_state, to_state, grounds FROM rita_research_transition WHERE entity_ref = ? ORDER BY seq', ['obj:qualified']);

    // B. Доказательство только из ответов внешних моделей: ворота пройдены, но допуск отказан (30 §6.3).
    $seed('obj:modelonly',
      [['subject' => 'obj:modelonly', 'predicate' => 'has_strength', 'value' => '200', 'unit' => 'MPa']],
      [['source_id' => 'm1', 'locator' => 'https://model.example/a', 'kind' => 'familyX', 'title' => 'Model A', 'origin_kind' => 'model_proposal'],
       ['source_id' => 'm2', 'locator' => 'https://model.example/b', 'kind' => 'familyX', 'title' => 'Model B', 'origin_kind' => 'model_proposal']]);
    $out['buildB'] = $call('model', $S['modelonly']);
    $out['matrixB'] = $call('qualify.matrix', ['entity_id' => 'obj:modelonly']);
    $out['approveB'] = $call('qualify.approve', ['entity_id' => 'obj:modelonly', 'decision' => $out['decisionA'], 'human_confirmed' => true, 'confirmed_by' => 'owner']);

    // C. Независимое опровержение: статус REJECTED_WITH_EVIDENCE, допуск отказан.
    $seed('obj:refuted',
      [['subject' => 'obj:refuted', 'predicate' => 'has_strength', 'value' => '999', 'unit' => 'MPa']],
      [['source_id' => 'r1', 'locator' => 'https://std.example/r1', 'kind' => 'standard', 'title' => 'R1', 'origin_kind' => 'primary'],
       ['source_id' => 'r2', 'locator' => 'https://std.example/r2', 'kind' => 'standard', 'title' => 'R2', 'origin_kind' => 'primary']], 'refute');
    $out['buildC'] = $call('model', $S['refuted']);
    $out['matrixC'] = $call('qualify.matrix', ['entity_id' => 'obj:refuted']);
    $out['qualifyC'] = $call('qualify', ['entity_id' => 'obj:refuted']);
    $out['approveC'] = $call('qualify.approve', ['entity_id' => 'obj:refuted', 'decision' => $out['decisionA'], 'human_confirmed' => true, 'confirmed_by' => 'owner']);

    // D. Неполная модель: ворота не пройдены, статус INCONCLUSIVE, допуск отказан.
    $out['buildD'] = $call('model', ['entity_id' => 'obj:partial', 'definition' => ['name' => 'P']]);
    $out['qualifyD'] = $call('qualify', ['entity_id' => 'obj:partial']);
    $out['approveD'] = $call('qualify.approve', ['entity_id' => 'obj:partial', 'decision' => $out['decisionA'], 'human_confirmed' => true, 'confirmed_by' => 'owner']);

    // E. Часть модели подтверждена, но ворота не полны (нет плана проверки): PARTIAL.
    $seed('obj:partial',
      [['subject' => 'obj:partial', 'predicate' => 'has_strength', 'value' => '240', 'unit' => 'MPa']],
      [['source_id' => 's1', 'locator' => 'https://std.example/s1', 'kind' => 'standard', 'title' => 'S1', 'origin_kind' => 'primary'],
       ['source_id' => 's2', 'locator' => 'https://journal.example/s2', 'kind' => 'article', 'title' => 'S2', 'origin_kind' => 'primary']]);
    $out['buildE'] = $call('model', $S['partial']);
    $out['qualifyE'] = $call('qualify', ['entity_id' => 'obj:partial']);

    // F. Непримиримые кандидаты: CONFLICTED, допуск отказан.
    $out['buildF1'] = $call('model', $S['conflictedA']);
    $out['buildF2'] = $call('model', $S['conflictedB']);
    $out['qualifyF'] = $call('qualify', ['entity_id' => 'obj:conflicted']);
    $out['approveF'] = $call('qualify.approve', ['entity_id' => 'obj:conflicted', 'decision' => $out['decisionA'], 'human_confirmed' => true, 'confirmed_by' => 'owner']);

    // G. Модель с неизвестными и без свидетельств: UNSUPPORTED.
    $out['buildG'] = $call('model', $S['unsupported']);
    $out['qualifyG'] = $call('qualify', ['entity_id' => 'obj:unsupported']);

    // H. Остановка человеком: STOPPED_BY_AUTHORITY.
    $out['buildH'] = $call('model', $S['qualified']);
    $out['qualifyH'] = $call('qualify', ['entity_id' => 'obj:qualified', 'stopped' => true]);

    // I. Негативные ворота по 33 §7: Лисков, противоречивые инварианты, несовместимые единицы.
    $out['liskov1'] = $call('model', $S['liskov1']);
    $out['liskov2'] = $call('model', $S['liskov2']);
    $out['qualifyLiskov'] = $call('qualify', ['entity_id' => 'obj:liskov', 'revision' => 2]);
    $out['buildInv'] = $call('model', $S['badinv']);
    $out['qualifyInv'] = $call('qualify', ['entity_id' => 'obj:badinv']);
    $out['buildUnit'] = $call('model', $S['badunit']);
    $out['qualifyUnit'] = $call('qualify', ['entity_id' => 'obj:badunit']);
    $out['stops'] = (int)$mem->value("SELECT COUNT(*) FROM rita_order WHERE version = 1 AND tbl = 'research.stop'");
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

test('r4: матрица доказательств, ворота E5 с подтверждением человека, статусы и откат', { skip: !hasPhp }, () => {
  const out = run();

  // 0. Данные итоговых статусов развёрнуты из базы знаний.
  assert.equal(out.stops, 7, 'семь статусов достаточности и остановки (30 §9)');

  // A. Полная модель: матрица доказательств, ворота, QUALIFIED и E4_VALIDATED.
  assert.equal(out.buildA.status, 'E2_CANDIDATE');
  assert.equal(out.matrixA.found, true);
  assert.equal(out.matrixA.summary.claims, 1);
  assert.equal(out.matrixA.summary.supported, 1);
  assert.equal(out.matrixA.summary.refuted, 0);
  assert.equal(out.matrixA.summary.independent_sources, 2, 'два независимых первоисточника');
  assert.equal(out.matrixA.summary.model_only, false);
  assert.deepEqual(out.matrixA.summary.missing, []);
  assert.equal(out.matrixA.claims[0].verdict, 'corroborated');
  assert.deepEqual(out.qualifyA.gates.map((g) => g.code), ['definition', 'taxonomy', 'units', 'evidence', 'applicability', 'validation', 'invariants', 'liskov']);
  assert.equal(out.qualifyA.ok, true);
  assert.equal(out.qualifyA.verdict, 'QUALIFIED');
  assert.equal(out.qualifyA.verdict_note, 'выполнены критерии допуска');
  assert.equal(out.qualifyA.status, 'E4_VALIDATED');

  // A2. Допуск E5: решение A3 от RitaDecisionAuthority + подтверждение человека.
  assert.equal(out.decisionA.level, 'A3', 'допуск базового класса — выбор между допустимыми (A3)');
  assert.equal(out.approveA.ok, true);
  assert.equal(out.approveA.status, 'E5_QUALIFIED');
  assert.equal(out.approveA.level, 'A3');
  assert.equal(out.approveA.confirmed_by, 'owner:chief');
  assert.equal(out.rowA.status, 'E5_QUALIFIED');

  // A3. Негативные ворота допуска: низкое полномочие, нет подтверждения, нет подтвердившего.
  assert.equal(out.approveLow.ok, false);
  assert.equal(out.approveLow.code, 'authority-too-low');
  assert.equal(out.approveLow.need, 'A3');
  assert.equal(out.approveNoHuman.ok, false);
  assert.equal(out.approveNoHuman.code, 'human-confirmation-required');
  assert.equal(out.approveNoBy.ok, false);
  assert.equal(out.approveNoBy.code, 'confirmer-required');

  // A4. Неизменяемость ревизий и supersedes: новая ревизия ссылается на прежнюю, прежняя строка не тронута.
  assert.equal(out.buildA2.revision, 2);
  assert.equal(out.buildA2.supersedes, 'obj:qualified#1');
  assert.equal(out.rowA_after.status, 'E5_QUALIFIED', 'старая ревизия не переписана');
  assert.equal(out.rowA_after.name_ru, out.rowA.name_ru);
  assert.equal(out.activeA, 2, 'действующая ревизия — последняя');

  // A5. Откат: указатель назад, новая ревизия сохранена, откат в append-only журнале.
  assert.equal(out.rollbackA.ok, true);
  assert.equal(out.rollbackA.active, 1);
  assert.equal(out.rollbackA.from_revision, 2);
  assert.equal(out.activeA2, 1);
  assert.equal(out.rev2Exists, 1, 'новая ревизия не удалена');
  assert.equal(out.rollbackNewer.ok, false);
  assert.equal(out.rollbackNewer.code, 'not-older-revision');
  assert.equal(out.transA[out.transA.length - 1].grounds, 'rollback:defect', 'откат записан в журнал');

  // B. Ответы моделей — не доказательство: ворота пройдены, но допуск отказан (30 §6.3).
  assert.equal(out.matrixB.summary.model_only, true);
  assert.equal(out.matrixB.claims[0].verdict, 'open', 'предложение модели не подтверждает');
  assert.equal(out.approveB.ok, false);
  assert.equal(out.approveB.code, 'model-proposal-not-evidence');

  // C. Независимое опровержение: REJECTED_WITH_EVIDENCE, допуск отказан.
  assert.equal(out.matrixC.summary.refuted, 1);
  assert.equal(out.qualifyC.verdict, 'REJECTED_WITH_EVIDENCE');
  assert.equal(out.approveC.ok, false);
  assert.equal(out.approveC.code, 'refuted-evidence');

  // D. Неполная модель: INCONCLUSIVE, ворота не пройдены, допуск отказан.
  assert.equal(out.qualifyD.ok, false);
  assert.equal(out.qualifyD.verdict, 'INCONCLUSIVE');
  assert.equal(out.approveD.ok, false);
  assert.equal(out.approveD.code, 'gates-not-passed');

  // E. Часть модели подтверждена, но ворот не хватает: PARTIAL.
  assert.equal(out.qualifyE.ok, false);
  assert.equal(out.qualifyE.verdict, 'PARTIAL');
  assert.ok(out.qualifyE.matrix.supported >= 1, 'часть утверждений подтверждена');

  // F. Непримиримые кандидаты: CONFLICTED, допуск отказан.
  assert.equal(out.qualifyF.verdict, 'CONFLICTED');
  assert.equal(out.approveF.ok, false);
  assert.equal(out.approveF.code, 'conflicted');

  // G. Неизвестные без свидетельств: UNSUPPORTED.
  assert.equal(out.qualifyG.verdict, 'UNSUPPORTED');

  // H. Остановка уполномоченным человеком: STOPPED_BY_AUTHORITY.
  assert.equal(out.qualifyH.verdict, 'STOPPED_BY_AUTHORITY');

  // I. Негативные ворота 33 §7: подстановка (Лисков), противоречивые инварианты, единицы.
  assert.equal(out.qualifyLiskov.ok, false);
  assert.equal(out.qualifyLiskov.gates.find((g) => g.code === 'liskov').ok, false, 'производный вид сменил родителя');
  assert.equal(out.qualifyInv.ok, false);
  assert.equal(out.qualifyInv.gates.find((g) => g.code === 'invariants').ok, false, 'нижний предел выше верхнего');
  assert.equal(out.qualifyUnit.ok, false);
  assert.equal(out.qualifyUnit.gates.find((g) => g.code === 'units').ok, false, 'у величины нет единицы');
});
