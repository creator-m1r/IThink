<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/autoload.php';

use IThink\AgiPhp\Memory\CrossDomainSnapshotParticipant;
use IThink\AgiPhp\Memory\CrossDomainSnapshotProtocol;
use IThink\AgiPhp\Memory\DependencyInventoryProviderCoordinator;

final class AL663FakeSnapshotParticipant implements CrossDomainSnapshotParticipant
{
    public int $begins = 0;
    public int $reads = 0;
    public int $verifies = 0;
    public int $releases = 0;
    public function __construct(
        private readonly string $name,
        private readonly string $guarantee = 'VERSION_FENCED',
        private readonly string $globalId = 'global-snapshot-1',
        private readonly bool $changeDuringRead = false,
        private readonly bool $failRead = false
    ) {}
    public function domain(): string { return $this->name; }
    public function beginSnapshot(string $operationId, int $checkpointRevisionNo): array
    {
        $this->begins++;
        return ['token' => $this->name . ':opaque-token', 'snapshot_guarantee' => $this->guarantee,
            'source_revision_no' => $checkpointRevisionNo, 'global_snapshot_id' => $this->globalId];
    }
    public function readSnapshot(mixed $token, int $limit): array
    {
        $this->reads++;
        if ($this->failRead) throw new RuntimeException('fixture read failure');
        $digest = hash('sha256', $this->name . ':' . $token);
        return ['domain' => $this->name, 'source_revision_no' => 77,
            'snapshot_id' => $this->name . ':' . $digest, 'evidence_ref' => $this->name . ':' . $digest,
            'receipt_sha256' => $digest, 'snapshot_guarantee' => $this->guarantee, 'global_snapshot_id' => $this->guarantee === 'GLOBAL_ATOMIC_SNAPSHOT' ? $this->globalId : null, 'enumeration_complete' => true, 'coverage_complete' => true,
            'mutation_performed' => false];
    }
    public function verifySnapshot(mixed $token): array
    {
        $this->verifies++;
        return ['unchanged' => !$this->changeDuringRead, 'source_revision_no' => 77,
            'global_snapshot_id' => $this->globalId];
    }
    public function releaseSnapshot(mixed $token): void { $this->releases++; }
}
function al663Participants(string $guarantee = 'VERSION_FENCED', ?string $changeDomain = null, ?string $failDomain = null, string $globalId = 'global-snapshot-1'): array
{
    $items = [];
    foreach (DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS as $domain) {
        $items[] = new AL663FakeSnapshotParticipant($domain, $guarantee, $globalId,
            $domain === $changeDomain, $domain === $failDomain);
    }
    return $items;
}
function al663Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-663: ' . $message);
}
$participants = al663Participants();
$report = (new CrossDomainSnapshotProtocol($participants))->capture('op-663-a', 77, 100);
al663Check($report['status'] === 'DOMAIN_FENCES_VERIFIED_GLOBAL_COHERENCE_UNPROVEN', 'domain fences do not imply a global snapshot');
al663Check($report['all_domain_fences_verified'] === true, 'every domain fence was revalidated after reads');
al663Check($report['global_atomic_snapshot_verified'] === false, 'version-fenced domains cannot claim global atomicity');
al663Check($report['restore_authorized'] === false && $report['automatic_replay'] === 'FORBIDDEN', 'protocol grants no restore authority');
al663Check(count(array_filter($participants, static fn($p) => $p->begins === 1)) === 6, 'all fences are acquired before reads');
al663Check(count(array_filter($participants, static fn($p) => $p->reads === 1)) === 6, 'all six domains are read');
al663Check(count(array_filter($participants, static fn($p) => $p->verifies === 1)) === 6, 'all six fences are revalidated');
al663Check(count(array_filter($participants, static fn($p) => $p->releases === 1)) === 6, 'all acquired fences are released');

$atomic = al663Participants('GLOBAL_ATOMIC_SNAPSHOT');
$atomicReport = (new CrossDomainSnapshotProtocol($atomic))->capture('op-663-b', 77);
al663Check($atomicReport['status'] === 'GLOBAL_ATOMIC_SNAPSHOT_VERIFIED', 'same explicit global token plus all verified fences is accepted');
al663Check($atomicReport['global_snapshot_id'] === 'global-snapshot-1', 'global snapshot identifier is preserved');

$mixed = [];
foreach (DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS as $index => $domain) {
    $mixed[] = new AL663FakeSnapshotParticipant($domain, 'GLOBAL_ATOMIC_SNAPSHOT', 'global-id-' . $index);
}
$mixedReport = (new CrossDomainSnapshotProtocol($mixed))->capture('op-663-c', 77);
al663Check($mixedReport['global_atomic_snapshot_verified'] === false, 'different global snapshot identifiers are not merged');

$changed = al663Participants('VERSION_FENCED', DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS[2]);
$changedReport = (new CrossDomainSnapshotProtocol($changed))->capture('op-663-d', 77);
al663Check($changedReport['status'] === 'SNAPSHOT_PROTOCOL_INCOMPLETE', 'a changed fence invalidates the capture');
al663Check(in_array('SNAPSHOT_FENCE_CHANGED_OR_UNVERIFIED', array_column($changedReport['findings'], 'code'), true), 'changed source has a typed finding');

$failed = al663Participants('VERSION_FENCED', null, DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS[1]);
$failedReport = (new CrossDomainSnapshotProtocol($failed))->capture('op-663-e', 77);
al663Check($failedReport['status'] === 'SNAPSHOT_PROTOCOL_INCOMPLETE', 'read failure invalidates the capture');
al663Check(count(array_filter($failed, static fn($p) => $p->releases === 1)) === 6, 'read failure still releases every acquired fence');

$missing = al663Participants();
array_pop($missing);
$missingReport = (new CrossDomainSnapshotProtocol($missing))->capture('op-663-f', 77);
al663Check($missingReport['status'] === 'SNAPSHOT_PROTOCOL_INCOMPLETE', 'missing domain prevents capture');
al663Check(count(array_filter($missing, static fn($p) => $p->reads > 0)) === 0, 'partial participant set is never read');
al663Check($missingReport['all_fences_released'] === true, 'all acquired fences are released after a missing-domain preflight');

$invalidInputRejected = false;
try { (new CrossDomainSnapshotProtocol($participants))->capture(' padded ', 77); }
catch (InvalidArgumentException) { $invalidInputRejected = true; }
al663Check($invalidInputRejected, 'operation identifiers must be exact and unpadded');

$bestEffort = al663Participants('BEST_EFFORT');
$bestEffortReport = (new CrossDomainSnapshotProtocol($bestEffort))->capture('op-663-g', 77);
al663Check($bestEffortReport['global_atomic_snapshot_verified'] === false, 'best-effort readers never become global snapshots');

echo "AL-663 cross-domain snapshot protocol: PASS (20 assertions)\n";
