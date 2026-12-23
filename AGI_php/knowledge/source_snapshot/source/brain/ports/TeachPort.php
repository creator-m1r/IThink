<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/core/think/RitaThink.php';

/** Порт обучения: реплика человека и состояние урока → ответ учителя (карта знаний, курс, урок, вопрос, проверка ответа). */
final class TeachPort extends RitaPort
{
    public const NAME = 'teach';
    public const AREA = 'обучение';
    public const ABOUT = 'Рита учит человека из своей памяти: карта наук, курс по области, урок частями, пример решателя, вопросы ученику и проверка ответа';
    public const IN = ['text' => 'string', 'state' => '?array'];
    public const SAMPLE = ['text' => 'Какие науки ты знаешь?'];
    public const OUT = 'teach.result';
    public const FILES = ['Rita/brain/learning/RitaTeach.php', 'Rita/kb/99-brain-teach.sql', 'Rita/tests/rita-teach.test.mjs', 'Rita/docs/49-TEACHING.md'];

    protected function run(array $in): mixed
    {
        $mem = $this->ctx->mem;
        $solve = fn(string $task): string => (string)((new RitaThink($mem, null))->think('teach:solve', $task)['reply'] ?? '');
        return (new RitaTeach($mem, $this->ctx->word(), $this->ctx->world(), $this->ctx->sentence(), $solve))->handle((string)$in['text'], $in['state'] ?? null)
            ?? ['reply' => '', 'state' => null, 'kind' => 'none'];
    }
}
