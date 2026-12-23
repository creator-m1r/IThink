<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\FrontalLobe;

use InvalidArgumentException;

/**
 * Deterministic prioritization of knowledge gaps into candidate questions.
 *
 * The planner consumes explicit concept slots and relations; missing slots,
 * sparse architecture, unknown purpose or motive, and unclear fragments become
 * structured gap candidates. It never performs external lookup, never invents
 * facts and never promotes a question into a verified answer.
 */
final class KnowledgeGapQuestionPlanner
{
    public const FORMAT = 'ithink-knowledge-gap-question-plan/1';

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function plan(array $input): array
    {
        $concepts = $input['concepts'] ?? [];
        if (!is_array($concepts) || !array_is_list($concepts)) {
            throw new InvalidArgumentException('concepts must be a list.');
        }
        $unclear = $input['unclear'] ?? [];
        if (!is_array($unclear) || !array_is_list($unclear)) {
            throw new InvalidArgumentException('unclear must be a list.');
        }
        $limit = $input['limit'] ?? 3;
        if (!is_int($limit) || $limit < 1 || $limit > 1000) {
            throw new InvalidArgumentException('limit must be an integer in 1..1000.');
        }
        $config = self::resolveConfig(is_array($input['config'] ?? null) ? $input['config'] : []);
        $templates = $input['templates'] ?? [];
        if (!is_array($templates)) {
            throw new InvalidArgumentException('templates must be an array.');
        }

        $candidates = [];
        foreach ($concepts as $index => $concept) {
            if (!is_array($concept)) {
                throw new InvalidArgumentException('Concept at index ' . $index . ' must be an array.');
            }
            $conceptId = $concept['concept_id'] ?? null;
            if (!is_string($conceptId) || trim($conceptId) === '') {
                throw new InvalidArgumentException('Concept requires non-empty concept_id at index ' . $index . '.');
            }
            $label = isset($concept['label']) && is_string($concept['label']) && trim($concept['label']) !== ''
                ? $concept['label']
                : $conceptId;
            $relationCount = $concept['relation_count'] ?? 0;
            if (!is_int($relationCount) || $relationCount < 0) {
                throw new InvalidArgumentException('Concept relation_count must be a non-negative integer: ' . $conceptId);
            }

            $slotInfo = self::resolveSlots($concept, $conceptId);
            $filledRatio = $slotInfo['total'] === 0
                ? 1.0
                : $slotInfo['filled'] / $slotInfo['total'];
            $relationCoverage = min(1.0, $relationCount / $config['relation_scale']);
            $poverty = round(
                (1.0 - $filledRatio) * $config['field_weight']
                + (1.0 - $relationCoverage) * $config['architecture_weight'],
                6
            );

            $base = [
                'concept_id' => $conceptId,
                'label' => $label,
                'poverty' => $poverty,
                'origin' => 'EXPLICIT_CONCEPT_GAP_CANDIDATE',
            ];

            if ($slotInfo['empty_slots'] !== []) {
                $slot = $slotInfo['empty_slots'][0];
                $templateKey = isset($slot['rel']) && is_string($slot['rel']) && trim($slot['rel']) !== ''
                    ? 'field:' . $slot['rel']
                    : 'field';
                $candidates[] = $base + [
                    'gap' => 'field',
                    'score' => $poverty,
                    'slot' => $slot['slot'],
                    'rel' => $slot['rel'],
                    'range' => $slot['range'],
                    'template_key' => $templateKey,
                    'fallback_template_key' => 'field',
                ];
            }
            if ($relationCount < $config['arch_threshold']) {
                $candidates[] = $base + [
                    'gap' => 'arch',
                    'score' => round($poverty + $config['arch_priority_bonus'], 6),
                    'slot' => null,
                    'rel' => null,
                    'range' => null,
                    'template_key' => 'arch',
                    'fallback_template_key' => null,
                ];
            }
            if (($concept['is_artifact'] ?? false) === true && ($concept['purpose_known'] ?? false) !== true) {
                $candidates[] = $base + [
                    'gap' => 'purpose',
                    'score' => $poverty,
                    'slot' => null,
                    'rel' => 'used_for',
                    'range' => 'artifact-purpose',
                    'template_key' => 'purpose',
                    'fallback_template_key' => null,
                ];
            }
            if (($concept['has_actions'] ?? false) === true && ($concept['motive_known'] ?? false) !== true) {
                $candidates[] = $base + [
                    'gap' => 'motive',
                    'score' => round($poverty * $config['motive_weight'], 6),
                    'slot' => null,
                    'rel' => null,
                    'range' => null,
                    'template_key' => 'motive',
                    'fallback_template_key' => null,
                ];
            }
        }

        foreach ($unclear as $index => $fragment) {
            if (is_array($fragment)) {
                $text = $fragment['text'] ?? $fragment['question'] ?? null;
            } else {
                $text = $fragment;
            }
            if (!is_string($text) || trim($text) === '') {
                throw new InvalidArgumentException('Unclear fragment at index ' . $index . ' must contain non-empty text.');
            }
            $candidates[] = [
                'concept_id' => null,
                'label' => trim($text),
                'gap' => 'unclear',
                'poverty' => $config['unclear_poverty'],
                'score' => $config['unclear_poverty'],
                'slot' => null,
                'rel' => null,
                'range' => null,
                'template_key' => 'unclear',
                'fallback_template_key' => null,
                'origin' => 'UNCLARIFIED_INPUT_CANDIDATE',
            ];
        }

        $gapOrder = ['field' => 0, 'arch' => 1, 'purpose' => 2, 'motive' => 3, 'unclear' => 4];
        $totalCandidates = count($candidates);
        usort($candidates, static function (array $a, array $b) use ($gapOrder): int {
            return [
                $b['score'],
                $gapOrder[$a['gap']] ?? 99,
                (string) ($a['concept_id'] ?? ''),
                (string) ($a['template_key'] ?? ''),
            ] <=> [
                $a['score'],
                $gapOrder[$b['gap']] ?? 99,
                (string) ($b['concept_id'] ?? ''),
                (string) ($b['template_key'] ?? ''),
            ];
        });

        $seenConcepts = [];
        $questions = [];
        $skippedForLimit = 0;
        foreach ($candidates as $candidate) {
            $dedupeKey = $candidate['concept_id'] ?? '__unclear__';
            if (isset($seenConcepts[$dedupeKey])) {
                continue;
            }
            $seenConcepts[$dedupeKey] = true;
            if (count($questions) >= $limit) {
                $skippedForLimit++;
                continue;
            }
            $templateKey = $candidate['template_key'];
            $template = self::resolveTemplate($templates, $templateKey, $candidate['fallback_template_key']);
            $questionText = null;
            if ($template !== null) {
                $questionText = str_replace(['%s', '{label}'], $candidate['label'], $template);
            }
            $questions[] = [
                'rank' => count($questions) + 1,
                'concept_id' => $candidate['concept_id'],
                'label' => $candidate['label'],
                'gap' => $candidate['gap'],
                'poverty' => $candidate['poverty'],
                'priority_score' => $candidate['score'],
                'slot' => $candidate['slot'],
                'rel' => $candidate['rel'],
                'range' => $candidate['range'],
                'template_key' => $templateKey,
                'question' => $questionText,
                'origin' => $candidate['origin'],
                'status' => 'QUESTION_CANDIDATE_ONLY',
            ];
        }

        return [
            'format' => self::FORMAT,
            'status' => 'PLANNED_CANDIDATES_ONLY',
            'concept_count' => count($concepts),
            'unclear_count' => count($unclear),
            'total_candidate_gaps' => $totalCandidates,
            'selected_count' => count($questions),
            'skipped_after_limit' => $skippedForLimit,
            'limit' => $limit,
            'one_question_per_concept' => true,
            'config' => $config,
            'questions' => $questions,
            'external_lookup_performed' => false,
            'truth_inference_performed' => false,
            'input_mutated' => false,
        ];
    }

