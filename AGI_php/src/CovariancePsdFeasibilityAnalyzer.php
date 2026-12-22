<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.38 — checks PSD/PD feasibility of explicitly supplied symmetric
 * covariance matrices or affine covariance evaluations. No fitting occurs.
 */
final class CovariancePsdFeasibilityAnalyzer
{
    public const VERSION = 'AL-186.38-PHP-0.1.0';

    public function analyze(array $candidates, array $options = []): array
    {
        try { $this->canonicalJson([$candidates,$options]); }
        catch (\Throwable) { return $this->report('INVALID_INPUT',[['code'=>'INPUT_NOT_JSON_SERIALIZABLE','path'=>'$']],[]); }

        $issues=[];
        if(!array_is_list($candidates))$this->issue($issues,'CANDIDATES_MUST_BE_LIST','candidates');
        $absTol=$options['absolute_tolerance']??1.0e-12;
        $relTol=$options['relative_tolerance']??1.0e-10;
        $maxIterations=$options['maximum_jacobi_rotations']??null;
        if((!is_int($absTol)&&!is_float($absTol))||!is_finite((float)$absTol)||(float)$absTol<0)$this->issue($issues,'ABSOLUTE_TOLERANCE_INVALID','options.absolute_tolerance');
        if((!is_int($relTol)&&!is_float($relTol))||!is_finite((float)$relTol)||(float)$relTol<0)$this->issue($issues,'RELATIVE_TOLERANCE_INVALID','options.relative_tolerance');
        if($maxIterations!==null&&(!is_int($maxIterations)||$maxIterations<1))$this->issue($issues,'MAXIMUM_ROTATIONS_INVALID','options.maximum_jacobi_rotations');
        $absTol=(float)$absTol;$relTol=(float)$relTol;
        if($issues!==[])return $this->report('INVALID_INPUT',$issues,[]);
        $reports=[];$seen=[];
        foreach($candidates as $index=>$candidate){
            $path='candidates.'.$index;
            if(!is_array($candidate)||!is_string($candidate['matrix_id']??null)||$candidate['matrix_id']===''){
                $this->issue($issues,'MATRIX_DECLARATION_INVALID',$path);continue;
            }
            $id=$candidate['matrix_id'];
            if(isset($seen[$id])){$this->issue($issues,'MATRIX_ID_DUPLICATE',$path.'.matrix_id');continue;}
            $seen[$id]=true;
            $matrix=$candidate['matrix']??null;
            $parameterValues=null;$construction='DIRECT_MATRIX';
            if(isset($candidate['basis_matrices'])){
                $construction='AFFINE_PARAMETER_EVALUATION';
                $basis=$candidate['basis_matrices'];
                $parameterValues=$candidate['parameter_values']??null;
                if(!is_array($basis)||!array_is_list($basis)||$basis===[]||!is_array($parameterValues)||$parameterValues===[]){
                    $this->issue($issues,'AFFINE_DECLARATION_INVALID',$path);continue;
                }
                $matrix=$this->evaluateAffine($basis,$parameterValues,$issues,$path);
            }
            if(!is_array($matrix)||!array_is_list($matrix)||$matrix===[]){
                $this->issue($issues,'MATRIX_MUST_BE_NONEMPTY_LIST',$path.'.matrix');continue;
            }
            $n=count($matrix);$values=[];$valid=true;$scale=0.0;
            foreach($matrix as $i=>$row){
                if(!is_array($row)||!array_is_list($row)||count($row)!==$n){
                    $this->issue($issues,'MATRIX_NOT_SQUARE',$path.'.matrix.'.$i);$valid=false;continue;
                }
                $out=[];
                foreach($row as $j=>$value){
                    if((!is_int($value)&&!is_float($value))||!is_finite((float)$value)){
                        $this->issue($issues,'MATRIX_ENTRY_NOT_FINITE_NUMBER',$path.'.matrix.'.$i.'.'.$j);$valid=false;$out[]=0.0;continue;
                    }
                    $v=(float)$value;$out[]=$v;$scale=max($scale,abs($v));
                }
                $values[]=$out;
            }
            if(!$valid||count($values)!==$n)continue;
            $symmetryTolerance=$absTol+$relTol*$scale;$maxAsymmetry=0.0;
            for($i=0;$i<$n;$i++)for($j=$i+1;$j<$n;$j++)$maxAsymmetry=max($maxAsymmetry,abs($values[$i][$j]-$values[$j][$i]));
            if($maxAsymmetry>$symmetryTolerance){
                $reports[]=['matrix_id'=>$id,'status'=>'NOT_SYMMETRIC','dimension'=>$n,'maximum_asymmetry'=>$maxAsymmetry,'symmetry_tolerance'=>$symmetryTolerance,'eigenanalysis_performed'=>false,'psd_feasible'=>false,'positive_definite'=>false,'source_construction'=>$construction,'parameter_values'=>$parameterValues];
                continue;
            }
            // Symmetrize only round-off-sized input asymmetry; preserve the original matrix in the report.
            $symmetric=$values;
            for($i=0;$i<$n;$i++)for($j=$i+1;$j<$n;$j++)$symmetric[$i][$j]=$symmetric[$j][$i]=0.5*($values[$i][$j]+$values[$j][$i]);
            $eigen=$this->jacobi($symmetric,$maxIterations??max(50,20*$n*$n),$absTol,$relTol);
            if(!$eigen['converged']){
                $reports[]=['matrix_id'=>$id,'status'=>'EIGENANALYSIS_NOT_CONVERGED','dimension'=>$n,'maximum_asymmetry'=>$maxAsymmetry,'symmetry_tolerance'=>$symmetryTolerance,'eigenanalysis_performed'=>true,'jacobi_rotations'=>$eigen['rotations'],'off_diagonal_residual'=>$eigen['off_diagonal_residual'],'convergence_tolerance'=>$eigen['convergence_tolerance'],'psd_feasible'=>null,'positive_definite'=>null,'source_construction'=>$construction,'parameter_values'=>$parameterValues];
                continue;
            }
            $pairs=[];
            foreach($eigen['eigenvalues'] as $i=>$lambda)$pairs[]=['eigenvalue'=>$lambda,'eigenvector'=>$this->column($eigen['eigenvectors'],$i),'original_index'=>$i];
            usort($pairs,fn($a,$b)=>$a['eigenvalue']<=>$b['eigenvalue']);
            $eigenvalues=array_column($pairs,'eigenvalue');
            $min=$eigenvalues[0];$max=$eigenvalues[count($eigenvalues)-1];$spectralScale=max(abs($min),abs($max));
            $classificationTolerance=$absTol+$relTol*$spectralScale;
            $negative=[];$nearZero=[];$positive=[];
            foreach($pairs as $pair){
                if($pair['eigenvalue'] < -$classificationTolerance)$negative[]=$pair;
                elseif($pair['eigenvalue'] <= $classificationTolerance)$nearZero[]=$pair;
                else $positive[]=$pair;
            }
            if($negative!==[])$status='INDEFINITE';
            elseif($nearZero!==[])$status='POSITIVE_SEMIDEFINITE_SINGULAR_OR_BOUNDARY';
            else $status='POSITIVE_DEFINITE';
            $witnesses=[];
            foreach($negative as $pair){
                $v=$pair['eigenvector'];$quadratic=$this->quadratic($values,$v);
                $witnesses[]=['eigenvalue'=>$pair['eigenvalue'],'eigenvector'=>$v,'quadratic_form_on_original_matrix'=>$quadratic,'negative_direction_confirmed'=>$quadratic < -$classificationTolerance];
            }
            $reports[]=[
                'matrix_id'=>$id,'status'=>$status,'dimension'=>$n,
                'matrix'=>$values,'symmetric_matrix_used'=>$symmetric,
                'maximum_asymmetry'=>$maxAsymmetry,'symmetry_tolerance'=>$symmetryTolerance,
                'eigenvalues_ascending'=>$eigenvalues,'minimum_eigenvalue'=>$min,'maximum_eigenvalue'=>$max,
                'classification_tolerance'=>$classificationTolerance,
                'negative_eigenvalue_count'=>count($negative),'near_zero_eigenvalue_count'=>count($nearZero),'positive_eigenvalue_count'=>count($positive),
                'negative_direction_witnesses'=>$witnesses,
                'psd_feasible'=>count($negative)===0,'positive_definite'=>count($negative)===0&&count($nearZero)===0,
                'rank_estimate'=>count($positive)+count($negative),
                'nullity_estimate'=>count($nearZero),
                'eigenanalysis_performed'=>true,'eigenanalysis_method'=>'SYMMETRIC_JACOBI_ROTATION',
                'jacobi_rotations'=>$eigen['rotations'],'off_diagonal_residual'=>$eigen['off_diagonal_residual'],
                'convergence_tolerance'=>$eigen['convergence_tolerance'],
                'source_construction'=>$construction,'parameter_values'=>$parameterValues
            ];
        }
        if($issues!==[])return $this->report('INVALID_INPUT',$issues,$reports);
        $statuses=array_column($reports,'status');
        $overall=$reports===[]?'NO_CANDIDATES':(in_array('INDEFINITE',$statuses,true)?'ONE_OR_MORE_MATRICES_INDEFINITE':(in_array('NOT_SYMMETRIC',$statuses,true)?'ONE_OR_MORE_MATRICES_NOT_SYMMETRIC':(in_array('EIGENANALYSIS_NOT_CONVERGED',$statuses,true)?'ONE_OR_MORE_ANALYSES_NOT_CONVERGED':(in_array('POSITIVE_SEMIDEFINITE_SINGULAR_OR_BOUNDARY',$statuses,true)?'ALL_MATRICES_PSD_BUT_BOUNDARY_OR_SINGULAR':'ALL_MATRICES_POSITIVE_DEFINITE'))));
        return $this->report($overall,[],$reports);
    }

