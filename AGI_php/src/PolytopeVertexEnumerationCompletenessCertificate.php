<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.40 — exact bounded-polytope vertex enumeration for integer H-representations.
 *
 * Completeness is certified by exhaustive active-set enumeration. Boundedness
 * requires a checkable positive-normal certificate; arithmetic overflow fails closed.
 */
final class PolytopeVertexEnumerationCompletenessCertificate
{
    public const VERSION = 'AL-186.40-PHP-0.1.0';

    public function enumerate(array $polytope, array $options = []): array
    {
        try { $this->canonicalJson([$polytope,$options]); }
        catch (\Throwable) { return $this->report('INVALID_INPUT',[['code'=>'INPUT_NOT_JSON_SERIALIZABLE','path'=>'$']]); }

        $dimension=$polytope['dimension']??null;
        $inequalities=$polytope['inequalities']??null;
        $equalities=$polytope['equalities']??[];
        $certificate=$polytope['boundedness_certificate']??null;
        $maxBases=$options['maximum_active_sets']??100000;
        $maxVertices=$options['maximum_vertices']??10000;
        $issues=[];
        if(!is_int($dimension)||$dimension<1)$this->issue($issues,'DIMENSION_INVALID','dimension');
        if(!is_array($inequalities)||!array_is_list($inequalities))$this->issue($issues,'INEQUALITIES_INVALID','inequalities');
        if(!is_array($equalities)||!array_is_list($equalities))$this->issue($issues,'EQUALITIES_INVALID','equalities');
        if(!is_int($maxBases)||$maxBases<1)$this->issue($issues,'MAXIMUM_ACTIVE_SETS_INVALID','options.maximum_active_sets');
        if(!is_int($maxVertices)||$maxVertices<1)$this->issue($issues,'MAXIMUM_VERTICES_INVALID','options.maximum_vertices');
        if($issues!==[])return $this->report('INVALID_INPUT',$issues);
        if($inequalities===[])return $this->report('UNKNOWN',[['code'=>'BOUNDEDNESS_CERTIFICATE_REQUIRED','path'=>'boundedness_certificate']]);

        $A=[];$b=[];
        foreach($inequalities as $i=>$row){
            if(!is_array($row)||!is_array($row['coefficients']??null)||!array_is_list($row['coefficients'])||count($row['coefficients'])!==$dimension||!$this->integer($row['bound']??null)){
                $this->issue($issues,'INEQUALITY_ROW_INVALID','inequalities.'.$i);continue;
            }
            $coeff=[];
            foreach($row['coefficients'] as $j=>$v){if(!$this->integer($v))$this->issue($issues,'COEFFICIENT_MUST_BE_SAFE_INTEGER','inequalities.'.$i.'.coefficients.'.$j);$coeff[]=$v;}
            $A[]=$coeff;$b[]=$row['bound'];
        }
        $C=[];$d=[];
        foreach($equalities as $i=>$row){
            if(!is_array($row)||!is_array($row['coefficients']??null)||!array_is_list($row['coefficients'])||count($row['coefficients'])!==$dimension||!$this->integer($row['bound']??null)){
                $this->issue($issues,'EQUALITY_ROW_INVALID','equalities.'.$i);continue;
            }
            $coeff=[];
            foreach($row['coefficients'] as $j=>$v){if(!$this->integer($v))$this->issue($issues,'COEFFICIENT_MUST_BE_SAFE_INTEGER','equalities.'.$i.'.coefficients.'.$j);$coeff[]=$v;}
            $C[]=$coeff;$d[]=$row['bound'];
        }
        if($issues!==[])return $this->report('INVALID_INPUT',$issues);
        if(!is_array($certificate)||!is_array($certificate['positive_weights']??null)||!array_is_list($certificate['positive_weights'])||count($certificate['positive_weights'])!==count($A))
            return $this->report('UNKNOWN',[['code'=>'BOUNDEDNESS_CERTIFICATE_REQUIRED','path'=>'boundedness_certificate.positive_weights']]);

        try {
            $weights=[];
            foreach($certificate['positive_weights'] as $i=>$w){
                if(!$this->integer($w)||$w<=0)$this->issue($issues,'BOUNDEDNESS_WEIGHT_MUST_BE_POSITIVE_INTEGER','boundedness_certificate.positive_weights.'.$i);
                $weights[]=$w;
            }
            if($issues!==[])return $this->report('INVALID_INPUT',$issues);

            $normalRows=array_merge($C,$A);
            $normalRank=$this->rank($normalRows);
            $equalityRank=$this->rank($C);
            $weighted=array_fill(0,$dimension,0);
            foreach($A as $i=>$row)foreach($row as $j=>$v)$weighted[$j]=$this->addInt($weighted[$j],$this->mulInt($weights[$i],$v));
            $weightedRank=$this->rank(array_merge($C,[$weighted]));
            if($normalRank!==$dimension||$weightedRank!==$equalityRank)
                return $this->report('UNKNOWN',[['code'=>'BOUNDEDNESS_CERTIFICATE_NOT_PROVED','path'=>'boundedness_certificate']]);

            $rows=[];
            foreach($C as $i=>$row)$rows[]=['coefficients'=>$row,'bound'=>$d[$i],'kind'=>'EQUALITY','source_index'=>$i];
            foreach($A as $i=>$row)$rows[]=['coefficients'=>$row,'bound'=>$b[$i],'kind'=>'INEQUALITY','source_index'=>$i];
            $m=count($rows);
            $basisCount=$this->binomialCapped($m,$dimension,$maxBases);
            if($basisCount===null)return $this->report('UNKNOWN',[['code'=>'ACTIVE_SET_LIMIT_EXCEEDED','path'=>'options.maximum_active_sets']]);

            $vertices=[];$seen=[];$visited=0;
            foreach($this->combinations($m,$dimension) as $indices){
                $visited++;
                $matrix=[];$rhs=[];
                foreach($indices as $index){$matrix[]=$rows[$index]['coefficients'];$rhs[]=$rows[$index]['bound'];}
                $solution=$this->solve($matrix,$rhs);
                if($solution===null)continue;
                $feasible=true;
                foreach($C as $i=>$row)if($this->dot($row,$solution)!==$this->fraction($d[$i])){$feasible=false;break;}
                if(!$feasible)continue;
                foreach($A as $i=>$row)if($this->compare($this->dot($row,$solution),$this->fraction($b[$i]))>0){$feasible=false;break;}
                if(!$feasible)continue;
                $key=$this->canonicalJson($solution);
                if(isset($seen[$key]))continue;
                $seen[$key]=true;
                $vertices[]=$solution;
                if(count($vertices)>$maxVertices)return $this->report('UNKNOWN',[['code'=>'VERTEX_LIMIT_EXCEEDED','path'=>'options.maximum_vertices']]);
            }
            usort($vertices,fn($x,$y)=>strcmp($this->canonicalJson($x),$this->canonicalJson($y)));
            $status=$vertices===[]?'EMPTY_DOMAIN':'COMPLETE_VERTEX_SET';
            return [
                'schema_id'=>'ithink.polytope-vertex-enumeration-certificate',
                'schema_version'=>'1.0.0','analyzer_version'=>self::VERSION,
                'status'=>$status,'dimension'=>$dimension,
                'inequality_count'=>count($A),'equality_count'=>count($C),
                'inequality_normal_rank'=>$normalRank,'equality_normal_rank'=>$equalityRank,
                'boundedness_certificate'=>[
                    'positive_weights'=>$weights,
                    'weighted_inequality_normal'=>$weighted,
                    'weighted_normal_in_equality_row_space'=>true,
                    'combined_normal_rank'=>$normalRank,
                    'boundedness_proved'=>true,
                ],
                'active_sets_examined'=>$visited,'active_set_count_complete'=>true,
                'vertex_count'=>count($vertices),
                'vertices_exact'=>$vertices,
                'vertices_numeric'=>array_map(fn($v)=>array_map(fn($q)=>$this->toFloat($q),$v),$vertices),
                'vertex_set_complete'=>true,'feasibility_checked_exactly'=>true,
                'arithmetic'=>'EXACT_REDUCED_RATIONAL_WITH_SAFE_INTEGER_INTERMEDIATES',
                'arithmetic_overflowed'=>false,
                'unbounded_ray_enumeration_required'=>false,
                'source_polytope_mutated'=>false,'downstream_psd_analysis_authorized'=>false,
                'human_review_required'=>true,'issue_count'=>0,'issues'=>[]
            ];
        } catch (\OverflowException) {
            return $this->report('UNKNOWN',[['code'=>'EXACT_INTEGER_ARITHMETIC_OVERFLOW','path'=>'$','detail'=>'No floating-point fallback was used; exactness cannot be maintained within the safe integer range.']]);
        } catch (\Throwable $e) {
            return $this->report('UNKNOWN',[['code'=>'CERTIFICATE_CONSTRUCTION_FAILED','path'=>'$','detail'=>$e->getMessage()]]);
        }
    }

