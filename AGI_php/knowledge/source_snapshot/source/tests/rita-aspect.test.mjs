// Стороны явления (RitaAspect, Rita/docs/53-ASPECTS.md, D-275r): сущность и среды — слой поверх дерева родов.
// Электричество остаётся природным явлением (физика, бывает в природе, технике, организме); короткое замыкание — только
// в технике, поэтому в ответе «что такое» — физическое явление; сторона от источника сильнее правила по области.
// Запуск: node --test Rita/tests/rita-aspect.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('стороны явления и намерение в контексте: род в ответе по сущности, природное остаётся природным, источник сильнее правила; «в экологии лес считают»', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 600000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-aspect-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $w = new RitaWorld($m, new RitaTrace()); $a = new RitaAspect($m, $w); $t = new RitaThink($m);
      $say = fn($q) => explode('.', $t->think('s' . crc32($q), $q)['reply'])[0];
      echo json_encode([
        'electricity' => array_keys($a->of('obj:electricity')),
        'short' => $a->of('obj:short_circuit'),
        'diffusion' => $a->essence('obj:diffusion'),
        'say' => array_map($say, ['Что такое короткое замыкание?', 'Что такое электричество?', 'Что такое коррозия?', 'Что такое дорожная пробка?', 'Что такое молния?', 'Что такое математическое ожидание?', 'Что такое сила тока?', 'Что такое явление?']),
        'intent' => [$t->think('si1', 'Что делают с лесом?')['reply'], $t->think('si2', 'Для чего нужен лес?')['reply'], $t->think('si3', 'Что делают с орфографической ошибкой?')['reply']],
        'intentErr' => (new RitaIntent($m))->check($w),
        'report' => array_diff_key($a->report(), ['without' => 1]),
      ], JSON_UNESCAPED_UNICODE);`;
    const o = JSON.parse(execFileSync('php', ['-d', 'memory_limit=2G', '-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8', maxBuffer: 1 << 26 }));
    for (const x of ['asp:physical', 'env:nature', 'env:technology', 'env:organism']) assert.ok(o.electricity.includes(x), `электричество: ${x}`);
    assert.ok(o.short['env:technology'] && !o.short['env:nature'], 'короткое замыкание — в технике, не в природе');
    assert.ok(o.short['asp:physical']?.length, 'сущность физическая — от источника (Luna an3) или следствием из среды «техника» (правило 28)');
    assert.equal(o.diffusion, 'asp:physical');
    assert.deepEqual(o.say, [
      'Короткое замыкание — это физическое явление', 'Электричество — это природное явление', 'Коррозия — это химическое явление',
      'Дорожная пробка — это общественное явление', 'Молния — это природное явление', 'Математическое ожидание — это величина',
      'Сила тока — это физическая величина', 'Явление — это понятие']);
    assert.match(o.intent[0], /^В экологии лес считают\./, 'намерение в контексте');
    assert.doesNotMatch(o.intent[1], /считать/, 'назначение леса — не намерение в контексте');
    assert.match(o.intent[2], /^В учёбе орфографическую ошибку проверяют\./);
    assert.deepEqual(o.intentErr, []);
    assert.ok(o.report.phenomena > 150 && o.report.shown > 20, JSON.stringify(o.report));
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
