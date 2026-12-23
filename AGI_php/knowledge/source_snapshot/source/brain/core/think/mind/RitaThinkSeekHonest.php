<?php
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/infra/RitaMemory.php';

/**
 * Честные формулировки при низкой уверенности и отказе искать (Rita/ai-engineer/37 §4; задача f10-4-2).
 *
 * Два случая, где раньше звучало голое «не знаю», здесь получают законную форму:
 * 1. низкая уверенность (c ниже порога данных) — «точно не знаю; вероятнее всего …, потому что …; чтобы проверить,
 *    нужно …»: главное утверждение остаётся вариантом, при нём честная причина сомнения и план проверки;
 * 2. отказ искать (запрет человека, нет сети, вопрос опасен) — что Рита знает сама, почему не ищет и чем поможет
 *    без поиска. «Не знаю» без варианта и плана не выпускается: у пустого пробела план тоже есть.
 *
 * План проверки собирается по устройству свидетельств: предложение модели проверяется расчётом, величина, выведенная
 * Ритой, пересчитывается, при одном независимом голосе ищется второй, найденное сверяется с первоисточником и
 * нормой, у человека уточняются исходные данные. Порог, пределы и все слова — строки rita_order (research.answer);
 * в PHP только выбор шагов и подстановка. Модуль ничего не пишет.
 */
final class RitaThinkSeekHonest
{
    /** Значения по умолчанию, если данных rita_order ещё нет. Только латиница: слова живут в SQL. */
    private const DEFAULT_LOW_C = 0.6;
    private const DEFAULT_MAX_PLAN = 4;

    /** Слова одного словаря rita_order (research.answer), прочитанные один раз. */
    private ?array $words = null;

    public function __construct(private RitaMemory $mem) {}

    /** Низкая уверенность: у пустого пробела — всегда, иначе c ниже порога из данных. */
    public function low(?array $main): bool
    {
        if ($main === null) return true;
        return (float)($main['c'] ?? 0.0) < (float)$this->word('low_c', (string)self::DEFAULT_LOW_C);
    }

    /** Причина сомнения словами данных: модель, расходятся источники, один голос, мало свидетельств. */
    public function why(?array $main): string
    {
        if ($main === null) return $this->word('why_none', 'too little evidence');
        if ((string)($main['provenance'] ?? '') === 'model_proposal') return $this->word('why_model', 'model proposal only');
        if ($this->hasRefute($main)) return $this->word('why_conflict', 'sources disagree');
        if (count((array)($main['sources'] ?? [])) <= 1) return $this->word('why_single', 'one independent source');
        return $this->word('why_none', 'too little evidence');
    }

    /**
     * План проверки (37 §4) по устройству утверждения: шаги-коды из данных, без повторов, не больше max_plan.
     * → список строк-шагов.
     */
    public function plan(?array $main, array $opts = []): array
    {
        $steps = [];
        if ($main === null) {
            $this->add($steps, 'plan_source');
            $this->add($steps, 'plan_independent');
            $this->add($steps, 'plan_ask');
            return $this->limit($steps);
        }

        $prov = (string)($main['provenance'] ?? 'none');
        $kind = (string)($main['kind'] ?? '');
        $sources = (array)($main['sources'] ?? []);

        if ($prov === 'model_proposal') $this->add($steps, 'plan_model');
        if (in_array($kind, ['derived', 'computed', 'calculated'], true)) $this->add($steps, 'plan_compute');
        if ($prov === 'derived') $this->add($steps, 'plan_compute');
        if ($this->hasRefute($main) || count($sources) <= 1) $this->add($steps, 'plan_independent');
        if (count($sources) <= 1 || $prov === 'none') $this->add($steps, 'plan_source');
        if ($this->hasNorm($main)) $this->add($steps, 'plan_norm');
        if (($opts['need_input'] ?? false) === true) $this->add($steps, 'plan_ask');
        if ($steps === []) {
            $this->add($steps, 'plan_independent');
            $this->add($steps, 'plan_source');
        }
        return $this->limit($steps);
    }

    /** Фраза низкой уверенности: вариант остаётся, причина и план названы (шаблон данных low_confidence). */
    public function lowText(string $claim, string $why, array $plan, ?int $pct = null): string
    {
        // Найдено в источниках, но уверенность низкая: процент — из (s, c) главного утверждения (L-291m).
        $key = $pct !== null && $this->word('low_found', '') !== '' ? 'low_found' : 'low_confidence';
        return $this->fill($this->word($key, 'I do not know exactly; most likely {claim} because {why}; to check: {check}'),
            ['claim' => $claim, 'why' => $why, 'check' => $this->planText($plan), 'pct' => (string)($pct ?? '')]);
    }

