<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../infra/RitaMemory.php';

/**
 * Выпуск комплекта ЕСКД (f6-4-3, ai-engineer/06 §2.5, ai-engineer/17 §4, CODEBASE-BLUEPRINT-40K №58–59):
 * из спецификации rita-bom/1 и расчётно-пояснительной записки rita-calc-note/1 собирает чертёжный план изделия,
 * перечень документов комплекта и выгружает каждый документ в файлы — чертежи в SVG и DXF, спецификацию и записку
 * в PDF, DOCX (и HTML для печати). Выход — rita-eskd-release/1: план листов, документы, файлы с содержимым, отпечаток
 * и размер, сводка и замечания.
 *
 * PHP держит только порядок сборки и разметку. Названия документов, графы спецификации, подписи листа и тексты
 * пробелов — строки rita_draw_rule (release.*); разделы спецификации и записки — bom.section.* и calc.section.*;
 * размеры листов — format.sheet_size. Форматы PDF и DOCX собираются здесь же, без внешних библиотек: PDF — объекты,
 * таблица ссылок и Type0-шрифт с Identity-H и картой ToUnicode (кириллица читается обратно своим читателем PDF),
 * DOCX — OOXML, упакованный хранимым ZIP (store), DXF — R12 с честными слоями ЕСКД.
 *
 * Вход build($in):
 *   bom          спецификация rita-bom/1 (required);
 *   calc_note    расчётно-пояснительная записка rita-calc-note/1 (необязательна);
 *   drawings     заданные листы чертежей [{kind, designation, name, format, scale, positions, material, mass_kg,
 *                entities:[{type:'line'|'circle'|'text'|'rect',…}], dimensions:[{from,to,value}], title_block}];
 *                нет — план строится из спецификации;
 *   dimensions   размерные цепи по листам {код листа или обозначение: [{from,to,value}]} для приёмки;
 *   designation, name  обозначение и наименование изделия, если их нет в спецификации.
 * Выход rita-eskd-release/1: plan (листы чертежей), documents (документы комплекта), files (файлы), totals, issues.
 *
 * Единицы: миллиметры листа, килограммы массы, миллиметры координат чертежа.
 */
final class RitaEskdRelease
{
    public const SCHEMA = 'rita-eskd-release/1';

    /** Виды чертёжных листов: сборочный и детальный (названия — данные release.doc.*). */
    private const SHEET_KINDS = ['assembly', 'part'];

    /** Запасные размеры листов (мм), если в картине мира нет строк format.sheet_size. */
    private const FALLBACK_SIZES = ['A0' => [841.0, 1189.0], 'A1' => [594.0, 841.0], 'A2' => [420.0, 594.0], 'A3' => [297.0, 420.0], 'A4' => [210.0, 297.0]];

    /** Графы спецификации: короткое имя → код правила и поле строки. */
    private const SPEC_COLUMNS = ['position', 'format', 'zone', 'designation', 'name', 'qty', 'note'];
    /** Доли ширины столбцов таблицы спецификации (порядок держится кодом, подписи — данными). */
    private const SPEC_WIDTHS = [0.06, 0.09, 0.07, 0.20, 0.34, 0.06, 0.18];

    /** @var array<string,string> кэш значений rita_draw_rule по коду */
    private array $labels = [];
    private string $gen = '';
    private int $fileSeq = 0;

    public function __construct(private RitaMemory $mem) {}

    /**
     * Собрать комплект выпуска. См. описание класса.
     * @return array rita-eskd-release/1
     */
    public function build(array $in): array
    {
        $issues = [];
        $bom = is_array($in['bom'] ?? null) ? $in['bom'] : [];
        $note = is_array($in['calc_note'] ?? null) ? $in['calc_note'] : [];
        $designation = (string)($bom['designation'] ?? $in['designation'] ?? '');
        $name = (string)($bom['name'] ?? $in['name'] ?? '');

        $plan = $this->plan($designation, $name, $bom, (array)($in['drawings'] ?? []), $issues);
        $plan = $this->applyDimensions($plan, (array)($in['dimensions'] ?? []));
        if ($plan === []) $issues[] = ['code' => 'no_drawings', 'severity' => 'warn', 'ref' => $designation];
        if ($bom === []) $issues[] = ['code' => 'bom_missing', 'severity' => 'error', 'ref' => $designation];

        [$documents, $files] = $this->documents($designation, $name, $bom, $note, $plan, $issues);

        $bytes = 0;
        foreach ($files as $f) $bytes += (int)$f['bytes'];
        $sheets = 0;
        foreach ($plan as $s) $sheets += 1 + (int)($s['extra_sheets'] ?? 0);

        usort($issues, static fn(array $a, array $b): int => [$a['code'], $a['ref']] <=> [$b['code'], $b['ref']]);
        $issues = array_values(array_unique($issues, SORT_REGULAR));

        return [
            'schema' => self::SCHEMA,
            'designation' => $designation,
            'name' => $name,
            'title' => $this->label('release.kit.title'),
            'plan' => $plan,
            'documents' => $documents,
            'files' => $files,
            'totals' => [
                'drawings' => count($plan),
                'documents' => count($documents),
                'files' => count($files),
                'sheets' => $sheets,
                'bytes' => $bytes,
            ],
            'issues' => $issues,
        ];
    }

    // ——— чертёжный план ———

    /**
     * Листы чертежей: заданные в drawings берутся как есть; иначе один сборочный лист на изделие и по листу на
     * каждую деталь раздела «детали» спецификации.
     * @param list<array> $issues
     * @return list<array>
     */
    private function plan(string $designation, string $name, array $bom, array $drawings, array &$issues): array
    {
        $sheets = [];
        foreach ($drawings as $i => $d) {
            if (!is_array($d)) continue;
            $kind = (string)($d['kind'] ?? 'part');
            if (!in_array($kind, self::SHEET_KINDS, true)) {
                $issues[] = ['code' => 'sheet_kind_unknown', 'severity' => 'error', 'ref' => (string)($d['designation'] ?? '#' . $i)];
                continue;
            }
            $sheets[] = $this->sheet($kind, (string)($d['designation'] ?? ''), (string)($d['name'] ?? ''), $d);
        }
        if ($sheets === []) {
            if ($designation !== '' || $bom !== []) $sheets[] = $this->sheet('assembly', $designation, $name, []);
            foreach ($bom['sections'] ?? [] as $sec) {
                if (!is_array($sec) || ($sec['code'] ?? '') !== 'parts') continue;
                foreach ((array)($sec['rows'] ?? []) as $row) {
                    if (!is_array($row)) continue;
                    $sheets[] = $this->sheet('part', (string)($row['designation'] ?? ''), (string)($row['name'] ?? ''), $row);
                }
            }
        }
        foreach ($sheets as $i => &$s) {
            $s['sheet'] = $i + 1;
            if ($s['positions'] === [] && $s['kind'] === 'assembly' && $bom !== []) $s['positions'] = $this->positions($bom);
        }
        unset($s);
        return $sheets;
    }

