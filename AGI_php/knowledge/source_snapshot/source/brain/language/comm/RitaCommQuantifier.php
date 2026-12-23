<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaCommInflection.php';

/** Cardinal noun government; numeral spelling and free-text parsing are separate. */
final class RitaCommQuantifier
{
    private array $cache = [];
    private array $generation = [];
    private RitaCommInflection $inflection;

    public function __construct(private RitaMemory $mem)
    {
        $this->inflection = new RitaCommInflection($mem);
    }

    /**
     * Inflect an ordinary full adjective modifying a resolved cardinal noun group.
     * Condition: context has case, gender (m/f/n), animate (bool), position
     * (internal/preposed; postposed separately) and lexically_regular=true.
     * Detached postposition needs explicit modifier_scope=whole_group and noun_domain;
     * see selectDetachedModifierSlots for direct and oblique agreement scope.
     * An explicit lexical_reading selects separate SQL-backed quantity meanings;
     * see lexicalModifierForm for its stricter structural conditions.
     * Internal feminine few preserves both normative variants, nominative first;
     * the result describes adjective forms, not a completed or parsed sentence.
     * Source: Rozental, Handbook of Practical Stylistics, section Agreement of
     * Attributes in Combinations with Numerals Two, Three, Four (paragraph title).
     * Example: modifierForm('2', $lemma, ['case'=>'nom', 'gender'=>'n',
     * 'animate'=>false, 'position'=>'internal', 'lexically_regular'=>true], $lexemeId).
     */
    public function modifierForm(string $quantity, string $lemma, array $context, ?string $lexemeId = null): array
    {
        $number = $this->classifyInteger($quantity);
        if ($number['status'] !== 'known') return $number;
        $case = $context['case'] ?? null;
        $gender = $context['gender'] ?? null;
        $animate = $context['animate'] ?? null;
        $position = $context['position'] ?? null;
        if (!in_array($case, ['nom', 'gen', 'dat', 'acc', 'ins', 'prep'], true)
            || !in_array($gender, ['m', 'f', 'n'], true) || !is_bool($animate)
            || !in_array($position, ['internal', 'preposed', 'postposed'], true)
            || (array_key_exists('detached', $context) && !is_bool($context['detached']))) {
            return ['status' => 'unknown', 'reason' => 'modifier.context.incomplete'];
        }
        if (array_key_exists('lexical_reading', $context)) {
            return $this->lexicalModifierForm($number, $lemma, $context, $lexemeId);
        }
        // Absence in a small exception lexicon is not evidence of regularity.
        if (($context['lexically_regular'] ?? null) !== true) {
            return ['status' => 'unknown', 'reason' => 'modifier.lexical_reading.unresolved'];
        }
        if ($number['nominal_magnitude']) {
            return ['status' => 'unknown', 'reason' => 'quantity.nominal_magnitude'];
        }
        if (($context['detached'] ?? false) === true) {
            $slots = $this->selectDetachedModifierSlots($number, $context);
        } elseif ($position === 'postposed') {
            $slots = $this->selectIntegratedPostposedSlots($number, $context);
        } else {
            $slots = $this->selectModifierSlots($number, $case, $gender, $animate, $position);
        }
        if ($slots['status'] !== 'known') return $slots;
        $observations = array_column($this->data('rita_comm_quant_modifier'), null, 'id');
        $evidence = $observations[$slots['observation']] ?? null;
        if ($evidence === null || $evidence['source'] === ''
            || (isset($slots['evidence_kind']) && $evidence['kind'] !== $slots['evidence_kind'])) {
            return ['status' => 'unknown', 'reason' => 'modifier.evidence.unattested', 'forms' => []];
        }
        $base = ['quantity' => $number['quantity'], 'number_class' => $number['class'],
            'phrase_case' => $case, 'gender' => $gender, 'animate' => $animate,
            'position' => $position, 'detached' => $context['detached'] ?? false,
            'modifier_scope' => $context['modifier_scope'] ?? null, 'evidence' => $evidence];
        $forms = [];
        foreach ($slots['grams'] as $rank => $gram) {
            $result = $this->inflection->inflect($lemma, $gram, 'ADJ', null, $lexemeId);
            if ($result['status'] !== 'known') {
                return $base + ['status' => 'unknown', 'reason' => 'modifier.inflection.unresolved',
                    'gram' => $gram, 'inflection' => $result, 'forms' => []];
            }
            foreach ($result['forms'] as $form) {
                $forms[] = ['gram' => $gram, 'preference_rank' => $rank] + $form;
            }
        }
        return $base + ['status' => 'known', 'forms' => $forms];
    }

