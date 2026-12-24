<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/autoload.php';

use IThink\AgiPhp\Memory\RecoverySourceObjectReader;
use IThink\AgiPhp\Memory\RecoverySourceObjectReaderRouter;

final class AL659FixtureReader implements RecoverySourceObjectReader
{
    public array $received = [];
    public function __construct(private readonly string $label) {}
    public function readExact(array $node): array
    {
        $this->received[] = $node;
        return ['status' => 'AVAILABLE', 'object_id' => $node['id'],
            'provenance_revision_no' => $node['created_revision_no'] ?? 1,
            'payload_bytes' => $this->label, 'read_receipt' => 'fixture:' . $this->label];
    }
}
function al659Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-659: ' . $message);
}
$memory = new AL659FixtureReader('memory');
$special = new AL659FixtureReader('memory-special');
$knowledge = new AL659FixtureReader('knowledge');
$router = new RecoverySourceObjectReaderRouter([
    'memory-record:' => $memory,
    'memory-record:special:' => $special,
    'knowledge-object:' => $knowledge,
]);
$node = ['id' => 'memory-record:item@4', 'created_revision_no' => 17, 'opaque' => ['kept' => true]];
$read = $router->readExact($node);
al659Check($read['status'] === 'AVAILABLE' && $read['payload_bytes'] === 'memory', 'ordinary memory prefix routes to its explicit reader');
al659Check($memory->received[0] === $node, 'complete descriptor is delegated unchanged');
$specialRead = $router->readExact(['id' => 'memory-record:special:item@2', 'created_revision_no' => 9]);
al659Check($specialRead['payload_bytes'] === 'memory-special', 'longest matching prefix takes precedence');
al659Check(count($special->received) === 1 && count($memory->received) === 1, 'overlapping route does not invoke broader reader');
$knowledgeRead = $router->readExact(['id' => 'knowledge-object:entity@3', 'created_revision_no' => 5]);
al659Check($knowledgeRead['payload_bytes'] === 'knowledge', 'independent domain prefix routes independently');
$unsupported = $router->readExact(['id' => 'procedure:compiler@1']);
al659Check($unsupported['status'] === 'SOURCE_DOMAIN_ADAPTER_NOT_CONFIGURED', 'unconfigured domain is explicitly refused');
al659Check(($unsupported['route_resolution'] ?? null) === 'NO_PREFIX_MATCH', 'unsupported route refusal is explainable');
$invalid = $router->readExact(['id' => '  ']);
al659Check($invalid['status'] === 'SOURCE_OBJECT_IDENTIFIER_INVALID', 'blank or padded object identifier is rejected');
al659Check($router->configuredPrefixes() === ['memory-record:special:', 'memory-record:', 'knowledge-object:'], 'configured routes expose deterministic specificity order');
$thrown = false;
try {
    new RecoverySourceObjectReaderRouter([]);
} catch (InvalidArgumentException) {
    $thrown = true;
}
al659Check($thrown, 'empty route map cannot create a permissive default router');
$thrown = false;
try {
    new RecoverySourceObjectReaderRouter(['bad:' => new stdClass()]);
} catch (InvalidArgumentException) {
    $thrown = true;
}
al659Check($thrown, 'non-reader route target is rejected');

echo "AL-659 recovery source reader router: PASS (11 assertions)\n";
