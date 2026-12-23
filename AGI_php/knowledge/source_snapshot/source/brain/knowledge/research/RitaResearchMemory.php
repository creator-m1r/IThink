<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/infra/RitaMemory.php';
require_once dirname(__DIR__) . '/RitaCandidateStore.php';
require_once __DIR__ . '/RitaClaimGraph.php';
require_once __DIR__ . '/RitaResearchVerify.php';

/**
 * Временная база сеанса (П-246; Rita/ai-engineer/37 §3; Ф10-L3, задача f10-3-3).
 *
 * Найденное исследовательским контуром живёт во временной базе сеанса. Запись привязана к сеансу и отпечатку кадра
 * вопроса, несёт главное утверждение, источники, уверенность (s, c), слово речи, срок годности и состояние. Тот же
 * вопрос в том же сеансе отвечается из базы без нового поиска (recall); сама база постоянную память не трогает.
 *
 * Вторая половина временной базы — изолированный склад кандидатов RitaCandidateStore (док. 79): сырые цитаты с
 * источниками кладутся туда, а их идентификаторы входят в запись сеанса и в пакет на перенос. Перенос в постоянную
 * память делает уполномоченный супервизор по пакету (package); сам перенос всегда отклоняется до появления
 * проверяемого контекста полномочий постоянного слоя (как у склада кандидатов). Слова, состояния и умолчания —
 * строки данных rita_order; в PHP только порядок работы. Модуль пишет только в таблицы своего временного контура.
 */
final class RitaResearchMemory
{
    public const SCHEMA = 'research-memory/1';
    public const ANSWER = 'research-memory-answer/1';
    public const SUMMARY = 'research-memory-summary/1';
    public const TRANSFER = 'rita-research-transfer/1';
    /** Причина отказа переноса: проверяемого контекста полномочий постоянного слоя нет. */
    public const REFUSED = 'trusted-permanent-context-unavailable';
    /** Запасной список состояний, если словарь rita_order ещё не развёрнут. */
    private const STATUSES = ['session', 'confirmed', 'rejected'];

    private ?array $order = null;
    private ?RitaCandidateStore $store;

    public function __construct(private RitaMemory $mem, ?RitaCandidateStore $candidates = null)
    {
        $this->store = $candidates;
    }

    /**
     * Запомнить находку по вопросу в сеансе. Вход: session_id, frame (или subject/predicate/terms/question), gap_id
     * или answer, необязательные candidates (сырые цитаты в склад кандидатов) и candidate_db (путь склада), status.
     * → research-memory/1. Уверенность и срок берутся из сверки (RitaResearchVerify) или из переданного ответа.
     * @param array<string,mixed> $in
     * @return array<string,mixed>
     */
    public function remember(array $in): array
    {
        $session = $this->sid($in);
        $frame = $this->frame($in);
        $key = self::key($frame);
        $gapId = trim((string)($in['gap_id'] ?? ''));
        $answer = is_array($in['answer'] ?? null) ? $in['answer'] : null;
        $summary = $this->summary($gapId, $answer);
        $status = $this->status((string)($in['status'] ?? 'session'));
        $candidates = $this->saveCandidates($in);
        $ttl = (int)$this->default('ttl_s', 3600);
        $valid = $ttl > 0 ? gmdate('Y-m-d\TH:i:s\Z', time() + $ttl) : '';
        $now = self::now();
        $this->mem->exec('REPLACE INTO rita_research_session (session_id, question_key, subject, question, gap_id, ' .
            'main_claim_id, main_text, confidence, say, answer_json, sources_json, candidates_json, status, hits, ' .
            'valid_until, at, source) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, ?, ?, ?)',
            [$session, $key, (string)($frame['subject'] ?? ''), (string)($frame['question'] ?? ''), $gapId,
             (string)($summary['main']['claim_id'] ?? ''), (string)($summary['main']['text'] ?? ''),
             (float)($summary['confidence'] ?? 0), (string)($summary['say'] ?? ''), self::json($summary),
             self::json((array)($summary['sources'] ?? [])), self::json($candidates), $status, $valid, $now, 'research-memory']);
        return ['schema' => self::SCHEMA, 'session_id' => $session, 'question_key' => $key, 'hit' => false,
            'stored' => true, 'candidates' => $candidates, 'entry' => $this->entry($session, $key), 'at' => $now];
    }

