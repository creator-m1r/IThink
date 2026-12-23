<?php
declare(strict_types=1);

require_once __DIR__ . '/../../infra/RitaMemory.php';

/** Cohesion operations over externally resolved discourse, not a raw-text parser. */
final class RitaCommCohesion
{
    private array $cache = [];
    private ?string $generation = null;
    private array $objectForms = [];
    private ?string $objectGeneration = null;
    private array $prepositionPolicies = [];
    private array $prepositionalForms = [];
    private ?string $prepositionalGeneration = null;

    public function __construct(private RitaMemory $mem) {}

    /**
     * Dispatch a cohesion operation; unknown operations abstain.
     * Condition: input satisfies the selected method's evidence contract.
     * Source: Valgina, Text Theory, section Text Cohesion.
     * Example: analyze('reference', $resolvedReference).
     */
    public function analyze(string $operation, array $input): array
    {
        return match ($operation) {
            'reference' => $this->resolveReference($input),
            'reference_choice' => $this->chooseReference($input),
            'substitute_reference' => $this->substituteReference($input),
            'substitute_object' => $this->substituteObliqueReference($input),
            'substitute_prepositional_object' => $this->substitutePrepositionalReference($input),
            'reference_choice' => $this->selectReferenceRealization($input),
            'lexical' => $this->lexicalLink($input),
            'connector' => $this->selectConnector($input),
            'information' => $this->informationOrder($input),
            'paragraph' => $this->buildParagraph($input),
            'topic' => $this->topicBoundary($input),
            'dialogue' => $this->linkAnswer($input),
            default => $this->unknown('operation_unknown'),
        };
    }

    /**
     * Choose retention or safe pronominal substitution of a repeated noun phrase.
     * Condition: externally resolved identity, original surface, style, editorial
     * flags and sentence/paragraph positions. Only adjacent sentences within one
     * paragraph enter substitution; distance is a conservative editing policy,
     * not a grammatical ban on distant anaphora. Precision and emphasis override
     * repetition avoidance. Technical terminology takes a separate retention branch.
     * Source: Valgina, Text Theory, section Lexical Means of Cohesion, paragraph
     * Lexical Repetition; Rozental, Practical Stylistics, section Use of Pronouns,
     * paragraph Ambiguity of Personal Pronouns. Local policy: SQL evidence cards.
     * Example: analyze('reference_choice', $resolvedMentionsAndEditingContext).
     */
    public function chooseReference(array $in): array
    {
        $a = $in['antecedent'] ?? null;
        $m = $in['mention'] ?? null;
        if (!is_array($a) || !is_array($m)
            || !$this->strings($a, ['entity_id', 'sense_id', 'lemma', 'paragraph_id'])
            || !$this->strings($m, ['entity_id', 'sense_id', 'lemma', 'paragraph_id', 'text'])) {
            return $this->unknown('reference_choice_mentions_incomplete');
        }
        if ($a['entity_id'] !== $m['entity_id'] || $a['sense_id'] !== $m['sense_id']
            || $a['lemma'] !== $m['lemma']) return $this->unknown('substitution_not_repetition');
        foreach (['precision_required', 'emphasis_required', 'terminological'] as $flag) {
            if (!is_bool($in[$flag] ?? null)) return $this->unknown('reference_choice_context_incomplete');
        }
        if (!is_int($a['sentence_index'] ?? null) || !is_int($m['sentence_index'] ?? null)
            || $a['sentence_index'] < 0 || $m['sentence_index'] <= $a['sentence_index']) {
            return $this->unknown('reference_choice_positions_unresolved');
        }
        if (!in_array($in['style'] ?? null, ['neutral', 'conversational', 'technical'], true)) {
            return $this->unknown('reference_choice_style_unsupported');
        }
        if (($in['use'] ?? null) !== 'anaphoric' || ($in['binding'] ?? null) !== 'nonreflexive') {
            return $this->unknown('reference_requires_separate_binding');
        }

        $policy = null;
        if ($in['precision_required'] || $in['emphasis_required']
            || ($in['style'] === 'technical' && $in['terminological'])) {
            $policy = 'reference_choice_precision';
        } elseif ($a['paragraph_id'] !== $m['paragraph_id']
            || $m['sentence_index'] - $a['sentence_index'] !== 1) {
            $policy = 'reference_choice_distance';
        }

        $replacement = null;
        if ($policy === null) {
            if (($m['role'] ?? null) === 'subject') {
                $replacement = $this->substituteReference($in);
            } elseif (($m['role'] ?? null) === 'object') {
                if (!is_string($m['preposition'] ?? null)) {
                    return $this->unknown('reference_choice_preposition_missing');
                }
                $replacement = $m['preposition'] === ''
                    ? $this->substituteObliqueReference($in)
                    : $this->substitutePrepositionalReference($in);
            } else return $this->unknown('substitution_scope_unsupported');
            if ($replacement['status'] !== 'known') {
                if (($replacement['reason'] ?? null) !== 'antecedent_ambiguous') return $replacement;
                $policy = 'reference_choice_ambiguity';
            } else $policy = 'reference_choice_local';
        }
        $row = $this->row($policy);
        if (!$row || $row['kind'] !== 'reference_choice' || $row['source'] === '') {
            return $this->unknown('reference_choice_data_missing');
        }
        $substitute = $policy === 'reference_choice_local';
        return $this->known($row, [
            'decision' => $substitute ? 'substitute' : 'retain',
            'expression' => $substitute ? ($replacement['phrase'] ?? $replacement['expression']) : $m['text'],
            'original_expression' => $m['text'], 'referent_id' => $m['entity_id'],
            'sense_id' => $m['sense_id'], 'style' => $in['style'],
            'normative_error' => false, 'recommendation_only' => true,
            'substitution' => $substitute ? $replacement : null,
            'candidates' => $replacement['candidates'] ?? [],
        ]);
    }

