<?php
declare(strict_types=1);

/** Порт слоёв масштаба: сущность и слой контекста → контейнер сущности в этом слое. */
final class ScalePort extends RitaPort
{
    public const NAME = 'scale';
    public const AREA = 'картина мира';
    public const ABOUT = 'контейнер сущности по слоям масштаба (атомы, микромир, человек, планета, космос); своё знание слоя у каждой сущности';
    public const IN = ['concept' => 'string', 'context' => '?string', 'deep' => '?bool'];
    public const SAMPLE = ['concept' => 'obj:water', 'context' => 'human'];
    public const OUT = 'scale.view';
    public const FILES = ['Rita/brain/language/understanding/RitaScale.php', 'Rita/kb/99-brain-scale.sql', 'Rita/docs/39-COMPREHEND.md#13'];

    protected function run(array $in): mixed { return (new RitaScale($this->ctx->mem, $this->ctx->world(), $this->ctx->word()))->view((string)$in['concept'], (string)($in['context'] ?? RitaScale::DEFAULT), (bool)($in['deep'] ?? false)); }
}
