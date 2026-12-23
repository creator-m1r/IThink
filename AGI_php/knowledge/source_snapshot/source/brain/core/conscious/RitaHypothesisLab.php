<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaHypothesisDesk.php';

/**
 * Лаборатория опытов (D-495m): гипотеза проверяется только сравнением «до» и «после». Рита задаёт себе пробные вопросы
 * (с ожидаемой основой в ответе) и гоняет мерило области; изменение данных вносится помеченным блоком в файл Rita/kb,
 * после — те же пробы и мерило; хуже — блок убирается сам (не учиться ошибке), итог — запись в журнал опытов.
 * Управление — шифр «& E»:
 *   & E <номер> ? "вопрос" ~ основа ; "вопрос2" ~ основа2   открыть опыт: пробы и мерило «до»
 *   & E <номер> + <файл Rita/kb/…>: <SQL>                  изменение данных (блок «-- опыт <номер> {…}»)
 *   & E <номер> run                                        «после», сравнение, запись, хуже — откат
 *   & E <номер> keep | undo                                оставить (статус гипотезы) или убрать изменение
 * Состояние опыта — Rita/var/lab/hyp/exp-<номер>.json. Слова — данные plan.hyp (x.*).
 */
final class RitaHypothesisLab
{
    private array $w = [];

