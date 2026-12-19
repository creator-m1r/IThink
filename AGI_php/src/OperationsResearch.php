<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Deterministic civilian Operations Research primitives.
 *
 * Scope: supply/service allocation, one-to-one assignment, bounded renewable-resource project scheduling, capacity planning, queues, inventory and deterministic project-network scheduling.
 * Excludes military planning, targeting, surveillance, coercion and weapons
 * optimization. Every result exposes assumptions and refuses unsupported
 * claims. This module never writes to shared memory or executes real actions.
 */
final class OperationsResearch
{
    /**
     * Minimum-cost maximum-flow transportation solver.
     *
     * @param array<string,int> $supply
     * @param array<string,int> $demand
     * @param list<array{from:string,to:string,unit_cost:int,capacity?:int}> $routes
     * @return array<string,mixed>
     */
    public function solveTransportation(array $supply, array $demand, array $routes): array
    {
        $this->validateCapacities($supply, 'supply');
        $this->validateCapacities($demand, 'demand');
        if ($supply === [] || $demand === []) {
            throw new \InvalidArgumentException('supply and demand must both be non-empty');
        }
        $required = array_sum($demand);
        if (!is_int($required) || $required < 0) {
            throw new \OverflowException('Total demand exceeds supported integer range');
        }

        $originIndex = [];
        $destinationIndex = [];
        $next = 1;
        foreach (array_keys($supply) as $name) $originIndex[$name] = $next++;
        foreach (array_keys($demand) as $name) $destinationIndex[$name] = $next++;
        $sink = $next++;
        $graph = array_fill(0, $next, []);

        foreach ($supply as $name => $capacity) {
            $this->addEdge($graph, 0, $originIndex[$name], $capacity, 0);
        }
        foreach ($demand as $name => $capacity) {
            $this->addEdge($graph, $destinationIndex[$name], $sink, $capacity, 0);
        }

        $routeRefs = [];
        $seenRoutes = [];
        foreach ($routes as $routeNumber => $route) {
            if (!is_int($routeNumber) || !is_array($route)
                || !isset($route['from'], $route['to'], $route['unit_cost'])
                || !is_string($route['from']) || !is_string($route['to'])
                || !is_int($route['unit_cost'])) {
                throw new \InvalidArgumentException('Each route must contain string from/to and integer unit_cost');
            }
            $from = $route['from'];
            $to = $route['to'];
            $cost = $route['unit_cost'];
            if (!isset($originIndex[$from]) || !isset($destinationIndex[$to])) {
                throw new \InvalidArgumentException("Route {$routeNumber} references an unknown origin or destination");
            }
            if ($cost < 0) throw new \InvalidArgumentException('Forward route unit_cost must be >= 0');
            $routeCapacity = $route['capacity'] ?? min($supply[$from], $demand[$to]);
            if (!is_int($routeCapacity) || $routeCapacity < 0) {
                throw new \InvalidArgumentException('Route capacity must be a non-negative integer');
            }
            $routeKey = $from . "\0" . $to;
            if (isset($seenRoutes[$routeKey])) {
                throw new \InvalidArgumentException("Duplicate route {$from} -> {$to}");
            }
            $seenRoutes[$routeKey] = true;
            $edgeIndex = $this->addEdge(
                $graph,
                $originIndex[$from],
                $destinationIndex[$to],
                min($routeCapacity, $supply[$from], $demand[$to]),
                $cost,
                $routeNumber,
            );
            $routeRefs[$routeNumber] = [
                'from' => $from, 'to' => $to, 'node' => $originIndex[$from],
                'edge' => $edgeIndex, 'unit_cost' => $cost,
            ];
        }

        [$flow, $totalCost] = $this->minCostMaxFlow($graph, 0, $sink, $required);
        $allocations = [];
        $originUsed = array_fill_keys(array_keys($supply), 0);
        $delivered = array_fill_keys(array_keys($demand), 0);
        $recomputedCost = 0;
        foreach ($routeRefs as $routeNumber => $ref) {
            $edge = $graph[$ref['node']][$ref['edge']];
            $sent = $edge['initial_capacity'] - $edge['capacity'];
            if ($sent <= 0) continue;
            $cost = $sent * $ref['unit_cost'];
            $allocations[] = [
                'from' => $ref['from'], 'to' => $ref['to'], 'units' => $sent,
                'unit_cost' => $ref['unit_cost'], 'total_cost' => $cost,
                'route_index' => $routeNumber,
            ];
            $originUsed[$ref['from']] += $sent;
            $delivered[$ref['to']] += $sent;
            $recomputedCost += $cost;
        }

        $shortfalls = [];
        foreach ($demand as $destination => $needed) {
            $short = $needed - $delivered[$destination];
            if ($short > 0) $shortfalls[$destination] = $short;
        }
        $flowConserved = array_sum($originUsed) === $flow && array_sum($delivered) === $flow;
        $capacitiesRespected = true;
        foreach ($originUsed as $origin => $used) {
            if ($used > $supply[$origin]) $capacitiesRespected = false;
        }
        foreach ($delivered as $destination => $units) {
            if ($units > $demand[$destination]) $capacitiesRespected = false;
        }
        if (!$flowConserved || !$capacitiesRespected || $recomputedCost !== $totalCost) {
            throw new \LogicException('Internal transportation solver invariant failed');
        }

        return [
            'status' => $flow === $required ? 'OPTIMAL_FOR_GIVEN_MODEL' : 'INFEASIBLE_DEMAND_NOT_FULLY_MET',
            'required_units' => $required,
            'delivered_units' => $flow,
            'unmet_units' => $required - $flow,
            'total_cost' => $totalCost,
            'allocations' => $allocations,
            'origin_used' => $originUsed,
            'delivered_by_destination' => $delivered,
            'shortfalls' => $shortfalls,
            'method' => 'SUCCESSIVE_SHORTEST_AUGMENTING_PATH_BELLMAN_FORD',
            'assumptions' => [
                'capacities and flow are non-negative integers',
                'forward route costs are non-negative integers in one comparable cost unit',
                'routes not listed are unavailable',
                'cost is linear per unit and does not depend on volume or time',
                'supply and demand use compatible units and the same planning period',
                'optimality applies only to the supplied network and cost model',
            ],
            'verification' => [
                'flow_conservation_checked' => $flowConserved,
                'capacity_constraints_checked' => $capacitiesRespected,
                'cost_recomputed_from_allocations' => $recomputedCost === $totalCost,
                'independent_solver_verification' => 'NOT_PERFORMED',
            ],
        ];
    }