    /**
     * Choose lexical repetition or an already supported personal-pronoun realization.
     * Condition: same resolved entity/sense/lemma, exact original surface, ordered
     * sentence indices, paragraph/topic IDs and explicit stylistic evidence. This
     * conservative editing policy only proposes a pronoun in the next sentence
     * of the same paragraph/topic; distance is not a grammatical prohibition.
     * Source: Rozental, Practical Stylistics, section Use of Pronouns, paragraph
     * Ambiguity of Personal Pronouns; Valgina, Text Theory, sections Lexical
     * Repetition and Pronominal Cohesion. The adjacency gate is a project policy.
     * Example: analyze('reference_choice', $resolvedRepetition + ['style'=>'scientific',
     * 'terminological'=>true, 'precision_required'=>true, 'emphatic_repeat'=>false]).
     */
    public function selectReferenceRealization(array $in): array
    {
        $a = $in['antecedent'] ?? null;
        $m = $in['mention'] ?? null;
        if (!is_array($a) || !is_array($m)
            || !$this->strings($a, ['entity_id', 'sense_id', 'lemma', 'paragraph_id', 'topic_id'])
            || !$this->strings($m, ['entity_id', 'sense_id', 'lemma', 'surface', 'paragraph_id', 'topic_id'])) {
            return $this->unknown('reference_choice_mention_incomplete');
        }
        if ($a['entity_id'] !== $m['entity_id'] || $a['sense_id'] !== $m['sense_id']
            || $a['lemma'] !== $m['lemma']) return $this->unknown('substitution_not_repetition');
        if (($in['use'] ?? null) !== 'anaphoric') {
            return $this->unknown('reference_requires_separate_binding');
        }
        if (!is_int($a['sentence_index'] ?? null) || !is_int($m['sentence_index'] ?? null)
            || $a['sentence_index'] < 0 || $m['sentence_index'] <= $a['sentence_index']) {
            return $this->unknown('reference_choice_order_unresolved');
        }
        if (!in_array($in['style'] ?? null,
            ['scientific', 'official', 'publicistic', 'literary', 'colloquial'], true)
            || !is_bool($in['terminological'] ?? null)
            || !is_bool($in['precision_required'] ?? null)
            || !is_bool($in['emphatic_repeat'] ?? null)) {
            return $this->unknown('reference_choice_style_incomplete');
        }

        $retention = null;
        if ($in['precision_required'] || ($in['terminological']
            && in_array($in['style'], ['scientific', 'official'], true))) {
            $retention = 'reference_precision';
        } elseif ($in['emphatic_repeat']) {
            $retention = 'reference_emphasis';
        } elseif ($a['paragraph_id'] !== $m['paragraph_id'] || $a['topic_id'] !== $m['topic_id']) {
            $retention = 'reference_reanchor';
        } elseif ($m['sentence_index'] - $a['sentence_index'] !== 1) {
            $retention = 'reference_distance';
        }
        if ($retention !== null) return $this->retainReference($retention, $m);

        // Reuse case-specific ambiguity checks, including oblique-form syncretism.
        if (($m['role'] ?? null) === 'subject' && ($m['case'] ?? null) === 'nom') {
            $proposal = $this->substituteReference($in);
        } elseif (($m['role'] ?? null) === 'object' && ($m['preposition'] ?? null) === '') {
            $proposal = $this->substituteObliqueReference($in);
        } elseif (($m['role'] ?? null) === 'object' && is_string($m['preposition'] ?? null)
            && trim($m['preposition']) !== '') {
            $proposal = $this->substitutePrepositionalReference($in);
        } else {
            return $this->unknown('reference_choice_scope_unsupported');
        }
        if ($proposal['status'] !== 'known') {
            // Ambiguity licenses retention only if the intended entity is among
            // the attested candidates; missing evidence is not an editing verdict.
            if (($proposal['reason'] ?? null) === 'antecedent_ambiguous'
                && in_array($m['entity_id'], $proposal['candidates'] ?? [], true)) {
                return $this->retainReference('reference_competition', $m)
                    + ['candidates' => $proposal['candidates']];
            }
            return $proposal;
        }
        $row = $this->row('reference_local_pronoun');
        if (!$row || $row['kind'] !== 'reference_preference' || $row['source'] === '') {
            return $this->unknown('reference_choice_data_missing');
        }
        return $this->known($row, ['decision' => 'pronoun', 'expression' => $proposal['expression'],
            'original_expression' => $m['surface'], 'referent_id' => $m['entity_id'],
            'sense_id' => $m['sense_id'], 'substitution' => $proposal,
            'normative_error' => false, 'requires_context_review' => true]);
    }

    /**
     * Preserve the exact supplied mention, not a regenerated lemma or synonym.
     * Condition: a verified repetition and a sourced retention observation.
     * Source: Valgina, Text Theory, section Lexical Repetition, paragraph Cohesive
     * Function; source and policy qualifications are stored with the observation.
     * Example: retainReference('reference_precision', $resolvedMention).
     */
    private function retainReference(string $id, array $mention): array
    {
        $row = $this->row($id);
        if (!$row || $row['kind'] !== 'reference_preference' || $row['source'] === '') {
            return $this->unknown('reference_choice_data_missing');
        }
        return $this->known($row, ['decision' => 'repeat', 'expression' => $mention['surface'],
            'original_expression' => $mention['surface'], 'referent_id' => $mention['entity_id'],
            'sense_id' => $mention['sense_id'], 'normative_error' => false,
            'requires_context_review' => true]);
    }

