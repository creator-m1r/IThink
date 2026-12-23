<?php
declare(strict_types=1);

require_once __DIR__ . '/../competences/engineering/RitaEngineer.php';
require_once __DIR__ . '/../learning/RitaMind.php';
require_once __DIR__ . '/RitaEngine.php';
require_once __DIR__ . '/RitaTasks.php';

/**
 * Инвентаризация обработчиков Риты (read-only): публичные методы доверенных классов через reflection.
 * Найденное — только кандидаты: ни один метод не публикуется и не исполняется из базы или запроса.
 * Список доверенных классов задан здесь явно; принимать имя класса из запроса нельзя.
 */
final class RitaHandlers
{
    /** Доверенные классы серверной Риты. Порядок — как в отчёте 41. */
    public const CLASSES = ['RitaEngineer', 'RitaExpression', 'RitaMind', 'RitaEngine', 'RitaTasks'];

    /** Снимок инвентаризации: классы → публичные методы с сигнатурами, статикой и видимостью. */
    public static function inventory(): array
    {
        $root = dirname(__DIR__, 3);
        $classes = [];
        $candidates = 0;
        foreach (self::CLASSES as $name) {
            if (!class_exists($name)) continue;
            $ref = new ReflectionClass($name);
            $methods = [];
            foreach ($ref->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
                if ($method->getName() === '__construct' && $ref->getConstructor()?->isPrivate()) continue; // защита от будущих правок
                $methods[] = self::describe($method, $root);
            }
            usort($methods, static fn(array $a, array $b): int => strcmp($a['name'], $b['name']));
            $candidates += count($methods);
            $classes[] = [
                'class' => $name,
                'file' => self::relative($ref->getFileName(), $root),
                'methods' => $methods,
                'methodCount' => count($methods),
            ];
        }
        return [
            'format' => 'rita-handlers/1',
            'source' => 'reflection',
            'readOnly' => true,
            'published' => false,
            'registeredCount' => 0,
            'candidateCount' => $candidates,
            'classes' => $classes,
        ];
    }

    private static function describe(ReflectionMethod $method, string $root): array
    {
        $params = [];
        foreach ($method->getParameters() as $param) {
            $params[] = [
                'name' => $param->getName(),
                'type' => $param->getType() !== null ? (string)$param->getType() : null,
                'optional' => $param->isOptional(),
                'byRef' => $param->isPassedByReference(),
                'variadic' => $param->isVariadic(),
                'default' => $param->isDefaultValueAvailable() ? self::defaultValue($param) : null,
            ];
        }
        $returnType = $method->getReturnType() !== null ? (string)$method->getReturnType() : null;
        return [
            'name' => $method->getName(),
            'signature' => self::signature($method, $params, $returnType),
            'visibility' => 'public',
            'static' => $method->isStatic(),
            'abstract' => $method->isAbstract(),
            'final' => $method->isFinal(),
            'parameters' => $params,
            'returnType' => $returnType,
            'declaringClass' => $method->getDeclaringClass()->getName(),
            'declaredIn' => self::relative($method->getFileName(), $root),
            'status' => 'candidate',
            'registered' => false,
        ];
    }

    private static function signature(ReflectionMethod $method, array $params, ?string $returnType): string
    {
        $parts = [];
        foreach ($params as $p) {
            $part = '';
            if ($p['byRef']) $part .= '&';
            if ($p['variadic']) $part .= '...';
            if ($p['type'] !== null) $part .= $p['type'] . ' ';
            $part .= '$' . $p['name'];
            if ($p['default'] !== null) $part .= ' = ' . $p['default'];
            $parts[] = $part;
        }
        return $method->getName() . '(' . implode(', ', $parts) . ')' . ($returnType !== null ? ': ' . $returnType : '');
    }

    /** Значение по умолчанию — коротко и без адресов памяти. */
    private static function defaultValue(ReflectionParameter $param): string
    {
        if ($param->isDefaultValueConstant()) {
            $name = $param->getDefaultValueConstantName();
            if ($name !== null) return $name;
        }
        $value = $param->getDefaultValue();
        if (is_array($value)) return 'array(' . count($value) . ')';
        if (is_object($value)) return 'object(' . get_class($value) . ')';
        $text = var_export($value, true);
        return strlen($text) > 120 ? mb_substr($text, 0, 117) . '...' : $text;
    }

    /** Путь к файлу относительно корня репозитория; абсолютный путь наружу не отдаём. */
    private static function relative(string|false $file, string $root): ?string
    {
        if ($file === false) return null;
        $prefix = rtrim($root, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        return str_starts_with($file, $prefix) ? substr($file, strlen($prefix)) : basename($file);
    }
}
