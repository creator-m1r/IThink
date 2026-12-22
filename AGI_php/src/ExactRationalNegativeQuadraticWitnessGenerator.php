<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.42 — constructs an exact rational x with x^T A x < 0.
 * Congruence transformations are retained so the witness is mapped back
 * to the original input coordinates, then evaluated against the original A.
 */
final class ExactRationalNegativeQuadraticWitnessGenerator
{
    public const VERSION='AL-186.42-PHP-0.1.0';

    public function generate(array $input):array
    {
        try{return $this->generateExact($input);}
        catch(\OverflowException $e){return $this->report('UNKNOWN','EXACT_RATIONAL_ARITHMETIC_OVERFLOW',$e->getMessage());}
        catch(\Throwable $e){return $this->report('UNKNOWN','WITNESS_CONSTRUCTION_FAILED',$e->getMessage());}
    }

    private function generateExact(array $input):array
    {
        $raw=$input['matrix']??null;
        if(!is_array($raw)||!array_is_list($raw)||$raw===[])return $this->report('INVALID_INPUT','MATRIX_MUST_BE_NONEMPTY_LIST');
        $n=count($raw);$A=[];
        foreach($raw as $i=>$row){
            if(!is_array($row)||!array_is_list($row)||count($row)!==$n)return $this->report('INVALID_INPUT','MATRIX_NOT_SQUARE','matrix.'.$i);
            foreach($row as $j=>$v){
                try{$A[$i][$j]=$this->parse($v);}
                catch(\Throwable){return $this->report('INVALID_INPUT','MATRIX_ENTRY_NOT_VALID_EXACT_RATIONAL','matrix.'.$i.'.'.$j);}
            }
        }
        for($i=0;$i<$n;$i++)for($j=$i+1;$j<$n;$j++)
            if($this->cmp($A[$i][$j],$A[$j][$i])!==0)return $this->report('INVALID_INPUT','MATRIX_NOT_SYMMETRIC','matrix.'.$i.'.'.$j);

        $M=$A;$T=[];
        for($i=0;$i<$n;$i++){$T[$i]=[];for($j=0;$j<$n;$j++)$T[$i][$j]=$this->frac($i===$j?1:0);}
        $trace=[];$dimension=$n;$iterations=0;
        while($dimension>0){
            if(++$iterations>($n*2+1))return $this->report('UNKNOWN','ELIMINATION_ITERATION_LIMIT');
            $negative=null;
            for($i=0;$i<$dimension;$i++)if($M[$i][$i]['numerator']<0){$negative=$i;break;}
            if($negative!==null){
                $z=array_fill(0,$dimension,$this->frac(0));$z[$negative]=$this->frac(1);
                $x=$this->mapVector($T,$z);
                return $this->finish($A,$x,$trace,'NEGATIVE_DIAGONAL_PIVOT',$negative);
            }

            $zeroPair=null;
            for($i=0;$i<$dimension&&$zeroPair===null;$i++){
                if($M[$i][$i]['numerator']!==0)continue;
                for($j=0;$j<$dimension;$j++){
                    if($i!==$j&&$M[$i][$j]['numerator']!==0){$zeroPair=[$i,$j];break;}
                }
            }
            if($zeroPair!==null){
                [$i,$j]=$zeroPair;
                $b=$M[$i][$j];$c=$M[$j][$j];
                $t=$this->neg($this->div($b,$this->add($c,$this->frac(1))));
                $z=array_fill(0,$dimension,$this->frac(0));$z[$i]=$this->frac(1);$z[$j]=$t;
                $x=$this->mapVector($T,$z);
                $trace[]=['step'=>'ZERO_DIAGONAL_OFF_DIAGONAL_WITNESS','zero_diagonal_index'=>$i,'paired_index'=>$j,'local_parameter'=>$t];
                return $this->finish($A,$x,$trace,'ZERO_DIAGONAL_OFF_DIAGONAL',$i);
            }

            $pivot=null;
            for($i=0;$i<$dimension;$i++)if($M[$i][$i]['numerator']>0){$pivot=$i;break;}
            if($pivot===null){
                return [
                    'schema_id'=>'ithink.exact-rational-negative-quadratic-witness',
                    'schema_version'=>'1.0.0','generator_version'=>self::VERSION,
                    'status'=>'NO_NEGATIVE_WITNESS_FOUND','witness_found'=>false,
                    'reason'=>'REDUCED_MATRIX_IS_ZERO_OR_EMPTY','reduction_trace'=>$trace,
                    'input_mutated'=>false,'human_review_required'=>true
                ];
            }

            $order=[$pivot];for($i=0;$i<$dimension;$i++)if($i!==$pivot)$order[]=$i;
            $P=[];foreach($order as $i)$P[]=$M[$i];
            $R=[];foreach($P as $row){$rr=[];foreach($order as $j)$rr[]=$row[$j];$R[]=$rr;}
            $TP=[];for($i=0;$i<count($T);$i++){$rr=[];foreach($order as $j)$rr[]=$T[$i][$j];$TP[]=$rr;}
            $a=$R[0][0];$newM=[];
            for($i=1;$i<$dimension;$i++){
                $rr=[];
                for($j=1;$j<$dimension;$j++){
                    $rr[]=$this->sub($R[$i][$j],$this->div($this->mul($R[$i][0],$R[0][$j]),$a));
                }
                $newM[]=$rr;
            }
            $newT=[];
            for($i=0;$i<$n;$i++){
                $rr=[];
                for($j=1;$j<$dimension;$j++){
                    $rr[]=$this->sub($TP[$i][$j],$this->div($this->mul($TP[$i][0],$R[0][$j]),$a));
                }
                $newT[]=$rr;
            }
            $trace[]=['step'=>'POSITIVE_SCHUR_COMPLEMENT','pivot_original_coordinate_order'=>$order,'pivot_value'=>$a,'remaining_dimension'=>$dimension-1];
            $M=$newM;$T=$newT;$dimension--;
        }
        return ['schema_id'=>'ithink.exact-rational-negative-quadratic-witness','schema_version'=>'1.0.0',
            'generator_version'=>self::VERSION,'status'=>'NO_NEGATIVE_WITNESS_FOUND','witness_found'=>false,
            'reason'=>'NO_NEGATIVE_DIRECTION_IN_REDUCED_FORM','reduction_trace'=>$trace,'input_mutated'=>false,'human_review_required'=>true];
    }

