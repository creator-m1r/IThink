<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\FrontalLobe;

use InvalidArgumentException;

/**
 * Pure impasse resolution state machine: impasse -> subgoal -> strategy ->
 * attempts -> resolution -> learned recipe (chunking).
 *
 * Subgoals and recipes live in an explicit caller-held state map; no database
 * is accessed. Repeated impasses increment attempts; after MAX_ATTEMPTS an
 * open subgoal becomes infeasible instead of being forgotten. Confirmed
 * recipes reuse prior resolutions in one step. Nothing is promoted to
 * long-term knowledge.
 */
final class ImpasseResolutionEngine
{
    public const FORMAT = 'ithink-impasse-resolution/1';
    public const KINDS = ['no_operator', 'operator_tie', 'operator_conflict', 'execution_failure', 'insufficient_evidence'];
    public const MAX_ATTEMPTS = 5;
    public const RECIPE_CONFIRM = 3;
    public const RECIPE_KEEP = 200;

    private const DEFAULT_STRATEGIES = [
        'execution_failure' => 'repair_then_retry',
        'no_operator' => 'analogy_or_seek',
        'operator_tie' => 'lab_compare',
        'operator_conflict' => 'repair_topology',
        'insufficient_evidence' => 'gather_evidence',
    ];

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function perform(array $input): array
    {
        $operation = $input['operation'] ?? null;
        if (!is_string($operation) || !in_array($operation, ['from_outcome', 'strategy', 'raise', 'attempt', 'chunk', 'resolve', 'reuse', 'open'], true)) {
            throw new InvalidArgumentException('operation must be from_outcome, strategy, raise, attempt, chunk, resolve, reuse or open.');
        }
        $config = $this->resolveConfig($input['config'] ?? []);
        $result = match ($operation) {
            'from_outcome' => self::fromOutcome(
                is_string($input['outcome'] ?? null) ? $input['outcome'] : throw new InvalidArgumentException('from_outcome requires string outcome.'),
                is_array($input['evidence'] ?? null) ? $input['evidence'] : []
            ),
            'strategy' => $this->strategy(
                is_string($input['impasse_kind'] ?? null) ? $input['impasse_kind'] : throw new InvalidArgumentException('strategy requires impasse_kind.'),
                $config['strategies']
            ),
            'raise' => $this->raise($input, $config),
            'attempt' => $this->attempt($input),
            'chunk' => $this->chunkOperation($input, $config),
            'resolve' => $this->resolveOperation($input, $config),
            'reuse' => $this->reuseOperation($input, $config),
            'open' => $this->openOperation($input),
        };
        return ['format' => self::FORMAT, 'operation' => $operation, 'result' => $result, 'input_mutated' => false];
    }

    public static function fromOutcome(string $outcome, array $evidence = []): ?string
    {
        if ($outcome === 'goal_failed') {
            return 'execution_failure';
        }
        if (in_array($outcome, ['insufficient_evidence', 'no_change'], true) && ($evidence['blocked'] ?? false) === true) {
            return 'insufficient_evidence';
        }
        return null;
    }

    /** @param array<string,string> $overrides */
    public function strategy(string $impasseKind, array $overrides = []): string
    {
        if (isset($overrides[$impasseKind])) {
            return $overrides[$impasseKind];
        }
        return self::DEFAULT_STRATEGIES[$impasseKind] ?? 'gather_evidence';
    }

