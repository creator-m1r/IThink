<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\FrontalLobe;

use InvalidArgumentException;

/**
 * Bounded global workspace of one session: coalition scoring, staleness
 * decay, deterministic focus selection, attention auction and broadcast
 * history. All items and broadcasts live in an explicit JSON-compatible
 * state; no database, port object or world lookup is used.
 */
final class GlobalWorkspaceAttention
{
    public const FORMAT = 'ithink-global-workspace/1';
    public const KINDS = ['goal_active', 'impasse_alert', 'contradiction', 'insight', 'assumption_risk', 'self_gap'];

    private const DEFAULT_CONFIG = [
        'human' => 3.0, 'urg' => 2.5, 'voi' => 1.5, 'nov' => 1.2, 'decay' => 0.8,
        'stale_settle' => 8.0, 'scene_size' => 7.0, 'keep_items' => 200.0, 'human_dominance' => 1.0,
        'stall_ticks' => 3.0, 'refractory' => 0.5, 'max_cost' => 8.0, 'keep_broadcasts' => 100.0,
        'subscribers' => 'analysis|planning|learning', 'no_operator' => 'idle',
    ];

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function analyze(array $input): array
    {
        $operation = $input['operation'] ?? 'snapshot';
        $allowed = [
            'score', 'submit', 'refresh', 'focus', 'items', 'salience', 'best_of',
            'main', 'resolve', 'defer', 'snapshot', 'subscribers', 'auction',
            'broadcast', 'last_broadcast',
        ];
        if (!is_string($operation) || !in_array($operation, $allowed, true)) {
            throw new InvalidArgumentException('operation must be one of: ' . implode(', ', $allowed) . '.');
        }
        $state = $this->loadState($input['state'] ?? null);
        if (isset($input['config'])) {
            $state['config'] = $this->mergeConfig($state['config'], $input['config']);
        }
        $session = $this->resolveSession($state, $input);

        $result = match ($operation) {
            'score' => ['score' => $this->score(
                $state['config'],
                $this->requiredString($input, 'kind'),
                $this->number($input['human_prio'] ?? 0.0, 'human_prio'),
                $this->payload($input['payload'] ?? []),
                $this->int($input['stale_cycles'] ?? 0, 'stale_cycles')
            )],
            'submit' => $this->submit($state, $session, $input),
            'refresh' => ['moved' => $this->refresh($state, $session, $this->int($input['cycle'] ?? 0, 'cycle'))],
            'focus' => ['focus' => $this->focus($state, $session, $this->int($input['limit'] ?? 0, 'limit'))],
            'items' => ['items' => $this->items($state, $session, $this->requiredString($input, 'kind'), $this->int($input['limit'] ?? 5, 'limit'))],
            'salience' => ['salience' => $this->salience($state, $session, $this->requiredString($input, 'item_id'))],
            'best_of' => ['best' => $this->bestOf($state, $session, $this->stringList($input['item_ids'] ?? null, 'item_ids'))],
            'main' => ['main' => $this->main($state, $session)],
            'resolve' => ['changed' => $this->resolve($state, $session, $this->requiredString($input, 'item_id'), true)],
            'defer' => ['changed' => $this->resolve($state, $session, $this->requiredString($input, 'item_id'), false)],
            'snapshot' => $this->snapshot($state, $session),
            'subscribers' => ['subscribers' => $this->subscribers($state['config'])],
            'auction' => $this->auction(
                $state,
                $session,
                $this->int($input['cycle'] ?? 0, 'cycle'),
                $input['bids'] ?? [],
                $this->int($input['at'] ?? time(), 'at')
            ),
            'broadcast' => ['broadcast' => $this->broadcast(
                $state,
                $session,
                $this->int($input['cycle'] ?? 0, 'cycle'),
                $input['bids'] ?? [],
                $this->int($input['at'] ?? time(), 'at')
            )],
            'last_broadcast' => ['broadcasts' => $this->lastBroadcast($state, $session, $this->int($input['limit'] ?? 10, 'limit'))],
        };

        return [
            'format' => self::FORMAT,
            'operation' => $operation,
            'result' => $result,
            'state' => $state,
            'persisted' => false,
            'truth_verified' => false,
            'input_mutated' => false,
        ];
    }

