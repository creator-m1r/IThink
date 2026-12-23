// Вес-доказательство (RitaEvidence, Rita/docs/51-ENTITY-MODEL.md, этапы 1–3 и 7, D-273r): события «подтверждено /
// опровергнуто» у строк памяти, своё не подтверждает себя, вес Лапласа и статус, ответ по весу (отвергнутая связь не
// используется мышлением, сомнительная — гипотеза), вина по следу долями, доверие к источнику по опыту.
// Запуск: node --test Rita/tests/rita-evidence.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('вес-доказательство: свои и чужие источники, статусы, ответ по весу, вина по следу, доверие', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 600000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-evidence-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      foreach (['obj:t_a' => 'тестовик', 'obj:t_b' => 'тестина', 'obj:t_c' => 'тестуля'] as $id => $h)
        $m->exec("REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev) VALUES (?, 'object', ?, '', '', 'm', 'kb', 'world:testlane/10', 'kb')", [$id, $h]);
      $m->exec("REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES ('obj:t_a', 'used_for', 'obj:t_b', NULL, 1, 'kb', 'world:testlane/10', 'kb')");
      $m->exec("REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES ('obj:t_a', 'used_for', 'obj:t_c', NULL, 2, 'kb', 'world:testlane/10', 'kb')");
      $ab = 'rita_relation:obj:t_a|used_for|obj:t_b'; $ac = 'rita_relation:obj:t_a|used_for|obj:t_c';
      $e = new RitaEvidence($m); $o = [];
      $o['own'] = $e->record($ab, 1, 'probe:world:testlane', 'probe', 'q1');           // своё — не засчитано
      $o['other1'] = $e->record($ab, 1, 'probe:world:other', 'probe', 'q1');
      $o['repeat'] = $e->record($ab, 1, 'probe:world:other', 'probe', 'q1');           // то же событие второй раз — нет
      $e->record($ab, 1, 'probe:world:other', 'probe', 'q2');
      $e->record($ab, 1, 'verdict:world:cross/xnat/check', 'verdict', 'g1');
      $o['ab'] = $e->weight($ab);
      $o['own_refute'] = $e->record($ac, -1, 'probe:world:testlane', 'probe', 'q3');   // ошибку видно и своим
      $o['ac1'] = $e->weight($ac)['status'];
      foreach (['q4', 'q5', 'q6', 'q7'] as $q) $e->record($ac, -1, 'probe:world:other', 'probe', $q);
      $o['ac'] = $e->weight($ac);
      $w = new RitaWorld($m, new RitaTrace());
      $o['used_for'] = array_column($w->relations('obj:t_a', 'used_for'), 'obj');
      // Вина по следу: две ячейки знания, служебная (rita_wm) не в счёт; доля 1/2.
      $e2 = new RitaEvidence($m);
      $o['blame'] = $e2->blame([['reads' => ['rita_concept:obj:t_b', 'rita_wm:x', 'rita_concept:obj:t_c']]], false, 'eval', 'eval', 'case1');
      $o['blame_share'] = $e2->explain('rita_concept:obj:t_b')['events'][0]['share'];
      // Доверие: источник, который спорит с итогом, теряет вес голоса.
      $e2->record($ab, -1, 'human:liar', 'human', 'h1'); $e2->record($ac, 1, 'human:liar', 'human', 'h2');
      $o['trust'] = $e2->learnTrust();
      echo json_encode($o, JSON_UNESCAPED_UNICODE);`;
    const o = JSON.parse(execFileSync('php', ['-d', 'memory_limit=2G', '-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8', maxBuffer: 1 << 26 }));
    assert.equal(o.own, false, 'своё подтверждение не засчитано');
    assert.equal(o.other1, true);
    assert.equal(o.repeat, false, 'одно событие — один раз');
    assert.equal(o.ab.status, 'confirmed', JSON.stringify(o.ab));
    assert.equal(o.ab.sources, 2);
    assert.equal(o.own_refute, true, 'опровержение своим засчитано');
    assert.equal(o.ac1, 'doubtful');
    assert.equal(o.ac.status, 'rejected', JSON.stringify(o.ac));
    assert.deepEqual(o.used_for, ['obj:t_b'], 'отвергнутая связь не используется мышлением');
    assert.equal(o.blame, 2, 'служебная ячейка не в счёт');
    assert.equal(o.blame_share, 0.5);
    assert.ok(o.trust['human:liar'] < 0.5, JSON.stringify(o.trust));
    assert.ok((o.trust['probe:world:other'] ?? 1) > 0.5, JSON.stringify(o.trust));
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
