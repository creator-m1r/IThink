<?php
declare(strict_types=1);

require_once __DIR__ . '/../infra/RitaErrors.php';

/**
 * Версионирование API реестра Риты (этап 55 админ-панели).
 *
 * Версия выбирается в адресе: /api/v1/rita/… (прежний вход) или /api/v2/rita/… (текущий). Старый адрес
 * /api/rita/… остаётся версией 1, чтобы уже написанные клиенты ничего не заметили; им же можно назвать версию
 * заголовком X-Rita-Api-Version, не меняя адрес. Неподдерживаемая версия — 406 UNSUPPORTED_API_VERSION.
 *
 * Правило совместимости — только добавление. Новые поля появляются рядом со старыми, существующие поля, их типы,
 * имена схем format и коды ошибок не меняются. Версия 2 добавляет apiVersion в тело ответа и page
 * { hasMore, nextOffset } к страничным ответам; total, count, limit, offset и сами записи остаются прежними.
 * Выгрузки (registry/export, audit/export) и снимок для зеркала (registry/snapshot) не обёртываются: файл остаётся
 * байт в байт совместимым с импортом, а hash снимка не зависит от версии API.
 *
 * Здесь же лежит описание контракта для администратора и поддержки: GET /rita/api отдаёт версии, маршруты,
 * поля ответа, коды ошибок и правила. Исполняемого кода из запроса нет: таблицы — обычные массивы PHP.
 */
final class RitaApi
{
    /** Текущая версия для новых клиентов; старые адреса по умолчанию остаются на версии 1. */
    public const CURRENT = '2';
    /** Версия адреса без номера и ответа по умолчанию: прежнее поведение не меняется. */
    public const DEFAULT = '1';
    /** @var string[] поддерживаемые версии; удаление старой версии — отдельное решение, а не следствие правки. */
    public const SUPPORTED = ['1', '2'];
    public const HEADER = 'X-Rita-Api-Version';
    public const COMPATIBILITY = 'additive-only';

    /** @var array<string, array<int, array{kind: string, field: string, compatible: bool, note: string}>> */
    public const CHANGES = [
        '1' => [],
        '2' => [
            ['kind' => 'field-added', 'field' => 'apiVersion', 'compatible' => true,
                'note' => 'Версия API в теле ответа; старые поля не меняются.'],
            ['kind' => 'field-added', 'field' => 'page', 'compatible' => true,
                'note' => 'page.hasMore и page.nextOffset для страниц; total, count, limit и offset сохранены.'],
        ],
    ];

