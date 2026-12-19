<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

// ProcessorId is declared alongside Router in a multi-class source file.
require_once __DIR__ . '/Router.php';

/**
 * Processor execution boundary for the unified IThink runtime.
 *
 * Routing and execution are separate facts:
 * - Router selects one primary ProcessorId.
 * - ProcessorRegistry resolves only explicitly registered handlers.
 * - ProcessorDispatcher invokes exactly one selected handler.
 * - The returned record distinguishes missing, failed and completed execution.
 * - A completed handler result is NOT automatically accepted into shared state.
 *
 * The default allow-list is deliberately narrow and is declared in
 * ProcessorRegistry::withBuiltIns(). Current entries are explicit, bounded
 * handlers; every absent ProcessorId remains NOT_REGISTERED rather than being
 * represented by a descriptive string as if the operation had run.
 */

interface ProcessorHandler
{
    public function execute(ProcessorInvocation $invocation): ProcessorHandlerResult;
}

/**
 * Immutable, tick-scoped input snapshot passed to one handler.
 *
 * @param array<string,mixed> $payload
 */
final class ProcessorInvocation
{
    public function __construct(
        public readonly string $invocationId,
        public readonly string $processorId,
        public readonly int $tickNumber,
        public readonly string $routeReason,
        public readonly array $payload,
    ) {
        if (trim($invocationId) === '') {
            throw new \InvalidArgumentException('invocationId must not be empty');
        }
        if (ProcessorId::tryFrom($processorId) === null) {
            throw new \InvalidArgumentException('Unknown ProcessorId: ' . $processorId);
        }
        if ($tickNumber < 1) {
            throw new \InvalidArgumentException('tickNumber must be >= 1');
        }
    }
}

/**
 * Structured output returned by a processor handler.
 *
 * Summary is required for a human-readable trace. Output remains data; it is
 * not implicitly promoted to a fact, memory entry, decision or world action.
 *
 * @param array<string,mixed> $output
 * @param list<string> $evidenceRefs
 * @param list<string> $warnings
 */
final class ProcessorHandlerResult
{
    public function __construct(
        public readonly string $summary,
        public readonly array $output = [],
        public readonly array $evidenceRefs = [],
        public readonly array $warnings = [],
    ) {
        if (trim($summary) === '') {
            throw new \InvalidArgumentException('Handler summary must not be empty');
        }
        foreach ($evidenceRefs as $ref) {
            if (!is_string($ref) || trim($ref) === '') {
                throw new \InvalidArgumentException('Evidence references must be non-empty strings');
            }
        }
        foreach ($warnings as $warning) {
            if (!is_string($warning) || trim($warning) === '') {
                throw new \InvalidArgumentException('Warnings must be non-empty strings');
            }
        }
    }

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        return [
            'summary' => $this->summary,
            'output' => $this->output,
            'evidence_refs' => $this->evidenceRefs,
            'warnings' => $this->warnings,
        ];
    }
}

/**
 * Explicit allow-list of executable processor handlers.
 *
 * Registration is configuration, not evidence that a handler has run or
 * passed tests. Auto-discovery from filenames is deliberately not performed.
 */
final class ProcessorRegistry
{
    /**
     * Built-in allow-list. Interpret and the bounded civilian OperationsResearch
     * handler are registered; all other ProcessorId values stay unregistered.
     */
    public static function withBuiltIns(): self
    {
        $registry = new self();
        $registry->register(ProcessorId::Interpret->value, new InterpretHandler());
        $registry->register(ProcessorId::OperationsResearch->value, new OperationsResearchHandler());
        return $registry;
    }

    /** @var array<string,ProcessorHandler> */
    private array $handlers = [];

    public function register(string $processorId, ProcessorHandler $handler): void
    {
        if (ProcessorId::tryFrom($processorId) === null) {
            throw new \InvalidArgumentException('Cannot register unknown ProcessorId: ' . $processorId);
        }
        if (isset($this->handlers[$processorId])) {
            throw new \LogicException('Processor handler already registered: ' . $processorId);
        }
        $this->handlers[$processorId] = $handler;
    }

    public function has(string $processorId): bool
    {
        return isset($this->handlers[$processorId]);
    }

    public function get(string $processorId): ?ProcessorHandler
    {
        return $this->handlers[$processorId] ?? null;
    }

    /** @return list<string> */
    public function registeredProcessorIds(): array
    {
        return array_keys($this->handlers);
    }
}

/**
 * Executes one handler and returns a complete, explicit execution record.
 *
 * No retries, parallel execution, fallback handler, automatic memory write,
 * or automatic world-state mutation occurs here. Those require separate
 * policies and evidence contracts.
 */
final class ProcessorDispatcher
{
    public function __construct(private readonly ProcessorRegistry $registry)
    {
    }

    /** @return array<string,mixed> */
    public function dispatch(ProcessorInvocation $invocation): array
    {
        $handler = $this->registry->get($invocation->processorId);
        if ($handler === null) {
            return [
                'invocation_id' => $invocation->invocationId,
                'processor_id' => $invocation->processorId,
                'status' => 'NOT_REGISTERED',
                'route_reason' => $invocation->routeReason,
                'handler_class' => null,
                'result' => null,
                'error' => null,
                'integration_status' => 'NOT_ATTEMPTED',
            ];
        }

        try {
            $result = $handler->execute($invocation);
            if (!$result instanceof ProcessorHandlerResult) {
                // Defensive check for unusual runtime/proxy implementations.
                throw new \UnexpectedValueException('ProcessorHandler must return ProcessorHandlerResult');
            }

            return [
                'invocation_id' => $invocation->invocationId,
                'processor_id' => $invocation->processorId,
                'status' => 'COMPLETED',
                'route_reason' => $invocation->routeReason,
                'handler_class' => $handler::class,
                'result' => $result->toArray(),
                'error' => null,
                'integration_status' => 'NOT_ATTEMPTED',
            ];
        } catch (\Throwable $error) {
            return [
                'invocation_id' => $invocation->invocationId,
                'processor_id' => $invocation->processorId,
                'status' => 'FAILED',
                'route_reason' => $invocation->routeReason,
                'handler_class' => $handler::class,
                'result' => null,
                'error' => [
                    'class' => $error::class,
                    'message' => $error->getMessage(),
                ],
                'integration_status' => 'NOT_ATTEMPTED',
            ];
        }
    }
}
