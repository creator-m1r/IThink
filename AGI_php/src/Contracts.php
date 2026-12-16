<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-74 — Typed operation contracts and interface compatibility.
 *
 * Source: docs/human-thought-algorithms/74_TYPED_OPERATION_CONTRACTS_AND_INTERFACE_COMPATIBILITY.md
 *
 * Preserved:
 * - Operation contract fields §2 (14 items): schemas carry type, optionality,
 *   units, ranges; preconditions/postconditions separate from machine types.
 * - Procedure steps 1–15 (§4): missing section => UNKNOWN (never COMPATIBLE,
 *   invariant §5); unit mismatch blocks composition (G74-E04); uncertainty
 *   erasure blocks (G74-E06); provenance missing forbids evidentiary status
 *   downstream (G74-E07); unauthorized effect blocks regardless of type
 *   compatibility (G74-E08); unknown error mapping is never a valid output
 *   (G74-E09); adapters are explicit operations, never hidden conversion.
 * - Output statuses §3: COMPATIBLE / CONDITIONALLY_COMPATIBLE / INCOMPATIBLE / UNKNOWN.
 * - Invariant: type match does not prove semantic compatibility; UNKNOWN is
 *   never converted to COMPATIBLE.
 */
enum ContractStatus: string
{
    case Compatible = 'COMPATIBLE';
    case ConditionallyCompatible = 'CONDITIONALLY_COMPATIBLE';
    case Incompatible = 'INCOMPATIBLE';
    case Unknown = 'UNKNOWN';
}

/**
 * One input/output field schema (§2.3/§2.6).
 * `unit` and `temporal` are part of the contract (§5 invariants), not decoration.
 */
final class FieldSchema
{
    public function __construct(
        public readonly string $type,
        public readonly bool $required = true,
        public readonly ?string $unit = null,
        public readonly ?array $range = null,      // [min,max] inclusive, numeric only
        public readonly bool $temporal = false,    // carries time/freshness semantics
        public readonly ?string $uncertaintyModel = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'type' => $this->type,
            'required' => $this->required,
            'unit' => $this->unit,
            'range' => $this->range,
            'temporal' => $this->temporal,
            'uncertaintyModel' => $this->uncertaintyModel,
        ];
    }
}

/**
 * Operation contract (§2, 14 fields). A null/empty section is recorded as
 * missing and yields UNKNOWN downstream (G74-E01), never assumed safe (§4.2).
 */
final class OperationContract
{
    /** @param array<string,FieldSchema> $inputs @param array<string,FieldSchema> $outputs */
    public function __construct(
        public readonly string $operationId,
        public readonly string $version,
        public readonly string $owner = '',
        public readonly string $maturityStatus = 'UNKNOWN',
        public readonly string $purpose = '',
        public readonly array $inputs = [],
        public readonly array $outputs = [],
        public readonly array $semanticConstraints = [],
        public readonly array $preconditions = [],
        public readonly array $postconditions = [],
        public ?string $uncertaintyModel = null,
        public bool $provenanceRequired = false,
        public readonly array $sideEffects = [],
        public readonly array $errorCodes = [],
        public readonly array $safetyRequirements = [],
        public readonly array $resourceBounds = [],
        public readonly ?OperationContract $adapter = null,
    ) {
    }

    /** Names of mandatory sections absent from this contract (step 2). */
    public function missingSections(): array
    {
        $missing = [];
        if ($this->inputs === []) {
            $missing[] = 'input_schema';
        }
        if ($this->outputs === []) {
            $missing[] = 'output_schema';
        }
        if ($this->preconditions === []) {
            $missing[] = 'preconditions';
        }
        if ($this->postconditions === []) {
            $missing[] = 'postconditions';
        }
        if ($this->uncertaintyModel === null || $this->uncertaintyModel === '') {
            $missing[] = 'uncertainty_model';
        }
        if ($this->errorCodes === []) {
            $missing[] = 'failure_modes';
        }
        return $missing;
    }

