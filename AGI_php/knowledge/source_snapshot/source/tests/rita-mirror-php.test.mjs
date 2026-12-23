// Профильные серверные проверки зеркала памяти и алгоритмов.
// Раньше эти файлы проверялись только `php -l`; здесь они действительно исполняются.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import { readdirSync } from 'node:fs';
import path from 'node:path';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);

test('серверные PHP-проверки зеркала исполняются и проходят', { timeout: 120000 }, () => {
  const files = readdirSync(path.join(root, 'Rita/tests'))
    .filter((file) => file.startsWith('rita-mirror') && file.endsWith('.test.php'))
    .sort();
  assert.ok(files.length >= 8, `профильных PHP-проверок слишком мало: ${files.join(', ')}`);
  for (const file of files) {
    const result = spawnSync('php', [path.join('Rita/tests', file)], { cwd: root, encoding: 'utf8' });
    const details = `${result.stdout || ''}${result.stderr || ''}`.trim();
    assert.equal(result.status, 0, `${file}: ${details || 'нет вывода'}`);
  }
});
