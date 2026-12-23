<?php
declare(strict_types=1);

/** Порт мышления: реплика собеседника → ответ (весь цикл RitaThink). */
final class ThinkPort extends RitaPort
{
    public const NAME = 'think';
    public const AREA = 'мышление';
    public const ABOUT = 'цикл мышления: намерения, разбор, вопрос к картине мира, решение, порождение ответа, след, опыт';
    public const IN = ['session' => 'string', 'text' => 'string', 'opts' => '?array'];
    public const SAMPLE = ['session' => 'port-sample', 'text' => 'Сколько будет 2 плюс 3?', 'opts' => ['now' => '12:00']];
    public const OUT = 'think.reply';
    public const USES = ['sentence', 'segments', 'solve', 'construct', 'scale', 'person'];
    public const FILES = ['Rita/brain/core/think/RitaThink.php', 'Rita/docs/20-PHP-BRAIN.md', 'Rita/tests/rita-brain.test.mjs'];

    protected function run(array $in): mixed { return $this->ctx->think()->think((string)$in['session'], (string)$in['text'], (array)($in['opts'] ?? [])); }
}
