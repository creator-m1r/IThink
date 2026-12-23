<?php
declare(strict_types=1);
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorCanonical.php';

function same($expected, $actual): void
{
    if ($expected !== $actual) throw new RuntimeException('Values differ: ' . var_export([$expected, $actual], true));
}
function rejects(callable $call): void
{
    try { $call(); } catch (InvalidArgumentException $e) { return; }
    throw new RuntimeException('Expected InvalidArgumentException');
}

$abc = 'sha256:ba7816bf8f01cfea414140de5dae2223b00361a396177a9cb410ff61f20015ad';
$root = 'sha256:83af0bfb0b1524b757b407648ee347a81b62236701446592610e1615195b70b7';
$manifest = [
    'schemaVersion' => 'rita-mirror/1',
    'source' => ['id' => 'test-source', 'scope' => 'knowledge', 'version' => 'v1'],
    'revision' => ['epoch' => 'epoch-1', 'sequence' => '42'],
    'timestamp' => '2026-10-28T12:00:00.000Z',
    'hash' => $root,
    'objects' => [['id' => 'sample', 'size' => '3', 'hash' => $abc]],
    'status' => 'complete',
];
same($abc, RitaMirrorCanonical::sha256('abc'));
same($root, RitaMirrorCanonical::sha256("sample 3 $abc\n"));
RitaMirrorCanonical::validateManifest($manifest, ['sample' => 'abc']);
same($abc, RitaMirrorCanonical::manifestHash('abc'));
RitaMirrorCanonical::verifyManifestHash('abc', $abc);
rejects(fn() => RitaMirrorCanonical::verifyManifestHash('ab', $abc));
rejects(fn() => RitaMirrorCanonical::verifyManifestHash('abd', $abc));
rejects(fn() => RitaMirrorCanonical::verifyManifestHash('abc', 'invalid'));
if (RitaMirrorCanonical::manifestHash('abc') === RitaMirrorCanonical::manifestHash("abc\n")) throw new RuntimeException('Manifest bytes ignored');

$rows = [['z' => null, 'a' => ''], ['имя' => 'Мир', 'n' => -12, 'b' => true]];
$bytes = "rita-records/1\n2:r2:1:as0:1:znr3:1:bb11:ni-12;6:имяs6:Мир";
same($bytes, RitaMirrorCanonical::records($rows));
same('sha256:571777cf1e8873c46570d47a3b4fdaa5ac324c7414725606e8ea197b85d05677', RitaMirrorCanonical::sha256($bytes));
same($bytes, RitaMirrorCanonical::records([['b' => true, 'n' => -12, 'имя' => 'Мир'], ['a' => '', 'z' => null]]));
same("rita-records/1\n0:", RitaMirrorCanonical::records([]));
same("rita-records/1\n1:r0:", RitaMirrorCanonical::records([[]]));
if (RitaMirrorCanonical::records([['a' => null]]) === RitaMirrorCanonical::records([['a' => '']]) ||
    RitaMirrorCanonical::records([['a' => null]]) === RitaMirrorCanonical::records([[]]) ||
    RitaMirrorCanonical::records([['a' => 1]]) === RitaMirrorCanonical::records([['a' => '1']])) throw new RuntimeException('Types collapsed');
foreach ([1.0, [], new stdClass(), "\xff"] as $value) rejects(fn() => RitaMirrorCanonical::records([['x' => $value]]));
rejects(fn() => RitaMirrorCanonical::records([["\xff" => 'x']]));
rejects(fn() => RitaMirrorCanonical::records([['1' => 'x']]));

$bad = $manifest; $bad['extra'] = true; rejects(fn() => RitaMirrorCanonical::validateManifest($bad, ['sample' => 'abc']));
$bad = $manifest; $bad['schemaVersion'] = 'rita-mirror/2'; rejects(fn() => RitaMirrorCanonical::validateManifest($bad, ['sample' => 'abc']));
$bad = $manifest; unset($bad['source']['version']); rejects(fn() => RitaMirrorCanonical::validateManifest($bad, ['sample' => 'abc']));
$bad = $manifest; $bad['source']['scope'] = 'other'; rejects(fn() => RitaMirrorCanonical::validateManifest($bad, ['sample' => 'abc']));
$bad = $manifest; $bad['source']['id'] = '..'; rejects(fn() => RitaMirrorCanonical::validateManifest($bad, ['sample' => 'abc']));
$bad = $manifest; $bad['revision']['sequence'] = '01'; rejects(fn() => RitaMirrorCanonical::validateManifest($bad, ['sample' => 'abc']));
$bad = $manifest; $bad['revision']['sequence'] = str_repeat('9', 21); rejects(fn() => RitaMirrorCanonical::validateManifest($bad, ['sample' => 'abc']));
$bad = $manifest; $bad['timestamp'] = '2026-02-29T12:00:00.000Z'; rejects(fn() => RitaMirrorCanonical::validateManifest($bad, ['sample' => 'abc']));
$bad = $manifest; $bad['status'] = 'online'; rejects(fn() => RitaMirrorCanonical::validateManifest($bad, ['sample' => 'abc']));
$bad = $manifest; $bad['objects'] = []; rejects(fn() => RitaMirrorCanonical::validateManifest($bad, []));
$bad = $manifest; $bad['objects'][0]['size'] = 3; rejects(fn() => RitaMirrorCanonical::validateManifest($bad, ['sample' => 'abc']));
$bad = $manifest; $bad['objects'][0]['hash'] = strtoupper($abc); rejects(fn() => RitaMirrorCanonical::validateManifest($bad, ['sample' => 'abc']));
$bad = $manifest; $bad['hash'] = $abc; rejects(fn() => RitaMirrorCanonical::validateManifest($bad, ['sample' => 'abc']));
$bad = $manifest; $bad['objects'][] = $bad['objects'][0]; rejects(fn() => RitaMirrorCanonical::validateManifest($bad, ['sample' => 'abc', 'other' => 'abc']));
$two = $manifest;
$two['objects'] = [['id' => 'a', 'size' => '3', 'hash' => $abc], ['id' => 'z', 'size' => '3', 'hash' => $abc]];
$two['hash'] = RitaMirrorCanonical::sha256("a 3 $abc\nz 3 $abc\n");
RitaMirrorCanonical::validateManifest($two, ['z' => 'abc', 'a' => 'abc']);
$two['objects'] = array_reverse($two['objects']);
rejects(fn() => RitaMirrorCanonical::validateManifest($two, ['a' => 'abc', 'z' => 'abc']));
rejects(fn() => RitaMirrorCanonical::validateManifest($manifest, ['sample' => 'abd']));
rejects(fn() => RitaMirrorCanonical::validateManifest($manifest, ['sample' => 'ab']));
rejects(fn() => RitaMirrorCanonical::validateManifest($manifest, ['sample' => 'abc', 'extra' => '']));
rejects(fn() => RitaMirrorCanonical::validateManifest($manifest, ['wrong' => 'abc']));
rejects(fn() => RitaMirrorCanonical::validateManifest($manifest, ['sample' => "abc\n"]));
