// Продолжение счёта в разговоре (E-186r): «а если прибавить ещё восемь?», «а теперь умножь на два» — действие над
// прежним ответом, а не новая задача. Правила — строки mathseq.chain (Rita/kb/99-brain-mathalgo.sql); ответ пересчёта
// масштаба («в два раза больше») тоже становится числом разговора.
// Запуск: node --test Rita/tests/rita-math-chain.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import { fillHelper } from '../tools/fill-client.mjs';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const skip = !hasPhp && 'нет php с pdo_sqlite';

/** Один разговор: сеанс запоминается, помощник держит базу между репликами. */
function talk() {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-chain-'));
  const env = { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') };
  const h = fillHelper(path.join(dir, 'brain.sqlite'), env);
  return {
    say: async (text, session = 'chain') => (await h('rita', { text, session })).reply,
    done: () => { h.close(); rmSync(dir, { recursive: true, force: true }); },
  };
}

test('продолжение счёта: «а если прибавить…» и «а теперь…» считают от прежнего ответа', { skip, timeout: 300000 }, async () => {
  const t = talk();
  try {
    assert.equal(await t.say('Сколько будет двадцать три плюс девятнадцать?'), '23 + 19 = 42.');
    assert.equal(await t.say('А если прибавить ещё восемь?'), 'Получится 50. Решение: 42 + 8 = 50.');
    assert.equal(await t.say('А если отнять двенадцать?'), 'Получится 38. Решение: 50 − 12 = 38.');
    assert.equal(await t.say('А теперь умножь на два'), 'Получится 76. Решение: 38 · 2 = 76.');
  } finally { t.done(); }
});

test('пересчёт масштаба — тоже число разговора: продолжение идёт от него', { skip, timeout: 300000 }, async () => {
  const t = talk();
  try {
    assert.equal(await t.say('Сколько будет двадцать три плюс девятнадцать?'), '23 + 19 = 42.');
    assert.equal(await t.say('А если в два раза больше?'), 'Тогда будет 84.');
    assert.equal(await t.say('А если прибавить ещё восемь?'), 'Получится 92. Решение: 84 + 8 = 92.');
  } finally { t.done(); }
});

test('«а если» без действия над числом не превращается в счёт', { skip, timeout: 300000 }, async () => {
  const t = talk();
  try {
    assert.equal(await t.say('Сколько будет двадцать три плюс девятнадцать?'), '23 + 19 = 42.');
    const r = await t.say('А если пойдёт дождь?');
    assert.ok(!/Решение:/.test(r), `продолжением счёта ответ не стал: ${r}`);
  } finally { t.done(); }
});
