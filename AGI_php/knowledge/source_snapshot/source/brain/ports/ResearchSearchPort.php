<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/knowledge/research/RitaSearchGateway.php';
require_once dirname(__DIR__) . '/knowledge/research/RitaSearchQueries.php';
require_once dirname(__DIR__) . '/knowledge/research/RitaSearchModel.php';
require_once dirname(__DIR__) . '/knowledge/research/RitaSourceReader.php';
require_once dirname(__DIR__) . '/knowledge/research/RitaClaimDecoder.php';
require_once dirname(__DIR__) . '/infra/RitaTrace.php';
require_once dirname(__DIR__) . '/knowledge/rules/RitaBranch.php';
require_once dirname(__DIR__) . '/knowledge/lexicon/RitaWord.php';
require_once dirname(__DIR__) . '/knowledge/world/RitaWorld.php';
require_once dirname(__DIR__) . '/knowledge/world/RitaProcessAbstract.php';
require_once dirname(__DIR__) . '/knowledge/time/RitaTime.php';
require_once dirname(__DIR__) . '/language/understanding/RitaTextEntities.php';
require_once dirname(__DIR__) . '/language/understanding/RitaGist.php';
require_once dirname(__DIR__) . '/language/understanding/RitaKnow.php';
require_once dirname(__DIR__) . '/language/speech/RitaSpeak.php';

/**
 * Port of the research search gateway research.search (Rita/ai-engineer/37 §2, f10-2-1 … f10-2-3).
 * Actions: search, queries, providers, cache, calls read open sources; read, locate and independence turn
 * found locations into evidence through the recorded source browser and the safe gateway; extract decodes
 * pages with RitaGist/RitaKnow and writes atomic claims with a quote, source, time and SI units into the
 * claim graph. Models (Alice, Luna, DeepSeek) are asked through models/ask/model_calls; every answer is stored
 * as MODEL_PROPOSAL with origin_kind=model_proposal, trusted=false and the sign lowered to context (f10-2-4).
 * The output of search is fixed by Rita/contracts/research-search.json; other actions return
 * their own descriptive schemas.
 */
final class ResearchSearchPort extends RitaPort
{
    public const NAME = 'research.search';
    public const AREA = '';
    public const ABOUT = '';
    public const IN = ['action' => 'string', 'payload' => 'array'];
    public const OUT = 'research-search';
    public const SAMPLE = ['action' => 'search', 'payload' => [
        'frame' => ['subject' => 'obj:valve', 'terms' => ['valve'], 'lang' => 'ru'],
        'providers' => ['wikipedia-ru'], 'limit' => 3,
    ]];
    public const FILES = [
        'Rita/brain/knowledge/research/RitaSearchGateway.php',
        'Rita/brain/knowledge/research/RitaSearchQueries.php',
        'Rita/brain/knowledge/research/RitaSearchModel.php',
        'Rita/brain/knowledge/research/RitaSourceReader.php',
        'Rita/brain/knowledge/research/RitaSourceGateway.php',
        'Rita/brain/knowledge/research/RitaClaimDecoder.php',
        'Rita/brain/knowledge/research/RitaClaimGraph.php',
        'Rita/kb/99-research-search.sql',
        'Rita/kb/99-research-read.sql',
        'Rita/contracts/research-search.json',
        'Rita/exam/fixtures/research/',
        'Rita/tests/rita-research-search.test.mjs',
        'Rita/tests/rita-research-read.test.mjs',
        'Rita/tests/rita-research-decode.test.mjs',
    ];

    /** Area and purpose come from the contract (JSON is data, not PHP). */
    public static function passport(): array
    {
        $p = parent::passport();
        $file = dirname(__DIR__, 3) . '/Rita/contracts/research-search.json';
        $c = is_file($file) ? json_decode((string)file_get_contents($file), true) : null;
        if (is_array($c)) { $p['area'] = (string)($c['area'] ?? ''); $p['about'] = (string)($c['about'] ?? ''); }
        return $p;
    }

    /** Only search returns the contract; descriptive actions have their own schemas. */
    public function call(array $in): mixed
    {
        if (RitaContract::strict()) {
            $bad = static::checkIn($in);
            if ($bad !== []) throw new InvalidArgumentException('порт ' . static::NAME . ': ' . implode('; ', $bad));
        }
        $out = $this->run($in);
        return strtolower(trim((string)($in['action'] ?? ''))) === 'search' ? RitaContract::guard(static::OUT, $out) : $out;
    }

