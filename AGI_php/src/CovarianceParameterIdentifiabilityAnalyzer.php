<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.37 — evaluates injectivity of an explicitly declared linear
 * covariance-parameter map. It does not fit a model or test PSD feasibility.
 */
final class CovarianceParameterIdentifiabilityAnalyzer
{
    public const VERSION = 'AL-186.37-PHP-0.1.0';

    public function analyze(
        array $designMatrixReport,
        array $randomEffectComponents,
        array $residualComponents = [],
        array $options = []
    ): array {
        try {
            $this->canonicalJson([$designMatrixReport,$randomEffectComponents,$residualComponents,$options]);
        } catch (\Throwable) {
            return $this->report('INVALID_INPUT', [['code'=>'INPUT_NOT_JSON_SERIALIZABLE','path'=>'$']], null);
        }

        $issues=[];
        if(($designMatrixReport['schema_id']??null)!=='ithink.design-matrix-rank-estimability-report'
            ||($designMatrixReport['status']??null)==='INVALID_INPUT'
            ||!is_array($designMatrixReport['result']??null)
            ||!is_array($designMatrixReport['result']['random_matrix']??null)) {
            $this->issue($issues,'DESIGN_MATRIX_REPORT_INVALID','design_matrix_report');
            return $this->report('INVALID_INPUT',$issues,null);
        }
        if(!array_is_list($randomEffectComponents))$this->issue($issues,'RANDOM_COMPONENTS_MUST_BE_LIST','random_effect_components');
        if(!array_is_list($residualComponents))$this->issue($issues,'RESIDUAL_COMPONENTS_MUST_BE_LIST','residual_components');

        $zReport=$designMatrixReport['result']['random_matrix'];
        $z=$zReport['values']??null;$zIds=$zReport['column_ids']??null;
        $n=$designMatrixReport['result']['observation_count']??null;
        if(!is_int($n)||$n<1||!is_array($z)||!array_is_list($z)||count($z)!==$n
            ||!is_array($zIds)||!array_is_list($zIds)) {
            $this->issue($issues,'RANDOM_MATRIX_SHAPE_INVALID','design_matrix_report.result.random_matrix');
            return $this->report('INVALID_INPUT',$issues,null);
        }
        $q=count($zIds);
        foreach($z as $i=>$row){
            if(!is_array($row)||!array_is_list($row)||count($row)!==$q){$this->issue($issues,'RANDOM_MATRIX_ROW_SHAPE_INVALID','design_matrix_report.result.random_matrix.values.'.$i);continue;}
            foreach($row as $j=>$value)if((!is_int($value)&&!is_float($value))||!is_finite((float)$value))$this->issue($issues,'RANDOM_MATRIX_ENTRY_INVALID','design_matrix_report.result.random_matrix.values.'.$i.'.'.$j);
        }
        $zIndex=[];
        foreach($zIds as $i=>$id){
            if(!is_string($id)||$id==='')$this->issue($issues,'RANDOM_COLUMN_ID_INVALID','design_matrix_report.result.random_matrix.column_ids.'.$i);
            elseif(isset($zIndex[$id]))$this->issue($issues,'RANDOM_COLUMN_ID_DUPLICATE','design_matrix_report.result.random_matrix.column_ids.'.$i);
            else $zIndex[$id]=$i;
        }
        $absTol=$options['absolute_tolerance']??1.0e-12;
        $relTol=$options['relative_tolerance']??1.0e-10;
        if((!is_int($absTol)&&!is_float($absTol))||!is_finite((float)$absTol)||(float)$absTol<0)$this->issue($issues,'ABSOLUTE_TOLERANCE_INVALID','options.absolute_tolerance');
        if((!is_int($relTol)&&!is_float($relTol))||!is_finite((float)$relTol)||(float)$relTol<0)$this->issue($issues,'RELATIVE_TOLERANCE_INVALID','options.relative_tolerance');
        $absTol=(float)$absTol;$relTol=(float)$relTol;
        if(($options['parameter_space_type']??'OPEN_SUBSET_OF_R_P')!=='OPEN_SUBSET_OF_R_P')$this->issue($issues,'PARAMETER_SPACE_UNSUPPORTED','options.parameter_space_type');

        $parameterMatrices=[];$parameterOrigins=[];$componentIds=[];
        foreach($randomEffectComponents as $i=>$component){
            $path='random_effect_components.'.$i;
            if(!is_array($component)||!is_string($component['component_id']??null)||$component['component_id']===''
                ||!is_array($component['z_column_ids']??null)||!array_is_list($component['z_column_ids'])
                ||!is_array($component['covariance_basis']??null)||!array_is_list($component['covariance_basis'])||$component['covariance_basis']==[]){
                $this->issue($issues,'RANDOM_EFFECT_COMPONENT_INVALID',$path);continue;
            }
            $cid=$component['component_id'];
            if(isset($componentIds[$cid]))$this->issue($issues,'COMPONENT_ID_DUPLICATE',$path.'.component_id');
            $componentIds[$cid]=true;
            $indices=[];
            foreach($component['z_column_ids'] as $j=>$columnId){
                if(!is_string($columnId)||!isset($zIndex[$columnId]))$this->issue($issues,'Z_COLUMN_REFERENCE_UNKNOWN',$path.'.z_column_ids.'.$j);
                else $indices[]=$zIndex[$columnId];
            }
            if(count($indices)!==count($component['z_column_ids'])||count($indices)===0)continue;
            $zg=[];foreach($z as $row){$out=[];foreach($indices as $index)$out[]=(float)$row[$index];$zg[]=$out;}
            $basisIds=[];
            foreach($component['covariance_basis'] as $j=>$basis){
                $bpath=$path.'.covariance_basis.'.$j;
                if(!is_array($basis)||!is_string($basis['parameter_id']??null)||$basis['parameter_id']===''
                    ||!is_array($basis['matrix']??null)||!array_is_list($basis['matrix'])){
                    $this->issue($issues,'COVARIANCE_BASIS_INVALID',$bpath);continue;
                }
                $pid=$basis['parameter_id'];
                if(isset($basisIds[$pid]))$this->issue($issues,'PARAMETER_DUPLICATE_WITHIN_COMPONENT',$bpath.'.parameter_id');
                $basisIds[$pid]=true;
                $k=$this->validateSquareMatrix($basis['matrix'],count($indices),$issues,$bpath.'.matrix',$absTol,$relTol);
                if($k===null)continue;
                $b=$this->sandwich($zg,$k);
                if(!$this->matrixFinite($b)){$this->issue($issues,'DERIVED_COVARIANCE_BASIS_NON_FINITE',$bpath);continue;}
                $this->accumulate($parameterMatrices,$pid,$b,$n);
                $parameterOrigins[$pid][]=['component_id'=>$cid,'source'=>'RANDOM_EFFECT','z_column_ids'=>$component['z_column_ids']];
            }
        }

        foreach($residualComponents as $i=>$component){
            $path='residual_components.'.$i;
            if(!is_array($component)||!is_string($component['component_id']??null)||$component['component_id']===''
                ||!is_string($component['parameter_id']??null)||$component['parameter_id']===''
                ||!is_array($component['matrix']??null)||!array_is_list($component['matrix'])){
                $this->issue($issues,'RESIDUAL_COMPONENT_INVALID',$path);continue;
            }
            $cid=$component['component_id'];
            if(isset($componentIds[$cid]))$this->issue($issues,'COMPONENT_ID_DUPLICATE',$path.'.component_id');
            $componentIds[$cid]=true;
            $matrix=$this->validateSquareMatrix($component['matrix'],$n,$issues,$path.'.matrix',$absTol,$relTol);
            if($matrix===null)continue;
            $this->accumulate($parameterMatrices,$component['parameter_id'],$matrix,$n);
            $parameterOrigins[$component['parameter_id']][]=['component_id'=>$cid,'source'=>'RESIDUAL'];
        }

        if(!$this->allMatricesFinite($parameterMatrices))$this->issue($issues,'ACCUMULATED_COVARIANCE_BASIS_NON_FINITE','return $this->report('INVALID_INPUT',[['code'=>'NO_COVARIANCE_PARAMETERS_DECLARED','path'=>'$']],null);

        $parameterIds=array_keys($parameterMatrices);sort($parameterIds,SORT_STRING);
        $m=count($parameterIds);$basisMatrices=[];$rows=[];
        foreach($parameterIds as $pid)$basisMatrices[$pid]=$parameterMatrices[$pid];
        for($r=0;$r<$n;$r++)for($c=$r;$c<$n;$c++){
            $row=[];foreach($parameterIds as $pid)$row[]=$basisMatrices[$pid][$r][$c];
            $rows[]=$row;
        }
        $rank=$this->rankAndKernel($rows,$absTol,$relTol);
        $identifiable=$rank['rank']===$m;
        $parameterReports=[];
        foreach($parameterIds as $pid)$parameterReports[]=['parameter_id'=>$pid,'contributing_components'=>$parameterOrigins[$pid]];
        $status=$identifiable?'LINEAR_COVARIANCE_MAP_IDENTIFIABLE':'LINEAR_COVARIANCE_MAP_NON_IDENTIFIABLE';
        return $this->report($status,[],[
            'observation_count'=>$n,
            'parameter_ids'=>$parameterIds,
            'parameter_count'=>$m,
            'symmetric_covariance_entry_count'=>count($rows),
            'covariance_basis_matrix'=>['row_semantics'=>'UPPER_TRIANGLE_OBSERVATION_COVARIANCE_ENTRIES','column_semantics'=>'COVARIANCE_PARAMETERS','values'=>$rows],
            'rank'=>$rank['rank'],'nullity'=>$m-$rank['rank'],'full_column_rank'=>$identifiable,
            'pivot_parameter_indices'=>$rank['pivot_columns'],
            'dependent_parameter_indices'=>$rank['dependent_columns'],
            'non_identifiability_witnesses'=>$rank['kernel_basis'],
            'effective_tolerance'=>$rank['effective_tolerance'],'matrix_scale'=>$rank['matrix_scale'],
            'parameter_reports'=>$parameterReports,
            'parameter_space_type'=>'OPEN_SUBSET_OF_R_P',
            'identifiability_scope'=>'GLOBAL_INJECTIVITY_OF_DECLARED_LINEAR_COVARIANCE_MAP',
            'covariance_parameter_identifiable'=>$identifiable,
            'positive_semidefinite_feasibility_evaluated'=>false,
            'nonlinear_parameterization_evaluated'=>false,
            'local_jacobian_identifiability_evaluated'=>false,
            'model_fitted'=>false,'parameters_estimated'=>false,
            'scientific_validity_established'=>false,'analysis_authorized'=>false,
            'human_statistical_review_required'=>true,
            'method'=>'UPPER_TRIANGLE_VECTORISATION_AND_PARTIAL_PIVOT_GAUSSIAN_ELIMINATION',
            'absolute_tolerance'=>$absTol,'relative_tolerance'=>$relTol,
            'numerical_rank_is_tolerance_dependent'=>true,
            'source_design_matrix_report_schema'=>$designMatrixReport['schema_id'],
            'source_analyzer_version'=>$designMatrixReport['analyzer_version']??null,
            'parameterization_fingerprint'=>hash('sha256',$this->canonicalJson([$parameterIds,$basisMatrices,$absTol,$relTol]))
        ]);
    }

    private function validateSquareMatrix(array $matrix,int $size,array &$issues,string $path,float $absTol,float $relTol):?array
    {
        if(count($matrix)!==$size){$this->issue($issues,'MATRIX_DIMENSION_MISMATCH',$path);return null;}
        $out=[];$scale=0.0;
        foreach($matrix as $i=>$row){
            if(!is_array($row)||!array_is_list($row)||count($row)!==$size){$this->issue($issues,'MATRIX_ROW_SHAPE_INVALID',$path.'.'.$i);return null;}
            $values=[];
            foreach($row as $j=>$value){
                if((!is_int($value)&&!is_float($value))||!is_finite((float)$value)){$this->issue($issues,'MATRIX_ENTRY_INVALID',$path.'.'.$i.'.'.$j);return null;}
                $values[]=(float)$value;$scale=max($scale,abs((float)$value));
            }
            $out[]=$values;
        }
        $tol=$absTol+$relTol*$scale;
        for($i=0;$i<$size;$i++)for($j=$i+1;$j<$size;$j++)
            if(abs($out[$i][$j]-$out[$j][$i])>$tol)$this->issue($issues,'MATRIX_NOT_SYMMETRIC',$path.'.'.$i.'.'.$j);
        if(count(array_filter($issues,fn($v)=>$v['severity']==='ERROR'))>0)return null;
        return $out;
    }

    private function matrixFinite(array $matrix):bool
    {
        foreach($matrix as $row)foreach($row as $value)if(!is_finite((float)$value))return false;
        return true;
    }
    private function allMatricesFinite(array $matrices):bool
    {
        foreach($matrices as $matrix)if(!$this->matrixFinite($matrix))return false;
        return true;
    }

    private function sandwich(array $z,array $k):array
    {
        $n=count($z);$q=count($k);$out=array_fill(0,$n,array_fill(0,$n,0.0));
        for($i=0;$i<$n;$i++)for($j=0;$j<$n;$j++){
            $sum=0.0;for($a=0;$a<$q;$a++)for($b=0;$b<$q;$b++)$sum+=(float)$z[$i][$a]*$k[$a][$b]*(float)$z[$j][$b];
            $out[$i][$j]=$sum;
        }
        return $out;
    }

    private function accumulate(array &$target,string $parameterId,array $matrix,int $n):void
    {
        if(!isset($target[$parameterId]))$target[$parameterId]=array_fill(0,$n,array_fill(0,$n,0.0));
        for($i=0;$i<$n;$i++)for($j=0;$j<$n;$j++)$target[$parameterId][$i][$j]+=$matrix[$i][$j];
    }

    private function rankAndKernel(array $matrix,float $absTol,float $relTol):array
    {
        $m=count($matrix);$n=$m>0?count($matrix[0]):0;$scale=0.0;
        foreach($matrix as $row)foreach($row as $v)$scale=max($scale,abs((float)$v));
        if($n===0)return ['rank'=>0,'pivot_columns'=>[],'dependent_columns'=>[],'kernel_basis'=>[],'effective_tolerance'=>$absTol,'matrix_scale'=>$scale];
        if($scale<=$absTol){
            $kernel=[];for($j=0;$j<$n;$j++){$v=array_fill(0,$n,0.0);$v[$j]=1.0;$kernel[]=['free_parameter_index'=>$j,'coefficients'=>$v,'residual_max_abs'=>0.0];}
            return ['rank'=>0,'pivot_columns'=>[],'dependent_columns'=>range(0,$n-1),'kernel_basis'=>$kernel,'effective_tolerance'=>$absTol,'matrix_scale'=>$scale];
        }
        $a=[];foreach($matrix as $row)$a[]=array_map(fn($v)=>(float)$v/$scale,$row);
        $tol=$absTol/$scale+$relTol;$pivotCols=[];$pivotRow=0;
        for($col=0;$col<$n&&$pivotRow<$m;$col++){
            $best=$pivotRow;$bestAbs=abs($a[$best][$col]);
            for($r=$pivotRow+1;$r<$m;$r++)if(abs($a[$r][$col])>$bestAbs){$best=$r;$bestAbs=abs($a[$r][$col]);}
            if($bestAbs<=$tol)continue;
            if($best!==$pivotRow){$tmp=$a[$best];$a[$best]=$a[$pivotRow];$a[$pivotRow]=$tmp;}
            $pivot=$a[$pivotRow][$col];for($j=$col;$j<$n;$j++)$a[$pivotRow][$j]/=$pivot;
            for($r=0;$r<$m;$r++)if($r!==$pivotRow){$factor=$a[$r][$col];if(abs($factor)>$tol)for($j=$col;$j<$n;$j++)$a[$r][$j]-=$factor*$a[$pivotRow][$j];}
            $pivotCols[]=$col;$pivotRow++;
        }
        $free=array_values(array_diff(range(0,$n-1),$pivotCols));$kernel=[];
        foreach($free as $freeCol){
            $v=array_fill(0,$n,0.0);$v[$freeCol]=1.0;
            foreach($pivotCols as $row=>$pivotCol)$v[$pivotCol]=-$a[$row][$freeCol];
            $max=0.0;foreach($matrix as $row){$sum=0.0;foreach($row as $j=>$value)$sum+=(float)$value*$v[$j];$max=max($max,abs($sum));}
            $kernel[]=['free_parameter_index'=>$freeCol,'coefficients'=>$v,'residual_max_abs'=>$max];
        }
        return ['rank'=>count($pivotCols),'pivot_columns'=>$pivotCols,'dependent_columns'=>$free,'kernel_basis'=>$kernel,'effective_tolerance'=>$tol,'matrix_scale'=>$scale];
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
    private function report(string $status,array $issues,?array $result):array
    {
        return ['schema_id'=>'ithink.covariance-parameter-identifiability-report','schema_version'=>'1.0.0','analyzer_version'=>self::VERSION,'status'=>$status,'issue_count'=>count($issues),'issues'=>$issues,'result'=>$result];
    }
}
);
        if($issues!==[])return $this->report('INVALID_INPUT',$issues,null);
        if($parameterMatrices===[])return $this->report('INVALID_INPUT',[['code'=>'NO_COVARIANCE_PARAMETERS_DECLARED','path'=>'$']],null);

