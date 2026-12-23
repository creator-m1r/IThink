<?php
declare(strict_types=1);

require_once __DIR__ . '/../../api/RitaEngine.php';

/**
 * Кросс-СУБД сверка знаний Риты: MySQL-первичная и SQLite-представление сравниваются
 * по типам, NULL и пустой строке, кодировке и порядку строк.
 *
 * Источники — один и тот же набор таблиц (`RitaEngine::SNAPSHOT`):
 *   - первичная база: `tablesFromPdo()` читает `rita_<таблица>` с тем же `ORDER BY`;
 *   - представление: `tablesFromJsonFile()` (снимок `Rita/snapshot/kb.json`, собранный из
 *     SQLite) или `tablesFromSqlite()` (сама SQLite-база).
 *
 * Что различается:
 *   - значения сравниваются по смыслу: MySQL отдаёт числа строками, SQLite — числами,
 *     поэтому числовые столбцы (`RitaEngine::NUMERIC`) сравниваются как числа;
 *   - `NULL` и пустая строка — разные факты, их смешение даёт `null-empty-difference`,
 *     а не «значения совпали»;
 *   - нечисловое значение в числовом столбце или нескалярное в строковом —
 *     `type-incompatible`, статус `incompatible`;
 *   - недопустимый UTF-8 (`encoding-invalid`), разная нормализация Unicode
 *     (`encoding-normalization`) и различия только в пробелах (`whitespace-difference`)
 *     показываются отдельно от обычного расхождения значений;
 *   - порядок строк проверяется по объявленным ключам; одинаковые ключи делают порядок
 *     неоднозначным (`order-ambiguous`), а не «правильным по умолчанию».
 *
 * Границы честности:
 *   - сравнение ничего не переписывает и не выбирает «правду»: обе стороны остаются как
 *     есть, расхождение только показывается;
 *   - в отчёт не попадают значения строк, кроме ключевых столбцов (идентификаторы и слова
 *     знаний), а также абсолютные пути;
 *   - это сверка согласованности представлений, а не резервная копия и не доказательство
 *     независимости носителя.
 */
final class RitaMirrorCrossDb
{
    public const SCHEMA = 'rita-mirror-cross-db/1';
    public const DEFAULT_MAX_FINDINGS = 200;

    /**
     * Числовые столбцы — как `RitaEngine::NUMERIC` (MySQL возвращает их строками).
     * Список проверяется тестом на совпадение с константой сервиса, чтобы не разойтись.
     */
    public const NUMERIC = ['w', 'ord', 'seq', 'v', 'factor', 'value', 'clearance', 'tap', 'delta', 'n', 'min_v', 'max_v', 'weight', 'anim', 'trans', 'year'];

    /**
     * Числовые столбцы по таблицам знаний — по схеме `Rita/kb/00-schema.sql` и
     * `01/02-schema.sql`. Глобальный список `NUMERIC` — подсказка сервиса по имени
     * столбца; здесь тип привязан к таблице, чтобы текст в `meta.v` и `enum_value.value`
     * не считался несовместимым числом.
     */
    private const NUMERIC_BY_TABLE = [
        'design_calc' => ['n', 'sure', 'verified'],
        'design_child' => ['n'],
        'design_emit' => ['n'],
        'design_norm' => ['n', 'sure'],
        'draw_rule' => ['sure', 'verified'],
        'command' => ['ord'],
        'slot' => ['ord'],
        'slot_combo' => ['w'],
        'type_fit' => ['w'],
        'lexeme' => ['w'],
        'cue_slot' => ['w'],
        'ref_role' => ['w'],
        'weight' => ['w'],
        'stage' => ['seq'],
        'param' => ['v'],
        'thread' => ['clearance', 'tap'],
        'unit' => ['factor'],
        'numword' => ['value'],
        'product_param' => ['min_v', 'max_v'],
        'genus' => ['w'],
        'funnel_alias' => ['w'],
        'decision_criterion' => ['weight'],
        'talk_act' => ['w'],
        'talk_reply' => ['ord'],
        'link' => ['w'],
        'role_hint' => ['w'],
        'frame' => ['w'],
        'lemma' => ['anim', 'trans'],
        'book' => ['year'],
    ];

    /** Служебные ключи меты: состояние носителя, а не знание; в снимке знаний их нет. */
    private const META_RUNTIME_KEYS = ['kb_hash', 'kb_loaded_at', 'learned_at', 'mind_at', 'registry_schema_hash', 'registry_schema_version'];

    private const IDENTIFIER = '/^[A-Za-z_][A-Za-z0-9_]{0,63}$/';
    private const ORDER_TOKEN = '/^[A-Za-z_][A-Za-z0-9_]{0,63}(?:\s+(?:ASC|DESC))?$/i';
    private const SEVERITY = [
        'type-incompatible',
        'encoding-invalid',
        'null-empty-difference',
        'null-difference',
        'value-mismatch',
        'encoding-normalization',
        'whitespace-difference',
        'rows-missing',
        'rows-extra',
        'table-missing',
        'column-missing',
        'column-extra',
        'row-key-missing',
        'row-key-duplicate',
        'order-mismatch',
        'order-ambiguous',
        'table-unknown',
    ];

