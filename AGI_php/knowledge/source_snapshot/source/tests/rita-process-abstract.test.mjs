// Процессы в картине мира и плеер воображения (Rita/docs/60-PROCESS-ABSTRACTION.md, D-295r): род процесса и схемы
// абстракции, общая схема двух процессов, выведенная абстракция по устройству процесса, сжатие сцены в долговременную
// память с обобщением ролей (автомобиль и грузовик → автомобиль), обратный путь — абстракция → расчёт → пространство →
// 3D-каркасы → движение по траектории. Запуск: node --test Rita/tests/rita-process-abstract.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import { layoutScene, poseAt } from '../js/rita-imagine.mjs';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('процессы: схемы, аналогия, подпись; память абстракций и плеер до 3D', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-pabs-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $w = new RitaWorld($m, new RitaTrace()); $word = new RitaWord($m);
      $a = new RitaProcessAbstract($m, $w);
      $ps = new RitaProcessScene($m, $w, $word);
      $first = $a->compress($ps->build('Эвакуатор тянет застрявшую машину тросом на 500 кг.'), 'первый');
      $second = $a->compress($ps->build('Эвакуатор тянет застрявший грузовик тросом на 500 кг.'), 'второй');
      $moved = $a->compress($ps->build('Эвакуатор тянет застрявшую машину тросом на 3 тонны.'), 'третий');
      $pl = new RitaPlayer($m, $w, new RitaImagine($m, $w, $word, new RitaTrace(), fn($c) => (string)$w->concept($c)['head']), $a, new RitaRepr($m, $w));
      echo json_encode(['schemas' => $a->schemas('proc:rope_rupture'), 'common' => $a->common('proc:rope_rupture', 'proc:towing'),
        'analogy' => $a->analogy('proc:towing', 'proc:towing'), 'sig' => $a->signature('proc:towing'), 'sigFall' => $a->signature('proc:fall'),
        'find' => $a->find('разрыва троса'), 'first' => $first, 'second' => $second, 'rec' => $a->recall($first[0]),
        'play' => $pl->play($moved[0]), 'playLuna' => $pl->play($moved[0], [], 'exec:moon_surface')], JSON_UNESCAPED_UNICODE);`;
    const o = JSON.parse(execFileSync('php', ['-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8', maxBuffer: 1 << 26, env: { ...process.env, RITA_AUTOSYNC: 'off' } }));
    assert.deepEqual(o.schemas.slice(0, 2), ['proc:a_failure', 'proc:a_threshold'], 'разрыв троса — разрушение, разрушение — переход через порог');
    assert.ok(o.common.includes('proc:a_threshold'), 'у разрыва и буксировки общее — порог');
    assert.ok(o.sig.includes('proc:a_threshold'), 'порог выведен из устройства: натяжение > разрывной нагрузки');
    assert.ok(o.sigFall.includes('proc:a_accumulation'), 'падение: высота меняется на скорость за время — накопление');
    assert.equal(o.find, 'proc:rope_rupture', 'процесс по названию в косвенном падеже');
    assert.deepEqual(o.second, o.first, 'тот же процесс с тем же исходом — та же абстракция');
    assert.equal(Number(o.rec.seen), 2, 'второй пример — счётчик, а не новая строка');
    assert.equal(o.rec.roles.object, 'obj:car', 'автомобиль и грузовик обобщены до автомобиля');
    // Шаг силы зависит от параметров эвакуатора в картине мира (Luna dyn3): переход — на первом шаге за порогом.
    assert.ok(o.rec.ratio > 1 && o.rec.ratio < 1.5, 'отношение натяжения к разрывной нагрузке в момент разрыва');
    const st = o.play.stages.map((s) => s.stage);
    for (const s of ['memory', 'concrete', 'dynamics', 'space', 'model3d', 'animate']) assert.ok(st.includes(s), `этап плеера ${s}`);
    const sc = o.play.scene;
    assert.equal(sc.format, 'rita-imagine/1');
    const car = sc.objects.find((x) => x.role === 'object');
    assert.equal(car.frame, 'car', 'слово заменено 3D-каркасом');
    const mv = sc.motions.find((m) => m.obj === car.id);
    assert.equal(mv.motion, 'track');
    assert.ok(mv.path.at(-1).p[0] - car.at[0] > 4, 'машина проезжает больше 4 м до дороги');
    assert.ok(o.play.gaps.length >= 0);
    assert.notEqual(o.playLuna.text, o.play.text, 'та же абстракция в другой среде — другой ход');
    // Руки: движение по траектории — поза между точками.
    const lay = layoutScene(sc);
    const p0 = poseAt(sc, lay, car.id, 0).pos[0], p1 = poseAt(sc, lay, car.id, mv.path.at(-1).t).pos[0];
    assert.ok(p1 - p0 > 4, 'в анимации машина едет');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
