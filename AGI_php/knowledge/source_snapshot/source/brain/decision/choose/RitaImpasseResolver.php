<?php
declare(strict_types=1);

/**
 * Разрешение тупиков: тупик → подцель → стратегия (Rita/docs/82-CONSCIOUS-V2.md, D-424m; 56-COGNITIVE-ARCHITECTURES, Soar).
 *
 * Четыре канонических вида тупика — `no_operator` (нет правила), `operator_tie` (варианты равны), `operator_conflict`
 * (правила спорят), `execution_failure` (исполнение отказало); пятый, `insufficient_evidence`, отличает нехватку
 * оснований. Стратегия разрешения — данные rita_order subgoal.strategy. Подцель не удаляется: она закрывается
 * решением или остаётся открытой как запись о том, чего пока не хватает; после исчерпания попыток помечается как
 * нерешённая, а не забывается.
 *
 * Закрепление (chunking, раздел 4 документа 24): успешно разрешённая подцель сжимается в рецепт
 * «условие тупика → оператор разрешения → проверочный итог» и ложится в rita_learned_recipe — временную память
 * машины (П-246). Совпавший рецепт подтверждается; подтверждённый закрывает тупик в один шаг без перебора.
 *
 * В постоянную память класс не пишет: только подцели сеанса, рецепты временной памяти и кандидаты сеанса.
 */
final class RitaImpasseResolver
{
    public const KINDS = ['no_operator', 'operator_tie', 'operator_conflict', 'execution_failure', 'insufficient_evidence'];
    public const MAX_ATTEMPTS = 5;
    public const RECIPE_CONFIRM = 3;
    public const RECIPE_KEEP = 200;

    public function __construct(private RitaMemory $mem, private $clock = null)
    {
        if ($clock !== null && !is_callable($clock)) throw new InvalidArgumentException('clock must be callable');
    }

    private function now(): int { return $this->clock !== null ? (int)($this->clock)() : time(); }

    /** Стратегия разрешения по виду тупика: данные, значения по умолчанию — коды. */
    public function strategy(string $impasseKind): string
    {
        $default = [
            'execution_failure' => 'repair_then_retry', 'no_operator' => 'analogy_or_seek',
            'operator_tie' => 'lab_compare', 'operator_conflict' => 'repair_topology', 'insufficient_evidence' => 'gather_evidence',
        ];
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'subgoal.strategy' AND version = 1 ORDER BY n") as $r)
            if ((string)$r['key_name'] === $impasseKind) return (string)$r['dir'];
        return $default[$impasseKind] ?? 'gather_evidence';
    }

    /** Вид тупика из итога круга: отказ исполнения, мало оснований или ничего не сдвинулось. */
    public static function fromOutcome(string $outcome, array $evidence = []): ?string
    {
        if ($outcome === 'goal_failed') return 'execution_failure';
        if (in_array($outcome, ['insufficient_evidence', 'no_change'], true) && ($evidence['blocked'] ?? false) === true) return 'insufficient_evidence';
        return null;
    }