    /**
     * @param array $src исходная запись листа (позиции, материал, масса, графика, основная надпись)
     * @return array
     */
    private function sheet(string $kind, string $designation, string $name, array $src): array
    {
        $format = strtoupper((string)($src['format'] ?? ($kind === 'assembly' ? 'A1' : 'A4')));
        $positions = [];
        foreach ((array)($src['positions'] ?? []) as $p) if (is_int($p) || is_numeric($p)) $positions[] = (int)$p;
        return [
            'code' => $this->sheetCode($kind, $designation),
            'kind' => $kind,
            'title' => $this->label('release.doc.' . $kind),
            'designation' => $designation,
            'name' => $name,
            'format' => $format,
            'scale' => (string)($src['scale'] ?? '1:1'),
            'zone' => ($src['zone'] ?? null) !== null ? (string)$src['zone'] : null,
            'material' => ($src['material'] ?? null) !== null ? (string)$src['material'] : null,
            'mass_kg' => isset($src['mass_kg']) && is_numeric($src['mass_kg']) ? round((float)$src['mass_kg'], 6) : null,
            'positions' => array_values(array_unique($positions)),
            'entities' => $this->entities($src['entities'] ?? []),
            'dimensions' => $this->dimensions($src['dimensions'] ?? []),
            'sheet' => 0,
        ];
    }

    /** @return list<array> допустимые примитивы чертежа (line, circle, text, rect) в мм */
    private function entities(mixed $raw): array
    {
        $out = [];
        foreach ((array)$raw as $e) {
            if (!is_array($e)) continue;
            $t = (string)($e['type'] ?? '');
            if ($t === 'line') $out[] = ['type' => 'line', 'x1' => (float)($e['x1'] ?? 0), 'y1' => (float)($e['y1'] ?? 0), 'x2' => (float)($e['x2'] ?? 0), 'y2' => (float)($e['y2'] ?? 0)];
            elseif ($t === 'circle') $out[] = ['type' => 'circle', 'cx' => (float)($e['cx'] ?? 0), 'cy' => (float)($e['cy'] ?? 0), 'r' => (float)($e['r'] ?? 0)];
            elseif ($t === 'rect') $out[] = ['type' => 'rect', 'x' => (float)($e['x'] ?? 0), 'y' => (float)($e['y'] ?? 0), 'w' => (float)($e['w'] ?? 0), 'h' => (float)($e['h'] ?? 0)];
            elseif ($t === 'text') $out[] = ['type' => 'text', 'x' => (float)($e['x'] ?? 0), 'y' => (float)($e['y'] ?? 0), 'h' => (float)($e['h'] ?? 3.5), 'value' => (string)($e['value'] ?? $e['text'] ?? '')];
        }
        return $out;
    }

    /** @return list<array> размерные цепи листа [{from,to,value}] (ГОСТ 2.307: граф без циклов) */
    private function dimensions(mixed $raw): array
    {
        $out = [];
        foreach ((array)$raw as $d) {
            if (!is_array($d)) continue;
            $from = (string)($d['from'] ?? '');
            $to = (string)($d['to'] ?? '');
            if ($from === '' || $to === '') continue;
            $out[] = ['from' => $from, 'to' => $to, 'value' => isset($d['value']) && is_numeric($d['value']) ? round((float)$d['value'], 4) : null];
        }
        return $out;
    }

    /**
     * Разложить размерные цепи, заданные по коду листа или обозначению, на листы плана.
     * @param list<array> $plan
     * @param array<string,mixed> $map
     * @return list<array>
     */
    private function applyDimensions(array $plan, array $map): array
    {
        if ($map === []) return $plan;
        foreach ($plan as &$s) {
            $key = (string)($s['code'] ?? '');
            $designation = (string)($s['designation'] ?? '');
            if (isset($map[$key])) $s['dimensions'] = $this->dimensions($map[$key]);
            elseif ($designation !== '' && isset($map[$designation])) $s['dimensions'] = $this->dimensions($map[$designation]);
        }
        unset($s);
        return $plan;
    }

    /** @param array $bom @return list<int> номера позиций изделия по возрастанию */
    private function positions(array $bom): array
    {
        $p = [];
        foreach ((array)($bom['bom_rows'] ?? []) as $r) if (is_array($r) && isset($r['position']) && $r['position'] !== null) $p[] = (int)$r['position'];
        sort($p);
        return array_values(array_unique($p));
    }

    /** Имя листа чертежа: обозначение + вид, безопасное для файла. */
    private function sheetCode(string $kind, string $designation): string
    {
        $base = $this->safe($designation);
        return ($base !== '' ? $base : 'sheet') . '-' . ($kind === 'assembly' ? 'SB' : 'DET');
    }

    // ——— документы и файлы ———

    /**
     * Документы комплекта и их файлы: сборочный и детальные чертежи (SVG + DXF), спецификация (PDF + DOCX + HTML)
     * и записка (MD + PDF + DOCX + HTML), когда данные есть.
     * @param list<array> $issues
     * @return array{0:list<array>,1:list<array>}
     */
    private function documents(string $designation, string $name, array $bom, array $note, array $plan, array &$issues): array
    {
        $documents = [];
        $files = [];
        foreach ($plan as $s) {
            $ids = [
                $this->pushFile($files, $s['code'] . '.svg', $s['code'], 'drawing', 'svg', 'image/svg+xml', 'utf8', $this->sheetSvg($s)),
                $this->pushFile($files, $s['code'] . '.dxf', $s['code'], 'drawing', 'dxf', 'application/dxf', 'utf8', $this->sheetDxf($s)),
            ];
            $documents[] = [
                'code' => $s['kind'] === 'assembly' ? 'assembly_drawing' : 'detail_drawing',
                'kind' => 'drawing',
                'title' => $s['title'],
                'designation' => $s['designation'],
                'format' => $s['format'],
                'scale' => $s['scale'],
                'sheet' => (int)$s['sheet'],
                'files' => $ids,
            ];
        }

        if ($bom !== []) {
            $specDesignation = $designation !== '' ? $designation : (string)($bom['designation'] ?? '');
            $base = $this->safe($specDesignation) ?: 'product';
            $blocks = $this->specBlocks($bom, $issues);
            $title = $this->label('release.doc.specification');
            $head = trim($specDesignation . ' ' . $title);
            $ids = [
                $this->pushFile($files, $base . '-SP.html', 'specification', 'specification', 'html', 'text/html; charset=utf-8', 'utf8', $this->html($head, $name, $blocks)),
                $this->pushFile($files, $base . '-SP.docx', 'specification', 'specification', 'docx', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'base64', $this->docx($head, $name, $blocks)),
                $this->pushFile($files, $base . '-SP.pdf', 'specification', 'specification', 'pdf', 'application/pdf', 'base64', $this->pdf($head, $name, $blocks, $title)),
            ];
            $documents[] = $this->doc('specification', $title, $specDesignation, $ids);
        } else {
            $issues[] = ['code' => 'spec_missing', 'severity' => 'warn', 'ref' => $this->label('release.text.no_spec')];
        }

        if ($note !== []) {
            $noteDesignation = (string)($note['designation'] ?? $designation);
            $base = $this->safe($noteDesignation) ?: 'product';
            $blocks = $this->noteBlocks($note);
            $title = $this->label('release.doc.calc_note');
            $head = trim($noteDesignation . ' ' . $title);
            $md = (string)($note['md'] ?? '');
            if ($md === '') $md = $this->plainText($blocks);
            $ids = [
                $this->pushFile($files, $base . '-PZ.md', 'calc_note', 'calc_note', 'md', 'text/markdown; charset=utf-8', 'utf8', $md),
                $this->pushFile($files, $base . '-PZ.html', 'calc_note', 'calc_note', 'html', 'text/html; charset=utf-8', 'utf8', $this->html($head, $name, $blocks)),
                $this->pushFile($files, $base . '-PZ.docx', 'calc_note', 'calc_note', 'docx', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'base64', $this->docx($head, $name, $blocks)),
                $this->pushFile($files, $base . '-PZ.pdf', 'calc_note', 'calc_note', 'pdf', 'application/pdf', 'base64', $this->pdf($head, $name, $blocks, $title)),
            ];
            $documents[] = $this->doc('calc_note', $title, $noteDesignation, $ids);
            if ((int)($note['checks_summary']['failed'] ?? 0) > 0) $issues[] = ['code' => 'note_checks_failed', 'severity' => 'error', 'ref' => $noteDesignation];
        } else {
            $issues[] = ['code' => 'calc_note_missing', 'severity' => 'warn', 'ref' => $this->label('release.text.no_calc_note')];
        }

        return [$documents, $files];
    }

