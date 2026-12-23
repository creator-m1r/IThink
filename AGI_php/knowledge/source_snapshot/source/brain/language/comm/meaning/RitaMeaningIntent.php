<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaMeaningMemory.php';
require_once __DIR__ . '/RitaMeaningSimilarity.php';
require_once __DIR__ . '/RitaMeaningScenarios.php';

/** Conditional meaning hypotheses, not facts, commands or writes to world memory. */
final class RitaMeaningIntent
{
    public function __construct(
        private RitaMemory $world,
        private RitaMeaningMemory $memory,
        private ?RitaMeaningScenarios $scripts = null
    ) {}

    /**
     * Reuse the sentence port; an optional previous model restricts the scenario context.
     * Condition: deployed meaning KB. Source: Fillmore (1968), section 3.
     * Example: $intent->guessText($text, $previousModel).
     */
    public function guessText(string $text, ?array $previous = null): array
    {
        return $this->guess((new RitaMeaningExtraction($this->world))->extract($text), $previous);
    }

    /**
     * Rank observed models by role similarity on supplied roles, then estimate their frequencies.
     * Condition: grounded single-event or missing-action input; unknown fillers are not omissions.
     * Source: Fillmore (1982), section 2; Manning et al. (2008), section 13.3.
     * Local rule: nearest positive similarity cohort, symmetric Dirichlet smoothing including
     * one unobserved outcome. Similarity is NOT a likelihood or a calibrated truth probability.
     * Example: $intent->guess($partialModel).
     */
    public function guess(array $model, ?array $previous = null): array
    {
        $p = $this->world->row("SELECT * FROM rita_meaning_intent_profile WHERE id='nearest'");
        $roles = array_column($this->world->rows('SELECT id FROM rita_meaning_role ORDER BY id'), 'id');
        if ($p === null || !is_numeric($p['alpha']) || (float)$p['alpha'] <= 0 ||
            !is_numeric($p['wrong_loss']) || (float)$p['wrong_loss'] <= 0 ||
            !is_numeric($p['ask_loss']) || (float)$p['ask_loss'] <= 0 ||
            (float)$p['ask_loss'] >= (float)$p['wrong_loss']) return $this->unknown('invalid_profile');
        if (!$this->valid($model, $roles, true)) return $this->unknown('unresolved_or_invalid_input');
        $metric = new RitaMeaningSimilarity($this->world);
        $pool = $this->memory->models();
        if ($previous !== null) {
            if ($this->scripts === null || !$this->valid($previous, $roles, false)) {
                return $this->unknown('resolved_scenario_context_required');
            }
            // A supplied context is a restriction, never silently ignored in favor of global memory.
            $pool = $this->scenarioCandidates($previous, $metric);
        }
        $nearest = [];
        $best = 0.0;
        foreach ($pool as $stored) {
            $candidate = $stored['model'];
            if (!$this->valid($candidate, $roles, false)) continue;
            $left = $model;
            $right = $candidate;
            // Missing roles are variables, not mismatches. Supplied roles still use full matching.
            foreach ($roles as $role) {
                if ($role === 'action' || ($model['roles'][$role] ?? []) !== []) continue;
                $right['roles'][$role] = [];
            }
            if (($left['roles']['action'] ?? []) === []) $left['roles']['action'] = $right['roles']['action'];
            $left['status'] = 'known';
            $left['unresolved'] = [];
            $comparison = $metric->compare($left, $right);
            $score = $comparison['score'] ?? null;
            if ($score === null || $score <= 0 || $score < $best) continue;
            if ($score > $best) { $nearest = []; $best = $score; }
            $value = $this->template($candidate, $roles);
            // An analogy may fill gaps but must never replace an explicitly supplied meaning.
            foreach ($model['roles'] as $role => $mentions) {
                if ($mentions === []) continue;
                $value['roles'][$role] = array_column($mentions, 'concept');
                sort($value['roles'][$role]);
            }
            $key = json_encode($value, JSON_THROW_ON_ERROR);
            $nearest[$key] ??= ['value' => $value, 'count' => 0, 'evidence' => []];
            $nearest[$key]['count'] += $stored['encounters'];
            $nearest[$key]['evidence'][] = ['id' => $stored['id'], 'observations' => $stored['observations']];
        }
        if ($nearest === []) return $this->unknown('no_compatible_model');
        $total = array_sum(array_column($nearest, 'count'));
        $alpha = (float)$p['alpha'];
        $denominator = $total + $alpha * (count($nearest) + 1);
        foreach ($nearest as &$item) $item['probability'] = ($item['count'] + $alpha) / $denominator;
        unset($item);
        $items = array_values($nearest);
        usort($items, fn($a, $b) => ($b['count'] <=> $a['count']) ?:
            strcmp(json_encode($a['value']), json_encode($b['value'])));
        $threshold = 1 - (float)$p['ask_loss'] / (float)$p['wrong_loss'];
        $accepted = $items[0]['probability'] > $threshold &&
            (count($items) === 1 || $items[0]['count'] > $items[1]['count']);
        $options = array_slice($items, 0, 3);
        foreach ($options as &$option) $option['label'] = $this->label($option['value'], $p);
        unset($option);
        $labels = array_column($options, 'label');
        if (count($labels) < 2) $labels[] = $p['other_label'];
        $reply = str_replace('{meaning}', $options[0]['label'], $p['guess_text']);
        if (!$accepted) $reply = str_replace('{options}', implode($p['option_separator'], $labels), $p['ask_text']);
        return ['format' => 'rita-meaning-intent/1', 'status' => $accepted ? 'hypothesis' : 'clarify',
            'assumed' => $accepted, 'reply' => $reply, 'completion' => $accepted ? $items[0]['value'] : null,
            'options' => $options, 'candidates' => $items, 'confidence' => $items[0]['probability'],
            'unseen_probability' => $alpha / $denominator, 'threshold' => $threshold,
            'total' => $total, 'alternatives' => count($items), 'alpha' => $alpha,
            'similarity' => $best, 'scope' => $previous === null ? 'nearest_memory_models' : 'nearest_scenario_successors',
            'source' => $p['source'], 'input' => $model];
    }