    /** Хвост плана для случая, когда честная фраза происхождения уже сказана (например, предложение модели). */
    public function planTail(array $plan): string
    {
        return $this->fill($this->word('plan_tail', 'to check: {check}'), ['check' => $this->planText($plan)]);
    }

    /** Шаги плана одной строкой через разделитель данных. */
    public function planText(array $plan): string
    {
        $plan = array_values(array_filter(array_map(static fn($s): string => trim((string)$s), $plan), static fn(string $s): bool => $s !== ''));
        if ($plan === []) return $this->word('plan_unknown', 'check once more');
        return implode($this->word('plan_sep', '; '), $plan);
    }

    /**
     * Отказ искать (37 §4): код причины → почему; что Рита знает сама; что проверит, если поиск разрешат.
     * → {code, why, knows, next, steps}. Ни «не знаю», ни выдумки: только находка и план.
     */
    public function refusal(string $code, ?string $knownText, array $plan): array
    {
        $key = $this->refusalKey($code);
        $why = $this->word($key, 'search is not allowed');
        $knows = $knownText === null || trim($knownText) === ''
            ? $this->word('refuse_nothing', 'I have nothing of my own on this yet')
            : $this->fill($this->word('refuse_knows', 'what I have on this: {claim}'), ['claim' => $knownText]);
        $next = $this->fill($this->word('refuse_next', 'if search is allowed, first I will check: {check}'), ['check' => $this->planText($plan)]);
        return ['code' => $this->normalize($code), 'why' => $why, 'knows' => $knows, 'next' => $next, 'steps' => $plan];
    }

    /** Код отказа из данных: запрет человека, нет сети, опасный вопрос, иначе — общий запрет. */
    private function refusalKey(string $code): string
    {
        $c = strtolower($this->normalize($code));
        if (str_contains($c, 'person') || str_contains($c, 'owner') || str_contains($c, 'human') || str_contains($c, 'prohibit')) return 'refuse_person';
        if (str_contains($c, 'net') || str_contains($c, 'offline') || str_contains($c, 'connect')) return 'refuse_network';
        if (str_contains($c, 'safety') || str_contains($c, 'danger') || str_contains($c, 'unsafe')) return 'refuse_safety';
        return 'refuse_unknown';
    }

    /** Есть ли прямое опровержение главного утверждения. */
    private function hasRefute(array $main): bool
    {
        foreach ((array)($main['evidence'] ?? []) as $e)
            if (is_array($e) && (string)($e['sign'] ?? '') === 'refute') return true;
        return false;
    }

    /** Есть ли среди свидетельств норма, справочник или каталог — тогда проверка идёт сверкой с нормой. */
    private function hasNorm(array $main): bool
    {
        foreach ((array)($main['evidence'] ?? []) as $e) {
            if (!is_array($e)) continue;
            $kind = strtolower((string)($e['origin_kind'] ?? ''));
            $title = strtolower((string)($e['title'] ?? ''));
            if (in_array($kind, ['standard', 'norm', 'book', 'reference', 'catalog'], true)) return true;
            if ($kind === 'primary' && $title !== '') return true;
        }
        return false;
    }

    /** Добавить шаг-код, если он непустой и ещё не встречался. */
    private function add(array &$steps, string $key): void
    {
        $value = trim($this->word($key, ''));
        if ($value !== '' && !in_array($value, $steps, true)) $steps[] = $value;
    }

    /** Не больше max_plan шагов из данных. */
    private function limit(array $steps): array
    {
        $max = max(1, (int)$this->word('max_plan', (string)self::DEFAULT_MAX_PLAN));
        return array_slice(array_values($steps), 0, $max);
    }

    /** Код отказа латиницей: нижний регистр, без разделителей, стабильный. */
    private function normalize(string $code): string
    {
        $code = strtolower(trim($code));
        $code = preg_replace('/[^a-z0-9]+/', '-', $code) ?? '';
        return trim($code, '-');
    }

    /** Слово словаря research.answer или запасное ASCII-значение. */
    private function word(string $key, string $fallback): string
    {
        if ($this->words === null) {
            $this->words = [];
            foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'research.answer' AND version = 1 ORDER BY n") as $r)
                $this->words[(string)$r['key_name']] = (string)$r['dir'];
        }
        return $this->words[$key] ?? $fallback;
    }

    /** Подстановка {claim}, {why}, {check} в шаблон-строку данных. */
    private function fill(string $tpl, array $vars): string
    {
        $search = [];
        $replace = [];
        foreach ($vars as $k => $v) {
            $search[] = '{' . $k . '}';
            $replace[] = (string)$v;
        }
        return trim(str_replace($search, $replace, $tpl));
    }
}