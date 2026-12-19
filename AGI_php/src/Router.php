<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Canonical processor registry.
 *
 * Normative source: 13_MODULAR_ROUTING_AND_ACTION_SELECTION.md §2a (extension 2026-12-15):
 * two earlier lists (13 §2 and 15 phase 3) reconciled into one registry.
 * Rule: a new processor is added to this registry, not to a separate list.
 * A recipe mentioning a processor absent from the registry is a traceability defect.
 */
enum ProcessorId: string
{
    case Input = 'input';              // 01 — карточки лемм (фаза 1 Sense)
    case Interpret = 'interpret';      // 03 этап 3 — перефраз, термины, условия
    case Model = 'model';              // 05 шаг 4, 07 — схема, гипотезы
    case Alt = 'alt';                  // 07 — альтернативная модель, контрпример
    case Predict = 'predict';          // 11 — прогноз, ошибка
    case Verify = 'verify';            // 03 этап 7, 54–57 — статус свидетельств
    case Workspace = 'workspace';      // 12 — active/deferred/broadcast (фаза 2)
    case Decide = 'decide';            // 04, 97–100 — обязательство или отсрочка
    case Memory = 'memory';            // 14, 82–84 — эпизод, урок-кандидат
    case Meta = 'meta';                // 09, 77, 79 — отчёт о процессе, стоп-условие
    case Conflict = 'conflict';        // 103, 60 — Contradiction Case, MCS (дополнение §2a)
    case Reachability = 'reachability'; // 105, 104 — карта достижимости (дополнение §2a)
    case OperationsResearch = 'operations_research'; // AL-AR04-242 — количественная оптимизация гражданских систем

    public function recipeRef(): string
    {
        return match ($this) {
            self::Input => '01',
            self::Interpret => '03 этап 3',
            self::Model => '05 шаг 4, 07',
            self::Alt => '07',
            self::Predict => '11',
            self::Verify => '03 этап 7, 54–57',
            self::Workspace => '12',
            self::Decide => '04, 97–100',
            self::Memory => '14, 82–84',
            self::Meta => '09, 77, 79',
            self::Conflict => '103, 60',
            self::Reachability => '105, 104',
            self::OperationsResearch => 'AL-AR04-242',
        };
    }
}

/**
 * Router decision: ranked needs -> one primary + deferred list.
 * Normative: 13 §3 R1–R5 with R2/R3 reconciliation (2026-12-15):
 * 1. R2 produces a RANKED list, not simultaneous processes.
 * 2. First line = primary_processor; rest = deferred_processors with reasons.
 * 3. R3 launches ONLY primary. A pair in R2 means «one of two by condition».
 * 4. If the in-pair condition is undefined — the processor that removes
 *    uncertainty earlier goes first (Verify before Alt if checkable data
 *    exists; Alt if not).
 * 5. Changing primary_processor before phase completion is forbidden;
 *    only explicit Backtrack with recorded reason.
 * R4: output accepted only via Workspace/Broadcast.
 * R5: route lesson recorded after outcome (RouterPolicy).
 */
final class RouteDecision
{
    /**
     * @param list<array{processor:string,reason:string}> $rankedNeeds
     * @param list<array{processor:string,reason:string}> $deferredProcessors
     */
    public function __construct(
        public readonly string $primaryProcessor,
        public readonly array $rankedNeeds,
        public readonly array $deferredProcessors,
        public readonly string $pairRuleNote = '',
    ) {
    }

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        return [
            'primary_processor' => $this->primaryProcessor,
            'rankedNeeds' => $this->rankedNeeds,
            'deferred_processors' => $this->deferredProcessors,
            'pairRuleNote' => $this->pairRuleNote,
        ];
    }
}

/**
 * Routing policy lessons (13 R5 + A3): which routing choices worked.
 * Updated only from recorded outcomes (RPE functional), never silently.
 */
final class RouterPolicy
{
    /** @var array<string,array{success:int,failure:int}> */
    private array $stats = [];
    /** @var list<string> */
    private array $lessons = [];

    public function recordOutcome(string $processorId, bool $routingWorked, string $lesson): void
    {
        $this->stats[$processorId] ??= ['success' => 0, 'failure' => 0];
        $this->stats[$processorId][$routingWorked ? 'success' : 'failure']++;
        if ($lesson !== '') {
            $this->lessons[] = $processorId . ': ' . $lesson;
        }
    }

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        return ['processorStats' => $this->stats, 'lessons' => $this->lessons];
    }
}

final class Router
{
    public function __construct(private readonly RouterPolicy $policy = new RouterPolicy())
    {
    }

    public function policy(): RouterPolicy
    {
        return $this->policy;
    }

