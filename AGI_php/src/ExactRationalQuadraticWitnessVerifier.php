<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Independent AL-186.42 verifier.
 * Re-parses the original matrix and witness, then computes x^T A x directly.
 * It does not trust the generator's reduction trace or reported scalar.
 */
final class ExactRationalQuadraticWitnessVerifier
{
    public const VERSION='AL-186.42-VERIFIER-PHP-0.1.0';

    public function verify(array $input,array $candidate):array
    {
        try{return $this->verifyExact($input,$candidate);}
        catch(\OverflowException $e){return $this->result('UNKNOWN','EXACT_RATIONAL_ARITHMETIC_OVERFLOW',$e->getMessage());}
        catch(\Throwable $e){return $this->result('INVALID_INPUT','VERIFICATION_INPUT_INVALID',$e->getMessage());}
    }

    private function verifyExact(array $input,array $candidate):array
    {
        $raw=$input['matrix']??null;$coords=$candidate['witness']['coordinates']??null;
        if(!is_array($raw)||!array_is_list($raw)||$raw===[])return $this->result('INVALID_INPUT','MATRIX_MUST_BE_NONEMPTY_LIST');
        $n=count($raw);if(!is_array($coords)||!array_is_list($coords)||count($coords)!==$n)return $this->result('INVALID_INPUT','WITNESS_DIMENSION_MISMATCH');
        $A=[];
        foreach($raw as $i=>$row){
            if(!is_array($row)||!array_is_list($row)||count($row)!==$n)return $this->result('INVALID_INPUT','MATRIX_NOT_SQUARE','matrix.'.$i);
            foreach($row as $j=>$v)$A[$i][$j]=$this->parse($v);
        }
        for($i=0;$i<$n;$i++)for($j=$i+1;$j<$n;$j++)
            if($this->cmp($A[$i][$j],$A[$j][$i])!==0)return $this->result('INVALID_INPUT','MATRIX_NOT_SYMMETRIC');
        $x=[];$nonzero=false;
        foreach($coords as $i=>$v){$x[$i]=$this->parse($v);if($x[$i]['numerator']!==0)$nonzero=true;}
        if(!$nonzero)return $this->result('REJECTED','ZERO_VECTOR_IS_NOT_A_NEGATIVE_WITNESS');
        $q=$this->frac(0);
        for($i=0;$i<$n;$i++)for($j=0;$j<$n;$j++)
            $q=$this->add($q,$this->mul($this->mul($x[$i],$A[$i][$j]),$x[$j]));
        if($q['numerator']>=0)return [
            'schema_id'=>'ithink.exact-rational-quadratic-witness-verification','schema_version'=>'1.0.0',
            'verifier_version'=>self::VERSION,'status'=>'REJECTED',
            'valid_negative_witness'=>false,'exact_quadratic_form_value'=>$q,
            'reason'=>'QUADRATIC_FORM_NOT_NEGATIVE','generator_report_trusted'=>false
        ];
        return [
            'schema_id'=>'ithink.exact-rational-quadratic-witness-verification','schema_version'=>'1.0.0',
            'verifier_version'=>self::VERSION,'status'=>'VERIFIED',
            'valid_negative_witness'=>true,'exact_quadratic_form_value'=>$q,
            'nonzero_vector'=>true,'matrix_symmetry_checked_exactly'=>true,
            'evaluated_directly_against_original_matrix'=>true,
            'generator_reduction_trace_used'=>false,'generator_report_trusted'=>false,
            'analysis_authorized'=>false,'human_review_required'=>true
        ];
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
    private function mul(array $a,array $b):array{return $this->frac($this->mulInt($a['numerator'],$b['numerator']),$this->mulInt($a['denominator'],$b['denominator']));}
    private function cmp(array $a,array $b):int{return $this->mulInt($a['numerator'],$b['denominator'])<=>$this->mulInt($b['numerator'],$a['denominator']);}
    private function result(string $status,string $code,string $detail=''):array
    {
        return ['schema_id'=>'ithink.exact-rational-quadratic-witness-verification','schema_version'=>'1.0.0',
            'verifier_version'=>self::VERSION,'status'=>$status,'valid_negative_witness'=>false,
            'issue'=>['code'=>$code,'detail'=>$detail],'generator_report_trusted'=>false,'human_review_required'=>true];
    }
}
