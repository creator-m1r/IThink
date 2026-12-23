<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/infra/RitaMemory.php';
require_once __DIR__ . '/RitaSearchQueries.php';

/**
 * Search gateway research.search (Rita/ai-engineer/37 §2, f10-2-1).
 *
 * Providers (encyclopedias, linked data, catalogs, scientific repositories) are rows of
 * rita_search_provider with address, kind, languages, limits and trust. Queries are built from a
 * question frame in Russian and English (RitaSearchQueries). Responses are cached with a time to
 * live, per-minute and per-day provider limits are honoured, and every call is written to
 * rita_search_call. Recorded fixtures under Rita/exam/fixtures/research are used first; the live
 * network is permitted only when RITA_NET=on.
 */
final class RitaSearchGateway
{
    public function __construct(private RitaMemory $mem) {}

    /** Result schema identifier. */
    public const SCHEMA = 'research-search/1';

    private ?array $providerCache = null;
    private string $providerGen = '';

    /** Provider rows keyed by id; cache is bound to the table generation. */
    public function providers(): array
    {
        $gen = $this->mem->tableGen('rita_search_provider');
        if ($this->providerCache !== null && $this->providerGen === $gen) return $this->providerCache;
        $out = [];
        foreach ($this->mem->rows('SELECT id, kind, title_ru, endpoint, langs, max_results, limit_per_minute, limit_per_day, trust, license, enabled, source FROM rita_search_provider ORDER BY id') as $r)
            $out[(string)$r['id']] = $r;
        $this->providerGen = $gen;
        return $this->providerCache = $out;
    }

    private ?array $limitCache = null;
    private string $limitGen = '';

    public function limits(): array
    {
        $gen = $this->mem->tableGen('rita_order');
        if ($this->limitCache !== null && $this->limitGen === $gen) return $this->limitCache;
        $q = new RitaSearchQueries($this->mem);
        return $this->limitCache = $q->order('research.search.limit');
    }

    /** Query list for a frame or a question, without touching providers. */
    public function queries(array $in): array
    {
        $built = (new RitaSearchQueries($this->mem))->build($in);
        return ['schema' => 'search-queries/1', 'frame' => $built['frame'], 'terms' => $built['terms'],
            'queries' => $built['queries'], 'limits' => $built['limits']];
    }

