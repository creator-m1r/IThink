// Мышление по спецификациям Rita/fable-vsemogushchiy (D-390p): сторож покрытия, рамка смысла, знак связи из прозы,
// вопросы с квантором, знание сеанса, осознанность, форма ответа, мерило обобщения.
// Запуск: node --test Rita/tests/rita-mind-fable.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-v']).status === 0;

function session(name) {
  const dir = mkdtempSync(path.join(tmpdir(), `rita-fable-${name}-`));
  const run = (text, extra = []) => execFileSync('php', ['Rita/tools/rita-chat.php', `--db=${path.join(dir, 'brain.sqlite')}`, `--session=${name}`, '--time=12:00', ...extra, text],
    { encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: path.join(dir, 'memory') } });
  return {
    reply: (text) => run(text).trim().replace(/^Рита: /, ''),
    json: (text) => JSON.parse(run(text, ['--json'])),
    done: () => rmSync(dir, { recursive: true, force: true }),
  };
}

test('рамка смысла: одно отношение — разные слова; ответ один', { skip: !hasPhp }, () => {
  const s = session('frame');
  try {
    const base = s.reply('Из чего состоит стол?');
    assert.match(base, /столешниц/);
    for (const q of ['Какие части есть у стола?', 'Что входит в состав стола?', 'Назови детали стола.']) assert.match(s.reply(q), /столешниц/, q);
    for (const q of ['Какое назначение у молотка?', 'Что делают молотком?']) assert.match(s.reply(q), /удар|ков/, q);
    assert.match(s.reply('Из-за чего железо покрывается ржавчиной?'), /кислород/);
  } finally { s.done(); }
});

test('сторож покрытия: тема разговора не перекрывает сущности вопроса', { skip: !hasPhp }, () => {
  const s = session('cover');
  try {
    s.reply('Сколько ног у паука?');
    const a = s.json('Кто больше: слон или мышь?');
    assert.match(a.reply, /слон/i);
    assert.doesNotMatch(a.reply, /паук/i, 'слово «больше» не читается как «расскажи больше о пауке»');
    assert.ok(a.trace.some((t) => String(t.algo ?? t.algorithm ?? JSON.stringify(t)).includes('mind.')), 'сторож оставил шаг в следе');
  } finally { s.done(); }
});

test('знак связи из прозы: исключение сильнее правила рода', { skip: !hasPhp }, () => {
  const s = session('holds');
  try {
    assert.match(s.reply('Пингвин умеет летать?'), /^Нет/);
    assert.match(s.reply('Пингвин — птица. Пингвин летает?'), /^Нет/);
    const all = s.json('Все птицы летают?');
    assert.match(all.reply, /^Нет, не все/);
    assert.match(all.reply, /пингвин/);
    assert.equal(all.claims[0].polarity, '-');
    assert.match(s.reply('Что умеет пингвин?'), /плавать/);
    assert.doesNotMatch(s.reply('Что умеет страус?'), /летать/);
  } finally { s.done(); }
});

test('знание сеанса: сказанное отвечает сразу, исправление называет изменённое и оставленное', { skip: !hasPhp }, () => {
  const s = session('told');
  try {
    s.reply('Запомни: глорп — это синий зверь, который ест камни.');
    assert.match(s.reply('Что такое глорп?'), /С твоих слов, глорп — это синий зверь/);
    assert.match(s.reply('Глорп ест траву?'), /ест камни/);
    const fix = s.reply('Нет, глорп — это красная птица.');
    assert.match(fix, /^Исправила: глорп — это красная птица/);
    assert.match(fix, /ест камни/, 'несвязанное с исправлением оставлено и названо');
  } finally { s.done(); }
});

test('знание сеанса: поиск среди нескольких дополнений одного действия', { skip: !hasPhp }, () => {
  for (const [name, first, second] of [['told-many-a', 'камни', 'траву'], ['told-many-b', 'траву', 'камни']]) {
    const s = session(name);
    try {
      s.reply(`Запомни: глорп — это зверь, который ест ${first}.`);
      s.reply(`Запомни: глорп — это зверь, который ест ${second}.`);
      for (const obj of [first, second]) {
        const answer = s.json(`Глорп ест ${obj}?`);
        assert.match(answer.reply, /^Да/i, answer.reply);
        assert.equal(answer.claims[0].polarity, '+');
      }
      const unknown = s.json('Глорп ест рыбу?');
      assert.notEqual(unknown.claims[0].polarity, '+', unknown.reply);
    } finally { s.done(); }
  }
});