    /**
     * Повторный вопрос — из временной базы, без нового поиска. Вход: session_id, frame (или question), touch.
     * → research-memory/1 с полем hit: найдено (и свежо) — true, иначе false (поле stale — срок истёк). Каждое
     * обращение пишется в append-only журнал rita_research_recall.
     * @param array<string,mixed> $in
     * @return array<string,mixed>
     */
    public function recall(array $in): array
    {
        $session = $this->sid($in);
        $frame = $this->frame($in);
        $key = self::key($frame);
        $touch = array_key_exists('touch', $in) ? (bool)$in['touch'] : true;
        $now = self::now();
        $base = ['schema' => self::SCHEMA, 'session_id' => $session, 'question_key' => $key, 'hit' => false,
            'stale' => false, 'entry' => null, 'at' => $now];
        $row = $this->mem->row('SELECT * FROM rita_research_session WHERE session_id = ? AND question_key = ?', [$session, $key]);
        if ($row === null) {
            if ($touch) $this->logRecall($session, $key, '', 0);
            return $base;
        }
        $entry = $this->decode($row);
        if (!self::fresh((string)$row['valid_until'], $now)) {
            if ($touch) $this->logRecall($session, $key, (string)$row['gap_id'], 0);
            return array_merge($base, ['stale' => true, 'entry' => $entry]);
        }
        if ($touch) {
            $this->mem->exec('UPDATE rita_research_session SET hits = hits + 1 WHERE session_id = ? AND question_key = ?',
                [$session, $key]);
            $this->logRecall($session, $key, (string)$row['gap_id'], 1);
            $entry['hits'] = (int)$row['hits'] + 1;
        }
        return array_merge($base, ['hit' => true, 'entry' => $entry]);
    }

    /**
     * Единый шаг ответа: сначала временная база, при промахе — запоминание найденного. Вход: как у recall плюс
     * gap_id или answer. → research-memory-answer/1: hit (отвечено из базы), searched (находка запомнена сейчас),
     * need_search (поиска в сеансе ещё не было — вызывающий выполняет поиск и зовёт снова с gap_id/answer).
     * @param array<string,mixed> $in
     * @return array<string,mixed>
     */
    public function answer(array $in): array
    {
        $found = $this->recall($in);
        $head = ['schema' => self::ANSWER, 'session_id' => $found['session_id'],
            'question_key' => $found['question_key'], 'at' => $found['at']];
        if (($found['hit'] ?? false) === true)
            return array_merge($head, ['hit' => true, 'searched' => false, 'need_search' => false, 'entry' => $found['entry']]);
        $provided = trim((string)($in['gap_id'] ?? '')) !== '' || is_array($in['answer'] ?? null);
        if ($provided) {
            $saved = $this->remember($in);
            return array_merge($head, ['hit' => false, 'searched' => true, 'need_search' => false, 'entry' => $saved['entry']]);
        }
        return array_merge($head, ['hit' => false, 'searched' => false, 'need_search' => true, 'entry' => $found['entry']]);
    }

    /** Записи временной базы одного сеанса (свежие первыми). */
    public function entries(string $sessionId): array
    {
        $rows = $this->mem->rows('SELECT * FROM rita_research_session WHERE session_id = ? ORDER BY at DESC, question_key', [trim($sessionId)]);
        return ['schema' => self::SCHEMA, 'session_id' => trim($sessionId), 'count' => count($rows),
            'entries' => array_map(fn(array $r): array => $this->decode($r), $rows), 'at' => self::now()];
    }

