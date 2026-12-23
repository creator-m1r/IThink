// Автообнаружение обработчиков Риты (Rita/brain/api/RitaHandlers.php): read-only инвентаризация публичных
// методов доверенных классов через reflection. Найденное — только кандидаты: не публикуется и не исполняется.
// Проверка: ответ админского GET /api/v1/rita/handlers совпадает с настоящим reflection; приватные методы
// и выдуманные имена не попадают; гостю и обычному человеку — 403, запись — 404.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawn, execFileSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import net from 'node:net';
import { once } from 'node:events';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
const freePort = async () => { const l = net.createServer(); l.listen(0, '127.0.0.1'); await once(l, 'listening'); const p = l.address().port; await new Promise((r) => l.close(r)); return p; };

const reflectionCode = `
require_once $argv[1] . 'Rita/brain/api/RitaEngineRouter.php';
$classes = ['RitaEngineer', 'RitaExpression', 'RitaMind', 'RitaEngine', 'RitaTasks'];
$out = [];
foreach ($classes as $name) {
    $ref = new ReflectionClass($name);
    $out[$name] = [];
    foreach ($ref->getMethods() as $method) {
        $out[$name][$method->getName()] = [
            'visibility' => $method->isPublic() ? 'public' : ($method->isProtected() ? 'protected' : 'private'),
            'static' => $method->isStatic(),
        ];
    }
}
echo json_encode($out, JSON_UNESCAPED_UNICODE);
`;

