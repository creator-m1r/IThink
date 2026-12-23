// История догадок и законы (RitaGuess, Rita/docs/57-ENTITY-TRANSFORMER.md, Т4, D-290r): подтверждение — только законом;
// закон-ограничение запрещает значение; закон-следствие выводит, но из непроверенной посылки — лишь гипотеза; вердикт Luna
// подтверждает только с законом и источником; отклонённое остаётся в журнале.
// Запуск: node --test Rita/tests/rita-guess-laws.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('догадки: законы подтверждают и запрещают, посылка проверяется, вердикт Luna — только с законом и источником', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 600000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-guess-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $c = fn($id) => $m->exec("REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev) VALUES (?, 'object', ?, '', '', 'm', 'kb', 'test', 'kb')", [$id, 'т' . substr($id, 4)]);
      $r = fn($s, $rel, $o) => $m->exec("REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES (?, ?, ?, NULL, 1, 'kb', 'test', 'kb')", [$s, $rel, $o]);
      foreach (['obj:tcar', 'obj:twheel', 'obj:tdoor', 'obj:tbody'] as $id) { $c($id); $r($id, 'is_a', 'obj:thing'); }
      $r('obj:twheel', 'part_of', 'obj:tcar'); $r('obj:tdoor', 'part_of', 'obj:tcar');
      $w = new RitaWorld($m, new RitaTrace()); $ev = new RitaEvidence($m);
      $g = new RitaGuess($m, new RitaPredict($m, $w, new RitaVector($m, $w)), $ev);
      // Посылка «дверь — часть машины» подтверждена тремя независимыми источниками (вес ≥ 0,8), «колесо» — нет.
      foreach (['human', 'probe:x', 'eval'] as $s) $ev->record('rita_relation:obj:tdoor|part_of|obj:tcar', 1, $s, 'human', 'тест');
      $ded = $g->deduce('has_part', 100000);
      $st = fn($s, $o) => $m->value('SELECT status FROM rita_mask_hypothesis WHERE subj = ? AND rel = ? AND obj = ?', [$s, 'has_part', $o]);
      $out = ['ded' => $ded, 'door' => $st('obj:tcar', 'obj:tdoor'), 'wheel' => $st('obj:tcar', 'obj:twheel'),
        'useRange' => $g->laws('obj:tcar', 'used_for', 'obj:tbody'), 'matter' => $g->laws('obj:tcar', 'made_of', 'act:move')];
      // Вердикты Luna: подтверждение без источника не считается; с законом и источником — да; отклонение остаётся.
      // Во временной базе — только вердикты теста: вердикты картины мира (gv1 и др.) растут и меняли бы счёт (L-87).
      $m->exec('DELETE FROM rita_guess_verdict');
      $m->exec("INSERT INTO rita_guess_verdict (subj, rel, obj, verdict, law_text, source_ref, lane, source) VALUES
        ('obj:tcar', 'has_part', 'obj:twheel', 'confirm', 'колесо — часть автомобиля по устройству', 'ГОСТ Р 52051, термины', 'gvt', 'world:guesses/gvt'),
        ('obj:tbody', 'has_part', 'obj:tdoor', 'reject', 'закон не найден', '', 'gvt', 'world:guesses/gvt')");
      $out['apply'] = $g->applyVerdicts();
      $out['promoted'] = count($g->ready());
      $rel = fn($s, $o) => $m->value('SELECT status FROM rita_relation WHERE subj = ? AND rel = ? AND obj = ?', [$s, 'has_part', $o]);
      $self = new RitaSelf($m, $w);
      $out['beforeAccept'] = $rel('obj:tcar', 'obj:twheel');
      $out['acceptAuto'] = $g->accept($self, 'obj:tcar', 'has_part', 'obj:twheel', 'auto:guess', 'закон');
      $out['acceptClaude'] = $g->accept($self, 'obj:tcar', 'has_part', 'obj:twheel', 'claude', 'закон и ГОСТ');
      $out['acceptRefuted'] = $g->accept($self, 'obj:tbody', 'has_part', 'obj:tdoor', 'claude', 'нет закона');
      $out['afterAccept'] = $rel('obj:tcar', 'obj:twheel');
      $out['wheelNow'] = $st('obj:tcar', 'obj:twheel'); $out['bodyNow'] = $st('obj:tbody', 'obj:tdoor');
      $out['history'] = $g->history('obj:tcar', 'has_part', 'obj:twheel');
      echo json_encode($out, JSON_UNESCAPED_UNICODE);`;
    const o = JSON.parse(execFileSync('php', ['-d', 'memory_limit=2G', '-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8', maxBuffer: 1 << 26 }));
    assert.ok(o.ded >= 2, 'закон обратимости вывел обе связи');
    assert.equal(o.door, 'ok', 'посылка подтверждена — вывод законом подтверждён');
    assert.equal(o.wheel, 'hypothesis', 'посылка не проверена — вывод законом остаётся гипотезой');
    assert.deepEqual(o.useRange.refuted, ['law:use_range'], 'назначение — не действие: закон запрещает');
    assert.deepEqual(o.matter.refuted, ['law:matter_range'], 'материал — не действие: закон запрещает');
    assert.deepEqual(o.apply, [1, 1], 'один вердикт подтвердил законом, один отклонил');
    assert.equal(o.wheelNow, 'ok');
    assert.equal(o.bodyNow, 'wrong', 'отклонённое остаётся в журнале');
    assert.ok(o.promoted >= 2, 'к переносу готово подтверждённое законом (своим и найденным Luna)');
    assert.equal(o.beforeAccept, null, 'закон сам в картину мира не пишет (П-246)');
    assert.equal(o.acceptAuto, false, 'автоматика не переносит');
    assert.equal(o.acceptClaude, true, 'супервизор переносит');
    assert.equal(o.acceptRefuted, false, 'неподтверждённое законом не переносится и супервизором');
    assert.equal(o.afterAccept, 'confirmed');
    assert.ok(o.history.events.some((e) => e.source.startsWith('law:luna') && e.ref.includes('ГОСТ')), 'в истории — закон и источник');
    assert.match(o.history.in_world, /confirmed \(источник guess\)/);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