    public function score(array $config, string $kind, float $humanPrio, array $payload, int $staleCycles): float
    {
        if (!in_array($kind, self::KINDS, true)) {
            return 0.0;
        }
        $settle = max(1.0, (float) $config['stale_settle']);
        $hp = max(0.0, min(1.0, $humanPrio));
        $s = $config['human'] * $hp
            + ($hp >= 1.0 ? $config['human'] * max(0.0, (float) $config['human_dominance']) : 0.0)
            + $config['urg'] * (!empty($payload['blocks_goal']) ? 1.0 : 0.0)
            + $config['voi'] * max(0.0, min(1.0, (float) ($payload['voi'] ?? 0.0)))
            + $config['nov'] * max(0.0, min(1.0, (float) ($payload['novelty'] ?? 0.0)))
            - $config['decay'] * min(1.0, $staleCycles / $settle);
        if ($staleCycles >= (int) $config['stall_ticks']) {
            $s *= max(0.0, min(1.0, (float) $config['refractory']));
        }
        return round(max(0.0, $s), 4);
    }

    private function submit(array &$state, string $session, array $input): array
    {
        $kind = $this->requiredString($input, 'kind');
        if (!in_array($kind, self::KINDS, true)) {
            throw new InvalidArgumentException('unknown coalition kind: ' . $kind);
        }
        $itemId = mb_substr($this->requiredString($input, 'item_id'), 0, 80);
        if ($itemId === '') {
            throw new InvalidArgumentException('empty coalition id.');
        }
        $payload = $this->payload($input['payload'] ?? []);
        $proof = [];
        $rawProof = $input['proof'] ?? [];
        if (!is_array($rawProof) || !array_is_list($rawProof)) {
            throw new InvalidArgumentException('proof must be a list.');
        }
        foreach ($rawProof as $index => $entry) {
            if (!is_scalar($entry) && $entry !== null) {
                throw new InvalidArgumentException('proof[' . $index . '] must be scalar.');
            }
            $proof[] = (string) $entry;
        }
        $humanPrio = $this->number($input['human_prio'] ?? 0.0, 'human_prio');
        $cycle = $this->int($input['cycle'] ?? 0, 'cycle');
        $existing = $state['items'][$itemId] ?? null;
        $created = $existing === null ? $cycle : (int) $existing['created_cycle'];
        $stale = $existing === null ? 0 : (int) $existing['stale_cycles'];
        $salience = $this->score($state['config'], $kind, $humanPrio, $payload, $stale);
        $state['items'][$itemId] = [
            'kind' => $kind,
            'salience' => $salience,
            'human_prio' => max(0.0, min(1.0, $humanPrio)),
            'stale_cycles' => $stale,
            'state' => 'open',
            'payload' => $payload,
            'proof' => $proof,
            'created_cycle' => $created,
            'updated_cycle' => $cycle,
        ];
        $this->pruneItems($state);
        return [
            'item_id' => $itemId,
            'kind' => $kind,
            'salience' => $salience,
            'state' => 'open',
        ];
    }

    private function refresh(array &$state, string $session, int $cycle): int
    {
        $moved = 0;
        $ids = array_map('strval', array_keys($state['items']));
        sort($ids, SORT_STRING);
        foreach ($ids as $id) {
            $item = $state['items'][$id] ?? null;
            if ($item === null || !in_array($item['state'], ['open', 'active'], true)) {
                continue;
            }
            $stale = (int) $item['updated_cycle'] < $cycle ? (int) $item['stale_cycles'] + 1 : (int) $item['stale_cycles'];
            $salience = $this->score(
                $state['config'],
                $item['kind'],
                (float) $item['human_prio'],
                $item['payload'],
                $stale
            );
            $state['items'][$id]['stale_cycles'] = $stale;
            $state['items'][$id]['salience'] = $salience;
            $moved++;
        }
        return $moved;
    }

