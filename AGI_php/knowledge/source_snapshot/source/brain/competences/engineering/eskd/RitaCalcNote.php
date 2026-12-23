<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../infra/RitaMemory.php';

/**
 * Расчётно-пояснительная записка ЕСКД (ai-engineer/06 §3, ai-engineer/17 §4, CODEBASE-BLUEPRINT-40K №59): из исходного
 * задания, спецификации, результатов решателей и выбранного варианта собирает единый документ rita-calc-note/1 —
 * шесть разделов (техническое задание и исходные данные, обоснование схемы, энергетический и кинематический расчёт,
 * прочностные, жёсткостные и ресурсные расчёты, размерные цепи и собираемость, сводная ведомость норм) с формулами,
 * подстановками чисел, эпюрами inline-SVG и ссылками на нормативные документы.
 *
 * PHP держит только порядок сборки. Заголовки разделов, подписи, шапки таблиц, названия эпюр, единицы и состояния —
 * строки данных rita_draw_rule (коды calc.section.*, calc.label.*, calc.col.*, calc.diagram.*, calc.unit.*,
 * calc.status.*, calc.text.*). Формулы и числа — из проверок решателей (поля formula_tex, have, limit, safety_factor,
 * required_safety, standard), ничего не выдумывается: нет данных — замечание, а не догадка.
 *
 * Вход build($in):
 *   assembly       изделие {designation, name, mass_kg?, items[]};
 *   bom            выпуск rita-bom/1 (масса основной надписи и сверка масс);
 *   spec           задание rita-spec/1 или обёртка eng.spec {spec: rita-spec/1};
 *   candidate      выбранный вариант или список вариантов (таблица Парето);
 *   solver_results список ответов решателей (solver.frame, solver.shaft: checks[] и diagrams);
 *   assumptions    принятые допущения [{name, value, unit, status}].
 * Выход rita-calc-note/1: sections (блоки), formulas, diagrams, norms, checks_summary, md, issues.
 *
 * Единицы: момент Н·мм, напряжение МПа, сила Н, длина мм, масса кг; запас — безразмерный.
 */
final class RitaCalcNote
{
    public const SCHEMA = 'rita-calc-note/1';
    /** Порядок разделов записки (код — это порядок, названия — данные rita_draw_rule). */
    private const SECTIONS = ['input', 'scheme', 'energy', 'strength', 'chains', 'appendix'];
    /** Виды проверок раздела прочности (остальные — раздел размерных цепей и собираемости). */
    private const CHAIN_KINDS = ['fit', 'tolerance', 'gap', 'clearance', 'interference', 'assemblability', 'dfm', 'clash', 'misalignment'];
    /** Признаки энергетических и кинематических величин в понятиях задания. */
    private const ENERGY_HINTS = ['power', 'rpm', 'torque', 'speed', 'ratio', 'force', 'current', 'pressure', 'flow', 'power_kw'];

    /** @var array<string,string> кэш значений rita_draw_rule по коду */
    private array $labels = [];
    private string $gen = '';
    private int $diagSeq = 0;

    public function __construct(private RitaMemory $mem) {}