    /**
     * Маршруты реестра, доступные в обеих версиях. Статусы включают общие 401/403/406/503 и собственные коды
     * маршрута; поля перечислены для страничных ответов, где добавление page важно клиенту.
     *
     * @var array<int, array{method: string, path: string, since: string, statuses: int[], fields?: string[]}>
     */
    public const ROUTES = [
        ['method' => 'GET', 'path' => '/rita/consciousness', 'since' => '1', 'statuses' => [200, 401, 406, 422, 503],
            'fields' => ['format', 'session', 'state', 'cycles', 'next_tick', 'worker_online', 'candidate_count', 'last_result', 'recent_cycles', 'candidates', 'reviews']],
        ['method' => 'POST', 'path' => '/rita/consciousness/start', 'since' => '1', 'statuses' => [200, 401, 406, 422, 503]],
        ['method' => 'POST', 'path' => '/rita/consciousness/pause', 'since' => '1', 'statuses' => [200, 401, 406, 422, 503]],
        ['method' => 'POST', 'path' => '/rita/consciousness/resume', 'since' => '1', 'statuses' => [200, 401, 406, 422, 503]],
        ['method' => 'POST', 'path' => '/rita/consciousness/stop', 'since' => '1', 'statuses' => [200, 401, 406, 422, 503]],
        ['method' => 'POST', 'path' => '/rita/consciousness/dismiss', 'since' => '1', 'statuses' => [200, 401, 406, 422, 503]],
        ['method' => 'POST', 'path' => '/rita/consciousness/compare', 'since' => '1', 'statuses' => [200, 401, 406, 422, 503]],
        ['method' => 'POST', 'path' => '/rita/consciousness/decision', 'since' => '1', 'statuses' => [200, 401, 406, 422, 503]],
        ['method' => 'GET', 'path' => '/rita/api', 'since' => '1', 'statuses' => [200, 401, 403, 406, 503],
            'fields' => ['format', 'requestedVersion', 'currentVersion', 'defaultVersion', 'supported', 'header', 'compatibility', 'versions', 'routes', 'errors', 'fields', 'policy']],
        ['method' => 'GET', 'path' => '/rita/error-codes', 'since' => '1', 'statuses' => [200, 401, 403, 406, 503],
            'fields' => ['format', 'codes']],
        ['method' => 'GET', 'path' => '/rita/handlers', 'since' => '1', 'statuses' => [200, 401, 403, 406, 503]],
        ['method' => 'GET', 'path' => '/rita/versions', 'since' => '1', 'statuses' => [200, 401, 403, 406, 422, 503],
            'fields' => ['format', 'versions', 'total', 'count', 'limit', 'offset']],
        ['method' => 'POST', 'path' => '/rita/versions', 'since' => '1', 'statuses' => [201, 401, 403, 406, 409, 422, 503]],
        ['method' => 'GET', 'path' => '/rita/versions/{id}/impact', 'since' => '1', 'statuses' => [200, 401, 403, 404, 406, 422, 503]],
        ['method' => 'GET', 'path' => '/rita/versions/{id}/log', 'since' => '1', 'statuses' => [200, 401, 403, 404, 406, 422, 503]],
        ['method' => 'POST', 'path' => '/rita/versions/{id}/change', 'since' => '1', 'statuses' => [200, 401, 403, 404, 406, 409, 422, 503]],
        ['method' => 'POST', 'path' => '/rita/versions/bulk', 'since' => '1', 'statuses' => [200, 401, 403, 406, 409, 422, 503]],
        ['method' => 'GET', 'path' => '/rita/version-links', 'since' => '1', 'statuses' => [200, 401, 403, 406, 422, 503],
            'fields' => ['format', 'links', 'total', 'count', 'limit', 'offset']],
        ['method' => 'POST', 'path' => '/rita/version-links', 'since' => '1', 'statuses' => [201, 401, 403, 406, 409, 422, 503]],
        ['method' => 'PUT', 'path' => '/rita/version-links/{id}', 'since' => '1', 'statuses' => [200, 401, 403, 404, 406, 422, 503]],
        ['method' => 'GET', 'path' => '/rita/manifests', 'since' => '1', 'statuses' => [200, 401, 403, 406, 503]],
        ['method' => 'POST', 'path' => '/rita/manifests', 'since' => '1', 'statuses' => [201, 401, 403, 406, 409, 422, 503]],
        ['method' => 'GET', 'path' => '/rita/drift', 'since' => '1', 'statuses' => [200, 401, 403, 406, 503]],
        ['method' => 'GET', 'path' => '/rita/integrity/runs', 'since' => '1', 'statuses' => [200, 401, 403, 406, 503]],
        ['method' => 'POST', 'path' => '/rita/integrity/check', 'since' => '1', 'statuses' => [201, 401, 403, 406, 422, 503]],
        ['method' => 'GET', 'path' => '/rita/audit', 'since' => '1', 'statuses' => [200, 401, 403, 406, 422, 503],
            'fields' => ['format', 'filters', 'count', 'total', 'limit', 'offset', 'records']],
        ['method' => 'GET', 'path' => '/rita/audit/export', 'since' => '1', 'statuses' => [200, 401, 403, 406, 422, 503]],
        ['method' => 'GET', 'path' => '/rita/registry/export', 'since' => '1', 'statuses' => [200, 401, 403, 406, 503]],
        ['method' => 'GET', 'path' => '/rita/registry/snapshot', 'since' => '1', 'statuses' => [200, 304, 401, 403, 406, 503],
            'fields' => ['format', 'schemaVersion', 'source', 'snapshotVersion', 'counts', 'algorithms', 'hash']],
        ['method' => 'GET', 'path' => '/rita/registry/health', 'since' => '1', 'statuses' => [200, 401, 403, 406, 503],
            'fields' => ['format', 'status', 'healthy', 'ready', 'at', 'checks', 'counts']],
        ['method' => 'GET', 'path' => '/rita/registry/schema', 'since' => '1', 'statuses' => [200, 401, 403, 406, 503],
            'fields' => ['format', 'version', 'targetVersion', 'hash', 'appliedHash', 'pending', 'source', 'tables', 'learned', 'journal', 'at']],
        ['method' => 'POST', 'path' => '/rita/registry/schema', 'since' => '1', 'statuses' => [200, 201, 401, 403, 406, 422, 503],
            'fields' => ['format', 'version', 'hash', 'source', 'changed', 'from', 'applied', 'warnings', 'skipped', 'learned', 'journal', 'at']],
        ['method' => 'POST', 'path' => '/rita/registry/import', 'since' => '1', 'statuses' => [200, 201, 401, 403, 406, 409, 422, 503]],
    ];

