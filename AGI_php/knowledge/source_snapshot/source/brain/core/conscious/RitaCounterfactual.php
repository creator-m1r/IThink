<?php
declare(strict_types=1);

/**
 * Мысленный опыт: контрфактическая проверка процесса в другой среде (Rita/docs/82-CONSCIOUS-V2.md, D-426m;
 * Rita/ai-engineer/24-MIND-UPGRADE-ARCHITECTURE.md, раздел 1).
 *
 * Один и тот же процесс с одними и теми же величинами прогоняется в нескольких средах exec:* существующим движком
 * динамики (RitaDynamics). Сравниваются состояние, сработавшие переходы, время последнего события и итоговые
 * величины. Различие — ответ на вопрос «а что будет на Луне / без воздуха / при другой температуре»; отсутствие
 * различия — основание снять рискованное допущение.
 *
 * Отказ узла в причинной сети (карточка f8-1-1, D-471r): ripple — что последует, если событие случится (вперёд по
 * rita_causal на несколько звеньев); knockout — что пропадёт, если узел исчезнет: следствие, у которого все причины
 * выбиты, не происходит и выбивает дальше; следствие с другими причинами остаётся, но держится только на них.
 *
 * Класс только считает: журнал опытов ведёт RitaDynamics, сцену и мир он не меняет.
 */
final class RitaCounterfactual
{
    public const MAX_RUNS = 8;

    public function __construct(private RitaMemory $mem, private ?RitaWorld $world = null) {}

    /**
     * Прогон одной сцены в нескольких средах. → {runs: {env: run}, diverges: ?bool, changes: list}
     * diverges = null, если сравнивать нечего (меньше двух разных сред).
     */
    public function sweep(array $scene, array $envs): array
    {
        $envs = array_values(array_unique(array_map('strval', $envs)));
        if ($envs === []) throw new InvalidArgumentException('no environments');
        foreach ($envs as $e) if ($this->mem->value('SELECT 1 FROM rita_exec_env WHERE id = ?', [$e]) === null) throw new InvalidArgumentException('unknown environment');
        $envs = array_slice($envs, 0, self::MAX_RUNS);
        $process = (string)($scene['process'] ?? '');
        if ($this->mem->value('SELECT 1 FROM rita_process WHERE id = ?', [$process]) === null) throw new InvalidArgumentException('unknown process');
        $dynamics = new RitaDynamics($this->mem, $this->world);
        $runs = [];
        foreach ($envs as $env) {
            $r = $dynamics->run(['process' => $process, 'env' => $env] + $scene);
            $fired = [];
            foreach ((array)$r['events'] as $ev) if (($ev['kind'] ?? '') === 'state') $fired[] = (string)$ev['text'];
            $tLast = 0.0;
            foreach ((array)$r['events'] as $ev) $tLast = max($tLast, (float)($ev['t'] ?? 0.0));
            $runs[$env] = ['state' => (array)$r['state'], 'fired' => $fired, 'final' => (array)$r['values'],
                'missing' => (array)$r['missing'], 't_last' => round($tLast, 3)];
        }
        $changes = []; $diverges = null;
        if (count($runs) >= 2) {
            $diverges = false;
            $baseEnv = array_key_first($runs);
            foreach ($runs as $env => $run) {
                if ($env === $baseEnv) continue;
                $d = $this->compare($runs[$baseEnv], $run);
                if ($d !== []) { $diverges = true; $changes[$env] = $d; }
            }
        }
        return ['scene' => $process, 'runs' => $runs, 'diverges' => $diverges, 'changes' => $changes];
    }

    /** Различие двух прогонов: состояния, сработавшие переходы, время и величины больше допуска. */
    public function compare(array $a, array $b): array
    {
        $out = ['state' => [], 'fired' => [], 'values' => []];
        foreach (array_unique([...array_keys((array)$a['state']), ...array_keys((array)$b['state'])]) as $k)
            if ((string)($a['state'][$k] ?? '') !== (string)($b['state'][$k] ?? '')) $out['state'][] = (string)$k;
        $fa = array_values((array)$a['fired']); $fb = array_values((array)$b['fired']);
        if ($fa !== $fb) $out['fired'] = ['a' => $fa, 'b' => $fb];
        if (abs((float)($a['t_last'] ?? 0) - (float)($b['t_last'] ?? 0)) > 1e-6) $out['t_last'] = [$a['t_last'], $b['t_last']];
        $keys = array_unique([...array_keys((array)$a['final']), ...array_keys((array)$b['final'])]);
        foreach ($keys as $k) {
            $va = $a['final'][$k] ?? null; $vb = $b['final'][$k] ?? null;
            if ($va === null || $vb === null) continue;
            $scale = max(1e-9, abs((float)$va), abs((float)$vb));
            if (abs((float)$va - (float)$vb) / $scale > 1e-4) $out['values'][(string)$k] = [$va, $vb];
        }
        return array_filter($out, static fn($v) => $v !== [] && $v !== null);
    }

