<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-AR04-244 — generic coordination primitives for one distributed cognitive system.
 *
 * Biological facts and domain vocabularies are deliberately not hard-coded here.
 * Module descriptors, signal types, ports and routing policies are supplied by
 * versioned registries (eventually SQL-backed). This class does not simulate
 * biological tissue, create autonomous agents, persist memory or authorize actions.
 */
final class ComparativeNeurofunctionalCoordinator
{
    public const VERSION = 'AL-AR04-244-PHP-0.1.0';

    /**
     * Validate a data-driven processor registry and its directed connections.
     * Cycles are allowed: cognitive systems may contain recurrent interactions.
     *
     * @return array{valid:bool,errors:array<int,array<string,mixed>>,module_ids:array<int,string>}
     */
    public function validateRegistry(array $modules, array $connections): array
    {
        $errors = [];
        $moduleIds = [];
        $moduleMap = [];

        foreach ($modules as $index => $module) {
            if (!is_array($module)) {
                $errors[] = ['code' => 'MODULE_DESCRIPTOR_NOT_OBJECT', 'index' => $index];
                continue;
            }

            $id = $module['module_id'] ?? null;
            if (!is_string($id) || trim($id) === '') {
                $errors[] = ['code' => 'MODULE_ID_INVALID', 'index' => $index];
                continue;
            }
            if (isset($moduleMap[$id])) {
                $errors[] = ['code' => 'DUPLICATE_MODULE_ID', 'module_id' => $id];
                continue;
            }

            $ports = $module['input_ports'] ?? null;
            if (!is_array($ports) || !array_is_list($ports) || $ports === []) {
                $errors[] = ['code' => 'INPUT_PORTS_INVALID', 'module_id' => $id];
                continue;
            }

            $moduleMap[$id] = $module;
            $moduleIds[] = $id;
        }

        $connectionIds = [];
        foreach ($connections as $index => $connection) {
            if (!is_array($connection)) {
                $errors[] = ['code' => 'CONNECTION_NOT_OBJECT', 'index' => $index];
                continue;
            }

            $connectionId = $connection['connection_id'] ?? null;
            $from = $connection['from_module_id'] ?? null;
            $to = $connection['to_module_id'] ?? null;
            $signalType = $connection['signal_type'] ?? null;
            $inputPort = $connection['input_port'] ?? null;

            if (!is_string($connectionId) || trim($connectionId) === '') {
                $errors[] = ['code' => 'CONNECTION_ID_INVALID', 'index' => $index];
                continue;
            }
            if (isset($connectionIds[$connectionId])) {
                $errors[] = ['code' => 'DUPLICATE_CONNECTION_ID', 'connection_id' => $connectionId];
                continue;
            }
            $connectionIds[$connectionId] = true;

            if (!is_string($from) || !is_string($to)
                || !isset($moduleMap[$to]) || ($from !== 'EXTERNAL' && !isset($moduleMap[$from]))) {
                $errors[] = ['code' => 'CONNECTION_ENDPOINT_UNKNOWN', 'connection_id' => $connectionId];
                continue;
            }
            if (!is_string($signalType) || trim($signalType) === ''
                || !is_string($inputPort) || trim($inputPort) === '') {
                $errors[] = ['code' => 'CONNECTION_CONTRACT_INVALID', 'connection_id' => $connectionId];
                continue;
            }

            $targetPorts = $moduleMap[$to]['input_ports'] ?? [];
            if (!in_array($inputPort, $targetPorts, true)) {
                $errors[] = [
                    'code' => 'TARGET_PORT_NOT_DECLARED',
                    'connection_id' => $connectionId,
                    'module_id' => $to,
                    'input_port' => $inputPort,
                ];
            }

            if ($from !== 'EXTERNAL') {
                $outputPort = $connection['output_port'] ?? null;
                $sourcePorts = $moduleMap[$from]['output_ports'] ?? null;
                if (!is_string($outputPort) || trim($outputPort) === ''
                    || !is_array($sourcePorts) || !array_is_list($sourcePorts)
                    || !in_array($outputPort, $sourcePorts, true)) {
                    $errors[] = [
                        'code' => 'SOURCE_PORT_NOT_DECLARED',
                        'connection_id' => $connectionId,
                        'module_id' => $from,
                        'output_port' => $outputPort,
                    ];
                }
            }
        }

        sort($moduleIds, SORT_STRING);
        return ['valid' => $errors === [], 'errors' => $errors, 'module_ids' => $moduleIds];
    }