    private function focus(array $state, string $session, int $limit = 0): array
    {
        $config = $state['config'];
        $n = $limit > 0 ? $limit : max(1, (int) $config['scene_size']);
        $n = max(1, min(50, $n));
        $rows = [];
        foreach ($state['items'] as $id => $item) {
            if (in_array($item['state'], ['open', 'active'], true)) {
                $rows[] = ['item_id' => (string) $id] + $item;
            }
        }
        usort($rows, static fn (array $a, array $b): int => $b['salience'] <=> $a['salience']
            ?: $a['stale_cycles'] <=> $b['stale_cycles']
            ?: strcmp($a['kind'], $b['kind'])
            ?: strcmp($a['item_id'], $b['item_id']));
        $rows = array_slice($rows, 0, $n);
        return array_map(fn (array $row): array => $this->rowShape($row), $rows);
    }

    private function items(array $state, string $session, string $kind, int $limit = 5): array
    {
        if (!in_array($kind, self::KINDS, true)) {
            return [];
        }
        $rows = [];
        foreach ($state['items'] as $id => $item) {
            if ($item['kind'] === $kind && in_array($item['state'], ['open', 'active'], true)) {
                $rows[] = ['item_id' => (string) $id] + $item;
            }
        }
        usort($rows, static fn (array $a, array $b): int => $b['salience'] <=> $a['salience']
            ?: strcmp($a['item_id'], $b['item_id']));
        $rows = array_slice($rows, 0, max(1, min(50, $limit)));
        return array_map(fn (array $row): array => $this->rowShape($row), $rows);
    }

    private function rowShape(array $row): array
    {
        return [
            'item_id' => $row['item_id'],
            'kind' => $row['kind'],
            'salience' => (float) $row['salience'],
            'stale_cycles' => (int) $row['stale_cycles'],
            'human_prio' => (float) $row['human_prio'],
            'state' => $row['state'],
            'payload' => $row['payload'],
            'proof' => $row['proof'],
        ];
    }

    private function salience(array $state, string $session, string $itemId): float
    {
        $key = mb_substr($itemId, 0, 80);
        $item = $state['items'][$key] ?? null;
        if ($item === null || !in_array($item['state'], ['open', 'active'], true)) {
            return 0.0;
        }
        return (float) $item['salience'];
    }

    /** @param list<string> $itemIds */
    private function bestOf(array $state, string $session, array $itemIds): ?string
    {
        $best = null;
        $top = 0.0;
        foreach ($itemIds as $id) {
            $s = $this->salience($state, $session, $id);
            if ($best === null || $s > $top) {
                $best = $id;
                $top = $s;
            }
        }
        return $top > 0.0 ? $best : null;
    }

    private function main(array $state, string $session): ?array
    {
        return $this->focus($state, $session, 1)[0] ?? null;
    }

    private function resolve(array &$state, string $session, string $itemId, bool $resolved): bool
    {
        if (!array_key_exists($itemId, $state['items'])) {
            return false;
        }
        if ($resolved) {
            $state['items'][$itemId]['state'] = 'resolved';
            $state['items'][$itemId]['salience'] = 0.0;
        } else {
            $state['items'][$itemId]['state'] = 'deferred';
        }
        return true;
    }

    private function pruneItems(array &$state): void
    {
        $keep = max(20, (int) $state['config']['keep_items']);
        $count = count($state['items']);
        if ($count <= $keep) {
            return;
        }
        $extra = $count - $keep;
        $candidates = [];
        foreach ($state['items'] as $id => $item) {
            if (!in_array($item['state'], ['open', 'active'], true)) {
                $candidates[] = ['id' => (string) $id, 'updated' => (int) $item['updated_cycle']];
            }
        }
        usort($candidates, static fn (array $a, array $b): int => $a['updated'] <=> $b['updated']
            ?: strcmp($a['id'], $b['id']));
        foreach (array_slice($candidates, 0, $extra) as $candidate) {
            unset($state['items'][$candidate['id']]);
        }
    }

