<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaMeaningPrediction.php';

/** Held-out next-event scoring; targets never enter scenario memory. */
final class RitaMeaningEvaluation
{
    /**
     * Use the established extraction and frequency predictor, without a second parser.
     * Condition: grounded world KB. Source: Fillmore (1982), section 2.
     * Example: new RitaMeaningEvaluation($world).
     */
    public function __construct(private RitaMemory $world) {}

    /**
     * Fit only training episodes, predict before reading each hidden target, and score all cases.
     * Refuse reused document IDs and identical complete episodes across partitions.
     * Condition: explicit train/heldout split, two-sentence episodes and participant bindings.
     * Source: Chambers & Jurafsky (2008), sections 3-4; Manning et al. (2008), section 8.5.
     * Example: $evaluator->evaluate($episodeRows).
     */
    public function evaluate(array $rows): array
    {
        $documents = $episodes = $ids = $sets = [];
        foreach ($rows as $row) {
            if (!is_array($row) || !is_string($row['id'] ?? null) || $row['id'] === '' ||
                isset($ids[$row['id']]) || !in_array($row['partition_id'] ?? null, ['train', 'heldout'], true) ||
                !is_string($row['source'] ?? null) || trim($row['source']) === '') {
                throw new InvalidArgumentException('invalid_episode_metadata');
            }
            $ids[$row['id']] = true;
            $texts = json_decode($row['texts'], true, 512, JSON_THROW_ON_ERROR);
            $bindings = json_decode($row['bindings'], true, 512, JSON_THROW_ON_ERROR);
            if (!is_array($texts) || !array_is_list($texts) || count($texts) !== 2 ||
                !is_array($bindings) || !array_is_list($bindings) || count($bindings) !== 2) {
                throw new InvalidArgumentException('two_step_episode_required');
            }
            foreach ($texts as $text) if (!is_string($text) || trim($text) === '') {
                throw new InvalidArgumentException('nonempty_text_required');
            }
            $normalized = array_map(fn($text) => mb_strtolower(trim(preg_replace('/\s+/u', ' ', $text))), $texts);
            $fingerprint = hash('sha256', json_encode($normalized, JSON_THROW_ON_ERROR));
            $partition = $row['partition_id'];
            foreach ([[$documents, $row['source']], [$episodes, $fingerprint]] as [$seen, $key]) {
                if (isset($seen[$key]) && $seen[$key] !== $partition) {
                    throw new InvalidArgumentException('train_heldout_overlap:' . $row['id']);
                }
            }
            $documents[$row['source']] = $episodes[$fingerprint] = $partition;
            $sets[$partition][] = $row + ['sentences' => $texts, 'entities' => $bindings];
        }
        if (empty($sets['train']) || empty($sets['heldout'])) throw new InvalidArgumentException('both_partitions_required');
        // The predictor receives only this fresh staging memory, not the evaluation rows.
        $scripts = new RitaMeaningScenarios($this->world);
        foreach ($sets['train'] as $row) {
            $stored = $scripts->observeTexts($row['sentences'], $row['entities'], 'book', $row['source'] . '#' . $row['id']);
            if ($stored['status'] !== 'stored') throw new RuntimeException('training_episode_rejected:' . $row['id'] . ':' . ($stored['reason'] ?? $stored['status']));
        }
        $predictor = new RitaMeaningPrediction($this->world, $scripts);
        $reader = new RitaMeaningExtraction($this->world);
        $roles = array_column($this->world->rows("SELECT id FROM rita_meaning_role WHERE id NOT IN ('action','unknown') ORDER BY id"), 'id');
        $metrics = [];
        foreach (['event', 'model', 'role'] as $name) $metrics[$name] = ['total' => 0, 'top1' => 0, 'top3' => 0];
        $details = [];
        foreach ($sets['heldout'] as $row) {
            $prediction = $predictor->predictText($row['sentences'][0]);
            // The hidden successor is first parsed after the prediction has been produced.
            $gold = $reader->extract($row['sentences'][1]);
            $valid = $gold['status'] === 'known' && $gold['unresolved'] === [] &&
                $gold['negation'] === 'no' && $gold['question'] === 'no' && count($gold['roles']['action']) === 1;
            $candidates = $prediction['next_models']['distribution'];
            $eventRank = $modelRank = null;
            $roleRanks = [];
            if ($valid) {
                $eventRank = $this->rank($this->marginal($candidates, ['action']), $this->project($gold, ['action']));
                $modelRank = $this->rank($this->marginal($candidates, array_merge(['action'], $roles)),
                    $this->project($gold, array_merge(['action'], $roles)));
                // Score populated gold frame elements only: shared absent roles cannot inflate accuracy.
                foreach ($roles as $role) {
                    if (($gold['roles'][$role] ?? []) === []) continue;
                    $roleRanks[$role] = $this->rank($this->marginal($candidates, [$role]), $this->project($gold, [$role]));
                    $this->tally($metrics['role'], $roleRanks[$role]);
                }
            }
            $this->tally($metrics['event'], $eventRank);
            $this->tally($metrics['model'], $modelRank);
            $details[] = ['id' => $row['id'], 'source' => $row['source'], 'gold_status' => $valid ? 'known' : 'unknown',
                'prediction_status' => $prediction['status'], 'event_rank' => $eventRank, 'model_rank' => $modelRank,
                'role_ranks' => $roleRanks, 'reason' => $prediction['reason'] ?? null];
        }
        foreach ($metrics as &$metric) {
            $metric['top1_accuracy'] = $metric['total'] ? $metric['top1'] / $metric['total'] : null;
            $metric['top3_accuracy'] = $metric['total'] ? $metric['top3'] / $metric['total'] : null;
        }
        unset($metric);
        $invalid = count(array_filter($details, fn($row) => $row['gold_status'] === 'unknown'));
        return ['format' => 'rita-meaning-evaluation/1', 'status' => $invalid ? 'invalid_gold' : 'complete',
            'training_episodes' => count($sets['train']), 'heldout_episodes' => count($details), 'invalid_gold' => $invalid,
            'metrics' => $metrics, 'rows' => $details, 'training_memory' => 'temporary',
            'scope' => 'one_visible_event; exact_concept_ids; populated_next_roles; marginal_probability_ranking',
            'leakage_check' => 'document_ids_and_normalized_complete_episodes_only'];
    }

