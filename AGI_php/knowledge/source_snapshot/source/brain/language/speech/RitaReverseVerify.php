<?php
declare(strict_types=1);

require_once __DIR__ . '/../../infra/RitaMemory.php';
require_once __DIR__ . '/../../infra/RitaErrorLog.php';
require_once __DIR__ . '/../../knowledge/lexicon/RitaWord.php';

/**
 * Обратная смысловая самопроверка речи перед выпуском ответа (f2-4-3, Rita/ai-engineer/02, раздел 5; 11, модуль 17).
 *
 * Свой ответ читается заново тем же анализатором, что и речь человека, и сверяется со смысловым планом: каждое
 * утверждение плана — на месте, числа и единицы не потеряны и не выдуманы, маркер допущения (`assumed` / `hypothesis`)
 * не снят, подлежащее не подменено. Найденный дефект чинится откатом к прямому слоту плана (собственный текст пункта,
 * trap 3 плейбука) и записью строки в журнал rita_error; сомнительное не исчезает молча.
 *
 * Закон Риты: код — порядок сверки, слова, единицы, обороты догадки и шаблоны дефектов — строки SQL
 * (rita_reverse_verify, rita_order decision.hedge, rita_si_unit). Русских литералов в коде нет.
 */
final class RitaReverseVerify
{
    private ?array $units = null;
    private ?string $unitGen = null;
    private ?array $hedges = null;
    private ?string $hedgeGen = null;
    private ?array $labels = null;
    private ?string $labelGen = null;
    private array $lemmaCache = [];
    private array $heads = [];
    private ?string $headGen = null;

    public function __construct(private RitaMemory $mem, private ?RitaWord $word = null) {}

    /**
     * Прочитать собственный текст заново: числа, единицы, маркеры допущения, содержательные слова.
     * @return array{numbers: list<string>, units: list<string>, hedges: array<string,bool>, lemmas: list<string>}
     */
    public function parse(string $text): array
    {
        $low = mb_strtolower($text);
        $numbers = [];
        if (preg_match_all('/(?<![\p{L}\d])(\d+(?:[.,]\d+)?)(?![\p{L}\d])/u', $low, $m))
            foreach ($m[1] as $n) $numbers[] = str_replace(',', '.', (string)$n);
        $units = [];
        foreach ($this->unitForms() as $u) {
            if ($u === '') continue;
            $form = mb_strtolower($u);
            if (preg_match('/(?<![\p{L}\d])' . preg_quote($form, '/') . '(?![\p{L}\d])/u', $low) === 1) $units[] = $form;
        }
        $hedges = [];
        foreach ($this->hedgeWords() as $status => $words) foreach ($words as $w) if ($w !== '' && str_contains($low, $w)) { $hedges[$status] = true; break; }
        return ['numbers' => array_values(array_unique($numbers)), 'units' => array_values(array_unique($units)),
            'hedges' => $hedges, 'lemmas' => $this->contentLemmas($text)];
    }