    /** Поднять подцель. Повторный тупик того же предмета увеличивает попытку, а не создаёт дубль. */
    public function raise(string $session, string $impasseKind, string $subjectRef, array $evidence = []): array
    {
        if (!in_array($impasseKind, self::KINDS, true)) throw new InvalidArgumentException('unknown impasse kind');
        $subject = mb_substr(trim($subjectRef), 0, 160);
        if ($subject === '') throw new InvalidArgumentException('empty impasse subject');
        $id = 'sg:' . substr(sha1($session . "\0" . $impasseKind . "\0" . $subject), 0, 16);
        $schema = isset($evidence['schema']) ? (string)$evidence['schema'] : null;
        $now = $this->now();
        // Подтверждённый рецепт временной памяти: тот же вид тупика на том же предмете закрывается в один шаг.
        $recipe = $this->reuse($impasseKind, $subject, $schema);
        if ($recipe !== null) {
            $outcome = self::json(['from_recipe' => $recipe['signature'], 'strategy' => $recipe['strategy'], 'operator' => $recipe['operator']]);
            $row = $this->mem->row('SELECT * FROM rita_subgoal WHERE id = ?', [$id]);
            if ($row === null) {
                $this->mem->exec('INSERT INTO rita_subgoal (id, session_id, impasse_kind, subject_ref, strategy, state, attempts, outcome, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, 1, ?, ?, ?)',
                    [$id, $session, $impasseKind, $subject, $recipe['strategy'], 'resolved', $outcome, $now, $now]);
            } else {
                $this->mem->exec("UPDATE rita_subgoal SET attempts = attempts + 1, strategy = ?, state = 'resolved', outcome = ?, updated_at = ? WHERE id = ?",
                    [$recipe['strategy'], $outcome, $now, $id]);
            }
            return ($this->row($id) ?? []) + ['reused' => true];
        }
        $strategy = $this->strategy($impasseKind);
        $row = $this->mem->row('SELECT * FROM rita_subgoal WHERE id = ?', [$id]);
        if ($row === null) {
            $this->mem->exec('INSERT INTO rita_subgoal (id, session_id, impasse_kind, subject_ref, strategy, state, attempts, outcome, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, 1, ?, ?, ?)',
                [$id, $session, $impasseKind, $subject, $strategy, 'open', self::json(['evidence' => array_values(array_map('strval', $evidence))]), $now, $now]);
        } else {
            // Повторный тупик: подцель того же предмета снова открыта (в том числе после прежнего решения) — это новая попытка.
            $this->mem->exec("UPDATE rita_subgoal SET attempts = attempts + 1, strategy = ?, state = 'open', outcome = ?, updated_at = ? WHERE id = ?",
                [$strategy, self::json(['evidence' => array_values(array_map('strval', $evidence))]), $now, $id]);
        }
        return $this->row($id) ?? throw new LogicException('subgoal not stored');
    }

    public function attempt(string $id): array
    {
        $this->mem->exec("UPDATE rita_subgoal SET attempts = attempts + 1, updated_at = ? WHERE id = ? AND state = 'open'", [$this->now(), $id]);
        $row = $this->row($id);
        if ($row === null) throw new InvalidArgumentException('subgoal not found');
        if ((int)$row['attempts'] >= self::MAX_ATTEMPTS && $row['state'] === 'open')
            $this->mem->exec("UPDATE rita_subgoal SET state = 'infeasible', updated_at = ? WHERE id = ?", [$this->now(), $id]);
        return $this->row($id) ?? $row;
    }

    /**
     * Закрыть подцели предмета решением и закрепить успех: каждая закрытая подцель сжимается в рецепт временной
     * памяти (chunking). Возвращает число закрытых.
     */
    public function resolve(string $session, string $subjectRef, array $outcome = []): int
    {
        $subject = mb_substr(trim($subjectRef), 0, 160);
        $open = array_map([$this, 'view'], $this->mem->rows("SELECT * FROM rita_subgoal WHERE session_id = ? AND subject_ref = ? AND state = 'open'", [$session, $subject]));
        if ($open === []) return 0;
        $now = $this->now();
        $n = $this->mem->exec("UPDATE rita_subgoal SET state = 'resolved', outcome = ?, updated_at = ? WHERE session_id = ? AND subject_ref = ? AND state = 'open'",
            [self::json($outcome), $now, $session, $subject]);
        foreach ($open as $sg) $this->chunk($session, $sg, $outcome);
        return $n;
    }

