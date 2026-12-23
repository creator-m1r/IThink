<?php
declare(strict_types=1);

/**
 * Отдельное временное хранилище извлечённых кандидатов.
 * Оно намеренно не использует RitaMemory и не знает постоянных таблиц: кандидат не может попасть в точный контур
 * через обычный запрос. Перенос пока возвращает пакет и отказ, потому что проверяемого полномочия постоянного слоя нет.
 */
final class RitaCandidateStore
{
    public const STATUSES = ['candidate', 'unsorted', 'conflict'];
    public const FORMAT = 'rita-candidate-transfer/1';

    public function __construct(private PDO $pdo)
    {
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        if ($this->pdo->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'sqlite') throw new InvalidArgumentException('Требуется отдельный файл SQLite.');
        $databases = $this->pdo->query('PRAGMA database_list')->fetchAll();
        if (count($databases) !== 1 || ($databases[0]['file'] ?? '') === '') throw new InvalidArgumentException('Требуется отдельный файл SQLite без присоединённых баз.');
        $objects = $this->pdo->query("SELECT name FROM sqlite_master WHERE name NOT LIKE 'sqlite_%'")->fetchAll(PDO::FETCH_COLUMN);
        foreach ($objects as $name) {
            if (!in_array($name, ['candidate', 'candidate_status', 'candidate_decision', 'candidate_journal'], true)) throw new InvalidArgumentException('База содержит посторонние объекты.');
        }
        $this->pdo->exec('PRAGMA foreign_keys = ON');
        $this->pdo->exec('PRAGMA journal_mode = WAL');
        $this->pdo->exec('CREATE TABLE IF NOT EXISTS candidate (' .
            'id TEXT PRIMARY KEY, fingerprint TEXT NOT NULL UNIQUE, source_json TEXT NOT NULL, book TEXT NOT NULL,' .
            'chapter_page TEXT NULL, quote TEXT NOT NULL, position_json TEXT NOT NULL, entities_json TEXT NOT NULL,' .
            'relations_json TEXT NOT NULL, scope TEXT NOT NULL, sorting_rule TEXT NOT NULL, status TEXT NOT NULL,' .
            'basis_refs_json TEXT NOT NULL, created_at TEXT NOT NULL, updated_at TEXT NOT NULL,' .
            'CHECK(status IN (\'candidate\', \'unsorted\', \'conflict\'))' .
            ')');
        $this->pdo->exec('CREATE INDEX IF NOT EXISTS candidate_status ON candidate(status)');
        $this->pdo->exec('CREATE TABLE IF NOT EXISTS candidate_decision (' .
            'id INTEGER PRIMARY KEY AUTOINCREMENT, candidate_id TEXT NOT NULL, decision TEXT NOT NULL,' .
            'reason TEXT NOT NULL, actor TEXT NOT NULL, at TEXT NOT NULL, FOREIGN KEY(candidate_id) REFERENCES candidate(id)' .
            ')');
        $this->pdo->exec('CREATE TABLE IF NOT EXISTS candidate_journal (' .
            'id INTEGER PRIMARY KEY AUTOINCREMENT, candidate_id TEXT NULL, action TEXT NOT NULL, detail_json TEXT NOT NULL,' .
            'at TEXT NOT NULL, FOREIGN KEY(candidate_id) REFERENCES candidate(id)' .
            ')');
    }