    /**
     * Resolve third-person anaphora only to a unique compatible accessible entity.
     * Condition: complete candidate set with explicit accessibility and referent
     * compatibility; singular candidates also have gender, all have number.
     * Deictic, reflexive, possessive and propositional uses take separate branches.
     * Source: Rozental, Practical Stylistics, section Use of Pronouns;
     * Russian Grammar (1980), Morphology, section Pronominal Nouns.
     * Example: resolveReference(['marker'=>'she','use'=>'anaphoric',
     * 'candidates_complete'=>true,'candidates'=>$entities]).
     */
    public function resolveReference(array $in): array
    {
        $row = $this->row((string)($in['marker'] ?? ''));
        if (!$row || $row['kind'] !== 'pronoun') return $this->unknown('pronoun_unknown');
        // These readings require speaker, subject or proposition binding, not proximity.
        if ($row['relation_code'] !== 'entity' || ($in['use'] ?? null) !== 'anaphoric') {
            return $this->unknown('reference_requires_separate_binding');
        }
        if (($in['candidates_complete'] ?? null) !== true || !is_array($in['candidates'] ?? null)) {
            return $this->unknown('candidate_scope_incomplete');
        }
        $matches = [];
        $seen = [];
        foreach ($in['candidates'] as $entity) {
            if (!is_array($entity) || !$this->strings($entity, ['id', 'number'])
                || !in_array($entity['number'], ['sg', 'pl'], true)
                || !is_bool($entity['accessible'] ?? null)
                || !is_bool($entity['compatible'] ?? null) || isset($seen[$entity['id']])) {
                return $this->unknown('candidate_evidence_missing');
            }
            $seen[$entity['id']] = true;
            if (!$entity['accessible']) continue;
            if ($entity['number'] === 'sg' && !in_array($entity['gender'] ?? null, ['m', 'f', 'n'], true)) {
                return $this->unknown('candidate_gender_missing');
            }
            if (!$entity['compatible'] || $entity['number'] !== $row['number_code']) continue;
            if ($row['number_code'] === 'sg' && $entity['gender'] !== $row['gender_code']) continue;
            $matches[] = $entity['id'];
        }
        if (count($matches) !== 1) {
            return $this->unknown($matches === [] ? 'antecedent_missing' : 'antecedent_ambiguous')
                + ['candidates' => $matches];
        }
        return $this->known($row, ['referent_id' => $matches[0], 'expression' => $row['expression']]);
    }

    /**
     * Replace a repeated nominative subject with an unambiguous third-person pronoun.
     * Condition: antecedent and mention name the same entity and sense with the
     * same lemma; the complete accessible candidate set leaves exactly that one
     * compatible entity for the SQL-backed number/gender form. Non-subject cases,
     * deixis, propositions and ambiguous competitors abstain instead of guessing.
     * Source: Rozental, Practical Stylistics, section Use of Pronouns; Valgina,
     * Text Theory, section Pronominal Cohesion and Lexical Repetition.
     * Example: analyze('substitute_reference', ['antecedent'=>$a,
     * 'mention'=>$b,'candidates_complete'=>true,'candidates'=>$entities]).
     */
    public function substituteReference(array $in): array
    {
        $rule = $this->row('anaphoric_subject_substitution');
        if (!$rule || $rule['kind'] !== 'substitution' || $rule['relation_code'] !== 'entity') {
            return $this->unknown('substitution_data_missing');
        }
        $antecedent = $in['antecedent'] ?? null;
        $mention = $in['mention'] ?? null;
        if (!is_array($antecedent) || !is_array($mention)
            || !$this->strings($antecedent, ['entity_id', 'sense_id', 'lemma'])
            || !$this->strings($mention, ['entity_id', 'sense_id', 'lemma', 'number', 'case', 'role'])) {
            return $this->unknown('substitution_mention_incomplete');
        }
        if ($antecedent['entity_id'] !== $mention['entity_id']
            || $antecedent['sense_id'] !== $mention['sense_id']
            || $antecedent['lemma'] !== $mention['lemma']) {
            return $this->unknown('substitution_not_repetition');
        }
        if ($mention['case'] !== 'nom' || $mention['role'] !== 'subject'
            || !in_array($mention['number'], ['sg', 'pl'], true)) {
            return $this->unknown('substitution_scope_unsupported');
        }
        $gender = $mention['gender'] ?? null;
        if ($mention['number'] === 'sg' && !in_array($gender, ['m', 'f', 'n'], true)) {
            return $this->unknown('substitution_gender_missing');
        }
        if (($in['candidates_complete'] ?? null) !== true || !is_array($in['candidates'] ?? null)) {
            return $this->unknown('candidate_scope_incomplete');
        }

        $compatible = [];
        $seen = [];
        foreach ($in['candidates'] as $candidate) {
            if (!is_array($candidate) || !$this->strings($candidate, ['id', 'number'])
                || !in_array($candidate['number'], ['sg', 'pl'], true)
                || !is_bool($candidate['accessible'] ?? null)
                || !is_bool($candidate['compatible'] ?? null) || isset($seen[$candidate['id']])) {
                return $this->unknown('candidate_evidence_missing');
            }
            $seen[$candidate['id']] = true;
            if ($candidate['number'] === 'sg'
                && !in_array($candidate['gender'] ?? null, ['m', 'f', 'n'], true)) {
                return $this->unknown('candidate_gender_missing');
            }
            if (!$candidate['accessible'] || !$candidate['compatible']
                || $candidate['number'] !== $mention['number']) continue;
            if ($mention['number'] === 'sg' && $candidate['gender'] !== $gender) continue;
            $compatible[] = $candidate['id'];
        }
        if ($compatible !== [$mention['entity_id']]) {
            return $this->unknown($compatible === [] ? 'antecedent_missing' : 'antecedent_ambiguous')
                + ['candidates' => $compatible];
        }

        $pronouns = [];
        foreach (['he', 'she', 'it', 'they'] as $id) {
            $row = $this->row($id);
            if (!$row || $row['kind'] !== 'pronoun' || $row['relation_code'] !== 'entity'
                || $row['number_code'] !== $mention['number']) continue;
            if ($mention['number'] === 'sg' && $row['gender_code'] !== $gender) continue;
            $pronouns[] = $row;
        }
        if (count($pronouns) !== 1) return $this->unknown('pronoun_form_unresolved');

        return $this->known($rule, ['referent_id' => $mention['entity_id'],
            'sense_id' => $mention['sense_id'], 'replaced_lemma' => $mention['lemma'],
            'expression' => $pronouns[0]['expression'], 'pronoun_id' => $pronouns[0]['id'],
            'gram' => ['case' => 'nom', 'number' => $mention['number'],
                'gender' => $mention['number'] === 'sg' ? $gender : null]]);
    }