    /**
     * Deduplicate supported script successors by episode position after an exact previous meaning.
     * Condition: valid previous model; no participant identity is transferred into the completion.
     * Source: Schank & Abelson (1977), chapter 3; Chambers & Jurafsky (2008), section 3.
     * Example: scenarioCandidates($previous, $metric).
     */
    private function scenarioCandidates(array $previous, RitaMeaningSimilarity $metric): array
    {
        $mined = $this->scripts->mine();
        $episodes = $this->scripts->observations();
        $pool = [];
        foreach ($mined['scenarios'] as $script) foreach ($script['evidence'] as $occurrence) {
            $episode = $episodes[$occurrence['episode']];
            for ($offset = 0; $offset + 1 < count($script['steps']); $offset++) {
                $position = $occurrence['start'] + $offset;
                $comparison = $metric->compare($previous, $episode['models'][$position]);
                if (($comparison['score'] ?? null) !== 1.0) continue;
                $id = $occurrence['episode'] . ':' . ($position + 1);
                $pool[$id] = ['id' => $id, 'model' => $episode['models'][$position + 1], 'encounters' => 1,
                    'observations' => [['kind' => $episode['origin'], 'source_ref' => $episode['source'],
                        'position' => $position + 1, 'scenario' => $script['id']]]];
            }
        }
        return array_values($pool);
    }

    /**
     * Validate grounded supplied roles; only an explicit missing-action gap may be completed.
     * Condition: existing role and concept containers. Source: Fillmore (1982), section 2.
     * Example: valid($model, $roles, true).
     */
    private function valid(array $model, array $roles, bool $partial): bool
    {
        if (($model['format'] ?? null) !== 'rita-meaning/1' ||
            !in_array($model['status'] ?? null, $partial ? ['known', 'partial'] : ['known'], true) ||
            !is_array($model['roles'] ?? null) || !is_array($model['unresolved'] ?? null) ||
            !in_array($model['negation'] ?? null, ['yes', 'no'], true) ||
            !in_array($model['question'] ?? null, ['yes', 'no'], true) ||
            ($model['roles']['unknown'] ?? []) !== []) return false;
        foreach ($model['unresolved'] as $gap) {
            if (!$partial || !is_array($gap) || ($gap['reason'] ?? null) !== 'missing_action' ||
                ($model['roles']['action'] ?? []) !== []) return false;
        }
        $mentionsCount = 0;
        foreach ($model['roles'] as $role => $mentions) {
            if (!in_array($role, $roles, true) || !is_array($mentions) || !array_is_list($mentions)) return false;
            foreach ($mentions as $mention) {
                if (!is_array($mention) || ($mention['status'] ?? null) !== 'known' ||
                    !is_string($mention['concept'] ?? null) ||
                    $this->world->value('SELECT id FROM rita_concept WHERE id=?', [$mention['concept']]) === null) return false;
                $mentionsCount++;
            }
        }
        $actions = count($model['roles']['action'] ?? []);
        return $mentionsCount > 0 && ($partial ? $actions <= 1 : $actions === 1);
    }

    /**
     * Strip parse positions and identity, retaining observed role concept multisets and polarity.
     * Condition: valid model. Source: Fillmore (1982), section 2.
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
     * Render a role-labelled meaning, not a fabricated natural-language assertion.
     * Condition: labels and concept names come from SQL. Source: FrameNet Book (2016), Frame Elements.
     * Example: label($template, $profile).
     */
    private function label(array $template, array $profile): string
    {
        $labels = json_decode($profile['role_labels'], true, 512, JSON_THROW_ON_ERROR);
        $parts = [];
        foreach ($template['roles'] as $role => $concepts) {
            if ($concepts === []) continue;
            $names = [];
            foreach ($concepts as $id) {
                $row = $this->world->row('SELECT head,mods,tail FROM rita_concept WHERE id=?', [$id]);
                $names[] = trim(implode(' ', array_filter([$row['mods'], $row['head'], $row['tail']], fn($s) => $s !== '')));
            }
            $parts[] = $labels[$role] . $profile['label_separator'] . implode($profile['list_separator'], $names);
        }
        $parts[] = $labels['negation'] . $profile['label_separator'] . $labels[$template['negation']];
        $parts[] = $labels['question'] . $profile['label_separator'] . $labels[$template['question']];
        return implode($profile['part_separator'], $parts);
    }

    /**
     * Preserve unsupported meaning as unknown; do not turn an unknown word into a missing slot.
     * Condition: no usable evidence. Source: local meaning/1 contract.
     * Example: unknown('no_compatible_model').
     */
    private function unknown(string $reason): array
    {
        return ['format' => 'rita-meaning-intent/1', 'status' => 'unknown', 'reason' => $reason,
            'assumed' => false, 'completion' => null, 'options' => [], 'confidence' => null];
    }
}