    private function snapshot(array $state, string $session): array
    {
        $open = 0;
        $resolved = 0;
        foreach ($state['items'] as $item) {
            if ($item['state'] === 'open') {
                $open++;
            } elseif ($item['state'] === 'resolved') {
                $resolved++;
            }
        }
        return [
            'session' => $session,
            'scene_size' => (int) $state['config']['scene_size'],
            'focus' => $this->focus($state, $session),
            'open' => $open,
            'resolved' => $resolved,
            'broadcasts' => count($state['broadcasts']),
        ];
    }

    /** @return list<string> */
    private function subscribers(array $config): array
    {
        $raw = (string) ($config['subscribers'] ?? '');
        return array_values(array_filter(
            array_map('trim', preg_split('/[|,]+/', $raw) ?: []),
            static fn (string $s): bool => $s !== ''
        ));
    }

    /** @return list<array{item_id:string,module:string,operator:string,cost:int}> */
    private function normalizeBids(mixed $bids): array
    {
        if (!is_array($bids) || !array_is_list($bids)) {
            throw new InvalidArgumentException('bids must be a list.');
        }
        $out = [];
        foreach ($bids as $bid) {
            if (!is_array($bid) || ($bid['ready'] ?? true) === false) {
                continue;
            }
            $id = mb_substr($this->scalarString($bid['item_id'] ?? '', 'bids.item_id'), 0, 80);
            $operator = mb_substr($this->scalarString($bid['operator'] ?? '', 'bids.operator'), 0, 60);
            if ($id === '' || $operator === '') {
                continue;
            }
            $module = mb_substr($this->scalarString($bid['module'] ?? '', 'bids.module'), 0, 40);
            $cost = max(0, (int) ($bid['cost'] ?? 0));
            $out[] = ['item_id' => $id, 'module' => $module, 'operator' => $operator, 'cost' => $cost];
        }
        return $out;
    }

    private function auction(array &$state, string $session, int $cycle, mixed $bids, int $at): array
    {
        $config = $state['config'];
        $winner = $this->focus($state, $session, 1)[0] ?? null;
        $pool = $this->normalizeBids($bids);
        $heard = [];
        $chosen = null;
        if ($winner !== null) {
            $max = max(0, (int) $config['max_cost']);
            $fit = array_values(array_filter(
                $pool,
                static fn (array $bid): bool => $bid['item_id'] === (string) $winner['item_id'] && $bid['cost'] <= $max
            ));
            usort($fit, static fn (array $a, array $b): int => $a['cost'] <=> $b['cost']
                ?: strcmp($a['module'], $b['module'])
                ?: strcmp($a['operator'], $b['operator']));
            $chosen = $fit[0] ?? null;
        }
        $result = [
            'cycle' => $cycle,
            'winner' => $winner === null ? null : [
                'item_id' => $winner['item_id'],
                'kind' => $winner['kind'],
                'salience' => $winner['salience'],
            ],
            'module' => $chosen['module'] ?? '',
            'operator' => $chosen['operator'] ?? (string) $config['no_operator'],
            'cost' => $chosen['cost'] ?? 0,
            'bids' => $pool,
            'heard' => $heard,
        ];
        if ($winner !== null) {
            $this->rememberBroadcast($state, $session, $result, $winner, $at);
        }
        return $result;
    }

    private function broadcast(array &$state, string $session, int $cycle, mixed $bids, int $at): ?array
    {
        $result = $this->auction($state, $session, $cycle, $bids, $at);
        if ($result['winner'] === null) {
            return null;
        }
        $result['delivered'] = [];
        return $result;
    }

