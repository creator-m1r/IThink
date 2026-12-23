<?php
declare(strict_types=1);

require_once __DIR__ . '/../knowledge/world/RitaLearned.php';

/**
 * Чтение книг (Rita/docs/25-READING.md): Рита сама строит картину мира из книг, под присмотром руководителя.
 *
 *   приём    — текст из файла (txt, md, fb2, epub) с названием, автором и главами;
 *   оценка   — алфавит, доля понятных слов, жанр (учебник, научно-популярное, художественное): из художественного
 *              фактов о мире не берём — книга получает решение read или skip с причиной;
 *   нарезка  — главы, абзацы, предложения (сокращения и инициалы не рвут предложение);
 *   чтение   — каждое предложение проходит обычное мышление Риты (RitaThink) в сессии главы, чтобы «он» и «это»
 *              относились к предыдущему; итог — статус предложения и выученное во временной памяти с цитатой.
 *
 * Долговременная память (Rita/kb) не меняется: прочитанное подтверждает или отклоняет руководитель.
 */
final class RitaRead
{
    private const ABBR = ['т', 'е', 'д', 'п', 'др', 'см', 'г', 'гг', 'в', 'вв', 'им', 'ок', 'тыс', 'млн', 'млрд', 'стр', 'рис', 'проф', 'акад', 'св', 'ср', 'напр', 'н', 'э'];

    /** $write — записывать понятое в память Риты как самоизученное (статус self, источник self:book:…). */
    /** Связи, которые чтение берёт из правил разбора (RitaExtract). */
    private const RELS = ['has_part', 'lacks', 'made_of', 'made_from', 'used_for', 'lives_in', 'is_a', 'eats', 'works_in', 'uses_tool', 'part_of', 'has_quality',
        'gives', 'measured_in', 'needs'];
    /** Личные и указательные местоимения — о подлежащем предыдущего предложения (словарь разбирает «она» и как сущ.). */
    private const PRONOUNS = ['он', 'она', 'оно', 'они', 'это', 'этот', 'эта', 'эти', 'тот', 'та', 'те'];
    /** «X является частью Y» — не род «часть», а вхождение (D-224a). */
    private const PART_WORDS = ['часть', 'элемент', 'компонент', 'деталь', 'составляющая'];

    public function __construct(private RitaMemory $mem, private RitaWord $word, private bool $write = false) {}

    /** Текст книги из файла. → { title, author, format, chapters: [[title, text], …] } */
    public static function extract(string $path): array
    {
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $name = pathinfo($path, PATHINFO_FILENAME);
        if ($ext === 'fb2') return self::fb2((string)file_get_contents($path), $name);
        if ($ext === 'epub') return self::epub($path, $name);
        $text = (string)file_get_contents($path);
        if (!mb_check_encoding($text, 'UTF-8')) $text = mb_convert_encoding($text, 'UTF-8', 'Windows-1251');
        if ($ext === 'html' || $ext === 'htm') $text = self::htmlText($text);
        // Главы текстового файла — строки «# …» (md) или «Глава …»; без них — одна глава.
        $chapters = []; $title = $name; $cur = ''; $buf = [];
        foreach (preg_split('/\R/u', $text) as $line) {
            if (preg_match('/^(#{1,3}\s+|глава\s+[\p{L}\d]+[.:]?\s*)(.*)$/iu', trim($line), $m)) {
                if (trim(implode("\n", $buf)) !== '') $chapters[] = [$cur, implode("\n", $buf)];
                $cur = trim($m[0], "# \t"); $buf = [];
                continue;
            }
            $buf[] = $line;
        }
        if (trim(implode("\n", $buf)) !== '') $chapters[] = [$cur, implode("\n", $buf)];
        return ['title' => $title, 'author' => null, 'format' => $ext === 'md' ? 'md' : 'txt', 'chapters' => $chapters];
    }

