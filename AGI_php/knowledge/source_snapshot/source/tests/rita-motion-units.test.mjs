import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import { fillHelper } from '../tools/fill-client.mjs';

const skip = !spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite') && 'нет php с pdo_sqlite';
test('движение: согласование единиц и отказ от деления на ноль', { skip, timeout: 120000 }, async () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-motion-units-'));
  const h = fillHelper(path.join(dir, 'brain.sqlite'), { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: path.join(dir, 'memory') });
  try {
    const cases = [
      ['Машина едет со скоростью 60 километров в час. Сколько километров она проедет за 30 минут?', /Путь равен 30\s+километр/, /30 минут = 0,5 часа/],
      ['Машина едет со скоростью 3 километра в минуту. Сколько километров она проедет за 2 часа?', /Путь равен 360\s+километр/, /2 часа = 120 минут/],
      ['Машина едет со скоростью 60 километров в час. Сколько метров она проедет за 30 минут?', /Путь равен 30000 метров/, /30 километров = 30000 метров/],
      ['Машина едет со скоростью 500 метров в минуту. Сколько километров она проедет за 4 минуты?', /Путь равен 2 километра/, /2000 метров = 2 километра/],
      ['За сколько часов поезд проедет 1500 метров, если его скорость 3 километра в час?', /Времени понадобится 0,5 часа/, /1500 метров = 1,5 километра/],
      ['Какая скорость, если за 0 часов проехали 150 километров?', /ноль|нул[ьяею]|делить/i, null],
      ['Какая скорость, если за 3 часа проехали 150 километров?', /Скорость равна 50/, null],
    ];
    for (const [i, [text, answer, calculation]] of cases.entries()) {
      const r = await h('rita', { text, session: `motion${i}` });
      assert.match(r.reply, answer, text);
      if (calculation) assert.match(r.reply, calculation, text);
    }
  } finally { h.close(); rmSync(dir, { recursive: true, force: true }); }
});