    public function __construct(
        private int $maxFindings = self::DEFAULT_MAX_FINDINGS,
        private ?Closure $clock = null,
    ) {
        $this->maxFindings = max(1, $maxFindings);
    }

    /**
     * Спецификация знаний Риты: таблицы, порядок строк и ключи — из `RitaEngine::SNAPSHOT`.
     * Ключом по умолчанию служит тот же набор столбцов, по которому строится порядок:
     * для таблиц базы знаний он уникален.
     *
     * @return array<string,array{order:string,key:list<string>,numeric:list<string>,ignoreKeys?:list<string>}>
     */
    public static function ritaKnowledgeSpec(): array
    {
        if ((int)ini_get('memory_limit') > 0 && (int)ini_get('memory_limit') < 512) ini_set('memory_limit', '512M');
        $spec = [];
        foreach (RitaEngine::SNAPSHOT as $table => $order) {
            $columns = [];
            foreach (explode(',', (string)$order) as $column) {
                $column = trim($column);
                if ($column !== '') $columns[] = $column;
            }
            $entry = [
                'order' => (string)$order,
                'key' => $columns,
                'numeric' => self::NUMERIC_BY_TABLE[(string)$table] ?? [],
            ];
            if ((string)$table === 'meta') $entry['ignoreKeys'] = self::META_RUNTIME_KEYS;
            $spec[(string)$table] = $entry;
        }
        ksort($spec, SORT_STRING);
        return $spec;
    }

    /**
     * Прочитать таблицы из первичной базы. Строки возвращаются как есть (без нормализации
     * типов): сравнение само приводит числа MySQL и SQLite к одному смыслу.
     *
     * @param array<string,array|string>|null $spec
     * @return array<string,list<array<string,mixed>>>
     */
    public static function tablesFromPdo(PDO $pdo, ?array $spec = null, string $prefix = 'rita_'): array
    {
        $spec ??= self::ritaKnowledgeSpec();
        self::assertIdentifier($prefix);
        $out = [];
        foreach ($spec as $table => $meta) {
            $name = (string)$table;
            self::assertIdentifier($name);
            $order = self::orderSql($meta);
            try {
                $stmt = $pdo->query('SELECT * FROM ' . $prefix . $name . ' ORDER BY ' . $order);
            } catch (PDOException) {
                // Отсутствующая таблица не обрывает сверку: compare покажет её как пропавшую.
                continue;
            }
            $rows = $stmt === false ? [] : $stmt->fetchAll(PDO::FETCH_ASSOC);
            $out[$name] = array_values(array_map(static fn(mixed $row): array => is_array($row) ? $row : [], $rows));
        }
        return $out;
    }

