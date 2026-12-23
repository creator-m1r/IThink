<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaDialogueRuleMatcher.php';

/** Предварительный мост от адаптированного разбора к просмотру смысловых правил документа 88. */
final class RitaDialogueFactProjector
{
    public function __construct(private RitaMemory $mem) {}

    /** Один набор признаков на фрагмент; наследование между фрагментами не выполняется. */
    public function preview(array $document): array
    {
        if (($document['format'] ?? null) !== 'rita-dialogue-semantics/1' || !is_array($document['utterances'] ?? null)) {
            return ['mode' => 'preview', 'utterances' => [], 'errors' => ['invalid_document']];
        }
        $matcher = new RitaDialogueRuleMatcher($this->mem);
        $out = [];
        foreach ($document['utterances'] as $index => $utterance) {
            if (!is_array($utterance)) { $out[] = ['index' => $index, 'facts' => [], 'provenance' => [], 'errors' => ['invalid_utterance']]; continue; }
            $facts = []; $provenance = [];
            $span = $utterance['span'] ?? null;
            if (!is_array($span) || count($span) !== 2 || !is_int($span[0]) || !is_int($span[1]) || $span[0] < 0 || $span[1] <= $span[0]) {
                $out[] = ['index' => $index, 'facts' => [], 'provenance' => [], 'errors' => ['unresolved_span']];
                continue;
            }
            $intent = $utterance['intent'] ?? null;
            if (in_array($intent, ['question', 'statement', 'request'], true)) {
                $facts['act'] = $intent;
                $provenance['act'] = 'adapter.intent';
            }
            $form = $utterance['question']['form'] ?? null;
            if ($intent === 'question' && is_string($form) && $form !== '') {
                $kind = $this->mem->value('SELECT question_kind FROM rita_dialogue_question_form WHERE source_form = ?', [$form]);
                if (is_string($kind) && $kind !== '') {
                    $facts['question_kind'] = $kind;
                    $provenance['question_kind'] = 'RitaReplySense.form';
                }
            }
            $out[] = ['index' => $index, 'span' => $span, 'facts' => $facts, 'provenance' => $provenance,
                'provisional' => true, 'rules' => $matcher->preview($facts)];
        }
        return ['mode' => 'preview', 'utterances' => $out, 'errors' => []];
    }
}
