<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/infra/RitaMemory.php';
require_once __DIR__ . '/RitaSearchQueries.php';
require_once __DIR__ . '/RitaSourceGateway.php';
require_once __DIR__ . '/RitaClaimGraph.php';

/**
 * Request to other models as MODEL_PROPOSAL (Rita/ai-engineer/37 §2, f10-2-4).
 *
 * Alice (local), Luna and DeepSeek are rows of rita_search_model: provider, model, version, kind,
 * address, languages and limits. A question frame or a bare question is turned into a prompt from the
 * data rows research.search.prompt (Russian and English), the answer is taken from a recorded fixture
 * under Rita/exam/fixtures/research/models, and the live network is permitted only when RITA_NET=on.
 *
 * The answer is never a proof: it goes through RitaSourceGateway::proposal, which writes an evidence
 * passport with origin_kind=model_proposal and trusted=false, lowers every sign to context and links
 * two proposals of the same provider family as model_family. The reply to a human always carries the
 * provenance phrase of rita_provenance_say (model name substituted) so the proposal is marked both in
 * the claim graph and in the answer. Limits, words and prompt templates are data; this class is order.
 */
final class RitaSearchModel
{
    public const SCHEMA = 'model-answer/1';

    public function __construct(private RitaMemory $mem) {}

    private ?array $modelCache = null;
    private string $modelGen = '';

    /** Model rows keyed by id; cache is bound to the table generation. */
    public function models(): array
    {
        $gen = $this->mem->tableGen('rita_search_model');
        if ($this->modelCache !== null && $this->modelGen === $gen) return $this->modelCache;
        $out = [];
        foreach ($this->mem->rows('SELECT id, provider, model, model_version, kind, endpoint, langs, max_tokens, limit_per_minute, limit_per_day, enabled, source FROM rita_search_model ORDER BY id') as $r)
            $out[(string)$r['id']] = $r;
        $this->modelGen = $gen;
        return $this->modelCache = $out;
    }

    /** Model list with limits and current usage. */
    public function status(array $in): array
    {
        $at = (string)($in['at'] ?? self::now());
        $out = [];
        foreach ($this->models() as $m) {
            $minute = $this->countCalls((string)$m['id'], 60, $at);
            $day = $this->countCalls((string)$m['id'], 86400, $at);
            $out[] = ['id' => (string)$m['id'], 'provider' => (string)$m['provider'], 'model' => (string)$m['model'],
                'model_version' => (string)$m['model_version'], 'kind' => (string)$m['kind'],
                'langs' => array_values(array_filter(array_map('trim', explode(',', strtolower((string)$m['langs']))))),
                'enabled' => (int)$m['enabled'] === 1, 'max_tokens' => (int)$m['max_tokens'],
                'minute_calls' => $minute, 'minute_limit' => (int)$m['limit_per_minute'],
                'day_calls' => $day, 'day_limit' => (int)$m['limit_per_day'],
                'limited' => $minute >= (int)$m['limit_per_minute'] || $day >= (int)$m['limit_per_day']];
        }
        return ['schema' => 'search-models/1', 'models' => $out, 'at' => $at];
    }

