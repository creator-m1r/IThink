<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaSecrets.php';
require_once __DIR__ . '/RitaErrors.php';

/**
 * Журнал аудита админ-панели Риты (этап 48): история действий реестра алгоритмов и настроек, manifest доверенных
 * артефактов и плановых проверок. Читает настоящие журналы, которые уже пишут этапы 42–47:
 *
 *   rita_version_log   — создание и правка версий, связи, массовые операции и импорт реестра;
 *   rita_manifest_log  — регистрация, активация, rebaseline, отзыв manifest и прогоны целостности.
 *
 * Запись аудита: кто (author из RequestContext), что (действие), версия, время и основание (источник, заметка или
 * причина). Данные отдаются только администратору — проверка прав остаётся в RitaEngineRouter (RequestContext /
 * MODEL_ROLES); сам класс прав не знает и никакого кода из базы не исполняет. Журналы неизменяемы: здесь только
 * чтение, фильтрация и выгрузка.
 *
 *   list($filters, $limit, $offset) — записи newest-first с фильтрами area, action, actor, subject, from, to, q;
 *   export($filters, $format)       — тот же набор в JSON (с hash содержимого) или CSV для Excel; без записи.
 */
final class RitaAudit
{
    public const AREAS = ['versions', 'manifests'];
    public const FORMATS = ['json', 'csv'];
    private const MAX_LIMIT = 1000;
    private const SCAN_LIMIT = 20000;

    /** Русские подписи действий: человек видит смысл, а не код. */
    private const ACTION_RU = [
        'create' => 'создание версии',
        'change' => 'смена состояния',
        'link' => 'новая связь',
        'link-state' => 'состояние связи',
        'bulk-apply' => 'массовое применение',
        'bulk-rejected' => 'пачка отклонена',
        'import' => 'импорт реестра',
        'import-link' => 'импорт связи',
        'register' => 'регистрация manifest',
        'activate' => 'активация manifest',
        'rebaseline' => 'новая версия manifest',
        'retire' => 'отзыв manifest',
        'check' => 'проверка целостности',
        'schedule-create' => 'новое расписание',
        'schedule-update' => 'правка расписания',
        'schedule-run' => 'прогон по расписанию',
    ];

    private const AREA_RU = ['versions' => 'Реестр версий', 'manifests' => 'Доверенные артефакты'];

    public function __construct(private PDO $pdo) {}

    private static function text(mixed $v, int $max): string { return mb_substr(trim((string)($v ?? '')), 0, $max); }

    private static function bad(string $msg): never { throw RitaErrors::problem('VALIDATION_ERROR', $msg); }

    /** Значение LIKE с экранированием шаблонных символов: поиск по буквальному тексту, а не по маске. */
    private static function like(string $q): string
    {
        return '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $q) . '%';
    }

