<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/competences/code/src/RitaCode.php';
require_once dirname(__DIR__) . '/competences/code/src/RitaCodeCipher.php';
require_once dirname(__DIR__) . '/competences/modeling/RitaSceneCipher.php';

/**
 * Порт компетенции «Программирование» (Rita/docs/48-COMPETENCES.md): просьба о программе → понимание, план с причинами,
 * проект на Python, JavaScript или PHP в песочнице с проверкой. Область памяти навыка — таблицы rc_code_*.
 */
final class CodePort extends RitaPort
{
    public const NAME = 'code';
    public const AREA = 'компетенции';
    public const ABOUT = 'программирование: просьба → сущности, план с причинами, проект на языке из записи сущностей, синтаксис и тесты, опыт по сущностям';
    public const IN = ['ask' => 'string', 'text' => '?string', 'lang' => '?string'];
    public const SAMPLE = ['ask' => 'think', 'text' => 'учёт книг: название, автор, год; поиск'];
    public const OUT = 'code.result';
    public const FILES = ['Rita/brain/core/RitaCompetence.php', 'Rita/kb/99-brain-competence.sql', 'Rita/brain/competences/code/src', 'Rita/brain/competences/code/kb',
        'Rita/brain/competences/code/README.md', 'Rita/tools/code.php', 'Rita/kb/99-code-cipher.sql', 'Rita/tests/rita-code.test.mjs', 'Rita/tests/rita-code-talk.test.mjs', 'Rita/docs/48-COMPETENCES.md'];

    protected function run(array $in): mixed
    {
        $code = new RitaCode($this->ctx->mem);
        $text = (string)($in['text'] ?? '');
        $lang = isset($in['lang']) ? (string)$in['lang'] : null;
        return ['ask' => (string)$in['ask'], 'result' => match ((string)$in['ask']) {
            'make' => $code->make($text, $lang),
            'cipher' => (new RitaCodeCipher($code))->run($text),
            'scene' => (new RitaSceneCipher($this->ctx->mem))->run($text),
            'skills' => $code->skills(),
            'show' => $code->show($text, $lang ?? 'python'),
            'competences' => RitaCompetence::all($this->ctx->mem),
            default => (static function () use ($code, $text, $lang) {
                $t = $code->think($text, $lang);
                return ['understood' => $t['understood'], 'plan' => RitaCode::planView($t['plan'])];
            })(),
        }];
    }
}
