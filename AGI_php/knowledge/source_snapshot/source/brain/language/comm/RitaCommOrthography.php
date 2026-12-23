<?php
declare(strict_types=1);

require_once __DIR__ . '/../../infra/RitaMemory.php';

/** Decisions over annotated tokens and boundaries; not a raw-text corrector. */
final class RitaCommOrthography
{
    private array $cache = [];
    private array $generation = [];

    public function __construct(private RitaMemory $mem) {}

    /**
     * Choose negative particle joining, preserving lexical and semantic exceptions.
     * Condition: explicit POS and lexical evidence; adjective negation needs context.
     * Source: Rozental, Handbook of Spelling and Punctuation, paragraphs
     * Spelling NE with Nouns, Adjectives, Verbs, Participles and Adverbs.
     * Example: negative(['pos'=>'VERB','never_without_ne'=>false,'undercompletion_prefix'=>false]).
     * dependent_words denotes government, not a modifying degree adverb.
     */
    public function negative(array $f): array
    {
        if (!in_array($f['pos'] ?? null, ['NOUN', 'ADJ', 'VERB', 'GERUND', 'PART', 'ADV'], true)) return $this->unknown();
        $exception = $this->exception('ne', $f);
        if ($exception !== null) {
            return ($exception['evidence']['features'] ?? null) === $f['pos'] ? $exception : $this->unknown();
        }
        if (!is_bool($f['never_without_ne'] ?? null)) return $this->unknown();
        if ($f['never_without_ne']) return $this->answer('ne.lexical');
        if (in_array($f['pos'], ['VERB', 'GERUND'], true)) {
            // A lexical under-completion prefix is not the negative particle.
            if (($f['undercompletion_prefix'] ?? null) !== false) return $this->unknown();
            return $this->answer('ne.separate');
        }
        if (!$this->booleans($f, ['opposition', 'strengthened_negation'])) return $this->unknown();
        if ($f['opposition'] || $f['strengthened_negation']) return $this->answer('ne.separate');
        if ($f['pos'] === 'PART') {
            if (!$this->booleans($f, ['full', 'dependent_words'])) return $this->unknown();
            return $this->answer(!$f['full'] || $f['dependent_words'] ? 'ne.separate' : 'ne.joined');
        }
        if ($f['pos'] === 'ADV' && ($f['adverb_type'] ?? null) !== 'qualitative_o_e') return $this->unknown();
        if ($f['pos'] === 'ADJ' && (($f['adjective_type'] ?? null) !== 'qualitative'
            || ($f['full'] ?? null) !== true)) return $this->unknown();
        if (!$this->booleans($f, ['positive_synonym', 'denial_only'])) return $this->unknown();
        if ($f['denial_only']) return $this->answer('ne.separate');
        return $f['positive_synonym'] ? $this->answer('ne.joined') : $this->unknown();
    }

    /**
     * Select N/NN in the covered adjective and participle suffixes.
     * Condition: exact lexical exception first; regular evidence must be explicit.
     * Source: Rozental, Handbook, paragraphs N and NN in Adjective Suffixes;
     * N and NN in Participles and Verbal Adjectives.
     * Example: enCount(['pos'=>'ADJ','full'=>true,'origin'=>'nominal',
     * 'suffix_class'=>'an','lexically_regular'=>true]).
     */
    public function enCount(array $f): array
    {
        if (!in_array($f['pos'] ?? null, ['ADJ', 'PART'], true)) return $this->unknown();
        $exception = $this->exception('nn', $f);
        if ($exception !== null) {
            if (($f['pos'] ?? null) !== 'ADJ' || ($f['full'] ?? null) !== true) return $this->unknown();
            if (($f['sense'] ?? null) === 'adjective'
                && (!$this->booleans($f, ['dependent_words', 'prefix_other_than_ne'])
                    || $f['dependent_words'] || $f['prefix_other_than_ne'])) return $this->unknown();
            return $exception;
        }
        if (($f['lexically_regular'] ?? null) !== true) return $this->unknown();
        if ($f['pos'] === 'PART' || ($f['origin'] ?? null) === 'verbal') {
            if (!is_bool($f['full'] ?? null)) return $this->unknown();
            if (!$f['full']) return $f['pos'] === 'PART' ? $this->answer('nn.one') : $this->unknown();
            if (!$this->booleans($f, ['perfective', 'prefix_other_than_ne', 'dependent_words', 'ova_eva'])) return $this->unknown();
            return $this->answer($f['perfective'] || $f['prefix_other_than_ne'] || $f['dependent_words'] || $f['ova_eva'] ? 'nn.two' : 'nn.one');
        }
        if (($f['origin'] ?? null) !== 'nominal' || ($f['full'] ?? null) !== true) return $this->unknown();
        if (in_array($f['suffix_class'] ?? null, ['an', 'yan', 'in'], true)) return $this->answer('nn.one');
        if (in_array($f['suffix_class'] ?? null, ['enn', 'onn', 'n_after_stem_n'], true)) return $this->answer('nn.two');
        return $this->unknown();
    }

