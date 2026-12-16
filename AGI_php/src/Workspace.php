<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * One Workspace candidate (12 W1 / 16 Att2).
 *
 * Score scale is unified between 12 W2 and 16 Att3 (12 §8, 2026-12-15):
 * relevance to Goal 0–2, urgency/error 0–2, cost of ignoring 0–2.
 * Re-scoring on a different scale without naming the primary one is forbidden.
 */
final class WsItem
{
    /**
     * @param list<string> $chunkMembers member ids when this item is a chunk (09: a chunk is ONE element)
     */
    public function __construct(
        public readonly string $id,
        public string $kind = 'lemma',   // lemma|model|error|subgoal|criterion|chunk|evidence
        public string $summary = '',
        public int $relevance = 0,        // 0..2 goal-driven (top-down)
        public int $urgency = 0,          // 0..2 salience-driven / prediction error
        public int $ignoreCost = 0,       // 0..2 cost of ignoring
        public string $whySelected = '',
        public string $whyDeferred = '',  // «зачем может понадобиться» (12 W5)
        public array $chunkMembers = [],
        public int $order = 0,            // insertion order — deterministic tie-break
    ) {
    }

    public function score(): int
    {
        return $this->relevance + $this->urgency + $this->ignoreCost;
    }

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'kind' => $this->kind,
            'summary' => $this->summary,
            'scores' => [
                'relevanceToGoal' => $this->relevance,
                'urgencyOrError' => $this->urgency,
                'costOfIgnoring' => $this->ignoreCost,
                'total' => $this->score(),
            ],
            'whySelected' => $this->whySelected,
            'whyDeferred' => $this->whyDeferred,
            'chunkMembers' => $this->chunkMembers,
        ];
    }
}

/**
 * Workspace: active / deferred / broadcast.
 *
 * Normative sources:
 * - 12_WORKSPACE_BROADCAST.md: W1 Propose, W2 Compete, W3 Select, W4 Broadcast,
 *   W5 Inhibit, W6 Maintain/Release; module contract §5 (active[] bounded,
 *   deferred[] with metadata, broadcast is the ONLY exit visible to other
 *   modules; reading hidden state bypassing broadcast is forbidden).
 * - 16_ATTENTION_AS_SELECTION.md: Att1 criterion, Att3 scores (same scale),
 *   Att5 Protect (no promotion from deferred without explicit Switch),
 *   Att6 explicit Release/Switch.
 * - 09_WORKING_MEMORY_AND_COGNITIVE_LOAD.md rule 2 (hard threshold):
 *   count only independent elements; a chunk is one element; threshold 5,
 *   6+ is a violation recorded in the step record; continuing work at N>5
 *   is forbidden until split/chunk/defer.
 *
 * Record variant (12 §8): the tick card Processor field is accompanied by a
 * reference to the scoring variant used: '12-W2' or '16-Att3'.
 */
final class Workspace
{
    public const HARD_CAP = 5;
    public const SCORING_12_W2 = '12-W2';
    public const SCORING_16_ATT3 = '16-Att3';

    /** @var array<string,WsItem> proposed, insertion-ordered */
    private array $candidates = [];
    /** @var list<string> */
    private array $activeIds = [];
    /** @var list<string> */
    private array $deferredIds = [];
    private int $seq = 0;

    public function __construct(
        public string $scoringVariant = self::SCORING_12_W2,
    ) {
        if (!in_array($scoringVariant, [self::SCORING_12_W2, self::SCORING_16_ATT3], true)) {
            throw new \InvalidArgumentException('Unknown scoring variant: ' . $scoringVariant . ' (expected 12-W2 or 16-Att3)');
        }
    }

    /** W1 Propose / Att2 Candidates (16 adds brevity of the record). */
    public function propose(WsItem $item): void
    {
        foreach ([$item->relevance, $item->urgency, $item->ignoreCost] as $s) {
            if ($s < 0 || $s > 2) {
                throw new \InvalidArgumentException("Score out of 0..2 scale for {$item->id}: {$s}");
            }
        }
        $item->order = $this->seq++;
        $this->candidates[$item->id] = $item;
    }

    /**
     * W2 Compete / Att3 Scores — the compete table (single scale, 12 §8).
     * @return list<array<string,mixed>> ranked table with reasons
     */
    public function competeTable(): array
    {
        $ranked = $this->ranked();
        $variant = $this->scoringVariant;
        return array_map(static fn (WsItem $i): array => [
            'id' => $i->id,
            'kind' => $i->kind,
            'relevanceToGoal' => $i->relevance,
            'urgencyOrError' => $i->urgency,
            'costOfIgnoring' => $i->ignoreCost,
            'total' => $i->score(),
            'scoringVariant' => $variant,
        ], $ranked);
    }

    /** @return list<WsItem> ranked desc by score, tie-break by insertion order */
    public function ranked(): array
    {
        $items = array_values($this->candidates);
        usort($items, static function (WsItem $a, WsItem $b): int {
            $d = $b->score() <=> $a->score();
            return $d !== 0 ? $d : ($a->order <=> $b->order);
        });
        return $items;
    }

