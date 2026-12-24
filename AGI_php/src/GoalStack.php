<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Seven decision fields (04 §1, collected at MVP step 1 / pipeline stage 1).
 *
 * Normative source: docs/human-thought-algorithms/04_DECISION_AND_OUTPUT.md §1
 * and 03_REASONING_PIPELINE.md stage 1.
 * Rule: if a field is unknown it is recorded as «неизвестно» WITH a plan to
 * find out. An empty field is NOT equal to «no constraints».
 * Rule (04 §2): if reversibility is not assessed, the option is treated as
 * irreversible until clarified.
 *
 * Collection points (04 §1 table, 2026-12-15):
 *   goal -> MVP1/stage1 (18); hard constraints -> MVP1 (97);
 *   desirable criteria -> MVP1 (97); deadline -> MVP1 (04 §1);
 *   error cost -> MVP1 (98,99); reversibility -> MVP1/stage11 (99);
 *   responsible -> MVP1/stage12 (100).
 */
final class GoalRecord
{
    public const UNKNOWN = 'неизвестно';

    public function __construct(
        public string $question = '',
        public string $whyImportant = '',
        public string $inScope = '',
        public string $outOfScope = '',
        public string $successCriterion = '',       // критерий достаточного ответа
        public string $hardConstraints = self::UNKNOWN,
        public string $desirableCriteria = self::UNKNOWN,
        public string $deadline = self::UNKNOWN,
        public string $errorCost = self::UNKNOWN,   // цена ошибки: низкая/средняя/высокая/неизвестно
        public ?string $reversibility = null,       // обратимо/необратимо/null=не оценено
        public string $responsible = self::UNKNOWN,
        public string $mission = '',                // 18: долгосрочная рамка
    ) {
    }

    /** Plan to clarify unknown fields — mandatory companion of «неизвестно». */
    public function clarificationPlan(): string
    {
        $unknown = $this->unknownFields();
        if ($unknown === []) {
            return 'все семь полей решения заполнены; план выяснения не требуется';
        }
        $plans = [
            'hardConstraints' => 'спросить владельца задачи, какие условия обязательны; до ответа считать ограничения неизвестными, а не отсутствующими',
            'desirableCriteria' => 'зафиксировать критерии сравнения у владельца задачи до выбора варианта',
            'deadline' => 'уточнить срок у ответственного',
            'errorCost' => 'оценить последствия неверного решения с ответственным; до оценки считать цену ошибки высокой для необратимых действий',
            'reversibility' => 'проверить, можно ли отменить действие и какова цена отката (99)',
            'responsible' => 'назначить ответственного за решение (100)',
        ];
        $parts = [];
        foreach ($unknown as $f) {
            $parts[] = $f . ': ' . ($plans[$f] ?? 'уточнить у владельца задачи');
        }
        return 'план выяснения: ' . implode('; ', $parts);
    }

    /** @return list<string> */
    public function unknownFields(): array
    {
        $unknown = [];
        if ($this->hardConstraints === self::UNKNOWN || $this->hardConstraints === '') {
            $unknown[] = 'hardConstraints';
        }
        if ($this->desirableCriteria === self::UNKNOWN || $this->desirableCriteria === '') {
            $unknown[] = 'desirableCriteria';
        }
        if ($this->deadline === self::UNKNOWN || $this->deadline === '') {
            $unknown[] = 'deadline';
        }
        if ($this->errorCost === self::UNKNOWN || $this->errorCost === '') {
            $unknown[] = 'errorCost';
        }
        if ($this->reversibility === null || $this->reversibility === '') {
            $unknown[] = 'reversibility';
        }
        if ($this->responsible === self::UNKNOWN || $this->responsible === '') {
            $unknown[] = 'responsible';
        }
        return $unknown;
    }

    /**
     * 04 §2 rule: unassessed reversibility is treated as irreversible.
     */
    public function effectiveReversibility(): string
    {
        if ($this->reversibility === null || $this->reversibility === '') {
            return 'необратимо (до выяснения: обратимость не оценена)';
        }
        return $this->reversibility;
    }

    /**
     * 11 §11 / 00: Predictive Loop is mandatory when at least one condition
     * holds: causal claim; irreversible/high error cost; competing models;
     * observed divergence; result used as basis for next action.
     *
     * @param array{causalClaim?:bool,competingModels?:bool,divergenceObserved?:bool,usedAsBasis?:bool} $ctx
     */
    public function predictiveLoopMandatory(array $ctx): bool
    {
        if (($ctx['causalClaim'] ?? false) || ($ctx['competingModels'] ?? false)
            || ($ctx['divergenceObserved'] ?? false) || ($ctx['usedAsBasis'] ?? false)) {
            return true;
        }
        $irreversible = $this->reversibility === null || $this->reversibility === ''
            || mb_stripos((string) $this->reversibility, 'необратимо') !== false
            || mb_stripos((string) $this->reversibility, 'необратим') !== false;
        $highCost = mb_stripos($this->errorCost, 'высок') !== false;
        return $irreversible && $highCost
            ? true
            : ($irreversible && $this->errorCost !== self::UNKNOWN && $this->errorCost !== '');
    }

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        return [
            'question' => $this->question,
            'whyImportant' => $this->whyImportant,
            'inScope' => $this->inScope,
            'outOfScope' => $this->outOfScope,
            'successCriterion' => $this->successCriterion,
            'hardConstraints' => $this->hardConstraints,
            'desirableCriteria' => $this->desirableCriteria,
            'deadline' => $this->deadline,
            'errorCost' => $this->errorCost,
            'reversibility' => $this->reversibility,
            'effectiveReversibility' => $this->effectiveReversibility(),
            'responsible' => $this->responsible,
            'mission' => $this->mission,
            'unknownFields' => $this->unknownFields(),
            'clarificationPlan' => $this->clarificationPlan(),
        ];
    }
}

