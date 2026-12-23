<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/knowledge/weights/RitaMask.php';

/** Порт скрытой роли: понятие и связь → догадки о скрытом значении с голосами (род, похожие понятия). */
final class MaskPort extends RitaPort
{
    public const NAME = 'mask';
    public const AREA = 'предобучение';
    public const ABOUT = 'предобучение «предскажи скрытую роль»: догадки о значении связи по родам и похожим понятиям, мера на отложенных строках, обучение весов осей';
    public const IN = ['concept' => 'string', 'rel' => 'string'];
    public const SAMPLE = ['concept' => 'obj:cat', 'rel' => 'has_part'];
    public const OUT = 'mask.guess';
    public const FILES = ['Rita/brain/knowledge/weights/RitaMask.php', 'Rita/brain/knowledge/weights/RitaLearnStep.php', 'Rita/tools/mask.php', 'Rita/tests/rita-mask.test.mjs', 'Rita/docs/51-ENTITY-MODEL.md'];

    protected function run(array $in): mixed
    {
        $w = $this->ctx->world();
        return ['guess' => array_slice((new RitaMask($this->ctx->mem, $w, new RitaVector($this->ctx->mem, $w)))->predict((string)$in['concept'], (string)$in['rel']), 0, 10)];
    }
}
