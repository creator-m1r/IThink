<?php
declare(strict_types=1);

/** Порт понимания (RitaComprehend): части-намерения сообщения по устройству (comprehend.part) — ритуал, задача, условие, вопрос, просьба, повествование. */
final class SegmentsPort extends RitaPort
{
    public const NAME = 'segments';
    public const AREA = 'понимание';
    public const ABOUT = 'части-намерения сообщения по устройству (comprehend.part) — ритуал, задача, условие, вопрос, просьба, повествование';
    public const IN = ['parts' => 'array'];
    public const SAMPLE = ['parts' => ['Привет!', 'У Маши было 5 яблок.', 'Сколько яблок у Маши?']];
    public const OUT = 'comprehend.segments';
    public const USES = ['sentence', 'formula', 'problem', 'solver.algo', 'solver.mind'];
    public const FILES = ['Rita/brain/language/understanding/RitaComprehend.php', 'Rita/kb/99-brain-comprehend.sql', 'Rita/docs/39-COMPREHEND.md', 'Rita/tests/rita-comprehend.test.mjs'];

    protected function run(array $in): mixed { return $this->ctx->comprehend()->segments((array)$in['parts']); }
}
