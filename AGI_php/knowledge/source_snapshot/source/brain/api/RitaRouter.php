<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaService.php';

/** /api/v1/rita — status, history, ask. Rights come from the signed-in user (see RitaService). */
final class RitaRouter
{
    public function __construct(private RitaService $rita) {}

    /** Только собственные точные пары метода/пути компаньона; остальное под /rita обрабатывает движок. */
    public static function canHandle(string $path): bool { return (bool)preg_match('#^/api(?:/v1)?/rita/(?:status|history|ask)(?:/|$)#', $path); }

    public function dispatch(RequestContext $ctx, string $method, string $path, array $query, ?array $body): array
    {
        $p = preg_replace('#^/api(?:/v1)?/rita#', '', $path) ?: '/';
        $ok = fn(array $b, int $s = 200) => ['status' => $s, 'body' => $b, 'headers' => ['Cache-Control' => 'no-store']];
        if ($method === 'GET' && $p === '/status') return $ok($this->rita->status($ctx));
        if ($method === 'GET' && $p === '/history') return $ok($this->rita->history($ctx, ($query['projectId'] ?? '') !== '' ? (string)$query['projectId'] : null));
        if ($method === 'POST' && $p === '/ask') return $ok($this->rita->ask($ctx, $body ?? []));
        throw new MirProblem(404, 'NOT_FOUND', 'Маршрут не найден.');
    }
}
