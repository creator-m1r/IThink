<?php
declare(strict_types=1);

/**
 * Стороны явления (Rita/docs/53-ASPECTS.md, D-275r): предметная сущность (физическое, химическое, биологическое…) и среды
 * (в природе, в технике, в организме…) — слой поверх дерева родов. Понятие не переносят к другому роду, а дают ему стороны.
 * Стороны — от источника (rita_aspect, с примером) и по правилам (rita_aspect_rule: области знания, роды, следствия).
 * Нужны: род в ответе «что такое» (короткое замыкание — физическое явление, а не природное), ось вектора «стороны»
 * (похожие по сущности и среде из разных слоёв), перекрёстные связи.
 */
final class RitaAspect
{
    private ?array $terms = null;     // id → [kind, n, name_ru]
    private array $rules = [];
    private array $shown = [];        // genus → [[lacks, aspect, shown]]
    private array $cache = [];

    public function __construct(private RitaMemory $mem, private RitaWorld $world) {}

    private function load(): void
    {
        if ($this->terms !== null) return;
        $this->terms = [];
        foreach ($this->mem->rows('SELECT id, kind, n, name_ru FROM rita_aspect_term ORDER BY kind, n') as $r) $this->terms[$r['id']] = $r;
        $this->rules = $this->mem->rows('SELECT n, kind, pattern, aspect, unless_any FROM rita_aspect_rule WHERE on_ = 1 ORDER BY n');
        foreach ($this->mem->rows('SELECT genus, lacks, aspect, shown FROM rita_aspect_genus') as $r) $this->shown[$r['genus']][] = $r;
    }

    /**
     * Стороны понятия: [сторона => [доводы]]; довод — «источник: пример» или «правило N».
     * Источник сильнее правила: сторона от источника перечислена первой.
     */
    public function of(string $c): array
    {
        if (isset($this->cache[$c])) return $this->cache[$c];
        $this->load();
        $out = [];
        foreach ($this->mem->rows('SELECT aspect, example, source FROM rita_aspect WHERE concept = ? ORDER BY source, aspect', [$c]) as $r)
            $out[$r['aspect']][] = "{$r['source']}: {$r['example']}";
        $doms = array_column($this->mem->rows('SELECT domain FROM rita_domain_member WHERE concept = ?', [$c]), 'domain');
        foreach ($this->rules as $r) {
            $hit = match ($r['kind']) {
                'domain' => array_filter($doms, fn($d) => $d === $r['pattern'] || str_starts_with((string)$d, $r['pattern'] . '.')) !== [],
                'genus' => $this->world->isa($c, (string)$r['pattern']),
                default => false,
            };
            if ($hit) $out[$r['aspect']][] = "правило {$r['n']}";
        }
        // Следствия — после прямых сторон, по порядку правил.
        foreach ($this->rules as $r) {
            if ($r['kind'] !== 'implies' || !isset($out[$r['pattern']]) || isset($out[$r['aspect']])) continue;
            $unless = array_filter(array_map('trim', explode(',', (string)$r['unless_any'])));
            if (array_intersect($unless, array_keys($out)) === []) $out[$r['aspect']][] = "правило {$r['n']}";
        }
        return $this->cache[$c] = $out;
    }

    /** Стороны одного вида (essence | medium) по порядку терминов: частное — раньше общего. */
    public function kind(string $c, string $kind): array
    {
        $this->load();
        $a = array_filter(array_keys($this->of($c)), fn($x) => ($this->terms[$x]['kind'] ?? '') === $kind);
        usort($a, fn($x, $y) => (int)$this->terms[$x]['n'] <=> (int)$this->terms[$y]['n']);
        return array_values($a);
    }

    /** Главная сущность: от источника, иначе первая по порядку. */
    public function essence(string $c): ?string
    {
        $all = $this->of($c);
        $ess = $this->kind($c, 'essence');
        foreach ($ess as $e) foreach ($all[$e] as $why) if (!str_starts_with($why, 'правило')) return $e;
        return $ess[0] ?? null;
    }

    /**
     * Род для ответа: род называет среду (lacks), которой у понятия нет, — показывается вид по сущности (shown). Нет сторон —
     * род как есть (не знаем — не меняем).
     */
    public function shownGenus(string $c, string $genus): string
    {
        $this->load();
        if (!isset($this->shown[$genus])) return $genus;
        $all = $this->of($c);
        if ($all === []) return $genus;
        $ess = $this->essence($c);
        foreach ($this->shown[$genus] as $r) {
            if ($r['lacks'] !== '*' && isset($all[$r['lacks']])) continue;
            if ($r['aspect'] === $ess && $this->world->concept((string)$r['shown']) !== null) return (string)$r['shown'];
        }
        return $genus;
    }

    public function name(string $aspect): string { $this->load(); return (string)($this->terms[$aspect]['name_ru'] ?? $aspect); }

    /** Отчёт: сколько понятий с каждой стороной, сколько явлений без сторон. */
    public function report(): array
    {
        $this->load();
        $count = array_fill_keys(array_keys($this->terms), 0);
        $none = [];
        $phen = array_column($this->mem->rows("SELECT DISTINCT subj FROM rita_relation WHERE rel = 'is_a' AND obj IN ('obj:natural_phenomenon', 'obj:process', 'obj:phenomenon')"), 'subj');
        foreach ($phen as $c) {
            $a = $this->of((string)$c);
            if ($a === []) $none[] = $c;
            foreach (array_keys($a) as $x) if (isset($count[$x])) $count[$x]++;
        }
        $shown = 0;
        foreach ($phen as $c) if ($this->shownGenus((string)$c, 'obj:natural_phenomenon') !== 'obj:natural_phenomenon' && $this->world->isa((string)$c, 'obj:natural_phenomenon')) $shown++;
        return ['phenomena' => count($phen), 'count' => $count, 'without' => $none, 'shown' => $shown];
    }
}
