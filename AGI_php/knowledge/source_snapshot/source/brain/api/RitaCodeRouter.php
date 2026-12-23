<?php
declare(strict_types=1);

require_once __DIR__ . '/../competences/code/src/RitaCodeStudio.php';

/**
 * Студия Риты в МИР Код (/api/v1/rita/code/*, Rita/docs/48-COMPETENCES.md, раздел 16): ручной режим программирования.
 *
 *   GET  /api/v1/rita/code/catalog                                  архитектуры, языки, параметры, блоки, опыт навыка
 *   POST /api/v1/rita/code/block      {arch, lang, id, params}      блок тремя видами: функции, язык сущностей, код
 *   POST /api/v1/rita/code/build      {arch, lang, params, blocks, check}  проект: файлы с текстом, причины, проверка
 *   POST /api/v1/rita/code/understand {text}                        описание словами → заполненная форма студии
 *   POST /api/v1/rita/code/links      {arch, lang, params, blocks}  связи сцены: кто чьи функции зовёт
 *   POST /api/v1/rita/code/custom     {title, body, tests, lang}     свой блок: разбор, проверка тестами, в память навыка
 *   GET  /api/v1/rita/code/know?q=телефон                           контейнер сущности картины навыка
 *
 * Проверка (компиляция и тесты) — только в защищённой среде (sandbox-exec) или при MIR_RITA_CODE_CHECK=1 на сервере,
 * где снаружи стоит контейнер; иначе сборка без проверки. Память — RITA_CODE_DB (SQLite) или память Риты по умолчанию.
 */
final class RitaCodeRouter
{
    public static function canHandle(string $path): bool { return (bool)preg_match('#^/api(?:/v1)?/rita/code(?:/|$)#', $path); }

    public function dispatch(string $method, string $path, array $query, ?array $body): array
    {
        $p = rtrim(preg_replace('#^/api(?:/v1)?/rita/code#', '', $path) ?? '', '/');
        $in = $body ?? [];
        $ok = fn(array $b, int $status = 200) => ['status' => $status, 'body' => $b, 'headers' => ['Cache-Control' => 'no-store']];
        $bad = fn(string $m, int $status = 400) => $ok(['ok' => false, 'message' => $m], $status);
        try {
            $studio = new RitaCodeStudio(new RitaCode(RitaMemory::open(getenv('RITA_CODE_DB') ?: null)));
            if ($method === 'GET' && $p === '/catalog') return $ok(['ok' => true] + $studio->catalog());
            if ($method === 'GET' && $p === '/know') {
                $k = (new RitaCode(RitaMemory::open(getenv('RITA_CODE_DB') ?: null)))->know((string)($query['q'] ?? ''));
                return $k === null ? $bad('такой сущности в картине навыка нет', 404) : $ok(['ok' => true, 'entity' => $k]);
            }
            if ($method !== 'POST') return $bad('метод не поддержан', 405);
            $arch = (string)($in['arch'] ?? '');
            $lang = (string)($in['lang'] ?? '');
            $params = is_array($in['params'] ?? null) ? $in['params'] : [];
            if ($p === '/block') return $ok(['ok' => true] + $studio->block($arch, $lang, (string)($in['id'] ?? ''), $params));
            if ($p === '/build') {
                $blocks = array_values(array_map('strval', is_array($in['blocks'] ?? null) ? $in['blocks'] : []));
                if (count($blocks) > 200) return $bad('слишком много блоков');
                $check = !empty($in['check']) && (RitaCodeCheck::jailed() || getenv('MIR_RITA_CODE_CHECK') === '1');
                return $ok(['ok' => true, 'checked' => $check] + $studio->build($arch, $lang, $params, $blocks, $check));
            }
            if ($p === '/links') return $ok(['ok' => true, 'links' => $studio->links($arch, $lang, $params, array_values(array_map('strval', (array)($in['blocks'] ?? []))))]);
            if ($p === '/custom') {
                $body = (string)($in['body'] ?? ''); $tests = (string)($in['tests'] ?? '');
                if ($body === '' || strlen($body) > 20000 || strlen($tests) > 20000) return $bad('блок и тесты — до 20000 знаков');
                return $ok($studio->custom((string)($in['title'] ?? ''), $body, $tests, $lang ?: 'python'));
            }
            if ($p === '/understand') {
                $text = trim((string)($in['text'] ?? ''));
                if ($text === '' || mb_strlen($text) > 4000) return $bad('нужно описание до 4000 знаков');
                return $ok(['ok' => true] + $studio->understand($text));
            }
            return $bad('маршрут не найден', 404);
        } catch (InvalidArgumentException $e) {
            return $bad($e->getMessage());
        } catch (Throwable $e) {
            return $bad('Рита не смогла: ' . $e->getMessage(), 500);
        }
    }
}