    /**
     * Сверить готовый ответ со смысловым планом. → { ok, defects, reply, stats }
     * plan — список пунктов: {kind, text, status?, roles?, values?, _speech_marker?}. Не изменённый ответ возвращается как есть.
     * @param list<array<string,mixed>> $plan
     */
    public function verify(string $reply, array $plan, array $opts = []): array
    {
        $defects = [];
        if ($reply === '' || $plan === []) return ['ok' => true, 'defects' => [], 'reply' => $reply, 'stats' => ['statements' => 0, 'numbers' => 0, 'units' => 0, 'markers' => 0]];
        $fix = ($opts['fix'] ?? true) !== false;
        $reference = [];
        foreach ($plan as $item) if (is_array($item)) $reference[] = (string)($item['text'] ?? '');
        $referenceText = implode(' ', array_filter($reference, static fn(string $s): bool => $s !== ''));
        $sentences = $this->sentences($reply);
        $replyParse = $this->parse($reply);
        $changed = false;
        // Откат к прямому слоту плана: испорченное предложение заменяется текстом пункта, недостающее — добавляется.
        $restore = function (string $text, ?int $match) use (&$sentences, &$changed): void {
            $text = trim($text);
            if ($text === '') return;
            if ($match !== null && isset($sentences[$match])) { $sentences[$match] = $text; $changed = true; }
            elseif (!in_array($text, $sentences, true)) { $sentences[] = $text; $changed = true; }
        };
        $stat = ['statements' => 0, 'numbers' => 0, 'units' => 0, 'markers' => 0];

        // 1. Числа и единицы: своего не выдумано (ответ ⊆ план), из плана — не потеряно.
        $refNumbers = $this->numbersIn($referenceText);
        $extraNumbers = array_values(array_diff($replyParse['numbers'], $refNumbers));
        foreach ($extraNumbers as $n) $defects[] = ['kind' => 'number_extra', 'expected' => '', 'got' => $n];

        // 2. По каждому пункту плана: на месте ли, целы ли числа, единицы и маркер.
        foreach ($plan as $item) {
            if (!is_array($item)) continue;
            $text = (string)($item['text'] ?? '');
            if ($text === '') continue;
            $stat['statements']++;
            $want = $this->parse($text);
            $match = $this->matchSentence($sentences, $want['lemmas']);
            $present = $match !== null;
            // Пункт, которого нет в ответе (обрезан формой объёма), не дефект: он отпущен намеренно.
            if (!$present) {
                if (!$this->sameStatement($reply, $text)) continue;
                $present = true;
            }
            $scope = $match !== null ? $sentences[$match] : $reply;
            $scopeParse = $this->parse($scope);
            $lost = false;
            foreach ($want['numbers'] as $n) {
                if (in_array($n, $scopeParse['numbers'], true) || in_array($n, $replyParse['numbers'], true)) continue;
                $defects[] = ['kind' => 'number_lost', 'claim' => (string)($item['kind'] ?? ''), 'expected' => $n, 'got' => ''];
                $lost = true;
                break;
            }
            foreach ($want['units'] as $u) {
                if (in_array($u, $scopeParse['units'], true) || in_array($u, $replyParse['units'], true)) continue;
                $defects[] = ['kind' => 'unit_lost', 'claim' => (string)($item['kind'] ?? ''), 'expected' => $u, 'got' => ''];
                $lost = true;
                break;
            }
            if ($lost && $fix) { $restore($text, $match); continue; }
            // Маркер допущения: у догадки и допущения всегда своё слово (rita_speech_plan / decision.hedge).
            $status = (string)($item['status'] ?? '');
            $marker = (string)($item['_speech_marker'] ?? '');
            if ($marker === '' && !in_array($status, ['hypothesis', 'assumed'], true)) continue;
            $stat['markers']++;
            $need = $marker !== '' ? $marker : $status;
            if ($this->hasHedge($scope, $need)) continue;
            $defects[] = ['kind' => 'marker_lost', 'claim' => (string)($item['kind'] ?? ''), 'expected' => $need, 'got' => ''];
            if (!$fix) continue;
            if ($this->hasHedge($text, $need)) $restore($text, $match);
            else {
                $word = $this->defaultHedge($need);
                if ($word === '') continue;
                if ($match !== null && isset($sentences[$match])) { $sentences[$match] = $word . ', ' . $this->lcfirst((string)$sentences[$match]); $changed = true; }
                else { $sentences[] = $word . ', ' . $this->lcfirst($text); $changed = true; }
            }
        }
        $fixed = $changed ? trim(implode(' ', $sentences)) : $reply;
        $stat['numbers'] = count($this->numbersIn($fixed));
        $stat['units'] = count($this->parse($fixed)['units']);
        // 3. Подмена подлежащего: главное слово темы пункта плана должно остаться в ответе, иначе — оно заменено
        // другим (указатель вместо имени не считается потерей: именование без повторов — дело плана речи).
        $replyLemmas = $this->contentLemmas($fixed);
        $pointer = false;
        foreach ($this->pronouns() as $p => $_) if (in_array((string)$p, $replyLemmas, true)) { $pointer = true; break; }
        foreach ($plan as $item) {
            if (!is_array($item)) continue;
            $head = $this->themeHead((array)($item['roles'] ?? []));
            if ($head === '' || $pointer || in_array($head, $replyLemmas, true)) continue;
            $defects[] = ['kind' => 'subject_swap', 'claim' => (string)($item['kind'] ?? ''), 'expected' => $head, 'got' => ''];
        }
        if ($defects !== []) $this->log($reply, $fixed, $defects);
        return ['ok' => $defects === [], 'defects' => $defects, 'reply' => $fixed, 'stats' => $stat];
    }

