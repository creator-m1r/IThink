<?php
declare(strict_types=1);

/**
 * Структурная аналогия (Rita/docs/82-CONSCIOUS-V2.md, D-427m; Rita/ai-engineer/24-MIND-UPGRADE-ARCHITECTURE.md, раздел 2).
 *
 * Процесс описывается не словами, а набором универсальных схем (proc:a_transfer, proc:a_accumulation, proc:a_separation,
 * proc:a_threshold…). Два процесса из совсем разных отраслей, у которых совпадают схемы и классы ролей, — структурные
 * аналоги: приём, найденный в одной ветви, переносится в другую с сохранением ролей.
 *
 * Перенос приёма (карточка f8-1-2, D-472r): remedies — что предотвращает процесс; нет своего средства — средства
 * структурных аналогов из других отраслей (общая схема proc:a_*, ближе по схемам и ролям — выше), с пометкой
 * «гипотеза»; problemOf — процесс, названный словами вопроса («перегрев двигателя», «ржавчина»).
 * Класс только читает картину мира: он не пишет связей, не создаёт понятий и не выдаёт окончательных решений.
 */
final class RitaAnalogyEngine
{
    private const SCHEMA_PREFIX = 'proc:a_';

    public function __construct(private RitaMemory $mem, private ?RitaWorld $world = null) {}

    /** Универсальные схемы процесса: только proc:a_*. */
    public function schemas(string $process): array
    {
        return array_values(array_filter(array_map('strval', array_column(
            $this->mem->rows("SELECT target FROM rita_process_link WHERE process = ? AND rel = 'is_a' ORDER BY target", [$process]), 'target')),
            static fn(string $t) => str_starts_with($t, self::SCHEMA_PREFIX)));
    }

    /** Понятие процесса (связь concept). */
    public function conceptOf(string $process): ?string
    {
        $c = $this->mem->value("SELECT target FROM rita_process_link WHERE process = ? AND rel = 'concept' ORDER BY target LIMIT 1", [$process]);
        return $c === null || $c === '' ? null : (string)$c;
    }

    /** Область процесса: через его понятие и членство понятия в области. */
    public function domainOf(string $process): ?string
    {
        $c = $this->conceptOf($process);
        if ($c === null) return null;
        $d = $this->mem->value('SELECT domain FROM rita_domain_member WHERE concept = ? ORDER BY domain LIMIT 1', [$c]);
        return $d === null || $d === '' ? null : (string)$d;
    }

    /** Классы ролей процесса: роль → класс понятия. */
    public function roleShape(string $process): array
    {
        $out = [];
        foreach ($this->mem->rows('SELECT role, class FROM rita_process_role WHERE process = ? ORDER BY role', [$process]) as $r) $out[(string)$r['role']] = (string)$r['class'];
        return $out;
    }

    /**
     * Структурные аналоги процесса: общие схемы и совпадение классов ролей.
     * → list<{process, name, domain, shared, role_match, score}>
     */
    public function analogues(string $process, int $limit = 5, bool $otherDomainOnly = true): array
    {
        $mine = $this->schemas($process);
        if ($mine === []) return [];
        $domain = $this->domainOf($process);
        $shape = array_values($this->roleShape($process));
        $rows = $this->mem->rows('SELECT process, COUNT(*) AS shared FROM rita_process_link WHERE rel = ' . "'is_a'" . ' AND target IN (' . implode(',', array_fill(0, count($mine), '?')) . ') AND process <> ? GROUP BY process ORDER BY shared DESC, process',
            [...$mine, $process]);
        $out = [];
        foreach ($rows as $r) {
            $p = (string)$r['process'];
            $theirs = $this->schemas($p);
            if ($theirs === []) continue;
            $d = $this->domainOf($p);
            if ($otherDomainOnly && $d !== null && $domain !== null && $d === $domain) continue;
            $theirShape = array_values($this->roleShape($p));
            $roleMatch = $shape === [] || $theirShape === [] ? 0.0 : count(array_intersect($shape, $theirShape)) / max(1, count(array_unique([...$shape, ...$theirShape])));
            $jac = count(array_intersect($mine, $theirs)) / max(1, count(array_unique([...$mine, ...$theirs])));
            $out[] = ['process' => $p, 'name' => (string)($this->mem->value('SELECT name_ru FROM rita_process WHERE id = ?', [$p]) ?? $p),
                'domain' => $d, 'shared' => array_values(array_intersect($mine, $theirs)), 'role_match' => round($roleMatch, 4),
                'score' => round(0.6 * $jac + 0.4 * $roleMatch, 4)];
        }
        usort($out, static fn(array $a, array $b) => $b['score'] <=> $a['score'] ?: strcmp($a['process'], $b['process']));
        return array_slice($out, 0, max(1, min(20, $limit)));
    }

