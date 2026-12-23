<?php
declare(strict_types=1);

use IThink\AgiPhp\Memory\RecoveryReceiptManifestContract;

/**
 * Transitional signed fixture adapter for adversarial tests.
 *
 * It executes the established AL-272-98 cryptographic fixture in isolated
 * function scope and returns only the named artifacts. The next refactoring
 * step will move fixture construction itself out of the historical test.
 *
 * @return array<string,mixed>
 */
function al27302CreateSignedFixture(): array
{
    ob_start();
    try {
        require __DIR__ . '/al272_98_recovery_manifest_immutable_registration.php';
        $fixtureOutput = ob_get_clean();
    } catch (Throwable $error) {
        ob_end_clean();
        throw $error;
    }

    return [
        'pdo' => $pdo,
        'contract' => $contract,
        'claims' => $claims,
        'root_public' => $rootPublic,
        'experiment_id' => $experimentId,
        'registered' => $registered,
        'now' => $now,
        'fixture_output' => $fixtureOutput,
    ];
}
