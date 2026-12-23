<?php
declare(strict_types=1);

/** Порт понимания (RitaComprehend): намерение реплики — оболочка просьбы, суть, глагол намерения, вид, исправления. */
final class IntentPort extends RitaPort
{
    public const NAME = 'intent';
    public const AREA = 'понимание';
    public const ABOUT = 'намерение реплики — оболочка просьбы, суть, глагол намерения, вид, исправления';
    public const IN = ['text' => 'string'];
    public const SAMPLE = ['text' => 'Слушай, а можешь посчитать, сколько будет 2 плюс 3?'];
    public const OUT = 'comprehend.intent';
    public const USES = ['sentence', 'formula', 'problem', 'solver.algo', 'solver.mind'];
    public const FILES = ['Rita/brain/language/understanding/RitaComprehend.php', 'Rita/kb/99-brain-comprehend.sql', 'Rita/docs/39-COMPREHEND.md', 'Rita/tests/rita-comprehend.test.mjs'];

    protected function run(array $in): mixed { return $this->ctx->comprehend()->intent((string)$in['text']); }
}