        $parameterIds=array_keys($parameterMatrices);sort($parameterIds,SORT_STRING);
        $m=count($parameterIds);$basisMatrices=[];$rows=[];
        foreach($parameterIds as $pid)$basisMatrices[$pid]=$parameterMatrices[$pid];
        for($r=0;$r<$n;$r++)for($c=$r;$c<$n;$c++){
            $row=[];foreach($parameterIds as $pid)$row[]=$basisMatrices[$pid][$r][$c];
            $rows[]=$row;
        }
        $rank=$this->rankAndKernel($rows,$absTol,$relTol);
        $identifiable=$rank['rank']===$m;
        $parameterReports=[];
        foreach($parameterIds as $pid)$parameterReports[]=['parameter_id'=>$pid,'contributing_components'=>$parameterOrigins[$pid]];
        $status=$identifiable?'LINEAR_COVARIANCE_MAP_IDENTIFIABLE':'LINEAR_COVARIANCE_MAP_NON_IDENTIFIABLE';
        return $this->report($status,[],[
            'observation_count'=>$n,
            'parameter_ids'=>$parameterIds,
            'parameter_count'=>$m,
            'symmetric_covariance_entry_count'=>count($rows),
            'covariance_basis_matrix'=>['row_semantics'=>'UPPER_TRIANGLE_OBSERVATION_COVARIANCE_ENTRIES','column_semantics'=>'COVARIANCE_PARAMETERS','values'=>$rows],
            'rank'=>$rank['rank'],'nullity'=>$m-$rank['rank'],'full_column_rank'=>$identifiable,
            'pivot_parameter_indices'=>$rank['pivot_columns'],
            'dependent_parameter_indices'=>$rank['dependent_columns'],
            'non_identifiability_witnesses'=>$rank['kernel_basis'],
            'effective_tolerance'=>$rank['effective_tolerance'],'matrix_scale'=>$rank['matrix_scale'],
            'parameter_reports'=>$parameterReports,
            'parameter_space_type'=>'OPEN_SUBSET_OF_R_P',
            'identifiability_scope'=>'GLOBAL_INJECTIVITY_OF_DECLARED_LINEAR_COVARIANCE_MAP',
            'covariance_parameter_identifiable'=>$identifiable,
            'positive_semidefinite_feasibility_evaluated'=>false,
            'nonlinear_parameterization_evaluated'=>false,
            'local_jacobian_identifiability_evaluated'=>false,
            'model_fitted'=>false,'parameters_estimated'=>false,
            'scientific_validity_established'=>false,'analysis_authorized'=>false,
            'human_statistical_review_required'=>true,
            'method'=>'UPPER_TRIANGLE_VECTORISATION_AND_PARTIAL_PIVOT_GAUSSIAN_ELIMINATION',
            'absolute_tolerance'=>$absTol,'relative_tolerance'=>$relTol,
            'numerical_rank_is_tolerance_dependent'=>true,
            'source_design_matrix_report_schema'=>$designMatrixReport['schema_id'],
            'source_analyzer_version'=>$designMatrixReport['analyzer_version']??null,
            'parameterization_fingerprint'=>hash('sha256',$this->canonicalJson([$parameterIds,$basisMatrices,$absTol,$relTol]))
        ]);
    }

    private function validateSquareMatrix(array $matrix,int $size,array &$issues,string $path,float $absTol,float $relTol):?array
    {
        if(count($matrix)!==$size){$this->issue($issues,'MATRIX_DIMENSION_MISMATCH',$path);return null;}
        $out=[];$scale=0.0;
        foreach($matrix as $i=>$row){
            if(!is_array($row)||!array_is_list($row)||count($row)!==$size){$this->issue($issues,'MATRIX_ROW_SHAPE_INVALID',$path.'.'.$i);return null;}
            $values=[];
            foreach($row as $j=>$value){
                if((!is_int($value)&&!is_float($value))||!is_finite((float)$value)){$this->issue($issues,'MATRIX_ENTRY_INVALID',$path.'.'.$i.'.'.$j);return null;}
                $values[]=(float)$value;$scale=max($scale,abs((float)$value));
            }
            $out[]=$values;
        }
        $tol=$absTol+$relTol*$scale;
        for($i=0;$i<$size;$i++)for($j=$i+1;$j<$size;$j++)
            if(abs($out[$i][$j]-$out[$j][$i])>$tol)$this->issue($issues,'MATRIX_NOT_SYMMETRIC',$path.'.'.$i.'.'.$j);
        if(count(array_filter($issues,fn($v)=>$v['severity']==='ERROR'))>0)return null;
        return $out;
    }

    private function sandwich(array $z,array $k):array
    {
        $n=count($z);$q=count($k);$out=array_fill(0,$n,array_fill(0,$n,0.0));
        for($i=0;$i<$n;$i++)for($j=0;$j<$n;$j++){
            $sum=0.0;for($a=0;$a<$q;$a++)for($b=0;$b<$q;$b++)$sum+=(float)$z[$i][$a]*$k[$a][$b]*(float)$z[$j][$b];
            $out[$i][$j]=$sum;
        }
        return $out;
    }

    private function accumulate(array &$target,string $parameterId,array $matrix,int $n):void
    {
        if(!isset($target[$parameterId]))$target[$parameterId]=array_fill(0,$n,array_fill(0,$n,0.0));
        for($i=0;$i<$n;$i++)for($j=0;$j<$n;$j++)$target[$parameterId][$i][$j]+=$matrix[$i][$j];
    }

    private function rankAndKernel(array $matrix,float $absTol,float $relTol):array
    {
        $m=count($matrix);$n=$m>0?count($matrix[0]):0;$scale=0.0;
        foreach($matrix as $row)foreach($row as $v)$scale=max($scale,abs((float)$v));
        if($n===0)return ['rank'=>0,'pivot_columns'=>[],'dependent_columns'=>[],'kernel_basis'=>[],'effective_tolerance'=>$absTol,'matrix_scale'=>$scale];
        if($scale<=$absTol){
            $kernel=[];for($j=0;$j<$n;$j++){$v=array_fill(0,$n,0.0);$v[$j]=1.0;$kernel[]=['free_parameter_index'=>$j,'coefficients'=>$v,'residual_max_abs'=>0.0];}
            return ['rank'=>0,'pivot_columns'=>[],'dependent_columns'=>range(0,$n-1),'kernel_basis'=>$kernel,'effective_tolerance'=>$absTol,'matrix_scale'=>$scale];
        }
        $a=[];foreach($matrix as $row)$a[]=array_map(fn($v)=>(float)$v/$scale,$row);
        $tol=$absTol/$scale+$relTol;$pivotCols=[];$pivotRow=0;
        for($col=0;$col<$n&&$pivotRow<$m;$col++){
            $best=$pivotRow;$bestAbs=abs($a[$best][$col]);
            for($r=$pivotRow+1;$r<$m;$r++)if(abs($a[$r][$col])>$bestAbs){$best=$r;$bestAbs=abs($a[$r][$col]);}
            if($bestAbs<=$tol)continue;
            if($best!==$pivotRow){$tmp=$a[$best];$a[$best]=$a[$pivotRow];$a[$pivotRow]=$tmp;}
            $pivot=$a[$pivotRow][$col];for($j=$col;$j<$n;$j++)$a[$pivotRow][$j]/=$pivot;
            for($r=0;$r<$m;$r++)if($r!==$pivotRow){$factor=$a[$r][$col];if(abs($factor)>$tol)for($j=$col;$j<$n;$j++)$a[$r][$j]-=$factor*$a[$pivotRow][$j];}
            $pivotCols[]=$col;$pivotRow++;
        }
        $free=array_values(array_diff(range(0,$n-1),$pivotCols));$kernel=[];
        foreach($free as $freeCol){
            $v=array_fill(0,$n,0.0);$v[$freeCol]=1.0;
            foreach($pivotCols as $row=>$pivotCol)$v[$pivotCol]=-$a[$row][$freeCol];
            $max=0.0;foreach($matrix as $row){$sum=0.0;foreach($row as $j=>$value)$sum+=(float)$value*$v[$j];$max=max($max,abs($sum));}
            $kernel[]=['free_parameter_index'=>$freeCol,'coefficients'=>$v,'residual_max_abs'=>$max];
        }
        return ['rank'=>count($pivotCols),'pivot_columns'=>$pivotCols,'dependent_columns'=>$free,'kernel_basis'=>$kernel,'effective_tolerance'=>$tol,'matrix_scale'=>$scale];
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
    private function report(string $status,array $issues,?array $result):array
    {
        return ['schema_id'=>'ithink.covariance-parameter-identifiability-report','schema_version'=>'1.0.0','analyzer_version'=>self::VERSION,'status'=>$status,'issue_count'=>count($issues),'issues'=>$issues,'result'=>$result];
    }
}