    /**
     * Build immutable dispatch packets. No processor is executed by this method.
     *
     * A signal is routed only when the connection's signal_type exactly matches
     * and the target module is explicitly enabled.
     *
     * @return array{status:string,packets:array<int,array<string,mixed>>,rejected:array<int,array<string,mixed>>}
     */
    public function planDispatch(array $signals, array $modules, array $connections): array
    {
        $registry = $this->validateRegistry($modules, $connections);
        if (!$registry['valid']) {
            return [
                'status' => 'REGISTRY_INVALID',
                'packets' => [],
                'rejected' => $registry['errors'],
            ];
        }

        $moduleMap = [];
        foreach ($modules as $module) {
            $moduleMap[$module['module_id']] = $module;
        }

        $packets = [];
        $rejected = [];

        foreach ($signals as $signalIndex => $signal) {
            if (!is_array($signal)
                || !is_string($signal['signal_id'] ?? null)
                || trim($signal['signal_id']) === ''
                || !is_string($signal['signal_type'] ?? null)
                || trim($signal['signal_type']) === ''
                || !array_key_exists('payload', $signal)
                || !is_array($signal['source_lineage'] ?? null)
                || !array_is_list($signal['source_lineage'])
                || $signal['source_lineage'] === []) {
                $rejected[] = ['code' => 'SIGNAL_ENVELOPE_INVALID', 'index' => $signalIndex];
                continue;
            }

            $sourceModuleId = $signal['source_module_id'] ?? 'EXTERNAL';
            if (!is_string($sourceModuleId)
                || ($sourceModuleId !== 'EXTERNAL' && !isset($moduleMap[$sourceModuleId]))) {
                $rejected[] = [
                    'code' => 'SIGNAL_SOURCE_MODULE_UNKNOWN',
                    'signal_id' => $signal['signal_id'],
                    'source_module_id' => $sourceModuleId,
                ];
                continue;
            }

            if ($sourceModuleId !== 'EXTERNAL' && ($moduleMap[$sourceModuleId]['enabled'] ?? false) !== true) {
                $rejected[] = [
                    'code' => 'SOURCE_MODULE_DISABLED',
                    'signal_id' => $signal['signal_id'],
                    'source_module_id' => $sourceModuleId,
                ];
                continue;
            }

            $matched = 0;
            foreach ($connections as $connection) {
                if ($connection['from_module_id'] !== $sourceModuleId
                    || $connection['signal_type'] !== $signal['signal_type']) {
                    continue;
                }

                $target = $moduleMap[$connection['to_module_id']];
                if (($target['enabled'] ?? false) !== true) {
                    $rejected[] = [
                        'code' => 'TARGET_MODULE_DISABLED',
                        'signal_id' => $signal['signal_id'],
                        'module_id' => $target['module_id'],
                        'connection_id' => $connection['connection_id'],
                    ];
                    continue;
                }

                $packets[] = [
                    'packet_id' => hash('sha256', $signal['signal_id'] . '|'
                        . $connection['connection_id'] . '|' . $target['module_id']),
                    'signal_id' => $signal['signal_id'],
                    'signal_type' => $signal['signal_type'],
                    'source_module_id' => $sourceModuleId,
                    'target_module_id' => $target['module_id'],
                    'input_port' => $connection['input_port'],
                    'payload' => $signal['payload'],
                    'source_lineage' => $signal['source_lineage'],
                    'context_id' => $signal['context_id'] ?? null,
                    'goal_context' => $signal['goal_context'] ?? null,
                    'uncertainty' => $signal['uncertainty'] ?? null,
                    'algorithm_id' => $signal['algorithm_id'] ?? null,
                    'algorithm_version' => $signal['algorithm_version'] ?? null,
                    'dispatch_status' => 'PLANNED_NOT_EXECUTED',
                ];
                $matched++;
            }

            if ($matched === 0) {
                $rejected[] = [
                    'code' => 'NO_COMPATIBLE_EXTERNAL_ROUTE',
                    'signal_id' => $signal['signal_id'],
                    'signal_type' => $signal['signal_type'],
                ];
            }
        }

        return [
            'status' => 'DISPATCH_PLAN_CREATED',
            'packets' => $packets,
            'rejected' => $rejected,
        ];
    }

