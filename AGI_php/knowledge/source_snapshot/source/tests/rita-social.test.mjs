// Рита в общении с людьми (D-312r, Rita/docs/67-SOCIAL.md): черновик по виду реплики, память тем, границы, отсев
// ботов и мошенников, вопрос о владельце — только из профиля, правка владельца — опыт. Отправляет человек.
// Запуск: node --test Rita/tests/rita-social.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('общение: черновики, темы, границы, отсев, профиль, опыт правок', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-social-'));
  try {
    const profile = path.join(dir, 'p.json');
    writeFileSync(profile, JSON.stringify({ name: 'Сергея', looking_for: 'путешеств' }));
    const run = (...a) => execFileSync('php', ['Rita/tools/social.php', ...a, `--db=${path.join(dir, 'b.sqlite')}`, `--profile=${profile}`], { encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off' } });
    assert.match(run('draft', '--chat=a', 'Я люблю путешествовать'), /share: .*путешествовать[^\n]*\n[^]*♥ совпадает/, 'увлечение: интерес и совпадение с тем, что ищешь');
    assert.match(run('draft', '--chat=a', 'Ок'), /short: [^\n]*путешествовать[^\n]*\?/, 'короткий ответ — возврат к теме собеседника шифром back_topic');
    assert.match(run('draft', '--chat=a', 'А ты чем занимаешься?'), /ask_owner: — \(ответь сам\)[^]*нет нужных сведений/, 'о владельце — только из профиля, не выдумывать');
    assert.match(run('draft', '--chat=a', 'Не хочу об этом говорить'), /boundary: [^\n]*\n[^]*не вернётся/, 'граница уважается');
    assert.match(run('draft', '--chat=b', 'Есть тема заработать на крипте, напиши мне в телеграм'), /— \(ответь сам\)[^]*бота или мошенника/, 'мошенник — без ответа');
    assert.match(run('draft', '--chat=c', 'Давай встретимся'), /встреча или контакты — решаешь ты/, 'встреча — решает владелец');
    assert.match(run('draft', '--chat=d', 'Привет, я увидела тебя в Дайвинчике, рада познакомиться'), /пишет: девушка/, 'кто пишет — по тому, как говорит о себе');
    assert.match(run('draft', '--chat=e', 'Здорово, я увидел твою анкету'), /пишет: парень/);
    assert.match(run('sent', '--id=1', 'Ты говоришь: «Я люблю путешествовать». А как давно ты этим занимаешься?'), /правка: 0(\.\d+)?\n/, 'правка владельца записана (как есть — 0)');
    assert.match(run('report'), /share\s+черновиков 1, отправлено 1/, 'отчёт по видам реплик');
    assert.match(run('intro'), /^Привет! Это Рита — помощница Сергея/, 'честный режим: Рита представляется помощницей');
    assert.match(run('intro', '--soft'), /^Сразу скажу: в общении я использую ИИ/, 'мягкое предупреждение для первого ответа');
    assert.match(run('draft', '--chat=f', 'Ахаха, смешно', '--why'), /shape: \w+/, 'шифр виден в ходе мысли');
    assert.match(run('shapes'), /share\s+\w+ ask_\w+\s+выбран 1, отправлен как есть 1, разговор ожил 0, погас 1/, 'опыт шифра: оценка владельца и реакция собеседника («Ок» — погас)');
    assert.match(run('sent', '--id=2', '--auto', 'как есть'), /без правки владельца/, 'отправила Рита сама — это не оценка');
    assert.match(run('shapes'), /short\s+back_topic\s+выбран 1, отправлен как есть 0/, 'автоотправка не хвалит шифр');
    assert.match(run('draft', '--chat=g', 'Квантовая ымзга трясёт'), /unknown: (Не до конца|Не совсем|Что значит|Не знаю слово)/, 'утверждение незнакомца не учит ядро: Рита переспрашивает');
    assert.match(run('draft', '--chat=g', 'Лунная ымзга звенит'), /unknown: — \(ответь сам\)[^]*не поняла/, 'второй раз не переспрашивает — зовёт владельца');
    assert.doesNotMatch(run('draft', '--chat=h', 'Что смотришь вечером?'), /Пока не знаю/, 'неуверенный ответ ядра в чат не идёт');
    assert.match(run('gaps'), /не поняла \(1\): Квантовая[^]*нет сведений в профиле[^]*гасит разговор \(1 из 1\): share/, 'слабые места: что гасит разговор, чего не хватает');
    assert.match(run('forget', '--chat=a'), /стёрта/);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
