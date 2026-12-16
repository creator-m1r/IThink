<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * One verifiable prediction (11 P1).
 *
 * Mandatory fields (11 P1 table, 2026-12-15): horizon, observable, threshold,
 * alternatives, safeTest, fixationTime, confidence. An expectation without
 * these fields is NOT a prediction and cannot be verified.
 * If a field is unknown it is written as «неизвестно» WITH a clarification
 * plan; an empty field is not equal to absence of the requirement (15 phase 4).
 *
 * Branches (11 P1 / 15 §10):
 * - no_model: prediction_status = DEFERRED_NO_MODEL + reason + moment when the
 *   expectation will be formulated. Inventing a model to fill the field is forbidden.
 * - internal_commit: expectation about consistency, not about the world.
 * - observed: ordinary external-outcome prediction.
 */
final class Prediction
{
    public const UNKNOWN = 'неизвестно';

    /**
     * @param list<string> $alternatives other causes that would give the same outcome
     * @param string $status one of PredictionStatus values
     */
    public function __construct(
        public string $status = PredictionStatus::Made->value,
        public string $horizon = self::UNKNOWN,        // когда ожидается исход
        public string $observable = self::UNKNOWN,     // что именно будет наблюдаться
        public string $threshold = self::UNKNOWN,      // порог подтверждения/опровержения
        public array $alternatives = [],
        public string $safeTest = self::UNKNOWN,       // как проверить без недопустимого риска
        public string $fixationTime = '',              // когда прогноз записан (separates from retro-explanation)
        public ?ConfidenceValue $confidence = null,
        public string $deferredReason = '',            // for DEFERRED_NO_MODEL
        public string $formulateAt = '',               // момент, когда ожидание будет сформулировано
        public string $statement = '',                 // «Если модель верна, то …»
    ) {
        if ($this->fixationTime === '') {
            $this->fixationTime = date('c');
        }
    }

    /** @return list<string> fields that are unknown WITHOUT a plan (incomplete requirement) */
    public function missingFields(): array
    {
        $missing = [];
        foreach (['horizon', 'observable', 'threshold', 'safeTest'] as $f) {
            if ($this->$f === '' || $this->$f === self::UNKNOWN) {
                $missing[] = $f;
            }
        }
        if ($this->alternatives === []) {
            $missing[] = 'alternatives';
        }
        if ($this->confidence === null || !$this->confidence->isFilled()) {
            $missing[] = 'confidence';
        }
        if ($this->statement === '') {
            $missing[] = 'statement';
        }
        return $missing;
    }

    /**
     * A prediction is verifiable only with all mandatory fields filled.
     * Deferred (no_model) is a legitimate status, not a verifiable prediction.
     */
    public function isVerifiable(): bool
    {
        return $this->status === PredictionStatus::Made->value && $this->missingFields() === [];
    }

    public function isDeferredNoModel(): bool
    {
        return $this->status === PredictionStatus::DeferredNoModel->value;
    }

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        return [
            'status' => $this->status,
            'statement' => $this->statement,
            'horizon' => $this->horizon,
            'observable' => $this->observable,
            'threshold' => $this->threshold,
            'alternatives' => $this->alternatives,
            'safeTest' => $this->safeTest,
            'fixationTime' => $this->fixationTime,
            'confidence' => $this->confidence?->toArray(),
            'deferredReason' => $this->deferredReason,
            'formulateAt' => $this->formulateAt,
            'isVerifiable' => $this->isVerifiable(),
            'missingFields' => $this->missingFields(),
        ];
    }
}

/** Prediction-error cause categories — 86, as fixed in 11 P4 table. */
enum ErrorCauseCategory: string
{
    case DataError = 'ошибка данных';            // источник/определение/полнота регистрации изменились → проверить канал, не патчить модель
    case LinkError = 'ошибка связи';             // модель верна, связь применена не к тому объекту/периоду → исправить привязку
    case IncompleteModel = 'неполная модель';    // пропущен фактор/условие → расширить модель, проверить альтернативу
    case Randomness = 'случайность';             // в пределах ожидаемой изменчивости → НЕ менять модель, накопить данные
    case Confounding = 'смешение причин';        // несколько причин → различающая проверка (91)
    case Unknown = 'не определено';              // классификация не выполнена → патч запрещён, случай в 86