    /** @param list<string> $ids @return array */
    private function doc(string $code, string $title, string $designation, array $ids): array
    {
        return ['code' => $code, 'kind' => $code, 'title' => $title, 'designation' => $designation, 'format' => null, 'scale' => null, 'sheet' => null, 'files' => $ids];
    }

    /**
     * Файл выпуска: содержимое, способ кодирования, отпечаток и размер в байтах.
     * @param list<array> $files накопитель
     */
    private function pushFile(array &$files, string $name, string $doc, string $kind, string $format, string $mime, string $encoding, string $raw): string
    {
        $id = 'F' . (++$this->fileSeq);
        $bytes = strlen($raw);
        $content = $encoding === 'base64' ? base64_encode($raw) : $raw;
        $files[] = [
            'id' => $id,
            'name' => $name,
            'doc_code' => $doc,
            'kind' => $kind,
            'format' => $format,
            'mime' => $mime,
            'encoding' => $encoding,
            'bytes' => $bytes,
            'sha256' => hash('sha256', $raw),
            'content' => $content,
        ];
        return $id;
    }

    // ——— блоки документов ———

    /**
     * Блоки спецификации: раздел → заголовок и таблица строк по графам ГОСТ 2.106.
     * @param list<array> $issues
     * @return list<array>
     */
    private function specBlocks(array $bom, array &$issues): array
    {
        $blocks = [['kind' => 'p', 'text' => trim((string)($bom['designation'] ?? '') . ' ' . (string)($bom['name'] ?? ''))]];
        $columns = [];
        foreach (self::SPEC_COLUMNS as $c) $columns[] = $this->label('release.col.' . $c);
        foreach ((array)($bom['sections'] ?? []) as $sec) {
            if (!is_array($sec)) continue;
            $blocks[] = ['kind' => 'h', 'text' => (string)($sec['title'] ?? '')];
            $rows = [];
            foreach ((array)($sec['rows'] ?? []) as $r) {
                if (!is_array($r)) continue;
                $rows[] = [
                    $r['position'] !== null ? (string)$r['position'] : '',
                    (string)($r['format'] ?? ''),
                    (string)($r['zone'] ?? ''),
                    (string)($r['designation'] ?? ''),
                    (string)($r['name'] ?? ''),
                    (string)(int)($r['qty'] ?? 0),
                    trim(($r['note'] ?? '') !== null ? (string)$r['note'] : (($r['standard'] ?? '') !== null ? (string)$r['standard'] : '')),
                ];
            }
            if ($rows === []) {
                $blocks[] = ['kind' => 'p', 'text' => $this->label('release.text.empty_section')];
            } else {
                $blocks[] = ['kind' => 'table', 'columns' => $columns, 'widths' => self::SPEC_WIDTHS, 'rows' => $rows];
            }
        }
        $mc = is_array($bom['mass_check'] ?? null) ? $bom['mass_check'] : [];
        if ($mc !== []) {
            $mass = $bom['mass'] ?? [];
            $blocks[] = ['kind' => 'p', 'text' => $this->label('release.label.mass') . ': ' . $this->fmt(isset($mass['title_block_kg']) ? (float)$mass['title_block_kg'] : null) . ' ' . $this->label('calc.unit.mass') . '; ' . $this->fmt(isset($mc['deviation_pct']) ? (float)$mc['deviation_pct'] : null) . ' %'];
        }
        return $blocks;
    }

    /**
     * Блоки записки: разделы rita-calc-note/1 (таблицы, списки, формулы-проверки).
     * @return list<array>
     */
    private function noteBlocks(array $note): array
    {
        $byFormula = [];
        foreach ((array)($note['formulas'] ?? []) as $f) if (is_array($f)) $byFormula[(string)($f['id'] ?? '')] = $f;
        $blocks = [['kind' => 'p', 'text' => trim((string)($note['designation'] ?? '') . ' ' . (string)($note['name'] ?? ''))]];
        foreach ((array)($note['sections'] ?? []) as $sec) {
            if (!is_array($sec)) continue;
            $blocks[] = ['kind' => 'h', 'text' => (string)($sec['title'] ?? '')];
            foreach ((array)($sec['blocks'] ?? []) as $b) {
                if (!is_array($b)) continue;
                $kind = (string)($b['kind'] ?? '');
                if ($kind === 'text' && ($b['text'] ?? '') !== '') {
                    if (($b['title'] ?? '') !== '') $blocks[] = ['kind' => 'h2', 'text' => (string)$b['title']];
                    $blocks[] = ['kind' => 'p', 'text' => (string)$b['text']];
                } elseif ($kind === 'list') {
                    if (($b['title'] ?? '') !== '') $blocks[] = ['kind' => 'h2', 'text' => (string)$b['title']];
                    $blocks[] = ['kind' => 'ul', 'items' => array_values(array_map('strval', (array)($b['items'] ?? [])))];
                } elseif ($kind === 'table') {
                    $cols = array_values(array_map('strval', (array)($b['columns'] ?? [])));
                    $rows = [];
                    foreach ((array)($b['rows'] ?? []) as $r) $rows[] = array_values(array_map('strval', (array)$r));
                    if ($cols !== []) $blocks[] = ['kind' => 'table', 'title' => (string)($b['title'] ?? ''), 'columns' => $cols, 'widths' => $this->evenWidths(count($cols)), 'rows' => $rows];
                } elseif ($kind === 'calc') {
                    $f = $byFormula[(string)($b['formula_id'] ?? '')] ?? null;
                    if (is_array($f)) $blocks[] = ['kind' => 'p', 'text' => $this->formulaLine($f)];
                }
            }
        }
        return $blocks;
    }

