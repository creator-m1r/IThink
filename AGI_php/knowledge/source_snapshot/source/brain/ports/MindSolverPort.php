<?php
declare(strict_types=1);

/** Порт разбора задач о предметах, выражений и уравнений (RitaMathMind): текст → решение или null. */
final class MindSolverPort extends RitaPort
{
    public const NAME = 'solver.mind';
    public const AREA = 'решатели';
    public const ABOUT = 'арифметика словами, уравнения (табличный решатель), задачи о предметах с опорой на картину мира';
    public const IN = ['text' => 'string'];
    public const SAMPLE = ['text' => 'У Маши было 5 яблок, она отдала 2. Сколько осталось?'];
    public const OUT = 'solver.result';
    public const USES = ['word'];
    public const FILES = ['Rita/brain/competences/math/RitaMathMind.php', 'Rita/brain/competences/math/RitaEquation.php', 'Rita/kb/97-brain-math.sql', 'Rita/tests/rita-math.test.mjs'];

    protected function run(array $in): mixed
    {
        if (($in['op'] ?? null) === 'tokens') return RitaMathMind::tokens((string)$in['text']);
        $t = (string)$in['text'];
        return RitaMathMind::looks($t) ? (new RitaMathMind($this->ctx->mem, $this->ctx->word(), $this->ctx->world(), new RitaTrace()))->solve($t) : null;
    }

    public function call(array $in): mixed { $o = $this->run($in); return $o === null ? null : RitaContract::guard(self::OUT, $o); }
}
