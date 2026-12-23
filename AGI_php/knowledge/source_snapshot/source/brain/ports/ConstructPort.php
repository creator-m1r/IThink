<?php
declare(strict_types=1);

/** Порт понимания (RitaComprehend): конструкция текста — назначение каждого слова, дерево, сущности, величины, связи, подпись без чисел. */
final class ConstructPort extends RitaPort
{
    public const NAME = 'construct';
    public const AREA = 'понимание';
    public const ABOUT = 'конструкция текста — назначение каждого слова, дерево, сущности, величины, связи, подпись без чисел';
    public const IN = ['text' => 'string'];
    public const SAMPLE = ['text' => 'Машина ехала 2 часа со скоростью 80 км/ч.'];
    public const OUT = 'comprehend.construct';
    public const USES = ['sentence', 'formula', 'problem', 'solver.algo', 'solver.mind'];
    public const FILES = ['Rita/brain/language/understanding/RitaComprehend.php', 'Rita/kb/99-brain-comprehend.sql', 'Rita/docs/39-COMPREHEND.md', 'Rita/tests/rita-comprehend.test.mjs'];

    protected function run(array $in): mixed { return $this->ctx->comprehend()->construct((string)$in['text']); }
}
