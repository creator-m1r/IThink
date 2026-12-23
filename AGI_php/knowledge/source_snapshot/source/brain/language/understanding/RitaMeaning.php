<?php
declare(strict_types=1);

/**
 * Смысл прочитанного текста (Rita/docs/27-UNDERSTANDING.md, раздел «Смысл»): не слова и не символы, а содержание.
 *
 *   digest($results, $sentences) — сводка по тексту из результатов RitaRead::readSentence (по одному на предложение):
 *     topic     — о чём текст: понятие, о котором сказано больше всего (по утверждениям; при равенстве — первое);
 *     facts     — что сказано: связи «X — rel — Y» с номером предложения (источник), без повторов;
 *     sentences — по каждому предложению вид смысла: fact (связь извлечена), statement (сказано о понятии, связи нет),
 *                 scope (условие или отрицание: область действия не разобрана — смысл не выводим), question,
 *                 hearsay (чужое мнение: «рассказывают, что…»), about_other (подлежащее вне картины мира), unclear;
 *     coverage  — сколько предложений дали смысл из скольких.
 *
 * Причины — коды, не слова: текст для человека строит речь Риты. Функция чистая: памяти не меняет и ничего не пишет.
 */
final class RitaMeaning
{
    /** Статусы чтения (RitaRead::readSentence) → вид смысла. Неизвестный статус — unclear. */
    private const KIND = [
        'told' => 'statement', 'part' => 'fact', 'known' => 'fact',
        'review' => 'scope', 'hearsay' => 'hearsay', 'unbound' => 'about_other', 'not_understood' => 'unclear',
    ];

    /** Связь «сказано о понятии» (RitaRead: told) — не факт, а тема высказывания. */
    private const MENTION = 'told';

    /**
     * @param list<array{status?: string, claims?: list<array>, subject?: ?string}> $results по предложению
     * @param list<string> $sentences тексты предложений в том же порядке
     * @return array{topic: ?string, facts: list<array{rel: string, subj: string, obj: string, sentence: int}>,
     *               sentences: list<array{n: int, kind: string}>, coverage: array{understood: int, total: int}}
     */
    public static function digest(array $results, array $sentences): array
    {
        $facts = [];
        $seen = [];
        $sentenceKinds = [];
        $mentions = [];
        $understood = 0;

        foreach ($results as $n => $r) {
            $text = trim((string)($sentences[$n] ?? ''));
            $status = (string)($r['status'] ?? 'not_understood');
            $claims = $r['claims'] ?? [];
            // Вопрос — не утверждение: сводка его не извлекает, даже если разбор что-то нашёл.
            $kind = str_ends_with($text, '?') ? 'question' : (self::KIND[$status] ?? 'unclear');
            $gotFact = false;
            foreach ($claims as $c) {
                $rel = (string)($c[0] ?? '');
                $subj = (string)($c[1] ?? '');
                $obj = (string)($c[2] ?? '');
                if ($subj !== '') $mentions[$subj] = ($mentions[$subj] ?? 0) + 1;
                if ($rel === '' || $rel === self::MENTION || $subj === '' || $obj === '' || $kind === 'question') continue;
                $key = $rel . '|' . $subj . '|' . $obj;
                if (!isset($seen[$key])) { $seen[$key] = true; $facts[] = ['rel' => $rel, 'subj' => $subj, 'obj' => $obj, 'sentence' => $n]; }
                $gotFact = true;
            }
            // Связи нет, но сказано о понятии — statement; условие/вопрос/слух остаются своими видами.
            if ($kind === 'fact' && !$gotFact) $kind = 'statement';
            if ($kind === 'statement' && $gotFact) $kind = 'fact';
            if (in_array($kind, ['fact', 'statement'], true)) $understood++;
            $sentenceKinds[] = ['n' => $n, 'kind' => $kind];
        }

        // Тема — по числу упоминаний в утверждениях; при равенстве — раньше упомянутое.
        $topic = null; $best = 0;
        foreach ($mentions as $concept => $count) if ($count > $best) { $best = $count; $topic = (string)$concept; }

        return ['topic' => $topic, 'facts' => $facts, 'sentences' => $sentenceKinds,
            'coverage' => ['understood' => $understood, 'total' => count($results)]];
    }
}
