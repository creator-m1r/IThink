<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.36 — constructs observation-level X/Z matrices and performs
 * tolerance-declared numerical rank and contrast estimability checks.
 * It does not fit a model or claim covariance-parameter identifiability.
 */
final class DesignMatrixRankEstimabilityAnalyzer
{
    public const VERSION = 'AL-186.36-PHP-0.1.0';

    public function analyze(
        array $observations,
        array $factors,
        array $fixedTerms,
        array $randomTerms = [],
        array $contrasts = [],
        array $options = []
    ): array {
        try { $this->canonicalJson([$observations,$factors,$fixedTerms,$randomTerms,$contrasts,$options]); }
        catch (\Throwable) { return $this->report('INVALID_INPUT',[['code'=>'INPUT_NOT_JSON_SERIALIZABLE','path'=>'input']],null); }

        $issues=[];
        if(!array_is_list($observations)||$observations===[])$this->issue($issues,'ERROR','OBSERVATIONS_REQUIRED','observations');
        if(!array_is_list($factors))$this->issue($issues,'ERROR','FACTORS_MUST_BE_LIST','factors');
        if(!array_is_list($fixedTerms))$this->issue($issues,'ERROR','FIXED_TERMS_MUST_BE_LIST','fixed_terms');
        if(!array_is_list($randomTerms))$this->issue($issues,'ERROR','RANDOM_TERMS_MUST_BE_LIST','random_terms');
        if(!array_is_list($contrasts))$this->issue($issues,'ERROR','CONTRASTS_MUST_BE_LIST','contrasts');
        $absTol=$options['absolute_tolerance']??1.0e-12;
        $relTol=$options['relative_tolerance']??1.0e-10;
        $combinationLimit=$options['maximum_combinations_per_term']??10000;
        if(!is_int($combinationLimit)||$combinationLimit<1)$this->issue($issues,'ERROR','COMBINATION_LIMIT_INVALID','options.maximum_combinations_per_term');
        if(!is_int($absTol)&&!is_float($absTol))$this->issue($issues,'ERROR','ABSOLUTE_TOLERANCE_INVALID','options.absolute_tolerance');
        if(!is_int($relTol)&&!is_float($relTol))$this->issue($issues,'ERROR','RELATIVE_TOLERANCE_INVALID','options.relative_tolerance');
        if((is_int($absTol)||is_float($absTol))&&(!is_finite((float)$absTol)||(float)$absTol<0))$this->issue($issues,'ERROR','ABSOLUTE_TOLERANCE_INVALID','options.absolute_tolerance');
        if((is_int($relTol)||is_float($relTol))&&(!is_finite((float)$relTol)||(float)$relTol<0))$this->issue($issues,'ERROR','RELATIVE_TOLERANCE_INVALID','options.relative_tolerance');
        if($issues!==[])return $this->report('INVALID_INPUT',$issues,null);
        $absTol=(float)$absTol;$relTol=(float)$relTol;

        $factorMap=[];
        foreach($factors as $i=>$factor){
            $path='factors.'.$i;
            if(!is_array($factor)||!is_string($factor['factor_id']??null)||trim($factor['factor_id'])===''){$this->issue($issues,'ERROR','FACTOR_RECORD_INVALID',$path);continue;}
            $id=$factor['factor_id'];
            if(isset($factorMap[$id]))$this->issue($issues,'ERROR','FACTOR_ID_DUPLICATE',$path.'.factor_id');
            if(!in_array($factor['type']??null,['NUMERIC','CATEGORICAL'],true))$this->issue($issues,'ERROR','FACTOR_TYPE_INVALID',$path.'.type');
            if(($factor['type']??null)==='CATEGORICAL'){
                $levels=$factor['levels']??null;
                if(!is_array($levels)||!array_is_list($levels)||count($levels)<2)$this->issue($issues,'ERROR','CATEGORICAL_LEVELS_INVALID',$path.'.levels');
                elseif(count(array_unique(array_map(fn($v)=>$this->typedKey($v),$levels)))!==count($levels))$this->issue($issues,'ERROR','CATEGORICAL_LEVEL_DUPLICATE',$path.'.levels');
                if(!in_array($factor['coding']??'TREATMENT',['TREATMENT','SUM','ONE_HOT'],true))$this->issue($issues,'ERROR','CONTRAST_CODING_UNSUPPORTED',$path.'.coding');
                if(($factor['coding']??'TREATMENT')==='TREATMENT'&&!in_array($factor['reference_level']??($levels[0]??null),$levels??[],true))$this->issue($issues,'ERROR','REFERENCE_LEVEL_UNKNOWN',$path.'.reference_level');
            }
            $factorMap[$id]=$factor;
        }
        $observationIds=[];
        foreach($observations as $i=>$row){
            if(!is_array($row)||!is_string($row['observation_id']??null)||trim($row['observation_id'])===''){$this->issue($issues,'ERROR','OBSERVATION_INVALID','observations.'.$i);continue;}
            if(isset($observationIds[$row['observation_id']]))$this->issue($issues,'ERROR','OBSERVATION_ID_DUPLICATE','observations.'.$i.'.observation_id');
            $observationIds[$row['observation_id']]=true;
            if(!is_array($row['factor_values']??null))$this->issue($issues,'ERROR','FACTOR_VALUES_REQUIRED','observations.'.$i.'.factor_values');
            else foreach($factorMap as $id=>$factor){
                if(!array_key_exists($id,$row['factor_values'])){$this->issue($issues,'ERROR','OBSERVATION_FACTOR_VALUE_MISSING','observations.'.$i.'.factor_values.'.$id);continue;}
                $value=$row['factor_values'][$id];
                if(($factor['type']??null)==='NUMERIC'&&(!is_int($value)&&!is_float($value)||!is_finite((float)$value)))$this->issue($issues,'ERROR','NUMERIC_FACTOR_VALUE_INVALID','observations.'.$i.'.factor_values.'.$id);
                if(($factor['type']??null)==='CATEGORICAL'&&!in_array($value,$factor['levels']??[],true))$this->issue($issues,'ERROR','CATEGORICAL_FACTOR_LEVEL_UNKNOWN','observations.'.$i.'.factor_values.'.$id);
            }
        }
        $fixedIds=[];
        foreach($fixedTerms as $i=>$term){
            if(!is_array($term)||!is_string($term['term_id']??null)||!is_array($term['factor_ids']??null)||!array_is_list($term['factor_ids'])){$this->issue($issues,'ERROR','FIXED_TERM_INVALID','fixed_terms.'.$i);continue;}
            if(isset($fixedIds[$term['term_id']]))$this->issue($issues,'ERROR','FIXED_TERM_ID_DUPLICATE','fixed_terms.'.$i.'.term_id');
            $fixedIds[$term['term_id']]=true;
            if(count($term['factor_ids'])<1)$this->issue($issues,'ERROR','FIXED_TERM_REQUIRES_FACTOR','fixed_terms.'.$i.'.factor_ids');
            foreach($term['factor_ids'] as $id)if(!isset($factorMap[$id]))$this->issue($issues,'ERROR','FIXED_TERM_FACTOR_UNKNOWN','fixed_terms.'.$i.'.factor_ids');
        }
        if($issues!==[])return $this->report('INVALID_INPUT',$issues,null);

        $x=[];$xColumns=[];
        if(($options['include_intercept']??true)===true){$xColumns[]='(Intercept)';foreach($observations as $_)$x[count($x)][] = 1.0;}
        foreach($fixedTerms as $term){
            $base=[];
            foreach($term['factor_ids'] as $factorId){
                $factor=$factorMap[$factorId];$columns=$this->factorColumns($factorId,$factor,$observations);
                $base[$factorId]=$columns;
            }
            $products=[['label'=>'','values'=>array_fill(0,count($observations),1.0)]];
            foreach($term['factor_ids'] as $factorId){
                $next=[];
                foreach($products as $product)foreach($base[$factorId] as $columnId=>$values){
                    $v=[];foreach($product['values'] as $r=>$value)$v[]=$value*$values[$r];
                    $next[]=['label'=>$product['label']===''?$columnId:$product['label'].':'.$columnId,'values'=>$v];
                }
                $products=$next;
            }
            foreach($products as $product){$xColumns[]=$term['term_id'].'['.$product['label'].']';foreach($product['values'] as $r=>$value)$x[$r][]=$value;}
        }

        $z=[];$zColumns=[];$randomTermReports=[];$randomTermIds=[];
        foreach($randomTerms as $i=>$term){
            $path='random_terms.'.$i;
            if(!is_array($term)||!is_string($term['term_id']??null)||!is_string($term['grouping_factor_id']??null)||!isset($factorMap[$term['grouping_factor_id']])||($factorMap[$term['grouping_factor_id']]['type']??null)!=='CATEGORICAL'){
                $this->issue($issues,'ERROR','RANDOM_TERM_INVALID',$path);continue;
            }
            if(isset($randomTermIds[$term['term_id']]))$this->issue($issues,'ERROR','RANDOM_TERM_ID_DUPLICATE',$path.'.term_id');
            $randomTermIds[$term['term_id']]=true;
            $groupId=$term['grouping_factor_id'];$groupLevels=$term['group_levels']??$factorMap[$groupId]['levels'];
            if(!is_array($groupLevels)||!array_is_list($groupLevels)||$groupLevels===[]){$this->issue($issues,'ERROR','RANDOM_GROUP_LEVELS_INVALID',$path.'.group_levels');continue;}
            foreach($observations as $r=>$row)if(!in_array($row['factor_values'][$groupId]??null,$groupLevels,true))$this->issue($issues,'ERROR','RANDOM_GROUP_LEVEL_UNKNOWN',$path.'.group_levels');
            $slopes=$term['slope_factor_ids']??[];
            if(!is_array($slopes)||!array_is_list($slopes)){$this->issue($issues,'ERROR','RANDOM_SLOPES_INVALID',$path.'.slope_factor_ids');continue;}
            foreach($slopes as $slopeId)if(!isset($factorMap[$slopeId]))$this->issue($issues,'ERROR','RANDOM_SLOPE_FACTOR_UNKNOWN',$path.'.slope_factor_ids');
            if(count(array_filter($issues,fn($v)=>$v['severity']==='ERROR'))>0)continue;
            $slopeColumns=[['label'=>'(Intercept)','values'=>array_fill(0,count($observations),1.0)]];
            foreach($slopes as $slopeId)foreach($this->factorColumns($slopeId,$factorMap[$slopeId],$observations) as $columnId=>$values)$slopeColumns[]=['label'=>$columnId,'values'=>$values];
            foreach($groupLevels as $groupLevel)foreach($slopeColumns as $slopeColumn){
                $columnId=$term['term_id'].'['.$this->typedKey($groupLevel).':'.$slopeColumn['label'].']';
                $zColumns[]=$columnId;
                foreach($observations as $r=>$row)$z[$r][]=(($row['factor_values'][$groupId]??null)===$groupLevel)?$slopeColumn['values'][$r]:0.0;
            }
            $randomTermReports[]=['term_id'=>$term['term_id'],'grouping_factor_id'=>$groupId,'group_levels'=>$groupLevels,'slope_factor_ids'=>$slopes];
        }
        if($issues!==[])return $this->report('INVALID_INPUT',$issues,null);
        if($x===[])$x=array_fill(0,count($observations),[]);
        if($z===[])$z=array_fill(0,count($observations),[]);

        foreach(['X'=>$x,'Z'=>$z] as $matrixId=>$matrix)foreach($matrix as $r=>$row)foreach($row as $col=>$value)if(!is_finite((float)$value))$this->issue($issues,'ERROR','MATRIX_ENTRY_NON_FINITE',$matrixId.'.'.$r.'.'.$col);
        if($issues!==[])return $this->report('INVALID_INPUT',$issues,null);
        $xRank=$this->rank($x,$absTol,$relTol);$zRank=$this->rank($z,$absTol,$relTol);
        $xDiagnostics=$this->columnDiagnostics($x,$xColumns,$absTol,$relTol);
        $zDiagnostics=$this->columnDiagnostics($z,$zColumns,$absTol,$relTol);
        $contrastReports=[];$contrastIds=[];
        foreach($contrasts as $i=>$contrast){
            if(!is_array($contrast)||!is_string($contrast['contrast_id']??null)||!is_array($contrast['coefficients']??null)||!array_is_list($contrast['coefficients'])||count($contrast['coefficients'])!==count($xColumns)){
                $this->issue($issues,'ERROR','CONTRAST_INVALID','contrasts.'.$i);continue;
            }
            if(isset($contrastIds[$contrast['contrast_id']]))$this->issue($issues,'ERROR','CONTRAST_ID_DUPLICATE','contrasts.'.$i.'.contrast_id');
            $contrastIds[$contrast['contrast_id']]=true;
            $coeff=$contrast['coefficients'];
            foreach($coeff as $v)if((!is_int($v)&&!is_float($v))||!is_finite((float)$v))$this->issue($issues,'ERROR','CONTRAST_COEFFICIENT_INVALID','contrasts.'.$i.'.coefficients');
            if(count(array_filter($issues,fn($v)=>$v['severity']==='ERROR'))>0)continue;
            $xScale=$xRank['matrix_scale']??0.0;
            $normalizedX=($xScale>$absTol)?array_map(fn($row)=>array_map(fn($v)=>(float)$v/$xScale,$row),$x):array_fill(0,count($x),array_fill(0,count($xColumns),0.0));
            $contrastScale=0.0;foreach($coeff as $value)$contrastScale=max($contrastScale,abs((float)$value));
            $normalizedContrast=$contrastScale>0?array_map(fn($v)=>(float)$v/$contrastScale,$coeff):array_map('floatval',$coeff);
            $augmented=$normalizedX;$augmented[]=$normalizedContrast;
            $augRank=$this->rank($augmented,0.0,(float)($xRank['effective_tolerance']??$relTol));
            $estimable=$augRank['rank']===$xRank['rank'];
            $contrastReports[]=['contrast_id'=>$contrast['contrast_id'],'coefficients'=>$coeff,'estimable'=>$estimable,'reason'=>$estimable?'CONTRAST_IN_ROW_SPACE_OF_X':'CONTRAST_NOT_IN_ROW_SPACE_OF_X','rank_x'=>$xRank['rank'],'rank_augmented'=>$augRank['rank']];
        }
        if($issues!==[])return $this->report('INVALID_INPUT',$issues,null);

        $combinationDiagnostics=$this->missingCombinationDiagnostics($observations,$fixedTerms,$factorMap,$combinationLimit);
        $exactStructural=['x_zero_columns'=>$xDiagnostics['zero_columns'],'x_duplicate_columns'=>$xDiagnostics['duplicate_columns'],'z_zero_columns'=>$zDiagnostics['zero_columns'],'z_duplicate_columns'=>$zDiagnostics['duplicate_columns']];
        $xFull=$xRank['rank']===count($xColumns);
        $zFull=$zRank['rank']===count($zColumns);
        $status=(!$xFull||!$zFull)?'RANK_DEFICIENT': 'MATRICES_FULL_COLUMN_RANK';
        return $this->report($status,[],[
            'observation_count'=>count($observations),
            'fixed_matrix'=>['matrix_id'=>'X','row_count'=>count($x),'column_count'=>count($xColumns),'column_ids'=>$xColumns,'values'=>$x,'rank'=>$xRank['rank'],'nullity'=>count($xColumns)-$xRank['rank'],'full_column_rank'=>$xFull,'pivot_column_indices'=>$xRank['pivot_columns'],'dependent_column_indices'=>$xRank['dependent_columns'],'dependency_witnesses'=>$xRank['dependency_witnesses'],'diagnostics'=>$xDiagnostics],
            'random_matrix'=>['matrix_id'=>'Z','row_count'=>count($z),'column_count'=>count($zColumns),'column_ids'=>$zColumns,'values'=>$z,'rank'=>$zRank['rank'],'nullity'=>count($zColumns)-$zRank['rank'],'full_column_rank'=>$zFull,'pivot_column_indices'=>$zRank['pivot_columns'],'dependent_column_indices'=>$zRank['dependent_columns'],'dependency_witnesses'=>$zRank['dependency_witnesses'],'diagnostics'=>$zDiagnostics],
            'contrasts'=>$contrastReports,
            'random_terms'=>$randomTermReports,
            'factor_combination_diagnostics'=>$combinationDiagnostics,
            'exact_structural_checks'=>$exactStructural,
            'rank_method'=>'PARTIAL_PIVOT_GAUSSIAN_ELIMINATION',
            'absolute_tolerance'=>$absTol,'relative_tolerance'=>$relTol,
            'numerical_rank_is_tolerance_dependent'=>true,
            'covariance_parameter_identifiability_evaluated'=>false,
            'model_fitted'=>false,'variance_components_estimated'=>false,
            'scientific_validity_established'=>false,'analysis_authorized'=>false,
            'human_statistical_review_required'=>true
        ]);
    }



