<?php
declare(strict_types=1);

/**
 * Активация сущности (Rita/docs/56-COGNITIVE-ARCHITECTURES.md, D-281r) — переосмысление декларативной памяти ACT-R
 * (Anderson: A_i = B_i + Σ_j W_j·S_ji) и важности ECAN из OpenCog на сущностях картины мира:
 *   B_i  — базовая активация: укоренённость сущности в мире — ln(1 + связей + сутей) (в ACT-R — частота и давность
 *          использования; у нас пока частота «использования» сущности другими знаниями);
 *   S_ji — растекание от понятий контекста j к соседям i: S − ln(веер j) (эффект веера ACT-R: у источника с множеством
 *          связей каждая слабее), W_j = 1 / число источников.
 * Параметры — данные activation.method. Применение: выбор смысла многозначного слова при равных очках контекста — по
 * активации, а не по порядку загрузки файлов (LIMITS.md, L-10).
 */
final class RitaActivation
{
    private array $m = ['base_weight' => 1.0, 'S' => 2.0, 'spread_weight' => 1.0];
    private array $deg = [];

    public function __construct(private RitaMemory $mem)
    {
        try { foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'activation.method' AND version = 1") as $r) $this->m[(string)$r['key_name']] = (float)$r['dir']; }
        catch (Throwable) {}
    }

    /** Число связей и сутей сущности (веер). */
    public function fan(string $id): int
    {
        return $this->deg[$id] ??= (int)$this->mem->value('SELECT COUNT(*) FROM rita_relation WHERE subj = ? OR obj = ?', [$id, $id])
            + (int)$this->mem->value('SELECT COUNT(*) FROM rita_essence WHERE concept = ?', [$id]);
    }

    public function base(string $id): float { return log(1 + $this->fan($id)); }

    /** Растекание от понятий контекста к сущности: соседи по связи получают S − ln(веер источника). */
    public function spread(string $id, array $ctx): float
    {
        $ctx = array_values(array_filter($ctx, fn($c) => is_string($c) && $c !== $id));
        if ($ctx === []) return 0.0;
        $sum = 0.0;
        foreach ($ctx as $j) {
            $linked = $this->mem->value('SELECT 1 FROM rita_relation WHERE (subj = ? AND obj = ?) OR (subj = ? AND obj = ?)', [$j, $id, $id, $j]);
            if ($linked) $sum += max(0.0, $this->m['S'] - log(max(1, $this->fan($j))));
        }
        return $sum / count($ctx);
    }

    public function activation(string $id, array $ctx = []): float
    {
        return $this->m['base_weight'] * $this->base($id) + $this->m['spread_weight'] * $this->spread($id, $ctx);
    }

    /** Самая активная из сущностей (равенство — первая по порядку). */
    public function best(array $ids, array $ctx = []): ?string
    {
        $best = null; $bv = -INF;
        foreach ($ids as $id) { $a = $this->activation((string)$id, $ctx); if ($a > $bv + 1e-9) { $bv = $a; $best = (string)$id; } }
        return $best;
    }
}
