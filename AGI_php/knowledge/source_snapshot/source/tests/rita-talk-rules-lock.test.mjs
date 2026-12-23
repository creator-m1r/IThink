// Полнота свода правил движка (87-ENGINE-RULES.md, rita_engine_rule): у каждого правила есть место, проверка и
// строка в документе; групп не меньше шести; ни одного правила в статусе «не сделано».
// Запуск: node --test Rita/tests/rita-talk-rules-lock.test.mjs
import test from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { readFileSync } from 'node:fs';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

const code = `
require_once 'Rita/brain/infra/RitaMemory.php';
require_once 'Rita/brain/api/RitaSocial.php';
$m = RitaMemory::open(':memory:');
$m->deploy(null, getenv('RITA_MEMORY_DIR'));
$bad = []; $groups = []; $ids = [];
foreach ($m->rows('SELECT * FROM rita_engine_rule ORDER BY id') as $r) {
  $id = (string)$r['id'];
  if (isset($ids[$id])) $bad[] = "$id: повтор номера";
  $ids[$id] = true;
  $groups[(string)$r['grp']][] = $id;
  if (($r['status'] ?? '') !== 'done') $bad[] = "$id: статус " . $r['status'];
  $where = (string)$r['where_is'];
  if (str_contains($where, '::')) {
    [$cls, $method] = explode('::', $where, 2);
    if (!class_exists($cls)) $bad[] = "$id: нет класса $cls";
    elseif (!method_exists($cls, $method)) $bad[] = "$id: нет метода $where";
  } else {
    $found = $m->rows('SELECT name FROM sqlite_master WHERE type = ? AND name = ?', ['table', $where]);
    if ($found === []) $bad[] = "$id: нет таблицы $where";
  }
  $check = (string)$r['check_is'];
  if ($check === '' || !is_file('Rita/tests/' . $check)) $bad[] = "$id: нет проверки $check";
}
foreach ($groups as $g => $list) if (count($list) < 3) $bad[] = "группа $g: меньше трёх правил";
if (count($groups) < 6) $bad[] = 'групп меньше шести';
if (count($ids) < 30) $bad[] = 'правил меньше тридцати';
echo json_encode(['bad' => $bad, 'groups' => array_map('count', $groups), 'ids' => array_keys($ids)], JSON_UNESCAPED_UNICODE);
`;

test('свод правил движка полон: место, проверка, документ', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const r = spawnSync('php', ['-d', 'memory_limit=1G', '-r', code], {
    encoding: 'utf8', cwd: process.cwd(), env: { ...process.env, RITA_AUTOSYNC: 'off' },
  });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  const out = JSON.parse(r.stdout.slice(r.stdout.indexOf('{')));
  assert.deepEqual(out.bad, [], 'нарушения свода правил');

  const doc = readFileSync('Rita/docs/87-ENGINE-RULES.md', 'utf8');
  const missing = out.ids.filter((id) => !doc.includes('| ' + id + ' |'));
  assert.deepEqual(missing, [], 'правила без строки в документе 87');
  assert.ok(out.ids.length >= 30, 'правил не меньше тридцати: ' + out.ids.length);
  for (const [group, n] of Object.entries(out.groups)) assert.ok(n >= 3, `в группе ${group} меньше трёх правил`);
  assert.equal(Object.keys(out.groups).length, 6, 'шесть групп: ' + Object.keys(out.groups).join(', '));
});
