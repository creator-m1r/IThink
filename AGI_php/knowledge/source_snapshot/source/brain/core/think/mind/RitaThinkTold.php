<?php
declare(strict_types=1);

/**
 * Часть цикла мышления RitaThink: знание сеанса со слов человека (Rita/fable-vsemogushchiy/02-REASONING.md, раздел 5;
 * алгоритм А7, ступень С3). Сказанное о незнакомом слове («глорп — это синий зверь, который ест камни») сразу
 * разбирается на связи — род, признаки, действия с дополнением — и хранится в рабочей памяти разговора (rita_wm, told),
 * не в картине мира. На вопрос о таком слове ответ собирается из этих связей со статусом «с твоих слов»; исправление
 * («Нет, глорп — это красная птица») отменяет прежний род и признак того же вида, остальное оставляет и называет это.
 */
trait RitaThinkTold
{
    /** @return list<array> записи знания сеанса */
    private function toldAll(string $session): array
    {
        return json_decode((string)($this->wmGet($session, 'told') ?? '[]'), true) ?: [];
    }

    private function toldOf(string $session, string $subj): array
    {
        return array_values(array_filter($this->toldAll($session), fn($r) => $r['subj'] === $subj && $r['off'] === null));
    }

    /** Слово без понятия картины мира — подлежащее сказанного: незнакомое слово или понятие, созданное в разговоре. */
    private function toldSubject(array $sit): ?string
    {
        foreach ($sit['nps'] as $np) {
            if ($np['prep'] !== null) continue;
            $c = $np['concept'] ?? null;
            if (($np['kind'] ?? '') === 'unknown' || $c === null || (is_string($c) && str_starts_with($c, 'new:') && $this->world->concept($c) === null)) return mb_strtolower((string)$np['head']);
            return null;   // первая группа без предлога — известное понятие: это не рассказ о новом слове
        }
        return null;
    }

    /** Разобрать сказанное о незнакомом слове в связи: → [subj, записи] или null. */
    private function toldParse(string $text, int $turn): ?array
    {
        $sit = $this->sentence->understand((new RitaPerceive())->units($text));
        if ($sit['qword'] !== null || $sit['qmark'] === 'yes') return null;
        $subj = $this->toldSubject($sit);
        if ($subj === null) return null;
        $recs = [];
        $words = array_map(fn($r) => (string)$r['word'], $sit['readings']);
        $lem = array_map(fn($r) => mb_strtolower((string)($r['lemma'] ?? $r['word'])), $sit['readings']);
        $nps = array_values(array_filter($sit['nps'], fn($n) => mb_strtolower((string)$n['head']) !== $subj));
        if (($sit['copula'] ?? 'no') === 'yes' && $nps !== [] && $nps[0]['prep'] === null) {
            $g = $nps[0];
            $recs[] = ['rel' => 'is_a', 'obj' => (string)$g['head'], 'objc' => is_string($g['concept'] ?? null) ? $g['concept'] : null, 'frag' => ''];
            foreach ((array)$g['mods'] as $m) $recs[] = ['rel' => 'has_quality', 'obj' => (string)($m['lemma'] ?? ''), 'objc' => null, 'frag' => ''];
            array_shift($nps);
        }
        // Действие с дополнением: «ест камни» — глагол и слова после него до знака или следующего глагола.
        foreach ($sit['readings'] as $i => $r) {
            if (($r['pos'] ?? '') !== 'VERB') continue;
            $frag = [$words[$i]]; $obj = null;
            for ($j = $i + 1; $j < count($words) && ($sit['readings'][$j]['pos'] ?? '') !== 'VERB'; $j++) {
                $frag[] = $words[$j];
                if ($obj === null && ($sit['readings'][$j]['pos'] ?? '') === 'NOUN') $obj = $lem[$j];
            }
            $recs[] = ['rel' => 'verb:' . $lem[$i], 'obj' => (string)$obj, 'objc' => null, 'frag' => implode(' ', $frag)];
        }
        if ($recs === []) return null;
        $clean = rtrim(trim($text), '.!');
        foreach ($recs as &$rec) $rec += ['subj' => $subj, 'turn' => $turn, 'off' => null, 'text' => $clean];
        return [$subj, $recs];
    }

    /** Запомнить сказанное как знание сеанса. → число записанных связей */
    private function toldStore(string $session, string $text): int
    {
        if (!$this->frame()->on('told')) return 0;
        $turn = (int)$this->mem->value('SELECT COUNT(*) FROM rita_episode WHERE session = ?', [$session]) + 1;
        $p = $this->toldParse($text, $turn);
        if ($p === null) return 0;
        $all = array_merge($this->toldAll($session), $p[1]);
        $this->wmSet($session, 'told', 'told', $turn, json_encode(array_slice($all, -60), JSON_UNESCAPED_UNICODE));
        return count($p[1]);
    }

