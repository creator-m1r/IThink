<?php
declare(strict_types=1);

/**
 * Движущая причина (D-175): почему сущность действует. У живых — мотив (ради чего), у неживого — движущая сила (под
 * действием чего). Поиск, когда причина не записана, — по слоям, от точного к общему:
 *   1. своя запись (rita_drive) для этого действия или близкого (вид и род действия);
 *   2. запись рода (водитель автобуса — водитель — специалист…);
 *   3. правило класса (rita_drive_rule): специалист — заработок и польза, животное — выживание, неживое — разность;
 *   4. аналогия: сущность, похожая по строению (RitaArch), у которой причина записана, — гипотеза «как у X».
 * Слои 3 и 4 — гипотезы (помечены). Вслух — только на прямой вопрос; в остальном причина учитывается в рассуждении.
 */
final class RitaMotive
{
    public function __construct(private RitaMemory $mem, private RitaWorld $world) {}

    /** → {kind, cause, why, origin, hypothesis} или null */
    public function driveOf(string $subject, ?string $act = null): ?array
    {
        $chain = $this->ancestors($subject);
        // 1–2. Своя запись и записи родов, ближние первыми; действие — то же, его вид или род.
        foreach ($chain as $i => $c) {
            foreach ($this->mem->rows('SELECT * FROM rita_drive WHERE subject = ? ORDER BY n', [$c]) as $r) {
                if ($act !== null && !$this->sameAct($act, (string)$r['act'])) continue;
                // Действие не названо: у рода запись о конкретном действии («человек едет») — не мотив вообще; только своя.
                if ($act === null && $i > 0) continue;
                return ['kind' => $r['kind'], 'cause' => $r['cause'], 'why' => $r['why_ru'], 'act' => $r['act'], 'origin' => $i === 0 ? 'своя' : 'род: ' . $this->head($c), 'hypothesis' => false];
            }
        }
        // 3. Правило класса.
        foreach ($chain as $c) {
            $r = $this->mem->row("SELECT * FROM rita_drive_rule WHERE class = ? AND (act = '*' OR act = ?) ORDER BY act DESC LIMIT 1", [$c, (string)$act]);
            if ($r !== null) return ['kind' => $r['kind'], 'cause' => $r['cause'], 'why' => $r['why_ru'], 'act' => $act, 'origin' => 'правило класса: ' . $this->head($c), 'hypothesis' => true];
        }
        // Неживое, чья родословная не дошла до «материи», — правило неживого.
        if (!$this->world->isa($subject, 'obj:living')) {
            $r = $this->mem->row("SELECT * FROM rita_drive_rule WHERE class = 'obj:matter' AND act = '*'");
            if ($r !== null) return ['kind' => $r['kind'], 'cause' => $r['cause'], 'why' => $r['why_ru'], 'act' => $act, 'origin' => 'правило неживого', 'hypothesis' => true];
        }
        // 4. Аналогия по строению.
        $arch = new RitaArch($this->mem, $this->world);
        foreach ($arch->similar($subject, 'structure', 5) as $s) {
            foreach ($this->mem->rows('SELECT * FROM rita_drive WHERE subject = ? ORDER BY n', [$s['id']]) as $r) {
                if ($act !== null && !$this->sameAct($act, (string)$r['act'])) continue;
                return ['kind' => $r['kind'], 'cause' => $r['cause'], 'why' => $r['why_ru'], 'act' => $r['act'], 'origin' => 'аналогия: как у «' . $this->head($s['id']) . '»', 'hypothesis' => true];
            }
        }
        return null;
    }

    /** Записана ли причина для сущности или её рода (не правило и не аналогия) — для ответа на прямой вопрос. */
    public function known(string $subject, ?string $act = null): ?array
    {
        $d = $this->driveOf($subject, $act);
        return $d !== null && !$d['hypothesis'] ? $d : null;
    }

    private function sameAct(string $a, string $b): bool
    {
        return $a === $b || $this->world->isa($a, $b) || $this->world->isa($b, $a);
    }

    /** Сама сущность и все её роды (обход в ширину), ближние первыми. */
    private function ancestors(string $id): array
    {
        $out = [$id]; $seen = [$id => true]; $level = [$id];
        for ($d = 0; $d < 8 && $level !== []; $d++) {
            $next = [];
            foreach ($level as $x) foreach ($this->mem->rows("SELECT obj FROM rita_relation WHERE subj = ? AND rel = 'is_a' ORDER BY n", [$x]) as $r)
                if (!isset($seen[$r['obj']])) { $seen[$r['obj']] = true; $next[] = (string)$r['obj']; $out[] = (string)$r['obj']; }
            $level = $next;
        }
        return $out;
    }

    private function head(string $id): string { return (string)($this->world->concept($id)['head'] ?? $id); }
}
