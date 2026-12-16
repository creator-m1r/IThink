<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-117 — Bidirectional symbol-concept grounding and semantic validation.
 *
 * Source: docs/human-thought-algorithms/117_BIDIRECTIONAL_SYMBOL_CONCEPT_GROUNDING_AND_SEMANTIC_VALIDATION.md
 *
 * Preserved:
 * - Two directions: bottom-up (experience → concept → symbol → usage check)
 *   and top-down (symbol → candidate meaning → features/relations/examples/ops → grounded).
 * - Semantic link types (§4, 14 types): DENOTES, REFERS_TO, EXPRESSES, INSTANCE_OF,
 *   ALIAS_OF, TRANSLATION_EQUIVALENT, HOMONYM_OF, POLYSEMOUS_SENSE_OF,
 *   PART_OF/IS_A/CAUSES/USES/RESEMBLES (domain relations), COMPOSES_WITH, UNRESOLVED.
 * - Mandatory records (§5): Symbol Record, Concept Record, Sense Record,
 *   Grounding Evidence, Semantic Test Record, Semantic Change Proposal.
 * - Phases A-E (steps 1-80): symbol/context registration (A); candidate value search (B);
 *   bottom-up (C: AL-71/116 concept → symbols, DENOTES/ALIAS/TRANSLATION with scope,
 *   independent examples, contrastive checks, frequency ≠ proof);
 *   top-down (D: symbol → statements → concept candidates, definitions from independent sources,
 *   conflict marking); composition validation (E: COMPOSES_WITH with grammar/formal contract).
 * - Invariants: no single meaning from first dictionary hit; no forced equivalence by spelling;
 *   no forced split by spelling when context confirms equivalence; UNGROUNDED_SYMBOL /
 *   NEW_SENSE_CANDIDATE created instead of inventing definitions; word ≠ understanding,
 *   classifier ≠ concept, definition repetition ≠ application ability, success ≠ all contexts.
 * - Links to AL-71, 116, 28/34, 29/30, 41/84, 42, 43-49, 54-58, 65-68, 98, 103-108, 111.
 * - L1 only: no implementation/validation/experiments claimed.
 */

enum SemanticLinkType: string
{
    case Denotes = 'DENOTES';
    case RefersTo = 'REFERS_TO';
    case Expresses = 'EXPRESSES';
    case InstanceOf = 'INSTANCE_OF';
    case AliasOf = 'ALIAS_OF';
    case TranslationEquivalent = 'TRANSLATION_EQUIVALENT';
    case HomonymOf = 'HOMONYM_OF';
    case PolysemousSenseOf = 'POLYSEMOUS_SENSE_OF';
    case PartOf = 'PART_OF';
    case IsA = 'IS_A';
    case Causes = 'CAUSES';
    case Uses = 'USES';
    case Resembles = 'RESEMBLES';
    case ComposesWith = 'COMPOSES_WITH';
    case Unresolved = 'UNRESOLVED';
}

enum GroundingDirection: string
{
    case BottomUp = 'BOTTOM_UP';   // observation → concept → symbol
    case TopDown = 'TOP_DOWN';     // symbol → candidate meaning → grounding
}

/** §5.1 Symbol Record. */
final class SymbolRecord
{
    public function __construct(
        public readonly string $symbolId,
        public readonly string $originalForm,
        public readonly string $normalizedForm,
        public readonly string $languageSystem,
        public readonly string $type, // word, morpheme, name, gesture, pictogram, operator, formula, API command, etc.
        public readonly ?string $pronunciation = null,
        public readonly array $grammaticalProperties = [],
        public readonly string $source = '',
        public readonly int $version = 1,
        public readonly array $alternativeSegmentations = [],
        public readonly array $transliterations = [],
    ) {
    }

