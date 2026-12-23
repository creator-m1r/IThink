<?php
declare(strict_types=1);
namespace IThink\AgiPhp;

/** AL-186.50 deterministic trace construction and replay verification. */
final class ConstraintProofTraceEngine
{
    public const VERSION = 'AL-186.50-PHP-0.1.0';
    private const GENESIS = 'ITHINK-CONSTRAINT-TRACE-GENESIS-V1';

    public function createTrace(array $expression, array $context): array
    {
        $events = [];
        $value = $this->evalNode($expression, $context, 'root', $events);
        return $this->seal('CONTEXT_EVALUATION', $expression, $context, [], $events, [
            'status' => $this->label($value), 'assignments_checked' => 1,
            'satisfying_assignment' => $value === true ? $context : null,
            'proof_scope' => 'ONE_SUPPLIED_CONTEXT',
        ]);
    }

    public function createSolveTrace(array $expression, array $domains, int $maxAssignments = 10000): array
    {
        $issues = $this->validate($expression, $domains, $maxAssignments);
        if ($issues !== []) return $this->seal('FINITE_DOMAIN_SOLVE', $expression, [], $domains, [], [
            'status'=>'REJECTED','reason'=>'INVALID_MODEL','assignments_checked'=>0,
            'satisfying_assignment'=>null,'proof_scope'=>'NONE'
        ], $issues);

        $vars = $this->variables($expression);
        foreach ($vars as $v) if (!isset($domains[$v])) {
            return $this->seal('FINITE_DOMAIN_SOLVE',$expression,[],$domains,[],[
                'status'=>'UNKNOWN','reason'=>'MISSING_DOMAIN','assignments_checked'=>0,
                'satisfying_assignment'=>null,'proof_scope'=>'NONE'
            ],[['code'=>'VARIABLE_DOMAIN_MISSING','path'=>'domains.'.$v]]);
        }
        $product = 1;
        foreach ($vars as $v) {
            $count = count($domains[$v]['values']);
            if ($count === 0) {
                $closed = $this->allClosed($vars,$domains);
                return $this->seal('FINITE_DOMAIN_SOLVE',$expression,[],$domains,[],[
                    'status'=>$closed?'UNSATISFIABLE':'UNKNOWN',
                    'reason'=>$closed?'EMPTY_CLOSED_DOMAIN':'EMPTY_OPEN_DOMAIN',
                    'assignments_checked'=>0,'satisfying_assignment'=>null,
                    'proof_scope'=>$closed?'DECLARED_CLOSED_FINITE_DOMAINS':'NONE'
                ]);
            }
            if ($product > intdiv($maxAssignments,$count)) return $this->seal(
                'FINITE_DOMAIN_SOLVE',$expression,[],$domains,[],[
                    'status'=>'UNKNOWN','reason'=>'ASSIGNMENT_BUDGET_EXCEEDED',
                    'assignments_checked'=>0,'satisfying_assignment'=>null,'proof_scope'=>'NONE'
                ]);
            $product *= $count;
        }

        $events=[]; $checked=0; $witness=null; $unknown=false;
        $this->enumerate($vars,$domains,0,[],function(array $assignment) use (&$events,&$checked,&$witness,&$unknown,$expression): bool {
            $checked++;
            $start=count($events);
            $value=$this->evalNode($expression,$assignment,'assignment.'.$checked,$events);
            $events[]=['type'=>'ASSIGNMENT_EVALUATED','assignment_index'=>$checked,
                'assignment'=>$assignment,'result'=>$this->label($value),
                'evaluation_event_start'=>$start+1,'evaluation_event_end'=>count($events)];
            if ($value===true) {$witness=$assignment; return false;}
            if ($value===null) $unknown=true;
            return true;
        });
        $closed=$this->allClosed($vars,$domains);
        if ($witness!==null) {$status='SATISFIABLE';$reason='SATISFYING_ASSIGNMENT_FOUND';$scope='DECLARED_FINITE_DOMAINS';}
        elseif (!$closed) {$status='UNKNOWN';$reason='DOMAINS_NOT_CLOSED';$scope='NONE';}
        elseif ($unknown) {$status='UNKNOWN';$reason='UNKNOWN_EVALUATION';$scope='NONE';}
        else {$status='UNSATISFIABLE';$reason='EXHAUSTIVE_CLOSED_DOMAIN_ENUMERATION';$scope='DECLARED_CLOSED_FINITE_DOMAINS';}
        return $this->seal('FINITE_DOMAIN_SOLVE',$expression,[],$domains,$events,[
            'status'=>$status,'reason'=>$reason,'assignments_checked'=>$checked,
            'satisfying_assignment'=>$witness,'proof_scope'=>$scope
        ]);
    }

