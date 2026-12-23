<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaMirrorJournal.php';
require_once __DIR__ . '/RitaMirrorPointRestore.php';

/**
 * Политика хранения ревизий зеркала памяти Риты и ротация старых копий.
 *
 * Политика задаёт два предела — число хранимых ревизий и срок хранения; ревизия
 * удаляется только когда превышены оба действующих предела. Ревизия всегда
 * сохраняется, если она:
 *   - текущая (`current.json`);
 *   - самая новая;
 *   - последняя проверенная (самая новая ревизия, прошедшая полную сверку);
 *   - не прошла сверку или конфликтует с журналом (обе версии не уничтожаются);
 *   - нужна, чтобы осталось не меньше `minGood` исправных ревизий.
 * Поэтому единственная исправная копия не удаляется, даже если она вышла за пределы
 * хранения: отчёт честно показывает `refused` и причину.
 *
 * Ротация удаляет каталог `revisions/<эпоха>/<номер>` с проверкой сегментов пути.
 * Журнал не переписывается: удалённая ревизия остаётся в нём как недоступная запись,
 * что честно показывает историю. Это ротация файловых копий одной цели, а не
 * резервное копирование на независимый носитель; hash подтверждает целостность
 * относительно manifest, но не истинность фактов.
 *
 *   $retention = new RitaMirrorRetention($root);
 *   $plan      = $retention->run(['maxCount' => 5, 'maxAgeSeconds' => 0, 'dryRun' => true]);
 *   $report    = $retention->run(['maxCount' => 5, 'maxAgeSeconds' => 0]);
 */
final class RitaMirrorRetention
{
    public const SCHEMA = 'rita-mirror-retention/1';
    public const DEFAULT_MAX_COUNT = 10;
    public const DEFAULT_MAX_AGE_SECONDS = 30 * 86400;
    public const DEFAULT_MIN_GOOD = 1;

    public function __construct(private string $root)
    {
        if (trim($root) === '') throw new InvalidArgumentException('Не указан каталог цели.');
    }

    public function root(): string { return $this->root; }

    /**
     * Политика из окружения. Возвращает null, если хранение не включено — тогда
     * рабочий процесс не трогает старые ревизии автоматически.
     *
     *   MIR_RITA_MIRROR_RETAIN=1
     *   MIR_RITA_MIRROR_RETAIN_COUNT=10
     *   MIR_RITA_MIRROR_RETAIN_DAYS=30
     *   MIR_RITA_MIRROR_RETAIN_MIN_GOOD=1
     *
     * @return array{maxCount:int,maxAgeSeconds:int,minGood:int}|null
     */
    public static function policyFromEnv(): ?array
    {
        $flag = strtolower(trim((string)(getenv('MIR_RITA_MIRROR_RETAIN') ?: '')));
        $count = getenv('MIR_RITA_MIRROR_RETAIN_COUNT');
        $days = getenv('MIR_RITA_MIRROR_RETAIN_DAYS');
        $min = getenv('MIR_RITA_MIRROR_RETAIN_MIN_GOOD');
        $enabled = in_array($flag, ['1', 'true', 'yes', 'on'], true)
            || $count !== false
            || $days !== false;
        if (!$enabled) return null;
        return [
            'maxCount' => $count === false || trim((string)$count) === '' ? self::DEFAULT_MAX_COUNT : max(0, (int)$count),
            'maxAgeSeconds' => $days === false || trim((string)$days) === ''
                ? self::DEFAULT_MAX_AGE_SECONDS
                : max(0, (int)round((float)$days * 86400)),
            'minGood' => $min === false || trim((string)$min) === '' ? self::DEFAULT_MIN_GOOD : max(0, (int)$min),
        ];
    }