    private static function id(): string { return 'cand-' . gmdate('YmdHis') . '-' . bin2hex(random_bytes(5)); }
    private static function now(): string { return gmdate('Y-m-d\TH:i:s\Z'); }
    private static function json(mixed $value, string $field): string
    {
        if (!is_array($value)) throw new InvalidArgumentException($field . ': ожидается список или объект.');
        return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR, 32);
    }
    private static function text(mixed $value, string $field, bool $empty = false): ?string
    {
        if ($value === null && $empty) return null;
        if (!is_string($value) || (!$empty && trim($value) === '')) throw new InvalidArgumentException($field . ': обязательный текст.');
        return $empty ? trim($value) : trim($value);
    }
    private function row(string $sql, array $args = []): ?array
    {
        $s = $this->pdo->prepare($sql); $s->execute($args); $r = $s->fetch();
        return $r === false ? null : $r;
    }
    private function rows(string $sql, array $args = []): array
    {
        $s = $this->pdo->prepare($sql); $s->execute($args); return $s->fetchAll();
    }
    private function appendJournal(?string $id, string $action, array $detail): void
    {
        $this->pdo->prepare('INSERT INTO candidate_journal(candidate_id, action, detail_json, at) VALUES (?, ?, ?, ?)')
            ->execute([$id, $action, self::json($detail, 'detail'), self::now()]);
    }
    private static function decode(array $r): array
    {
        foreach (['source', 'position', 'entities', 'relations', 'basisRefs'] as $key) {
            $column = match ($key) { 'source' => 'source_json', 'position' => 'position_json', 'entities' => 'entities_json', 'relations' => 'relations_json', default => 'basis_refs_json' };
            $r[$key] = json_decode((string)$r[$column], true, 32, JSON_THROW_ON_ERROR);
            unset($r[$column]);
        }
        $r['chapterPage'] = $r['chapter_page']; $r['createdAt'] = $r['created_at']; $r['updatedAt'] = $r['updated_at'];
        unset($r['chapter_page'], $r['created_at'], $r['updated_at']);
        return $r;
    }

    /** Сохраняет все основания и возвращает существующий id при точном дубликате. */
    public function save(array $input): array
    {
        $source = $input['source'] ?? [];
        if (!is_array($source)) throw new InvalidArgumentException('source: объект с url, finalUrl, title, author, format.');
        foreach (['url', 'finalUrl', 'title', 'format'] as $key) self::text($source[$key] ?? null, 'source.' . $key);
        self::text($source['author'] ?? '', 'source.author', true);
        self::text($source['extractionVersion'] ?? null, 'source.extractionVersion');
        $book = self::text($input['book'] ?? null, 'book');
        self::text($input['quote'] ?? null, 'quote');
        $quote = $input['quote'];
        $chapter = self::text($input['chapterPage'] ?? null, 'chapterPage', true);
        $status = (string)($input['status'] ?? 'candidate');
        if (!in_array($status, self::STATUSES, true)) throw new InvalidArgumentException('status: candidate | unsorted | conflict.');
        $scope = self::text($input['scope'] ?? null, 'scope');
        $sortingRule = self::text($input['sortingRule'] ?? null, 'sortingRule');
        $position = $input['position'] ?? [];
        $entities = $input['entities'] ?? [];
        $relations = $input['relations'] ?? [];
        $basis = $input['basisRefs'] ?? [];
        foreach ([[$position, 'position'], [$entities, 'entities'], [$relations, 'relations'], [$basis, 'basisRefs']] as [$value, $field]) self::json($value, $field);
        $fingerprint = hash('sha256', self::json([$source, $book, $chapter, $quote, $position, $entities, $relations, $basis, $scope, $sortingRule, $status], 'candidate'));
        $this->pdo->beginTransaction();
        try {
        $existing = $this->row('SELECT * FROM candidate WHERE fingerprint = ?', [$fingerprint]);
        if ($existing !== null) { $this->appendJournal((string)$existing['id'], 'duplicate', ['fingerprint' => $fingerprint]); $this->pdo->commit(); return self::decode($existing) + ['duplicate' => true]; }
        $id = self::id(); $now = self::now();
        $this->pdo->prepare('INSERT INTO candidate VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)')->execute([
            $id, $fingerprint, self::json($source, 'source'), $book, $chapter, $quote, self::json($position, 'position'),
            self::json($entities, 'entities'), self::json($relations, 'relations'), $scope,
            $sortingRule, $status, self::json($basis, 'basisRefs'), $now, $now,
        ]);
        $this->appendJournal($id, 'save', ['status' => $status, 'fingerprint' => $fingerprint]);
        $result = self::decode($this->row('SELECT * FROM candidate WHERE id = ?', [$id])) + ['duplicate' => false];
        $this->pdo->commit();
        return $result;
        } catch (Throwable $e) { if ($this->pdo->inTransaction()) $this->pdo->rollBack(); throw $e; }
    }

    public function list(array $filter = []): array
    {
        $where = []; $args = [];
        if (($filter['status'] ?? '') !== '') { if (!in_array($filter['status'], self::STATUSES, true)) throw new InvalidArgumentException('status: неизвестное значение.'); $where[] = 'status = ?'; $args[] = $filter['status']; }
        if (($filter['book'] ?? '') !== '') { $where[] = 'book = ?'; $args[] = $filter['book']; }
        return array_map([self::class, 'decode'], $this->rows('SELECT * FROM candidate' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY created_at, id', $args));
    }
    public function view(string $id): ?array { $r = $this->row('SELECT * FROM candidate WHERE id = ?', [$id]); return $r === null ? null : self::decode($r) + ['decisions' => $this->rows('SELECT * FROM candidate_decision WHERE candidate_id = ? ORDER BY id', [$id])]; }

    public function decide(string $id, string $decision, string $reason, string $actor): array
    {
        if (!in_array($decision, self::STATUSES, true) && $decision !== 'rejected') throw new InvalidArgumentException('decision: candidate | unsorted | conflict | rejected.');
        if (trim($reason) === '' || trim($actor) === '') throw new InvalidArgumentException('Решение требует основания и автора.');
        $r = $this->row('SELECT id FROM candidate WHERE id = ?', [$id]); if ($r === null) throw new InvalidArgumentException('Кандидат не найден.');
        $this->pdo->beginTransaction();
        try { $this->pdo->prepare('INSERT INTO candidate_decision(candidate_id, decision, reason, actor, at) VALUES (?, ?, ?, ?, ?)')->execute([$id, $decision, $reason, $actor, self::now()]); if ($decision !== 'rejected') $this->pdo->prepare('UPDATE candidate SET status = ?, updated_at = ? WHERE id = ?')->execute([$decision, self::now(), $id]); $this->appendJournal($id, 'decision', compact('decision', 'reason', 'actor')); $this->pdo->commit(); }
        catch (Throwable $e) { if ($this->pdo->inTransaction()) $this->pdo->rollBack(); throw $e; }
        return $this->view($id);
    }

    /** Пакет для проверки, без SQL постоянного слоя и без скрытого подтверждения. */
    public function transferPackage(string $id): array
    {
        $candidate = $this->view($id); if ($candidate === null) throw new InvalidArgumentException('Кандидат не найден.');
        $last = end($candidate['decisions']);
        return ['format' => self::FORMAT, 'version' => 1, 'candidate' => $candidate, 'ready' => false, 'reviewable' => $last === false || $last['decision'] !== 'rejected'];
    }
    /** Всегда отказывает до появления проверяемого контекста постоянного слоя; строка actor не является полномочием. */
    public function transfer(string $id, mixed $trustedContext = null): array
    {
        $package = $this->transferPackage($id);
        $this->appendJournal($id, 'transfer_refused', ['reason' => 'trusted-permanent-context-unavailable', 'package' => self::FORMAT]);
        return ['ok' => false, 'code' => 'trusted-permanent-context-unavailable', 'package' => $package];
    }
    public function journal(string $id = ''): array { return $this->rows($id === '' ? 'SELECT * FROM candidate_journal ORDER BY id' : 'SELECT * FROM candidate_journal WHERE candidate_id = ? ORDER BY id', $id === '' ? [] : [$id]); }
}