    /**
     * Собрать расчётно-пояснительную записку. См. описание класса.
     * @return array rita-calc-note/1
     */
    public function build(array $in): array
    {
        $issues = [];
        $assembly = is_array($in['assembly'] ?? null) ? $in['assembly'] : [];
        $bom = is_array($in['bom'] ?? null) ? $in['bom'] : [];
        $spec = $this->normalizeSpec($in['spec'] ?? null);
        $results = array_values(array_filter((array)($in['solver_results'] ?? []), 'is_array'));

        $checks = $this->collectChecks($results, $issues);
        $formulas = $this->buildFormulas($checks, $issues);
        $diagrams = $this->buildDiagrams($results, $issues);

        $meta = $this->sectionMeta();

        $sections = [];
        $sections[] = $this->sectionInput($meta['input'], $spec, $assembly, $bom, $in, $issues);
        $sections[] = $this->sectionScheme($meta['scheme'], $in['candidate'] ?? null, $issues);
        $sections[] = $this->sectionEnergy($meta['energy'], $spec, $issues);
        $sections[] = $this->sectionStrength($meta['strength'], $checks, $formulas, $diagrams, $issues);
        $sections[] = $this->sectionChains($meta['chains'], $checks, $formulas, $bom, $issues);
        $sections[] = $this->sectionAppendix($meta['appendix'], $checks, $sections, $issues);

        $summary = $this->summary($checks);
        if ($summary['failed'] > 0) foreach ($checks as $i => $ch) {
            if (($ch['passed'] ?? false) !== true) {
                $issues[] = ['code' => 'check_failed', 'severity' => 'error', 'ref' => (string)($formulas[$i]['id'] ?? '')];
            }
        }

        usort($issues, static fn(array $a, array $b): int => [$a['code'], $a['ref']] <=> [$b['code'], $b['ref']]);
        $issues = array_values(array_unique($issues, SORT_REGULAR));

        $note = [
            'schema' => self::SCHEMA,
            'designation' => (string)($assembly['designation'] ?? $bom['designation'] ?? ''),
            'name' => (string)($assembly['name'] ?? $bom['name'] ?? ''),
            'sections' => $sections,
            'formulas' => $formulas,
            'diagrams' => $diagrams,
            'norms' => $this->collectNorms($checks, $meta),
            'checks_summary' => $summary,
            'md' => '',
            'issues' => $issues,
        ];
        $note['md'] = $this->renderMarkdown($note);
        return $note;
    }

    /**
     * Текстовое представление записки (Markdown с inline-SVG эпюр) для печати и выгрузки (17 §4).
     */
    public function renderMarkdown(array $note): string
    {
        $byFormula = [];
        foreach ((array)($note['formulas'] ?? []) as $f) $byFormula[(string)$f['id']] = $f;
        $byDiagram = [];
        foreach ((array)($note['diagrams'] ?? []) as $d) $byDiagram[(string)$d['id']] = $d;

        $out = '';
        $title = trim((string)($note['designation'] ?? '') . ' ' . (string)($note['name'] ?? ''));
        if ($title !== '') $out .= '# ' . $title . "\n\n";
        foreach ((array)($note['sections'] ?? []) as $s) {
            $out .= '## ' . (string)$s['title'] . "\n\n";
            foreach ((array)($s['blocks'] ?? []) as $b) $out .= $this->renderBlock($b, $byFormula, $byDiagram);
        }
        return rtrim($out) . "\n";
    }

    // ——— сбор данных ———

    /**
     * Проверки предельных состояний из всех ответов решателей: единая запись с номером источника.
     * @param list<array> $results
     * @param list<array> $issues
     * @return list<array>
     */
    private function collectChecks(array $results, array &$issues): array
    {
        $checks = [];
        foreach ($results as $ri => $res) {
            foreach ((array)($res['checks'] ?? []) as $k => $ch) {
                if (!is_array($ch)) continue;
                $checks[] = $ch + ['_source' => $ri . '.' . $k];
            }
        }
        if ($checks === []) $issues[] = ['code' => 'no_checks', 'severity' => 'warn', 'ref' => 'solver_results'];
        return $checks;
    }

