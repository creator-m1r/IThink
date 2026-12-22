<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use JsonException;

/**
 * AL-272-69 — deterministic, side-effect-free structural validation of DID envelopes.
 * It does not resolve external references, verify science, execute inference,
 * persist records, approve reviews or promote canonical knowledge.
 */
final class DerivedInsightDossierValidator
{
    public const VALIDATOR_ID = 'AL-AR04-272-69';
    public const REPORT_SCHEMA_VERSION = '1.0.0';

    private const REQUIRED = [
        'dossier_schema_version','dossier_id','dossier_revision','question','target_claim',
        'knowledge_snapshot','inputs','nodes','edges','derivation_steps','assumptions',
        'alternatives','residuals','scope','predictions','falsifiers','owner_reviews',
        'uncertainty','limitations','lifecycle_status','content_hash_algorithm',
    ];
    private const TOP_FIELDS = [
        'dossier_schema_version','dossier_id','dossier_revision','question','target_claim',
        'knowledge_snapshot','inputs','nodes','edges','derivation_steps','assumptions',
        'alternatives','residuals','scope','predictions','falsifiers','owner_reviews',
        'uncertainty','limitations','lifecycle_status','content_hash_algorithm',
        'created_at','created_by','change_reason',
    ];
    private const NODE_FIELDS = [
        'node_id','node_type','epistemic_type','object_ref','candidate_local','content_hash',
        'scope_ref','scope','scope_status','schema_version','owner_id','label','description','metadata',
    ];
    private const EDGE_FIELDS = [
        'edge_id','from_node_id','to_node_id','edge_type','epistemic_type','derivation_step_id',
        'supporting_refs','context','scope','scope_ref','schema_version','metadata',
    ];
    private const STEP_FIELDS = [
        'step_id','inference_kind','premise_node_ids','output_node_id','procedure_ref',
        'procedure_version','transformation','assumptions','preconditions','scope',
        'required_validation_owner','validation_state','validation_ref','uncertainty_propagation',
        'expected_invariants','known_failure_modes','required_test','metadata',
    ];
    private const EPISTEMIC = [
        'OBSERVATION','SOURCE_ASSERTION','VALIDATED_RESULT','SYNTHESIS_RESULT',
        'REPLICATION_RESULT','ANALYTICAL_RESULT','FORMAL_RESULT','CAUSAL_RESULT',
        'ASSUMPTION','ANALOGY_MAPPING','INFERENCE_STEP','DERIVED_INSIGHT_CANDIDATE','UNKNOWN',
    ];
    private const EDGE_TYPES = [
        'SUPPORTS','CONTRADICTS','QUALIFIES','DERIVED_FROM','REQUIRES_ASSUMPTION',
        'ANALOGOUS_TO','PREDICTS','TESTED_BY','FALSIFIED_BY','BOUNDED_BY','REVIEWED_BY',
    ];
    private const INFERENCE = ['DEDUCTIVE','INDUCTIVE','ABDUCTIVE','ANALOGICAL','STATISTICAL','CAUSAL','HEURISTIC'];
    private const LIFECYCLE = [
        'ASSEMBLY_REQUESTED','INPUTS_PINNED','GRAPH_VALIDATED_STRUCTURALLY','CANDIDATE_STORED',
        'INCOMPLETE_CANDIDATE_STORED','REJECTED_BEFORE_PERSISTENCE','SUPERSEDED_BY_NEW_DOSSIER_REVISION',
    ];
    private const SPECIALIST = ['DEDUCTIVE'=>'AL-272-42','STATISTICAL'=>'AL-272-40','CAUSAL'=>'AL-272-38'];
    private const DEFAULT_LIMITS = [
        'max_payload_bytes'=>1048576,'max_nesting_depth'=>48,'max_total_values'=>100000,
        'max_inputs'=>2500,'max_nodes'=>5000,'max_edges'=>10000,'max_derivation_steps'=>2500,
    ];
    private const ABSOLUTE_LIMITS = [
        'max_payload_bytes'=>8388608,'max_nesting_depth'=>96,'max_total_values'=>500000,
        'max_inputs'=>10000,'max_nodes'=>20000,'max_edges'=>40000,'max_derivation_steps'=>10000,
    ];

