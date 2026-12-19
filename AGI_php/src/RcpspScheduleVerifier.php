<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Independent post-solve verifier for a single-mode renewable-resource RCPSP
 * schedule. It does not use the solver's serial schedule generation logic.
 *
 * The verifier reconstructs task intervals from the original task model,
 * checks finish-to-start precedence, and performs a separate event-sweep
 * capacity audit over half-open intervals [start, finish).
 */
final class RcpspScheduleVerifier
{
    /**
     * @param array<string,array{duration:int,predecessors?:list<string>,resources?:array<string,int>}> $tasks
     * @param array<string,int> $resourceCapacities
     * @param array<string,array{start:int,finish:int,duration?:int,resources?:array<string,int>}> $schedule
     * @return array{valid:bool,errors:list<string>,checks:array<string,bool>,resource_peaks:array<string,int>}
     */
    public static function verify(array $tasks, array $resourceCapacities, array $schedule): array
    {
        $errors = [];
        $checks = [
            'task_set_matches_model' => true,
            'intervals_match_durations' => true,
            'precedence_constraints' => true,
            'resource_capacities' => true,
            'half_open_interval_semantics' => true,
        ];
        $resourcePeaks = array_fill_keys(array_keys($resourceCapacities), 0);

        if ($tasks === [] || array_is_list($tasks)) {
            $errors[] = 'tasks must be a non-empty associative map';
            $checks['task_set_matches_model'] = false;
        }
        if ($resourceCapacities !== [] && array_is_list($resourceCapacities)) {
            $errors[] = 'resource capacities must be an associative map';
            $checks['resource_capacities'] = false;
        }
        foreach ($resourceCapacities as $resourceId => $capacity) {
            if (!is_string($resourceId) || trim($resourceId) === '' || !is_int($capacity) || $capacity < 0) {
                $errors[] = 'resource capacities contain an invalid identifier or value';
                $checks['resource_capacities'] = false;
            }
        }

        $taskIds = array_keys($tasks);
        $scheduleIds = array_keys($schedule);
        sort($taskIds, SORT_STRING);
        sort($scheduleIds, SORT_STRING);
        if ($taskIds !== $scheduleIds) {
            $errors[] = 'schedule task IDs do not exactly match model task IDs';
            $checks['task_set_matches_model'] = false;
        }

        $normalized = [];
        foreach ($tasks as $taskId => $task) {
            if (!is_string($taskId) || trim($taskId) === '' || !is_array($task)
                || !isset($task['duration']) || !is_int($task['duration']) || $task['duration'] < 0) {
                $errors[] = 'model contains an invalid task definition';
                $checks['intervals_match_durations'] = false;
                continue;
            }
            $preds = $task['predecessors'] ?? [];
            if (!is_array($preds) || !array_is_list($preds)) {
                $errors[] = "task {$taskId} has an invalid predecessor list";
                $checks['precedence_constraints'] = false;
                $preds = [];
            }
            foreach ($preds as $pred) {
                if (!is_string($pred) || !array_key_exists($pred, $tasks)) {
                    $errors[] = "task {$taskId} references an unknown predecessor";
                    $checks['precedence_constraints'] = false;
                }
            }
            $demands = $task['resources'] ?? [];
            if (!is_array($demands) || ($demands !== [] && array_is_list($demands))) {
                $errors[] = "task {$taskId} has an invalid resource-demand map";
                $checks['resource_capacities'] = false;
                $demands = [];
            }
            foreach ($demands as $resourceId => $amount) {
                if (!is_string($resourceId) || !array_key_exists($resourceId, $resourceCapacities)
                    || !is_int($amount) || $amount < 0) {
                    $errors[] = "task {$taskId} has an unknown resource or invalid demand";
                    $checks['resource_capacities'] = false;
                }
            }
            $normalized[$taskId] = [
                'duration' => $task['duration'],
                'predecessors' => $preds,
                'resources' => $demands,
            ];
        }

        $intervals = [];
        foreach ($normalized as $taskId => $task) {
            if (!isset($schedule[$taskId]) || !is_array($schedule[$taskId])) {
                $errors[] = "task {$taskId} is absent from schedule";
                $checks['task_set_matches_model'] = false;
                continue;
            }
            $entry = $schedule[$taskId];
            $start = $entry['start'] ?? null;
            $finish = $entry['finish'] ?? null;
            if (!is_int($start) || !is_int($finish) || $start < 0 || $finish < $start
                || $finish - $start !== $task['duration']) {
                $errors[] = "task {$taskId} has an invalid interval or duration mismatch";
                $checks['intervals_match_durations'] = false;
                continue;
            }
            $intervals[$taskId] = ['start' => $start, 'finish' => $finish];
        }

        foreach ($normalized as $taskId => $task) {
            if (!isset($intervals[$taskId])) continue;
            foreach ($task['predecessors'] as $pred) {
                if (!is_string($pred) || !isset($intervals[$pred])) continue;
                if ($intervals[$taskId]['start'] < $intervals[$pred]['finish']) {
                    $errors[] = "task {$taskId} starts before predecessor {$pred} finishes";
                    $checks['precedence_constraints'] = false;
                }
            }
        }

        // Independent event sweep. At each timestamp, ending demand and
        // starting demand are combined before checking the following interval.
        // This implements [start, finish): an end and a start at the same time
        // do not overlap and therefore cannot create a false capacity violation.
        foreach ($resourceCapacities as $resourceId => $capacity) {
            if (!is_string($resourceId) || !is_int($capacity) || $capacity < 0) continue;
            $events = [];
            foreach ($normalized as $taskId => $task) {
                if (!isset($intervals[$taskId])) continue;
                $amount = $task['resources'][$resourceId] ?? 0;
                if (!is_int($amount) || $amount <= 0 || $intervals[$taskId]['start'] === $intervals[$taskId]['finish']) {
                    continue;
                }
                $start = $intervals[$taskId]['start'];
                $finish = $intervals[$taskId]['finish'];
                $events[$start] ??= ['start' => 0, 'finish' => 0];
                $events[$finish] ??= ['start' => 0, 'finish' => 0];
                if ($events[$start]['start'] > PHP_INT_MAX - $amount
                    || $events[$finish]['finish'] > PHP_INT_MAX - $amount) {
                    $errors[] = "resource {$resourceId} event demand exceeds integer range";
                    $checks['resource_capacities'] = false;
                    continue;
                }
                $events[$start]['start'] += $amount;
                $events[$finish]['finish'] += $amount;
            }
            ksort($events, SORT_NUMERIC);
            $load = 0;
            foreach ($events as $time => $event) {
                // Releases are applied before acquisitions at the same time,
                // preserving half-open interval semantics without net-delta overflow.
                if ($event['finish'] > $load) {
                    $errors[] = "resource {$resourceId} event sweep released more demand than was active";
                    $checks['resource_capacities'] = false;
                    $load = 0;
                } else {
                    $load -= $event['finish'];
                }
                if ($event['start'] > PHP_INT_MAX - $load) {
                    $errors[] = "resource {$resourceId} active demand exceeds integer range";
                    $checks['resource_capacities'] = false;
                    $load = PHP_INT_MAX;
                } else {
                    $load += $event['start'];
                }
                $resourcePeaks[$resourceId] = max($resourcePeaks[$resourceId], $load);
                if ($load > $capacity) {
                    $errors[] = "resource {$resourceId} capacity exceeded at time {$time}";
                    $checks['resource_capacities'] = false;
                }
            }
            if ($load !== 0) {
                $errors[] = "resource {$resourceId} event sweep did not return to zero";
                $checks['resource_capacities'] = false;
            }
        }

        return [
            'valid' => $errors === [],
            'errors' => $errors,
            'checks' => $checks,
            'resource_peaks' => $resourcePeaks,
        ];
    }
}