    /** Строка формулы-проверки: подстановка, результат, предел и норма. */
    private function formulaLine(array $f): string
    {
        return $this->label('calc.label.formula') . ': ' . (string)($f['formula_tex'] ?? '')
            . '; ' . $this->label('calc.label.result') . ': ' . $this->fmt($this->numOrNull($f['have'] ?? null))
            . '; ' . $this->label('calc.label.limit') . ': ' . $this->fmt($this->numOrNull($f['limit'] ?? null))
            . '; ' . (string)($f['standard'] ?? '');
    }

    // ——— выгрузка: HTML ———

    /** @param list<array> $blocks */
    private function html(string $head, string $name, array $blocks): string
    {
        $out = '<!DOCTYPE html><html lang="ru"><head><meta charset="utf-8"><title>' . $this->esc($head) . '</title></head><body>';
        $out .= '<h1>' . $this->esc($head) . '</h1>';
        if ($name !== '' && $name !== $head) $out .= '<p>' . $this->esc($name) . '</p>';
        foreach ($blocks as $b) {
            $kind = (string)($b['kind'] ?? '');
            if ($kind === 'h') $out .= '<h2>' . $this->esc((string)($b['text'] ?? '')) . '</h2>';
            elseif ($kind === 'h2') $out .= '<h3>' . $this->esc((string)($b['text'] ?? '')) . '</h3>';
            elseif ($kind === 'p') $out .= '<p>' . $this->esc((string)($b['text'] ?? '')) . '</p>';
            elseif ($kind === 'ul') { $out .= '<ul>'; foreach ((array)($b['items'] ?? []) as $it) $out .= '<li>' . $this->esc((string)$it) . '</li>'; $out .= '</ul>'; }
            elseif ($kind === 'table') $out .= $this->htmlTable($b);
        }
        return $out . '</body></html>';
    }

    private function htmlTable(array $b): string
    {
        $title = (string)($b['title'] ?? '');
        $out = $title !== '' ? '<h4>' . $this->esc($title) . '</h4>' : '';
        $out .= '<table border="1" cellspacing="0" cellpadding="2"><thead><tr>';
        foreach ((array)($b['columns'] ?? []) as $c) $out .= '<th>' . $this->esc((string)$c) . '</th>';
        $out .= '</tr></thead><tbody>';
        foreach ((array)($b['rows'] ?? []) as $r) {
            $out .= '<tr>';
            foreach ((array)$r as $cell) $out .= '<td>' . $this->esc((string)$cell) . '</td>';
            $out .= '</tr>';
        }
        return $out . '</tbody></table>';
    }

    /** Плоский текст документа (если записка пришла без готового текста). */
    private function plainText(array $blocks): string
    {
        $out = '';
        foreach ($blocks as $b) {
            $kind = (string)($b['kind'] ?? '');
            if ($kind === 'h' || $kind === 'h2') $out .= "\n## " . (string)($b['text'] ?? '') . "\n";
            elseif ($kind === 'p') $out .= (string)($b['text'] ?? '') . "\n";
            elseif ($kind === 'ul') foreach ((array)($b['items'] ?? []) as $it) $out .= '- ' . $it . "\n";
            elseif ($kind === 'table') {
                $out .= '| ' . implode(' | ', (array)($b['columns'] ?? [])) . " |\n";
                foreach ((array)($b['rows'] ?? []) as $r) $out .= '| ' . implode(' | ', array_map('strval', (array)$r)) . " |\n";
            }
        }
        return trim($out) . "\n";
    }

    // ——— выгрузка: DOCX (OOXML, ZIP store) ———

    /**
     * Книга в DOCX без внешних библиотек: документ собирается в OOXML и упаковывается хранимым ZIP.
     * @param list<array> $blocks
     */
    private function docx(string $head, string $name, array $blocks): string
    {
        $body = '';
        $body .= $this->docxPara($head, 0, true, 16);
        if ($name !== '' && $name !== $head) $body .= $this->docxPara($name, 0, false, 12);
        foreach ($blocks as $b) {
            $kind = (string)($b['kind'] ?? '');
            if ($kind === 'h') $body .= $this->docxPara((string)($b['text'] ?? ''), 0, true, 14);
            elseif ($kind === 'h2') $body .= $this->docxPara((string)($b['text'] ?? ''), 0, true, 12);
            elseif ($kind === 'p') $body .= $this->docxPara((string)($b['text'] ?? ''), 0, false, 11);
            elseif ($kind === 'ul') foreach ((array)($b['items'] ?? []) as $it) $body .= $this->docxPara('- ' . (string)$it, 240, false, 11);
            elseif ($kind === 'table') $body .= $this->docxTable($b);
        }
        $document = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
            . '<w:body>' . $body . '<w:sectPr><w:pgSz w:w="11906" w:h="16838"/><w:pgMar w:top="1134" w:right="850" w:bottom="1134" w:left="1701" w:header="708" w:footer="708" w:gutter="0"/></w:sectPr></w:body></w:document>';
        $files = [
            '[Content_Types].xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
                . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
                . '<Default Extension="xml" ContentType="application/xml"/>'
                . '<Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/></Types>',
            '_rels/.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/></Relationships>',
            'word/document.xml' => $document,
        ];
        return $this->zip($files);
    }

    private function docxPara(string $text, int $indent, bool $bold, int $halfPoints): string
    {
        $rpr = '<w:rPr>' . ($bold ? '<w:b/>' : '') . '<w:sz w:val="' . (2 * $halfPoints) . '"/><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/></w:rPr>';
        $ind = $indent > 0 ? '<w:ind w:left="' . $indent . '"/>' : '';
        return '<w:p><w:pPr>' . $ind . $rpr . '</w:pPr><w:r>' . $rpr . '<w:t xml:space="preserve">' . $this->esc($text) . '</w:t></w:r></w:p>';
    }

    private function docxTable(array $b): string
    {
        $out = '<w:tbl><w:tblPr><w:tblBorders>'
            . '<w:top w:val="single" w:sz="4"/><w:left w:val="single" w:sz="4"/><w:bottom w:val="single" w:sz="4"/><w:right w:val="single" w:sz="4"/><w:insideH w:val="single" w:sz="4"/><w:insideV w:val="single" w:sz="4"/>'
            . '</w:tblBorders></w:tblPr>';
        if (($b['title'] ?? '') !== '') $out .= $this->docxPara((string)$b['title'], 0, true, 12);
        $out .= '<w:tr>';
        foreach ((array)($b['columns'] ?? []) as $c) $out .= '<w:tc><w:p><w:r><w:rPr><w:b/></w:rPr><w:t xml:space="preserve">' . $this->esc((string)$c) . '</w:t></w:r></w:p></w:tc>';
        $out .= '</w:tr>';
        foreach ((array)($b['rows'] ?? []) as $r) {
            $out .= '<w:tr>';
            foreach ((array)$r as $cell) $out .= '<w:tc><w:p><w:r><w:t xml:space="preserve">' . $this->esc((string)$cell) . '</w:t></w:r></w:p></w:tc>';
            $out .= '</w:tr>';
        }
        return $out . '</w:tbl>';
    }

