<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/knowledge/world/RitaAspect.php';

/** Порт сторон явления: понятие → сущность и среды с доводами, род для ответа. */
final class AspectPort extends RitaPort
{
    public const NAME = 'aspect';
    public const AREA = 'стороны явления';
    public const ABOUT = 'предметная сущность явления (физическое, химическое…) и среды, где оно бывает (природа, техника…), — слой поверх дерева родов';
    public const IN = ['concept' => 'string'];
    public const SAMPLE = ['concept' => 'obj:electricity'];
    public const OUT = 'aspect.sides';
    public const FILES = ['Rita/brain/knowledge/world/RitaAspect.php', 'Rita/kb/99-brain-aspect.sql', 'Rita/tools/aspect.php', 'Rita/tests/rita-aspect.test.mjs', 'Rita/docs/53-ASPECTS.md'];

    protected function run(array $in): mixed
    {
        $w = $this->ctx->world();
        $a = new RitaAspect($this->ctx->mem, $w);
        $c = (string)$in['concept'];
        return ['sides' => $a->of($c), 'essence' => $a->essence($c), 'genus' => $a->shownGenus($c, (string)($w->genus($c) ?? ''))];
    }
}
