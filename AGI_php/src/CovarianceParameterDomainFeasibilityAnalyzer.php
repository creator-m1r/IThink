<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.39 — certifies PSD/PD over explicitly defined convex hulls or boxes
 * for affine covariance maps by evaluating a complete finite generating set.
 */
final class CovarianceParameterDomainFeasibilityAnalyzer
{
    public const VERSION = 'AL-186.39-PHP-0.1.0';

    public function __construct(
        private readonly ?CovariancePsdFeasibilityAnalyzer $matrixAnalyzer = null
    ) {}

    public function analyze(array $domain, array $basisMatrices, array $options = []): array
    {
        try { $this->canonicalJson([$domain,$basisMatrices,$options]); }
        catch (\Throwable) { return $this->report('INVALID_INPUT',[['code'=>'INPUT_NOT_JSON_SERIALIZABLE','path'=>'$']],[]); }

        $issues=[];
        $type=$domain['domain_type']??null;
        $parameterIds=$domain['parameter_ids']??null;
        if(!in_array($type,['CONVEX_HULL','BOX'],true))$this->issue($issues,'DOMAIN_TYPE_UNSUPPORTED','domain.domain_type');
        if(!is_array($parameterIds)||!array_is_list($parameterIds)||$parameterIds===[])$this->issue($issues,'PARAMETER_IDS_INVALID','domain.parameter_ids');
        else {
            $seen=[];
            foreach($parameterIds as $i=>$id){
                if(!is_string($id)||$id==='')$this->issue($issues,'PARAMETER_ID_INVALID','domain.parameter_ids.'.$i);
                elseif(isset($seen[$id]))$this->issue($issues,'PARAMETER_ID_DUPLICATE','domain.parameter_ids.'.$i);
                else $seen[$id]=true;
            }
        }
        if(!is_array($basisMatrices)||!array_is_list($basisMatrices)||$basisMatrices===[])$this->issue($issues,'BASIS_MATRICES_INVALID','basis_matrices');
        $basisById=[];
        foreach($basisMatrices as $i=>$basis){
            $path='basis_matrices.'.$i;
            if(!is_array($basis)||!is_string($basis['parameter_id']??null)||$basis['parameter_id']===''||!is_array($basis['matrix']??null)){
                $this->issue($issues,'BASIS_DECLARATION_INVALID',$path);continue;
            }
            $id=$basis['parameter_id'];
            if(isset($basisById[$id])){$this->issue($issues,'BASIS_PARAMETER_DUPLICATE',$path.'.parameter_id');continue;}
            $basisById[$id]=$basis['matrix'];
        }
        if(is_array($parameterIds)&&array_is_list($parameterIds)){
            foreach($parameterIds as $id)if(is_string($id)&&$id!==''&&!array_key_exists($id,$basisById))$this->issue($issues,'PARAMETER_BASIS_MISSING','basis_matrices.'.$id);
            foreach(array_keys($basisById) as $id)if(!in_array($id,$parameterIds,true))$this->issue($issues,'UNDECLARED_BASIS_PARAMETER','basis_matrices.'.$id);
        }
        $maxVertices=$options['maximum_vertices']??4096;
        if(!is_int($maxVertices)||$maxVertices<1)$this->issue($issues,'MAXIMUM_VERTICES_INVALID','options.maximum_vertices');
        $constraintTolerance=$options['constraint_tolerance']??1.0e-10;
        if((!is_int($constraintTolerance)&&!is_float($constraintTolerance))||!is_finite((float)$constraintTolerance)||(float)$constraintTolerance<0)$this->issue($issues,'CONSTRAINT_TOLERANCE_INVALID','options.constraint_tolerance');
        $constraintTolerance=(float)$constraintTolerance;
        if($issues!==[])return $this->report('INVALID_INPUT',$issues,[]);

        $vertices=[];
        if($type==='CONVEX_HULL'){
            $input=$domain['vertices']??null;
            if(!is_array($input)||!array_is_list($input)||$input===[])$this->issue($issues,'CONVEX_HULL_VERTICES_REQUIRED','domain.vertices');
            else $vertices=$input;
        } elseif($type==='BOX'){
            $bounds=$domain['bounds']??null;
            if(!is_array($bounds))$this->issue($issues,'BOX_BOUNDS_REQUIRED','domain.bounds');
            else {
                $ordered=[];
                foreach($parameterIds as $id){
                    $bound=$bounds[$id]??null;
                    if(!is_array($bound)||!array_key_exists('lower',$bound)||!array_key_exists('upper',$bound)){
                        $this->issue($issues,'PARAMETER_BOUND_INVALID','domain.bounds.'.$id);continue;
                    }
                    $lo=$bound['lower'];$hi=$bound['upper'];
                    if((!is_int($lo)&&!is_float($lo))||(!is_int($hi)&&!is_float($hi))||!is_finite((float)$lo)||!is_finite((float)$hi)||(float)$lo>(float)$hi){
                        $this->issue($issues,'PARAMETER_BOUND_INVALID','domain.bounds.'.$id);continue;
                    }
                    $ordered[$id]=[(float)$lo,(float)$hi];
                }
                if(count($ordered)===count($parameterIds)){
                    if(count($parameterIds)>=PHP_INT_SIZE*8-1)$this->issue($issues,'BOX_VERTEX_COUNT_OVERFLOW','domain.parameter_ids');
                    else {
                        $count=1<<count($parameterIds);
                        if($count>$maxVertices)$this->issue($issues,'VERTEX_LIMIT_EXCEEDED','options.maximum_vertices');
                        else for($mask=0;$mask<$count;$mask++){
                            $point=[];
                            foreach($parameterIds as $bit=>$id)$point[$id]=(($mask>>$bit)&1)?$ordered[$id][1]:$ordered[$id][0];
                            $vertices[]=$point;
                        }
                    }
                }
            }
        }
        if($issues!==[])return $this->report('INVALID_INPUT',$issues,[]);
        if(count($vertices)>$maxVertices)return $this->report('UNKNOWN',[['code'=>'VERTEX_LIMIT_EXCEEDED','path'=>'domain.vertices']],[]);
        if($vertices===[])return $this->report('UNKNOWN',[['code'=>'DOMAIN_HAS_NO_GENERATORS','path'=>'domain']],[]);

        $constraints=$domain['linear_constraints']??[];
        if(!is_array($constraints)||!array_is_list($constraints))$this->issue($issues,'LINEAR_CONSTRAINTS_INVALID','domain.linear_constraints');
        foreach($constraints as $i=>$constraint){
            if(!is_array($constraint)||!is_array($constraint['coefficients']??null)||!is_string($constraint['relation']??null)||!in_array($constraint['relation'],['LE','EQ'],true)||(!is_int($constraint['bound']??null)&&!is_float($constraint['bound']??null))||!is_finite((float)$constraint['bound'])){
                $this->issue($issues,'LINEAR_CONSTRAINT_INVALID','domain.linear_constraints.'.$i);continue;
            }
            foreach($constraint['coefficients'] as $id=>$coefficient){
                if(!in_array($id,$parameterIds,true)||(!is_int($coefficient)&&!is_float($coefficient))||!is_finite((float)$coefficient))$this->issue($issues,'LINEAR_CONSTRAINT_COEFFICIENT_INVALID','domain.linear_constraints.'.$i.'.coefficients.'.$id);
            }
        }
        if($issues!==[])return $this->report('INVALID_INPUT',$issues,[]);

        $normalizedVertices=[];$seenVertices=[];
        foreach($vertices as $i=>$vertex){
            $path='domain.vertices.'.$i;
            if(!is_array($vertex)||array_is_list($vertex)){$this->issue($issues,'VERTEX_MUST_BE_ASSOCIATIVE_MAP',$path);continue;}
            $point=[];
            foreach($parameterIds as $id){
                if(!array_key_exists($id,$vertex)||(!is_int($vertex[$id])&&!is_float($vertex[$id]))||!is_finite((float)$vertex[$id])){
                    $this->issue($issues,'VERTEX_PARAMETER_INVALID',$path.'.'.$id);continue 2;
                }
                $point[$id]=(float)$vertex[$id];
            }
            foreach(array_keys($vertex) as $id)if(!in_array($id,$parameterIds,true))$this->issue($issues,'VERTEX_HAS_UNKNOWN_PARAMETER',$path.'.'.$id);
            $key=$this->canonicalJson($point);
            if(isset($seenVertices[$key])){
                if($type==='BOX')continue;
                $this->issue($issues,'VERTEX_DUPLICATE',$path);continue;
            }
            $seenVertices[$key]=true;
            foreach($constraints as $ci=>$constraint){
                $lhs=0.0;
                foreach($constraint['coefficients'] as $id=>$coefficient)$lhs+=(float)$coefficient*$point[$id];
                $rhs=(float)$constraint['bound'];
                if(!is_finite($lhs)){$this->issue($issues,'CONSTRAINT_EVALUATION_INVALID','domain.linear_constraints.'.$ci);continue;}
                if($constraint['relation']==='LE'&&$lhs>$rhs+$constraintTolerance)$this->issue($issues,'VERTEX_VIOLATES_LINEAR_CONSTRAINT',$path.'.linear_constraints.'.$ci);
                if($constraint['relation']==='EQ'&&abs($lhs-$rhs)>$constraintTolerance)$this->issue($issues,'VERTEX_VIOLATES_LINEAR_CONSTRAINT',$path.'.linear_constraints.'.$ci);
            }
            $normalizedVertices[]=$point;
        }
        if($issues!==[])return $this->report('INVALID_INPUT',$issues,[]);
        if($normalizedVertices===[])return $this->report('UNKNOWN',[['code'=>'NO_VALID_DOMAIN_GENERATORS','path'=>'domain.vertices']],[]);

        $matrixAnalyzer=$this->matrixAnalyzer??new CovariancePsdFeasibilityAnalyzer();
        $vertexReports=[];$counterexamples=[];$allPsd=true;$allPd=true;$unknown=false;
        foreach($normalizedVertices as $i=>$point){
            $candidate=['matrix_id'=>'domain-vertex-'.$i,'basis_matrices'=>[],'parameter_values'=>$point];
            foreach($parameterIds as $id)$candidate['basis_matrices'][]=['parameter_id'=>$id,'matrix'=>$basisById[$id]];
            $matrixReport=$matrixAnalyzer->analyze([$candidate],$options);
            $result=$matrixReport['results'][0]??null;
            if(!is_array($result)){
                $unknown=true;$allPsd=false;$allPd=false;
                $vertexReports[]=['vertex_index'=>$i,'parameter_values'=>$point,'status'=>'UNKNOWN','matrix_report'=>$matrixReport];
                continue;
            }
            $status=$result['status'];
            $isPsd=$result['psd_feasible']??null;
            if($isPsd!==true){$allPsd=false;$unknown=$unknown||$isPsd===null;}
            if(($result['positive_definite']??null)!==true)$allPd=false;
            if($isPsd===false)$counterexamples[]=['vertex_index'=>$i,'parameter_values'=>$point,'matrix_status'=>$status,'matrix_report'=>$result];
            $vertexReports[]=['vertex_index'=>$i,'parameter_values'=>$point,'status'=>$status,'psd_feasible'=>$isPsd,'positive_definite'=>$result['positive_definite']??null,'matrix_report'=>$result];
        }
        if($counterexamples!==[])$status='COUNTEREXAMPLE_FOUND';
        elseif($unknown)$status='UNKNOWN';
        elseif($allPsd)$status=$allPd?'PSD_AND_PD_GUARANTEED_OVER_DOMAIN':'PSD_GUARANTEED_PD_NOT_GUARANTEED';
        else $status='UNKNOWN';
        $proof=$counterexamples!==[]?'FEASIBLE_COUNTEREXAMPLE_AT_GENERATOR':($unknown?'NO_GLOBAL_CERTIFICATE':'AFFINE_IMAGE_OF_CONVEX_HULL_AND_PSD_CONE_CONVEXITY');
        return [
            'schema_id'=>'ithink.covariance-parameter-domain-feasibility-report',
            'schema_version'=>'1.0.0','analyzer_version'=>self::VERSION,
            'status'=>$status,'domain_type'=>$type,'parameter_ids'=>$parameterIds,
            'domain_definition'=>'EXACT_CONVEX_HULL_OF_DECLARED_GENERATORS',
            'generator_count'=>count($normalizedVertices),'generator_set_complete_by_definition'=>true,
            'affine_covariance_map'=>true,'global_psd_guarantee'=>$allPsd&&!$unknown&&$counterexamples===[],
            'global_pd_guarantee'=>$allPd&&!$unknown&&$counterexamples===[],
            'proof_basis'=>$proof,'counterexamples'=>$counterexamples,
            'vertex_reports'=>$vertexReports,'linear_constraints_checked_at_generators'=>count($constraints),
            'linear_constraints_hold_over_hull_if_all_generators_pass'=>true,
            'parameter_domain_inferred'=>false,'domain_constraints_inferred'=>false,
            'matrix_repaired'=>false,'model_fitted'=>false,'parameters_estimated'=>false,
            'analysis_authorized'=>false,'human_statistical_review_required'=>true,
            'issue_count'=>0,'issues'=>[]
        ];
    }

