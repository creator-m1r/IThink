<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/conscious/RitaHypothesisDesk.php';
require_once dirname(__DIR__, 2) . '/conscious/RitaHypothesisLab.php';

/**
 * Команда «напиши код» в разговоре (D-492m): просьба написать функцию или программу уходит в навык программирования
 * через порт code (RitaCode), а не в толкование слов. Функция (алгоритм библиотеки, расчётный метод) — код в ответе; программа с
 * записями — проект в Rita/var/code/talk/ с проверкой тестами. Слова — данные plan.code.
 */
trait RitaThinkCode
{
    /** Ответ на команду «напиши код» или null, если это не такая команда. */
    private function codeGate(string $raw): ?string
    {
        $w = [];
        try { foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'plan.code' AND version = 1") as $r) $w[(string)$r['key_name']] = (string)$r['dir']; }
        catch (Throwable) { return null; }
        // Стол гипотез (D-494m): «& H …» — Рита разбирает свои гипотезы и отвечает обратным шифром.
        if (preg_match('/^\s*&\s*E\b/u', $raw)) return (new RitaHypothesisLab($this->mem, dirname(__DIR__, 5)))->run($raw);
        if (preg_match('/^\s*&\s*H\b/u', $raw)) return (new RitaHypothesisDesk($this->mem, dirname(__DIR__, 5)))->run($raw);
        // Шифр сцены (D-496m): «@ двор.3d» — сцена из предметов картины мира; «? двор.3d» — её структура.
        if (preg_match('/^\s*[@?]\s*[\p{L}\w.\-]+\.3d\b/u', $raw)) {
            $r = (array)($this->portCall('code', ['ask' => 'scene', 'text' => $raw])['result'] ?? []);
            return (string)($r['brief'] ?? '') . (!empty($r['html']) ? "\n" . ($w['cipher.where'] ?? '') . ': ' . $r['html'] : '');
        }
        // Шифр кода (D-493m): «@ файл.js» — создать или править по шифру; «? файл.js» — структура файла коротко.
        if (preg_match('/^\s*[@?]\s*[\w.\-\/]+\.(js|py|php|cpp|c|swift)\b/u', $raw)) {
            $r = (array)($this->portCall('code', ['ask' => 'cipher', 'text' => $raw])['result'] ?? []);
            if (!empty($r['brief'])) return (string)$r['brief'] . (!empty($r['path']) ? "\n" . ($w['cipher.where'] ?? '') . ': ' . $r['path'] : '');
            $err = array_filter(array_map('strval', (array)($r['errors'] ?? [])));
            return $err !== [] ? implode('; ', $err) : (string)($w['cipher.bad'] ?? '');
        }
        $low = mb_strtolower($raw);
        $hit = false;
        foreach (explode('|', (string)($w['intent'] ?? '')) as $i) if ($i !== '' && mb_strpos($low, $i) !== false) $hit = true;
        if (!$hit) return null;
        $t = $this->portCall('code', ['ask' => 'think', 'text' => $raw]);
        $u = (array)($t['result']['understood'] ?? []);
        $lang = (string)($u['langs'][0] ?? 'javascript');
        $items = array_merge((array)($u['algos'] ?? []), (array)($u['structs'] ?? []));
        if (($u['entity'] ?? null) === null && $items !== []) {
            $parts = [];
            foreach ($items as $id) {
                $src = (string)($this->portCall('code', ['ask' => 'show', 'text' => $id, 'lang' => $lang])['result'] ?? '');
                if ($src !== '') $parts[] = "```" . $lang . "\n" . rtrim($src) . "\n```";
            }
            if ($parts !== []) return ($w['wrote'] ?? '') . ' (' . $lang . "):\n\n" . implode("\n\n", $parts);
        }
        if (($u['entity'] ?? null) !== null) {
            $r = (array)($this->portCall('code', ['ask' => 'make', 'text' => $raw, 'lang' => $lang])['result'] ?? []);
            $res = (array)($r['projects'][0] ?? []);
            if ($res === []) return (string)($w['unknown'] ?? '');
            $ok = !empty($res['check']['syntax_ok']) && !empty($res['check']['tests_ok']);
            return ($w['project'] ?? '') . ' (' . $lang . '): ' . count((array)($res['files'] ?? [])) . ' ' . ($w['files'] ?? '') . ', '
                . ($ok ? ($w['tests_ok'] ?? '') : ($w['tests_bad'] ?? '')) . '. ' . ($w['where'] ?? '') . ': ' . (string)($res['dir'] ?? '');
        }
        return (string)($w['unknown'] ?? '');
    }
}
