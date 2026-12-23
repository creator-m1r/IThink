<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../infra/RitaMemory.php';

/**
 * Приёмка комплекта ЕСКД (f6-4-4, ai-engineer/06 §4, ai-engineer/17 §3–4): автоматический контролёр листа и
 * комплекта поверх выпуска rita-eskd-release/1.
 *
 * Проверяет семь вещей: полноту документов и файлов (СП, ПЗ, сборочный и детальные чертежи в своих форматах),
 * целостность каждого файла (размер и отпечаток сходятся с содержимым, формат узнаётся по началу), совпадение
 * позиций сборочного чертежа со строками спецификации 1-в-1 и наличие чертежа каждой оригинальной детали,
 * массу основной надписи против масс тел B-Rep, отсутствие наложений текста на листах (2D AABB overlap = 0) и
 * выхода за поле листа, разомкнутость размерных цепей (граф размеров — лес без циклов) и полноту проверок записки
 * со ссылками на нормы.
 *
 * PHP держит только порядок проверки и арифметику. Названия проверок и тексты замечаний — строки rita_draw_rule
 * (коды accept.*), поэтому в коде нет русских слов. Вход — спецификация rita-bom/1 и выпуск rita-eskd-release/1;
 * выход — rita-eskd-acceptance/1: проверки, замечания, приговор и сводка.
 *
 * Единицы: миллиметры листа, килограммы массы, байты файла; площадь наложения — мм².
 */
final class RitaEskdAcceptance
{
    public const SCHEMA = 'rita-eskd-acceptance/1';

    /** Обязательные форматы файлов по виду документа (ГОСТ 2.102/2.105/2.106/2.109). */
    private const REQUIRED_FORMATS = [
        'assembly_drawing' => ['svg', 'dxf'],
        'detail_drawing' => ['svg', 'dxf'],
        'specification' => ['html', 'docx', 'pdf'],
        'calc_note' => ['md', 'html', 'docx', 'pdf'],
    ];

    /** Допустимая площадь наложения двух подписей листа, мм² (ai-engineer/06 §4: overlap = 0). */
    private const OVERLAP_MM2 = 0.01;

    /** Порядок проверок: код — порядок, названия — данные rita_draw_rule. */
    private const CHECKS = ['package', 'integrity', 'positions', 'mass', 'layout', 'chains', 'norms'];

    /** @var array<string,string> кэш значений rita_draw_rule по коду */
    private array $labels = [];
    private string $gen = '';

    public function __construct(private RitaMemory $mem) {}

    /**
     * Проверить комплект. $bom — rita-bom/1, $release — rita-eskd-release/1.
     * @return array rita-eskd-acceptance/1
     */
    public function check(array $bom, array $release): array
    {
        $checks = [
            'package' => $this->checkPackage($bom, $release),
            'integrity' => $this->checkIntegrity($release),
            'positions' => $this->checkPositions($bom, $release),
            'mass' => $this->checkMass($bom, $release),
            'layout' => $this->checkLayout($release),
            'chains' => $this->checkChains($release),
            'norms' => $this->checkNorms($bom),
        ];

        $issues = [];
        $passed = 0;
        foreach (self::CHECKS as $code) {
            if ($checks[$code]['ok']) $passed++;
            foreach ($checks[$code]['issues'] as $i) $issues[] = $i;
        }
        usort($issues, static fn(array $a, array $b): int => [$a['code'], $a['ref']] <=> [$b['code'], $b['ref']]);

        $errors = 0;
        $warnings = 0;
        foreach ($issues as $i) {
            if ($i['severity'] === 'error') $errors++;
            else $warnings++;
        }

        $positions = 0;
        foreach ((array)($release['plan'] ?? []) as $s) {
            if (is_array($s) && ($s['kind'] ?? '') === 'assembly') $positions += count((array)($s['positions'] ?? []));
        }

        $failed = count(self::CHECKS) - $passed;

        return [
            'schema' => self::SCHEMA,
            'designation' => (string)($release['designation'] ?? $bom['designation'] ?? ''),
            'name' => (string)($release['name'] ?? $bom['name'] ?? ''),
            'passed' => $failed === 0,
            'verdict' => $this->label($failed === 0 ? 'accept.text.passed' : 'accept.text.failed'),
            'checks' => array_values($checks),
            'issues' => $issues,
            'summary' => [
                'checks' => count(self::CHECKS),
                'passed' => $passed,
                'failed' => $failed,
                'issues' => count($issues),
                'errors' => $errors,
                'warnings' => $warnings,
                'sheets' => count((array)($release['plan'] ?? [])),
                'files' => count((array)($release['files'] ?? [])),
                'positions' => $positions,
            ],
        ];
    }

