<?php
declare(strict_types=1);

require_once __DIR__ . '/../../infra/RitaMemory.php';
require_once __DIR__ . '/../../knowledge/lexicon/RitaWord.php';
require_once __DIR__ . '/RitaClauseSemantics.php';

/**
 * Дерево сложного предложения (Ф9-L2, f9-2-1, Rita/ai-engineer/36 §2): части по подчинительным союзам и относительным
 * словам — изъяснительные, определительные, обстоятельственные (условные, уступительные, причинные, целевые, временные,
 * местные, сравнительные); однородные члены; обособления (причастный и деепричастный обороты); вводные слова.
 *
 * Слова и нормы — строки SQL: rita_clause_marker (союз → вид части и вид связи), rita_intro_word (вводное → разряд),
 * rita_clause_kind (русские названия видов), rita_order syntax.coord и syntax.participle_ending. Код только применяет
 * порядок над словами дерева RitaSyntax и не держит русских слов.
 *
 * Настоящий путь: RitaSyntax::tree ← RitaSentence::understand ← порт syntax и живой разбор реплики.
 *
 * → { clauses: [{id, from, to, kind, rel, marker, marker_word, title, main, antecedent}], intro: [...],
 *     isolated: [...], homogeneous: [...], semantics: {utterances: [{roles, polarity, scope, tense, aspect, modality}]} }
 */
final class RitaClause
{
    /** Части речи, которые могут быть однородными членами. */
    private const COORD_POS = ['NOUN' => 1, 'PROPN' => 1, 'ADJ' => 1, 'VERB' => 1, 'NUM' => 1, 'PRON' => 1];
    /** Виды связи, которые вводное слово вправе заменить (вводное — не член предложения). */
    private const INTRO_REPLACE = ['' => 1, 'dep' => 1, 'advmod' => 1, 'discourse' => 1, 'cc' => 1, 'parataxis' => 1];

    private ?array $markers = null;
    private ?array $intro = null;
    private ?array $kinds = null;
    private ?array $partEndings = null;
    private ?array $adjInflections = null;
    private ?array $coords = null;
    /** @var array<string, bool> кэш «слово — причастие» по морфологическому ядру */
    private array $partCache = [];
    private ?RitaClauseSemantics $sem = null;

    public function __construct(private RitaMemory $mem, private ?RitaWord $word = null) {}

    /**
     * Разбор частей и связей над готовым деревом слов RitaSyntax. $w меняется: сказуемым придаточных, вводным,
     * деепричастиям и однородным членам ставятся главное слово и вид связи. $root — корень предложения.
     */
    public function analyze(array &$w, ?int $root, array $dashes = []): array
    {
        $out = ['clauses' => [], 'intro' => [], 'isolated' => [], 'homogeneous' => []];
        $n = count($w);
        if ($n === 0) return $out;
        $this->load();

        $parts = $this->parts($w);
        $main = $this->mainPred($w, $root, $parts);
        $mainPart = $this->mainPart($w, $root, $parts, $main);

        $cid = 0;
        foreach ($parts as [$a, $b]) {
            $mark = $this->markerIn($w, $a, $b);
            if ($mark !== null) {
                $kind = (string)$this->markers[$mark['key']]['kind'];
                $rel  = (string)$this->markers[$mark['key']]['rel'];
                $pred = $this->finiteIn($w, $a, $b);
                $ante = null;
                $head = null;
                if ($kind === 'attributive') { $ante = $this->antecedent($w, $a); $head = $ante; }
                $head ??= $main;
                if ($pred !== null && $head !== null && $pred !== $head && $pred !== $root && !$this->cycle($w, $pred, $head)) {
                    $w[$pred]['head'] = $head; $w[$pred]['link'] = $rel; $w[$pred]['rule'] = 0;
                }
                $cid++;
                $this->stamp($w, $a, $b, $cid);
                $out['clauses'][] = ['id' => $cid, 'from' => $this->firstContent($w, $a, $b), 'to' => $this->lastContent($w, $a, $b),
                    'kind' => $kind, 'rel' => $rel, 'marker' => $mark['i'], 'marker_word' => (string)$w[$mark['i']]['word'],
                    'title' => $this->kinds[$kind] ?? $kind, 'main' => false,
                    'antecedent' => $ante !== null ? (string)$w[$ante]['word'] : null];
                continue;
            }
            if ($mainPart !== null && $mainPart[0] === $a && $mainPart[1] === $b) {
                $cid++;
                $this->stamp($w, $a, $b, $cid);
                $out['clauses'][] = ['id' => $cid, 'from' => $this->firstContent($w, $a, $b), 'to' => $this->lastContent($w, $a, $b),
                    'kind' => 'main', 'rel' => 'root', 'marker' => null, 'marker_word' => null,
                    'title' => $this->kinds['main'] ?? 'main', 'main' => true, 'antecedent' => null];
            }
        }

        $out['intro'] = $this->introWords($w, $main, $root);
        $out['isolated'] = $this->isolated($w, $main, $root);
        $out['homogeneous'] = $this->homogeneous($w);
        $out['semantics'] = ($this->sem ??= new RitaClauseSemantics($this->mem))->read($w, $root, $out['clauses']);
        return $out;
    }

