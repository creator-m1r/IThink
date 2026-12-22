<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

use Throwable;

/**
 * AL-261 provider that delegates only to explicitly registered, versioned
 * adapters for existing IThink algorithms.
 *
 * It never substitutes a generic score, invents evidence references, or
 * upgrades a delegated result. AL-261 remains responsible for the final
 * evidence-reference validation and verdict reduction.
 */
final class AlgorithmBackedScientificClaimAssessmentProvider implements ScientificClaimAssessmentProvider
{
    public const VERSION = 'AL-AR04-262-PROVIDER-0.1.0';

    public function __construct(
        private readonly ScientificAssessmentAdapterRegistry $registry
    ) {
    }

    /** @param array<string,mixed> $claim
     *  @param array<string,mixed> $context
     *  @return array<string,mixed>
     */
    public function assessDimension(string $dimension, array $claim, array $context): array
    {
        $adapter = $this->registry->resolve($dimension);
        $descriptor = $this->registry->descriptor($dimension);
        if ($adapter === null || $descriptor === null) {
            return $this->indeterminate(
                'UNBOUND_DIMENSION:' . $dimension,
                '1.0.0',
                ['No existing algorithm adapter is registered for this dimension.']
            );
        }

        $currentKeys = $adapter->requiredContextKeys();
        if (is_array($currentKeys) && array_is_list($currentKeys)) {
            $currentKeys = array_values(array_unique($currentKeys));
            sort($currentKeys, SORT_STRING);
        }
        if ($adapter->algorithmId() !== $descriptor['algorithm_id']
            || $adapter->algorithmVersion() !== $descriptor['algorithm_version']
            || $currentKeys !== $descriptor['required_context_keys']) {
            return $this->indeterminate(
                $descriptor['algorithm_id'],
                $descriptor['algorithm_version'],
                ['Adapter identity or required-input declaration changed after registry construction.']
            );
        }

        $missing = [];
        foreach ($descriptor['required_context_keys'] as $key) {
            if (!array_key_exists($key, $context) || $context[$key] === null) {
                $missing[] = $key;
            }
        }
        if ($missing !== []) {
            return $this->indeterminate(
                $descriptor['algorithm_id'],
                $descriptor['algorithm_version'],
                ['Required adapter inputs are missing: ' . implode(', ', $missing)]
            );
        }

        try {
            $result = $adapter->assess($claim, $context);
        } catch (Throwable $error) {
            return $this->indeterminate(
                $descriptor['algorithm_id'],
                $descriptor['algorithm_version'],
                ['Delegated algorithm raised ' . $error::class . '.']
            );
        }

        if (!is_array($result)) {
            return $this->indeterminate(
                $descriptor['algorithm_id'],
                $descriptor['algorithm_version'],
                ['Delegated algorithm returned a non-array result.']
            );
        }

        if ((array_key_exists('provider_id', $result) && $result['provider_id'] !== $descriptor['algorithm_id'])
            || (array_key_exists('provider_version', $result) && $result['provider_version'] !== $descriptor['algorithm_version'])) {
            return $this->indeterminate(
                $descriptor['algorithm_id'],
                $descriptor['algorithm_version'],
                ['Delegated result identity does not match the registered adapter identity.']
            );
        }

        unset($result['provider_id'], $result['provider_version']);
        $result['provider_id'] = $descriptor['algorithm_id'];
        $result['provider_version'] = $descriptor['algorithm_version'];

        foreach (['findings', 'evidence_refs', 'assumptions', 'limitations'] as $field) {
            if (!isset($result[$field]) || !is_array($result[$field]) || !array_is_list($result[$field])) {
                return $this->indeterminate(
                    $descriptor['algorithm_id'],
                    $descriptor['algorithm_version'],
                    ['Delegated result has invalid or missing list field: ' . $field]
                );
            }
        }
        if (!in_array($result['status'] ?? null, ['PASS', 'CONCERN', 'FAIL', 'INDETERMINATE', 'NOT_APPLICABLE'], true)) {
            return $this->indeterminate(
                $descriptor['algorithm_id'],
                $descriptor['algorithm_version'],
                ['Delegated result has an unsupported status.']
            );
        }

        return $result;
    }

    /** @return array<string,mixed> */
    private function indeterminate(string $id, string $version, array $limitations): array
    {
        return [
            'status' => 'INDETERMINATE',
            'provider_id' => $id,
            'provider_version' => $version,
            'findings' => [],
            'evidence_refs' => [],
            'assumptions' => [],
            'limitations' => $limitations,
        ];
    }
}