    /**
     * Project known mentions or predicted template IDs to a sorted semantic multiset per role.
     * Condition: meaning/1 or meaning-template/1. Source: Fillmore (1982), section 2.
     * Example: project($model, ['action','agent']).
     */
    private function project(array $model, array $roles): array
    {
        $out = [];
        foreach ($roles as $role) {
            $values = $model['roles'][$role] ?? [];
            $out[$role] = ($model['format'] ?? '') === 'rita-meaning-template/1' ? $values : array_column($values, 'concept');
            sort($out[$role]);
        }
        return $out;
    }

    /**
     * Sum existing joint probabilities for identical projected outcomes, not arbitrary weights.
     * Condition: normalized predictor distribution. Source: probability marginalization, Bayes rule.
     * Example: marginal($candidates, ['agent']). Ties use canonical concept IDs, never gold labels.
     */
    private function marginal(array $candidates, array $roles): array
    {
        $groups = [];
        foreach ($candidates as $candidate) {
            $value = $this->project($candidate['value'], $roles);
            $key = json_encode($value, JSON_THROW_ON_ERROR);
            $groups[$key] ??= ['key' => $key, 'value' => $value, 'probability' => 0.0];
            $groups[$key]['probability'] += $candidate['probability'];
        }
        $groups = array_values($groups);
        usort($groups, fn($a, $b) => ($b['probability'] <=> $a['probability']) ?: strcmp($a['key'], $b['key']));
        return $groups;
    }

    /**
     * Rank exact semantic ID multisets, not surface wording or fuzzy similarity thresholds.
     * Condition: ordered unique outcomes. Source: Manning et al. (2008), section 8.5.
     * Example: rank($distribution, $gold).
     */
    private function rank(array $distribution, array $gold): ?int
    {
        foreach ($distribution as $i => $item) if ($item['value'] === $gold) return $i + 1;
        return null;
    }

    /**
     * Include abstentions and out-of-support successors as misses in the denominator.
     * Condition: one case or populated gold role. Source: Manning et al. (2008), section 8.5.
     * Example: tally($metric, $rank).
     */
    private function tally(array &$metric, ?int $rank): void
    {
        $metric['total']++;
        if ($rank === 1) $metric['top1']++;
        if ($rank !== null && $rank <= 3) $metric['top3']++;
    }
}