    private function stamp(array &$w, int $a, int $b, int $cid): void
    {
        for ($i = $a; $i < $b; $i++) if ($w[$i]['pos'] !== 'PUNCT') $w[$i]['clause'] = $cid;
    }

    /** Части предложения по запятым: список [начало, конец) в словах (пустые пропускаются). */
    private function parts(array $w): array
    {
        $parts = []; $from = 0; $n = count($w);
        for ($i = 0; $i < $n; $i++) {
            if ($w[$i]['pos'] === 'PUNCT' && $w[$i]['word'] === ',') { $parts[] = [$from, $i]; $from = $i + 1; }
        }
        $parts[] = [$from, $n];
        return array_values(array_filter($parts, fn($p) => $this->firstContent($w, $p[0], $p[1]) !== null));
    }

    /** Главное сказуемое: первая личная форма части без подчинительного слова; иначе корень или первая личная форма. */
    private function mainPred(array $w, ?int $root, array $parts): ?int
    {
        foreach ($parts as [$a, $b]) {
            if ($this->markerIn($w, $a, $b) !== null) continue;
            $v = $this->finiteIn($w, $a, $b);
            if ($v !== null) return $v;
        }
        if ($root !== null && $this->isFinite($w, $root)) return $root;
        foreach ($parts as [$a, $b]) { $v = $this->finiteIn($w, $a, $b); if ($v !== null) return $v; }
        return $root;
    }

    /** Часть, которую считаем главной: со сказуемым без союза; иначе первая без союза; иначе часть корня. */
    private function mainPart(array $w, ?int $root, array $parts, ?int $main): ?array
    {
        if ($main !== null) foreach ($parts as $p) if ($main >= $p[0] && $main < $p[1] && $this->markerIn($w, $p[0], $p[1]) === null) return $p;
        foreach ($parts as $p) if ($this->markerIn($w, $p[0], $p[1]) === null) return $p;
        if ($root !== null) foreach ($parts as $p) if ($root >= $p[0] && $root < $p[1]) return $p;
        return null;
    }

    /** Первая личная форма глагола в диапазоне [a, b) или null. */
    private function finiteIn(array $w, int $a, int $b): ?int
    {
        for ($i = $a; $i < $b; $i++) if ($this->isFinite($w, $i)) return $i;
        return null;
    }

    private function isFinite(array $w, int $i): bool
    {
        return ($w[$i]['pos'] ?? '') === 'VERB'
            && array_intersect((array)($w[$i]['feats']['vform'] ?? []), ['fin', 'past', 'imper']) !== [];
    }

    /** Подчинительное слово в диапазоне: ['i' => индекс, 'key' => найденный ключ] или null. */
    private function markerIn(array $w, int $a, int $b): ?array
    {
        for ($i = $a; $i < $b; $i++) {
            if ($w[$i]['pos'] === 'PUNCT') continue;
            foreach ($this->keys($w[$i]) as $key) if (isset($this->markers[$key])) return ['i' => $i, 'key' => $key];
        }
        return null;
    }

    /** Ключи слова для поиска в строках данных: форма, затем лемма (ё и регистр не значимы). */
    private function keys(array $x): array
    {
        $out = [];
        if (!empty($x['word'])) $out[] = RitaWord::norm((string)$x['word']);
        if (!empty($x['lemma'])) $out[] = RitaWord::norm((string)$x['lemma']);
        return $out;
    }

    /** Ближайшее существительное (местоимение, имя) слева от части — определяемое слово придаточного. */
    private function antecedent(array $w, int $a): ?int
    {
        for ($j = $a - 1; $j >= 0; $j--) {
            if ($w[$j]['pos'] === 'PUNCT') continue;
            if (in_array($w[$j]['pos'], ['NOUN', 'PRON', 'PROPN'], true)) return $j;
        }
        return null;
    }

