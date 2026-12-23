<?php
declare(strict_types=1);

/** Порт самообучения: термин (леммы, главное слово) → определение, которое Рита вычитала в тексте сама. */
final class LearnPort extends RitaPort
{
    public const NAME = 'learn';
    public const AREA = 'обучение';
    public const ABOUT = 'самообучение: конструкции предложений и строки связи слов, выведенные Ритой из текстов по методике learn.*, и знания, разобранные ими';
    public const IN = ['lemmas' => 'string', 'head' => '?string'];
    public const SAMPLE = ['lemmas' => 'функция', 'head' => 'функция'];
    public const OUT = 'learn.definition';
    public const USES = ['sentence', 'syntax'];
    public const FILES = ['Rita/brain/learning/RitaSelfLearn.php', 'Rita/tools/self-learn.php', 'Rita/kb/99-brain-selflearn.sql', 'Rita/docs/43-SELF-LEARNING.md', 'Rita/tests/rita-self-learn.test.mjs'];

    protected function run(array $in): mixed { return RitaSelfLearn::lookup($this->ctx->mem, (string)$in['lemmas'], isset($in['head']) ? (string)$in['head'] : null); }
}
