// Компетенция «Обучение» (RitaTeach, Rita/docs/49-TEACHING.md, D-269r): Рита учит человека из своей памяти — карта
// знаний, курс по области, урок частями, пример решения своим решателем, вопросы ученику с проверкой ответа. Разговор
// идёт через настоящий цикл мышления (RitaThink) на своей SQLite.
// Запуск: node --test Rita/tests/rita-teach.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

/** Разговор: реплики по очереди в одном сеансе → ответы Риты. */
function talk(dir, session, lines) {
  const php = `
    require 'Rita/brain/core/think/RitaThink.php';
    $db = $argv[1]; $new = !file_exists($db);
    $m = RitaMemory::open($db); if ($new) $m->deploy(null, $argv[2]);
    $t = new RitaThink($m, null); $out = [];
    foreach (json_decode($argv[4], true) as $q) { $r = $t->think($argv[3], $q, ['now' => '12:00']); $out[] = ['reply' => $r['reply'], 'competence' => $r['competence'] ?? null, 'query' => $r['query'] ?? null]; }
    echo json_encode($out, JSON_UNESCAPED_UNICODE);`;
  return JSON.parse(execFileSync('php', ['-d', 'memory_limit=2G', '-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory'), session, JSON.stringify(lines)], { encoding: 'utf8', maxBuffer: 1 << 26 }));
}

test('обучение: карта знаний, курс, урок частями, пример решателя, проверка ученика', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 600000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-teach-human-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    // Карта знаний: группы наук с глубиной знания, честное «пока не изучала».
    const [map] = talk(dir, 's1', ['Какие науки ты знаешь?']);
    assert.equal(map.competence, 'teach');
    assert.match(map.reply, /Естественные науки: физика \(знаю/);
    assert.match(map.reply, /иностранные языки \(пока не изучала\)/);

    // Курс по области: план тем, первый урок, «дальше» — следующая порция, а не «не знаю, что такое дальше».
    const course = talk(dir, 's2', ['Научи меня ботанике', 'дальше']);
    assert.match(course[0].reply, /^Курс «Ботаника»\. План: .+\n\nУрок: /);
    assert.match(course[0].reply, /Наука → биология → ботаника/);
    assert.equal(course[1].competence, 'teach', course[1].reply);
    assert.doesNotMatch(course[1].reply, /не знаю/i);

    // Математика: «как решать уравнения?» — урок с примерами, решёнными решателем Риты; проверка — задача и ответ числом.
    const eq = talk(dir, 's3', ['Как решать уравнения?', 'дальше', 'дальше', 'да', '5', 'не знаю', 'хватит']);
    assert.match(eq[0].reply, /^Урок: Уравнение\./);
    const lesson = eq.slice(0, 3).map((r) => r.reply).join('\n');
    assert.match(lesson, /Пример\. Реши уравнение 2x\+3=11\. Ответ: x = 4/);
    assert.match(eq[3].reply, /^Задача: Реши уравнение 3x-4=11\./);
    assert.match(eq[4].reply, /^Верно!/);
    assert.match(eq[5].reply, /^Ничего, запомни: Уравнение — /);
    assert.match(eq[6].reply, /^Итог: 1 из 2\./, 'хватит — конец проверки с итогом');

    // Проверка по области: вопросы с ответами из памяти; неверный ответ — правильный ответ и итог со слабым местом.
    const quiz = talk(dir, 's4', ['Проверь меня по ботанике', 'стол', 'стол', 'стол']);
    assert.match(quiz[0].reply, /^Вопрос: /);
    assert.match(quiz[1].reply, /^Не совсем\. Правильно: /);
    assert.match(quiz[3].reply, /Итог: 0 из 3\. Стоит повторить: /);

    // Не урок: вопрос «почему» — мышлению; короткое «расскажи про» — короткий ответ; реплика из нескольких предложений.
    const other = talk(dir, 's5', ['Объясни, почему небо голубое', 'Расскажи про фотосинтез', 'Привет! Как у тебя дела? Реши, пожалуйста, уравнение 2x+3=11']);
    for (const r of other) assert.notEqual(r.competence, 'teach', r.reply);

    // Незнакомая тема — честно, без выдумки.
    const [none] = talk(dir, 's6', ['Объясни, что такое квазиморфизм']);
    assert.match(none.reply, /в моей памяти пока нет/);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