test('реестр обработчиков: публичные методы доверенных классов — только кандидаты', { timeout: 120000 }, async () => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-handlers-'));
  const env = { ...process.env, MIR_ENV_FILE: path.join(temp, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1', MIR_DB_SQLITE_PATH: path.join(temp, 'mir.sqlite') };
  let server;
  try {
    execFileSync('php', ['scripts/db-migrate.php'], { cwd: root, env, stdio: 'ignore' });
    const adminEmail = `admin-${Date.now()}@mir.test`, adminPassword = 'Admin-rita-123!';
    execFileSync('php', ['scripts/create-admin.php', `--email=${adminEmail}`, '--name=Администратор', '--roles=SUPER_ADMIN', `--password=${adminPassword}`], { cwd: root, env, stdio: 'ignore' });
    const port = await freePort(); const base = `http://127.0.0.1:${port}`;
    server = spawn('php', ['-d', 'display_errors=0', '-S', `127.0.0.1:${port}`, '-t', '.', 'server/dev-router.php'], { cwd: root, env });
    for (let n = 0; n < 100 && !(await fetch(base + '/health').then((r) => r.ok).catch(() => false)); n++) await new Promise((r) => setTimeout(r, 50));
    const jar = {};
    const request = async (method, route, as, body) => {
      const r = await fetch(base + '/api/v1' + route, { method, headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi', ...(as && jar[as] ? { Cookie: jar[as] } : {}) }, body: body ? JSON.stringify(body) : undefined });
      const cookie = r.headers.get('set-cookie'); if (as && cookie && cookie.startsWith('mir_session=')) jar[as] = cookie.split(';')[0];
      return { status: r.status, body: await r.json().catch(() => null), cache: r.headers.get('cache-control') };
    };

    // Только администратору; гостю и обычному человеку — 403; запись запрещена.
    assert.equal((await request('GET', '/rita/handlers')).status, 403);
    await request('POST', '/auth/register', 'vera', { name: 'Вера', email: `vera-${Date.now()}@mir.test`, password: 'Rita-test-123!' });
    assert.equal((await request('GET', '/rita/handlers', 'vera')).status, 403);
    await request('POST', '/auth/login', 'admin', { email: adminEmail, password: adminPassword });
    assert.equal((await request('POST', '/rita/handlers', 'admin', {})).status, 404, 'реестр только для чтения');
    const res = await request('GET', '/rita/handlers', 'admin');
    assert.equal(res.status, 200);
    assert.equal(res.cache, 'no-store');
    const inv = res.body;

    // Снимок инвентаризации: read-only, ничего не опубликовано, все найденные методы — кандидаты.
    assert.equal(inv.format, 'rita-handlers/1');
    assert.equal(inv.source, 'reflection');
    assert.equal(inv.readOnly, true);
    assert.equal(inv.published, false);
    assert.equal(inv.registeredCount, 0);
    const names = inv.classes.map((c) => c.class);
    assert.deepEqual(names, ['RitaEngineer', 'RitaExpression', 'RitaMind', 'RitaEngine', 'RitaTasks']);
    assert.equal(inv.candidateCount, inv.classes.reduce((n, c) => n + c.methods.length, 0));
    assert.ok(inv.candidateCount > 0);
    for (const c of inv.classes) {
      assert.equal(c.methodCount, c.methods.length, c.class);
      assert.ok(!c.file.startsWith('/'), 'путь — относительно корня');
      for (const m of c.methods) {
        assert.equal(m.visibility, 'public', `${c.class}::${m.name}`);
        assert.equal(m.status, 'candidate', `${c.class}::${m.name}`);
        assert.equal(m.registered, false, `${c.class}::${m.name}`);
        assert.equal(typeof m.signature, 'string');
        assert.ok(m.signature.startsWith(m.name + '('), m.signature);
      }
    }

    // Фактические публичные методы (raw reflection) — ровно то, что отдал сервер; приватные и выдуманные — нет.
    const raw = JSON.parse(execFileSync('php', ['-r', reflectionCode, '--', root], { encoding: 'utf8' }));
    for (const c of inv.classes) {
      const actual = raw[c.class];
      assert.ok(actual, c.class);
      const publicNames = Object.entries(actual).filter(([, v]) => v.visibility === 'public').map(([k]) => k).sort();
      assert.deepEqual(c.methods.map((m) => m.name).sort(), publicNames, `${c.class}: состав публичных методов`);
      const listed = new Set(c.methods.map((m) => m.name));
      for (const [m, v] of Object.entries(actual)) if (v.visibility !== 'public') assert.ok(!listed.has(m), `${c.class}::${m} — не публичный, в реестр не попадает`);
      for (const m of c.methods) assert.equal(m.static, actual[m.name].static, `${c.class}::${m.name}: статический`);
    }
    assert.ok(Object.values(raw.RitaEngineer).some((v) => v.visibility === 'private'), 'у класса есть приватные методы — проверка не пустая');
    assert.ok(Object.values(raw.RitaExpression).some((v) => v.visibility === 'private'));

    const engineer = inv.classes.find((c) => c.class === 'RitaEngineer');
    const methods = new Map(engineer.methods.map((m) => [m.name, m]));
    assert.ok(methods.has('assess'));
    assert.ok(methods.has('beam'));
    assert.equal(methods.get('assess').static, false);
    assert.equal(methods.get('beam').static, true);
    assert.equal(methods.get('assess').signature, 'assess(array $in): array');
    assert.equal(methods.get('beam').signature, 'beam(array $in): array');
    for (const absent of ['bad', 'kv', 'resolve', 'once', 'r3', 'fill', 'graph', 'notARealHandler']) assert.ok(!methods.has(absent), absent);
    const expression = inv.classes.find((c) => c.class === 'RitaExpression');
    const exp = new Map(expression.methods.map((m) => [m.name, m]));
    assert.equal(exp.get('evaluate').static, true);
    assert.equal(exp.get('names').static, true);
    assert.equal(exp.get('evaluate').signature, 'evaluate(string $src, array $vars = array(0)): float');
    for (const absent of ['sum', 'product', 'atom', 'call', 'tab', 'finite']) assert.ok(!exp.has(absent), absent);
  } finally {
    server?.kill();
    rmSync(temp, { recursive: true, force: true });
  }
});
