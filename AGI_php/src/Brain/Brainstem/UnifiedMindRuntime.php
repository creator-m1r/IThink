<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Brainstem;

use IThink\AgiPhp\Brain\Hippocampus\UnifiedMemoryGateway;
use IThink\AgiPhp\Brain\Thalamus\InternalProcedureCatalog;
use IThink\AgiPhp\Brain\Thalamus\ProcedureRegistry;

require_once __DIR__ . '/../../GoalStack.php';
require_once __DIR__ . '/../../Workspace.php';
require_once __DIR__ . '/../../TickCard.php';

use InvalidArgumentException;
use IThink\AgiPhp\ConfidenceAssessor;
use IThink\AgiPhp\GoalRecord;
use IThink\AgiPhp\GoalStack;
use IThink\AgiPhp\Memory\MemoryRepository;
use IThink\AgiPhp\SystemIdentity;
use IThink\AgiPhp\Workspace;
use IThink\AgiPhp\WsItem;

/**
 * Single cognitive runtime of the unified mind.
 *
 * One Cognitive Identity owns one goal hierarchy, one versioned Working State,
 * one logical Long-Term Memory and one accountability trace. Internal
 * procedures from every capability domain are invoked through one registry;
 * their outputs return as candidate results and candidate memory proposals.
 * No procedure owns a separate memory, goal hierarchy or identity.
 */
final class UnifiedMindRuntime
{
    public const CYCLE_FORMAT = 'unified-cognitive-cycle/1';

    private SystemIdentity $identity;
    private ProcedureRegistry $registry;
    private UnifiedMemoryGateway $memoryGateway;
    private UnifiedWorkingState $workingState;

    /** @param array<string,mixed> $options */
    public function __construct(array $options = [])
    {
        $this->identity = self::resolveIdentity($options);
        $registry = $options['registry'] ?? null;
        if ($registry === null) {
            $registry = InternalProcedureCatalog::createRegistry();
        }
        if (!$registry instanceof ProcedureRegistry) {
            throw new InvalidArgumentException('registry must be a ProcedureRegistry.');
        }
        $this->registry = $registry;

        $memory = $options['memoryRepository'] ?? null;
        if ($memory !== null && !$memory instanceof MemoryRepository) {
            throw new InvalidArgumentException('memoryRepository must be a MemoryRepository.');
        }
        $this->memoryGateway = new UnifiedMemoryGateway($memory);

        $restore = ($options['restoreFromMemory'] ?? true) === true;
        $restored = null;
        if ($restore) {
            $restored = $this->memoryGateway->loadWorkingStateCheckpoint($this->identity->system_id);
        }
        if (is_array($restored)) {
            $this->workingState = UnifiedWorkingState::fromSnapshot($restored, $this->identity->system_id);
            if (is_string($restored['state_sha256'] ?? null)) {
                $this->workingState->markCheckpointed($restored['state_sha256']);
            }
        } else {
            $this->workingState = new UnifiedWorkingState($this->identity->system_id);
        }
    }

    public function identity(): SystemIdentity
    {
        return $this->identity;
    }

    public function registry(): ProcedureRegistry
    {
        return $this->registry;
    }

    public function workingState(): UnifiedWorkingState
    {
        return $this->workingState;
    }

    public function memoryGateway(): UnifiedMemoryGateway
    {
        return $this->memoryGateway;
    }

