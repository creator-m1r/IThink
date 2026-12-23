<?php
declare(strict_types=1);

require_once __DIR__ . '/../infra/RitaMemory.php';
require_once __DIR__ . '/../knowledge/lexicon/RitaWord.php';
require_once __DIR__ . '/RitaEngBookReader.php';

/**
 * Опыт проектирования из книг (D-309r, Rita/docs/66-BOOKS-SELF-LEARNING.md, п. 1.3): предложение с признаком опыта
 * (данные rita_order book.design_cue: «рекомендуется», «не допускается», «сначала»…) → правило конструктора со
 * статусом hypothesis и цитатой. Понятия правила — существительные предложения (леммы); подпись правила — вид и
 * понятия: одинаковые правила разных книг складываются, и статус растёт по числу книг (book.promote).
 */
final class RitaBookDesign
{
    /** @var array<string,string> оборот → вид */
    private array $cues;

    public function __construct(private RitaMemory $mem, private RitaWord $word, private ?object $dims = null)
    {
        $this->cues = array_column($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'book.design_cue' AND version = 1 ORDER BY n"), 'dir', 'key_name');
        uksort($this->cues, fn($a, $b) => mb_strlen($b) <=> mb_strlen($a)); // длинный оборот первым: «не рекомендуется» раньше «рекомендуется»
        $this->quality = array_column($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'book.quality' AND version = 1"), 'dir', 'key_name');
    }

    /** @var array<string,string> пороги качества предложения (book.quality) */
    private array $quality;

    /** Предложение пригодно: не длиннее порога и не испорченный текст (много однобуквенных «слов» — разрядка, мусор слоя PDF). */
    public function clean(string $text): bool
    {
        if (mb_strlen($text) > (int)($this->quality['max_chars'] ?? 400)) return false;
        $words = preg_split('/[^\p{L}]+/u', $text, -1, PREG_SPLIT_NO_EMPTY);
        if (count($words) < 3) return false;
        $ok = preg_split('/,\s*/u', (string)($this->quality['single_ok'] ?? ''), -1, PREG_SPLIT_NO_EMPTY); // однобуквенные слова языка — данные
        $single = count(array_filter($words, fn($w) => mb_strlen($w) === 1 && !in_array(mb_strtolower($w), $ok, true)));
        return $single / count($words) <= (float)($this->quality['max_single'] ?? 0.25);
    }

    /** Предложение → правило или null: { kind, cue, subjects, numbers, key }. */
    public function extract(string $text): ?array
    {
        if (!$this->clean($text)) return null;
        $low = mb_strtolower($text);
        $kind = null; $cue = null;
        foreach ($this->cues as $c => $k) if (preg_match('/(?<!\p{L})' . preg_quote($c, '/') . '(?!\p{L})/u', $low)) { $kind = $k; $cue = $c; break; }
        if ($kind === null) return null;
        $subjects = [];
        foreach (preg_split('/[^\p{L}-]+/u', $low, -1, PREG_SPLIT_NO_EMPTY) as $w) {
            if (mb_strlen($w) < 3) continue;
            foreach ($this->word->analyze($w) as $a) if (($a['pos'] ?? '') === 'NOUN') { $subjects[] = $a['lemma']; break; }
        }
        $subjects = array_values(array_unique($subjects));
        if ($subjects === [] || count($subjects) > (int)($this->quality['max_subjects'] ?? 12)) return null; // без понятий или склейка — не правило
        preg_match_all('/\d+(?:[.,]\d+)?/u', $text, $m);
        $sorted = $subjects; sort($sorted);
        return ['kind' => $kind, 'cue' => $cue, 'subjects' => $subjects, 'numbers' => $m[0], 'key' => $kind . ':' . implode(',', $sorted)];
    }

    /** Книга (список предложений [глава, текст]) → сколько правил записано. Повторный проход той же книги не дублирует. */
    public function read(string $bookId, string $title, array $sentences): int
    {
        $n = 0;
        foreach ($sentences as $i => [, $text]) {
            $r = $this->extract((string)$text);
            if ($r === null) continue;
            $this->mem->exec('REPLACE INTO rita_design_rule (id, book, n, kind, rule_key, subjects, numbers, quote, status, at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                substr(sha1($bookId . '|' . $i), 0, 40), $bookId, $i, $r['kind'], mb_substr($r['key'], 0, 200), mb_substr(implode(',', $r['subjects']), 0, 300),
                $r['numbers'] ? implode(' ', $r['numbers']) : null, (string)$text, 'hypothesis', date('c')]);
            $n++;
        }
        $this->mem->exec('REPLACE INTO rita_shelf (id, title, author, topic, sentences, rules, at) VALUES (?, ?, NULL, NULL, ?, ?, ?)', [$bookId, $title, count($sentences), $n, date('c')]);
        $this->promote();
        // Инженерные приёмы Орлова, кинематические цепочки и формулы из того же текста — отдельным декодером (f5-4-1, f5-4-2).
        (new RitaEngBookReader($this->mem, $this->dims))->read($bookId, $title, $sentences);
        return $n;
    }

    /** Статус по числу независимых книг с той же подписью правила: одна — hypothesis, book.promote stage / law. */
    public function promote(): void
    {
        $lim = array_column($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'book.promote' AND version = 1"), 'dir', 'key_name');
        foreach ($this->mem->rows('SELECT rule_key, COUNT(DISTINCT book) AS books FROM rita_design_rule GROUP BY rule_key') as $r) {
            $b = (int)$r['books'];
            $status = $b >= (int)($lim['law'] ?? 3) ? 'law_candidate' : ($b >= (int)($lim['stage'] ?? 2) ? 'stage' : 'hypothesis');
            $this->mem->exec('UPDATE rita_design_rule SET status = ? WHERE rule_key = ?', [$status, $r['rule_key']]);
        }
    }
}