    /** Is a local model patch admissible under this category? (11 P5) */
    public function allowsPatch(): bool
    {
        return match ($this) {
            self::DataError,
            self::LinkError,
            self::IncompleteModel,
            self::Confounding => true,   // patch of the justified part only
            self::Randomness => false,   // explicitly forbidden: модель сохранить
            self::Unknown => false,      // patch deferred to 86
        };
    }
}

/** P3 comparison outcomes (11 P3). */
enum CompareOutcome: string
{
    case Match = 'совпадение';
    case Partial = 'частичное совпадение';
    case Divergence = 'расхождение';
    case Incomparable = 'несопоставимо';
}

final class ModelVersion
{
    public function __construct(
        public readonly string $version,      // vN
        public string $formulation,           // формулировка модели в этой версии
        public string $basis = '',            // какая ошибка вызвала патч (P5 step 3)
        public ?string $previousFormulation = null,
    ) {
    }

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        return [
            'version' => $this->version,
            'formulation' => $this->formulation,
            'basis' => $this->basis,
            'previousFormulation' => $this->previousFormulation,
        ];
    }
}

/**
 * Predictive Loop P1–P7 (11).
 *
 * Contract for computer transfer (11 §7) — this class is obliged to:
 * 1. store an explicit model; 2. log prediction BEFORE update; 3. log
 * observation and error; 4. distinguish local update vs escalate;
 * 5. never overwrite the old model version without history;
 * 6. expose the same fields as the paper table (§5).
 *
 * Patch admissibility (11 P5, 2026-12-15): patch is allowed only under a
 * performed P4 classification and only for the justified part. Randomness →
 * no patch (record «модель сохранить»). Undefined → patch deferred to 86.
 * Admission of model changes in full is regulated by 88 (candidate →
 * independent check → approval → admission/rollback); this class implements
 * the loop-local patch record, not the 88 governance gate.
 *
 * When the loop is mandatory (11 §11): causal claim; irreversible/high cost;
 * competing models; observed divergence; result used as basis for next action.
 * Shortening is allowed only for descriptive low-cost tasks, decided BEFORE
 * comparison. Declaring «loop not needed» after an inconvenient fact is forbidden.
 */
final class PredictiveLoop
{
    /** @var list<ModelVersion> full version history — never overwritten (P5, invariant 5) */
    private array $versions = [];
    private int $versionSeq = 0;

    /** @var list<array<string,mixed>> loop records P1–P7 */
    private array $records = [];

    public function __construct(?string $initialFormulation = null)
    {
        if ($initialFormulation !== null && $initialFormulation !== '') {
            $this->versions[] = new ModelVersion('v1', $initialFormulation);
            $this->versionSeq = 1;
        }
    }

    public function currentModel(): ?ModelVersion
    {
        return $this->versions === [] ? null : $this->versions[array_key_last($this->versions)];
    }

    public function currentVersionLabel(): string
    {
        $m = $this->currentModel();
        return $m === null ? 'v0 (модели нет)' : $m->version;
    }

    /** @return list<ModelVersion> */
    public function versions(): array
    {
        return $this->versions;
    }

    /**
     * P1 Predict with branch handling.
     * Branch no_model: a deferred record is produced; a fictitious model is forbidden.
     */
    public function predict(Prediction $prediction): Prediction
    {
        if ($prediction->isDeferredNoModel()) {
            if ($prediction->deferredReason === '') {
                $prediction->deferredReason = 'модели ещё нет (первый такт или модель не задана входом)';
            }
            if ($prediction->formulateAt === '') {
                $prediction->formulateAt = 'на такте, когда модель будет построена (фаза 5 процессора model)';
            }
        }
        // Record BEFORE any update (contract item 2).
        $this->records[] = [
            'step' => 'P1 Predict',
            'prediction' => $prediction->toArray(),
            'modelVersionAtPrediction' => $this->currentVersionLabel(),
            'retroactive' => false,
        ];
        return $prediction;
    }

