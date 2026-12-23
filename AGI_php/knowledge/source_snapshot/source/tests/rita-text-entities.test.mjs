// Т5–Т6 трансформера на сущностях (Rita/docs/57-ENTITY-TRANSFORMER.md, D-291r): поступающий текст → сущности.
// Разбор: исключения форм («лет» — год), согласование выбирает лемму («немецкого математика»), глагол-омоним («Птолемей
// правил»), деепричастия, причастия с чередованием, незнакомые прилагательные, местоимение с н-, определители вне имени.
// Смысл: прилагательное — сущность-свойство (ось, относительное, причастие, число), глагол — действие, связь, событие.
// Мышление: голое слово с видами («точка») — общее имя видов, а не «не знаю»; «Кто такой математик?» — не «математика».
// Запуск: node --test Rita/tests/rita-text-entities.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('текст в сущности: разбор, признаки, действия, общее имя видов', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 600000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-text-entities-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $w = new RitaWord($m); $W = new RitaWorld($m, new RitaTrace());
      $p = new RitaSentence($w, $m, new RitaTrace(), fn($l) => $w->senses($l) !== [] || $W->findByName($l, []) !== null || $W->hasHead($l));
      $lem = function (string $s) use ($p) { $u = $p->understand((new RitaPerceive())->units($s)); return array_map(fn($x) => $x['lemma'] . '/' . $x['pos'], array_values(array_filter($u['tree']['words'], fn($x) => $x['pos'] !== 'PUNCT'))); };
      $np = function (string $s) use ($p) { $u = $p->understand((new RitaPerceive())->units($s)); return array_map(fn($n) => ['head' => $n['head'], 'mods' => array_map(fn($x) => $x['lemma'], $n['mods']), 'det' => array_column($n['det'] ?? [], 'lemma')], $u['nps']); };
      $an = fn(string $x) => array_values(array_unique(array_map(fn($a) => $a['lemma'] . '/' . $a['pos'] . (isset($a['verb']) ? '<' . $a['verb'] : ''), $w->analyze($x))));
      $adj = new RitaAdjective($m, $W, $w);
      $t = new RitaThink($m, null);
      echo json_encode([
        'years' => $lem('Через двести лет Евклид написал книгу.'),
        'mathematician' => $lem('Работы немецкого математика.'),
        'ruled' => $lem('Птолемей правил Египтом сорок лет.'),
        'steel' => $lem('Свойства стали зависят от углерода.'),
        'gerund' => [$an('начиная'), $an('увидев'), $an('вернувшись')],
        'participle' => [$an('брошенный'), $an('защищенный'), $an('найденный')],
        'adjguess' => [$an('режекторного'), $an('экосистемная')],
        'npron' => $an('неё'),
        'det' => $np('Каждый простой знак.'),
        'adj' => array_map(fn($x) => $adj->meaning($x), ['большой', 'математический', 'девятнадцатый', 'брошенный']),
        'verb' => array_map(fn($x) => $W->verbMeaning($x)['kind'] ?? null, ['являться', 'стать', 'решить', 'таять']),
        'point' => $t->think('a1', 'Что такое точка?', ['now' => '12:00'])['reply'],
        'who' => $t->think('a2', 'Кто такой математик?', ['now' => '12:00'])['reply'],
        'gland' => $t->think('a3', 'Что такое поджелудочная железа?', ['now' => '12:00'])['reply'],
        'means' => array_map(fn($q) => $t->think('m' . md5($q), $q, ['now' => '12:00'])['reply'], ['Что значит древний?', 'Что значит греческий?', 'Что значит таять?', 'Что значит являться?']),
      ], JSON_UNESCAPED_UNICODE);`;
    const o = JSON.parse(execFileSync('php', ['-d', 'memory_limit=2G', '-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8', maxBuffer: 1 << 26 }));
    assert.ok(o.years.includes('год/NOUN'), JSON.stringify(o.years));
    assert.ok(o.mathematician.includes('математик/NOUN'), JSON.stringify(o.mathematician));
    assert.ok(o.ruled.includes('править/VERB') && o.ruled.includes('год/NOUN'), JSON.stringify(o.ruled));
    assert.ok(o.steel.includes('сталь/NOUN') && o.steel.includes('зависеть/VERB'), JSON.stringify(o.steel));
    assert.deepEqual(o.gerund, [['начинать/VERB'], ['увидеть/VERB'], ['вернуться/VERB']]);
    assert.deepEqual(o.participle.map((x) => x[0]), ['брошенный/ADJ<бросить', 'защищенный/ADJ<защитить', 'найденный/ADJ<найти']);
    assert.deepEqual(o.adjguess.map((x) => x[0]), ['режекторный/ADJ', 'экосистемный/ADJ']);
    assert.deepEqual(o.npron, ['она/PRON']);
    assert.deepEqual(o.det[0], { head: 'знак', mods: ['простой'], det: ['каждый'] });
    assert.deepEqual(o.adj.map((x) => x?.kind), ['axis', 'relational', 'number', 'action']);
    assert.equal(o.adj[0].id, 'obj:quantity');
    assert.deepEqual(o.verb, ['relation', 'aux', 'action', 'event']);
    assert.match(o.point, /^«Точка» — общее имя\. Знаю такие: .*геометрическая точка/, o.point);
    assert.doesNotMatch(o.who, /Математика — это наука/, o.who);
    assert.match(o.gland, /^Поджелудочная железа — это железа/, o.gland);
    assert.match(o.means[0], /^«Древний» — признак: возраст, больше обычного/, o.means[0]);
    assert.match(o.means[1], /^«Греческий» — признак по связи: относящийся к Греции/, o.means[1]);
    assert.match(o.means[2], /^«Таять» — то, что происходит в мире: например, тает снег/, o.means[2]);
    assert.match(o.means[3], /^«Являться» — глагол связи/, o.means[3]);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('готовый результат чтения: граф сущностей текста, оборот, числа, обороты, указания', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 600000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-text-entities2-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $r = (new RitaTextEntities($m))->read('Птолемей основал династию, правившую Египтом. До сих пор никто не знает ответа. Половина учеников решила задачу.');
      $co = (new RitaTextEntities($m))->read('Там была библиотека. Она славилась рукописями.');
      $pr = (new RitaTextEntities($m))->read('Число оказалось простым. Вода холодная.');
      $t = new RitaThink($m, null);
      $cmd = $t->think('b2', 'Разбери текст: Пифагор родился на острове Самос. Он доказал знаменитую теорему.', ['now' => '12:00'])['reply'];
      echo json_encode(['r' => $r, 'co' => $co, 'pr' => $pr, 'cmd' => $cmd, 'err' => $t->think('b1', 'Что делают с орфографической ошибкой?', ['now' => '12:00'])['reply']], JSON_UNESCAPED_UNICODE);`;
    const o = JSON.parse(execFileSync('php', ['-d', 'memory_limit=2G', '-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8', maxBuffer: 1 << 26 }));
    const [s1, s2, s3] = o.r.sentences;
    const egypt = s1.entities.find((e) => e.head === 'Египет');   // имя — в начальной форме (форма из текста — e.form)
    assert.ok(egypt && egypt.mods.length === 0, 'причастие «правившую» — признак династии, а не Египта: ' + JSON.stringify(s1.entities));
    assert.ok(s2.entities.some((e) => e.how === 'idiom'), '«до сих пор» — оборот: ' + JSON.stringify(s2.entities));
    assert.ok(s2.entities.some((e) => e.how === 'pointer' && e.head === 'никто'), '«никто» — указание');
    assert.ok(s3.entities.some((e) => e.how === 'number' && e.id === 'num:1/2'), '«половина» — число');
    assert.ok(s3.actions.some((a) => a.lemma === 'решить' && a.kind === 'action'), JSON.stringify(s3.actions));
    assert.equal(o.co.sentences[1].entities.find((e) => e.head === 'она')?.ref, 'obj:library', '«она» — библиотека');
    assert.deepEqual(o.pr.sentences[0].entities[0].props.map((p) => [p.kind, p.id]), [['class', 'obj:prime_number']], 'сказуемое-признак с именем вида');
    assert.deepEqual(o.pr.sentences[1].entities[0].props.map((p) => [p.kind, p.id, p.pole]), [['axis', 'obj:temperature', -1]], '«вода холодная» — свойство воды');
    assert.match(o.cmd, /^Поняла так\. Сущности: Пифагор, остров, Самос, теорема\..*Пифагор — доказать — теорема/, o.cmd);
    assert.match(o.err, /^В учёбе орфографическую ошибку проверяют/, 'имя с признаком — точное понятие, не другая «ошибка»');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
