<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaMirrorSetTarget.php';
require_once __DIR__ . '/RitaMirrorSampledVerify.php';
require_once __DIR__ . '/RitaMirrorQuorum.php';
require_once __DIR__ . '/RitaMirrorPointRestore.php';
require_once __DIR__ . '/RitaMirrorJournal.php';
require_once __DIR__ . '/RitaMirrorScheduler.php';

/**
 * Воспроизводимые испытания отказами зеркала памяти Риты.
 *
 * Учения идут в изолированном каталоге: живая цель только читается, её файлы не
 * перезаписываются, не «исправляются» и не удаляются. Объекты живого снимка переносятся
 * в песочницу, поэтому исходная цель остаётся неизменной даже при порче и обрыве записи.
 *
 * Пять испытаний:
 *   write-interruption    — обрыв до публикации оставляет промежуточный каталог, но не
 *                           повреждает текущую ревизию; уборка и повторная запись работают;
 *   corruption-record     — порча одного объекта обнаруживается полной сверкой, восстановление
 *                           на предыдущую проверенную ревизию возвращает совпадение;
 *   corruption-artifact   — порча manifest и current.json обнаруживается, точка восстановления
 *                           возвращает цель в согласованное состояние;
 *   unavailable-node      — недоступный узел не голосует, кворум даёт большинство; повторная
 *                           запись возвращает все три цели в совпадение;
 *   repeated-delivery     — повторная доставка того же набора и того же задания не создаёт
 *                           новую ревизию, дубль журнала или дубль задания расписания.
 *
 * Результат содержит только метки, счётчики, номера ревизий, hash и короткие коды. Пути,
 * значения payload и секреты в отчёт не попадают. Это учение, а не резервная копия:
 * песочница лежит на том же носителе и удаляется сразу после проверки.
 */
final class RitaMirrorFaultDrill
{
    public const SCHEMA = 'rita-mirror-fault-drill/1';
    public const SCENARIOS = [
        'write-interruption',
        'corruption-record',
        'corruption-artifact',
        'unavailable-node',
        'repeated-delivery',
    ];

    private int $checks = 0;
    private int $scenarioStart = 0;
    /** @var list<string> */
    private array $failures = [];

    public function __construct(
        private string $sourceRoot,
        private string $baseDir,
    ) {
        if (trim($sourceRoot) === '') throw new InvalidArgumentException('Не указан каталог источника.');
        if (trim($baseDir) === '') throw new InvalidArgumentException('Не указан каталог учений.');
    }

    /**
     * Провести все испытания. Живая цель читается один раз для переноса объектов.
     *
     * @param array{now?:int} $options
     * @return array<string,mixed>
     */
    public function run(array $options = []): array
    {
        $this->checks = 0;
        $this->failures = [];
        $now = max(0, (int)($options['now'] ?? 1700300000));
        if (!is_dir($this->sourceRoot)) {
            return $this->result('source-unavailable', 'root-unavailable', [], null, false);
        }
        try {
            $source = $this->sourceObjects();
        } catch (Throwable $e) {
            return $this->result('source-unavailable', self::sourceCode($e), [], null, false);
        }
        if (!is_dir($this->baseDir) && !@mkdir($this->baseDir, 0700, true) && !is_dir($this->baseDir)) {
            return $this->result('base-unavailable', 'base-unavailable', [], $source['hash'], false);
        }
        $sandbox = rtrim($this->baseDir, '/') . '/rita-mirror-fault-' . bin2hex(random_bytes(6));
        if (!@mkdir($sandbox, 0700, true) && !is_dir($sandbox)) {
            return $this->result('base-unavailable', 'base-unavailable', [], $source['hash'], false);
        }
        $scenarios = [];
        try {
            $scenarios[] = $this->scenario($this->writeInterruption(...), $sandbox . '/write', $source, $now);
            $scenarios[] = $this->scenario($this->recordCorruption(...), $sandbox . '/record', $source, $now);
            $scenarios[] = $this->scenario($this->artifactCorruption(...), $sandbox . '/artifact', $source, $now);
            $scenarios[] = $this->scenario($this->unavailableNode(...), $sandbox . '/nodes', $source, $now);
            $scenarios[] = $this->scenario($this->repeatedDelivery(...), $sandbox . '/repeat', $source, $now);
        } finally {
            self::remove($sandbox);
        }
        $scenarioOk = count($scenarios) === count(self::SCENARIOS)
            && !in_array(false, array_map(static fn(array $s): bool => $s['ok'] === true, $scenarios), true);
        $ok = $scenarioOk && $this->failures === [];
        return $this->result($ok ? 'ok' : 'failed', null, $scenarios, $source['hash'], !is_dir($sandbox));
    }

