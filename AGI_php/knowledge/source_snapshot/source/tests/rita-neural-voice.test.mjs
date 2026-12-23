// Свободная речь при однозначном решении (D-306r, D-307r): ядро решило, что сказать; своя речь Риты (правила
// voice.rule, без внешней модели) предлагает живую формулировку; ядро принимает только ту, где те же понятия, все
// утверждения, те же числа и оговорка при слабом основании. Не прошла — своя прежняя фраза; слой выключен — ответ прежний.
// Запуск: node --test Rita/tests/rita-neural-voice.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const Q = 'Сколько ножек у стола?';

// rules — строки voice.rule сверх своих (образец, замена, вес): испытание проверки ядром.
const reply = (dir, neural, rules = []) => {
  const tag = `${neural}-${rules.length}`;
  const db = path.join(dir, `b-${tag}.sqlite`);
  const mem = path.join(dir, `m-${tag}`); mkdirSync(mem, { recursive: true });
  return execFileSync('php', ['-r', `require 'Rita/brain/core/think/RitaThink.php'; $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
    foreach (json_decode($argv[4], true) as $i => $r) $m->exec("REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES ('voice.rule', 1, ?, ?, ?, NULL)", [100 + $i, 'test' . $i, json_encode($r, JSON_UNESCAPED_UNICODE)]);
    echo (new RitaThink($m))->think('v', $argv[3])['reply'];`, db, mem, Q, JSON.stringify(rules)],
    { encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_NEURAL: neural } });
};

test('свободная речь: своя живая формулировка — только под проверкой ядра', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-voice-'));
  try {
    const own = reply(dir, 'off');
    assert.match(own, /^Обычно у стола 4 ножки\./, 'слой выключен — прежняя фраза Риты');
    const live = reply(dir, 'on');
    assert.match(live, /^Как правило, у стола 4 ножки\./, 'своя речь: оговорка другими словами');
    assert.match(live, /\. А главное в столе/, 'и связка перед главным — оба правила вместе');
    const bad = reply(dir, 'on', [{ from: 'столом', to: 'деревом', w: 0.99 }, { from: '4 ножки', to: '5 ножек', w: 0.98 }]);
    assert.doesNotMatch(bad, /деревом|5 ножек/, 'правило с лишним понятием и правило с другим числом отвергнуты ядром');
    assert.match(bad, /^Как правило, у стола 4 ножки\./, 'принята проверенная своя формулировка');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('своя речь учится: правило, которое ядро отвергает, теряет вес и замолкает (D-310r)', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-voice-learn-'));
  try {
    const mem = path.join(dir, 'm'); mkdirSync(mem, { recursive: true });
    const out = JSON.parse(execFileSync('php', ['-r', `require 'Rita/brain/core/think/RitaThink.php'; $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $m->exec("REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES ('voice.rule', 1, 100, 'bad', ?, NULL)", [json_encode(['from' => 'столом', 'to' => 'деревом', 'w' => 0.99], JSON_UNESCAPED_UNICODE)]);
      $m->exec("UPDATE rita_order SET dir = '1' WHERE tbl = 'voice.learn' AND key_name = 'prior'");
      $t = new RitaThink($m); $r = [];
      for ($i = 0; $i < 8; $i++) $r[] = $t->think('v' . $i, $argv[3])['reply'];
      $trust = [];
      foreach ($m->rows("SELECT source, proposed, accepted, rejected FROM rita_neural_trust WHERE purpose = 'phrase'") as $x) $trust[$x['source']] = $x;
      echo json_encode(['replies' => $r, 'trust' => $trust], JSON_UNESCAPED_UNICODE);`, path.join(dir, 'b.sqlite'), mem, Q],
      { encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_NEURAL: 'on' } }));
    for (const r of out.replies) assert.doesNotMatch(r, /деревом/, 'испорченная формулировка не звучит ни разу');
    const bad = out.trust['voice#bad'];
    assert.ok(bad && bad.rejected >= 1 && bad.accepted === 0, `плохое правило получило отказы: ${JSON.stringify(bad)}`);
    assert.ok(bad.proposed < 8, `после отказов правило замолчало: ${JSON.stringify(bad)}`);
    assert.ok((out.trust['voice#hedge_rule']?.accepted ?? 0) >= 1, `хорошее правило принято и копит опыт: ${JSON.stringify(out.trust)}`);
    assert.match(out.replies.at(-1), /^Как правило, у стола 4 ножки\./, 'живая формулировка остаётся');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