    /**
     * Select oblique plural agreement for an integrated postposed attribute.
     * Condition: explicit non-detachment, whole-group attachment, countable/measure
     * noun, syntactic_role=attribute, ordinary full reading and positive non-unit cardinal.
     * Direct cases abstain: this branch neither imports detached agreement nor
     * decides whether an adjective is a predicate or should be set off by commas.
     * Source: Russian Grammar (1980), vol. II, Syntax of Word Combinations,
     * section Quantitative Nominal Combinations, oblique-case agreement;
     * Rozental, Practical Stylistics, Agreement of Attributes, postposition paragraph.
     * Example: modifierForm('2', $lemma, ['case'=>'dat', 'gender'=>'n',
     * 'animate'=>false, 'position'=>'postposed', 'detached'=>false,
     * 'modifier_scope'=>'whole_group', 'syntactic_role'=>'attribute', 'noun_domain'=>'countable',
     * 'lexically_regular'=>true], $lexemeId).
     */
    private function selectIntegratedPostposedSlots(array $number, array $context): array
    {
        $unknown = ['status' => 'unknown', 'forms' => []];
        if (($context['syntactic_role'] ?? null) !== 'attribute') {
            return $unknown + ['reason' => 'modifier.postposed.role.unresolved'];
        }
        if (($context['detached'] ?? null) !== false
            || ($context['modifier_scope'] ?? null) !== 'whole_group') {
            return $unknown + ['reason' => 'modifier.postposed.attachment.unresolved'];
        }
        if (!in_array($context['noun_domain'] ?? null, ['countable', 'measure'], true)
            || $number['quantity'] === '0' || $number['class'] === 'one'
            || $number['nominal_magnitude']
            || !in_array($context['case'], ['gen', 'dat', 'ins', 'prep'], true)) {
            return $unknown + ['reason' => 'modifier.postposed.scope.unsupported'];
        }
        return ['status' => 'known', 'observation' => 'integrated_postposed_oblique',
            'evidence_kind' => 'integrated_attribute', 'grams' => [$context['case'] . '_pl']];
    }

    /**
     * Select plural agreement for a detached attribute referring to the entire group.
     * Condition: externally established detachment, postposition, ordinary full
     * adjective, whole-group attachment and a positive non-unit cardinal count.
      * Nominative, inanimate accusative and four oblique cases; simple animate few
      * has a separate evidence-backed accusative branch. This does not decide
     * punctuation or infer attachment, and must not reuse internal genitive government.
     * Source: Rozental, Handbook of Spelling and Literary Editing, section
     * Agreement of Attributes, paragraph Attributes after Numeral-Noun Combinations.
     * Example: modifierForm('2', $lemma, ['case'=>'nom', 'gender'=>'n',
     * 'animate'=>false, 'position'=>'postposed', 'detached'=>true,
     * 'modifier_scope'=>'whole_group', 'noun_domain'=>'countable',
     * 'lexically_regular'=>true], $lexemeId).
     */
    private function selectDetachedModifierSlots(array $number, array $context): array
    {
        $unknown = ['status' => 'unknown', 'forms' => []];
        if ($context['position'] !== 'postposed'
            || ($context['modifier_scope'] ?? null) !== 'whole_group') {
            return $unknown + ['reason' => 'modifier.detached.attachment.unresolved'];
        }
        if (!in_array($context['noun_domain'] ?? null, ['countable', 'measure'], true)
            || $number['quantity'] === '0' || $number['class'] === 'one'
             || $number['nominal_magnitude']) {
             return $unknown + ['reason' => 'modifier.detached.scope.unsupported'];
         }
         if ($context['case'] === 'acc' && $context['animate']) {
             return $this->selectDetachedAnimateSlots($number, $context);
         }
        if (in_array($context['case'], ['gen', 'dat', 'ins', 'prep'], true)) {
            return ['status' => 'known', 'observation' => 'detached_postposed_oblique',
                'evidence_kind' => 'detached_attribute', 'grams' => [$context['case'] . '_pl']];
        }
        $gram = $context['case'] === 'nom' ? 'nom_pl' : 'acc_pl_inan';
         return ['status' => 'known', 'observation' => 'detached_postposed_direct',
             'evidence_kind' => 'detached_attribute', 'grams' => [$gram]];
     }