    /**
     * Integrate reports without deciding which conflicting report is true.
     *
     * Each report requires report_id, module_id, claim_key, polarity,
     * evidence (list), source_lineage (list), and uncertainty (list).
     *
     * @return array{status:string,claims:array<string,array<string,mixed>>,rejected:array<int,array<string,mixed>>}
     */
    public function integrateReports(array $reports): array
    {
        $claims = [];
        $seenReportIds = [];
        $rejected = [];

        foreach ($reports as $index => $report) {
            if (!is_array($report)
                || !is_string($report['report_id'] ?? null)
                || trim($report['report_id']) === ''
                || !is_string($report['module_id'] ?? null)
                || trim($report['module_id']) === ''
                || !is_string($report['claim_key'] ?? null)
                || trim($report['claim_key']) === ''
                || !is_string($report['context_id'] ?? null)
                || trim($report['context_id']) === ''
                || !is_string($report['polarity'] ?? null)
                || trim($report['polarity']) === ''
                || !is_array($report['evidence'] ?? null)
                || !array_is_list($report['evidence'])
                || !is_array($report['source_lineage'] ?? null)
                || !array_is_list($report['source_lineage'])
                || $report['source_lineage'] === []
                || !is_array($report['uncertainty'] ?? null)
                || !array_is_list($report['uncertainty'])) {
                $rejected[] = ['code' => 'REPORT_ENVELOPE_INVALID', 'index' => $index];
                continue;
            }

            $reportId = $report['report_id'];
            if (isset($seenReportIds[$reportId])) {
                $rejected[] = ['code' => 'DUPLICATE_REPORT_ID', 'report_id' => $reportId];
                continue;
            }
            $seenReportIds[$reportId] = true;

            $claimKey = $report['claim_key'];
            $contextId = $report['context_id'];
            $groupKey = hash('sha256', $this->canonicalJson([$claimKey, $contextId]));
            if (!isset($claims[$groupKey])) {
                $claims[$groupKey] = [
                    'claim_key' => $claimKey,
                    'context_id' => $contextId,
                    'reports' => [],
                    'polarities' => [],
                    'status' => 'UNRESOLVED',
                ];
            }

            $claims[$groupKey]['reports'][] = $report;
            $claims[$groupKey]['polarities'][$report['polarity']] = true;
        }

        foreach ($claims as &$claim) {
            $polarities = array_keys($claim['polarities']);
            sort($polarities, SORT_STRING);
            $claim['polarities'] = $polarities;
            $claim['status'] = count($polarities) > 1
                ? 'CONFLICT_REQUIRES_REVIEW'
                : 'MULTI_SOURCE_CANDIDATE';
        }
        unset($claim);

        ksort($claims, SORT_STRING);
        return [
            'status' => $rejected === [] ? 'REPORTS_INTEGRATED' : 'REPORTS_PARTIALLY_INTEGRATED',
            'claims' => $claims,
            'rejected' => $rejected,
        ];
    }

