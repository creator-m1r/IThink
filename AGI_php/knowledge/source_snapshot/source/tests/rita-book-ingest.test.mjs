import test from 'node:test';
import assert from 'node:assert/strict';
import { writeFile, stat, readFile, symlink } from 'node:fs/promises';
import { mkdtemp } from './_tmp.mjs';
import { existsSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';
import { execFile } from 'node:child_process';
import { promisify } from 'node:util';
import { createHash } from 'node:crypto';

const run = promisify(execFile);
const root = join(import.meta.dirname, '..', '..');

async function ingest(file, port, meta) {
  const dir = join(port, '..');
  const metadata = join(dir, 'meta.json');
  await writeFile(metadata, JSON.stringify(meta));
  const { stdout } = await run('php', ['Rita/tools/book-ingest.php', file, `--port=${port}`, `--meta=${metadata}`], { cwd: root, maxBuffer: 20 * 1024 * 1024 });
  return JSON.parse(stdout);
}

test('изолированный мост читает главы, цитаты и повтор без дублей', async () => {
  const dir = await mkdtemp(join(tmpdir(), 'rita-book-ingest-'));
  const file = join(dir, 'fixture.txt');
  const port = join(dir, 'port.sqlite');
  await writeFile(file, '# Первая глава\n\nКруг — это фигура.\n\nНепонятное предложение без сказуемого\n\n# Вторая глава\n\nКруг состоит из линии.\n');
  const permanent = join(root, 'Rita/var/brain.sqlite');
  const before = existsSync(permanent) ? (await stat(permanent)).size : null;
  const permanentFiles = [permanent, `${permanent}-wal`, `${permanent}-shm`];
  const snapshot = async () => Promise.all(permanentFiles.map(async p => existsSync(p) ? createHash('sha256').update(await readFile(p)).digest('hex') : null));
  const beforeHashes = await snapshot();
  const meta = { url: 'https://allowed.invalid/book', finalUrl: 'https://allowed.invalid/book-final', title: 'Фикстура книги', author: 'Автор', format: 'txt' };
  const first = await ingest(file, port, meta);
  assert.equal(first.ok, true);
  assert.equal(first.book, 'Фикстура книги');
  assert.equal(first.format, 'txt');
  assert.ok(first.candidates.length > 0);
  assert.ok(first.candidates.every((row) => row.source_id === first.source));
  assert.ok(first.candidates.some((row) => row.quote === 'Круг — это фигура.'));
  assert.ok(first.candidates.every((row) => ['candidate', 'conflict', 'unsorted'].includes(row.status)));
  assert.ok(first.sentences >= 3);
  const second = await ingest(file, port, meta);
  assert.equal(second.candidates.length, first.candidates.length);
  assert.deepEqual(second.candidates, first.candidates);
  assert.equal(second.source, first.source);
  if (before !== null) assert.equal((await stat(permanent)).size, before, 'постоянная база не должна меняться');
  else assert.equal(existsSync(permanent), false, 'мост не должен создавать постоянную базу');
  assert.deepEqual(await snapshot(), beforeHashes);
});

test('числовая глава не страница, цитата сохраняет пробелы и ударение', async () => {
  const dir = await mkdtemp(join(tmpdir(), 'rita-book-audit-'));
  const file = join(dir, 'book.md');
  await writeFile(file, '# 12\n\nКруг  — это фиг+ура.\n');
  const result = await ingest(file, join(dir, 'port.sqlite'), {});
  assert.equal(result.ok, true);
  assert.ok(result.candidates.length > 0);
  assert.equal(result.candidates[0].chapter, '12');
  assert.equal(result.candidates[0].page, null);
  assert.equal(result.candidates[0].quote, 'Круг  — это фиг+ура.');
});

test('чужая база и символическая ссылка отклоняются без изменения байтов', async () => {
  const dir = await mkdtemp(join(tmpdir(), 'rita-book-guard-'));
  const file = join(dir, 'book.txt');
  const port = join(dir, 'existing.sqlite');
  const link = join(dir, 'link.sqlite');
  await writeFile(file, 'Круг — это фигура.');
  await run('php', ['-r', '$p=new PDO("sqlite:".$argv[1]);$p->exec("CREATE TABLE secret (value TEXT); INSERT INTO secret VALUES (\u0027original\u0027)");', port]);
  const hash = async () => createHash('sha256').update(await readFile(port)).digest('hex');
  const before = await hash();
  await assert.rejects(ingest(file, port, {}));
  await symlink(port, link);
  await assert.rejects(ingest(file, link, {}));
  assert.equal(await hash(), before);
});

test('битый epub и JSON-массив не выдаются за успешное чтение', async () => {
  const dir = await mkdtemp(join(tmpdir(), 'rita-book-invalid-'));
  const file = join(dir, 'broken.epub');
  await writeFile(file, 'не архив');
  const result = await ingest(file, join(dir, 'port.sqlite'), {});
  assert.equal(result.ok, false);
  assert.equal(result.status, 'refused');
  const meta = join(dir, 'array.json');
  await writeFile(meta, '[]');
  await assert.rejects(run('php', ['Rita/tools/book-ingest.php', file, `--port=${join(dir, 'other.sqlite')}`, `--meta=${meta}`], { cwd: root }));
  assert.equal(existsSync(join(dir, 'other.sqlite')), false);
});

test('сбой записи откатывает повтор и сохраняет прежние кандидаты', async () => {
  const dir = await mkdtemp(join(tmpdir(), 'rita-book-rollback-'));
  const file = join(dir, 'book.txt');
  const port = join(dir, 'port.sqlite');
  await writeFile(file, 'Круг — это фигура.');
  const first = await ingest(file, port, {});
  assert.ok(first.candidates.length > 0);
  await run('php', ['-r', '$p=new PDO("sqlite:".$argv[1]);$p->exec("CREATE TRIGGER fail_insert BEFORE INSERT ON rita_book_ingest_sentence BEGIN SELECT RAISE(ABORT, \u0027test failure\u0027); END");', port]);
  await assert.rejects(ingest(file, port, {}));
  const { stdout } = await run('php', ['-r', '$p=new PDO("sqlite:".$argv[1]); print $p->query("SELECT count(*) FROM rita_book_ingest_candidate")->fetchColumn();', port]);
  assert.equal(Number(stdout), first.candidates.length);
});

test('поддерживаемый FB2 сохраняет источник и честно обозначает неизвестную страницу', async () => {
  const dir = await mkdtemp(join(tmpdir(), 'rita-book-ingest-fb2-'));
  const file = join(dir, 'fixture.fb2');
  const port = join(dir, 'port.sqlite');
  await writeFile(file, '<?xml version="1.0"?><FictionBook xmlns="http://www.gribuser.ru/xml/fictionbook/2.0"><description><title-info><book-title>Книга FB2</book-title><author><first-name>Иван</first-name><last-name>Авторов</last-name></author></title-info></description><body><section><title><p>Глава без страницы</p></title><p>Круг — это фигура.</p></section></body></FictionBook>');
  const result = await ingest(file, port, { url: 'file://fixture.fb2', finalUrl: null, title: null, author: null, format: 'fb2' });
  assert.equal(result.ok, true);
  assert.equal(result.format, 'fb2');
  assert.ok(result.candidates.length > 0);
  assert.equal(result.candidates[0].page, null);
});

test('md и epub проходят тем же настоящим путём извлечения', async () => {
  const dir = await mkdtemp(join(tmpdir(), 'rita-book-ingest-formats-'));
  const md = join(dir, 'fixture.md');
  const epubRoot = join(dir, 'epub');
  const epub = join(dir, 'fixture.epub');
  await writeFile(md, '# Глава Markdown\n\nКруг — это фигура.\n');
  await writeFile(join(dir, 'container.xml'), '<container><rootfile full-path="book.opf"/></container>');
  await writeFile(join(dir, 'book.opf'), '<package><metadata><dc:title>EPUB</dc:title><dc:creator>Автор</dc:creator></metadata><manifest><item id="c" href="chapter.xhtml"/></manifest><spine><itemref idref="c"/></spine></package>');
  await writeFile(join(dir, 'chapter.xhtml'), '<html><body><h1>Глава EPUB</h1><p>Круг — это фигура.</p></body></html>');
  await run('mkdir', ['-p', join(epubRoot, 'META-INF')], { cwd: root });
  await run('cp', [join(dir, 'container.xml'), join(epubRoot, 'META-INF/container.xml')], { cwd: root });
  await run('cp', [join(dir, 'book.opf'), join(epubRoot, 'book.opf')], { cwd: root });
  await run('cp', [join(dir, 'chapter.xhtml'), join(epubRoot, 'chapter.xhtml')], { cwd: root });
  await run('zip', ['-qr', epub, 'META-INF', 'book.opf', 'chapter.xhtml'], { cwd: epubRoot });
  const mdResult = await ingest(md, join(dir, 'md.sqlite'), { url: 'file://fixture.md', finalUrl: null, title: 'MD', author: null, format: 'md' });
  const epubResult = await ingest(epub, join(dir, 'epub.sqlite'), { url: 'file://fixture.epub', finalUrl: null, title: 'EPUB', author: null, format: 'epub' });
  assert.equal(mdResult.ok, true);
  assert.equal(epubResult.ok, true);
  assert.ok(mdResult.candidates.length > 0);
  assert.ok(epubResult.candidates.length > 0);
});

test('неподдерживаемый формат возвращает отказ и не создаёт порт', async () => {
  const dir = await mkdtemp(join(tmpdir(), 'rita-book-ingest-no-'));
  const file = join(dir, 'fixture.pdf');
  const port = join(dir, 'port.sqlite');
  await writeFile(file, '%PDF-not-a-book');
  const result = await ingest(file, port, { url: 'file://fixture.pdf', finalUrl: null, title: 'PDF', author: null, format: 'pdf' });
  assert.deepEqual(result, { ok: false, status: 'unsupported', format: 'pdf', candidates: [] });
  assert.equal(existsSync(port), false);
});