    /**
     * Select animate accusative plural, not internal cardinal genitive government.
     * Condition: validated detached whole-group postposition, animate countable
     * noun, ordinary adjective and a simple cardinal in the SQL-defined few class.
     * Compound few and other counts abstain pending their own evidence; the
     * syncretic spelling does not turn the adjective's syntactic case into genitive.
     * Source: Rozental, Handbook of Spelling and Literary Editing, Agreement of
     * Attributes, paragraph Attributes after Numeral-Noun Combinations;
     * Russian Grammar (1980), vol. I, Adjectives, Accusative and Animacy.
     * Example: modifierForm('2', $lemma, ['case'=>'acc', 'gender'=>'m',
     * 'animate'=>true, 'position'=>'postposed', 'detached'=>true,
     * 'modifier_scope'=>'whole_group', 'noun_domain'=>'countable',
     * 'lexically_regular'=>true], $lexemeId).
     */
    private function selectDetachedAnimateSlots(array $number, array $context): array
    {
        if ($context['noun_domain'] !== 'countable'
            || !$number['simple'] || $number['class'] !== 'few') {
            return ['status' => 'unknown', 'reason' => 'modifier.detached.animate.scope.unsupported',
                'forms' => []];
        }
        return ['status' => 'known', 'observation' => 'detached_postposed_animate_few',
            'evidence_kind' => 'detached_attribute', 'grams' => ['acc_pl_anim']];
    }

