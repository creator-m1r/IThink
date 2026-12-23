<?php
declare(strict_types=1);

require_once __DIR__ . '/../../infra/RitaMemory.php';

/** Isolated SQLite inventory audit; never writes to conversational memory. */
final class RitaCommGates
{
    public function __construct(private RitaMemory $mem) {}

    /**
     * Load every comm source twice into isolated SQLite, preserving failures.
     * Condition: a trusted KB directory, with the shared brain schema present.
     * Source: AI Engineer playbook 18, checks 4, 8, 30 and 37; task s-10.
     * Example: RitaCommGates::auditDirectory($kbDirectory);
     */
    public static function auditDirectory(string $directory): array
    {
        $mem = RitaMemory::open(':memory:');
        $files = glob(rtrim($directory, '/') . '/99-comm-*.sql');
        if ($files === false || $files === []) {
            return ['status' => 'unknown', 'issues' => [['code' => 'files.missing']]];
        }
        sort($files, SORT_STRING);
        $loads = [];
        $issues = [];
        foreach (['morpheme', 'wordform', 'inflection', 'syntax', 'orthography', 'style', 'transform', 'cohesion', 'genre'] as $section) {
            if (!in_array('99-comm-' . $section . '.sql', array_map('basename', $files), true)) {
                $issues[] = ['code' => 'section.missing', 'section' => $section];
            }
        }
        try {
            $schema = file_get_contents($directory . '/80-brain-schema.sql');
            if ($schema === false) throw new RuntimeException('schema.unreadable');
            $mem->pdo->exec($schema);
        } catch (Throwable $e) {
            return ['status' => 'failed', 'issues' => [['code' => 'schema.load', 'detail' => $e->getMessage()]]];
        }
        $mem->pdo->exec('CREATE TEMP TABLE comm_gate_write (table_name TEXT, row_id TEXT, kind TEXT)');
        foreach ($files as $file) {
            $name = basename($file);
            $sql = file_get_contents($file);
            if ($sql === false) {
                $issues[] = ['code' => 'file.unreadable', 'file' => $name];
                continue;
            }
            // Create each declared table first so BEFORE INSERT sees REPLACE writes.
            // These trusted sources use ordinary CREATE TABLE declarations only.
            preg_match_all('/CREATE TABLE IF NOT EXISTS\s+(\w+)\s*\(.*?\)\s*;/is', $sql, $declarations);
            $mem->pdo->exec('SAVEPOINT comm_file');
            try {
                foreach ($declarations[0] as $ddl) $mem->pdo->exec($ddl);
                foreach (array_unique($declarations[1]) as $table) {
                    if (!str_starts_with($table, 'rita_comm_')) continue;
                    $columns = $mem->rows('PRAGMA table_info(' . $table . ')');
                    if (!in_array('id', array_column($columns, 'name'), true)) continue;
                    $equal = implode(' AND ', array_map(
                        static fn(array $c): string => 'old."' . $c['name'] . '" IS NEW."' . $c['name'] . '"', $columns));
                    $mem->pdo->exec('CREATE TEMP TRIGGER IF NOT EXISTS gate_' . $table
                        . ' BEFORE INSERT ON ' . $table . ' WHEN EXISTS (SELECT 1 FROM ' . $table . ' WHERE id=NEW.id)'
                        . ' BEGIN INSERT INTO comm_gate_write SELECT ' . $mem->pdo->quote($table)
                        . ', NEW.id, CASE WHEN ' . $equal . " THEN 'duplicate' ELSE 'replacement' END FROM "
                        . $table . ' AS old WHERE old.id=NEW.id; END');
                }
                $mem->pdo->exec($sql);
                $mem->pdo->exec('RELEASE comm_file');
                $loads[$name] = ['status' => 'loaded', 'tables' => array_values(array_unique($declarations[1]))];
            } catch (Throwable $e) {
                $mem->pdo->exec('ROLLBACK TO comm_file');
                $mem->pdo->exec('RELEASE comm_file');
                $loads[$name] = ['status' => 'failed', 'detail' => $e->getMessage()];
                $issues[] = ['code' => 'file.load', 'file' => $name, 'detail' => $e->getMessage()];
            }
        }
        $writes = $mem->rows('SELECT * FROM comm_gate_write');
        foreach ($writes as $write) {
            if ($write['kind'] === 'duplicate') $issues[] = ['code' => 'id.duplicate'] + $write;
        }
        $gate = new self($mem);
        $report = $gate->inspect();
        $report['files'] = $loads;
        $report['source_replacements'] = array_values(array_filter($writes,
            static fn(array $w): bool => $w['kind'] === 'replacement'));
        $before = $gate->snapshot();
        foreach ($files as $file) {
            if (($loads[basename($file)]['status'] ?? '') !== 'loaded') continue;
            try {
                $mem->pdo->exec((string)file_get_contents($file));
            } catch (Throwable $e) {
                $issues[] = ['code' => 'reload.failed', 'file' => basename($file), 'detail' => $e->getMessage()];
            }
        }
        if ($before !== $gate->snapshot()) $issues[] = ['code' => 'reload.changed'];
        $report['issues'] = array_merge($issues, $report['issues']);
        $report['status'] = $report['issues'] === [] ? 'passed' : 'failed';
        return $report;
    }

