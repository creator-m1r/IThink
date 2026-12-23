import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';

const root = new URL('../..', import.meta.url).pathname;
const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

function run() {
  const code = String.raw`
require 'Rita/brain/infra/RitaMemory.php';
require 'Rita/brain/competences/engineering/synthesis/RitaFuncTree.php';
require 'Rita/brain/competences/engineering/synthesis/RitaPrincipleMatcher.php';
require 'Rita/brain/ports/RitaPorts.php';
$m = RitaMemory::open(':memory:');
$m->deploy(null, getenv('RITA_MEMORY_DIR'));
$tree = (new RitaFuncTree($m))->build(['schema' => 'rita-spec/1', 'flows' => [
  ['flow_kind' => 'energy', 'functions' => ['fn:elec_to_rot', 'fn:scale_torque_speed']],
  ['flow_kind' => 'matter', 'functions' => [['func_id' => 'fn:store_bulk_fluid', 'node_id' => 'hopper']]],
]]);
$match = (new RitaPrincipleMatcher($m))->match('fn:rot_to_lin');
$range_ok = (new RitaPrincipleMatcher($m))->match('fn:rot_to_lin', ['temperature' => 20, 'input' => 1]);
$range_bad = (new RitaPrincipleMatcher($m))->match('fn:rot_to_lin', ['temperature' => 130]);
$input_bad = (new RitaPrincipleMatcher($m))->match('fn:rot_to_lin', ['input' => 0.0001]);
$flag_bad = (new RitaPrincipleMatcher($m))->match('fn:rot_to_lin', ['steady' => false]);
$flag_ok = (new RitaPrincipleMatcher($m))->match('fn:rot_to_lin', ['steady' => true]);
$portTree = (new RitaPorts($m))->port('eng.synth')->call(['action' => 'tree', 'payload' => ['schema' => 'rita-spec/1', 'flows' => [['flow_kind' => 'energy', 'functions' => ['fn:elec_to_rot']]]]]);
 $portMatch = (new RitaPorts($m))->port('eng.synth')->call(['action' => 'principles', 'payload' => ['func_id' => 'fn:rot_to_lin', 'limits' => ['temperature' => 20]]]);
 $port = (new RitaPorts($m))->port('eng.synth');
 $coverageCases = [
   'transport_dosing' => [
     'functions' => ['fn:move_bulk_cont'],
     'units' => [['id' => 'motor', 'concept' => 'obj:electric_motor', 'out' => ['rpm' => 1500, 'T_Nm' => 20]], ['id' => 'conveyor', 'concept' => 'obj:belt_conveyor', 'need' => ['rpm' => 750, 'T_Nm' => 10]]],
   ],
   'mixing_thermal' => [
     'flows' => [['flow_kind' => 'matter', 'functions' => ['fn:mix_homogenize']], ['flow_kind' => 'energy', 'functions' => ['fn:heat_transfer']]],
     'units' => [['id' => 'pump', 'concept' => 'obj:centrifugal_pump'], ['id' => 'vessel', 'concept' => 'obj:mixing_vessel']],
   ],
   'optical_measurement' => [
     'functions' => ['fn:sense_geometry_opt'],
     'units' => [['id' => 'camera', 'concept' => 'obj:camera'], ['id' => 'controller', 'concept' => 'obj:plc_controller']],
   ],
   'lifting' => [
     'functions' => ['fn:elec_to_rot', 'fn:scale_torque_speed', 'fn:rot_to_lin'],
     'units' => [['id' => 'motor', 'concept' => 'obj:electric_motor', 'out' => ['rpm' => 1500, 'T_Nm' => 20]], ['id' => 'screw', 'concept' => 'obj:lead_screw', 'need' => ['rpm' => 100, 'T_Nm' => 10]]],
   ],
   'hydraulic' => [
     'functions' => ['fn:convey_fluid', 'fn:throttle_flow'],
     'units' => [['id' => 'pump', 'concept' => 'obj:centrifugal_pump'], ['id' => 'valve', 'concept' => 'obj:control_valve']],
   ],
 ];
 $coverage = [];
 foreach ($coverageCases as $name => $case) {
   $treeInput = ['schema' => 'rita-spec/1'];
   if (isset($case['flows'])) $treeInput['flows'] = $case['flows'];
   else $treeInput['functions'] = $case['functions'];
   $coverageTree = $port->call(['action' => 'tree', 'payload' => $treeInput]);
   $principles = [];
   foreach ($coverageTree['nodes'] as $node) {
     $principles[$node['func_id']] = $port->call(['action' => 'principles', 'payload' => ['func_id' => $node['func_id']]])['principles'];
   }
   $synthesis = $port->call(['action' => 'synthesize', 'payload' => ['units' => $case['units'], 'variants' => 1]]);
   $coverage[$name] = ['tree' => $coverageTree, 'principles' => $principles, 'synthesis' => $synthesis];
 }
 $out = ['funcs' => (int)$m->value('SELECT count(*) FROM rita_eng_func'), 'effects' => (int)$m->value('SELECT count(*) FROM rita_eng_effect'), 'ports' => (int)$m->value('SELECT count(*) FROM rita_eng_port'), 'tree' => $tree, 'match' => $match, 'range_ok' => $range_ok, 'range_bad' => $range_bad, 'input_bad' => $input_bad, 'flag_bad' => $flag_bad, 'flag_ok' => $flag_ok, 'port_match' => $portMatch];
 $out['port_tree'] = $portTree;
 $out['coverage'] = $coverage;
 echo json_encode($out, JSON_UNESCAPED_UNICODE);
`;
  const r = spawnSync('php', ['-r', code], { cwd: root, encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: '/tmp/rita-func-synth-test' } });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  return JSON.parse(r.stdout);
}

