<?php
declare(strict_types=1);

require_once __DIR__ . '/../competences/engineering/repair/RitaDesignRepair.php';

/**
 * Порт ремонта отказов (RitaDesignRepair, f7-1-1): кандидат и список нарушений уходят в ремонт, обратно приходит
 * ответ по контракту eng.repair — уровень ремонта (1|2|3|4|0), исправленный кандидат (patched_candidate) либо
 * строгое доказательство несовместности ТЗ (proof_infeasible, уровень 4, f7-1-4) с границей осуществимости и
 * минимальным изменением входного требования. Главный инженер (RitaChiefEngineer) зовёт ремонт только через этот
 * порт; порт сам базу не читает, контекст даёт RitaPorts.
 */
final class EngRepairPort extends RitaPort
{
    public const NAME = 'eng.repair';
    public const AREA = '';
    public const ABOUT = '';
    public const IN = ['candidate' => 'array', 'violations' => 'array', 'history' => '?array'];
    public const OUT = 'eng-repair';
    public const USES = [];
    public const FILES = ['Rita/brain/competences/engineering/repair/RitaDesignRepair.php',
        'Rita/brain/competences/engineering/repair/RitaRepairProofTrait.php',
        'Rita/brain/competences/engineering/solvers/RitaProfilePicker.php',
        'Rita/brain/competences/engineering/solvers/RitaFrameSolver.php', 'Rita/kb/99-repair-elasticity.sql',
        'Rita/ai-engineer/07-CHIEF-ENGINEER-LOOP.md'];
    public const SAMPLE = [
        'candidate' => ['id' => 'cand-1', 'design_vars' => [[
            'name' => 'beam', 'kind' => 'profile', 'series_kind' => 'tube_rect',
            'geometry' => ['id' => 'prof:30245_60x60x4', 'A' => 896.0, 'Iy' => 470699.0, 'Wy' => 15690.0, 'mass' => 7.0336, 'h' => 60.0],
            'roles' => ['Wy', 'Iy', 'A'],
        ]]],
        'violations' => [['id' => 'd0', 'kind' => 'deflection', 'target_ref' => 'frame', 'have' => 12.0, 'limit' => 8.0,
            'passed' => false, 'governing_vars' => ['delta_max', 'delta_limit']]],
        'history' => [],
    ];

    protected function run(array $in): mixed
    {
        return (new RitaDesignRepair($this->ctx->mem))->repair(
            (array)$in['candidate'],
            (array)($in['violations'] ?? []),
            (array)($in['history'] ?? [])
        );
    }

    /** Паспорт: область и назначение — из контракта (JSON — данные). */
    public static function passport(): array
    {
        $p = parent::passport();
        $file = dirname(__DIR__, 3) . '/Rita/contracts/eng-repair.json';
        $c = is_file($file) ? json_decode((string)file_get_contents($file), true) : null;
        if (is_array($c)) { $p['area'] = (string)($c['area'] ?? ''); $p['about'] = (string)($c['about'] ?? ''); }
        return $p;
    }
}
