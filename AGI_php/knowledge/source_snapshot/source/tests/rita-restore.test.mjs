// Восстановление смысла предложения (RitaRestore, Rita/docs/46-RESTORE.md): неразборчивое слово — ближайшее по
// написанию в контексте; пропуск после предлога — в нужном падеже; три уровня весов — автор главнее Риты, решение на
// весах одной Риты помечено «проверить».
// Запуск: node --test Rita/tests/rita-restore.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('восстановление: опечатка, падеж после предлога, уровни весов', { skip: !hasPhp && 'нет php', timeout: 600000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-restore-'));
  const db = path.join(dir, 'brain.sqlite'); const corpus = path.join(dir, 'corpus.sqlite');
  const env = { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') };
  const run = (...a) => JSON.parse(execFileSync('php', ['Rita/tools/restore.php', '--json', `--db=${db}`, `--corpus=${corpus}`, ...a], { encoding: 'utf8', env, maxBuffer: 1 << 24 }));
  try {
    const typo = run('Утром кошка пьёт тёплое молкоо.');
    assert.equal(typo.slots[0].kind, 'garbled');
    assert.equal(typo.slots[0].candidates[0].text, 'молоко', JSON.stringify(typo.slots[0]));
    assert.equal(typo.slots[0].weights, 'author', 'без выученного решают веса автора');
    assert.equal(typo.slots[0].check, false);

    const prep = run('Мальчик долго смотрел в _.');
    assert.equal(prep.slots[0].situation, 'end/prep');
    assert.ok(prep.slots[0].candidates.some((c) => c.why.some((w) => w.startsWith('V3'))), JSON.stringify(prep.slots[0]));

    // Веса уровня «Рита» для ситуации — решение помечено «проверить»; вес автора той же ситуации главнее.
    const php = (code) => execFileSync('php', ['-r', `$p = new PDO('sqlite:' . $argv[1]); ${code}`, db], { encoding: 'utf8' });
    php(`$p->exec("INSERT INTO rita_restore_weights (situation, name, tier, value, source) VALUES ('garbled/plain', 'edit', 'rita', 0.5, 'self:restore')");`);
    const rita = run('Утром кошка пьёт тёплое молкоо.');
    assert.equal(rita.slots[0].weights, 'rita'); assert.equal(rita.slots[0].check, true);
    php(`$p->exec("INSERT INTO rita_restore_weights (situation, name, tier, value, source) VALUES ('garbled/plain', 'edit', 'author', 1.6, 'author:тест')");`);
    const author = run('Утром кошка пьёт тёплое молкоо.');
    assert.equal(author.slots[0].weights, 'author'); assert.equal(author.slots[0].check, false);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
