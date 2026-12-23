// «Что нужно X?» (П-156, П-157, E-82): форма с дательным среди падежей при «нужно» — дательный («авиации», несклоняемое
// «городскому такси»); вывод через умения деятеля — только с названным родом («какие инструменты нужны строителю»).
// Запуск: node --test Rita/tests/rita-needs-ask.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('что нужно X: дательный по слову «нужно», вывод через умения — только с родом', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-needs-'));
  try {
    const code = String.raw`
require 'Rita/brain/core/think/RitaThink.php';
$m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]); $t = new RitaThink($m); $out = [];
foreach (['Что нужно авиации?', 'Что нужно городскому такси?', 'Что нужно человеку?', 'Какие инструменты нужны строителю?'] as $i => $q) $out[] = $t->think("need$i", $q)['reply'];
echo json_encode($out, JSON_UNESCAPED_UNICODE);`;
    const out = JSON.parse(execFileSync('php', ['-d', 'memory_limit=2G', '-r', code, path.join(dir, 'b.sqlite'), path.join(dir, 'mem')], { encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off' } }));
    assert.match(out[0], /^Авиации нужно топливо\./, 'форма «авиации» — дательный при «нужно»');
    assert.match(out[1], /^Городскому такси нужна дорога\./, 'несклоняемое «такси» — дательный');
    assert.doesNotMatch(out[2], /статистика|смартфон/, 'без рода — не всё, что служит умениям человека');
    assert.match(out[3], /^Строителю нужны /, 'с родом «инструменты» — вывод через умения');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