    /**
     * Rectangular minimum-cost assignment using the Hungarian algorithm.
     *
     * Every agent must receive exactly one distinct task. The number of
     * agents may be smaller than the number of tasks; unused tasks are
     * reported. A null matrix cell means that the agent/task pair is
     * forbidden, not a zero-cost assignment.
     *
     * Costs are non-negative integers in one comparable unit. Input order
     * provides deterministic tie-breaking. This primitive does not model
     * durations, calendars, setup times, precedence or repeated machine use.
     *
     * @param list<string> $agents
     * @param list<string> $tasks
     * @param list<list<int|null>> $costs
     * @return array<string,mixed>
     */
    public function solveAssignment(array $agents, array $tasks, array $costs): array
    {
        if (!array_is_list($agents) || !array_is_list($tasks)
            || $agents === [] || $tasks === []) {
            throw new \InvalidArgumentException('agents and tasks must be non-empty lists');
        }
        $agentCount = count($agents);
        $taskCount = count($tasks);
        if ($agentCount > $taskCount) {
            throw new \InvalidArgumentException('This assignment contract requires agents <= tasks');
        }

        $seenAgents = [];
        foreach ($agents as $agent) {
            if (!is_string($agent) || trim($agent) === '' || isset($seenAgents[$agent])) {
                throw new \InvalidArgumentException('Agent IDs must be unique non-empty strings');
            }
            $seenAgents[$agent] = true;
        }
        $seenTasks = [];
        foreach ($tasks as $task) {
            if (!is_string($task) || trim($task) === '' || isset($seenTasks[$task])) {
                throw new \InvalidArgumentException('Task IDs must be unique non-empty strings');
            }
            $seenTasks[$task] = true;
        }
        if (!array_is_list($costs) || count($costs) !== $agentCount) {
            throw new \InvalidArgumentException('Cost matrix row count must equal agent count');
        }

        // Bound arithmetic used by potentials and total cost. Refuse values
        // too close to the integer sentinel instead of risking float coercion.
        $dimensionFactor = max(4, 4 * ($agentCount + $taskCount + 2));
        $maximumSafeCost = intdiv(PHP_INT_MAX, $dimensionFactor);
        foreach ($costs as $rowIndex => $row) {
            if (!is_array($row) || !array_is_list($row) || count($row) !== $taskCount) {
                throw new \InvalidArgumentException("Cost matrix row {$rowIndex} must contain one cell per task");
            }
            foreach ($row as $cost) {
                if ($cost !== null && (!is_int($cost) || $cost < 0)) {
                    throw new \InvalidArgumentException('Assignment costs must be non-negative integers or null for forbidden pairs');
                }
                if (is_int($cost) && $cost > $maximumSafeCost) {
                    throw new \OverflowException('Assignment cost exceeds the safe integer range for this matrix');
                }
            }
        }

        // Rectangular Hungarian algorithm, 1-indexed as in its standard
        // primal-dual formulation. Null cells are absent edges.
        $u = array_fill(0, $agentCount + 1, 0);
        $v = array_fill(0, $taskCount + 1, 0);
        $p = array_fill(0, $taskCount + 1, 0);
        $way = array_fill(0, $taskCount + 1, 0);
        $infinity = PHP_INT_MAX;

        for ($i = 1; $i <= $agentCount; $i++) {
            $p[0] = $i;
            $j0 = 0;
            $minValue = array_fill(0, $taskCount + 1, $infinity);
            $used = array_fill(0, $taskCount + 1, false);

            do {
                $used[$j0] = true;
                $i0 = $p[$j0];
                $delta = $infinity;
                $j1 = 0;

                for ($j = 1; $j <= $taskCount; $j++) {
                    if ($used[$j]) continue;
                    $cellCost = $costs[$i0 - 1][$j - 1];
                    if ($cellCost !== null) {
                        $reducedCost = $cellCost - $u[$i0] - $v[$j];
                        if ($reducedCost < $minValue[$j]) {
                            $minValue[$j] = $reducedCost;
                            $way[$j] = $j0;
                        }
                    }
                    if ($minValue[$j] < $delta) {
                        $delta = $minValue[$j];
                        $j1 = $j;
                    }
                }

                if ($delta === $infinity || $j1 === 0) {
                    return [
                        'status' => 'INFEASIBLE_NO_COMPLETE_ASSIGNMENT',
                        'assignments' => [],
                        'total_cost' => null,
                        'unassigned_agents' => $agents,
                        'unused_tasks' => $tasks,
                        'reason' => 'No matching covers every agent using only allowed pairs',
                        'method' => 'HUNGARIAN_ALGORITHM_RECTANGULAR_MIN_COST',
                    ];
                }

                for ($j = 0; $j <= $taskCount; $j++) {
                    if ($used[$j]) {
                        $u[$p[$j]] += $delta;
                        $v[$j] -= $delta;
                    } elseif ($minValue[$j] !== $infinity) {
                        $minValue[$j] -= $delta;
                    }
                }
                $j0 = $j1;
            } while ($p[$j0] !== 0);

            do {
                $j1 = $way[$j0];
                $p[$j0] = $p[$j1];
                $j0 = $j1;
            } while ($j0 !== 0);
        }

        $taskByAgent = array_fill(0, $agentCount, null);
        for ($j = 1; $j <= $taskCount; $j++) {
            if ($p[$j] !== 0) $taskByAgent[$p[$j] - 1] = $j - 1;
        }

        $assignments = [];
        $usedTasks = [];
        $totalCost = 0;
        foreach ($agents as $agentIndex => $agent) {
            $taskIndex = $taskByAgent[$agentIndex];
            if (!is_int($taskIndex)) {
                throw new \LogicException('Hungarian solver returned an incomplete matching');
            }
            $cost = $costs[$agentIndex][$taskIndex];
            if (!is_int($cost)) {
                throw new \LogicException('Hungarian solver selected a forbidden assignment');
            }
            if ($totalCost > PHP_INT_MAX - $cost) {
                throw new \OverflowException('Total assignment cost exceeds supported integer range');
            }
            $totalCost += $cost;
            $usedTasks[$taskIndex] = true;
            $assignments[] = [
                'agent' => $agent,
                'task' => $tasks[$taskIndex],
                'cost' => $cost,
            ];
        }

        $unusedTasks = [];
        foreach ($tasks as $taskIndex => $task) {
            if (!isset($usedTasks[$taskIndex])) $unusedTasks[] = $task;
        }
        $recomputedCost = array_sum(array_column($assignments, 'cost'));
        $allAgentsAssigned = count($assignments) === $agentCount;
        $tasksUnique = count($usedTasks) === $agentCount;
        $costVerified = $recomputedCost === $totalCost;
        if (!$allAgentsAssigned || !$tasksUnique || !$costVerified) {
            throw new \LogicException('Internal assignment solver invariant failed');
        }

        return [
            'status' => 'OPTIMAL_FOR_GIVEN_MODEL',
            'assignments' => $assignments,
            'total_cost' => $totalCost,
            'unassigned_agents' => [],
            'unused_tasks' => $unusedTasks,
            'method' => 'HUNGARIAN_ALGORITHM_RECTANGULAR_MIN_COST',
            'assumptions' => [
                'every listed agent must receive exactly one task',
                'each task can be assigned to at most one agent',
                'agent count does not exceed task count',
                'null cost cells represent forbidden pairs',
                'costs are non-negative integers in one comparable unit',
                'costs are additive and independent across assignments',
                'optimality applies only to the supplied matrix and constraints',
                'input order provides deterministic tie-breaking',
            ],
            'verification' => [
                'every_agent_assigned_once' => $allAgentsAssigned,
                'no_task_assigned_more_than_once' => $tasksUnique,
                'forbidden_pairs_excluded' => true,
                'total_cost_recomputed' => $costVerified,
                'independent_solver_verification' => 'NOT_PERFORMED',
            ],
        ];
    }

