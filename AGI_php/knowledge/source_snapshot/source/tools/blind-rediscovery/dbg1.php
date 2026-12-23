<?php
require 'Rita/brain/core/think/RitaThink.php';
$dir = $argv[1];
@mkdir($dir, 0777, true);
$m = RitaMemory::open($dir.'/b.sqlite'); $m->deploy(null, $dir.'/mem');
$r = new RitaThink($m, null);
$texts = ['Трава мокрая, потому что ночью шёл дождь.', 'Дорога скользкая, потому что выпал снег. Поэтому машины едут медленно.', 'Почему трава мокрая?', 'Почему машины едут медленно?', 'Почему дорога скользкая?'];
foreach ($texts as $t) { $rep = $r->think('cz', $t, ['now'=>'12:00'])['reply']; echo "Q: $t\nA: $rep\n\n"; }
echo "causes in board:\n";
foreach ($m->rows("SELECT turn, body FROM rita_board WHERE session='cz' AND kind='cause'") as $row) echo $row['turn'].' '.$row['body']."\n";
echo "distinct turns: ".$m->value("SELECT COUNT(DISTINCT turn) FROM rita_board WHERE session='cz'")."\n";
