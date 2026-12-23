import test from 'node:test';
import assert from 'node:assert/strict';
import { writeFile } from 'node:fs/promises';
import { mkdtemp } from './_tmp.mjs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';
import { execFile } from 'node:child_process';
import { promisify } from 'node:util';

const run = promisify(execFile);
const root = join(import.meta.dirname, '..', '..');

async function cli(args) {
  const { stdout } = await run('php', ['Rita/tools/book-ingest.php', ...args], { cwd: root, maxBuffer: 20 * 1024 * 1024 });
  return JSON.parse(stdout);
}

async function questionCli(args) {
  const { stdout } = await run('php', ['Rita/tools/book-questions.php', ...args], { cwd: root, maxBuffer: 20 * 1024 * 1024 });
  return JSON.parse(stdout);
}

test('книжный путь строит разные вопросы с цитатой и сохраняет очередь', async () => {
  const dir = await mkdtemp(join(tmpdir(), 'rita-book-questions-'));
  const book = join(dir, 'book.txt');
  const port = join(dir, 'port.sqlite');
  const meta = join(dir, 'meta.json');
  await writeFile(book, '# Глава о пробелах\n\nЗорбала — это предмет.\n\nНепонятное предложение без сказуемого\n');
  await writeFile(meta, JSON.stringify({ title: 'Книга о пробелах', format: 'txt' }));
  const ingested = await cli([book, `--port=${port}`, `--meta=${meta}`]);
  assert.equal(ingested.ok, true);
  const first = await cli([`--port=${port}`, '--list=waiting']);
  assert.ok(first.length >= 2);
  assert.ok(first.every((q) => q.status === 'waiting'));
  assert.ok(first.every((q) => q.question.includes('Книга о пробелах')));
  assert.ok(first.every((q) => q.question.includes('Глава о пробелах')));
  assert.ok(first.some((q) => q.reason === 'unparsed'));
  assert.ok(new Set(first.map((q) => q.question)).size > 1);
  const again = await cli([book, `--port=${port}`, `--meta=${meta}`]);
  assert.equal(again.ok, true);
  const second = await cli([`--port=${port}`, '--list=waiting']);
  assert.equal(second.length, first.length, 'повтор чтения не должен множить очередь');
  assert.deepEqual(second.map((q) => q.id), first.map((q) => q.id));
});

test('пустой и относящийся ответы различаются, незнание не обучает', async () => {
  const dir = await mkdtemp(join(tmpdir(), 'rita-book-question-answer-'));
  const book = join(dir, 'book.txt');
  const port = join(dir, 'port.sqlite');
  const meta = join(dir, 'meta.json');
  await writeFile(book, '# Глава\n\nНепонятное предложение без сказуемого\n');
  await writeFile(meta, JSON.stringify({ title: 'Ответы', format: 'txt' }));
  await cli([book, `--port=${port}`, `--meta=${meta}`]);
  const next = await questionCli([`--port=${port}`, '--next']);
  assert.equal(next.status, 'waiting');
  const unrelated = await cli([`--port=${port}`, `--answer=${next.id}`, '--text=Погода сегодня ясная']);
  assert.equal(unrelated.accepted, false);
  assert.equal(unrelated.status, 'waiting');
  const unknown = await cli([`--port=${port}`, `--unknown=${next.id}`]);
  assert.equal(unknown.accepted, true);
  assert.equal(unknown.status, 'answered');
  assert.equal(unknown.answer_kind, 'unknown');
  const answered = await cli([`--port=${port}`, '--list=answered']);
  assert.equal(answered.length, 1);
  assert.equal(answered[0].answer_kind, 'unknown');
});

test('отложенный вопрос снова остаётся отдельным состоянием', async () => {
  const dir = await mkdtemp(join(tmpdir(), 'rita-book-question-defer-'));
  const book = join(dir, 'book.txt');
  const port = join(dir, 'port.sqlite');
  const meta = join(dir, 'meta.json');
  await writeFile(book, 'Непонятное предложение без сказуемого');
  await writeFile(meta, JSON.stringify({ title: 'Отложенная книга', format: 'txt' }));
  await cli([book, `--port=${port}`, `--meta=${meta}`]);
  const next = await cli([`--port=${port}`, '--next']);
  const deferred = await cli([`--port=${port}`, `--defer=${next.id}`]);
  assert.equal(deferred.status, 'deferred');
  assert.equal((await cli([`--port=${port}`, '--list=waiting'])).length, 0);
  assert.equal((await cli([`--port=${port}`, '--list=deferred'])).length, 1);
});

test('повтор цитаты сохраняет точный номер, ответы не подтверждают знание', async () => {
  const dir = await mkdtemp(join(tmpdir(), 'rita-book-review-'));
  const book = join(dir, 'book.txt');
  const port = join(dir, 'port.sqlite');
  const meta = join(dir, 'meta.json');
  await writeFile(book, '# Первая\n\nЗорбала — это предмет.\n\n# Вторая\n\nЗорбала — это предмет.\n');
  await writeFile(meta, JSON.stringify({ title: 'Повтор', format: 'txt' }));
  await cli([book, `--port=${port}`, `--meta=${meta}`]);
  const questions = await cli([`--port=${port}`, '--list=waiting']);
  const matches = questions.filter(q => q.quote === 'Зорбала — это предмет.');
  assert.equal(matches.length, 2);
  assert.deepEqual(matches.map(q => [q.sentence_n, q.chapter]).sort(), [[1, 'Первая'], [2, 'Вторая']]);
  const id = matches[0].id;
  const empty = await cli([`--port=${port}`, `--answer=${id}`, '--text=']);
  assert.equal(empty.answer_kind, 'empty');
  assert.equal(empty.status, 'waiting');
  for (let i = 0; i < 2; i++) {
    const repeated = await questionCli([`--port=${port}`, `--answer=${id}`, '--text=Зорбала — это предмет.']);
    assert.equal(repeated.accepted, false);
    assert.equal(repeated.answer_kind, 'review');
    assert.equal(repeated.status, 'waiting');
  }
  await cli([book, `--port=${port}`, `--meta=${meta}`]);
  assert.deepEqual((await cli([`--port=${port}`, '--list=waiting'])).map(q => q.id), questions.map(q => q.id));
});