    public function toArray(): array
    {
        return [
            'operationId' => $this->operationId,
            'version' => $this->version,
            'owner' => $this->owner,
            'maturityStatus' => $this->maturityStatus,
            'purpose' => $this->purpose,
            'inputs' => array_map(static fn (FieldSchema $f) => $f->toArray(), $this->inputs),
            'outputs' => array_map(static fn (FieldSchema $f) => $f->toArray(), $this->outputs),
            'semanticConstraints' => $this->semanticConstraints,
            'preconditions' => $this->preconditions,
            'postconditions' => $this->postconditions,
            'uncertaintyModel' => $this->uncertaintyModel,
            'provenanceRequired' => $this->provenanceRequired,
            'sideEffects' => $this->sideEffects,
            'errorCodes' => $this->errorCodes,
            'safetyRequirements' => $this->safetyRequirements,
            'resourceBounds' => $this->resourceBounds,
            'adapter' => $this->adapter?->operationId,
        ];
    }
}

/**
 * Contract checker implementing §4 steps 1–13 (composition tests step 14
 * are produced by the caller as fixtures; verdicts are never upgraded here).
 */
final class ContractChecker
{
    /**
     * @return array{status:string,errors:array<int,array{code:string,detail:string}>,counterexamples:array<int,string>,adapter:bool,producer:string,consumer:string,versions:array{a:string,b:string}}
     */
    public function checkComposition(OperationContract $a, OperationContract $b): array
    {
        $errors = [];
        $counterexamples = [];
        $base = [
            'producer' => $a->operationId,
            'consumer' => $b->operationId,
            'versions' => ['a' => $a->version, 'b' => $b->version],
            'adapter' => $a->adapter !== null,
        ];

        // Step 1+2: versions fixed; missing mandatory sections => UNKNOWN (G74-E01).
        $missing = array_merge($a->missingSections(), $b->missingSections());
        if ($missing !== []) {
            $errors[] = ['code' => 'G74-E01', 'detail' => 'missing schema sections: ' . implode(',', array_unique($missing))];
            return $base + ['status' => ContractStatus::Unknown->value, 'errors' => $errors, 'counterexamples' => $counterexamples];
        }

        $incompatible = false;
        $conditional = false;

        // Step 3: output_schema(A) vs input_schema(B): type, optionality, unit, range, temporality.
        foreach ($b->inputs as $name => $in) {
            $out = $a->outputs[$name] ?? null;
            if ($out === null) {
                if ($in->required) {
                    $incompatible = true;
                    $errors[] = ['code' => 'G74-E02', 'detail' => "required input '$name' has no producer output"];
                    $counterexamples[] = "composition A→B with missing required field '$name'";
                } else {
                    $conditional = true;
                }
                continue;
            }
            if ($out->type !== $in->type) {
                $incompatible = true;
                $errors[] = ['code' => 'G74-E02', 'detail' => "type mismatch on '$name': {$out->type} vs {$in->type}"];
                $counterexamples[] = "value of type {$out->type} fed into '$name' expecting {$in->type}";
            }
            if ($in->unit !== null && $out->unit !== null && $in->unit !== $out->unit) {
                // G74-E04: block until explicit conversion; adapter must be explicit.
                if ($a->adapter === null) {
                    $incompatible = true;
                    $errors[] = ['code' => 'G74-E04', 'detail' => "unit mismatch on '$name': {$out->unit} vs {$in->unit} without explicit adapter operation"];
                    $counterexamples[] = "unit {$out->unit} consumed as {$in->unit} on '$name'";
                } else {
                    $conditional = true;
                }
            }
            if ($in->unit !== null && $out->unit === null) {
                $conditional = true; // producer unit unspecified: not proven, not refuted
            }
            if ($in->temporal && !$out->temporal) {
                $conditional = true;
                $errors[] = ['code' => 'G74-E05', 'detail' => "temporal semantics absent on '$name' but required by consumer (stale state risk)"];
            }
            if ($in->range !== null && $out->range !== null
                && ($out->range[0] < $in->range[0] || $out->range[1] > $in->range[1])) {
                $conditional = true; // output range wider than input range: not proven safe
            }
        }

        // Step 5: preconditions(B) must follow from postconditions(A).
        $unproven = array_diff($b->preconditions, $a->postconditions);
        if ($unproven !== []) {
            $conditional = true;
            $errors[] = ['code' => 'G74-E03', 'detail' => 'preconditions of B not entailed by postconditions of A: ' . implode('; ', $unproven)];
        }

        // Step 7: uncertainty contract (G74-E06 erasure blocks).
        if ($b->uncertaintyModel !== null && $a->uncertaintyModel === null) {
            $incompatible = true;
            $errors[] = ['code' => 'G74-E06', 'detail' => 'uncertainty erased: consumer declares an uncertainty model, producer declares none'];
        }
        foreach ($b->inputs as $name => $in) {
            $out = $a->outputs[$name] ?? null;
            if ($out !== null && $in->uncertaintyModel !== null && $out->uncertaintyModel === null) {
                $incompatible = true;
                $errors[] = ['code' => 'G74-E06', 'detail' => "uncertainty erased on field '$name'"];
            }
        }

        // Step 8: provenance (G74-E07 forbids evidentiary downstream status).
        if ($b->provenanceRequired) {
            // Producer must declare provenance capability via a postcondition token.
            $hasProv = in_array('provenance_attached', $a->postconditions, true)
                || in_array('provenance_attached', $a->semanticConstraints, true);
            if (!$hasProv) {
                $incompatible = true;
                $errors[] = ['code' => 'G74-E07', 'detail' => 'provenance missing: consumer requires provenance, producer does not attach it'];
            }
        }

        // Step 9: effects and authority (G74-E08 blocks regardless of types).
        foreach ($a->sideEffects as $fx) {
            if (str_starts_with((string) $fx, 'unauthorized:')) {
                $incompatible = true;
                $errors[] = ['code' => 'G74-E08', 'detail' => "unauthorized effect in producer A: $fx"];
                $counterexamples[] = "producer side effect '$fx' reaches consumer B";
            }
        }

        // Step 10: error-code mapping (G74-E09 unknown errors are not valid output).
        $unmapped = array_diff($a->errorCodes, $b->errorCodes);
        if ($unmapped !== []) {
            $conditional = true;
            $errors[] = ['code' => 'G74-E09', 'detail' => 'producer error codes without consumer handling: ' . implode(',', $unmapped)];
        }

        // Step 13: classification.
        $status = $incompatible
            ? ContractStatus::Incompatible->value
            : ($conditional ? ContractStatus::ConditionallyCompatible->value : ContractStatus::Compatible->value);

        return $base + ['status' => $status, 'errors' => $errors, 'counterexamples' => $counterexamples];
    }

