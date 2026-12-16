<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-112 — Self-model, capability registry and competence boundaries.
 *
 * Source: docs/human-thought-algorithms/112_SELF_MODEL_CAPABILITY_REGISTRY_AND_SYSTEM_BOUNDARIES.md
 *
 * Preserved:
 * - Capability claim statuses §3.1 (11 values) — NOT a linear quality ladder:
 *   CALIBRATED must always carry domain, sample, metric, uncertainty, date;
 *   outside that scope the capability may remain UNKNOWN.
 * - Claim record §4.3: subject component, operation, input domain/environment/
 *   complexity, preconditions, resource limits, quality metrics + thresholds,
 *   failure modes, evidence AND counterevidence with source independence,
 *   status/version, last test date, expiry/recheck condition, and the scope
 *   the result does NOT extend to.
 * - §4.5 boundaries kept DISTINCT: "cannot" (UNAVAILABLE) ≠ "not allowed"
 *   (authority) ≠ "not connected" (physical dependency) ≠ "not tested"
 *   (SPECIFIED/IMPLEMENTED_UNVERIFIED) ≠ "don't know" (UNKNOWN).
 * - §4.4: a software interface does not prove a physical function (e.g. a
 *   move_robot() method ≠ connected, powered, authorised actuator) — physical
 *   dependency is a separate claim field.
 * - Phase E competence evaluation returns ABSTAIN/DEFER outside the verified
 *   envelope with the exact boundary kind; predicted self-state is stored
 *   separately from measured self-state (§3 definitions).
 * - 00BC F-07: capability claims are engineering control means, never upgraded
 *   to proof of consciousness.
 */
enum CapabilityStatus: string
{
    case Proposed = 'PROPOSED';
    case Specified = 'SPECIFIED';
    case ImplementedUnverified = 'IMPLEMENTED_UNVERIFIED';
    case TestedLocal = 'TESTED_LOCAL';
    case VerifiedScoped = 'VERIFIED_SCOPED';
    case Calibrated = 'CALIBRATED';
    case Degraded = 'DEGRADED';
    case Unavailable = 'UNAVAILABLE';
    case Unknown = 'UNKNOWN';
    case Revoked = 'REVOKED';
    case Superseded = 'SUPERSEDED';
}

final class CapabilityClaim
{
    /**
     * @param string[] $envelopeConditions verified-scope conditions (phase C/D)
     * @param string[] $evidenceRefs @param string[] $counterevidenceRefs
     * @param string[] $notAppliesTo explicit non-extension scope (§4.3)
     */
    public function __construct(
        public readonly string $id,
        public readonly string $componentId,
        public readonly string $operation,
        public readonly array $envelopeConditions = [],
        public readonly array $preconditions = [],
        public readonly array $resourceLimits = [],
        public readonly array $qualityThresholds = [],
        public readonly array $failureModes = [],
        public readonly array $evidenceRefs = [],
        public readonly array $counterevidenceRefs = [],
        public readonly bool $evidenceIndependent = false,
        public CapabilityStatus $status = CapabilityStatus::Proposed,
        public readonly string $version = 'v1',
        public readonly ?string $lastTestedAt = null,
        public readonly string $recheckCondition = '',
        public readonly array $notAppliesTo = [],
        public readonly ?array $calibration = null, // ['domain','sample','metric','uncertainty','date'] mandatory for CALIBRATED
        public readonly bool $physicalDependencyPresent = true, // §4.4 separate from interface presence
        public readonly bool $authorityGranted = false,
    ) {
        if ($this->status === CapabilityStatus::Calibrated && $this->calibration === null) {
            throw new \InvalidArgumentException("claim '{$this->id}': CALIBRATED requires domain/sample/metric/uncertainty/date (§3.1)");
        }
    }

