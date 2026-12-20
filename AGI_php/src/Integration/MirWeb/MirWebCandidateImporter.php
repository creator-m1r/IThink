<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Integration\MirWeb;

use IThink\AgiPhp\Memory\MemoryRepository;
use PDO;
use RuntimeException;

/**
 * Imports a single RitaCandidateStore transfer package into IThink's existing
 * versioned SQL memory. It deliberately stores one quarantined candidate
 * record; it does not create active world-model entities or executable skills.
 */
final class MirWebCandidateImporter
{
    public function __construct(
        private PDO $pdo,
        private MemoryRepository $memory,
        private MirWebCandidateAdmissionPolicy $policy = new MirWebCandidateAdmissionPolicy()
    ) {
        if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'sqlite') {
            throw new \InvalidArgumentException('IThink MIR Web transfer currently requires SQLite.');
        }
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    /** @return array{status:string,record_id:string,source_id:string,fingerprint:string} */
    public function importPackage(array $package): array
    {
        $validated = $this->policy->validate($package);
        $record = $this->policy->toMemoryRecord($validated);
        $source = $validated['source'];
        $fingerprint = $validated['fingerprint'];

        $sourceIdentity = implode("\0", [
            (string) $source['url'],
            (string) $source['finalUrl'],
            (string) $source['title'],
            (string) $source['format'],
            (string) $source['extractionVersion'],
        ]);
        $sourceId = 'mirweb-source-' . substr(hash('sha256', $sourceIdentity), 0, 40);

        $sourceExists = $this->pdo->prepare('SELECT 1 FROM memory_sources WHERE source_id=:id');
        $sourceExists->execute([':id' => $sourceId]);
        if ($sourceExists->fetchColumn() === false) {
            $this->memory->addSource([
                'source_id' => $sourceId,
                'source_type' => 'mir_web_rita_candidate_source',
                'title' => (string) $source['title'],
                'locator' => (string) $source['finalUrl'],
                'publisher' => (string) ($source['author'] ?? ''),
                'content_hash' => hash('sha256', (string) $source['url'] . "\0" . (string) $source['finalUrl']),
                'metadata' => [
                    'origin_repository' => 'creator-m1r/mir_web',
                    'source_url' => $source['url'],
                    'format' => $source['format'],
                    'extraction_version' => $source['extractionVersion'],
                ],
                'created_by' => 'mir_web_transfer',
            ]);
        }

        $existing = $this->memory->getRecord($record['record_id']);
        if ($existing === null) {
            $this->memory->storeRecord($record);
            $status = 'IMPORTED_AS_CANDIDATE';
        } else {
            if (($existing['content_hash'] ?? null) !== hash('sha256', MemoryRepository::encodeCanonical($record['content']))) {
                throw new RuntimeException('Deterministic MIR Web candidate ID exists with different content.');
            }
            $status = 'UNCHANGED';
        }

        $this->memory->linkSource($record['record_id'], $sourceId, 'origin');
        return [
            'status' => $status,
            'record_id' => $record['record_id'],
            'source_id' => $sourceId,
            'fingerprint' => $fingerprint,
        ];
    }
}
