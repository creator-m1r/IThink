<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaMemory.php';

/**
 * Согласие человека на память о нём (Rita/docs/42-DIRECTION.md, раздел 3.4; D-261r). При первом контакте Рита
 * предупреждает, что запоминает разговор, и предлагает выбрать уровень; уровень меняется в любой момент.
 *
 *   full     помнить всё: тексты реплик, разбор, выводы блоков, карту человека, личное;
 *   medium   интересы, цели, задачи и общие сведения (имя): выводы блоков без текстов реплик и без разбора слов;
 *   minimal  только направление целей и намерения: вид намерения и вид задачи, без текстов, имён и личного;
 *   none     ничего не собирать: лист разбора не сохраняется, карта не строится, личное не хранится.
 *
 * Уровень не выбран — работает как прежде (full), а в чате с первым знакомством (onboard) первая реплика получает
 * предупреждение и выбор. Слова выбора — rita_order memory.level (по лемме и цифре 1–4). «Забудь всё обо мне» стирает
 * всё по собеседнику и ставит уровень none.
 */
final class RitaConsent
{
    public const LEVELS = ['full', 'medium', 'minimal', 'none'];

    public function __construct(private RitaMemory $mem) {}

    /** Выбранный уровень или null — не выбран. */
    public function level(string $session): ?string
    {
        try { $v = $this->mem->value('SELECT level FROM rita_memory_consent WHERE session = ? AND level IS NOT NULL', [$session]); }
        catch (Throwable) { return null; }
        return is_string($v) && in_array($v, self::LEVELS, true) ? $v : null;
    }

    /** Действующий уровень: выбранный, иначе full (прежнее поведение). */
    public function effective(string $session): string { return $this->level($session) ?? 'full'; }

    public function asked(string $session): bool
    {
        try { return $this->mem->value('SELECT asked_at FROM rita_memory_consent WHERE session = ?', [$session]) !== null; }
        catch (Throwable) { return false; }
    }