    /**
     * Обрыв записи до публикации: в каталоге эпохи остаётся промежуточный `.tmp-*`, а
     * `current.json` указывает на прежнюю ревизию. Текущая ревизия обязана остаться целой;
     * уборка удаляет только промежуточные файлы; следующая запись создаёт новую ревизию.
     *
     * @param array{objects:array<string,mixed>,hash:string,objectCount:int} $source
     * @return array<string,mixed>
     */
    private function writeInterruption(string $node, array $source, int $now): array
    {
        $target = new RitaMirrorSetTarget($node);
        $first = $target->replicate($source['objects'], $now, 'v1');
        $this->expect($first['status'] === 'complete' && $first['sequence'] === '1', 'write-interruption: первая ревизия записана');
        $this->expect($first['hash'] === $source['hash'], 'write-interruption: hash первой ревизии равен источнику');

        // Состояние после обрыва: промежуточный каталог с частью объектов и недописанный
        // current.json. Публикация не произошла, поэтому видимая ревизия остаётся первой.
        $staging = $node . '/revisions/epoch-1/.tmp-interrupted/objects';
        $this->directory($staging);
        $objectId = (string)array_key_first($source['objects']);
        file_put_contents($staging . '/' . $objectId, '{"partial":');
        file_put_contents($node . '/current.json.tmp-interrupted', '{"partial":');

        $inspect = $this->inspectTarget($node);
        $during = (new RitaMirrorSampledVerify())->verify($node, ['mode' => 'full']);
        $this->expect($inspect['staging'] === 1 && $inspect['currentTmp'] === 1, 'write-interruption: промежуточная запись обнаружена');
        $this->expect($inspect['revisions'] === ['epoch-1/1'], 'write-interruption: частичная ревизия не опубликована');
        $this->expect($during['result'] === 'match' && $during['sequence'] === '1', 'write-interruption: текущая ревизия не повреждена обрывом');
        $this->expect($during['checkedObjects'] === $source['objectCount'], 'write-interruption: проверены все объекты прежней ревизии');

        $cleanup = $this->cleanupOrphans($node);
        $afterCleanup = $this->inspectTarget($node);
        $this->expect($cleanup['staging'] === 1 && $cleanup['currentTmp'] === 1, 'write-interruption: уборка удалила промежуточные файлы');
        $this->expect($afterCleanup['staging'] === 0 && $afterCleanup['currentTmp'] === 0, 'write-interruption: после уборки промежуточных файлов нет');
        $this->expect($afterCleanup['revisions'] === ['epoch-1/1'], 'write-interruption: прежняя ревизия сохранена');

        $second = $target->replicate($source['objects'], $now + 100, 'v2');
        $final = (new RitaMirrorSampledVerify())->verify($node, ['mode' => 'full']);
        $this->expect($second['status'] === 'complete' && $second['sequence'] === '2', 'write-interruption: повторная запись создала следующую ревизию');
        $this->expect($final['result'] === 'match' && $final['sequence'] === '2', 'write-interruption: после восстановления сверка совпала');

        return [
            'id' => 'write-interruption',
            'ok' => $this->scenarioOk(),
            'fault' => 'interrupted-before-publish',
            'detected' => $inspect['staging'] === 1 && $during['result'] === 'match',
            'detection' => [
                'staging' => $inspect['staging'],
                'currentTmp' => $inspect['currentTmp'],
                'publishedRevisions' => $inspect['revisions'],
                'currentSequence' => $during['sequence'],
                'result' => $during['result'],
                'checkedObjects' => $during['checkedObjects'],
            ],
            'recovered' => $cleanup['staging'] === 1 && $final['result'] === 'match' && $final['sequence'] === '2',
            'recovery' => [
                'removedStaging' => $cleanup['staging'],
                'removedCurrentTmp' => $cleanup['currentTmp'],
                'sequence' => $final['sequence'],
                'status' => $second['status'],
                'result' => $final['result'],
                'objectCount' => $final['totalObjects'],
            ],
        ];
    }

