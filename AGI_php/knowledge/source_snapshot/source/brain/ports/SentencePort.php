<?php
declare(strict_types=1);

/** Порт разбора предложения: текст → ситуация (чтения, группы, роли, дерево связей). */
final class SentencePort extends RitaPort
{
    public const NAME = 'sentence';
    public const AREA = 'восприятие';
    public const ABOUT = 'предложение: чтения слов по смыслу и предлогу, именные группы, роли по управлению, связка, вопрос, дерево связей';
    public const IN = ['text' => 'string'];
    public const SAMPLE = ['text' => 'Машина ехала 2 часа со скоростью 80 км/ч.'];
    public const OUT = 'sentence.situation';
    public const USES = ['word', 'syntax'];
    public const FILES = ['Rita/brain/language/understanding/RitaSentence.php', 'Rita/brain/perception/RitaPerceive.php', 'Rita/kb/81-brain-language.sql', 'Rita/tests/rita-brain.test.mjs'];

    protected function run(array $in): mixed { return $this->ctx->sentence()->understand((new RitaPerceive())->units((string)$in['text'])); }
}