    private function integer(mixed $v):bool{return is_int($v)&&$v!==PHP_INT_MIN;}
    private function fraction(int $n,int $d=1):array
    {
        if($d===0)throw new \OverflowException('Zero denominator');
        if($d<0){$n=-$n;$d=-$d;}
        $g=$this->gcd(abs($n),$d);return ['numerator'=>intdiv($n,$g),'denominator'=>intdiv($d,$g)];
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
        $result=$a+$b;
        if($result===PHP_INT_MIN)throw new \\OverflowException('Integer minimum value is outside the supported exact range');
        return $result;
    }
    private function add(array $a,array $b):array
    {
        $x=$this->mulInt($a['numerator'],$b['denominator']);$y=$this->mulInt($b['numerator'],$a['denominator']);
        return $this->fraction($this->addInt($x,$y),$this->mulInt($a['denominator'],$b['denominator']));
    }
    private function sub(array $a,array $b):array{return $this->add($a,['numerator'=>-$b['numerator'],'denominator'=>$b['denominator']]);}
    private function mul(array $a,array $b):array{return $this->fraction($this->mulInt($a['numerator'],$b['numerator']),$this->mulInt($a['denominator'],$b['denominator']));}
    private function div(array $a,array $b):array
    {
        if($b['numerator']===0)throw new \OverflowException('Division by zero');
        return $this->fraction($this->mulInt($a['numerator'],$b['denominator']),$this->mulInt($a['denominator'],$b['numerator']));
    }
    private function compare(array $a,array $b):int
    {
        return $this->compareIntProducts($a['numerator'],$b['denominator'],$b['numerator'],$a['denominator']);
    }
    private function compareIntProducts(int $a,int $b,int $c,int $d):int
    {
        $x=$this->mulInt($a,$b);$y=$this->mulInt($c,$d);return $x<=>$y;
    }
    private function dot(array $row,array $x):array
    {
        $sum=$this->fraction(0);
        foreach($row as $i=>$v)$sum=$this->add($sum,$this->mul($this->fraction($v),$x[$i]));
        return $sum;
    }
    private function solve(array $matrix,array $rhs):?array
    {
        $n=count($matrix);$a=[];
        for($i=0;$i<$n;$i++){for($j=0;$j<$n;$j++)$a[$i][$j]=$this->fraction($matrix[$i][$j]);$a[$i][$n]=$this->fraction($rhs[$i]);}
        for($col=0;$col<$n;$col++){
            $pivot=$col;while($pivot<$n&&$a[$pivot][$col]['numerator']===0)$pivot++;
            if($pivot===$n)return null;
            if($pivot!==$col){$tmp=$a[$pivot];$a[$pivot]=$a[$col];$a[$col]=$tmp;}
            $p=$a[$col][$col];
            for($j=$col;$j<=$n;$j++)$a[$col][$j]=$this->div($a[$col][$j],$p);
            for($i=0;$i<$n;$i++)if($i!==$col){
                $factor=$a[$i][$col];
                if($factor['numerator']===0)continue;
                for($j=$col;$j<=$n;$j++)$a[$i][$j]=$this->sub($a[$i][$j],$this->mul($factor,$a[$col][$j]));
            }
        }
        $out=[];for($i=0;$i<$n;$i++)$out[]=$a[$i][$n];return $out;
    }
    private function rank(array $matrix):int
    {
        if($matrix===[])return 0;
        $rows=[];foreach($matrix as $r)$rows[]=array_map(fn($v)=>$this->fraction($v),$r);
        $m=count($rows);$n=count($rows[0]);$rank=0;
        for($col=0;$col<$n&&$rank<$m;$col++){
            $pivot=$rank;while($pivot<$m&&$rows[$pivot][$col]['numerator']===0)$pivot++;
            if($pivot===$m)continue;
            if($pivot!==$rank){$tmp=$rows[$pivot];$rows[$pivot]=$rows[$rank];$rows[$rank]=$tmp;}
            $p=$rows[$rank][$col];
            for($j=$col;$j<$n;$j++)$rows[$rank][$j]=$this->div($rows[$rank][$j],$p);
            for($i=0;$i<$m;$i++)if($i!==$rank){
                $factor=$rows[$i][$col];if($factor['numerator']===0)continue;
                for($j=$col;$j<$n;$j++)$rows[$i][$j]=$this->sub($rows[$i][$j],$this->mul($factor,$rows[$rank][$j]));
            }
            $rank++;
        }
        return $rank;
    }
    private function binomialCapped(int $n,int $k,int $cap):?int
    {
        $k=min($k,$n-$k);$v=1;
        for($i=1;$i<=$k;$i++){if($v>intdiv($cap,$n-$k+$i))return null;$v=intdiv($v*($n-$k+$i),$i);if($v>$cap)return null;}
        return $v;
    }
    private function combinations(int $n,int $k):\Generator
    {
        $a=range(0,$k-1);
        while(true){yield $a;$i=$k-1;while($i>=0&&$a[$i]===$n-$k+$i)$i--;if($i<0)return;$a[$i]++;for($j=$i+1;$j<$k;$j++)$a[$j]=$a[$j-1]+1;}
    }
    private function toFloat(array $q):float{return $q['numerator']/$q['denominator'];}
    private function canonicalJson(mixed $v):string{return json_encode($this->normalize($v),JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_PRESERVE_ZERO_FRACTION|JSON_THROW_ON_ERROR);}
    private function normalize(mixed $v):mixed
    {
        if(!is_array($v))return $v;
        if(array_is_list($v))return array_map(fn($x)=>$this->normalize($x),$v);
        ksort($v,SORT_STRING);$o=[];foreach($v as $k=>$x)$o[$k]=$this->normalize($x);return $o;
    }
    private function issue(array &$issues,string $code,string $path):void{$issues[]=['severity'=>'ERROR','code'=>$code,'path'=>$path];}
    private function report(string $status,array $issues):array
    {
        return ['schema_id'=>'ithink.polytope-vertex-enumeration-certificate','schema_version'=>'1.0.0','analyzer_version'=>self::VERSION,'status'=>$status,'vertex_set_complete'=>false,'boundedness_proved'=>false,'downstream_psd_analysis_authorized'=>false,'human_review_required'=>true,'issue_count'=>count($issues),'issues'=>$issues];
    }
}