    /**
     * Replace a repeated nonreflexive object with an attested oblique pronoun.
     * Condition: same entity/sense/lemma, explicit object government, no preposition,
     * complete accessible candidates, anaphoric use and nonreflexive binding.
     * Ambiguity is checked against surface forms, not nominative gender: masculine
     * and neuter pronouns can share an oblique form. Possessives and prepositional
     * allomorphs require separate branches and never fall through to this one.
     * Source: Rozental, Practical Stylistics, section Use of Pronouns, paragraph
     * Ambiguity of Personal Pronouns; Russian Grammar (1980), vol. I, Morphology,
     * section Pronominal Nouns, paragraph Declension of Personal Pronouns.
     * Example: analyze('substitute_object', ['antecedent'=>$a, 'mention'=>$object,
     * 'use'=>'anaphoric', 'binding'=>'nonreflexive', 'government_verified'=>true,
     * 'candidates_complete'=>true, 'candidates'=>$entities]).
     */
    public function substituteObliqueReference(array $in): array
    {
        $rule = $this->row('anaphoric_object_substitution');
        if (!$rule || $rule['kind'] !== 'substitution' || $rule['relation_code'] !== 'entity'
            || $rule['source'] === '') return $this->unknown('substitution_data_missing');
        $a = $in['antecedent'] ?? null;
        $m = $in['mention'] ?? null;
        if (!is_array($a) || !is_array($m)
            || !$this->strings($a, ['entity_id', 'sense_id', 'lemma'])
            || !$this->strings($m, ['entity_id', 'sense_id', 'lemma', 'number', 'case', 'role'])) {
            return $this->unknown('substitution_mention_incomplete');
        }
        if ($a['entity_id'] !== $m['entity_id'] || $a['sense_id'] !== $m['sense_id']
            || $a['lemma'] !== $m['lemma']) return $this->unknown('substitution_not_repetition');
        if (($in['use'] ?? null) !== 'anaphoric' || ($in['binding'] ?? null) !== 'nonreflexive') {
            return $this->unknown('reference_requires_separate_binding');
        }
        if ($m['role'] !== 'object' || !in_array($m['case'], ['gen', 'dat', 'acc', 'ins'], true)
            || ($m['preposition'] ?? null) !== '' || ($in['government_verified'] ?? null) !== true
            || !in_array($m['number'], ['sg', 'pl'], true)) {
            return $this->unknown('substitution_object_scope_unsupported');
        }
        if ($m['number'] === 'sg' && !in_array($m['gender'] ?? null, ['m', 'f', 'n'], true)) {
            return $this->unknown('substitution_gender_missing');
        }
        $target = $this->obliquePronounForm($m['number'], $m['gender'] ?? null, $m['case']);
        if ($target === null) return $this->unknown('pronoun_form_unresolved');
        if (($in['candidates_complete'] ?? null) !== true || !is_array($in['candidates'] ?? null)) {
            return $this->unknown('candidate_scope_incomplete');
        }
        $matches = [];
        $seen = [];
        foreach ($in['candidates'] as $c) {
            if (!is_array($c) || !$this->strings($c, ['id', 'number'])
                || !in_array($c['number'], ['sg', 'pl'], true)
                || !is_bool($c['accessible'] ?? null) || !is_bool($c['compatible'] ?? null)
                || isset($seen[$c['id']])) return $this->unknown('candidate_evidence_missing');
            $seen[$c['id']] = true;
            if ($c['number'] === 'sg' && !in_array($c['gender'] ?? null, ['m', 'f', 'n'], true)) {
                return $this->unknown('candidate_gender_missing');
            }
            if ($c['id'] === $m['entity_id'] && ($c['number'] !== $m['number']
                || ($m['number'] === 'sg' && $c['gender'] !== $m['gender']))) {
                return $this->unknown('candidate_target_morphology_conflict');
            }
            if (!$c['accessible'] || !$c['compatible']) continue;
            $form = $this->obliquePronounForm($c['number'], $c['gender'] ?? null, $m['case']);
            if ($form === null) return $this->unknown('candidate_pronoun_form_unresolved');
            // Compare oblique realizations even when the nominative genders differ.
            if ($form['expression'] === $target['expression']) $matches[] = $c['id'];
        }
        if ($matches !== [$m['entity_id']]) {
            return $this->unknown($matches === [] ? 'antecedent_missing' : 'antecedent_ambiguous')
                + ['candidates' => $matches];
        }
        return $this->known($rule, ['referent_id' => $m['entity_id'], 'sense_id' => $m['sense_id'],
            'replaced_lemma' => $m['lemma'], 'expression' => $target['expression'],
            'pronoun_id' => $target['pronoun_id'], 'paradigm' => $target['paradigm'],
            'gram' => ['case' => $m['case'], 'number' => $m['number'],
                'gender' => $m['number'] === 'sg' ? $m['gender'] : null],
            'role' => 'object', 'preposition' => '', 'binding' => 'nonreflexive',
            'form_source' => 'kb/07-pronouns-numerals.sql']);
    }