    /**
     * Формулы-проверки: исходный закон, подстановка чисел, результат, предел, запас и ссылка на норму.
     * @param list<array> $checks
     * @param list<array> $issues
     * @return list<array>
     */
    private function buildFormulas(array $checks, array &$issues): array
    {
        $formulas = [];
        foreach ($checks as $i => $ch) {
            $kind = (string)($ch['kind'] ?? '');
            $have = $this->num($ch['have'] ?? null);
            $limit = $this->num($ch['limit'] ?? null);
            $safety = $this->numOrNull($ch['safety_factor'] ?? null);
            $required = $this->num($ch['required_safety'] ?? null) ?? 1.0;
            $unit = $this->label('calc.unit.' . $kind);
            if (($ch['formula_tex'] ?? '') === '') {
                $issues[] = ['code' => 'formula_missing', 'severity' => 'warn', 'ref' => 'F' . ($i + 1)];
            }
            $formulas[] = [
                'id' => 'F' . ($i + 1),
                'check_kind' => $kind,
                'target_ref' => (string)($ch['target_ref'] ?? ''),
                'formula_tex' => (string)($ch['formula_tex'] ?? ''),
                'substitution' => $this->substitution($limit, $have, $safety, $unit),
                'have' => $have,
                'limit' => $limit,
                'safety_factor' => $safety,
                'required_safety' => $required,
                'passed' => ($ch['passed'] ?? false) === true,
                'standard' => (string)($ch['standard'] ?? ''),
                'clause' => ($ch['clause'] ?? null) !== null ? (string)$ch['clause'] : null,
            ];
        }
        return $formulas;
    }

    /**
     * Эпюры inline-SVG: из diagrams вала (stations + Mz/My/T) или из усилий рамы (forces[].M).
     * @param list<array> $results
     * @param list<array> $issues
     * @return list<array>
     */
    private function buildDiagrams(array $results, array &$issues): array
    {
        $out = [];
        foreach ($results as $res) {
            $diagrams = is_array($res['diagrams'] ?? null) ? $res['diagrams'] : null;
            if ($diagrams !== null && isset($diagrams['stations'])) {
                $xs = array_values(array_map('floatval', (array)$diagrams['stations']));
                foreach (['Mz', 'My', 'T'] as $key) {
                    $ys = array_values(array_map('floatval', (array)($diagrams[$key] ?? [])));
                    if ($xs === [] || $ys === []) continue;
                    $out[] = $this->diagram('calc.diagram.' . strtolower($key), 'calc.unit.moment', $xs, $ys);
                }
                continue;
            }
            $forces = is_array($res['forces'] ?? null) ? $res['forces'] : [];
            if ($forces === []) continue;
            $ys = [];
            foreach ($forces as $f) {
                $m = is_array($f) && is_array($f['M'] ?? null) ? (array)$f['M'] : [];
                $ys[] = $m === [] ? 0.0 : max(array_map(static fn($v): float => abs((float)$v), $m));
            }
            $xs = range(0, count($ys) - 1);
            $out[] = $this->diagram('calc.diagram.m', 'calc.unit.moment', array_map('floatval', $xs), $ys);
        }
        return array_values($out);
    }

    // ——— разделы ———

    /** Раздел 1: техническое задание, исходные данные и допущения. @param list<array> $issues */
    private function sectionInput(array $meta, array $spec, array $assembly, array $bom, array $in, array &$issues): array
    {
        $blocks = [];
        $rows = [];
        foreach ((array)($spec['targets'] ?? []) as $t) {
            if (!is_array($t)) continue;
            $rows[] = [
                (string)($t['sym'] ?? $t['concept'] ?? ''),
                $this->fmt($this->numOrNull($t['val_si'] ?? null)),
                (string)($t['unit'] ?? ''),
                (string)($t['raw'] ?? ($t['status'] ?? '')),
            ];
        }
        foreach ((array)($spec['bounds'] ?? []) as $b) {
            if (!is_array($b)) continue;
            $rows[] = [
                (string)($b['sym'] ?? $b['concept'] ?? ''),
                (string)($b['op'] ?? '') . ' ' . $this->fmt($this->numOrNull($b['val_si'] ?? null)),
                (string)($b['unit'] ?? ''),
                (string)($b['raw'] ?? ''),
            ];
        }
        if (($spec['substance'] ?? '') !== '') $rows[] = [(string)$spec['substance'], '', '', 'spec'];
        foreach ((array)($spec['environment']['derived_reqs'] ?? []) as $r) {
            if (!is_array($r)) continue;
            $rows[] = [(string)($r['code'] ?? ''), (string)($r['op'] ?? '') . ' ' . (string)($r['val'] ?? ''), '', (string)($r['standard'] ?? '')];
        }
        if ($rows === []) $issues[] = ['code' => 'spec_missing', 'severity' => 'warn', 'ref' => 'spec'];
        $mass = $this->numOrNull($bom['mass']['title_block_kg'] ?? null) ?? $this->numOrNull($assembly['mass_kg'] ?? null);
        $rows[] = [$this->label('calc.label.mass'), $this->fmt($mass), $this->label('calc.unit.mass'), 'bom'];
        $blocks[] = $this->block('table', $this->label('calc.label.inputs'),
            null, $this->columns(['parameter', 'value', 'unit', 'source']), $rows);

        $assumptions = $this->assumptions($spec, $in);
        if ($assumptions !== []) $blocks[] = $this->block('list', $this->label('calc.label.assumptions'), null, null, null, $assumptions);
        return $this->section('input', $meta, $blocks);
    }