    /**
     * @param array<string,mixed> $input
     * @param array<string,mixed> $config
     * @return array<string,mixed>
     */
    private function raise(array $input, array $config): array
    {
        $state = $this->stateOf($input);
        $session = $input['session'] ?? null;
        if (!is_string($session) || $session === '') {
            throw new InvalidArgumentException('session must be a non-empty string.');
        }
        $kind = $input['impasse_kind'] ?? null;
        if (!is_string($kind) || !in_array($kind, self::KINDS, true)) {
            throw new InvalidArgumentException('unknown impasse kind');
        }
        $subjectRef = $input['subject_ref'] ?? null;
        if (!is_string($subjectRef)) {
            throw new InvalidArgumentException('subject_ref must be a string.');
        }
        $subject = mb_substr(trim($subjectRef), 0, 160);
        if ($subject === '') {
            throw new InvalidArgumentException('empty impasse subject');
        }
        $evidence = $this->validateEvidence($input['evidence'] ?? []);
        $now = $this->nowOf($input);
        $id = 'sg:' . substr(sha1($session . "\0" . $kind . "\0" . $subject), 0, 16);
        $schema = array_key_exists('schema', $evidence) ? (string) $evidence['schema'] : null;
        $recipe = $this->reuseInState($state, $kind, $subject, $schema, $config);
        if ($recipe !== null) {
            $outcome = [
                'from_recipe' => $recipe['signature'],
                'strategy' => $recipe['strategy'],
                'operator' => $recipe['operator'],
            ];
            $existing = $state['subgoals'][$id] ?? null;
            if ($existing === null) {
                $row = $this->newSubgoalRow($id, $session, $kind, $subject, $recipe['strategy'], 'resolved', 1, $outcome, $now);
            } else {
                $row = $existing;
                $row['attempts'] = (int) ($existing['attempts'] ?? 0) + 1;
                $row['strategy'] = $recipe['strategy'];
                $row['state'] = 'resolved';
                $row['outcome'] = $outcome;
                $row['updated_at'] = $now;
            }
            $state['subgoals'][$id] = $row;
            return ['state' => $state, 'subgoal' => $this->viewSubgoal($row), 'reused' => true];
        }
        $strategy = $this->strategy($kind, $config['strategies']);
        $outcome = ['evidence' => array_values(array_map('strval', $evidence))];
        $existing = $state['subgoals'][$id] ?? null;
        if ($existing === null) {
            $row = $this->newSubgoalRow($id, $session, $kind, $subject, $strategy, 'open', 1, $outcome, $now);
        } else {
            $row = $existing;
            $row['attempts'] = (int) ($existing['attempts'] ?? 0) + 1;
            $row['strategy'] = $strategy;
            $row['state'] = 'open';
            $row['outcome'] = $outcome;
            $row['updated_at'] = $now;
        }
        $state['subgoals'][$id] = $row;
        return ['state' => $state, 'subgoal' => $this->viewSubgoal($row), 'reused' => false];
    }

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    private function attempt(array $input): array
    {
        $state = $this->stateOf($input);
        $id = $input['id'] ?? null;
        if (!is_string($id) || $id === '') {
            throw new InvalidArgumentException('attempt requires non-empty id.');
        }
        if (!isset($state['subgoals'][$id]) || !is_array($state['subgoals'][$id])) {
            throw new InvalidArgumentException('subgoal not found');
        }
        $now = $this->nowOf($input);
        $row = $state['subgoals'][$id];
        if (($row['state'] ?? '') === 'open') {
            $row['attempts'] = (int) ($row['attempts'] ?? 0) + 1;
            $row['updated_at'] = $now;
            if ((int) $row['attempts'] >= self::MAX_ATTEMPTS) {
                $row['state'] = 'infeasible';
            }
        }
        $state['subgoals'][$id] = $row;
        return ['state' => $state, 'subgoal' => $this->viewSubgoal($row)];
    }

    /**
     * @param array<string,mixed> $input
     * @param array<string,mixed> $config
     * @return array<string,mixed>
     */
    private function resolveOperation(array $input, array $config): array
    {
        $state = $this->stateOf($input);
        $session = $input['session'] ?? null;
        $subjectRef = $input['subject_ref'] ?? null;
        if (!is_string($session) || $session === '' || !is_string($subjectRef)) {
            throw new InvalidArgumentException('resolve requires session and subject_ref.');
        }
        $subject = mb_substr(trim($subjectRef), 0, 160);
        $outcome = is_array($input['outcome'] ?? null) ? $input['outcome'] : [];
        $now = $this->nowOf($input);
        $open = [];
        foreach ($state['subgoals'] as $id => $row) {
            if (is_array($row)
                && ($row['session_id'] ?? '') === $session
                && ($row['subject_ref'] ?? '') === $subject
                && ($row['state'] ?? '') === 'open'
            ) {
                $open[$id] = $row;
            }
        }
        if ($open === []) {
            return ['state' => $state, 'resolved_count' => 0, 'closed_subgoals' => []];
        }
        $closedViews = [];
        foreach ($open as $id => $row) {
            $closedViews[] = $this->viewSubgoal($row);
            $row['state'] = 'resolved';
            $row['outcome'] = $outcome;
            $row['updated_at'] = $now;
            $state['subgoals'][$id] = $row;
            [$state] = $this->chunkInState($state, $session, $row, $outcome, $now, $config);
        }
        return ['state' => $state, 'resolved_count' => count($open), 'closed_subgoals' => $closedViews];
    }