    /**
     * Inflect a lexical quantity modifier without treating it as ordinary agreement.
     * Condition: explicit sense, preposed non-detached modifier, positive non-unit
     * cardinal, nominative or inanimate accusative and a resolved noun domain.
     * Approximation and evaluative emphasis remain distinct semantic annotations;
     * neither is converted into an exact count, inequality or numerical interval.
     * Source: Rozental, Handbook of Practical Stylistics, Agreement of Attributes
     * with Numerals, paragraph Attributes with the Meanings Full and Good;
     * Ushakov, Explanatory Dictionary, quantity senses of the selected SQL entries.
     * Example: modifierForm('2', $lemma, ['case'=>'nom', 'gender'=>'m',
     * 'animate'=>false, 'position'=>'preposed', 'detached'=>false,
     * 'noun_domain'=>'measure', 'lexical_reading'=>'approximate_emphatic']).
     */
    private function lexicalModifierForm(array $number, string $lemma, array $context, ?string $lexemeId): array
    {
        $unknown = ['status' => 'unknown', 'forms' => []];
        if ($context['position'] !== 'preposed' || ($context['detached'] ?? null) !== false
            || !in_array($context['case'], ['nom', 'acc'], true)
            || $context['animate'] !== false || $number['quantity'] === '0'
            || $number['class'] === 'one' || $number['nominal_magnitude']) {
            return $unknown + ['reason' => 'modifier.lexical_scope.unsupported'];
        }
        $domain = $context['noun_domain'] ?? null;
        if (!in_array($domain, ['measure', 'countable'], true)) {
            return $unknown + ['reason' => 'modifier.noun_domain.unresolved'];
        }
        $matches = [];
        foreach ($this->data('rita_comm_quant_lexical_modifier') as $row) {
            if ($row['lemma'] === $lemma && $row['sense'] === $context['lexical_reading']
                && ($lexemeId === null || $row['lexeme_id'] === $lexemeId)) $matches[] = $row;
        }
        if (count($matches) !== 1) {
            return $unknown + ['reason' => 'modifier.lexical_reading.unattested', 'evidence' => $matches];
        }
        $row = $matches[0];
        if ($row['kind'] !== 'quantity_modifier' || $row['source'] === ''
            || !in_array($row['noun_domain'], ['measure', 'countable'], true)
            || ($row['noun_domain'] === 'measure' && $domain !== 'measure')) {
            return $unknown + ['reason' => 'modifier.lexical_evidence.unsupported', 'evidence' => $row];
        }
        // Genitive plural here is lexical, including feminine few; not preposed agreement.
        $gram = 'gen_pl';
        $result = $this->inflection->inflect($lemma, $gram, 'ADJ', null, $row['lexeme_id']);
        $base = ['quantity' => $number['quantity'], 'number_class' => $number['class'],
            'phrase_case' => $context['case'], 'position' => $context['position'],
            'lexical_reading' => $row['sense'], 'semantic_effect' => $row['meaning'],
            'quantity_interpretation' => $row['quantity_interpretation'], 'evidence' => $row];
        if ($result['status'] !== 'known' || ($result['forms'] ?? []) === []) {
            return $base + $unknown + ['reason' => 'modifier.inflection.unresolved', 'inflection' => $result];
        }
        $forms = [];
        foreach ($result['forms'] as $form) {
            $forms[] = ['gram' => $gram, 'preference_rank' => 0, 'exception' => true,
                'exception_kind' => 'lexical_quantity'] + $form;
        }
        return $base + ['status' => 'known', 'forms' => $forms];
    }

    /**
     * Separate internal cardinal government from attributes preceding the group.
     * Condition: validated context and an ordinary countable singular-gender noun;
     * plural-only, detached, fractional and lexical special readings are excluded.
     * Source: Rozental, Practical Stylistics, Agreement of Attributes with Numerals;
     * Russian Grammar (1980), vol. II, Quantitative Nominal Combinations.
     * Example: internal selectModifierSlots($number, 'nom', 'f', false, 'internal').
     */
    private function selectModifierSlots(array $number, string $case, string $gender, bool $animate, string $position): array
    {
        if ($number['class'] === 'one') {
            $gram = $case . '_sg_' . $gender;
            if ($case === 'acc' && $gender === 'm') $gram .= $animate ? '_anim' : '_inan';
            $id = 'single';
            $grams = [$gram];
        } elseif (!in_array($case, ['nom', 'acc'], true)) {
            $id = 'oblique';
            $grams = [$case . '_pl'];
        } elseif ($position === 'preposed') {
            if ($case === 'acc' && $animate && $number['class'] === 'few' && !$number['simple']) {
                return ['status' => 'unknown', 'reason' => 'modifier.compound_animate.preposed'];
            }
            $id = 'preposed';
            $grams = [$case === 'nom' ? 'nom_pl' : ($animate ? 'acc_pl_anim' : 'acc_pl_inan')];
        } elseif ($case === 'acc' && $animate && $number['class'] === 'few' && $number['simple']) {
            $id = 'animate_few';
            $grams = ['gen_pl'];
        } elseif ($number['class'] === 'few') {
            $id = $gender === 'f' ? 'few_feminine' : 'few_masculine_neuter';
            $grams = $gender === 'f' ? ['nom_pl', 'gen_pl'] : ['gen_pl'];
        } else {
            $id = 'many';
            $grams = ['gen_pl'];
        }
        return ['status' => 'known', 'observation' => $id, 'grams' => $grams];
    }

