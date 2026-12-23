// Смысл текста в разговоре (D-392p, E-111): текст, данный в реплике, кодируется в базу смысла (кто, что сделал, над чем,
// где, зачем, почему), и на вопросы о нём Рита отвечает из смысла. Мерило — Rita/exam/text-sense.json.
// Запуск: node --test Rita/tests/rita-text-sense.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-v']).status === 0;
const env = { ...process.env, RITA_AUTOSYNC: 'off' };

function session(name) {
  const dir = mkdtempSync(path.join(tmpdir(), `rita-text-${name}-`));
  const run = (text, extra = []) => execFileSync('php', ['Rita/tools/rita-chat.php', `--db=${path.join(dir, 'brain.sqlite')}`, `--session=${name}`, '--time=12:00', ...extra, text],
    { encoding: 'utf8', env: { ...env, RITA_MEMORY_DIR: path.join(dir, 'memory') } });
  return {
    reply: (text) => run(text).trim().replace(/^Рита: /, ''),
    json: (text) => JSON.parse(run(text, ['--json'])),
    done: () => rmSync(dir, { recursive: true, force: true }),
  };
}
const evalSet = (set, extra = []) => JSON.parse(execFileSync('php', ['Rita/tools/mind-eval.php', `--set=${set}`, '--json', ...extra], { encoding: 'utf8', env, maxBuffer: 16 * 1024 * 1024 }));

test('мерило смысла текста: рабочий набор — без уверенных неверных; слой даёт прирост', { skip: !hasPhp }, () => {
  const on = evalSet('Rita/exam/text-sense.json');
  assert.equal(on['уверенно_неверно'], 0, JSON.stringify(on.rows.filter((r) => r.grade !== 'В').map((r) => [r.id, r.reply])));
  assert.ok(on['оценки']['В'] >= 22, `верно ${on['оценки']['В']} из ${on['всего']}`);
  const off = evalSet('Rita/exam/text-sense.json', ['--guard=text:off']);
  assert.ok(off['оценки']['В'] < 10, `без слоя верно ${off['оценки']['В']}: слой выключается признаком guard:text`);
});

test('рассказ: о чём, кто что сделал, зачем, чем кончилось — из смысла, а не из слов', { skip: !hasPhp }, () => {
  const s = session('story');
  try {
    const a = s.json('Прочитай текст: Мальчик пошёл в лес за грибами. В лесу он увидел зайца. Заяц испугался и убежал. Мальчик набрал полную корзину грибов и вернулся домой.');
    assert.equal(a.query, 'text_read');
    assert.match(a.reply, /^Главный герой — мальчик/);
    assert.match(a.reply, /Мальчик пошёл в лес за грибами/);
    assert.match(s.reply('О чём этот текст?'), /О том, как мальчик пошёл в лес за грибами/);
    assert.match(s.reply('Что сделал заяц?'), /Заяц испугался\. Заяц убежал\./);
    assert.match(s.reply('Кого увидел мальчик?'), /Мальчик увидел зайца в лесу/);              // «он» → мальчик, «в лесу» — местный падеж
    assert.match(s.reply('Зачем мальчик пошёл в лес?'), /за грибами/);                            // число сохранено
    assert.match(s.reply('Что набрал мальчик?'), /полную корзину грибов/);                        // признак и зависимое имя
    assert.match(s.reply('Чем всё закончилось?'), /вернулся домой/);                              // наречие направления
  } finally { s.done(); }
});

test('причина и цель: «потому что», «чтобы», «поэтому»; не названа — честное предположение', { skip: !hasPhp }, () => {
  const s = session('why');
  try {
    assert.match(s.reply('В чём смысл предложения: Кошка спит на диване, потому что устала?'), /кто или что — кошка; действие — спит; где — на диване; почему — устала/);
    assert.match(s.reply('Почему кошка спит?'), /потому что устала/);
    assert.match(s.reply('Объясни смысл предложения: Саша взял зонт, чтобы не промокнуть под дождём.'), /зачем — не промокнуть под дождём/);
    assert.match(s.reply('Объясни, что значит фраза «Солнце нагревает землю, поэтому снег тает»'), /Солнце нагревает землю/);
    assert.match(s.reply('Почему снег тает?'), /Потому что солнце нагревает землю/);
    s.reply('Петя разбил вазу и спрятал осколки. Мама нашла осколки и расстроилась. Мама простила его. О чём это?');
    const r = s.reply('Почему мама расстроилась?');
    assert.match(r, /прямо не названа/);
    assert.match(r, /Мама нашла осколки/);
    assert.match(s.reply('Чем закончилась история?'), /Мама простила Петю/);                      // «его» → Петя, винительный имени на «-я»
  } finally { s.done(); }
});

test('описание: тема — подлежащее, а не обстоятельство; слово вне словаря и количество сохраняются', { skip: !hasPhp }, () => {
  const s = session('topic');
  try {
    const r = s.reply('О чём текст: Вода закипает при ста градусах. Пар поднимается вверх. Когда пар остывает, он снова становится водой.');
    assert.match(r, /Тема — вода и пар/);
    assert.match(r, /при ста градусах/);
    assert.match(s.reply('Что поднимается вверх?'), /Пар поднимается вверх/);
  } finally { s.done(); }
});

test('слой не перехватывает чужое: вопрос о мире, задача со счётом, рассуждение', { skip: !hasPhp }, () => {
  const s = session('guard');
  try {
    s.reply('Прочитай рассказ: Лиса увидела на дереве ворону с сыром. Ворона каркнула и уронила сыр. Лиса схватила сыр и убежала.');
    assert.match(s.reply('Кто уронил сыр?'), /Ворона уронила сыр/);
    assert.doesNotMatch(s.json('Что такое сыр?').query, /^text_/);                                 // определение — из картины мира
    assert.match(s.reply('Сколько будет 2 плюс 3?'), /5/);
    assert.doesNotMatch(s.json('У Пети было 10 конфет. Он съел 3 конфеты и ещё 2 отдал другу. Сколько конфет у него осталось?').query, /^text_/);
    assert.equal(s.json('Все птицы летают. Пингвин — птица. Пингвин летает?').query, 'deduce');
  } finally { s.done(); }
});
