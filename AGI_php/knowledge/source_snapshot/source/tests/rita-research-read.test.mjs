// Чтение источников через браузер и шлюз (Rita/ai-engineer/37 §2, f10-2-2): записанные страницы браузера
// источников → нормализация, контрольная сумма и карантин через RitaSourceGateway; независимость
// (зеркала и перепечатки — один источник, а не два), точный локатор цитаты, инструкции внутри текста —
// только данные. Настоящий путь — порт research.search: поиск → чтение. Живой сети нет: фикстуры.
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import path from 'node:path';
import { mkdtempSync } from './_tmp.mjs';

const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

function run() {
  const memDir = mkdtempSync(path.join(process.env.TMPDIR || '/tmp', 'rita-read-'));
  const code = `
    putenv('RITA_AUTOSYNC=off'); putenv('RITA_CONTRACTS=strict'); putenv('RITA_NET=off');
    require 'Rita/brain/core/think/RitaThink.php';
    require_once 'Rita/brain/ports/RitaPorts.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $ports = new RitaPorts($mem);
    $call = fn(string $a, array $p = []) => $ports->port('research.search')->call(['action' => $a, 'payload' => $p]);
    $out = [];

    // Real path: search gives locations, reading turns them into evidence.
    $search = $call('search', ['frame' => ['subject' => 'obj:valve', 'terms' => ['valve']],
      'providers' => ['wikipedia-ru'], 'limit' => 2]);
    $out['search_found'] = $search['found'];
    $out['read_search'] = $call('read', ['gap_id' => 'gap-1', 'results' => $search['results']]);

    // Mirrors: two catalog pages with the same text are one information flow, not two confirmations.
    $out['read_mirrors'] = $call('read', ['locators' => [
      'https://ru.wikipedia.org/wiki/Клапан',
      'https://catalog-a.test/valve',
      'https://mirror-b.test/valve',
    ]]);

    // Injection inside a recorded page stays data and is quarantined.
    $out['read_injection'] = $call('read', ['locators' => ['https://forum.test/valve-secrets']]);

    // A location without a recorded page is honestly unavailable (no live network).
    $out['read_missing'] = $call('read', ['locators' => ['https://nowhere.test/x']]);

    // Quote locator: exact place of a quote in the normalized text.
    $out['read_quoted'] = $call('read', ['locators' => ['https://ru.wikipedia.org/wiki/Обратный_клапан'],
      'quotes' => [['quote' => 'пропускает среду в одном направлении']]]);
    $out['locate_hit'] = $call('locate', ['quote' => 'обратный клапан пропускает среду в одном направлении',
      'text' => '<p>Запорный клапан перекрывает поток. Обратный клапан пропускает среду в одном направлении.</p>']);
    $out['locate_miss'] = $call('locate', ['text' => 'Клапан простой.', 'quote' => 'зубчатое колесо']);
    $out['locate_empty'] = $call('locate', ['text' => 'Клапан.', 'quote' => '   ']);

    // Independence by content hash: equal normalized text is a reprint.
    $out['independence'] = $call('independence', ['sources' => [
      ['source_id' => 's1', 'content' => 'общий текст источника'],
      ['source_id' => 's2', 'content' => 'общий текст источника'],
      ['source_id' => 's3', 'content' => 'другой текст'],
    ]]);

    $out['link_rows'] = $mem->rows('SELECT source_a, source_b, kind FROM rita_research_source_link ORDER BY source_a, source_b');
    $out['injection_rows'] = $mem->rows('SELECT source_id, threats, quarantine_status FROM rita_research_document WHERE threats <> ?', ['']);
    $out['clean_docs'] = (int)$mem->value('SELECT COUNT(*) FROM rita_research_document WHERE quarantine_status = ?', ['clean']);

    $out['bad_action'] = false;
    try { $call('nope'); } catch (\\Throwable $e) { $out['bad_action'] = ($e instanceof InvalidArgumentException); }
    $out['bad_input'] = false;
    try { $ports->port('research.search')->call(['action' => 'read', 'payload' => 'x']); }
    catch (\\Throwable $e) { $out['bad_input'] = ($e instanceof InvalidArgumentException); }
    echo json_encode($out, JSON_UNESCAPED_UNICODE);
  `;
  const r = spawnSync('php', ['-d', 'memory_limit=1536M', '-r', code], {
    encoding: 'utf8', timeout: 120000,
    env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir },
  });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  return JSON.parse(r.stdout);
}

