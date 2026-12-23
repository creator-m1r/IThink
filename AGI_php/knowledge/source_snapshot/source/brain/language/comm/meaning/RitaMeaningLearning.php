<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaMeaningScenarios.php';

/** Corpus ingestion into semantic staging; source positions are not assertions of truth. */
final class RitaMeaningLearning
{
    public readonly RitaMeaningMemory $memory;
    public readonly RitaMeaningScenarios $scripts;
    private RitaMeaningExtraction $reader;
    private array $positions = [];
    private array $counts = ['sentences' => 0, 'stored' => 0, 'duplicates' => 0, 'partial' => 0,
        'refused' => 0, 'episodes_stored' => 0, 'episodes_duplicate' => 0, 'episodes_refused' => 0];
    private array $issues = [];

    /**
     * Keep world access separate from the two staging stores.
     * Condition: deployed meaning and world KB. Source: Tulving (1972), Semantic Memory; P-246.
     * Example: new RitaMeaningLearning($world).
     */
    public function __construct(private RitaMemory $world, ?string $temporaryFile = null)
    {
        $this->memory = new RitaMeaningMemory($world, $temporaryFile);
        $this->scripts = new RitaMeaningScenarios($world);
        $this->reader = new RitaMeaningExtraction($world);
    }

    /**
     * Ingest sentences already segmented by RitaRead, retaining document, chapter and ordinal.
     * Condition: each item is [chapter, text]; revision distinguishes changed editions.
     * No adjacency or concept equality establishes participant identity.
     * Source: Fillmore (1968), section 3; Chambers & Jurafsky (2008), section 3.
     * Example: $learner->learnSentences($sentences, 'book', $document, $sha256).
     */
    public function learnSentences(iterable $sentences, string $origin, string $document, string $revision): array
    {
        if (trim($document) === '' || trim($revision) === '') throw new InvalidArgumentException('source_required');
        $references = [];
        $ordinal = 0;
        foreach ($sentences as $sentence) {
            if (!is_array($sentence) || count($sentence) !== 2 || !is_string($sentence[0] ?? null) ||
                !is_string($sentence[1] ?? null)) throw new InvalidArgumentException('invalid_sentence_record');
            $ref = $this->reference([$document, $revision, $sentence[0], $ordinal++]);
            $references[] = $ref;
            $this->learnText($sentence[1], $origin, $ref);
        }
        return $references;
    }

    /**
     * Extract once through the existing sentence port and register the exact source occurrence.
     * Condition: explicit origin/reference. Source: Fillmore (1982), section 2.
     * Example: $learner->learnText($quote, 'knowledge', $reference).
     */
    public function learnText(string $text, string $origin, string $reference): array
    {
        return $this->learnModel($this->reader->extract($text), $origin, $reference);
    }

    /**
     * Accept a grounded model without reparsing; changed readings remain explicit conflicts.
     * Condition: rita-meaning/1 and a source occurrence, not merely a title.
     * Source: Tulving (1972); Chambers & Jurafsky (2008), section 3.
     * Example: $learner->learnModel($model, 'world', $eventReference).
     */
    public function learnModel(array $model, string $origin, string $reference): array
    {
        $key = $this->reference([$origin, $reference]);
        $fingerprint = hash('sha256', json_encode($model, JSON_THROW_ON_ERROR));
        if (isset($this->positions[$key]) && $this->positions[$key]['fingerprint'] !== $fingerprint) {
            $this->counts['refused']++;
            return $this->issue('source_reading_conflict', $reference);
        }
        $this->counts['sentences']++;
        $result = $this->memory->rememberModel($model, $origin, $reference);
        if ($result['status'] !== 'stored') {
            $this->counts['refused']++;
            return $this->issue($result['reason'], $reference);
        }
        $this->counts[$result['duplicate'] ? 'duplicates' : 'stored']++;
        if (($model['status'] ?? null) === 'partial') $this->counts['partial']++;
        $this->positions[$key] = ['id' => $result['id'], 'fingerprint' => $fingerprint];
        return $result;
    }

    /**
     * Learn event cards through existing speech generation and sentence parsing.
     * Condition: render calls RitaSpeak::clause; established subject and source required.
     * Cards describe event types: they do not supply temporal observations or entity coreference.
     * Source: Fillmore (1982), section 2; existing rita_event contract (80-brain-schema).
     * Example: $learner->learnWorldEvents(100, fn($id) => $speak->clause(['ev' => $id])).
     */
    public function learnWorldEvents(int $limit, callable $render): void
    {
        if ($limit < 1) throw new InvalidArgumentException('positive_limit_required');
        foreach ($this->world->rows('SELECT * FROM rita_event ORDER BY id LIMIT ' . $limit) as $event) {
            $ref = $this->reference(['rita_event', $event['id'], $event['source'], hash('sha256', json_encode($event, JSON_THROW_ON_ERROR))]);
            if (trim($event['source']) === '') {
                $this->counts['refused']++;
                $this->issue('missing_source', $ref);
                continue;
            }
            $subject = $this->world->row("SELECT id FROM rita_concept WHERE id = ? AND status IN ('kb','confirmed','given')", [$event['subj']]);
            if ($subject === null) {
                $this->counts['refused']++;
                $this->issue('ungrounded_event', $ref);
                continue;
            }
            $text = $render($event['id']);
            if (!is_string($text) || trim($text) === '' || $text === $event['id']) {
                $this->counts['refused']++;
                $this->issue('event_render_unavailable', $ref);
                continue;
            }
            $this->learnText($text, 'world', $ref);
        }
    }