    private function combinationResidual(array $matrix,array $pivotCols,int $dependentCol,array $coeff):float
    {
        $max=0.0;
        foreach($matrix as $row=>$values){
            $predicted=0.0;foreach($pivotCols as $k=>$pivotCol)$predicted+=(float)$values[$pivotCol]*$coeff[$k];
            $max=max($max,abs($predicted-(float)$values[$dependentCol]));
        }
        return $max;
    }

    private function missingCombinationDiagnostics(array $observations,array $terms,array $factorMap,int $limit):array
    {
        $reports=[];
        foreach($terms as $term){
            $ids=$term['factor_ids'];$categorical=[];
            foreach($ids as $id){
                if(($factorMap[$id]['type']??null)!=='CATEGORICAL')continue;
                $categorical[$id]=$factorMap[$id]['levels'];
            }
            if(count($categorical)<2){$reports[]=['term_id'=>$term['term_id'],'status'=>'NOT_APPLICABLE','reason'=>'FEWER_THAN_TWO_CATEGORICAL_FACTORS'];continue;}
            $total=1;
            foreach($categorical as $levels){if(count($levels)>0&&$total>intdiv(max(1,$limit),count($levels))){$total=$limit+1;break;}$total*=count($levels);}
            if($total>$limit){$reports[]=['term_id'=>$term['term_id'],'status'=>'NOT_EVALUATED_LIMIT_EXCEEDED','declared_combination_count'=>$total,'limit'=>$limit];continue;}
            $observed=[];
            foreach($observations as $row){
                $key=[];foreach($categorical as $id=>$_)$key[]=$this->typedKey($row['factor_values'][$id]);
                $observed[$this->canonicalJson($key)]=true;
            }
            $missing=[];$walk=function(int $index,array $selected)use(&$walk,&$missing,$categorical,$observed):void{
                if($index===count($categorical)){
                    $key=[];foreach($categorical as $id=>$_)$key[]=$this->typedKey($selected[$id]);
                    if(!isset($observed[$this->canonicalJson($key)]))$missing[]=$selected;
                    return;
                }
                $ids=array_keys($categorical);$id=$ids[$index];
                foreach($categorical[$id] as $level){$next=$selected;$next[$id]=$level;$walk($index+1,$next);}
            };
            $walk(0,[]);
            $reports[]=['term_id'=>$term['term_id'],'status'=>$missing===[]?'ALL_DECLARED_COMBINATIONS_OBSERVED':'MISSING_COMBINATIONS_DETECTED','declared_combination_count'=>$total,'observed_combination_count'=>$total-count($missing),'missing_combinations'=>$missing];
        }
        return $reports;
    }

