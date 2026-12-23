<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaMeaningExtraction.php';

/** Role-aligned taxonomy similarity, not a probability or an assertion of equivalence. */
final class RitaMeaningSimilarity
{
    public function __construct(private RitaMemory $mem) {}

    /**
     * Compare utterances through the existing sentence port, without a second parser.
     * Condition: deployed sentence and meaning KB. Source: Fillmore (1968), section 3.
     * Example: $metric->compareTexts($firstText, $secondText).
     */
    public function compareTexts(string $left, string $right): array
    {
        $reader = new RitaMeaningExtraction($this->mem);
        return $this->compare($reader->extract($left), $reader->extract($right));
    }

    /**
     * Compare same-role multisets using maximum one-to-one concept matching.
     * Condition: rita-meaning/1 models; missing roles contribute zero, unknowns stay partial.
     * Source: Fillmore (1982), Frame Semantics, section 2; Rada et al. (1989), section III.
     * Local metric: weighted role mean, gated by action similarity and sentence polarity/mode.
     * Example: $metric->compare($stored['model'], $reader->extract($text)).
     */
    public function compare(array $left, array $right): array
    {
        $profile = $this->mem->row("SELECT * FROM rita_meaning_similarity_profile WHERE id = 'role_taxonomy'");
        $weights = array_column($this->mem->rows('SELECT id, weight FROM rita_meaning_similarity_weight'), 'weight', 'id');
        $unknown = ['status' => 'unknown', 'score' => null, 'reason' => 'invalid_model_or_profile'];
        if ($profile === null || (int)$profile['max_depth'] < 1 || !isset($weights['action'])) return $unknown;
        foreach ($weights as $weight) if (!is_numeric($weight) || !is_finite((float)$weight) || (float)$weight <= 0) return $unknown;
        foreach ([$left, $right] as $model) {
            if (($model['format'] ?? null) !== 'rita-meaning/1' || !is_array($model['roles'] ?? null) ||
                !is_array($model['unresolved'] ?? null) || !in_array($model['status'] ?? null, ['known', 'partial'], true)) return $unknown;
            foreach (['negation', 'question'] as $field) {
                if (!in_array($model[$field] ?? null, ['yes', 'no', 'unknown'], true)) return $unknown;
            }
            foreach ($model['roles'] as $role => $mentions) {
                if ((!isset($weights[$role]) && $role !== 'unknown') || !is_array($mentions) || !array_is_list($mentions)) return $unknown;
                foreach ($mentions as $mention) {
                    if (!is_array($mention) || !array_key_exists('concept', $mention) ||
                        !in_array($mention['status'] ?? null, ['known', 'unknown'], true) ||
                        ($mention['concept'] !== null && !is_string($mention['concept']))) return $unknown;
                }
            }
        }
        // A flat multi-predicate model does not identify which participants belong to which event.
        if (count($left['roles']['action'] ?? []) !== 1 || count($right['roles']['action'] ?? []) !== 1) {
            return ['status' => 'unknown', 'score' => null, 'reason' => 'single_action_required'];
        }
        $partial = $left['status'] !== 'known' || $right['status'] !== 'known' ||
            $left['unresolved'] !== [] || $right['unresolved'] !== [] ||
            ($left['roles']['unknown'] ?? []) !== [] || ($right['roles']['unknown'] ?? []) !== [];
        $graphs = [];
        $roles = [];
        $total = 0.0;
        $sum = 0.0;
        $upperSum = 0.0;
        foreach ($weights as $role => $weight) {
            $a = $left['roles'][$role] ?? [];
            $b = $right['roles'][$role] ?? [];
            $size = max(count($a), count($b));
            if ($size === 0) continue;
            $low = $high = array_fill(0, $size, array_fill(0, $size, 0.0));
            $pairs = [];
            foreach ($a as $i => $first) foreach ($b as $j => $second) {
                $pair = $this->conceptSimilarity($first, $second, (int)$profile['max_depth'], $graphs);
                $pairs[] = ['left' => $i, 'right' => $j] + $pair;
                if ($pair['score'] === null) {
                    $high[$i][$j] = 1.0;
                    $partial = true;
                } else {
                    $low[$i][$j] = $high[$i][$j] = $pair['score'];
                }
            }
            // Unknown single-sided mentions are still unknown, even without a candidate pair.
            foreach (array_merge($a, $b) as $mention) {
                if ($mention['status'] !== 'known' || $mention['concept'] === null ||
                    $this->mem->value('SELECT id FROM rita_concept WHERE id = ?', [$mention['concept']]) === null) $partial = true;
            }
            $value = $this->maximumMatch($low) / $size;
            $upper = $this->maximumMatch($high) / $size;
            $roles[$role] = ['lower' => $value, 'upper' => $upper,
                'missing' => abs(count($a) - count($b)), 'pairs' => $pairs];
            $total += (float)$weight;
            $sum += (float)$weight * $value;
            $upperSum += (float)$weight * $upper;
        }
        $gateLow = $gateHigh = 1.0;
        $conflicts = [];
        foreach (['negation', 'question'] as $field) {
            if ($left[$field] === 'unknown' || $right[$field] === 'unknown') {
                $partial = true;
                $gateLow = 0.0;
            } elseif ($left[$field] !== $right[$field]) {
                $gateLow = $gateHigh = 0.0;
                $conflicts[] = $field;
            }
        }
        $lower = $sum / $total * $roles['action']['lower'] * $gateLow;
        $upper = $upperSum / $total * $roles['action']['upper'] * $gateHigh;
        return ['status' => $partial ? 'partial' : 'known', 'score' => $partial ? null : $lower,
            'lower' => $lower, 'upper' => $upper, 'roles' => $roles, 'conflicts' => $conflicts,
            'metric' => 'role_taxonomy/1', 'max_depth' => (int)$profile['max_depth'], 'probability' => false];
    }

