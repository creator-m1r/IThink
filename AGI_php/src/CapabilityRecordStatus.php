<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-139 — Capability record statuses (§5.3).
 * declared → implemented_unverified → build_verified → runtime_smoke_tested
 * → functionally_tested → independently_verified → field_validated → suspended → expired.
 * Any transition requires a specific evidence record and criteria (§5.3).
 */
enum CapabilityRecordStatus: string
{
    case Declared = 'declared';
    case ImplementedUnverified = 'implemented_unverified';
    case BuildVerified = 'build_verified';
    case RuntimeSmokeTested = 'runtime_smoke_tested';
    case FunctionallyTested = 'functionally_tested';
    case IndependentlyVerified = 'independently_verified';
    case FieldValidated = 'field_validated';
    case Suspended = 'suspended';
    case Expired = 'expired';
}