    public function __construct(private RitaMemory $mem, private string $root)
    {
        foreach ($mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'plan.hyp' AND version = 1") as $r) $this->w[(string)$r['key_name']] = (string)$r['dir'];
    }

    public function run(string $cmd): string
    {
        if (!preg_match('/^\s*&\s*E\s+(\S+)\s*(.*)$/su', $cmd, $m)) return '?';
        [$id, $rest] = [$m[1], trim($m[2])];
        $st = $this->load($id);
        if (str_starts_with($rest, '?')) return $this->open($id, trim(substr($rest, 1)));
        if ($st === null) return $id . ' ' . ($this->w['x.none'] ?? '');
        if (str_starts_with($rest, '+')) return $this->change($id, $st, trim(substr($rest, 1)));
        if ($rest === 'run') return $this->after($id, $st);
        if ($rest === 'keep') return $this->keep($id, $st);
        if ($rest === 'undo') return $this->undo($id, $st, true);
        return $id . ' ?';
    }

    /** Открыть опыт: пробы из команды, мерило области гипотезы; замер «до». */
    private function open(string $id, string $spec): string
    {
        $h = $this->hyp($id);
        if ($h === null) return $id . ' ?';
        $probes = [];
        foreach (preg_split('/\s*;\s*/u', $spec) ?: [] as $p) if (preg_match('/"([^"]+)"\s*~\s*(\S+)/u', $p, $mm)) $probes[] = ['q' => $mm[1], 'want' => mb_strtolower($mm[2])];
        $measure = $this->mem->row('SELECT cmd, ok_re, all_re FROM rita_hyp_measure WHERE area = ? ORDER BY n LIMIT 1', [$h['area']]);
        $st = ['id' => $id, 'area' => $h['area'], 'probes' => $probes, 'measure' => $measure, 'changes' => [], 'before' => $this->snapshot($probes, $measure), 'at' => date('c')];
        $this->save($id, $st);
        return $id . ' ' . ($this->w['x.open'] ?? '') . ' | ' . ($this->w['x.before'] ?? '') . ': ' . $this->say($st['before']);
    }

    /** Изменение данных: только файлы Rita/kb (x.allow), блоком с меткой опыта — чтобы убрать дословно. */
    private function change(string $id, array $st, string $spec): string
    {
        if (!preg_match('/^(\S+)\s*:\s*(.+)$/su', $spec, $m)) return $id . ' ?';
        $file = $m[1]; $sql = rtrim(trim($m[2]), ';') . ';';
        $allow = (string)($this->w['x.allow'] ?? 'Rita/kb/');
        if (!str_starts_with($file, $allow) || !str_ends_with($file, '.sql') || str_contains($file, '..')) return $id . ' ' . ($this->w['x.denied'] ?? '');
        $mark = (string)($this->w['x.mark'] ?? 'exp');
        $block = "\n-- " . $mark . ' ' . $id . " {\n" . $sql . "\n-- } " . $mark . ' ' . $id . "\n";
        @mkdir(dirname($this->root . '/' . $file), 0777, true);
        @mkdir(dirname($this->root . '/' . $file), 0777, true);
        file_put_contents($this->root . '/' . $file, $block, FILE_APPEND);
        $st['changes'][] = ['file' => $file, 'block' => $block];
        $this->save($id, $st);
        return $id . ' ' . ($this->w['x.added'] ?? '') . ': ' . $file;
    }

    /** «После»: те же пробы и мерило на знаниях с изменением; сравнение; запись; хуже — откат. */
    private function after(string $id, array $st): string
    {
        $this->mem->deploy();
        $after = $this->snapshot($st['probes'], $st['measure']);
        $b = $st['before']; $verdict = 'same';
        $score = fn(array $s) => ($s['probe_ok'] ?? 0) * 1000 + ($s['ok'] ?? 0) - ($s['total'] ?? 0) * 0;
        if ($score($after) > $score($b) || (($after['ok'] ?? 0) > ($b['ok'] ?? 0))) $verdict = 'better';
        if (($after['probe_ok'] ?? 0) < ($b['probe_ok'] ?? 0) || (($after['total'] ?? 0) > 0 && ($after['ok'] ?? 0) < ($b['ok'] ?? 0) && ($after['total'] ?? 0) === ($b['total'] ?? 0))) $verdict = 'worse';
        $st['after'] = $after; $st['verdict'] = $verdict;
        $this->save($id, $st);
        $text = ($this->w['x.' . $verdict] ?? $verdict);
        $files = implode(', ', array_unique(array_column($st['changes'], 'file')));
        $this->prepend('E-X-' . $id . ' · ' . date('Y-m-d') . ' · ' . ($this->w['x.exp'] ?? '') . ' ' . $id . ' (' . $st['area'] . '): ' . ($this->w['x.before'] ?? '') . ' — ' . $this->say($b)
            . '; ' . ($this->w['x.after'] ?? '') . ' — ' . $this->say($after) . '; ' . $files . ' → ' . $text . '.');
        if ($verdict === 'worse') $this->undo($id, $st, false);
        return $id . ' | ' . ($this->w['x.before'] ?? '') . ': ' . $this->say($b) . ' | ' . ($this->w['x.after'] ?? '') . ': ' . $this->say($after) . ' | ' . $text;
    }

    /** Оставить изменение; удачный опыт (лучше) — статус гипотезы. */
    private function keep(string $id, array $st): string
    {
        $out = $id . ' ' . ($this->w['x.kept'] ?? '');
        if (($st['verdict'] ?? '') === 'better') $out .= ' | ' . (new RitaHypothesisDesk($this->mem, $this->root))->run('& H ' . $id . ' = ' . ($this->w['x.status'] ?? '') . ' ; ' . ($this->w['x.status_note'] ?? '') . ' E-X-' . $id);
        @unlink($this->path($id));
        return $out;
    }

    /** Убрать изменения опыта дословно (блоки с меткой). */
    private function undo(string $id, array $st, bool $forget): string
    {
        foreach ($st['changes'] as $c) {
            $p = $this->root . '/' . $c['file'];
            if (is_file($p)) file_put_contents($p, str_replace($c['block'], '', (string)file_get_contents($p)));
        }
        if ($forget) @unlink($this->path($id)); else { $st['changes'] = []; $this->save($id, $st); }
        $this->mem->deploy();
        return $id . ' ' . ($this->w['x.undone'] ?? '');
    }

    /** Замер: пробы (ответ Риты содержит ожидаемую основу) и мерило области. */
    private function snapshot(array $probes, ?array $measure): array
    {
        $ok = 0; $answers = [];
        if ($probes !== []) {
            require_once dirname(__DIR__) . '/think/RitaThink.php';
            $t = new RitaThink($this->mem);
            foreach ($probes as $i => $p) {
                try { $r = (string)($t->think('exp-probe-' . $i . '-' . bin2hex(random_bytes(3)), $p['q'])['reply'] ?? ''); } catch (Throwable) { $r = ''; }
                $hit = mb_strpos(mb_strtolower($r), $p['want']) !== false;
                $ok += $hit ? 1 : 0; $answers[] = ['q' => $p['q'], 'hit' => $hit, 'reply' => mb_substr($r, 0, 200)];
            }
        }
        $m = ['ok' => 0, 'total' => 0];
        if ($measure !== null) {
            $out = (string)shell_exec('cd ' . escapeshellarg($this->root) . ' && unset NODE_TEST_CONTEXT; ' . $measure['cmd'] . ' 2>&1');
            $m['ok'] = preg_match('/' . $measure['ok_re'] . '/u', $out, $a) ? (int)$a[1] : 0;
            $m['total'] = preg_match('/' . $measure['all_re'] . '/u', $out, $b2) ? (int)$b2[1] : 0;
        }
        return ['probe_ok' => $ok, 'probes' => count($probes), 'answers' => $answers] + $m;
    }

    private function say(array $s): string
    {
        return ($this->w['x.probes'] ?? '') . ' ' . $s['probe_ok'] . '/' . $s['probes'] . ', ' . ($this->w['w.measure'] ?? '') . ' ' . $s['ok'] . '/' . $s['total'];
    }

    private function hyp(string $id): ?array
    {
        foreach ((new RitaHypothesisDesk($this->mem, $this->root))->read() as $h) if ($h['id'] === $id) return $h;
        return null;
    }

    private function path(string $id): string { return dirname(__DIR__, 3) . '/var/lab/hyp/exp-' . preg_replace('/[^\w\-]/u', '_', $id) . '.json'; }
    private function load(string $id): ?array { $p = $this->path($id); return is_file($p) ? json_decode((string)file_get_contents($p), true) : null; }
    private function save(string $id, array $st): void { @mkdir(dirname($this->path($id)), 0777, true); file_put_contents($this->path($id), json_encode($st, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)); }

    /** Запись в журнал опытов сверху (после заголовка), прежние записи не трогаются. */
    private function prepend(string $entry): void
    {
        $path = $this->root . '/' . ($this->w['journal'] ?? '');
        $lines = is_file($path) ? preg_split('/\R/u', (string)file_get_contents($path)) : [];
        $at = (isset($lines[0]) && str_starts_with((string)$lines[0], '#')) ? 1 : 0;
        if (isset($lines[$at]) && $lines[$at] === '') $at++;
        array_splice($lines, $at, 0, [$entry, '']);
        file_put_contents($path, implode("\n", $lines));
    }
}
