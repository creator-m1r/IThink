// Движок суперпозиции классов: RitaWorldClass (развёртка слотов, функциональная роль части, дистанция ветвей),
// RitaSlotAligner (выравнивание слотов родителей), RitaSuperposition (унарная фильтрация, AC-3, детерминированный A*),
// RitaSlotBinder (заполнение свободных и спорных слотов картиной мира) и RitaProtoMutator (операторы rita_proto_op).
// Спецификации: Rita/docs/79-GENERATIVE-PROTOTYPING.md (ступени 1–6), Rita/ai-engineer/14-IMPL-SYNTHESIS-AND-SUPERPOSITION.md
// (разделы 1–2), Rita/ai-engineer/03-GENERATIVE-SYNTHESIS.md (раздел 3.4).
// Запуск: node --test Rita/tests/rita-superposition.test.mjs
import test from 'node:test';
import assert from 'node:assert/strict';
import { execFileSync, spawnSync } from 'node:child_process';
import { fileURLToPath } from 'node:url';
import { loadKb } from '../../Rita/tools/build-kb.mjs';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const skip = !hasPhp && 'нет php с pdo_sqlite';

/** Запустить PHP с кодом на stdin-скрипте и вернуть JSON. */
function php(code) {
  const bootstrap = `require 'Rita/brain/infra/RitaMemory.php'; require 'Rita/brain/infra/RitaTrace.php';
    require 'Rita/brain/knowledge/world/RitaWorld.php';
    require 'Rita/brain/reasoning/proto/RitaSlotSpec.php'; require 'Rita/brain/reasoning/proto/RitaSlotCandidate.php';
    require 'Rita/brain/reasoning/proto/RitaWorldClass.php'; require 'Rita/brain/reasoning/proto/RitaSlotAligner.php';
    require 'Rita/brain/reasoning/proto/RitaSuperposition.php'; require 'Rita/brain/reasoning/proto/RitaSlotBinder.php';
    require 'Rita/brain/reasoning/proto/RitaProtoMutator.php';\n`;
  return JSON.parse(execFileSync('php', ['-r', bootstrap + code], { cwd: root, maxBuffer: 16 * 1024 * 1024, encoding: 'utf8' }));
}

test('данные: 99-proto-ops.sql задаёт виды слотов связи', () => {
  const db = loadKb([fileURLToPath(new URL('../../Rita/kb/99-proto-ops.sql', import.meta.url))]);
  try {
    const rows = db.prepare('SELECT rel, kind, set_valued, func_role FROM rita_proto_slot_kind ORDER BY ord').all().map((r) => ({ ...r }));
    assert.equal(rows.length, 9);
    const byRel = Object.fromEntries(rows.map((r) => [r.rel, r]));
    assert.deepEqual([byRel.has_part.kind, byRel.has_part.func_role, byRel.has_part.set_valued], ['part', 1, 1]);
    assert.deepEqual([byRel.used_for.kind, byRel.used_for.func_role], ['purpose', 0]);
    assert.deepEqual([byRel.made_of.kind, byRel.made_of.set_valued], ['material', 0]);
    assert.ok(rows.every((r) => typeof r.kind === 'string' && r.kind.length > 0), 'у каждого вида слота есть род');
  } finally {
    db.close();
  }
});

test('данные: 99-proto-ops.sql задаёт операторы мутации rita_proto_op', () => {
  const db = loadKb([fileURLToPath(new URL('../../Rita/kb/99-proto-ops.sql', import.meta.url))]);
  try {
    const rows = db.prepare('SELECT id, kind, action, ord, lo, hi FROM rita_proto_op ORDER BY ord').all().map((r) => ({ ...r }));
    assert.ok(rows.length >= 7, 'есть приёмы разрешения противоречий');
    const byId = Object.fromEntries(rows.map((r) => [r.id, r]));
    assert.deepEqual([byId['op:replace_neighbor'].kind, byId['op:replace_neighbor'].action], ['any', 'replace_neighbor']);
    assert.deepEqual([byId['op:split_support'].kind, byId['op:split_support'].action], ['part', 'split']);
    assert.deepEqual([byId['op:merge_carrier'].kind, byId['op:merge_carrier'].action], ['part', 'merge']);
    assert.deepEqual([byId['op:shift_magnitude'].action, byId['op:shift_magnitude'].lo, byId['op:shift_magnitude'].hi], ['shift', 10, 30]);
    assert.deepEqual(rows.map((r) => r.ord), [...rows.map((r) => r.ord)].sort((a, b) => a - b), 'операторы в устойчивом порядке');
  } finally {
    db.close();
  }
});