    /** Разобранные фильтры: невалидные значения — 422, а не молчаливая пустая выдача. */
    public static function filters(array $q): array
    {
        $f = [
            'area' => self::text($q['area'] ?? '', 16),
            'action' => self::text($q['action'] ?? '', 24),
            'actor' => self::text($q['actor'] ?? '', 160),
            'subject' => self::text($q['subject'] ?? ($q['target'] ?? ''), 60),
            'from' => self::text($q['from'] ?? '', 40),
            'to' => self::text($q['to'] ?? '', 40),
            'q' => self::text($q['q'] ?? '', 160),
        ];
        if ($f['area'] !== '' && !in_array($f['area'], self::AREAS, true)) self::bad('area: versions | manifests');
        foreach (['from', 'to'] as $k) {
            if ($f[$k] !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}(?:[T ]\d{2}:\d{2}(?::\d{2})?(?:Z|[+-]\d{2}:?\d{2})?)?$/', $f[$k])) {
                self::bad("{$k}: дата ISO (2026-10-29 или 2026-10-29T12:00:00Z)");
            }
        }
        return $f;
    }

    private function all(string $sql, array $args = []): array
    {
        $s = $this->pdo->prepare($sql);
        $s->execute($args);
        return $s->fetchAll(PDO::FETCH_ASSOC);
    }

    /** WHERE для одной таблицы журнала: значения подставляются только через параметры. */
    private static function where(array $f): array
    {
        $w = []; $a = [];
        if ($f['action'] !== '') { $w[] = 'l.action = :action'; $a['action'] = $f['action']; }
        if ($f['actor'] !== '') { $w[] = 'LOWER(l.author) = LOWER(:actor)'; $a['actor'] = $f['actor']; }
        if ($f['subject'] !== '') { $w[] = 'l.subject = :subject'; $a['subject'] = $f['subject']; }
        if ($f['from'] !== '') { $w[] = 'l.at >= :from'; $a['from'] = $f['from']; }
        if ($f['to'] !== '') { $w[] = 'l.at <= :to'; $a['to'] = $f['to']; }
        if ($f['q'] !== '') {
            $w[] = "(l.action LIKE :q ESCAPE '!' OR l.subject LIKE :q ESCAPE '!' OR l.author LIKE :q ESCAPE '!' OR l.detail LIKE :q ESCAPE '!')";
            $a['q'] = self::like($f['q']);
        }
        return [$w ? ' WHERE ' . implode(' AND ', $w) : '', $a];
    }

    private static function detail(mixed $v): array|string|null
    {
        if ($v === null) return null;
        $s = (string)$v;
        if (str_starts_with($s, '{') || str_starts_with($s, '[')) {
            $d = json_decode($s, true);
            return is_array($d) ? $d : $s;
        }
        return $s;
    }

    /** Основание записи: источник, заметка или понятная причина — всегда непустое для человека. */
    private static function basis(string $action, array $detail, ?string $fallback): ?string
    {
        foreach (['source', 'note', 'why', 'reason'] as $k) {
            if (isset($detail[$k]) && is_scalar($detail[$k]) && trim((string)$detail[$k]) !== '') return (string)$detail[$k];
        }
        if ($action === 'link' && isset($detail['to'])) return 'связь ' . ($detail['kind'] ?? 'depends') . ' → ' . $detail['to'];
        if ($action === 'link-state') return 'связь ' . ($detail['link'] ?? '') . ': ' . ($detail['from'] ?? '?') . ' → ' . ($detail['to_state'] ?? '?');
        if (($action === 'bulk-apply' || $action === 'bulk-rejected') && isset($detail['action'])) {
            return 'пачка «' . $detail['action'] . '», элементов: ' . (($detail['counts']['total'] ?? null) ?? count($detail['items'] ?? []));
        }
        if ($action === 'import' || $action === 'import-link') return 'политика ' . ($detail['policy'] ?? 'skip');
        return $fallback;
    }

    /** Записи одного журнала с join к реестру: имя и версия остаются даже у правок без label в detail. */
    private function rows(string $table, string $joinTable, string $versionColumn, array $f): array
    {
        [$where, $args] = self::where($f);
        $sql = "SELECT l.id, l.at, l.action, l.subject, l.detail, l.author,"
            . " r.name AS ref_name, r.{$versionColumn} AS ref_label"
            . " FROM {$table} l LEFT JOIN {$joinTable} r ON r.id = l.subject"
            . $where . " ORDER BY l.at DESC, l.id DESC LIMIT " . self::SCAN_LIMIT;
        return $this->all($sql, $args);
    }

    private static function versionRecord(array $r): array
    {
        $detail = self::detail($r['detail']);
        $d = is_array($detail) ? $detail : [];
        $action = (string)$r['action'];
        $version = $d['label'] ?? $d['toVersion'] ?? $d['fromVersion'] ?? ($r['ref_label'] ?? null);
        $basis = self::basis($action, $d, 'журнал реестра версий');
        return RitaSecrets::mask([
            'id' => (string)$r['id'], 'at' => (string)$r['at'], 'area' => 'versions',
            'areaLabel' => self::AREA_RU['versions'], 'action' => $action,
            'actionLabel' => self::ACTION_RU[$action] ?? $action,
            'actor' => (string)$r['author'], 'subject' => $r['subject'] !== null ? (string)$r['subject'] : null,
            'targetKind' => 'version', 'name' => $d['name'] ?? ($r['ref_name'] ?? null),
            'version' => $version !== null ? (string)$version : null,
            'hash' => isset($d['hash']) ? (string)$d['hash'] : (isset($d['toHash']) ? (string)$d['toHash'] : null),
            'basis' => $basis, 'detail' => $detail,
        ]);
    }

    private static function manifestRecord(array $r): array
    {
        $detail = self::detail($r['detail']);
        $d = is_array($detail) ? $detail : [];
        $action = (string)$r['action'];
        $version = $d['version'] ?? $d['toVersion'] ?? $d['fromVersion'] ?? ($r['ref_label'] ?? null);
        $basis = self::basis($action, $d, 'журнал доверенных артефактов и проверок');
        $hash = $d['hash'] ?? $d['toHash'] ?? $d['actualHash'] ?? null;
        return RitaSecrets::mask([
            'id' => (string)$r['id'], 'at' => (string)$r['at'], 'area' => 'manifests',
            'areaLabel' => self::AREA_RU['manifests'], 'action' => $action,
            'actionLabel' => self::ACTION_RU[$action] ?? $action,
            'actor' => (string)$r['author'], 'subject' => $r['subject'] !== null ? (string)$r['subject'] : null,
            'targetKind' => 'manifest', 'name' => $d['name'] ?? ($r['ref_name'] ?? null),
            'version' => $version !== null ? (string)$version : null,
            'hash' => $hash !== null ? (string)$hash : null,
            'basis' => $basis, 'detail' => $detail,
        ]);
    }

    /** Все подходящие записи, новые первыми; обрезка по limit/offset — после объединения двух журналов. */
    private function matched(array $f): array
    {
        $rows = [];
        if ($f['area'] === '' || $f['area'] === 'versions') {
            foreach ($this->rows('rita_version_log', 'rita_version', 'label', $f) as $r) $rows[] = self::versionRecord($r);
        }
        if ($f['area'] === '' || $f['area'] === 'manifests') {
            foreach ($this->rows('rita_manifest_log', 'rita_manifest', 'version', $f) as $r) $rows[] = self::manifestRecord($r);
        }
        usort($rows, static fn(array $a, array $b): int => [$b['at'], $b['id']] <=> [$a['at'], $a['id']]);
        return $rows;
    }

    public function list(array $query = [], int $limit = 200, int $offset = 0): array
    {
        $f = self::filters($query);
        $limit = max(1, min(self::MAX_LIMIT, $limit));
        $offset = max(0, min(self::SCAN_LIMIT, $offset));
        $rows = $this->matched($f);
        $total = count($rows);
        return [
            'format' => 'rita-audit/1', 'generatedAt' => gmdate('c'), 'filters' => RitaSecrets::mask($f),
            'count' => max(0, min($limit, $total - $offset)), 'total' => $total,
            'limit' => $limit, 'offset' => $offset, 'records' => array_slice($rows, $offset, $limit),
        ];
    }

    /** Выгрузка того же набора: JSON с hash содержимого либо CSV (UTF-8 BOM, «;», защита от формул Excel). */
    public function export(array $query, string $format = 'json'): array
    {
        $format = strtolower(trim($format));
        if (!in_array($format, self::FORMATS, true)) self::bad('format: json | csv');
        $f = self::filters($query);
        $rows = $this->matched($f);
        $at = gmdate('c');
        if ($format === 'json') {
            $sorted = $rows;
            usort($sorted, static fn(array $a, array $b): int => (string)$a['id'] <=> (string)$b['id']);
            $body = [
                'format' => 'rita-audit/1', 'schemaVersion' => 1, 'exportedAt' => $at, 'source' => 'journals',
                'filters' => RitaSecrets::mask($f), 'count' => count($rows), 'records' => $rows,
                'hash' => hash('sha256', json_encode(['schemaVersion' => 1, 'records' => $sorted], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)),
            ];
            return ['format' => 'json', 'filename' => 'rita-audit.json', 'contentType' => 'application/json; charset=utf-8', 'body' => $body, 'count' => count($rows)];
        }
        $cell = static function (mixed $v): string {
            $s = (string)($v ?? '');
            if ($s !== '' && strpbrk($s[0], '=+-@') !== false && !is_numeric($s)) $s = "'" . $s;
            return '"' . str_replace('"', '""', $s) . '"';
        };
        $out = "\xEF\xBB\xBF" . implode(';', array_map($cell, ['Время', 'Кто', 'Раздел', 'Действие', 'Цель', 'Название', 'Версия', 'Hash', 'Основание'])) . "\r\n";
        foreach ($rows as $r) {
            $out .= implode(';', array_map($cell, [$r['at'], $r['actor'], $r['areaLabel'], $r['actionLabel'],
                $r['subject'], $r['name'], $r['version'], $r['hash'], $r['basis']])) . "\r\n";
        }
        return ['format' => 'csv', 'filename' => 'rita-audit.csv', 'contentType' => 'text/csv; charset=utf-8', 'body' => $out, 'count' => count($rows)];
    }
}
