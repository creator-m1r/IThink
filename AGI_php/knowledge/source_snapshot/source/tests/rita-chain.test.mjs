// Цепочка «опыт → веса → алгоритм из блоков → правила → сверка с правилами людей» (RitaRuleChain, Rita/docs/54-WEIGHTS-TO-RULES.md,
// D-280r). Своя малая картина мира: у всех инструментов рода «инструмент» есть ручка (правило людей «вид имеет части рода»
// подтверждается), умения рода у видов не повторяются (правило «вид умеет то же, что род» противоречит данным).
// Запуск: node --test Rita/tests/rita-chain.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('цепочка: ландшафт весов, алгоритм из блоков без большой потери, правила, сверка с правилами людей; строгий и исследовательский режимы', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 600000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-chain-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $m->exec("DELETE FROM rita_relation WHERE rel IN ('has_part', 'can')");
      $c = fn($id, $head) => $m->exec("REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev) VALUES (?, 'object', ?, '', '', 'm', 'kb', 'test', 'kb')", [$id, $head]);
      $r = fn($s, $rel, $o) => $m->exec("REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES (?, ?, ?, NULL, 1, 'kb', 'test', 'kb')", [$s, $rel, $o]);
      $c('obj:tgen', 'тестинструмент');
      $r('obj:tgen', 'is_a', 'obj:thing');
      foreach (['act:tcut', 'act:tpress', 'act:thold'] as $q) { $c($q, 'тест' . substr($q, 5)); $r('obj:tgen', 'can', $q); }
      // Частей у рода несколько: часть строк уходит в отложенную половину мерила, учебной должно хватить.
      $parts = ['obj:thandle', 'obj:tblade', 'obj:tring', 'obj:tcap'];
      foreach ($parts as $q) { $c($q, 'тест' . substr($q, 5)); $r('obj:tgen', 'has_part', $q); }
      for ($i = 0; $i < 60; $i++) {
        $c("obj:tk{$i}", "тествид{$i}"); $c("obj:tp{$i}", "тестчасть{$i}"); $c("act:ta{$i}", "тестумение{$i}");
        $r("obj:tk{$i}", 'is_a', 'obj:tgen');
        foreach ($parts as $q) $r("obj:tk{$i}", 'has_part', $q);   // части рода — у каждого вида
        $r("obj:tk{$i}", 'has_part', "obj:tp{$i}");
        $r("obj:tk{$i}", 'can', "act:ta{$i}");                  // умение — своё, не родовое
      }
      $w = new RitaWorld($m, new RitaTrace());
      $p = new RitaPredict($m, $w, new RitaVector($m, $w)); $p->load(['has_part', 'can']);
      $ch = new RitaRuleChain($m, $p); $ch->set('limit', '200');
      $rep = $ch->run(['has_part', 'can']);
      $strict = $rep['rels']['has_part']['variants'];
      $ch->set('mode:mode', 'research'); $ch->set('mode:deviation', '0.5');
      $research = $ch->explore('has_part', $ch->landscape('has_part'));
      // Три части мерила (L-48): строка с остатком 2 скрыта только при включённой проверочной части.
      $row = null; foreach ($m->rows("SELECT subj, rel, obj FROM rita_relation WHERE source = 'test'") as $x) if (crc32("{$x['subj']}|{$x['rel']}|{$x['obj']}") % 5 === 2) { $row = $x; break; }
      $pv = new RitaPredict($m, $w, new RitaVector($m, $w)); $plain = $pv->isHoldout($row); $pv->setValid(true); $withValid = $pv->isHoldout($row);
      echo json_encode(['valid' => [$plain, $withValid, count($pv->tasks(['has_part'], 1000, 'valid')) > 0], 'strict' => $strict, 'research' => count($research), 'rep' => $rep, 'points' => (int)$m->value('SELECT COUNT(*) FROM rita_weight_point WHERE run = ?', [$ch->runId()]),
        'algos' => (int)$m->value('SELECT COUNT(*) FROM rita_chain_algo WHERE run = ?', [$ch->runId()]),
        'block' => RitaRuleChain::runList([['first', 'genus', 0.5], ['ask']], ['genus' => ['obj:a' => 0.9, 'obj:b' => 0.3]], [])], JSON_UNESCAPED_UNICODE);`;
    const o = JSON.parse(execFileSync('php', ['-d', 'memory_limit=3G', '-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8', maxBuffer: 1 << 26 }));
    assert.deepEqual(o.block, ['obj:a'], 'блок first отсекает по уверенности');
    assert.deepEqual(o.valid, [false, true, true], 'проверочная часть: скрыта из графа только при включении, задачи есть');
    assert.deepEqual(o.strict, [], 'строгий режим (по умолчанию): отклонений весов нет');
    assert.ok(o.research > 0, 'исследовательский режим: варианты весов и алгоритмов поблизости');
    assert.ok(o.points >= 2, 'ландшафт: точки весов сохранены');
    assert.ok(o.algos >= 2, 'алгоритм и соседи сохранены');
    const hp = o.rep.rels.has_part;
    assert.ok(hp.algorithm.length >= 2 && hp.algorithm.at(-1)[0] === 'ask', 'алгоритм — ветви из блоков, в конце «спросить»');
    assert.ok(hp.loss <= 0.02, `потеря против весов не больше 2 пунктов: ${hp.loss}`);
    const m = o.rep.match;
    assert.equal(m['has_part<=is_a.fwd+has_part'][0], 'совпало', 'вид имеет части рода — Рита переоткрыла правило людей');
    assert.equal(m['can<=is_a.fwd+can'][0], 'противоречит', 'умения рода у видов не повторяются — противоречие в базу сомнений');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
