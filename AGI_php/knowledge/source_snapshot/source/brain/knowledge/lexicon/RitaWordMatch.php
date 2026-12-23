<?php
declare(strict_types=1);

/**
 * Сопоставление слов вопроса с текстом (E-96, E-97): событие истории, название параметра. Слово вопроса — ключ
 * ['raw' => как написано, 'lemmas' => леммы разбора]; совпало, если в тексте та же словоформа, общая лемма или — у
 * незнакомого слова (нет разбора) — та же основа («Чандигарх» — «Чандигархе»). Морфология зовётся только для слов текста
 * с тем же началом и запоминается. Разбор слова — снаружи (analyze: слово → list<['lemma', 'pos']>), чтобы зона знаний
 * не зависела от разборщика.
 */
final class RitaWordMatch
{
    private array $cache = [];

    /** @param callable(string): list<array{lemma: string, pos: string}> $analyze */
    public function __construct(private $analyze) {}

    /** Слова текста в нижнем регистре. */
    public static function tokens(string $text): array
    {
        return array_values(array_filter(preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($text)) ?: [], fn($t) => $t !== ''));
    }

    public function analyses(string $t): array { return $this->cache[$t] ??= ($this->analyze)($t); }

    /** Дешёвый отбор: в тексте есть начало (три буквы) каждого ключа или его лемм. */
    public function maybe(array $keys, string $lowText): bool
    {
        foreach ($keys as $k) {
            $hit = false;
            foreach (array_merge([$k['raw']], $k['lemmas']) as $x) if (($p = mb_substr((string)$x, 0, 3)) !== '' && str_contains($lowText, $p)) { $hit = true; break; }
            if (!$hit) return false;
        }
        return true;
    }

    public function same(array $k, string $t): bool
    {
        if ($t === $k['raw']) return true;
        if ($k['lemmas'] !== []) {
            $p3 = mb_substr($t, 0, 3); $ok = false;
            foreach (array_merge([$k['raw']], $k['lemmas']) as $x) if (mb_substr((string)$x, 0, 3) === $p3) { $ok = true; break; }
            return $ok && array_intersect($k['lemmas'], array_column($this->analyses($t), 'lemma')) !== [];
        }
        $n = max(5, mb_strlen($k['raw']) - 2);
        return mb_strlen($k['raw']) >= 5 && mb_substr($t, 0, $n) === mb_substr($k['raw'], 0, $n);
    }

    /** Все ключи в словах текста. → номер слова текста → номер ключа, или null, если хоть один ключ не найден */
    public function cover(array $keys, array $tokens): ?array
    {
        $at = [];
        foreach ($keys as $ki => $k) {
            foreach ($tokens as $ti => $t) if (!isset($at[$ti]) && $this->same($k, $t)) { $at[$ti] = $ki; continue 2; }
            return null;
        }
        return $at;
    }

    /** Сколько необязательных ключей (действий) нашлось в словах текста. */
    public function count(array $keys, array $tokens): int
    {
        return count(array_filter($keys, function (array $k) use ($tokens) { foreach ($tokens as $t) if ($this->same($k, $t)) return true; return false; }));
    }

    /** Уточнение вида: признак перед совпавшим словом, которого нет среди ключей («первые зимние Олимпийские игры»). */
    public function narrow(array $at, array $tokens): int
    {
        $n = 0;
        foreach (array_keys($at) as $ti) {
            $p = $tokens[$ti - 1] ?? null;
            if ($p !== null && !isset($at[$ti - 1]) && in_array('ADJ', array_column($this->analyses($p), 'pos'), true)) $n++;
        }
        return $n;
    }
}