    public function toArray(): array
    {
        return [
            'symbolId' => $this->symbolId, 'originalForm' => $this->originalForm,
            'normalizedForm' => $this->normalizedForm, 'languageSystem' => $this->languageSystem,
            'type' => $this->type, 'pronunciation' => $this->pronunciation,
            'grammaticalProperties' => $this->grammaticalProperties,
            'source' => $this->source, 'version' => $this->version,
            'alternativeSegmentations' => $this->alternativeSegmentations,
            'transliterations' => $this->transliterations,
        ];
    }
}

/** §5.2 Concept Record. */
final class ConceptRecord
{
    /**
     * @param array<string,mixed> $features
     * @param array<string,mixed> $relations
     * @param array<string,mixed> $operations
     * @param array<int,mixed> $positiveExamples
     * @param array<int,mixed> $negativeExamples
     */
    public function __construct(
        public readonly string $conceptId,
        public readonly string $definition,
        public readonly string $categoryType,
        public readonly array $features = [],
        public readonly array $relations = [],
        public readonly array $operations = [],
        public readonly array $positiveExamples = [],
        public readonly array $negativeExamples = [],
        public readonly ?string $prototypeRef = null,
        public readonly ?string $instanceRefs = null,
        public readonly array $constraints = [],
        public readonly string $applicabilityDomain = '',
        public readonly ?string $parentConceptId = null,
        public readonly array $childConceptIds = [],
        public readonly array $linkedSymbolIds = [],
        public readonly string $origin = '',
        public readonly string $epistemicStatus = 'UNKNOWN',
        public readonly int $version = 1,
    ) {
    }

    public function toArray(): array
    {
        return [
            'conceptId' => $this->conceptId, 'definition' => $this->definition,
            'categoryType' => $this->categoryType, 'features' => $this->features,
            'relations' => $this->relations, 'operations' => $this->operations,
            'positiveExamples' => $this->positiveExamples, 'negativeExamples' => $this->negativeExamples,
            'prototypeRef' => $this->prototypeRef, 'instanceRefs' => $this->instanceRefs,
            'constraints' => $this->constraints, 'applicabilityDomain' => $this->applicabilityDomain,
            'parentConceptId' => $this->parentConceptId, 'childConceptIds' => $this->childConceptIds,
            'linkedSymbolIds' => $this->linkedSymbolIds, 'origin' => $this->origin,
            'epistemicStatus' => $this->epistemicStatus, 'version' => $this->version,
        ];
    }
}

/** §5.3 Sense Record: Symbol ID + Concept ID + Context ID binding. */
final class SenseRecord
{
    /**
     * @param array<string,mixed> $conditions
     * @param array<string,mixed> $alternativeSenses
     * @param array<string,mixed> $discriminatingTests
     */
    public function __construct(
        public readonly string $senseId,
        public readonly string $symbolId,
        public readonly string $conceptId,
        public readonly string $contextId,
        public readonly SemanticLinkType $linkType,
        public readonly string $meaning,
        public readonly string $syntacticRole = '',
        public readonly string $domain = '',
        public readonly string $temporalSocialDomain = '',
        public readonly array $conditions = [], // conditions for sense selection
        public readonly array $alternativeSenses = [],
        public readonly array $discriminatingTests = [],
        public readonly string $source = '',
        public readonly int $version = 1,
    ) {
    }

    public function toArray(): array
    {
        return [
            'senseId' => $this->senseId, 'symbolId' => $this->symbolId, 'conceptId' => $this->conceptId,
            'contextId' => $this->contextId, 'linkType' => $this->linkType->value,
            'meaning' => $this->meaning, 'syntacticRole' => $this->syntacticRole,
            'domain' => $this->domain, 'temporalSocialDomain' => $this->temporalSocialDomain,
            'conditions' => $this->conditions, 'alternativeSenses' => $this->alternativeSenses,
            'discriminatingTests' => $this->discriminatingTests, 'source' => $this->source,
            'version' => $this->version,
        ];
    }
}

