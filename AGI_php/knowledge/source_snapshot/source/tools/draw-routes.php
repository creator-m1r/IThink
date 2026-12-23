<?php
declare(strict_types=1);
/**
 * Готовность алгоритмов rita_draw_rule (П-50, E-73): для каждого — положения дел из условий его шагов, нужных правил и
 * связей (первые значения ключей и каждое значение по очереди); готов — хоть в одном. Сводка: недостающие правила в лучшем
 * положении дел, готовые, не готовые из-за конфликта и из-за отсутствия правил.
 *   php -d memory_limit=2G Rita/tools/draw-routes.php <база.sqlite> [--show]
 */
require __DIR__ . '/../brain/infra/RitaMemory.php'; require_once __DIR__ . '/../brain/knowledge/rules/RitaDrawRules.php';
$m=RitaMemory::open($argv[1]); $r=new RitaDrawRules($m);
$tot=0;$ready=0;$byConf=0;$byMiss=0; $show=in_array('--show',$argv);
foreach ($r->procedures() as $proc) {
  $vals=[];
  foreach ($m->rows("SELECT cond, needs FROM rita_draw_rule WHERE kind='step' AND proc=?",[$proc]) as $s) {
    foreach (RitaDrawRules::parse((string)$s['cond']) ?? [] as [$k,$op,$v]) if ($op==='=') foreach (explode('|',$v) as $x) $vals[$k][$x]=1;
    foreach (array_filter(explode(' ',(string)$s['needs'])) as $c) foreach ($m->rows("SELECT cond FROM rita_rule_link WHERE from_code=? UNION SELECT cond FROM rita_draw_rule WHERE code=?",[$c,$c]) as $l)
      foreach (RitaDrawRules::parse((string)$l['cond']) ?? [] as [$k,$op,$v]) if ($op==='=') foreach (explode('|',$v) as $x) $vals[$k][$x]=1; elseif (in_array($op,['>','>=','<','<='])) $vals[$k][$op==='<'||$op==='<='?'0.5':'1000']=1;
  }
  // каждое значение каждого ключа по очереди при первых значениях остальных
  $base=[]; foreach ($vals as $k=>$xs) $base[$k]=array_key_first($xs);
  $ctxs=[$base]; foreach ($vals as $k=>$xs) foreach (array_slice(array_keys($xs),1) as $x) $ctxs[]=[$k=>$x]+$base;
  $ok=false; $lastC=0; $lastM=PHP_INT_MAX;
  foreach ($ctxs as $ctx) { $ro=$r->route($proc,array_map('strval',$ctx)); if ($ro['steps']===[]) continue; if ($ro['ready']) { $ok=true; $lastM=0; break; } $lastC=count($ro['conflicts']); $lastM=min($lastM,count($ro['missing'])); }
  $GLOBALS['sumM']=($GLOBALS['sumM']??0)+($lastM===PHP_INT_MAX?0:$lastM);
  $tot++; if ($ok) $ready++; else { if ($lastC) $byConf++; if ($lastM) $byMiss++; if ($show) echo "  $proc: конфликтов $lastC, нет правил $lastM\n"; }
}
echo "недостающих правил (лучшее положение дел) ".$GLOBALS['sumM'].", алгоритмов $tot, готов хоть в одном положении дел $ready, не готовы: с конфликтом $byConf, без правил $byMiss\n";
