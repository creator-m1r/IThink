<?php
declare(strict_types=1);
/**
 * Правила путей длины 2 на картине мира (П-40, E-62): r1(x,y) ∧ r2(y,z) ⇒ r3(x,z) по rita_relation, доля и поддержка;
 * «новые» — выводы, которых нет ни в связях, ни в rita_derived. Как источник знаний не годится (≈30 % верных), как поиск
 * ошибок — да: неверный вывод сильного правила указывает на ошибку посылки (единица вместо величины, омоним).
 *   php Rita/tools/path-rules.php <база.sqlite> [поддержка=3] [доля=0.3] [выводы.json]
 */
$p=new PDO('sqlite:'.$argv[1]); $minSup=(int)($argv[2]??3); $minConf=(float)($argv[3]??0.3);
$E=[]; $have=[];
foreach($p->query("SELECT subj,rel,obj FROM rita_relation WHERE rel NOT IN ('disjoint')") as $r){ $E[$r['subj']][]=[$r['rel'],$r['obj']]; $have[$r['subj'].'|'.$r['rel'].'|'.$r['obj']]=1; }
$known=$have; foreach($p->query("SELECT subj,rel,obj FROM rita_derived") as $r) $known[$r['subj'].'|'.$r['rel'].'|'.$r['obj']]=1;
$pair=[]; // x|z => [rels]
foreach($have as $k=>$_){ [$s,$r,$o]=explode('|',$k); $pair[$s.'|'.$o][]=$r; }
$body=[]; $sup=[]; $pred=[];
foreach($E as $x=>$out) foreach($out as [$r1,$y]) foreach($E[$y]??[] as [$r2,$z]){ if($z===$x) continue;
  $b="$r1.$r2"; $body[$b][$x.'|'.$z]=1; }
$rules=[];
foreach($body as $b=>$xz){ $n=count($xz); $cnt=[];
  foreach($xz as $k=>$_) foreach($pair[$k]??[] as $r3) $cnt[$r3]=($cnt[$r3]??0)+1;
  foreach($cnt as $r3=>$c){ if($c<$minSup) continue; $conf=$c/$n; if($conf<$minConf) continue;
    $new=[]; foreach($xz as $k=>$_){ [$x,$z]=explode('|',$k); if(!isset($known["$x|$r3|$z"])) $new[]="$x $r3 $z"; }
    $rules[]=[$b,$r3,$c,$n,round($conf,3),count($new),$new]; } }
usort($rules,fn($a,$b)=>$b[4]<=>$a[4]);
foreach($rules as $r) echo "$r[0] ⇒ $r[1]  поддержка $r[2] из $r[3] (".($r[4]*100)."%), новых $r[5]\n";
file_put_contents($argv[4]??'/dev/null', json_encode($rules, JSON_UNESCAPED_UNICODE));
