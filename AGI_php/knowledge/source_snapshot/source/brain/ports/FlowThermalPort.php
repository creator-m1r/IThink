<?php
declare(strict_types=1);

require_once __DIR__ . '/../competences/engineering/solvers/RitaFlowThermalSolver.php';

/**
 * Порт решателя гидравлических и тепловых сетей (RitaFlowThermalSolver, Rita/docs/84-ENG-SOLVERS.md): сцена — узлы и
 * ветви сети, насос, жидкость, теплообмен — уходит в решатель вместе с памятью, а обратно приходит ответ по контракту
 * solver.flow. Порт базу сам не читает: плотность, вязкость, давление пара, теплоёмкость, запас NPSH, местные потери
 * и шероховатость решатель берёт из картины мира через общий контекст.
 */
final class FlowThermalPort extends RitaPort
{
    public const NAME = 'solver.flow';
    public const AREA = '';
    public const ABOUT = '';
    public const IN = ['scene' => 'array'];
    public const OUT = 'solver.flow';
    public const USES = [];
    public const FILES = ['Rita/brain/competences/engineering/solvers/RitaFlowThermalSolver.php', 'Rita/docs/84-ENG-SOLVERS.md'];
    public const SAMPLE = ['scene' => [
        'ambient_K' => 293.15,
        'fluid' => 'water',
        'network' => [
            'nodes' => [
                ['id' => 'tank', 'head' => 0.0, 'fixed' => true],
                ['id' => 'load', 'head' => 0.0, 'power_w' => 1500.0, 'limit_K' => 350.0],
            ],
            'branches' => [
                ['id' => 'pump', 'from' => 'tank', 'to' => 'load', 'kind' => 'pump',
                    'length_m' => 0.0, 'diameter_m' => 0.05,
                    'pump' => ['head0_m' => 20.0, 'a' => 5000.0, 'efficiency' => 0.7, 'npsh_r_m' => 4.0, 'suction_node' => 'tank']],
                ['id' => 'return', 'from' => 'load', 'to' => 'tank', 'length_m' => 20.0, 'diameter_m' => 0.05, 'zeta' => 2.0],
            ],
            'velocity_limit_mps' => 10.0,
        ],
        'thermal' => [
            'exchangers' => [
                ['id' => 'cooler', 'hot_node' => 'load', 'cold_node' => 'ambient', 'k_w_m2k' => 500.0, 'area_m2' => 0.5],
            ],
        ],
    ]];

    protected function run(array $in): mixed
    {
        return (new RitaFlowThermalSolver($this->ctx->mem))->solve($in['scene']);
    }

    /** Паспорт: область и назначение берутся из контракта (JSON — данные), потому что в PHP им места нет. */
    public static function passport(): array
    {
        $p = parent::passport();
        $file = dirname(__DIR__, 3) . '/Rita/contracts/solver.flow.json';
        $c = is_file($file) ? json_decode((string)file_get_contents($file), true) : null;
        if (is_array($c)) { $p['area'] = (string)($c['area'] ?? ''); $p['about'] = (string)($c['about'] ?? ''); }
        return $p;
    }
}
