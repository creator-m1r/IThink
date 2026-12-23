// Трансформер на сущностях, Т1–Т2 (Rita/docs/57-ENTITY-TRANSFORMER.md, D-286r): токены — пары «связь — сосед» по головам
// (род, строение, назначение…), ключи и веса голов — данные rita_attn; выключенная голова не даёт догадок, ключ меняет
// внимание. Своя малая картина мира: значение вида известно и через род, и через деталь.
// Запуск: node --test Rita/tests/rita-attend.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('внимание по головам: голова рода и голова строения, вес головы и ключ — данные', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 600000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-attend-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $c = fn($id) => $m->exec("REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev) VALUES (?, 'object', ?, '', '', 'm', 'kb', 'test', 'kb')", [$id, 'т' . substr($id, 4)]);
      $r = fn($s, $rel, $o) => $m->exec("REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES (?, ?, ?, NULL, 1, 'kb', 'test', 'kb')", [$s, $rel, $o]);
      foreach (['obj:tg', 'obj:tx', 'obj:tpart', 'act:tgen_use', 'act:tpart_use'] as $id) $c($id);
      $r('obj:tg', 'is_a', 'obj:thing'); $r('obj:tx', 'is_a', 'obj:tg'); $r('obj:tx', 'has_part', 'obj:tpart'); $r('obj:tpart', 'is_a', 'obj:thing');
      $r('obj:tg', 'used_for', 'act:tgen_use'); $r('obj:tpart', 'used_for', 'act:tpart_use');
      $w = new RitaWorld($m, new RitaTrace());
      $p = new RitaPredict($m, $w, new RitaVector($m, $w)); $p->load(['used_for']);
      $p->setAttn('used_for', 'key', 'is_a.fwd', 1.0); $p->setAttn('used_for', 'key', 'has_part.fwd', 1.0);
      $tok = $p->attendTokens('obj:tx', 'used_for');
      $both = array_keys($p->attendScore($tok, 'used_for'));
      $p->setAttn('used_for', 'head', 'genus', 0.0);
      $noGenus = array_keys($p->attendScore($tok, 'used_for'));
      echo json_encode(['heads' => array_values(array_unique(array_column($tok, 4))), 'both' => $both, 'noGenus' => $noGenus], JSON_UNESCAPED_UNICODE);`;
    const o = JSON.parse(execFileSync('php', ['-d', 'memory_limit=2G', '-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8', maxBuffer: 1 << 26 }));
    assert.deepEqual(o.heads.sort(), ['genus', 'structure'], 'токены разошлись по головам рода и строения');
    assert.ok(o.both.includes('act:tgen_use') && o.both.includes('act:tpart_use'), 'обе головы дают догадки');
    assert.deepEqual(o.noGenus, ['act:tpart_use'], 'голова рода с весом 0 — догадок от рода нет');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