    /**
     * R1+R2: read Goal/Workspace state, diagnose ranked needs.
     *
     * State keys (all must be present in the record — unknown is recorded, not guessed):
     *  hasLemmas bool, lemmasInterpreted bool, hasModel bool, hasAlternative bool,
     *  hasVerification bool, hasPrediction bool, variantsReady bool, overloaded bool,
     *  stepClosed bool, conflictOpen bool, strongPredictionError bool,
     *  checkableDataExists bool, hasOpenQuestion bool,
     *  operationsResearchRequested bool (explicit structured user request)
     *
     * @param array<string,mixed> $state
     */
    public function selectProcessor(array $state): RouteDecision
    {
        $needs = [];
        $add = static function (string $p, string $reason) use (&$needs): void {
            $needs[] = ['processor' => $p, 'reason' => $reason];
        };

        $pairNote = '';

        // Перегрузка блокирует любую операцию (09 правило 2): Meta снимает блокер первым.
        // Основание выбора внутри пары: правило п.4 (раньше снимает неопределённость/блокер).
        if (($state['overloaded'] ?? false) === true) {
            $add(ProcessorId::Meta->value, 'перегрузка >5 активных элементов: работа запрещена до разгрузки (09 правило 2) — Meta первым как снимающий блокер');
            $pairNote = 'блокер перегрузки снимается Meta до любой предметной операции (09 правило 2)';
        }
        // Open contradictions block quantitative execution before optimization.
        if (($state['conflictOpen'] ?? false) === true) {
            $add(ProcessorId::Conflict->value, 'открыт конфликт утверждений → Conflict до решения (MVP 6a, 103)');
        }
        // Explicit structured quantitative request is routed only when supplied.
        if (($state['operationsResearchRequested'] ?? false) === true) {
            $add(ProcessorId::OperationsResearch->value, 'явно передана структурированная задача гражданской количественной оптимизации → OperationsResearch');
        }
        if (($state['hasLemmas'] ?? false) !== true) {
            $add(ProcessorId::Input->value, 'нет лемм → Input/Lemma (R2)');
        }
        if (($state['hasLemmas'] ?? false) === true && ($state['lemmasInterpreted'] ?? false) !== true) {
            $add(ProcessorId::Interpret->value, 'леммы есть, интерпретации (субъект–действие–объект–условия) нет → Interpret');
        }
        if (($state['hasModel'] ?? false) !== true && ($state['hasLemmas'] ?? false) === true) {
            $add(ProcessorId::Model->value, 'леммы есть, модели нет → Model (R2)');
        }

        // Пара «PredictiveLoop / Verify» (R2): один из двух по условию (правило п.3–4).
        // Пара «Alt / Escalate» при сильной ошибке: Alt моделирует эскалацию.
        $checkable = ($state['checkableDataExists'] ?? false) === true;
        $hasModel = ($state['hasModel'] ?? false) === true;
        $verified = ($state['hasVerification'] ?? false) === true;
        $predicted = ($state['hasPrediction'] ?? false) === true;
        $hasAlt = ($state['hasAlternative'] ?? false) === true;

        if ($hasModel && !$verified) {
            if ($checkable) {
                // Правило пары п.4: Verify раньше снимает неопределённость, когда есть данные для проверки.
                $add(ProcessorId::Verify->value, 'есть модель, нет проверки фактом; проверяемые данные есть → Verify до Alt (правило пары R2/R3 п.4)');
                if (!$hasAlt) {
                    $add(ProcessorId::Alt->value, 'альтернативной модели ещё нет → Alt после Verify');
                }
                $pairNote = 'пара Verify/Alt: выбрана Verify первой, так как существуют проверяемые данные (R2/R3 п.4)';
            } else {
                $add(ProcessorId::Alt->value, 'есть модель, нет проверки фактом, проверяемых данных нет → Alt/Escalate (R2)');
                $pairNote = 'пара Verify/Alt: выбрана Alt первой, так как проверяемых данных нет (R2/R3 п.4)';
            }
        } elseif ($hasModel && $verified && !$predicted) {
            $add(ProcessorId::Predict->value, 'модель проверена, явного прогноза с полями P1 ещё нет → PredictiveLoop');
        } elseif ($hasModel && !$hasAlt && $verified) {
            $add(ProcessorId::Alt->value, 'проверка пройдена, альтернативы нет → Alt (07: минимум две модели)');
        }

        if (($state['strongPredictionError'] ?? false) === true) {
            $add(ProcessorId::Alt->value, 'сильная ошибка предсказания → Alt/Escalate (R2)');
        }
        if (($state['variantsReady'] ?? false) === true && $verified && ($state['conflictOpen'] ?? false) !== true) {
            $add(ProcessorId::Decide->value, 'варианты готовы, проверка пройдена, конфликта нет → Decide (R2)');
        }
        if (($state['stepClosed'] ?? false) === true) {
            $add(ProcessorId::Memory->value, 'шаг закрыт → Broadcast + Memory (R2)');
            $add(ProcessorId::Workspace->value, 'шаг закрыт → публикация через Workspace/Broadcast (R4)');
        }
        if (($state['hasOpenQuestion'] ?? false) === true && !$hasModel) {
            $add(ProcessorId::Meta->value, 'есть открытый вопрос без модели: Meta фиксирует неизвестное и условие возврата вместо выдумывания модели');
        }

        // Deduplicate preserving rank order.
        $seen = [];
        $ranked = [];
        foreach ($needs as $n) {
            if (!isset($seen[$n['processor']])) {
                $seen[$n['processor']] = true;
                $ranked[] = $n;
            }
        }
        if ($ranked === []) {
            $ranked[] = ['processor' => ProcessorId::Meta->value, 'reason' => 'ни одна потребность R2 детерминированно не диагностирована по записанному состоянию → Meta фиксирует состояние'];
        }

        $primary = $ranked[0]['processor'];
        $deferred = array_slice($ranked, 1);

        return new RouteDecision($primary, $ranked, $deferred, $pairNote);
    }
}

