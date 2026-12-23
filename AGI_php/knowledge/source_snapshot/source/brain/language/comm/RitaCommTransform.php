<?php
declare(strict_types=1);

require_once __DIR__ . '/../../infra/RitaMemory.php';
require_once __DIR__ . '/RitaCommStyle.php';

/** Transform resolved constructions, never guess a parse or a missing word form. */
final class RitaCommTransform
{
    private array $cache = [];
    private array $generation = [];

    public function __construct(private RitaMemory $mem) {}

    /**
     * Dispatch a structured transformation; unknown operations abstain.
     * Condition: the selected method's evidence contract is satisfied.
     * Source: Rozental, Practical Stylistics, sections Syntactic Synonymy and
     * Text Editing. Example: transform('paraphrase', $causalFrame).
     */
    public function transform(string $kind, array $input): array
    {
        return match ($kind) {
            'paraphrase' => $this->paraphrase($input),
            'style' => $this->changeStyle($input),
            'active', 'passive' => $this->changeVoice($input, $kind),
            'direct', 'indirect' => $this->changeSpeech($input, $kind),
            'compress' => $this->compress($input),
            'expand' => $this->expand($input),
            default => $this->unknown('operation_unknown'),
        };
    }

    /**
     * Replace a causal connector, retaining both complete clauses and their roles.
     * Condition: resolved factual cause, no contrast, focus or split conjunction.
     * Source: Russian Grammar (1980), Syntax, section Causal Complex Sentences;
     * Rozental, Practical Stylistics, section Synonymy of Complex Sentences.
     * Example: paraphrase(['effect'=>$a,'cause'=>$b,'from'=>'because',
     * 'to'=>'since','relation'=>'cause','scope'=>'factual','unmarked'=>true]).
     */
    public function paraphrase(array $in): array
    {
        if (($in['relation'] ?? null) !== 'cause' || ($in['scope'] ?? null) !== 'factual'
            || ($in['unmarked'] ?? null) !== true || !$this->strings($in, ['cause', 'effect', 'from', 'to'])) {
            return $this->unknown('causal_scope_unresolved');
        }
        $from = $this->row('rita_comm_transform_link', $in['from']);
        $to = $this->row('rita_comm_transform_link', $in['to']);
        if (!$from || !$to) return $this->unknown('connector_unknown');
        // Marked lexical uses cannot be generalized from the neutral construction.
        if ($from['kind'] !== 'causal' || $to['kind'] !== 'causal') {
            return $this->unknown('connector_requires_separate_analysis');
        }
        $r = $this->finish('paraphrase', $this->cap($in['effect']) . ', '
            . $to['expression'] . ' ' . $in['cause'], $in);
        $r['connector'] = $to;
        $r['pragmatic_equivalence'] = $in['from'] === $in['to'];
        return $r;
    }

    /**
     * Select an attested register variant, not an unrestricted text rewrite.
     * Condition: semantic example ID and exact source variant from RitaCommStyle.
     * Source: Rozental, Practical Stylistics, section Functional Styles.
     * Example: changeStyle(['meaning_id'=>'cooling','from'=>'scientific',
     * 'to'=>'colloquial','text'=>$attestedText]).
     */
    public function changeStyle(array $in): array
    {
        if (!$this->strings($in, ['meaning_id', 'from', 'to', 'text'])) return $this->unknown('style_input_missing');
        $examples = (new RitaCommStyle($this->mem))->examples($in['meaning_id']);
        $variants = $examples['variants'];
        if (($variants[$in['from']] ?? null) !== $in['text'] || !isset($variants[$in['to']])) {
            return $this->unknown('style_variant_unattested');
        }
        $r = $this->finish('style', $variants[$in['to']], $in);
        $r['meaning'] = $examples['meaning'];
        $r['variant_source'] = $examples['source'];
        $r['scope'] = 'attested_example_only';
        return $r;
    }

