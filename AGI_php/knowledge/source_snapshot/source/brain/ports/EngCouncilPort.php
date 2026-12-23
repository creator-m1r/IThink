<?php
declare(strict_types=1);

require_once __DIR__ . '/../competences/engineering/council/RitaInnerCouncil.php';

/**
 * Порт внутреннего совета (RitaInnerCouncil, f8-3-1, D-475r): досье кандидата (или список досье) → вердикт четырёх
 * ролей по контракту eng.council. Ядро сознания и главный инженер зовут совет только через этот порт.
 */
final class EngCouncilPort extends RitaPort
{
    public const NAME = 'eng.council';
    public const AREA = '';
    public const ABOUT = '';
    public const IN = ['dossier' => 'array'];
    public const OUT = 'eng.council';
    public const USES = [];
    public const FILES = ['Rita/brain/competences/engineering/council/RitaInnerCouncil.php', 'Rita/ai-engineer/24-MIND-UPGRADE-ARCHITECTURE.md'];
    public const SAMPLE = ['dossier' => ['id' => 'c1', 'functions' => ['required' => ['lift'], 'closed' => ['lift']],
        'checks' => ['shaft' => ['ok' => true, 'safety' => 2.1]], 'i4' => ['clash' => 0, 'trapped_parts' => []], 'safety' => ['risks' => []]]];

    protected function run(array $in): mixed
    {
        $c = new RitaInnerCouncil($this->ctx->mem);
        $d = (array)$in['dossier'];
        return array_is_list($d) ? ['format' => 'rita-council/1', 'ranked' => $c->rank($d)] : $c->review($d);
    }

    /** Паспорт: область и назначение — из контракта (JSON — данные). */
    public static function passport(): array
    {
        $p = parent::passport();
        $file = dirname(__DIR__, 3) . '/Rita/contracts/eng.council.json';
        $c = is_file($file) ? json_decode((string)file_get_contents($file), true) : null;
        if (is_array($c)) { $p['area'] = (string)($c['area'] ?? ''); $p['about'] = (string)($c['about'] ?? ''); }
        return $p;
    }
}
