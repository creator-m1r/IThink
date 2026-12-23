// Модуль гипотез связей (RitaHypothesis, Rita/docs/68-HYPOTHESIS-MODULE.md, D-348r): своя память, общая база — только
// чтение; запись в базу невозможна (драйвер и фильтр); база после сеансов байт в байт прежняя (И-1); жёсткие проверки
// ловят заведомо неверное (И-5); отвергнутое повторно не предлагается (И-4); повтор не поднимает уверенность (П-56).
// Запуск: node --test Rita/tests/rita-hypothesis.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('модуль гипотез: только чтение, база не меняется, проверки и журнал', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 900000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-hyp-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      require_once 'Rita/brain/reasoning/RitaHypothesis.php';
      $db = $argv[1]; $m = RitaMemory::open($db); $m->deploy(null, $argv[2]);
      $m->pdo->exec('PRAGMA wal_checkpoint(TRUNCATE)');
      $hash = function () use ($m) { $x = ''; foreach ($m->rows("SELECT name FROM sqlite_master WHERE type = 'table' ORDER BY name") as $t)
        foreach ($m->pdo->query('SELECT * FROM "' . $t['name'] . '"', PDO::FETCH_NUM) as $r) $x = md5($x . json_encode($r)); return $x; };
      $before = $hash();
      $read = new RitaHypRead($m, $db);
      $out = ['mode' => $read->mode(), 'blocked' => 0];
      foreach (["DELETE FROM rita_relation", "UPDATE rita_relation SET obj = 'x'", "INSERT INTO rita_relation (subj) VALUES ('x')", "SELECT 1; DELETE FROM rita_relation"] as $q)
        { try { $read->rows($q); } catch (Throwable) { $out['blocked']++; } }
      // Драйвер: даже мимо фильтра соединение модуля не пишет.
      $rp = (new ReflectionClass($read))->getProperty('pdo');
      try { $rp->getValue($read)->exec("DELETE FROM rita_relation"); $out['driver'] = 'wrote'; } catch (Throwable) { $out['driver'] = 'readonly'; }
      $h = new RitaHypothesis($read, ':memory:', ['hops' => 2]);
      $rows = $m->rows("SELECT subj, rel, obj FROM rita_relation WHERE rel IN ('has_part', 'used_for') AND subj LIKE 'obj:%' ORDER BY subj LIMIT 40");
      $out['sessions'] = 0; $out['proposed'] = 0;
      foreach ($rows as $r) {
        $sid = $h->open('t', [$r['subj']], [[$r['subj'], $r['rel']]]);
        foreach (array_slice(array_filter($h->propose($sid, $r['subj'], $r['rel'], 5), fn($x) => $x['passed']), 0, 2) as $x) { $h->journal($sid, $r['subj'], $r['rel'], $x); $out['proposed']++; }
        $h->close($sid); $out['sessions']++;
      }
      // И-5: вид — часть рода, значение не того вида, обратная часть.
      $sid = $h->open('checks', ['obj:cat'], []);
      $g = $m->value("SELECT obj FROM rita_relation WHERE subj = 'obj:cat' AND rel = 'is_a'");
      $part = $m->row("SELECT subj, obj FROM rita_relation WHERE rel = 'has_part' AND status = 'kb' LIMIT 1");
      $out['kind_part'] = $h->check($sid, 'obj:cat', 'has_part', (string)$g, 'activation', 0.5)[0];
      $out['range'] = $h->check($sid, 'obj:cat', 'has_part', 'act:run', 'activation', 0.5)[0];
      $out['inverse'] = $h->check($sid, $part['obj'], 'has_part', $part['subj'], 'activation', 0.5)[0];
      // И-4: отвергнутое записано — повторно не проходит; П-56: повтор принятого — duplicate, уверенность прежняя.
      $rej = ['value' => 'act:run', 'score' => 0.9, 'state' => 'REJECTED', 'category' => 'rejected-rule', 'gen' => 'activation', 'checks' => []];
      $h->journal($sid, 'obj:cat', 'used_for', $rej);
      $out['again'] = $h->check($sid, 'obj:cat', 'used_for', 'act:run', 'activation', 0.5)[0];
      $acc = ['value' => 'act:sleep', 'score' => 0.4, 'state' => 'HYPOTHESIS', 'category' => 'accepted', 'gen' => 'activation', 'checks' => []];
      $h->journal($sid, 'obj:cat', 'can', $acc); $h->journal($sid, 'obj:cat', 'can', $acc);
      $out['dup'] = $h->own()->query("SELECT GROUP_CONCAT(category || ':' || confidence) FROM rh_journal WHERE obj = 'act:sleep'")->fetchColumn();
      $h->close($sid);
      // И-6: цепочка величин линии хлеба через вложенный узел; выбор исполнения действует через условие строки.
      $qg = $h->quantityGraph('line_bread');
      $out['chain'] = count($h->quantityChain($qg, 'mix_time', 'line_capacity') ?? []);
      $out['condEdge'] = isset($h->quantityGraph('mixer_paddle')['edges']['material']['power_number']);
      $out['tempLeft'] = (int)$h->own()->query('SELECT COUNT(*) FROM rh_edge')->fetchColumn();
      $out['same'] = $hash() === $before;
      echo json_encode($out);`;
    const o = JSON.parse(execFileSync('php', ['-d', 'memory_limit=3G', '-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8', maxBuffer: 1 << 26, env: { ...process.env, RITA_AUTOSYNC: 'off' } }));
    assert.equal(o.mode, 'driver_readonly+filter');
    assert.equal(o.blocked, 4, 'фильтр пропускает только чтение');
    assert.equal(o.driver, 'readonly', 'соединение модуля не пишет на уровне драйвера');
    assert.ok(o.sessions === 40 && o.proposed > 0, JSON.stringify(o));
    assert.equal(o.kind_part, 'REJECTED');
    assert.equal(o.range, 'REJECTED');
    assert.equal(o.inverse, 'REJECTED');
    assert.equal(o.again, 'REJECTED', 'отвергнутое повторно не предлагается');
    assert.equal(o.dup, 'accepted:0.4,duplicate:0.4', 'повтор не поднимает уверенность');
    assert.ok(o.chain >= 3 && o.chain <= 7, 'цепочка «время замеса → производительность линии»: ' + o.chain);
    assert.equal(o.condEdge, true, 'выбор материала связан с величиной через условие');
    assert.equal(o.tempLeft, 0, 'временная память сеанса очищена');
    assert.equal(o.same, true, 'база после сеансов прежняя');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
