<?php
declare(strict_types=1);

require_once __DIR__ . '/../../infra/RitaMemory.php';

/** Composition planning over explicit genre IDs, not raw-text classification. */
final class RitaCommGenre
{
    private array $cache = [];
    private array $generation = [];

    public function __construct(private RitaMemory $mem) {}

    /**
     * Retrieve a descriptive genre and its ordered teaching model.
     * Condition: an attested genre ID; no inference from length alone.
     * Source: Tamarchenko, Theory of Literature, section Literary Genres;
     * Rozental, Practical Stylistics, section Functional Styles.
     * Example: profile('short_story').
     */
    public function profile(string $id): array
    {
        foreach ($this->data('rita_comm_genre') as $row) {
            if ($row['id'] !== $id) continue;
            $parts = array_values(array_filter($this->data('rita_comm_genre_part'),
                static fn(array $part): bool => $part['genre_id'] === $id));
            usort($parts, static fn(array $a, array $b): int => (int)$a['position'] <=> (int)$b['position']);
            if ($parts === []) return ['status' => 'unknown', 'reason' => 'scheme_missing'];
            return ['status' => 'known', 'genre' => $row, 'parts' => $parts];
        }
        return ['status' => 'unknown', 'reason' => 'genre_unknown'];
    }

    /**
     * Allocate integer volume by SQL weights using largest remainders.
     * Condition: known genre, positive budget in a caller-selected uniform unit.
     * Shares describe an author teaching model, never a genre recognition norm.
     * Source: Tamarchenko, Theory of Literature, section Plot and Composition;
     * author planning adaptation. Example: plan('article', 1000).
     */
    public function plan(string $genreId, int $volume): array
    {
        $profile = $this->profile($genreId);
        if ($profile['status'] !== 'known') return $profile;
        if ($volume <= 0) return ['status' => 'unknown', 'reason' => 'volume_invalid'];
        $sum = 0;
        foreach ($profile['parts'] as $part) {
            $weight = filter_var($part['weight'], FILTER_VALIDATE_INT);
            if ($weight === false || $weight <= 0 || $sum > PHP_INT_MAX - $weight) {
                return ['status' => 'unknown', 'reason' => 'scheme_invalid'];
            }
            $sum += $weight;
        }
        if ($volume > intdiv(PHP_INT_MAX, $sum)) {
            return ['status' => 'unknown', 'reason' => 'volume_overflow'];
        }
        $assigned = 0;
        $remainders = [];
        foreach ($profile['parts'] as $index => &$part) {
            $product = $volume * (int)$part['weight'];
            $part['volume'] = intdiv($product, $sum);
            $part['share'] = (int)$part['weight'] / $sum;
            $assigned += $part['volume'];
            $remainders[$index] = $product % $sum;
        }
        unset($part);
        uksort($remainders, static fn(int $a, int $b): int =>
            ($remainders[$b] <=> $remainders[$a]) ?: ($a <=> $b));
        foreach (array_keys($remainders) as $index) {
            if ($assigned === $volume) break;
            $profile['parts'][$index]['volume']++;
            $assigned++;
        }
        return $profile + ['volume' => $volume, 'scope' => 'teaching_model',
            'unit' => 'caller_defined', 'generated_text' => false];
    }

    /**
     * Check completeness and order of externally labelled composition parts.
     * Condition: list of local part IDs from profile(); one item per part.
     * Required means required by this model, not by every work of that genre.
     * Source: Tamarchenko, Plot and Composition; Rozental, reasoning composition.
     * Example: checkComposition('article', ['thesis', 'evidence', 'conclusion']).
     */
    public function checkComposition(string $genreId, array $partIds): array
    {
        $profile = $this->profile($genreId);
        if ($profile['status'] !== 'known') return $profile;
        if (!array_is_list($partIds)) return ['status' => 'unknown', 'reason' => 'parts_invalid'];
        $index = array_column($profile['parts'], null, 'part_id');
        $seen = [];
        $violations = [];
        $last = null;
        foreach ($partIds as $id) {
            if (!is_string($id) || !isset($index[$id])) {
                return ['status' => 'unknown', 'reason' => 'part_unknown'];
            }
            $position = (int)$index[$id]['position'];
            if (isset($seen[$id])) $violations[] = ['code' => 'part_duplicate', 'part_id' => $id];
            if ($last !== null && $position < $last) {
                $violations[] = ['code' => 'part_order', 'part_id' => $id];
            }
            $seen[$id] = true;
            $last = $position;
        }
        foreach ($index as $id => $part) {
            if ((int)$part['model_required'] === 1 && !isset($seen[$id])) {
                $violations[] = ['code' => 'part_missing', 'part_id' => $id];
            }
        }
        return ['status' => 'known', 'matches_model' => $violations === [],
            'violations' => $violations, 'scope' => 'teaching_model',
            'semantic_content_checked' => false, 'source' => $profile['genre']['source']];
    }