    // ——— проверки ———

    /** @return array полнота документов и обязательных форматов */
    private function checkPackage(array $bom, array $release): array
    {
        $issues = [];
        $files = [];
        foreach ((array)($release['files'] ?? []) as $f) if (is_array($f) && isset($f['id'])) $files[(string)$f['id']] = $f;

        $seen = [];
        $checked = 0;
        foreach ((array)($release['documents'] ?? []) as $doc) {
            if (!is_array($doc)) continue;
            $code = (string)($doc['code'] ?? '');
            $seen[$code] = true;
            $formats = [];
            foreach ((array)($doc['files'] ?? []) as $id) {
                $id = (string)$id;
                if (!isset($files[$id])) {
                    $issues[] = $this->issue('required_file', 'error', (string)($doc['designation'] ?? $code), ['file' => $id]);
                    continue;
                }
                $formats[(string)($files[$id]['format'] ?? '')] = true;
                $checked++;
            }
            foreach (self::REQUIRED_FORMATS[$code] ?? [] as $fmt) {
                if (!isset($formats[$fmt])) {
                    $issues[] = $this->issue('required_file', 'error', (string)($doc['designation'] ?? $code), ['format' => $fmt, 'doc' => $code]);
                }
            }
        }

        if ($bom !== []) {
            foreach (['assembly_drawing', 'specification'] as $must) {
                if (!isset($seen[$must])) {
                    $issues[] = $this->issue('required_file', 'error', (string)($release['designation'] ?? ''), ['doc' => $must]);
                }
            }
            if ((array)($bom['calc_note'] ?? []) !== [] && !isset($seen['calc_note'])) {
                $issues[] = $this->issue('required_file', 'warn', (string)($release['designation'] ?? ''), ['doc' => 'calc_note']);
            }
        }

        return $this->verdict('package', $issues, $checked, true);
    }

    /** @return array размер и отпечаток каждого файла сходятся с содержимым, формат узнаётся */
    private function checkIntegrity(array $release): array
    {
        $issues = [];
        $checked = 0;
        foreach ((array)($release['files'] ?? []) as $f) {
            if (!is_array($f)) continue;
            $name = (string)($f['name'] ?? '');
            $raw = $this->decode($f);
            if ($raw === null) {
                $issues[] = $this->issue('file_corrupt', 'error', $name, ['why' => 'encoding']);
                continue;
            }
            $checked++;
            if (strlen($raw) !== (int)($f['bytes'] ?? -1)) {
                $issues[] = $this->issue('file_corrupt', 'error', $name, ['why' => 'size', 'got' => strlen($raw), 'declared' => (int)($f['bytes'] ?? -1)]);
            }
            if (!hash_equals((string)($f['sha256'] ?? ''), hash('sha256', $raw))) {
                $issues[] = $this->issue('file_corrupt', 'error', $name, ['why' => 'sha256']);
            }
            if (!$this->signatureOk((string)($f['format'] ?? ''), $raw)) {
                $issues[] = $this->issue('file_corrupt', 'error', $name, ['why' => 'signature', 'format' => (string)($f['format'] ?? '')]);
            }
        }
        return $this->verdict('integrity', $issues, $checked, true);
    }