    /**
     * Execute one complete cycle of the unified system.
     *
     * @param array<string,mixed> $request
     * @return array<string,mixed>
     */
    public function runCycle(array $request): array
    {
        $goalRecord = self::resolveGoal($request);
        $mission = isset($request['mission']) && is_string($request['mission']) && trim($request['mission']) !== ''
            ? trim($request['mission'])
            : ($goalRecord->mission !== '' ? $goalRecord->mission : 'Unified cognitive system mission');
        if ($goalRecord->mission === '') {
            $goalRecord = new GoalRecord(
                question: $goalRecord->question,
                whyImportant: $goalRecord->whyImportant,
                inScope: $goalRecord->inScope,
                outOfScope: $goalRecord->outOfScope,
                successCriterion: $goalRecord->successCriterion,
                hardConstraints: $goalRecord->hardConstraints,
                desirableCriteria: $goalRecord->desirableCriteria,
                deadline: $goalRecord->deadline,
                errorCost: $goalRecord->errorCost,
                reversibility: $goalRecord->reversibility,
                responsible: $goalRecord->responsible,
                mission: $mission,
            );
        }
        $goalStack = new GoalStack($mission, $goalRecord);
        if (isset($request['subgoals']) && is_array($request['subgoals'])) {
            foreach ($request['subgoals'] as $subgoal) {
                if (is_array($subgoal) && is_string($subgoal['text'] ?? null) && trim($subgoal['text']) !== '') {
                    $goalStack->pushSubgoal(
                        $subgoal['text'],
                        is_string($subgoal['success_condition'] ?? null) ? $subgoal['success_condition'] : ''
                    );
                }
            }
        }
        $goalId = 'goal-' . ($this->workingState->cycle() + 1) . '-' . substr(hash('sha256', $goalRecord->question), 0, 12);
        $cycle = $this->workingState->cycle() + 1;
        $input = is_array($request['input'] ?? null) ? $request['input'] : [];
        if (is_array($request['lemmas'] ?? null)) {
            $input['lemmas'] = $request['lemmas'];
        }
        UnifiedCanonical::encode($input);

        $this->workingState->startCycle($cycle, array_merge($goalRecord->toArray(), ['goal_id' => $goalId]), [
            'texts' => $goalStack->texts(),
            'log' => $goalStack->log(),
            'option_id' => $goalStack->optionId(),
            'top' => $goalStack->top(),
        ], $input);

        $workspace = new Workspace((string) ($request['scoringVariant'] ?? Workspace::SCORING_12_W2));
        $attentionItems = self::attentionItems($request, $input);
        foreach ($attentionItems as $item) {
            $workspace->propose($item);
        }
        $selection = $workspace->select(Workspace::HARD_CAP, 'unified runtime attention selection');
        $attentionDetails = [
            'scoring_variant' => $workspace->scoringVariant,
            'compete_table' => $workspace->competeTable(),
            'load_report' => $workspace->loadReport(),
            'why' => $selection['why'],
        ];
        $this->workingState->setAttention($selection['selected'], $selection['deferred'], $attentionDetails);
        $this->workingState->addTrace([
            'seq' => count($this->workingState->snapshot()['trace']) + 1,
            'type' => 'WORKSPACE_SELECTED',
            'cycle' => $cycle,
            'state_version' => $this->workingState->version(),
            'active_ids' => $selection['selected'],
            'deferred_ids' => $selection['deferred'],
        ]);

        $procedureReports = [];
        $memoryCommits = [];
        $procedureRequests = $request['procedures'] ?? [];
        if (!is_array($procedureRequests) || !array_is_list($procedureRequests)) {
            throw new InvalidArgumentException('procedures must be a list of explicit procedure calls.');
        }

        foreach ($procedureRequests as $index => $call) {
            if (!is_array($call) || !isset($call['procedure_id']) || !is_string($call['procedure_id']) || trim($call['procedure_id']) === '') {
                throw new InvalidArgumentException('Procedure call at index ' . $index . ' requires procedure_id.');
            }
            $procedureId = $call['procedure_id'];
            $requestedVersion = isset($call['version']) && is_string($call['version']) ? $call['version'] : null;
            $procedureInput = is_array($call['input'] ?? null) ? $call['input'] : [];
            $stateVersionBefore = $this->workingState->version();
            $found = $this->registry->find($procedureId, $requestedVersion);
            if ($found['status'] !== 'FOUND' || $found['procedure'] === null) {
                $record = [
                    'procedure_id' => $procedureId,
                    'version_requested' => $requestedVersion,
                    'version_executed' => null,
                    'status' => $found['status'],
                    'summary' => 'Procedure is not available in the unified registry: ' . $procedureId,
                    'output' => [],
                    'evidence_refs' => [],
                    'limitations' => ['A missing or incompatible internal procedure is recorded as a competence gap; no substitute is invented.'],
                    'verification_status' => 'NOT_VERIFIED',
                    'warnings' => [],
                    'state_version_before' => $stateVersionBefore,
                    'memory_proposals_count' => 0,
                ];
                $this->workingState->appendProcedureResult($record);
                $this->workingState->addOpenQuestion(
                    'procedure-gap-' . $cycle . '-' . $index,
                    'Procedure capability is required but not registered: ' . $procedureId,
                    $found['status']
                );
                $this->workingState->addLimitation('Missing or incompatible internal procedure: ' . $procedureId . ' (' . $found['status'] . ')');
                $this->workingState->addTrace([
                    'seq' => count($this->workingState->snapshot()['trace']) + 1,
                    'type' => 'PROCEDURE_NOT_AVAILABLE',
                    'cycle' => $cycle,
                    'procedure_id' => $procedureId,
                    'version_requested' => $requestedVersion,
                    'status' => $found['status'],
                    'state_version' => $this->workingState->version(),
                ]);
                $record['state_version_after'] = $this->workingState->version();
                $procedureReports[] = $record;
                continue;
            }

            $procedure = $found['procedure'];
            $invocation = new InternalInvocation(
                runtimeId: $this->identity->system_id,
                cycle: $cycle,
                procedureId: $procedure->id(),
                procedureVersion: $procedure->version(),
                goalId: $goalId,
                stateVersion: $stateVersionBefore,
                input: $procedureInput,
                context: [
                    'goal' => $goalRecord->question,
                    'attention_active_ids' => $selection['selected'],
                    'attention_deferred_ids' => $selection['deferred'],
                    'identity_version' => $this->identity->version,
                ]
            );

            try {
                $result = $procedure->execute($invocation);
            } catch (\Throwable $error) {
                $record = [
                    'procedure_id' => $procedure->id(),
                    'version_requested' => $requestedVersion,
                    'version_executed' => $procedure->version(),
                    'status' => 'FAILED',
                    'summary' => 'Procedure execution failed: ' . $error->getMessage(),
                    'output' => [],
                    'evidence_refs' => [],
                    'limitations' => ['Procedure failure was recorded explicitly; no partial output was accepted.'],
                    'verification_status' => 'NOT_VERIFIED',
                    'warnings' => [],
                    'error' => ['class' => $error::class, 'message' => $error->getMessage()],
                    'state_version_before' => $stateVersionBefore,
                    'memory_proposals_count' => 0,
                ];
                $this->workingState->appendProcedureResult($record);
                $this->workingState->addOpenQuestion(
                    'procedure-failure-' . $cycle . '-' . $index,
                    'Procedure failed and requires review: ' . $procedure->id(),
                    $error->getMessage()
                );
                $this->workingState->addLimitation('Internal procedure failed: ' . $procedure->id() . ' (' . $error->getMessage() . ')');
                $this->workingState->addTrace([
                    'seq' => count($this->workingState->snapshot()['trace']) + 1,
                    'type' => 'PROCEDURE_FAILED',
                    'cycle' => $cycle,
                    'procedure_id' => $procedure->id(),
                    'version' => $procedure->version(),
                    'error' => ['class' => $error::class, 'message' => $error->getMessage()],
                    'state_version' => $this->workingState->version(),
                ]);
                $record['state_version_after'] = $this->workingState->version();
                $procedureReports[] = $record;
                continue;
            }

            $admissionGate = new CycleResultAdmissionGate();
            $admission = $admissionGate->assess($invocation, $this->workingState);
            $outputHash = UnifiedCanonical::sha256($result->output);
            $record = [
                'procedure_id' => $procedure->id(),
                'version_requested' => $requestedVersion,
                'version_executed' => $procedure->version(),
                'status' => $result->status,
                'summary' => $result->summary,
                'output' => $result->output,
                'output_sha256' => $outputHash,
                'evidence_refs' => $result->evidenceRefs,
                'limitations' => $result->limitations,
                'verification_status' => $result->verificationStatus,
                'warnings' => $result->warnings,
                'state_version_before' => $stateVersionBefore,
                'memory_proposals_count' => count($result->memoryProposals),
                'memory_proposals' => $result->memoryProposals,
                'memory_proposals_sha256' => UnifiedCanonical::sha256($result->memoryProposals),
            ];

            // Revalidate at the actual WorkingState write boundary. The
            // compare-and-append method performs the version check and append
            // as one owner operation, so a mutation after the read-only gate
            // cannot slip a stale result into canonical procedure_results.
            if ($admission['status'] === 'ADMIT'
                && !$this->workingState->appendProcedureResultIfVersion($record, $invocation->stateVersion)) {
                $admission = $admissionGate->assess($invocation, $this->workingState);
                if ($admission['status'] === 'ADMIT') {
                    // A failed exact-version append must never be treated as
                    // admission, even if a future gate implementation changes.
                    $admission['status'] = 'QUARANTINE';
                    $admission['reason_code'] = 'WORKING_STATE_VERSION_MISMATCH';
                }
            }

            if ($admission['status'] !== 'ADMIT') {
                $quarantinedOutputHash = UnifiedCanonical::sha256($result->output);
                $quarantinedResult = [
                    'summary' => $result->summary,
                    'output' => $result->output,
                    'memory_proposals' => $result->memoryProposals,
                    'evidence_refs' => $result->evidenceRefs,
                    'limitations' => $result->limitations,
                    'verification_status' => $result->verificationStatus,
                    'warnings' => $result->warnings,
                ];
                $quarantinedResultHash = UnifiedCanonical::sha256($quarantinedResult);
                $record = [
                    'runtime_id' => $invocation->runtimeId,
                    'invocation_cycle' => $invocation->cycle,
                    'goal_id' => $invocation->goalId,
                    'current_goal_id' => $admission['current_goal_id'],
                    'procedure_id' => $procedure->id(),
                    'version_requested' => $requestedVersion,
                    'version_executed' => $procedure->version(),
                    'status' => 'STALE_CONTEXT_REJECTED',
                    'summary' => 'Procedure result was quarantined because its invocation context no longer matches the canonical Working State.',
                    'output' => [],
                    'quarantined_output_sha256' => $quarantinedOutputHash,
                    'quarantined_result' => $quarantinedResult,
                    'quarantined_result_sha256' => $quarantinedResultHash,
                    'evidence_refs' => $result->evidenceRefs,
                    'limitations' => array_values(array_unique(array_merge($result->limitations, [
                        'Quarantined result is not integrated; its output digest and admission mismatch are retained for owner review.'
                    ]))),
                    'verification_status' => $result->verificationStatus,
                    'warnings' => $result->warnings,
                    'admission' => $admission,
                    'state_version_before' => $stateVersionBefore,
                    'memory_proposals_count' => count($result->memoryProposals),
                    'memory_commit_status' => 'NOT_ATTEMPTED',
                    'memory_imported_count' => 0,
                ];
                $this->workingState->appendProcedureResult($record);
                $this->workingState->addOpenQuestion(
                    'stale-procedure-result-' . $cycle . '-' . $index,
                    'Procedure result requires reconciliation because its invocation context became stale: ' . $procedure->id(),
                    $admission['reason_code']
                );
                $this->workingState->addLimitation('Stale procedure result quarantined: ' . $procedure->id() . ' (' . $admission['reason_code'] . ')');
                $this->workingState->addTrace([
                    'seq' => count($this->workingState->snapshot()['trace']) + 1,
                    'type' => 'PROCEDURE_RESULT_QUARANTINED',
                    'cycle' => $cycle,
                    'invocation_cycle' => $invocation->cycle,
                    'runtime_id' => $invocation->runtimeId,
                    'goal_id' => $invocation->goalId,
                    'procedure_id' => $procedure->id(),
                    'version' => $procedure->version(),
                    'reason_code' => $admission['reason_code'],
                    'invocation_state_version' => $admission['invocation_state_version'],
                    'current_state_version' => $admission['current_state_version'],
                    'quarantined_output_sha256' => $quarantinedOutputHash,
                    'quarantined_result_sha256' => $quarantinedResultHash,
                    'memory_proposals_not_committed' => count($result->memoryProposals),
                ]);
                $record['state_version_after'] = $this->workingState->version();
                $procedureReports[] = $record;
                continue;
            }

            // The result was already appended by the exact-version
            // compare-and-append operation above. Do not write it a second time.
            foreach ($result->limitations as $limitation) {
                $this->workingState->addLimitation($limitation);
            }
            if ($result->status !== InternalResult::STATUS_COMPLETED) {
                $this->workingState->addOpenQuestion(
                    'procedure-outcome-' . $cycle . '-' . $index,
                    'Procedure returned ' . $result->status . ': ' . $procedure->id(),
                    $result->summary
                );
            }
            $this->workingState->addTrace([
                'seq' => count($this->workingState->snapshot()['trace']) + 1,
                'type' => 'PROCEDURE_EXECUTED',
                'cycle' => $cycle,
                'procedure_id' => $procedure->id(),
                'version' => $procedure->version(),
                'status' => $result->status,
                'output_sha256' => $outputHash,
                'verification_status' => $result->verificationStatus,
                'state_version_before' => $stateVersionBefore,
                'state_version_after' => $this->workingState->version(),
            ]);

            $batchId = null;
            if ($result->memoryProposals !== [] && $this->memoryGateway->hasMemory()) {
                $batchEnvelope = [
                    'format' => 'cognitive-result-batch/1',
                    'runtime_id' => $invocation->runtimeId,
                    'cycle' => $invocation->cycle,
                    'goal_id' => $invocation->goalId,
                    'procedure_id' => $procedure->id(),
                    'procedure_version' => $procedure->version(),
                    'invocation_state_version' => $invocation->stateVersion,
                    'output_sha256' => $outputHash,
                    'result' => $result->toArray(),
                ];
                $batchId = 'cognitive-result-batch-' . substr(hash('sha256', UnifiedCanonical::encode([
                    'runtime_id' => $invocation->runtimeId,
                    'cycle' => $invocation->cycle,
                    'goal_id' => $invocation->goalId,
                    'procedure_id' => $procedure->id(),
                    'procedure_version' => $procedure->version(),
                    'invocation_state_version' => $invocation->stateVersion,
                    'output_sha256' => $outputHash,
                    'memory_proposals_sha256' => UnifiedCanonical::sha256($result->memoryProposals),
                ])), 0, 40);
                try {
                    $this->memoryGateway->prepareResultBatch($batchId, $batchEnvelope);
                    $record['memory_batch_id'] = $batchId;
                    try {
                        $commit = $this->memoryGateway->commitPreparedResultBatch($batchId);
                    } catch (\Throwable $error) {
                        try {
                            $this->memoryGateway->recordResultBatchFailure($batchId, $error::class, $error->getMessage());
                        } catch (\Throwable) {
                            // Prepared envelope remains the recovery source.
                        }
                        $commit = [
                            'status' => 'PENDING_RECOVERY', 'batch_id' => $batchId,
                            'proposals_total' => count($result->memoryProposals), 'imported_count' => 0,
                            'unchanged_count' => 0, 'conflicted_count' => 0,
                            'not_persisted_count' => count($result->memoryProposals),
                            'items' => array_map(static fn (array $proposal, int $proposalIndex): array => [
                                'index' => $proposalIndex, 'status' => 'PENDING_RECOVERY',
                                'record_id' => $proposal['record_id'] ?? null,
                                'record_type' => $proposal['record_type'] ?? null,
                                'logical_key' => $proposal['logical_key'] ?? null,
                            ], $result->memoryProposals, array_keys($result->memoryProposals)),
                            'error' => ['class' => $error::class, 'message' => $error->getMessage()],
                        ];
                        $this->workingState->addOpenQuestion('memory-batch-recovery-' . substr(hash('sha256', $batchId), 0, 16),
                            'Prepared cognitive result batch requires owner-directed recovery.', $batchId);
                        $this->workingState->addLimitation('Memory proposal batch remains PREPARED in durable recovery journal: ' . $batchId);
                        $this->workingState->addTrace([
                            'seq' => count($this->workingState->snapshot()['trace']) + 1,
                            'type' => 'MEMORY_RESULT_BATCH_PENDING_RECOVERY', 'cycle' => $cycle,
                            'procedure_id' => $procedure->id(), 'batch_id' => $batchId,
                            'state_version' => $this->workingState->version(),
                        ]);
                    }
                } catch (\Throwable $error) {
                    $commit = [
                        'status' => 'JOURNAL_PREPARATION_FAILED', 'batch_id' => $batchId,
                        'proposals_total' => count($result->memoryProposals), 'imported_count' => 0,
                        'unchanged_count' => 0, 'conflicted_count' => 0,
                        'not_persisted_count' => count($result->memoryProposals),
                        'items' => array_map(static fn (array $proposal, int $proposalIndex): array => [
                            'index' => $proposalIndex, 'status' => 'NOT_PERSISTED_JOURNAL_UNAVAILABLE',
                            'record_id' => $proposal['record_id'] ?? null,
                            'record_type' => $proposal['record_type'] ?? null,
                            'logical_key' => $proposal['logical_key'] ?? null,
                        ], $result->memoryProposals, array_keys($result->memoryProposals)),
                        'error' => ['class' => $error::class, 'message' => $error->getMessage()],
                    ];
                    $this->workingState->addOpenQuestion('memory-batch-journal-' . substr(hash('sha256', $batchId), 0, 16),
                        'Cognitive result batch could not be durably journaled; proposals remain in Working State if checkpointed.', $batchId);
                    $this->workingState->addLimitation('Durable result-batch journal preparation failed: ' . $batchId);
                }
            } else {
                $commit = $this->memoryGateway->commitProposals($result);
            }
            $memoryCommits[] = ['procedure_id' => $procedure->id(), 'commit' => $commit];
            if (is_string($batchId)) {
                $this->workingState->addTrace([
                    'seq' => count($this->workingState->snapshot()['trace']) + 1,
                    'type' => 'MEMORY_RESULT_BATCH_OUTCOME_RECORDED',
                    'cycle' => $cycle,
                    'procedure_id' => $procedure->id(),
                    'batch_id' => $batchId,
                    'journal_status' => $commit['status'],
                    'state_version' => $this->workingState->version(),
                ]);
            }
            if ($commit['proposals_total'] > 0) {
                if (!$this->memoryGateway->hasMemory()) {
                    $this->workingState->addLimitation('Long-term memory persistence is unavailable; candidate proposals remain in the cycle report only.');
                }
                foreach ($commit['items'] as $item) {
                    if (in_array($item['status'], ['IMPORTED_AS_CANDIDATE', 'UNCHANGED'], true)) {
                        $this->workingState->addMemoryRef([
                            'record_id' => $item['record_id'] ?? null,
                            'record_type' => $item['record_type'] ?? null,
                            'logical_key' => $item['logical_key'] ?? null,
                            'status' => $item['status'],
                        ]);
                    } elseif ($item['status'] === 'CONFLICTED') {
                        $this->workingState->addConflict([
                            'type' => 'MEMORY_PROPOSAL_CONFLICT',
                            'procedure_id' => $procedure->id(),
                            'record_id' => $item['record_id'] ?? null,
                            'logical_key' => $item['logical_key'] ?? null,
                            'reason' => $item['reason'] ?? 'existing_record_content_differs',
                        ]);
                        $this->workingState->addLimitation('Memory proposal conflicted with existing record and was not overwritten: ' . (string) ($item['record_id'] ?? ''));
                    }
                }
                $this->workingState->addTrace([
                    'seq' => count($this->workingState->snapshot()['trace']) + 1,
                    'type' => 'MEMORY_PROPOSALS_PROCESSED',
                    'cycle' => $cycle,
                    'procedure_id' => $procedure->id(),
                    'status' => $commit['status'],
                    'imported_count' => $commit['imported_count'],
                    'unchanged_count' => $commit['unchanged_count'],
                    'conflicted_count' => $commit['conflicted_count'],
                    'not_persisted_count' => $commit['not_persisted_count'],
                    'state_version' => $this->workingState->version(),
                ]);
            }
            $record['memory_commit_status'] = $commit['status'];
            $record['memory_imported_count'] = $commit['imported_count'];
            $record['memory_batch_id'] = $batchId;
            $record['state_version_after'] = $this->workingState->version();
            if (!$this->workingState->annotateProcedureResult(
                $procedure->id(),
                $invocation->stateVersion,
                $outputHash,
                [
                    'memory_batch_id' => $batchId,
                    'memory_commit_status' => $commit['status'],
                    'memory_imported_count' => $commit['imported_count'],
                    'memory_proposals_sha256' => UnifiedCanonical::sha256($result->memoryProposals),
                ]
            )) {
                $this->workingState->addOpenQuestion(
                    'procedure-result-annotation-' . substr(hash('sha256', $procedure->id() . ':' . $invocation->stateVersion . ':' . $outputHash), 0, 16),
                    'Admitted procedure result could not be uniquely annotated with its durable memory batch outcome.',
                    $batchId ?? 'no_memory_batch'
                );
                $this->workingState->addLimitation('Procedure result batch reconciliation metadata is missing or ambiguous.');
            }
            $record['state_version_after'] = $this->workingState->version();
            $procedureReports[] = $record;
        }

        $confidenceAssessment = self::assessConfidence($goalRecord, $procedureReports);
        $this->workingState->setMetadata([
            'identity' => $this->identity->toArray(),
            'confidence' => [
                'confidence' => $confidenceAssessment['confidence']->toArray(),
                'control' => $confidenceAssessment['control']->value,
                'calibration_status' => $confidenceAssessment['status']->value,
                'basis' => $confidenceAssessment['basis'],
                'unchecked' => $confidenceAssessment['unchecked'],
            ],
        ]);
        $this->workingState->addTrace([
            'seq' => count($this->workingState->snapshot()['trace']) + 1,
            'type' => 'CONFIDENCE_ASSESSED',
            'cycle' => $cycle,
            'level' => $confidenceAssessment['confidence']->level,
            'control' => $confidenceAssessment['control']->value,
            'calibration_status' => $confidenceAssessment['status']->value,
            'state_version' => $this->workingState->version(),
            'note' => 'confidence is not truth and is not authorization to act',
        ]);

        $checkpointSnapshot = $this->workingState->snapshot();
        $checkpoint = $this->memoryGateway->persistWorkingState($this->workingState);
        $episodeId = 'unified-cycle-' . substr(hash('sha256', $this->identity->system_id), 0, 16) . '-' . $cycle;
        $episodePayload = [
            'format' => 'unified-cycle-episode/1',
            'system_id' => $this->identity->system_id,
            'cycle' => $cycle,
            'episode_id' => $episodeId,
            'goal_id' => $goalId,
            'goal_question' => $goalRecord->question,
            'attention_active_ids' => $selection['selected'],
            'attention_deferred_ids' => $selection['deferred'],
            'procedure_summaries' => array_map(static fn (array $record): array => [
                'procedure_id' => $record['procedure_id'],
                'version' => $record['version_executed'],
                'status' => $record['status'],
                'verification_status' => $record['verification_status'],
                'output_sha256' => $record['output_sha256'] ?? null,
                'memory_commit_status' => $record['memory_commit_status'] ?? null,
            ], $procedureReports),
            'memory_commit_totals' => self::memoryTotals($memoryCommits),
            'state_sha256' => $checkpointSnapshot['state_sha256'],
            'open_questions_count' => count($checkpointSnapshot['open_questions']),
            'conflicts_count' => count($checkpointSnapshot['conflicts']),
            'limitations' => $checkpointSnapshot['limitations'],
            'recorded_at' => gmdate('Y-m-d\TH:i:s\Z'),
        ];
        $episode = $this->memoryGateway->recordCycleEpisode($episodeId, $episodePayload, $cycle);

        return [
            'format' => self::CYCLE_FORMAT,
            'system_id' => $this->identity->system_id,
            'identity' => $this->identity->toArray(),
            'cycle' => $cycle,
            'goal_id' => $goalId,
            'goal' => [
                'question' => $goalRecord->question,
                'goal_record' => $goalRecord->toArray(),
                'goal_stack' => $goalStack->texts(),
            ],
            'attention' => [
                'active_ids' => $selection['selected'],
                'deferred_ids' => $selection['deferred'],
                'details' => $attentionDetails,
            ],
            'procedures' => $procedureReports,
            'memory_commits' => $memoryCommits,
            'memory_commit_totals' => self::memoryTotals($memoryCommits),
            'confidence' => [
                'confidence' => $confidenceAssessment['confidence']->toArray(),
                'control' => $confidenceAssessment['control']->value,
                'calibration_status' => $confidenceAssessment['status']->value,
                'basis' => $confidenceAssessment['basis'],
                'unchecked' => $confidenceAssessment['unchecked'],
            ],
            'working_state' => $checkpointSnapshot,
            'checkpoint' => $checkpoint,
            'episode' => $episode,
            'trace' => $checkpointSnapshot['trace'],
            'open_questions' => $checkpointSnapshot['open_questions'],
            'conflicts' => $checkpointSnapshot['conflicts'],
            'limitations' => $checkpointSnapshot['limitations'],
            'decision' => [
                'action' => 'NO_EXTERNAL_ACTION',
                'reason' => 'Internal procedures returned candidate results only; no external effect, automatic verification or knowledge promotion was authorized.',
            ],
            'automatic_fact_promotion' => false,
            'external_action_authorized' => false,
        ];
    }