    public function withStatus(CapabilityStatus $s, array $evidenceRefs): CapabilityClaim
    {
        return new CapabilityClaim(
            id: $this->id,
            componentId: $this->componentId,
            operation: $this->operation,
            envelopeConditions: $this->envelopeConditions,
            preconditions: $this->preconditions,
            resourceLimits: $this->resourceLimits,
            qualityThresholds: $this->qualityThresholds,
            failureModes: $this->failureModes,
            evidenceRefs: $evidenceRefs !== [] ? $evidenceRefs : $this->evidenceRefs,
            counterevidenceRefs: $this->counterevidenceRefs,
            evidenceIndependent: $this->evidenceIndependent,
            status: $s,
            version: $this->version,
            lastTestedAt: $this->lastTestedAt ?? date('c'),
            recheckCondition: $this->recheckCondition,
            notAppliesTo: $this->notAppliesTo,
            calibration: $this->calibration,
            physicalDependencyPresent: $this->physicalDependencyPresent,
            authorityGranted: $this->authorityGranted,
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'component' => $this->componentId,
            'operation' => $this->operation,
            'envelope' => $this->envelopeConditions,
            'preconditions' => $this->preconditions,
            'resourceLimits' => $this->resourceLimits,
            'qualityThresholds' => $this->qualityThresholds,
            'failureModes' => $this->failureModes,
            'evidenceRefs' => $this->evidenceRefs,
            'counterevidenceRefs' => $this->counterevidenceRefs,
            'evidenceIndependent' => $this->evidenceIndependent,
            'status' => $this->status->value,
            'version' => $this->version,
            'lastTestedAt' => $this->lastTestedAt,
            'recheckCondition' => $this->recheckCondition,
            'notAppliesTo' => $this->notAppliesTo,
            'calibration' => $this->calibration,
            'physicalDependencyPresent' => $this->physicalDependencyPresent,
            'authorityGranted' => $this->authorityGranted,
        ];
    }
}

/**
 * Immutable self-model snapshot (§3 SMS): instance identity + configuration,
 * component registry, capability claims, resource/authority envelopes,
 * epistemic boundary lists kept separate (§4.5).
 */
final class SelfModelSnapshot
{
    /** @param array<string,mixed> $identityConfig @param CapabilityClaim[] $claims */
    public function __construct(
        public readonly string $snapshotId,
        public readonly ?string $parentSnapshotId,
        public readonly string $systemInstanceId,
        public readonly array $identityConfig = [],
        public readonly array $claims = [],
        public readonly array $resourceEnvelope = [],
        public readonly array $authorityEnvelope = [],
        public readonly array $knownLimits = [],
        public readonly array $unknownCharacteristics = [],
        public readonly array $policyInaccessibleData = [],
        public readonly array $externalDependencies = [],
        public readonly array $openContradictions = [],
        public readonly array $untestedConfigurations = [],
    ) {
    }

    public function claim(string $id): ?CapabilityClaim
    {
        foreach ($this->claims as $c) {
            if ($c->id === $id) {
                return $c;
            }
        }
        return null;
    }
}

final class CapabilityRegistry
{
    /** @var array<string,CapabilityClaim> */
    private array $claims = [];

    public function add(CapabilityClaim $claim): void
    {
        $this->claims[$claim->id] = $claim;
    }

    public function claim(string $id): ?CapabilityClaim
    {
        return $this->claims[$id] ?? null;
    }

    /**
     * Phase D evidence check → status transition (evidence-gated, never by assertion):
     * local evidence => TESTED_LOCAL; independent protocol evidence => VERIFIED_SCOPED;
     * counterevidence on a verified claim => REVOKED; on weaker claim => DEGRADED.
     * No evidence => status unchanged (UNKNOWN stays UNKNOWN).
     */
    public function recordEvidence(string $claimId, array $evidenceRefs, bool $independentProtocol, array $counterevidenceRefs = []): CapabilityClaim
    {
        $c = $this->claims[$claimId] ?? throw new \DomainException("unknown capability claim '$claimId'");
        $merged = array_values(array_unique(array_merge($c->evidenceRefs, $evidenceRefs)));
        $mergedCounter = array_values(array_unique(array_merge($c->counterevidenceRefs, $counterevidenceRefs)));

        $base = new CapabilityClaim(
            id: $c->id, componentId: $c->componentId, operation: $c->operation,
            envelopeConditions: $c->envelopeConditions, preconditions: $c->preconditions,
            resourceLimits: $c->resourceLimits, qualityThresholds: $c->qualityThresholds,
            failureModes: $c->failureModes, evidenceRefs: $merged, counterevidenceRefs: $mergedCounter,
            evidenceIndependent: $c->evidenceIndependent || $independentProtocol,
            status: $c->status, version: $c->version, lastTestedAt: date('c'),
            recheckCondition: $c->recheckCondition, notAppliesTo: $c->notAppliesTo,
            calibration: $c->calibration, physicalDependencyPresent: $c->physicalDependencyPresent,
            authorityGranted: $c->authorityGranted,
        );

        if ($mergedCounter !== []) {
            $new = ($c->status === CapabilityStatus::VerifiedScoped || $c->status === CapabilityStatus::Calibrated)
                ? $base->withStatus(CapabilityStatus::Revoked, $merged)
                : $base->withStatus(CapabilityStatus::Degraded, $merged);
        } elseif ($evidenceRefs !== [] && $independentProtocol) {
            $new = $base->withStatus(CapabilityStatus::VerifiedScoped, $merged);
        } elseif ($evidenceRefs !== []) {
            $new = $base->withStatus(CapabilityStatus::TestedLocal, $merged);
        } else {
            $new = $base;
        }
        $this->claims[$claimId] = $new;
        return $new;
    }

