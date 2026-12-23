// Слои мозга (Rita/brain/README.md, D-296r): слой файла — его папка; связи вверх, запись в таблицы знаний мимо
// загрузчика, рост длинных файлов и файлы без описания в README — ошибка. Старые нарушения — в базе
// Rita/contracts/layers-baseline.json, их число только убывает.
// Запуск: node --test Rita/tests/rita-layers.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';

test('слои мозга: новых нарушений нет', () => {
  const r = spawnSync('php', ['Rita/tools/layers.php', '--json'], { encoding: 'utf8' });
  const o = JSON.parse(r.stdout);
  for (const [kind, list] of Object.entries(o.new)) assert.deepEqual(list, Array.isArray(list) ? [] : {}, `${kind}: ${JSON.stringify(list)}`);
  assert.equal(r.status, 0);
});
