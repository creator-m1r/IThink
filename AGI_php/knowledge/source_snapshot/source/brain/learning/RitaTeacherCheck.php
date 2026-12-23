<?php
declare(strict_types=1);

/**
 * Самопроверка учителя (Rita/docs/45-TEACHER-STAGE.md, раздел 7; D-264m): правила, по которым Рита сама решает, можно ли
 * верить записанному учителем в песочницу, — до человека. Правила общие для любой темы: они говорят, как проверять,
 * а не что верно. Каждое правило — номер, имя и утверждение (RULES); замечание правила переводит строку песочницы в
 * check с причиной, совпадение со всеми — оставляет ok. Учитель, которого часто поправляют, теряет доверие: его новые
 * записи в этой области идут на проверку человеку сами (правило T9 — Рита учится на исходах проверок).
 *
 *   concept(row, genusId, existingId)  → [замечание…]   строка rita_stage_concept
 *   relation(row, existingId, rel, objId) → ?замечание   связь rita_stage_relation
 *   rule(row) → [замечание…]                            правило rita_stage_rule
 */
final class RitaTeacherCheck
{
    /** Правила самопроверки: [номер, имя, утверждение]. Порядок — от дешёвых к дорогим. */
    public const RULES = [
        ['T1', 'род — из долговременной памяти', 'родом может быть только понятие картины мира (kb, утверждённое, перенесённое), не временная заготовка new:*'],
        ['T2', 'род делится на виды', 'род — то, у чего в картине мира уже есть хотя бы два вида; понятие-одиночка родом не годится без человека'],
        ['T3', 'определение = род + отличие', 'главное слово определения «X — это Y …» — тот же род, что записан, его вид или его род; «набор», «последовательность», «совокупность» пропускаются к зависимому слову'],
        ['T4', 'род из той же ветви', 'род из соседней специальной ветви той же отрасли не годится (инструмент машиностроения — не род для понятия вычислительной техники); общие роды других отраслей — число, профессия — годятся'],
        ['T5', 'омоним не дополняется чужим смыслом', 'понятие с таким именем уже есть в другой области, и записанный род не сходится с его родом — это другой смысл: «дерево» ботаники не получает связей «дерева» программ'],
        ['T6', 'связь не переворачивает известную', 'нельзя записать «A состоит из B», если в картине мира B состоит из A или A — часть B; то же для «вид — род»'],
        ['T7', 'своё не подтверждает себя', 'значение связи, которое в картину мира принёс тот же учитель тем же запуском, не считается опорой: связь ждёт, пока значение не подтвердит другой источник'],
        ['T8', 'правило — о мире Риты, код — в примере', 'текст правила — русское утверждение, в котором названо хотя бы одно понятие картины мира; латиница и код — только в примере'],
        ['T10', 'род — ближайший, а не пустой', 'род «понятие», «предмет», «объект», «вещь», «явление» ничего не говорит о понятии: нужен ближайший род (RitaVerify::EMPTY_GENERA)'],
        ['T9', 'доверие учителю — по опыту', 'если в этой области у учителя отклонено больше трети из десяти и более решений, его новые записи идут на проверку человеку'],
    ];

    /** Слова-вместилища: «набор правил», «последовательность инструкций» — род по зависимому слову тоже допустим. */
    private const HOLDERS = ['набор', 'последовательность', 'совокупность', 'множество', 'группа', 'ряд', 'система', 'вид', 'тип', 'разновидность', 'способ', 'часть', 'форма'];

    public function __construct(private RitaMemory $mem, private RitaWorld $world, private RitaWord $word) {}

