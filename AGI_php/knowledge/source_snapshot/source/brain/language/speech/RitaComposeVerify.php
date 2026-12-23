<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaReverseVerify.php';
require_once __DIR__ . '/../../knowledge/lexicon/RitaWord.php';

/**
 * Обратная проверка собранного текста против смыслового плана (f9-3-4, Rita/ai-engineer/36, раздел 3.5;
 * 13-IMPL-LANGUAGE-AND-SPEC-ENGINE, ловушка 3; 02-TZ, раздел 5).
 *
 * Готовый ответ читается заново тем же разбором, что и речь человека, и сверяется с планом по трём мерам:
 *   1) каждое утверждение плана на месте (100 % — потерянное дописывается прямым слотом, trap 3);
 *   2) числа, единицы и маркеры догадки не потеряны и не выдуманы (дело RitaReverseVerify);
 *   3) согласование форм: прилагательное берёт у существительного род, число и падеж, глагол-сказуемое — число
 *      (и род в прошедшем) у подлежащего. Правила согласования — строки rita_agree (05-SENTENCE, раздел 3).
 *
 * Код — порядок сверки и меры; слова, формы, пороги и пояснения — строки Rita/kb. Русских литералов в коде нет.
 */
final class RitaComposeVerify
{
    private ?RitaWord $word = null;
    private ?RitaReverseVerify $reverse = null;
    private ?string $agreeGen = null;
    private array $agree = [];
    private ?string $orderGen = null;
    private array $cfg = [];
    private array $lemmaCache = [];

    public function __construct(private RitaMemory $mem, private ?RitaWord $wordArg = null) {}

    /**
     * Полная проверка: обратный разбор, сохранность утверждений плана, согласование форм.
     * @param list<array<string,mixed>> $plan пункты плана (несут text, kind, status)
     * @param array{reverse?: bool, fix?: bool} $opts
     * @return array{ok: bool, defects: list<array>, reply: string, coverage: float, kept: int, total: int,
     *   missing: list<string>, agreement: list<array>, stats: array}
     */
    public function verify(string $text, array $plan, array $opts = []): array
    {
        $plan = array_values(array_filter($plan, static fn($p): bool => is_array($p) && trim((string)($p['text'] ?? '')) !== ''));
        $reply = $text;
        $defects = [];
        if (($opts['reverse'] ?? true) !== false) {
            $rev = $this->reverse()->verify($reply, $plan, $opts);
            $reply = (string)($rev['reply'] ?? $reply);
            foreach ((array)($rev['defects'] ?? []) as $d) $defects[] = $d;
        }
        $statements = $this->statements($reply, $plan);
        foreach ($statements['missing'] as $m) $defects[] = ['kind' => 'statement_lost', 'claim' => $m['kind'], 'expected' => $m['text'], 'got' => ''];
        if ($statements['missing'] !== [] && ($opts['fix'] ?? true) !== false) $reply = $this->restore($reply, $statements['missing']);
        $agreement = $this->agreement($reply);
        foreach ($agreement as $a) $defects[] = ['kind' => 'agreement', 'claim' => $a['depend'] . '>' . $a['head'], 'expected' => $a['cat'], 'got' => (string)$a['pos']];
        if ($defects !== []) $this->log($text, $reply, $defects);
        return [
            'ok' => $defects === [],
            'defects' => $defects,
            'reply' => $reply,
            'coverage' => $statements['coverage'],
            'kept' => $statements['kept'],
            'total' => $statements['total'],
            'missing' => array_column($statements['missing'], 'kind'),
            'agreement' => $agreement,
            'stats' => ['statements' => $statements['total'], 'kept' => $statements['kept'], 'agreement' => count($agreement)],
        ];
    }

    /**
     * Сколько утверждений плана читается в ответе. Точное присутствие текста или достаточная доля содержательных
     * лемм (порог verify.overlap) — утверждение на месте; иначе оно потеряно.
     * @param list<array<string,mixed>> $plan
     * @return array{total: int, kept: int, coverage: float, missing: list<array{kind: string, text: string}>}
     */
    public function statements(string $text, array $plan): array
    {
        $kept = 0;
        $missing = [];
        foreach ($plan as $item) {
            if (!is_array($item)) continue;
            $claim = trim((string)($item['text'] ?? ''));
            if ($claim === '') continue;
            if ($this->present($text, $claim)) $kept++;
            else $missing[] = ['kind' => (string)($item['kind'] ?? ''), 'text' => $claim];
        }
        $total = $kept + count($missing);
        return ['total' => $total, 'kept' => $kept, 'coverage' => $total === 0 ? 1.0 : round($kept / $total, 3), 'missing' => $missing];
    }

    /** Утверждение читается в ответе: точный текст или доля его содержательных лемм не меньше порога. */
    public function present(string $text, string $claim): bool
    {
        $claimNorm = $this->norm($claim);
        if ($claimNorm === '') return true;
        if (str_contains($this->norm($text), $claimNorm)) return true;
        $want = $this->contentLemmas($claim);
        if ($want === []) return str_contains($this->norm($text), $claimNorm);
        $have = $this->contentLemmas($text);
        return count(array_intersect($want, $have)) / count($want) >= $this->num('verify.overlap', 'min_share', 0.6);
    }

