<?php
declare(strict_types=1);

/**
 * Корпус восстановления (Rita/docs/46-RESTORE.md, D-265m): что Рита прочла сама — книги book/, лекции Академии
 * data/academy, рассказы при понятиях (rita_essence) — сводится в счёт слов, пар и троек подряд с границами предложения
 * (<s> … </s>). По нему видно, какое слово обычно стоит между двумя другими, после начала или перед концом. Каждая пятая
 * лекция и книга (по crc32 пути) — отложенная: в счёт не входит, на ней мерится восстановление (restore-eval.php).
 *
 * Хранится отдельной базой SQLite (Rita/var/restore/corpus.sqlite): uni(w, n), bi(a, b, n), tri(a, b, c, n), held(path);
 * то же по начальным формам — lem(w, lemma), luni(l, n), lbi(a, b, n): «ели траву» и «едят траву» — одна пара «есть трава».
 */
final class RitaRestoreCorpus
{
    /** Слова предложения: строчные, «ё» → «е», число — <n>; латиница и знаки — граница слова. */
    public static function words(string $s): array
    {
        preg_match_all('/\d+(?:[.,]\d+)?|\p{Cyrillic}+(?:-\p{Cyrillic}+)*/u', mb_strtolower(str_replace('ё', 'е', $s)), $m);
        return array_map(fn($w) => preg_match('/^\d/', $w) ? '<n>' : $w, $m[0]);
    }

    /** Предложения текста: по знакам конца и пустым строкам; короче трёх слов — не предложение. */
    public static function sentences(string $text): array
    {
        $text = preg_replace('/\s*\n\s*\n\s*/u', ". ", $text);
        $out = [];
        foreach (preg_split('/(?<=[.!?…])\s+|[\r\n]+(?=\p{Lu})/u', (string)$text) ?: [] as $s) {
            $s = trim(preg_replace('/\s+/u', ' ', $s));
            if (count(self::words($s)) >= 3) $out[] = $s;
        }
        return $out;
    }

    /** Отложенный источник: каждый пятый путь — для замера (restore-eval.php). */
    public static function held(string $rel): bool { return crc32($rel) % 5 === 0; }

    /** Источник упражнений: ещё пятая часть — Рита учит на ней веса (restore-learn.php), корпус упражнений — без неё. */
    public static function practice(string $rel): bool { return crc32($rel) % 5 === 1; }