    /** Раздел 2: обоснование схемы и сравнение отклонённых вариантов (таблица Парето). @param list<array> $issues */
    private function sectionScheme(array $meta, mixed $candidate, array &$issues): array
    {
        $variants = [];
        if (is_array($candidate)) {
            if (is_array($candidate['candidates'] ?? null)) $variants = array_values(array_filter($candidate['candidates'], 'is_array'));
            elseif (array_is_list($candidate)) $variants = array_values(array_filter($candidate, 'is_array'));
            else $variants = [$candidate];
        }
        $rows = [];
        foreach ($variants as $v) {
            $rows[] = [
                (string)($v['title'] ?? $v['name'] ?? $v['id'] ?? ''),
                $this->fmt($this->numOrNull($v['score'] ?? $v['rank'] ?? null)),
                (string)($v['why'] ?? $v['note'] ?? ''),
            ];
        }
        if ($rows === []) $issues[] = ['code' => 'candidate_missing', 'severity' => 'warn', 'ref' => 'candidate'];
        $blocks = [$this->block('table', $this->label('calc.label.variants'),
            null, $this->columns(['variant', 'score', 'note']), $rows)];
        return $this->section('scheme', $meta, $blocks);
    }

    /** Раздел 3: энергетический и кинематический расчёт привода (величины мощности, частоты, момента, передаточного числа). */
    private function sectionEnergy(array $meta, array $spec, array &$issues): array
    {
        $rows = [];
        $items = array_merge((array)($spec['targets'] ?? []), (array)($spec['bounds'] ?? []));
        foreach ($items as $t) {
            if (!is_array($t)) continue;
            $concept = strtolower((string)($t['concept'] ?? $t['sym'] ?? ''));
            if (!$this->matches($concept, self::ENERGY_HINTS)) continue;
            $rows[] = [
                (string)($t['sym'] ?? $t['concept'] ?? ''),
                $this->fmt($this->numOrNull($t['val_si'] ?? null)),
                (string)($t['unit'] ?? ''),
                (string)($t['raw'] ?? ($t['op'] ?? '')),
            ];
        }
        if ($rows === []) {
            $issues[] = ['code' => 'energy_empty', 'severity' => 'warn', 'ref' => 'spec'];
            $blocks = [$this->block('text', $this->label('calc.text.empty'), $this->label('calc.text.empty'))];
        } else {
            $blocks = [$this->block('table', $this->label('calc.label.inputs'),
                null, $this->columns(['parameter', 'value', 'unit', 'source']), $rows)];
        }
        return $this->section('energy', $meta, $blocks);
    }

