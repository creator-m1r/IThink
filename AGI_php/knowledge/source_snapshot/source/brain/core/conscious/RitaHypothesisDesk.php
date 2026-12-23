<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/infra/RitaMemory.php';

/**
 * Стол гипотез (D-494m): Рита сама читает журнал гипотез, раскладывает записи по областям мышления (признаки —
 * rita_hyp_area), видит повторы (доля общих основ) и ставит очередь проверки: сначала открытые и дешёвые.
 * Зачем: гипотез сотни — разбирать их руками долго; человек или Claude управляет столом коротким шифром «& H …»,
 * Рита отвечает обратным шифром (счёт и номера), без пересылки текстов. Слова и статусы — данные plan.hyp.
 *   & H ?            — сколько гипотез по статусам и областям
 *   & H sort [n]     — очередь проверки (открытые: область, цена, повторы)
 *   & H <номер>      — одна гипотеза: статус, область, суть (первые слова)
 *   & H test <номер> — проверка: опыты, названные в гипотезе (E-…), её собственные тесты (Rita/tests/…), иначе мерило
 *                      области (rita_hyp_measure); итог — запись в журнал опытов (только дописывается)
 *   & H pass         — проход всех открытых: мерило каждой области — один раз; по каждой — свидетельства и предложение
 *                      (свои тесты прошли → подтверждается; опыты в журнале есть → свериться с итогом; иначе — нужен опыт);
 *                      отчёт — Rita/var/lab/hyp/pass-<дата>.md, в журнал опытов — одна сводная запись
 *   & H verify [apply] — сверка открытых гипотез с опытами, названными в них: раздел опыта в журнале → абзац итога →
 *                      признаки (v.neg / v.part / v.pos); apply — статус по итогу (подтверждается / в работе /
 *                      не подтвердилась), неясное не трогается
 *   & H <номер> = <статус> ; итог — смена статуса в журнале гипотез (решение человека или Claude по свидетельствам)
 */
final class RitaHypothesisDesk
{
    private array $w = [];