/**
 * Hierarchical goal stack with options.
 *
 * Normative source: docs/human-thought-algorithms/18_HIERARCHICAL_GOALS_AND_OPTIONS.md
 * - G1 stack is written explicitly: [Mission, Goal, Subgoal, Option...]
 * - G2 only top-of-stack is active; lower levels do not compete for Load.
 * - G3 push subgoal records success condition.
 * - G4 pop on success (result broadcast upward) or failure (error, escalate up).
 * - G5 option: name, policy, exit_success, exit_fail, max_ticks.
 * - G6 changing Goal/Mission is checked against hard preferences; silently
 *   changing the mission for local convenience is forbidden.
 * Invariant (18 §6): no action outside the current top goal without an
 * explicit push/pop in the log.
 */
final class GoalStack
{
    /** @var list<array{level:string,text:string,successCondition:string}> */
    private array $stack = [];

    /** @var array{name:string,policy:string,exitSuccess:string,exitFail:string,maxTicks:int,ticksUsed:int}|null */
    private ?array $option = null;

    /** @var list<string> explicit push/pop log (invariant of 18 §6) */
    private array $log = [];

    private readonly GoalRecord $goalRecord;

    public function __construct(string $mission, GoalRecord $goal)
    {
        $this->goalRecord = $goal;
        $this->stack[] = ['level' => 'Mission', 'text' => $mission, 'successCondition' => ''];
        $this->stack[] = ['level' => 'Goal', 'text' => $goal->question, 'successCondition' => $goal->successCriterion];
        $this->log[] = 'INIT Mission+Goal';
    }

    public function top(): ?array
    {
        return $this->stack === [] ? null : $this->stack[array_key_last($this->stack)];
    }

    /** @return list<string> texts from bottom (Mission) to top */
    public function texts(): array
    {
        return array_map(static fn (array $e): string => $e['level'] . ': ' . $e['text'], $this->stack);
    }

    public function pushSubgoal(string $text, string $successCondition): void
    {
        $this->stack[] = ['level' => 'Subgoal', 'text' => $text, 'successCondition' => $successCondition];
        $this->log[] = 'PUSH subgoal: ' . $text . ' | success: ' . $successCondition;
    }

    /**
     * Pop on success (result goes upward) or failure (error recorded, escalate up).
     * @return array{level:string,text:string,successCondition:string}
     */
    public function pop(bool $success, string $note = ''): array
    {
        if ($this->stack === []) {
            throw new \LogicException('GoalStack pop on empty stack');
        }
        $popped = array_pop($this->stack);
        $this->log[] = 'POP ' . $popped['level'] . ' success=' . ($success ? 'yes' : 'no')
            . ($note !== '' ? ' note: ' . $note : '')
            . ($success ? '' : ' -> escalate up');
        return $popped;
    }

    /** @param array{name:string,policy:string,exitSuccess:string,exitFail:string,maxTicks:int} $option */
    public function activateOption(array $option): void
    {
        $this->option = $option + ['ticksUsed' => 0];
        $this->log[] = 'OPTION ON ' . $option['name'] . ' policy: ' . $option['policy']
            . ' | exit=' . $option['exitSuccess'] . ' | fail=' . $option['exitFail']
            . ' | maxTicks=' . $option['maxTicks'];
    }

    public function registerOptionTick(): void
    {
        if ($this->option !== null) {
            $this->option['ticksUsed']++;
        }
    }

    /** @return array{name:string,policy:string,exitSuccess:string,exitFail:string,maxTicks:int,ticksUsed:int}|null */
    public function activeOption(): ?array
    {
        return $this->option;
    }

    public function optionId(): string
    {
        return $this->option['name'] ?? 'none';
    }

    public function completeOption(bool $success, string $note = ''): void
    {
        if ($this->option !== null) {
            $this->log[] = 'OPTION OFF ' . $this->option['name'] . ' success=' . ($success ? 'yes' : 'no')
                . ' ticks=' . $this->option['ticksUsed'] . ($note !== '' ? ' note: ' . $note : '');
            $this->option = null;
        }
    }

    /** @return list<string> */
    public function log(): array
    {
        return $this->log;
    }

    /**
     * Read-only operational snapshot. This is the current in-process stack,
     * not a durable registry or a historical event store.
     *
     * @return array<string,mixed>
     */
    public function inventorySnapshot(): array
    {
        return [
            'goal_record' => $this->goalRecord->toArray(),
            'stack' => $this->stack,
            'active_top' => $this->top(),
            'active_option' => $this->option,
            'transition_log' => $this->log,
            'stack_depth' => count($this->stack),
            'transition_count' => count($this->log),
            'snapshot_scope' => 'CURRENT_IN_PROCESS_GOAL_STACK_ONLY',
        ];
    }
}