    /** Тексты корпуса: [путь от корня, текст]. */
    public static function sources(string $root, ?RitaMemory $mem): array
    {
        $out = [];
        $files = array_merge(glob($root . '/book/*.txt') ?: [], glob($root . '/book/*.html') ?: []);
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root . '/data/academy', FilesystemIterator::SKIP_DOTS));
        foreach ($it as $f) if (str_ends_with((string)$f, '.txt')) $files[] = (string)$f;
        sort($files);
        foreach ($files as $f) {
            $t = (string)file_get_contents($f);
            if (str_ends_with($f, '.html')) $t = html_entity_decode(strip_tags(preg_replace('#<(script|style)[^>]*>.*?</\1>#si', '', $t)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $out[] = [substr($f, strlen($root) + 1), $t];
        }
        if ($mem !== null) $out[] = ['rita_essence', implode(". ", array_column($mem->rows("SELECT note_ru FROM rita_essence WHERE note_ru IS NOT NULL AND LENGTH(note_ru) > 20"), 'note_ru'))];
        return $out;
    }

    /** Собрать корпус; $forPractice — без источников упражнений. → {sentences, words, vocab, bi, tri, held} */
    public static function build(string $root, ?RitaMemory $mem, string $out, bool $forPractice = false): array
    {
        $word = $mem !== null ? new RitaWord($mem) : null;
        $uni = []; $bi = []; $tri = []; $held = []; $ns = 0; $nw = 0;
        foreach (self::sources($root, $mem) as [$rel, $text]) {
            if ($rel !== 'rita_essence' && self::held($rel)) { $held[] = $rel; continue; }
            if ($rel !== 'rita_essence' && $forPractice && self::practice($rel)) continue;
            foreach (self::sentences($text) as $s) {
                $w = ['<s>', ...self::words($s), '</s>'];
                $ns++; $nw += count($w) - 2;
                for ($i = 0, $n = count($w); $i < $n; $i++) {
                    $uni[$w[$i]] = ($uni[$w[$i]] ?? 0) + 1;
                    if ($i + 1 < $n) { $k = $w[$i] . ' ' . $w[$i + 1]; $bi[$k] = ($bi[$k] ?? 0) + 1; }
                    if ($i + 2 < $n) { $k = $w[$i] . ' ' . $w[$i + 1] . ' ' . $w[$i + 2]; $tri[$k] = ($tri[$k] ?? 0) + 1; }
                }
            }
        }
        @mkdir(dirname($out), 0777, true);
        @unlink($out);
        $p = new PDO('sqlite:' . $out);
        $p->exec('PRAGMA journal_mode = OFF; PRAGMA synchronous = OFF');
        $p->exec('CREATE TABLE uni (w TEXT PRIMARY KEY, n INTEGER) WITHOUT ROWID; CREATE TABLE bi (a TEXT, b TEXT, n INTEGER, PRIMARY KEY (a, b)) WITHOUT ROWID;
            CREATE TABLE tri (a TEXT, b TEXT, c TEXT, n INTEGER, PRIMARY KEY (a, b, c)) WITHOUT ROWID; CREATE TABLE held (path TEXT PRIMARY KEY); CREATE TABLE meta (k TEXT PRIMARY KEY, v TEXT)');
        $p->beginTransaction();
        $q = $p->prepare('INSERT INTO uni VALUES (?, ?)'); foreach ($uni as $k => $n) $q->execute([(string)$k, $n]);
        $q = $p->prepare('INSERT INTO bi VALUES (?, ?, ?)'); foreach ($bi as $k => $n) $q->execute([...explode(' ', (string)$k, 2), $n]);
        $q = $p->prepare('INSERT INTO tri VALUES (?, ?, ?, ?)'); foreach ($tri as $k => $n) $q->execute([...explode(' ', (string)$k, 3), $n]);
        $q = $p->prepare('INSERT INTO held VALUES (?)'); foreach ($held as $h) $q->execute([$h]);
        $stats = ['sentences' => $ns, 'words' => $nw, 'vocab' => count($uni), 'bi' => count($bi), 'tri' => count($tri), 'held' => count($held)];
        $q = $p->prepare('INSERT INTO meta VALUES (?, ?)'); foreach ($stats as $k => $v) $q->execute([$k, (string)$v]);
        $p->commit();
        // Начальные формы: первая лемма разбора (существительное и глагол — раньше прочих); не разобрано — само слово.
        $lem = [];
        foreach (array_keys($uni) as $w) {
            $w = (string)$w; $l = $w;
            if ($word !== null && !str_starts_with($w, '<')) {
                $an = $word->analyze($w);
                usort($an, fn($a, $b) => (in_array($b['pos'], ['NOUN', 'VERB'], true) <=> in_array($a['pos'], ['NOUN', 'VERB'], true)));
                $l = (string)($an[0]['lemma'] ?? $w);
            }
            $lem[$w] = RitaWord::norm($l);
        }
        $luni = []; $lbi = [];
        foreach ($uni as $w => $n) $luni[$lem[(string)$w]] = ($luni[$lem[(string)$w]] ?? 0) + $n;
        foreach ($bi as $k => $n) { [$a, $b] = explode(' ', (string)$k, 2); $kk = $lem[$a] . ' ' . $lem[$b]; $lbi[$kk] = ($lbi[$kk] ?? 0) + $n; }
        $p->exec('CREATE TABLE lem (w TEXT PRIMARY KEY, l TEXT) WITHOUT ROWID; CREATE TABLE luni (l TEXT PRIMARY KEY, n INTEGER) WITHOUT ROWID; CREATE TABLE lbi (a TEXT, b TEXT, n INTEGER, PRIMARY KEY (a, b)) WITHOUT ROWID');
        $p->beginTransaction();
        $q = $p->prepare('INSERT INTO lem VALUES (?, ?)'); foreach ($lem as $k => $v) $q->execute([(string)$k, $v]);
        $q = $p->prepare('INSERT INTO luni VALUES (?, ?)'); foreach ($luni as $k => $v) $q->execute([(string)$k, $v]);
        $q = $p->prepare('INSERT INTO lbi VALUES (?, ?, ?)'); foreach ($lbi as $k => $v) $q->execute([...explode(' ', (string)$k, 2), $v]);
        $p->exec("INSERT INTO meta VALUES ('lemmas', '" . count($luni) . "'), ('lbi', '" . count($lbi) . "')");
        $p->commit();
        $p->exec('CREATE INDEX bi_b ON bi (b, n); CREATE INDEX tri_ac ON tri (a, c, n); CREATE INDEX tri_bc ON tri (b, c, n); CREATE INDEX lem_l ON lem (l); CREATE INDEX lbi_b ON lbi (b, n)');
        return $stats;
    }
}