    /** Короткая проверка для следа: один ли признак расхождения или несколько. */
    public function ok(string $reply, array $plan): bool { return $this->verify($reply, $plan, ['fix' => false])['ok']; }

    private function sameStatement(string $reply, string $text): bool { return str_contains($this->norm($reply), $this->norm($text)); }

    /**
     * Сопоставить пункт плана с предложением ответа по содержательным словам. → индекс предложения или null.
     * Сначала точное присутствие текста пункта, затем лучший по пересечению лемм (перефразировка живого слоя).
     * @param list<string> $sentences
     * @param list<string> $lemmas
     */
    private function matchSentence(array $sentences, array $lemmas): ?int
    {
        if ($sentences === []) return null;
        $best = null; $bestScore = 0.0;
        foreach ($sentences as $i => $s) {
            $sl = $this->contentLemmas($s);
            if ($sl === [] || $lemmas === []) continue;
            $common = count(array_intersect($sl, $lemmas));
            $score = $common / max(1, min(count($sl), count($lemmas)));
            if ($score > $bestScore) { $bestScore = $score; $best = $i; }
        }
        return $bestScore >= 0.5 ? $best : null;
    }

    private function hasHedge(string $text, string $status): bool
    {
        $low = mb_strtolower($text);
        foreach ($this->hedgeWords() as $s => $words) {
            if ($status !== '' && $s !== $status) continue;
            foreach ($words as $w) if ($w !== '' && str_contains($low, $w)) return true;
        }
        $parse = $this->parse($text);
        if ($status !== '' && !empty($parse['hedges'][$status])) return true;
        return false;
    }

    private function defaultHedge(string $status): string
    {
        $rows = $this->labels();
        return (string)($rows['hedge'][$status] ?? '');
    }

    /** Содержательные леммы текста: существительные, прилагательные, глаголы, наречия. */
    private function contentLemmas(string $text): array
    {
        if (isset($this->lemmaCache[$text])) return $this->lemmaCache[$text];
        $word = $this->word();
        $out = [];
        foreach (preg_split('/[^\p{L}\p{Nd}-]+/u', mb_strtolower($text)) ?: [] as $tok) {
            $tok = trim($tok, '-');
            if ($tok === '' || preg_match('/^\d+$/u', $tok)) continue;
            foreach ($word->analyze($tok) as $a) {
                if (!in_array((string)($a['pos'] ?? ''), ['NOUN', 'ADJ', 'VERB', 'ADV'], true)) continue;
                $lemma = RitaWord::norm((string)($a['lemma'] ?? $tok));
                if ($lemma !== '') $out[] = $lemma;
            }
        }
        return $this->lemmaCache[$text] = array_values(array_unique($out));
    }

    /** Главное слово темы (подлежащего) пункта плана — по понятию роли темы: rita_concept.head. */
    private function themeHead(array $roles): string
    {
        foreach (['theme', 'subj', 'owner', 'part'] as $key) {
            $v = $roles[$key] ?? null;
            if (!is_string($v) || $v === '') continue;
            if (str_starts_with($v, 'word:') || str_starts_with($v, 'lex:')) return RitaWord::norm(substr($v, 5));
            $head = $this->conceptHead($v);
            if ($head !== '') return $head;
        }
        return '';
    }

    private function conceptHead(string $concept): string
    {
        if (str_starts_with($concept, 'name:')) return RitaWord::norm(substr($concept, 5));
        $gen = $this->mem->tableGen('rita_concept');
        if ($this->headGen !== $gen) { $this->headGen = $gen; $this->heads = []; }
        if (!array_key_exists($concept, $this->heads)) {
            try { $this->heads[$concept] = RitaWord::norm((string)($this->mem->value('SELECT head FROM rita_concept WHERE id = ?', [$concept]) ?? '')); }
            catch (Throwable) { $this->heads[$concept] = ''; }
        }
        return $this->heads[$concept];
    }

