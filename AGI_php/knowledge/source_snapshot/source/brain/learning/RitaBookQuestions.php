<?php
declare(strict_types=1);

/**
 * Очередь вопросов по отказам книжного разбора.
 * Все строки речи приходят из rita_book_question_rule; ответы остаются в порту.
 */
final class RitaBookQuestions
{
    private const STATUSES = ['waiting', 'answered', 'deferred', 'obsolete'];

    public function __construct(private RitaMemory $mem)
    {
        $this->mem->pdo->exec("CREATE TABLE IF NOT EXISTS rita_book_question (
            id TEXT PRIMARY KEY, source_id TEXT NOT NULL, candidate_id TEXT, sentence_n INTEGER NOT NULL,
            reason TEXT NOT NULL, book TEXT NOT NULL, chapter TEXT, page INTEGER, quote TEXT NOT NULL,
            context TEXT NOT NULL, question TEXT NOT NULL, status TEXT NOT NULL DEFAULT 'waiting',
            answer TEXT, answer_kind TEXT, answered_at TEXT, deferred_at TEXT
        )");
        $this->mem->pdo->exec("CREATE TABLE IF NOT EXISTS rita_book_question_response (
            id TEXT PRIMARY KEY, question_id TEXT NOT NULL, response TEXT NOT NULL, kind TEXT NOT NULL,
            accepted INTEGER NOT NULL DEFAULT 0, at TEXT NOT NULL
        )");
        $this->mem->pdo->exec('CREATE INDEX IF NOT EXISTS rita_book_question_status ON rita_book_question (status, id)');
    }

    /** Создать вопросы из фактических статусов предложения и кандидатов. */
    public function build(string $sourceId): int
    {
        $source = $this->mem->row('SELECT book FROM rita_book_ingest_source WHERE id = ?', [$sourceId]);
        if (!$source) return 0;
        $rows = $this->mem->rows('SELECT * FROM rita_book_ingest_sentence WHERE source_id = ? ORDER BY n', [$sourceId]);
        $this->mem->exec("UPDATE rita_book_question SET status = 'obsolete' WHERE source_id = ? AND status = 'waiting'", [$sourceId]);
        $made = 0;
        foreach ($rows as $sentence) {
            $candidates = $this->mem->rows("SELECT * FROM rita_book_ingest_candidate WHERE source_id = ? AND json_extract(position, '$.sentence') = ? ORDER BY id", [$sourceId, $sentence['n']]);
            if ($candidates === []) {
                if (in_array($sentence['status'], ['not_understood', 'review'], true)) $made += $this->insert($sourceId, null, $source['book'], $sentence, 'unparsed', ['quote' => $sentence['quote'], 'read_status' => $sentence['status']]);
                continue;
            }
            foreach ($candidates as $candidate) {
                $candidate['n'] = $sentence['n'];
                $assertion = json_decode((string)$candidate['assertion'], true) ?: [];
                $reason = $this->reason($candidate, $assertion, $sourceId);
                if ($reason === null) continue;
                $context = ['subject' => $assertion['subject'] ?? null, 'object' => $assertion['object'] ?? null,
                    'relation' => $candidate['relation'] ?: null, 'classification' => $candidate['classification'], 'quote' => $candidate['quote']];
                $made += $this->insert($sourceId, (string)$candidate['id'], $source['book'], $candidate, $reason, $context);
            }
        }
        return $made;
    }

    public function next(int $limit = 1): array
    {
        $limit = max(1, min(100, $limit));
        return $this->rows("SELECT * FROM rita_book_question WHERE status = 'waiting' ORDER BY id LIMIT {$limit}");
    }

    public function list(string $status = 'waiting', int $limit = 50): array
    {
        if (!in_array($status, self::STATUSES, true)) throw new InvalidArgumentException('Invalid question status');
        $limit = max(1, min(200, $limit));
        return $this->rows("SELECT * FROM rita_book_question WHERE status = ? ORDER BY id LIMIT {$limit}", [$status]);
    }

    public function defer(string $id): array
    {
        $this->change($id, 'deferred', null, null);
        return $this->get($id);
    }

    public function answer(string $id, string $text, bool $unknown = false): array
    {
        $text = trim($text);
        $question = $this->get($id);
        if (!in_array($question['status'], ['waiting', 'deferred'], true)) throw new InvalidArgumentException('Question is not open');
        if ($unknown) $text = 'unknown';
        $kind = $unknown ? 'unknown' : ($text === '' ? 'empty' : ($this->relevant($question, $text) ? 'review' : 'unrelated'));
        $accepted = $kind === 'unknown';
        $now = gmdate('c');
        $responseId = bin2hex(random_bytes(20));
        $this->mem->pdo->beginTransaction();
        try {
            $this->mem->exec('INSERT INTO rita_book_question_response (id, question_id, response, kind, accepted, at) VALUES (?, ?, ?, ?, ?, ?)', [$responseId, $id, $text, $kind, $accepted ? 1 : 0, $now]);
            if ($accepted) $this->change($id, 'answered', $text, $kind);
            $this->mem->pdo->commit();
        } catch (Throwable $e) {
            $this->mem->pdo->rollBack();
            throw $e;
        }
        return [...$this->get($id), 'accepted' => $accepted, 'answer_kind' => $kind];
    }

