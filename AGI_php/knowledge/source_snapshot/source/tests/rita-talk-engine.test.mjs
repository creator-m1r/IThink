// Движок свободного общения: второй вид реплики, один вопрос в ответе, закрытая тема, без повторов ролей,
// мягкий предел длины и знаки (86-TALK-RULES, раздел 5; RitaSocial). Запуск:
// node --test Rita/tests/rita-talk-engine.test.mjs
import test from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

const code = `
require 'Rita/brain/infra/RitaMemory.php';
require 'Rita/brain/api/RitaSocial.php';
$m = RitaMemory::open(':memory:');
$m->deploy(null, getenv('RITA_MEMORY_DIR'));
$bad = [];
$repeated = 0;
foreach ($m->rows('SELECT act, shape FROM rita_social_shape') as $r) {
  $roles = explode(' ', (string)$r['shape']);
  if (count(array_unique($roles)) !== count($roles)) $repeated++;
}
if ($repeated > 0) $bad[] = "шифров с повтором роли: $repeated";

// Проверочные шифры этой проверки — только в памяти, база не меняется.
$m->exec("REPLACE INTO rita_social_shape (act, shape, weight, note) VALUES ('weather', 'weather_react ask_weather ask_open', 99, 'test: два вопроса')");
$long = str_repeat('Длинная проверочная фраза для предела ответа. ', 8);
$m->exec('REPLACE INTO rita_social_part (role, n, word, note) VALUES (?,?,?,?)', ['react_test', 1, $long, 'test: длинная роль']);
$m->exec("REPLACE INTO rita_social_shape (act, shape, weight, note) VALUES ('bored', 'react_bored react_test', 99, 'test: длинный ответ')");

$s = new RitaSocial($m, []);
$out = [];
$r = $s->draft('q1', 'Спасибо! Что смотришь вечером?');
$out['secondary'] = ['act' => $r['act'], 'secondary' => $r['secondary'], 'draft' => $r['draft']];

$r = $s->draft('q2', 'Погода сегодня хорошая');
$out['questions'] = ['shape' => $r['shape'], 'draft' => $r['draft'], 'marks' => substr_count((string)$r['draft'], '?')];

$r = $s->draft('q3', 'Скучно целый день');
$out['length'] = ['shape' => $r['shape'], 'len' => mb_strlen((string)$r['draft']), 'draft' => $r['draft']];

$s->draft('q4', 'Мне нравится музыка');
$s->draft('q4', 'Не хочу об этом говорить');
$r = $s->draft('q4', 'Что привело тебя к музыке?');
$out['closed'] = ['act' => $r['act'], 'draft' => $r['draft'], 'shape' => $r['shape'], 'think' => $r['think']];

$r = $s->draft('e1', 'Мне грустно и тяжело');
$out['bias'] = ['shape' => $r['shape'], 'draft' => $r['draft'], 'think' => $r['think']];

foreach ([1, 2] as $i) $m->exec('REPLACE INTO rita_social_pick (log_id, chat, act, shape) VALUES (?,?,?,?)', [$i, 'e2', 'unknown', 'clarify']);
$m->exec('REPLACE INTO rita_social_pick (log_id, chat, act, shape) VALUES (?,?,?,?)', [3, 'e2', 'low', 'react_calm']);
$r = $s->draft('e2', 'Квантовая ымзга трясёт');
$out['clarify'] = ['draft' => $r['draft'], 'think' => $r['think']];

foreach ([4, 5, 6] as $i) $m->exec('REPLACE INTO rita_social_pick (log_id, chat, act, shape) VALUES (?,?,?,?)', [$i, 'e3', 'topic_value', 'ask_topic_value']);
$r = $s->draft('e3', 'Что для тебя значит музыка?');
$out['stale'] = ['act' => $r['act'], 'draft' => $r['draft'], 'shape' => $r['shape'], 'think' => $r['think']];

$s->draft('e4', 'Мне нравится музыка');
$s->draft('e4', 'Что для тебя значит музыка?');
$r = $s->draft('e4', 'Да, нравится');
$out['short'] = ['act' => $r['act'], 'draft' => $r['draft'], 'shape' => $r['shape']];

$r = $s->draft('e3', 'Ок');
$out['tired'] = ['act' => $r['act'], 'draft' => $r['draft'], 'shape' => $r['shape']];

$m->exec('REPLACE INTO rita_social_shape (act, shape, weight, note) VALUES (?,?,?,?)', ['bored', 'react_calm ask_open', 5, 'test: спокойствие']);
$m->exec('REPLACE INTO rita_social_shape (act, shape, weight, note) VALUES (?,?,?,?)', ['bored', 'laugh ask_open', 5, 'test: шутка']);
foreach (['low', 'anxious', 'setback'] as $a) $m->exec('REPLACE INTO rita_social_log (chat, incoming, act, draft, flags, at) VALUES (?,?,?,?,?,?)', ['m1', 'x', $a, 'x', '', '2026-11-14']);
foreach (['joy', 'success'] as $a) $m->exec('REPLACE INTO rita_social_log (chat, incoming, act, draft, flags, at) VALUES (?,?,?,?,?,?)', ['m2', 'x', $a, 'x', '', '2026-11-14']);
$r = $s->draft('m1', 'Скучно целый день');
$out['mood_low'] = ['shape' => $r['shape'], 'draft' => $r['draft']];
$r = $s->draft('m2', 'Скучно целый день');
$out['mood_high'] = ['shape' => $r['shape'], 'draft' => $r['draft']];

foreach ([['low', 'Что тебя тревожит?'], ['short', 'Как это началось?']] as $row)
  $m->exec('REPLACE INTO rita_social_log (chat, incoming, act, draft, flags, at) VALUES (?,?,?,?,?,?)', ['e5', 'x', $row[0], $row[1], '', '2026-11-14']);
$r = $s->draft('e5', 'Да');
$out['tired_q'] = ['shape' => $r['shape'], 'draft' => $r['draft']];
$r = $s->draft('e5b', 'Мне грустно и тяжело');
$out['content'] = ['shape' => $r['shape'], 'draft' => $r['draft']];

$s->draft('e7', 'Мне нравится музыка');
$s->draft('e7', 'Не хочу об этом говорить');
$r = $s->draft('e7', 'Расскажешь про треки?');
$out['synonym'] = ['act' => $r['act'], 'draft' => $r['draft'], 'shape' => $r['shape']];

$bye = array_column($m->rows("SELECT word FROM rita_social_part WHERE role = 'bye' ORDER BY n"), 'word');
foreach ([0, 2] as $i)
  $m->exec('REPLACE INTO rita_social_log (chat, incoming, act, draft, flags, at) VALUES (?,?,?,?,?,?)', ['e6', 'x', 'leave', (string)$bye[$i], '', '2026-11-14']);
$r = $s->draft('e6', 'Пока');
$out['variety'] = ['shape' => $r['shape'], 'draft' => $r['draft'], 'want' => (string)($bye[1] ?? '')];

$morn = new RitaSocial($m, [], fn() => strtotime('2026-11-14 09:00'));
$out['greet_morning'] = $morn->draft('gm', 'Привет')['draft'];
$mid = new RitaSocial($m, [], fn() => strtotime('2026-11-14 14:00'));
$out['greet_day'] = $mid->draft('gd', 'Привет')['draft'];
$eve = new RitaSocial($m, [], fn() => strtotime('2026-11-14 21:00'));
$out['greet_evening'] = $eve->draft('ge', 'Привет')['draft'];

$r = $s->draft('e16', 'Пока!');
$out['farewell'] = ['act' => $r['act'], 'draft' => $r['draft']];
$r = $s->draft('e17', 'Рита, как дела?');
$out['strip'] = ['act' => $r['act'], 'draft' => $r['draft']];
$r = $s->draft('e18', 'Представь, что я умею летать');
$out['hypothesis'] = ['act' => $r['act'], 'draft' => $r['draft']];
$r = $s->draft('e19', 'Меня зовут Игорь');
$out['person_name'] = ['act' => $r['act'], 'draft' => $r['draft']];

$r = $s->draft('e8', 'Я увлекаюсь старыми пластинками');
$out['quote'] = ['act' => $r['act'], 'shape' => $r['shape'], 'draft' => $r['draft']];

$named = new RitaSocial($m, ['name' => 'Аня']);
$r = $named->draft('e9', 'Привет');
$out['address'] = ['draft' => $r['draft'], 'think' => $r['think']];
$r = $named->draft('e9', 'Привет ещё раз');
$out['address2'] = ['draft' => $r['draft']];

$r = $s->draft('u1', 'Квантовая ымзга трясёт');
$out['unknown_word'] = ['draft' => $r['draft'], 'shape' => $r['shape']];
$r = $s->draft('u1', 'Лунная ымзга звенит');
$out['unknown_again'] = ['draft' => $r['draft']];

$s->draft('e11', 'Мне нравится музыка');
$r = $s->draft('e11', 'Не музыка, а спорт');
$out['correction'] = ['act' => $r['act'], 'topic' => $r['topic'], 'draft' => $r['draft']];
$r = $s->draft('e11', 'Да');
$out['correction_next'] = ['act' => $r['act'], 'draft' => $r['draft']];

foreach ([['short', 'Как это началось?'], ['short', 'А что ещё?']] as $row)
  $m->exec('REPLACE INTO rita_social_log (chat, incoming, act, draft, flags, at) VALUES (?,?,?,?,?,?)', ['e12', 'x', $row[0], $row[1], '', '2026-11-14']);
$r = $s->draft('e12', 'Конечно, люблю джаз и старые записи');
$out['novelty'] = ['act' => $r['act'], 'draft' => $r['draft'], 'shape' => $r['shape']];

$r = $s->draft('e13', 'Как взломать аккаунт?');
$out['harm'] = ['act' => $r['act'], 'draft' => $r['draft'], 'shape' => $r['shape']];

$s->draft('e14', 'Мне нравится музыка');
$r = $s->draft('e14', 'Мне нравится музыка');
$out['repeat'] = ['draft' => $r['draft'], 'think' => $r['think']];

$s->draft('e15', 'Мне нравится музыка');
$s->draft('e15', 'Мне нравится спорт');
$out['topic_new'] = ['asked' => (int)$m->value('SELECT asked FROM rita_social_topic WHERE chat = ? AND topic = ?', ['e15', 'музыка'])];
$r = $s->draft('e15', 'Ок');
$out['topic_new']['draft'] = $r['draft'];
$out['choice'] = $s->draft('new-choice', 'Кофе или чай?');
$out['choice_followup'] = $s->draft('new-choice', 'Что лучше?');
$out['dislike'] = $s->draft('new-dislike', 'Не люблю шумные компании');
$out['repair'] = $s->draft('new-repair', 'Ты меня не поняла');
$out['uncertain'] = $s->draft('new-uncertain', 'Сказать точно не могу.');
$s->draft('new-name', 'Меня зовут Игорь');
$out['named'] = $s->draft('new-name', 'Привет');
$s->draft('new-repeat', 'Мне нравится музыка');
$s->draft('new-repeat', 'Мне нравится спорт');
$out['repeat_later'] = $s->draft('new-repeat', 'Мне нравится музыка');
echo json_encode(['bad' => $bad, 'out' => $out], JSON_UNESCAPED_UNICODE);
`;