    /** Журнал обращений к временной базе (по сеансу; свежие первыми). */
    public function hits(string $sessionId): array
    {
        $rows = $this->mem->rows('SELECT session_id, question_key, gap_id, hit, at FROM rita_research_recall WHERE session_id = ? ORDER BY at DESC, id', [trim($sessionId)]);
        return ['schema' => 'research-recall/1', 'session_id' => trim($sessionId), 'count' => count($rows),
            'rows' => $rows, 'at' => self::now()];
    }

    /** Закончить сеанс: стереть его временные записи и журнал обращений (П-246: сеансовый слой не постоянный). */
    public function forget(string $sessionId): array
    {
        $sessionId = trim($sessionId);
        $entries = $this->mem->exec('DELETE FROM rita_research_session WHERE session_id = ?', [$sessionId]);
        $recall = $this->mem->exec('DELETE FROM rita_research_recall WHERE session_id = ?', [$sessionId]);
        return ['schema' => self::SCHEMA, 'session_id' => $sessionId, 'forgotten' => $entries + $recall,
            'entries' => $entries, 'recall' => $recall, 'at' => self::now()];
    }

    /**
     * Пакет на перенос супервизору (37 §3): записи сеанса (или одна по question_key), их источники, уверенность,
     * срок и кандидаты склада. ready всегда ложь — пакет для проверки, не для автоматической записи; reviewable
     * ложь, если записей нет или все они отвергнуты. Сборка пишется в append-only журнал rita_research_transfer.
     * @param array<string,mixed> $in
     * @return array<string,mixed>
     */
    public function package(array $in): array
    {
        $p = $this->buildPackage($in);
        $this->logTransfer((string)$p['session_id'], (string)($in['question_key'] ?? ''), 'package', $p,
            trim((string)($in['actor'] ?? '')));
        return $p;
    }

    /**
     * Перенос в постоянную память: всегда отказывает до проверяемого контекста полномочий постоянного слоя, но
     * возвращает готовый пакет и пишет попытку в журнал. Повтор не меняет постоянную память (как у склада кандидатов).
     * @param array<string,mixed> $in
     * @return array<string,mixed>
     */
    public function transfer(array $in): array
    {
        $p = $this->buildPackage($in);
        $this->logTransfer((string)$p['session_id'], (string)($in['question_key'] ?? ''), 'transfer_refused', $p,
            trim((string)($in['actor'] ?? '')));
        return ['schema' => self::SCHEMA, 'ok' => false, 'code' => self::REFUSED, 'package' => $p, 'at' => self::now()];
    }

    // --- Сборка пакета и склада кандидатов ---

    /** @param array<string,mixed> $in @return array<string,mixed> */
    private function buildPackage(array $in): array
    {
        $session = $this->sid($in);
        $key = trim((string)($in['question_key'] ?? ''));
        $rows = $key !== ''
            ? array_values(array_filter([$this->mem->row('SELECT * FROM rita_research_session WHERE session_id = ? AND question_key = ?', [$session, $key])]))
            : $this->mem->rows('SELECT * FROM rita_research_session WHERE session_id = ? ORDER BY at DESC, question_key', [$session]);
        $entries = array_map(fn(array $r): array => $this->decode($r), $rows);
        $ids = [];
        foreach ($entries as $e) foreach ((array)$e['candidates'] as $id) if (is_string($id) && $id !== '') $ids[$id] = true;
        $reviewable = $entries !== [];
        foreach ($entries as $e) if ((string)$e['status'] === 'rejected') $reviewable = false;
        $this->storeMaybe($in);
        return ['format' => self::TRANSFER, 'version' => 1, 'session_id' => $session, 'ready' => false,
            'reviewable' => $reviewable, 'entries' => $entries, 'candidate_ids' => array_keys($ids),
            'candidates' => $this->candidateViews(array_keys($ids)), 'at' => self::now()];
    }

    /** Паспорта кандидатов склада по их идентификаторам (если склад подключён). */
    private function candidateViews(array $ids): array
    {
        if ($this->store === null || $ids === []) return [];
        $out = [];
        foreach ($ids as $id) {
            $view = $this->store->view((string)$id);
            if (is_array($view)) $out[] = $view;
        }
        return $out;
    }

