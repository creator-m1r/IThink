// Перекрёстные связи (RitaCross, Rita/docs/50-CROSS-LINKS.md, D-271r): группы смыслов считает код Риты по рамкам и
// правилам — семья одного слова в разных слоях, аналогия разных слов, омонимы; коды членов; вердикт проверки снимает
// члена; проверка рамок ловит нарушения договора. Понятия и рамки — свои, на своей SQLite.
// Запуск: node --test Rita/tests/rita-cross-links.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('перекрёстные связи: семья «эрозии», аналогия, смыслы слова, коды, вердикт, проверка рамок', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 600000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-cross-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $c = fn($id, $head, $mods, $dom) => [$m->exec("REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev) VALUES (?, 'object', ?, ?, '', 'f', 'kb', 'test', 'kb')", [$id, $head, $mods]),
        $m->exec('REPLACE INTO rita_domain_member (domain, concept, source) VALUES (?, ?, ?)', [$dom, $id, 'test'])];
      $c('obj:t_eros_geo', 'эрозия', '', 'dom:science.geography');
      $c('obj:t_eros_metal', 'эрозия', '', 'dom:technology.materials');
      $c('obj:t_edm', 'обработка', 'электроэрозионный', 'dom:technology.machines');
      $c('obj:t_key_lock', 'ключ', '', 'dom:technology.machines');
      $c('obj:t_key_spring', 'ключ', '', 'dom:science.geography');
      $m->exec('DELETE FROM rita_cross_frame'); $m->exec('DELETE FROM rita_cross_verdict');   // только свои рамки: группы считаются заново
      $f = fn($id, $role, $v) => $m->exec('REPLACE INTO rita_cross_frame (concept, role, value, source) VALUES (?, ?, ?, ?)', [$id, $role, $v, 'world:cross/test']);
      $f('obj:t_eros_geo', 'change', 'chg:remove'); $f('obj:t_eros_geo', 'object', 'obj:rock'); $f('obj:t_eros_geo', 'agent', 'obj:water');
      $f('obj:t_eros_metal', 'change', 'chg:remove'); $f('obj:t_eros_metal', 'object', 'obj:metal'); $f('obj:t_eros_metal', 'agent', 'obj:electric_current');
      $f('obj:t_edm', 'change', 'chg:remove'); $f('obj:t_edm', 'object', 'obj:metal'); $f('obj:t_edm', 'agent', 'obj:electric_current');
      $f('obj:t_key_lock', 'change', 'chg:control'); $f('obj:t_key_lock', 'object', 'obj:device');
      $f('obj:t_key_spring', 'change', 'chg:flow'); $f('obj:t_key_spring', 'object', 'obj:water');
      $x = new RitaCross($m, new RitaWorld($m, new RitaTrace()));
      $out = ['build' => $x->build(), 'groups' => $m->rows('SELECT id, kind, core, size, layers FROM rita_cross_group ORDER BY id'),
        'codes' => array_column($m->rows('SELECT concept, code FROM rita_cross_member ORDER BY grp, concept'), 'code'), 'of' => $x->of('obj:t_eros_geo')];
      // Вердикт проверки: металл в семье «эрозии» отвергнут — член снят, правило проверено.
      $m->exec("INSERT INTO rita_cross_verdict (grp, concept, verdict, why, source) VALUES ('family:эрозия:chg:destroy/obj:substance', 'obj:t_eros_metal', 'wrong', 'проверка', 'test')");
      $out['after'] = $x->build(); $out['of_after'] = $x->of('obj:t_eros_geo');
      // Нарушение договора: вид изменения в роли объекта, неизвестное значение.
      $f('obj:t_edm', 'object', 'chg:heat'); $f('obj:t_key_lock', 'result', 'obj:no_such_thing');
      $out['check'] = $x->check();
      echo json_encode($out, JSON_UNESCAPED_UNICODE);`;
    const out = JSON.parse(execFileSync('php', ['-d', 'memory_limit=2G', '-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8', maxBuffer: 1 << 26 }));
    const ids = out.groups.map((g) => g.id);
    // Семья: одно слово, тот же корень изменения (разрушение) над тем же грубым классом (вещество), два слоя.
    assert.ok(ids.includes('family:эрозия:chg:destroy/obj:substance'), ids.join(' '));
    assert.equal(out.groups.find((g) => g.id === 'family:эрозия:chg:destroy/obj:substance').core, 'разрушение: вещество');
    // Аналогия: разные слова, тот же унос вещества с металла током, разные слои техники.
    assert.ok(ids.includes('analogy:chg:remove/obj:metal/obj:electric_current'), ids.join(' '));
    // Смыслы без общего ядра: «ключ» — замок и родник.
    assert.ok(ids.includes('senses:ключ'), ids.join(' '));
    assert.ok(!ids.some((i) => i.startsWith('senses:эрозия')), 'слово с семьёй — не омоним');
    // Коды: группа#слой:класс причины.
    assert.ok(out.codes.includes('family:эрозия:chg:destroy/obj:substance#science.geography:obj:water'), out.codes.join('\n'));
    assert.deepEqual(out.of.find((g) => g.kind === 'family').members.map((x) => x.concept), ['obj:t_eros_metal']);
    // Вердикт снял члена: у семьи не осталось соседей, правило проверено.
    assert.equal(out.of_after.filter((g) => g.kind === 'family').length, 0);
    assert.equal(out.after.rules.family.rejected, 1);
    assert.equal(out.after.rules.family.suspect, true, 'отвергнуто всё проверенное — правило подозрительно');
    // Проверка рамок.
    assert.ok(out.check.some((e) => e.startsWith('вид изменения — только в роли change')), out.check.join('\n'));
    assert.ok(out.check.some((e) => e.startsWith('нет понятия-значения')), out.check.join('\n'));
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
