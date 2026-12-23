<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/learning/RitaStage.php';

/** Порт песочницы учителя: что картина мира знает о слове, запись понятий и правил, проверка, перенос. */
final class StagePort extends RitaPort
{
    public const NAME = 'stage';
    public const AREA = 'учителя';
    public const ABOUT = 'песочница учителя: Алиса пишет понятия, определения, связи и правила отдельно от картины мира; проверка и перенос';
    public const IN = ['ask' => 'string', 'name' => '?string', 'data' => '?array'];
    public const SAMPLE = ['ask' => 'context', 'name' => 'алгоритм'];
    public const OUT = 'stage.result';
    public const FILES = ['Rita/brain/learning/RitaStage.php', 'Rita/brain/learning/RitaTeacherCheck.php', 'Rita/tests/rita-teacher-check.test.mjs', 'Rita/kb/99-brain-stage.sql', 'Rita/tools/stage.php', 'Rita/tools/alice-stage.mjs', 'Rita/tools/alice-stage-plan.json', 'Rita/docs/45-TEACHER-STAGE.md'];

    protected function run(array $in): mixed
    {
        $s = new RitaStage($this->ctx->mem);
        return ['ask' => (string)$in['ask'], 'result' => match ((string)$in['ask']) {
            'context' => $s->context((string)($in['name'] ?? '')),
            'put-concept' => $s->putConcept((array)($in['data'] ?? [])),
            'put-rule' => $s->putRule((array)($in['data'] ?? [])),
            'review' => $s->review(),
            default => $s->summary(),
        }];
    }
}
