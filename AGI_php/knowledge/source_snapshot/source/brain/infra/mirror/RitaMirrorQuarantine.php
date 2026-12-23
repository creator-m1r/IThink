<?php
declare(strict_types=1);

/**
 * Серверные правила конфликтов и карантина ревизий зеркала.
 * Чистые функции: не пишут в базу и не выбирают сторону автоматически.
 * Хеш подтверждает целостность относительно ожидаемого значения, но не истинность данных.
 */
final class RitaMirrorQuarantine
{
    public const SCOPES = ['server-memory', 'desktop-memory', 'context-memory', 'knowledge', 'algorithms'];
    public const STATE_SCHEMA = 'rita-mirror-conflict/1';
    public const RECORD_SCHEMA = 'rita-mirror-quarantine/1';

    private static function token($value): bool
    {
        return is_string($value) && preg_match('/\A[A-Za-z0-9._-]{1,128}\z/D', $value) === 1
            && $value !== '.' && $value !== '..';
    }

    private static function decimal($value): bool
    {
        return is_string($value) && preg_match('/\A(?:0|[1-9][0-9]{0,19})\z/D', $value) === 1;
    }

    private static function digest($value): bool
    {
        return is_string($value) && preg_match('/\Asha256:[0-9a-f]{64}\z/D', $value) === 1;
    }

    public static function chainKey(string $sourceId, string $scope): string
    {
        return $sourceId . "\0" . $scope;
    }

    /** Сравнение десятичных строк без ведущих нулей: -1, 0 или 1. */
    public static function compareDecimal(string $left, string $right): int
    {
        if (strlen($left) !== strlen($right)) return strlen($left) < strlen($right) ? -1 : 1;
        return strcmp($left, $right) <=> 0;
    }

    public static function nextSequence(string $sequence): string
    {
        $digits = str_split($sequence);
        $carry = 1;
        for ($i = count($digits) - 1; $i >= 0 && $carry === 1; $i--) {
            $value = (int)$digits[$i] + 1;
            $digits[$i] = (string)($value % 10);
            $carry = $value >= 10 ? 1 : 0;
        }
        if ($carry === 1) array_unshift($digits, '1');
        return implode('', $digits);
    }

    public static function emptyState(): array
    {
        return ['schema' => self::STATE_SCHEMA, 'chains' => []];
    }

    public static function emptyChain(string $sourceId, string $scope, string $epoch, string $version): array
    {
        return [
            'sourceId' => $sourceId, 'scope' => $scope, 'epoch' => $epoch, 'version' => $version,
            'applied' => null, 'history' => [], 'conflicts' => [], 'deferred' => [],
        ];
    }

    /** @return list<string> поля, не прошедшие проверку */
    public static function validateEvent(array $event): array
    {
        $errors = [];
        if (!self::token($event['sourceId'] ?? null)) $errors[] = 'sourceId';
        if (!in_array($event['scope'] ?? null, self::SCOPES, true)) $errors[] = 'scope';
        if (!self::token($event['epoch'] ?? null)) $errors[] = 'epoch';
        if (!self::token($event['version'] ?? null)) $errors[] = 'version';
        if (!self::token($event['revisionId'] ?? null)) $errors[] = 'revisionId';
        if (!self::decimal($event['sequence'] ?? null)) $errors[] = 'sequence';
        if (!self::digest($event['manifestHash'] ?? null)) $errors[] = 'manifestHash';
        if (array_key_exists('payloadHash', $event) && !self::digest($event['payloadHash'])) $errors[] = 'payloadHash';
        return $errors;
    }

    private static function samePayload(array $a, array $b): bool
    {
        $left = $a['payloadHash'] ?? null;
        $right = $b['payloadHash'] ?? null;
        return ($left === null && $right === null) || (is_string($left) && $left === $right);
    }

    private static function quarantine(string $code, string $reason): array
    {
        return ['action' => 'quarantine', 'code' => $code, 'reason' => $reason];
    }

    private static function blocked(array $open): array
    {
        $ids = array_map(static fn(array $conflict): string => (string)$conflict['id'], $open);
        return [
            'action' => 'blocked',
            'code' => 'blocked-by-quarantine',
            'open' => $ids,
            'reason' => 'Применение остановлено: есть неразрешённый конфликт (' . implode(', ', $ids)
                . '); сначала выберите ревизию явно.',
        ];
    }

    private static function openConflicts(array $chain): array
    {
        return array_values(array_filter(
            $chain['conflicts'] ?? [],
            static fn(array $conflict): bool => ($conflict['status'] ?? null) === 'open'
        ));
    }