    /**
     * Ask selected models and record every answer as MODEL_PROPOSAL. → model-answer/1.
     * Input: question or frame, models (ids), prompt, response (single model), budget, attempts, claims.
     */
    public function ask(array $in): array
    {
        $runId = self::id('rma');
        $at = self::now();
        $built = (new RitaSearchQueries($this->mem))->build($in);
        $question = trim((string)($in['question'] ?? ($built['frame']['question'] ?? '')));
        $queryTexts = [];
        foreach ((array)$built['queries'] as $q) if (is_array($q) && (string)($q['text'] ?? '') !== '') $queryTexts[] = (string)$q['text'];
        if ($question === '') $question = implode('; ', array_slice($queryTexts, 0, 4));
        $lang = strtolower(trim((string)($in['lang'] ?? '')));
        if ($lang !== 'ru' && $lang !== 'en') $lang = preg_match('/\p{Cyrillic}/u', $question) ? 'ru' : 'en';
        $promptIn = trim((string)($in['prompt'] ?? ''));
        $prompt = $promptIn !== '' ? $promptIn : $this->prompt($question, $queryTexts, $lang);

        $ids = [];
        foreach ((array)($in['models'] ?? []) as $x) if (is_string($x) && trim($x) !== '') $ids[] = trim($x);
        $given = trim((string)($in['response'] ?? ''));
        $claimsIn = [];
        foreach ((array)($in['claims'] ?? []) as $c) if (is_array($c)) $claimsIn[] = $c;
        $budget = (array)($in['budget'] ?? []);
        $attempts = max(1, (int)($in['attempts'] ?? 1));
        $gapId = (string)($in['gap_id'] ?? '');

        $entries = [];
        $answers = [];
        foreach ($this->models() as $id => $m) {
            if ($ids !== [] && !in_array($id, $ids, true)) continue;
            $entry = ['id' => $id, 'provider' => (string)$m['provider'], 'model' => (string)$m['model'],
                'model_version' => (string)$m['model_version'], 'status' => 'model-answered', 'say' => '',
                'origin_kind' => 'model_proposal', 'trusted' => false];
            if ((int)$m['enabled'] !== 1) {
                $entry['status'] = 'model-disabled';
                $this->recordCall($runId, $m, $lang, $prompt, '', 'model-disabled', 0, $at);
                $entries[] = $entry;
                continue;
            }
            $rate = $this->rateLimited($m, $at);
            if ($rate !== '') {
                $entry['status'] = $rate;
                $this->recordCall($runId, $m, $lang, $prompt, '', $rate, 0, $at);
                $entries[] = $entry;
                continue;
            }
            $response = $ids !== [] && count($ids) === 1 && $given !== '' ? $given : $this->respond($m, $question, $prompt, (string)($in['system'] ?? ''));
            if ($response === null || trim($response) === '') {
                $entry['status'] = 'model-unavailable';
                $this->recordCall($runId, $m, $lang, $prompt, '', 'model-unavailable', 0, $at);
                $entries[] = $entry;
                continue;
            }
            $claims = $claimsIn;
            if ($claims === []) {
                $subject = trim((string)($built['frame']['subject'] ?? ''));
                if ($subject === '') $subject = $question;
                if ($subject === '') $subject = (string)$m['model'];
                $value = mb_substr(trim($response), 0, 500);
                $claims[] = ['subject' => $subject, 'predicate' => 'model_proposal', 'value' => $value,
                    'unit' => '', 'quote' => $value, 'kind' => 'model_proposal'];
            }
            $proposal = (new RitaSourceGateway($this->mem))->proposal([
                'gap_id' => $gapId, 'provider' => (string)$m['provider'], 'model' => (string)$m['model'],
                'model_version' => (string)$m['model_version'], 'prompt' => $prompt, 'response' => $response,
                'attempts' => $attempts, 'budget' => $budget, 'claims' => $claims,
            ]);
            $status = !empty($proposal['ok']) ? 'model-answered' : (string)($proposal['code'] ?? 'model-unavailable');
            $this->recordCall($runId, $m, $lang, $prompt, $response, $status, mb_strlen($response), $at);
            $entry['status'] = $status;
            foreach ((array)($proposal['claims'] ?? []) as $c) {
                if (!is_array($c)) continue;
                $entry['claim_id'] = (string)($c['claim_id'] ?? '');
                $entry['sign'] = (string)($c['sign'] ?? '');
                $entry['claim'] = (string)($c['quote'] ?? $c['value'] ?? '');
                $entry['say'] = $this->say((string)$m['model'], (string)$entry['claim']);
                $answers[] = ['model' => (string)$m['model'], 'say' => (string)$entry['say'],
                    'claim_id' => (string)$entry['claim_id'], 'claim' => (string)$entry['claim'],
                    'sign' => (string)$entry['sign'],
                    'source_id' => (string)($proposal['source_id'] ?? ''), 'evidence_id' => (string)($proposal['evidence_id'] ?? ''),
                    'call_id' => (string)($proposal['call_id'] ?? ''), 'quarantine_status' => (string)($proposal['quarantine_status'] ?? '')];
            }
            $entry['source_id'] = (string)($proposal['source_id'] ?? '');
            $entry['evidence_id'] = (string)($proposal['evidence_id'] ?? '');
            $entry['call_id'] = (string)($proposal['call_id'] ?? '');
            $entry['quarantine_status'] = (string)($proposal['quarantine_status'] ?? '');
            $entry['threats'] = array_values((array)($proposal['threats'] ?? []));
            $entries[] = $entry;
        }

        $first = $answers[0] ?? null;
        return ['schema' => self::SCHEMA, 'id' => $runId, 'question' => $question, 'lang' => $lang,
            'prompt' => $prompt, 'models' => $entries, 'answers' => $answers,
            'provenance' => 'model_proposal', 'origin_kind' => 'model_proposal', 'trusted' => false,
            'say' => $first !== null ? (string)$first['say'] : '',
            'claim_id' => $first !== null ? (string)$first['claim_id'] : '',
            'claim' => $first !== null ? (string)$first['claim'] : '',
            'sign' => 'context', 'answered' => count($answers), 'at' => $at];
    }