    /**
     * Exact small-instance single-mode RCPSP solver using serial schedule
     * generation over all precedence-feasible activity priority orders.
     *
     * Renewable resource capacities are constant over the planning horizon.
     * Activities are non-preemptive and have integer durations. The solver
     * minimizes makespan. A node budget prevents unbounded factorial search;
     * if exhausted, any incumbent is explicitly NOT_PROVEN optimal.
     *
     * @param array<string,array{duration:int,predecessors?:list<string>,resources?:array<string,int>}> $tasks
     * @param array<string,int> $resourceCapacities
     * @return array<string,mixed>
     */
    public function solveRcpsp(array $tasks, array $resourceCapacities, int $maxSearchNodes = 100000): array
    {
        if ($tasks === [] || array_is_list($tasks)) {
            throw new \InvalidArgumentException('tasks must be a non-empty associative map keyed by task ID');
        }
        if ($resourceCapacities !== [] && array_is_list($resourceCapacities)) {
            throw new \InvalidArgumentException('resourceCapacities must be an associative map keyed by resource ID');
        }
        if ($maxSearchNodes < 1 || $maxSearchNodes > 1000000) {
            throw new \InvalidArgumentException('maxSearchNodes must be between 1 and 1000000');
        }
        if (count($tasks) > 18) {
            throw new \InvalidArgumentException('Exact RCPSP search is limited to 18 activities per request');
        }

        $capacities = [];
        foreach ($resourceCapacities as $resourceId => $capacity) {
            if (!is_string($resourceId) || trim($resourceId) === '' || !is_int($capacity) || $capacity < 0) {
                throw new \InvalidArgumentException('Resource IDs must be non-empty strings with non-negative integer capacities');
            }
            $capacities[$resourceId] = $capacity;
        }

        $taskIds = [];
        $predecessors = [];
        $durations = [];
        $demands = [];
        $durationSum = 0;
        foreach ($tasks as $taskId => $task) {
            if (!is_string($taskId) || trim($taskId) === '' || !is_array($task)
                || !isset($task['duration']) || !is_int($task['duration']) || $task['duration'] < 0) {
                throw new \InvalidArgumentException('Every task needs a non-negative integer duration and a string ID');
            }
            if ($durationSum > PHP_INT_MAX - $task['duration']) {
                throw new \OverflowException('Sum of task durations exceeds supported integer range');
            }
            $durationSum += $task['duration'];
            $preds = $task['predecessors'] ?? [];
            if (!is_array($preds) || !array_is_list($preds)) {
                throw new \InvalidArgumentException("Predecessors for {$taskId} must be a list");
            }
            $seenPreds = [];
            foreach ($preds as $predecessor) {
                if (!is_string($predecessor) || trim($predecessor) === ''
                    || !array_key_exists($predecessor, $tasks) || $predecessor === $taskId
                    || isset($seenPreds[$predecessor])) {
                    throw new \InvalidArgumentException("Invalid, unknown, self or duplicate predecessor for {$taskId}");
                }
                $seenPreds[$predecessor] = true;
            }
            $taskDemands = $task['resources'] ?? [];
            if (!is_array($taskDemands) || ($taskDemands !== [] && array_is_list($taskDemands))) {
                throw new \InvalidArgumentException("Resource demands for {$taskId} must be an associative map");
            }
            foreach ($taskDemands as $resourceId => $amount) {
                if (!is_string($resourceId) || !array_key_exists($resourceId, $capacities)
                    || !is_int($amount) || $amount < 0) {
                    throw new \InvalidArgumentException("Unknown resource or invalid demand for {$taskId}");
                }
            }
            $taskIds[] = $taskId;
            $predecessors[$taskId] = array_keys($seenPreds);
            $durations[$taskId] = $task['duration'];
            $demands[$taskId] = $taskDemands;
        }

        foreach ($taskIds as $taskId) {
            foreach ($demands[$taskId] as $resourceId => $amount) {
                if ($amount > $capacities[$resourceId]) {
                    return [
                        'status' => 'INFEASIBLE_RESOURCE_CAPACITY',
                        'schedule' => [],
                        'makespan' => null,
                        'reason' => "Task {$taskId} requires {$amount} units of {$resourceId}, capacity is {$capacities[$resourceId]}",
                        'explored_nodes' => 0,
                        'optimality' => 'NOT_APPLICABLE',
                    ];
                }
            }
        }

        // Validate the precedence graph before search; cycles are model errors.
        $indegree = [];
        $successors = array_fill_keys($taskIds, []);
        foreach ($taskIds as $taskId) {
            $indegree[$taskId] = count($predecessors[$taskId]);
            foreach ($predecessors[$taskId] as $predecessor) {
                $successors[$predecessor][] = $taskId;
            }
        }
        $queue = [];
        foreach ($taskIds as $taskId) {
            if ($indegree[$taskId] === 0) $queue[] = $taskId;
        }
        $topologicalCount = 0;
        for ($head = 0; $head < count($queue); $head++) {
            $taskId = $queue[$head];
            $topologicalCount++;
            foreach ($successors[$taskId] as $successor) {
                $indegree[$successor]--;
                if ($indegree[$successor] === 0) $queue[] = $successor;
            }
        }
        if ($topologicalCount !== count($taskIds)) {
            return [
                'status' => 'PRECEDENCE_CYCLE',
                'schedule' => [],
                'makespan' => null,
                'reason' => 'Precedence graph contains a directed cycle',
                'explored_nodes' => 0,
                'optimality' => 'NOT_APPLICABLE',
            ];
        }

        $bestMakespan = null;
        $bestSchedule = null;
        $exploredNodes = 0;
        $searchLimitReached = false;

        // Find the earliest start at which all renewable-resource capacities
        // remain valid over the candidate's complete non-preemptive interval.
        $earliestFeasibleStart = static function (
            string $taskId,
            int $earliest,
            array $schedule
        ) use ($durations, $demands, $capacities): int {
            $duration = $durations[$taskId];
            if ($duration === 0 || $demands[$taskId] === []) return $earliest;

            $candidate = $earliest;
            while (true) {
                if ($candidate > PHP_INT_MAX - $duration) {
                    throw new \OverflowException('Task finish time exceeds supported integer range');
                }
                $finish = $candidate + $duration;
                $nextCandidate = null;
                $fits = true;

                foreach ($demands[$taskId] as $resourceId => $required) {
                    if ($required === 0) continue;
                    $events = [$candidate, $finish];
                    foreach ($schedule as $scheduled) {
                        if (($scheduled['resources'][$resourceId] ?? 0) > 0
                            && $scheduled['start'] < $finish && $candidate < $scheduled['finish']) {
                            $events[] = max($candidate, $scheduled['start']);
                            $events[] = min($finish, $scheduled['finish']);
                        }
                    }
                    $events = array_values(array_unique($events));
                    sort($events, SORT_NUMERIC);
                    for ($eventIndex = 0; $eventIndex < count($events) - 1; $eventIndex++) {
                        $segmentStart = $events[$eventIndex];
                        if ($segmentStart >= $finish) continue;
                        $used = 0;
                        $activeEnds = [];
                        foreach ($schedule as $scheduled) {
                            if ($scheduled['start'] <= $segmentStart && $segmentStart < $scheduled['finish']) {
                                $scheduledDemand = $scheduled['resources'][$resourceId] ?? 0;
                                if ($scheduledDemand > 0) {
                                    $used += $scheduledDemand;
                                    $activeEnds[] = $scheduled['finish'];
                                }
                            }
                        }
                        if ($used + $required > $capacities[$resourceId]) {
                            $fits = false;
                            // Advance to the earliest release at an actual
                            // overloaded segment. Summing all tasks that overlap
                            // different parts of the candidate interval would
                            // incorrectly treat sequential users as simultaneous.
                            foreach ($activeEnds as $end) {
                                if ($end > $candidate && ($nextCandidate === null || $end < $nextCandidate)) {
                                    $nextCandidate = $end;
                                }
                            }
                        }
                    }
                }

                if ($fits) return $candidate;
                if ($nextCandidate === null || $nextCandidate <= $candidate) {
                    throw new \LogicException('RCPSP resource conflict has no advancing release event');
                }
                $candidate = $nextCandidate;
            }
        };

        $search = function (array $schedule, int $currentMakespan) use (
            &$search, &$bestMakespan, &$bestSchedule, &$exploredNodes, &$searchLimitReached,
            $maxSearchNodes, $taskIds, $predecessors, $durations, $demands, $earliestFeasibleStart
        ): void {
            if ($searchLimitReached) return;
            if ($exploredNodes >= $maxSearchNodes) {
                $searchLimitReached = true;
                return;
            }
            $exploredNodes++;

            if (count($schedule) === count($taskIds)) {
                if ($bestMakespan === null || $currentMakespan < $bestMakespan) {
                    $bestMakespan = $currentMakespan;
                    $bestSchedule = $schedule;
                }
                return;
            }
            if ($bestMakespan !== null && $currentMakespan >= $bestMakespan) return;

            // Every branch chooses one currently precedence-eligible activity.
            // Input order makes traversal and tie resolution reproducible.
            foreach ($taskIds as $taskId) {
                if (isset($schedule[$taskId])) continue;
                $eligible = true;
                $earliest = 0;
                foreach ($predecessors[$taskId] as $predecessor) {
                    if (!isset($schedule[$predecessor])) {
                        $eligible = false;
                        break;
                    }
                    $earliest = max($earliest, $schedule[$predecessor]['finish']);
                }
                if (!$eligible) continue;

                $start = $earliestFeasibleStart($taskId, $earliest, $schedule);
                if ($start > PHP_INT_MAX - $durations[$taskId]) {
                    throw new \OverflowException('Task finish time exceeds supported integer range');
                }
                $finish = $start + $durations[$taskId];
                $nextSchedule = $schedule;
                $nextSchedule[$taskId] = [
                    'start' => $start,
                    'finish' => $finish,
                    'duration' => $durations[$taskId],
                    'resources' => $demands[$taskId],
                ];
                $search($nextSchedule, max($currentMakespan, $finish));
                if ($searchLimitReached) return;
            }
        };

        $search([], 0);
        if ($bestSchedule === null) {
            return [
                'status' => 'SEARCH_LIMIT_REACHED',
                'schedule' => [],
                'makespan' => null,
                'explored_nodes' => $exploredNodes,
                'optimality' => 'NOT_PROVEN',
                'search_complete' => false,
                'assumptions' => [
                    'single execution mode per activity',
                    'non-preemptive integer-duration activities',
                    'renewable resources with constant capacities',
                    'resource demands remain constant for each activity duration',
                    'precedence constraints are finish-to-start',
                    'objective is minimum project makespan',
                    'no calendars, setup times, release dates or deadlines',
                ],
            ];
        }

        $optimalityProven = !$searchLimitReached;
        return [
            'status' => $optimalityProven ? 'OPTIMAL_FOR_GIVEN_MODEL' : 'SEARCH_LIMIT_REACHED',
            'schedule' => $bestSchedule,
            'makespan' => $bestMakespan,
            'explored_nodes' => $exploredNodes,
            'search_complete' => !$searchLimitReached,
            'optimality' => $optimalityProven ? 'PROVEN_BY_COMPLETE_ENUMERATION_OF_SERIAL_GENERATION_ORDERS' : 'NOT_PROVEN',
            'method' => 'SERIAL_SCHEDULE_GENERATION_EXACT_BOUNDED_SEARCH',
            'assumptions' => [
                'single execution mode per activity',
                'non-preemptive integer-duration activities',
                'renewable resources with constant capacities',
                'resource demands remain constant for each activity duration',
                'precedence constraints are finish-to-start',
                'objective is minimum project makespan',
                'no calendars, setup times, release dates or deadlines',
                'input task order defines deterministic branch order and tie resolution',
            ],
            'verification' => [
                'all_activities_scheduled' => count($bestSchedule) === count($taskIds),
                'precedence_constraints_checked_by_generation' => true,
                'resource_capacities_checked_over_all_overlapping_intervals' => true,
                'independent_schedule_verification' => 'NOT_PERFORMED',
            ],
        ];
    }