    /**
     * Select vowels after a supplied hushing consonant or TS.
     * Condition: SQL letter class, morpheme position, stress and lexical clearance.
     * Source: Rozental, Handbook, paragraphs Vowels after Hushing Consonants;
     * Vowels after TS. Example: vowelAfter(['previous'=>$ts,'slot'=>'i_y',
     * 'position'=>'ending','lexically_regular'=>true]).
     */
    public function vowelAfter(array $f): array
    {
        if (!is_string($f['previous'] ?? null)) return $this->unknown();
        $ts = $this->member('letters.ts', $f['previous']);
        $hushing = $this->member('letters.hushing', $f['previous']);
        if (!$ts && !$hushing) return $this->unknown();
        $exception = $this->exception('vowel', $f);
        if ($exception !== null) {
            if (($exception['evidence']['features'] ?? null) !== ($f['slot'] ?? null)
                || ($f['position'] ?? null) !== 'root') return $this->unknown();
            return $exception;
        }
        if (($f['lexically_regular'] ?? null) !== true) return $this->unknown();
        if ($hushing && ($f['slot'] ?? null) === 'a_ya') return $this->answer('vowel.a');
        if ($hushing && ($f['slot'] ?? null) === 'u_yu') return $this->answer('vowel.u');
        if (($f['slot'] ?? null) === 'i_y') {
            if ($ts) {
                if (in_array($f['position'] ?? null, ['ending', 'possessive_suffix'], true)) return $this->answer('vowel.y');
                if (in_array($f['position'] ?? null, ['root', 'suffix_ation'], true)) return $this->answer('vowel.i');
            }
            if ($this->member('letters.zh_sh', $f['previous'])) return $this->answer('vowel.i');
        }
        if (($f['slot'] ?? null) !== 'o_e' || !is_bool($f['stressed'] ?? null)) return $this->unknown();
        if ($ts && in_array($f['position'] ?? null, ['ending', 'suffix'], true)) {
            return $this->answer($f['stressed'] ? 'vowel.o' : 'vowel.e');
        }
        if ($hushing && in_array($f['pos'] ?? null, ['NOUN', 'ADJ'], true)
            && ($f['origin'] ?? null) === 'nominal'
            && in_array($f['position'] ?? null, ['ending', 'suffix'], true)) {
            return $this->answer($f['stressed'] ? 'vowel.o' : 'vowel.e');
        }
        if ($hushing && ($f['position'] ?? null) === 'root' && $f['stressed']
            && ($f['alternates_with_e'] ?? null) === true) return $this->answer('vowel.yo');
        return $this->unknown();
    }

    /**
     * Choose PRE/PRI by the resolved prefix meaning, not by sound.
     * Condition: productive prefix explicitly distinguished from a lexical root.
     * Source: Rozental, Handbook, paragraph Prefixes PRE and PRI.
     * Example: prePri(['productive_prefix'=>true,'meaning'=>'approach']).
     */
    public function prePri(array $f): array
    {
        $exception = $this->exception('pre_pri', $f);
        if ($exception !== null) return $exception;
        if (($f['productive_prefix'] ?? null) !== true) return $this->unknown();
        if (in_array($f['meaning'] ?? null, ['approach', 'attachment', 'proximity', 'incomplete_action'], true)) return $this->answer('prefix.pri');
        if (in_array($f['meaning'] ?? null, ['high_degree', 'pere_equivalent'], true)) return $this->answer('prefix.pre');
        return $this->unknown();
    }

