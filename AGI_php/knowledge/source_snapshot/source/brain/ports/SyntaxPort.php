<?php
declare(strict_types=1);

/** Порт правил восприятия: чтения слов → дерево связей по rita_syntax_rule. */
final class SyntaxPort extends RitaPort
{
    public const NAME = 'syntax';
    public const AREA = 'восприятие';
    public const ABOUT = 'правила восприятия: у каждого слова главное слово и вид связи (согласование, управление, примыкание), несвязанное — в мере';
    public const IN = ['readings' => 'array', 'dashes' => '?array', 'names' => '?array'];
    public const SAMPLE = ['readings' => [['word' => 'мягкое', 'lemma' => 'мягкий', 'pos' => 'ADJ', 'gram' => ['nom_sg_n']], ['word' => 'сиденье', 'lemma' => 'сиденье', 'pos' => 'NOUN', 'gram' => ['nom_sg']]]];
    public const OUT = 'syntax.tree';
    public const USES = ['word'];
    public const FILES = ['Rita/brain/language/understanding/RitaSyntax.php', 'Rita/kb/99-brain-syntax.sql', 'Rita/docs/39-COMPREHEND.md#2'];

    protected function run(array $in): mixed { return $this->ctx->sentence()->syntax()->tree((array)$in['readings'], (array)($in['dashes'] ?? []), (array)($in['names'] ?? [])); }
}