    private function canonicalJson(mixed $value):string
    {
        $normalized=$this->normalize($value);
        return json_encode($normalized,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_PRESERVE_ZERO_FRACTION|JSON_THROW_ON_ERROR);
    }
    private function normalize(mixed $value):mixed
    {
        if(!is_array($value))return $value;
        if(array_is_list($value))return array_map(fn($v)=>$this->normalize($v),$value);
        ksort($value,SORT_STRING);$out=[];foreach($value as $key=>$v)$out[$key]=$this->normalize($v);return $out;
    }
    private function issue(array &$issues,string $code,string $path):void
    {
        $issues[]=['severity'=>'ERROR','code'=>$code,'path'=>$path];
    }
    private function report(string $status,array $issues,array $results):array
    {
        return ['schema_id'=>'ithink.covariance-parameter-domain-feasibility-report','schema_version'=>'1.0.0','analyzer_version'=>self::VERSION,'status'=>$status,'issue_count'=>count($issues),'issues'=>$issues,'results'=>$results,'global_psd_guarantee'=>false,'global_pd_guarantee'=>false,'parameter_domain_inferred'=>false,'matrix_repaired'=>false,'model_fitted'=>false,'parameters_estimated'=>false,'analysis_authorized'=>false,'human_statistical_review_required'=>true];
    }
}