    /** Замечания к понятию песочницы. */
    public function concept(array $row, ?string $genusId, ?string $existing): array
    {
        $notes = [];
        $domain = (string)($row['domain'] ?? '');
        if ($genusId !== null) {
            if (in_array($this->name($genusId), RitaVerify::EMPTY_GENERA, true)) $notes[] = 'T10: род «' . $this->name($genusId) . '» слишком общий — нужен ближайший';
            if (!$this->longTerm($genusId)) $notes[] = 'T1: род «' . $this->name($genusId) . '» — временная заготовка, не понятие картины мира';
            elseif ($this->species($genusId) < 2) $notes[] = 'T2: у рода «' . $this->name($genusId) . '» в картине мира меньше двух видов';
            if (($g = $this->definitionGenus((string)$row['definition'])) !== null && !$this->sameLine($g, $genusId))
                $notes[] = "T3: в определении род «{$g['word']}», а записан «" . $this->name($genusId) . '»';
            if ($domain !== '' && ($gd = $this->domainsOf($genusId)) !== [] && !$this->related($domain, $gd) && $this->sameBranch($domain, $gd))
                $notes[] = 'T4: род «' . $this->name($genusId) . '» из другой ветви (' . implode(', ', array_slice($gd, 0, 2)) . ')';
        }
        if ($existing !== null && $domain !== '' && ($ed = $this->domainsOf($existing, 1)) !== [] && !$this->related($domain, $ed)
            && !($genusId !== null && ($existing === $genusId || $this->world->isa($existing, $genusId) || $this->world->isa($genusId, (string)($this->world->genus($existing) ?? '')))))
            $notes[] = 'T5: «' . $this->name($existing) . '» уже есть в другой области (' . implode(', ', array_slice($ed, 0, 2)) . ') — омоним, нужен свой смысл';
        if (($t = $this->distrust((string)($row['teacher'] ?? ''), $domain)) !== null) $notes[] = $t;
        return $notes;
    }

    /** Замечание к связи: переворот известной, опора только на своё. */
    public function relation(array $row, ?string $subj, string $rel, ?string $obj): ?string
    {
        if ($obj === null) return null;
        if ($subj !== null) {
            $back = ['has_part' => ['has_part', 'part_of'], 'part_of' => ['part_of', 'has_part'], 'is_a' => ['is_a']][$rel] ?? [];
            foreach ($back as $k => $r2) {
                // has_part A B и has_part B A — переворот; has_part A B и part_of A B — тоже (A — часть B, а не целое).
                [$s, $o] = $k === 0 ? [$obj, $subj] : [$subj, $obj];
                if ($this->mem->value('SELECT 1 FROM rita_relation WHERE subj = ? AND rel = ? AND obj = ?', [$s, $r2, $o]))
                    return 'T6: в картине мира связь обратная — ' . $this->name($s) . " {$r2} " . $this->name($o);
            }
            if ($rel === 'is_a' && $this->world->isa($obj, $subj)) return 'T6: «' . $this->name($obj) . '» уже вид «' . $this->name($subj) . '»';
        }
        $src = 'teacher:' . ($row['teacher'] ?? '') . ':' . ($row['run'] ?? '');
        $c = $this->world->concept($obj);
        if ($c !== null && ($c['source'] ?? '') === $src) return 'T7: значение «' . $this->name($obj) . '» принёс тот же учитель тем же запуском';
        return null;
    }

    /** Замечания к правилу области. */
    public function rule(array $row): array
    {
        $notes = [];
        $body = (string)($row['body'] ?? '');
        if (preg_match('/[A-Za-z]{2,}/', $body)) $notes[] = 'T8: в тексте правила латиница — код переносится в пример';
        $known = 0;
        foreach (preg_split('/[^\p{Cyrillic}-]+/u', mb_strtolower($body)) ?: [] as $t) {
            if (mb_strlen($t) < 4) continue;
            foreach ($this->word->analyze($t) as $a) if ($a['pos'] === 'NOUN' && $this->world->anyByHead((string)$a['lemma']) !== null) { $known++; break; }
            if ($known > 0) break;
        }
        if ($known === 0) $notes[] = 'T8: в правиле не названо ни одного понятия картины мира';
        if (($t = $this->distrust((string)($row['teacher'] ?? ''), (string)($row['domain'] ?? ''))) !== null) $notes[] = $t;
        return $notes;
    }

    // ── Опоры правил ──────────────────────────────────────────────────────────────────────────────────────────────

    private function longTerm(string $id): bool
    {
        return !str_starts_with($id, 'new:') && in_array($this->world->concept($id)['status'] ?? '', ['kb', 'confirmed', 'given', 'self'], true);
    }

    private function species(string $id): int
    {
        return (int)$this->mem->value("SELECT COUNT(DISTINCT subj) FROM rita_relation WHERE rel = 'is_a' AND obj = ? AND subj NOT LIKE 'new:%'", [$id]);
    }

