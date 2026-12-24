<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use InvalidArgumentException;

/**
 * AL-659 deterministic router for exact-version recovery source readers.
 *
 * Routes are explicit identifier prefixes mapped to reader instances. The
 * longest matching prefix wins; an absent route is a hard, typed refusal.
 * There is no default reader and no fallback to another storage domain.
 */
final class RecoverySourceObjectReaderRouter implements RecoverySourceObjectReader
{
    /** @var array<string,RecoverySourceObjectReader> */
    private array $routes;

    /** @param array<string,RecoverySourceObjectReader> $routes Prefix => reader */
    public function __construct(array $routes)
    {
        if ($routes === []) {
            throw new InvalidArgumentException('RECOVERY_SOURCE_ROUTER_REQUIRES_EXPLICIT_ROUTES');
        }
        foreach ($routes as $prefix => $reader) {
            if (!is_string($prefix) || $prefix === '' || trim($prefix) !== $prefix) {
                throw new InvalidArgumentException('RECOVERY_SOURCE_ROUTER_PREFIX_INVALID');
            }
            if (!$reader instanceof RecoverySourceObjectReader) {
                throw new InvalidArgumentException('RECOVERY_SOURCE_ROUTER_READER_INVALID:' . $prefix);
            }
        }
        uksort($routes, static function (string $left, string $right): int {
            $lengthOrder = strlen($right) <=> strlen($left);
            return $lengthOrder !== 0 ? $lengthOrder : strcmp($left, $right);
        });
        $this->routes = $routes;
    }

    public function readExact(array $node): array
    {
        $id = $node['id'] ?? null;
        if (!is_string($id) || $id === '' || trim($id) !== $id) {
            return ['status' => 'SOURCE_OBJECT_IDENTIFIER_INVALID'];
        }

        foreach ($this->routes as $prefix => $reader) {
            if (str_starts_with($id, $prefix)) {
                // Delegate the complete descriptor unchanged. The selected
                // reader remains responsible for exact version and byte checks.
                return $reader->readExact($node);
            }
        }

        return [
            'status' => 'SOURCE_DOMAIN_ADAPTER_NOT_CONFIGURED',
            'object_id' => $id,
            'route_resolution' => 'NO_PREFIX_MATCH',
        ];
    }

    /** @return list<string> Most-specific prefix first. */
    public function configuredPrefixes(): array
    {
        return array_keys($this->routes);
    }
}
