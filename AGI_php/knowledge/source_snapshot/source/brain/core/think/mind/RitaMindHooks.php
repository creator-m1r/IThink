<?php
declare(strict_types=1);

/**
 * Точки подключения мышления (D-518m): модули, которые Рита пишет сама по шифрам (код в Rita/var/code/cipher),
 * вызываются на стадиях think: input — до разбора (может исправить текст), reply — ответ готов. Модуль получает контекст {stage, session, text, reply, query, act, turn, db} и возвращает
 * контекст (может заменить reply) или null. Ошибка модуля не ломает ответ: учёт wn, три ошибки подряд — модуль
 * выключен. Модуль не вызывает мышление повторно (защита от вложенности). Данные — rita_mind_hook.
 *
 * Стадия input: сначала встроенная общая логика (RitaLogic / RitaNormalize) — опечатки, раскладка, сленг;
 * затем выученные модули. Так нормализация всегда на месте, даже без шифров.
 */
final class RitaMindHooks
{
    private static bool $inside = false;

    public static function run(RitaMemory $mem, string $stage, array $ctx): array
    {
        if (self::$inside || strtolower((string)getenv('RITA_MIND_HOOKS')) === 'off') return $ctx;
        self::migrate($mem);

        // Встроенная нормализация входа (общая логика) — до выученных модулей.
        if ($stage === 'input') {
            $ctx = self::builtinInput($mem, $ctx);
        }

        try { $rows = $mem->rows("SELECT h.id, h.file, h.fn, COALESCE(g.gate, '') AS gate, h.good, h.bad FROM rita_mind_hook h LEFT JOIN rita_mind_gate g ON g.id = h.id WHERE h.stage = ? AND h.status = 'on' ORDER BY h.id", [$stage]); }
        catch (Throwable) { return $ctx; }
        if ($rows === []) return $ctx;
        $text = (string)($ctx['text'] ?? '');
        $log = $stage === 'reply' ? [['module' => 'ядро', 'note' => 'вопрос: ' . (string)($ctx['query'] ?? '') . ', действие: ' . (string)($ctx['act'] ?? ''), 'reply' => mb_substr((string)($ctx['reply'] ?? ''), 0, 200)]] : [];
        if ($stage === 'input') $log[] = ['module' => 'реплика', 'text' => mb_substr($text, 0, 200)];
        if ($stage === 'input' && !empty($ctx['logic_note'])) {
            $log[] = ['module' => 'rita-logic', 'note' => (string)$ctx['logic_note'], 'text' => mb_substr((string)($ctx['text'] ?? ''), 0, 200), 'changed' => !empty($ctx['logic_changed']) ? 1 : 0];
        }
        $cd = self::core($ctx);
        if ($cd !== null) { try { $ctx['zp'] = crZpLoad($cd, (string)($ctx['session'] ?? '')); } catch (Throwable) { $cd = null; } }
        $routed = [];
        foreach ($rows as $h) {
            $why = '';
            if ((int)$h['bad'] > (int)$h['good'] + 3) $why = 'отвергается собеседниками';
            elseif ((string)$h['gate'] !== '' && @preg_match('~' . str_replace('~', '\~', (string)$h['gate']) . '~iu', $text) !== 1) $why = 'ворота не открыты';
            if ($why === '') $routed[] = $h; else $log[] = ['module' => (string)$h['id'], 'routed' => $why];
        }
        $direct = []; $rest = [];
        foreach ($routed as $h) {
            $g = (string)$h['gate'];
            if (preg_match('~^(\(\?i\))?\^~', $g) && preg_match('~(\\s\*)?:\)?$~', $g)) $direct[] = $h; else $rest[] = $h;
        }
        $rows = array_merge($direct, $rest);
        $st = (array)($ctx['core_status'] ?? []);
        $solid = $stage === 'reply' && $st !== [] && trim((string)($ctx['reply'] ?? '')) !== ''
            && array_diff($st, ['computed', 'known', 'proved']) === [];
        if ($solid && $cd !== null) { try { if (crFail($cd, (string)($ctx['reply'] ?? ''))) $solid = false; } catch (Throwable) { } }
        if ($solid) {
            $keep = [];
            foreach ($rows as $h) { if (str_starts_with((string)$h['id'], 'zz') || preg_match('~^(\(\?i\))?\^~', (string)$h['gate'])) $keep[] = $h; else $log[] = ['module' => (string)$h['id'], 'routed' => 'ответ ядра твёрдый']; }
            $rows = $keep;
        }
        $cands = []; $by = '';
        $dir = dirname(__DIR__, 4) . '/var/code/cipher/';
        self::$inside = true;
        try {
            $final = false;
            foreach ($rows as $h) {
                if ($final && !str_starts_with((string)$h['id'], 'zz')) { $log[] = ['module' => (string)$h['id'], 'routed' => 'ранний выход: ответ уже окончательный']; continue; }
                $file = $dir . basename((string)$h['file']);
                $fn = (string)$h['fn'];
                $changed = 0; $err = 0; $t0 = microtime(true); $entry = ['module' => (string)$h['id']];
                try {
                    if (!is_file($file)) throw new RuntimeException('no file');
                    require_once $file;
                    if (!function_exists($fn)) throw new RuntimeException('no fn');
                    $out = $fn($ctx + ['stage' => $stage]);
                    if (is_array($out) && $solid && !str_starts_with((string)$h['id'], 'zz') && empty($out['final'])) { $entry['routed'] = 'ответ ядра твёрдый, модуль не окончательный'; $out = null; }
                    if (is_array($out)) {
                        if (isset($out['reply']) && (string)$out['reply'] !== (string)($ctx['reply'] ?? '')) { $changed = 1; $by = (string)$h['id']; $ctx['by'] = $by; }
                        if (isset($out['cand']) && trim((string)$out['cand']) !== '') $cands[] = ['id' => (string)$h['id'], 'text' => (string)$out['cand'], 'conf' => (float)($out['conf'] ?? 0.5)];
                        if ($stage === 'input' && isset($out['text']) && (string)$out['text'] !== (string)($ctx['text'] ?? '')) $changed = 1;
                        $ctx = array_merge($ctx, array_intersect_key($out, $stage === 'input' ? ['text' => 1, 'note' => 1] : ['reply' => 1, 'note' => 1]));
                        if (isset($out['note'])) $entry['note'] = (string)$out['note'];
                        if (!empty($out['final']) && $stage === 'reply') $final = true;
                        if (isset($out['cand'])) $entry['cand'] = mb_substr((string)$out['cand'], 0, 200) . ' @' . (float)($out['conf'] ?? 0.5);
                    }
                } catch (Throwable $e) {
                    $err = 1; $ctx['hook_errors'][] = (string)$h['id'] . ': ' . $e->getMessage();
                    try { $mem->exec('INSERT INTO rita_mind_hook_err (id, at, err) VALUES (?, ?, ?)', [(string)$h['id'], gmdate('Y-m-d H:i:s'), mb_substr($e->getMessage() . ' @' . basename($e->getFile()) . ':' . $e->getLine(), 0, 500)]); } catch (Throwable) { }
                }
                $entry['changed'] = $changed; $entry['ms'] = (int)round((microtime(true) - $t0) * 1000);
                if ($err) $entry['err'] = mb_substr((string)end($ctx['hook_errors']), 0, 200);
                if ($changed && $stage === 'reply') $entry['reply'] = mb_substr((string)($ctx['reply'] ?? ''), 0, 200);
                if ($changed && $stage === 'input') $entry['text'] = mb_substr((string)($ctx['text'] ?? ''), 0, 200);
                $log[] = $entry;
                try {
                    $mem->exec('UPDATE rita_mind_hook SET n = n + 1, wp = wp + ?, wn = wn + ?, errs = CASE WHEN ? = 1 THEN errs + 1 ELSE 0 END WHERE id = ?', [$changed, $err, $err, (string)$h['id']]);
                    $mem->exec("UPDATE rita_mind_hook SET status = 'off' WHERE id = ? AND errs >= 3", [(string)$h['id']]);
                } catch (Throwable) { }
            }
            if ($stage === 'reply' && $cands !== []) {
                foreach ($cands as &$c) {
                    $w = preg_split('/\s+/u', mb_strtolower($c['text'])) ?: [];
                    $long = count(array_filter($w, fn($x) => mb_strlen(preg_replace('/[^\p{L}0-9]/u', '', $x)) >= 7));
                    $c['score'] = $c['conf'] + 0.2 * min(1.0, $long / max(1, count($w)) * 3);
                }
                unset($c);
                usort($cands, fn($a, $b) => $b['score'] <=> $a['score']);
                $ctx['cands'] = $cands;
            }
            if ($stage === 'reply' && $cd !== null) {
                try {
                    $flags = crFlags($cd, (string)($ctx['reply'] ?? ''), $solid, $final, count($cands), (float)($cands[0]['conf'] ?? 0.0));
                    $arb = crArbiter($cd, $flags);
                    if ($cands !== [] && !empty($arb['take'])) { $ctx['reply'] = $cands[0]['text']; $by = $cands[0]['id']; }
                    if ($cands !== []) $log[] = ['module' => 'выбор кандидата', 'note' => (!empty($arb['take']) ? 'победил ' . $by : 'ответ ядра остался') . ' из ' . count($cands) . ' (' . (string)($arb['via'] ?? '') . ')'];
                    $zp = crZpNext((array)($ctx['zp'] ?? []), (string)($ctx['query'] ?? ''), (string)($ctx['act'] ?? ''), $by, $flags, (int)($ctx['turn'] ?? 0));
                    crZpSave($cd, (string)($ctx['session'] ?? ''), $zp);
                    $ctx['zp'] = $zp; $ctx['flags'] = $flags;
                    $log[] = ['module' => 'монитор', 'note' => crMonitor($flags, $arb, $zp)];
                } catch (Throwable $e) { $log[] = ['module' => 'монитор', 'err' => mb_substr($e->getMessage(), 0, 200)]; }
            } elseif ($stage === 'reply' && $cands !== [] && trim((string)($ctx['reply'] ?? '')) === '') { $ctx['reply'] = $cands[0]['text']; $by = $cands[0]['id']; }
            try {
                $mem->exec('INSERT INTO rita_think_log (session, turn, stage, at, log) VALUES (?, ?, ?, ?, ?)',
                    [(string)($ctx['session'] ?? ''), (int)($ctx['turn'] ?? 0), $stage, gmdate('Y-m-d H:i:s'), json_encode($log, JSON_UNESCAPED_UNICODE)]);
            } catch (Throwable) { }
            if ($stage === 'reply' && $by !== '') {
                try { $mem->exec('REPLACE INTO rita_mind_trace (session, turn, module, at) VALUES (?, ?, ?, ?)', [(string)($ctx['session'] ?? ''), (int)($ctx['turn'] ?? 0), $by, gmdate('Y-m-d H:i:s')]); } catch (Throwable) { }
                $ctx['by'] = $by;
            }
        } finally { self::$inside = false; }
        return $ctx;
    }