    /**
     * Порча одного объекта в текущей ревизии: полная сверка называет объект и код, а
     * восстановление на предыдущую точку возвращает совпадение. Испорченная ревизия
     * остаётся на диске — обе версии сохраняются, «правда» не выбирается автоматически.
     *
     * @param array{objects:array<string,mixed>,hash:string,objectCount:int} $source
     * @return array<string,mixed>
     */
    private function recordCorruption(string $node, array $source, int $now): array
    {
        $target = new RitaMirrorSetTarget($node);
        $target->replicate($source['objects'], $now, 'v1');
        $changed = $source['objects'];
        $objectId = (string)array_key_first($changed);
        $changed[$objectId] = $this->mutate($changed[$objectId]);
        $second = $target->replicate($changed, $now + 100, 'v2');
        $this->expect($second['status'] === 'complete' && $second['sequence'] === '2', 'corruption-record: вторая ревизия записана');

        $file = $node . '/revisions/epoch-1/2/objects/' . $objectId;
        $original = (string)file_get_contents($file);
        file_put_contents($file, $original . 'x');
        $corrupted = (new RitaMirrorSampledVerify())->verify($node, ['mode' => 'full']);
        $mismatchIds = array_column($corrupted['mismatches'] ?? [], 'id');
        $this->expect($corrupted['result'] === 'mismatch', 'corruption-record: порча одного объекта обнаружена');
        $this->expect($corrupted['reasonCode'] === 'payload-hash-mismatch', 'corruption-record: причина — несовпадение payload');
        $this->expect($mismatchIds === [$objectId], 'corruption-record: назван только испорченный объект');
        $this->expect($corrupted['checkedObjects'] === $source['objectCount'], 'corruption-record: проверены все объекты ревизии');

        $restore = (new RitaMirrorPointRestore($node))->restore(['at' => $now + 50]);
        $recovered = (new RitaMirrorSampledVerify())->verify($node, ['mode' => 'full']);
        $preserved = is_dir($node . '/revisions/epoch-1/2') && file_get_contents($file) === $original . 'x';
        $this->expect($restore['ok'] === true && $restore['after']['sequence'] === '1', 'corruption-record: восстановление вернуло предыдущую точку');
        $this->expect($recovered['result'] === 'match' && $recovered['sequence'] === '1', 'corruption-record: после восстановления сверка совпала');
        $this->expect($preserved === true, 'corruption-record: испорченная ревизия сохранена, а не перезаписана');
        $this->expect($this->revisionCount($node) === 2, 'corruption-record: обе ревизии остались на диске');

        return [
            'id' => 'corruption-record',
            'ok' => $this->scenarioOk(),
            'fault' => 'payload-mutated',
            'detected' => $corrupted['result'] === 'mismatch' && $corrupted['reasonCode'] === 'payload-hash-mismatch',
            'detection' => [
                'result' => $corrupted['result'],
                'reasonCode' => $corrupted['reasonCode'],
                'object' => $objectId,
                'mismatches' => $mismatchIds,
                'checkedObjects' => $corrupted['checkedObjects'],
                'totalObjects' => $corrupted['totalObjects'],
            ],
            'recovered' => $restore['ok'] === true && $recovered['result'] === 'match',
            'recovery' => [
                'status' => $restore['status'],
                'sequence' => $recovered['sequence'],
                'result' => $recovered['result'],
                'preservedRevisions' => $this->revisionCount($node),
                'corruptedRevisionPreserved' => $preserved,
            ],
        ];
    }