test('осознанность: основание ответа, уверенность, операции над ответом, честно о себе', { skip: !hasPhp }, () => {
  const s = session('aware');
  try {
    assert.match(s.reply('Откуда ты знаешь, что стол — это мебель?'), /запись моей картины мира/);
    assert.match(s.reply('Насколько ты уверена в этом?'), /Уверена/);
    assert.match(s.reply('Ты можешь ошибаться?'), /^Да, могу ошибаться/);
    assert.match(s.reply('Объясни проще.'), /^Скажу проще/);
    assert.notEqual(s.reply('А почему?'), '', 'пустой ответ не выпускается');
    assert.match(s.reply('Что ты сейчас чувствуешь?'), /Чувств, как у человека, у меня нет/);
    s.reply('Чем питается глорп?');
    assert.match(s.reply('Почему ты так ответила?'), /Ты спросил: «Чем питается глорп\?»/);
  } finally { s.done(); }
});

test('форма ответа: число предложений и одно слово', { skip: !hasPhp }, () => {
  const s = session('shape');
  try {
    const three = s.reply('Опиши кошку в трёх предложениях.');
    assert.equal(three.split(/(?<=[.!?…])\s+/).length, 3);
    assert.match(three, /Кошка/);
    assert.equal(s.reply('Скажи одним словом: кошка — это кто?'), 'Животное.');
    assert.doesNotMatch(s.reply('Объясни ребёнку, что такое электричество.'), /Урок: Ребёнок/);
    assert.doesNotMatch(s.reply('Зачем человеку сон?'), /из чего он состоит/, 'продолжение предлагается только по делу');
  } finally { s.done(); }
});

test('знак и общность связи (D-391p): строка со знаком «−», наследование от правила рода, выгрузка без лишних столбцов', { skip: !hasPhp }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-fable-sign-'));
  try {
    const php = `require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $w = new RitaWorld($m, new RitaTrace());
      $o = ['quail' => $w->holds('obj:quail', 'can', 'act:fly'), 'penguin' => $w->holds('obj:penguin', 'can', 'act:fly'), 'isa' => $w->relQuant('is_a')];
      // Старая вставка без новых столбцов работает; строка со знаком «−» — исключение.
      $m->exec("REPLACE INTO rita_relation (subj, rel, obj, status, source) VALUES ('obj:quail', 'eats', 'obj:grain', 'confirmed', 'test')");
      $m->exec("REPLACE INTO rita_relation (subj, rel, obj, status, source, polarity) VALUES ('obj:quail', 'can', 'act:fly', 'confirmed', 'test', '-')");
      $w2 = new RitaWorld($m, new RitaTrace());
      $o['minus'] = $w2->holds('obj:quail', 'can', 'act:fly');
      $o['list'] = array_column($w2->relations('obj:quail', 'can'), 'obj');
      $t = new RitaThink($m);
      $o['say'] = $t->think('s', 'Перепел умеет летать?')['reply'];
      (new RitaSync($m, $argv[2] . '/out', false))->export();
      $o['sql'] = (string)file_get_contents($argv[2] . '/out/20-learned-world.sql');
      echo json_encode($o, JSON_UNESCAPED_UNICODE);`;
    const o = JSON.parse(execFileSync('php', ['-r', php, path.join(dir, 'b.sqlite'), path.join(dir, 'm')], { encoding: 'utf8', maxBuffer: 1 << 26, env: { ...process.env, RITA_AUTOSYNC: 'off' } }));
    assert.equal(o.quail.answer, 'yes');
    assert.equal(o.quail.status, 'assumed', 'унаследовано от правила «обычно» — допущение, не вывод');
    assert.equal(o.quail.quant, 'typical');
    assert.equal(o.penguin.answer, 'no', 'исключение из сути сильнее рода');
    assert.equal(o.isa, 'all', 'род — закон');
    assert.equal(o.minus.answer, 'no', 'строка со знаком «−» — своя связь, сильнее рода');
    assert.ok(!o.list.includes('act:fly'), 'исключение не попадает в перечень умений');
    assert.match(o.say, /^Нет, перепел не умеет летать/);
    assert.match(o.sql, /REPLACE INTO rita_relation \(subj, rel, obj, qty, n, status, source, rev\) VALUES \('obj:quail', 'eats'/, 'умолчания в выгрузку не пишутся');
    assert.match(o.sql, /'obj:quail', 'can', 'act:fly'.*'-'/, 'знак «−» в выгрузке есть');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('мерило обобщения: рабочий набор не хуже записанной базы', { skip: !hasPhp }, () => {
  const out = JSON.parse(execFileSync('php', ['Rita/tools/mind-eval.php', '--json'], { encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off' }, maxBuffer: 16 * 1024 * 1024 }));
  assert.equal(out['всего'], 90);
  assert.ok(out['оценки']['В'] >= 65, `верных ${out['оценки']['В']} — не меньше 65`);
  assert.ok(out['оценки']['П'] === 0, 'пустых ответов и «не поняла» нет');
  assert.ok(out['уверенно_неверно'] <= 13, `уверенно неверных ${out['уверенно_неверно']} — не больше 13`);
});