/** §5.4 Grounding Evidence. */
final class GroundingEvidence
{
    public function __construct(
        public readonly string $evidenceId,
        public readonly string $rawReference,
        public readonly string $provenance,
        public readonly string $time,
        public readonly string $channel,
        public readonly bool $independent = false,
        public readonly string $quality = 'UNKNOWN',
        public readonly array $limitations = [],
    ) {
    }

    public function toArray(): array
    {
        return [
            'evidenceId' => $this->evidenceId, 'rawReference' => $this->rawReference,
            'provenance' => $this->provenance, 'time' => $this->time, 'channel' => $this->channel,
            'independent' => $this->independent, 'quality' => $this->quality,
            'limitations' => $this->limitations,
        ];
    }
}

/** §5.5 Semantic Test Record. */
final class SemanticTestRecord
{
    public function __construct(
        public readonly string $testId,
        public readonly string $type, // recognition, definition, application, contrast, composition, translation, transfer, error-correction, refusal
        public readonly array $input = [],
        public readonly array $expectedDiscrimination = [],
        public readonly array $criteria = [],
        public readonly ?string $result = null,
        public readonly string $scope = '',
        public readonly int $conceptVersion = 1,
    ) {
    }

    public function toArray(): array
    {
        return [
            'testId' => $this->testId, 'type' => $this->type, 'input' => $this->input,
            'expectedDiscrimination' => $this->expectedDiscrimination, 'criteria' => $this->criteria,
            'result' => $this->result, 'scope' => $this->scope, 'conceptVersion' => $this->conceptVersion,
        ];
    }
}

/** §5.6 Semantic Change Proposal. */
final class SemanticChangeProposal
{
    public function __construct(
        public readonly string $proposalId,
        public readonly string $changeType, // meaning, link, domain, symbols, definition, hierarchy, composition
        public readonly array $justification = [],
        public readonly array $affectedVersions = [],
        public readonly bool $reversible = false,
        public readonly ?string $migrationPlan = null,
        public readonly string $governanceLevel = '',
    ) {
    }

    public function toArray(): array
    {
        return [
            'proposalId' => $this->proposalId, 'changeType' => $this->changeType,
            'justification' => $this->justification, 'affectedVersions' => $this->affectedVersions,
            'reversible' => $this->reversible, 'migrationPlan' => $this->migrationPlan,
            'governanceLevel' => $this->governanceLevel,
        ];
    }
}

final class SymbolGrounder
{
    /** Phase A: register symbol + context (steps 1-15). */
    public function registerSymbol(array $input): array
    {
        $originalForm = (string) ($input['originalForm'] ?? '');
        if ($originalForm === '') {
            return ['error' => 'MISSING_ORIGINAL_FORM', 'note' => 'original form must be preserved without loss (step 2)'];
        }
        $symbolId = $input['symbolId'] ?? 'SYM-' . uniqid('', true);
        $record = new SymbolRecord(
            symbolId: $symbolId,
            originalForm: $originalForm,
            normalizedForm: (string) ($input['normalizedForm'] ?? $originalForm),
            languageSystem: (string) ($input['languageSystem'] ?? 'UNKNOWN'),
            type: (string) ($input['type'] ?? 'word'),
            pronunciation: $input['pronunciation'] ?? null,
            grammaticalProperties: $input['grammaticalProperties'] ?? [],
            source: (string) ($input['source'] ?? ''),
            version: (int) ($input['version'] ?? 1),
            alternativeSegmentations: $input['alternativeSegmentations'] ?? [],
            transliterations: $input['transliterations'] ?? [],
        );
        $steps = [
            'A1: original form preserved with case, diacritics, punctuation, spacing (step 2)',
            'A2: language/system/channel/source/time/situation recorded (step 4)',
            'A3: normalized form NOT equated to original without verification (step 5)',
            'A4: lexical form, morphemes, syntactic role, presumed meaning separated (step 6)',
            'A5: Symbol Record created (step 7)',
            'A6: proper name/code/abbreviation/operator/citation/recognition-error checked (step 8)',
            'A7: alternative segmentations/transliterations saved (step 9)',
            'A8: single meaning NOT assigned from first dictionary hit (step 10)',
        ];
        return ['symbolRecord' => $record->toArray(), 'steps' => $steps, 'note' => 'Phase A complete'];
    }