    /**
     * Replace a repeated prepositional object with an attested third-person form.
     * Condition: same entity/sense/lemma, explicit nonreflexive anaphoric object,
     * verified government, exact SQL preposition profile and complete candidates.
     * Initial-n allomorphs and preposition exceptions are separate data branches;
     * neither is produced by concatenating a letter with a bare oblique form.
     * Source: Russian Grammar (1980), vol. I, Morphology, section Pronominal
     * Nouns, paragraph Third-Person Pronouns after Prepositions; Rozental,
     * Handbook of Spelling and Style, section Use of Pronouns.
     * Example: analyze('substitute_prepositional_object', ['antecedent'=>$a,
     * 'mention'=>$object,'preposition_id'=>'prep_to_dat','use'=>'anaphoric',
     * 'binding'=>'nonreflexive','government_verified'=>true,
     * 'candidates_complete'=>true,'candidates'=>$entities]).
     */
    public function substitutePrepositionalReference(array $in): array
    {
        $rule = $this->row('anaphoric_prepositional_object_substitution');
        if (!$rule || $rule['kind'] !== 'substitution' || $rule['relation_code'] !== 'entity'
            || $rule['source'] === '') return $this->unknown('substitution_data_missing');
        $a = $in['antecedent'] ?? null;
        $m = $in['mention'] ?? null;
        if (!is_array($a) || !is_array($m)
            || !$this->strings($a, ['entity_id', 'sense_id', 'lemma'])
            || !$this->strings($m, ['entity_id', 'sense_id', 'lemma', 'number', 'case', 'role', 'preposition'])
            || !$this->strings($in, ['preposition_id'])) {
            return $this->unknown('substitution_mention_incomplete');
        }
        if ($a['entity_id'] !== $m['entity_id'] || $a['sense_id'] !== $m['sense_id']
            || $a['lemma'] !== $m['lemma']) return $this->unknown('substitution_not_repetition');
        if (($in['use'] ?? null) !== 'anaphoric' || ($in['binding'] ?? null) !== 'nonreflexive') {
            return $this->unknown('reference_requires_separate_binding');
        }
        if ($m['role'] !== 'object' || ($in['government_verified'] ?? null) !== true
            || !in_array($m['case'], ['gen', 'dat', 'acc', 'ins', 'prep'], true)
            || !in_array($m['number'], ['sg', 'pl'], true)) {
            return $this->unknown('substitution_prepositional_scope_unsupported');
        }
        if ($m['number'] === 'sg' && !in_array($m['gender'] ?? null, ['m', 'f', 'n'], true)) {
            return $this->unknown('substitution_gender_missing');
        }
        $policy = $this->prepositionPolicy($in['preposition_id'], $m['preposition'], $m['case']);
        if ($policy === null) return $this->unknown('preposition_policy_unresolved');
        $target = $this->prepositionalPronounForm($policy, $m['number'], $m['gender'] ?? null, $m['case']);
        if ($target === null) return $this->unknown('pronoun_form_unresolved');
        if (($in['candidates_complete'] ?? null) !== true || !is_array($in['candidates'] ?? null)) {
            return $this->unknown('candidate_scope_incomplete');
        }
        $matches = [];
        $seen = [];
        foreach ($in['candidates'] as $c) {
            if (!is_array($c) || !$this->strings($c, ['id', 'number'])
                || !in_array($c['number'], ['sg', 'pl'], true)
                || !is_bool($c['accessible'] ?? null) || !is_bool($c['compatible'] ?? null)
                || isset($seen[$c['id']])) return $this->unknown('candidate_evidence_missing');
            $seen[$c['id']] = true;
            if ($c['number'] === 'sg' && !in_array($c['gender'] ?? null, ['m', 'f', 'n'], true)) {
                return $this->unknown('candidate_gender_missing');
            }
            if ($c['id'] === $m['entity_id'] && ($c['number'] !== $m['number']
                || ($m['number'] === 'sg' && $c['gender'] !== $m['gender']))) {
                return $this->unknown('candidate_target_morphology_conflict');
            }
            if (!$c['accessible'] || !$c['compatible']) continue;
            $form = $this->prepositionalPronounForm($policy, $c['number'], $c['gender'] ?? null, $m['case']);
            if ($form === null) return $this->unknown('candidate_pronoun_form_unresolved');
            if ($form['expression'] === $target['expression']) $matches[] = $c['id'];
        }
        if ($matches !== [$m['entity_id']]) {
            return $this->unknown($matches === [] ? 'antecedent_missing' : 'antecedent_ambiguous')
                + ['candidates' => $matches];
        }
        return $this->known($rule, ['referent_id' => $m['entity_id'], 'sense_id' => $m['sense_id'],
            'replaced_lemma' => $m['lemma'], 'expression' => $target['expression'],
            'phrase' => $policy['expression'] . ' ' . $target['expression'],
            'pronoun_id' => $target['pronoun_id'], 'gram' => ['case' => $m['case'],
                'number' => $m['number'], 'gender' => $m['number'] === 'sg' ? $m['gender'] : null],
            'role' => 'object', 'preposition_id' => $policy['id'],
            'preposition' => $policy['expression'], 'allomorph_policy' => $policy['policy_code'],
            'binding' => 'nonreflexive', 'form_source' => $target['form_source']]);
    }

