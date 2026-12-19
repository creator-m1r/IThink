<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;
use JsonException;

/**
 * Evidence-gated, bounded forward chaining over signed propositional facts.
 *
 * The engine never invents source evidence and never uses negation-as-failure.
 * A derivation is admitted only when every premise and the rule itself have
 * at least one evidence record marked VERIFIED by the caller's review process.
 */
final class EvidenceGroundedInferenceEngine
{
    /**
     * @param list<array{id:string,atom:string,polarity:bool,evidence_ids:list<string>}> $facts
     * @param list<array{id:string,premises:list<array{atom:string,polarity:bool}>,conclusion:array{atom:string,polarity:bool},evidence_ids:list<string>}> $rules
     * @param list<array{id:string,status:string,source_type?:string,source_ref?:string,locator?:string}> $evidence
     * @return array<string,mixed>
     */
    public function infer(
        array $facts,
        array $rules,
        array $evidence,
        int $maxRounds = 64,
        int $maxDerivations = 10000
    ): array {
        if ($maxRounds < 1 || $maxDerivations < 1) {
            throw new InvalidArgumentException('Inference bounds must be positive integers');
        }

        $evidenceById = [];
        foreach ($evidence as $record) {
            if (!is_array($record) || !isset($record['id'], $record['status'])) {
                throw new InvalidArgumentException('Evidence record requires id and status');
            }
            $id = $this->requiredString($record['id'], 'evidence id');
            if (isset($evidenceById[$id])) {
                throw new InvalidArgumentException('Duplicate evidence id: ' . $id);
            }
            $status = $this->requiredString($record['status'], 'evidence status');
            if (!in_array($status, ['VERIFIED', 'UNVERIFIED', 'REJECTED', 'DISPUTED'], true)) {
                throw new InvalidArgumentException('Unsupported evidence status: ' . $status);
            }
            $evidenceById[$id] = [
                'id' => $id,
                'status' => $status,
                'source_type' => $record['source_type'] ?? null,
                'source_ref' => $record['source_ref'] ?? null,
                'locator' => $record['locator'] ?? null,
            ];
        }

        ksort($evidenceById, SORT_STRING);

        $factIndex = [];
        $factRecords = [];
        foreach ($facts as $fact) {
            if (!is_array($fact) || !isset($fact['id'], $fact['atom']) || !array_key_exists('polarity', $fact)) {
                throw new InvalidArgumentException('Fact requires id, atom, and Boolean polarity');
            }
            $id = $this->requiredString($fact['id'], 'fact id');
            if (isset($factRecords[$id])) {
                throw new InvalidArgumentException('Duplicate fact id: ' . $id);
            }
            $atom = $this->requiredString($fact['atom'], 'fact atom');
            if (!is_bool($fact['polarity'])) {
                throw new InvalidArgumentException('Fact polarity must be Boolean');
            }
            $evidenceIds = $this->validatedEvidenceIds($fact['evidence_ids'] ?? null, $evidenceById, 'fact ' . $id);
            $verified = $this->verifiedEvidenceIds($evidenceIds, $evidenceById);
            $key = $this->factKey($atom, $fact['polarity']);
            $factRecords[$id] = [
                'fact_id' => $id,
                'atom' => $atom,
                'polarity' => $fact['polarity'],
                'kind' => 'OBSERVED',
                'evidence_ids' => $evidenceIds,
                'verified_evidence_ids' => $verified,
                'admitted' => $verified !== [],
                'support_ids' => [],
            ];
            if ($verified !== []) {
                $factIndex[$key][$id] = true;
            }
        }

        $normalizedRules = [];
        $ruleIds = [];
        foreach ($rules as $rule) {
            if (!is_array($rule) || !isset($rule['id'], $rule['premises'], $rule['conclusion'], $rule['evidence_ids'])) {
                throw new InvalidArgumentException('Rule requires id, premises, conclusion, and evidence_ids');
            }
            $id = $this->requiredString($rule['id'], 'rule id');
            if (isset($ruleIds[$id])) {
                throw new InvalidArgumentException('Duplicate rule id: ' . $id);
            }
            $ruleIds[$id] = true;
            if (!is_array($rule['premises']) || $rule['premises'] === [] || !is_array($rule['conclusion'])) {
                throw new InvalidArgumentException('Rule premises must be non-empty and conclusion must be an object');
            }
            $premises = [];
            foreach ($rule['premises'] as $premise) {
                if (!is_array($premise) || !isset($premise['atom']) || !array_key_exists('polarity', $premise) || !is_bool($premise['polarity'])) {
                    throw new InvalidArgumentException('Each rule premise requires atom and Boolean polarity');
                }
                $premises[] = [
                    'atom' => $this->requiredString($premise['atom'], 'premise atom'),
                    'polarity' => $premise['polarity'],
                ];
            }
            if (!isset($rule['conclusion']['atom']) || !array_key_exists('polarity', $rule['conclusion']) || !is_bool($rule['conclusion']['polarity'])) {
                throw new InvalidArgumentException('Rule conclusion requires atom and Boolean polarity');
            }
            $conclusion = [
                'atom' => $this->requiredString($rule['conclusion']['atom'], 'conclusion atom'),
                'polarity' => $rule['conclusion']['polarity'],
            ];
            $evidenceIds = $this->validatedEvidenceIds($rule['evidence_ids'], $evidenceById, 'rule ' . $id);
            $verified = $this->verifiedEvidenceIds($evidenceIds, $evidenceById);
            usort($premises, static fn(array $a, array $b): int => [$a['atom'], $a['polarity']] <=> [$b['atom'], $b['polarity']]);
            $normalizedRules[$id] = [
                'id' => $id,
                'premises' => $premises,
                'conclusion' => $conclusion,
                'evidence_ids' => $evidenceIds,
                'verified_evidence_ids' => $verified,
                'admitted' => $verified !== [],
            ];
        }
        ksort($normalizedRules, SORT_STRING);
        ksort($factRecords, SORT_STRING);

        $supports = [];
        $derivationCount = 0;
        $round = 0;
        $truncated = false;
        $blockedRules = [];
        foreach ($normalizedRules as $rule) {
            if (!$rule['admitted']) {
                $blockedRules[] = ['rule_id' => $rule['id'], 'reason' => 'NO_VERIFIED_RULE_EVIDENCE'];
            }
        }

        do {
            $round++;
            $newSupportCount = 0;
            foreach ($normalizedRules as $rule) {
                if (!$rule['admitted']) {
                    continue;
                }
                $candidateSets = [];
                $missingPremise = false;
                foreach ($rule['premises'] as $premise) {
                    $key = $this->factKey($premise['atom'], $premise['polarity']);
                    $ids = array_keys($factIndex[$key] ?? []);
                    sort($ids, SORT_STRING);
                    if ($ids === []) {
                        $missingPremise = true;
                        break;
                    }
                    $candidateSets[] = $ids;
                }
                if ($missingPremise) {
                    continue;
                }

                $combinations = [[]];
                $combinationTruncated = false;
                $remainingCombinationBudget = $maxDerivations - $derivationCount;
                foreach ($candidateSets as $candidateIds) {
                    $next = [];
                    foreach ($combinations as $partial) {
                        foreach ($candidateIds as $candidateId) {
                            $expanded = $partial;
                            $expanded[] = $candidateId;
                            $next[] = $expanded;
                            if (count($next) > $remainingCombinationBudget) {
                                $combinationTruncated = true;
                                break 2;
                            }
                        }
                    }
                    $combinations = $next;
                }

                foreach ($combinations as $premiseFactIds) {
                    sort($premiseFactIds, SORT_STRING);
                    $signature = $this->encode([
                        'rule_id' => $rule['id'],
                        'premise_fact_ids' => $premiseFactIds,
                    ]);
                    $supportId = 'SUP-' . hash('sha256', $signature);
                    if (isset($supports[$supportId])) {
                        continue;
                    }
                    if ($derivationCount >= $maxDerivations) {
                        $truncated = true;
                        break 2;
                    }

                    $premiseEvidence = [];
                    foreach ($premiseFactIds as $premiseFactId) {
                        foreach ($factRecords[$premiseFactId]['verified_evidence_ids'] as $evidenceId) {
                            $premiseEvidence[$evidenceId] = true;
                        }
                    }
                    $supportEvidence = array_fill_keys($rule['verified_evidence_ids'], true);
                    $allEvidence = array_keys($premiseEvidence + $supportEvidence);
                    sort($allEvidence, SORT_STRING);
                    $conclusion = $rule['conclusion'];
                    $conclusionKey = $this->factKey($conclusion['atom'], $conclusion['polarity']);
                    $conclusionFactId = 'DER-' . hash('sha256', $this->encode([
                        'atom' => $conclusion['atom'],
                        'polarity' => $conclusion['polarity'],
                    ]));

                    $supports[$supportId] = [
                        'support_id' => $supportId,
                        'derived_fact_id' => $conclusionFactId,
                        'rule_id' => $rule['id'],
                        'premise_fact_ids' => $premiseFactIds,
                        'evidence_ids' => $allEvidence,
                        'round' => $round,
                    ];
                    $derivationCount++;
                    $newSupportCount++;

                    if (!isset($factRecords[$conclusionFactId])) {
                        $factRecords[$conclusionFactId] = [
                            'fact_id' => $conclusionFactId,
                            'atom' => $conclusion['atom'],
                            'polarity' => $conclusion['polarity'],
                            'kind' => 'DERIVED',
                            'evidence_ids' => $allEvidence,
                            'verified_evidence_ids' => $allEvidence,
                            'admitted' => true,
                            'support_ids' => [],
                        ];
                    } else {
                        $mergedEvidence = array_fill_keys($factRecords[$conclusionFactId]['verified_evidence_ids'], true);
                        foreach ($allEvidence as $evidenceId) {
                            $mergedEvidence[$evidenceId] = true;
                        }
                        $mergedEvidence = array_keys($mergedEvidence);
                        sort($mergedEvidence, SORT_STRING);
                        $factRecords[$conclusionFactId]['evidence_ids'] = $mergedEvidence;
                        $factRecords[$conclusionFactId]['verified_evidence_ids'] = $mergedEvidence;
                    }
                    $factRecords[$conclusionFactId]['support_ids'][] = $supportId;
                    $factIndex[$conclusionKey][$conclusionFactId] = true;
                }
                if ($combinationTruncated) {
                    $truncated = true;
                    break;
                }
            }
        } while ($newSupportCount > 0 && $round < $maxRounds && !$truncated);

        if ($newSupportCount > 0 && $round >= $maxRounds) {
            $truncated = true;
        }

        foreach ($factRecords as &$factRecord) {
            $factRecord['support_ids'] = array_values(array_unique($factRecord['support_ids']));
            sort($factRecord['support_ids'], SORT_STRING);
        }
        unset($factRecord);
        ksort($factRecords, SORT_STRING);
        ksort($supports, SORT_STRING);

        $conflicts = [];
        $byAtom = [];
        foreach ($factRecords as $factRecord) {
            if (!$factRecord['admitted']) {
                continue;
            }
            $byAtom[$factRecord['atom']][$factRecord['polarity']][] = $factRecord['fact_id'];
        }
        foreach ($byAtom as $atom => $polarities) {
            if (isset($polarities[true], $polarities[false])) {
                $positive = $polarities[true];
                $negative = $polarities[false];
                sort($positive, SORT_STRING);
                sort($negative, SORT_STRING);
                $conflicts[] = [
                    'atom' => $atom,
                    'positive_fact_ids' => $positive,
                    'negative_fact_ids' => $negative,
                    'status' => 'CONFLICT_UNRESOLVED',
                    'resolution' => null,
                ];
            }
        }

        $status = $truncated ? 'INCOMPLETE_BOUNDED_INFERENCE'
            : ($conflicts !== [] ? 'CONFLICTS_FOUND'
                : 'FIXED_POINT_REACHED');
        return [
            'analysis_contract' => 'ALG-LOGIC-002',
            'analysis_version' => '1.0.0',
            'status' => $status,
            'rounds' => $round,
            'execution_authorized' => false,
            'truth_status' => 'SUPPORTED_DERIVATION_NOT_UNIVERSAL_TRUTH',
            'facts' => array_values($factRecords),
            'supports' => array_values($supports),
            'conflicts' => $conflicts,
            'blocked_rules' => $blockedRules,
            'evidence_registry' => array_values($evidenceById),
            'limits' => ['max_rounds' => $maxRounds, 'max_derivations' => $maxDerivations],
            'limitations' => [
                'VERIFIED is an upstream review assertion; this engine does not authenticate sources or assess their truth.',
                'No rule is applied unless the rule has at least one VERIFIED evidence record.',
                'No observed fact is admitted unless it has at least one VERIFIED evidence record.',
                'No negation-as-failure is used; absence of a fact never implies its negation.',
                'Only exact atom identifier and polarity matches satisfy a premise.',
                'Conflicting positive and negative support is retained and never auto-resolved.',
                'Derivations establish support relative to supplied premises and rules, not universal truth.',
                'The engine does not execute source code, mutate SQL memory, or authorize actions.',
                'Bound exhaustion is explicit and must not be interpreted as a complete fixed point.',
            ],
        ];
    }

