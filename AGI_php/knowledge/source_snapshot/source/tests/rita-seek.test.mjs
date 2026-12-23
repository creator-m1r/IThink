// Поиск решения вместо «не знаю» (RitaSeek, Rita/docs/70-SEEK-INSTEAD-OF-UNKNOWN.md, D-351r): страница → дополнительная
// память поиска → связи по оборотам-данным → сопоставление с картиной мира; у каждого варианта источник и цитата (И-18);
// тот же вход → тот же ход (И-19); ложь «часть содержит целое» отвергнута (И-16); база не меняется (И-20).
// Запуск: node --test Rita/tests/rita-seek.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('поиск: разложение страницы, проверки, источник, повторяемость, база прежняя', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 900000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-seek-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      require_once 'Rita/brain/reasoning/RitaSeek.php';
      $db = $argv[1]; $m = RitaMemory::open($db); $m->deploy(null, $argv[2]);
      $m->pdo->exec('PRAGMA wal_checkpoint(TRUNCATE)');
      $hash = function () use ($m) { $x = ''; foreach ($m->rows("SELECT name FROM sqlite_master WHERE type = 'table' ORDER BY name") as $t)
        foreach ($m->pdo->query('SELECT * FROM "' . $t['name'] . '"', PDO::FETCH_NUM) as $r) $x = md5($x . json_encode($r)); return $x; };
      // Разборщик текста (точный контур) при первом запуске создаёт свои таблицы-кэши — до отпечатка; дальше база не
      // должна меняться ни от разбора, ни от поиска.
      $reader = new RitaTextEntities($m); $reader->read('Кошка спит.');
      $before = $hash();
      $read = new RitaHypRead($m, $db);
      $text = 'Насос — машина, которая перемещает жидкость. Насос состоит из корпуса и вала. Вал состоит из насоса.';
      $page = ['source' => 'проба', 'title' => 'Насос', 'url' => 'https://example.org/pump', 'text' => $text];
      $run = function () use ($read, $m, $page, $reader) {
        $h = new RitaHypothesis($read, ':memory:', ['hops' => 1]);
        $s = new RitaSeek($h, $read, $reader);
        $sid = $h->open('t', ['obj:pump'], fn($a, $r, $b) => $a === 'obj:pump' && $r === 'has_part');
        return $s->seek($sid, 'Из чего состоит насос?', [$page]);
      };
      $r1 = $run(); $r2 = $run();
      $strip = fn($r) => json_encode([$r['answer'], $r['counts'], array_map(fn($t) => array_diff_key($t, ['page' => 1]), $r['trace'])]);
      $out = ['patterns' => count((new RitaSeek(new RitaHypothesis($read, ':memory:', ['hops' => 1]), $read, $reader))->patterns()),
        'answer' => array_map(fn($a) => [$a['subj'], $a['rel'], $a['obj'], $a['url'] !== '' && $a['quote'] !== ''], $r1['answer']),
        'facts' => array_map(fn($f) => [$f['subj'], $f['rel'], $f['obj'], $f['verdict']], $r1['facts']),
        'same' => $strip($r1) === $strip($r2), 'kb' => $hash() === $before,
        // П-70: незнание точного контура → что искать (тема и связь); знание — поиск не нужен.
        'unk' => RitaSeek::unknownOf(['claims' => [['kind' => 'no_relation', 'roles' => ['theme' => 'obj:byte'], 'values' => ['rel' => 'used_for'], 'status' => 'unknown'], ['kind' => 'offer', 'status' => 'known']]]),
        // И-17: формула примера — вариант, только если число воспроизведено и размерность сходится.
        'ex' => array_map(fn($e) => [$e['formula'], $e['verdict']], (new RitaSeek(new RitaHypothesis($read, ':memory:', ['hops' => 1]), $read, $reader))->examples(
          'Мощность: P = F·v; при F = 200 Н и v = 3 м/с P = 600 Вт. Неверно: N = F/v, при F = 200 Н, v = 3 м/с N = 600 Вт.')),
        'unk0' => RitaSeek::unknownOf(['claims' => [['kind' => 'has_part', 'roles' => ['theme' => 'obj:cat'], 'status' => 'derived']]])];
      echo json_encode($out, JSON_UNESCAPED_UNICODE);`;
    const o = JSON.parse(execFileSync('php', ['-d', 'memory_limit=3G', '-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8', maxBuffer: 1 << 26, env: { ...process.env, RITA_AUTOSYNC: 'off' } }));
    assert.ok(o.patterns >= 20, 'обороты — данные seek.pattern');
    const isA = o.answer.filter((a) => a[1] === 'is_a');
    assert.deepEqual(isA.map((a) => a[2]), ['obj:machine'], 'род — голова определения до придаточного: ' + JSON.stringify(o.facts));
    assert.ok(o.answer.some((a) => a[1] === 'has_part' && a[2] === 'obj:process_housing'), 'насос состоит из корпуса: ' + JSON.stringify(o.facts));
    // Страница сама себе противоречит («насос из вала» и «вал из насоса»), а о насосе в сеансе ничего не известно —
    // ни одна сторона спора не выдаётся молча.
    assert.ok(!o.answer.some((a) => a[0] === 'obj:shaft' && a[1] === 'has_part' && a[2] === 'obj:pump'), 'ложь не в ответе');
    assert.ok(o.answer.every((a) => a[3] === true), 'у каждого варианта источник и цитата');
    const lie = o.facts.find((f) => f[0] === 'obj:shaft' && f[1] === 'has_part' && f[2] === 'obj:pump');
    assert.ok(lie && lie[3] === 'rejected', 'ложь «вал состоит из насоса» отвергнута: ' + JSON.stringify(o.facts));
    assert.equal(o.same, true, 'тот же вход → тот же ход');
    assert.equal(o.kb, true, 'база не меняется');
    assert.deepEqual(o.unk, [{ subj: 'obj:byte', rel: 'used_for' }], 'незнание → что искать');
    assert.deepEqual(o.unk0, [], 'знание — поиск не нужен');
    assert.deepEqual(o.ex, [['P = F*v', 'variant'], ['N = F/v', 'rejected']], 'пример → расчёт: ' + JSON.stringify(o.ex));
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