    private function rememberBroadcast(array &$state, string $session, array $result, array $winner, int $at): void
    {
        $state['broadcasts'][] = [
            'session' => $session,
            'cycle' => $result['cycle'],
            'item_id' => (string) $winner['item_id'],
            'kind' => (string) $winner['kind'],
            'salience' => (float) $winner['salience'],
            'module' => (string) $result['module'],
            'operator' => (string) $result['operator'],
            'cost' => (int) $result['cost'],
            'bids' => $result['bids'],
            'heard' => $result['heard'],
            'payload' => $winner['payload'] ?? [],
            'created_at' => $at,
        ];
        $keep = max(10, (int) $state['config']['keep_broadcasts']);
        $threshold = $result['cycle'] - $keep;
        $state['broadcasts'] = array_values(array_filter(
            $state['broadcasts'],
            static fn (array $row): bool => $row['cycle'] > $threshold
        ));
    }

    /** @return list<array<string,mixed>> */
    private function lastBroadcast(array $state, string $session, int $limit = 10): array
    {
        $rows = [];
        foreach ($state['broadcasts'] as $row) {
            if ($row['session'] === $session) {
                $rows[] = $row;
            }
        }
        usort($rows, static fn (array $a, array $b): int => $b['cycle'] <=> $a['cycle']
            ?: strcmp($a['item_id'], $b['item_id']));
        $rows = array_slice($rows, 0, max(1, min(100, $limit)));
        return array_map(static fn (array $row): array => [
            'cycle' => $row['cycle'],
            'item_id' => $row['item_id'],
            'kind' => $row['kind'],
            'salience' => $row['salience'],
            'module' => $row['module'],
            'operator' => $row['operator'],
            'cost' => $row['cost'],
            'bids' => $row['bids'],
            'heard' => $row['heard'],
        ], $rows);
    }

    private function loadState(mixed $value): array
    {
        $default = [
            'session' => null, 'items' => [], 'broadcasts' => [],
            'config' => self::DEFAULT_CONFIG,
        ];
        if ($value === null) {
            return $default;
        }
        if (!is_array($value)) {
            throw new InvalidArgumentException('state must be an array.');
        }
        if (array_key_exists('session', $value) && $value['session'] !== null) {
            if (!is_string($value['session']) || trim($value['session']) === '') {
                throw new InvalidArgumentException('state.session must be a non-empty string or null.');
            }
            $default['session'] = $value['session'];
        }
        if (isset($value['config'])) {
            $default['config'] = $this->mergeConfig($default['config'], $value['config']);
        }
        if (isset($value['items'])) {
            if (!is_array($value['items'])) {
                throw new InvalidArgumentException('state.items must be a map.');
            }
            foreach ($value['items'] as $id => $item) {
                if (!is_string($id) || trim($id) === '' || !is_array($item)) {
                    throw new InvalidArgumentException('state.items must map ids to item arrays.');
                }
                foreach (['kind', 'state'] as $field) {
                    if (!is_string($item[$field] ?? null)) {
                        throw new InvalidArgumentException('state item requires string ' . $field . '.');
                    }
                }
                if (!in_array($item['kind'], self::KINDS, true)
                    || !in_array($item['state'], ['open', 'active', 'resolved', 'deferred'], true)
                    || (!is_int($item['stale_cycles'] ?? null) && !is_float($item['stale_cycles'] ?? null))
                    || (!is_int($item['created_cycle'] ?? null) && !is_float($item['created_cycle'] ?? null))
                    || (!is_int($item['updated_cycle'] ?? null) && !is_float($item['updated_cycle'] ?? null))
                    || (!is_int($item['salience'] ?? null) && !is_float($item['salience'] ?? null))
                    || (!is_int($item['human_prio'] ?? null) && !is_float($item['human_prio'] ?? null))
                    || !is_array($item['payload'] ?? null) || !is_array($item['proof'] ?? null)) {
                    throw new InvalidArgumentException('state item has invalid fields.');
                }
                $default['items'][$id] = $item;
            }
        }
        if (isset($value['broadcasts'])) {
            if (!is_array($value['broadcasts']) || !array_is_list($value['broadcasts'])) {
                throw new InvalidArgumentException('state.broadcasts must be a list.');
            }
            foreach ($value['broadcasts'] as $index => $row) {
                if (!is_array($row) || !is_string($row['session'] ?? null)
                    || !is_int($row['cycle'] ?? null) || !is_string($row['item_id'] ?? null)
                    || !is_string($row['kind'] ?? null) || !is_string($row['module'] ?? null)
                    || !is_string($row['operator'] ?? null) || !is_int($row['cost'] ?? null)
                    || !is_int($row['created_at'] ?? null) || !is_array($row['bids'] ?? null)
                    || !is_array($row['heard'] ?? null)) {
                    throw new InvalidArgumentException('state.broadcasts[' . $index . '] has invalid fields.');
                }
                $default['broadcasts'][] = $row;
            }
        }
        return $default;
    }