    /** Раздел 4: прочностные, жёсткостные и ресурсные расчёты — формула, подстановка, результат и эпюры. */
    private function sectionStrength(array $meta, array $checks, array $formulas, array $diagrams, array &$issues): array
    {
        $blocks = [];
        foreach ($checks as $i => $ch) {
            if ($this->isChain((string)($ch['kind'] ?? ''))) continue;
            $blocks[] = $this->calcBlock($formulas[$i]);
        }
        if ($diagrams !== []) $blocks[] = $this->block('text', $this->label('calc.label.diagrams'), null);
        foreach ($diagrams as $d) $blocks[] = $this->block('diagram', (string)$d['title'], null, null, null, null, null, (string)$d['id']);
        if ($blocks === []) $blocks[] = $this->block('text', '', $this->label('calc.text.nochecks'));
        return $this->section('strength', $meta, $blocks);
    }

    /** Раздел 5: размерные цепи, посадки и собираемость; рядом — масса изделия и сверка масс. */
    private function sectionChains(array $meta, array $checks, array $formulas, array $bom, array &$issues): array
    {
        $blocks = [];
        foreach ($checks as $i => $ch) {
            if (!$this->isChain((string)($ch['kind'] ?? ''))) continue;
            $blocks[] = $this->calcBlock($formulas[$i]);
        }
        $mc = is_array($bom['mass_check'] ?? null) ? $bom['mass_check'] : [];
        if ($mc !== []) {
            $blocks[] = $this->block('table', $this->label('calc.label.mass'), null,
                $this->columns(['parameter', 'value', 'unit', 'source']),
                [
                    [$this->label('calc.label.mass'), $this->fmt($this->numOrNull($bom['mass']['title_block_kg'] ?? null)), $this->label('calc.unit.mass'), 'bom'],
                    ['mass_check', $this->fmt($this->numOrNull($mc['deviation_pct'] ?? null)), '%', 'bom'],
                ]);
            if (($mc['ok'] ?? null) === false) $issues[] = ['code' => 'mass_check_failed', 'severity' => 'error', 'ref' => (string)($bom['designation'] ?? '')];
        }
        if ($blocks === []) $blocks[] = $this->block('text', '', $this->label('calc.text.empty'));
        return $this->section('chains', $meta, $blocks);
    }

    /** Приложение А: сводная ведомость применённых нормативных документов. */
    private function sectionAppendix(array $meta, array $checks, array $sections, array &$issues): array
    {
        $rows = [];
        foreach ($sections as $s) {
            $std = (string)($s['standard'] ?? '');
            if ($std !== '') $rows[] = [$std, (string)($s['clause'] ?? ''), (string)$s['title']];
        }
        foreach ($checks as $ch) {
            $std = (string)($ch['standard'] ?? '');
            if ($std !== '') $rows[] = [$std, (string)($ch['clause'] ?? ''), $this->ruleTitle($std)];
        }
        $rows = $this->uniqueRows($rows);
        return $this->section('appendix', $meta,
            [$this->block('table', $this->label('calc.label.standard'), null, $this->columns(['document', 'clause', 'title']), $rows)]);
    }

    // ——— сборка документа ———

    /** @param list<array> $blocks */
    private function section(string $code, array $meta, array $blocks): array
    {
        return [
            'code' => $code,
            'title' => (string)($meta['value'] ?? ''),
            'standard' => (string)($meta['standard'] ?? ''),
            'clause' => (string)($meta['clause'] ?? ''),
            'blocks' => $blocks,
        ];
    }

    private function calcBlock(array $formula): array
    {
        $title = trim((string)($formula['target_ref'] ?? '') . ' ' . (string)($formula['check_kind'] ?? ''));
        return $this->block('calc', $title, null, null, null, null, (string)$formula['id']);
    }

    /**
     * @param list<string>|null $columns
     * @param list<list<string>>|null $rows
     * @param list<string>|null $items
     */
    private function block(string $kind, string $title, ?string $text = null, ?array $columns = null,
        ?array $rows = null, ?array $items = null, ?string $formulaId = null, ?string $diagramId = null): array
    {
        return [
            'kind' => $kind,
            'title' => $title,
            'text' => $text,
            'columns' => $columns,
            'rows' => $rows,
            'items' => $items,
            'formula_id' => $formulaId,
            'diagram_id' => $diagramId,
        ];
    }

