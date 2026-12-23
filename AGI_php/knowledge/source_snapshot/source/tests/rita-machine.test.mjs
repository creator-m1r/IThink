// Минимальная машина Риты (Rita/docs/03-MACHINE.md): один проверочный набор Rita/machine/tests/base.json исполняют
// эталон на PHP (Rita/brain/knowledge/rules/RitaMachine.php) и проверочный интерпретатор на JavaScript (Rita/js/rita-machine.mjs).
// Проверяется: ожидаемые статусы, выходы, шаги и коды ошибок; побайтное совпадение результатов двух исполнителей
// (кроме текста пояснения ошибки); одинаковый канонический текст программ; примеры test/expect каждой программы;
// круговой разбор; одинаковые отказы загрузчика.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawn, spawnSync } from 'node:child_process';
import net from 'node:net';
import { once } from 'node:events';
import { mkdtempSync, readFileSync, readdirSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import { parseProgram, formatProgram, createMachine, createMemory } from '../js/rita-machine.mjs';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
const suiteFile = path.join(root, 'Rita/machine/tests/base.json');
const suite = JSON.parse(readFileSync(suiteFile, 'utf8'));
const programDir = path.join(root, 'Rita/machine/programs');
const texts = [...readdirSync(programDir).filter((f) => f.endsWith('.rmp')).sort().map((f) => readFileSync(path.join(programDir, f), 'utf8')), ...suite.programs];
const programs = texts.map(parseProgram);

const php = (() => {
  const r = spawnSync('php', [path.join(root, 'Rita/tests/rita-machine-run.php'), suiteFile], { encoding: 'utf8', maxBuffer: 64 * 1024 * 1024 });
  if (r.status !== 0) throw new Error(`PHP: ${r.stderr || r.stdout}`);
  return JSON.parse(r.stdout);
})();

const runJs = (c) => {
  const machine = createMachine(programs, createMemory(suite.memory));
  const r = machine.run(c.prog, c.input ?? {}, c.opts ?? {});
  if (c.memoryAfter) r.memory = machine.memory.tables();
  return r;
};

const withoutDetail = (r) => JSON.parse(JSON.stringify({ ...r, error: r.error ? { ...r.error, detail: undefined } : null }));

function checkExpect(id, got, expect) {
  for (const [k, v] of Object.entries(expect)) {
    if (k === 'error') for (const [ek, ev] of Object.entries(v)) assert.deepEqual(got.error?.[ek], ev, `${id}: error.${ek}`);
    else if (k === 'outputs') for (const [ok, ov] of Object.entries(v)) assert.deepEqual(got.outputs[ok], ov, `${id}: outputs.${ok}`);
    else assert.deepEqual(got[k], v, `${id}: ${k}`);
  }
}

test('проверочный набор: ожидания выполняются в JavaScript и PHP', () => {
  assert.ok(suite.cases.length >= 50, 'в наборе мало случаев');
  for (const c of suite.cases) {
    checkExpect(`JS ${c.id}`, runJs(c), c.expect);
    checkExpect(`PHP ${c.id}`, php.cases[c.id], c.expect);
  }
});

test('PHP и JavaScript дают побайтно одинаковый результат, число шагов, ячейки и след', () => {
  for (const c of suite.cases) {
    assert.deepEqual(withoutDetail(runJs(c)), withoutDetail(php.cases[c.id]), `расхождение исполнителей: ${c.id}`);
  }
  const traced = suite.cases.find((c) => c.opts?.trace);
  assert.ok(php.cases[traced.id].trace.length === php.cases[traced.id].steps, 'в следе — каждый шаг');
});

test('канонический текст программ одинаков в PHP и JavaScript, разбор круговой', () => {
  for (const p of programs) {
    const id = `${p.id}@${p.version}`;
    const text = formatProgram(p);
    assert.equal(text, php.formats[id], `канонический текст ${id}`);
    assert.equal(formatProgram(parseProgram(text)), text, `круговой разбор ${id}`);
  }
});

test('примеры test/expect каждой программы проходят', () => {
  const machine = createMachine(programs, createMemory(suite.memory));
  let n = 0;
  for (const p of programs) {
    for (const t of p.tests) {
      const r = machine.run(p.id, JSON.parse(t.input));
      assert.equal(r.status, 'ok', `${p.id} ${t.id}: ${r.error?.detail ?? ''}`);
      assert.deepEqual(r.outputs, { ...r.outputs, ...JSON.parse(t.expect) }, `${p.id} ${t.id}`);
      n++;
    }
  }
  assert.ok(n >= 20, 'примеров программ мало');
});

test('загрузчик отказывает одинаково: неизвестная команда, вызов без else, нет метки, литерал-приёмник и другие', () => {
  for (const [id, text] of Object.entries(suite.rejects)) {
    assert.throws(() => parseProgram(text), Error, `JS принял ${id}`);
    assert.equal(typeof php.rejects[id], 'string', `PHP принял ${id}`);
    let jsMessage = '';
    try { parseProgram(text); } catch (e) { jsMessage = e.message; }
    assert.equal(jsMessage, php.rejects[id], `текст отказа ${id}`);
  }
});

test('машина детерминирована: повторный прогон даёт тот же результат', () => {
  for (const c of suite.cases) assert.deepEqual(runJs(c), runJs(c), c.id);
});

test('программы из памяти мозга: развёртывание, словарь rita_lemma и rita_ending, след ячеек, закрытые личные таблицы', { timeout: 120000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-machine-db-'));
  try {
    const r = spawnSync('php', [path.join(root, 'Rita/tests/rita-machine-db.php'), path.join(dir, 'brain.sqlite')], { encoding: 'utf8', maxBuffer: 16 * 1024 * 1024 });
    assert.equal(r.status, 0, r.stderr || r.stdout);
    const out = JSON.parse(r.stdout);
    for (const id of ['math.mod@1', 'speak.count_form@1', 'speak.count_noun@1', 'word.split_ending@1']) assert.ok(out.programs.includes(id), `в памяти нет ${id}`);
    const text = out.runs.map((x) => x.outputs.text ?? null);
    assert.deepEqual(text.slice(0, 3), ['5 столов', '21 стол', '3 стола'], 'форма слова после числа по настоящему словарю');
    assert.equal(out.runs[3].error, 'unknown_lemma', 'незнакомое слово — отказ с причиной, а не догадка');
    assert.deepEqual(out.runs[4].outputs, { stem: 'стол', gram: 'gen_pl' });
    assert.deepEqual(out.trace[0].reads, ['rita_lemma:стол', 'rita_ending:noun_m/gen_pl'], 'след называет прочитанные ячейки');
    assert.deepEqual(out.private, { status: 'fail', error: 'E_ADDR' }, 'личная таблица закрыта');
    assert.equal(out.equivalence.checked, 2007);
    assert.deepEqual(out.equivalence.diff, [], 'таблица ветвлений speak.count_form и программа машины дают одну форму');
    assert.equal(out.call_missing, null, 'нет программы — мышление берёт прежний путь');
    const br = out.branch;
    assert.deepEqual(br.count_21, { kind: 'out', value: 'nom_sg', n: 1, machine: 'speak.count_form@1' }, 'строка таблицы зовёт программу');
    assert.deepEqual(br.count_none, { kind: 'out', value: 'gen_pl', n: 2, machine: null }, 'условие не выполнено — «иначе»');
    assert.deepEqual(br.count_bad, { kind: 'out', value: 'gen_pl', n: 2, machine: null }, 'вход не подошёл — следующая строка');
    assert.deepEqual(br.split, { kind: 'out', value: 'gen_pl', n: 1, machine: 'word.split_ending@1' }, 'выход по имени из pass');
    assert.deepEqual(br.split_fail, { kind: 'out', value: 'none', n: 2, machine: null }, 'программа не смогла — следующая строка');
    assert.deepEqual(br.missing, { kind: 'out', value: 'fallback', n: 2, machine: null }, 'программы нет — следующая строка');
    assert.ok(out.branch_reads.includes('rita_branch:t.machine_count@1#1') && out.branch_reads.includes('rita_mprog:speak.count_form@1'), 'в следе — строка таблицы и программа');
    assert.equal(out.branch_star, 'rejected', '«иначе» не может вести на программу');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('файл памяти Rita/kb/99-brain-machine.sql собран из текстов программ', () => {
  const r = spawnSync('php', [path.join(root, 'Rita/tools/machine-build.php'), '--check'], { encoding: 'utf8' });
  assert.equal(r.status, 0, r.stderr || r.stdout);
});

test('HTTP: GET /api/v1/rita/machine и POST /api/v1/rita/machine/run — программы памяти, пределы, отказы', { timeout: 120000 }, async () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-machine-http-'));
  const listener = net.createServer(); listener.listen(0, '127.0.0.1'); await once(listener, 'listening');
  const port = listener.address().port; await new Promise((r) => listener.close(r));
  const env = { ...process.env, MIR_ENV_FILE: path.join(dir, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1',
    MIR_DB_SQLITE_PATH: path.join(dir, 'mir.sqlite'), RITA_DB_DSN: 'sqlite:' + path.join(dir, 'brain.sqlite'), RITA_MEMORY_DIR: path.join(dir, 'memory') };
  const child = spawn('php', ['-d', 'display_errors=0', '-S', `127.0.0.1:${port}`, '-t', '.', 'server/dev-router.php'], { cwd: root, env, stdio: 'ignore' });
  const headers = { 'Content-Type': 'application/json', Accept: 'application/json', 'X-Requested-With': 'MIRApi' };
  const base = `http://127.0.0.1:${port}/api/v1/rita/machine`;
  const run = (body) => fetch(`${base}/run`, { method: 'POST', headers, body: JSON.stringify(body) });
  try {
    for (let i = 0; i < 50 && !(await fetch(`http://127.0.0.1:${port}/health`).then((r) => r.ok).catch(() => false)); i++) await new Promise((r) => setTimeout(r, 200));
    const list = await (await fetch(base, { headers })).json();
    assert.ok(list.programs.some((p) => p.id === 'speak.count_noun' && p.inputs.join(' ') === 'n:int lemma:str'), 'список программ');
    const r = await (await run({ prog: 'speak.count_noun', input: { n: 5, lemma: 'стол' } })).json();
    assert.equal(r.status, 'ok');
    assert.equal(r.outputs.text, '5 столов');
    assert.deepEqual(r.reads, ['rita_lemma:стол', 'rita_ending:noun_m/gen_pl']);
    const capped = await (await run({ prog: 'math.mod', input: { a: 9000000, b: 1 }, maxSteps: 5000000 })).json();
    assert.equal(capped.status, 'partial', 'гостю бюджет не больше 100 000 шагов');
    assert.equal(capped.steps, 100000);
    assert.equal((await run({ prog: 'нет', input: {} })).status, 422);
    assert.equal((await run({ prog: 'math.mod', input: 'x' })).status, 422);
    assert.equal((await fetch(base, { method: 'POST', headers, body: '{}' })).status, 405);
    const missing = await (await run({ prog: 'no.such', input: {} })).json();
    assert.equal(missing.error.code, 'E_LINK');
  } finally { child.kill(); rmSync(dir, { recursive: true, force: true }); }
});

test('мышление зовёт программу машины: форма после числа в живом ответе, адрес программы в следе', { timeout: 120000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-machine-think-'));
  try {
    const r = spawnSync('php', [path.join(root, 'Rita/tools/rita-chat.php'), `--db=${path.join(dir, 'brain.sqlite')}`, '--session=m', '--time=14:00', '--json', 'Сколько ножек у стола?'],
      { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') }, maxBuffer: 16 * 1024 * 1024 });
    assert.equal(r.status, 0, r.stderr);
    const out = JSON.parse(r.stdout);
    assert.match(out.reply, /^Обычно у стола 4 ножки\./);
    const speak = out.trace.find((s) => s.stage === 'speak');
    assert.ok(speak.reads.includes('rita_mprog:speak.count_form@1'), 'в следе — программа машины, выбравшая форму');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
