// Самопроверка учителя (RitaTeacherCheck, Rita/docs/45-TEACHER-STAGE.md, раздел 7): Рита сама проверяет записанное
// учителем в песочницу своими правилами T1–T10 — верное проходит, каждая ошибка ловится своим правилом с причиной;
// учитель исправляет род по замечанию (regenus).
// Запуск: node --test Rita/tests/rita-teacher-check.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const DOM = 'dom:technology.computing';

test('самопроверка учителя: верное — ok, ошибки — по правилам T3, T5, T8, T9, T10; исправление рода', { skip: !hasPhp && 'нет php', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-tcheck-'));
  const db = path.join(dir, 'brain.sqlite');
  const env = { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') };
  const st = (cmd, payload) => JSON.parse(execFileSync('php', ['Rita/tools/stage.php', cmd, '-', `--db=${db}`],
    { encoding: 'utf8', env, input: JSON.stringify(payload) }).trim().split('\n').pop()).result;
  const put = (c) => st('put-concept', { domain: DOM, teacher: 'alice', run: 't', ...c });
  try {
    const good = put({ name: 'двоичный поиск', genus: 'алгоритм', definition: 'Двоичный поиск — это алгоритм поиска в упорядоченном массиве делением пополам.' });
    assert.equal(good.status, 'ok', JSON.stringify(good));

    const empty = put({ name: 'переменная величина', genus: 'понятие', definition: 'Переменная величина — это понятие, которое меняет значение.' });
    assert.match(empty.note ?? '', /T10:/, 'пустой род');

    const def = put({ name: 'двоичная сортировка', genus: 'алгоритм', definition: 'Двоичная сортировка — это способ упорядочить числа по шагам.' });
    assert.doesNotMatch(def.note ?? '', /T3:/, '«способ» — слово-вместилище: зависимое слово не названо, род не опровергнут');
    const lang = put({ name: 'язык разметки', genus: 'алгоритм', definition: 'Язык разметки — это язык для описания вида текста.' });
    assert.match(lang.note ?? '', /T3: в определении род «язык»/, 'род определения и записанный род расходятся');

    const tree = put({ name: 'дерево', genus: 'алгоритм', definition: 'Дерево — это алгоритм хранения данных.' });
    assert.match(tree.note ?? '', /T5:/, 'омоним: «дерево» ботаники');

    const latin = st('put-rule', { kind: 'syntax', domain: DOM, title: 'цикл', body: 'Цикл записывается словом for и повторяет тело.', teacher: 'alice', run: 't' });
    assert.match(latin.note ?? '', /T8:/, 'латиница — только в примере');
    const rule = st('put-rule', { kind: 'algorithm', domain: DOM, title: 'двоичный поиск', body: 'Двоичный поиск — алгоритм, который работает только на упорядоченном списке чисел.', example: 'if a[m] < x: lo = m + 1', teacher: 'alice', run: 't' });
    assert.equal(rule.status, 'ok', JSON.stringify(rule));

    // Исправление по замечанию: род «язык» есть в картине мира — замечание T3 уходит.
    const fixed = st('regenus', { id: lang.id, genus: 'язык' });
    assert.doesNotMatch(fixed.note ?? '', /T3:/, JSON.stringify(fixed));
    assert.equal(fixed.was, 'алгоритм');

    // Доверие по опыту: у учителя «плохой» отклонено 5 из 10 — новые записи идут человеку.
    execFileSync('php', ['-r', `$p = new PDO('sqlite:' . $argv[1]); for ($i = 0; $i < 10; $i++) $p->exec("INSERT INTO rita_stage_concept (name, genus_text, domain, definition, teacher, run, status, at) VALUES ('x$i', 'алгоритм', '${DOM}', 'x', 'плохой', 'r', '" . ($i < 5 ? 'rejected' : 'transferred') . "', '')");`, db]);
    const distrust = put({ name: 'линейный поиск', genus: 'алгоритм', definition: 'Линейный поиск — это алгоритм перебора элементов по порядку.', teacher: 'плохой' });
    assert.match(distrust.note ?? '', /T9:/, JSON.stringify(distrust));

    // Отклонение после просмотра: понятие со связями и правило (номер с «r»); перенесённое не отклоняется.
    assert.deepEqual(st('reject', { ids: [tree.id, `r${latin.id}`], why: 'омоним' }), { concepts: 1, rules: 1 });
    const moved = st('transfer'); assert.ok(moved.concepts + moved.relations + moved.rules >= 1, JSON.stringify(moved));
    assert.deepEqual(st('reject', { ids: [good.id], why: 'поздно' }), { concepts: 0, rules: 0 });
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
