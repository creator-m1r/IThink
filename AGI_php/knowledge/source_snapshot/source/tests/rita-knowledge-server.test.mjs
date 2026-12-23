import test from 'node:test';
import assert from 'node:assert/strict';
import { spawn, execFileSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import net from 'node:net';
import { once } from 'node:events';
import { fileURLToPath } from 'node:url';

const root = fileURLToPath(new URL('../..', import.meta.url));

test('Публичный граф знаний через HTTP и базу данных', { timeout: 120000 }, async () => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-graph-'));
  const env = { ...process.env, MIR_ENV_FILE: path.join(temp, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1', MIR_DB_SQLITE_PATH: path.join(temp, 'mir.sqlite') };
  let server;
  try {
    execFileSync('php', ['scripts/db-migrate.php'], { cwd: root, env, stdio: 'ignore' });
    const listener = net.createServer();
    listener.listen(0, '127.0.0.1');
    await once(listener, 'listening');
    const port = listener.address().port;
    await new Promise((resolve) => listener.close(resolve));
    const base = `http://127.0.0.1:${port}`;
    server = spawn('php', ['-d', 'display_errors=0', '-S', `127.0.0.1:${port}`, '-t', '.', 'server/dev-router.php'], { cwd: root, env });
    for (let n = 0; n < 100 && !(await fetch(base + '/health').then((r) => r.ok).catch(() => false)); n++) await new Promise((r) => setTimeout(r, 50));
    const get = async (route) => { const r = await fetch(base + '/api/v1/rita/know' + route); return { status: r.status, body: await r.json() }; };

    const monet = await get('/monet');
    execFileSync('php', ['-r', `$db = new PDO('sqlite:' . getenv('MIR_DB_SQLITE_PATH')); $db->exec("INSERT INTO rita_entity (id, kind, title_ru) VALUES ('test_journal', 'book', 'Наука сегодня')"); $db->exec("INSERT INTO rita_book (id, title, genre, themes, plot) VALUES ('test_journal', 'Наука сегодня', 'журнал', 'физика', 'Обзор открытий.')");`], { cwd: root, env });
    assert.equal(monet.status, 200);
    assert.equal(monet.body.title_ru, 'Клод Моне');
    assert.equal(monet.body.facts.find((f) => f.predicate === 'born').object, '1840');
    assert.equal(monet.body.facts.find((f) => f.predicate === 'country').object, 'Франция');
    assert.ok(monet.body.outgoing.some((l) => l.rel === 'representative' && l.to_id === 'impressionism' && l.to_title_ru === 'Импрессионизм'));
    const neighbors = await get('/monet/neighbors');
    assert.equal(neighbors.status, 200);
    assert.ok(neighbors.body.some((n) => n.entity.id === 'impression_sunrise' && n.rel === 'author_of' && n.direction === 'outgoing'));
    const reverse = await get('/impression_sunrise/neighbors');
    assert.ok(reverse.body.some((n) => n.entity.id === 'monet' && n.rel === 'author_of' && n.direction === 'incoming' && n.facts.some((f) => f.predicate === 'born' && f.object === '1840')));
    const search = await get('?q=' + encodeURIComponent('МОЦ'));
    assert.equal(search.status, 200);
    assert.ok(search.body.some((e) => e.id === 'mozart' && e.title_ru === 'Вольфганг Амадей Моцарт'));
    assert.equal((await get('?q=')).body.length, 50);
    assert.equal((await get('/no_such_entity')).status, 404);
    assert.deepEqual((await get('/no_such_entity/neighbors')).body, []);
    const story = async (entity) => {
      const r = await fetch(base + '/api/v1/rita/story', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ entity }) });
      return { status: r.status, body: await r.json() };
    };
    const biography = await story('monet');
    assert.equal(biography.status, 200);
    for (const value of ['Моне', '1840', 'Франция', 'импрессионизм']) assert.ok(biography.body.text.toLowerCase().includes(value.toLowerCase()));
    assert.equal(biography.body.text, biography.body.sentences.join(' '));
    assert.ok(biography.body.source_facts.some((f) => f.predicate === 'born' && f.object === '1840'));
    assert.match(biography.body.text, /Родился в 1840 году/);
    const painting = await story('impression_sunrise');
    assert.equal(painting.status, 200);
    assert.match(painting.body.text, /1872/);
    assert.match(painting.body.text, /Автор: Клод Моне/);
    const movement = await story('impressionism');
    assert.equal(movement.status, 200);
    assert.match(movement.body.text, /Франция/);
    assert.match(movement.body.text, /1870–1890/);
    assert.match(movement.body.text, /Клод Моне/);
    assert.match((await story('morisot')).body.text, /Родилась в 1841 году/);
    assert.equal((await story('no_such_entity')).status, 404);
    const summary = async (kind, id) => {
      const r = await fetch(base + '/api/v1/rita/story/' + kind, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ [kind]: id }) });
      return { status: r.status, body: await r.json() };
    };
    const war = await summary('book', 'war_and_peace');
    assert.equal(war.status, 200);
    assert.deepEqual(war.body, {
      title: 'Война и мир', author: 'Лев Толстой', genre: 'роман', year: 1869, themes: 'война, семья, история',
      text: '«Война и мир» — роман Лев Толстой (1869 год). Судьбы нескольких дворянских семей переплетаются на фоне войн с Наполеоном. Андрей Болконский и Пьер Безухов ищут смысл жизни среди потерь и испытаний. Наташа Ростова переживает любовь и взросление. Вторжение в Россию меняет жизнь героев и страны. Темы: война, семья, история.',
    });
    const orwell = await summary('book', 'nineteen_eighty_four');
    assert.equal(orwell.status, 200);
    assert.match(orwell.body.text, /Оруэлл/);
    assert.match(orwell.body.text, /антиутопия/);
    assert.equal((await summary('book', 'no_such_book')).status, 404);
    const journal = await summary('journal', 'test_journal');
    assert.equal(journal.status, 200);
    assert.deepEqual(journal.body, { title: 'Наука сегодня', author: null, genre: 'журнал', year: null, themes: 'физика', text: '«Наука сегодня» — журнал. Обзор открытий. Темы: физика.' });
    assert.equal((await summary('journal', 'no_such_journal')).status, 404);
    const solve = async (input) => {
      const r = await fetch(base + '/api/v1/rita/solve', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(input) });
      return { status: r.status, body: await r.json() };
    };
    const arithmetic = await solve({ kind: 'arithmetic', expr: '2+3*4' });
    assert.equal(arithmetic.status, 200);
    assert.equal(arithmetic.body.value, 14);
    assert.ok(arithmetic.body.steps.length >= 2);
    const quadratic = await solve({ kind: 'equation', type: 'quadratic', a: 1, b: -3, c: 2 });
    assert.equal(quadratic.status, 200);
    assert.deepEqual(quadratic.body.roots, [2, 1]);
    assert.equal(quadratic.body.discriminant, 1);
    assert.ok(quadratic.body.steps.length >= 3);
    const circle = await solve({ kind: 'formula', id: 'area_circle', vars: { r: 5 } });
    assert.equal(circle.status, 200);
    assert.equal(circle.body.name_ru, 'Площадь круга');
    assert.ok(Math.abs(circle.body.result - Math.PI * 25) < 1e-10);
    assert.ok(circle.body.steps.some((step) => step.includes('r = 5')));
    const pythagorean = await solve({ kind: 'formula', id: 'pythagorean', vars: { a: 3, b: 4 } });
    assert.equal(pythagorean.status, 200);
    assert.equal(pythagorean.body.result, 5);
    const invalid = await solve({ kind: 'arithmetic', expr: '2+)' });
    assert.equal(invalid.status, 422);
    assert.ok(invalid.body.detail);
    assert.equal((await solve({ kind: 'formula', id: 'area_circle', vars: {} })).status, 422);
    assert.deepEqual((await solve({ kind: 'equation', type: 'linear', a: 2, b: -6 })).body.roots, [3]);
    assert.deepEqual((await solve({ kind: 'equation', type: 'quadratic', a: 1, b: 0, c: 1 })).body.roots, []);
    assert.equal((await solve({ kind: 'equation', type: 'linear', a: 0, b: 0 })).body.solution, 'any');
    assert.equal((await solve({ kind: 'equation', type: 'linear', a: 0, b: 1 })).body.solution, 'none');
    assert.deepEqual((await solve({ kind: 'equation', type: 'quadratic', a: 0, b: 2, c: -6 })).body.roots, [3]);
    assert.equal((await solve({ kind: 'arithmetic', expr: '1/0' })).status, 422);
    assert.equal((await solve({ kind: 'arithmetic', expr: '2^3^2' })).body.value, 512);
    assert.equal((await solve({ kind: 'arithmetic', expr: '(1+2)^2' })).body.value, 9);
    assert.equal((await solve({ kind: 'arithmetic', expr: 'sqrt(9)+sin(90)' })).body.value, 4);
    assert.equal((await solve({ kind: 'formula', id: 'ohms_law', vars: { I: 2, R: 3 } })).body.result, 6);
    const physicsCases = [
      [{ id: 'ohms_law', vars: { I: 2, R: 10 } }, 20, 'В', 'U=I*R'],
      [{ goal: 'kinetic_energy', vars: { m: 2, v: 3 } }, 9, 'Дж', 'E=m*v^2/2'],
      [{ goal: 'potential_energy', vars: { m: 1, h: 10 } }, 98.1, 'Дж', 'E=m*g*h'],
      [{ goal: 'newton2', vars: { m: 2, a: 5 } }, 10, 'Н', 'F=m*a'],
      [{ goal: 'density', vars: { m: 2700, V: 1 } }, 2700, 'кг/м³', 'rho=m/V'],
      [{ goal: 'power', vars: { U: 12, I: 2 } }, 24, 'Вт', 'P=U*I'],
      [{ goal: 'power', vars: { F: 3, v: 4 } }, 12, 'Вт', 'P=F*v'],
      [{ goal: 'weight', vars: { m: 2 } }, 19.62, 'Н', 'P=m*g'],
      [{ goal: 'speed', vars: { s: 20, t: 4 } }, 5, 'м/с', 'v=s/t'],
      [{ goal: 'work', vars: { F: 3, s: 4 } }, 12, 'Дж', 'A=F*s'],
      [{ goal: 'pressure', vars: { F: 20, S: 4 } }, 5, 'Па', 'p=F/S'],
      [{ id: 'gravity', vars: { m1: 2, m2: 3, r: 2 } }, 1.0011e-10, 'Н', 'F=G*m1*m2/r^2'],
    ];
    for (const [input, expected, units, formula] of physicsCases) {
      const response = await solve({ kind: 'physics', ...input });
      assert.equal(response.status, 200, formula);
      assert.ok(Math.abs(response.body.result - expected) <= Math.abs(expected) * 1e-12, formula);
      assert.equal(response.body.units, units);
      assert.equal(response.body.formula, formula);
      assert.ok(response.body.name_ru);
      assert.ok(response.body.steps.some((step) => step.includes('Подстановка:')));
      if (input.goal === 'potential_energy' || input.goal === 'weight') assert.ok(response.body.steps.some((step) => step.includes('g = 9.81')));
      if (input.id === 'gravity') assert.ok(response.body.steps.some((step) => step.includes('G = 6.674')));
    }
    assert.equal((await solve({ kind: 'physics', id: 'ohms_law', vars: { I: 2 } })).status, 422);
    assert.equal((await solve({ kind: 'physics', goal: 'density', vars: { m: 1, V: 0 } })).status, 422);
    assert.equal((await solve({ kind: 'physics', goal: 'newton2', vars: { m: 2, a: 5, x: 1 } })).status, 422);
    assert.equal((await solve({ kind: 'physics', id: 'area_circle', vars: { r: 1 } })).status, 404);
    const chemistryCases = [
      ['mole', { m: 12, M: 12 }, 1, 'моль'],
      ['mass_fraction', { m_sub: 10, m_total: 100 }, 10, '%'],
      ['molarity', { n: 0.5, V: 1 }, 0.5, 'моль/л'],
      ['dilution', { c1: 2, V1: 1, c2: 1 }, 2, 'л'],
      ['dilution', { V1: 1, c2: 1, V2: 2 }, 2, 'моль/л'],
      ['gas_law', { V: 0.0245, n: 1, T: 298 }, 8.314 * 298 / 0.0245, 'Па'],
      ['gas_law', { P: 101325, V: 0.0245, n: 1, T: 298 }, 101325 * 0.0245 / 298, 'Дж/(моль*К)'],
      ['thermal_exp', { a: 0.000012, l: 2, dt: 50 }, 0.0012, 'м'],
    ];
    for (const [goal, vars, expected, units] of chemistryCases) {
      const response = await solve({ kind: 'chemistry', goal, vars });
      assert.equal(response.status, 200, goal);
      assert.ok(Math.abs(response.body.result - expected) < 1e-9, goal);
      assert.equal(response.body.units, units);
      assert.ok(response.body.name_ru && response.body.formula);
      assert.ok(response.body.steps.some((step) => step.includes(units)));
      assert.ok(response.body.steps.some((step) => step.includes('Подстановка:')));
    }
    assert.equal((await solve({ kind: 'chemistry', goal: 'mole', vars: { m: 1, M: 0 } })).status, 422);
    assert.equal((await solve({ kind: 'chemistry', goal: 'dilution', vars: { c1: 2 } })).status, 422);
    assert.equal((await solve({ kind: 'chemistry', goal: 'gas_law', vars: { P: 1, V: 1, n: 1, T: 1, R: 8.314 } })).status, 422);
    assert.equal((await solve({ kind: 'chemistry', goal: 'molarity', vars: { n: 1, V: 1, x: 1 } })).status, 422);
    assert.match(circle.body.note, /любых наук/);
    const cases = [
      [{ shape: 'rect', a: 2, b: 3 }, { area: 6 }, { area: 'м²' }],
      [{ shape: 'square', a: 4 }, { area: 16 }, { area: 'м²' }],
      [{ shape: 'circle', r: 5 }, { area: Math.PI * 25, circumference: Math.PI * 10 }, { area: 'м²', circumference: 'м' }],
      [{ shape: 'circle', d: 10 }, { area: Math.PI * 25, circumference: Math.PI * 10 }, { area: 'м²', circumference: 'м' }],
      [{ shape: 'triangle', a: 6, h: 4 }, { area: 12 }, { area: 'м²' }],
      [{ shape: 'box', a: 2, b: 3, c: 4 }, { volume: 24 }, { volume: 'м³' }],
      [{ shape: 'cylinder', r: 2, h: 10 }, { volume: Math.PI * 40 }, { volume: 'м³' }],
      [{ shape: 'cylinder', d: 4, h: 10 }, { volume: Math.PI * 40 }, { volume: 'м³' }],
      [{ shape: 'sphere', r: 3 }, { volume: Math.PI * 36, surface: Math.PI * 36 }, { volume: 'м³', surface: 'м²' }],
      [{ shape: 'cone', r: 3, h: 4 }, { volume: Math.PI * 12 }, { volume: 'м³' }],
      [{ shape: 'pythagorean', a: 3, b: 4 }, { c: 5 }, { c: 'м' }],
    ];
    for (const [input, expected, units] of cases) {
      const response = await solve({ kind: 'geometry', ...input });
      assert.equal(response.status, 200, input.shape);
      assert.ok(response.body.name_ru);
      assert.deepEqual(Object.keys(response.body.result), Object.keys(expected));
      for (const [key, value] of Object.entries(expected)) assert.ok(Math.abs(response.body.result[key] - value) < 1e-10, `${input.shape}: ${key}`);
      assert.deepEqual(response.body.units, units);
      assert.ok(response.body.steps.some((step) => step.includes('Формула:')));
      if (input.d) assert.ok(response.body.steps.some (step => step.includes('r = d / 2') && step.includes(`= ${input.d / 2}`)));
    }
    for (const input of [{ shape: 'unknown' }, { shape: 'circle' }, { shape: 'circle', d: -10 }, { shape: 'box', a: 2, b: 0, c: 4 }, { shape: 'sphere', r: 'abc' }]) {
      assert.equal((await solve({ kind: 'geometry', ...input })).status, 422);
    }
  } finally {
    server?.kill();
    rmSync(temp, { recursive: true, force: true });
  }
});

test.todo('Поиск путей в графе: метод и маршрут не входят в задание этого этапа');
