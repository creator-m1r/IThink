/**
 * Фикстура теста этапа 16: параллельный писатель в живую базу опыта.
 * Аргументы: <файл.sqlite> <файл-останова>. Пишет эпизод, попытку и исправление одной
 * транзакцией, пока не появится файл останова. Печатает ready после первой фиксации.
 */
import fs from 'node:fs';
import { DatabaseSync } from 'node:sqlite';

const file = process.argv[2];
const stop = process.argv[3];
if (!file || !stop) {
  console.error('Нужны файл базы и файл останова');
  process.exit(2);
}

const db = new DatabaseSync(file);
db.exec('PRAGMA busy_timeout = 5000');
db.exec('PRAGMA journal_mode = WAL');

const episode = db.prepare(`INSERT INTO episodes (at, source, provider, model, request, outcome, attempts, first_try)
  VALUES (?, 'auto', 'local', 'writer', ?, 'built', 1, 1)`);
const attempt = db.prepare(`INSERT INTO attempts (episode_id, n, class, category, error, reply, thinking, fixes)
  VALUES (?, 1, 'geometry', 'hole', NULL, '{}', NULL, 1)`);
const fix = db.prepare(`INSERT INTO fixes (episode_id, attempt_n, class, kind, op, from_value, to_value)
  VALUES (?, 1, 'geometry', 'hole', 'write', 'a', 'b')`);

let written = 0;
let announced = false;
while (!fs.existsSync(stop)) {
  try {
    db.exec('BEGIN IMMEDIATE');
    const info = episode.run(new Date().toISOString(), `parallel-${written + 1}`);
    const id = Number(info.lastInsertRowid);
    attempt.run(id);
    fix.run(id);
    db.exec('COMMIT');
    written++;
    if (!announced) {
      announced = true;
      process.stdout.write('ready\n');
    }
  } catch (error) {
    try { db.exec('ROLLBACK'); } catch {}
    if (!/busy|locked/i.test(String(error?.message ?? ''))) {
      console.error(error.message);
      process.exit(3);
    }
  }
  await new Promise((resolve) => setTimeout(resolve, 4));
}

try { db.close(); } catch {}
process.stdout.write(`written ${written}\n`);