    /** @param list<string> $keys подписи шапки из данных по короткому имени столбца */
    private function columns(array $keys): array
    {
        return array_values(array_map(fn(string $k): string => $this->label('calc.col.' . $k), $keys));
    }

    private function substitution(float $limit, float $have, ?float $safety, string $unit): string
    {
        $u = $unit !== '' ? ' ' . $unit : '';
        $operand = $this->fmt($limit) . $u . ' / ' . $this->fmt($have) . $u;
        return $safety === null ? $operand : $operand . ' = ' . $this->fmt($safety);
    }

    /**
     * @param list<float> $xs
     * @param list<float> $ys
     */
    private function diagram(string $titleCode, string $unitCode, array $xs, array $ys): array
    {
        $title = $this->label($titleCode);
        $unit = $this->label($unitCode);
        return ['id' => 'D' . (++$this->diagSeq), 'kind' => $titleCode, 'title' => $title, 'svg' => $this->svg($title, $unit, $xs, $ys)];
    }

    /**
     * @param list<float> $xs
     * @param list<float> $ys
     */
    private function svg(string $title, string $unit, array $xs, array $ys): string
    {
        $n = min(count($xs), count($ys));
        if ($n === 0) return '';
        $w = 360; $h = 140; $pl = 40; $pr = 12; $pt = 20; $pb = 26;
        $xmin = min($xs); $xmax = max($xs);
        if ($xmax <= $xmin) $xmax = $xmin + 1.0;
        $ymin = min(0.0, min($ys)); $ymax = max(0.0, max($ys));
        if ($ymax <= $ymin) $ymax = $ymin + 1.0;
        $sx = fn(float $x): float => $pl + ($x - $xmin) / ($xmax - $xmin) * ($w - $pl - $pr);
        $sy = fn(float $y): float => $h - $pb - ($y - $ymin) / ($ymax - $ymin) * ($h - $pt - $pb);
        $pts = [];
        for ($i = 0; $i < $n; $i++) $pts[] = $this->r($sx($xs[$i])) . ',' . $this->r($sy($ys[$i]));
        $zero = $this->r($sy(0.0));
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="' . $w . '" height="' . $h . '" viewBox="0 0 ' . $w . ' ' . $h . '">';
        $svg .= '<rect x="0" y="0" width="' . $w . '" height="' . $h . '" fill="#ffffff"/>';
        $svg .= '<line x1="' . $pl . '" y1="' . $zero . '" x2="' . ($w - $pr) . '" y2="' . $zero . '" stroke="#888888" stroke-width="1"/>';
        $svg .= '<polyline fill="none" stroke="#c0392b" stroke-width="2" points="' . implode(' ', $pts) . '"/>';
        for ($i = 0; $i < $n; $i++) {
            $svg .= '<circle cx="' . $this->r($sx($xs[$i])) . '" cy="' . $this->r($sy($ys[$i])) . '" r="2" fill="#c0392b"/>';
        }
        $svg .= '<text x="' . $pl . '" y="12" font-size="11" fill="#111111">' . $this->esc($title) . '</text>';
        $svg .= '<text x="' . ($w - $pr) . '" y="12" text-anchor="end" font-size="11" fill="#555555">' . $this->esc($unit) . '</text>';
        $svg .= '<text x="2" y="' . $this->r($sy($ymax)) . '" font-size="10" fill="#555555">' . $this->esc($this->fmt($ymax)) . '</text>';
        $svg .= '<text x="2" y="' . $this->r($sy($ymin)) . '" font-size="10" fill="#555555">' . $this->esc($this->fmt($ymin)) . '</text>';
        return $svg . '</svg>';
    }

    // ——— данные и мелочи ———