    /**
     * Применить политику хранения. Опции:
     *   maxCount       — сколько новейших ревизий хранить (0 — предел отключён);
     *   maxAgeSeconds  — сколько секунд хранить ревизию (0 — предел отключён);
     *   minGood        — сколько исправных ревизий оставить минимум;
     *   now            — текущее время (unix), по умолчанию time();
     *   dryRun         — только показать, что было бы удалено.
     *
     * @param array{maxCount?:int|string,maxAgeSeconds?:int|string,minGood?:int|string,now?:int|string,dryRun?:bool} $options
     * @return array<string,mixed>
     */
    public function run(array $options = []): array
    {
        $policy = $this->policy($options);
        $timeline = (new RitaMirrorJournal($this->root))->timeline();
        $report = [
            'schemaVersion' => self::SCHEMA,
            'status' => 'nothing-to-delete',
            'ok' => true,
            'reasonCode' => null,
            'policy' => $policy,
            'current' => $this->current(),
            'lastVerified' => null,
            'counts' => ['revisions' => 0, 'verified' => 0, 'eligible' => 0, 'delete' => 0, 'deleted' => 0, 'protected' => 0],
            'revisions' => [],
            'delete' => [],
            'deleted' => [],
            'protected' => [],
            'errors' => [],
            'notes' => [
                'Удаляется только ревизия, вышедшая за оба действующих предела хранения.',
                'Текущая, самая новая и последняя проверенная копия защищены от удаления.',
                'Испорченные и конфликтующие ревизии сохраняются: «правда» автоматически не выбирается.',
                'Это ротация копий одной цели, а не резервная копия на независимом носителе.',
            ],
        ];

        $entries = $timeline['entries'];
        if ($entries === []) {
            $report['status'] = 'unavailable';
            $report['ok'] = false;
            $report['reasonCode'] = 'no-revisions';
            return $report;
        }

        $restore = new RitaMirrorPointRestore($this->root);
        $ordered = array_reverse($entries);
        $revisions = [];
        $current = $this->current();
        $currentKey = $current === null ? null : $current['epoch'] . '/' . $current['sequence'];

        foreach ($ordered as $index => $entry) {
            $epoch = (string)($entry['epoch'] ?? '');
            $sequence = (string)($entry['sequence'] ?? '');
            $verification = $restore->verifyRevision($entry);
            if (($entry['conflict'] ?? false) === true) {
                $verification = ['result' => 'mismatch', 'reasonCode' => 'journal-conflict'] + $verification;
            }
            $timestamp = is_int($entry['timestamp'] ?? null) ? (int)$entry['timestamp'] : null;
            $revisions[] = [
                'epoch' => $epoch,
                'sequence' => $sequence,
                'timestamp' => $timestamp,
                'ageSeconds' => $timestamp === null ? null : max(0, $policy['now'] - $timestamp),
                'hash' => is_string($verification['hash'] ?? null) ? (string)$verification['hash'] : null,
                'verified' => ($verification['result'] ?? null) === 'match',
                'reasonCode' => $verification['reasonCode'] ?? null,
                'conflict' => ($entry['conflict'] ?? false) === true,
                'eligible' => $this->eligible($index, $timestamp, $policy),
                'protected' => false,
                'protectedReason' => null,
            ];
        }
        $report['counts']['revisions'] = count($revisions);

        $goodTotal = 0;
        $lastVerifiedIndex = null;
        foreach ($revisions as $index => $revision) {
            if (!$revision['verified']) continue;
            $goodTotal++;
            if ($lastVerifiedIndex === null) $lastVerifiedIndex = $index;
        }
        $report['counts']['verified'] = $goodTotal;
        if ($lastVerifiedIndex !== null) {
            $report['lastVerified'] = [
                'epoch' => $revisions[$lastVerifiedIndex]['epoch'],
                'sequence' => $revisions[$lastVerifiedIndex]['sequence'],
                'hash' => $revisions[$lastVerifiedIndex]['hash'],
            ];
        }

        // Что вообще вышло за пределы хранения; удалять можно только исправное.
        $eligible = [];
        foreach ($revisions as $index => $revision) {
            if (!$revision['eligible']) continue;
            $eligible[] = $index;
            $revisions[$index]['protected'] = true;
            $revisions[$index]['protectedReason'] = match (true) {
                $revision['conflict'] => 'conflict',
                !$revision['verified'] => 'unverified',
                $index === 0 => 'newest',
                $currentKey !== null && $currentKey === $revision['epoch'] . '/' . $revision['sequence'] => 'current',
                default => 'pending',
            };
        }
        $report['counts']['eligible'] = count($eligible);

        $candidates = array_values(array_filter(
            $eligible,
            static fn(int $index): bool => $revisions[$index]['protectedReason'] === 'pending',
        ));
        $report['counts']['delete'] = count($candidates);

        // Не оставить меньше minGood исправных ревизий: защищаем старейшие кандидаты.
        $remaining = $goodTotal - count($candidates);
        for ($i = count($candidates) - 1; $i >= 0 && $remaining < $policy['minGood']; $i--) {
            $index = $candidates[$i];
            $revisions[$index]['protectedReason'] = $policy['minGood'] <= 1 ? 'only-good' : 'min-good';
            unset($candidates[$i]);
            $remaining++;
        }
        $candidates = array_values($candidates);

        // Последняя проверенная копия защищена всегда, даже если она вышла за пределы.
        if ($lastVerifiedIndex !== null) {
            foreach ($candidates as $i => $index) {
                if ($index !== $lastVerifiedIndex) continue;
                $revisions[$index]['protectedReason'] = 'last-verified';
                unset($candidates[$i]);
            }
            $candidates = array_values($candidates);
        }

        // Если кандидат перестал быть исправным между сверкой и удалением — не трогаем.
        $candidates = array_values(array_filter($candidates, function (int $index) use (&$revisions, $restore): bool {
            $entry = [
                'epoch' => $revisions[$index]['epoch'],
                'sequence' => $revisions[$index]['sequence'],
                'hash' => $revisions[$index]['hash'],
                'objectCount' => 0,
                'source' => 'manifest',
                'conflict' => false,
            ];
            if ($revisions[$index]['verified'] && $restore->verifyRevision($entry)['result'] === 'match') return true;
            $revisions[$index]['protectedReason'] = 'changed';
            return false;
        }));

        $report['counts']['delete'] = count($candidates);
        $report['protected'] = $this->protectedRows($revisions, $eligible);
        $report['counts']['protected'] = count($report['protected']);

        // Список к удалению — от новой к старой; удаляем от старой к новой.
        foreach ($candidates as $index) {
            $report['delete'][] = [
                'epoch' => $revisions[$index]['epoch'],
                'sequence' => $revisions[$index]['sequence'],
                'timestamp' => $revisions[$index]['timestamp'],
                'hash' => $revisions[$index]['hash'],
            ];
        }

        if ($policy['dryRun']) {
            if ($report['delete'] !== []) {
                $report['status'] = 'planned';
                $report['reasonCode'] = 'dry-run';
            } elseif ($report['protected'] !== []) {
                $report['status'] = 'refused';
                $report['reasonCode'] = 'all-eligible-protected';
            }
            $report['revisions'] = $revisions;
            return $report;
        }

        foreach (array_reverse($candidates) as $index) {
            $revision = $revisions[$index];
            $path = rtrim($this->root, '/') . '/revisions/' . $revision['epoch'] . '/' . $revision['sequence'];
            if (!is_dir($path)) {
                $report['errors'][] = ['epoch' => $revision['epoch'], 'sequence' => $revision['sequence'], 'reasonCode' => 'revision-missing'];
                continue;
            }
            if (!$this->remove($path) || is_dir($path)) {
                $report['errors'][] = ['epoch' => $revision['epoch'], 'sequence' => $revision['sequence'], 'reasonCode' => 'delete-failed'];
                continue;
            }
            $report['deleted'][] = [
                'epoch' => $revision['epoch'],
                'sequence' => $revision['sequence'],
                'timestamp' => $revision['timestamp'],
                'hash' => $revision['hash'],
            ];
        }
        usort($report['deleted'], static fn(array $a, array $b): int => (int)$a['sequence'] <=> (int)$b['sequence']);
        $report['counts']['deleted'] = count($report['deleted']);
        $report['counts']['protected'] = count($report['protected']);
        $report['revisions'] = $revisions;

        if ($report['errors'] !== []) {
            $report['status'] = 'failed';
            $report['ok'] = false;
            $report['reasonCode'] = (string)$report['errors'][0]['reasonCode'];
        } elseif ($report['deleted'] !== []) {
            $report['status'] = 'rotated';
        } elseif ($report['protected'] !== []) {
            $report['status'] = 'refused';
            $report['reasonCode'] = 'all-eligible-protected';
        } else {
            $report['status'] = 'nothing-to-delete';
        }
        return $report;
    }

