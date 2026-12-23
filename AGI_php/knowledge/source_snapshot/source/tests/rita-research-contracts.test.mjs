// Исследовательский контур Риты (Rita/ai-engineer/30, 31, 33; r1-1): контракты research-gap/1, evidence-package/1,
// entity-model/1, недостающий DDL 99-research.sql, порт research и отказ импорта неизвестного в постоянную память.
// Проверяется настоящий путь через порт: пробел → утверждения → свидетельства с происхождением → кандидатная
// модель → формальные ворота → отказ переноса. Ответ модели — предложение, не доказательство (30 §6.3).
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { rmSync } from 'node:fs';
import os from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

const TABLES = ['rita_research_gap', 'rita_research_claim', 'rita_research_claim_evidence', 'rita_research_evidence',
  'rita_research_source_link', 'rita_research_model', 'rita_research_model_relation', 'rita_research_model_port',
  'rita_research_transition', 'rita_improvement_case', 'rita_improvement_run'];

function scenario() {
  const complete = {
    entity_id: 'obj:unknownflux',
    definition: { name: 'Unknown flux', essence: 'a flow of an unknown medium', difference: 'not modeled before' },
    taxonomy: { parent: 'obj:thing', class_kind: 'object' },
    properties: [{ name: 'mass_flow', kind: 'numeric', unit: 'kg/s', min: 0, max: 100, value: 5 },
      { name: 'colour', kind: 'qualitative', unit: '' }],
    relations: [{ rel: 'is_a', target: 'obj:thing', cardinality: '1' }],
    ports: [{ name: 'inlet', direction: 'in', medium: 'fluid', unit: 'kg/s' }, { name: 'outlet', direction: 'out', medium: 'fluid', unit: 'kg/s' }],
    laws: [{ name: 'conservation', formula: 'm_in = m_out', source_ref: 'revd-1' }],
    applicability: { domain: 'industry', conditions: ['steady'] },
    failure_modes: ['clogging'], unknowns: ['wear'], evidence_refs: ['revd-1', 'revd-3'],
    validation_plan: [{ test: 'flow', expected: '5', method: 'measure' }],
  };
  return {
    gap: { subject: 'obj:unknownflux', context: 'asked to size a line for an unknown medium', created_from: { kind: 'doubt', ref: 'rita_doubt:1' } },
    claims: [{ subject: 'obj:unknownflux', predicate: 'has_density', value: '1.2', unit: 'kg/m3', kind: 'material', assumptions: ['room condition'], open_questions: ['temperature range'] }],
    sources: [
      { source_id: 'm1', locator: 'https://model.example/a', kind: 'familyX', title: 'Model A', origin_kind: 'model_proposal' },
      { source_id: 'm2', locator: 'https://model.example/b', kind: 'familyX', title: 'Model B', origin_kind: 'model_proposal' },
      { source_id: 'p1', locator: 'https://std.example/gost', kind: 'standard', title: 'GOST', origin_kind: 'primary' },
      { source_id: 'p2', locator: 'https://journal.example/paper', kind: 'article', title: 'Paper', origin_kind: 'primary' },
    ],
    complete,
    incomplete: { entity_id: 'obj:incomplete', definition: { name: 'Incomplete' } },
  };
}

