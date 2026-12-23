<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaMirrorSampledVerify.php';
require_once __DIR__ . '/RitaMirrorSetTarget.php';

/**
 * Несколько целей зеркала памяти Риты (до трёх) и кворум по большинству.
 *
 * Каждая цель — отдельный каталог со своей ревизией. Состояние определяется по большинству
 * только среди доступных и исправных целей (result=match): недоступная или испорченная цель
 * не голосует, поэтому кворум не объявляется, если голосов меньше большинства. Одна копия —
 * это не кворум. При расхождении ревизий сохраняются все версии и показывается конфликт;
 * «правильная» версия автоматически не выбирается.
 *
 * Это не резервная копия и не проверка независимости носителей: три каталога могут лежать
 * на одном диске, и совпадение hash подтверждает целостность относительно manifest, а не
 * истинность факта. Абсолютные пути, значения payload и секреты в результат не попадают —
 * только метки целей, размеры, hash, ревизии и короткие коды.
 *
 *   new RitaMirrorQuorum([['id' => 'a', 'root' => $dir1], $dir2, $dir3])
 *   ->verify($options)       — сверить все цели и свести кворум;
 *   ->replicate($objects)    — записать один и тот же набор во все цели.
 */
final class RitaMirrorQuorum
{
    public const SCHEMA = 'rita-mirror-quorum/1';
    public const MAX_TARGETS = 3;
    public const MIN_TARGETS = 1;

    /** @var list<array{id:string,root:string}> */
    private array $targets;

    /**
     * @param list<string|array{id?:string,root:string}> $targets
     */
    public function __construct(array $targets)
    {
        $normalized = [];
        $ids = [];
        $roots = [];
        foreach (array_values($targets) as $index => $target) {
            if (is_string($target)) $target = ['root' => $target];
            if (!is_array($target)) throw new InvalidArgumentException('Цель должна быть каталогом или парой id/root.');
            $id = trim((string)($target['id'] ?? ('target-' . ($index + 1))));
            $root = trim((string)($target['root'] ?? ''));
            if (!preg_match('/^[A-Za-z0-9._-]{1,64}$/', $id) || $id === '.' || $id === '..') {
                throw new InvalidArgumentException('Недопустимая метка цели.');
            }
            if ($root === '') throw new InvalidArgumentException('У цели не указан каталог.');
            if (isset($ids[$id])) throw new InvalidArgumentException('Метки целей должны различаться.');
            if (isset($roots[$root])) throw new InvalidArgumentException('Цели должны быть разными каталогами.');
            $ids[$id] = true;
            $roots[$root] = true;
            $normalized[] = ['id' => $id, 'root' => $root];
        }
        if (count($normalized) < self::MIN_TARGETS) throw new InvalidArgumentException('Нужна хотя бы одна цель.');
        if (count($normalized) > self::MAX_TARGETS) throw new InvalidArgumentException('Поддерживается не больше трёх целей.');
        $this->targets = $normalized;
    }

    /**
     * Цели из окружения: MIR_RITA_MIRROR_DIRS (через запятую, до трёх, можно `метка=каталог`),
     * иначе одна MIR_RITA_MIRROR_DIR. Пустой список означает, что зеркало не настроено.
     *
     * @return list<array{id:string,root:string}>
     */
    public static function targetsFromEnv(): array
    {
        $raw = trim((string)(getenv('MIR_RITA_MIRROR_DIRS') ?: ''));
        if ($raw === '') {
            $single = trim((string)(getenv('MIR_RITA_MIRROR_DIR') ?: ''));
            return $single === '' ? [] : [['id' => 'target-1', 'root' => $single]];
        }
        $targets = [];
        foreach (explode(',', $raw) as $index => $entry) {
            $entry = trim($entry);
            if ($entry === '') continue;
            if (str_contains($entry, '=')) {
                [$id, $root] = explode('=', $entry, 2);
                $targets[] = ['id' => trim($id), 'root' => trim($root)];
            } else {
                $targets[] = ['id' => 'target-' . ($index + 1), 'root' => $entry];
            }
        }
        return $targets;
    }

    /** @return list<string> */
    public function ids(): array
    {
        return array_map(static fn(array $t): string => $t['id'], $this->targets);
    }