    /**
     * Select Z/S only for the alternating prefix class; invariant S is separate.
     * Condition: a supplied prefix class and the next letter's SQL phonetic class.
     * Source: Rozental, Handbook, paragraph Prefixes Ending in Z and S.
     * Example: prefixFinal(['prefix_class'=>'alternating_z_s','next'=>$letter]).
     */
    public function prefixFinal(array $f): array
    {
        if (($f['prefix_class'] ?? null) === 'invariant_s') return $this->answer('prefix.s.invariant');
        if (($f['prefix_class'] ?? null) !== 'alternating_z_s' || !is_string($f['next'] ?? null)) return $this->unknown();
        if ($this->member('letters.voiceless', $f['next'])) return $this->answer('prefix.s');
        if ($this->member('letters.voiced_or_vowel', $f['next'])) return $this->answer('prefix.z');
        return $this->unknown();
    }

    /**
     * Decide joining for selected construction types; homonymous words need a parse.
     * Condition: annotated POS/construction, lexical exceptions precede productivity.
     * Source: Rozental, Handbook, paragraphs Hyphenated Adverbs; Prepositions;
     * Conjunctions; Particles. Example: joining(['construction'=>'preposition_noun']).
     */
    public function joining(array $f): array
    {
        $exception = $this->exception('joining', $f);
        if ($exception !== null) return $exception;
        switch ($f['construction'] ?? null) {
            case 'preposition_noun': return $this->answer('join.separate');
            case 'adverb_po':
                return in_array($f['suffix_class'] ?? null, ['omu', 'emu', 'ski', 'tski', 'yi'], true)
                    ? $this->answer('join.hyphen') : $this->unknown();
            case 'indefinite_pronoun':
                if (!$this->booleans($f, ['intervening_preposition'])) return $this->unknown();
                if (!in_array($f['particle_class'] ?? null, ['koe', 'to', 'libo', 'nibud'], true)) return $this->unknown();
                if ($f['intervening_preposition']) return ($f['particle_class'] === 'koe') ? $this->answer('join.separate') : $this->unknown();
                return $this->answer('join.hyphen');
            case 'conjunction_homonym':
                if (($f['syntactic_role'] ?? null) === 'conjunction' && ($f['synonym_confirmed'] ?? null) === true) return $this->answer('join.joined');
                if (in_array($f['syntactic_role'] ?? null, ['pronoun_particle', 'adverb_particle'], true)) return $this->answer('join.separate');
                return $this->unknown();
            default: return $this->unknown();
        }
    }

    /**
     * Select a sign at a boundary between homogeneous members or clauses.
     * Condition: parsed relation, conjunction type and all comma-suppression evidence.
     * Source: Rozental, Handbook, paragraphs Homogeneous Members; Compound Sentences;
     * Complex Sentences. Example: clauseBoundary(['relation'=>'subordinate','fused'=>false]).
     */
    public function clauseBoundary(array $f): array
    {
        if (($f['relation'] ?? null) === 'subordinate') {
            if (!is_bool($f['fused'] ?? null)) return $this->unknown();
            return $this->answer($f['fused'] ? 'punct.fused' : 'punct.subordinate', true);
        }
        if (($f['relation'] ?? null) === 'homogeneous') {
            if (($f['conjunction'] ?? null) === 'none') return $this->answer('punct.homogeneous', true);
            if (($f['conjunction'] ?? null) === 'adversative') return $this->answer('punct.homogeneous', true);
            if (($f['conjunction'] ?? null) === 'single_and_or') return $this->answer('punct.single', true);
            if (($f['conjunction'] ?? null) === 'repeated' && ($f['same_series'] ?? null) === true
                && ($f['phraseological_pair'] ?? null) === false) return $this->answer('punct.homogeneous', true);
            if (($f['phraseological_pair'] ?? null) === true) return $this->answer('punct.phraseological', true);
        }
        if (($f['relation'] ?? null) === 'coordinate') {
            if (($f['conjunction'] ?? null) === 'adversative') return $this->answer('punct.coordinate', true);
            if (($f['conjunction'] ?? null) !== 'single_and_or'
                || !$this->booleans($f, ['shared_member', 'shared_subordinate', 'shared_intonation', 'shared_introductory'])) return $this->unknown();
            return $this->answer($f['shared_member'] || $f['shared_subordinate'] || $f['shared_intonation'] || $f['shared_introductory']
                ? 'punct.shared' : 'punct.coordinate', true);
        }
        return $this->unknown();
    }