    /** @param array<string,mixed> $options */
    private static function resolveIdentity(array $options): SystemIdentity
    {
        if (($options['identity'] ?? null) instanceof SystemIdentity) {
            return $options['identity'];
        }
        $data = is_array($options['identity'] ?? null) ? $options['identity'] : [];
        $systemId = (string) ($options['system_id'] ?? ($data['system_id'] ?? 'ithink-unified-mind'));
        if (trim($systemId) === '') {
            throw new InvalidArgumentException('system_id must be non-empty.');
        }
        return new SystemIdentity(
            system_id: $systemId,
            repository: (string) ($data['repository'] ?? $options['repository'] ?? 'IThink'),
            revision: (string) ($data['revision'] ?? $options['revision'] ?? 'working-tree'),
            build_id: (string) ($data['build_id'] ?? 'unified-runtime'),
            deployment_id: (string) ($data['deployment_id'] ?? 'local'),
            runtime_instance_id: (string) ($data['runtime_instance_id'] ?? ('runtime-' . substr(hash('sha256', $systemId), 0, 16))),
            version: (string) ($data['version'] ?? '0.1'),
            platform: (string) ($data['platform'] ?? PHP_OS_FAMILY),
            architecture: (string) ($data['architecture'] ?? php_uname('m')),
            configuration_digest: (string) ($data['configuration_digest'] ?? hash('sha256', UnifiedCanonical::encode($data))),
            dependency_manifest: is_array($data['dependency_manifest'] ?? null) ? $data['dependency_manifest'] : [],
            start_time: (string) ($data['start_time'] ?? gmdate('Y-m-d\TH:i:s\Z')),
            validity_interval: (string) ($data['validity_interval'] ?? 'open'),
            identity_provenance: (string) ($data['identity_provenance'] ?? 'configured_at_runtime_start'),
        );
    }

