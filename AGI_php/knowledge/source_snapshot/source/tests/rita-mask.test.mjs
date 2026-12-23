// Предобучение «предскажи скрытую роль» (RitaMask, Rita/docs/51-ENTITY-MODEL.md, этапы 10–11, D-273r): Рита
// восстанавливает скрытое значение связи по родам и похожим понятиям (без оси скрытой связи); мера на отложенных строках;
// шаг обучения весов осей принимается только при росте меры на отложенных. На полной памяти Rita/kb.
// Запуск: node --test Rita/tests/rita-mask.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('скрытая роль: догадки по родам и похожим, мера на отложенных, шаг весов не переобучается', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 900000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-mask-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $w = new RitaWorld($m, new RitaTrace()); $v = new RitaVector($m, $w);
      $mask = new RitaMask($m, $w, $v, new RitaEvidence($m));
      $guess = array_column(array_slice($mask->predict('obj:persian_cat', 'has_part'), 0, 5), 'value');
      $run = $mask->run(150, true);
      $ev = (int)$m->value("SELECT COUNT(*) FROM rita_evidence_event WHERE source = 'mask'");
      $hyp = $mask->hypothesize('has_part', 5);
      $leak = (int)$m->value("SELECT COUNT(*) FROM rita_mask_hypothesis h JOIN rita_relation r ON r.subj = h.subj AND r.rel = h.rel AND r.obj = h.obj");
      $step = (new RitaLearnStep($m, new RitaCross($m, $w)))->stepWeights(new RitaMask($m, $w, $v, null), $v, 150);
      echo json_encode(['guess' => $guess, 'run' => array_diff_key($run, ['sample' => 1]), 'ev' => $ev, 'step' => $step, 'hyp' => $hyp, 'leak' => $leak], JSON_UNESCAPED_UNICODE);`;
    const o = JSON.parse(execFileSync('php', ['-d', 'memory_limit=2G', '-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8', maxBuffer: 1 << 26 }));
    assert.ok(o.guess.includes('obj:paw') || o.guess.includes('obj:fur'), 'у персидской кошки — лапы или шерсть: ' + o.guess.join(', '));
    assert.equal(o.run.tasks, 150);
    assert.ok(o.run.hit3 > 0.2 && o.run.hit3 <= 1, 'мера осмысленна: ' + o.run.hit3);
    assert.ok(o.ev > 0, 'попадания и промахи записаны доказательствами');
    assert.ok(o.hyp > 0 && o.hyp <= 5, 'гипотезы по аналогии созданы: ' + o.hyp);
    assert.equal(o.leak, 0, 'гипотеза не становится связью картины мира без проверки');
    assert.ok(['proposed', 'no_gain'].includes(o.step.status), JSON.stringify(o.step));
    if (o.step.status === 'proposed') assert.ok(o.step.after.holdout.hit3 >= o.step.before.holdout.hit3, 'принятый шаг не ухудшает отложенную меру');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