    /**
     * Phase E: may the system attempt this operation under $contextConditions?
     * Boundary kinds kept distinct (§4.5): OUT_OF_ENVELOPE / NOT_VERIFIED /
     * UNAVAILABLE_DEPENDENCY / NOT_AUTHORISED / PHYSICAL_DEPENDENCY_ABSENT / UNKNOWN.
     *
     * @param string[] $contextConditions
     * @return array{decision:string,boundaryKind:?string,missingConditions:array<int,string>,claimStatus:string}
     */
    public function evaluateAttempt(string $claimId, array $contextConditions): array
    {
        $c = $this->claims[$claimId] ?? null;
        if ($c === null) {
            return ['decision' => 'ABSTAIN', 'boundaryKind' => 'UNKNOWN', 'missingConditions' => [], 'claimStatus' => 'UNKNOWN'];
        }
        $status = $c->status->value;
        if (!$c->physicalDependencyPresent) {
            return ['decision' => 'ABSTAIN', 'boundaryKind' => 'PHYSICAL_DEPENDENCY_ABSENT', 'missingConditions' => [], 'claimStatus' => $status];
        }
        if (!$c->authorityGranted && !$this->isVerified($c)) {
            // Not-authorised is distinct from cannot: reported separately (§4.5).
            return ['decision' => 'ABSTAIN', 'boundaryKind' => 'NOT_AUTHORISED', 'missingConditions' => [], 'claimStatus' => $status];
        }
        if ($c->status === CapabilityStatus::Unavailable) {
            return ['decision' => 'ABSTAIN', 'boundaryKind' => 'UNAVAILABLE_DEPENDENCY', 'missingConditions' => [], 'claimStatus' => $status];
        }
        if ($c->status === CapabilityStatus::Unknown || $c->status === CapabilityStatus::Revoked) {
            return ['decision' => 'ABSTAIN', 'boundaryKind' => 'UNKNOWN', 'missingConditions' => [], 'claimStatus' => $status];
        }
        if (!$this->isVerified($c)) {
            return ['decision' => 'DEFER', 'boundaryKind' => 'NOT_VERIFIED', 'missingConditions' => [], 'claimStatus' => $status];
        }
        $missing = array_diff($c->envelopeConditions, $contextConditions);
        if ($missing !== []) {
            return ['decision' => 'ABSTAIN', 'boundaryKind' => 'OUT_OF_ENVELOPE', 'missingConditions' => array_values($missing), 'claimStatus' => $status];
        }
        return ['decision' => 'PROCEED', 'boundaryKind' => null, 'missingConditions' => [], 'claimStatus' => $status];
    }

    private function isVerified(CapabilityClaim $c): bool
    {
        return in_array($c->status, [CapabilityStatus::TestedLocal, CapabilityStatus::VerifiedScoped, CapabilityStatus::Calibrated], true);
    }

    public function snapshot(string $snapshotId, ?string $parentId, string $instanceId, array $identityConfig = []): SelfModelSnapshot
    {
        return new SelfModelSnapshot(
            snapshotId: $snapshotId,
            parentSnapshotId: $parentId,
            systemInstanceId: $instanceId,
            identityConfig: $identityConfig,
            claims: array_values($this->claims),
        );
    }

    public function claims(): array
    {
        return array_map(static fn (CapabilityClaim $c) => $c->toArray(), array_values($this->claims));
    }
}
