<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../infra/RitaMemory.php';

/** Pure turn planning: the caller commits returned state for one conversation. */
final class RitaDialogFlow
{
    private array $cache = [];
    private array $generation = [];

    public function __construct(private RitaMemory $mem) {}

    /**
     * Select one conversational move; never execute a task or persist session state.
     * Condition: context describes this turn, not stale previous analysis. topic is
     * a caller-resolved label; related=true explicitly links an elliptical turn.
     * State: topic (?string), suspended (list of labels), pending (?string), closed.
     * Source: Levinson, Pragmatics (1983), ch. 6, conversation structure;
     * Rita ai-engineer/36, section 0. Example: advance($text, $context, $state).
     */
    public function advance(string $text, array $context = [], array $state = []): array
    {
        $state += ['topic' => null, 'suspended' => [], 'pending' => null, 'closed' => false];
        if (($state['topic'] !== null && (!is_string($state['topic']) || trim($state['topic']) === ''))
            || !is_array($state['suspended']) || !array_is_list($state['suspended'])
            || ($state['pending'] !== null && !is_string($state['pending']))
            || !is_bool($state['closed'])) {
            return $this->unknown($state, 'invalid.state');
        }
        foreach ($state['suspended'] as $topic) {
            if (!is_string($topic) || trim($topic) === '' || $topic === $state['topic']) {
                return $this->unknown($state, 'invalid.state');
            }
        }
        $signal = $this->signal($text);
        if ($signal === 'finish') return $this->finishConversation($state);
        if ($signal === 'unknown') return $this->unknown($state, 'conflicting.cues');
        if ($state['closed'] === true) return $this->unknown($state, 'conversation.closed');
        $clarification = $this->askClarification($context, $state);
        if ($clarification !== null) return $clarification;
        if ($signal === 'return') return $this->returnTopic($context['return_topic'] ?? null, $state);
        $topic = trim((string)($context['topic'] ?? ''));
        if ($signal === 'transition' || ($topic !== '' && $topic !== $state['topic'])) {
            return $this->transitionTopic($topic, $state);
        }
        if ($signal === 'continue' || ($context['task_complete'] ?? false) === true) {
            return $this->offerContinuation($context, $state);
        }
        if ($topic !== '' || ($context['related'] ?? false) === true) {
            return $this->pickUpTopic($topic, $state);
        }
        return $this->unknown($state, $signal === 'exception' ? 'exception' : 'no.evidence');
    }

    /**
     * Ask about the first blocking gap, otherwise an answer-changing ambiguity.
     * Condition: missing entries have id,label,required=true; ambiguities have
     * id,label,options (distinct strings), affects_answer=true. A resolved slot
     * must be removed by the caller. Repeated blockers produce wait, not a loop.
     * Source: Levinson (1983), ch. 6, repair; Rita ai-engineer/36, section 0.
     * Example: askClarification(['missing' => $slots], $state).
     */
    public function askClarification(array $context, array $state): ?array
    {
        foreach (['missing', 'ambiguities'] as $group) {
            foreach ($context[$group] ?? [] as $item) {
                $blocking = $group === 'missing' ? ($item['required'] ?? false)
                    : ($item['affects_answer'] ?? false);
                if ($blocking !== true) continue;
                $id = trim((string)($item['id'] ?? ''));
                $label = trim((string)($item['label'] ?? ''));
                if ($id === '' || $label === '') return $this->unknown($state, 'invalid.blocker');
                $options = [];
                if ($group === 'ambiguities') {
                    foreach ($item['options'] ?? [] as $option) {
                        if (!is_string($option) || trim($option) === '') {
                            return $this->unknown($state, 'invalid.options');
                        }
                        $options[] = trim($option);
                    }
                    $options = array_values(array_unique($options));
                    if (count($options) < 2) return $this->unknown($state, 'invalid.options');
                }
                $identityOptions = $options;
                sort($identityOptions, SORT_STRING);
                $key = hash('sha256', serialize([$state['topic'] ?? null, $group, $id, $label, $identityOptions]));
                if (($state['pending'] ?? null) === $key) {
                    return $this->frame('wait', [], $state);
                }
                $next = $state;
                $next['pending'] = $key;
                return $this->frame($group === 'missing' ? 'clarify.missing' : 'clarify.ambiguity',
                    ['label' => $label, 'options' => implode('; ', $options)], $state, $next);
            }
        }
        return null;
    }

    /**
     * Acknowledge a resolved topic without claiming an answer or agreement.
     * Condition: explicit topic equals active topic, or caller confirmed relatedness.
     * Source: Levinson (1983), ch. 6, topical coherence. Example: pickUpTopic('', $state).
     */
    public function pickUpTopic(string $topic, array $state): array
    {
        $topic = trim($topic) !== '' ? trim($topic) : ($state['topic'] ?? '');
        if ($topic === '' || $topic !== ($state['topic'] ?? null)) {
            return $this->unknown($state, 'no.active.topic');
        }
        $next = $state;
        $next['pending'] = null;
        return $this->frame('pickup', ['topic' => $topic], $state, $next);
    }

    /**
     * Move to a user-selected topic and suspend the old one exactly once.
     * Condition: nonempty caller-resolved label, not an inferred topic from a cue.
     * Source: Levinson (1983), ch. 6, topic organization.
     * Example: transitionTopic($newTopic, $state).
     */
    public function transitionTopic(string $topic, array $state): array
    {
        $topic = trim($topic);
        if ($topic === '') return $this->frame('clarify.topic', [], $state);
        if ($topic === ($state['topic'] ?? null)) return $this->pickUpTopic($topic, $state);
        $next = $state;
        $next['suspended'] = array_values(array_filter($state['suspended'] ?? [],
            static fn($value) => $value !== $topic && $value !== ($state['topic'] ?? null)));
        if (($state['topic'] ?? null) !== null) $next['suspended'][] = $state['topic'];
        $next['topic'] = $topic;
        $next['pending'] = null;
        return $this->frame('transition', ['topic' => $topic], $state, $next);
    }