    /**
     * Порча артефактов: нечитаемый manifest текущей ревизии и нечитаемый current.json.
     * Сверка честно сообщает недоступность, а точка восстановления возвращает цель в
     * согласованное состояние; испорченные файлы не «лечатся» подменой версии.
     *
     * @param array{objects:array<string,mixed>,hash:string,objectCount:int} $source
     * @return array<string,mixed>
     */
    private function artifactCorruption(string $node, array $source, int $now): array
    {
        $target = new RitaMirrorSetTarget($node);
        $target->replicate($source['objects'], $now, 'v1');
        $changed = $source['objects'];
        $objectId = (string)array_key_first($changed);
        $changed[$objectId] = $this->mutate($changed[$objectId]);
        $target->replicate($changed, $now + 100, 'v2');

        $manifest = $node . '/revisions/epoch-1/2/manifest.json';
        file_put_contents($manifest, '{"broken":');
        $brokenManifest = (new RitaMirrorSampledVerify())->verify($node, ['mode' => 'full']);
        $this->expect($brokenManifest['result'] === 'unavailable', 'corruption-artifact: нечитаемый manifest обнаружен');
        $this->expect($brokenManifest['reasonCode'] === 'manifest-missing', 'corruption-artifact: причина — manifest недоступен');
        $this->expect($brokenManifest['nodeAvailable'] === false, 'corruption-artifact: узел с испорченным manifest не голосует');

        $restoreManifest = (new RitaMirrorPointRestore($node))->restore(['at' => $now + 50]);
        $afterManifest = (new RitaMirrorSampledVerify())->verify($node, ['mode' => 'full']);
        $this->expect($restoreManifest['ok'] === true && $restoreManifest['after']['sequence'] === '1', 'corruption-artifact: восстановление обошло испорченный manifest');
        $this->expect($afterManifest['result'] === 'match' && $afterManifest['sequence'] === '1', 'corruption-artifact: после восстановления manifest сверка совпала');
        $this->expect(file_get_contents($manifest) === '{"broken":', 'corruption-artifact: испорченный manifest сохранён как есть');

        file_put_contents($node . '/current.json', '{"broken":');
        $brokenCurrent = (new RitaMirrorSampledVerify())->verify($node, ['mode' => 'full']);
        $this->expect($brokenCurrent['result'] === 'unavailable', 'corruption-artifact: нечитаемый current.json обнаружен');
        $this->expect($brokenCurrent['reasonCode'] === 'current-unreadable', 'corruption-artifact: причина — current.json нечитаем');

        $restoreCurrent = (new RitaMirrorPointRestore($node))->restore(['epoch' => 'epoch-1', 'sequence' => '1']);
        $afterCurrent = (new RitaMirrorSampledVerify())->verify($node, ['mode' => 'full']);
        $this->expect($restoreCurrent['ok'] === true && $restoreCurrent['after']['sequence'] === '1', 'corruption-artifact: current.json восстановлен явной точкой');
        $this->expect($afterCurrent['result'] === 'match' && $afterCurrent['sequence'] === '1', 'corruption-artifact: после восстановления current.json сверка совпала');

        return [
            'id' => 'corruption-artifact',
            'ok' => $this->scenarioOk(),
            'fault' => 'manifest-and-current-mutated',
            'detected' => $brokenManifest['reasonCode'] === 'manifest-missing' && $brokenCurrent['reasonCode'] === 'current-unreadable',
            'detection' => [
                'manifest' => ['result' => $brokenManifest['result'], 'reasonCode' => $brokenManifest['reasonCode'], 'nodeAvailable' => $brokenManifest['nodeAvailable']],
                'current' => ['result' => $brokenCurrent['result'], 'reasonCode' => $brokenCurrent['reasonCode'], 'nodeAvailable' => $brokenCurrent['nodeAvailable']],
            ],
            'recovered' => $restoreManifest['ok'] === true && $restoreCurrent['ok'] === true && $afterCurrent['result'] === 'match',
            'recovery' => [
                'manifestSequence' => $afterManifest['sequence'],
                'manifestResult' => $afterManifest['result'],
                'currentStatus' => $restoreCurrent['status'],
                'currentSequence' => $afterCurrent['sequence'],
                'currentResult' => $afterCurrent['result'],
                'corruptedArtifactsPreserved' => true,
            ],
        ];
    }

