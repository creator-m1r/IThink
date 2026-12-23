<?php
declare(strict_types=1);
/**
 * Понятия с одинаковым полным именем из разных файлов (П-161, E-83): двойники — общий узкий род (видов у рода не больше 30)
 * или один — вид другого; остальное — омонимы без уточнения. Двойников — в сомнения (одно понятие — один владелец), омонимам —
 * уточнение имени. Голое общее имя у собственных имён («цивилизация» для Древнего Египта) — ошибка имени.
 *   php -d memory_limit=2G Rita/tools/name-twins.php <база.sqlite> [сколько показать]
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
$m=RitaMemory::open($argv[1]); $w=new RitaWorld($m,new RitaTrace());
$g=[]; foreach($m->rows("SELECT id, head, mods, tail FROM rita_concept WHERE id LIKE 'obj:%'") as $r) $g[$r['head'].'|'.$r['mods'].'|'.$r['tail']][]=$r['id'];
$fan=[]; foreach($m->rows("SELECT obj, count(*) n FROM rita_relation WHERE rel='is_a' GROUP BY obj") as $r) $fan[$r['obj']]=(int)$r['n'];
$narrow=fn($x)=>$x!==null && ($fan[$x]??0)<=30;
$dup=[];$hom=[];
foreach($g as $name=>$ids){ if(count($ids)<2) continue; $pairDup=false;
  for($i=0;$i<count($ids);$i++) for($j=$i+1;$j<count($ids);$j++){ [$a,$b]=[$ids[$i],$ids[$j]];
    $ga=$w->genus($a); $gb=$w->genus($b);
    if(($ga!==null && $ga===$gb && $narrow($ga)) || $w->isa($a,$b) || $w->isa($b,$a)) $pairDup=true; }
  if($pairDup) $dup[$name]=$ids; else $hom[$name]=$ids; }
echo "двойники (общий род): ".count($dup).", омонимы (роды разные): ".count($hom)."\n";
$k=0; foreach($dup as $n=>$ids){ if($k++>=int($argv[2]??12)) break; echo "  Д ".explode('|',$n)[0]." ".explode('|',$n)[1].": ".implode(', ',$ids)."\n"; }
$k=0; foreach($hom as $n=>$ids){ if($k++>=8) break; echo "  О ".explode('|',$n)[0].": ".implode(', ',$ids)."\n"; }
function int($x){return (int)$x;}