    /**
     * Chunking (Soar, раздел 4 документа 24): успешное разрешение сжимается в рецепт
     * «условие тупика → оператор разрешения → проверочный итог» и ложится в `rita_learned_recipe` — временную
     * память машины (П-246). Совпавший рецепт подтверждается; на пороге `conscious.recipe.confirm` он становится
     * подтверждённым и в следующий раз закрывает тупик в один шаг.
     * @param array<string, mixed> $subgoal подцель (вид `view`) или строка `rita_subgoal`
     * @param array<string, mixed> $proof проверочный итог: оператор, схема предмета, любые улики
     */
    public function chunk(string $session, array $subgoal, array $proof = []): array
    {
        $kind = (string)($subgoal['impasse_kind'] ?? '');
        $subject = mb_substr((string)($subgoal['subject_ref'] ?? ''), 0, 160);
        if (!in_array($kind, self::KINDS, true) || $subject === '') throw new InvalidArgumentException('unknown impasse subject');
        $strategy = (string)($subgoal['strategy'] ?? $this->strategy($kind));
        $schema = isset($proof['schema']) ? (string)$proof['schema'] : $subject;
        $operator = mb_substr((string)($proof['operator'] ?? ''), 0, 80);
        $sig = $this->signature($kind, $schema);
        $chain = self::json(['condition' => ['impasse_kind' => $kind, 'schema' => $schema, 'subject' => $subject],
            'operator' => $strategy, 'resolution' => $operator, 'outcome' => $proof]);
        $now = $this->now();
        $row = $this->mem->row('SELECT * FROM rita_learned_recipe WHERE signature = ?', [$sig]);
        if ($row === null) {
            $state = 1 >= $this->recipeConfirm() ? 'confirmed' : 'candidate';
            $this->mem->exec('INSERT INTO rita_learned_recipe (signature, session_id, impasse_kind, subject_ref, strategy, operator, chain, proof, confirmations, state, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1, ?, ?, ?)',
                [$sig, $session, $kind, $subject, $strategy, $operator, $chain, self::json($proof), $state, $now, $now]);
            $this->trim();
        } else {
            $n = (int)$row['confirmations'] + 1;
            $state = $n >= $this->recipeConfirm() ? 'confirmed' : (string)$row['state'];
            $this->mem->exec('UPDATE rita_learned_recipe SET confirmations = ?, state = ?, subject_ref = ?, strategy = ?, operator = ?, chain = ?, proof = ?, updated_at = ? WHERE signature = ?',
                [$n, $state, $subject, $strategy, $operator, $chain, self::json($proof), $now, $sig]);
        }
        return $this->recipeRow($sig) ?? throw new LogicException('recipe not stored');
    }

    /** Подтверждённый рецепт для вида тупика и предмета (или схемы): тупик закрывается без перебора, либо null. */
    public function reuse(string $impasseKind, string $subjectRef, ?string $schema = null): ?array
    {
        if ($this->recipeEnabled() === false) return null;
        $key = $schema ?? mb_substr(trim($subjectRef), 0, 160);
        $row = $this->mem->row("SELECT * FROM rita_learned_recipe WHERE signature = ? AND state = 'confirmed'", [$this->signature($impasseKind, $key)]);
        return $row === null ? null : $this->recipeView($row);
    }

    /** Рецепт по точной подписи: подцель одного вида на одном предмете. */
    public function recipe(string $impasseKind, string $subjectRef, ?string $schema = null): ?array
    {
        $key = $schema ?? mb_substr(trim($subjectRef), 0, 160);
        $row = $this->mem->row('SELECT * FROM rita_learned_recipe WHERE signature = ?', [$this->signature($impasseKind, $key)]);
        return $row === null ? null : $this->recipeView($row);
    }

    /** Рецепты временной памяти: подтверждённые первыми, затем по числу подтверждений. */
    public function recipes(int $limit = 10): array
    {
        return array_map([$this, 'recipeView'], $this->mem->rows('SELECT * FROM rita_learned_recipe ORDER BY CASE state WHEN \'confirmed\' THEN 0 ELSE 1 END, confirmations DESC, updated_at DESC, signature LIMIT ' . max(1, min(100, $limit))));
    }

    public function open(string $session, int $limit = 10): array
    {
        return array_map([$this, 'view'], $this->mem->rows("SELECT * FROM rita_subgoal WHERE session_id = ? AND state = 'open' ORDER BY attempts DESC, updated_at DESC, id LIMIT " . max(1, min(100, $limit)), [$session]));
    }

    public function row(string $id): ?array
    {
        $r = $this->mem->row('SELECT * FROM rita_subgoal WHERE id = ?', [$id]);
        return $r === null ? null : $this->view($r);
    }