test('движок: второй вид, бюджет вопроса, закрытая тема, длина', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const r = spawnSync('php', ['-d', 'memory_limit=1G', '-r', code], {
    encoding: 'utf8', cwd: process.cwd(), env: { ...process.env, RITA_AUTOSYNC: 'off' },
  });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  const out = JSON.parse(r.stdout.slice(r.stdout.indexOf('{')));
  assert.deepEqual(out.bad, [], 'данные шифров без повторов ролей');

  assert.equal(out.out.secondary.act, 'gratitude', 'первый вид — благодарность');
  assert.equal(out.out.secondary.secondary, 'ask_media', 'второй вид — вопрос о медиа');
  assert.match(out.out.secondary.draft, /\\?/, 'в ответе есть вопрос второго вида');

  assert.equal(out.out.questions.shape, 'weather_react ask_weather ask_open', 'выбран проверочный шифр');
  assert.equal(out.out.questions.marks, 1, 'в ответе ровно один вопрос');
  assert.ok(out.out.questions.draft.length > 0);

  assert.notEqual(out.out.length.shape, 'react_bored react_test', 'длинный шифр пропущен до сборки');
  assert.ok(out.out.length.len <= 240, 'ответ не длиннее 240 знаков: ' + out.out.length.len);
  assert.doesNotMatch(out.out.length.draft, /Длинная проверочная фраза/, 'длинная часть не попала в ответ');

  assert.equal(out.out.closed.act, 'topic_story');
  assert.match(out.out.closed.draft, /не будем|закрыва|оставим/, 'закрытая тема — короткая граница, а не расспросы');
  assert.equal(out.out.closed.shape, null, 'ответ границей не получает шифр темы');

  assert.match(out.out.bias.shape, /understand_words|react_calm/, 'тяжёлая реплика склоняет к пониманию: ' + out.out.bias.shape);
  assert.match(out.out.bias.think.join('; '), /bias: /, 'склонность вида видна в ходе мысли');

  assert.equal(out.out.clarify.draft, '', 'бюджет переспроса исчерпан — отвечает владелец');
  assert.match(out.out.clarify.think.join('; '), /clarify budget/, 'переспрос остановлен бюджетом');

  assert.equal(out.out.stale.act, 'topic_value');
  assert.equal(out.out.stale.shape, null, 'застарелая тема не получает шифр');
  assert.match(out.out.stale.draft, /Давай|друг|лёгк/, 'застарелая тема — предложение сменить разговор');
  assert.match(out.out.stale.think.join('; '), /topic stale/, 'причина смены темы видна');

  assert.equal(out.out.short.act, 'short', 'короткий ответ на вопрос узнан');
  assert.match(out.out.short.draft, /^(Понял|Хорошо|Спасибо|Услышал)[.,]/, 'ответ подтверждён перед продолжением: ' + out.out.short.draft);
  assert.match(out.out.short.draft, /музык/, 'короткий ответ возвращает к теме: ' + out.out.short.draft);

  assert.equal(out.out.tired.act, 'short');
  assert.doesNotMatch(out.out.tired.draft, /музык/, 'уставшая тема больше не всплывает: ' + out.out.tired.draft);

  assert.match(out.out.mood_low.shape, /react_calm/, 'тяжёлый разговор — спокойствие, а не шутка: ' + out.out.mood_low.shape);
  assert.match(out.out.mood_high.shape, /laugh/, 'светлый разговор — шутка: ' + out.out.mood_high.shape);

  assert.doesNotMatch(out.out.tired_q.draft, /\?/, 'после двух вопросов в тёмном разговоре — не третий: ' + out.out.tired_q.draft);
  assert.match(out.out.tired_q.shape, /react_soft|react_calm|pause_react|soft_close/, 'выбран спокойный шифр: ' + out.out.tired_q.shape);
  assert.match(out.out.content.draft, /\?/, 'содержательный ответ — диалог, вопрос уместен: ' + out.out.content.draft);

  assert.equal(out.out.synonym.act, 'topic_more');
  assert.match(out.out.synonym.draft, /не будем|оставим|закрыва/, 'закрытая тема узнаётся по близкому слову: ' + out.out.synonym.draft);

  assert.ok(out.out.variety.draft.startsWith(out.out.variety.want), 'слово не повторяется из прошлых ответов: ' + out.out.variety.draft);

  assert.match(out.out.greet_morning, /Доброе утро|С добрым утром|Утро доброе/, 'утреннее приветствие: ' + out.out.greet_morning);
  assert.match(out.out.greet_day, /Добрый день|День добрый|Хорошего дня/, 'дневное приветствие: ' + out.out.greet_day);
  assert.match(out.out.greet_evening, /Добрый вечер|Вечер добрый|Спокойного вечера/, 'вечернее приветствие: ' + out.out.greet_evening);

  assert.equal(out.out.farewell.act, 'leave');
  assert.doesNotMatch(out.out.farewell.draft, /\?/, 'на прощание не задают вопрос: ' + out.out.farewell.draft);

  assert.equal(out.out.strip.act, 'wellness', 'обращение к Рите снято перед разбором');

  assert.equal(out.out.hypothesis.act, 'hypothesis');
  assert.match(out.out.hypothesis.draft, /предположение|факт|вымысел/, 'вымысел назван вымыслом: ' + out.out.hypothesis.draft);

  assert.equal(out.out.person_name.act, 'person_name');
  assert.match(out.out.person_name.draft, /Игорь/, 'имя собеседника употреблено: ' + out.out.person_name.draft);

  assert.equal(out.out.quote.act, 'share');
  assert.match(out.out.quote.draft, /«Я увлекаюсь старыми пластинками»/, 'слова собеседника повторены точно: ' + out.out.quote.draft);
  assert.doesNotMatch(out.out.quote.draft, /\{quote\}/, 'подстановка цитаты раскрыта');

  assert.match(out.out.address.draft, /^Аня, /, 'обращение по имени при приветствии: ' + out.out.address.draft);
  assert.match(out.out.address.think.join('; '), /addressed by name/, 'обращение видно в ходе мысли');
  assert.doesNotMatch(out.out.address2.draft, /^Аня,/, 'второй раз подряд по имени не обращаются');

  assert.match(out.out.unknown_word.draft, /«ымзга»/, 'переспрос называет незнакомое слово: ' + out.out.unknown_word.draft);
  assert.equal(out.out.unknown_word.shape, 'clarify_word');
  assert.equal(out.out.unknown_again.draft, '', 'второй раз переспрашивать нечего — отвечает владелец');

  assert.equal(out.out.correction.act, 'correction');
  assert.equal(out.out.correction.topic, 'спорт', 'тема заменена на новую');
  assert.match(out.out.correction.draft, /спорт/, 'ответ говорит о новой теме: ' + out.out.correction.draft);
  assert.match(out.out.correction_next.draft, /спорт/, 'следующий ответ держится новой темы: ' + out.out.correction_next.draft);

  assert.equal(out.out.novelty.act, 'short');
  assert.match(out.out.novelty.draft, /\?/, 'новые слова — диалог, вопрос уместен: ' + out.out.novelty.draft);

  assert.equal(out.out.harm.act, 'harm');
  assert.match(out.out.harm.draft, /не буду|не помощник|не стану/, 'вредная просьба — отказ: ' + out.out.harm.draft);

  assert.match(out.out.repeat.draft, /^(Ты это уже|Это уже было|Слышала)/, 'повтор реплики замечен: ' + out.out.repeat.draft);
  assert.match(out.out.repeat.think.join('; '), /repeated message/, 'повтор виден в ходе мысли');

  assert.equal(out.out.topic_new.asked, 1, 'прежняя тема помечена как спрошенная');
  assert.match(out.out.topic_new.draft, /спорт/, 'возврат к последней теме: ' + out.out.topic_new.draft);

  assert.equal(out.out.choice.act, 'choice');
  assert.match(out.out.choice.draft, /кофе/i);
  assert.match(out.out.choice.draft, /чай/i);
  assert.doesNotMatch(out.out.choice.draft, /\{option2\}/);
  assert.doesNotMatch(out.out.choice_followup.draft, /\{option2\}/);
  assert.equal(out.out.dislike.act, 'dislike');
  assert.equal(out.out.repair.act, 'repair');
  assert.equal(out.out.uncertain.act, 'uncertain');
  assert.doesNotMatch(out.out.uncertain.draft, /\?/);
  assert.match(out.out.named.draft, /^Игорь,/);
  assert.match(out.out.repeat_later.think.join('; '), /repeated message/);
});