    /** @return array позиции сборочного листа совпадают со строками спецификации, у каждой детали есть чертёж */
    private function checkPositions(array $bom, array $release): array
    {
        $issues = [];
        $expected = [];
        $partRows = [];
        foreach ((array)($bom['bom_rows'] ?? []) as $r) {
            if (!is_array($r)) continue;
            if (($r['position'] ?? null) !== null) $expected[(int)$r['position']] = (string)($r['designation'] ?? $r['name'] ?? '');
            if (($r['section'] ?? '') === 'parts') $partRows[(string)($r['designation'] ?? '')] = $r;
        }

        $found = [];
        $duplicates = [];
        $detailDesignations = [];
        foreach ((array)($release['plan'] ?? []) as $s) {
            if (!is_array($s)) continue;
            $kind = (string)($s['kind'] ?? '');
            if ($kind === 'assembly') {
                $seenSheet = [];
                foreach ((array)($s['positions'] ?? []) as $p) {
                    $p = (int)$p;
                    if (isset($seenSheet[$p])) $duplicates[$p] = true;
                    $seenSheet[$p] = true;
                    $found[$p] = true;
                }
            } elseif ($kind === 'part') {
                $detailDesignations[(string)($s['designation'] ?? '')] = true;
            }
        }

        foreach ($duplicates as $p => $_) {
            $issues[] = $this->issue('position_duplicate', 'error', (string)$p, []);
        }
        foreach ($expected as $p => $ref) {
            if (!isset($found[$p])) $issues[] = $this->issue('position_missing', 'error', (string)$ref, ['position' => $p]);
        }
        foreach ($found as $p => $_) {
            if (!isset($expected[$p])) $issues[] = $this->issue('position_extra', 'error', (string)$p, ['position' => $p]);
        }
        foreach ($partRows as $designation => $row) {
            if ($designation === '') continue;
            if (!isset($detailDesignations[$designation])) {
                $issues[] = $this->issue('part_drawing_missing', 'error', $designation, ['name' => (string)($row['name'] ?? '')]);
            }
        }
        foreach ($detailDesignations as $designation => $_) {
            if ($designation !== '' && !isset($partRows[$designation])) {
                $issues[] = $this->issue('sheet_not_in_bom', 'error', $designation, []);
            }
        }

        return $this->verdict('positions', $issues, count($expected), $expected !== []);
    }

    /** @return array масса основной надписи сходится с ΣρV, массы детальных листов — со строками спецификации */
    private function checkMass(array $bom, array $release): array
    {
        $issues = [];
        $mass = is_array($bom['mass'] ?? null) ? $bom['mass'] : [];
        $mc = is_array($bom['mass_check'] ?? null) ? $bom['mass_check'] : [];
        $checked = 0;

        if ($mc !== []) {
            $checked++;
            if (!($mc['ok'] ?? false)) {
                $issues[] = $this->issue('mass_mismatch', 'error', (string)($bom['designation'] ?? ''), [
                    'offenders' => count((array)($mc['offenders'] ?? [])),
                    'deviation_pct' => (float)($mc['deviation_pct'] ?? 0.0),
                ]);
            }
        }

        if ($mass !== []) {
            $checked++;
            $sum = (float)($mass['parts_kg'] ?? 0.0) + (float)($mass['standard_kg'] ?? 0.0) + (float)($mass['materials_kg'] ?? 0.0);
            if (abs($sum - (float)($mass['title_block_kg'] ?? 0.0)) > 1e-6) {
                $issues[] = $this->issue('mass_mismatch', 'error', (string)($bom['designation'] ?? ''), ['why' => 'title_block']);
            }
        }

        $partRows = [];
        foreach ((array)($bom['bom_rows'] ?? []) as $r) {
            if (is_array($r) && ($r['section'] ?? '') === 'parts') $partRows[(string)($r['designation'] ?? '')] = $r;
        }
        foreach ((array)($release['plan'] ?? []) as $s) {
            if (!is_array($s) || ($s['kind'] ?? '') !== 'part') continue;
            $designation = (string)($s['designation'] ?? '');
            $row = $partRows[$designation] ?? null;
            if (!is_array($row) || ($s['mass_kg'] ?? null) === null || ($row['mass_kg'] ?? null) === null) continue;
            $checked++;
            if (abs((float)$s['mass_kg'] - (float)$row['mass_kg']) > 1e-6) {
                $issues[] = $this->issue('mass_mismatch', 'error', $designation, [
                    'why' => 'detail_sheet',
                    'sheet_kg' => (float)$s['mass_kg'],
                    'spec_kg' => (float)$row['mass_kg'],
                ]);
            }
        }

        return $this->verdict('mass', $issues, $checked, $mass !== [] || $mc !== []);
    }