    /**
     * Путь реестра → версия из адреса и путь без префикса. Без номера версии version = ''.
     *
     * @return array{version: string, path: string, explicit: bool}
     */
    public static function parse(string $path): array
    {
        if (!preg_match('#^/api(?:/v([0-9]+))?/rita(/.*)?$#', $path, $m)) {
            return ['version' => '', 'path' => rtrim($path, '/'), 'explicit' => false];
        }
        $version = (string)($m[1] ?? '');
        return ['version' => $version, 'path' => rtrim((string)($m[2] ?? ''), '/'), 'explicit' => $version !== ''];
    }

    /**
     * Действующая версия запроса: номер в адресе важнее заголовка, заголовок — важнее умолчанию. Старый адрес без
     * номера и без заголовка получает версию 1, поэтому уже написанные клиенты работают по-прежнему.
     */
    public static function negotiate(array $parsed, array $headers): string
    {
        $requested = $parsed['explicit']
            ? (string)$parsed['version']
            : strtolower(trim((string)($headers[strtolower(self::HEADER)] ?? '')));
        $requested = ltrim($requested, 'vV');
        if ($requested === '') return self::DEFAULT;
        if (!in_array($requested, self::SUPPORTED, true)) {
            throw RitaErrors::problem('UNSUPPORTED_API_VERSION',
                'Версия API «' . $requested . '» не поддерживается. Доступны версии: ' . implode(', ', self::SUPPORTED) . '.',
                ['requested' => $requested, 'supported' => self::SUPPORTED, 'current' => self::CURRENT]);
        }
        return $requested;
    }

    /** Заголовки ответа реестра: действующая версия, текущая версия сервера и ключ кэша по заголовку. */
    public static function headers(string $version): array
    {
        return [
            self::HEADER => $version,
            'X-Rita-Api-Current' => self::CURRENT,
            'Vary' => self::HEADER,
        ];
    }

    /**
     * Добавки версии 2 к настоящему ответу. Старые поля не переписываются; выгрузки не трогаются, чтобы файл и его
     * hash оставались прежними. Страница получает page { hasMore, nextOffset } по тем же total/count/limit/offset.
     */
    public static function shape(string $version, string $path, mixed $body): mixed
    {
        if ($version !== self::CURRENT || !is_array($body) || array_is_list($body)) return $body;
        if (str_starts_with($path, '/registry/export') || str_starts_with($path, '/registry/snapshot')
            || str_starts_with($path, '/audit/export')) return $body;
        if (!array_key_exists('apiVersion', $body)) $body = ['apiVersion' => self::CURRENT] + $body;
        if (isset($body['total'], $body['count'], $body['limit'], $body['offset'])) {
            $shown = (int)$body['offset'] + (int)$body['count'];
            $total = (int)$body['total'];
            $body['page'] = ['hasMore' => $shown < $total, 'nextOffset' => $shown < $total ? $shown : null];
        }
        return $body;
    }

    /** Описание версий, маршрутов, полей и кодов: то, что клиент и поддержка могут проверить без чтения кода. */
    public static function describe(string $requested): array
    {
        $versions = [];
        foreach (self::SUPPORTED as $version) {
            $versions[] = [
                'version' => $version,
                'status' => $version === self::CURRENT ? 'current' : 'supported',
                'pathPrefix' => '/api/v' . $version . '/rita',
                'changes' => self::CHANGES[$version] ?? [],
            ];
        }
        $errors = [];
        foreach (RitaErrors::catalog() as $entry) {
            $errors[] = ['code' => $entry['code'], 'status' => $entry['status']];
        }
        return [
            'format' => 'rita-api/1',
            'requestedVersion' => $requested,
            'currentVersion' => self::CURRENT,
            'defaultVersion' => self::DEFAULT,
            'supported' => self::SUPPORTED,
            'header' => self::HEADER,
            'compatibility' => self::COMPATIBILITY,
            'versions' => $versions,
            'routes' => self::ROUTES,
            'errors' => $errors,
            'fields' => [
                'stable' => ['format', 'total', 'count', 'limit', 'offset'],
                'addedIn2' => ['apiVersion', 'page'],
                'page' => ['hasMore' => 'есть ли ещё записи после этой страницы', 'nextOffset' => 'offset следующей страницы или null'],
                'error' => ['type', 'title', 'status', 'code', 'message', 'detail', 'details', 'requestId'],
            ],
            'policy' => [
                'Старые версии не удаляются и не меняют смысл полей: новый ответ только дополняет прежний.',
                'Существующие поля не переименовываются и не меняют тип; новые поля появляются рядом.',
                'Коды ошибок и HTTP-статусы стабильны; новый код добавляется, прежний не переписывается.',
                'Версия в адресе /api/v{version}/rita важнее заголовка ' . self::HEADER . '; без них действует версия 1.',
                'Неподдерживаемая версия — 406 UNSUPPORTED_API_VERSION, ничего не изменяется.',
                'Выгрузки registry/export и audit/export не обёртываются и остаются совместимы с импортом.',
            ],
        ];
    }
}
