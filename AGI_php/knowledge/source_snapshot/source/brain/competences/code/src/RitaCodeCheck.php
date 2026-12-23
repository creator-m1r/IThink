<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaCodeProject.php';

/**
 * Самопроверка написанного (Rita/docs/48-COMPETENCES.md, раздел 7): синтаксис каждого файла проверяет сам язык
 * (rc_code_lang.check_cmd), поведение — тесты проекта (test_cmd). Итог — опыт: по каждой сущности (алгоритм,
 * структура, архитектура) и языку — сколько раз верно и с какой ошибкой; три верных проверки подряд без сбоя —
 * навык «подтверждён», сбой — «сломан», пока не исправлен.
 */
final class RitaCodeCheck
{
    /** Проверить собранный проект. → { syntax_ok, syntax: [{file, ok, out}], tests_ok, passed, failed: [названия], out, ms } */
    public static function run(RitaMemory $mem, string $lang, string $dir, array $files): array
    {
        $L = $mem->row('SELECT * FROM rc_code_lang WHERE id = ?', [$lang]);
        $t0 = microtime(true);
        $syntax = [];
        $ok = true;
        foreach ($files as $f) {
            if ($f['role'] === 'readme' || $f['role'] === 'static') continue;
            [$code, $out] = self::exec(strtr($L['check_cmd'], ['{file}' => escapeshellarg($f['path'])]), $dir, 30);
            $syntax[] = ['file' => $f['path'], 'ok' => $code === 0, 'out' => $code === 0 ? '' : self::short($out)];
            if ($code !== 0) $ok = false;
        }
        $tests = ['tests_ok' => false, 'passed' => 0, 'failed' => [], 'out' => ''];
        // Тестов в проекте нет (процедура шифра без строк T) — проверка синтаксиса и есть проверка: команда тестов
        // по пустому образцу файлов падала и откатывала верный код (E-212m).
        $hasTests = false;
        foreach ($files as $f) if (str_starts_with((string)$f['path'], 'tests/')) { $hasTests = true; break; }
        if ($ok && $L['test_cmd'] !== '' && $hasTests) {
            [$code, $out] = self::exec($L['test_cmd'], $dir, 300);
            $tests = ['tests_ok' => $code === 0] + self::parse($out) + ['out' => self::short($out, 4000)];
        } elseif ($ok) {
            $tests = ['tests_ok' => true, 'passed' => 0, 'failed' => [], 'out' => ''];
        }
        // Тест SQL проекта — на SQLite в той же защищённой среде.
        if ($ok && is_file("{$dir}/tests/test.sql") && is_executable('/usr/bin/sqlite3')) {
            [$code, $out] = self::exec('/usr/bin/sqlite3 :memory: < tests/test.sql', $dir, 60);
            $p = self::parse($out);
            $tests['passed'] += $p['passed'];
            $tests['failed'] = array_merge($tests['failed'], $p['failed']);
            if ($code !== 0 || $p['failed'] !== []) { $tests['tests_ok'] = false; $tests['out'] .= "\nSQL:\n" . self::short($out, 1500); }
        }
        return ['syntax_ok' => $ok, 'syntax' => $syntax] + $tests + ['ms' => (int)round((microtime(true) - $t0) * 1000)];
    }

    /** Названия прошедших и упавших тестов из вывода: «ok — …» / «СБОЙ — …» (Python, PHP), «✔ …» / «✖ …» (node:test). */
    public static function parse(string $out): array
    {
        $passed = 0; $failed = [];
        foreach (explode("\n", $out) as $l) {
            $l = trim($l);
            if (preg_match('/^ok — (.+)$/u', $l)) $passed++;
            elseif (preg_match('/^СБОЙ — (.+?)(?:: | AssertionError| ValueError| Error|$)/u', $l, $m)) $failed[] = trim($m[1]);
            elseif (preg_match('/^✔ (.+?) \(/u', $l)) $passed++;
            elseif (preg_match('/^✖ (.+?) \(/u', $l, $m) && !str_starts_with($m[1], 'failing tests')) $failed[] = trim($m[1]);
        }
        return ['passed' => $passed, 'failed' => array_values(array_unique($failed))];
    }

