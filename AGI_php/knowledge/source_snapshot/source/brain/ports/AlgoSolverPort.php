<?php
declare(strict_types=1);

/** Порт решателя рамок задач (RitaMathAlgo): текст → решение или null (вид не узнан). */
final class AlgoSolverPort extends RitaPort
{
    public const NAME = 'solver.algo';
    public const AREA = 'решатели';
    public const ABOUT = 'рамки задач rita_math_frame: распознавание, классификация, алгоритм, объяснение';
    public const IN = ['text' => 'string'];
    public const SAMPLE = ['text' => 'Найди площадь прямоугольника со сторонами 4 и 7'];
    public const OUT = 'solver.result';
    public const USES = ['word'];
    public const FILES = ['Rita/brain/competences/math/RitaMathAlgo.php', 'Rita/kb/99-brain-mathalgo.sql', 'Rita/tests/rita-math-algo.test.mjs'];

    private ?RitaMathAlgo $algo = null;

    protected function run(array $in): mixed
    {
        $algo = ($this->algo ??= (new RitaMathAlgo($this->ctx->mem, new RitaTrace()))->useWord($this->ctx->word()));
        if (($in['op'] ?? null) === 'wants_why') return $algo->wantsWhy((string)$in['text']);
        return $algo->solve((string)$in['text']);
    }

    public function call(array $in): mixed { $o = $this->run($in); return $o === null ? null : RitaContract::guard(self::OUT, $o); }
}
