<?php
declare(strict_types=1);

require_once __DIR__ . '/../competences/engineering/solvers/RitaFrameSolver.php';

/**
 * Порт решателя плоской стержневой рамы (RitaFrameSolver, Rita/docs/84-ENG-SOLVERS.md): сцена — узлы, стержни, опоры и
 * нагрузки — уходит в решатель вместе с памятью, а обратно приходит ответ по контракту solver.frame. Порт базу сам не
 * читает: всё, что решателю нужно от мира, он получает через общий контекст.
 */
final class FrameSolverPort extends RitaPort
{
    public const NAME = 'solver.frame';
    public const AREA = '';
    public const ABOUT = '';
    public const IN = ['scene' => 'array'];
    public const OUT = 'solver.frame';
    public const USES = [];
    public const FILES = ['Rita/brain/competences/engineering/solvers/RitaFrameSolver.php', 'Rita/brain/competences/engineering/solvers/RitaProfilePicker.php', 'Rita/docs/84-ENG-SOLVERS.md'];
    public const SAMPLE = ['scene' => [
        'nodes' => [[0.0, 0.0], [1000.0, 0.0]],
        'elements' => [['i' => 0, 'j' => 1, 'E' => 210000.0, 'A' => 500.0, 'I' => 200000.0]],
        'supports' => [['node' => 0, 'fix' => ['ux', 'uy', 'rz']]],
        'loads' => [['node' => 1, 'fy' => -1000.0]],
    ]];

    protected function run(array $in): mixed
    {
        $solver = new RitaFrameSolver($this->ctx->mem);
        // Сцена с требованием `auto_profile` — это подбор самого лёгкого проходящего профиля, а не прямой расчёт.
        return isset($in['scene']['auto_profile']) ? $solver->design($in['scene']) : $solver->solve($in['scene']);
    }

    /** Паспорт: область и назначение берутся из контракта (JSON — данные), потому что в PHP им места нет. */
    public static function passport(): array
    {
        $p = parent::passport();
        $file = dirname(__DIR__, 3) . '/Rita/contracts/solver.frame.json';
        $c = is_file($file) ? json_decode((string)file_get_contents($file), true) : null;
        if (is_array($c)) { $p['area'] = (string)($c['area'] ?? ''); $p['about'] = (string)($c['about'] ?? ''); }
        return $p;
    }
}
