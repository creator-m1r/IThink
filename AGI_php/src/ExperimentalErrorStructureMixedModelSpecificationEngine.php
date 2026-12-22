<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.34 — derives an auditable symbolic mixed-model specification candidate.
 * It never fits a model or infers fixed/random status from hierarchy alone.
 */
final class ExperimentalErrorStructureMixedModelSpecificationEngine
{
    public const VERSION = 'AL-186.34-PHP-0.1.0';

    public function specify(
        array $design,
        array $response,
        array $factorRoles,
        array $randomTerms = [],
        array $assumptions = [],
        array $interactions = []
    ): array {
        try {
            $this->canonicalJson([$design, $response, $factorRoles, $randomTerms, $assumptions, $interactions]);
        } catch (\Throwable) {
            return $this->report('INVALID_INPUT', [['code'=>'INPUT_NOT_JSON_SERIALIZABLE','path'=>'input']], null);
        }

        $issues = [];
        $result = $design['result'] ?? null;
        if (!is_array($result) || ($design['status'] ?? null) !== 'GENERATED') {
            $issues[] = $this->issue('GENERATED_DESIGN_REQUIRED', 'design');
            return $this->report('INVALID_INPUT', $issues, null);
        }
        $levels = $result['unit_levels'] ?? null;
        $units = $result['all_units'] ?? null;
        $runs = $result['terminal_runs'] ?? null;
        if (!is_array($levels) || !array_is_list($levels) || $levels === []) $issues[] = $this->issue('DESIGN_UNIT_LEVELS_REQUIRED','design.result.unit_levels');
        if (!is_array($units) || !array_is_list($units)) $issues[] = $this->issue('DESIGN_UNITS_REQUIRED','design.result.all_units');
        if (!is_array($runs) || !array_is_list($runs) || $runs === []) $issues[] = $this->issue('TERMINAL_RUNS_REQUIRED','design.result.terminal_runs');
        if ($issues !== []) return $this->report('INVALID_INPUT',$issues,null);

        $levelIds = [];
        $factorIds = [];
        $parentLevelById = [];
        foreach ($levels as $i => $level) {
            if (!is_array($level) || !is_string($level['unit_level_id'] ?? null) || trim($level['unit_level_id']) === '') {
                $issues[] = $this->issue('UNIT_LEVEL_RECORD_INVALID','design.result.unit_levels.'.$i);
                continue;
            }
            $id = $level['unit_level_id'];
            if (isset($levelIds[$id])) $issues[] = $this->issue('UNIT_LEVEL_DUPLICATE','design.result.unit_levels.'.$i);
            $levelIds[$id] = $i;
            $parentLevelById[$id] = $level['parent_unit_level_id'] ?? null;
            $stageFactorIds = $level['factor_ids'] ?? [];
            if (!is_array($stageFactorIds) || !array_is_list($stageFactorIds)) $issues[] = $this->issue('DESIGN_FACTOR_IDS_INVALID','design.result.unit_levels.'.$i.'.factor_ids');
            else foreach ($stageFactorIds as $factorId) {
                if (!is_string($factorId) || $factorId === '') $issues[] = $this->issue('DESIGN_FACTOR_ID_INVALID','design.result.unit_levels.'.$i.'.factor_ids');
                else $factorIds[$factorId] = true;
            }
        }
        $knownUnitIds = $this->unitIds($units);
        $unitById = [];
        foreach ($units as $candidateUnit) if (is_array($candidateUnit) && is_string($candidateUnit['unit_id'] ?? null)) $unitById[$candidateUnit['unit_id']] = $candidateUnit;
        if (count($knownUnitIds) !== count($units)) $issues[] = $this->issue('EXPERIMENTAL_UNIT_ID_DUPLICATE','design.result.all_units');
        foreach ($units as $i => $unit) {
            if (!is_array($unit) || !is_string($unit['unit_id'] ?? null) || !isset($levelIds[$unit['unit_level_id'] ?? ''])) {
                $issues[] = $this->issue('EXPERIMENTAL_UNIT_INVALID','design.result.all_units.'.$i);
                continue;
            }
            $parent = $unit['parent_unit_id'] ?? null;
            if ($parent !== null && !isset($knownUnitIds[$parent])) $issues[] = $this->issue('UNIT_PARENT_UNKNOWN','design.result.all_units.'.$i.'.parent_unit_id');
            if ($parent === ($unit['unit_id'] ?? null)) $issues[] = $this->issue('UNIT_SELF_PARENT','design.result.all_units.'.$i.'.parent_unit_id');
            if ($parent !== null && isset($unitById[$parent]) && isset($levelIds[$unitById[$parent]['unit_level_id'] ?? ''], $levelIds[$unit['unit_level_id']]) && $levelIds[$unitById[$parent]['unit_level_id']] >= $levelIds[$unit['unit_level_id']]) $issues[] = $this->issue('UNIT_PARENT_LEVEL_ORDER_INVALID','design.result.all_units.'.$i.'.parent_unit_id');
        }

        if (!is_array($response) || !is_string($response['response_id'] ?? null) || trim($response['response_id']) === '') {
            $issues[] = $this->issue('RESPONSE_ID_REQUIRED','response.response_id');
        }
        $measurementLevel = $response['measurement_unit_level_id'] ?? null;
        if (!is_string($measurementLevel) || !isset($levelIds[$measurementLevel])) $issues[] = $this->issue('MEASUREMENT_UNIT_LEVEL_UNKNOWN','response.measurement_unit_level_id');
        $responseName = $response['response_name'] ?? ($response['response_id'] ?? null);
        if (!is_string($responseName) || trim($responseName) === '') $issues[] = $this->issue('RESPONSE_NAME_INVALID','response.response_name');

        if (!array_is_list($factorRoles)) $issues[] = $this->issue('FACTOR_ROLES_MUST_BE_LIST','factor_roles');
        $roleByFactor = [];
        foreach (is_array($factorRoles) ? $factorRoles : [] as $i => $role) {
            $path = 'factor_roles.'.$i;
            if (!is_array($role) || !is_string($role['factor_id'] ?? null) || !isset($factorIds[$role['factor_id']])) {
                $issues[] = $this->issue('FACTOR_ROLE_UNKNOWN_FACTOR',$path.'.factor_id');
                continue;
            }
            $id = $role['factor_id'];
            if (isset($roleByFactor[$id])) $issues[] = $this->issue('FACTOR_ROLE_DUPLICATE',$path.'.factor_id');
            $status = $role['role'] ?? null;
            if (!in_array($status,['FIXED','RANDOM','UNRESOLVED'],true)) $issues[] = $this->issue('FACTOR_ROLE_INVALID',$path.'.role');
            if (!is_string($role['rationale'] ?? null) || trim($role['rationale']) === '') $issues[] = $this->issue('FACTOR_ROLE_RATIONALE_REQUIRED',$path.'.rationale');
            if (!is_string($role['decision_source'] ?? null) || trim($role['decision_source']) === '') $issues[] = $this->issue('FACTOR_ROLE_DECISION_SOURCE_REQUIRED',$path.'.decision_source');
            if (!is_string($role['inference_scope'] ?? null) || trim($role['inference_scope']) === '') $issues[] = $this->issue('FACTOR_INFERENCE_SCOPE_REQUIRED',$path.'.inference_scope');
            $roleByFactor[$id] = $role;
        }
        foreach (array_keys($factorIds) as $factorId) {
            if (!isset($roleByFactor[$factorId])) $issues[] = $this->issue('FACTOR_ROLE_DECLARATION_MISSING','factor_roles.'.$factorId);
        }

        if (!array_is_list($randomTerms)) $issues[] = $this->issue('RANDOM_TERMS_MUST_BE_LIST','random_terms');
        $randomIds = [];
        foreach (is_array($randomTerms) ? $randomTerms : [] as $i => $term) {
            $path = 'random_terms.'.$i;
            if (!is_array($term) || !is_string($term['effect_id'] ?? null) || trim($term['effect_id']) === '') {
                $issues[] = $this->issue('RANDOM_EFFECT_ID_REQUIRED',$path.'.effect_id');
                continue;
            }
            $id = $term['effect_id'];
            if (isset($randomIds[$id])) $issues[] = $this->issue('RANDOM_EFFECT_ID_DUPLICATE',$path.'.effect_id');
            $randomIds[$id] = true;
            if (!is_string($term['unit_level_id'] ?? null) || !isset($levelIds[$term['unit_level_id']])) $issues[] = $this->issue('RANDOM_EFFECT_UNIT_LEVEL_UNKNOWN',$path.'.unit_level_id');
            if (!in_array($term['structure'] ?? null,['NESTED','CROSSED'],true)) $issues[] = $this->issue('RANDOM_EFFECT_STRUCTURE_INVALID',$path.'.structure');
            if (!is_string($term['distribution_assumption'] ?? null) || trim($term['distribution_assumption']) === '') $issues[] = $this->issue('RANDOM_EFFECT_DISTRIBUTION_REQUIRED',$path.'.distribution_assumption');
            if (!is_string($term['rationale'] ?? null) || trim($term['rationale']) === '') $issues[] = $this->issue('RANDOM_EFFECT_RATIONALE_REQUIRED',$path.'.rationale');
            if (!is_string($term['declared_by'] ?? null) || trim($term['declared_by']) === '') $issues[] = $this->issue('RANDOM_EFFECT_DECLARANT_REQUIRED',$path.'.declared_by');
        }

        if (!array_is_list($interactions)) $issues[] = $this->issue('INTERACTIONS_MUST_BE_LIST','interactions');
        $interactionIds = [];
        foreach (is_array($interactions) ? $interactions : [] as $i => $interaction) {
            $path='interactions.'.$i;
            if (!is_array($interaction) || !is_string($interaction['interaction_id'] ?? null) || trim($interaction['interaction_id']) === '') {
                $issues[]=$this->issue('INTERACTION_ID_REQUIRED',$path.'.interaction_id'); continue;
            }
            if (isset($interactionIds[$interaction['interaction_id']])) $issues[]=$this->issue('INTERACTION_ID_DUPLICATE',$path.'.interaction_id');
            $interactionIds[$interaction['interaction_id']]=true;
            $members=$interaction['factor_ids']??null;
            if (!is_array($members)||!array_is_list($members)||count($members)<2) $issues[]=$this->issue('INTERACTION_REQUIRES_TWO_OR_MORE_FACTORS',$path.'.factor_ids');
            else foreach($members as $factorId) if(!is_string($factorId)||!isset($factorIds[$factorId]))$issues[]=$this->issue('INTERACTION_FACTOR_UNKNOWN',$path.'.factor_ids');
            if (!in_array($interaction['model_role']??null,['FIXED','RANDOM','UNRESOLVED'],true))$issues[]=$this->issue('INTERACTION_MODEL_ROLE_INVALID',$path.'.model_role');
            if (!is_string($interaction['rationale']??null)||trim($interaction['rationale'])==='')$issues[]=$this->issue('INTERACTION_RATIONALE_REQUIRED',$path.'.rationale');
        }

        $covariance = $assumptions['residual_covariance'] ?? 'UNSPECIFIED';
        if (!in_array($covariance,['UNSPECIFIED','INDEPENDENT','AR1','COMPOUND_SYMMETRY','UNSTRUCTURED','SPATIAL','OTHER_DECLARED'],true)) {
            $issues[]=$this->issue('RESIDUAL_COVARIANCE_INVALID','assumptions.residual_covariance');
        }
        $covarianceRationale = $assumptions['residual_covariance_rationale'] ?? null;
        if ($covariance !== 'UNSPECIFIED' && (!is_string($covarianceRationale)||trim($covarianceRationale)==='')) {
            $issues[]=$this->issue('RESIDUAL_COVARIANCE_RATIONALE_REQUIRED','assumptions.residual_covariance_rationale');
        }
        if ($issues !== []) return $this->report('INVALID_INPUT',$issues,null);

        $fixedFactors=[]; $randomFactors=[]; $unresolvedFactors=[];
        foreach($roleByFactor as $id=>$role) {
            if($role['role']==='FIXED')$fixedFactors[]=$id;
            elseif($role['role']==='RANDOM')$randomFactors[]=$id;
            else $unresolvedFactors[]=$id;
        }
        $candidateStrata=[];
        foreach($levels as $level) {
            $candidateStrata[]=[
                'stratum_id'=>'UNIT_LEVEL:'.$level['unit_level_id'],
                'unit_level_id'=>$level['unit_level_id'],
                'unit_type'=>$level['unit_type']??'UNSPECIFIED',
                'parent_unit_level_id'=>$level['parent_unit_level_id']??null,
                'factor_ids_applied_at_level'=>$level['factor_ids']??[],
                'candidate_randomization_unit'=>true,
                'error_term_status'=>'CANDIDATE_ONLY',
                'statistical_validity_confirmed'=>false
            ];
        }
        $fixedTerms=$fixedFactors;
        $randomInteractionTerms=[];
        $unresolvedInteractions=[];
        foreach($interactions as $interaction) {
            $term='('.implode(':',$interaction['factor_ids']).')';
            if(($interaction['model_role']??null)==='FIXED')$fixedTerms[]=$term;
            elseif(($interaction['model_role']??null)==='RANDOM')$randomInteractionTerms[]=$term;
            else $unresolvedInteractions[]=$interaction['interaction_id'];
        }
        $randomTermStrings=$randomInteractionTerms;
        foreach($randomTerms as $term) {
            $level=$term['unit_level_id'];
            $parent=$parentLevelById[$level]??null;
            if ($term['structure'] === 'CROSSED') $randomTermStrings[]='CROSSED{'.$term['effect_id'].'}';
            else $randomTermStrings[]=$parent===null?$term['effect_id']:$term['effect_id'].'('.$parent.')';
        }
        $formula=$responseName.' ~ '.($fixedTerms===[]?'1':implode(' + ',$fixedTerms));
        if($randomTermStrings!==[])$formula.=' + RANDOM{'.implode(' + ',$randomTermStrings).'}';
        $formula.=' + RESIDUAL{'.$covariance.'}';

        $warnings=[];
        if($unresolvedFactors!==[])$warnings[]=['code'=>'FACTOR_ROLE_UNRESOLVED','factor_ids'=>$unresolvedFactors];
        if($unresolvedInteractions!==[])$warnings[]=['code'=>'INTERACTION_ROLE_UNRESOLVED','interaction_ids'=>$unresolvedInteractions];
        if($randomFactors!==[])$warnings[]=['code'=>'RANDOM_FACTOR_ROLE_REQUIRES_EXPLICIT_EFFECT_TERM','factor_ids'=>$randomFactors];
        if($randomTerms===[])$warnings[]=['code'=>'NO_RANDOM_UNIT_EFFECTS_DECLARED','message'=>'Hierarchy exists, but no random unit effects were explicitly declared.'];
        if($covariance==='UNSPECIFIED')$warnings[]=['code'=>'RESIDUAL_COVARIANCE_UNSPECIFIED'];
        if(count($levels)>1)$warnings[]=['code'=>'MULTIPLE_UNIT_LEVELS_REQUIRE_MODEL_REVIEW'];
        if(count($runs)<2)$warnings[]=['code'=>'FEW_TERMINAL_RUNS_FOR_MODEL_REVIEW'];

        $payload=[
            'design_id'=>$result['design_id']??null,
            'response'=>$response,
            'fixed_factor_ids'=>$fixedFactors,
            'random_factor_ids'=>$randomFactors,
            'unresolved_factor_ids'=>$unresolvedFactors,
            'unresolved_interaction_ids'=>$unresolvedInteractions,
            'explicit_random_unit_effects'=>$randomTerms,
            'declared_interactions'=>$interactions,
            'candidate_error_strata'=>$candidateStrata,
            'residual_covariance'=>$covariance,
            'residual_covariance_rationale'=>$covarianceRationale,
            'symbolic_formula'=>$formula,
            'terminal_run_count'=>count($runs),
            'unit_hierarchy_fingerprint'=>hash('sha256',$this->canonicalJson($units)),
            'design_hierarchy_preserved'=>true,
            'model_is_candidate_not_fit'=>true,
            'fixed_random_roles_inferred_from_nesting'=>false,
            'variance_components_estimated'=>false,
            'degrees_of_freedom_computed'=>false,
            'estimability_checked'=>false,
            'execution_or_analysis_authorized'=>false,
            'human_statistical_review_required'=>true,
            'assumptions'=> $assumptions
        ];
        $payload['specification_fingerprint']=hash('sha256',$this->canonicalJson($payload));
        return $this->report(($unresolvedFactors===[]&&$unresolvedInteractions===[])?'CANDIDATE_READY_FOR_REVIEW':'INCOMPLETE_REQUIRES_ROLE_DECISIONS',$issues,['model_specification'=>$payload,'warnings'=>$warnings]);
    }

    private function unitIds(array $units):array
    {
        $ids=[];foreach($units as $unit)if(is_array($unit)&&is_string($unit['unit_id']??null))$ids[$unit['unit_id']]=true;return $ids;
    }
    private function canonicalJson(mixed $value):string
    {
        return json_encode($this->canonicalize($value),JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_PRESERVE_ZERO_FRACTION|JSON_THROW_ON_ERROR);
    }
    private function canonicalize(mixed $value):mixed
    {
        if(!is_array($value))return $value;
        if(array_is_list($value))return array_map(fn($v)=>$this->canonicalize($v),$value);
        $keys=array_keys($value);usort($keys,fn($a,$b)=>strcmp((string)$a,(string)$b));
        $out=[];foreach($keys as $key)$out[$key]=$this->canonicalize($value[$key]);return $out;
    }
    private function issue(string $code,string $path):array{return ['code'=>$code,'path'=>$path];}
    private function report(string $status,array $issues,?array $result):array
    {
        return ['schema_id'=>'ithink.mixed-model-specification-report','schema_version'=>'1.0.0','engine_version'=>self::VERSION,'status'=>$status,'issue_count'=>count($issues),'issues'=>$issues,'result'=>$result];
    }
}