    /** @return array{total:int,filled:int,empty_slots:list<array{slot:string,rel:?string,range:mixed}>} */
    private static function resolveSlots(array $concept, string $conceptId): array
    {
        if (isset($concept['slots'])) {
            if (!is_array($concept['slots']) || !array_is_list($concept['slots'])) {
                throw new InvalidArgumentException('slots must be a list: ' . $conceptId);
            }
            $empty = [];
            $filled = 0;
            $seen = [];
            foreach ($concept['slots'] as $index => $slot) {
                if (!is_array($slot) || !isset($slot['slot']) || !is_string($slot['slot']) || trim($slot['slot']) === '') {
                    throw new InvalidArgumentException('Slot at index ' . $index . ' requires non-empty slot name: ' . $conceptId);
                }
                if (isset($seen[$slot['slot']])) {
                    throw new InvalidArgumentException('Duplicate slot name "' . $slot['slot'] . '" for ' . $conceptId);
                }
                $seen[$slot['slot']] = true;
                if (($slot['filled'] ?? false) === true) {
                    $filled++;
                } else {
                    $empty[] = [
                        'slot' => $slot['slot'],
                        'rel' => isset($slot['rel']) && is_string($slot['rel']) ? $slot['rel'] : null,
                        'range' => $slot['range'] ?? null,
                    ];
                }
            }
            return ['total' => count($concept['slots']), 'filled' => $filled, 'empty_slots' => $empty];
        }
        $total = $concept['slots_total'] ?? 0;
        $filled = $concept['slots_filled'] ?? 0;
        if (!is_int($total) || $total < 0 || !is_int($filled) || $filled < 0 || $filled > $total) {
            throw new InvalidArgumentException('slots_total/slots_filled must be integers with 0 <= filled <= total: ' . $conceptId);
        }
        $empty = [];
        if ($filled < $total) {
            $empty[] = ['slot' => 'unspecified_slot', 'rel' => null, 'range' => null];
        }
        return ['total' => $total, 'filled' => $filled, 'empty_slots' => $empty];
    }