    private function finish(array $A,array $x,array $trace,string $kind,int $localIndex):array
    {
        $q=$this->quadratic($A,$x);
        if($q['numerator']>=0)return $this->report('UNKNOWN','INTERNAL_WITNESS_VERIFICATION_FAILED');
        return [
            'schema_id'=>'ithink.exact-rational-negative-quadratic-witness','schema_version'=>'1.0.0',
            'generator_version'=>self::VERSION,'status'=>'NEGATIVE_QUADRATIC_WITNESS_FOUND',
            'witness_found'=>true,'witness'=>['coordinates'=>$x,'quadratic_form_value'=>$q],
            'witness_kind'=>$kind,'terminal_local_index'=>$localIndex,'reduction_trace'=>$trace,
            'verification'=>['evaluated_against_original_matrix'=>true,'exact_value_negative'=>true,'independent_verifier_required'=>true],
            'input_mutated'=>false,'analysis_authorized'=>false,'human_review_required'=>true
        ];
    }

    private function mapVector(array $T,array $z):array
    {
        $x=[];for($i=0;$i<count($T);$i++){$v=$this->frac(0);for($j=0;$j<count($z);$j++)$v=$this->add($v,$this->mul($T[$i][$j],$z[$j]));$x[]=$v;}return $x;
    }
    private function quadratic(array $A,array $x):array
    {
        $q=$this->frac(0);$n=count($x);
        for($i=0;$i<$n;$i++)for($j=0;$j<$n;$j++)$q=$this->add($q,$this->mul($this->mul($x[$i],$A[$i][$j]),$x[$j]));
        return $q;
    }
    private function parse(mixed $v):array
    {
        if(is_int($v))return $this->frac($v);
        if(!is_array($v)||!isset($v['numerator'],$v['denominator'])||!is_int($v['numerator'])||!is_int($v['denominator']))throw new \InvalidArgumentException('Invalid rational');
        return $this->frac($v['numerator'],$v['denominator']);
    }
    private function frac(int $n,int $d=1):array
    {
        if($n===PHP_INT_MIN||$d===PHP_INT_MIN||$d===0)throw new \OverflowException('Unsafe rational');
        if($d<0){$n=-$n;$d=-$d;}$g=$this->gcd(abs($n),$d);
        return ['numerator'=>intdiv($n,$g),'denominator'=>intdiv($d,$g)];
    }
    private function gcd(int $a,int $b):int{while($b!==0){$t=$a%$b;$a=$b;$b=$t;}return max(1,$a);}
    private function mulInt(int $a,int $b):int
    {
        if($a===0||$b===0)return 0;
        if(abs($a)>intdiv(PHP_INT_MAX,abs($b)))throw new \OverflowException('Multiplication overflow');
        return $a*$b;
    }
    private function addInt(int $a,int $b):int
    {
        if(($b>0&&$a>PHP_INT_MAX-$b)||($b<0&&$a<PHP_INT_MIN-$b))throw new \OverflowException('Addition overflow');
        $v=$a+$b;if($v===PHP_INT_MIN)throw new \OverflowException('Unsafe minimum integer');return $v;
    }
    private function add(array $a,array $b):array
    {
        return $this->frac($this->addInt($this->mulInt($a['numerator'],$b['denominator']),$this->mulInt($b['numerator'],$a['denominator'])),$this->mulInt($a['denominator'],$b['denominator']));
    }
    private function neg(array $a):array{if($a['numerator']===PHP_INT_MIN)throw new \OverflowException('Negation overflow');return ['numerator'=>-$a['numerator'],'denominator'=>$a['denominator']];}
    private function sub(array $a,array $b):array{return $this->add($a,$this->neg($b));}
    private function mul(array $a,array $b):array{return $this->frac($this->mulInt($a['numerator'],$b['numerator']),$this->mulInt($a['denominator'],$b['denominator']));}
    private function div(array $a,array $b):array{if($b['numerator']===0)throw new \OverflowException('Division by zero');return $this->frac($this->mulInt($a['numerator'],$b['denominator']),$this->mulInt($a['denominator'],$b['numerator']));}
    private function cmp(array $a,array $b):int{return $this->mulInt($a['numerator'],$b['denominator'])<=>$this->mulInt($b['numerator'],$a['denominator']);}
    private function report(string $status,string $code,string $detail=''):array
    {
        return ['schema_id'=>'ithink.exact-rational-negative-quadratic-witness','schema_version'=>'1.0.0',
            'generator_version'=>self::VERSION,'status'=>$status,'witness_found'=>false,
            'issue'=>['code'=>$code,'detail'=>$detail],'input_mutated'=>false,'analysis_authorized'=>false,'human_review_required'=>true];
    }
}
