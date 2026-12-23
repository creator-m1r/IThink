<?php
declare(strict_types=1);

/**
 * Часть цикла мышления (RitaThink): смысл текста в разговоре (D-392p, E-111; Rita/fable-vsemogushchiy, 01 — понимать
 * смысл, а не слова). Слово владельца: Рита должна распознавать не только буквы, слова и конструкции слов, но и то, о
 * чём предложение и о чём текст.
 *
 * Что делает шлюз:
 *   1. узнаёт, что реплика несёт текст: обращение и текст после двоеточия («Прочитай текст: …», «В чём смысл
 *      предложения: …»), текст в кавычках, рассказ и вопрос о нём в конце («… О чём это?»); рассказ без вопроса
 *      запоминается и читается, когда о нём спросят;
 *   2. кодирует текст в базу смысла (RitaGist): кто, что сделал, над чем, где, когда, зачем, почему, чем кончилось;
 *   3. отвечает на вопросы о тексте из смысла: о чём он, кто герой, кто что сделал и где (вопрос по ролям), зачем и
 *      почему, чем кончилось, пересказ, смысл одного предложения по ролям.
 * Вопрос, в котором назван предмет вне текста, — вопрос о мире: шлюз его не берёт.
 * Слова и числа — данные (Rita/kb/99-mind-text.sql): rita_order text.cue, text.ptr, text.own, text.set, каркасы
 * намерений rita_intent_frame области text, речь rita_mind_say text.*. Слой выключается признаком guard:text.
 */
trait RitaThinkText
{
    /** Намерения о тексте целиком: им не нужна названная сущность текста. */
    private const TEXT_WHOLE = ['about', 'sense', 'tell', 'hero', 'end', 'lesson'];
    private ?array $textT = null;

    /** Таблицы правил слоя — один раз на поколение данных. */
    private function textRules(): array
    {
        $gen = $this->mem->tableGen('rita_order');
        if (($this->textT['gen'] ?? null) === $gen) return $this->textT;
        $t = ['gen' => $gen, 'cue' => [], 'ptr' => [], 'own' => [], 'set' => [], 'size' => [], 'qword' => [], 'other' => []];
        foreach ($this->mem->rows("SELECT tbl, key_name, dir FROM rita_order WHERE version = 1 AND tbl IN ('text.cue', 'text.ptr', 'text.own', 'text.set', 'text.qword', 'text.other', 'gist.size') ORDER BY tbl, n") as $r)
            $t[substr((string)$r['tbl'], 5)][(string)$r['key_name']] = (string)$r['dir'];
        return $this->textT = $t;
    }