    /**
     * Exchange subject/object positions and nominative/accusative/instrumental forms.
     * Condition: affirmative past perfective transitive event, explicit agent and
     * patient, externally analyzed active verb and short passive participle.
     * Source: Russian Grammar (1980), Morphology, section Voice; Rozental,
     * Practical Stylistics, section Active and Passive Constructions.
     * Example: changeVoice($resolvedEvent, 'passive').
     */
    public function changeVoice(array $in, string $target): array
    {
        if (!in_array($target, ['active', 'passive'], true)
            || ($in['polarity'] ?? null) !== 'positive' || ($in['mood'] ?? null) !== 'indicative'
            || ($in['scope'] ?? null) !== 'single_event') return $this->unknown('voice_scope_unsupported');
        $actor = $in['actor'] ?? [];
        $patient = $in['patient'] ?? [];
        $active = $in['active'] ?? [];
        $passive = $in['passive'] ?? [];
        foreach ([$actor, $patient, $active, $passive] as $part) {
            if (!is_array($part)) return $this->unknown('voice_frame_missing');
        }
        if (!$this->strings($actor, ['id', 'nom', 'ins', 'number'])
            || !$this->strings($patient, ['id', 'nom', 'acc', 'number'])
            || !$this->strings($active, ['text', 'lemma']) || !$this->strings($passive, ['text', 'lemma'])) {
            return $this->unknown('voice_forms_missing');
        }
        if ($actor['id'] === $patient['id'] || $active['lemma'] !== $passive['lemma']
            || ($active['voice'] ?? null) !== 'active' || ($passive['voice'] ?? null) !== 'passive'
            || ($active['transitive'] ?? null) !== true || ($passive['form'] ?? null) !== 'short_participle'
            || ($active['tense'] ?? null) !== 'past' || ($passive['tense'] ?? null) !== 'past'
            || ($active['aspect'] ?? null) !== 'perfective' || ($passive['aspect'] ?? null) !== 'perfective') {
            return $this->unknown('voice_lexical_or_aspect_mismatch');
        }
        foreach ([[$actor, $active], [$patient, $passive]] as [$noun, $verb]) {
            if (!in_array($noun['number'], ['sg', 'pl'], true)
                || ($verb['number'] ?? null) !== $noun['number']) return $this->unknown('voice_number_mismatch');
            if ($noun['number'] === 'sg' && (!in_array($noun['gender'] ?? null, ['m', 'f', 'n'], true)
                || ($verb['gender'] ?? null) !== $noun['gender'])) return $this->unknown('voice_gender_mismatch');
        }
        // Lexically blocked or ambiguous passive readings need their own analysis.
        if (($passive['event_reading'] ?? null) !== true || ($active['lexically_regular'] ?? null) !== true) {
            return $this->unknown('voice_exception_unresolved');
        }
        $parts = $target === 'active' ? [$actor['nom'], $active['text'], $patient['acc']]
            : [$patient['nom'], $passive['text'], $actor['ins']];
        $r = $this->finish($target, $this->cap(implode(' ', $parts)), $in);
        $r['roles'] = ['agent' => $actor['id'], 'patient' => $patient['id']];
        $r['focus_changed'] = true;
        return $r;
    }

    /**
     * Rebuild a declarative report with explicit person/deictic substitutions.
     * Condition: tokenized content; literal tokens certified context-independent;
     * each shifted token has a resolved referent and the SQL context condition;
     * predicates are person-invariant (no unsupported agreement rewrite).
     * Source: Rozental, Handbook of Russian, section Direct and Indirect Speech.
     * Example: changeSpeech($tokenizedReport, 'indirect').
     * Reverse conversion is reconstructed speech, never an attested quotation.
     */
    public function changeSpeech(array $in, string $target): array
    {
        if (!in_array($target, ['direct', 'indirect'], true)
            || ($in['type'] ?? null) !== 'declarative' || ($in['person_invariant'] ?? null) !== true
            || !$this->strings($in, ['speaker', 'report'])
            || !is_array($in['tokens'] ?? null) || $in['tokens'] === []) return $this->unknown('speech_frame_missing');
        $parts = [];
        $bindings = [];
        foreach ($in['tokens'] as $token) {
            if (!is_array($token) || !$this->strings($token, ['text', 'kind'])) return $this->unknown('speech_token_missing');
            if ($token['kind'] === 'literal') {
                if (($token['context_independent'] ?? null) !== true) return $this->unknown('speech_deixis_unresolved');
                $parts[] = $token['text'];
                continue;
            }
            $shift = $this->row('rita_comm_transform_link', (string)($token['shift_id'] ?? ''));
            if (!$shift || $token['kind'] !== 'shift' || $shift['kind'] !== 'speech_shift'
                || !$this->strings($token, ['referent_id'])
                || ($token['context'] ?? null) !== $shift['context_code']) return $this->unknown('speech_shift_unresolved');
            $source = $target === 'indirect' ? $shift['expression'] : $shift['alternative'];
            if (mb_strtolower($token['text'], 'UTF-8') !== $source) return $this->unknown('speech_source_mismatch');
            $parts[] = $target === 'indirect' ? $shift['alternative'] : $shift['expression'];
            $bindings[] = ['id' => $shift['id'], 'referent_id' => $token['referent_id']];
        }
        $rule = $this->row('rita_comm_transform', $target);
        if (!$rule) return $this->unknown('speech_data_missing');
        $content = implode(' ', $parts);
        $text = $this->cap($in['speaker'] . ' ' . $in['report']) . $rule['prefix']
            . ($target === 'direct' ? $this->cap($content) : $content) . $rule['suffix'];
        $r = $this->finish($target, $text, $in);
        $r['bindings'] = $bindings;
        $r['quotation_status'] = $target === 'direct' ? 'reconstructed_not_verbatim' : 'reported';
        return $r;
    }

