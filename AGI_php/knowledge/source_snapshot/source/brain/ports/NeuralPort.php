<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/neural/RitaNeural.php';

/** Порт нейросетевого слоя: назначение и запрос → гипотезы со статусом hypothesis и вердиктом ядра (D-297r). */
final class NeuralPort extends RitaPort
{
    public const NAME = 'neural';
    public const AREA = 'нейросетевой слой';
    public const ABOUT = 'советчик ядра: гипотезы о намерении, опечатке, роли, факте, формулировке; ядро проверяет каждую, в знания слой не пишет';
    public const IN = ['purpose' => 'string', 'request' => 'array'];
    public const SAMPLE = ['purpose' => 'typo', 'request' => ['word' => 'кошька']];
    public const OUT = 'neural.result';
    public const FILES = ['Rita/brain/neural/RitaNeural.php', 'Rita/brain/neural/RitaNeuralSource.php', 'Rita/brain/neural/RitaNeuralCheck.php', 'Rita/kb/99-brain-neural.sql', 'Rita/tests/rita-neural.test.mjs', 'Rita/brain/neural/README.md'];

    protected function run(array $in): mixed
    {
        return (new RitaNeural($this->ctx->mem, $this->ctx->word(), $this->ctx->world()))->ask((string)$in['purpose'], (array)$in['request']);
    }
}