    /** Сохранить сырые цитаты в склад кандидатов; вернуть идентификаторы (повтор даёт прежний id). */
    private function saveCandidates(array $in): array
    {
        $list = [];
        foreach ((array)($in['candidates'] ?? []) as $c) if (is_array($c)) $list[] = $c;
        if ($list === []) return [];
        $store = $this->storeFor($in);
        $ids = [];
        foreach ($list as $c) {
            $saved = $store->save($c);
            $ids[(string)($saved['id'] ?? '')] = true;
        }
        return array_values(array_filter(array_keys($ids), static fn(string $x): bool => $x !== ''));
    }

    /** Склад кандидатов: подключённый извне или открытый по пути candidate_db (док. 79: отдельный файл SQLite). */
    private function storeFor(array $in): RitaCandidateStore
    {
        $store = $this->storeMaybe($in);
        if ($store === null) throw new InvalidArgumentException('memory: candidate_db is required for raw candidates');
        return $store;
    }

    /** Склад кандидатов, если он подключён или задан путь candidate_db; иначе null (без создания файла). */
    private function storeMaybe(array $in): ?RitaCandidateStore
    {
        if ($this->store !== null) return $this->store;
        $db = trim((string)($in['candidate_db'] ?? ''));
        if ($db === '') return null;
        $dir = dirname($db);
        if (!is_dir($dir) && !mkdir($dir, 0700, true) && !is_dir($dir))
            throw new RuntimeException('memory: candidate directory unavailable');
        $this->store = new RitaCandidateStore(new PDO('sqlite:' . $db));
        return $this->store;
    }

    // --- Итог находки ---

    /**
     * Итог находки для записи сеанса: главное утверждение, источники, уверенность и слово. Если передан готовый
     * ответ rita-answer/1 — берём из него; иначе собираем из графа утверждений пробела, выбирая самое уверенное
     * (RitaResearchVerify даёт (s, c) и срок годности утверждения).
     * @param array<string,mixed>|null $answer
     * @return array<string,mixed>
     */
    private function summary(string $gapId, ?array $answer): array
    {
        $at = self::now();
        if ($answer !== null) {
            $main = is_array($answer['main'] ?? null) ? (array)$answer['main'] : [];
            $conf = (float)($answer['confidence'] ?? ($main['c'] ?? 0));
            return ['schema' => self::SUMMARY, 'main' => $this->mainOf($main),
                'sources' => array_values((array)($answer['sources'] ?? [])), 'confidence' => $conf,
                'say' => (string)($answer['confidence_label'] ?? ($main['label'] ?? '')), 'claims' => [], 'at' => $at];
        }
        if ($gapId === '')
            return ['schema' => self::SUMMARY, 'main' => $this->mainOf([]), 'sources' => [], 'confidence' => 0.0,
                'say' => '', 'claims' => [], 'at' => $at];
        $claims = (new RitaClaimGraph($this->mem))->claims($gapId);
        $verify = new RitaResearchVerify($this->mem);
        $best = null; $bestScore = -1.0; $bestClaim = null; $rows = [];
        foreach ($claims as $claim) {
            $id = (string)($claim['id'] ?? '');
            if ($id === '') continue;
            $card = $verify->check($id);
            $conf = (array)($card['confidence'] ?? []);
            $score = (float)($conf['score'] ?? 0);
            $rows[] = ['claim_id' => $id, 'verdict' => (string)($card['verdict'] ?? ''), 'score' => $score,
                'say' => (string)($conf['say'] ?? ''), 'shelf' => (string)($card['shelf']['status'] ?? 'none')];
            if ($score > $bestScore) { $bestScore = $score; $best = $card; $bestClaim = $claim; }
        }
        $sources = [];
        $seen = [];
        foreach ((array)($bestClaim['evidence'] ?? []) as $e) {
            $sid = (string)($e['source_id'] ?? '');
            if ($sid === '' || isset($seen[$sid])) continue;
            $seen[$sid] = true;
            $sources[] = ['source_id' => $sid, 'locator' => (string)($e['locator'] ?? ''),
                'title' => (string)($e['title'] ?? ''), 'sign' => (string)($e['sign'] ?? ''),
                'origin_kind' => (string)($e['origin_kind'] ?? ''), 'quote' => (string)($e['quote'] ?? '')];
        }
        $conf = $best === null ? [] : (array)($best['confidence'] ?? []);
        return ['schema' => self::SUMMARY, 'main' => $this->mainOf($best === null ? [] : [
                'claim_id' => (string)($best['claim_id'] ?? ''), 'subject' => (string)($best['subject'] ?? ''),
                'predicate' => (string)($best['predicate'] ?? ''), 'value' => (string)($best['value'] ?? ''),
                'unit' => (string)($best['unit'] ?? ''), 'verdict' => (string)($best['verdict'] ?? ''),
                's' => (float)($conf['s'] ?? 0), 'c' => (float)($conf['c'] ?? 0)]),
            'sources' => $sources, 'confidence' => (float)($conf['score'] ?? 0), 'say' => (string)($conf['say'] ?? ''),
            'claims' => $rows, 'at' => $at];
    }