    /**
     * Resolve an exact preposition, governed case and allomorph policy.
     * Condition: one SQL profile matches all three supplied identifiers.
     * Source: Russian Grammar (1980), vol. I, Morphology, section Pronouns.
     * Example: prepositionPolicy('prep_to_dat', $surface, 'dat').
     */
    private function prepositionPolicy(string $id, string $expression, string $case): ?array
    {
        $this->loadPrepositionalData();
        $row = $this->prepositionPolicies[$id] ?? null;
        return $row !== null && $row['expression'] === $expression && $row['case_code'] === $case
            && in_array($row['policy_code'], ['initial_n', 'bare_exception'], true) ? $row : null;
    }

    /**
     * Select an attested initial-n allomorph or the explicit bare-form exception.
     * Condition: exact SQL policy and third-person number/gender/case evidence.
     * Source: Russian Grammar (1980), vol. I, Morphology, section Pronouns.
     * Example: prepositionalPronounForm($policy, 'sg', 'f', 'dat').
     */
    private function prepositionalPronounForm(array $policy, string $number, ?string $gender, string $case): ?array
    {
        if ($policy['policy_code'] === 'bare_exception') {
            $form = $this->obliquePronounForm($number, $gender, $case);
            return $form === null ? null : $form + ['form_source' => 'kb/07-pronouns-numerals.sql'];
        }
        if ($policy['policy_code'] !== 'initial_n') return null;
        $this->loadPrepositionalData();
        $genderKey = $number === 'pl' ? '' : (string)$gender;
        $key = $number . ':' . $genderKey . ':' . $case;
        $form = $this->prepositionalForms[$key] ?? null;
        if ($form === null || $form['source'] === '') return null;
        $marker = null;
        foreach (['he', 'she', 'it', 'they'] as $id) {
            $candidate = $this->row($id);
            if (!$candidate || $candidate['number_code'] !== $number) continue;
            if ($number === 'sg' && $candidate['gender_code'] !== $gender) continue;
            if ($marker !== null) return null;
            $marker = $candidate;
        }
        return $marker === null ? null : ['expression' => $form['expression'],
            'pronoun_id' => $marker['id'], 'form_source' => 'kb/99-comm-cohesion-prepositional.sql'];
    }

    private function loadPrepositionalData(): void
    {
        $gen = $this->mem->tableGen('rita_comm_preposition_policy') . ':'
            . $this->mem->tableGen('rita_comm_prepositional_pronoun');
        if ($this->prepositionalGeneration === $gen) return;
        $this->prepositionPolicies = array_column(
            $this->mem->rows('SELECT * FROM rita_comm_preposition_policy'), null, 'id');
        $this->prepositionalForms = [];
        foreach ($this->mem->rows('SELECT * FROM rita_comm_prepositional_pronoun') as $row) {
            $key = $row['number_code'] . ':' . $row['gender_code'] . ':' . $row['case_code'];
            if (isset($this->prepositionalForms[$key])) {
                $this->prepositionalForms[$key] = null;
            } else {
                $this->prepositionalForms[$key] = $row;
            }
        }
        $this->prepositionalGeneration = $gen;
    }

    /**
     * Read whole suppletive forms from the existing morphology without copying it.
     * Condition: SQL third-person entity marker, exact case/number slot and one
     * empty-stem PRON lexeme; missing or conflicting evidence abstains.
     * The legacy storage-number suffix is supplied by an explicit SQL contract;
     * it is not the grammatical number of the discourse referent.
     * Source: Russian Grammar (1980), vol. I, Morphology, Pronominal Nouns,
     * paragraph Declension of Personal Pronouns; kb/07-pronouns-numerals.sql.
     * Example: obliquePronounForm('sg', 'f', 'dat').
     */
    private function obliquePronounForm(string $number, ?string $gender, string $case): ?array
    {
        $markers = [];
        foreach (['he', 'she', 'it', 'they'] as $id) {
            $r = $this->row($id);
            if (!$r || $r['kind'] !== 'pronoun' || $r['relation_code'] !== 'entity'
                || $r['number_code'] !== $number) continue;
            if ($number === 'sg' && $r['gender_code'] !== $gender) continue;
            $markers[] = $r;
        }
        if (count($markers) !== 1) return null;
        $marker = $markers[0];
        $storage = $this->row('personal_oblique_storage');
        if (!$storage || $storage['kind'] !== 'morphology_contract' || $storage['source'] === ''
            || !in_array($storage['number_code'], ['sg', 'pl'], true)) return null;
        $gen = $this->mem->tableGen('rita_lemma') . ':' . $this->mem->tableGen('rita_ending');
        if ($this->objectGeneration !== $gen) {
            $this->objectForms = [];
            $this->objectGeneration = $gen;
        }
        $gram = $case . '_' . $storage['number_code'];
        $key = $marker['expression'] . ':' . $gram;
        if (!array_key_exists($key, $this->objectForms)) {
            $lexemes = $this->mem->rows('SELECT paradigm, stem FROM rita_lemma WHERE lemma = ? AND pos = ?',
                [$marker['expression'], 'PRON']);
            $form = null;
            if (count($lexemes) === 1 && $lexemes[0]['stem'] === '') {
                $rows = $this->mem->rows('SELECT ending FROM rita_ending WHERE paradigm = ? AND gram = ?',
                    [$lexemes[0]['paradigm'], $gram]);
                if (count($rows) === 1 && trim($rows[0]['ending']) !== '') {
                    $form = ['expression' => $rows[0]['ending'], 'paradigm' => $lexemes[0]['paradigm']];
                }
            }
            $this->objectForms[$key] = $form;
        }
        $form = $this->objectForms[$key];
        return $form === null ? null : $form + ['pronoun_id' => $marker['id']];
    }

