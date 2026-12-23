// Смысловой разбор и разговорная память (спецификация 71): «он», отрицание, своё и чужое, выход из повторов.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';

const dir = mkdtempSync(join(tmpdir(), 'rita-reply-talk-'));
const say = (text, session) => {
  const r = spawnSync('php', ['-d', 'memory_limit=3G', 'Rita/tools/rita-chat.php', '--live', `--db=${join(dir, 'b.sqlite')}`, `--session=${session}`, text],
    { encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: join(dir, 'mem') } });
  return r.stdout.trim().replace(/^Рита:\s*/, '');
};
test.after(() => rmSync(dir, { recursive: true, force: true }));

test('своё подтверждается своими словами, ссылка «он» указывает на тему', () => {
  assert.match(say('Мой кот был рыжий и любил спать на диване.', 'a'), /^Поняла: твой кот/);
  assert.match(say('Помнишь, что любил мой кот?', 'a'), /твой кот был рыжий/);
  say('Пингвин не летает.', 'b');
  assert.match(say('Он летает?', 'b'), /пингвин не летает/);
});
test('сказанное «не» вычёркивает умение из перечня', () => {
  assert.doesNotMatch(say('Страус не летает. Что он умеет?', 'c'), /летать/);
});
test('разговор о разговоре не зацикливается', () => {
  say('Что такое стол?', 'd');
  assert.match(say('Ты ответила не на то.', 'd'), /прошлый ответ/);
  assert.match(say('Ты опять не на то ответила.', 'd'), /застряла/);
});
test('живая речь связна, режим проб точен', () => {
  assert.match(say('Что такое кошка?', 'g'), /^Кошка — это животное\. Она — /);
  const r = spawnSync('php', ['-d', 'memory_limit=3G', 'Rita/tools/rita-chat.php', `--db=${join(dir, 'b.sqlite')}`, '--session=h', 'Что такое кошка?'],
    { encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: join(dir, 'mem') } });
  assert.match(r.stdout, /Кошка — это животное\. Кошка — /);
});
test('группа свойства: «какого цвета» находит признак этой оси в сказанном', () => {
  say('Мой кот был рыжий и очень пушистый.', 'e');
  assert.match(say('Какого цвета был мой кот?', 'e'), /^Рыжий/);
});
test('выбор из двух по величинам: ответ из чисел, одна мера, известно одно', () => {
  assert.match(say('Какая гора выше: Денали или Килиманджаро?', 'f'), /^Выше Денали: 6190 м против 5895 м/);
  assert.match(say('Что тяжелее: килограмм ваты или килограмм железа?', 'f'), /^Одинаково/);
  assert.match(say('Какая гора выше: Эльбрус или Казбек?', 'f'), /данных нет/);
});
test('прощание только когда прощаются, ответ по главному намерению', () => {
  assert.doesNotMatch(say('Она в больнице, врачи пока ничего не говорят. Как быть?', 'i'), /До встречи/);
  assert.match(say('Спасибо, ты мне очень помогла.', 'j'), /Пожалуйста/);
  assert.doesNotMatch(say('Сколько будет 7 умножить на 8? И почему так?', 'k'), /Пока не знаю/);
});
test('правило из разговора применяется к новому случаю, и через определение слова', () => {
  say('Правило такое: если деталь называется глухарь, её надо отнести в металлолом.', 'l');
  say('Запомни новое слово: «глухарь» — любой болт, который уже не откручивается.', 'l');
  assert.match(say('Болт М8 прикипел и не откручивается. Куда его отнести?', 'l'), /Это глухарь.*металлолом/);
  say('Если начальник уехал, то совещание отменяется.', 'm');
  assert.match(say('Начальник уехал. Что с совещанием?', 'm'), /совещание отменяется/);
});
test('совет: ситуация и причина, без ситуации — вопрос', () => {
  assert.match(say('Моя бабушка в больнице. Как мне быть?', 'n'), /^Я бы/);
  assert.match(say('Что мне делать?', 'o'), /что случилось/);
});
