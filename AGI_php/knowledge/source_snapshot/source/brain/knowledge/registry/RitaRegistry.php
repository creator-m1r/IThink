<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaAlgorithmCatalog.php';
require_once __DIR__ . '/RitaCandidateValidator.php';

/**
 * Долговременный реестр версий. Подготовка и подтверждение не включают версию в работу; активный указатель
 * переключается отдельной транзакцией только на подтверждённую версию с неизменённым доверенным обработчиком.
 */
final class RitaRegistry
{
    private const DECIDED = ['approved', 'published', 'active'];

    public function __construct(private PDO $pdo) {}

    public function prepare(string $id, string $version, array $in, string $actor): array
    {
        if (count($in) !== 2 || !is_string($in['hash'] ?? null) || !preg_match('/^[a-f0-9]{64}$/D', $in['hash'])
            || !is_string($in['runId'] ?? null) || !preg_match('/^[a-f0-9]{32}$/D', $in['runId'])) {
            throw new MirProblem(422, 'VALIDATION_ERROR', 'Укажите хеш черновика и идентификатор успешной проверки.');
        }
        try { $handler = RitaAlgorithmCatalog::get($id); }
        catch (InvalidArgumentException $e) { throw new MirProblem(422, 'VALIDATION_ERROR', 'Неизвестный обработчик.'); }
        if ($handler['environment'] !== 'php') throw new MirProblem(422, 'VALIDATION_ERROR', 'Обработчик не является серверным PHP.');
        $this->pdo->beginTransaction();
        try {
            $q = $this->pdo->prepare('SELECT content, content_hash FROM rita_algorithm_draft WHERE algorithm_id = :id AND version = :version');
            $q->execute(['id' => $id, 'version' => $version]);
            $row = $q->fetch(PDO::FETCH_ASSOC);
            if (!$row) throw new MirProblem(404, 'NOT_FOUND', 'Черновик не найден.');
            if (!hash_equals($in['hash'], $row['content_hash']) || !hash_equals($in['hash'], hash('sha256', $row['content']))) throw new MirProblem(409, 'CONFLICT', 'Хеш черновика не совпадает.');
            $draft = json_decode($row['content'], true, 512, JSON_THROW_ON_ERROR);
            if (($draft['algorithmId'] ?? null) !== $id || ($draft['version'] ?? null) !== $version || ($draft['type'] ?? null) !== $handler['type']
                || ($draft['sourceVersion'] ?? null) !== $handler['version'] || ($draft['sourceHash'] ?? null) !== $handler['sourceHash']
                || RitaCandidateValidator::validate($draft)) throw new MirProblem(409, 'CONFLICT', 'Кандидат несовместим с обработчиком.');
            $q = $this->pdo->prepare('SELECT result_json FROM rita_algorithm_example_run WHERE id = :run AND algorithm_id = :id AND version = :version AND draft_hash = :hash AND handler_version = :hv AND handler_hash = :hh');
            $q->execute(['run' => $in['runId'], 'id' => $id, 'version' => $version, 'hash' => $in['hash'], 'hv' => $handler['version'], 'hh' => $handler['sourceHash']]);
            $result = $q->fetchColumn();
            if ($result === false || (json_decode($result, true)['passed'] ?? null) !== true) throw new MirProblem(409, 'CONFLICT', 'Нет актуальной успешной проверки.');
            $manifest = ['format' => 'rita-php-manifest/1', 'algorithmId' => $id, 'version' => $version,
                'handlerVersion' => $handler['version'], 'handlerHash' => $handler['sourceHash'], 'draftHash' => $in['hash'],
                'draft' => $draft, 'runId' => $in['runId']];
            $json = json_encode($manifest, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
            $hash = hash('sha256', $json);
            $q = $this->pdo->prepare('SELECT hash, data_json, state FROM rita_algorithm_version WHERE algorithm_id = :id AND version = :version');
            $q->execute(['id' => $id, 'version' => $version]);
            $existing = $q->fetch(PDO::FETCH_ASSOC);
            if ($existing) {
                if ($existing['state'] !== 'prepared' || !hash_equals($hash, $existing['hash']) || !hash_equals($hash, hash('sha256', $existing['data_json']))) throw new MirProblem(409, 'CONFLICT', 'Версия уже существует или повреждена.');
            } else {
                $q = $this->pdo->prepare('SELECT id FROM rita_algorithm WHERE id = :id');
                $q->execute(['id' => $id]);
                if (!$q->fetchColumn()) $this->pdo->prepare('INSERT INTO rita_algorithm (id, kind, title_ru, description) VALUES (:id, :kind, :title, :description)')->execute(['id' => $id, 'kind' => $handler['type'], 'title' => $id, 'description' => $handler['purpose']]);
                $this->pdo->prepare('INSERT INTO rita_algorithm_version (algorithm_id, version, hash, source, author, created_at, state, data_json, checks_json) VALUES (:id, :version, :hash, :source, :author, :created, :state, :data, :checks)')->execute(['id' => $id, 'version' => $version, 'hash' => $hash, 'source' => 'admin', 'author' => $actor, 'created' => gmdate('c'), 'state' => 'prepared', 'data' => $json, 'checks' => $result]);
                $this->audit($id, $version, 'prepare', $actor, ['hash' => $hash, 'runId' => $in['runId']]);
            }
            $this->pdo->commit();
            return ['manifest' => $manifest, 'hash' => $hash, 'state' => 'prepared', 'active' => false];
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $e;
        }
    }

    /** Подтверждение проверенной версии. Не активирует её. */
    public function approve(string $id, string $version, array $in, string $actor): array
    {
        if (array_diff(array_keys($in), ['hash', 'runId']) || !is_string($in['hash'] ?? null) || !preg_match('/^[a-f0-9]{64}$/D', $in['hash'])) {
            throw new MirProblem(422, 'VALIDATION_ERROR', 'Укажите хеш подготовленной версии.');
        }
        try {
            return $this->atomic(function () use ($id, $version, $in, $actor): array {
                $this->lockAlgorithm($id);
                $row = $this->versionRow($id, $version, true);
                if (!$row) throw new MirProblem(404, 'NOT_FOUND', 'Подготовленная версия не найдена.');
                $decoded = $this->decodedManifest($row, $id, $version);
                $manifest = $decoded['manifest'];
                $this->assertVersionHash($row, $manifest, $in['hash'], 'Хеш подготовленной версии не совпадает.');
                if (array_key_exists('runId', $in) && (!is_string($in['runId']) || !hash_equals((string)$manifest['runId'], $in['runId']))) throw new MirProblem(409, 'CONFLICT', 'Проверка относится к другому прогону.');
                $this->verifyCurrentDraft($id, $version, (string)$manifest['draftHash']);
                $this->verifyRun($id, $version, $manifest);
                $state = (string)$row['state'];
                if ($state === 'prepared') {
                    $q = $this->pdo->prepare("UPDATE rita_algorithm_version SET state = 'approved' WHERE algorithm_id = :id AND version = :version AND state = 'prepared'");
                    $q->execute(['id' => $id, 'version' => $version]);
                    if ($q->rowCount() !== 1) throw new MirProblem(409, 'CONFLICT', 'Состояние версии изменилось во время подтверждения.');
                    $this->audit($id, $version, 'approve', $actor, ['hash' => $row['hash'], 'runId' => $manifest['runId']]);
                    $state = 'approved';
                } elseif (!in_array($state, self::DECIDED, true)) {
                    throw new MirProblem(409, 'CONFLICT', 'Версию нельзя подтвердить в текущем состоянии.');
                }
                return ['algorithmId' => $id, 'version' => $version, 'hash' => $row['hash'], 'manifest' => $manifest,
                    'state' => $state, 'approved' => true, 'active' => $state === 'active'];
            });
        } catch (MirProblem $e) {
            throw $e;
        } catch (PDOException $e) {
            throw new MirProblem(503, 'UNAVAILABLE', 'Не удалось записать подтверждение; состояние не изменено.');
        }
    }

    /**
     * Публикация подтверждённой версии: неизменяемый артефакт с проверенным происхождением. Публикация не
     * активирует версию и не меняет активный указатель; сервер продолжает исполнять прежнюю активную версию.
     */
    public function publish(string $id, string $version, array $in, string $actor): array
    {
        if (array_diff(array_keys($in), ['hash']) || (array_key_exists('hash', $in) && (!is_string($in['hash']) || !preg_match('/^[a-f0-9]{64}$/D', $in['hash'])))) {
            throw new MirProblem(422, 'VALIDATION_ERROR', 'Тело публикации: пустое или {hash}.');
        }
        try {
            return $this->atomic(function () use ($id, $version, $in, $actor): array {
                $this->lockAlgorithm($id);
                $row = $this->versionRow($id, $version, true);
                if (!$row) throw new MirProblem(404, 'NOT_FOUND', 'Подготовленная версия не найдена.');
                $decoded = $this->decodedManifest($row, $id, $version);
                if (isset($in['hash'])) $this->assertVersionHash($row, $decoded['manifest'], $in['hash'], 'Хеш версии не совпадает.');
                $this->verifyCurrentDraft($id, $version, (string)$decoded['manifest']['draftHash']);
                $this->verifyRun($id, $version, $decoded['manifest']);
                $this->verifyDependencies($id, $decoded['draft'], $decoded['handler']);
                $state = (string)$row['state'];
                if ($state === 'prepared') throw new MirProblem(409, 'CONFLICT', 'Версия ещё не подтверждена администратором.');
                if ($state === 'draft' || $state === 'rejected') throw new MirProblem(409, 'CONFLICT', 'Версию нельзя опубликовать в текущем состоянии.');
                if (!in_array($state, self::DECIDED, true)) throw new MirProblem(409, 'CONFLICT', 'Версию нельзя опубликовать в текущем состоянии.');
                $now = gmdate('c');
                if ($state === 'approved') {
                    $q = $this->pdo->prepare("UPDATE rita_algorithm_version SET state = 'published' WHERE algorithm_id = :id AND version = :version AND state = 'approved'");
                    $q->execute(['id' => $id, 'version' => $version]);
                    if ($q->rowCount() !== 1) throw new MirProblem(409, 'CONFLICT', 'Состояние версии изменилось во время публикации.');
                    $this->audit($id, $version, 'publish', $actor, ['hash' => $row['hash'], 'runId' => $decoded['manifest']['runId'],
                        'handlerVersion' => $decoded['handler']['version'], 'handlerHash' => $decoded['handler']['sourceHash'],
                        'previousState' => $state]);
                    $state = 'published';
                }
                return ['algorithmId' => $id, 'version' => $version, 'hash' => $row['hash'], 'manifest' => $decoded['manifest'],
                    'handlerVersion' => $decoded['handler']['version'], 'handlerHash' => $decoded['handler']['sourceHash'],
                    'runId' => $decoded['manifest']['runId'], 'state' => $state, 'published' => true,
                    'active' => $state === 'active', 'publishedAt' => $state === 'published' ? $now : null];
            });
        } catch (MirProblem $e) {
            throw $e;
        } catch (PDOException $e) {
            throw new MirProblem(503, 'UNAVAILABLE', 'Не удалось записать публикацию; состояние не изменено.');
        }
    }

    /**
     * Атомарно переключает активный указатель. Тело: пустое или {hash} для дополнительной сверки.
     * При ошибке записи прежний активный указатель не меняется.
     */
    public function activate(string $id, string $version, array $in, string $actor): array
    {
        if (array_diff(array_keys($in), ['hash']) || (array_key_exists('hash', $in) && (!is_string($in['hash']) || !preg_match('/^[a-f0-9]{64}$/D', $in['hash'])))) {
            throw new MirProblem(422, 'VALIDATION_ERROR', 'Тело активации: пустое или {hash}.');
        }
        try {
            return $this->atomic(function () use ($id, $version, $in, $actor): array {
                $this->lockAlgorithm($id);
                $row = $this->versionRow($id, $version, true);
                if (!$row) throw new MirProblem(404, 'NOT_FOUND', 'Подготовленная версия не найдена.');
                $decoded = $this->decodedManifest($row, $id, $version);
                $manifest = $decoded['manifest'];
                if (isset($in['hash'])) $this->assertVersionHash($row, $manifest, $in['hash'], 'Хеш версии не совпадает.');
                $this->verifyCurrentDraft($id, $version, (string)$manifest['draftHash']);
                $this->verifyRun($id, $version, $manifest);
                $this->verifyDependencies($id, $decoded['draft'], $decoded['handler']);
                $state = (string)$row['state'];
                if ($state === 'prepared') throw new MirProblem(409, 'CONFLICT', 'Версия ещё не подтверждена администратором.');
                if (!in_array($state, self::DECIDED, true)) throw new MirProblem(409, 'CONFLICT', 'Версию нельзя активировать в текущем состоянии.');
                $pointer = $this->pointerRow($id, true);
                if ($state === 'active') {
                    if (!$pointer || (string)$pointer['version'] !== $version
                        || !hash_equals((string)$pointer['version_hash'], (string)$row['hash'])
                        || !hash_equals((string)$pointer['handler_hash'], (string)$decoded['handler']['sourceHash'])
                        || (string)$pointer['handler_version'] !== (string)$decoded['handler']['version']) {
                        throw new MirProblem(409, 'CONFLICT', 'Состояние активной версии и указатель расходятся.');
                    }
                    return $this->activationResult($pointer, $manifest);
                }
                if ($pointer && (string)$pointer['version'] === $version) throw new MirProblem(409, 'CONFLICT', 'Состояние версии и указатель расходятся.');
                $previous = $pointer ? (string)$pointer['version'] : null;
                $generation = $pointer ? (int)$pointer['generation'] + 1 : 1;
                if ($pointer) {
                    $q = $this->pdo->prepare("UPDATE rita_algorithm_version SET state = 'approved' WHERE algorithm_id = :id AND version = :version AND state = 'active'");
                    $q->execute(['id' => $id, 'version' => $previous]);
                    if ($q->rowCount() !== 1) throw new MirProblem(409, 'CONFLICT', 'Прежняя активная версия не найдена.');
                }
                $q = $this->pdo->prepare("UPDATE rita_algorithm_version SET state = 'active' WHERE algorithm_id = :id AND version = :version AND state IN ('approved', 'published')");
                $q->execute(['id' => $id, 'version' => $version]);
                if ($q->rowCount() !== 1) throw new MirProblem(409, 'CONFLICT', 'Состояние версии изменилось во время активации.');
                $now = gmdate('c');
                $data = ['algorithm_id' => $id, 'version' => $version, 'version_hash' => $row['hash'],
                    'handler_version' => $decoded['handler']['version'], 'handler_hash' => $decoded['handler']['sourceHash'],
                    'generation' => $generation, 'previous_version' => $previous, 'actor' => $actor, 'activated_at' => $now];
                if ($pointer) {
                    $q = $this->pdo->prepare('UPDATE rita_algorithm_active SET version = :version, version_hash = :hash, handler_version = :hv, handler_hash = :hh, generation = :generation, previous_version = :previous, actor = :actor, activated_at = :at WHERE algorithm_id = :id');
                    $q->execute(['version' => $version, 'hash' => $row['hash'], 'hv' => $data['handler_version'], 'hh' => $data['handler_hash'], 'generation' => $generation, 'previous' => $previous, 'actor' => $actor, 'at' => $now, 'id' => $id]);
                    if ($q->rowCount() !== 1) throw new MirProblem(409, 'CONFLICT', 'Активный указатель изменился во время активации.');
                } else {
                    $q = $this->pdo->prepare('INSERT INTO rita_algorithm_active (algorithm_id, version, version_hash, handler_version, handler_hash, generation, previous_version, actor, activated_at) VALUES (:id, :version, :hash, :hv, :hh, :generation, :previous, :actor, :at)');
                    $q->execute(['id' => $id, 'version' => $version, 'hash' => $row['hash'], 'hv' => $data['handler_version'], 'hh' => $data['handler_hash'], 'generation' => $generation, 'previous' => $previous, 'actor' => $actor, 'at' => $now]);
                }
                $this->audit($id, $version, 'activate', $actor, ['hash' => $row['hash'], 'previousVersion' => $previous, 'generation' => $generation,
                    'handlerVersion' => $data['handler_version'], 'handlerHash' => $data['handler_hash']]);
                return $this->activationResult($data, $manifest);
            });
        } catch (MirProblem $e) {
            throw $e;
        } catch (PDOException $e) {
            throw new MirProblem(503, 'UNAVAILABLE', 'Не удалось атомарно переключить активную версию; прежняя версия сохранена.');
        }
    }

    /**
     * Все сохранённые версии алгоритма и указатель на активную. История не удаляется: откат меняет только
     * состояния и указатель, строки версий и журнала остаются.
     */
    public function versions(string $id): array
    {
        try { $handler = RitaAlgorithmCatalog::get($id); }
        catch (InvalidArgumentException $e) { throw new MirProblem(404, 'NOT_FOUND', 'Алгоритм не найден.'); }
        $q = $this->pdo->prepare('SELECT version, hash, source, author, created_at, state, data_json FROM rita_algorithm_version WHERE algorithm_id = :id ORDER BY created_at DESC, version DESC');
        $q->execute(['id' => $id]);
        $pointer = $this->pointerRow($id, false);
        $items = [];
        foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $manifest = json_decode((string)$row['data_json'], true);
            $manifest = is_array($manifest) ? $manifest : [];
            $version = (string)$row['version'];
            $items[] = [
                'version' => $version,
                'hash' => (string)$row['hash'],
                'state' => (string)$row['state'],
                'source' => (string)$row['source'],
                'author' => (string)$row['author'],
                'createdAt' => (string)$row['created_at'],
                'handlerVersion' => is_string($manifest['handlerVersion'] ?? null) ? $manifest['handlerVersion'] : null,
                'handlerHash' => is_string($manifest['handlerHash'] ?? null) ? $manifest['handlerHash'] : null,
                'runId' => is_string($manifest['runId'] ?? null) ? $manifest['runId'] : null,
                'active' => $pointer !== null && (string)$pointer['version'] === $version,
                'previous' => $pointer !== null && $pointer['previous_version'] !== null && $pointer['previous_version'] !== ''
                    && (string)$pointer['previous_version'] === $version,
            ];
        }
        return ['algorithmId' => $id, 'handlerVersion' => $handler['version'], 'handlerHash' => $handler['sourceHash'],
            'activeVersion' => $pointer['version'] ?? null, 'previousVersion' => $pointer['previous_version'] ?? null,
            'generation' => $pointer ? (int)$pointer['generation'] : 0, 'items' => $items];
    }