    /**
     * Critical Path Method for a deterministic activity-on-node project network.
     *
     * Each task is keyed by a stable task ID and contains a non-negative integer
     * duration plus a list of predecessor task IDs. Durations use one common
     * time unit. Calendars, resource constraints, stochastic durations and
     * resource leveling are intentionally outside this CPM primitive.
     *
     * @param array<string,array{duration:int,predecessors?:list<string>}> $tasks
     * @return array<string,mixed>
     */
    public function criticalPathMethod(array $tasks): array
    {
        if ($tasks === []) {
            throw new \InvalidArgumentException('tasks must be a non-empty associative array');
        }

        $successors = [];
        $indegree = [];
        foreach ($tasks as $taskId => $task) {
            if (!is_string($taskId) || trim($taskId) === '' || !is_array($task)
                || !isset($task['duration']) || !is_int($task['duration']) || $task['duration'] < 0) {
                throw new \InvalidArgumentException('Each task needs a non-empty string ID and non-negative integer duration');
            }
            $predecessors = $task['predecessors'] ?? [];
            if (!is_array($predecessors) || !array_is_list($predecessors)) {
                throw new \InvalidArgumentException("Task {$taskId} predecessors must be a list");
            }
            $seen = [];
            foreach ($predecessors as $predecessor) {
                if (!is_string($predecessor) || !isset($tasks[$predecessor])) {
                    throw new \InvalidArgumentException("Task {$taskId} references an unknown predecessor");
                }
                if ($predecessor === $taskId) {
                    throw new \InvalidArgumentException("Task {$taskId} cannot depend on itself");
                }
                if (isset($seen[$predecessor])) {
                    throw new \InvalidArgumentException("Task {$taskId} repeats predecessor {$predecessor}");
                }
                $seen[$predecessor] = true;
            }
            $successors[$taskId] = [];
            $indegree[$taskId] = count($predecessors);
        }

        foreach ($tasks as $taskId => $task) {
            foreach (($task['predecessors'] ?? []) as $predecessor) {
                $successors[$predecessor][] = $taskId;
            }
        }

        // Stable Kahn topological order: input order breaks ties deterministically.
        $queue = [];
        foreach ($tasks as $taskId => $_task) {
            if ($indegree[$taskId] === 0) $queue[] = $taskId;
        }
        $topological = [];
        for ($head = 0; $head < count($queue); $head++) {
            $taskId = $queue[$head];
            $topological[] = $taskId;
            foreach ($successors[$taskId] as $successor) {
                $indegree[$successor]--;
                if ($indegree[$successor] === 0) $queue[] = $successor;
            }
        }

        if (count($topological) !== count($tasks)) {
            $cycleNodes = [];
            foreach ($indegree as $taskId => $remaining) {
                if ($remaining > 0) $cycleNodes[] = $taskId;
            }
            return [
                'status' => 'PRECEDENCE_CYCLE',
                'schedule' => [],
                'cycle_blocked_task_ids' => $cycleNodes,
                'project_duration' => null,
                'critical_path' => [],
                'assumptions' => [
                    'activity-on-node precedence graph must be a directed acyclic graph',
                    'task durations are deterministic non-negative integers in one common time unit',
                ],
            ];
        }

        $earliestStart = [];
        $earliestFinish = [];
        foreach ($topological as $taskId) {
            $start = 0;
            foreach (($tasks[$taskId]['predecessors'] ?? []) as $predecessor) {
                $start = max($start, $earliestFinish[$predecessor]);
            }
            $duration = $tasks[$taskId]['duration'];
            if ($start > PHP_INT_MAX - $duration) {
                throw new \OverflowException('CPM earliest finish exceeds supported integer range');
            }
            $earliestStart[$taskId] = $start;
            $earliestFinish[$taskId] = $start + $duration;
        }
        $projectDuration = max($earliestFinish);

        $latestStart = [];
        $latestFinish = [];
        for ($i = count($topological) - 1; $i >= 0; $i--) {
            $taskId = $topological[$i];
            $finish = $successors[$taskId] === []
                ? $projectDuration
                : min(array_map(static fn(string $successor): int => $latestStart[$successor], $successors[$taskId]));
            $duration = $tasks[$taskId]['duration'];
            if ($finish < $duration) {
                throw new \LogicException('CPM backward pass produced an invalid latest finish');
            }
            $latestFinish[$taskId] = $finish;
            $latestStart[$taskId] = $finish - $duration;
        }

        $schedule = [];
        $criticalTaskIds = [];
        foreach ($topological as $taskId) {
            $totalFloat = $latestStart[$taskId] - $earliestStart[$taskId];
            if ($totalFloat < 0) {
                throw new \LogicException('CPM produced negative total float');
            }
            if ($totalFloat === 0) $criticalTaskIds[] = $taskId;
            $schedule[$taskId] = [
                'duration' => $tasks[$taskId]['duration'],
                'predecessors' => $tasks[$taskId]['predecessors'] ?? [],
                'earliest_start' => $earliestStart[$taskId],
                'earliest_finish' => $earliestFinish[$taskId],
                'latest_start' => $latestStart[$taskId],
                'latest_finish' => $latestFinish[$taskId],
                'total_float' => $totalFloat,
                'critical' => $totalFloat === 0,
            ];
        }

        // Iterative DFS avoids recursive call-stack growth on long project chains.
        // Every zero-float task in a valid CPM DAG has a zero-float successor
        // on a route to a project-finishing terminal task.
        $criticalPath = [];
        $pathFound = false;
        $visitedCritical = [];
        foreach ($topological as $root) {
            if (($tasks[$root]['predecessors'] ?? []) !== []
                || $earliestStart[$root] !== 0
                || $latestStart[$root] !== 0
                || isset($visitedCritical[$root])) {
                continue;
            }
            $parent = [$root => null];
            $visitedCritical[$root] = true;
            $stack = [['task' => $root, 'next_successor' => 0]];
            while ($stack !== []) {
                $top = count($stack) - 1;
                $taskId = $stack[$top]['task'];
                if ($successors[$taskId] === []
                    && $earliestFinish[$taskId] === $projectDuration
                    && $latestFinish[$taskId] === $projectDuration) {
                    $cursor = $taskId;
                    while ($cursor !== null) {
                        $criticalPath[] = $cursor;
                        $cursor = $parent[$cursor];
                    }
                    $criticalPath = array_reverse($criticalPath);
                    $pathFound = true;
                    break 2;
                }
                $nextIndex = $stack[$top]['next_successor'];
                if ($nextIndex >= count($successors[$taskId])) {
                    array_pop($stack);
                    continue;
                }
                $successor = $successors[$taskId][$nextIndex];
                $stack[$top]['next_successor']++;
                $isCriticalEdge = $latestStart[$taskId] === $earliestStart[$taskId]
                    && $latestStart[$successor] === $earliestStart[$successor]
                    && $earliestFinish[$taskId] === $earliestStart[$successor];
                if (!$isCriticalEdge || isset($visitedCritical[$successor])) continue;
                $visitedCritical[$successor] = true;
                $parent[$successor] = $taskId;
                $stack[] = ['task' => $successor, 'next_successor' => 0];
            }
        }

        if (!$pathFound) {
            throw new \LogicException('CPM could not reconstruct a critical path from computed slack values');
        }

        return [
            'status' => 'SCHEDULED',
            'project_duration' => $projectDuration,
            'schedule' => $schedule,
            'critical_task_ids' => $criticalTaskIds,
            'critical_path' => $criticalPath,
            'method' => 'CRITICAL_PATH_METHOD_FORWARD_AND_BACKWARD_PASS',
            'assumptions' => [
                'activity-on-node precedence graph is acyclic',
                'task durations are deterministic non-negative integers in one common time unit',
                'all tasks are required; project finish is the maximum earliest finish among terminal tasks',
                'no resource constraints, calendars, stochastic durations or resource leveling are modeled',
                'latest dates are calculated against the earliest feasible project completion',
                'critical_path lists one deterministic path; other critical paths may exist',
            ],
            'verification' => [
                'topological_order_covers_all_tasks' => count($topological) === count($tasks),
                'all_total_float_values_non_negative' => true,
                'all_precedence_constraints_checked' => true,
                'independent_verification' => 'NOT_PERFORMED',
            ],
        ];
    }

