<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Explicit Engine adapter for civilian quantitative operations research.
 * It only consumes a caller-supplied structured model and returns a result
 * candidate. It never writes shared memory, authorizes a decision or acts.
 */
final class OperationsResearchHandler implements ProcessorHandler
{
    public function execute(ProcessorInvocation $invocation): ProcessorHandlerResult
    {
        $request = $invocation->payload['operations_research'] ?? null;
        if (!is_array($request)) {
            throw new \InvalidArgumentException('operations_research must be an explicit structured array');
        }
        $operation = $request['operation'] ?? null;
        if (!is_string($operation)) {
            throw new \InvalidArgumentException('operations_research.operation is required');
        }

        $solver = new OperationsResearch();
        $result = match ($operation) {
            'transportation' => $solver->solveTransportation(
                $request['supply'] ?? [],
                $request['demand'] ?? [],
                $request['routes'] ?? [],
            ),
            'mm1_queue' => $solver->mm1Queue(
                self::number($request, 'arrival_rate'),
                self::number($request, 'service_rate'),
            ),
            'mmc_queue' => $solver->mmcQueue(
                self::number($request, 'arrival_rate'),
                self::number($request, 'service_rate'),
                self::integer($request, 'servers'),
            ),
            'economic_order_quantity' => $solver->economicOrderQuantity(
                self::number($request, 'annual_demand'),
                self::number($request, 'ordering_cost'),
                self::number($request, 'annual_holding_cost_per_unit'),
            ),
            'critical_path' => $solver->criticalPathMethod($request['tasks'] ?? []),
            'assignment' => $solver->solveAssignment(
                $request['agents'] ?? [],
                $request['tasks'] ?? [],
                $request['costs'] ?? [],
            ),
            'rcpsp' => $solver->solveRcpsp(
                $request['tasks'] ?? [],
                $request['resource_capacities'] ?? [],
                $request['max_search_nodes'] ?? 100000,
            ),
            default => throw new \InvalidArgumentException('Unsupported civilian operations-research operation: ' . $operation),
        };

        if ($operation === 'rcpsp') {
            $result['verification']['independent_schedule_verifier'] = $result['schedule'] !== []
                ? RcpspScheduleVerifier::verify(
                    $request['tasks'] ?? [],
                    $request['resource_capacities'] ?? [],
                    $result['schedule'],
                )
                : ['status' => 'NOT_APPLICABLE', 'reason' => 'No feasible incumbent schedule was returned'];
            if (($result['verification']['independent_schedule_verifier']['valid'] ?? true) === false) {
                throw new \LogicException('Independent RCPSP schedule verification failed: '
                    . implode('; ', $result['verification']['independent_schedule_verifier']['errors'] ?? []));
            }
        }

        $summary = match ($operation) {
            'transportation' => sprintf(
                'Transportation model: %s; delivered %d/%d units; total cost %d.',
                $result['status'],
                $result['delivered_units'],
                $result['required_units'],
                $result['total_cost'],
            ),
            'mm1_queue' => sprintf(
                'M/M/1 queue: %s; utilization %.6f.',
                $result['status'],
                $result['utilization'],
            ),
            'mmc_queue' => sprintf(
                'M/M/%d queue: %s; utilization %.6f; probability of waiting %s.',
                $result['servers'],
                $result['status'],
                $result['utilization'],
                $result['probability_wait'] === null ? 'unknown' : sprintf('%.6f', $result['probability_wait']),
            ),
            'economic_order_quantity' => sprintf(
                'Classical EOQ: %.6f units per order under stated assumptions.',
                $result['economic_order_quantity'],
            ),
            'critical_path' => sprintf(
                'Critical path: %s; project duration %s time units.',
                $result['status'] === 'SCHEDULED' ? implode(' -> ', $result['critical_path']) : 'not available',
                $result['project_duration'] === null ? 'unknown' : (string) $result['project_duration'],
            ),
            'assignment' => sprintf(
                'Assignment model: %s; %d agents assigned; total cost %s.',
                $result['status'],
                count($result['assignments']),
                $result['total_cost'] === null ? 'unknown' : (string) $result['total_cost'],
            ),
            'rcpsp' => sprintf(
                'RCPSP: %s; makespan %s; explored %d search nodes; optimality %s.',
                $result['status'],
                $result['makespan'] === null ? 'unknown' : (string) $result['makespan'],
                $result['explored_nodes'],
                $result['optimality'],
            ),
        };

        return new ProcessorHandlerResult(
            summary: $summary,
            output: [
                'operation' => $operation,
                'result' => $result,
                'decision_status' => 'NOT_A_DECISION',
                'memory_integration' => 'NOT_ATTEMPTED',
                'real_world_action' => 'NOT_AUTHORIZED',
            ],
            evidenceRefs: [],
            warnings: [
                'A mathematical optimum is conditional on the supplied model, data, constraints and units.',
                'Independent verification and human authorization are not performed by this handler.',
            ],
        );
    }

    /** @param array<string,mixed> $request */
    private static function integer(array $request, string $key): int
    {
        $value = $request[$key] ?? null;
        if (!is_int($value)) {
            throw new \\InvalidArgumentException("{$key} must be an integer");
        }
        return $value;
    }

    /** @param array<string,mixed> $request */
    private static function number(array $request, string $key): float
    {
        $value = $request[$key] ?? null;
        if ((!is_int($value) && !is_float($value)) || !is_finite((float) $value)) {
            throw new \InvalidArgumentException("{$key} must be a finite numeric value");
        }
        return (float) $value;
    }
}
