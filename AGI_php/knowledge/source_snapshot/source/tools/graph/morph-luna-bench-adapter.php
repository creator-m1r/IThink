<?php
declare(strict_types=1);
/**
 * Стабильный адаптер для bench без правки его файлов.
 *
 * Контракт:
 *   build({model,rules,morph,answers,out}) -> паспорт product/2
 *   open({db}) -> handle/version/capabilities
 *   query(handle,{input_ids,identity}|{facts}) -> replay/rule_result/miss
 */
require_once __DIR__ . '/morph-luna-product.php';
require_once __DIR__ . '/morph-luna-interpreter.php';

const MLB_SCHEMA = 'morph-luna/bench-adapter/1';

function mlbBuild(array $source): array
{
    foreach (['model', 'out'] as $key) {
        if (empty($source[$key])) return ['schema' => MLB_SCHEMA, 'ok' => false, 'error' => ['code' => 'missing_' . $key]];
    }
    $result = mlpImport((string)$source['model'], $source['morph'] ?? null, $source['rules'] ?? null, $source['answers'] ?? null, (string)$source['out']);
    return ['schema' => MLB_SCHEMA, 'ok' => true, 'product_schema' => $result['schema'], 'db' => $result['db'], 'counts' => $result];
}

function mlbOpen(string $path): array
{
    try {
        $db = mliOpen($path);
        return [
            'schema' => MLB_SCHEMA, 'ok' => true, 'product_schema' => MLP_SCHEMA,
            'db' => $db, 'capabilities' => [
                'exact_replay' => true, 'rule_result' => true,
                'new_model_generation' => false, 'model_call_required_on_miss' => true,
            ],
        ];
    } catch (Throwable $e) {
        return [
            'schema' => MLB_SCHEMA, 'ok' => false,
            'error' => ['code' => 'incompatible_product_schema', 'message' => $e->getMessage()],
            'migration' => ['automatic' => false, 'reason' => 'refuse data-loss migration; rebuild product/2'],
        ];
    }
}

function mlbQuery(array $handle, array $request): array
{
    if (($handle['ok'] ?? false) !== true) return ['schema' => MLB_SCHEMA, 'route' => 'blocker', 'error' => $handle['error'] ?? ['code' => 'not_open']];
    $db = $handle['db'];
    if (isset($request['input_ids'], $request['identity']) && is_array($request['input_ids']) && is_array($request['identity'])) {
        return mliReplay($db, $request['input_ids'], $request['identity']);
    }
    if (isset($request['facts']) && is_array($request['facts'])) return mliApply($db, $request['facts']);
    return ['schema' => MLB_SCHEMA, 'route' => 'blocker', 'error' => ['code' => 'invalid_query', 'message' => 'full input_ids+identity or facts required'], 'model_call_required' => true];
}
