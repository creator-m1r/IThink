<?php
declare(strict_types=1);

require_once __DIR__ . '/../infra/mirror/RitaMirrorStatus.php';

/**
 * Состояние зеркала памяти и алгоритмов. Только чтение метаданных с действующим RequestContext:
 *   GET  /api/v1/rita-mirror/state                сводка для вошедшего — только доступные ему реплики
 *   GET  /api/v1/rita-mirror/replicas             реплики: состояние, отставание, проверено, операции
 *   GET  /api/v1/rita-mirror/replicas/{id}        одна реплика; чужой — 404
 *   GET  /api/v1/rita-mirror/replicas/{id}/operations   что разрешено с этой репликой и почему нет
 *   GET  /api/v1/rita-mirror/revisions            ревизии и к каким репликам применены
 *   GET  /api/v1/rita-mirror/checks               проверки реплик (успешные и неудачные)
 *   GET  /api/v1/rita-mirror/restore-points       доступные точки восстановления (резервные копии)
 *   GET  /api/v1/rita-mirror/errors               карантин, неудачные проверки и восстановления
 *   GET  /api/v1/admin/rita-mirror/...            то же, но администратору: все реплики и операции
 *
 * Гость получает 401, вошедший не-администратор на /admin/rita-mirror — 403. Байты копий,
 * manifest, storage_ref, reason_text и секреты не отдаются: только идентификаторы, коды,
 * хеши, числа и время. Хеш подтверждает целостность относительно ожидаемого значения, но не
 * истинность факта; список операций не является их выполнением.
 */
final class RitaMirrorRouter
{
    public function __construct(private RitaMirrorStatus $status) {}

    public static function canHandle(string $path): bool
    {
        return (bool)preg_match('#^/api(?:/v1)?/(?:admin/)?rita-mirror(?:/|$)#', $path);
    }

    public function dispatch(RequestContext $ctx, string $method, string $path, array $query): array
    {
        if (!$ctx->isAuthenticated() || $ctx->getUserId() === null || $ctx->getUserId() === '') {
            throw new MirProblem(401, 'UNAUTHORIZED', 'Состояние зеркала доступно после входа.');
        }
        $adminPath = (bool)preg_match('#^/api(?:/v1)?/admin/rita-mirror#', $path);
        if ($adminPath && !$ctx->isAdmin()) {
            throw new MirProblem(403, 'FORBIDDEN', 'Раздел зеркала доступен администратору.');
        }
        if ($method !== 'GET') {
            throw new MirProblem(405, 'METHOD_NOT_ALLOWED', 'Состояние зеркала только читается.');
        }
        $p = (string)preg_replace('#^/api(?:/v1)?/(?:admin/)?rita-mirror#', '', $path);
        $p = rtrim($p, '/');
        $ok = static fn(array $body): array => ['status' => 200, 'body' => $body, 'headers' => ['Cache-Control' => 'no-store']];

        if ($p === '/state') return $ok($this->status->state($ctx));
        if ($p === '/replicas') {
            $items = $this->status->replicas($ctx, $query);
            return $ok(['items' => $items, 'total' => count($items), 'admin' => $ctx->isAdmin()]);
        }
        if (preg_match('#^/replicas/([A-Za-z0-9._-]{1,128})(/operations)?$#', $p, $m)) {
            $id = (string)$m[1];
            if (($m[2] ?? '') === '/operations') return $ok($this->status->operations($ctx, $id));
            $replica = $this->status->replica($ctx, $id);
            if ($replica === null) throw new MirProblem(404, 'NOT_FOUND', 'Реплика не найдена или недоступна.');
            return $ok($replica);
        }
        if ($p === '/revisions') {
            $items = $this->status->revisions($ctx, $query);
            return $ok(['items' => $items, 'total' => count($items)]);
        }
        if ($p === '/checks') {
            $items = $this->status->checks($ctx, $query);
            return $ok(['items' => $items, 'total' => count($items)]);
        }
        if ($p === '/restore-points') return $ok($this->status->restorePoints($ctx, $query));
        if ($p === '/errors') return $ok($this->status->errors($ctx, $query));
        throw new MirProblem(404, 'NOT_FOUND', 'Маршрут не найден.');
    }
}
