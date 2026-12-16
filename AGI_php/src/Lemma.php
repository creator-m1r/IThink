<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Lemma card.
 *
 * Normative sources:
 * - docs/human-thought-algorithms/01_INPUT_AND_LEMMAS.md
 *   - extraction rules 1-10 (split complex sentences; preserve modality:
 *     "may" is never rewritten as "must"; unproven causality is recorded as
 *     "связано с", not "вызывает"; keep conditions/exceptions; ID format L-001)
 *   - lemma types F/D/O/C/H/V/R/Q
 *   - base card fields + additional fields (2026-12-15): whyRelevant,
 *     example, counterexampleOrBoundary, verifiability, layer
 *   - rule: if a mandatory field is empty, the lemma stays a candidate and is
 *     NOT admitted to evidence verification. It is stored with incompleteness
 *     mark, not deleted.
 *   - three layers kept separate: source / interpretation / ownConclusion.
 *     Merging layers into one phrase is forbidden (01, «Важное разделение»).
 *
 * ID format (01, 2026-12-15): canonical L-001 only for new records.
 */
enum LemmaType: string
{
    case Fact = 'F';           // факт/данные, проверяемо наблюдением/источниками
    case Definition = 'D';     // определение автора
    case Observation = 'O';    // наблюдение/измерение
    case Causal = 'C';         // причинное утверждение автора
    case Hypothesis = 'H';     // гипотеза, требующая проверки
    case Evaluation = 'V';     // оценка (ценностное/качественное суждение)
    case Recommendation = 'R'; // рекомендация
    case Question = 'Q';       // вопрос/пробел

    public function labelRu(): string
    {
        return match ($this) {
            self::Fact => 'факт/данные',
            self::Definition => 'определение',
            self::Observation => 'наблюдение',
            self::Causal => 'причинное утверждение',
            self::Hypothesis => 'гипотеза',
            self::Evaluation => 'оценка',
            self::Recommendation => 'рекомендация',
            self::Question => 'вопрос/пробел',
        };
    }

    /** Types for which example + counterexample/boundary are mandatory (01). */
    public function requiresExampleAndCounterexample(): bool
    {
        return match ($this) {
            self::Definition, self::Causal, self::Recommendation => true,
            default => false,
        };
    }

    /** Types for which verifiability is mandatory (01): F, O, C. */
    public function requiresVerifiability(): bool
    {
        return match ($this) {
            self::Fact, self::Observation, self::Causal => true,
            default => false,
        };
    }
}

/** Three layers that must never be merged (01). */
enum LemmaLayer: string
{
    case Source = 'source';                 // что буквально сообщает автор
    case Interpretation = 'interpretation'; // как читатель понял
    case OwnConclusion = 'own_conclusion';  // вывод читателя после проверки
}

final class Lemma
{
    /** @var list<string> */
    public array $relatedIds = [];
    /** @var list<string> terms with author's definitions, as found in text */
    public array $terms = [];
    /** @var list<string> what contradicts or limits the thesis */
    public array $objections = [];

    // Interpretation results (03 этап 3) — filled by Interpret processor.
    public ?string $paraphrase = null;
    public ?string $subject = null;
    public ?string $action = null;
    public ?string $object = null;
    /** @var list<string> conditions found in text («если», «когда», «при условии») */
    public array $conditions = [];
    public ?string $modality = null;   // может / должен / всегда / необходимо / неизвестно
    public ?bool $negation = null;     // явное отрицание (не/нет/без/никогда)
    /** @var list<string> */
    public array $ambiguities = [];

    // Additional mandatory fields (01, 2026-12-15).
    public ?string $whyRelevant = null;              // role in conclusion, not circular
    public ?string $example = null;                  // concrete case, or "не найдено: причина"
    public ?string $counterexampleOrBoundary = null; // case where it fails, or "не найдено: причина"
    public ?string $verifiability = null;            // how it can be checked

    public function __construct(
        public readonly string $id,                 // L-001 canonical
        public string $formulation,                 // одно короткое нейтральное утверждение
        public LemmaType $type,
        public string $source = '',                 // книга/файл, глава, страница/диапазон
        public string $sourceQuote = '',            // точная цитата — исходный фрагмент без пересказа
        public string $context = '',                // при каких условиях это сказано
        public string $authorBasis = 'не указано',  // данные/опыт/ссылка/логика или не указано
        public string $confidence = 'неизвестно',   // высокая/средняя/низкая/неизвестно
        public string $openQuestion = '',           // что надо выяснить
        public LemmaLayer $layer = LemmaLayer::Source,
    ) {
    }

    /**
     * Admission rule of 01: a lemma with an unfilled mandatory field stays a
     * candidate and must not pass to evidence verification.
     *
     * @return list<string> unfilled mandatory fields (empty = admitted)
     */
    public function missingMandatoryFields(): array
    {
        $missing = [];
        if ($this->whyRelevant === null || trim($this->whyRelevant) === '') {
            $missing[] = 'whyRelevant';
        }
        if ($this->type->requiresExampleAndCounterexample()) {
            if ($this->example === null || trim($this->example) === '') {
                $missing[] = 'example';
            }
            if ($this->counterexampleOrBoundary === null || trim($this->counterexampleOrBoundary) === '') {
                $missing[] = 'counterexampleOrBoundary';
            }
        }
        if ($this->type->requiresVerifiability()) {
            if ($this->verifiability === null || trim($this->verifiability) === '') {
                $missing[] = 'verifiability';
            }
        }
        if ($this->layer === LemmaLayer::OwnConclusion && $this->confidence === 'неизвестно') {
            // Own conclusion without stated confidence basis is not admitted either;
            // confidence basis is enforced by ConfidenceAssessor (63 minimum).
            $missing[] = 'confidenceBasis';
        }
        return $missing;
    }

    public function isAdmittedToVerification(): bool
    {
        return $this->missingMandatoryFields() === [];
    }

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'formulation' => $this->formulation,
            'type' => $this->type->value,
            'typeLabel' => $this->type->labelRu(),
            'source' => $this->source,
            'sourceQuote' => $this->sourceQuote,
            'context' => $this->context,
            'authorBasis' => $this->authorBasis,
            'terms' => $this->terms,
            'relatedIds' => $this->relatedIds,
            'objections' => $this->objections,
            'confidence' => $this->confidence,
            'openQuestion' => $this->openQuestion,
            'layer' => $this->layer->value,
            'paraphrase' => $this->paraphrase,
            'subject' => $this->subject,
            'action' => $this->action,
            'object' => $this->object,
            'conditions' => $this->conditions,
            'modality' => $this->modality,
            'negation' => $this->negation,
            'ambiguities' => $this->ambiguities,
            'whyRelevant' => $this->whyRelevant,
            'example' => $this->example,
            'counterexampleOrBoundary' => $this->counterexampleOrBoundary,
            'verifiability' => $this->verifiability,
            'admittedToVerification' => $this->isAdmittedToVerification(),
            'missingMandatoryFields' => $this->missingMandatoryFields(),
        ];
    }
}
