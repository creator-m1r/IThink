<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaMeaningScenarios.php';

/** Frequency-based hypotheses, never assertions about future events or participant identity. */
final class RitaMeaningPrediction
{
    private RitaMeaningExtraction $reader;

    /**
     * Reuse grounded extraction and an existing scenario memory; do not create another event parser.
     * Condition: meaning KB loaded in world. Source: Fillmore (1982), section 2.
     * Example: new RitaMeaningPrediction($world, $scripts).
     */
    public function __construct(private RitaMemory $world, private RitaMeaningScenarios $scripts)
    {
        $this->reader = new RitaMeaningExtraction($world);
    }

    /**
     * Predict from the real sentence port through the established semantic projection.
     * Condition: one affirmative grounded action. Source: Fillmore (1968), section 3.
     * Example: $predictor->predictText($text).
     */
    public function predictText(string $text): array
    {
        return $this->predict($this->reader->extract($text));
    }

    /**
     * Read an ordered visible history through the existing sentence port, never its hidden successor.
     * Condition: nonempty list of event texts in chronological order; no implicit coreference.
     * Source: Chambers & Jurafsky (2008), section 3; Fillmore (1982), section 2.
     * Example: $predictor->predictTexts([$previousText, $currentText]).
     */
    public function predictTexts(array $texts): array
    {
        if ($texts === [] || !array_is_list($texts)) return $this->unknown('ordered_history_required');
        $history = [];
        foreach ($texts as $step => $text) {
            if (!is_string($text)) return $this->unknown('invalid_text') + ['step' => $step];
            $history[] = $this->reader->extract($text);
        }
        return $this->predictHistory($history);
    }

    /**
     * Retrieve an existing model with its provenance, without reparsing it.
     * Condition: model ID exists in supplied memory. Source: Tulving (1972), Semantic Memory.
     * Example: $predictor->predictMemory($memory, $id).
     */
    public function predictMemory(RitaMeaningMemory $memory, string $id): array
    {
        $stored = $memory->get($id);
        if ($stored === null) return $this->unknown('missing_model');
        $out = $this->predict($stored['model']);
        $out['input_evidence'] = $stored['observations'];
        return $out;
    }

    /**
     * Condition observed scenario positions on the current action and all supplied role fillers.
     * Count each episode position once despite overlapping windows; normalize over observed outcomes.
     * Missing roles include an explicit empty outcome, not an invented mandatory frame element.
     * Condition: no unresolved words, negation, questions or multiple predicates.
     * Source: Schank & Abelson (1977), chapter 3; Chambers & Jurafsky (2008), section 3;
     * Manning, Raghavan & Schuetze (2008), section 13.3 (Dirichlet/add-one predictive estimate).
     * Example: $predictor->predict($model).
     */
    public function predict(array $model): array
    {
        return $this->predictHistory([$model]);
    }

