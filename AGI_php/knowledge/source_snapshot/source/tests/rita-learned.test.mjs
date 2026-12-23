// Ворота выученного (Rita/brain/knowledge/world/RitaLearned.php, D-300r): всё, что Рита узнаёт сама, идёт в картину мира
// только через ворота — с основанием, без статусов базы знаний, confirmed — только по закону или слову человека,
// удаление — только с защитой базовых строк; каждая запись — в журнале.
// Запуск: node --test Rita/tests/rita-learned.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('ворота выученного: основание, статусы, защита базы, журнал', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-learned-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    const php = `
      require 'Rita/brain/knowledge/world/RitaLearned.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $try = function (string $basis, string $sql, array $args) use ($m) { try { return RitaLearned::of($m, $basis)->write($sql, $args); } catch (InvalidArgumentException $e) { return 'отказ'; } };
      $rel = 'REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES (?, ?, ?, NULL, 1, ?, ?, ?)';
      $kbRow = $m->row("SELECT subj, rel, obj FROM rita_relation WHERE status = 'kb' LIMIT 1");
      echo json_encode([
        'told' => $try('told', $rel, ['obj:x1', 'is_a', 'obj:cat', 'given', 'dialog:t', 'r']),
        'asKb' => $try('told', $rel, ['obj:x2', 'is_a', 'obj:cat', 'kb', 'dialog:t', 'r']),
        'asWorld' => $try('self', $rel, ['obj:x3', 'is_a', 'obj:cat', 'self', 'world:biology/10', 'r']),
        'raiseSelf' => $try('self', $rel, ['obj:x4', 'is_a', 'obj:cat', 'confirmed', 'self:t', 'r']),
        'raiseLaw' => $try('law', $rel, ['obj:x5', 'is_a', 'obj:cat', 'confirmed', 'guess', 'r']),
        'raiseHuman' => $try('human', $rel, ['obj:x6', 'is_a', 'obj:cat', 'confirmed', 'dialog:t', 'r']),
        'deleteBare' => $try('human', 'DELETE FROM rita_relation WHERE subj = ? AND rel = ? AND obj = ?', array_values($kbRow)),
        'deleteGuarded' => $try('human', "DELETE FROM rita_relation WHERE subj = ? AND rel = ? AND obj = ? AND status <> 'kb'", array_values($kbRow)),
        'kbAlive' => (int)$m->value('SELECT COUNT(*) FROM rita_relation WHERE subj = ? AND rel = ? AND obj = ?', array_values($kbRow)),
        'otherTable' => $try('told', 'REPLACE INTO rita_order (tbl, version, n, key_name, dir) VALUES (?, 1, 1, ?, ?)', ['x', 'y', 'z']),
        'badBasis' => (function () use ($m) { try { RitaLearned::of($m, 'guessed'); return 'принято'; } catch (InvalidArgumentException $e) { return 'отказ'; } })(),
        'log' => $m->rows('SELECT basis, op, tbl, n FROM rita_learned_log ORDER BY rowid'),
      ], JSON_UNESCAPED_UNICODE);`;
    const o = JSON.parse(execFileSync('php', ['-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8', maxBuffer: 1 << 26, env: { ...process.env, RITA_AUTOSYNC: 'off' } }));
    assert.equal(o.told, 1, 'сказанное человеком пишется');
    assert.equal(o.asKb, 'отказ', 'статус базы знаний пишет только загрузчик');
    assert.equal(o.asWorld, 'отказ', 'источник world:… — только загрузчик');
    assert.equal(o.raiseSelf, 'отказ', 'самообучение не ставит confirmed');
    assert.equal(o.raiseLaw, 'отказ', 'закон готовит к переносу, но не переносит (П-246)');
    assert.equal(o.raiseHuman, 1, 'confirmed — только по основанию human');
    assert.equal(o.deleteBare, 'отказ', 'удаление без защиты базовых строк — отказ');
    assert.equal(o.deleteGuarded, 0, 'с защитой: базовая строка не удаляется');
    assert.equal(o.kbAlive, 1, 'базовое знание на месте');
    assert.equal(o.otherTable, 'отказ', 'ворота — только для картины мира');
    assert.equal(o.badBasis, 'отказ', 'неизвестное основание — отказ');
    assert.deepEqual(o.log.map((r) => `${r.basis}:${r.op}:${r.tbl}:${r.n}`), ['told:REPLACE:rita_relation:1', 'human:REPLACE:rita_relation:1', 'human:DELETE:rita_relation:0'], 'журнал — каждая прошедшая запись');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