    /**
     * Read a Propp function or an explicitly recorded typical move.
     * Condition: exact entity ID; moves are examples, not mandatory sequences.
     * Source: Propp, Morphology of the Folktale, chapters III and IX.
     * Example: plotEntity('function', 'villainy'); plotEntity('move', 'quest').
     */
    public function plotEntity(string $kind, string $id): array
    {
        $table = match ($kind) {
            'function' => 'rita_comm_plot_function',
            'move' => 'rita_comm_plot_move',
            default => null,
        };
        if ($table === null) return ['status' => 'unknown', 'reason' => 'entity_kind_unknown'];
        foreach ($this->data($table) as $row) {
            if ($row['id'] !== $id) continue;
            if ($kind === 'move') {
                $ids = explode(',', $row['function_ids']);
                $functions = [];
                foreach ($ids as $functionId) {
                    $function = $this->plotEntity('function', $functionId);
                    if ($function['status'] !== 'known') {
                        return ['status' => 'unknown', 'reason' => 'function_unknown'];
                    }
                    $functions[] = $function['entity'];
                }
                $row['functions'] = $functions;
            }
            return ['status' => 'known', 'entity' => $row];
        }
        return ['status' => 'unknown', 'reason' => 'entity_unknown'];
    }

    /**
     * Compare one externally resolved move with the canonical Propp order.
     * Condition: explicit wonder_tale domain, nonempty unique function list.
     * Missing functions are allowed. New moves require separate calls; this
     * does not reject literary inversions or classify stories by a sequence.
     * Source: Propp, Morphology of the Folktale, chapters II, III and IX.
     * Example: checkPlotMove('wonder_tale', ['lack', 'departure', 'liquidation']).
     */
    public function checkPlotMove(string $domain, array $functionIds): array
    {
        if ($domain !== 'wonder_tale') return ['status' => 'unknown', 'reason' => 'domain_unsupported'];
        if (!array_is_list($functionIds) || $functionIds === []) {
            return ['status' => 'unknown', 'reason' => 'functions_missing'];
        }
        $seen = [];
        $violations = [];
        $last = null;
        $entities = [];
        foreach ($functionIds as $id) {
            if (!is_string($id)) return ['status' => 'unknown', 'reason' => 'function_invalid'];
            $result = $this->plotEntity('function', $id);
            if ($result['status'] !== 'known') return $result;
            $entity = $result['entity'];
            $position = (int)$entity['position'];
            if (isset($seen[$id])) $violations[] = ['code' => 'function_repeated', 'function_id' => $id];
            if ($last !== null && $position < $last) {
                $violations[] = ['code' => 'canonical_order', 'function_id' => $id];
            }
            $seen[$id] = true;
            $last = $position;
            $entities[] = $entity;
        }
        return ['status' => 'known', 'matches_model' => $violations === [],
            'violations' => $violations, 'functions' => $entities,
            'scope' => 'single_move_canonical_order', 'semantic_content_checked' => false];
    }

    private function data(string $table): array
    {
        $gen = $this->mem->tableGen($table);
        if (($this->generation[$table] ?? null) !== $gen) {
            $this->cache[$table] = $this->mem->rows('SELECT * FROM ' . $table);
            $this->generation[$table] = $gen;
        }
        return $this->cache[$table];
    }
}