    /** Вводные слова: связь discourse при главном сказуемом; разряд из rita_intro_word. */
    private function introWords(array &$w, ?int $main, ?int $root): array
    {
        $out = [];
        $head = $main ?? $root;
        for ($i = 0, $n = count($w); $i < $n; $i++) {
            if ($w[$i]['pos'] === 'PUNCT') continue;
            $kind = null;
            foreach ($this->keys($w[$i]) as $key) if (isset($this->intro[$key])) { $kind = (string)$this->intro[$key]; break; }
            if ($kind === null) continue;
            if ($head !== null && $head !== $i && !$this->cycle($w, $i, $head)) {
                $link = (string)($w[$i]['link'] ?? '');
                if (array_key_exists($link, self::INTRO_REPLACE)) { $w[$i]['head'] = $head; $w[$i]['link'] = 'discourse'; $w[$i]['rule'] = 0; }
            }
            $out[] = ['i' => $i, 'word' => (string)$w[$i]['word'], 'kind' => $kind, 'link' => 'discourse'];
        }
        return $out;
    }

    /**
     * Обособления: деепричастие — обстоятельство при своём сказуемом (advcl); причастие — определение (acl).
     * Причастие опознаётся морфологическим ядром (вид participles) или концом-суффиксом (syntax.participle_ending).
     */
    private function isolated(array &$w, ?int $main, ?int $root): array
    {
        $out = [];
        $n = count($w);
        for ($i = 0; $i < $n; $i++) {
            if ($w[$i]['pos'] === 'PUNCT') continue;
            $vform = (array)($w[$i]['feats']['vform'] ?? []);
            if (in_array('ger', $vform, true)) {
                $head = $this->nearestVerb($w, $i, $main, $root);
                if ($head !== null && $head !== $i && !$this->cycle($w, $i, $head)) {
                    if ($w[$i]['head'] === null) $w[$i]['head'] = $head;
                    $w[$i]['link'] = 'advcl'; $w[$i]['rule'] = 0;
                    $out[] = ['i' => $i, 'word' => (string)$w[$i]['word'], 'kind' => 'gerund', 'link' => 'advcl', 'head' => (int)$w[$i]['head']];
                }
                continue;
            }
            if (in_array($w[$i]['pos'], ['ADJ', 'X'], true) && $this->isParticiple((string)$w[$i]['word'])) {
                $head = $this->agreedNoun($w, $i) ?? $w[$i]['head'];
                if ($head !== null && $head !== $i && !$this->cycle($w, $i, $head)) {
                    $w[$i]['head'] = $head; $w[$i]['link'] = 'acl'; $w[$i]['rule'] = 0;
                    $out[] = ['i' => $i, 'word' => (string)$w[$i]['word'], 'kind' => 'participle', 'link' => 'acl', 'head' => (int)$head];
                }
            }
        }
        return $out;
    }

    /**
     * Однородные члены (Ф9-L2): в части слова одной части речи через запятую или сочинительный союз, между которыми нет
     * других содержательных слов и сказуемого. Слово становится в связь conj к прежнему однородному — получается цепочка.
     */
    private function homogeneous(array &$w): array
    {
        $out = [];
        $n = count($w);
        $last = [];
        for ($i = 0; $i < $n; $i++) {
            $pos = (string)$w[$i]['pos'];
            if (!isset(self::COORD_POS[$pos])) continue;
            if (isset($last[$pos])) {
                $j = $last[$pos];
                if ($this->coordBetween($w, $j, $i) && $this->cleanBetween($w, $j, $i) && $this->finiteIn($w, $j + 1, $i) === null && !$this->cycle($w, $i, $j)) {
                    $w[$i]['head'] = $j; $w[$i]['link'] = 'conj'; $w[$i]['rule'] = 0;
                    $out[] = ['i' => $i, 'head' => $j, 'pos' => $pos, 'word' => (string)$w[$i]['word']];
                }
            }
            $last[$pos] = $i;
        }
        return $out;
    }

    /** Между однородными — только знаки и союзы (никаких других содержательных слов). */
    private function cleanBetween(array $w, int $a, int $b): bool
    {
        for ($i = $a + 1; $i < $b; $i++) {
            if ($w[$i]['pos'] === 'PUNCT' || $w[$i]['pos'] === 'CONJ') continue;
            foreach ($this->keys($w[$i]) as $key) if (isset($this->coords[$key])) continue 2;
            return false;
        }
        return true;
    }

    /** Между однородными — сочинительный союз или запятая. */
    private function coordBetween(array $w, int $a, int $b): bool
    {
        for ($i = $a + 1; $i < $b; $i++) {
            if ($w[$i]['pos'] === 'PUNCT' && $w[$i]['word'] === ',') return true;
            if ($w[$i]['pos'] === 'CONJ') return true;
            foreach ($this->keys($w[$i]) as $key) if (isset($this->coords[$key])) return true;
        }
        return false;
    }

