// Правила вывода (Rita/brain/knowledge/rules/RitaInfer.php, D-227l): обратная связь, материал по роду, хищник и пища — по
// правилам человека (derived, с доказательством); общие корни в следствии не выводятся; цепочки-кандидаты не
// применяются; Рита сама находит закономерности, найденное — предположение (hypothesis); ответы Риты, где записанное есть,
// не меняются. Запуск: node --test Rita/tests/rita-infer.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('устаревший или циклический вывод не используется как доказанное знание', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const code = `require 'Rita/brain/infra/RitaMemory.php'; require 'Rita/brain/infra/RitaTrace.php'; require 'Rita/brain/knowledge/world/RitaWorld.php';
    $m = RitaMemory::open(':memory:');
    foreach (['CREATE TABLE rita_concept (id TEXT)', 'CREATE TABLE rita_rel_type (id TEXT, ord INTEGER, inherit INTEGER)',
      'CREATE TABLE rita_order (tbl TEXT, version INTEGER, key_name TEXT)',
      'CREATE TABLE rita_relation (subj TEXT, rel TEXT, obj TEXT, n INTEGER DEFAULT 1, status TEXT DEFAULT "kb", qty INTEGER, PRIMARY KEY(subj,rel,obj))',
      'CREATE TABLE rita_infer_rule (id TEXT PRIMARY KEY, status TEXT, body TEXT, head TEXT)',
      'CREATE TABLE rita_derived (subj TEXT, rel TEXT, obj TEXT, status TEXT, rule TEXT, proof TEXT, PRIMARY KEY(subj,rel,obj))'] as $q) $m->exec($q);
    $m->exec("INSERT INTO rita_infer_rule VALUES ('r1','kb','can(X,Y)','serves(X,Y)'),('r2','kb','serves(X,Y)','is_a(X,c)')");
    $m->exec("INSERT INTO rita_relation (subj,rel,obj,status) VALUES ('a','can','b','confirmed')");
    $p1 = 'rule_revision:' . RitaWorld::inferRuleRevision('can(X,Y)','serves(X,Y)');
    $p2 = 'rule_revision:' . RitaWorld::inferRuleRevision('serves(X,Y)','is_a(X,c)');
    $m->exec("INSERT INTO rita_derived VALUES ('a','serves','b','derived','r1',?),('a','is_a','c','derived','r2',?)", ['rita_relation:a|can|b;'.$p1,'rita_derived:a|serves|b;'.$p2]);
    $w = new RitaWorld($m, new RitaTrace());
    $read = fn() => [$w->isaEvidence('a','c') !== null, count($w->relations('a','serves'))];
    $valid = $read();
    $m->exec("UPDATE rita_relation SET status='candidate' WHERE subj='a'"); $stale = $read();
    $m->exec("UPDATE rita_relation SET status='confirmed' WHERE subj='a'"); $restored = $read();
    $m->exec("UPDATE rita_infer_rule SET status='off' WHERE id='r1'"); $disabled = $read();
    $m->exec("UPDATE rita_infer_rule SET status='kb' WHERE id='r1'");
    $m->exec("UPDATE rita_infer_rule SET body='eats(X,Y)' WHERE id='r1'"); $changed = $read();
    $m->exec("UPDATE rita_infer_rule SET body='can(X,Y)' WHERE id='r1'"); $again = $read();
    $m->exec("UPDATE rita_derived SET proof='rita_relation:a|can|b' WHERE rel='serves'"); $legacy = $read();
    $m->exec("UPDATE rita_derived SET proof=? WHERE rel='serves'", ['rita_derived:a|is_a|c;'.$p1]); $cycle = $read();
    echo json_encode([$valid,$stale,$restored,$disabled,$changed,$again,$legacy,$cycle]);`;
  const [valid, stale, restored, disabled, changed, again, legacy, cycle] = JSON.parse(execFileSync('php', ['-r', code], { encoding: 'utf8' }));
  assert.deepEqual(valid, [true, 1]);
  assert.deepEqual(stale, [false, 0]);
  assert.deepEqual(restored, valid);
  assert.deepEqual(disabled, [false, 0]);
  assert.deepEqual(changed, [false, 0]);
  assert.deepEqual(again, valid);
  assert.deepEqual(legacy, [false, 0]);
  assert.deepEqual(cycle, [false, 0]);
});

test('поля: надёжный путь к классу и ближайший класс выбираются независимо', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const code = `require 'Rita/brain/infra/RitaMemory.php'; require 'Rita/brain/infra/RitaTrace.php'; require 'Rita/brain/knowledge/world/RitaWorld.php';
    $m = RitaMemory::open(':memory:');
    foreach (['CREATE TABLE rita_concept (id TEXT)', 'CREATE TABLE rita_rel_type (id TEXT, ord INTEGER, inherit INTEGER)',
      'CREATE TABLE rita_relation (subj TEXT, rel TEXT, obj TEXT, n INTEGER, status TEXT, PRIMARY KEY(subj,rel,obj))',
      'CREATE TABLE rita_class_slot (class TEXT, slot TEXT, n INTEGER, title_ru TEXT, PRIMARY KEY(class,slot))'] as $q) $m->exec($q);
    $edge = fn($s,$o,$n,$status) => $m->exec("INSERT INTO rita_relation VALUES (?, 'is_a', ?, ?, ?)", [$s,$o,$n,$status]);
    $edge('root','near',1,'hypothesis'); $edge('root','branch',2,'kb'); $edge('branch','near',1,'confirmed');
    $edge('branch','far',2,'kb'); $edge('near','root',1,'kb'); // цикл не должен менять итог
    $m->exec("INSERT INTO rita_class_slot VALUES ('near','shared',1,'ближнее'),('far','shared',1,'дальнее')");
    $edge('root','x',3,'hypothesis'); $last = 'root';
    for ($i = 1; $i <= 7; $i++) { $next = 'step' . $i; $edge($last,$next,10+$i,'kb'); $last = $next; }
    $edge($last,'x',1,'kb'); $edge('x','end',1,'kb');
    $m->exec("INSERT INTO rita_class_slot VALUES ('x','depth',2,'конец'),('end','limit',3,'предел')");
    $w = new RitaWorld($m, new RitaTrace()); echo json_encode($w->slots('root'));`;
  const slots = JSON.parse(execFileSync('php', ['-r', code], { encoding: 'utf8' }));
  assert.equal(slots.shared.class, 'near');
  assert.equal(slots.shared._status, 'derived');
  assert.deepEqual(slots.shared._proof, ['rita_relation:root|is_a|branch', 'rita_relation:branch|is_a|near', 'rita_class_slot:near|shared']);
  assert.equal(slots.depth._status, 'derived', 'более длинный, но надёжный путь к x');
  assert.equal(slots.limit._status, 'hypothesis', 'за пределом восьми связей надёжный путь до end недоступен');
  assert.deepEqual(slots.limit._proof, ['rita_relation:root|is_a|x', 'rita_relation:x|is_a|end', 'rita_class_slot:end|limit']);
});

test('живой граф видит добавленные и удалённые исключения can и has_part', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const code = `require 'Rita/brain/infra/RitaMemory.php'; require 'Rita/brain/infra/RitaTrace.php'; require 'Rita/brain/knowledge/world/RitaWorld.php';
    $m = RitaMemory::open(':memory:');
    foreach ([
      'CREATE TABLE rita_concept (id TEXT)',
      'CREATE TABLE rita_rel_type (id TEXT, ord INTEGER, inherit INTEGER)',
      'CREATE TABLE rita_order (tbl TEXT, version INTEGER, key_name TEXT)',
      'CREATE TABLE rita_relation (subj TEXT, rel TEXT, obj TEXT, n INTEGER DEFAULT 1, status TEXT DEFAULT "kb", qty INTEGER, PRIMARY KEY(subj,rel,obj))',
      'CREATE TABLE rita_derived (subj TEXT, rel TEXT, obj TEXT, status TEXT, rule TEXT, proof TEXT)'
    ] as $q) $m->exec($q);
    $m->exec("INSERT INTO rita_rel_type VALUES ('is_a',1,0),('can',2,1),('has_part',3,1)");
    $m->exec("INSERT INTO rita_relation (subj,rel,obj) VALUES ('penguin','is_a','bird'),('bird','can','fly'),('stool','is_a','chair'),('chair','has_part','back')");
    $w = new RitaWorld($m, new RitaTrace());
    $read = fn() => [array_column($w->relations('penguin','can'),'obj'), array_column($w->relations('stool','has_part'),'obj')];
    $before = $read();
    $m->exec("INSERT INTO rita_relation (subj,rel,obj,status) VALUES ('penguin','cannot','fly','given'),('stool','lacks','back','given')");
    $during = $read();
    $m->exec("DELETE FROM rita_relation WHERE rel IN ('cannot','lacks')");
    echo json_encode([$before,$during,$read()]);`;
  const [before, during, after] = JSON.parse(execFileSync('php', ['-r', code], { encoding: 'utf8' }));
  assert.deepEqual(before, [['fly'], ['back']]);
  assert.deepEqual(during, [[], []]);
  assert.deepEqual(after, before);
});

test('вывод: обратные связи, материал по роду, без общих корней; цепочки-кандидаты не применяются', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-infer-'));
  try {
    const code = `require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]); $w = new RitaWorld($m, new RitaTrace());
      $I = new RitaInfer($m, $w); $r = $I->run();
      $d = fn($s, $rel, $o) => $m->row('SELECT status, rule FROM rita_derived WHERE subj = ? AND rel = ? AND obj = ?', [$s, $rel, $o]);
      $kb = $m->rows("SELECT subj, obj FROM rita_relation WHERE rel = 'has_part' AND status = 'kb' LIMIT 50");
      $inv = 0; foreach ($kb as $x) if ($d($x['obj'], 'part_of', $x['subj']) || $m->value("SELECT 1 FROM rita_relation WHERE subj = ? AND rel = 'part_of' AND obj = ?", [$x['obj'], $x['subj']])) $inv++;
      echo json_encode(['run' => $r, 'inverse' => [$inv, count($kb)],
        'roots' => (int)$m->value("SELECT COUNT(*) FROM rita_derived WHERE obj IN ('obj:material', 'obj:world')"),
        'chain' => (int)$m->value("SELECT COUNT(*) FROM rita_derived WHERE rule IN ('part_chain', 'place_chain')"),
        'proof' => $m->value("SELECT proof FROM rita_derived WHERE rule = 'part_inverse' LIMIT 1"),
        'explain' => (function () use ($m, $I) { $x = $m->row("SELECT subj, rel, obj FROM rita_derived LIMIT 1"); return $x ? $I->explain($x['subj'], $x['rel'], $x['obj']) : null; })(),
        'found' => $I->discover()]);`;
    const out = JSON.parse(execFileSync('php', ['-r', code, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8', maxBuffer: 1 << 26 }));
    assert.ok(out.run.derived > 100, JSON.stringify(out.run));
    assert.equal(out.inverse[0], out.inverse[1], 'у каждой части «есть у» — и «входит в»');
    assert.equal(out.roots, 0, 'общие корни в следствии не выводятся');
    assert.equal(out.chain, 0, 'цепочки-кандидаты не применяются');
    assert.match(out.proof, /^rita_relation:/, 'доказательство — адреса посылок');
    assert.ok(out.explain && out.explain.rule.includes('->'));
    assert.ok(Array.isArray(out.found));
    for (const f of out.found) assert.ok(['learned', 'candidate'].includes(f.status) && f.support <= f.total);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('вывод пересчитывается после изменений памяти и опирается только на проверенные роды', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-infer-revision-'));
  try {
    const code = `require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]); $w = new RitaWorld($m, new RitaTrace());
      $m->exec('DELETE FROM rita_infer_rule');
      $m->exec("INSERT INTO rita_infer_rule (id, body, head, status) VALUES ('test', 'eats(X,Y), is_a(Y,obj:test_parent)', 'serves(X,obj:test_target)', 'kb')");
      $m->exec("INSERT INTO rita_infer_rule (id, body, head, status) VALUES ('bad', 'ошибка', 'serves(obj:bad,obj:test_target)', 'kb')");
      $m->exec("INSERT INTO rita_relation (subj,rel,obj,status) VALUES ('obj:test_subject','eats','obj:test_child','kb')");
      $m->exec("INSERT INTO rita_relation (subj,rel,obj,status) VALUES ('obj:test_child','is_a','obj:test_parent','self')");
      $i = new RitaInfer($m, $w);
      $get = fn() => $m->row("SELECT status, proof FROM rita_derived WHERE subj='obj:test_subject' AND rel='serves' AND obj='obj:test_target'");
      $i->run(); $untrusted = $get();
      $m->exec("UPDATE rita_relation SET status='confirmed' WHERE subj='obj:test_child' AND rel='is_a' AND obj='obj:test_parent'");
      $i->run(); $confirmed = $get();
      $bad = $m->value("SELECT COUNT(*) FROM rita_derived WHERE subj='obj:bad'");
      $m->exec("DELETE FROM rita_relation WHERE subj='obj:test_subject' AND rel='eats' AND obj='obj:test_child'");
      $i->run(); $removed = $get();
      echo json_encode([$untrusted, $confirmed, $removed, $bad]);`;
    const [untrusted, confirmed, removed, bad] = JSON.parse(execFileSync('php', ['-r', code, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8' }));
    assert.equal(untrusted, null);
    assert.equal(confirmed.status, 'derived');
    assert.match(confirmed.proof, /rita_relation:obj:test_child\|is_a\|obj:test_parent/);
    assert.equal(removed, null);
    assert.equal(Number(bad), 0);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('наследование сохраняет неопределённость рода и адреса всей цепочки', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-inherit-'));
  try {
    const code = `require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $m->exec("INSERT INTO rita_relation (subj,rel,obj,status) VALUES ('obj:test_child','is_a','obj:test_parent','self')");
      $m->exec("INSERT INTO rita_relation (subj,rel,obj,status) VALUES ('obj:test_parent','has_part','obj:test_part','kb')");
      $w = new RitaWorld($m, new RitaTrace());
      $first = $w->relations('obj:test_child','has_part');
      $m->exec("UPDATE rita_relation SET status='confirmed' WHERE subj='obj:test_child' AND rel='is_a' AND obj='obj:test_parent'");
      $second = $w->relations('obj:test_child','has_part');
      echo json_encode([$first, $second]);`;
    const [first, second] = JSON.parse(execFileSync('php', ['-r', code, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8' }));
    assert.equal(first[0].status, 'hypothesis');
    assert.equal(second[0].status, 'derived');
    assert.deepEqual(first[0].proof, ['rita_relation:obj:test_child|is_a|obj:test_parent', 'rita_relation:obj:test_parent|has_part|obj:test_part']);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('пересчёт публикуется целиком, откатывается при ошибке и виден уже созданному миру', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-infer-atomic-'));
  try {
    const code = `require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $w = new RitaWorld($m, new RitaTrace()); $i = new RitaInfer($m, $w);
      $m->exec('DELETE FROM rita_infer_rule');
      $m->exec("INSERT INTO rita_infer_rule (id,body,head,status) VALUES ('test','eats(X,Y)','serves(X,Y)','kb')");
      $m->exec("INSERT INTO rita_relation (subj,rel,obj,status) VALUES ('obj:test_subject','eats','obj:test_food','kb')");
      $before = $w->relations('obj:test_subject','serves');
      $m->exec("INSERT INTO rita_derived VALUES ('obj:old','serves','obj:old_food','derived','old','old_proof')");
      $m->exec("CREATE TRIGGER fail_infer BEFORE INSERT ON rita_derived BEGIN SELECT RAISE(ABORT, 'test failure'); END");
      try { $i->run(); $failed = false; } catch (Throwable $e) { $failed = true; }
      $old = $m->value("SELECT COUNT(*) FROM rita_derived WHERE subj='obj:old'");
      $m->exec('DROP TRIGGER fail_infer');
      $other = RitaMemory::open($argv[1]); $seen = [];
      @$m->pdo->sqliteCreateFunction('observe_infer', function () use ($other, &$seen) {
        $seen[] = [(int)$other->value("SELECT COUNT(*) FROM rita_derived WHERE subj='obj:old'"), (int)$other->value("SELECT COUNT(*) FROM rita_derived WHERE subj='obj:test_subject'")]; return 1;
      }, 0);
      $m->exec('CREATE TRIGGER observe_infer BEFORE INSERT ON rita_derived BEGIN SELECT observe_infer(); END');
      $m->pdo->beginTransaction(); $i->run();
      $inside = $w->relations('obj:test_subject','serves');
      $open = $m->pdo->inTransaction(); $m->pdo->rollBack();
      $restored = $m->value("SELECT COUNT(*) FROM rita_derived WHERE subj='obj:old'");
      $i->run(); $after = $w->relations('obj:test_subject','serves');
      echo json_encode([$before, $failed, $old, $inside, $open, $restored, $after, $seen]);`;
    const [before, failed, old, inside, open, restored, after, seen] = JSON.parse(execFileSync('php', ['-r', code, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8' }));
    assert.deepEqual(before, []);
    assert.equal(failed, true);
    assert.equal(Number(old), 1);
    assert.equal(inside[0].obj, 'obj:test_food');
    assert.equal(open, true);
    assert.equal(Number(restored), 1);
    assert.equal(after[0].obj, 'obj:test_food');
    assert.ok(seen.length >= 2);
    assert.ok(seen.every((snapshot) => snapshot[0] === 1 && snapshot[1] === 0), JSON.stringify(seen));
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('многошаговый вывод отличает исходный факт от вывода и раскрывает дерево доказательства', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-infer-proof-'));
  try {
    const code = `require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $m->exec('DELETE FROM rita_infer_rule');
      $m->exec("INSERT INTO rita_infer_rule (id,body,head,status) VALUES ('a','eats(X,Y)','serves(X,Y)','kb')");
      $m->exec("INSERT INTO rita_infer_rule (id,body,head,status) VALUES ('b','serves(X,Y)','serves(X,obj:test_goal)','kb')");
      $m->exec("INSERT INTO rita_relation (subj,rel,obj,status,source) VALUES ('obj:test_subject','eats','obj:test_food','kb','test')");
      $w = new RitaWorld($m, new RitaTrace()); $i = new RitaInfer($m, $w); $i->run();
      $s = 'obj:test_subject'; $o = 'obj:test_goal';
      $flat = $i->explain($s,'serves',$o); $tree = $i->explainTree($s,'serves',$o);
      $limited = $i->explainTree($s,'serves',$o,1);
      $m->exec("UPDATE rita_infer_rule SET body='can(X,Y)' WHERE id='a'");
      $changed = $i->explainTree($s,'serves',$o);
      $visible = array_values(array_filter($w->relations($s,'serves'), fn($r) => $r['obj'] === $o));
      $m->exec("UPDATE rita_infer_rule SET body='eats(X,Y)' WHERE id='a'");
      $m->exec("DELETE FROM rita_relation WHERE subj='obj:test_subject' AND rel='eats' AND obj='obj:test_food'");
      $missing = $i->explainTree($s,'serves',$o);
      $m->exec("UPDATE rita_derived SET proof='rita_derived:obj:test_subject|serves|obj:test_goal' WHERE subj=? AND rel='serves' AND obj=?", [$s,$o]);
      $cycle = $i->explainTree($s,'serves',$o);
      echo json_encode([$flat,$tree,$limited,$missing,$cycle,$changed,$visible]);`;
    const [flat, tree, limited, missing, cycle, changed, visible] = JSON.parse(execFileSync('php', ['-r', code, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8' }));
    assert.deepEqual(flat.proof, ['rita_derived:obj:test_subject|serves|obj:test_food']);
    assert.equal(tree.premises[0].state, 'derived');
    assert.equal(tree.rule_state, 'current');
    assert.equal(changed.premises[0].rule_state, 'changed');
    assert.deepEqual(visible, []);
    assert.equal(tree.premises[0].premises[0].address, 'rita_relation:obj:test_subject|eats|obj:test_food');
    assert.equal(tree.premises[0].premises[0].state, 'fact');
    assert.equal(limited.premises[0].state, 'depth_limit');
    assert.equal(missing.premises[0].premises[0].state, 'missing');
    assert.equal(cycle.premises[0].state, 'cycle');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('позднее доказательство заменяет гипотезу и может стать посылкой, гипотеза сама — нет', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-infer-strength-'));
  try {
    const code = `require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $m->exec('DELETE FROM rita_infer_rule');
      foreach ([
        ['a','serves(X,obj:test_mid)','serves(X,obj:test_goal)','kb'],
        ['b','serves(X,obj:test_goal)','serves(X,obj:test_done)','kb'],
        ['c','serves(X,obj:test_hyp)','serves(X,obj:test_forbidden)','kb'],
        ['z','eats(obj:test_subject,Y)','serves(obj:test_subject,obj:test_mid)','kb'],
        ['hyp_goal','eats(obj:test_subject,Y)','serves(obj:test_subject,obj:test_goal)','learned'],
        ['hyp_only','eats(obj:test_subject,Y)','serves(obj:test_subject,obj:test_hyp)','learned']
      ] as $r) $m->exec('INSERT INTO rita_infer_rule (id,body,head,status) VALUES (?,?,?,?)', $r);
      $m->exec("INSERT INTO rita_relation (subj,rel,obj,status) VALUES ('obj:test_subject','eats','obj:test_food','kb')");
      $i = new RitaInfer($m, new RitaWorld($m, new RitaTrace()));
      $r1 = $i->run(1); $first = $i->explain('obj:test_subject','serves','obj:test_goal');
      $r = $i->run(); $goal = $i->explainTree('obj:test_subject','serves','obj:test_goal');
      $done = $i->explain('obj:test_subject','serves','obj:test_done');
      $hyp = $i->explain('obj:test_subject','serves','obj:test_hyp');
      $forbidden = $i->explain('obj:test_subject','serves','obj:test_forbidden');
      echo json_encode([$r1,$first,$r,$goal,$done,$hyp,$forbidden]);`;
    const [r1, first, result, goal, done, hyp, forbidden] = JSON.parse(execFileSync('php', ['-r', code, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8' }));
    assert.equal(first.status, 'hypothesis');
    assert.equal(r1.by_rule.hyp_goal, 1);
    assert.equal(goal.status, 'derived');
    assert.equal(goal.premises[0].state, 'derived');
    assert.equal(goal.premises[0].premises[0].state, 'fact');
    assert.equal(done.status, 'derived');
    assert.equal(hyp.status, 'hypothesis');
    assert.equal(forbidden, null);
    assert.equal(result.by_rule.hyp_goal, undefined);
    assert.equal(result.by_rule.a, 1);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('выведенный род участвует в следующем шаге с доказательством, предположенный — нет', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-infer-genus-'));
  try {
    const code = `require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]); $m->exec('DELETE FROM rita_infer_rule');
      foreach ([
        ['a','eats(X,Y), is_a(X,obj:test_parent)','serves(X,obj:test_goal)','kb'],
        ['b','eats(X,Y), is_a(X,obj:test_hyp)','serves(X,obj:test_forbidden)','kb'],
        ['z','eats(obj:test_subject,Y)','is_a(obj:test_subject,obj:test_parent)','kb'],
        ['hyp','eats(obj:test_subject,Y)','is_a(obj:test_subject,obj:test_hyp)','learned']
      ] as $r) $m->exec('INSERT INTO rita_infer_rule (id,body,head,status) VALUES (?,?,?,?)', $r);
      $m->exec("INSERT INTO rita_relation (subj,rel,obj,status) VALUES ('obj:test_subject','eats','obj:test_food','kb')");
      $m->exec("INSERT INTO rita_relation (subj,rel,obj,status) VALUES ('obj:test_subject','is_a','obj:test_parent','self')");
      $i = new RitaInfer($m, new RitaWorld($m, new RitaTrace())); $i->run();
      $parent = $i->explain('obj:test_subject','is_a','obj:test_parent');
      $goal = $i->explainTree('obj:test_subject','serves','obj:test_goal');
      $hyp = $i->explain('obj:test_subject','is_a','obj:test_hyp');
      $forbidden = $i->explain('obj:test_subject','serves','obj:test_forbidden');
      echo json_encode([$parent,$goal,$hyp,$forbidden]);`;
    const [parent, goal, hyp, forbidden] = JSON.parse(execFileSync('php', ['-r', code, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8' }));
    assert.equal(parent.status, 'derived');
    assert.equal(goal.status, 'derived');
    const genus = goal.premises.find((p) => p.address === 'rita_derived:obj:test_subject|is_a|obj:test_parent');
    assert.equal(genus.state, 'derived');
    assert.equal(genus.premises[0].state, 'fact');
    assert.equal(hyp.status, 'hypothesis');
    assert.equal(forbidden, null);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