const SCHEMA = `CREATE TABLE rita_concept (id TEXT PRIMARY KEY, class TEXT, head TEXT, mods TEXT DEFAULT '', tail TEXT DEFAULT '', gender TEXT, status TEXT DEFAULT 'kb', source TEXT DEFAULT 'kb', rev TEXT DEFAULT 'kb', note_ru TEXT);
  CREATE TABLE rita_rel_type (id TEXT PRIMARY KEY, ord INTEGER, inherit INTEGER DEFAULT 0, transitive INTEGER DEFAULT 0, title_ru TEXT DEFAULT '', note_ru TEXT);
  CREATE TABLE rita_relation (subj TEXT, rel TEXT, obj TEXT, qty INTEGER, n INTEGER DEFAULT 1, status TEXT DEFAULT 'kb', source TEXT DEFAULT 'kb', rev TEXT DEFAULT 'kb', polarity TEXT DEFAULT '+', quant TEXT DEFAULT '', cond TEXT DEFAULT '', basis TEXT DEFAULT '', PRIMARY KEY (subj, rel, obj));
  CREATE TABLE rita_class_slot (class TEXT, slot TEXT, n INTEGER, title_ru TEXT, rel TEXT, param TEXT, range_ids TEXT, unit TEXT, verb TEXT, say TEXT, source TEXT DEFAULT 'kb', PRIMARY KEY (class, slot));
  CREATE TABLE rita_order (tbl TEXT, version INTEGER, n INTEGER, key_name TEXT, dir TEXT, note_ru TEXT);
  CREATE TABLE rita_measure (concept TEXT, param TEXT, title_ru TEXT, num INTEGER, den INTEGER DEFAULT 1, unit TEXT, note_ru TEXT, status TEXT DEFAULT 'kb', source TEXT DEFAULT 'kb', PRIMARY KEY (concept, param));
  CREATE TABLE rita_derived (subj TEXT, rel TEXT, obj TEXT, status TEXT, rule TEXT, proof TEXT, PRIMARY KEY (subj, rel, obj));`;

const CONCEPTS = [
  ['obj:base', 'object', 'основание'], ['obj:widget', 'object', 'прибор-а'], ['obj:gadget', 'object', 'прибор-б'],
  ['obj:stand', 'object', 'опора'], ['obj:pole', 'object', 'стойка'], ['obj:panel', 'object', 'панель'],
  ['obj:support', 'object', 'опора-род'], ['obj:part', 'object', 'часть'],
  ['act:hold', 'action', 'держать'], ['act:show', 'action', 'показывать'], ['act:protect', 'action', 'защищать'],
  ['act:notneeded', 'action', 'ненужное'], ['obj:steel', 'object', 'сталь'], ['obj:glass', 'object', 'стекло'],
  ['obj:opaque', 'object', 'непрозрачное'], ['obj:clear', 'object', 'прозрачное'],
  ['obj:island', 'object', 'остров-без-родни'],
];

const RELS = [
  ['obj:widget', 'is_a', 'obj:base', 1, '+'], ['obj:gadget', 'is_a', 'obj:base', 1, '+'],
  ['obj:support', 'is_a', 'obj:part', 1, '+'], ['obj:stand', 'is_a', 'obj:support', 1, '+'], ['obj:pole', 'is_a', 'obj:support', 1, '+'],
  ['obj:panel', 'is_a', 'obj:part', 1, '+'],
  ['obj:stand', 'used_for', 'act:hold', 1, '+'], ['obj:pole', 'used_for', 'act:hold', 1, '+'],
  ['obj:widget', 'has_part', 'obj:stand', 1, '+'], ['obj:widget', 'has_part', 'obj:panel', 1, '+'], ['obj:gadget', 'has_part', 'obj:pole', 1, '+'],
  ['obj:widget', 'used_for', 'act:show', 1, '+'], ['obj:gadget', 'used_for', 'act:show', 1, '+'], ['obj:gadget', 'used_for', 'act:protect', 1, '+'],
  ['obj:widget', 'used_for', 'act:notneeded', 1, '-'],
  ['obj:widget', 'made_of', 'obj:steel', 1, '+'], ['obj:gadget', 'made_of', 'obj:glass', 1, '+'],
  ['obj:widget', 'has_prop', 'obj:opaque', 1, '+'], ['obj:gadget', 'has_prop', 'obj:clear', 1, '+'],
  ['obj:opaque', 'opposite_of', 'obj:clear', 1, '+'], ['obj:clear', 'opposite_of', 'obj:opaque', 1, '+'],
];