    /**
     * Resume a suspended topic; an unnamed return uses the most recent one.
     * Condition: named topic must already exist in this conversation's stack.
     * Source: Levinson (1983), ch. 6, sequential organization.
     * Example: returnTopic(null, $state).
     */
    public function returnTopic(?string $topic, array $state): array
    {
        $stack = $state['suspended'] ?? [];
        $topic = $topic === null ? ($stack === [] ? null : $stack[array_key_last($stack)]) : trim($topic);
        if ($topic === null || !in_array($topic, $stack, true)) {
            return $this->unknown($state, 'no.suspended.topic');
        }
        $result = $this->transitionTopic($topic, $state);
        if ($result['status'] !== 'known') return $result;
        return $this->frame('return', ['topic' => $topic], $state, $result['state']);
    }

    /**
     * Offer an optional next step, never silently start it or fabricate a task.
     * Condition: next_step is caller supplied; completion alone offers closure.
     * Source: Levinson (1983), ch. 6, pre-closing sequences.
     * Example: offerContinuation(['next_step' => $step], $state).
     */
    public function offerContinuation(array $context, array $state): array
    {
        $step = trim((string)($context['next_step'] ?? ''));
        $next = $state;
        $next['pending'] = null;
        if ($step !== '') return $this->frame('offer', ['step' => $step], $state, $next);
        if (($context['task_complete'] ?? false) === true) return $this->frame('offer.close', [], $state, $next);
        return $this->unknown($state, 'no.next.step');
    }

    /**
     * Honor explicit closure ahead of pending questions; retain topic history.
     * Condition: caller established a closing act, not mere gratitude.
     * Source: Levinson (1983), ch. 6, closing sequences.
     * Example: finishConversation($state).
     */
    public function finishConversation(array $state): array
    {
        $next = $state;
        $next['closed'] = true;
        $next['pending'] = null;
        return $this->frame('finish', [], $state, $next);
    }

    /**
     * Match whole-turn SQL cues; exceptions precede ordinary cues.
     * Condition: no substring inference or arbitrary negation analysis; quoted
     * whole turns are examples, not consent. Question-shaped closure abstains.
     * Source: Levinson (1983), ch. 6, repair and turn context.
     * Example: signal($text), internal only.
     */
    private function signal(string $text): ?string
    {
        $normalize = static fn(string $value): string => trim((string)preg_replace(
            '/[\p{P}\p{Z}\s]+/u', ' ', mb_strtolower($value, 'UTF-8')));
        if (!mb_check_encoding($text, 'UTF-8')) throw new InvalidArgumentException('Invalid UTF-8');
        if (preg_match('/["\x{00AB}\x{00BB}\x{201C}\x{201D}]/u', $text)) return null;
        $normalized = $normalize($text);
        if ($normalized === '') return null;
        $found = [];
        foreach ($this->data('rita_dialog_flow_cue') as $row) {
            if ($normalized !== $normalize($row['form'])) continue;
            if ($row['kind'] === 'exception') return 'exception';
            $found[] = $row['move_code'];
        }
        $found = array_values(array_unique($found));
        // A question about ending is not explicit consent to end the conversation.
        if (in_array('finish', $found, true) && preg_match('/[?\x{FF1F}]/u', $text)) return 'unknown';
        return count($found) > 1 ? 'unknown' : ($found[0] ?? null);
    }

    /**
     * Render exactly one attested frame; missing or duplicate data do not mutate state.
     * Condition: every placeholder has a nonempty supplied value.
     * Source: Rita ai-engineer/36, section 0, knowledge boundaries.
     * Example: frame('pickup', ['topic' => $topic], $state), internal only.
     */
    private function frame(string $move, array $values, array $state, ?array $next = null): array
    {
        $rows = array_values(array_filter($this->data('rita_dialog_move_frame'),
            static fn($row) => $row['kind'] === $move));
        if (count($rows) !== 1) return $this->unknown($state, 'frame.unavailable');
        $row = $rows[0];
        preg_match_all('/\{([a-z_]+)\}/', $row['template'], $matches);
        $replace = [];
        foreach ($matches[1] as $name) {
            if (!isset($values[$name]) || trim($values[$name]) === '') {
                return $this->unknown($state, 'frame.value.missing');
            }
            $replace['{' . $name . '}'] = $values[$name];
        }
        return ['status' => 'known', 'move' => $move, 'text' => strtr($row['template'], $replace),
            'state' => $next ?? $state, 'entry' => $row['id'], 'source' => $row['source']];
    }

    /** Return an honest abstention; condition: insufficient evidence or knowledge.
     * Source: Rita ai-engineer/36, section 0. Example: unknown($state, 'no.evidence'). */
    private function unknown(array $state, string $reason): array
    {
        return ['status' => 'unknown', 'move' => null, 'text' => null, 'state' => $state, 'reason' => $reason];
    }

    /** Read SQL entities; condition: fixed internal table names, generation-bound cache.
     * Source: RitaMemory::tableGen. Example: data('rita_dialog_flow_cue'), internal only. */
    private function data(string $table): array
    {
        $generation = $this->mem->tableGen($table);
        if (($this->generation[$table] ?? null) !== $generation) {
            $this->cache[$table] = $this->mem->rows('SELECT * FROM ' . $table . ' ORDER BY id');
            $this->generation[$table] = $generation;
        }
        return $this->cache[$table];
    }
}