    /**
     * Check current rows, metadata, explicit links and observable conflicts.
     * Condition: SQLite memory supplied by the caller; no cached knowledge.
     * Source: task s-10; linguistic sources remain attached to inspected rows.
     * Example: (new RitaCommGates($memory))->inspect();
     */
    public function inspect(): array
    {
        $tables = $this->snapshot();
        $issues = [];
        $coverage = [];
        foreach ($tables as $table => $rows) {
            if (!str_starts_with($table, 'rita_comm_')) continue;
            $coverage[$table] = ['rows' => count($rows), 'kinds' => [], 'missing' => []];
            if ($rows === []) $issues[] = ['code' => 'table.empty', 'table' => $table];
            $ids = [];
            foreach ($rows as $i => $row) {
                $id = $row['id'] ?? json_encode(array_intersect_key($row, array_flip(['head', 'prep', 'gram', 'role', 'ending', 'paradigm'])), JSON_UNESCAPED_UNICODE);
                if (isset($ids[$id])) $issues[] = ['code' => 'id.duplicate', 'table' => $table, 'id' => $id];
                $ids[$id] = true;
                $kind = $row['kind'] ?? 'unspecified';
                $coverage[$table]['kinds'][$kind] = ($coverage[$table]['kinds'][$kind] ?? 0) + 1;
                // Structural projections inherit metadata from profiles and lexical evidence.
                if (in_array($table, ['rita_comm_inflection_paradigm', 'rita_comm_inflection_ending', 'rita_comm_govern'], true)) continue;
                $example = $row['examples'] ?? $row['example'] ?? null;
                if ($table === 'rita_comm_style_example') {
                    $example = $row['meaning'] ?? null;
                    foreach (['scientific', 'official', 'publicistic', 'literary', 'colloquial'] as $style) {
                        if (trim((string)($row[$style] ?? '')) === '') {
                            $issues[] = ['code' => 'style.variant.missing', 'table' => $table, 'id' => $id, 'field' => $style];
                        }
                    }
                }
                $counter = $row['counterexamples'] ?? $row['counterexample'] ?? null;
                foreach (['example' => $example, 'counterexample' => $counter, 'source' => $row['source'] ?? null] as $field => $value) {
                    if (trim((string)$value) !== '') continue;
                    $coverage[$table]['missing'][$field][] = $id;
                    $issues[] = ['code' => 'metadata.missing', 'table' => $table, 'id' => $id, 'field' => $field];
                }
                if ($example !== null && trim((string)$example) !== '' && $example === $counter) {
                    $issues[] = ['code' => 'example.contradiction', 'table' => $table, 'id' => $id];
                }
            }
        }
        $links = $this->checkReferences($tables);
        return ['status' => $issues === [] && $links['issues'] === [] ? 'passed' : 'failed',
            'coverage' => $coverage, 'links' => $links['coverage'],
            'issues' => array_merge($issues, $links['issues'])];
    }

    /** Compare rows, not just counts, when verifying repeatable source loading. */
    private function snapshot(): array
    {
        $out = [];
        foreach ($this->mem->rows("SELECT name FROM sqlite_master WHERE type='table' ORDER BY name") as $entry) {
            $name = $entry['name'];
            if (!str_starts_with($name, 'rita_comm_') && !in_array($name, ['rita_lex_paradigm', 'rita_lex_ending', 'rita_govern'], true)) continue;
            $rows = $this->mem->rows('SELECT * FROM "' . str_replace('"', '""', $name) . '"');
            usort($rows, static fn(array $a, array $b): int => strcmp(serialize($a), serialize($b)));
            $out[$name] = $rows;
        }
        return $out;
    }