    /**
     * W3 Select / Att4 Select+Inhibit: winners -> active (≤ cap), rest ->
     * deferred WITH a reason line. Returns the decision record.
     *
     * @return array{selected:list<string>,deferred:list<string>,why:string}
     */
    public function select(int $cap = self::HARD_CAP, string $why = ''): array
    {
        if ($cap < 1 || $cap > self::HARD_CAP) {
            throw new \InvalidArgumentException('Select cap must be within 1..5 (hard threshold, 09 rule 2)');
        }
        $ranked = $this->ranked();
        $this->activeIds = [];
        $this->deferredIds = [];
        foreach ($ranked as $idx => $item) {
            if ($idx < $cap) {
                $this->activeIds[] = $item->id;
                if ($item->whySelected === '') {
                    $item->whySelected = 'выбран по W2/Att3: сумма ' . $item->score()
                        . ' (релевантность ' . $item->relevance . ', срочность/ошибка ' . $item->urgency
                        . ', цена игнора ' . $item->ignoreCost . '); ' . $why;
                }
            } else {
                $this->deferredIds[] = $item->id;
                if ($item->whyDeferred === '') {
                    $item->whyDeferred = 'не вошёл в активное пространство (лимит ' . $cap . '); может понадобиться при смене фокуса (явный Switch)';
                }
            }
        }
        return [
            'selected' => $this->activeIds,
            'deferred' => $this->deferredIds,
            'why' => $why !== '' ? $why : 'ранжирование по единой шкале W2=Att3, вариант ' . $this->scoringVariant,
        ];
    }

    /** W5 Inhibit: move an active item to deferred with a reason line. */
    public function inhibit(string $id, string $whyMayBeNeeded): void
    {
        $idx = array_search($id, $this->activeIds, true);
        if ($idx === false) {
            throw new \LogicException("Inhibit: {$id} is not active");
        }
        unset($this->activeIds[$idx]);
        $this->activeIds = array_values($this->activeIds);
        $this->candidates[$id]->whyDeferred = $whyMayBeNeeded;
        $this->deferredIds[] = $id;
    }

    /**
     * Att5 Protect + Att6 explicit Switch: promotion from deferred is allowed
     * ONLY through this explicit method with a recorded reason. Silent
     * promotion («вспомнил») is forbidden (12 zone B rule).
     */
    public function switchIn(string $id, string $explicitReason): void
    {
        if (!in_array($id, $this->deferredIds, true)) {
            throw new \LogicException("SwitchIn: {$id} is not deferred — promotion requires explicit Switch (Att5/Att6)");
        }
        if (count($this->activeIds) >= self::HARD_CAP) {
            throw new \LogicException('SwitchIn would exceed hard cap 5: release or chunk an active element first (09 rule 2)');
        }
        $this->deferredIds = array_values(array_diff($this->deferredIds, [$id]));
        $this->activeIds[] = $id;
        $this->candidates[$id]->whySelected = 'явный Switch: ' . $explicitReason;
    }

    /**
     * Chunking (09): related items grouped under one name count as ONE
     * independent active element while their internals are not being examined.
     *
     * @param list<string> $memberIds
     */
    public function chunk(array $memberIds, string $chunkId, string $title): WsItem
    {
        foreach ($memberIds as $mid) {
            if (!isset($this->candidates[$mid])) {
                throw new \InvalidArgumentException("Chunk member not proposed: {$mid}");
            }
        }
        $chunk = new WsItem($chunkId, 'chunk', $title, 2, 0, 0, '', '', $memberIds, $this->seq++);
        $this->candidates[$chunkId] = $chunk;
        return $chunk;
    }

    /** Number of independent active elements (chunks count as one). */
    public function activeIndependentCount(): int
    {
        return count($this->activeIds);
    }

    /**
     * Load check (09 rule 2): N>5 is a violation that must be recorded and
     * work must stop until split/chunk/defer.
     *
     * @return array{activeIndependent:int,threshold:int,violated:bool,requiredAction:string}
     */
    public function loadReport(): array
    {
        $n = $this->activeIndependentCount();
        $violated = $n > self::HARD_CAP;
        return [
            'activeIndependent' => $n,
            'threshold' => self::HARD_CAP,
            'violated' => $violated,
            'requiredAction' => $violated
                ? 'ОСТАНОВИТЬ работу: разбить шаг, сгруппировать (chunking) или перенести в Отложено до перехода к следующему примитиву'
                : 'нагрузка в норме',
        ];
    }

    public function assertLoadOk(): void
    {
        if ($this->loadReport()['violated']) {
            throw new \LogicException('Load violation: active independent elements > 5 (09 rule 2). Recorded action required before continuing.');
        }
    }

    /** W4 broadcast.tick content (12 §W4 table): selected content of the tick. */
    public function broadcastTickPayload(): array
    {
        return [
            'activeIds' => $this->activeIds,
            'activeIndependent' => $this->activeIndependentCount(),
            'deferredIds' => $this->deferredIds,
            'scoringVariant' => $this->scoringVariant,
            'competeTable' => $this->competeTable(),
        ];
    }

    /** @return list<string> */
    public function activeIds(): array
    {
        return $this->activeIds;
    }

    /** @return list<string> */
    public function deferredIds(): array
    {
        return $this->deferredIds;
    }

    public function item(string $id): ?WsItem
    {
        return $this->candidates[$id] ?? null;
    }

    /** @return list<WsItem> */
    public function activeItems(): array
    {
        return array_map(fn (string $id): WsItem => $this->candidates[$id], $this->activeIds);
    }

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        return [
            'scoringVariant' => $this->scoringVariant,
            'active' => array_map(static fn (WsItem $i): array => $i->toArray(), $this->activeItems()),
            'deferred' => array_map(fn (string $id): array => $this->candidates[$id]->toArray(), $this->deferredIds),
            'load' => $this->loadReport(),
        ];
    }
}
