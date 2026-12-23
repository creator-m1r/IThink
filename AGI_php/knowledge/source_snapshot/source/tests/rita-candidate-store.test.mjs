import test from 'node:test';
import assert from 'node:assert/strict';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';
import { execFileSync } from 'node:child_process';

const root = new URL('../', import.meta.url).pathname;
const cli = join(root, 'tools/candidate-store.php');
const run = (db, command, ...args) => JSON.parse(execFileSync('php', [cli, command, `--db=${db}`, ...args], { encoding: 'utf8' }));
const candidate = (quote = 'Точная цитата') => ({ source: { url: 'https://example.test/book', finalUrl: 'https://example.test/book?final', title: 'Книга', author: 'Автор', format: 'html', extractionVersion: 'fixture/1' }, book: 'Книга', chapterPage: null, quote, position: { sentence: 4, offset: 12 }, entities: ['obj:beam'], relations: [{ kind: 'is_a', from: 'obj:beam', to: 'obj:part' }], scope: 'engineering', sortingRule: 'book.design_cue', status: 'candidate', basisRefs: [{ id: 'b-1', type: 'source', note: 'проверить' }] });

test('отдельные SQLite-файлы, повторное открытие, источник и неизвестная страница', () => {
  const dir = mkdtempSync(join(tmpdir(), 'rita-candidates-')); const a = join(dir, 'a.sqlite'); const b = join(dir, 'b.sqlite');
  try { const saved = run(a, 'save', `--json=${JSON.stringify(candidate())}`); assert.equal(saved.chapterPage, null); assert.equal(run(a, 'list').length, 1); assert.equal(run(b, 'list').length, 0); assert.equal(run(a, 'list').length, 1); assert.equal(run(a, 'view', `--id=${saved.id}`).source.finalUrl, 'https://example.test/book?final'); } finally { rmSync(dir, { recursive: true, force: true }); }
});
test('дубликат, конфликт и фильтр списка', () => {
  const dir = mkdtempSync(join(tmpdir(), 'rita-candidates-')); const db = join(dir, 'x.sqlite');
  try { const one = run(db, 'save', `--json=${JSON.stringify(candidate())}`); const duplicate = run(db, 'save', `--json=${JSON.stringify(candidate())}`); assert.equal(duplicate.duplicate, true); const conflict = run(db, 'save', `--json=${JSON.stringify({ ...candidate('Другая цитата'), status: 'conflict' })}`); assert.equal(run(db, 'list', '--status=conflict')[0].id, conflict.id); assert.equal(run(db, 'view', `--id=${one.id}`).decisions.length, 0); } finally { rmSync(dir, { recursive: true, force: true }); }
});
test('решение супервизора сохраняется отдельно и меняет только статус кандидата', () => {
  const dir = mkdtempSync(join(tmpdir(), 'rita-candidates-')); const db = join(dir, 'x.sqlite');
  try { const saved = run(db, 'save', `--json=${JSON.stringify(candidate())}`); const decided = run(db, 'decide', `--id=${saved.id}`, '--decision=unsorted', '--reason=Нужна проверка страницы', '--actor=reviewer'); assert.equal(decided.status, 'unsorted'); assert.equal(decided.decisions[0].decision, 'unsorted'); assert.equal(decided.decisions[0].actor, 'reviewer'); } finally { rmSync(dir, { recursive: true, force: true }); }
});
test('неподтверждённый кандидат не доступен постоянному контуру, перенос честно отклонён и журналируется', () => {
  const dir = mkdtempSync(join(tmpdir(), 'rita-candidates-')); const db = join(dir, 'x.sqlite');
  try { const saved = run(db, 'save', `--json=${JSON.stringify(candidate())}`); const result = run(db, 'transfer', `--id=${saved.id}`); assert.equal(result.ok, false); assert.equal(result.code, 'trusted-permanent-context-unavailable'); assert.equal(result.package.candidate.id, saved.id); assert.ok(run(db, 'journal', `--id=${saved.id}`).some((row) => row.action === 'transfer_refused')); } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('цитата дословна, новая сортировка не теряется и повтор переживает перезапуск', () => {
  const dir = mkdtempSync(join(tmpdir(), 'rita-candidates-')); const db = join(dir, 'x.sqlite');
  try {
    const input = candidate('  строка\n');
    const first = run(db, 'save', `--json=${JSON.stringify(input)}`);
    assert.equal(run(db, 'view', `--id=${first.id}`).quote, '  строка\n');
    const changed = run(db, 'save', `--json=${JSON.stringify({ ...input, status: 'conflict', scope: 'physics', sortingRule: 'other' })}`);
    assert.notEqual(changed.id, first.id);
    assert.equal(changed.status, 'conflict');
    assert.equal(run(db, 'save', `--json=${JSON.stringify(input)}`).id, first.id);
    assert.equal(run(db, 'list').length, 2);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('отклонённый кандидат не готов к переносу даже с именем owner', () => {
  const dir = mkdtempSync(join(tmpdir(), 'rita-candidates-')); const db = join(dir, 'x.sqlite');
  try {
    const saved = run(db, 'save', `--json=${JSON.stringify(candidate())}`);
    run(db, 'decide', `--id=${saved.id}`, '--decision=rejected', '--reason=Ошибка', '--actor=owner');
    const result = run(db, 'transfer', `--id=${saved.id}`);
    assert.equal(result.ok, false);
    assert.equal(result.package.ready, false);
    assert.equal(result.package.reviewable, false);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('постоянная база не меняется и не принимает таблицы кандидатов', () => {
  const dir = mkdtempSync(join(tmpdir(), 'rita-candidates-')); const db = join(dir, 'permanent.sqlite');
  const sql = 'CREATE TABLE rita_know_statement (text TEXT); INSERT INTO rita_know_statement VALUES (\'постоянное\');';
  try {
    execFileSync('php', ['-r', '$p=new PDO("sqlite:".$argv[1]); $p->exec($argv[2]);', db, sql]);
    assert.throws(() => run(db, 'save', `--json=${JSON.stringify(candidate())}`));
    const output = execFileSync('php', ['-r', '$p=new PDO("sqlite:".$argv[1]); echo json_encode([$p->query("SELECT text FROM rita_know_statement")->fetchColumn(),$p->query("SELECT count(*) FROM sqlite_master WHERE name LIKE \'candidate%\'")->fetchColumn()]);', db], { encoding: 'utf8' });
    assert.deepEqual(JSON.parse(output), ['постоянное', 0]);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('ошибочный JSON и отсутствующая версия извлечения отклоняются', () => {
  const dir = mkdtempSync(join(tmpdir(), 'rita-candidates-')); const db = join(dir, 'x.sqlite');
  try {
    assert.throws(() => run(db, 'save', '--json={'));
    const input = candidate(); delete input.source.extractionVersion;
    assert.throws(() => run(db, 'save', `--json=${JSON.stringify(input)}`));
    assert.equal(run(db, 'list').length, 0);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