    /**
     * P2–P7: observe, compare, error+classification, patch OR escalate, close.
     *
     * @param string $observation fact as-is (source recorded by caller in $observationSource)
     * @param string $observationSource источник (required by P2)
     * @param CompareOutcome $compare P3 result, determined by the calling processor
     * @param ErrorCauseCategory $cause P4 classification (86) — required before any patch
     * @param string|null $patchFormulation new formulation if a local patch is admissible & requested
     * @param string $patchBasis which error caused the patch (P5 step 3)
     * @param string $escalationTarget where to escalate if not patched (P6)
     * @param string $nextExpectation what will be predicted next time (P7)
     * @param string $criticality критичность для цели: высокая/средняя/низкая (P4)
     * @return array<string,mixed> full loop record (paper table §5 fields)
     */
    public function observeAndCompare(
        Prediction $prediction,
        string $observation,
        string $observationSource,
        CompareOutcome $compare,
        ErrorCauseCategory $cause,
        ?string $patchFormulation = null,
        string $patchBasis = '',
        string $escalationTarget = '',
        string $nextExpectation = '',
        string $criticality = 'средняя',
    ): array {
        if ($observationSource === '') {
            throw new \InvalidArgumentException('P2 Observe: source is mandatory (fact as-is, with source)');
        }
        $isDivergence = $compare === CompareOutcome::Divergence || $compare === CompareOutcome::Partial;
        $errorText = $isDivergence
            ? 'Ожидал: ' . ($prediction->statement !== '' ? $prediction->statement : 'не зафиксировано')
              . ' Получил: ' . $observation
            : 'расхождения нет (' . $compare->value . ')';

        $patchApplied = false;
        $patchDecision = 'патч не выполнялся';
        if ($isDivergence && $patchFormulation !== null && $patchFormulation !== '') {
            if ($cause->allowsPatch()) {
                $old = $this->currentModel();
                $this->versionSeq++;
                $newVersion = 'v' . $this->versionSeq;
                $this->versions[] = new ModelVersion(
                    $newVersion,
                    $patchFormulation,
                    $patchBasis !== '' ? $patchBasis : $errorText,
                    $old?->formulation,
                );
                $patchApplied = true;
                $patchDecision = 'локальный патч применён: ' . $newVersion
                    . ' (старая формулировка сохранена в истории, P5)';
            } elseif ($cause === ErrorCauseCategory::Randomness) {
                $patchDecision = 'патч ЗАПРЕЩЁН при категории «случайность»: модель сохранить, наблюдение записать, накопить данные (11 P5)';
            } else {
                $patchDecision = 'патч ОТЛОЖЕН: категория ошибки не определена — случай передаётся в 86 (11 P5)';
            }
        } elseif ($isDivergence) {
            $patchDecision = 'локальный патч не запрошен процессором; см. эскалацию P6';
        }

        $escalation = '';
        if ($isDivergence && !$patchApplied) {
            $target = $escalationTarget !== '' ? $escalationTarget : 'альтернативная модель (07) / запрос данных / смена стратегии';
            $escalation = 'Эскалация, потому что локально не объясняется (категория: ' . $cause->value
                . '). Следующий уровень / действие: ' . $target;
        }

        $resolution = $patchApplied
            ? 'модель изменена локально (' . $this->currentVersionLabel() . ')'
            : ($isDivergence ? 'модель не изменена; эскалация или отложенный патч' : 'модель не изменена');

        $record = [
            'step' => 'P2–P7',
            'prediction' => $prediction->toArray(),
            'observation' => $observation,
            'observationSource' => $observationSource,
            'compare' => $compare->value,
            'predictionError' => $errorText,
            'criticality' => $criticality,
            'errorCauseCategory86' => $cause->value,
            'patch' => $patchDecision,
            'patchApplied' => $patchApplied,
            'escalation' => $escalation,
            'resolution' => $resolution,
            'modelVersion' => $this->currentVersionLabel(),
            'unknownRemains' => $isDivergence && !$patchApplied
                ? 'причина расхождения окончательно не установлена; требуется различающая проверка (91) или данные'
                : 'новых неизвестных цикл не вскрыл',
            'nextExpectation' => $nextExpectation !== '' ? $nextExpectation : 'неизвестно — сформулировать на следующем такте с полями P1',
        ];
        $this->records[] = $record;
        return $record;
    }

    /** @return list<array<string,mixed>> */
    public function records(): array
    {
        return $this->records;
    }

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        return [
            'currentVersion' => $this->currentVersionLabel(),
            'versions' => array_map(static fn (ModelVersion $v): array => $v->toArray(), $this->versions),
            'records' => $this->records,
        ];
    }
}
