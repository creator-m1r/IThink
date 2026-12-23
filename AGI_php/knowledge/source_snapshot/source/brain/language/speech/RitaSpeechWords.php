<?php
declare(strict_types=1);

/**
 * Слова разговора из лемм по правилам словообразования (86-TALK-RULES, раздел 8): форма = приставка + корень +
 * суффикс + окончание парадигмы. Приставка и суффикс берутся из rita_affix, корень — из rita_root, окончание — из
 * rita_ending по паре (парадигма, граммема), правило роли — из rita_speech_form. Темы в падеже — через RitaWord.
 *
 * Подстановки в тексте роли: {form:<роль>} — собранное слово, {topic:<падеж>} — тема в нужном падеже (nom, gen, dat,
 * acc, ins, prep или полная граммема nom_pl), {topic} — тема как названа. Нет темы или словаря — остаётся как было,
 * чтобы разговор не обрывался.
 */
final class RitaSpeechWords
{
    private ?RitaWord $word = null;

    public function __construct(private RitaMemory $mem) {}

    /** Слово роли по правилу формы и номеру хода (без повторов подряд). */
    public function role(string $role, int $turn): ?string
    {
        $rows = $this->mem->rows('SELECT prefix, root, suffix, paradigm, gram FROM rita_speech_form WHERE role = ? ORDER BY n', [$role]);
        if ($rows === []) return null;
        $r = $rows[$turn % count($rows)];
        $gram = (string)$r['gram'];
        $ending = '';
        if ($gram !== '') {
            $e = $this->mem->value('SELECT ending FROM rita_ending WHERE paradigm = ? AND gram = ?', [(string)$r['paradigm'], $gram]);
            if ($e === null) return null;
            $ending = (string)$e;
        }
        $cut = static fn(string $a): string => trim($a, '-');
        $form = $cut((string)$r['prefix']) . $cut((string)$r['root']) . $cut((string)$r['suffix']) . $ending;
        return $form === '' ? null : $form;
    }

    /** Тема в падеже: склоняется последнее слово, остальные остаются как названы. */
    public function topic(string $topic, string $gram): string
    {
        $topic = trim($topic);
        if ($topic === '') return '';
        if (!str_contains($gram, '_')) $gram .= '_sg';
        $parts = preg_split('/\s+/u', $topic) ?: [$topic];
        $last = (string)array_pop($parts);
        $last = $this->lemmaOf($last) ?? $last;
        $form = $this->inflect($last, $gram);
        $parts[] = $form ?? $last;
        return implode(' ', $parts);
    }

    /** Подстановки роли: {form:…}, {topic:падеж}, {topic}. */
    public function expand(string $text, ?string $topic, int $turn): string
    {
        $cap = str_starts_with(ltrim($text), '{');
        $text = (string)preg_replace_callback('/\{form:([a-z_]+)\}/', function (array $m) use ($turn): string {
            return (string)$this->role($m[1], $turn);
        }, $text);
        $text = (string)preg_replace_callback('/\{topic:([a-z_]+)\}/u', function (array $m) use ($topic): string {
            return $topic === null ? '' : $this->topic($topic, $m[1]);
        }, $text);
        $text = str_replace('{topic}', (string)$topic, $text);
        $text = trim((string)preg_replace('/\s+/u', ' ', $text));
        return $cap && $text !== '' ? mb_strtoupper(mb_substr($text, 0, 1)) . mb_substr($text, 1) : $text;
    }

    private function lemmaOf(string $word): ?string
    {
        if ($this->word === null) $this->word = new RitaWord($this->mem);
        foreach ($this->word->analyze(mb_strtolower($word)) as $a) {
            if (($a['pos'] ?? '') === 'NOUN') return (string)$a['lemma'];
        }
        return null;
    }

    private function inflect(string $word, string $gram): ?string
    {
        if ($this->word === null) $this->word = new RitaWord($this->mem);
        return $this->word->inflect(mb_strtolower($word), $gram);
    }
}
