<?php
declare(strict_types=1);

/** Порт модели задачи о величинах: условие и вопрос → данные, искомое, этапы (RitaProblem). */
final class ProblemPort extends RitaPort
{
    public const NAME = 'problem';
    public const AREA = 'решатели';
    public const ABOUT = 'модель задачи: величины — понятия картины мира, значения в СИ, этапы, искомое; путь по сети законов';
    public const IN = ['text' => 'string'];
    public const SAMPLE = ['text' => 'Машина ехала 2 часа со скоростью 80 км/ч. Какое расстояние она проехала?'];
    public const OUT = 'problem.model';
    public const USES = ['word'];
    public const FILES = ['Rita/brain/reasoning/RitaProblem.php', 'Rita/kb/world/94-quantities-time.sql', 'Rita/docs/36-RESEARCH.md'];

    protected function run(array $in): mixed
    {
        $m = (new RitaProblem($this->ctx->mem))->useWord($this->ctx->word())->model((string)$in['text']);
        return $m === null ? null : $m;
    }

    public function call(array $in): mixed
    {
        $out = $this->run($in);
        return $out === null ? null : RitaContract::guard(self::OUT, $out);
    }
}