    /**
     * @param array<string,mixed> $input
     * @param array<string,mixed> $config
     * @return array<string,mixed>
     */
    private function chunkOperation(array $input, array $config): array
    {
        $state = $this->stateOf($input);
        $session = $input['session'] ?? '';
        if (!is_string($session)) {
            throw new InvalidArgumentException('session must be a string.');
        }
        $subgoal = $input['subgoal'] ?? null;
        if (!is_array($subgoal)) {
            throw new InvalidArgumentException('chunk requires subgoal array.');
        }
        $proof = is_array($input['proof'] ?? null) ? $input['proof'] : [];
        $now = $this->nowOf($input);
        [$state, $recipe] = $this->chunkInState($state, $session, $subgoal, $proof, $now, $config);
        return ['state' => $state, 'recipe' => $recipe];
    }

    /**
     * @param array<string,mixed> $state
     * @param array<string,mixed> $subgoal
     * @param array<string,mixed> $proof
     * @param array<string,mixed> $config
     * @return array{0:array<string,mixed>,1:array<string,mixed>}
     */
    private function chunkInState(array $state, string $session, array $subgoal, array $proof, int $now, array $config): array
    {
        $kind = (string) ($subgoal['impasse_kind'] ?? '');
        $subject = mb_substr((string) ($subgoal['subject_ref'] ?? ''), 0, 160);
        if (!in_array($kind, self::KINDS, true) || $subject === '') {
            throw new InvalidArgumentException('unknown impasse subject');
        }
        $strategy = isset($subgoal['strategy']) && is_string($subgoal['strategy'])
            ? $subgoal['strategy']
            : $this->strategy($kind, $config['strategies']);
        $schema = isset($proof['schema']) ? (string) $proof['schema'] : $subject;
        $operator = mb_substr((string) ($proof['operator'] ?? ''), 0, 80);
        $signature = $this->signature($kind, $schema);
        $chain = [
            'condition' => ['impasse_kind' => $kind, 'schema' => $schema, 'subject' => $subject],
            'operator' => $strategy,
            'resolution' => $operator,
            'outcome' => $proof,
        ];
        $existing = $state['recipes'][$signature] ?? null;
        if ($existing === null) {
            $recipeState = 1 >= $config['recipe_confirm'] ? 'confirmed' : 'candidate';
            $row = [
                'signature' => $signature,
                'session_id' => $session,
                'impasse_kind' => $kind,
                'subject_ref' => $subject,
                'strategy' => $strategy,
                'operator' => $operator,
                'chain' => $chain,
                'proof' => $proof,
                'confirmations' => 1,
                'state' => $recipeState,
                'created_at' => $now,
                'updated_at' => $now,
            ];
            $state['recipes'][$signature] = $row;
            $state = $this->trimRecipes($state, $config['recipe_keep']);
        } else {
            $confirmations = (int) ($existing['confirmations'] ?? 0) + 1;
            $recipeState = $confirmations >= $config['recipe_confirm'] ? 'confirmed' : (string) ($existing['state'] ?? 'candidate');
            $row = $existing;
            $row['confirmations'] = $confirmations;
            $row['state'] = $recipeState;
            $row['subject_ref'] = $subject;
            $row['strategy'] = $strategy;
            $row['operator'] = $operator;
            $row['chain'] = $chain;
            $row['proof'] = $proof;
            $row['updated_at'] = $now;
            $state['recipes'][$signature] = $row;
        }
        return [$state, $this->viewRecipe($row)];
    }

