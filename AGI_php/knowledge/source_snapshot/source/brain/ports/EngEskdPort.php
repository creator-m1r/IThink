<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/competences/engineering/eskd/RitaBomBuilder.php';
require_once dirname(__DIR__) . '/competences/engineering/eskd/RitaCalcNote.php';
require_once dirname(__DIR__) . '/competences/engineering/eskd/RitaEskdRelease.php';
require_once dirname(__DIR__) . '/competences/engineering/eskd/RitaEskdAcceptance.php';

/**
 * Порт выпуска спецификации ГОСТ 2.106, расчётно-пояснительной записки и комплекта ЕСКД (ai-engineer/06, 10, 17;
 * CODEBASE-BLUEPRINT-40K №58, 59). Ядро отдаёт состав изделия, задание, вариант и ответы решателей, а обратно
 * получает rita-bom/1: разделы, строки с номерами позиций, массы и итог сверки масс с телами B-Rep, при данных
 * задания и расчёта — ещё и rita-calc-note/1 с формулами, подстановками, эпюрами и нормами, а при запросе выпуска —
 * rita-eskd-release/1: чертёжный план и выгруженные файлы ПЗ, СП и чертежей (PDF, DOCX, HTML, DXF, SVG).
 * Назначение и область порта — строки контракта (данные), а не PHP.
 */
final class EngEskdPort extends RitaPort
{
    public const NAME = 'eng.eskd';
    public const AREA = '';
    public const ABOUT = '';
    public const IN = ['bom_items' => 'array', 'spec' => '?array', 'candidate' => '?array', 'solver_results' => '?array', 'release' => '?array'];
    public const OUT = 'eng-eskd';
    public const USES = [];
    public const FILES = ['Rita/brain/competences/engineering/eskd/RitaBomBuilder.php', 'Rita/brain/competences/engineering/eskd/RitaCalcNote.php', 'Rita/brain/competences/engineering/eskd/RitaEskdRelease.php', 'Rita/brain/competences/engineering/eskd/RitaEskdAcceptance.php', 'Rita/ai-engineer/06-STANDARDS-AND-ESKD-RELEASE.md', 'Rita/ai-engineer/17-IMPL-ESKD-DRAWINGS-AND-REPORTS.md'];
    public const SAMPLE = ['bom_items' => [
        'designation' => 'PRD.00.000',
        'name' => 'Product',
        'items' => [
            ['kind' => 'document', 'designation' => 'PRD.00.000 SB', 'name' => 'Assembly drawing', 'format' => 'A1'],
            ['kind' => 'part', 'designation' => 'PRD.01.001', 'name' => 'Plate', 'qty' => 1, 'material' => 'mat:st3sp', 'bodies' => [['volume_mm3' => 1000000.0]]],
            ['kind' => 'standard', 'std_id' => 'std:bolt_m12x40_88', 'name' => 'Bolt', 'qty' => 4],
        ],
    ]];

    /** Паспорт: область и назначение берутся из контракта (JSON — данные), потому что в PHP им места нет. */
    public static function passport(): array
    {
        $p = parent::passport();
        $file = dirname(__DIR__, 3) . '/Rita/contracts/eng-eskd.json';
        $c = is_file($file) ? json_decode((string)file_get_contents($file), true) : null;
        if (is_array($c)) { $p['area'] = (string)($c['area'] ?? ''); $p['about'] = (string)($c['about'] ?? ''); }
        return $p;
    }

    protected function run(array $in): mixed
    {
        $options = is_array($in['bom_items']['options'] ?? null) ? $in['bom_items']['options'] : [];
        $out = (new RitaBomBuilder($this->ctx->mem))->build($in['bom_items'], $options);
        // Расчётная записка собирается, когда задание, вариант или расчёт уже есть: иначе спецификации хватит.
        if (($in['spec'] ?? null) !== null || ($in['candidate'] ?? null) !== null || ($in['solver_results'] ?? null) !== null) {
            $note = new RitaCalcNote($this->ctx->mem);
            $calc = $note->build([
                'assembly' => $in['bom_items'],
                'bom' => $out,
                'spec' => $in['spec'] ?? null,
                'candidate' => $in['candidate'] ?? null,
                'solver_results' => $in['solver_results'] ?? null,
                'assumptions' => is_array($in['bom_items']['assumptions'] ?? null) ? $in['bom_items']['assumptions'] : [],
            ]);
            $out['calc_note'] = $calc;
            $out['calc_note_md'] = (string)$calc['md'];
        }
        // Комплект выпуска: чертёжный план и выгрузка ПЗ, СП и чертежей, когда выпуск запрошен.
        if (is_array($in['release'] ?? null)) {
            $release = $in['release'];
            $kit = (new RitaEskdRelease($this->ctx->mem))->build([
                'bom' => $out,
                'calc_note' => $out['calc_note'] ?? null,
                'drawings' => is_array($release['drawings'] ?? null) ? $release['drawings'] : [],
                'dimensions' => is_array($release['dimensions'] ?? null) ? $release['dimensions'] : [],
                'designation' => (string)($release['designation'] ?? ''),
                'name' => (string)($release['name'] ?? ''),
            ]);
            $kit['acceptance'] = (new RitaEskdAcceptance($this->ctx->mem))->check($out, $kit);
            $out['release'] = $kit;
        }
        return $out;
    }
}