    public static function decide(array $state, array $event): array
    {
        $errors = self::validateEvent($event);
        if ($errors !== []) throw new InvalidArgumentException('Некорректное событие: ' . implode(', ', $errors));
        $chain = $state['chains'][self::chainKey($event['sourceId'], $event['scope'])] ?? null;
        $open = $chain === null ? [] : self::openConflicts($chain);

        if ($chain !== null && $chain['epoch'] !== $event['epoch']) {
            return self::quarantine('unknown-epoch',
                'Неизвестная эпоха источника ' . $event['epoch'] . ': явная регистрация эпохи не выполнена, применение остановлено.');
        }

        $applied = $chain['applied'] ?? null;
        if ($applied !== null) {
            if ($event['sequence'] === $applied['sequence']) {
                if ($event['manifestHash'] === $applied['manifestHash'] && self::samePayload($event, $applied)) {
                    return ['action' => 'duplicate', 'code' => 'identical-replay', 'revisionId' => $event['revisionId'], 'sequence' => $event['sequence']];
                }
                return self::quarantine('same-sequence-hash-mismatch',
                    'Конфликт: для последовательности ' . $event['sequence'] . ' уже применена ревизия с другим хешем; обе версии сохранены, автоматическая перезапись остановлена.');
            }
            if ($open !== []) return self::blocked($open);
            $order = self::compareDecimal($event['sequence'], $applied['sequence']);
            if ($order < 0) {
                $known = null;
                foreach ($chain['history'] as $entry) {
                    if ($entry['sequence'] === $event['sequence']) { $known = $entry; break; }
                }
                if ($known !== null && $known['manifestHash'] === $event['manifestHash'] && self::samePayload($event, $known)) {
                    return ['action' => 'duplicate', 'code' => 'identical-replay', 'revisionId' => $event['revisionId'], 'sequence' => $event['sequence']];
                }
                return self::quarantine('stale-hash-mismatch',
                    'Повтор старой последовательности ' . $event['sequence'] . ' не совпадает по хешу с сохранённой ревизией; применение остановлено.');
            }
            if ($order === 0) {
                return self::quarantine('same-sequence-hash-mismatch',
                    'Конфликт: для последовательности ' . $event['sequence'] . ' уже применена ревизия с другим хешем; обе версии сохранены, автоматическая перезапись остановлена.');
            }
            if (self::compareDecimal($event['sequence'], self::nextSequence($applied['sequence'])) === 0) {
                if ($chain['version'] !== $event['version']) {
                    return self::quarantine('source-version-mismatch',
                        'Версия источника ' . $event['version'] . ' отличается от зафиксированной ' . $chain['version'] . '; требуется явная регистрация и решение.');
                }
                return ['action' => 'apply', 'code' => 'next-revision'];
            }
            return self::quarantine('sequence-gap',
                'Пропуск в последовательности: ожидалась ' . self::nextSequence($applied['sequence']) . ', пришла ' . $event['sequence'] . '; событие сохранено, применение остановлено.');
        }

        if ($open !== []) return self::blocked($open);
        if ($event['sequence'] === '1') return ['action' => 'apply', 'code' => 'initial-revision'];
        return self::quarantine('missing-base',
            'Нет согласованной начальной точки: первая ревизия должна иметь последовательность 1; выполните начальную загрузку.');
    }

    public static function comparable(array $a, array $b): array
    {
        foreach (['sourceId', 'scope', 'epoch'] as $field) {
            if (($a[$field] ?? null) !== ($b[$field] ?? null)) {
                return ['comparable' => false, 'reason' => 'Разные ' . $field . ': ревизии не сравниваются и не сливаются автоматически.'];
            }
        }
        return ['comparable' => true];
    }

    public static function resolveDecision(array $record, $choiceRevisionId, $actorId, $reason): array
    {
        if (($record['status'] ?? null) !== 'open') return ['ok' => false, 'code' => 'not-open'];
        if (!self::token($actorId)) return ['ok' => false, 'code' => 'actor-required'];
        if (!is_string($reason) || preg_match('/[\x00-\x1f]/', $reason) === 1 || strlen($reason) > 1000) {
            return ['ok' => false, 'code' => 'reason-required'];
        }
        $length = preg_match_all('/./u', trim($reason));
        if ($length === false || $length < 3) return ['ok' => false, 'code' => 'reason-required'];
        $copies = is_array($record['copies'] ?? null) ? $record['copies'] : [];
        $ids = array_map(static fn($copy) => is_array($copy) ? ($copy['revisionId'] ?? null) : null, $copies);
        $unique = array_unique(array_filter($ids, static fn($id): bool => is_string($id)));
        if (count($copies) !== 2 || count($unique) !== 2 || count(array_filter($ids, [self::class, 'isToken'])) !== 2) {
            return ['ok' => false, 'code' => 'ambiguous-copies'];
        }
        foreach ($copies as $copy) {
            if (!is_array($copy)) return ['ok' => false, 'code' => 'invalid-copy'];
            if (!self::digest($copy['manifestHash'] ?? null) || !self::decimal($copy['sequence'] ?? null) ||
                (array_key_exists('payloadHash', $copy) && $copy['payloadHash'] !== null && !self::digest($copy['payloadHash']))) {
                return ['ok' => false, 'code' => 'invalid-copy'];
            }
        }
        $matches = array_values(array_filter($copies, static fn(array $copy): bool => $copy['revisionId'] === $choiceRevisionId));
        if (count($matches) !== 1) return ['ok' => false, 'code' => 'unknown-choice'];
        $winner = $matches[0];
        $loser = null;
        foreach ($copies as $copy) if ($copy !== $winner) { $loser = $copy; break; }
        if ($loser === null) return ['ok' => false, 'code' => 'ambiguous-copies'];
        if ($winner['manifestHash'] === $loser['manifestHash'] && self::samePayload($winner, $loser)) {
            return ['ok' => false, 'code' => 'not-a-conflict'];
        }
        return [
            'ok' => true,
            'winner' => $winner,
            'loser' => $loser,
            'actorId' => $actorId,
            'reason' => trim($reason),
            'nextExpectedSequence' => self::nextSequence($winner['sequence']),
            'applyIncoming' => ($winner['side'] ?? null) === 'incoming',
        ];
    }

    /** Открытый помощник для array_filter: проверка идентификатора ревизии. */
    public static function isToken($value): bool
    {
        return self::token($value);
    }
}
