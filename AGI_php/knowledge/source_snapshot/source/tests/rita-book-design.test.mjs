// Опыт проектирования из книг (D-309r, Rita/docs/66-BOOKS-SELF-LEARNING.md): правила конструктора — с цитатой и
// статусом; одно правило из двух книг — stage; предложение без признака опыта — не правило.
// Запуск: node --test Rita/tests/rita-book-design.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('книги: опыт проектирования извлекается и закрепляется по числу книг', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-books-'));
  try {
    const a = path.join(dir, 'a.txt'), b = path.join(dir, 'b.txt');
    writeFileSync(a, 'Детали машин\n\nОтверстие под болт рекомендуется делать на 1 мм больше диаметра болта. Сначала определяют нагрузку на соединение. Сварка оцинкованной стали без защиты не допускается. Кошка спит на окне.\n');
    writeFileSync(b, 'Справочник конструктора\n\nДиаметр отверстия под болт рекомендуется брать на 1-2 мм больше диаметра болта.\n');
    const out = execFileSync('php', ['Rita/tools/book-design.php', a, b, `--db=${path.join(dir, 'b.sqlite')}`, '--report'], { encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off' } });
    assert.match(out, /a\.txt: предложений 5, правил и шагов проектирования 3/, 'про кошку — не правило');
    assert.match(out, /\[rule\/stage\] [^\n]*болт[^\n]*Отверстие под болт/, 'правило двух книг — stage, с цитатой');
    assert.match(out, /\[limit\/hypothesis\] [^\n]*сварка/, 'запрет одной книги — hypothesis');
    assert.match(out, /\[step\/hypothesis\] [^\n]*нагрузка/, 'шаг порядка проектирования');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('разговор о прочитанном: что ты прочитала, откуда ты это знаешь (D-311r)', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-books-talk-'));
  try {
    const out = execFileSync('php', ['-r', `require 'Rita/brain/core/think/RitaThink.php'; require_once 'Rita/brain/learning/RitaBookDesign.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]); $t = new RitaThink($m); $r = [];
      $r[] = $t->think('s', 'Что ты прочитала?')['reply'];
      (new RitaBookDesign($m, new RitaWord($m)))->read('b1', 'Технические условия', [['', 'Неровность верхней плоскости допускается не более 0,15 мм.']]);
      foreach (['Что ты прочитала?', 'Сколько ножек у стола?', 'Откуда ты это знаешь?'] as $q) $r[] = $t->think('s', $q)['reply'];
      echo json_encode($r, JSON_UNESCAPED_UNICODE);`, path.join(dir, 'b.sqlite'), path.join(dir, 'm')], { encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off' } });
    const [none, read, , whence] = JSON.parse(out);
    assert.match(none, /ни одной книги/, 'полка пуста — честно');
    assert.match(read, /книг: 1[^]*«Технические условия» \(1\)/, 'полка книг и сколько правил из книги');
    assert.match(whence, /картины мира: «стол — ножка»/, 'источник прошлого ответа словами');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