    /**
     * Ревизия выходит за пределы, только если превышены ОБА действующих предела.
     * Предел 0 считается отключённым: тогда ограничивает только другой.
     *
     * @param array{maxCount:int,maxAgeSeconds:int,minGood:int,now:int,dryRun:bool} $policy
     */
    private function eligible(int $index, ?int $timestamp, array $policy): bool
    {
        $countActive = $policy['maxCount'] > 0;
        $ageActive = $policy['maxAgeSeconds'] > 0;
        if (!$countActive && !$ageActive) return false;
        $withinCount = $countActive && $index < $policy['maxCount'];
        $withinAge = $ageActive && $timestamp !== null && max(0, $policy['now'] - $timestamp) <= $policy['maxAgeSeconds'];
        return !$withinCount && !$withinAge;
    }

    /**
     * @param array{maxCount?:int|string,maxAgeSeconds?:int|string,minGood?:int|string,now?:int|string,dryRun?:bool} $options
     * @return array{maxCount:int,maxAgeSeconds:int,minGood:int,now:int,dryRun:bool}
     */
    private function policy(array $options): array
    {
        $now = array_key_exists('now', $options) ? (int)$options['now'] : time();
        return [
            'maxCount' => max(0, (int)($options['maxCount'] ?? self::DEFAULT_MAX_COUNT)),
            'maxAgeSeconds' => max(0, (int)($options['maxAgeSeconds'] ?? self::DEFAULT_MAX_AGE_SECONDS)),
            'minGood' => max(0, (int)($options['minGood'] ?? self::DEFAULT_MIN_GOOD)),
            'now' => max(0, $now),
            'dryRun' => ($options['dryRun'] ?? false) === true,
        ];
    }

