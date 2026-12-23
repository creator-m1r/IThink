// Шаг исправления (RitaLearnStep, Rita/docs/51-ENTITY-MODEL.md, этапы 8–9, D-273r): Рита сама находит правку правила
// перекрёстных связей по вердиктам проверяющего — выбор по учебным парам, решение по отложенным, предложение руководителю,
// применение — правило меняется в RitaCross::rules. Свои понятия, рамки и вердикты на своей SQLite.
// Запуск: node --test Rita/tests/rita-learn-step.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('шаг исправления: правило семьи сужается по вердиктам, правка проверена на отложенных парах и применена', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 600000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-learn-step-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $m->exec('DELETE FROM rita_cross_frame'); $m->exec('DELETE FROM rita_cross_verdict');
      $mk = function ($id, $head, $dom) use ($m) {
        $m->exec("REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev) VALUES (?, 'object', ?, '', '', 'm', 'kb', 'test', 'kb')", [$id, $head]);
        $m->exec('REPLACE INTO rita_domain_member (domain, concept, source) VALUES (?, ?, ?)', [$dom, $id, 'test']);
      };
      $fr = fn($id, $role, $v) => $m->exec('REPLACE INTO rita_cross_frame (concept, role, value, source) VALUES (?, ?, ?, ?)', [$id, $role, $v, 'world:cross/tlane/10']);
      // 12 слов, у каждого два смысла в двух слоях. Хорошие: тот же точный вид изменения (унос). Плохие: тот же корень
      // (разрушение), но разный вид (унос и разлом) — проверяющий их отверг.
      $heads = [];
      for ($i = 0; $i < 12; $i++) {
        $h = 'тестослово' . $i; $a = "obj:t{$i}_a"; $b = "obj:t{$i}_b"; $heads[] = $h;
        $mk($a, $h, 'dom:science.geology'); $mk($b, $h, 'dom:technology.materials');
        foreach ([$a, $b] as $c) $fr($c, 'object', 'obj:rock');
        $fr($a, 'change', 'chg:remove'); $fr($b, 'change', $i % 2 ? 'chg:break' : 'chg:remove');
      }
      $x = new RitaCross($m, new RitaWorld($m, new RitaTrace()));
      $x->build();
      foreach ($m->rows("SELECT grp, concept FROM rita_cross_member WHERE grp LIKE 'family:тестослово%'") as $r) {
        $i = (int)preg_replace('/\\D/', '', explode(':', $r['grp'])[1]);
        $m->exec('INSERT INTO rita_cross_verdict (grp, concept, verdict, why, source) VALUES (?, ?, ?, ?, ?)', [$r['grp'], $r['concept'], $i % 2 ? 'wrong' : 'ok', 'проверка', 'world:cross/other/check']);
      }
      $ls = new RitaLearnStep($m, $x);
      $step = $ls->step();
      $applied = $ls->apply($step['id']);
      $after = (new RitaCross($m, new RitaWorld($m, new RitaTrace())))->build(null, false);
      $fam = array_values(array_unique(array_map(fn($r) => $r['grp'], array_filter($after['list'], fn($r) => str_starts_with($r['grp'], 'family:тестослово') && ($after['kinds'][$r['grp']] ?? '') === 'family'))));
      echo json_encode(['step' => $step, 'applied' => $applied, 'families' => count($fam), 'rule' => array_values(array_filter((new RitaCross($m, new RitaWorld($m, new RitaTrace())))->rules(), fn($r) => $r['id'] === $step['target']))[0]['roles'] ?? null], JSON_UNESCAPED_UNICODE);`;
    const o = JSON.parse(execFileSync('php', ['-d', 'memory_limit=2G', '-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8', maxBuffer: 1 << 26 }));
    assert.equal(o.step.status, 'proposed', JSON.stringify(o.step));
    assert.equal(o.step.target, 'family');
    assert.match(o.step.patch.roles, /change:1/, 'правка — точный вид изменения вместо корня');
    assert.ok(o.step.after.holdout.fp < o.step.before.holdout.fp, 'ошибка на отложенной части уменьшилась');
    assert.equal(o.step.after.holdout.fn, 0, 'верные пары не потеряны');
    assert.equal(o.applied, true);
    assert.match(o.rule, /change:1/, 'применённая правка в правилах');
    assert.equal(o.families, 6, 'после правки семьи — только у шести хороших слов');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
