import test from 'node:test';
import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';

test('граф: цепочка, цикл, одиночный узел, отсутствующая зависимость и фильтр', () => {
  const php = `
require 'Rita/brain/knowledge/registry/RitaDependencyGraph.php';
function a($id, $deps) { return ['id'=>$id, 'version'=>'1', 'state'=>'registered', 'sourceHash'=>'hash', 'dependencies'=>array_map(fn($d)=>['id'=>$d, 'version'=>'1'], $deps)]; }
$a = [a('z', []), a('c', ['b']), a('b', ['a']), a('a', []), a('x', ['y']), a('y', ['x']), a('self', ['self']), a('broken', ['absent'])];
$settings = [['key'=>'p', 'source'=>'rita_param', 'revision'=>0]];
$full = RitaDependencyGraph::build($a, $settings);
$filtered = RitaDependencyGraph::build($a, $settings, 'c');
$isolated = RitaDependencyGraph::build($a, $settings, 'z');
try { RitaDependencyGraph::build($a, $settings, 'unknown'); $unknown = false; } catch (InvalidArgumentException $e) { $unknown = true; }
echo json_encode([$full, $filtered, $isolated, $unknown, RitaDependencyGraph::build(array_reverse($a), $settings)]);
`;
  const [full, filtered, isolated, unknown, reversed] = JSON.parse(execFileSync('php', ['-r', php], { encoding: 'utf8' }));
  assert.deepEqual(full, reversed);
  assert.deepEqual(full.cycles, [['algorithm:self@1'], ['algorithm:x@1', 'algorithm:y@1']]);
  assert.deepEqual(full.missingDependencies, [{ from: 'algorithm:broken@1', to: 'algorithm:absent@1', type: 'depends_on', source: 'trusted-catalog' }]);
  assert.deepEqual(filtered.nodes.map((n) => n.key), ['algorithm:a@1', 'algorithm:b@1', 'algorithm:c@1']);
  assert.deepEqual(filtered.edges.map((e) => [e.from, e.to]), [['algorithm:b@1', 'algorithm:a@1'], ['algorithm:c@1', 'algorithm:b@1']]);
  assert.deepEqual(filtered.cycles, []);
  assert.deepEqual(isolated.nodes.map((n) => n.key), ['algorithm:z@1']);
  assert.deepEqual(isolated.edges, []);
  assert.equal(full.nodes.find((n) => n.key === 'algorithm:a@1').environment, null, 'среда не выдумывается, если её нет в каталоге');
  assert.equal(unknown, true);
});