    /**
     * Condition frequencies on a contiguous concept-level history within one supported script.
     * Every supplied event must match; do not back off to the last event when context is absent.
     * Participant identity remains the observed script's evidence, not inferred query coreference.
     * Condition: nonempty ordered list of grounded affirmative single-event meaning/1 models.
     * Source: Schank & Abelson (1977), chapter 3; Chambers & Jurafsky (2008), section 3.
     * Local variant: exact actions and injective role matching, not a learned causal model.
     * Example: $predictor->predictHistory([$previousModel, $currentModel]).
     */
    public function predictHistory(array $history): array
    {
        if ($history === [] || !array_is_list($history)) return $this->unknown('ordered_history_required');
        $profileId = count($history) === 1 ? 'observed' : 'observed_history';
        $profile = $this->world->row('SELECT * FROM rita_meaning_prediction_profile WHERE id=?', [$profileId]);
        if ($profile === null || !is_numeric($profile['alpha']) || (float)$profile['alpha'] <= 0) {
            return $this->unknown('prediction_profile_unavailable');
        }
        $roles = array_column($this->world->rows('SELECT id FROM rita_meaning_role ORDER BY id'), 'id');
        foreach ($history as $step => $event) {
            if (!is_array($event) || !$this->validModel($event, $roles)) {
                return $this->unknown('resolved_asserted_single_event_required') + ['step' => $step];
            }
        }
        $model = $history[count($history) - 1];
        $mined = $this->scripts->mine();
        $episodes = $this->scripts->observations();
        $positions = $successors = $explanations = [];
        foreach ($mined['scenarios'] as $script) {
            foreach ($script['evidence'] as $occurrence) {
                $episode = $episodes[$occurrence['episode']];
                foreach ($script['steps'] as $offset => $step) {
                    if ($step['action'] !== $model['roles']['action'][0]['concept']) continue;
                    $position = $occurrence['start'] + $offset;
                    $observed = $episode['models'][$position];
                    if (!$this->matchesHistory($history, $episode['models'], $position, $offset)) continue;
                    $explanations[$script['id']] = ['steps' => $script['steps'], 'roles' => $script['roles'],
                        'support' => $script['support'], 'frequency' => $script['frequency']];
                    $key = $occurrence['episode'] . ':' . $position;
                    $evidence = ['episode' => $occurrence['episode'], 'origin' => $episode['origin'],
                        'source' => $episode['source'], 'position' => $position,
                         'context_start' => $position - count($history) + 1, 'context_length' => count($history),
                         'episode_ending' => $episode['ending']];
                    $positions[$key]['model'] = $observed;
                    $positions[$key]['episode_end'] = $position === count($episode['models']) - 1;
                    $positions[$key]['evidence'] = $evidence;
                    $positions[$key]['scenarios'][$script['id']] = true;
                    // Only a successor supported by this mined script is eligible.
                    if ($offset + 1 >= count($script['steps'])) continue;
                    $successors[$key]['model'] = $episode['models'][$position + 1];
                    $successors[$key]['evidence'] = $evidence + ['next_position' => $position + 1];
                    $successors[$key]['scenarios'][$script['id']] = true;
                }
            }
        }
        if ($positions === []) return $this->unknown('no_matching_scenario');
        $alpha = (float)$profile['alpha'];
        $events = [];
        foreach ($successors as $case) {
            $template = $this->template($case['model'], $roles);
            $this->countOutcome($events, $template, $case);
        }
        $missing = [];
        foreach ($roles as $role) {
            if (in_array($role, ['action', 'unknown'], true) || ($model['roles'][$role] ?? []) !== []) continue;
            $counts = [];
            foreach ($positions as $case) {
                $concepts = array_column($case['model']['roles'][$role] ?? [], 'concept');
                sort($concepts);
                $this->countOutcome($counts, ['role' => $role, 'concepts' => $concepts,
                    'presence' => $concepts === [] ? 'absent' : 'observed'], $case);
            }
            $missing[$role] = $this->distribution($counts, $alpha);
        }
        $goal = $missing['purpose'] ?? ['status' => 'supplied', 'distribution' => []];
        if (isset($missing['purpose']) && array_filter($goal['distribution'],
            fn($item) => $item['value']['concepts'] !== []) === []) {
            $goal['status'] = 'unknown';
            $goal['reason'] = 'no_explicit_observed_goal';
        }
        return ['format' => 'rita-meaning-prediction/1', 'status' => 'hypothesis',
            'next_models' => $this->distribution($events, $alpha), 'missing_roles' => $missing,
            'episode_boundary' => $this->boundaryDistribution($positions, $successors),
            'goal' => $goal,
            'conditioned_positions' => count($positions), 'context_length' => count($history),
            'alpha' => $alpha, 'scenarios' => $explanations,
            'scope' => $profile['scope'], 'source' => $profile['source'],
            'limitations' => json_decode($profile['limitations'], true, 512, JSON_THROW_ON_ERROR)];
    }

