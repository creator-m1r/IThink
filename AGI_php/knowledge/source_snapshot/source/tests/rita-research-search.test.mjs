// Search gateway research.search (Rita/ai-engineer/37 §2, f10-2-1): providers of open encyclopedias,
// linked data, catalogs and repositories; queries from a question frame in Russian and English;
// per-provider limits, response cache and call journal. The real path goes through the port
// research.search; recorded fixtures replace the live network.
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import path from 'node:path';
import { mkdtempSync } from './_tmp.mjs';

const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

function run() {
  const memDir = mkdtempSync(path.join(process.env.TMPDIR || '/tmp', 'rita-search-'));
  const code = `
    putenv('RITA_AUTOSYNC=off'); putenv('RITA_CONTRACTS=strict'); putenv('RITA_NET=off');
    require 'Rita/brain/core/think/RitaThink.php';
    require_once 'Rita/brain/ports/RitaPorts.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $ports = new RitaPorts($mem);
    $call = fn(string $a, array $p = []) => $ports->port('research.search')->call(['action' => $a, 'payload' => $p]);
    $out = [];
    $out['queries'] = $call('queries', ['frame' => ['subject' => 'obj:valve', 'terms' => ['valve'],
      'question' => 'какой клапан подходит для холодной воды']]);
    $out['queries_short'] = $call('queries', ['frame' => ['terms' => ['valve']], 'max_queries' => 2]);
    $out['question_only'] = $call('queries', ['question' => 'Какие характеристики имеет обратный клапан?']);
    $out['providers'] = $call('providers');
    $frame = ['frame' => ['subject' => 'obj:valve', 'terms' => ['valve']]];
    $first = $frame + ['providers' => ['wikipedia-ru', 'wikipedia-en'], 'limit' => 2];
    $out['first'] = $call('search', $first);
    $out['second'] = $call('search', $first);
    $out['limited'] = [];
    for ($i = 0; $i < 3; $i++) $out['limited'][] = $call('search', ['frame' => ['subject' => 'obj:valve', 'terms' => ['valve']],
      'providers' => ['gost-catalog'], 'lang' => 'ru', 'max_queries' => 1, 'fresh' => true, 'limit' => 2]);
    $out['cache_rows'] = $mem->rows('SELECT provider_id, lang, query_text, hits FROM rita_search_cache ORDER BY provider_id, lang, query_text');
    $out['result_rows'] = $mem->rows('SELECT provider_id, lang, query_text, locator, rank FROM rita_search_result ORDER BY provider_id, rank, locator');
    $out['call_rows'] = $mem->rows('SELECT provider_id, lang, status, results_n FROM rita_search_call ORDER BY at, id');
    $out['bad_action'] = false;
    try { $call('nope'); } catch (\\Throwable $e) { $out['bad_action'] = ($e instanceof InvalidArgumentException); }
    $out['bad_input'] = false;
    try { $ports->port('research.search')->call(['action' => 'search', 'payload' => 'x']); }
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

test('шлюз поиска: провайдеры, запросы на двух языках, пределы и кэш', { skip: !hasPhp }, () => {
  const out = run();

  // 1. Queries from a question frame: content words without stop words, translations into Russian and English.
  assert.equal(out.queries.schema, 'search-queries/1');
  const ruTexts = out.queries.queries.filter((q) => q.lang === 'ru').map((q) => q.text);
  const enTexts = out.queries.queries.filter((q) => q.lang === 'en').map((q) => q.text);
  assert.ok(ruTexts.includes('клапан'), 'russian query uses the russian term');
  assert.ok(ruTexts.includes('клапан ГОСТ'), 'russian query pattern is applied');
  assert.ok(enTexts.includes('valve'), 'english query uses the english term');
  assert.ok(enTexts.includes('valve specifications'), 'english query pattern is applied');
  const valve = out.queries.terms.find((t) => t.concept === 'valve');
  assert.deepEqual([valve.ru, valve.en], ['клапан', 'valve']);
  assert.ok(out.queries.frame.terms.includes('valve'));
  assert.ok(!out.queries.frame.terms.some((t) => t === 'для' || t === 'для'), 'stop words are dropped');
  assert.deepEqual(out.queries.frame.langs, ['ru', 'en']);

  // 2. max_queries is a data limit of the run.
  assert.equal(out.queries_short.queries.length, 2);
  // 3. A bare question is enough to build queries in both languages.
  assert.ok(out.question_only.queries.length >= 2);
  assert.ok(out.question_only.queries.some((q) => q.lang === 'en'));
  assert.ok(out.question_only.frame.terms.includes('клапан'));

  // 4. Providers are rows of data: four kinds, trust and limits.
  assert.equal(out.providers.schema, 'search-providers/1');
  assert.equal(out.providers.providers.length, 7);
  const kinds = new Set(out.providers.providers.map((p) => p.kind));
  assert.deepEqual([...kinds].sort(), ['catalog', 'repository', 'wiki', 'wikidata']);
  const ruWiki = out.providers.providers.find((p) => p.id === 'wikipedia-ru');
  assert.equal(ruWiki.trust, 0.55);
  assert.deepEqual(ruWiki.langs, ['ru']);
  assert.equal(ruWiki.minute_limit, 30);
  const gost = out.providers.providers.find((p) => p.id === 'gost-catalog');
  assert.equal(gost.minute_limit, 2, 'catalog rate limit is data');

  // 5. First search hits recorded fixtures; both languages return results with provider trust.
  assert.equal(out.first.schema, 'research-search/1');
  assert.equal(out.first.found, 4);
  assert.equal(out.first.cached, false);
  assert.equal(out.first.budget.requests, 6);
  assert.equal(out.first.budget.cached_calls, 0);
  assert.equal(out.first.queries.length, 6);
  const firstProviders = new Map(out.first.providers.map((p) => [p.id, p]));
  assert.equal(firstProviders.get('wikipedia-ru').status, 'ok');
  assert.equal(firstProviders.get('wikipedia-en').status, 'ok');
  assert.equal(firstProviders.get('wikipedia-ru').results, 2);
  assert.ok(out.first.results.some((r) => r.lang === 'ru' && r.query === 'клапан' && r.provider_id === 'wikipedia-ru'));
  assert.ok(out.first.results.some((r) => r.lang === 'en' && r.query === 'valve' && r.provider_id === 'wikipedia-en'));
  assert.ok(out.first.results.every((r) => r.locator.startsWith('http')));
  assert.ok(out.first.results.every((r) => r.trust === 0.55));
  assert.ok(out.first.results.every((r) => Number.isInteger(r.rank)));

  // 6. A repeated question is answered from the cache without provider requests.
  assert.equal(out.second.found, 4);
  assert.equal(out.second.cached, true);
  assert.equal(out.second.budget.requests, 0);
  assert.equal(out.second.budget.cached_calls, 6);
  assert.ok(out.second.providers.every((p) => p.cached === true));

  // 7. Per-minute limit of the catalog: two fresh calls pass, the third is honestly skipped.
  assert.equal(out.limited[0].providers[0].status, 'ok');
  assert.equal(out.limited[0].found, 2);
  assert.equal(out.limited[1].providers[0].status, 'ok');
  assert.equal(out.limited[2].providers[0].status, 'skipped');
  assert.equal(out.limited[2].providers[0].reason, 'provider-rate-limited');
  assert.equal(out.limited[2].found, 0);
  assert.equal(out.limited[2].budget.requests, 0);

  // 8. Cache and journals are written with real rows.
  assert.ok(out.cache_rows.length >= 7);
  assert.ok(out.cache_rows.some((r) => r.provider_id === 'gost-catalog' && r.lang === 'ru' && r.query_text === 'клапан'));
  assert.ok(out.cache_rows.filter((r) => r.provider_id.startsWith('wikipedia')).every((r) => Number(r.hits) >= 1));
  assert.ok(out.result_rows.length >= 12);
  assert.ok(new Set(out.result_rows.map((r) => r.provider_id)).has('gost-catalog'));
  const statuses = new Set(out.call_rows.map((r) => r.status));
  assert.ok(statuses.has('fixture'));
  assert.ok(statuses.has('cached'));
  assert.ok(statuses.has('provider-rate-limited'));

  // 9. Unknown actions and broken input are rejected, not silently ignored.
  assert.equal(out.bad_action, true);
  assert.equal(out.bad_input, true);
});

function runAsk() {
  const memDir = mkdtempSync(path.join(process.env.TMPDIR || '/tmp', 'rita-ask-'));
  const code = `
    putenv('RITA_AUTOSYNC=off'); putenv('RITA_CONTRACTS=strict'); putenv('RITA_NET=off');
    require 'Rita/brain/core/think/RitaThink.php';
    require_once 'Rita/brain/ports/RitaPorts.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $ports = new RitaPorts($mem);
    $call = fn(string $a, array $p = []) => $ports->port('research.search')->call(['action' => $a, 'payload' => $p]);
    $out = [];
    $out['models'] = $call('models');
    $q1 = ['gap_id' => 'gap-1', 'question' => 'какой клапан подходит для холодной воды', 'models' => ['alice-local'], 'budget' => ['tokens' => 100]];
    $out['alice'] = $call('ask', $q1);
    $out['alice2'] = $call('ask', ['gap_id' => 'gap-1', 'question' => 'какой подшипник выбрать для вала', 'models' => ['alice-local']]);
    $out['three'] = $call('ask', ['gap_id' => 'gap-2', 'question' => 'какой клапан подходит для холодной воды', 'models' => ['alice-local', 'luna-teacher', 'deepseek-reviewer']]);
    $out['no_model'] = $call('ask', ['gap_id' => 'gap-3', 'question' => 'какой клапан подходит для холодной воды', 'models' => ['nope']]);
    $out['budget'] = $call('ask', ['gap_id' => 'gap-4', 'question' => 'какой клапан подходит для холодной воды',
      'models' => ['luna-teacher'], 'budget' => ['tokens' => 30000]]);
    $out['limited'] = [];
    for ($i = 0; $i < 7; $i++) $out['limited'][] = $call('ask', ['gap_id' => 'gap-5', 'question' => 'какой клапан подходит для холодной воды', 'models' => ['deepseek-reviewer']]);
    $out['model_calls'] = $call('model_calls', ['limit' => 100]);
    $out['evidence'] = $mem->rows('SELECT source_id, origin_kind, trusted, quarantine_status FROM rita_research_evidence ORDER BY source_id');
    $out['links'] = $mem->rows('SELECT sign, source_id FROM rita_research_claim_evidence ORDER BY source_id');
    $out['sources'] = $mem->rows('SELECT source_a, source_b, kind FROM rita_research_source_link ORDER BY source_a');
    $out['claims'] = $mem->rows('SELECT subject, predicate, value FROM rita_research_claim ORDER BY id');
    $out['calls'] = $mem->rows('SELECT model_id, provider, status, chars FROM rita_search_model_call ORDER BY at, id');
    echo json_encode($out, JSON_UNESCAPED_UNICODE);
  `;
  const r = spawnSync('php', ['-d', 'memory_limit=1536M', '-r', code], {
    encoding: 'utf8', timeout: 180000,
    env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir },
  });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  return JSON.parse(r.stdout);
}

test('запрос к другим моделям: MODEL_PROPOSAL в графе и пометка в ответе', { skip: !hasPhp }, () => {
  const out = runAsk();

  // 1. Models are rows of data: Alice, Luna and DeepSeek with limits and the provider vocabulary.
  assert.equal(out.models.schema, 'search-models/1');
  assert.equal(out.models.models.length, 3);
  const byId = new Map(out.models.models.map((m) => [m.id, m]));
  assert.deepEqual([...byId.keys()].sort(), ['alice-local', 'deepseek-reviewer', 'luna-teacher']);
  assert.deepEqual([...new Set(out.models.models.map((m) => m.provider))].sort(), ['alice', 'luna', 'other']);
  assert.equal(byId.get('alice-local').kind, 'local');
  assert.equal(byId.get('luna-teacher').minute_limit, 6);
  assert.deepEqual(byId.get('deepseek-reviewer').langs, ['ru', 'en']);

  // 2. One model answer: the prompt is built from data, the reply is marked as a proposal, not a proof.
  const alice = out.alice;
  assert.equal(alice.schema, 'model-answer/1');
  assert.equal(alice.provenance, 'model_proposal');
  assert.equal(alice.origin_kind, 'model_proposal');
  assert.equal(alice.trusted, false);
  assert.equal(alice.lang, 'ru');
  assert.ok(alice.prompt.includes(alice.question));
  assert.ok(alice.prompt.includes('клапан'));
  assert.equal(alice.answered, 1);
  assert.equal(alice.sign, 'context');
  assert.ok(alice.claim_id.startsWith('rclaim-'));
  assert.ok(alice.say.includes('alice'));
  assert.ok(alice.say.includes('не проверяла'), 'the answer marks the proposal as unchecked');
  const aliceModel = alice.models.find((m) => m.id === 'alice-local');
  assert.equal(aliceModel.status, 'model-answered');
  assert.equal(aliceModel.origin_kind, 'model_proposal');
  assert.equal(aliceModel.trusted, false);
  assert.equal(aliceModel.sign, 'context');
  assert.ok(aliceModel.evidence_id.startsWith('revd-'));

  // 3. Three models answer the same question; each answer is a separate proposal with its own passport.
  assert.equal(out.three.answered, 3);
  assert.equal(out.three.models.length, 3);
  assert.ok(out.three.models.every((m) => m.status === 'model-answered' && m.trusted === false));
  assert.deepEqual(out.three.models.map((m) => m.provider).sort(), ['alice', 'luna', 'other']);
  assert.ok(out.three.answers.every((a) => a.sign === 'context' && a.say !== ''));

  // 4. Graph marking: every proposal is model_proposal, untrusted, and its evidence sign is context.
  assert.ok(out.evidence.length >= 5);
  assert.ok(out.evidence.every((e) => e.origin_kind === 'model_proposal'));
  assert.ok(out.evidence.every((e) => Number(e.trusted) === 0));
  assert.ok(out.links.length >= 5 && out.links.every((l) => l.sign === 'context'));
  assert.ok(out.claims.some((c) => c.predicate === 'model_proposal' && c.subject === 'какой клапан подходит для холодной воды'));
  // Two proposals of Alice are one family — they do not corroborate each other.
  assert.ok(out.sources.some((s) => s.kind === 'model_family'));

  // 5. Honest refusals: a missing model, an exhausted budget and the per-minute limit leave named codes.
  assert.equal(out.no_model.answered, 0);
  assert.equal(out.no_model.models.length, 0);
  assert.equal(out.budget.answered, 0);
  assert.equal(out.budget.models[0].status, 'budget-exceeded');
  const firstLimited = out.limited.findIndex((x) => x.models[0].status === 'model-rate-limited');
  assert.ok(firstLimited > 0, 'the per-minute limit is reached after real answers');
  assert.ok(out.limited.slice(0, firstLimited).every((x) => x.models[0].status === 'model-answered'));
  assert.ok(out.limited.slice(firstLimited).every((x) => x.models[0].status === 'model-rate-limited'));
  assert.equal(out.limited[firstLimited].answered, 0);

  // 6. The call journal stores hashes and statuses, not the raw answer text.
  assert.ok(out.calls.length >= 10);
  assert.ok(out.calls.some((c) => c.status === 'model-answered' && c.provider === 'alice' && Number(c.chars) > 0));
  assert.ok(out.calls.some((c) => c.status === 'budget-exceeded'));
  assert.equal(out.model_calls.schema, 'search-model-calls/1');
  assert.ok(out.model_calls.rows.every((r) => r.response_hash.length === 0 || r.response_hash.length === 64));
});