    /**
     * Deterministic workspace ordering based only on explicit policy inputs.
     * These scores express scheduling priority, never truth or evidence strength.
     *
     * Candidate fields: candidate_id, urgency, goal_relevance, novelty, risk.
     *
     * @return array{status:string,candidates:array<int,array<string,mixed>>,rejected:array<int,array<string,mixed>>}
     */
    public function rankWorkspaceCandidates(array $candidates): array
    {
        $accepted = [];
        $rejected = [];
        $seen = [];

        foreach ($candidates as $index => $candidate) {
            if (!is_array($candidate)
                || !is_string($candidate['candidate_id'] ?? null)
                || trim($candidate['candidate_id']) === '') {
                $rejected[] = ['code' => 'CANDIDATE_ID_INVALID', 'index' => $index];
                continue;
            }

            $id = $candidate['candidate_id'];
            if (isset($seen[$id])) {
                $rejected[] = ['code' => 'DUPLICATE_CANDIDATE_ID', 'candidate_id' => $id];
                continue;
            }
            $seen[$id] = true;

            $valid = true;
            foreach (['urgency', 'goal_relevance', 'novelty', 'risk'] as $field) {
                $value = $candidate[$field] ?? null;
                if (!is_int($value) && !is_float($value)) {
                    $valid = false;
                    break;
                }
                if (!is_finite((float)$value) || $value < 0.0 || $value > 1.0) {
                    $valid = false;
                    break;
                }
            }

            if (!$valid) {
                $rejected[] = ['code' => 'CANDIDATE_SCHEDULING_SCORES_INVALID', 'candidate_id' => $id];
                continue;
            }
            $accepted[] = $candidate;
        }

        usort($accepted, static function (array $a, array $b): int {
            foreach (['urgency', 'goal_relevance', 'novelty'] as $field) {
                $comparison = (float)$b[$field] <=> (float)$a[$field];
                if ($comparison !== 0) {
                    return $comparison;
                }
            }
            $riskComparison = (float)$a['risk'] <=> (float)$b['risk'];
            if ($riskComparison !== 0) {
                return $riskComparison;
            }
            return strcmp($a['candidate_id'], $b['candidate_id']);
        });

        return [
            'status' => $rejected === [] ? 'WORKSPACE_ORDERED' : 'WORKSPACE_PARTIALLY_ORDERED',
            'candidates' => $accepted,
            'rejected' => $rejected,
        ];
    }

    /**
     * Compare prediction and observation only when their declared units and
     * representation identifiers match. This is structural comparison, not
     * statistical model evaluation.
     *
     * @return array{status:string,expected_fingerprint:?string,observed_fingerprint:?string}
     */
    public function comparePrediction(array $prediction, array $observation): array
    {
        foreach ([$prediction, $observation] as $item) {
            if (!is_array($item)
                || !array_key_exists('value', $item)
                || !is_string($item['representation_id'] ?? null)
                || trim($item['representation_id']) === ''
                || !is_string($item['unit'] ?? null)
                || trim($item['unit']) === '') {
                return [
                    'status' => 'NOT_COMPARABLE_INVALID_ENVELOPE',
                    'expected_fingerprint' => null,
                    'observed_fingerprint' => null,
                ];
            }
        }

        if ($prediction['representation_id'] !== $observation['representation_id']
            || $prediction['unit'] !== $observation['unit']) {
            return [
                'status' => 'NOT_COMPARABLE_TYPE_OR_UNIT_MISMATCH',
                'expected_fingerprint' => null,
                'observed_fingerprint' => null,
            ];
        }

        $expected = hash('sha256', $this->canonicalJson($prediction['value']));
        $observed = hash('sha256', $this->canonicalJson($observation['value']));

        return [
            'status' => hash_equals($expected, $observed) ? 'EXACT_MATCH' : 'STRUCTURAL_MISMATCH',
            'expected_fingerprint' => $expected,
            'observed_fingerprint' => $observed,
        ];
    }

    private function canonicalJson(mixed $value): string
    {
        $normalized = $this->normalizeValue($value);
        $json = json_encode(
            $normalized,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION | JSON_THROW_ON_ERROR
        );
        return $json;
    }

    private function normalizeValue(mixed $value): mixed
    {
        if (!is_array($value)) {
            return $value;
        }

        if (array_is_list($value)) {
            return array_map(fn(mixed $item): mixed => $this->normalizeValue($item), $value);
        }

        ksort($value, SORT_STRING);
        foreach ($value as $key => $item) {
            $value[$key] = $this->normalizeValue($item);
        }
        return $value;
    }
}
