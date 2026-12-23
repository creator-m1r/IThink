<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\FrontalLobe;

use InvalidArgumentException;

/**
 * Deterministic extraction of a candidate mechanism chain from explicit events
 * and causal edges.
 *
 * Members are the whole plus its explicit own parts. Origin/manufacture verbs
 * are excluded from work chains. Direct external causes of member events are
 * added as possible chain starts. The longest causal chain is selected with a
 * tie-break on the number of distinct member subjects; cycles are cut.
 */
final class MechanismChainReasoner
{
    public const FORMAT = 'ithink-mechanism-chain/1';

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function analyze(array $input): array
    {
        $whole = $input['whole'] ?? null;
        if (!is_string($whole) || trim($whole) === '') {
            throw new InvalidArgumentException('whole must be a non-empty string.');
        }
        $parts = $this->validateStringList($input['parts'] ?? [], 'parts');
        $originVerbs = $this->validateStringList($input['origin_verbs'] ?? [], 'origin_verbs');
        $maxEvents = $input['max_events'] ?? 2000;
        if (!is_int($maxEvents) || $maxEvents < 1 || $maxEvents > 10000) {
            throw new InvalidArgumentException('max_events must be an integer in 1..10000.');
        }

        $eventRows = $input['events'] ?? [];
        if (!is_array($eventRows) || !array_is_list($eventRows)) {
            throw new InvalidArgumentException('events must be a list.');
        }
        if (count($eventRows) > $maxEvents) {
            throw new InvalidArgumentException('Event count exceeds max_events.');
        }
        $eventsById = [];
        $eventOrder = [];
        foreach ($eventRows as $index => $event) {
            if (!is_array($event)) {
                throw new InvalidArgumentException('Event at index ' . $index . ' must be an array.');
            }
            $id = $event['event_id'] ?? null;
            $subject = $event['subject'] ?? null;
            $verb = $event['verb'] ?? '';
            if (!is_string($id) || trim($id) === '') {
                throw new InvalidArgumentException('Event at index ' . $index . ' requires non-empty event_id.');
            }
            if (isset($eventsById[$id])) {
                throw new InvalidArgumentException('Duplicate event_id: ' . $id);
            }
            if (!is_string($subject) || trim($subject) === '') {
                throw new InvalidArgumentException('Event ' . $id . ' requires non-empty subject.');
            }
            if (!is_string($verb)) {
                throw new InvalidArgumentException('Event ' . $id . ' verb must be a string.');
            }
            $eventsById[$id] = ['event_id' => $id, 'subject' => $subject, 'verb' => $verb];
            $eventOrder[] = $id;
        }

        $edgeRows = $input['causal_edges'] ?? [];
        if (!is_array($edgeRows) || !array_is_list($edgeRows)) {
            throw new InvalidArgumentException('causal_edges must be a list.');
        }
        $causesOf = [];
        $effectsOf = [];
        foreach ($edgeRows as $index => $edge) {
            if (!is_array($edge)) {
                throw new InvalidArgumentException('Causal edge at index ' . $index . ' must be an array.');
            }
            $cause = $edge['cause'] ?? null;
            $effect = $edge['effect'] ?? null;
            if (!is_string($cause) || !isset($eventsById[$cause])) {
                throw new InvalidArgumentException('Causal edge at index ' . $index . ' references unknown cause event.');
            }
            if (!is_string($effect) || !isset($eventsById[$effect])) {
                throw new InvalidArgumentException('Causal edge at index ' . $index . ' references unknown effect event.');
            }
            $causesOf[$effect][] = $cause;
            $effectsOf[$cause][] = $effect;
        }

        $originSet = array_fill_keys($originVerbs, true);
        $isWork = static function (string $id) use ($eventsById, $originSet): bool {
            $verb = $eventsById[$id]['verb'];
            $prefix = explode('/', $verb, 2)[0];
            return !isset($originSet[$prefix]);
        };

        $memberSet = [$whole => true];
        foreach ($parts as $part) {
            $memberSet[$part] = true;
        }

        $activeSet = [];
        $excludedOrigin = [];
        foreach ($eventOrder as $id) {
            $subject = $eventsById[$id]['subject'];
            if (!isset($memberSet[$subject])) {
                continue;
            }
            if (!$isWork($id)) {
                $excludedOrigin[] = $id;
                continue;
            }
            $activeSet[$id] = true;
        }

        $memberEventIds = [];
        foreach ($activeSet as $id => $_) {
            $memberEventIds[] = $id;
        }
        $externalTriggers = [];
        foreach ($memberEventIds as $id) {
            foreach ($causesOf[$id] ?? [] as $causeId) {
                if (isset($activeSet[$causeId])) {
                    continue;
                }
                if (!$isWork($causeId)) {
                    continue;
                }
                $activeSet[$causeId] = true;
                $externalTriggers[] = $causeId;
            }
        }

        $next = [];
        $hasCause = [];
        foreach ($activeSet as $id => $_) {
            foreach ($effectsOf[$id] ?? [] as $effectId) {
                if (!isset($activeSet[$effectId])) {
                    continue;
                }
                $next[$id][] = $effectId;
                $hasCause[$effectId] = true;
            }
        }

        $bestPath = [];
        $bestKey = null;
        $evaluatedRoots = 0;
        foreach ($activeSet as $id => $_) {
            if (isset($hasCause[$id])) {
                continue;
            }
            $evaluatedRoots++;
            $path = $this->longestIterative($id, $next);
            $distinctMembers = 0;
            $seenSubjects = [];
            foreach ($path as $eventId) {
                $subject = $eventsById[$eventId]['subject'];
                if (isset($memberSet[$subject]) && !isset($seenSubjects[$subject])) {
                    $seenSubjects[$subject] = true;
                    $distinctMembers++;
                }
            }
            $key = [count($path), $distinctMembers];
            if ($bestKey === null || $key[0] > $bestKey[0] || ($key[0] === $bestKey[0] && $key[1] > $bestKey[1])) {
                $bestKey = $key;
                $bestPath = $path;
            }
        }

        $chain = [];
        if (count($bestPath) >= 2) {
            foreach ($bestPath as $eventId) {
                $event = $eventsById[$eventId];
                $event['subject_is_member'] = isset($memberSet[$event['subject']]);
                $chain[] = $event;
            }
        }

        return [
            'format' => self::FORMAT,
            'status' => count($chain) >= 2 ? 'MECHANISM_CHAIN_CANDIDATE_ONLY' : 'NO_CHAIN_FOUND',
            'whole' => $whole,
            'members' => array_merge([$whole], $parts),
            'origin_verbs' => $originVerbs,
            'chain' => $chain,
            'chain_length' => count($chain),
            'distinct_members_involved' => $bestKey === null ? 0 : $bestKey[1],
            'evaluated_roots' => $evaluatedRoots,
            'external_triggers' => $externalTriggers,
            'excluded_origin_event_ids' => $excludedOrigin,
            'cycles_are_cut' => true,
            'ordering_is_valid_time' => false,
            'truth_verified' => false,
            'input_mutated' => false,
        ];
    }

