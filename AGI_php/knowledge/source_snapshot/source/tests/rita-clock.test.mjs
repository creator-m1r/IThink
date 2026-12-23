// Время суток как величина задачи (D-502m, L-309m, R-7 аудита 85): «Поезд выехал в 9:40 и ехал 2 часа 35 минут.
// Когда он приехал?» → 12:15, переход через полночь, честный отказ на вопрос не о времени суток.
// Запуск: node --test Rita/tests/rita-clock.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

const TEXTS = [
  'Поезд выехал в 9:40 и ехал 2 часа 35 минут. Когда он приехал?',
  'Самолёт вылетел в 7:10 и летел 1 час 50 минут. Когда он прилетел?',
  'Встреча началась в 23:50 и шла 40 минут. Когда она закончилась?',
  'Он встал в 6 часов 30 минут и работал 3 часа. Когда он закончил?',
  'Сколько часов в сутках?',
];

test('время суток: сложение с длительностью, полночь, отказ на чужой вопрос', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 400000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-clock-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    const php = `
      putenv('RITA_AUTOSYNC=off'); putenv('RITA_NET=off');
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open(':memory:'); $m->deploy();
      $c = new RitaClock($m);
      $out = [];
      foreach (json_decode($argv[1], true) as $text) {
        $r = $c->solve($text);
        $out[$text] = $r === null ? null : ['answer' => $r['answer'], 'steps' => $r['steps'], 'title' => $r['title']];
      }
      $think = new RitaThink($m, null);
      $real = $think->think('clock-test', $argv[2], ['now' => '12:30']);
      echo json_encode(['solves' => $out, 'real' => ['reply' => $real['reply'] ?? '', 'query' => $real['query'] ?? '']], JSON_UNESCAPED_UNICODE);`;
    const o = JSON.parse(execFileSync('php', ['-r', php, JSON.stringify(TEXTS), TEXTS[0]], {
      encoding: 'utf8', maxBuffer: 1 << 26,
      env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_NET: 'off', RITA_MEMORY_DIR: path.join(dir, 'memory') },
    }));
    const s = o.solves;

    // Сложение времени суток и длительности: 9:40 + 2 ч 35 мин = 12:15.
    assert.equal(s[TEXTS[0]].answer, 'Прибытие в 12:15.');
    assert.match(s[TEXTS[0]].title, /время/u);

    // Минуты складываются с переносом в часы: 7:10 + 1 ч 50 мин = 9:00.
    assert.equal(s[TEXTS[1]].answer, 'Прибытие в 9:00.');

    // Переход через полночь называется словом, а не теряется.
    assert.equal(s[TEXTS[2]].answer, 'Конец — 0:30 на следующий день.');

    // Время суток словами: «в 6 часов 30 минут» — тоже начало.
    assert.equal(s[TEXTS[3]].answer, 'Конец — 9:30.');

    // Вопрос не о времени суток — решатель не берётся (иначе он отвечал бы на любой вопрос с числом).
    assert.equal(s[TEXTS[4]], null);

    // Проверка обратным счётом есть в каждом ходе решения — без неё ответ не отдаётся.
    assert.ok(s[TEXTS[0]].steps.some((x) => /проверка/u.test(x)), 'в решении названа проверка обратным счётом');
    assert.match(s[TEXTS[0]].steps.at(-1), /12:15/u);

    // Настоящий вход мышления: ответ и ход решения в разговоре.
    assert.match(o.real.reply, /12:15/u);
    assert.match(o.real.reply, /9:40/u);
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});
