<?php
declare(strict_types=1);

/**
 * Состояние зеркала памяти и алгоритмов для панели: реплики, ревизии, проверки, ошибки и
 * допустимые операции. Только чтение метаданных из MySQL/SQLite; байты копий, manifest и
 * свободные сообщения об ошибках наружу не отдаются.
 *
 * Права: гость не получает ничего; вошедший видит только доступные ему реплики (владелец,
 * участник проекта или общая), администратор — все. Запись без строки доступа видна только
 * администратору, поэтому забытая настройка не раскрывает чужие данные.
 *
 * Разрешённые операции — это не действие, а ответ на вопрос «что можно сделать»: каждая
 * пара несёт причину отказа. Наличие операции в списке не заменяет серверную проверку при
 * её выполнении и не подтверждает истинность копии.
 */
final class RitaMirrorStatus
{
    public const VISIBILITIES = ['private', 'project', 'shared'];
    public const STATUSES = ['online', 'offline', 'degraded', 'unknown'];
    private const PASS_RESULTS = ['ok', 'pass', 'passed', 'success'];
    private const NON_ERROR_OUTCOMES = ['ok', 'success', 'applied', 'completed', 'activated', 'restored', 'candidate', 'pending', 'started', 'running'];

    public function __construct(private PDO $db) {}

    private function admin(RequestContext $ctx): bool
    {
        return $ctx->isAuthenticated() && $ctx->isAdmin();
    }

    private function user(RequestContext $ctx): string
    {
        if (!$ctx->isAuthenticated() || $ctx->getUserId() === null || $ctx->getUserId() === '') {
            throw new MirProblem(401, 'UNAUTHORIZED', 'Состояние зеркала доступно после входа.');
        }
        return (string)$ctx->getUserId();
    }

    private static function now(): string { return gmdate('Y-m-d\TH:i:s\Z'); }

    /** @return array<string, array> */
    private function accessRows(): array
    {
        $out = [];
        try {
            foreach ($this->db->query('SELECT replica_id, visibility, owner_user_id, project_id FROM rita_mirror_replica_access')->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $out[(string)$row['replica_id']] = $row;
            }
        } catch (Throwable) {
            return [];
        }
        return $out;
    }

    private function projectMember(string $uid, string $projectId): bool
    {
        if ($projectId === '') return false;
        try {
            $s = $this->db->prepare('SELECT 1 FROM mir_team_projects t JOIN mir_organizations o ON o.organization_id = t.organization_id '
                . 'WHERE t.project_id = :p AND (o.owner_id = :u OR EXISTS ('
                . 'SELECT 1 FROM mir_organization_members m WHERE m.organization_id = o.organization_id AND m.user_id = :u))');
            $s->execute(['p' => $projectId, 'u' => $uid]);
            return (bool)$s->fetchColumn();
        } catch (Throwable) {
            return false;
        }
    }

    private function canSee(RequestContext $ctx, ?array $access): bool
    {
        if ($this->admin($ctx)) return true;
        if ($access === null) return false;
        $uid = (string)$ctx->getUserId();
        $visibility = (string)($access['visibility'] ?? '');
        if (!in_array($visibility, self::VISIBILITIES, true)) return false;
        if ($visibility === 'shared') return true;
        if ((string)($access['owner_user_id'] ?? '') === $uid) return true;
        if ($visibility === 'project') return $this->projectMember($uid, (string)($access['project_id'] ?? ''));
        return false;
    }