    /** Слова строки и все их начальные формы: → [слова, {лемма: части речи}]. */
    private function textLemmas(string $s): array
    {
        $words = preg_split('/[^\p{L}\p{N}-]+/u', mb_strtolower($s), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $lem = [];
        foreach ($words as $w) { $lem[$w][''] = true; foreach ($this->word->analyze($w) as $a) $lem[(string)$a['lemma']][(string)($a['pos'] ?? '')] = true; }
        return [$words, $lem];
    }

    private function textHas(array $lem, array ...$sets): bool
    {
        foreach ($sets as $set) if (array_intersect_key($set, $lem) !== []) return true;
        return false;
    }

    private function textGist(): RitaGist
    {
        return new RitaGist($this->mem, $this->world, new RitaTextEntities($this->mem, $this->world, $this->word), new RitaProcessAbstract($this->mem, $this->world),
            fn(string $c, string $k, string $n = 'sg', array $mods = []) => $this->speak->phrase($c, $k, $n, $mods), $this->word);
    }

    /** → {reply, work, intent} или null — реплика не о тексте разговора. */
    private function textGate(string $session, string $text, int $turn): ?array
    {
        if (!$this->frame()->on('text')) return null;
        $t = $this->textRules();
        $num = fn(string $k, int $d) => (int)($t['set'][$k] ?? $d);
        $count = fn(string $s) => count(preg_split('/[^\p{L}\p{N}-]+/u', $s, -1, PREG_SPLIT_NO_EMPTY) ?: []);
        $sents = RitaTextEntities::sentences($text);
        // Обращение другого хода («Разбери текст: …» — разбор на сущности, RitaTextEntities) — не чтение смысла.
        if ($t['other'] !== [] && ($p0 = mb_strpos($text, ':')) !== false && $this->textHas($this->textLemmas(mb_substr($text, 0, $p0))[1], $t['other'])) return null;
        $ask = $text; $src = null; $tailAsk = null;
        // (а) Обращение и текст после двоеточия.
        if (($p = mb_strpos($text, ':')) !== false) {
            $head = trim(mb_substr($text, 0, $p)); $body = trim(mb_substr($text, $p + 1), " \t\n\r«»\"");
            if ($count($head) <= $num('head_max', 9) && $count($body) >= $num('min_words', 3) && $this->textHas($this->textLemmas($head)[1], $t['cue'])) {
                $bodySents = RitaTextEntities::sentences($body);
                if (count($bodySents) >= 2 && str_ends_with((string)end($bodySents), '?')) {
                    $tailAsk = (string)array_pop($bodySents);
                    $src = implode(' ', $bodySents);
                    $ask = $tailAsk;
                } else {
                    $ask = $head; $src = $body;
                    // Вопросительный знак обращения, оставшийся в конце единственного предложения текста.
                    if (str_ends_with($src, '?') && count($bodySents) === 1) $src = rtrim($src, '?') . '.';
                }
            }
        }
        // (б) Текст в кавычках при слове обращения.
        if ($src === null && preg_match('/«([^»]{6,})»/u', $text, $m) && $count($m[1]) >= $num('min_words', 3)) {
            $rest = trim(str_replace($m[0], ' ', $text));
            if ($this->textHas($this->textLemmas($rest)[1], $t['cue'])) { $src = trim($m[1]); $ask = $rest; if (!preg_match('/[.!?…]$/u', $src)) $src .= '.'; }
        }
        // (в) Рассказ и короткий вопрос о нём в конце.
        $questions = count(array_filter($sents, fn($s) => str_ends_with($s, '?')));
        // Только вопрос о тексте целиком («О чём это?», «Перескажи»): задача со счётом и рассуждение с вопросом в конце
        // («…Сколько осталось?», «…Пингвин летает?») — не чтение текста, их решают свои ходы.
        if ($src === null && count($sents) > $num('bare_min', 2) && $questions === 1 && str_ends_with((string)end($sents), '?') && $count((string)end($sents)) <= $num('ask_max', 8)
            && in_array((new RitaIntentCode($this->mem, $this->world, $this->word))->understand('text', (string)end($sents), ['ref:text'])['intent'], self::TEXT_WHOLE, true)) {
            $ask = (string)array_pop($sents); $src = implode(' ', $sents);
        }
        // (г) Рассказ без вопроса: запомнить как есть; прочитаю, когда о нём спросят (поведение реплики не меняется).
        if ($src === null && count($sents) >= $num('bare_min', 2) && $questions === 0) {
            $this->wmSet($session, 'text_raw', 'text', $turn, $text);
            $this->wmSet($session, 'text_work', 'text', $turn, '');
            return null;
        }
        [, $lem] = $this->textLemmas($ask);
        $pointed = $this->textHas($lem, $t['cue'], $t['ptr']);
        $gist = $this->textGist();
        $fresh = $src !== null;
        $deferred = false;
        $u = (new RitaIntentCode($this->mem, $this->world, $this->word))->understand('text', $ask, ['ref:text']);
        $intent = $u['intent'];
        $whole = in_array($intent, self::TEXT_WHOLE, true);
        if (!$fresh) {
            $state = json_decode((string)($this->wmGet($session, 'text_work') ?: ''), true);
            $work = is_array($state) && $turn - (int)($state['turn'] ?? 0) <= $num('ttl', 12) ? (string)($state['work'] ?? '') : '';
            // Отложенное чтение: рассказ был раньше, о нём спросили сейчас.
            if ($work === '' && ($raw = (string)($this->wmGet($session, 'text_raw') ?: '')) !== '') {
                [, $rawLem] = $this->textLemmas($raw);
                $verbs = array_filter($lem, fn($pos) => isset($pos['VERB']));
                $rawVerbs = array_filter($rawLem, fn($pos) => isset($pos['VERB']));
                if ($whole || ($this->textHas($lem, $t['qword']) && array_intersect_key($verbs, $rawVerbs) !== [])) {
                    $src = $raw;
                    $deferred = true;
                } else return null;
            } elseif ($work === '') return null;
        }
        $ownTransaction = false;
        if ($deferred) {
            $ownTransaction = !$this->mem->pdo->inTransaction();
            if ($ownTransaction) $this->mem->pdo->beginTransaction();
            else $this->mem->pdo->exec('SAVEPOINT rita_text_deferred');
        }
        $accepted = false;
        try {
        if ($src !== null) {
            $work = 'text:' . substr(md5($src), 0, 12);
            $kindOfText = count(RitaTextEntities::sentences($src)) === 1 ? 'sentence' : 'text';
            // Прочитанное раскладывается по базе знаний: сущности, события, утверждения, области (D-393p).
            RitaKnow::after($this->mem, $this->world, $gist, $gist->read($src, $work, mb_substr($src, 0, 60), $kindOfText), mb_substr($src, 0, 60), $kindOfText, fn() => $this->knowInfer());
            if ($tailAsk !== null) {
                $this->wmSet($session, 'text_work', 'text', $turn, json_encode(['work' => $work, 'turn' => $turn]));
                $this->knowT = null;
                if (($kg = $this->knowGate($session, $tailAsk, $turn, 'early') ?? $this->knowGate($session, $tailAsk, $turn, 'late')) !== null) {
                    $accepted = true;
                    return ['reply' => $kg['reply'], 'work' => $work, 'intent' => $kg['intent'] ?? 'know'];
                }
            }
        }
        // Сущности текста, названные в вопросе; имя вне текста и вне слов о тексте — вопрос о мире, не о тексте.
        $heads = [];
        foreach ($this->mem->rows('SELECT ref FROM rita_gist_ent WHERE work = ?', [$work]) as $e) {
            $c = $this->world->concept((string)$e['ref']);
            $heads[mb_strtolower($c !== null ? (string)$c['head'] : (string)preg_replace('/^[a-z]+:/', '', (string)$e['ref']))] = true;
        }
        $named = array_intersect_key($heads, $lem) !== [];
        if (!$fresh) {
            // Действия и обстоятельства текста: слово вопроса с таким чтением — своё («спас» — не имя, «зимой» — когда).
            $acts = []; $advs = [];
            foreach ($this->mem->rows('SELECT act, lex, detail FROM rita_gist_fact WHERE work = ?', [$work]) as $f) {
                $acts[str_starts_with((string)$f['act'], 'verb:') ? substr((string)$f['act'], 5) : (string)$f['lex']] = true;
                foreach ((array)(json_decode((string)($f['detail'] ?? ''), true)['adv'] ?? []) as $a) $advs[(string)$a[0]] = true;
            }
            $mine = $heads + $acts + $advs + $t['cue'] + $t['ptr'] + $t['own'] + $t['size'];
            foreach ($lem as $l => $pos) {
                // Слово читается именем: своё для текста — сущность, действие или обстоятельство текста, слово обращения,
                // указание, слово намерения, объём; чужое имя — вопрос о мире, не о тексте.
                if (isset($pos['NOUN']) && !isset($mine[$l]) && !$this->textShared($ask, (string)$l, $mine)) return null;
            }
            // Действие вопроса — действие текста («Что поднимается вверх?»): вопрос о нём и без названной сущности.
            $acted = array_filter(array_intersect_key($lem, $acts), fn($pos) => isset($pos['VERB'])) !== [];
            if (!$named && !$pointed && !$whole && !$acted) return null;
            // Вопрос по ролям — вопрос с вопросительным словом: проверка «да или нет» («Пингвин летает?») — рассуждение, не чтение.
            // И с действием: «Что такое сыр?» — вопрос о мире, даже если сыр есть в тексте.
            if (!$whole && (!$this->textHas($lem, $t['qword']) || array_filter($lem, fn($pos) => isset($pos['VERB'])) === [])) return null;
        }
        $size = 5;
        foreach ($t['size'] as $k => $v) if (isset($lem[$k])) $size = (int)$v;
        $reply = null;
        switch ($intent) {
            case 'about': $reply = $gist->about($work); break;
            case 'sense': $reply = $gist->sense($work); break;
            case 'tell': $reply = $gist->tell($work, $size); break;
            case 'hero': case 'end': case 'lesson': $reply = $gist->answer($work, (string)$intent, $size); break;
            case 'read': $reply = $this->textTaken($gist, $work, $size); break;
            case 'why':
                $reply = $gist->ask($work, $ask, true);
                if ($reply === '') $reply = $named || $fresh ? $gist->sayText('why_none') : null;
                break;
            default:
                $reply = $gist->ask($work, $ask);
                if ($reply === '') $reply = $fresh ? $this->textTaken($gist, $work, $size) : ($named ? $gist->sayText('no_fact') : null);
        }
        if ($reply === null || $reply === '') return null;
        if ($deferred) $this->wmSet($session, 'text_raw', 'text', $turn, '');
        $this->wmSet($session, 'text_work', 'text', $turn, json_encode(['work' => $work, 'turn' => $turn]));
        $accepted = true;
        return ['reply' => $reply, 'work' => $work, 'intent' => $intent ?? 'role'];
        } finally {
            if ($deferred) {
                if ($ownTransaction) {
                    if ($accepted) $this->mem->pdo->commit();
                    else $this->mem->pdo->rollBack();
                } else {
                    if (!$accepted) $this->mem->pdo->exec('ROLLBACK TO SAVEPOINT rita_text_deferred');
                    $this->mem->pdo->exec('RELEASE SAVEPOINT rita_text_deferred');
                }
            }
        }
    }

    /** Текст принят без вопроса: рассказ — пересказом сути (герой и главные события), описание — темой. */
    private function textTaken(RitaGist $gist, string $work, int $size): string
    {
        return $gist->story($work) ? $gist->tell($work, $size) : trim($gist->sayText('read') . ' ' . $gist->about($work));
    }

    /** У слова вопроса есть другое чтение, своё для текста («спас» — и имя, и действие текста; «зимой» — обстоятельство). */
    private function textShared(string $ask, string $lemma, array $mine): bool
    {
        foreach (preg_split('/[^\p{L}\p{N}-]+/u', mb_strtolower($ask), -1, PREG_SPLIT_NO_EMPTY) ?: [] as $w) {
            $ls = array_map(fn($a) => (string)$a['lemma'], $this->word->analyze($w));
            if (!in_array($lemma, $ls, true)) continue;
            foreach ([$w, ...$ls] as $l) if (isset($mine[$l])) return true;
        }
        return false;
    }
}