function run() {
  const memDir = path.join(os.tmpdir(), `rita-research-${process.pid}-${Date.now()}-${Math.random().toString(36).slice(2)}`);
  const code = `
    putenv('RITA_AUTOSYNC=off'); putenv('RITA_CONTRACTS=');
    require 'Rita/brain/core/think/RitaThink.php';
    require_once 'Rita/brain/ports/RitaPorts.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $ports = new RitaPorts($mem);
    $S = json_decode((string)getenv('SCENARIO'), true);
    $call = fn(string $a, array $p = []) => $ports->port('research')->call(['action' => $a, 'payload' => $p]);
    $out = ['tables' => [], 'order' => (int)$mem->value("SELECT COUNT(*) FROM rita_order WHERE version = 1 AND tbl LIKE 'research.%'")];
    foreach (json_decode(getenv('TABLES'), true) as $t) $out['tables'][$t] = (int)$mem->value('SELECT COUNT(*) FROM ' . $t);
    $perm = fn() => ['concept' => (int)$mem->value('SELECT COUNT(*) FROM rita_concept'),
      'relation' => (int)$mem->value('SELECT COUNT(*) FROM rita_relation'), 'measure' => (int)$mem->value('SELECT COUNT(*) FROM rita_measure')];
    $out['perm_before'] = $perm();
    $gap = $call('intake', $S['gap']);
    $out['gap'] = $gap;
    $out['gap_check'] = RitaContract::check('research-gap', $gap);
    $claims = $call('claim', ['gap_id' => $gap['id'], 'claims' => $S['claims']]);
    $cid = (string)$claims[0]['id'];
    $out['claim_id'] = $cid;
    $ev = $call('evidence', ['gap_id' => $gap['id'], 'sources' => $S['sources'], 'claims' => [
      ['claim_id' => $cid, 'source_id' => 'm1', 'sign' => 'support', 'quote' => 'model says so'],
      ['claim_id' => $cid, 'source_id' => 'm2', 'sign' => 'support', 'quote' => 'other model says so'],
      ['claim_id' => $cid, 'source_id' => 'p1', 'sign' => 'support', 'quote' => 'measured'],
      ['claim_id' => $cid, 'source_id' => 'p2', 'sign' => 'support', 'quote' => 'measured again'],
    ]]);
    $out['ev'] = $ev;
    $out['ev_check'] = RitaContract::check('research-evidence', $ev);
    $out['claim_signs'] = $mem->rows('SELECT sign, COUNT(*) AS n FROM rita_research_claim_evidence WHERE claim_id = ? GROUP BY sign', [$cid]);
    $out['claim_status'] = (string)$mem->value('SELECT status FROM rita_research_claim WHERE id = ?', [$cid]);
    $model = $call('model', $S['complete']);
    $out['model'] = $model;
    $out['model_check'] = RitaContract::check('research-model', $model);
    $out['qualify'] = $call('qualify', ['entity_id' => 'obj:unknownflux']);
    $model2 = $call('model', $S['complete']);
    $out['model2'] = ['revision' => $model2['revision'], 'supersedes' => $model2['supersedes']];
    $out['incomplete'] = $call('model', $S['incomplete']);
    $out['incomplete_qualify'] = $call('qualify', ['entity_id' => 'obj:incomplete']);
    $out['import'] = $call('import', ['entity_id' => 'obj:unknownflux']);
    $out['transfer'] = $call('transfer', ['entity_id' => 'obj:unknownflux']);
    $out['perm_after'] = $perm();
    $out['e5_low'] = $call('transition', ['entity_ref' => $gap['id'], 'to_state' => 'E5_QUALIFIED', 'grounds' => 'try', 'actor' => 'rita', 'authority' => 'A0']);
    $out['e5_ok'] = $call('transition', ['entity_ref' => $gap['id'], 'to_state' => 'E5_QUALIFIED', 'grounds' => 'review', 'actor' => 'owner', 'authority' => 'A3']);
    $out['transitions'] = $mem->rows('SELECT from_state, to_state FROM rita_research_transition WHERE entity_ref = ? ORDER BY seq, at, id', [$gap['id']]);
    $imp = $call('improve.open', ['defect' => 'defect-1', 'reproducer_ref' => 'rita_error:1', 'owner' => 'rita']);
    $out['imp'] = $imp;
    $out['imp_run'] = $call('improve.report', ['case_id' => $imp['id'], 'run' => ['candidate_kind' => 'baseline', 'dataset' => 'd1', 'seed' => '1', 'metrics' => ['err' => 0.1], 'verdict' => 'ok']]);
    $out['imp_dec'] = $call('improve.decide', ['case_id' => $imp['id'], 'decision' => 'keep_baseline', 'grounds' => 'holdout worse', 'rollback_ref' => 'none']);
    $out['imp_rows'] = [(int)$mem->value('SELECT COUNT(*) FROM rita_improvement_case'), (int)$mem->value('SELECT COUNT(*) FROM rita_improvement_run')];
    echo json_encode($out, JSON_UNESCAPED_UNICODE);
  `;
  try {
    const r = spawnSync('php', ['-d', 'memory_limit=1536M', '-r', code], {
      encoding: 'utf8', timeout: 120000,
      env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir, SCENARIO: JSON.stringify(scenario()), TABLES: JSON.stringify(TABLES) },
    });
    assert.equal(r.status, 0, r.stderr || r.stdout);
    return JSON.parse(r.stdout);
  } finally {
    rmSync(memDir, { recursive: true, force: true });
  }
}