    /** HTML → текст: заголовки h1–h3 — главы («# …»), абзацы и переносы — пустые строки, теги и скрипты убираются. */
    private static function htmlText(string $html): string
    {
        $html = (string)preg_replace('#<(script|style)\b.*?</\1>#isu', ' ', $html);
        $html = (string)preg_replace_callback('#<h[1-3][^>]*>(.*?)</h[1-3]>#isu', fn($m) => "\n\n# " . trim(strip_tags($m[1])) . "\n\n", $html);
        $html = (string)preg_replace('#</p>|<br\s*/?>|</div>|</li>#iu', "\n\n", $html);
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return (string)preg_replace("/[ \t]+/u", ' ', $text);
    }

    private static function fb2(string $xml, string $name): array
    {
        $dom = new DOMDocument();
        @$dom->loadXML($xml, LIBXML_NONET);
        $x = new DOMXPath($dom);
        $x->registerNamespace('f', 'http://www.gribuser.ru/xml/fictionbook/2.0');
        $title = trim((string)$x->evaluate('string(//f:title-info/f:book-title)')) ?: $name;
        $author = trim($x->evaluate('string(//f:title-info/f:author/f:first-name)') . ' ' . $x->evaluate('string(//f:title-info/f:author/f:last-name)')) ?: null;
        $chapters = [];
        foreach ($x->query('//f:body[not(@name)]//f:section[not(f:section)]') as $sec) {
            $t = trim(preg_replace('/\s+/u', ' ', (string)$x->evaluate('string(f:title)', $sec)));
            $ps = [];
            foreach ($x->query('f:p|f:subtitle|f:cite/f:p', $sec) as $p) $ps[] = trim($p->textContent);
            $chapters[] = [$t, implode("\n\n", $ps)];
        }
        return ['title' => $title, 'author' => $author, 'format' => 'fb2', 'chapters' => $chapters];
    }