    /** Главное слово определения после «—»: первое существительное в именительном; вместилище — с зависимым словом. */
    private function definitionGenus(string $def): ?array
    {
        $parts = preg_split('/\s[—–-]\s/u', $def, 2);
        if (count($parts) < 2) return null;
        $ws = preg_split('/[^\p{Cyrillic}-]+/u', mb_strtolower($parts[1])) ?: [];
        $head = null; $dep = null;
        foreach ($ws as $t) {
            if ($t === '' || $t === 'это') continue;
            $a = array_values(array_filter($this->word->analyze($t), fn($x) => $x['pos'] === 'NOUN'));
            if ($a === []) { if ($head !== null) break; continue; }
            if ($head === null) {
                $nom = array_values(array_filter($a, fn($x) => str_starts_with((string)$x['gram'], 'nom')));
                if ($nom === []) return null;
                $head = (string)$nom[0]['lemma'];
                if (!in_array($head, self::HOLDERS, true)) break;
                continue;
            }
            $dep = (string)$a[0]['lemma'];
            break;
        }
        // Вместилище без зависимого существительного («способ упорядочить») рода не называет — и не опровергает.
        if ($head === null || (in_array($head, self::HOLDERS, true) && $dep === null)) return null;
        return ['word' => $head, 'heads' => array_values(array_filter([$head, $dep]))];
    }

    /** Слово определения — тот же род, его вид или его род (по главному слову любого из понятий с этим именем). */
    private function sameLine(array $g, string $genusId): bool
    {
        $gh = (string)($this->world->concept($genusId)['head'] ?? '');
        foreach ($g['heads'] as $h) {
            if ($h === $gh) return true;
            foreach ($this->world->allByHead($h) as $c) if ($c === $genusId || $this->world->isa($c, $genusId) || $this->world->isa($genusId, $c)) return true;
        }
        return false;
    }

    /** Области понятия: свои, а нет — ближайшего рода с областью (до $depth шагов вверх). */
    private function domainsOf(string $id, int $depth = 4): array
    {
        for ($i = 0, $x = $id; $i < $depth && $x !== '' && $x !== 'obj:world'; $i++, $x = (string)($this->world->genus($x) ?? '')) {
            $d = array_column($this->mem->rows("SELECT DISTINCT domain FROM rita_domain_member WHERE concept = ? AND domain <> 'dom:world'", [$x]), 'domain');
            if ($d !== []) return $d;
        }
        return [];
    }

    /** Область $d — одна из $list, её предок или потомок. */
    private function related(string $d, array $list): bool
    {
        $up = fn(string $x): array => $this->ancestors($x);
        $mine = $up($d);
        foreach ($list as $o) if (in_array($o, $mine, true) || in_array($d, $up($o), true)) return true;
        return false;
    }

    /** Хотя бы одна из областей $list — в той же отрасли (второй уровень дерева), что $d. */
    private function sameBranch(string $d, array $list): bool
    {
        $top = function (string $x): ?string { $a = $this->ancestors($x); return $a[count($a) - 2] ?? null; };   // [.., отрасль, dom:world]
        $t = $top($d);
        foreach ($list as $o) if ($t !== null && $top($o) === $t) return true;
        return false;
    }

    private function ancestors(string $d): array
    {
        static $parent = null;
        $parent ??= array_column($this->mem->rows('SELECT id, parent FROM rita_domain'), 'parent', 'id');
        $out = [];
        for ($i = 0, $x = $d; $i < 8 && $x !== null && $x !== ''; $i++, $x = $parent[$x] ?? null) $out[] = $x;
        return $out;
    }

    /** T9: отклонённые и перенесённые решения учителя в области; больше трети отклонено из 10+ — недоверие. */
    private function distrust(string $teacher, string $domain): ?string
    {
        if ($teacher === '') return null;
        $n = $this->mem->rows("SELECT status, COUNT(*) k FROM rita_stage_concept WHERE teacher = ? AND domain = ? AND status IN ('rejected', 'transferred') GROUP BY status", [$teacher, $domain]);
        $k = array_column($n, 'k', 'status');
        $all = (int)($k['rejected'] ?? 0) + (int)($k['transferred'] ?? 0);
        return $all >= 10 && (int)($k['rejected'] ?? 0) * 3 > $all ? "T9: в этой области у учителя отклонено " . (int)$k['rejected'] . " из {$all} решений" : null;
    }

    private function name(string $c): string
    {
        $x = $this->world->concept($c);
        return $x !== null ? trim(($x['mods'] ? $x['mods'] . ' ' : '') . $x['head']) : $c;
    }
}
