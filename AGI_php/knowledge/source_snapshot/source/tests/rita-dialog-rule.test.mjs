// Правило из разговора на новом случае (П-82, E-78): «Если металл нагреть, он расширяется» → «Что будет с медью при
// нагреве?» — медь — металл по картине мира; условие шире рода — ответ сохраняет условие, не обобщая сверх сказанного.
// Запуск: node --test Rita/tests/rita-dialog-rule.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('правило из разговора применяется к виду понятия', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-rule-'));
  try {
    const code = String.raw`
require 'Rita/brain/core/think/RitaThink.php';
$m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]); $t = new RitaThink($m); $out = [];
foreach ([['Если металл нагреть, он расширяется.', 'Что будет с медью при нагреве?'], ['Если материал металл, он проводит ток.', 'Проводит ли алюминий ток?'], ['Если животное хищник, оно ест мясо.', 'Что ест волк?']] as $i => [$r, $q]) {
  $t->think("rule$i", $r, ['live_speech' => true]); $out[] = $t->think("rule$i", $q, ['live_speech' => true])['reply'];
}
echo json_encode($out, JSON_UNESCAPED_UNICODE);`;
    const out = JSON.parse(execFileSync('php', ['-d', 'memory_limit=2G', '-r', code, path.join(dir, 'b.sqlite'), path.join(dir, 'mem')], { encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off' } }));
    assert.match(out[0], /^Медь — металл; по твоему правилу, если металл нагреть, то он расширяется\.$/, 'условие с действием сохраняется');
    assert.match(out[1], /^Это алюминий — металл, а по твоему правилу: он проводит ток\.$/, 'условие — только роды, самый частный — металл');
    assert.match(out[2], /^Это волк — хищник, а по твоему правилу: он ест мясо\.$/, 'местоимение — в роде понятия вопроса (П-151)');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