    /**
     * Согласование форм в ответе: соседние слова, связанные правилом rita_agree (прилагательное с существительным,
     * сказуемое с подлежащим), должны совпасть по категориям правила. → список расхождений.
     * @return list<array{kind: string, depend: string, head: string, pos: string, cat: string}>
     */
    public function agreement(string $text): array
    {
        $tokens = $this->tokens($text);
        $defects = [];
        for ($i = 0; $i + 1 < count($tokens); $i++) {
            $a = $tokens[$i];
            $b = $tokens[$i + 1];
            // Зависимое слева, главное справа: прилагательное тянет род-число-падеж у существительного, но глагол перед
            // существительным — это дополнение, а не согласование: такую пару пропускаем (управление, не согласование).
            if (!$this->hasPos($a, 'VERB') || !$this->hasPos($b, 'NOUN')) $this->addDefect($defects, $a, $b);
            // Зависимое справа, главное слева: сказуемое-справа берёт число у подлежащего-слева; определение после имени.
            $this->addDefect($defects, $b, $a);
        }
        return $defects;
    }

    /** Есть ли у слова разбор этой части речи. */
    private function hasPos(array $token, string $pos): bool
    {
        foreach ((array)$token['analyses'] as $a) if ((string)($a['pos'] ?? '') === $pos) return true;
        return false;
    }

    /** Добавить расхождение согласования пары, если правило для неё есть, а формы ни одним разбором не совпали. */
    private function addDefect(array &$defects, array $dep, array $head): void
    {
        [$rule, $agreed] = $this->pairAgrees($dep, $head);
        if (!$rule || $agreed) return;
        $defects[] = ['kind' => 'agreement', 'depend' => (string)$dep['word'], 'head' => (string)$head['word'],
            'pos' => (string)$dep['pos'] . '>' . (string)$head['pos'], 'cat' => implode(',', $this->catsOf($dep, $head))];
    }

    /** Есть ли правило согласования для пары и совпали ли формы хотя бы одним разбором. → [правило есть, согласовано] */
    private function pairAgrees(array $dep, array $head): array
    {
        $rule = false;
        foreach ((array)$dep['analyses'] as $da) {
            foreach ((array)$head['analyses'] as $ha) {
                $cats = $this->agreeCats((string)($da['pos'] ?? ''), (string)($ha['pos'] ?? ''));
                if ($cats === null) continue;
                $rule = true;
                if ($this->pairOk($da, $ha, $cats)) return [true, true];
            }
        }
        return [$rule, false];
    }

    /** Совпали ли категории правила у пары разборов. Отсутствующая категория (число у глагола-инфинитива) не спор. */
    private function pairOk(array $dep, array $head, array $cats): bool
    {
        foreach ($cats as $cat) {
            $vd = $this->catOf($dep, $cat);
            $vh = $this->catOf($head, $cat);
            if ($vd === '' || $vh === '') continue;
            if ($vd === $vh) continue;
            $numeral = ($dep['pos'] ?? '') === 'NUM' || ($head['pos'] ?? '') === 'NUM';
            if ($numeral && ($cat === 'case' || $cat === 'number')) continue;
            return false;
        }
        return true;
    }

    /** Категория разбора: падеж, число, род, лицо. Формат граммемы: case_number(gender) или person-number. */
    private function catOf(array $analysis, string $cat): string
    {
        $pos = (string)($analysis['pos'] ?? '');
        $gram = (string)($analysis['gram'] ?? '');
        if ($pos === 'VERB') {
            if (preg_match('/^([123])([sp])$/u', $gram, $m) === 1) {
                if ($cat === 'person') return $m[1];
                return $cat === 'number' ? ($m[2] === 's' ? 'sg' : 'pl') : '';
            }
            if (preg_match('/^past_(sg|pl)(?:_([mnf]))?$/u', $gram, $m) === 1) return $cat === 'number' ? $m[1] : ($cat === 'gender' ? (string)($m[2] ?? '') : '');
            return '';
        }
        $parts = explode('_', $gram);
        if ($cat === 'case') return (string)($parts[0] ?? '');
        if ($cat === 'number') return (string)($parts[1] ?? '');
        if ($cat === 'gender') {
            if (($parts[2] ?? '') !== '') return (string)$parts[2];
            return ($pos === 'NOUN' && ($parts[1] ?? '') === 'sg') ? (string)($analysis['gender'] ?? '') : '';
        }
        return '';
    }

    /** Правило согласования rita_agree для пары частей речи: какие категории зависимое берёт у главного. */
    private function agreeCats(string $depPos, string $headPos): ?array
    {
        $this->loadAgree();
        $cats = $this->agree[$depPos . '|' . $headPos] ?? null;
        if ($cats === null || $cats === '') return null;
        return array_values(array_filter(array_map('trim', explode(',', $cats)), static fn(string $c): bool => $c !== ''));
    }