    /** @param array<string,mixed> $request */
    private static function resolveGoal(array $request): GoalRecord
    {
        if (($request['goalRecord'] ?? null) instanceof GoalRecord) {
            return $request['goalRecord'];
        }
        $goal = is_array($request['goal'] ?? null) ? $request['goal'] : $request;
        $question = $goal['question'] ?? $goal['goal'] ?? (is_string($request['goal'] ?? null) ? $request['goal'] : null);
        if (!is_string($question) || trim($question) === '') {
            throw new InvalidArgumentException('Unified mind cycle requires a non-empty goal question.');
        }
        return new GoalRecord(
            question: trim($question),
            whyImportant: (string) ($goal['whyImportant'] ?? ''),
            inScope: (string) ($goal['inScope'] ?? ''),
            outOfScope: (string) ($goal['outOfScope'] ?? ''),
            successCriterion: (string) ($goal['successCriterion'] ?? ''),
            hardConstraints: (string) ($goal['hardConstraints'] ?? GoalRecord::UNKNOWN),
            desirableCriteria: (string) ($goal['desirableCriteria'] ?? GoalRecord::UNKNOWN),
            deadline: (string) ($goal['deadline'] ?? GoalRecord::UNKNOWN),
            errorCost: (string) ($goal['errorCost'] ?? GoalRecord::UNKNOWN),
            reversibility: isset($goal['reversibility']) && is_string($goal['reversibility']) ? $goal['reversibility'] : null,
            responsible: (string) ($goal['responsible'] ?? GoalRecord::UNKNOWN),
            mission: (string) ($goal['mission'] ?? ''),
        );
    }