    private function evaluateAffine(array $basis,array $parameters,array &$issues,string $path):?array
    {
        $n=null;$sum=null;$seen=[];
        foreach($basis as $i=>$entry){
            $ep=$path.'.basis_matrices.'.$i;
            if(!is_array($entry)||!is_string($entry['parameter_id']??null)||$entry['parameter_id']===''||!is_array($entry['matrix']??null)||!array_is_list($entry['matrix'])){
                $this->issue($issues,'AFFINE_BASIS_INVALID',$ep);continue;
            }
            $pid=$entry['parameter_id'];
            if(isset($seen[$pid])){$this->issue($issues,'AFFINE_PARAMETER_DUPLICATE',$ep.'.parameter_id');continue;}
            $seen[$pid]=true;
            if(!array_key_exists($pid,$parameters)||(!is_int($parameters[$pid])&&!is_float($parameters[$pid]))||!is_finite((float)$parameters[$pid])){
                $this->issue($issues,'AFFINE_PARAMETER_VALUE_INVALID',$path.'.parameter_values.'.$pid);continue;
            }
            $matrix=$entry['matrix'];$dimension=count($matrix);
            if($n===null){$n=$dimension;$sum=array_fill(0,$n,array_fill(0,$n,0.0));}
            if($dimension!==$n){$this->issue($issues,'AFFINE_BASIS_DIMENSION_MISMATCH',$ep);continue;}
            foreach($matrix as $r=>$row){
                if(!is_array($row)||!array_is_list($row)||count($row)!==$n){$this->issue($issues,'AFFINE_BASIS_NOT_SQUARE',$ep.'.matrix.'.$r);continue;}
                foreach($row as $c=>$value){
                    if((!is_int($value)&&!is_float($value))||!is_finite((float)$value)){$this->issue($issues,'AFFINE_BASIS_ENTRY_INVALID',$ep.'.matrix.'.$r.'.'.$c);continue;}
                    $sum[$r][$c]+=(float)$parameters[$pid]*(float)$value;
                    if(!is_finite($sum[$r][$c]))$this->issue($issues,'AFFINE_EVALUATION_NON_FINITE',$ep);
                }
            }
        }
        foreach($parameters as $pid=>$value)if(!isset($seen[$pid]))$this->issue($issues,'AFFINE_PARAMETER_WITHOUT_BASIS',$path.'.parameter_values.'.$pid);
        return $sum;
    }