    /** @return array{0: array<int,array>, 1: array<string,array>} */
    private function replicaRows(RequestContext $ctx): array
    {
        $this->user($ctx);
        $access = $this->accessRows();
        $rows = $this->db->query('SELECT id, source_id, scope, role, independence, independence_checked_at FROM rita_mirror_replica ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
        $visible = [];
        $byId = [];
        foreach ($rows as $row) {
            $id = (string)$row['id'];
            $row['_access'] = $access[$id] ?? null;
            if (!$this->canSee($ctx, $row['_access'])) continue;
            $visible[] = $row;
            $byId[$id] = $row;
        }
        return [$visible, $byId];
    }

    private function stateRows(): array
    {
        $out = [];
        try {
            foreach ($this->db->query('SELECT replica_id, status, observed_at, last_applied_revision, last_applied_at, lag_seconds, error_code, error_at FROM rita_mirror_replica_state')->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $out[(string)$row['replica_id']] = $row;
            }
        } catch (Throwable) {
            return [];
        }
        return $out;
    }

    private function revisionRows(): array
    {
        return $this->db->query('SELECT id, source_id, scope, epoch, sequence, source_version, manifest_hash, created_at FROM rita_mirror_revision ORDER BY created_at DESC, id')->fetchAll(PDO::FETCH_ASSOC);
    }

    private function applyRows(): array
    {
        try {
            return $this->db->query('SELECT replica_id, revision_id, applied_at FROM rita_mirror_apply_log')->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable) {
            return [];
        }
    }

    private function checkRows(): array
    {
        try {
            return $this->db->query('SELECT id, replica_id, revision_id, checked_at, result FROM rita_mirror_check ORDER BY checked_at DESC, id')->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable) {
            return [];
        }
    }

    private function conflictRows(): array
    {
        try {
            return $this->db->query('SELECT id, source_id, scope, epoch, sequence, kind, reason_code, status, created_at, resolved_at FROM rita_mirror_quarantine ORDER BY created_at DESC, id')->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable) {
            return [];
        }
    }

    private function restoreEventRows(): array
    {
        try {
            return $this->db->query('SELECT id, replica_id, revision_id, occurred_at, action, outcome FROM rita_mirror_restore_event ORDER BY occurred_at DESC, id')->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable) {
            return [];
        }
    }

    /**
     * Резервные копии — отдельные версионированные точки восстановления. Берём только метаданные:
     * manifest и storage_ref наружу не отдаются. Уровень независимости носителя показывается как
     * заявлен и подтверждён; без даты проверки он остаётся неподтверждённым.
     *
     * @return array<int,array>
     */
    private function backupRows(): array
    {
        try {
            return $this->db->query('SELECT b.id, b.source_id, b.scope, b.epoch, b.sequence, b.source_version, b.tier, '
                . 'b.manifest_hash, b.object_count, b.bytes, b.status, b.created_at, b.verified_at, b.verify_result, b.pinned, '
                . 't.independence, t.independence_checked_at '
                . 'FROM rita_mirror_backup b LEFT JOIN rita_mirror_backup_tier t ON t.id = b.tier '
                . 'ORDER BY b.created_at DESC, b.id')->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable) {
            return [];
        }
    }

    private static function pass(?string $result): bool
    {
        return $result !== null && in_array(strtolower($result), self::PASS_RESULTS, true);
    }

    private static function scopeKey(string $source, string $scope): string { return $source . "\0" . $scope; }

    private static function ageSeconds(?string $at): ?int
    {
        if ($at === null || $at === '') return null;
        $ts = strtotime($at);
        if ($ts === false) return null;
        return max(0, time() - $ts);
    }

    /** @param array<int,array> $rows */
    private static function sortBySequence(array $rows): array
    {
        usort($rows, static function (array $a, array $b): int {
            $cmp = (int)($b['sequence'] ?? 0) <=> (int)($a['sequence'] ?? 0);
            return $cmp !== 0 ? $cmp : strcmp((string)($b['created_at'] ?? ''), (string)($a['created_at'] ?? ''));
        });
        return $rows;
    }

    /** @return array<int,array> */
    public function replicas(RequestContext $ctx, array $query = []): array
    {
        [$rows] = $this->replicaRows($ctx);
        $states = $this->stateRows();
        $revisions = $this->revisionRows();
        $applies = $this->applyRows();
        $checks = $this->checkRows();
        $conflicts = $this->conflictRows();

        $revisionsByScope = [];
        foreach ($revisions as $revision) $revisionsByScope[self::scopeKey((string)$revision['source_id'], (string)$revision['scope'])][] = $revision;
        $appliedByReplica = [];
        foreach ($applies as $apply) $appliedByReplica[(string)$apply['replica_id']][] = (string)$apply['revision_id'];
        $checksByReplica = [];
        foreach ($checks as $check) $checksByReplica[(string)$check['replica_id']][] = $check;
        $openByScope = [];
        foreach ($conflicts as $conflict) {
            if ((string)$conflict['status'] === 'open') $openByScope[self::scopeKey((string)$conflict['source_id'], (string)$conflict['scope'])] =
                ($openByScope[self::scopeKey((string)$conflict['source_id'], (string)$conflict['scope'])] ?? 0) + 1;
        }

        $items = [];
        foreach ($rows as $row) {
            $id = (string)$row['id'];
            $source = (string)$row['source_id'];
            $scope = (string)$row['scope'];
            $state = $states[$id] ?? null;
            $status = strtolower((string)($state['status'] ?? 'unknown'));
            if (!in_array($status, self::STATUSES, true)) $status = 'unknown';
            $scopeRevisions = self::sortBySequence($revisionsByScope[self::scopeKey($source, $scope)] ?? []);
            $latest = $scopeRevisions[0] ?? null;
            $replicaChecks = $checksByReplica[$id] ?? [];
            $passed = false;
            foreach ($replicaChecks as $check) if (self::pass((string)($check['result'] ?? ''))) { $passed = true; break; }
            $lastCheck = $replicaChecks[0] ?? null;
            $applied = $appliedByReplica[$id] ?? [];
            $visibleRevisionIds = array_map(static fn(array $revision): string => (string)$revision['id'], $scopeRevisions);
            $pending = count(array_diff($visibleRevisionIds, $applied));
            $lag = isset($state['lag_seconds']) && $state['lag_seconds'] !== null
                ? max(0, (int)$state['lag_seconds'])
                : self::ageSeconds(isset($state['last_applied_at']) ? (string)$state['last_applied_at'] : null);
            $item = [
                'id' => $id,
                'sourceId' => $source,
                'scope' => $scope,
                'role' => (string)$row['role'],
                'independence' => (string)$row['independence'],
                'independenceCheckedAt' => $row['independence_checked_at'] !== null ? (string)$row['independence_checked_at'] : null,
                'independenceVerified' => $row['independence_checked_at'] !== null && $row['independence_checked_at'] !== '',
                'status' => $status,
                'available' => $status === 'online',
                'observedAt' => isset($state['observed_at']) && $state['observed_at'] !== null ? (string)$state['observed_at'] : null,
                'lastAppliedRevision' => isset($state['last_applied_revision']) && $state['last_applied_revision'] !== null ? (string)$state['last_applied_revision'] : null,
                'lastAppliedAt' => isset($state['last_applied_at']) && $state['last_applied_at'] !== null ? (string)$state['last_applied_at'] : null,
                'lagSeconds' => $lag,
                'pendingRevisions' => $pending,
                'latestRevision' => $latest === null ? null : self::revisionView($latest),
                'verified' => $passed,
                'lastCheck' => $lastCheck === null ? null : self::checkView($lastCheck),
                'openConflicts' => $openByScope[self::scopeKey($source, $scope)] ?? 0,
                'error' => isset($state['error_code']) && $state['error_code'] !== null
                    ? ['code' => (string)$state['error_code'], 'at' => isset($state['error_at']) && $state['error_at'] !== null ? (string)$state['error_at'] : null]
                    : null,
                'visibility' => $row['_access'] !== null ? (string)$row['_access']['visibility'] : 'admin-only',
                'projectId' => $row['_access'] !== null && $row['_access']['project_id'] !== null ? (string)$row['_access']['project_id'] : null,
                'owned' => $row['_access'] !== null && (string)($row['_access']['owner_user_id'] ?? '') === (string)$ctx->getUserId(),
            ];
            if ($this->admin($ctx) && $row['_access'] !== null) {
                $item['ownerUserId'] = $row['_access']['owner_user_id'] !== null ? (string)$row['_access']['owner_user_id'] : null;
            }
            $item['operations'] = $this->operationsFor($ctx, $item);
            $items[] = $item;
        }

        $statusFilter = strtolower((string)($query['status'] ?? ''));
        $sourceFilter = (string)($query['source'] ?? '');
        $scopeFilter = (string)($query['scope'] ?? '');
        $items = array_values(array_filter($items, static function (array $item) use ($statusFilter, $sourceFilter, $scopeFilter): bool {
            if ($statusFilter !== '' && $item['status'] !== $statusFilter) return false;
            if ($sourceFilter !== '' && $item['sourceId'] !== $sourceFilter) return false;
            if ($scopeFilter !== '' && $item['scope'] !== $scopeFilter) return false;
            return true;
        }));
        $limit = self::limit($query['limit'] ?? null, 200);
        return array_slice($items, 0, $limit);
    }

    private static function limit(mixed $raw, int $default): int
    {
        $value = is_numeric($raw) ? (int)$raw : $default;
        return max(1, min(500, $value));
    }

    private static function revisionView(array $revision): array
    {
        return [
            'id' => (string)$revision['id'],
            'sourceId' => (string)$revision['source_id'],
            'scope' => (string)$revision['scope'],
            'epoch' => (string)$revision['epoch'],
            'sequence' => (int)$revision['sequence'],
            'sourceVersion' => (string)$revision['source_version'],
            'manifestHash' => (string)$revision['manifest_hash'],
            'createdAt' => (string)$revision['created_at'],
        ];
    }

    private static function checkView(array $check): array
    {
        return [
            'id' => (string)$check['id'],
            'replicaId' => (string)$check['replica_id'],
            'revisionId' => (string)$check['revision_id'],
            'checkedAt' => (string)$check['checked_at'],
            'result' => (string)$check['result'],
            'passed' => self::pass((string)$check['result']),
        ];
    }

    /** Одна видимая реплика или null: чужой не раскрываем даже факт существования. */
    public function replica(RequestContext $ctx, string $id): ?array
    {
        foreach ($this->replicas($ctx) as $item) if ($item['id'] === $id) return $item;
        return null;
    }

    /** @return array{replicaId:string,available:bool,status:string,operations:array<int,array>} */
    public function operations(RequestContext $ctx, string $id): array
    {
        $replica = $this->replica($ctx, $id);
        if ($replica === null) throw new MirProblem(404, 'NOT_FOUND', 'Реплика не найдена или недоступна.');
        return [
            'replicaId' => $replica['id'],
            'available' => $replica['available'],
            'status' => $replica['status'],
            'operations' => $this->operationsFor($ctx, $replica),
        ];
    }

    /** @return array<int,array{id:string,allowed:bool,reason:?string}> */
    private function operationsFor(RequestContext $ctx, array $replica): array
    {
        $admin = $this->admin($ctx);
        $available = $replica['status'] === 'online';
        $hasRevision = $replica['latestRevision'] !== null;
        $verified = $replica['verified'] === true;
        $pending = (int)$replica['pendingRevisions'];
        $ops = [];
        $ops[] = ['id' => 'read-state', 'allowed' => true, 'reason' => null];
        $ops[] = $this->operation('verify-replica', $admin, $available ? ($hasRevision ? null : 'revision-missing') : ($replica['status'] === 'unknown' ? 'replica-state-unknown' : 'replica-unavailable'));
        $ops[] = $this->operation('restore-revision', $admin, !$available ? 'replica-unavailable' : (!$hasRevision ? 'revision-missing' : (!$verified ? 'not-verified' : null)));
        $ops[] = $this->operation('retry-apply', $admin, !$hasRevision ? 'revision-missing' : (($pending > 0 || $replica['lagSeconds'] > 0 || !$available) ? null : 'up-to-date'));
        $ops[] = $this->operation('resolve-conflict', $admin, $replica['openConflicts'] > 0 ? null : 'no-open-conflict');
        return $ops;
    }

    private function operation(string $id, bool $admin, ?string $reason): array
    {
        if (!$admin) return ['id' => $id, 'allowed' => false, 'reason' => 'admin-required'];
        return ['id' => $id, 'allowed' => $reason === null, 'reason' => $reason];
    }

    public function revisions(RequestContext $ctx, array $query = []): array
    {
        $this->user($ctx);
        $replicas = $this->replicas($ctx);
        $scopes = [];
        foreach ($replicas as $replica) $scopes[self::scopeKey($replica['sourceId'], $replica['scope'])] = true;
        $applies = $this->applyRows();
        $appliedDates = [];
        foreach ($applies as $apply) $appliedDates[(string)$apply['replica_id'] . "\0" . (string)$apply['revision_id']] = (string)$apply['applied_at'];
        $items = [];
        foreach (self::sortBySequence($this->revisionRows()) as $revision) {
            $source = (string)$revision['source_id'];
            if (!isset($scopes[self::scopeKey($source, (string)$revision['scope'])])) continue;
            if (($query['source'] ?? '') !== '' && $source !== (string)$query['source']) continue;
            if (($query['scope'] ?? '') !== '' && (string)$revision['scope'] !== (string)$query['scope']) continue;
            $view = self::revisionView($revision);
            $view['appliedTo'] = [];
            foreach ($replicas as $replica) {
                if ($replica['sourceId'] !== $source || $replica['scope'] !== $revision['scope']) continue;
                $key = $replica['id'] . "\0" . $view['id'];
                $view['appliedTo'][] = ['replicaId' => $replica['id'], 'appliedAt' => $appliedDates[$key] ?? null];
            }
            $items[] = $view;
        }
        return array_slice($items, 0, self::limit($query['limit'] ?? null, 100));
    }

    public function checks(RequestContext $ctx, array $query = []): array
    {
        $this->user($ctx);
        $replicas = $this->replicas($ctx);
        $visible = [];
        foreach ($replicas as $replica) $visible[$replica['id']] = true;
        $items = [];
        foreach ($this->checkRows() as $check) {
            if (!isset($visible[(string)$check['replica_id']])) continue;
            if (($query['replica'] ?? '') !== '' && (string)$check['replica_id'] !== (string)$query['replica']) continue;
            if (($query['result'] ?? '') !== '' && strtolower((string)$check['result']) !== strtolower((string)$query['result'])) continue;
            $items[] = self::checkView($check);
        }
        return array_slice($items, 0, self::limit($query['limit'] ?? null, 100));
    }

    /** Ошибки: карантин, неудачные проверки, неудачные восстановления и недоступные реплики. */
    public function errors(RequestContext $ctx, array $query = []): array
    {
        $this->user($ctx);
        $replicas = $this->replicas($ctx);
        $visible = [];
        $scopes = [];
        foreach ($replicas as $replica) {
            $visible[$replica['id']] = $replica;
            $scopes[self::scopeKey($replica['sourceId'], $replica['scope'])] = true;
        }
        $items = [];
        $counts = ['quarantine' => 0, 'check' => 0, 'restore' => 0, 'replica' => 0];
        foreach ($this->conflictRows() as $conflict) {
            if ((string)$conflict['status'] !== 'open') continue;
            if (!isset($scopes[self::scopeKey((string)$conflict['source_id'], (string)$conflict['scope'])])) continue;
            $counts['quarantine']++;
            $items[] = [
                'kind' => 'quarantine',
                'id' => (string)$conflict['id'],
                'code' => (string)$conflict['reason_code'],
                'at' => (string)$conflict['created_at'],
                'status' => (string)$conflict['status'],
                'sourceId' => (string)$conflict['source_id'],
                'scope' => (string)$conflict['scope'],
                'epoch' => (string)$conflict['epoch'],
                'sequence' => (int)$conflict['sequence'],
            ];
        }
        foreach ($this->checkRows() as $check) {
            if (!isset($visible[(string)$check['replica_id']]) || self::pass((string)$check['result'])) continue;
            $counts['check']++;
            $items[] = ['kind' => 'check', 'id' => (string)$check['id'], 'code' => (string)$check['result'],
                'at' => (string)$check['checked_at'], 'replicaId' => (string)$check['replica_id'], 'revisionId' => (string)$check['revision_id']];
        }
        foreach ($this->restoreEventRows() as $event) {
            if (!isset($visible[(string)$event['replica_id']])) continue;
            $outcome = strtolower((string)$event['outcome']);
            if (in_array($outcome, self::NON_ERROR_OUTCOMES, true)) continue;
            $counts['restore']++;
            $items[] = ['kind' => 'restore', 'id' => (string)$event['id'], 'code' => (string)$event['outcome'],
                'at' => (string)$event['occurred_at'], 'replicaId' => (string)$event['replica_id'], 'revisionId' => (string)$event['revision_id']];
        }
        foreach ($replicas as $replica) {
            if ($replica['error'] === null) continue;
            $counts['replica']++;
            $items[] = ['kind' => 'replica', 'id' => $replica['id'], 'code' => $replica['error']['code'],
                'at' => $replica['error']['at'], 'replicaId' => $replica['id']];
        }
        usort($items, static fn(array $a, array $b): int => strcmp((string)($b['at'] ?? ''), (string)($a['at'] ?? '')));
        $kind = (string)($query['kind'] ?? '');
        if ($kind !== '') $items = array_values(array_filter($items, static fn(array $item): bool => $item['kind'] === $kind));
        return ['items' => array_slice($items, 0, self::limit($query['limit'] ?? null, 100)), 'counts' => $counts];
    }

    /**
     * Доступные точки восстановления: только те резервные копии, чей источник и область видны
     * человеку. Восстановительной считается полная и проверенная копия; неполная или
     * непроверенная показывается с причиной, но не выдаётся за точку восстановления.
     */
    public function restorePoints(RequestContext $ctx, array $query = []): array
    {
        $this->user($ctx);
        $replicas = $this->replicas($ctx);
        $scopes = [];
        foreach ($replicas as $replica) $scopes[self::scopeKey($replica['sourceId'], $replica['scope'])] = true;
        $items = [];
        foreach ($this->backupRows() as $row) {
            $source = (string)$row['source_id'];
            $scope = (string)$row['scope'];
            if (!isset($scopes[self::scopeKey($source, $scope)])) continue;
            if (($query['source'] ?? '') !== '' && $source !== (string)$query['source']) continue;
            if (($query['scope'] ?? '') !== '' && $scope !== (string)$query['scope']) continue;
            $status = strtolower((string)$row['status']);
            $verified = self::pass(isset($row['verify_result']) ? (string)$row['verify_result'] : null)
                || ($row['verified_at'] !== null && $row['verified_at'] !== '' && in_array($status, ['complete', 'ok'], true));
            $restorable = $status === 'complete' && $verified;
            $independence = in_array((string)$row['independence'], ['same-device', 'separate-device', 'unknown'], true)
                ? (string)$row['independence'] : 'unknown';
            $items[] = [
                'id' => (string)$row['id'],
                'sourceId' => $source,
                'scope' => $scope,
                'epoch' => (string)$row['epoch'],
                'sequence' => (int)$row['sequence'],
                'sourceVersion' => (string)$row['source_version'],
                'manifestHash' => (string)$row['manifest_hash'],
                'tier' => (string)$row['tier'],
                'tierIndependence' => $independence,
                'tierIndependenceCheckedAt' => $row['independence_checked_at'] !== null ? (string)$row['independence_checked_at'] : null,
                'independenceVerified' => $independence !== 'unknown' && $row['independence_checked_at'] !== null && $row['independence_checked_at'] !== '',
                'objectCount' => (int)$row['object_count'],
                'bytes' => (int)$row['bytes'],
                'status' => $status,
                'createdAt' => (string)$row['created_at'],
                'verifiedAt' => $row['verified_at'] !== null ? (string)$row['verified_at'] : null,
                'verifyResult' => $row['verify_result'] !== null ? (string)$row['verify_result'] : null,
                'verified' => $verified,
                'restorable' => $restorable,
                'reasonCode' => $restorable ? null : ($status !== 'complete' ? 'backup-incomplete' : 'backup-unverified'),
                'pinned' => (int)$row['pinned'] === 1,
            ];
        }
        $limit = self::limit($query['limit'] ?? null, 200);
        $restorable = 0;
        foreach ($items as $item) if ($item['restorable']) $restorable++;
        return ['items' => array_slice($items, 0, $limit), 'total' => count($items), 'restorable' => $restorable];
    }

    public function state(RequestContext $ctx): array
    {
        $uid = $this->user($ctx);
        $replicas = $this->replicas($ctx);
        $errors = $this->errors($ctx);
        $points = $this->restorePoints($ctx);
        $online = 0;
        $offline = 0;
        $degraded = 0;
        $verified = 0;
        $maxLag = 0;
        foreach ($replicas as $replica) {
            if ($replica['status'] === 'online') $online++;
            elseif ($replica['status'] === 'offline') $offline++;
            elseif ($replica['status'] === 'degraded') $degraded++;
            if ($replica['verified']) $verified++;
            if ($replica['lagSeconds'] !== null) $maxLag = max($maxLag, (int)$replica['lagSeconds']);
        }
        $summary = [
            'replicas' => count($replicas),
            'online' => $online,
            'offline' => $offline,
            'degraded' => $degraded,
            'verified' => $verified,
            'unverified' => count($replicas) - $verified,
            'pendingRevisions' => array_sum(array_map(static fn(array $item): int => (int)$item['pendingRevisions'], $replicas)),
            'openConflicts' => array_sum(array_map(static fn(array $item): int => (int)$item['openConflicts'], $replicas)),
            'maxLagSeconds' => $maxLag,
            'restorePoints' => $points['total'],
            'restorablePoints' => $points['restorable'],
        ];
        $warnings = [];
        if ($replicas !== [] && $verified === 0) $warnings[] = ['code' => 'no-verified-replica', 'message' => 'Ни одна реплика не имеет успешной проверки: восстановление не подтверждено.'];
        if ($offline > 0) $warnings[] = ['code' => 'replica-unavailable', 'message' => 'Есть недоступные реплики: их состояние и отставание не подтверждены.'];
        if ($replicas !== [] && $points['restorable'] === 0) $warnings[] = ['code' => 'no-restorable-points', 'message' => 'Нет точек восстановления: полная проверенная резервная копия не зарегистрирована.'];
        foreach ($replicas as $replica) {
            if ($replica['independenceVerified']) continue;
            $warnings[] = ['code' => 'independence-unverified', 'message' => 'Независимость носителя не проверена.', 'replicaId' => $replica['id']];
        }
        $admin = $this->admin($ctx);
        $operations = [];
        foreach (['verify-replica', 'restore-revision', 'retry-apply', 'resolve-conflict'] as $id) {
            $allowed = false;
            $reasons = [];
            foreach ($replicas as $replica) {
                foreach ($replica['operations'] as $operation) {
                    if ($operation['id'] !== $id) continue;
                    if ($operation['allowed']) $allowed = true;
                    elseif ($operation['reason'] !== null) $reasons[] = $operation['reason'];
                }
            }
            $operations[] = ['id' => $id, 'allowed' => $admin && $allowed,
                'reason' => $admin ? ($allowed ? null : ($reasons[0] ?? 'not-applicable')) : 'admin-required'];
        }
        return [
            'generatedAt' => self::now(),
            'actor' => ['id' => $uid, 'admin' => $admin],
            'summary' => $summary,
            'operations' => $operations,
            'warnings' => $warnings,
            'errors' => $errors['counts'],
            'replicas' => $replicas,
        ];
    }
}
