<?php
declare(strict_types=1);

/**
 * Изолированный приём книги. Порт содержит копию правил Риты и отдельные
 * таблицы кандидатов; Rita/kb и память машины этим модулем не меняются.
 */
require_once __DIR__ . '/../core/think/RitaThink.php';
require_once __DIR__ . '/RitaRead.php';
require_once __DIR__ . '/RitaBookQuestions.php';

final class RitaBookIngest
{
    private const FORMATS = ['txt', 'md', 'fb2', 'epub'];

    private RitaMemory $mem;
    private RitaWord $word;

    public function __construct(string $port, ?string $root = null)
    {
        if ($port === '' || $port === ':memory:' || str_starts_with($port, 'file:') || is_link($port)) {
            throw new InvalidArgumentException('Нужен отдельный файл портового хранилища');
        }
        $root ??= dirname(__DIR__, 2);
        if (file_exists($port)) {
            $stat = stat($port);
            if (!$stat || $stat['nlink'] !== 1 || !is_file($port)) throw new InvalidArgumentException('Недопустимый файл порта');
            $check = new PDO('sqlite:file:' . str_replace(['%', '?', '#'], ['%25', '%3f', '%23'], $port) . '?mode=ro');
            try { $marker = $check->query("SELECT value FROM rita_book_ingest_port WHERE value = 'isolated-v1'")->fetchColumn(); }
            catch (Throwable) { $marker = false; }
            $check = null;
            if (!$marker) throw new InvalidArgumentException('Существующий файл не является портом чтения');
        } else {
            $handle = @fopen($port, 'x');
            if (!$handle) throw new InvalidArgumentException('Не удалось создать отдельный порт');
            fclose($handle);
        }
        $oldSync = getenv('RITA_AUTOSYNC');
        putenv('RITA_AUTOSYNC=off');
        try {
            $this->mem = RitaMemory::open($port);
            $memory = sys_get_temp_dir() . '/rita-book-ingest-memory-' . bin2hex(random_bytes(16));
            $this->mem->deploy($root . '/kb', $memory, $root . '/lex');
        } finally {
            putenv($oldSync === false ? 'RITA_AUTOSYNC' : 'RITA_AUTOSYNC=' . $oldSync);
        }
        $this->schema();
        $this->word = new RitaWord($this->mem);
    }