    /** Числа текста в десятичном виде (для сравнения «своё ⊆ план»). */
    private function numbersIn(string $text): array
    {
        if (!preg_match_all('/(?<![\p{L}\d])(\d+(?:[.,]\d+)?)(?![\p{L}\d])/u', mb_strtolower($text), $m)) return [];
        return array_values(array_unique(array_map(static fn(string $s): string => str_replace(',', '.', $s), $m[1])));
    }

    /** Предложения ответа с сохранением знаков (для подстановки целого пункта плана). */
    private function sentences(string $text): array
    {
        if ($text === '') return [];
        $parts = preg_split('/(?<=[.!?…])\s+/u', trim($text)) ?: [];
        return array_values(array_filter($parts, static fn(string $s): bool => trim($s) !== ''));
    }

    private function norm(string $text): string
    {
        $s = mb_strtolower($text);
        $s = (string)preg_replace('/[^\p{L}\p{Nd}]+/u', ' ', $s);
        return trim((string)preg_replace('/\s+/u', ' ', $s));
    }

    private function lcfirst(string $s): string
    {
        return mb_strtolower(mb_substr($s, 0, 1)) . mb_substr($s, 1);
    }

    private function word(): RitaWord
    {
        return $this->word ??= new RitaWord($this->mem);
    }

    /** Формы единиц: мои данные rita_reverse_verify (unit) и мировые rita_si_unit. */
    private function unitForms(): array
    {
        $gen = $this->mem->tableGen('rita_si_unit') . '|' . $this->mem->tableGen('rita_reverse_verify');
        if ($this->unitGen === $gen && $this->units !== null) return $this->units;
        $out = [];
        foreach ($this->labels()['unit'] as $form => $_note) if ((string)$form !== '') $out[] = (string)$form;
        try { foreach ($this->mem->rows('SELECT DISTINCT form FROM rita_si_unit') as $r) $out[] = (string)$r['form']; } catch (Throwable) { }
        $out = array_values(array_unique(array_filter($out, static fn(string $f): bool => $f !== '' && !str_contains($f, ' '))));
        usort($out, static fn(string $a, string $b): int => mb_strlen($b) <=> mb_strlen($a));
        $this->unitGen = $gen;
        return $this->units = $out;
    }

    /** Обороты догадки по статусу: rita_order decision.hedge (key_name — слово, dir — статус). */
    private function hedgeWords(): array
    {
        $gen = $this->mem->tableGen('rita_order');
        if ($this->hedgeGen === $gen && $this->hedges !== null) return $this->hedges;
        $out = [];
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'decision.hedge' AND version = 1 ORDER BY n") as $r)
            $out[(string)$r['dir']][] = mb_strtolower((string)$r['key_name']);
        $this->hedgeGen = $gen;
        return $this->hedges = $out;
    }

    /** Указатели: местоимение вместо повторного имени — не подмена подлежащего (данные rita_reverse_verify). */
    private function pronouns(): array
    {
        return $this->labels()['pronoun'];
    }

    /** Данные rita_reverse_verify по видам: unit (формы единиц), hedge (оборот по умолчанию), defect (пояснение). */
    private function labels(): array
    {
        $gen = $this->mem->tableGen('rita_reverse_verify');
        if ($this->labelGen === $gen && $this->labels !== null) return $this->labels;
        $out = ['unit' => [], 'hedge' => [], 'defect' => [], 'pronoun' => []];
        try { foreach ($this->mem->rows('SELECT kind, key_name, value FROM rita_reverse_verify') as $r) $out[(string)$r['kind']][(string)$r['key_name']] = (string)$r['value']; }
        catch (Throwable) { }
        $this->labelGen = $gen;
        return $this->labels = $out;
    }

    /** Дефект речи — в журнал ошибок: строка не тонет молча (журнал rita_error, kind speech_defect). */
    private function log(string $expected, string $got, array $defects): void
    {
        $kinds = array_values(array_unique(array_column($defects, 'kind')));
        $why = implode('; ', array_map(
            static fn(array $d): string => $d['kind'] . ':' . (string)$d['expected'] . '→' . (string)$d['got'], $defects));
        try {
            RitaErrorLog::add($this->mem, 'speech_defect', 'reverse_verify:' . implode(',', $kinds),
                (string)($defects[0]['claim'] ?? 'reply'), $expected, $why, $got);
        } catch (Throwable) { }
    }
}