    /** @param array<string,mixed> $dossier @param array<string,int> $limits */
    public function validate(array $dossier, array $limits = []): array
    {
        $violations = $unknowns = $incomplete = [];
        $effective = self::DEFAULT_LIMITS;
        foreach ($limits as $key=>$value) {
            if (!array_key_exists($key,self::DEFAULT_LIMITS) || !is_int($value) || $value < 1 || $value > self::ABSOLUTE_LIMITS[$key]) {
                $this->add($violations,'DID_RESOURCE_LIMIT_INVALID','$.limits.'.$key,'Unknown or unsafe resource limit.');
                continue;
            }
            $effective[$key]=$value;
        }
        $metrics=['inputs'=>0,'nodes'=>0,'edges'=>0,'derivation_steps'=>0,'total_values'=>0,'nesting_depth'=>0,'payload_bytes'=>null];
        if ($dossier===[] || array_is_list($dossier)) {
            $this->add($violations,'DID_ENVELOPE_NOT_OBJECT','$','Dossier must be a non-empty object-shaped associative array.');
            return $this->makeReport($violations,$unknowns,$incomplete,$metrics,$effective,null,$dossier['lifecycle_status']??null);
        }
        foreach (self::REQUIRED as $field) if (!array_key_exists($field,$dossier)) $this->add($violations,'DID_REQUIRED_FIELD_MISSING','$.'.$field,'Required envelope field is absent.');
        $this->unknownFields($dossier,self::TOP_FIELDS,'

        foreach (['inputs','nodes','edges','derivation_steps','assumptions','alternatives','residuals','predictions','falsifiers','owner_reviews','limitations'] as $field) {
            if (!array_key_exists($field,$dossier)) continue;
            if (!is_array($dossier[$field]) || !array_is_list($dossier[$field])) $this->add($violations,'DID_COLLECTION_MUST_BE_LIST','$.'.$field,'Collection must be a list.');
            else $metrics[$field]=count($dossier[$field]);
        }
        foreach (['knowledge_snapshot','scope','uncertainty'] as $field) {
            if (isset($dossier[$field]) && (!is_array($dossier[$field]) || array_is_list($dossier[$field]))) $this->add($violations,'DID_FIELD_MUST_BE_OBJECT','$.'.$field,'Field must be an object-shaped associative array.');
        }

        $inputs = isset($dossier['inputs']) && is_array($dossier['inputs']) && array_is_list($dossier['inputs'])
            ? $this->inputs($dossier['inputs'],$violations,$unknowns) : [];
        $nodes = isset($dossier['nodes']) && is_array($dossier['nodes']) && array_is_list($dossier['nodes'])
            ? $this->nodes($dossier['nodes'],$inputs,$violations,$unknowns) : [];
        $assumptions = $this->assumptions($dossier['assumptions']??[],$violations,$unknowns);
        $steps = isset($dossier['derivation_steps']) && is_array($dossier['derivation_steps']) && array_is_list($dossier['derivation_steps'])
            ? $this->steps($dossier['derivation_steps'],$nodes,$assumptions,$violations,$unknowns,$incomplete) : [];
        if (isset($dossier['edges']) && is_array($dossier['edges']) && array_is_list($dossier['edges'])) {
            $this->edges($dossier['edges'],$nodes,$steps,$violations,$unknowns);
        }
        $this->detectDerivationCycles($steps,$nodes,$violations);
        $this->validateLifecycle($dossier['lifecycle_status']??null,$incomplete,$violations);

        $hash=null;
        if ($violations===[]) {
            try {
                $json=$this->canonicalJson($dossier);
                $metrics['payload_bytes']=strlen($json);
                if ($metrics['payload_bytes']>$effective['max_payload_bytes']) $this->add($violations,'DID_RESOURCE_PAYLOAD_LIMIT_EXCEEDED','$','Canonical JSON payload exceeds configured byte budget.');
                else $hash=hash('sha256',$json);
            } catch (JsonException) {
                $this->add($violations,'DID_CANONICAL_SERIALIZATION_FAILED','$','Canonical JSON failed; invalid UTF-8, recursive value or unsupported value may be present.');
            }
        }
        $this->sortIssues($violations); $this->sortIssues($unknowns); $this->sortIssues($incomplete);
        return $this->makeReport($violations,$unknowns,$incomplete,$metrics,$effective,$hash,$dossier['lifecycle_status']??null);
    }

    private function envelopeScalars(array $d,array &$v): void
    {
        if (isset($d['dossier_schema_version']) && $d['dossier_schema_version']!=='1.0.0') $this->add($v,'DID_SCHEMA_VERSION_UNSUPPORTED','$.dossier_schema_version','Only schema version 1.0.0 is supported.');
        foreach (['dossier_id','question','target_claim','content_hash_algorithm'] as $f) if (isset($d[$f]) && (!is_string($d[$f]) || trim($d[$f])==='')) $this->add($v,'DID_TEXT_FIELD_INVALID','$.'.$f,'Field must be non-empty text.');
        if (isset($d['dossier_revision']) && (!is_int($d['dossier_revision']) || $d['dossier_revision']<1)) $this->add($v,'DID_REVISION_INVALID','$.dossier_revision','Revision must be a positive integer.');
        if (isset($d['content_hash_algorithm']) && $d['content_hash_algorithm']!=='sha256') $this->add($v,'DID_HASH_ALGORITHM_UNSUPPORTED','$.content_hash_algorithm','Only sha256 is supported.');
        if (isset($d['knowledge_snapshot']) && is_array($d['knowledge_snapshot']) && $d['knowledge_snapshot']===[]) $this->add($v,'DID_KNOWLEDGE_SNAPSHOT_EMPTY','$.knowledge_snapshot','Pinned knowledge snapshot descriptor is required.');
        if (isset($d['lifecycle_status']) && !in_array($d['lifecycle_status'],self::LIFECYCLE,true)) $this->add($v,'DID_LIFECYCLE_STATUS_FORBIDDEN','$.lifecycle_status','Lifecycle status is outside the candidate-only vocabulary.');
        foreach (['scope','uncertainty'] as $f) if (isset($d[$f]) && is_array($d[$f]) && $d[$f]===[]) $this->add($v,'DID_FIELD_EMPTY','$.'.$f,'Declare structure or an explicit UNKNOWN state.');
    }

    private function resourceBudget(array $root,array $limits,array &$metrics,array &$v): void
    {
        $stack=[[$root,1,'$']]; $count=0; $depthMax=0; $estimate=2;
        while ($stack!==[]) {
            [$value,$depth,$path]=array_pop($stack); $count++; $depthMax=max($depthMax,$depth);
            if ($count>$limits['max_total_values']) { $this->add($v,'DID_RESOURCE_VALUE_BUDGET_EXCEEDED','$','Value traversal exceeds configured budget.'); break; }
            if ($depth>$limits['max_nesting_depth']) { $this->add($v,'DID_RESOURCE_NESTING_LIMIT_EXCEEDED',$path,'Payload nesting exceeds configured depth.'); break; }
            if (is_array($value)) {
                foreach ($value as $key=>$child) {
                    $estimate+=(is_string($key)?strlen($key):4)+4;
                    if ($estimate>$limits['max_payload_bytes']) break 2;
                    $stack[]=[$child,$depth+1,$path.(is_int($key)?'['.$key.']':'.'.$key)];
                }
            } elseif (is_string($value)) $estimate+=strlen($value)+2;
            elseif (is_int($value)||is_float($value)||is_bool($value)||$value===null) $estimate+=24;
            else $this->add($v,'DID_VALUE_TYPE_UNSUPPORTED',$path,'Value cannot be represented in the JSON envelope.');
            if ($estimate>$limits['max_payload_bytes']) break;
        }
        $metrics['total_values']=$count; $metrics['nesting_depth']=$depthMax;
        if ($estimate>$limits['max_payload_bytes']) {
            $metrics['payload_bytes']=null;
            $this->add($v,'DID_RESOURCE_PAYLOAD_LIMIT_EXCEEDED','$','Estimated payload exceeds configured byte budget.');
        }
    }

    private function inputs(array $items,array &$v,array &$u): array
    {
        $index=[];$ids=[];
        foreach ($items as $i=>$item) {
            $p='$.inputs['.$i.']';
            if (!is_array($item)||array_is_list($item)) { $this->add($v,'DID_INPUT_NOT_OBJECT',$p,'Input must be an object.'); continue; }
            $this->required($item,['object_ref','content_hash','epistemic_type','role'],$p,$v);
            if (isset($item['input_id'])) {
                $id=$item['input_id'];
                if (!is_string($id)||trim($id)===''||isset($ids[$id])) $this->add($v,'DID_INPUT_ID_INVALID_OR_DUPLICATE',$p.'.input_id','Input ID must be unique non-empty text.');
                else $ids[$id]=true;
            }
            $ref=$this->objectRef($item['object_ref']??null,$p.'.object_ref',$v,$u);
            $hash=$item['content_hash']??null;
            if (!is_string($hash)||preg_match('/^[a-f0-9]{64}$/i',$hash)!==1) $this->add($v,'DID_INPUT_CONTENT_HASH_INVALID',$p.'.content_hash','Input hash must be SHA-256.');
            if (!in_array($item['epistemic_type']??null,self::EPISTEMIC,true)) $this->add($v,'DID_EPISTEMIC_TYPE_INVALID',$p.'.epistemic_type','Unknown epistemic type.');
            if (!is_string($item['role']??null)||trim($item['role'])==='') $this->add($v,'DID_INPUT_ROLE_INVALID',$p.'.role','Input role is required.');
            if ($ref!==null) {
                $key=$this->refKey($ref);
                if (isset($index[$key])) $this->add($v,'DID_DUPLICATE_INPUT_OBJECT_REF',$p.'.object_ref','Exact ObjectRef is duplicated.');
                else $index[$key]=['object_ref'=>$ref,'content_hash'=>is_string($hash)?strtolower($hash):null,'epistemic_type'=>$item['epistemic_type']??null,'role'=>$item['role']??null];
            }
            $this->unknownFields($item,['input_id','object_ref','content_hash','epistemic_type','role','owner_result_ref','source_refs','metadata'],$p,$v,$u);
        }
        return $index;
    }

    private function nodes(array $items,array $inputs,array &$v,array &$u): array
    {
        $index=[];
        foreach ($items as $i=>$node) {
            $p='$.nodes['.$i.']';
            if (!is_array($node)||array_is_list($node)) { $this->add($v,'DID_NODE_NOT_OBJECT',$p,'Node must be an object.'); continue; }
            $this->required($node,['node_id','node_type','epistemic_type','schema_version'],$p,$v);
            $id=$node['node_id']??null;
            if (!is_string($id)||trim($id)===''||isset($index[$id])) { $this->add($v,'DID_NODE_ID_INVALID_OR_DUPLICATE',$p.'.node_id','Node ID must be unique non-empty text.'); continue; }
            if (!is_string($node['node_type']??null)||trim($node['node_type'])==='') $this->add($v,'DID_NODE_TYPE_INVALID',$p.'.node_type','Node type is required.');
            if (!in_array($node['epistemic_type']??null,self::EPISTEMIC,true)) $this->add($v,'DID_NODE_EPISTEMIC_TYPE_INVALID',$p.'.epistemic_type','Unknown node epistemic type.');
            if (!is_string($node['schema_version']??null)||trim($node['schema_version'])==='') $this->add($v,'DID_NODE_SCHEMA_VERSION_INVALID',$p.'.schema_version','Node schema version is required.');
            $hasRef=array_key_exists('object_ref',$node); $local=($node['candidate_local']??false)===true;
            if ($hasRef===$local) $this->add($v,'DID_NODE_ORIGIN_AMBIGUOUS',$p,'Node must have exact object_ref OR candidate_local=true.');
            if ($hasRef) {
                $ref=$this->objectRef($node['object_ref'],$p.'.object_ref',$v,$u);
                if ($ref!==null) {
                    $key=$this->refKey($ref);
                    if (!isset($inputs[$key])) $this->add($v,'DID_NODE_INPUT_NOT_DECLARED',$p.'.object_ref','Persisted node must match a pinned dossier input.');
                    else {
                        if (!is_string($node['content_hash']??null)||!hash_equals((string)$inputs[$key]['content_hash'],strtolower($node['content_hash']))) $this->add($v,'DID_NODE_INPUT_HASH_MISMATCH',$p.'.content_hash','Node must preserve exact input hash.');
                        if (($node['epistemic_type']??null)!==$inputs[$key]['epistemic_type']) $this->add($v,'DID_NODE_EPISTEMIC_TYPE_CHANGED',$p.'.epistemic_type','Input node cannot upgrade its epistemic type.');
                    }
                }
            } elseif ($local && ($node['epistemic_type']??null)==='VALIDATED_RESULT') $this->add($v,'DID_CANDIDATE_NODE_CANNOT_CLAIM_VALIDATED_RESULT',$p.'.epistemic_type','Task-local candidate cannot self-assert validation.');
            if (!array_key_exists('scope_ref',$node)&&!array_key_exists('scope',$node)&&($node['scope_status']??null)!=='UNKNOWN') $this->add($v,'DID_NODE_SCOPE_UNDECLARED',$p,'Node requires scope or explicit UNKNOWN.');
            $index[$id]=$node;
            $this->unknownFields($node,self::NODE_FIELDS,$p,$v,$u);
        }
        foreach ($inputs as $key=>$input) {
            $found=false;
            foreach ($index as $node) if (isset($node['object_ref']) && $this->refKey($node['object_ref'])===$key) { $found=true; break; }
            if (!$found) $this->add($v,'DID_INPUT_WITHOUT_GRAPH_NODE','$.inputs','Every pinned input must be represented by at least one graph node.');
        }
        return $index;
    }

    private function assumptions(mixed $items,array &$v,array &$u): array
    {
        if (!is_array($items)||!array_is_list($items)) return [];
        $ids=[];
        foreach ($items as $i=>$item) {
            $p='$.assumptions['.$i.']';
            if (!is_array($item)||array_is_list($item)) { $this->add($v,'DID_ASSUMPTION_NOT_OBJECT',$p,'Assumption must be an object.'); continue; }
            $id=$item['assumption_id']??null;
            if (!is_string($id)||trim($id)===''||isset($ids[$id])) $this->add($v,'DID_ASSUMPTION_ID_INVALID_OR_DUPLICATE',$p.'.assumption_id','Assumption ID must be unique non-empty text.');
            else $ids[$id]=true;
            if (!is_string($item['statement']??null)||trim($item['statement'])==='') $this->add($v,'DID_ASSUMPTION_STATEMENT_MISSING',$p.'.statement','Assumption statement is required.');
            if (($item['epistemic_type']??'ASSUMPTION')!=='ASSUMPTION') $this->add($v,'DID_ASSUMPTION_EPISTEMIC_TYPE_INVALID',$p.'.epistemic_type','Assumption record must retain ASSUMPTION epistemic type.');
            $this->unknownFields($item,['assumption_id','statement','epistemic_type','scope','evidence_refs','owner_id','metadata'],$p,$v,$u);
        }
        return $ids;
    }

    private function steps(array $items,array $nodes,array $assumptions,array &$v,array &$u,array &$incomplete): array
    {
        $index=[];
        foreach ($items as $i=>$step) {
            $p='$.derivation_steps['.$i.']';
            if (!is_array($step)||array_is_list($step)) { $this->add($v,'DID_STEP_NOT_OBJECT',$p,'Derivation step must be an object.'); continue; }
            $id=$step['step_id']??null;
            if (!is_string($id)||trim($id)===''||isset($index[$id])) { $this->add($v,'DID_STEP_ID_INVALID_OR_DUPLICATE',$p.'.step_id','Step ID must be unique non-empty text.'); continue; }
            $index[$id]=$step;
            $this->required($step,['step_id','inference_kind','premise_node_ids','output_node_id'],$p,$v);
            $kind=$step['inference_kind']??null;
            if (!in_array($kind,self::INFERENCE,true)) $this->add($v,'DID_INFERENCE_KIND_INVALID',$p.'.inference_kind','Unknown inference kind.');
            $premises=$step['premise_node_ids']??null;
            if (!is_array($premises)||!array_is_list($premises)||$premises===[]) $this->add($v,'DID_STEP_PREMISES_INVALID',$p.'.premise_node_ids','Ordered non-empty premise list is required.');
            else foreach ($premises as $premise) if (!is_string($premise)||!isset($nodes[$premise])) $this->add($v,'DID_STEP_PREMISE_NODE_UNKNOWN',$p.'.premise_node_ids','Premise node does not exist.');
            $output=$step['output_node_id']??null;
            if (!is_string($output)||!isset($nodes[$output])) $this->add($v,'DID_STEP_OUTPUT_NODE_UNKNOWN',$p.'.output_node_id','Output node does not exist.');
            foreach (['procedure_ref','procedure_version','transformation','preconditions','scope','required_validation_owner','validation_state','uncertainty_propagation','expected_invariants','known_failure_modes','required_test'] as $field) {
                if (!array_key_exists($field,$step)||$step[$field]===null||$step[$field]===''||$step[$field]===[]) $incomplete[]=['code'=>'DID_STEP_OBLIGATION_MISSING','path'=>$p.'.'.$field,'message'=>'Derivation obligation is absent; this step cannot be reported as verified.'];
            }
            if (!is_array($step['assumptions']??null)||!array_is_list($step['assumptions'])) $this->add($v,'DID_STEP_ASSUMPTIONS_INVALID',$p.'.assumptions','Assumption references must be a list, including an empty list.');
            else foreach ($step['assumptions'] as $assumption) if (!is_string($assumption)||!isset($assumptions[$assumption])) $this->add($v,'DID_STEP_ASSUMPTION_UNKNOWN',$p.'.assumptions','Assumption reference does not resolve.');
            if (isset(self::SPECIALIST[$kind])&&($step['required_validation_owner']??null)!==self::SPECIALIST[$kind]) $this->add($v,'DID_SPECIALIST_VALIDATION_OWNER_MISMATCH',$p.'.required_validation_owner','Inference kind must route to canonical specialist owner.');
            if (($step['validation_state']??null)==='VALIDATED_BY_OWNER'&&(!is_array($step['validation_ref']??null)||$step['validation_ref']===[])) $this->add($v,'DID_VALIDATION_REFERENCE_MISSING',$p.'.validation_ref','Owner-validated state requires a validation reference.');
            if (is_string($output)&&isset($nodes[$output])) {
                $type=$nodes[$output]['epistemic_type']??null;
                if ($type==='FORMAL_RESULT'&&($kind!=='DEDUCTIVE'||($step['required_validation_owner']??null)!=='AL-272-42'||($step['validation_state']??null)!=='VALIDATED_BY_OWNER'||!is_array($step['validation_ref']??null))) $this->add($v,'DID_FORMAL_RESULT_NOT_OWNER_VALIDATED',$p.'.output_node_id','Formal result requires deductive inference and exact AL-272-42 validation.');
                if (in_array($type,['VALIDATED_RESULT','CAUSAL_RESULT','SYNTHESIS_RESULT','REPLICATION_RESULT','ANALYTICAL_RESULT'],true)&&(($step['validation_state']??null)!=='VALIDATED_BY_OWNER'||!is_array($step['validation_ref']??null))) $this->add($v,'DID_VALIDATED_EPISTEMIC_UPGRADE_UNSUPPORTED',$p.'.output_node_id','Validated/specialist result requires explicit owner validation reference.');
                if ($type==='FORMAL_RESULT'&&$kind!=='DEDUCTIVE') $this->add($v,'DID_NON_DEDUCTIVE_FORMAL_RESULT',$p.'.output_node_id','Non-deductive inference cannot produce a formal proof result.');
            }
            $this->unknownFields($step,self::STEP_FIELDS,$p,$v,$u);
        }
        return $index;
    }

    private function edges(array $items,array $nodes,array $steps,array &$v,array &$u): void
    {
        $ids=[];
        foreach ($items as $i=>$edge) {
            $p='$.edges['.$i.']';
            if (!is_array($edge)||array_is_list($edge)) { $this->add($v,'DID_EDGE_NOT_OBJECT',$p,'Edge must be an object.'); continue; }
            $this->required($edge,['edge_id','from_node_id','to_node_id','edge_type','epistemic_type','supporting_refs','schema_version'],$p,$v);
            $id=$edge['edge_id']??null;
            if (!is_string($id)||trim($id)===''||isset($ids[$id])) $this->add($v,'DID_EDGE_ID_INVALID_OR_DUPLICATE',$p.'.edge_id','Edge ID must be unique non-empty text.');
            else $ids[$id]=true;
            foreach (['from_node_id','to_node_id'] as $end) if (!is_string($edge[$end]??null)||!isset($nodes[$edge[$end]])) $this->add($v,'DID_EDGE_ENDPOINT_UNKNOWN',$p.'.'.$end,'Edge endpoint must resolve inside dossier.');
            if (!in_array($edge['edge_type']??null,self::EDGE_TYPES,true)) $this->add($v,'DID_EDGE_TYPE_INVALID',$p.'.edge_type','Unknown edge type.');
            if (!in_array($edge['epistemic_type']??null,self::EPISTEMIC,true)) $this->add($v,'DID_EDGE_EPISTEMIC_TYPE_INVALID',$p.'.epistemic_type','Unknown edge epistemic type.');
            if (!is_array($edge['supporting_refs']??null)||!array_is_list($edge['supporting_refs'])) $this->add($v,'DID_EDGE_SUPPORTING_REFS_INVALID',$p.'.supporting_refs','Supporting refs must be a list.');
            if (isset($edge['derivation_step_id'])&&(!is_string($edge['derivation_step_id'])||!isset($steps[$edge['derivation_step_id']]))) $this->add($v,'DID_EDGE_DERIVATION_STEP_UNKNOWN',$p.'.derivation_step_id','Referenced derivation step does not exist.');
            if (!array_key_exists('context',$edge)&&!array_key_exists('scope',$edge)&&!array_key_exists('scope_ref',$edge)) $this->add($v,'DID_EDGE_CONTEXT_OR_SCOPE_MISSING',$p,'Edge requires context or scope.');
            if (!is_string($edge['schema_version']??null)||trim($edge['schema_version'])==='') $this->add($v,'DID_EDGE_SCHEMA_VERSION_INVALID',$p.'.schema_version','Edge schema version is required.');
            $this->unknownFields($edge,self::EDGE_FIELDS,$p,$v,$u);
        }
    }

    private function detectDerivationCycles(array $steps,array $nodes,array &$v): void
    {
        $producer=[];
        foreach ($steps as $id=>$step) if (is_string($step['output_node_id']??null)) $producer[$step['output_node_id']]=$id;
        $adj=[];
        foreach ($steps as $id=>$step) {
            foreach (($step['premise_node_ids']??[]) as $premise) if (isset($producer[$premise])) $adj[$id][]=$producer[$premise];
        }
        $state=[];$visit=function(string $id) use (&$visit,&$state,$adj,&$v): void {
            if (($state[$id]??0)===1) { $this->add($v,'DID_DERIVATION_CYCLE','$.derivation_steps','Derivation dependency graph contains a cycle.'); return; }
            if (($state[$id]??0)===2) return;
            $state[$id]=1;
            foreach ($adj[$id]??[] as $next) $visit($next);
            $state[$id]=2;
        };
        foreach (array_keys($steps) as $id) $visit($id);
    }

    private function validateLifecycle(mixed $state,array $incomplete,array &$v): void
    {
        if ($state==='INCOMPLETE_CANDIDATE_STORED'&&$incomplete===[]) $this->add($v,'DID_INCOMPLETE_STATUS_WITHOUT_OBLIGATIONS','$.lifecycle_status','Incomplete state requires explicit missing obligations.');
        if ($incomplete!==[]&&$state!=='INCOMPLETE_CANDIDATE_STORED') $this->add($v,'DID_INCOMPLETE_STATUS_NOT_DECLARED','$.lifecycle_status','Missing obligations require INCOMPLETE_CANDIDATE_STORED.');
        if ($state==='REJECTED_BEFORE_PERSISTENCE') $this->add($v,'DID_LIFECYCLE_REJECTED_BEFORE_PERSISTENCE','$.lifecycle_status','Rejected dossier cannot be admitted for persistence.');
        if (in_array($state,['GRAPH_VALIDATED_STRUCTURALLY','CANDIDATE_STORED'],true)&&$incomplete!==[]) $this->add($v,'DID_COMPLETE_CANDIDATE_HAS_MISSING_OBLIGATIONS','$.lifecycle_status','Complete lifecycle state cannot omit derivation obligations.');
    }

    private function objectRef(mixed $ref,string $path,array &$v,array &$u): ?array
    {
        if (!is_array($ref)||array_is_list($ref)) { $this->add($v,'DID_OBJECT_REF_NOT_OBJECT',$path,'ObjectRef must be an object.'); return null; }
        $this->required($ref,['owner_id','object_type','stable_id','revision_id'],$path,$v);
        foreach (['owner_id','object_type','stable_id'] as $f) if (!is_string($ref[$f]??null)||trim($ref[$f])==='') $this->add($v,'DID_OBJECT_REF_FIELD_INVALID',$path.'.'.$f,'ObjectRef field must be non-empty text.');
        if (!is_int($ref['revision_id']??null)||$ref['revision_id']<1) $this->add($v,'DID_OBJECT_REF_REVISION_NOT_EXACT',$path.'.revision_id','Positive exact revision is required; floating references are prohibited.');
        $this->unknownFields($ref,['owner_id','object_type','stable_id','revision_id'],$path,$v,$u);
        return $ref;
    }

    private function refKey(array $ref): string { return hash('sha256',$this->canonicalJson($ref)); }
    private function canonicalJson(mixed $value): string
    {
        return json_encode($this->sortRecursively($value),JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_PRESERVE_ZERO_FRACTION|JSON_THROW_ON_ERROR,96);
    }
    private function sortRecursively(mixed $value): mixed
    {
        if (!is_array($value)) return $value;
        if (!array_is_list($value)) ksort($value,SORT_STRING);
        foreach ($value as $key=>$child) $value[$key]=$this->sortRecursively($child);
        return $value;
    }
    private function required(array $value,array $fields,string $path,array &$v): void
    {
        foreach ($fields as $field) if (!array_key_exists($field,$value)) $this->add($v,'DID_REQUIRED_FIELD_MISSING',$path.'.'.$field,'Required field is absent.');
    }
    private function unknownFields(array $value,array $allowed,string $path,array &$v,array &$u): void
    {
        foreach ($value as $key=>$_) if (!is_string($key)||!in_array($key,$allowed,true)) {
            $item=['code'=>'DID_UNKNOWN_FIELD','path'=>$path.'.'.(string)$key,'message'=>'Unknown field is rejected; extend the versioned schema explicitly.'];
            $v[]=$item;$u[]=$item;
        }
    }
    private function add(array &$items,string $code,string $path,string $message): void { $items[]=['code'=>$code,'path'=>$path,'message'=>$message]; }
    private function sortIssues(array &$items): void { usort($items,static fn(array $a,array $b): int=>[$a['path'],$a['code'],$a['message']]<=>[$b['path'],$b['code'],$b['message']]); }
    private function makeReport(array $v,array $u,array $incomplete,array $metrics,array $limits,?string $hash,mixed $lifecycle): array
    {
        $valid=$v===[];$complete=$incomplete===[];
        return [
            'report_schema_version'=>self::REPORT_SCHEMA_VERSION,'validator_id'=>self::VALIDATOR_ID,
            'status'=>!$valid?'REJECTED':($complete?'STRUCTURALLY_VALID':'STRUCTURALLY_INCOMPLETE'),
            'valid'=>$valid,
            'persistable'=>$valid&&!in_array($lifecycle,['REJECTED_BEFORE_PERSISTENCE','SUPERSEDED_BY_NEW_DOSSIER_REVISION'],true),
            'structurally_complete'=>$complete,
            'scientific_validation'=>'NOT_PERFORMED','canonical_promotion'=>'NOT_PROMOTED','execution_authorization'=>'NOT_AUTHORIZED',
            'canonical_sha256'=>$hash,'metrics'=>$metrics,'limits'=>$limits,
            'violations'=>$v,'unknown_fields'=>$u,'incomplete_obligations'=>$incomplete,
        ];
    }
}
,$violations,$unknowns);
        $this->resourceBudget($dossier,$effective,$metrics,$violations);
        $this->envelopeScalars($dossier,$violations);
        foreach ([
            'inputs'=>'max_inputs',
            'nodes'=>'max_nodes',
            'edges'=>'max_edges',
            'derivation_steps'=>'max_derivation_steps',
        ] as $collection=>$limitName) {
            if (isset($dossier[$collection]) && is_array($dossier[$collection]) && array_is_list($dossier[$collection])
                && count($dossier[$collection])>$effective[$limitName]) {
                $this->add($violations,'DID_RESOURCE_COLLECTION_LIMIT_EXCEEDED','$.'.$collection,'Collection exceeds configured item budget.');
            }
        }

        foreach (['inputs','nodes','edges','derivation_steps','assumptions','alternatives','residuals','predictions','falsifiers','owner_reviews','limitations'] as $field) {
            if (!array_key_exists($field,$dossier)) continue;
            if (!is_array($dossier[$field]) || !array_is_list($dossier[$field])) $this->add($violations,'DID_COLLECTION_MUST_BE_LIST','$.'.$field,'Collection must be a list.');
            else $metrics[$field]=count($dossier[$field]);
        }
        foreach (['knowledge_snapshot','scope','uncertainty'] as $field) {
            if (isset($dossier[$field]) && (!is_array($dossier[$field]) || array_is_list($dossier[$field]))) $this->add($violations,'DID_FIELD_MUST_BE_OBJECT','$.'.$field,'Field must be an object-shaped associative array.');
        }

        $inputs = isset($dossier['inputs']) && is_array($dossier['inputs']) && array_is_list($dossier['inputs'])
            ? $this->inputs($dossier['inputs'],$violations,$unknowns) : [];
        $nodes = isset($dossier['nodes']) && is_array($dossier['nodes']) && array_is_list($dossier['nodes'])
            ? $this->nodes($dossier['nodes'],$inputs,$violations,$unknowns) : [];
        $assumptions = $this->assumptions($dossier['assumptions']??[],$violations,$unknowns);
        $steps = isset($dossier['derivation_steps']) && is_array($dossier['derivation_steps']) && array_is_list($dossier['derivation_steps'])
            ? $this->steps($dossier['derivation_steps'],$nodes,$assumptions,$violations,$unknowns,$incomplete) : [];
        if (isset($dossier['edges']) && is_array($dossier['edges']) && array_is_list($dossier['edges'])) {
            $this->edges($dossier['edges'],$nodes,$steps,$violations,$unknowns);
        }
        $this->detectDerivationCycles($steps,$nodes,$violations);
        $this->validateLifecycle($dossier['lifecycle_status']??null,$incomplete,$violations);

        $hash=null;
        if ($violations===[]) {
            try {
                $json=$this->canonicalJson($dossier);
                $metrics['payload_bytes']=strlen($json);
                if ($metrics['payload_bytes']>$effective['max_payload_bytes']) $this->add($violations,'DID_RESOURCE_PAYLOAD_LIMIT_EXCEEDED','$','Canonical JSON payload exceeds configured byte budget.');
                else $hash=hash('sha256',$json);
            } catch (JsonException) {
                $this->add($violations,'DID_CANONICAL_SERIALIZATION_FAILED','$','Canonical JSON failed; invalid UTF-8, recursive value or unsupported value may be present.');
            }
        }
        $this->sortIssues($violations); $this->sortIssues($unknowns); $this->sortIssues($incomplete);
        return $this->makeReport($violations,$unknowns,$incomplete,$metrics,$effective,$hash,$dossier['lifecycle_status']??null);
    }

    private function envelopeScalars(array $d,array &$v): void
    {
        if (isset($d['dossier_schema_version']) && $d['dossier_schema_version']!=='1.0.0') $this->add($v,'DID_SCHEMA_VERSION_UNSUPPORTED','$.dossier_schema_version','Only schema version 1.0.0 is supported.');
        foreach (['dossier_id','question','target_claim','content_hash_algorithm'] as $f) if (isset($d[$f]) && (!is_string($d[$f]) || trim($d[$f])==='')) $this->add($v,'DID_TEXT_FIELD_INVALID','$.'.$f,'Field must be non-empty text.');
        if (isset($d['dossier_revision']) && (!is_int($d['dossier_revision']) || $d['dossier_revision']<1)) $this->add($v,'DID_REVISION_INVALID','$.dossier_revision','Revision must be a positive integer.');
        if (isset($d['content_hash_algorithm']) && $d['content_hash_algorithm']!=='sha256') $this->add($v,'DID_HASH_ALGORITHM_UNSUPPORTED','$.content_hash_algorithm','Only sha256 is supported.');
        if (isset($d['knowledge_snapshot']) && is_array($d['knowledge_snapshot']) && $d['knowledge_snapshot']===[]) $this->add($v,'DID_KNOWLEDGE_SNAPSHOT_EMPTY','$.knowledge_snapshot','Pinned knowledge snapshot descriptor is required.');
        if (isset($d['lifecycle_status']) && !in_array($d['lifecycle_status'],self::LIFECYCLE,true)) $this->add($v,'DID_LIFECYCLE_STATUS_FORBIDDEN','$.lifecycle_status','Lifecycle status is outside the candidate-only vocabulary.');
        foreach (['scope','uncertainty'] as $f) if (isset($d[$f]) && is_array($d[$f]) && $d[$f]===[]) $this->add($v,'DID_FIELD_EMPTY','$.'.$f,'Declare structure or an explicit UNKNOWN state.');
    }

    private function resourceBudget(array $root,array $limits,array &$metrics,array &$v): void
    {
        $stack=[[$root,1,'$']]; $count=0; $depthMax=0; $estimate=2;
        while ($stack!==[]) {
            [$value,$depth,$path]=array_pop($stack); $count++; $depthMax=max($depthMax,$depth);
            if ($count>$limits['max_total_values']) { $this->add($v,'DID_RESOURCE_VALUE_BUDGET_EXCEEDED','$','Value traversal exceeds configured budget.'); break; }
            if ($depth>$limits['max_nesting_depth']) { $this->add($v,'DID_RESOURCE_NESTING_LIMIT_EXCEEDED',$path,'Payload nesting exceeds configured depth.'); break; }
            if (is_array($value)) {
                foreach ($value as $key=>$child) {
                    $estimate+=(is_string($key)?strlen($key):4)+4;
                    if ($estimate>$limits['max_payload_bytes']) break 2;
                    $stack[]=[$child,$depth+1,$path.(is_int($key)?'['.$key.']':'.'.$key)];
                }
            } elseif (is_string($value)) $estimate+=strlen($value)+2;
            elseif (is_int($value)||is_float($value)||is_bool($value)||$value===null) $estimate+=24;
            else $this->add($v,'DID_VALUE_TYPE_UNSUPPORTED',$path,'Value cannot be represented in the JSON envelope.');
            if ($estimate>$limits['max_payload_bytes']) break;
        }
        $metrics['total_values']=$count; $metrics['nesting_depth']=$depthMax;
        if ($estimate>$limits['max_payload_bytes']) {
            $metrics['payload_bytes']=null;
            $this->add($v,'DID_RESOURCE_PAYLOAD_LIMIT_EXCEEDED','$','Estimated payload exceeds configured byte budget.');
        }
    }

    private function inputs(array $items,array &$v,array &$u): array
    {
        $index=[];$ids=[];
        foreach ($items as $i=>$item) {
            $p='$.inputs['.$i.']';
            if (!is_array($item)||array_is_list($item)) { $this->add($v,'DID_INPUT_NOT_OBJECT',$p,'Input must be an object.'); continue; }
            $this->required($item,['object_ref','content_hash','epistemic_type','role'],$p,$v);
            if (isset($item['input_id'])) {
                $id=$item['input_id'];
                if (!is_string($id)||trim($id)===''||isset($ids[$id])) $this->add($v,'DID_INPUT_ID_INVALID_OR_DUPLICATE',$p.'.input_id','Input ID must be unique non-empty text.');
                else $ids[$id]=true;
            }
            $ref=$this->objectRef($item['object_ref']??null,$p.'.object_ref',$v,$u);
            $hash=$item['content_hash']??null;
            if (!is_string($hash)||preg_match('/^[a-f0-9]{64}$/i',$hash)!==1) $this->add($v,'DID_INPUT_CONTENT_HASH_INVALID',$p.'.content_hash','Input hash must be SHA-256.');
            if (!in_array($item['epistemic_type']??null,self::EPISTEMIC,true)) $this->add($v,'DID_EPISTEMIC_TYPE_INVALID',$p.'.epistemic_type','Unknown epistemic type.');
            if (!is_string($item['role']??null)||trim($item['role'])==='') $this->add($v,'DID_INPUT_ROLE_INVALID',$p.'.role','Input role is required.');
            if ($ref!==null) {
                $key=$this->refKey($ref);
                if (isset($index[$key])) $this->add($v,'DID_DUPLICATE_INPUT_OBJECT_REF',$p.'.object_ref','Exact ObjectRef is duplicated.');
                else $index[$key]=['object_ref'=>$ref,'content_hash'=>is_string($hash)?strtolower($hash):null,'epistemic_type'=>$item['epistemic_type']??null,'role'=>$item['role']??null];
            }
            $this->unknownFields($item,['input_id','object_ref','content_hash','epistemic_type','role','owner_result_ref','source_refs','metadata'],$p,$v,$u);
        }
        return $index;
    }

    private function nodes(array $items,array $inputs,array &$v,array &$u): array
    {
        $index=[];
        foreach ($items as $i=>$node) {
            $p='$.nodes['.$i.']';
            if (!is_array($node)||array_is_list($node)) { $this->add($v,'DID_NODE_NOT_OBJECT',$p,'Node must be an object.'); continue; }
            $this->required($node,['node_id','node_type','epistemic_type','schema_version'],$p,$v);
            $id=$node['node_id']??null;
            if (!is_string($id)||trim($id)===''||isset($index[$id])) { $this->add($v,'DID_NODE_ID_INVALID_OR_DUPLICATE',$p.'.node_id','Node ID must be unique non-empty text.'); continue; }
            if (!is_string($node['node_type']??null)||trim($node['node_type'])==='') $this->add($v,'DID_NODE_TYPE_INVALID',$p.'.node_type','Node type is required.');
            if (!in_array($node['epistemic_type']??null,self::EPISTEMIC,true)) $this->add($v,'DID_NODE_EPISTEMIC_TYPE_INVALID',$p.'.epistemic_type','Unknown node epistemic type.');
            if (!is_string($node['schema_version']??null)||trim($node['schema_version'])==='') $this->add($v,'DID_NODE_SCHEMA_VERSION_INVALID',$p.'.schema_version','Node schema version is required.');
            $hasRef=array_key_exists('object_ref',$node); $local=($node['candidate_local']??false)===true;
            if ($hasRef===$local) $this->add($v,'DID_NODE_ORIGIN_AMBIGUOUS',$p,'Node must have exact object_ref OR candidate_local=true.');
            if ($hasRef) {
                $ref=$this->objectRef($node['object_ref'],$p.'.object_ref',$v,$u);
                if ($ref!==null) {
                    $key=$this->refKey($ref);
                    if (!isset($inputs[$key])) $this->add($v,'DID_NODE_INPUT_NOT_DECLARED',$p.'.object_ref','Persisted node must match a pinned dossier input.');
                    else {
                        if (!is_string($node['content_hash']??null)||!hash_equals((string)$inputs[$key]['content_hash'],strtolower($node['content_hash']))) $this->add($v,'DID_NODE_INPUT_HASH_MISMATCH',$p.'.content_hash','Node must preserve exact input hash.');
                        if (($node['epistemic_type']??null)!==$inputs[$key]['epistemic_type']) $this->add($v,'DID_NODE_EPISTEMIC_TYPE_CHANGED',$p.'.epistemic_type','Input node cannot upgrade its epistemic type.');
                    }
                }
            } elseif ($local && ($node['epistemic_type']??null)==='VALIDATED_RESULT') $this->add($v,'DID_CANDIDATE_NODE_CANNOT_CLAIM_VALIDATED_RESULT',$p.'.epistemic_type','Task-local candidate cannot self-assert validation.');
            if (!array_key_exists('scope_ref',$node)&&!array_key_exists('scope',$node)&&($node['scope_status']??null)!=='UNKNOWN') $this->add($v,'DID_NODE_SCOPE_UNDECLARED',$p,'Node requires scope or explicit UNKNOWN.');
            $index[$id]=$node;
            $this->unknownFields($node,self::NODE_FIELDS,$p,$v,$u);
        }
        foreach ($inputs as $key=>$input) {
            $found=false;
            foreach ($index as $node) if (isset($node['object_ref']) && $this->refKey($node['object_ref'])===$key) { $found=true; break; }
            if (!$found) $this->add($v,'DID_INPUT_WITHOUT_GRAPH_NODE','$.inputs','Every pinned input must be represented by at least one graph node.');
        }
        return $index;
    }

    private function assumptions(mixed $items,array &$v,array &$u): array
    {
        if (!is_array($items)||!array_is_list($items)) return [];
        $ids=[];
        foreach ($items as $i=>$item) {
            $p='$.assumptions['.$i.']';
            if (!is_array($item)||array_is_list($item)) { $this->add($v,'DID_ASSUMPTION_NOT_OBJECT',$p,'Assumption must be an object.'); continue; }
            $id=$item['assumption_id']??null;
            if (!is_string($id)||trim($id)===''||isset($ids[$id])) $this->add($v,'DID_ASSUMPTION_ID_INVALID_OR_DUPLICATE',$p.'.assumption_id','Assumption ID must be unique non-empty text.');
            else $ids[$id]=true;
            if (!is_string($item['statement']??null)||trim($item['statement'])==='') $this->add($v,'DID_ASSUMPTION_STATEMENT_MISSING',$p.'.statement','Assumption statement is required.');
            if (($item['epistemic_type']??'ASSUMPTION')!=='ASSUMPTION') $this->add($v,'DID_ASSUMPTION_EPISTEMIC_TYPE_INVALID',$p.'.epistemic_type','Assumption record must retain ASSUMPTION epistemic type.');
            $this->unknownFields($item,['assumption_id','statement','epistemic_type','scope','evidence_refs','owner_id','metadata'],$p,$v,$u);
        }
        return $ids;
    }

    private function steps(array $items,array $nodes,array $assumptions,array &$v,array &$u,array &$incomplete): array
    {
        $index=[];
        foreach ($items as $i=>$step) {
            $p='$.derivation_steps['.$i.']';
            if (!is_array($step)||array_is_list($step)) { $this->add($v,'DID_STEP_NOT_OBJECT',$p,'Derivation step must be an object.'); continue; }
            $id=$step['step_id']??null;
            if (!is_string($id)||trim($id)===''||isset($index[$id])) { $this->add($v,'DID_STEP_ID_INVALID_OR_DUPLICATE',$p.'.step_id','Step ID must be unique non-empty text.'); continue; }
            $index[$id]=$step;
            $this->required($step,['step_id','inference_kind','premise_node_ids','output_node_id'],$p,$v);
            $kind=$step['inference_kind']??null;
            if (!in_array($kind,self::INFERENCE,true)) $this->add($v,'DID_INFERENCE_KIND_INVALID',$p.'.inference_kind','Unknown inference kind.');
            $premises=$step['premise_node_ids']??null;
            if (!is_array($premises)||!array_is_list($premises)||$premises===[]) $this->add($v,'DID_STEP_PREMISES_INVALID',$p.'.premise_node_ids','Ordered non-empty premise list is required.');
            else foreach ($premises as $premise) if (!is_string($premise)||!isset($nodes[$premise])) $this->add($v,'DID_STEP_PREMISE_NODE_UNKNOWN',$p.'.premise_node_ids','Premise node does not exist.');
            $output=$step['output_node_id']??null;
            if (!is_string($output)||!isset($nodes[$output])) $this->add($v,'DID_STEP_OUTPUT_NODE_UNKNOWN',$p.'.output_node_id','Output node does not exist.');
            foreach (['procedure_ref','procedure_version','transformation','preconditions','scope','required_validation_owner','validation_state','uncertainty_propagation','expected_invariants','known_failure_modes','required_test'] as $field) {
                if (!array_key_exists($field,$step)||$step[$field]===null||$step[$field]===''||$step[$field]===[]) $incomplete[]=['code'=>'DID_STEP_OBLIGATION_MISSING','path'=>$p.'.'.$field,'message'=>'Derivation obligation is absent; this step cannot be reported as verified.'];
            }
            if (!is_array($step['assumptions']??null)||!array_is_list($step['assumptions'])) $this->add($v,'DID_STEP_ASSUMPTIONS_INVALID',$p.'.assumptions','Assumption references must be a list, including an empty list.');
            else foreach ($step['assumptions'] as $assumption) if (!is_string($assumption)||!isset($assumptions[$assumption])) $this->add($v,'DID_STEP_ASSUMPTION_UNKNOWN',$p.'.assumptions','Assumption reference does not resolve.');
            if (isset(self::SPECIALIST[$kind])&&($step['required_validation_owner']??null)!==self::SPECIALIST[$kind]) $this->add($v,'DID_SPECIALIST_VALIDATION_OWNER_MISMATCH',$p.'.required_validation_owner','Inference kind must route to canonical specialist owner.');
            if (($step['validation_state']??null)==='VALIDATED_BY_OWNER'&&(!is_array($step['validation_ref']??null)||$step['validation_ref']===[])) $this->add($v,'DID_VALIDATION_REFERENCE_MISSING',$p.'.validation_ref','Owner-validated state requires a validation reference.');
            if (is_string($output)&&isset($nodes[$output])) {
                $type=$nodes[$output]['epistemic_type']??null;
                if ($type==='FORMAL_RESULT'&&($kind!=='DEDUCTIVE'||($step['required_validation_owner']??null)!=='AL-272-42'||($step['validation_state']??null)!=='VALIDATED_BY_OWNER'||!is_array($step['validation_ref']??null))) $this->add($v,'DID_FORMAL_RESULT_NOT_OWNER_VALIDATED',$p.'.output_node_id','Formal result requires deductive inference and exact AL-272-42 validation.');
                if (in_array($type,['VALIDATED_RESULT','CAUSAL_RESULT','SYNTHESIS_RESULT','REPLICATION_RESULT','ANALYTICAL_RESULT'],true)&&(($step['validation_state']??null)!=='VALIDATED_BY_OWNER'||!is_array($step['validation_ref']??null))) $this->add($v,'DID_VALIDATED_EPISTEMIC_UPGRADE_UNSUPPORTED',$p.'.output_node_id','Validated/specialist result requires explicit owner validation reference.');
                if ($type==='FORMAL_RESULT'&&$kind!=='DEDUCTIVE') $this->add($v,'DID_NON_DEDUCTIVE_FORMAL_RESULT',$p.'.output_node_id','Non-deductive inference cannot produce a formal proof result.');
            }
            $this->unknownFields($step,self::STEP_FIELDS,$p,$v,$u);
        }
        return $index;
    }

    private function edges(array $items,array $nodes,array $steps,array &$v,array &$u): void
    {
        $ids=[];
        foreach ($items as $i=>$edge) {
            $p='$.edges['.$i.']';
            if (!is_array($edge)||array_is_list($edge)) { $this->add($v,'DID_EDGE_NOT_OBJECT',$p,'Edge must be an object.'); continue; }
            $this->required($edge,['edge_id','from_node_id','to_node_id','edge_type','epistemic_type','supporting_refs','schema_version'],$p,$v);
            $id=$edge['edge_id']??null;
            if (!is_string($id)||trim($id)===''||isset($ids[$id])) $this->add($v,'DID_EDGE_ID_INVALID_OR_DUPLICATE',$p.'.edge_id','Edge ID must be unique non-empty text.');
            else $ids[$id]=true;
            foreach (['from_node_id','to_node_id'] as $end) if (!is_string($edge[$end]??null)||!isset($nodes[$edge[$end]])) $this->add($v,'DID_EDGE_ENDPOINT_UNKNOWN',$p.'.'.$end,'Edge endpoint must resolve inside dossier.');
            if (!in_array($edge['edge_type']??null,self::EDGE_TYPES,true)) $this->add($v,'DID_EDGE_TYPE_INVALID',$p.'.edge_type','Unknown edge type.');
            if (!in_array($edge['epistemic_type']??null,self::EPISTEMIC,true)) $this->add($v,'DID_EDGE_EPISTEMIC_TYPE_INVALID',$p.'.epistemic_type','Unknown edge epistemic type.');
            if (!is_array($edge['supporting_refs']??null)||!array_is_list($edge['supporting_refs'])) $this->add($v,'DID_EDGE_SUPPORTING_REFS_INVALID',$p.'.supporting_refs','Supporting refs must be a list.');
            if (isset($edge['derivation_step_id'])&&(!is_string($edge['derivation_step_id'])||!isset($steps[$edge['derivation_step_id']]))) $this->add($v,'DID_EDGE_DERIVATION_STEP_UNKNOWN',$p.'.derivation_step_id','Referenced derivation step does not exist.');
            if (!array_key_exists('context',$edge)&&!array_key_exists('scope',$edge)&&!array_key_exists('scope_ref',$edge)) $this->add($v,'DID_EDGE_CONTEXT_OR_SCOPE_MISSING',$p,'Edge requires context or scope.');
            if (!is_string($edge['schema_version']??null)||trim($edge['schema_version'])==='') $this->add($v,'DID_EDGE_SCHEMA_VERSION_INVALID',$p.'.schema_version','Edge schema version is required.');
            $this->unknownFields($edge,self::EDGE_FIELDS,$p,$v,$u);
        }
    }

    private function detectDerivationCycles(array $steps,array $nodes,array &$v): void
    {
        $producer=[];
        foreach ($steps as $id=>$step) if (is_string($step['output_node_id']??null)) $producer[$step['output_node_id']]=$id;
        $adj=[];
        foreach ($steps as $id=>$step) {
            foreach (($step['premise_node_ids']??[]) as $premise) if (isset($producer[$premise])) $adj[$id][]=$producer[$premise];
        }
        $state=[];$visit=function(string $id) use (&$visit,&$state,$adj,&$v): void {
            if (($state[$id]??0)===1) { $this->add($v,'DID_DERIVATION_CYCLE','$.derivation_steps','Derivation dependency graph contains a cycle.'); return; }
            if (($state[$id]??0)===2) return;
            $state[$id]=1;
            foreach ($adj[$id]??[] as $next) $visit($next);
            $state[$id]=2;
        };
        foreach (array_keys($steps) as $id) $visit($id);
    }

    private function validateLifecycle(mixed $state,array $incomplete,array &$v): void
    {
        if ($state==='INCOMPLETE_CANDIDATE_STORED'&&$incomplete===[]) $this->add($v,'DID_INCOMPLETE_STATUS_WITHOUT_OBLIGATIONS','$.lifecycle_status','Incomplete state requires explicit missing obligations.');
        if ($incomplete!==[]&&$state!=='INCOMPLETE_CANDIDATE_STORED') $this->add($v,'DID_INCOMPLETE_STATUS_NOT_DECLARED','$.lifecycle_status','Missing obligations require INCOMPLETE_CANDIDATE_STORED.');
        if ($state==='REJECTED_BEFORE_PERSISTENCE') $this->add($v,'DID_LIFECYCLE_REJECTED_BEFORE_PERSISTENCE','$.lifecycle_status','Rejected dossier cannot be admitted for persistence.');
        if (in_array($state,['GRAPH_VALIDATED_STRUCTURALLY','CANDIDATE_STORED'],true)&&$incomplete!==[]) $this->add($v,'DID_COMPLETE_CANDIDATE_HAS_MISSING_OBLIGATIONS','$.lifecycle_status','Complete lifecycle state cannot omit derivation obligations.');
    }

    private function objectRef(mixed $ref,string $path,array &$v,array &$u): ?array
    {
        if (!is_array($ref)||array_is_list($ref)) { $this->add($v,'DID_OBJECT_REF_NOT_OBJECT',$path,'ObjectRef must be an object.'); return null; }
        $this->required($ref,['owner_id','object_type','stable_id','revision_id'],$path,$v);
        foreach (['owner_id','object_type','stable_id'] as $f) if (!is_string($ref[$f]??null)||trim($ref[$f])==='') $this->add($v,'DID_OBJECT_REF_FIELD_INVALID',$path.'.'.$f,'ObjectRef field must be non-empty text.');
        if (!is_int($ref['revision_id']??null)||$ref['revision_id']<1) $this->add($v,'DID_OBJECT_REF_REVISION_NOT_EXACT',$path.'.revision_id','Positive exact revision is required; floating references are prohibited.');
        $this->unknownFields($ref,['owner_id','object_type','stable_id','revision_id'],$path,$v,$u);
        return $ref;
    }

    private function refKey(array $ref): string { return hash('sha256',$this->canonicalJson($ref)); }
    private function canonicalJson(mixed $value): string
    {
        return json_encode($this->sortRecursively($value),JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_PRESERVE_ZERO_FRACTION|JSON_THROW_ON_ERROR,96);
    }
    private function sortRecursively(mixed $value): mixed
    {
        if (!is_array($value)) return $value;
        if (!array_is_list($value)) ksort($value,SORT_STRING);
        foreach ($value as $key=>$child) $value[$key]=$this->sortRecursively($child);
        return $value;
    }
    private function required(array $value,array $fields,string $path,array &$v): void
    {
        foreach ($fields as $field) if (!array_key_exists($field,$value)) $this->add($v,'DID_REQUIRED_FIELD_MISSING',$path.'.'.$field,'Required field is absent.');
    }
    private function unknownFields(array $value,array $allowed,string $path,array &$v,array &$u): void
    {
        foreach ($value as $key=>$_) if (!is_string($key)||!in_array($key,$allowed,true)) {
            $item=['code'=>'DID_UNKNOWN_FIELD','path'=>$path.'.'.(string)$key,'message'=>'Unknown field is rejected; extend the versioned schema explicitly.'];
            $v[]=$item;$u[]=$item;
        }
    }
    private function add(array &$items,string $code,string $path,string $message): void { $items[]=['code'=>$code,'path'=>$path,'message'=>$message]; }
    private function sortIssues(array &$items): void { usort($items,static fn(array $a,array $b): int=>[$a['path'],$a['code'],$a['message']]<=>[$b['path'],$b['code'],$b['message']]); }
    private function makeReport(array $v,array $u,array $incomplete,array $metrics,array $limits,?string $hash,mixed $lifecycle): array
    {
        $valid=$v===[];$complete=$incomplete===[];
        return [
            'report_schema_version'=>self::REPORT_SCHEMA_VERSION,'validator_id'=>self::VALIDATOR_ID,
            'status'=>!$valid?'REJECTED':($complete?'STRUCTURALLY_VALID':'STRUCTURALLY_INCOMPLETE'),
            'valid'=>$valid,
            'persistable'=>$valid&&!in_array($lifecycle,['REJECTED_BEFORE_PERSISTENCE','SUPERSEDED_BY_NEW_DOSSIER_REVISION'],true),
            'structurally_complete'=>$complete,
            'scientific_validation'=>'NOT_PERFORMED','canonical_promotion'=>'NOT_PROMOTED','execution_authorization'=>'NOT_AUTHORIZED',
            'canonical_sha256'=>$hash,'metrics'=>$metrics,'limits'=>$limits,
            'violations'=>$v,'unknown_fields'=>$u,'incomplete_obligations'=>$incomplete,
        ];
    }
}