    /** Категории правила пары (для подписи дефекта). */
    private function catsOf(array $dep, array $head): array
    {
        foreach ((array)$dep['analyses'] as $da) foreach ((array)$head['analyses'] as $ha) {
            $cats = $this->agreeCats((string)($da['pos'] ?? ''), (string)($ha['pos'] ?? ''));
            if ($cats !== null) return $cats;
        }
        return [];
    }

    /**
     * Разбор ответа на слова: слово, главная часть речи и все разборы формы (для сверки согласования).
     * @return list<array{word: string, pos: string, analyses: list<array>}>
     */
    public function tokens(string $text): array
    {
        $out = [];
        foreach (preg_split('/[^\p{L}\p{Nd}-]+/u', $text) ?: [] as $token) {
            $token = trim($token, '-');
            if ($token === '' || preg_match('/^\d+$/u', $token) === 1 || mb_strlen($token) < 2) continue;
            if (preg_match('/\p{L}/u', $token) !== 1) continue;
            $analyses = $this->word()->analyze(mb_strtolower($token));
            if ($analyses === []) continue;
            $out[] = ['word' => $token, 'pos' => (string)($analyses[0]['pos'] ?? ''), 'analyses' => $analyses];
        }
        return $out;
    }

    /** Содержательные леммы текста: существительные, прилагательные, глаголы, наречия. */
    private function contentLemmas(string $text): array
    {
        if (isset($this->lemmaCache[$text])) return $this->lemmaCache[$text];
        $out = [];
        foreach (preg_split('/[^\p{L}\p{Nd}-]+/u', mb_strtolower($text)) ?: [] as $token) {
            $token = trim($token, '-');
            if ($token === '' || preg_match('/^\d+$/u', $token) === 1) continue;
            foreach ($this->word()->analyze($token) as $a) {
                if (!in_array((string)($a['pos'] ?? ''), ['NOUN', 'ADJ', 'VERB', 'ADV'], true)) continue;
                $lemma = RitaWord::norm((string)($a['lemma'] ?? $token));
                if ($lemma !== '') $out[] = $lemma;
            }
        }
        return $this->lemmaCache[$text] = array_values(array_unique($out));
    }

    /** Дописать потерянные утверждения прямым слотом плана (trap 3): текст пункта выпускается как есть. */
    private function restore(string $reply, array $missing): string
    {
        $texts = array_values(array_filter(array_map(static fn(array $m): string => trim((string)$m['text']), $missing), static fn(string $t): bool => $t !== ''));
        if ($texts === []) return $reply;
        $tail = implode(' ', array_map(static fn(string $t): string => preg_match('/[.!?…]$/u', $t) === 1 ? $t : $t . '.', $texts));
        return trim($reply) === '' ? $tail : rtrim($reply) . ' ' . $tail;
    }

    private function norm(string $text): string
    {
        $s = (string)preg_replace('/[^\p{L}\p{Nd}]+/u', ' ', mb_strtolower($text));
        return trim((string)preg_replace('/\s+/u', ' ', $s));
    }

    private function word(): RitaWord
    {
        return $this->word = $this->wordArg ?? ($this->word ?? new RitaWord($this->mem));
    }

    private function reverse(): RitaReverseVerify
    {
        return $this->reverse ??= new RitaReverseVerify($this->mem, $this->wordArg);
    }

    private function num(string $tbl, string $key, float $default): float
    {
        $gen = $this->mem->tableGen('rita_order');
        if ($this->orderGen !== $gen) { $this->orderGen = $gen; $this->cfg = []; }
        if (!array_key_exists($tbl, $this->cfg)) {
            $this->cfg[$tbl] = [];
            try { foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE version = 1 AND tbl = ?", [$tbl]) as $r) $this->cfg[$tbl][(string)$r['key_name']] = (string)$r['dir']; }
            catch (Throwable) { $this->cfg[$tbl] = []; }
        }
        $value = $this->cfg[$tbl][$key] ?? null;
        return $value === null || $value === '' || !is_numeric($value) ? $default : (float)$value;
    }

    private function loadAgree(): void
    {
        $gen = $this->mem->tableGen('rita_agree');
        if ($this->agreeGen === $gen) return;
        $this->agree = [];
        try { foreach ($this->mem->rows('SELECT dep_pos, head_pos, cats FROM rita_agree') as $r) $this->agree[(string)$r['dep_pos'] . '|' . (string)$r['head_pos']] = (string)$r['cats']; }
        catch (Throwable) { $this->agree = []; }
        $this->agreeGen = $gen;
    }

    /** Дефект речи — в журнал ошибок: строка не тонет молча (журнал rita_error, kind speech_defect). */
    private function log(string $expected, string $got, array $defects): void
    {
        $kinds = array_values(array_unique(array_column($defects, 'kind')));
        $why = implode('; ', array_map(static fn(array $d): string => $d['kind'] . ':' . (string)$d['expected'] . '→' . (string)$d['got'], $defects));
        try {
            RitaErrorLog::add($this->mem, 'speech_defect', 'compose_verify:' . implode(',', $kinds),
                (string)($defects[0]['claim'] ?? 'reply'), $expected, $why, $got);
        } catch (Throwable) { }
    }
}