    /**
     * Прочитать те же таблицы из SQLite-представления. База открывается только для чтения:
     * это запрос через драйвер, а не копирование файла и не сырое чтение WAL.
     *
     * @param array<string,array|string>|null $spec
     * @return array<string,list<array<string,mixed>>>
     */
    public static function tablesFromSqlite(string $file, ?array $spec = null, string $prefix = 'rita_'): array
    {
        if (!is_file($file)) throw new RuntimeException('Файл SQLite недоступен.');
        $options = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION];
        if (class_exists('Pdo\\Sqlite')) {
            $options[\Pdo\Sqlite::ATTR_OPEN_FLAGS] = \Pdo\Sqlite::OPEN_READONLY;
        } elseif (defined('PDO::SQLITE_ATTR_OPEN_FLAGS')) {
            // Старые PHP до появления Pdo\Sqlite: константы ещё не устарели.
            $options[PDO::SQLITE_ATTR_OPEN_FLAGS] = PDO::SQLITE_OPEN_READONLY;
        }
        $pdo = new PDO('sqlite:' . $file, null, null, $options);
        $pdo->exec('PRAGMA busy_timeout=5000');
        try {
            return self::tablesFromPdo($pdo, $spec, $prefix);
        } finally {
            $pdo = null;
        }
    }

    /**
     * Прочитать таблицы из JSON-снимка (`Rita/snapshot/kb.json`, формат `rita-kb/1`).
     * Принимается и снимок целиком, и словарь таблиц без обёртки.
     *
     * @param array<string,mixed>|null $meta формат и версия снимка (без путей)
     * @return array<string,list<array<string,mixed>>>
     */
    public static function tablesFromJsonFile(string $file, ?array &$meta = null): array
    {
        // Снимок с таблицами проектирования больше 128 МБ в разборе: сверка своего предела не роняет процесс.
        if ((int)ini_get('memory_limit') > 0 && (int)ini_get('memory_limit') < 512) ini_set('memory_limit', '512M');
        $meta = ['format' => null, 'version' => null];
        $bytes = @file_get_contents($file);
        if ($bytes === false) throw new RuntimeException('Файл представления недоступен.');
        try {
            $data = json_decode($bytes, true, 512, JSON_THROW_ON_ERROR);
        } catch (Throwable) {
            throw new RuntimeException('Представление не является корректным JSON.');
        }
        if (!is_array($data)) throw new RuntimeException('Представление имеет неверный вид.');
        $meta['format'] = isset($data['format']) && is_string($data['format']) ? $data['format'] : null;
        $meta['version'] = isset($data['version']) && is_string($data['version']) ? $data['version'] : null;
        $tables = isset($data['tables']) ? $data['tables'] : $data;
        if (!is_array($tables)) throw new RuntimeException('В представлении нет таблиц.');
        $out = [];
        foreach ($tables as $table => $rows) {
            if (!is_string($table) || preg_match(self::IDENTIFIER, $table) !== 1) throw new RuntimeException('Недопустимое имя таблицы.');
            if (!is_array($rows) || !array_is_list($rows)) throw new RuntimeException('Недопустимый список строк.');
            $clean = [];
            foreach ($rows as $row) {
                if (!is_array($row) || ($row !== [] && array_is_list($row))) throw new RuntimeException('Недопустимая строка таблицы.');
                $clean[] = $row;
            }
            $out[$table] = $clean;
        }
        if ($out === []) throw new RuntimeException('В представлении нет пригодных таблиц.');
        ksort($out, SORT_STRING);
        return $out;
    }

    /**
     * Отчёт о недоступности: источник или представление не прочитаны.
     *
     * @param array<string,mixed> $options
     * @return array<string,mixed>
     */
    public static function unavailable(string $reason, array $options = []): array
    {
        return [
            'schemaVersion' => self::SCHEMA,
            'at' => (int)($options['at'] ?? time()),
            'status' => 'unavailable',
            'reasonCode' => $reason,
            'primary' => ['label' => $options['primaryLabel'] ?? 'primary', 'format' => $options['primaryFormat'] ?? null, 'tables' => 0, 'rows' => 0],
            'representation' => ['label' => $options['representationLabel'] ?? 'representation', 'format' => $options['representationFormat'] ?? null, 'tables' => 0, 'rows' => 0],
            'counts' => self::emptyCounts(),
            'tables' => [],
            'findings' => [],
            'notes' => ['Сверка не выполнена: одна из сторон недоступна.', 'Данные не переписывались.'],
        ];
    }

    /**
     * Сравнить две табличные выборки. `$spec` — таблицы, порядок и ключи; по умолчанию
     * берётся спецификация знаний Риты.
     *
     * @param array<string,mixed> $primary
     * @param array<string,mixed> $representation
     * @param array<string,array|string>|null $spec
     * @param array<string,mixed> $options primaryLabel, representationLabel, primaryFormat, representationFormat, at
     * @return array<string,mixed>
     */
    public function compare(array $primary, array $representation, ?array $spec = null, array $options = []): array
    {
        $spec = self::normalizeSpec($spec ?? self::ritaKnowledgeSpec());
        $at = (int)($options['at'] ?? ($this->clock !== null ? ($this->clock)() : time()));
        $counts = self::emptyCounts();
        $findings = [];
        $tables = [];
        $names = array_keys($spec + $primary + $representation);
        $names = array_values(array_unique(array_map('strval', $names)));
        sort($names, SORT_STRING);
        $counts['tables'] = count($names);

        foreach ($names as $name) {
            $hasPrimary = array_key_exists($name, $primary);
            $hasRepresentation = array_key_exists($name, $representation);
            $table = [
                'name' => $name,
                'status' => 'match',
                'reasonCode' => null,
                'primaryRows' => 0,
                'representationRows' => 0,
                'primaryColumns' => [],
                'representationColumns' => [],
                'counts' => self::emptyTableCounts(),
                'findings' => [],
                'orderVerified' => false,
            ];
            $tableFindings = [];
            $add = function (string $code, array $extra = []) use (&$tableFindings): void {
                $tableFindings[] = ['code' => $code] + $extra;
            };
            $primaryRows = $hasPrimary && is_array($primary[$name]) ? array_values($primary[$name]) : null;
            $representationRows = $hasRepresentation && is_array($representation[$name]) ? array_values($representation[$name]) : null;
            if ($primaryRows !== null) $table['primaryRows'] = count($primaryRows);
            if ($representationRows !== null) $table['representationRows'] = count($representationRows);
            if (!isset($spec[$name])) {
                $add('table-unknown');
                $counts['tablesUnknown']++;
                $counts['findings']++;
                $table['findings'] = $tableFindings;
                $table['status'] = 'mismatch';
                $table['reasonCode'] = 'table-unknown';
                $counts['mismatchedTables']++;
                $tables[] = $table;
                continue;
            }
            if ($primaryRows === null || $representationRows === null) {
                $add('table-missing', ['missingSide' => $primaryRows === null ? 'primary' : 'representation']);
                $counts['tablesMissing']++;
                $tableFindings = $this->finalizeTable($table, $tableFindings, $counts, $findings);
                $table['status'] = 'mismatch';
                $table['reasonCode'] = 'table-missing';
                $counts['mismatchedTables']++;
                $tables[] = $table;
                continue;
            }
            $ignoreKeys = $spec[$name]['ignoreKeys'] ?? [];
            if ($ignoreKeys !== []) {
                $primaryRows = self::filterRows($primaryRows, $spec[$name]['key'], $ignoreKeys);
                $representationRows = self::filterRows($representationRows, $spec[$name]['key'], $ignoreKeys);
                $table['primaryRows'] = count($primaryRows);
                $table['representationRows'] = count($representationRows);
            }
            $table['primaryColumns'] = self::columnsOf($primaryRows);
            $table['representationColumns'] = self::columnsOf($representationRows);

            foreach (array_diff($table['primaryColumns'], $table['representationColumns']) as $column) {
                $add('column-missing', ['column' => $column]);
                $table['counts']['columnMissing']++;
                $counts['columnMissing']++;
            }
            foreach (array_diff($table['representationColumns'], $table['primaryColumns']) as $column) {
                $add('column-extra', ['column' => $column]);
                $table['counts']['columnExtra']++;
                $counts['columnExtra']++;
            }
            $columns = array_values(array_unique(array_merge($table['primaryColumns'], $table['representationColumns'])));
            sort($columns, SORT_STRING);
            $commonColumns = array_values(array_intersect($columns, $table['primaryColumns'], $table['representationColumns']));
            $keys = $spec[$name]['key'];
            $numeric = $spec[$name]['numeric'];

            [$primaryMap, $primaryOrder, $primaryProblems] = $this->indexRows($primaryRows, $keys, $numeric);
            [$representationMap, $representationOrder, $representationProblems] = $this->indexRows($representationRows, $keys, $numeric);
            foreach ($primaryProblems as $problem) {
                $add($problem['code'], ['side' => 'primary'] + $problem);
                if ($problem['code'] === 'row-key-duplicate') $counts['rowKeyDuplicate']++;
                if ($problem['code'] === 'row-key-missing') $counts['rowKeyMissing']++;
            }
            foreach ($representationProblems as $problem) {
                $add($problem['code'], ['side' => 'representation'] + $problem);
                if ($problem['code'] === 'row-key-duplicate') $counts['rowKeyDuplicate']++;
                if ($problem['code'] === 'row-key-missing') $counts['rowKeyMissing']++;
            }

            $duplicates = [];
            foreach ($primaryProblems as $problem) if ($problem['code'] === 'row-key-duplicate') $duplicates[] = $problem['key'];
            foreach ($representationProblems as $problem) if ($problem['code'] === 'row-key-duplicate') $duplicates[] = $problem['key'];
            $orderUsable = $duplicates === [] && $primaryProblems === [] && $representationProblems === [];
            if (!$orderUsable) {
                $add('order-ambiguous', ['duplicates' => count($duplicates)]);
                $table['counts']['orderAmbiguous']++;
                $counts['orderAmbiguous']++;
            }

            foreach ($primaryMap as $key => $entry) {
                if (!array_key_exists($key, $representationMap)) {
                    $add('row-missing', ['key' => $entry['keyValues']]);
                    $table['counts']['rowsMissing']++;
                    $counts['rowsMissing']++;
                }
            }
            foreach ($representationMap as $key => $entry) {
                if (!array_key_exists($key, $primaryMap)) {
                    $add('row-extra', ['key' => $entry['keyValues']]);
                    $table['counts']['rowsExtra']++;
                    $counts['rowsExtra']++;
                }
            }

            foreach ($primaryMap as $key => $entry) {
                if (!array_key_exists($key, $representationMap)) continue;
                $right = $representationMap[$key];
                $keyValues = $entry['keyValues'];
                foreach ($commonColumns as $column) {
                    $inLeft = array_key_exists($column, $entry['row']);
                    $inRight = array_key_exists($column, $right['row']);
                    if (!$inLeft || !$inRight) {
                        $add('column-missing', ['column' => $column, 'key' => $keyValues, 'side' => $inLeft ? 'representation' : 'primary']);
                        $table['counts']['cellsCompared']++;
                        $table['counts']['columnMissing']++;
                        $counts['cellsCompared']++;
                        $counts['columnMissing']++;
                        continue;
                    }
                    $table['counts']['cellsCompared']++;
                    $counts['cellsCompared']++;
                    $isNumeric = in_array($column, $numeric, true);
                    $code = $this->classify($entry['row'][$column], $right['row'][$column], $isNumeric, $detail);
                    if ($code === null) {
                        $table['counts']['valuesMatched']++;
                        $counts['valuesMatched']++;
                        continue;
                    }
                    $table['counts'][self::countKey($code)]++;
                    $counts[self::countKey($code)]++;
                    $add($code, ['column' => $column, 'key' => $keyValues] + $detail);
                }
            }

            if ($orderUsable) {
                $leftOrder = array_values(array_filter($primaryOrder, static fn(string $key): bool => array_key_exists($key, $representationMap)));
                $rightOrder = array_values(array_filter($representationOrder, static fn(string $key): bool => array_key_exists($key, $primaryMap)));
                $table['orderVerified'] = true;
                $limit = min(count($leftOrder), count($rightOrder));
                for ($i = 0; $i < $limit; $i++) {
                    if ($leftOrder[$i] !== $rightOrder[$i]) {
                        $add('order-mismatch', ['position' => $i]);
                        $table['counts']['orderMismatches']++;
                        $counts['orderMismatches']++;
                        break;
                    }
                }
            }

            $tableFindings = $this->finalizeTable($table, $tableFindings, $counts, $findings);
            $table['status'] = $this->tableStatus($tableFindings);
            $table['reasonCode'] = $this->reasonFor($tableFindings);
            if ($table['status'] === 'match') $counts['matchedTables']++;
            else $counts['mismatchedTables']++;
            $tables[] = $table;
        }

        foreach ($tables as $table) {
            $counts['rowsPrimary'] += (int)$table['primaryRows'];
            $counts['rowsRepresentation'] += (int)$table['representationRows'];
        }
        $status = $counts['tables'] === 0
            ? 'unavailable'
            : (($counts['typeIncompatible'] + $counts['encodingInvalid']) > 0 ? 'incompatible' : ($counts['findings'] > 0 ? 'mismatch' : 'match'));
        return [
            'schemaVersion' => self::SCHEMA,
            'at' => $at,
            'status' => $status,
            'reasonCode' => $status === 'unavailable' ? 'no-tables' : ($status === 'match' ? null : $this->reasonForAll($counts)),
            'primary' => [
                'label' => (string)($options['primaryLabel'] ?? 'primary'),
                'format' => $options['primaryFormat'] ?? null,
                'tables' => count($primary),
                'rows' => $counts['rowsPrimary'],
            ],
            'representation' => [
                'label' => (string)($options['representationLabel'] ?? 'representation'),
                'format' => $options['representationFormat'] ?? null,
                'tables' => count($representation),
                'rows' => $counts['rowsRepresentation'],
            ],
            'counts' => $counts,
            'tables' => $tables,
            'findings' => $findings,
            'notes' => $this->notes($counts),
        ];
    }

    /**
     * @param array<string,mixed> $table
     * @param list<array<string,mixed>> $tableFindings
     * @param array<string,int> $counts
     * @param list<array<string,mixed>> $findings
     * @return list<array<string,mixed>>
     */
    private function finalizeTable(array &$table, array $tableFindings, array &$counts, array &$findings): array
    {
        $table['findings'] = array_slice($tableFindings, 0, $this->maxFindings);
        $room = max(0, $this->maxFindings - count($findings));
        foreach (array_slice($tableFindings, 0, $room) as $finding) {
            $findings[] = ['table' => $table['name']] + $finding;
        }
        $counts['findings'] += count($tableFindings);
        $counts['findingsShown'] = count($findings);
        $counts['truncated'] = $counts['findings'] > $counts['findingsShown'];
        foreach ($tableFindings as $finding) {
            $counts['findingsByCode'][$finding['code']] = ($counts['findingsByCode'][$finding['code']] ?? 0) + 1;
        }
        return $tableFindings;
    }

    /**
     * @param list<array<string,mixed>> $findings
     */
    private function tableStatus(array $findings): string
    {
        if ($findings === []) return 'match';
        foreach ($findings as $finding) {
            if (in_array($finding['code'], ['type-incompatible', 'encoding-invalid'], true)) return 'incompatible';
        }
        return 'mismatch';
    }

    /**
     * @param list<array<string,mixed>> $findings
     */
    private function reasonFor(array $findings): ?string
    {
        if ($findings === []) return null;
        $codes = array_column($findings, 'code');
        foreach (self::SEVERITY as $code) if (in_array($code, $codes, true)) return $code;
        return $codes[0];
    }

    /** @param array<string,int> $counts */
    private function reasonForAll(array $counts): ?string
    {
        $map = [
            'type-incompatible' => 'typeIncompatible',
            'encoding-invalid' => 'encodingInvalid',
            'null-empty-difference' => 'nullEmpty',
            'null-difference' => 'nullDifference',
            'value-mismatch' => 'valueMismatches',
            'encoding-normalization' => 'encodingNormalization',
            'whitespace-difference' => 'whitespaceDifference',
            'rows-missing' => 'rowsMissing',
            'rows-extra' => 'rowsExtra',
            'table-missing' => 'tablesMissing',
            'column-missing' => 'columnMissing',
            'column-extra' => 'columnExtra',
            'row-key-duplicate' => 'rowKeyDuplicate',
            'row-key-missing' => 'rowKeyMissing',
            'order-mismatch' => 'orderMismatches',
            'order-ambiguous' => 'orderAmbiguous',
            'table-unknown' => 'tablesUnknown',
        ];
        foreach (self::SEVERITY as $code) {
            if (($counts[$map[$code] ?? ''] ?? 0) > 0) return $code;
        }
        return $counts['findings'] > 0 ? 'difference' : null;
    }

    /**
     * Разбор одной пары значений. Возвращает код находки или null при совпадении.
     * Значения в `$detail` не попадают — только типы, длины и признак нормализации.
     *
     * @param array<string,mixed> $detail
     */
    private function classify(mixed $left, mixed $right, bool $numeric, ?array &$detail = null): ?string
    {
        $detail = [];
        if ($left === null && $right === null) return null;
        if ($left === null || $right === null) {
            $other = $left === null ? $right : $left;
            if (is_string($other) && trim($other) === '') return 'null-empty-difference';
            return 'null-difference';
        }
        if (is_array($left) || is_array($right) || is_object($left) || is_object($right)) {
            $detail = ['primaryType' => self::typeName($left), 'representationType' => self::typeName($right)];
            return 'type-incompatible';
        }
        // Столбец смешанного вида (номер шага или пусто): одинаковое значение с двух сторон совпало, какого бы типа оно ни было.
        if ($left === $right && (!is_string($left) || $left === '')) return null;
        if ($numeric) {
            if (!self::isNumeric($left) || !self::isNumeric($right)) {
                $detail = [
                    'expectedType' => 'number',
                    'primaryType' => self::typeName($left),
                    'representationType' => self::typeName($right),
                ];
                return 'type-incompatible';
            }
            return self::numbersEqual($left, $right) ? null : 'value-mismatch';
        }
        if (!is_string($left) || !is_string($right)) {
            $detail = [
                'expectedType' => 'string',
                'primaryType' => self::typeName($left),
                'representationType' => self::typeName($right),
            ];
            return 'type-incompatible';
        }
        $validLeft = self::validUtf8($left);
        $validRight = self::validUtf8($right);
        if (!$validLeft || !$validRight) {
            $detail = [
                'primaryUtf8' => $validLeft,
                'representationUtf8' => $validRight,
                'primaryLength' => strlen($left),
                'representationLength' => strlen($right),
            ];
            return 'encoding-invalid';
        }
        if ($left === $right) return null;
        if (self::normalizationAvailable() && \Normalizer::normalize($left, \Normalizer::FORM_C) === \Normalizer::normalize($right, \Normalizer::FORM_C)) {
            $detail = ['normalization' => 'NFC'];
            return 'encoding-normalization';
        }
        if (trim($left) === trim($right)) {
            $detail = ['whitespace' => 'edge'];
            return 'whitespace-difference';
        }
        $detail = ['primaryLength' => self::textLength($left), 'representationLength' => self::textLength($right)];
        return 'value-mismatch';
    }

    /**
     * @param list<array<string,mixed>> $rows
     * @param list<string> $keyColumns
     * @param list<string> $numeric
     * @return array{0:array<string,array{row:array<string,mixed>,keyValues:array<string,mixed>,index:int}>,1:list<string>,2:list<array<string,mixed>>}
     */
    private function indexRows(array $rows, array $keyColumns, array $numeric): array
    {
        $map = [];
        $order = [];
        $problems = [];
        foreach ($rows as $index => $row) {
            if (!is_array($row)) {
                $problems[] = ['code' => 'row-key-missing', 'position' => $index];
                continue;
            }
            $keyValues = [];
            $canonical = [];
            $complete = true;
            foreach ($keyColumns as $column) {
                if (!array_key_exists($column, $row)) {
                    $complete = false;
                    break;
                }
                $value = $row[$column];
                $keyValues[$column] = self::keyValue($value);
                $canonical[] = self::canonicalValue($value, in_array($column, $numeric, true));
            }
            if (!$complete) {
                $problems[] = ['code' => 'row-key-missing', 'position' => $index];
                continue;
            }
            $key = implode("\x1F", $canonical);
            if (isset($map[$key])) {
                $problems[] = ['code' => 'row-key-duplicate', 'key' => $keyValues, 'position' => $index];
                continue;
            }
            $map[$key] = ['row' => $row, 'keyValues' => $keyValues, 'index' => $index];
            $order[] = $key;
        }
        return [$map, $order, $problems];
    }

    private static function canonicalValue(mixed $value, bool $numeric): string
    {
        if ($value === null) return 'N';
        if (is_bool($value)) return 'B:' . ($value ? '1' : '0');
        if ($numeric && self::isNumeric($value)) return 'D:' . self::numberText($value);
        if (is_int($value) || is_float($value)) return 'D:' . self::numberText($value);
        if (is_string($value)) return 'S:' . $value;
        return 'X:' . json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    private static function keyValue(mixed $value): mixed
    {
        if (is_scalar($value) || $value === null) return $value;
        return self::typeName($value);
    }

    private static function numberText(mixed $value): string
    {
        if (is_int($value)) return (string)$value;
        if (is_float($value)) return (string)$value;
        $text = trim((string)$value);
        if (preg_match('/^[+-]?[0-9]+$/', $text) === 1) {
            $digits = ltrim(ltrim($text, '+-'), '0');
            return $digits === '' ? '0' : (str_starts_with($text, '-') ? '-' : '') . $digits;
        }
        return (string)(float)$text;
    }

    private static function numbersEqual(mixed $left, mixed $right): bool
    {
        $aText = trim((string)$left);
        $bText = trim((string)$right);
        if (preg_match('/^[+-]?\d+$/', $aText) && preg_match('/^[+-]?\d+$/', $bText)) {
            $normalize = static function (string $v): string {
                $negative = str_starts_with($v, '-');
                $digits = ltrim(ltrim($v, '+-'), '0');
                return $digits === '' ? '0' : ($negative ? '-' : '') . $digits;
            };
            return $normalize($aText) === $normalize($bText);
        }
        $a = (float)$left;
        $b = (float)$right;
        return is_finite($a) && is_finite($b) && $a === $b;
    }

    private static function isNumeric(mixed $value): bool
    {
        if (is_int($value) || is_float($value)) return true;
        return is_string($value) && is_numeric(trim($value));
    }

    private static function validUtf8(string $value): bool
    {
        return preg_match('//u', $value) === 1;
    }

    private static function normalizationAvailable(): bool
    {
        return class_exists('Normalizer', false) && method_exists('Normalizer', 'normalize');
    }

    private static function textLength(string $value): int
    {
        if (!self::validUtf8($value)) return strlen($value);
        $length = function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : preg_match_all('/./us', $value);
        return is_int($length) ? $length : strlen($value);
    }

    private static function typeName(mixed $value): string
    {
        return match (true) {
            $value === null => 'null',
            is_bool($value) => 'boolean',
            is_int($value) => 'integer',
            is_float($value) => 'float',
            is_string($value) => 'string',
            is_array($value) => 'array',
            is_object($value) => 'object',
            default => gettype($value),
        };
    }

    private static function countKey(string $code): string
    {
        return match ($code) {
            'type-incompatible' => 'typeIncompatible',
            'encoding-invalid' => 'encodingInvalid',
            'null-empty-difference' => 'nullEmpty',
            'null-difference' => 'nullDifference',
            'value-mismatch' => 'valueMismatches',
            'encoding-normalization' => 'encodingNormalization',
            'whitespace-difference' => 'whitespaceDifference',
            default => 'valueMismatches',
        };
    }

    /**
     * Убрать служебные строки меты (состояние носителя, а не знание) по одному ключу.
     *
     * @param list<array<string,mixed>> $rows
     * @param list<string> $keyColumns
     * @param list<string> $ignoreKeys
     * @return list<array<string,mixed>>
     */
    private static function filterRows(array $rows, array $keyColumns, array $ignoreKeys): array
    {
        if (count($keyColumns) !== 1) return $rows;
        $column = $keyColumns[0];
        $keep = [];
        foreach ($rows as $row) {
            if (!is_array($row) || !array_key_exists($column, $row)) {
                $keep[] = is_array($row) ? $row : [];
                continue;
            }
            $value = $row[$column];
            if (is_string($value) && in_array($value, $ignoreKeys, true)) continue;
            $keep[] = $row;
        }
        return $keep;
    }

    /**
     * @param list<array<string,mixed>> $rows
     * @return list<string>
     */
    private static function columnsOf(array $rows): array
    {
        $columns = [];
        foreach ($rows as $row) {
            if (!is_array($row)) continue;
            foreach (array_keys($row) as $column) $columns[(string)$column] = true;
        }
        $columns = array_keys($columns);
        sort($columns, SORT_STRING);
        return $columns;
    }

    /**
     * @param array<string,array|string> $spec
     * @return array<string,array{order:string,key:list<string>,numeric:list<string>,ignoreKeys:list<string>}>
     */
    private static function normalizeSpec(array $spec): array
    {
        $out = [];
        foreach ($spec as $table => $meta) {
            $name = (string)$table;
            self::assertIdentifier($name);
            if (is_string($meta)) $meta = ['order' => $meta];
            $order = isset($meta['order']) && is_string($meta['order']) ? trim($meta['order']) : '';
            if ($order === '') {
                $key = isset($meta['key']) && is_array($meta['key']) ? array_values(array_map('strval', $meta['key'])) : [];
                if ($key === []) throw new InvalidArgumentException('Не указан порядок или ключ таблицы.');
                $order = implode(', ', $key);
            }
            self::orderSql(['order' => $order]);
            $key = isset($meta['key']) && is_array($meta['key'])
                ? array_values(array_map('strval', $meta['key']))
                : array_values(array_map('trim', explode(',', $order)));
            foreach ($key as $column) self::assertIdentifier($column);
            $numeric = isset($meta['numeric']) && is_array($meta['numeric'])
                ? array_values(array_map('strval', $meta['numeric']))
                : self::NUMERIC;
            $ignoreKeys = isset($meta['ignoreKeys']) && is_array($meta['ignoreKeys'])
                ? array_values(array_map('strval', $meta['ignoreKeys']))
                : [];
            $out[$name] = ['order' => $order, 'key' => $key, 'numeric' => $numeric, 'ignoreKeys' => $ignoreKeys];
        }
        ksort($out, SORT_STRING);
        return $out;
    }

    /**
     * @param array{order?:string}|string $meta
     */
    private static function orderSql(array|string $meta): string
    {
        $order = is_string($meta) ? $meta : (string)($meta['order'] ?? '');
        $tokens = array_values(array_filter(array_map('trim', explode(',', $order)), static fn(string $t): bool => $t !== ''));
        if ($tokens === []) throw new InvalidArgumentException('Пустой порядок строк.');
        foreach ($tokens as $token) {
            if (preg_match(self::ORDER_TOKEN, $token) !== 1) throw new InvalidArgumentException('Недопустимый столбец порядка.');
        }
        return implode(', ', $tokens);
    }

    private static function assertIdentifier(string $value): void
    {
        if (preg_match(self::IDENTIFIER, $value) !== 1) throw new InvalidArgumentException('Недопустимый идентификатор таблицы или столбца.');
    }

    /** @return array<string,int> */
    private static function emptyCounts(): array
    {
        return [
            'tables' => 0,
            'matchedTables' => 0,
            'mismatchedTables' => 0,
            'rowsPrimary' => 0,
            'rowsRepresentation' => 0,
            'cellsCompared' => 0,
            'valuesMatched' => 0,
            'valueMismatches' => 0,
            'nullEmpty' => 0,
            'nullDifference' => 0,
            'typeIncompatible' => 0,
            'encodingInvalid' => 0,
            'encodingNormalization' => 0,
            'whitespaceDifference' => 0,
            'rowsMissing' => 0,
            'rowsExtra' => 0,
            'tablesMissing' => 0,
            'tablesUnknown' => 0,
            'columnMissing' => 0,
            'columnExtra' => 0,
            'orderMismatches' => 0,
            'orderAmbiguous' => 0,
            'rowKeyDuplicate' => 0,
            'rowKeyMissing' => 0,
            'findings' => 0,
            'findingsShown' => 0,
            'truncated' => 0,
            'findingsByCode' => [],
        ];
    }

    /** @return array<string,int> */
    private static function emptyTableCounts(): array
    {
        return [
            'cellsCompared' => 0,
            'valuesMatched' => 0,
            'valueMismatches' => 0,
            'nullEmpty' => 0,
            'nullDifference' => 0,
            'typeIncompatible' => 0,
            'encodingInvalid' => 0,
            'encodingNormalization' => 0,
            'whitespaceDifference' => 0,
            'rowsMissing' => 0,
            'rowsExtra' => 0,
            'columnMissing' => 0,
            'columnExtra' => 0,
            'orderMismatches' => 0,
            'orderAmbiguous' => 0,
        ];
    }

    /**
     * @param array<string,int> $counts
     * @return list<string>
     */
    private function notes(array $counts): array
    {
        $notes = [
            'Сравнение не выбирает «правду» и ничего не переписывает: обе стороны остаются как есть.',
            'Значения строк в отчёт не попадают — только ключевые столбцы, имена столбцов, типы, длины и причины.',
            'MySQL отдаёт числовые столбцы строками, SQLite — числами: числа сравниваются по значению.',
            'NULL и пустая строка — разные факты; их смешение показывается отдельно.',
            'Порядок проверяется по ключевым столбцам; одинаковые ключи делают порядок неоднозначным.',
        ];
        if (!self::normalizationAvailable()) {
            $notes[] = 'Модуль intl недоступен: проверка нормализации Unicode пропущена, различия форм показываются как расхождение значений.';
        }
        if ($counts['truncated'] === 1) {
            $notes[] = 'Список находок сокращён; полное число — в counts.findings.';
        }
        return $notes;
    }
}