    /**
     * Раздел записки по коду: название, нормативный документ и пункт — строки rita_draw_rule.
     * @return array<string,array{value:string,standard:string,clause:string}>
     */
    private function sectionMeta(): array
    {
        $out = [];
        foreach (self::SECTIONS as $code) {
            $r = $this->mem->rows('SELECT value, standard, clause FROM rita_draw_rule WHERE code = ?', ['calc.section.' . $code]);
            $out[$code] = [
                'value' => (string)($r[0]['value'] ?? ''),
                'standard' => (string)($r[0]['standard'] ?? ''),
                'clause' => (string)($r[0]['clause'] ?? ''),
            ];
        }
        return $out;
    }

    private function label(string $code): string
    {
        $gen = $this->mem->tableGen('rita_draw_rule');
        if ($this->gen !== $gen) { $this->labels = []; $this->gen = $gen; }
        if (!array_key_exists($code, $this->labels)) {
            $this->labels[$code] = (string)($this->mem->value('SELECT value FROM rita_draw_rule WHERE code = ?', [$code]) ?? '');
        }
        return $this->labels[$code];
    }

    /** Название нормы по её обозначению: предмет первой строки rita_draw_rule с таким стандартом. */
    private function ruleTitle(string $standard): string
    {
        if ($standard === '') return '';
        $v = $this->mem->value('SELECT subject FROM rita_draw_rule WHERE standard = ? LIMIT 1', [$standard]);
        return $v === null ? '' : (string)$v;
    }

    /** @return array{total:int,passed:int,failed:int,min_safety:?float} */
    private function summary(array $checks): array
    {
        $passed = 0; $min = null;
        foreach ($checks as $ch) {
            if (($ch['passed'] ?? false) === true) $passed++;
            $s = $this->numOrNull($ch['safety_factor'] ?? null);
            if ($s !== null && ($min === null || $s < $min)) $min = $s;
        }
        return ['total' => count($checks), 'passed' => $passed, 'failed' => count($checks) - $passed,
            'min_safety' => $min === null ? null : round($min, 6)];
    }

    /** @param list<array> $checks @param array<string,array> $meta @return list<array{standard:string,clause:?string,title:string}> */
    private function collectNorms(array $checks, array $meta): array
    {
        $rows = [];
        foreach ($meta as $m) {
            if (($m['standard'] ?? '') !== '') $rows[] = [$m['standard'], (string)$m['clause'], ''];
        }
        foreach ($checks as $ch) {
            if (($ch['standard'] ?? '') !== '') $rows[] = [(string)$ch['standard'], (string)($ch['clause'] ?? ''), $this->ruleTitle((string)$ch['standard'])];
        }
        $out = [];
        foreach ($this->uniqueRows($rows) as $r) $out[] = ['standard' => $r[0], 'clause' => $r[1] !== '' ? $r[1] : null, 'title' => $r[2]];
        return $out;
    }

    /** @param list<(string)> $hints */
    private function matches(string $concept, array $hints): bool
    {
        foreach ($hints as $h) if (str_contains($concept, $h)) return true;
        return false;
    }

    private function isChain(string $kind): bool
    {
        return in_array($kind, self::CHAIN_KINDS, true);
    }

    /** Допущения: заданные человеком, разобранные заданием и величины со статусом assumed. */
    private function assumptions(array $spec, array $in): array
    {
        $items = [];
        $add = function (array $a) use (&$items): void {
            $name = (string)($a['name'] ?? $a['sym'] ?? $a['concept'] ?? '');
            if ($name === '') return;
            $value = $a['value'] ?? $a['val_si'] ?? null;
            $unit = (string)($a['unit'] ?? '');
            $status = (string)($a['status'] ?? 'assumed');
            $s = $name;
            if ($value !== null && $value !== '') $s .= ' = ' . (is_numeric($value) ? $this->fmt((float)$value) : (string)$value);
            if ($unit !== '') $s .= ' ' . $unit;
            $s .= ' (' . $this->label('calc.status.' . ($status === 'given' ? 'given' : 'assumed')) . ')';
            $items[] = $s;
        };
        foreach ((array)($in['assumptions'] ?? []) as $a) if (is_array($a)) $add($a);
        foreach ((array)($spec['assumed'] ?? []) as $a) $add(is_array($a) ? $a : ['name' => (string)$a]);
        foreach ((array)($spec['targets'] ?? []) as $t) if (is_array($t) && ($t['status'] ?? '') === 'assumed') $add($t);
        return array_values(array_unique($items));
    }