    /** Run a search over selected providers. */
    public function search(array $in): array
    {
        $runId = self::id('rsr');
        $at = self::now();
        $built = (new RitaSearchQueries($this->mem))->build($in);
        $limits = $this->limits();
        $limit = (int)($in['limit'] ?? ($limits['max_results_per_query'] ?? 5));
        if ($limit <= 0) $limit = 5;
        $fresh = !empty($in['fresh']);
        $ttl = (int)($limits['cache_ttl_s'] ?? 86400);
        if ($ttl <= 0) $ttl = 86400;
        $maxQueries = max(1, (int)($limits['max_queries'] ?? 24));
        $maxProviders = max(1, (int)($limits['max_providers'] ?? 6));
        $queries = array_slice($built['queries'], 0, $maxQueries);

        $filter = [];
        foreach ((array)($in['providers'] ?? []) as $x) if (is_string($x) && trim($x) !== '') $filter[] = trim($x);
        $selected = [];
        $providersOut = [];
        foreach ($this->providers() as $id => $p) {
            if ($filter !== [] && !in_array($id, $filter, true)) continue;
            if ((int)$p['enabled'] !== 1) { $providersOut[] = $this->providerEntry($p, 'skipped', 'provider-disabled'); continue; }
            $selected[] = $p;
        }
        if (count($selected) > $maxProviders) {
            foreach (array_slice($selected, $maxProviders) as $p) $providersOut[] = $this->providerEntry($p, 'skipped', 'provider-budget');
            $selected = array_slice($selected, 0, $maxProviders);
        }

        $resultsOut = [];
        $requests = 0;
        $cachedCalls = 0;
        $anyCached = false;
        foreach ($selected as $p) {
            $langs = array_values(array_filter(array_map('trim', explode(',', strtolower((string)$p['langs'])))));
            $mine = [];
            foreach ($queries as $q) if (in_array($q['lang'], $langs, true)) $mine[] = $q;
            if ($mine === []) { $providersOut[] = $this->providerEntry($p, 'skipped', 'language-mismatch'); continue; }
            $maxR = min($limit, max(1, (int)$p['max_results']));
            $collected = [];
            $status = 'ok';
            $reason = '';
            $usedCache = 0;
            $seq = 0;
            foreach ($mine as $q) {
                $key = self::cacheKey((string)$p['id'], (string)$q['lang'], (string)$q['text'], $maxR);
                $cache = $fresh ? null : $this->readCache($key, $at);
                if ($cache !== null) {
                    $rows = json_decode((string)$cache['results'], true);
                    if (!is_array($rows)) $rows = [];
                    $usedCache++;
                    $cachedCalls++;
                    $this->recordCall($runId, (string)$p['id'], (string)$q['lang'], (string)$q['text'], 'cached', count($rows));
                    foreach ($rows as $r) if (is_array($r)) { $r['rank'] = $seq++; $collected[] = $r; }
                    continue;
                }
                $rate = $this->rateLimited($p, $at);
                if ($rate !== '') {
                    $status = 'skipped';
                    $reason = $rate;
                    $this->recordCall($runId, (string)$p['id'], (string)$q['lang'], (string)$q['text'], $rate, 0);
                    continue;
                }
                $fetched = $this->fetch($p, (string)$q['text'], $maxR, (string)$q['lang']);
                $requests++;
                $this->recordCall($runId, (string)$p['id'], (string)$q['lang'], (string)$q['text'], (string)$fetched['status'], count($fetched['results']));
                if (!in_array($fetched['status'], ['fixture', 'live'], true)) {
                    if ($status === 'ok') { $status = 'skipped'; $reason = 'provider-unavailable'; }
                    continue;
                }
                $norm = [];
                foreach ($fetched['results'] as $r) {
                    $n = $this->normalizeResult($r, $p, $q, $seq);
                    if ($n === null) continue;
                    $seq++;
                    $norm[] = $n;
                }
                $this->writeCache($key, $p, $q, $maxR, $norm, $ttl, $at);
                foreach ($norm as $n) $collected[] = $n;
            }
            $byLoc = [];
            foreach ($collected as $r) {
                $loc = (string)($r['locator'] ?? '');
                if ($loc === '') continue;
                if (!isset($byLoc[$loc]) || (int)$r['rank'] < (int)$byLoc[$loc]['rank']) $byLoc[$loc] = $r;
            }
            $rows = array_values($byLoc);
            usort($rows, static fn(array $a, array $b): int => [$a['rank'], -(float)$a['trust']] <=> [$b['rank'], -(float)$b['trust']]);
            $rows = array_slice($rows, 0, $maxR);
            foreach ($rows as $r) {
                $resultsOut[] = $r;
                $this->recordResult($runId, $r);
            }
            $entry = $this->providerEntry($p, $status, $reason);
            $entry['queries'] = count($mine);
            $entry['results'] = count($rows);
            $entry['cached'] = $usedCache > 0 && $usedCache === count($mine);
            if ($usedCache > 0) $anyCached = true;
            $providersOut[] = $entry;
        }

        return ['schema' => self::SCHEMA, 'id' => $runId, 'frame' => $built['frame'],
            'queries' => $built['queries'], 'providers' => $providersOut, 'results' => $resultsOut,
            'found' => count($resultsOut), 'cached' => $anyCached,
            'budget' => ['requests' => $requests, 'cached_calls' => $cachedCalls,
                'max_queries' => $maxQueries, 'limit' => $limit, 'minute_window_s' => 60],
            'at' => $at];
    }

    /** Provider list with limits and current usage. */
    public function providerStatus(array $in): array
    {
        $at = (string)($in['at'] ?? self::now());
        $out = [];
        foreach ($this->providers() as $p) {
            $minute = $this->countCalls((string)$p['id'], 60, $at);
            $day = $this->countCalls((string)$p['id'], 86400, $at);
            $out[] = ['id' => $p['id'], 'kind' => $p['kind'], 'title_ru' => $p['title_ru'],
                'langs' => array_values(array_filter(array_map('trim', explode(',', (string)$p['langs'])))),
                'trust' => (float)$p['trust'], 'license' => $p['license'], 'enabled' => (int)$p['enabled'] === 1,
                'max_results' => (int)$p['max_results'], 'minute_calls' => $minute,
                'minute_limit' => (int)$p['limit_per_minute'], 'day_calls' => $day, 'day_limit' => (int)$p['limit_per_day'],
                'limited' => $minute >= (int)$p['limit_per_minute'] || $day >= (int)$p['limit_per_day']];
        }
        return ['schema' => 'search-providers/1', 'providers' => $out, 'at' => $at];
    }

