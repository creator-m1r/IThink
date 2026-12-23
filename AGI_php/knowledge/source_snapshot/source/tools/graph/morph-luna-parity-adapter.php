<?php
declare(strict_types=1);
/**
 * Адаптер опубликованного parity-паспорта. Не меняет parity-файлы и не
 * считает наличие модели в parity доказательством доступности morph backend.
 */
const MLPA_SCHEMA = 'morph-luna/parity-adapter/1';

function mlpaRead(string $passportPath, ?string $evidencePath = null): array
{
    $passport = json_decode((string)file_get_contents($passportPath), true);
    if (!is_array($passport) || ($passport['schema'] ?? '') !== 'rita-qwen-passport/1') {
        return ['schema' => MLPA_SCHEMA, 'status' => 'unavailable', 'error' => 'invalid_parity_passport'];
    }
    $weights = $passport['weights'] ?? [];
    $executor = $passport['executor'] ?? [];
    $evidence = 0;
    if ($evidencePath !== null && is_file($evidencePath)) {
        $db = new PDO('sqlite:' . $evidencePath);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        try {
            $evidence = (int)$db->query('SELECT count(*) FROM pl_evidence')->fetchColumn();
        } catch (Throwable) {
            $evidence = 0;
        }
    }
    return [
        'schema' => MLPA_SCHEMA,
        'status' => 'available_from_parity',
        'passport_schema' => $passport['schema'],
        'passport_fingerprint' => $passport['fingerprint'] ?? 'unavailable',
        'model' => $passport['model'] ?? [],
        'weights' => [
            'parity_status' => ($weights['out'] ?? 'unavailable') !== 'unavailable' ? 'available' : 'unavailable',
            'path' => $weights['out'] ?? 'unavailable',
            'accessible_to_morph_session' => false,
        ],
        'backend' => [
            'parity_reference' => $executor['reference'] ?? 'unavailable',
            'morph_php_backend' => 'unavailable',
            'reason' => 'parity passport does not publish a callable morph generation backend',
        ],
        'evidence' => ['db' => $evidencePath ?? 'unavailable', 'rows' => $evidence],
        'limits' => ['passport is identity evidence, not a copied model or answer guarantee'],
    ];
}

if (PHP_SAPI === 'cli' && realpath($argv[0] ?? '') === __FILE__) {
    try {
        $passport = '';
        $evidence = null;
        foreach (array_slice($argv, 1) as $arg) {
            if (str_starts_with($arg, '--passport=')) $passport = substr($arg, 11);
            if (str_starts_with($arg, '--evidence=')) $evidence = substr($arg, 10);
        }
        if ($passport === '' || !is_file($passport)) throw new RuntimeException('нужно --passport=JSON');
        echo json_encode(mlpaRead($passport, $evidence), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), "\n";
    } catch (Throwable $e) { fwrite(STDERR, $e->getMessage() . "\n"); exit(1); }
}
