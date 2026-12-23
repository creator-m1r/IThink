// Сверка утверждений: рамка вопроса-проверки, числа словами, равенство, событие, умение, признак (D-502m).
// Причины — аудит разумности 2026-11-15 (Rita/docs/85-AUDIT-REASON-2026-11-15.md, L-309m, E-201m).
// Запуск: node --test Rita/tests/rita-verify-claims.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

const CLAIMS = [
  'Правда ли, что вода кипит при ста градусах?',
  'Вода замерзает при 100 градусах',
  'Два плюс два равно четырём?',
  'Два плюс два равно пяти',
  'Солнце вращается вокруг Земли',
  'Земля обращается вокруг Солнца',
  'Вода мокрая',
  'Пингвин летает',
  'Пингвин не летает',
  'Страус летает',
  'Птица летает',
  'Собака лает',
  'Кит — рыба',
  'Кошка спит',
];

test('сверка утверждений: рамка, числа словами, равенство, событие, умение, признак', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 400000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-verify-claims-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    const php = `
      putenv('RITA_AUTOSYNC=off'); putenv('RITA_NET=off');
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open(':memory:'); $m->deploy();
      $w = new RitaWord($m); $world = new RitaWorld($m, new RitaTrace());
      $v = new RitaVerifyClaim($m, $world, $w, new RitaTrace());
      $out = [];
      foreach (json_decode($argv[1], true) as $text) {
        $r = $v->verify($text);
        $out[$text] = $r === null ? null : ['kind' => $r['kind'], 'verdict' => $r['verdict'], 'answer' => $r['answer'], 'proof' => $r['proof']];
      }
      $think = new RitaThink($m, null);
      $legs = $think->think('legs-human', 'Сколько ног у человека?', ['now' => '12:30']);
      $spider = $think->think('legs-spider', 'Сколько лап у паука?', ['now' => '12:30']);
      echo json_encode(['claims' => $out, 'legs' => $legs['reply'] ?? '', 'spider' => $spider['reply'] ?? ''], JSON_UNESCAPED_UNICODE);`;
    const o = JSON.parse(execFileSync('php', ['-r', php, JSON.stringify(CLAIMS)], {
      encoding: 'utf8', maxBuffer: 1 << 26,
      env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_NET: 'off', RITA_MEMORY_DIR: path.join(dir, 'memory') },
    }));
    const c = o.claims;

    // Рамка вопроса-проверки снята, число словами прочитано: «ста градусах» → 100.
    assert.equal(c[CLAIMS[0]].kind, 'phase');
    assert.equal(c[CLAIMS[0]].verdict, 'agree');
    assert.match(c[CLAIMS[0]].answer, /100/u);

    // Фазовая точка: ложное число — доказательное возражение с настоящим значением.
    assert.equal(c[CLAIMS[1]].verdict, 'object');
    assert.match(c[CLAIMS[1]].answer, /0 °C/u);

    // Равенство: подтверждение и возражение с посчитанным итогом.
    assert.equal(c[CLAIMS[2]].kind, 'equal');
    assert.equal(c[CLAIMS[2]].verdict, 'agree');
    assert.match(c[CLAIMS[2]].answer, /— это 4/u);
    assert.equal(c[CLAIMS[3]].verdict, 'object');
    // Названное число называется числом, а не падежом собеседника: «равно пяти» → «а не 5».
    assert.match(c[CLAIMS[3]].answer, /— это 4, а не 5/u);

    // Событие: перевёрнутое утверждение опровергается записью о Земле и Солнце, прямое — подтверждается.
    assert.equal(c[CLAIMS[4]].kind, 'event');
    assert.equal(c[CLAIMS[4]].verdict, 'object');
    assert.match(c[CLAIMS[4]].answer, /наоборот/u);
    assert.match(c[CLAIMS[4]].proof[0], /rita_event:ev:earth_orbits/u);
    assert.equal(c[CLAIMS[5]].verdict, 'agree');

    // Признак-свойство и умение с исключением из рода.
    assert.equal(c[CLAIMS[6]].kind, 'prop');
    assert.equal(c[CLAIMS[6]].verdict, 'agree');
    assert.equal(c[CLAIMS[7]].kind, 'can');
    assert.equal(c[CLAIMS[7]].verdict, 'object');
    assert.match(c[CLAIMS[7]].answer, /не умеет летать/u);
    assert.equal(c[CLAIMS[8]].verdict, 'agree');
    assert.equal(c[CLAIMS[9]].verdict, 'object');
    assert.equal(c[CLAIMS[10]].verdict, 'agree');
    assert.equal(c[CLAIMS[11]].verdict, 'agree');

    // Таксономия — прежний слой: кит не рыба.
    assert.equal(c[CLAIMS[12]].kind, 'isa');
    assert.equal(c[CLAIMS[12]].verdict, 'object');

    // Не утверждение о мире — сверка не берётся (обычный путь мышления).
    assert.equal(c[CLAIMS[13]], null);

    // Число частей: «ноги» находят и лапы, и ножки; у паука восемь ног.
    assert.match(o.legs, /2/u);
    assert.doesNotMatch(o.legs, /ролей/u);
    assert.match(o.spider, /8/u);
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});