    private static function epub(string $path, string $name): array
    {
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) return ['title' => $name, 'author' => null, 'format' => 'epub', 'chapters' => []];
        $container = (string)$zip->getFromName('META-INF/container.xml');
        $opfPath = preg_match('/full-path="([^"]+)"/', $container, $m) ? $m[1] : '';
        $opf = (string)$zip->getFromName($opfPath);
        $base = str_contains($opfPath, '/') ? dirname($opfPath) . '/' : '';
        $title = preg_match('/<dc:title[^>]*>(.*?)<\/dc:title>/su', $opf, $m) ? trim(strip_tags($m[1])) : $name;
        $author = preg_match('/<dc:creator[^>]*>(.*?)<\/dc:creator>/su', $opf, $m) ? trim(strip_tags($m[1])) : null;
        preg_match_all('/<item\b[^>]*\bid="([^"]+)"[^>]*\bhref="([^"]+)"/', $opf, $items, PREG_SET_ORDER);
        $href = [];
        foreach ($items as $it) $href[$it[1]] = $it[2];
        preg_match_all('/<itemref\b[^>]*\bidref="([^"]+)"/', $opf, $spine);
        $chapters = [];
        foreach ($spine[1] as $id) {
            $html = (string)$zip->getFromName($base . urldecode($href[$id] ?? ''));
            if ($html === '') continue;
            $t = preg_match('/<h[1-3][^>]*>(.*?)<\/h[1-3]>/su', $html, $m) ? trim(html_entity_decode(strip_tags($m[1]))) : '';
            $html = preg_replace('/<(\/p|br\s*\/?|\/h[1-6]|\/div)>/i', "\n\n", $html);
            $chapters[] = [$t, html_entity_decode(strip_tags(preg_replace('/<head.*?<\/head>/si', '', $html)), ENT_QUOTES | ENT_HTML5)];
        }
        return ['title' => $title, 'author' => $author, 'format' => 'epub', 'chapters' => $chapters];
    }

    /** Предложения книги. → [[chapter, text], …] */
    public function sentences(array $book): array
    {
        $out = [];
        foreach ($book['chapters'] as [$chapter, $text]) {
            $text = preg_replace('/\+(?=[аеёиоуыэюяАЕЁИОУЫЭЮЯ])/u', '', $text);   // ударения в текстах для синтеза речи
            foreach (preg_split('/\n\s*\n/u', $text) as $para) {
                $para = trim(preg_replace('/\s+/u', ' ', $para));
                if ($para === '') continue;
                $parts = preg_split('/(?<=[.!?…])\s+(?=[«"(—–]?\s*[\p{Lu}\d])/u', $para);
                $buf = '';
                foreach ($parts as $p) {
                    $buf = $buf === '' ? $p : $buf . ' ' . $p;
                    // Сокращение («т. е.», «др.») или инициал («А. С. Пушкин») в конце — предложение не кончилось.
                    if (preg_match('/(?:^|[\s(«])(\p{L}{1,5})\.$/u', $buf, $m) && (in_array(mb_strtolower($m[1]), self::ABBR, true) || preg_match('/^\p{Lu}$/u', $m[1]))) continue;
                    $out[] = [$chapter, $buf]; $buf = '';
                }
                if ($buf !== '') $out[] = [$chapter, $buf];
            }
        }
        return $out;
    }

    /**
     * Оценка книги: читать ли её Рите. → { verdict, kind, why, features }
     *   cyr      — доля кириллицы среди букв (книга на другом языке Рите пока не по силам);
     *   known    — доля слов, которые Рита знает (выборка до трёх тысяч слов);
     *   dialogue — доля абзацев-реплик (тире в начале): много — художественное;
     *   defs     — доля предложений-определений («называется», «— это», «состоит из»): много — учебник.
     */
    public function assess(array $book, array $sentences): array
    {
        $all = implode("\n\n", array_column($book['chapters'], 1));
        $letters = preg_match_all('/\p{L}/u', $all);
        $cyr = $letters ? preg_match_all('/\p{Cyrillic}/u', $all) / $letters : 0;
        $words = preg_split('/[^\p{L}]+/u', mb_strtolower(mb_substr($all, 0, 40000)), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $sample = array_slice($words, 0, 3000);
        $known = 0;
        foreach ($sample as $w) if ($this->word->analyze($w) !== []) $known++;
        $paras = preg_split('/\n\s*\n/u', $all) ?: [];
        $dialogue = $paras ? count(array_filter($paras, fn($p) => preg_match('/^\s*[—–-]\s/u', $p))) / count($paras) : 0;
        $texts = array_column($sentences, 1);
        $defs = $texts ? count(array_filter($texts, fn($s) => preg_match('/называ(ется|ют|ются)|\s—\s*это\s|состо(ит|ят) из|является|относится к/u', $s))) / count($texts) : 0;
        $f = ['cyr' => round($cyr, 3), 'known' => $sample ? round($known / count($sample), 3) : 0, 'dialogue' => round($dialogue, 3),
            'defs' => round($defs, 3), 'sentences' => count($sentences), 'words' => count(preg_split('/\s+/u', $all, -1, PREG_SPLIT_NO_EMPTY))];
        $kind = $f['dialogue'] > 0.15 ? 'fiction' : ($f['defs'] >= 0.05 ? 'textbook' : ($f['known'] > 0 ? 'science' : 'unknown'));
        $why = match (true) {
            $f['sentences'] === 0 => 'текста нет',
            $f['cyr'] < 0.9 => 'не на русском языке',
            $f['known'] < 0.6 => 'Рита знает меньше шести слов из десяти',
            $kind === 'fiction' => 'художественная книга — фактов о мире из неё не берём',
            default => '',
        };
        return ['verdict' => $why === '' ? 'read' : 'skip', 'kind' => $kind, 'why' => $why === '' ? 'годится для чтения' : $why, 'features' => $f];
    }

    /**
     * Прочитать предложение (режим чтения — не разговор: без ответов, без записи в картину мира). Разбор
     * RitaSentence, связывание с картиной мира, затем строгие образцы. → { status, claims: [[type, subj, obj, note]], subject }
     *   def      — определение «X — это Y» / «X называется Y»: род X (claim is_a);
     *   part     — «X состоит из Y» (claim has_part);
     *   told     — рассказ о понятии-подлежащем (запоминается при нём с цитатой);
     *   known    — определение уже есть в картине мира;   conflict — спорит с несовместимыми родами;
     *   review   — образец сработал, но похоже на образ («атомы арифметики») — решает руководитель;
     *   unbound  — подлежащее не из картины мира (новое понятие или имя);
     *   not_understood — нет подлежащего или сказуемого.
     * $prev — подлежащее предыдущего предложения главы: «он», «она», «это» относятся к нему.
     */
    public function readSentence(RitaSentence $parser, RitaWorld $world, RitaLearn $learner, string $text, ?string $prev, string $src): array
    {
        // Пока область действия условия и отрицания не разобрана, нельзя превращать часть фразы в факт.
        // Проверка до разбиения: иначе одна из частей уже успеет записаться в память.
        if (preg_match('/[?!]\s*[»"\'’]?\s*$/u', $text)) {
            return ['status' => 'not_understood', 'claims' => [], 'subject' => null];
        }
        if (preg_match('/(?<!\p{L})(?:если|когда|пусть|допустим|будто|словно|не)(?!\p{L})/iu', $text)) {
            $learner->note('claim', $text, '', $text, 'условие или отрицание: область действия не разобрана', null, 'new', $src);
            return ['status' => 'review', 'claims' => [], 'subject' => null];
        }
        // Сложное предложение (D-224a): «Кошка живёт в доме, а лиса — в лесу» — у каждой части своё подлежащее; придаточное
        // «Волк — хищник, который живёт в лесу» — определение и связь о том же подлежащем («который» — о нём).
        $trim = rtrim(trim($text), '.!?…');
        if (preg_match('/^(.{6,}?),\s*(?:а|но|однако)\s+(.{6,})$/u', $trim, $cm) || preg_match('/^(.{6,}?);\s*(.{6,})$/u', $trim, $cm)) {
            $a = $this->readSentence($parser, $world, $learner, $cm[1] . '.', $prev, $src);
            $b = $this->readSentence($parser, $world, $learner, $cm[2] . '.', $a['subject'] ?? $prev, $src);
            return ['status' => $a['status'] === 'told' && $b['status'] !== 'not_understood' ? $b['status'] : $a['status'], 'claims' => [...$a['claims'], ...$b['claims']], 'subject' => $b['subject'] ?? $a['subject']];
        }
        // Два сказуемых у одного подлежащего: «Ёж живёт в лесу и питается насекомыми» — вторая часть о том же подлежащем.
        if (preg_match('/^(.{6,}?)\s+и\s+(\p{L}+)(\s.{2,})$/u', $trim, $cm) && $this->isVerb($cm[2])) {
            $a = $this->readSentence($parser, $world, $learner, $cm[1] . '.', $prev, $src);
            $about = $a['subject'] ?? null;
            if ($about !== null && !str_starts_with((string)$about, 'new:') && !str_starts_with((string)$about, 'name:')) {
                $b = $this->readSentence($parser, $world, $learner, 'Он ' . $cm[2] . $cm[3] . '.', $about, $src);
                return ['status' => $a['status'], 'claims' => [...$a['claims'], ...array_filter($b['claims'], fn($c) => $c[0] !== 'told')], 'subject' => $about];
            }
        }
        if (preg_match('/^(.{4,}?),\s*(?:который|которая|которое|которые)\s+(.{4,})$/u', $trim, $cm)) {
            $a = $this->readSentence($parser, $world, $learner, $cm[1] . '.', $prev, $src);
            $about = $a['subject'] ?? $prev;
            if ($about === null || str_starts_with((string)$about, 'new:')) return $a;
            $b = $this->readSentence($parser, $world, $learner, 'Он ' . $cm[2] . '.', $about, $src);
            return ['status' => $a['status'], 'claims' => [...$a['claims'], ...array_filter($b['claims'], fn($c) => $c[0] !== 'told')], 'subject' => $about];
        }
        $sit = $parser->understand((new RitaPerceive())->units($text));
        // Контекст предложения для многозначных имён (D-157): слова предложения и подлежащее предыдущего.
        $world->setContext(['lemmas' => array_values(array_filter(array_column($sit['readings'], 'lemma'), 'is_string')), 'concepts' => $prev !== null ? [$prev] : []]);
        $nps = array_values(array_filter($sit['nps'], fn($n) => in_array($n['kind'], ['word', 'name'], true) || ($n['pos'] ?? '') === 'PRON'));
        $bind = function (array $n) use ($world, $prev): ?string {
            if (($n['pos'] ?? '') === 'PRON' || in_array($n['head'], self::PRONOUNS, true)) return $prev;
            if ($n['kind'] === 'name') return null;
            $mods = array_values(array_filter(array_map(fn($m) => $m['lemma'] ?? null, $n['mods'])));
            return $world->findByName((string)$n['head'], $mods) ?? ($mods === [] ? null : $world->findByName((string)$n['head'], []));
        };
        $name = fn(array $n) => trim(implode(' ', array_filter(array_map(fn($m) => $m['lemma'] ?? null, $n['mods']))) . ' ' . $n['head']);
        $isNom = fn(array $n) => $n['prep'] === null && in_array('nom', (array)$n['cases'], true);
        $lower = mb_strtolower($text);
        $cond = (bool)preg_match('/(^|\s)(если|когда|пусть|допустим|будто|словно|как будто)\s/u', $lower);
        $words = count(preg_split('/[^\p{L}]+/u', $lower, -1, PREG_SPLIT_NO_EMPTY) ?: []);

        // Определение: связка без других глаголов, без отрицания и условия, короткое — «X — это Y».
        $verbs = array_column($sit['verbs'], 'lemma');
        $naming = array_intersect($verbs, ['называться', 'называть']) !== [];
        $defLike = ($sit['copula'] === 'yes' && $verbs === []) || ($naming && count($verbs) === 1);
        if ($defLike && $sit['neg'] === 'no' && !$cond && $words <= 14 && count($nps) >= 2 && $isNom($nps[0])) {
            $left = $nps[0];
            $right = null; $k = 1;
            // «X — вид Y»: род — следующее за «вид».
            for (; $k < count($nps); $k++) if ($nps[$k]['prep'] === null) { $right = $nps[$k]; break; }
            if ($right !== null && in_array($right['head'], ['вид', 'разновидность', 'тип', 'сорт', 'подвид'], true) && isset($nps[$k + 1])) { $right = $nps[$k + 1]; $k++; }
            if ($right !== null && !in_array($left['head'], ['дальше', 'все', 'всё', 'сам', 'каждый', 'первый'], true)) {
                $s = $bind($left); $o = $bind($right);
                $sn = $s ?? 'new:' . str_replace(' ', '_', $name($left)); $on = $o ?? 'new:' . str_replace(' ', '_', $name($right));
                // Зависимое у рода («атомы арифметики», «образец рассуждения») — часто образ, а не род.
                $figure = isset($nps[$k + 1]) && $nps[$k + 1]['prep'] === null;
                if ($s !== null && $o !== null && $world->isa($s, $o)) return ['status' => 'known', 'claims' => [['is_a', $s, $o, ''], ...array_map(fn($q) => ['has_quality', $s, $q, ''], $this->qualities($world, $right))], 'subject' => $s];
                if ($s !== null && $o !== null && $learner->claim($s, $o, $text, $src)) return ['status' => 'conflict', 'claims' => [['is_a', $s, $o, 'несовместимые роды']], 'subject' => $s];
                // Признак рода — свойство подлежащего (D-226l): «квазар — яркий объект» → свойство «яркость», если такое
                // понятие-свойство есть в картине мира.
                $quals = $s !== null ? $this->qualities($world, $right) : [];
                if ($quals !== [] && $this->write) foreach ($quals as $q) $this->selfLearn($world, $s, 'has_quality', $q, $src);
                $qClaims = array_map(fn($q) => ['has_quality', $s, $q, ''], $quals);
                $note = $figure ? 'род с зависимым словом — возможно, образ' : ($o === null ? 'род не из картины мира' : '');
                $status = $figure || $o === null ? 'review' : 'def';
                if ($s === null || $o === null || $figure) $learner->note('claim', "{$sn} is_a {$on}", $name($left), $text, (($note ?: 'новое понятие') . ($s === null && $o === null ? '; новое → новое: цепочка из непроверенных понятий, нужен второй запрос' : '')), null, 'new', $src);
                elseif ($this->write) $this->selfLearn($world, $s, 'is_a', $o, $src);   // самоизученное: Рита пользуется сразу, человек утверждает
                return ['status' => $status, 'claims' => [['is_a', $sn, $on, $note], ...$qClaims], 'subject' => $s ?? $sn];
            }
        }

        // Подлежащее: именительный без предлога, согласованный со сказуемым по роду и числу (если сказуемое в прошедшем).
        $verb = $sit['verbs'][0] ?? null;
        if ($verb === null) return ['status' => 'not_understood', 'claims' => [], 'subject' => $prev];
        $want = null;
        foreach ((array)($verb['grams'] ?? []) as $g) if (preg_match('/^past_(m|f|n|pl)$/', $g, $m)) $want = $m[1];
        // Кандидаты — по порядку; однозначный именительный («пифагорейцы») важнее совпадающего с винительным
        // («свойства чисел изучали пифагорейцы»).
        $subj = null; $best = -1;
        foreach ($nps as $n) {
            if (!$isNom($n)) continue;
            $anim = 1;
            if ($n['kind'] === 'word' && ($n['pos'] ?? '') !== 'PRON') {
                $l = $this->word->lemma((string)$n['head']);
                $g = $l['gender'] ?? null; $anim = (int)($l['anim'] ?? 0);
                if ($want !== null && $want !== 'pl' && $g !== null && $g !== $want && $g !== 'c') continue;
            }
            $score = (array)$n['cases'] === ['nom'] ? 2 : ($anim ? 1 : 0);
            if ($score > $best) { $subj = $n; $best = $score; }
        }
        // Неопределённо-личное: «теоремы знали задолго до него», «рассказывают, что…» — подлежащего нет.
        if ($subj !== null && $best === 0 && $want === 'pl') $subj = null;
        if (preg_match('/^(рассказывают|говорят|по преданию|по легенде|легенда гласит)\b/u', $lower)) return ['status' => 'hearsay', 'claims' => [], 'subject' => $prev];
        if ($subj === null) {
            // Без подлежащего («Медведя встречают в лесу», «Пуфик делают из поролона») — связи по правилам разбора,
            // если тема правила привязана к картине мира.
            $claims = [];
            foreach ((new RitaExtract($this->mem))->frames($sit) as $f) {
                if ($f['personal'] !== null || $f['obj'] === null || !in_array($f['rel'], self::RELS, true)) continue;
                $s = $bind($f['theme']); $o = RitaExtract::senseFor($this->mem, $world, $f['rel'], (string)$f['obj']['head']) ?? $bind($f['obj']);
                if ($s === null || $o === null || $s === $o || !$this->frameOk($f, $o, $world) || $f['rel'] === 'is_a') continue;
                if ($this->write && $this->selfLearn($world, $s, $f['rel'], $o, $src)) $learner->proof("rel:{$s}|{$f['rel']}|{$o}", 'self:' . $src, $f['how'], $text);
                $claims[] = [$f['rel'], $s, $o, ''];
            }
            return $claims === [] ? ['status' => 'not_understood', 'claims' => [], 'subject' => $prev] : ['status' => 'told', 'claims' => $claims, 'subject' => $claims[0][1]];
        }
        $about = $bind($subj);
        // «X состоит из Y» — части.
        if ($verb['lemma'] === 'состоять' && $about !== null) {
            // Все части: «из водорода и кислорода» — однородные после «из» без своего предлога, в родительном.
            $parts = []; $in = false;
            foreach ($nps as $n) {
                if ($n['prep'] === 'из') $in = true;
                elseif ($n['prep'] !== null || !in_array('gen', (array)$n['cases'], true)) $in = false;
                if ($in && ($p = $bind($n)) !== null && $p !== $about && !in_array($p, $parts, true)) $parts[] = $p;
            }
            if ($parts !== []) {
                if ($this->write) foreach ($parts as $p) $this->selfLearn($world, $about, 'has_part', $p, $src);
                return ['status' => 'part', 'claims' => array_map(fn($p) => ['has_part', $about, $p, ''], $parts), 'subject' => $about];
            }
        }
        if ($about === null) {
            $who = $subj['kind'] === 'name' ? 'name:' . $subj['head'] : 'new:' . str_replace(' ', '_', $name($subj));
            $learner->note('told', $text, $who, $text, 'подлежащее не из картины мира: ' . $who, null, 'new', $src);
            return ['status' => 'unbound', 'claims' => [['told', $who, '', '']], 'subject' => null];   // «он» дальше — о нём, а не о прежнем
        }
        $learner->note('told', $text, $about, $text, 'при понятии ' . $about, null, 'new', $src);
        if ($this->write && !$this->mem->value("SELECT 1 FROM rita_essence WHERE concept = ? AND kind = 'told' AND note_ru = ?", [$about, $text])) {
            // Рассказ при понятии — как знание со слов собеседника (RitaLearn::tell), с меткой книги: Рита отвечает им сразу.
            $n = (int)$this->mem->value('SELECT COALESCE(MAX(n), 1000) FROM rita_essence WHERE concept = ? AND n >= 1000', [$about]) + 1;
            RitaLearned::of($this->mem, 'self')->write("INSERT INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES (?, ?, 'told', 'told', '', ?, ?)", [$about, $n, $text, 'self:' . $src]);
        }
        // Связи из того же предложения (RitaExtract: состав, материал, назначение, место) — только между понятиями картины
        // мира: новые понятия из книги без проверки не заводятся. Каждая — самоизученная, с цитатой и схемой.
        $claims = [['told', $about, (string)$verb['lemma'], '']];
        foreach ((new RitaExtract($this->mem))->frames($sit) as $f) {
            if ($f['personal'] !== null || $f['obj'] === null || !in_array($f['rel'], self::RELS, true)) continue;
            $s = $bind($f['theme']); $o = RitaExtract::senseFor($this->mem, $world, $f['rel'], (string)$f['obj']['head']) ?? $bind($f['obj']);
            if ($s === null || $o === null || $s === $o || !$this->frameOk($f, $o, $world)) continue;
            // «является частью велосипеда» — вхождение в то, что в родительном за словом «часть», а не род «часть».
            if ($f['rel'] === 'is_a' && in_array((string)$f['obj']['head'], self::PART_WORDS, true)) {
                $whole = $this->genitiveAfter($sit['nps'], $f['obj']);
                $wo = $whole !== null ? $bind($whole) : null;
                if ($wo === null || $wo === $s) continue;
                $f['rel'] = 'part_of'; $o = $wo;
            }
            // Род уже известен — понято верно (засчитать), но не записывать; спорит с родами — не записывать.
            if ($f['rel'] === 'is_a' && $world->isa($s, $o)) { $claims[] = ['is_a', $s, $o, 'known']; continue; }
            if ($f['rel'] === 'is_a' && $learner->claim($s, $o, $text, $src)) continue;
            if ($this->write && $this->selfLearn($world, $s, $f['rel'], $o, $src)) $learner->proof("rel:{$s}|{$f['rel']}|{$o}", 'self:' . $src, $f['how'], $text);
            $claims[] = [$f['rel'], $s, $o, ''];
        }
        return ['status' => 'told', 'claims' => $claims, 'subject' => $about];
    }

    /**
     * Свойства из признаков группы: прилагательное → существительное на -ость («яркий» → «яркость», «твёрдый» →
     * «твёрдость»), только если такое понятие есть и по родам оно свойство.
     */
    private function qualities(RitaWorld $world, array $np): array
    {
        $out = [];
        foreach ($np['mods'] ?? [] as $md) {
            $l = (string)($md['lemma'] ?? '');
            if (!preg_match('/^(.{3,}?)(ый|ий|ой)$/u', $l, $mm)) continue;
            $id = $world->findByName($mm[1] . 'ость', []);
            if ($id !== null && $world->isa($id, 'prop:property')) $out[] = $id;
        }
        return array_values(array_unique($out));
    }

    /** Слово — только глагол (личная форма), не существительное: «питается», «живёт». */
    private function isVerb(string $form): bool
    {
        $a = $this->word->analyze(mb_strtolower($form));
        return $a !== [] && array_filter($a, fn($x) => ($x['pos'] ?? '') === 'VERB') !== [] && array_filter($a, fn($x) => in_array($x['pos'] ?? '', ['NOUN', 'ADJ'], true)) === [];
    }

    /** Группа в родительном без предлога сразу за данной («частью велосипеда» → «велосипеда»). */
    private function genitiveAfter(array $nps, array $after): ?array
    {
        foreach ($nps as $k => $n) if ($n === $after || ($n['head'] === $after['head'] && ($n['prep'] ?? null) === ($after['prep'] ?? null))) {
            $next = $nps[$k + 1] ?? null;
            return $next !== null && $next['prep'] === null && in_array('gen', (array)$next['cases'], true) ? $next : null;
        }
        return null;
    }

    /**
     * Часть — не всякая группа при связке или «иметь» (D-186m, журнал слабых мест «значение слова»):
     *   «с помощью слайдов» — оборот орудия, а не часть («презентация — способ … с помощью»);
     *   «на поверхности Земли», «на орбите» при связке — место, частью «на …» бывает только деталь («сиденье на ножках»);
     *   «имеет значение», «имеют достижения» — устойчивые обороты (rita_order extract.not_part).
     */
    private function frameOk(array $f, string $o, RitaWorld $world): bool
    {
        if ($f['rel'] !== 'has_part') return true;
        $how = (string)$f['how']; $head = (string)($f['obj']['head'] ?? '');
        if (str_starts_with($how, 'extract.copula:с') && $this->mem->value("SELECT 1 FROM rita_extract_rule WHERE scheme = 'phrase' AND head = ?", [$head])) return false;
        if (str_starts_with($how, 'extract.copula:на') && !$world->isa($o, 'obj:part')) return false;
        static $notPart = null;
        $notPart ??= array_flip(array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'extract.not_part' AND version = 1"), 'key_name'));
        return !isset($notPart[$head]);
    }

    /** Связь самоизученной — только если её ещё нет (строку долговременной памяти не переписывать). */
    private function selfLearn(RitaWorld $world, string $subj, string $rel, string $obj, string $src): bool
    {
        if ($this->mem->value('SELECT 1 FROM rita_relation WHERE subj = ? AND rel = ? AND obj = ?', [$subj, $rel, $obj])) return false;
        if ($rel !== 'is_a' && !$world->linkTypeOk($subj, $rel, $obj)) return false;   // «живёт в виде» — не место
        if ((new RitaVerify($this->mem, $world))->descendants($subj) >= 30) return false;   // общий род — решает человек (D-188m)
        $world->learn($subj, $rel, $obj, 'self', 'self:' . $src);
        return true;
    }

    /** Записать книгу и её предложения во временную память (повторный приём — заново). */
    public function store(string $id, string $path, array $book, array $assess, array $sentences): void
    {
        $this->mem->exec('DELETE FROM rita_reading WHERE id = ?', [$id]);
        $this->mem->exec('DELETE FROM rita_reading_sentence WHERE book = ?', [$id]);
        $this->mem->exec('INSERT INTO rita_reading (id, title, author, path, format, kind, verdict, why, assess, added_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$id, $book['title'], $book['author'], $path, $book['format'], $assess['kind'], $assess['verdict'], $assess['why'], json_encode($assess['features'], JSON_UNESCAPED_UNICODE), gmdate('Y-m-d H:i:s')]);
        foreach ($sentences as $n => [$chapter, $text]) {
            $this->mem->exec('INSERT INTO rita_reading_sentence (book, n, chapter, text) VALUES (?, ?, ?, ?)', [$id, $n + 1, mb_substr((string)$chapter, 0, 200), $text]);
        }
    }

    /** Отметить прочитанное предложение. */
    public function mark(string $book, int $n, string $status, string $query, array $result): void
    {
        $this->mem->exec('UPDATE rita_reading_sentence SET status = ?, query = ?, result = ? WHERE book = ? AND n = ?',
            [$status, mb_substr($query, 0, 60), json_encode($result, JSON_UNESCAPED_UNICODE), $book, $n]);
    }
}
