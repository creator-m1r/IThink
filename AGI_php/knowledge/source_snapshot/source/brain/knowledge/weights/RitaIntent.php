<?php
declare(strict_types=1);

/**
 * Намерение в контексте (Rita/docs/53-ASPECTS.md, раздел 6, D-275r): что с предметом делают в контексте ради намерения —
 * «в экологии лес считают (учёт)», «в учёбе орфографическую ошибку проверяют». Не назначение предмета (used_for): ответ
 * «для чего нужен лес?» его не берёт, ответ «что делают с лесом?» — берёт, с контекстом.
 */
final class RitaIntent
{
    public function __construct(private RitaMemory $mem) {}

    /** Принятые строки для предмета: [[act, context, where_ru, intent, example, source]]; question — только с $all. */
    public function of(string $subj, bool $all = false): array
    {
        return $this->mem->rows('SELECT act, context, where_ru, intent, example, status, source FROM rita_intent WHERE subj = ?' . ($all ? '' : " AND status = 'kb'") . ' ORDER BY where_ru, act', [$subj]);
    }

    /** По контексту: [where_ru => [act]] — для речи «В экологии лес считают». */
    public function byWhere(string $subj): array
    {
        $out = [];
        foreach ($this->of($subj) as $r) $out[(string)$r['where_ru']][] = (string)$r['act'];
        return $out;
    }

    /** Проверка строк источника: предмет и действие есть, намерение из словаря, пример по-русски. → [ошибки] */
    public function check(RitaWorld $w, string $source = ''): array
    {
        $terms = array_column($this->mem->rows('SELECT id FROM rita_intent_term'), 'id');
        $err = [];
        foreach ($this->mem->rows('SELECT * FROM rita_intent WHERE source LIKE ?', [$source . '%']) as $r) {
            $k = "{$r['subj']} {$r['act']} ({$r['where_ru']})";
            if ($w->concept((string)$r['subj']) === null) $err[] = "{$k}: нет понятия {$r['subj']}";
            if ($w->concept((string)$r['act']) === null) $err[] = "{$k}: нет действия {$r['act']}";
            if (!in_array($r['intent'], $terms, true)) $err[] = "{$k}: нет намерения {$r['intent']} (rita_intent_term)";
            if (mb_strlen(trim((string)$r['example'])) < 4 || preg_match('/[A-Za-z0-9]/', (string)$r['example'])) $err[] = "{$k}: пример — по-русски, без цифр и латиницы";
            if (!preg_match('/^(в|во|на|при) /u', (string)$r['where_ru'])) $err[] = "{$k}: контекст говорится с предлогом («в экологии», «на уроке»)";
        }
        return $err;
    }
}
