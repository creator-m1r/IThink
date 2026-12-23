import { test } from 'node:test';
import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const think = (text) => JSON.parse(execFileSync('php', ['Rita/tools/code.php', 'think', text, '--db=:memory:', '--json'], {
  encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off' }, timeout: 120000,
}));

for (const text of [
  'Журнал измерений: датчик, значение, температура, порог, дата',
  'Учёт измерения: датчики, значения, температуры, пороги, даты',
  'Реестр измерений: датчика, значение, температура, порог, датой',
  'Список измерений: датчиков, значение, температура, порог, дату',
]) {
  test(`разбор и схема: ${text}`, () => {
    const { understood, plan } = think(text);
    assert.equal(understood.entity.id, 'measurement');
    assert.deepEqual(Object.fromEntries(understood.fields.map(({ name, type }) => [name, type])), {
      sensor: 'str', value: 'float', temperature: 'float', threshold: 'float', date: 'str',
    });
    assert.match(plan.static['sql/schema.sqlite.sql'], /"value" REAL/);
    assert.match(plan.static['sql/schema.sqlite.sql'], /"temperature" REAL/);
    assert.match(plan.static['sql/schema.sqlite.sql'], /"threshold" REAL/);
  });
}

test('датчик как предмет учёта не превращается в дату', () => {
  const { understood } = think('Реестр датчиков: дата, значение');
  assert.equal(understood.entity.id, 'sensor');
  assert.deepEqual(understood.fields.map(({ name, type }) => [name, type]), [['date', 'str'], ['value', 'float']]);
});

test('повторное развёртывание заменяет старую широкую основу даты, сохраняя обучение человека', () => {
  const php = String.raw`
    require 'Rita/brain/competences/code/src/RitaCode.php';
    $mem = RitaMemory::open(':memory:');
    $code = new RitaCode($mem);
    $mem->exec("REPLACE INTO rc_code_word (stem, kind, target, type, weight, source) VALUES (?, ?, ?, ?, ?, ?)", ['дат', 'field', 'date', 'str', 8, 'kb']);
    $mem->exec("REPLACE INTO rc_code_word (stem, kind, target, type, weight, source) VALUES (?, ?, ?, ?, ?, ?)", ['дат', 'field', 'human_word', 'str', 3, 'human']);
    RitaCompetence::deploy($mem, 'code.program', true);
    echo json_encode($mem->rows("SELECT stem, kind, target, source FROM rc_code_word WHERE stem = ? ORDER BY target", ['дат']), JSON_UNESCAPED_UNICODE);
  `;
  const rows = JSON.parse(execFileSync('php', ['-r', php], { encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off' }, timeout: 120000 }));
  assert.deepEqual(rows, [{ stem: 'дат', kind: 'field', target: 'human_word', source: 'human' }]);
});

test('существующая база обновляет старый словарь после перезапуска без принудительного развёртывания', () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-code-upgrade-'));
  const db = path.join(dir, 'brain.sqlite');
  const env = { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: path.join(dir, 'memory') };
  const setup = String.raw`
    require 'Rita/brain/competences/code/src/RitaCode.php';
    $mem = RitaMemory::open($argv[1]); new RitaCode($mem);
    $mem->exec('REPLACE INTO rc_code_word (stem, kind, target, type, weight, source) VALUES (?, ?, ?, ?, ?, ?)', ['дат', 'field', 'date', 'str', 8, 'kb']);
    $mem->exec('REPLACE INTO rc_code_word (stem, kind, target, type, weight, source) VALUES (?, ?, ?, ?, ?, ?)', ['дат', 'field', 'human_word', 'str', 3, 'human']);
    $key = 'comp:' . substr(sha1('code.program:Rita/brain/competences/code/kb/60-words.sql'), 0, 30);
    $mem->exec('REPLACE INTO rita_meta (k, v) VALUES (?, ?)', [$key, 'previous-version']);
  `;
  const reopen = String.raw`
    require 'Rita/brain/competences/code/src/RitaCode.php';
    $mem = RitaMemory::open($argv[1]); new RitaCode($mem);
    echo json_encode($mem->rows('SELECT stem, kind, target, source FROM rc_code_word WHERE stem = ? ORDER BY target', ['дат']), JSON_UNESCAPED_UNICODE);
  `;
  try {
    execFileSync('php', ['-r', setup, db], { encoding: 'utf8', env, timeout: 120000 });
    const rows = JSON.parse(execFileSync('php', ['-r', reopen, db], { encoding: 'utf8', env, timeout: 120000 }));
    assert.deepEqual(rows, [{ stem: 'дат', kind: 'field', target: 'human_word', source: 'human' }]);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test.todo('фильтрация измерений по числовому порогу исполняется в созданной программе: генератора операции пока нет');