    /** @return array наложений подписей нет (2D AABB overlap = 0), все подписи внутри поля листа */
    private function checkLayout(array $release): array
    {
        $issues = [];
        $byDoc = [];
        foreach ((array)($release['files'] ?? []) as $f) {
            if (is_array($f) && ($f['format'] ?? '') === 'svg') $byDoc[(string)($f['doc_code'] ?? '')] = $f;
        }

        $checked = 0;
        foreach ((array)($release['plan'] ?? []) as $s) {
            if (!is_array($s)) continue;
            $code = (string)($s['code'] ?? '');
            $svg = $byDoc[$code] ?? null;
            if (!is_array($svg)) continue;
            $checked++;
            $raw = $this->raw($svg);
            [$w, $h] = $this->svgSize($raw);
            $boxes = $this->textBoxes($raw);
            foreach ($boxes as $i => $b) {
                if ($b['x0'] < 0.0 || $b['y0'] < 0.0 || $b['x1'] > $w || $b['y1'] > $h) {
                    $issues[] = $this->issue('out_of_sheet', 'error', $code, ['text' => $i]);
                }
            }
            $n = count($boxes);
            for ($i = 0; $i < $n; $i++) {
                for ($j = $i + 1; $j < $n; $j++) {
                    if ($this->overlap($boxes[$i], $boxes[$j]) > self::OVERLAP_MM2) {
                        $issues[] = $this->issue('text_overlap', 'error', $code, ['first' => $i, 'second' => $j]);
                    }
                }
            }
        }

        return $this->verdict('layout', $issues, $checked, $checked > 0);
    }

    /** @return array граф размеров каждой детали — лес без циклов (незамкнутые цепи, ГОСТ 2.307) */
    private function checkChains(array $release): array
    {
        $issues = [];
        $checked = 0;
        $applicable = false;
        foreach ((array)($release['plan'] ?? []) as $s) {
            if (!is_array($s)) continue;
            $dims = (array)($s['dimensions'] ?? []);
            if ($dims === []) continue;
            $applicable = true;
            $parent = [];
            $find = function (string $x) use (&$parent, &$find): string {
                if (!isset($parent[$x])) $parent[$x] = $x;
                if ($parent[$x] !== $x) $parent[$x] = $find($parent[$x]);
                return $parent[$x];
            };
            foreach ($dims as $d) {
                if (!is_array($d)) continue;
                $checked++;
                $a = (string)($d['from'] ?? '');
                $b = (string)($d['to'] ?? '');
                $ra = $find($a);
                $rb = $find($b);
                if ($ra === $rb) {
                    $issues[] = $this->issue('closed_chain', 'error', (string)($s['code'] ?? ''), ['from' => $a, 'to' => $b]);
                } else {
                    $parent[$ra] = $rb;
                }
            }
        }

        return $this->verdict('chains', $issues, $checked, $applicable);
    }

    /** @return array у каждой проверки записки есть норма, провалов нет */
    private function checkNorms(array $bom): array
    {
        $issues = [];
        $note = is_array($bom['calc_note'] ?? null) ? $bom['calc_note'] : [];
        if ($note === []) return $this->verdict('norms', $issues, 0, false);

        $formulas = (array)($note['formulas'] ?? []);
        foreach ($formulas as $f) {
            if (!is_array($f)) continue;
            if ((string)($f['standard'] ?? '') === '') {
                $issues[] = $this->issue('norm_missing', 'error', (string)($f['id'] ?? ''), []);
            }
        }
        $failed = (int)($note['checks_summary']['failed'] ?? 0);
        if ($failed > 0) {
            $issues[] = $this->issue('check_failed', 'error', (string)($note['designation'] ?? $note['name'] ?? ''), ['failed' => $failed]);
        }

        return $this->verdict('norms', $issues, count($formulas), true);
    }

    // ——— разбор файлов ———

    /** @return array{0:float,1:float} ширина и высота листа SVG в мм */
    private function svgSize(string $svg): array
    {
        $w = 210.0;
        $h = 297.0;
        if (preg_match('/\bwidth="([\d.]+)mm"/', $svg, $m)) $w = (float)$m[1];
        if (preg_match('/\bheight="([\d.]+)mm"/', $svg, $m)) $h = (float)$m[1];
        return [$w, $h];
    }

