// Контрфактика разговора (D-504m, пункт 6 аудита 85): «Что будет, если съесть луну?» — не определение слова, а
// проверка возможности действия по роду предмета (hypo.need) и честный отказ, когда правила нет.
// Запуск: node --test Rita/tests/rita-hypothetical.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

const TEXTS = [
  'Что будет, если съесть луну?',
  'Что будет, если съесть камень?',
  'Что будет, если съесть яблоко?',
  'Что будет, если сломать стол?',
  'Что будет, если убрать у стола ножки?',
];

test('контрфактика: невозможность по роду, возможность, честный отказ', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 400000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-hypo-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    const php = `
      putenv('RITA_AUTOSYNC=off'); putenv('RITA_NET=off');
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open(':memory:'); $m->deploy();
      $v = RitaVerifyClaim::make($m);
      $out = [];
      foreach (json_decode($argv[1], true) as $text) {
        $h = $v->hypothetical($text);
        $out[$text] = $h === null ? null : ['verdict' => $h['verdict'], 'answer' => $h['answer'], 'claim' => $h['claim'], 'proof' => $h['proof']];
      }
      $think = new RitaThink($m, null);
      $real = $think->think('hypo-test', $argv[2], ['now' => '12:30']);
      $other = $think->think('hypo-test-2', $argv[3], ['now' => '12:30']);
      echo json_encode(['hypo' => $out, 'real' => ['reply' => $real['reply'] ?? '', 'query' => $real['query'] ?? ''],
        'known' => ['reply' => $other['reply'] ?? '', 'query' => $other['query'] ?? '']], JSON_UNESCAPED_UNICODE);`;
    const o = JSON.parse(execFileSync('php', ['-r', php, JSON.stringify(TEXTS), TEXTS[0], TEXTS[4]], {
      encoding: 'utf8', maxBuffer: 1 << 26,
      env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_NET: 'off', RITA_MEMORY_DIR: path.join(dir, 'memory') },
    }));
    const h = o.hypo;

    // Действие требует пищи, а луна — тело: невозможно, и названо почему.
    assert.equal(h[TEXTS[0]].verdict, 'impossible');
    assert.match(h[TEXTS[0]].answer, /невозможно/u);
    assert.match(h[TEXTS[0]].answer, /луна/u);
    assert.match(h[TEXTS[0]].answer, /не еда/u);
    assert.equal(h[TEXTS[0]].claim.act, 'act:eat');
    assert.equal(h[TEXTS[0]].claim.need, 'obj:food');
    assert.ok(h[TEXTS[0]].proof.length > 0, 'основание — запись рода');

    // Камень — минерал, а не пища: тот же ход, другое понятие.
    assert.equal(h[TEXTS[1]].verdict, 'impossible');
    assert.match(h[TEXTS[1]].answer, /не еда/u);
    assert.match(String(h[TEXTS[1]].proof.join(' ')), /obj:stone/u);

    // Род подходит: действие возможно, но следствия в картине мира нет — сказано честно.
    assert.equal(h[TEXTS[2]].verdict, 'possible');
    assert.match(h[TEXTS[2]].answer, /возможно/u);
    assert.match(h[TEXTS[2]].answer, /не знаю/u);

    // Действия нет в картине мира: не определение слова, а честный отказ.
    assert.equal(h[TEXTS[3]].verdict, 'unknown');
    assert.match(h[TEXTS[3]].answer, /не знаю/u);

    // В разговоре невозможное действие — ответ о невозможности, а не рассказ о Луне.
    assert.match(o.real.reply, /невозможно/u);
    assert.doesNotMatch(o.real.reply, /Луна — это тело/u);
    assert.equal(o.real.query, 'hypo');

    // Знакомое действие не перехвачено: «убрать ножки» по-прежнему отвечает своим ходом.
    assert.notEqual(o.known.query, 'hypo');
    assert.match(o.known.reply, /стол/u);
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
});
