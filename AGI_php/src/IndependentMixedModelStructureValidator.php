<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.35 independently audits AL-186.34 model candidates against the
 * source design and the original declarations supplied to the specification engine.
 * It does not fit models or prove statistical identifiability.
 */
final class IndependentMixedModelStructureValidator
{
    public const VERSION = 'AL-186.35-PHP-0.1.0';

    public function validate(array $design, array $modelReport, array $sourceDeclarations = []): array
    {
        try {
            $this->canonicalJson([$design, $modelReport, $sourceDeclarations]);
        } catch (\Throwable) {
            return $this->report('INVALID_INPUT', [['severity'=>'ERROR','code'=>'INPUT_NOT_JSON_SERIALIZABLE','path'=>'input']], null);
        }

        $findings = [];
        $designResult = $design['result'] ?? null;
        $model = $modelReport['result']['model_specification'] ?? null;
        if (($design['status'] ?? null) !== 'GENERATED' || !is_array($designResult)) {
            $this->add($findings,'ERROR','GENERATED_DESIGN_REQUIRED','design');
        }
        if (!is_array($model) || !in_array($modelReport['status'] ?? null,['CANDIDATE_READY_FOR_REVIEW','INCOMPLETE_REQUIRES_ROLE_DECISIONS'],true)) {
            $this->add($findings,'ERROR','MODEL_CANDIDATE_REQUIRED','model_report.result.model_specification');
        }
        if ($findings !== []) return $this->report('INVALID_INPUT',$findings,null);

        $levels = $designResult['unit_levels'] ?? null;
        $units = $designResult['all_units'] ?? null;
        $runs = $designResult['terminal_runs'] ?? null;
        if (!is_array($levels)||!array_is_list($levels)||$levels===[]) $this->add($findings,'ERROR','DESIGN_UNIT_LEVELS_MISSING','design.result.unit_levels');
        if (!is_array($units)||!array_is_list($units)) $this->add($findings,'ERROR','DESIGN_UNITS_MISSING','design.result.all_units');
        if (!is_array($runs)||!array_is_list($runs)||$runs===[]) $this->add($findings,'ERROR','DESIGN_TERMINAL_RUNS_MISSING','design.result.terminal_runs');
        if ($findings !== []) return $this->report('INCONSISTENT',$findings,null);

        $levelById=[]; $levelIndex=[];
        foreach($levels as $i=>$level) {
            if(!is_array($level)||!is_string($level['unit_level_id']??null)||trim($level['unit_level_id'])==='') {
                $this->add($findings,'ERROR','UNIT_LEVEL_RECORD_INVALID','design.result.unit_levels.'.$i); continue;
            }
            $id=$level['unit_level_id'];
            if(isset($levelById[$id]))$this->add($findings,'ERROR','UNIT_LEVEL_ID_DUPLICATE','design.result.unit_levels.'.$i.'.unit_level_id');
            $levelById[$id]=$level; $levelIndex[$id]=$i;
            $parent=$level['parent_unit_level_id']??null;
            if($i===0&&$parent!==null)$this->add($findings,'ERROR','ROOT_UNIT_LEVEL_HAS_PARENT','design.result.unit_levels.'.$i);
            if($i>0&&(!is_string($parent)||!isset($levelIndex[$parent])||$levelIndex[$parent]>=$i))$this->add($findings,'ERROR','UNIT_LEVEL_PARENT_ORDER_INVALID','design.result.unit_levels.'.$i.'.parent_unit_level_id');
        }
        $factorIds=[];
        foreach($levels as $i=>$level) {
            foreach(($level['factor_ids']??[]) as $factorId) {
                if(!is_string($factorId)||$factorId==='')$this->add($findings,'ERROR','DESIGN_FACTOR_ID_INVALID','design.result.unit_levels.'.$i.'.factor_ids');
                else $factorIds[$factorId]=true;
            }
        }

        $unitById=[];
        foreach($units as $i=>$unit) {
            if(!is_array($unit)||!is_string($unit['unit_id']??null)||!isset($levelById[$unit['unit_level_id']??''])) {
                $this->add($findings,'ERROR','EXPERIMENTAL_UNIT_INVALID','design.result.all_units.'.$i); continue;
            }
            $id=$unit['unit_id'];
            if(isset($unitById[$id]))$this->add($findings,'ERROR','EXPERIMENTAL_UNIT_ID_DUPLICATE','design.result.all_units.'.$i.'.unit_id');
            $unitById[$id]=$unit;
        }
        foreach($unitById as $id=>$unit) {
            $parent=$unit['parent_unit_id']??null;
            if($parent!==null&&!isset($unitById[$parent]))$this->add($findings,'ERROR','UNIT_PARENT_UNKNOWN','design.unit.'.$id.'.parent_unit_id');
            if($parent===$id)$this->add($findings,'ERROR','UNIT_SELF_PARENT','design.unit.'.$id.'.parent_unit_id');
            if($parent!==null&&isset($unitById[$parent])) {
                $childLevel=$levelIndex[$unit['unit_level_id']];
                $parentLevel=$levelIndex[$unitById[$parent]['unit_level_id']];
                if($parentLevel >= $childLevel)$this->add($findings,'ERROR','UNIT_PARENT_LEVEL_ORDER_INVALID','design.unit.'.$id.'.parent_unit_id');
            }
            $seen=[$id=>true]; $cursor=$parent;
            while($cursor!==null&&isset($unitById[$cursor])) {
                if(isset($seen[$cursor])){$this->add($findings,'ERROR','UNIT_PARENT_CYCLE','design.unit.'.$id.'.parent_unit_id');break;}
                $seen[$cursor]=true; $cursor=$unitById[$cursor]['parent_unit_id']??null;
            }
        }

        $runIds=[]; $terminalIds=[];
        foreach($runs as $i=>$run) {
            if(!is_array($run)||!is_string($run['run_id']??null)||!is_string($run['terminal_unit_id']??null)) {
                $this->add($findings,'ERROR','TERMINAL_RUN_RECORD_INVALID','design.result.terminal_runs.'.$i); continue;
            }
            if(isset($runIds[$run['run_id']]))$this->add($findings,'ERROR','TERMINAL_RUN_ID_DUPLICATE','design.result.terminal_runs.'.$i.'.run_id');
            $runIds[$run['run_id']]=true;
            if(isset($terminalIds[$run['terminal_unit_id']]))$this->add($findings,'ERROR','TERMINAL_UNIT_ASSIGNED_MORE_THAN_ONCE','design.result.terminal_runs.'.$i.'.terminal_unit_id');
            $terminalIds[$run['terminal_unit_id']]=true;
            if(!isset($unitById[$run['terminal_unit_id']]))$this->add($findings,'ERROR','TERMINAL_UNIT_UNKNOWN','design.result.terminal_runs.'.$i.'.terminal_unit_id');
            elseif(($run['parent_unit_id']??null)!==($unitById[$run['terminal_unit_id']]['parent_unit_id']??null))$this->add($findings,'ERROR','TERMINAL_PARENT_MISMATCH','design.result.terminal_runs.'.$i.'.parent_unit_id');
        }
        $terminalLevelId=$levels[count($levels)-1]['unit_level_id']??null;
        $expectedTerminal=[];
        foreach($unitById as $id=>$unit)if(($unit['unit_level_id']??null)===$terminalLevelId)$expectedTerminal[$id]=true;
        foreach(array_keys($expectedTerminal) as $id)if(!isset($terminalIds[$id]))$this->add($findings,'ERROR','TERMINAL_UNIT_MISSING_FROM_RUNS','design.result.terminal_runs.'.$id);
        foreach(array_keys($terminalIds) as $id)if(!isset($expectedTerminal[$id]))$this->add($findings,'ERROR','NONTERMINAL_UNIT_LISTED_AS_RUN','design.result.terminal_runs.'.$id);

        $expectedHierarchyHash=hash('sha256',$this->canonicalJson($units));
        if(($model['unit_hierarchy_fingerprint']??null)!==$expectedHierarchyHash)$this->add($findings,'ERROR','UNIT_HIERARCHY_FINGERPRINT_MISMATCH','model_specification.unit_hierarchy_fingerprint');
        if(($model['design_id']??null)!==($designResult['design_id']??null))$this->add($findings,'ERROR','MODEL_DESIGN_ID_MISMATCH','model_specification.design_id');
        if(($model['terminal_run_count']??null)!==count($runs))$this->add($findings,'ERROR','TERMINAL_RUN_COUNT_MISMATCH','model_specification.terminal_run_count');

        $candidateStrata=$model['candidate_error_strata']??null;
        if(!is_array($candidateStrata)||!array_is_list($candidateStrata)) {
            $this->add($findings,'ERROR','CANDIDATE_STRATA_MISSING','model_specification.candidate_error_strata');
        } else {
            $strataByLevel=[];
            foreach($candidateStrata as $i=>$stratum) {
                if(!is_array($stratum)||!is_string($stratum['unit_level_id']??null)){$this->add($findings,'ERROR','CANDIDATE_STRATUM_INVALID','model_specification.candidate_error_strata.'.$i);continue;}
                $id=$stratum['unit_level_id'];
                if(isset($strataByLevel[$id]))$this->add($findings,'ERROR','CANDIDATE_STRATUM_DUPLICATE','model_specification.candidate_error_strata.'.$i);
                $strataByLevel[$id]=$stratum;
                if(!isset($levelById[$id]))$this->add($findings,'ERROR','CANDIDATE_STRATUM_UNKNOWN_LEVEL','model_specification.candidate_error_strata.'.$i);
                if(($stratum['statistical_validity_confirmed']??null)!==false||($stratum['error_term_status']??null)!=='CANDIDATE_ONLY')$this->add($findings,'ERROR','CANDIDATE_STRATUM_OVERCLAIMS_VALIDITY','model_specification.candidate_error_strata.'.$i);
            }
            foreach(array_keys($levelById) as $id)if(!isset($strataByLevel[$id]))$this->add($findings,'ERROR','CANDIDATE_STRATUM_MISSING_LEVEL','model_specification.candidate_error_strata.'.$id);
        }

        $fixed=$model['fixed_factor_ids']??null; $random=$model['random_factor_ids']??null; $unresolved=$model['unresolved_factor_ids']??null;
        foreach(['fixed'=>$fixed,'random'=>$random,'unresolved'=>$unresolved] as $name=>$list) {
            if(!is_array($list)||!array_is_list($list))$this->add($findings,'ERROR','MODEL_FACTOR_ROLE_LIST_INVALID','model_specification.'.$name.'_factor_ids');
        }
        $declared=$sourceDeclarations['factor_roles']??null;
        if(!is_array($declared)||!array_is_list($declared)) {
            $this->add($findings,'INFO','ROLE_PROVENANCE_NOT_SUPPLIED','source_declarations.factor_roles');
        } else {
            $declaredById=[];
            foreach($declared as $i=>$role) {
                if(!is_array($role)||!is_string($role['factor_id']??null)){$this->add($findings,'ERROR','SOURCE_FACTOR_ROLE_INVALID','source_declarations.factor_roles.'.$i);continue;}
                $id=$role['factor_id'];
                if(isset($declaredById[$id]))$this->add($findings,'ERROR','SOURCE_FACTOR_ROLE_DUPLICATE','source_declarations.factor_roles.'.$i);
                $declaredById[$id]=$role['role']??null;
                if(!isset($factorIds[$id]))$this->add($findings,'ERROR','SOURCE_ROLE_REFERENCES_UNKNOWN_FACTOR','source_declarations.factor_roles.'.$i);
                foreach(['inference_scope','rationale','decision_source'] as $requiredField)if(!is_string($role[$requiredField]??null)||trim($role[$requiredField])==='')$this->add($findings,'WARNING','SOURCE_ROLE_PROVENANCE_FIELD_MISSING','source_declarations.factor_roles.'.$i.'.'.$requiredField);
            }
            foreach(array_keys($factorIds) as $id)if(!isset($declaredById[$id]))$this->add($findings,'ERROR','SOURCE_FACTOR_ROLE_MISSING','source_declarations.factor_roles.'.$id);
            foreach(['FIXED'=>'fixed_factor_ids','RANDOM'=>'random_factor_ids','UNRESOLVED'=>'unresolved_factor_ids'] as $role=>$field) {
                $actual=$model[$field]??null;
                $expected=array_keys(array_filter($declaredById,fn($v)=>$v===$role));
                if(!is_array($actual)||!array_is_list($actual))$this->add($findings,'ERROR','MODEL_FACTOR_ROLE_LIST_INVALID','model_specification.'.$field);
                else { sort($actual); sort($expected); if($actual!==$expected)$this->add($findings,'ERROR','MODEL_FACTOR_ROLE_DECLARATION_MISMATCH','model_specification.'.$field); }
            }
        }

        $randomTerms=$sourceDeclarations['random_terms']??null;
        if(!is_array($randomTerms)||!array_is_list($randomTerms)) {
            $this->add($findings,'INFO','RANDOM_TERM_PROVENANCE_NOT_SUPPLIED','source_declarations.random_terms');
        } else {
            $modelTerms=$model['explicit_random_unit_effects']??null;
            if(!is_array($modelTerms)||!array_is_list($modelTerms))$this->add($findings,'ERROR','MODEL_RANDOM_TERMS_INVALID','model_specification.explicit_random_unit_effects');
            foreach($randomTerms as $i=>$term) {
                if(!is_array($term)||!isset($levelById[$term['unit_level_id']??'']))$this->add($findings,'ERROR','SOURCE_RANDOM_TERM_UNKNOWN_LEVEL','source_declarations.random_terms.'.$i);
                elseif(!in_array($term['structure']??null,['NESTED','CROSSED'],true))$this->add($findings,'ERROR','SOURCE_RANDOM_TERM_STRUCTURE_INVALID','source_declarations.random_terms.'.$i);
            }
            if(is_array($modelTerms)&&$this->canonicalJson($modelTerms)!==$this->canonicalJson($randomTerms))$this->add($findings,'ERROR','RANDOM_TERM_DECLARATION_MISMATCH','model_specification.explicit_random_unit_effects');
        }

        $interactions=$sourceDeclarations['interactions']??null;
        if(!is_array($interactions)||!array_is_list($interactions)) {
            $this->add($findings,'INFO','INTERACTION_PROVENANCE_NOT_SUPPLIED','source_declarations.interactions');
        } else {
            $modelInteractions=$model['declared_interactions']??null;
            if(!is_array($modelInteractions)||!array_is_list($modelInteractions))$this->add($findings,'ERROR','MODEL_INTERACTIONS_INVALID','model_specification.declared_interactions');
            elseif($this->canonicalJson($modelInteractions)!==$this->canonicalJson($interactions))$this->add($findings,'ERROR','INTERACTION_DECLARATION_MISMATCH','model_specification.declared_interactions');
            foreach($interactions as $i=>$interaction) {
                if(!is_array($interaction)||!is_array($interaction['factor_ids']??null)){$this->add($findings,'ERROR','SOURCE_INTERACTION_INVALID','source_declarations.interactions.'.$i);continue;}
                foreach($interaction['factor_ids'] as $factorId)if(!isset($factorIds[$factorId]))$this->add($findings,'ERROR','SOURCE_INTERACTION_UNKNOWN_FACTOR','source_declarations.interactions.'.$i);
            }
        }

        $randomization=$designResult['randomization']??null;
        if(!is_array($randomization))$this->add($findings,'WARNING','RANDOMIZATION_METADATA_MISSING','design.result.randomization');
        elseif(($randomization['cryptographically_random']??null)!==false)$this->add($findings,'INFO','RANDOMIZATION_SECURITY_SEMANTICS_UNDECLARED','design.result.randomization.cryptographically_random');

        if(($model['model_is_candidate_not_fit']??null)!==true)$this->add($findings,'ERROR','MODEL_CANDIDATE_FLAG_MISSING','model_specification.model_is_candidate_not_fit');
        if(($model['fixed_random_roles_inferred_from_nesting']??null)!==false)$this->add($findings,'ERROR','UNSUPPORTED_AUTOMATIC_ROLE_INFERENCE_FLAG','model_specification.fixed_random_roles_inferred_from_nesting');
        if(($model['variance_components_estimated']??null)!==false||($model['degrees_of_freedom_computed']??null)!==false||($model['estimability_checked']??null)!==false)$this->add($findings,'ERROR','MODEL_SPECIFIER_CLAIMS_UNIMPLEMENTED_ANALYSIS','model_specification');
        if(($model['execution_or_analysis_authorized']??null)!==false||($model['human_statistical_review_required']??null)!==true)$this->add($findings,'ERROR','MODEL_AUTHORIZATION_FLAGS_INVALID','model_specification');

        $fingerprintPayload=$model; unset($fingerprintPayload['specification_fingerprint']);
        $expectedSpecHash=hash('sha256',$this->canonicalJson($fingerprintPayload));
        if(($model['specification_fingerprint']??null)!==$expectedSpecHash)$this->add($findings,'ERROR','MODEL_SPECIFICATION_FINGERPRINT_MISMATCH','model_specification.specification_fingerprint');

        $hasErrors=count(array_filter($findings,fn($f)=>$f['severity']==='ERROR'))>0;
        $hasInfo=count(array_filter($findings,fn($f)=>$f['severity']==='INFO'))>0;
        $status=$hasErrors?'INCONSISTENT':($hasInfo?'INCOMPLETE_EVIDENCE':'STRUCTURALLY_CONSISTENT_FOR_REVIEW');
        return $this->report($status,$findings,[
            'design_id'=>$designResult['design_id']??null,
            'specification_fingerprint'=>$model['specification_fingerprint']??null,
            'findings_by_severity'=>[
                'ERROR'=>count(array_filter($findings,fn($f)=>$f['severity']==='ERROR')),
                'WARNING'=>count(array_filter($findings,fn($f)=>$f['severity']==='WARNING')),
                'INFO'=>count(array_filter($findings,fn($f)=>$f['severity']==='INFO'))
            ],
            'structural_consistency_established'=>!$hasErrors,
            'statistical_identifiability_proven'=>false,
            'model_fit_performed'=>false,
            'scientific_validity_established'=>false,
            'analysis_authorized'=>false,
            'human_statistical_review_required'=>true
        ]);
    }

    private function add(array &$findings,string $severity,string $code,string $path):void
    {
        $findings[]=['severity'=>$severity,'code'=>$code,'path'=>$path];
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
    private function report(string $status,array $findings,?array $result):array
    {
        return ['schema_id'=>'ithink.independent-mixed-model-validation-report','schema_version'=>'1.0.0','validator_version'=>self::VERSION,'status'=>$status,'finding_count'=>count($findings),'findings'=>$findings,'result'=>$result];
    }
}