    /**
     * Подписи листа рамками 2D AABB. Ширина оценивается по числу символов и кеглю — этого хватает, чтобы
     * поймать наложение подписей (ai-engineer/17 §3.2: любое пересечение AABB > 0.01 мм² недопустимо).
     * @return list<array{x0:float,y0:float,x1:float,y1:float}>
     */
    private function textBoxes(string $svg): array
    {
        $boxes = [];
        if (!preg_match_all('/<text\s+([^>]*)>([^<]*)<\/text>/u', $svg, $matches, PREG_SET_ORDER)) return $boxes;
        foreach ($matches as $m) {
            $attrs = $m[1];
            $text = html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $x = $this->attr($attrs, 'x', 0.0);
            $y = $this->attr($attrs, 'y', 0.0);
            $size = $this->attr($attrs, 'font-size', 3.5);
            if ($size <= 0.0) continue;
            $width = mb_strlen($text, 'UTF-8') * $size * 0.62;
            $anchor = preg_match('/text-anchor="([a-z]+)"/', $attrs, $am) ? $am[1] : 'start';
            $x0 = $anchor === 'middle' ? $x - $width / 2.0 : ($anchor === 'end' ? $x - $width : $x);
            $boxes[] = ['x0' => $x0, 'y0' => $y - 0.75 * $size, 'x1' => $x0 + $width, 'y1' => $y + 0.25 * $size];
        }
        return $boxes;
    }

    private function attr(string $attrs, string $name, float $default): float
    {
        return preg_match('/\b' . preg_quote($name, '/') . '="([-+]?[\d.]+)"/', $attrs, $m) ? (float)$m[1] : $default;
    }

    /** @param array{x0:float,y0:float,x1:float,y1:float} $a @param array{x0:float,y0:float,x1:float,y1:float} $b */
    private function overlap(array $a, array $b): float
    {
        $w = min($a['x1'], $b['x1']) - max($a['x0'], $b['x0']);
        $h = min($a['y1'], $b['y1']) - max($a['y0'], $b['y0']);
        return $w > 0.0 && $h > 0.0 ? $w * $h : 0.0;
    }

    private function raw(array $file): string
    {
        return $this->decode($file) ?? '';
    }

    private function decode(array $file): ?string
    {
        $content = (string)($file['content'] ?? '');
        if (($file['encoding'] ?? 'utf8') === 'base64') {
            $raw = base64_decode($content, true);
            return $raw === false ? null : $raw;
        }
        return $content;
    }

    private function signatureOk(string $format, string $raw): bool
    {
        return match ($format) {
            'pdf' => str_starts_with($raw, '%PDF-'),
            'docx' => str_starts_with($raw, 'PK'),
            'svg' => str_starts_with($raw, '<svg') && str_ends_with($raw, '</svg>'),
            'dxf' => str_contains($raw, 'SECTION') && str_contains($raw, 'EOF'),
            'html' => str_contains($raw, '<html'),
            'md' => trim($raw) !== '',
            default => $raw !== '',
        };
    }

    // ——— вывод ———

    /**
     * @param list<array> $issues
     * @return array{code:string,title:string,ok:bool,applicable:bool,checked:int,issues:list<array>}
     */
    private function verdict(string $code, array $issues, int $checked, bool $applicable): array
    {
        return [
            'code' => $code,
            'title' => $this->label('accept.check.' . $code),
            'ok' => $issues === [],
            'applicable' => $applicable,
            'checked' => $checked,
            'issues' => array_values($issues),
        ];
    }

    /** @param array<string,mixed> $detail */
    private function issue(string $code, string $severity, string $ref, array $detail): array
    {
        return [
            'code' => $code,
            'severity' => $severity,
            'ref' => $ref,
            'message' => $this->label('accept.issue.' . $code),
            'detail' => $detail,
        ];
    }

    /** Значение правила rita_draw_rule по коду (кэш привязан к поколению таблицы). */
    private function label(string $code): string
    {
        $gen = $this->mem->tableGen('rita_draw_rule');
        if ($this->gen !== $gen) {
            $this->labels = [];
            $this->gen = $gen;
        }
        if (!array_key_exists($code, $this->labels)) {
            $this->labels[$code] = (string)($this->mem->value('SELECT value FROM rita_draw_rule WHERE code = ?', [$code]) ?? '');
        }
        return $this->labels[$code];
    }
}