    /** Записать опыт по сущностям: items — { id → названия его тестов }. */
    public static function learn(RitaMemory $mem, string $lang, array $items, array $result): void
    {
        $at = date('Y-m-d H:i:s');
        foreach ($items as $id => $titles) {
            $bad = !$result['syntax_ok'] ? 'синтаксис: ' . implode('; ', array_filter(array_column($result['syntax'], 'out')))
                : (array_intersect($titles, $result['failed']) !== [] ? 'тест: ' . implode('; ', array_intersect($titles, $result['failed'])) : null);
            if ($result['syntax_ok'] && !$result['tests_ok'] && $result['failed'] === [] && $bad === null) $bad = 'тесты не прошли: ' . mb_substr($result['out'], 0, 300);
            $row = $mem->row('SELECT * FROM rc_code_skill WHERE item = ? AND lang = ?', [$id, $lang]) ?? ['ok' => 0, 'fail' => 0];
            $okN = (int)$row['ok'] + ($bad === null ? 1 : 0);
            $failN = (int)$row['fail'] + ($bad === null ? 0 : 1);
            $status = $bad !== null ? 'broken' : ($okN >= 3 || ($row['status'] ?? '') === 'confirmed' ? 'confirmed' : 'given');
            $mem->exec('REPLACE INTO rc_code_skill (item, lang, ok, fail, status, last_error, at) VALUES (?, ?, ?, ?, ?, ?, ?)',
                [$id, $lang, $okN, $failN, $status, $bad, $at]);
        }
    }

    /** Названия тестов сущности из её текста тестов. */
    public static function testTitles(string $tests): array
    {
        preg_match_all('/test\s+"([^"]+)"/u', $tests, $m);
        return $m[1];
    }

    /** → [код выхода, вывод]; дольше предела — код 124. */
    public static function exec(string $cmd, string $cwd, int $timeout): array
    {
        // Проверка идёт в чистом окружении запуска: внутри чужого node --test дочерний node --test пишет итог родителю, а не в вывод.
        $env = getenv();
        unset($env['NODE_TEST_CONTEXT']);
        // Кэш байткода Python — внутри проекта: в защищённой среде писать в ~/Library/Caches нельзя.
        $env['PYTHONPYCACHEPREFIX'] = (realpath($cwd) ?: $cwd) . '/.cache/python';
        $p = proc_open(array_merge(self::jail($cwd), ['/bin/sh', '-c', $cmd . ' 2>&1']), [1 => ['pipe', 'w']], $pipes, $cwd, $env);
        if (!is_resource($p)) return [127, 'не запустилось'];
        stream_set_blocking($pipes[1], false);
        $out = ''; $t0 = time();
        while (true) {
            $out .= (string)stream_get_contents($pipes[1]);
            $st = proc_get_status($p);
            if (!$st['running']) { $out .= (string)stream_get_contents($pipes[1]); fclose($pipes[1]); proc_close($p); return [$st['exitcode'], $out]; }
            if (time() - $t0 > $timeout) { proc_terminate($p); fclose($pipes[1]); proc_close($p); return [124, $out . "\nпревышено время"]; }
            usleep(20000);
        }
    }

    /**
     * Защищённая среда: проверка и тесты идут под sandbox-exec с профилем jail.sb — без сети, запись только в папку
     * проекта и временные. Нет sandbox-exec (Linux, сервер) или RITA_CODE_JAIL=0 — без обёртки (тогда — контейнер
     * снаружи). → префикс команды
     */
    public static function jail(string $dir): array
    {
        if (getenv('RITA_CODE_JAIL') === '0' || !is_executable('/usr/bin/sandbox-exec')) return [];
        $real = realpath($dir) ?: $dir;
        return ['/usr/bin/sandbox-exec', '-f', dirname(__DIR__) . '/jail.sb', '-D', 'DIR=' . $real];
    }

    /** Работает ли защищённая среда. */
    public static function jailed(): bool { return self::jail(sys_get_temp_dir()) !== []; }

    private static function short(string $s, int $n = 600): string
    {
        $s = trim($s);
        return mb_strlen($s) > $n ? mb_substr($s, 0, $n) . '…' : $s;
    }
}