    /** Записать один локальный файл и вернуть только данные портового хранилища. */
    public function ingest(string $path, array $metadata): array
    {
        $oldSync = getenv('RITA_AUTOSYNC');
        putenv('RITA_AUTOSYNC=off');
        try {
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if (!in_array($ext, self::FORMATS, true)) {
            return ['ok' => false, 'status' => 'unsupported', 'format' => $ext ?: null, 'candidates' => []];
        }
        if (!is_file($path) || !is_readable($path)) {
            return ['ok' => false, 'status' => 'refused', 'reason' => 'file.unavailable', 'candidates' => []];
        }
        foreach (['url', 'finalUrl', 'title', 'author', 'format'] as $key) {
            if (array_key_exists($key, $metadata) && !is_string($metadata[$key]) && $metadata[$key] !== null) {
                throw new InvalidArgumentException("Метаданные {$key} должны быть строкой или null");
            }
        }
        $book = RitaRead::extract($path);
        $format = strtolower((string)(($metadata['format'] ?? null) ?: $book['format'] ?: $ext));
        if ($format !== $ext) throw new InvalidArgumentException('Формат метаданных не совпадает с расширением файла');
        $source = (string)(($metadata['finalUrl'] ?? null) ?: ($metadata['url'] ?? null) ?: 'file://' . realpath($path));
        $title = (string)(($metadata['title'] ?? null) ?: $book['title'] ?: pathinfo($path, PATHINFO_FILENAME));
        $author = $metadata['author'] ?? $book['author'] ?? null;
        $metadata['extraction_version'] = 'rita-book-ingest-1';
        $bookId = 'book:' . substr(sha1($source . '|' . $title . '|' . sha1_file($path)), 0, 32);
        $reader = new RitaRead($this->mem, $this->word, false);
        $sentences = $reader->sentences($book);
        $assess = $reader->assess($book, $sentences);
        if (!$sentences) return ['ok' => false, 'status' => 'refused', 'reason' => 'text.empty', 'candidates' => []];

        $this->mem->pdo->beginTransaction();
        try {
            $parsed = $this->parse($reader, $sentences, $bookId, $book);
            $know = $this->knowSummary($book, $sentences, $bookId, $title);
            $this->mem->exec('DELETE FROM rita_book_ingest_candidate WHERE source_id = ?', [$bookId]);
            $this->mem->exec('DELETE FROM rita_book_ingest_sentence WHERE source_id = ?', [$bookId]);
            $this->mem->exec('REPLACE INTO rita_book_ingest_source (id, source, final_source, book, author, format, assess, know, status, metadata) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                $bookId, (string)(($metadata['url'] ?? null) ?: $source), (string)(($metadata['finalUrl'] ?? null) ?: $source), $title, $author, $format,
                json_encode($assess, JSON_UNESCAPED_UNICODE), json_encode($know, JSON_UNESCAPED_UNICODE), 'candidate', json_encode($metadata, JSON_UNESCAPED_UNICODE),
            ]);
            foreach ($parsed as $row) {
                $this->mem->exec('INSERT INTO rita_book_ingest_sentence (source_id, n, chapter, page, quote, status, position) VALUES (?, ?, ?, ?, ?, ?, ?)', [
                    $bookId, $row['n'], $row['chapter'], $row['page'], $row['quote'], $row['status'], json_encode($row['position'], JSON_UNESCAPED_UNICODE),
                ]);
                foreach ($row['candidates'] as $candidate) {
                    $id = substr(sha1($bookId . '|' . $row['n'] . '|' . json_encode($candidate, JSON_UNESCAPED_UNICODE)), 0, 40);
                    $this->mem->exec('REPLACE INTO rita_book_ingest_candidate (id, source_id, book, chapter, page, quote, position, assertion, relation, classification, parse_score, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                        $id, $bookId, $title, $row['chapter'], $row['page'], $row['quote'], json_encode($row['position'], JSON_UNESCAPED_UNICODE),
                        json_encode($candidate['assertion'], JSON_UNESCAPED_UNICODE), $candidate['relation'], $candidate['classification'], $candidate['score'], $candidate['status'],
                    ]);
                }
            }
            (new RitaBookQuestions($this->mem))->build($bookId);
            $this->mem->pdo->commit();
        } catch (Throwable $e) {
            if ($this->mem->pdo->inTransaction()) $this->mem->pdo->rollBack();
            throw $e;
        }
        return ['ok' => true, 'status' => 'stored', 'source' => $bookId, 'book' => $title, 'format' => $format, 'assess' => $assess, 'know' => $know,
            'sentences' => count($parsed), 'candidates' => $this->candidates($bookId)];
        } finally {
            putenv($oldSync === false ? 'RITA_AUTOSYNC' : 'RITA_AUTOSYNC=' . $oldSync);
        }
    }

    public function source(string $id): array
    {
        $source = $this->mem->row('SELECT * FROM rita_book_ingest_source WHERE id = ?', [$id]);
        return ['source' => $source, 'sentences' => $this->mem->rows('SELECT * FROM rita_book_ingest_sentence WHERE source_id = ? ORDER BY n', [$id]), 'candidates' => $this->candidates($id)];
    }

    public function questions(string $status = 'waiting', int $limit = 50): array
    {
        return (new RitaBookQuestions($this->mem))->list($status, $limit);
    }

    public function nextQuestion(): ?array
    {
        return (new RitaBookQuestions($this->mem))->next(1)[0] ?? null;
    }

    public function answerQuestion(string $id, string $text, bool $unknown = false): array
    {
        return (new RitaBookQuestions($this->mem))->answer($id, $text, $unknown);
    }

    public function deferQuestion(string $id): array
    {
        return (new RitaBookQuestions($this->mem))->defer($id);
    }

    private function parse(RitaRead $reader, array $sentences, string $bookId, array $book): array
    {
        $trace = new RitaTrace(); $world = new RitaWorld($this->mem, $trace);
        $parser = new RitaSentence($this->word, $this->mem, $trace, fn(string $l): bool => $this->word->senses($l) !== [] || $world->findByName($l, []) !== null);
        $learner = new RitaLearn($this->mem, $world, $this->word); $out = []; $prev = null; $chapterNow = null;
        $chapterIndex = 0; $offset = 0;
        foreach ($sentences as $n0 => [$chapter, $text]) {
            while (isset($book['chapters'][$chapterIndex]) && $book['chapters'][$chapterIndex][0] !== $chapter) { $chapterIndex++; $offset = 0; }
            $raw = $book['chapters'][$chapterIndex][1] ?? '';
            $pattern = preg_quote($text, '/');
            $pattern = preg_replace('/\s+/u', '\\s+', $pattern);
            // Знак ударения «+» допускается перед любой русской буквой (в тексте он стоит только у гласных).
            $pattern = preg_replace('/(?=\\p{Cyrillic})/u', '\\+?', $pattern);
            if (!preg_match('/' . $pattern . '/u', $raw, $match, PREG_OFFSET_CAPTURE, $offset)) {
                if (isset($book['chapters'][$chapterIndex + 1]) && $book['chapters'][$chapterIndex + 1][0] === $chapter) {
                    $raw = $book['chapters'][++$chapterIndex][1]; $offset = 0;
                }
                if (!preg_match('/' . $pattern . '/u', $raw, $match, PREG_OFFSET_CAPTURE, $offset)) throw new RuntimeException('Не удалось восстановить точную цитату');
            }
            $quote = $match[0][0]; $offset = $match[0][1] + strlen($quote);
            if ($chapter !== $chapterNow) { $chapterNow = $chapter; $prev = null; }
            $status = 'skipped'; $claims = [];
            if (!preg_match('/[?!]\s*[»"]?$/u', $text) && mb_strlen($text) <= 400 && mb_strlen($text) >= 8) {
                $r = $reader->readSentence($parser, $world, $learner, $text, $prev, $bookId . ':' . ($n0 + 1)); $status = (string)$r['status']; $claims = $r['claims']; $prev = $r['subject'];
            } else $prev = null;
            $page = null;
            $rows = [];
            foreach ($claims as $claim) {
                $relation = (string)($claim[0] ?? '');
                $rows[] = ['assertion' => ['subject' => $claim[1] ?? null, 'object' => $claim[2] ?? null, 'note' => $claim[3] ?? null],
                    'relation' => $relation ?: null, 'classification' => in_array($relation, ['is_a', 'has_part'], true) ? 'relation' : 'assertion',
                    'score' => $status === 'conflict' ? 0.4 : ($status === 'review' ? 0.5 : 1.0), 'status' => $status === 'conflict' ? 'conflict' : ($status === 'review' || $status === 'unbound' ? 'unsorted' : 'candidate')];
            }
            $out[] = ['n' => $n0 + 1, 'chapter' => $chapter !== '' ? (string)$chapter : null, 'page' => $page, 'quote' => $quote, 'status' => $status,
                'position' => ['sentence' => $n0 + 1, 'chapter' => $chapter !== '' ? $chapter : null, 'page' => $page], 'candidates' => $rows];
        }
        return $out;
    }

    private function knowSummary(array $book, array $sentences, string $id, string $title): array
    {
            $trace = new RitaTrace(); $world = new RitaWorld($this->mem, $trace); $word = $this->word;
            $speak = new RitaSpeak($word, $world, new RitaBranch($this->mem, $trace), $this->mem, $trace);
            $gist = new RitaGist($this->mem, $world, new RitaTextEntities($this->mem, $world, $word), new RitaProcessAbstract($this->mem, $world), fn($c, $k, $n = 'sg', $mods = []) => $speak->phrase($c, $k, $n, $mods), $word);
            $text = implode("\n\n", array_column($book['chapters'], 1));
            $read = $gist->read($text, $id, $title, 'book');
            return (new RitaKnow($this->mem, $world, $gist, new RitaTime($this->mem)))->sort($read, $title, 'book');
    }

    private function candidates(string $id): array
    {
        return array_map(function (array $r): array { $r['assertion'] = json_decode((string)$r['assertion'], true); $r['position'] = json_decode((string)$r['position'], true); return $r; }, $this->mem->rows('SELECT * FROM rita_book_ingest_candidate WHERE source_id = ? ORDER BY chapter, page, id', [$id]));
    }

    private function schema(): void
    {
        $this->mem->pdo->exec("CREATE TABLE IF NOT EXISTS rita_book_ingest_port (value TEXT PRIMARY KEY); INSERT OR IGNORE INTO rita_book_ingest_port VALUES ('isolated-v1')");
        $this->mem->pdo->exec("CREATE TABLE IF NOT EXISTS rita_book_ingest_source (id TEXT PRIMARY KEY, source TEXT NOT NULL, final_source TEXT NOT NULL, book TEXT NOT NULL, author TEXT, format TEXT NOT NULL, assess TEXT NOT NULL, know TEXT NOT NULL, status TEXT NOT NULL, metadata TEXT NOT NULL)");
        $this->mem->pdo->exec("CREATE TABLE IF NOT EXISTS rita_book_ingest_sentence (source_id TEXT NOT NULL, n INTEGER NOT NULL, chapter TEXT, page INTEGER, quote TEXT NOT NULL, status TEXT NOT NULL, position TEXT NOT NULL, PRIMARY KEY (source_id, n))");
        $this->mem->pdo->exec("CREATE TABLE IF NOT EXISTS rita_book_ingest_candidate (id TEXT PRIMARY KEY, source_id TEXT NOT NULL, book TEXT NOT NULL, chapter TEXT, page INTEGER, quote TEXT NOT NULL, position TEXT NOT NULL, assertion TEXT NOT NULL, relation TEXT, classification TEXT NOT NULL, parse_score REAL NOT NULL, status TEXT NOT NULL)");
    }
}
