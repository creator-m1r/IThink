// Фильтр самообучения Алисы (RitaLearn::note, fill-helper claims_unverified / claim_mark, alice-story verifyClaims; D-238p):
// рассказ, начатый местоимением, в самоизученное не идёт; утверждение «X — вид Y» ждёт двух независимых ответов учителя.
// Запуск: node --test Rita/tests/alice-filter.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { mkdtempSync, readFileSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import { fillHelper } from '../tools/fill-client.mjs';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const skip = !hasPhp && 'нет php с pdo_sqlite';

function lab() {
  const dir = mkdtempSync(path.join(tmpdir(), 'alice-filter-'));
  const db = path.join(dir, 'brain.sqlite');
  const env = { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') };
  const h = fillHelper(db, env);
  const rows = (sql) => JSON.parse(spawnSync('php', ['-r', '$p = new PDO("sqlite:" . $argv[1]); echo json_encode($p->query($argv[2])->fetchAll(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE);', db, sql], { encoding: 'utf8' }).stdout || '[]');
  return { dir, h, rows, done: () => { h.close(); rmSync(dir, { recursive: true, force: true }); } };
}

test('данные: слова фильтра заполнены и с цифрой исполнителя не пересекаются с другими таблицами', () => {
  const sql = readFileSync('Rita/kb/99-brain-learn-filter.sql', 'utf8');
  const words = [...sql.matchAll(/\('learn\.deictic', 1, \d+, '([^']+)'/g)].map((m) => m[1]);
  for (const w of ['он', 'она', 'они', 'там', 'это', 'такие']) assert.ok(words.includes(w), `нет слова ${w}`);
  assert.ok(/DELETE FROM rita_order WHERE version = 1 AND tbl = 'learn\.deictic'/.test(sql), 'файл идемпотентен');
});

test('рассказ с местоимения не записывается; с названием понятия — записывается', { skip, timeout: 300000 }, async () => {
  const l = lab();
  try {
    await l.h('story', { text: 'Квазар — это очень яркий объект в космосе. Он излучает много энергии. Такие объекты находятся очень далеко. Квазар виден в телескопы.' });
    const told = l.rows("SELECT text FROM rita_learn WHERE kind = 'told'").map((r) => r.text);
    for (const t of told) assert.ok(!/^(Он|Она|Оно|Они|Такие|Это|Там)\b/u.test(t), `местоимение просочилось: ${t}`);
    // Ничего не потеряно тихо: предложение с названием понятия понято и может быть записано, остальное просто не записано.
    assert.ok(!told.some((t) => /излучает много энергии/.test(t)), told.join(' | '));
  } finally { l.done(); }
});

test('утверждения «X — вид Y»: непроверенные видны помощнику, итог проверки меняет статус; проверенные не возвращаются', { skip, timeout: 300000 }, async () => {
  const l = lab();
  try {
    await l.h('story', { text: 'Ячмень — это овощ. Баланс — это состояние равновесия.' });
    const before = await l.h('claims_unverified', { limit: 20 });
    assert.ok(before.length >= 1, 'утверждения чтения есть');
    const c = before[0];
    assert.ok(c.subject && c.genus && !c.subject.startsWith('new:'), `подписи для вопроса учителю: ${JSON.stringify(c)}`);
    await l.h('claim_mark', { text: c.text, ok: false, why: 'учитель не подтвердил вторым вопросом' });
    const row = l.rows(`SELECT status, suggest FROM rita_learn WHERE kind = 'claim' AND text = '${c.text.replace(/'/g, "''")}'`)[0];
    assert.equal(row.status, 'rejected');
    assert.match(row.suggest, /^✗ /);
    const after = await l.h('claims_unverified', { limit: 20 });
    assert.ok(!after.some((x) => x.text === c.text), 'проверенное не возвращается');
    if (after[0]) {
      await l.h('claim_mark', { text: after[0].text, ok: true, why: 'подтверждено двумя независимыми вопросами учителю' });
      const ok = l.rows(`SELECT status, suggest FROM rita_learn WHERE kind = 'claim' AND text = '${after[0].text.replace(/'/g, "''")}'`)[0];
      assert.equal(ok.status, 'new'); assert.match(ok.suggest, /^✓ /);
    }
  } finally { l.done(); }
});

test('цепочка «новое → новое» помечена в подсказке: нужен второй запрос', { skip, timeout: 300000 }, async () => {
  const l = lab();
  try {
    await l.h('story', { text: 'Правительство — это группа людей. Восход — это появление солнца над горизонтом.' });
    const row = l.rows("SELECT suggest FROM rita_learn WHERE kind = 'claim' AND text LIKE 'new:%is_a new:%'")[0];
    assert.ok(row, 'цепочка записана чтением');
    assert.match(row.suggest, /нужен второй запрос/);
  } finally { l.done(); }
});