    /** Фраза о памяти из данных (rita_order memory.say): ask, set.<уровень>, forgot. */
    public function say(string $key): string
    {
        try { return (string)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'memory.say' AND version = 1 AND key_name = ?", [$key]) ?? ''); } catch (Throwable) { return ''; }
    }

    public function markAsked(string $session): void
    {
        try { $this->mem->exec('INSERT INTO rita_memory_consent (session, level, asked_at, chosen_at) VALUES (?, NULL, ?, NULL) ON CONFLICT(session) DO UPDATE SET asked_at = excluded.asked_at', [$session, gmdate('Y-m-d H:i:s')]); }
        catch (Throwable) { try { $this->mem->exec('REPLACE INTO rita_memory_consent (session, level, asked_at, chosen_at) VALUES (?, NULL, ?, NULL)', [$session, gmdate('Y-m-d H:i:s')]); } catch (Throwable) { } }
    }

    public function set(string $session, string $level): void
    {
        if (!in_array($level, self::LEVELS, true)) throw new InvalidArgumentException("Нет уровня памяти {$level}");
        $now = gmdate('Y-m-d H:i:s');
        $this->mem->exec('REPLACE INTO rita_memory_consent (session, level, asked_at, chosen_at) VALUES (?, ?, COALESCE((SELECT asked_at FROM rita_memory_consent WHERE session = ?), ?), ?)', [$session, $level, $session, $now, $now]);
        // Более строгий уровень сразу убирает то, что он не разрешает хранить.
        if ($level === 'none') $this->forget($session, false);
        elseif ($level === 'minimal') { $this->stripTexts($session, true); $this->deletePersonal($session); }
        elseif ($level === 'medium') $this->stripTexts($session, false);
    }

    /**
     * Выбор уровня или просьба о памяти в реплике. → { do: set|forget|ask, level? } или null. Слова — rita_order
     * memory.level: ключ — слово или сочетание, dir — уровень или forget, ask.
     */
    public function parse(string $text, bool $pending = false): ?array
    {
        $low = str_replace('ё', 'е', mb_strtolower(trim($text, " \t\n.!?")));
        if ($low === '' || mb_strlen($low) > 80) return null;
        // Короткий ответ на вопрос о памяти («2», «средний») — только пока вопрос открыт: иначе «1» — ответ на задачу.
        if ($pending && preg_match('/^[1-4]$/u', $low)) return ['do' => 'set', 'level' => self::LEVELS[(int)$low - 1]];
        try {
            $rows = $this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'memory.level' AND version = 1");
            if ($pending) $rows = [...$rows, ...$this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'memory.answer' AND version = 1")];
        } catch (Throwable) { return null; }
        // Длинное сочетание раньше короткого: «не запоминай ничего» раньше «ничего».
        usort($rows, fn($a, $b) => mb_strlen((string)$b['key_name']) <=> mb_strlen((string)$a['key_name']));
        foreach ($rows as $r) {
            $k = str_replace('ё', 'е', (string)$r['key_name']);
            if (!preg_match('/(?<!\p{L})' . preg_quote($k, '/') . '(?!\p{L})/u', $low)) continue;
            $d = (string)$r['dir'];
            if ($d === 'forget' || $d === 'ask') return ['do' => $d];
            if (in_array($d, self::LEVELS, true)) return ['do' => 'set', 'level' => $d];
        }
        return null;
    }

    /** Что можно сохранить в лист разбора на этом уровне: вид записи → разрешено ли и без текста ли. */
    public static function allows(string $level, string $kind): array
    {
        if ($level === 'none') return [false, false];
        if ($level === 'full') return [true, true];
        $medium = ['block:intent', 'block:segments', 'block:solve', 'block:construct', 'block:cause', 'block:person', 'block:scale', 'block:quiz'];
        $minimal = ['block:intent', 'block:segments', 'block:solve'];
        return $level === 'medium' ? [in_array($kind, $medium, true), false] : [in_array($kind, $minimal, true), false];
    }

    /** Урезать запись вывода блока до уровня: на minimal — только виды намерений и задач. */
    public static function reduce(string $level, string $kind, mixed $body): mixed
    {
        if ($level !== 'minimal' || !is_array($body)) return $body;
        return match ($kind) {
            'block:intent' => ['kind' => $body['kind'] ?? null, 'verb' => $body['verb'] ?? null],
            'block:segments' => array_map(fn($s) => ['kind' => $s['kind'] ?? null], $body),
            'block:solve' => ['solver' => $body['solver'] ?? null, 'ok' => $body['ok'] ?? null],
            default => [],
        };
    }

    /** «Забудь всё обо мне»: всё по собеседнику стирается; запись «забыто по просьбе» — без содержания. */
    public function forget(string $session, bool $setNone = true): void
    {
        foreach (['DELETE FROM rita_board WHERE session = ?', 'DELETE FROM rita_person_map WHERE session = ?', "DELETE FROM rita_wm WHERE session = ?"] as $q) {
            try { $this->mem->exec($q, [$session]); } catch (Throwable) { }
        }
        $this->deletePersonal($session);
        try { $this->mem->exec('UPDATE rita_episode SET input = ?, reply = ? WHERE session = ?', ['', '', $session]); } catch (Throwable) { }
        if ($setNone) try { $this->mem->exec('REPLACE INTO rita_memory_consent (session, level, asked_at, chosen_at) VALUES (?, ?, ?, ?)', [$session, 'none', gmdate('Y-m-d H:i:s'), gmdate('Y-m-d H:i:s')]); } catch (Throwable) { }
    }

    public function deletePersonal(string $session): void
    {
        try { $this->mem->exec('DELETE FROM rita_personal WHERE person = ? OR person = ?', ['person:' . $session, $session]); } catch (Throwable) { }
    }

    /** Убрать тексты реплик и разбор слов (medium, minimal), а на minimal — и всё, кроме видов намерений и задач. */
    private function stripTexts(string $session, bool $minimal): void
    {
        try {
            $this->mem->exec("DELETE FROM rita_board WHERE session = ? AND kind IN ('sit', 'block:answer')", [$session]);
            $this->mem->exec("UPDATE rita_board SET text = '' WHERE session = ?", [$session]);
            if ($minimal) {
                $this->mem->exec("DELETE FROM rita_board WHERE session = ? AND kind NOT IN ('block:intent', 'block:segments', 'block:solve')", [$session]);
                foreach ($this->mem->rows("SELECT turn, n, kind, body FROM rita_board WHERE session = ?", [$session]) as $r)
                    $this->mem->exec('UPDATE rita_board SET body = ? WHERE session = ? AND turn = ? AND n = ?', [json_encode(self::reduce('minimal', (string)$r['kind'], json_decode((string)$r['body'], true)), JSON_UNESCAPED_UNICODE), $session, $r['turn'], $r['n']]);
                $this->mem->exec("DELETE FROM rita_person_map WHERE session = ? AND k NOT IN ('needs')", [$session]);
            } else {
                $this->mem->exec("DELETE FROM rita_person_map WHERE session = ? AND k IN ('style', 'times')", [$session]);
            }
        } catch (Throwable) { }
    }
}
