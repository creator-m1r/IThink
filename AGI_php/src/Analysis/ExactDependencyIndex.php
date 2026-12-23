<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;
use IThink\AgiPhp\Memory\MemoryRepository;

/**
 * AL-272-76 — deterministic exact-ObjectRef index over verified manifest versions.
 *
 * The caller is responsible for loading each manifest at its exact revision and
 * verifying its stored SHA-256 before passing it here. This class never performs
 * owner resolution, persistence, network access or scientific validation.
 */
final class ExactDependencyIndex
{
    private const REF_FIELDS = ['owner_id','object_type','stable_id','revision_id'];

    /**
     * @param list<array{record_id:string,version_no:int,content_hash:string,content:array<string,mixed>}> $manifestVersions
     * @return array{status:string,index:array<string,list<array<string,mixed>>>,manifest_count:int,input_binding_count:int,diagnostics:list<array<string,string>>}
     */
    public function build(array $manifestVersions): array
    {
        if (!array_is_list($manifestVersions)) {
            throw new InvalidArgumentException('AL27276_MANIFEST_VERSIONS_MUST_BE_LIST');
        }

        $index = [];
        $seenVersions = [];
        $bindingCount = 0;
        $diagnostics = [];

        foreach ($manifestVersions as $manifestPosition => $version) {
            if (!is_array($version)
                || !is_string($version['record_id'] ?? null) || trim($version['record_id']) === ''
                || !is_int($version['version_no'] ?? null) || $version['version_no'] < 1
                || !is_string($version['content_hash'] ?? null)
                || preg_match('/\A[a-f0-9]{64}\z/', $version['content_hash']) !== 1
                || !is_array($version['content'] ?? null)
                || array_is_list($version['content'])) {
                throw new InvalidArgumentException('AL27276_MANIFEST_VERSION_ENVELOPE_INVALID:' . $manifestPosition);
            }

            $versionKey = $version['record_id'] . ':' . $version['version_no'];
            if (isset($seenVersions[$versionKey])) {
                throw new InvalidArgumentException('AL27276_DUPLICATE_MANIFEST_VERSION:' . $versionKey);
            }
            $seenVersions[$versionKey] = true;

            $computedHash = hash('sha256', MemoryRepository::encodeCanonical($version['content']));
            if (!hash_equals($version['content_hash'], $computedHash)) {
                $diagnostics[] = [
                    'code' => 'MANIFEST_CONTENT_HASH_MISMATCH',
                    'manifest_version' => $versionKey,
                ];
                continue;
            }

            $manifest = $version['content'];
            if (!is_array($manifest['dossier_ref'] ?? null)
                || !is_array($manifest['inputs'] ?? null)
                || !array_is_list($manifest['inputs'])) {
                $diagnostics[] = [
                    'code' => 'MANIFEST_DEPENDENCY_SCHEMA_INVALID',
                    'manifest_version' => $versionKey,
                ];
                continue;
            }

            $dossierRef = $manifest['dossier_ref'];
            $this->assertObjectRef($dossierRef, 'DOSSIER_REF_INVALID:' . $versionKey);

            foreach ($manifest['inputs'] as $inputPosition => $binding) {
                if (!is_array($binding) || !is_array($binding['object_ref'] ?? null)) {
                    $diagnostics[] = [
                        'code' => 'MANIFEST_INPUT_BINDING_INVALID',
                        'manifest_version' => $versionKey,
                        'input_position' => (string) $inputPosition,
                    ];
                    continue;
                }
                $ref = $binding['object_ref'];
                $this->assertObjectRef($ref, 'INPUT_OBJECT_REF_INVALID:' . $versionKey . ':' . $inputPosition);
                $key = self::objectRefKey($ref);
                $index[$key][] = [
                    'manifest_record_id' => $version['record_id'],
                    'manifest_revision' => $version['version_no'],
                    'manifest_content_hash' => $version['content_hash'],
                    'dossier_ref' => $dossierRef,
                    'dossier_content_hash' => $manifest['dossier_content_hash'] ?? null,
                    'binding' => $binding,
                ];
                $bindingCount++;
            }
        }

        ksort($index, SORT_STRING);
        foreach ($index as &$matches) {
            usort($matches, static function (array $a, array $b): int {
                return [$a['manifest_record_id'], $a['manifest_revision'], $a['binding']['node_id'] ?? '']
                    <=> [$b['manifest_record_id'], $b['manifest_revision'], $b['binding']['node_id'] ?? ''];
            });
        }
        unset($matches);
        usort($diagnostics, static fn(array $a, array $b): int => $a <=> $b);

        return [
            'status' => $diagnostics === [] ? 'INDEX_COMPLETE' : 'INDEX_CONTAINS_UNRESOLVED_MANIFESTS',
            'index' => $index,
            'manifest_count' => count($seenVersions),
            'input_binding_count' => $bindingCount,
            'diagnostics' => $diagnostics,
        ];
    }

    /** @param array<string,mixed> $sourceObjectRef @param array<string,mixed> $index */
    public function findExact(array $sourceObjectRef, array $index): array
    {
        $this->assertObjectRef($sourceObjectRef, 'SOURCE_OBJECT_REF_INVALID');
        $key = self::objectRefKey($sourceObjectRef);
        return $index[$key] ?? [];
    }

    /** @param array<string,mixed> $ref */
    public static function objectRefKey(array $ref): string
    {
        $canonical = [];
        foreach (self::REF_FIELDS as $field) $canonical[$field] = $ref[$field];
        return hash('sha256', MemoryRepository::encodeCanonical($canonical));
    }

    /** @param array<string,mixed> $ref */
    private function assertObjectRef(array $ref, string $errorCode): void
    {
        if (count($ref) !== 4
            || array_diff(array_keys($ref), self::REF_FIELDS) !== []
            || array_diff(self::REF_FIELDS, array_keys($ref)) !== []
            || !is_string($ref['owner_id'] ?? null) || trim($ref['owner_id']) === ''
            || !is_string($ref['object_type'] ?? null) || trim($ref['object_type']) === ''
            || !is_string($ref['stable_id'] ?? null) || trim($ref['stable_id']) === ''
            || !is_int($ref['revision_id'] ?? null) || $ref['revision_id'] < 1) {
            throw new InvalidArgumentException($errorCode);
        }
    }
}
