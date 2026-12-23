<?php
declare(strict_types=1);
// Исполнитель проверочного набора минимальной машины на PHP: читает JSON набора (Rita/machine/tests/*.json) и
// программы Rita/machine/programs/*.rmp, печатает JSON результатов по случаям. Сравнивает с ожиданием
// Rita/tests/rita-machine.test.mjs — вместе с результатами интерпретатора на JavaScript.
require_once __DIR__ . '/../brain/knowledge/rules/RitaMachine.php';

$suite = json_decode((string)file_get_contents($argv[1]), true, 512, JSON_THROW_ON_ERROR);
$programs = [];
foreach (glob(__DIR__ . '/../machine/programs/*.rmp') as $file) $programs[] = RitaMachineText::parse((string)file_get_contents($file));
foreach ($suite['programs'] ?? [] as $text) $programs[] = RitaMachineText::parse($text);
$out = ['cases' => [], 'rejects' => [], 'formats' => []];
foreach ($programs as $p) $out['formats'][$p['id'] . '@' . $p['version']] = RitaMachineText::format($p);
foreach ($suite['cases'] ?? [] as $case) {
    $machine = new RitaMachine($programs, new RitaMachineMemory($suite['memory'] ?? []));
    $r = $machine->run($case['prog'], $case['input'] ?? [], $case['opts'] ?? []);
    if (isset($case['memoryAfter'])) $r['memory'] = $machine->memory()->tables();
    $out['cases'][$case['id']] = $r;
}
foreach ($suite['rejects'] ?? [] as $id => $text) {
    try { RitaMachineText::parse($text); $out['rejects'][$id] = null; }
    catch (InvalidArgumentException $e) { $out['rejects'][$id] = $e->getMessage(); }
}
echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR), "\n";
