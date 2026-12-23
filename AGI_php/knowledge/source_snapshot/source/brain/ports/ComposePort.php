<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/language/understanding/RitaCompose.php';

/** Порт исследования состава: что содержит составляющую, сравнение составов, похожие по составу. */
final class ComposePort extends RitaPort
{
    public const NAME = 'compose';
    public const AREA = 'исследование';
    public const ABOUT = 'база «в объёме»: составляющая → что её содержит (по роду, глубине, слою); сравнение составов — где расходятся и встречаются; похожие по составу';
    public const IN = ['ask' => 'string', 'a' => 'string', 'b' => '?string'];
    public const SAMPLE = ['ask' => 'compare', 'a' => 'obj:water', 'b' => 'obj:methane'];
    public const OUT = 'compose.result';
    public const USES = ['scale'];
    public const FILES = ['Rita/brain/language/understanding/RitaCompose.php', 'Rita/kb/99-brain-scale.sql#rita_compose_index', 'Rita/tools/compose.php', 'Rita/docs/39-COMPREHEND.md#14'];

    protected function run(array $in): mixed
    {
        $c = new RitaCompose($this->ctx->mem, $this->ctx->world());
        return match ((string)$in['ask']) {
            'containing' => ['ask' => 'containing', 'result' => $c->containing((string)$in['a'])],
            'similar' => ['ask' => 'similar', 'result' => $c->similar((string)$in['a'])],
            default => ['ask' => 'compare', 'result' => $c->compare((string)$in['a'], (string)($in['b'] ?? $in['a']))],
        };
    }
}