    /**
     * Select an attested noun form inside a cardinal phrase, not an isolated plural.
     * Condition: nonnegative integer digits, SQL lexical profile, external phrase case.
     * Source: Rozental, Handbook of Practical Stylistics, Numerals with Nouns;
     * Russian Grammar (1980), vol. I, Numerals, Combinations with Nouns.
     * Example: $engine->nounForm('22', 'geroy', 'acc').
     */
    public function nounForm(string $quantity, string $profileId, string $case = 'nom'): array
    {
        $number = $this->classifyInteger($quantity);
        if ($number['status'] !== 'known') return $number;
        $profiles = array_column($this->data('rita_comm_quant_noun'), null, 'id');
        $profile = $profiles[$profileId] ?? null;
        if ($profile === null) return ['status' => 'unknown', 'reason' => 'noun.unattested'];
        if (!in_array($profile['kind'], ['countable', 'count_accent'], true)) {
            return ['status' => 'unknown', 'reason' => 'noun.countability', 'evidence' => $profile];
        }
        $slot = $this->selectNounSlot($number, $case, (bool)$profile['animate']);
        if ($slot['status'] !== 'known') return $slot;
        $base = ['quantity' => $number['quantity'], 'number_class' => $number['class'],
            'phrase_case' => $case, 'noun_gram' => $slot['gram'], 'relation' => $slot['relation'],
            'profile_id' => $profileId, 'source' => $profile['source']];

        if ($profile['kind'] === 'count_accent' && $slot['relation'] === 'direct_count'
            && $slot['gram'] === 'gen_sg') {
            return $base + $this->countAccentForm($profile);
        }

        if ($number['class'] !== 'one' && $slot['relation'] === 'agreement'
            && !(bool)$profile['regular_oblique']) {
            return $base + $this->countObliqueForm($profileId, $slot['gram']);
        }

        // A lexical count form is not the ordinary genitive plural of the lemma.
        $exceptions = [];
        foreach ($this->data('rita_comm_quant_exception') as $row) {
            if ($row['profile_id'] === $profileId && $row['relation'] === $slot['relation']
                && $row['gram'] === $slot['gram']) $exceptions[] = $row;
        }
        if ($exceptions !== []) {
            $forms = [];
            foreach ($exceptions as $row) {
                if ($row['kind'] !== 'count_form' || $row['word'] === '') {
                    return $base + ['status' => 'unknown', 'reason' => 'exception.unresolved', 'evidence' => $row];
                }
                $forms[] = ['word' => $row['word'], 'stress' => $row['stress_char'] === null
                    ? null : (int)$row['stress_char'], 'exception' => true, 'source' => $row['source']];
            }
            return $base + ['status' => 'known', 'forms' => $forms];
        }
        $result = $this->inflection->inflect(
            $profile['lemma'], $slot['gram'], 'NOUN', null, $profile['lexeme_id']
        );
        return $base + ['status' => $result['status'], 'inflection' => $result,
            'forms' => $result['forms'] ?? [], 'reason' => $result['reason'] ?? null];
    }

