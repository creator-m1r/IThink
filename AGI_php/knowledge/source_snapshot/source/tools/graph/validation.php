<?php
declare(strict_types=1);
/** Общие инварианты SQL-поставки: типы, идентичность и проверяемое свидетельство. */
function gvJson(mixed $value): string
{
    return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
}

function gvCanonical(mixed $value): mixed
{
    if (!is_array($value)) return $value;
    if (!array_is_list($value)) ksort($value);
    foreach ($value as $key => $item) $value[$key] = gvCanonical($item);
    return $value;
}

function gvIds(mixed $ids): array
{
    if (!is_array($ids) || !array_is_list($ids) || count($ids) > 1048576) {
        throw new InvalidArgumentException('invalid_token_id_list');
    }
    foreach ($ids as $id) {
        if (!is_int($id) || $id < 0) throw new InvalidArgumentException('invalid_token_id');
    }
    return $ids;
}

function gvIdentity(mixed $identity): array
{
    if (is_string($identity)) $identity = ['fingerprint' => $identity];
    if (!is_array($identity) || array_is_list($identity)
        || !is_string($identity['fingerprint'] ?? null)
        || preg_match('/^[a-f0-9]{64}$/D', $identity['fingerprint']) !== 1) {
        throw new InvalidArgumentException('identity_unavailable');
    }
    return gvCanonical($identity);
}

function gvEvidence(mixed $evidence): array
{
    if (!is_array($evidence) || ($evidence['verification'] ?? '') !== 'verified'
        || !is_string($evidence['source'] ?? null) || trim($evidence['source']) === '') {
        throw new InvalidArgumentException('unverified_replay_evidence');
    }
    return $evidence;
}

function gvReadDb(string $path): PDO
{
    if (!is_file($path)) throw new RuntimeException('database_missing:' . $path);
    return new PDO('sqlite:' . $path, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        (defined('Pdo\\Sqlite::ATTR_OPEN_FLAGS') ? constant('Pdo\\Sqlite::ATTR_OPEN_FLAGS') : constant('PDO::SQLITE_ATTR_OPEN_FLAGS')) =>
            (defined('Pdo\\Sqlite::OPEN_READONLY') ? constant('Pdo\\Sqlite::OPEN_READONLY') : constant('PDO::SQLITE_OPEN_READONLY')),
    ]);
}
