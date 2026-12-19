<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Deterministic civilian Operations Research primitives.
 *
 * Scope: supply/service allocation, capacity planning, queues and inventory.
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
