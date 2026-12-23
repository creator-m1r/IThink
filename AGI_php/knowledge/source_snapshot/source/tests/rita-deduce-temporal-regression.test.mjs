// Различие времени посылки и условия: проверка через действительный вход мышления.
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import { fillHelper } from '../tools/fill-client.mjs';

const skip = !spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite') && 'нет php с pdo_sqlite';

test('будущее условие не подтверждается прошлым событием', { skip, timeout: 120000 }, async () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-deduce-time-'));
  const h = fillHelper(path.join(dir, 'brain.sqlite'), { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: path.join(dir, 'memory') });
  try {
    for (const [i, text] of [
      'Если человек пойдёт в лес, то человек найдёт грибы. Человек шёл в лес. Найдёт ли человек грибы?',
      'Если человек пойдёт в лес, то человек найдёт грибы. Человек шёл в лес. Нашёл ли человек грибы?',
    ].entries()) {
      const r = await h('rita', { text, session: `tense-${i}` });
      assert.equal(r.reply, 'Из сказанного это не следует.', text);
    }
    const unrelated = await h('rita', { text: 'Если идёт дождь, то земля мокрая. Дует ветер. Мокрая ли земля?', session: 'unrelated' });
    assert.equal(unrelated.reply, 'Из сказанного это не следует.');
  } finally { h.close(); rmSync(dir, { recursive: true, force: true }); }
});