test('catalogue has 30 functions, 150 effects and 80 three-port classes', { skip: !hasPhp && 'php pdo_sqlite is unavailable' }, () => {
  const out = run();
  assert.equal(out.funcs, 30);
  assert.equal(out.effects, 150);
  assert.ok(out.ports >= 240, `три порта на 80 классов и больше (соседние дорожки добавляют аппараты): ${out.ports}`);
});

test('function tree preserves independent M/E branches', { skip: !hasPhp && 'php pdo_sqlite is unavailable' }, () => {
  const out = run();
  assert.equal(out.tree.nodes.length, 3);
  assert.equal(out.tree.edges.length, 1);
  assert.equal(out.tree.edges[0].compatible, true);
  assert.equal(out.tree.complete, true);
  assert.equal(out.tree.roots.length, 2);
  assert.equal(out.tree.terminals.length, 2);
  assert.equal(out.port_tree.nodes.length, 1);
  assert.equal(out.port_tree.complete, true);
  assert.ok(out.match.length > 0);
  assert.ok(out.match.every((row) => row.carrier_concept && row.law_or_proc));
});

test('principle matcher enforces numeric ranges and applicability flags', { skip: !hasPhp && 'php pdo_sqlite is unavailable' }, () => {
  const out = run();
  assert.equal(out.range_ok.length, 5);
  assert.equal(out.range_bad.length, 4);
  assert.equal(out.input_bad.length, 0);
  assert.equal(out.flag_bad.length, 4);
  assert.equal(out.flag_ok.length, 5);
  assert.equal(out.port_match.principles.length, 5);
});

test('functional synthesis covers five engineering industries through one port', { skip: !hasPhp && 'php pdo_sqlite is unavailable' }, () => {
  const out = run();
  const expectedNodes = {
    transport_dosing: 1,
    mixing_thermal: 2,
    optical_measurement: 1,
    lifting: 3,
    hydraulic: 2,
  };
  for (const [name, expected] of Object.entries(expectedNodes)) {
    const coverage = out.coverage[name];
    assert.equal(coverage.tree.schema, 'rita-func-tree/1', name);
    assert.equal(coverage.tree.nodes.length, expected, `${name}: function nodes`);
    assert.equal(coverage.tree.complete, true, `${name}: complete function tree`);
    assert.deepEqual(coverage.tree.missing, [], `${name}: missing tree data`);
    assert.equal(Object.keys(coverage.principles).length, expected, `${name}: principle groups`);
    for (const [funcId, principles] of Object.entries(coverage.principles)) {
      assert.equal(principles.length, 5, `${name}/${funcId}: physical effects`);
      assert.ok(principles.every((row) => row.carrier_concept && row.law_or_proc && row.source), `${name}/${funcId}: traceability`);
    }
    assert.equal(coverage.synthesis.schema, 'rita-arch-cand-set/1', `${name}: candidate schema`);
    assert.equal(coverage.synthesis.ready, true, `${name}: ready candidate`);
    assert.equal(coverage.synthesis.missing.length, 0, `${name}: synthesis missing data`);
    assert.equal(coverage.synthesis.candidates.length, 1, `${name}: candidate count`);
    assert.equal(coverage.synthesis.candidates[0].ok, true, `${name}: candidate status`);
    assert.ok(coverage.synthesis.candidates[0].links.length >= 1, `${name}: port link`);
  }
});

test('function tree reports explicit dependency cycles', { skip: !hasPhp && 'php pdo_sqlite is unavailable' }, () => {
  const code = String.raw`
require 'Rita/brain/infra/RitaMemory.php';
require 'Rita/brain/competences/engineering/synthesis/RitaFuncTree.php';
$m = RitaMemory::open(':memory:');
$m->deploy(null, getenv('RITA_MEMORY_DIR'));
$tree = (new RitaFuncTree($m))->build(['schema' => 'rita-spec/1', 'flow' => [
  ['node_id' => 'a', 'func_id' => 'fn:elec_to_rot', 'depends_on' => 'b'],
  ['node_id' => 'b', 'func_id' => 'fn:rot_to_lin', 'depends_on' => 'a'],
]]);
echo json_encode($tree);
`;
  const r = spawnSync('php', ['-r', code], { cwd: root, encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: '/tmp/rita-func-synth-test' } });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  const tree = JSON.parse(r.stdout);
  assert.equal(tree.edges.length, 2);
  assert.equal(tree.missing.includes('cycle'), true);
  assert.equal(tree.complete, false);
});