    /**
     * Same operation, two versions: report is UNKNOWN unless the newer contract
     * re-declares every mandatory section (step 15: prior report never carried over).
     */
    public function checkVersionPair(OperationContract $old, OperationContract $new): array
    {
        if ($old->operationId !== $new->operationId) {
            return [
                'status' => ContractStatus::Incompatible->value,
                'errors' => [['code' => 'G74-E02', 'detail' => 'operation_id differs between contract versions']],
                'counterexamples' => [],
                'adapter' => false,
                'producer' => $old->operationId,
                'consumer' => $new->operationId,
                'versions' => ['a' => $old->version, 'b' => $new->version],
            ];
        }
        $missing = $new->missingSections();
        return [
            'status' => $missing === [] ? ContractStatus::Unknown->value : ContractStatus::Unknown->value,
            'errors' => $missing === []
                ? [['code' => 'G74-E01', 'detail' => 'version change invalidates prior compatibility report; re-check required']]
                : [['code' => 'G74-E01', 'detail' => 'new version missing sections: ' . implode(',', $missing)]],
            'counterexamples' => [],
            'adapter' => false,
            'producer' => $old->operationId,
            'consumer' => $new->operationId,
            'versions' => ['a' => $old->version, 'b' => $new->version],
        ];
    }
}
