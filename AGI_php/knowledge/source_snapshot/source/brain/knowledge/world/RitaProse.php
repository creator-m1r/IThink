<?php
declare(strict_types=1);

require_once __DIR__ . '/../lexicon/RitaWord.php';

/**
 * Знак связи из прозы (Rita/fable-vsemogushchiy/02-REASONING.md, раздел 4; алгоритм А8, сначала отрицания).
 * Суть и факты понятия записаны текстом: «пингвин — морская нелетающая птица», «Пингвины не летают, но хорошо
 * плавают». Здесь этот текст читается своим разбором слов и даёт исключения: «не умеет» (cannot) и «не имеет» (lacks).
 * Правило осторожное: строка должна говорить о самом понятии (первое существительное — его имя), отрицается глагол
 * без дополнения (после него знак препинания или конец) либо стоит отрицающее прилагательное из данных (neg.adj).
 * В таблицы ничего не пишется: исключение читается при ответе, доказательство — адрес строки сути.
 */
final class RitaProse
{
    /** @var array<string, array> кэш по поколению данных: понятия с отрицанием в тексте и разобранные исключения */
    private static array $cache = [];
    private static array $words = [];

    private static function state(RitaMemory $mem): array
    {
        $gen = spl_object_id($mem) . '|' . $mem->tableGen('rita_essence') . '|' . $mem->tableGen('rita_order');
        if ((self::$cache['gen'] ?? null) === $gen) return self::$cache;
        $part = []; $adj = []; $soft = [];
        foreach ($mem->rows("SELECT tbl, key_name, dir FROM rita_order WHERE version = 1 AND tbl IN ('prose.neg', 'neg.adj', 'prose.soft', 'rsense.quant') ORDER BY tbl, n") as $r) {
            if ($r['tbl'] === 'prose.neg') $part[(string)$r['dir']] = true;
            elseif ($r['tbl'] === 'neg.adj') $adj[(string)$r['key_name']] = explode(',', (string)$r['dir'], 2);
            else foreach (explode('|', (string)$r['dir']) as $w) $soft[$w] = true;
        }
        $like = []; $args = [];
        foreach (array_keys($part) as $p) { $like[] = 'note_ru LIKE ?'; $args[] = "% {$p} %"; }
        foreach (array_keys($adj) as $a) { $like[] = 'note_ru LIKE ?'; $args[] = '%' . mb_substr($a, 0, max(4, mb_strlen($a) - 2)) . '%'; }
        $set = [];
        if ($like !== []) foreach ($mem->rows('SELECT DISTINCT concept FROM rita_essence WHERE ' . implode(' OR ', $like), $args) as $r) $set[(string)$r['concept']] = true;
        return self::$cache = ['gen' => $gen, 'part' => $part, 'adj' => $adj, 'soft' => $soft, 'set' => $set, 'neg' => []];
    }

    /**
     * Исключения понятия из его сути и фактов.
     * @return list<array{rel: string, obj: string, proof: string}>  rel — cannot или lacks
     */
    public static function negatives(RitaMemory $mem, RitaWorld $world, string $concept): array
    {
        $st = self::state($mem);
        if (!isset($st['set'][$concept])) return [];
        if (isset(self::$cache['neg'][$concept])) return self::$cache['neg'][$concept];
        $word = self::$words[spl_object_id($mem)] ??= new RitaWord($mem);
        $head = mb_strtolower((string)($world->concept($concept)['head'] ?? ''));
        $out = [];
        foreach ($mem->rows("SELECT n, note_ru FROM rita_essence WHERE concept = ? AND kind IN ('essential', 'fact') AND source NOT LIKE 'dialog:%' ORDER BY n", [$concept]) as $e) {
            foreach (preg_split('/(?<=[.!?…])\s+/u', (string)$e['note_ru']) ?: [] as $sentence) {
                preg_match_all('/([\p{L}-]+)([^\p{L}\s]*)/u', $sentence, $m, PREG_SET_ORDER);
                $toks = array_map(fn($x) => ['w' => mb_strtolower($x[1]), 'end' => $x[2] !== ''], $m);
                if ($toks === []) continue;
                // Строка говорит о самом понятии: первое существительное — его имя.
                $about = false;
                foreach ($toks as $t) {
                    $an = $word->analyze($t['w']);
                    $nouns = array_filter($an, fn($a) => $a['pos'] === 'NOUN');
                    if ($nouns === []) continue;
                    $about = in_array($head, array_map(fn($a) => mb_strtolower((string)$a['lemma']), $nouns), true);
                    break;
                }
                if (!$about) continue;
                // Оговорка или квантор («некоторые», «почти», «обычно») — не закон о понятии: исключения не даёт.
                $lemmasOf = fn(string $w) => array_map(fn($a) => mb_strtolower((string)$a['lemma']), $word->analyze($w));
                foreach ($toks as $t) if (isset($st['soft'][$t['w']]) || array_filter($lemmasOf($t['w']), fn($l) => isset($st['soft'][$l])) !== []) continue 2;
                $proof = "rita_essence:{$concept}#{$e['n']}";
                foreach ($toks as $i => $t) {
                    // «не летает,» — отрицание глагола без дополнения.
                    // Перед отрицанием — одно существительное (само понятие): «Твёрдость и прочность … не совпадают» — о двух вещах, не закон об одной.
                    $nounsBefore = 0;
                    for ($j = 0; $j < $i; $j++) if (array_filter($word->analyze($toks[$j]['w']), fn($a) => $a['pos'] === 'NOUN') !== []) $nounsBefore++;
                    if (isset($st['part'][$t['w']]) && $nounsBefore === 1 && isset($toks[$i + 1]) && ($toks[$i + 1]['end'] || !isset($toks[$i + 2])) && !isset($st['soft'][$toks[$i + 2]['w'] ?? ''])) {
                        foreach ($word->analyze($toks[$i + 1]['w']) as $a) {
                            if ($a['pos'] !== 'VERB') continue;
                            foreach ($world->actionsOfVerb((string)$a['lemma']) as $act) $out["cannot|{$act}"] = ['rel' => 'cannot', 'obj' => $act, 'proof' => $proof];
                            break;
                        }
                    }
                    // «нелетающая птица» — отрицающее прилагательное из данных.
                    foreach ($word->analyze($t['w']) as $a) {
                        $rule = $st['adj'][mb_strtolower((string)$a['lemma'])] ?? null;
                        if ($rule === null || count($rule) < 2 || $world->concept($rule[1]) === null) continue;
                        $out["{$rule[0]}|{$rule[1]}"] = ['rel' => $rule[0], 'obj' => $rule[1], 'proof' => $proof];
                    }
                }
            }
        }
        return self::$cache['neg'][$concept] = array_values($out);
    }

    /** Понятия, в тексте сути которых есть отрицание (для поиска исключений у потомков рода). */
    public static function candidates(RitaMemory $mem): array { return array_keys(self::state($mem)['set']); }
}