    /**
     * M/M/c queue metrics using the Erlang-B recursion and Erlang-C delay probability.
     *
     * Assumptions: Poisson arrivals, identical independent exponential servers,
     * FCFS, infinite waiting room, no abandonment or priority classes.
     * Rates must use the same time unit. This is not an empirical model-fit test.
     */
    public function mmcQueue(float $arrivalRate, float $serviceRate, int $servers): array
    {
        if (!is_finite($arrivalRate) || !is_finite($serviceRate)
            || $arrivalRate < 0.0 || $serviceRate <= 0.0
            || $servers < 1 || $servers > 10000) {
            throw new \InvalidArgumentException('arrivalRate must be finite and >= 0; serviceRate finite and > 0; servers between 1 and 10000');
        }

        $capacityRate = $servers * $serviceRate;
        $offeredLoad = $arrivalRate / $serviceRate;
        if (!is_finite($capacityRate) || $capacityRate <= 0.0 || !is_finite($offeredLoad)) {
            throw new \OverflowException('M/M/c rate arithmetic exceeds the supported floating-point range');
        }
        $utilization = $arrivalRate / $capacityRate;
        if ($arrivalRate >= $capacityRate) {
            return [
                'status' => 'UNSTABLE',
                'servers' => $servers,
                'utilization' => $utilization,
                'offered_load' => $offeredLoad,
                'probability_wait' => null,
                'Lq' => null, 'L' => null, 'Wq' => null, 'W' => null,
                'reason' => 'arrival rate >= aggregate service capacity; stationary M/M/c means do not exist',
                'assumptions' => ['Poisson arrivals', 'identical exponential servers', 'FCFS', 'infinite waiting room', 'no abandonment or priority classes'],
            ];
        }

        // Erlang-B recursion avoids factorials and direct powers:
        // B(0,a)=1; B(n,a)=a*B(n-1,a)/(n+a*B(n-1,a)).
        $erlangB = 1.0;
        for ($server = 1; $server <= $servers; $server++) {
            $weighted = $offeredLoad * $erlangB;
            $erlangB = $weighted / ($server + $weighted);
        }

        // Erlang-C probability that an arrival must wait.
        $probabilityWait = $erlangB / (1.0 - $utilization + $utilization * $erlangB);
        $spareCapacityRate = $capacityRate - $arrivalRate;
        if ($spareCapacityRate <= 0.0 || !is_finite($spareCapacityRate)) {
            throw new \OverflowException('M/M/c spare service capacity is outside the supported numeric range');
        }

        $wq = $probabilityWait / $spareCapacityRate;
        $w = $wq + (1.0 / $serviceRate);
        $lq = $arrivalRate * $wq;
        $l = $arrivalRate * $w;
        foreach ([$probabilityWait, $wq, $w, $lq, $l] as $value) {
            if (!is_finite($value)) {
                throw new \OverflowException('M/M/c result exceeds the supported floating-point range');
            }
        }

        return [
            'status' => 'STABLE_WITHIN_MMC_ASSUMPTIONS',
            'servers' => $servers,
            'utilization' => $utilization,
            'offered_load' => $offeredLoad,
            'erlang_b_auxiliary_value' => $erlangB,
            'probability_wait' => $probabilityWait,
            'Lq' => $lq, 'L' => $l, 'Wq' => $wq, 'W' => $w,
            'little_law_check' => [
                'L_equals_lambda_W' => abs($l - $arrivalRate * $w) <= 1.0e-10,
                'Lq_equals_lambda_Wq' => abs($lq - $arrivalRate * $wq) <= 1.0e-10,
            ],
            'assumptions' => [
                'Poisson arrivals',
                'identical independent exponential servers',
                'first-come-first-served discipline',
                'infinite waiting room',
                'no abandonment, balking or priority classes',
                'stationary regime with arrivalRate < servers * serviceRate',
                'arrival and service rates use the same time unit',
            ],
            'warning' => 'The analytical result is conditional on M/M/c assumptions; empirical fit and real service performance are not verified.',
        ];
    }

