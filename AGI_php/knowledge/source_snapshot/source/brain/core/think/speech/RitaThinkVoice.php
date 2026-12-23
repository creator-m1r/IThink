<?php
declare(strict_types=1);

/**
 * Часть цикла мышления RitaThink: свободная речь при однозначном решении (D-306r). Ядро уже решило, что сказать
 * (утверждения, статусы, ход); нейросетевой слой предлагает, как сказать живым языком; ядро проверяет формулировку
 * обратным разбором (RitaNeuralCheck::phrase: те же понятия, все утверждения, те же числа, оговорка при слабом
 * основании). Не прошла — остаётся собственная фраза Риты. Слой выключен (neural.on, RITA_NEURAL) — ничего не меняется.
 */
trait RitaThinkVoice
{
    /** Ходы, где формулировка свободна; расчёт, учёба, ритуал и уточнение говорятся своими словами. */
    private const VOICE_MOVES = ['answer', 'inform'];
    /** Утверждения, при которых формулировку не трогаем: числа и решения точны, исправление опечатки — как есть. */
    private const VOICE_KEEP = ['math_result', 'math_how', 'math_understood', 'corrected', 'not_understood', 'compute', 'learned_ok'];

    /** → [ответ, источник формулировки или null] */
    private function voice(string $reply, array $claims, string $move, string $question): array
    {
        if (!in_array($move, self::VOICE_MOVES, true) || $claims === [] || array_intersect(array_column($claims, 'kind'), self::VOICE_KEEP) !== []) return [$reply, null];
        $must = []; $all = []; $worst = 'known';
        foreach ($claims as $c) {
            $worst = RitaWorld::worst($worst, RitaWorld::norm((string)($c['status'] ?? 'known')));
            foreach ((array)($c['roles'] ?? []) as $role => $v) foreach ((array)$v as $x) {
                if (!is_string($x) || !preg_match('/^(obj|act|prop):/', $x)) continue;
                $all[] = $x;
                if (in_array($role, ['theme', 'items'], true) && str_starts_with($x, 'obj:')) $must[] = $x;
            }
        }
        $h = $this->advise('phrase', ['question' => $question, 'draft' => $reply, 'concepts' => array_values(array_unique($all)),
            'must' => array_values(array_unique($must)), 'status' => $worst]);
        return $h === null ? [$reply, null] : [(string)$h['value'], (string)$h['source']];
    }
}
