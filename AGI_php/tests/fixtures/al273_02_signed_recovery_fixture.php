<?php
declare(strict_types=1);

require_once __DIR__ . '/al273_04_signed_recovery_fixture.php';

use IThink\AgiPhp\Memory\RecoveryReceiptManifestRegistry;

/**
 * Compatibility adapter for AL-273-02 adversarial checks.
 *
 * The signed cryptographic fixture is built independently; this adapter adds
 * the immutable AL-182 manifest registration required by AL-273-02.
 *
 * @return array<string,mixed>
 */
function al27302CreateSignedFixture(): array
{
    $fixture = al27304CreateSignedRecoveryFixture();
    $pdo = $fixture['pdo'];
    $pdo->exec('PRAGMA query_only = OFF');
    $now = $fixture['now'];
    $contract = $fixture['contract'];
    $rootPublic = $fixture['rootPublic'];

    $registered = RecoveryReceiptManifestRegistry::register(
        $pdo,
        'sqlite-al27298-test-db',
        $contract,
        base64_encode($rootPublic),
        'fixture:manifest-registrar',
        'Register sealed recovery manifest before adversarial evidence checks',
        $now->modify('+1 seconds')->format('Y-m-d\\TH:i:s\\Z')
    );

    return [
        'pdo' => $pdo,
        'contract' => $contract,
        'claims' => $fixture['claims'],
        'root_public' => $rootPublic,
        'experiment_id' => $fixture['experimentId'],
        'registered' => $registered,
        'now' => $now,
        'verified' => $fixture['verified'],
        'fixture_assertions' => $fixture['assertions'],
    ];
}