/** Общая подготовка минимальной картины мира: два прибора-родителя и выравнивание. */
const SETUP = `$m = RitaMemory::open(':memory:');
  foreach (explode("\\n", ${JSON.stringify(SCHEMA)}) as $q) if (trim($q) !== '') $m->exec($q);
  $m->pdo->exec(file_get_contents('Rita/kb/99-proto-ops.sql'));
  foreach (${JSON.stringify(CONCEPTS)} as $c) $m->exec('INSERT INTO rita_concept (id, class, head) VALUES (?, ?, ?)', $c);
  foreach (${JSON.stringify(RELS)} as $r) $m->exec('INSERT INTO rita_relation (subj, rel, obj, n, polarity) VALUES (?, ?, ?, ?, ?)', $r);
  foreach (['is_a','has_part','used_for','made_of','has_prop'] as $i => $rel) $m->exec('INSERT INTO rita_rel_type (id, ord, inherit) VALUES (?, ?, 1)', [$rel, $i]);
  $m->exec('INSERT INTO rita_rel_type (id, ord, inherit) VALUES (?, ?, 0)', ['opposite_of', 9]);
  $t = new RitaTrace(); $w = new RitaWorld($m, $t);
  $widget = RitaWorldClass::of($m, $w, $t, 'obj:widget'); $gadget = RitaWorldClass::of($m, $w, $t, 'obj:gadget');
  $aligner = new RitaSlotAligner($w, $t);`;

/** PHP-тело, возвращающее объекты выравнивания (ступени 1–3). */
const MINIMAL = SETUP + `
  $a = $aligner->align([$widget, $gadget], ['obj:widget' => 0.75, 'obj:gadget' => 0.25]);
  echo json_encode([
    'align' => $a,
    'funcRole' => [$widget->funcRole('obj:stand')['key'], $widget->funcRole('obj:pole')['key'], $widget->funcRole('obj:panel')['key']],
    'parts_widget' => count($widget->parts()),
    'head' => $widget->head(),
    'dist_method' => $aligner->distance($widget, $gadget),
    'island_distance' => ($island = RitaWorldClass::of($m, $w, $t, 'obj:island'))->distanceTo($widget),
    'island_ancestor' => $island->commonAncestor($widget),
    'self_distance' => $widget->distanceTo($widget),
  ], JSON_UNESCAPED_UNICODE);`;

/** PHP-тело свёртки: combine → collapse под разные ситуации и дуги AC-3. */
const SUP = SETUP + `
  $sup = RitaSuperposition::combine([$widget, $gadget], ['obj:widget' => 0.75, 'obj:gadget' => 0.25], $aligner);
  $base = $sup->collapse([]);
  $noGlass = $sup->collapse(['forbid' => ['obj:glass']]);
  $needClear = $sup->collapse(['require' => ['obj:clear']]);
  $arc = $sup->collapse(['pins' => ['rel:made_of' => 'obj:glass']], [
    ['a' => 'rel:has_part:role:uses:act:hold', 'b' => 'rel:made_of', 'relation' => 'requires', 'pairs' => [['obj:stand', 'obj:steel']]],
    ['a' => 'rel:has_prop:obj:clear', 'b' => 'rel:made_of', 'relation' => 'conflicts', 'pairs' => [['obj:clear', 'obj:glass']]],
  ]);
  $clash = $sup->collapse(['pins' => ['rel:made_of' => 'obj:glass'], 'forbid' => ['obj:glass']]);
  $missing = $sup->collapse(['require' => ['obj:absent']]);
  $again = $sup->collapse([], null, 4);
  $slot = function (array $c, string $k) { foreach ($c['slots'] as $s) if ($s['key'] === $k) return $s; return null; };
  echo json_encode([
    'parents' => $sup->parents(), 'alphas' => $sup->alphas(), 'stats' => $sup->stats(),
    'base' => $base,
    'base_made' => $base['prototypes'][0]['values']['rel:made_of'] ?? null,
    'base_hold' => $base['prototypes'][0]['values']['rel:has_part:role:uses:act:hold'] ?? null,
    'no_glass_slot' => $slot($noGlass, 'rel:made_of'),
    'need_clear_opaque' => $slot($needClear, 'rel:has_prop:obj:opaque'),
    'need_clear_clear' => $slot($needClear, 'rel:has_prop:obj:clear'),
    'need_clear_values' => $needClear['prototypes'][0]['values']['rel:has_prop:obj:clear'] ?? null,
    'arc_show' => $slot($arc, 'rel:used_for:act:show'),
    'arc_clear' => $slot($arc, 'rel:has_prop:obj:clear'),
    'arc_hold' => $slot($arc, 'rel:has_part:role:uses:act:hold'),
    'clash' => $clash,
    'missing' => $missing,
    'again' => $again['prototypes'],
  ], JSON_UNESCAPED_UNICODE);`;

