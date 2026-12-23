<?php
declare(strict_types=1);

/** Порт конструкции реплики: текст → rita-utterance/1 (о ком, вид вопроса, варианты, предпосылки со сверкой). */
final class UtterancePort extends RitaPort
{
    public const NAME = 'utterance';
    public const AREA = 'понимание';
    public const ABOUT = 'конструкция любой реплики: о ком, вид вопроса (выбор из двух, да-нет, устройство, способность, обещание, время), фокус, предпосылки по картине мира';
    public const IN = ['text' => 'string', 'person' => '?string', 'last_query' => '?string'];
    public const SAMPLE = ['text' => 'Почему восьмёрка зелёного цвета?'];
    public const OUT = 'utterance.construct';
    public const USES = ['sentence'];
    public const FILES = ['Rita/brain/language/speech/RitaUtterance.php', 'Rita/kb/99-brain-utterance.sql', 'Rita/docs/41-HANDOFF-COMPREHEND.md#10', 'Rita/tests/rita-utterance.test.mjs'];

    protected function run(array $in): mixed
    {
        $sit = $this->ctx->port('sentence')->call(['text' => (string)$in['text']]);
        // Слово без значения, но с контейнером того же имени («восьмёрка») — понятие картины мира, как при связывании в RitaThink.
        $w = $this->ctx->world();
        foreach ($sit['nps'] as &$np) {
            if (is_string($np['concept'] ?? null) && str_starts_with($np['concept'], 'lex:') && ($c = $w->findByName((string)$np['head'], [])) !== null) $np['concept'] = $c;
            if (($np['concept'] ?? null) === 'ptr:addressee') $np['concept'] = RitaUtterance::SELF;
        }
        unset($np);
        return (new RitaUtterance($this->ctx->mem, $w, new RitaBranch($this->ctx->mem, new RitaTrace())))->build($sit, (string)$in['text'], ['person' => $in['person'] ?? null, 'last_query' => $in['last_query'] ?? null]);
    }
}