    /** Cache rows for inspection. */
    public function cacheRows(array $in): array
    {
        $n = max(1, (int)($in['limit'] ?? 50));
        $out = [];
        foreach ($this->mem->rows('SELECT cache_key, provider_id, lang, query_text, limit_n, hits, at, expires_at FROM rita_search_cache ORDER BY at DESC LIMIT ' . $n) as $r) {
            $r['fresh'] = (string)$r['expires_at'] > self::now();
            $out[] = $r;
        }
        return ['schema' => 'search-cache/1', 'rows' => $out, 'at' => self::now()];
    }

    /** Call journal of selected providers for rate windows. */
    public function callRows(array $in): array
    {
        $n = max(1, (int)($in['limit'] ?? 50));
        $out = [];
        foreach ($this->mem->rows('SELECT id, run_id, provider_id, lang, query_hash, status, results_n, at FROM rita_search_call ORDER BY at DESC LIMIT ' . $n) as $r) $out[] = $r;
        return ['schema' => 'search-calls/1', 'rows' => $out, 'at' => self::now()];
    }

    private function providerEntry(array $p, string $status, string $reason): array
    {
        return ['id' => (string)$p['id'], 'kind' => (string)$p['kind'], 'trust' => (float)$p['trust'],
            'langs' => array_values(array_filter(array_map('trim', explode(',', strtolower((string)$p['langs']))))),
            'status' => $status, 'reason' => $reason, 'queries' => 0, 'results' => 0, 'cached' => false];
    }

    private function normalizeResult(mixed $r, array $p, array $q, int $rank): ?array
    {
        if (!is_array($r)) return null;
        $locator = trim((string)($r['locator'] ?? $r['url'] ?? ''));
        if ($locator === '') return null;
        $title = trim((string)($r['title'] ?? ''));
        $snippet = trim((string)($r['snippet'] ?? $r['description'] ?? ''));
        return ['provider_id' => (string)$p['id'], 'lang' => (string)$q['lang'], 'query' => (string)$q['text'],
            'title' => $title, 'locator' => $locator, 'snippet' => $snippet,
            'kind' => (string)($r['kind'] ?? $p['kind']), 'trust' => (float)$p['trust'], 'rank' => $rank];
    }

    /** Cache records and call counter writes. */
    private function readCache(string $key, string $at): ?array
    {
        $row = $this->mem->row('SELECT cache_key, provider_id, lang, query_text, results, hits, at, expires_at FROM rita_search_cache WHERE cache_key = ?', [$key]);
        if (!is_array($row)) return null;
        if ((string)$row['expires_at'] <= $at) return null;
        $this->mem->exec('UPDATE rita_search_cache SET hits = hits + 1 WHERE cache_key = ?', [$key]);
        return $row;
    }

    private function writeCache(string $key, array $p, array $q, int $limit, array $rows, int $ttl, string $at): void
    {
        $expires = gmdate('Y-m-d\TH:i:s\Z', time() + $ttl);
        $this->mem->exec('REPLACE INTO rita_search_cache (cache_key, provider_id, lang, query_text, limit_n, results, hits, at, expires_at, source) VALUES (?, ?, ?, ?, ?, ?, 0, ?, ?, ?)',
            [$key, (string)$p['id'], (string)$q['lang'], (string)$q['text'], $limit, json_encode($rows, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), $at, $expires, 'research-search']);
    }