    /**
     * Встроенная общая логика стадии input: RitaNormalize через RitaLogic.
     * Сбой или отсутствие словаря — текст без изменений (честно).
     */
    private static function builtinInput(RitaMemory $mem, array $ctx): array
    {
        $text = (string)($ctx['text'] ?? '');
        if (trim($text) === '') return $ctx;
        try {
            require_once dirname(__DIR__, 3) . '/knowledge/lexicon/RitaWord.php';
            require_once dirname(__DIR__, 3) . '/reasoning/RitaLogic.php';
            $lex = new RitaWord($mem);
            $logic = new RitaLogic($mem, $lex);
            $n = $logic->normalize($text);
            if (!empty($n['changed']) && (string)$n['text'] !== $text) {
                $ctx['text'] = (string)$n['text'];
                $ctx['logic_changed'] = true;
                $ctx['logic_fixed_from'] = $n['fixed_from'];
                $kinds = [];
                foreach ((array)$n['fixed_from'] as $f) {
                    $k = (string)($f['kind'] ?? '');
                    if ($k !== '') $kinds[$k] = true;
                }
                $ctx['logic_note'] = 'normalize: ' . implode(',', array_keys($kinds));
                $ctx['logic_domains'] = $logic->domainCues((string)$ctx['text']);
            } else {
                $ctx['logic_domains'] = $logic->domainCues($text);
            }
        } catch (Throwable) {
        }
        return $ctx;
    }