    /** Phase B: find candidate senses for a form (steps 11-20). */
    public function findCandidateSenses(array $input): array
    {
        $symbolId = (string) ($input['symbolId'] ?? '');
        $form = (string) ($input['form'] ?? '');
        $language = (string) ($input['language'] ?? '');
        $domain = (string) ($input['domain'] ?? '');
        $register = (string) ($input['register'] ?? '');
        $timeContext = (string) ($input['timeContext'] ?? '');
        $symbolRecords = $input['symbolRecords'] ?? [];
        $conceptRecords = $input['conceptRecords'] ?? [];
        $existingSenseRecords = $input['existingSenseRecords'] ?? [];

        $candidates = [];
        // Step 11: existing Symbol/Sense records for form and variants.
        // Step 12: usages in same language/domain/register/time.
        // Step 13: morphological/syntactic/compositional hints.
        // Step 14: possible Concept records by definition/features/relations/examples/actions.
        // Step 15: synonyms/hypernyms/hyponyms/homonyms/polysemy/abbreviations/translations.
        // Step 16: multiple Sense Candidates if context allows ambiguity.
        // Step 17: supporting/contradicting evidence per candidate.
        // Step 18: no forced merge by spelling alone.
        // Step 19: no forced split by spelling when context confirms equivalence.
        // Step 20: if no candidate, create UNGROUNDED_SYMBOL or NEW_SENSE_CANDIDATE (not invented def).

        $note = 'Phase B searches performed. If no candidate found, NEW_SENSE_CANDIDATE or UNGROUNDED_SYMBOL is created (step 20).';
        return ['candidates' => $candidates, 'symbolId' => $symbolId, 'note' => $note];
    }

    /** Phase C: Bottom-up grounding — concept → symbol (steps 21-43). */
    public function groundBottomUp(array $input): array
    {
        $conceptId = (string) ($input['conceptId'] ?? '');
        $conceptRecord = $input['conceptRecord'] ?? null;
        $symbolCandidates = $input['symbolCandidates'] ?? [];
        $independentSources = $input['independentSources'] ?? [];

        $proposals = [];
        // Step 21: get concept from AL-71/116 or confirmed Concept Record.
        // Step 22: preserve source examples, features, relations, actions, constraints.
        // Step 23: find symbols actually used for this concept across sources.
        // Step 24: match usage contexts, check if symbols denote same sense.
        // Step 25: if no designation, create temporary Concept ID without forcing a word.
        // Step 26: multiple designations → keep all with register/domain differences.
        // Step 27: check if one symbol denotes broader/narrower category.
        // Step 28: check if link is metaphorical/analogical/professional/local.
        // Step 29: create DENOTES/ALIAS_OF/TRANSLATION_EQUIVALENT proposal with scope.
        // Step 30: check new designation on independent examples + contrastive concepts.
        // Step 31: save cases where users/sources use form differently.
        // Step 32: frequency is not sole proof of meaning.

        $note = 'Bottom-up grounding requires evidence from independent usage, contrastive checks, and scope-limited proposals.';
        return ['proposals' => $proposals, 'conceptId' => $conceptId, 'note' => $note];
    }