    /** M/M/1 queue metrics; rates must use the same time unit. */
    public function mm1Queue(float $arrivalRate, float $serviceRate): array
    {
        if (!is_finite($arrivalRate) || !is_finite($serviceRate)
            || $arrivalRate < 0.0 || $serviceRate <= 0.0) {
            throw new \InvalidArgumentException('arrivalRate must be finite and >= 0; serviceRate must be finite and > 0');
        }
        if ($arrivalRate >= $serviceRate) {
            return [
                'status' => 'UNSTABLE', 'utilization' => $arrivalRate / $serviceRate,
                'Lq' => null, 'L' => null, 'Wq' => null, 'W' => null,
                'reason' => 'arrival rate >= service rate; stationary M/M/1 means do not exist',
                'assumptions' => ['Poisson arrivals', 'exponential service', 'one server', 'stationary regime required'],
            ];
        }
        $rho = $arrivalRate / $serviceRate;
        $w = 1.0 / ($serviceRate - $arrivalRate);
        $wq = $arrivalRate / ($serviceRate * ($serviceRate - $arrivalRate));
        $l = $arrivalRate * $w;
        $lq = $arrivalRate * $wq;
        return [
            'status' => 'STABLE_WITHIN_MM1_ASSUMPTIONS',
            'utilization' => $rho, 'Lq' => $lq, 'L' => $l, 'Wq' => $wq, 'W' => $w,
            'little_law_check' => [
                'L_equals_lambda_W' => abs($l - $arrivalRate * $w) <= 1.0e-10,
                'Lq_equals_lambda_Wq' => abs($lq - $arrivalRate * $wq) <= 1.0e-10,
            ],
            'assumptions' => ['Poisson arrivals', 'exponential service', 'one server', 'FCFS', 'stationary regime', 'rates use same time unit'],
            'warning' => 'Invalid if empirical arrival/service distributions or server availability violate these assumptions.',
        ];
    }