    /**
     * Iterative depth-first longest-simple-path search with per-path cycle cut.
     *
     * @param array<string,list<string>> $next
     * @return list<string>
     */
    private function longestIterative(string $root, array $next): array
    {
        $stack = [[
            'node' => $root,
            'edge_index' => 0,
            'path' => [$root],
            'seen' => [$root => true],
        ]];
        $best = [$root];
        while ($stack !== []) {
            $topIndex = count($stack) - 1;
            $node = $stack[$topIndex]['node'];
            $children = $next[$node] ?? [];
            if ($stack[$topIndex]['edge_index'] < count($children)) {
                $child = $children[$stack[$topIndex]['edge_index']];
                $stack[$topIndex]['edge_index']++;
                if (isset($stack[$topIndex]['seen'][$child])) {
                    continue;
                }
                $path = $stack[$topIndex]['path'];
                $path[] = $child;
                $seen = $stack[$topIndex]['seen'];
                $seen[$child] = true;
                $stack[] = [
                    'node' => $child,
                    'edge_index' => 0,
                    'path' => $path,
                    'seen' => $seen,
                ];
                if (count($path) > count($best)) {
                    $best = $path;
                }
                continue;
            }
            array_pop($stack);
        }
        return $best;
    }

    /**
     * @param mixed $value
     * @return list<string>
     */
    private function validateStringList(mixed $value, string $field): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException($field . ' must be a list.');
        }
        $out = [];
        foreach ($value as $index => $item) {
            if (!is_string($item) || trim($item) === '') {
                throw new InvalidArgumentException($field . ' item at index ' . $index . ' must be a non-empty string.');
            }
            if (!in_array($item, $out, true)) {
                $out[] = $item;
            }
        }
        return $out;
    }
}
