<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Tick branches (15 §10, table of branches).
 * Branch is chosen at phase 6 by Act type, NOT after seeing the result.
 * Retroactive branch change without recording the reason = traceability violation.
 */
enum OutcomeType: string
{
    case Observed = 'observed';           // действие в мире, запрос данных, тест
    case InternalCommit = 'internal_commit'; // принятие гипотезы, фиксация вывода
    case NoModel = 'no_model';            // первый такт, модели ещё нет
    case Deferred = 'deferred';           // «не действовать», ждать данных

    public function labelRu(): string
    {
        return match ($this) {
            self::Observed => 'наблюдаемый исход',
            self::InternalCommit => 'внутреннее обязательство',
            self::NoModel => 'модели ещё нет',
            self::Deferred => 'отсрочка',
        };
    }
}

/**
 * Forms of Predict (15 phase 4; 11 P1 branches).
 * Every tick must carry one of the three forms; absence of all three = tick violation.
 */
enum PredictionStatus: string
{
    case Made = 'made';                          // полный прогноз внешнего исхода
    case Consistency = 'internal_commit';        // согласованностный прогноз
    case DeferredNoModel = 'DEFERRED_NO_MODEL';  // явная отсрочка: модели ещё нет

    public function labelRu(): string
    {
        return match ($this) {
            self::Made => 'прогноз сделан',
            self::Consistency => 'прогноз согласованности (internal_commit)',
            self::DeferredNoModel => 'прогноз отсрочен: модели ещё нет',
        };
    }
}

/**
 * Confidence with basis (63 minimum: confidence is stated together with its
 * basis — which evidence, which calibration, what is unchecked).
 * Confidence without basis is not considered filled (04 §5 note).
 */
final class ConfidenceValue
{
    public function __construct(
        public string $level = 'low',     // high|medium|low
        public string $basis = '',        // основание: какие свидетельства
        public string $unchecked = '',    // что не проверено
    ) {
        if (!in_array($level, ['high', 'medium', 'low'], true)) {
            throw new \InvalidArgumentException("Invalid confidence level: {$level}");
        }
    }

    public function isFilled(): bool
    {
        return trim($this->basis) !== '';
    }

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        return ['level' => $this->level, 'basis' => $this->basis, 'unchecked' => $this->unchecked];
    }
}

/**
 * One tick card — the paper template of 15 §3, all 23 fields.
 *
 * Original 13 fields (preserved, mandatory): number, goal, sense, workspaceActive,
 * workspaceDeferred, processor, predict, processBrief, act, outcome, error,
 * broadcast, episodeId, learnNotes, nextNeed. (Counted as in the recipe template.)
 * Extension fields (2026-12-15): goalStack, optionId, predictionStatus,
 * outcomeType, modelVersion, confidence, conflicts, stopCondition, authority,
 * reversibility — with the sources given in the recipe §3 table.
 *
 * Java/JSON parity: same fields in JSON/log (15 §3): "На ЭВМ — те же поля в JSON/логе".
 */
final class TickCard
{
    private int $number = 0;
    public string $goal = '';
    public string $sense = '';
    /** @var list<string> */
    public array $workspaceActive = [];
    /** @var list<string> */
    public array $workspaceDeferred = [];
    public string $processor = '';              // processor_id from Router registry (13 §2a)
    public string $processorScoringVariant = ''; // 12 §8: accompanies Processor field
    public string $predict = '';
    public string $processBrief = '';
    /** @var array<string,mixed> explicit handler resolution and execution record */
    public array $processorExecution = [];
    public string $act = '';
    public string $outcome = '';
    public string $error = '';
    /** @var array<string,mixed>|null broadcast.tick payload (phase 8) */
    public ?array $broadcast = null;
    public string $episodeId = '';
    public string $learnNotes = '';
    public string $nextNeed = '';

    // Extension fields (15 §3 table)
    /** @var list<string> */
    public array $goalStack = [];
    public string $optionId = 'none';
    public ?PredictionStatus $predictionStatus = null;
    public ?OutcomeType $outcomeType = null;
    public string $modelVersion = 'v0 (модели нет)';
    public ?ConfidenceValue $confidence = null;
    public string $conflicts = 'конфликта нет'; // ссылка на Contradiction Case (103), если открыт
    public string $stopCondition = '';          // какое из 6 условий 04 §7 сработало, или «нет»
    public string $authority = '';              // кто вправе принять решение (04 §1)
    public string $reversibility = '';           // цена отката решения такта (99)

    public function setNumber(int $n): void
    {
        $this->number = $n;
    }

    public function number(): int
    {
        return $this->number;
    }

    /**
     * Validation of mandatory tick invariants (15 §5 + phases):
     * - episode per tick cannot be enforced here (set by engine), but the card
     *   must reference it;
     * - predict: one of three forms must be present;
     * - exactly the recorded primary processor (single-processor rule);
     * - outcome_type must be chosen at phase 6.
     *
     * @return list<string> violations (empty = valid)
     */
    public function validate(): array
    {
        $v = [];
        if ($this->number <= 0) {
            $v[] = 'tick number not set';
        }
        if ($this->processor === '') {
            $v[] = 'primary_processor not set (single-processor rule R3)';
        }
        if ($this->predictionStatus === null) {
            $v[] = 'prediction_status missing: one of made/internal_commit/DEFERRED_NO_MODEL is required (15 phase 4)';
        }
        if ($this->outcomeType === null) {
            $v[] = 'outcome_type missing: branch must be chosen at phase 6 (15 §10)';
        }
        if ($this->confidence === null || !$this->confidence->isFilled()) {
            $v[] = 'confidence missing or without basis (63/04 §5)';
        }
        if ($this->episodeId === '') {
            $v[] = 'episodeId missing: every tick leaves an episode (00BB invariant 1)';
        }
        return $v;
    }

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        return [
            'tick' => $this->number,
            'goal' => $this->goal,
            'sense' => $this->sense,
            'workspaceActive' => $this->workspaceActive,
            'workspaceDeferred' => $this->workspaceDeferred,
            'processor' => $this->processor,
            'processorScoringVariant' => $this->processorScoringVariant,
            'predict' => $this->predict,
            'process' => $this->processBrief,
            'processor_execution' => $this->processorExecution,
            'act' => $this->act,
            'outcome' => $this->outcome,
            'error' => $this->error,
            'broadcast' => $this->broadcast,
            'episodeId' => $this->episodeId,
            'learnNotes' => $this->learnNotes,
            'nextNeed' => $this->nextNeed,
            'goal_stack' => $this->goalStack,
            'option_id' => $this->optionId,
            'prediction_status' => $this->predictionStatus?->value,
            'outcome_type' => $this->outcomeType?->value,
            'model_version' => $this->modelVersion,
            'confidence' => $this->confidence?->toArray(),
            'conflicts' => $this->conflicts,
            'stop_condition' => $this->stopCondition,
            'authority' => $this->authority,
            'reversibility' => $this->reversibility,
        ];
    }
}