    private function validatedEvidenceIds(mixed $ids, array $evidenceById, string $owner): array
    {
        if (!is_array($ids) || $ids === []) {
            throw new InvalidArgumentException($owner . ' requires at least one evidence id');
        }
        $normalized = [];
        foreach ($ids as $id) {
            $id = $this->requiredString($id, 'evidence reference');
            if (!isset($evidenceById[$id])) {
                throw new InvalidArgumentException($owner . ' references unknown evidence: ' . $id);
            }
            $normalized[$id] = true;
        }
        $result = array_keys($normalized);
        sort($result, SORT_STRING);
        return $result;
    }

    private function verifiedEvidenceIds(array $ids, array $evidenceById): array
    {
        $verified = [];
        foreach ($ids as $id) {
            if ($evidenceById[$id]['status'] === 'VERIFIED') {
                $verified[] = $id;
            }
        }
        return $verified;
    }

    private function factKey(string $atom, bool $polarity): string
    {
        return strlen($atom) . ':' . $atom . ':' . ($polarity ? '1' : '0');
    }

    private function encode(array $value): string
    {
        try {
            return json_encode($value, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        } catch (JsonException $error) {
            throw new InvalidArgumentException('Inference data cannot be encoded canonically', 0, $error);
        }
    }

    private function requiredString(mixed $value, string $field): string
    {
        if (!is_string($value) || trim($value) === '') {
            throw new InvalidArgumentException($field . ' must be a non-empty string');
        }
        return $value;
    }
}