    /** @return array{epoch:string,sequence:string}|null */
    private function current(): ?array
    {
        $bytes = @file_get_contents(rtrim($this->root, '/') . '/current.json');
        if ($bytes === false) return null;
        $row = json_decode($bytes, true);
        if (!is_array($row)) return null;
        $epoch = (string)($row['epoch'] ?? '');
        $sequence = (string)($row['sequence'] ?? '');
        if (preg_match('/^[A-Za-z0-9._-]{1,128}$/', $epoch) !== 1 || $epoch === '.' || $epoch === '..'
            || preg_match('/^(0|[1-9][0-9]{0,19})$/', $sequence) !== 1) {
            return null;
        }
        return ['epoch' => $epoch, 'sequence' => $sequence];
    }

    /**
     * @param list<array<string,mixed>> $revisions
     * @param list<int> $eligible
     * @return list<array{epoch:string,sequence:string,reasonCode:string}>
     */
    private function protectedRows(array $revisions, array $eligible): array
    {
        $rows = [];
        foreach ($eligible as $index) {
            $revision = $revisions[$index];
            if (!$revision['protected'] || $revision['protectedReason'] === null || $revision['protectedReason'] === 'pending') continue;
            $rows[] = [
                'epoch' => $revision['epoch'],
                'sequence' => $revision['sequence'],
                'reasonCode' => $revision['protectedReason'],
            ];
        }
        return $rows;
    }

    private function remove(string $path): bool
    {
        if (!is_dir($path) || is_link($path)) return !file_exists($path);
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST) as $entry) {
            if ($entry->isDir() && !$entry->isLink()) @rmdir($entry->getPathname()); else @unlink($entry->getPathname());
        }
        return @rmdir($path);
    }
}