    /**
     * Remove only optional discourse units, closing retained dependencies.
     * Condition: independent full-sentence units with explicit required flags;
     * all atomic propositions, qualifiers and caveats must be required by caller.
     * Source: Rozental, Practical Stylistics, section Literary Text Editing.
     * Example: compress(['units'=>$resolvedUnits]).
     */
    public function compress(array $in): array
    {
        return $this->resize($in, false);
    }

    /**
     * Restore supplied evidence-backed units, never invent explanatory facts.
     * Condition: the same discourse-unit graph as compress; every unit has source.
     * Source: Rozental, Practical Stylistics, section Literary Text Editing.
     * Example: expand(['units'=>$resolvedUnits]).
     */
    public function expand(array $in): array
    {
        return $this->resize($in, true);
    }

    private function resize(array $in, bool $full): array
    {
        if (!is_array($in['units'] ?? null) || $in['units'] === []) return $this->unknown('units_missing');
        $units = [];
        $keep = [];
        foreach ($in['units'] as $unit) {
            if (!is_array($unit) || !$this->strings($unit, ['id', 'text', 'source'])
                || !is_bool($unit['required'] ?? null) || ($unit['standalone'] ?? null) !== true
                || !is_array($unit['depends_on'] ?? null) || isset($units[$unit['id']])) {
                return $this->unknown('unit_evidence_missing');
            }
            $units[$unit['id']] = $unit;
            if ($unit['required'] || $full) $keep[$unit['id']] = true;
        }
        foreach ($units as $unit) {
            foreach ($unit['depends_on'] as $id) {
                if (!is_string($id) || !isset($units[$id])) return $this->unknown('dependency_missing');
            }
        }
        if ($keep === []) return $this->unknown('required_content_missing');
        // Fixed point also terminates for cyclic references; original order is kept.
        do {
            $before = count($keep);
            foreach (array_keys($keep) as $id) {
                foreach ($units[$id]['depends_on'] as $dependency) $keep[$dependency] = true;
            }
        } while (count($keep) !== $before);
        $selected = array_intersect_key($units, $keep);
        $r = $this->finish($full ? 'expand' : 'compress', implode(' ', array_column($selected, 'text')), $in);
        $r['retained'] = array_keys($selected);
        $r['omitted'] = array_keys(array_diff_key($units, $keep));
        $r['scope'] = 'caller_annotated_units';
        return $r;
    }

    private function finish(string $kind, string $text, array $input): array
    {
        $rule = $this->row('rita_comm_transform', $kind);
        if (!$rule) return $this->unknown('transform_data_missing');
        return ['status' => 'known', 'text' => $text, 'kind' => $kind,
            'preserves' => $rule['preserves'], 'changes' => $rule['steps'],
            'source' => $rule['source'], 'evidence' => $input];
    }

    private function unknown(string $reason): array
    {
        return ['status' => 'unknown', 'text' => null, 'reason' => $reason];
    }

    private function strings(array $in, array $keys): bool
    {
        foreach ($keys as $key) {
            if (!is_string($in[$key] ?? null) || trim($in[$key]) === '') return false;
        }
        return true;
    }

    private function cap(string $s): string
    {
        return mb_strtoupper(mb_substr($s, 0, 1, 'UTF-8'), 'UTF-8') . mb_substr($s, 1, null, 'UTF-8');
    }

    private function row(string $table, string $id): ?array
    {
        $gen = $this->mem->tableGen($table);
        if (($this->generation[$table] ?? null) !== $gen) {
            $this->cache[$table] = array_column($this->mem->rows('SELECT * FROM ' . $table), null, 'id');
            $this->generation[$table] = $gen;
        }
        return $this->cache[$table][$id] ?? null;
    }
}
