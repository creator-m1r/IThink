<?php
declare(strict_types=1);

/** Порт рефлексии: собеседник → карта человека по всей переписке. */
final class PersonMapPort extends RitaPort
{
    public const NAME = 'person';
    public const AREA = 'человек';
    public const ABOUT = 'рефлексия в свободное время: кто человек, когда приходит, что ему нужно, темы, стиль, понимание, ожидания';
    public const IN = ['session' => 'string'];
    public const SAMPLE = ['session' => 'port-sample'];
    public const OUT = 'person.map';
    public const FILES = ['Rita/brain/reasoning/RitaPersonMap.php', 'Rita/brain/language/understanding/RitaBoard.php', 'Rita/docs/39-COMPREHEND.md#11'];

    protected function run(array $in): mixed { return (new RitaPersonMap($this->ctx->mem, $this->ctx->world()))->reflect((string)$in['session']); }
}