    private static function core(array $ctx): ?PDO
    {
        $f = dirname(__DIR__, 4) . '/var/code/cipher/mind_a2core.php';
        $db = (string)($ctx['db'] ?? '');
        if ($db === '' || !is_file($f)) return null;
        try { require_once $f; return dbOpen($db); } catch (Throwable) { return null; }
    }

    private static function migrate(RitaMemory $mem): void
    {
        static $done = false;
        if ($done) return;
        $done = true;
        foreach (['ALTER TABLE rita_mind_hook ADD COLUMN good INTEGER NOT NULL DEFAULT 0',
            'ALTER TABLE rita_mind_hook ADD COLUMN bad INTEGER NOT NULL DEFAULT 0'] as $q) { try { $mem->exec($q); } catch (Throwable) { } }
        try { $mem->exec('CREATE TABLE IF NOT EXISTS rita_mind_trace (session TEXT, turn INTEGER, module TEXT, at TEXT, PRIMARY KEY (session, turn))'); } catch (Throwable) { }
        try { $mem->exec('CREATE TABLE IF NOT EXISTS rita_think_log (session TEXT, turn INTEGER, stage TEXT, at TEXT, log TEXT)'); } catch (Throwable) { }
        try { $mem->exec('CREATE TABLE IF NOT EXISTS rita_mind_gate (id TEXT PRIMARY KEY, gate TEXT NOT NULL)'); } catch (Throwable) { }
    }
}