test('суперпозиция: combine собирает слоты и доли, свёртка даёт рецепты', { skip }, () => {
  const out = php(SUP);
  assert.deepEqual(out.parents, ['obj:widget', 'obj:gadget']);
  assert.deepEqual(out.alphas, { 'obj:widget': 0.75, 'obj:gadget': 0.25 });
  assert.equal(out.base.schema, 'rita-superposition/1');
  assert.equal(out.base.consistent, true);
  assert.equal(out.base.arcs, 0, 'без дуг очередь AC-3 пуста');
  assert.equal(out.base.removed, 0, 'без ситуации и дуг ничего не снято');
  assert.equal(out.base_made, 'obj:steel', 'спор материала решает доля сильного родителя');
  assert.equal(out.base_hold, 'obj:stand', 'опора берётся у прибора-а (доля 0.75)');
  assert.ok(out.base.prototypes.length >= 4, 'топ-K рецептов не пуст');
  assert.ok(out.base.prototypes[0].cost <= out.base.prototypes[1].cost, 'первый рецепт — наименьший штраф');
});

test('свёртка: запрет снимает кандидата, требование убирает противоположное', { skip }, () => {
  const out = php(SUP);
  assert.deepEqual(out.no_glass_slot.values, ['obj:steel'], 'запрет стекла оставляет сталь');
  assert.deepEqual(out.need_clear_opaque.values, ['none'], 'требование прозрачного снимает непрозрачное');
  assert.deepEqual(out.need_clear_clear.values, ['obj:clear'], 'требуемое значение привязано к своему слоту');
  assert.equal(out.need_clear_values, 'obj:clear', 'рецепт держит прозрачность');
});

test('AC-3: дуги requires и conflicts сужают домены по привязке', { skip }, () => {
  const out = php(SUP);
  assert.deepEqual(out.arc_hold.values, ['obj:pole'], 'стойка требует стали, основа стеклянная — остаётся ножка');
  assert.deepEqual(out.arc_clear.values, ['none'], 'прозрачное несовместимо со стеклом — остаётся свободный слот');
  assert.equal(out.arc_show.values.length, 2, 'слот назначения дугой не тронут');
});

test('свёртка: противоречие ситуации и пропавшее требование — несовместимость', { skip }, () => {
  const out = php(SUP);
  assert.equal(out.clash.consistent, false);
  assert.ok(out.clash.inconsistent.some((x) => x.reason === 'required_empty' && x.slot === 'rel:made_of'));
  assert.equal(out.clash.prototypes.length, 0, 'несовместимая ветвь рецептов не даёт');
  assert.equal(out.missing.consistent, false);
  assert.ok(out.missing.inconsistent.some((x) => x.reason === 'require_missing'));
});

test('свёртка детерминирована и рецепты идут по возрастанию штрафа', { skip }, () => {
  const a = php(SUP).again;
  const b = php(SUP).again;
  assert.deepEqual(a, b, 'тот же вход — тот же порядок рецептов');
  for (let i = 1; i < a.length; i++) assert.ok(a[i - 1].cost <= a[i].cost, 'штраф не убывает');
  assert.equal(a[0].rank, 1);
});

test('развёртка: функциональная роль сводит разные части одного назначения', { skip }, () => {
  const out = php(MINIMAL);
  assert.equal(out.head, 'прибор-а');
  assert.equal(out.parts_widget, 2, 'у прибора-а две части (опора и панель)');
  assert.deepEqual(out.funcRole, ['uses:act:hold', 'uses:act:hold', 'id:obj:panel'], 'ножка и стойка — одна роль, панель — своя');
});

test('выравнивание: общие, дополняющие, спорные и несовместимые слоты с долями', { skip }, () => {
  const { align } = php(MINIMAL);
  assert.deepEqual(align.parents, ['obj:widget', 'obj:gadget']);
  assert.deepEqual(align.alphas, { 'obj:widget': 0.75, 'obj:gadget': 0.25 });
  assert.equal(align.distance, 2, 'через общее основание — два шага');
  assert.equal(align.common_ancestor, 'obj:base');

  const slot = (key) => align.slots.find((s) => s.spec.key === key);
  const hold = slot('rel:has_part:role:uses:act:hold');
  assert.equal(hold.category, 'common');
  assert.deepEqual(hold.present, ['obj:widget', 'obj:gadget']);
  assert.deepEqual(hold.candidates.map((c) => c.value), ['obj:stand', 'obj:pole'], 'две конкурирующие опоры в одном слоте');
  assert.deepEqual(hold.candidates.map((c) => c.share_weight), [0.75, 0.25]);
  assert.equal(hold.func_role, 'uses:act:hold');
  assert.equal(hold.spec.single_value, false);

  const panel = slot('rel:has_part:role:id:obj:panel');
  assert.equal(panel.category, 'complementary');
  const freePanel = panel.candidates.find((c) => c.value === 'none');
  assert.ok(freePanel, 'у дополняющего слота есть свободный кандидат');
  assert.equal(freePanel.share_weight, 0.25);
  assert.equal(freePanel.meta.free, true);

  assert.equal(slot('rel:used_for:act:show').category, 'common');
  const protect = slot('rel:used_for:act:protect');
  assert.equal(protect.category, 'complementary');
  assert.equal(protect.candidates.find((c) => c.value === 'none').share_weight, 0.75);
  assert.equal(slot('rel:used_for:act:notneeded'), undefined, 'связь со знаком минус не входит в суперпозицию');

  const made = slot('rel:made_of');
  assert.equal(made.category, 'conflicting', 'материал основы — единственное поле, значения спорят');
  assert.deepEqual(made.candidates.map((c) => c.value), ['obj:steel', 'obj:glass']);
  assert.equal(made.spec.single_value, true);

  const opaque = slot('rel:has_prop:obj:opaque');
  const clear = slot('rel:has_prop:obj:clear');
  assert.equal(opaque.category, 'incompatible');
  assert.equal(clear.category, 'incompatible');
  assert.equal(opaque.conflicts.length, 1);
  assert.deepEqual([...opaque.conflicts[0].parents].sort(), ['obj:gadget', 'obj:widget']);
  assert.ok(opaque.conflicts[0].proof.some((p) => p.includes('opposite_of')), 'причина конфликта — противоположность');
  assert.deepEqual(align.stats, { common: 2, complementary: 2, conflicting: 1, incompatible: 2 });
});