    private function factorColumns(string $id,array $factor,array $observations):array
    {
        $out=[];$type=$factor['type'];
        if($type==='NUMERIC'){
            $values=[];foreach($observations as $row)$values[]=(float)$row['factor_values'][$id];
            return [$id=>$values];
        }
        $levels=$factor['levels'];$coding=$factor['coding']??'TREATMENT';
        if($coding==='ONE_HOT')$selected=$levels;
        elseif($coding==='SUM')$selected=array_slice($levels,0,-1);
        else {$reference=$factor['reference_level']??$levels[0];$selected=array_values(array_filter($levels,fn($v)=>$v!==$reference));}
        foreach($selected as $level){
            $values=[];foreach($observations as $row)$values[]=($coding==='SUM'&&$row['factor_values'][$id]===$levels[count($levels)-1])?-1.0:(($row['factor_values'][$id]===$level)?1.0:0.0);
            $out[$id.'='.$this->typedKey($level)]=$values;
        }
        return $out;
    }

    private function rank(array $matrix,float $absTol,float $relTol):array
    {
        $m=count($matrix);$n=$m>0?count($matrix[0]):0;
        if($m===0||$n===0)return ['rank'=>0,'pivot_columns'=>[],'dependent_columns'=>$n===0?[]:range(0,$n-1),'effective_tolerance'=>$absTol];
        $a=$matrix;$scale=0.0;foreach($a as $row)foreach($row as $v)$scale=max($scale,abs((float)$v));
        if($scale<=$absTol){$dependent=range(0,$n-1);$witnesses=[];foreach($dependent as $col)$witnesses[]=['dependent_column_index'=>$col,'dependent_column_is_approximately_linear_combination'=>true,'combination'=>[],'residual_max_abs'=>$scale];return ['rank'=>0,'pivot_columns'=>[],'dependent_columns'=>$dependent,'dependency_witnesses'=>$witnesses,'effective_tolerance'=>$absTol,'matrix_scale'=>$scale];}
        foreach($a as $r=>$row)foreach($row as $c=>$value)$a[$r][$c]=(float)$value/$scale;
        $tol=$absTol/$scale+$relTol;$pivotCols=[];$pivotRow=0;
        for($col=0;$col<$n&&$pivotRow<$m;$col++){
            $best=$pivotRow;$bestAbs=abs((float)$a[$best][$col]);
            for($r=$pivotRow+1;$r<$m;$r++)if(abs((float)$a[$r][$col])>$bestAbs){$best=$r;$bestAbs=abs((float)$a[$r][$col]);}
            if($bestAbs<=$tol)continue;
            if($best!==$pivotRow){$tmp=$a[$best];$a[$best]=$a[$pivotRow];$a[$pivotRow]=$tmp;}
            $pivot=(float)$a[$pivotRow][$col];
            for($r=$pivotRow+1;$r<$m;$r++){
                $factor=(float)$a[$r][$col]/$pivot;
                if($factor===0.0)continue;
                for($c=$col;$c<$n;$c++)$a[$r][$c]=(float)$a[$r][$c]-$factor*(float)$a[$pivotRow][$c];
            }
            $pivotCols[]=$col;$pivotRow++;
        }
        $dependent=array_values(array_diff(range(0,$n-1),$pivotCols));
        $witnesses=[];$rank=count($pivotCols);
        foreach($dependent as $dependentCol){
            $coeff=array_fill(0,$rank,0.0);
            for($k=$rank-1;$k>=0;$k--){
                $rhs=(float)$a[$k][$dependentCol];
                for($j=$k+1;$j<$rank;$j++)$rhs-=(float)$a[$k][$pivotCols[$j]]*$coeff[$j];
                $diagonal=(float)$a[$k][$pivotCols[$k]];
                $coeff[$k]=abs($diagonal)<=$tol?NAN:$rhs/$diagonal;
            }
            $terms=[];foreach($pivotCols as $k=>$pivotCol)$terms[]=['column_index'=>$pivotCol,'coefficient'=>$coeff[$k]];
            $witnesses[]=['dependent_column_index'=>$dependentCol,'dependent_column_is_approximately_linear_combination'=>true,'combination'=>$terms,'residual_max_abs'=>$this->combinationResidual($matrix,$pivotCols,$dependentCol,$coeff)];
        }
        return ['rank'=>$rank,'pivot_columns'=>$pivotCols,'dependent_columns'=>$dependent,'dependency_witnesses'=>$witnesses,'effective_tolerance'=>$tol,'matrix_scale'=>$scale];
    }

