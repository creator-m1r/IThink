<?php
declare(strict_types=1);

/**
 * Значение многозначного слова по контексту (Rita/docs/25-MIND.md, раздел 4.7): у слова несколько понятий — «сила»
 * физическая и силы человека, — и выбирается то, что подходит реплике и разговору:
 *
 *   1. событие: у понятия (или его рода) есть событие с глаголом реплики — «силы восстанавливаются» → силы человека;
 *   2. кольца близости: понятие ближе к остальным понятиям реплики и к теме разговора — «сила тока» и «сила воли»;
 *      понятие контекста, которое само вид кандидата («двигатель — машина»), доводом за кандидата не считается;
 *   3. иначе — первое по порядку значений (rita_sense n): прежнее поведение не меняется без причины.
 *
 * Кандидаты — значения слова (rita_sense) и контейнеры картины мира с тем же главным словом без уточнений. Кольца
 * строятся, только если слово действительно многозначно, — обычная реплика ничего не платит.
 */
final class RitaSense
{
    private ?RitaRings $rings = null;

    public function __construct(private RitaMemory $mem, private RitaWord $word, private RitaWorld $world, private RitaTrace $trace, private int $budget = 300) {}

    /**
     * Выбрать понятие для слова. → [понятие, причина] или null — слово однозначно или не из картины мира.
     * @param list<string> $context понятия реплики и тема разговора — семена колец
     */
    public function choose(string $lemma, ?string $verb, array $context): ?array
    {
        $cands = [];
        foreach ($this->word->senses($lemma) as $s) if (($s['class'] ?? '') === 'object' && $this->world->concept((string)$s['concept']) !== null) $cands[] = (string)$s['concept'];
        foreach ($this->world->byHead($lemma) as $c) $cands[] = $c;
        $cands = array_values(array_unique($cands));
        // 0. Область (D-672m): в реплике названа область знаний — понятие самой области или понятие, чей род — наука,
        // деятельность, искусство… (sense.field_genus): «в программировании», «в статистике», «в музыке». Значение слова
        // из этой области побеждает: сначала голые значения; ни одно не в области — вид с признаком или дополнением
        // («мышь в программировании» — компьютерная мышь, «корень в математике» — квадратный корень). Одно — оно;
        // несколько — среди них решают событие и кольца; ни одного — как прежде. Обычное понятие рядом («курица — это
        // птица?») областью не считается.
        $byDomain = false;
        $kinds = $this->world->kindsByHead($lemma);
        $pool = array_values(array_unique(array_merge($cands, $kinds)));
        if (count($pool) >= 2 && $context !== []) {
            $ctxDoms = [];
            foreach (array_diff($context, $pool) as $c) if ($this->isField((string)$c)) foreach ($this->domainsOf((string)$c, true) as $d) $ctxDoms[$d] = true;
            if ($ctxDoms !== []) {
                $in = fn(array $list) => array_values(array_filter($list, fn($c) => $this->overlap($this->domainsOf($c, false), array_keys($ctxDoms))));
                $hits = $in($cands);
                if ($hits === []) $hits = $in(array_values(array_diff($kinds, $cands)));
                if (count($hits) === 1) {
                    $this->trace->step('mind', 'mind.sense@1', "«{$lemma}»: " . implode(', ', $pool) . " → {$hits[0]} (область)");
                    return [$hits[0], 'область'];
                }
                if (count($hits) > 1) { $cands = $hits; $byDomain = true; }
            }
        }
        if (count($cands) < 2) return null;
        $best = null; $bestKey = null; $why = null;
        $ring = null;
        foreach ($cands as $k => $c) {
            $byEvent = $verb !== null && $verb !== 'none' && $this->world->eventByVerb($c, $verb) !== null;
            if (!$byEvent && $ring === null && $context !== []) {
                $this->rings ??= new RitaRings($this->mem, $this->trace, $this->budget);
                $ring = $this->rings->around(array_values(array_diff($context, $cands)), 2);
            }
            $r = $ring[$c]['ring'] ?? 9;
            // Кандидат — часть целого из реплики («язык человека»: язык — часть пищеварительной системы человека) — довод
            // сильнее колец (П-159, E-82); части ищутся вглубь на три шага, с наследованием.
            if (!$byEvent) foreach ($context as $s) if ($s !== $c && $this->partWithin($c, $s)) { $r = 0; break; }
            // Понятие контекста — вид кандидата («двигатель — машина»): это не довод, что речь о роде.
            foreach ($context as $s) if ($s !== $c && $this->world->isa($s, $c)) { $r = 9; break; }
            // При равных доводах пустое имя из выгрузки или диалога уступает: нет ни статуса базы, ни определения (L-168).
            $empty = (string)($this->world->concept($c)['status'] ?? '') !== 'kb' && $this->mem->value('SELECT 1 FROM rita_essence WHERE concept = ? AND n = 1', [$c]) === null;
            $trust = $empty ? 1 : 0;
            $key = [$byEvent ? 0 : 1, $byEvent ? 0 : $r, $trust, $k];
            if ($bestKey === null || $key < $bestKey) { $best = $c; $bestKey = $key; $why = $byEvent ? "событие с глаголом «{$verb}»" : ($r < 9 ? "кольцо {$r} от темы" : 'первое значение'); }
        }
        if ($byDomain && $why === 'первое значение') $why = 'область';   // среди значений области — довод области
        $this->trace->step('mind', 'mind.sense@1', "«{$lemma}»: " . implode(', ', $cands) . " → {$best} ({$why})");
        return [$best, $why];
    }