test('дистанция ветвей: счёт шагов, сам с собой и несводимые ветви', { skip }, () => {
  const out = php(MINIMAL);
  assert.equal(out.dist_method, 2, 'distance() совпадает с align().distance');
  assert.equal(out.self_distance, 0, 'класс на нуле от самого себя');
  assert.equal(out.island_distance, null, 'у ветви без общего предка дистанции нет');
  assert.equal(out.island_ancestor, null, 'общего предка нет — null, а не ошибка');
});

test('выравнивание детерминировано и не зависит от порядка доли', { skip }, () => {
  const a = php(MINIMAL).align;
  const b = php(MINIMAL).align;
  assert.deepEqual(a.slots.map((s) => [s.spec.key, s.category]), b.slots.map((s) => [s.spec.key, s.category]));
  assert.deepEqual(a.slots.map((s) => s.spec.key), [...a.slots.map((s) => s.spec.key)].sort(), 'слоты в устойчивом порядке ключей');
});

test('реальная картина мира: стол и стул выравниваются, ветви посчитаны', { skip, timeout: 120000 }, () => {
  const out = php(`$m = RitaMemory::open(':memory:'); $m->deploy('Rita/kb', sys_get_temp_dir() . '/rita-no-memory');
    $t = new RitaTrace(); $w = new RitaWorld($m, $t);
    $table = RitaWorldClass::of($m, $w, $t, 'obj:table'); $chair = RitaWorldClass::of($m, $w, $t, 'obj:chair');
    $aligner = new RitaSlotAligner($w, $t);
    $a = $aligner->align([$table, $chair]);
    $part = null;
    foreach ($a['slots'] as $s) if ($s['func_role'] !== null && $s['category'] === 'common') $part = $s;
    $free = 0;
    foreach ($a['slots'] as $s) foreach ($s['candidates'] as $c) if ($c['meta']['free'] === true) $free++;
    echo json_encode([
      'id_table' => $table->id(), 'id_chair' => $chair->id(),
      'parts_table' => count($table->parts()), 'parts_chair' => count($chair->parts()),
      'distance' => $a['distance'], 'ancestor' => $a['common_ancestor'],
      'common_part_role' => $part['func_role'] ?? null,
      'common_part_values' => $part === null ? [] : array_column($part['candidates'], 'value'),
      'free_candidates' => $free,
      'proven' => array_reduce($a['slots'], fn($ok, $s) => $ok && array_reduce($s['candidates'], fn($o, $c) => $o && is_array($c['proof']) && ($c['origin_parent'] === '' || str_starts_with($c['origin_parent'], 'obj:')), true), true),
      'unproven' => array_map(fn($s) => $s['spec']['key'], array_values(array_filter($a['slots'], fn($s) => array_reduce($s['candidates'], fn($o, $c) => $o && is_array($c['proof']) && ($c['origin_parent'] === '' || str_starts_with($c['origin_parent'], 'obj:')), true) === false))),
    ], JSON_UNESCAPED_UNICODE);`);
  assert.equal(out.id_table, 'obj:table');
  assert.ok(out.parts_table >= 2 && out.parts_chair >= 2, 'у стола и стула есть части');
  assert.ok(out.distance >= 2, 'ветви стола и стула расходятся');
  assert.ok(typeof out.ancestor === 'string' && out.ancestor.startsWith('obj:'), 'у ветвей есть общий предок');
  assert.equal(out.common_part_role, 'uses:act:hold_up', 'общая опора (ножка) — один выровненный слот');
  assert.deepEqual(out.common_part_values, ['obj:leg', 'obj:leg']);
  assert.ok(out.free_candidates >= 1, 'есть дополняющие слоты со свободным кандидатом');
  assert.equal(out.proven, true, 'у каждого кандидата есть родитель и доказательство');
  assert.deepEqual(out.unproven, []);
});