    /**
     * Порог: как меняется исход при изменении одной величины сцены. → {key, points: list<{value, t_last, state}>, changed_at: ?float}
     */
    public function thresholdScan(array $scene, string $setKey, float $lo, float $hi, int $steps = 7): array
    {
        if ($steps < 2 || $steps > 12) throw new InvalidArgumentException('steps out of range');
        $envs = [(string)($scene['env'] ?? 'exec:earth_surface')];
        $base = null; $points = []; $changedAt = null;
        for ($i = 0; $i < $steps; $i++) {
            $x = $lo + ($hi - $lo) * $i / ($steps - 1);
            $s = $scene; $s['set'] = (array)($scene['set'] ?? []); $s['set'][$setKey] = $x;
            $sw = $this->sweep($s, $envs);
            $run = reset($sw['runs']);
            $sig = json_encode([$run['state'], $run['fired']]);
            $points[] = ['value' => round($x, 6), 't_last' => $run['t_last'], 'state' => $run['state']];
            if ($base === null) $base = ['sig' => $sig, 't' => $run['t_last']];
            elseif ($changedAt === null && ($sig !== $base['sig'] || abs($run['t_last'] - $base['t']) > 0.5)) $changedAt = round($x, 6);
        }
        return ['key' => $setKey, 'points' => $points, 'changed_at' => $changedAt];
    }

    // ── Отказ узла в причинной сети (f8-1-1) ─────────────────────────────────────────────────────────────────────

    /**
     * Что последует, если события случатся: следствия по звеньям (не больше $width на узел, порядок n в rita_causal).
     * → list<{ev, from, depth}> без повторов; сами события не входят.
     */
    public function ripple(array $events, int $depth = 3, int $width = 3): array
    {
        $depth = max(1, min(4, $depth)); $width = max(1, min(6, $width));
        $seen = array_fill_keys(array_map('strval', $events), true);
        $front = array_keys($seen); $out = [];
        for ($d = 1; $d <= $depth && $front !== []; $d++) {
            $next = [];
            foreach ($front as $node) foreach (array_slice($this->effectsOf($node), 0, $width) as $e) {
                if (isset($seen[$e])) continue;
                $seen[$e] = true; $out[] = ['ev' => $e, 'from' => $node, 'depth' => $d]; $next[] = $e;
            }
            $front = $next;
        }
        return $out;
    }

    /**
     * Что пропадёт, если узлы исчезнут: lost — следствия, все причины которых выбиты (каскадом до $depth звеньев);
     * weak — следствия, потерявшие часть причин: {ev, from, others: list<cause>} — они ещё бывают, но только от других.
     * → {removed, lost: list<{ev, from, depth}>, weak: list<{ev, from, others}>}
     */
    public function knockout(array $removed, int $depth = 3): array
    {
        $removed = array_values(array_unique(array_map('strval', $removed)));
        $dead = array_fill_keys($removed, true);
        $lost = []; $weak = [];
        $front = $removed;
        for ($d = 1; $d <= max(1, min(4, $depth)) && $front !== []; $d++) {
            $next = [];
            foreach ($front as $node) foreach ($this->effectsOf($node) as $e) {
                if (isset($dead[$e])) continue;
                $others = array_values(array_filter($this->causesOf($e), fn($c) => !isset($dead[$c])));
                if ($others === []) { $dead[$e] = true; $lost[] = ['ev' => $e, 'from' => $node, 'depth' => $d]; $next[] = $e; unset($weak[$e]); }
                elseif (!isset($weak[$e])) $weak[$e] = ['ev' => $e, 'from' => $node, 'others' => $others];
            }
            $front = $next;
        }
        // Потерявшее позже все причины уже в lost; в weak — только то, что держится на оставшихся.
        foreach (array_keys($weak) as $e) if (isset($dead[$e])) unset($weak[$e]);
        foreach ($weak as $e => $w) $weak[$e]['others'] = array_values(array_filter($w['others'], fn($c) => !isset($dead[$c])));
        return ['removed' => $removed, 'lost' => $lost, 'weak' => array_values(array_filter($weak, fn($w) => $w['others'] !== []))];
    }

    private array $effCache = [];
    private array $causeCache = [];

    private function effectsOf(string $ev): array
    {
        return $this->effCache[$ev] ??= array_map(fn($r) => (string)$r['effect'], $this->mem->rows('SELECT effect FROM rita_causal WHERE cause = ? ORDER BY n, effect', [$ev]));
    }

    private function causesOf(string $ev): array
    {
        return $this->causeCache[$ev] ??= array_map(fn($r) => (string)$r['cause'], $this->mem->rows('SELECT cause FROM rita_causal WHERE effect = ? ORDER BY n, cause', [$ev]));
    }
}
