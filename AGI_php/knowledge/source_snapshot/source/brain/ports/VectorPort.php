<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/knowledge/weights/RitaVector.php';

/** Порт вектора сущности: понятие → самые похожие понятия с общими значениями по названным осям. */
final class VectorPort extends RitaPort
{
    public const NAME = 'vector';
    public const AREA = 'сходство';
    public const ABOUT = 'вектор сущности с названными осями (роды, классы, рамка, связи, слой) и сходство по значимым общим значениям';
    public const IN = ['concept' => 'string', 'top' => '?int'];
    public const SAMPLE = ['concept' => 'obj:cat', 'top' => 3];
    public const OUT = 'vector.similar';
    public const FILES = ['Rita/brain/knowledge/weights/RitaVector.php', 'Rita/kb/99-brain-vector.sql', 'Rita/tools/vector.php', 'Rita/tests/rita-vector.test.mjs', 'Rita/docs/51-ENTITY-MODEL.md'];

    protected function run(array $in): mixed
    {
        return ['similar' => (new RitaVector($this->ctx->mem, $this->ctx->world()))->similar((string)$in['concept'], (int)($in['top'] ?? 0))];
    }
}