test('реальная картина мира: свёртка стола и стула даёт целостный рецепт с ножкой', { skip, timeout: 120000 }, () => {
  const out = php(`$m = RitaMemory::open(':memory:'); $m->deploy('Rita/kb', sys_get_temp_dir() . '/rita-no-memory');
    $t = new RitaTrace(); $w = new RitaWorld($m, $t);
    $table = RitaWorldClass::of($m, $w, $t, 'obj:table'); $chair = RitaWorldClass::of($m, $w, $t, 'obj:chair');
    $aligner = new RitaSlotAligner($w, $t);
    $sup = RitaSuperposition::combine([$table, $chair], ['obj:table' => 0.5, 'obj:chair' => 0.5], $aligner);
    $c = $sup->collapse([], null, 3);
    $leg = false; $proven = true; $ordered = true;
    foreach ($c['prototypes'] as $p) foreach ($p['values'] as $v) if ($v === 'obj:leg') $leg = true;
    foreach ($c['prototypes'] as $p) if ($p['proof'] === []) $proven = false;
    for ($i = 1; $i < count($c['prototypes']); $i++) if ($c['prototypes'][$i - 1]['cost'] > $c['prototypes'][$i]['cost']) $ordered = false;
    echo json_encode([
      'schema' => $c['schema'], 'consistent' => $c['consistent'],
      'protos' => count($c['prototypes']), 'slots' => count($c['slots']),
      'leg' => $leg, 'proven' => $proven, 'ordered' => $ordered,
      'rank' => $c['prototypes'][0]['rank'] ?? 0,
    ], JSON_UNESCAPED_UNICODE);`);
  assert.equal(out.schema, 'rita-superposition/1');
  assert.equal(out.consistent, true, 'выровненная суперпозиция стола и стула целостна');
  assert.ok(out.slots >= 4, 'слотов у двух родителей не меньше четырёх');
  assert.ok(out.protos >= 1, 'есть рецепты');
  assert.equal(out.leg, true, 'ножка (общая опора) входит в рецепт');
  assert.equal(out.proven, true, 'у рецептов есть доказательство-адреса строк');
  assert.equal(out.ordered, true, 'рецепты идут по возрастанию штрафа');
  assert.equal(out.rank, 1);
});

/** Мир связывания: к прибору-а и прибору-б добавлены роды материала и карточки полей с родом значения. */
const BIND = SETUP + `
  foreach ([['obj:material', 'object', 'материал'], ['obj:alloy', 'object', 'сплав'], ['obj:bronze', 'object', 'бронза']] as $c) $m->exec('INSERT INTO rita_concept (id, class, head) VALUES (?, ?, ?)', $c);
  foreach ([['obj:steel', 'obj:material'], ['obj:glass', 'obj:material'], ['obj:alloy', 'obj:material'], ['obj:bronze', 'obj:alloy']] as $r) $m->exec("INSERT INTO rita_relation (subj, rel, obj, n, polarity) VALUES (?, 'is_a', ?, 1, '+')", $r);
  foreach ([['obj:widget', 'made_of', 'mdf', 'материал', 'obj:material'], ['obj:gadget', 'made_of', 'mdf', 'материал', 'obj:material'], ['obj:widget', 'has_part', 'hpart', 'части', 'obj:part'], ['obj:gadget', 'has_part', 'hpart', 'части', 'obj:part']] as $s) $m->exec('INSERT INTO rita_class_slot (class, slot, n, title_ru, rel, range_ids, source) VALUES (?, ?, 1, ?, ?, ?, ?)', [$s[0], $s[2], $s[3], $s[1], $s[4], 'kb']);
  $a = $aligner->align([$widget, $gadget], ['obj:widget' => 0.75, 'obj:gadget' => 0.25]);
  $binder = new RitaSlotBinder($m, $w, $t);
  $bound = $binder->bind($a);
  $noBronze = $binder->bind($a, ['forbid' => ['obj:bronze']]);
  $again = $binder->bind($a);
  $sup = RitaSuperposition::combine([$widget, $gadget], ['obj:widget' => 0.75, 'obj:gadget' => 0.25], $aligner, $binder);
  $collapsed = $sup->collapse([]);
  $slot = function (array $al, string $k) { foreach ($al['slots'] as $s) if ($s['spec']['key'] === $k) return $s; return null; };
  $made = $slot($bound, 'rel:made_of');
  $panel = $slot($bound, 'rel:has_part:role:id:obj:panel');
  $madeForb = $slot($noBronze, 'rel:made_of');
  echo json_encode([
    'made_values' => array_map(fn($c) => $c['value'], $made['candidates']),
    'made_added' => array_values(array_filter($made['candidates'], fn($c) => ($c['meta']['bound'] ?? false) === true)),
    'made_forb_values' => array_map(fn($c) => $c['value'], $madeForb['candidates']),
    'panel_values' => array_map(fn($c) => $c['value'], $panel['candidates']),
    'panel_free' => count(array_filter($panel['candidates'], fn($c) => ($c['meta']['free'] ?? false) === true)),
    'bindings' => $bound['bindings'],
    'again_bindings' => $again['bindings'],
    'collapsed_bindings' => $collapsed['bindings'],
  ], JSON_UNESCAPED_UNICODE);`;