    /**
     * Записать один и тот же набор объектов во все цели. Каждая цель пишет свою ревизию;
     * одинаковый hash ожидается, но не подменяется: расхождение видно в результате.
     *
     * @param array<string,mixed> $objects
     * @param array<string,mixed> $options — пределы стоимости снимка (`maxObjects`, `maxBytes`…)
     * @return array<string,mixed>
     */
    public function replicate(array $objects, ?int $now = null, ?string $sourceVersion = null, array $options = []): array
    {
        $now ??= time();
        $reports = [];
        $hashes = [];
        $written = 0;
        foreach ($this->targets as $target) {
            try {
                $result = (new RitaMirrorSetTarget($target['root']))->replicate($objects, $now, $sourceVersion, $options);
                if (($result['status'] ?? '') !== 'rejected') {
                    $hashes[] = (string)$result['hash'];
                    $written++;
                }
                $reports[] = [
                    'id' => $target['id'],
                    'status' => (string)$result['status'],
                    'reasonCode' => $result['reasonCode'] ?? null,
                    'epoch' => (string)$result['epoch'],
                    'sequence' => (string)$result['sequence'],
                    'hash' => (string)$result['hash'],
                    'objectCount' => (int)$result['objectCount'],
                    'cost' => $result['cost'] ?? null,
                    'errorCode' => null,
                ];
            } catch (Throwable $e) {
                $reports[] = [
                    'id' => $target['id'],
                    'status' => 'failed',
                    'epoch' => null,
                    'sequence' => null,
                    'hash' => null,
                    'objectCount' => 0,
                    'errorCode' => self::errorCode($e),
                ];
            }
        }
        $total = count($this->targets);
        $distinct = count(array_unique($hashes));
        $statuses = array_column($reports, 'status');
        $allWritten = $written === $total;
        if ($allWritten && $distinct === 1) {
            $status = in_array('complete', $statuses, true) ? 'complete' : 'unchanged';
        } elseif (!$allWritten) {
            $status = 'partial';
        } else {
            $status = 'divergent';
        }
        $first = $reports[0];
        return [
            'schemaVersion' => self::SCHEMA,
            'status' => $status,
            'epoch' => $first['epoch'],
            'sequence' => $first['sequence'],
            'hash' => $first['hash'],
            'objectCount' => $first['objectCount'],
            'totalTargets' => $total,
            'replicatedTargets' => $written,
            'divergentTargets' => $allWritten ? $distinct : null,
            'targets' => $reports,
            'notes' => [
                'Запись в несколько целей не делает их независимыми носителями.',
                'При расхождении hash ревизии обе версии остаются на диске.',
            ],
        ];
    }


    /**
     * Сверить все цели и свести состояние по большинству.
     *
     * Кворум — большинство всех настроенных целей: для трёх это две, для двух — обе.
     * Голосуют только доступные и исправные цели (result=match); недоступная, пропавший
     * manifest, порча payload или расхождение внутри цели голоса не дают.
     *
     * @param array{mode?:string,sampleSize?:int,seed?:string} $options
     * @return array<string,mixed>
     */
    public function verify(array $options = []): array
    {
        $verifier = new RitaMirrorSampledVerify();
        $targets = [];
        $raw = [];
        foreach ($this->targets as $target) {
            $verification = $verifier->verify($target['root'], $options);
            $raw[] = $verification;
            $targets[] = self::targetReport($target['id'], $verification);
        }
        $aggregate = $this->aggregate($targets, $options);
        if (count($targets) === 1) {
            // Одиночная цель сохраняет привычные поля сверки (mismatches, checked, mode…),
            // чтобы разбор расхождений и журнал работали без отдельной ветки.
            $out = array_merge($raw[0], $aggregate);
            $out['schemaVersion'] = $raw[0]['schemaVersion'] ?? $aggregate['schemaVersion'];
            $out['quorumSchemaVersion'] = self::SCHEMA;
            $out['mode'] = $raw[0]['mode'] ?? $aggregate['mode'];
            $out['seed'] = $raw[0]['seed'] ?? null;
            return $out;
        }
        return $aggregate;
    }

    /** @return array<string,mixed> */
    private static function targetReport(string $id, array $result): array
    {
        return [
            'id' => $id,
            'result' => (string)($result['result'] ?? 'unavailable'),
            'reasonCode' => $result['reasonCode'] ?? null,
            'nodeAvailable' => ($result['nodeAvailable'] ?? false) === true,
            'epoch' => $result['epoch'] ?? null,
            'sequence' => $result['sequence'] ?? null,
            'hash' => $result['hash'] ?? null,
            'mode' => $result['mode'] ?? null,
            'totalObjects' => (int)($result['totalObjects'] ?? 0),
            'checkedObjects' => (int)($result['checkedObjects'] ?? 0),
            'bytesRead' => (int)($result['bytesRead'] ?? 0),
            'elapsedMs' => (int)($result['elapsedMs'] ?? 0),
            'limited' => ($result['limited'] ?? false) === true,
            'limitReason' => $result['limitReason'] ?? null,
        ];
    }

