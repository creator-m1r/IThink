<?php
declare(strict_types=1);
/**
 * Интерпретатор переносимой SQL-поставки.
 * Он исполняет только правила с явной предпосылкой/свидетельством.
 * Отсутствие exact replay или применимого правила — трассируемый miss.
 */
require_once __DIR__ . '/morph-luna-product.php';

const MLI_SCHEMA = 'morph-luna/interpreter/2';

function mliOpen(string $path): PDO
{
    $db = gvReadDb($path);
    $schema = $db->query("SELECT value FROM mlp_meta WHERE name='schema'")->fetchColumn();
    if ($schema !== MLP_SCHEMA) throw new RuntimeException('incompatible_product_schema');
    return $db;
}
function mliReplay(PDO $db, array $inputIds, array $identity): array
{
    $inputIds = gvIds($inputIds);
    $identity = gvIdentity($identity);
    $st = $db->prepare("SELECT * FROM mlp_evidence WHERE kind='exact_replay' AND identity_json=? AND input_ids_json=? ORDER BY id");
    $st->execute([gvJson($identity), gvJson($inputIds)]);
    $hit = null;
    foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $savedIdentity = json_decode((string)$row['identity_json'], true);
        $savedInput = json_decode((string)$row['input_ids_json'], true);
        if ($savedIdentity !== $identity || $savedInput !== array_values($inputIds)) continue;
        $detail = gvEvidence(json_decode($row['detail_json'], true, 512, JSON_THROW_ON_ERROR));
        $outputIds = gvIds(json_decode($row['output_ids_json'], true, 512, JSON_THROW_ON_ERROR));
        if ($hit !== null && $hit['output_ids'] !== $outputIds) throw new RuntimeException('conflicting_replay');
        $hit = [
            'schema' => MLI_SCHEMA, 'route' => 'exact_replay', 'hit' => true,
            'output_ids' => $outputIds,
            'evidence' => $detail,
            'trace' => [['stage' => 'replay', 'evidence_id' => $row['id'], 'status' => 'verified']],
            'miss' => null, 'model_call_required' => false,
        ];
    }
    if ($hit !== null) return $hit;
    return [
        'schema' => MLI_SCHEMA, 'route' => 'needs_inference', 'hit' => false,
        'output_ids' => null, 'trace' => [['stage' => 'replay', 'status' => 'miss']],
        'miss' => ['code' => 'exact_replay_miss', 'reason' => 'input or full identity differs'],
        'model_call_required' => true,
    ];
}
function mliApply(PDO $db, array $facts): array
{
    $trace = [];
    $matches = [];
    foreach ($db->query('SELECT * FROM mlp_rule ORDER BY id')->fetchAll(PDO::FETCH_ASSOC) as $rule) {
        if ((string)$rule['status'] !== 'confirmed' || ($rule['evidence_id'] ?? null) === null) {
            $trace[] = [
                'stage' => 'rule', 'id' => (int)$rule['id'],
                'status' => 'candidate_rejected', 'scope' => $rule['scope'],
                'reason' => 'rule lacks confirmed status and evidence',
            ];
            continue;
        }
        $ev = $db->prepare('SELECT detail_json FROM mlp_evidence WHERE id=?');
        $ev->execute([$rule['evidence_id']]);
        $detail = $ev->fetchColumn();
        try { gvEvidence(json_decode((string)$detail, true, 512, JSON_THROW_ON_ERROR)); }
        catch (Throwable) { $trace[] = ['stage' => 'rule', 'id' => $rule['id'], 'status' => 'invalid_evidence']; continue; }
        $pre = json_decode((string)$rule['prerequisite_json'], true);
        $ok = is_array($pre) && $pre !== [] && !array_is_list($pre);
        foreach ((array)$pre as $key => $expected) {
            if (!array_key_exists($key, $facts) || gvCanonical($facts[$key]) !== gvCanonical($expected)) $ok = false;
        }
        $trace[] = ['stage' => 'rule', 'id' => (int)$rule['id'], 'status' => $ok ? 'matched' : 'miss', 'scope' => $rule['scope']];
        if ($ok) $matches[] = json_decode((string)$rule['result_json'], true);
    }
    if ($matches === []) return ['schema' => MLI_SCHEMA, 'route' => 'needs_inference', 'results' => [], 'trace' => $trace, 'miss' => ['code' => 'rule_miss'], 'model_call_required' => true];
    return ['schema' => MLI_SCHEMA, 'route' => 'rule_result', 'results' => $matches, 'trace' => $trace, 'miss' => null, 'model_call_required' => true];
}
function mliMain(array $argv): void
{
    $o = [];
    foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([\w-]+)=(.*)$/s', $a, $m)) $o[$m[1]] = $m[2];
    if (empty($o['db']) || empty($o['input-ids']) || empty($o['identity'])) throw new RuntimeException('нужно --db --input-ids=JSON --identity=JSON');
    $result = mliReplay(mliOpen((string)$o['db']), json_decode((string)$o['input-ids'], true, 512, JSON_THROW_ON_ERROR), json_decode((string)$o['identity'], true, 512, JSON_THROW_ON_ERROR));
    echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), "\n";
}
if (PHP_SAPI === 'cli' && realpath($argv[0] ?? '') === __FILE__) {
    try { mliMain($argv); } catch (Throwable $e) { fwrite(STDERR, $e->getMessage() . "\n"); exit(1); }
}