    /**
     * Isolate an annotated participial, gerundial, introductory or address span.
     * Condition: exact role and attachment; output placement is paired or edge-only.
     * Source: Rozental, Handbook, paragraphs Detached Attributes; Detached Adverbials;
     * Introductory Words; Addresses. Example: isolation(['role'=>'address','placement'=>'internal']).
     */
    public function isolation(array $f): array
    {
        if (!in_array($f['placement'] ?? null, ['initial', 'internal', 'final'], true)) return $this->unknown();
        $id = null;
        if (in_array($f['role'] ?? null, ['introductory', 'address'], true)) $id = 'punct.isolate';
        if (($f['role'] ?? null) === 'participial') {
            if (!$this->booleans($f, ['expanded', 'after_head', 'pronoun_head', 'additional_adverbial', 'predicate_bound'])) return $this->unknown();
            $id = !$f['predicate_bound'] && ($f['pronoun_head'] || $f['additional_adverbial'] || ($f['expanded'] && $f['after_head']))
                ? 'punct.isolate' : 'punct.no_isolation';
        }
        if (($f['role'] ?? null) === 'gerundial') {
            if (!$this->booleans($f, ['phraseological', 'adverbialized', 'homogeneous_with_adverb', 'predicate_bound'])) return $this->unknown();
            $id = $f['phraseological'] || $f['adverbialized'] || $f['homogeneous_with_adverb'] || $f['predicate_bound']
                ? 'punct.gerund_exception' : 'punct.isolate';
        }
        return $id === null ? $this->unknown() : $this->answer($id, true) + ['placement' => $f['placement']];
    }

    /**
     * Choose colon/dash for semantic asyndetic relations or a generalized list.
     * Condition: resolved meaning or explicit generalizing word, not mere adjacency.
     * Source: Rozental, Handbook, paragraphs Colon and Dash in Asyndetic Sentences;
     * Generalizing Words with Homogeneous Members.
     * Example: semanticBoundary(['relation'=>'explanation']).
     */
    public function semanticBoundary(array $f): array
    {
        if (in_array($f['relation'] ?? null, ['explanation', 'cause', 'complement'], true)) return $this->answer('punct.colon', true);
        if (in_array($f['relation'] ?? null, ['consequence', 'contrast', 'condition', 'rapid_change'], true)) return $this->answer('punct.dash', true);
        if (($f['relation'] ?? null) === 'enumeration') {
            if (($f['generalizing_word'] ?? null) !== true) return $this->unknown();
            if (($f['list_position'] ?? null) === 'after') return $this->answer('punct.colon', true);
            if (($f['list_position'] ?? null) === 'before') return $this->answer('punct.dash', true);
        }
        return $this->unknown();
    }

    /** Exact lexical data only; sense is mandatory for homonyms. */
    private function exception(string $family, array $f): ?array
    {
        if (!is_string($f['word'] ?? null)) return null;
        $matches = [];
        foreach ($this->data(false) as $row) {
            if ($row['kind'] !== 'exception' || $row['family'] !== $family || $row['lexeme'] !== $f['word']) continue;
            if ($row['sense'] !== '' && $row['sense'] !== ($f['sense'] ?? null)) return $this->unknown();
            $matches[] = $row;
        }
        if (count($matches) > 1) return $this->unknown();
        return $matches === [] ? null : $this->answer($matches[0]['id']);
    }

    private function booleans(array $f, array $keys): bool
    {
        foreach ($keys as $key) if (!is_bool($f[$key] ?? null)) return false;
        return true;
    }

    private function member(string $id, string $letter): bool
    {
        foreach ($this->data(false) as $row) {
            if ($row['id'] === $id) return in_array($letter, explode(',', $row['features']), true);
        }
        return false;
    }

    private function answer(string $id, bool $punctuation = false): array
    {
        foreach ($this->data($punctuation) as $row) {
            if ($row['id'] === $id) return ['status' => 'known', 'rule_id' => $id,
                'writing' => $row['writing'], 'exception' => $row['kind'] === 'exception', 'evidence' => $row];
        }
        return $this->unknown();
    }

    private function unknown(): array
    {
        return ['status' => 'unknown', 'reason' => 'evidence.missing_or_ambiguous', 'writing' => null];
    }

    private function data(bool $punctuation): array
    {
        $table = $punctuation ? 'rita_comm_punct_rule' : 'rita_comm_spelling_rule';
        $gen = $this->mem->tableGen($table);
        if (($this->generation[$table] ?? null) !== $gen) {
            $this->cache[$table] = $this->mem->rows('SELECT * FROM ' . $table);
            $this->generation[$table] = $gen;
        }
        return $this->cache[$table];
    }
}