    /** Foreign keys are checked by domain; spelling matches never imply sense identity. */
    private function checkReferences(array $tables): array
    {
        $issues = [];
        $coverage = ['checked' => 0, 'model_morphemes' => [], 'derived_inflection' => []];
        $check = static function (string $from, string $id, string $field, string $value, string $to, string $key = 'id') use (&$issues, &$coverage, $tables): void {
            $coverage['checked']++;
            if (!in_array($value, array_column($tables[$to] ?? [], $key), true)) {
                $issues[] = ['code' => 'reference.missing', 'table' => $from, 'id' => $id,
                    'field' => $field, 'value' => $value, 'target' => $to];
            }
        };
        foreach ([
            ['rita_comm_wordform_edge', 'nest_id', 'rita_comm_wordform_nest'],
            ['rita_comm_wordform_edge', 'model_id', 'rita_comm_wordform_model'],
            ['rita_comm_inflect_lexeme', 'paradigm', 'rita_comm_inflection_paradigm'],
            ['rita_comm_inflect_exception', 'lexeme_id', 'rita_comm_inflect_lexeme'],
            ['rita_comm_inflect_profile', 'id', 'rita_comm_inflection_paradigm'],
            ['rita_comm_style_marker', 'style_id', 'rita_comm_style'],
            ['rita_comm_genre_part', 'genre_id', 'rita_comm_genre'],
            ['rita_comm_inflection_ending', 'paradigm', 'rita_comm_inflection_paradigm'],
        ] as [$from, $field, $to]) {
            foreach ($tables[$from] ?? [] as $row) $check($from, $row['id'] ?? json_encode($row), $field, $row[$field], $to);
        }
        foreach ($tables['rita_comm_inflect_lexeme'] ?? [] as $row) {
            if ($row['accent'] !== 'unknown') $check('rita_comm_inflect_lexeme', $row['id'], 'accent', $row['accent'], 'rita_comm_inflect_accent');
        }
        foreach ($tables['rita_comm_morpheme_rule'] ?? [] as $row) {
            if ($row['kind'] === 'ban') $check('rita_comm_morpheme_rule', $row['id'], 'left_key', $row['left_key'], 'rita_comm_morpheme');
            if ($row['right_key'] !== '') $check('rita_comm_morpheme_rule', $row['id'], 'right_key', $row['right_key'], 'rita_comm_morpheme');
        }
        foreach ([['rita_comm_genre', 'style_ids', 'rita_comm_style'], ['rita_comm_plot_move', 'function_ids', 'rita_comm_plot_function']] as [$from, $field, $to]) {
            foreach ($tables[$from] ?? [] as $row) {
                foreach (explode(',', $row[$field]) as $value) $check($from, $row['id'], $field, trim($value), $to);
            }
        }
        foreach ($tables['rita_comm_wordform_model'] ?? [] as $row) {
            foreach (['prefix', 'suffix', 'interfix'] as $kind) {
                if ($row[$kind] === '') continue;
                $matches = array_values(array_filter($tables['rita_comm_morpheme'] ?? [],
                    static fn(array $m): bool => $m['kind'] === $kind && $m['morpheme'] === $row[$kind]));
                $coverage['model_morphemes'][] = ['model' => $row['id'], 'kind' => $kind,
                    'status' => $matches === [] ? 'missing' : 'surface_only', 'candidates' => array_column($matches, 'id')];
                if ($matches === []) $issues[] = ['code' => 'morpheme.missing', 'id' => $row['id'], 'field' => $kind];
            }
        }
        foreach ($tables['rita_comm_wordform_edge'] ?? [] as $row) {
            $matches = array_values(array_filter($tables['rita_comm_inflect_lexeme'] ?? [],
                static fn(array $l): bool => $l['lemma'] === $row['result_word']));
            $coverage['derived_inflection'][] = ['edge' => $row['id'],
                'status' => $matches === [] ? 'unknown' : 'lemma_only', 'candidates' => array_column($matches, 'id')];
        }
        foreach ($tables['rita_comm_syntax_evidence'] ?? [] as $row) {
            $coverage['checked']++;
            $matches = array_filter($tables['rita_comm_govern'] ?? [], static fn(array $g): bool =>
                $g['head'] === $row['head'] && $g['prep'] === $row['prep'] && $g['gram'] === $row['gram'] && $g['role'] === $row['role']);
            if ($matches === []) $issues[] = ['code' => 'government.projection.missing', 'head' => $row['head']];
        }
        // Conflicting observations require the same full selector, not just a homograph.
        foreach ([
            ['rita_comm_inflect_exception', ['lexeme_id', 'gram', 'word'], ['stress_char']],
            ['rita_comm_morpheme_rule', ['kind', 'left_key', 'feature', 'value'], ['right_key']],
        ] as [$table, $selector, $outputs]) {
            $seen = [];
            foreach ($tables[$table] ?? [] as $row) {
                $key = json_encode(array_intersect_key($row, array_flip($selector)));
                $value = array_intersect_key($row, array_flip($outputs));
                if (isset($seen[$key]) && $seen[$key]['value'] !== $value) {
                    $issues[] = ['code' => 'selector.contradiction', 'table' => $table, 'ids' => [$seen[$key]['id'], $row['id']]];
                }
                $seen[$key] = ['id' => $row['id'], 'value' => $value];
            }
        }
        return ['issues' => $issues, 'coverage' => $coverage];
    }
}

if (PHP_SAPI === 'cli' && realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    putenv('RITA_AUTOSYNC=off');
    $options = getopt('', ['kb:']);
    $report = RitaCommGates::auditDirectory($options['kb'] ?? dirname(__DIR__, 3) . '/kb');
    print json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) . PHP_EOL;
    exit($report['status'] === 'passed' ? 0 : 1);
}