    /**
     * @param array<string,mixed> $request
     * @param array<string,mixed> $input
     * @return list<WsItem>
     */
    private static function attentionItems(array $request, array $input): array
    {
        $rawItems = is_array($request['items'] ?? null) ? $request['items'] : [];
        if ($rawItems === [] && is_array($input['lemmas'] ?? null)) {
            foreach ($input['lemmas'] as $index => $lemma) {
                if (is_array($lemma)) {
                    $rawItems[] = [
                        'id' => (string) ($lemma['id'] ?? ('lemma-' . $index)),
                        'kind' => 'lemma',
                        'summary' => (string) ($lemma['formulation'] ?? ''),
                        'relevance' => 1,
                        'urgency' => 1,
                        'ignoreCost' => 0,
                        'why_selected' => 'arrived in unified cycle input',
                    ];
                }
            }
        }
        $items = [];
        foreach ($rawItems as $index => $raw) {
            if (!is_array($raw)) {
                throw new InvalidArgumentException('Attention item at index ' . $index . ' must be an array.');
            }
            $id = isset($raw['id']) && is_string($raw['id']) && trim($raw['id']) !== '' ? $raw['id'] : 'item-' . $index;
            $items[] = new WsItem(
                id: $id,
                kind: (string) ($raw['kind'] ?? 'lemma'),
                summary: (string) ($raw['summary'] ?? ''),
                relevance: (int) ($raw['relevance'] ?? 1),
                urgency: (int) ($raw['urgency'] ?? 1),
                ignoreCost: (int) ($raw['ignoreCost'] ?? $raw['ignore_cost'] ?? 0),
                whySelected: (string) ($raw['why_selected'] ?? '')
            );
        }
        return $items;
    }

