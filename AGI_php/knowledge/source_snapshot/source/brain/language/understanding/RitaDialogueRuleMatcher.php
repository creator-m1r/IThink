<?php
declare(strict_types=1);

/** Сопоставление явно переданных смысловых признаков с правилами вида реплики (документ 88). */
final class RitaDialogueRuleMatcher
{
    public function __construct(private RitaMemory $mem) {}

    /**
     * Предварительный просмотр: все правила с их статусом (planned — проектируемое, verified — проверенное),
     * совпадения, ожидающие кандидаты и ошибки. Порядок не означает доказанное предпочтение.
     */
    public function preview(array $facts): array
    {
        $rows = $this->mem->rows('SELECT id, priority, conditions, result_kind, status FROM rita_dialogue_semantic_rule ORDER BY priority, id');
        return $this->match($facts, $rows, true);
    }

    /**
     * Выбор хода по проверенным правилам: в совпадениях только строки со статусом verified. Неподтверждённое
     * правило не исполняется, но видно в pending, если его признаков не хватает. → { mode, matches, pending, errors }.
     */
    public function resolve(array $facts): array
    {
        $rows = $this->mem->rows("SELECT id, priority, conditions, result_kind, status FROM rita_dialogue_semantic_rule WHERE status = 'verified' ORDER BY priority, id");
        return $this->match($facts, $rows, false);
    }

    private function match(array $facts, array $rows, bool $withStatus): array
    {
        $matches = []; $pending = []; $errors = [];
        foreach ($rows as $row) {
            try {
                $conditions = json_decode((string)$row['conditions'], false, 512, JSON_THROW_ON_ERROR);
            } catch (JsonException) {
                $errors[] = ['rule' => (string)$row['id'], 'error' => 'invalid_json'];
                continue;
            }
            if (!is_object($conditions) || get_object_vars($conditions) === []) {
                $errors[] = ['rule' => (string)$row['id'], 'error' => 'invalid_conditions'];
                continue;
            }
            $missing = []; $different = false;
            foreach (get_object_vars($conditions) as $key => $expected) {
                if (!is_string($key) || (!is_string($expected) && !is_bool($expected) && !is_int($expected) && !is_float($expected))) {
                    $errors[] = ['rule' => (string)$row['id'], 'error' => 'invalid_condition_value'];
                    $different = true;
                    break;
                }
                if (!array_key_exists($key, $facts) || $facts[$key] === null || $facts[$key] === 'unknown') {
                    $missing[] = $key;
                } elseif ($facts[$key] !== $expected) {
                    $different = true;
                }
            }
            if ($different) continue;
            $candidate = ['rule' => (string)$row['id'], 'kind' => (string)$row['result_kind'], 'priority' => (int)$row['priority']];
            if ($withStatus) $candidate['status'] = (string)$row['status'];
            if ($missing !== []) { $candidate['missing'] = $missing; $pending[] = $candidate; }
            else $matches[] = $candidate;
        }
        return ['mode' => $withStatus ? 'preview' : 'resolve', 'matches' => $matches, 'pending' => $pending, 'errors' => $errors];
    }
}
