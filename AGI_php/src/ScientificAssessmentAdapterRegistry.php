<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

use InvalidArgumentException;

/**
 * Immutable in-memory registry of adapters to existing scientific algorithms.
 *
 * The registry does not infer that an algorithm is suitable merely because
 * it exists. An explicit dimension binding and version-pinned adapter are
 * required. Missing bindings remain missing; they are never replaced by a
 * generic model or heuristic.
 */
final class ScientificAssessmentAdapterRegistry
{
    public const VERSION = 'AL-AR04-262-REGISTRY-0.1.0';

    public const DIMENSIONS = [
        'claim_operationalization',
        'provenance_and_protocol_fidelity',
        'measurement_validity_and_uncertainty',
        'sampling_and_selection',
        'statistical_inference_and_robustness',
        'causal_identification',
        'competing_explanations_and_falsifiers',
        'cross_study_evidence_and_independence',
        'replication_and_reproducibility_scope',
        'applicability_and_transportability',
    ];

    /** @var array<string,ScientificAssessmentAlgorithmAdapter> */
    private array $adapters;

    /** @var array<string,array{algorithm_id:string,algorithm_version:string,required_context_keys:list<string>}> */
    private array $descriptors;

    /** @param array<string,ScientificAssessmentAlgorithmAdapter> $adapters Dimension => adapter */
    public function __construct(array $adapters)
    {
        foreach ($adapters as $dimension => $adapter) {
            if (!in_array($dimension, self::DIMENSIONS, true)) {
                throw new InvalidArgumentException('Unsupported AL-261 assessment dimension: ' . (string) $dimension);
            }
            if (!$adapter instanceof ScientificAssessmentAlgorithmAdapter) {
                throw new InvalidArgumentException('Adapter must implement ScientificAssessmentAlgorithmAdapter: ' . $dimension);
            }
            $id = trim($adapter->algorithmId());
            $version = trim($adapter->algorithmVersion());
            if ($id === '' || $version === '') {
                throw new InvalidArgumentException('Adapter algorithm identity and version are mandatory: ' . $dimension);
            }
            $required = $adapter->requiredContextKeys();
            if (!array_is_list($required)) {
                throw new InvalidArgumentException('Adapter required context keys must be a list: ' . $dimension);
            }
            foreach ($required as $key) {
                if (!is_string($key) || trim($key) === '') {
                    throw new InvalidArgumentException('Adapter context key must be a non-empty string: ' . $dimension);
                }
            }
        }
        $this->adapters = $adapters;
        $this->descriptors = [];
        foreach ($adapters as $dimension => $adapter) {
            $keys = array_values(array_unique($adapter->requiredContextKeys()));
            sort($keys, SORT_STRING);
            $this->descriptors[$dimension] = [
                'algorithm_id' => $adapter->algorithmId(),
                'algorithm_version' => $adapter->algorithmVersion(),
                'required_context_keys' => $keys,
            ];
        }
        ksort($this->adapters, SORT_STRING);
        ksort($this->descriptors, SORT_STRING);
    }

    public function resolve(string $dimension): ?ScientificAssessmentAlgorithmAdapter
    {
        return $this->adapters[$dimension] ?? null;
    }

    /** @return array{algorithm_id:string,algorithm_version:string,required_context_keys:list<string>}|null */
    public function descriptor(string $dimension): ?array
    {
        return $this->descriptors[$dimension] ?? null;
    }

    /** @return array<string,array{algorithm_id:string,algorithm_version:string,required_context_keys:list<string>}> */
    public function manifest(): array
    {
        return $this->descriptors;
    }

    /** @return list<string> */
    public function missingDimensions(): array
    {
        return array_values(array_diff(self::DIMENSIONS, array_keys($this->adapters)));
    }
}
