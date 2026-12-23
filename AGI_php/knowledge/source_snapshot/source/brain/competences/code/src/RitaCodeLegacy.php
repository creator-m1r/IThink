<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaCodeLang.php';

/**
 * Наследие RCX (Rita/kb-code, режим «Код»): старая база разворачивается в область компетенции (reuse в реестре), а
 * её алгоритмы переводятся в язык сущностей. Тело RCX — подмножество языка сущностей: меняются только места $1…$n на
 * имена из local_names и @SELF@ на имя функции. Алгоритм, который в новой библиотеке уже есть, не дублируется. Пример
 * вызова из одних значений (pageOffset(100, 3, 10) → 21) становится тестом; остальные проверяются только синтаксисом.
 */
final class RitaCodeLegacy
{
    public static function import(RitaMemory $mem): int
    {
        try {
            $rows = $mem->rows('SELECT * FROM rcx_algo');
        } catch (PDOException) {
            return 0;
        }
        if ((int)$mem->value("SELECT COUNT(*) FROM rc_code_algo WHERE status = 'legacy'") > 0) return 0;
        $n = 0;
        foreach ($rows as $r) {
            $id = str_replace('-', '_', $r['id']);
            if ($mem->value('SELECT id FROM rc_code_algo WHERE id = ?', [$id]) !== null) continue;
            $fn = self::convert($r, $id);
            if ($fn === null) continue;
            $mem->exec('REPLACE INTO rc_code_algo (id, kind, entity, title_ru, words, complexity, needs, body, tests, about_ru, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [$id, 'legacy', 'c:algorithm', $r['title_ru'], $r['intents_ru'], $r['complexity_ru'], '', $fn['body'], $fn['tests'], $r['note_ru'] . ' (из прежней базы RCX)', 'legacy']);
            $n++;
        }
        return $n;
    }

    /** Строка rcx_algo → { body, tests } в языке сущностей; не разбирается — null. */
    public static function convert(array $r, string $id): ?array
    {
        $names = array_map(fn($s) => trim((string)preg_replace('/\s+/', '_', trim($s))), explode(',', $r['local_names']));
        $map = [];
        foreach ($names as $i => $nm) $map['$' . ($i + 1)] = $nm;
        uksort($map, fn($a, $b) => strlen($b) <=> strlen($a));
        if (!preg_match('/^\((.*)\)\s*->\s*(.+)$/', trim($r['signature']), $m)) return null;
        $params = $m[1] === '' ? '' : implode(', ', array_map(fn($p) => strtr(trim($p), $map + [':' => ': ']), self::splitTop($m[1])));
        $body = strtr($r['body'], $map + ['@SELF@' => $id]);
        $src = "fn {$id}({$params}) -> " . trim($m[2]) . " {\n  " . str_replace("\n", "\n  ", $body) . "\n}";
        try {
            RitaCodeLang::parse($src);
        } catch (Throwable) {
            return null;
        }
        $tests = '';
        $literalsOnly = static fn(string $a) => !preg_match('/[a-z_]/i', (string)preg_replace('/\b(true|false)\b/', '', (string)preg_replace('/"[^"]*"/', '', $a)));
        if (preg_match('/^\w+\((.*)\)$/', trim($r['call_example']), $c) && $literalsOnly($c[1])) {
            $want = trim($r['test_expect']);
            if (!preg_match('/^(-?\d+(\.\d+)?|true|false|"[^"]*")$/', $want)) $want = '"' . $want . '"';
            $t = "test \"{$r['title_ru']}: пример RCX\" { assert_eq({$id}({$c[1]}), {$want}) }";
            try { RitaCodeLang::parse($t); $tests = $t; } catch (Throwable) {}
        }
        return ['body' => $src, 'tests' => $tests];
    }

    private static function splitTop(string $s): array
    {
        $out = []; $d = 0; $cur = '';
        foreach (str_split($s) as $ch) {
            if ($ch === '<') $d++;
            if ($ch === '>') $d--;
            if ($ch === ',' && $d === 0) { $out[] = $cur; $cur = ''; continue; }
            $cur .= $ch;
        }
        $out[] = $cur;
        return $out;
    }
}