/**
 * Action selection (13 §4 A1–A5): Go/NoGo two columns, RPE functional,
 * explore vs exploit with recorded reason.
 * Forbidden (13 §6): silently changing global state bypassing Workspace;
 * updating policy without an RPE log.
 */
enum RpeSignal: string
{
    case Better = 'лучше ожидаемого';
    case Worse = 'хуже ожидаемого';
    case AsExpected = 'как ожидалось';
    case NotApplicable = 'NOT_APPLICABLE'; // deferred / internal_commit: no external RPE invented
}

final class ActionCandidate
{
    /**
     * @param list<string> $go      Go column: польза, соответствие Goal, прошлый успех
     * @param list<string> $noGo    NoGo column: риск, стоимость, прошлый провал
     * @param list<string> $unknown что не знаем
     */
    public function __construct(
        public string $id,
        public string $description,
        public array $go = [],
        public array $noGo = [],
        public array $unknown = [],
        public bool $violatesHardConstraint = false,
        public ?string $reversibility = null, // null = не оценена → необратимо (04 §2)
        public bool $isExploreProbe = false,
    ) {
    }

    public function effectiveReversibility(): string
    {
        if ($this->reversibility === null || $this->reversibility === '') {
            return 'необратимо (до выяснения)';
        }
        return $this->reversibility;
    }

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'description' => $this->description,
            'go' => $this->go,
            'noGo' => $this->noGo,
            'unknown' => $this->unknown,
            'violatesHardConstraint' => $this->violatesHardConstraint,
            'reversibility' => $this->effectiveReversibility(),
            'isExploreProbe' => $this->isExploreProbe,
        ];
    }
}

final class ActionSelector
{
    /**
     * A1 candidate set MUST always include the defer/collect-data option
     * (13 A1 + 04 §3 step 6): deferral is a legitimate action, not an omission.
     *
     * @return list<ActionCandidate>
     */
    public static function baseCandidates(string $preferredAction, string $alternativeAction = ''): array
    {
        $list = [
            new ActionCandidate('act_preferred', $preferredAction),
            new ActionCandidate('collect_data', 'Собрать дополнительные данные / провести различающую проверку (91)'),
            new ActionCandidate('defer_decision', 'Пока не решать (отложить выбор с условием возврата)'),
        ];
        if ($alternativeAction !== '') {
            $list[] = new ActionCandidate('act_alternative', $alternativeAction);
        }
        $list[] = new ActionCandidate('keep_as_is', 'Оставить как есть (без действия)');
        $list[] = new ActionCandidate('change_goal', 'Сменить Goal / вернуться к формулировке цели');
        return $list;
    }

    /**
     * A4 explore vs exploit: decided from recorded uncertainty and error cost,
     * with the reason written down. Never silent.
     *
     * @return array{mode:string,reason:string}
     */
    public function exploreExploitMode(bool $highValueUncertainty, bool $highErrorCost, string $goalText = ''): array
    {
        if ($highValueUncertainty) {
            return [
                'mode' => 'explore',
                'reason' => 'высокая неопределённость ценности → разрешён явный explore с пометкой пробы (13 A4)'
                    . ($goalText !== '' ? '; Goal: ' . $goalText : ''),
            ];
        }
        if ($highErrorCost) {
            return [
                'mode' => 'exploit',
                'reason' => 'неопределённость низкая и цена ошибки высокая → exploit проверенного (13 A4)',
            ];
        }
        return ['mode' => 'exploit', 'reason' => 'неопределённость не требует пробы → exploit текущего решения (13 A4)'];
    }

    /**
     * A3 RPE functional classification for an observed outcome.
     * For internal_commit consistency gain is a SEPARATE scale (15 phase 9) —
     * mixing it with external RPE is forbidden; callers must not use this
     * method for internal commits.
     */
    public function classifyRpe(string $expected, string $actual): RpeSignal
    {
        $e = mb_strtolower(trim($expected));
        $a = mb_strtolower(trim($actual));
        if ($a === '' || $a === 'неизвестно') {
            return RpeSignal::NotApplicable;
        }
        if ($e === $a) {
            return RpeSignal::AsExpected;
        }
        // Caller supplies explicit better/worse wording in the outcome record;
        // heuristic here only reads those explicit markers, never invents them.
        if (str_contains($a, 'лучше') || str_contains($actual, 'успех') || str_contains($actual, 'подтвержд')) {
            return RpeSignal::Better;
        }
        if (str_contains($a, 'хуже') || str_contains($actual, 'провал') || str_contains($actual, 'опроверг') || str_contains($actual, 'расхожд')) {
            return RpeSignal::Worse;
        }
        return RpeSignal::AsExpected;
    }
}