    /** Исчерпанная подцель — не забыть, а назвать пробелом знаний: кандидат во временную память сеанса. */
    public function escalate(string $session, array $subgoal): void
    {
        $subject = (string)($subgoal['subject_ref'] ?? '');
        $evidence = (string)json_encode(['subgoal' => (string)($subgoal['id'] ?? ''), 'impasse_kind' => (string)($subgoal['impasse_kind'] ?? ''),
            'strategy' => (string)($subgoal['strategy'] ?? ''), 'attempts' => (int)($subgoal['attempts'] ?? 0)], JSON_UNESCAPED_UNICODE);
        $this->mem->exec('REPLACE INTO rita_conscious_candidate (session_id, kind, target, state, evidence, created_cycle, next_review) VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$session, 'knowledge_gap', mb_substr('subgoal:' . $subject, 0, 160), 'pending', $evidence, 0, 0]);
    }

    /** Кандидат-рецепт успешного разрешения — во временную память сеанса, не в постоянную. */
    public function remember(string $session, string $subjectRef, string $strategy, array $proof = []): void
    {
        $evidence = (string)json_encode(['strategy' => $strategy, 'proof' => array_values(array_map('strval', $proof))], JSON_UNESCAPED_UNICODE);
        $this->mem->exec('REPLACE INTO rita_conscious_candidate (session_id, kind, target, state, evidence, created_cycle, next_review) VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$session, 'recipe', mb_substr('subgoal:' . $strategy . ':' . $subjectRef, 0, 160), 'pending', $evidence, 0, 0]);
    }

    private function view(array $r): array
    {
        return ['id' => (string)$r['id'], 'impasse_kind' => (string)$r['impasse_kind'], 'subject_ref' => (string)$r['subject_ref'],
            'strategy' => (string)$r['strategy'], 'state' => (string)$r['state'], 'attempts' => (int)$r['attempts'],
            'outcome' => json_decode((string)$r['outcome'], true) ?: []];
    }

    /** Подпись рецепта: вид тупика и схема предмета (обобщённое имя ситуации). */
    private function signature(string $impasseKind, string $schema): string
    {
        return substr(sha1('recipe:' . $impasseKind . "\0" . $schema), 0, 40);
    }

    private function recipeRow(string $signature): ?array
    {
        $r = $this->mem->row('SELECT * FROM rita_learned_recipe WHERE signature = ?', [$signature]);
        return $r === null ? null : $this->recipeView($r);
    }

    private function recipeView(array $r): array
    {
        return ['signature' => (string)$r['signature'], 'impasse_kind' => (string)$r['impasse_kind'],
            'subject_ref' => (string)$r['subject_ref'], 'strategy' => (string)$r['strategy'], 'operator' => (string)$r['operator'],
            'confirmations' => (int)$r['confirmations'], 'state' => (string)$r['state'],
            'chain' => json_decode((string)$r['chain'], true) ?: [], 'proof' => json_decode((string)$r['proof'], true) ?: []];
    }

    /** Порог подтверждений — данные rita_order conscious.recipe.confirm, иначе константа. */
    private function recipeConfirm(): int
    {
        $v = $this->orderValue('confirm');
        return $v === null ? self::RECIPE_CONFIRM : max(1, (int)$v);
    }

    /** Применять ли подтверждённый рецепт — данные rita_order conscious.recipe.reuse. */
    private function recipeEnabled(): bool
    {
        $v = $this->orderValue('reuse');
        return $v === null || (string)$v === 'on';
    }

    private function orderValue(string $key): ?string
    {
        $v = $this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'conscious.recipe' AND version = 1 AND key_name = ?", [$key]);
        return $v === null ? null : (string)$v;
    }

    /** Предел хранимых рецептов — данные rita_order conscious.recipe.keep; сверх предела сносятся самые слабые. */
    private function trim(): void
    {
        $keep = $this->orderValue('keep');
        $keep = $keep === null ? self::RECIPE_KEEP : max(1, (int)$keep);
        $total = (int)$this->mem->value('SELECT COUNT(*) FROM rita_learned_recipe');
        if ($total <= $keep) return;
        $extra = $total - $keep;
        // Слабые — кандидаты с меньшим числом подтверждений; подтверждённые не сносятся первыми.
        $rows = $this->mem->rows('SELECT signature FROM rita_learned_recipe ORDER BY CASE state WHEN \'confirmed\' THEN 0 ELSE 1 END, confirmations ASC, updated_at ASC, signature LIMIT ' . $extra);
        $sigs = array_values(array_filter(array_map(static fn(array $r) => (string)$r['signature'], $rows)));
        if ($sigs === []) return;
        $this->mem->exec('DELETE FROM rita_learned_recipe WHERE signature IN (' . implode(',', array_fill(0, count($sigs), '?')) . ')', $sigs);
    }

    private static function json(array $v): string { return (string)json_encode($v, JSON_UNESCAPED_UNICODE); }
}
