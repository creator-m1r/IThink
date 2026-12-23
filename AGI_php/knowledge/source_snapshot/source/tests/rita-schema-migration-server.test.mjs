// Миграция схемы реестра Риты (Rita/brain/infra/RitaSchema.php): настоящий PHP и SQLite.
// Проверяем чистую базу, существующую базу со старыми таблицами и записями, повторную миграцию (идемпотентность)
// и сохранность записей реестра и выученного слоя. Отдельно — живой серверный путь: GET/POST /registry/schema.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawn, execFileSync } from 'node:child_process';
import { mkdtempSync, rmSync, readFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { createHash } from 'node:crypto';
import path from 'node:path';
import net from 'node:net';
import { once } from 'node:events';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
const schemaFile = path.join(root, 'Rita/kb/00-schema.sql');
const schemaHash = createHash('sha256').update(readFileSync(schemaFile)).digest('hex');
const phpStr = (value) => "'" + String(value).replace(/\\/g, '\\\\').replace(/'/g, "\\'") + "'";
const freePort = async () => { const l = net.createServer(); l.listen(0, '127.0.0.1'); await once(l, 'listening'); const p = l.address().port; await new Promise((r) => l.close(r)); return p; };

function phpJson(env, dbPath, body) {
  const code = `$p = new PDO('sqlite:' . ${phpStr(dbPath)}); $p->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); ${body}`;
  const out = execFileSync('php', ['-r', code], { cwd: root, env, encoding: 'utf8' }).trim();
  return out === '' ? null : JSON.parse(out);
}

const migrate = (env) => execFileSync('php', ['scripts/db-migrate.php'], { cwd: root, env, encoding: 'utf8' });

test('миграция схемы реестра: чистая база, существующая база, повтор и сохранность', { timeout: 180000 }, async () => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-schema-'));
  const cleanDb = path.join(temp, 'clean.sqlite');
  const oldDb = path.join(temp, 'old.sqlite');
  const env = (db) => ({ ...process.env, MIR_ENV_FILE: path.join(temp, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '0', MIR_DB_SQLITE_PATH: db });
  let server;
  try {
    // ── Чистая база: миграция создаёт схему реестра и записывает ровно одну запись журнала.
    const cleanOut = migrate(env(cleanDb));
    assert.match(cleanOut, /rita\s+applied/, 'схема реестра применена на чистой базе');

    const clean = phpJson(env(cleanDb), cleanDb, `
      $tables = $p->query("SELECT name FROM sqlite_master WHERE type = 'table'")->fetchAll(PDO::FETCH_COLUMN);
      $journal = $p->query('SELECT version, name, hash, source, author FROM rita_schema_migration')->fetchAll(PDO::FETCH_ASSOC);
      $meta = $p->query("SELECT k, v FROM rita_meta WHERE k IN ('registry_schema_version', 'registry_schema_hash')")->fetchAll(PDO::FETCH_KEY_PAIR);
      echo json_encode(['tables' => $tables, 'journal' => $journal, 'meta' => $meta]);
    `);
    for (const table of ['rita_version', 'rita_version_link', 'rita_version_log', 'rita_manifest', 'rita_manifest_log',
      'rita_integrity_run', 'rita_integrity_item', 'rita_integrity_schedule', 'rita_schema_migration',
      'rita_weight_learn', 'rita_lexeme_learn', 'rita_product_learn']) {
      assert.ok(clean.tables.includes(table), `таблица ${table} создана на чистой базе`);
    }
    assert.equal(clean.journal.length, 1, 'одна запись журнала миграции');
    assert.equal(Number(clean.journal[0].version), 1);
    assert.equal(clean.journal[0].name, 'registry-schema');
    assert.equal(clean.journal[0].hash, schemaHash, 'hash схемы записан');
    assert.equal(clean.journal[0].source, 'Rita/kb/00-schema.sql');
    assert.equal(clean.journal[0].author, 'system:migration');
    assert.equal(clean.meta.registry_schema_version, '1');
    assert.equal(clean.meta.registry_schema_hash, schemaHash);

    // Повтор на чистой базе ничего не создаёт и не меняет.
    assert.match(migrate(env(cleanDb)), /rita\s+up-to-date/);
    const cleanAgain = phpJson(env(cleanDb), cleanDb, `echo json_encode(['journal' => (int)$p->query('SELECT COUNT(*) FROM rita_schema_migration')->fetchColumn()]);`);
    assert.equal(cleanAgain.journal, 1, 'повторная миграция не плодит записи журнала');

    // ── Существующая база: старые таблицы без новых колонок и с настоящими записями.
    phpJson(env(oldDb), oldDb, `
      $p->exec('CREATE TABLE rita_meta (k VARCHAR(40) PRIMARY KEY, v TEXT)');
      $p->exec("INSERT INTO rita_meta (k, v) VALUES ('kb_hash', 'old-kb-hash')");
      $p->exec('CREATE TABLE rita_weight_learn (feature VARCHAR(80) NOT NULL, target VARCHAR(40) NOT NULL, '
        . "scope VARCHAR(10) NOT NULL DEFAULT 'global', delta REAL NOT NULL, n INTEGER NOT NULL DEFAULT 0, at VARCHAR(40), "
        . 'PRIMARY KEY (feature, target, scope))');
      $p->exec('CREATE TABLE rita_lexeme_learn (form VARCHAR(60) NOT NULL, concept VARCHAR(40) NOT NULL, w REAL NOT NULL DEFAULT 1, '
        . "mode VARCHAR(8) NOT NULL DEFAULT 'stem', lang VARCHAR(4) NOT NULL DEFAULT 'ru', scope VARCHAR(10) NOT NULL DEFAULT 'global', "
        . 'at VARCHAR(40), PRIMARY KEY (form, concept, scope))');
      $p->exec('CREATE TABLE rita_product_learn (name VARCHAR(40) PRIMARY KEY, title_ru VARCHAR(80) NOT NULL, words TEXT NOT NULL, '
        . 'dims VARCHAR(20) NOT NULL, defaults TEXT NOT NULL, template TEXT NOT NULL, help_ru TEXT, base VARCHAR(40), '
        . "family VARCHAR(20), purpose TEXT, src VARCHAR(12) NOT NULL DEFAULT 'user', author VARCHAR(160), at VARCHAR(40) NOT NULL, "
        . "good INTEGER NOT NULL DEFAULT 0, bad INTEGER NOT NULL DEFAULT 0, confirms INTEGER NOT NULL DEFAULT 1, "
        . "status VARCHAR(12) NOT NULL DEFAULT 'new')");
      $p->exec('CREATE TABLE rita_version (id VARCHAR(60) PRIMARY KEY, kind VARCHAR(16) NOT NULL, name VARCHAR(160) NOT NULL, '
        . 'label VARCHAR(40) NOT NULL, state VARCHAR(16) NOT NULL, hash VARCHAR(64) NOT NULL, source VARCHAR(300) NOT NULL, '
        . 'author VARCHAR(160) NOT NULL, at VARCHAR(40) NOT NULL)');
      $p->exec("INSERT INTO rita_weight_learn (feature, target, scope, delta, n, at) VALUES ('cue:длина', 'slot:box.l', 'global', 0.25, 3, '2026-10-01T00:00:00Z')");
      $p->exec("INSERT INTO rita_lexeme_learn (form, concept, w, mode, lang, scope, at) VALUES ('опалуб', 'cmd:box', 1.5, 'stem', 'ru', 'global', '2026-10-02T00:00:00Z')");
      $p->exec("INSERT INTO rita_product_learn (name, title_ru, words, dims, defaults, template, src, author, at) "
        . "VALUES ('лежак', 'Лежак', 'лежак', 'L,W,H', 'L=2000;W=800;H=500', 'box 2000x800x500', 'user', 'Алиса', '2026-10-03T00:00:00Z')");
      $p->exec("INSERT INTO rita_version (id, kind, name, label, state, hash, source, author, at) "
        . "VALUES ('ver-old-1', 'algorithm', 'old-load', '1.0.0', 'active', 'deadbeef', 'src-old', 'Алиса', '2026-10-04T00:00:00Z')");
      echo json_encode(['ok' => true]);
    `);

    migrate(env(oldDb));
    const oldAfter = phpJson(env(oldDb), oldDb, `
      $version = $p->query("SELECT id, kind, name, hash, author FROM rita_version WHERE id = 'ver-old-1'")->fetch(PDO::FETCH_ASSOC);
      $columns = $p->query('PRAGMA table_info(rita_version)')->fetchAll(PDO::FETCH_COLUMN, 1);
      $weight = $p->query('SELECT feature, target, scope, delta, n FROM rita_weight_learn')->fetchAll(PDO::FETCH_ASSOC);
      $lexeme = $p->query('SELECT form, concept, w, mode, lang, scope FROM rita_lexeme_learn')->fetchAll(PDO::FETCH_ASSOC);
      $product = $p->query('SELECT name, author, template, status FROM rita_product_learn')->fetchAll(PDO::FETCH_ASSOC);
      $kb = $p->query("SELECT v FROM rita_meta WHERE k = 'kb_hash'")->fetchColumn();
      $journal = $p->query('SELECT version, hash, source FROM rita_schema_migration')->fetchAll(PDO::FETCH_ASSOC);
      $tables = $p->query("SELECT name FROM sqlite_master WHERE type = 'table'")->fetchAll(PDO::FETCH_COLUMN);
      echo json_encode(compact('version', 'columns', 'weight', 'lexeme', 'product', 'kb', 'journal', 'tables'));
    `);
    assert.ok(oldAfter.columns.includes('updated_at'), 'недостающая колонка updated_at добавлена');
    assert.deepEqual(oldAfter.version, { id: 'ver-old-1', kind: 'algorithm', name: 'old-load', hash: 'deadbeef', author: 'Алиса' }, 'запись реестра сохранена');
    assert.equal(oldAfter.weight.length, 1, 'выученные веса сохранены');
    assert.deepEqual(oldAfter.weight[0], { feature: 'cue:длина', target: 'slot:box.l', scope: 'global', delta: 0.25, n: 3 });
    assert.equal(oldAfter.lexeme[0].concept, 'cmd:box', 'выученные слова сохранены');
    assert.equal(oldAfter.product[0].name, 'лежак', 'выученное изделие сохранено');
    assert.equal(oldAfter.product[0].author, 'Алиса');
    assert.equal(oldAfter.kb, 'old-kb-hash', 'служебные данные rita_meta не затёрты');
    for (const table of ['rita_version_link', 'rita_version_log', 'rita_schema_migration']) {
      assert.ok(oldAfter.tables.includes(table), `недостающая таблица ${table} создана на существующей базе`);
    }
    assert.equal(oldAfter.journal.length, 1, 'миграция существующей базы записана в журнал');
    assert.equal(oldAfter.journal[0].hash, schemaHash);
    assert.equal(oldAfter.journal[0].source, 'Rita/kb/00-schema.sql');

    // Повтор на существующей базе: ни новых записей журнала, ни потери строк.
    migrate(env(oldDb));
    const oldAgain = phpJson(env(oldDb), oldDb, `
      echo json_encode([
        'journal' => (int)$p->query('SELECT COUNT(*) FROM rita_schema_migration')->fetchColumn(),
        'versions' => (int)$p->query('SELECT COUNT(*) FROM rita_version')->fetchColumn(),
        'weights' => (int)$p->query('SELECT COUNT(*) FROM rita_weight_learn')->fetchColumn(),
        'lexemes' => (int)$p->query('SELECT COUNT(*) FROM rita_lexeme_learn')->fetchColumn(),
        'products' => (int)$p->query('SELECT COUNT(*) FROM rita_product_learn')->fetchColumn(),
      ]);
    `);
    assert.deepEqual(oldAgain, { journal: 1, versions: 1, weights: 1, lexemes: 1, products: 1 }, 'повтор ничего не меняет');

    // ── Живой путь: состояние и применение через API (настоящий сервер и SQLite).
    const serverEnv = env(cleanDb);
    const adminEmail = `admin-schema-${Date.now()}@mir.test`, adminPassword = 'Admin-rita-123!';
    execFileSync('php', ['scripts/create-admin.php', `--email=${adminEmail}`, '--name=Администратор', '--roles=SUPER_ADMIN', `--password=${adminPassword}`], { cwd: root, env: serverEnv, stdio: 'ignore' });
    // Сбрасываем отметку применённой схемы: API должен сам догнать файл схемы.
    phpJson(serverEnv, cleanDb, `$p->exec("DELETE FROM rita_meta WHERE k IN ('registry_schema_version', 'registry_schema_hash')"); echo json_encode(['ok' => true]);`);

    const port = await freePort(); const base = `http://127.0.0.1:${port}`;
    server = spawn('php', ['-d', 'display_errors=0', '-S', `127.0.0.1:${port}`, '-t', '.', 'server/dev-router.php'], { cwd: root, env: serverEnv });
    for (let n = 0; n < 100 && !(await fetch(base + '/health').then((r) => r.ok).catch(() => false)); n++) await new Promise((r) => setTimeout(r, 50));
    const jar = {};
    const call = async (method, route, as, body) => {
      const url = base + '/api/v1' + route;
      const r = await fetch(url, { method, headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi', ...(as && jar[as] ? { Cookie: jar[as] } : {}) }, body: body !== undefined ? JSON.stringify(body) : undefined });
      const cookie = r.headers.get('set-cookie'); if (as && cookie && cookie.startsWith('mir_session=')) jar[as] = cookie.split(';')[0];
      const text = await r.text();
      return { status: r.status, body: text ? JSON.parse(text) : null };
    };

    assert.equal((await call('GET', '/rita/registry/schema', null)).status, 403, 'гость не видит схему');
    await call('POST', '/auth/register', 'vera', { name: 'Вера', email: `vera-schema-${Date.now()}@mir.test`, password: 'Rita-test-123!' });
    assert.equal((await call('GET', '/rita/registry/schema', 'vera')).status, 403, 'обычный человек не видит схему');
    await call('POST', '/auth/login', 'admin', { email: adminEmail, password: adminPassword });

    const api = await call('GET', '/rita/api', 'admin');
    assert.ok(api.body.routes.find((r) => r.method === 'GET' && r.path === '/rita/registry/schema'), 'чтение схемы описано в контракте');
    assert.ok(api.body.routes.find((r) => r.method === 'POST' && r.path === '/rita/registry/schema'), 'применение схемы описано в контракте');

    const pending = await call('GET', '/rita/registry/schema', 'admin');
    assert.equal(pending.status, 200);
    assert.equal(pending.body.format, 'rita-schema-status/1');
    assert.equal(pending.body.pending, true, 'сброшенная отметка — работа ожидает');
    assert.deepEqual(pending.body.tables.missing, []);
    assert.equal(pending.body.journal.entries, 1);
    assert.equal(typeof pending.body.learned.rita_weight_learn, 'number');

    const applied = await call('POST', '/rita/registry/schema', 'admin');
    assert.equal(applied.status, 200, JSON.stringify(applied.body));
    assert.equal(applied.body.format, 'rita-schema-migration/1');
    assert.equal(applied.body.hash, schemaHash);
    assert.equal(applied.body.journal.entries, 2, 'живое применение записано в журнал');
    assert.deepEqual(applied.body.from, { version: 0, hash: null });

    const after = await call('GET', '/rita/registry/schema', 'admin');
    assert.equal(after.body.pending, false, 'после применения схема актуальна');
    assert.equal(after.body.version, 1);
    assert.equal(after.body.appliedHash, schemaHash);

    const repeat = await call('POST', '/rita/registry/schema', 'admin');
    assert.equal(repeat.status, 200);
    assert.equal(repeat.body.changed, false, 'повтор через API идемпотентен');
    assert.equal(repeat.body.journal.entries, 2, 'повтор через API не добавляет запись журнала');

    const v2 = await fetch(base + '/api/v2/rita/registry/schema', { headers: { Cookie: jar.admin } });
    const v2body = await v2.json();
    assert.equal(v2.status, 200);
    assert.equal(v2body.apiVersion, '2', 'версия 2 только дополняет ответ');
    assert.equal(v2body.format, 'rita-schema-status/1');
  } finally {
    if (server) { server.kill('SIGTERM'); await once(server, 'exit').catch(() => {}); }
    rmSync(temp, { recursive: true, force: true });
  }
});