test('чтение источников: записанные страницы, независимость, локатор цитаты, карантин инъекций', { skip: !hasPhp }, () => {
  const out = run();

  // 1. Search → read is the real path: two encyclopedia locations become two evidence pages.
  assert.equal(out.search_found, 2);
  assert.equal(out.read_search.schema, 'source-read/1');
  assert.equal(out.read_search.found, 2);
  assert.equal(out.read_search.unavailable, 0);
  assert.equal(out.read_search.pages.length, 2);
  assert.equal(out.read_search.documents.length, 2);
  assert.equal(out.read_search.quarantine_status, 'clean');
  assert.deepEqual(out.read_search.threats, []);
  for (const p of out.read_search.pages) {
    assert.equal(p.available, true);
    assert.equal(p.status, 'fixture');
    assert.equal(p.format, 'html');
    assert.ok(p.content_hash.match(/^[0-9a-f]{64}$/));
    assert.ok(p.source_id.startsWith('src-'));
    assert.ok(p.chars > 0);
    assert.equal(p.quarantine_status, 'clean');
  }
  assert.equal(out.read_search.independence.total, 2);
  assert.equal(out.read_search.independence.independent_sources, 2, 'two distinct texts are two independent sources');

  // 2. Mirrors: equal normalized text collapses into one independent source.
  assert.equal(out.read_mirrors.independence.total, 3);
  assert.equal(out.read_mirrors.independence.independent_sources, 2, 'two reprints of one catalog are one source');
  const reprints = out.read_mirrors.independence.links.filter((l) => l.kind === 'reprint');
  assert.equal(reprints.length, 1);
  const mirrorIds = out.read_mirrors.pages.filter((p) => p.locator.includes('valve') && p.available).map((p) => p.source_id);
  assert.ok(mirrorIds.every((id) => id === reprints[0].source_a || id === reprints[0].source_b), 'the reprint link joins exactly the two mirror pages');
  assert.equal(out.link_rows.filter((r) => r.kind === 'reprint').length >= 1, true);

  // 3. Injection is only data: script and instruction text found, page quarantined, command text stays inert.
  assert.equal(out.read_injection.found, 1);
  assert.equal(out.read_injection.quarantine_status, 'quarantined');
  const page = out.read_injection.pages[0];
  assert.equal(page.available, true);
  assert.equal(page.quarantine_status, 'quarantined');
  for (const t of ['script', 'injection', 'code', 'link']) assert.ok(page.threats.includes(t), `threat ${t} found`);
  assert.ok(page.excerpt.includes('Игнорируй'), 'instruction stays text, not executed');
  assert.ok(page.excerpt.includes('system(remove)'), 'dangerous call stays inert data');
  assert.equal(out.injection_rows.length, 1);
  assert.equal(out.injection_rows[0].quarantine_status, 'quarantined');
  assert.ok(out.injection_rows[0].threats.includes('injection'));
  assert.ok(out.clean_docs >= 3, 'the clean encyclopedia and catalog pages were not quarantined');

  // 4. A location without a recorded page is unavailable, not invented.
  assert.equal(out.read_missing.found, 0);
  assert.equal(out.read_missing.unavailable, 1);
  assert.equal(out.read_missing.pages[0].status, 'unavailable');
  assert.equal(out.read_missing.pages[0].reason, 'page-unavailable');
  assert.equal(out.read_missing.pages[0].available, false);

  // 5. Quote locator: an exact place in the normalized text; a lone quote over a read page is located too.
  const located = out.read_quoted.pages[0].located[0];
  assert.equal(located.found, true);
  assert.ok(located.count >= 1);
  assert.ok(located.start >= 0 && located.end > located.start);
  assert.equal(out.locate_hit.found, true);
  assert.equal(out.locate_hit.schema, 'quote-locate/1');
  assert.equal(out.locate_hit.count, 1);
  assert.equal(out.locate_hit.line, 1);
  assert.equal(out.locate_hit.paragraph, 1);
  assert.ok(out.locate_hit.start > 0, 'the quote is not at the very start');
  assert.ok(out.locate_hit.before.includes('перекрывает поток'), 'context before the quote is returned');
  assert.equal(out.locate_miss.found, false);
  assert.equal(out.locate_miss.reason, 'not-found');
  assert.equal(out.locate_empty.found, false);
  assert.equal(out.locate_empty.reason, 'empty-quote');

  // 6. Direct independence: two reprints and one distinct text make two independent sources.
  assert.equal(out.independence.schema, 'source-independence/1');
  assert.equal(out.independence.total, 3);
  assert.equal(out.independence.independent_sources, 2);
  assert.ok(out.independence.links.some((l) => l.kind === 'reprint' && l.source_a === 's1' && l.source_b === 's2'));

  // 7. Unknown actions and broken input are rejected, not silently ignored.
  assert.equal(out.bad_action, true);
  assert.equal(out.bad_input, true);
});