    /**
     * @param array<string,mixed> $input
     * @param array<string,mixed> $config
     * @return array<string,mixed>|null
     */
    private function reuseOperation(array $input, array $config): ?array
    {
        $state = $this->stateOf($input);
        $kind = $input['impasse_kind'] ?? null;
        $subjectRef = $input['subject_ref'] ?? null;
        if (!is_string($kind) || !in_array($kind, self::KINDS, true) || !is_string($subjectRef)) {
            throw new InvalidArgumentException('reuse requires valid impasse_kind and subject_ref.');
        }
        $schema = $input['schema'] ?? null;
        if ($schema !== null && !is_string($schema)) {
            throw new InvalidArgumentException('schema must be a string or null.');
        }
        return $this->reuseInState($state, $kind, mb_substr(trim($subjectRef), 0, 160), $schema, $config);
    }

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    private function openOperation(array $input): array
    {
        $state = $this->stateOf($input);
        $session = $input['session'] ?? null;
        if (!is_string($session) || $session === '') {
            throw new InvalidArgumentException('open requires non-empty session.');
        }
        $limit = $input['limit'] ?? 10;
        if (!is_int($limit)) {
            throw new InvalidArgumentException('limit must be an integer.');
        }
        $limit = max(1, min(100, $limit));
        $open = [];
        foreach ($state['subgoals'] as $row) {
            if (is_array($row) && ($row['session_id'] ?? '') === $session && ($row['state'] ?? '') === 'open') {
                $open[] = $row;
            }
        }
        usort($open, static function (array $a, array $b): int {
            return ((int) ($b['attempts'] ?? 0)) <=> ((int) ($a['attempts'] ?? 0))
                ?: ((int) ($b['updated_at'] ?? 0)) <=> ((int) ($a['updated_at'] ?? 0))
                ?: strcmp((string) ($a['id'] ?? ''), (string) ($b['id'] ?? ''));
        });
        return ['state' => $state, 'open' => array_map(fn (array $row): array => $this->viewSubgoal($row), array_slice($open, 0, $limit))];
    }

    /**
     * @param array<string,mixed> $state
     * @param array<string,mixed> $config
     * @return array<string,mixed>|null
     */
    private function reuseInState(array $state, string $kind, string $subject, ?string $schema, array $config): ?array
    {
        if ($config['recipe_reuse'] === false) {
            return null;
        }
        $key = $schema ?? mb_substr(trim($subject), 0, 160);
        $row = $state['recipes'][$this->signature($kind, $key)] ?? null;
        if (!is_array($row) || ($row['state'] ?? '') !== 'confirmed') {
            return null;
        }
        return $this->viewRecipe($row);
    }

    /**
     * @param array<string,mixed> $state
     * @return array<string,mixed>
     */
    private function trimRecipes(array $state, int $keep): array
    {
        if (count($state['recipes']) <= $keep) {
            return $state;
        }
        $extra = count($state['recipes']) - $keep;
        $rows = [];
        foreach ($state['recipes'] as $signature => $row) {
            if (is_array($row)) {
                $rows[(string) $signature] = $row;
            }
        }
        uksort($rows, static function (string $a, string $b) use ($rows): int {
            $ra = $rows[$a];
            $rb = $rows[$b];
            $confirmedA = (($ra['state'] ?? '') === 'confirmed') ? 1 : 0;
            $confirmedB = (($rb['state'] ?? '') === 'confirmed') ? 1 : 0;
            return $confirmedA <=> $confirmedB
                ?: ((int) ($ra['confirmations'] ?? 0)) <=> ((int) ($rb['confirmations'] ?? 0))
                ?: ((int) ($ra['updated_at'] ?? 0)) <=> ((int) ($rb['updated_at'] ?? 0))
                ?: strcmp($a, $b);
        });
        $remove = array_slice(array_keys($rows), 0, $extra);
        foreach ($remove as $signature) {
            unset($state['recipes'][$signature]);
        }
        return $state;
    }

    /**
     * @param array<string,mixed> $row
     * @return array<string,mixed>
     */
    private function viewSubgoal(array $row): array
    {
        return [
            'id' => (string) $row['id'],
            'impasse_kind' => (string) $row['impasse_kind'],
            'subject_ref' => (string) $row['subject_ref'],
            'strategy' => (string) $row['strategy'],
            'state' => (string) $row['state'],
            'attempts' => (int) $row['attempts'],
            'outcome' => is_array($row['outcome'] ?? null) ? $row['outcome'] : [],
        ];
    }

    /**
     * @param array<string,mixed> $row
     * @return array<string,mixed>
     */
    private function viewRecipe(array $row): array
    {
        return [
            'signature' => (string) $row['signature'],
            'impasse_kind' => (string) $row['impasse_kind'],
            'subject_ref' => (string) $row['subject_ref'],
            'strategy' => (string) $row['strategy'],
            'operator' => (string) $row['operator'],
            'confirmations' => (int) $row['confirmations'],
            'state' => (string) $row['state'],
            'chain' => is_array($row['chain'] ?? null) ? $row['chain'] : [],
            'proof' => is_array($row['proof'] ?? null) ? $row['proof'] : [],
        ];
    }