    private function resolveSession(array &$state, array $input): string
    {
        $provided = $input['session'] ?? null;
        if ($provided !== null) {
            if (!is_string($provided) || trim($provided) === '') {
                throw new InvalidArgumentException('session must be a non-empty string.');
            }
            if ($state['session'] !== null && $state['session'] !== $provided) {
                throw new InvalidArgumentException('state belongs to another session.');
            }
            $state['session'] = $provided;
        }
        if ($state['session'] === null) {
            throw new InvalidArgumentException('session is required.');
        }
        return $state['session'];
    }

    private function mergeConfig(array $base, mixed $set): array
    {
        if (!is_array($set)) {
            throw new InvalidArgumentException('config must be a map.');
        }
        foreach ($set as $key => $value) {
            if (!is_string($key) || !array_key_exists($key, self::DEFAULT_CONFIG)) {
                throw new InvalidArgumentException('unknown workspace config key: ' . (string) $key);
            }
            if (in_array($key, ['subscribers', 'no_operator'], true)) {
                if (!is_string($value)) {
                    throw new InvalidArgumentException('config ' . $key . ' must be a string.');
                }
                $base[$key] = $value;
            } else {
                if (!is_int($value) && !is_float($value)) {
                    throw new InvalidArgumentException('config ' . $key . ' must be numeric.');
                }
                $base[$key] = $value;
            }
        }
        return $base;
    }

    private function payload(mixed $value): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException('payload must be an array.');
        }
        foreach (['voi', 'novelty'] as $field) {
            if (array_key_exists($field, $value) && !is_int($value[$field]) && !is_float($value[$field])) {
                throw new InvalidArgumentException('payload.' . $field . ' must be numeric.');
            }
        }
        return $value;
    }

    private function requiredString(array $input, string $field): string
    {
        $value = $input[$field] ?? null;
        if (!is_string($value) || trim($value) === '') {
            throw new InvalidArgumentException($field . ' must be a non-empty string.');
        }
        return $value;
    }

    private function number(mixed $value, string $field): float
    {
        if (!is_int($value) && !is_float($value)) {
            throw new InvalidArgumentException($field . ' must be numeric.');
        }
        return (float) $value;
    }

    private function int(mixed $value, string $field): int
    {
        if (!is_int($value)) {
            throw new InvalidArgumentException($field . ' must be an integer.');
        }
        return $value;
    }

    private function scalarString(mixed $value, string $field): string
    {
        if (!is_scalar($value) && $value !== null) {
            throw new InvalidArgumentException($field . ' must be scalar.');
        }
        return (string) $value;
    }

    /** @return list<string> */
    private function stringList(mixed $value, string $field): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException($field . ' must be a list.');
        }
        $out = [];
        foreach ($value as $index => $item) {
            if (!is_string($item)) {
                throw new InvalidArgumentException($field . '[' . $index . '] must be a string.');
            }
            $out[] = $item;
        }
        return $out;
    }
}