    public function verifyTrace(array $trace): array
    {
        foreach (['trace_schema','operation','expression','events','summary','final_hash'] as $f)
            if (!array_key_exists($f,$trace)) return $this->verifyResult('REJECTED',0,[['code'=>'TRACE_FIELD_MISSING','path'=>$f]]);
        if ($trace['trace_schema']!=='ithink.constraint-proof-trace' || !is_array($trace['events'])
            || !is_array($trace['expression']) || !is_array($trace['summary']))
            return $this->verifyResult('REJECTED',0,[['code'=>'TRACE_SHAPE_INVALID','path'=>'trace']]);
        $prev=self::GENESIS; $count=0; $issues=[];
        foreach ($trace['events'] as $i=>$event) {
            if (!is_array($event) || ($event['sequence']??null)!==$i+1 || ($event['previous_hash']??null)!==$prev) {
                $issues[]=['code'=>'EVENT_CHAIN_LINK_INVALID','path'=>'events.'.$i]; break;
            }
            if (!hash_equals($this->eventHash($event),(string)($event['event_hash']??''))) {
                $issues[]=['code'=>'EVENT_HASH_MISMATCH','path'=>'events.'.$i]; break;
            }
            $prev=$event['event_hash']; $count++;
        }
        if (!$issues && !hash_equals($prev,(string)$trace['final_hash']))
            $issues[]=['code'=>'FINAL_HASH_MISMATCH','path'=>'final_hash'];

        if (!$issues && $trace['operation']==='FINITE_DOMAIN_SOLVE') {
            $replay=$this->replay($trace);
            $issues=array_merge($issues,$replay['issues']);
            if (!$issues && $this->canonical($replay['summary'])!==$this->canonical($trace['summary']))
                $issues[]=['code'=>'SUMMARY_REPLAY_MISMATCH','path'=>'summary'];
        } elseif (!$issues && $trace['operation']==='CONTEXT_EVALUATION') {
            $v=$this->evaluate($trace['expression'],$trace['context']??[]);
            if ($this->label($v)!==($trace['summary']['status']??null))
                $issues[]=['code'=>'CONTEXT_REPLAY_MISMATCH','path'=>'summary.status'];
        } elseif (!$issues) $issues[]=['code'=>'OPERATION_UNSUPPORTED','path'=>'operation'];
        return $this->verifyResult($issues?'REJECTED':'VERIFIED',$count,$issues);
    }

    private function replay(array $trace): array
    {
        $issues=[];$checked=0;$witness=null;$unknown=false;
        foreach ($trace['events'] as $i=>$event) {
            if (($event['type']??null)!=='ASSIGNMENT_EVALUATED') continue;
            $checked++;$v=$this->evaluate($trace['expression'],$event['assignment']??[]);
            if ($this->label($v)!==($event['result']??null)) {
                $issues[]=['code'=>'ASSIGNMENT_REPLAY_MISMATCH','path'=>'events.'.$i];break;
            }
            if ($v===true) {$witness=$event['assignment'];break;}
            if ($v===null)$unknown=true;
        }
        $vars=$this->variables($trace['expression']);$domains=$trace['domains']??[];
        $closed=$this->allClosed($vars,$domains);
        if ($witness!==null) {$s='SATISFIABLE';$r='SATISFYING_ASSIGNMENT_FOUND';$p='DECLARED_FINITE_DOMAINS';}
        elseif (!$closed) {$s='UNKNOWN';$r='DOMAINS_NOT_CLOSED';$p='NONE';}
        elseif ($unknown) {$s='UNKNOWN';$r='UNKNOWN_EVALUATION';$p='NONE';}
        else {$s='UNSATISFIABLE';$r='EXHAUSTIVE_CLOSED_DOMAIN_ENUMERATION';$p='DECLARED_CLOSED_FINITE_DOMAINS';}
        return ['issues'=>$issues,'summary'=>['status'=>$s,'reason'=>$r,'assignments_checked'=>$checked,
            'satisfying_assignment'=>$witness,'proof_scope'=>$p]];
    }

