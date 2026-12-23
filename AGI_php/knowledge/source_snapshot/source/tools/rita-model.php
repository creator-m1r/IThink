<?php
declare(strict_types=1);
// Рита проектирует предмет (D-489m): php Rita/tools/rita-model.php "<предмет>" [param=value ...]
// Название → понятие → сборщик → мерило → Rita/var/lab/models/<понятие>.json (модель + проверка). Вход урока учителя.
putenv('RITA_AUTOSYNC=off'); putenv('RITA_NET=off');
$root = dirname(__DIR__);
require_once $root . '/brain/infra/RitaMemory.php';
require_once $root . '/brain/competences/modeling/RitaShapeComposer.php';
require_once $root . '/brain/competences/modeling/RitaShapeCheck.php';

$word = (string)($argv[1] ?? '');
$params = [];
foreach (array_slice($argv, 2) as $a) if (preg_match('/^(\w+)=([-\d.]+)$/', $a, $m)) $params[$m[1]] = (float)$m[2];
$mem = RitaMemory::open(getenv('RITA_DB') ?: null);
$mem->deploy();
$comp = new RitaShapeComposer($mem);
$chk = new RitaShapeCheck($mem);
$concept = $comp->resolve($word);
if ($concept === null) { echo $chk->word('notfound') . ': ' . $word . "\n"; exit(2); }
$model = $comp->compose($concept, $params);
if ($model === null) { echo $chk->word('unknown') . ' ' . $concept . "\n"; exit(3); }
$model['check'] = $chk->check($model);
$model['word'] = $word;
$dir = $root . '/var/lab/models';
@mkdir($dir, 0777, true);
$file = $dir . '/' . str_replace(':', '_', $concept) . '.json';
file_put_contents($file, json_encode($model, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
echo $word . ' → ' . $concept . "\n";
foreach ($model['parts'] as $p)
    printf("  %-14s %-8s центр (%s) размер (%s)%s\n", $p['part'], $p['prim'], implode(', ', $p['pos']), implode(' × ', $p['size']), array_filter($p['rot']) ? ' поворот (' . implode(', ', $p['rot']) . ')' : '');
$c = $model['check'];
echo '  габариты: ' . json_encode($c['dims'], JSON_UNESCAPED_UNICODE) . "\n";
echo '  ' . $chk->word('score') . ': ' . $c['score'] . '  ' . json_encode($c['axes']) . "\n";
foreach ($c['problems'] as $pr) echo '  ✗ ' . $pr . "\n";
echo '  ' . $chk->word('saved') . ': ' . $file . "\n";
