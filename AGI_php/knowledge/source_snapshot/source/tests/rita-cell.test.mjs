// Режим редактирования (Rita/docs/15-TRACE.md, раздел 6): нашли в следе ячейку — исправили — перезапустили ответы,
// которые её читали — отменили. Всё через Rita/tools/rita-cell.php на отдельной памяти SQLite.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import { mkdtempSync, readFileSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
const A = 'rita_relation:obj:table|has_part|obj:leg';

test('ячейка из следа: показать, исправить, повторить ответ, отменить; журнал и отказы', { timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-cell-'));
  const db = path.join(dir, 'brain.sqlite');
  const env = { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') };
  const php = (file, args) => spawnSync('php', [path.join(root, file), `--db=${db}`, ...args], { cwd: root, encoding: 'utf8', env, maxBuffer: 16 * 1024 * 1024 });
  const cell = (...args) => { const r = php('Rita/tools/rita-cell.php', args); assert.equal(r.status, 0, r.stderr); return JSON.parse(r.stdout); };
  const fails = (...args) => { const r = php('Rita/tools/rita-cell.php', args); assert.notEqual(r.status, 0, `принято: ${args.join(' ')}`); return r.stderr; };
  const sql = (q) => spawnSync('php', ['-r', `$p = new PDO('sqlite:${db}'); echo json_encode($p->query("${q}")->fetchAll(PDO::FETCH_NUM));`], { encoding: 'utf8' }).stdout;
  try {
    const chat = php('Rita/tools/rita-chat.php', ['--session=s1', '--time=14:00', 'Сколько ножек у стола?']);
    assert.match(chat.stdout, /Обычно у стола 4 ножки\./);

    const shown = cell('show', A);
    assert.equal(shown.row.qty, 4);
    assert.deepEqual(shown.key, { subj: 'obj:table', rel: 'has_part', obj: 'obj:leg' });
    assert.equal(shown.readers.length, 1, 'ответ, который читал ячейку');
    assert.equal(shown.readers[0].input, 'Сколько ножек у стола?');
    assert.ok(shown.sources.some((s) => s.startsWith('Rita/kb/82-brain-world.sql:')), 'где строка в SQL-ветке');

    const edit = cell('edit', A, 'qty=3', '--reason=у этого стола три ножки', '--author=test', '--replay');
    assert.deepEqual(edit.before, { qty: 4 });
    assert.match(edit.replay[0].after, /^Обычно у стола 3 ножки\./, 'повтор на исправленной памяти');
    assert.equal(edit.replay[0].same, false);
    assert.equal(sql("SELECT COUNT(*) FROM rita_episode"), '[[1]]', 'повтор ничего не записал в память');
    assert.match(php('Rita/tools/rita-chat.php', ['--session=s2', '--time=14:00', 'Сколько ножек у стола?']).stdout, /Обычно у стола 3 ножки\./, 'новый разговор видит правку');

    // Правка ушла в выгрузку памяти и переживает развёртывание: чистая база с той же папкой видит qty = 3.
    const edits = readFileSync(path.join(dir, 'memory', '40-edits.sql'), 'utf8');
    assert.match(edits, /UPDATE rita_relation SET qty = 3 WHERE subj = 'obj:table' AND rel = 'has_part' AND obj = 'obj:leg';/);
    const fresh = (name) => JSON.parse(spawnSync('php', [path.join(root, 'Rita/tools/rita-cell.php'), `--db=${path.join(dir, name)}`, 'show', A],
      { cwd: root, encoding: 'utf8', env, maxBuffer: 16 * 1024 * 1024 }).stdout);
    assert.equal(fresh('fresh1.sqlite').row.qty, 3, 'правка переехала на чистую машину');

    const undo = cell('undo', edit.rev, '--author=test', '--replay');
    assert.deepEqual(undo.after, { qty: 4 });
    assert.equal(undo.replay[0].same, true, 'после отмены — прежний ответ');
    const log = cell('log', A).changes;
    assert.equal(log.length, 2);
    assert.deepEqual([log[0].before_v, log[0].after_v, log[0].reason, log[0].author], ['4', '3', 'у этого стола три ножки', 'test']);
    assert.equal(log[1].undo_of, edit.rev);
    assert.ok(log[1].rev > log[0].rev, 'номера правок растут');
    assert.doesNotMatch(readFileSync(path.join(dir, 'memory', '40-edits.sql'), 'utf8'), /^UPDATE /m, 'отменённая правка не перебивает файл kb');
    assert.equal(fresh('fresh2.sqlite').row.qty, 4, 'после отмены чистая машина видит значение из kb');

    assert.match(fails('undo', edit.rev), /уже отменена/);
    assert.match(fails('edit', A, 'qty=2'), /причина/);
    assert.match(fails('edit', A, 'subj=obj:chair', '--reason=x'), /часть ключа/);
    assert.match(fails('edit', A, 'nope=1', '--reason=x'), /нет поля/);
    assert.match(fails('show', 'rita_episode:s1|1'), /личная или служебная/);
    assert.match(fails('show', 'rita_relation:obj:table|has_part'), /ключ из 3 частей/);
    assert.match(fails('show', 'rita_relation:obj:table|has_part|obj:wing'), /нет/);
    assert.match(fails('show', 'стол'), /не адрес/);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
