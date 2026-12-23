<?php
declare(strict_types=1);

require_once __DIR__ . '/../competences/engineering/solvers/RitaJointSolver.php';

/**
 * Порт решателя стыков (RitaJointSolver, Rita/docs/84-ENG-SOLVERS.md): сцена — группа болтов и/или контур углового
 * сварного шва — уходит в решатель вместе с памятью, а обратно приходит ответ по контракту solver.joint. Порт базу
 * сам не читает: всё, что решателю нужно от мира (площадь по резьбе, предел текучести, трение, β_f, R_wf и
 * коэффициенты затяжки), он получает через общий контекст.
 */
final class JointSolverPort extends RitaPort
{
    public const NAME = 'solver.joint';
    public const AREA = '';
    public const ABOUT = '';
    public const IN = ['scene' => 'array'];
    public const OUT = 'solver.joint';
    public const USES = [];
    public const FILES = ['Rita/brain/competences/engineering/solvers/RitaJointSolver.php', 'Rita/docs/84-ENG-SOLVERS.md'];
    public const SAMPLE = ['scene' => [
        'bolt_group' => [
            'bolts' => [[-50.0, -50.0], [50.0, -50.0], [50.0, 50.0], [-50.0, 50.0]],
            'loads' => ['Fx' => 10000.0, 'Qy' => 5000.0, 'Qz' => 3000.0, 'Mx' => 200000.0, 'My' => 100000.0, 'Mz' => 150000.0],
            'bolt' => ['class' => '8.8', 'designation' => 'M12x1.75'],
            'chi' => 0.3,
            'friction' => ['joint_kind' => 'bolt', 'surface' => 'steel', 'condition' => 'dry'],
        ],
        'weld' => [
            'segments' => [
                ['y1' => -50.0, 'z1' => -50.0, 'y2' => 50.0, 'z2' => -50.0],
                ['y1' => 50.0, 'z1' => -50.0, 'y2' => 50.0, 'z2' => 50.0],
                ['y1' => 50.0, 'z1' => 50.0, 'y2' => -50.0, 'z2' => 50.0],
                ['y1' => -50.0, 'z1' => 50.0, 'y2' => -50.0, 'z2' => -50.0],
            ],
            'leg' => 6.0,
            'steel_group' => 'group_1',
            'thickness' => 10.0,
            'process' => 'manual_arc',
            'loads' => ['Fx' => 10000.0, 'Qy' => 5000.0, 'Qz' => 3000.0, 'Mx' => 200000.0, 'My' => 100000.0, 'Mz' => 150000.0],
        ],
    ]];

    protected function run(array $in): mixed
    {
        return (new RitaJointSolver($this->ctx->mem))->solve($in['scene']);
    }

    /** Паспорт: область и назначение берутся из контракта (JSON — данные), потому что в PHP им места нет. */
    public static function passport(): array
    {
        $p = parent::passport();
        $file = dirname(__DIR__, 3) . '/Rita/contracts/solver.joint.json';
        $c = is_file($file) ? json_decode((string)file_get_contents($file), true) : null;
        if (is_array($c)) { $p['area'] = (string)($c['area'] ?? ''); $p['about'] = (string)($c['about'] ?? ''); }
        return $p;
    }
}