    /** Главное утверждение в единой форме для записи и пакета. @param array<string,mixed> $m @return array<string,mixed> */
    private function mainOf(array $m): array
    {
        return ['claim_id' => (string)($m['claim_id'] ?? ''), 'text' => (string)($m['text'] ?? ''),
            'subject' => (string)($m['subject'] ?? ''), 'predicate' => (string)($m['predicate'] ?? ''),
            'value' => (string)($m['value'] ?? ''), 'unit' => (string)($m['unit'] ?? ''),
            'provenance' => (string)($m['provenance'] ?? ''), 'verdict' => (string)($m['verdict'] ?? ''),
            's' => (float)($m['s'] ?? 0), 'c' => (float)($m['c'] ?? 0)];
    }

    // --- Запись строк временного контура ---

    private function entry(string $session, string $key): ?array
    {
        $row = $this->mem->row('SELECT * FROM rita_research_session WHERE session_id = ? AND question_key = ?', [$session, $key]);
        return $row === null ? null : $this->decode($row);
    }

    private function logRecall(string $session, string $key, string $gapId, int $hit): void
    {
        $this->mem->exec('INSERT INTO rita_research_recall (id, session_id, question_key, gap_id, hit, at, source) VALUES (?, ?, ?, ?, ?, ?, ?)',
            [self::id('rrcl'), $session, $key, $gapId, $hit ? 1 : 0, self::now(), 'research-memory']);
    }

