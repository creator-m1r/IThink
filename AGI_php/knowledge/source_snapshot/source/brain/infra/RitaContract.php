<?php
declare(strict_types=1);

/**
 * Контракты модулей (Rita/docs/40-MODULES.md): модули соединяются через прослойки с закреплённым видом данных. Контракт —
 * файл Rita/contracts/<имя>.json: кто его даёт (provider: класс::метод), кто потребляет, версия и форма данных. Модуль
 * можно менять как угодно внутри, пока его выход проходит свой контракт; изменить контракт — новая версия и правка
 * потребителей в том же коммите.
 *
 * Форма данных — дерево полей:
 *   { "type": "object", "fields": { "имя": <форма> }, "optional": ["имя"…] }
 *   { "type": "list", "items": <форма> }
 *   { "type": "string" | "int" | "number" | "bool" | "any" | "yesno" | "fraction" }, "nullable": true — может быть null;
 *   { "type": "enum", "values": [...] }
 *
 * Проверка (check) — список нарушений с путём поля. Режим RITA_CONTRACTS=strict — нарушение на стыке модулей
 * (guard) бросает исключение (тесты, разработка); иначе стык работает без проверки и ничего не стоит.
 */
final class RitaContract
{
    /** @var array<string, array> имя → контракт */
    private static array $cache = [];

    public static function dir(): string { return dirname(__DIR__, 2) . '/contracts'; }

    public static function load(string $name): array
    {
        if (isset(self::$cache[$name])) return self::$cache[$name];
        $f = self::dir() . '/' . $name . '.json';
        if (!is_file($f)) throw new InvalidArgumentException("Нет контракта {$name}");
        $c = json_decode((string)file_get_contents($f), true);
        if (!is_array($c) || !isset($c['shape'])) throw new InvalidArgumentException("Контракт {$name} без формы данных");
        return self::$cache[$name] = $c;
    }

    /** @return list<string> все контракты */
    public static function all(): array
    {
        return array_values(array_map(fn($f) => basename($f, '.json'), glob(self::dir() . '/*.json') ?: []));
    }

    /** Нарушения формы. → list<string> «путь: что не так» */
    public static function check(string $name, mixed $value): array
    {
        $out = [];
        self::walk(self::load($name)['shape'], $value, $name, $out);
        return $out;
    }

    public static function strict(): bool { return getenv('RITA_CONTRACTS') === 'strict'; }

    /** Стык модулей: в строгом режиме выход проверяется по контракту. → тот же выход */
    public static function guard(string $name, mixed $value): mixed
    {
        if (!self::strict()) return $value;
        $bad = self::check($name, $value);
        if ($bad !== []) throw new UnexpectedValueException("Контракт {$name} нарушен: " . implode('; ', array_slice($bad, 0, 5)));
        return $value;
    }

    private static function walk(array $shape, mixed $v, string $path, array &$out): void
    {
        if ($v === null) { if (empty($shape['nullable']) && ($shape['type'] ?? 'any') !== 'any') $out[] = "{$path}: null, а нужно {$shape['type']}"; return; }
        $type = (string)($shape['type'] ?? 'any');
        $ok = match ($type) {
            'any' => true,
            'string' => is_string($v),
            'int' => is_int($v),
            'number' => is_int($v) || is_float($v),
            'bool' => is_bool($v),
            'yesno' => $v === 'yes' || $v === 'no',
            'fraction' => is_array($v) && count($v) === 2 && is_int($v[0] ?? null) && is_int($v[1] ?? null),
            'enum' => in_array($v, (array)($shape['values'] ?? []), true),
            'list' => is_array($v) && array_is_list($v),
            'object' => is_array($v) && ($v === [] || !array_is_list($v) || ($shape['fields'] ?? []) === []),
            default => false,
        };
        if (!$ok) { $out[] = "{$path}: " . get_debug_type($v) . ", а нужно {$type}"; return; }
        if ($type === 'list' && isset($shape['items'])) foreach ($v as $i => $x) { self::walk($shape['items'], $x, "{$path}[{$i}]", $out); if (count($out) > 20) return; }
        if ($type === 'object') {
            $opt = array_flip((array)($shape['optional'] ?? []));
            foreach ((array)($shape['fields'] ?? []) as $k => $sub) {
                if (!array_key_exists($k, $v)) { if (!isset($opt[$k])) $out[] = "{$path}.{$k}: нет поля"; continue; }
                self::walk($sub, $v[$k], "{$path}.{$k}", $out);
            }
        }
    }
}