    /** Ближайший глагол для деепричастия: слева, затем справа по тексту; иначе главное сказуемое. */
    private function nearestVerb(array $w, int $i, ?int $main, ?int $root): ?int
    {
        $n = count($w);
        for ($j = $i - 1; $j >= 0; $j--) if ($this->isFinite($w, $j)) return $j;
        for ($j = $i + 1; $j < $n; $j++) if ($this->isFinite($w, $j)) return $j;
        return $main ?? $root;
    }

    /** Существительное, согласованное с причастием по роду, числу и падежу (определяемое слово). */
    private function agreedNoun(array $w, int $i): ?int
    {
        $d = (array)$w[$i]['feats'];
        for ($j = $i - 1, $k = 0; $j >= 0 && $k < 8; $j--) {
            if ($w[$j]['pos'] === 'PUNCT') continue;
            $k++;
            if (!in_array($w[$j]['pos'], ['NOUN', 'PRON', 'PROPN'], true)) continue;
            $g = (array)$w[$j]['feats'];
            if (($d['number'] ?? []) !== [] && ($g['number'] ?? []) !== [] && array_intersect($d['number'], $g['number']) === []) continue;
            if (($d['gender'] ?? []) !== [] && ($g['gender'] ?? []) !== [] && array_intersect($d['gender'], $g['gender']) === [] && !in_array('pl', $g['number'] ?? [], true)) continue;
            return $j;
        }
        return null;
    }

    private function isParticiple(string $word): bool
    {
        $key = RitaWord::norm($word);
        if ($key === '') return false;
        if (array_key_exists($key, $this->partCache)) return $this->partCache[$key];
        $found = false;
        $stem = $key;
        foreach ($this->adjInflections as $inf) {
            if (mb_strlen($key) > mb_strlen((string)$inf) && str_ends_with($key, (string)$inf)) { $stem = mb_substr($key, 0, mb_strlen($key) - mb_strlen((string)$inf)); break; }
        }
        if (mb_strlen($stem) >= 4) {
            foreach ($this->partEndings as $end) if (str_ends_with($stem, (string)$end)) { $found = true; break; }
        }
        if (!$found && $this->word !== null) {
            foreach ($this->word->analyze($key) as $a) if (($a['status'] ?? '') === 'participle') { $found = true; break; }
        }
        return $this->partCache[$key] = $found;
    }

    private function cycle(array $w, int $i, int $h): bool
    {
        for ($x = $h, $k = 0; $x !== null && $k < 64; $x = $w[$x]['head'] ?? null, $k++) if ((int)$x === $i) return true;
        return false;
    }

    private function firstContent(array $w, int $a, int $b): ?int
    {
        for ($i = $a; $i < $b; $i++) if (($w[$i]['pos'] ?? 'PUNCT') !== 'PUNCT') return $i;
        return null;
    }

    private function lastContent(array $w, int $a, int $b): ?int
    {
        for ($i = $b - 1; $i >= $a; $i--) if (($w[$i]['pos'] ?? 'PUNCT') !== 'PUNCT') return $i;
        return null;
    }

    private function load(): void
    {
        if ($this->markers !== null) return;
        $this->markers = []; $this->intro = []; $this->kinds = []; $this->partEndings = []; $this->adjInflections = []; $this->coords = [];
        try { foreach ($this->mem->rows('SELECT form, kind, rel FROM rita_clause_marker') as $r) $this->markers[RitaWord::norm((string)$r['form'])] = $r; } catch (Throwable) {}
        try { foreach ($this->mem->rows('SELECT form, kind FROM rita_intro_word') as $r) $this->intro[RitaWord::norm((string)$r['form'])] = (string)$r['kind']; } catch (Throwable) {}
        try { foreach ($this->mem->rows('SELECT kind, title_ru FROM rita_clause_kind') as $r) $this->kinds[(string)$r['kind']] = (string)$r['title_ru']; } catch (Throwable) {}
        try { foreach ($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'syntax.participle_ending' AND version = 1 ORDER BY LENGTH(key_name) DESC") as $r) $this->partEndings[] = (string)$r['key_name']; } catch (Throwable) {}
        try { foreach ($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'syntax.adj_inflection' AND version = 1 ORDER BY LENGTH(key_name) DESC") as $r) $this->adjInflections[] = (string)$r['key_name']; } catch (Throwable) {}
        try { foreach ($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'syntax.coord' AND version = 1") as $r) $this->coords[RitaWord::norm((string)$r['key_name'])] = true; } catch (Throwable) {}
    }
}