    /**
     * А7 (revise). Исправление сказанного: новый род отменяет прежний, новый признак — прежние признаки; действия остаются.
     * → утверждение о пересмотре или null (пересматривать нечего).
     */
    private function toldRevise(string $session, string $text, int $turn): ?array
    {
        if (!$this->frame()->on('told')) return null;
        $p = $this->toldParse((string)preg_replace('/^\s*\p{L}+\s*,\s*/u', '', $text), $turn);
        if ($p === null) return null;
        [$subj, $new] = $p;
        $all = $this->toldAll($session);
        $newRels = array_column($new, 'rel');
        $changed = 0; $kept = [];
        foreach ($all as &$r) {
            if ($r['subj'] !== $subj || $r['off'] !== null) continue;
            if (in_array($r['rel'], $newRels, true) && in_array($r['rel'], ['is_a', 'has_quality'], true)) { $r['off'] = $turn; $changed++; }
            elseif ($r['frag'] !== '') $kept[] = $r['frag'];
        }
        unset($r);
        if ($changed === 0) return null;
        $this->wmSet($session, 'told', 'told', $turn, json_encode(array_slice(array_merge($all, $new), -60), JSON_UNESCAPED_UNICODE));
        $say = $this->mindSay($kept !== [] ? 'told.revised_kept' : 'told.revised', ['new' => $new[0]['text'], 'subj' => $subj, 'kept' => implode(', ', array_unique($kept))]);
        return ['kind' => 'mind_text', 'roles' => [], 'values' => ['text' => $say], 'rel' => 'is_a', 'polarity' => '+', 'quant' => '', 'status' => 'given', 'proof' => ["rita_wm:{$session}|told"]];
    }

    /** Сказанное о слове одной фразой: «синий зверь, ест камни» — из действующих записей. */
    private function toldPhrase(array $recs): string
    {
        $q = []; $g = null; $v = [];
        foreach ($recs as $r) {
            if ($r['rel'] === 'is_a') $g = $r['obj'];
            elseif ($r['rel'] === 'has_quality') $q[] = $r['obj'];
            elseif ($r['frag'] !== '') $v[] = $r['frag'];
        }
        // Признак согласуется с родом: «синий зверь», «красная птица».
        $gender = $g !== null ? (string)($this->word->analyze($g)[0]['gender'] ?? '') : '';
        $q = array_map(fn($a) => $this->word->inflect($a, 'nom_sg_' . ($gender !== '' ? $gender : 'm')) ?? $a, $q);
        $head = trim(implode(' ', $q) . ' ' . (string)$g);
        return trim($head . ($head !== '' && $v !== [] ? ', ' : '') . implode(', ', array_unique($v)));
    }

    /** Основной ход не знает — ответ из знания сеанса: определение слова или проверка действия. → утверждения или null */
    private function toldAnswer(string $session, array $sit): ?array
    {
        if (!$this->frame()->on('told') || ($sit['qword'] === null && $sit['qmark'] !== 'yes')) return null;
        $subj = $this->toldSubject($sit);
        if ($subj === null || ($recs = $this->toldOf($session, $subj)) === []) return null;
        $one = fn(string $key, array $vars, string $rel, string $pol) => [['kind' => 'mind_text', 'roles' => [], 'values' => ['text' => $this->mindSay($key, $vars + ['subj' => $subj])],
            'rel' => $rel, 'polarity' => $pol, 'quant' => '', 'status' => 'given', 'proof' => ["rita_wm:{$session}|told"]]];
        $verb = null;
        foreach ($sit['readings'] as $i => $r) if (($r['pos'] ?? '') === 'VERB') { $verb = [$i, mb_strtolower((string)$r['lemma'])]; break; }
        if ($verb === null || $sit['qword'] !== null) return $one('told.define', ['what' => $this->toldPhrase($recs)], 'is_a', '+');
        // «Глорп ест траву?» — то же действие в сказанном: то же дополнение — да; другое — сказано другое.
        $obj = null; $objWord = '';
        foreach ($sit['readings'] as $j => $r) if ($j > $verb[0] && ($r['pos'] ?? '') === 'NOUN') { $obj = mb_strtolower((string)$r['lemma']); $objWord = (string)$r['word']; break; }
        $other = null;
        foreach ($recs as $r) if ($r['rel'] === 'verb:' . $verb[1]) {
            if ($obj === null || $r['obj'] === $obj) return $one('told.yes', ['frag' => $r['frag']], $r['rel'], '+');
            $other ??= $r;
        }
        if ($other !== null) return $one('told.other', ['frag' => $other['frag'], 'asked' => $objWord], $other['rel'], '?');
        return $one('told.none', ['what' => $this->toldPhrase($recs)], 'verb:' . $verb[1], '?');
    }
}