    /**
     * Estimate end versus continuation from actual episode boundaries, not mined window edges.
     * Condition: matched positions deduplicated by episode/position; a nonterminal position
     * counts as continuation only when its successor is supported by the same matched script.
      * Unsupported successors and terminal positions without confirmed completion are excluded
      * explicitly, never mislabeled as episode endings. Censored sources still supply transitions.
     * Source: Schank & Abelson (1977), chapter 3 (episode organization);
      * Manning et al. (2008), section 13.3 (add-alpha estimate on a fixed binary alphabet);
      * Klein & Moeschberger (2003), section 3.2 (right censoring, not survival estimation).
     * Local boundary estimator, not a claim that a finite source proves real-world completion.
     * Example: boundaryDistribution($positions, $successors), via predictTexts($texts).
     */
    private function boundaryDistribution(array $positions, array $successors): array
    {
        $profile = $this->world->row('SELECT * FROM rita_meaning_prediction_profile WHERE id=?', ['episode_boundary']);
        if ($profile === null || !is_numeric($profile['alpha']) || (float)$profile['alpha'] <= 0) {
            return ['status' => 'unknown', 'reason' => 'boundary_profile_unavailable', 'distribution' => []];
        }
        $counts = [];
        // Both mutually exclusive outcomes are defined in advance, including zero observations.
        foreach (['end', 'continue'] as $outcome) {
            $value = ['outcome' => $outcome];
            $counts[json_encode($value, JSON_THROW_ON_ERROR)] = ['value' => $value, 'count' => 0, 'evidence' => []];
        }
        $excluded = [];
        foreach ($positions as $key => $case) {
            if ($case['episode_end']) {
                if ($case['evidence']['episode_ending'] === 'complete') {
                    $this->countOutcome($counts, ['outcome' => 'end'], $case);
                } else {
                    $excluded[] = $case['evidence'] + ['reason' =>
                        $case['evidence']['episode_ending'] === 'right_censored'
                            ? 'right_censored_endpoint' : 'unknown_episode_ending'];
                }
            } elseif (isset($successors[$key])) {
                $this->countOutcome($counts, ['outcome' => 'continue'], $successors[$key]);
            } else {
                $excluded[] = $case['evidence'] + ['reason' => 'unsupported_successor'];
            }
        }
        $total = array_sum(array_column($counts, 'count'));
        $result = $total === 0
            ? ['status' => 'unknown', 'reason' => 'no_eligible_boundary_positions',
                'distribution' => [], 'total' => 0, 'alternatives' => 2]
            : $this->distribution($counts, (float)$profile['alpha']);
        return $result + ['matched_positions' => count($positions), 'excluded_positions' => count($excluded),
            'excluded_evidence' => $excluded, 'scope' => $profile['scope'], 'source' => $profile['source'],
            'limitations' => json_decode($profile['limitations'], true, 512, JSON_THROW_ON_ERROR)];
    }

    /**
     * Align all history events to consecutive positions without crossing a mined script boundary.
     * Condition: position/offset belong to the same supported occurrence; actions match exactly.
     * Source: Chambers & Jurafsky (2008), section 3, restricted contiguous-chain variant.
     * Example: matchesHistory($history, $episodeModels, $position, $offset).
     */
    private function matchesHistory(array $history, array $observations, int $position, int $offset): bool
    {
        $length = count($history);
        if ($offset + 1 < $length) return false;
        $start = $position - $length + 1;
        foreach ($history as $i => $event) {
            $observed = $observations[$start + $i];
            if ($event['roles']['action'][0]['concept'] !== $observed['roles']['action'][0]['concept'] ||
                !$this->matches($event, $observed)) return false;
        }
        return true;
    }

    /**
     * Reject unknown fillers instead of silently treating them as missing roles.
     * Condition: meaning/1 contract and grounded concepts. Source: Fillmore (1982), section 2.
     * Example: validModel($model, $roles).
     */
    private function validModel(array $model, array $roles): bool
    {
        if (($model['format'] ?? null) !== 'rita-meaning/1' || ($model['status'] ?? null) !== 'known' ||
            ($model['unresolved'] ?? null) !== [] || ($model['negation'] ?? null) !== 'no' ||
            ($model['question'] ?? null) !== 'no' || !is_array($model['roles'] ?? null) ||
            !is_array($model['roles']['action'] ?? null) || count($model['roles']['action']) !== 1 ||
            ($model['roles']['unknown'] ?? []) !== []) return false;
        foreach ($model['roles'] as $role => $mentions) {
            if (!in_array($role, $roles, true) || !is_array($mentions) || !array_is_list($mentions)) return false;
            foreach ($mentions as $mention) {
                if (!is_array($mention) || ($mention['status'] ?? null) !== 'known' ||
                    !is_string($mention['concept'] ?? null) ||
                    $this->world->value('SELECT id FROM rita_concept WHERE id=?', [$mention['concept']]) === null) return false;
            }
        }
        return true;
    }

