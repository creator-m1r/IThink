<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/autoload.php';

use IThink\AgiPhp\CausalWorldModel;
use IThink\AgiPhp\Entity;
use IThink\AgiPhp\EventRecord;
use IThink\AgiPhp\CausalRelation;
use IThink\AgiPhp\ExecutionTraceRecorder;
use IThink\AgiPhp\Memory\CausalTraceInventoryProvider;
use IThink\AgiPhp\Memory\DependencyInventoryProviderCoordinator;

function al652Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-652: ' . $message);
}

$model = new CausalWorldModel();
$model->registerEntity(new Entity(
    'entity-1','v1','machine','machine-identity',[],[],'2026-Q4',null,'source:entity',0.99,'ACTIVE'
));
$model->registerEvent(new EventRecord(
    'event-1','sensor_observation',['entity-1'],'2026-12-24T10:00:00Z',
    ['temperature'=>20],['temperature'=>21],'sensor-1',['room'=>'A'],
    'OBSERVED','±0.2 C','sensor-log','NOT_ESTABLISHED'
));
$model->registerCausalRelation(new CausalRelation(
    'temperature','heating-process','pressure','INCREASES','5s','mechanism-ref',
    ['machine_running'],['ambient_temperature'],['thermal_expansion'],['load'],
    'OBSERVATIONAL_ASSOCIATION',['no_unmeasured_confounding'=>'untested'],
    'low','machine-A',['temperature->pressure via alternative mechanism']
));
$trace = new ExecutionTraceRecorder(
    'trace-1','task-1','controller','temperature_read',
    'protected:input-digest','PASS',
    [
        ['sequence'=>1,'event'=>'sensor_read','time'=>'10:00:00Z'],
        ['sequence'=>2,'event'=>'threshold_branch','time'=>'10:00:01Z'],
    ],
    [['from'=>'IDLE','to'=>'SAMPLED','sequence'=>1]],
    [['branch'=>'temperature_gt_20','selected'=>true,'sequence'=>2]],
    [['tool'=>'sensor.read','result'=>'21 C','sequence'=>1]],
    [['cpu_ms'=>2]],'NONE','sha256:output','PASS',[],
    [['check'=>'range','status'=>'PASS']],'COMPLETE'
);
$provider = new CausalTraceInventoryProvider($model, [$trace]);
$before = $model->inventorySnapshot();
$receipt = $provider->provide(21, 100);
$after = $model->inventorySnapshot();
al652Check($provider->domain() === 'causal_trace_store', 'required domain identifier');
al652Check($receipt['enumeration_complete'] === true, 'all source records enumerated');
al652Check($receipt['coverage_complete'] === false, 'in-process sources do not claim full persistent coverage');
al652Check($receipt['persistence_status'] === 'INJECTED_IN_PROCESS_OBJECTS_ONLY', 'persistence limitation explicit');
al652Check($receipt['historical_completeness'] === 'NOT_ESTABLISHED', 'history absence not misreported as empty history');
al652Check($receipt['inventory']['entities'][0]['entity_id'] === 'entity-1', 'entity identity retained');
al652Check($receipt['inventory']['event_records'][0]['status'] === 'OBSERVED', 'event observation status retained');
al652Check($receipt['inventory']['event_records'][0]['causal_attribution_status'] === 'NOT_ESTABLISHED', 'event causal attribution remains unestablished');
al652Check($receipt['inventory']['causal_relations'][0]['evidence_class'] === 'OBSERVATIONAL_ASSOCIATION', 'causal evidence class retained');
al652Check($receipt['inventory']['causal_relations'][0]['identification_assumptions']['no_unmeasured_confounding'] === 'untested', 'identification assumptions retained verbatim');
al652Check($receipt['inventory']['causal_relations'][0]['competing_graph_alternatives'][0] !== '', 'competing graph alternatives retained');
al652Check($receipt['causal_evidence_class_counts']['OBSERVATIONAL_ASSOCIATION'] === 1, 'evidence class summary computed from records');
al652Check($receipt['event_attribution_status_counts']['NOT_ESTABLISHED'] === 1, 'attribution status summary computed from records');
al652Check($receipt['inventory']['execution_traces'][0]['trace_completeness_status'] === 'COMPLETE', 'execution trace completeness retained');
al652Check(count($receipt['inventory']['execution_traces'][0]['ordered_events']) === 2, 'ordered trace events retained');
al652Check($receipt['inventory']['execution_traces'][0]['branch_decisions'][0]['selected'] === true, 'branch decisions retained');
al652Check($receipt['trace_completeness_status_counts']['COMPLETE'] === 1, 'trace completeness summary computed');
al652Check($receipt['nodes'] === [] && $receipt['enumerated_edge_count'] === 0, 'no unsupported graph nodes or edges fabricated');
al652Check($receipt['causal_graph_claimed'] === false, 'receipt explicitly does not claim identified causal graph');
al652Check($receipt['mutation_performed'] === false && $before === $after, 'inventory is read-only');
$limited = $provider->provide(21, 2);
al652Check($limited['enumeration_complete'] === false, 'shared limit reports partial enumeration');
al652Check($limited['enumerated_record_count'] === 2, 'shared limit applies across all collections');
$empty = (new CausalTraceInventoryProvider(null, []))->provide(21, 10);
al652Check($empty['enumeration_complete'] === true && $empty['coverage_complete'] === false, 'empty injected source distinguished from complete domain coverage');
$collection = (new DependencyInventoryProviderCoordinator([$provider]))->collect(21, 100);
al652Check(in_array('causal_trace_store', $collection['registered_domains'], true), 'coordinator registers causal trace domain');
al652Check(!in_array('causal_trace_store', $collection['missing_domains'], true), 'causal trace domain no longer missing');
al652Check($collection['collection_complete'] === false, 'other absent providers keep collection incomplete');
$invalidRevision = false;
try { $provider->provide(0, 10); } catch (InvalidArgumentException) { $invalidRevision = true; }
al652Check($invalidRevision, 'non-positive source revision rejected');
$invalidLimit = false;
try { $provider->provide(21, 10001); } catch (InvalidArgumentException) { $invalidLimit = true; }
al652Check($invalidLimit, 'limit above hard maximum rejected');
$invalidTrace = false;
try { new CausalTraceInventoryProvider(null, [new stdClass()]); } catch (InvalidArgumentException) { $invalidTrace = true; }
al652Check($invalidTrace, 'non-recorder input rejected');

echo "AL-652 Causal trace inventory provider: PASS (28 assertions)\n";