    /** Symmetric Jacobi eigensolver; deterministic largest-off-diagonal pivot. */
    private function jacobi(array $a,int $maximumRotations,float $absTol,float $relTol):array
    {
        $n=count($a);$v=array_fill(0,$n,array_fill(0,$n,0.0));
        for($i=0;$i<$n;$i++)$v[$i][$i]=1.0;
        $scale=0.0;foreach($a as $row)foreach($row as $value)$scale=max($scale,abs($value));
        $tol=$absTol+$relTol*$scale;$rotations=0;$residual=$this->offDiagonalMaximum($a);
        while($residual>$tol&&$rotations<$maximumRotations){
            $p=0;$q=0;$largest=0.0;
            for($i=0;$i<$n;$i++)for($j=$i+1;$j<$n;$j++)if(abs($a[$i][$j])>$largest){$largest=abs($a[$i][$j]);$p=$i;$q=$j;}
            if($largest<=$tol)break;
            $app=$a[$p][$p];$aqq=$a[$q][$q];$apq=$a[$p][$q];
            $tau=($aqq-$app)/(2.0*$apq);
            $t=($tau>=0?1.0:-1.0)/(abs($tau)+sqrt(1.0+$tau*$tau));
            $c=1.0/sqrt(1.0+$t*$t);$s=$t*$c;
            for($k=0;$k<$n;$k++)if($k!==$p&&$k!==$q){
                $akp=$a[$k][$p];$akq=$a[$k][$q];
                $a[$k][$p]=$a[$p][$k]=$c*$akp-$s*$akq;
                $a[$k][$q]=$a[$q][$k]=$s*$akp+$c*$akq;
            }
            $a[$p][$p]=$app-$t*$apq;$a[$q][$q]=$aqq+$t*$apq;$a[$p][$q]=$a[$q][$p]=0.0;
            for($k=0;$k<$n;$k++){$vkp=$v[$k][$p];$vkq=$v[$k][$q];$v[$k][$p]=$c*$vkp-$s*$vkq;$v[$k][$q]=$s*$vkp+$c*$vkq;}
            $rotations++;$residual=$this->offDiagonalMaximum($a);
        }
        $finite=true;
        foreach($a as $row)foreach($row as $value)if(!is_finite((float)$value))$finite=false;
        foreach($v as $row)foreach($row as $value)if(!is_finite((float)$value))$finite=false;
        $eigenvalues=array_map(fn($i)=>$a[$i][$i],range(0,$n-1));
        foreach($eigenvalues as $value)if(!is_finite((float)$value))$finite=false;
        $converged=$finite&&$residual<=$tol;
        return ['converged'=>$converged,'eigenvalues'=>$eigenvalues,'eigenvectors'=>$v,'rotations'=>$rotations,'off_diagonal_residual'=>$finite?$residual:INF,'convergence_tolerance'=>$tol];
    }

    private function offDiagonalMaximum(array $a):float
    {
        $n=count($a);$maximum=0.0;
        for($i=0;$i<$n;$i++)for($j=$i+1;$j<$n;$j++)$maximum=max($maximum,abs($a[$i][$j]));
        return $maximum;
    }
    private function column(array $matrix,int $column):array
    {
        $out=[];foreach($matrix as $row)$out[]=$row[$column];return $out;
    }
    private function quadratic(array $matrix,array $vector):float
    {
        $sum=0.0;$n=count($vector);
        for($i=0;$i<$n;$i++)for($j=0;$j<$n;$j++)$sum+=$vector[$i]*$matrix[$i][$j]*$vector[$j];
        return $sum;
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
        return ['schema_id'=>'ithink.covariance-psd-feasibility-report','schema_version'=>'1.0.0','analyzer_version'=>self::VERSION,'status'=>$status,'issue_count'=>count($issues),'issues'=>$issues,'results'=>$results,'model_fitted'=>false,'parameters_estimated'=>false,'matrix_repaired'=>false,'analysis_authorized'=>false,'human_statistical_review_required'=>true];
    }
}