    /** Процесс, названный в тексте: слово текста → понятие → процесс этого понятия (самый богатый схемами). */
    public function processOfText(string $text): ?string
    {
        $words = array_values(array_filter(preg_split('/[^\p{L}\p{N}-]+/u', mb_strtolower($text), -1, PREG_SPLIT_NO_EMPTY) ?: [],
            static fn(string $w) => mb_strlen($w) >= 4));
        if ($words === []) return null;
        $best = null; $bestN = -1;
        foreach ($words as $w) {
            $concepts = [];
            if ($this->world !== null && ($c = $this->world->findByName($w, [])) !== null) $concepts[] = $c;
            $concepts = array_merge($concepts, array_map('strval', array_column($this->mem->rows('SELECT id FROM rita_concept WHERE head = ? LIMIT 5', [$w]), 'id')));
            foreach (array_unique($concepts) as $c) {
                foreach ($this->mem->rows("SELECT process FROM rita_process_link WHERE rel = 'concept' AND target = ? ORDER BY process", [$c]) as $r) {
                    $n = count($this->schemas((string)$r['process']));
                    if ($n > $bestN) { $bestN = $n; $best = (string)$r['process']; }
                }
            }
        }
        return $best;
    }

    /** Кандидат-аналогия для подцели — во временную память сеанса, не в постоянную. */
    public function remember(string $session, string $subject, string $process, array $analogues): void
    {
        if ($analogues === []) return;
        $evidence = (string)json_encode(['process' => $process, 'analogues' => array_slice($analogues, 0, 5)], JSON_UNESCAPED_UNICODE);
        $this->mem->exec('REPLACE INTO rita_conscious_candidate (session_id, kind, target, state, evidence, created_cycle, next_review) VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$session, 'analogy', mb_substr('analogy:' . $subject, 0, 160), 'pending', $evidence, 0, 0]);
    }

    /** Перенос приёма: соответствие ролей по классам понятий. → list<{from, to, class}> */
    public function transfer(string $from, string $to): array
    {
        $a = $this->roleShape($from); $b = $this->roleShape($to);
        $out = [];
        foreach ($a as $roleA => $classA) foreach ($b as $roleB => $classB) if ($classA === $classB && $roleA !== $roleB) { $out[] = ['from' => $roleA, 'to' => $roleB, 'class' => $classA]; break; }
        return $out;
    }

    // ── Перенос приёма (f8-1-2) ──────────────────────────────────────────────────────────────────────────────────

    private ?array $harm = null;

    /** Вредный ли процесс: строка rita_process_harm или вид failure; таблицы нет — только вид. */
    public function isHarm(string $process): bool
    {
        if ($this->harm === null) {
            $this->harm = [];
            try { foreach ($this->mem->rows('SELECT process FROM rita_process_harm') as $r) $this->harm[(string)$r['process']] = true; } catch (Throwable) {}
            foreach ($this->mem->rows("SELECT id FROM rita_process WHERE kind = 'failure'") as $r) $this->harm[(string)$r['id']] = true;
        }
        return isset($this->harm[$process]);
    }

    /** Что предотвращает процесс (связь prevents), в том числе его род (ржавление железа — коррозия). → list<process> */
    public function preventers(string $process): array
    {
        $targets = [$process];
        foreach ($this->mem->rows("SELECT target FROM rita_process_link WHERE process = ? AND rel = 'is_a' ORDER BY target", [$process]) as $r) {
            $t = (string)$r['target'];
            if (!str_starts_with($t, self::SCHEMA_PREFIX)) $targets[] = $t;
        }
        $out = [];
        // Средство не может быть само вредным: засуха «предотвращает» наводнение, но средством от него не служит.
        foreach ($targets as $t) foreach ($this->mem->rows("SELECT process FROM rita_process_link WHERE rel = 'prevents' AND target = ? ORDER BY process", [$t]) as $r)
            if (!$this->isHarm((string)$r['process'])) $out[] = (string)$r['process'];
        return array_values(array_unique($out));
    }

    /**
     * Средства против процесса: свои (direct) и перенесённые по аналогии (analog: {remedy, against, shared, score}).
     * Аналог берётся из другой отрасли с общей схемой; свои средства есть — аналоги всё равно считаются, но идут вторыми.
     * → {process, direct: list<process>, analog: list<...>}
     */
    public function remedies(string $process, int $limit = 2): array
    {
        $direct = $this->preventers($process);
        $analog = [];
        $mine = $this->schemas($process);
        if ($mine !== []) {
            $domain = $this->domainOf($process);
            $shape = array_values($this->roleShape($process));
            $rows = $this->mem->rows("SELECT DISTINCT l.target AS against FROM rita_process_link l WHERE l.rel = 'prevents' ORDER BY l.target");
            foreach ($rows as $r) {
                $q = (string)$r['against'];
                // Учиться можно только у защиты от вредного: «перетренированность прерывает тренировочный цикл» — не приём.
                if ($q === $process || !$this->isHarm($q)) continue;
                $theirs = $this->schemas($q);
                $shared = array_values(array_intersect($mine, $theirs));
                if ($shared === []) continue;
                $d = $this->domainOf($q);
                if ($d !== null && $domain !== null && $d === $domain && $direct !== []) continue;
                $theirShape = array_values($this->roleShape($q));
                $roleMatch = $shape === [] || $theirShape === [] ? 0.0 : count(array_intersect($shape, $theirShape)) / max(1, count(array_unique([...$shape, ...$theirShape])));
                $jac = count($shared) / max(1, count(array_unique([...$mine, ...$theirs])));
                foreach ($this->preventers($q) as $z) {
                    if (in_array($z, $direct, true) || $z === $process) continue;
                    $analog[] = ['remedy' => $z, 'against' => $q, 'shared' => $shared, 'score' => round(0.7 * $jac + 0.3 * $roleMatch, 4)];
                }
            }
            usort($analog, static fn(array $a, array $b) => $b['score'] <=> $a['score'] ?: strcmp($a['remedy'], $b['remedy']));
            // Один приём на один аналог: разнообразие важнее повторов.
            $seen = []; $uniq = [];
            foreach ($analog as $a) { if (isset($seen[$a['against']])) continue; $seen[$a['against']] = true; $uniq[] = $a; }
            $analog = array_slice($uniq, 0, max(1, $limit));
        }
        return ['process' => $process, 'direct' => $direct, 'analog' => $analog];
    }

    /**
     * Процесс, названный словами: имя процесса целиком (все слова имени есть среди слов, по основе), длиннее — лучше;
     * иначе — процесс понятия слова (processOfText). Основа — первые пять букв: «перегрева» ~ «перегрев».
     */
    public function problemOf(array $words): ?string
    {
        $stem = static fn(string $w) => mb_substr(mb_strtolower($w), 0, 5);
        $have = [];
        foreach ($words as $w) if (mb_strlen((string)$w) >= 3) $have[$stem((string)$w)] = true;
        if ($have === []) return null;
        $best = null; $bestN = 0;
        foreach ($this->mem->rows('SELECT id, name_ru FROM rita_process ORDER BY id') as $r) {
            if (str_starts_with((string)$r['id'], self::SCHEMA_PREFIX)) continue;
            $name = array_values(array_filter(preg_split('/[^\p{L}\p{N}-]+/u', (string)$r['name_ru'], -1, PREG_SPLIT_NO_EMPTY) ?: [], static fn($w) => mb_strlen($w) >= 3));
            if ($name === []) continue;
            $all = true; foreach ($name as $w) if (!isset($have[$stem($w)])) { $all = false; break; }
            if ($all && count($name) > $bestN) { $bestN = count($name); $best = (string)$r['id']; }
        }
        return $best ?? $this->processOfText(implode(' ', $words));
    }

    /** Имя процесса для речи. */
    public function nameOf(string $process): string
    {
        return (string)($this->mem->value('SELECT name_ru FROM rita_process WHERE id = ?', [$process]) ?? $process);
    }
}