    /**
     * Resolve a lexical paucal accent separately from ordinary genitive singular.
     * Condition: SQL count_accent profile, direct-case few government and an
     * attested count_stress observation matching the ordinary inflected spelling.
     * Missing, conflicting or invalid evidence abstains; no suffix-based shift.
     * Source: Rozental, Handbook of Practical Stylistics, section Numerals with
     * Nouns, paragraph Stress in Combinations with Two, Three, Four; Zaliznyak,
     * Grammatical Dictionary, selected entries and special counting forms.
     * Example: internal countAccentForm($profile), via nounForm('22', $id, 'nom').
     */
    private function countAccentForm(array $profile): array
    {
        $ordinary = $this->inflection->inflect($profile['lemma'], 'gen_sg', 'NOUN', null, $profile['lexeme_id']);
        if ($ordinary['status'] !== 'known') {
            return ['status' => 'unknown', 'reason' => 'count.accent.base_unresolved',
                'inflection' => $ordinary, 'forms' => []];
        }
        $evidence = [];
        foreach ($this->data('rita_comm_quant_exception') as $row) {
            if ($row['profile_id'] === $profile['id'] && $row['relation'] === 'direct_count'
                && $row['gram'] === 'gen_sg') $evidence[] = $row;
        }
        if (count($evidence) !== 1) {
            return ['status' => 'unknown', 'reason' => 'count.accent.evidence_unresolved',
                'evidence' => $evidence, 'forms' => []];
        }
        $row = $evidence[0];
        $letters = mb_str_split($row['word'], 1, 'UTF-8');
        $stress = $row['stress_char'] === null ? null : (int)$row['stress_char'];
        $vowels = array_column($this->data('rita_comm_inflect_letter'), 'letter');
        if ($row['kind'] !== 'count_stress' || $row['source'] === '' || $stress === null
            || !isset($letters[$stress]) || !in_array($letters[$stress], $vowels, true)) {
            return ['status' => 'unknown', 'reason' => 'count.accent.invalid', 'forms' => []];
        }
        // An accent exception must not silently replace an unrelated inflected word.
        if (count($ordinary['forms']) !== 1 || $ordinary['forms'][0]['word'] !== $row['word']) {
            return ['status' => 'unknown', 'reason' => 'count.accent.spelling_conflict',
                'inflection' => $ordinary, 'evidence' => $evidence, 'forms' => []];
        }
        return ['status' => 'known', 'forms' => [['word' => $row['word'], 'stress' => $stress,
            'ordinary_stress' => $ordinary['forms'][0]['stress'], 'exception' => true,
            'exception_kind' => 'count_stress', 'source' => $row['source']]], 'evidence' => $evidence];
    }

    /**
     * Resolve lexical count obliques separately from the ordinary plural paradigm.
     * Condition: non-unit cardinal, oblique plural agreement and a lexical profile
     * explicitly excluding ordinary plural substitution. Each slot needs evidence;
     * an absent or conflicting observation never falls back to ordinary inflection.
     * Source: Rozental, Practical Stylistics, section Numerals with Nouns,
     * paragraph Use of the Words Person and People; Zaliznyak, dictionary entry
     * for the selected lexeme, special numeral combinations (SQL source field).
     * Example: internal countObliqueForm('chelovek', 'dat_pl').
     */
    private function countObliqueForm(string $profileId, string $gram): array
    {
        if (!in_array($gram, ['gen_pl', 'dat_pl', 'ins_pl', 'prep_pl'], true)) {
            return ['status' => 'unknown', 'reason' => 'count.oblique.slot', 'forms' => []];
        }
        $evidence = [];
        foreach ($this->data('rita_comm_quant_exception') as $row) {
            if ($row['profile_id'] === $profileId && $row['relation'] === 'agreement'
                && $row['gram'] === $gram) $evidence[] = $row;
        }
        if ($evidence === []) {
            return ['status' => 'unknown', 'reason' => 'count.oblique.unattested', 'forms' => []];
        }
        $forms = [];
        foreach ($evidence as $row) {
            if ($row['kind'] !== 'count_oblique' || $row['word'] === '' || $row['source'] === '') {
                return ['status' => 'unknown', 'reason' => 'count.oblique.evidence',
                    'evidence' => $evidence, 'forms' => []];
            }
            $forms[] = ['word' => $row['word'], 'stress' => $row['stress_char'] === null
                ? null : (int)$row['stress_char'], 'exception' => true,
                'exception_kind' => 'count_oblique', 'source' => $row['source']];
        }
        return ['status' => 'known', 'forms' => $forms, 'evidence' => $evidence];
    }

