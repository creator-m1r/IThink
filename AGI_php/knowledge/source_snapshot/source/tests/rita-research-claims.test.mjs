// Граф утверждений исследования (Rita/ai-engineer/30 §5–6, 34 §2.2–2.3; r1-2): паспорт утверждения и
// свидетельства, граф происхождения и независимости источников, переходы состояния утверждения только по
// критериям (назад тоже), append-only история переходов и лестница сущности E0–E7 с журналом причин.
// Проверяется настоящий путь через порт research. Ответ модели — предложение, а не доказательство.
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { rmSync } from 'node:fs';
import os from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

function scenario() {
  const claim = {
    subject: 'obj:valve', predicate: 'has_pressure_rating', value: '16', unit: 'MPa', kind: 'limit',
    truth_conditions: 'ambient temperature above zero', applicability: 'cold water lines',
    assumptions: ['clean medium', 'steady flow'], open_questions: ['behaviour under surge'],
  };
  const src = (id, locator) => ({ source_id: id, locator, kind: 'standard', title: id, origin_kind: 'primary' });
  return {
    gap: { subject: 'obj:valve', context: 'unknown pressure rating', created_from: { kind: 'doubt', ref: 'rita_doubt:9' } },
    claim,
    ev1: {
      sources: [src('a1', 'https://a.example/1'), src('a2', 'https://a.example/2')],
      source_dependencies: [{ source_a: 'a1', source_b: 'a2', kind: 'cites' }],
      claims: [
        { claim_id: '', source_id: 'a1', sign: 'support', quote: 'measured 16' },
        { claim_id: '', source_id: 'a2', sign: 'support', quote: 'reprint of a1' },
      ],
    },
    ev2: { sources: [src('b1', 'https://std.example/gost')], claims: [{ source_id: 'b1', sign: 'support', quote: 'standard value' }] },
    ev3: { sources: [src('c1', 'https://journal.example/paper')], claims: [{ source_id: 'c1', sign: 'refute', quote: 'contradicts' }] },
    ev4: { sources: [src('d1', 'https://lab.example/measure')], claims: [{ source_id: 'd1', sign: 'refute', quote: 'independent failure' }] },
    candidate: { id: 'cand-history-1', quote: 'the valve is rated for cold water only', fingerprint: 'fp-1',
      source: { url: 'https://book.example/valves', finalUrl: 'https://book.example/valves', title: 'Valve handbook', author: 'Ivanov', format: 'pdf' } },
  };
}