    /**
     * Find shortest shared-ancestor distance; identity requires a real concept, not equal words.
     * Condition: known grounded mentions; no common ancestor in the configured horizon gives zero.
     * Source: Rada et al. (1989), Development and Application of a Metric on Semantic Nets, III.
     * Local bounded transform: 1/(1+distance). Example: conceptSimilarity($a, $b, $depth, $graphs).
     */
    private function conceptSimilarity(array $left, array $right, int $depth, array &$graphs): array
    {
        foreach ([$left, $right] as $mention) {
            if ($mention['status'] !== 'known' || $mention['concept'] === null ||
                $this->mem->value('SELECT id FROM rita_concept WHERE id = ?', [$mention['concept']]) === null) {
                return ['score' => null, 'distance' => null, 'ancestor' => null, 'reason' => 'unknown_concept'];
            }
        }
        $a = $left['concept'];
        $b = $right['concept'];
        $graphs[$a] ??= $this->ancestors($a, $depth);
        $graphs[$b] ??= $this->ancestors($b, $depth);
        $distance = null;
        $ancestor = null;
        foreach ($graphs[$a] as $id => $steps) {
            if (!isset($graphs[$b][$id])) continue;
            $candidate = $steps + $graphs[$b][$id];
            if ($distance === null || $candidate < $distance || ($candidate === $distance && strcmp($id, (string)$ancestor) < 0)) {
                $distance = $candidate;
                $ancestor = $id;
            }
        }
        return ['score' => $distance === null ? 0.0 : 1.0 / (1 + $distance),
            'distance' => $distance, 'ancestor' => $ancestor, 'reason' => $distance === null ? 'no_shared_genus_in_horizon' : null];
    }

    /**
     * Breadth-first upward traversal preserves shortest paths in multiple inheritance and cycles.
     * Condition: positive unconditional established edges only; bounded by SQL depth data.
     * Source: Brachman & Levesque (2004), chapter 9. Example: ancestors($conceptId, $maxDepth).
     */
    private function ancestors(string $concept, int $depth): array
    {
        $seen = [$concept => 0];
        $queue = [$concept];
        for ($i = 0; $i < count($queue); $i++) {
            $id = $queue[$i];
            if ($seen[$id] >= $depth) continue;
            foreach ($this->mem->rows("SELECT r.obj FROM rita_relation r JOIN rita_concept c ON c.id = r.obj WHERE r.subj = ? AND r.rel = 'is_a' AND r.polarity = '+' AND r.cond = '' AND r.status IN ('kb', 'confirmed', 'given')", [$id]) as $row) {
                if (isset($seen[$row['obj']])) continue;
                $seen[$row['obj']] = $seen[$id] + 1;
                $queue[] = $row['obj'];
            }
        }
        return $seen;
    }

    /**
     * Hungarian assignment maximizes total similarity without reusing a mention.
     * Condition: square nonnegative matrix, padded with zero-valued missing mentions.
     * Source: Kuhn (1955), The Hungarian Method for the Assignment Problem, algorithm section.
     * Example: maximumMatch([[1.0, 0.5], [0.5, 0.0]]).
     */
    private function maximumMatch(array $matrix): float
    {
        $n = count($matrix);
        $u = $v = array_fill(0, $n + 1, 0.0);
        $p = $way = array_fill(0, $n + 1, 0);
        for ($i = 1; $i <= $n; $i++) {
            $p[0] = $i;
            $j0 = 0;
            $min = array_fill(0, $n + 1, INF);
            $used = array_fill(0, $n + 1, false);
            do {
                $used[$j0] = true;
                $i0 = $p[$j0];
                $delta = INF;
                $j1 = 0;
                for ($j = 1; $j <= $n; $j++) {
                    if ($used[$j]) continue;
                    $cur = -$matrix[$i0 - 1][$j - 1] - $u[$i0] - $v[$j];
                    if ($cur < $min[$j]) { $min[$j] = $cur; $way[$j] = $j0; }
                    if ($min[$j] < $delta) { $delta = $min[$j]; $j1 = $j; }
                }
                for ($j = 0; $j <= $n; $j++) {
                    if ($used[$j]) { $u[$p[$j]] += $delta; $v[$j] -= $delta; }
                    else $min[$j] -= $delta;
                }
                $j0 = $j1;
            } while ($p[$j0] !== 0);
            do {
                $j1 = $way[$j0];
                $p[$j0] = $p[$j1];
                $j0 = $j1;
            } while ($j0 !== 0);
        }
        $sum = 0.0;
        for ($j = 1; $j <= $n; $j++) $sum += $matrix[$p[$j] - 1][$j - 1];
        return $sum;
    }
}