    private function recordCall(string $runId, string $providerId, string $lang, string $query, string $status, int $n): void
    {
        $this->mem->exec('INSERT INTO rita_search_call (id, run_id, provider_id, lang, query_hash, status, results_n, at, source) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [self::id('rsc'), $runId, $providerId, $lang, hash('sha256', $providerId . '|' . $lang . '|' . mb_strtolower($query)), $status, $n, self::now(), 'research-search']);
    }

    private function recordResult(string $runId, array $r): void
    {
        $this->mem->exec('INSERT INTO rita_search_result (id, run_id, provider_id, lang, query_text, title, locator, snippet, kind, trust, rank, at, source) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [self::id('rrs'), $runId, (string)$r['provider_id'], (string)$r['lang'], (string)$r['query'], (string)$r['title'],
             (string)$r['locator'], (string)$r['snippet'], (string)$r['kind'], (string)$r['trust'], (int)$r['rank'], self::now(), 'research-search']);
    }

    /** First exhausted limit reason, or an empty string. */
    private function rateLimited(array $p, string $at): string
    {
        $id = (string)$p['id'];
        if ($this->countCalls($id, 60, $at) >= (int)$p['limit_per_minute']) return 'provider-rate-limited';
        if ($this->countCalls($id, 86400, $at) >= (int)$p['limit_per_day']) return 'provider-rate-limited';
        return '';
    }

    private function countCalls(string $providerId, int $window, string $at): int
    {
        $from = gmdate('Y-m-d\TH:i:s\Z', strtotime($at) - $window);
        $n = $this->mem->value("SELECT COUNT(*) FROM rita_search_call WHERE provider_id = ? AND status IN ('fixture', 'live') AND at >= ?", [$providerId, $from]);
        return (int)$n;
    }

    /**
     * Fetch results. RITA_NET=on: live network first, a fixture only for its exact query when the network fails (the
     * fixture's `default` row answered every query and hid the network entirely, L-283m). Otherwise: fixture only.
     */
    private function fetch(array $p, string $query, int $limit, string $lang): array
    {
        if (strtolower((string)getenv('RITA_NET')) === 'on') {
            $live = $this->liveFetch($p, $query, $limit, $lang);
            if (($live['results'] ?? []) !== []) return $live;
            $exact = $this->fixture($p, $query, false);
            return $exact !== null ? ['status' => 'fixture', 'results' => array_slice($exact, 0, $limit)] : $live;
        }
        $fixture = $this->fixture($p, $query);
        if ($fixture !== null) return ['status' => 'fixture', 'results' => array_slice($fixture, 0, $limit)];
        return ['status' => 'provider-unavailable', 'results' => []];
    }

    private function fixture(array $p, string $query, bool $fallback = true): ?array
    {
        $name = preg_replace('/[^a-z0-9_-]/i', '', (string)$p['id']);
        $file = $this->fixturesDir() . '/' . $name . '.json';
        if (!is_file($file)) return null;
        $doc = json_decode((string)file_get_contents($file), true);
        if (!is_array($doc) || !isset($doc['queries']) || !is_array($doc['queries'])) return null;
        $key = mb_strtolower(trim($query));
        $rows = $doc['queries'][$key] ?? ($fallback ? ($doc['queries']['default'] ?? null) : null);
        if (!is_array($rows)) return null;
        return array_values(array_filter($rows, 'is_array'));
    }

    /**
     * Opening text of one found page (the gap gate reads it, L-291m): for a wiki provider — the lead of the article
     * (plain text, first sentences) by its title; without network or for other kinds — the search snippet. Stress
     * marks are removed so that words match the lexicon. Input: provider_id, title, snippet?, sentences?.
     * → {provider_id, title, text, status: live|snippet|unavailable}.
     */
    public function intro(array $in): array
    {
        $pid = (string)($in['provider_id'] ?? '');
        $title = trim((string)($in['title'] ?? ''));
        $snippet = trim((string)($in['snippet'] ?? ''));
        $p = $this->providers()[$pid] ?? null;
        $text = '';
        $status = 'unavailable';
        if ($p !== null && (string)$p['kind'] === 'wiki' && $title !== '' && strtolower((string)getenv('RITA_NET')) === 'on') {
            // Вступление целиком, без счёта предложений: счёт Википедии рвёт текст на сокращении («от лат.» — L-298m).
            // Берётся первый абзац (определение), длинный — обрезается по пределу знаков.
            $endpoint = trim((string)$p['endpoint']);
            $url = $endpoint . (str_contains($endpoint, '?') ? '&' : '?') . http_build_query(['action' => 'query', 'prop' => 'extracts',
                'exintro' => 1, 'explaintext' => 1, 'redirects' => 1, 'format' => 'json', 'titles' => $title]);
            $j = json_decode((string)($this->httpGet($url) ?? ''), true);
            $max = max(200, (int)($this->limits()['intro_chars'] ?? 1200));
            foreach ((array)($j['query']['pages'] ?? []) as $page) {
                $t = trim((string)(is_array($page) ? ($page['extract'] ?? '') : ''));
                if ($t === '') continue;
                $first = trim((string)(preg_split('/\n+/u', $t)[0] ?? ''));
                $text = mb_substr($first !== '' ? $first : $t, 0, $max); $status = 'live'; break;
            }
        }
        if ($text === '' && $snippet !== '') { $text = $snippet; $status = 'snippet'; }
        $text = trim((string)preg_replace('/\s+/u', ' ', str_replace(["\u{301}", "\u{300}"], '', $text)));
        // Скобки вступления («(химический символ — Li, от лат. lithium)») рвут предложение на «лат.» и прячут
        // разделитель определения: для разбора они убираются (вложенные — в два прохода).
        for ($i = 0; $i < 2; $i++) $text = (string)preg_replace('/\s*\([^()]*\)/u', '', $text);
        return ['provider_id' => $pid, 'title' => $title, 'text' => $text, 'status' => $status];
    }

