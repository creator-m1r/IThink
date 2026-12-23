// Понятие по всей фразе (RitaWorld::findByPhrase, E-98): «микроволновая печь» — понятие, хотя «печь» читается и как
// глагол; имя понятия совпадает со словами фразы полностью (признаки, главное слово, хвост); без хвоста — вторая
// попытка; два подходящих понятия — нет ответа. Понятия — свои, на своей SQLite.
// Запуск: node --test Rita/tests/rita-phrase.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('понятие по всей фразе: все разборы слов, полное имя, хвост, многозначность', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 600000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-phrase-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $c = fn($id, $mods, $head, $tail = '') => $m->exec("REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev) VALUES (?, 'object', ?, ?, ?, 'f', 'kb', 'test', 'kb')", [$id, $head, $mods, $tail]);
      $c('obj:t_oven', 'тестовый', 'печь');
      $c('obj:t_sound', 'тестовый', 'звук', 'речь:gen_sg');
      $c('obj:t_twin_a', 'двойной', 'шар'); $c('obj:t_twin_b', 'двойной', 'шар');
      $c('obj:t_expr', 'тестогенный', 'экспрессия');
      $w = new RitaWorld($m, new RitaTrace()); $word = new RitaWord($m);
      $alts = fn(string ...$ws) => array_map(fn($x) => array_merge([$x], array_values(array_unique(array_column($word->analyze($x), 'lemma')))), $ws);
      echo json_encode([
        'oven' => $w->findByPhrase($alts('тестовая', 'печь')),
        'oven_order' => $w->findByPhrase($alts('печь', 'тестовая')),
        'sound_full' => $w->findByPhrase($alts('тестовый', 'звук', 'речи')),
        'sound_short' => $w->findByPhrase($alts('тестовый', 'звук')),
        'extra_word' => $w->findByPhrase($alts('большая', 'тестовая', 'печь')),
        'twin' => $w->findByPhrase($alts('двойной', 'шар')),
        'one_word' => $w->findByPhrase($alts('печь')),
        'syn' => $w->findByPhrase([['экспрессия', 'экспрессия'], ['тестогена', 'тестоген']], fn($l) => $l === 'тестогенный' ? 'тестоген' : null),
        'syn_off' => $w->findByPhrase([['экспрессия', 'экспрессия'], ['тестогена', 'тестоген']]),
      ], JSON_UNESCAPED_UNICODE);`;
    const out = JSON.parse(execFileSync('php', ['-d', 'memory_limit=2G', '-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory')], { encoding: 'utf8', maxBuffer: 1 << 26, env: { ...process.env, RITA_AUTOSYNC: 'off' } }));
    assert.equal(out.oven, 'obj:t_oven', '«печь» — и глагол, и существительное: годится любой разбор');
    assert.equal(out.oven_order, 'obj:t_oven');
    assert.equal(out.sound_full, 'obj:t_sound');
    assert.equal(out.sound_short, 'obj:t_sound', 'без хвоста — вторая попытка');
    assert.equal(out.extra_word, null, 'лишнее слово — не это понятие');
    assert.equal(out.twin, null, 'два понятия с одним именем — нет ответа');
    assert.equal(out.one_word, null, 'одно слово — обычный путь, не поиск по фразе');
    assert.equal(out.syn, 'obj:t_expr', '«экспрессия гена» — «генная экспрессия» по основе прилагательного');
    assert.equal(out.syn_off, null);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
