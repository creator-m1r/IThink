// Сквозная запись выученного: база (SQLite или MySQL) ⇄ файлы SQL общей памяти (RitaMemory::exec → автовыгрузка, deploy → загрузка;
// Rita/memory/README.md, D-242p). Всё на временных каталогах и SQLite; MySQL идёт тем же кодом (RitaMemory работает через PDO).
// Запуск: node --test Rita/tests/memory-autosync.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { existsSync, mkdtempSync, readFileSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const skip = !hasPhp && 'нет php с pdo_sqlite';

/** Один процесс «машины»: развернуть базу, выполнить PHP-код, завершиться (при завершении — автовыгрузка). */
function machine(dir, name, code, extraEnv = {}) {
  const env = { ...process.env, RITA_MEMORY_ROOT: path.join(dir, 'root'), RITA_MACHINE: name, ...extraEnv };
  delete env.RITA_MEMORY_DIR; delete env.RITA_AUTOSYNC;
  Object.assign(env, extraEnv);
  const php = `require "Rita/brain/infra/RitaMemory.php"; $m = RitaMemory::open(${JSON.stringify(path.join(dir, name + '.sqlite'))}); $m->deploy(); ${code}`;
  const r = spawnSync('php', ['-r', php], { encoding: 'utf8', env });
  assert.equal(r.status, 0, r.stderr + r.stdout);
  return r.stdout.trim();
}
const word = (w) => `$m->exec("INSERT INTO rita_learn (kind, text, lemma, context, suggest, domain, status, seen, first_at, last_at, source) VALUES ('word', '${w}', '${w}', 'c', 's', NULL, 'new', 1, 'now', 'now', 'test')");`;
const has = (m, w) => `echo $m->value("SELECT COUNT(*) FROM rita_learn WHERE kind = 'word' AND text = '${w}'");`;

test('запись выученного через RitaMemory::exec сразу попадает и в базу, и в файл SQL своей машины', { skip, timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'autosync-'));
  try {
    machine(dir, 'm-a', word('тестослово'), { RITA_AUTOSYNC: '1' });
    const f = path.join(dir, 'root', 'm-a', '30-learned-text.sql');
    assert.ok(existsSync(f), 'файл своей машины создан при завершении процесса');
    assert.match(readFileSync(f, 'utf8'), /REPLACE INTO rita_learn \(kind, text, .*\) VALUES \('word', 'тестослово'/);
    const manifest = JSON.parse(readFileSync(path.join(dir, 'root', 'm-a', 'MANIFEST.json'), 'utf8'));
    assert.equal(manifest.machine, 'm-a');
    assert.equal(manifest.format, 'rita-memory/1');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('другая машина после развёртывания получает выученное первой (файлы → база), а своё пишет только в свою папку', { skip, timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'autosync-'));
  try {
    machine(dir, 'm-a', word('первоеслово'), { RITA_AUTOSYNC: '1' });
    const seen = machine(dir, 'm-b', has('m', 'первоеслово') + word('второеслово'), { RITA_AUTOSYNC: '1' });
    assert.equal(seen, '1', 'слово машины A есть в базе машины B после развёртывания');
    const b = readFileSync(path.join(dir, 'root', 'm-b', '30-learned-text.sql'), 'utf8');
    assert.match(b, /второеслово/);
    assert.ok(!/первоеслово/.test(b), 'чужое знание обратно не выгружается');
    // Круг замкнулся: машина A после новой загрузки видит слово B.
    assert.equal(machine(dir, 'm-a', has('m', 'второеслово'), { RITA_AUTOSYNC: '1' }), '1');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('режим выключен и чужая папка памяти (каталог тестов): в общую память репозитория ничего не пишется', { skip, timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'autosync-'));
  try {
    machine(dir, 'm-off', word('невыгружать'), { RITA_AUTOSYNC: '0' });
    assert.ok(!existsSync(path.join(dir, 'root', 'm-off')), 'RITA_AUTOSYNC=0 — файлов нет');
    machine(dir, 'm-tmp', word('невыгружать2'), { RITA_MEMORY_DIR: path.join(dir, 'private') });
    assert.ok(!existsSync(path.join(dir, 'root', 'm-tmp')), 'временный RITA_MEMORY_DIR вне Rita/var — режим выключен');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('таблицы вне выученного не запускают выгрузку; долгий процесс выгружает по интервалу, не на каждую запись', { skip, timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'autosync-'));
  try {
    machine(dir, 'm-wm', `$m->exec("REPLACE INTO rita_wm (session, id, kind, turn, body, ring, expires) VALUES ('s', 'x', 'focus', 1, 'b', 0, 'session')");`, { RITA_AUTOSYNC: '1' });
    assert.ok(!existsSync(path.join(dir, 'root', 'm-wm', 'MANIFEST.json')), 'рабочая память сеанса — не выученное');
    // Интервал большой: первая запись выгружается сразу (ещё ни разу не выгружали), вторая — при завершении процесса.
    machine(dir, 'm-iv', word('одно') + word('два'), { RITA_AUTOSYNC: '1', RITA_SYNC_EVERY: '3600' });
    const f = readFileSync(path.join(dir, 'root', 'm-iv', '30-learned-text.sql'), 'utf8');
    assert.ok(/'одно'/.test(f) && /'два'/.test(f), 'обе записи — в файле после завершения');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('рабочая папка git — та же машина, что и основная: имя берётся из основной папки репозитория', { skip }, () => {
  const r = spawnSync('php', ['-r', 'require "Rita/brain/infra/RitaMemory.php"; echo RitaMemory::machine();'], { encoding: 'utf8', env: { ...process.env, RITA_MACHINE: '' } });
  assert.match(r.stdout.trim(), /^[a-z0-9][a-z0-9-]{0,39}$/);
});

test('сказанное в разговоре (given из dialog:*) остаётся на своей машине, выученное — общее (В-5, E-69)', { skip, timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'autosync-given-'));
  const concept = (id, status, src) => `$m->exec("REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source) VALUES ('${id}', 'object', '${id.slice(4)}', '', '', 'm', '${status}', '${src}')");`;
  const seen = (id) => `echo $m->value("SELECT COUNT(*) FROM rita_concept WHERE id = '${id}'");`;
  try {
    machine(dir, 'm-a', concept('new:сказанноеслово', 'given', 'dialog:s1:1') + concept('new:выученноеслово', 'confirmed', 'self:book'), { RITA_AUTOSYNC: '1' });
    assert.ok(existsSync(path.join(dir, 'root', 'm-a', '25-session.sql')), 'сказанное — отдельным файлом');
    assert.match(readFileSync(path.join(dir, 'root', 'm-a', '25-session.sql'), 'utf8'), /сказанноеслово/);
    assert.doesNotMatch(readFileSync(path.join(dir, 'root', 'm-a', '20-learned-world.sql'), 'utf8'), /сказанноеслово/);
    assert.equal(machine(dir, 'm-b', seen('new:сказанноеслово')), '0', 'другая машина не берёт сказанное в чужом разговоре');
    assert.equal(machine(dir, 'm-b', seen('new:выученноеслово')), '1', 'выученное — общее');
    assert.equal(machine(dir, 'm-a', seen('new:сказанноеслово')), '1', 'своя машина помнит свой разговор');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
