<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.41 — exact rational PSD certificate using all principal minors.
 *
 * The PSD decision is exact: every principal minor must be nonnegative.
 * Positive definiteness additionally receives an exact no-pivot LDL^T factorization.
 * No floating-point arithmetic participates in validation or classification.
 */
final class ExactRationalPsdMatrixCertificate
{
    public const VERSION = 'AL-186.41-PHP-0.1.0';

    public function certify(array $input, array $options = []): array
    {
        try { return $this->certifyInternal($input, $options); }
        catch (\\OverflowException $e) { return $this->report('UNKNOWN',[['code'=>'EXACT_RATIONAL_ARITHMETIC_OVERFLOW','path'=>'
        try { $this->json([$input,$options]); }
        catch (\Throwable) { return $this->report('INVALID_INPUT',[['code'=>'INPUT_NOT_JSON_SERIALIZABLE','path'=>'$']]); }

        $matrix=$input['matrix']??null;
        $limit=$options['maximum_principal_minors']??65535;
        $issues=[];
        if(!is_array($matrix)||!array_is_list($matrix)||$matrix===[])$this->issue($issues,'MATRIX_MUST_BE_NONEMPTY_LIST','matrix');
        if(!is_int($limit)||$limit<1)$this->issue($issues,'MAXIMUM_PRINCIPAL_MINORS_INVALID','options.maximum_principal_minors');
        if($issues!==[])return $this->report('INVALID_INPUT',$issues);
        $n=count($matrix);
        if($n>PHP_INT_SIZE*8-2)return $this->report('UNKNOWN',[['code'=>'DIMENSION_BITMASK_LIMIT_EXCEEDED','path'=>'matrix']]);
        $minorCount=(1<<$n)-1;
        if($minorCount>$limit)return $this->report('UNKNOWN',[['code'=>'PRINCIPAL_MINOR_LIMIT_EXCEEDED','path'=>'options.maximum_principal_minors','required'=>$minorCount,'limit'=>$limit]]);

        $A=[];
        foreach($matrix as $i=>$row){
            if(!is_array($row)||!array_is_list($row)||count($row)!==$n){$this->issue($issues,'MATRIX_NOT_SQUARE','matrix.'.$i);continue;}
            foreach($row as $j=>$value){
                try{$A[$i][$j]=$this->parse($value);}
                catch(\Throwable){$this->issue($issues,'MATRIX_ENTRY_NOT_VALID_EXACT_RATIONAL','matrix.'.$i.'.'.$j);}
            }
        }
        if($issues!==[])return $this->report('INVALID_INPUT',$issues);

        $symmetryMismatches=[];
        for($i=0;$i<$n;$i++)for($j=$i+1;$j<$n;$j++)
            if($this->cmp($A[$i][$j],$A[$j][$i])!==0)$symmetryMismatches[]=['row'=>$i,'column'=>$j,'upper'=>$A[$i][$j],'lower'=>$A[$j][$i]];
        if($symmetryMismatches!==[])return [
            'schema_id'=>'ithink.exact-rational-psd-certificate','schema_version'=>'1.0.0',
            'analyzer_version'=>self::VERSION,'status'=>'NOT_SYMMETRIC',
            'is_symmetric_exact'=>false,'symmetry_mismatches'=>$symmetryMismatches,
            'psd'=>false,'pd'=>false,'certificate_complete'=>false,
            'matrix_repaired'=>false,'model_fitted'=>false,'analysis_authorized'=>false,
            'human_review_required'=>true
        ];

        $all=[];$negative=null;$leading=[];$positiveLeading=true;$rankLowerBound=0;
        for($mask=1;$mask<$minorCount+1;$mask++){
            $indices=[];for($i=0;$i<$n;$i++)if(($mask&(1<<$i))!==0)$indices[]=$i;
            $sub=[];foreach($indices as $i){$r=[];foreach($indices as $j)$r[]=$A[$i][$j];$sub[]=$r;}
            $det=$this->determinant($sub);
            $record=['indices'=>$indices,'order'=>count($indices),'determinant'=>$det];
            $all[]=$record;
            if(count($indices)===$maskCount=$this->leadingOrder($mask,$n)){
                if($mask===(1<<count($indices))-1){
                    $leading[]=$record;
                    if($det['numerator']<=0)$positiveLeading=false;
                }
            }
            if($det['numerator']<0&&$negative===null)$negative=$record;
            if($det['numerator']>0)$rankLowerBound=max($rankLowerBound,count($indices));
        }
        $psd=$negative===null;
        $pd=$psd&&$positiveLeading&&count($leading)===$n;
        $ldl=$pd?$this->ldlPositiveDefinite($A):null;
        return [
            'schema_id'=>'ithink.exact-rational-psd-certificate','schema_version'=>'1.0.0',
            'analyzer_version'=>self::VERSION,'status'=>$pd?'POSITIVE_DEFINITE':($psd?'POSITIVE_SEMIDEFINITE':'INDEFINITE'),
            'dimension'=>$n,'is_symmetric_exact'=>true,'symmetry_mismatches'=>[],
            'principal_minor_count_required'=>$minorCount,'principal_minor_count_checked'=>count($all),
            'principal_minors_complete'=>true,'principal_minor_certificate'=>$all,
            'negative_principal_minor_witness'=>$negative,
            'positive_definite_leading_minor_certificate'=>$leading,
            'psd'=>$psd,'pd'=>$pd,'rank_lower_bound'=>$rankLowerBound,
            'ldl_factorization'=>$ldl,
            'ldl_status'=>$pd?'EXACT_POSITIVE_DIAGONAL_LDLT':'NOT_USED_FOR_SINGULAR_OR_INDEFINITE_CASE',
            'arithmetic'=>'EXACT_REDUCED_RATIONAL_SAFE_INTEGER_INTERMEDIATES',
            'arithmetic_overflowed'=>false,'matrix_repaired'=>false,
            'model_fitted'=>false,'variance_components_estimated'=>false,
            'analysis_authorized'=>false,'human_review_required'=>true
        ];
    }

    private function leadingOrder(int $mask,int $n):int
    {
        for($k=1;$k<=$n;$k++)if($mask===(1<<$k)-1)return $k;
        return 0;
    }
    private function parse(mixed $v):array
    {
        if(is_int($v))return $this->frac($v);
        if(!is_array($v)||!isset($v['numerator'],$v['denominator'])||!is_int($v['numerator'])||!is_int($v['denominator'])||$v['denominator']===0)
            throw new \InvalidArgumentException('Invalid rational');
        return $this->frac($v['numerator'],$v['denominator']);
    }
    private function frac(int $n,int $d=1):array
    {
        if($n===PHP_INT_MIN||$d===PHP_INT_MIN||$d===0)throw new \OverflowException('Unsafe rational');
        if($d<0){$n=-$n;$d=-$d;}
        $g=$this->gcd(abs($n),$d);
        return ['numerator'=>intdiv($n,$g),'denominator'=>intdiv($d,$g)];
    }
    private function gcd(int $a,int $b):int{while($b!==0){$t=$a%$b;$a=$b;$b=$t;}return max(1,$a);}
    private function mulInt(int $a,int $b):int
    {
        if($a===0||$b===0)return 0;
        if(abs($a)>intdiv(PHP_INT_MAX,abs($b)))throw new \OverflowException('Integer multiplication overflow');
        return $a*$b;
    }
    private function addInt(int $a,int $b):int
    {
        if(($b>0&&$a>PHP_INT_MAX-$b)||($b<0&&$a<PHP_INT_MIN-$b))throw new \OverflowException('Integer addition overflow');
        $v=$a+$b;if($v===PHP_INT_MIN)throw new \OverflowException('Unsafe minimum integer');return $v;
    }
    private function add(array $a,array $b):array
    {
        $x=$this->mulInt($a['numerator'],$b['denominator']);
        $y=$this->mulInt($b['numerator'],$a['denominator']);
        return $this->frac($this->addInt($x,$y),$this->mulInt($a['denominator'],$b['denominator']));
    }
    private function neg(array $a):array{return ['numerator'=>-$a['numerator'],'denominator'=>$a['denominator']];}
    private function sub(array $a,array $b):array{return $this->add($a,$this->neg($b));}
    private function mul(array $a,array $b):array{return $this->frac($this->mulInt($a['numerator'],$b['numerator']),$this->mulInt($a['denominator'],$b['denominator']));}
    private function div(array $a,array $b):array
    {
        if($b['numerator']===0)throw new \OverflowException('Division by zero');
        return $this->frac($this->mulInt($a['numerator'],$b['denominator']),$this->mulInt($a['denominator'],$b['numerator']));
    }
    private function cmp(array $a,array $b):int
    {
        $x=$this->mulInt($a['numerator'],$b['denominator']);
        $y=$this->mulInt($b['numerator'],$a['denominator']);return $x<=>$y;
    }
    private function determinant(array $matrix):array
    {
        $n=count($matrix);if($n===0)return $this->frac(1);
        $a=$matrix;$sign=1;$det=$this->frac(1);
        for($k=0;$k<$n;$k++){
            $pivot=$k;while($pivot<$n&&$a[$pivot][$k]['numerator']===0)$pivot++;
            if($pivot===$n)return $this->frac(0);
            if($pivot!==$k){$tmp=$a[$pivot];$a[$pivot]=$a[$k];$a[$k]=$tmp;$sign=-$sign;}
            $p=$a[$k][$k];$det=$this->mul($det,$p);
            for($i=$k+1;$i<$n;$i++){
                if($a[$i][$k]['numerator']===0)continue;
                $factor=$this->div($a[$i][$k],$p);
                for($j=$k+1;$j<$n;$j++)$a[$i][$j]=$this->sub($a[$i][$j],$this->mul($factor,$a[$k][$j]));
                $a[$i][$k]=$this->frac(0);
            }
        }
        return $sign<0?$this->neg($det):$det;
    }
    private function ldlPositiveDefinite(array $A):array
    {
        $n=count($A);$L=[];$D=[];
        for($i=0;$i<$n;$i++){$L[$i]=array_fill(0,$n,$this->frac(0));$L[$i][$i]=$this->frac(1);}
        for($j=0;$j<$n;$j++){
            $d=$A[$j][$j];
            for($k=0;$k<$j;$k++)$d=$this->sub($d,$this->mul($this->mul($L[$j][$k],$L[$j][$k]),$D[$k]));
            if($d['numerator']<=0)throw new \LogicException('Positive leading minors did not yield positive LDL pivot');
            $D[$j]=$d;
            for($i=$j+1;$i<$n;$i++){
                $v=$A[$i][$j];
                for($k=0;$k<$j;$k++)$v=$this->sub($v,$this->mul($this->mul($L[$i][$k],$L[$j][$k]),$D[$k]));
                $L[$i][$j]=$this->div($v,$D[$j]);
            }
        }
        return ['L'=>$L,'D'=>$D,'identity'=>'A_EQUALS_L_D_L_TRANSPOSE_EXACTLY','all_diagonal_entries_positive'=>true];
    }
    private function json(mixed $v):string{return json_encode($v,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_PRESERVE_ZERO_FRACTION|JSON_THROW_ON_ERROR);}
    private function issue(array &$issues,string $code,string $path):void{$issues[]=['severity'=>'ERROR','code'=>$code,'path'=>$path];}
    private function report(string $status,array $issues):array
    {
        return ['schema_id'=>'ithink.exact-rational-psd-certificate','schema_version'=>'1.0.0','analyzer_version'=>self::VERSION,'status'=>$status,'psd'=>false,'pd'=>false,'certificate_complete'=>false,'matrix_repaired'=>false,'analysis_authorized'=>false,'human_review_required'=>true,'issue_count'=>count($issues),'issues'=>$issues];
    }
}
,'detail'=>$e->getMessage()]]); }
        catch (\\Throwable $e) { return $this->report('UNKNOWN',[['code'=>'CERTIFICATE_CONSTRUCTION_FAILED','path'=>'
        try { $this->json([$input,$options]); }
        catch (\Throwable) { return $this->report('INVALID_INPUT',[['code'=>'INPUT_NOT_JSON_SERIALIZABLE','path'=>'$']]); }

        $matrix=$input['matrix']??null;
        $limit=$options['maximum_principal_minors']??65535;
        $issues=[];
        if(!is_array($matrix)||!array_is_list($matrix)||$matrix===[])$this->issue($issues,'MATRIX_MUST_BE_NONEMPTY_LIST','matrix');
        if(!is_int($limit)||$limit<1)$this->issue($issues,'MAXIMUM_PRINCIPAL_MINORS_INVALID','options.maximum_principal_minors');
        if($issues!==[])return $this->report('INVALID_INPUT',$issues);
        $n=count($matrix);
        if($n>PHP_INT_SIZE*8-2)return $this->report('UNKNOWN',[['code'=>'DIMENSION_BITMASK_LIMIT_EXCEEDED','path'=>'matrix']]);
        $minorCount=(1<<$n)-1;
        if($minorCount>$limit)return $this->report('UNKNOWN',[['code'=>'PRINCIPAL_MINOR_LIMIT_EXCEEDED','path'=>'options.maximum_principal_minors','required'=>$minorCount,'limit'=>$limit]]);

        $A=[];
        foreach($matrix as $i=>$row){
            if(!is_array($row)||!array_is_list($row)||count($row)!==$n){$this->issue($issues,'MATRIX_NOT_SQUARE','matrix.'.$i);continue;}
            foreach($row as $j=>$value){
                try{$A[$i][$j]=$this->parse($value);}
                catch(\Throwable){$this->issue($issues,'MATRIX_ENTRY_NOT_VALID_EXACT_RATIONAL','matrix.'.$i.'.'.$j);}
            }
        }
        if($issues!==[])return $this->report('INVALID_INPUT',$issues);

        $symmetryMismatches=[];
        for($i=0;$i<$n;$i++)for($j=$i+1;$j<$n;$j++)
            if($this->cmp($A[$i][$j],$A[$j][$i])!==0)$symmetryMismatches[]=['row'=>$i,'column'=>$j,'upper'=>$A[$i][$j],'lower'=>$A[$j][$i]];
        if($symmetryMismatches!==[])return [
            'schema_id'=>'ithink.exact-rational-psd-certificate','schema_version'=>'1.0.0',
            'analyzer_version'=>self::VERSION,'status'=>'NOT_SYMMETRIC',
            'is_symmetric_exact'=>false,'symmetry_mismatches'=>$symmetryMismatches,
            'psd'=>false,'pd'=>false,'certificate_complete'=>false,
            'matrix_repaired'=>false,'model_fitted'=>false,'analysis_authorized'=>false,
            'human_review_required'=>true
        ];

        $all=[];$negative=null;$leading=[];$positiveLeading=true;$rankLowerBound=0;
        for($mask=1;$mask<$minorCount+1;$mask++){
            $indices=[];for($i=0;$i<$n;$i++)if(($mask&(1<<$i))!==0)$indices[]=$i;
            $sub=[];foreach($indices as $i){$r=[];foreach($indices as $j)$r[]=$A[$i][$j];$sub[]=$r;}
            $det=$this->determinant($sub);
            $record=['indices'=>$indices,'order'=>count($indices),'determinant'=>$det];
            $all[]=$record;
            if(count($indices)===$maskCount=$this->leadingOrder($mask,$n)){
                if($mask===(1<<count($indices))-1){
                    $leading[]=$record;
                    if($det['numerator']<=0)$positiveLeading=false;
                }
            }
            if($det['numerator']<0&&$negative===null)$negative=$record;
            if($det['numerator']>0)$rankLowerBound=max($rankLowerBound,count($indices));
        }
        $psd=$negative===null;
        $pd=$psd&&$positiveLeading&&count($leading)===$n;
        $ldl=$pd?$this->ldlPositiveDefinite($A):null;
        return [
            'schema_id'=>'ithink.exact-rational-psd-certificate','schema_version'=>'1.0.0',
            'analyzer_version'=>self::VERSION,'status'=>$pd?'POSITIVE_DEFINITE':($psd?'POSITIVE_SEMIDEFINITE':'INDEFINITE'),
            'dimension'=>$n,'is_symmetric_exact'=>true,'symmetry_mismatches'=>[],
            'principal_minor_count_required'=>$minorCount,'principal_minor_count_checked'=>count($all),
            'principal_minors_complete'=>true,'principal_minor_certificate'=>$all,
            'negative_principal_minor_witness'=>$negative,
            'positive_definite_leading_minor_certificate'=>$leading,
            'psd'=>$psd,'pd'=>$pd,'rank_lower_bound'=>$rankLowerBound,
            'ldl_factorization'=>$ldl,
            'ldl_status'=>$pd?'EXACT_POSITIVE_DIAGONAL_LDLT':'NOT_USED_FOR_SINGULAR_OR_INDEFINITE_CASE',
            'arithmetic'=>'EXACT_REDUCED_RATIONAL_SAFE_INTEGER_INTERMEDIATES',
            'arithmetic_overflowed'=>false,'matrix_repaired'=>false,
            'model_fitted'=>false,'variance_components_estimated'=>false,
            'analysis_authorized'=>false,'human_review_required'=>true
        ];
    }

    private function leadingOrder(int $mask,int $n):int
    {
        for($k=1;$k<=$n;$k++)if($mask===(1<<$k)-1)return $k;
        return 0;
    }
    private function parse(mixed $v):array
    {
        if(is_int($v))return $this->frac($v);
        if(!is_array($v)||!isset($v['numerator'],$v['denominator'])||!is_int($v['numerator'])||!is_int($v['denominator'])||$v['denominator']===0)
            throw new \InvalidArgumentException('Invalid rational');
        return $this->frac($v['numerator'],$v['denominator']);
    }
    private function frac(int $n,int $d=1):array
    {
        if($n===PHP_INT_MIN||$d===PHP_INT_MIN||$d===0)throw new \OverflowException('Unsafe rational');
        if($d<0){$n=-$n;$d=-$d;}
        $g=$this->gcd(abs($n),$d);
        return ['numerator'=>intdiv($n,$g),'denominator'=>intdiv($d,$g)];
    }
    private function gcd(int $a,int $b):int{while($b!==0){$t=$a%$b;$a=$b;$b=$t;}return max(1,$a);}
    private function mulInt(int $a,int $b):int
    {
        if($a===0||$b===0)return 0;
        if(abs($a)>intdiv(PHP_INT_MAX,abs($b)))throw new \OverflowException('Integer multiplication overflow');
        return $a*$b;
    }
    private function addInt(int $a,int $b):int
    {
        if(($b>0&&$a>PHP_INT_MAX-$b)||($b<0&&$a<PHP_INT_MIN-$b))throw new \OverflowException('Integer addition overflow');
        $v=$a+$b;if($v===PHP_INT_MIN)throw new \OverflowException('Unsafe minimum integer');return $v;
    }
    private function add(array $a,array $b):array
    {
        $x=$this->mulInt($a['numerator'],$b['denominator']);
        $y=$this->mulInt($b['numerator'],$a['denominator']);
        return $this->frac($this->addInt($x,$y),$this->mulInt($a['denominator'],$b['denominator']));
    }
    private function neg(array $a):array{return ['numerator'=>-$a['numerator'],'denominator'=>$a['denominator']];}
    private function sub(array $a,array $b):array{return $this->add($a,$this->neg($b));}
    private function mul(array $a,array $b):array{return $this->frac($this->mulInt($a['numerator'],$b['numerator']),$this->mulInt($a['denominator'],$b['denominator']));}
    private function div(array $a,array $b):array
    {
        if($b['numerator']===0)throw new \OverflowException('Division by zero');
        return $this->frac($this->mulInt($a['numerator'],$b['denominator']),$this->mulInt($a['denominator'],$b['numerator']));
    }
    private function cmp(array $a,array $b):int
    {
        $x=$this->mulInt($a['numerator'],$b['denominator']);
        $y=$this->mulInt($b['numerator'],$a['denominator']);return $x<=>$y;
    }
    private function determinant(array $matrix):array
    {
        $n=count($matrix);if($n===0)return $this->frac(1);
        $a=$matrix;$sign=1;$det=$this->frac(1);
        for($k=0;$k<$n;$k++){
            $pivot=$k;while($pivot<$n&&$a[$pivot][$k]['numerator']===0)$pivot++;
            if($pivot===$n)return $this->frac(0);
            if($pivot!==$k){$tmp=$a[$pivot];$a[$pivot]=$a[$k];$a[$k]=$tmp;$sign=-$sign;}
            $p=$a[$k][$k];$det=$this->mul($det,$p);
            for($i=$k+1;$i<$n;$i++){
                if($a[$i][$k]['numerator']===0)continue;
                $factor=$this->div($a[$i][$k],$p);
                for($j=$k+1;$j<$n;$j++)$a[$i][$j]=$this->sub($a[$i][$j],$this->mul($factor,$a[$k][$j]));
                $a[$i][$k]=$this->frac(0);
            }
        }
        return $sign<0?$this->neg($det):$det;
    }
    private function ldlPositiveDefinite(array $A):array
    {
        $n=count($A);$L=[];$D=[];
        for($i=0;$i<$n;$i++){$L[$i]=array_fill(0,$n,$this->frac(0));$L[$i][$i]=$this->frac(1);}
        for($j=0;$j<$n;$j++){
            $d=$A[$j][$j];
            for($k=0;$k<$j;$k++)$d=$this->sub($d,$this->mul($this->mul($L[$j][$k],$L[$j][$k]),$D[$k]));
            if($d['numerator']<=0)throw new \LogicException('Positive leading minors did not yield positive LDL pivot');
            $D[$j]=$d;
            for($i=$j+1;$i<$n;$i++){
                $v=$A[$i][$j];
                for($k=0;$k<$j;$k++)$v=$this->sub($v,$this->mul($this->mul($L[$i][$k],$L[$j][$k]),$D[$k]));
                $L[$i][$j]=$this->div($v,$D[$j]);
            }
        }
        return ['L'=>$L,'D'=>$D,'identity'=>'A_EQUALS_L_D_L_TRANSPOSE_EXACTLY','all_diagonal_entries_positive'=>true];
    }
    private function json(mixed $v):string{return json_encode($v,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_PRESERVE_ZERO_FRACTION|JSON_THROW_ON_ERROR);}
    private function issue(array &$issues,string $code,string $path):void{$issues[]=['severity'=>'ERROR','code'=>$code,'path'=>$path];}
    private function report(string $status,array $issues):array
    {
        return ['schema_id'=>'ithink.exact-rational-psd-certificate','schema_version'=>'1.0.0','analyzer_version'=>self::VERSION,'status'=>$status,'psd'=>false,'pd'=>false,'certificate_complete'=>false,'matrix_repaired'=>false,'analysis_authorized'=>false,'human_review_required'=>true,'issue_count'=>count($issues),'issues'=>$issues];
    }
}
,'detail'=>$e->getMessage()]]); }
    }

    private function certifyInternal(array $input, array $options = []): array
    {
        try { $this->json([$input,$options]); }
        catch (\Throwable) { return $this->report('INVALID_INPUT',[['code'=>'INPUT_NOT_JSON_SERIALIZABLE','path'=>'$']]); }

        $matrix=$input['matrix']??null;
        $limit=$options['maximum_principal_minors']??65535;
        $issues=[];
        if(!is_array($matrix)||!array_is_list($matrix)||$matrix===[])$this->issue($issues,'MATRIX_MUST_BE_NONEMPTY_LIST','matrix');
        if(!is_int($limit)||$limit<1)$this->issue($issues,'MAXIMUM_PRINCIPAL_MINORS_INVALID','options.maximum_principal_minors');
        if($issues!==[])return $this->report('INVALID_INPUT',$issues);
        $n=count($matrix);
        if($n>PHP_INT_SIZE*8-2)return $this->report('UNKNOWN',[['code'=>'DIMENSION_BITMASK_LIMIT_EXCEEDED','path'=>'matrix']]);
        $minorCount=(1<<$n)-1;
        if($minorCount>$limit)return $this->report('UNKNOWN',[['code'=>'PRINCIPAL_MINOR_LIMIT_EXCEEDED','path'=>'options.maximum_principal_minors','required'=>$minorCount,'limit'=>$limit]]);

        $A=[];
        foreach($matrix as $i=>$row){
            if(!is_array($row)||!array_is_list($row)||count($row)!==$n){$this->issue($issues,'MATRIX_NOT_SQUARE','matrix.'.$i);continue;}
            foreach($row as $j=>$value){
                try{$A[$i][$j]=$this->parse($value);}
                catch(\Throwable){$this->issue($issues,'MATRIX_ENTRY_NOT_VALID_EXACT_RATIONAL','matrix.'.$i.'.'.$j);}
            }
        }
        if($issues!==[])return $this->report('INVALID_INPUT',$issues);

        $symmetryMismatches=[];
        for($i=0;$i<$n;$i++)for($j=$i+1;$j<$n;$j++)
            if($this->cmp($A[$i][$j],$A[$j][$i])!==0)$symmetryMismatches[]=['row'=>$i,'column'=>$j,'upper'=>$A[$i][$j],'lower'=>$A[$j][$i]];
        if($symmetryMismatches!==[])return [
            'schema_id'=>'ithink.exact-rational-psd-certificate','schema_version'=>'1.0.0',
            'analyzer_version'=>self::VERSION,'status'=>'NOT_SYMMETRIC',
            'is_symmetric_exact'=>false,'symmetry_mismatches'=>$symmetryMismatches,
            'psd'=>false,'pd'=>false,'certificate_complete'=>false,
            'matrix_repaired'=>false,'model_fitted'=>false,'analysis_authorized'=>false,
            'human_review_required'=>true
        ];

        $all=[];$negative=null;$leading=[];$positiveLeading=true;$rankLowerBound=0;
        for($mask=1;$mask<$minorCount+1;$mask++){
            $indices=[];for($i=0;$i<$n;$i++)if(($mask&(1<<$i))!==0)$indices[]=$i;
            $sub=[];foreach($indices as $i){$r=[];foreach($indices as $j)$r[]=$A[$i][$j];$sub[]=$r;}
            $det=$this->determinant($sub);
            $record=['indices'=>$indices,'order'=>count($indices),'determinant'=>$det];
            $all[]=$record;
            if(count($indices)===$maskCount=$this->leadingOrder($mask,$n)){
                if($mask===(1<<count($indices))-1){
                    $leading[]=$record;
                    if($det['numerator']<=0)$positiveLeading=false;
                }
            }
            if($det['numerator']<0&&$negative===null)$negative=$record;
            if($det['numerator']>0)$rankLowerBound=max($rankLowerBound,count($indices));
        }
        $psd=$negative===null;
        $pd=$psd&&$positiveLeading&&count($leading)===$n;
        $ldl=$pd?$this->ldlPositiveDefinite($A):null;
        return [
            'schema_id'=>'ithink.exact-rational-psd-certificate','schema_version'=>'1.0.0',
            'analyzer_version'=>self::VERSION,'status'=>$pd?'POSITIVE_DEFINITE':($psd?'POSITIVE_SEMIDEFINITE':'INDEFINITE'),
            'dimension'=>$n,'is_symmetric_exact'=>true,'symmetry_mismatches'=>[],
            'principal_minor_count_required'=>$minorCount,'principal_minor_count_checked'=>count($all),
            'principal_minors_complete'=>true,'principal_minor_certificate'=>$all,
            'negative_principal_minor_witness'=>$negative,
            'positive_definite_leading_minor_certificate'=>$leading,
            'psd'=>$psd,'pd'=>$pd,'rank_lower_bound'=>$rankLowerBound,
            'ldl_factorization'=>$ldl,
            'ldl_status'=>$pd?'EXACT_POSITIVE_DIAGONAL_LDLT':'NOT_USED_FOR_SINGULAR_OR_INDEFINITE_CASE',
            'arithmetic'=>'EXACT_REDUCED_RATIONAL_SAFE_INTEGER_INTERMEDIATES',
            'arithmetic_overflowed'=>false,'matrix_repaired'=>false,
            'model_fitted'=>false,'variance_components_estimated'=>false,
            'analysis_authorized'=>false,'human_review_required'=>true
        ];
    }

    private function leadingOrder(int $mask,int $n):int
    {
        for($k=1;$k<=$n;$k++)if($mask===(1<<$k)-1)return $k;
        return 0;
    }
    private function parse(mixed $v):array
    {
        if(is_int($v))return $this->frac($v);
        if(!is_array($v)||!isset($v['numerator'],$v['denominator'])||!is_int($v['numerator'])||!is_int($v['denominator'])||$v['denominator']===0)
            throw new \InvalidArgumentException('Invalid rational');
        return $this->frac($v['numerator'],$v['denominator']);
    }
    private function frac(int $n,int $d=1):array
    {
        if($n===PHP_INT_MIN||$d===PHP_INT_MIN||$d===0)throw new \OverflowException('Unsafe rational');
        if($d<0){$n=-$n;$d=-$d;}
        $g=$this->gcd(abs($n),$d);
        return ['numerator'=>intdiv($n,$g),'denominator'=>intdiv($d,$g)];
    }
    private function gcd(int $a,int $b):int{while($b!==0){$t=$a%$b;$a=$b;$b=$t;}return max(1,$a);}
    private function mulInt(int $a,int $b):int
    {
        if($a===0||$b===0)return 0;
        if(abs($a)>intdiv(PHP_INT_MAX,abs($b)))throw new \OverflowException('Integer multiplication overflow');
        return $a*$b;
    }
    private function addInt(int $a,int $b):int
    {
        if(($b>0&&$a>PHP_INT_MAX-$b)||($b<0&&$a<PHP_INT_MIN-$b))throw new \OverflowException('Integer addition overflow');
        $v=$a+$b;if($v===PHP_INT_MIN)throw new \OverflowException('Unsafe minimum integer');return $v;
    }
    private function add(array $a,array $b):array
    {
        $x=$this->mulInt($a['numerator'],$b['denominator']);
        $y=$this->mulInt($b['numerator'],$a['denominator']);
        return $this->frac($this->addInt($x,$y),$this->mulInt($a['denominator'],$b['denominator']));
    }
    private function neg(array $a):array{return ['numerator'=>-$a['numerator'],'denominator'=>$a['denominator']];}
    private function sub(array $a,array $b):array{return $this->add($a,$this->neg($b));}
    private function mul(array $a,array $b):array{return $this->frac($this->mulInt($a['numerator'],$b['numerator']),$this->mulInt($a['denominator'],$b['denominator']));}
    private function div(array $a,array $b):array
    {
        if($b['numerator']===0)throw new \OverflowException('Division by zero');
        return $this->frac($this->mulInt($a['numerator'],$b['denominator']),$this->mulInt($a['denominator'],$b['numerator']));
    }
    private function cmp(array $a,array $b):int
    {
        $x=$this->mulInt($a['numerator'],$b['denominator']);
        $y=$this->mulInt($b['numerator'],$a['denominator']);return $x<=>$y;
    }
    private function determinant(array $matrix):array
    {
        $n=count($matrix);if($n===0)return $this->frac(1);
        $a=$matrix;$sign=1;$det=$this->frac(1);
        for($k=0;$k<$n;$k++){
            $pivot=$k;while($pivot<$n&&$a[$pivot][$k]['numerator']===0)$pivot++;
            if($pivot===$n)return $this->frac(0);
            if($pivot!==$k){$tmp=$a[$pivot];$a[$pivot]=$a[$k];$a[$k]=$tmp;$sign=-$sign;}
            $p=$a[$k][$k];$det=$this->mul($det,$p);
            for($i=$k+1;$i<$n;$i++){
                if($a[$i][$k]['numerator']===0)continue;
                $factor=$this->div($a[$i][$k],$p);
                for($j=$k+1;$j<$n;$j++)$a[$i][$j]=$this->sub($a[$i][$j],$this->mul($factor,$a[$k][$j]));
                $a[$i][$k]=$this->frac(0);
            }
        }
        return $sign<0?$this->neg($det):$det;
    }
    private function ldlPositiveDefinite(array $A):array
    {
        $n=count($A);$L=[];$D=[];
        for($i=0;$i<$n;$i++){$L[$i]=array_fill(0,$n,$this->frac(0));$L[$i][$i]=$this->frac(1);}
        for($j=0;$j<$n;$j++){
            $d=$A[$j][$j];
            for($k=0;$k<$j;$k++)$d=$this->sub($d,$this->mul($this->mul($L[$j][$k],$L[$j][$k]),$D[$k]));
            if($d['numerator']<=0)throw new \LogicException('Positive leading minors did not yield positive LDL pivot');
            $D[$j]=$d;
            for($i=$j+1;$i<$n;$i++){
                $v=$A[$i][$j];
                for($k=0;$k<$j;$k++)$v=$this->sub($v,$this->mul($this->mul($L[$i][$k],$L[$j][$k]),$D[$k]));
                $L[$i][$j]=$this->div($v,$D[$j]);
            }
        }
        return ['L'=>$L,'D'=>$D,'identity'=>'A_EQUALS_L_D_L_TRANSPOSE_EXACTLY','all_diagonal_entries_positive'=>true];
    }
    private function json(mixed $v):string{return json_encode($v,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_PRESERVE_ZERO_FRACTION|JSON_THROW_ON_ERROR);}
    private function issue(array &$issues,string $code,string $path):void{$issues[]=['severity'=>'ERROR','code'=>$code,'path'=>$path];}
    private function report(string $status,array $issues):array
    {
        return ['schema_id'=>'ithink.exact-rational-psd-certificate','schema_version'=>'1.0.0','analyzer_version'=>self::VERSION,'status'=>$status,'psd'=>false,'pd'=>false,'certificate_complete'=>false,'matrix_repaired'=>false,'analysis_authorized'=>false,'human_review_required'=>true,'issue_count'=>count($issues),'issues'=>$issues];
    }
}
