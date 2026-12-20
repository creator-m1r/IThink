<?php
declare(strict_types=1);

use IThink\AgiPhp\Integration\MirWeb\GitBlobShaVerifier;

require_once dirname(__DIR__) . '/src/Integration/MirWeb/GitBlobShaVerifier.php';

$verifier = new GitBlobShaVerifier();
$content = "hello world\n";
$expected = '3b18e512dba79e4c8300dd08aeb37f8e728b8dad';
$actual = $verifier->calculate($content);

if ($actual !== $expected) {
    throw new RuntimeException('Git blob hash fixture mismatch: ' . $actual);
}
if (!$verifier->verify($content, $actual)) {
    throw new RuntimeException('Exact Git blob hash must verify.');
}
if ($verifier->verify($content . 'x', $actual)) {
    throw new RuntimeException('Changed bytes must not verify.');
}

$failed = false;
try {
    $verifier->assertMatches($content, str_repeat('0', 40));
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'SOURCE_HASH_MISMATCH');
}
if (!$failed) {
    throw new RuntimeException('Hash mismatch must produce a stable failure.');
}

echo "PASS: Git blob SHA verifier fixtures.\n";