    /** @return array<string,mixed> */
    private function newSubgoalRow(string $id, string $session, string $kind, string $subject, string $strategy, string $state, int $attempts, array $outcome, int $now): array
    {
        return [
            'id' => $id,
            'session_id' => $session,
            'impasse_kind' => $kind,
            'subject_ref' => $subject,
            'strategy' => $strategy,
            'state' => $state,
            'attempts' => $attempts,
            'outcome' => $outcome,
            'created_at' => $now,
            'updated_at' => $now,
        ];
    }

    private function signature(string $impasseKind, string $schema): string
    {
        return substr(sha1('recipe:' . $impasseKind . "\0" . $schema), 0, 40);
    }

    /**
     * @param array<string,mixed> $input
     * @return array{subgoals:array<string,array<string,mixed>>,recipes:array<string,array<string,mixed>>}
     */
    private function stateOf(array $input): array
    {
        $state = $input['state'] ?? ['subgoals' => [], 'recipes' => []];
        if (!is_array($state)) {
            throw new InvalidArgumentException('state must be an array.');
        }
        $subgoals = $state['subgoals'] ?? [];
        $recipes = $state['recipes'] ?? [];
        if (!is_array($subgoals) || !is_array($recipes)) {
            throw new InvalidArgumentException('state must contain subgoals and recipes maps.');
        }
        foreach ($subgoals as $id => $row) {
            if (!is_string($id) || !is_array($row)) {
                throw new InvalidArgumentException('state.subgoals must map string ids to arrays.');
            }
        }
        foreach ($recipes as $signature => $row) {
            if (!is_string($signature) || !is_array($row)) {
                throw new InvalidArgumentException('state.recipes must map string signatures to arrays.');
            }
        }
        return ['subgoals' => $subgoals, 'recipes' => $recipes] + $state;
    }

    /** @param array<string,mixed> $input */
    private function nowOf(array $input): int
    {
        $now = $input['now'] ?? 0;
        if (!is_int($now)) {
            throw new InvalidArgumentException('now must be an integer.');
        }
        return $now;
    }

    /**
     * @param mixed $value
     * @return array<string,scalar|null>
     */
    private function validateEvidence(mixed $value): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException('evidence must be an array.');
        }
        $out = [];
        foreach ($value as $key => $item) {
            if (!is_string($key)) {
                throw new InvalidArgumentException('evidence keys must be strings.');
            }
            if ($item !== null && !is_scalar($item)) {
                throw new InvalidArgumentException('evidence values must be scalar or null.');
            }
            $out[$key] = $item;
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return array{strategies:array<string,string>,recipe_confirm:int,recipe_reuse:bool,recipe_keep:int}
     */
    private function resolveConfig(mixed $value): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException('config must be an array.');
        }
        $config = [
            'strategies' => [],
            'recipe_confirm' => self::RECIPE_CONFIRM,
            'recipe_reuse' => true,
            'recipe_keep' => self::RECIPE_KEEP,
        ];
        if (isset($value['strategies'])) {
            if (!is_array($value['strategies'])) {
                throw new InvalidArgumentException('config.strategies must be a map.');
            }
            foreach ($value['strategies'] as $kind => $strategy) {
                if (!is_string($kind) || $kind === '' || !is_string($strategy) || $strategy === '') {
                    throw new InvalidArgumentException('config.strategies must map non-empty strings to non-empty strings.');
                }
                $config['strategies'][$kind] = $strategy;
            }
        }
        if (isset($value['recipe_confirm'])) {
            if (!is_int($value['recipe_confirm']) || $value['recipe_confirm'] < 1) {
                throw new InvalidArgumentException('config.recipe_confirm must be a positive integer.');
            }
            $config['recipe_confirm'] = $value['recipe_confirm'];
        }
        if (isset($value['recipe_reuse'])) {
            if (!is_bool($value['recipe_reuse'])) {
                throw new InvalidArgumentException('config.recipe_reuse must be boolean.');
            }
            $config['recipe_reuse'] = $value['recipe_reuse'];
        }
        if (isset($value['recipe_keep'])) {
            if (!is_int($value['recipe_keep']) || $value['recipe_keep'] < 1) {
                throw new InvalidArgumentException('config.recipe_keep must be a positive integer.');
            }
            $config['recipe_keep'] = $value['recipe_keep'];
        }
        return $config;
    }
}