    private function columnDiagnostics(array $matrix,array $columnIds,float $absTol,float $relTol):array
    {
        $zero=[];$duplicates=[];$n=count($columnIds);
        for($c=0;$c<$n;$c++){
            $values=array_map(fn($row)=>(float)$row[$c],$matrix);$max=0.0;foreach($values as $v)$max=max($max,abs($v));
            if($max<=$absTol)$zero[]=['column_index'=>$c,'column_id'=>$columnIds[$c]];
            for($p=0;$p<$c;$p++){
                $prior=array_map(fn($row)=>(float)$row[$p],$matrix);$same=true;
                foreach($values as $r=>$v)if(abs($v-$prior[$r])>$absTol+$relTol*max(abs($v),abs($prior[$r]))){$same=false;break;}
                if($same)$duplicates[]=['column_index'=>$c,'column_id'=>$columnIds[$c],'duplicate_of_index'=>$p,'duplicate_of_column_id'=>$columnIds[$p]];
            }
        }
        return ['zero_columns'=>$zero,'duplicate_columns'=>$duplicates];
    }
    private function typedKey(mixed $value):string
    {
        return get_debug_type($value).':'.(is_scalar($value)?(string)$value:$this->canonicalJson($value));
    }
    private function issue(array &$issues,string $severity,string $code,string $path):void{$issues[]=['severity'=>$severity,'code'=>$code,'path'=>$path];}
    private function canonicalJson(mixed $value):string{return json_encode($this->canonicalize($value),JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_PRESERVE_ZERO_FRACTION|JSON_THROW_ON_ERROR);}
    private function canonicalize(mixed $value):mixed
    {
        if(!is_array($value))return $value;
        if(array_is_list($value))return array_map(fn($v)=>$this->canonicalize($v),$value);
        $keys=array_keys($value);usort($keys,fn($a,$b)=>strcmp((string)$a,(string)$b));$out=[];
        foreach($keys as $key)$out[$key]=$this->canonicalize($value[$key]);return $out;
    }
    private function report(string $status,array $issues,?array $result):array
    {
        return ['schema_id'=>'ithink.design-matrix-rank-estimability-report','schema_version'=>'1.0.0','analyzer_version'=>self::VERSION,'status'=>$status,'issue_count'=>count($issues),'issues'=>$issues,'result'=>$result];
    }
}