function run() {
  const memDir = path.join(os.tmpdir(), `rita-claims-${process.pid}-${Date.now()}-${Math.random().toString(36).slice(2)}`);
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
    $gap = $call('intake', $S['gap']);
    $claims = $call('claim', ['gap_id' => $gap['id'], 'claims' => [$S['claim']]]);
    $cid = (string)$claims[0]['id'];
    $out['claim'] = $claims[0];
    $ev = $S['ev1']; $ev['gap_id'] = $gap['id']; foreach ($ev['claims'] as $k => $c) $ev['claims'][$k]['claim_id'] = $cid;
    $out['ev1'] = $call('evidence', $ev);
    $out['after_dep'] = $call('claim.view', ['claim_id' => $cid]);
    $out['provenance'] = $call('claim.provenance', ['source_ids' => ['a1', 'a2', 'b1']]);
    $out['independence'] = $call('claim.independence', ['source_ids' => ['a1', 'a2', 'b1']]);
    $ev2 = $S['ev2']; $ev2['gap_id'] = $gap['id']; $ev2['claims'][0]['claim_id'] = $cid;
    $out['ev2'] = $call('evidence', $ev2);
    $out['after_b1'] = $call('claim.view', ['claim_id' => $cid]);
    $ev3 = $S['ev3']; $ev3['gap_id'] = $gap['id']; $ev3['claims'][0]['claim_id'] = $cid;
    $call('evidence', $ev3);
    $out['after_refute'] = $call('claim.view', ['claim_id' => $cid]);
    $ev4 = $S['ev4']; $ev4['gap_id'] = $gap['id']; $ev4['claims'][0]['claim_id'] = $cid;
    $call('evidence', $ev4);
    $out['after_refute2'] = $call('claim.view', ['claim_id' => $cid]);
    $out['history'] = $call('claim.history', ['claim_id' => $cid]);
    $out['passport'] = $call('claim.evidence', ['claim_id' => $cid]);
    $out['can'] = ['fwd' => $call('claim.can', ['from' => 'unresolved', 'to' => 'corroborated']),
      'back' => $call('claim.can', ['from' => 'corroborated', 'to' => 'open']),
      'refuted_back' => $call('claim.can', ['from' => 'refuted', 'to' => 'open']),
      'self' => $call('claim.can', ['from' => 'open', 'to' => 'open'])];
    $out['from_candidate'] = $call('claim.from_candidate', ['gap_id' => $gap['id'], 'candidate' => $S['candidate'],
      'claim' => ['subject' => 'obj:valve', 'predicate' => 'media_scope', 'value' => 'cold', 'kind' => 'material', 'sign' => 'context']]);
    $out['candidate_view'] = $call('claim.view', ['claim_id' => $out['from_candidate']['claim_id']]);
    $out['candidate_passport'] = $call('claim.evidence', ['claim_id' => $out['from_candidate']['claim_id']]);
    $out['bad_claim'] = false;
    try { $call('claim', ['gap_id' => $gap['id'], 'claims' => [['predicate' => 'y']]]); }
    catch (\Throwable $e) { $out['bad_claim'] = ($e instanceof InvalidArgumentException); }
    $out['bad_sign'] = false;
    try { $call('evidence', ['gap_id' => $gap['id'], 'sources' => [$S['ev1']['sources'][0]],
      'claims' => [['claim_id' => $cid, 'source_id' => 'a1', 'sign' => 'maybe', 'quote' => '']]]); }
    catch (\Throwable $e) { $out['bad_sign'] = ($e instanceof InvalidArgumentException); }
    $out['e5_low'] = $call('transition', ['entity_ref' => $gap['id'], 'to_state' => 'E5_QUALIFIED', 'grounds' => 'try', 'actor' => 'rita', 'authority' => 'A0']);
    $out['e5_ok'] = $call('transition', ['entity_ref' => $gap['id'], 'to_state' => 'E5_QUALIFIED', 'grounds' => 'review', 'actor' => 'owner', 'authority' => 'A3']);
    $out['back'] = $call('transition', ['entity_ref' => $gap['id'], 'to_state' => 'E2_CANDIDATE', 'grounds' => 'new_refutation', 'actor' => 'rita']);
    $out['no_grounds'] = $call('transition', ['entity_ref' => $gap['id'], 'to_state' => 'E3_HYPOTHESIS', 'grounds' => '', 'actor' => 'rita']);
    $out['bad_state'] = $call('transition', ['entity_ref' => $gap['id'], 'to_state' => 'E9_NOWHERE', 'grounds' => 'x', 'actor' => 'rita']);
    $out['gap_transitions'] = $mem->rows('SELECT from_state, to_state FROM rita_research_transition WHERE entity_ref = ? ORDER BY seq, at, id', [$gap['id']]);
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

test('граф утверждений: паспорт, независимость источников, переходы по критериям и журнал E0–E7', { skip: !hasPhp }, () => {
  const out = run();

  // 1. Паспорт утверждения (30 §5): стабильный id, субъект/предикат/значение, условия, допущения, ревизия.
  assert.equal(out.claim.schema, 'research-claim/1');
  assert.equal(out.claim.subject, 'obj:valve');
  assert.equal(out.claim.predicate, 'has_pressure_rating');
  assert.equal(out.claim.value, '16');
  assert.equal(out.claim.unit, 'MPa');
  assert.equal(out.claim.truth_conditions, 'ambient temperature above zero');
  assert.equal(out.claim.applicability, 'cold water lines');
  assert.deepEqual(out.claim.assumptions, ['clean medium', 'steady flow']);
  assert.deepEqual(out.claim.open_questions, ['behaviour under surge']);
  assert.equal(out.claim.status, 'unresolved');
  assert.equal(out.claim.revision, 1);
  assert.equal(out.claim.evidence.length, 0);

  // 2. Два поддержавших источника, связанных цитированием, — один голос: статус только open, не corroborated.
  assert.equal(out.ev1.schema, 'evidence-package/1');
  assert.equal(out.after_dep.support, 1, 'связанные цитированием не удваивают подтверждение');
  assert.equal(out.after_dep.context, 0);
  assert.equal(out.after_dep.verdict, 'open');
  assert.equal(out.after_dep.status, 'open');

  // 3. Граф происхождения и независимости: a1↔a2 — одно семейство, b1 — отдельный голос.
  assert.equal(out.provenance.length, 1);
  assert.deepEqual([out.provenance[0].source_a, out.provenance[0].source_b], ['a1', 'a2']);
  assert.equal(out.provenance[0].kind, 'cites');
  assert.deepEqual(out.independence.map((g) => g.size), [2, 1]);

  // 4. Независимый первоисточник закрывает порог (min_support=2) → corroborated.
  assert.equal(out.after_b1.support, 2);
  assert.equal(out.after_b1.status, 'corroborated');

  // 5. Опровержение возвращает назад подтверждённое (corroborated → open), не переписывая историю.
  assert.equal(out.after_refute.support, 2);
  assert.equal(out.after_refute.refute, 1);
  assert.equal(out.after_refute.status, 'open');
  assert.equal(out.after_refute2.refute, 2);
  assert.equal(out.after_refute2.status, 'refuted', 'два независимых опровержения перевешивают');

  // 6. История — append-only цепочка причин: создание, открытие, подтверждение, возвраты.
  assert.deepEqual(out.history.map((h) => h.from_state), ['', 'unresolved', 'open', 'corroborated', 'open']);
  assert.deepEqual(out.history.map((h) => h.to_state), ['unresolved', 'open', 'corroborated', 'open', 'refuted']);
  assert.ok(out.history.every((h) => h.entity_kind === 'claim'));
  assert.ok(out.history.every((h) => h.actor === 'rita'));

  // 7. Паспорт свидетельства (30 §5): знак, происхождение, локатор, лицензия, целостность.
  assert.equal(out.passport.length, 5);
  const p1 = out.passport.find((e) => e.source_id === 'a1' && e.sign === 'support');
  assert.equal(p1.locator, 'https://a.example/1');
  assert.equal(p1.origin_kind, 'primary');
  assert.equal(p1.license_status, 'unknown');
  assert.equal(p1.quarantine_status, 'clean');
  assert.ok(p1.integrity_hash.length === 64, 'контрольная сумма пакета сохраняется');
  assert.equal(out.passport.filter((e) => e.sign === 'refute').length, 2);

  // 8. Критерии переходов: прыжок unresolved→corroborated запрещён, возвраты назад разрешены, самопереход нет.
  assert.equal(out.can.fwd, false, 'нельзя подтвердить без промежуточного открытия');
  assert.equal(out.can.back, true);
  assert.equal(out.can.refuted_back, true);
  assert.equal(out.can.self, false);

  // 9. Утверждение из строки общего хранилища кандидатов: цитата и происхождение берутся из кандидата.
  assert.ok(out.from_candidate.claim_id.length > 0);
  assert.equal(out.candidate_view.object, 'candidate:cand-history-1');
  assert.equal(out.candidate_view.status, 'open', 'цитата кандидата уточняет, но не подтверждает');
  assert.equal(out.candidate_passport[0].source_id, 'cand-history-1');
  assert.equal(out.candidate_passport[0].locator, 'https://book.example/valves');
  assert.equal(out.candidate_passport[0].quote, 'the valve is rated for cold water only');
  assert.equal(out.bad_claim, true, 'утверждение без subject/predicate отклоняется');
  assert.equal(out.bad_sign, true, 'неизвестный знак свидетельства отклоняется по данным');

  // 10. Лестница E0–E7 тем же журналом: допуск только по полномочию, причина обязательна, назад разрешено.
  assert.equal(out.e5_low.ok, false);
  assert.equal(out.e5_low.code, 'authority-too-low');
  assert.equal(out.e5_ok.ok, true);
  assert.equal(out.e5_ok.to_state, 'E5_QUALIFIED');
  assert.equal(out.back.ok, true);
  assert.equal(out.back.from_state, 'E5_QUALIFIED');
  assert.equal(out.back.to_state, 'E2_CANDIDATE');
  assert.equal(out.no_grounds.ok, false);
  assert.equal(out.no_grounds.code, 'no-grounds');
  assert.equal(out.bad_state.code, 'unknown-state');
  assert.deepEqual(out.gap_transitions.map((t) => t.to_state), ['E0_DISCOVERED', 'E5_QUALIFIED', 'E2_CANDIDATE']);
  assert.deepEqual(out.gap_transitions.map((t) => t.from_state), ['E0_DISCOVERED', 'E0_DISCOVERED', 'E5_QUALIFIED']);
});