    private function seal(string $op,array $expr,array $ctx,array $domains,array $events,array $summary,array $issues=[]): array
    {
        $prev=self::GENESIS;$sealed=[];
        foreach ($events as $i=>$e) {
            $e['sequence']=$i+1;$e['previous_hash']=$prev;$e['event_hash']=$this->eventHash($e);
            $prev=$e['event_hash'];$sealed[]=$e;
        }
        $trace=['trace_schema'=>'ithink.constraint-proof-trace','trace_version'=>'1.0.0',
            'engine_version'=>self::VERSION,'operation'=>$op,'expression'=>$expr,'context'=>$ctx,
            'domains'=>$domains,'events'=>$sealed,'summary'=>$summary,'input_issues'=>$issues,
            'assurance'=>['hash_chain_integrity_only'=>true,'producer_identity_proven'=>false,
                'trusted_timestamp_proven'=>false,'scientific_truth_proven'=>false,'independent_replay_required'=>true],
            'final_hash'=>$prev];
        $trace['trace_id']=hash('sha256',$this->canonical($trace));
        return $trace;
    }

    private function evalNode(array $node,array $ctx,string $path,array &$events): ?bool
    {
        $v=$this->evaluate($node,$ctx);
        $events[]=['type'=>'EXPRESSION_NODE_EVALUATED','path'=>$path,
            'operator'=>$node['op']??(array_key_first($node)?:'unknown'),
            'result'=>$this->label($v),'node_hash'=>hash('sha256',$this->canonical($node))];
        foreach (['args','arg','left','right'] as $key) {
            if (!isset($node[$key])) continue;
            $children=$key==='args'?$node[$key]:[$node[$key]];
            foreach ($children as $i=>$child) if (is_array($child))
                $this->evalNode($child,$ctx,$path.'.'.$key.'.'.$i,$events);
        }
        return $v;
    }