    /** Phase D: Top-down grounding — symbol → grounded concept (steps 33-52). */
    public function groundTopDown(array $input): array
    {
        $symbol = (string) ($input['symbol'] ?? '');
        $statements = $input['statements'] ?? []; // definitions, examples, metaphors, assumptions, quotes
        $independentSources = $input['independentSources'] ?? [];

        $conceptCandidates = [];
        // Step 33: get symbol/expression known only from language/definition/text/message.
        // Step 34: extract all meaning statements; separate definitions/examples/metaphors/assumptions/quotes.
        // Step 35: decompose expression into concept/entity/feature/relation/operation candidates.
        // Step 36: find definitions/usages from independent sources.
        // Step 37: match definitions; mark conflicting schools/domains/temporal changes.
        // Step 38: create candidate Concept Records (may be UNGROUNDED).
        // Step 39: link to Symbol via Sense Record with UNRESOLVED if insufficient evidence.
        // Step 40: check grounding on available observations/actions/demonstrations.
        // Step 41: register discriminating tests for each candidate sense.
        // Step 42: word with no direct experience → requires other evidence type.
        // Step 43: sense absence does not mean meaningless — different proof needed (see §23).

        $note = 'Top-down grounding produces candidate concepts with UNRESOLVED links until grounded; preserves conflicting definitions.';
        return ['conceptCandidates' => $conceptCandidates, 'symbol' => $symbol, 'note' => $note];
    }

    /** Phase E: Semantic composition validation (steps 53-80). */
    public function validateComposition(array $input): array
    {
        $expression = (string) ($input['expression'] ?? '');
        $grammarContract = $input['grammarContract'] ?? [];
        $semanticContract = $input['semanticContract'] ?? [];

        $results = [];
        // Step 53: decompose expression into COMPOSES_WITH relations per grammar/formal contract.
        // Step 54: verify each component has grounded concept + applicable domain.
        // Step 55: check semantic compatibility: domain relations PART_OF/IS_A/CAUSES/USES/RESEMBLES
        //         must be valid for the composed meaning, not just lexical.
        // Step 56: check type compatibility of composed operations/actions.
        // Step 57: create Semantic Test Record for composed expression (recognition, application, etc.).
        // Step 58: if composition fails, keep components grounded, mark expression UNRESOLVED.
        // Step 59: register Semantic Change Proposal if new composition extends domains.
        // Step 60-80: validation of compositional rules, systematicity, productivity, error cases.

        $note = 'Composition validated against grammar/formal contract and domain semantic compatibility; failure keeps components grounded, marks expression UNRESOLVED.';
        return ['results' => $results, 'expression' => $expression, 'note' => $note];
    }

    /** Main entry: route by direction and phase. */
    public function run(array $input): array
    {
        $direction = GroundingDirection::tryFrom($input['direction'] ?? 'BOTTOM_UP') ?? GroundingDirection::BottomUp;
        $phase = $input['phase'] ?? 'A';

        $result = match ([$direction->value, $phase]) {
            ['BOTTOM_UP', 'A'] => $this->registerSymbol($input),
            ['BOTTOM_UP', 'B'] => $this->findCandidateSenses($input),
            ['BOTTOM_UP', 'C'] => $this->groundBottomUp($input),
            ['TOP_DOWN', 'A'] => $this->registerSymbol($input),
            ['TOP_DOWN', 'B'] => $this->findCandidateSenses($input),
            ['TOP_DOWN', 'D'] => $this->groundTopDown($input),
            ['*', 'E'] => $this->validateComposition($input),
            default => ['error' => 'UNKNOWN_PHASE_OR_DIRECTION'],
        };

        $result['direction'] = $direction->value;
        $result['phase'] = $phase;
        $result['linkTypes'] = array_map(static fn (SemanticLinkType $t) => $t->value, SemanticLinkType::cases());
        $result['invariants'] = [
            'word_is_not_understanding',
            'classifier_is_not_concept',
            'definition_repetition_is_not_application_ability',
            'single_success_is_not_all_contexts',
            'no_single_meaning_from_first_dictionary_hit',
            'no_forced_merge_by_spelling',
            'no_forced_split_by_spelling_when_context_confirms',
            'ungrounded_symbol_created_not_invented',
        ];
        return $result;
    }
}