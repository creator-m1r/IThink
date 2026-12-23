// База смысла произведений (Rita/docs/60-PROCESS-ABSTRACTION.md, раздел 7, D-295r): текст кодируется в факты-коды
// (деятель, действие, объект, место, цель), без слов; скрытые роли восстанавливаются правилами языка (однородное
// сказуемое, объектный контроль, принцип B) и вниманием по фактам; ответы и пересказ — декодированием кодов; разговор —
// свободная речь, произведение — по названию, указанию или герою. Запуск: node --test Rita/tests/rita-gist.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const CAT = 'Жила-была кошка. Кошка жила в доме у бабушки. Однажды в доме появилась мышь. Мышь таскала крупу из кладовой. Бабушка попросила кошку поймать мышь. Кошка долго сидела у норы. Ночью мышь вышла из норы. Кошка прыгнула и поймала мышь. Бабушка похвалила кошку и дала ей молока. С тех пор мыши в доме не появлялись.';
const IVAN = 'Юноша Иван жил в деревне. Однажды Иван поехал в город, чтобы учиться. В городе Иван встретил старого мастера. Мастер научил Ивана делать часы. Иван долго работал в мастерской. Через год Иван вернулся в деревню и открыл свою мастерскую.';

test('база смысла: коды фактов, скрытые роли, ответы, свободный разговор', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 400000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-gist-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $w = new RitaWorld($m, new RitaTrace()); $wd = new RitaWord($m);
      $sp = new RitaSpeak($wd, $w, new RitaBranch($m, new RitaTrace()), $m, new RitaTrace());
      $g = new RitaGist($m, $w, new RitaTextEntities($m, $w, $wd), new RitaProcessAbstract($m, $w), fn($c, $k, $n = 'sg', $mods = []) => $sp->phrase($c, $k, $n, $mods), $wd);
      $g->read($argv[3], 'text:cat', 'Кошка и мышь'); $g->read($argv[4], 'text:ivan', 'Иван');
      $t = new RitaThink($m, null);
      $q = fn($x) => $t->think('gist', $x, ['now' => '12:00'])['reply'];
      echo json_encode(['cat' => $g->facts('text:cat'), 'ivan' => $g->facts('text:ivan'), 'tellCat' => $g->tell('text:cat', 5),
        'why' => $g->answer('text:ivan', 'why'), 'whereRide' => $g->answer('text:ivan', 'where', 5, ['поехать']), 'whereBack' => $g->answer('text:ivan', 'where', 5, ['вернуться']),
        'hero' => $g->answer('text:ivan', 'hero'), 'lesson' => $g->answer('text:cat', 'lesson'), 'codes' => $g->tell('text:cat', 5, 'codes'),
        'talk' => [$q('Вот тебе сказка: ' . $argv[4]), $q('Зачем Иван поехал в город?'), $q('Кто там главный герой?'), $q('Расскажи о кошке')]], JSON_UNESCAPED_UNICODE);`;
    const o = JSON.parse(execFileSync('php', ['-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory'), CAT, IVAN], { encoding: 'utf8', maxBuffer: 1 << 26, env: { ...process.env, RITA_AUTOSYNC: 'off' } }));
    const fact = (fs, agent, act) => fs.find((f) => f.agent === agent && f.act === act);
    // Скрытые роли.
    const catch2 = o.cat.filter((f) => f.act === 'verb:поймать');
    assert.ok(catch2.every((f) => f.agent === 'obj:cat'), 'ловит кошка: и однородное сказуемое, и объектный контроль («попросила кошку поймать»)');
    // Глагол с понятием картины мира кодируется понятием (tx1/30: «попросить» → act:request), без понятия — словом verb:… .
    assert.equal(catch2.find((f) => f.how === 'control')?.goal_of, o.cat.find((f) => f.act === 'verb:попросить' || f.act === 'act:request').n, 'содержание просьбы — зависимое действие');
    const give = fact(o.cat, 'obj:grandmother', 'verb:дать');
    const recip = [...give.patient, ...give.place.map((p) => p.ref)];
    assert.ok(recip.includes('obj:cat') && !recip.includes('obj:grandmother'), 'принцип B: «дала ей» — не себе, а кошке');
    assert.equal(o.cat.at(-1).neg, 1, 'отрицание сохранено: мыши не появлялись');
    const learn = o.ivan.find((f) => f.goal_of !== null && f.how === 'goal');
    assert.equal(learn?.agent, 'name:Иван', 'цель «чтобы учиться» — у Ивана');
    assert.equal(fact(o.ivan, 'name:Иван', 'verb:открыть')?.how !== undefined, true, 'открыл мастерскую — Иван (скрытый деятель восстановлен)');
    // Слов текста в базе нет — только коды.
    assert.ok(!/жила-была|однажды/i.test(JSON.stringify(o.cat)), 'база хранит смысл, а не текст');
    assert.match(o.codes, /obj:cat verb:поймать → obj:mouse/);
    // Декодирование и ответы.
    assert.match(o.tellCat, /^Главный герой — кошка/);
    assert.match(o.tellCat, /Кошка поймала мышь\./);
    assert.match(o.why, /Иван поехал в город, чтобы учиться/);
    assert.match(o.whereRide, /поехал в город/);
    assert.match(o.whereBack, /вернулся .*в деревню/);
    assert.match(o.hero, /Главный герой — Иван/);
    assert.match(o.lesson, /Путь героя: Кошка жила в доме у бабушки — и в итоге кошка поймала мышь/);
    // Свободный разговор: новое произведение, вопрос через героя, указание «там»; чужая тема — не перехват.
    assert.match(o.talk[0], /Главный герой — Иван/);
    assert.match(o.talk[1], /чтобы учиться/);
    assert.match(o.talk[2], /Иван/);
    assert.doesNotMatch(o.talk[3], /Главный герой/, '«Расскажи о кошке» — не о произведении');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
