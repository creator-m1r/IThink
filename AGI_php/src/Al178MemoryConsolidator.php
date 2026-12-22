<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-178 — deterministic recurrence candidate generation.
 *
 * This first executable slice consumes already structured episode features and
 * emits reviewable candidates. It does NOT perform semantic extraction, source
 * verification, statistical generalization, SQL persistence, or governance.
 * Domain knowledge remains data; only structural operations are implemented.
 */
final class Al178MemoryConsolidator
{
    public const VERSION = 'AL-178-PHP-0.1.0';

    /**
     * @param array<int,array<string,mixed>> $episodes
     * @return array<string,mixed>
     */
    public function generateCandidates(
        array $episodes,
        string $runId,
        int $minimumSupportingEpisodes = 3
    ): array {
        if (trim($runId) === '') {
            throw new \InvalidArgumentException('runId must be non-empty');
        }
        if ($minimumSupportingEpisodes < 2) {
            throw new \InvalidArgumentException('minimumSupportingEpisodes must be >= 2');
        }

        $episodeIds = [];
        $groups = [];
        $excluded = [];
        $unknown = [];

        foreach ($episodes as $episodeIndex => $episode) {
            if (!is_array($episode)) {
                throw new \InvalidArgumentException('Episode at index ' . $episodeIndex . ' must be an array');
            }
            foreach (['episode_id', 'features'] as $required) {
                if (!array_key_exists($required, $episode)) {
                    throw new \InvalidArgumentException('Episode missing required field: ' . $required);
                }
            }

            $episodeId = $episode['episode_id'];
            if (!is_string($episodeId) || trim($episodeId) === '') {
                throw new \InvalidArgumentException('episode_id must be non-empty text');
            }
            if (isset($episodeIds[$episodeId])) {
                throw new \InvalidArgumentException('Duplicate episode_id: ' . $episodeId);
            }
            $episodeIds[$episodeId] = true;

            if (!is_array($episode['features'])) {
                throw new \InvalidArgumentException('Episode features must be an array');
            }

            foreach ($episode['features'] as $featureIndex => $feature) {
                if (!is_array($feature)) {
                    throw new \InvalidArgumentException('Feature must be an array');
                }
                foreach (['feature_type', 'value', 'polarity', 'source_refs'] as $required) {
                    if (!array_key_exists($required, $feature)) {
                        throw new \InvalidArgumentException('Feature missing required field: ' . $required);
                    }
                }

                $type = $feature['feature_type'];
                $value = $feature['value'];
                $polarity = $feature['polarity'];
                $sourceRefs = $feature['source_refs'];

                if (!is_string($type) || trim($type) === '') {
                    throw new \InvalidArgumentException('feature_type must be non-empty text');
                }
                if (!is_string($polarity) || !in_array($polarity, ['SUPPORTS', 'COUNTEREXAMPLE', 'UNKNOWN'], true)) {
                    throw new \InvalidArgumentException('Unsupported feature polarity');
                }
                if (!is_array($sourceRefs)) {
                    throw new \InvalidArgumentException('source_refs must be an array');
                }

                $featureRef = [
                    'episode_id' => $episodeId,
                    'feature_index' => $featureIndex,
                    'source_refs' => array_values($sourceRefs),
                    'source_independence_group' => $feature['source_independence_group'] ?? null,
                    'context' => is_array($episode['context'] ?? null) ? $episode['context'] : [],
                ];

                if ($polarity === 'UNKNOWN') {
                    $unknown[] = $featureRef + ['reason' => 'FEATURE_EXPLICITLY_UNKNOWN'];
                    continue;
                }

                if ($sourceRefs === []) {
                    $excluded[] = $featureRef + ['reason' => 'MISSING_SOURCE_PROVENANCE'];
                    continue;
                }

                $scope = is_array($feature['applicability_scope'] ?? null)
                    ? $feature['applicability_scope']
                    : (is_array($episode['applicability_scope'] ?? null) ? $episode['applicability_scope'] : []);

                $signature = self::canonicalJson([
                    'feature_type' => $type,
                    'value' => $value,
                    'applicability_scope' => $scope,
                ]);
                $groupKey = hash('sha256', $signature);

                if (!isset($groups[$groupKey])) {
                    $groups[$groupKey] = [
                        'signature' => $signature,
                        'feature_type' => $type,
                        'value' => $value,
                        'applicability_scope' => $scope,
                        'supporting' => [],
                        'counterexamples' => [],
                    ];
                }

                $entry = $featureRef + [
                    'polarity' => $polarity,
                    'applicability_scope' => $scope,
                ];
                if ($polarity === 'SUPPORTS') {
                    $groups[$groupKey]['supporting'][$episodeId] = $entry;
                } else {
                    $groups[$groupKey]['counterexamples'][$episodeId] = $entry;
                }
            }
        }

        $candidates = [];
        foreach ($groups as $groupKey => $group) {
            $supporting = array_values($group['supporting']);
            $counterexamples = array_values($group['counterexamples']);
            if (count($supporting) < $minimumSupportingEpisodes) {
                continue;
            }

            $independentGroups = [];
            $unknownIndependence = [];
            foreach ($supporting as $item) {
                $sourceGroup = $item['source_independence_group'];
                if (is_string($sourceGroup) && trim($sourceGroup) !== '') {
                    $independentGroups[$sourceGroup] = true;
                } else {
                    $unknownIndependence[] = $item['episode_id'];
                }
            }

            $status = 'REPLICATION_PENDING';
            if ($counterexamples !== []) {
                $status = 'COUNTEREXAMPLE_CONFLICT';
            } elseif (count($independentGroups) >= 2 && $unknownIndependence === []) {
                $status = 'CANDIDATE_FOR_VALIDATION';
            }

            $candidateId = 'AL178-' . substr(hash('sha256', $runId . '|' . $groupKey), 0, 20);
            $candidates[] = [
                'candidate_id' => $candidateId,
                'algorithm_version' => self::VERSION,
                'status' => $status,
                'feature_signature' => [
                    'feature_type' => $group['feature_type'],
                    'value' => $group['value'],
                    'applicability_scope' => $group['applicability_scope'],
                ],
                'supporting_episode_ids' => array_values(array_map(
                    static fn(array $item): string => $item['episode_id'],
                    $supporting
                )),
                'counterexample_episode_ids' => array_values(array_map(
                    static fn(array $item): string => $item['episode_id'],
                    $counterexamples
                )),
                'supporting_evidence' => $supporting,
                'counterexample_evidence' => $counterexamples,
                'independent_source_groups' => array_keys($independentGroups),
                'episodes_with_unknown_source_independence' => $unknownIndependence,
                'unknown_features' => array_values(array_filter(
                    $unknown,
                    static fn(array $item): bool => $item['feature_index'] !== null
                )),
                'support_count' => count($supporting),
                'counterexample_count' => count($counterexamples),
                'independent_source_group_count' => count($independentGroups),
                'derivation' => [
                    'operation' => 'EXACT_TYPED_FEATURE_RECURRENCE',
                    'run_id' => $runId,
                    'signature_sha256' => $groupKey,
                    'minimum_supporting_episodes' => $minimumSupportingEpisodes,
                    'truth_probability' => null,
                    'admission_performed' => false,
                ],
            ];
        }

        usort($candidates, static function (array $left, array $right): int {
            return strcmp($left['candidate_id'], $right['candidate_id']);
        });

        return [
            'run_id' => $runId,
            'algorithm_version' => self::VERSION,
            'status' => 'CANDIDATES_ONLY',
            'candidate_count' => count($candidates),
            'candidates' => $candidates,
            'excluded_features' => $excluded,
            'unknown_features' => $unknown,
            'input_episode_count' => count($episodeIds),
            'invariants' => [
                'source_episodes_mutated' => false,
                'canonical_knowledge_changed' => false,
                'truth_probability_inferred' => false,
                'counterexamples_preserved' => true,
                'unknowns_preserved' => true,
            ],
        ];
    }

    private static function canonicalJson(mixed $value): string
    {
        $normalized = self::normalizeForCanonicalEncoding($value);
        $json = json_encode(
            $normalized,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION | JSON_THROW_ON_ERROR
        );
        return $json;
    }

    private static function normalizeForCanonicalEncoding(mixed $value): mixed
    {
        if (!is_array($value)) {
            return $value;
        }
        if (!array_is_list($value)) {
            ksort($value, SORT_STRING);
        }
        foreach ($value as $key => $nested) {
            $value[$key] = self::normalizeForCanonicalEncoding($nested);
        }
        return $value;
    }
}