    private ?array $domPath = null;

    /**
     * Самые узкие области понятия (внутри одного понятия область, под которой лежит другая его область, не в счёт:
     * «литература» — культура/литература, а не вся культура); $asField — ещё и области, чьё понятие — оно само.
     */
    private function domainsOf(string $c, bool $asField): array
    {
        if ($this->domPath === null) {
            $this->domPath = [];
            foreach ($this->mem->rows('SELECT id, path, concept FROM rita_domain') as $r) $this->domPath[(string)$r['id']] = [(string)$r['path'], (string)($r['concept'] ?? '')];
        }
        $ids = array_column($this->mem->rows('SELECT domain FROM rita_domain_member WHERE concept = ?', [$c]), 'domain');
        if ($asField) foreach ($this->domPath as $id => [$p, $dc]) if ($dc === $c) $ids[] = $id;
        $out = [];
        foreach (array_unique($ids) as $x) {
            $px = $this->domPath[$x][0] ?? '';
            if ($px === '') continue;
            $under = false;
            foreach ($ids as $y) { $py = $this->domPath[$y][0] ?? ''; if ($py !== $px && $py !== '' && str_starts_with($py . '/', $px . '/')) { $under = true; break; } }
            if (!$under) $out[] = (string)$x;
        }
        return $out;
    }

    private ?array $fieldGenus = null;

    /**
     * Понятие называет область знаний: его род — из sense.field_genus (наука, деятельность, искусство…). Понятие области
     * в rita_domain само по себе не довод: «человек» — понятие области, но «язык человека» — не вопрос об области.
     */
    private function isField(string $c): bool
    {
        $this->fieldGenus ??= array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'sense.field_genus' AND version = 1 ORDER BY n"), 'key_name');
        foreach ($this->fieldGenus as $g) if ($c !== (string)$g && $this->world->isa($c, (string)$g)) return true;
        return false;
    }

    /** Области вложены одна в другую или совпадают. */
    private function overlap(array $a, array $b): bool
    {
        foreach ($a as $x) foreach ($b as $y) {
            $px = $this->domPath[$x][0] ?? ''; $py = $this->domPath[$y][0] ?? '';
            if ($px !== '' && $py !== '' && ($px === $py || str_starts_with($px . '/', $py . '/') || str_starts_with($py . '/', $px . '/'))) return true;
        }
        return false;
    }

    /** Часть ли $part целого $whole: has_part целого (с наследованием) вглубь до трёх шагов. */
    private function partWithin(string $part, string $whole, int $depth = 3): bool
    {
        $seen = [$whole => true]; $front = [$whole];
        for ($d = 0; $d < $depth && $front !== []; $d++) {
            $next = [];
            foreach ($front as $w) foreach ($this->world->relations($w, 'has_part') as $r) {
                $o = (string)$r['obj'];
                if ($o === $part) return true;
                if (!isset($seen[$o])) { $seen[$o] = true; $next[] = $o; }
            }
            $front = $next;
        }
        return false;
    }
}