test('связывание: спорный слот получает значения картины мира по роду, свободный не тронут', { skip }, () => {
  const out = php(BIND);
  assert.deepEqual(out.made_values, ['obj:steel', 'obj:glass', 'obj:alloy', 'obj:bronze'], 'к спору материала добавлены значения рода');
  assert.equal(out.made_added.length, 2, 'два связанных значения из рода материала');
  assert.ok(out.made_added.every((c) => c.origin_parent === 'kb:bind'), 'происхождение связанных значений — kb:bind');
  assert.ok(out.made_added.every((c) => c.meta.bound === true && c.meta.score >= 1), 'связанные значения помечены и оценены');
  assert.ok(out.made_added.every((c) => Array.isArray(c.proof) && c.proof.length > 0), 'у связанного значения есть доказательство-адрес');
  assert.deepEqual(out.made_forb_values, ['obj:steel', 'obj:glass', 'obj:alloy'], 'запрет bronze снимает бронзу и её виды из рода');
  assert.deepEqual(out.panel_values, ['obj:panel', 'none'], 'дополняющий слот с чужой функциональной ролью не связывается');
  assert.equal(out.panel_free, 1, 'свободный кандидат сохраняется, когда связать нечем');
  assert.equal(out.bindings['rel:made_of'], 2, 'связывание спорного материала — два значения');
});

test('связывание: подключено к свёртке и детерминировано', { skip }, () => {
  const out = php(BIND);
  assert.deepEqual(out.bindings, out.again_bindings, 'тот же вход — то же связывание');
  assert.deepEqual(out.collapsed_bindings, out.bindings, 'свёртка несёт счёт связывания из combine с RitaSlotBinder');
  assert.ok(Object.keys(out.bindings).includes('rel:made_of'), 'спорный слот попал в связывание');
});

/** Мир мутации: у прозрачного появился сосед по роду (матовое), не противоположный непрозрачному. */
const MUT = SETUP + `
  $m->exec("INSERT INTO rita_concept (id, class, head) VALUES ('obj:glassmedium', 'object', 'среда стекла')");
  $m->exec("INSERT INTO rita_concept (id, class, head) VALUES ('obj:frosted', 'object', 'матовое')");
  $m->exec("INSERT INTO rita_relation (subj, rel, obj, n, polarity) VALUES ('obj:clear', 'is_a', 'obj:glassmedium', 1, '+')");
  $m->exec("INSERT INTO rita_relation (subj, rel, obj, n, polarity) VALUES ('obj:frosted', 'is_a', 'obj:glassmedium', 1, '+')");
  $w = new RitaWorld($m, $t);
  $mut = RitaProtoMutator::of($m, $w, $t);
  $conflict = ['a' => ['slot' => 'rel:has_prop:obj:opaque', 'value' => 'obj:opaque'], 'b' => ['slot' => 'rel:has_prop:obj:clear', 'value' => 'obj:clear']];
  $recipe = ['values' => ['rel:has_prop:obj:opaque' => 'obj:opaque', 'rel:has_prop:obj:clear' => 'obj:clear'], 'conflicts' => [$conflict], 'needs_mutation' => true];
  $r = $mut->resolve($recipe);
  $ops = []; foreach ($mut->operators() as $o) $ops[$o['id']] = $o;
  $split = $mut->apply($ops['op:split_support'], ['rel:has_part:a' => 'obj:stand', 'rel:has_part:b' => 'obj:pole'], ['slot' => 'rel:has_part:a', 'value' => 'obj:stand'], ['slot' => 'rel:has_part:b', 'value' => 'obj:pole']);
  $merge = $mut->apply($ops['op:merge_carrier'], ['rel:has_part:a' => 'obj:stand', 'rel:has_part:b' => 'obj:pole'], ['slot' => 'rel:has_part:a', 'value' => 'obj:stand'], ['slot' => 'rel:has_part:b', 'value' => 'obj:pole']);
  $shift = $mut->apply($ops['op:shift_magnitude'], ['param:mass' => '50'], ['slot' => 'param:mass', 'value' => '50'], ['slot' => 'rel:none', 'value' => 'x']);
  $sup = RitaSuperposition::combine([$widget, $gadget], ['obj:widget' => 0.75, 'obj:gadget' => 0.25], $aligner);
  $c = $sup->collapse(['pins' => ['rel:has_prop:obj:opaque' => 'obj:opaque', 'rel:has_prop:obj:clear' => 'obj:clear']], null, 2, $mut);
  echo json_encode([
    'schema' => $r['schema'], 'applied' => $r['applied'], 'resolved' => $r['resolved'], 'unhandled' => count($r['unhandled']),
    'mut_op' => $r['mutations'][0]['op'] ?? null, 'mut_from' => $r['mutations'][0]['from'] ?? null, 'mut_to' => $r['mutations'][0]['to'] ?? null,
    'has_frosted' => $r['recipe']['values']['rel:has_prop:obj:frosted'] ?? null,
    'has_clear' => array_key_exists('rel:has_prop:obj:clear', $r['recipe']['values']),
    'split' => $split, 'merge' => $merge, 'shift' => $shift,
    'proto_mutation' => $c['prototypes'][0]['mutation'] ?? null,
  ], JSON_UNESCAPED_UNICODE);`;