    private function insert(string $sourceId, ?string $candidateId, string $book, array $row, string $reason, array $context): int
    {
        $rule = $this->mem->row('SELECT template FROM rita_book_question_rule WHERE reason = ?', [$reason]);
        if (!$rule) throw new RuntimeException('Missing question rule: ' . $reason);
        $term = $this->term($context);
        $question = strtr((string)$rule['template'], ['{book}' => $book, '{chapter}' => (string)($row['chapter'] ?? ''), '{page}' => (string)($row['page'] ?? ''), '{quote}' => (string)$row['quote'], '{term}' => $term,
            '{subject}' => (string)($context['subject'] ?? ''), '{object}' => (string)($context['object'] ?? ''), '{relation}' => (string)($context['relation'] ?? '')]);
        $id = substr(sha1($sourceId . '|' . ($candidateId ?? $row['n']) . '|' . $reason), 0, 40);
        $this->mem->exec("INSERT INTO rita_book_question (id, source_id, candidate_id, sentence_n, reason, book, chapter, page, quote, context, question) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?) ON CONFLICT(id) DO UPDATE SET book=excluded.book, chapter=excluded.chapter, page=excluded.page, quote=excluded.quote, context=excluded.context, question=excluded.question, status=CASE WHEN status='obsolete' THEN 'waiting' ELSE status END",
            [$id, $sourceId, $candidateId, (int)$row['n'], $reason, $book, $row['chapter'] ?: null, $row['page'] === null ? null : (int)$row['page'], $row['quote'], json_encode($context, JSON_UNESCAPED_UNICODE), $question]);
        return 1;
    }

    private function reason(array $candidate, array $assertion, string $sourceId): ?string
    {
        if ($candidate['status'] === 'conflict') return 'contradiction';
        if (preg_match('/^(new|name):/u', (string)($assertion['subject'] ?? ''))) return 'missing_entity';
        if (preg_match('/^(new|name):/u', (string)($assertion['object'] ?? ''))) return 'missing_entity';
        if ($candidate['status'] !== 'unsorted') return null;
        if ($candidate['classification'] === 'assertion' && ($assertion['subject'] ?? null) === null) return 'missing_entity';
        if (($candidate['relation'] ?? null) === null) return 'missing_link';
        return $candidate['classification'] === 'assertion' ? 'ambiguous_role' : 'ambiguous_word';
    }

    private function relevant(array $question, string $answer): bool
    {
        $words = $this->words((string)$answer);
        if (count($words) < 1) return false;
        $context = is_array($question['context'] ?? null) ? $question['context'] : (json_decode((string)($question['context'] ?? ''), true) ?: []);
        $need = array_unique(array_merge($this->words((string)($context['subject'] ?? '')), $this->words((string)($context['object'] ?? '')), $this->words((string)$question['quote'])));
        foreach ($need as $word) if (mb_strlen($word) > 3 && in_array($word, $words, true)) return true;
        return false;
    }

    private function words(string $text): array
    {
        preg_match_all('/[\p{L}\p{N}]{3,}/u', mb_strtolower($text), $m);
        return array_values(array_unique($m[0] ?? []));
    }

    private function term(array $context): string
    {
        foreach (['subject', 'object'] as $key) {
            if (preg_match('/^(new|name):/u', (string)($context[$key] ?? ''))) return (string)$context[$key];
        }
        return (string)($context['subject'] ?? $context['object'] ?? '');
    }

    private function change(string $id, string $status, ?string $answer, ?string $kind): void
    {
        $current = $this->mem->row('SELECT status FROM rita_book_question WHERE id = ?', [$id]);
        if (!$current) throw new InvalidArgumentException('Question not found');
        if (!in_array($current['status'], ['waiting', 'deferred'], true)) throw new InvalidArgumentException('Question is not open');
        $now = gmdate('c');
        $this->mem->exec('UPDATE rita_book_question SET status = ?, answer = COALESCE(?, answer), answer_kind = COALESCE(?, answer_kind), answered_at = CASE WHEN ? = \'answered\' THEN ? ELSE answered_at END, deferred_at = CASE WHEN ? = \'deferred\' THEN ? ELSE deferred_at END WHERE id = ?', [$status, $answer, $kind, $status, $now, $status, $now, $id]);
    }

    private function get(string $id): array
    {
        $row = $this->mem->row('SELECT * FROM rita_book_question WHERE id = ?', [$id]);
        if (!$row) throw new InvalidArgumentException('Question not found');
        $row['context'] = json_decode((string)$row['context'], true) ?: [];
        return $row;
    }

    private function rows(string $sql, array $params = []): array
    {
        return array_map(function (array $row): array { $row['context'] = json_decode((string)$row['context'], true) ?: []; return $row; }, $this->mem->rows($sql, $params));
    }
}