    public function __construct(private RitaMemory $mem, private string $root)
    {
        foreach ($mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'plan.hyp' AND version = 1") as $r) $this->w[(string)$r['key_name']] = (string)$r['dir'];
    }

    /** Команда стола → обратный шифр. */
    public function run(string $cmd): string
    {
        $all = $this->read();
        $arg = trim((string)preg_replace('/^\s*&\s*H\b/u', '', $cmd));
        if ($arg === '' || $arg === '?') return $this->summary($all);
        if (preg_match('/^sort\s*(\d+)?/u', $arg, $m)) return $this->queue($all, (int)($m[1] ?? 10));
        if (preg_match('/^pass\b/u', $arg)) return $this->pass($all);
        if (preg_match('/^verify\b(.*)$/u', $arg, $m)) return $this->verify($all, str_contains($m[1], 'apply'));
        if (preg_match('/^test\s+(\S+)/u', $arg, $m)) { foreach ($all as $h) if ($h['id'] === $m[1]) return $this->test($h); return $m[1] . ' ?'; }
        if (preg_match('/^(\S+)\s*=\s*([^;]+?)\s*(?:;\s*(.*))?$/u', $arg, $m)) { foreach ($all as $h) if ($h['id'] === $m[1]) return $this->setStatus($h, trim($m[2]), trim($m[3] ?? '')); return $m[1] . ' ?'; }
        foreach ($all as $h) if ($h['id'] === $arg) return $h['id'] . ' | ' . $h['status'] . ' | ' . $h['area'] . ' | ' . mb_substr($h['gist'], 0, 160);
        return $arg . ' ?';
    }

    /** Записи журнала: строки таблиц «| В-1 | статус | гипотеза | …» и абзацы «П-m-480 · дата · Гипотеза: …». */
    public function read(): array
    {
        $path = $this->root . '/' . ($this->w['file'] ?? '');
        if (!is_file($path)) return [];
        $out = [];
        $idp = (string)($this->w['id_prefix'] ?? '');
        $mark = preg_quote((string)($this->w['status_mark'] ?? ''), '/');
        $resCol = null; $resName = mb_strtolower((string)($this->w['v.result_col'] ?? ''));
        foreach (preg_split('/\R/u', (string)file_get_contents($path)) ?: [] as $line) {
            // Шапка таблицы: какой столбец — «Где результат» (опыт-итог); у таблиц без него итога нет.
            if (preg_match('/^\|\s*№\s*\|/u', $line)) { $resCol = null; foreach (explode('|', $line) as $i => $c) if ($resName !== '' && mb_strtolower(trim($c)) === $resName) $resCol = $i; continue; }
            if (preg_match('/^\|\s*((?:' . $idp . ')-[\w\-]+)\s*\|\s*([^|]*)\|\s*([^|]*)\|/u', $line, $m)) {
                $e = $this->entry($m[1], $m[2], $m[3], $line);
                $cells = explode('|', $line);
                $e['result'] = $resCol !== null ? trim((string)($cells[$resCol] ?? '')) : '';
                $out[] = $e;
            } elseif (preg_match('/^((?:' . $idp . ')-[\w\-]+)\s*·\s*[\d\-]+\s*·\s*(.*)$/u', $line, $m)) {
                $st = preg_match('/' . $mark . '\s*([\p{Cyrillic} ]+)/u', $m[2], $s) ? $s[1] : (string)($this->first('open') ?? '');
                $e = $this->entry($m[1], $st, $m[2], $line); $e['result'] = ''; $out[] = $e;
            }
        }
        return $out;
    }

    private function entry(string $id, string $status, string $text, string $line): array
    {
        $text = trim((string)preg_replace('/\*\*/', '', $text));
        $st = $this->statusOf($status);
        return ['id' => trim($id), 'status' => $st, 'raw' => trim($status), 'gist' => $text, 'area' => $this->area($line), 'stems' => $this->stems($text), 'line' => $line];
    }

    /** Статус записи — первое слово из списков данных (open / done / no); иначе как написано. */
    private function statusOf(string $s): string
    {
        $low = mb_strtolower(trim($s));
        foreach (['open', 'done', 'no'] as $k) foreach (explode('|', (string)($this->w[$k] ?? '')) as $v) if ($v !== '' && str_starts_with($low, $v)) return $v;
        return (string)(preg_split('/[\s(,.;:]+/u', $low)[0] ?? $low);
    }

    private function first(string $k): ?string { return explode('|', (string)($this->w[$k] ?? ''))[0] ?? null; }

    private function group(string $status): string
    {
        foreach (['open', 'done', 'no'] as $k) if (in_array($status, explode('|', (string)($this->w[$k] ?? '')), true)) return $k;
        return 'open';
    }

    /** Область мышления по признакам текста (сумма весов основ). */
    private function area(string $text): string
    {
        static $areas = null;
        $areas ??= $this->mem->rows('SELECT stem, area, w FROM rita_hyp_area');
        $low = mb_strtolower($text); $score = [];
        foreach ($areas as $a) if (mb_strpos($low, (string)$a['stem']) !== false) $score[$a['area']] = ($score[$a['area']] ?? 0) + (int)$a['w'];
        if ($score === []) return (string)($this->w['w.other'] ?? '');
        arsort($score);
        return (string)array_key_first($score);
    }

    /** Основы содержательных слов (для повторов). */
    private function stems(string $text): array
    {
        $out = [];
        foreach (preg_split('/[^\p{L}\d]+/u', mb_strtolower($text)) ?: [] as $t) if (mb_strlen($t) >= 5) $out[mb_substr($t, 0, 6)] = true;
        return array_keys($out);
    }

    /** & H ? — счёт по статусам и областям. */
    private function summary(array $all): string
    {
        $st = []; $ar = [];
        foreach ($all as $h) { $st[$h['status']] = ($st[$h['status']] ?? 0) + 1; if ($this->group($h['status']) === 'open') $ar[$h['area']] = ($ar[$h['area']] ?? 0) + 1; }
        arsort($st); arsort($ar);
        $f = fn(array $x) => implode(' · ', array_map(fn($k, $v) => $k . ' ' . $v, array_keys($x), $x));
        return ($this->w['w.total'] ?? '') . ' ' . count($all) . ': ' . $f($st) . ' | ' . ($this->w['w.areas'] ?? '') . ' (' . ($this->first('open') ?? '') . '…): ' . $f($ar);
    }

    /** & H sort — очередь проверки: открытые; дешёвые и с мерилом раньше; повторы — отдельно. */
    private function queue(array $all, int $n): string
    {
        $open = array_values(array_filter($all, fn($h) => $this->group($h['status']) === 'open'));
        $th = (float)($this->w['dup'] ?? 0.5); $dups = []; $seen = [];
        foreach ($open as $i => $h) {
            foreach ($all as $g) {
                if ($g['id'] === $h['id'] || isset($seen[$g['id'] . $h['id']])) continue;
                $u = count(array_unique(array_merge($h['stems'], $g['stems'])));
                if ($u >= 6 && count(array_intersect($h['stems'], $g['stems'])) / $u >= $th) { $dups[] = $h['id'] . '≈' . $g['id']; $seen[$h['id'] . $g['id']] = true; }
            }
        }
        $has = fn(string $k, string $t) => array_filter(explode('|', (string)($this->w[$k] ?? '')), fn($v) => $v !== '' && mb_stripos($t, $v) !== false) !== [];
        foreach ($open as &$h) $h['score'] = ($has('cheap', $h['line']) ? 2 : 0) - ($has('costly', $h['line']) ? 2 : 0) + ($h['status'] === ($this->first('open') ?? '') ? 1 : 0);
        unset($h);
        usort($open, fn($a, $b) => [$b['score'], $a['area']] <=> [$a['score'], $b['area']]);
        $q = array_map(fn($h) => $h['id'] . ' ' . $h['area'] . ($h['score'] > 0 ? ' +' . $h['score'] : ($h['score'] < 0 ? ' ' . $h['score'] : '')), array_slice($open, 0, $n));
        return ($this->w['w.queue'] ?? '') . ' (' . count($open) . '): ' . implode('; ', $q) . ($dups ? ' | ' . ($this->w['w.dups'] ?? '') . ': ' . implode(', ', array_slice($dups, 0, 12)) : '');
    }

    /** Проверка гипотезы: свидетельства из журнала опытов, собственные тесты гипотезы, иначе мерило области; итог — в журнал. */
    private function test(array $h): string
    {
        $w = $this->w; $line = $h['line'];
        $jp = $this->root . '/' . ($w['journal'] ?? '');
        $journal = is_file($jp) ? (string)file_get_contents($jp) : '';
        // 1. Опыты, названные в гипотезе, — есть ли они в журнале.
        preg_match_all('/\bE-[\w\-]+/u', $line, $em);
        $ev = [];
        foreach (array_unique($em[0]) as $e) $ev[] = $e . (str_contains($journal, $e . ' ') || str_contains($journal, '| ' . $e . ' |') ? '✓' : '?');
        // 2. Мерило: тесты, названные в гипотезе, иначе мерило области.
        preg_match_all('#Rita/tests/[\w\-]+\.test\.mjs#u', $line, $tm);
        $runs = [];
        $own = array_values(array_filter(array_unique($tm[0]), fn($t) => is_file($this->root . '/' . $t)));
        if ($own !== []) $runs[] = ['cmd' => 'node --test ' . implode(' ', $own), 'ok_re' => 'ℹ pass (\d+)', 'all_re' => 'ℹ tests (\d+)'];
        else foreach ($this->mem->rows('SELECT cmd, ok_re, all_re FROM rita_hyp_measure WHERE area = ? ORDER BY n', [$h['area']]) as $r) $runs[] = $r;
        $res = [];
        foreach ($runs as $r) $res[] = $this->measure($r)['say'];
        $id = 'E-H-' . $h['id'];
        $entry = $id . ' · ' . date('Y-m-d') . ' · ' . ($w['w.exp'] ?? '') . ' ' . $h['id'] . ' (' . $h['area'] . ', ' . $h['status'] . '): '
            . ($w['w.evidence'] ?? '') . ' — ' . ($ev ? implode(', ', $ev) : ($w['w.none'] ?? '')) . '; ' . ($w['w.measure'] ?? '') . ' — ' . implode(', ', $res) . '. ' . ($w['w.note'] ?? '');
        $this->prepend($jp, $entry);
        return $h['id'] . ' ' . $h['area'] . ' | ' . ($w['w.evidence'] ?? '') . ': ' . ($ev ? implode(', ', $ev) : ($w['w.none'] ?? '')) . ' | '
            . ($w['w.measure'] ?? '') . ': ' . implode(', ', $res) . ' | ' . ($w['w.record'] ?? '') . ' ' . $id;
    }

    /** Смена статуса гипотезы в журнале: ячейка статуса таблицы (или «Статус:» абзаца) — с датой и итогом; строки не удаляются. */
    private function setStatus(array $h, string $status, string $note): string
    {
        $path = $this->root . '/' . ($this->w['file'] ?? '');
        $text = (string)file_get_contents($path);
        $tag = $status . ' (' . ($this->w['w.by'] ?? '') . ', ' . date('Y-m-d') . ($note !== '' ? ': ' . $note : '') . ')';
        $old = $h['line'];
        if (str_starts_with($old, '|')) {
            $cells = explode('|', $old);
            $cells[2] = ' ' . $tag . ' ';
            $new = implode('|', $cells);
        } else {
            $new = rtrim($old) . ' ' . ($this->w['status_mark'] ?? '') . ' ' . $tag . '.';
        }
        file_put_contents($path, str_replace($old, $new, $text));
        return $h['id'] . ' ' . ($this->w['w.set'] ?? '') . ': ' . $h['raw'] . ' → ' . $tag;
    }

    /** Дописать запись в начало журнала (после заголовка) — новые записи сверху, старые не трогаются. */
    private function prepend(string $path, string $entry): void
    {
        $lines = is_file($path) ? preg_split('/\R/u', (string)file_get_contents($path)) : [];
        $at = (isset($lines[0]) && str_starts_with((string)$lines[0], '#')) ? 1 : 0;
        if (isset($lines[$at]) && $lines[$at] === '') $at++;
        array_splice($lines, $at, 0, [$entry, '']);
        file_put_contents($path, implode("\n", $lines));
    }

    /** Прогон одного мерила → {ok, total, pass, say}; результат одной команды за проход запоминается. */
    private array $measured = [];
    private function measure(array $r): array
    {
        if (isset($this->measured[$r['cmd']])) return $this->measured[$r['cmd']];
        $out = (string)shell_exec('cd ' . escapeshellarg($this->root) . ' && unset NODE_TEST_CONTEXT; ' . $r['cmd'] . ' 2>&1');
        $ok = preg_match('/' . $r['ok_re'] . '/u', $out, $a) ? (int)$a[1] : 0;
        $tot = preg_match('/' . $r['all_re'] . '/u', $out, $b) ? (int)$b[1] : 0;
        $name = preg_match_all('#([\w\-]+)\.(?:test\.mjs|php|mjs)#u', $r['cmd'], $nm) ? implode('+', $nm[1]) : $r['cmd'];
        $pass = $tot > 0 && $ok === $tot;
        return $this->measured[$r['cmd']] = ['ok' => $ok, 'total' => $tot, 'pass' => $pass, 'say' => $name . ' ' . $ok . '/' . $tot . ($pass ? ' ✓' : ' ✗')];
    }

    /** & H pass — проход открытых гипотез: свидетельства, мерило (одно на область), предложение; отчёт и сводная запись. */
    private function pass(array $all): string
    {
        $w = $this->w; $jp = $this->root . '/' . ($w['journal'] ?? '');
        $journal = is_file($jp) ? (string)file_get_contents($jp) : '';
        $open = array_values(array_filter($all, fn($h) => $this->group($h['status']) === 'open'));
        $rows = []; $count = ['confirm' => 0, 'evidence' => 0, 'need' => 0, 'fail' => 0];
        foreach ($open as $h) {
            // Свидетельство — опыт из столбца итога (не источник гипотезы, не довод в оценке).
            preg_match_all('/\bE-[\w\-]+/u', (string)($h['result'] ?? ''), $em);
            $ev = array_values(array_filter(array_unique($em[0]), fn($e) => str_contains($journal, $e . ' ') || str_contains($journal, '| ' . $e . ' |')));
            preg_match_all('#Rita/tests/[\w\-]+\.test\.mjs#u', $h['line'], $tm);
            $own = array_values(array_filter(array_unique($tm[0]), fn($t) => is_file($this->root . '/' . $t)));
            if ($own !== []) { $m = $this->measure(['cmd' => 'node --test ' . implode(' ', $own), 'ok_re' => 'ℹ pass (\d+)', 'all_re' => 'ℹ tests (\d+)']); $kind = $m['pass'] ? 'confirm' : 'fail'; }
            else {
                $r = $this->mem->row('SELECT cmd, ok_re, all_re FROM rita_hyp_measure WHERE area = ? ORDER BY n LIMIT 1', [$h['area']]);
                $m = $r ? $this->measure($r) : ['say' => '-', 'pass' => false];
                $kind = $ev !== [] ? 'evidence' : 'need';
            }
            $count[$kind]++;
            $rows[] = '| ' . $h['id'] . ' | ' . $h['status'] . ' | ' . $h['area'] . ' | ' . ($ev ? implode(', ', $ev) : '—') . ' | ' . $m['say'] . ' | ' . ($w['pass.' . $kind] ?? $kind) . ' | ' . str_replace('|', '/', mb_substr($h['gist'], 0, 90)) . ' |';
        }
        $dir = dirname(__DIR__, 3) . '/var/lab/hyp'; @mkdir($dir, 0777, true);
        $file = $dir . '/pass-' . date('Y-m-d-His') . '.md';
        file_put_contents($file, '# ' . ($w['pass.title'] ?? '') . ' ' . date('Y-m-d H:i') . "\n\n" . ($w['pass.head'] ?? '') . "\n| --- | --- | --- | --- | --- | --- | --- |\n" . implode("\n", $rows) . "\n");
        $areas = implode(', ', array_map(fn($x) => $x['say'], $this->measured));
        $sum = ($w['pass.' . 'confirm'] ?? '') . ' ' . $count['confirm'] . ' · ' . ($w['pass.evidence'] ?? '') . ' ' . $count['evidence'] . ' · ' . ($w['pass.need'] ?? '') . ' ' . $count['need'] . ' · ' . ($w['pass.fail'] ?? '') . ' ' . $count['fail'];
        $this->prepend($jp, 'E-H-PASS-' . date('Ymd-His') . ' · ' . date('Y-m-d') . ' · ' . ($w['pass.title'] ?? '') . ': ' . count($open) . ' — ' . $sum . '; ' . ($w['w.measure'] ?? '') . ' — ' . $areas . '. ' . ($w['pass.report'] ?? '') . ': ' . str_replace(dirname(__DIR__, 4) . '/', '', $file));
        return ($w['pass.title'] ?? '') . ' ' . count($open) . ': ' . $sum . ' | ' . ($w['w.measure'] ?? '') . ': ' . $areas . ' | ' . str_replace(dirname(__DIR__, 4) . '/', '', $file);
    }

    /** Раздел опыта в журнале: от заголовка «## E-… ·» до следующего заголовка; иначе строка записи «E-… · …». */
    private function experiment(string $journal, string $id): string
    {
        $h = preg_quote((string)($this->w['v.head'] ?? '##'), '/');
        if (preg_match('/^' . $h . '\s*' . preg_quote($id, '/') . '\b.*?(?=^' . $h . '\s|\z)/msu', $journal, $m)) return $m[0];
        if (preg_match('/^(?:\|\s*)?' . preg_quote($id, '/') . '\s*[·|].*$/mu', $journal, $m)) return $m[0];
        return '';
    }

    /** Итог опыта по признакам данных: neg / part / pos / none (сначала абзацы итога, затем весь раздел). */
    private function outcome(string $text): string
    {
        $low = mb_strtolower($text);
        $parts = [];
        foreach (explode('|', (string)($this->w['v.outcome'] ?? '')) as $k) if ($k !== '' && preg_match_all('/' . preg_quote(mb_strtolower($k), '/') . '[^\n]*(?:\n(?!\s*\n)[^\n]*)*/u', $low, $mm)) $parts = array_merge($parts, $mm[0]);
        $zone = $parts !== [] ? implode("\n", $parts) : $low;
        $hits = function (string $key, string $z): int { $n = 0; foreach (explode('|', (string)($this->w[$key] ?? '')) as $v) if ($v !== '') $n += mb_substr_count($z, mb_strtolower($v)); return $n; };
        $neg = $hits('v.neg', $zone);
        $zonePos = $zone;
        foreach (explode('|', (string)($this->w['v.neg'] ?? '')) as $v) if ($v !== '') $zonePos = str_replace(mb_strtolower($v), ' ', $zonePos);
        $pos = $hits('v.pos', $zonePos); $part = $hits('v.part', $zone);
        if ($neg > 0 && $pos > 0) return 'part';
        if ($neg > 0) return 'neg';
        if ($pos > 0) return $part > 0 ? 'part' : 'pos';
        return 'none';
    }

    /** & H verify — сверка открытых гипотез с итогами названных опытов; apply — статусы по итогу. */
    private function verify(array $all, bool $apply): string
    {
        $w = $this->w; $jp = $this->root . '/' . ($w['journal'] ?? '');
        $journal = is_file($jp) ? (string)file_get_contents($jp) : '';
        $count = ['pos' => [], 'neg' => [], 'part' => [], 'none' => []]; $set = 0;
        foreach ($all as $h) {
            if ($this->group($h['status']) !== 'open') continue;
            // Свидетельство — только опыт-итог (столбец «Где результат»); источник гипотезы и план проверки — не итог.
            preg_match_all('/\bE-[\w\-]+/u', (string)($h['result'] ?? ''), $em);
            $ids = array_values(array_filter(array_unique($em[0]), fn($e) => !str_starts_with($e, 'E-H-')));
            $text = '';
            foreach ($ids as $e) $text .= "\n" . $this->experiment($journal, $e);
            if (trim($text) === '') continue;
            $o = $this->outcome($text);
            $count[$o][] = $h['id'];
            if ($apply && $o !== 'none') { $this->setStatus($h, (string)($w['v.status.' . $o] ?? ''), ($w['v.note'] ?? '') . ' ' . implode(', ', $ids)); $set++; $all = $this->read(); }
        }
        $say = fn(string $k) => ($w['v.' . $k . '.say'] ?? $k) . ' ' . count($count[$k]) . ($count[$k] && $k !== 'pos' ? ' (' . implode(', ', array_slice($count[$k], 0, 12)) . ')' : '');
        return ($w['v.title'] ?? '') . ': ' . implode(' · ', array_map($say, ['pos', 'part', 'neg', 'none'])) . ($apply ? ' | ' . ($w['w.set'] ?? '') . ' ' . $set : '');
    }
}