    /**
     * Classify an integer by its terminal digits without machine-integer overflow.
     * Condition: ASCII digits only; decimals, signs and collective readings abstain.
     * Source: Russian Grammar (1980), Numerals, Simple and Compound Cardinals.
     * Example: $engine->classifyInteger('00112') returns class=many.
     */
    public function classifyInteger(string $quantity): array
    {
        if (preg_match('/\A[0-9]+\z/D', $quantity) !== 1) {
            return ['status' => 'unknown', 'reason' => 'quantity.not_nonnegative_integer'];
        }
        $quantity = ltrim($quantity, '0');
        if ($quantity === '') $quantity = '0';
        $classes = array_column($this->data('rita_comm_quant_class'), null, 'id');
        foreach (['teen', 'one', 'few', 'many', 'magnitude'] as $id) {
            if (!isset($classes[$id])) return ['status' => 'unknown', 'reason' => 'number.class.unattested'];
        }
        $tail = (int)substr($quantity, -2);
        $unit = (int)substr($quantity, -1);
        $teen = $classes['teen'];
        if ($tail >= (int)$teen['lower_bound'] && $tail <= (int)$teen['upper_bound']) {
            $class = 'many';
        } elseif ($unit >= (int)$classes['one']['lower_bound'] && $unit <= (int)$classes['one']['upper_bound']) {
            $class = 'one';
        } elseif ($unit >= (int)$classes['few']['lower_bound'] && $unit <= (int)$classes['few']['upper_bound']) {
            $class = 'few';
        } else {
            $class = 'many';
        }
        return ['status' => 'known', 'quantity' => $quantity, 'class' => $class,
            'simple' => strlen($quantity) === 1,
            'nominal_magnitude' => strlen($quantity) > 3
                && (int)substr($quantity, -3) >= (int)$classes['magnitude']['lower_bound']
                && (int)substr($quantity, -3) <= (int)$classes['magnitude']['upper_bound'],
            'evidence' => $classes[$class]];
    }

    /**
     * Distinguish direct-case government from oblique-case agreement.
     * Condition: classified cardinal, resolved animacy, one of six phrase cases.
     * Simple animate accusative few differs from compound few; no free variation inferred.
     * Source: Rozental, Handbook, Declension of Compound Numerals (accusative);
     * Russian Grammar (1980), Numeral-Noun Combinations in Oblique Cases.
     * Example: internal selectNounSlot($number, 'dat', true).
     */
    private function selectNounSlot(array $number, string $case, bool $animate): array
    {
        if (!in_array($case, ['nom', 'gen', 'dat', 'acc', 'ins', 'prep'], true)) {
            return ['status' => 'unknown', 'reason' => 'case.unsupported'];
        }
        if ($number['nominal_magnitude'] && $case !== 'nom' && $case !== 'acc') {
            return ['status' => 'unknown', 'reason' => 'quantity.nominal_magnitude'];
        }
        $class = $number['class'];
        if ($class === 'one') {
            $gram = $case . '_sg';
            $relation = 'agreement';
        } elseif ($case === 'nom' || $case === 'acc') {
            $animateFew = $case === 'acc' && $animate && $number['simple'] && $class === 'few';
            $gram = $class === 'few' && !$animateFew ? 'gen_sg' : 'gen_pl';
            $relation = $animateFew ? 'animate_few' : 'direct_count';
        } else {
            $gram = $case . '_pl';
            $relation = 'agreement';
        }
        return ['status' => 'known', 'gram' => $gram, 'relation' => $relation];
    }

    /** SQL observations only; generation-aware. Source: RitaMemory contract. Example: data($table). */
    private function data(string $table): array
    {
        if (!in_array($table, ['rita_comm_quant_class', 'rita_comm_quant_noun', 'rita_comm_quant_exception',
            'rita_comm_quant_modifier', 'rita_comm_quant_lexical_modifier', 'rita_comm_inflect_letter'], true)) return [];
        $gen = $this->mem->tableGen($table);
        if (($this->generation[$table] ?? null) !== $gen) {
            $this->cache[$table] = $this->mem->rows('SELECT * FROM ' . $table . ' ORDER BY id');
            $this->generation[$table] = $gen;
        }
        return $this->cache[$table];
    }
}