    /** Classical EOQ; no safety stock, quantity discounts or stochastic demand. */
    public function economicOrderQuantity(float $annualDemand, float $orderingCost, float $annualHoldingCostPerUnit): array
    {
        foreach ([$annualDemand, $orderingCost, $annualHoldingCostPerUnit] as $value) {
            if (!is_finite($value) || $value <= 0.0) {
                throw new \InvalidArgumentException('EOQ inputs must be finite and strictly positive');
            }
        }
        $quantity = sqrt((2.0 * $annualDemand * $orderingCost) / $annualHoldingCostPerUnit);
        $ordersPerYear = $annualDemand / $quantity;
        $cycleYears = $quantity / $annualDemand;
        $ordering = ($annualDemand / $quantity) * $orderingCost;
        $holding = ($quantity / 2.0) * $annualHoldingCostPerUnit;
        return [
            'status' => 'CALCULATED_UNDER_CLASSICAL_EOQ_ASSUMPTIONS',
            'economic_order_quantity' => $quantity,
            'orders_per_year' => $ordersPerYear,
            'cycle_time_years' => $cycleYears,
            'annual_ordering_cost' => $ordering,
            'annual_holding_cost' => $holding,
            'relevant_annual_cost' => $ordering + $holding,
            'assumptions' => [
                'demand is known, deterministic and constant',
                'replenishment is instantaneous or fixed lead time does not alter lot size',
                'ordering and holding costs are constant',
                'no quantity discounts, shortages or safety stock',
            ],
        ];
    }

