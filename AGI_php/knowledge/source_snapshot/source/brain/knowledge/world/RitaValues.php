<?php
declare(strict_types=1);

/**
 * Философия Риты (20-PHP-BRAIN, раздел 6.9): ценности как правила. Каждую реплику Рита пропускает через свои ценности —
 * мудрость, помощь людям, созидание, поиск новых решений, честность, заботу о мире: правило rita_value_rule — условие на
 * признаки реплики (язык RitaCond) и вес. Сумма весов по ценности говорит, чему запрос служит (> 0) и чему противоречит
 * (< 0). Итог — признаки value и value_against для таблиц ветвлений и строка следа; выбор хода остаётся за таблицами.
 */
final class RitaValues
{
    public function __construct(private RitaMemory $mem, private RitaBranch $branch, private RitaTrace $trace) {}

    /** → { serves: array<value, weight>, against: array<value, weight>, top: ?string } */
    public function assess(array $facts): array
    {
        $sum = [];
        foreach ($this->mem->rows('SELECT * FROM rita_value_rule ORDER BY value, n') as $r) {
            if (!$this->branch->holds((string)$r['cond'], $facts)) continue;
            $sum[$r['value']] = ($sum[$r['value']] ?? 0) + (int)$r['weight'];
            $this->trace->read("rita_value_rule:{$r['value']}#{$r['n']}");
        }
        $serves = array_filter($sum, fn($w) => $w > 0);
        $against = array_filter($sum, fn($w) => $w < 0);
        // Равный вес — по порядку ценностей у самой Риты (self:rita values n).
        $order = array_flip(array_column($this->mem->rows("SELECT obj FROM rita_relation WHERE subj = 'self:rita' AND rel = 'values' ORDER BY n"), 'obj'));
        uksort($serves, fn($a, $b) => [$serves[$b], $order[$a] ?? 99] <=> [$serves[$a], $order[$b] ?? 99]);
        asort($against);
        $text = implode(', ', array_merge(array_map(fn($v, $w) => "{$v} +{$w}", array_keys($serves), $serves),
            array_map(fn($v, $w) => "{$v} {$w}", array_keys($against), $against)));
        $this->trace->step('value', 'value.assess@1', $text === '' ? 'ценности не затронуты' : $text);
        return ['serves' => $serves, 'against' => $against, 'top' => array_key_first($serves)];
    }
}