    /** Журнал действий по алгоритму, новые сверху; записи только добавляются и не удаляются. */
    public function history(string $id, int $limit = 100): array
    {
        try { RitaAlgorithmCatalog::get($id); }
        catch (InvalidArgumentException $e) { throw new MirProblem(404, 'NOT_FOUND', 'Алгоритм не найден.'); }
        $limit = max(1, min(200, $limit));
        $q = $this->pdo->prepare('SELECT id, version, action, actor, occurred_at, detail_json FROM rita_algorithm_audit WHERE algorithm_id = :id ORDER BY occurred_at DESC, id DESC LIMIT ' . $limit);
        $q->execute(['id' => $id]);
        $items = [];
        foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $detail = json_decode((string)$row['detail_json'], true);
            $items[] = ['id' => (string)$row['id'], 'version' => $row['version'] !== null ? (string)$row['version'] : null,
                'action' => (string)$row['action'], 'actor' => (string)$row['actor'], 'occurredAt' => (string)$row['occurred_at'],
                'detail' => is_array($detail) ? $detail : []];
        }
        $q = $this->pdo->prepare('SELECT COUNT(*) FROM rita_algorithm_audit WHERE algorithm_id = :id');
        $q->execute(['id' => $id]);
        return ['algorithmId' => $id, 'items' => $items, 'total' => (int)$q->fetchColumn(), 'limit' => $limit, 'returned' => count($items)];
    }

    /**
     * Контролируемый откат на предыдущую активную версию. Перед переключением заново проверяются манифест и его
     * хеш, неизменность черновика, успешный прогон, зависимости и текущий доверенный обработчик. После отката
     * предыдущей активной становится версия, с которой откатились, поэтому история допускает и обратный переход.
     */
    public function rollback(string $id, array $in, string $actor): array
    {
        if (array_diff(array_keys($in), ['hash']) || (array_key_exists('hash', $in) && (!is_string($in['hash']) || !preg_match('/^[a-f0-9]{64}$/D', $in['hash'])))) {
            throw new MirProblem(422, 'VALIDATION_ERROR', 'Тело отката: пустое или {hash}.');
        }
        try {
            return $this->atomic(function () use ($id, $in, $actor): array {
                $this->lockAlgorithm($id);
                $pointer = $this->pointerRow($id, true);
                if (!$pointer) throw new MirProblem(409, 'CONFLICT', 'Нет активной версии: откатывать некуда.');
                $from = (string)$pointer['version'];
                $to = $pointer['previous_version'] !== null && $pointer['previous_version'] !== '' ? (string)$pointer['previous_version'] : null;
                if ($to === null || $to === $from) throw new MirProblem(409, 'CONFLICT', 'Предыдущей активной версии нет.');
                $current = $this->versionRow($id, $from, true);
                if (!$current || (string)$current['state'] !== 'active'
                    || !hash_equals((string)$current['hash'], (string)$pointer['version_hash'])) {
                    throw new MirProblem(409, 'CONFLICT', 'Активная версия и указатель расходятся.');
                }
                $target = $this->versionRow($id, $to, true);
                if (!$target) throw new MirProblem(409, 'CONFLICT', 'Предыдущая версия не найдена.');
                $decoded = $this->decodedManifest($target, $id, $to);
                if (isset($in['hash'])) $this->assertVersionHash($target, $decoded['manifest'], $in['hash'], 'Хеш версии отката не совпадает.');
                if (!in_array((string)$target['state'], ['approved', 'published'], true)) throw new MirProblem(409, 'CONFLICT', 'Предыдущая версия не подтверждена.');
                $this->verifyCurrentDraft($id, $to, (string)$decoded['manifest']['draftHash']);
                $this->verifyRun($id, $to, $decoded['manifest']);
                $this->verifyDependencies($id, $decoded['draft'], $decoded['handler']);
                $q = $this->pdo->prepare("UPDATE rita_algorithm_version SET state = 'approved' WHERE algorithm_id = :id AND version = :version AND state = 'active'");
                $q->execute(['id' => $id, 'version' => $from]);
                if ($q->rowCount() !== 1) throw new MirProblem(409, 'CONFLICT', 'Активная версия изменилась во время отката.');
                $q = $this->pdo->prepare("UPDATE rita_algorithm_version SET state = 'active' WHERE algorithm_id = :id AND version = :version AND state IN ('approved', 'published')");
                $q->execute(['id' => $id, 'version' => $to]);
                if ($q->rowCount() !== 1) throw new MirProblem(409, 'CONFLICT', 'Предыдущая версия изменилась во время отката.');
                $generation = (int)$pointer['generation'] + 1;
                $now = gmdate('c');
                $q = $this->pdo->prepare('UPDATE rita_algorithm_active SET version = :version, version_hash = :hash, handler_version = :hv, handler_hash = :hh, generation = :generation, previous_version = :previous, actor = :actor, activated_at = :at WHERE algorithm_id = :id');
                $q->execute(['version' => $to, 'hash' => $target['hash'], 'hv' => $decoded['handler']['version'],
                    'hh' => $decoded['handler']['sourceHash'], 'generation' => $generation, 'previous' => $from, 'actor' => $actor,
                    'at' => $now, 'id' => $id]);
                if ($q->rowCount() !== 1) throw new MirProblem(409, 'CONFLICT', 'Активный указатель изменился во время отката.');
                $this->audit($id, $to, 'rollback', $actor, ['fromVersion' => $from, 'toVersion' => $to, 'hash' => $target['hash'],
                    'previousVersion' => $from, 'generation' => $generation,
                    'handlerVersion' => $decoded['handler']['version'], 'handlerHash' => $decoded['handler']['sourceHash']]);
                return ['algorithmId' => $id, 'version' => $to, 'hash' => $target['hash'],
                    'handlerVersion' => $decoded['handler']['version'], 'handlerHash' => $decoded['handler']['sourceHash'],
                    'state' => 'active', 'active' => true, 'generation' => $generation, 'previousVersion' => $from,
                    'actor' => $actor, 'activatedAt' => $now, 'manifest' => $decoded['manifest']];
            });
        } catch (MirProblem $e) {
            throw $e;
        } catch (PDOException $e) {
            throw new MirProblem(503, 'UNAVAILABLE', 'Не удалось выполнить откат; активная версия не изменена.');
        }
    }

    /** Активный указатель и его совместимость с текущим доверенным обработчиком. */
    public function active(string $id): array
    {
        try { RitaAlgorithmCatalog::get($id); }
        catch (InvalidArgumentException $e) { throw new MirProblem(404, 'NOT_FOUND', 'Алгоритм не найден.'); }
        $pointer = $this->pointerRow($id, false);
        if (!$pointer) return ['algorithmId' => $id, 'active' => false, 'version' => null, 'hash' => null, 'handlerVersion' => null,
            'handlerHash' => null, 'generation' => 0, 'previousVersion' => null, 'actor' => null, 'activatedAt' => null,
            'state' => 'none', 'compatible' => false];
        $row = $this->versionRow($id, (string)$pointer['version'], false);
        $compatible = false;
        if ($row && (string)$row['state'] === 'active' && hash_equals((string)$row['hash'], (string)$pointer['version_hash'])) {
            try {
                $decoded = $this->decodedManifest($row, $id, (string)$pointer['version']);
                $compatible = hash_equals((string)$pointer['handler_hash'], (string)$decoded['handler']['sourceHash'])
                    && (string)$pointer['handler_version'] === (string)$decoded['handler']['version'];
            } catch (Throwable) { $compatible = false; }
        }
        return ['algorithmId' => $id, 'active' => $compatible, 'version' => $pointer['version'], 'hash' => $pointer['version_hash'],
            'handlerVersion' => $pointer['handler_version'], 'handlerHash' => $pointer['handler_hash'],
            'generation' => (int)$pointer['generation'], 'previousVersion' => $pointer['previous_version'],
            'actor' => $pointer['actor'], 'activatedAt' => $pointer['activated_at'],
            'state' => $compatible ? 'active' : 'stale', 'compatible' => $compatible];
    }

    /**
     * Действующая версия алгоритма для настоящего серверного пути: только активный указатель, только
     * совместимый манифест и текущий доверенный обработчик. Нет указателя или он несовместим — null,
     * и вызывающий путь сохраняет прежнее поведение без версии.
     */
    public function activeConfig(string $id): ?array
    {
        $pointer = $this->pointerRow($id, false);
        if (!$pointer) return null;
        $row = $this->versionRow($id, (string)$pointer['version'], false);
        if (!$row || (string)$row['state'] !== 'active' || !hash_equals((string)$row['hash'], (string)$pointer['version_hash'])) return null;
        try { $decoded = $this->decodedManifest($row, $id, (string)$pointer['version']); }
        catch (Throwable) { return null; }
        if (!hash_equals((string)$pointer['handler_hash'], (string)$decoded['handler']['sourceHash'])
            || (string)$pointer['handler_version'] !== (string)$decoded['handler']['version']) return null;
        return ['algorithmId' => $id, 'version' => (string)$pointer['version'], 'hash' => (string)$pointer['version_hash'],
            'generation' => (int)$pointer['generation'], 'handlerVersion' => (string)$pointer['handler_version'],
            'handlerHash' => (string)$pointer['handler_hash'], 'draftHash' => $decoded['manifest']['draftHash'],
            'draft' => $decoded['draft'], 'config' => $decoded['draft']['config']];
    }

    /**
     * Исполнение активной версии доверенным обработчиком. Это настоящий серверный путь: конфигурация берётся
     * только из активного указателя, формулы проверяются заново и вычисляются RitaExpression.
     */
    public function runActive(string $id, array $in): array
    {
        if (array_keys($in) !== ['inputs'] || !is_array($in['inputs'])) throw new MirProblem(422, 'VALIDATION_ERROR', 'Тело запуска: {inputs}.');
        $active = $this->active($id);
        if (!$active['active']) throw new MirProblem(409, 'CONFLICT', 'Нет совместимой активной версии.');
        $row = $this->versionRow($id, (string)$active['version'], false);
        if (!$row) throw new MirProblem(409, 'CONFLICT', 'Активная версия не найдена.');
        $decoded = $this->decodedManifest($row, $id, (string)$active['version']);
        $draft = $decoded['draft'];
        if (($draft['type'] ?? '') === 'calculation' && $id === 'rita.engineer.beam') {
            $declared = $draft['inputs'] ?? [];
            $values = $in['inputs'];
            if (array_diff(array_keys($values), $declared) || array_diff($declared, array_keys($values))) {
                throw new MirProblem(422, 'VALIDATION_ERROR', 'Входы должны содержать все объявленные имена.');
            }
            $out = RitaAlgorithmCatalog::invoke($id, ['input' => array_merge($values, $draft['config']['limits'])]);
            return ['algorithmId' => $id, 'version' => $active['version'], 'hash' => $active['hash'],
                'generation' => $active['generation'], 'values' => $out];
        }
        $formulas = $draft['config']['expressions'] ?? [];
        if (!is_array($formulas) || !$formulas) throw new MirProblem(409, 'CONFLICT', 'Активная версия не содержит формул.');
        $declared = $draft['inputs'] ?? [];
        $values = $in['inputs'];
        if (array_diff(array_keys($values), $declared) || array_diff($declared, array_keys($values))) {
            throw new MirProblem(422, 'VALIDATION_ERROR', 'Входы должны содержать все объявленные имена.');
        }
        foreach ($values as $value) if ((!is_int($value) && !is_float($value)) || !is_finite((float)$value)) throw new MirProblem(422, 'VALIDATION_ERROR', 'Значения входов должны быть конечными числами.');
        $eval = static function (string $name) use (&$eval, &$values, $formulas): float {
            if (array_key_exists($name, $values)) return (float)$values[$name];
            foreach (RitaExpression::names($formulas[$name]) as $dep) if (array_key_exists($dep, $formulas)) $eval($dep);
            return $values[$name] = RitaAlgorithmCatalog::invoke('rita.expression.evaluate', ['src' => $formulas[$name], 'vars' => $values]);
        };
        $actual = [];
        foreach (array_keys($formulas) as $name) $actual[$name] = $eval($name);
        return ['algorithmId' => $id, 'version' => $active['version'], 'hash' => $active['hash'],
            'generation' => $active['generation'], 'values' => $actual];
    }

    private function atomic(callable $work): mixed
    {
        $sqlite = $this->pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite';
        if ($sqlite) $this->pdo->exec('BEGIN IMMEDIATE');
        else $this->pdo->beginTransaction();
        try {
            $result = $work();
            if ($sqlite) $this->pdo->exec('COMMIT');
            else $this->pdo->commit();
            return $result;
        } catch (Throwable $e) {
            try {
                if ($sqlite) $this->pdo->exec('ROLLBACK');
                elseif ($this->pdo->inTransaction()) $this->pdo->rollBack();
            } catch (Throwable) {}
            throw $e;
        }
    }

    private function lockAlgorithm(string $id): void
    {
        $sql = 'SELECT id FROM rita_algorithm WHERE id = :id';
        if ($this->isMysql()) $sql .= ' FOR UPDATE';
        $q = $this->pdo->prepare($sql);
        $q->execute(['id' => $id]);
        if ($q->fetchColumn() === false) throw new MirProblem(404, 'NOT_FOUND', 'Алгоритм не найден.');
    }

    private function versionRow(string $id, string $version, bool $lock): ?array
    {
        $sql = 'SELECT algorithm_id, version, hash, state, data_json FROM rita_algorithm_version WHERE algorithm_id = :id AND version = :version';
        if ($lock && $this->isMysql()) $sql .= ' FOR UPDATE';
        $q = $this->pdo->prepare($sql);
        $q->execute(['id' => $id, 'version' => $version]);
        $row = $q->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    private function pointerRow(string $id, bool $lock): ?array
    {
        $sql = 'SELECT algorithm_id, version, version_hash, handler_version, handler_hash, generation, previous_version, actor, activated_at FROM rita_algorithm_active WHERE algorithm_id = :id';
        if ($lock && $this->isMysql()) $sql .= ' FOR UPDATE';
        $q = $this->pdo->prepare($sql);
        $q->execute(['id' => $id]);
        $row = $q->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    private function decodedManifest(array $row, string $id, string $version): array
    {
        try { $manifest = json_decode((string)$row['data_json'], true, 512, JSON_THROW_ON_ERROR); }
        catch (JsonException $e) { throw new MirProblem(409, 'CONFLICT', 'Сохранённый манифест повреждён.'); }
        if (!is_array($manifest) || ($manifest['format'] ?? null) !== 'rita-php-manifest/1'
            || ($manifest['algorithmId'] ?? null) !== $id || ($manifest['version'] ?? null) !== $version
            || !is_string($manifest['handlerVersion'] ?? null) || !is_string($manifest['handlerHash'] ?? null)
            || !preg_match('/^[a-f0-9]{64}$/D', $manifest['handlerHash'])
            || !is_string($manifest['draftHash'] ?? null) || !preg_match('/^[a-f0-9]{64}$/D', $manifest['draftHash'])
            || !is_string($manifest['runId'] ?? null) || !preg_match('/^[a-f0-9]{32}$/D', $manifest['runId'])
            || !is_array($manifest['draft'] ?? null)
            || !hash_equals((string)$row['hash'], hash('sha256', (string)$row['data_json']))) {
            throw new MirProblem(409, 'CONFLICT', 'Сохранённый манифест не соответствует версии.');
        }
        try { $handler = RitaAlgorithmCatalog::get($id); }
        catch (InvalidArgumentException $e) { throw new MirProblem(409, 'CONFLICT', 'Доверенный обработчик исчез из каталога.'); }
        if (($handler['environment'] ?? 'php') !== 'php' || (string)$handler['version'] !== $manifest['handlerVersion']
            || !hash_equals((string)$handler['sourceHash'], $manifest['handlerHash'])) {
            throw new MirProblem(409, 'CONFLICT', 'Доверенный обработчик изменился после подготовки версии.');
        }
        $draft = $manifest['draft'];
        if (($draft['algorithmId'] ?? null) !== $id || ($draft['version'] ?? null) !== $version
            || ($draft['type'] ?? null) !== $handler['type'] || ($draft['sourceVersion'] ?? null) !== $handler['version']
            || ($draft['sourceHash'] ?? null) !== $handler['sourceHash'] || RitaCandidateValidator::validate($draft)) {
            throw new MirProblem(409, 'CONFLICT', 'Кандидат несовместим с доверенным обработчиком.');
        }
        return ['manifest' => $manifest, 'handler' => $handler, 'draft' => $draft];
    }

    private function assertVersionHash(array $row, array $manifest, string $given, string $message): void
    {
        if (!hash_equals((string)$row['hash'], $given) && !hash_equals((string)$manifest['draftHash'], $given)) {
            throw new MirProblem(409, 'CONFLICT', $message);
        }
    }

    private function verifyCurrentDraft(string $id, string $version, string $draftHash): void
    {
        $sql = 'SELECT content, content_hash FROM rita_algorithm_draft WHERE algorithm_id = :id AND version = :version';
        if ($this->isMysql()) $sql .= ' FOR UPDATE';
        $q = $this->pdo->prepare($sql);
        $q->execute(['id' => $id, 'version' => $version]);
        $row = $q->fetch(PDO::FETCH_ASSOC);
        if (!$row || !hash_equals((string)$row['content_hash'], hash('sha256', (string)$row['content']))
            || !hash_equals((string)$row['content_hash'], $draftHash)) {
            throw new MirProblem(409, 'CONFLICT', 'Черновик изменился после подготовки версии.');
        }
    }

    private function verifyRun(string $id, string $version, array $manifest): void
    {
        $q = $this->pdo->prepare('SELECT result_json FROM rita_algorithm_example_run WHERE id = :run AND algorithm_id = :id AND version = :version AND draft_hash = :hash AND handler_version = :hv AND handler_hash = :hh');
        $q->execute(['run' => $manifest['runId'], 'id' => $id, 'version' => $version, 'hash' => $manifest['draftHash'],
            'hv' => $manifest['handlerVersion'], 'hh' => $manifest['handlerHash']]);
        $result = $q->fetchColumn();
        if ($result === false || (json_decode((string)$result, true)['passed'] ?? null) !== true) {
            throw new MirProblem(409, 'CONFLICT', 'Нет актуальной успешной проверки версии.');
        }
    }

    private function verifyDependencies(string $id, array $draft, array $handler): void
    {
        $deps = $draft['dependencies'] ?? [];
        if (!is_array($deps) || !array_is_list($deps)) throw new MirProblem(409, 'CONFLICT', 'Зависимости версии повреждены.');
        $provided = [];
        foreach ($deps as $dep) {
            if (!is_array($dep) || !is_string($dep['id'] ?? null) || !is_string($dep['version'] ?? null)
                || $dep['id'] === $id || isset($provided[$dep['id']])) {
                throw new MirProblem(409, 'CONFLICT', 'Некорректная или циклическая зависимость версии.');
            }
            try { $entry = RitaAlgorithmCatalog::get($dep['id']); }
            catch (InvalidArgumentException $e) { throw new MirProblem(409, 'CONFLICT', 'Зависимость отсутствует в доверенном каталоге.'); }
            if (($entry['environment'] ?? 'php') !== 'php' || (string)$entry['version'] !== $dep['version']) {
                throw new MirProblem(409, 'CONFLICT', 'Версия зависимости несовместима с доверенным каталогом.');
            }
            $provided[$dep['id']] = true;
        }
        foreach ($handler['dependencies'] as $required) {
            if (!isset($provided[$required['id']])) throw new MirProblem(409, 'CONFLICT', 'Отсутствует обязательная зависимость версии.');
        }
    }

    private function activationResult(array $row, array $manifest): array
    {
        return ['algorithmId' => $row['algorithm_id'], 'version' => $row['version'], 'hash' => $row['version_hash'],
            'handlerVersion' => $row['handler_version'], 'handlerHash' => $row['handler_hash'],
            'state' => 'active', 'active' => true, 'generation' => (int)$row['generation'],
            'previousVersion' => $row['previous_version'] !== null && $row['previous_version'] !== '' ? $row['previous_version'] : null,
            'actor' => $row['actor'], 'activatedAt' => $row['activated_at'], 'manifest' => $manifest];
    }

    private function audit(string $id, string $version, string $action, string $actor, array $detail): void
    {
        $this->pdo->prepare('INSERT INTO rita_algorithm_audit (id, algorithm_id, version, action, actor, occurred_at, detail_json) VALUES (:event, :id, :version, :action, :actor, :at, :detail)')
            ->execute(['event' => bin2hex(random_bytes(16)), 'id' => $id, 'version' => $version, 'action' => $action,
                'actor' => $actor, 'at' => self::stamp(), 'detail' => json_encode($detail, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)]);
    }

    /** Время события с микросекундами: журнал одного алгоритма упорядочивается без потери порядка. */
    private static function stamp(): string
    {
        $now = microtime(true);
        $seconds = (int)floor($now);
        $micros = (int)round(($now - $seconds) * 1_000_000);
        if ($micros >= 1_000_000) { $seconds++; $micros = 0; }
        return gmdate('Y-m-d\TH:i:s', $seconds) . sprintf('.%06d+00:00', $micros);
    }

    private function isMysql(): bool { return $this->pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql'; }
}