    /** @param array<string,int> $values */
    private function validateCapacities(array $values, string $label): void
    {
        foreach ($values as $name => $capacity) {
            if (!is_string($name) || trim($name) === '' || !is_int($capacity) || $capacity < 0) {
                throw new \InvalidArgumentException("{$label} entries require non-empty string keys and non-negative integer values");
            }
        }
    }

    /** @param array<int,list<array<string,int|null>>> $graph */
    private function addEdge(array &$graph, int $from, int $to, int $capacity, int $cost, ?int $routeIndex = null): int
    {
        $forwardIndex = count($graph[$from]);
        $reverseIndex = count($graph[$to]);
        $graph[$from][] = [
            'to' => $to, 'reverse' => $reverseIndex, 'capacity' => $capacity,
            'initial_capacity' => $capacity, 'cost' => $cost, 'route_index' => $routeIndex,
        ];
        $graph[$to][] = [
            'to' => $from, 'reverse' => $forwardIndex, 'capacity' => 0,
            'initial_capacity' => 0, 'cost' => -$cost, 'route_index' => null,
        ];
        return $forwardIndex;
    }

    /** @return array{int,int} */
    private function minCostMaxFlow(array &$graph, int $source, int $sink, int $limit): array
    {
        $nodeCount = count($graph);
        $flow = 0;
        $totalCost = 0;
        $infinity = PHP_INT_MAX;

        while ($flow < $limit) {
            $distance = array_fill(0, $nodeCount, $infinity);
            $previousNode = array_fill(0, $nodeCount, -1);
            $previousEdge = array_fill(0, $nodeCount, -1);
            $distance[$source] = 0;

            // Residual reverse edges have negative costs, so use Bellman-Ford.
            for ($pass = 0; $pass < $nodeCount - 1; $pass++) {
                $changed = false;
                for ($from = 0; $from < $nodeCount; $from++) {
                    if ($distance[$from] === $infinity) continue;
                    foreach ($graph[$from] as $edgeIndex => $edge) {
                        if ($edge['capacity'] <= 0) continue;
                        if (($edge['cost'] > 0 && $distance[$from] >= PHP_INT_MAX - $edge['cost'])
                            || ($edge['cost'] < 0 && $distance[$from] < PHP_INT_MIN - $edge['cost'])) {
                            throw new \OverflowException('Path cost exceeds supported integer range');
                        }
                        $candidate = $distance[$from] + $edge['cost'];
                        if ($candidate < $distance[$edge['to']]) {
                            $distance[$edge['to']] = $candidate;
                            $previousNode[$edge['to']] = $from;
                            $previousEdge[$edge['to']] = $edgeIndex;
                            $changed = true;
                        }
                    }
                }
                if (!$changed) break;
            }
            if ($previousNode[$sink] === -1) break;

            $augment = $limit - $flow;
            for ($node = $sink; $node !== $source; $node = $previousNode[$node]) {
                $from = $previousNode[$node];
                if ($from < 0) throw new \LogicException('Broken predecessor chain in residual graph');
                $augment = min($augment, $graph[$from][$previousEdge[$node]]['capacity']);
            }
            if ($augment <= 0) throw new \LogicException('Augmenting path has no positive residual capacity');

            $pathCost = $distance[$sink];
            if (($pathCost > 0 && $augment > intdiv(PHP_INT_MAX, $pathCost))
                || ($pathCost < 0 && $pathCost < intdiv(PHP_INT_MIN, $augment))) {
                throw new \OverflowException('Total flow cost exceeds supported integer range');
            }
            $delta = $augment * $pathCost;
            if (($delta > 0 && $totalCost > PHP_INT_MAX - $delta)
                || ($delta < 0 && $totalCost < PHP_INT_MIN - $delta)) {
                throw new \OverflowException('Accumulated flow cost exceeds supported integer range');
            }

            for ($node = $sink; $node !== $source; $node = $previousNode[$node]) {
                $from = $previousNode[$node];
                $edgeIndex = $previousEdge[$node];
                $reverseIndex = $graph[$from][$edgeIndex]['reverse'];
                $graph[$from][$edgeIndex]['capacity'] -= $augment;
                $graph[$node][$reverseIndex]['capacity'] += $augment;
            }
            $flow += $augment;
            $totalCost += $delta;
        }
        return [$flow, $totalCost];
    }
}
