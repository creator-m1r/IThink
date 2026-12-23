<?php
declare(strict_types=1);

require_once __DIR__ . '/../competences/engineering/solvers/RitaShaftSolver.php';

/**
 * Порт решателя ступенчатого вала (RitaShaftSolver, Rita/docs/84-ENG-SOLVERS.md): сцена — ступени, опоры, нагрузки и
 * материал — уходит в решатель вместе с памятью, а обратно приходит ответ по контракту solver.shaft. Многоопорный вал
 * (три опоры и больше) решается методом перемещений; ответ дополняют прогибы под венцами и углы перекоса в опорах.
 * Порт базу сам не читает: всё, что решателю нужно от мира, он получает через общий контекст.
 */
final class ShaftSolverPort extends RitaPort
{
    public const NAME = 'solver.shaft';
    public const AREA = '';
    public const ABOUT = '';
    public const IN = ['scene' => 'array'];
    public const OUT = 'solver.shaft';
    public const USES = [];
    public const FILES = ['Rita/brain/competences/engineering/solvers/RitaShaftSolver.php', 'Rita/docs/84-ENG-SOLVERS.md'];
    public const SAMPLE = ['scene' => [
        'steps' => [['d' => 30.0, 'L' => 200.0]],
        'supports' => [0.0, 200.0],
        'loads' => [['at' => 100.0, 'Fy' => -3000.0]],
        'wheels' => [['at' => 100.0, 'dw' => 60.0, 'T' => 50000.0, 'alpha' => 20.0, 'beta' => 12.0, 'phi' => 0.0]],
        'material' => ['E' => 210000.0, 'yield' => 235.0],
        'bearings' => ['rpm' => 1500.0, 'hours' => 10000.0, 'kind' => 'auto'],
    ]];

    protected function run(array $in): mixed
    {
        return (new RitaShaftSolver($this->ctx->mem))->solve($in['scene']);
    }

    /** Паспорт: область и назначение берутся из контракта (JSON — данные), потому что в PHP им места нет. */
    public static function passport(): array
    {
        $p = parent::passport();
        $file = dirname(__DIR__, 3) . '/Rita/contracts/solver.shaft.json';
        $c = is_file($file) ? json_decode((string)file_get_contents($file), true) : null;
        if (is_array($c)) { $p['area'] = (string)($c['area'] ?? ''); $p['about'] = (string)($c['about'] ?? ''); }
        return $p;
    }
}