    /**
     * ZIP без сжатия (store): локальные заголовки, центральный каталог, конец архива. Без расширения zip и
     * внешних библиотек — одинаково везде, где есть PHP.
     * @param array<string,string> $files имя → содержимое
     */
    private function zip(array $files): string
    {
        $local = ''; $central = ''; $offset = 0; $count = 0;
        foreach ($files as $name => $data) {
            $crc = crc32($data); $len = strlen($data); $nlen = strlen($name);
            $hdr = pack('VvvvvvVVVvv', 0x04034b50, 20, 0, 0, 0, 0, $crc, $len, $len, $nlen, 0);
            $local .= $hdr . $name . $data;
            $central .= pack('VvvvvvvVVVvvvvvVV', 0x02014b50, 20, 20, 0, 0, 0, 0, $crc, $len, $len, $nlen, 0, 0, 0, 0, 0, $offset) . $name;
            $offset += strlen($hdr) + $nlen + $len;
            $count++;
        }
        return $local . $central . pack('VvvvvVVv', 0x06054b50, 0, 0, $count, $count, strlen($central), strlen($local), 0);
    }

    // ——— выгрузка: PDF ———

    /**
     * PDF из блоков документа: A4, текст шрифтом Type0/Identity-H с картой ToUnicode, таблицы с линиями.
     * @param list<array> $blocks
     */
    private function pdf(string $head, string $name, array $blocks, string $title): string
    {
        $pages = $this->layout($head, $name, $blocks);
        return $this->pdfDocument($pages, $title);
    }

    private const PAGE_W = 595.0;
    private const PAGE_H = 842.0;
    private const MARGIN = 28.0;

    /**
     * Разложить блоки по страницам A4: заголовки, абзацы с переносом, таблицы с сеткой, списки.
     * @param list<array> $blocks
     * @return list<list<array>>
     */
    private function layout(string $head, string $name, array $blocks): array
    {
        $pages = [];
        $ops = [];
        $y = self::PAGE_H - self::MARGIN;
        $left = self::MARGIN;
        $usable = self::PAGE_W - 2 * self::MARGIN;
        $flush = function () use (&$ops, &$pages, &$y): void {
            $pages[] = $ops;
            $ops = [];
            $y = self::PAGE_H - self::MARGIN;
        };
        $put = function (float $x, float $top, float $size, string $s) use (&$ops): void {
            $ops[] = ['v' => 'text', 'x' => $x, 'y' => self::PAGE_H - $top, 's' => $size, 'z' => $s];
        };
        $put($left, $y, 16, $head); $y += 24;
        if ($name !== '' && $name !== $head) { $put($left, $y, 11, $name); $y += 18; }
        $maxChars = static fn(float $size): int => max(20, (int)floor(($usable - 4) / ($size * 0.52)));
        $line = function (string $s, float $size) use (&$y, $left, $flush, $put): void {
            foreach ($this->wrap($s, max(20, (int)floor((self::PAGE_W - 2 * self::MARGIN - 4) / ($size * 0.52)))) as $part) {
                if ($y < self::MARGIN + 20) $flush();
                $put($left, $y, $size, $part);
                $y += 14;
            }
        };

        foreach ($blocks as $b) {
            $kind = (string)($b['kind'] ?? '');
            if ($kind === 'h') {
                if ($y < self::MARGIN + 40) $flush();
                $y += 6; $put($left, $y, 13, (string)($b['text'] ?? '')); $y += 18;
            } elseif ($kind === 'h2') {
                if ($y < self::MARGIN + 30) $flush();
                $y += 3; $put($left, $y, 12, (string)($b['text'] ?? '')); $y += 15;
            } elseif ($kind === 'p') {
                $line((string)($b['text'] ?? ''), 11);
                $y += 4;
            } elseif ($kind === 'ul') {
                foreach ((array)($b['items'] ?? []) as $it) $line('- ' . (string)$it, 11);
                $y += 4;
            } elseif ($kind === 'table') {
                $widths = (array)($b['widths'] ?? $this->evenWidths(count((array)($b['columns'] ?? []))));
                $cols = (array)($b['columns'] ?? []);
                $rows = (array)($b['rows'] ?? []);
                if (($b['title'] ?? '') !== '') { if ($y < self::MARGIN + 30) $flush(); $put($left, $y, 12, (string)$b['title']); $y += 15; }
                if ($y < self::MARGIN + 60) $flush();
                $this->table($ops, $left, $usable, $y, $cols, $rows, $widths, $flush, $put);
                $y += 8;
            }
        }
        $pages[] = $ops;
        return $pages;
    }

    /**
     * Таблица с сеткой: строки текста и линии. Ведёт вертикальную позицию $y сам, переходя на новую страницу.
     * @param list<array> $ops
     * @param list<string> $cols
     * @param list<list<string>> $rows
     * @param list<float> $widths
     */
    private function table(array &$ops, float $left, float $usable, float &$y, array $cols, array $rows, array $widths, callable $flush, callable $put): void
    {
        $lineH = 14.0;
        $xs = [$left];
        $acc = $left;
        foreach ($widths as $w) { $acc += $usable * (float)$w; $xs[] = $acc; }
        $right = end($xs);
        $drawRow = function (array $cells) use (&$ops, &$y, $xs, $right, $lineH, $put): void {
            $top = $y;
            foreach ($cells as $i => $c) $put($xs[$i] ?? $xs[count($xs) - 1], $y, 9, (string)$c);
            $ops[] = ['v' => 'line', 'x1' => $xs[0], 'y1' => self::PAGE_H - $top + 4, 'x2' => $right, 'y2' => self::PAGE_H - $top + 4];
            foreach ($xs as $x) $ops[] = ['v' => 'line', 'x1' => $x, 'y1' => self::PAGE_H - $top + 4, 'x2' => $x, 'y2' => self::PAGE_H - ($top + $lineH) + 4];
            $y += $lineH;
        };
        $drawRow($cols);
        foreach ($rows as $r) {
            if ($y < self::MARGIN + 24) { $flush(); $drawRow($cols); }
            $drawRow($r);
        }
    }

