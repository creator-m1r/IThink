// Decoding pages into atomic claims (Rita/ai-engineer/37 §2, f10-2-3): RitaGist/RitaKnow read the text,
// RitaClaimDecoder writes claims with a quote, source, time and SI units into the claim graph. The real
// path is the research.search port action extract; documents are passed directly so the test needs no net.
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import path from 'node:path';
import { mkdtempSync } from './_tmp.mjs';

const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

function run() {
  const memDir = mkdtempSync(path.join(process.env.TMPDIR || '/tmp', 'rita-decode-'));
  const code = `
    putenv('RITA_AUTOSYNC=off'); putenv('RITA_CONTRACTS=strict'); putenv('RITA_NET=off');
    require 'Rita/brain/core/think/RitaThink.php';
    require_once 'Rita/brain/ports/RitaPorts.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $ports = new RitaPorts($mem);
    $out = $ports->port('research.search')->call(['action' => 'extract', 'payload' => [
      'gap_id' => 'gap-decode', 'subject' => 'obj:valve',
      'documents' => [[
        'source_id' => 's1', 'locator' => 'https://std.example/valve', 'title' => 'Клапан',
        'text' => 'Обратный клапан имеет диаметр 15 мм. Давление воды 1,6 МПа.',
        'source_kind' => 'wiki', 'quarantine_status' => 'clean']],
    ]]);
    $out['claim_rows'] = $mem->rows('SELECT subject, predicate, value, unit FROM rita_research_claim ORDER BY id');
    $out['evidence'] = $mem->rows('SELECT origin_kind, trusted, locator FROM rita_research_evidence ORDER BY id');
    $out['links'] = $mem->rows('SELECT sign FROM rita_research_claim_evidence ORDER BY evidence_id');
    echo json_encode($out, JSON_UNESCAPED_UNICODE);
  `;
  const r = spawnSync('php', ['-d', 'memory_limit=1536M', '-r', code], {
    encoding: 'utf8', timeout: 120000,
    env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir },
  });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  return JSON.parse(r.stdout);
}

test('извлечение утверждений: цитата, источник, время и единицы СИ', { skip: !hasPhp }, () => {
  const out = run();

  // 1. Two measures are decoded from two sentences of one page; the page itself is described.
  assert.equal(out.schema, 'claim-extract/1');
  assert.equal(out.found, 2);
  assert.equal(out.measures, 2);
  assert.deepEqual([...out.quarantined], []);
  assert.equal(out.documents.length, 1);
  assert.equal(out.documents[0].source_id, 's1');
  assert.equal(out.documents[0].sentences, 2);
  assert.equal(out.documents[0].claims.length, 2);

  // 2. Every claim carries the quote (sentence), source locator and a stable id.
  assert.equal(out.claims.length, 2);
  assert.ok(out.claims.every((c) => c.id.startsWith('rclaim-') && c.locator === 'https://std.example/valve'));
  assert.ok(out.claims.some((c) => c.sentence === 'Обратный клапан имеет диаметр 15 мм.'));
  assert.ok(out.claims.some((c) => c.sentence === 'Давление воды 1,6 МПа.'));

  // 3. Values are converted to SI: 15 mm → 0.015 m, 1.6 MPa → 1600000 Pa.
  const diameter = out.claim_rows.find((c) => c.unit === 'м');
  const pressure = out.claim_rows.find((c) => c.unit === 'Па');
  assert.ok(diameter, 'the length claim keeps metres');
  assert.equal(Number(diameter.value), 0.015);
  assert.ok(pressure, 'the pressure claim keeps pascals');
  assert.equal(Number(pressure.value), 1600000);

  // 4. The graph keeps the evidence passport and the support sign for the source page.
  assert.equal(out.evidence.length, 2);
  assert.ok(out.evidence.every((e) => e.origin_kind === 'secondary' && Number(e.trusted) === 0));
  assert.ok(out.evidence.every((e) => e.locator === 'https://std.example/valve'));
  assert.equal(out.links.length, 2);
  assert.ok(out.links.every((l) => l.sign === 'support'));
});