    private function normalizeSpec(mixed $spec): array
    {
        if (!is_array($spec)) return [];
        return isset($spec['spec']) && is_array($spec['spec']) ? $spec['spec'] : $spec;
    }

    /** @param list<list<string>> $rows @return list<list<string>> */
    private function uniqueRows(array $rows): array
    {
        $seen = []; $out = [];
        foreach ($rows as $r) {
            $key = implode("\x1f", array_map('strval', $r));
            if (isset($seen[$key])) continue;
            $seen[$key] = true;
            $out[] = array_map('strval', $r);
        }
        return $out;
    }

    private function renderBlock(array $b, array $byFormula, array $byDiagram): string
    {
        $out = '';
        $title = (string)($b['title'] ?? '');
        if ($title !== '') $out .= '### ' . $title . "\n\n";
        if (($b['text'] ?? null) !== null && ($b['text'] ?? '') !== '') $out .= (string)$b['text'] . "\n\n";
        $rows = $b['rows'] ?? null;
        $columns = $b['columns'] ?? null;
        if (is_array($columns) && is_array($rows) && $rows !== []) {
            $out .= '| ' . implode(' | ', $columns) . " |\n";
            $out .= '| ' . implode(' | ', array_fill(0, count($columns), '---')) . " |\n";
            foreach ($rows as $r) $out .= '| ' . implode(' | ', array_map('strval', $r)) . " |\n";
            $out .= "\n";
        }
        $items = $b['items'] ?? null;
        if (is_array($items) && $items !== []) {
            foreach ($items as $it) $out .= '- ' . (string)$it . "\n";
            $out .= "\n";
        }
        $fid = (string)($b['formula_id'] ?? '');
        if ($fid !== '' && isset($byFormula[$fid])) {
            $f = $byFormula[$fid];
            $out .= '**' . $this->label('calc.label.formula') . ':** `' . (string)$f['formula_tex'] . "`\n\n";
            $out .= '**' . $this->label('calc.label.substitution') . ':** ' . (string)$f['substitution'] . "\n\n";
            $out .= '**' . $this->label('calc.label.result') . ':** ' . $this->fmt((float)$f['have']) . '; '
                . '**' . $this->label('calc.label.limit') . ':** ' . $this->fmt((float)$f['limit']) . '; '
                . '**' . $this->label('calc.label.standard') . ':** ' . (string)$f['standard'] . "\n\n";
        }
        $did = (string)($b['diagram_id'] ?? '');
        if ($did !== '' && isset($byDiagram[$did])) $out .= (string)$byDiagram[$did]['svg'] . "\n\n";
        return $out;
    }

    private function num(mixed $v): float { return $this->numOrNull($v) ?? 0.0; }

    private function numOrNull(mixed $v): ?float
    {
        return is_int($v) || is_float($v) ? (float)$v : (is_numeric($v) ? (float)$v : null);
    }

    private function fmt(?float $v): string
    {
        if ($v === null) return '';
        $s = rtrim(rtrim(number_format($v, 4, '.', ''), '0'), '.');
        return $s === '' || $s === '-' ? '0' : $s;
    }

    private function r(float $v): string { return rtrim(rtrim(number_format($v, 2, '.', ''), '0'), '.') ?: '0'; }

    private function esc(string $s): string { return htmlspecialchars($s, ENT_QUOTES); }
}
