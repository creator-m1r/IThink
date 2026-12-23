<?php
declare(strict_types=1);

/**
 * Маскирование секретов и абсолютных путей в ответах админ-панели Риты (этап 50).
 *
 * Реестр версий, manifest, журналы, аудит и выгрузки хранят свободные поля source, note и detail. Туда может
 * попасть ключ поставщика, пароль, токен или абсолютный путь сервера. Наружу такие значения не отдаются: текст
 * маскируется, обычные значения (относительные пути, имена, версии, hash, даты) остаются видимыми.
 *
 * Правила:
 *   mask($value)          — рекурсивно по массиву; секретное поле по имени (password, token, apiKey…) скрывается
 *                           целиком, строки проверяются на ключи, токены, данные в URL и абсолютные пути;
 *   text($value)          — маскирование одной строки;
 *   isSecretKey($key)     — имя поля похоже на секрет (author, source, name и hash — нет).
 *
 * Это только отображение: данные в базе не переписываются, класс ничего не читает из запроса и не исполняет.
 */
final class RitaSecrets
{
    public const MASK = '***';

    /** Части имени поля, которые означают секрет. Сравнение — по нормализованному имени без разделителей. */
    private const SECRET_KEYS = [
        'password', 'passwd', 'pwd', 'secret', 'token', 'apikey', 'accesskey', 'privatekey',
        'credential', 'credentials', 'authorization', 'cookie', 'sessionid', 'signature', 'salt',
    ];

    /** Секретное поле: password, api_key, apiKey, accessToken, x-api-key, privateKey, credentials… */
    public static function isSecretKey(string $key): bool
    {
        $norm = strtolower((string)preg_replace('/[^A-Za-z0-9]+/', '', $key));
        if ($norm === '') return false;
        foreach (self::SECRET_KEYS as $part) {
            if ($norm === $part || str_ends_with($norm, $part) || str_starts_with($norm, $part)) return true;
        }
        return false;
    }

    /** Путь по умолчанию — корень репозитория: его префикс в ответах заменяется на <корень>. */
    private static function root(?string $root): string
    {
        if ($root !== null && trim($root) !== '') return rtrim(str_replace('\\', '/', $root), '/');
        return rtrim(str_replace('\\', '/', dirname(__DIR__, 3)), '/');
    }

    /** Домашний каталог пользователя скрывается до «~»: имя владельца сервера наружу не уходит. */
    private static function home(): ?string
    {
        foreach ([getenv('HOME') ?: null, $_SERVER['HOME'] ?? null, $_SERVER['USERPROFILE'] ?? null] as $home) {
            if (is_string($home) && trim($home) !== '') return rtrim(str_replace('\\', '/', $home), '/');
        }
        return null;
    }

    /** Абсолютные пути: корень репозитория и домашний каталог — понятной меткой, остальное — «…/имя». */
    private static function paths(string $text, ?string $root): string
    {
        $root = self::root($root);
        if ($root !== '' && str_contains($text, $root)) $text = str_replace($root, '<корень>', $text);
        $home = self::home();
        if ($home !== null && $home !== '' && str_contains($text, $home)) $text = str_replace($home, '~', $text);

        // file://… — это тоже абсолютный путь, целиком скрываем.
        $text = (string)preg_replace('#\bfile:(?://)?[^\s"\'<>]+#i', 'file:…', $text);
        // Windows: C:\Users\alice\secret.txt → C:\…\secret.txt ; UNC-пути → \\…
        $text = (string)preg_replace_callback('#\b([A-Za-z]):\\\\(?:[^\s"\'<>|\\\\]+\\\\)*([^\s"\'<>|\\\\]+)#', static fn(array $m): string => $m[1] . ':\\…\\' . $m[2], $text);
        $text = (string)preg_replace('#\\\\\\\\[^\s"\'<>|]+#', '\\\\…', $text);
        // Оставшиеся POSIX-пути: /etc/passwd, /var/www/secret.conf → …/passwd, …/secret.conf.
        $text = (string)preg_replace_callback(
            '#(?<![A-Za-z0-9+.:/~\\\\<>])/(?:[A-Za-z0-9._-]+/)+([A-Za-z0-9._-]+)#',
            static fn(array $m): string => '…/' . $m[1],
            $text
        );
        return $text;
    }

    /** Маскирование одной строки: ключи, токены, данные в URL, приватные ключи, абсолютные пути. */
    public static function text(string $text, ?string $root = null): string
    {
        if ($text === '') return $text;
        $out = $text;
        // Блок приватного ключа целиком.
        $out = (string)preg_replace('/-----BEGIN [A-Z0-9 ]*PRIVATE KEY-----.*?-----END [A-Z0-9 ]*PRIVATE KEY-----/s', self::MASK, $out);
        // password=…, token: …, api_key=…, authorization: … (значение до пробела/разделителя).
        $out = (string)preg_replace(
            '/((?:password|passwd|pwd|secret|token|api[_-]?key|access[_-]?key|private[_-]?key|credentials?|authorization|signature|salt)\s*[:=]\s*)(?!\*{3})([^\s&;,]+)/i',
            '$1' . self::MASK,
            $out
        );
        // Логин и пароль внутри URL.
        $out = (string)preg_replace('#([a-z][a-z0-9+.-]*://)[^/\s:@]+:[^/\s@]+@#i', '$1' . self::MASK . '@', $out);
        // «Bearer <токен>» и похожие схемы.
        $out = (string)preg_replace('/\b(Bearer|Basic|Token)\s+[A-Za-z0-9._~+\/=-]{6,}/i', '$1 ' . self::MASK, $out);
        // Известные форматы ключей и токенов.
        $out = (string)preg_replace('/\b(?:sk|pk|rk)[-_][A-Za-z0-9_-]{8,}\b/', self::MASK, $out);
        $out = (string)preg_replace('/\bgh[pousr]_[A-Za-z0-9]{20,}\b/', self::MASK, $out);
        $out = (string)preg_replace('/\bgithub_pat_[A-Za-z0-9_]{20,}\b/', self::MASK, $out);
        $out = (string)preg_replace('/\bxox[baprs]-[A-Za-z0-9-]{10,}\b/', self::MASK, $out);
        $out = (string)preg_replace('/\bAKIA[0-9A-Z]{16}\b/', self::MASK, $out);
        $out = (string)preg_replace('/\bAIza[0-9A-Za-z_-]{35}\b/', self::MASK, $out);
        // JWT: три части через точку.
        $out = (string)preg_replace('/\beyJ[A-Za-z0-9_-]{8,}\.[A-Za-z0-9_-]{8,}\.[A-Za-z0-9_-]{8,}\b/', self::MASK, $out);
        return self::paths($out, $root);
    }

    /** Рекурсивно: массивы обходятся, секретные поля скрываются, строки маскируются, числа и bool не трогаются. */
    public static function mask(mixed $value, ?string $root = null): mixed
    {
        if (is_array($value)) {
            $out = [];
            foreach ($value as $key => $item) {
                if (is_string($key) && self::isSecretKey($key) && !is_array($item) && $item !== null && $item !== '') {
                    $out[$key] = self::MASK;
                } else {
                    $out[$key] = self::mask($item, $root);
                }
            }
            return $out;
        }
        if (is_string($value)) return self::text($value, $root);
        return $value;
    }
}