    protected function run(array $in): mixed
    {
        $action = strtolower(trim((string)($in['action'] ?? '')));
        $p = (array)($in['payload'] ?? []);
        $g = new RitaSearchGateway($this->ctx->mem);
        return match ($action) {
            'search' => $g->search($p),
            'intro' => $g->intro($p),
            'queries' => $g->queries($p),
            'providers' => $g->providerStatus($p),
            'cache' => $g->cacheRows($p),
            'calls' => $g->callRows($p),
            'read' => (new RitaSourceReader($this->ctx->mem))->read($p),
            'locate' => (new RitaSourceReader($this->ctx->mem))->locate($p),
            'independence' => (new RitaSourceReader($this->ctx->mem))->independence($p),
            'extract' => $this->extract($p),
            'models' => (new RitaSearchModel($this->ctx->mem))->status($p),
            'ask' => (new RitaSearchModel($this->ctx->mem))->ask($p),
            'model_calls' => (new RitaSearchModel($this->ctx->mem))->callRows($p),
            default => throw new InvalidArgumentException('research.search: unknown action'),
        };
    }

    /**
     * Decode pages into atomic claims (f10-2-3): read locations through RitaSourceReader (or take given
     * documents), decode each page text with RitaGist/RitaKnow into sentences, facts and statements and let
     * RitaClaimDecoder write claims with a quote, source, time and SI units.
     */
    private function extract(array $p): array
    {
        $mem = $this->ctx->mem;
        $documents = [];
        foreach ((array)($p['documents'] ?? []) as $d) if (is_array($d)) $documents[] = $d;
        if ($documents === []) {
            $read = (new RitaSourceReader($mem))->read($p);
            foreach ((array)($read['pages'] ?? []) as $page) {
                if (!is_array($page) || empty($page['available'])) continue;
                $text = (string)($page['text'] ?? '');
                if ($text === '') continue;
                $documents[] = ['source_id' => (string)($page['source_id'] ?? ''),
                    'locator' => (string)($page['locator'] ?? ''), 'title' => (string)($page['title'] ?? ''),
                    'text' => $text, 'source_kind' => (string)($page['kind'] ?? ''), 'format' => (string)($page['format'] ?? ''),
                    'retrieved_at' => (string)($p['retrieved_at'] ?? ''), 'integrity_hash' => (string)($page['content_hash'] ?? ''),
                    'quarantine_status' => (string)($page['quarantine_status'] ?? 'clean')];
            }
        }
        [$gist, $know] = $this->decoders();
        $decoded = [];
        foreach ($documents as $d) {
            $sid = (string)($d['source_id'] ?? '');
            $text = (string)($d['text'] ?? '');
            if ($sid === '' || $text === '') continue;
            $decoded[$sid] = $this->decodeText($gist, $know, $text, (string)($d['title'] ?? ''), (string)($d['source_kind'] ?? ''), $mem);
        }
        $in = ['gap_id' => (string)($p['gap_id'] ?? ''), 'documents' => $documents, 'decoded' => $decoded,
            'sign' => (string)($p['sign'] ?? ''), 'actor' => (string)($p['actor'] ?? 'rita')];
        if (trim((string)($p['subject'] ?? '')) !== '') $in['subject'] = (string)$p['subject'];
        return (new RitaClaimDecoder($mem))->extract($in);
    }

    /** Decoders of meaning and knowledge (RitaGist/RitaKnow) over the shared memory and world. */
    private function decoders(): array
    {
        $mem = $this->ctx->mem;
        $world = $this->ctx->world();
        $word = $this->ctx->word();
        $trace = new RitaTrace();
        $speak = new RitaSpeak($word, $world, new RitaBranch($mem, $trace), $mem, $trace);
        $gist = new RitaGist($mem, $world, new RitaTextEntities($mem, $world, $word), new RitaProcessAbstract($mem, $world),
            fn(string $c, string $k, string $n = 'sg', array $mods = []) => $speak->phrase($c, $k, $n, $mods), $word);
        return [$gist, new RitaKnow($mem, $world, $gist, new RitaTime($mem))];
    }

    /** One page: text → meaning (RitaGist) → knowledge (RitaKnow) → sentences, facts and statements. */
    private function decodeText(RitaGist $gist, RitaKnow $know, string $text, string $title, string $kind, RitaMemory $mem): array
    {
        $work = 'src:' . substr(hash('sha1', $text), 0, 20);
        $read = $gist->read($text, $work, $title, $kind === '' ? 'text' : $kind);
        $error = '';
        try { $know->sort($read, $title, $kind === '' ? 'text' : $kind); }
        catch (Throwable $e) { $error = mb_substr($e->getMessage(), 0, 200); }
        $statements = [];
        foreach ($mem->rows('SELECT n, kind, subj, act, obj, neg, holder, text, rule FROM rita_know_statement WHERE source = ? ORDER BY n', [$work]) as $r)
            $statements[] = $r;
        return ['sentences' => array_values((array)($read['sentences'] ?? [])),
            'facts' => array_values((array)($read['facts'] ?? [])), 'statements' => $statements,
            'error' => $error];
    }
}
