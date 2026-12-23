<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/perception/RitaSee.php';

/**
 * Порт зрения (D-522m): сцена rita-vision-scene/1 (предметы с признаками формы и цвета, отношения) → понятия мышления
 * (форма, цвет, величина, на что похоже) через RitaSee и таблицы данных see.*. Сцену из картинки строит код Риты,
 * написанный по шифру (Rita/learn/see), — так же, как в браузере rita-see.mjs.
 */
final class SeePort extends RitaPort
{
    public const NAME = 'see';
    public const AREA = 'восприятие';
    public const ABOUT = 'зрение: сцена (предметы с признаками) → форма, цвет, величина, отношения словами картины мира';
    public const IN = ['scene' => 'array'];
    public const SAMPLE = ['scene' => ['objects' => [['id' => 'o1', 'aspect' => 1, 'extent' => 0.78, 'circularity' => 0.9, 'convexity' => 1, 'elongation' => 1, 'corners' => 0, 'holes' => 0, 'symmetry' => 0.95, 'share' => 20, 'color' => ['h' => 0, 's' => 90, 'v' => 90]]], 'relations' => []]];
    public const OUT = '';
    public const FILES = ['Rita/brain/perception/RitaSee.php', 'Rita/kb/92-brain-vision.sql', 'Rita/learn/see'];

    protected function run(array $in): mixed
    {
        $mem = $this->ctx->mem;
        return (new RitaSee($mem, $this->ctx->world(), new RitaBranch($mem, new RitaTrace()), new RitaTrace()))->understand((array)$in['scene']);
    }
}