    /** Call journal of external models. */
    public function callRows(array $in): array
    {
        $n = max(1, (int)($in['limit'] ?? 50));
        $out = [];
        foreach ($this->mem->rows('SELECT id, run_id, model_id, provider, model, lang, prompt_hash, response_hash, status, chars, at FROM rita_search_model_call ORDER BY at DESC LIMIT ' . $n) as $r) $out[] = $r;
        return ['schema' => 'search-model-calls/1', 'rows' => $out, 'at' => self::now()];
    }

    /** Prompt from the data template, question and the search queries of the frame. */
    private function prompt(string $question, array $queries, string $lang): string
    {
        $map = (new RitaSearchQueries($this->mem))->order('research.search.prompt');
        $tpl = (string)($map[$lang] ?? $map['ru'] ?? '');
        if ($tpl === '') $tpl = '{question}';
        return str_replace(['{question}', '{queries}'], [$question, implode('; ', $queries)], $tpl);
    }

    /** Recorded fixture first, live endpoint only when RITA_NET=on. */
    private function respond(array $m, string $question, string $prompt = '', string $system = ''): ?string
    {
        // Живой вызов модели разрешён сетью (RITA_NET=on) или отдельно — RITA_MODEL=on (Википедия выключена, локальная
        // Алиса включена). При живом вызове запись теста отвечает только на свой точный вопрос, не строкой default.
        $live = strtolower((string)getenv('RITA_NET')) === 'on' || strtolower((string)getenv('RITA_MODEL')) === 'on';
        $fixture = $this->fixture($m, $question, !$live);
        if ($fixture !== null) return $fixture;
        if (!$live) return null;
        $endpoint = trim((string)$m['endpoint']);
        if ($endpoint === '') return null;
        if (str_ends_with($endpoint, '/api/chat')) return $this->ollamaChat($m, $endpoint, $prompt !== '' ? $prompt : $question, $system);
        if (str_ends_with($endpoint, '/chat/completions')) return $this->openAiChat($m, $endpoint, $prompt !== '' ? $prompt : $question, $system);
        $ctx = stream_context_create(['http' => ['method' => 'POST', 'timeout' => 8,
            'header' => "Content-Type: application/json\r\nAccept: application/json\r\n",
            'content' => json_encode(['model' => (string)$m['model'], 'prompt' => $question], JSON_UNESCAPED_UNICODE)]]);
        $raw = @file_get_contents($endpoint, false, $ctx);
        if (!is_string($raw)) return null;
        $j = json_decode($raw, true);
        if (is_array($j)) foreach (['answer', 'text', 'response', 'content'] as $k) if (isset($j[$k]) && is_string($j[$k])) return $j[$k];
        return trim($raw);
    }

    /**
     * Локальная модель по протоколу Ollama (/api/chat): адрес из строки модели, хост можно подменить OLLAMA_HOST.
     * Ответ — текст сообщения модели; сбой или пустой ответ — null (предложения нет).
     */
    private function ollamaChat(array $m, string $endpoint, string $prompt, string $system): ?string
    {
        $host = trim((string)getenv('OLLAMA_HOST'));
        if ($host !== '') $endpoint = rtrim($host, '/') . '/api/chat';
        $messages = [];
        if (trim($system) !== '') $messages[] = ['role' => 'system', 'content' => $system];
        $messages[] = ['role' => 'user', 'content' => $prompt];
        $ctx = stream_context_create(['http' => ['method' => 'POST', 'timeout' => 90, 'ignore_errors' => true,
            'header' => "Content-Type: application/json\r\nAccept: application/json\r\n",
            'content' => json_encode(['model' => (string)$m['model'], 'stream' => false, 'messages' => $messages,
                'options' => ['temperature' => 0, 'num_predict' => max(64, min(1024, (int)$m['max_tokens']))]], JSON_UNESCAPED_UNICODE)]]);
        $raw = @file_get_contents($endpoint, false, $ctx);
        if (!is_string($raw)) return null;
        $j = json_decode($raw, true);
        $text = is_array($j) ? trim((string)($j['message']['content'] ?? '')) : '';
        return $text === '' ? null : $text;
    }