    /**
     * License repetition or an attested synonym without changing the referent.
     * Condition: both mentions have the same explicit entity and sense ID;
     * a synonym additionally matches an attested directional SQL lexical pair.
     * Source: Valgina, Text Theory, section Lexical Means of Cohesion.
     * Example: lexicalLink(['kind'=>'repetition','left'=>$a,'right'=>$b]).
     */
    public function lexicalLink(array $in): array
    {
        $a = $in['left'] ?? null;
        $b = $in['right'] ?? null;
        if (!is_array($a) || !is_array($b) || !$this->strings($a, ['entity_id', 'sense_id', 'lemma'])
            || !$this->strings($b, ['entity_id', 'sense_id', 'lemma'])) return $this->unknown('mention_evidence_missing');
        if ($a['entity_id'] !== $b['entity_id'] || $a['sense_id'] !== $b['sense_id']) {
            return $this->unknown('referent_or_sense_changed');
        }
        if (($in['kind'] ?? null) === 'repetition') {
            if ($a['lemma'] !== $b['lemma']) return $this->unknown('not_lexical_repetition');
            $row = $this->row('repetition');
        } elseif (($in['kind'] ?? null) === 'synonym') {
            $row = $this->row((string)($in['pair_id'] ?? ''));
            if (!$row || $row['kind'] !== 'synonym' || $row['expression'] !== $a['lemma']
                || $row['alternative'] !== $b['lemma'] || $row['relation_code'] !== $a['sense_id']) {
                return $this->unknown('synonym_unattested');
            }
        } else return $this->unknown('lexical_kind_unknown');
        return $row ? $this->known($row, ['referent_id' => $a['entity_id']]) : $this->unknown('data_missing');
    }

    /**
     * Select a conjunction or introductory expression by a resolved relation.
     * Condition: two distinct discourse units; relation verified independently;
     * ambiguous marker readings require an explicit reading matching SQL data.
     * Source: Rozental, Handbook, sections Introductory Words and Conjunctions.
     * Example: selectConnector(['marker'=>'therefore','relation'=>'consequence',
     * 'verified'=>true,'left_id'=>'cause1','right_id'=>'effect1']).
     */
    public function selectConnector(array $in): array
    {
        $row = $this->row((string)($in['marker'] ?? ''));
        if (!$row || !in_array($row['kind'], ['conjunction', 'introductory', 'adverb'], true)) {
            return $this->unknown('connector_unknown');
        }
        if (!$this->strings($in, ['left_id', 'right_id', 'relation'])
            || $in['left_id'] === $in['right_id'] || ($in['verified'] ?? null) !== true
            || $in['relation'] !== $row['relation_code']) return $this->unknown('relation_unresolved');
        if ($row['reading_code'] !== '' && ($in['reading'] ?? null) !== $row['reading_code']) {
            return $this->unknown('marker_reading_ambiguous');
        }
        return $this->known($row, ['expression' => $row['expression'],
            'left_id' => $in['left_id'], 'right_id' => $in['right_id'],
            'punctuation_scope' => 'requires_clause_analysis']);
    }

    /**
     * Order already grammatical, independently movable theme/rheme constituents.
     * Condition: neutral intonation and certified syntactic mobility; never infer
     * topic from subjecthood or invert a focused construction automatically.
     * Source: Russian Grammar (1980), Syntax, section Actual Sentence Division.
     * Example: informationOrder(['neutral'=>true,'movable'=>true,'units'=>$parts]).
     */
    public function informationOrder(array $in): array
    {
        if (($in['neutral'] ?? null) !== true || ($in['movable'] ?? null) !== true
            || !is_array($in['units'] ?? null) || $in['units'] === []) return $this->unknown('information_scope_missing');
        $groups = ['theme' => [], 'rheme' => []];
        $seen = [];
        foreach ($in['units'] as $unit) {
            if (!is_array($unit) || !$this->strings($unit, ['id', 'text', 'role'])
                || !isset($groups[$unit['role']]) || isset($seen[$unit['id']])) return $this->unknown('information_unit_unresolved');
            $seen[$unit['id']] = true;
            $groups[$unit['role']][] = $unit;
        }
        if ($groups['theme'] === [] || $groups['rheme'] === []) return $this->unknown('theme_or_rheme_missing');
        $units = array_merge($groups['theme'], $groups['rheme']);
        $row = $this->row('theme_rheme');
        return $row ? $this->known($row, ['units' => $units, 'text' => implode(' ', array_column($units, 'text'))])
            : $this->unknown('data_missing');
    }

