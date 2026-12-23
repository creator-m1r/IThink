<?php
declare(strict_types=1);

/**
 * Первый слой мышления (20-PHP-BRAIN, раздел 6.5): что за ввод пришёл и как его разложить.
 *
 * Ввод целиком описывается признаками — сколько предложений и строк, есть ли ссылка, похож ли на код, на список; вид
 * ввода выбирает таблица ветвлений input.kind (single | multi | list | url | code). Признаки кода и его язык — данные
 * rita_code_sign. Для single, multi и list ввод раскладывается на части: предложения, пункты списка, части
 * составного вопроса («Что такое стол и из чего его делают?» → два вопроса). Обрывок после «и» без своего вопроса
 * («Сколько ножек у стола и у стула?») становится уточнением «а у стула?» — так его понимает ход repeat.
 */
final class RitaInput
{
    public function __construct(private RitaMemory $mem, private RitaBranch $branch, private RitaWord $word, private RitaTrace $trace) {}

    /** → { kind, parts: list<string>, meta: { domain?, lang? }, features } */
    public function classify(string $text): array
    {
        $text = trim(mb_substr($text, 0, 4000));
        $lines = array_values(array_filter(array_map('trim', preg_split('/\R/u', $text) ?: []), fn($l) => $l !== ''));
        $listLines = array_values(array_filter($lines, fn($l) => preg_match('/^([-*•—]|\d+[.)])\s+/u', $l)));
        preg_match('#\b(?:https?://|www\.)([a-z0-9.-]+\.[a-z]{2,})(?:[/?\#]\S*)?#iu', $text, $url);
        [$codeScore, $lang] = $this->codeSigns($text);
        $sentences = $this->sentences($text);
        $f = ['chars' => mb_strlen($text), 'lines' => count($lines), 'list_items' => count($listLines),
            'url' => $url ? 'yes' : 'no', 'code' => $codeScore, 'sentences' => count($sentences)];
        // Перечень через запятую в одну строку («кошка, собака и рыба») — тоже список.
        $f['comma_list'] = preg_match('/^[\p{L}-]+(\s*,\s*[\p{L}-]+)+(\s+и\s+[\p{L}-]+)?[.!?]?$/u', $text) ? 'yes' : 'no';
        $kind = $this->branch->decide('input.kind', $f)['value'];
        if ($kind === 'list' && $f['comma_list'] === 'yes') $listLines = array_map('trim', preg_split('/\s*,\s*|\s+и\s+/u', rtrim($text, '.!?')) ?: []);
        $parts = match ($kind) {
            'list' => $f['comma_list'] === 'yes' ? $listLines : array_merge(
                array_values(array_filter($lines, fn($l) => !in_array($l, $listLines, true))),
                array_map(fn($l) => preg_replace('/^([-*•—]|\d+[.)])\s+/u', '', $l), $listLines)),
            'url', 'code' => [$text],
            default => $sentences,
        };
        if (in_array($kind, ['single', 'multi', 'list'], true)) {
            $split = [];
            foreach ($parts as $p) foreach ($this->clauses($p) as $c) $split[] = $c;
            $parts = $split;
            if ($kind === 'single' && count($parts) > 1) $kind = 'multi';
        }
        $this->trace->step('input', 'input.kind@1', "{$kind}: " . count($parts) . ' частей');
        return ['kind' => $kind, 'parts' => array_values(array_filter($parts, fn($p) => trim($p) !== '')),
            'meta' => ['domain' => $url[1] ?? null, 'lang' => $lang], 'features' => $f];
    }

    /** Предложения: конец — . ! ? … перед пробелом или концом строки; десятичная запись «2.5» не делит. */
    public function sentences(string $text): array
    {
        $out = [];
        foreach (preg_split('/\R+/u', $text) ?: [] as $line) {
            foreach (preg_split('/(?<=[.!?…])\s+(?=\S)/u', trim($line)) ?: [] as $s) if (trim($s) !== '') $out[] = trim($s);
        }
        return $out;
    }

    /**
     * Части составного вопроса: «…, и что она умеет?», «… и из чего его делают?» — новый вопрос после «и» или «а».
     * Обрывок «и у стула?» без вопросительного слова и глагола → «а у стула?» (уточнение прошлого вопроса).
     */
    public function clauses(string $sentence): array
    {
        $end = preg_match('/[?!.…]$/u', $sentence, $m) ? $m[0] : '';
        $body = rtrim($sentence, '?!.… ');
        $pieces = preg_split('/\s*,?\s+\b(и|а)\s+/u', $body, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [$body];
        if (count($pieces) < 3) return [$sentence];
        $out = [$pieces[0]];
        for ($i = 1; $i + 1 < count($pieces); $i += 2) {
            $conj = $pieces[$i]; $next = $pieces[$i + 1];
            $words = preg_split('/\s+/u', RitaWord::norm($next)) ?: [];
            $isQuestion = $this->startsQuestion($words);
            $isEllipsis = !$isQuestion && $end === '?' && count($words) <= 3 && $this->isPrep($words[0] ?? '');
            if ($isQuestion) $out[] = $next;
            elseif ($isEllipsis) $out[] = 'а ' . $next;
            else $out[count($out) - 1] .= " {$conj} {$next}";   // обычное «и» внутри предложения: «стол и стул»
        }
        return count($out) === 1 ? [$sentence] : array_map(fn($p) => trim($p) . $end, $out);
    }

    /** Часть начинается с вопросительного слова (возможно, после предлога): «что…», «из чего…», «сколько…». */
    private function startsQuestion(array $words): bool
    {
        foreach (array_slice($words, 0, 2) as $k => $w) {
            foreach ($this->word->analyze($w) as $a) foreach ($this->word->senses($a['lemma']) as $s) {
                if ($s['class'] === 'question') return true;
                if ($k === 0 && $s['class'] === 'relation' && $a['pos'] === 'PREP') continue 3;
            }
            return false;
        }
        return false;
    }

    private function isPrep(string $w): bool
    {
        foreach ($this->word->analyze($w) as $a) if ($a['pos'] === 'PREP') return true;
        return false;
    }

    /** Сколько признаков кода в тексте и чаще всего какой язык (rita_code_sign: признак → язык). */
    private function codeSigns(string $text): array
    {
        $score = 0; $langs = [];
        foreach ($this->mem->rows('SELECT sign, lang FROM rita_code_sign ORDER BY n') as $r) {
            if (str_contains($text, (string)$r['sign'])) { $score++; $langs[$r['lang']] = ($langs[$r['lang']] ?? 0) + 1; }
        }
        unset($langs['*']);   // общие признаки кода (; { } =) язык не определяют
        arsort($langs);
        return [$score, array_key_first($langs)];
    }
}