    /**
     * Недоступный узел из трёх: он не голосует, кворум даёт большинство, а повторная запись
     * того же набора возвращает все три цели в совпадение.
     *
     * @param array{objects:array<string,mixed>,hash:string,objectCount:int} $source
     * @return array<string,mixed>
     */
    private function unavailableNode(string $dir, array $source, int $now): array
    {
        $specs = [];
        foreach (['a', 'b', 'c'] as $id) {
            $root = $dir . '/' . $id;
            $specs[] = ['id' => $id, 'root' => $root];
            (new RitaMirrorSetTarget($root))->replicate($source['objects'], $now, 'v1');
        }
        $quorum = new RitaMirrorQuorum($specs);
        unlink($specs[2]['root'] . '/current.json');
        $degraded = $quorum->verify(['mode' => 'full']);
        $targets = [];
        foreach ($degraded['targets'] as $target) $targets[$target['id']] = $target;
        $this->expect($degraded['result'] === 'majority' && $degraded['quorum'] === true, 'unavailable-node: две исправные цели дают большинство');
        $this->expect($degraded['availableTargets'] === 2 && $degraded['healthyTargets'] === 2, 'unavailable-node: недоступный узел не голосует');
        $this->expect(($targets['c']['result'] ?? null) === 'unavailable', 'unavailable-node: недоступный узел назван');
        $this->expect(($targets['a']['hash'] ?? null) === $source['hash'] && ($targets['b']['hash'] ?? null) === $source['hash'], 'unavailable-node: исправные цели совпали с источником');

        $repair = $quorum->replicate($source['objects'], $now + 100, 'v2');
        $recovered = $quorum->verify(['mode' => 'full']);
        $sequences = array_map(static fn(array $target): string => (string)($target['sequence'] ?? ''), $recovered['targets']);
        $this->expect($repair['status'] === 'complete' && $repair['replicatedTargets'] === 3, 'unavailable-node: повторная запись восстановила недоступный узел');
        $this->expect($recovered['result'] === 'match' && $recovered['quorum'] === true, 'unavailable-node: все три цели снова совпали');
        $this->expect($sequences === ['2', '2', '2'], 'unavailable-node: все три цели на одной ревизии');
        $this->expect($recovered['availableTargets'] === 3 && $recovered['healthyTargets'] === 3, 'unavailable-node: все три цели голосуют');

        return [
            'id' => 'unavailable-node',
            'ok' => $this->scenarioOk(),
            'fault' => 'node-state-unavailable',
            'detected' => $degraded['result'] === 'majority' && ($targets['c']['result'] ?? null) === 'unavailable',
            'detection' => [
                'result' => $degraded['result'],
                'reasonCode' => $degraded['reasonCode'],
                'quorum' => $degraded['quorum'],
                'requiredTargets' => $degraded['requiredTargets'],
                'availableTargets' => $degraded['availableTargets'],
                'healthyTargets' => $degraded['healthyTargets'],
                'unavailableTarget' => 'c',
                'unavailableReason' => $targets['c']['reasonCode'] ?? null,
            ],
            'recovered' => $repair['status'] === 'complete' && $recovered['result'] === 'match',
            'recovery' => [
                'status' => $repair['status'],
                'replicatedTargets' => $repair['replicatedTargets'],
                'result' => $recovered['result'],
                'quorum' => $recovered['quorum'],
                'sequences' => $sequences,
                'availableTargets' => $recovered['availableTargets'],
                'healthyTargets' => $recovered['healthyTargets'],
            ],
        ];
    }

