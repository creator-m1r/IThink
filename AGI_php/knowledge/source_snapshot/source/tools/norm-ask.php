<?php
declare(strict_types=1);
/**
 * Вопрос о норме → строка rita_draw_rule по словам предмета, параметра и кода (вес слова — редкость) — опыт П-38, E-64.
 * Ворота --gate: найдено не меньше MINW слов и не меньше доли COV слов вопроса (иначе — отказ). Наборы:
 * Rita/tests/norm-questions/questions.json (нормы, want — образец ответа) и general.json (обычные вопросы: ждём отказ).
 *   COV=0.5 MINW=2 php Rita/tools/norm-ask.php <база.sqlite> <набор.json> [--gate] [--show]
 */
$p=new PDO('sqlite:'.$argv[1]); $qs=json_decode(file_get_contents($argv[2]),true); $show=in_array('--show',$argv);
$stem=fn($w)=>mb_substr($w,0,max(3,min(6,mb_strlen($w)-2)));
$toks=function($s) use($stem){ preg_match_all('/[\p{L}\d.,:]+/u',mb_strtolower($s),$m); $o=[]; foreach($m[0] as $w){ $w=trim($w,'.,:'); if(mb_strlen($w)<2) continue; $o[]=preg_match('/\d/',$w)?$w:$stem($w);} return array_values(array_unique($o)); };
$stop=array_flip(array_map($stem,['какой','какая','какое','какие','каком','какую','сколько','бывает','бывают','дать','проводят','наносят','чертеже','чертежа','расстоянии','допускается']));
$rows=$p->query("SELECT id,code,subject,param,value,unit,action,standard,system FROM rita_draw_rule WHERE kind IN ('value','rule') AND system IN ('ESKD','BOTH')")->fetchAll(PDO::FETCH_ASSOC);
$df=[]; $rt=[];
foreach($rows as $i=>$r){ $t=$toks($r['subject'].' '.$r['param'].' '.str_replace(['.','_'],' ',$r['code'])); $rt[$i]=array_flip($t); foreach($t as $w) $df[$w]=($df[$w]??0)+1; }
$N=count($rows); $ok=0;
foreach($qs as $q){ $qt=array_filter($toks($q['q']),fn($w)=>!isset($stop[$w]));
  $best=null;$bs=0;$bc=0; foreach($rows as $i=>$r){ $s=0;$c=0; foreach($qt as $w) if(isset($rt[$i][$w])) {$s+=log($N/$df[$w]);$c++;} if($s>$bs){$bs=$s;$best=$r;$bc=$c;} }
  $gate=in_array('--gate',$GLOBALS['argv']); $known=count(array_filter($qt,fn($w)=>isset($df[$w])));
  $cov=(float)(getenv('COV')?:1); $min=(int)(getenv('MINW')?:2);
  if($gate && ($bc<$min || $bc < $cov*count($qt))) $best=null;
  $ans=$best? "{$best['param']} {$best['subject']} — {$best['value']} {$best['unit']} ({$best['standard']})":'—';
  $hit=$q['want']==='^$' ? $best===null : ($best && preg_match('~'.$q['want'].'~u',$best['value'].' '.$best['action'])); $ok+=$hit;
  if($show) echo ($hit?'✓ ':'✗ ').$q['q']."\n    ".mb_substr($ans,0,160)."\n";
}
echo "Нормы в разговоре: $ok из ".count($qs)."\n";
