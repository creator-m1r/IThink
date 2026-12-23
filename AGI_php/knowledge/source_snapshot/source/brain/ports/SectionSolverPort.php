<?php
declare(strict_types=1);

require_once __DIR__ . '/../competences/engineering/solvers/RitaSection.php';

/**
 * Порт решателя геометрии сечения (RitaSection, Rita/docs/84-ENG-SOLVERS.md): описание простого сечения — прямоугольник,
 * круг, кольцо или двутавр — уходит в решатель, а обратно приходит ответ по контракту solver.section. Порт базу сам не
 * читает: сечению мир не нужен.
 */
final class SectionSolverPort extends RitaPort
{
    public const NAME = 'solver.section';
    public const AREA = '';
    public const ABOUT = '';
    public const IN = ['section' => 'array'];
    public const OUT = 'solver.section';
    public const USES = [];
    public const FILES = ['Rita/brain/competences/engineering/solvers/RitaSection.php', 'Rita/docs/84-ENG-SOLVERS.md'];
    public const SAMPLE = ['section' => ['shape' => 'rect', 'b' => 100.0, 'h' => 200.0]];

    protected function run(array $in): mixed
    {
        return (new RitaSection())->of($in['section']);
    }

    /** Паспорт: область и назначение берутся из контракта (JSON — данные), потому что в PHP им места нет. */
    public static function passport(): array
    {
        $p = parent::passport();
        $file = dirname(__DIR__, 3) . '/Rita/contracts/solver.section.json';
        $c = is_file($file) ? json_decode((string)file_get_contents($file), true) : null;
        if (is_array($c)) { $p['area'] = (string)($c['area'] ?? ''); $p['about'] = (string)($c['about'] ?? ''); }
        return $p;
    }
}
