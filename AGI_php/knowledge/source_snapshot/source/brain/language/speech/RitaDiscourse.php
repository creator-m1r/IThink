<?php
declare(strict_types=1);

/**
 * Связность речи (Rita/docs/71-OWN-CONVERSATION.md, ступень 2): формула незнания и отговорка не повторяются подряд,
 * а берутся по очереди из вариантов. Сглаживание повторов подлежащего переехало в план речи (RitaSpeechPlan::smooth,
 * f2-4-2): местоимение ставит план, зная род и роль сущности, а не угадывая по первой заглавной букве. Слова —
 * rita_chat_rule, порядок здесь.
 */
final class RitaDiscourse
{
    public function __construct(private RitaMemory $mem, private RitaWord $word) {}

    private function say(string $kind): array
    {
        return array_column($this->mem->rows('SELECT say FROM rita_chat_rule WHERE kind = ? ORDER BY n', [$kind]), 'say');
    }

    /**
     * Не повторяться: тот же ответ подряд заменяется следующим вариантом своего вида.
     * $last — прошлый ответ, $kind — вид формулы (honest, not_understood).
     */
    public function vary(string $reply, string $last, string $kind): string
    {
        $v = $this->say($kind);
        if (count($v) < 2 || !in_array($reply, $v, true) || !in_array($last, $v, true)) return $reply;
        return $v[(array_search($last, $v, true) + 1) % count($v)];
    }
}