    /**
     * @param list<array<string,mixed>> $targets
     * @param array<string,mixed> $options
     * @return array<string,mixed>
     */
    private function aggregate(array $targets, array $options): array
    {
        $total = count($targets);
        $available = count(array_filter($targets, static fn(array $t): bool => $t['nodeAvailable'] === true));
        $healthy = array_values(array_filter($targets, static function (array $t): bool {
            return $t['result'] === 'match' && is_string($t['hash'] ?? null) && $t['hash'] !== '';
        }));
        $healthyCount = count($healthy);

        $groups = [];
        foreach ($healthy as $target) {
            $key = (string)($target['epoch'] ?? '') . '|' . (string)($target['sequence'] ?? '') . '|' . (string)$target['hash'];
            if (!isset($groups[$key])) {
                $groups[$key] = [
                    'epoch' => $target['epoch'],
                    'sequence' => $target['sequence'],
                    'hash' => (string)$target['hash'],
                    'count' => 0,
                    'targets' => [],
                ];
            }
            $groups[$key]['count']++;
            $groups[$key]['targets'][] = $target['id'];
        }
        $groups = array_values($groups);
        usort($groups, static function (array $a, array $b): int {
            $byCount = $b['count'] <=> $a['count'];
            return $byCount !== 0 ? $byCount : strcmp($a['hash'], $b['hash']);
        });
        $top = $groups[0] ?? null;
        $required = $total > 1 ? intdiv($total, 2) + 1 : 2;

        $result = 'unavailable';
        $reason = 'all-targets-unavailable';
        $quorum = false;
        $quorumReason = 'no-available-targets';

        if ($total === 1) {
            // Одна цель — обычная сверка, но не кворум: большинства из одной копии не бывает.
            $single = $targets[0];
            $result = $single['result'];
            $reason = $single['reasonCode'];
            $quorum = false;
            $quorumReason = 'single-target';
        } elseif ($available === 0) {
            $result = 'unavailable';
            $reason = 'all-targets-unavailable';
            $quorum = false;
            $quorumReason = 'no-available-targets';
        } elseif ($healthyCount < $required) {
            $result = 'insufficient';
            $reason = 'not-enough-nodes';
            $quorum = false;
            $quorumReason = 'fewer-than-required-healthy-targets';
        } elseif ($top !== null && $top['count'] >= $required) {
            $quorum = true;
            $allAgree = $healthyCount === $total && $top['count'] === $total;
            $result = $allAgree ? 'match' : 'majority';
            $reason = $allAgree ? null : 'majority-of-available';
            $quorumReason = $allAgree ? 'all-targets-agree' : 'strict-majority';
        } else {
            $result = 'conflict';
            $reason = 'revisions-differ';
            $quorum = false;
            $quorumReason = 'no-strict-majority';
        }

        $notes = [
            'Кворум считается только по доступным и исправным целям; недоступная цель не голосует.',
            'Независимость носителей не проверена: цели могут быть на одном диске.',
            'Hash подтверждает целостность относительно manifest, а не истинность факта.',
        ];
        if ($result === 'conflict' || $result === 'majority') {
            $notes[] = 'Версии не перезаписываются и не выбираются автоматически: показаны все группы ревизий.';
        }

        $majorityTarget = null;
        if ($top !== null) {
            foreach ($targets as $target) {
                if (in_array($target['id'], $top['targets'], true)) { $majorityTarget = $target; break; }
            }
        }
        $reported = $majorityTarget ?? $targets[0];

        $base = [
            'schemaVersion' => self::SCHEMA,
            'result' => $result,
            'reasonCode' => $reason,
            'quorum' => $quorum,
            'quorumReason' => $quorumReason,
            'requiredTargets' => $required,
            'totalTargets' => $total,
            'availableTargets' => $available,
            'healthyTargets' => $healthyCount,
            'majorityHash' => $top['hash'] ?? null,
            'majorityEpoch' => $top['epoch'] ?? null,
            'majoritySequence' => $top['sequence'] ?? null,
            'majorityCount' => $top['count'] ?? 0,
            'mode' => $reported['mode'] ?? ($options['mode'] ?? 'auto'),
            'seed' => $options['seed'] ?? null,
            'totalObjects' => (int)($reported['totalObjects'] ?? 0),
            'checkedObjects' => (int)($reported['checkedObjects'] ?? 0),
            'bytesRead' => array_sum(array_map(static fn(array $t): int => (int)($t['bytesRead'] ?? 0), $targets)),
            'elapsedMs' => array_sum(array_map(static fn(array $t): int => (int)($t['elapsedMs'] ?? 0), $targets)),
            'limited' => in_array(true, array_map(static fn(array $t): bool => ($t['limited'] ?? false) === true, $targets), true),
            'limitReason' => $reported['limitReason'] ?? null,
            'revisionGroups' => $groups,
            'targets' => $targets,
            'notes' => $notes,
        ];
        return $base;
    }

    private static function errorCode(Throwable $e): string
    {
        // Только класс ошибки: сообщение может содержать путь или данные цели.
        $class = get_class($e);
        $short = ($pos = strrpos($class, '\\')) === false ? $class : substr($class, $pos + 1);
        $text = preg_replace('/[^A-Za-z0-9_.:-]+/', '_', $short) ?? 'ERROR';
        return substr(trim($text, '_'), 0, 64);
    }
}