    private function evaluate(array $n,array $ctx): ?bool
    {
        if (array_key_exists('bool',$n)) return is_bool($n['bool'])?$n['bool']:null;
        $op=$n['op']??null;
        if ($op==='exists') return array_key_exists((string)($n['var']??''),$ctx);
        if ($op==='not') {$v=$this->evaluate($n['arg'],$ctx);return $v===null?null:!$v;}
        if ($op==='and'||$op==='or') {
            $unknown=false;
            foreach ($n['args'] as $child) {$v=$this->evaluate($child,$ctx);
                if ($op==='and'&&$v===false)return false;if($op==='or'&&$v===true)return true;
                if($v===null)$unknown=true;}
            return $unknown?null:($op==='and');
        }
        if ($op==='compare') {
            $a=$this->operand($n['left'],$ctx);$b=$this->operand($n['right'],$ctx);
            if(!$a['known']||!$b['known'])return null;$x=$a['value'];$y=$b['value'];
            return match($n['operator']) {
                'eq'=>get_debug_type($x)===get_debug_type($y)&&$x===$y,
                'neq'=>!(get_debug_type($x)===get_debug_type($y)&&$x===$y),
                'gt'=>$this->numeric($x,$y)?$x>$y:null,'gte'=>$this->numeric($x,$y)?$x>=$y:null,
                'lt'=>$this->numeric($x,$y)?$x<$y:null,'lte'=>$this->numeric($x,$y)?$x<=$y:null,
                'in'=>is_array($y)?in_array($x,$y,true):null,
                'not_in'=>is_array($y)?!in_array($x,$y,true):null,default=>null};
        }
        return null;
    }
    private function operand(array $n,array $ctx): array {
        if(array_key_exists('value',$n))return ['known'=>true,'value'=>$n['value']];
        if(array_key_exists('set',$n))return ['known'=>true,'value'=>$n['set']];
        if(isset($n['var'])&&array_key_exists($n['var'],$ctx))return ['known'=>true,'value'=>$ctx[$n['var']]];
        return ['known'=>false,'value'=>null];
    }
    private function validate(array $expr,array $domains,int $limit): array {
        $issues=[];if($limit<1)$issues[]=['code'=>'LIMIT_INVALID','path'=>'maxAssignments'];
        $this->validateNode($expr,'expression',$issues);
        foreach($domains as $name=>$d) {
            if(!is_string($name)||!is_array($d)||!is_array($d['values']??null)||!is_bool($d['closed']??null))
                {$issues[]=['code'=>'DOMAIN_INVALID','path'=>'domains.'.$name];continue;}
            foreach($d['values'] as $i=>$v)if(!is_scalar($v)&&$v!==null)
                $issues[]=['code'=>'DOMAIN_VALUE_INVALID','path'=>'domains.'.$name.'.values.'.$i];
        }
        return $issues;
    }
    private function validateNode(array $n,string $p,array &$issues): void {
        if(array_key_exists('bool',$n)||array_key_exists('value',$n)||array_key_exists('set',$n))return;
        if(isset($n['var'])){if(!is_string($n['var'])||$n['var']==='')$issues[]=['code'=>'VAR_INVALID','path'=>$p];return;}
        $op=$n['op']??null;
        if($op==='and'||$op==='or'){if(!is_array($n['args']??null)||!$n['args']){$issues[]=['code'=>'ARGS_INVALID','path'=>$p.'.args'];return;}
            foreach($n['args'] as $i=>$c)if(is_array($c))$this->validateNode($c,$p.'.args.'.$i,$issues);else$issues[]=['code'=>'CHILD_INVALID','path'=>$p.'.args.'.$i];}
        elseif($op==='not'){if(is_array($n['arg']??null))$this->validateNode($n['arg'],$p.'.arg',$issues);else$issues[]=['code'=>'NOT_ARG_INVALID','path'=>$p.'.arg'];}
        elseif($op==='exists'){if(!is_string($n['var']??null))$issues[]=['code'=>'EXISTS_VAR_INVALID','path'=>$p.'.var'];}
        elseif($op==='compare'){if(!in_array($n['operator']??null,['eq','neq','gt','gte','lt','lte','in','not_in'],true)||!is_array($n['left']??null)||!is_array($n['right']??null))$issues[]=['code'=>'COMPARE_INVALID','path'=>$p];
            else{$this->validateNode($n['left'],$p.'.left',$issues);$this->validateNode($n['right'],$p.'.right',$issues);}}
        else $issues[]=['code'=>'OPERATOR_UNSUPPORTED','path'=>$p.'.op'];
    }
    private function variables(array $n): array {
        $out=[];if(isset($n['var'])&&is_string($n['var'])&&($n['op']??null)!=='exists')$out[]=$n['var'];
        foreach(['left','right','arg'] as $k)if(isset($n[$k])&&is_array($n[$k]))$out=array_merge($out,$this->variables($n[$k]));
        if(isset($n['args'])&&is_array($n['args']))foreach($n['args'] as $c)if(is_array($c))$out=array_merge($out,$this->variables($c));
        return array_values(array_unique($out));
    }
    private function enumerate(array $vars,array $domains,int $i,array $a,callable $visit): bool {
        if($i>=count($vars))return $visit($a);$v=$vars[$i];
        foreach($domains[$v]['values'] as $x){$next=$a;$next[$v]=$x;if(!$this->enumerate($vars,$domains,$i+1,$next,$visit))return false;}return true;
    }
    private function allClosed(array $vars,array $domains): bool {
        foreach($vars as $v)if(!isset($domains[$v])||($domains[$v]['closed']??false)!==true)return false;return true;
    }
    private function eventHash(array $e): string {unset($e['event_hash']);return hash('sha256',$this->canonical($e));}
    private function canonical(mixed $v): string {return json_encode($this->sort($v),JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_PRESERVE_ZERO_FRACTION|JSON_THROW_ON_ERROR);}
    private function sort(mixed $v): mixed {if(!is_array($v))return $v;if(array_is_list($v))return array_map(fn($x)=>$this->sort($x),$v);ksort($v,SORT_STRING);foreach($v as $k=>$x)$v[$k]=$this->sort($x);return $v;}
    private function label(?bool $v): string {return $v===true?'TRUE':($v===false?'FALSE':'UNKNOWN');}
    private function numeric(mixed $a,mixed $b): bool {return (is_int($a)||is_float($a))&&(is_int($b)||is_float($b));}
    private function verifyResult(string $s,int $n,array $issues): array {return ['status'=>$s,'events_hash_verified'=>$n,
        'independent_replay_completed'=>$s==='VERIFIED','issues'=>$issues,'producer_identity_proven'=>false,'scientific_truth_proven'=>false];}
}
