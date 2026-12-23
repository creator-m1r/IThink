<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaMirrorScheduler.php';

/**
 * Метрики зеркала памяти Риты: отставание реплики, время последней сверки и оценка точки
 * восстановления (RPO). Репликация асинхронная: нулевое отставание здесь не означает
 * «синхронно», поэтому mode всегда «asynchronous», а synchronous — false.
 *
 *   snapshot($now) — { replication, verification, rpo, health } без путей и секретов.
 *
 * Неизвестное отставание — null, а не ноль. RPO неизвестен, когда нет ни наблюдения, ни
 * успешной репликации, и когда последняя сверка показала порчу или недоступность: тогда
 * оценка «сколько данных можно потерять» была бы ложной.
 */
final class RitaMirrorMetrics
{
    public const SCHEMA = 'rita-mirror-metrics/1';

    public function __construct(private RitaMirrorScheduler $scheduler) {}

    /** @return array<string,mixed> */
    public function snapshot(?int $now = null): array
    {
        $now ??= time();
        $status = $this->scheduler->status($now);
        $verification = $this->scheduler->verification($now);
        $lag = $status['lagSeconds'];
        $lastReplicate = $status['lastSuccessReplicate'];
        $threshold = (int)($status['policies']['replicate']['max_lag_seconds'] ?? 0);

        $broken = in_array($verification['result'], ['mismatch', 'unavailable', 'error'], true);
        $rpoSeconds = $broken ? null : $lag;
        $trusted = $rpoSeconds !== null
            && $verification['succeededAt'] !== null
            && ($lastReplicate === null || $verification['succeededAt'] >= $lastReplicate);
        $state = match (true) {
            $broken => 'degraded',
            $lag === null => 'unknown',
            $lag > 0 => 'lagging',
            default => 'current',
        };

        return [
            'schemaVersion' => self::SCHEMA,
            'at' => $now,
            'mode' => 'asynchronous',
            'synchronous' => false,
            'replication' => [
                'lagSeconds' => $lag,
                'lagKnown' => $lag !== null,
                'lastSuccessAt' => $lastReplicate,
                'lastSuccessAgeSeconds' => $lastReplicate === null ? null : max(0, $now - $lastReplicate),
                'thresholdSeconds' => $threshold,
                'overThreshold' => $lag !== null && $threshold > 0 && $lag > $threshold,
            ],
            'verification' => [
                'lastAttemptAt' => $verification['attemptedAt'],
                'lastAttemptAgeSeconds' => $verification['attemptedAgeSeconds'],
                'result' => $verification['result'],
                'reasonCode' => $verification['reasonCode'],
                'lastSuccessAt' => $verification['succeededAt'],
                'lastSuccessAgeSeconds' => $verification['succeededAgeSeconds'],
            ],
            'rpo' => [
                'seconds' => $rpoSeconds,
                'known' => $rpoSeconds !== null,
                'recoverableAt' => $rpoSeconds === null ? null : max(0, $now - $rpoSeconds),
                'basis' => $rpoSeconds === null
                    ? ($broken ? 'verification-failed' : 'unknown')
                    : 'replication-lag',
                'trusted' => $trusted,
                'estimated' => true,
                'guarantee' => false,
            ],
            'health' => [
                'state' => $state,
                'thresholdSeconds' => $threshold,
                'overThreshold' => $lag !== null && $threshold > 0 && $lag > $threshold,
                'verificationBroken' => $broken,
            ],
        ];
    }
}