    /**
     * Match supplied fillers injectively, allowing an observed descendant of the queried genus.
     * A concrete cat does not match an observed dog merely because both are animals.
     * Condition: grounded models; an empty current role imposes no restriction.
     * Source: Brachman & Levesque (2004), chapter 9; Fillmore (1982), section 2.
     * Example: matches($current, $observation).
     */
    private function matches(array $current, array $observation): bool
    {
        foreach ($current['roles'] as $role => $mentions) {
            if ($role === 'action' || $mentions === []) continue;
            $observed = $observation['roles'][$role] ?? [];
            if (count($mentions) > count($observed)) return false;
            $edges = [];
            foreach ($mentions as $i => $mention) {
                $edges[$i] = [];
                foreach ($observed as $j => $candidate) {
                    if ($this->reader->isA($candidate['concept'], $mention['concept'])) $edges[$i][] = $j;
                }
            }
            $assigned = [];
            foreach (array_keys($edges) as $i) {
                $seen = [];
                if (!$this->assign($i, $edges, $assigned, $seen)) return false;
            }
        }
        return true;
    }

    /**
     * Find an augmenting path so one observed mention cannot fill two queried mentions.
     * Condition: finite compatibility graph. Source: Kuhn (1955), Hungarian Method, section 2.
     * Example: assign($i, $edges, $assigned, $seen).
     */
    private function assign(int $i, array $edges, array &$assigned, array &$seen): bool
    {
        foreach ($edges[$i] as $j) {
            if (isset($seen[$j])) continue;
            $seen[$j] = true;
            if (!isset($assigned[$j]) || $this->assign($assigned[$j], $edges, $assigned, $seen)) {
                $assigned[$j] = $i;
                return true;
            }
        }
        return false;
    }

    /**
     * Project an observed successor to a concept-level template, stripping token and entity identity.
     * Condition: scenario observation, not an asserted future model. Source: Fillmore (1982), section 2.
     * Example: template($model, $roles).
     */
    private function template(array $model, array $roles): array
    {
        $out = [];
        foreach ($roles as $role) {
            if ($role === 'unknown') continue;
            $out[$role] = array_column($model['roles'][$role] ?? [], 'concept');
            sort($out[$role]);
        }
        return ['format' => 'rita-meaning-template/1', 'roles' => $out,
            'negation' => $model['negation'], 'question' => $model['question']];
    }

    /**
     * Accumulate source-position frequency and all explaining scenario IDs for an outcome.
     * Condition: cases already deduplicated by episode and position.
     * Source: Chambers & Jurafsky (2008), section 3. Example: countOutcome($counts, $value, $case).
     */
    private function countOutcome(array &$counts, array $value, array $case): void
    {
        $key = json_encode($value, JSON_THROW_ON_ERROR);
        if (!isset($counts[$key])) $counts[$key] = ['value' => $value, 'count' => 0, 'evidence' => []];
        $counts[$key]['count']++;
        $counts[$key]['evidence'][] = $case['evidence'] + ['scenarios' => array_keys($case['scenarios'])];
    }

    /**
     * Compute (count+alpha)/(N+alpha*K) over distinct observed alternatives only.
     * Condition: positive alpha; caller supplies a nonempty observed sample. A predefined
     * alphabet may include zero-count outcomes; an empty sample must be rejected by the caller.
     * Source: Manning et al. (2008), section 13.3. Example: distribution($counts, $alpha).
     */
    private function distribution(array $counts, float $alpha): array
    {
        if ($counts === []) return ['status' => 'unknown', 'distribution' => [], 'total' => 0, 'alternatives' => 0];
        $total = array_sum(array_column($counts, 'count'));
        $k = count($counts);
        foreach ($counts as &$item) $item['probability'] = ($item['count'] + $alpha) / ($total + $alpha * $k);
        unset($item);
        $items = array_values($counts);
        usort($items, fn($a, $b) => ($b['count'] <=> $a['count']) ?:
            strcmp(json_encode($a['value'], JSON_THROW_ON_ERROR), json_encode($b['value'], JSON_THROW_ON_ERROR)));
        return ['status' => 'hypothesis', 'distribution' => $items, 'total' => $total,
            'alternatives' => $k, 'alpha' => $alpha];
    }

    /**
     * Preserve lack of knowledge without substituting a generic scenario.
     * Condition: missing evidence or unsupported input. Source: project meaning/1 contract.
     * Example: unknown('no_matching_scenario').
     */
    private function unknown(string $reason): array
    {
        return ['format' => 'rita-meaning-prediction/1', 'status' => 'unknown', 'reason' => $reason,
            'next_models' => ['status' => 'unknown', 'distribution' => []], 'missing_roles' => [],
            'episode_boundary' => ['status' => 'unknown', 'reason' => $reason, 'distribution' => []],
            'goal' => ['status' => 'unknown', 'distribution' => []]];
    }
}