    private function liveFetch(array $p, string $query, int $limit, string $lang): array
    {
        $url = $this->url($p, $query, $limit, $lang);
        $raw = $this->httpGet($url);
        if ($raw === null) return ['status' => 'provider-unavailable', 'results' => []];
        $kind = (string)$p['kind'];
        $host = strtolower((string)parse_url((string)$p['endpoint'], PHP_URL_HOST));
        $rows = match (true) {
            $kind === 'wiki' => $this->parseWiki($raw, (string)$p['endpoint']),
            $kind === 'wikidata' => $this->parseWikidata($raw),
            $kind === 'catalog' => $this->parseCatalog($raw),
            str_contains($host, 'openalex') => $this->parseOpenAlex($raw),
            str_contains($host, 'crossref') => $this->parseCrossref($raw),
            default => [],
        };
        return ['status' => 'live', 'results' => array_slice($rows, 0, $limit)];
    }

    private function url(array $p, string $query, int $limit, string $lang): string
    {
        $endpoint = trim((string)$p['endpoint']);
        $kind = (string)$p['kind'];
        if ($kind === 'wiki') {
            $params = ['action' => 'query', 'list' => 'search', 'srsearch' => $query, 'srlimit' => $limit, 'format' => 'json'];
            return $endpoint . (str_contains($endpoint, '?') ? '&' : '?') . http_build_query($params);
        }
        if ($kind === 'wikidata') {
            $params = ['action' => 'wbsearchentities', 'search' => $query, 'language' => $lang, 'limit' => $limit, 'format' => 'json'];
            return $endpoint . (str_contains($endpoint, '?') ? '&' : '?') . http_build_query($params);
        }
        if (str_ends_with($endpoint, '=')) return $endpoint . rawurlencode($query) . '&' . (str_contains($endpoint, 'openalex') ? 'per-page=' : 'rows=') . $limit;
        return $endpoint . (str_contains($endpoint, '?') ? '&' : '?') . http_build_query(['q' => $query, 'limit' => $limit]);
    }

    private function httpGet(string $url): ?string
    {
        $limits = $this->limits();
        $timeout = max(1, (int)($limits['http_timeout_s'] ?? 8));
        $ua = (string)($limits['user_agent'] ?? 'MIR-Rita/1.0');
        $ctx = stream_context_create(['http' => ['method' => 'GET', 'timeout' => $timeout,
            'header' => "User-Agent: {$ua}\r\nAccept: application/json, text/html\r\n"]]);
        // Сеть отвечает не всегда (отказ при частых запросах, обрыв): повтор после паузы, число повторов — данные (L-298m).
        $tries = 1 + max(0, (int)($limits['http_retries'] ?? 1));
        for ($i = 0; $i < $tries; $i++) {
            if ($i > 0) usleep(700000 * $i);
            $raw = @file_get_contents($url, false, $ctx);
            if (is_string($raw) && $raw !== '') return $raw;
        }
        return null;
    }