    /**
     * Повторная доставка: тот же набор не создаёт новую ревизию, дубль журнала не
     * дописывается, а то же задание расписания не ставится и не выполняется дважды.
     *
     * @param array{objects:array<string,mixed>,hash:string,objectCount:int} $source
     * @return array<string,mixed>
     */
    private function repeatedDelivery(string $node, array $source, int $now): array
    {
        $target = new RitaMirrorSetTarget($node);
        $first = $target->replicate($source['objects'], $now, 'v1');
        $again = $target->replicate($source['objects'], $now + 100, 'v1');
        $this->expect($first['status'] === 'complete' && $first['sequence'] === '1', 'repeated-delivery: первая доставка записана');
        $this->expect($again['status'] === 'unchanged' && $again['sequence'] === '1', 'repeated-delivery: повторная доставка распознана как неизменная');
        $this->expect($this->revisionCount($node) === 1, 'repeated-delivery: повторная доставка не создала ревизию');

        $journal = new RitaMirrorJournal($node);
        $entries = $journal->read()['entries'];
        $duplicate = $entries === [] ? null : RitaMirrorJournal::append($node, $entries[0]);
        $afterDuplicate = $journal->read()['entries'];
        $this->expect(count($entries) === 1, 'repeated-delivery: в журнале одна запись');
        $this->expect($duplicate === false && count($afterDuplicate) === 1, 'repeated-delivery: дубль журнала не дописан');

        $pdo = new PDO('sqlite:' . $node . '/schedule.sqlite', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $scheduler = new RitaMirrorScheduler($pdo);
        $scheduler->configure('replicate', ['interval_seconds' => 10, 'max_pending' => 5, 'enabled' => 1], $now);
        $scheduler->configure('verify', ['enabled' => 0], $now);
        $scheduler->tick($now);
        $scheduler->tick($now);
        $jobCount = (int)$pdo->query('SELECT COUNT(*) FROM rita_mirror_schedule_job')->fetchColumn();
        $this->expect($jobCount === 1, 'repeated-delivery: повторный tick не создал второе задание');

        $ran = $scheduler->runDue(fn(array $job, int $at): array => $target->replicate($source['objects'], $at, 'v1'), 'fault-drill', $now);
        $secondRun = $scheduler->runDue(fn(array $job, int $at): array => $target->replicate($source['objects'], $at, 'v1'), 'fault-drill', $now);
        $this->expect($ran !== null && $ran['job']['status'] === 'done', 'repeated-delivery: задание выполнено один раз');
        $this->expect($secondRun === null, 'repeated-delivery: повторное взятие не находит задание');
        $this->expect($this->revisionCount($node) === 1, 'repeated-delivery: выполнение задания не создало лишнюю ревизию');

        return [
            'id' => 'repeated-delivery',
            'ok' => $this->scenarioOk(),
            'fault' => 'duplicate-delivery',
            'detected' => $again['status'] === 'unchanged' && $duplicate === false,
            'detection' => [
                'replicateStatus' => $again['status'],
                'sequence' => $again['sequence'],
                'revisions' => $this->revisionCount($node),
                'journalEntries' => count($entries),
                'journalDuplicateAppended' => $duplicate,
                'schedulerJobs' => $jobCount,
            ],
            'recovered' => $again['status'] === 'unchanged' && count($afterDuplicate) === 1 && $secondRun === null && $this->revisionCount($node) === 1,
            'recovery' => [
                'sequence' => $target->verify(['mode' => 'full'])['sequence'] ?? null,
                'revisions' => $this->revisionCount($node),
                'journalEntries' => count($afterDuplicate),
                'schedulerJobs' => (int)$pdo->query('SELECT COUNT(*) FROM rita_mirror_schedule_job')->fetchColumn(),
                'secondRun' => $secondRun === null ? 'none' : 'delivered',
            ],
        ];
    }

    /**
     * Объекты текущей ревизии источника. Зашифрованный источник не разбирается: без ключа
     * учение честно отказывается, а не подменяет содержимое.
     *
     * @return array{objects:array<string,mixed>,hash:string,objectCount:int}
     */
    private function sourceObjects(): array
    {
        $verify = (new RitaMirrorSampledVerify())->verify($this->sourceRoot, [
            'mode' => 'full',
            'maxSeconds' => 0,
            'maxObjects' => 0,
            'maxBytes' => 0,
            'maxObjectBytes' => 0,
        ]);
        if ($verify['result'] !== 'match' || ($verify['complete'] ?? false) !== true || !is_string($verify['hash'] ?? null)) {
            throw new RuntimeException((string)($verify['reasonCode'] ?? 'source-mismatch'));
        }
        $current = json_decode((string)@file_get_contents($this->sourceRoot . '/current.json'), true);
        if (!is_array($current)) throw new RuntimeException('current-unreadable');
        $epoch = (string)($current['epoch'] ?? '');
        $sequence = (string)($current['sequence'] ?? '');
        if (!preg_match('/^[A-Za-z0-9._-]{1,128}$/', $epoch) || $epoch === '.' || $epoch === '..'
            || preg_match('/^(0|[1-9][0-9]{0,19})$/', $sequence) !== 1) {
            throw new RuntimeException('invalid-current');
        }
        $base = $this->sourceRoot . '/revisions/' . $epoch . '/' . $sequence;
        $manifest = json_decode((string)@file_get_contents($base . '/manifest.json'), true);
        if (!is_array($manifest) || !is_array($manifest['objects'] ?? null)) throw new RuntimeException('manifest-unreadable');
        if (isset($manifest['encryption'])) throw new RuntimeException('source-encrypted');
        $objects = [];
        foreach ($manifest['objects'] as $object) {
            $id = is_array($object) ? (string)($object['id'] ?? '') : '';
            if (!preg_match('/^[A-Za-z0-9._-]{1,128}$/', $id) || $id === '.' || $id === '..') throw new RuntimeException('invalid-manifest');
            $bytes = @file_get_contents($base . '/objects/' . $id);
            if ($bytes === false) throw new RuntimeException('object-missing');
            try {
                $objects[$id] = json_decode($bytes, true, 512, JSON_THROW_ON_ERROR);
            } catch (Throwable) {
                throw new RuntimeException('payload-unreadable');
            }
        }
        if ($objects === []) throw new RuntimeException('empty-set');
        ksort($objects, SORT_STRING);
        return ['objects' => $objects, 'hash' => (string)$verify['hash'], 'objectCount' => (int)$verify['totalObjects']];
    }

    /**
     * Промежуточные файлы и опубликованные ревизии цели без чтения payload.
     *
     * @return array{staging:int,currentTmp:int,revisions:list<string>}
     */
    private function inspectTarget(string $root): array
    {
        $staging = 0;
        $revisions = [];
        $dir = $root . '/revisions';
        foreach (is_dir($dir) ? (scandir($dir) ?: []) : [] as $epoch) {
            if ($epoch === '.' || $epoch === '..' || is_link($dir . '/' . $epoch) || !is_dir($dir . '/' . $epoch)) continue;
            foreach (scandir($dir . '/' . $epoch) ?: [] as $name) {
                if (str_starts_with($name, '.tmp-')) { $staging++; continue; }
                if (preg_match('/^[1-9][0-9]{0,19}$/', $name) === 1) $revisions[] = $epoch . '/' . $name;
            }
        }
        $currentTmp = count(glob($root . '/current.json.tmp-*') ?: []);
        sort($revisions, SORT_STRING);
        return ['staging' => $staging, 'currentTmp' => $currentTmp, 'revisions' => $revisions];
    }

    /**
     * Убрать только промежуточные файлы после обрыва. Опубликованные ревизии,
     * `current.json` и посторонние файлы не трогаются.
     *
     * @return array{staging:int,currentTmp:int}
     */
    private function cleanupOrphans(string $root): array
    {
        $staging = 0;
        $currentTmp = 0;
        $dir = $root . '/revisions';
        foreach (is_dir($dir) ? (scandir($dir) ?: []) : [] as $epoch) {
            if ($epoch === '.' || $epoch === '..' || is_link($dir . '/' . $epoch) || !is_dir($dir . '/' . $epoch)) continue;
            foreach (scandir($dir . '/' . $epoch) ?: [] as $name) {
                if (!str_starts_with($name, '.tmp-')) continue;
                self::remove($dir . '/' . $epoch . '/' . $name);
                if (!is_dir($dir . '/' . $epoch . '/' . $name)) $staging++;
            }
        }
        foreach (glob($root . '/current.json.tmp-*') ?: [] as $file) {
            if (is_file($file) && @unlink($file)) $currentTmp++;
        }
        return ['staging' => $staging, 'currentTmp' => $currentTmp];
    }

    private function revisionCount(string $root): int
    {
        return count($this->inspectTarget($root)['revisions']);
    }

    private function mutate(mixed $value): mixed
    {
        if (is_array($value)) {
            $value['drill-change'] = true;
            return $value;
        }
        if (is_string($value)) return $value . ' drill';
        if (is_int($value) || is_float($value)) return $value + 1;
        if (is_bool($value)) return !$value;
        return ['drill-change' => true];
    }

    private function directory(string $path): string
    {
        if (!is_dir($path) && !@mkdir($path, 0700, true) && !is_dir($path)) throw new RuntimeException('Не удалось создать каталог учения.');
        return $path;
    }

    private static function remove(string $path): void
    {
        if (!is_dir($path) || is_link($path)) {
            if (is_file($path) || is_link($path)) @unlink($path);
            return;
        }
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST) as $entry) {
            if ($entry->isDir() && !$entry->isLink()) rmdir($entry->getPathname()); else unlink($entry->getPathname());
        }
        rmdir($path);
    }

    /**
     * @param callable(string,array<string,mixed>,int):array<string,mixed> $scenario
     * @param array{objects:array<string,mixed>,hash:string,objectCount:int} $source
     * @return array<string,mixed>
     */
    private function scenario(callable $scenario, string $dir, array $source, int $now): array
    {
        $this->scenarioStart = count($this->failures);
        return $scenario($dir, $source, $now);
    }

    private function expect(bool $condition, string $message): void
    {
        $this->checks++;
        if ($condition) return;
        $this->failures[] = $message;
    }

    private function scenarioOk(): bool
    {
        return count($this->failures) === $this->scenarioStart;
    }

    private static function sourceCode(Throwable $e): string
    {
        $message = $e->getMessage();
        if (preg_match('/^[a-z][a-z0-9-]{1,63}$/', $message) === 1) return $message;
        $class = get_class($e);
        $short = ($pos = strrpos($class, '\\')) === false ? $class : substr($class, $pos + 1);
        $text = preg_replace('/[^A-Za-z0-9_.:-]+/', '_', $short) ?? 'ERROR';
        return substr(trim($text, '_'), 0, 64);
    }

    /**
     * @param list<array<string,mixed>> $scenarios
     * @return array<string,mixed>
     */
    private function result(string $status, ?string $reasonCode, array $scenarios, ?string $sourceHash, bool $removed): array
    {
        return [
            'schemaVersion' => self::SCHEMA,
            'status' => $status,
            'ok' => $status === 'ok',
            'reasonCode' => $reasonCode,
            'sourceHash' => $sourceHash,
            'expectedScenarios' => self::SCENARIOS,
            'scenarioCount' => count($scenarios),
            'scenarios' => $scenarios,
            'checks' => $this->checks,
            'failures' => $this->failures,
            'cleanup' => ['removed' => $removed],
            'notes' => [
                'Учения идут в изолированном каталоге и не заменяют резервную копию.',
                'Hash подтверждает целостность относительно manifest, а не истинность факта.',
                'При расхождении сохраняются обе версии; «правильная» не выбирается автоматически.',
            ],
        ];
    }
}
