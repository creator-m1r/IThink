<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/language/speech/RitaAnswer.php';

/**
 * Порт богатого ответа: результат мышления → rita-answer/1 (Rita/ai-engineer/36 §4; подорожка Ф9-L4, задача f9-4-1).
 *
 * Собирает документ из блоков (текст, список, таблица, график, формула, 3D-модель, код, источники, свёрнутый ход
 * мысли) по результату цикла мышления. Сборщик — RitaAnswer; вид блока, порядок и обязательные поля — данные
 * rita_answer_block (Rita/kb/99-lang-answer.sql). Порт нужен, чтобы страница /rita, МИР 4D, MCP и голос получали
 * ответ документом через общий стык, а не звали сборщик напрямую. Область и назначение — из контракта (данные),
 * в PHP им места нет.
 */
final class AnswerPort extends RitaPort
{
    public const NAME = 'answer';
    public const AREA = '';
    public const ABOUT = '';
    public const IN = ['think' => 'array', 'forms' => '?array'];
    public const OUT = 'rita-answer';
    public const SAMPLE = ['think' => [
        'reply' => '12 x 7 = 84.',
        'query' => 'math',
        'move' => 'answer',
        'act' => 'question_wh',
        'competence' => 'math',
        'claims' => [['kind' => 'math_result', 'status' => 'known', 'proof' => ['solver.mind:expr']]],
        'plan' => [['kind' => 'math_result', 'text' => '12 x 7 = 84']],
        'solution' => ['ok' => true, 'answer' => '12 x 7 = 84', 'steps' => ['12 x 7 = 84'],
            'tried' => [['id' => 'mind:expr', 'ok' => true, 'used' => 2, 'answer' => '12 x 7 = 84'],
                ['id' => 'mind:word', 'ok' => false, 'used' => 1, 'answer' => ''],]],
        'trace' => [['stage' => 'perceive', 'algo' => 'perceive.units@1', 'outcome' => '3 units'],
            ['stage' => 'solve', 'algo' => 'solve.expr@1', 'outcome' => '12 x 7 = 84'],],
    ]];
    public const USES = [];
    public const FILES = [
        'Rita/brain/language/speech/RitaAnswer.php', 'Rita/brain/language/speech/RitaAnswerBlocks.php',
        'Rita/brain/language/speech/RitaAnswerForm.php', 'Rita/brain/language/speech/RitaAnswerVoice.php',
        'Rita/brain/language/speech/RitaAnswerVsLlm.php',
        'Rita/kb/99-lang-answer.sql', 'Rita/contracts/rita-answer.json', 'Rita/tests/rita-answer.test.mjs',
        'Rita/exam/answer-vs-llm.json',
        'Rita/ai-engineer/36-LANGUAGE-BY-RULES-AND-RICH-ANSWERS.md',
    ];

    /** Паспорт: область и назначение берутся из контракта (JSON — данные), потому что в PHP им места нет. */
    public static function passport(): array
    {
        $p = parent::passport();
        $file = dirname(__DIR__, 3) . '/Rita/contracts/rita-answer.json';
        $c = is_file($file) ? json_decode((string)file_get_contents($file), true) : null;
        if (is_array($c)) { $p['area'] = (string)($c['area'] ?? ''); $p['about'] = (string)($c['about'] ?? ''); }
        return $p;
    }

    /** Результат мышления и (необязательно) список видов блоков → rita-answer/1. */
    protected function run(array $in): mixed
    {
        $opts = [];
        if (array_key_exists('forms', $in) && is_array($in['forms'])) $opts['forms'] = $in['forms'];
        return (new RitaAnswer($this->ctx->mem))->build((array)($in['think'] ?? []), $opts);
    }
}