    /** Провести документ PDF: объекты, потоки страниц, шрифт и карта ToUnicode. */
    private function pdfDocument(array $pages, string $title): string
    {
        $cmap = [];
        foreach ($pages as $ops) foreach ($ops as $op) if ($op['v'] === 'text') foreach ($this->units((string)$op['z']) as $u) $cmap[$u] = true;

        $objects = [];
        $pageCount = count($pages);
        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $kids = [];
        $contents = [];
        // 3 — шрифт, 4 — ToUnicode, 5 — набор CID; страницы с 6.
        $objects[3] = '<< /Type /Font /Subtype /Type0 /BaseFont /EskdSans /Encoding /Identity-H /DescendantFonts [5 0 R] /ToUnicode 4 0 R >>';
        $objects[4] = $this->stream($this->cmapBody($cmap));
        $objects[5] = '<< /Type /Font /Subtype /CIDFontType2 /BaseFont /EskdSans /CIDSystemInfo << /Registry (Adobe) /Ordering (Identity) /Supplement 0 >> /DW 1000 >>';
        $n = 6;
        foreach ($pages as $ops) {
            $contentObj = $n++;
            $pageObj = $n++;
            $contents[$pageObj] = $contentObj;
            $objects[$contentObj] = $this->stream($this->content($ops));
            $objects[$pageObj] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 ' . $this->n(self::PAGE_W) . ' ' . $this->n(self::PAGE_H) . '] /Resources << /Font << /F1 3 0 R >> >> /Contents ' . $contentObj . ' 0 R >>';
            $kids[] = $pageObj . ' 0 R';
        }
        $objects[2] = '<< /Type /Pages /Kids [' . implode(' ', $kids) . '] /Count ' . $pageCount . ' >>';
        $infoNum = $n;
        $objects[$infoNum] = '<< /Title (' . $this->pdfLiteral($title) . ') /Producer (Rita Eskd) >>';
        return $this->assemble($objects, 1, $infoNum);
    }

    /** @param array<int,string> $objects */
    private function assemble(array $objects, int $root, int $info): string
    {
        ksort($objects);
        $max = max(array_keys($objects));
        $out = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = [];
        for ($i = 1; $i <= $max; $i++) {
            if (!isset($objects[$i])) continue;
            $offsets[$i] = strlen($out);
            $out .= $i . " 0 obj\n" . $objects[$i] . "\nendobj\n";
        }
        $xrefAt = strlen($out);
        $out .= "xref\n0 " . ($max + 1) . "\n0000000000 65535 f \n";
        for ($i = 1; $i <= $max; $i++) $out .= isset($offsets[$i]) ? sprintf("%010d 00000 n \n", $offsets[$i]) : "0000000000 65535 f \n";
        $out .= "trailer\n<< /Size " . ($max + 1) . " /Root {$root} 0 R /Info {$info} 0 R >>\nstartxref\n{$xrefAt}\n%%EOF\n";
        return $out;
    }

    /** Содержимое страницы: текст, линии, прямоугольники, окружности. */
    private function content(array $ops): string
    {
        $out = "0 0 0 RG 0 0 0 rg\n";
        foreach ($ops as $op) {
            if ($op['v'] === 'text') {
                $out .= 'BT /F1 ' . $this->n((float)$op['s']) . ' Tf 1 0 0 1 ' . $this->n((float)$op['x']) . ' ' . $this->n((float)$op['y']) . ' Tm <' . $this->hex((string)$op['z']) . "> Tj ET\n";
            } elseif ($op['v'] === 'line') {
                $out .= $this->n((float)$op['x1']) . ' ' . $this->n((float)$op['y1']) . ' m ' . $this->n((float)$op['x2']) . ' ' . $this->n((float)$op['y2']) . " l S\n";
            } elseif ($op['v'] === 'rect') {
                $out .= $this->n((float)$op['x']) . ' ' . $this->n((float)$op['y']) . ' ' . $this->n((float)$op['w']) . ' ' . $this->n((float)$op['h']) . " re S\n";
            } elseif ($op['v'] === 'circle') {
                $out .= $this->circle((float)$op['cx'], (float)$op['cy'], (float)$op['r']);
            }
        }
        return $out;
    }

    /** Окружность четырьмя кривыми Безье. */
    private function circle(float $cx, float $cy, float $r): string
    {
        $k = 0.5522847498 * $r;
        return $this->n($cx + $r) . ' ' . $this->n($cy) . " m\n"
            . $this->n($cx + $r) . ' ' . $this->n($cy + $k) . ' ' . $this->n($cx + $k) . ' ' . $this->n($cy + $r) . ' ' . $this->n($cx) . ' ' . $this->n($cy + $r) . " c\n"
            . $this->n($cx - $k) . ' ' . $this->n($cy + $r) . ' ' . $this->n($cx - $r) . ' ' . $this->n($cy + $k) . ' ' . $this->n($cx - $r) . ' ' . $this->n($cy) . " c\n"
            . $this->n($cx - $r) . ' ' . $this->n($cy - $k) . ' ' . $this->n($cx - $k) . ' ' . $this->n($cy - $r) . ' ' . $this->n($cx) . ' ' . $this->n($cy - $r) . " c\n"
            . $this->n($cx + $k) . ' ' . $this->n($cy - $r) . ' ' . $this->n($cx + $r) . ' ' . $this->n($cy - $k) . ' ' . $this->n($cx + $r) . ' ' . $this->n($cy) . " c\n";
    }

    private function stream(string $data): string
    {
        return '<< /Length ' . strlen($data) . " >>\nstream\n" . $data . "\nendstream";
    }

    /** Карта ToUnicode: код = кодовая точка (Identity-H), поэтому сопоставление тождественное. */
    private function cmapBody(array $cmap): string
    {
        $codes = array_keys($cmap);
        sort($codes);
        $out = "/CIDInit /ProcSet findresource begin\n12 dict begin\nbegincmap\n"
            . "/CIDSystemInfo << /Registry (Adobe) /Ordering (Identity) /Supplement 0 >> def\n/CMapName /EskdSans def\n/CMapType 2 def\n"
            . "1 begincodespacerange\n<0000> <FFFF>\nendcodespacerange\n";
        foreach (array_chunk($codes, 100) as $chunk) {
            $out .= count($chunk) . " beginbfchar\n";
            foreach ($chunk as $c) $out .= '<' . sprintf('%04X', $c) . '> <' . sprintf('%04X', $c) . ">\n";
            $out .= "endbfchar\n";
        }
        return $out . "endcmap\nCMapName currentdict /CMap defineresource pop\nend\nend\n";
    }

    /** @return list<string> строки с переносом по границе слова и по ширине */
    private function wrap(string $text, int $maxChars): array
    {
        $text = trim($text);
        if ($text === '') return [''];
        $lines = [];
        foreach (preg_split('/\r?\n/u', $text) ?: [''] as $para) {
            $cur = '';
            foreach (preg_split('/\s+/u', trim($para)) ?: [] as $word) {
                if ($word === '') continue;
                $cand = $cur === '' ? $word : $cur . ' ' . $word;
                if (mb_strlen($cand, 'UTF-8') <= $maxChars) { $cur = $cand; continue; }
                if ($cur !== '') $lines[] = $cur;
                $cur = $word;
                while (mb_strlen($cur, 'UTF-8') > $maxChars) { $lines[] = mb_substr($cur, 0, $maxChars, 'UTF-8'); $cur = mb_substr($cur, $maxChars, null, 'UTF-8'); }
            }
            $lines[] = $cur;
        }
        return $lines;
    }

    /** @return list<int> 16-битные единицы текста (кодовая точка Identity-H) */
    private function units(string $s): array
    {
        $out = [];
        foreach (mb_str_split($s, 1, 'UTF-8') as $ch) {
            $cp = mb_ord($ch, 'UTF-8');
            if ($cp === false) continue;
            if ($cp > 0xFFFF) { $cp -= 0x10000; $out[] = 0xD800 + ($cp >> 10); $out[] = 0xDC00 + ($cp & 0x3FF); }
            else $out[] = $cp;
        }
        return $out;
    }

    private function hex(string $s): string
    {
        $h = '';
        foreach ($this->units($s) as $u) $h .= sprintf('%04X', $u);
        return $h;
    }

    private function pdfLiteral(string $s): string
    {
        return strtr($s, ['\\' => '\\\\', '(' => '\\(', ')' => '\\)']);
    }

    // ——— выгрузка: чертёж SVG/DXF ———

    /** @return array{0:float,1:float} размеры листа в мм */
    private function sheetSize(string $format): array
    {
        $key = strtoupper($format);
        $row = $this->mem->rows("SELECT value FROM rita_draw_rule WHERE code = 'format.sheet_size' AND cond = ? LIMIT 1", ['format=' . $key]);
        if (isset($row[0]['value']) && preg_match('/^(\d+(?:\.\d+)?)x(\d+(?:\.\d+)?)$/', (string)$row[0]['value'], $m)) return [(float)$m[1], (float)$m[2]];
        return self::FALLBACK_SIZES[$key] ?? self::FALLBACK_SIZES['A4'];
    }

    /** Чертёжный лист в SVG: рамка, основная надпись, графика и список позиций. */
    private function sheetSvg(array $sheet): string
    {
        [$w, $h] = $this->sheetSize((string)$sheet['format']);
        $out = '<svg xmlns="http://www.w3.org/2000/svg" width="' . $this->mm($w) . 'mm" height="' . $this->mm($h) . '" viewBox="0 0 ' . $this->mm($w) . ' ' . $this->mm($h) . '">';
        $out .= '<rect x="0" y="0" width="' . $this->mm($w) . '" height="' . $this->mm($h) . '" fill="#ffffff"/>';
        // Рамка: внешняя по 5 мм, внутренняя с полем 20 мм слева (ГОСТ 2.301).
        $out .= $this->svgRect(5, 5, $w - 10, $h - 10);
        $out .= $this->svgRect(20, 5, $w - 25, $h - 10);
        foreach ($sheet['entities'] as $e) $out .= $this->svgEntity($e, $h);
        $out .= $this->titleBlockSvg($w, $h, $sheet);
        if ($sheet['kind'] === 'assembly') $out .= $this->positionsSvg($w, $h, $sheet);
        return $out . '</svg>';
    }

    private function svgEntity(array $e, float $h): string
    {
        if ($e['type'] === 'line') return '<line x1="' . $this->mm($e['x1']) . '" y1="' . $this->mm($h - $e['y1']) . '" x2="' . $this->mm($e['x2']) . '" y2="' . $this->mm($h - $e['y2']) . '" stroke="#000000" stroke-width="0.5"/>';
        if ($e['type'] === 'circle') return '<circle cx="' . $this->mm($e['cx']) . '" cy="' . $this->mm($h - $e['cy']) . '" r="' . $this->mm($e['r']) . '" fill="none" stroke="#000000" stroke-width="0.5"/>';
        if ($e['type'] === 'rect') return $this->svgRect($e['x'], $h - $e['y'] - $e['h'], $e['w'], $e['h']);
        if ($e['type'] === 'text') return '<text x="' . $this->mm($e['x']) . '" y="' . $this->mm($h - $e['y']) . '" font-size="' . $this->mm($e['h']) . '" font-family="sans-serif">' . $this->esc((string)$e['value']) . '</text>';
        return '';
    }

    private function svgRect(float $x, float $y, float $w, float $h): string
    {
        return '<rect x="' . $this->mm($x) . '" y="' . $this->mm($y) . '" width="' . $this->mm($w) . '" height="' . $this->mm($h) . '" fill="none" stroke="#000000" stroke-width="0.5"/>';
    }

    /** Основная надпись ГОСТ 2.104 (форма 1): обозначение, наименование, материал, масса, масштаб, лист. */
    private function titleBlockSvg(float $w, float $h, array $sheet): string
    {
        $bw = 185.0; $bh = 55.0;
        $x = $w - 5 - $bw; $y = 5.0;
        $out = $this->svgRect($x, $y, $bw, $bh);
        $out .= $this->svgLine($x, $y + $bh - 20, $w - 5, $y + $bh - 20);
        $out .= $this->svgText($x + 4, $y + $bh - 6, $sheet['designation']);
        $out .= $this->svgText($x + 4, $y + $bh - 15, $sheet['name']);
        $out .= $this->svgText($x + 4, $y + $bh - 30, $this->label('release.label.material') . ': ' . (string)($sheet['material'] ?? ''));
        $out .= $this->svgText($x + 100, $y + $bh - 30, $this->label('release.label.mass') . ': ' . ($sheet['mass_kg'] !== null ? $this->fmt((float)$sheet['mass_kg']) : ''));
        $out .= $this->svgText($x + 4, $y + $bh - 42, $this->label('release.label.scale') . ': ' . $sheet['scale']);
        $out .= $this->svgText($x + 100, $y + $bh - 42, $this->label('release.label.sheet') . ' ' . (int)$sheet['sheet']);
        $out .= $this->svgText($x + 4, $y + $bh - 52, $this->label('release.doc.' . $sheet['kind']));
        return $out;
    }

    /** Список позиций сборочного чертежа под рамкой листа. */
    private function positionsSvg(float $w, float $h, array $sheet): string
    {
        $out = '';
        $y = 20.0;
        $out .= $this->svgText(24, $y, $this->label('release.label.position'));
        foreach ($sheet['positions'] as $i => $p) {
            $out .= $this->svgCircle(24 + $i * 12, $y + 10, 4);
            $out .= $this->svgTextCentered(24 + $i * 12, $y + 11.5, (string)$p);
        }
        return $out;
    }

    private function svgText(float $x, float $y, string $s): string
    {
        return '<text x="' . $this->mm($x) . '" y="' . $this->mm($y) . '" font-size="3.5" font-family="sans-serif">' . $this->esc($s) . '</text>';
    }

    private function svgTextCentered(float $x, float $y, string $s): string
    {
        return '<text x="' . $this->mm($x) . '" y="' . $this->mm($y) . '" font-size="3" text-anchor="middle" font-family="sans-serif">' . $this->esc($s) . '</text>';
    }

    private function svgLine(float $x1, float $y1, float $x2, float $y2): string
    {
        return '<line x1="' . $this->mm($x1) . '" y1="' . $this->mm($y1) . '" x2="' . $this->mm($x2) . '" y2="' . $this->mm($y2) . '" stroke="#000000" stroke-width="0.35"/>';
    }

    private function svgCircle(float $cx, float $cy, float $r): string
    {
        return '<circle cx="' . $this->mm($cx) . '" cy="' . $this->mm($cy) . '" r="' . $this->mm($r) . '" fill="none" stroke="#000000" stroke-width="0.35"/>';
    }

    /** Чертёжный лист в DXF R12 с честными слоями ЕСКД (лин. единицы — мм). */
    private function sheetDxf(array $sheet): string
    {
        [$w, $h] = $this->sheetSize((string)$sheet['format']);
        $entities = '';
        $entities .= $this->dxfRect(5, 5, $w - 10, $h - 10, 'FRAME');
        $entities .= $this->dxfRect(20, 5, $w - 25, $h - 10, 'FRAME');
        foreach ($sheet['entities'] as $e) $entities .= $this->dxfEntity($e);
        $bx = $w - 5 - 185.0; $by = 5.0;
        $entities .= $this->dxfRect($bx, $by, 185.0, 55.0, 'TITLE');
        $entities .= $this->dxfText($bx + 4, $by + 49, 4, $sheet['designation'], 'TITLE');
        $entities .= $this->dxfText($bx + 4, $by + 40, 3.5, $sheet['name'], 'TITLE');
        $entities .= $this->dxfText($bx + 4, $by + 25, 3, $this->label('release.label.material') . ': ' . (string)($sheet['material'] ?? ''), 'TITLE');
        $entities .= $this->dxfText($bx + 100, $by + 25, 3, $this->label('release.label.mass') . ': ' . ($sheet['mass_kg'] !== null ? $this->fmt((float)$sheet['mass_kg']) : ''), 'TITLE');
        $entities .= $this->dxfText($bx + 4, $by + 13, 3, $this->label('release.label.scale') . ': ' . $sheet['scale'], 'TITLE');
        $entities .= $this->dxfText($bx + 100, $by + 13, 3, $this->label('release.label.sheet') . ' ' . (int)$sheet['sheet'], 'TITLE');
        $entities .= $this->dxfText($bx + 4, $by + 4, 3, $this->label('release.doc.' . $sheet['kind']), 'TITLE');
        if ($sheet['kind'] === 'assembly') {
            $entities .= $this->dxfText(24, 30, 3.5, $this->label('release.label.position'), 'TEXT');
            foreach ($sheet['positions'] as $i => $p) {
                $entities .= $this->dxfCircle(24 + $i * 12, 20, 4, 'DIM');
                $entities .= $this->dxfText(24 + $i * 12 - 3, 19, 3, (string)$p, 'TEXT');
            }
        }
        $layers = [['0', 7], ['FRAME', 7], ['TITLE', 7], ['THIN', 8], ['DIM', 4], ['TEXT', 7]];
        return $this->dxfDocument($layers, $entities);
    }

    private function dxfEntity(array $e): string
    {
        if ($e['type'] === 'line') return $this->dxfLine($e['x1'], $e['y1'], $e['x2'], $e['y2'], 'THIN');
        if ($e['type'] === 'circle') return $this->dxfCircle($e['cx'], $e['cy'], $e['r'], 'THIN');
        if ($e['type'] === 'rect') return $this->dxfRect($e['x'], $e['y'], $e['w'], $e['h'], 'THIN');
        if ($e['type'] === 'text') return $this->dxfText($e['x'], $e['y'], $e['h'], (string)$e['value'], 'TEXT');
        return '';
    }

    private function dxfLine(float $x1, float $y1, float $x2, float $y2, string $layer): string
    {
        return "0\nLINE\n8\n{$layer}\n10\n" . $this->n($x1) . "\n20\n" . $this->n($y1) . "\n11\n" . $this->n($x2) . "\n21\n" . $this->n($y2) . "\n";
    }

    private function dxfCircle(float $cx, float $cy, float $r, string $layer): string
    {
        return "0\nCIRCLE\n8\n{$layer}\n10\n" . $this->n($cx) . "\n20\n" . $this->n($cy) . "\n40\n" . $this->n($r) . "\n";
    }

    private function dxfRect(float $x, float $y, float $w, float $h, string $layer): string
    {
        return $this->dxfLine($x, $y, $x + $w, $y, $layer) . $this->dxfLine($x + $w, $y, $x + $w, $y + $h, $layer)
            . $this->dxfLine($x + $w, $y + $h, $x, $y + $h, $layer) . $this->dxfLine($x, $y + $h, $x, $y, $layer);
    }

    private function dxfText(float $x, float $y, float $hs, string $value, string $layer): string
    {
        return "0\nTEXT\n8\n{$layer}\n10\n" . $this->n($x) . "\n20\n" . $this->n($y) . "\n40\n" . $this->n($hs) . "\n1\n" . $value . "\n";
    }

    /** @param list<array{0:string,1:int}> $layers */
    private function dxfDocument(array $layers, string $entities): string
    {
        $tables = "0\nSECTION\n2\nTABLES\n0\nTABLE\n2\nLAYER\n70\n" . count($layers) . "\n";
        foreach ($layers as [$name, $color]) {
            $tables .= "0\nLAYER\n2\n{$name}\n70\n0\n62\n{$color}\n6\nCONTINUOUS\n";
        }
        $tables .= "0\nENDTAB\n0\nENDSEC\n";
        $header = "0\nSECTION\n2\nHEADER\n9\n\$ACADVER\n1\nAC1009\n9\n\$INSUNITS\n70\n4\n0\nENDSEC\n";
        return $header . $tables . "0\nSECTION\n2\nENTITIES\n" . $entities . "0\nENDSEC\n0\nEOF\n";
    }

    // ——— данные и мелочи ———

    /** Значение правила rita_draw_rule по коду (кэш привязан к поколению таблицы). */
    private function label(string $code): string
    {
        $gen = $this->mem->tableGen('rita_draw_rule');
        if ($this->gen !== $gen) { $this->labels = []; $this->gen = $gen; }
        if (!array_key_exists($code, $this->labels)) {
            $this->labels[$code] = (string)($this->mem->value('SELECT value FROM rita_draw_rule WHERE code = ?', [$code]) ?? '');
        }
        return $this->labels[$code];
    }

    /** @return list<float> равные доли ширины столбцов */
    private function evenWidths(int $n): array
    {
        if ($n <= 0) return [];
        return array_fill(0, $n, 1.0 / $n);
    }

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

    /** Число для PDF/DXF: без лишних нулей, точка как разделитель. */
    private function n(float $v): string
    {
        $s = rtrim(rtrim(number_format($v, 3, '.', ''), '0'), '.');
        return $s === '' || $s === '-' ? '0' : $s;
    }

    private function mm(float $v): string { return $this->n($v); }

    /** Безопасное имя файла: убрать разделители пути и пробелы (буквы не трогаем). */
    private function safe(string $s): string
    {
        return trim(preg_replace('/[\\\\\/:*?"<>|\s]+/u', '_', $s) ?? '', '_');
    }

    private function esc(string $s): string { return htmlspecialchars($s, ENT_QUOTES); }
}