    /**
     * @param array<string,mixed> $overrides
     * @return array<string,float|int>
     */
    private static function resolveConfig(array $overrides): array
    {
        $config = [
            'field_weight' => 0.6,
            'architecture_weight' => 0.4,
            'relation_scale' => 6,
            'arch_threshold' => 3,
            'arch_priority_bonus' => 0.05,
            'motive_weight' => 0.9,
            'unclear_poverty' => 0.5,
        ];
        foreach ($overrides as $key => $value) {
            if (!array_key_exists($key, $config)) {
                throw new InvalidArgumentException('Unknown gap planner config key: ' . $key);
            }
            if (!is_int($value) && !is_float($value)) {
                throw new InvalidArgumentException('Gap planner config value must be numeric: ' . $key);
            }
            if (in_array($key, ['relation_scale', 'arch_threshold'], true) && $value <= 0) {
                throw new InvalidArgumentException('Gap planner config value must be positive: ' . $key);
            }
            if ($key !== 'arch_threshold' && $key !== 'relation_scale' && $value < 0) {
                throw new InvalidArgumentException('Gap planner config value must be non-negative: ' . $key);
            }
            $config[$key] = $value;
        }
        return $config;
    }

    /** @param array<string,mixed> $templates */
    private static function resolveTemplate(array $templates, string $key, ?string $fallback): ?string
    {
        foreach ([$key, $fallback] as $candidate) {
            if ($candidate !== null && isset($templates[$candidate]) && is_string($templates[$candidate]) && trim($templates[$candidate]) !== '') {
                return $templates[$candidate];
            }
        }
        return null;
    }
}