    /**
     * Read existing learned quotes as candidates, never promote their self/hypothesis status.
     * Condition: deployed rita_learn_knowledge; rejected rows excluded, original source retained.
     * Source: Tulving (1972); rita_learn_knowledge contract (99-brain-selflearn).
     * Example: $learner->learnKnowledge(100).
     */
    public function learnKnowledge(int $limit): void
    {
        if ($limit < 1) throw new InvalidArgumentException('positive_limit_required');
        foreach ($this->world->rows("SELECT id,quote,source,status FROM rita_learn_knowledge WHERE status <> 'rejected' ORDER BY id LIMIT " . $limit) as $row) {
            $ref = $this->reference(['rita_learn_knowledge', $row['id'], $row['source'], $row['status'], hash('sha256', $row['quote'])]);
            if (trim($row['source']) === '' || trim($row['quote']) === '') {
                $this->counts['refused']++;
                $this->issue('missing_quote_or_source', $ref);
                continue;
            }
            $this->learnText($row['quote'], 'knowledge', $ref);
        }
    }

    /**
     * Observe an explicitly annotated episode using only positions ingested in this run.
     * Condition: ordered references, bindings and optional ending from source annotations, never guessed.
     * Source: Schank & Abelson (1977), chapter 3; Chambers & Jurafsky (2008), section 3.
     * Example: $learner->learnEpisode('book', $episodeRef, $sentenceRefs, $bindings).
     */
    public function learnEpisode(string $origin, string $reference, array $positions, array $bindings, string $ending = 'unknown'): array
    {
        if (!array_is_list($positions)) {
            $this->counts['episodes_refused']++;
            return $this->issue('ordered_positions_required', $reference);
        }
        $ids = [];
        foreach ($positions as $position) {
            $entry = is_string($position) ? ($this->positions[$this->reference([$origin, $position])] ?? null) : null;
            if ($entry === null) {
                $this->counts['episodes_refused']++;
                return $this->issue('episode_position_unavailable', $reference);
            }
            $ids[] = $entry['id'];
        }
        $result = $this->scripts->observeMemory($this->memory, $ids, $bindings, $origin, $reference, $ending);
        $bucket = match ($result['status']) { 'stored' => 'episodes_stored', 'duplicate' => 'episodes_duplicate', default => 'episodes_refused' };
        $this->counts[$bucket]++;
        if ($result['status'] === 'unknown') $this->issue($result['reason'], $reference);
        return $result;
    }

    /**
     * Summarize actual staged evidence and measured smoothed transitions, not reference examples.
     * Condition: ingestion completed; scripts may be unknown for unannotated books.
     * Source: Manning et al. (2008), section 13.3; Schank & Abelson (1977), chapter 3.
     * Example: $learner->summary().
     */
    public function summary(): array
    {
        $models = $this->memory->models();
        $scripts = $this->scripts->mine();
        $actions = [];
        foreach ($this->scripts->observations() as $episode) foreach ($episode['events'] as $event) $actions[$event['action']] = true;
        $transitions = [];
        foreach (array_keys($actions) as $action) foreach ($this->scripts->transitions($action)['distribution'] as $edge) $transitions[] = $edge;
        return ['status' => 'complete', 'memory' => 'temporary', 'counts' => $this->counts + [
            'models' => count($models), 'observations' => array_sum(array_column($models, 'encounters')),
            'scenarios' => count($scripts['scenarios']), 'transitions' => count($transitions),
            'transition_observations' => array_sum(array_column($transitions, 'count'))],
            'scenario_status' => $scripts['status'], 'transitions' => $transitions, 'issues' => $this->issues];
    }

    /**
     * Encode positional provenance without delimiter collisions.
     * Condition: scalar source components. Source: RFC 8259, section 5.
     * Example: $learner->reference([$document, $revision, $chapter, $ordinal]).
     */
    public function reference(array $parts): string
    {
        return json_encode($parts, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }

    /**
     * Report unknown evidence without silently deleting a candidate or inventing a replacement.
     * Condition: stable reason code and source position. Source: project P-246.
     * Example: issue('missing_source', $reference).
     */
    private function issue(string $reason, string $reference): array
    {
        $item = ['status' => 'unknown', 'reason' => $reason, 'source' => $reference];
        $this->issues[] = $item;
        return $item;
    }
}
