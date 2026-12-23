<?php
declare(strict_types=1);

require_once __DIR__ . '/../competences/math/formal/RitaFormal.php';

/** Порт формальной математики (RitaFormal): текст → решение с доказательством или null (не её вид). */
final class FormalSolverPort extends RitaPort
{
    public const NAME = 'solver.formal';
    public const AREA = 'решатели';
    public const ABOUT = 'точный аппарат: утверждения, логика, матрицы, числа; исход — доказано, опровергнуто или открыто';
    public const IN = ['text' => 'string'];
    public const SAMPLE = ['text' => 'Верно ли, что (a+b)^2 = a^2 + 2ab + b^2?'];
    public const OUT = 'solver.result';
    public const USES = [];
    public const FILES = ['Rita/brain/competences/math/formal/RitaFormal.php', 'Rita/kb/99-brain-mathformal.sql', 'Rita/tests/rita-math-formal.test.mjs'];

    private ?RitaFormal $f = null;

    protected function run(array $in): mixed { return ($this->f ??= new RitaFormal($this->ctx->mem))->solve((string)$in['text'], (bool)($in['late'] ?? false)); }

    public function call(array $in): mixed { $o = $this->run($in); return $o === null ? null : RitaContract::guard(self::OUT, $o); }
}
