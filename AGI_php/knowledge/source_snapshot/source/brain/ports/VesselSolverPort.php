<?php
declare(strict_types=1);

require_once __DIR__ . '/../competences/engineering/solvers/RitaShellVesselSolver.php';

/**
 * Порт решателя сосудов и аппаратов (RitaShellVesselSolver, Rita/docs/84-ENG-SOLVERS.md): сцена — обечайка, днище,
 * вакуум с кольцами жёсткости и/или отверстия штуцеров — уходит в решатель вместе с памятью, а обратно приходит
 * ответ по контракту solver.vessel. Порт базу сам не читает: коэффициенты шва, коррозии, днищ, устойчивости,
 * запасы [σ] и диаметр отверстия без укрепления решатель получает через общий контекст.
 */
final class VesselSolverPort extends RitaPort
{
    public const NAME = 'solver.vessel';
    public const AREA = '';
    public const ABOUT = '';
    public const IN = ['scene' => 'array'];
    public const OUT = 'solver.vessel';
    public const USES = [];
    public const FILES = ['Rita/brain/competences/engineering/solvers/RitaShellVesselSolver.php', 'Rita/docs/84-ENG-SOLVERS.md'];
    public const SAMPLE = ['scene' => [
        'shell' => ['D' => 1000.0, 'p' => 1.6, 'sigma' => 160.0, 'phi' => 1.0, 'c1' => 1.0, 'c2' => 0.0, 'c3' => 0.0, 'E' => 200000.0],
        'head' => ['kind' => 'elliptic_2_1', 'height' => 250.0],
        'vacuum' => ['p' => 0.05, 'length' => 2000.0, 'rings' => ['count' => 3]],
        'nozzles' => [['tag' => 'N1', 'd' => 80.0, 's_nozzle' => 10.0, 'length' => 200.0,
            'pad' => ['width' => 100.0, 'thickness' => 6.0]]],
    ]];

    protected function run(array $in): mixed
    {
        return (new RitaShellVesselSolver($this->ctx->mem))->solve($in['scene']);
    }

    /** Паспорт: область и назначение берутся из контракта (JSON — данные), потому что в PHP им места нет. */
    public static function passport(): array
    {
        $p = parent::passport();
        $file = dirname(__DIR__, 3) . '/Rita/contracts/solver.vessel.json';
        $c = is_file($file) ? json_decode((string)file_get_contents($file), true) : null;
        if (is_array($c)) { $p['area'] = (string)($c['area'] ?? ''); $p['about'] = (string)($c['about'] ?? ''); }
        return $p;
    }
}
