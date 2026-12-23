<?php
declare(strict_types=1);

/** Порт понимания (RitaComprehend): решение просьбы — все решатели над конструкцией, самопроверка, выбор, объяснение, память ошибок. */
final class SolvePort extends RitaPort
{
    public const NAME = 'solve';
    public const AREA = 'понимание';
    public const ABOUT = 'решение просьбы — все решатели над конструкцией, самопроверка, выбор, объяснение, память ошибок';
    public const IN = ['text' => 'string'];
    public const SAMPLE = ['text' => 'Машина ехала 2 часа со скоростью 80 км/ч. Какое расстояние она проехала?'];
    public const OUT = 'comprehend.solution';
    public const USES = ['sentence', 'formula', 'problem', 'solver.algo', 'solver.mind'];
    public const FILES = ['Rita/brain/language/understanding/RitaComprehend.php', 'Rita/kb/99-brain-comprehend.sql', 'Rita/docs/39-COMPREHEND.md', 'Rita/tests/rita-comprehend.test.mjs'];

    protected function run(array $in): mixed { return $this->ctx->comprehend()->solve((string)$in['text']); }
}
