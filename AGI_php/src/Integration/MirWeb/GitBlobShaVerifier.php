<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Integration\MirWeb;

use InvalidArgumentException;

/**
 * Verifies exact content against a Git SHA-1 blob object identifier.
 * This computes the Git object hash; it does not access Git or execute commands.
 */
final class GitBlobShaVerifier
{
    public function calculate(string $content): string
    {
        $header = 'blob ' . strlen($content) . "\0";
        return sha1($header . $content);
    }

    public function verify(string $content, string $expectedSha): bool
    {
        if (preg_match('/^[0-9a-f]{40}$/iD', $expectedSha) !== 1) {
            throw new InvalidArgumentException('INVALID_GIT_BLOB_SHA: expected a 40-character hexadecimal SHA-1.');
        }

        return hash_equals(strtolower($expectedSha), $this->calculate($content));
    }

    public function assertMatches(string $content, string $expectedSha): void
    {
        $actual = $this->calculate($content);
        if (!hash_equals(strtolower($expectedSha), $actual)) {
            throw new InvalidArgumentException(sprintf(
                'SOURCE_HASH_MISMATCH: expected %s, calculated %s.',
                strtolower($expectedSha),
                $actual
            ));
        }
    }
}
