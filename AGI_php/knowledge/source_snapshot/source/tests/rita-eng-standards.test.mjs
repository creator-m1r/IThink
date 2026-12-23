import test from 'node:test';
import assert from 'node:assert/strict';
import { execFileSync, spawnSync } from 'node:child_process';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const source = String.raw`
require 'Rita/brain/infra/RitaMemory.php';
require 'Rita/brain/knowledge/rules/RitaDrawRules.php';
$path = tempnam(sys_get_temp_dir(), 'eskd');
$m = RitaMemory::open($path); $m->deploy();
$e = new RitaDrawRules($m);
$fmt = $e->pick('format.sheet_size', ['format' => 'A3']);
$scale = $e->pick('scale.allowed', ['scale_kind' => 'decrease']);
$line = $e->pick('line.thickness', ['line_kind' => 'main']);
$font = $e->pick('font.height', []);
$rough = $e->pick('surface.roughness_ra', []);
$weld = $e->pick('weld.symbol.arrow', ['feature' => 'weld']);
$thread = $e->pick('thread.designation', ['feature' => 'thread']);
$pos = $e->pick('position.unique', ['doc' => 'assembly']);
$bom = $e->pick('bom.sections', ['doc' => 'bom']);
$title = $e->pick('title_block.form', ['doc' => 'part']);
$plan = $e->plan('eskd_release', ['stage' => 'release']);
echo json_encode([
  'fmt' => [$fmt['value'], $fmt['standard'], $fmt['verified']],
  'scale' => $scale['value'], 'line' => $line['value'], 'font' => $font['value'],
  'rough' => $rough['value'], 'weld' => $weld['standard'], 'thread' => $thread['value'],
  'pos' => $pos['standard'], 'bom' => $bom['value'], 'title' => $title['value'],
  'plan' => array_column($plan, 'step'),
  'missing' => array_values(array_filter([$fmt, $scale, $line, $font, $rough, $weld, $thread, $pos, $bom, $title], fn($x) => $x === null)),
]);
`;

test('ESKD knowledge is available through RitaDrawRules', { skip: !hasPhp && 'no php pdo_sqlite', timeout: 120000 }, () => {
  const result = JSON.parse(execFileSync('php', ['-d', 'memory_limit=1G', '-r', source], {
    cwd: root, encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off' },
  }));
  assert.deepEqual(result.fmt, ['297x420', 'ГОСТ 2.301-68', true]);
  assert.equal(result.scale, '1:1;1:2;1:2.5;1:4;1:5;1:10');
  assert.equal(result.line, 'S');
  assert.equal(result.font, '2.5;3.5;5;7;10;14;20;28;40');
  assert.match(result.rough, /1\.6/);
  assert.equal(result.weld, 'ГОСТ 2.312-72');
  assert.equal(result.thread, 'M;Tr;G');
  assert.equal(result.pos, 'ГОСТ 2.109-73');
  assert.equal(result.bom, 'документация;сборочные единицы;детали;стандартные изделия;материалы');
  assert.equal(result.title, '1');
  assert.deepEqual(result.plan, [1, 2, 3, 4]);
  assert.deepEqual(result.missing, []);
});
