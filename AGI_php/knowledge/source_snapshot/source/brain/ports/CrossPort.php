<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/knowledge/world/RitaCross.php';

/** Порт перекрёстных связей: понятие → его группы (семья смыслов, аналогия, омонимы) с соседями и кодами. */
final class CrossPort extends RitaPort
{
    public const NAME = 'cross';
    public const AREA = 'смыслы';
    public const ABOUT = 'перекрёстные связи: рамки смысла → классы → группы по правилам → классифицирующие коды; вердикты проверки и качество правил';
    public const IN = ['concept' => 'string'];
    public const SAMPLE = ['concept' => 'obj:erosion'];
    public const OUT = 'cross.groups';
    public const FILES = ['Rita/brain/knowledge/world/RitaCross.php', 'Rita/kb/99-brain-cross.sql', 'Rita/tools/cross.php', 'Rita/tools/cross.mjs', 'Rita/tests/rita-cross-links.test.mjs', 'Rita/docs/50-CROSS-LINKS.md'];

    protected function run(array $in): mixed { return ['groups' => (new RitaCross($this->ctx->mem, $this->ctx->world()))->of((string)$in['concept'])]; }
}
