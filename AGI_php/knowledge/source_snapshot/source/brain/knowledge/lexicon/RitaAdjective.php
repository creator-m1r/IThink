<?php
declare(strict_types=1);

/**
 * Что значит прилагательное в картине мира (Т6 трансформера на сущностях, Rita/docs/57-ENTITY-TRANSFORMER.md, D-291r):
 * признак группы — не слово, а сущность-свойство. Порядок:
 *   prop       — свойство prop:* (понятие или значение слова: «деревянный», «далёкий»);
 *   axis       — качественное: ось свойства и полюс (rita_adj_axis: «большой» — величина +, «древний» — возраст +);
 *   action     — причастие: действие глагола как признак («брошенный» — бросить, «вычисленный» — вычислить);
 *   relational — относительное: признак по связи с понятием-основой (word.adj_base: «греческий» — Греция,
 *                «математический» — математика, «бесконечный» — бесконечность);
 *   number     — порядковое числительное («девятнадцатый»).
 * Правила — данные (rita_adj_axis, word.adj_base); код — только порядок. → {kind, id, via, pole?} | null
 */
final class RitaAdjective
{
    private array $cache = [];
    private ?array $axis = null;
    private ?array $base = null;

    public function __construct(private RitaMemory $mem, private RitaWorld $world, private RitaWord $word) {}

    public function meaning(string $lemma): ?array
    {
        if (array_key_exists($lemma, $this->cache)) return $this->cache[$lemma];
        return $this->cache[$lemma] = $this->find($lemma);
    }

    private function find(string $lemma): ?array
    {
        foreach ($this->word->senses($lemma) as $s) if (str_starts_with((string)$s['concept'], 'prop:')) return ['kind' => 'prop', 'id' => (string)$s['concept'], 'via' => $lemma];
        $p = $this->mem->value("SELECT id FROM rita_concept WHERE head = ? AND id LIKE 'prop:%' LIMIT 1", [$lemma]);
        if ($p !== null) return ['kind' => 'prop', 'id' => (string)$p, 'via' => $lemma];
        if ($this->axis === null) {
            $this->axis = [];
            try { foreach ($this->mem->rows('SELECT lemma, axis, pole FROM rita_adj_axis') as $r) $this->axis[(string)$r['lemma']] = $r; } catch (Throwable) {}
        }
        if (isset($this->axis[$lemma])) return ['kind' => 'axis', 'id' => (string)$this->axis[$lemma]['axis'], 'pole' => (int)$this->axis[$lemma]['pole'], 'via' => $lemma];
        $as = $this->word->analyze($lemma);
        foreach ($as as $a) if (($a['pos'] ?? '') === 'NUM') return ['kind' => 'number', 'id' => 'num:' . $lemma, 'via' => $lemma];
        // Порядковое от количественного: «двадцатый» — двадцать, «шестидесятый» — шестьдесят (основа + ь).
        if (preg_match('/^(.+)(ый|ой|ий)$/u', $lemma, $m)) foreach (array_unique([$m[1] . 'ь', $m[1], preg_replace('/идесят$/u', 'ьдесят', $m[1]), preg_replace('/ысяч$/u', 'ысяча', $m[1])]) as $n)
            foreach ($this->word->analyze($n) as $a) if (($a['pos'] ?? '') === 'NUM' || ($a['lemma'] === 'тысяча')) return ['kind' => 'number', 'id' => 'num:' . $n, 'via' => $n];
        foreach ($as as $a) if (($a['status'] ?? '') === 'participle' && !empty($a['verb'])) {
            $vm = $this->world->verbMeaning((string)$a['verb']);
            return ['kind' => 'action', 'id' => $vm['id'] ?? 'verb:' . $a['verb'], 'via' => (string)$a['verb']];
        }
        // Причастие из большого словаря («имеющий», «живший», «соответствующий»): глагол — по правилу причастий.
        if (preg_match('/(вш|ющ|ущ|ащ|ящ|енн|ённ|анн|янн|ем|им|т)(ий|ый)$/u', $lemma) && ($verb = $this->word->participleVerb($lemma)) !== null) {
            $vm = $this->world->verbMeaning($verb);
            return ['kind' => 'action', 'id' => $vm['id'] ?? 'verb:' . $verb, 'via' => $verb];
        }
        // Отрицание «не-»: «невидимый», «непохожий» — тот же признак с обратным знаком.
        if (str_starts_with($lemma, 'не') && mb_strlen($lemma) > 6 && ($m = $this->meaning(mb_substr($lemma, 2))) !== null) return ['neg' => true] + $m + ['pole' => -(int)($m['pole'] ?? 0)];
        // Порядковое от сложного числительного: «восьмидесятый», «восьмисотый», «двухтысячный».
        if (preg_match('/(надцат|десят|сот|тысячн|миллионн)(ый|ой|ий)$/u', $lemma)) return ['kind' => 'number', 'id' => 'num:ord:' . $lemma, 'via' => $lemma];
        // Возраст и срок: «двадцатилетний» — ось возраста.
        if (preg_match('/летний$/u', $lemma) && mb_strlen($lemma) > 9) return ['kind' => 'axis', 'id' => 'obj:age', 'pole' => 0, 'via' => $lemma];
        // Относительное: основа + окончание понятия (word.adj_base), понятие должно быть в картине мира или в словаре.
        $this->base ??= array_map(fn($r) => [(string)$r['key_name'], explode('|', (string)$r['dir'])], $this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'word.adj_base' AND version = 1 ORDER BY n"));
        $lex = null;
        foreach ($this->base as [$suf, $ends]) {
            if (!str_ends_with($lemma, $suf) || mb_strlen($lemma) - mb_strlen($suf) < 2) continue;
            $stem = mb_substr($lemma, 0, -mb_strlen($suf));
            foreach ($ends as $e) {
                $noun = $stem . $e;
                $c = $this->world->findByName($noun, []) ?? ($this->world->byHead($noun)[0] ?? null) ?? ($this->world->kindsByHead($noun)[0] ?? null);
                if ($c !== null) return ['kind' => 'relational', 'id' => $c, 'via' => $noun];
                // Имя собственное большого словаря («Греция», «Индия») — тоже основа: место или народ.
                if ($lex === null) foreach ($this->word->analyze($noun) as $a) if (($a['pos'] ?? '') === 'NOUN' && RitaWord::norm((string)$a['lemma']) === RitaWord::norm($noun) && in_array($a['gram'], ['nom_sg', 'nom_pl'], true)) { $lex = ['kind' => 'relational', 'id' => 'lex:' . $a['lemma'], 'via' => (string)$a['lemma']]; break; }
            }
        }
        if ($lex !== null) return $lex;
        // Относительное по форме: «-ский», «-цкий», «-ический» с неизвестной основой («флорентийский», «фламандский») —
        // признак по связи с местом, народом или учением; основа — кандидат в картину мира.
        if (preg_match('/(ск|цк)ий$/u', $lemma)) return ['kind' => 'relational', 'id' => null, 'via' => mb_substr($lemma, 0, -4), 'form' => true];
        return null;
    }
}
