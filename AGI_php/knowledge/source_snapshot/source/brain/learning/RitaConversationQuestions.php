<?php
declare(strict_types=1);

/** Временные вопросы Риты о пробеле понимания в обычном разговоре. */
final class RitaConversationQuestions
{
    private bool $available = true;
    private bool $initialized = false;

    public function __construct(private RitaMemory $mem, private ?RitaCurious $curious = null) {}

    private function ensure(): bool
    {
        if ($this->initialized) return $this->available;
        $this->initialized = true;
        try {
            $this->mem->pdo->exec("CREATE TABLE IF NOT EXISTS rita_conversation_question (
            id TEXT PRIMARY KEY, session TEXT NOT NULL, turn INTEGER NOT NULL, original TEXT NOT NULL,
            reason TEXT NOT NULL, term TEXT, question TEXT NOT NULL, basis TEXT NOT NULL, context TEXT NOT NULL,
            status TEXT NOT NULL DEFAULT 'waiting', response TEXT, response_kind TEXT, responded_at TEXT,
            UNIQUE (session, original, reason)
        )");
            $this->mem->pdo->exec("CREATE TABLE IF NOT EXISTS rita_conversation_question_response (
            id TEXT PRIMARY KEY, question_id TEXT NOT NULL, response TEXT NOT NULL, kind TEXT NOT NULL, at TEXT NOT NULL
        )");
            $this->mem->pdo->exec('CREATE INDEX IF NOT EXISTS rita_conversation_question_open ON rita_conversation_question (session, status, turn)');
        } catch (Throwable) { $this->available = false; }
        return $this->available;
    }

    /** Ответ на явное «отложи» или «не знаю», либо на обычный ответ человека. */
    public function resolve(string $session, string $text): ?array
    {
        if (!$this->available) return null;
        try { $q = $this->mem->row("SELECT * FROM rita_conversation_question WHERE session = ? AND status = 'waiting' ORDER BY turn DESC LIMIT 1", [$session]); }
        catch (Throwable) { return null; }
        if (!$q || trim($text) === '' || str_contains($text, '?')) return null;
        $kind = $this->responseKind($text);
        if ($kind === null) {
            $kind = $this->addressedAnswerKind($q, $text);
            if ($kind === null) return null;
            if ($kind === 'incomplete') return ['question_id' => $q['id'], 'status' => 'waiting', 'kind' => $kind, 'original' => $q['original'], 'answer' => trim($text)];
        }
        $kind ??= 'answer';
        $now = gmdate('c'); $id = bin2hex(random_bytes(16));
        $this->mem->pdo->beginTransaction();
        try {
            $this->mem->exec('INSERT INTO rita_conversation_question_response (id, question_id, response, kind, at) VALUES (?, ?, ?, ?, ?)', [$id, $q['id'], trim($text), $kind, $now]);
            $status = $kind === 'defer' ? 'deferred' : 'answered';
            $this->mem->exec('UPDATE rita_conversation_question SET status = ?, response = ?, response_kind = ?, responded_at = ? WHERE id = ?', [$status, trim($text), $kind, $now, $q['id']]);
            $this->mem->pdo->commit();
        } catch (Throwable $e) { $this->mem->pdo->rollBack(); throw $e; }
        return ['question_id' => $q['id'], 'status' => $status, 'kind' => $kind, 'original' => $q['original'], 'answer' => trim($text)];
    }

    /** Создать вопрос только при фактическом отказе; правильный ответ не считается знанием. */
    public function create(string $session, int $turn, string $original, string $query, array $claims, array $mind, array $facts): ?array
    {
        if ($this->responseKind($original) !== null) return null;
        $reason = null; $term = null;
        foreach ($claims as $claim) {
            $kind = (string)($claim['kind'] ?? '');
            if ($kind === 'unknown_word') { $reason = 'unknown_word'; $term = (string)($claim['values']['word'] ?? ''); break; }
            if ($kind === 'no_relation') {
                $reason = 'missing_relation'; $term = (string)($claim['roles']['theme'] ?? '');
                // Собеседнику — имя понятия, а не его код («война», а не «obj:historical_war», D-629m).
                if (preg_match('/^(obj|act|prop):/u', $term)) $term = (string)($this->mem->value('SELECT head FROM rita_concept WHERE id = ?', [$term]) ?? $term);
                break;
            }
            if ($kind === 'not_understood') {
                $reason = (($mind['rivals'] ?? []) !== [] ? 'ambiguous' : (($mind['open'] ?? []) !== [] ? 'incomplete' : 'unclear'));
                break;
            }
        }
        if ($reason === null) return null;
        if (!$this->ensure()) return null;
        $rule = $this->mem->row('SELECT say FROM rita_mind_say WHERE key_name = ? AND n = 1', ['question.' . $reason]);
        if (!$rule) return null;
        $open = array_values(array_filter(array_map(fn($w) => is_array($w) ? ($w['lemma'] ?? null) : (is_string($w) ? $w : null), (array)($mind['open'] ?? []))));
        $curiousGaps = [];
        if ($this->curious !== null) {
            try { $curiousGaps = $this->curious->questions($original, $open, 1); }
            catch (Throwable) { $contextCuriousError = true; }
        }
        $context = ['query' => $query, 'open' => array_slice($open, 0, 12),
            'frame' => $mind['frame'] ?? null, 'rivals' => array_slice((array)($mind['rivals'] ?? []), 0, 4),
            'curious' => $curiousGaps,
            'curious_error' => !empty($contextCuriousError),
            'ask_available' => class_exists('RitaAsk') && RitaAsk::available(),
            'facts' => array_intersect_key($facts, array_flip(['focus', 'field_hit', 'last_query'])),
            'claims' => array_map(fn($c) => ['kind' => $c['kind'] ?? '', 'status' => $c['status'] ?? '', 'proof' => $c['proof'] ?? []], $claims)];
        $basis = ['original' => $original, 'query' => $query, 'move' => 'clarify', 'claims' => $context['claims'], 'open' => $context['open']];
        $vars = ['term' => $term !== null && $term !== '' ? $term : implode(', ', $context['open']), 'original' => $original];
        $question = preg_replace_callback('/\{(\w+)\}/', fn($m) => (string)($vars[$m[1]] ?? ''), (string)$rule['say']);
        $key = sha1($session . '|' . $original . '|' . $reason);
        $this->mem->exec("INSERT INTO rita_conversation_question (id, session, turn, original, reason, term, question, basis, context) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?) ON CONFLICT(id) DO UPDATE SET turn=excluded.turn, term=excluded.term, question=excluded.question, basis=excluded.basis, context=excluded.context, status='waiting', response=NULL, response_kind=NULL, responded_at=NULL", [$key, $session, $turn, $original, $reason, $term, $question, json_encode($basis, JSON_UNESCAPED_UNICODE), json_encode($context, JSON_UNESCAPED_UNICODE)]);
        $row = $this->mem->row('SELECT * FROM rita_conversation_question WHERE id = ?', [$key]);
        return $row ? ['id' => $key, 'reason' => $reason, 'question' => $question, 'basis' => $basis, 'context' => $context] : null;
    }

