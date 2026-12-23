<?php
declare(strict_types=1);

require_once __DIR__ . '/../competences/engineering/solvers/RitaFrame3DSolver.php';

/**
 * Порт решателя пространственной стержневой рамы (RitaFrame3DSolver, Rita/docs/84-ENG-SOLVERS.md): сцена — узлы
 * [x, y, z], стержни с E, G, A, Iy, Iz, J, опоры и нагрузки — уходит в решатель вместе с памятью, а обратно приходит
 * ответ по контракту solver.frame3d. Порт базу сам не читает: всё, что решателю нужно от мира, он получает через общий
 * контекст.
 */
final class Frame3DSolverPort extends RitaPort
{
    public const NAME = 'solver.frame3d';
    public const AREA = '';
    public const ABOUT = '';
    public const IN = ['scene' => 'array'];
    public const OUT = 'solver.frame3d';
    public const USES = [];
    public const FILES = ['Rita/brain/competences/engineering/solvers/RitaFrame3DSolver.php', 'Rita/docs/84-ENG-SOLVERS.md'];
    public const SAMPLE = ['scene' => [
        'nodes' => [[0.0, 0.0, 0.0], [1000.0, 0.0, 0.0]],
        'elements' => [['i' => 0, 'j' => 1, 'E' => 210000.0, 'G' => 80000.0, 'A' => 2000.0,
            'Iy' => 400000.0, 'Iz' => 400000.0, 'J' => 800000.0]],
        'supports' => [['node' => 0, 'fix' => ['ux', 'uy', 'uz', 'rx', 'ry', 'rz']]],
        'loads' => [['node' => 1, 'fy' => -1000.0]],
    ]];

    protected function run(array $in): mixed
    {
        return (new RitaFrame3DSolver($this->ctx->mem))->solve($in['scene']);
    }

    /** Паспорт: область и назначение берутся из контракта (JSON — данные), потому что в PHP им места нет. */
    public static function passport(): array
    {
        $p = parent::passport();
        $file = dirname(__DIR__, 3) . '/Rita/contracts/solver.frame3d.json';
        $c = is_file($file) ? json_decode((string)file_get_contents($file), true) : null;
        if (is_array($c)) { $p['area'] = (string)($c['area'] ?? ''); $p['about'] = (string)($c['about'] ?? ''); }
        return $p;
    }
}