    /**
     * Локальная модель по протоколу OpenAI (llama.cpp, gpt-oss): короткое рассуждение, ответ — текст сообщения;
     * сбой или пустой ответ — null (D-520m: веса модели — дополнительный источник, Рита оценивает сама).
     */
    private function openAiChat(array $m, string $endpoint, string $prompt, string $system): ?string
    {
        // «Reasoning: low» понимает только gpt-oss; остальным моделям (Алиса) — системная строка как есть.
        $sys = str_contains((string)$m['model'], 'gpt-oss') ? trim($system . "\nReasoning: low") : trim($system);
        $messages = $sys !== '' ? [['role' => 'system', 'content' => $sys], ['role' => 'user', 'content' => $prompt]] : [['role' => 'user', 'content' => $prompt]];
        $ctx = stream_context_create(['http' => ['method' => 'POST', 'timeout' => 120, 'ignore_errors' => true,
            'header' => "Content-Type: application/json\r\nAccept: application/json\r\n",
            'content' => json_encode(['model' => (string)$m['model'], 'messages' => $messages, 'temperature' => 0,
                'max_tokens' => max(64, min(2048, (int)$m['max_tokens']))], JSON_UNESCAPED_UNICODE)]]);
        $raw = @file_get_contents($endpoint, false, $ctx);
        if (!is_string($raw)) return null;
        $j = json_decode($raw, true);
        $text = is_array($j) ? trim((string)($j['choices'][0]['message']['content'] ?? '')) : '';
        return $text === '' ? null : $text;
    }

    private function fixture(array $m, string $question, bool $allowDefault = true): ?string
    {
        $name = preg_replace('/[^a-z0-9_-]/i', '', (string)$m['id']);
        $file = $this->fixturesDir() . '/models/' . $name . '.json';
        if (!is_file($file)) return null;
        $doc = json_decode((string)file_get_contents($file), true);
        if (!is_array($doc) || !isset($doc['answers']) || !is_array($doc['answers'])) return null;
        $key = mb_strtolower(trim($question));
        $answer = $doc['answers'][$key] ?? ($allowDefault ? ($doc['answers']['default'] ?? null) : null);
        return is_string($answer) ? $answer : null;
    }

    private function rateLimited(array $m, string $at): string
    {
        $id = (string)$m['id'];
        if ($this->countCalls($id, 60, $at) >= (int)$m['limit_per_minute']) return 'model-rate-limited';
        if ($this->countCalls($id, 86400, $at) >= (int)$m['limit_per_day']) return 'model-rate-limited';
        return '';
    }

    private function countCalls(string $modelId, int $window, string $at): int
    {
        $from = gmdate('Y-m-d\TH:i:s\Z', strtotime($at) - $window);
        return (int)$this->mem->value("SELECT COUNT(*) FROM rita_search_model_call WHERE model_id = ? AND status IN ('fixture', 'live', 'model-answered') AND at >= ?", [$modelId, $from]);
    }

    private function recordCall(string $runId, array $m, string $lang, string $prompt, string $response, string $status, int $chars, string $at): void
    {
        $this->mem->exec('INSERT INTO rita_search_model_call (id, run_id, model_id, provider, model, lang, prompt_hash, response_hash, status, chars, at, source) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [self::id('rmcl'), $runId, (string)$m['id'], (string)$m['provider'], (string)$m['model'], $lang,
             hash('sha256', $prompt), $response !== '' ? hash('sha256', $response) : '', $status, $chars, $at, 'research-search']);
    }

    /** Provenance phrase of a model proposal from data rows, with the model name substituted. */
    private function say(string $model, string $claim): string
    {
        $row = $this->mem->row("SELECT say FROM rita_provenance_say WHERE key_name = 'model_proposal' ORDER BY n LIMIT 1");
        $say = is_array($row) ? (string)($row['say'] ?? '') : '';
        if ($say === '') return '';
        return str_replace(['{model}', '{claim}'], [$model, $claim], $say);
    }

    private function fixturesDir(): string
    {
        return dirname(__DIR__, 3) . '/exam/fixtures/research';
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