    private function parseWiki(string $raw, string $endpoint): array
    {
        $j = json_decode($raw, true);
        if (!is_array($j)) return [];
        $host = (string)parse_url($endpoint, PHP_URL_HOST);
        $out = [];
        foreach ((array)($j['query']['search'] ?? []) as $s) {
            if (!is_array($s)) continue;
            $title = (string)($s['title'] ?? '');
            if ($title === '') continue;
            $out[] = ['title' => $title, 'locator' => 'https://' . $host . '/wiki/' . rawurlencode(str_replace(' ', '_', $title)),
                'snippet' => trim(html_entity_decode(strip_tags((string)($s['snippet'] ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8')), 'kind' => 'wiki'];
        }
        return $out;
    }

    private function parseWikidata(string $raw): array
    {
        $j = json_decode($raw, true);
        if (!is_array($j)) return [];
        $out = [];
        foreach ((array)($j['search'] ?? []) as $s) {
            if (!is_array($s)) continue;
            $id = (string)($s['id'] ?? '');
            if ($id === '') continue;
            $out[] = ['title' => (string)($s['label'] ?? $s['title'] ?? $id), 'locator' => 'https://www.wikidata.org/wiki/' . rawurlencode($id),
                'snippet' => (string)($s['description'] ?? ''), 'kind' => 'wikidata'];
        }
        return $out;
    }

    private function parseOpenAlex(string $raw): array
    {
        $j = json_decode($raw, true);
        if (!is_array($j)) return [];
        $out = [];
        foreach ((array)($j['results'] ?? []) as $w) {
            if (!is_array($w)) continue;
            $loc = (string)($w['doi'] ?? ($w['primary_location']['landing_page_url'] ?? ''));
            if ($loc === '') continue;
            $out[] = ['title' => (string)($w['display_name'] ?? $w['title'] ?? ''), 'locator' => $loc,
                'snippet' => (string)($w['publication_year'] ?? ''), 'kind' => 'repository'];
        }
        return $out;
    }

    private function parseCrossref(string $raw): array
    {
        $j = json_decode($raw, true);
        if (!is_array($j)) return [];
        $out = [];
        foreach ((array)($j['message']['items'] ?? []) as $w) {
            if (!is_array($w)) continue;
            $doi = (string)($w['DOI'] ?? '');
            $loc = $doi !== '' ? 'https://doi.org/' . rawurlencode($doi) : (string)($w['URL'] ?? '');
            if ($loc === '') continue;
            $title = (array)($w['title'] ?? []);
            $out[] = ['title' => trim((string)($title[0] ?? '')), 'locator' => $loc,
                'snippet' => (string)($w['container-title'][0] ?? ''), 'kind' => 'repository'];
        }
        return $out;
    }

    private function parseCatalog(string $raw): array
    {
        $out = [];
        if (!preg_match_all('/<a\s[^>]*href="([^"]+)"[^>]*>(.*?)<\/a>/is', $raw, $m, PREG_SET_ORDER)) return [];
        foreach ($m as $a) {
            $loc = trim(html_entity_decode((string)$a[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if ($loc === '' || str_starts_with($loc, '#') || str_starts_with($loc, 'javascript:')) continue;
            $title = trim(html_entity_decode(strip_tags((string)$a[2]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if ($title === '') continue;
            $out[] = ['title' => $title, 'locator' => $loc, 'snippet' => '', 'kind' => 'catalog'];
            if (count($out) >= 40) break;
        }
        return $out;
    }

    private function fixturesDir(): string
    {
        return dirname(__DIR__, 3) . '/exam/fixtures/research';
    }

    private static function cacheKey(string $providerId, string $lang, string $query, int $limit): string
    {
        // Режим сети — часть ключа: ответ записи без сети не должен отвечать на тот же запрос при RITA_NET=on (L-291m).
        $mode = strtolower((string)getenv('RITA_NET')) === 'on' ? 'net' : 'rec';
        return hash('sha256', $providerId . '|' . $lang . '|' . mb_strtolower(trim($query)) . '|' . $limit . '|' . $mode);
    }

    private static function id(string $prefix): string
    {
        return $prefix . '-' . gmdate('YmdHis') . '-' . bin2hex(random_bytes(4));
    }

    private static function now(): string
    {
        return gmdate('Y-m-d\TH:i:s\Z');
    }
}
