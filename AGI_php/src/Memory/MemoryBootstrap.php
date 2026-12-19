<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use RuntimeException;

/**
 * One-time, idempotent importer for the legacy JSON seed files.
 * JSON files remain source material; runtime reads and writes go to SQL.
 */
final class MemoryBootstrap
{
    public static function importLegacyKnowledgeDirectory(MemoryRepository $memory, string $knowledgeDirectory): array
    {
        $rulesPath = rtrim($knowledgeDirectory, DIRECTORY_SEPARATOR) . '/rules/rules.json';
        $episodesPath = rtrim($knowledgeDirectory, DIRECTORY_SEPARATOR) . '/episodes/episodes.json';
        $rules = self::readJson($rulesPath, 'rules');
        $episodes = self::readJson($episodesPath, 'episodes');
        $rulesHash = hash_file('sha256', $rulesPath);
        $episodesHash = hash_file('sha256', $episodesPath);
        if (!is_string($rulesHash) || !is_string($episodesHash)) {
            throw new RuntimeException('Cannot calculate legacy seed file hashes');
        }
        $rulesSourceId = 'legacy-rules-' . substr($rulesHash, 0, 24);
        $episodesSourceId = 'legacy-episodes-' . substr($episodesHash, 0, 24);
        if (!$memory->hasSource($rulesSourceId)) {
            $memory->addSource(['source_id' => $rulesSourceId, 'source_type' => 'file', 'title' => 'Legacy rules seed JSON', 'locator' => $rulesPath, 'content_hash' => $rulesHash]);
        }
        if (!$memory->hasSource($episodesSourceId)) {
            $memory->addSource(['source_id' => $episodesSourceId, 'source_type' => 'file', 'title' => 'Legacy episodes seed JSON', 'locator' => $episodesPath, 'content_hash' => $episodesHash]);
        }

        $importedRules = 0;
        foreach (($rules['rules'] ?? []) as $index => $rule) {
            if (!is_array($rule)) {
                throw new RuntimeException('Legacy rule at index ' . $index . ' is not an object');
            }
            $id = (string) ($rule['rule_id'] ?? ('legacy-rule-' . str_pad((string) ($index + 1), 5, '0', STR_PAD_LEFT)));
            if ($memory->getRecord($id) !== null) {
                continue;
            }
            $memory->storeRecord([
                'record_id' => $id,
                'namespace' => 'legacy_import',
                'record_type' => 'rule',
                'logical_key' => $id,
                'title' => (string) ($rule['rule'] ?? $id),
                'content' => $rule,
                'status' => (string) ($rule['status'] ?? 'candidate'),
                'created_at' => (string) ($rule['created'] ?? gmdate('Y-m-d\TH:i:s\Z')),
                'created_by' => 'legacy-json-import',
                'change_reason' => 'import_from_legacy_rules_json',
            ]);
            $memory->linkSource($id, $rulesSourceId, 'legacy_seed');
            $importedRules++;
        }

        $importedEpisodes = 0;
        foreach (($episodes['episodes'] ?? []) as $index => $episode) {
            if (!is_array($episode)) {
                throw new RuntimeException('Legacy episode at index ' . $index . ' is not an object');
            }
            $id = (string) ($episode['episode_id'] ?? ('legacy-episode-' . str_pad((string) ($index + 1), 5, '0', STR_PAD_LEFT)));
            if (!$memory->hasEpisode($id)) {
                $memory->recordEpisode($id, $episode, isset($episode['tick']) ? (int) $episode['tick'] : null, (string) ($episode['status'] ?? 'candidate'));
                $importedEpisodes++;
            }
            $memory->linkEpisodeSource($id, $episodesSourceId, 'legacy_seed');
        }

        return [
            'status' => 'IMPORT_COMPLETED',
            'rules_imported' => $importedRules,
            'episodes_imported' => $importedEpisodes,
            'source_files' => [$rulesPath, $episodesPath],
            'source_ids' => [$rulesSourceId, $episodesSourceId],
            'note' => 'The JSON seed files were read; the SQL database is the runtime memory store.',
        ];
    }

    private static function readJson(string $path, string $expectedKey): array
    {
        if (!is_file($path)) {
            throw new RuntimeException('Legacy knowledge file not found: ' . $path);
        }
        $decoded = json_decode((string) file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($decoded) || !is_array($decoded[$expectedKey] ?? null)) {
            throw new RuntimeException('Legacy knowledge file has invalid structure: ' . $path);
        }
        return $decoded;
    }
}