test('исследовательский контур: DDL, контракты, порт research и отказ переноса в постоянную память', { skip: !hasPhp }, () => {
  const out = run();

  // 1. Недостающие таблицы развёрнуты идемпотентно, словари состояний и норм — строки данных.
  for (const t of TABLES) assert.equal(out.tables[t], 0, `${t} пуста при развёртывании`);
  assert.ok(out.order >= 40, `словари research.*: ${out.order}`);

  // 2. Пробел знания: контракт research-gap/1, недостающие утверждения из данных, старт E0.
  assert.deepEqual(out.gap_check, []);
  assert.equal(out.gap.schema, 'research-gap/1');
  assert.equal(out.gap.state, 'E0_DISCOVERED');
  assert.deepEqual(out.gap.missing_claims, ['definition', 'material', 'geometry', 'law', 'limit']);
  assert.deepEqual(out.gap.created_from, { kind: 'doubt', ref: 'rita_doubt:1' });
  assert.equal(out.gap.budget.currency, 'rub');
  assert.equal(out.gap.budget.time_s, 900);
  assert.ok(out.gap.id.length > 0 && out.gap.opened_at.length > 0);

  // 3. Доказательный пакет: контракт evidence-package/1, граф зависимости источников.
  assert.deepEqual(out.ev_check, []);
  assert.equal(out.ev.schema, 'evidence-package/1');
  assert.equal(out.ev.sources.length, 4);
  const dep = out.ev.source_dependencies.find((d) => d.kind === 'model_family');
  assert.ok(dep, 'две модели одного семейства связаны зависимостью model_family');
  assert.deepEqual([dep.source_a, dep.source_b].sort(), ['m1', 'm2']);
  assert.equal(out.ev.source_dependencies.length, 1);

  // 4. Ответ модели — предложение, не доказательство: знак support у model_proposal понижен до context.
  const modelSigns = out.ev.claims.filter((c) => c.source_id === 'm1' || c.source_id === 'm2').map((c) => c.sign);
  assert.deepEqual(modelSigns, ['context', 'context']);
  const signs = Object.fromEntries(out.claim_signs.map((r) => [r.sign, Number(r.n)]));
  assert.equal(signs.support, 2, 'только первоисточники поддержали утверждение');
  assert.equal(signs.context, 2, 'предложения моделей уточняют, но не подтверждают');
  assert.equal(out.claim_status, 'corroborated', 'два независимых первоисточника — подтверждено');
  // Независимых источников два: m1 и m2 связаны зависимостью и не считаются.
  const linked = new Set(out.ev.source_dependencies.flatMap((d) => [d.source_a, d.source_b]));
  assert.equal(out.ev.sources.filter((s) => !linked.has(s.source_id)).length, 2);

  // 5. Кандидатная модель: контракт entity-model/1, ревизия и предшественник.
  assert.deepEqual(out.model_check, []);
  assert.equal(out.model.schema, 'entity-model/1');
  assert.equal(out.model.revision, 1);
  assert.equal(out.model.supersedes, null);
  assert.equal(out.model.properties.find((p) => p.name === 'mass_flow').unit, 'kg/s');
  assert.equal(out.model.ports.find((p) => p.name === 'outlet').direction, 'out');
  assert.equal(out.model.status, 'E2_CANDIDATE');
  assert.equal(out.model2.revision, 2);
  assert.equal(out.model2.supersedes, 'obj:unknownflux#1', 'новая ревизия ссылается на прежнюю');

  // 6. Формальные ворота: полная модель проходит и переходит в E4_VALIDATED.
  assert.equal(out.qualify.ok, true);
  assert.deepEqual(out.qualify.gates.map((g) => g.code), ['definition', 'taxonomy', 'units', 'evidence', 'applicability', 'validation', 'invariants', 'liskov']);
  assert.equal(out.qualify.status, 'E4_VALIDATED');
  assert.equal(out.incomplete_qualify.ok, false, 'неполная модель не допускается');

  // 7. Перенос в постоянную память отказывается: неизвестное не попадает в rita_concept/rita_relation/rita_measure.
  assert.equal(out.import.ok, false);
  assert.equal(out.import.code, 'trusted-permanent-context-unavailable');
  assert.equal(out.import.package.ready, false);
  assert.equal(out.transfer.ready, false);
  assert.deepEqual(out.perm_after, out.perm_before, 'постоянная память не изменилась');

  // 8. E5_QUALIFIED — только полномочие не ниже A3; низкое полномочие отказано.
  assert.equal(out.e5_low.ok, false);
  assert.equal(out.e5_low.code, 'authority-too-low');
  assert.equal(out.e5_ok.ok, true);
  assert.equal(out.e5_ok.to_state, 'E5_QUALIFIED');
  assert.deepEqual(out.transitions.map((t) => t.to_state), ['E0_DISCOVERED', 'E5_QUALIFIED'], 'журнал переходов append-only');

  // 9. Случай улучшения: постоянная история с baseline и решением.
  assert.equal(out.imp.status, 'open');
  assert.equal(out.imp_run.candidate_kind, 'baseline');
  assert.equal(out.imp_dec.decision, 'keep_baseline');
  assert.deepEqual(out.imp_rows, [1, 1]);
});