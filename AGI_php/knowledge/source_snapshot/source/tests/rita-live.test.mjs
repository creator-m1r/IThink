// Живое общение (Rita/brain/core/RitaLive.php, D-228l): «расскажи что-нибудь интересное» — факт из памяти, каждый
// раз новый; «ты любишь кошек?» — честно, как машина, и чем понятие интересно по картине мира; «что ты делаешь?»; прощание
// целой репликой; «А ты любишь…» — не уточнение прошлого вопроса; вопрос по существу сюда не попадает.
// Запуск: node --test Rita/tests/rita-live.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('живое общение: интересное, мнение машины, занятие, прощание', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-live-'));
  const say = (t) => execFileSync('php', ['Rita/tools/rita-chat.php', `--db=${path.join(dir, 'brain.sqlite')}`, '--session=live', '--time=19:30', t],
    { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') } }).trim().replace(/^Рита: /, '');
  try {
    assert.match(say('Как у тебя дела?'), /всё хорошо/);
    const a = say('Расскажи что-нибудь интересное'), b = say('Расскажи ещё что-нибудь интересное');
    assert.match(a, /^Вот интересное\. .+ Рассказать ещё\?$/);
    assert.notEqual(a, b, 'факт не повторяется');
    assert.equal(say('А ты любишь кошек?'), 'Я машина: любить, как человек, не умею. Но кошки мне интересны: они умеют ловить мышей и мурлыкать.');
    assert.match(say('Как ты относишься к музыке?'), /^Я машина: любить, как человек, не умею\. Но музыка мне интересна/);
    assert.match(say('Ну ладно, а что ты сейчас делаешь?'), /^(Думаю над тем|Учусь: недавно узнала о)/);
    assert.match(say('Что такое кошка?'), /^Кошка — это животное\./, 'вопрос по существу — не живое общение');
    assert.equal(say('Спасибо, пока!'), 'Пожалуйста! Обращайся. До встречи — буду рада поговорить ещё!');
    assert.equal(say('Спокойной ночи!'), 'Спокойной ночи! До завтра!');
    // Самоосознание (D-229l): назначение и место — из связей self:rita, природа — по родам картины мира.
    assert.match(say('Зачем ты нужна?'), /^Я нужна, чтобы помогать людям\. Для этого я умею /);
    assert.match(say('Где твоё место?'), /^Моё место — рядом с человеком: .+ Сама я живу в компьютере: там моя память и мышление\.$/);
    assert.match(say('Ты человек?'), /^Нет, я не человек\. Я — думающая машина.*, а человек — живое существо\./);
    assert.match(say('Ты живая?'), /^Нет, я не живое существо: я думающая машина.* Я не умею дышать и расти, как живые\./);
    assert.match(say('Кто для тебя люди?'), /^Люди — те, ради кого я есть/);
    assert.match(say('Кто ты?'), /^Я — Рита, думающая машина МИР\./, 'прежний ответ о себе не тронут');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