    public function pending(string $session): array
    {
        if (!$this->available) return [];
        try { return $this->mem->rows("SELECT * FROM rita_conversation_question WHERE session = ? AND status IN ('waiting','deferred') ORDER BY turn", [$session]); }
        catch (Throwable) { return []; }
    }

    private function responseKind(string $text): ?string
    {
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'question.response' AND version = 1 ORDER BY n") as $r) {
            foreach (explode('|', (string)$r['dir']) as $word) if (preg_match('/^' . preg_quote(trim($word), '/') . '[,.!\s]*$/ui', trim($text))) return (string)$r['key_name'];
        }
        return null;
    }

    private function addressedAnswerKind(array $question, string $text): ?string
    {
        if (($question['reason'] ?? '') !== 'unknown_word') return null;
        $term = trim((string)($question['term'] ?? ''));
        if ($term === '') return null;
        $term = preg_replace('/^(?:obj|act|prop|lex):/u', '', $term) ?? $term;
        $term = str_replace('_', ' ', trim($term));
        if ($term === '') return null;
        $rules = $this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'question.definition' AND version = 1 ORDER BY n");
        foreach ($rules as $rule) {
            $pattern = str_replace('{term}', preg_quote($term, '~'), (string)$rule['dir']);
            $matches = [];
            if (@preg_match('~' . $pattern . '~ui', trim($text), $matches) !== 1) continue;
            if ((string)$rule['key_name'] !== 'answer') return (string)$rule['key_name'];
            $definition = trim((string)($matches[1] ?? ''));
            if (!$this->meaningfulDefinition($term, $definition)) return 'incomplete';
            return 'answer';
        }
        return null;
    }

    /** @var array<string,string>|null слово определения → роль (learn.definition: copula — связка, neg — отрицание) */
    private ?array $defWords = null;

    /** Слова-связки и отрицания определения — строки rita_order (Rita/kb/99-book-questions.sql), не код. */
    private function definitionWords(): array
    {
        if ($this->defWords !== null) return $this->defWords;
        $this->defWords = [];
        try {
            foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'learn.definition' AND version = 1 ORDER BY n") as $r) {
                $this->defWords[mb_strtolower((string)$r['key_name'], 'UTF-8')] = (string)$r['dir'];
            }
        } catch (Throwable) {}
        return $this->defWords;
    }

    /** Проверяет минимальное содержание определения, не выдавая форму за доказанное знание. */
    private function meaningfulDefinition(string $term, string $definition): bool
    {
        $term = mb_strtolower(trim($term), 'UTF-8');
        $definition = preg_replace('/[.!?]+$/u', '', mb_strtolower($definition, 'UTF-8')) ?? '';
        $definition = trim($definition);
        if ($definition === '' || preg_match('/(?<![\p{L}\p{N}_])' . preg_quote($term, '/') . '(?![\p{L}\p{N}_])/u', $definition) === 1) return false;
        $first = preg_split('/\s+/u', $definition, 2)[0] ?? '';
        if (($this->definitionWords()[$first] ?? '') === 'neg') return false;

        // Определение принимается лишь если его главное слово уже распознаётся
        // словарём или картиной мира; неизвестный набор слов остаётся на уточнении.
        foreach (preg_split('/\s+/u', $definition, -1, PREG_SPLIT_NO_EMPTY) ?: [] as $word) {
            $word = trim($word, "\"'«»,;:()[]{}");
            if ($word === '' || ($this->definitionWords()[$word] ?? '') === 'copula') continue;
            $analysis = (new RitaWord($this->mem))->analyze($word);
            foreach ($analysis as $row) {
                if (in_array((string)($row['pos'] ?? ''), ['NOUN', 'ADJ'], true)) return true;
            }
        }
        return false;
    }
}
