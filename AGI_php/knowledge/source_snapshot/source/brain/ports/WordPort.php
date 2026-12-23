<?php
declare(strict_types=1);

/** Порт морфологического ядра: словоформа → разборы (лемма, часть речи, граммема). */
final class WordPort extends RitaPort
{
    public const NAME = 'word';
    public const AREA = 'восприятие';
    public const ABOUT = 'морфологическое ядро: основа + окончание → лемма, часть речи, граммемы; беглая гласная предлога, причастия; словарь — главная копия в базе, рабочая в PHP; обратно — лемма + граммема → форма (inflect)';
    public const IN = ['word' => 'string', 'lemma' => '?string', 'gram' => '?string'];
    public const SAMPLE = ['word' => 'скамейку'];
    public const OUT = 'word.analysis';
    public const FILES = ['Rita/brain/knowledge/lexicon/RitaWord.php', 'Rita/kb/13-lexicon.sql', 'Rita/lex', 'Rita/tests/rita-grammar.test.mjs'];

    // С леммой и граммемой — образование формы (D-608m): {lemma: «знать», gram: «2p»} → «знаете»; нет формы — null.
    protected function run(array $in): mixed
    {
        if (isset($in['lemma'], $in['gram']) && (string)$in['lemma'] !== '') return ['form' => $this->ctx->word()->inflect((string)$in['lemma'], (string)$in['gram'])];
        return $this->ctx->word()->analyze((string)($in['word'] ?? ''));
    }
}
