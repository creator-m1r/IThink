import test from 'node:test';
import assert from 'node:assert/strict';
import { execFileSync, spawnSync } from 'node:child_process';
import { fileURLToPath } from 'node:url';
import { loadKb } from '../../Rita/tools/build-kb.mjs';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const skip = !hasPhp && 'php pdo_sqlite is unavailable';

function php(code) {
  const bootstrap = `require 'Rita/brain/infra/RitaMemory.php';
    require 'Rita/brain/reasoning/proto/RitaProtoReadiness.php';
    require 'Rita/brain/reasoning/proto/RitaProtoJournal.php';`;
  return JSON.parse(execFileSync('php', ['-r', bootstrap + code], { cwd: root, encoding: 'utf8' }));
}

test('SQL: readiness thresholds and structural part genus are data', () => {
  const db = loadKb([fileURLToPath(new URL('../../Rita/kb/99-proto-readiness.sql', import.meta.url))]);
  try {
    const rows = db.prepare('SELECT key_name, num, text_value FROM rita_proto_readiness_rule').all();
    assert.equal(rows.find((r) => r.key_name === 'structural_part_genus').text_value, 'obj:part');
    assert.equal(rows.find((r) => r.key_name === 'required_source_kinds').num, 4);
    assert.equal(db.prepare('SELECT COUNT(*) AS n FROM rita_proto_dossier').get().n, 0);
  } finally { db.close(); }
});

test('readiness blocks incomplete evidence and emits a precise dossier', { skip }, () => {
  const out = php(`$m = RitaMemory::open(':memory:'); $m->pdo->exec(file_get_contents('Rita/kb/99-proto-readiness.sql'));
    $r = new RitaProtoReadiness($m); $bad = $r->check([['id'=>'obj:a','slots'=>['rel:in'], 'facts'=>[['field'=>'rel:in','status'=>'confirmed']]]], ['source_kinds'=>['world'], 'unfound'=>[]]);
    $good = $r->check([['id'=>'obj:a','slots'=>['rel:in'], 'facts'=>array_fill(0, 5, ['field'=>'rel:in','status'=>'confirmed'])]], ['source_kinds'=>['world','book','model','web'], 'new_share'=>0.02, 'unfound'=>[]]);
    echo json_encode(['bad'=>$bad,'good'=>$good]);`);
  assert.equal(out.bad.ready, false);
  assert.deepEqual(out.bad.failed, ['sources']);
  assert.equal(out.bad.schema, 'rita-proto-readiness/1');
  assert.equal(out.good.ready, true);
});

test('journal stores every review and queues P-334 recheck', { skip }, () => {
  const out = php(`$m = RitaMemory::open(':memory:'); $m->pdo->exec(file_get_contents('Rita/kb/99-proto-readiness.sql'));
    $j = new RitaProtoJournal($m); $d = $j->record(['values'=>['rel:in'=>'obj:x']], ['ready'=>true]);
    $a = $j->review($d['prototype_id'], 'claude', ['novelty'=>0.8,'integrity'=>0.9,'usefulness'=>0.4,'surprise'=>0.7], 'defer', ['knowledge_revision'=>'m_1']);
    $b = $j->review($d['prototype_id'], 'owner', ['novelty'=>0.9], 'accept');
    echo json_encode(['d'=>$d,'a'=>$a,'b'=>$b,'reviews'=>count($j->reviews($d['prototype_id'])),'due'=>count($j->due(PHP_INT_MAX))]);`);
  assert.equal(out.reviews, 2);
  assert.equal(out.due, 2);
  assert.notEqual(out.a.review_id, out.b.review_id);
});

test('collapse uses the readiness gate before A*', { skip }, () => {
  const out = php(`require 'Rita/brain/infra/RitaTrace.php'; require 'Rita/brain/knowledge/world/RitaWorld.php';
    require 'Rita/brain/reasoning/proto/RitaSlotSpec.php'; require 'Rita/brain/reasoning/proto/RitaSlotCandidate.php';
    require 'Rita/brain/reasoning/proto/RitaWorldClass.php'; require 'Rita/brain/reasoning/proto/RitaSlotAligner.php'; require 'Rita/brain/reasoning/proto/RitaSuperposition.php';
    $m = RitaMemory::open(':memory:'); foreach (["CREATE TABLE rita_concept (id TEXT PRIMARY KEY, class TEXT, head TEXT, mods TEXT DEFAULT '')", "CREATE TABLE rita_rel_type (id TEXT PRIMARY KEY, ord INTEGER, inherit INTEGER DEFAULT 1)", "CREATE TABLE rita_relation (subj TEXT, rel TEXT, obj TEXT, qty INTEGER, n INTEGER DEFAULT 1, status TEXT DEFAULT 'confirmed', source TEXT DEFAULT 'kb', polarity TEXT DEFAULT '+', PRIMARY KEY (subj, rel, obj))", "CREATE TABLE rita_class_slot (class TEXT, slot TEXT, n INTEGER, title_ru TEXT, rel TEXT, param TEXT, range_ids TEXT, unit TEXT, verb TEXT, say TEXT, source TEXT DEFAULT 'kb', PRIMARY KEY (class, slot))", "CREATE TABLE rita_measure (concept TEXT, param TEXT, title_ru TEXT, num INTEGER, den INTEGER DEFAULT 1, unit TEXT, note_ru TEXT, status TEXT DEFAULT 'confirmed', source TEXT DEFAULT 'kb')", "CREATE TABLE rita_derived (subj TEXT, rel TEXT, obj TEXT, status TEXT, rule TEXT, proof TEXT, PRIMARY KEY (subj, rel, obj))", "CREATE TABLE rita_order (tbl TEXT, version INTEGER, key_name TEXT, dir TEXT)"] as $q) $m->exec($q); $m->pdo->exec(file_get_contents('Rita/kb/99-proto-ops.sql')); $m->pdo->exec(file_get_contents('Rita/kb/99-proto-readiness.sql'));
    $m->exec("INSERT INTO rita_concept (id, class, head) VALUES ('obj:a', 'object', 'a')"); $m->exec("INSERT INTO rita_relation (subj, rel, obj, status) VALUES ('obj:a', 'used_for', 'act:x', 'confirmed')"); $m->exec("INSERT INTO rita_rel_type (id, ord, inherit) VALUES ('used_for', 1, 1)");
    $t = new RitaTrace(); $w = new RitaWorld($m, $t); $p = RitaWorldClass::of($m, $w, $t, 'obj:a'); $s = RitaSuperposition::combine([$p], ['obj:a'=>1.0], new RitaSlotAligner($w, $t)); $r = new RitaProtoReadiness($m); $x = $s->collapse([], null, 2, null, $r, ['source_kinds'=>['world'], 'unfound'=>[]]); echo json_encode(['consistent'=>$x['consistent'], 'reason'=>$x['reason'], 'prototypes'=>$x['prototypes'], 'evaluated'=>$x['evaluated']]);`);
  assert.equal(out.consistent, false);
  assert.equal(out.reason, 'readiness_gate');
  assert.deepEqual(out.prototypes, []);
  assert.equal(out.evaluated, 0);
});