test('мутация: замена соседом по роду снимает противоположность', { skip }, () => {
  const out = php(MUT);
  assert.equal(out.schema, 'rita-proto-mutation/1');
  assert.equal(out.applied, true);
  assert.equal(out.resolved, 1, 'противоречие разрешено одним оператором');
  assert.equal(out.unhandled, 0, 'неразрешённых не осталось');
  assert.equal(out.mut_op, 'op:replace_neighbor');
  assert.equal(out.mut_from, 'obj:clear');
  assert.equal(out.mut_to, 'obj:frosted', 'прозрачное заменено матовым — соседом по роду');
  assert.equal(out.has_frosted, 'obj:frosted', 'рецепт держит заменённое значение');
  assert.equal(out.has_clear, false, 'противоречащее значение ушло');
});

test('мутация: раздвоение узла, слияние и сдвиг величины', { skip }, () => {
  const out = php(MUT);
  assert.deepEqual(Object.keys(out.split.values).sort(), ['rel:has_part:a|node:1', 'rel:has_part:b|node:2'], 'противоположное разведено по двум узлам');
  assert.equal(out.split.mutation.kind, 'split');
  assert.deepEqual(out.merge.values, { 'rel:has_part:a': 'obj:stand' }, 'слияние сводит второй слот в один носитель');
  assert.equal(out.merge.mutation.reason, 'single_carrier');
  assert.deepEqual(out.shift.values, { 'param:mass': '30' }, 'величина сдвинута к верхней границе 10..30');
  assert.equal(out.shift.mutation.kind, 'shift');
});

test('мутация: подключена к свёртке через needs_mutation и разрешает пины', { skip }, () => {
  const out = php(MUT);
  assert.ok(out.proto_mutation, 'рецепт с needs_mutation получил разбор мутацией');
  assert.equal(out.proto_mutation.schema, 'rita-proto-mutation/1');
  assert.ok(out.proto_mutation.resolved >= 1, 'пины противоположностей разрешены');
  assert.equal(out.proto_mutation.recipe.needs_mutation, false);
});

/** Мир без соседа по роду: замена невозможна, в дело идёт раздвоение узла. */
const MUTFALL = SETUP + `
  $mut = RitaProtoMutator::of($m, $w, $t);
  $conflict = ['a' => ['slot' => 'rel:has_prop:obj:opaque', 'value' => 'obj:opaque'], 'b' => ['slot' => 'rel:has_prop:obj:clear', 'value' => 'obj:clear']];
  $recipe = ['values' => ['rel:has_prop:obj:opaque' => 'obj:opaque', 'rel:has_prop:obj:clear' => 'obj:clear'], 'conflicts' => [$conflict], 'needs_mutation' => true];
  $r = $mut->resolve($recipe);
  echo json_encode(['op' => $r['mutations'][0]['op'] ?? null, 'keys' => array_keys($r['recipe']['values']), 'unhandled' => count($r['unhandled']), 'applied' => $r['applied']], JSON_UNESCAPED_UNICODE);`;

test('мутация: без соседа по роду противоречие разрешает раздвоение узла', { skip }, () => {
  const out = php(MUTFALL);
  assert.equal(out.applied, true);
  assert.equal(out.op, 'op:split_zone', 'замена не нашла соседа — сработал следующий приём по виду слота');
  assert.equal(out.unhandled, 0);
  assert.deepEqual(out.keys.sort(), ['rel:has_prop:obj:clear|node:2', 'rel:has_prop:obj:opaque|node:1'].sort(), 'оба значения сохранены в разных узлах');
});