    /**
     * @param list<array<string,mixed>> $procedureReports
     * @return array<string,mixed>
     */
    private static function assessConfidence(GoalRecord $goalRecord, array $procedureReports): array
    {
        $gaps = 0;
        foreach ($procedureReports as $report) {
            if (in_array($report['status'], ['FAILED', 'NOT_REGISTERED', 'VERSION_MISMATCH', InternalResult::STATUS_PARTIAL, InternalResult::STATUS_ABSTAINED, InternalResult::STATUS_REJECTED], true)) {
                $gaps++;
            }
        }
        $unchecked = $procedureReports === []
            ? ['no_internal_procedure_was_invoked']
            : ($gaps > 0 ? ['one_or_more_internal_procedures_did_not_complete'] : ['procedure_outputs_not_independently_verified']);
        return (new ConfidenceAssessor())->assess([
            'exactFormulation' => $goalRecord->question,
            'objectiveCriterion' => $goalRecord->successCriterion !== '' ? $goalRecord->successCriterion : null,
            'completeness' => $procedureReports === [] ? 'no procedures invoked' : 'requested procedures processed',
            'dataAccuracy' => 'procedure outputs are candidate data, not independently measured facts',
            'independentSources' => 0,
            'commonSourcePresent' => false,
            'measurementVsModel' => 'internal procedure outputs are candidates; no physical measurement chain',
            'interpretationAmbiguity' => $gaps > 0 ? 'procedure gaps recorded in open questions' : 'no procedure gap recorded',
            'sensitivityFlips' => false,
            'sensitiveAssumptions' => [],
            'executionUncertainty' => $gaps > 0 ? 'some procedures failed or stayed partial' : 'all invoked procedures returned a result',
            'comparableHistoryExists' => false,
            'errorCost' => $goalRecord->errorCost,
            'verificationCanChangeDecision' => true,
            'uncheckedCritical' => $unchecked,
        ]);
    }

    /**
     * @param list<array<string,mixed>> $memoryCommits
     * @return array<string,int>
     */
    private static function memoryTotals(array $memoryCommits): array
    {
        $totals = [
            'procedures_with_proposals' => 0,
            'proposals_total' => 0,
            'imported_count' => 0,
            'unchanged_count' => 0,
            'conflicted_count' => 0,
            'not_persisted_count' => 0,
        ];
        foreach ($memoryCommits as $entry) {
            $commit = $entry['commit'] ?? [];
            if (($commit['proposals_total'] ?? 0) > 0) {
                $totals['procedures_with_proposals']++;
            }
            foreach (['proposals_total', 'imported_count', 'unchanged_count', 'conflicted_count', 'not_persisted_count'] as $field) {
                $totals[$field] += (int) ($commit[$field] ?? 0);
            }
        }
        return $totals;
    }
}