    private function logTransfer(string $session, string $key, string $action, array $package, string $actor): void
    {
        $this->mem->exec('INSERT INTO rita_research_transfer (id, session_id, question_key, action, ready, reviewable, package_json, actor, at, source) ' .
            'VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [self::id('rtrf'), $session, $key, $action, ($package['ready'] ?? false) ? 1 : 0,
             ($package['reviewable'] ?? false) ? 1 : 0, self::json($package), $actor, self::now(), 'research-memory']);
    }

    /**
     * Разбор строки записи в форму контракта: ответ, источники и кандидаты разбираются из JSON.
     * @param array<string,mixed> $r
     * @return array<string,mixed>
     */
    private function decode(array $r): array
    {
        return ['session_id' => (string)$r['session_id'], 'question_key' => (string)$r['question_key'],
            'subject' => (string)$r['subject'], 'question' => (string)$r['question'], 'gap_id' => (string)$r['gap_id'],
            'main_claim_id' => (string)$r['main_claim_id'], 'main_text' => (string)$r['main_text'],
            'confidence' => (float)$r['confidence'], 'say' => (string)$r['say'],
            'answer' => self::parse((string)$r['answer_json']), 'sources' => self::parse((string)$r['sources_json']),
            'candidates' => self::parse((string)$r['candidates_json']), 'status' => (string)$r['status'],
            'hits' => (int)$r['hits'], 'valid_until' => (string)$r['valid_until'], 'at' => (string)$r['at']];
    }

    // --- Кадр вопроса и словари ---

    /** Кадр вопроса: явные поля входа дополняют frame. @param array<string,mixed> $in @return array<string,mixed> */
    private function frame(array $in): array
    {
        $frame = is_array($in['frame'] ?? null) ? $in['frame'] : [];
        if (trim((string)($in['question'] ?? '')) !== '') $frame['question'] = (string)$in['question'];
        foreach (['subject', 'predicate'] as $k)
            if (trim((string)($in[$k] ?? '')) !== '') $frame[$k] = (string)$in[$k];
        return $frame;
    }

    /** Отпечаток кадра вопроса: понятие, предикат, слова (по алфавиту) и текст вопроса — без порядка входа. */
    private static function key(array $frame): string
    {
        $head = [mb_strtolower(trim((string)($frame['subject'] ?? ''))), mb_strtolower(trim((string)($frame['predicate'] ?? '')))];
        $terms = [];
        foreach ((array)($frame['terms'] ?? []) as $t) {
            $t = mb_strtolower(trim((string)$t));
            if ($t !== '') $terms[$t] = true;
        }
        ksort($terms);
        $q = trim(mb_strtolower((string)($frame['question'] ?? '')));
        $q = $q === '' ? '' : (string)preg_replace('/\s+/u', ' ', $q);
        $joined = implode('|', array_merge($head, array_keys($terms), [$q]));
        if (trim($joined, '|') === '') throw new InvalidArgumentException('memory: empty question frame');
        return 'rq-' . substr(sha1($joined), 0, 26);
    }

    /** Идентификатор сеанса обязателен: временная база привязана к сеансу (П-246). */
    private function sid(array $in): string
    {
        $s = trim((string)($in['session_id'] ?? ''));
        if ($s === '') throw new InvalidArgumentException('memory: session_id is required');
        return $s;
    }

    /** Состояние записи по словарю rita_order research.memory.status. */
    private function status(string $status): string
    {
        $allowed = $this->order('research.memory.status');
        if ($allowed === []) $allowed = array_fill_keys(self::STATUSES, true);
        if (!array_key_exists($status, $allowed)) throw new InvalidArgumentException('memory: unknown status');
        return $status;
    }

    /** Умолчание временной базы (research.memory.default). */
    private function default(string $key, int $fallback): int
    {
        $v = $this->order('research.memory.default')[$key] ?? null;
        return $v === null || !is_numeric($v) ? $fallback : (int)$v;
    }

    /** Строки-данные одного словаря rita_order: ключ → значение, в порядке записи. */
    private function order(string $tbl): array
    {
        if ($this->order === null) {
            $this->order = [];
            foreach ($this->mem->rows('SELECT tbl, key_name, dir FROM rita_order WHERE version = 1 ORDER BY tbl, n') as $r)
                $this->order[(string)$r['tbl']][(string)$r['key_name']] = (string)$r['dir'];
        }
        return $this->order[$tbl] ?? [];
    }

    // --- Мелочи ---

    /** Запись ещё в срок: пустой срок годится всегда, иначе сравниваем момент с границей. */
    private static function fresh(string $validUntil, string $now): bool
    {
        $validUntil = trim($validUntil);
        if ($validUntil === '') return true;
        $until = strtotime($validUntil);
        $at = strtotime($now);
        return $until === false || $at === false || $at <= $until;
    }

    /** @return array<mixed> */
    private static function parse(string $json): array
    {
        $v = json_decode($json, true);
        return is_array($v) ? $v : [];
    }

    private static function json(mixed $value): string
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }

    private static function id(string $prefix): string
    {
        $mt = microtime(true);
        $sec = (int)$mt;
        $micro = (int)round(($mt - $sec) * 1000000);
        return $prefix . '-' . gmdate('YmdHis', $sec) . '-' . sprintf('%06d', $micro) . '-' . bin2hex(random_bytes(3));
    }
    private static function now(): string { return gmdate('Y-m-d\TH:i:s\Z'); }
}