    /**
     * Assemble an argumentative paragraph: thesis, sourced reasons, conclusion.
     * Condition: single topic; unique unit IDs; each reason supports the thesis;
     * conclusion follows from all supplied reasons (certified semantic links).
     * Source: Valgina, Text Theory, section Paragraph and Complex Syntactic Whole.
     * Example: buildParagraph(['units'=>$annotatedArgument]).
     * This is one paragraph genre, not a universal requirement for every paragraph.
     */
    public function buildParagraph(array $in): array
    {
        if (!is_array($in['units'] ?? null) || count($in['units']) < 3) return $this->unknown('argument_units_missing');
        $groups = ['thesis' => [], 'reason' => [], 'conclusion' => []];
        $topic = null;
        $seen = [];
        foreach ($in['units'] as $unit) {
            if (!is_array($unit) || !$this->strings($unit, ['id', 'text', 'topic_id', 'role', 'source'])
                || !isset($groups[$unit['role']]) || isset($seen[$unit['id']])
                || ($unit['standalone'] ?? null) !== true) return $this->unknown('paragraph_unit_unresolved');
            $topic ??= $unit['topic_id'];
            if ($topic !== $unit['topic_id']) return $this->unknown('paragraph_topic_changed');
            $seen[$unit['id']] = true;
            $groups[$unit['role']][] = $unit;
        }
        if (count($groups['thesis']) !== 1 || count($groups['conclusion']) !== 1 || $groups['reason'] === []) {
            return $this->unknown('argument_structure_invalid');
        }
        $thesis = $groups['thesis'][0];
        $conclusion = $groups['conclusion'][0];
        foreach ($groups['reason'] as $reason) {
            if (($reason['supports'] ?? null) !== $thesis['id'] || ($reason['verified'] ?? null) !== true) {
                return $this->unknown('reason_support_unresolved');
            }
        }
        $basis = $conclusion['basis'] ?? null;
        if (!is_array($basis) || !array_is_list($basis) || ($conclusion['verified'] ?? null) !== true) {
            return $this->unknown('conclusion_basis_unresolved');
        }
        foreach ($basis as $id) if (!is_string($id)) return $this->unknown('conclusion_basis_unresolved');
        $expected = array_column($groups['reason'], 'id');
        sort($expected);
        sort($basis);
        if ($basis !== $expected) return $this->unknown('conclusion_basis_mismatch');
        $units = array_merge([$thesis], $groups['reason'], [$conclusion]);
        $row = $this->row('argument_paragraph');
        return $row ? $this->known($row, ['topic_id' => $topic, 'units' => $units,
            'text' => implode(' ', array_column($units, 'text'))]) : $this->unknown('data_missing');
    }

    /**
     * Mark a new paragraph for a certified topic change; retain a continuation.
     * Condition: externally identified old/new topics and verified transition.
     * Source: Valgina, Text Theory, section Text Segmentation.
     * Example: topicBoundary(['previous_topic'=>'a','next_topic'=>'b','verified'=>true]).
     */
    public function topicBoundary(array $in): array
    {
        if (!$this->strings($in, ['previous_topic', 'next_topic']) || ($in['verified'] ?? null) !== true) {
            return $this->unknown('topic_evidence_missing');
        }
        $changed = $in['previous_topic'] !== $in['next_topic'];
        $row = $this->row($changed ? 'topic_change' : 'topic_continue');
        return $row ? $this->known($row, ['new_paragraph' => $changed,
            'previous_topic' => $in['previous_topic'], 'next_topic' => $in['next_topic']]) : $this->unknown('data_missing');
    }

    /**
     * Link an answer/clarification/abstention to its explicit question and focus.
     * Condition: matching question ID and topic; substantive answers fill the
     * requested slot, boolean answers carry polarity; no invented ellipsis fill.
     * Preserve the resolved slot value/polarity for downstream discourse consumers;
     * clarification and abstention must not supply a factual answer value.
     * Source: Russian Grammar (1980), Syntax, section Question-Answer Unities.
     * Example: linkAnswer(['question'=>$questionFrame,'answer'=>$answerFrame]).
     */
    public function linkAnswer(array $in): array
    {
        $q = $in['question'] ?? null;
        $a = $in['answer'] ?? null;
        if (!is_array($q) || !is_array($a) || !$this->strings($q, ['id', 'topic_id', 'slot'])
            || !$this->strings($a, ['question_id', 'topic_id', 'kind', 'text'])
            || $a['question_id'] !== $q['id'] || $a['topic_id'] !== $q['topic_id']) {
            return $this->unknown('dialogue_reference_unresolved');
        }
        if (in_array($a['kind'], ['clarification', 'abstention'], true)) {
            $row = $this->row($a['kind']);
        } elseif ($a['kind'] === 'answer') {
            if (($a['verified'] ?? null) !== true || ($a['slot'] ?? null) !== $q['slot']) {
                return $this->unknown('answer_focus_unresolved');
            }
            if ($q['slot'] === 'polarity' && !is_bool($a['polarity'] ?? null)) return $this->unknown('answer_polarity_missing');
            if ($q['slot'] !== 'polarity' && !$this->strings($a, ['value'])) return $this->unknown('answer_value_missing');
            $row = $this->row('question_answer');
        } else return $this->unknown('dialogue_kind_unknown');
        if (!$row) return $this->unknown('data_missing');
        $answered = $a['kind'] === 'answer';
        return $this->known($row, ['question_id' => $q['id'], 'topic_id' => $q['topic_id'],
            'slot' => $q['slot'], 'text' => $a['text'], 'answered' => $answered,
            'value' => $answered && $q['slot'] !== 'polarity' ? $a['value'] : null,
            'polarity' => $answered && $q['slot'] === 'polarity' ? $a['polarity'] : null]);
    }

    private function strings(array $in, array $keys): bool
    {
        foreach ($keys as $key) if (!is_string($in[$key] ?? null) || trim($in[$key]) === '') return false;
        return true;
    }

    private function known(array $row, array $result): array
    {
        return ['status' => 'known', 'rule_id' => $row['id'], 'source' => $row['source']] + $result;
    }

    private function unknown(string $reason): array
    {
        return ['status' => 'unknown', 'reason' => $reason, 'text' => null];
    }

    private function row(string $id): ?array
    {
        $gen = $this->mem->tableGen('rita_comm_cohesion');
        if ($this->generation !== $gen) {
            $this->cache = array_column($this->mem->rows('SELECT * FROM rita_comm_cohesion'), null, 'id');
            $this->generation = $gen;
        }
        return $this->cache[$id] ?? null;
    }
}
