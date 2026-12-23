<?php
declare(strict_types=1);

/** Вывод из явных посылок запроса; не replay и не сравнение с моделью. */
function dlaEvaluate(PDO $db, string $question, string $history): array
{
    if ($history !== '') return ['status' => 'gap', 'code' => 'history_not_supported'];
    $rule = $db->query("SELECT * FROM dl_rule WHERE code='arithmetic.integer.binary.v1' AND enabled=1")->fetch(PDO::FETCH_ASSOC);
    if (!$rule) return ['status' => 'gap', 'code' => 'no_enabled_rule'];
    $matched = preg_match($rule['pattern'], $question, $parts);
    if ($matched === false || trim($rule['source']) === '') throw new RuntimeException('invalid_logic_rule');
    if ($matched === 0) return ['status' => 'gap', 'code' => 'no_matching_rule'];
    foreach (['left', 'right'] as $key) {
        if (!preg_match('/\A[+-]?[0-9]{1,7}\z/D', $parts[$key] ?? '')) throw new RuntimeException('invalid_logic_operand');
    }
    $left = (int)$parts['left'];
    $right = (int)$parts['right'];
    $max = (int)$rule['operand_max'];
    if (PHP_INT_SIZE < 8 || $max < 1 || $max > 1000000 || abs($left) > $max || abs($right) > $max) {
        return ['status' => 'gap', 'code' => 'operand_out_of_range'];
    }
    $op = $parts['op'] ?? '';
    $value = match ($op) {
        '+' => $left + $right,
        '-' => $left - $right,
        '*' => $left * $right,
        '/' => $right !== 0 && $left % $right === 0 ? intdiv($left, $right) : null,
        default => throw new RuntimeException('invalid_logic_operator'),
    };
    if ($value === null) return ['status' => 'gap', 'code' => $right === 0 ? 'division_by_zero' : 'non_integer_result'];
    return ['status' => 'derived', 'rule' => $rule['code'], 'source' => $rule['source'],
        'rule_sha256' => hash('sha256', gvJson(gvCanonical($rule))),
        'premise' => ['left' => $left, 'operator' => $op, 'right' => $right], 'answer_text' => (string)$value];
}
