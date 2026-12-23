<?php
declare(strict_types=1);

require_once __DIR__ . '/../language/understanding/RitaMorphAnalysis.php';

/**
 * Порт полного морфологического разбора: словоформа → лемма, часть речи, все граммемы с русскими названиями,
 * ударение; незнакомое слово — разбор по морфемам и аналогии парадигмы с пометкой guess и уверенностью.
 */
final class MorphPort extends RitaPort
{
    public const NAME = 'morph';
    public const AREA = '';
    public const ABOUT = '';
    public const IN = ['word' => 'string'];
    public const SAMPLE = ['word' => "\u{043F}\u{043E}\u{043B}\u{043A}\u{0430}\u{043C}\u{0438}"];
    public const OUT = 'morph.analysis';
    public const FILES = ['Rita/brain/language/understanding/RitaMorphAnalysis.php', 'Rita/brain/language/understanding/RitaMorphGuess.php', 'Rita/brain/language/understanding/RitaNormalize.php', 'Rita/kb/99-lang-word.sql', 'Rita/tests/rita-lang-word.test.mjs'];

    protected function run(array $in): mixed
    {
        return (new RitaMorphAnalysis($this->ctx->mem, $this->ctx->word()))->analyze((string)$in['word']);
    }
}
